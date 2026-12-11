@extends('layouts.public')

@section('title', 'KKN Tematik Universitas DIPA Makassar 2026 - Kecamatan Mallusetasi')
@section('meta_description', 'Informasi program KKN Tematik Universitas Dipa (UNDIPA) Makassar 2026 dalam pengembangan Portal Resmi Pelayanan Publik Digital Kecamatan Mallusetasi, Kabupaten Barru.')

@section('content')
<!-- ========================================== -->
<!-- 1. HERO SECTION                            -->
<!-- ========================================== -->
<section class="relative w-full overflow-hidden bg-white pt-10 sm:pt-14 lg:pt-16 pb-16 sm:pb-20 lg:pb-24">
    <div class="relative z-20 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="bg-gradient-to-br from-[#030D1B] via-[#0B2247] to-[#071D3E] border border-white/15 rounded-3xl sm:rounded-[32px] p-6 sm:p-10 lg:p-12 text-white shadow-2xl relative overflow-hidden" data-aos="fade-down" data-aos-duration="700">
            <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-white/40 to-transparent z-10 pointer-events-none"></div>

            <div class="flex flex-col-reverse lg:flex-row lg:items-center lg:justify-between gap-6 lg:gap-8">
                <div class="space-y-4 max-w-3xl">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-[11px] font-bold text-sky-300 shadow-xs">
                        <i class="fa-solid fa-graduation-cap text-xs"></i>
                        <span class="text-sky-300 font-extrabold tracking-wider">KKN TEMATIK UNDIPA 2026</span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-[1.15] drop-shadow-md">
                        Tim Pengembang Sistem Digital<br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-white via-sky-200 to-sky-300">Kecamatan Mallusetasi</span>
                    </h1>

                    <p class="text-slate-200 text-sm sm:text-base leading-relaxed font-normal drop-shadow-sm max-w-2xl text-pretty">
                        Website dan Sistem Informasi Pelayanan Publik Kecamatan Mallusetasi ini dirancang dan dikembangkan sebagai wujud pengabdian masyarakat mahasiswa <strong class="font-bold text-white">Kuliah Kerja Nyata Tematik Universitas Dipa Makassar Tahun 2026</strong> di Kecamatan Mallusetasi, Kabupaten Barru.
                    </p>
                </div>

                <!-- Logo Universitas Dipa Makassar di Samping Kanan Label -->
                <div class="shrink-0 flex items-center justify-center lg:justify-end">
                    <div class="w-36 h-36 sm:w-44 sm:h-44 lg:w-48 lg:h-48 flex items-center justify-center">
                        <img src="{{ asset('images/logo-undipa.png') }}" alt="Logo Universitas Dipa Makassar" class="w-full h-full object-contain drop-shadow-xl">
                    </div>
                </div>
            </div>
        </div>

        <!-- Bagan Struktur Organisasi Tim (Formasi 2-3-3) -->
        @php
            $kknRow1 = [
                ['name' => 'GIOVANO HIZKIA LATI', 'num' => 1, 'front' => 'images/kkn/giovano-hizkia-lati.jpg'],
                ['name' => 'EUANGGELION KODO TODINGAN', 'num' => 2, 'front' => 'images/kkn/euanggelion-kodo-todingan.jpg'],
            ];
            $kknRow2 = [
                ['name' => 'AHMAD RAIHAN NOOR AZHAR', 'num' => 3, 'front' => 'images/kkn/ahmad-raihan-noor-azhar.jpg'],
                ['name' => 'JURNALIA ALTIRSA MADETEN', 'num' => 4, 'front' => 'images/kkn/jurnalia-altirsa-madeten.jpg'],
                ['name' => 'RAHIL RAHMAT HAMID', 'num' => 5, 'front' => 'images/kkn/rahil-rahmat-hamid.jpg'],
            ];
            $kknRow3 = [
                ['name' => 'JESSICA AGNESYA URIA', 'num' => 6, 'front' => 'images/kkn/jessica-agnesya-uria.jpg'],
                ['name' => 'ELDA SILAMBA', 'num' => 7, 'front' => 'images/kkn/elda-silamba.jpg'],
                ['name' => 'FRANSISKA TUMANAN', 'num' => 8, 'front' => 'images/kkn/fransiska-tumanan.jpg'],
            ];
        @endphp

        <div class="bg-gradient-to-br from-[#030D1B] via-[#0B2247] to-[#071D3E] border border-white/15 rounded-3xl sm:rounded-[32px] p-4 sm:p-10 shadow-2xl relative overflow-hidden space-y-6 sm:space-y-8" data-aos="fade-up">
            <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-white/40 to-transparent z-10 pointer-events-none"></div>

        <div class="relative z-10 text-center space-y-2.5 max-w-2xl mx-auto">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md text-sky-300 font-extrabold text-xs border border-white/20">
                <i class="fa-solid fa-sitemap text-xs"></i>
                <span>STRUKTUR ORGANISASI TIM</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                Bagan Struktur KKNT UNDIPA Makassar 2026
            </h2>
            <p class="text-xs sm:text-sm text-slate-300">
                Susunan anggota tim Kuliah Kerja Nyata Tematik Kecamatan Mallusetasi.
            </p>
        </div>

        <div class="relative z-10 space-y-0">
            <!-- Baris 1: Formasi 2 -->
            <div class="grid grid-cols-2 gap-2.5 sm:gap-6 max-w-2xl mx-auto">
                @foreach($kknRow1 as $member)
                    <div class="h-[160px] sm:h-[245px] bg-[#0B2247]/95 backdrop-blur-md border border-white/20 hover:border-sky-300/40 rounded-2xl sm:rounded-3xl p-2.5 sm:p-6 shadow-lg flex flex-col items-center justify-center text-center gap-2 sm:gap-4 text-white transition-colors">
                        <div class="w-14 h-20 sm:w-28 sm:h-36 rounded-xl sm:rounded-2xl overflow-hidden border border-white/20 bg-white/10 flex flex-col items-center justify-center text-sky-300 shrink-0 shadow-2xs">
                            @if(!empty($member['front']))
                                <img src="{{ asset($member['front']) }}" alt="{{ $member['name'] }}" class="w-full h-full object-cover object-top">
                            @else
                                <i class="fa-solid fa-user text-base sm:text-2xl mb-1 sm:mb-1.5 text-sky-300"></i>
                                <span class="text-[8px] sm:text-[10px] font-bold tracking-wider uppercase">FOTO {{ $member['num'] }}</span>
                            @endif
                        </div>
                        <h3 class="text-[9px] sm:text-sm font-black text-white tracking-tight leading-tight sm:leading-snug pt-1 border-t border-white/15 w-full break-words">
                            {{ $member['name'] }}
                        </h3>
                    </div>
                @endforeach
            </div>

            <!-- Garis Penghubung Baris 1 (2 Kartu) -> Baris 2 (3 Kartu) -->
            <div class="pointer-events-none" aria-hidden="true">
                <div class="grid grid-cols-2 gap-2.5 sm:gap-6 max-w-2xl mx-auto relative">
                    <div class="flex justify-center"><div class="w-0.5 h-5 sm:h-6 bg-[#3E6B9E]"></div></div>
                    <div class="flex justify-center"><div class="w-0.5 h-5 sm:h-6 bg-[#3E6B9E]"></div></div>
                    <div class="absolute bottom-0 left-[calc(25%-3.5px)] right-[calc(25%-3.5px)] sm:left-[calc(25%-7px)] sm:right-[calc(25%-7px)] h-0.5 bg-[#3E6B9E]"></div>
                </div>
                <div class="flex justify-center">
                    <div class="w-0.5 h-5 sm:h-6 bg-[#3E6B9E]"></div>
                </div>
                <div class="grid grid-cols-3 gap-2 sm:gap-6 relative">
                    <div class="absolute top-0 left-[calc(16.6667%-3.67px)] right-[calc(16.6667%-3.67px)] sm:left-[calc(16.6667%-9px)] sm:right-[calc(16.6667%-9px)] h-0.5 bg-[#3E6B9E]"></div>
                    <div class="flex justify-center"><div class="w-0.5 h-5 sm:h-6 bg-[#3E6B9E]"></div></div>
                    <div class="flex justify-center"><div class="w-0.5 h-5 sm:h-6 bg-[#3E6B9E]"></div></div>
                    <div class="flex justify-center"><div class="w-0.5 h-5 sm:h-6 bg-[#3E6B9E]"></div></div>
                </div>
            </div>

            <!-- Baris 2: Formasi 3 -->
            <div class="grid grid-cols-3 gap-2 sm:gap-6">
                @foreach($kknRow2 as $member)
                    <div class="h-[160px] sm:h-[245px] bg-[#0B2247]/95 backdrop-blur-md border border-white/20 hover:border-sky-300/40 rounded-2xl sm:rounded-3xl p-2.5 sm:p-6 shadow-lg flex flex-col items-center justify-center text-center gap-2 sm:gap-4 text-white transition-colors">
                        <div class="w-14 h-20 sm:w-28 sm:h-36 rounded-xl sm:rounded-2xl overflow-hidden border border-white/20 bg-white/10 flex flex-col items-center justify-center text-sky-300 shrink-0 shadow-2xs">
                            @if(!empty($member['front']))
                                <img src="{{ asset($member['front']) }}" alt="{{ $member['name'] }}" class="w-full h-full object-cover object-top">
                            @else
                                <i class="fa-solid fa-user text-base sm:text-2xl mb-1 sm:mb-1.5 text-sky-300"></i>
                                <span class="text-[8px] sm:text-[10px] font-bold tracking-wider uppercase">FOTO {{ $member['num'] }}</span>
                            @endif
                        </div>
                        <h3 class="text-[9px] sm:text-sm font-black text-white tracking-tight leading-tight sm:leading-snug pt-1 border-t border-white/15 w-full break-words">
                            {{ $member['name'] }}
                        </h3>
                    </div>
                @endforeach
            </div>

            <!-- Garis Penghubung Baris 2 (3 Kartu) -> Baris 3 (3 Kartu) -->
            <div class="pointer-events-none" aria-hidden="true">
                <div class="grid grid-cols-3 gap-2 sm:gap-6 relative">
                    <div class="flex justify-center"><div class="w-0.5 h-5 sm:h-6 bg-[#3E6B9E]"></div></div>
                    <div class="flex justify-center"><div class="w-0.5 h-5 sm:h-6 bg-[#3E6B9E]"></div></div>
                    <div class="flex justify-center"><div class="w-0.5 h-5 sm:h-6 bg-[#3E6B9E]"></div></div>
                    <div class="absolute bottom-0 left-[calc(16.6667%-3.67px)] right-[calc(16.6667%-3.67px)] sm:left-[calc(16.6667%-9px)] sm:right-[calc(16.6667%-9px)] h-0.5 bg-[#3E6B9E]"></div>
                </div>
                <div class="grid grid-cols-3 gap-2 sm:gap-6">
                    <div class="flex justify-center"><div class="w-0.5 h-5 sm:h-6 bg-[#3E6B9E]"></div></div>
                    <div class="flex justify-center"><div class="w-0.5 h-5 sm:h-6 bg-[#3E6B9E]"></div></div>
                    <div class="flex justify-center"><div class="w-0.5 h-5 sm:h-6 bg-[#3E6B9E]"></div></div>
                </div>
            </div>

            <!-- Baris 3: Formasi 3 -->
            <div class="grid grid-cols-3 gap-2 sm:gap-6">
                @foreach($kknRow3 as $member)
                    <div class="h-[160px] sm:h-[245px] bg-[#0B2247]/95 backdrop-blur-md border border-white/20 hover:border-sky-300/40 rounded-2xl sm:rounded-3xl p-2.5 sm:p-6 shadow-lg flex flex-col items-center justify-center text-center gap-2 sm:gap-4 text-white transition-colors">
                        <div class="w-14 h-20 sm:w-28 sm:h-36 rounded-xl sm:rounded-2xl overflow-hidden border border-white/20 bg-white/10 flex flex-col items-center justify-center text-sky-300 shrink-0 shadow-2xs">
                            @if(!empty($member['front']))
                                <img src="{{ asset($member['front']) }}" alt="{{ $member['name'] }}" class="w-full h-full object-cover object-top">
                            @else
                                <i class="fa-solid fa-user text-base sm:text-2xl mb-1 sm:mb-1.5 text-sky-300"></i>
                                <span class="text-[8px] sm:text-[10px] font-bold tracking-wider uppercase">FOTO {{ $member['num'] }}</span>
                            @endif
                        </div>
                        <h3 class="text-[9px] sm:text-sm font-black text-white tracking-tight leading-tight sm:leading-snug pt-1 border-t border-white/15 w-full break-words">
                            {{ $member['name'] }}
                        </h3>
                    </div>
                @endforeach
            </div>
        </div>
        </div>

        <!-- Galeri KKNT UNDIPA Makassar 2026 (Carousel 3D, Menyatu dengan Background Struktur Organisasi) -->
        @php
            $kknGallery = [
                [
                    'title' => 'Observasi & Koordinasi Awal',
                    'desc' => 'Bersama Pemerintah Kecamatan Mallusetasi',
                    'label' => 'FOTO GALERI 1',
                    'gradient' => 'from-blue-900/90 via-[#0B2247] to-slate-950',
                    'accent' => 'text-sky-300',
                    'image' => 'images/kkn/galeri-1.jpg',
                    'portrait' => true,
                ],
                [
                    'title' => 'Perancangan Sistem Informasi',
                    'desc' => 'Pengembangan Portal Pelayanan Digital',
                    'label' => 'FOTO GALERI 2',
                    'gradient' => 'from-cyan-900/85 via-[#071D3E] to-slate-950',
                    'accent' => 'text-cyan-300',
                    'image' => 'images/kkn/galeri-2.jpg',
                    'portrait' => true,
                ],
                [
                    'title' => 'Uji Coba Layanan Surat & Tanda Tangan Elektronik (TTE)',
                    'desc' => 'Verifikasi Dokumen & Kode Tracking',
                    'label' => 'FOTO GALERI 3',
                    'gradient' => 'from-indigo-900/85 via-[#0B2247] to-slate-950',
                    'accent' => 'text-indigo-300',
                    'image' => 'images/kkn/galeri-3.jpg',
                    'portrait' => false,
                ],
                [
                    'title' => 'Sosialisasi Layanan Digital',
                    'desc' => 'Bersama Masyarakat Kecamatan Mallusetasi',
                    'label' => 'FOTO GALERI 4',
                    'gradient' => 'from-amber-700/85 via-orange-900/80 to-slate-950',
                    'accent' => 'text-amber-300',
                    'image' => 'images/kkn/galeri-4.jpg',
                    'portrait' => false,
                ],
                [
                    'title' => 'Dokumentasi Tim KKNT',
                    'desc' => 'KKNT UNDIPA Makassar 2026',
                    'label' => 'FOTO GALERI 5',
                    'gradient' => 'from-rose-900/80 via-[#1E1030] to-slate-950',
                    'accent' => 'text-rose-300',
                    'image' => 'images/kkn/galeri-5.jpg',
                    'portrait' => false,
                ],
                [
                    'title' => 'Foto Bersama Tim KKNT & Pendamping',
                    'desc' => 'KKNT UNDIPA Makassar 2026 — Kecamatan Mallusetasi',
                    'label' => 'FOTO GALERI 6',
                    'gradient' => 'from-emerald-900/85 via-[#071D3E] to-slate-950',
                    'accent' => 'text-emerald-300',
                    'image' => 'images/kkn/galeri-6.jpg',
                    'portrait' => false,
                ],
            ];
        @endphp

        <div
            class="bg-gradient-to-br from-[#030D1B] via-[#0B2247] to-[#071D3E] border border-white/15 rounded-3xl sm:rounded-[32px] p-6 sm:p-10 shadow-2xl relative overflow-hidden space-y-8"
            data-aos="fade-up"
            x-data="{
                active: 0,
                total: {{ count($kknGallery) }},
                timer: null,
                touchStartX: 0,
                hasStarted: false,
                init() {
                    if ('IntersectionObserver' in window) {
                        const observer = new IntersectionObserver((entries) => {
                            entries.forEach((entry) => {
                                if (entry.isIntersecting && !this.hasStarted) {
                                    this.hasStarted = true;
                                    this.active = 0;
                                    this.startAutoplay();
                                }
                            });
                        }, { threshold: 0.2 });
                        observer.observe(this.$el);
                    } else {
                        this.hasStarted = true;
                        this.startAutoplay();
                    }
                },
                startAutoplay() {
                    this.stopAutoplay();
                    this.timer = setInterval(() => {
                        this.next();
                    }, 3500);
                },
                stopAutoplay() {
                    if (this.timer) {
                        clearInterval(this.timer);
                        this.timer = null;
                    }
                },
                next() {
                    this.active = (this.active + 1) % this.total;
                },
                prev() {
                    this.active = (this.active - 1 + this.total) % this.total;
                },
                goTo(idx) {
                    this.active = idx;
                    this.startAutoplay();
                },
                getOffset(idx) {
                    let diff = idx - this.active;
                    const half = Math.floor(this.total / 2);
                    if (diff > half) diff -= this.total;
                    if (diff < -half) diff += this.total;
                    return diff;
                },
                getSlideStyle(idx) {
                    const offset = this.getOffset(idx);
                    if (offset === 0) {
                        return 'transform: translateX(0%) scale(1) rotateY(0deg); opacity: 1; z-index: 30;';
                    }
                    if (offset === -1) {
                        return 'transform: translateX(-62%) scale(0.84) rotateY(16deg); opacity: 0.72; z-index: 20;';
                    }
                    if (offset === 1) {
                        return 'transform: translateX(62%) scale(0.84) rotateY(-16deg); opacity: 0.72; z-index: 20;';
                    }
                    const dir = offset < 0 ? -115 : 115;
                    return `transform: translateX(${dir}%) scale(0.68) rotateY(${offset < 0 ? 25 : -25}deg); opacity: 0; z-index: 10; pointer-events: none;`;
                },
                onTouchStart(e) {
                    this.touchStartX = e.changedTouches[0].clientX;
                },
                onTouchEnd(e) {
                    const diff = e.changedTouches[0].clientX - this.touchStartX;
                    if (Math.abs(diff) > 40) {
                        if (diff < 0) {
                            this.next();
                        } else {
                            this.prev();
                        }
                        this.startAutoplay();
                    }
                }
            }"
        >
            <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-white/40 to-transparent z-10 pointer-events-none"></div>

            <div class="relative z-10 text-center space-y-2.5 max-w-2xl mx-auto">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md text-sky-300 font-extrabold text-xs border border-white/20">
                    <i class="fa-solid fa-images text-xs"></i>
                    <span>DOKUMENTASI KEGIATAN</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                    Galeri KKNT UNDIPA Makassar 2026
                </h2>
            </div>

            <!-- 3D Carousel Stage -->
            <div
                class="relative h-[240px] sm:h-[380px] md:h-[460px] flex items-center justify-center overflow-hidden select-none"
                style="perspective: 1400px;"
                @touchstart.passive="onTouchStart($event)"
                @touchend.passive="onTouchEnd($event)"
            >
                @foreach($kknGallery as $gIdx => $slide)
                    <div
                        @click="if (getOffset({{ $gIdx }}) !== 0) goTo({{ $gIdx }})"
                        :style="'aspect-ratio: 3 / 2; ' + getSlideStyle({{ $gIdx }})"
                        :class="getOffset({{ $gIdx }}) === 0 ? 'shadow-2xl ring-1 ring-white/25' : 'cursor-pointer hover:opacity-95 shadow-xl ring-1 ring-white/15'"
                        class="group absolute w-[92%] sm:w-[72%] md:w-[62%] max-w-[680px] rounded-2xl sm:rounded-3xl overflow-hidden transition-all duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] bg-gradient-to-br {{ $slide['gradient'] }}"
                    >
                        @if(!empty($slide['image']))
                            @if(!empty($slide['portrait']))
                                <!-- Latar belakang blur di sisi kiri/kanan khusus foto potret -->
                                <img
                                    src="{{ asset($slide['image']) }}"
                                    alt=""
                                    aria-hidden="true"
                                    class="absolute inset-0 w-full h-full object-cover scale-110 blur-xl opacity-45 pointer-events-none"
                                >
                                <img
                                    src="{{ asset($slide['image']) }}"
                                    alt="{{ $slide['title'] }}"
                                    class="relative z-10 w-full h-full object-contain transition-transform duration-500 ease-out group-hover:scale-[1.02]"
                                >
                            @else
                                <!-- Foto lanskap 3:2 tampil penuh pas di bingkai tanpa celah atas/bawah -->
                                <img
                                    src="{{ asset($slide['image']) }}"
                                    alt="{{ $slide['title'] }}"
                                    class="w-full h-full object-cover object-center transition-transform duration-500 ease-out group-hover:scale-[1.02]"
                                >
                            @endif
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center p-6 text-center transition-transform duration-500 ease-out group-hover:scale-105">
                                <div class="w-14 h-14 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center text-2xl {{ $slide['accent'] }} mb-3 backdrop-blur-sm">
                                    <i class="fa-solid fa-image"></i>
                                </div>
                                <span class="text-xs font-extrabold tracking-widest uppercase text-white/90">{{ $slide['label'] }}</span>
                            </div>
                        @endif

                        <!-- Gradient Overlay -->
                        <div class="absolute inset-0 z-20 bg-gradient-to-t from-slate-950/90 via-slate-950/15 to-transparent pointer-events-none"></div>

                        <!-- Counter Badge -->
                        <div class="absolute top-2.5 left-2.5 sm:top-4 sm:left-4 z-20 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full bg-black/55 backdrop-blur-md border border-white/15 text-[9px] sm:text-[10px] font-mono font-bold text-white pointer-events-none">
                            {{ sprintf('%02d', $gIdx + 1) }} / {{ sprintf('%02d', count($kknGallery)) }}
                        </div>

                        <!-- Caption Bottom Left -->
                        <div class="absolute bottom-3 left-3 right-3 sm:bottom-6 sm:left-6 sm:right-6 z-20 text-left pointer-events-none space-y-0.5">
                            <h3 class="text-sm sm:text-lg font-extrabold text-white tracking-tight line-clamp-1">
                                {{ $slide['title'] }}
                            </h3>
                            <p class="text-[11px] sm:text-xs font-semibold {{ $slide['accent'] }} line-clamp-1">
                                {{ $slide['desc'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination Dots Only (Tanpa Tombol Panah Kiri/Kanan) -->
            <div class="flex items-center justify-center gap-2 pt-1">
                @foreach($kknGallery as $dIdx => $slide)
                    <button
                        type="button"
                        @click="goTo({{ $dIdx }})"
                        class="h-2 rounded-full transition-all duration-300 cursor-pointer"
                        :class="active === {{ $dIdx }} ? 'w-7 bg-sky-400 shadow-sm shadow-sky-400/50' : 'w-2 bg-white/30 hover:bg-white/60'"
                        aria-label="Slide {{ $dIdx + 1 }}"
                    ></button>
                @endforeach
            </div>
        </div>

        <!-- Tombol Kembali ke Beranda -->
        <div class="flex items-center justify-center pt-2">
            <a href="{{ route('home') }}" class="px-7 py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-bold shadow-lg shadow-blue-600/30 border border-white/15 transition-all inline-flex items-center gap-2.5">
                <i class="fa-solid fa-arrow-left text-xs"></i>
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </div>
</section>

<!-- Audio Latar KKNT UNDIPA Makassar 2026 (Autoplay + Loop) -->
<audio id="kknBgmAudio" preload="auto" autoplay loop playsinline class="hidden">
    <source src="{{ asset('audio/kkn-undipa-2026.mp3') }}" type="audio/mpeg">
</audio>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const audio = document.getElementById('kknBgmAudio');
    if (!audio) return;

    audio.loop = true;
    audio.volume = 0.7;

    const removeUnlockListeners = () => {
        ['click', 'touchstart', 'pointerdown', 'keydown'].forEach((evt) => {
            window.removeEventListener(evt, unlockHandler);
        });
    };

    const tryAutoplay = () => {
        const playPromise = audio.play();
        if (playPromise !== undefined) {
            playPromise.then(() => {
                removeUnlockListeners();
            }).catch(() => {});
        }
    };

    const unlockHandler = () => {
        if (audio.paused) {
            tryAutoplay();
        }
    };

    ['click', 'touchstart', 'pointerdown', 'keydown'].forEach((evt) => {
        window.addEventListener(evt, unlockHandler, { passive: true });
    });

    // Fallback loop apabila browser tidak memicu loop otomatis
    audio.addEventListener('ended', function () {
        audio.currentTime = 0;
        audio.play().catch(() => {});
    });

    tryAutoplay();
});
</script>
@endsection
