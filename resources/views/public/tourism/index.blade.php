@extends('layouts.public')

@section('title', 'Pariwisata & Destinasi Wisata Unggulan - Kecamatan Mallusetasi')
@section('meta_description', 'Jelajahi katalog destinasi wisata resmi Kecamatan Mallusetasi, Kabupaten Barru: Pulau Dutungan, Bujung Mattimboe, dan Air Terjun Manuba beserta info lokasi, fasilitas, tiket, dan peta.')
@section('meta_keywords', 'Pariwisata Kecamatan Mallusetasi, Wisata Kabupaten Barru, Pulau Dutungan, Bujung Mattimboe, Air Terjun Manuba, Objek Wisata Sulawesi Selatan')
@section('markdown_url', route('seo.md.tourism.index'))

@push('structured_data')
@php
    $tourismCollectionSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'url' => route('tourism.index'),
        'name' => 'Pariwisata & Destinasi Wisata Unggulan Kecamatan Mallusetasi',
        'description' => 'Direktori objek wisata alam, pulau tropis, dan pantai unggulan di Kecamatan Mallusetasi, Kabupaten Barru.',
        'inLanguage' => 'id-ID',
        'isPartOf' => ['@id' => url('/#website')],
    ];
    $tourismItems = collect($destinasiWisata ?? [])->values()->map(fn($w, $idx) => [
        '@type' => 'ListItem',
        'position' => $idx + 1,
        'item' => [
            '@type' => 'TouristAttraction',
            'name' => $w['nama'] ?? '',
            'description' => $w['ringkasan'] ?? '',
            'url' => route('tourism.show', ['slug' => $w['slug']]),
            'image' => $w['foto_utama'] ?? null,
        ],
    ])->all();
    $tourismListSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'itemListElement' => $tourismItems,
    ];
    $tourismIndexBreadcrumb = app(\App\Services\SeoContentService::class)->breadcrumbSchema([
        ['name' => 'Beranda', 'url' => route('home')],
        ['name' => 'Pariwisata', 'url' => route('tourism.index')],
    ]);
@endphp
<script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($tourismCollectionSchema) !!}</script>
<script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($tourismListSchema) !!}</script>
<script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($tourismIndexBreadcrumb) !!}</script>
@endpush

@push('styles')
<style>
    /* Hapus scrolling bar vertikal pada tampilan laman pariwisata (tetap bisa di-scroll normal) */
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

@php
    $heroBg = ($profil->hero_slides_data[0]['image_url'] ?? ($profile->hero_slides_data[0]['image_url'] ?? null)) 
        ?: asset('images/hero/kantor-camat.jpg');
@endphp

