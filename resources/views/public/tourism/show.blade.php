@extends('layouts.public')

@section('title', $wisata['nama'] . ' - Pariwisata Kecamatan Mallusetasi')
@section('meta_description', \Illuminate\Support\Str::limit($wisata['ringkasan'] ?? ($wisata['tagline'] ?? ''), 160))
@section('meta_keywords', implode(', ', array_filter([$wisata['nama'], $wisata['kategori'] ?? null, $wisata['desa'] ?? null, 'Pariwisata Mallusetasi', 'Wisata Kabupaten Barru'])))
@section('og_image', $wisata['foto_utama'] ?? asset('images/hero/kantor-camat.jpg'))
@section('markdown_url', route('seo.md.tourism.show', ['slug' => $wisata['slug']]))

@push('structured_data')
@php
    $wisataUrl = route('tourism.show', ['slug' => $wisata['slug']]);
    $attractionSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'TouristAttraction',
        'name' => $wisata['nama'],
        'description' => $wisata['ringkasan'] ?? ($wisata['tagline'] ?? ''),
        'touristType' => $wisata['kategori'] ?? 'Wisata Pesisir & Alam',
        'url' => $wisataUrl,
        'image' => array_values(array_filter(array_merge([$wisata['foto_utama'] ?? null], $wisata['galeri'] ?? []))),
        'publicAccess' => true,
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $wisata['lokasi'] ?? '',
            'addressLocality' => $wisata['desa'] ?? 'Mallusetasi',
            'addressRegion' => 'Kabupaten Barru, Sulawesi Selatan',
            'addressCountry' => 'ID',
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => $wisata['latitude'] ?? -4.1834,
            'longitude' => $wisata['longitude'] ?? 119.6272,
        ],
    ];
    $wisataBreadcrumb = app(\App\Services\SeoContentService::class)->breadcrumbSchema([
        ['name' => 'Beranda', 'url' => route('home')],
        ['name' => 'Pariwisata', 'url' => route('tourism.index')],
        ['name' => $wisata['nama'], 'url' => $wisataUrl],
    ]);
@endphp
<script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($attractionSchema) !!}</script>
<script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($wisataBreadcrumb) !!}</script>
@endpush

@push('styles')
<style>
    /* Hapus scrolling bar vertikal pada tampilan laman detail pariwisata (tetap bisa di-scroll normal) */
    html, body {
        scrollbar-width: none !important;
        -ms-overflow-style: none !important;
    }
    html::-webkit-scrollbar,
    body::-webkit-scrollbar,
    *::-webkit-scrollbar {
        display: none !important;
        width: 0px !important;
        height: 0px !important;
        background: transparent !important;
    }
</style>
@endpush

@section('content')

<!-- ========================================== -->
<!-- KONTEN DETAIL OBJEK WISATA                 -->
<!-- (INFO UTAMA, JARAK PENGUNJUNG, SLIDER, DLL)-->
<!-- ========================================== -->
<div 
    class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-10"
    x-data="pariwisataDetailApp()"
    x-init="initApp()"
