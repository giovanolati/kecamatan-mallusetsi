{{-- Per-Menu First-Time Welcome Tour (Publik & Admin) --}}
@php
    $tourRoute = request()->route()?->getName() ?: trim((string) request()->path(), '/');
    $isAdminArea = request()->is('admin') || request()->is('admin/*');

    // Petakan route ke kunci menu unik agar setiap menu hanya menampilkan tur 1 kali saat pertama kali dibuka
    $tourConfig = match (true) {
        // ================= WEBSITE PUBLIK =================
        $tourRoute === 'home' => [
            'key' => 'public_home',
            'area' => 'Website Publik',
            'menu' => 'Beranda',
            'steps' => [
                ['icon' => 'fa-house', 'title' => 'Selamat Datang di Beranda', 'desc' => 'Halaman utama Portal Resmi Kecamatan Mallusetasi menampilkan ringkasan informasi layanan, berita terbaru, prakiraan cuaca BMKG, dan jadwal pelayanan.'],
                ['icon' => 'fa-compass', 'title' => 'Navigasi & Pintasan Layanan', 'desc' => 'Gunakan menu di bagian atas untuk membuka Profil Kecamatan, Berita, Pariwisata, Pengajuan Surat Online, dan Pengaduan Masyarakat.'],
                ['icon' => 'fa-robot', 'title' => 'Asisten SiMallu & Notifikasi', 'desc' => 'Anda dapat bertanya seputar layanan kecamatan melalui ikon asisten di pojok kanan bawah kapan saja.'],
            ],
        ],
        $tourRoute === 'profile' => [
            'key' => 'public_profile',
            'area' => 'Website Publik',
            'menu' => 'Profil Kecamatan',
            'steps' => [
                ['icon' => 'fa-landmark', 'title' => 'Profil & Pemerintahan Kecamatan', 'desc' => 'Pelajari visi, misi, sejarah, serta struktur organisasi dan daftar pejabat Pemerintah Kecamatan Mallusetasi.'],
                ['icon' => 'fa-map-location-dot', 'title' => 'Peta Wilayah Administrasi', 'desc' => 'Gulir ke bagian Peta Wilayah untuk melihat informasi interaktif 3 Kelurahan dan 5 Desa se-Kecamatan Mallusetasi.'],
                ['icon' => 'fa-chart-pie', 'title' => 'Data Kependudukan Resmi', 'desc' => 'Tinjau statistik penduduk dan luas wilayah berdasarkan data resmi BPS Kabupaten Barru.'],
            ],
        ],
        str_starts_with($tourRoute, 'news.') => [
            'key' => 'public_news',
            'area' => 'Website Publik',
            'menu' => 'Berita & Pengumuman',
            'steps' => [
                ['icon' => 'fa-newspaper', 'title' => 'Kabar & Pengumuman Resmi', 'desc' => 'Temukan liputan kegiatan pemerintahan, agenda pembangunan, dan pengumuman resmi Kecamatan Mallusetasi.'],
                ['icon' => 'fa-magnifying-glass', 'title' => 'Pencarian & Filter Kategori', 'desc' => 'Gunakan kolom pencarian atau tombol kategori untuk menemukan berita tertentu dengan cepat.'],
            ],
        ],
        str_starts_with($tourRoute, 'tourism.') => [
            'key' => 'public_tourism',
            'area' => 'Website Publik',
            'menu' => 'Pariwisata',
            'steps' => [
                ['icon' => 'fa-umbrella-beach', 'title' => 'Destinasi Wisata Mallusetasi', 'desc' => 'Jelajahi wisata pantai, pulau, alam, dan budaya unggulan di Kecamatan Mallusetasi, Kabupaten Barru.'],
                ['icon' => 'fa-location-dot', 'title' => 'Detail Lokasi & Rute', 'desc' => 'Klik setiap destinasi untuk melihat deskripsi lengkap, jam operasional, fasilitas, serta lokasi peta.'],
            ],
        ],
        $tourRoute === 'services.track' => [
            'key' => 'public_services_track',
            'area' => 'Website Publik',
            'menu' => 'Lacak Status Surat',
            'steps' => [
                ['icon' => 'fa-magnifying-glass-location', 'title' => 'Pelacakan Progres Surat', 'desc' => 'Masukkan Kode Tracking (contoh: MLS-YYYYMMDD-XXXX) untuk memantau status verifikasi surat Anda secara real-time.'],
                ['icon' => 'fa-file-pdf', 'title' => 'Unduh PDF & Perbaikan Berkas', 'desc' => 'Jika surat disetujui TTE, Anda dapat mengunduh PDF resmi di sini. Jika ditolak, tersedia tombol perbaikan berkas.'],
            ],
        ],
        str_starts_with($tourRoute, 'services.') => [
            'key' => 'public_services',
            'area' => 'Website Publik',
            'menu' => 'Pelayanan Surat Mandiri',
            'steps' => [
                ['icon' => 'fa-file-signature', 'title' => 'Ajukan Surat Secara Online', 'desc' => 'Pilih jenis layanan surat (Rekomendasi Nikah atau Izin Penggunaan Fasilitas Umum) dan isi formulir sesuai data KTP Anda.'],
                ['icon' => 'fa-paperclip', 'title' => 'Ketentuan Lampiran & WhatsApp', 'desc' => 'Jika Anda mengubah Nama Lengkap atau Nomor WhatsApp dari profil, unggah berkas persyaratan menjadi wajib dan notifikasi otomatis dikirim ke nomor WhatsApp surat.'],
                ['icon' => 'fa-qrcode', 'title' => 'Kode Tracking & TTE Sah', 'desc' => 'Setelah dikirim, simpan Kode Tracking untuk melacak proses verifikasi hingga dokumen ber-TTE diterbitkan.'],
            ],
        ],
        str_starts_with($tourRoute, 'complaints.') => [
            'key' => 'public_complaints',
            'area' => 'Website Publik',
            'menu' => 'Pengaduan Masyarakat',
            'steps' => [
                ['icon' => 'fa-bullhorn', 'title' => 'Sampaikan Aspirasi & Keluhan', 'desc' => 'Laporkan kendala fasilitas umum, layanan publik, atau aspirasi warga langsung kepada Pemerintah Kecamatan Mallusetasi.'],
                ['icon' => 'fa-ticket', 'title' => 'Pantau dengan Nomor Tiket', 'desc' => 'Setelah mengirim laporan, Anda akan memperoleh Nomor Tiket untuk memantau respon dan tindak lanjut petugas.'],
            ],
        ],
        $tourRoute === 'kkn.undipa' => [
            'key' => 'public_kkn_undipa',
            'area' => 'Website Publik',
            'menu' => 'KKNT UNDIPA Makassar 2026',
            'steps' => [
                ['icon' => 'fa-users', 'title' => 'Profil Tim KKNT UNDIPA 2026', 'desc' => 'Halaman ini menampilkan bagan struktur organisasi tim serta galeri dokumentasi kegiatan Kuliah Kerja Nyata Tematik di Kecamatan Mallusetasi.'],
            ],
        ],

        // ================= PENGATURAN AKUN WARGA =================
        $tourRoute === 'account.profile' => [
            'key' => 'account_profile',
            'area' => 'Pengaturan Akun',
            'menu' => 'Profil Pribadi',
            'steps' => [
                ['icon' => 'fa-user-pen', 'title' => 'Kelola Data Kependudukan', 'desc' => 'Lengkapi Nama Lengkap, Username, Email, WhatsApp, NIK 16 digit, RT/RW, alamat, serta unggah foto profil dan foto KTP Anda.'],
                ['icon' => 'fa-lock', 'title' => 'Kunci Data Tervalidasi', 'desc' => 'Setelah akun divalidasi oleh admin, Nama Lengkap, Nomor WhatsApp, dan NIK akan dikunci demi keamanan data layanan.'],
            ],
        ],
        $tourRoute === 'account.password' => [
            'key' => 'account_password',
            'area' => 'Pengaturan Akun',
            'menu' => 'Ubah Kata Sandi',
            'steps' => [
                ['icon' => 'fa-key', 'title' => 'Ganti Kata Sandi dengan OTP', 'desc' => 'Masukkan kata sandi lama dan kata sandi baru, lalu klik Kirim Kode OTP.'],
                ['icon' => 'fa-shield-halved', 'title' => 'Verifikasi 6 Digit OTP', 'desc' => 'Masukkan kode OTP 6 digit yang dikirim ke Email dan WhatsApp terdaftar di profil untuk menyelesaikan penggantian sandi.'],
            ],
        ],
        $tourRoute === 'account.notifications' => [
            'key' => 'account_notifications',
            'area' => 'Pengaturan Akun',
            'menu' => 'Pengaturan Notifikasi',
            'steps' => [
                ['icon' => 'fa-bell', 'title' => 'Izin Notifikasi Per Perangkat', 'desc' => 'Aktifkan izin notifikasi browser secara terpisah untuk Desktop dan Mobile agar pembaruan status muncul langsung di perangkat Anda.'],
                ['icon' => 'fa-brands fa-whatsapp', 'title' => 'Notifikasi WhatsApp Independen', 'desc' => 'Kategori notifikasi WhatsApp berjalan terpisah dari izin notifikasi browser sehingga tetap terkirim sesuai pilihan Anda.'],
            ],
        ],
        $tourRoute === 'account.privacy' => [
            'key' => 'account_privacy',
            'area' => 'Pengaturan Akun',
            'menu' => 'Privasi & Keamanan',
            'steps' => [
                ['icon' => 'fa-shield-halved', 'title' => 'Autentikasi Dua Faktor (2FA)', 'desc' => 'Tingkatkan keamanan akun dengan memindai QR Code menggunakan Google Authenticator atau aplikasi TOTP lainnya.'],
            ],
        ],
        $tourRoute === 'account.activity' => [
            'key' => 'account_activity',
            'area' => 'Pengaturan Akun',
            'menu' => 'Riwayat Aktivitas',
            'steps' => [
                ['icon' => 'fa-clock-rotate-left', 'title' => 'Pantau Log Aktivitas Akun', 'desc' => 'Semua aktivitas login, pembaruan profil, pengaturan notifikasi, keamanan 2FA, surat, dan pengaduan tercatat di tabel ini secara real-time.'],
            ],
        ],
        $tourRoute === 'account.history' => [
            'key' => 'account_history',
            'area' => 'Pengaturan Akun',
            'menu' => 'Riwayat Permohonan & Aduan',
            'steps' => [
                ['icon' => 'fa-folder-open', 'title' => 'Daftar Berkas & Pengaduan Anda', 'desc' => 'Gunakan pencarian cepat dan filter kategori/status untuk melihat seluruh riwayat pengajuan surat dan laporan pengaduan Anda.'],
            ],
        ],

        // ================= PANEL ADMIN =================
        $tourRoute === 'admin.dashboard' => [
            'key' => 'admin_dashboard',
            'area' => 'Panel Admin',
            'menu' => 'Dashboard Utama',
            'steps' => [
                ['icon' => 'fa-gauge-high', 'title' => 'Ringkasan Operasional Kecamatan', 'desc' => 'Pantau statistik permohonan surat masuk, pengaduan masyarakat, pendaftaran warga menunggu validasi, serta grafik layanan secara real-time.'],
                ['icon' => 'fa-bell', 'title' => 'Notifikasi Panel Admin', 'desc' => 'Gunakan ikon lonceng di bilah atas untuk melihat notifikasi surat baru, surat diperbaiki, pengaduan, dan warga baru.'],
            ],
        ],
        str_starts_with($tourRoute, 'admin.letters') => [
            'key' => 'admin_letters',
            'area' => 'Panel Admin',
            'menu' => 'Manajemen Permohonan Surat',
            'steps' => [
                ['icon' => 'fa-envelope-open-text', 'title' => 'Verifikasi & Proses Surat', 'desc' => 'Tinjau detail permohonan warga, periksa lampiran berkas, ubah status proses, atau terbitkan pengesahan TTE Camat.'],
                ['icon' => 'fa-filter', 'title' => 'Pencarian & Filter Cepat', 'desc' => 'Filter permohonan berdasarkan status atau cari langsung berdasarkan nama pemohon, NIK, dan kode tracking.'],
            ],
        ],
        str_starts_with($tourRoute, 'admin.complaints') => [
            'key' => 'admin_complaints',
            'area' => 'Panel Admin',
            'menu' => 'Manajemen Pengaduan',
            'steps' => [
                ['icon' => 'fa-comments', 'title' => 'Tindak Lanjut Pengaduan Warga', 'desc' => 'Baca laporan pengaduan masyarakat, periksa foto bukti, dan kirim tanggapan atau pembaruan status ke pelapor via sistem & WhatsApp.'],
            ],
        ],
        str_starts_with($tourRoute, 'admin.citizens') || str_starts_with($tourRoute, 'admin.verification') => [
            'key' => 'admin_citizens',
            'area' => 'Panel Admin',
            'menu' => 'Data & Validasi Masyarakat',
            'steps' => [
                ['icon' => 'fa-users-gear', 'title' => 'Direktori & Validasi Akun Warga', 'desc' => 'Periksa kelengkapan data kependudukan dan foto KTP pendaftar, lalu lakukan validasi akun atau berikan catatan perbaikan.'],
            ],
        ],
        str_starts_with($tourRoute, 'admin.tte') => [
            'key' => 'admin_tte',
            'area' => 'Panel Admin',
            'menu' => 'Tanda Tangan Elektronik (TTE)',
            'steps' => [
                ['icon' => 'fa-signature', 'title' => 'Manajemen & Penerbitan TTE', 'desc' => 'Kelola dokumen bertanda tangan elektronik resmi, terbitkan QR Code verifikasi, serta pantau riwayat pengesahan TTE.'],
            ],
        ],
        str_starts_with($tourRoute, 'admin.news') => [
            'key' => 'admin_news',
            'area' => 'Panel Admin',
            'menu' => 'Berita & Pengumuman',
            'steps' => [
                ['icon' => 'fa-newspaper', 'title' => 'Publikasi Berita Kecamatan', 'desc' => 'Tambah, sunting, dan kelola berita maupun pengumuman resmi yang tampil di halaman publik website.'],
            ],
        ],
        str_starts_with($tourRoute, 'admin.tourism') => [
            'key' => 'admin_tourism',
            'area' => 'Panel Admin',
            'menu' => 'Pariwisata Daerah',
            'steps' => [
                ['icon' => 'fa-map-location-dot', 'title' => 'Kelola Objek Wisata Unggulan', 'desc' => 'Perbarui informasi destinasi wisata Kecamatan Mallusetasi beserta galeri foto, fasilitas, dan titik lokasi.'],
            ],
        ],
        str_starts_with($tourRoute, 'admin.hero') || str_starts_with($tourRoute, 'admin.gallery') => [
            'key' => 'admin_media',
            'area' => 'Panel Admin',
            'menu' => 'Media, Hero & Galeri',
            'steps' => [
                ['icon' => 'fa-images', 'title' => 'Pengaturan Tampilan Visual', 'desc' => 'Atur gambar slide hero halaman beranda maupun koleksi galeri foto dokumentasi Kecamatan Mallusetasi.'],
            ],
        ],
        str_starts_with($tourRoute, 'admin.officers') || str_starts_with($tourRoute, 'admin.profile') => [
            'key' => 'admin_profile',
            'area' => 'Panel Admin',
            'menu' => 'Profil Kecamatan & Pejabat',
            'steps' => [
                ['icon' => 'fa-building-columns', 'title' => 'Kelola Informasi Kecamatan', 'desc' => 'Perbarui profil instansi, struktur organisasi, daftar pejabat struktural, serta informasi kontak kantor kecamatan.'],
            ],
        ],
        str_starts_with($tourRoute, 'admin.faq') || str_starts_with($tourRoute, 'admin.requirements') => [
            'key' => 'admin_faq',
            'area' => 'Panel Admin',
            'menu' => 'FAQ & Persyaratan Layanan',
            'steps' => [
                ['icon' => 'fa-circle-question', 'title' => 'Kelola Informasi & Panduan Layanan', 'desc' => 'Susun daftar pertanyaan umum (FAQ) dan persyaratan dokumen layanan surat agar mudah dipahami masyarakat.'],
            ],
        ],
        str_starts_with($tourRoute, 'admin.schedule') => [
            'key' => 'admin_schedule',
            'area' => 'Panel Admin',
            'menu' => 'Jadwal Pelayanan',
            'steps' => [
                ['icon' => 'fa-calendar-days', 'title' => 'Atur Jam Operasional Layanan', 'desc' => 'Tentukan hari kerja, jam buka/tutup pelayanan kantor kecamatan, dan status operasional yang tampil di beranda.'],
            ],
        ],
        str_starts_with($tourRoute, 'admin.reports') || str_starts_with($tourRoute, 'admin.logs') || str_starts_with($tourRoute, 'admin.activity') => [
            'key' => 'admin_reports_logs',
            'area' => 'Panel Admin',
            'menu' => 'Laporan & Log Audit',
            'steps' => [
                ['icon' => 'fa-chart-line', 'title' => 'Pantau Kinerja & Catatan Audit', 'desc' => 'Tinjau rekapitulasi laporan pelayanan atau telusuri catatan audit trail aktivitas pengguna dan admin secara langsung.'],
            ],
        ],
        str_starts_with($tourRoute, 'admin.settings') || str_starts_with($tourRoute, 'admin.roles') || str_starts_with($tourRoute, 'admin.account') => [
            'key' => 'admin_settings',
            'area' => 'Panel Admin',
            'menu' => 'Pengaturan & Hak Akses',
            'steps' => [
                ['icon' => 'fa-sliders', 'title' => 'Konfigurasi Sistem & Akun Admin', 'desc' => 'Kelola konfigurasi sistem, integrasi layanan, hak akses peran admin, atau perbarui profil akun administrator Anda.'],
            ],
        ],
        default => [
            'key' => ($isAdminArea ? 'admin_' : 'public_') . preg_replace('/[^a-zA-Z0-9_]/', '_', $tourRoute ?: 'page'),
            'area' => $isAdminArea ? 'Panel Admin' : 'Website Publik',
            'menu' => trim((string) View::yieldContent('title', 'Halaman Portal')),
            'steps' => [
                ['icon' => 'fa-circle-info', 'title' => 'Selamat Datang di Halaman Ini', 'desc' => 'Anda baru pertama kali membuka halaman ini. Jelajahi fitur dan informasi yang tersedia sesuai kebutuhan layanan Anda.'],
            ],
        ],
    };
