<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\LetterRequest;
use App\Services\JwtAuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    /**
     * Dapatkan representasi data profil pengguna aktif atau simulasi warga
     */
    protected function getActiveUserData(): object
    {
        $auth = auth()->user();
        if ($auth) {
            $nama = $auth->nama ?: $auth->name ?: 'Warga Mallusetasi';
            $words = explode(' ', trim($nama));
            $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));

            $foto = $auth->avatar;
            if ($foto && !str_starts_with($foto, 'http') && !str_starts_with($foto, '/')) {
                $foto = asset('storage/' . $foto);
            }

            $fotoKtp = $auth->masyarakat?->foto_ktp_url;

            return (object) [
                'nama' => $nama,
                'username' => $auth->name ?: strtolower(str_replace(' ', '', $nama)),
                'email' => $auth->email ?: $auth->alamat_email,
                'no_wa' => $auth->no_wa ?: '',
                'nik' => $auth->nik ?: ($auth->masyarakat?->nik ?: ''),
                'desa' => $auth->desa_kelurahan ?: 'Palanro',
                'rt' => $auth->rt ?: '',
                'rw' => $auth->rw ?: '',
                'alamat' => $auth->alamat ?: '',
                'alamat_ktp' => $auth->alamat ? ($auth->alamat . ', Kec. Mallusetasi, Kab. Barru') : 'Kecamatan Mallusetasi, Kab. Barru',
                'status_verifikasi' => $auth->status_verifikasi ? ucfirst(str_replace('_', ' ', $auth->status_verifikasi)) : 'Perlu Validasi',
                'status_verifikasi_raw' => $auth->masyarakat?->status_verifikasi ?? 'perlu_validasi',
                'catatan_verifikasi' => $auth->masyarakat?->catatan_verifikasi,
                'foto' => $foto,
                'foto_ktp' => $fotoKtp,
                'initials' => $initials ?: 'WM',
                'pekerjaan' => $auth->pekerjaan ?: '',
                'google_drive_connected' => (bool) ($auth->google_drive_connected ?? false),
                'google_drive_email' => $auth->google_drive_email ?: '',
            ];
        }

        return (object) [
            'nama' => 'Andi Mappanyompa',
            'username' => 'andimappa',
            'email' => 'andi.mappa@email.com',
            'no_wa' => '082345678901',
            'nik' => '7311021234560001',
            'desa' => 'Palanro',
            'rt' => '003',
            'rw' => '001',
            'alamat' => 'Jl. Poros Palanro No. 12, Kecamatan Mallusetasi',
            'alamat_ktp' => 'Jl. Poros Palanro No. 12, Kel. Palanro, Kec. Mallusetasi, Kab. Barru',
            'status_verifikasi' => 'Terverifikasi',
            'foto' => null,
            'foto_ktp' => null,
            'initials' => 'AM',
            'pekerjaan' => 'Wiraswasta',
        ];
    }

    /**
     * Profil Pribadi — Pengaturan data diri pengguna.
     */
    public function profile(\App\Services\GoogleDriveService $driveService)
    {
        $authUser = Auth::user();
        $driveCreds = $driveService->getCredentials();
        $driveConfigured = $driveService->isConfigured();
        $drivePendingCount = 0;
        $driveSyncedCount = 0;

        if ($authUser && $driveConfigured) {
            if ($authUser->google_drive_connected) {
                try {
                    if ($driveService->countPendingLettersForUser($authUser) > 0) {
                        $driveService->syncPendingLettersForUser($authUser);
                    }
                } catch (\Throwable $e) {
                    Log::warning('[Google Drive] Auto-sync saat buka profil gagal: ' . $e->getMessage());
                }
                $driveSyncedCount = $driveService->countSyncedLettersForUser($authUser);
            }
            $drivePendingCount = $driveService->countPendingLettersForUser($authUser);
        }

        $user = $this->getActiveUserData();

        return view('public.account.profile', compact(
            'user',
            'driveCreds',
            'driveConfigured',
            'drivePendingCount',
            'driveSyncedCount'
        ));
    }

    /**
     * Memperbarui profil pribadi akun pengguna (Nama, Username, Email, No WA, Alamat, Foto Profil, dll)
     */
    public function updateProfile(Request $request): RedirectResponse|JsonResponse
    {
        $user = auth()->user();
        if (!$user) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Sesi login telah berakhir.'], 401);
            }
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $userId = $user->id_user ?? $user->id;
        $keyName = $user->getKeyName();

        $masyarakat = $user->masyarakat;
        $isAccountVerified = $masyarakat && $masyarakat->status_verifikasi === 'terverifikasi';
        $isNikLockedByAdmin = $isAccountVerified && !empty($masyarakat->nik);

        $request->merge([
            'username' => trim((string) $request->input('username', '')),
        ]);

        $validated = $request->validate([
            'nama' => $isAccountVerified ? ['nullable', 'string', 'max:150'] : ['required', 'string', 'max:150'],
            'username' => [
                'nullable',
                'string',
                'min:3',
                'max:50',
                'regex:/^[a-zA-Z0-9._-]+$/',
                Rule::unique('users', 'name')->ignore($userId, $keyName),
            ],
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($userId, $keyName),
            ],
            'no_wa' => ['nullable', 'string', 'max:25'],
            'pekerjaan' => ['nullable', 'string', 'max:100'],
            'desa' => ['nullable', 'string', 'max:100'],
            'rt' => ['nullable', 'string', 'regex:/^[0-9]{1,3}$/'],
            'rw' => ['nullable', 'string', 'regex:/^[0-9]{1,3}$/'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'nik' => $isNikLockedByAdmin
                ? ['nullable', 'string']
                : [
                    'nullable',
                    'string',
                    'digits:16',
                    Rule::unique('masyarakat', 'nik')->ignore($masyarakat?->id_masyarakat, 'id_masyarakat'),
                ],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'delete_foto' => ['nullable', 'in:0,1'],
            'foto_ktp' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'delete_foto_ktp' => ['nullable', 'in:0,1'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'username.min' => 'Username minimal 3 karakter.',
            'username.max' => 'Username maksimal 50 karakter.',
            'username.regex' => 'Username hanya boleh berisi huruf, angka, titik (.), strip (-), atau underscore (_).',
            'username.unique' => 'Username ini sudah digunakan oleh akun lain.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Alamat email sudah digunakan oleh pengguna lain.',
            'nik.digits' => 'NIK harus berjumlah 16 digit angka.',
            'nik.unique' => 'NIK ini sudah terdaftar pada akun warga lain.',
            'rt.regex' => 'RT hanya boleh berisi angka maksimal 3 digit.',
            'rw.regex' => 'RW hanya boleh berisi angka maksimal 3 digit.',
            'foto.image' => 'Berkas harus berupa gambar.',
            'foto.mimes' => 'Format foto harus berupa JPG, PNG, atau WebP.',
            'foto.max' => 'Ukuran foto maksimal adalah 2MB.',
            'foto_ktp.image' => 'Berkas KTP harus berupa gambar.',
            'foto_ktp.mimes' => 'Format foto KTP harus berupa JPG, PNG, atau WebP.',
            'foto_ktp.max' => 'Ukuran foto KTP maksimal adalah 3MB.',
        ]);

        // 1. Kelola upload atau hapus foto profil
        if ($request->hasFile('foto')) {
            if ($user->avatar && str_starts_with($user->avatar, '/storage/')) {
                $oldRelPath = str_replace('/storage/', '', $user->avatar);
                Storage::disk('public')->delete($oldRelPath);
            }
            $path = $request->file('foto')->store('avatars', 'public');
            $user->avatar = '/storage/' . $path;
        } elseif ($request->input('delete_foto') === '1') {
            if ($user->avatar && str_starts_with($user->avatar, '/storage/')) {
                $oldRelPath = str_replace('/storage/', '', $user->avatar);
                Storage::disk('public')->delete($oldRelPath);
            }
            $user->avatar = null;
        }

        // 2. Perbarui data User
        if (!$isAccountVerified) {
            $user->nama = $validated['nama'];
        }
        if (!empty($validated['username'])) {
            $user->name = trim((string) $validated['username']);
        }
        $user->email = $validated['email'];
        $user->alamat_email = $validated['email'];
        if (!$isAccountVerified) {
            $user->no_wa = $validated['no_wa'] ?? null;
        }
        $user->pekerjaan = $validated['pekerjaan'] ?? null;
        $user->desa_kelurahan = $validated['desa'] ?? null;
        $rtDigits = preg_replace('/[^0-9]/', '', (string) ($validated['rt'] ?? '')) ?? '';
        $rwDigits = preg_replace('/[^0-9]/', '', (string) ($validated['rw'] ?? '')) ?? '';
        $user->rt = $rtDigits !== '' ? str_pad(substr($rtDigits, 0, 3), 3, '0', STR_PAD_LEFT) : null;
        $user->rw = $rwDigits !== '' ? str_pad(substr($rwDigits, 0, 3), 3, '0', STR_PAD_LEFT) : null;
        $user->alamat = $validated['alamat'] ?? null;
        $user->save();
        $user = $user->fresh();
        Auth::setUser($user);

        // 3. Simpan NIK & Foto KTP pada tabel masyarakat
        $masyarakat = $user->masyarakat;
        $masyarakatUpdates = [];

        if (!empty($validated['nik'])) {
            if (!$masyarakat || empty($masyarakat->nik) || $masyarakat->status_verifikasi !== 'terverifikasi') {
                $masyarakatUpdates['nik'] = $validated['nik'];
            }
        }

        if ($request->hasFile('foto_ktp')) {
            if ($masyarakat?->foto_ktp && str_starts_with($masyarakat->foto_ktp, '/storage/')) {
                $oldKtpRelPath = str_replace('/storage/', '', $masyarakat->foto_ktp);
                Storage::disk('public')->delete($oldKtpRelPath);
            }
            $ktpPath = $request->file('foto_ktp')->store('ktp', 'public');
            $masyarakatUpdates['foto_ktp'] = '/storage/' . $ktpPath;
        } elseif ($request->input('delete_foto_ktp') === '1' && $masyarakat?->foto_ktp) {
            if (str_starts_with($masyarakat->foto_ktp, '/storage/')) {
                $oldKtpRelPath = str_replace('/storage/', '', $masyarakat->foto_ktp);
                Storage::disk('public')->delete($oldKtpRelPath);
            }
            $masyarakatUpdates['foto_ktp'] = null;
        }

        $wasNeedsRevision = $masyarakat && $masyarakat->status_verifikasi === 'perlu_perbaikan';
        if ($wasNeedsRevision) {
            $masyarakatUpdates['status_verifikasi'] = 'perlu_validasi';
            $masyarakatUpdates['catatan_verifikasi'] = null;
            \Illuminate\Support\Facades\Cache::put('citizen_profile_repaired_' . $user->id_user, now()->timestamp, now()->addDays(14));
        }

        if (!empty($masyarakatUpdates)) {
            if ($masyarakat) {
                $masyarakat->update($masyarakatUpdates);
            } else {
                $user->masyarakat()->create(array_merge([
                    'status_verifikasi' => 'perlu_validasi',
                ], $masyarakatUpdates));
            }
        } elseif ($masyarakat && $masyarakat->status_verifikasi !== 'terverifikasi') {
            $masyarakat->touch();
        }

        // 4. Terbitkan token JWT baru dengan klaim profil terbaru dan perbarui cookie
        $jwtAuthService = app(JwtAuthService::class);
        $newToken = $jwtAuthService->generateToken($user);
        $cookie = $jwtAuthService->makeCookie($newToken);

        try {
            $notes = [];
            if ($request->hasFile('foto')) {
                $notes[] = 'foto profil';
            }
            if ($request->hasFile('foto_ktp')) {
                $notes[] = 'foto KTP';
            }
            $desc = empty($notes)
                ? 'Memperbarui informasi profil kependudukan akun warga'
                : 'Memperbarui profil akun beserta unggahan ' . implode(' & ', $notes);
            \App\Models\ActivityLog::record('Profil', 'Pembaruan Profil Pribadi', $desc, 'Sukses', $user);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('[ActivityLog] Gagal catat update profil: ' . $e->getMessage());
        }

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Profil Anda berhasil diperbarui.',
                'user' => $user->fresh(),
                'token' => $newToken,
            ])->withCookie($cookie);
        }

        return redirect()
            ->route('account.profile')
            ->with('success', 'Perubahan profil berhasil disimpan.')
            ->withCookie($cookie);
    }

    /**
     * Ubah Kata Sandi — Form ganti password dengan verifikasi OTP Email & WhatsApp.
     */
    public function password()
    {
        $user = $this->getActiveUserData();
        $auth = Auth::user();

        $expiresAt = session('pwd_change_otp_expires_at');
        $hasPendingOtp = !empty(session('pwd_change_otp_hash'))
            && !empty(session('pwd_change_new_hash'))
            && $expiresAt
            && now()->lessThanOrEqualTo($expiresAt);

        if (! $hasPendingOtp && session()->has('pwd_change_otp_hash')) {
            session()->forget(['pwd_change_otp_hash', 'pwd_change_new_hash', 'pwd_change_otp_expires_at', 'pwd_change_sent_channels']);
        }

        $sentChannels = session('pwd_change_sent_channels', []);
        $registeredEmail = $auth?->email ?: ($auth?->alamat_email ?: ($user->email ?: ''));
        $registeredPhone = $auth?->no_wa ?: ($user->no_wa ?: '');

        return view('public.account.password', compact('user', 'hasPendingOtp', 'sentChannels', 'registeredEmail', 'registeredPhone'));
    }

    /**
     * Langkah 1 Ubah Kata Sandi: Verifikasi sandi lama & kirim kode OTP ke Email + WhatsApp terdaftar.
     */
    public function sendPasswordChangeOtp(Request $request): RedirectResponse
    {
        $authUser = Auth::user();
        if (! $authUser) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'new_password.required' => 'Kata sandi baru wajib diisi.',
            'new_password.min' => 'Kata sandi baru minimal 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (! Hash::check((string) $validated['current_password'], (string) $authUser->password)) {
            return back()
                ->withErrors(['current_password' => 'Kata sandi saat ini yang Anda masukkan tidak sesuai.'])
                ->withInput($request->except(['current_password', 'new_password', 'new_password_confirmation']));
        }

        if (Hash::check((string) $validated['new_password'], (string) $authUser->password)) {
            return back()
                ->withErrors(['new_password' => 'Kata sandi baru tidak boleh sama dengan kata sandi saat ini.']);
        }

        $email = trim((string) ($authUser->email ?: $authUser->alamat_email ?: ''));
        $phone = trim((string) ($authUser->no_wa ?? ''));

        if ($email === '' && $phone === '') {
            return back()->with('error', 'Email dan nomor WhatsApp belum terdaftar di profil Anda. Silakan lengkapi profil terlebih dahulu.');
        }

        $otp = (string) random_int(100000, 999999);
        $userName = $authUser->nama ?: ($authUser->name ?: 'Warga Kecamatan Mallusetasi');
        $sentChannels = [];

        // 1. Kirim OTP khusus Ubah Kata Sandi ke Email terdaftar
        if ($email !== '') {
            try {
                Mail::send(
                    'emails.otp-password-change',
                    [
                        'userName' => $userName,
                        'otp' => $otp,
                    ],
                    function ($message) use ($email) {
                        $message->to($email)
                            ->subject('Kode OTP Ubah Kata Sandi Akun - Kecamatan Mallusetasi');
                    }
                );
                $sentChannels['email'] = $email;
            } catch (\Throwable $e) {
                Log::warning('[Mail OTP] Gagal kirim OTP ubah kata sandi ke email: ' . $e->getMessage());
            }
        }

        // 2. Kirim OTP khusus Ubah Kata Sandi ke WhatsApp terdaftar
        if ($phone !== '' && $phone !== '-') {
            try {
                app(\App\Services\FonnteWhatsappService::class)
                    ->sendPasswordChangeOtp($authUser, $otp, $phone);
                $sentChannels['whatsapp'] = $phone;
            } catch (\Throwable $e) {
                Log::warning('[Fonnte WA] Gagal kirim OTP ubah kata sandi ke WhatsApp: ' . $e->getMessage());
            }
        }

        session([
            'pwd_change_otp_hash' => Hash::make('pwd_change:' . $otp),
            'pwd_change_new_hash' => Hash::make((string) $validated['new_password']),
            'pwd_change_otp_expires_at' => now()->addMinutes(10),
            'pwd_change_sent_channels' => $sentChannels,
        ]);

        $targets = [];
        if (!empty($email)) {
            $targets[] = 'Email';
        }
        if (!empty($phone) && $phone !== '-') {
            $targets[] = 'WhatsApp';
        }
        $targetLabel = implode(' & ', $targets);

        return redirect()->route('account.password')
            ->with('success', "Kode OTP 6 digit telah dikirim ke {$targetLabel} yang terdaftar di profil Anda. Masukkan kode OTP tersebut untuk menyelesaikan perubahan kata sandi.");
    }

    /**
     * Langkah 2 Ubah Kata Sandi: Verifikasi kode OTP 6 digit dan simpan kata sandi baru.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $authUser = Auth::user();
        if (! $authUser) {
            return redirect()->route('login');
        }

        $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Kode OTP 6 digit wajib dimasukkan.',
            'otp.digits' => 'Kode OTP harus berupa 6 digit angka.',
        ]);

        $otpHash = session('pwd_change_otp_hash');
        $newPasswordHash = session('pwd_change_new_hash');
        $expiresAt = session('pwd_change_otp_expires_at');

        if (! $otpHash || ! $newPasswordHash || ! $expiresAt || now()->greaterThan($expiresAt)) {
            session()->forget(['pwd_change_otp_hash', 'pwd_change_new_hash', 'pwd_change_otp_expires_at', 'pwd_change_sent_channels']);

            return redirect()->route('account.password')
                ->withErrors(['otp' => 'Sesi kode OTP telah kedaluwarsa. Silakan masukkan ulang kata sandi untuk meminta kode OTP baru.']);
        }

        if (! Hash::check('pwd_change:' . (string) $request->input('otp'), (string) $otpHash)) {
            return back()
                ->withErrors(['otp' => 'Kode OTP tidak valid. Periksa kembali kode 6 digit yang masuk ke Email atau WhatsApp Anda.'])
                ->withInput();
        }

        $authUser->password = $newPasswordHash;
        $authUser->save();

        session()->forget(['pwd_change_otp_hash', 'pwd_change_new_hash', 'pwd_change_otp_expires_at', 'pwd_change_sent_channels']);

        try {
            \App\Models\ActivityLog::record(
                'Keamanan',
                'Ubah Kata Sandi',
                'Kata sandi akun berhasil diperbarui dengan verifikasi kode OTP (Email & WhatsApp)',
                'Sukses',
                $authUser
            );
        } catch (\Throwable $e) {
            Log::warning('[ActivityLog] Gagal catat ubah kata sandi: ' . $e->getMessage());
        }

        return redirect()->route('account.password')
            ->with('success', 'Kata sandi akun Anda berhasil diperbarui.');
    }

    /**
     * Batalkan sesi OTP ubah kata sandi dan kembali ke langkah 1.
     */
    public function cancelPasswordChangeOtp(): RedirectResponse
    {
        session()->forget(['pwd_change_otp_hash', 'pwd_change_new_hash', 'pwd_change_otp_expires_at', 'pwd_change_sent_channels']);

        return redirect()->route('account.password')
            ->with('info', 'Permintaan perubahan kata sandi dibatalkan. Silakan masukkan ulang jika ingin melanjutkan.');
    }

    /**
     * Notifikasi — Toggle pengaturan notifikasi.
     */
    public function notifications()
    {
        $user = $this->getActiveUserData();
        $auth = auth()->user();
        $userId = (string) ($auth?->id_user ?? $auth?->id ?? 'guest');

        $waEnabled = (bool) \Illuminate\Support\Facades\Cache::get("notif_channel_wa_{$userId}", true);

        $defaultCategories = [
            'status_surat' => true,
            'status_pengaduan' => true,
            'info_layanan' => true,
            'notif_email' => true,
            'notif_wa' => $waEnabled,
        ];

        $devicePrefs = [
            'desktop' => \Illuminate\Support\Facades\Cache::get("notif_prefs_{$userId}_desktop", [
                'system_enabled' => false,
                'categories' => $defaultCategories,
            ]),
            'mobile' => \Illuminate\Support\Facades\Cache::get("notif_prefs_{$userId}_mobile", [
                'system_enabled' => false,
                'categories' => $defaultCategories,
            ]),
        ];

        $notifications = (object) [
            'status_pengajuan' => true,
            'status_pengaduan' => true,
            'informasi_layanan' => true,
            'notifikasi_email' => true,
            'notifikasi_whatsapp' => $waEnabled,
        ];

        return view('public.account.notifications', compact('user', 'notifications', 'devicePrefs', 'waEnabled'));
    }

    /**
     * Simpan preferensi notifikasi secara terpisah per akun dan per perangkat (desktop / mobile).
     */
    public function saveNotificationPreferences(Request $request): JsonResponse
    {
        $auth = auth()->user();
        if (! $auth) {
            return response()->json(['success' => false, 'message' => 'Sesi login telah berakhir.'], 401);
        }

        $validated = $request->validate([
            'device' => ['required', 'in:desktop,mobile'],
            'system_enabled' => ['required', 'boolean'],
            'categories' => ['required', 'array'],
            'categories.status_surat' => ['required', 'boolean'],
            'categories.status_pengaduan' => ['required', 'boolean'],
            'categories.info_layanan' => ['required', 'boolean'],
            'categories.notif_email' => ['required', 'boolean'],
            'categories.notif_wa' => ['required', 'boolean'],
        ]);

        $userId = (string) ($auth->id_user ?? $auth->id);
        $device = $validated['device'];

        $payload = [
            'system_enabled' => (bool) $validated['system_enabled'],
            'categories' => [
                'status_surat' => (bool) $validated['categories']['status_surat'],
                'status_pengaduan' => (bool) $validated['categories']['status_pengaduan'],
                'info_layanan' => (bool) $validated['categories']['info_layanan'],
                'notif_email' => (bool) $validated['categories']['notif_email'],
                'notif_wa' => (bool) $validated['categories']['notif_wa'],
            ],
            'updated_at' => now()->timestamp,
        ];

        \Illuminate\Support\Facades\Cache::put("notif_prefs_{$userId}_{$device}", $payload, now()->addYear());
        // WhatsApp berjalan independen dari izin notifikasi browser/sistem perangkat
        \Illuminate\Support\Facades\Cache::put(
            "notif_channel_wa_{$userId}",
            (bool) $payload['categories']['notif_wa'],
            now()->addYear()
        );
        \Illuminate\Support\Facades\Cache::put(
            "notif_channel_email_{$userId}",
            $payload['system_enabled'] && $payload['categories']['notif_email'],
            now()->addYear()
        );

        try {
            $deviceLabel = $device === 'mobile' ? 'Mobile' : 'Desktop';
            \App\Models\ActivityLog::record(
                'Notifikasi',
                'Ubah Preferensi Notifikasi',
                "Memperbarui pengaturan notifikasi untuk perangkat {$deviceLabel}",
                'Sukses',
                $auth
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('[ActivityLog] Gagal catat preferensi notifikasi: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'device' => $device,
            'preferences' => $payload,
        ]);
    }

    /**
     * Privasi & Keamanan — Pengaturan privasi dan keamanan akun (termasuk 2FA Authenticator App).
     */
    public function privacy(\App\Services\TotpService $totp)
    {
        $user = $this->getActiveUserData();
        $authUser = Auth::user();
        $isTwoFactorEnabled = $authUser ? $authUser->hasTwoFactorEnabled() : false;

        $pendingSecret = null;
        $qrCodeDataUri = null;

        if (! $isTwoFactorEnabled) {
            $pendingSecret = session('two_factor_pending_secret');
            if (empty($pendingSecret)) {
                $pendingSecret = $totp->generateSecret();
                session(['two_factor_pending_secret' => $pendingSecret]);
            }

            $accountLabel = $authUser?->email ?: ($authUser?->alamat_email ?: ($user->email ?: 'warga@mallusetasi.go.id'));
            $otpauthUri = $totp->getOtpAuthUri('Kecamatan Mallusetasi', $accountLabel, $pendingSecret);
            $qrCodeDataUri = $totp->generateQrDataUri($otpauthUri);
        }

        return view('public.account.privacy', compact('user', 'isTwoFactorEnabled', 'pendingSecret', 'qrCodeDataUri'));
    }

    /**
     * Aktifkan Autentikasi Dua Faktor (Aplikasi Authenticator) setelah verifikasi kode TOTP 6 digit.
     */
    public function enableTwoFactor(Request $request, \App\Services\TotpService $totp): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'digits:6'],
        ], [
            'code.required' => 'Kode verifikasi 6 digit dari aplikasi Authenticator wajib diisi.',
            'code.digits' => 'Kode verifikasi harus terdiri dari tepat 6 digit angka.',
        ]);

        $authUser = Auth::user();
        if (! $authUser) {
            return redirect()->route('login');
        }

        try {
            $pendingSecret = (string) session('two_factor_pending_secret', '');
            if ($pendingSecret === '' || ! $totp->verifyCode($pendingSecret, (string) $request->input('code'))) {
                return redirect()->route('account.privacy')->withErrors([
                    'code' => 'Kode autentikasi tidak valid atau sudah kedaluwarsa. Pastikan jam perangkat Anda sinkron.',
                ]);
            }

            if (! \Illuminate\Support\Facades\Schema::hasColumns('users', ['two_factor_secret', 'two_factor_enabled_at'])) {
                return redirect()->route('account.privacy')->with('error', 'Fitur Autentikasi Dua Faktor (2FA) belum aktif di database server. Silakan jalankan migrasi database (php artisan migrate --force) di hosting.');
            }

            $authUser->two_factor_secret = \Illuminate\Support\Facades\Crypt::encryptString($pendingSecret);
            $authUser->two_factor_enabled_at = now();
            $authUser->save();

            session()->forget('two_factor_pending_secret');

            try {
                \App\Models\ActivityLog::record('Keamanan', 'Aktifkan 2FA', 'Autentikasi Dua Faktor (Authenticator App) berhasil diaktifkan pada akun', 'Sukses', $authUser);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('[ActivityLog] Gagal catat aktivasi 2FA: ' . $e->getMessage());
            }

            return redirect()->route('account.privacy')
                ->with('success', 'Autentikasi aplikasi (2FA) berhasil diaktifkan pada akun Anda.');
        } catch (\Throwable $e) {
            Log::error('[2FA Enable Error] ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);

            return redirect()->route('account.privacy')
                ->withErrors(['code' => 'Gagal memverifikasi kode autentikasi. Silakan muat ulang halaman dan coba lagi.']);
        }
    }

    /**
     * Nonaktifkan Autentikasi Dua Faktor setelah verifikasi kode TOTP 6 digit saat ini.
     */
    public function disableTwoFactor(Request $request, \App\Services\TotpService $totp): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'digits:6'],
        ], [
            'code.required' => 'Masukkan 6 digit kode dari aplikasi Authenticator untuk menonaktifkan 2FA.',
            'code.digits' => 'Kode verifikasi harus terdiri dari tepat 6 digit angka.',
        ]);

        $authUser = Auth::user();
        if (! $authUser || ! $authUser->hasTwoFactorEnabled()) {
            return redirect()->route('account.privacy');
        }

        try {
            $secret = \Illuminate\Support\Facades\Crypt::decryptString((string) $authUser->two_factor_secret);
        } catch (\Throwable $e) {
            $secret = '';
        }

        if ($secret === '' || ! $totp->verifyCode($secret, (string) $request->input('code'))) {
            return back()->withErrors([
                'disable_code' => 'Kode autentikasi tidak valid. Penonaktifan 2FA dibatalkan.',
            ]);
        }

        $authUser->two_factor_secret = null;
        $authUser->two_factor_enabled_at = null;
        $authUser->save();

        try {
            \App\Models\ActivityLog::record('Keamanan', 'Nonaktifkan 2FA', 'Autentikasi Dua Faktor (Authenticator App) dinonaktifkan dari akun', 'Sukses', $authUser);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('[ActivityLog] Gagal catat nonaktif 2FA: ' . $e->getMessage());
        }

        return redirect()->route('account.privacy')
            ->with('success', 'Autentikasi aplikasi (2FA) telah dinonaktifkan.');
    }

    /**
     * Buat ulang secret QR Code sebelum aktivasi.
     */
    public function regenerateTwoFactorSecret(\App\Services\TotpService $totp): RedirectResponse
    {
        session(['two_factor_pending_secret' => $totp->generateSecret()]);

        return redirect()->route('account.privacy')
            ->with('info', 'Kode QR rahasia baru telah dibuat. Silakan pindai ulang di aplikasi Authenticator.');
    }

    /**
     * Riwayat Aktivitas — Log aktivitas pengguna asli dari database dalam format tabel.
     */
    public function activity(Request $request)
    {
        $user = $this->getActiveUserData();
        $auth = auth()->user();
        $userId = $auth ? ($auth->id_user ?? $auth->id) : null;

        $search = trim((string) $request->input('q', ''));
        $filterModule = trim((string) $request->input('module', 'all'));

        $parseDevice = function (?string $agent): string {
            $ua = (string) $agent;
            if ($ua === '') {
                return 'Perangkat Web';
            }
            $browser = 'Browser';
            if (str_contains($ua, 'Edg')) {
                $browser = 'Edge';
            } elseif (str_contains($ua, 'Chrome') && !str_contains($ua, 'Edg')) {
                $browser = 'Chrome';
            } elseif (str_contains($ua, 'Firefox')) {
                $browser = 'Firefox';
            } elseif (str_contains($ua, 'Safari') && !str_contains($ua, 'Chrome')) {
                $browser = 'Safari';
            }

            $os = 'Web';
            if (str_contains($ua, 'Android')) {
                $os = 'Android';
            } elseif (str_contains($ua, 'iPhone') || str_contains($ua, 'iPad')) {
                $os = 'iOS';
            } elseif (str_contains($ua, 'Windows')) {
                $os = 'Windows';
            } elseif (str_contains($ua, 'Mac OS')) {
                $os = 'macOS';
            } elseif (str_contains($ua, 'Linux')) {
                $os = 'Linux';
            }

            return "{$browser} • {$os}";
        };

        $entries = collect();
        $loggedDescriptions = [];

        if ($userId) {
            $dbLogs = \App\Models\ActivityLog::where('user_id', $userId)
                ->latest()
                ->limit(200)
                ->get();

            foreach ($dbLogs as $log) {
                $loggedDescriptions[] = (string) $log->description;
                $entries->push((object) [
                    'module' => $log->module ?: 'Umum',
                    'action' => $log->action ?: 'Aktivitas Akun',
                    'description' => $log->description ?: '-',
                    'status' => $log->status ?: 'Sukses',
                    'ip_address' => $log->ip_address ?: '-',
                    'device' => $parseDevice($log->user_agent),
                    'created_at' => $log->created_at,
                ]);
            }

            // Sinkronkan riwayat pengajuan surat & pengaduan yang sudah ada sebelum pencatatan log otomatis
            $existingLetters = LetterRequest::where('user_id', $userId)
                ->latest()
                ->limit(50)
                ->get();

            foreach ($existingLetters as $letter) {
                $code = (string) $letter->tracking_code;
                $alreadyLogged = false;
                foreach ($loggedDescriptions as $desc) {
                    if ($code !== '' && str_contains($desc, $code)) {
                        $alreadyLogged = true;
                        break;
                    }
                }
                if (! $alreadyLogged) {
                    $serviceLabel = $letter->service_type === 'rekomendasi_nikah'
                        ? 'Surat Rekomendasi Nikah'
                        : 'Surat Izin Penggunaan Fasilitas Umum';
                    $entries->push((object) [
                        'module' => 'Persuratan',
                        'action' => 'Pengajuan Surat',
                        'description' => "Mengajukan {$serviceLabel} (Kode Tracking: {$code})",
                        'status' => match ($letter->status) {
                            'completed' => 'Selesai',
                            'processing' => 'Diproses',
                            'rejected' => 'Ditolak',
                            default => 'Menunggu',
                        },
                        'ip_address' => '-',
                        'device' => 'Portal Layanan',
                        'created_at' => $letter->created_at,
                    ]);
                }
            }

            $existingComplaints = Complaint::where('user_id', $userId)
                ->latest()
                ->limit(50)
                ->get();

            foreach ($existingComplaints as $complaint) {
                $ticket = (string) $complaint->ticket_number;
                $alreadyLogged = false;
                foreach ($loggedDescriptions as $desc) {
                    if ($ticket !== '' && str_contains($desc, $ticket)) {
                        $alreadyLogged = true;
                        break;
                    }
                }
                if (! $alreadyLogged) {
                    $entries->push((object) [
                        'module' => 'Pengaduan',
                        'action' => 'Pengiriman Pengaduan',
                        'description' => "Mengirim laporan pengaduan kategori " . ($complaint->category ?: 'Umum') . " (Tiket: {$ticket})",
                        'status' => match ($complaint->status) {
                            'resolved' => 'Selesai',
                            'in_progress', 'processed' => 'Diproses',
                            default => 'Terkirim',
                        },
                        'ip_address' => '-',
                        'device' => 'Portal Layanan',
                        'created_at' => $complaint->created_at,
                    ]);
                }
            }
        }

        // Urutkan dari yang terbaru
        $entries = $entries->sortByDesc(fn ($item) => $item->created_at ? $item->created_at->timestamp : 0)->values();

        // Filter kategori/modul
        if ($filterModule !== '' && $filterModule !== 'all') {
            $entries = $entries->filter(fn ($item) => strtolower((string) $item->module) === strtolower($filterModule))->values();
        }

        // Filter pencarian live
        if ($search !== '') {
            $needle = strtolower($search);
            $entries = $entries->filter(function ($item) use ($needle) {
                return str_contains(strtolower((string) $item->action), $needle)
                    || str_contains(strtolower((string) $item->description), $needle)
                    || str_contains(strtolower((string) $item->module), $needle)
                    || str_contains(strtolower((string) $item->status), $needle)
                    || str_contains(strtolower((string) $item->ip_address), $needle);
            })->values();
        }

        $perPage = 12;
        $currentPage = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage();
        $sliced = $entries->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $activities = new \Illuminate\Pagination\LengthAwarePaginator(
            $sliced,
            $entries->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('public.account.activity', compact('user', 'activities', 'search', 'filterModule'));
    }

    /**
     * Riwayat — Riwayat pengajuan surat dan pengaduan asli dari database.
     */
    public function history(Request $request)
    {
        $user = auth()->user() ?? $this->getActiveUserData();
        $userId = $user->id_user ?? ($user->id ?? null);
        $userNik = $user->nik ?? null;
        $userPhone = $user->no_wa ?? null;

        $search = trim((string) $request->input('q', ''));
        $slugSearch = str_replace(' ', '_', strtolower($search));
        $filterType = $request->input('type', 'all');
        $filterStatus = $request->input('status', 'all');

        // Ambil permohonan surat riil dari database milik pengguna yang masuk
        $lettersQuery = \App\Models\LetterRequest::with('village')
            ->where(function ($q) use ($userId, $userNik) {
                if ($userId) {
                    $q->where('user_id', $userId);
                }
                if ($userNik) {
                    $q->orWhere('nik', $userNik);
                }
            });

        if ($filterType === 'complaints') {
            $lettersQuery->whereRaw('1 = 0');
        } else {
            if ($filterStatus !== 'all') {
                $lettersQuery->where('status', $filterStatus);
            }
            if ($search !== '') {
                $lettersQuery->where(function ($q) use ($search, $slugSearch) {
                    $q->where('tracking_code', 'like', "%{$search}%")
                        ->orWhere('service_type', 'like', "%{$slugSearch}%")
                        ->orWhere('purpose_description', 'like', "%{$search}%")
                        ->orWhere('sub_type_note', 'like', "%{$search}%")
                        ->orWhere('letter_number', 'like', "%{$search}%")
                        ->orWhereHas('village', function ($vq) use ($search) {
                            $vq->where('name', 'like', "%{$search}%");
                        });
                });
            }
        }

        $letters = $lettersQuery
            ->latest('created_at')
            ->paginate(5, ['*'], 'letters_page')
            ->withQueryString();

        // Ambil riwayat pengaduan masyarakat riil dari database
        $complaintsQuery = \App\Models\Complaint::with('village')
            ->where(function ($q) use ($userId, $userPhone) {
                if ($userId) {
                    $q->where('user_id', $userId);
                }
                if ($userPhone) {
                    $q->orWhere('phone', $userPhone);
                }
            });

        if ($filterType === 'letters') {
            $complaintsQuery->whereRaw('1 = 0');
        } else {
            if ($filterStatus !== 'all') {
                $complaintsQuery->where('status', $filterStatus);
            }
            if ($search !== '') {
                $complaintsQuery->where(function ($q) use ($search) {
                    $q->where('ticket_number', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('review_content', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhereHas('village', function ($vq) use ($search) {
                            $vq->where('name', 'like', "%{$search}%");
                        });
                });
            }
        }

        $complaints = $complaintsQuery
            ->latest('created_at')
            ->paginate(5, ['*'], 'complaints_page')
            ->withQueryString();

        return view('public.account.history', compact('user', 'letters', 'complaints'));
    }

    /**
     * Cek status terbaru validasi akun, surat, dan pengaduan dari database untuk notifikasi browser.
     */
    public function checkNotificationStatuses(): JsonResponse
    {
        $user = auth()->user();
        if (! $user) {
            return response()->json(['authenticated' => false], 401);
        }

        $userId = $user->id_user ?? ($user->id ?? null);
        $userNik = $user->masyarakat?->nik ?? ($user->nik ?? null);
        $userPhone = $user->no_wa ?? null;

        $masyarakat = $user->masyarakat;
        $verification = [
            'status' => $masyarakat?->status_verifikasi ?? 'perlu_validasi',
            'note' => $masyarakat?->catatan_verifikasi,
            'updated_at' => $masyarakat?->updated_at?->timestamp ?? 0,
        ];

        $letters = \App\Models\LetterRequest::query()
            ->where(function ($q) use ($userId, $userNik) {
                if ($userId) {
                    $q->where('user_id', $userId);
                }
                if ($userNik) {
                    $q->orWhere('nik', $userNik);
                }
            })
            ->latest('updated_at')
            ->take(15)
            ->get()
            ->map(fn ($l) => [
                'id' => (string) $l->id,
                'tracking_code' => (string) $l->tracking_code,
                'service_label' => (string) $l->service_type_label,
                'status' => (string) $l->status,
                'status_label' => (string) ($l->status_badge['label'] ?? $l->status),
                'admin_note' => (string) ($l->admin_notes ?: ($l->status === 'rejected' ? ($l->rejection_reason ?: '') : '')),
                'url' => route('services.track', ['code' => $l->tracking_code]),
            ])
            ->values();

        $complaints = \App\Models\Complaint::query()
            ->where(function ($q) use ($userId, $userPhone) {
                if ($userId) {
                    $q->where('user_id', $userId);
                }
                if ($userPhone) {
                    $q->orWhere('phone', $userPhone);
                }
            })
            ->latest('updated_at')
            ->take(15)
            ->get()
            ->map(fn ($c) => [
                'id' => (string) $c->id,
                'ticket_number' => (string) $c->ticket_number,
                'category' => (string) ($c->category ?: 'Pengaduan Masyarakat'),
                'status' => (string) $c->status,
                'status_label' => (string) ($c->status_badge['label'] ?? $c->status),
                'admin_note' => (string) ($c->admin_notes ?: ''),
                'url' => route('account.history', ['type' => 'complaints']),
            ])
            ->values();

        return response()->json([
            'authenticated' => true,
            'verification' => $verification,
            'letters' => $letters,
            'complaints' => $complaints,
        ]);
    }

    /**
     * Arahkan warga ke layar persetujuan OAuth Google Drive.
     */
    public function connectGoogleDrive(Request $request, \App\Services\GoogleDriveService $driveService): RedirectResponse
    {
        $authUser = Auth::user();
        if (! $authUser) {
            return redirect()->route('login');
        }

        if (! $driveService->isConfigured()) {
            return redirect()->route('account.profile')
                ->with('error', 'Integrasi Google Drive belum diaktifkan atau belum dikonfigurasi oleh Administrator.');
        }

        $state = \Illuminate\Support\Str::random(40);
        $request->session()->put('google_drive_oauth_state', $state);

        return redirect()->away($driveService->getAuthorizationUrl($state));
    }

    /**
     * Callback OAuth Google Drive untuk menyimpan token akses & refresh token warga.
     */
    public function googleDriveCallback(Request $request, \App\Services\GoogleDriveService $driveService): RedirectResponse
    {
        $authUser = Auth::user();
        if (! $authUser) {
            return redirect()->route('login');
        }

        if ($request->filled('error')) {
            return redirect()->route('account.profile')
                ->with('error', 'Penghubungan Google Drive dibatalkan atau ditolak oleh pengguna.');
        }

        $expectedState = (string) $request->session()->pull('google_drive_oauth_state', '');
        $incomingState = (string) $request->input('state', '');
        if ($expectedState === '' || ! hash_equals($expectedState, $incomingState)) {
            return redirect()->route('account.profile')
                ->with('error', 'Sesi otorisasi Google Drive tidak valid atau telah kedaluwarsa. Silakan coba kembali.');
        }

        $code = (string) $request->input('code', '');
        if ($code === '') {
            return redirect()->route('account.profile')
                ->with('error', 'Kode otorisasi Google Drive tidak ditemukan.');
        }

        try {
            $tokenData = $driveService->exchangeCodeForTokens($code);
            $accessToken = (string) ($tokenData['access_token'] ?? '');
            if ($accessToken === '') {
                throw new \RuntimeException('Access token Google Drive kosong.');
            }

            $driveEmail = $driveService->fetchUserEmail($accessToken)
                ?: ($authUser->email ?: $authUser->alamat_email);

            $authUser->google_drive_connected = true;
            $authUser->google_drive_email = $driveEmail;
            $authUser->google_drive_access_token = $accessToken;
            if (! empty($tokenData['refresh_token'])) {
                $authUser->google_drive_refresh_token = $tokenData['refresh_token'];
            }
            $authUser->google_drive_token_expires_at = now()->addSeconds(max(60, (int) ($tokenData['expires_in'] ?? 3500)));
            $authUser->save();

            // Siapkan folder tujuan otomatis di Google Drive warga
            $creds = $driveService->getCredentials();
            $driveService->ensureTargetFolder($authUser, $accessToken, $creds['folder_name']);

            // Sinkronkan otomatis seluruh surat yang sudah ber-TTE sebelumnya ke Google Drive warga
            $syncStats = $driveService->syncPendingLettersForUser($authUser);

            \App\Models\ActivityLog::record(
                $authUser,
                'Hubungkan Google Drive',
                'Akun Google Drive (' . ($driveEmail ?: '-') . ') berhasil dihubungkan untuk penyimpanan otomatis surat TTE' . ($syncStats['synced'] > 0 ? " ({$syncStats['synced']} surat lama ikut disinkronkan)." : '.'),
                'profil',
                $request
            );

            $extraMsg = $syncStats['synced'] > 0
                ? " {$syncStats['synced']} dokumen surat TTE Anda sebelumnya juga langsung tersimpan ke Google Drive."
                : '';

            return redirect()->route('account.profile')
                ->with('success', 'Google Drive (' . ($driveEmail ?: 'Akun Google') . ') berhasil dihubungkan! Setiap surat Anda yang selesai di-TTE akan otomatis tersimpan ke Google Drive.' . $extraMsg);
        } catch (\Throwable $e) {
            Log::error('[Google Drive] Gagal callback OAuth: ' . $e->getMessage());

            return redirect()->route('account.profile')
                ->with('error', 'Gagal menghubungkan Google Drive. Pastikan Redirect URI dan kredensial Google Cloud sudah sesuai.');
        }
    }

    /**
     * Sinkronkan manual surat yang sudah ber-TTE ke Google Drive warga dari halaman Profil.
     */
    public function syncGoogleDrive(Request $request, \App\Services\GoogleDriveService $driveService): RedirectResponse
    {
        $authUser = Auth::user();
        if (! $authUser) {
            return redirect()->route('login');
        }

        if (! $authUser->google_drive_connected) {
            return redirect()->route('account.profile')
                ->with('error', 'Hubungkan akun Google Drive Anda terlebih dahulu sebelum menyinkronkan surat.');
        }

        if (! $driveService->isConfigured()) {
            return redirect()->route('account.profile')
                ->with('error', 'Integrasi Google Drive belum diaktifkan oleh Administrator.');
        }

        $stats = $driveService->syncPendingLettersForUser($authUser);

        if ($stats['synced'] > 0) {
            \App\Models\ActivityLog::record(
                $authUser,
                'Sinkronisasi Google Drive',
                "{$stats['synced']} dokumen PDF surat TTE berhasil disinkronkan ke Google Drive.",
                'profil',
                $request
            );

            return redirect()->route('account.profile')
                ->with('success', "{$stats['synced']} dokumen PDF surat TTE berhasil disimpan ke Google Drive Anda.");
        }

        if ($stats['failed'] > 0) {
            return redirect()->route('account.profile')
                ->with('warning', 'Sebagian surat gagal disinkronkan ke Google Drive. Coba hubungkan ulang akun Google Drive Anda jika izin akses berubah.');
        }

        return redirect()->route('account.profile')
            ->with('success', 'Seluruh surat ber-TTE Anda sudah tersimpan rapi di Google Drive.');
    }

    /**
     * Putuskan hubungan akun Google Drive warga.
     */
    public function disconnectGoogleDrive(Request $request, \App\Services\GoogleDriveService $driveService): RedirectResponse
    {
        $authUser = Auth::user();
        if (! $authUser) {
            return redirect()->route('login');
        }

        $oldEmail = $authUser->google_drive_email;
        $driveService->disconnect($authUser);

        \App\Models\ActivityLog::record(
            $authUser,
            'Putuskan Google Drive',
            'Penghubungan akun Google Drive (' . ($oldEmail ?: '-') . ') telah diputuskan oleh pengguna.',
            'profil',
            $request
        );

        return redirect()->route('account.profile')
            ->with('success', 'Penghubungan Google Drive berhasil diputuskan.');
    }
}

