<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use App\Models\User;
use App\Models\WargaRegistration;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function login(Request $request)
    {
        $mode = $request->input('login_mode', 'warga');

        if ($mode === 'warga') {
            return $this->loginWarga($request);
        }

        return $this->loginStaff($request);
    }

    protected function loginWarga(Request $request)
    {
        $request->merge([
            'nik' => preg_replace('/\D/', '', (string) $request->input('nik', '')),
        ]);

        $request->validate([
            'nik' => 'required|digits:16',
            'password' => 'required|string',
        ], [
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari tepat 16 digit angka.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (method_exists($this, 'hasTooManyLoginAttempts') && $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);
            return $this->sendLockoutResponse($request);
        }

        $nik = (string) $request->input('nik');
        $password = (string) $request->input('password');

        $penduduk = Penduduk::where('nik', $nik)->first();
        if (! $penduduk) {
            $this->incrementLoginAttempts($request);
            throw ValidationException::withMessages([
                'nik' => ['NIK tidak terdaftar dalam Data Penduduk Desa Mancagar. Layanan surat hanya tersedia bagi warga Desa Mancagar.'],
            ]);
        }

        $user = User::where('nik', $nik)->first();

        if ($user) {
            if ($user->level !== 'user') {
                $this->incrementLoginAttempts($request);
                throw ValidationException::withMessages([
                    'nik' => ['Akun ini terdaftar sebagai pengelola. Silakan masuk melalui tab Pengelola Desa.'],
                ]);
            }

            $valid = false;
            if ($user->has_custom_password) {
                $valid = Hash::check($password, $user->password);
            } else {
                $valid = Hash::check($password, $user->password)
                    || User::matchesDefaultCitizenPassword($penduduk, $password);
            }

            if (! $valid) {
                $this->incrementLoginAttempts($request);
                throw ValidationException::withMessages([
                    'password' => ['Kata sandi tidak sesuai. Jika belum pernah mengubah sandi, gunakan format TempatLahir + TanggalLahir (contoh: Kuningan11062004).'],
                ]);
            }

            if ($penduduk->nama_lengkap && $user->name !== $penduduk->nama_lengkap) {
                $user->name = $penduduk->nama_lengkap;
                $user->save();
            }
        } else {
            if (! User::matchesDefaultCitizenPassword($penduduk, $password)) {
                $this->incrementLoginAttempts($request);
                throw ValidationException::withMessages([
                    'password' => ['Kata sandi tidak sesuai. Untuk login pertama, gunakan format TempatLahir + TanggalLahir (DDMMYYYY), contoh: Kuningan11062004.'],
                ]);
            }

            $internalEmail = $nik . '@warga.mancagar.desa.id';
            if (User::where('email', $internalEmail)->exists()) {
                $internalEmail = $nik . '_' . time() . '@warga.mancagar.desa.id';
            }

            $regPhone = WargaRegistration::where('nik', $nik)->whereNotNull('no_hp')->latest('id')->value('no_hp');

            $user = User::create([
                'nik' => $nik,
                'name' => $penduduk->nama_lengkap ?: ('Warga ' . $nik),
                'email' => $internalEmail,
                'no_hp' => $regPhone ?: null,
                'password' => Hash::make(User::buildDefaultCitizenPassword($penduduk)),
                'has_custom_password' => false,
                'level' => 'user',
            ]);
        }

        $this->clearLoginAttempts($request);
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        if ($user->needsCitizenSecuritySetup()) {
            return redirect()->route('warga.setup.show');
        }

        return redirect()->intended(route('surat'));
    }

    protected function loginStaff(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Alamat email pengelola wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $email = strtolower(trim((string) $request->input('email')));
        $throttleKey = 'staff-login:' . $email . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $minutes = (int) ceil($seconds / 60);

            throw ValidationException::withMessages([
                'email' => ["Terlalu banyak percobaan masuk gagal. Silakan coba lagi dalam {$minutes} menit."],
            ]);
        }

        $user = User::where('email', $email)->first();

        if (
            $user
            && in_array($user->level, ['admin', 'karangtaruna'], true)
            && Hash::check((string) $request->input('password'), $user->password)
        ) {
            RateLimiter::clear($throttleKey);
            // Demi keamanan komputer bersama, sesi pengelola tidak memakai Remember Me
            Auth::login($user, false);
            $request->session()->regenerate();
            $request->session()->put('staff_last_activity', now()->timestamp);

            return redirect()->intended(route('dashboard'));
        }

        // Penguncian 5 menit setelah 5 kali percobaan gagal
        RateLimiter::hit($throttleKey, 300);

        throw ValidationException::withMessages([
            'email' => ['Email atau kata sandi pengelola tidak sesuai.'],
        ]);
    }

    protected function throttleKey(Request $request)
    {
        $identifier = $request->input('login_mode', 'warga') === 'warga'
            ? (string) $request->input('nik', '')
            : strtolower((string) $request->input('email', ''));

        return $identifier . '|' . $request->ip();
    }

    public function logout(Request $request)
    {
        $wasStaff = Auth::check() && in_array(Auth::user()->level, ['admin', 'karangtaruna'], true);

        $this->guard()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect($wasStaff ? '/login?tab=staff' : '/login');
    }
}
