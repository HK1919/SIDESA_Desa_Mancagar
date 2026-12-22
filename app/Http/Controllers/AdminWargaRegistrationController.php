<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use App\Models\Surat;
use App\Models\User;
use App\Models\WargaRegistration;
use App\Services\WhatsAppOtpService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminWargaRegistrationController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->query('status', '');
        $query = WargaRegistration::with('reviewer')
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 WHEN status = 'approved' THEN 1 ELSE 2 END")
            ->orderByDesc('created_at');

        if (in_array($statusFilter, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $statusFilter);
        }

        $registrations = $query->paginate(15)->withQueryString();
        $pendingCount = WargaRegistration::where('status', 'pending')->count();

        return view('warga_registrations.index', array_merge(
            compact('registrations', 'pendingCount', 'statusFilter'),
            Surat::unreadNavbarData()
        ));
    }

    public function approve(Request $request, $id)
    {
        $reg = WargaRegistration::findOrFail($id);

        if ($reg->status === 'approved') {
            return redirect()->route('admin.warga-registrations.index')
                ->with('info', 'Pengajuan warga ini sudah disetujui sebelumnya.');
        }

        $defaultPass = '';

        DB::transaction(function () use ($reg, &$defaultPass) {
            $penduduk = Penduduk::updateOrCreate(
                ['nik' => $reg->nik],
                [
                    'no_kk' => $reg->no_kk,
                    'nama_lengkap' => $reg->nama_lengkap,
                    'jenis_kelamin' => $reg->jenis_kelamin,
                    'hubungan' => $reg->hubungan ?: 'Kpl. Keluarga',
                    'tempat_lahir' => $reg->tempat_lahir,
                    'tanggal_lahir' => $reg->tanggal_lahir ? Carbon::parse($reg->tanggal_lahir)->format('Y-m-d') : null,
                    'status' => $reg->status_kawin ?: 'Belum Kawin',
                    'pendidikan' => $reg->pendidikan ?: 'Tamat SLTA',
                    'pekerjaan' => $reg->pekerjaan ?: 'Belum Bekerja',
                    'dusun' => $reg->dusun,
                    'rt' => $reg->rt,
                    'rw' => $reg->rw,
                    'desa' => 'Mancagar',
                ]
            );

            $defaultPass = User::buildDefaultCitizenPassword($penduduk);

            $reg->status = 'approved';
            $reg->catatan_admin = trim((string) request()->input('catatan_admin', '')) ?: 'Data diverifikasi dan ditambahkan ke Data Penduduk Desa Mancagar.';
            $reg->reviewed_by = Auth::id();
            $reg->reviewed_at = Carbon::now();
            $reg->save();
        });

        Cache::forget('homepage.summary.v1');

        $waMessage = "*SIDESA Desa Mancagar*\n\n"
            . "Yth. Bapak/Ibu {$reg->nama_lengkap},\n\n"
            . "Kabar baik, pengajuan pendataan warga Anda telah *disetujui*. Anda kini dapat masuk ke portal SIDESA (Tab *Warga Desa*) menggunakan:\n"
            . "NIK: {$reg->nik}\n"
            . "Sandi Awal: {$defaultPass}\n\n"
            . "Buka SIDESA: " . url('/login') . "\n\n"
            . "Terima kasih,\nPemerintah Desa Mancagar";

        $waResult = ! empty($reg->no_hp)
            ? app(WhatsAppOtpService::class)->sendMessage((string) $reg->no_hp, $waMessage, "Approval Warga #{$reg->id}")
            : ['sent' => false];
        $autoSent = (bool) ($waResult['sent'] ?? false);
        $waUrl = $this->buildWaUrl($reg->no_hp, $waMessage);
        $suffix = $autoSent
            ? " Notifikasi WhatsApp otomatis terkirim ke {$reg->no_hp}."
            : (! empty($reg->no_hp) ? " Pengiriman WA otomatis gagal, silakan cek koneksi device Fonnte." : '');

        return redirect()->route('admin.warga-registrations.index')->with([
            'success' => "Data warga {$reg->nama_lengkap} (NIK {$reg->nik}) berhasil diverifikasi dan masuk ke Data Penduduk Desa Mancagar.{$suffix}",
            'wa_url' => $waUrl,
            'wa_nama' => $reg->nama_lengkap,
            'wa_auto_sent' => $autoSent,
        ]);
    }

    public function reject(Request $request, $id)
    {
        $reg = WargaRegistration::findOrFail($id);
        $alasan = trim((string) $request->input('catatan_admin', ''));
        if ($alasan === '') {
            $alasan = 'Data tidak sesuai dengan administrasi kependudukan Desa Mancagar.';
        }

        $reg->status = 'rejected';
        $reg->catatan_admin = $alasan;
        $reg->reviewed_by = Auth::id();
        $reg->reviewed_at = Carbon::now();
        $reg->save();

        $waMessage = "*SIDESA Desa Mancagar*\n\n"
            . "Yth. Bapak/Ibu {$reg->nama_lengkap},\n\n"
            . "Mohon maaf, pengajuan pendataan warga Anda belum dapat kami setujui saat ini.\n"
            . "Catatan: {$alasan}\n\n"
            . "Silakan konfirmasi ke Kantor Balai Desa Mancagar pada jam kerja (Senin-Jumat, 08.00-15.00 WIB) dengan membawa KTP/KK asli.\n\n"
            . "Terima kasih,\nPemerintah Desa Mancagar";

        $waResult = ! empty($reg->no_hp)
            ? app(WhatsAppOtpService::class)->sendMessage((string) $reg->no_hp, $waMessage, "Penolakan Warga #{$reg->id}")
            : ['sent' => false];
        $autoSent = (bool) ($waResult['sent'] ?? false);
        $waUrl = $this->buildWaUrl($reg->no_hp, $waMessage);
        $suffix = $autoSent
            ? " Notifikasi WhatsApp otomatis terkirim ke {$reg->no_hp}."
            : (! empty($reg->no_hp) ? " Pengiriman WA otomatis gagal, silakan cek koneksi device Fonnte." : '');

        return redirect()->route('admin.warga-registrations.index')->with([
            'success' => "Pengajuan warga {$reg->nama_lengkap} telah ditolak.{$suffix}",
            'wa_url' => $waUrl,
            'wa_nama' => $reg->nama_lengkap,
            'wa_auto_sent' => $autoSent,
        ]);
    }

    public function destroy($id)
    {
        $reg = WargaRegistration::findOrFail($id);
        $reg->delete();

        return redirect()->route('admin.warga-registrations.index')->with('success', 'Riwayat pengajuan warga berhasil dihapus.');
    }

    private function buildWaUrl(?string $hp, string $text): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $hp);
        if ($digits === '') {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        return 'https://wa.me/' . $digits . '?text=' . rawurlencode($text);
    }
}
