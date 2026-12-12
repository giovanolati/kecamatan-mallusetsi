{{-- Interactive Spotlight Guided Tour (Website Publik & Panel Admin) --}}
@php
    $tourRoute = request()->route()?->getName() ?: trim((string) request()->path(), '/');
    $isAdminArea = request()->is('admin') || request()->is('admin/*');
    $isCreateOrEditRoute = str_ends_with($tourRoute, '.create') || str_ends_with($tourRoute, '.edit');
    $isLoggedInCitizen = auth()->check() && ! $isAdminArea;
    $citizenVerifyStatus = $isLoggedInCitizen ? (string) (auth()->user()?->masyarakat?->status_verifikasi ?? '') : '';
    $isCitizenVerified = $citizenVerifyStatus === 'terverifikasi';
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
            'key' => 'public_home_v2',
            'area' => 'Website Publik',
            'menu' => 'Beranda',
            'steps' => [
                ['target' => '#nav_menu_beranda', 'icon' => 'fa-house', 'title' => 'Menu Beranda', 'desc' => 'Menampilkan ringkasan informasi utama Kecamatan Mallusetasi, sorotan berita, jadwal loket, prakiraan cuaca, dan layanan cepat warga.'],
                ['target' => '#nav_menu_profil', 'icon' => 'fa-landmark', 'title' => 'Menu Profil Kecamatan', 'desc' => 'Berisi visi misi, sejarah kecamatan, bagan struktur organisasi & daftar pejabat, peta wilayah 3 kelurahan & 5 desa, data kependudukan, serta FAQ.'],
                ['target' => '#nav_menu_berita', 'icon' => 'fa-newspaper', 'title' => 'Menu Berita & Pengumuman', 'desc' => 'Menyajikan kabar kegiatan pemerintahan terbaru, agenda pembangunan, dan pengumuman resmi Kecamatan Mallusetasi.'],
                ['target' => '#nav_menu_pariwisata', 'icon' => 'fa-umbrella-beach', 'title' => 'Menu Pariwisata', 'desc' => 'Jelajahi katalog destinasi wisata unggulan Kecamatan Mallusetasi lengkap dengan foto, jam buka, fasilitas, dan rute peta.'],
                ['target' => '#nav_menu_surat', 'icon' => 'fa-file-signature', 'title' => 'Menu Surat Online', 'desc' => 'Ajukan permohonan surat (Rekomendasi Nikah & Izin Fasilitas Umum) secara daring dengan Tanda Tangan Elektronik (TTE) serta lacak statusnya.'],
                ['target' => '#nav_menu_pengaduan', 'icon' => 'fa-bullhorn', 'title' => 'Menu Pengaduan Masyarakat', 'desc' => 'Sampaikan keluhan layanan atau laporan fasilitas umum disertai foto bukti, lalu pantau tindak lanjutnya menggunakan Nomor Tiket.'],
                ['target' => '#nav_menu_wilayah', 'icon' => 'fa-globe', 'title' => 'Menu Kelurahan & Desa', 'desc' => 'Arahkan atau klik untuk membuka daftar tautan resmi website 3 Kelurahan dan 5 Desa se-Kecamatan Mallusetasi.'],
                ['target' => '#nav_theme_toggle_desktop, #nav_theme_toggle_mobile', 'icon' => 'fa-circle-half-stroke', 'title' => 'Tombol Mode Terang / Gelap', 'desc' => 'Klik ikon bulan atau matahari ini kapan saja untuk mengganti tampilan seluruh halaman warga antara Mode Terang (Light) dan Mode Gelap (Dark).'],
                ['target' => '#nav_mobile_menu_btn', 'icon' => 'fa-bars', 'title' => 'Tombol Menu Utama (Mobile)', 'desc' => 'Ketuk ikon garis tiga ini untuk membuka seluruh menu website (Beranda, Profil, Berita, Pariwisata, Surat Online, Pengaduan, Kelurahan & Desa) serta tombol Masuk, Daftar, atau Pengaturan Akun Anda.'],
                ['target' => '#nav_btn_login', 'icon' => 'fa-right-to-bracket', 'title' => 'Tombol Masuk Akun', 'desc' => 'Klik untuk masuk ke akun warga menggunakan email/NIK/username atau akun Google Anda guna mengajukan surat dan memantau riwayat layanan.'],
                ['target' => '#nav_btn_register', 'icon' => 'fa-user-plus', 'title' => 'Tombol Daftar Akun Warga', 'desc' => 'Belum memiliki akun? Klik tombol Daftar untuk membuat akun warga baru agar dapat mengakses layanan surat online resmi kecamatan.'],
                ['target' => '#nav_btn_history', 'icon' => 'fa-clock-rotate-left', 'title' => 'Tombol Riwayat Layanan', 'desc' => 'Pintasan cepat untuk melihat seluruh riwayat permohonan surat dan laporan pengaduan Anda beserta status terbarunya.'],
                ['target' => '#nav_btn_account', 'icon' => 'fa-user-gear', 'title' => 'Tombol Menu Akun Saya', 'desc' => 'Klik untuk membuka Profil Akun Saya (termasuk penghubungan Google Drive), Riwayat Permohonan, Ubah Kata Sandi, atau Keluar (Log Out).'],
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
        $tourRoute === 'services.edit' => [
            'key' => 'public_services_edit',
            'area' => 'Website Publik',
            'menu' => 'Perbaikan Berkas Surat',
            'steps' => [
                ['target' => '@formcard', 'icon' => 'fa-pen-to-square', 'title' => 'Perbaiki Data & Berkas Permohonan', 'desc' => 'Sesuaikan data atau unggah ulang lampiran berkas sesuai catatan perbaikan dari petugas kecamatan, lalu kirim kembali untuk diverifikasi ulang.'],
            ],
        ],
        str_starts_with($tourRoute, 'services.') && ! $isLoggedInCitizen => [
            'key' => 'public_services_guest_v2',
            'area' => 'Mode Tamu',
            'menu' => 'Pelayanan Surat Mandiri',
            'steps' => [
                ['target' => '#service_auth_status_banner', 'icon' => 'fa-user-lock', 'title' => 'Wajib Masuk atau Daftar Akun Warga', 'desc' => 'Pengajuan surat resmi ber-TTE Camat wajib menggunakan akun warga terverifikasi. Klik Masuk Akun jika sudah memiliki akun, atau Daftar Akun lalu lengkapi NIK & foto KTP di Profil Pribadi terlebih dahulu.'],
                ['target' => '#service_type_section', 'icon' => 'fa-list-check', 'title' => 'Input: Pilih Jenis Layanan Surat', 'desc' => 'Pilih jenis surat yang akan diajukan: Rekomendasi Nikah (pengantar KUA) atau Izin Penggunaan Fasilitas Umum (lapangan, aula, dll.). Kolom input di bawah akan berubah otomatis sesuai pilihan.'],
                ['target' => '@field:#applicant_name_nikah, @field:#applicant_name_fasilitas', 'icon' => 'fa-user', 'title' => 'Input: Nama Lengkap Pemohon', 'desc' => 'Diisi nama lengkap sesuai KTP (huruf). Setelah Anda login, kolom ini otomatis terisi dari profil warga dan tetap dapat diedit bila dibutuhkan.'],
                ['target' => '@field:#birth_place', 'icon' => 'fa-location-dot', 'title' => 'Input: Tempat Lahir', 'desc' => 'Diisi nama kota atau kabupaten tempat lahir pemohon sesuai KTP (contoh: Palanro / Barru). Otomatis terisi dari profil setelah login.'],
                ['target' => '@field:#birth_date', 'icon' => 'fa-calendar-days', 'title' => 'Input: Tanggal Lahir', 'desc' => 'Pilih tanggal, bulan, dan tahun lahir pemohon sesuai KTP. Data ini otomatis sinkron dengan profil akun warga setelah Anda masuk.'],
                ['target' => '@field:#religion', 'icon' => 'fa-book-open', 'title' => 'Input: Agama', 'desc' => 'Pilih agama pemohon sesuai data kependudukan (Islam, Kristen Protestan, Katolik, Hindu, Buddha, atau Khonghucu).'],
                ['target' => '@field:#job', 'icon' => 'fa-briefcase', 'title' => 'Input: Pekerjaan', 'desc' => 'Tuliskan pekerjaan pemohon saat ini sesuai KTP (contoh: Wiraswasta, PNS, Petani, Pelajar/Mahasiswa, atau Ibu Rumah Tangga).'],
                ['target' => '@field:#village_id_nikah, @field:#village_id_fasilitas', 'icon' => 'fa-map-pin', 'title' => 'Input: Asal Kelurahan / Desa', 'desc' => 'Pilih asal domisili pemohon dari 3 Kelurahan (Palanro, Mallawa, Bojo Baru) atau 5 Desa (Cilellang, Nepo, Bojo, Kupa, Manuba) di Kecamatan Mallusetasi.'],
                ['target' => '@field:#address_nikah', 'icon' => 'fa-house', 'title' => 'Input: Alamat Lengkap', 'desc' => 'Ketik alamat tempat tinggal saat ini secara singkat dan jelas (nama jalan, RT/RW, dusun atau lingkungan).'],
                ['target' => '@field:#marriage_location', 'icon' => 'fa-heart', 'title' => 'Input: Tempat Lokasi Pernikahan', 'desc' => 'Isikan rencana lokasi pelaksanaan akad nikah (contoh: KUA Mallusetasi atau kediaman mempelai di Kelurahan Palanro).'],
                ['target' => '@field:#facility_type', 'icon' => 'fa-building', 'title' => 'Input: Jenis Fasilitas Diminta', 'desc' => 'Tuliskan nama fasilitas umum yang ingin digunakan (contoh: Lapangan Sepak Bola Palanro atau Aula Kantor Camat).'],
                ['target' => '@field:#usage_date', 'icon' => 'fa-calendar-days', 'title' => 'Input: Tanggal Penggunaan', 'desc' => 'Pilih tanggal pelaksanaan kegiatan penggunaan fasilitas umum.'],
                ['target' => '@field:#usage_time', 'icon' => 'fa-clock', 'title' => 'Input: Waktu Penggunaan', 'desc' => 'Tentukan jam mulai kegiatan penggunaan fasilitas umum.'],
                ['target' => '@field:#facility_location', 'icon' => 'fa-location-dot', 'title' => 'Input: Tempat Fasilitas', 'desc' => 'Tuliskan lokasi lengkap fasilitas umum yang dimohonkan.'],
                ['target' => '@field:#purpose_description', 'icon' => 'fa-align-left', 'title' => 'Input: Uraian Keperluan Penggunaan', 'desc' => 'Jelaskan maksud kegiatan, penyelenggara, serta perkiraan jumlah peserta.'],
                ['target' => '#service_phone_section', 'icon' => 'fa-brands fa-whatsapp', 'title' => 'Input: Nomor WhatsApp Aktif', 'desc' => 'Masukkan nomor WhatsApp aktif (angka saja, contoh: 0812xxxxxxxx) untuk menerima notifikasi progres surat dan tautan unduh PDF selesai.'],
                ['target' => '#service_attachment_section', 'icon' => 'fa-cloud-arrow-up', 'title' => 'Input: Unggah Berkas Persyaratan', 'desc' => 'Siapkan file JPG, PNG, atau PDF (maks. 5 MB) seperti foto KTP atau surat pengantar. Setelah login, unggah berkas otomatis wajib jika Nama Lengkap atau Nomor WhatsApp diubah dari profil.'],
                ['target' => '#service_submit_section', 'icon' => 'fa-right-to-bracket', 'title' => 'Tombol Masuk untuk Mengajukan', 'desc' => 'Karena Anda belum login, tombol di bagian bawah ini akan membawa Anda ke halaman Masuk Akun terlebih dahulu sebelum dapat mengirim permohonan.'],
                ['target' => '@cardof:main a[href*="/lacak"]', 'icon' => 'fa-magnifying-glass', 'title' => 'Lacak Surat Tanpa Perlu Login', 'desc' => 'Jika sudah memiliki Kode Tracking dari pengajuan sebelumnya, Anda tetap dapat mengecek status surat langsung dari kartu ini.'],
            ],
        ],
        str_starts_with($tourRoute, 'services.') && $isLoggedInCitizen => [
            'key' => 'public_services_auth_v2',
            'area' => 'Akun Warga',
            'menu' => 'Pelayanan Surat Mandiri',
            'steps' => [
                [
                    'target' => '#service_auth_status_banner',
                    'icon' => $isCitizenVerified ? 'fa-circle-check' : 'fa-id-card',
                    'title' => $isCitizenVerified ? 'Status Akun Terverifikasi (Siap Ajukan)' : 'Periksa Status Verifikasi Akun Anda',
                    'desc' => $isCitizenVerified
                        ? 'Akun dan NIK Anda telah divalidasi admin! Data identitas, domisili, dan WhatsApp dari profil sudah terisi otomatis pada input formulir di bawah.'
                        : 'Pastikan data Profil Pribadi & foto KTP sudah lengkap dan tervalidasi admin. Jika belum lengkap atau perlu perbaikan, klik tombol menuju Profil Pribadi pada kotak ini terlebih dahulu.',
                ],
                ['target' => '#service_type_section', 'icon' => 'fa-file-signature', 'title' => 'Input: Pilih Jenis Layanan Surat', 'desc' => 'Pilih Rekomendasi Nikah (pengantar KUA) atau Izin Penggunaan Fasilitas Umum. Input formulir di bawah akan menyesuaikan jenis layanan yang Anda pilih.'],
                ['target' => '@field:#applicant_name_nikah, @field:#applicant_name_fasilitas', 'icon' => 'fa-user', 'title' => 'Input: Nama Lengkap Pemohon', 'desc' => 'Sudah terisi otomatis dari profil akun Anda. Kolom ini tetap dapat diedit bila mengurus atas nama orang lain — namun bila diubah, unggah berkas persyaratan otomatis menjadi wajib.'],
                ['target' => '@field:#birth_place', 'icon' => 'fa-location-dot', 'title' => 'Input: Tempat Lahir', 'desc' => 'Periksa atau isi tempat lahir pemohon sesuai KTP (contoh: Palanro / Barru).'],
                ['target' => '@field:#birth_date', 'icon' => 'fa-calendar-days', 'title' => 'Input: Tanggal Lahir', 'desc' => 'Periksa atau pilih tanggal lahir pemohon sesuai KTP melalui pemilih tanggal ini.'],
                ['target' => '@field:#religion', 'icon' => 'fa-book-open', 'title' => 'Input: Agama', 'desc' => 'Pilih agama pemohon yang sesuai dengan data identitas KTP.'],
                ['target' => '@field:#job', 'icon' => 'fa-briefcase', 'title' => 'Input: Pekerjaan', 'desc' => 'Isi atau perbarui pekerjaan pemohon sesuai KTP (contoh: Wiraswasta, PNS, Petani, Mahasiswa).'],
                ['target' => '@field:#village_id_nikah, @field:#village_id_fasilitas', 'icon' => 'fa-map-pin', 'title' => 'Input: Asal Kelurahan / Desa', 'desc' => 'Sudah terisi sesuai domisili profil Anda (3 Kelurahan / 5 Desa di Kecamatan Mallusetasi). Pastikan kelurahan/desa sudah benar.'],
                ['target' => '@field:#address_nikah', 'icon' => 'fa-house', 'title' => 'Input: Alamat Lengkap', 'desc' => 'Periksa atau lengkapi alamat domisili saat ini (nama jalan, RT/RW, dusun/lingkungan).'],
                ['target' => '@field:#marriage_location', 'icon' => 'fa-heart', 'title' => 'Input: Tempat Lokasi Pernikahan', 'desc' => 'Wajib diisi dengan tempat pelaksanaan pernikahan yang dituju (contoh: KUA Mallusetasi / Kediaman Mempelai di Kelurahan Palanro).'],
                ['target' => '@field:#facility_type', 'icon' => 'fa-building', 'title' => 'Input: Jenis Fasilitas Diminta', 'desc' => 'Tuliskan fasilitas umum yang akan dipakai (contoh: Lapangan Sepak Bola Palanro / Aula Kantor Camat).'],
                ['target' => '@field:#usage_date', 'icon' => 'fa-calendar-days', 'title' => 'Input: Hari / Tanggal Penggunaan', 'desc' => 'Pilih tanggal pelaksanaan kegiatan penggunaan fasilitas umum.'],
                ['target' => '@field:#usage_time', 'icon' => 'fa-clock', 'title' => 'Input: Waktu Penggunaan', 'desc' => 'Isikan jam pelaksanaan penggunaan fasilitas umum.'],
                ['target' => '@field:#facility_location', 'icon' => 'fa-location-dot', 'title' => 'Input: Tempat Fasilitas', 'desc' => 'Isikan alamat atau nama tempat fasilitas yang dimohonkan.'],
                ['target' => '@field:#purpose_description', 'icon' => 'fa-align-left', 'title' => 'Input: Uraian Keperluan Penggunaan', 'desc' => 'Jelaskan maksud, tujuan kegiatan, serta perkiraan jumlah peserta.'],
                ['target' => '#service_phone_section', 'icon' => 'fa-brands fa-whatsapp', 'title' => 'Input: Nomor WhatsApp Aktif', 'desc' => 'Otomatis terisi dari profil Anda. Jika diganti ke nomor lain, notifikasi status & tautan PDF wajib dikirim ke nomor ini (mengabaikan pengaturan WA profil) dan unggah berkas menjadi wajib.'],
                ['target' => '#service_attachment_section', 'icon' => 'fa-cloud-arrow-up', 'title' => 'Input: Unggah Berkas Persyaratan', 'desc' => 'Pilih atau tarik file JPG, PNG, atau PDF (maks. 5 MB) seperti foto KTP / surat pengantar. Bersifat opsional bila memakai Nama & WhatsApp profil, namun otomatis WAJIB bila Nama atau WhatsApp diubah.'],
                ['target' => '#service_submit_section', 'icon' => 'fa-paper-plane', 'title' => 'Tombol Kirim Permohonan Surat', 'desc' => 'Periksa kembali semua input lalu tekan tombol ini untuk mengirim permohonan. Anda akan memperoleh Kode Tracking dan riwayatnya otomatis tersimpan di akun Anda.'],
                ['target' => '@cardof:main a[href*="/lacak"]', 'icon' => 'fa-magnifying-glass', 'title' => 'Lacak Status & Unduh PDF TTE', 'desc' => 'Buka halaman Lacak Surat dari kartu ini atau melalui menu Akun → Riwayat untuk memantau verifikasi dan mengunduh PDF ber-TTE Camat.'],
            ],
        ],
        str_starts_with($tourRoute, 'complaints.') && ! $isLoggedInCitizen => [
            'key' => 'public_complaints_guest_v2',
            'area' => 'Mode Tamu',
            'menu' => 'Pengaduan Masyarakat',
            'steps' => [
                ['target' => '@field:#sender_name', 'icon' => 'fa-user', 'title' => 'Input: Nama Lengkap Pelapor (Mode Tamu)', 'desc' => 'Karena Anda belum login, ketikkan Nama Lengkap Anda sesuai identitas secara manual. (Tips: jika masuk akun warga, kolom ini terisi otomatis dan riwayat tersimpan di akun.)'],
                ['target' => '@field:#phone', 'icon' => 'fa-brands fa-whatsapp', 'title' => 'Input: Nomor WhatsApp Pelapor', 'desc' => 'Masukkan nomor WhatsApp aktif Anda (hanya angka, contoh: 0812xxxxxxxx) agar petugas kecamatan dapat mengirimkan perkembangan dan tanggapan laporan.'],
                ['target' => '@field:#village_id', 'icon' => 'fa-map-pin', 'title' => 'Input: Desa / Kelurahan', 'desc' => 'Pilih asal atau wilayah lokasi laporan dari 3 Kelurahan (Palanro, Mallawa, Bojo Baru) atau 5 Desa (Cilellang, Nepo, Bojo, Kupa, Manuba).'],
                ['target' => '@field:#category', 'icon' => 'fa-tags', 'title' => 'Input: Kategori Pengaduan', 'desc' => 'Pilih kategori laporan yang paling sesuai (Infrastruktur, PJU, Kebersihan, Ketertiban, Pelayanan Publik, Bantuan Sosial, atau Lainnya). Kategori tertentu mewajibkan unggah foto bukti.'],
                ['target' => '@field:#location', 'icon' => 'fa-location-dot', 'title' => 'Input: Lokasi Kejadian', 'desc' => 'Tuliskan alamat atau patokan lokasi kejadian secara rinci (nama jalan, dusun, RT/RW, atau titik patokan sekitar) agar petugas mudah melakukan peninjauan lapangan.'],
                ['target' => '@field:#review_content', 'icon' => 'fa-align-left', 'title' => 'Input: Uraian Pengaduan', 'desc' => 'Jelaskan kronologi kejadian, waktu, kondisi lapangan, serta dampak yang dialami warga secara jelas dan objektif.'],
                ['target' => '#complaint_evidence_section', 'icon' => 'fa-cloud-arrow-up', 'title' => 'Input: Unggah Lampiran Bukti Pendukung', 'desc' => 'Klik atau tarik file foto/dokumen bukti (JPG, PNG, WEBP, atau PDF maks. 5 MB). WAJIB diisi untuk kategori Infrastruktur & Fasilitas Umum, PJU, Kebersihan & Lingkungan Hidup, serta Ketertiban & Keamanan Umum.'],
                ['target' => '#complaint_submit_section', 'icon' => 'fa-paper-plane', 'title' => 'Tombol Kirim Pengaduan', 'desc' => 'Pastikan seluruh kolom sudah lengkap lalu tekan Kirim Pengaduan. Catat Nomor Tiket (contoh: ADU-2026-001) yang muncul setelah berhasil terkirim.'],
                ['target' => '@getcard', 'icon' => 'fa-magnifying-glass', 'title' => 'Penting untuk Tamu: Cek Tanggapan via Nomor Tiket', 'desc' => 'Karena Anda melapor tanpa login, masukkan Nomor Tiket pada kartu ini kapan saja untuk mengecek status penanganan dan membaca jawaban resmi petugas kecamatan.'],
            ],
        ],
        str_starts_with($tourRoute, 'complaints.') && $isLoggedInCitizen => [
            'key' => 'public_complaints_auth_v2',
            'area' => 'Akun Warga',
            'menu' => 'Pengaduan Masyarakat',
            'steps' => [
                ['target' => '@field:#sender_name', 'icon' => 'fa-user-check', 'title' => 'Input: Nama Lengkap (Otomatis dari Akun)', 'desc' => 'Karena Anda sudah login, Nama Lengkap sudah terisi otomatis dari profil akun warga Anda. Periksa kembali kesesuaiannya sebelum melanjutkan.'],
                ['target' => '@field:#phone', 'icon' => 'fa-brands fa-whatsapp', 'title' => 'Input: Nomor WhatsApp (Otomatis dari Akun)', 'desc' => 'Nomor WhatsApp sudah terisi otomatis dari profil Anda untuk menerima notifikasi balasan petugas. Anda tetap dapat menyesuaikannya jika diperlukan.'],
                ['target' => '@field:#village_id', 'icon' => 'fa-map-pin', 'title' => 'Input: Desa / Kelurahan', 'desc' => 'Sudah terpilih otomatis sesuai domisili akun Anda. Anda dapat menggantinya apabila lokasi aduan berada di kelurahan atau desa lain di Kecamatan Mallusetasi.'],
                ['target' => '@field:#category', 'icon' => 'fa-tags', 'title' => 'Input: Kategori Pengaduan', 'desc' => 'Pilih kategori pengaduan yang sesuai (Infrastruktur, PJU, Kebersihan, Ketertiban, Pelayanan Publik, Bantuan Sosial, atau Lainnya).'],
                ['target' => '@field:#location', 'icon' => 'fa-location-dot', 'title' => 'Input: Lokasi Kejadian', 'desc' => 'Tuliskan alamat detail atau patokan titik kejadian (nama jalan, RT/RW, dusun/lingkungan) untuk mempermudah peninjauan lapangan.'],
                ['target' => '@field:#review_content', 'icon' => 'fa-align-left', 'title' => 'Input: Uraian Pengaduan', 'desc' => 'Uraikan kronologi, waktu kejadian, serta dampak yang dialami warga secara lengkap dan jelas.'],
                ['target' => '#complaint_evidence_section', 'icon' => 'fa-cloud-arrow-up', 'title' => 'Input: Unggah Lampiran Bukti Pendukung', 'desc' => 'Pilih atau tarik foto/berkas bukti (JPG, PNG, WEBP, atau PDF maks. 5 MB). Khusus kategori Infrastruktur & Fasilitas Umum, PJU, Kebersihan & Lingkungan, serta Ketertiban & Keamanan, unggah bukti bersifat WAJIB.'],
                ['target' => '#complaint_submit_section', 'icon' => 'fa-paper-plane', 'title' => 'Tombol Kirim Pengaduan', 'desc' => 'Klik Kirim Pengaduan untuk mengirim laporan ke petugas kecamatan. Aduan otomatis tercatat di menu Akun → Riwayat dan notifikasi tindak lanjut akan dikirim ke perangkat & WhatsApp Anda.'],
                ['target' => '@getcard', 'icon' => 'fa-magnifying-glass', 'title' => 'Pantau Cepat via Nomor Tiket', 'desc' => 'Selain lewat menu Akun → Riwayat, Anda juga dapat langsung mengecek status dan tanggapan resmi petugas dengan memasukkan Nomor Tiket di kartu ini.'],
            ],
        ],

        // ================= PENGATURAN AKUN WARGA =================
        $tourRoute === 'account.profile' => [
            'key' => 'account_profile_v2',
            'area' => 'Pengaturan Akun',
            'menu' => 'Profil Pribadi',
            'steps' => [
                ['target' => '#profile_photo_section', 'icon' => 'fa-camera', 'title' => 'Input: Foto Profil Akun', 'desc' => 'Klik Ubah Foto Profil untuk mengunggah foto wajah Anda (format JPG, PNG, atau WebP maks. 2 MB) lengkap dengan fitur potong gambar, atau klik Hapus Foto bila ingin menggantinya.'],
                [
                    'target' => '@field:main form input[name="nama"]',
                    'icon' => $isCitizenVerified ? 'fa-lock' : 'fa-user',
                    'title' => $isCitizenVerified ? 'Input: Nama Lengkap (Terkunci)' : 'Input: Nama Lengkap',
                    'desc' => $isCitizenVerified
                        ? 'Nama Lengkap Anda telah divalidasi admin dan dikunci secara sistem agar sesuai data KTP resmi. Hanya dapat diubah jika validasi akun dicabut oleh admin.'
                        : 'Isi Nama Lengkap sesuai KTP Anda (wajib diisi). Setelah akun divalidasi oleh admin kecamatan, kolom ini akan otomatis dikunci demi keamanan data layanan.',
                ],
                ['target' => '@field:main form input[name="username"]', 'icon' => 'fa-at', 'title' => 'Input: Username', 'desc' => 'Isi atau ubah username unik Anda yang digunakan untuk identitas akun di Portal Kecamatan Mallusetasi.'],
                ['target' => '@field:main form input[name="email"]', 'icon' => 'fa-envelope', 'title' => 'Input: Alamat Email', 'desc' => 'Masukkan alamat email aktif (wajib diisi) untuk menerima kode OTP perubahan kata sandi serta pemberitahuan resmi akun Anda.'],
                [
                    'target' => '@field:main form input[name="no_wa"]',
                    'icon' => $isCitizenVerified ? 'fa-lock' : 'fa-brands fa-whatsapp',
                    'title' => $isCitizenVerified ? 'Input: Nomor Telepon / WhatsApp (Terkunci)' : 'Input: Nomor Telepon / WhatsApp',
                    'desc' => $isCitizenVerified
                        ? 'Nomor WhatsApp profil telah divalidasi oleh admin dan dikunci secara sistem untuk penerima notifikasi resmi status surat, pengaduan, serta OTP.'
                        : 'Masukkan nomor WhatsApp aktif (hanya angka, contoh: 0812xxxxxxxx) untuk menerima notifikasi status surat, pengaduan, dan kode OTP. Akan dikunci setelah akun divalidasi.',
                ],
                [
                    'target' => '@field:main form input[name="nik"]',
                    'icon' => $isCitizenVerified ? 'fa-lock' : 'fa-id-card',
                    'title' => $isCitizenVerified ? 'Input: NIK 16 Digit (Terkunci)' : 'Input: Nomor Induk Kependudukan (NIK)',
                    'desc' => $isCitizenVerified
                        ? 'NIK 16 digit Anda telah diverifikasi admin dan dikunci secara sistem untuk menjamin keabsahan pengajuan surat ber-TTE.'
                        : 'Masukkan tepat 16 digit angka NIK sesuai KTP Anda. NIK wajib diisi dengan benar agar akun dapat divalidasi admin dan disinkronkan ke layanan surat online.',
                ],
                ['target' => '@field:main form input[name="pekerjaan"]', 'icon' => 'fa-briefcase', 'title' => 'Input: Pekerjaan / Profesi', 'desc' => 'Tuliskan pekerjaan atau profesi Anda sesuai KTP (contoh: Wiraswasta, Pegawai Swasta, ASN, Petani, atau Mahasiswa).'],
                ['target' => '@field:main form select[name="desa"]', 'icon' => 'fa-map-pin', 'title' => 'Input: Kelurahan / Desa', 'desc' => 'Pilih kelurahan atau desa domisili Anda di wilayah Kecamatan Mallusetasi (3 Kelurahan atau 5 Desa).'],
                ['target' => '@field:main form input[name="rt"]', 'icon' => 'fa-hashtag', 'title' => 'Input: Nomor RT', 'desc' => 'Masukkan nomor RT domisili Anda (maksimal 3 digit angka, otomatis diformat seperti 001).'],
                ['target' => '@field:main form input[name="rw"]', 'icon' => 'fa-hashtag', 'title' => 'Input: Nomor RW', 'desc' => 'Masukkan nomor RW domisili Anda (maksimal 3 digit angka, otomatis diformat seperti 001).'],
                ['target' => '@field:main form textarea[name="alamat"]', 'icon' => 'fa-house', 'title' => 'Input: Alamat Lengkap Domisili', 'desc' => 'Tuliskan alamat domisili lengkap Anda saat ini (nama jalan, nomor rumah, lorong, atau dusun/lingkungan).'],
                ['target' => '#profile_ktp_section', 'icon' => 'fa-address-card', 'title' => 'Input: Unggah Foto KTP', 'desc' => 'Klik Pilih/Ganti Foto KTP dan unggah foto KTP yang jelas serta tidak buram (JPG, PNG, atau WebP maks. 3 MB) sebagai syarat wajib validasi akun warga oleh admin.'],
                ['target' => 'main form button[type="submit"]', 'icon' => 'fa-floppy-disk', 'title' => 'Tombol Simpan Perubahan', 'desc' => 'Setelah seluruh data dan foto KTP diperiksa benar, klik Simpan Perubahan agar profil Anda tersimpan dan siap digunakan pada layanan kecamatan.'],
                ['target' => '#profile_google_drive_section', 'icon' => 'fa-brands fa-google-drive', 'title' => 'Penghubungan Google Drive Otomatis', 'desc' => 'Hubungkan akun Google Drive Anda di kartu ini agar setiap surat yang telah selesai ditandatangani elektronik (TTE) oleh Camat otomatis tersimpan ke Google Drive Anda.'],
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
html.spotlight-scroll-locked,
body.spotlight-tour-active {
    overscroll-behavior: none !important;
    touch-action: none !important;
}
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
#spotlightOverlay {
    position: fixed;
    inset: 0;
    width: 100vw;
    height: 100lvh;
    min-height: 100vh;
    z-index: 100010 !important;
    background: rgba(3, 13, 27, 0.74);
    backdrop-filter: blur(3.5px);
    -webkit-backdrop-filter: blur(3.5px);
    pointer-events: auto;
    touch-action: none;
}
#spotlightFallbackSvg {
    position: fixed;
    inset: 0;
    width: 100vw;
    height: 100lvh;
    min-height: 100vh;
    z-index: 100010 !important;
    pointer-events: auto;
    touch-action: none;
}
#spotlightHighlightRing {
    position: fixed;
    z-index: 100015 !important;
    pointer-events: none;
    box-sizing: border-box;
    border-radius: 16px;
    border: 2px solid #38bdf8;
    animation: spotlightRingPulse 2.2s ease-in-out infinite;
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
{{-- 1. OVERLAY SPOTLIGHT SUDUT MELENGKUNG PRESISI (TANPA BOCOR SUDUT)     --}}
{{-- ===================================================================== --}}
<div id="spotlightTourRoot" class="hidden" aria-live="polite">
    <div id="spotlightOverlay" aria-hidden="true"></div>
    <svg id="spotlightFallbackSvg" class="hidden" aria-hidden="true">
        <path id="spotlightFallbackPath" fill="rgba(3, 13, 27, 0.76)" fill-rule="evenodd" d=""></path>
    </svg>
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
    const overlayEl = document.getElementById('spotlightOverlay');
    const fallbackSvg = document.getElementById('spotlightFallbackSvg');
    const fallbackPath = document.getElementById('spotlightFallbackPath');
    const ringEl = document.getElementById('spotlightHighlightRing');
    const tooltipEl = document.getElementById('spotlightTooltipCard');
    const arrowEl = document.getElementById('spotlightArrow');

    const supportsEvenOddPath = typeof CSS !== 'undefined'
        && typeof CSS.supports === 'function'
        && (
            CSS.supports('clip-path', 'path(evenodd, "M 0 0 H 10 V 10 H 0 Z")')
            || CSS.supports('-webkit-clip-path', 'path(evenodd, "M 0 0 H 10 V 10 H 0 Z")')
        );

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

    if (!supportsEvenOddPath && overlayEl && fallbackSvg) {
        overlayEl.classList.add('hidden');
        fallbackSvg.classList.remove('hidden');
    }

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
        if (token.startsWith('@field:')) {
            const innerSelector = token.slice(7).trim();
            try {
                const inp = document.querySelector(innerSelector);
                if (inp && isElementVisible(inp)) {
                    const wrap = inp.parentElement;
                    if (wrap && isElementVisible(wrap) && wrap.getBoundingClientRect().height < 260) {
                        return wrap;
                    }
                    return inp;
                }
            } catch (e) {}
            return null;
        }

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
    let isProgrammaticScroll = false;
    let lockedScrollY = 0;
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

    let morphRafId = null;
    let lastBox = null;

    const cancelMorph = () => {
        if (morphRafId) {
            cancelAnimationFrame(morphRafId);
            morphRafId = null;
        }
    };

    // Buat path SVG evenodd dengan 4 sudut melengkung presisi (atas-kiri, atas-kanan, bawah-kanan, bawah-kiri)
    const buildRoundedHolePath = (vw, vh, x, y, w, h, radius) => {
        const r = Math.max(0, Math.min(radius, w / 2, h / 2));
        if (r < 0.5) {
            return `M 0 0 H ${vw} V ${vh} H 0 Z M ${x} ${y} H ${x + w} V ${y + h} H ${x} Z`;
        }
        const x1 = x + r;
        const x2 = x + w - r;
        const y1 = y + r;
        const y2 = y + h - r;

        return [
            `M 0 0 H ${vw} V ${vh} H 0 Z`,
            `M ${x1} ${y}`,
            `H ${x2}`,
            `A ${r} ${r} 0 0 1 ${x + w} ${y1}`,
            `V ${y2}`,
            `A ${r} ${r} 0 0 1 ${x2} ${y + h}`,
            `H ${x1}`,
            `A ${r} ${r} 0 0 1 ${x} ${y2}`,
            `V ${y1}`,
            `A ${r} ${r} 0 0 1 ${x1} ${y}`,
            'Z',
        ].join(' ');
    };

    // Terapkan lubang overlay + ring biru secara atomik di frame yang sama agar 4 sudut selalu 100% rapat
    const paintSpotlightBox = (vw, fullH, box, isNavbar) => {
        const cutLeft = Math.round(box.x);
        const cutTop = Math.round(box.y);
        const cutW = Math.max(2, Math.round(box.w));
        const cutH = Math.max(2, Math.round(box.h));
        const cutRadius = Math.max(0, Math.round(Math.min(box.r, cutW / 2, cutH / 2)));

        const holeInset = isNavbar ? 0 : 1;
        const holeX = cutLeft + holeInset;
        const holeY = cutTop + holeInset;
        const holeW = Math.max(2, cutW - holeInset * 2);
        const holeH = Math.max(2, cutH - holeInset * 2);
        const holeR = Math.max(0, cutRadius - holeInset);
        const pathD = buildRoundedHolePath(vw, fullH, holeX, holeY, holeW, holeH, holeR);

        if (supportsEvenOddPath && overlayEl) {
            const clipVal = `path(evenodd, "${pathD}")`;
            overlayEl.style.clipPath = clipVal;
            overlayEl.style.webkitClipPath = clipVal;
        } else if (fallbackSvg && fallbackPath) {
            fallbackSvg.setAttribute('viewBox', `0 0 ${vw} ${fullH}`);
            fallbackPath.setAttribute('d', pathD);
        }

        ringEl.classList.remove('hidden');
        ringEl.style.borderRadius = cutRadius + 'px';
        ringEl.style.top = cutTop + 'px';
        ringEl.style.left = cutLeft + 'px';
        ringEl.style.width = cutW + 'px';
        ringEl.style.height = cutH + 'px';

        lastBox = { x: cutLeft, y: cutTop, w: cutW, h: cutH, r: cutRadius };
    };

    const setFullDimOverlay = () => {
        cancelMorph();
        lastBox = null;
        const vw = Math.max(window.innerWidth, document.documentElement.clientWidth || 0);
        const vh = Math.max(window.innerHeight, document.documentElement.clientHeight || 0);

        if (supportsEvenOddPath && overlayEl) {
            overlayEl.style.clipPath = 'none';
            overlayEl.style.webkitClipPath = 'none';
        } else if (fallbackSvg && fallbackPath) {
            fallbackSvg.setAttribute('viewBox', `0 0 ${vw} ${vh}`);
            fallbackPath.setAttribute('d', `M 0 0 H ${vw} V ${vh} H 0 Z`);
        }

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

    const computeConformalRadius = (el, rect, cutW, cutH, padAvg) => {
        const st = window.getComputedStyle(el);
        const rawRadius = parseFloat(st.borderTopLeftRadius || '0') || 0;

        // 1. Tombol melingkar penuh (mis. SiMallu Bot, tombol lonceng bulat)
        if (Math.abs(rect.width - rect.height) < 6 && rawRadius >= Math.min(rect.width, rect.height) * 0.45) {
            return Math.round(Math.min(cutW, cutH) / 2);
        }

        // 2. Elemen yang sudah punya border-radius (card rounded-3xl, input rounded-xl, tombol rounded-2xl)
        if (rawRadius >= 6) {
            return Math.round(Math.min(rawRadius + Math.round(padAvg * 0.45), 34, cutW / 2, cutH / 2));
        }

        // 3. Container wrapper tanpa border-radius (mis. grid 4 kartu ringkasan atau @field label+input)
        const firstChild = el.firstElementChild;
        if (firstChild) {
            const childRadius = parseFloat(window.getComputedStyle(firstChild).borderTopLeftRadius || '0') || 0;
            if (childRadius >= 18) {
                return Math.round(Math.min(childRadius + 4, 30, cutW / 2, cutH / 2));
            }
        }

        return Math.round(Math.min(16, cutW / 2, cutH / 2));
    };

    const updateSpotlightGeometry = (animateMorph = false) => {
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
        const fullH = Math.max(vh, document.documentElement.clientHeight || vh);
        const rect = el.getBoundingClientRect();

        const st = window.getComputedStyle(el);
        const elRawRadius = parseFloat(st.borderTopLeftRadius || '0') || 0;
        const isCircle = Math.abs(rect.width - rect.height) < 6 && elRawRadius >= Math.min(rect.width, rect.height) * 0.45;
        const isNavbar = el.tagName === 'NAV' || el.tagName === 'ASIDE';

        // Padding rapi dan seimbang di semua 4 sisi agar sudut tidak menempel pada teks/border elemen
        const padX = isNavbar ? 0 : (isCircle ? 6 : (vw < 640 ? 10 : 12));
        const padY = isNavbar ? 0 : (isCircle ? 6 : (vw < 640 ? 8 : 10));
        const edgeMargin = isNavbar ? 0 : 6;

        const cutLeft = Math.max(edgeMargin, Math.floor(rect.left - padX));
        const cutTop = Math.max(edgeMargin, Math.floor(rect.top - padY));
        const cutRight = Math.min(vw - edgeMargin, Math.ceil(rect.right + padX));
        const cutBottom = Math.min(vh - edgeMargin, Math.ceil(rect.bottom + padY));
        const cutW = Math.max(0, cutRight - cutLeft);
        const cutH = Math.max(0, cutBottom - cutTop);

        if (cutW < 10 || cutH < 10) {
            setFullDimOverlay();
            centerTooltip();
            return;
        }

        const cutRadius = isNavbar ? 0 : computeConformalRadius(el, rect, cutW, cutH, (padX + padY) / 2);
        const targetBox = { x: cutLeft, y: cutTop, w: cutW, h: cutH, r: cutRadius };

        cancelMorph();
        if (animateMorph && lastBox) {
            const fromBox = { ...lastBox };
            const startTime = performance.now();
            const duration = 220;
            const stepMorph = (now) => {
                if (!isTourOpen || isShowingDone) return;
                const t = Math.min(1, (now - startTime) / duration);
                const ease = 1 - Math.pow(1 - t, 3);
                paintSpotlightBox(vw, fullH, {
                    x: fromBox.x + (targetBox.x - fromBox.x) * ease,
                    y: fromBox.y + (targetBox.y - fromBox.y) * ease,
                    w: fromBox.w + (targetBox.w - fromBox.w) * ease,
                    h: fromBox.h + (targetBox.h - fromBox.h) * ease,
                    r: fromBox.r + (targetBox.r - fromBox.r) * ease,
                }, isNavbar);
                if (t < 1) {
                    morphRafId = requestAnimationFrame(stepMorph);
                } else {
                    morphRafId = null;
                }
            };
            morphRafId = requestAnimationFrame(stepMorph);
        } else {
            paintSpotlightBox(vw, fullH, targetBox, isNavbar);
        }

        // Hitung posisi tooltip adaptif (bawah -> atas -> kanan -> kiri -> dock bawah)
        const tipRect = tooltipEl.getBoundingClientRect();
        const tipW = tipRect.width || Math.min(390, vw - 24);
        const tipH = tipRect.height || 230;
        const margin = 12;
        const gap = 16;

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
        cancelMorph();
        isProgrammaticScroll = true;
        settleEndTime = performance.now() + durationMs;
        const tick = (now) => {
            if (!isTourOpen) {
                isProgrammaticScroll = false;
                return;
            }
            lockedScrollY = window.scrollY;
            updateSpotlightGeometry(false);
            if (now < settleEndTime) {
                settleRafId = requestAnimationFrame(tick);
            } else {
                settleRafId = null;
                isProgrammaticScroll = false;
                lockedScrollY = window.scrollY;
            }
        };
        settleRafId = requestAnimationFrame(tick);
    };

    const scrollTargetIntoView = (el) => {
        elevateActiveTarget(el);

        if (!el || isFixedOrSticky(el)) {
            isProgrammaticScroll = false;
            lockedScrollY = window.scrollY;
            requestAnimationFrame(() => updateSpotlightGeometry(true));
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

            isProgrammaticScroll = true;
            window.scrollTo({ top: Math.round(desiredTop), behavior: 'smooth' });
            startSettleTracking(560);
        } else {
            isProgrammaticScroll = false;
            lockedScrollY = window.scrollY;
            requestAnimationFrame(() => updateSpotlightGeometry(true));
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

        cancelMorph();
        requestAnimationFrame(() => {
            setFullDimOverlay();
            centerTooltip();
        });
    };

    const closeTour = (markCompleted = true) => {
        if (markCompleted) saveTourDone();
        cancelMorph();
        lastBox = null;
        isProgrammaticScroll = false;
        clearElevatedTarget();
        document.documentElement.classList.remove('spotlight-scroll-locked');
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

        document.documentElement.classList.add('spotlight-scroll-locked');
        document.body.classList.add('spotlight-tour-active');
        activeSteps = buildActiveSteps();
        if (!activeSteps.length) {
            document.documentElement.classList.remove('spotlight-scroll-locked');
            document.body.classList.remove('spotlight-tour-active');
            return;
        }

        lockedScrollY = window.scrollY;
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

    // Kunci seluruh scroll manual (wheel, trackpad, touch swipe, scrollbar) selama welcome tour aktif
    const blockManualScroll = (e) => {
        if (!isTourOpen) return;
        e.preventDefault();
        e.stopPropagation();
    };
    window.addEventListener('wheel', blockManualScroll, { passive: false, capture: true });
    window.addEventListener('touchmove', blockManualScroll, { passive: false, capture: true });

    const onScrollAttempt = () => {
        if (!isTourOpen) return;
        if (!isProgrammaticScroll && Math.abs(window.scrollY - lockedScrollY) > 1) {
            window.scrollTo({ top: lockedScrollY, behavior: 'instant' });
            return;
        }
        cancelMorph();
        updateSpotlightGeometry(false);
    };
    const onResizeViewport = () => {
        if (!isTourOpen) return;
        cancelMorph();
        updateSpotlightGeometry(false);
    };
    window.addEventListener('scroll', onScrollAttempt, { passive: true });
    window.addEventListener('resize', onResizeViewport, { passive: true });

    document.addEventListener('keydown', (e) => {
        if (!isTourOpen) return;
        if (['Space', ' ', 'PageUp', 'PageDown', 'Home', 'End', 'ArrowUp', 'ArrowDown'].includes(e.key)) {
            e.preventDefault();
            return;
        }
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
