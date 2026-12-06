@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Dashboard')

@section('content')
<div class="space-y-8" x-data="{ currentPeriod: '7d', showExportModal: false, periodStats: {{ json_encode($periodStats) }} }">

    <!-- ============================================================ -->
    <!-- 1. BANNER PUSAT KENDALI ADMIN (1:1 SESUAI SCREENSHOT MOCKUP) -->
    <!-- ============================================================ -->
    <div class="bg-white border border-slate-200/80 rounded-2xl sm:rounded-[32px] p-4 sm:p-8 lg:p-10 shadow-xs relative overflow-hidden" data-aos="fade-down" data-aos-duration="700">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 lg:gap-8 items-start lg:items-center">
            
            <!-- Kolom Kiri: Sapaan & Status Sistem -->
            <div class="lg:col-span-8 flex flex-col gap-3 sm:gap-4 min-w-0">
                <!-- Badge Kicker -->
                <div class="inline-flex items-center gap-2 px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-[#EEF4FB] text-blue-600 font-extrabold text-[11px] sm:text-xs w-fit max-w-full">
                    <i class="fa-solid fa-table-cells-large text-[11px] sm:text-xs shrink-0"></i>
                    <span class="truncate">PUSAT KENDALI ADMIN</span>
                </div>

                <!-- Judul Utama -->
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-slate-900 tracking-tight leading-snug sm:leading-tight break-words">
                    Kelola layanan lebih cerdas.
                </h2>

                <!-- Deskripsi -->
                <p class="text-slate-500 text-xs sm:text-sm max-w-xl font-normal leading-relaxed break-words">
                    Semua aktivitas pelayanan, antrean, dan tindak lanjut terpantau dalam satu ruang kerja.
                </p>
            </div>

            <!-- Kolom Kanan: Card Ringkasan Operasional Sesuai Mockup -->
            <div class="lg:col-span-4 border-t border-slate-100 pt-4 sm:pt-5 lg:border-t-0 lg:pt-0 lg:border-l lg:border-slate-100 lg:pl-8 space-y-3.5 sm:space-y-4 min-w-0">
                <div class="min-w-0">
                    <div class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1.5">
                        RINGKASAN OPERASIONAL
                    </div>
                    <div class="flex items-center gap-2 text-xs sm:text-sm font-extrabold text-slate-900 min-w-0">
                        <i class="fa-regular fa-calendar text-slate-600 shrink-0"></i>
                        <span class="break-words min-w-0">{{ $stats['operational_date'] ?? 'Rabu, 28 Oktober 2026' }}</span>
                    </div>
                </div>

                <!-- Box Mini Prioritas Hari Ini -->
                <div class="p-3.5 sm:p-4 rounded-2xl bg-[#F8FAFD] border border-blue-100/70 min-w-0">
                    <div class="flex flex-wrap items-center justify-between gap-1.5 text-xs text-slate-400 font-medium">
                        <span>Prioritas hari ini</span>
                        @if(($stats['priority_count'] ?? 0) > 0)
                            <a href="{{ route('admin.letters.index', ['status' => 'pending']) }}" class="text-[11px] font-bold text-amber-600 hover:underline flex items-center gap-1.5 shrink-0">
                                <i class="fa-solid fa-clock text-[10px]"></i>
                                <span>{{ $stats['priority_count'] }} Menunggu</span>
                            </a>
                        @else
                            <span class="text-[11px] font-bold text-emerald-600 flex items-center gap-1 shrink-0">
                                <i class="fa-solid fa-check text-[10px]"></i> Tertangani
                            </span>
                        @endif
                    </div>
                    <div class="text-xs sm:text-sm font-black text-slate-900 mt-1 leading-snug break-words">Tinjau antrean surat &amp; aduan warga</div>
                </div>

                <!-- Tombol Buka Daftar Pengajuan & Pengaduan -->
                <div class="flex flex-wrap sm:flex-nowrap items-stretch gap-2">
                    <a 
                        href="{{ route('admin.letters.index') }}" 
                        class="flex-1 min-w-[120px] py-2.5 sm:py-3 px-3 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs flex items-center justify-between gap-2 shadow-md shadow-blue-500/20 hover:shadow-lg transition-all"
                        title="Buka Daftar Surat"
                    >
                        <span class="truncate">Antrean Surat</span>
                        <i class="fa-solid fa-file-lines text-xs shrink-0"></i>
                    </a>

                    <a 
                        href="{{ route('admin.complaints.index') }}" 
                        class="flex-1 min-w-[110px] py-2.5 sm:py-3 px-3 rounded-2xl bg-[#EEF4FB] hover:bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-between gap-2 transition-all"
                        title="Buka Pengaduan Masyarakat"
                    >
                        <span class="truncate">Pengaduan</span>
                        <i class="fa-regular fa-comment-dots text-xs shrink-0"></i>
                    </a>

                    <!-- Tombol Cepat Ekspor Data Warga (Sesuai Mockup 2) -->
                    <button 
                        type="button" 
                        @click="showExportModal = true"
                        class="w-10 h-10 sm:w-11 sm:h-11 rounded-2xl border border-blue-200 bg-[#EEF4FB] hover:bg-blue-100 text-blue-700 flex items-center justify-center transition-colors shrink-0"
                        title="Ekspor Data Warga"
                    >
                        <i class="fa-solid fa-cloud-arrow-down text-sm"></i>
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- ============================================================ -->
    <!-- 2. SECTION IKHTISAR PELAYANAN & 4 KARTU METRIK STATISTIK     -->
    <!-- ============================================================ -->
    <div class="space-y-6">
        
        <!-- Header Section & Filter Periode -->
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest mb-1">
                    LIVE OPERATIONS / RINGKASAN KINERJA
                </div>
                <h3 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                    Ikhtisar pelayanan
                </h3>
                <p class="text-slate-500 text-xs sm:text-sm mt-0.5">
                    Metrik penting, antrean kerja, dan performa pelayanan dalam satu tampilan.
                </p>
            </div>

            <!-- Filter Tabs Periode Sesuai Mockup -->
            <div class="flex w-full sm:w-auto sm:inline-flex items-center p-1 rounded-2xl bg-white border border-slate-200/80 shadow-2xs">
                <button 
                    type="button" 
                    @click="currentPeriod = '1d'" 
                    :class="currentPeriod === '1d' ? 'bg-blue-600 text-white font-bold shadow-xs' : 'text-slate-600 hover:text-slate-900 font-semibold'" 
                    class="flex-1 sm:flex-none text-center px-4 py-2 rounded-xl text-xs transition-all cursor-pointer"
                >
                    Hari ini
                </button>
                <button 
                    type="button" 
                    @click="currentPeriod = '7d'" 
                    :class="currentPeriod === '7d' ? 'bg-blue-600 text-white font-bold shadow-xs' : 'text-slate-600 hover:text-slate-900 font-semibold'" 
                    class="flex-1 sm:flex-none text-center px-4 py-2 rounded-xl text-xs transition-all cursor-pointer"
                >
                    7 Hari
                </button>
                <button 
                    type="button" 
                    @click="currentPeriod = '30d'" 
                    :class="currentPeriod === '30d' ? 'bg-blue-600 text-white font-bold shadow-xs' : 'text-slate-600 hover:text-slate-900 font-semibold'" 
                    class="flex-1 sm:flex-none text-center px-4 py-2 rounded-xl text-xs transition-all cursor-pointer"
                >
                    30 Hari
                </button>
            </div>
        </div>

        <!-- 4 Grid Kartu Metrik Dinamis Berdasarkan Tab Periode -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" data-aos="fade-up">
            
            <!-- Card 1: Total Pengajuan -->
            <div class="relative bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs hover:shadow-xl hover:border-blue-300 transition-all duration-300 group overflow-hidden flex flex-col justify-between">
                <div class="absolute -top-12 -right-12 w-36 h-36 bg-blue-500/10 rounded-full blur-2xl pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
                <a href="{{ route('admin.letters.index') }}" class="absolute inset-0 z-10" aria-label="Total pengajuan"></a>
                <div>
                    <div class="flex items-center justify-between gap-4 mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-blue-600 bg-gradient-to-br from-blue-600 to-indigo-600 shadow-blue-500/25 ring-blue-500/10 text-white flex items-center justify-center text-xl shadow-lg ring-4 group-hover:scale-110 group-hover:-rotate-3 transition-all duration-300">
                            <i class="fa-solid fa-file-lines"></i>
                        </div>
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black tracking-wide border bg-emerald-50 text-emerald-700 border-emerald-200/60">
                            <i class="fa-solid fa-arrow-trend-up text-[11px]"></i>
                            <span x-text="periodStats[currentPeriod]?.growth_rate ?? '{{ $stats['growth_rate'] }}'">{{ $stats['growth_rate'] }}</span>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Total pengajuan</h3>
                        <div class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight tabular-nums" x-text="periodStats[currentPeriod]?.total ?? '{{ $stats['total_letters'] }}'">
                            {{ $stats['total_letters'] }}
                        </div>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <span class="truncate font-medium">Surat & aduan masyarakat</span>
                    <i class="fa-solid fa-arrow-right text-[11px] text-slate-400 group-hover:text-blue-600 group-hover:translate-x-1 transition-all duration-200"></i>
                </div>
            </div>

            <!-- Card 2: Menunggu Verifikasi -->
            <div class="relative bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs hover:shadow-xl hover:border-amber-300 transition-all duration-300 group overflow-hidden flex flex-col justify-between">
                <div class="absolute -top-12 -right-12 w-36 h-36 bg-amber-500/10 rounded-full blur-2xl pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
                <a href="{{ route('admin.letters.index', ['status' => 'pending']) }}" class="absolute inset-0 z-10" aria-label="Menunggu verifikasi"></a>
                <div>
                    <div class="flex items-center justify-between gap-4 mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-amber-500 bg-gradient-to-br from-amber-500 to-orange-600 shadow-amber-500/25 ring-amber-500/10 text-white flex items-center justify-center text-xl shadow-lg ring-4 group-hover:scale-110 group-hover:-rotate-3 transition-all duration-300">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border bg-amber-50 text-amber-700 border-amber-200/60">
                            <span x-text="(periodStats[currentPeriod]?.priority_count ?? '{{ $stats['priority_count'] }}') + ' prioritas'">
                                {{ $stats['priority_count'] }} prioritas
                            </span>
                        </span>
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Menunggu verifikasi</h3>
                        <div class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight tabular-nums" x-text="periodStats[currentPeriod]?.pending ?? '{{ $stats['pending_letters'] }}'">
                            {{ $stats['pending_letters'] }}
                        </div>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <span class="truncate font-medium">Perlu ditindaklanjuti staf</span>
                    <i class="fa-solid fa-arrow-right text-[11px] text-slate-400 group-hover:text-amber-600 group-hover:translate-x-1 transition-all duration-200"></i>
                </div>
            </div>

            <!-- Card 3: Sedang Diproses -->
            <div class="relative bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs hover:shadow-xl hover:border-indigo-300 transition-all duration-300 group overflow-hidden flex flex-col justify-between">
                <div class="absolute -top-12 -right-12 w-36 h-36 bg-indigo-500/10 rounded-full blur-2xl pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
                <a href="{{ route('admin.letters.index', ['status' => 'processing']) }}" class="absolute inset-0 z-10" aria-label="Sedang diproses"></a>
                <div>
                    <div class="flex items-center justify-between gap-4 mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-indigo-600 bg-gradient-to-br from-indigo-600 to-blue-600 shadow-indigo-500/25 ring-indigo-500/10 text-white flex items-center justify-center text-xl shadow-lg ring-4 group-hover:scale-110 group-hover:-rotate-3 transition-all duration-300">
                            <i class="fa-solid fa-wave-square"></i>
                        </div>
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black tracking-wide border bg-blue-50 text-blue-700 border-blue-200/60">
                            <span x-text="periodStats[currentPeriod]?.daily_growth ?? '{{ $stats['daily_growth'] }}'">{{ $stats['daily_growth'] }}</span>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Sedang diproses</h3>
                        <div class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight tabular-nums" x-text="periodStats[currentPeriod]?.processing ?? '{{ $stats['processing_letters'] }}'">
                            {{ $stats['processing_letters'] }}
                        </div>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <span class="truncate font-medium">Dalam penanganan operator</span>
                    <i class="fa-solid fa-arrow-right text-[11px] text-slate-400 group-hover:text-indigo-600 group-hover:translate-x-1 transition-all duration-200"></i>
                </div>
            </div>

            <!-- Card 4: Layanan Selesai -->
            <div class="relative bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs hover:shadow-xl hover:border-emerald-300 transition-all duration-300 group overflow-hidden flex flex-col justify-between">
                <div class="absolute -top-12 -right-12 w-36 h-36 bg-emerald-500/10 rounded-full blur-2xl pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
                <a href="{{ route('admin.letters.index', ['status' => 'completed']) }}" class="absolute inset-0 z-10" aria-label="Layanan selesai"></a>
                <div>
                    <div class="flex items-center justify-between gap-4 mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-500 bg-gradient-to-br from-emerald-500 to-teal-600 shadow-emerald-500/25 ring-emerald-500/10 text-white flex items-center justify-center text-xl shadow-lg ring-4 group-hover:scale-110 group-hover:-rotate-3 transition-all duration-300">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black tracking-wide border bg-emerald-50 text-emerald-700 border-emerald-200/60">
                            <span x-text="periodStats[currentPeriod]?.completion_rate ?? '{{ $stats['completion_rate'] }}'">{{ $stats['completion_rate'] }}</span>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Layanan selesai</h3>
                        <div class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight tabular-nums" x-text="periodStats[currentPeriod]?.completed ?? '{{ $stats['completed_letters'] }}'">
                            {{ $stats['completed_letters'] }}
                        </div>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <span class="truncate font-medium">Telah diterbitkan & memiliki Tanda Tangan Elektronik Tanda Tangan Elektronik (Tanda Tangan Elektronik (TTE))</span>
                    <i class="fa-solid fa-arrow-right text-[11px] text-slate-400 group-hover:text-emerald-600 group-hover:translate-x-1 transition-all duration-200"></i>
                </div>
            </div>

        </div>

    </div>

    </div>

    <!-- ============================================================ -->
    <!-- 3. RINGKASAN DATA SELURUH MENU SIDEBAR (COMMAND HUB)         -->
    <!-- ============================================================ -->
    <div class="space-y-6" data-aos="fade-up">
        
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 border-b border-slate-200/80 pb-4">
            <div>
                <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest mb-1 flex items-center gap-2">
                    <i class="fa-solid fa-layer-group"></i>
                    <span>NAVIGASI & INTEGRASI SISTEM</span>
                </div>
                <h3 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                    Ringkasan Semua Menu Sidebar
                </h3>
                <p class="text-slate-500 text-xs sm:text-sm mt-0.5">
                    Data ringkas dan status operasional real-time dari seluruh modul administrasi portal.
                </p>
            </div>
            <div class="text-xs font-semibold text-slate-500 flex items-center gap-2">
                <i class="fa-solid fa-layer-group text-emerald-600 text-xs"></i>
                <span>11 Modul Terhubung</span>
            </div>
        </div>

        <!-- 1. GRUP: PELAYANAN MASYARAKAT -->
        <div class="space-y-3">
            <div class="text-xs font-extrabold text-slate-400 uppercase tracking-wider flex items-center gap-2">
                <span class="w-1.5 h-4 bg-blue-600 rounded-full"></span>
                <span>Pelayanan Masyarakat</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                
                <!-- Card 1: Pengajuan Surat -->
                <div class="relative bg-white border border-slate-200/80 rounded-3xl p-6 shadow-xs hover:shadow-xl hover:border-blue-300 transition-all duration-300 group overflow-hidden flex flex-col justify-between">
                    <div class="absolute -top-12 -right-12 w-36 h-36 bg-blue-500/10 rounded-full blur-2xl pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-600 shadow-blue-500/25 ring-blue-500/10 text-white flex items-center justify-center text-xl shadow-lg ring-4 group-hover:scale-110 group-hover:-rotate-3 transition-all duration-300 shrink-0">
                                <i class="fa-regular fa-file-lines"></i>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-bold border {{ ($menuSummaries['letters']['pending'] ?? 0) > 0 ? 'bg-amber-50 text-amber-700 border-amber-200/60' : 'bg-slate-100 text-slate-600 border-slate-200/60' }}">
                                {{ $menuSummaries['letters']['pending'] ?? 0 }} Pending
                            </span>
                        </div>
                        <h4 class="text-base font-black text-slate-900 tracking-tight">Pengajuan Surat</h4>
                        <p class="text-xs text-slate-500 mt-1">Layanan surat administrasi & perizinan warga.</p>
                        
                        <div class="grid grid-cols-3 gap-2 mt-4 pt-4 border-t border-slate-100 text-center">
                            <div class="bg-slate-50 rounded-xl p-2">
                                <div class="text-[10px] text-slate-400 font-medium">Pending</div>
                                <div class="text-sm font-black text-amber-600">{{ $menuSummaries['letters']['pending'] ?? 0 }}</div>
                            </div>
                            <div class="bg-slate-50 rounded-xl p-2">
                                <div class="text-[10px] text-slate-400 font-medium">Proses</div>
                                <div class="text-sm font-black text-blue-600">{{ $menuSummaries['letters']['processing'] ?? 0 }}</div>
                            </div>
                            <div class="bg-slate-50 rounded-xl p-2">
                                <div class="text-[10px] text-slate-400 font-medium">Selesai</div>
                                <div class="text-sm font-black text-emerald-600">{{ $menuSummaries['letters']['completed'] ?? 0 }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="relative z-10 pt-3 mt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="font-semibold text-slate-500">Total: {{ $menuSummaries['letters']['total'] ?? 0 }} Surat</span>
                        <a href="{{ route('admin.letters.index') }}" class="font-bold text-blue-600 hover:text-blue-700 flex items-center gap-1.5 group/link">
                            <span>Buka Menu</span>
                            <i class="fa-solid fa-arrow-right text-[11px] group-hover/link:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <!-- Card 2: Pengaduan Masyarakat -->
                <div class="relative bg-white border border-slate-200/80 rounded-3xl p-6 shadow-xs hover:shadow-xl hover:border-rose-300 transition-all duration-300 group overflow-hidden flex flex-col justify-between">
                    <div class="absolute -top-12 -right-12 w-36 h-36 bg-rose-500/10 rounded-full blur-2xl pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-rose-500 to-red-600 shadow-rose-500/25 ring-rose-500/10 text-white flex items-center justify-center text-xl shadow-lg ring-4 group-hover:scale-110 group-hover:-rotate-3 transition-all duration-300 shrink-0">
                                <i class="fa-regular fa-comment-dots"></i>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-bold border {{ ($menuSummaries['complaints']['unread'] ?? 0) > 0 ? 'bg-rose-50 text-rose-700 border-rose-200/60' : 'bg-slate-100 text-slate-600 border-slate-200/60' }}">
                                {{ $menuSummaries['complaints']['unread'] ?? 0 }} Belum Dibaca
                            </span>
                        </div>
                        <h4 class="text-base font-black text-slate-900 tracking-tight">Pengaduan Masyarakat</h4>
                        <p class="text-xs text-slate-500 mt-1">Aspirasi, keluhan sarana, dan laporan warga.</p>
                        
                        <div class="grid grid-cols-3 gap-2 mt-4 pt-4 border-t border-slate-100 text-center">
                            <div class="bg-slate-50 rounded-xl p-2">
                                <div class="text-[10px] text-slate-400 font-medium">Baru</div>
                                <div class="text-sm font-black text-rose-600">{{ $menuSummaries['complaints']['unread'] ?? 0 }}</div>
                            </div>
                            <div class="bg-slate-50 rounded-xl p-2">
                                <div class="text-[10px] text-slate-400 font-medium">Ditanggapi</div>
                                <div class="text-sm font-black text-blue-600">{{ $menuSummaries['complaints']['read'] ?? 0 }}</div>
                            </div>
                            <div class="bg-slate-50 rounded-xl p-2">
                                <div class="text-[10px] text-slate-400 font-medium">Tuntas</div>
                                <div class="text-sm font-black text-emerald-600">{{ $menuSummaries['complaints']['followed_up'] ?? 0 }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="relative z-10 pt-3 mt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="font-semibold text-slate-500">Total: {{ $menuSummaries['complaints']['total'] ?? 0 }} Aduan</span>
                        <a href="{{ route('admin.complaints.index') }}" class="font-bold text-rose-600 hover:text-rose-700 flex items-center gap-1.5 group/link">
                            <span>Buka Menu</span>
                            <i class="fa-solid fa-arrow-right text-[11px] group-hover/link:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <!-- Card 3: Data Masyarakat -->
                <div class="relative bg-white border border-slate-200/80 rounded-3xl p-6 shadow-xs hover:shadow-xl hover:border-indigo-300 transition-all duration-300 group overflow-hidden flex flex-col justify-between">
                    <div class="absolute -top-12 -right-12 w-36 h-36 bg-indigo-500/10 rounded-full blur-2xl pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-600 to-blue-600 shadow-indigo-500/25 ring-indigo-500/10 text-white flex items-center justify-center text-xl shadow-lg ring-4 group-hover:scale-110 group-hover:-rotate-3 transition-all duration-300 shrink-0">
                                <i class="fa-solid fa-user-group"></i>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/60">
                                {{ $menuSummaries['citizens']['villages'] ?? 8 }} Wilayah
                            </span>
                        </div>
                        <h4 class="text-base font-black text-slate-900 tracking-tight">Data Masyarakat</h4>
                        <p class="text-xs text-slate-500 mt-1">Direktori kependudukan dan akun warga portal.</p>
                        
                        <div class="grid grid-cols-2 gap-2 mt-4 pt-4 border-t border-slate-100 text-center">
                            <div class="bg-slate-50 rounded-xl p-2">
                                <div class="text-[10px] text-slate-400 font-medium">Validasi NIK</div>
                                <div class="text-sm font-black text-emerald-600">{{ $menuSummaries['citizens']['verified'] ?? 0 }} Warga</div>
                            </div>
                            <div class="bg-slate-50 rounded-xl p-2">
                                <div class="text-[10px] text-slate-400 font-medium">Perlu Validasi</div>
                                <div class="text-sm font-black text-amber-600">{{ $menuSummaries['citizens']['unverified'] ?? 0 }} Warga</div>
                            </div>
                        </div>
                    </div>
                    <div class="relative z-10 pt-3 mt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="font-semibold text-slate-500">Total: {{ $menuSummaries['citizens']['total'] ?? 0 }} Akun</span>
                        <a href="{{ route('admin.citizens') }}" class="font-bold text-indigo-600 hover:text-indigo-700 flex items-center gap-1.5 group/link">
                            <span>Buka Menu</span>
                            <i class="fa-solid fa-arrow-right text-[11px] group-hover/link:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>

        <!-- 2. GRUP: KONTEN WEBSITE -->
        <div class="space-y-3 pt-2">
            <div class="text-xs font-extrabold text-slate-400 uppercase tracking-wider flex items-center gap-2">
                <span class="w-1.5 h-4 bg-emerald-600 rounded-full"></span>
                <span>Konten Website & Publikasi</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                
                <!-- Card 4: Profil Instansi -->
                <div class="relative bg-white border border-slate-200/80 rounded-3xl p-5 shadow-xs hover:shadow-xl hover:border-emerald-300 transition-all duration-300 group overflow-hidden flex flex-col justify-between">
                    <div class="absolute -top-10 -right-10 w-28 h-28 bg-emerald-500/10 rounded-full blur-2xl pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-3.5">
                            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 shadow-emerald-500/25 ring-emerald-500/10 text-white flex items-center justify-center text-base shadow-lg ring-4 group-hover:scale-110 group-hover:-rotate-3 transition-all duration-300 shrink-0">
                                <i class="fa-solid fa-landmark"></i>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                Tanda Tangan Elektronik (TTE) Aktif
                            </span>
                        </div>
                        <h4 class="text-sm font-black text-slate-900 tracking-tight leading-snug">Profil Instansi</h4>
                        <div class="text-[11px] text-slate-500 mt-2 space-y-1">
                            <div class="truncate font-semibold text-slate-700">{{ $menuSummaries['profile']['camat_name'] ?? 'Camat' }}</div>
                            <div>{{ number_format($menuSummaries['profile']['population'] ?? 25670, 0, ',', '.') }} Penduduk</div>
                            <div>{{ $menuSummaries['profile']['area_size'] ?? 165.2 }} km² Wilayah</div>
                        </div>
                    </div>
                    <div class="relative z-10 pt-3 mt-3 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[10px] font-bold text-slate-400">Pemerintahan</span>
                        <a href="{{ route('admin.profile.edit') }}" class="text-[11px] font-bold text-emerald-600 hover:text-emerald-700 flex items-center gap-1">
                            <span>Kelola</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>

                <!-- Card 5: Hero Slider Beranda -->
                <div class="relative bg-white border border-slate-200/80 rounded-3xl p-5 shadow-xs hover:shadow-xl hover:border-purple-300 transition-all duration-300 group overflow-hidden flex flex-col justify-between">
                    <div class="absolute -top-10 -right-10 w-28 h-28 bg-purple-500/10 rounded-full blur-2xl pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-3.5">
                            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-purple-600 to-pink-600 shadow-purple-500/25 ring-purple-500/10 text-white flex items-center justify-center text-base shadow-lg ring-4 group-hover:scale-110 group-hover:-rotate-3 transition-all duration-300 shrink-0">
                                <i class="fa-solid fa-panorama"></i>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-200/60">
                                {{ $menuSummaries['hero']['slides_count'] ?? 3 }} Slide
                            </span>
                        </div>
                        <h4 class="text-sm font-black text-slate-900 tracking-tight leading-snug">Hero Slider</h4>
                        <div class="text-[11px] text-slate-500 mt-2 space-y-1">
                            <div class="font-semibold text-slate-700">Rotasi: 6 Detik</div>
                            <div>Efek Ken Burns Zoom</div>
                            <div>Glassmorphism Banner</div>
                        </div>
                    </div>
                    <div class="relative z-10 pt-3 mt-3 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[10px] font-bold text-slate-400">Visual Beranda</span>
                        <a href="{{ route('admin.hero.index') }}" class="text-[11px] font-bold text-purple-600 hover:text-purple-700 flex items-center gap-1">
                            <span>Kelola</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>

                <!-- Card 6: Berita & Pengumuman -->
                <div class="relative bg-white border border-slate-200/80 rounded-3xl p-5 shadow-xs hover:shadow-xl hover:border-cyan-300 transition-all duration-300 group overflow-hidden flex flex-col justify-between">
                    <div class="absolute -top-10 -right-10 w-28 h-28 bg-cyan-500/10 rounded-full blur-2xl pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-3.5">
                            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-cyan-500 to-blue-600 shadow-cyan-500/25 ring-cyan-500/10 text-white flex items-center justify-center text-base shadow-lg ring-4 group-hover:scale-110 group-hover:-rotate-3 transition-all duration-300 shrink-0">
                                <i class="fa-regular fa-newspaper"></i>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-cyan-50 text-cyan-700 border border-cyan-200/60">
                                {{ $menuSummaries['news']['published'] ?? 0 }} Terbit
                            </span>
                        </div>
                        <h4 class="text-sm font-black text-slate-900 tracking-tight leading-snug">Berita & Info</h4>
                        <div class="text-[11px] text-slate-500 mt-2 space-y-1">
                            <div class="font-semibold text-slate-700">Total: {{ $menuSummaries['news']['total'] ?? 0 }} Artikel</div>
                            <div class="truncate text-slate-500" title="{{ $menuSummaries['news']['latest_title'] ?? '' }}">
                                {{ $menuSummaries['news']['latest_title'] ?? '-' }}
                            </div>
                        </div>
                    </div>
                    <div class="relative z-10 pt-3 mt-3 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[10px] font-bold text-slate-400">Publikasi</span>
                        <a href="{{ route('admin.news.index') }}" class="text-[11px] font-bold text-cyan-600 hover:text-cyan-700 flex items-center gap-1">
                            <span>Kelola</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>

                <!-- Card 7: Jadwal Pelayanan -->
                <div class="relative bg-white border border-slate-200/80 rounded-3xl p-5 shadow-xs hover:shadow-xl hover:border-teal-300 transition-all duration-300 group overflow-hidden flex flex-col justify-between">
                    <div class="absolute -top-10 -right-10 w-28 h-28 bg-emerald-500/10 rounded-full blur-2xl pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-3.5">
                            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-teal-500 to-emerald-600 shadow-emerald-500/25 ring-emerald-500/10 text-white flex items-center justify-center text-base shadow-lg ring-4 group-hover:scale-110 group-hover:-rotate-3 transition-all duration-300 shrink-0">
                                <i class="fa-regular fa-calendar"></i>
                            </div>
                            @if(!empty($menuSummaries['schedule']['is_open']))
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60 flex items-center gap-1">
                                    <i class="fa-solid fa-door-open text-[10px]"></i> Buka
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200/60 flex items-center gap-1">
                                    <i class="fa-solid fa-door-closed text-[10px]"></i> Tutup
                                </span>
                            @endif
                        </div>
                        <h4 class="text-sm font-black text-slate-900 tracking-tight leading-snug">Jadwal Pelayanan</h4>
                        <div class="text-[11px] text-slate-500 mt-2 space-y-1">
                            <div class="font-semibold text-slate-700">Sen-Kam: {{ $menuSummaries['schedule']['senin_kamis'] ?? '08:00 - 16:00' }}</div>
                            <div>Jumat: {{ $menuSummaries['schedule']['jumat'] ?? '08:00 - 15:30' }}</div>
                            <div class="text-[10px] {{ !empty($menuSummaries['schedule']['is_open']) ? 'text-emerald-600 font-bold' : 'text-slate-400' }}">
                                {{ $menuSummaries['schedule']['status_text'] ?? 'Buka' }}
                            </div>
                        </div>
                    </div>
                    <div class="relative z-10 pt-3 mt-3 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[10px] font-bold text-slate-400">Operasional</span>
                        <a href="{{ route('admin.schedule') }}" class="text-[11px] font-bold text-teal-600 hover:text-teal-700 flex items-center gap-1">
                            <span>Kelola</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>

                <!-- Card 8: FAQ & Informasi -->
                <div class="relative bg-white border border-slate-200/80 rounded-3xl p-5 shadow-xs hover:shadow-xl hover:border-amber-300 transition-all duration-300 group overflow-hidden flex flex-col justify-between">
                    <div class="absolute -top-10 -right-10 w-28 h-28 bg-amber-500/10 rounded-full blur-2xl pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-3.5">
                            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 shadow-amber-500/25 ring-amber-500/10 text-white flex items-center justify-center text-base shadow-lg ring-4 group-hover:scale-110 group-hover:-rotate-3 transition-all duration-300 shrink-0">
                                <i class="fa-regular fa-circle-question"></i>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200/60">
                                {{ $menuSummaries['faqs']['active'] ?? 0 }} Aktif
                            </span>
                        </div>
                        <h4 class="text-sm font-black text-slate-900 tracking-tight leading-snug">FAQ & Informasi</h4>
                        <div class="text-[11px] text-slate-500 mt-2 space-y-1">
                            <div class="font-semibold text-slate-700">{{ $menuSummaries['faqs']['total'] ?? 0 }} Pertanyaan</div>
                            <div>Terintegrasi Chatbot</div>
                            <div>Panduan Warga Mandiri</div>
                        </div>
                    </div>
                    <div class="relative z-10 pt-3 mt-3 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[10px] font-bold text-slate-400">Pusat Bantuan</span>
                        <a href="{{ route('admin.faq') }}" class="text-[11px] font-bold text-amber-600 hover:text-amber-700 flex items-center gap-1">
                            <span>Kelola</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>

        <!-- 3. GRUP: LAPORAN, AKTIVITAS & SISTEM -->
        <div class="space-y-3 pt-2">
            <div class="text-xs font-extrabold text-slate-400 uppercase tracking-wider flex items-center gap-2">
                <span class="w-1.5 h-4 bg-sky-600 rounded-full"></span>
                <span>Laporan, Audit & Sistem</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                
                <!-- Card 9: Pusat Aktivitas & Log -->
                <div class="relative bg-white border border-slate-200/80 rounded-3xl p-6 shadow-xs hover:shadow-xl hover:border-sky-300 transition-all duration-300 group overflow-hidden flex flex-col justify-between">
                    <div class="absolute -top-12 -right-12 w-36 h-36 bg-cyan-500/10 rounded-full blur-2xl pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-cyan-500 to-blue-600 shadow-cyan-500/25 ring-cyan-500/10 text-white flex items-center justify-center text-xl shadow-lg ring-4 group-hover:scale-110 group-hover:-rotate-3 transition-all duration-300 shrink-0">
                                <i class="fa-solid fa-clock-rotate-left"></i>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-sky-50 text-sky-700 border border-sky-200/60">
                                {{ $menuSummaries['logs']['today'] ?? 0 }} Hari Ini
                            </span>
                        </div>
                        <h4 class="text-base font-black text-slate-900 tracking-tight">Log & Pusat Aktivitas</h4>
                        <p class="text-xs text-slate-500 mt-1">Audit log keamanan, riwayat transaksi, dan aksi admin.</p>
                        
                        <div class="mt-4 pt-4 border-t border-slate-100 space-y-1.5 text-xs text-slate-600">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400">Total Aktivitas:</span>
                                <span class="font-bold text-slate-900">{{ $menuSummaries['logs']['total'] ?? 0 }} Rekaman</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400">Aktivitas Terakhir:</span>
                                <span class="font-bold text-blue-600 truncate max-w-[150px]">{{ $menuSummaries['logs']['latest_action'] ?? '-' }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400">Waktu:</span>
                                <span class="text-slate-500 font-semibold">{{ $menuSummaries['logs']['latest_time'] ?? 'Baru saja' }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="relative z-10 pt-3 mt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="font-semibold text-slate-500">Audit Trail Aman</span>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('admin.activity') }}" class="font-bold text-slate-600 hover:text-blue-600">Pusat Aktivitas</a>
                            <span class="text-slate-300">/</span>
                            <a href="{{ route('admin.logs') }}" class="font-bold text-sky-600 hover:text-sky-700 flex items-center gap-1.5 group/link">
                                <span>Log</span>
                                <i class="fa-solid fa-arrow-right text-[11px] group-hover/link:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card 10: Laporan & Statistik -->
                <div class="relative bg-white border border-slate-200/80 rounded-3xl p-6 shadow-xs hover:shadow-xl hover:border-purple-300 transition-all duration-300 group overflow-hidden flex flex-col justify-between">
                    <div class="absolute -top-12 -right-12 w-36 h-36 bg-purple-500/10 rounded-full blur-2xl pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-purple-600 to-pink-600 shadow-purple-500/25 ring-purple-500/10 text-white flex items-center justify-center text-xl shadow-lg ring-4 group-hover:scale-110 group-hover:-rotate-3 transition-all duration-300 shrink-0">
                                <i class="fa-solid fa-chart-column"></i>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-purple-50 text-purple-700 border border-purple-200/60">
                                Laporan Terpadu
                            </span>
                        </div>
                        <h4 class="text-base font-black text-slate-900 tracking-tight">Laporan & Statistik</h4>
                        <p class="text-xs text-slate-500 mt-1">Indeks kepuasan, SLA penanganan, dan matriks bulanan.</p>
                        
                        <div class="grid grid-cols-2 gap-2 mt-4 pt-4 border-t border-slate-100 text-center">
                            <div class="bg-slate-50 rounded-xl p-2.5">
                                <div class="text-[10px] text-slate-400 font-medium">Tingkat Selesai</div>
                                <div class="text-base font-black text-emerald-600">{{ $stats['completion_rate'] ?? '95%' }}</div>
                            </div>
                            <div class="bg-slate-50 rounded-xl p-2.5">
                                <div class="text-[10px] text-slate-400 font-medium">Target SLA</div>
                                <div class="text-base font-black text-blue-600">24 Jam</div>
                            </div>
                        </div>
                    </div>
                    <div class="relative z-10 pt-3 mt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="font-semibold text-slate-500">Rekapitulasi Layanan</span>
                        <a href="{{ route('admin.reports') }}" class="font-bold text-purple-600 hover:text-purple-700 flex items-center gap-1.5 group/link">
                            <span>Buka Laporan</span>
                            <i class="fa-solid fa-arrow-right text-[11px] group-hover/link:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <!-- Card 11: Pengaturan Sistem -->
                <div class="relative bg-white border border-slate-200/80 rounded-3xl p-6 shadow-xs hover:shadow-xl hover:border-slate-400 transition-all duration-300 group overflow-hidden flex flex-col justify-between">
                    <div class="absolute -top-12 -right-12 w-36 h-36 bg-slate-500/10 rounded-full blur-2xl pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-slate-700 to-slate-900 shadow-slate-500/25 ring-slate-500/10 text-white flex items-center justify-center text-xl shadow-lg ring-4 group-hover:scale-110 group-hover:-rotate-3 transition-all duration-300 shrink-0">
                                <i class="fa-solid fa-gear"></i>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                v2.4 Stabil
                            </span>
                        </div>
                        <h4 class="text-base font-black text-slate-900 tracking-tight">Pengaturan Sistem</h4>
                        <p class="text-xs text-slate-500 mt-1">Konfigurasi Tanda Tangan Elektronik (TTE) kedinasan, WhatsApp gateway, dan parameter portal.</p>
                        
                        <div class="mt-4 pt-4 border-t border-slate-100 space-y-1.5 text-xs text-slate-600">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400">Integrasi Tanda Tangan Elektronik (TTE):</span>
                                <span class="font-bold text-emerald-600 flex items-center gap-1">
                                    <i class="fa-solid fa-shield-check text-[10px]"></i> Tanda Tangan Elektronik (TTE) Kedinasan Aktif
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400">Notifikasi WA:</span>
                                <span class="font-bold text-blue-600">Fonnte Gateway</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400">Mode Sistem:</span>
                                <span class="font-bold text-slate-700">Produksi (Live)</span>
                            </div>
                        </div>
                    </div>
                    <div class="relative z-10 pt-3 mt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="font-semibold text-slate-500">Konfigurasi Inti</span>
                        <a href="{{ route('admin.settings') }}" class="font-bold text-slate-700 hover:text-slate-900 flex items-center gap-1.5 group/link">
                            <span>Buka Pengaturan</span>
                            <i class="fa-solid fa-arrow-right text-[11px] group-hover/link:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <!-- ============================================================ -->
    <!-- 4. SECTION TREN PELAYANAN & PERLU PERHATIAN                 -->
    <!-- ============================================================ -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-start">
        
        <!-- Kolom Kiri: Tren Pelayanan (8 Kolom) -->
        <div class="lg:col-span-8 bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs" data-aos="fade-right" data-aos-duration="700">
            <!-- Header Card Tren -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 pb-5 mb-6">
                <div>
                    <h3 class="text-lg font-black text-slate-900 tracking-tight">Tren pelayanan</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Perbandingan jumlah pengajuan dan penyelesaian berkas</p>
                </div>

                <!-- Legend Sesuai Mockup -->
                <div class="flex items-center gap-4 text-xs font-semibold">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-md bg-blue-600"></span>
                        <span class="text-slate-600">Pengajuan</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-md bg-emerald-500"></span>
                        <span class="text-slate-600">Selesai</span>
                    </div>
                </div>
            </div>

            <!-- Visual Bar Chart Interaktif -->
            <div class="space-y-4">
                <div class="grid grid-cols-7 gap-2 sm:gap-4 h-64 items-end pt-6 px-2">
                    @foreach ($trendData as $data)
                        <div class="flex flex-col items-center gap-2 h-full justify-end group">
                            <!-- Dual Bar -->
                            <div class="w-full flex items-end justify-center gap-1 sm:gap-2 h-48">
                                <!-- Bar Pengajuan (Blue) -->
                                <div 
                                    class="w-3.5 sm:w-5 bg-blue-600 hover:bg-blue-700 rounded-t-lg transition-all relative"
                                    style="height: {{ $maxTrend > 0 ? max(8, round(($data['pengajuan'] / $maxTrend) * 100)) : 8 }}%"
                                    title="Pengajuan {{ $data['day'] }}: {{ $data['pengajuan'] }}"
                                ></div>
                                <!-- Bar Selesai (Emerald) -->
                                <div 
                                    class="w-3.5 sm:w-5 bg-emerald-500 hover:bg-emerald-600 rounded-t-lg transition-all relative"
                                    style="height: {{ $maxTrend > 0 ? max(8, round(($data['selesai'] / $maxTrend) * 100)) : 8 }}%"
                                    title="Selesai {{ $data['day'] }}: {{ $data['selesai'] }}"
                                ></div>
                            </div>
                            <!-- Day Label -->
                            <div class="text-[11px] font-semibold text-slate-500 group-hover:text-blue-600 transition-colors text-center">
                                <div>{{ $data['day'] }}</div>
                                <div class="text-[9px] text-slate-400 font-normal">{{ $data['date'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="p-4 rounded-2xl bg-[#F8FAFD] border border-blue-100/60 flex items-center justify-between text-xs text-slate-600">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-info text-blue-600"></i>
                        @if(($peakCount ?? 0) > 0)
                            <span>Puncak permohonan layanan terjadi pada hari <strong>{{ $peakDay }}</strong> dengan total <strong>{{ $peakCount }}</strong> berkas/aduan.</span>
                        @else
                            <span>Pelayanan beroperasi stabil dan lancar. Belum ada antrean berkas yang menumpuk.</span>
                        @endif
                    </div>
                    <a href="{{ route('admin.letters.index') }}" class="font-bold text-blue-600 hover:underline">Lihat Rincian &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Perlu Perhatian (4 Kolom) Sesuai Mockup - Sticky di Desktop -->
        <div 
            class="lg:col-span-4 lg:sticky lg:top-24 lg:self-start bg-white border border-slate-200/80 rounded-[32px] p-6 pb-7 sm:p-8 shadow-xs flex flex-col gap-5 lg:max-h-[calc(100vh-7rem)] lg:overflow-y-auto custom-card-scroll z-20"
        >
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h3 class="text-lg font-black text-slate-900 tracking-tight">Perlu perhatian</h3>
                    <p class="text-xs text-slate-500">Antrean prioritas tindakan staf</p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-[#FEF6E7] text-[#975A16]">
                    {{ count($priorityQueue) }} Menunggu
                </span>
            </div>

            <!-- List Antrean Perlu Perhatian -->
            <div class="space-y-3">
                @forelse ($priorityQueue as $item)
                    <div class="p-4 rounded-2xl border border-slate-200/80 hover:border-blue-300 hover:bg-[#FBFDFF] transition-all space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="font-mono text-xs font-bold text-blue-600">
                                {{ $item->tracking_code }}
                            </span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-md {{ $item->urgency === 'Tinggi' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                {{ $item->urgency }}
                            </span>
                        </div>

                        <div>
                            <div class="text-xs font-bold text-slate-900 leading-tight">
                                {{ $item->applicant_name }}
                            </div>
                            <div class="text-[11px] text-slate-500 mt-0.5 flex items-center gap-1.5">
                                <span>{{ $item->service_type }}</span>
                                <span class="text-slate-300">/</span>
                                <span>{{ $item->village }}</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-1 border-t border-slate-100 text-[10px]">
                            <span class="text-slate-400">
                                <i class="fa-regular fa-clock mr-1"></i>{{ $item->time_ago }}
                            </span>
                            <a 
                                href="{{ $item->url ?? route('admin.letters.index') }}" 
                                class="font-bold text-blue-600 hover:text-blue-700 hover:underline flex items-center gap-1"
                            >
                                <span>Tinjau</span>
                                <i class="fa-solid fa-chevron-right text-[8px]"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="py-8 px-4 text-center space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto text-xl">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <div class="text-xs font-bold text-slate-900">Semua Layanan Terkendali</div>
                        <p class="text-[11px] text-slate-400 max-w-xs mx-auto">Tidak ada antrean mendesak saat ini. Semua pengajuan surat dan aduan masyarakat telah ditangani dengan baik.</p>
                    </div>
                @endforelse
            </div>

            <div class="pt-4 mt-1 border-t border-slate-100 grid grid-cols-2 gap-2.5">
                <a 
                    href="{{ route('admin.letters.index') }}" 
                    class="py-2.5 px-3 rounded-2xl bg-[#EEF4FB] hover:bg-blue-100 text-blue-700 font-bold text-xs text-center block transition-all"
                >
                    Antrean Surat
                </a>
                <a 
                    href="{{ route('admin.complaints.index') }}" 
                    class="py-2.5 px-3 rounded-2xl bg-[#EEF4FB] hover:bg-blue-100 text-blue-700 font-bold text-xs text-center block transition-all"
                >
                    Pengaduan Warga
                </a>
            </div>
        </div>

    </div>

    <!-- ============================================================ -->
    <!-- 4. MODAL EKSPOR DATA WARGA (SESUAI SCREENSHOT MOCKUP 2)     -->
    <!-- ============================================================ -->
    <div 
        x-show="showExportModal" 
        x-cloak 
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
    >
        <div 
            @click.outside="showExportModal = false" 
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            class="bg-white rounded-[28px] border border-slate-200 shadow-2xl p-6 sm:p-8 max-w-md w-full space-y-5"
        >
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i class="fa-solid fa-file-export text-sm"></i>
                    </div>
                    <div>
                        <h4 class="text-base font-extrabold text-slate-900">Ekspor Data Pelayanan</h4>
                        <p class="text-xs text-slate-400">Unduh arsip administrasi kecamatan</p>
                    </div>
                </div>
                <button type="button" @click="showExportModal = false" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form action="{{ route('admin.reports.export') }}" method="GET" class="space-y-4">
                <div class="space-y-3 text-xs text-slate-600">
                    <div class="p-4 rounded-2xl bg-[#F8FAFD] border border-blue-100 flex items-center gap-3">
                        <i class="fa-regular fa-calendar text-blue-600 text-base"></i>
                        <div>
                            <div class="text-[10px] text-slate-400 uppercase font-bold">Periode Tanggal</div>
                            <div class="text-xs font-bold text-slate-900">{{ $stats['operational_date'] ?? '28 Oktober 2026' }}</div>
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-700">Jenis Dokumen Ekspor</label>
                        <select name="export_type" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-xs text-slate-800 outline-none focus:border-blue-600" onchange="this.form.action = this.value === 'citizens' ? '{{ route('admin.citizens.export') }}' : (this.value === 'logs' ? '{{ route('admin.logs.export') }}' : '{{ route('admin.reports.export') }}')">
                            <option value="reports">Laporan Kinerja & Pelayanan (.csv)</option>
                            <option value="citizens">Data Masyarakat Terdaftar (.csv)</option>
                            <option value="logs">Audit Trail Log Aktivitas (.csv)</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button 
                        type="button" 
                        @click="showExportModal = false" 
                        class="flex-1 py-3 px-4 rounded-xl border border-slate-200 text-slate-600 font-semibold text-xs hover:bg-slate-50 transition-colors cursor-pointer"
                    >
                        Batal
                    </button>
                    <button 
                        type="submit" 
                        @click="setTimeout(() => showExportModal = false, 500)"
                        class="flex-1 py-3 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 transition-all flex items-center justify-center gap-2 cursor-pointer"
                    >
                        <i class="fa-solid fa-cloud-arrow-down"></i>
                        <span>Unduh Sekarang</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
