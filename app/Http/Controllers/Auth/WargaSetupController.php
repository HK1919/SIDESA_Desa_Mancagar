<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\WargaPasswordOtp;
use App\Services\WhatsAppOtpService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class WargaSetupController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        if (! $user || ! $user->isUser()) {
            return redirect()->route('dashboard');
        }

        if (! $user->needsCitizenSecuritySetup()) {
            return redirect()->route('surat');
        }

        return view('auth.warga_setup', [
            'user' => $user,
            'waVerified' => ! empty($user->wa_verified_at) && ! empty($user->no_hp),
            'hasCustomPassword' => (bool) $user->has_custom_password,
        ]);
    }

    public function sendWaOtp(Request $request, WhatsAppOtpService $waService)
    {
        $user = Auth::user();
        abort_unless($user && $user->isUser(), 403);

        $request->merge([
            'no_hp' => preg_replace('/[^0-9]/', '', (string) $request->input('no_hp', '')),
        ]);

        $validated = $request->validate([
            'no_hp' => 'required|digits_between:9,15',
        ], [
            'no_hp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_hp.digits_between' => 'Nomor WhatsApp harus terdiri dari 9 hingga 15 digit angka (contoh: 081234567890).',
        ]);

        $phone = $validated['no_hp'];
        $nik = (string) ($user->nik ?: ('USER-' . $user->id));

        WargaPasswordOtp::where('user_id', $user->id)
            ->where('purpose', 'verify_wa')
            ->whereNull('used_at')
            ->update(['used_at' => Carbon::now()]);

        $otpPlain = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $otpRecord = WargaPasswordOtp::create([
            'user_id' => $user->id,
            'nik' => $nik,
            'no_hp' => $phone,
            'purpose' => 'verify_wa',
            'otp_hash' => Hash::make($otpPlain),
            'attempts' => 0,
            'expires_at' => Carbon::now()->addMinutes(10),
        ]);

        $sendResult = $waService->sendOtp($phone, $user->name ?: 'Warga Desa', $otpPlain, 'verify_wa');
        if (! ($sendResult['sent'] ?? false)) {
            $otpRecord->delete();
            return response()->json([
                'success' => false,
                'message' => $sendResult['error'] ?? 'Gagal mengirim OTP ke WhatsApp.',
            ], 502);
        }

        $payload = [
            'success' => true,
            'masked_phone' => $sendResult['masked_phone'] ?? $waService->maskPhone($phone),
            'mode' => $sendResult['mode'] ?? 'fonnte',
            'message' => ($sendResult['mode'] ?? '') === 'fonnte'
                ? 'Kode OTP 6 digit telah dikirim ke WhatsApp ' . ($sendResult['masked_phone'] ?? '') . '.'
                : 'Mode pengujian lokal aktif (FONNTE_TOKEN belum diisi di .env).',
        ];

        if (($sendResult['mode'] ?? '') === 'demo' && ! empty($sendResult['demo_otp'])) {
            $payload['demo_otp'] = $sendResult['demo_otp'];
        }

        return response()->json($payload);
    }

    public function verifyWaOtp(Request $request)
    {
        $user = Auth::user();
        abort_unless($user && $user->isUser(), 403);

        $request->merge([
            'otp' => preg_replace('/\D/', '', (string) $request->input('otp', '')),
        ]);

        $validated = $request->validate([
            'otp' => 'required|digits:6',
        ], [
            'otp.required' => 'Kode OTP 6 digit wajib diisi.',
            'otp.digits' => 'Kode OTP harus terdiri dari tepat 6 digit angka.',
        ]);

        $otpRecord = WargaPasswordOtp::where('user_id', $user->id)
            ->where('purpose', 'verify_wa')
            ->whereNull('used_at')
            ->latest('id')
            ->first();

        if (! $otpRecord || $otpRecord->expires_at->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Kode OTP tidak ditemukan atau sudah kedaluwarsa. Silakan kirim ulang OTP.',
            ], 422);
        }

        if ($otpRecord->attempts >= 5) {
            $otpRecord->used_at = Carbon::now();
            $otpRecord->save();
            return response()->json([
                'success' => false,
                'message' => 'Terlalu banyak percobaan salah. Silakan kirim ulang kode OTP baru.',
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

        $otpRecord->used_at = Carbon::now();
        $otpRecord->save();

        $user->no_hp = $otpRecord->no_hp;
        $user->wa_verified_at = Carbon::now();
        $user->save();

        return response()->json([
            'success' => true,
            'no_hp' => $user->no_hp,
            'needs_password' => ! $user->has_custom_password,
            'redirect_url' => $user->has_custom_password ? route('surat') : null,
            'message' => 'Nomor WhatsApp ' . $user->no_hp . ' berhasil diverifikasi!',
        ]);
    }

    public function completePasswordSetup(Request $request)
    {
        $user = Auth::user();
        abort_unless($user && $user->isUser(), 403);

        if (empty($user->wa_verified_at) || empty($user->no_hp)) {
            return back()->withErrors(['no_hp' => 'Silakan selesaikan verifikasi nomor WhatsApp terlebih dahulu sebelum menyimpan kata sandi baru.']);
        }

        $validated = $request->validate([
            'new_password' => 'required|string|min:8|confirmed',
        ], [
            'new_password.required' => 'Kata sandi pribadi baru wajib diisi.',
            'new_password.min' => 'Kata sandi baru minimal 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user->password = Hash::make($validated['new_password']);
        $user->has_custom_password = true;
        $user->setRememberToken(Str::random(60));
        $user->save();

        return redirect()->route('surat')
            ->with('status', 'Akun warga berhasil diamankan! Nomor WhatsApp terverifikasi dan kata sandi pribadi baru sudah aktif.');
    }

    public function cancel(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
