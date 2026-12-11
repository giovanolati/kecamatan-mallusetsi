{{-- Interactive Spotlight Guided Tour (Website Publik & Panel Admin) --}}
@php
    $tourRoute = request()->route()?->getName() ?: trim((string) request()->path(), '/');
    $isAdminArea = request()->is('admin') || request()->is('admin/*');
    $isCreateOrEditRoute = str_ends_with($tourRoute, '.create') || str_ends_with($tourRoute, '.edit');
    $decodedPageTitle = html_entity_decode(
        trim((string) View::yieldContent('page_title', View::yieldContent('title', 'Halaman Portal'))),
        ENT_QUOTES,
        'UTF-8'
    );

    // Halaman yang tidak menampilkan tutorial interaktif:
    // - Halaman KKN UNDIPA 2026
    // - Halaman detail berita & detail pariwisata
    // - Halaman verifikasi QR TTE
    // - Halaman TTE Admin saat masih terkunci oleh layar PIN
    $isTourExcluded = in_array($tourRoute, [
        'kkn.undipa',
        'news.show',
        'tourism.show',
        'verify-tte',
        'verifikasi-tte',
    ], true)
        || request()->is('kkn-undipa-2026')
        || (request()->is('berita/*') && $tourRoute !== 'news.index')
        || (request()->is('pariwisata/*') && $tourRoute !== 'tourism.index')
        || request()->is('verify-tte/*')
        || request()->is('verifikasi-tte/*')
        || request()->is('layanan/verifikasi-tte/*')
        || ($tourRoute === 'admin.tte.index' && !($isTteUnlocked ?? true));
@endphp

