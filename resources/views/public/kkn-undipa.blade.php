@extends('layouts.public')

@section('title', 'KKN Tematik Universitas DIPA Makassar 2026 - Kecamatan Mallusetasi')
@section('meta_description', 'Informasi program KKN Tematik Universitas Dipa (UNDIPA) Makassar 2026 dalam pengembangan Portal Resmi Pelayanan Publik Digital Kecamatan Mallusetasi, Kabupaten Barru.')

@section('content')
<!-- ========================================== -->
<!-- 1. HERO SECTION                            -->
<!-- ========================================== -->
<section class="relative w-full overflow-hidden bg-gradient-to-b from-[#030D1B] via-[#0B2247] to-[#071D3E] pt-10 sm:pt-14 lg:pt-16 pb-16 sm:pb-20 lg:pb-24">
    <div class="absolute inset-0 z-0 bg-gradient-to-b from-[#030D1B] via-[#0B2247] to-[#071D3E] pointer-events-none"></div>
    <div class="absolute -top-32 -left-32 w-80 h-80 bg-blue-600/20 rounded-full blur-3xl pointer-events-none z-0"></div>
    <div class="absolute -bottom-32 -right-32 w-80 h-80 bg-sky-400/15 rounded-full blur-3xl pointer-events-none z-0"></div>

    <div class="relative z-20 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="backdrop-blur-2xl bg-white/[0.07] border border-white/20 rounded-3xl sm:rounded-[32px] p-6 sm:p-10 lg:p-12 text-white shadow-2xl relative overflow-hidden" data-aos="fade-down" data-aos-duration="700">
            <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-white/40 to-transparent z-10 pointer-events-none"></div>

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">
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

        <!-- Bagan Struktur Organisasi Tim (Menyatu dengan Section Hero, Formasi 2-3-3 + 3D Flip Foto) -->
        @php
            $kknRow1 = [
                ['name' => 'GIOVANO HIZKIA LATI', 'num' => 1, 'front' => null, 'back' => null],
                ['name' => 'EUANGGELION KODO TODINGAN', 'num' => 2, 'front' => null, 'back' => null],
            ];
            $kknRow2 = [
                ['name' => 'AHMAD RAIHAN NOOR AZHAR', 'num' => 3, 'front' => null, 'back' => null],
                ['name' => 'JURNALIA ALTIRSA MADETEN', 'num' => 4, 'front' => null, 'back' => null],
                ['name' => 'RAHIL RAHMAT HAMID', 'num' => 5, 'front' => null, 'back' => null],
            ];
            $kknRow3 = [
                ['name' => 'JESSICA AGNESYA URIA', 'num' => 6, 'front' => null, 'back' => null],
                ['name' => 'ELDA SILAMBA', 'num' => 7, 'front' => null, 'back' => null],
                ['name' => 'FRANSISKA TUMANAN', 'num' => 8, 'front' => null, 'back' => null],
            ];
        @endphp

        <style>
            .kkn-flip-card {
                perspective: 1200px;
            }
            .kkn-flip-inner {
                position: relative;
                width: 100%;
                height: 100%;
                transform-style: preserve-3d;
                transition: transform 0.65s cubic-bezier(0.4, 0.2, 0.2, 1);
            }
            .kkn-flip-card:hover .kkn-flip-inner,
            .kkn-flip-card.is-flipped .kkn-flip-inner {
                transform: rotateY(180deg);
            }
            .kkn-flip-face {
                position: absolute;
                inset: 0;
                backface-visibility: hidden;
                -webkit-backface-visibility: hidden;
            }
            .kkn-flip-back {
                transform: rotateY(180deg);
            }
        </style>

        <div class="backdrop-blur-2xl bg-white/[0.07] border border-white/20 rounded-3xl sm:rounded-[32px] p-6 sm:p-10 shadow-2xl relative overflow-hidden space-y-8" data-aos="fade-up">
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
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 max-w-2xl mx-auto">
                @foreach($kknRow1 as $member)
                    <div class="kkn-flip-card h-[245px] cursor-pointer" onclick="this.classList.toggle('is-flipped')">
                        <div class="kkn-flip-inner">
                            <!-- Sisi Depan Card (Style Website: Navy) -->
                            <div class="kkn-flip-face bg-[#0B2247]/95 backdrop-blur-md border border-white/20 rounded-3xl p-6 shadow-lg flex flex-col items-center justify-center text-center gap-4 text-white">
                                <div class="w-28 h-36 rounded-2xl overflow-hidden border border-white/20 bg-white/10 flex flex-col items-center justify-center text-sky-300 shrink-0 shadow-2xs">
                                    @if(!empty($member['front']))
                                        <img src="{{ asset($member['front']) }}" alt="{{ $member['name'] }}" class="w-full h-full object-cover">
                                    @else
                                        <i class="fa-solid fa-user text-2xl mb-1.5 text-sky-300"></i>
                                        <span class="text-[10px] font-bold tracking-wider uppercase">FOTO {{ $member['num'] }}</span>
                                    @endif
                                </div>
                                <h3 class="text-xs sm:text-sm font-black text-white tracking-tight leading-snug pt-1 border-t border-white/15 w-full">
                                    {{ $member['name'] }}
                                </h3>
                            </div>

                            <!-- Sisi Belakang Card (Kuning Gading + Border Emas) -->
                            <div class="kkn-flip-face kkn-flip-back bg-[#F3E5AB] border-2 border-[#D5AF37] rounded-3xl p-6 shadow-xl flex flex-col items-center justify-center text-center gap-4 text-[#0B2247]">
                                <div class="w-28 h-36 rounded-2xl overflow-hidden border border-[#D5AF37]/70 bg-[#FAF2CF] flex flex-col items-center justify-center text-[#0B2247] shrink-0 shadow-2xs">
                                    @if(!empty($member['back']))
                                        <img src="{{ asset($member['back']) }}" alt="{{ $member['name'] }} (Belakang)" class="w-full h-full object-cover">
                                    @else
                                        <i class="fa-solid fa-user-tie text-2xl mb-1.5 text-[#0B2247]"></i>
                                        <span class="text-[10px] font-bold tracking-wider uppercase">FOTO {{ $member['num'] }} (2)</span>
                                    @endif
                                </div>
                                <h3 class="text-xs sm:text-sm font-black text-[#0B2247] tracking-tight leading-snug pt-1 border-t border-[#D5AF37]/40 w-full">
                                    {{ $member['name'] }}
                                </h3>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Garis Penghubung Baris 1 (2 Kartu) -> Baris 2 (3 Kartu) -->
            <div class="hidden sm:block pointer-events-none" aria-hidden="true">
                <div class="grid grid-cols-2 gap-6 max-w-2xl mx-auto relative">
                    <div class="flex justify-center"><div class="w-0.5 h-5 bg-sky-300/40"></div></div>
                    <div class="flex justify-center"><div class="w-0.5 h-5 bg-sky-300/40"></div></div>
                    <div class="absolute bottom-0 left-[calc(25%-6px)] right-[calc(25%-6px)] h-0.5 bg-sky-300/40"></div>
                </div>
                <div class="flex justify-center">
                    <div class="w-0.5 h-5 bg-sky-300/40"></div>
                </div>
                <div class="grid grid-cols-3 gap-6 relative">
                    <div class="absolute top-0 left-[calc(16.6667%-8px)] right-[calc(16.6667%-8px)] h-0.5 bg-sky-300/40"></div>
                    <div class="flex justify-center"><div class="w-0.5 h-5 bg-sky-300/40"></div></div>
                    <div class="flex justify-center"><div class="w-0.5 h-5 bg-sky-300/40"></div></div>
                    <div class="flex justify-center"><div class="w-0.5 h-5 bg-sky-300/40"></div></div>
                </div>
            </div>
            <div class="sm:hidden h-6"></div>

            <!-- Baris 2: Formasi 3 -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                @foreach($kknRow2 as $member)
                    <div class="kkn-flip-card h-[245px] cursor-pointer" onclick="this.classList.toggle('is-flipped')">
                        <div class="kkn-flip-inner">
                            <!-- Sisi Depan Card (Style Website: Navy) -->
                            <div class="kkn-flip-face bg-[#0B2247]/95 backdrop-blur-md border border-white/20 rounded-3xl p-6 shadow-lg flex flex-col items-center justify-center text-center gap-4 text-white">
                                <div class="w-28 h-36 rounded-2xl overflow-hidden border border-white/20 bg-white/10 flex flex-col items-center justify-center text-sky-300 shrink-0 shadow-2xs">
                                    @if(!empty($member['front']))
                                        <img src="{{ asset($member['front']) }}" alt="{{ $member['name'] }}" class="w-full h-full object-cover">
                                    @else
                                        <i class="fa-solid fa-user text-2xl mb-1.5 text-sky-300"></i>
                                        <span class="text-[10px] font-bold tracking-wider uppercase">FOTO {{ $member['num'] }}</span>
                                    @endif
                                </div>
                                <h3 class="text-xs sm:text-sm font-black text-white tracking-tight leading-snug pt-1 border-t border-white/15 w-full">
                                    {{ $member['name'] }}
                                </h3>
                            </div>

                            <!-- Sisi Belakang Card (Kuning Gading + Border Emas) -->
                            <div class="kkn-flip-face kkn-flip-back bg-[#F3E5AB] border-2 border-[#D5AF37] rounded-3xl p-6 shadow-xl flex flex-col items-center justify-center text-center gap-4 text-[#0B2247]">
                                <div class="w-28 h-36 rounded-2xl overflow-hidden border border-[#D5AF37]/70 bg-[#FAF2CF] flex flex-col items-center justify-center text-[#0B2247] shrink-0 shadow-2xs">
                                    @if(!empty($member['back']))
                                        <img src="{{ asset($member['back']) }}" alt="{{ $member['name'] }} (Belakang)" class="w-full h-full object-cover">
                                    @else
                                        <i class="fa-solid fa-user-tie text-2xl mb-1.5 text-[#0B2247]"></i>
                                        <span class="text-[10px] font-bold tracking-wider uppercase">FOTO {{ $member['num'] }} (2)</span>
                                    @endif
                                </div>
                                <h3 class="text-xs sm:text-sm font-black text-[#0B2247] tracking-tight leading-snug pt-1 border-t border-[#D5AF37]/40 w-full">
                                    {{ $member['name'] }}
                                </h3>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Garis Penghubung Baris 2 (3 Kartu) -> Baris 3 (3 Kartu) -->
            <div class="hidden sm:block pointer-events-none" aria-hidden="true">
                <div class="grid grid-cols-3 gap-6 relative">
                    <div class="flex justify-center"><div class="w-0.5 h-5 bg-sky-300/40"></div></div>
                    <div class="flex justify-center"><div class="w-0.5 h-5 bg-sky-300/40"></div></div>
                    <div class="flex justify-center"><div class="w-0.5 h-5 bg-sky-300/40"></div></div>
                    <div class="absolute bottom-0 left-[calc(16.6667%-8px)] right-[calc(16.6667%-8px)] h-0.5 bg-sky-300/40"></div>
                </div>
                <div class="grid grid-cols-3 gap-6">
                    <div class="flex justify-center"><div class="w-0.5 h-5 bg-sky-300/40"></div></div>
                    <div class="flex justify-center"><div class="w-0.5 h-5 bg-sky-300/40"></div></div>
                    <div class="flex justify-center"><div class="w-0.5 h-5 bg-sky-300/40"></div></div>
                </div>
            </div>
            <div class="sm:hidden h-6"></div>

            <!-- Baris 3: Formasi 3 -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                @foreach($kknRow3 as $member)
                    <div class="kkn-flip-card h-[245px] cursor-pointer" onclick="this.classList.toggle('is-flipped')">
                        <div class="kkn-flip-inner">
                            <!-- Sisi Depan Card (Style Website: Navy) -->
                            <div class="kkn-flip-face bg-[#0B2247]/95 backdrop-blur-md border border-white/20 rounded-3xl p-6 shadow-lg flex flex-col items-center justify-center text-center gap-4 text-white">
                                <div class="w-28 h-36 rounded-2xl overflow-hidden border border-white/20 bg-white/10 flex flex-col items-center justify-center text-sky-300 shrink-0 shadow-2xs">
                                    @if(!empty($member['front']))
                                        <img src="{{ asset($member['front']) }}" alt="{{ $member['name'] }}" class="w-full h-full object-cover">
                                    @else
                                        <i class="fa-solid fa-user text-2xl mb-1.5 text-sky-300"></i>
                                        <span class="text-[10px] font-bold tracking-wider uppercase">FOTO {{ $member['num'] }}</span>
                                    @endif
                                </div>
                                <h3 class="text-xs sm:text-sm font-black text-white tracking-tight leading-snug pt-1 border-t border-white/15 w-full">
                                    {{ $member['name'] }}
                                </h3>
                            </div>

                            <!-- Sisi Belakang Card (Kuning Gading + Border Emas) -->
                            <div class="kkn-flip-face kkn-flip-back bg-[#F3E5AB] border-2 border-[#D5AF37] rounded-3xl p-6 shadow-xl flex flex-col items-center justify-center text-center gap-4 text-[#0B2247]">
                                <div class="w-28 h-36 rounded-2xl overflow-hidden border border-[#D5AF37]/70 bg-[#FAF2CF] flex flex-col items-center justify-center text-[#0B2247] shrink-0 shadow-2xs">
                                    @if(!empty($member['back']))
                                        <img src="{{ asset($member['back']) }}" alt="{{ $member['name'] }} (Belakang)" class="w-full h-full object-cover">
                                    @else
                                        <i class="fa-solid fa-user-tie text-2xl mb-1.5 text-[#0B2247]"></i>
                                        <span class="text-[10px] font-bold tracking-wider uppercase">FOTO {{ $member['num'] }} (2)</span>
                                    @endif
                                </div>
                                <h3 class="text-xs sm:text-sm font-black text-[#0B2247] tracking-tight leading-snug pt-1 border-t border-[#D5AF37]/40 w-full">
                                    {{ $member['name'] }}
                                </h3>
                            </div>
                        </div>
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
                    'image' => null,
                ],
                [
                    'title' => 'Perancangan Sistem Informasi',
                    'desc' => 'Pengembangan Portal Pelayanan Digital',
                    'label' => 'FOTO GALERI 2',
                    'gradient' => 'from-cyan-900/85 via-[#071D3E] to-slate-950',
                    'accent' => 'text-cyan-300',
                    'image' => null,
                ],
                [
                    'title' => 'Uji Coba Layanan Surat & Tanda Tangan Elektronik (TTE)',
                    'desc' => 'Verifikasi Dokumen & Kode Tracking',
                    'label' => 'FOTO GALERI 3',
                    'gradient' => 'from-indigo-900/85 via-[#0B2247] to-slate-950',
                    'accent' => 'text-indigo-300',
                    'image' => null,
                ],
                [
                    'title' => 'Sosialisasi Layanan Digital',
                    'desc' => 'Bersama Masyarakat Kecamatan Mallusetasi',
                    'label' => 'FOTO GALERI 4',
                    'gradient' => 'from-amber-700/85 via-orange-900/80 to-slate-950',
                    'accent' => 'text-amber-300',
                    'image' => null,
                ],
                [
                    'title' => 'Dokumentasi Tim KKNT',
                    'desc' => 'KKNT UNDIPA Makassar 2026',
                    'label' => 'FOTO GALERI 5',
                    'gradient' => 'from-rose-900/80 via-[#1E1030] to-slate-950',
                    'accent' => 'text-rose-300',
                    'image' => null,
                ],
            ];
        @endphp

        <div
            class="backdrop-blur-2xl bg-white/[0.07] border border-white/20 rounded-3xl sm:rounded-[32px] p-6 sm:p-10 shadow-2xl relative overflow-hidden space-y-8"
            data-aos="fade-up"
            x-data="{
                active: 0,
                total: {{ count($kknGallery) }},
                timer: null,
                touchStartX: 0,
                init() {
                    this.startAutoplay();
                },
                startAutoplay() {
                    this.stopAutoplay();
                    this.timer = setInterval(() => {
                        this.next();
                    }, 8000);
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
                class="relative h-[260px] sm:h-[340px] md:h-[380px] flex items-center justify-center overflow-hidden select-none"
                style="perspective: 1400px;"
                @touchstart.passive="onTouchStart($event)"
                @touchend.passive="onTouchEnd($event)"
            >
                @foreach($kknGallery as $gIdx => $slide)
                    <div
                        @click="if (getOffset({{ $gIdx }}) !== 0) goTo({{ $gIdx }})"
                        :style="getSlideStyle({{ $gIdx }})"
                        :class="getOffset({{ $gIdx }}) === 0 ? 'shadow-2xl ring-1 ring-white/25' : 'cursor-pointer hover:opacity-95 shadow-xl ring-1 ring-white/15'"
                        class="group absolute w-[84%] sm:w-[68%] md:w-[58%] h-[230px] sm:h-[300px] md:h-[335px] rounded-2xl sm:rounded-3xl overflow-hidden transition-all duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] bg-gradient-to-br {{ $slide['gradient'] }}"
                    >
                        @if(!empty($slide['image']))
                            <img
                                src="{{ asset($slide['image']) }}"
                                alt="{{ $slide['title'] }}"
                                class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
                            >
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center p-6 text-center transition-transform duration-500 ease-out group-hover:scale-105">
                                <div class="w-14 h-14 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center text-2xl {{ $slide['accent'] }} mb-3 backdrop-blur-sm">
                                    <i class="fa-solid fa-image"></i>
                                </div>
                                <span class="text-xs font-extrabold tracking-widest uppercase text-white/90">{{ $slide['label'] }}</span>
                            </div>
                        @endif

                        <!-- Gradient Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent pointer-events-none"></div>

                        <!-- Counter Badge -->
                        <div class="absolute top-3.5 left-3.5 sm:top-4 sm:left-4 px-2.5 py-1 rounded-full bg-black/55 backdrop-blur-md border border-white/15 text-[10px] font-mono font-bold text-white pointer-events-none">
                            {{ sprintf('%02d', $gIdx + 1) }} / {{ sprintf('%02d', count($kknGallery)) }}
                        </div>

                        <!-- Caption Bottom Left -->
                        <div class="absolute bottom-4 left-4 right-4 sm:bottom-6 sm:left-6 sm:right-6 text-left pointer-events-none space-y-0.5">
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
@endsection
