<?php

namespace Tests\Feature;

use App\Http\Controllers\TampilanuserController;
use App\Http\Middleware\Admin;
use App\Http\Middleware\checkuser;
use App\Models\Surat;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use ReflectionMethod;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

/**
 * Pengujian Whitebox (Basis Path Testing & Branch Coverage) — Aplikasi SIDESA Desa Mancagar.
 *
 * Modul 1 (WB-01 s.d. WB-06): TampilanuserController::processSuratReview() — 6 jalur independen layak (V(G) = 7).
 * Modul 2 (WB-07 s.d. WB-10): TampilanuserController::buildWhatsappNotificationUrl() — seluruh cabang normalisasi & templat WA.
 * Modul 3 (WB-11 s.d. WB-12): Middleware RBAC Admin & checkuser — seluruh 3 cabang otorisasi peran.
 */
class SidesaWhiteboxTest extends TestCase
{
    use DatabaseTransactions;

    private function getAdminUser(): User
    {
        $admin = User::where('level', 'admin')->first();
        $this->assertNotNull($admin, 'Akun admin harus tersedia pada db_sidesa.');

        return $admin;
    }

    private function getSampleSurat(): Surat
    {
        $surat = Surat::orderBy('id')->first();
        $this->assertNotNull($surat, 'Minimal satu baris surat harus tersedia pada db_sidesa.');

        return $surat;
    }

    private function invokeWhatsappBuilder(Surat $surat, string $label = 'Surat Keterangan Tidak Mampu (SKTM)', string $kode = '401'): ?string
    {
        $controller = new TampilanuserController();
        $method = new ReflectionMethod(TampilanuserController::class, 'buildWhatsappNotificationUrl');
        $method->setAccessible(true);

        return $method->invoke($controller, $surat, $label, $kode);
    }

    // =========================================================================
    // MODUL 1: BASIS PATH TESTING — TampilanuserController::processSuratReview()
    // Flowgraph: N = 14, E = 19, P = 6 -> Cyclomatic Complexity V(G) = 7
    // (6 Feasible Independent Paths + 1 Infeasible Path)
    // =========================================================================

    public function test_wb01_path1_invalid_status_is_rejected(): void
    {
        // Jalur 1: 1 -> 2 -> 14 (Predikat P1 = True)
        $admin = $this->getAdminUser();
        $surat = $this->getSampleSurat();
        $originalStatus = $surat->status;

        $response = $this->actingAs($admin)->put("/store/update/{$surat->id}", [
            'status' => 'InvalidStatus',
        ]);

        $response->assertRedirect(route('suratindex'));
        $response->assertSessionHas('error', 'Status surat tidak valid.');
        $this->assertSame($originalStatus, $surat->fresh()->status);
    }

    public function test_wb02_path2_approve_without_complete_three_checklists_is_blocked(): void
    {
        // Jalur 2: 1 -> 3 -> 4 -> 5 -> 14 (P1=F, P2=T, P3=T)
        $admin = $this->getAdminUser();
        $surat = $this->getSampleSurat();
        $surat->update(['status' => 'Pending']);

        $response = $this->actingAs($admin)->put("/store/update/{$surat->id}", [
            'status' => 'Approve',
            'cek_data_diri' => '1',
            'cek_perihal' => '1',
            // cek_keterangan sengaja tidak dicentang
        ]);

        $response->assertRedirect(route('suratindex'));
        $response->assertSessionHas('error');
        $this->assertStringContainsString('Peninjauan belum lengkap', (string) session('error'));
        $this->assertSame('Pending', $surat->fresh()->status);
    }

    public function test_wb03_path3_approve_with_three_checklists_generates_empty_no_surat(): void
    {
        // Jalur 3: 1 -> 3 -> 4 -> 6 -> 7 -> 8 -> 9 -> 13 -> 14 (P1=F, P2=T, P3=F, P4=T, P5=T)
        $admin = $this->getAdminUser();
        $surat = $this->getSampleSurat();
        $surat->update([
            'status' => 'Pending',
            'no_surat' => '',
            'no_hp' => '081234567890',
        ]);

        $response = $this->actingAs($admin)->put("/store/update/{$surat->id}", [
            'status' => 'Approve',
            'cek_data_diri' => '1',
            'cek_perihal' => '1',
            'cek_keterangan' => '1',
            'catatan_admin' => 'Berkas lengkap, silakan diambil.',
        ]);

        $updated = $surat->fresh();
        $response->assertRedirect(route('suratindex'));
        $response->assertSessionHas('success');
        $response->assertSessionHas('wa_status', 'Approve');
        $this->assertStringContainsString('https://wa.me/6281234567890', (string) session('wa_url'));
        $this->assertSame('Approve', $updated->status);
        $this->assertNotEmpty($updated->no_surat);
        $this->assertTrue((bool) $updated->is_read);
        $this->assertSame($admin->id, $updated->reviewed_by);
        $this->assertNotNull($updated->reviewed_at);
    }