@unless($isTourExcluded)
@php
    // Konfigurasi langkah tutorial penting & detail sesuai kategori halaman.
    // Token resolver khusus:
    // @nav      : navigasi utama (publik: hanya di Beranda; admin: hanya di Dashboard)
    // @search   : kolom pencarian utama di dalam <main> (di admin: pencarian hanya ditampilkan di Dashboard!)
    // @add      : tombol tambah / buat data baru
    // @btn:Teks : tombol/tautan di dalam <main> yang memuat teks tertentu
    // @formcard : SATU card utuh formulir pengisian & simpan
    // @getcard  : SATU card pencarian / pelacakan tiket / kode tracking
    // @cardof:X : card pembungkus elemen selector X
    // @table    : tabel / daftar data utama
    // @notif    : lonceng notifikasi admin
    // @chatbot  : asisten SiMallu Bot
    $tourConfig = match (true) {
        // ================= WEBSITE PUBLIK =================
        $tourRoute === 'home' => [
            'key' => 'public_home',
            'area' => 'Website Publik',
            'menu' => 'Beranda',
            'steps' => [
                ['target' => '@nav', 'icon' => 'fa-compass', 'title' => 'Menu Navigasi Portal', 'desc' => 'Gunakan menu navigasi utama ini untuk membuka Profil Kecamatan, Berita, Pariwisata, Pengajuan Surat Online, Pengaduan, dan akun warga Anda.'],
                ['target' => '#jadwal', 'icon' => 'fa-calendar-days', 'title' => 'Jadwal Pelayanan & Cuaca', 'desc' => 'Pantau jam operasional resmi loket Kantor Kecamatan Mallusetasi beserta informasi prakiraan cuaca terkini.'],
                ['target' => '@cardof:#kontak form', 'icon' => 'fa-pen-to-square', 'title' => 'Formulir Kirim Pesan', 'desc' => 'Isi nama, email, topik, dan pesan pada kartu formulir ini lalu kirim untuk menghubungi petugas Kecamatan Mallusetasi secara langsung.'],
                ['target' => '@chatbot', 'icon' => 'fa-headset', 'title' => 'Asisten Virtual SiMallu Bot', 'desc' => 'Klik ikon asisten di pojok kanan bawah kapan saja untuk bertanya mengenai syarat surat, jadwal pelayanan, atau informasi kecamatan.'],
            ],
        ],
        $tourRoute === 'profile' => [
            'key' => 'public_profile',
            'area' => 'Website Publik',
            'menu' => 'Profil Kecamatan',
            'steps' => [
                ['target' => '#struktur-organisasi', 'icon' => 'fa-landmark', 'title' => 'Struktur Organisasi & Pejabat', 'desc' => 'Lihat bagan susunan organisasi serta daftar pejabat struktural Pemerintah Kecamatan Mallusetasi.'],
                ['target' => '#peta-wilayah', 'icon' => 'fa-map-location-dot', 'title' => 'Peta Wilayah Administrasi', 'desc' => 'Jelajahi peta interaktif yang memuat informasi 3 Kelurahan dan 5 Desa se-Kecamatan Mallusetasi.'],
                ['target' => '#faq', 'icon' => 'fa-circle-question', 'title' => 'Pertanyaan Umum (FAQ)', 'desc' => 'Temukan jawaban cepat atas pertanyaan yang paling sering diajukan masyarakat seputar layanan kecamatan.'],
            ],
        ],
        $tourRoute === 'news.index' => [
            'key' => 'public_news_index',
            'area' => 'Website Publik',
            'menu' => 'Berita & Pengumuman',
            'steps' => [
                ['target' => '@search', 'icon' => 'fa-magnifying-glass', 'title' => 'Pencarian Berita & Pengumuman', 'desc' => 'Masukkan kata kunci judul atau topik berita di kolom ini untuk menemukan informasi resmi secara cepat.'],
                ['target' => 'main article, main a[href*="/berita/"]', 'icon' => 'fa-newspaper', 'title' => 'Daftar Artikel Berita', 'desc' => 'Klik kartu berita untuk membaca isi lengkap dan melihat galeri dokumentasi kegiatan kecamatan.'],
            ],
        ],
        $tourRoute === 'tourism.index' => [
            'key' => 'public_tourism_index',
            'area' => 'Website Publik',
            'menu' => 'Pariwisata Mallusetasi',
            'steps' => [
                ['target' => '@search', 'icon' => 'fa-magnifying-glass', 'title' => 'Pencarian Destinasi Wisata', 'desc' => 'Cari nama pantai, pulau, atau objek wisata unggulan Kecamatan Mallusetasi menggunakan kolom pencarian dan filter.'],
                ['target' => 'main a[href*="/pariwisata/"]', 'icon' => 'fa-umbrella-beach', 'title' => 'Katalog Destinasi Wisata', 'desc' => 'Klik salah satu kartu destinasi untuk melihat deskripsi, fasilitas, jam buka, serta peta lokasi wisata.'],
            ],
        ],
        $tourRoute === 'services.track' => [
            'key' => 'public_services_track',
            'area' => 'Website Publik',
            'menu' => 'Lacak Status Surat',
            'steps' => [
                ['target' => '@getcard, @search', 'icon' => 'fa-magnifying-glass', 'title' => 'Pelacakan Kode Tracking Surat', 'desc' => 'Masukkan Kode Tracking surat Anda (contoh: MLS-YYYYMMDD-XXXX) pada kartu ini lalu klik Lacak untuk memantau progres verifikasi atau mengunduh PDF TTE.'],
            ],
        ],
        str_starts_with($tourRoute, 'services.') => [
            'key' => 'public_services',
            'area' => 'Website Publik',
            'menu' => 'Pelayanan Surat Mandiri',
            'steps' => [
                ['target' => '@formcard', 'icon' => 'fa-file-signature', 'title' => 'Kartu Formulir Pengajuan Surat', 'desc' => 'Pilih jenis layanan surat, lengkapi data pemohon & nomor WhatsApp aktif, unggah berkas persyaratan (otomatis wajib jika nama/WA berbeda dari profil), lalu kirim permohonan pada satu kartu formulir ini.'],
                ['target' => '@cardof:main a[href*="/lacak"]', 'icon' => 'fa-magnifying-glass', 'title' => 'Lacak Status & Unduh Surat TTE', 'desc' => 'Sudah mengajukan surat? Buka halaman Lacak Surat dari kartu ini untuk memantau progres verifikasi dan mengunduh dokumen ber-TTE yang telah disetujui.'],
            ],
        ],
        str_starts_with($tourRoute, 'complaints.') => [
            'key' => 'public_complaints',
            'area' => 'Website Publik',
            'menu' => 'Pengaduan Masyarakat',
            'steps' => [
                ['target' => '@getcard', 'icon' => 'fa-magnifying-glass', 'title' => 'Cek Tanggapan Nomor Tiket', 'desc' => 'Masukkan Nomor Tiket pengaduan yang Anda terima pada kartu ini untuk memantau status dan jawaban resmi petugas kecamatan.'],
                ['target' => '@formcard', 'icon' => 'fa-bullhorn', 'title' => 'Kartu Formulir Pengaduan Warga', 'desc' => 'Lengkapi identitas pelapor, pilih kategori aduan, tuliskan uraian laporan, unggah foto bukti lapangan, lalu kirim pengaduan Anda pada kartu formulir ini.'],
            ],
        ],

        // ================= PENGATURAN AKUN WARGA =================
        $tourRoute === 'account.profile' => [
            'key' => 'account_profile',
            'area' => 'Pengaturan Akun',
            'menu' => 'Profil Pribadi',
            'steps' => [
                ['target' => '@formcard', 'icon' => 'fa-user-pen', 'title' => 'Kartu Formulir Profil Pribadi', 'desc' => 'Lengkapi foto profil, identitas kependudukan (NIK, nama, domisili, WhatsApp), unggah foto KTP, lalu simpan perubahan pada kartu formulir ini. Data utama otomatis dikunci setelah akun divalidasi admin.'],
            ],
        ],
        $tourRoute === 'account.password' => [
            'key' => 'account_password',
            'area' => 'Pengaturan Akun',
            'menu' => 'Ubah Kata Sandi',
            'steps' => [
                ['target' => '@formcard', 'icon' => 'fa-key', 'title' => 'Kartu Formulir Ubah Kata Sandi', 'desc' => 'Masukkan kata sandi lama dan sandi baru, lalu verifikasi menggunakan kode OTP 6 digit yang dikirim ke Email dan WhatsApp terdaftar pada kartu formulir ini.'],
            ],
        ],
        $tourRoute === 'account.notifications' => [
            'key' => 'account_notifications',
            'area' => 'Pengaturan Akun',
            'menu' => 'Pengaturan Notifikasi',
            'steps' => [
                ['target' => '@formcard', 'icon' => 'fa-bell', 'title' => 'Kartu Pengaturan Notifikasi', 'desc' => 'Aktifkan notifikasi perangkat (Desktop/Mobile) dan atur kategori pemberitahuan surat, pengaduan, serta WhatsApp lalu simpan pengaturan Anda di sini.'],
            ],
        ],
        $tourRoute === 'account.privacy' => [
            'key' => 'account_privacy',
            'area' => 'Pengaturan Akun',
            'menu' => 'Privasi & Keamanan',
            'steps' => [
                ['target' => '@formcard', 'icon' => 'fa-shield-halved', 'title' => 'Kartu Privasi & Keamanan 2FA', 'desc' => 'Kelola data pribadi akun Anda serta aktifkan Autentikasi Dua Faktor (2FA) menggunakan aplikasi Authenticator untuk keamanan login tambahan.'],
            ],
        ],
        $tourRoute === 'account.activity' => [
            'key' => 'account_activity',
            'area' => 'Pengaturan Akun',
            'menu' => 'Riwayat Aktivitas',
            'steps' => [
                ['target' => '@search', 'icon' => 'fa-magnifying-glass', 'title' => 'Pencarian & Filter Aktivitas', 'desc' => 'Cari log aktivitas berdasarkan kata kunci atau saring berdasarkan kategori aktivitas akun Anda.'],
                ['target' => '#activity-table-container, @table', 'icon' => 'fa-clock-rotate-left', 'title' => 'Tabel Riwayat Aktivitas', 'desc' => 'Seluruh riwayat login, pembaruan profil, keamanan 2FA, surat, dan pengaduan ditampilkan rapi dalam tabel ini.'],
            ],
        ],
        $tourRoute === 'account.history' => [
            'key' => 'account_history',
            'area' => 'Pengaturan Akun',
            'menu' => 'Riwayat Permohonan & Aduan',
            'steps' => [
                ['target' => '@search', 'icon' => 'fa-magnifying-glass', 'title' => 'Pencarian & Filter Berkas', 'desc' => 'Cari nama surat, Kode Tracking, atau Nomor Tiket aduan serta saring berdasarkan kategori dan status.'],
                ['target' => '#history-results-container, @table', 'icon' => 'fa-folder-open', 'title' => 'Daftar Riwayat Layanan Anda', 'desc' => 'Pantau status terbaru, tanggapan petugas, dan unduh PDF surat ber-TTE yang telah diterbitkan dari daftar ini.'],
            ],
        ],

        // ================= PANEL ADMIN (PENCARIAN HANYA DI DASHBOARD) =================
        $tourRoute === 'admin.dashboard' => [
            'key' => 'admin_dashboard',
            'area' => 'Panel Admin',
            'menu' => 'Dashboard Utama',
            'steps' => [
                ['target' => '@nav', 'icon' => 'fa-bars', 'title' => 'Menu Navigasi Panel Admin', 'desc' => 'Gunakan sidebar ini untuk berpindah cepat ke modul Pengajuan Surat, TTE, Pengaduan, Data Masyarakat, Konten Website, Laporan, hingga Pengaturan Sistem.'],
                ['target' => 'header input[placeholder*="Cari" i], header input[type="text"]', 'icon' => 'fa-magnifying-glass', 'title' => 'Pencarian Global Admin', 'desc' => 'Ketik nama pemohon, kode surat, nomor tiket aduan, nama warga, berita, atau nama menu untuk langsung menemukan data di seluruh panel admin.'],
                ['target' => '@notif', 'icon' => 'fa-bell', 'title' => 'Pusat Notifikasi Real-Time', 'desc' => 'Ikon lonceng ini menampilkan pemberitahuan langsung setiap ada surat masuk baru, perbaikan berkas, pengaduan warga, maupun akun baru yang perlu validasi.'],
                ['target' => 'main button[title*="Ekspor"], main a[title*="Buka Daftar Surat"]', 'icon' => 'fa-cloud-arrow-up', 'title' => 'Pintasan Antrean & Ekspor', 'desc' => 'Buka langsung antrean surat/pengaduan hari ini atau ekspor rekapitulasi data warga dari tombol aksi cepat di area header dashboard.'],
                ['target' => 'main .grid.lg\\:grid-cols-4, main .grid.sm\\:grid-cols-2, main .grid', 'icon' => 'fa-chart-line', 'title' => 'Kartu Metrik & Grafik Operasional', 'desc' => 'Pantau jumlah permohonan surat, pengaduan masyarakat, warga terverifikasi, serta grafik kinerja pelayanan Kecamatan Mallusetasi secara real-time.'],
            ],
        ],
        $tourRoute === 'admin.letters.index' => [
            'key' => 'admin_letters_index',
            'area' => 'Panel Admin',
            'menu' => 'Pengajuan Surat',
            'steps' => [
                ['target' => '@add', 'icon' => 'fa-plus', 'title' => 'Daftarkan Surat di Loket', 'desc' => 'Gunakan tombol ini untuk melayani dan mendaftarkan permohonan surat secara langsung bagi warga yang datang ke loket kantor kecamatan.'],
                ['target' => '@btn:Ekspor', 'icon' => 'fa-cloud-arrow-up', 'title' => 'Ekspor Rekap Permohonan', 'desc' => 'Unduh laporan data permohonan surat dalam format berkas untuk kebutuhan arsip dan pelaporan administrasi kecamatan.'],
                ['target' => 'main .grid.lg\\:grid-cols-4, main .grid.sm\\:grid-cols-2', 'icon' => 'fa-layer-group', 'title' => 'Ringkasan Status Antrean Surat', 'desc' => 'Klik masing-masing kartu status (Menunggu Verifikasi, Dalam Proses, Surat Diterbitkan) untuk langsung memfilter daftar antrean sesuai prioritas kerja.'],
                ['target' => '#letters-table-container, @table', 'icon' => 'fa-envelope-open-text', 'title' => 'Tabel Daftar Permohonan Surat', 'desc' => 'Buka detail setiap baris permohonan untuk memeriksa lampiran berkas, menyunting data, menolak dengan catatan, atau menerbitkan dokumen ber-TTE Camat.'],
            ],
        ],
        $tourRoute === 'admin.letters.show' => [
            'key' => 'admin_letters_show',
            'area' => 'Panel Admin',
            'menu' => 'Verifikasi & Penerbitan Surat Resmi',
            'steps' => [
                ['target' => 'main a[href*="/edit"]', 'icon' => 'fa-pen-to-square', 'title' => 'Edit Data Permohonan Surat', 'desc' => 'Apabila ditemukan kesalahan ketik nama, alamat, atau detail surat sebelum diterbitkan, klik tombol ini untuk memperbaiki data pemohon terlebih dahulu.'],
                ['target' => 'main .lg\\:col-span-7', 'icon' => 'fa-id-card', 'title' => 'Data Identitas & Lampiran Berkas', 'desc' => 'Periksa kecocokan identitas pemohon (Nama, NIK, domisili, detail acara/nikah) serta tinjau berkas persyaratan yang diunggah warga pada kartu ini.'],
                ['target' => '@cardof:main a[href*="/pdf"]', 'icon' => 'fa-file-pdf', 'title' => 'Unduh Dokumen PDF Resmi TTE', 'desc' => 'Surat ini sudah memiliki Tanda Tangan Elektronik (TTE) sah Camat. Klik tombol Unduh PDF Resmi pada kartu ini kapan saja untuk mencetak atau mengarsipkan surat.'],
                ['target' => '@cardof:#letterActionForm', 'icon' => 'fa-signature', 'title' => 'Panel Penerbitan Surat & TTE Camat', 'desc' => 'Atur nomor surat resmi, perbarui status proses/penolakan beserta catatan, atau klik Terbitkan TTE (dengan PIN otorisasi Camat) untuk menghasilkan PDF resmi ber-QR Code dan mengirim notifikasi ke WhatsApp pemohon.'],
            ],
        ],
        str_starts_with($tourRoute, 'admin.letters.') && $isCreateOrEditRoute => [
            'key' => 'admin_letters_form',
            'area' => 'Panel Admin',
            'menu' => 'Formulir Surat Loket',
            'steps' => [
                ['target' => '@formcard', 'icon' => 'fa-file-signature', 'title' => 'Kartu Formulir Pendaftaran Surat', 'desc' => 'Pilih jenis surat (Rekomendasi Nikah / Izin Fasilitas Umum), isi data pemohon sesuai KTP, unggah berkas persyaratan, lalu simpan permohonan ke antrean sistem.'],
            ],
        ],
        $tourRoute === 'admin.tte.index' => [
            'key' => 'admin_tte_index',
            'area' => 'Panel Admin',
            'menu' => 'Tanda Tangan Elektronik (TTE)',
            'steps' => [
                ['target' => 'main .grid.lg\\:grid-cols-4, main .grid.sm\\:grid-cols-2', 'icon' => 'fa-shield-halved', 'title' => 'Ringkasan Dokumen TTE', 'desc' => 'Pantau total dokumen bertanda tangan elektronik, jumlah dokumen aktif & sah, penerbitan bulan berjalan, serta pejabat penandatangan Camat aktif.'],
                ['target' => '#tte-table-container, @table', 'icon' => 'fa-signature', 'title' => 'Tabel Riwayat Dokumen TTE', 'desc' => 'Lihat ID TTE unik & hash SHA-256 tiap surat, tampilkan QR Code validasi, unduh salinan PDF resmi, atau lakukan pencabutan dokumen TTE apabila diperlukan.'],
            ],
        ],
        $tourRoute === 'admin.complaints.index' => [
            'key' => 'admin_complaints_index',
            'area' => 'Panel Admin',
            'menu' => 'Pengaduan Masyarakat',
            'steps' => [
                ['target' => 'main .grid.lg\\:grid-cols-4, main .grid.sm\\:grid-cols-2', 'icon' => 'fa-chart-line', 'title' => 'Ringkasan Status Pengaduan', 'desc' => 'Pantau jumlah laporan baru, sedang ditindaklanjuti, dan telah diselesaikan agar penanganan aspirasi warga tetap tepat waktu.'],
                ['target' => '@table', 'icon' => 'fa-comments', 'title' => 'Tabel Laporan Pengaduan Warga', 'desc' => 'Klik detail pada setiap laporan untuk memeriksa uraian keluhan, foto bukti lapangan, memperbarui status, serta mengirim tanggapan resmi ke pelapor.'],
            ],
        ],
        $tourRoute === 'admin.complaints.show' => [
            'key' => 'admin_complaints_show',
            'area' => 'Panel Admin',
            'menu' => 'Detail Pengaduan Masyarakat',
            'steps' => [
                ['target' => 'main .lg\\:col-span-8 > div:first-child', 'icon' => 'fa-user-check', 'title' => 'Identitas & Lokasi Pelapor', 'desc' => 'Periksa data pelapor, nomor WhatsApp, kategori pengaduan, kelurahan/desa asal, serta lokasi kejadian yang dilaporkan.'],
                ['target' => 'main .lg\\:col-span-8 > div:nth-child(2)', 'icon' => 'fa-file-lines', 'title' => 'Isi Keluhan & Bukti Pendukung', 'desc' => 'Baca kronologi aduan dan tinjau foto bukti lapangan sebagai dasar verifikasi sebelum memberikan tindak lanjut.'],
                ['target' => '@formcard', 'icon' => 'fa-reply', 'title' => 'Panel Status & Tanggapan Petugas', 'desc' => 'Ubah status penanganan (Diproses / Selesai / Ditolak) dan tuliskan tanggapan resmi yang akan otomatis terkirim ke halaman pelapor dan WhatsApp warga.'],
            ],
        ],
        str_starts_with($tourRoute, 'admin.citizens') || str_starts_with($tourRoute, 'admin.verification') => [
            'key' => 'admin_citizens',
            'area' => 'Panel Admin',
            'menu' => 'Data & Validasi Masyarakat',
            'steps' => [
                ['target' => '@btn:Tambah Warga', 'icon' => 'fa-user-plus', 'title' => 'Daftarkan Akun Warga Baru', 'desc' => 'Gunakan tombol ini untuk menambahkan data masyarakat baru secara manual dari panel admin beserta status verifikasinya.'],
                ['target' => '@btn:Ekspor data warga', 'icon' => 'fa-cloud-arrow-down', 'title' => 'Ekspor Direktori Masyarakat', 'desc' => 'Unduh data warga terdaftar sesuai filter status atau kelurahan/desa untuk keperluan pelaporan kependudukan.'],
                ['target' => 'main .grid.lg\\:grid-cols-4, main .grid.sm\\:grid-cols-2', 'icon' => 'fa-users', 'title' => 'Ringkasan Status Validasi Warga', 'desc' => 'Klik kartu Sudah Terverifikasi atau Perlu Validasi untuk langsung menyaring akun warga yang menunggu pemeriksaan KTP.'],
                ['target' => '@table', 'icon' => 'fa-id-card', 'title' => 'Tabel Direktori & Validasi KTP', 'desc' => 'Buka detail warga untuk memeriksa kecocokan NIK dan foto KTP, lalu klik Validasi Akun atau kirim catatan Perlu Perbaikan langsung ke akun warga.'],
            ],
        ],
        str_starts_with($tourRoute, 'admin.profile') => [
            'key' => 'admin_profile_edit',
            'area' => 'Panel Admin',
            'menu' => 'Profil Instansi & Wilayah',
            'steps' => [
                ['target' => 'main a[href*="/admin/hero"]', 'icon' => 'fa-panorama', 'title' => 'Pintasan Hero & Banner Beranda', 'desc' => 'Klik tombol ini untuk berpindah cepat ke pengaturan foto slider dan tombol pintasan utama pada beranda website publik.'],
                ['target' => 'main .grid.lg\\:grid-cols-4, main .grid.sm\\:grid-cols-2', 'icon' => 'fa-chart-pie', 'title' => 'Ringkasan Demografi Wilayah', 'desc' => 'Data jumlah penduduk, kepala keluarga, dan wilayah 3 Kelurahan serta 5 Desa di sini tersinkronisasi langsung dengan halaman Profil publik.'],
                ['target' => '@formcard', 'icon' => 'fa-landmark', 'title' => 'Formulir Profil Instansi, SOTK & Demografi', 'desc' => 'Perbarui identitas kantor, visi misi, sejarah, bagan struktur organisasi & daftar pejabat, serta statistik tiap kelurahan/desa lalu simpan perubahan.'],
            ],
        ],
        str_starts_with($tourRoute, 'admin.hero') => [
            'key' => 'admin_hero_index',
            'area' => 'Panel Admin',
            'menu' => 'Hero & Slider Beranda',
            'steps' => [
                ['target' => 'main .grid.lg\\:grid-cols-4, main .grid.sm\\:grid-cols-2', 'icon' => 'fa-panorama', 'title' => 'Ringkasan Status Hero Slider', 'desc' => 'Pantau jumlah slide aktif, kecepatan rotasi otomatis, efek animasi, dan status penayangan pada beranda website publik.'],
                ['target' => '@formcard', 'icon' => 'fa-images', 'title' => 'Kartu Editor Slide Beranda', 'desc' => 'Unggah foto banner desktop/mobile, atur judul, deskripsi, tautan tombol aksi tiap slide, tambah/hapus slide, lalu klik Simpan Perubahan.'],
                ['target' => '@btn:Reset Default', 'icon' => 'fa-rotate-left', 'title' => 'Reset ke Banner Default', 'desc' => 'Gunakan tombol ini apabila ingin mengembalikan seluruh teks dan foto slide beranda ke pengaturan bawaan sistem.'],
            ],
        ],
        $tourRoute === 'admin.news.index' => [
            'key' => 'admin_news_index',
            'area' => 'Panel Admin',
            'menu' => 'Berita & Pengumuman',
            'steps' => [
                ['target' => '@add', 'icon' => 'fa-plus', 'title' => 'Tombol Tulis Berita Baru', 'desc' => 'Klik tombol ini untuk membuat artikel berita kegiatan, pengumuman resmi, atau dokumentasi baru untuk warga.'],
                ['target' => 'main .grid.lg\\:grid-cols-4, main .grid.sm\\:grid-cols-2', 'icon' => 'fa-newspaper', 'title' => 'Ringkasan Publikasi Berita', 'desc' => 'Klik kartu Dipublikasikan atau Draft untuk langsung memfilter daftar berita sesuai status tayangnya.'],
                ['target' => '#news-table-container, @table', 'icon' => 'fa-table-list', 'title' => 'Tabel Daftar Berita & Pengumuman', 'desc' => 'Sunting isi artikel, ubah foto sampul, atur status terbit/draft, atau hapus berita dari tabel ini.'],
            ],
        ],
        str_starts_with($tourRoute, 'admin.news.') && $isCreateOrEditRoute => [
            'key' => 'admin_news_form',
            'area' => 'Panel Admin',
            'menu' => 'Formulir Berita & Pengumuman',
            'steps' => [
                ['target' => '@formcard', 'icon' => 'fa-pen-to-square', 'title' => 'Kartu Formulir Artikel Berita', 'desc' => 'Lengkapi judul, kategori, tanggal, isi berita, unggah foto sampul & foto dokumentasi pendukung (otomatis menjadi slider di publik), lalu publikasikan.'],
            ],
        ],
        $tourRoute === 'admin.tourism.index' => [
            'key' => 'admin_tourism_index',
            'area' => 'Panel Admin',
            'menu' => 'Destinasi Pariwisata',
            'steps' => [
                ['target' => '@add', 'icon' => 'fa-plus', 'title' => 'Tombol Tambah Objek Wisata', 'desc' => 'Tambahkan destinasi wisata baru Kecamatan Mallusetasi lengkap dengan deskripsi, fasilitas, foto galeri, dan koordinat peta GPS.'],
                ['target' => 'main .grid.lg\\:grid-cols-4, main .grid.sm\\:grid-cols-2', 'icon' => 'fa-umbrella-beach', 'title' => 'Statistik Katalog Pariwisata', 'desc' => 'Pantau total destinasi terdaftar, ragam kategori wisata, jumlah foto galeri, serta titik koordinat peta aktif.'],
                ['target' => '#tourism-table-container, @table', 'icon' => 'fa-map-location-dot', 'title' => 'Tabel Daftar Destinasi Wisata', 'desc' => 'Pratinjau halaman publik, sunting informasi dan foto destinasi, atau hapus objek wisata langsung dari daftar ini.'],
            ],
        ],
        str_starts_with($tourRoute, 'admin.tourism.') && $isCreateOrEditRoute => [
            'key' => 'admin_tourism_form',
            'area' => 'Panel Admin',
            'menu' => 'Formulir Destinasi Wisata',
            'steps' => [
                ['target' => '@formcard', 'icon' => 'fa-umbrella-beach', 'title' => 'Kartu Formulir Objek Wisata', 'desc' => 'Isi nama wisata, kategori, desa/kelurahan, jam operasional, fasilitas, koordinat GPS, unggah foto galeri, lalu tekan Simpan.'],
            ],
        ],
        str_starts_with($tourRoute, 'admin.schedule') => [
            'key' => 'admin_schedule',
            'area' => 'Panel Admin',
            'menu' => 'Jadwal Pelayanan',
            'steps' => [
                ['target' => '@formcard', 'icon' => 'fa-calendar-days', 'title' => 'Kartu Pengaturan Jam Operasional & SLA', 'desc' => 'Lihat status buka/tutup real-time (WITA), atur jam operasional Senin–Kamis & Jumat, ubah keterangan jadwal dan estimasi SLA layanan, lalu klik Simpan Jadwal.'],
            ],
        ],
        str_starts_with($tourRoute, 'admin.faq') => [
            'key' => 'admin_faq',
            'area' => 'Panel Admin',
            'menu' => 'FAQ & Informasi',
            'steps' => [
                ['target' => '@btn:Tambah FAQ Baru', 'icon' => 'fa-plus', 'title' => 'Tombol Tambah FAQ Baru', 'desc' => 'Klik tombol ini untuk membuat pertanyaan dan jawaban panduan baru bagi masyarakat di portal publik.'],
                ['target' => 'main [role="tablist"]', 'icon' => 'fa-filter', 'title' => 'Filter Kategori FAQ', 'desc' => 'Gunakan tab kategori (Semua, Persuratan, TTE, Pengaduan, Umum) untuk mengelompokkan dan meninjau daftar materi FAQ.'],
                ['target' => '@cardof:main [role="tablist"]', 'icon' => 'fa-circle-question', 'title' => 'Daftar Pertanyaan & Jawaban', 'desc' => 'Klik setiap pertanyaan untuk melihat isi jawaban, menyunting teks, mengubah status aktif/nonaktif, atau menghapus item FAQ.'],
            ],
        ],
        str_starts_with($tourRoute, 'admin.reports') => [
            'key' => 'admin_reports',
            'area' => 'Panel Admin',
            'menu' => 'Laporan & Statistik',
            'steps' => [
                ['target' => 'main a[href*="range="]', 'icon' => 'fa-calendar-days', 'title' => 'Filter Rentang Waktu Laporan', 'desc' => 'Pilih periode 7 hari, 30 hari, atau 1 tahun untuk melihat tren dan rekapitulasi kinerja layanan sesuai rentang waktu.'],
                ['target' => 'main a[href*="/laporan/export"]', 'icon' => 'fa-cloud-arrow-down', 'title' => 'Ekspor Laporan Pelayanan', 'desc' => 'Unduh berkas rekap statistik layanan surat dan pengaduan kecamatan untuk pelaporan resmi.'],
                ['target' => 'main .grid.lg\\:grid-cols-4, main .grid.sm\\:grid-cols-2', 'icon' => 'fa-chart-column', 'title' => 'Metrik Kinerja & Analitik', 'desc' => 'Tinjau rasio penyelesaian surat, volume pengaduan, dan distribusi layanan per kelurahan/desa.'],
            ],
        ],
        str_starts_with($tourRoute, 'admin.logs') || str_starts_with($tourRoute, 'admin.activity') => [
            'key' => 'admin_logs',
            'area' => 'Panel Admin',
            'menu' => 'Log Aktivitas & Audit Trail',
            'steps' => [
                ['target' => 'main a[href*="/log-aktivitas/export"]', 'icon' => 'fa-cloud-arrow-down', 'title' => 'Ekspor Catatan Audit', 'desc' => 'Unduh log aktivitas sistem untuk keperluan audit keamanan dan dokumentasi administrasi.'],
                ['target' => '#logs-table-container, @table', 'icon' => 'fa-clock-rotate-left', 'title' => 'Tabel Riwayat Audit Sistem', 'desc' => 'Telusuri secara kronologis setiap aksi login, verifikasi surat, penerbitan TTE, validasi warga, serta perubahan konfigurasi oleh admin dan pengguna.'],
            ],
        ],
        str_starts_with($tourRoute, 'admin.settings') => [
            'key' => 'admin_settings',
            'area' => 'Panel Admin',
            'menu' => 'Pengaturan Sistem & Integrasi',
            'steps' => [
                ['target' => 'main form .flex.flex-wrap.gap-2.border-b', 'icon' => 'fa-sliders', 'title' => 'Tab Kategori Pengaturan', 'desc' => 'Beralih antar tab Umum & Operasional (Mode Maintenance), Notifikasi (WhatsApp Fonnte & Email), Keamanan & Akses (PIN TTE & Auto-Logout Warga), serta Konfigurasi TTE.'],
                ['target' => '@cardof:main form .flex.flex-wrap.gap-2.border-b', 'icon' => 'fa-gear', 'title' => 'Panel Konfigurasi Sistem', 'desc' => 'Sesuaikan parameter pada tab yang dipilih, seperti durasi auto-logout warga tidak aktif, token WhatsApp, uji kirim email, maupun tanda tangan Camat.'],
                ['target' => 'main form button[type="submit"]', 'icon' => 'fa-floppy-disk', 'title' => 'Simpan Konfigurasi Sistem', 'desc' => 'Pastikan menekan tombol Simpan Konfigurasi setelah mengubah pengaturan agar perubahan langsung aktif di seluruh sistem.'],
            ],
        ],
        str_starts_with($tourRoute, 'admin.account') => [
            'key' => 'admin_account_profile',
            'area' => 'Panel Admin',
            'menu' => 'Profil Akun Administrator',
            'steps' => [
                ['target' => '@formcard', 'icon' => 'fa-user-shield', 'title' => 'Kartu Profil & Keamanan Admin', 'desc' => 'Perbarui nama tampilan, email, foto profil, serta kata sandi akun Administrator Anda pada halaman ini.'],
            ],
        ],
        default => [
            'key' => ($isAdminArea ? 'admin_' : 'public_') . preg_replace('/[^a-zA-Z0-9_]/', '_', $tourRoute ?: 'page'),
            'area' => $isAdminArea ? 'Panel Admin' : 'Website Publik',
            'menu' => $decodedPageTitle,
            'steps' => [],
        ],
    };
