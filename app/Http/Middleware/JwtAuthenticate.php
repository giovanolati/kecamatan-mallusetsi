<?php

namespace App\Http\Middleware;

use App\Services\JwtAuthService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware Autentikasi JWT (JSON Web Token)
 * Memverifikasi integritas, tanda tangan, dan masa berlaku token sesuai standar RFC 7519
 */
class JwtAuthenticate
{
    public function __construct(
        protected JwtAuthService $jwtService
    ) {}

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $this->jwtService->extractTokenFromRequest($request);

        if ($token) {
            $payload = $this->jwtService->decodeToken($token);

            if (! $payload) {
                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Token JWT tidak valid atau telah kadaluarsa.',
                    ], 401);
                }

                // Jika token cookie korup/kadaluarsa, hapus cookie dan arahkan login
                Auth::logout();
                return redirect()->route('login')
                    ->withCookie($this->jwtService->forgetCookie())
                    ->withErrors(['identity' => 'Sesi token Anda telah berakhir. Silakan masuk kembali.']);
            }

            // Autentikasi pengguna ke konteks Laravel
            $user = $this->jwtService->authenticateFromToken($token);
            if (! $user) {
                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Pengguna token JWT tidak ditemukan atau tidak valid.',
                    ], 401);
                }

                Auth::logout();
                return redirect()->route('login')
                    ->withCookie($this->jwtService->forgetCookie())
                    ->withErrors(['identity' => 'Sesi token Anda tidak valid. Silakan masuk kembali.']);
            }

            Auth::setUser($user);
            $request->setUserResolver(fn () => $user);
            $request->attributes->set('jwt_payload', $payload);
        }

        // Jika tidak ada token JWT, periksa fallback session Auth
        if (! Auth::check()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Autentikasi gagal. Token JWT tidak ditemukan.',
                ], 401);
            }

            // Arahkan ke halaman login sesuai rute tujuan
            $loginRoute = $request->is('admin*') ? 'admin.login' : 'login';

            return redirect()->route($loginRoute)
                ->withErrors(['identity' => 'Silakan masuk terlebih dahulu untuk mengakses halaman ini.']);
        }

        return $next($request);
    }
}