>
    <!-- Breadcrumb & Informasi Utama Objek Wisata -->
    <div class="space-y-4" data-aos="fade-up" data-aos-duration="600">
        <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider flex flex-wrap items-center gap-1.5">
            <a href="{{ route('home') }}" class="hover:text-blue-600 transition-colors flex items-center gap-1.5">
                <i class="fa-solid fa-house text-[10px] text-blue-600"></i>
                <span>BERANDA</span>
            </a>
            <span class="text-slate-300">/</span>
            <a href="{{ route('tourism.index') }}" class="hover:text-blue-600 transition-colors">PARIWISATA</a>
            <span class="text-slate-300">/</span>
            <span class="text-blue-600 font-extrabold truncate max-w-[240px]">{{ $wisata['nama'] }}</span>
        </div>

        <div class="space-y-3 max-w-4xl">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200 font-bold text-xs">
                    <i class="fa-solid fa-umbrella-beach text-blue-600 text-[11px]"></i>
                    <span>{{ $wisata['kategori'] }}</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-700 border border-slate-200 text-xs font-semibold">
                    <i class="fa-solid fa-map-pin text-rose-500 text-[11px]"></i>
                    <span>{{ $wisata['desa'] }}</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-700 border border-slate-200 text-xs font-semibold">
                    <i class="fa-solid fa-clock text-amber-500 text-[11px]"></i>
                    <span>{{ $wisata['jam_operasional'] }}</span>
                </span>
            </div>

            <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-black text-slate-900 tracking-tight leading-tight">
                {{ $wisata['nama'] }}
            </h1>

            <p class="text-blue-600 text-sm sm:text-base font-semibold italic">
                &ldquo;{{ $wisata['tagline'] }}&rdquo;
            </p>

            <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                {{ $wisata['ringkasan'] }}
            </p>
        </div>
    </div>

    <!-- ================================================================= -->
    <!-- FITUR: KARTU INFO JARAK DARI LOKASI ORANG/MASYARAKAT KE DESTINASI -->
    <!-- ================================================================= -->
    <section class="rounded-3xl sm:rounded-[28px] bg-white border border-slate-200/90 p-6 sm:p-8 lg:p-10 shadow-sm relative overflow-hidden" data-aos="fade-up" data-aos-duration="700">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
            
            <!-- Kolom Kiri: Penjelasan & Tombol Navigasi -->
            <div class="lg:col-span-7 space-y-4">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-50 border border-blue-200 text-blue-700 text-[11px] font-extrabold uppercase tracking-wider">
                    <i class="fa-solid fa-location-arrow text-blue-600 text-xs"></i>
                    <span>INFO JARAK & RUTE PERJALANAN ANDA</span>
                </div>

                <h2 class="text-2xl sm:text-3xl lg:text-[32px] font-black text-slate-900 tracking-tight leading-snug">
                    Berapa Jarak ke {{ $wisata['nama'] }}?
                </h2>
                
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed max-w-xl font-normal">
                    Sistem otomatis menghitung jarak lurus dan perkiraan durasi perjalanan dari posisi Anda saat ini menuju titik lokasi <strong class="text-slate-900 font-bold">{{ $wisata['nama'] }}</strong> di {{ $wisata['desa'] }}.
                </p>

                <!-- Tombol Aksi Navigasi Google Maps -->
                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a 
                        :href="googleMapsDirectionUrl" 
                        target="_blank" 
                        rel="noopener noreferrer"
                        class="px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs sm:text-sm shadow-xs transition-all flex items-center gap-2 cursor-pointer"
                    >
                        <i class="fa-solid fa-diamond-turn-right text-sm"></i>
                        <span>Buka Navigasi Rute Google Maps</span>
                    </a>

                    <a 
                        href="{{ $wisata['google_maps_url'] }}" 
                        target="_blank" 
                        rel="noopener noreferrer"
                        class="px-4 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-700 font-bold text-xs sm:text-sm transition-all flex items-center gap-2 cursor-pointer"
                    >
                        <i class="fa-solid fa-map-location-dot text-xs text-blue-600"></i>
                        <span>Buka Titik Peta</span>
                    </a>
                </div>
            </div>

            <!-- Kolom Kanan: Kotak Perhitungan Jarak & Waktu Tempuh -->
            <div class="lg:col-span-5 space-y-4">
                <div class="p-5 sm:p-6 rounded-2xl bg-slate-50 border border-slate-200/90 space-y-4">
                    <div class="flex items-center justify-between text-xs pb-3 border-b border-slate-200/80">
                        <span class="text-[10px] uppercase font-extrabold text-slate-500 tracking-wider flex items-center gap-1.5">
                            <i class="fa-solid fa-location-crosshairs text-[11px] text-blue-600"></i>
                            <span>STATUS LOKASI:</span>
                        </span>
                        <div class="flex items-center gap-2">
                            <span 
                                class="text-xs font-semibold px-2.5 py-0.5 rounded-full border"
                                :class="locationStatus === 'granted' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : (locationStatus === 'prompting' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-slate-100 text-slate-600 border-slate-200')"
                                x-text="locationStatus === 'granted' ? 'GPS Perangkat Aktif' : (locationStatus === 'prompting' ? 'Mendeteksi...' : 'GPS Belum Aktif')"
                            ></span>
                            <button 
                                type="button" 
                                @click="requestLocation()" 
                                class="text-blue-600 hover:text-blue-800 text-[11px] font-bold cursor-pointer transition-colors p-1"
                                title="Segarkan deteksi lokasi GPS"
                            >
                                <i class="fa-solid fa-rotate text-[11px]" :class="{'fa-spin': locationStatus === 'prompting'}"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Angka Kilometer Besar -->
                    <div class="flex items-baseline gap-3">
                        <div class="text-5xl sm:text-6xl font-black text-blue-600 tracking-tight font-mono" x-text="distanceKm">
                            Menghitung...
                        </div>
                        <div>
                            <span class="text-base sm:text-lg font-black text-slate-900 block uppercase tracking-wider">KILOMETER</span>
                            <span class="text-[11px] text-slate-500 block font-medium">Jarak tempuh dari posisi Anda</span>
                        </div>
                    </div>

                    <!-- Estimasi Waktu Tempuh Mobil & Motor -->
                    <div class="pt-3 border-t border-slate-200/80 space-y-1.5">
                        <div class="text-[10px] uppercase font-extrabold text-slate-400 tracking-wider">PERKIRAAN WAKTU TEMPUH:</div>
                        <div class="grid grid-cols-2 gap-2.5 text-xs">
                            <div class="p-2.5 sm:p-3 rounded-xl bg-white border border-slate-200 flex items-center gap-2.5 shadow-2xs">
                                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-car text-sm"></i>
                                </div>
                                <div>
                                    <div class="text-[9px] text-slate-400 font-bold uppercase tracking-wider">MOBIL</div>
                                    <div class="font-black text-slate-900 text-xs sm:text-sm" x-text="durationCar"></div>
                                </div>
                            </div>
                            <div class="p-2.5 sm:p-3 rounded-xl bg-white border border-slate-200 flex items-center gap-2.5 shadow-2xs">
                                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-motorcycle text-sm"></i>
                                </div>
                                <div>
                                    <div class="text-[9px] text-slate-400 font-bold uppercase tracking-wider">MOTOR</div>
                                    <div class="font-black text-slate-900 text-xs sm:text-sm" x-text="durationMotor"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>


    <!-- ================================================================= -->
    <!-- GABUNGAN: GAMBAR SLIDER (KIRI) & IFRAME MAPS (KANAN)              -->
    <!-- ================================================================= -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch" data-aos="fade-up" data-aos-duration="700">
        
        <!-- 1. GAMBAR SLIDER (CAROUSEL GALERI OBJEK WISATA) (7 Kolom) -->
        <div class="lg:col-span-7 flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 text-xs font-bold text-slate-900 uppercase tracking-wider">
                    <i class="fa-solid fa-images text-blue-600"></i>
                    <span>Galeri Foto: <span class="text-blue-600 font-extrabold">{{ $wisata['nama'] }}</span></span>
                </div>

                <!-- Slide Counter & Next/Prev Controls -->
                <div class="flex items-center gap-2">
                    <button 
                        type="button" 
                        @click="prevSlide()" 
                        class="w-8 h-8 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 flex items-center justify-center text-xs shadow-xs transition-colors cursor-pointer"
                        aria-label="Foto Sebelumnya"
                    >
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <div class="text-xs font-mono font-bold text-slate-600 px-1">
                        <span x-text="currentSlideIndex + 1"></span> / <span>{{ count($wisata['galeri']) }}</span>
                    </div>
                    <button 
                        type="button" 
                        @click="nextSlide()" 
                        class="w-8 h-8 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 flex items-center justify-center text-xs shadow-xs transition-colors cursor-pointer"
                        aria-label="Foto Selanjutnya"
                    >
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
            </div>

            <!-- Viewport Slider Gambar -->
            <div class="relative rounded-3xl overflow-hidden shadow-lg bg-slate-900 h-72 sm:h-80 md:h-[400px] group">
                @foreach($wisata['galeri'] as $sIdx => $fotoUrl)
                    <div 
                        x-show="currentSlideIndex === {{ $sIdx }}"
                        x-transition:enter="transition ease-out duration-500"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-300"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-105"
                        class="absolute inset-0 bg-cover bg-center transition-all duration-500"
                        style="background-image: url('{{ $fotoUrl }}');"
                    >
                        <!-- Gradient Overlay Caption -->
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/20 to-transparent"></div>

                        <!-- Floating Caption -->
                        <div class="absolute bottom-0 inset-x-0 p-5 sm:p-6 text-white space-y-1.5">
                            <h4 class="text-lg sm:text-xl font-black text-white">{{ $wisata['nama'] }}</h4>
                            <p class="text-slate-200 text-xs line-clamp-2">{{ $wisata['ringkasan'] }}</p>
                        </div>
                    </div>
                @endforeach

                <!-- Navigation Arrow Overlays -->
                <button 
                    type="button" 
                    @click="prevSlide()"
                    class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/40 hover:bg-black/70 text-white flex items-center justify-center backdrop-blur-md transition-all opacity-0 group-hover:opacity-100 cursor-pointer"
                    aria-label="Sebelumnya"
                >
                    <i class="fa-solid fa-chevron-left text-xs"></i>
                </button>
                <button 
                    type="button" 
                    @click="nextSlide()"
                    class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/40 hover:bg-black/70 text-white flex items-center justify-center backdrop-blur-md transition-all opacity-0 group-hover:opacity-100 cursor-pointer"
                    aria-label="Selanjutnya"
                >
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </button>

                <!-- Dots Indicator -->
                <div class="absolute bottom-3 right-4 flex items-center gap-1.5 z-20">
                    @foreach($wisata['galeri'] as $sIdx => $fotoUrl)
                        <button 
                            type="button" 
                            @click="goToSlide({{ $sIdx }})"
                            class="h-1.5 rounded-full transition-all cursor-pointer"
                            :class="currentSlideIndex === {{ $sIdx }} ? 'w-5 bg-cyan-400' : 'w-2 bg-white/40 hover:bg-white/70'"
                            aria-label="Slide {{ $sIdx + 1 }}"
                        ></button>
                    @endforeach
                </div>
            </div>

            <!-- Thumbnails Strip Bawah Slider -->
            <div class="grid grid-cols-3 gap-2 sm:gap-3">
                @foreach($wisata['galeri'] as $sIdx => $fotoUrl)
                    <button 
                        type="button" 
                        @click="goToSlide({{ $sIdx }})"
                        class="h-16 sm:h-20 rounded-xl overflow-hidden border-2 transition-all cursor-pointer relative group"
                        :class="currentSlideIndex === {{ $sIdx }} ? 'border-blue-600 ring-2 ring-blue-600/30 scale-95' : 'border-transparent opacity-75 hover:opacity-100'"
                    >
                        <img src="{{ $fotoUrl }}" alt="{{ $wisata['nama'] }} {{ $sIdx + 1 }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                    </button>
                @endforeach
            </div>
        </div>

        <!-- 2. IFRAME MAPS (PETA INTERAKTIF GOOGLE MAPS) (5 Kolom) -->
        <div class="lg:col-span-5 flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 text-xs font-bold text-slate-900 uppercase tracking-wider">
                    <i class="fa-solid fa-map-location-dot text-blue-600"></i>
                    <span>Inframe Peta Lokasi</span>
                </div>

                <a 
                    href="{{ $wisata['google_maps_url'] }}" 
                    target="_blank" 
                    rel="noopener noreferrer"
                    class="text-xs font-bold text-blue-600 hover:text-blue-700 flex items-center gap-1"
                >
                    <span>Buka Peta Penuh</span>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                </a>
            </div>

            <!-- Iframe Map Card Responsif -->
            <div class="rounded-3xl overflow-hidden border border-slate-200 bg-white shadow-md flex-1 flex flex-col justify-between">
                <!-- Map Header Info -->
                <div class="bg-slate-900 text-white px-4 py-3 flex items-center justify-between text-xs">
                    <div class="flex items-center gap-2 truncate">
                        <i class="fa-solid fa-location-dot text-cyan-400 shrink-0"></i>
                        <span class="font-bold truncate text-white">{{ $wisata['nama'] }}</span>
                    </div>
                    <span class="font-mono text-cyan-300 text-[10px] shrink-0">
                        {{ $wisata['latitude'] }}, {{ $wisata['longitude'] }}
                    </span>
                </div>

                <!-- Iframe Google Maps Responsif -->
                <div class="w-full h-72 sm:h-80 md:h-[370px] bg-slate-100 relative">
                    <iframe 
                        src="{{ $wisata['embed_map_url'] }}" 
                        class="w-full h-full border-0" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Peta Lokasi {{ $wisata['nama'] }}"
                    ></iframe>
                </div>

                <!-- Map Footer Info -->
                <div class="bg-slate-50 px-4 py-2.5 border-t border-slate-200 text-xs text-slate-600 flex items-center justify-between">
                    <span class="text-[11px] truncate">{{ $wisata['lokasi'] }}</span>
                    <a 
                        :href="googleMapsDirectionUrl"
                        target="_blank"
                        class="text-[11px] font-bold text-blue-600 hover:underline shrink-0"
                    >
                        Petunjuk Arah &rarr;
                    </a>
                </div>
            </div>
        </div>

    </div>


    <!-- ================================================================= -->
    <!-- DESKRIPSI LENGKAP: TERDIRI DARI PARAGRAPH DAN LIST                -->
    <!-- ================================================================= -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 lg:p-10 shadow-sm space-y-8" data-aos="fade-up" data-aos-duration="700">
        
        <!-- Ulasan Narasi Paragraf -->
        <div class="space-y-4">
            <div class="flex items-center gap-2 text-xs font-bold text-blue-600 uppercase tracking-wider">
                <i class="fa-solid fa-align-left text-blue-600"></i>
                <span>DESKRIPSI & ULASAN TEMPAT WISATA</span>
            </div>
            <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                Mengenal Lebih Dekat {{ $wisata['nama'] }}
            </h3>
            
            <!-- Loop Paragraf Deskripsi -->
            <div class="space-y-3.5 text-slate-600 text-xs sm:text-sm leading-relaxed text-justify">
                @foreach($wisata['deskripsi_paragraf'] as $paragraf)
                    <p>{{ $paragraf }}</p>
                @endforeach
            </div>
        </div>

        <!-- Grid 3 Kelompok List Informasi -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 pt-6 border-t border-slate-100">
            
            <!-- LIST 1: DAYA TARIK UTAMA -->
            <div class="space-y-3">
                <div class="flex items-center gap-2 text-xs font-bold text-slate-900 uppercase tracking-wider">
                    <i class="fa-solid fa-star text-amber-500"></i>
                    <span>Daya Tarik Utama:</span>
                </div>
                <ul class="space-y-2 text-xs text-slate-600">
                    @foreach($wisata['daya_tarik'] as $dt)
                        <li class="flex items-start gap-2 bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                            <i class="fa-solid fa-circle-check text-emerald-500 text-xs mt-0.5 shrink-0"></i>
                            <span>{{ $dt }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- LIST 2: FASILITAS YANG TERSEDIA -->
            <div class="space-y-3">
                <div class="flex items-center gap-2 text-xs font-bold text-slate-900 uppercase tracking-wider">
                    <i class="fa-solid fa-cubes-stacked text-blue-500"></i>
                    <span>Fasilitas Tersedia:</span>
                </div>
                <ul class="space-y-2 text-xs text-slate-600">
                    @foreach($wisata['fasilitas'] as $fas)
                        <li class="flex items-start gap-2 bg-blue-50/50 p-2.5 rounded-xl border border-blue-100/60">
                            <i class="fa-solid fa-check text-blue-600 text-xs mt-0.5 shrink-0"></i>
                            <span>{{ $fas }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- LIST 3: JAM OPERASIONAL, TIKET & TIPS BERKUNJUNG -->
            <div class="space-y-3">
                <div class="flex items-center gap-2 text-xs font-bold text-slate-900 uppercase tracking-wider">
                    <i class="fa-solid fa-circle-info text-sky-600"></i>
                    <span>Jam Buka, Tiket & Tips:</span>
                </div>
                
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2.5 text-xs">
                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase">Jam Operasional:</span>
                        <span class="font-bold text-slate-800">{{ $wisata['jam_operasional'] }}</span>
                    </div>
                    <div class="pt-2 border-t border-slate-200">
                        <span class="text-slate-400 block text-[10px] font-bold uppercase">Estimasi Tiket / Biaya:</span>
                        <span class="font-bold text-emerald-700">{{ $wisata['tiket_masuk'] }}</span>
                    </div>
                    @if(!empty($wisata['rating']) || !empty($wisata['whatsapp']) || !empty($wisata['instagram']))
                        <div class="pt-2 border-t border-slate-200 space-y-1.5">
                            @if(!empty($wisata['rating']))
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-400 text-[10px] font-bold uppercase">Rating Pengunjung:</span>
                                    <span class="inline-flex items-center gap-1 font-extrabold text-amber-600">
                                        <i class="fa-solid fa-star text-[10px]"></i> {{ number_format((float) $wisata['rating'], 1) }} / 5.0
                                    </span>
                                </div>
                            @endif
                            @if(!empty($wisata['whatsapp']))
                                @php
                                    $waNum = preg_replace('/[^0-9]/', '', (string) $wisata['whatsapp']);
                                    if (str_starts_with($waNum, '0')) {
                                        $waNum = '62' . substr($waNum, 1);
                                    }
                                @endphp
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-slate-400 text-[10px] font-bold uppercase">WhatsApp Pengelola:</span>
                                    <a href="https://wa.me/{{ $waNum }}" target="_blank" rel="noopener noreferrer" class="font-mono font-bold text-emerald-700 hover:underline">
                                        <i class="fa-brands fa-whatsapp mr-0.5"></i>{{ $wisata['whatsapp'] }}
                                    </a>
                                </div>
                            @endif
                            @if(!empty($wisata['instagram']))
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-slate-400 text-[10px] font-bold uppercase">Instagram:</span>
                                    <a href="https://www.instagram.com/{{ ltrim((string) $wisata['instagram'], '@') }}" target="_blank" rel="noopener noreferrer" class="font-bold text-pink-600 hover:underline">
                                        {{ '@' . ltrim((string) $wisata['instagram'], '@') }}
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endif
                    <div class="pt-2 border-t border-slate-200 space-y-1">
                        <span class="text-slate-500 block text-[10px] font-bold uppercase">Tips Praktis Berkunjung:</span>
                        <ul class="space-y-1 text-slate-600 text-[11px]">
                            @foreach($wisata['tips_berkunjung'] as $tip)
                                <li class="flex items-start gap-1.5">
                                    <i class="fa-solid fa-lightbulb text-amber-500 text-[10px] mt-0.5 shrink-0"></i>
                                    <span>{{ $tip }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

        </div>

    </div>


    <!-- ================================================================= -->
    <!-- REKOMENDASI OBJEK WISATA LAINNYA DI KECAMATAN MALLUSETASI         -->
    <!-- ================================================================= -->
    <div class="space-y-6 pt-4" data-aos="fade-up" data-aos-duration="700">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
            <div>
                <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mb-1">
                    DESTINASI LAINNYA
                </div>
                <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                    Jelajahi Objek Wisata Lainnya di Mallusetasi
                </h3>
            </div>
            <a 
                href="{{ route('tourism.index') }}" 
                class="text-xs font-bold text-blue-600 hover:text-blue-800 flex items-center gap-1.5"
            >
                <i class="fa-solid fa-arrow-left text-[10px]"></i>
                <span>Lihat Semua Katalog Wisata</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            @foreach($otherWisata as $other)
                <a 
                    href="{{ route('tourism.show', $other['slug']) }}"
                    class="bg-white rounded-2xl border border-slate-200 hover:border-blue-400 hover:shadow-lg transition-all duration-300 overflow-hidden flex flex-col justify-between group"
                >
                    <div class="relative h-36 overflow-hidden bg-slate-900">
                        <img 
                            src="{{ $other['foto_utama'] }}" 
                            alt="{{ $other['nama'] }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                            loading="lazy"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent pointer-events-none"></div>
                        <div class="absolute top-2 left-2">
                            <span class="px-2 py-0.5 rounded-full bg-slate-900/80 backdrop-blur-md text-cyan-300 font-bold text-[9px]">
                                {{ $other['desa'] }}
                            </span>
                        </div>
                    </div>

                    <div class="p-4 flex-1 flex flex-col justify-between space-y-2">
                        <h4 class="text-sm font-black text-slate-900 group-hover:text-blue-600 transition-colors line-clamp-1">
                            {{ $other['nama'] }}
                        </h4>
                        <p class="text-slate-500 text-[11px] line-clamp-2">
                            {{ $other['ringkasan'] }}
                        </p>
                        <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] font-bold text-blue-600">
                            <span>Buka Laman &rarr;</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

</div>

<!-- ========================================== -->
<!-- SCRIPT: ALPINE.JS PERHITUNGAN JARAK & SLIDER -->
<!-- ========================================== -->
<script>
    function pariwisataDetailApp() {
        return {
            destLat: {{ $wisata['latitude'] }},
            destLng: {{ $wisata['longitude'] }},
            userLat: null,
            userLng: null,
            locationStatus: 'prompting',
            startingPointName: 'Mendeteksi GPS...',

            currentSlideIndex: 0,
            sliderTimer: null,
            totalSlides: {{ count($wisata['galeri']) }},

            initApp() {
                this.requestLocation();
                this.startSlider();
            },

            requestLocation() {
                this.locationStatus = 'prompting';

                if (!navigator.geolocation) {
                    this.locationStatus = 'error';
                    this.userLat = -4.1834;
                    this.userLng = 119.6272;
                    return;
                }

                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        this.userLat = position.coords.latitude;
                        this.userLng = position.coords.longitude;
                        this.locationStatus = 'granted';
                    },
                    (error) => {
                        console.warn('Izin lokasi tidak diberikan:', error);
                        this.locationStatus = 'denied';
                        this.userLat = -4.1834;
                        this.userLng = 119.6272;
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 60000
                    }
                );
            },

            calculateDistance(lat1, lon1, lat2, lon2) {
                if (!lat1 || !lon1 || !lat2 || !lon2) return 0;
                const R = 6371;
                const dLat = (lat2 - lat1) * Math.PI / 180;
                const dLon = (lon2 - lon1) * Math.PI / 180;
                const a = 
                    Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                    Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * 
                    Math.sin(dLon / 2) * Math.sin(dLon / 2);
                const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                return R * c;
            },

            get distanceKm() {
                if (!this.userLat || !this.userLng) return '0.0';
                const dist = this.calculateDistance(this.userLat, this.userLng, this.destLat, this.destLng);
                if (dist < 1) {
                    return (dist * 1000).toFixed(0) + ' m';
                }
                return dist.toFixed(1);
            },

            get durationCar() {
                if (!this.userLat || !this.userLng) return '-';
                const dist = this.calculateDistance(this.userLat, this.userLng, this.destLat, this.destLng);
                const minutes = Math.max(3, Math.round((dist / 45) * 60));
                if (minutes >= 60) {
                    const hours = Math.floor(minutes / 60);
                    const remMin = minutes % 60;
                    return `± ${hours} jam ${remMin > 0 ? remMin + ' mnt' : ''}`;
                }
                return `± ${minutes} menit`;
            },

            get durationMotor() {
                if (!this.userLat || !this.userLng) return '-';
                const dist = this.calculateDistance(this.userLat, this.userLng, this.destLat, this.destLng);
                const minutes = Math.max(2, Math.round((dist / 55) * 60));
                if (minutes >= 60) {
                    const hours = Math.floor(minutes / 60);
                    const remMin = minutes % 60;
                    return `± ${hours} jam ${remMin > 0 ? remMin + ' mnt' : ''}`;
                }
                return `± ${minutes} menit`;
            },

            get googleMapsDirectionUrl() {
                if (this.userLat && this.userLng) {
                    return `https://www.google.com/maps/dir/?api=1&origin=${this.userLat},${this.userLng}&destination=${this.destLat},${this.destLng}&travelmode=driving`;
                }
                return "{{ $wisata['google_maps_url'] }}";
            },

            startSlider() {
                if (this.sliderTimer) clearInterval(this.sliderTimer);
                this.sliderTimer = setInterval(() => {
                    this.nextSlide();
                }, 5000);
            },
            nextSlide() {
                if (this.totalSlides > 0) {
                    this.currentSlideIndex = (this.currentSlideIndex + 1) % this.totalSlides;
                }
            },
            prevSlide() {
                if (this.totalSlides > 0) {
                    this.currentSlideIndex = (this.currentSlideIndex - 1 + this.totalSlides) % this.totalSlides;
                }
            },
            goToSlide(idx) {
                this.currentSlideIndex = idx;
                this.startSlider();
            }
        };
    }
</script>
@endsection