@endphp

<style>
@keyframes spotlightRingPulse {
    0%, 100% {
        box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.34), 0 0 28px rgba(14, 165, 233, 0.45);
    }
    50% {
        box-shadow: 0 0 0 7px rgba(56, 189, 248, 0.22), 0 0 36px rgba(14, 165, 233, 0.65);
    }
}
/* Nonaktifkan sementara offset transform AOS agar koordinat spotlight 100% presisi & tidak terpotong header sticky */
body.spotlight-tour-active [data-aos] {
    opacity: 1 !important;
    transform: none !important;
    transition: none !important;
}
/* Turunkan sementara header/navbar sticky saat sorotan berada pada card konten <main>, dan naikkan z-index card yang disorot */
body.spotlight-tour-in-main nav.sticky-navbar,
body.spotlight-tour-in-main header.sticky {
    z-index: 10 !important;
}
.spotlight-active-target {
    z-index: 60 !important;
}
.spotlight-active-target-rel {
    position: relative !important;
}
.spotlight-ancestor-elevated {
    z-index: 60 !important;
}
.spotlight-mask-panel {
    position: fixed;
    z-index: 100010 !important;
    background: rgba(3, 13, 27, 0.72);
    backdrop-filter: blur(3px);
    -webkit-backdrop-filter: blur(3px);
    pointer-events: auto;
}
.spotlight-mask-panel.is-smooth {
    transition: top 220ms cubic-bezier(0.22, 1, 0.36, 1),
                left 220ms cubic-bezier(0.22, 1, 0.36, 1),
                width 220ms cubic-bezier(0.22, 1, 0.36, 1),
                height 220ms cubic-bezier(0.22, 1, 0.36, 1);
}
#spotlightHighlightRing {
    position: fixed;
    z-index: 100015 !important;
    pointer-events: none;
    border-radius: 16px;
    border: 2px solid #38bdf8;
    animation: spotlightRingPulse 2.2s ease-in-out infinite;
}
#spotlightHighlightRing.is-smooth {
    transition: top 220ms cubic-bezier(0.22, 1, 0.36, 1),
                left 220ms cubic-bezier(0.22, 1, 0.36, 1),
                width 220ms cubic-bezier(0.22, 1, 0.36, 1),
                height 220ms cubic-bezier(0.22, 1, 0.36, 1);
}
#spotlightTooltipCard {
    position: fixed;
    z-index: 100020 !important;
    width: min(390px, calc(100vw - 24px));
    max-width: calc(100vw - 24px);
    transition: top 220ms cubic-bezier(0.22, 1, 0.36, 1),
                left 220ms cubic-bezier(0.22, 1, 0.36, 1),
                opacity 180ms ease;
}
#spotlightArrow {
    position: absolute;
    z-index: 1;
    width: 14px;
    height: 14px;
    transform: rotate(45deg);
    pointer-events: none;
}
</style>