<!-- ========================================== -->
<!-- 1. HERO SECTION (FOTO KANTOR KECAMATAN / PANTAI) -->
<!-- ========================================== -->
<section class="relative w-full overflow-hidden bg-[#030D1B] pt-10 sm:pt-14 lg:pt-16 pb-16 sm:pb-20 lg:pb-24">
    <!-- Foto Latar Belakang di Belakang Card -->
    <div 
        class="absolute inset-0 z-0 bg-cover bg-center pointer-events-none transform scale-105 transition-transform duration-1000"
        style="background-image: url('{{ $heroBg }}');"
    ></div>

    <!-- Gradient Vignette (Sesuai Profil & Berita) -->
    <div class="absolute inset-0 z-0 bg-gradient-to-r from-[#030D1B]/85 via-[#071D3E]/55 to-[#030D1B]/80 pointer-events-none"></div>
    <div class="absolute inset-0 z-0 bg-gradient-to-b from-[#030D1B]/50 via-transparent to-transparent pointer-events-none"></div>

    <!-- Ambient Glow Sudut -->
    <div class="absolute -top-32 -left-32 w-80 h-80 bg-blue-600/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-80 h-80 bg-sky-400/15 rounded-full blur-3xl pointer-events-none"></div>

    <!-- Container Utama: Card Glassmorphism -->
    <div class="relative z-20 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div 
            class="backdrop-blur-2xl bg-white/[0.06] hover:bg-white/[0.09] border border-white/20 sm:border-white/25 rounded-3xl sm:rounded-[32px] p-6 sm:p-10 lg:p-12 text-white shadow-2xl relative overflow-hidden transition-all duration-500"
            data-aos="fade-down" 
            data-aos-duration="800"
        >
            <!-- Glare Sheen Line Atas -->
            <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-white/50 to-transparent z-10 pointer-events-none"></div>

            <div class="space-y-4 sm:space-y-5 max-w-3xl relative z-10">
                <!-- Breadcrumbs Glass Badge -->
                <div>
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-[11px] font-bold text-sky-300 shadow-xs">
                        <a href="{{ route('home') }}" class="hover:text-white transition-colors flex items-center gap-1.5">
                            <i class="fa-solid fa-house text-[10px]"></i>
                            <span>BERANDA</span>
                        </a>
                        <span class="text-white/40">/</span>
                        <span class="text-sky-300 font-extrabold tracking-wider">PARIWISATA</span>
                    </div>
                </div>

                <!-- Headline -->
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-[1.15] drop-shadow-md">
                    Pesona Pariwisata &<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-white via-sky-200 to-sky-300">Destinasi Wisata Mallusetasi</span>
                </h1>

                <!-- Deskripsi Subjudul -->
                <p class="text-slate-200 text-sm sm:text-base leading-relaxed max-w-2xl font-normal drop-shadow-sm">
                    Jelajahi pulau tropis berpasir putih, panorama matahari terbenam Selat Makassar, keteduhan hutan pinus pesisir, perbukitan hijau, serta kekayaan kuliner olahan laut segar unggulan Kecamatan Mallusetasi, Kabupaten Barru.
                </p>
            </div>
        </div>
    </div>

    <!-- Transisi Pudar Halus ke Background Terang -->
    <div class="absolute bottom-0 inset-x-0 h-32 sm:h-44 lg:h-52 bg-gradient-to-t from-[#F8FAFC] via-[#F8FAFC]/75 to-transparent pointer-events-none z-10"></div>
    <div class="absolute bottom-0 inset-x-0 h-14 sm:h-20 bg-gradient-to-t from-[#F8FAFC] to-transparent pointer-events-none z-10"></div>
</section>

<!-- ========================================== -->
<!-- 2. KONTEN UTAMA: KATALOG OBJEK WISATA      -->
<!-- ========================================== -->
<div 
    class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-10"
    x-data="pariwisataKatalogApp()"
    x-init="initApp()"
