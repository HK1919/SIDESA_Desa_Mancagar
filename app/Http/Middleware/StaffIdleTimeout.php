<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class StaffIdleTimeout
{
    /**
     * Batas waktu diam (idle) khusus pengelola dalam detik (30 menit).
     */
    public const TIMEOUT_SECONDS = 1800;

    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user && in_array($user->level, ['admin', 'karangtaruna'], true)) {
            $now = now()->timestamp;
            $lastActivity = (int) $request->session()->get('staff_last_activity', 0);

            if ($lastActivity > 0 && ($now - $lastActivity) > self::TIMEOUT_SECONDS) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Sesi pengelola berakhir otomatis karena tidak ada aktivitas selama 30 menit.',
                    ], 401);
                }

                return redirect('/login?tab=staff')
                    ->with('info', 'Sesi pengelola berakhir otomatis karena tidak ada aktivitas selama 30 menit. Silakan masuk kembali.');
            }

            $request->session()->put('staff_last_activity', $now);
        }

        return $next($request);
    }
}