@endphp

<div
    id="menuWelcomeTourModal"
    style="min-height: 100lvh;"
    class="hidden fixed inset-0 w-full h-[100dvh] z-[997] bg-[#030D1B]/75 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6 overscroll-contain"
    role="dialog"
    aria-modal="true"
    aria-labelledby="welcomeTourTitle"
>
    <div class="relative w-full max-w-lg rounded-3xl bg-white border border-slate-200/90 shadow-2xl overflow-hidden flex flex-col">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-[#030D1B] via-[#0B2247] to-[#071D3E] px-5 py-4 sm:px-6 sm:py-5 text-white">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-2xl bg-sky-500/20 border border-sky-400/30 text-sky-300 flex items-center justify-center shrink-0">
                        <i id="welcomeTourIcon" class="fa-solid fa-compass text-base"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="text-[10px] font-extrabold text-sky-300 uppercase tracking-widest truncate">
                            WELCOME TOUR &bull; {{ $tourConfig['area'] }}
                        </div>
                        <div class="text-xs sm:text-sm font-bold text-white/90 truncate">
                            {{ $tourConfig['menu'] }}
                        </div>
                    </div>
                </div>
                <span id="welcomeTourCounter" class="px-2.5 py-1 rounded-full bg-white/10 border border-white/15 text-[10px] font-mono font-bold text-sky-200 shrink-0">
                    1 / 1
                </span>
            </div>

            {{-- Progress Bar --}}
            <div class="mt-3.5 h-1.5 w-full rounded-full bg-white/15 overflow-hidden">
                <div id="welcomeTourProgress" class="h-full bg-sky-400 rounded-full transition-all duration-300" style="width: 100%;"></div>
            </div>
        </div>

        {{-- Body --}}
        <div class="p-5 sm:p-6 space-y-3 bg-white">
            <h3 id="welcomeTourTitle" class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight leading-snug"></h3>
            <p id="welcomeTourDesc" class="text-xs sm:text-sm text-slate-600 leading-relaxed"></p>
        </div>

        {{-- Footer Controls --}}
        <div class="px-5 py-4 sm:px-6 bg-slate-50 border-t border-slate-200/80 flex items-center justify-between gap-3">
            <button
                type="button"
                id="welcomeTourSkipBtn"
                class="text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors cursor-pointer px-2 py-1.5"
            >
                Lewati Tur
            </button>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    id="welcomeTourPrevBtn"
                    class="hidden px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold transition-colors cursor-pointer"
                >
                    Sebelumnya
                </button>
                <button
                    type="button"
                    id="welcomeTourNextBtn"
                    class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-md shadow-blue-600/20 transition-all cursor-pointer inline-flex items-center gap-1.5"
                >
                    <span id="welcomeTourNextLabel">Lanjut</span>
                    <i id="welcomeTourNextIcon" class="fa-solid fa-arrow-right text-[10px]"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const TOUR_STORAGE_KEY = 'mallusetasi_tour_seen_' + @json($tourConfig['key']);
    const ONBOARDING_KEY = 'mallusetasi_onboarding_done_v1';
    const isAdminArea = @json($isAdminArea);
    const steps = @json($tourConfig['steps']);

    const modal = document.getElementById('menuWelcomeTourModal');
    const iconEl = document.getElementById('welcomeTourIcon');
    const counterEl = document.getElementById('welcomeTourCounter');
    const progressEl = document.getElementById('welcomeTourProgress');
    const titleEl = document.getElementById('welcomeTourTitle');
    const descEl = document.getElementById('welcomeTourDesc');
    const skipBtn = document.getElementById('welcomeTourSkipBtn');
    const prevBtn = document.getElementById('welcomeTourPrevBtn');
    const nextBtn = document.getElementById('welcomeTourNextBtn');
    const nextLabel = document.getElementById('welcomeTourNextLabel');
    const nextIcon = document.getElementById('welcomeTourNextIcon');

    if (!modal || !Array.isArray(steps) || steps.length === 0) return;

    const isSeen = () => {
        try {
            if (localStorage.getItem(TOUR_STORAGE_KEY) === '1') return true;
        } catch (e) {}
        return document.cookie.includes(TOUR_STORAGE_KEY + '=1');
    };

    if (isSeen()) return;

    let currentStep = 0;

    const markSeenAndClose = () => {
        try {
            localStorage.setItem(TOUR_STORAGE_KEY, '1');
        } catch (e) {}
        document.cookie = TOUR_STORAGE_KEY + '=1; max-age=31536000; path=/; SameSite=Lax';
        modal.classList.add('hidden');
        document.documentElement.style.overflow = '';
        document.body.style.overflow = '';
    };

    const renderStep = () => {
        const step = steps[currentStep];
        if (!step) return;

        const total = steps.length;
        const pct = Math.round(((currentStep + 1) / total) * 100);

        const rawIcon = step.icon || 'fa-compass';
        const iconClasses = /^(fa-solid|fa-regular|fa-brands)\b/.test(rawIcon) ? rawIcon : ('fa-solid ' + rawIcon);
        if (iconEl) iconEl.className = iconClasses + ' text-base';
        if (counterEl) counterEl.textContent = (currentStep + 1) + ' / ' + total;
        if (progressEl) progressEl.style.width = pct + '%';
        if (titleEl) titleEl.textContent = step.title || '';
        if (descEl) descEl.textContent = step.desc || '';

        if (prevBtn) {
            prevBtn.classList.toggle('hidden', currentStep === 0);
        }

        const isLast = currentStep === total - 1;
        if (nextLabel) nextLabel.textContent = isLast ? 'Selesai' : 'Lanjut';
        if (nextIcon) nextIcon.className = isLast ? 'fa-solid fa-check text-[10px]' : 'fa-solid fa-arrow-right text-[10px]';
    };

    const startTour = () => {
        if (isSeen()) return;
        currentStep = 0;
        renderStep();
        modal.classList.remove('hidden');
        document.documentElement.style.overflow = 'hidden';
        document.body.style.overflow = 'hidden';
    };

    skipBtn?.addEventListener('click', markSeenAndClose);

    prevBtn?.addEventListener('click', function () {
        if (currentStep > 0) {
            currentStep--;
            renderStep();
        }
    });

    nextBtn?.addEventListener('click', function () {
        if (currentStep < steps.length - 1) {
            currentStep++;
            renderStep();
        } else {
            markSeenAndClose();
        }
    });

    // Di area publik, tunggu modal panduan awal (reading checklist) selesai jika baru pertama kali buka website
    if (!isAdminArea) {
        const onboardingEl = document.getElementById('firstTimeOnboardingModal');
        let onboardingDone = false;
        try {
            onboardingDone = localStorage.getItem(ONBOARDING_KEY) === '1';
        } catch (e) {}
        if (!onboardingDone && document.cookie.includes(ONBOARDING_KEY + '=1')) {
            onboardingDone = true;
        }

        if (onboardingEl && !onboardingDone) {
            window.addEventListener('mallusetasi:onboarding-completed', startTour, { once: true });
            return;
        }
    }

    startTour();
});
</script>