>

    <!-- Header Section Tempat Wisata & Sensor GPS -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-5 border-b border-slate-200/80 pb-6" data-aos="fade-up" data-aos-duration="700">
        <div>
            <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mb-1.5 flex items-center gap-2">
                <i class="fa-solid fa-compass text-blue-600 animate-spin" style="animation-duration: 12s;"></i>
                <span>DESTINASI WISATA KECAMATAN MALLUSETASI</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Pilih Objek Wisata Pilihan Anda
            </h2>
        </div>

        <!-- Status Sensor GPS Pengunjung -->
        <div class="shrink-0 flex flex-wrap items-center gap-2.5">
            <template x-if="locationStatus === 'granted'">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold shadow-2xs">
                    <i class="fa-solid fa-location-dot text-emerald-600 text-xs"></i>
                    <span>GPS Aktif: Terdekat Terdeteksi</span>
                </div>
            </template>
            <template x-if="locationStatus === 'prompting'">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-xs font-bold shadow-2xs">
                    <i class="fa-solid fa-circle-notch fa-spin text-amber-500"></i>
                    <span>Mendeteksi Posisi Anda...</span>
                </div>
            </template>
            <template x-if="locationStatus === 'denied' || locationStatus === 'error' || locationStatus === 'simulated'">
                <button 
                    type="button" 
                    @click="requestLocation()"
                    class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-xs transition-colors cursor-pointer"
                    title="Klik untuk mendeteksi posisi GPS perangkat Anda"
                >
                    <i class="fa-solid fa-location-crosshairs text-xs"></i>
                    <span>Aktifkan GPS Saya</span>
                </button>
            </template>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- FILTER BAR, PENCARIAN & SORTING OPSI       -->
    <!-- ========================================== -->
    <div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-3.5 pt-1" data-aos="fade-up" data-aos-duration="600">
        <!-- Filter Kategori Tabs -->
        <div class="w-full lg:w-auto flex flex-nowrap items-center gap-2 overflow-x-auto no-scrollbar pb-0.5 lg:pb-0" role="tablist" aria-label="Filter Kategori Wisata">
            <button 
                type="button" 
                role="tab"
                :aria-selected="selectedCategory === 'all'"
                @click="selectedCategory = 'all'"
                :class="selectedCategory === 'all' ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/25 ring-1 ring-blue-600' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200/80'"
                class="flex-1 lg:flex-none min-w-max shrink-0 whitespace-nowrap inline-flex items-center justify-center px-3.5 py-2 rounded-xl font-bold text-xs transition-all cursor-pointer"
            >
                Semua Objek Wisata ({{ count($destinasiWisata) }})
            </button>
            <button 
                type="button" 
                role="tab"
                :aria-selected="selectedCategory === 'kuliner'"
                @click="selectedCategory = 'kuliner'"
                :class="selectedCategory === 'kuliner' ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/25 ring-1 ring-blue-600' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200/80'"
                class="flex-1 lg:flex-none min-w-max shrink-0 whitespace-nowrap inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl font-bold text-xs transition-all cursor-pointer"
            >
                <i class="fa-solid fa-utensils text-[10px]"></i>
                <span>Kuliner Pesisir</span>
            </button>
            <button 
                type="button" 
                role="tab"
                :aria-selected="selectedCategory === 'alam'"
                @click="selectedCategory = 'alam'"
                :class="selectedCategory === 'alam' ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/25 ring-1 ring-blue-600' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200/80'"
                class="flex-1 lg:flex-none min-w-max shrink-0 whitespace-nowrap inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl font-bold text-xs transition-all cursor-pointer"
            >
                <i class="fa-solid fa-tree text-[10px]"></i>
                <span>Wisata Alam</span>
            </button>
        </div>

        <!-- Pencarian & Tombol Pengurutan Berdasarkan Terdekat -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
            <div class="relative flex-1 sm:w-64">
                <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input 
                    type="text"
                    x-model="searchQuery"
                    placeholder="Cari wisata atau desa..."
                    class="w-full pl-9 pr-8 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-medium text-slate-700 placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all"
                >
                <button 
                    type="button"
                    x-show="searchQuery.trim() !== ''"
                    x-cloak
                    @click="searchQuery = ''"
                    class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs cursor-pointer"
                    title="Hapus pencarian"
                >
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <button 
                type="button"
                @click="sortByNearest = !sortByNearest"
                :class="sortByNearest ? 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-md' : 'bg-white hover:bg-slate-50 text-slate-700 border border-slate-200'"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-1.5 rounded-xl font-bold text-xs transition-all cursor-pointer shrink-0"
                title="Klik untuk mengurutkan destinasi dari yang paling dekat dengan posisi Anda"
            >
                <i class="fa-solid fa-arrow-down-short-wide" :class="sortByNearest ? 'text-emerald-200' : 'text-blue-600'"></i>
                <span x-text="sortByNearest ? 'Urutan: Terdekat dari Anda' : 'Urutkan dari yang Terdekat'"></span>
            </button>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- 3. KATALOG GRID 3 X 3 DESTINASI WISATA     -->
    <!-- ========================================== -->
    <div 
        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8" 
        data-aos="fade-up" 
        data-aos-duration="700"
    >
        @foreach($destinasiWisata as $index => $spot)
            <div 
                x-show="isVisibleOnPage('{{ $spot['id'] }}')"
                :style="sortByNearest ? ('order: ' + getDistanceRank('{{ $spot['id'] }}')) : ''"
                class="bg-white rounded-3xl border border-slate-200/90 hover:border-blue-500 hover:shadow-2xl transition-all duration-300 overflow-hidden flex flex-col justify-between group hover:-translate-y-1.5 relative"
            >
                <!-- Area Atas Link ke Laman Baru -->
                <a 
                    href="{{ route('tourism.show', $spot['slug']) }}" 
                    class="block flex-1 flex flex-col justify-between"
                >
                    <!-- Visual Thumbnail Card -->
                    <div class="relative h-56 overflow-hidden bg-slate-900">
                        <img 
                            src="{{ $spot['foto_utama'] }}" 
                            alt="{{ $spot['nama'] }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                            loading="lazy"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/20 to-transparent pointer-events-none"></div>

                        <!-- Badge "TERDEKAT DARI ANDA" jika posisi terdekat -->
                        <div 
                            class="absolute top-3 right-3 z-10" 
                            x-show="isNearest('{{ $spot['id'] }}')" 
                            x-cloak
                        >
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-500 text-white font-extrabold text-[10px] shadow-md">
                                <i class="fa-solid fa-star text-[9px]"></i>
                                <span>Terdekat</span>
                            </span>
                        </div>

                        <!-- Badge Kategori -->
                        <div class="absolute bottom-3 left-3 right-3 z-10">
                            <span class="text-xs font-bold text-white drop-shadow-sm truncate block">
                                {{ $spot['kategori'] }}
                            </span>
                        </div>
                    </div>

                    <!-- Informasi Text Card -->
                    <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between space-y-4">
                        <div class="space-y-2">
                            <div class="flex items-start justify-between gap-2.5">
                                <h3 class="text-lg font-black text-slate-900 leading-snug group-hover:text-blue-600 transition-colors line-clamp-2 min-w-0 flex-1">
                                    {{ $spot['nama'] }}
                                </h3>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200 font-bold text-[10px] shrink-0 mt-0.5 whitespace-nowrap">
                                    <i class="fa-solid fa-location-dot text-[9px]"></i>
                                    <span>{{ $spot['desa'] }}</span>
                                </span>
                            </div>
                            <p class="text-slate-500 text-xs leading-relaxed line-clamp-3 font-normal">
                                {{ $spot['ringkasan'] }}
                            </p>
                        </div>

                        <!-- Live Distance Info Badge dari Lokasi Pengunjung -->
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-1.5 text-slate-400">
                                <i class="fa-solid fa-location-crosshairs text-blue-600 text-[11px]"></i>
                                <span class="text-[10px] uppercase font-bold tracking-wider">Jarak Dari Anda:</span>
                            </div>
                            <span 
                                class="font-black font-mono text-xs px-2.5 py-1 rounded-lg border transition-colors"
                                :class="isNearest('{{ $spot['id'] }}') ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-blue-50 text-blue-700 border-blue-100'"
                                x-text="getDistanceFor('{{ $spot['id'] }}')"
                            >
                                Menghitung...
                            </span>
                        </div>
                    </div>
                </a>

                <!-- Tombol Aksi Buka Laman Baru -->
                <div class="p-5 sm:p-6 pt-0">
                    <a 
                        href="{{ route('tourism.show', $spot['slug']) }}" 
                        class="w-full py-2.5 px-4 rounded-xl text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white transition-all flex items-center justify-center gap-1.5 shadow-xs group-hover:shadow-md cursor-pointer"
                    >
                        <span>Buka Laman Wisata & Peta</span>
                        <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Empty State Pencarian / Filter -->
    <div 
        x-show="filteredCount === 0" 
        x-cloak
        class="bg-white border border-slate-200 rounded-3xl p-8 text-center space-y-3"
    >
        <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto text-lg">
            <i class="fa-solid fa-magnifying-glass"></i>
        </div>
        <div class="text-sm font-extrabold text-slate-900">Wisata tidak ditemukan</div>
        <p class="text-xs text-slate-500">Tidak ada destinasi wisata yang cocok dengan kata kunci atau kategori yang dipilih.</p>
        <button 
            type="button" 
            @click="searchQuery = ''; selectedCategory = 'all'"
            class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition-colors cursor-pointer"
        >
            Reset Filter &amp; Pencarian
        </button>
    </div>

    <!-- Pagination Katalog Wisata (5 Destinasi per Halaman) -->
    <div 
        x-show="filteredCount > perPage" 
        x-cloak
        class="pt-4 flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-slate-200/80"
    >
        <p class="text-xs text-slate-500 font-medium">
            Menampilkan
            <span class="font-bold text-slate-800" x-text="((safePage - 1) * perPage) + 1"></span>
            &ndash;
            <span class="font-bold text-slate-800" x-text="Math.min(safePage * perPage, filteredCount)"></span>
            dari
            <span class="font-bold text-slate-800" x-text="filteredCount"></span>
            destinasi wisata
        </p>

        <div class="inline-flex items-center gap-1.5">
            <button 
                type="button"
                @click="goToPage(safePage - 1)"
                :disabled="safePage <= 1"
                :class="safePage <= 1 ? 'opacity-40 cursor-not-allowed bg-slate-100 text-slate-400' : 'bg-white hover:bg-slate-50 text-slate-700 cursor-pointer'"
                class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold transition-all inline-flex items-center gap-1.5 shadow-2xs"
            >
                <i class="fa-solid fa-chevron-left text-[10px]"></i>
                <span>Sebelumnya</span>
            </button>

            <template x-for="page in totalPages" :key="page">
                <button 
                    type="button"
                    @click="goToPage(page)"
                    :class="page === safePage ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-white hover:bg-slate-50 text-slate-700 border-slate-200'"
                    class="w-9 h-9 rounded-xl border text-xs font-extrabold transition-all cursor-pointer"
                    x-text="page"
                ></button>
            </template>

            <button 
                type="button"
                @click="goToPage(safePage + 1)"
                :disabled="safePage >= totalPages"
                :class="safePage >= totalPages ? 'opacity-40 cursor-not-allowed bg-slate-100 text-slate-400' : 'bg-white hover:bg-slate-50 text-slate-700 cursor-pointer'"
                class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold transition-all inline-flex items-center gap-1.5 shadow-2xs"
            >
                <span>Berikutnya</span>
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
            </button>
        </div>
    </div>

