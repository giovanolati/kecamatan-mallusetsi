<?php

namespace App\Http\Middleware;

use App\Models\Profile;
use App\Services\JwtAuthService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware Auto-Logout Warga Saat Tidak Ada Aktivitas (Idle Timeout)
 */
class CitizenIdleTimeout
{
    public function __construct(
        protected JwtAuthService $jwtService
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (! $user || $user->isAdmin()) {
            return $next($request);
        }

        if ($request->routeIs('logout') || $request->routeIs('login') || $request->is('admin') || $request->is('admin/*')) {
            return $next($request);
        }

        $settings = Profile::first()?->settings ?? [];
        $enabled = filter_var($settings['citizen_idle_logout_enabled'] ?? true, FILTER_VALIDATE_BOOLEAN);

        if (! $enabled) {
            return $next($request);
        }

        $timeoutMinutes = max(1, (int) ($settings['citizen_idle_timeout_minutes'] ?? 15));
        $timeoutSeconds = $timeoutMinutes * 60;

        if ($request->hasSession()) {
            $lastActivity = $request->session()->get('citizen_last_activity_at');
            $nowTs = now()->timestamp;

            if ($lastActivity !== null && ($nowTs - (int) $lastActivity) >= $timeoutSeconds) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                $forgetCookie = $this->jwtService->forgetCookie();

                $message = "Sesi Anda berakhir otomatis karena tidak ada aktivitas selama {$timeoutMinutes} menit.";

                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'idle_logout' => true,
                        'message' => $message,
                        'redirect' => route('login'),
                    ], 401)->withCookie($forgetCookie);
                }

                return redirect()->route('login')
                    ->withCookie($forgetCookie)
                    ->with('warning', $message);
            }

            // Jangan perbarui timestamp aktivitas untuk polling latar belakang (notifikasi)
            $isBackgroundPoll = $request->routeIs('account.notifications.status-check')
                || $request->headers->has('X-Idle-Poll');

            if (! $isBackgroundPoll) {
                $request->session()->put('citizen_last_activity_at', $nowTs);
            }
        }

        return $next($request);
    }
}
