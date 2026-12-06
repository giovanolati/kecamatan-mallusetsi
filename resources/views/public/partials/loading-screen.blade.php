{{-- 
    =============================================================================
    LOADING SCREEN FULLSCREEN REUSABLE - KECAMATAN MALLUSETASI (PUBLIC PORTAL)
    =============================================================================
    
    Fitur & Cara Pakai:
    1. Otomatis Saat Akses Halaman (Initial Preloader):
       - Otomatis aktif saat pengunjung pertama kali membuka / me-refresh halaman publik.
       - Menghilang secara halus (fade-out) seketika halaman selesai dimuat.

    2. Otomatis Saat Berpindah Halaman (Smart Link Navigation):
       - Seluruh tautan menu, tombol, dan card antar-halaman publik otomatis memicu
         loading screen fullscreen dengan pesan kontekstual (Profil, Pariwisata, Layanan, Berita, dll).
       - Untuk mengecualikan link tertentu: tambahkan atribut data-no-loading atau class="no-loading".

    3. Otomatis Saat Kirim Formulir (Form Submissions):
       - Form layanan surat, pengaduan warga, kontak narahubung, atau form dengan
         class="form-loading" / data-loading otomatis menampilkan status pengiriman.

    4. Pemanggilan Manual via JavaScript:
       - window.showPublicLoading('Judul...', 'Pesan detail...')
       - window.hidePublicLoading()
       - Alias kompatibel: window.showLoadingScreen(...) & window.hideLoadingScreen()

    5. Pemanggilan via Alpine.js:
       - $dispatch('show-public-loading', { title: '...', message: '...' })
       - $dispatch('hide-public-loading')
       - $dispatch('show-loading-screen', { title: '...', message: '...' })
       - $dispatch('hide-loading-screen')

    6. Komponen Blade Reusable:
       - <x-public-loading-screen />
--}}

<!-- ================= 1. INITIAL PAGE PRELOADER (Awal Muat Halaman) ================= -->
<div 
    id="public-initial-preloader" 
    class="fixed inset-0 z-[999999] bg-[#020713] flex items-center justify-center select-none overflow-hidden"
    style="transition: opacity 0.35s ease-out, visibility 0.35s ease-out;"
    aria-hidden="true"
>
    <!-- Ambient Aura Orbs -->
    <div class="absolute -top-32 -left-32 w-80 h-80 bg-blue-600/20 rounded-full blur-[100px] pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-80 h-80 bg-sky-500/20 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="relative flex flex-col items-center justify-center p-6 text-center space-y-5 max-w-xs z-10">
        <!-- Logo Barru dengan Animasi Radar -->
        <div class="relative flex items-center justify-center">
            <div class="w-24 h-24 rounded-full bg-sky-500/15 animate-ping opacity-75 absolute"></div>
            <div class="w-28 h-28 rounded-full border border-sky-400/20 animate-pulse absolute"></div>
            <div class="w-20 h-20 rounded-full border-2 border-transparent border-t-sky-400 border-r-blue-500 animate-spin"></div>
            <div class="absolute w-12 h-12 rounded-2xl bg-gradient-to-br from-[#0B1D3A] to-[#040C1A] text-white flex items-center justify-center shadow-xl border border-white/30 backdrop-blur-md">
                <img 
                    src="{{ asset('images/logo-barru.png') }}" 
                    alt="Lambang Kabupaten Barru" 
                    class="w-8 h-8 object-contain drop-shadow animate-pulse"
                    onerror="this.src='{{ asset('favicon.png') }}'"
                >
            </div>
        </div>

        <div class="pt-1">
            <div class="text-sm font-bold text-white tracking-tight drop-shadow-sm">
                Memuat Portal Kecamatan Mallusetasi....
            </div>
        </div>
    </div>
</div>