</div>

<!-- ========================================== -->
<!-- SCRIPT: ALPINE.JS PERHITUNGAN JARAK KATALOG -->
<!-- ========================================== -->
<script>
    function pariwisataKatalogApp() {
        return {
            spots: @json($destinasiWisata),
            userLat: null,
            userLng: null,
            locationStatus: 'prompting',
            selectedCategory: 'all',
            searchQuery: '',
            sortByNearest: true,
            currentPage: 1,
            perPage: 5,

            initApp() {
                this.$watch('selectedCategory', () => { this.currentPage = 1; });
                this.$watch('searchQuery', () => { this.currentPage = 1; });
                this.$watch('sortByNearest', () => { this.currentPage = 1; });
                this.requestLocation();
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
                        console.warn('Izin lokasi tidak diberikan atau timeout:', error);
                        this.locationStatus = 'denied';
                        this.userLat = -4.1834;
                        this.userLng = 119.6272;
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 8000,
                        maximumAge: 60000
                    }
                );
            },

            calculateDistance(lat1, lon1, lat2, lon2) {
                if (!lat1 || !lon1 || !lat2 || !lon2) return 0;
                const R = 6371; // Radius bumi dalam KM
                const dLat = (lat2 - lat1) * Math.PI / 180;
                const dLon = (lon2 - lon1) * Math.PI / 180;
                const a = 
                    Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                    Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * 
                    Math.sin(dLon / 2) * Math.sin(dLon / 2);
                const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                return R * c;
            },

            getDistanceNum(spotId) {
                if (!this.userLat || !this.userLng) return 999999;
                const target = this.spots.find(s => s.id === spotId);
                if (!target) return 999999;
                return this.calculateDistance(this.userLat, this.userLng, target.latitude, target.longitude);
            },

            getDistanceFor(spotId) {
                if (!this.userLat || !this.userLng) return 'Menghitung...';
                const dist = this.getDistanceNum(spotId);
                if (dist >= 999999) return '-';
                if (dist < 1) {
                    return (dist * 1000).toFixed(0) + ' M';
                }
                return dist.toFixed(1) + ' KM';
            },

            getEstimatedTime(spotId) {
                const dist = this.getDistanceNum(spotId);
                if (dist >= 999999) return '± 5 Menit';
                if (dist < 1) return '± 2-3 Menit';
                const minutes = Math.max(3, Math.round((dist / 35) * 60));
                return '± ' + minutes + ' Menit';
            },

            get nearestSpot() {
                if (!this.spots || this.spots.length === 0) return null;
                let minDistance = Infinity;
                let nearest = this.spots[0];
                for (let s of this.spots) {
                    let dist = this.getDistanceNum(s.id);
                    if (dist < minDistance) {
                        minDistance = dist;
                        nearest = s;
                    }
                }
                return nearest;
            },

            isNearest(spotId) {
                return this.nearestSpot && this.nearestSpot.id === spotId;
            },

            getGoogleMapsDirectionUrl(spot) {
                if (!spot) return '#';
                if (this.userLat && this.userLng) {
                    return 'https://www.google.com/maps/dir/?api=1&origin=' + this.userLat + ',' + this.userLng + '&destination=' + spot.latitude + ',' + spot.longitude;
                }
                return spot.google_maps_url || ('https://maps.google.com/?q=' + spot.latitude + ',' + spot.longitude);
            },

            getDistanceRank(spotId) {
                if (!this.sortByNearest) return 0;
                const sorted = [...this.spots].sort((a, b) => this.getDistanceNum(a.id) - this.getDistanceNum(b.id));
                const idx = sorted.findIndex(s => s.id === spotId);
                return idx !== -1 ? idx : 0;
            },

            matchesCategory(category) {
                if (this.selectedCategory === 'all') return true;
                const cat = (category || '').toLowerCase();
                if (this.selectedCategory === 'bahari') {
                    return cat.includes('bahari') || cat.includes('pantai') || cat.includes('pulau');
                }
                if (this.selectedCategory === 'kuliner') {
                    return cat.includes('kuliner');
                }
                if (this.selectedCategory === 'alam') {
                    return cat.includes('alam') || cat.includes('hutan') || cat.includes('bukit') || cat.includes('gunung') || cat.includes('ekowisata');
                }
                return true;
            },

            matchesSpot(spotId) {
                const spot = this.spots.find(s => s.id === spotId);
                if (!spot) return false;
                if (!this.matchesCategory(spot.kategori)) return false;
                const q = (this.searchQuery || '').trim().toLowerCase();
                if (!q) return true;
                const haystack = [
                    spot.nama || '',
                    spot.desa || '',
                    spot.kategori || '',
                    spot.lokasi || '',
                    spot.ringkasan || ''
                ].join(' ').toLowerCase();
                return haystack.includes(q);
            },

            get filteredCount() {
                return this.spots.filter(s => this.matchesSpot(s.id)).length;
            },

            get sortedFilteredSpots() {
                const filtered = this.spots.filter(s => this.matchesSpot(s.id));
                if (!this.sortByNearest) return filtered;
                return [...filtered].sort((a, b) => this.getDistanceNum(a.id) - this.getDistanceNum(b.id));
            },

            get totalPages() {
                return Math.max(1, Math.ceil(this.sortedFilteredSpots.length / this.perPage));
            },

            get safePage() {
                return Math.min(Math.max(1, this.currentPage), this.totalPages);
            },

            isVisibleOnPage(spotId) {
                const list = this.sortedFilteredSpots;
                const start = (this.safePage - 1) * this.perPage;
                const end = start + this.perPage;
                return list.slice(start, end).some(s => s.id === spotId);
            },

            goToPage(page) {
                this.currentPage = Math.min(Math.max(1, page), this.totalPages);
                window.scrollTo({ top: 260, behavior: 'smooth' });
            }
        };
    }
</script>
@endsection