    public function test_wb04_path4_approve_preserves_existing_no_surat(): void
    {
        // Jalur 4: 1 -> 3 -> 4 -> 6 -> 8 -> 9 -> 13 -> 14 (P1=F, P2=T, P3=F, P4=F, P5=T)
        $admin = $this->getAdminUser();
        $surat = $this->getSampleSurat();
        $surat->update([
            'status' => 'Pending',
            'no_surat' => '042',
            'no_hp' => '081234567890',
        ]);

        $response = $this->actingAs($admin)->put("/store/update/{$surat->id}", [
            'status' => 'Approve',
            'cek_data_diri' => '1',
            'cek_perihal' => '1',
            'cek_keterangan' => '1',
            'catatan_admin' => 'Nomor surat tetap dipertahankan.',
        ]);

        $updated = $surat->fresh();
        $response->assertRedirect(route('suratindex'));
        $response->assertSessionHas('wa_status', 'Approve');
        $this->assertSame('Approve', $updated->status);
        $this->assertSame('042', $updated->no_surat);
    }

    public function test_wb05_path5_cancel_status_bypasses_checklist_and_marks_read(): void
    {
        // Jalur 5: 1 -> 3 -> 8 -> 10 -> 11 -> 13 -> 14 (P1=F, P2=F, P5=F, P6=T)
        $admin = $this->getAdminUser();
        $surat = $this->getSampleSurat();
        $surat->update([
            'status' => 'Pending',
            'is_read' => false,
            'no_hp' => '081234567890',
        ]);

        $response = $this->actingAs($admin)->put("/store/update/{$surat->id}", [
            'status' => 'Cancel',
            'catatan_admin' => 'Keterangan keperluan kurang jelas.',
        ]);

        $updated = $surat->fresh();
        $response->assertRedirect(route('suratindex'));
        $response->assertSessionHas('wa_status', 'Cancel');
        $this->assertStringContainsString('ditolak/dibatalkan (Cancel)', (string) session('success'));
        $this->assertSame('Cancel', $updated->status);
        $this->assertSame('Keterangan keperluan kurang jelas.', $updated->catatan_admin);
        $this->assertTrue((bool) $updated->is_read);
    }

    public function test_wb06_path6_pending_status_resets_is_read_to_false(): void
    {
        // Jalur 6: 1 -> 3 -> 8 -> 10 -> 12 -> 13 -> 14 (P1=F, P2=F, P5=F, P6=F)
        $admin = $this->getAdminUser();
        $surat = $this->getSampleSurat();
        $surat->update([
            'status' => 'Approve',
            'is_read' => true,
            'no_hp' => '081234567890',
        ]);

        $response = $this->actingAs($admin)->put("/store/update/{$surat->id}", [
            'status' => 'Pending',
            'catatan_admin' => 'Menunggu pengecekan ulang RT.',
        ]);

        $updated = $surat->fresh();
        $response->assertRedirect(route('suratindex'));
        $response->assertSessionHas('wa_status', 'Pending');
        $this->assertStringContainsString('dikembalikan ke Pending', (string) session('success'));
        $this->assertSame('Pending', $updated->status);
        $this->assertFalse((bool) $updated->is_read);
    }

    // =========================================================================
    // MODUL 2: BRANCH COVERAGE — TampilanuserController::buildWhatsappNotificationUrl()
    // =========================================================================

    public function test_wb07_whatsapp_builder_returns_null_when_phone_is_empty(): void
    {
        $surat = new Surat([
            'nama' => 'FIKRI MULYANA',
            'no_hp' => '   ',
            'status' => 'Approve',
        ]);

        $this->assertNull($this->invokeWhatsappBuilder($surat));
    }

    public function test_wb08_whatsapp_builder_normalizes_leading_zero_and_approve_template(): void
    {
        $surat = new Surat([
            'nama' => 'FIKRI MULYANA',
            'no_hp' => '0812-3456-7890',
            'no_surat' => '5',
            'permohonan' => 'Pengajuan Beasiswa Kuliah',
            'status' => 'Approve',
            'catatan_admin' => 'Bawa fotokopi KK.',
            'created_at' => Carbon::create(2026, 11, 30),
        ]);

        $url = $this->invokeWhatsappBuilder($surat, 'Surat Keterangan Tidak Mampu (SKTM)', '401');

        $this->assertNotNull($url);
        $this->assertStringStartsWith('https://wa.me/6281234567890?text=', $url);
        $decoded = rawurldecode(substr($url, strpos($url, '?text=') + 6));
        $this->assertStringContainsString('DISETUJUI (APPROVE)', $decoded);
        $this->assertStringContainsString('401/005/XI/2026', $decoded);
        $this->assertStringContainsString('Bawa fotokopi KK.', $decoded);
    }