<!-- ================= 2. INTERACTIVE FULLSCREEN LOADING SCREEN (Dinamis / Reusable) ================= -->
<div 
    id="public-loading-screen"
    x-data="{
        show: false,
        title: 'Sedang Memproses...',
        message: 'Mohon tunggu sejenak, sistem sedang memproses permintaan data Anda secara aman.',
        safetyTimer: null,
        start(detail) {
            this.title = (detail && detail.title) ? detail.title : 'Sedang Memproses...';
            this.message = (detail && detail.message) ? detail.message : 'Mohon tunggu sejenak, sistem sedang memproses permintaan data Anda secara aman.';
            this.show = true;

            const duration = (detail && detail.timeout) ? detail.timeout : 12000;
            clearTimeout(this.safetyTimer);
            this.safetyTimer = setTimeout(() => {
                this.show = false;
            }, duration);
        },
        stop() {
            clearTimeout(this.safetyTimer);
            this.show = false;
        }
    }"
    @show-public-loading.window="start($event.detail)"
    @hide-public-loading.window="stop()"
    @show-loading-screen.window="start($event.detail)"
    @hide-loading-screen.window="stop()"
    @keydown.escape.window="stop()"
    x-cloak
    role="status"
    aria-live="polite"
    aria-label="Memuat data"
>
    <!-- Fullscreen Backdrop Blur Overlay -->
    <div 
        x-show="show" 
        x-transition:enter="transition cubic-bezier(0.16, 1, 0.3, 1) duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-[99999] bg-[#020713]/85 backdrop-blur-2xl flex items-center justify-center p-4 sm:p-6 select-none overflow-hidden"
    >
        <!-- Ambient Glowing Aura Orbs -->
        <div class="absolute -top-32 -left-32 w-80 h-80 bg-blue-600/20 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -right-32 w-80 h-80 bg-sky-500/20 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-indigo-500/10 rounded-full blur-[120px] pointer-events-none"></div>

        <!-- Floating Dialog Card -->
        <div 
            x-show="show" 
            x-transition:enter="transition cubic-bezier(0.16, 1, 0.3, 1) duration-350"
            x-transition:enter-start="opacity-0 scale-90 translate-y-6"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-90 translate-y-6"
            class="relative w-full max-w-sm sm:max-w-md rounded-[32px] bg-[#071325]/95 border border-white/20 shadow-2xl p-7 sm:p-9 text-center space-y-6 overflow-hidden backdrop-blur-3xl"
        >
            <!-- Top Sheen Glare Line -->
            <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-white/40 to-transparent pointer-events-none"></div>

            <!-- Central Radar & Animated Brand Emblem -->
            <div class="relative flex items-center justify-center pt-2">
                <div class="w-28 h-28 rounded-full bg-sky-500/15 animate-ping opacity-75 absolute"></div>
                <div class="w-32 h-32 rounded-full border border-sky-400/20 animate-pulse absolute"></div>
                <div class="w-24 h-24 rounded-full border-2 border-transparent border-t-sky-400 border-r-blue-500 animate-spin"></div>
                <div class="w-20 h-20 rounded-full border-2 border-dashed border-sky-300/40 animate-[spin_8s_linear_infinite] absolute"></div>
                
                <!-- Center Logo Container Badge -->
                <div class="absolute w-14 h-14 rounded-2xl bg-gradient-to-br from-[#0B1D3A] to-[#040C1A] text-white flex items-center justify-center shadow-xl border border-white/30 backdrop-blur-md">
                    <img 
                        src="{{ asset('images/logo-barru.png') }}" 
                        alt="Lambang Kabupaten Barru" 
                        class="w-9 h-9 object-contain drop-shadow-md animate-pulse"
                        onerror="this.src='{{ asset('favicon.png') }}'"
                    >
                </div>
            </div>

            <!-- Badge Header & Dynamic Texts -->
            <div class="space-y-2.5 relative z-10">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[10px] sm:text-[11px] font-extrabold uppercase tracking-widest bg-white/10 text-sky-200 border border-white/20 shadow-xs">
                    <i class="fa-solid fa-landmark text-sky-300 text-[10px]"></i>
                    <span>PORTAL KECAMATAN MALLUSETASI</span>
                </div>
                
                <!-- Dynamic Title -->
                <h3 class="text-lg sm:text-xl font-black text-white tracking-tight drop-shadow-sm" x-text="title">
                    Sedang Memproses...
                </h3>

                <!-- Dynamic Message -->
                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed font-normal max-w-xs mx-auto drop-shadow-xs" x-text="message">
                    Mohon tunggu sejenak, sistem sedang memproses permintaan data Anda secara aman.
                </p>
            </div>

            <!-- Shimmering Dynamic Progress Bar -->
            <div class="w-full bg-white/10 h-1.5 rounded-full overflow-hidden relative border border-white/10">
                <div class="h-full bg-gradient-to-r from-sky-400 via-blue-500 to-amber-300 rounded-full animate-[pulse_1.5s_ease-in-out_infinite] w-3/4 mx-auto"></div>
            </div>

            <!-- Footer Micro Reassurance Text -->
            <div class="pt-2 text-[11px] font-medium text-slate-400 flex items-center justify-center gap-2 border-t border-white/10">
                <i class="fa-solid fa-shield-halved text-emerald-400 text-[10px]"></i>
                <span>Pelayanan Publik Cepat, Aman &amp; Terintegrasi</span>
            </div>
        </div>
    </div>
