<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use App\Models\WargaRegistration;
use Illuminate\Http\Request;

class UserRegisterController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->merge([
            'nik' => preg_replace('/\D/', '', (string) $request->input('nik', '')),
            'no_kk' => preg_replace('/\D/', '', (string) $request->input('no_kk', '')),
            'no_hp' => preg_replace('/[^0-9+]/', '', (string) $request->input('no_hp', '')),
        ]);

        $validated = $request->validate([
            'nik' => 'required|digits:16',
            'no_kk' => 'required|digits:16',
            'nama_lengkap' => 'required|string|max:150',
            'jenis_kelamin' => 'required|in:LK,P',
            'hubungan' => 'required|string|max:60',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date|before_or_equal:today',
            'status_kawin' => 'required|string|max:50',
            'pekerjaan' => 'nullable|string|max:100',
            'dusun' => 'required|string|max:80',
            'rt' => 'required|string|max:10',
            'rw' => 'required|string|max:10',
            'no_hp' => 'required|string|min:9|max:20',
        ], [
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari tepat 16 digit angka.',
            'no_kk.required' => 'Nomor KK wajib diisi.',
            'no_kk.digits' => 'Nomor KK harus terdiri dari tepat 16 digit angka.',
            'nama_lengkap.required' => 'Nama lengkap sesuai KTP wajib diisi.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'dusun.required' => 'Dusun wajib dipilih.',
            'rt.required' => 'RT wajib diisi.',
            'rw.required' => 'RW wajib diisi.',
            'no_hp.required' => 'Nomor WhatsApp aktif wajib diisi agar Admin Desa dapat mengabari hasil verifikasi.',
        ]);

        // 1. Jika NIK sudah ada di Data Penduduk, warga tidak perlu daftar -> langsung login saja!
        if (Penduduk::where('nik', $validated['nik'])->exists()) {
            return redirect()->route('login')
                ->with('info', 'NIK Anda sudah tercatat di Data Penduduk Desa Mancagar. Anda tidak perlu mendaftar, silakan langsung masuk memakai NIK dan sandi bawaan (TempatLahir + TanggalLahir DDMMYYYY).');
        }

        // 2. Cegah duplikasi pengajuan pending untuk NIK yang sama
        if (WargaRegistration::where('nik', $validated['nik'])->where('status', 'pending')->exists()) {
            return redirect()->route('login')
                ->with('info', 'Pengajuan pendataan untuk NIK Anda sedang dalam antrean verifikasi Admin Desa. Silakan tunggu konfirmasi melalui WhatsApp.');
        }

        WargaRegistration::create([
            'nik' => $validated['nik'],
            'no_kk' => $validated['no_kk'],
            'nama_lengkap' => strtoupper(trim($validated['nama_lengkap'])),
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'hubungan' => $validated['hubungan'],
            'tempat_lahir' => ucwords(strtolower(trim($validated['tempat_lahir']))),
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'status_kawin' => $validated['status_kawin'],
            'pekerjaan' => $validated['pekerjaan'] ? ucwords(strtolower(trim($validated['pekerjaan']))) : 'Belum Bekerja',
            'dusun' => $validated['dusun'],
            'rt' => str_pad(preg_replace('/\D/', '', $validated['rt']) ?: '01', 2, '0', STR_PAD_LEFT),
            'rw' => str_pad(preg_replace('/\D/', '', $validated['rw']) ?: '01', 2, '0', STR_PAD_LEFT),
            'no_hp' => $validated['no_hp'],
            'foto_ktp' => null,
            'status' => 'pending',
        ]);

        return redirect()->route('login')->with(
            'success',
            'Pengajuan pendataan warga berhasil dikirim! Setelah diverifikasi Admin Desa Mancagar, Anda dapat langsung masuk menggunakan NIK dan kata sandi awal TempatLahir + DDMMYYYY.'
        );
    }
}