{{-- ===================================================================== --}}
{{-- 1. OVERLAY 4-PANEL SPOTLIGHT (GELAP + BLUR, ELEMEN FOKUS TETAP TERANG) --}}
{{-- ===================================================================== --}}
<div id="spotlightTourRoot" class="hidden" aria-live="polite">
    <div id="spotlightMaskTop" class="spotlight-mask-panel" aria-hidden="true"></div>
    <div id="spotlightMaskBottom" class="spotlight-mask-panel" aria-hidden="true"></div>
    <div id="spotlightMaskLeft" class="spotlight-mask-panel" aria-hidden="true"></div>
    <div id="spotlightMaskRight" class="spotlight-mask-panel" aria-hidden="true"></div>
    <div id="spotlightHighlightRing" class="hidden" aria-hidden="true"></div>

    {{-- ================================================================= --}}
    {{-- 2. TOOLTIP INTERAKTIF RESPONSIF (DESKTOP & MOBILE)                --}}
    {{-- ================================================================= --}}
    <div
        id="spotlightTooltipCard"
        style="z-index: 100020;"
        role="dialog"
        aria-modal="true"
        aria-labelledby="spotlightTitle"
        class="rounded-3xl bg-white border border-slate-200/95 shadow-2xl shadow-[#030D1B]/45 overflow-visible"
    >
        {{-- Panah Penunjuk Dinamis --}}
        <div id="spotlightArrow" class="hidden"></div>

        <div class="rounded-3xl overflow-hidden flex flex-col">
            {{-- Header Navy --}}
            <div class="bg-gradient-to-r from-[#030D1B] via-[#0B2247] to-[#071D3E] px-4 py-3.5 sm:px-5 sm:py-4 text-white">
                <div class="flex items-center justify-between gap-2.5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-sky-500/20 border border-sky-400/30 text-sky-300 flex items-center justify-center shrink-0">
                            <i id="spotlightIcon" class="fa-solid fa-compass text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-[10px] font-extrabold text-sky-300 uppercase tracking-widest truncate">
                                PANDUAN &bull; {{ $tourConfig['area'] }}
                            </div>
                            <div class="text-xs font-bold text-white/95 truncate">
                                {{ $tourConfig['menu'] }}
                            </div>
                        </div>
                    </div>
                    <span id="spotlightCounter" class="px-2.5 py-1 rounded-full bg-white/10 border border-white/15 text-[10px] sm:text-[11px] font-bold text-sky-200 shrink-0 whitespace-nowrap">
                        1 dari 1
                    </span>
                </div>

                {{-- Progress Bar --}}
                <div class="mt-3 h-1.5 w-full rounded-full bg-white/15 overflow-hidden">
                    <div id="spotlightProgress" class="h-full bg-gradient-to-r from-sky-400 to-blue-400 rounded-full transition-all duration-300" style="width: 100%;"></div>
                </div>
            </div>

            {{-- Body Langkah Aktif --}}
            <div id="spotlightStepBody" class="p-4 sm:p-5 space-y-2 bg-white">
                <h3 id="spotlightTitle" class="text-sm sm:text-base font-extrabold text-slate-900 tracking-tight leading-snug"></h3>
                <p id="spotlightDesc" class="text-xs sm:text-[13px] text-slate-600 leading-relaxed"></p>
            </div>

            {{-- Body Pesan Selesai (Ditampilkan setelah langkah terakhir) --}}
            <div id="spotlightDoneBody" class="hidden p-5 sm:p-6 text-center space-y-3 bg-white">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center shadow-sm">
                    <i class="fa-solid fa-circle-check text-2xl"></i>
                </div>
                <div class="space-y-1.5">
                    <h3 class="text-base sm:text-lg font-black text-slate-900 tracking-tight">
                        Tutorial Selesai!
                    </h3>
                    <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed">
                        Anda telah menyelesaikan panduan halaman <strong>{{ $tourConfig['menu'] }}</strong>. Status tutorial telah disimpan sehingga tidak akan muncul lagi secara otomatis.
                    </p>
                </div>
            </div>

            {{-- Footer Navigasi Langkah --}}
            <div id="spotlightStepFooter" class="px-4 py-3 sm:px-5 sm:py-3.5 bg-slate-50 border-t border-slate-200/80 flex flex-wrap items-center justify-between gap-2">
                <button
                    type="button"
                    id="spotlightSkipBtn"
                    class="text-[11px] sm:text-xs font-semibold text-slate-500 hover:text-rose-600 transition-colors cursor-pointer px-2 py-1.5 rounded-lg hover:bg-slate-200/50"
                >
                    Lewati Tutorial
                </button>

                <div class="flex items-center gap-2 ml-auto">
                    <button
                        type="button"
                        id="spotlightPrevBtn"
                        class="hidden px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold transition-colors cursor-pointer inline-flex items-center gap-1.5"
                    >
                        <i class="fa-solid fa-arrow-left text-[10px]"></i>
                        <span>Kembali</span>
                    </button>
                    <button
                        type="button"
                        id="spotlightNextBtn"
                        class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-md shadow-blue-600/20 transition-all cursor-pointer inline-flex items-center gap-1.5"
                    >
                        <span id="spotlightNextLabel">Selanjutnya</span>
                        <i id="spotlightNextIcon" class="fa-solid fa-arrow-right text-[10px]"></i>
                    </button>
                </div>
            </div>

            {{-- Footer Pesan Selesai --}}
            <div id="spotlightDoneFooter" class="hidden px-4 py-3.5 sm:px-5 bg-slate-50 border-t border-slate-200/80 flex items-center justify-end">
                <button
                    type="button"
                    id="spotlightDoneCloseBtn"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20 transition-all cursor-pointer inline-flex items-center justify-center gap-1.5"
                >
                    <span>Mulai Jelajahi</span>
                    <i class="fa-solid fa-check text-[10px]"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const isAdminArea = @json($isAdminArea);
    const STORAGE_VERSION = isAdminArea ? 'v3_' : 'v2_';
    const TOUR_STORAGE_KEY = 'mallusetasi_spotlight_done_' + STORAGE_VERSION + @json($tourConfig['key']);
    const ONBOARDING_KEY = 'mallusetasi_onboarding_done_v1';
    const curatedSteps = @json($tourConfig['steps']);

    const root = document.getElementById('spotlightTourRoot');
    const maskTop = document.getElementById('spotlightMaskTop');
    const maskBottom = document.getElementById('spotlightMaskBottom');
    const maskLeft = document.getElementById('spotlightMaskLeft');
    const maskRight = document.getElementById('spotlightMaskRight');
    const ringEl = document.getElementById('spotlightHighlightRing');
    const tooltipEl = document.getElementById('spotlightTooltipCard');
    const arrowEl = document.getElementById('spotlightArrow');

    const iconEl = document.getElementById('spotlightIcon');
    const counterEl = document.getElementById('spotlightCounter');
    const progressEl = document.getElementById('spotlightProgress');
    const titleEl = document.getElementById('spotlightTitle');
    const descEl = document.getElementById('spotlightDesc');

    const stepBody = document.getElementById('spotlightStepBody');
    const doneBody = document.getElementById('spotlightDoneBody');
    const stepFooter = document.getElementById('spotlightStepFooter');
    const doneFooter = document.getElementById('spotlightDoneFooter');

    const skipBtn = document.getElementById('spotlightSkipBtn');
    const prevBtn = document.getElementById('spotlightPrevBtn');
    const nextBtn = document.getElementById('spotlightNextBtn');
    const nextLabel = document.getElementById('spotlightNextLabel');
    const nextIcon = document.getElementById('spotlightNextIcon');
    const doneCloseBtn = document.getElementById('spotlightDoneCloseBtn');

    if (!root || !tooltipEl) return;

    // Pastikan root spotlight selalu berada langsung di <body> agar z-index tidak terjebak stacking context lain
    if (root.parentElement !== document.body) {
        document.body.appendChild(root);
    }

    const allMasks = [maskTop, maskBottom, maskLeft, maskRight];

    // ---- Penyimpanan status selesai (localStorage + cookie fallback) ----
    const isTourDone = () => {
        try {
            if (localStorage.getItem(TOUR_STORAGE_KEY) === '1') return true;
        } catch (e) {}
        return document.cookie.includes(TOUR_STORAGE_KEY + '=1');
    };

    const saveTourDone = () => {
        try {
            localStorage.setItem(TOUR_STORAGE_KEY, '1');
        } catch (e) {}
        document.cookie = TOUR_STORAGE_KEY + '=1; max-age=31536000; path=/; SameSite=Lax';
    };

    if (isTourDone()) return;

    // ---- Helper Visibilitas & Resolver Elemen DOM Nyata ----
    const isElementVisible = (el) => {
        if (!el || !(el instanceof Element)) return false;
        if (el.closest('#spotlightTourRoot, #firstTimeOnboardingModal, [x-cloak]')) return false;

        let cur = el;
        let hasFixedAncestor = false;
        while (cur && cur !== document.body && cur !== document.documentElement) {
            const st = window.getComputedStyle(cur);
            if (st.display === 'none' || st.visibility === 'hidden') return false;
            if (st.opacity === '0' && !cur.hasAttribute('data-aos')) return false;
            if (st.position === 'fixed') hasFixedAncestor = true;
            cur = cur.parentElement;
        }

        const rect = el.getBoundingClientRect();
        if (rect.width < 12 || rect.height < 12) return false;

        if (hasFixedAncestor) {
            if (rect.right <= 4 || rect.left >= window.innerWidth - 4) return false;
            if (rect.bottom <= 4 || rect.top >= window.innerHeight - 4) return false;
        }

        return true;
    };

    const isFixedOrSticky = (el) => {
        let cur = el;
        while (cur && cur !== document.body) {
            const pos = window.getComputedStyle(cur).position;
            if (pos === 'fixed' || pos === 'sticky') return true;
            cur = cur.parentElement;
        }
        return false;
    };

    // Cari SATU card utama pembungkus formulir atau tombol (utamakan card besar rounded-3xl / rounded-[32px])
    const findCardContainer = (el) => {
        if (!el) return null;
        let cur = el;
        let fallback2xl = null;
        while (cur && cur !== document.body && cur.tagName !== 'MAIN') {
            if (cur instanceof Element) {
                const cls = cur.className && typeof cur.className === 'string' ? cur.className : '';
                const hasSurface = /\b(bg-white|bg-\[#0B2247\]|border)\b/.test(cls);
                if (hasSurface && isElementVisible(cur)) {
                    const rect = cur.getBoundingClientRect();
                    if (rect.width <= window.innerWidth * 0.96) {
                        if (/\brounded-(3xl|\[32px\])\b/.test(cls)) {
                            return cur;
                        }
                        if (!fallback2xl && /\brounded-2xl\b/.test(cls)) {
                            fallback2xl = cur;
                        }
                    }
                }
            }
            cur = cur.parentElement;
        }
        return fallback2xl || (isElementVisible(el) ? el : null);
    };

    const resolveSmartToken = (token) => {
        if (token.startsWith('@cardof:')) {
            const innerSelector = token.slice(8).trim();
            try {
                const matches = document.querySelectorAll(innerSelector);
                for (const m of matches) {
                    if (isElementVisible(m)) {
                        return findCardContainer(m);
                    }
                }
            } catch (e) {}
            return null;
        }

        if (token.startsWith('@btn:')) {
            const needle = token.slice(5).trim().toLowerCase();
            if (!needle) return null;
            const els = Array.from(document.querySelectorAll('main a, main button'));
            for (const el of els) {
                if (!isElementVisible(el)) continue;
                const txt = (el.textContent || '').replace(/\s+/g, ' ').trim().toLowerCase();
                if (txt.includes(needle) && el.getBoundingClientRect().height < 90) {
                    return el;
                }
            }
            return null;
        }

        switch (token) {
            case '@nav': {
                if (isAdminArea) {
                    const aside = document.querySelector('aside');
                    if (aside && isElementVisible(aside)) return aside;
                    const barsIcon = document.querySelector('header .fa-bars');
                    const menuBtn = barsIcon ? barsIcon.closest('button') : document.querySelector('header button');
                    if (menuBtn && isElementVisible(menuBtn)) return menuBtn;
                }
                const nav = document.querySelector('nav.sticky-navbar, nav');
                return nav && isElementVisible(nav) ? nav : null;
            }
            case '@search': {
                // Hanya cari input pencarian di dalam <main> (tidak pernah melompat ke global search bar header admin)
                const candidates = [
                    'main input[name="q"]',
                    'main input[name="search"]',
                    'main input[type="search"]',
                    'main input[name="ticket"]',
                    'main input[name="code"]',
                    'main input[placeholder*="Cari" i]',
                    'main form[method="GET"] input[type="text"]',
                ];
                for (const sel of candidates) {
                    const el = document.querySelector(sel);
                    if (el && isElementVisible(el)) {
                        const formWrap = el.closest('form');
                        if (formWrap && isElementVisible(formWrap) && formWrap.getBoundingClientRect().height < 220) {
                            return formWrap;
                        }
                        return el;
                    }
                }
                return null;
            }
            case '@add': {
                const createLink = document.querySelector('main a[href*="/create"], main [data-tour="add"]');
                if (createLink && isElementVisible(createLink)) return createLink;
                const actionEls = Array.from(document.querySelectorAll('main a, main button'));
                for (const el of actionEls) {
                    if (!isElementVisible(el)) continue;
                    const txt = (el.textContent || '').trim();
                    if (/\b(tambah|tulis berita|daftarkan|buat baru)\b/i.test(txt) && el.getBoundingClientRect().height < 85) {
                        return el;
                    }
                }
                return null;
            }
            case '@formcard': {
                const forms = Array.from(document.querySelectorAll('main form[method="POST"], main form'));
                for (const f of forms) {
                    if (f.id === 'citizenIdleLogoutForm' || f.id === 'cancelPwdOtpForm' || f.id === 'test-email-form') continue;
                    if (f.closest('#modalConfirm, #confirmModal')) continue;
                    if ((f.getAttribute('method') || 'GET').toUpperCase() === 'GET' && f.querySelector('input[name="q"], input[name="search"], input[name="ticket"]')) {
                        continue;
                    }
                    if (!isElementVisible(f)) continue;
                    return findCardContainer(f);
                }
                return null;
            }
            case '@getcard': {
                const getForms = Array.from(document.querySelectorAll('main form[method="GET"], main form:not([method])'));
                for (const f of getForms) {
                    if (!isElementVisible(f)) continue;
                    return findCardContainer(f);
                }
                return null;
            }
            case '@table': {
                const tableSelectors = [
                    '#letters-table-container',
                    '#tte-table-container',
                    '#news-table-container',
                    '#tourism-table-container',
                    '#logs-table-container',
                    '#activity-table-container',
                    '#history-results-container',
                    'main table',
                ];
                for (const sel of tableSelectors) {
                    const el = document.querySelector(sel);
                    if (el && isElementVisible(el)) return el;
                }
                return null;
            }
            case '@notif': {
                const bell = document.querySelector('header .fa-bell');
                const btn = bell ? bell.closest('button') : null;
                return btn && isElementVisible(btn) ? btn : null;
            }
            case '@chatbot': {
                const botBtn = document.getElementById('simalluBotFab')
                    || document.querySelector('[data-service="SiMallu Bot"] button[aria-label*="SiMallu"]');
                return botBtn && isElementVisible(botBtn) ? botBtn : null;
            }
            default:
                return null;
        }
    };

    const resolveTarget = (targetSpec) => {
        if (!targetSpec) return null;
        const parts = String(targetSpec).split(',').map((s) => s.trim()).filter(Boolean);
        for (const part of parts) {
            if (part.startsWith('@')) {
                const found = resolveSmartToken(part);
                if (found) return found;
            } else {
                try {
                    const matches = document.querySelectorAll(part);
                    for (const el of matches) {
                        if (isElementVisible(el)) return el;
                    }
                } catch (e) {}
            }
        }
        return null;
    };

    const buildActiveSteps = () => {
        const result = [];
        const usedEls = new Set();

        const pushIfValid = (stepDef) => {
            const el = resolveTarget(stepDef.target);
            if (!el || usedEls.has(el)) return false;
            usedEls.add(el);
            result.push({
                element: el,
                icon: stepDef.icon || 'fa-compass',
                title: stepDef.title,
                desc: stepDef.desc,
            });
            return true;
        };

        // 1. Gunakan langkah terkurasi yang penting & detail sesuai kategori halaman
        if (Array.isArray(curatedSteps) && curatedSteps.length > 0) {
            curatedSteps.forEach((st) => pushIfValid(st));
        } else {
            // 2. Fallback otomatis tanpa mengulang navigasi (dan tanpa pencarian di halaman admin)
            const autoCandidates = [
                { target: '@add', icon: 'fa-plus', title: 'Tombol Tambah Data', desc: 'Klik tombol ini untuk membuat atau menambahkan data baru pada halaman ini.' },
                ...(!isAdminArea ? [{ target: '@search', icon: 'fa-magnifying-glass', title: 'Pencarian & Filter', desc: 'Gunakan kolom pencarian ini untuk menemukan data atau informasi secara cepat.' }] : []),
                { target: '@formcard', icon: 'fa-pen-to-square', title: 'Kartu Formulir Data', desc: 'Lengkapi seluruh isian, unggahan berkas pendukung, lalu tekan tombol simpan pada kartu formulir ini.' },
                { target: '@table', icon: 'fa-table-list', title: 'Tabel & Daftar Data', desc: 'Kelola dan pantau seluruh data yang tersimpan melalui daftar ini.' },
            ];
            autoCandidates.forEach((cand) => {
                if (result.length < 3) pushIfValid(cand);
            });
        }

        return result;
    };

    // ---- State Tur Aktif ----
    let activeSteps = [];
    let currentIndex = 0;
    let isTourOpen = false;
    let isShowingDone = false;
    let settleRafId = null;
    let settleEndTime = 0;
    let elevatedEl = null;
    let elevatedAncestors = [];

    const clearElevatedTarget = () => {
        if (elevatedEl) {
            elevatedEl.classList.remove('spotlight-active-target', 'spotlight-active-target-rel');
            elevatedEl = null;
        }
        if (elevatedAncestors.length) {
            elevatedAncestors.forEach((anc) => anc.classList.remove('spotlight-ancestor-elevated'));
            elevatedAncestors = [];
        }
        document.body.classList.remove('spotlight-tour-in-main');
    };

    const elevateActiveTarget = (el) => {
        clearElevatedTarget();
        if (!el || !document.body.contains(el)) return;

        const insideMain = Boolean(el.closest('main'));
        if (!insideMain) return;

        document.body.classList.add('spotlight-tour-in-main');
        const st = window.getComputedStyle(el);
        if (st.position === 'static') {
            el.classList.add('spotlight-active-target-rel');
        }
        el.classList.add('spotlight-active-target');
        elevatedEl = el;

        // Naikkan juga ancestor berposisi di dalam <main> jika membentuk stacking context lebih rendah
        let cur = el.parentElement;
        while (cur && cur !== document.body && cur.tagName !== 'MAIN') {
            const cst = window.getComputedStyle(cur);
            const zVal = parseInt(cst.zIndex, 10);
            if (!Number.isNaN(zVal) && zVal < 60 && cst.position !== 'static') {
                cur.classList.add('spotlight-ancestor-elevated');
                elevatedAncestors.push(cur);
            }
            cur = cur.parentElement;
        }
    };

    const getStickyTopOffset = () => {
        const bar = isAdminArea
            ? document.querySelector('header.sticky, header')
            : document.querySelector('nav.sticky-navbar');
        if (bar && isElementVisible(bar)) {
            const r = bar.getBoundingClientRect();
            if (r.top <= 4 && r.bottom > 0 && r.bottom < 160) {
                return Math.ceil(r.bottom) + 24;
            }
        }
        return isAdminArea ? 104 : 100;
    };

    const setSmoothMode = (enabled) => {
        allMasks.forEach((m) => m && m.classList.toggle('is-smooth', enabled));
        if (ringEl) ringEl.classList.toggle('is-smooth', enabled);
    };

    const setFullDimOverlay = () => {
        const vw = window.innerWidth;
        const vh = window.innerHeight;
        maskTop.style.top = '0px';
        maskTop.style.left = '0px';
        maskTop.style.width = vw + 'px';
        maskTop.style.height = vh + 'px';

        [maskBottom, maskLeft, maskRight].forEach((m) => {
            m.style.top = '0px';
            m.style.left = '0px';
            m.style.width = '0px';
            m.style.height = '0px';
        });

        ringEl.classList.add('hidden');
        arrowEl.classList.add('hidden');
    };

    const centerTooltip = () => {
        const vw = window.innerWidth;
        const vh = window.innerHeight;
        const tipRect = tooltipEl.getBoundingClientRect();
        const top = Math.max(16, Math.round((vh - tipRect.height) / 2));
        const left = Math.max(12, Math.round((vw - tipRect.width) / 2));
        tooltipEl.style.top = top + 'px';
        tooltipEl.style.left = left + 'px';
        arrowEl.classList.add('hidden');
    };

    const updateSpotlightGeometry = () => {
        if (!isTourOpen) return;

        if (isShowingDone) {
            setFullDimOverlay();
            centerTooltip();
            return;
        }

        const step = activeSteps[currentIndex];
        if (!step || !step.element || !document.body.contains(step.element)) {
            setFullDimOverlay();
            centerTooltip();
            return;
        }

        const el = step.element;
        const aosWrap = el.hasAttribute('data-aos') ? el : el.closest('[data-aos]');
        if (aosWrap) aosWrap.classList.add('aos-animate');

        const vw = window.innerWidth;
        const vh = window.innerHeight;
        const rect = el.getBoundingClientRect();
        const pad = vw < 640 ? 6 : 8;

        const cutLeft = Math.max(4, Math.floor(rect.left - pad));
        const cutTop = Math.max(4, Math.floor(rect.top - pad));
        const cutRight = Math.min(vw - 4, Math.ceil(rect.right + pad));
        const cutBottom = Math.min(vh - 4, Math.ceil(rect.bottom + pad));
        const cutW = Math.max(0, cutRight - cutLeft);
        const cutH = Math.max(0, cutBottom - cutTop);

        if (cutW < 10 || cutH < 10) {
            setFullDimOverlay();
            centerTooltip();
            return;
        }

        // Update 4 panel masker mengelilingi elemen / card fokus
        maskTop.style.top = '0px';
        maskTop.style.left = '0px';
        maskTop.style.width = vw + 'px';
        maskTop.style.height = cutTop + 'px';

        maskBottom.style.top = cutBottom + 'px';
        maskBottom.style.left = '0px';
        maskBottom.style.width = vw + 'px';
        maskBottom.style.height = Math.max(0, vh - cutBottom) + 'px';

        maskLeft.style.top = cutTop + 'px';
        maskLeft.style.left = '0px';
        maskLeft.style.width = cutLeft + 'px';
        maskLeft.style.height = cutH + 'px';

        maskRight.style.top = cutTop + 'px';
        maskRight.style.left = cutRight + 'px';
        maskRight.style.width = Math.max(0, vw - cutRight) + 'px';
        maskRight.style.height = cutH + 'px';

        // Update cincin cahaya spotlight (otomatis bulat untuk tombol melingkar seperti SiMallu Bot)
        const elRadius = parseFloat(window.getComputedStyle(el).borderTopLeftRadius || '0');
        const isCircle = Math.abs(rect.width - rect.height) < 6 && elRadius >= Math.min(rect.width, rect.height) * 0.45;
        ringEl.classList.remove('hidden');
        ringEl.style.borderRadius = isCircle ? '9999px' : '16px';
        ringEl.style.top = cutTop + 'px';
        ringEl.style.left = cutLeft + 'px';
        ringEl.style.width = cutW + 'px';
        ringEl.style.height = cutH + 'px';

        // Hitung posisi tooltip adaptif (bawah -> atas -> kanan -> kiri -> dock bawah)
        const tipRect = tooltipEl.getBoundingClientRect();
        const tipW = tipRect.width || Math.min(390, vw - 24);
        const tipH = tipRect.height || 230;
        const margin = 12;
        const gap = 14;

        const spaceBelow = vh - cutBottom - margin;
        const spaceAbove = cutTop - margin;
        const spaceRight = vw - cutRight - margin;
        const spaceLeft = cutLeft - margin;

        const targetCenterX = cutLeft + cutW / 2;
        const targetCenterY = cutTop + cutH / 2;

        let tipTop = 0;
        let tipLeft = 0;
        let placement = 'bottom';

        if (spaceBelow >= tipH + gap) {
            placement = 'bottom';
            tipTop = cutBottom + gap;
            tipLeft = Math.min(Math.max(margin, targetCenterX - tipW / 2), vw - tipW - margin);
        } else if (spaceAbove >= tipH + gap) {
            placement = 'top';
            tipTop = cutTop - gap - tipH;
            tipLeft = Math.min(Math.max(margin, targetCenterX - tipW / 2), vw - tipW - margin);
        } else if (vw >= 768 && spaceRight >= tipW + gap) {
            placement = 'right';
            tipLeft = cutRight + gap;
            tipTop = Math.min(Math.max(margin, targetCenterY - tipH / 2), vh - tipH - margin);
        } else if (vw >= 768 && spaceLeft >= tipW + gap) {
            placement = 'left';
            tipLeft = cutLeft - gap - tipW;
            tipTop = Math.min(Math.max(margin, targetCenterY - tipH / 2), vh - tipH - margin);
        } else {
            placement = 'dock';
            tipLeft = Math.max(margin, Math.round((vw - tipW) / 2));
            tipTop = Math.max(margin, vh - tipH - margin);
        }

        tooltipEl.style.top = Math.round(tipTop) + 'px';
        tooltipEl.style.left = Math.round(tipLeft) + 'px';

        // Atur arah panah penunjuk
        arrowEl.style.top = '';
        arrowEl.style.bottom = '';
        arrowEl.style.left = '';
        arrowEl.style.right = '';
        arrowEl.className = 'hidden';

        if (placement === 'bottom') {
            const arrowLeft = Math.min(Math.max(24, targetCenterX - tipLeft - 7), tipW - 36);
            arrowEl.className = 'bg-[#071D3E] border-l border-t border-sky-400/30';
            arrowEl.style.top = '-7px';
            arrowEl.style.left = Math.round(arrowLeft) + 'px';
        } else if (placement === 'top') {
            const arrowLeft = Math.min(Math.max(24, targetCenterX - tipLeft - 7), tipW - 36);
            arrowEl.className = 'bg-slate-50 border-r border-b border-slate-200';
            arrowEl.style.bottom = '-7px';
            arrowEl.style.left = Math.round(arrowLeft) + 'px';
        } else if (placement === 'right') {
            const arrowTop = Math.min(Math.max(24, targetCenterY - tipTop - 7), tipH - 36);
            arrowEl.className = 'bg-white border-l border-b border-slate-200';
            arrowEl.style.left = '-7px';
            arrowEl.style.top = Math.round(arrowTop) + 'px';
        } else if (placement === 'left') {
            const arrowTop = Math.min(Math.max(24, targetCenterY - tipTop - 7), tipH - 36);
            arrowEl.className = 'bg-white border-r border-t border-slate-200';
            arrowEl.style.right = '-7px';
            arrowEl.style.top = Math.round(arrowTop) + 'px';
        }
    };

    const startSettleTracking = (durationMs = 520) => {
        if (settleRafId) cancelAnimationFrame(settleRafId);
        setSmoothMode(false);
        settleEndTime = performance.now() + durationMs;
        const tick = (now) => {
            if (!isTourOpen) return;
            updateSpotlightGeometry();
            if (now < settleEndTime) {
                settleRafId = requestAnimationFrame(tick);
            } else {
                settleRafId = null;
                setSmoothMode(true);
            }
        };
        settleRafId = requestAnimationFrame(tick);
    };

    const scrollTargetIntoView = (el) => {
        elevateActiveTarget(el);

        if (!el || isFixedOrSticky(el)) {
            setSmoothMode(true);
            requestAnimationFrame(updateSpotlightGeometry);
            return;
        }

        // Paksa layout reflow setelah AOS transform dinonaktifkan agar rect 100% akurat
        void el.offsetHeight;
        const rect = el.getBoundingClientRect();
        const vh = window.innerHeight;
        const safeTop = getStickyTopOffset();
        const absTop = window.scrollY + rect.top;

        const needsScroll = rect.top < safeTop || rect.bottom > vh - 120;
        if (needsScroll) {
            const desiredTop = rect.height <= vh * 0.45
                ? Math.max(0, absTop - Math.max(safeTop + 16, vh * 0.22))
                : Math.max(0, absTop - safeTop);

            window.scrollTo({ top: Math.round(desiredTop), behavior: 'smooth' });
            startSettleTracking(550);
        } else {
            setSmoothMode(true);
            requestAnimationFrame(updateSpotlightGeometry);
        }
    };

    const renderCurrentStep = () => {
        isShowingDone = false;
        stepBody.classList.remove('hidden');
        stepFooter.classList.remove('hidden');
        doneBody.classList.add('hidden');
        doneFooter.classList.add('hidden');

        const step = activeSteps[currentIndex];
        if (!step) return;

        const total = activeSteps.length;
        const pct = Math.round(((currentIndex + 1) / total) * 100);

        const rawIcon = step.icon || 'fa-compass';
        const iconClasses = /^(fa-solid|fa-regular|fa-brands)\b/.test(rawIcon) ? rawIcon : ('fa-solid ' + rawIcon);
        if (iconEl) iconEl.className = iconClasses + ' text-sm';
        if (counterEl) counterEl.textContent = (currentIndex + 1) + ' dari ' + total;
        if (progressEl) progressEl.style.width = pct + '%';
        if (titleEl) titleEl.textContent = step.title || '';
        if (descEl) descEl.textContent = step.desc || '';

        if (prevBtn) {
            prevBtn.classList.toggle('hidden', currentIndex === 0);
        }

        const isLast = currentIndex === total - 1;
        if (nextLabel) nextLabel.textContent = isLast ? 'Selesai' : 'Selanjutnya';
        if (nextIcon) nextIcon.className = isLast ? 'fa-solid fa-check text-[10px]' : 'fa-solid fa-arrow-right text-[10px]';

        scrollTargetIntoView(step.element);
    };

    const showCompletionMessage = () => {
        isShowingDone = true;
        saveTourDone();
        clearElevatedTarget();

        stepBody.classList.add('hidden');
        stepFooter.classList.add('hidden');
        doneBody.classList.remove('hidden');
        doneFooter.classList.remove('hidden');

        if (iconEl) iconEl.className = 'fa-solid fa-circle-check text-sm';
        if (counterEl) counterEl.textContent = 'Selesai';
        if (progressEl) progressEl.style.width = '100%';

        setSmoothMode(true);
        requestAnimationFrame(() => {
            setFullDimOverlay();
            centerTooltip();
        });
    };

    const closeTour = (markCompleted = true) => {
        if (markCompleted) saveTourDone();
        clearElevatedTarget();
        document.body.classList.remove('spotlight-tour-active');
        isTourOpen = false;
        isShowingDone = false;
        if (settleRafId) {
            cancelAnimationFrame(settleRafId);
            settleRafId = null;
        }
        root.classList.add('hidden');
        ringEl.classList.add('hidden');
    };

    const startTour = () => {
        if (isTourDone()) return;

        document.body.classList.add('spotlight-tour-active');
        activeSteps = buildActiveSteps();
        if (!activeSteps.length) {
            document.body.classList.remove('spotlight-tour-active');
            return;
        }

        currentIndex = 0;
        isTourOpen = true;
        isShowingDone = false;
        root.classList.remove('hidden');

        renderCurrentStep();
    };

    // ---- Event Listeners ----
    skipBtn?.addEventListener('click', () => closeTour(true));
    doneCloseBtn?.addEventListener('click', () => closeTour(true));

    prevBtn?.addEventListener('click', () => {
        if (currentIndex > 0) {
            currentIndex--;
            renderCurrentStep();
        }
    });

    nextBtn?.addEventListener('click', () => {
        if (currentIndex < activeSteps.length - 1) {
            currentIndex++;
            renderCurrentStep();
        } else {
            showCompletionMessage();
        }
    });

    const onViewportChange = () => {
        if (!isTourOpen) return;
        setSmoothMode(false);
        updateSpotlightGeometry();
    };
    window.addEventListener('scroll', onViewportChange, { passive: true });
    window.addEventListener('resize', onViewportChange, { passive: true });

    document.addEventListener('keydown', (e) => {
        if (!isTourOpen) return;
        if (e.key === 'Escape') {
            closeTour(true);
        } else if (!isShowingDone && e.key === 'ArrowRight') {
            nextBtn?.click();
        } else if (!isShowingDone && e.key === 'ArrowLeft' && currentIndex > 0) {
            prevBtn?.click();
        }
    });

    // ---- Auto-Start Saat Pertama Kali Membuka Halaman ----
    const launchWithDelay = () => {
        setTimeout(() => startTour(), 450);
    };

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
            window.addEventListener('mallusetasi:onboarding-completed', launchWithDelay, { once: true });
            return;
        }
    }

    launchWithDelay();
});
</script>
@endunless
