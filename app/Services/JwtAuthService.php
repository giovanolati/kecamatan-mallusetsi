<?php

namespace App\Services;

use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Cookie;

/**
 * Service Autentikasi & Keamanan JSON Web Token (JWT)
 * Standar RFC 7519 (https://www.jwt.io/introduction#what-is-json-web-token)
 */
class JwtAuthService
{
    protected string $secret;
    protected string $algo;
    protected int $ttl;
    protected string $cookieName;

    public function __construct()
    {
        $rawSecret = (string) (config('jwt.secret') ?: config('app.key') ?: '');
        if ($rawSecret === '') {
            throw new \RuntimeException('JWT secret or APP_KEY must be configured.');
        }
        // Bersihkan prefix base64: jika ada pada Laravel APP_KEY
        if (str_starts_with($rawSecret, 'base64:')) {
            $rawSecret = base64_decode(substr($rawSecret, 7)) ?: $rawSecret;
        }

        $this->secret = $rawSecret;
        $this->algo = config('jwt.algo', 'HS256');
        $this->ttl = (int) config('jwt.ttl', 120); // 120 menit default
        $this->cookieName = config('jwt.cookie_name', 'jwt_token');
    }

    /**
     * Dapatkan nama cookie untuk JWT
     */
    public function getCookieName(): string
    {
        return $this->cookieName;
    }

    /**
     * Terbitkan token JWT baru untuk pengguna
     * Payload memuat standar RFC 7519: iss, aud, sub, iat, nbf, exp, jti serta klaim kustom role, nama, email.
     */
    public function generateToken(User $user, ?int $ttlMinutes = null): string
    {
        $now = time();
        $ttl = ($ttlMinutes ?? $this->ttl) * 60;
        $exp = $now + $ttl;

        $userId = $user->id_user ?? $user->id;
        $email = $user->email ?: $user->alamat_email;
        $name = $user->nama ?: $user->name ?: 'Warga Mallusetasi';
        $role = $user->role ?: 'masyarakat';

        $payload = [
            'iss' => config('app.url', 'http://localhost:8000'), // Issuer
            'aud' => config('app.url', 'http://localhost:8000'), // Audience
            'sub' => (string) $userId,                          // Subject (User ID)
            'iat' => $now,                                      // Issued At
            'nbf' => $now,                                      // Not Before
            'exp' => $exp,                                      // Expiration Time
            'jti' => (string) Str::uuid(),                      // JWT ID (Unique Token ID)

            // Custom Claims untuk Otorisasi & Identitas Pengguna
            'user_id' => (string) $userId,
            'email' => $email,
            'name' => $name,
            'role' => $role,
            'is_admin' => $user->isAdmin(),
        ];

        return JWT::encode($payload, $this->secret, $this->algo);
    }

    /**
     * Verifikasi tanda tangan dan dekode token JWT
     */
    public function decodeToken(string $token): ?object
    {
        try {
            return JWT::decode($token, new Key($this->secret, $this->algo));
        } catch (\Throwable $e) {
            if (! app()->environment('testing')) {
                Log::debug('Gagal memverifikasi JWT: ' . $e->getMessage());
            }
            return null;
        }
    }

    /**
     * Ekstrak token JWT dari Request (Header Authorization Bearer, Cookie, atau Query Param)
     */
    public function extractTokenFromRequest(Request $request): ?string
    {
        // 1. Cek Header Authorization: Bearer <token>
        $header = $request->header('Authorization');
        if ($header && preg_match('/Bearer\s+(.*)$/i', $header, $matches)) {
            return trim($matches[1]);
        }

        // 2. Cek HttpOnly Cookie
        if ($request->hasCookie($this->cookieName)) {
            return $request->cookie($this->cookieName);
        }

        return null;
    }

    /**
     * Dapatkan entitas User berdasarkan token JWT yang valid
     */
    public function authenticateFromToken(string $token): ?User
    {
        $payload = $this->decodeToken($token);
        if (! $payload || empty($payload->sub)) {
            return null;
        }

        $userId = $payload->sub;

        $user = User::where('id_user', $userId)->first();
        if (! $user && ! empty($payload->email)) {
            $user = User::where('email', $payload->email)->first();
        }

        return $user;
    }

    /**
     * Buat HTTP-Only Secure Cookie untuk token JWT
     */
    public function makeCookie(string $token, ?int $ttlMinutes = null): Cookie
    {
        $minutes = $ttlMinutes ?? $this->ttl;

        return cookie(
            name: $this->cookieName,
            value: $token,
            minutes: $minutes,
            path: '/',
            domain: null,
            secure: request()->isSecure(),
            httpOnly: true,
            raw: false,
            sameSite: 'lax'
        );
    }

    /**
     * Buat Cookie kadaluarsa untuk menghapus JWT saat logout
     */
    public function forgetCookie(): Cookie
    {
        return cookie()->forget($this->cookieName, '/', null);
    }
}

