<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $seoTitle = View::yieldContent('title', 'Kecamatan Mallusetasi - Kabupaten Barru');
        $seoDescription = View::yieldContent('meta_description', 'Portal Pelayanan Publik dan Informasi Resmi Kantor Kecamatan Mallusetasi, Kabupaten Barru, Sulawesi Selatan.');
        $seoKeywords = View::yieldContent('meta_keywords', 'Kecamatan Mallusetasi, Kabupaten Barru, Portal Pelayanan Publik, Surat Online Tanda Tangan Elektronik (TTE), Pemerintah Kecamatan Mallusetasi, Sulawesi Selatan');
        $seoRobots = View::yieldContent('meta_robots', 'index, follow');
        $seoCanonical = View::yieldContent('canonical_url', url()->current());
        $seoOgType = View::yieldContent('og_type', 'website');
        $seoOgImage = View::yieldContent('og_image', asset('images/hero/kantor-camat.jpg'));
        $seoMarkdownUrl = trim(View::yieldContent('markdown_url', ''));
        $seoService = app(\App\Services\SeoContentService::class);
        $globalJsonLdSchemas = $seoService->globalSchemas($sharedProfile ?? null);
    @endphp
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="keywords" content="{{ $seoKeywords }}">
    <meta name="robots" content="{{ $seoRobots }}">
    <link rel="canonical" href="{{ $seoCanonical }}">
    @if($seoMarkdownUrl !== '')
        <link rel="alternate" type="text/markdown" title="Versi Markdown Halaman" href="{{ $seoMarkdownUrl }}">
    @endif
    <link rel="alternate" type="text/plain" title="LLMs Context" href="{{ url('/llms.txt') }}">
    <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ url('/sitemap.xml') }}">

    <!-- Open Graph & Twitter Card -->
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="{{ $seoOgType }}">
    <meta property="og:site_name" content="{{ ($sharedProfile->nama_kantor ?? 'Kecamatan Mallusetasi') . ' - Kabupaten Barru' }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:image" content="{{ $seoOgImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoOgImage }}">

    <!-- JSON-LD Structured Data (Schema.org) -->
    @foreach($globalJsonLdSchemas as $schemaItem)
        <script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($schemaItem) !!}</script>
    @endforeach
    @yield('structured_data')
    @stack('structured_data')

    <!-- Favicon Resmi -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-barru.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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
            overflow-x: clip;
            width: 100%;
            max-width: 100%;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: clip;
            width: 100%;
            max-width: 100%;
            position: relative;
        }
        main {
            overflow-x: clip !important;
            width: 100% !important;
            max-width: 100vw !important;
            max-width: 100% !important;
            min-width: 0 !important;
        }
        .sticky-navbar {
            position: -webkit-sticky !important;
            position: sticky !important;
            top: 0 !important;
            z-index: 40 !important;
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
            [data-aos="fade-down"],
            [data-aos="zoom-in"],
            [data-aos="zoom-out"] {
                transform: none !important;
                opacity: 1 !important;
            }
            .grid, .flex {
                max-width: 100% !important;
            }
        }
        
        /* Global Natural Word Wrapping & Overflow Protection */
        *, *::before, *::after {
            overflow-wrap: break-word;
            word-break: normal;
        }
        p, blockquote, h1, h2, h3, h4, h5, h6, span, a, div, li, td, th {
            word-break: normal;
            hyphens: none !important;
            -webkit-hyphens: none !important;
            -ms-hyphens: none !important;
        }
        p, blockquote, .break-words, [class*="break-words"] {
            overflow-wrap: break-word !important;
            word-break: normal !important;
            hyphens: none !important;
        }
        .break-all {
            overflow-wrap: anywhere !important;
            word-break: break-all !important;
        }
        .whitespace-nowrap,
        th.whitespace-nowrap,
        td.whitespace-nowrap,
        span.whitespace-nowrap,
        .badge {
            white-space: nowrap !important;
            overflow-wrap: normal !important;
            word-break: normal !important;
        }
        .card, [class*="rounded-2xl"], [class*="rounded-3xl"], [class*="rounded-xl"], [class*="col-span-"] {
            min-width: 0;
        }

        @keyframes ticker {
            0% { transform: translate3d(0, 0, 0); }
            100% { transform: translate3d(-50%, 0, 0); }
        }
        .ticker-wrap {
            overflow: hidden !important;
            white-space: nowrap !important;
            width: 100% !important;
            max-width: 100% !important;
        }
        .ticker-move {
            display: inline-block;
            animation: ticker 25s linear infinite;
        }

        /* Utility no-scrollbar: sembunyikan scrollbar visual tetapi tetap bisa di-scroll */
        .no-scrollbar,
        .hide-scrollbar {
            -ms-overflow-style: none !important;
            scrollbar-width: none !important;
        }
        .no-scrollbar::-webkit-scrollbar,
        .hide-scrollbar::-webkit-scrollbar {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
        }

        /* Hapus / sembunyikan scrolling bar vertikal pada tampilan laman pariwisata, profil, dan berita */
        @if(request()->routeIs('profile', 'tourism.*', 'news.*') || request()->is('profil*', 'pariwisata*', 'berita*'))
        html, body {
            -ms-overflow-style: none !important;
            scrollbar-width: none !important;
        }
        html::-webkit-scrollbar,
        body::-webkit-scrollbar,
        *::-webkit-scrollbar {
            display: none !important;
            width: 0px !important;
            height: 0px !important;
            background: transparent !important;
        }
        @endif
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear {
            display: none !important;
        }
    </style>
    @stack('styles')
    @yield('styles')
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased min-h-screen flex flex-col relative" :class="{ 'overflow-hidden': mobileMenuOpen }" x-data="{ mobileMenuOpen: false }">

    @unless(View::hasSection('no_nav_footer'))
    <!-- ========================================== -->
    <!-- 1. TOP BAR (INFO LOKASI & KONTAK)          -->
    <!-- ========================================== -->
    <header class="bg-[#020713]/95 text-slate-300 text-xs py-2 px-4 border-b border-white/10 backdrop-blur-md w-full max-w-full overflow-hidden">
        <div class="max-w-7xl mx-auto flex justify-between items-center gap-2">
            <div class="flex items-center gap-2 text-slate-300 text-[11px] sm:text-xs truncate">
                <i class="fa-solid fa-location-dot text-sky-400 shrink-0"></i>
                <span class="truncate">{{ $sharedProfile->administrative_area ?: ($sharedProfile->alamat_kantor ?: 'Palanro, Mallusetasi, Kab. Barru') }}</span>
            </div>
            <div class="flex items-center gap-3 sm:gap-4 text-[11px] sm:text-xs shrink-0">
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $sharedProfile->telepon_kantor ?: '042191234') }}" class="hover:text-white transition-colors flex items-center gap-1.5">
                    <i class="fa-solid fa-phone text-sky-400"></i>
                    <span class="hidden sm:inline">Kontak Melayani: {{ $sharedProfile->telepon_kantor ?: '(0421) 91234' }}</span>
                    <span class="sm:hidden">{{ $sharedProfile->telepon_kantor ?: '(0421) 91234' }}</span>
                </a>
                <span class="hidden sm:inline text-slate-600">|</span>
                <a href="mailto:{{ $sharedProfile->email_kantor ?: 'info@mallusetasi.go.id' }}" class="hidden sm:flex hover:text-white transition-colors items-center gap-1.5">
                    <i class="fa-solid fa-envelope text-sky-400"></i>
                    <span>Email: {{ $sharedProfile->email_kantor ?: 'info@mallusetasi.go.id' }}</span>
                </a>
            </div>
        </div>
    </header>

    <!-- ========================================== -->
    <!-- 2. MAIN NAVBAR                             -->
    <!-- ========================================== -->
    <nav class="sticky-navbar sticky top-0 z-40 backdrop-blur-2xl bg-[#030D1B]/90 border-b border-white/15 shadow-2xl transition-all duration-300 w-full max-w-full">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 sm:h-20 items-center">
                
                <!-- Logo & Brand Resmi -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div
                        x-data="{ showSinggah: false }"
                        x-init="setInterval(() => showSinggah = !showSinggah, 2000)"
                        class="relative h-11 sm:h-12 w-14 sm:w-16 flex items-center justify-center shrink-0"
                    >
                        <img 
                            x-show="!showSinggah"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 scale-90"
                            x-transition:enter-end="opacity-100 scale-100"
                            src="{{ asset('images/logo-barru.png') }}" 
                            alt="Lambang Kabupaten Barru - Kecamatan Mallusetasi" 
                            class="h-11 sm:h-12 w-auto object-contain drop-shadow-md group-hover:scale-105"
                        >
                        <img 
                            x-show="showSinggah"
                            x-cloak
                            style="display: none;"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 scale-90"
                            x-transition:enter-end="opacity-100 scale-100"
                            src="{{ asset('images/logo-singgah-barru.png') }}?v={{ filemtime(public_path('images/logo-singgah-barru.png')) }}" 
                            alt="Singgah di Barru - Kecamatan Mallusetasi" 
                            class="max-h-10 sm:max-h-11 w-full object-contain drop-shadow-md group-hover:scale-105"
                        >
                    </div>
                    <div>
                        <span class="block text-[11px] font-extrabold text-sky-300 uppercase tracking-wider">KECAMATAN</span>
                        <span class="block text-xl font-black text-white tracking-tight leading-none group-hover:text-sky-300 transition-colors">MALLUSETASI</span>
                    </div>
                </a>

                <!-- Desktop Menu Links -->
                <div class="hidden md:flex items-center gap-2 lg:gap-3 font-semibold text-sm">
                    <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('home') ? 'bg-blue-600/30 text-sky-300 font-bold border-b-2 border-sky-400 shadow-xs' : 'text-slate-200 hover:text-white hover:bg-white/10' }}">
                        Beranda
                    </a>
                    <a href="{{ route('profile') }}" class="px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('profile') ? 'bg-blue-600/30 text-sky-300 font-bold border-b-2 border-sky-400 shadow-xs' : 'text-slate-200 hover:text-white hover:bg-white/10' }}">
                        Profil
                    </a>
                    <a href="{{ route('news.index') }}" class="px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('news.*') ? 'bg-blue-600/30 text-sky-300 font-bold border-b-2 border-sky-400 shadow-xs' : 'text-slate-200 hover:text-white hover:bg-white/10' }}">
                        Berita
                    </a>

                    <a href="{{ route('tourism.index') }}" class="px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('tourism.*') ? 'bg-blue-600/30 text-sky-300 font-bold border-b-2 border-sky-400 shadow-xs' : 'text-slate-200 hover:text-white hover:bg-white/10' }}">
                        Pariwisata
                    </a>

                    <a href="{{ route('services.index') }}" class="px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('services.*') ? 'bg-blue-600/30 text-sky-300 font-bold border-b-2 border-sky-400 shadow-xs' : 'text-slate-200 hover:text-white hover:bg-white/10' }}">
                        Surat
                    </a>

                    <a href="{{ route('complaints.index') }}" class="px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('complaints.*') ? 'bg-blue-600/30 text-sky-300 font-bold border-b-2 border-sky-400 shadow-xs' : 'text-slate-200 hover:text-white hover:bg-white/10' }}">
                        Pengaduan
                    </a>

                    <!-- Dropdown Kelurahan/Desa (Gerbang Portal Website se-Kecamatan) -->
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button type="button" @click="open = !open" class="flex items-center gap-1.5 px-3.5 py-2 rounded-xl transition-all text-slate-200 hover:text-white hover:bg-white/10">
                            <span>Kelurahan/Desa</span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                        </button>

                        <div 
                            x-show="open" 
                            x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 translate-y-1"
                            class="absolute top-full right-0 pt-2 w-[420px] z-50"
                        >
                            <div class="bg-[#06142A]/95 border border-white/20 backdrop-blur-2xl rounded-2xl shadow-2xl p-4 text-xs font-semibold text-slate-200 space-y-3">
                                
                                <div class="flex items-center justify-between pb-2 border-b border-white/10">
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-lg bg-blue-500/20 text-sky-300 flex items-center justify-center text-xs border border-blue-400/30">
                                            <i class="fa-solid fa-globe"></i>
                                        </div>
                                        <span class="text-[11px] font-bold text-white uppercase tracking-wider">Portal Website Wilayah</span>
                                    </div>
                                    <span class="text-[10px] text-slate-400 font-medium">3 Kelurahan dan 5 Desa</span>
                                </div>

                                @php
                                    $vUrls = $sharedProfile?->settings['village_urls'] ?? [];
                                @endphp
                                <div class="grid grid-cols-2 gap-3">
                                    <!-- Kolom 1: 3 Kelurahan -->
                                    <div class="space-y-1">
                                        <div class="text-[10px] font-bold text-sky-400 uppercase tracking-wider px-2 py-0.5 flex items-center gap-1.5">
                                            <i class="fa-solid fa-landmark text-[10px]"></i>
                                            <span>Kelurahan (3)</span>
                                        </div>

                                        <a href="{{ $vUrls['palanro'] ?? 'https://palanro.barrukab.go.id' }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between px-2.5 py-1.5 rounded-xl hover:bg-white/10 text-slate-200 hover:text-white transition-colors group">
                                            <div class="flex items-center gap-1.5 truncate">
                                                <span class="font-bold truncate">Palanro</span>
                                            </div>
                                            <i class="fa-solid fa-arrow-up-right-from-square text-[9px] text-slate-400 group-hover:text-sky-300 opacity-60 group-hover:opacity-100 transition-opacity shrink-0"></i>
                                        </a>

                                        <a href="{{ $vUrls['mallawa'] ?? 'https://mallawa.barrukab.go.id' }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between px-2.5 py-1.5 rounded-xl hover:bg-white/10 text-slate-200 hover:text-white transition-colors group">
                                            <div class="flex items-center gap-1.5 truncate">
                                                <span class="truncate">Mallawa</span>
                                            </div>
                                            <i class="fa-solid fa-arrow-up-right-from-square text-[9px] text-slate-400 group-hover:text-sky-300 opacity-60 group-hover:opacity-100 transition-opacity shrink-0"></i>
                                        </a>

                                        <a href="{{ $vUrls['bojo_baru'] ?? 'https://bojobaru.barrukab.go.id' }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between px-2.5 py-1.5 rounded-xl hover:bg-white/10 text-slate-200 hover:text-white transition-colors group">
                                            <div class="flex items-center gap-1.5 truncate">
                                                <span class="truncate">Bojo Baru</span>
                                            </div>
                                            <i class="fa-solid fa-arrow-up-right-from-square text-[9px] text-slate-400 group-hover:text-sky-300 opacity-60 group-hover:opacity-100 transition-opacity shrink-0"></i>
                                        </a>

                                        <!-- Direct Link ke Profil Wilayah -->
                                        <div class="pt-3 mt-2 border-t border-white/10">
                                            <a href="{{ route('profile') }}#wilayah" class="flex items-center justify-between p-2 rounded-xl bg-white/5 hover:bg-white/10 text-slate-300 hover:text-white transition-colors text-[10px]">
                                                <span>Data Wilayah Kecamatan</span>
                                                <i class="fa-solid fa-chevron-right text-[8px]"></i>
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Kolom 2: 5 Desa -->
                                    <div class="space-y-1">
                                        <div class="text-[10px] font-bold text-emerald-400 uppercase tracking-wider px-2 py-0.5 flex items-center gap-1.5">
                                            <i class="fa-solid fa-tree text-[10px]"></i>
                                            <span>Desa (5)</span>
                                        </div>

                                        <a href="{{ $vUrls['cilellang'] ?? 'https://desa-cilellang.barrukab.go.id' }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between px-2.5 py-1.5 rounded-xl hover:bg-white/10 text-slate-200 hover:text-emerald-300 transition-colors group">
                                            <div class="flex items-center gap-1.5 truncate">
                                                <span class="truncate">Desa Cilellang</span>
                                            </div>
                                            <i class="fa-solid fa-arrow-up-right-from-square text-[9px] text-slate-400 group-hover:text-emerald-400 opacity-60 group-hover:opacity-100 transition-opacity shrink-0"></i>
                                        </a>

                                        <a href="{{ $vUrls['nepo'] ?? 'https://desa-nepo.barrukab.go.id' }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between px-2.5 py-1.5 rounded-xl hover:bg-white/10 text-slate-200 hover:text-emerald-300 transition-colors group">
                                            <div class="flex items-center gap-1.5 truncate">
                                                <span class="truncate">Desa Nepo</span>
                                            </div>
                                            <i class="fa-solid fa-arrow-up-right-from-square text-[9px] text-slate-400 group-hover:text-emerald-400 opacity-60 group-hover:opacity-100 transition-opacity shrink-0"></i>
                                        </a>

                                        <a href="{{ $vUrls['bojo'] ?? 'https://desa-bojo.barrukab.go.id' }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between px-2.5 py-1.5 rounded-xl hover:bg-white/10 text-slate-200 hover:text-emerald-300 transition-colors group">
                                            <div class="flex items-center gap-1.5 truncate">
                                                <span class="truncate">Desa Bojo</span>
                                            </div>
                                            <i class="fa-solid fa-arrow-up-right-from-square text-[9px] text-slate-400 group-hover:text-emerald-400 opacity-60 group-hover:opacity-100 transition-opacity shrink-0"></i>
                                        </a>

                                        <a href="{{ $vUrls['kupa'] ?? 'https://desa-kupa.barrukab.go.id' }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between px-2.5 py-1.5 rounded-xl hover:bg-white/10 text-slate-200 hover:text-emerald-300 transition-colors group">
                                            <div class="flex items-center gap-1.5 truncate">
                                                <span class="truncate">Desa Kupa</span>
                                            </div>
                                            <i class="fa-solid fa-arrow-up-right-from-square text-[9px] text-slate-400 group-hover:text-emerald-400 opacity-60 group-hover:opacity-100 transition-opacity shrink-0"></i>
                                        </a>

                                        <a href="{{ $vUrls['manuba'] ?? 'https://desa-manuba.barrukab.go.id' }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between px-2.5 py-1.5 rounded-xl hover:bg-white/10 text-slate-200 hover:text-emerald-300 transition-colors group">
                                            <div class="flex items-center gap-1.5 truncate">
                                                <span class="truncate">Desa Manuba</span>
                                            </div>
                                            <i class="fa-solid fa-arrow-up-right-from-square text-[9px] text-slate-400 group-hover:text-emerald-400 opacity-60 group-hover:opacity-100 transition-opacity shrink-0"></i>
                                        </a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Action Buttons -->
                <div class="hidden md:flex items-center gap-3">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-xl bg-sky-500/20 text-sky-300 border border-sky-400/30 text-xs font-bold hover:bg-sky-500/30 transition-all flex items-center gap-1.5 shadow-xs" title="Panel Administrator">
                                <i class="fa-solid fa-gauge-high"></i>
                                <span>Panel Admin</span>
                            </a>
                        @endif

                        <a href="{{ route('account.history') }}" class="px-3.5 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-xs transition-all shadow-xs flex items-center gap-1.5" title="Riwayat Permohonan & Aduan">
                            <i class="fa-solid fa-clock-rotate-left text-sky-300"></i>
                            <span>Riwayat</span>
                        </a>

                        @if(!auth()->user()->isAdmin())
                            <!-- Desktop Notification Bell (Warga) -->
                            <div
                                class="relative"
                                x-data="{
                                    open: false,
                                    items: [],
                                    unread: 0,
                                    active: false,
                                    perm: 'default',
                                    sync() {
                                        if (window.mallusetasiNotifFeed) {
                                            this.items = window.mallusetasiNotifFeed.getItems();
                                            this.unread = window.mallusetasiNotifFeed.getUnreadCount();
                                        }
                                        if (window.mallusetasiBrowserNotif) {
                                            this.active = window.mallusetasiBrowserNotif.isActive();
                                            this.perm = window.mallusetasiBrowserNotif.getPermission();
                                        }
                                    },
                                    async enableNotif() {
                                        if (window.mallusetasiBrowserNotif) {
                                            await window.mallusetasiBrowserNotif.requestPermission();
                                            this.sync();
                                        }
                                    },
                                    markRead(key) {
                                        if (window.mallusetasiNotifFeed) {
                                            window.mallusetasiNotifFeed.markRead(key);
                                            this.sync();
                                        }
                                    },
                                    markAll() {
                                        if (window.mallusetasiNotifFeed) {
                                            window.mallusetasiNotifFeed.markAllRead();
                                            this.sync();
                                        }
                                    }
                                }"
                                x-init="sync(); window.addEventListener('mallusetasi-feed-updated', () => sync()); window.addEventListener('mallusetasi-notif-updated', () => sync());"
                                @click.outside="open = false"
                            >
                                <button
                                    type="button"
                                    @click="open = !open; sync()"
                                    class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 text-white flex items-center justify-center relative transition-all cursor-pointer"
                                    title="Notifikasi Sistem"
                                >
                                    <i class="fa-regular fa-bell text-xs text-sky-300"></i>
                                    <span
                                        x-show="unread > 0"
                                        x-cloak
                                        x-text="unread > 99 ? '99+' : unread"
                                        class="absolute -top-1 -right-1 min-w-[17px] h-[17px] px-1 rounded-full bg-rose-600 text-white text-[10px] font-black flex items-center justify-center ring-2 ring-[#030D1B]"
                                    ></span>
                                </button>

                                <div
                                    x-show="open"
                                    x-cloak
                                    x-transition
                                    class="absolute right-0 mt-2.5 w-80 rounded-2xl bg-white border border-slate-200 shadow-2xl z-50 overflow-hidden text-slate-800"
                                >
                                    <div class="px-4 py-3 border-b border-slate-100 bg-slate-50 flex items-center justify-between gap-2">
                                        <div>
                                            <div class="text-xs font-extrabold text-slate-900">Notifikasi Sistem</div>
                                            <div class="text-[10px] text-slate-500">Validasi akun, surat &amp; pengaduan</div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <button
                                                type="button"
                                                x-show="unread > 0"
                                                @click="markAll()"
                                                class="text-[10px] font-bold text-blue-600 hover:underline cursor-pointer"
                                            >
                                                Baca semua
                                            </button>
                                            <span
                                                class="px-2 py-0.5 rounded-full text-[10px] font-bold"
                                                :class="active ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'"
                                                x-text="active ? 'Aktif' : 'Nonaktif'"
                                            ></span>
                                        </div>
                                    </div>

                                    <div x-show="!active" class="px-4 py-2.5 bg-blue-50/70 border-b border-blue-100 flex items-center justify-between gap-2">
                                        <span class="text-[11px] text-blue-900 font-semibold">Izin notifikasi belum aktif</span>
                                        <button type="button" @click="enableNotif()" class="px-2.5 py-1 rounded-lg bg-blue-600 text-white text-[10px] font-bold cursor-pointer">
                                            Aktifkan
                                        </button>
                                    </div>

                                    <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                                        <template x-if="items.length === 0">
                                            <div class="p-5 text-center text-xs text-slate-400">
                                                Belum ada pembaruan status terbaru.
                                            </div>
                                        </template>
                                        <template x-for="item in items" :key="item.key">
                                            <a
                                                :href="item.url || '#'"
                                                @click="markRead(item.key)"
                                                class="block px-4 py-3 hover:bg-slate-50 transition-colors"
                                                :class="!item.read ? 'bg-blue-50/40' : ''"
                                            >
                                                <div class="flex items-center justify-between gap-2">
                                                    <span class="text-xs font-bold text-slate-900 truncate" x-text="item.title"></span>
                                                    <span class="text-[10px] text-slate-400 shrink-0" x-text="item.time"></span>
                                                </div>
                                                <p class="text-[11px] text-slate-600 mt-0.5 line-clamp-2" x-text="item.body"></p>
                                            </a>
                                        </template>
                                    </div>

                                    <div class="px-4 py-2.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-[11px] font-bold">
                                        <a href="{{ route('account.notifications') }}" class="text-blue-600 hover:underline">Pengaturan Izin</a>
                                        <a href="{{ route('account.history') }}" class="text-slate-600 hover:text-blue-600 hover:underline">Riwayat &rarr;</a>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- DROPDOWN MENU AKUN & LOG OUT -->
                        <div class="relative" x-data="{ userMenuOpen: false }">
                            <button 
                                type="button" 
                                @click="userMenuOpen = !userMenuOpen" 
                                @click.outside="userMenuOpen = false"
                                class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 text-white transition-all shadow-xs cursor-pointer focus:outline-none focus:ring-2 focus:ring-sky-400/50" 
                                :class="userMenuOpen ? 'ring-2 ring-sky-400/50 bg-white/20' : ''"
                                aria-label="Menu Akun Pengguna"
                            >
                                @if(auth()->user()->avatar)
                                    <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->nama ?: auth()->user()->name }}" class="w-7 h-7 rounded-full object-cover border border-white/30">
                                @else
                                    <div class="w-7 h-7 rounded-full bg-gradient-to-tr from-blue-600 to-sky-500 text-white font-black text-xs flex items-center justify-center shadow-xs">
                                        {{ strtoupper(substr(auth()->user()->nama ?: auth()->user()->name ?: 'U', 0, 1)) }}
                                    </div>
                                @endif
                                <span class="text-xs font-bold max-w-[120px] truncate text-slate-100">{{ explode(' ', auth()->user()->nama ?: auth()->user()->name)[0] }}</span>
                                <i class="fa-solid fa-chevron-down text-[10px] text-sky-300 transition-transform duration-200" :class="userMenuOpen ? 'rotate-180' : ''"></i>
                            </button>

                            <!-- Dropdown Popover Menu Akun -->
                            <div 
                                x-show="userMenuOpen" 
                                x-cloak 
                                x-transition:enter="transition ease-out duration-150"
                                x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                x-transition:leave="transition ease-in duration-100"
                                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                                class="absolute right-0 mt-2.5 w-64 rounded-2xl bg-[#071324]/95 border border-white/20 backdrop-blur-2xl shadow-2xl p-2 z-50 text-slate-200 divide-y divide-white/10"
                            >
                                <!-- Header Profil Singkat -->
                                <div class="px-3 py-2.5">
                                    <div class="text-xs font-black text-white truncate">
                                        {{ auth()->user()->nama ?: auth()->user()->name }}
                                    </div>
                                    <div class="text-[11px] text-slate-400 truncate mt-0.5">
                                        {{ auth()->user()->email ?: auth()->user()->alamat_email ?: 'Warga Kecamatan' }}
                                    </div>
                                    <div class="mt-2 inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase tracking-wider {{ auth()->user()->isAdmin() ? 'bg-amber-500/20 text-amber-300 border border-amber-400/30' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/30' }}">
                                        <i class="fa-solid {{ auth()->user()->isAdmin() ? 'fa-shield-halved' : 'fa-circle-check' }} text-[9px]"></i>
                                        <span>{{ auth()->user()->isAdmin() ? 'Administrator' : 'Warga Terverifikasi' }}</span>
                                    </div>
                                </div>

                                <!-- Item Menu Navigasi Akun -->
                                <div class="py-1.5 space-y-0.5 text-xs font-semibold">
                                    <a 
                                        href="{{ route('account.profile') }}" 
                                        class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-slate-200 hover:text-white hover:bg-white/10 transition-colors {{ request()->routeIs('account.profile') ? 'bg-blue-600/30 text-sky-300 font-bold' : '' }}"
                                    >
                                        <i class="fa-regular fa-user text-sky-400 w-4 text-center"></i>
                                        <span>Profil Akun Saya</span>
                                    </a>

                                    <a 
                                        href="{{ route('account.identity') }}" 
                                        class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-slate-200 hover:text-white hover:bg-white/10 transition-colors {{ request()->routeIs('account.identity') ? 'bg-blue-600/30 text-sky-300 font-bold' : '' }}"
                                    >
                                        <i class="fa-regular fa-id-card text-sky-400 w-4 text-center"></i>
                                        <span>Identitas & Berkas KTP</span>
                                    </a>

                                    <a 
                                        href="{{ route('account.history') }}" 
                                        class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-slate-200 hover:text-white hover:bg-white/10 transition-colors {{ request()->routeIs('account.history') ? 'bg-blue-600/30 text-sky-300 font-bold' : '' }}"
                                    >
                                        <i class="fa-solid fa-clock-rotate-left text-sky-400 w-4 text-center"></i>
                                        <span>Riwayat Permohonan</span>
                                    </a>

                                    <a 
                                        href="{{ route('account.password') }}" 
                                        class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-slate-200 hover:text-white hover:bg-white/10 transition-colors {{ request()->routeIs('account.password') ? 'bg-blue-600/30 text-sky-300 font-bold' : '' }}"
                                    >
                                        <i class="fa-solid fa-key text-sky-400 w-4 text-center"></i>
                                        <span>Ubah Kata Sandi</span>
                                    </a>

                                    @if(auth()->user()->isAdmin())
                                        <a 
                                            href="{{ route('admin.dashboard') }}" 
                                            class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sky-300 hover:text-white hover:bg-sky-500/20 transition-colors"
                                        >
                                            <i class="fa-solid fa-gauge-high text-sky-400 w-4 text-center"></i>
                                            <span>Dashboard Admin</span>
                                        </a>
                                    @endif
                                </div>

                                <!-- Menu Log Out di dalam Dropdown Akun -->
                                <div class="pt-1.5">
                                    <button 
                                        type="button" 
                                        @click="showConfirmModal({
                                            title: 'Konfirmasi Keluar Akun',
                                            message: 'Apakah Anda yakin ingin keluar dari akun warga Anda di Portal Kecamatan Mallusetasi?',
                                            confirmText: 'Ya, Keluar',
                                            confirmType: 'danger',
                                            icon: 'fa-arrow-right-from-bracket',
                                            formAction: '{{ route('logout') }}',
                                            formMethod: 'POST'
                                        })"
                                        class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-rose-300 hover:text-white hover:bg-rose-500/25 text-xs font-bold transition-colors text-left cursor-pointer"
                                    >
                                        <i class="fa-solid fa-arrow-right-from-bracket text-rose-400 w-4 text-center"></i>
                                        <span>Keluar (Log Out)</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl text-slate-200 hover:text-white hover:bg-white/10 font-semibold text-sm transition-all flex items-center gap-2">
                            <i class="fa-solid fa-arrow-right-to-bracket text-xs"></i>
                            <span>Masuk</span>
                        </a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-sky-500 hover:from-blue-500 hover:to-sky-400 text-white font-bold text-sm shadow-md shadow-blue-500/30 transition-all active:scale-95">
                            Daftar
                        </a>
                    @endauth
                </div>

                <!-- Mobile Hamburger Button -->
                <div class="flex items-center md:hidden">
                    <button 
                        @click="mobileMenuOpen = true" 
                        type="button" 
                        class="p-2 sm:p-2.5 rounded-xl text-slate-200 hover:text-white hover:bg-white/10 focus:outline-none transition-colors cursor-pointer"
                        aria-label="Buka Menu Navigasi"
                    >
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- ========================================== -->
    <!-- MOBILE OFF-CANVAS SIDEBAR DRAWER           -->
    <!-- ========================================== -->
    <!-- Backdrop Overlay -->
    <div 
        x-show="mobileMenuOpen" 
        x-cloak
        x-transition:enter="transition-opacity ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black/75 backdrop-blur-sm z-50 md:hidden"
        @click="mobileMenuOpen = false"
        aria-hidden="true"
    ></div>

    <!-- Slide-Over Sidebar Drawer (Sebelah Kiri) -->
    <aside 
        x-show="mobileMenuOpen" 
        x-cloak
        x-transition:enter="transition transform ease-out duration-300"
        x-transition:enter-start="-translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition transform ease-in duration-200"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full"
        @keydown.escape.window="mobileMenuOpen = false"
        class="fixed inset-y-0 left-0 z-50 w-[85%] max-w-[340px] bg-[#051124] border-r border-white/15 shadow-2xl flex flex-col justify-between overflow-y-auto md:hidden text-white"
        x-data="{ villageMobileOpen: false }"
    >
        <!-- Top Area: Header Drawer & Navigation Links -->
        <div class="p-5 space-y-6">
            <!-- Drawer Header with Logo & Close Button -->
            <div class="flex items-center justify-between pb-4 border-b border-white/10">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5" @click="mobileMenuOpen = false">
                    <img 
                        src="{{ asset('images/logo-barru.png') }}" 
                        alt="Lambang Kabupaten Barru" 
                        class="h-9 w-auto object-contain drop-shadow"
                    >
                    <div>
                        <span class="block text-[10px] font-extrabold text-sky-400 uppercase tracking-wider">KECAMATAN</span>
                        <span class="block text-base font-black text-white tracking-tight leading-none">MALLUSETASI</span>
                    </div>
                </a>
                <button 
                    type="button" 
                    @click="mobileMenuOpen = false" 
                    class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 text-slate-300 hover:text-white flex items-center justify-center transition-colors focus:outline-none cursor-pointer"
                    aria-label="Tutup menu sidebar"
                >
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Navigation Links -->
            <div class="space-y-1.5 font-semibold text-sm">
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-3 mb-2">MENU UTAMA</div>

                <a 
                    href="{{ route('home') }}" 
                    @click="mobileMenuOpen = false" 
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('home') ? 'bg-blue-600/35 text-sky-300 font-bold border-l-4 border-sky-400' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}"
                >
                    <i class="fa-solid fa-house w-5 text-sky-400 text-sm"></i>
                    <span>Beranda</span>
                </a>

                <a 
                    href="{{ route('profile') }}" 
                    @click="mobileMenuOpen = false" 
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('profile') ? 'bg-blue-600/35 text-sky-300 font-bold border-l-4 border-sky-400' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}"
                >
                    <i class="fa-solid fa-landmark w-5 text-sky-400 text-sm"></i>
                    <span>Profil</span>
                </a>

                <a 
                    href="{{ route('news.index') }}" 
                    @click="mobileMenuOpen = false" 
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('news.*') ? 'bg-blue-600/35 text-sky-300 font-bold border-l-4 border-sky-400' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}"
                >
                    <i class="fa-solid fa-newspaper w-5 text-sky-400 text-sm"></i>
                    <span>Berita</span>
                </a>

                <a 
                    href="{{ route('tourism.index') }}" 
                    @click="mobileMenuOpen = false" 
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('tourism.*') ? 'bg-blue-600/35 text-sky-300 font-bold border-l-4 border-sky-400' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}"
                >
                    <i class="fa-solid fa-umbrella-beach w-5 text-sky-400 text-sm"></i>
                    <span>Pariwisata</span>
                </a>

                <a 
                    href="{{ route('services.index') }}" 
                    @click="mobileMenuOpen = false" 
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('services.*') ? 'bg-blue-600/35 text-sky-300 font-bold border-l-4 border-sky-400' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}"
                >
                    <i class="fa-solid fa-file-lines w-5 text-sky-400 text-sm"></i>
                    <span>Surat Online</span>
                </a>

                <a 
                    href="{{ route('complaints.index') }}" 
                    @click="mobileMenuOpen = false" 
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('complaints.*') ? 'bg-blue-600/35 text-sky-300 font-bold border-l-4 border-sky-400' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}"
                >
                    <i class="fa-solid fa-bullhorn w-5 text-sky-400 text-sm"></i>
                    <span>Pengaduan</span>
                </a>

                <!-- Accordion Kelurahan/Desa Mobile -->
                <div class="pt-2">
                    <button 
                        type="button" 
                        @click="villageMobileOpen = !villageMobileOpen" 
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-200 hover:bg-white/10 transition-colors cursor-pointer"
                    >
                        <span class="flex items-center gap-3">
                            <i class="fa-solid fa-globe w-5 text-sky-400 text-sm"></i>
                            <span>Kelurahan & Desa</span>
                        </span>
                        <i class="fa-solid fa-chevron-down text-xs text-slate-400 transition-transform duration-200" :class="villageMobileOpen ? 'rotate-180 text-sky-300' : ''"></i>
                    </button>

                    <div x-show="villageMobileOpen" x-cloak class="mt-1 pl-3 pr-2 py-2 space-y-1 bg-white/5 rounded-xl border border-white/10 text-xs">
                        <div class="text-[10px] font-bold text-sky-400 uppercase tracking-wider px-2 pt-1">Kelurahan (3)</div>
                        <a href="{{ $vUrls['palanro'] ?? 'https://palanro.barrukab.go.id' }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between px-2.5 py-1.5 rounded-lg text-slate-200 hover:bg-white/10 hover:text-white transition-colors">
                            <span class="font-bold">Palanro</span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-[9px] text-slate-400"></i>
                        </a>
                        <a href="{{ $vUrls['mallawa'] ?? 'https://mallawa.barrukab.go.id' }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between px-2.5 py-1.5 rounded-lg text-slate-200 hover:bg-white/10 hover:text-white transition-colors">
                            <span>Mallawa</span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-[9px] text-slate-400"></i>
                        </a>
                        <a href="{{ $vUrls['bojo_baru'] ?? 'https://bojobaru.barrukab.go.id' }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between px-2.5 py-1.5 rounded-lg text-slate-200 hover:bg-white/10 hover:text-white transition-colors">
                            <span>Bojo Baru</span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-[9px] text-slate-400"></i>
                        </a>

                        <div class="text-[10px] font-bold text-emerald-400 uppercase tracking-wider px-2 pt-2 border-t border-white/10">Desa (5)</div>
                        <a href="{{ $vUrls['cilellang'] ?? 'https://desa-cilellang.barrukab.go.id' }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between px-2.5 py-1.5 rounded-lg text-slate-200 hover:bg-white/10 hover:text-emerald-300 transition-colors">
                            <span>Desa Cilellang</span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-[9px] text-slate-400"></i>
                        </a>
                        <a href="{{ $vUrls['nepo'] ?? 'https://desa-nepo.barrukab.go.id' }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between px-2.5 py-1.5 rounded-lg text-slate-200 hover:bg-white/10 hover:text-emerald-300 transition-colors">
                            <span>Desa Nepo</span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-[9px] text-slate-400"></i>
                        </a>
                        <a href="{{ $vUrls['bojo'] ?? 'https://desa-bojo.barrukab.go.id' }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between px-2.5 py-1.5 rounded-lg text-slate-200 hover:bg-white/10 hover:text-emerald-300 transition-colors">
                            <span>Desa Bojo</span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-[9px] text-slate-400"></i>
                        </a>
                        <a href="{{ $vUrls['kupa'] ?? 'https://desa-kupa.barrukab.go.id' }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between px-2.5 py-1.5 rounded-lg text-slate-200 hover:bg-white/10 hover:text-emerald-300 transition-colors">
                            <span>Desa Kupa</span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-[9px] text-slate-400"></i>
                        </a>
                        <a href="{{ $vUrls['manuba'] ?? 'https://desa-manuba.barrukab.go.id' }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between px-2.5 py-1.5 rounded-lg text-slate-200 hover:bg-white/10 hover:text-emerald-300 transition-colors">
                            <span>Desa Manuba</span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-[9px] text-slate-400"></i>
                        </a>

                        <div class="pt-2 mt-1 border-t border-white/10">
                            <a href="{{ route('profile') }}#wilayah" @click="mobileMenuOpen = false" class="flex items-center justify-between px-2.5 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 text-slate-300 hover:text-white transition-colors text-[11px]">
                                <span>Lihat Profil Wilayah Lengkap</span>
                                <i class="fa-solid fa-chevron-right text-[8px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Area: User Account or Login / Register -->
        <div class="p-5 border-t border-white/10 bg-black/30 space-y-3">
            @auth
                <div class="flex items-center gap-3 px-3 py-2.5 bg-white/5 rounded-2xl border border-white/10">
                    @if(auth()->user()->avatar)
                        <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->nama }}" class="w-9 h-9 rounded-full object-cover border border-white/20">
                    @else
                        <div class="w-9 h-9 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center">
                            {{ strtoupper(substr(auth()->user()->nama ?: auth()->user()->name ?: 'U', 0, 1)) }}
                        </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <div class="text-xs font-bold text-white truncate">{{ auth()->user()->nama ?: auth()->user()->name }}</div>
                        <div class="text-[10px] text-slate-400 truncate">{{ auth()->user()->email ?: auth()->user()->alamat_email }}</div>
                        <span class="inline-block mt-0.5 text-[9px] font-bold uppercase tracking-wider {{ auth()->user()->isAdmin() ? 'text-amber-400' : 'text-emerald-400' }}">
                            {{ auth()->user()->isAdmin() ? 'Administrator' : 'Warga Terverifikasi' }}
                        </span>
                    </div>
                </div>

                @if(!auth()->user()->isAdmin())
                    <!-- Card Notifikasi di Mobile Drawer -->
                    <div
                        class="rounded-2xl bg-white/[0.06] border border-white/15 p-3 space-y-2.5"
                        x-data="{
                            items: [],
                            unread: 0,
                            active: false,
                            supported: true,
                            sync() {
                                if (window.mallusetasiNotifFeed) {
                                    this.items = window.mallusetasiNotifFeed.getItems().slice(0, 3);
                                    this.unread = window.mallusetasiNotifFeed.getUnreadCount();
                                }
                                if (window.mallusetasiBrowserNotif) {
                                    this.supported = window.mallusetasiBrowserNotif.isSupported();
                                    this.active = window.mallusetasiBrowserNotif.isActive();
                                }
                            },
                            async enableNotif() {
                                if (window.mallusetasiBrowserNotif) {
                                    const perm = await window.mallusetasiBrowserNotif.requestPermission();
                                    this.sync();
                                    if (perm === 'granted') {
                                        window.mallusetasiBrowserNotif.send(
                                            'Notifikasi Aktif',
                                            'Notifikasi sistem HP aktif. Pembaruan surat, pengaduan, dan validasi akun akan masuk ke panel notifikasi HP Anda.',
                                            null,
                                            'mallusetasi-welcome-mobile'
                                        );
                                    }
                                }
                            }
                        }"
                        x-init="sync(); window.addEventListener('mallusetasi-feed-updated', () => sync()); window.addEventListener('mallusetasi-notif-updated', () => sync());"
                    >
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <i class="fa-regular fa-bell text-sky-300 text-xs"></i>
                                <span class="text-[11px] font-extrabold text-white">Notifikasi HP</span>
                            </div>
                            <span
                                class="px-2 py-0.5 rounded-full text-[9px] font-bold"
                                :class="active ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/30' : 'bg-amber-500/20 text-amber-300 border border-amber-400/30'"
                                x-text="active ? (unread > 0 ? unread + ' Baru' : 'Aktif') : 'Belum Aktif'"
                            ></span>
                        </div>

                        <template x-if="!active && supported">
                            <button
                                type="button"
                                @click="enableNotif()"
                                class="w-full py-1.5 px-3 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-[11px] font-bold transition-colors cursor-pointer"
                            >
                                Aktifkan Izin Notifikasi
                            </button>
                        </template>

                        <template x-if="!supported">
                            <p class="text-[10px] text-amber-300 leading-relaxed">
                                Notifikasi sistem HP memerlukan koneksi HTTPS (atau tambahkan ke Layar Utama di iOS).
                            </p>
                        </template>

                        <template x-if="active && items.length === 0">
                            <p class="text-[10px] text-slate-400 leading-relaxed">
                                Belum ada pembaruan status validasi akun, surat, atau pengaduan.
                            </p>
                        </template>

                        <div class="space-y-1.5" x-show="active && items.length > 0">
                            <template x-for="item in items" :key="item.key">
                                <a
                                    :href="item.url || '#'"
                                    @click="if(window.mallusetasiNotifFeed) window.mallusetasiNotifFeed.markRead(item.key); mobileMenuOpen = false;"
                                    class="block rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 p-2 transition-colors"
                                >
                                    <div class="text-[11px] font-bold text-sky-200 truncate" x-text="item.title"></div>
                                    <div class="text-[10px] text-slate-300 line-clamp-2 mt-0.5" x-text="item.body"></div>
                                </a>
                            </template>
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-2 gap-2 text-xs font-semibold">
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="col-span-2 text-center py-2.5 rounded-xl bg-sky-600 hover:bg-sky-500 text-white shadow-xs transition-colors">
                            <i class="fa-solid fa-gauge-high mr-1.5"></i> Panel Admin
                        </a>
                    @endif
                    <a href="{{ route('account.profile') }}" @click="mobileMenuOpen = false" class="text-center py-2.5 rounded-xl border border-white/20 bg-white/5 text-slate-200 hover:bg-white/10 hover:text-white transition-colors">
                        Akun Saya
                    </a>
                    <a href="{{ route('account.history') }}" @click="mobileMenuOpen = false" class="text-center py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white shadow-xs transition-colors">
                        Riwayat
                    </a>
                </div>

                <button 
                    type="button" 
                    @click="mobileMenuOpen = false; showConfirmModal({
                        title: 'Konfirmasi Keluar Akun',
                        message: 'Apakah Anda yakin ingin keluar dari akun warga Anda di Portal Kecamatan Mallusetasi?',
                        confirmText: 'Ya, Keluar',
                        confirmType: 'danger',
                        icon: 'fa-arrow-right-from-bracket',
                        formAction: '{{ route('logout') }}',
                        formMethod: 'POST'
                    })"
                    class="w-full text-center py-2.5 rounded-xl bg-rose-500/20 text-rose-300 hover:bg-rose-500/30 font-semibold text-xs transition-colors cursor-pointer"
                >
                    <i class="fa-solid fa-arrow-right-from-bracket mr-1.5"></i> Keluar (Log Out)
                </button>
            @else
                <div class="space-y-2">
                    <a href="{{ route('login') }}" class="w-full block text-center py-2.5 rounded-xl border border-white/20 bg-white/5 text-slate-200 hover:text-white font-semibold text-sm transition-colors">
                        <i class="fa-solid fa-arrow-right-to-bracket mr-1.5"></i> Masuk
                    </a>
                    <a href="{{ route('register') }}" class="w-full block text-center py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-sky-500 hover:from-blue-500 hover:to-sky-400 text-white font-bold text-sm shadow-md transition-all">
                        Daftar Akun
                    </a>
                </div>
                <div class="pt-1 text-center text-[10px] text-slate-400">
                    <span>Layanan Bantuan Warga: {{ $sharedProfile->telepon_kantor ?: '(0421) 91234' }}</span>
                </div>
            @endauth
        </div>
    </aside>

    <!-- ========================================== -->
    <!-- 3. RUNNING TICKER LINE                     -->
    <!-- ========================================== -->
    <div class="bg-[#020712]/95 border-b border-white/10 text-sky-200 text-xs py-2 px-4 ticker-wrap backdrop-blur-md w-full max-w-full overflow-hidden">
        <div class="ticker-move inline-block">
            <span class="mr-8">Selamat datang di Website Resmi Kecamatan Mallusetasi — Informasi pelayanan, berita, dan pengaduan masyarakat — Layanan administrasi surat online dengan Tanda Tangan Elektronik (TTE) sah</span>
            <span class="mr-8">Selamat datang di Website Resmi Kecamatan Mallusetasi — Informasi pelayanan, berita, dan pengaduan masyarakat — Layanan administrasi surat online dengan Tanda Tangan Elektronik (TTE) sah</span>
        </div>
    </div>
    @endunless

    <!-- Floating Alert Notifications (Universal & Reusable) -->
    @include('public.partials.floating-alert')

    <!-- ========================================== -->
    <!-- 4. MAIN CONTENT                            -->
    <!-- ========================================== -->
    <main class="flex-1 w-full max-w-full overflow-x-clip">
        @yield('content')
    </main>

    @unless(View::hasSection('no_nav_footer'))
    <!-- ========================================== -->
    <!-- 5. FOOTER (DEEP NAVY 3D DEPTH)             -->
    <!-- ========================================== -->
    <footer class="relative overflow-hidden bg-gradient-to-b from-[#071D3E] via-[#0B2247] to-[#030D1B] text-white pt-16 pb-8 border-t border-white/15 {{ request()->routeIs('kkn.undipa') ? 'mt-0' : 'mt-20' }} w-full max-w-full overflow-x-hidden">
        <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-sky-400/40 to-transparent pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-blue-600/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -top-24 -right-24 w-72 h-72 bg-sky-400/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-white/10">
                
                <!-- Kolom 1: Brand Info -->
                <div class="lg:col-span-4 space-y-4" data-aos="fade-up" data-aos-delay="50">
                    <div class="flex items-center gap-3">
                        <img 
                            src="{{ asset('images/logo-barru.png') }}" 
                            alt="Logo Kabupaten Barru - Kecamatan Mallusetasi" 
                            class="h-12 w-auto object-contain drop-shadow"
                        >
                        <div>
                            <div class="text-[11px] font-extrabold text-slate-400 uppercase tracking-widest">KECAMATAN</div>
                            <div class="text-2xl font-black text-white tracking-tight leading-none">MALLUSETASI</div>
                        </div>
                    </div>
                    <p class="text-slate-300 text-xs leading-relaxed max-w-sm">
                        Portal resmi informasi dan pelayanan publik Kecamatan Mallusetasi, Kabupaten Barru, Sulawesi Selatan. Hadir untuk melayani masyarakat secara mudah, cepat, dan transparan.
                    </p>
                    @php
                        $socialUrls = $sharedProfile->settings['social_urls'] ?? [];
                        $fbUrl = array_key_exists('facebook', $socialUrls) ? $socialUrls['facebook'] : 'https://www.facebook.com';
                        $igUrl = array_key_exists('instagram', $socialUrls) ? $socialUrls['instagram'] : 'https://www.instagram.com';
                        $ttUrl = array_key_exists('tiktok', $socialUrls) ? $socialUrls['tiktok'] : 'https://www.tiktok.com';
                    @endphp
                    <div class="pt-1 flex items-center gap-2.5">
                        @if(!empty($fbUrl))
                            <a
                                href="{{ $fbUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="Facebook Kecamatan Mallusetasi"
                                title="Facebook"
                                class="group w-10 h-10 rounded-xl bg-white/[0.08] border border-white/15 hover:bg-white hover:border-white active:bg-white active:border-white backdrop-blur-md flex items-center justify-center transition-all duration-200 hover:-translate-y-0.5 active:scale-95"
                            >
                                <img
                                    src="{{ asset('images/svg/facebook.svg') }}"
                                    alt="Facebook"
                                    class="w-4 h-4 object-contain brightness-0 invert opacity-85 group-hover:brightness-100 group-hover:invert-0 group-hover:opacity-100 group-hover:scale-110 group-active:brightness-100 group-active:invert-0 group-active:opacity-100 group-active:scale-110 transition-all duration-200"
                                >
                            </a>
                        @endif
                        @if(!empty($igUrl))
                            <a
                                href="{{ $igUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="Instagram Kecamatan Mallusetasi"
                                title="Instagram"
                                class="group w-10 h-10 rounded-xl bg-white/[0.08] border border-white/15 hover:bg-white hover:border-white active:bg-white active:border-white backdrop-blur-md flex items-center justify-center transition-all duration-200 hover:-translate-y-0.5 active:scale-95"
                            >
                                <img
                                    src="{{ asset('images/svg/instagram.svg') }}"
                                    alt="Instagram"
                                    class="w-4 h-4 object-contain brightness-0 invert opacity-85 group-hover:brightness-100 group-hover:invert-0 group-hover:opacity-100 group-hover:scale-110 group-active:brightness-100 group-active:invert-0 group-active:opacity-100 group-active:scale-110 transition-all duration-200"
                                >
                            </a>
                        @endif
                        @if(!empty($ttUrl))
                            <a
                                href="{{ $ttUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="TikTok Kecamatan Mallusetasi"
                                title="TikTok"
                                class="group w-10 h-10 rounded-xl bg-white/[0.08] border border-white/15 hover:bg-white hover:border-white active:bg-white active:border-white backdrop-blur-md flex items-center justify-center transition-all duration-200 hover:-translate-y-0.5 active:scale-95"
                            >
                                <img
                                    src="{{ asset('images/svg/tiktok.svg') }}"
                                    alt="TikTok"
                                    class="w-4 h-4 object-contain brightness-0 invert opacity-85 group-hover:brightness-100 group-hover:invert-0 group-hover:opacity-100 group-hover:scale-110 group-active:brightness-100 group-active:invert-0 group-active:opacity-100 group-active:scale-110 transition-all duration-200"
                                >
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Kolom 2: Tautan Cepat -->
                <div class="lg:col-span-2 space-y-3" data-aos="fade-up" data-aos-delay="100">
                    <h4 class="text-xs font-bold text-white uppercase tracking-wider">Tautan Cepat</h4>
                    <ul class="space-y-2 text-xs text-slate-300">
                        <li><a href="{{ route('home') }}" class="hover:text-sky-400 transition-colors">Beranda</a></li>
                        <li><a href="{{ route('profile') }}" class="hover:text-sky-400 transition-colors">Profil Kecamatan</a></li>
                        <li><a href="{{ route('profile') }}#faq" class="hover:text-sky-400 transition-colors">FAQ & Bantuan Informasi</a></li>
                        <li><a href="{{ route('news.index') }}" class="hover:text-sky-400 transition-colors">Berita Terbaru</a></li>
                        <li><a href="{{ route('tourism.index') }}" class="hover:text-sky-400 transition-colors">Pariwisata & Wisata</a></li>
                        <li><a href="{{ route('services.index') }}" class="hover:text-sky-400 transition-colors">Layanan Surat</a></li>
                        <li><a href="{{ route('complaints.index') }}" class="hover:text-sky-400 transition-colors">Pengaduan</a></li>
                        <li><a href="{{ route('profile') }}#wilayah" class="hover:text-sky-400 transition-colors">Kelurahan & Desa</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Layanan -->
                <div class="lg:col-span-2 space-y-3" data-aos="fade-up" data-aos-delay="150">
                    <h4 class="text-xs font-bold text-white uppercase tracking-wider">Layanan</h4>
                    <ul class="space-y-2 text-xs text-slate-300">
                        <li><a href="{{ route('services.index') }}" class="hover:text-sky-400 transition-colors">Administrasi</a></li>
                        <li><a href="{{ route('home') }}#jadwal" class="hover:text-sky-400 transition-colors">Jadwal Pelayanan</a></li>
                        <li><a href="{{ route('profile') }}#faq" class="hover:text-sky-400 transition-colors">FAQ & Informasi</a></li>
                        <li><a href="{{ route('profile') }}#wilayah" class="hover:text-sky-400 transition-colors">Potensi Wilayah</a></li>
                        <li><a href="{{ route('home') }}#kontak" class="hover:text-sky-400 transition-colors">Kontak</a></li>
                    </ul>
                </div>

                <!-- Kolom 4: Lokasi Kantor & Mini Map Card -->
                <div class="lg:col-span-4 space-y-3" data-aos="fade-up" data-aos-delay="200">
                    <h4 class="text-xs font-bold text-white uppercase tracking-wider">Lokasi Kantor</h4>
                    <div class="bg-white/[0.06] border border-white/15 rounded-2xl p-4 backdrop-blur-md shadow-[0_18px_38px_-12px_rgba(0,0,0,0.55),inset_0_1px_0_rgba(255,255,255,0.15)] hover:-translate-y-1 transition-transform duration-300">
                        <div class="w-full h-36 bg-slate-800 rounded-xl overflow-hidden relative mb-3 border border-white/10 shadow-inner">
                            <iframe 
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3782.31679770386!2d119.63383237473629!3d-4.180159195793699!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d95973238e09a4f%3A0xab64e01698cd359e!2sKantor%20Camat%20Mallusetasi!5e1!3m2!1sid!2sid!4v1795251976086!5m2!1sid!2sid" 
                                width="100%" 
                                height="100%" 
                                style="border:0;" 
                                allowfullscreen="" 
                                loading="lazy" 
                                referrerpolicy="strict-origin-when-cross-origin"
                                title="Peta Lokasi Resmi Kantor Camat Mallusetasi"
                                class="w-full h-full block"
                            ></iframe>
                        </div>
                        <div class="text-xs font-bold text-white">{{ $sharedProfile->nama_kantor ?? 'Kantor Kecamatan Mallusetasi' }}</div>
                        <div class="text-[11px] text-slate-300 mt-0.5">{{ $sharedProfile->alamat_kantor ?? 'Palanro, Mallusetasi, Barru, Sulawesi Selatan 90753' }}</div>
                        <div class="text-[10px] text-sky-400 mt-2 font-mono flex items-center gap-2">
                            <span><i class="fa-solid fa-phone text-[9px]"></i> {{ $sharedProfile->telepon_kantor ?? '082398380748' }}</span>
                            <span class="opacity-30">|</span>
                            <span><i class="fa-solid fa-envelope text-[9px]"></i> {{ $sharedProfile->email_kantor ?? 'kecmaltas@gmail.com' }}</span>
                        </div>
                        <div class="mt-2.5 pt-2 border-t border-white/10 flex items-center justify-between">
                            <a 
                                href="https://maps.google.com/?q=Kantor+Camat+Mallusetasi" 
                                target="_blank" 
                                rel="noopener noreferrer" 
                                class="text-[11px] font-bold text-sky-400 hover:text-sky-300 inline-flex items-center gap-1.5 transition-colors"
                            >
                                <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
                                <span>Buka Rute Google Maps</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Bottom Sub-Footer: Alamat & Kontak -->
            <div class="py-6 border-b border-white/10 grid grid-cols-1 md:grid-cols-2 gap-4 text-xs text-slate-300" data-aos="fade-up" data-aos-delay="250">
                <div>
                    <span class="block font-bold text-white mb-1">Alamat Kantor</span>
                    <span>{{ $sharedProfile->alamat_kantor ?? 'Palanro, Mallusetasi, Kabupaten Barru, Sulawesi Selatan 90753' }}</span>
                </div>
                <div class="md:text-right">
                    <span class="block font-bold text-white mb-1">Hubungi Kami</span>
                    <span>Telepon: {{ $sharedProfile->telepon_kantor ?? '082398380748' }} | Email: <a href="mailto:{{ $sharedProfile->email_kantor ?? 'kecmaltas@gmail.com' }}" class="text-sky-300 hover:underline">{{ $sharedProfile->email_kantor ?? 'kecmaltas@gmail.com' }}</a></span>
                </div>
            </div>

            <!-- Copyright Line -->
            <div class="pt-6 flex flex-col sm:flex-row justify-between items-center gap-3 text-[11px] text-slate-400 text-center sm:text-left">
                <div>&copy; {{ date('Y') }} {{ $sharedProfile->nama_kantor ?? 'Kecamatan Mallusetasi' }}. Seluruh Hak Dilindungi.</div>
                <div class="inline-flex items-center gap-1.5 text-slate-400">
                    <span>Powered by</span>
                    <a href="{{ route('kkn.undipa') }}" class="font-semibold text-slate-200 hover:text-white hover:underline transition-colors">KKN TEMATIK UNIVERSITAS DIPA MAKASSAR 2026</a>
                </div>
            </div>
        </div>
    </footer>
    @endunless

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

    {{-- Global Confirmation Modal --}}
    @include('admin.partials.modal-confirm')

    @unless(View::hasSection('no_nav_footer'))
    {{-- Floating CS Chatbot SiMallu Bot --}}
    @unless(request()->routeIs('kkn.undipa'))
        @include('public.partials.chatbot-widget')
    @endunless
    @endunless

    {{-- Reusable Fullscreen Loading Screen --}}
    @include('public.partials.loading-screen')
    {{-- Global Restriction: Input Angka Saja untuk NIK & Nomor Telepon --}}
    @include('partials.numeric-input-filter')
    {{-- Native Browser Notification (Tanpa API & Service Worker) --}}
    @include('partials.browser-notification')
    @if(session('success') || session('status'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (window.mallusetasiBrowserNotif) {
                    window.mallusetasiBrowserNotif.send(
                        'Portal Kecamatan Mallusetasi',
                        @json((string) (session('success') ?? session('status'))),
                        null,
                        'mallusetasi-flash'
                    );
                }
            });
        </script>
    @endif
</body>
</html>
