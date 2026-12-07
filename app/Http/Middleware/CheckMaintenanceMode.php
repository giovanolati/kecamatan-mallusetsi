<?php

namespace App\Http\Middleware;

use App\Models\Profile;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenanceMode
{
    /**
     * Tampilkan halaman pemeliharaan (503) untuk portal publik ketika mode maintenance aktif.
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $profile = Profile::first();
            $isMaintenance = filter_var($profile?->settings['maintenance_mode'] ?? false, FILTER_VALIDATE_BOOLEAN);
        } catch (\Throwable $e) {
            $profile = null;
            $isMaintenance = false;
        }

        if (! $isMaintenance) {
            return $next($request);
        }

        if (
            $request->is('admin')
            || $request->is('admin/*')
            || $request->is(
                'login',
                'logout',
                'verifikasi-2fa',
                'lupa-kata-sandi',
                'verifikasi-otp',
                'atur-kata-sandi',
                'auth/google',
                'auth/google/callback',
                'up'
            )
            || (Auth::check() && Auth::user()?->isAdmin())
        ) {
            return $next($request);
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => false,
                'message' => 'Portal sedang dalam pemeliharaan sementara. Silakan coba beberapa saat lagi.',
            ], 503);
        }

        return response()->view('errors.503', [
            'profile' => $profile,
        ], 503)->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }
}
