<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class EnforceAdminIdleTimeout
{
    public const SESSION_KEY = 'admin_last_activity_at';

    public const IDLE_TIMEOUT_MINUTES = 60;

    /**
     * Akhiri sesi admin jika tidak ada aktivitas admin selama 1 jam (60 menit).
     *
     * Pemeriksaan dilakukan di sisi server pada setiap request panel admin,
     * termasuk request mutasi (POST/PUT/PATCH/DELETE). Logout juga menghapus
     * token "remember me" sehingga cookie persistent tidak dapat memulihkan
     * sesi yang sudah melewati batas idle.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $guard = Auth::guard('web');

        if (! $guard->check()) {
            return $next($request);
        }

        $now = now()->getTimestamp();
        $lastActivity = $request->session()->get(self::SESSION_KEY);
        $timeoutSeconds = self::IDLE_TIMEOUT_MINUTES * 60;

        if (is_numeric($lastActivity) && ($now - (int) $lastActivity) >= $timeoutSeconds) {
            $userId = $guard->id();

            $guard->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            Log::warning('admin.session.idle_timeout', [
                'user_id' => $userId,
                'ip' => $request->ip(),
            ]);

            return redirect()
                ->route('admin.login')
                ->with('session_expired', 'Sesi Anda telah berakhir karena tidak ada aktivitas selama 1 jam. Silakan login kembali.')
                ->setStatusCode(303)
                ->withHeaders([
                    'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0, private',
                    'Pragma' => 'no-cache',
                ]);
        }

        $request->session()->put(self::SESSION_KEY, $now);

        return $next($request);
    }
}
