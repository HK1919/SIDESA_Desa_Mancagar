<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use App\Models\User;
use App\Models\WargaPasswordOtp;
use App\Services\WhatsAppOtpService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class WargaPasswordResetController extends Controller
{
    public function sendOtp(Request $request, WhatsAppOtpService $waService)
    {
        $request->merge([
            'nik' => preg_replace('/\D/', '', (string) $request->input('nik', '')),
            'kk_last6' => preg_replace('/\D/', '', (string) $request->input('kk_last6', '')),
        ]);

        $validated = $request->validate([
            'nik' => 'required|digits:16',
            'kk_last6' => 'required|digits:6',
            'tanggal_lahir' => 'required|date',
        ], [
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus tepat 16 digit angka.',
            'kk_last6.required' => '6 digit terakhir No. KK wajib diisi.',
            'kk_last6.digits' => 'Masukkan tepat 6 digit terakhir Nomor KK.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
        ]);

        $penduduk = Penduduk::where('nik', $validated['nik'])->first();
        if (! $penduduk) {
            return response()->json([
                'success' => false,
                'message' => 'NIK tidak terdaftar pada Data Penduduk Desa Mancagar.',
            ], 422);
        }

        $kkDigits = preg_replace('/\D/', '', (string) ($penduduk->no_kk ?? ''));
        $kkLast6Db = strlen($kkDigits) >= 6 ? substr($kkDigits, -6) : $kkDigits;
        $dobDb = ! empty($penduduk->tanggal_lahir) ? Carbon::parse($penduduk->tanggal_lahir)->format('Y-m-d') : '';
        $dobInput = Carbon::parse($validated['tanggal_lahir'])->format('Y-m-d');

        if ($kkLast6Db !== $validated['kk_last6'] || $dobDb !== $dobInput) {
            return response()->json([
                'success' => false,
                'message' => 'Verifikasi identitas gagal. Pastikan 6 digit terakhir No. KK dan Tanggal Lahir sesuai data Kartu Keluarga Anda.',
            ], 422);
        }

        $user = User::where('nik', $validated['nik'])->where('level', 'user')->first();
        if (! $user || ! $user->has_custom_password) {
            return response()->json([
                'success' => false,
                'message' => 'Akun Anda masih memakai sandi bawaan desa (Tempat Lahir + Tanggal Lahir). Silakan langsung masuk tanpa perlu reset sandi.',
            ], 422);
        }

        if (empty($user->wa_verified_at) || empty($user->no_hp)) {
            return response()->json([
                'success' => false,
                'needs_admin' => true,
                'message' => 'Akun Anda belum memiliki nomor WhatsApp terverifikasi. Silakan hubungi Kasi Pelayanan / Admin Desa Mancagar untuk mereset akun Anda.',
            ], 422);
        }

        $phone = trim((string) $user->no_hp);

        WargaPasswordOtp::where('nik', $validated['nik'])
            ->where('purpose', 'reset_password')
            ->whereNull('used_at')
            ->update(['used_at' => Carbon::now()]);

        $otpPlain = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $otpRecord = WargaPasswordOtp::create([
            'user_id' => $user->id,
            'nik' => $validated['nik'],
            'no_hp' => $phone,
            'purpose' => 'reset_password',
            'otp_hash' => Hash::make($otpPlain),
            'attempts' => 0,
            'expires_at' => Carbon::now()->addMinutes(10),
        ]);

        $sendResult = $waService->sendOtp($phone, $penduduk->nama_lengkap ?: $user->name, $otpPlain, 'reset_password');
        if (! ($sendResult['sent'] ?? false)) {
            $otpRecord->delete();
            return response()->json([
                'success' => false,
                'message' => $sendResult['error'] ?? 'Gagal mengirim kode OTP ke WhatsApp.',
            ], 502);
        }

        $payload = [
            'success' => true,
            'masked_phone' => $sendResult['masked_phone'] ?? $waService->maskPhone($phone),
            'mode' => $sendResult['mode'] ?? 'fonnte',
            'expires_minutes' => 10,
            'message' => ($sendResult['mode'] ?? '') === 'fonnte'
                ? 'Kode OTP 6 digit telah dikirim ke WhatsApp terverifikasi ' . ($sendResult['masked_phone'] ?? '') . '.'
                : 'Mode pengujian lokal aktif (FONNTE_TOKEN belum diisi di .env).',
        ];

        if (($sendResult['mode'] ?? '') === 'demo' && ! empty($sendResult['demo_otp'])) {
            $payload['demo_otp'] = $sendResult['demo_otp'];
        }

        return response()->json($payload);
    }

    public function verifyAndReset(Request $request)
    {
        $request->merge([
            'nik' => preg_replace('/\D/', '', (string) $request->input('nik', '')),
            'otp' => preg_replace('/\D/', '', (string) $request->input('otp', '')),
        ]);

        $validated = $request->validate([
            'nik' => 'required|digits:16',
            'otp' => 'required|digits:6',
            'new_password' => 'required|string|min:8|confirmed',
        ], [
            'nik.required' => 'NIK tidak valid.',
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits' => 'Kode OTP harus 6 digit angka.',
            'new_password.required' => 'Kata sandi baru wajib diisi.',
            'new_password.min' => 'Kata sandi baru minimal 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $otpRecord = WargaPasswordOtp::where('nik', $validated['nik'])
            ->where('purpose', 'reset_password')
            ->whereNull('used_at')
            ->latest('id')
            ->first();

        if (! $otpRecord || $otpRecord->expires_at->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Kode OTP tidak ditemukan atau sudah kedaluwarsa. Silakan minta kode OTP baru.',
            ], 422);
        }

        if ($otpRecord->attempts >= 5) {
            $otpRecord->used_at = Carbon::now();
            $otpRecord->save();

            return response()->json([
                'success' => false,
                'message' => 'Terlalu banyak percobaan salah. Silakan minta kode OTP baru.',
            ], 422);
        }

        if (! Hash::check($validated['otp'], $otpRecord->otp_hash)) {
            $otpRecord->attempts = $otpRecord->attempts + 1;
            $otpRecord->save();
            $sisa = max(0, 5 - $otpRecord->attempts);

            return response()->json([
                'success' => false,
                'message' => "Kode OTP tidak sesuai. Sisa percobaan: {$sisa} kali.",
            ], 422);
        }

        $user = User::find($otpRecord->user_id);
        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Akun warga tidak ditemukan.',
            ], 404);
        }

        $otpRecord->used_at = Carbon::now();
        $otpRecord->save();

        $user->password = Hash::make($validated['new_password']);
        $user->has_custom_password = true;
        $user->setRememberToken(Str::random(60));
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Kata sandi berhasil diperbarui! Silakan masuk menggunakan NIK dan kata sandi baru Anda.',
        ]);
    }
}
