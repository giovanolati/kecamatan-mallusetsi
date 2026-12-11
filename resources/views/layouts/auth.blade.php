<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Layanan Digital') - Kecamatan Mallusetasi</title>
    <meta name="description" content="@yield('meta_description', 'Portal autentikasi akun warga dan administrator Layanan Digital Kecamatan Mallusetasi, Kabupaten Barru.')">
    <meta name="keywords" content="@yield('meta_keywords', 'Login Kecamatan Mallusetasi, Akun Warga Mallusetasi, Layanan Digital Kabupaten Barru')">
    <meta name="robots" content="noindex, nofollow">

    <!-- Favicon Resmi -->
    @php $favVer = @filemtime(public_path('favicon/favicon.ico')) ?: '20261212'; @endphp
    <link rel="icon" type="image/png" href="{{ asset('favicon/favicon-96x96.png') }}?v={{ $favVer }}" sizes="96x96">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon/favicon.svg') }}?v={{ $favVer }}">
    <link rel="shortcut icon" href="{{ asset('favicon/favicon.ico') }}?v={{ $favVer }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-icon.png') }}?v={{ $favVer }}">
    <link rel="manifest" href="{{ asset('favicon/site.webmanifest') }}?v={{ $favVer }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- AOS (Animate On Scroll) CSS (Local first, CDN fallback) -->
    <link rel="stylesheet" href="{{ asset('vendor/aos/aos.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">

    <!-- Tailwind CSS (CDN fallback + Vite build) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            800: '#11294D',
                            900: '#0B2247',
                            950: '#071833',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        html {
            overflow-x: clip !important;
            overflow-x: hidden !important;
            width: 100% !important;
            max-width: 100% !important;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: clip !important;
            overflow-x: hidden !important;
            width: 100% !important;
            max-width: 100% !important;
            position: relative !important;
        }
        [x-cloak] { display: none !important; }

        /* Disable AOS Horizontal Off-Screen Bleed on Mobile */
        @media (max-width: 1024px) {
            [data-aos] {
                transform: none !important;
                opacity: 1 !important;
                transition-property: none !important;
            }
            [data-aos="fade-left"],
            [data-aos="fade-right"],
            [data-aos="fade-up"],
            [data-aos="fade-down"] {
                transform: none !important;
                opacity: 1 !important;
            }
        }
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear {
            display: none !important;
        }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased min-h-screen flex w-full max-w-full overflow-x-hidden relative">

    <div class="w-full min-h-screen flex flex-col lg:flex-row">

        <!-- ========================================== -->
        <!-- KOLOM KIRI: HERO & BRANDING (DEEP NAVY)    -->
        <!-- ========================================== -->
        <div class="relative w-full lg:w-5/12 xl:w-5/12 bg-[#0B2247] overflow-hidden flex flex-col justify-between p-8 sm:p-12 lg:p-16 text-white min-h-[480px] lg:min-h-screen">
            
            <!-- Lingkaran Dekoratif Latar Belakang (Circles) -->
            <div class="absolute -top-16 -right-24 w-[360px] h-[360px] rounded-full bg-[#163D73] pointer-events-none"></div>
            <div class="absolute -bottom-28 -left-20 w-[420px] h-[420px] rounded-full bg-[#122E57] pointer-events-none"></div>

            <!-- Bagian Atas: Tombol Kembali & Brand Badge -->
            <div class="relative z-10 space-y-6" data-aos="fade-down" data-aos-duration="700">
                <!-- Tombol Kembali -->
                <div>
                    <a href="{{ route('home') }}" 
                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 text-white hover:text-sky-200 text-xs font-bold tracking-wide transition-all duration-200 shadow-sm backdrop-blur-xs group"
                       title="Kembali">
                        <i class="fa-solid fa-arrow-left text-xs text-sky-400 group-hover:-translate-x-1 transition-transform duration-200"></i>
                        <span>Kembali</span>
                    </a>
                </div>

                <div class="flex items-center gap-3">
                    <img 
                        src="{{ asset('images/logo-barru.png') }}" 
                        alt="Logo Kabupaten Barru" 
                        class="h-12 w-auto object-contain drop-shadow"
                    >
                    <div>
                        <div class="text-[11px] font-extrabold uppercase tracking-widest text-slate-300">
                            KECAMATAN MALLUSETASI
                        </div>
                        <div class="text-[10px] text-sky-300 font-semibold">
                            Kabupaten Barru
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bagian Tengah: Judul & Subjudul -->
            <div class="relative z-10 my-auto py-8" data-aos="fade-right" data-aos-duration="800" data-aos-delay="100">
                <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-white tracking-tight leading-[1.2] mb-5">
                    Pelayanan publik yang lebih dekat dan mudah diakses.
                </h1>
                <p class="text-slate-300 text-sm sm:text-base leading-relaxed max-w-md font-normal">
                    Satu akun untuk mengakses layanan administrasi, memantau pengajuan surat, dan menyampaikan aspirasi masyarakat.
                </p>
            </div>

            <!-- Bagian Bawah: Card Ringkasan & Footer Kiri -->
            <div class="relative z-10 mt-auto pt-6" data-aos="fade-up" data-aos-duration="700" data-aos-delay="200">
                <!-- Floating Info Box -->
                <div class="bg-[#173766]/90 backdrop-blur-md border border-white/10 rounded-2xl p-5 max-w-sm shadow-xl hover:shadow-2xl transition-all duration-300">
                    <h3 class="text-white font-bold text-sm tracking-normal">
                        Layanan digital kecamatan
                    </h3>
                    <p class="text-slate-300 text-xs mt-1 leading-relaxed">
                        Praktis, tertata, dan mudah digunakan oleh masyarakat.
                    </p>
                </div>

                <!-- Footer Text Kiri -->
                <div class="text-xs text-slate-400/90 mt-6 font-medium tracking-wide">
                    Kecamatan Mallusetasi, Kabupaten Barru
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- KOLOM KANAN: KONTEN FORM                   -->
        <!-- ========================================== -->
        <div class="w-full lg:w-7/12 xl:w-7/12 bg-white flex items-center justify-center p-6 sm:p-12 lg:p-16">
            <div class="w-full @yield('container_width', 'max-w-[460px]') py-4" data-aos="fade-left" data-aos-duration="800" data-aos-delay="150">
                @yield('content')
            </div>
        </div>

    </div>

    <!-- AOS (Animate On Scroll) JS (Local first, CDN fallback) -->
    <script src="{{ asset('vendor/aos/aos.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof AOS !== 'undefined') {
                AOS.init({
                    duration: 800,
                    easing: 'ease-out-cubic',
                    once: true,
                    mirror: false,
                    offset: 20,
                    disable: function() {
                        return window.innerWidth < 1024;
                    }
                });
            }
        });
        window.addEventListener('load', function() {
            if (typeof AOS !== 'undefined') {
                AOS.refresh();
            }
        });
    </script>
    {{-- Global Restriction: Input Angka Saja untuk NIK & Nomor Telepon --}}
    @include('partials.numeric-input-filter')
</body>
</html>
