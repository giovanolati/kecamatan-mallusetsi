<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\JwtAuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
    public function profile()
    {
        $user = $this->getActiveUserData();

        return view('public.account.profile', compact('user'));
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
        $isNikLockedByAdmin = $masyarakat && $masyarakat->status_verifikasi === 'terverifikasi' && !empty($masyarakat->nik);

        $request->merge([
            'username' => trim((string) $request->input('username', '')),
        ]);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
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
        $user->nama = $validated['nama'];
        if (!empty($validated['username'])) {
            $user->name = trim((string) $validated['username']);
        }
        $user->email = $validated['email'];
        $user->alamat_email = $validated['email'];
        $user->no_wa = $validated['no_wa'] ?? null;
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
     * Identitas & KTP — Upload dan verifikasi KTP.
     */
    public function identity()
    {
        $user = $this->getActiveUserData();

        return view('public.account.identity', compact('user'));
    }

    /**
     * Ubah Kata Sandi — Form ganti password.
     */
    public function password()
    {
        $user = $this->getActiveUserData();

        return view('public.account.password', compact('user'));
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

        $pendingSecret = (string) session('two_factor_pending_secret', '');
        if ($pendingSecret === '' || ! $totp->verifyCode($pendingSecret, (string) $request->input('code'))) {
            return back()->withErrors([
                'code' => 'Kode autentikasi tidak valid atau sudah kedaluwarsa. Pastikan jam perangkat Anda sinkron.',
            ]);
        }

        $authUser->two_factor_secret = \Illuminate\Support\Facades\Crypt::encryptString($pendingSecret);
        $authUser->two_factor_enabled_at = now();
        $authUser->save();

        session()->forget('two_factor_pending_secret');

        return redirect()->route('account.privacy')
            ->with('success', 'Autentikasi aplikasi (2FA) berhasil diaktifkan pada akun Anda.');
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
     * Riwayat Aktivitas — Log aktivitas pengguna.
     */
    public function activity()
    {
        $user = $this->getActiveUserData();

        $activities = [
            (object) [
                'aksi' => 'Login ke Portal Layanan',
                'detail' => 'Berhasil masuk melalui peramban Chrome di Windows (IP: 180.244.120.45)',
                'waktu' => '2 jam yang lalu',
                'tanggal' => '31 Okt 2026, 14:20 WITA',
                'icon' => 'fa-right-to-bracket',
                'badge_color' => 'blue',
            ],
            (object) [
                'aksi' => 'Pengajuan Surat Rekomendasi Nikah',
                'detail' => 'Nomor berkas SUR-2026-001 berhasil dikirim dan diverifikasi awal oleh staf kecamatan',
                'waktu' => '1 hari yang lalu',
                'tanggal' => '30 Okt 2026, 09:15 WITA',
                'icon' => 'fa-file-signature',
                'badge_color' => 'emerald',
            ],
            (object) [
                'aksi' => 'Pembaruan Profil Kependudukan',
                'detail' => 'Mengubah nomor WhatsApp kontak dan nomor rukun tetangga (RT 003)',
                'waktu' => '3 hari yang lalu',
                'tanggal' => '28 Okt 2026, 16:40 WITA',
                'icon' => 'fa-user-pen',
                'badge_color' => 'amber',
            ],
            (object) [
                'aksi' => 'Penggantian Kata Sandi Akun',
                'detail' => 'Kata sandi berhasil diperbarui dengan otentikasi verifikasi kode OTP',
                'waktu' => '1 minggu yang lalu',
                'tanggal' => '24 Okt 2026, 11:05 WITA',
                'icon' => 'fa-key',
                'badge_color' => 'rose',
            ],
            (object) [
                'aksi' => 'Pengiriman Aspirasi & Pengaduan Warga',
                'detail' => 'Mengirim laporan perbaikan lampu jalan poros Palanro dengan ID ADU-2026-001',
                'waktu' => '2 minggu yang lalu',
                'tanggal' => '17 Okt 2026, 19:30 WITA',
                'icon' => 'fa-bullhorn',
                'badge_color' => 'indigo',
            ],
        ];

        return view('public.account.activity', compact('user', 'activities'));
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
}

