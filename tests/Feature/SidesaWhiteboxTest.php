<?php

namespace Tests\Feature;

use App\Http\Controllers\TampilanuserController;
use App\Http\Middleware\Admin;
use App\Http\Middleware\checkuser;
use App\Http\Middleware\StaffIdleTimeout;
use App\Models\ELearningModule;
use App\Models\Surat;
use App\Models\User;
use App\Services\QuizGeneratorService;
use App\Services\SuratDocumentService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use ReflectionMethod;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

/**
 * Pengujian Whitebox (Basis Path Testing & Branch Coverage) — Aplikasi SIDESA Desa Mancagar.
 *
 * Modul 1 (WB-01 s.d. WB-07): TampilanuserController::processSuratReview() — 7 jalur independen layak (N=16, E=22, P=7 -> V(G)=8).
 * Modul 2 (WB-08 s.d. WB-10): TampilanuserController::dispatchApprovalWhatsapp() & buildWhatsappNotificationUrl() — cabang Fonnte API & normalisasi WA.
 * Modul 3 (WB-11): SuratDocumentService — masking NIK, penomoran Romawi, dan token verifikasi QR.
 * Modul 4 (WB-12 s.d. WB-14): Middleware RBAC Admin, checkuser, dan StaffIdleTimeout (30 menit).
 * Modul 5 (WB-15): QuizGeneratorService::generateLocally() — jaminan fallback deterministik 10 soal pilihan ganda.
 */
class SidesaWhiteboxTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        // Pastikan pengujian tidak pernah mengirim pesan WhatsApp sungguhan ke jaringan eksternal
        config(['services.fonnte.token' => '']);
    }

    private function getAdminUser(): User
    {
        $admin = User::where('level', 'admin')->first();
        $this->assertNotNull($admin, 'Akun admin harus tersedia pada db_sidesa.');

        return $admin;
    }

    private function getSampleSktm(): Surat
    {
        $surat = Surat::sktm()->orderBy('id')->first();
        $this->assertNotNull($surat, 'Minimal satu baris surat SKTM harus tersedia pada db_sidesa.');

        return $surat;
    }

    private function invokeWhatsappBuilder(Surat $surat, string $label = 'Surat Keterangan Tidak Mampu', string $kode = '401'): ?string
    {
        $controller = new TampilanuserController();
        $method = new ReflectionMethod(TampilanuserController::class, 'buildWhatsappNotificationUrl');
        $method->setAccessible(true);

        return $method->invoke($controller, $surat, $label, $kode);
    }

    private function invokeWhatsappDispatch(Surat $surat, string $status, string $label = 'Surat Keterangan Tidak Mampu', string $message = 'Pesan uji'): array
    {
        $controller = new TampilanuserController();
        $method = new ReflectionMethod(TampilanuserController::class, 'dispatchApprovalWhatsapp');
        $method->setAccessible(true);

        return $method->invoke($controller, $surat, $status, $label, $message);
    }

    // =========================================================================
    // MODUL 1: BASIS PATH TESTING — TampilanuserController::processSuratReview()
    // Flowgraph: N = 16, E = 22, P = 7 -> Cyclomatic Complexity V(G) = 8
    // (7 Feasible Independent Paths + 1 Infeasible Path)
    // =========================================================================

    public function test_wb01_path1_invalid_status_is_rejected(): void
    {
        // Jalur 1: 1 -> 2 -> 16 (P1 = True)
        $admin = $this->getAdminUser();
        $surat = $this->getSampleSktm();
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
        // Jalur 2: 1 -> 3 -> 4 -> 5 -> 16 (P1=F, P2=T, P3=T)
        $admin = $this->getAdminUser();
        $surat = $this->getSampleSktm();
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

    public function test_wb03_path3_approve_generates_no_surat_and_verification_token(): void
    {
        // Jalur 3: 1 -> 3 -> 4 -> 6 -> 7 -> 8 -> 9 -> 10 -> 11 -> 15 -> 16 (P4=T, P5=T)
        $admin = $this->getAdminUser();
        $surat = $this->getSampleSktm();
        $surat->update([
            'status' => 'Pending',
            'no_surat' => '',
            'verification_token' => null,
            'no_hp' => '081234567890',
        ]);

        $response = $this->actingAs($admin)->put("/store/update/{$surat->id}", [
            'status' => 'Approve',
            'cek_data_diri' => '1',
            'cek_perihal' => '1',
            'cek_keterangan' => '1',
            'catatan_admin' => 'Berkas lengkap, siap diunduh mandiri.',
        ]);

        $updated = $surat->fresh();
        $response->assertRedirect(route('suratindex'));
        $response->assertSessionHas('success');
        $response->assertSessionHas('wa_status', 'Approve');
        $this->assertStringContainsString('https://wa.me/6281234567890', (string) session('wa_url'));
        $this->assertSame('Approve', $updated->status);
        $this->assertNotEmpty($updated->no_surat);
        $this->assertStringStartsWith('MNC-', (string) $updated->verification_token);
        $this->assertSame(16, strlen((string) $updated->verification_token));
        $this->assertTrue((bool) $updated->is_read);
        $this->assertSame($admin->id, $updated->reviewed_by);
        $this->assertNotNull($updated->reviewed_at);
    }

    public function test_wb04_path4_approve_preserves_existing_no_surat_and_creates_token(): void
    {
        // Jalur 4: 1 -> 3 -> 4 -> 6 -> 8 -> 9 -> 10 -> 11 -> 15 -> 16 (P4=F, P5=T)
        $admin = $this->getAdminUser();
        $surat = $this->getSampleSktm();
        $surat->update([
            'status' => 'Pending',
            'no_surat' => '042',
            'verification_token' => null,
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
        $this->assertStringStartsWith('MNC-', (string) $updated->verification_token);
    }

    public function test_wb05_path5_approve_preserves_both_no_surat_and_existing_token(): void
    {
        // Jalur 5: 1 -> 3 -> 4 -> 6 -> 8 -> 10 -> 11 -> 15 -> 16 (P4=F, P5=F)
        $admin = $this->getAdminUser();
        $surat = $this->getSampleSktm();
        $fixedToken = 'MNC-FIXEDTOKEN12';
        $surat->update([
            'status' => 'Pending',
            'no_surat' => '055',
            'verification_token' => $fixedToken,
            'no_hp' => '081234567890',
        ]);

        $response = $this->actingAs($admin)->put("/store/update/{$surat->id}", [
            'status' => 'Approve',
            'cek_data_diri' => '1',
            'cek_perihal' => '1',
            'cek_keterangan' => '1',
        ]);

        $updated = $surat->fresh();
        $response->assertRedirect(route('suratindex'));
        $this->assertSame('Approve', $updated->status);
        $this->assertSame('055', $updated->no_surat);
        $this->assertSame($fixedToken, $updated->verification_token);
    }

    public function test_wb06_path6_cancel_status_bypasses_checklist_and_marks_read(): void
    {
        // Jalur 6: 1 -> 3 -> 10 -> 12 -> 13 -> 15 -> 16 (P1=F, P2=F, P6=F, P7=T)
        $admin = $this->getAdminUser();
        $surat = $this->getSampleSktm();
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

    public function test_wb07_path7_pending_status_resets_is_read_to_false(): void
    {
        // Jalur 7: 1 -> 3 -> 10 -> 12 -> 14 -> 15 -> 16 (P1=F, P2=F, P6=F, P7=F)
        $admin = $this->getAdminUser();
        $surat = $this->getSampleSktm();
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
    // MODUL 2: BRANCH COVERAGE — dispatchApprovalWhatsapp() & buildWhatsappNotificationUrl()
    // =========================================================================

    public function test_wb08_dispatch_approval_whatsapp_all_four_branches(): void
    {
        $surat = new Surat(['id' => 99, 'no_hp' => '081234567890']);

        // Cabang 1: Non-Approve -> lewati pengiriman otomatis
        $skip = $this->invokeWhatsappDispatch($surat, 'Cancel');
        $this->assertFalse($skip['auto_sent']);
        $this->assertSame('', $skip['suffix']);

        // Cabang 2: Approve tetapi FONNTE_TOKEN kosong -> mode unconfigured
        config(['services.fonnte.token' => '']);
        $unconf = $this->invokeWhatsappDispatch($surat, 'Approve');
        $this->assertFalse($unconf['auto_sent']);
        $this->assertStringContainsString('FONNTE_TOKEN', $unconf['suffix']);

        // Cabang 3 & 4: Approve + Fonnte HTTP sukses lalu gagal -> uji berurutan dengan fakeSequence
        config(['services.fonnte.token' => 'dummy-token-test']);
        Http::fake([
            'https://api.fonnte.com/*' => Http::sequence()
                ->push(['status' => true, 'detail' => 'sent'], 200)
                ->push(['status' => false, 'reason' => 'invalid token'], 401),
        ]);
        $sent = $this->invokeWhatsappDispatch($surat, 'Approve');
        $this->assertTrue($sent['auto_sent']);
        $this->assertStringContainsString('Notifikasi WhatsApp otomatis terkirim', $sent['suffix']);

        $failed = $this->invokeWhatsappDispatch($surat, 'Approve');
        $this->assertFalse($failed['auto_sent']);
        $this->assertStringContainsString('Pengiriman WA otomatis gagal', $failed['suffix']);
    }

    public function test_wb09_whatsapp_builder_empty_phone_and_leading_zero_approve_template(): void
    {
        $emptySurat = new Surat(['nama' => 'FIKRI MULYANA', 'no_hp' => '   ', 'status' => 'Approve']);
        $this->assertNull($this->invokeWhatsappBuilder($emptySurat));

        $surat = new Surat([
            'nama' => 'FIKRI MULYANA',
            'nik' => '3208100101940060',
            'no_hp' => '0812-3456-7890',
            'no_surat' => '5',
            'permohonan' => 'Pengajuan Beasiswa Kuliah',
            'status' => 'Approve',
            'catatan_admin' => 'Silakan unduh PDF resmi.',
            'created_at' => Carbon::create(2026, 11, 30),
        ]);

        $url = $this->invokeWhatsappBuilder($surat, 'Surat Keterangan Tidak Mampu', '401');

        $this->assertNotNull($url);
        $this->assertStringStartsWith('https://wa.me/6281234567890?text=', $url);
        $decoded = rawurldecode(substr($url, strpos($url, '?text=') + 6));
        $this->assertStringContainsString('DISETUJUI dan resmi terbit', $decoded);
        $this->assertStringContainsString('401/005/XI/2026', $decoded);
        $this->assertStringContainsString('DICETAK MANDIRI', $decoded);
        $this->assertStringContainsString('Silakan unduh PDF resmi.', $decoded);
    }

    public function test_wb10_whatsapp_builder_leading_eight_cancel_and_62_pending_templates(): void
    {
        $cancelSurat = new Surat([
            'nama' => 'NANA ISKANDAR',
            'no_hp' => '81399887766',
            'permohonan' => 'Pengajuan SKTM',
            'status' => 'Cancel',
            'catatan_admin' => '',
            'created_at' => Carbon::create(2026, 11, 30),
        ]);
        $cancelUrl = $this->invokeWhatsappBuilder($cancelSurat, 'Surat Keterangan Tidak Mampu', '401');
        $this->assertStringStartsWith('https://wa.me/6281399887766?text=', (string) $cancelUrl);
        $cancelText = rawurldecode(substr((string) $cancelUrl, strpos((string) $cancelUrl, '?text=') + 6));
        $this->assertStringContainsString('BELUM DAPAT DISETUJUI', $cancelText);
        $this->assertStringContainsString('Data atau keterangan pengajuan belum sesuai', $cancelText);

        $pendingSurat = new Surat([
            'nama' => 'SITI RAHMAWATI',
            'no_hp' => '+62 857-1111-2222',
            'permohonan' => 'Domisili Usaha',
            'status' => 'Pending',
            'catatan_admin' => 'Sedang ditinjau Sekdes.',
            'created_at' => Carbon::create(2026, 11, 30),
        ]);
        $pendingUrl = $this->invokeWhatsappBuilder($pendingSurat, 'Surat Keterangan Domisili', '470');
        $this->assertStringStartsWith('https://wa.me/6285711112222?text=', (string) $pendingUrl);
        $pendingText = rawurldecode(substr((string) $pendingUrl, strpos((string) $pendingUrl, '?text=') + 6));
        $this->assertStringContainsString('MENUNGGU PENINJAUAN', $pendingText);
        $this->assertStringContainsString('Sedang ditinjau Sekdes.', $pendingText);
    }

    // =========================================================================
    // MODUL 3: BRANCH COVERAGE — SuratDocumentService (Masking NIK, Nomor, Token QR)
    // =========================================================================

    public function test_wb11_surat_document_service_masking_numbering_and_token_guards(): void
    {
        $service = new SuratDocumentService();

        // Cabang masking NIK (>= 10 digit, pendek, kosong)
        $this->assertSame('320810******0060', $service->maskNik('3208100101940060'));
        $this->assertSame('12345', $service->maskNik('12345'));
        $this->assertSame('-', $service->maskNik(''));

        // Format nomor surat Romawi otomatis
        $doc = new Surat([
            'no_surat' => '7',
            'status' => 'Pending',
            'created_at' => Carbon::create(2026, 12, 22),
        ]);
        $this->assertSame('401 / 007 / XII / 2026', $service->formatNomorSurat($doc, '401'));

        // Guard token: Pending -> null, Approve dengan token sudah ada -> kembalikan token
        $this->assertNull($service->ensureVerificationToken($doc));
        $doc->status = 'Approve';
        $doc->verification_token = 'MNC-ABCDEF123456';
        $this->assertSame('MNC-ABCDEF123456', $service->ensureVerificationToken($doc));
    }

    // =========================================================================
    // MODUL 4: BRANCH COVERAGE — Middleware RBAC Admin, checkuser & StaffIdleTimeout
    // =========================================================================

    public function test_wb12_admin_middleware_all_three_authorization_branches(): void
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

    public function test_wb13_checkuser_middleware_all_three_authorization_branches(): void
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

    public function test_wb14_staff_idle_timeout_middleware_active_web_expired_and_json_expired(): void
    {
        $middleware = new StaffIdleTimeout();
        $next = fn () => new Response('OK', 200);
        $staff = new User(['name' => 'Admin Desa', 'email' => 'admindesa.mancagar@gmail.com', 'level' => 'admin']);

        // Cabang 1: Aktivitas masih dalam batas 30 menit -> lolos 200 OK
        Auth::setUser($staff);
        $reqActive = Request::create('/dashboard', 'GET');
        $sessionActive = app('session')->driver();
        $sessionActive->start();
        $sessionActive->put('staff_last_activity', now()->subMinutes(10)->timestamp);
        $reqActive->setLaravelSession($sessionActive);
        $this->assertSame(200, $middleware->handle($reqActive, $next)->getStatusCode());

        // Cabang 2: Idle > 30 menit pada permintaan web -> logout & redirect /login?tab=staff (302)
        Auth::setUser($staff);
        $reqExpiredWeb = Request::create('/dashboard', 'GET');
        $sessionWeb = app('session')->driver();
        $sessionWeb->start();
        $sessionWeb->put('staff_last_activity', now()->subMinutes(35)->timestamp);
        $reqExpiredWeb->setLaravelSession($sessionWeb);
        $webRes = $middleware->handle($reqExpiredWeb, $next);
        $this->assertSame(302, $webRes->getStatusCode());
        $this->assertStringContainsString('/login?tab=staff', (string) $webRes->headers->get('Location'));

        // Cabang 3: Idle > 30 menit pada permintaan JSON -> 401 Unauthorized
        Auth::setUser($staff);
        $reqExpiredJson = Request::create('/pengelola/ganti-sandi', 'POST', [], [], [], ['HTTP_ACCEPT' => 'application/json']);
        $sessionJson = app('session')->driver();
        $sessionJson->start();
        $sessionJson->put('staff_last_activity', now()->subMinutes(35)->timestamp);
        $reqExpiredJson->setLaravelSession($sessionJson);
        $jsonRes = $middleware->handle($reqExpiredJson, $next);
        $this->assertSame(401, $jsonRes->getStatusCode());
    }

    // =========================================================================
    // MODUL 5: BRANCH COVERAGE — QuizGeneratorService::generateLocally()
    // =========================================================================

    public function test_wb15_quiz_generator_local_fallback_always_produces_ten_valid_mcqs(): void
    {
        $service = new QuizGeneratorService();
        $module = new ELearningModule([
            'judul' => 'Pengolahan Limbah Organik Rumah Tangga',
            'kategori' => 'Pengolahan Limbah',
            'ringkasan' => 'Panduan praktis mengolah sampah dapur desa menjadi kompos bernilai guna.',
            'konten' => '<h2>Pemilahan Sampah</h2><ul><li>Kompos Organik: Pupuk alami dari sisa sayuran dan dedaunan rumah tangga.</li><li>Minyak Jelantah: Limbah minyak goreng bekas yang dapat diolah menjadi sabun atau lilin aromaterapi.</li></ul><p>Penerapan pemilahan sampah sejak dari dapur membantu menjaga kebersihan lingkungan keluarga desa.</p>',
        ]);

        $items = $service->generateLocally($module, 10);

        $this->assertCount(10, $items);
        foreach ($items as $item) {
            $this->assertNotEmpty($item['pertanyaan']);
            $this->assertNotEmpty($item['opsi_a']);
            $this->assertNotEmpty($item['opsi_b']);
            $this->assertNotEmpty($item['opsi_c']);
            $this->assertNotEmpty($item['opsi_d']);
            $this->assertContains($item['jawaban_benar'], ['a', 'b', 'c', 'd']);
        }
    }
}
