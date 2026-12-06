{{-- 
    Loading Screen & Overlay Interaktif Modern & Elegan - Kecamatan Mallusetasi
    
    Fitur:
    1. Otomatis aktif saat form dengan class 'form-loading' atau atribut 'data-loading' di-submit.
    2. Dapat dipanggil manual via JavaScript:
       - window.showLoadingScreen('Memproses Dokumen Tanda Tangan Elektronik (TTE)...', 'Sistem sedang men-generate berkas PDF resmi')
       - window.hideLoadingScreen()
    3. Mencegah klik ganda (double-submit) dan memberi umpan balik visual kedinasan yang memukau.
--}}

<div 
    x-data="{
        show: false,
        title: 'Sedang Memproses...',
        message: 'Mohon tunggu sejenak, sistem sedang memproses permintaan data Anda.',
        start(detail) {
            this.title = (detail && detail.title) ? detail.title : 'Sedang Memproses...';
            this.message = (detail && detail.message) ? detail.message : 'Mohon tunggu sejenak, sistem sedang memproses permintaan data Anda.';
            this.show = true;
        },
        stop() {
            this.show = false;
        }
    }"
    @show-loading-screen.window="start($event.detail)"
    @hide-loading-screen.window="stop()"
    x-cloak
>
    <!-- Fullscreen Backdrop Overlay dengan Depth Blur -->
    <div 
        x-show="show" 
        x-transition:enter="transition cubic-bezier(0.16, 1, 0.3, 1) duration-400"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-250"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-[9999] bg-[#07101E]/80 backdrop-blur-xl flex items-center justify-center p-6 select-none"
    >
        <!-- Floating Glassmorphism Dialog Card -->
        <div 
            x-show="show" 
            x-transition:enter="transition cubic-bezier(0.16, 1, 0.3, 1) duration-400"
            x-transition:enter-start="opacity-0 scale-90 translate-y-6"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-90 translate-y-6"
            class="relative w-full max-w-sm rounded-[32px] bg-white/95 dark:bg-slate-900/95 border border-white/60 dark:border-slate-800 shadow-2xl p-8 sm:p-9 text-center space-y-6 overflow-hidden"
        >
            <!-- Ambient Glow Effects -->
            <div class="absolute -top-16 -left-16 w-40 h-40 bg-blue-500/25 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-16 -right-16 w-40 h-40 bg-indigo-500/25 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Dynamic Radar Animated Graphic -->
            <div class="relative flex items-center justify-center">
                <!-- Outer Pulse Ping -->
                <div class="w-24 h-24 rounded-full bg-blue-500/10 animate-ping opacity-60 absolute"></div>
                
                <!-- Inner Track Ring -->
                <div class="w-20 h-20 rounded-full border-4 border-slate-100 dark:border-slate-800 absolute"></div>
                
                <!-- Spinning Conic Gradient Spinner -->
                <div class="w-20 h-20 rounded-full border-4 border-transparent border-t-blue-600 border-r-indigo-500 animate-spin"></div>
                
                <!-- Center Logo/Icon Badge -->
                <div class="absolute w-11 h-11 rounded-2xl bg-gradient-to-tr from-[#0B1727] to-[#1C355E] text-white flex items-center justify-center shadow-lg border border-white/20">
                    <img src="{{ asset('images/logo-barru.png') }}" alt="Barru" class="w-7 h-7 object-contain drop-shadow" onerror="this.src='{{ asset('favicon.png') }}'">
                </div>
            </div>

            <!-- Text Content -->
            <div class="space-y-2 relative z-10">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-blue-500/10 text-blue-600 border border-blue-500/20">
                    <i class="fa-solid fa-server text-[10px]"></i>
                    <span>SISTEM KEDINASAN</span>
                </div>
                <h4 class="text-base sm:text-lg font-black text-slate-900 dark:text-white tracking-tight" x-text="title"></h4>
                <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed font-medium" x-text="message"></p>
            </div>

            <!-- Shimmering Progress Indicator -->
            <div class="w-full bg-slate-100 dark:bg-slate-800 h-1 rounded-full overflow-hidden relative">
                <div class="w-1/2 h-full bg-gradient-to-r from-blue-600 to-indigo-600 rounded-full animate-[pulse_1.5s_ease-in-out_infinite]"></div>
            </div>
        </div>
    </div>
</div>

<script>
    /**
     * Helpers Global untuk mengontrol Loading Screen dari JavaScript manapun
     */
    window.showLoadingScreen = function(title, message) {
        window.dispatchEvent(new CustomEvent('show-loading-screen', {
            detail: {
                title: title || 'Sedang Memproses...',
                message: message || 'Mohon tunggu sejenak, sistem sedang memproses permintaan data Anda.'
            }
        }));
    };

    window.hideLoadingScreen = function() {
        window.dispatchEvent(new CustomEvent('hide-loading-screen'));
    };

    // Otomatis aktifkan loading screen saat form yang memiliki class 'form-loading' di-submit
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('form.form-loading, form[data-loading]').forEach(function(form) {
            form.addEventListener('submit', function(e) {
                // Jangan picu jika form invalid menurut validasi HTML5
                if (!form.checkValidity()) return;
                
                const customMsg = form.getAttribute('data-loading-message') || 'Sedang menyimpan data formulir ke dalam sistem...';
                const customTitle = form.getAttribute('data-loading-title') || 'Menyimpan Perubahan...';
                window.showLoadingScreen(customTitle, customMsg);
            });
        });
    });
</script>
