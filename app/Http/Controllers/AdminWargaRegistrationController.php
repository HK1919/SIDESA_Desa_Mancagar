<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use App\Models\Surat;
use App\Models\User;
use App\Models\WargaRegistration;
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

        $waUrl = $this->buildWaUrl(
            $reg->no_hp,
            "Yth. Bapak/Ibu {$reg->nama_lengkap},\n\nPengajuan pendataan warga Anda pada portal SIDESA Desa Mancagar telah *DISETUJUI & DIVERIFIKASI*.\n\nAnda kini dapat langsung masuk di halaman Login (Tab Warga Desa) menggunakan:\nNIK : {$reg->nik}\nSandi Awal : {$defaultPass}\n\nSetelah masuk, Anda dapat mengajukan layanan surat dan mengganti kata sandi pribadi pada tab Ubah Kata Sandi.\n\nTerima kasih.\nPemerintah Desa Mancagar"
        );

        return redirect()->route('admin.warga-registrations.index')->with([
            'success' => "Data warga {$reg->nama_lengkap} (NIK {$reg->nik}) berhasil diverifikasi dan masuk ke Data Penduduk Desa Mancagar.",
            'wa_url' => $waUrl,
            'wa_nama' => $reg->nama_lengkap,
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

        $waUrl = $this->buildWaUrl(
            $reg->no_hp,
            "Yth. Bapak/Ibu {$reg->nama_lengkap},\n\nMohon maaf, pengajuan pendataan warga Anda pada portal SIDESA Desa Mancagar saat ini *BELUM DAPAT DISETUJUI*.\n\nAlasan : {$alasan}\n\nSilakan hubungi Kasi Pelayanan Kantor Balai Desa Mancagar dengan membawa KTP/KK asli untuk konfirmasi lebih lanjut.\n\nTerima kasih.\nPemerintah Desa Mancagar"
        );

        return redirect()->route('admin.warga-registrations.index')->with([
            'success' => "Pengajuan warga {$reg->nama_lengkap} telah ditolak.",
            'wa_url' => $waUrl,
            'wa_nama' => $reg->nama_lengkap,
        ]);
    }

    public function destroy($id)
    {
        $reg = WargaRegistration::findOrFail($id);
        if ($reg->foto_ktp && Storage::disk('public')->exists($reg->foto_ktp)) {
            Storage::disk('public')->delete($reg->foto_ktp);
        }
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
