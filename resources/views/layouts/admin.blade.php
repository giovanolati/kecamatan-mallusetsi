<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Portal Pelayanan Kecamatan Mallusetasi</title>
    
    <!-- Favicon Resmi -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-barru.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Font Awesome 6.5.1 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- AOS (Animate On Scroll) CSS -->
    <link rel="stylesheet" href="{{ asset('vendor/aos/aos.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">

    <!-- Vite Assets & Tailwind CSS -->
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
                            900: '#0B1727',
                            950: '#07101E',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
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

        /* Global Word Wrap & Overflow Protection */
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

        /* Sleek scrollbar for fixed sidebar */
        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #1C355E;
            border-radius: 9999px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: #25467D;
        }

        /* Sleek scrollbar for fixed sticky cards */
        .custom-card-scroll {
            scrollbar-width: thin;
            scrollbar-color: #CBD5E1 transparent;
        }
        .custom-card-scroll::-webkit-scrollbar {
            width: 5px;
        }
        .custom-card-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-card-scroll::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 9999px;
        }
        .custom-card-scroll::-webkit-scrollbar-thumb:hover {
            background: #94A3B8;
        }

        @media (min-width: 1024px) {
            #sticky-profile-summary {
                max-height: calc(100vh - 7rem) !important;
                overflow-y: auto !important;
                overscroll-behavior: auto !important;
            }
        }

        /* Utility no-scrollbar: sembunyikan scrollbar visual */
        .no-scrollbar {
            -ms-overflow-style: none !important;
            scrollbar-width: none !important;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
        }

        /* Hapus / sembunyikan scrolling bar vertikal pada tampilan laman berita admin */
        @if(request()->routeIs('admin.news.*') || request()->is('admin/news*'))
        html, body {
            -ms-overflow-style: none !important;
            scrollbar-width: none !important;
        }
        html::-webkit-scrollbar,
        body::-webkit-scrollbar {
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
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased min-h-screen flex" x-data="{ sidebarOpen: false, sidebarCollapsed: false, profileDropdown: false }">

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-xs lg:hidden"></div>

    <!-- ========================================== -->
    <!-- SIDEBAR: DARK NAVY SESUAI SCREENSHOT MOCKUP-->
    <!-- ========================================== -->
    <aside 
        :class="[
            sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
            sidebarCollapsed ? 'lg:w-20' : 'lg:w-64 xl:w-72'
        ]" 
        class="fixed top-0 inset-y-0 left-0 z-50 h-screen max-h-screen bg-[#0B1727] text-white flex flex-col transition-all duration-300 ease-in-out border-r border-[#152744] shadow-2xl shrink-0"
    >
        <!-- Logo & Brand Header -->
        <div class="h-24 flex items-center gap-3 px-5 border-b border-[#152744]/70">
            <img 
                src="{{ asset('images/logo-barru.png') }}" 
                alt="Logo Kabupaten Barru" 
                class="w-10 h-10 object-contain shrink-0 drop-shadow"
            >
            <div class="overflow-hidden transition-opacity duration-200" :class="sidebarCollapsed ? 'lg:hidden' : 'block'">
                <span class="block text-sm font-black text-white tracking-wider leading-none">PORTAL PELAYANAN</span>
                <span class="block text-[10px] font-bold uppercase tracking-widest text-slate-400 mt-1">KEC. MALLUSETASI</span>
            </div>
        </div>

        <!-- Navigation Menus -->
        <div class="flex-1 overflow-y-auto py-6 px-4 space-y-6 text-xs font-semibold sidebar-scroll">
            
            <!-- Group 1: UTAMA -->
            <div>
                <div class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest px-3 mb-2" :class="sidebarCollapsed ? 'lg:text-center lg:px-0' : ''">
                    <span :class="sidebarCollapsed ? 'lg:hidden' : 'inline'">UTAMA</span>
                    <span :class="sidebarCollapsed ? 'hidden lg:block w-3 h-0.5 bg-slate-600 mx-auto my-1' : 'hidden'"></span>
                </div>
                <div class="space-y-1">
                    <!-- Dashboard -->
                    <a 
                        href="{{ route('admin.dashboard') }}" 
                        class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
                        :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                        title="Dashboard"
                    >
                        <i class="fa-solid fa-table-cells-large w-4 text-center text-sm {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : 'inline'">Dashboard</span>
                    </a>
                </div>
            </div>

            <!-- Group 2: PELAYANAN MASYARAKAT -->
            <div>
                <div class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest px-3 mb-2" :class="sidebarCollapsed ? 'lg:text-center lg:px-0' : ''">
                    <span :class="sidebarCollapsed ? 'lg:hidden' : 'inline'">PELAYANAN MASYARAKAT</span>
                    <span :class="sidebarCollapsed ? 'hidden lg:block w-3 h-0.5 bg-slate-600 mx-auto my-1' : 'hidden'"></span>
                </div>
                <div class="space-y-1">
                    <!-- Pengajuan Surat -->
                    <a 
                        href="{{ route('admin.letters.index') }}" 
                        class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all duration-150 {{ request()->routeIs('admin.letters.*') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
                        :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                        title="Pengajuan Surat"
                    >
                        <i class="fa-regular fa-file-lines w-4 text-center text-sm {{ request()->routeIs('admin.letters.*') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : 'inline'">Pengajuan Surat</span>
                    </a>

                    <!-- __PH_0__ -->
                    <a 
                        href="{{ route('admin.tte.index') }}" 
                        class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all duration-150 {{ request()->routeIs('admin.tte.*') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
                        :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                        title="Tanda Tangan Elektronik (TTE)"
                    >
                        <i class="fa-solid fa-stamp w-4 text-center text-sm {{ request()->routeIs('admin.tte.*') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : 'inline'">Tanda Tangan Elektronik</span>
                    </a>

                    <!-- Pengaduan Masyarakat -->
                    <a 
                        href="{{ route('admin.complaints.index') }}" 
                        class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all duration-150 {{ request()->routeIs('admin.complaints.*') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
                        :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                        title="Pengaduan Masyarakat"
                    >
                        <i class="fa-regular fa-comment-dots w-4 text-center text-sm {{ request()->routeIs('admin.complaints.*') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : 'inline'">Pengaduan Masyarakat</span>
                    </a>

                    <!-- Data Masyarakat -->
                    <a 
                        href="{{ route('admin.citizens') }}" 
                        class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all duration-150 {{ request()->routeIs('admin.citizens') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
                        :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                        title="Data Masyarakat"
                    >
                        <i class="fa-solid fa-user-group w-4 text-center text-sm {{ request()->routeIs('admin.citizens') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : 'inline'">Data Masyarakat</span>
                    </a>
                </div>
            </div>

            <!-- Group 3: KONTEN WEBSITE -->
            <div>
                <div class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest px-3 mb-2" :class="sidebarCollapsed ? 'lg:text-center lg:px-0' : ''">
                    <span :class="sidebarCollapsed ? 'lg:hidden' : 'inline'">KONTEN WEBSITE</span>
                    <span :class="sidebarCollapsed ? 'hidden lg:block w-3 h-0.5 bg-slate-600 mx-auto my-1' : 'hidden'"></span>
                </div>
                <div class="space-y-1">
                    <!-- Profil Instansi -->
                    <a 
                        href="{{ route('admin.profile.edit') }}" 
                        class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all duration-150 {{ request()->routeIs('admin.profile.*') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
                        :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                        title="Profil Instansi"
                    >
                        <i class="fa-solid fa-landmark w-4 text-center text-sm {{ request()->routeIs('admin.profile.*') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : 'inline'">Profil Instansi</span>
                    </a>

                    <!-- Hero & Banner Slider -->
                    <a 
                        href="{{ route('admin.hero.index') }}" 
                        class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all duration-150 {{ request()->routeIs('admin.hero.*') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
                        :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                        title="Hero & Slider Beranda"
                    >
                        <i class="fa-solid fa-panorama w-4 text-center text-sm {{ request()->routeIs('admin.hero.*') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : 'inline'">Hero & Slider Beranda</span>
                    </a>

                    <!-- Berita & Pengumuman -->
                    <a 
                        href="{{ route('admin.news.index') }}" 
                        class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all duration-150 {{ request()->routeIs('admin.news.*') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
                        :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                        title="Berita & Pengumuman"
                    >
                        <i class="fa-regular fa-newspaper w-4 text-center text-sm {{ request()->routeIs('admin.news.*') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : 'inline'">Berita & Pengumuman</span>
                    </a>

                    <!-- Destinasi Pariwisata -->
                    <a 
                        href="{{ route('admin.tourism.index') }}" 
                        class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all duration-150 {{ request()->routeIs('admin.tourism.*') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
                        :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                        title="Destinasi Pariwisata"
                    >
                        <i class="fa-solid fa-umbrella-beach w-4 text-center text-sm {{ request()->routeIs('admin.tourism.*') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : 'inline'">Destinasi Pariwisata</span>
                    </a>

                    <!-- Jadwal Pelayanan -->
                    <a 
                        href="{{ route('admin.schedule') }}" 
                        class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all duration-150 {{ request()->routeIs('admin.schedule') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
                        :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                        title="Jadwal Pelayanan"
                    >
                        <i class="fa-regular fa-calendar w-4 text-center text-sm {{ request()->routeIs('admin.schedule') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : 'inline'">Jadwal Pelayanan</span>
                    </a>

                    <!-- FAQ & Informasi (Sesuai Mockup) -->
                    <a 
                        href="{{ route('admin.faq') }}" 
                        class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all duration-150 {{ request()->routeIs('admin.faq') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
                        :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                        title="FAQ & Informasi"
                    >
                        <i class="fa-regular fa-circle-question w-4 text-center text-sm {{ request()->routeIs('admin.faq') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : 'inline'">FAQ & Informasi</span>
                    </a>
                </div>
            </div>

            <!-- Group 4: LAPORAN & SISTEM -->
            <div>
                <div class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest px-3 mb-2" :class="sidebarCollapsed ? 'lg:text-center lg:px-0' : ''">
                    <span :class="sidebarCollapsed ? 'lg:hidden' : 'inline'">LAPORAN & SISTEM</span>
                    <span :class="sidebarCollapsed ? 'hidden lg:block w-3 h-0.5 bg-slate-600 mx-auto my-1' : 'hidden'"></span>
                </div>
                <div class="space-y-1">
                    <!-- Laporan & Statistik -->
                    <a 
                        href="{{ route('admin.reports') }}" 
                        class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all duration-150 {{ request()->routeIs('admin.reports') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
                        :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                        title="Laporan & Statistik"
                    >
                        <i class="fa-solid fa-chart-column w-4 text-center text-sm {{ request()->routeIs('admin.reports') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : 'inline'">Laporan & Statistik</span>
                    </a>

                    <!-- Log Aktivitas -->
                    <a 
                        href="{{ route('admin.logs') }}" 
                        class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all duration-150 {{ request()->routeIs('admin.logs') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
                        :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                        title="Log Aktivitas"
                    >
                        <i class="fa-solid fa-clock-rotate-left w-4 text-center text-sm {{ request()->routeIs('admin.logs') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : 'inline'">Log Aktivitas</span>
                    </a>

                    <!-- Pengaturan Sistem -->
                    <a 
                        href="{{ route('admin.settings') }}" 
                        class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-all duration-150 {{ request()->routeIs('admin.settings') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
                        :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''"
                        title="Pengaturan Sistem"
                    >
                        <i class="fa-solid fa-gear w-4 text-center text-sm {{ request()->routeIs('admin.settings') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span :class="sidebarCollapsed ? 'lg:hidden' : 'inline'">Pengaturan Sistem</span>
                    </a>
                </div>
            </div>

        </div>

        <!-- Bagian Akun Administrator di Sidebar (Khusus Mobile) -->
        @php
            $activeAdminUser = auth()->user();
            $activeAdminAvatar = $activeAdminUser?->avatar;
            if ($activeAdminAvatar && !str_starts_with($activeAdminAvatar, 'http') && !str_starts_with($activeAdminAvatar, '/')) {
                $activeAdminAvatar = asset('storage/' . $activeAdminAvatar);
            } elseif ($activeAdminAvatar && str_starts_with($activeAdminAvatar, '/')) {
                $activeAdminAvatar = asset(ltrim($activeAdminAvatar, '/'));
            }
            $adminDisplayName = $activeAdminUser?->nama ?: ($activeAdminUser?->name ?: 'Administrator');
            $adminDisplayEmail = $activeAdminUser?->email ?: ($activeAdminUser?->alamat_email ?: 'admin@mallusetasi.go.id');
        @endphp
        <div class="lg:hidden px-4 pt-3 pb-3 border-t border-[#152744]/70 relative" x-data="{ userMenu: false }">
            <div class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest px-1 mb-2">
                AKUN
            </div>

            <!-- Dropdown / Popover Aksi Akun Mobile -->
            <div 
                x-show="userMenu" 
                x-cloak 
                @click.outside="userMenu = false"
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 translate-y-1"
                x-transition:enter-end="opacity-100 translate-y-0"
                class="absolute left-4 right-4 bottom-full mb-1 bg-[#11223A] border border-white/15 rounded-2xl shadow-2xl py-2 px-1.5 text-xs font-semibold text-slate-200 z-50"
            >
                <div class="px-3 py-2 border-b border-white/10 mb-1">
                    <div class="font-extrabold text-white truncate">{{ $adminDisplayName }}</div>
                    <div class="text-[10px] text-slate-400 font-normal truncate">{{ $adminDisplayEmail }}</div>
                </div>
                <a 
                    href="{{ route('admin.account.profile') }}" 
                    @click="sidebarOpen = false; userMenu = false"
                    class="flex items-center gap-2.5 px-3 py-2 rounded-xl hover:bg-blue-600/20 text-slate-200 hover:text-white transition-colors"
                >
                    <i class="fa-solid fa-user-shield text-sky-400 w-4 text-center"></i>
                    <span>Profil Admin</span>
                </a>
                <div class="border-t border-white/10 my-1"></div>
                <button 
                    type="button" 
                    @click="userMenu = false; sidebarOpen = false; showConfirmModal({
                        title: 'Konfirmasi Keluar Administrator',
                        message: 'Apakah Anda yakin ingin keluar dari sesi Administrator Kecamatan Mallusetasi?',
                        confirmText: 'Ya, Keluar',
                        confirmType: 'danger',
                        icon: 'fa-power-off',
                        formAction: '{{ route('admin.logout') }}',
                        formMethod: 'POST'
                    })"
                    class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-rose-400 hover:bg-rose-500/15 hover:text-rose-300 transition-colors text-left font-bold cursor-pointer"
                >
                    <i class="fa-solid fa-power-off w-4 text-center"></i>
                    <span>Keluar</span>
                </button>
            </div>

            <!-- Tombol Akun Administrator Mobile -->
            <button 
                type="button" 
                @click="userMenu = !userMenu" 
                class="w-full px-3 py-2.5 rounded-xl bg-[#13233A] hover:bg-[#1A2F4D] border border-white/10 text-white font-bold text-xs flex items-center justify-between gap-2.5 transition-all cursor-pointer"
                title="{{ $adminDisplayName }}"
            >
                <div class="flex items-center gap-2.5 min-w-0">
                    @if($activeAdminAvatar)
                        <img src="{{ $activeAdminAvatar }}" alt="{{ $adminDisplayName }}" class="w-7 h-7 rounded-full object-cover border border-sky-400/50 shrink-0">
                    @else
                        <span class="w-7 h-7 rounded-lg bg-blue-600/25 border border-sky-400/30 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-user-shield text-xs text-sky-300"></i>
                        </span>
                    @endif
                    <div class="min-w-0 text-left">
                        <div class="font-extrabold text-white truncate leading-tight">{{ $adminDisplayName }}</div>
                        <div class="text-[10px] text-slate-400 font-medium truncate">{{ $adminDisplayEmail }}</div>
                    </div>
                </div>
                <i 
                    class="fa-solid fa-chevron-up text-[10px] text-slate-400 transition-transform duration-200 shrink-0" 
                    :class="userMenu ? 'rotate-180 text-sky-300' : ''"
                ></i>
            </button>
        </div>

        <!-- Tombol Collapse / Expand Sidebar Sesuai Mockup (Desktop) -->
        <div class="p-4 border-t border-[#152744]/70 hidden lg:block">
            <button 
                type="button" 
                @click="sidebarCollapsed = !sidebarCollapsed" 
                class="w-full py-2.5 px-4 rounded-xl bg-[#1C355E] hover:bg-[#25467D] text-white flex items-center justify-center text-xs transition-colors"
                title="Sembunyikan / Buka Sidebar"
            >
                <i class="fa-solid transition-transform duration-200" :class="sidebarCollapsed ? 'fa-chevron-right' : 'fa-chevron-left'"></i>
            </button>
        </div>
    </aside>

    <!-- ========================================== -->
    <!-- MAIN CONTENT AREA                          -->
    <!-- ========================================== -->
    <div 
        :class="sidebarCollapsed ? 'lg:pl-20' : 'lg:pl-64 xl:pl-72'" 
        class="flex-1 flex flex-col min-h-screen min-w-0 transition-all duration-300 ease-in-out w-full"
    >
        
        <!-- TOP NAVBAR SESUAI SCREENSHOT MOCKUP -->
        <header class="h-20 bg-white/95 backdrop-blur-md border-b border-slate-200/80 px-6 sm:px-10 flex items-center justify-between gap-4 sticky top-0 z-30 shadow-2xs">
            
            <!-- Kiri: Mobile Hamburger & Title / Breadcrumb -->
            <div class="flex items-center gap-4">
                <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl text-slate-500 hover:bg-slate-100">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-none">
                        <span class="lg:hidden">Dashboard</span>
                        <span class="hidden lg:inline">@yield('page_title', 'Dashboard')</span>
                    </h1>
                    <div class="text-[11px] font-semibold text-slate-400 mt-1 flex items-center gap-1.5">
                        <span>Admin</span>
                        <span>/</span>
                        <span class="text-slate-600">@yield('page_subtitle', 'Dashboard')</span>
                    </div>
                </div>
            </div>

            <!-- Kanan: Search Bar, Notifikasi, User Badge -->
            <div class="flex items-center gap-3 sm:gap-4">
                
                <!-- Global Search Bar Admin -->
                <div 
                    class="relative hidden sm:block"
                    x-data="{
                        q: '',
                        open: false,
                        loading: false,
                        timer: null,
                        abortCtrl: null,
                        results: { letters: [], citizens: [], complaints: [], posts: [] },
                        menus: [
                            { title: 'Dashboard Admin', subtitle: 'Ringkasan & statistik utama', url: '{{ route('admin.dashboard') }}', icon: 'fa-solid fa-table-cells-large' },
                            { title: 'Pengajuan Surat', subtitle: 'Kelola permohonan & loket surat', url: '{{ route('admin.letters.index') }}', icon: 'fa-regular fa-file-lines' },
                            { title: 'Tanda Tangan Elektronik (TTE)', subtitle: 'Pengesahan & verifikasi QR Tanda Tangan Elektronik (TTE)', url: '{{ route('admin.tte.index') }}', icon: 'fa-solid fa-stamp' },
                            { title: 'Pengaduan Masyarakat', subtitle: 'Aspirasi & laporan warga', url: '{{ route('admin.complaints.index') }}', icon: 'fa-regular fa-comment-dots' },
                            { title: 'Data Masyarakat', subtitle: 'Direktori penduduk & akun warga', url: '{{ route('admin.citizens') }}', icon: 'fa-solid fa-user-group' },
                            { title: 'Profil Instansi', subtitle: 'Visi misi, SOTK, & demografi', url: '{{ route('admin.profile.edit') }}', icon: 'fa-solid fa-landmark' },
                            { title: 'Hero & Slider Beranda', subtitle: 'Banner utama website publik', url: '{{ route('admin.hero.index') }}', icon: 'fa-solid fa-panorama' },
                            { title: 'Berita & Pengumuman', subtitle: 'Publikasi artikel kegiatan', url: '{{ route('admin.news.index') }}', icon: 'fa-regular fa-newspaper' },
                            { title: 'Destinasi Pariwisata', subtitle: 'Katalog wisata Mallusetasi', url: '{{ route('admin.tourism.index') }}', icon: 'fa-solid fa-umbrella-beach' },
                            { title: 'Jadwal Pelayanan', subtitle: 'Jam operasional loket kantor', url: '{{ route('admin.schedule') }}', icon: 'fa-regular fa-calendar' },
                            { title: 'FAQ & Informasi', subtitle: 'Pusat bantuan & tanya jawab', url: '{{ route('admin.faq') }}', icon: 'fa-regular fa-circle-question' },
                            { title: 'Laporan & Statistik', subtitle: 'Analitik layanan kecamatan', url: '{{ route('admin.reports') }}', icon: 'fa-solid fa-chart-column' },
                            { title: 'Log Aktivitas', subtitle: 'Audit trail & riwayat sistem', url: '{{ route('admin.logs') }}', icon: 'fa-solid fa-clock-rotate-left' },
                            { title: 'Pengaturan Sistem', subtitle: 'Konfigurasi Tanda Tangan Elektronik (TTE), WhatsApp & portal', url: '{{ route('admin.settings') }}', icon: 'fa-solid fa-gear' },
                        ],
                        get matchedMenus() {
                            const s = this.q.trim().toLowerCase();
                            if (!s) return [];
                            return this.menus.filter(m => (m.title + ' ' + m.subtitle).toLowerCase().includes(s)).slice(0, 4);
                        },
                        get hasAnyResult() {
                            return this.matchedMenus.length > 0
                                || this.results.letters.length > 0
                                || this.results.citizens.length > 0
                                || this.results.complaints.length > 0
                                || this.results.posts.length > 0;
                        },
                        get firstUrl() {
                            if (this.results.letters.length) return this.results.letters[0].url;
                            if (this.results.citizens.length) return this.results.citizens[0].url;
                            if (this.results.complaints.length) return this.results.complaints[0].url;
                            if (this.results.posts.length) return this.results.posts[0].url;
                            if (this.matchedMenus.length) return this.matchedMenus[0].url;
                            return null;
                        },
                        onInput() {
                            const s = this.q.trim();
                            if (s.length === 0) {
                                this.open = false;
                                this.results = { letters: [], citizens: [], complaints: [], posts: [] };
                                return;
                            }
                            this.open = true;
                            if (s.length < 2) {
                                this.results = { letters: [], citizens: [], complaints: [], posts: [] };
                                return;
                            }
                            clearTimeout(this.timer);
                            this.timer = setTimeout(() => this.fetchSearch(s), 250);
                        },
                        async fetchSearch(query) {
                            if (this.abortCtrl) this.abortCtrl.abort();
                            this.abortCtrl = new AbortController();
                            this.loading = true;
                            try {
                                const res = await fetch('{{ route('admin.search') }}?q=' + encodeURIComponent(query), {
                                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                                    signal: this.abortCtrl.signal
                                });
                                if (res.ok) {
                                    this.results = await res.json();
                                }
                            } catch (e) {
                                if (e.name !== 'AbortError') console.error('Admin search error:', e);
                            } finally {
                                this.loading = false;
                            }
                        }
                    }"
                    @click.outside="open = false"
                    @keydown.escape.window="open = false"
                >
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid text-xs" :class="loading ? 'fa-spinner fa-spin text-blue-600' : 'fa-magnifying-glass'"></i>
                    </div>
                    <input 
                        type="text" 
                        x-model="q"
                        @input="onInput()"
                        @focus="if (q.trim().length > 0) open = true"
                        @keydown.enter.prevent="if (firstUrl) window.location.href = firstUrl"
                        placeholder="Cari layanan, surat, masyarakat..." 
                        class="w-64 sm:w-80 pl-9 pr-8 py-2.5 rounded-2xl bg-slate-100/80 hover:bg-slate-100 focus:bg-white border border-slate-200/70 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-xs text-slate-700 transition-all placeholder:text-slate-400 outline-none"
                    >
                    <button 
                        type="button" 
                        x-show="q.length > 0" 
                        x-cloak
                        @click="q = ''; open = false; results = { letters: [], citizens: [], complaints: [], posts: [] }"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 text-xs cursor-pointer"
                    >
                        <i class="fa-solid fa-xmark"></i>
                    </button>

                    <!-- Dropdown Hasil Pencarian Global -->
                    <div 
                        x-show="open" 
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="absolute left-0 mt-2 w-96 max-h-[75vh] overflow-y-auto rounded-2xl bg-white border border-slate-200 shadow-2xl z-50 divide-y divide-slate-100"
                    >
                        <template x-if="loading && !hasAnyResult">
                            <div class="p-4 text-center text-xs text-slate-500">
                                <i class="fa-solid fa-spinner fa-spin text-blue-600 mr-1.5"></i> Mencari data...
                            </div>
                        </template>

                        <template x-if="!loading && !hasAnyResult">
                            <div class="p-4 text-center text-xs text-slate-500">
                                Tidak ada hasil untuk "<span class="font-bold text-slate-700" x-text="q"></span>".
                            </div>
                        </template>

                        <!-- Menu & Layanan -->
                        <template x-if="matchedMenus.length > 0">
                            <div class="p-2">
                                <div class="px-2.5 py-1 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">Menu &amp; Layanan</div>
                                <template x-for="m in matchedMenus" :key="m.url">
                                    <a :href="m.url" class="flex items-center gap-3 px-2.5 py-2 rounded-xl hover:bg-blue-50/70 transition-colors">
                                        <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-xs shrink-0">
                                            <i :class="m.icon"></i>
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <div class="text-xs font-bold text-slate-800 truncate" x-text="m.title"></div>
                                            <div class="text-[11px] text-slate-400 truncate" x-text="m.subtitle"></div>
                                        </div>
                                    </a>
                                </template>
                            </div>
                        </template>

                        <!-- Pengajuan Surat -->
                        <template x-if="results.letters.length > 0">
                            <div class="p-2">
                                <div class="px-2.5 py-1 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">Pengajuan Surat</div>
                                <template x-for="item in results.letters" :key="item.url">
                                    <a :href="item.url" class="flex items-center justify-between gap-2 px-2.5 py-2 rounded-xl hover:bg-blue-50/70 transition-colors">
                                        <div class="min-w-0 flex-1">
                                            <div class="text-xs font-bold text-slate-800 truncate" x-text="item.title"></div>
                                            <div class="text-[11px] text-slate-400 truncate" x-text="item.subtitle"></div>
                                        </div>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 shrink-0" x-text="item.badge"></span>
                                    </a>
                                </template>
                            </div>
                        </template>

                        <!-- Data Masyarakat -->
                        <template x-if="results.citizens.length > 0">
                            <div class="p-2">
                                <div class="px-2.5 py-1 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">Data Masyarakat</div>
                                <template x-for="item in results.citizens" :key="item.url">
                                    <a :href="item.url" class="flex items-center justify-between gap-2 px-2.5 py-2 rounded-xl hover:bg-blue-50/70 transition-colors">
                                        <div class="min-w-0 flex-1">
                                            <div class="text-xs font-bold text-slate-800 truncate" x-text="item.title"></div>
                                            <div class="text-[11px] text-slate-400 truncate" x-text="item.subtitle"></div>
                                        </div>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 shrink-0" x-text="item.badge"></span>
                                    </a>
                                </template>
                            </div>
                        </template>

                        <!-- Pengaduan -->
                        <template x-if="results.complaints.length > 0">
                            <div class="p-2">
                                <div class="px-2.5 py-1 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">Pengaduan Masyarakat</div>
                                <template x-for="item in results.complaints" :key="item.url">
                                    <a :href="item.url" class="flex items-center justify-between gap-2 px-2.5 py-2 rounded-xl hover:bg-blue-50/70 transition-colors">
                                        <div class="min-w-0 flex-1">
                                            <div class="text-xs font-bold text-slate-800 truncate" x-text="item.title"></div>
                                            <div class="text-[11px] text-slate-400 truncate" x-text="item.subtitle"></div>
                                        </div>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 shrink-0" x-text="item.badge"></span>
                                    </a>
                                </template>
                            </div>
                        </template>

                        <!-- Berita -->
                        <template x-if="results.posts.length > 0">
                            <div class="p-2">
                                <div class="px-2.5 py-1 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">Berita &amp; Pengumuman</div>
                                <template x-for="item in results.posts" :key="item.url">
                                    <a :href="item.url" class="flex items-center justify-between gap-2 px-2.5 py-2 rounded-xl hover:bg-blue-50/70 transition-colors">
                                        <div class="min-w-0 flex-1">
                                            <div class="text-xs font-bold text-slate-800 truncate" x-text="item.title"></div>
                                            <div class="text-[11px] text-slate-400 truncate" x-text="item.subtitle"></div>
                                        </div>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 shrink-0" x-text="item.badge"></span>
                                    </a>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Notification Bell Aktif -->
                @php
                    try {
                        $notifAdminId = Auth::user()?->id_user ?? Auth::id() ?? 'admin';
                        $notifPayload = \App\Http\Controllers\Admin\DashboardController::getAdminNotificationsPayload($notifAdminId);
                        $allPendingLetters = $notifPayload['allPendingLetters'];
                        $notifPendingLetters = $notifPayload['notifPendingLetters'];
                        $notifPendingLettersCount = $notifPayload['notifPendingLettersCount'];
                        $allEditedLetters = $notifPayload['allEditedLetters'];
                        $notifEditedLetters = $notifPayload['notifEditedLetters'];
                        $notifEditedLettersCount = $notifPayload['notifEditedLettersCount'];
                        $allUnreadComplaints = $notifPayload['allUnreadComplaints'];
                        $notifUnreadComplaints = $notifPayload['notifUnreadComplaints'];
                        $notifUnreadComplaintsCount = $notifPayload['notifUnreadComplaintsCount'];
                        $allUnverifiedCitizens = $notifPayload['allUnverifiedCitizens'];
                        $notifUnverifiedCitizens = $notifPayload['notifUnverifiedCitizens'];
                        $notifUnverifiedCitizensCount = $notifPayload['notifUnverifiedCitizensCount'];
                        $allUnreadNotifKeys = $notifPayload['allUnreadNotifKeys'];
                        $notifTotalCount = $notifPayload['notifTotalCount'];
                    } catch (\Throwable $e) {
                        \Illuminate\Support\Facades\Log::warning('[Admin Notif] Gagal memuat notifikasi: ' . $e->getMessage());
                        $allPendingLetters = collect();
                        $notifPendingLetters = collect();
                        $notifPendingLettersCount = 0;
                        $allEditedLetters = collect();
                        $notifEditedLetters = collect();
                        $notifEditedLettersCount = 0;
                        $allUnreadComplaints = collect();
                        $notifUnreadComplaints = collect();
                        $notifUnreadComplaintsCount = 0;
                        $allUnverifiedCitizens = collect();
                        $notifUnverifiedCitizens = collect();
                        $notifUnverifiedCitizensCount = 0;
                        $allUnreadNotifKeys = [];
                        $notifTotalCount = 0;
                    }
                @endphp
                <div
                    class="relative"
                    x-data="{
                        notifOpen: false,
                        readKeys: [],
                        allKeys: @js($allUnreadNotifKeys),
                        pendingLetterKeys: @js($allPendingLetters->pluck('notif_key')->values()->all()),
                        editedLetterKeys: @js($allEditedLetters->pluck('notif_key')->values()->all()),
                        complaintKeys: @js($allUnreadComplaints->pluck('notif_key')->values()->all()),
                        citizenKeys: @js($allUnverifiedCitizens->pluck('notif_key')->values()->all()),
                        isRead(key) {
                            return this.readKeys.includes(key);
                        },
                        get unreadCount() {
                            return this.allKeys.filter(k => !this.readKeys.includes(k)).length;
                        },
                        visibleCount(keys) {
                            return keys.filter(k => !this.readKeys.includes(k)).length;
                        },
                        async markRead(key) {
                            if (this.isRead(key)) return;
                            this.readKeys.push(key);
                            try {
                                await fetch('{{ route('admin.notifications.read') }}', {
                                    method: 'POST',
                                    keepalive: true,
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    body: JSON.stringify({ key })
                                });
                            } catch (e) {}
                        },
                        async markCategoryRead(keys) {
                            const keysToMark = (keys || []).filter(k => !this.readKeys.includes(k));
                            if (keysToMark.length === 0) return;
                            this.readKeys = [...new Set([...this.readKeys, ...keysToMark])];
                            try {
                                await fetch('{{ route('admin.notifications.read-all') }}', {
                                    method: 'POST',
                                    keepalive: true,
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    body: JSON.stringify({ keys: keysToMark })
                                });
                            } catch (e) {}
                        },
                        async markAllRead() {
                            await this.markCategoryRead(this.allKeys);
                        }
                    }"
                    @click.outside="notifOpen = false"
                    @keydown.escape.window="notifOpen = false"
                >
                    <button 
                        type="button" 
                        @click="notifOpen = !notifOpen"
                        class="w-10 h-10 rounded-2xl bg-slate-100/80 hover:bg-slate-200/70 border border-slate-200/70 text-slate-600 hover:text-slate-900 flex items-center justify-center transition-all relative cursor-pointer"
                        title="Notifikasi Masuk"
                    >
                        <i class="fa-regular fa-bell text-sm"></i>
                        <span
                            x-show="unreadCount > 0"
                            x-cloak
                            x-text="unreadCount > 99 ? '99+' : unreadCount"
                            class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-600 text-white text-[10px] font-black flex items-center justify-center shadow-sm ring-2 ring-white"
                        ></span>
                    </button>

                    <!-- Dropdown Panel Notifikasi -->
                    <div 
                        x-show="notifOpen" 
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="fixed inset-x-3 top-20 sm:inset-auto sm:absolute sm:right-0 sm:top-full sm:mt-2 w-auto sm:w-96 max-h-[calc(100vh-6rem)] flex flex-col rounded-2xl bg-white border border-slate-200 shadow-2xl z-50 overflow-hidden"
                    >
                        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between gap-2 bg-slate-50/70 shrink-0">
                            <div class="min-w-0">
                                <div class="text-xs font-black text-slate-900">Notifikasi Masuk</div>
                                <div class="text-[11px] text-slate-500">Surat, edit surat, validasi akun &amp; pengaduan</div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <button
                                    type="button"
                                    x-show="unreadCount > 0"
                                    x-cloak
                                    @click="markAllRead()"
                                    class="w-7 h-7 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 flex items-center justify-center text-xs transition-colors cursor-pointer"
                                    title="Baca semua"
                                    aria-label="Baca semua"
                                >
                                    <i class="fa-solid fa-check-double"></i>
                                </button>
                                <span
                                    class="px-2.5 py-1 rounded-full text-[10px] font-extrabold shrink-0"
                                    :class="unreadCount > 0 ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200'"
                                    x-text="unreadCount > 0 ? unreadCount + ' Perlu Aksi' : 'Semua Tertangani'"
                                ></span>
                            </div>
                        </div>

                        <div class="flex-1 min-h-0 overflow-y-auto overscroll-contain max-h-[60vh] sm:max-h-96 divide-y divide-slate-100">
                            <div x-show="unreadCount === 0" x-cloak class="p-6 text-center space-y-2">
                                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto">
                                    <i class="fa-solid fa-circle-check"></i>
                                </div>
                                <div class="text-xs font-bold text-slate-700">Tidak ada notifikasi baru</div>
                                <p class="text-[11px] text-slate-400">Semua notifikasi surat, edit surat, validasi akun, dan pengaduan sudah dibaca.</p>
                            </div>

                            @if($notifPendingLettersCount > 0)
                                <div class="p-2.5 space-y-1" x-show="visibleCount(pendingLetterKeys) > 0">
                                    <div class="px-2 py-1 flex flex-wrap items-center justify-between gap-2 text-[10px] font-extrabold text-amber-600 uppercase tracking-wider">
                                        <span>Surat Menunggu Verifikasi (<span x-text="visibleCount(pendingLetterKeys)"></span>)</span>
                                        <div class="flex items-center gap-2.5 shrink-0 normal-case">
                                            <button
                                                type="button"
                                                @click.stop="markCategoryRead(pendingLetterKeys)"
                                                class="px-2 py-0.5 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200/80 text-[10px] font-bold transition-colors cursor-pointer"
                                                title="Tandai semua notifikasi surat menunggu verifikasi sebagai sudah dibaca"
                                            >
                                                <i class="fa-solid fa-check mr-0.5 text-[9px]"></i>Baca semua
                                            </button>
                                            <a href="{{ route('admin.letters.index', ['status' => 'pending']) }}" class="text-blue-600 hover:underline font-bold">Lihat Semua</a>
                                        </div>
                                    </div>
                                    @foreach($notifPendingLetters as $nLetter)
                                        <div x-show="!isRead(@js($nLetter->notif_key))" class="flex items-start gap-2 px-2.5 py-2.5 rounded-xl hover:bg-amber-50/60 transition-colors group">
                                            <a href="{{ route('admin.letters.show', $nLetter->id) }}" @click="markRead(@js($nLetter->notif_key))" class="flex items-start gap-2.5 min-w-0 flex-1">
                                                <span class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-xs shrink-0 mt-0.5">
                                                    <i class="fa-regular fa-file-lines"></i>
                                                </span>
                                                <div class="min-w-0 flex-1 space-y-0.5">
                                                    <div class="text-xs font-bold text-slate-800 break-words leading-snug">{{ $nLetter->applicant_name }}</div>
                                                    <div class="text-[11px] text-slate-500 break-words leading-relaxed">{{ $nLetter->service_type_label }} &bull; {{ $nLetter->tracking_code }}</div>
                                                    <div class="text-[10px] text-slate-400 font-medium pt-0.5">
                                                        <i class="fa-regular fa-clock mr-1"></i>{{ $nLetter->created_at?->diffForHumans(short: true) }}
                                                    </div>
                                                </div>
                                            </a>
                                            <button
                                                type="button"
                                                @click.stop="markRead(@js($nLetter->notif_key))"
                                                class="shrink-0 mt-0.5 px-2 py-1 rounded-lg bg-white hover:bg-amber-100 text-slate-500 hover:text-amber-800 border border-slate-200 hover:border-amber-300 text-[10px] font-bold transition-colors cursor-pointer"
                                                title="Tandai sudah dibaca"
                                            >
                                                Baca
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if($notifEditedLettersCount > 0)
                                <div class="p-2.5 space-y-1" x-show="visibleCount(editedLetterKeys) > 0">
                                    <div class="px-2 py-1 flex flex-wrap items-center justify-between gap-2 text-[10px] font-extrabold text-violet-600 uppercase tracking-wider">
                                        <span>Edit / Perbaikan Surat (<span x-text="visibleCount(editedLetterKeys)"></span>)</span>
                                        <div class="flex items-center gap-2.5 shrink-0 normal-case">
                                            <button
                                                type="button"
                                                @click.stop="markCategoryRead(editedLetterKeys)"
                                                class="px-2 py-0.5 rounded-md bg-violet-50 hover:bg-violet-100 text-violet-700 border border-violet-200/80 text-[10px] font-bold transition-colors cursor-pointer"
                                                title="Tandai semua notifikasi edit surat sebagai sudah dibaca"
                                            >
                                                <i class="fa-solid fa-check mr-0.5 text-[9px]"></i>Baca semua
                                            </button>
                                            <a href="{{ route('admin.letters.index', ['status' => 'pending']) }}" class="text-blue-600 hover:underline font-bold">Lihat Semua</a>
                                        </div>
                                    </div>
                                    @foreach($notifEditedLetters as $eLetter)
                                        <div x-show="!isRead(@js($eLetter->notif_key))" class="flex items-start gap-2 px-2.5 py-2.5 rounded-xl hover:bg-violet-50/60 transition-colors group">
                                            <a href="{{ route('admin.letters.show', $eLetter->id) }}" @click="markRead(@js($eLetter->notif_key))" class="flex items-start gap-2.5 min-w-0 flex-1">
                                                <span class="w-7 h-7 rounded-lg bg-violet-100 text-violet-700 flex items-center justify-center text-xs shrink-0 mt-0.5">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </span>
                                                <div class="min-w-0 flex-1 space-y-0.5">
                                                    <div class="text-xs font-bold text-slate-800 break-words leading-snug">{{ $eLetter->applicant_name }}</div>
                                                    <div class="text-[11px] text-slate-500 break-words leading-relaxed">
                                                        {{ $eLetter->service_type_label }} &bull; {{ $eLetter->tracking_code }}
                                                    </div>
                                                    @if(!empty($eLetter->revision_notes))
                                                        <div class="text-[11px] text-violet-700 bg-violet-50 px-2 py-0.5 rounded-md line-clamp-1">
                                                            Catatan: {{ $eLetter->revision_notes }}
                                                        </div>
                                                    @endif
                                                    <div class="text-[10px] text-slate-400 font-medium pt-0.5">
                                                        <i class="fa-regular fa-clock mr-1"></i>{{ $eLetter->updated_at?->diffForHumans(short: true) }}
                                                    </div>
                                                </div>
                                            </a>
                                            <button
                                                type="button"
                                                @click.stop="markRead(@js($eLetter->notif_key))"
                                                class="shrink-0 mt-0.5 px-2 py-1 rounded-lg bg-white hover:bg-violet-100 text-slate-500 hover:text-violet-800 border border-slate-200 hover:border-violet-300 text-[10px] font-bold transition-colors cursor-pointer"
                                                title="Tandai sudah dibaca"
                                            >
                                                Baca
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if($notifUnreadComplaintsCount > 0)
                                <div class="p-2.5 space-y-1" x-show="visibleCount(complaintKeys) > 0">
                                    <div class="px-2 py-1 flex flex-wrap items-center justify-between gap-2 text-[10px] font-extrabold text-rose-600 uppercase tracking-wider">
                                        <span>Pengaduan Baru (<span x-text="visibleCount(complaintKeys)"></span>)</span>
                                        <div class="flex items-center gap-2.5 shrink-0 normal-case">
                                            <button
                                                type="button"
                                                @click.stop="markCategoryRead(complaintKeys)"
                                                class="px-2 py-0.5 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200/80 text-[10px] font-bold transition-colors cursor-pointer"
                                                title="Tandai semua notifikasi pengaduan baru sebagai sudah dibaca"
                                            >
                                                <i class="fa-solid fa-check mr-0.5 text-[9px]"></i>Baca semua
                                            </button>
                                            <a href="{{ route('admin.complaints.index', ['status' => 'unread']) }}" class="text-blue-600 hover:underline font-bold">Lihat Semua</a>
                                        </div>
                                    </div>
                                    @foreach($notifUnreadComplaints as $nComplaint)
                                        <div x-show="!isRead(@js($nComplaint->notif_key))" class="flex items-start gap-2 px-2.5 py-2.5 rounded-xl hover:bg-rose-50/60 transition-colors group">
                                            <a href="{{ route('admin.complaints.show', $nComplaint->id) }}" @click="markRead(@js($nComplaint->notif_key))" class="flex items-start gap-2.5 min-w-0 flex-1">
                                                <span class="w-7 h-7 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center text-xs shrink-0 mt-0.5">
                                                    <i class="fa-regular fa-comment-dots"></i>
                                                </span>
                                                <div class="min-w-0 flex-1 space-y-0.5">
                                                    <div class="text-xs font-bold text-slate-800 break-words leading-snug">{{ $nComplaint->category ?: 'Pengaduan Masyarakat' }}</div>
                                                    <div class="text-[11px] text-slate-500 break-words leading-relaxed">{{ $nComplaint->sender_name ?: 'Warga' }} &bull; {{ $nComplaint->ticket_number }}</div>
                                                    <div class="text-[10px] text-slate-400 font-medium pt-0.5">
                                                        <i class="fa-regular fa-clock mr-1"></i>{{ $nComplaint->created_at?->diffForHumans(short: true) }}
                                                    </div>
                                                </div>
                                            </a>
                                            <button
                                                type="button"
                                                @click.stop="markRead(@js($nComplaint->notif_key))"
                                                class="shrink-0 mt-0.5 px-2 py-1 rounded-lg bg-white hover:bg-rose-100 text-slate-500 hover:text-rose-800 border border-slate-200 hover:border-rose-300 text-[10px] font-bold transition-colors cursor-pointer"
                                                title="Tandai sudah dibaca"
                                            >
                                                Baca
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if($notifUnverifiedCitizensCount > 0)
                                <div class="p-2.5 space-y-1" x-show="visibleCount(citizenKeys) > 0">
                                    <div class="px-2 py-1 flex flex-wrap items-center justify-between gap-2 text-[10px] font-extrabold text-indigo-600 uppercase tracking-wider">
                                        <span>Validasi Akun Warga (<span x-text="visibleCount(citizenKeys)"></span>)</span>
                                        <div class="flex items-center gap-2.5 shrink-0 normal-case">
                                            <button
                                                type="button"
                                                @click.stop="markCategoryRead(citizenKeys)"
                                                class="px-2 py-0.5 rounded-md bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200/80 text-[10px] font-bold transition-colors cursor-pointer"
                                                title="Tandai semua notifikasi validasi akun sebagai sudah dibaca"
                                            >
                                                <i class="fa-solid fa-check mr-0.5 text-[9px]"></i>Baca semua
                                            </button>
                                            <a href="{{ route('admin.citizens', ['status' => 'perlu_validasi']) }}" class="text-blue-600 hover:underline font-bold">Lihat Semua</a>
                                        </div>
                                    </div>
                                    @foreach($notifUnverifiedCitizens as $nCitizen)
                                        @php
                                            $citizenStatus = $nCitizen->status_raw ?? ($nCitizen->masyarakat?->status_verifikasi ?? 'perlu_validasi');
                                            $citizenStatusLabel = $nCitizen->status_label ?? ($citizenStatus === 'perlu_perbaikan' ? 'Perlu Perbaikan' : 'Perlu Validasi');
                                            $citizenTime = $nCitizen->masyarakat?->updated_at ?? $nCitizen->updated_at ?? $nCitizen->created_at;
                                        @endphp
                                        <div x-show="!isRead(@js($nCitizen->notif_key))" class="flex items-start gap-2 px-2.5 py-2.5 rounded-xl hover:bg-indigo-50/60 transition-colors group">
                                            <a href="{{ route('admin.citizens', ['status' => $citizenStatus, 'search' => $nCitizen->nama ?: $nCitizen->name]) }}" @click="markRead(@js($nCitizen->notif_key))" class="flex items-start gap-2.5 min-w-0 flex-1">
                                                <span class="w-7 h-7 rounded-lg {{ ($nCitizen->is_repaired ?? false) ? 'bg-emerald-100 text-emerald-700' : 'bg-indigo-100 text-indigo-700' }} flex items-center justify-center text-xs shrink-0 mt-0.5">
                                                    <i class="fa-solid {{ ($nCitizen->is_repaired ?? false) ? 'fa-user-pen' : 'fa-user-check' }}"></i>
                                                </span>
                                                <div class="min-w-0 flex-1 space-y-0.5">
                                                    <div class="flex flex-wrap items-center gap-1.5">
                                                        <span class="text-xs font-bold text-slate-800 break-words leading-snug">{{ $nCitizen->nama ?: $nCitizen->name }}</span>
                                                        @if($nCitizen->is_google ?? false)
                                                            <span class="px-1.5 py-0.5 rounded bg-sky-50 text-sky-700 border border-sky-200 text-[9px] font-extrabold">Google</span>
                                                        @endif
                                                        @if($nCitizen->is_repaired ?? false)
                                                            <span class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200 text-[9px] font-extrabold">Profil Diperbaiki</span>
                                                        @endif
                                                    </div>
                                                    <div class="text-[11px] text-slate-500 break-words leading-relaxed">
                                                        {{ $citizenStatusLabel }}
                                                        @if($nCitizen->masyarakat?->nik)
                                                            &bull; NIK {{ $nCitizen->masyarakat->nik }}
                                                        @endif
                                                    </div>
                                                    <div class="text-[10px] text-slate-400 font-medium pt-0.5">
                                                        <i class="fa-regular fa-clock mr-1"></i>{{ $citizenTime?->diffForHumans(short: true) }}
                                                    </div>
                                                </div>
                                            </a>
                                            <button
                                                type="button"
                                                @click.stop="markRead(@js($nCitizen->notif_key))"
                                                class="shrink-0 mt-0.5 px-2 py-1 rounded-lg bg-white hover:bg-indigo-100 text-slate-500 hover:text-indigo-800 border border-slate-200 hover:border-indigo-300 text-[10px] font-bold transition-colors cursor-pointer"
                                                title="Tandai sudah dibaca"
                                            >
                                                Baca
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="px-4 py-2.5 border-t border-slate-100 bg-slate-50/70 flex items-center justify-between gap-2 text-[11px] font-bold shrink-0">
                            <a href="{{ route('admin.letters.index') }}" class="text-blue-600 hover:underline">Antrean Surat &rarr;</a>
                            <a href="{{ route('admin.complaints.index') }}" class="text-slate-600 hover:text-blue-600 hover:underline">Pengaduan &rarr;</a>
                        </div>
                    </div>
                </div>

                <!-- User Administrator Pill Button (Desktop) -->
                <div class="hidden lg:block relative" x-data="{ userMenu: false }">
                    <button 
                        type="button" 
                        @click="userMenu = !userMenu" 
                        class="px-3.5 py-2 rounded-2xl bg-[#EEF4FB] hover:bg-[#E2ECF9] border border-blue-200/70 text-blue-700 font-extrabold text-xs flex items-center gap-2 transition-all shadow-2xs"
                    >
                        @if($activeAdminAvatar)
                            <img src="{{ $activeAdminAvatar }}" alt="{{ $adminDisplayName }}" class="w-5 h-5 rounded-full object-cover border border-blue-300">
                        @else
                            <i class="fa-solid fa-user-shield text-xs text-blue-600"></i>
                        @endif
                        <span class="max-w-[130px] truncate">{{ $adminDisplayName }}</span>
                        <i class="fa-solid fa-chevron-down text-[9px] text-blue-500 transition-transform duration-200" :class="{ 'rotate-180': userMenu }"></i>
                    </button>

                    <!-- User Dropdown Popover -->
                    <div 
                        x-show="userMenu" 
                        x-cloak 
                        @click.outside="userMenu = false"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="absolute right-0 mt-2 w-56 bg-white border border-slate-200/90 rounded-2xl shadow-xl py-2 px-1 text-xs font-semibold text-slate-700 z-50"
                    >
                        <div class="px-3 py-2 border-b border-slate-100 mb-1">
                            <div class="font-extrabold text-slate-900 truncate">{{ $adminDisplayName }}</div>
                            <div class="text-[10px] text-slate-400 font-normal truncate">{{ $adminDisplayEmail }}</div>
                        </div>
                        <a href="{{ route('admin.account.profile') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-blue-50 text-slate-700 hover:text-blue-700 transition-colors">
                            <i class="fa-solid fa-user-shield text-blue-600 w-4"></i>
                            <span>Profil Admin</span>
                        </a>
                        <div class="border-t border-slate-100 my-1"></div>
                        <button 
                            type="button" 
                            @click="showConfirmModal({
                                title: 'Konfirmasi Keluar Administrator',
                                message: 'Apakah Anda yakin ingin keluar dari sesi Administrator Kecamatan Mallusetasi?',
                                confirmText: 'Ya, Keluar',
                                confirmType: 'danger',
                                icon: 'fa-power-off',
                                formAction: '{{ route('admin.logout') }}',
                                formMethod: 'POST'
                            })"
                            class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-rose-600 hover:bg-rose-50 transition-colors text-left font-bold cursor-pointer"
                        >
                            <i class="fa-solid fa-power-off w-4"></i>
                            <span>Keluar</span>
                        </button>
                    </div>
                </div>

            </div>

        </header>

        <!-- PAGE CONTENT CONTAINER -->
        <main class="flex-1 p-6 sm:p-10 space-y-8 max-w-[1600px] w-full">
            {{-- Global Alerts & Validation Errors --}}
            @include('admin.partials.alert')

            @yield('content')
        </main>

    </div>

    {{-- Global Confirmation Modal & Fullscreen Loading Screen --}}
    @include('admin.partials.modal-confirm')
    @include('admin.partials.loading-screen')
    @stack('modals')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Pindahkan modal-modal fixed berstatus teleport-body ke body utama agar tidak terpotong oleh header/sidebar
            document.querySelectorAll('[data-teleport-body="true"], #revokeModal, #ttePinModal').forEach(function(el) {
                if (el && el.parentElement !== document.body) {
                    document.body.appendChild(el);
                }
            });
        });
    </script>

    <!-- AOS (Animate On Scroll) JS -->
    <script src="{{ asset('vendor/aos/aos.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof AOS !== 'undefined') {
                AOS.init({
                    duration: 700,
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
    {{-- Native Browser Notification & Polling Real-Time Admin --}}
    @include('partials.browser-notification')
    <script>
        (function () {
            const ADMIN_CHECK_URL = @json(route('admin.notifications.status-check'));
            let adminPolling = false;

            function getSeenKeysStoreKey() {
                const device = window.mallusetasiBrowserNotif ? window.mallusetasiBrowserNotif.getDeviceType() : 'desktop';
                return 'mallusetasi_admin_seen_alerts_' + device;
            }

            function getSeenAlerts() {
                try {
                    const raw = localStorage.getItem(getSeenKeysStoreKey());
                    const parsed = JSON.parse(raw || '[]');
                    return Array.isArray(parsed) ? parsed : [];
                } catch (e) {
                    return [];
                }
            }

            function saveSeenAlerts(keys) {
                localStorage.setItem(getSeenKeysStoreKey(), JSON.stringify(keys.slice(-200)));
            }

            async function pollAdminNotifications() {
                if (adminPolling) return;
                adminPolling = true;
                try {
                    const res = await fetch(ADMIN_CHECK_URL, {
                        method: 'GET',
                        credentials: 'same-origin',
                        headers: { 'Accept': 'application/json' }
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    if (!data || !Array.isArray(data.alerts)) return;

                    if (window.mallusetasiBrowserNotif && window.mallusetasiBrowserNotif.isActive()) {
                        const seen = getSeenAlerts();
                        const nextSeen = [...seen];

                        data.alerts.forEach((alert) => {
                            if (alert && alert.key && !nextSeen.includes(alert.key)) {
                                nextSeen.push(alert.key);
                                window.mallusetasiBrowserNotif.send(
                                    alert.title || 'Notifikasi Admin Kecamatan Mallusetasi',
                                    alert.body || '',
                                    alert.url || @json(route('admin.dashboard')),
                                    alert.key
                                );
                            }
                        });

                        saveSeenAlerts(nextSeen);
                    }
                } catch (e) {
                } finally {
                    adminPolling = false;
                }
            }

            document.addEventListener('DOMContentLoaded', function () {
                pollAdminNotifications();
                setInterval(pollAdminNotifications, 15000);
            });

            document.addEventListener('visibilitychange', function () {
                if (document.visibilityState === 'visible') {
                    pollAdminNotifications();
                }
            });

            window.addEventListener('mallusetasi-notif-updated', function () {
                pollAdminNotifications();
            });
        })();
    </script>
</body>
</html>