    public function test_wb09_whatsapp_builder_normalizes_leading_eight_and_cancel_default_reason(): void
    {
        $surat = new Surat([
            'nama' => 'NANA ISKANDAR',
            'no_hp' => '81399887766',
            'permohonan' => 'Pengajuan SKTM',
            'status' => 'Cancel',
            'catatan_admin' => '',
            'created_at' => Carbon::create(2026, 11, 30),
        ]);

        $url = $this->invokeWhatsappBuilder($surat, 'Surat Keterangan Tidak Mampu (SKTM)', '401');

        $this->assertNotNull($url);
        $this->assertStringStartsWith('https://wa.me/6281399887766?text=', $url);
        $decoded = rawurldecode(substr($url, strpos($url, '?text=') + 6));
        $this->assertStringContainsString('DITOLAK / DIBATALKAN (CANCEL)', $decoded);
        $this->assertStringContainsString('Data atau keterangan pengajuan belum sesuai', $decoded);
    }

    public function test_wb10_whatsapp_builder_preserves_62_prefix_and_pending_template(): void
    {
        $surat = new Surat([
            'nama' => 'SITI RAHMAWATI',
            'no_hp' => '+62 857-1111-2222',
            'permohonan' => 'Domisili Usaha',
            'status' => 'Pending',
            'catatan_admin' => 'Sedang ditinjau Sekdes.',
            'created_at' => Carbon::create(2026, 11, 30),
        ]);

        $url = $this->invokeWhatsappBuilder($surat, 'Surat Keterangan Domisili', '470');

        $this->assertNotNull($url);
        $this->assertStringStartsWith('https://wa.me/6285711112222?text=', $url);
        $decoded = rawurldecode(substr($url, strpos($url, '?text=') + 6));
        $this->assertStringContainsString('PENDING (MENUNGGU PENINJAUAN)', $decoded);
        $this->assertStringContainsString('Sedang ditinjau Sekdes.', $decoded);
    }

    // =========================================================================
    // MODUL 3: BRANCH COVERAGE — Middleware RBAC Admin & checkuser (V(G) = 3)
    // =========================================================================

    public function test_wb11_admin_middleware_all_three_authorization_branches(): void
    {
        $middleware = new Admin();
        $request = Request::create('/surat/index', 'GET');
        $next = fn () => new Response('OK', 200);

        // Cabang 1: Tamu belum login -> Redirect /login (302)
        Auth::logout();
        $guestRes = $middleware->handle($request, $next);
        $this->assertSame(302, $guestRes->getStatusCode());
        $this->assertStringEndsWith('/login', (string) $guestRes->headers->get('Location'));

        // Cabang 2: Peran non-admin (karangtaruna) -> abort(403)
        Auth::setUser(new User(['name' => 'Pengurus KT', 'email' => 'kt@test.local', 'level' => 'karangtaruna']));
        $status403 = null;
        try {
            $middleware->handle($request, $next);
        } catch (HttpException $e) {
            $status403 = $e->getStatusCode();
        }
        $this->assertSame(403, $status403);

        // Cabang 3: Peran admin -> 200 OK
        Auth::setUser(new User(['name' => 'Admin Desa', 'email' => 'admin@test.local', 'level' => 'admin']));
        $adminRes = $middleware->handle($request, $next);
        $this->assertSame(200, $adminRes->getStatusCode());
    }

    public function test_wb12_checkuser_middleware_all_three_authorization_branches(): void
    {
        $middleware = new checkuser();
        $request = Request::create('/dashboard', 'GET');
        $next = fn () => new Response('OK', 200);

        // Cabang 1: Tamu belum login -> Redirect /login (302)
        Auth::logout();
        $guestRes = $middleware->handle($request, $next);
        $this->assertSame(302, $guestRes->getStatusCode());
        $this->assertStringEndsWith('/login', (string) $guestRes->headers->get('Location'));

        // Cabang 2: Peran user biasa -> abort(403)
        Auth::setUser(new User(['name' => 'Warga', 'email' => 'warga@test.local', 'level' => 'user']));
        $status403 = null;
        try {
            $middleware->handle($request, $next);
        } catch (HttpException $e) {
            $status403 = $e->getStatusCode();
        }
        $this->assertSame(403, $status403);

        // Cabang 3: Peran karangtaruna dan admin -> 200 OK
        Auth::setUser(new User(['name' => 'Pengurus KT', 'email' => 'kt@test.local', 'level' => 'karangtaruna']));
        $this->assertSame(200, $middleware->handle($request, $next)->getStatusCode());

        Auth::setUser(new User(['name' => 'Admin Desa', 'email' => 'admin@test.local', 'level' => 'admin']));
        $this->assertSame(200, $middleware->handle($request, $next)->getStatusCode());
    }
}
