<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Masyarakat;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('home');
        }

        return view('admin.auth.login');
    }

    /**
     * Proses autentikasi login (Email, Username, No HP, NIK)
     */
    public function login(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'identity' => 'required|string',
            'password' => 'required|string',
        ], [
            'identity.required' => 'Identitas akun wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (! $request->is('api/*') && ! app(\App\Services\TurnstileService::class)->verify($request)) {
            return back()->withInput($request->only('identity', 'remember'))->withErrors([
                'cf-turnstile-response' => 'Verifikasi keamanan Cloudflare Turnstile gagal atau belum dicentang.',
            ]);
        }

        $identity = trim($request->input('identity'));
        $password = $request->input('password');
        $remember = $request->boolean('remember');

        // Cari pengguna berdasarkan email, nama/username, nomor WhatsApp, atau NIK kependudukan
        $user = User::where('email', $identity)
            ->orWhere('alamat_email', $identity)
            ->orWhere('name', $identity)
            ->orWhere('nama', $identity)
            ->orWhere('no_wa', $identity)
            ->orWhereHas('masyarakat', function ($q) use ($identity) {
                $q->where('nik', $identity);
            })
            ->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            return back()->withInput($request->only('identity', 'remember'))->withErrors([
                'identity' => 'Kredensial yang Anda masukkan tidak sesuai dengan catatan kami.',
            ]);
        }

        if (! $request->expectsJson() && ! $request->is('api/*') && $user->hasTwoFactorEnabled()) {
            session([
                'two_factor_login_user_id' => $user->id_user,
                'two_factor_login_remember' => $remember,
                'two_factor_login_expires_at' => now()->addMinutes(10),
            ]);

            return redirect()->route('two-factor.challenge');
        }

        Auth::login($user, $remember);
        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        $jwtService = app(\App\Services\JwtAuthService::class);
        $jwtToken = $jwtService->generateToken($user);
        $jwtCookie = $jwtService->makeCookie($jwtToken);

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Login berhasil.',
                'token' => $jwtToken,
                'token_type' => 'Bearer',
                'expires_in' => config('jwt.ttl', 120) * 60,
                'user' => [
                    'id' => $user->id_user ?? $user->id,
                    'name' => $user->nama ?: $user->name,
                    'email' => $user->email ?: $user->alamat_email,
                    'role' => $user->role,
                ],
            ])->withCookie($jwtCookie);
        }

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))
                ->withCookie($jwtCookie)
                ->with('success', 'Selamat datang kembali di Panel Administrator Kecamatan Mallusetasi.');
        }

        return redirect()->intended(route('home'))
            ->withCookie($jwtCookie)
            ->with('success', 'Selamat datang kembali, ' . ($user->nama ?: $user->name) . '!');
    }

    /**
     * Tampilkan halaman registrasi akun masyarakat
     */
    public function showRegisterForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('home');
        }

        return view('admin.auth.register');
    }

    /**
     * Proses registrasi akun masyarakat baru
     */
    public function register(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'username' => 'nullable|string|max:100',
            'alamat_email' => 'required|email|max:100|unique:users,email',
            'no_wa' => 'required|string|max:20',
            'nik' => 'required|numeric|digits:16|unique:masyarakat,nik',
            'desa_kelurahan' => 'required|string|max:100',
            'alamat' => 'required|string|max:500',
            'password' => 'required|string|min:8|confirmed',
            'foto_ktp' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'alamat_email.required' => 'Alamat email wajib diisi.',
            'alamat_email.email' => 'Format email tidak valid.',
            'alamat_email.unique' => 'Alamat email ini sudah terdaftar. Silakan login atau gunakan email lain.',
            'nik.required' => 'NIK / Nomor KTP wajib diisi.',
            'nik.digits' => 'NIK harus berjumlah tepat 16 digit angka.',
            'nik.unique' => 'NIK ini sudah terdaftar dalam direktori kependudukan Kecamatan Mallusetasi.',
            'desa_kelurahan.required' => 'Pilih Desa atau Kelurahan domisili Anda.',
            'no_wa.required' => 'Nomor HP / WhatsApp aktif wajib diisi.',
            'alamat.required' => 'Alamat domisili sesuai KTP wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'foto_ktp.image' => 'Berkas foto KTP harus berupa gambar.',
            'foto_ktp.max' => 'Ukuran foto KTP maksimal 5MB.',
        ]);

        if (! $request->is('api/*') && ! app(\App\Services\TurnstileService::class)->verify($request)) {
            return back()->withInput($request->except(['password', 'password_confirmation']))->withErrors([
                'cf-turnstile-response' => 'Verifikasi keamanan Cloudflare Turnstile gagal atau belum dicentang.',
            ]);
        }

        $fotoKtpPath = null;
        if ($request->hasFile('foto_ktp')) {
            $fotoKtpPath = $request->file('foto_ktp')->store('masyarakat/ktp', 'public');
        }

        $user = User::create([
            'nama' => $validated['nama'],
            'name' => !empty($validated['username']) ? $validated['username'] : $validated['nama'],
            'alamat_email' => $validated['alamat_email'],
            'email' => $validated['alamat_email'],
            'password' => Hash::make($validated['password']),
            'role' => 'masyarakat',
            'no_wa' => $validated['no_wa'],
            'desa_kelurahan' => $validated['desa_kelurahan'],
            'alamat' => $validated['alamat'],
        ]);

        $masyarakat = Masyarakat::create([
            'user_id' => $user->id_user,
            'nik' => $validated['nik'],
            'foto_ktp' => $fotoKtpPath,
            'status_verifikasi' => 'perlu_validasi',
        ]);

        // Kirim notifikasi WhatsApp pendaftaran akun masyarakat via Fonnte
        try {
            app(\App\Services\FonnteWhatsappService::class)->sendCitizenRegistered($user, $masyarakat);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('[Fonnte WA] Gagal kirim notifikasi registrasi warga: ' . $e->getMessage());
        }

        Auth::login($user);
        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        $jwtService = app(\App\Services\JwtAuthService::class);
        $jwtToken = $jwtService->generateToken($user);
        $jwtCookie = $jwtService->makeCookie($jwtToken);

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Registrasi akun berhasil.',
                'token' => $jwtToken,
                'token_type' => 'Bearer',
                'user' => $user,
            ], 201)->withCookie($jwtCookie);
        }

        return redirect()->route('home')
            ->withCookie($jwtCookie)
            ->with('success', 'Akun masyarakat Anda berhasil didaftarkan! Selamat datang, ' . $user->nama . '. Data kependudukan Anda telah tersimpan di sistem Kecamatan Mallusetasi.');
    }

    /**
     * Langkah 1 Lupa Sandi: Tampilkan form permintaan OTP
     */
    public function showForgotPasswordForm(): View
    {
        return view('admin.auth.forgot-password');
    }

    /**
     * Langkah 1 Lupa Sandi: Kirim kode OTP
     */
    public function sendOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Email terdaftar wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $email = trim($request->input('email'));
        $otp = (string) random_int(100000, 999999);
        session([
            'reset_email' => $email,
            'reset_otp_hash' => Hash::make($otp),
            'reset_otp_expires_at' => now()->addMinutes(15),
            'reset_verified' => false,
        ]);

        return redirect()->route('password.otp', ['email' => $email])
            ->with('success', 'Kode OTP telah dikirimkan ke email terdaftar jika akun ditemukan.');
    }

    /**
     * Langkah 2 Lupa Sandi: Tampilkan form verifikasi OTP 6 digit
     */
    public function showVerifyOtpForm(Request $request): View|RedirectResponse
    {
        $email = $request->query('email', session('reset_email', ''));

        return view('admin.auth.verify-otp', compact('email'));
    }

    /**
     * Langkah 2 Lupa Sandi: Proses verifikasi OTP
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
        ], [
            'otp.required' => 'Kode OTP wajib diisi lengkap 6 digit.',
            'otp.digits' => 'Kode OTP harus berupa 6 digit angka.',
        ]);

        $email = trim($request->input('email'));
        $sessionEmail = session('reset_email');
        $otpHash = session('reset_otp_hash');
        $expiresAt = session('reset_otp_expires_at');

        if (
            ! $sessionEmail
            || ! $otpHash
            || ! $expiresAt
            || $sessionEmail !== $email
            || now()->greaterThan($expiresAt)
            || ! Hash::check((string) $request->input('otp'), (string) $otpHash)
        ) {
            return back()->withErrors(['otp' => 'Kode OTP tidak valid atau sudah kedaluwarsa.'])->withInput();
        }

        session(['reset_verified' => true]);
        session()->forget('reset_otp_hash');

        return redirect()->route('password.reset', ['email' => $email]);
    }

    /**
     * Langkah 3 Lupa Sandi: Tampilkan form reset kata sandi baru
     */
    public function showResetPasswordForm(Request $request): View|RedirectResponse
    {
        if (! session('reset_verified') || ! session('reset_email')) {
            return redirect()->route('password.request')->withErrors(['email' => 'Silakan verifikasi kode OTP terlebih dahulu.']);
        }

        $email = $request->query('email', session('reset_email', ''));

        return view('admin.auth.reset-password', compact('email'));
    }

    /**
     * Langkah 3 Lupa Sandi: Simpan kata sandi baru
     */
    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $email = trim($request->input('email'));
        if (! session('reset_verified') || session('reset_email') !== $email) {
            return redirect()->route('password.request')->withErrors(['email' => 'Sesi verifikasi reset sandi tidak valid. Silakan ulangi proses.']);
        }

        $user = User::where('email', $email)->orWhere('alamat_email', $email)->first();
        if (! $user) {
            session()->forget(['reset_email', 'reset_otp_hash', 'reset_otp_expires_at', 'reset_verified']);
            return redirect()->route('login')->withErrors(['identity' => 'Akun tidak ditemukan.']);
        }

        $user->password = Hash::make($request->input('password'));
        $user->save();

        session()->forget(['reset_email', 'reset_otp_hash', 'reset_otp_expires_at', 'reset_verified']);

        return redirect()->route('login')->with('success', 'Kata sandi baru berhasil disimpan. Silakan masuk.');
    }

    /**
     * Tampilkan halaman tantangan kode 6 digit Authenticator App (2FA) saat login
     */
    public function showTwoFactorChallenge(): View|RedirectResponse
    {
        if (! session('two_factor_login_user_id') || now()->greaterThan(session('two_factor_login_expires_at', now()->subMinute()))) {
            session()->forget(['two_factor_login_user_id', 'two_factor_login_remember', 'two_factor_login_expires_at']);
            return redirect()->route('login')->withErrors([
                'identity' => 'Sesi verifikasi dua faktor telah kedaluwarsa. Silakan masuk kembali.',
            ]);
        }

        return view('admin.auth.two-factor-challenge');
    }

    /**
     * Verifikasi kode TOTP 6 digit dari aplikasi Authenticator dan selesaikan login
     */
    public function verifyTwoFactorChallenge(Request $request, \App\Services\TotpService $totp): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'digits:6'],
        ], [
            'code.required' => 'Kode 6 digit dari aplikasi Authenticator wajib diisi.',
            'code.digits' => 'Kode autentikasi harus berupa 6 digit angka.',
        ]);

        $userId = session('two_factor_login_user_id');
        $expiresAt = session('two_factor_login_expires_at');
        if (! $userId || ! $expiresAt || now()->greaterThan($expiresAt)) {
            session()->forget(['two_factor_login_user_id', 'two_factor_login_remember', 'two_factor_login_expires_at']);
            return redirect()->route('login')->withErrors([
                'identity' => 'Sesi verifikasi dua faktor telah kedaluwarsa. Silakan masuk kembali.',
            ]);
        }

        $user = User::where('id_user', $userId)->first();
        if (! $user || ! $user->hasTwoFactorEnabled()) {
            session()->forget(['two_factor_login_user_id', 'two_factor_login_remember', 'two_factor_login_expires_at']);
            return redirect()->route('login')->withErrors([
                'identity' => 'Akun tidak ditemukan atau autentikasi dua faktor tidak aktif.',
            ]);
        }

        try {
            $secret = \Illuminate\Support\Facades\Crypt::decryptString((string) $user->two_factor_secret);
        } catch (\Throwable $e) {
            $secret = '';
        }

        if ($secret === '' || ! $totp->verifyCode($secret, (string) $request->input('code'))) {
            return back()->withErrors([
                'code' => 'Kode autentikasi tidak valid atau sudah kedaluwarsa. Silakan periksa aplikasi Authenticator Anda.',
            ]);
        }

        $remember = (bool) session('two_factor_login_remember', false);
        session()->forget(['two_factor_login_user_id', 'two_factor_login_remember', 'two_factor_login_expires_at']);

        Auth::login($user, $remember);
        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        $jwtService = app(\App\Services\JwtAuthService::class);
        $jwtToken = $jwtService->generateToken($user);
        $jwtCookie = $jwtService->makeCookie($jwtToken);

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))
                ->withCookie($jwtCookie)
                ->with('success', 'Selamat datang kembali di Panel Administrator Kecamatan Mallusetasi.');
        }

        return redirect()->intended(route('home'))
            ->withCookie($jwtCookie)
            ->with('success', 'Selamat datang kembali, ' . ($user->nama ?: $user->name) . '!');
    }

    /**
     * Keluar dari sesi login
     */
    public function logout(Request $request): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        Auth::logout();

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        $jwtCookie = app(\App\Services\JwtAuthService::class)->forgetCookie();

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Anda telah berhasil keluar.',
            ])->withCookie($jwtCookie);
        }

        return redirect()->route('home')
            ->withCookie($jwtCookie)
            ->with('success', 'Anda telah berhasil keluar.');
    }

    /**
     * Redirect pengguna ke halaman Google OAuth consent screen
     */
    public function redirectToGoogle(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Tangani callback dari Google OAuth (Login & Register otomatis)
     */
    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')
                ->withErrors(['identity' => 'Gagal menghubungkan dengan Google: ' . $e->getMessage()]);
        }

        if (! $googleUser || ! $googleUser->getEmail()) {
            return redirect()->route('login')
                ->withErrors(['identity' => 'Email dari akun Google tidak ditemukan.']);
        }

        $email = $googleUser->getEmail();
        $googleId = $googleUser->getId();
        $name = $googleUser->getName() ?: 'Warga Mallusetasi';
        $avatar = $googleUser->getAvatar();

        // 1. Cari pengguna berdasarkan google_id atau email yang terdaftar
        $user = User::where('google_id', $googleId)
            ->orWhere('email', $email)
            ->orWhere('alamat_email', $email)
            ->first();

        if ($user) {
            // Sinkronkan google_id dan foto profil avatar jika belum tersimpan
            $updates = [];
            if (empty($user->google_id)) {
                $updates['google_id'] = $googleId;
            }
            if (empty($user->avatar) && $avatar) {
                $updates['avatar'] = $avatar;
            }
            if (! empty($updates)) {
                $user->update($updates);
            }
        } else {
            // Registrasi akun masyarakat baru otomatis via Google
            $user = User::create([
                'nama' => $name,
                'name' => $name,
                'email' => $email,
                'alamat_email' => $email,
                'password' => Hash::make(Str::random(32)),
                'role' => 'masyarakat',
                'google_id' => $googleId,
                'avatar' => $avatar,
            ]);

            Masyarakat::firstOrCreate(
                ['user_id' => $user->id_user],
                [
                    'status_verifikasi' => 'perlu_validasi',
                ]
            );
        }

        if ($user->hasTwoFactorEnabled()) {
            session([
                'two_factor_login_user_id' => $user->id_user,
                'two_factor_login_remember' => true,
                'two_factor_login_expires_at' => now()->addMinutes(10),
            ]);

            return redirect()->route('two-factor.challenge');
        }

        Auth::login($user, true);
        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        $jwtService = app(\App\Services\JwtAuthService::class);
        $jwtToken = $jwtService->generateToken($user);
        $jwtCookie = $jwtService->makeCookie($jwtToken);

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))
                ->withCookie($jwtCookie)
                ->with('success', 'Selamat datang kembali di Panel Administrator Kecamatan Mallusetasi.');
        }

        return redirect()->intended(route('home'))
            ->withCookie($jwtCookie)
            ->with('success', 'Selamat datang, ' . ($user->nama ?: $user->name) . '! Anda berhasil masuk menggunakan akun Google.');
    }
}
