<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class StaffPasswordResetController extends Controller
{
    public const TOKEN_EXPIRE_MINUTES = 30;

    public function sendResetLink(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Alamat email pengelola wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $email = strtolower(trim($validated['email']));
        $user = User::where('email', $email)
            ->whereIn('level', ['admin', 'karangtaruna'])
            ->first();

        $genericMessage = 'Jika alamat email tersebut terdaftar sebagai pengelola aktif Desa Mancagar, tautan untuk membuat kata sandi baru (berlaku '
            . self::TOKEN_EXPIRE_MINUTES . ' menit) telah dikirim ke kotak masuk email Anda.';

        if (! $user) {
            return response()->json([
                'success' => true,
                'message' => $genericMessage,
            ]);
        }

        $token = Password::broker()->createToken($user);
        $resetUrl = route('staff.password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]);

        $mailer = (string) config('mail.default', 'log');
        $isLocalLogMode = app()->environment('local') && in_array($mailer, ['log', 'array'], true);

        try {
            Mail::send('emails.staff-password-reset', [
                'user' => $user,
                'resetUrl' => $resetUrl,
                'expiresMinutes' => self::TOKEN_EXPIRE_MINUTES,
            ], function ($message) use ($user) {
                $message->to($user->email, $user->name)
                    ->subject('Pemulihan Kata Sandi Pengelola - SIDESA Desa Mancagar');
            });
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email reset sandi pengelola', [
                'email' => $user->email,
                'error' => $e->getMessage(),
            ]);

            if (! app()->environment('local')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Layanan email sedang mengalami gangguan. Hubungi Admin Utama atau Sekretaris Desa untuk bantuan pemulihan akun.',
                ], 503);
            }

            $isLocalLogMode = true;
        }

        $payload = [
            'success' => true,
            'message' => $genericMessage,
            'expires_minutes' => self::TOKEN_EXPIRE_MINUTES,
        ];

        if ($isLocalLogMode) {
            $payload['demo_reset_url'] = $resetUrl;
        }

        return response()->json($payload);
    }

    public function showResetForm(Request $request, string $token)
    {
        return view('auth.passwords.reset', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $email = strtolower(trim((string) $request->input('email')));
        $staff = User::where('email', $email)
            ->whereIn('level', ['admin', 'karangtaruna'])
            ->first();

        if (! $staff) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Tautan pemulihan tidak valid atau akun bukan pengelola desa.']);
        }

        $status = Password::broker()->reset(
            [
                'email' => $email,
                'password' => $request->input('password'),
                'password_confirmation' => $request->input('password_confirmation'),
                'token' => $request->input('token'),
            ],
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect('/login?tab=staff')
                ->with('success', 'Kata sandi pengelola berhasil diperbarui. Silakan masuk menggunakan kata sandi baru Anda.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Tautan pemulihan tidak valid atau sudah kedaluwarsa (batas berlaku 30 menit). Silakan minta tautan baru.']);
    }

    public function changePassword(Request $request)
    {
        $user = Auth::user();

        if (! $user || ! in_array($user->level, ['admin', 'karangtaruna'], true)) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed|different:current_password',
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'new_password.required' => 'Kata sandi baru wajib diisi.',
            'new_password.min' => 'Kata sandi baru minimal 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'new_password.different' => 'Kata sandi baru harus berbeda dari kata sandi saat ini.',
        ]);

        if (! Hash::check($validated['current_password'], $user->password)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kata sandi saat ini tidak sesuai.',
                ], 422);
            }

            return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.']);
        }

        $user->forceFill([
            'password' => Hash::make($validated['new_password']),
            'remember_token' => Str::random(60),
        ])->save();

        $request->session()->regenerate();
        $request->session()->put('staff_last_activity', now()->timestamp);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kata sandi akun pengelola berhasil diperbarui.',
            ]);
        }

        return back()->with('success', 'Kata sandi akun pengelola berhasil diperbarui.');
    }
}
