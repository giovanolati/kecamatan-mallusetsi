<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Complaint;
use App\Models\Faq;
use App\Models\LetterRequest;
use App\Models\Masyarakat;
use App\Models\Post;
use App\Models\Profile;
use App\Models\User;
use App\Models\Village;
use App\Services\MailConfigService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Dashboard Utama Administrator — Sesuai Mockup Portal Pelayanan
     */
    public function index(): View
    {
        $now = now();

        // 1. Ambil Data Master & Profile
        $profile = Profile::first();
        if (!$profile) {
            $profile = Profile::create([
                'camat_name' => 'ANDI SANDY MULAPUTRA, S.E., M.M.',
            ]);
        }

        $villagesCount = Village::count();
        $schedule = $profile->jadwal_pelayanan;
        $settings = $profile->settings;

        // 2. Metrik Pengajuan Surat (Dinamis dari Database)
        $totalLetters = LetterRequest::count();
        $pendingLettersCount = LetterRequest::whereIn('status', ['pending', 'submitted'])->count();
        $processingLettersCount = LetterRequest::whereIn('status', ['processing', 'diproses'])->count();
        $completedLettersCount = LetterRequest::whereIn('status', ['completed', 'selesai', 'approved'])->count();
        $rejectedLettersCount = LetterRequest::whereIn('status', ['rejected', 'ditolak'])->count();

        // 3. Metrik Pengaduan Masyarakat (Dinamis dari Database)
        $complaintCounts = [
            'all' => Complaint::count(),
            'unread' => Complaint::where('status', 'unread')->count(),
            'read' => Complaint::where('status', 'read')->count(),
            'followed_up' => Complaint::whereIn('status', ['followed_up', 'completed'])->count(),
        ];

        // 4. Hitung Statistik Berdasarkan Periode (1d, 7d, 30d) Secara Dinamis
        $periods = [
            '1d' => $now->copy()->startOfDay(),
            '7d' => $now->copy()->subDays(6)->startOfDay(),
            '30d' => $now->copy()->subDays(29)->startOfDay(),
        ];

        $periodStats = [];
        foreach ($periods as $key => $startDate) {
            $lettersInPeriod = LetterRequest::where('created_at', '>=', $startDate)->count();
            $pendingInPeriod = LetterRequest::whereIn('status', ['pending', 'submitted'])
                ->where('created_at', '>=', $startDate)->count();
            $processingInPeriod = LetterRequest::whereIn('status', ['processing', 'diproses'])
                ->where('created_at', '>=', $startDate)->count();
            $completedInPeriod = LetterRequest::whereIn('status', ['completed', 'selesai', 'approved'])
                ->where('updated_at', '>=', $startDate)->count();

            $complaintsInPeriod = Complaint::where('created_at', '>=', $startDate)->count();
            $unreadInPeriod = Complaint::where('status', 'unread')
                ->where('created_at', '>=', $startDate)->count();
            $readInPeriod = Complaint::where('status', 'read')
                ->where('created_at', '>=', $startDate)->count();
            $followedInPeriod = Complaint::whereIn('status', ['followed_up', 'completed'])
                ->where('updated_at', '>=', $startDate)->count();

            $totalInPeriod = $lettersInPeriod + $complaintsInPeriod;
            $pendingTotal = $pendingInPeriod + $unreadInPeriod;
            $processingTotal = $processingInPeriod + $readInPeriod;
            $completedTotal = $completedInPeriod + $followedInPeriod;

            // Hitung Tingkat Penyelesaian Dinamis
            $completionRate = $totalInPeriod > 0
                ? round(($completedTotal / $totalInPeriod) * 100, 1) . '%'
                : ($totalLetters + $complaintCounts['all'] > 0
                    ? round((($completedLettersCount + $complaintCounts['followed_up']) / ($totalLetters + $complaintCounts['all'])) * 100, 1) . '%'
                    : '100%');

            // Hitung Perubahan Dinamis vs Periode Sebelumnya
            $durationDays = $key === '1d' ? 1 : ($key === '7d' ? 7 : 30);
            $previousStart = $startDate->copy()->subDays($durationDays);
            $previousLetters = LetterRequest::whereBetween('created_at', [$previousStart, $startDate])->count();
            $previousComplaints = Complaint::whereBetween('created_at', [$previousStart, $startDate])->count();
            $previousTotal = $previousLetters + $previousComplaints;

            if ($previousTotal > 0) {
                $growthDiff = $totalInPeriod - $previousTotal;
                $pct = round(($growthDiff / $previousTotal) * 100, 1);
                $growthRate = ($pct >= 0 ? '+' : '') . $pct . '%';
            } else {
                $growthRate = $totalInPeriod > 0 ? "+{$totalInPeriod} berkas baru" : "Stabil (0%)";
            }

            $dailyGrowth = $key === '1d' 
                ? ($totalInPeriod > 0 ? "+{$totalInPeriod} hari ini" : "Normal hari ini")
                : ($totalInPeriod > 0 ? "+{$totalInPeriod} periode ini" : "Stabil");

            $periodStats[$key] = [
                'total' => $totalInPeriod,
                'pending' => $pendingTotal,
                'processing' => $processingTotal,
                'completed' => $completedTotal,
                'priority_count' => $pendingTotal,
                'completion_rate' => $completionRate,
                'growth_rate' => $growthRate,
                'daily_growth' => $dailyGrowth,
            ];
        }

        // Statistik Default (Menggunakan 7 Hari sebagai Baseline Aktif)
        $stats = [
            'total_letters' => $totalLetters + $complaintCounts['all'],
            'pending_letters' => $pendingLettersCount + $complaintCounts['unread'],
            'processing_letters' => $processingLettersCount + $complaintCounts['read'],
            'completed_letters' => $completedLettersCount + $complaintCounts['followed_up'],
            'priority_count' => $pendingLettersCount + $complaintCounts['unread'],
            'growth_rate' => $periodStats['7d']['growth_rate'],
            'daily_growth' => $periodStats['1d']['daily_growth'],
            'completion_rate' => ($totalLetters + $complaintCounts['all']) > 0 
                ? round((($completedLettersCount + $complaintCounts['followed_up']) / ($totalLetters + $complaintCounts['all'])) * 100, 1) . '%'
                : '100%',
            'operational_date' => $now->translatedFormat('l, d F Y'),
        ];

        // 5. Antrean Berkas Perlu Perhatian (Dinamis dari Surat & Pengaduan Nyata)
        $priorityQueue = collect();

        $activeComplaints = Complaint::with('village')
            ->whereIn('status', ['unread', 'read'])
            ->latest('created_at')
            ->take(5)
            ->get();

        foreach ($activeComplaints as $c) {
            $priorityQueue->push((object)[
                'id' => $c->id,
                'tracking_code' => $c->ticket_number ?? 'ADUAN-' . substr($c->id, 0, 8),
                'applicant_name' => $c->sender_name ?? 'Warga Anonim',
                'service_type' => 'Pengaduan: ' . ($c->category ?? 'Pelayanan Umum'),
                'village' => $c->village ? ($c->village->type . ' ' . $c->village->name) : 'Kecamatan Mallusetasi',
                'urgency' => $c->status === 'unread' ? 'Tinggi' : 'Normal',
                'status' => $c->status === 'unread' ? 'Menunggu Verifikasi' : 'Dalam Penanganan',
                'time_ago' => $c->created_at ? $c->created_at->diffForHumans() : 'Baru saja',
                'url' => route('admin.complaints.show', $c->id),
                'type' => 'complaint',
                'timestamp' => $c->created_at,
            ]);
        }

        $activeLetters = LetterRequest::with('village')
            ->whereIn('status', ['pending', 'submitted', 'processing'])
            ->latest('created_at')
            ->take(5)
            ->get();

        foreach ($activeLetters as $l) {
            $isPending = in_array($l->status, ['pending', 'submitted'], true);
            $priorityQueue->push((object)[
                'id' => $l->id,
                'tracking_code' => $l->tracking_code ?? 'SURAT-' . substr($l->id, 0, 8),
                'applicant_name' => $l->applicant_name ?? 'Pemohon',
                'service_type' => $l->service_name ?? 'Surat Administrasi',
                'village' => $l->village ? ($l->village->type . ' ' . $l->village->name) : 'Kecamatan Mallusetasi',
                'urgency' => $isPending ? 'Tinggi' : 'Normal',
                'status' => $isPending ? 'Menunggu Verifikasi' : 'Sedang Diproses',
                'time_ago' => $l->created_at ? $l->created_at->diffForHumans() : 'Baru saja',
                'url' => route('admin.letters.show', $l->id),
                'type' => 'letter',
                'timestamp' => $l->created_at,
            ]);
        }

        // Jika tidak ada yang berstatus pending/unread, ambil berkas terbaru yang ada di database
        if ($priorityQueue->isEmpty()) {
            $latestLetters = LetterRequest::with('village')->latest('created_at')->take(3)->get();
            foreach ($latestLetters as $l) {
                $priorityQueue->push((object)[
                    'id' => $l->id,
                    'tracking_code' => $l->tracking_code ?? 'SURAT-' . substr($l->id, 0, 8),
                    'applicant_name' => $l->applicant_name ?? 'Pemohon',
                    'service_type' => $l->service_name ?? 'Surat Administrasi',
                    'village' => $l->village ? ($l->village->type . ' ' . $l->village->name) : 'Kecamatan Mallusetasi',
                    'urgency' => 'Normal',
                    'status' => ucfirst($l->status ?? 'Terkirim'),
                    'time_ago' => $l->created_at ? $l->created_at->diffForHumans() : 'Baru saja',
                    'url' => route('admin.letters.show', $l->id),
                    'type' => 'letter',
                    'timestamp' => $l->created_at,
                ]);
            }
        }

        $priorityQueue = $priorityQueue->sortByDesc('timestamp')->take(5)->values();

        // 6. Grafik Tren Pelayanan (Dinamis dari Database Selama 7 Hari Terakhir)
        $trendData = [];
        $indonesianDays = [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ];

        for ($i = 6; $i >= 0; $i--) {
            $date = $now->copy()->subDays($i)->startOfDay();
            $dayOfWeek = (int) $date->dayOfWeek;
            $dayName = $indonesianDays[$dayOfWeek];

            $pengajuanCount = LetterRequest::whereDate('created_at', $date)->count()
                            + Complaint::whereDate('created_at', $date)->count();

            $selesaiCount = LetterRequest::whereIn('status', ['completed', 'selesai', 'approved'])
                                ->whereDate('updated_at', $date)
                                ->count()
                          + Complaint::whereIn('status', ['followed_up', 'completed'])
                                ->whereDate('updated_at', $date)
                                ->count();

            $trendData[] = [
                'day' => $dayName,
                'date' => $date->format('d/m'),
                'pengajuan' => $pengajuanCount,
                'selesai' => $selesaiCount,
            ];
        }

        $maxTrend = max(1, collect($trendData)->max(fn ($d) => max($d['pengajuan'], $d['selesai'])));
        $peakItem = collect($trendData)->sortByDesc('pengajuan')->first();
        $peakDay = $peakItem['day'] ?? 'Senin';
        $peakCount = $peakItem['pengajuan'] ?? 0;

        // 7. Status Operasional Jadwal Pelayanan Hari Ini (Live Dinamis WITA)
        $serviceStatus = $profile->service_status;
        $isOpenNow = $serviceStatus['is_open'];
        $scheduleStatusText = $isOpenNow ? 'Buka Pelayanan Tatap Muka' : $serviceStatus['status_detail'];

        // 8. Data Kependudukan & Konten Website
        $totalCitizens = User::where('role', 'masyarakat')->count();
        $verifiedCitizens = User::where('role', 'masyarakat')
            ->whereHas('masyarakat', fn ($q) => $q->where('status_verifikasi', 'terverifikasi'))
            ->count();
        $unverifiedCitizens = max(0, $totalCitizens - $verifiedCitizens);

        $totalNews = Post::count();
        $publishedNews = Post::where('is_published', true)->count();
        $latestNews = Post::latest('created_at')->first();

        $totalFaqs = Faq::count();
        $activeFaqs = Faq::where('is_aktif', true)->count();

        $totalLogs = ActivityLog::count();
        $todayLogs = ActivityLog::whereDate('created_at', today())->count();
        $latestLog = ActivityLog::latest('created_at')->first();

        $slidesCount = is_array($profile->hero_slides_data) ? count($profile->hero_slides_data) : 3;

        $menuSummaries = [
            'letters' => [
                'total' => $totalLetters,
                'pending' => $pendingLettersCount,
                'processing' => $processingLettersCount,
                'completed' => $completedLettersCount,
                'rejected' => $rejectedLettersCount,
            ],
            'complaints' => [
                'total' => $complaintCounts['all'],
                'unread' => $complaintCounts['unread'],
                'read' => $complaintCounts['read'],
                'followed_up' => $complaintCounts['followed_up'],
            ],
            'citizens' => [
                'total' => $totalCitizens,
                'verified' => $verifiedCitizens,
                'unverified' => $unverifiedCitizens,
                'villages' => $villagesCount > 0 ? $villagesCount : 8,
            ],
            'profile' => [
                'camat_name' => $profile->nama_camat ?? 'ANDI SANDY MULAPUTRA, S.E., M.M.',
                'sekcam_name' => $profile->sekcam_name ?? 'MUHAMMAD TAHIR, S.Sos.',
                'population' => $profile->total_penduduk ?? 25670,
                'area_size' => $profile->luas_wilayah ?? 165.20,
                'tte_active' => (bool) ($profile->tte_signature_image || ($settings['bsre_cert_id'] ?? false)),
            ],
            'hero' => [
                'slides_count' => $slidesCount,
                'rotation_sec' => 6,
                'effect' => 'Ken Burns & Glassmorphism',
            ],
            'news' => [
                'total' => $totalNews,
                'published' => $publishedNews,
                'latest_title' => $latestNews?->title ?? 'Belum ada publikasi berita',
            ],
            'schedule' => [
                'senin_kamis' => ($schedule['senin_kamis']['buka'] ?? '08:00') . ' - ' . ($schedule['senin_kamis']['tutup'] ?? '16:00'),
                'jumat' => ($schedule['jumat']['buka'] ?? '08:00') . ' - ' . ($schedule['jumat']['tutup'] ?? '15:30'),
                'is_open' => $isOpenNow,
                'status_text' => $scheduleStatusText,
            ],
            'faqs' => [
                'total' => $totalFaqs,
                'active' => $activeFaqs,
            ],
            'logs' => [
                'total' => $totalLogs,
                'today' => $todayLogs,
                'latest_user' => $latestLog?->user_name ?? 'Administrator',
                'latest_action' => $latestLog?->action ?? 'Sistem Beroperasi',
                'latest_time' => $latestLog?->created_at ? $latestLog->created_at->diffForHumans() : 'Baru saja',
            ],
            'settings' => [
                'bsre_cert_id' => $settings['bsre_cert_id'] ?? 'CERT-MALLU-2026-092',
                'tte_provider' => $settings['tte_provider'] ?? 'Pemerintah Kabupaten Barru',
                'whatsapp_enabled' => (bool) ($settings['whatsapp_enabled'] ?? true),
                'maintenance_mode' => filter_var($settings['maintenance_mode'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ],
        ];

        return view('admin.dashboard', compact(
            'stats',
            'periodStats',
            'priorityQueue',
            'trendData',
            'maxTrend',
            'peakDay',
            'peakCount',
            'complaintCounts',
            'menuSummaries'
        ));
    }

    /**
     * Halaman Pusat Aktivitas (Live Activity Log)
     */
    public function activity(): View
    {
        return view('admin.activity');
    }

    /**
     * Halaman Verifikasi Dokumen (Digabung & dialihkan ke Pengajuan Surat - Menunggu Verifikasi)
     */
    public function verification(): RedirectResponse
    {
        return redirect()->route('admin.letters.index', ['status' => 'pending']);
    }

    /**
     * Halaman Data Masyarakat (Direktori Akun Warga Terdaftar Kecamatan Mallusetasi)
     */
    public function citizens(Request $request): View
    {
        $query = User::where('role', 'masyarakat')->with(['masyarakat']);

        // Filter pencarian: Nama, NIK, No WA, Email, Alamat
        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('alamat_email', 'like', "%{$search}%")
                    ->orWhere('no_wa', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%")
                    ->orWhereHas('masyarakat', function ($sub) use ($search) {
                        $sub->where('nik', 'like', "%{$search}%");
                    });
            });
        }

        // Filter Status Verifikasi: 'terverifikasi', 'perlu_validasi', 'perlu_perbaikan' (serta alias 'verified', 'unverified')
        if ($status = $request->input('status')) {
            if (in_array($status, ['terverifikasi', 'verified'], true)) {
                $query->whereHas('masyarakat', fn ($sub) => $sub->where('status_verifikasi', 'terverifikasi'));
            } elseif ($status === 'perlu_perbaikan') {
                $query->whereHas('masyarakat', fn ($sub) => $sub->where('status_verifikasi', 'perlu_perbaikan'));
            } elseif (in_array($status, ['perlu_validasi', 'unverified'], true)) {
                $query->where(function ($q) {
                    $q->whereHas('masyarakat', function ($sub) {
                        $sub->where('status_verifikasi', '!=', 'terverifikasi')
                            ->orWhereNull('status_verifikasi');
                    })->orDoesntHave('masyarakat');
                });
            }
        }

        // Filter Desa / Kelurahan Domisili
        if ($village = $request->input('village')) {
            $query->where('desa_kelurahan', $village);
        }

        $citizens = $query->latest('created_at')->paginate(12)->withQueryString();

        // 4 Kartu Statistik Dinamis
        $totalCitizens = User::where('role', 'masyarakat')->count();
        $verifiedCitizens = User::where('role', 'masyarakat')
            ->whereHas('masyarakat', fn ($q) => $q->where('status_verifikasi', 'terverifikasi'))
            ->count();
        $unverifiedCitizens = $totalCitizens - $verifiedCitizens;
        $monthlyUpdates = User::where('role', 'masyarakat')
            ->where('updated_at', '>=', now()->startOfMonth())
            ->count();
        $percentValid = $totalCitizens > 0 ? round(($verifiedCitizens / $totalCitizens) * 100, 1) : 0;

        // Data Kualitas
        $needReviewCount = $unverifiedCitizens;
        $missingKtpCount = User::where('role', 'masyarakat')
            ->where(function ($q) {
                $q->whereDoesntHave('masyarakat')
                    ->orWhereHas('masyarakat', fn ($sub) => $sub->whereNull('foto_ktp'));
            })->count();
        $newThisMonth = User::where('role', 'masyarakat')
            ->where('created_at', '>=', now()->startOfMonth())
            ->count();

        $stats = [
            'total' => $totalCitizens,
            'verified' => $verifiedCitizens,
            'unverified' => $unverifiedCitizens,
            'monthly_updates' => $monthlyUpdates,
            'percent_valid' => $percentValid,
            'missing_ktp' => $missingKtpCount,
            'new_this_month' => $newThisMonth,
        ];

        $villagesList = ['Mallawa', 'Palanro', 'Bojo Baru', 'Cilellang', 'Nepo', 'Bojo', 'Kupa', 'Manuba'];

        return view('admin.citizens', compact('citizens', 'stats', 'villagesList'));
    }

    /**
     * Tambah Akun / Data Warga Baru secara langsung dari Dashboard Operator
     */
    public function storeCitizen(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'nik' => 'required|numeric|digits:16|unique:masyarakat,nik',
            'email' => 'nullable|email|max:100|unique:users,email',
            'no_wa' => 'required|string|max:20',
            'desa_kelurahan' => 'required|string|max:100',
            'alamat' => 'required|string|max:500',
            'status_verifikasi' => 'required|in:terverifikasi,perlu_validasi,perlu_perbaikan',
            'catatan_verifikasi' => 'required_if:status_verifikasi,perlu_perbaikan|nullable|string|max:1000',
            'pekerjaan' => 'nullable|string|max:100',
        ], [
            'nama.required' => 'Nama lengkap warga wajib diisi.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.unique' => 'NIK ini sudah terdaftar dalam sistem.',
            'nik.digits' => 'NIK harus 16 digit angka.',
            'email.unique' => 'Email ini sudah terdaftar di sistem.',
            'desa_kelurahan.required' => 'Wilayah desa/kelurahan wajib dipilih.',
            'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'catatan_verifikasi.required_if' => 'Keterangan perbaikan wajib diisi jika status Perlu Perbaikan dipilih.',
        ]);

        $email = !empty($validated['email']) ? $validated['email'] : ($validated['nik'] . '@warga.mallusetasi.go.id');

        $user = User::create([
            'nama' => $validated['nama'],
            'name' => User::generateUniqueUsername($validated['nama'], $email),
            'email' => $email,
            'alamat_email' => $email,
            'password' => Hash::make('password123'),
            'role' => 'masyarakat',
            'no_wa' => $validated['no_wa'],
            'desa_kelurahan' => $validated['desa_kelurahan'],
            'alamat' => $validated['alamat'],
            'pekerjaan' => $validated['pekerjaan'] ?? 'Wiraswasta',
        ]);

        $masyarakat = Masyarakat::create([
            'user_id' => $user->id_user,
            'nik' => $validated['nik'],
            'status_verifikasi' => $validated['status_verifikasi'],
            'verified_at' => $validated['status_verifikasi'] === 'terverifikasi' ? now() : null,
            'catatan_verifikasi' => $validated['status_verifikasi'] === 'perlu_perbaikan'
                ? ($validated['catatan_verifikasi'] ?? null)
                : null,
        ]);

        // Kirim notifikasi WhatsApp via Fonnte
        try {
            app(\App\Services\FonnteWhatsappService::class)->sendCitizenRegistered($user, $masyarakat);
            if ($validated['status_verifikasi'] === 'terverifikasi') {
                app(\App\Services\FonnteWhatsappService::class)->sendCitizenVerificationStatus($user, $masyarakat, true);
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('[Fonnte WA] Gagal kirim notifikasi warga: ' . $e->getMessage());
        }

        return redirect()->route('admin.citizens')
            ->with('success', 'Data warga ' . $user->nama . ' (NIK: ' . $validated['nik'] . ') berhasil ditambahkan ke direktori masyarakat!');
    }

    /**
     * Perbarui data warga dari panel admin
     */
    public function updateCitizen(Request $request, string $id): RedirectResponse
    {
        $user = User::where('id_user', $id)->firstOrFail();

        $masyarakat = $user->masyarakat;
        $masyarakatId = $masyarakat ? $masyarakat->id_masyarakat : null;

        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'nik' => [
                'required',
                'numeric',
                'digits:16',
                Rule::unique('masyarakat', 'nik')->ignore($masyarakatId, 'id_masyarakat'),
            ],
            'email' => [
                'nullable',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($user->id_user, 'id_user'),
            ],
            'no_wa' => 'required|string|max:20',
            'desa_kelurahan' => 'required|string|max:100',
            'alamat' => 'required|string|max:500',
            'status_verifikasi' => 'required|in:terverifikasi,perlu_validasi,perlu_perbaikan',
            'catatan_verifikasi' => 'required_if:status_verifikasi,perlu_perbaikan|nullable|string|max:1000',
            'pekerjaan' => 'nullable|string|max:100',
        ], [
            'nama.required' => 'Nama lengkap warga wajib diisi.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.unique' => 'NIK ini sudah terdaftar untuk warga lain.',
            'nik.digits' => 'NIK harus 16 digit angka.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'desa_kelurahan.required' => 'Wilayah desa/kelurahan wajib dipilih.',
            'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'catatan_verifikasi.required_if' => 'Keterangan perbaikan wajib diisi jika status Perlu Perbaikan dipilih.',
        ]);

        $user->nama = $validated['nama'];
        if (empty($user->name)) {
            $user->name = User::generateUniqueUsername($validated['nama'], $validated['email'] ?? $user->email);
        }
        if (!empty($validated['email'])) {
            $user->email = $validated['email'];
            $user->alamat_email = $validated['email'];
        }
        $user->no_wa = $validated['no_wa'];
        $user->desa_kelurahan = $validated['desa_kelurahan'];
        $user->alamat = $validated['alamat'];
        $user->pekerjaan = $validated['pekerjaan'] ?? ($user->pekerjaan ?? 'Wiraswasta');
        $user->save();

        if (!$masyarakat) {
            $masyarakat = new Masyarakat();
            $masyarakat->user_id = $user->id_user;
        }

        $masyarakat->nik = $validated['nik'];
        $prevStatus = $masyarakat->status_verifikasi;
        $masyarakat->status_verifikasi = $validated['status_verifikasi'];
        $masyarakat->catatan_verifikasi = $validated['status_verifikasi'] === 'perlu_perbaikan'
            ? ($validated['catatan_verifikasi'] ?? null)
            : null;
        if ($validated['status_verifikasi'] === 'terverifikasi' && $prevStatus !== 'terverifikasi') {
            $masyarakat->verified_at = now();
            $masyarakat->save();
            \Illuminate\Support\Facades\Cache::forget('citizen_profile_repaired_' . $user->id_user);
            try {
                app(\App\Services\FonnteWhatsappService::class)->sendCitizenVerificationStatus($user, $masyarakat, true);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('[Fonnte WA] Gagal kirim notifikasi verifikasi warga: ' . $e->getMessage());
            }
        } elseif ($validated['status_verifikasi'] !== 'terverifikasi' && ($prevStatus === 'terverifikasi' || $validated['status_verifikasi'] === 'perlu_perbaikan')) {
            $masyarakat->verified_at = null;
            $masyarakat->save();
            try {
                app(\App\Services\FonnteWhatsappService::class)->sendCitizenVerificationStatus($user, $masyarakat, false);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('[Fonnte WA] Gagal kirim notifikasi batal verifikasi warga: ' . $e->getMessage());
            }
        } else {
            $masyarakat->save();
        }

        return redirect()->route('admin.citizens')
            ->with('success', 'Data warga ' . $user->nama . ' berhasil diperbarui.');
    }

    /**
     * Toggle status verifikasi warga (Terverifikasi <-> Perlu Validasi)
     */
    public function toggleCitizenVerification(string $id): RedirectResponse
    {
        $user = User::where('id_user', $id)->firstOrFail();

        $masyarakat = $user->masyarakat;
        if (! $masyarakat) {
            $masyarakat = Masyarakat::create([
                'user_id' => $user->id_user,
                'nik' => '731102' . str_pad((string) rand(1000000000, 9999999999), 10, '0', STR_PAD_LEFT),
                'status_verifikasi' => 'perlu_validasi',
            ]);
        }

        if ($masyarakat->status_verifikasi === 'terverifikasi') {
            $masyarakat->status_verifikasi = 'perlu_validasi';
            $masyarakat->verified_at = null;
            $masyarakat->save();
            $msg = 'Status verifikasi data warga ' . $user->nama . ' dikembalikan ke: Perlu Validasi.';
            try {
                app(\App\Services\FonnteWhatsappService::class)->sendCitizenVerificationStatus($user, $masyarakat, false);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('[Fonnte WA] Gagal kirim notifikasi batal verifikasi: ' . $e->getMessage());
            }
        } else {
            $masyarakat->status_verifikasi = 'terverifikasi';
            $masyarakat->verified_at = now();
            $masyarakat->catatan_verifikasi = null;
            $masyarakat->save();
            \Illuminate\Support\Facades\Cache::forget('citizen_profile_repaired_' . $user->id_user);
            $msg = 'Identitas dan akun warga ' . $user->nama . ' (NIK: ' . $masyarakat->nik . ') BERHASIL DIVERIFIKASI!';
            try {
                app(\App\Services\FonnteWhatsappService::class)->sendCitizenVerificationStatus($user, $masyarakat, true);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('[Fonnte WA] Gagal kirim notifikasi verifikasi: ' . $e->getMessage());
            }
        }

        return back()->with('success', $msg);
    }

    /**
     * Tandai akun warga Perlu Perbaikan beserta keterangan apa yang harus diperbaiki
     */
    public function markCitizenNeedsRevision(Request $request, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'catatan_verifikasi' => 'required|string|max:1000',
        ], [
            'catatan_verifikasi.required' => 'Keterangan apa yang harus diperbaiki wajib diisi.',
        ]);

        $user = User::where('id_user', $id)->firstOrFail();

        $masyarakat = $user->masyarakat;
        if (! $masyarakat) {
            $masyarakat = Masyarakat::create([
                'user_id' => $user->id_user,
                'nik' => '731102' . str_pad((string) rand(1000000000, 9999999999), 10, '0', STR_PAD_LEFT),
                'status_verifikasi' => 'perlu_perbaikan',
            ]);
        }

        $masyarakat->status_verifikasi = 'perlu_perbaikan';
        $masyarakat->verified_at = null;
        $masyarakat->catatan_verifikasi = trim($validated['catatan_verifikasi']);
        $masyarakat->save();

        try {
            app(\App\Services\FonnteWhatsappService::class)->sendCitizenVerificationStatus($user, $masyarakat, false);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('[Fonnte WA] Gagal kirim notifikasi perlu perbaikan: ' . $e->getMessage());
        }

        return back()->with('success', 'Status akun warga ' . $user->nama . ' ditandai Perlu Perbaikan beserta keterangannya.');
    }

    /**
     * Hapus data akun warga
     */
    public function destroyCitizen(string $id): RedirectResponse
    {
        $user = User::where('id_user', $id)->firstOrFail();

        $nama = $user->nama;
        if ($user->masyarakat) {
            $user->masyarakat->delete();
        }
        $user->delete();

        return back()->with('success', 'Data warga ' . $nama . ' berhasil dihapus dari direktori.');
    }

    /**
     * Ekspor Data Kependudukan Warga ke file CSV
     */
    public function exportCitizens()
    {
        $citizens = User::where('role', 'masyarakat')->with('masyarakat')->latest('created_at')->get();
        $filename = 'data-masyarakat-mallusetasi-' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($citizens) {
            $handle = fopen('php://output', 'w');
            fputs($handle, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM
            fputcsv($handle, ['No', 'NIK', 'Nama Lengkap', 'Desa / Kelurahan', 'Alamat Domisili', 'Nomor WhatsApp', 'Email', 'Pekerjaan', 'Status Verifikasi', 'Tanggal Pendaftaran']);

            foreach ($citizens as $idx => $c) {
                fputcsv($handle, [
                    $idx + 1,
                    $c->masyarakat?->nik ?? '-',
                    $c->nama ?? $c->name,
                    $c->desa_kelurahan ?? '-',
                    $c->alamat ?? '-',
                    $c->no_wa ?? '-',
                    $c->email ?? $c->alamat_email,
                    $c->pekerjaan ?? '-',
                    match ($c->masyarakat?->status_verifikasi) {
                        'terverifikasi' => 'Terverifikasi',
                        'perlu_perbaikan' => 'Perlu Perbaikan',
                        default => 'Perlu Validasi',
                    },
                    $c->created_at ? $c->created_at->format('d/m/Y H:i') : '-',
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Halaman Media & Galeri
     */
    public function gallery(): View
    {
        return view('admin.gallery');
    }

    protected function getOrCreateProfile(): Profile
    {
        $profile = Profile::first();
        if ($profile) {
            return $profile;
        }

        return Profile::create([
            'history' => 'Kecamatan Mallusetasi Kabupaten Barru',
            'vision' => 'Terwujudnya Pelayanan Publik Mallusetasi yang Prima',
            'mission' => 'Memberikan pelayanan terbaik bagi seluruh masyarakat',
            'total_population' => 30000,
            'male_population' => 15000,
            'female_population' => 15000,
            'total_families' => 8000,
            'area_size' => 216.58,
            'camat_name' => 'H. Syamsir, S.Sos., M.Si.',
            'camat_nip' => '19720512 199803 1 005',
        ]);
    }

    /**
     * Halaman Jadwal Pelayanan
     */
    public function schedule(): View
    {
        $profile = Profile::first();
        $schedule = $profile ? $profile->jadwal_pelayanan : [
            'senin_kamis' => ['buka' => '08:00', 'tutup' => '16:00'],
            'jumat' => ['buka' => '08:00', 'tutup' => '15:30'],
        ];
        $currentStatus = $profile ? $profile->service_status : (new Profile())->checkServiceStatus();
        $settings = $profile?->settings ?? [];

        return view('admin.schedule', compact('schedule', 'currentStatus', 'settings'));
    }

    /**
     * Update Jadwal Pelayanan
     */
    public function updateSchedule(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'senin_kamis.buka' => ['required', 'string'],
            'senin_kamis.tutup' => ['required', 'string'],
            'jumat.buka' => ['required', 'string'],
            'jumat.tutup' => ['required', 'string'],
            'operating_hours' => ['required', 'string', 'max:255'],
            'sla_hours' => ['required', 'string', 'max:100'],
        ]);

        $profile = $this->getOrCreateProfile();
        $profile->service_schedule = [
            'senin_kamis' => $validated['senin_kamis'],
            'jumat' => $validated['jumat'],
        ];
        $existingSettings = $profile->settings;
        $profile->system_settings = array_merge($existingSettings, [
            'operating_hours' => $validated['operating_hours'],
            'sla_hours' => $validated['sla_hours'],
        ]);
        $profile->save();

        ActivityLog::record(
            'Jadwal',
            'Update Jadwal Layanan',
            'Memperbarui jam operasional: Senin-Kamis (' . $validated['senin_kamis']['buka'] . '-' . $validated['senin_kamis']['tutup'] . '), Jumat (' . $validated['jumat']['buka'] . '-' . $validated['jumat']['tutup'] . ')',
            'Sukses'
        );

        return redirect()->route('admin.schedule')
            ->with('success', 'Jadwal pelayanan berhasil disimpan dan disinkronkan ke halaman utama website!');
    }

    /**
     * Halaman FAQ & Informasi
     */
    public function faq(Request $request): View
    {
        Faq::whereIn('kategori', ['TTE Elektronik', 'Tanda Tangan Elektronik (TTE) Elektronik', 'TTE'])
            ->update(['kategori' => 'Tanda Tangan Elektronik (TTE)']);

        $query = Faq::query();

        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($q) use ($keyword) {
                $q->where('pertanyaan', 'like', "%{$keyword}%")
                  ->orWhere('jawaban', 'like', "%{$keyword}%")
                  ->orWhere('kategori', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('kategori') && $request->kategori !== 'all') {
            $query->where('kategori', $request->kategori);
        }

        $faqs = $query->orderBy('urutan', 'asc')->latest('updated_at')->get();

        $totalFaq = Faq::count();
        $activeCategories = Faq::distinct('kategori')->count('kategori');
        $activeFaq = Faq::where('is_aktif', true)->count();
        $publicationRate = $totalFaq > 0 ? round(($activeFaq / $totalFaq) * 100) . '%' : '100%';
        $categories = Faq::distinct('kategori')->pluck('kategori');

        return view('admin.faq.index', compact('faqs', 'totalFaq', 'activeCategories', 'activeFaq', 'publicationRate', 'categories'));
    }

    /**
     * Tambah Pertanyaan FAQ Baru
     */
    public function storeFaq(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kategori' => ['required', 'string', 'max:100'],
            'pertanyaan' => ['required', 'string', 'max:255'],
            'jawaban' => ['required', 'string'],
            'urutan' => ['nullable', 'integer'],
            'is_aktif' => ['nullable'],
        ]);

        $maxUrutan = Faq::max('urutan') ?? 0;
        $faq = Faq::create([
            'kategori' => $validated['kategori'],
            'pertanyaan' => $validated['pertanyaan'],
            'jawaban' => $validated['jawaban'],
            'urutan' => $validated['urutan'] ?? ($maxUrutan + 1),
            'is_aktif' => $request->has('is_aktif') ? (bool) $request->is_aktif : true,
        ]);

        ActivityLog::record('FAQ', 'Tambah FAQ Baru', 'Menambahkan FAQ baru: ' . $faq->pertanyaan, 'Sukses');

        return redirect()->route('admin.faq')
            ->with('success', 'Pertanyaan FAQ baru berhasil ditambahkan ke portal.');
    }

    /**
     * Perbarui Pertanyaan FAQ
     */
    public function updateFaq(Request $request, string $id): RedirectResponse
    {
        $faq = Faq::where('id_faq', $id)->firstOrFail();

        $validated = $request->validate([
            'kategori' => ['required', 'string', 'max:100'],
            'pertanyaan' => ['required', 'string', 'max:255'],
            'jawaban' => ['required', 'string'],
            'urutan' => ['nullable', 'integer'],
            'is_aktif' => ['nullable'],
        ]);

        $faq->update([
            'kategori' => $validated['kategori'],
            'pertanyaan' => $validated['pertanyaan'],
            'jawaban' => $validated['jawaban'],
            'urutan' => $validated['urutan'] ?? $faq->urutan,
            'is_aktif' => $request->has('is_aktif') ? (bool) $request->is_aktif : $faq->is_aktif,
        ]);

        ActivityLog::record('FAQ', 'Perbarui FAQ', 'Memperbarui pertanyaan FAQ: ' . $faq->pertanyaan, 'Sukses');

        return redirect()->route('admin.faq')
            ->with('success', 'Pertanyaan FAQ berhasil diperbarui.');
    }

    /**
     * Hapus Pertanyaan FAQ
     */
    public function destroyFaq(string $id): RedirectResponse
    {
        $faq = Faq::where('id_faq', $id)->firstOrFail();
        $title = $faq->pertanyaan;
        $faq->delete();

        ActivityLog::record('FAQ', 'Hapus FAQ', 'Menghapus pertanyaan FAQ: ' . $title, 'Sukses');

        return redirect()->route('admin.faq')
            ->with('success', 'Pertanyaan FAQ berhasil dihapus dari direktori.');
    }

    /**
     * Toggle status aktif publikasi FAQ
     */
    public function toggleActiveFaq(string $id): RedirectResponse
    {
        $faq = Faq::where('id_faq', $id)->firstOrFail();
        $faq->is_aktif = ! $faq->is_aktif;
        $faq->save();

        $statusText = $faq->is_aktif ? 'diaktifkan' : 'dinonaktifkan';
        ActivityLog::record('FAQ', 'Ubah Status Publikasi FAQ', 'Status FAQ ' . $faq->pertanyaan . ' diubah menjadi ' . $statusText, 'Sukses');

        return back()->with('success', 'Status publikasi FAQ berhasil ' . $statusText . '.');
    }

    /**
     * Halaman Operasional: Jenis & Persyaratan Layanan
     */
    public function requirements(): View
    {
        return view('admin.requirements.index');
    }

    /**
     * Halaman Operasional: Petugas & Penugasan Loket
     */
    public function officers(): View
    {
        return view('admin.officers.index');
    }

    /**
     * Halaman Laporan & Sistem: Laporan & Statistik
     */
    public function reports(Request $request): View
    {
        $range = $request->get('range', '30');
        $dateThreshold = match ($range) {
            '7' => now()->subDays(7),
            'year' => now()->startOfYear(),
            default => now()->subDays(30),
        };

        $lettersQuery = LetterRequest::where('created_at', '>=', $dateThreshold);
        $complaintsQuery = Complaint::where('created_at', '>=', $dateThreshold);

        $totalLetters = (clone $lettersQuery)->count();
        $totalComplaints = (clone $complaintsQuery)->count();
        $totalApplications = $totalLetters + $totalComplaints;

        $completedLetters = (clone $lettersQuery)->where('status', 'completed')->count();
        $completedComplaints = (clone $complaintsQuery)->where('status', 'followed_up')->count();
        $totalCompleted = $completedLetters + $completedComplaints;

        $completionRate = $totalApplications > 0
            ? round(($totalCompleted / $totalApplications) * 100, 1)
            : 100.0;

        $complaintResolutionRate = $totalComplaints > 0
            ? round(($completedComplaints / $totalComplaints) * 100, 1)
            : 100.0;

        $ikmScore = $completionRate > 0
            ? number_format(min(99.0, max(85.0, $completionRate * 0.98)), 1)
            : '95.0';

        // Sebaran 8 Wilayah Desa & Kelurahan Mallusetasi
        $allVillages = Village::orderBy('name')->get();
        $villageStats = [];
        foreach ($allVillages as $v) {
            $lCount = LetterRequest::where('village_id', $v->id)->where('created_at', '>=', $dateThreshold)->count();
            $cCount = Complaint::where('village_id', $v->id)->where('created_at', '>=', $dateThreshold)->count();
            $vTotal = $lCount + $cCount;
            $percent = $totalApplications > 0 ? round(($vTotal / $totalApplications) * 100, 1) : 0;
            $villageStats[] = [
                'name' => ($v->type === 'kelurahan' ? 'Kelurahan ' : 'Desa ') . $v->name,
                'count' => $vTotal,
                'percent' => $percent,
            ];
        }

        // Porsi Jenis Layanan Populer
        $services = [
            'rekomendasi_nikah' => [
                'name' => 'Surat Rekomendasi Nikah',
                'count' => (clone $lettersQuery)->where('service_type', 'rekomendasi_nikah')->count(),
            ],
            'izin_fasilitas' => [
                'name' => 'Surat Izin Fasilitas Umum',
                'count' => (clone $lettersQuery)->where('service_type', 'izin_fasilitas')->count(),
            ],
        ];

        $serviceTotal = array_sum(array_column($services, 'count'));
        foreach ($services as $k => $s) {
            $services[$k]['percent'] = $serviceTotal > 0 ? round(($s['count'] / $serviceTotal) * 100) : 50;
        }

        return view('admin.reports.index', compact(
            'range',
            'totalApplications',
            'totalLetters',
            'totalComplaints',
            'completionRate',
            'complaintResolutionRate',
            'ikmScore',
            'villageStats',
            'services'
        ));
    }

    /**
     * Unduh Rekap Laporan Pelayanan (CSV)
     */
    public function exportReports(Request $request)
    {
        $filename = 'laporan-kinerja-mallusetasi-' . date('Y-m-d') . '.csv';
        $letters = LetterRequest::latest('created_at')->get();
        $complaints = Complaint::latest('created_at')->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($letters, $complaints) {
            $handle = fopen('php://output', 'w');
            fputs($handle, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM
            fputcsv($handle, ['=== REKAPITULASI LAPORAN PELAYANAN KECAMATAN MALLUSETASI ===']);
            fputcsv($handle, ['Tanggal Unduh', now()->translatedFormat('d F Y H:i:s')]);
            fputcsv($handle, ['Total Permohonan Surat', $letters->count()]);
            fputcsv($handle, ['Total Laporan Pengaduan', $complaints->count()]);
            fputcsv($handle, []);

            fputcsv($handle, ['--- DATA PERMOHONAN SURAT ---']);
            fputcsv($handle, ['No', 'Kode Tracking', 'Jenis Layanan', 'Nama Pemohon', 'NIK', 'Status', 'Nomor Surat', 'Tanggal Pengajuan']);
            foreach ($letters as $idx => $l) {
                fputcsv($handle, [
                    $idx + 1,
                    $l->tracking_code,
                    $l->service_type === 'rekomendasi_nikah' ? 'Rekomendasi Nikah' : 'Izin Fasilitas Umum',
                    $l->applicant_name,
                    $l->nik,
                    $l->status,
                    $l->letter_number ?? '-',
                    $l->created_at ? $l->created_at->format('d/m/Y H:i') : '-',
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['--- DATA LAPORAN PENGADUAN WARGA ---']);
            fputcsv($handle, ['No', 'Nomor Tiket', 'Nama Pelapor', 'Kategori', 'Lokasi', 'Status', 'Tanggal Pengaduan']);
            foreach ($complaints as $idx => $c) {
                fputcsv($handle, [
                    $idx + 1,
                    $c->ticket_number,
                    $c->sender_name,
                    $c->category ?? 'Umum',
                    $c->location ?? '-',
                    $c->status,
                    $c->created_at ? $c->created_at->format('d/m/Y H:i') : '-',
                ]);
            }

            fclose($handle);
        };

        ActivityLog::record('Laporan', 'Unduh Laporan Kinerja', 'Mengunduh berkas laporan rekapitulasi data pelayanan', 'Sukses');

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Halaman Laporan & Sistem: Log Aktivitas Audit Trail
     */
    public function logs(Request $request): View
    {
        $query = ActivityLog::latest('created_at');

        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($q) use ($keyword) {
                $q->where('user_name', 'like', "%{$keyword}%")
                  ->orWhere('action', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%")
                  ->orWhere('ip_address', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('module') && $request->module !== 'all') {
            $query->where('module', $request->module);
        }

        $logs = $query->paginate(15)->withQueryString();

        $totalToday = ActivityLog::whereDate('created_at', today())->count();
        $totalLogs = ActivityLog::count();
        $totalSuccess = ActivityLog::where('status', 'Sukses')->count();
        $successRate = $totalLogs > 0 ? round(($totalSuccess / $totalLogs) * 100, 1) . '%' : '100%';
        $failedAttempts = ActivityLog::whereIn('status', ['Gagal', 'Peringatan'])->count();
        $tteCount = ActivityLog::whereIn('module', ['TTE', 'TTE BSrE', 'TTE Elektronik'])->count();
        $modules = ActivityLog::distinct('module')->pluck('module');

        return view('admin.logs.index', compact('logs', 'totalToday', 'successRate', 'failedAttempts', 'tteCount', 'modules'));
    }

    /**
     * Ekspor Log Aktivitas (CSV)
     */
    public function exportLogs(Request $request)
    {
        $filename = 'audit-log-mallusetasi-' . date('Y-m-d') . '.csv';
        $logs = ActivityLog::latest('created_at')->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($logs) {
            $handle = fopen('php://output', 'w');
            fputs($handle, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM
            fputcsv($handle, ['No', 'Waktu', 'Aktor / Pengguna', 'Peran', 'Modul', 'Aktivitas', 'Rincian Peristiwa', 'Alamat IP', 'Status']);

            foreach ($logs as $idx => $log) {
                fputcsv($handle, [
                    $idx + 1,
                    $log->created_at ? $log->created_at->format('d/m/Y H:i:s') : '-',
                    $log->user_name,
                    $log->user_role,
                    $log->module,
                    $log->action,
                    $log->description,
                    $log->ip_address,
                    $log->status,
                ]);
            }

            fclose($handle);
        };

        ActivityLog::record('Log Aktivitas', 'Ekspor Log Audit', 'Mengunduh berkas riwayat audit trail aplikasi', 'Sukses');

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Halaman Laporan & Sistem: Admin & Hak Akses
     */
    public function roles(): View
    {
        return view('admin.roles.index');
    }

    /**
     * Halaman Laporan & Sistem: Pengaturan Sistem
     */
    public function settings(MailConfigService $mailConfig, \App\Services\GoogleDriveService $driveService): View
    {
        $profile = $this->getOrCreateProfile();
        $settings = $profile->settings;
        $smtpStatus = $mailConfig->getStatusSummary($profile);
        $driveCreds = $driveService->getCredentials($profile);

        return view('admin.settings.index', compact('settings', 'profile', 'smtpStatus', 'driveCreds'));
    }

    /**
     * Update Pengaturan Sistem
     */
    public function updateSettings(Request $request, MailConfigService $mailConfig): RedirectResponse
    {
        $validated = $request->validate([
            'app_name' => ['required', 'string', 'max:255'],
            'contact_email' => ['required', 'email', 'max:255'],
            'operating_hours' => ['nullable', 'string', 'max:255'],
            'sla_hours' => ['nullable', 'string', 'max:100'],
            'maintenance_mode' => ['nullable'],
            'maintenance_start_at' => ['nullable', 'date'],
            'maintenance_end_at' => ['nullable', 'date'],
            'bsre_api_url' => ['nullable', 'url', 'max:255'],
            'bsre_cert_id' => ['nullable', 'string', 'max:100'],
            'qr_layout' => ['nullable', 'string', 'in:qr_text,qr_only,official_stamp'],
            'current_tte_pin' => ['nullable', 'string', 'digits:6'],
            'tte_pin' => ['nullable', 'string', 'digits:6', 'confirmed'],
            'tte_signature_image' => ['nullable', 'string'],
            'whatsapp_sender' => ['required', 'string', 'max:50'],
            'whatsapp_token' => ['required', 'string', 'max:255'],
            'whatsapp_template' => ['required', 'string'],
            'smtp_host' => ['nullable', 'string', 'max:255'],
            'smtp_port' => ['nullable', 'integer', 'in:587,465'],
            'smtp_username' => ['nullable', 'email', 'max:255'],
            'smtp_app_password' => ['nullable', 'string', 'max:100'],
            'session_lifetime' => ['required', 'integer', 'min:5', 'max:1440'],
            'max_login_attempts' => ['required', 'integer', 'min:1', 'max:20'],
            'citizen_idle_logout_enabled' => ['nullable'],
            'citizen_idle_timeout_minutes' => ['nullable', 'integer', 'min:1', 'max:1440'],
            'google_drive_enabled' => ['nullable'],
            'google_drive_client_id' => ['nullable', 'string', 'max:255'],
            'google_drive_client_secret' => ['nullable', 'string', 'max:255'],
            'google_drive_api_key' => ['nullable', 'string', 'max:255'],
            'google_drive_folder_name' => ['nullable', 'string', 'max:120'],
            'village_urls' => ['nullable', 'array'],
            'village_urls.*' => ['nullable', 'url', 'max:255'],
            'social_urls' => ['nullable', 'array'],
            'social_urls.*' => ['nullable', 'url', 'max:255'],
        ], [
            'current_tte_pin.digits' => 'PIN TTE sebelumnya harus berupa 6 digit angka.',
            'tte_pin.digits' => 'PIN TTE baru harus berupa 6 digit angka.',
            'tte_pin.confirmed' => 'Konfirmasi PIN TTE baru tidak cocok.',
        ]);

        $validated['citizen_idle_logout_enabled'] = $request->boolean('citizen_idle_logout_enabled');
        $validated['citizen_idle_timeout_minutes'] = max(1, (int) ($validated['citizen_idle_timeout_minutes'] ?? ($existing['citizen_idle_timeout_minutes'] ?? 15)));
        $validated['maintenance_mode'] = $request->boolean('maintenance_mode');
        if ($validated['maintenance_mode']) {
            $validated['maintenance_start_at'] = !empty($validated['maintenance_start_at'])
                ? $validated['maintenance_start_at']
                : now()->format('Y-m-d\TH:i');
            $validated['maintenance_end_at'] = !empty($validated['maintenance_end_at'])
                ? $validated['maintenance_end_at']
                : now()->addHours(2)->format('Y-m-d\TH:i');
        }

        $profile = $this->getOrCreateProfile();
        if ($request->has('tte_signature_image')) {
            $profile->tte_signature_image = $request->filled('tte_signature_image') ? $request->input('tte_signature_image') : null;
            $validated['tte_signature_image'] = $profile->tte_signature_image;
        }
        $existing = $profile->settings;
        if ($request->input('action') === 'update_tte_pin' && ! $request->filled('tte_pin')) {
            return back()->withInput($request->except(['current_tte_pin', 'tte_pin', 'tte_pin_confirmation']))->withErrors([
                'tte_pin' => 'PIN TTE baru wajib diisi 6 digit angka.',
            ]);
        }
        if ($request->filled('tte_pin')) {
            $hasExistingPin = trim((string) ($existing['tte_pin'] ?? '')) !== '';
            if ($hasExistingPin && ! $profile->verifyTtePin($request->input('current_tte_pin'))) {
                return back()->withInput($request->except(['current_tte_pin', 'tte_pin', 'tte_pin_confirmation']))->withErrors([
                    'current_tte_pin' => 'PIN TTE sebelumnya tidak sesuai atau wajib diisi untuk mengganti PIN baru.',
                ]);
            }
            $validated['tte_pin'] = \Illuminate\Support\Facades\Hash::make($request->input('tte_pin'));
        } else {
            unset($validated['tte_pin']);
            $storedPin = (string) ($existing['tte_pin'] ?? '');
            if ($storedPin !== '' && ! str_starts_with($storedPin, '$2y$') && ! str_starts_with($storedPin, '$2a$') && ! str_starts_with($storedPin, '$argon2')) {
                $validated['tte_pin'] = \Illuminate\Support\Facades\Hash::make($storedPin);
            }
        }
        unset($validated['current_tte_pin']);
        if ($request->filled('smtp_app_password')) {
            $validated['smtp_app_password_enc'] = $mailConfig->encryptPassword($request->input('smtp_app_password'));
        }
        unset($validated['smtp_app_password']);

        $driveService = app(\App\Services\GoogleDriveService::class);
        $validated['google_drive_enabled'] = $request->boolean('google_drive_enabled');
        $validated['google_drive_client_id'] = trim((string) ($validated['google_drive_client_id'] ?? ($existing['google_drive_client_id'] ?? '')));
        $validated['google_drive_folder_name'] = trim((string) ($validated['google_drive_folder_name'] ?? '')) ?: ($existing['google_drive_folder_name'] ?? 'Surat TTE Kecamatan Mallusetasi');

        if ($request->filled('google_drive_client_secret')) {
            $validated['google_drive_client_secret_enc'] = $driveService->encryptValue($request->input('google_drive_client_secret'));
        }
        unset($validated['google_drive_client_secret']);

        if ($request->filled('google_drive_api_key')) {
            $validated['google_drive_api_key_enc'] = $driveService->encryptValue($request->input('google_drive_api_key'));
        }
        unset($validated['google_drive_api_key']);

        if (isset($validated['village_urls']) && is_array($validated['village_urls'])) {
            $defaultUrls = $existing['village_urls'] ?? [];
            $mergedUrls = [];
            foreach ($defaultUrls as $key => $defaultUrl) {
                $submitted = trim((string) ($validated['village_urls'][$key] ?? ''));
                $mergedUrls[$key] = $submitted !== '' ? $submitted : $defaultUrl;
            }
            $validated['village_urls'] = $mergedUrls;
        }

        if (isset($validated['social_urls']) && is_array($validated['social_urls'])) {
            $validated['social_urls'] = [
                'facebook' => trim((string) ($validated['social_urls']['facebook'] ?? '')),
                'instagram' => trim((string) ($validated['social_urls']['instagram'] ?? '')),
                'tiktok' => trim((string) ($validated['social_urls']['tiktok'] ?? '')),
            ];
        }
        if (! $request->filled('operating_hours')) {
            unset($validated['operating_hours']);
        }
        if (! $request->filled('sla_hours')) {
            unset($validated['sla_hours']);
        }
        $profile->system_settings = array_merge($existing, $validated);
        $profile->save();

        ActivityLog::record('Pengaturan', 'Update Konfigurasi', 'Menyimpan konfigurasi parameter sistem, tanda tangan elektronik, spesimen, dan gateway', 'Sukses');

        $activeTab = $request->input('active_tab', 'general');
        $redirectUrl = ($activeTab && $activeTab !== 'general')
            ? route('admin.settings', ['tab' => $activeTab])
            : route('admin.settings');

        return redirect($redirectUrl)
            ->with('success', 'Seluruh konfigurasi sistem dan integrasi berhasil disimpan serta diterapkan!');
    }

    /**
     * Kirim Email Uji Coba SMTP ke Email Resmi Kecamatan
     */
    public function sendTestEmail(MailConfigService $mailConfig): RedirectResponse
    {
        $profile = $this->getOrCreateProfile();
        $mailConfig->applyDynamicSmtpConfig($profile);
        $targetEmail = $mailConfig->resolveTargetEmail($profile);

        if (config('mail.default') === 'smtp' && ! $mailConfig->hasSmtpPassword($profile)) {
            return redirect()->route('admin.settings', ['tab' => 'notification'])
                ->with('warning', 'Sandi Aplikasi Gmail (MAIL_PASSWORD) belum diisi. Silakan isi 16 digit Sandi Aplikasi Google pada kolom di bawah lalu simpan terlebih dahulu.');
        }

        try {
            $body = "Halo Administrator,\n\n"
                . "Ini adalah email uji coba otomatis dari Portal Resmi Kecamatan Mallusetasi.\n"
                . "Jika Anda menerima pesan ini di inbox {$targetEmail}, berarti pengiriman pesan warga via SMTP Gmail sudah berfungsi dengan baik.\n\n"
                . 'Waktu pengiriman: ' . now()->setTimezone('Asia/Makassar')->format('d-m-Y H:i:s') . ' WITA';

            Mail::raw($body, function ($message) use ($targetEmail) {
                $message->to($targetEmail)
                    ->subject('[Uji Coba] Koneksi SMTP Gmail Portal Kecamatan Mallusetasi');
            });

            return redirect()->route('admin.settings', ['tab' => 'notification'])
                ->with('success', 'Email uji coba berhasil dikirim ke ' . $targetEmail . '! Silakan periksa Kotak Masuk / folder Spam pada Gmail tersebut.');
        } catch (\Throwable $e) {
            Log::error('[Test Mail] Pengiriman uji coba ke ' . $targetEmail . ' gagal: ' . $e->getMessage());

            return redirect()->route('admin.settings', ['tab' => 'notification'])
                ->with('error', 'Gagal mengirim email uji coba ke ' . $targetEmail . ': ' . $mailConfig->formatDiagnosticError($e));
        }
    }

    /**
     * Pencarian Global Live di Topbar Admin (Layanan, Surat, Masyarakat, Pengaduan, Berita)
     */
    public function globalSearch(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json([
                'letters' => [],
                'citizens' => [],
                'complaints' => [],
                'posts' => [],
            ]);
        }

        $slugSearch = str_replace(' ', '_', strtolower($q));

        $letters = LetterRequest::query()
            ->where(function ($query) use ($q, $slugSearch) {
                $query->where('tracking_code', 'like', "%{$q}%")
                    ->orWhere('applicant_name', 'like', "%{$q}%")
                    ->orWhere('nik', 'like', "%{$q}%")
                    ->orWhere('letter_number', 'like', "%{$q}%")
                    ->orWhere('service_type', 'like', "%{$slugSearch}%")
                    ->orWhere('purpose_description', 'like', "%{$q}%");
            })
            ->latest('created_at')
            ->take(5)
            ->get()
            ->map(fn ($item) => [
                'title' => $item->applicant_name,
                'subtitle' => $item->service_type_label . ' • ' . $item->tracking_code,
                'badge' => $item->status_badge['label'] ?? $item->status,
                'url' => route('admin.letters.show', $item->id),
            ]);

        $citizens = User::query()
            ->where('role', '!=', 'admin')
            ->where(function ($query) use ($q) {
                $query->where('nama', 'like', "%{$q}%")
                    ->orWhere('name', 'like', "%{$q}%")
                    ->orWhere('nik', 'like', "%{$q}%")
                    ->orWhere('no_wa', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            })
            ->latest('created_at')
            ->take(5)
            ->get()
            ->map(fn ($item) => [
                'title' => $item->nama ?: $item->name,
                'subtitle' => 'NIK: ' . ($item->nik ?: '-') . ' • ' . ($item->no_wa ?: ($item->email ?: '-')),
                'badge' => $item->is_verified ? 'Terverifikasi' : 'Perlu Validasi',
                'url' => route('admin.citizens', ['q' => $item->nik ?: ($item->nama ?: $item->name)]),
            ]);

        $complaints = Complaint::query()
            ->where(function ($query) use ($q) {
                $query->where('ticket_number', 'like', "%{$q}%")
                    ->orWhere('sender_name', 'like', "%{$q}%")
                    ->orWhere('category', 'like', "%{$q}%")
                    ->orWhere('review_content', 'like', "%{$q}%");
            })
            ->latest('created_at')
            ->take(4)
            ->get()
            ->map(fn ($item) => [
                'title' => $item->category ?: 'Pengaduan Masyarakat',
                'subtitle' => ($item->sender_name ?: 'Warga') . ' • ' . $item->ticket_number,
                'badge' => $item->status_badge['label'] ?? $item->status,
                'url' => route('admin.complaints.show', $item->id),
            ]);

        $posts = Post::query()
            ->where(function ($query) use ($q) {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('category', 'like', "%{$q}%");
            })
            ->latest('created_at')
            ->take(4)
            ->get()
            ->map(fn ($item) => [
                'title' => $item->title,
                'subtitle' => $item->category ?: 'Berita Kecamatan',
                'badge' => $item->is_published ? 'Terbit' : 'Draft',
                'url' => route('admin.news.edit', $item->id),
            ]);

        return response()->json([
            'letters' => $letters,
            'citizens' => $citizens,
            'complaints' => $complaints,
            'posts' => $posts,
        ]);
    }

    /**
     * Tandai satu notifikasi navigasi admin sebagai sudah dibaca.
     */
    public function markNotificationRead(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'key' => 'required|string|max:191',
        ]);

        $adminId = Auth::user()?->id_user ?? Auth::id() ?? 'admin';
        $cacheKey = 'admin_read_notifs_' . $adminId;

        $readKeys = \Illuminate\Support\Facades\Cache::get($cacheKey, []);
        if (! is_array($readKeys)) {
            $readKeys = [];
        }

        if (! in_array($validated['key'], $readKeys, true)) {
            $readKeys[] = $validated['key'];
            $readKeys = array_slice($readKeys, -500);
            \Illuminate\Support\Facades\Cache::put($cacheKey, $readKeys, now()->addDays(30));
        }

        return response()->json(['success' => true]);
    }

    /**
     * Tandai seluruh notifikasi navigasi admin saat ini sebagai sudah dibaca.
     */
    public function markAllNotificationsRead(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'keys' => 'required|array',
            'keys.*' => 'string|max:191',
        ]);

        $adminId = Auth::user()?->id_user ?? Auth::id() ?? 'admin';
        $cacheKey = 'admin_read_notifs_' . $adminId;

        $readKeys = \Illuminate\Support\Facades\Cache::get($cacheKey, []);
        if (! is_array($readKeys)) {
            $readKeys = [];
        }

        $merged = array_values(array_unique(array_merge($readKeys, $validated['keys'])));
        $merged = array_slice($merged, -500);
        \Illuminate\Support\Facades\Cache::put($cacheKey, $merged, now()->addDays(30));

        return response()->json(['success' => true]);
    }

    /**
     * Kumpulkan payload notifikasi navigasi admin (Surat Baru, Surat Diperbaiki, Pengaduan, Validasi Akun & Profil Diperbaiki).
     */
    public static function getAdminNotificationsPayload(string|int $adminId): array
    {
        $notifReadKeys = \Illuminate\Support\Facades\Cache::get('admin_read_notifs_' . $adminId, []);
        if (! is_array($notifReadKeys)) {
            $notifReadKeys = [];
        }

        $editedLetterFilter = function ($q) {
            $q->where(function ($sub) {
                $sub->whereNotNull('rejection_reason')->where('rejection_reason', '!=', '');
            })->orWhere(function ($sub) {
                $sub->whereNotNull('revision_notes')->where('revision_notes', '!=', '');
            })->orWhere(function ($sub) {
                $sub->whereNotNull('admin_notes')->where('admin_notes', '!=', '');
            });
        };

        $allEditedLetters = LetterRequest::whereIn('status', ['pending', 'submitted'])
            ->where($editedLetterFilter)
            ->latest('updated_at')
            ->get()
            ->map(function ($item) {
                $item->notif_key = 'letter:' . $item->id . ':' . ($item->updated_at?->timestamp ?? 0);
                return $item;
            })
            ->reject(fn ($item) => in_array($item->notif_key, $notifReadKeys, true))
            ->values();

        $allPendingLetters = LetterRequest::whereIn('status', ['pending', 'submitted'])
            ->where(function ($q) {
                $q->whereNull('rejection_reason')->orWhere('rejection_reason', '');
            })
            ->where(function ($q) {
                $q->whereNull('revision_notes')->orWhere('revision_notes', '');
            })
            ->where(function ($q) {
                $q->whereNull('admin_notes')->orWhere('admin_notes', '');
            })
            ->latest('created_at')
            ->get()
            ->map(function ($item) {
                $item->notif_key = 'letter:' . $item->id . ':' . ($item->updated_at?->timestamp ?? 0);
                return $item;
            })
            ->reject(fn ($item) => in_array($item->notif_key, $notifReadKeys, true))
            ->values();

        $allUnreadComplaints = Complaint::where('status', 'unread')
            ->latest('created_at')
            ->get()
            ->map(function ($item) {
                $item->notif_key = 'complaint:' . $item->id;
                return $item;
            })
            ->reject(fn ($item) => in_array($item->notif_key, $notifReadKeys, true))
            ->values();

        $allUnverifiedCitizens = User::with('masyarakat')
            ->where('role', '!=', 'admin')
            ->where(function ($q) {
                $q->whereDoesntHave('masyarakat')
                    ->orWhereHas('masyarakat', function ($sub) {
                        $sub->where('status_verifikasi', '!=', 'terverifikasi')
                            ->orWhereNull('status_verifikasi');
                    });
            })
            ->latest('updated_at')
            ->get()
            ->map(function ($item) {
                $status = $item->masyarakat?->status_verifikasi ?? 'perlu_validasi';
                $repairedAt = \Illuminate\Support\Facades\Cache::get('citizen_profile_repaired_' . $item->id_user);
                $isRepaired = ! empty($repairedAt) && $status === 'perlu_validasi';
                $citizenTs = max(
                    (int) ($item->masyarakat?->updated_at?->timestamp ?? 0),
                    (int) ($item->updated_at?->timestamp ?? 0),
                    (int) ($repairedAt ?? 0)
                );

                $item->status_raw = $status;
                $item->is_google = ! empty($item->google_id);
                $item->is_repaired = $isRepaired;
                $item->activity_ts = $citizenTs;
                $item->status_label = $isRepaired
                    ? 'Profil Diperbaiki Warga'
                    : ($status === 'perlu_perbaikan' ? 'Perlu Perbaikan' : 'Perlu Validasi');
                $item->notif_key = 'citizen:' . $item->id_user . ':' . $status . ':' . $citizenTs;
                return $item;
            })
            ->sortByDesc('activity_ts')
            ->reject(fn ($item) => in_array($item->notif_key, $notifReadKeys, true))
            ->values();

        $allUnreadNotifKeys = collect()
            ->merge($allPendingLetters->pluck('notif_key'))
            ->merge($allEditedLetters->pluck('notif_key'))
            ->merge($allUnreadComplaints->pluck('notif_key'))
            ->merge($allUnverifiedCitizens->pluck('notif_key'))
            ->values()
            ->all();

        $latestAlerts = [];
        foreach ($allPendingLetters->take(2) as $l) {
            $latestAlerts[] = [
                'key' => $l->notif_key,
                'title' => 'Pengajuan Surat Baru',
                'body' => ($l->applicant_name ?: 'Warga') . ' mengajukan ' . $l->service_type_label . ' (' . $l->tracking_code . ').',
                'url' => route('admin.letters.show', $l->id),
            ];
        }
        foreach ($allEditedLetters->take(2) as $e) {
            $latestAlerts[] = [
                'key' => $e->notif_key,
                'title' => 'Surat Diperbaiki Warga',
                'body' => ($e->applicant_name ?: 'Warga') . ' memperbaiki pengajuan ' . $e->service_type_label . ' (' . $e->tracking_code . ').',
                'url' => route('admin.letters.show', $e->id),
            ];
        }
        foreach ($allUnreadComplaints->take(2) as $c) {
            $latestAlerts[] = [
                'key' => $c->notif_key,
                'title' => 'Pengaduan Masyarakat Baru',
                'body' => ($c->sender_name ?: 'Warga') . ' mengirim pengaduan ' . ($c->category ?: 'Umum') . ' (' . $c->ticket_number . ').',
                'url' => route('admin.complaints.show', $c->id),
            ];
        }
        foreach ($allUnverifiedCitizens->take(2) as $u) {
            $name = $u->nama ?: $u->name ?: 'Warga';
            $latestAlerts[] = [
                'key' => $u->notif_key,
                'title' => $u->is_repaired ? 'Profil Warga Diperbaiki' : ($u->is_google ? 'Pendaftar Baru (Google)' : 'Pendaftar Akun Warga Baru'),
                'body' => $u->is_repaired
                    ? ($name . ' telah memperbaiki data profilnya dan siap divalidasi ulang.')
                    : ($name . ' mendaftar' . ($u->is_google ? ' via Google' : '') . ' dan menunggu validasi akun.'),
                'url' => route('admin.citizens', ['status' => $u->status_raw, 'search' => $name]),
            ];
        }

        return [
            'allPendingLetters' => $allPendingLetters,
            'notifPendingLetters' => $allPendingLetters->take(4),
            'notifPendingLettersCount' => $allPendingLetters->count(),
            'allEditedLetters' => $allEditedLetters,
            'notifEditedLetters' => $allEditedLetters->take(4),
            'notifEditedLettersCount' => $allEditedLetters->count(),
            'allUnreadComplaints' => $allUnreadComplaints,
            'notifUnreadComplaints' => $allUnreadComplaints->take(4),
            'notifUnreadComplaintsCount' => $allUnreadComplaints->count(),
            'allUnverifiedCitizens' => $allUnverifiedCitizens,
            'notifUnverifiedCitizens' => $allUnverifiedCitizens->take(4),
            'notifUnverifiedCitizensCount' => $allUnverifiedCitizens->count(),
            'allUnreadNotifKeys' => $allUnreadNotifKeys,
            'notifTotalCount' => count($allUnreadNotifKeys),
            'signature' => md5(implode('|', $allUnreadNotifKeys)),
            'latestAlerts' => $latestAlerts,
        ];
    }

    /**
     * Endpoint polling status notifikasi masuk untuk panel admin (Desktop & Mobile).
     */
    public function checkAdminNotifications(): JsonResponse
    {
        $adminId = Auth::user()?->id_user ?? Auth::id() ?? 'admin';
        $payload = self::getAdminNotificationsPayload($adminId);

        return response()->json([
            'total_count' => $payload['notifTotalCount'],
            'counts' => [
                'pending_letters' => $payload['notifPendingLettersCount'],
                'edited_letters' => $payload['notifEditedLettersCount'],
                'unread_complaints' => $payload['notifUnreadComplaintsCount'],
                'unverified_citizens' => $payload['notifUnverifiedCitizensCount'],
            ],
            'signature' => $payload['signature'],
            'alerts' => $payload['latestAlerts'],
        ]);
    }
}