</div>

<script>
    /**
     * Helper Global JavaScript untuk Loading Screen Publik Reusable
     */
    window.showPublicLoading = function(title, message, options) {
        window.dispatchEvent(new CustomEvent('show-public-loading', {
            detail: {
                title: title || 'Sedang Memproses...',
                message: message || 'Mohon tunggu sejenak, sistem sedang memproses permintaan data Anda secara aman.',
                timeout: (options && options.timeout) ? options.timeout : 12000
            }
        }));
    };

    window.hidePublicLoading = function() {
        window.dispatchEvent(new CustomEvent('hide-public-loading'));
    };

    // Alias kompatibel global
    window.showLoadingScreen = window.showPublicLoading;
    window.hideLoadingScreen = window.hidePublicLoading;

    // Helper untuk menghilangkan Initial Preloader
    window.dismissPublicPreloader = function() {
        const preloader = document.getElementById('public-initial-preloader');
        if (!preloader) return;
        preloader.style.opacity = '0';
        preloader.style.visibility = 'hidden';
        preloader.style.pointerEvents = 'none';
        setTimeout(function() {
            if (preloader && preloader.parentNode) {
                preloader.parentNode.removeChild(preloader);
            }
        }, 400);
    };

    // Otomatisasi Preloader & Pemicu Loading Navigasi Publik
    (function() {
        // 1. Tangani Initial Preloader saat halaman dimuat
        if (document.readyState === 'complete') {
            setTimeout(window.dismissPublicPreloader, 150);
        } else {
            window.addEventListener('load', function() {
                setTimeout(window.dismissPublicPreloader, 200);
            });
            // Batas maksimal 2.2 detik agar pengunjung tidak tertahan jika CDN luar lambat
            setTimeout(window.dismissPublicPreloader, 2200);
        }

        // 2. Tangani klik tautan internal navigasi antar-halaman (Navbar, Menu, Tombol, Card)
        document.addEventListener('click', function(e) {
            const link = e.target.closest('a');
            if (!link) return;

            // Abaikan link jika memiliki atribut data-no-loading atau kelas no-loading
            if (link.hasAttribute('data-no-loading') || link.classList.contains('no-loading')) {
                return;
            }

            // Abaikan jika klik dengan tombol tengah / modifier key (Ctrl, Cmd, Shift, Alt)
            if (e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) {
                return;
            }

            // Abaikan jika target="_blank" atau unduhan file
            if (link.target === '_blank' || link.hasAttribute('download')) {
                return;
            }

            const href = link.getAttribute('href');
            if (!href) return;

            // Abaikan anchor bookmark satu halaman (#), javascript, tel, mailto
            if (href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('tel:') || href.startsWith('mailto:')) {
                return;
            }

            // Periksa origin host apakah internal
            try {
                const targetUrl = new URL(link.href, window.location.origin);
                if (targetUrl.origin !== window.location.origin) {
                    return; // Link eksternal
                }

                // Jika hanya ganti hash pada URL yang sama persis, abaikan
                if (targetUrl.pathname === window.location.pathname && targetUrl.search === window.location.search && targetUrl.hash) {
                    return;
                }
            } catch (err) {
                return;
            }

            // Tentukan judul & pesan secara kontekstual berdasarkan destinasi
            let customTitle = link.getAttribute('data-loading-title');
            let customMsg = link.getAttribute('data-loading-message');

            if (!customTitle) {
                const path = (link.pathname || '').toLowerCase();
                if (path.includes('profil') || path.includes('profile')) {
                    customTitle = 'Memuat Profil Kecamatan...';
                    customMsg = customMsg || 'Menyiapkan data wilayah, visi-misi, dan struktur organisasi.';
                } else if (path.includes('layanan') || path.includes('services')) {
                    customTitle = 'Memuat Layanan Administrasi...';
                    customMsg = customMsg || 'Menyiapkan daftar permohonan surat & syarat kelengkapan berkas.';
                } else if (path.includes('pengaduan') || path.includes('complaints')) {
                    customTitle = 'Memuat Layanan Pengaduan...';
                    customMsg = customMsg || 'Menyiapkan formulir aspirasi warga dan pelacakan tiket aduan.';
                } else if (path.includes('pariwisata') || path.includes('tourism')) {
                    customTitle = 'Memuat Direktori Pariwisata...';
                    customMsg = customMsg || 'Menyiapkan destinasi wisata unggulan dan kalkulasi jarak lokasi.';
                } else if (path.includes('berita') || path.includes('news')) {
                    customTitle = 'Memuat Warta & Berita...';
                    customMsg = customMsg || 'Menyiapkan publikasi kegiatan dan pengumuman resmi kecamatan.';
                } else if (path === '/' || path === '') {
                    customTitle = 'Kembali ke Beranda Utama...';
                    customMsg = customMsg || 'Menyiapkan beranda portal resmi Kecamatan Mallusetasi.';
                } else {
                    customTitle = 'Menyiapkan Halaman...';
                    customMsg = customMsg || 'Mohon tunggu sejenak, halaman sedang dimuat.';
                }
            }

            window.showPublicLoading(customTitle, customMsg, { timeout: 8000 });
        }, true);

        // 3. Tangani klik pada elemen tombol manual dengan [data-loading]
        document.addEventListener('click', function(e) {
            const trigger = e.target.closest('[data-loading]');
            if (!trigger || trigger.tagName === 'A') return;

            if (trigger.tagName === 'BUTTON' && trigger.type === 'submit') {
                return; // ditangani oleh event submit form
            }

            const title = trigger.getAttribute('data-loading-title') || 'Menyiapkan Halaman...';
            const msg = trigger.getAttribute('data-loading-message') || 'Mohon tunggu sejenak, data sedang diproses.';
            window.showPublicLoading(title, msg, { timeout: 10000 });
        });

        // 4. Tangani submit form di portal publik
        document.addEventListener('submit', function(e) {
            if (e.defaultPrevented) return;
            const form = e.target;
            if (!form || !(form instanceof HTMLFormElement)) return;

            if (form.hasAttribute('data-no-loading') || form.classList.contains('no-loading')) {
                return;
            }

            const hasLoadingClass = form.classList.contains('form-loading');
            const hasLoadingAttr = form.hasAttribute('data-loading');
            const action = form.getAttribute('action') || '';
            const isCriticalPublicForm = action.includes('layanan') || 
                                         action.includes('pengaduan') || 
                                         action.includes('kontak') ||
                                         action.includes('services') ||
                                         action.includes('complaints') ||
                                         action.includes('contact');

            if (hasLoadingClass || hasLoadingAttr || isCriticalPublicForm) {
                if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
                    return;
                }

                let customTitle = form.getAttribute('data-loading-title');
                let customMsg = form.getAttribute('data-loading-message');

                if (!customTitle) {
                    if (action.includes('layanan') || action.includes('services')) {
                        customTitle = 'Mengirim Permohonan Surat...';
                        customMsg = customMsg || 'Dokumen persyaratan dan data Anda sedang diunggah dan diverifikasi ke sistem.';
                    } else if (action.includes('pengaduan') || action.includes('complaints')) {
                        customTitle = 'Mengirim Pengaduan Aspirasi...';
                        customMsg = customMsg || 'Pengaduan Anda sedang diteruskan ke pihak verifikator Kecamatan Mallusetasi.';
                    } else if (action.includes('kontak') || action.includes('contact')) {
                        customTitle = 'Mengirim Pesan...';
                        customMsg = customMsg || 'Pesan Anda sedang dikirimkan ke kontak pelayanan kantor camat.';
                    } else {
                        customTitle = 'Menyimpan Data...';
                        customMsg = customMsg || 'Mohon tunggu sejenak, data Anda sedang diproses oleh sistem.';
                    }
                }

                window.showPublicLoading(customTitle, customMsg, { timeout: 25000 });
            }
        }, true);

        // 5. Tangani tombol back / forward browser agar loading screen tidak tertinggal
        window.addEventListener('pageshow', function(event) {
            window.hidePublicLoading();
            window.dismissPublicPreloader();
        });
    })();
</script>
