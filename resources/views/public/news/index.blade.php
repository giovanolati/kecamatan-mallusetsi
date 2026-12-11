@extends('layouts.public')

@section('title', 'Berita & Kegiatan Kecamatan Mallusetasi')
@section('meta_description', 'Kumpulan berita terbaru, pengumuman resmi pemerintah kecamatan, agenda pembangunan, dan liputan kegiatan kemasyarakatan di Kecamatan Mallusetasi, Kabupaten Barru.')
@section('meta_keywords', 'Berita Kecamatan Mallusetasi, Informasi Publik Kabupaten Barru, Kegiatan Pemerintah Kecamatan, Pengumuman Resmi Mallusetasi, Berita Desa Kelurahan')
@section('markdown_url', route('seo.md.news.index'))

@push('structured_data')
@php
    $newsCollectionSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'url' => route('news.index'),
        'name' => 'Berita & Kegiatan Kecamatan Mallusetasi',
        'description' => 'Arsip berita terbaru, pengumuman resmi, dan dokumentasi kegiatan Kecamatan Mallusetasi.',
        'inLanguage' => 'id-ID',
        'isPartOf' => ['@id' => url('/#website')],
    ];
    $newsItems = collect($beritaList->items() ?? [])->values()->map(fn($item, $idx) => [
        '@type' => 'ListItem',
        'position' => $idx + 1,
        'url' => route('news.show', ['slug' => $item->slug]),
        'name' => $item->judul,
    ])->all();
    $newsListSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'itemListElement' => $newsItems,
    ];
    $newsIndexBreadcrumb = app(\App\Services\SeoContentService::class)->breadcrumbSchema([
        ['name' => 'Beranda', 'url' => route('home')],
        ['name' => 'Berita & Kegiatan', 'url' => route('news.index')],
    ]);
@endphp
<script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($newsCollectionSchema) !!}</script>
<script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($newsListSchema) !!}</script>
<script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($newsIndexBreadcrumb) !!}</script>
@endpush

@section('content')

@php
    $heroNewsCollection = collect($beritaList->items() ?? []);
    if ($heroNewsCollection->isEmpty() && isset($latestBerita) && $latestBerita) {
        $heroNewsCollection = collect([$latestBerita]);
    }
    $heroSlides = $heroNewsCollection->map(function ($item) {
        $excerptSource = trim(preg_replace('/\s+/', ' ', strip_tags($item->isi ?: $item->ringkasan)));
        return [
            'title' => $item->judul ?: 'Berita & Kegiatan Kecamatan Mallusetasi',
            'excerpt' => \Illuminate\Support\Str::limit($excerptSource, 150, '...'),
            'image' => $item->gambar_url,
            'url' => route('news.show', $item->slug),
            'date' => ($item->tanggal_kegiatan ?? $item->tanggal_terbit ?? $item->created_at)?->translatedFormat('d M Y'),
        ];
    })->values();

    if ($heroSlides->isEmpty()) {
        $fallbackImg = ($profil->hero_slides_data[0]['image_url'] ?? ($profile->hero_slides_data[0]['image_url'] ?? null))
            ?: asset('images/hero/kantor-camat.jpg');
        $heroSlides = collect([[
            'title' => 'Berita & Kegiatan Kecamatan Mallusetasi',
            'excerpt' => 'Ikuti kabar terbaru, agenda pemerintahan, dan informasi pelayanan publik resmi dari Kecamatan Mallusetasi...',
            'image' => $fallbackImg,
            'url' => null,
            'date' => null,
        ]]);
    }
    $newsRatioClass = \App\Models\Profile::newsImageRatioClass();
@endphp

<!-- ========================================== -->
<!-- 1. BANNER BERITA TERBARU (PENGGANTI HERO)  -->
<!-- ========================================== -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 sm:pt-8">
    <div
        x-data="{
            current: 0,
            total: {{ $heroSlides->count() }},
            isPaused: false,
            timer: null,
            init() {
                if (this.total > 1) {
                    this.startAuto();
                }
            },
            startAuto() {
                this.stopAuto();
                this.timer = setInterval(() => {
                    if (!this.isPaused) {
                        this.next();
                    }
                }, 4500);
            },
            stopAuto() {
                if (this.timer) {
                    clearInterval(this.timer);
                    this.timer = null;
                }
            },
            next() {
                this.current = (this.current + 1) % this.total;
            },
            prev() {
                this.current = (this.current - 1 + this.total) % this.total;
            },
            goTo(idx) {
                this.current = idx;
                if (this.total > 1) {
                    this.startAuto();
                }
            }
        }"
        @mouseenter="if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) isPaused = true"
        @mouseleave="isPaused = false"
        @touchend.passive="isPaused = false"
        class="relative w-full {{ $newsRatioClass }} max-h-[540px] rounded-2xl sm:rounded-3xl overflow-hidden shadow-lg group bg-slate-900"
        data-aos="fade-down"
        data-aos-duration="700"
    >
        <!-- Track Horizontal Pergantian Berita -->
        <div
            class="flex h-full transition-transform duration-700 ease-out"
            :style="'transform: translateX(-' + (current * 100) + '%)'"
        >
            @foreach($heroSlides as $slide)
                @if($slide['url'])
                    <a href="{{ $slide['url'] }}" class="w-full h-full shrink-0 relative block">
                @else
                    <div class="w-full h-full shrink-0 relative block">
                @endif
                    <img
                        src="{{ $slide['image'] }}"
                        alt="{{ $slide['title'] }}"
                        class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-700"
                    >

                    <!-- Gradasi halus bawah agar teks transparan tetap terbaca -->
                    <div class="absolute inset-0 bg-gradient-to-t from-[#030D1B]/85 via-[#030D1B]/25 to-transparent pointer-events-none"></div>

                    <!-- Judul & Deskripsi Asli Berita di Kiri Bawah -->
                    <div class="absolute bottom-3 left-3.5 right-14 sm:bottom-8 sm:left-8 sm:right-24 sm:max-w-2xl z-10 space-y-0.5 sm:space-y-1.5">
                        @if(!empty($slide['date']))
                            <div class="inline-flex items-center gap-1 sm:gap-2 px-2 py-0.5 sm:px-3.5 sm:py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-[9px] sm:text-xs font-bold text-sky-200 shadow-sm">
                                <i class="fa-regular fa-calendar text-[9px] sm:text-xs" aria-hidden="true"></i>
                                <span>{{ $slide['date'] }}</span>
                            </div>
                        @endif
                        <h1 class="text-sm sm:text-2xl lg:text-3xl font-extrabold text-white/95 tracking-tight leading-tight sm:leading-snug line-clamp-1 sm:line-clamp-2 drop-shadow-md">
                            {{ $slide['title'] }}
                        </h1>
                        <p class="text-[10px] sm:text-sm text-white/80 leading-snug sm:leading-relaxed line-clamp-1 sm:line-clamp-2 drop-shadow-sm">
                            {{ $slide['excerpt'] }}
                        </p>
                    </div>
                @if($slide['url'])
                    </a>
                @else
                    </div>
                @endif
            @endforeach
        </div>

        @if($heroSlides->count() > 1)
            <!-- Tombol Navigasi Kiri & Kanan -->
            <button
                type="button"
                @click.prevent.stop="isPaused = false; prev(); startAuto();"
                class="absolute left-2 sm:left-3 top-[38%] sm:top-1/2 -translate-y-1/2 z-20 w-7 h-7 sm:w-9 sm:h-9 rounded-full bg-black/45 hover:bg-black/75 text-white flex items-center justify-center backdrop-blur-md transition-all opacity-80 sm:opacity-0 group-hover:opacity-100 cursor-pointer shadow-md"
                aria-label="Berita Sebelumnya"
            >
                <i class="fa-solid fa-chevron-left text-[10px] sm:text-xs"></i>
            </button>
            <button
                type="button"
                @click.prevent.stop="isPaused = false; next(); startAuto();"
                class="absolute right-2 sm:right-3 top-[38%] sm:top-1/2 -translate-y-1/2 z-20 w-7 h-7 sm:w-9 sm:h-9 rounded-full bg-black/45 hover:bg-black/75 text-white flex items-center justify-center backdrop-blur-md transition-all opacity-80 sm:opacity-0 group-hover:opacity-100 cursor-pointer shadow-md"
                aria-label="Berita Berikutnya"
            >
                <i class="fa-solid fa-chevron-right text-[10px] sm:text-xs"></i>
            </button>

            <!-- Indikator Dots -->
            <div class="absolute bottom-3 right-3.5 sm:bottom-7 sm:right-8 z-20 flex items-center gap-1 sm:gap-1.5">
                @foreach($heroSlides as $sIdx => $slide)
                    <button
                        type="button"
                        @click.prevent.stop="isPaused = false; goTo({{ $sIdx }})"
                        class="h-1.5 rounded-full transition-all cursor-pointer"
                        :class="current === {{ $sIdx }} ? 'w-6 bg-sky-400' : 'w-1.5 bg-white/50 hover:bg-white/80'"
                        aria-label="Berita {{ $sIdx + 1 }}"
                    ></button>
                @endforeach
            </div>
        @endif
    </div>
</div>

<!-- ========================================== -->
<!-- 2. DAFTAR BERITA TERBARU (6 KARTU GRID)   -->
<!-- ========================================== -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12 space-y-12">
    <section class="space-y-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4" data-aos="fade-down" data-aos-duration="700">
            <div>
                <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mb-1">KABAR TERKINI</div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Berita & Pengumuman Terbaru
                </h2>
            </div>

            <!-- Form Pencarian Publik -->
            <form method="GET" action="{{ route('news.index') }}" class="flex items-center gap-2 w-full md:w-auto">
                <div class="relative w-full md:w-64">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input 
                        type="text" 
                        name="q" 
                        value="{{ request('q') }}" 
                        placeholder="Cari berita..." 
                        class="w-full pl-9 pr-4 py-2.5 rounded-xl bg-white border border-slate-200 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 shadow-2xs"
                    >
                </div>
                @if(request('kategori'))
                    <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                @endif
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs transition-colors shrink-0">
                    Cari
                </button>
            </form>
        </div>

        <!-- Filter Kategori Tabs -->
        @if(isset($kategoriList) && $kategoriList->isNotEmpty())
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1" data-aos="fade-up">
                <a 
                    href="{{ route('news.index', array_filter(['q' => request('q')])) }}" 
                    class="px-4 py-1.5 rounded-full text-xs font-bold transition-all whitespace-nowrap {{ !request('kategori') ? 'bg-blue-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}"
                >
                    Semua Kategori
                </a>
                @foreach($kategoriList as $kat)
                    <a 
                        href="{{ route('news.index', array_filter(['kategori' => $kat, 'q' => request('q')])) }}" 
                        class="px-4 py-1.5 rounded-full text-xs font-bold transition-all whitespace-nowrap {{ request('kategori') === $kat ? 'bg-blue-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}"
                    >
                        {{ $kat }}
                    </a>
                @endforeach
            </div>
        @endif

        <!-- Grid Kartu Berita -->
        @if(isset($beritaList) && $beritaList->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($beritaList as $index => $item)
                    <article class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 80 }}">
                        <div>
                            <div class="{{ $newsRatioClass }} bg-slate-200 overflow-hidden relative">
                                <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" class="w-full h-full object-cover">
                            </div>
                            <div class="p-6 space-y-3">
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700">
                                        {{ $item->kategori }}
                                    </span>
                                    <span class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">{{ $item->sumber ?? 'BERITA KECAMATAN' }}</span>
                                </div>
                                <h3 class="font-extrabold text-slate-900 text-base leading-snug hover:text-blue-600 transition-colors">
                                    <a href="{{ route('news.show', $item->slug) }}">{{ $item->judul }}</a>
                                </h3>
                                @php
                                    $cardExcerptSource = trim(preg_replace('/\s+/', ' ', strip_tags($item->isi ?: $item->ringkasan)));
                                    $cardExcerpt = \Illuminate\Support\Str::limit($cardExcerptSource, 140, '...');
                                @endphp
                                <p class="text-slate-500 text-xs leading-relaxed">
                                    {{ $cardExcerpt }}
                                </p>
                            </div>
                        </div>
                        <div class="p-6 pt-0 space-y-2.5">
                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-[11px] font-semibold text-slate-400">
                                <span class="inline-flex items-center gap-1.5" title="Tanggal Kegiatan">
                                    <i class="fa-regular fa-calendar text-xs text-blue-500" aria-hidden="true"></i>
                                    <span>{{ ($item->tanggal_kegiatan ?? $item->tanggal_terbit ?? $item->created_at)?->translatedFormat('d M Y') }}</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="fa-regular fa-eye text-xs" aria-hidden="true"></i>
                                    <span>{{ number_format((int) ($item->views ?? 0), 0, ',', '.') }} kali dilihat</span>
                                </span>
                            </div>
                            <a href="{{ route('news.show', $item->slug) }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1">
                                Baca Selengkapnya &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
            @if(method_exists($beritaList, 'links') && $beritaList->hasPages())
                <div class="pt-8 border-t border-slate-200/80 mt-10" data-aos="fade-up">
                    {{ $beritaList->links() }}
                </div>
            @endif
        @elseif(request()->filled('q') || request()->filled('kategori'))
            <div class="bg-white border border-slate-200 rounded-3xl p-10 text-center space-y-3 shadow-xs">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto text-lg">
                    <i class="fa-regular fa-newspaper"></i>
                </div>
                <h3 class="text-base font-extrabold text-slate-900">Berita Tidak Ditemukan</h3>
                <p class="text-xs text-slate-500 max-w-md mx-auto">
                    Tidak ada berita atau pengumuman yang cocok dengan kata kunci atau kategori yang Anda pilih.
                </p>
                <div class="pt-1">
                    <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition-colors">
                        <span>Tampilkan Semua Berita</span>
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Kartu 1: Pelayanan -->
                <article class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between" data-aos="fade-up" data-aos-delay="100">
                    <div>
                        <div class="h-52 bg-slate-200 overflow-hidden relative">
                            <img src="https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&w=600&q=80" alt="Pelayanan Publik" class="w-full h-full object-cover">
                        </div>
                        <div class="p-6 space-y-3">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700">
                                    PELAYANAN
                                </span>
                                <span class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">BERITA KECAMATAN</span>
                            </div>
                            <h3 class="font-extrabold text-slate-900 text-base leading-snug hover:text-blue-600 transition-colors">
                                <a href="{{ route('news.show', 'kegiatan-pelayanan-publik') }}">Kegiatan Pelayanan Publik</a>
                            </h3>
                            <p class="text-slate-500 text-xs leading-relaxed line-clamp-3">
                                Dokumentasi pelayanan administrasi dan pendampingan masyarakat di kantor kecamatan.
                            </p>
                        </div>
                    </div>
                    <div class="p-6 pt-0">
                        <a href="{{ route('news.show', 'kegiatan-pelayanan-publik') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1">
                            Baca Selengkapnya &rarr;
                        </a>
                    </div>
                </article>

                <!-- Kartu 2: Pemerintahan -->
                <article class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between" data-aos="fade-up" data-aos-delay="150">
                    <div>
                        <div class="h-52 bg-slate-200 overflow-hidden relative">
                            <img src="https://images.unsplash.com/photo-1577495508048-b635879837f1?auto=format&fit=crop&w=600&q=80" alt="Koordinasi Pemerintahan" class="w-full h-full object-cover">
                        </div>
                        <div class="p-6 space-y-3">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700">
                                    PEMERINTAHAN
                                </span>
                                <span class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">BERITA KECAMATAN</span>
                            </div>
                            <h3 class="font-extrabold text-slate-900 text-base leading-snug hover:text-blue-600 transition-colors">
                                <a href="{{ route('news.show', 'koordinasi-pemerintahan') }}">Koordinasi Pemerintahan</a>
                            </h3>
                            <p class="text-slate-500 text-xs leading-relaxed line-clamp-3">
                                Informasi rapat koordinasi dan kolaborasi antarperangkat pemerintahan wilayah.
                            </p>
                        </div>
                    </div>
                    <div class="p-6 pt-0">
                        <a href="{{ route('news.show', 'koordinasi-pemerintahan') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1">
                            Baca Selengkapnya &rarr;
                        </a>
                    </div>
                </article>

                <!-- Kartu 3: Masyarakat -->
                <article class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between" data-aos="fade-up" data-aos-delay="200">
                    <div>
                        <div class="h-52 bg-slate-200 overflow-hidden relative">
                            <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=600&q=80" alt="Gotong Royong" class="w-full h-full object-cover">
                        </div>
                        <div class="p-6 space-y-3">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700">
                                    MASYARAKAT
                                </span>
                                <span class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">BERITA KECAMATAN</span>
                            </div>
                            <h3 class="font-extrabold text-slate-900 text-base leading-snug hover:text-blue-600 transition-colors">
                                <a href="{{ route('news.show', 'gotong-royong-lingkungan') }}">Gotong Royong Lingkungan</a>
                            </h3>
                            <p class="text-slate-500 text-xs leading-relaxed line-clamp-3">
                                Kegiatan partisipasi warga dalam menjaga kebersihan dan kenyamanan lingkungan.
                            </p>
                        </div>
                    </div>
                    <div class="p-6 pt-0">
                        <a href="{{ route('news.show', 'gotong-royong-lingkungan') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1">
                            Baca Selengkapnya &rarr;
                        </a>
                    </div>
                </article>

                <!-- Kartu 4: Ekonomi -->
                <article class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between" data-aos="fade-up" data-aos-delay="250">
                    <div>
                        <div class="h-52 bg-slate-200 overflow-hidden relative">
                            <img src="https://images.unsplash.com/photo-1534723452862-4c874018d66d?auto=format&fit=crop&w=600&q=80" alt="Pemberdayaan UMKM" class="w-full h-full object-cover">
                        </div>
                        <div class="p-6 space-y-3">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700">
                                    EKONOMI
                                </span>
                                <span class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">BERITA KECAMATAN</span>
                            </div>
                            <h3 class="font-extrabold text-slate-900 text-base leading-snug hover:text-blue-600 transition-colors">
                                <a href="{{ route('news.show', 'pemberdayaan-umkm-lokal') }}">Pemberdayaan UMKM Lokal</a>
                            </h3>
                            <p class="text-slate-500 text-xs leading-relaxed line-clamp-3">
                                Sorotan potensi usaha masyarakat serta dukungan terhadap ekonomi wilayah.
                            </p>
                        </div>
                    </div>
                    <div class="p-6 pt-0">
                        <a href="{{ route('news.show', 'pemberdayaan-umkm-lokal') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1">
                            Baca Selengkapnya &rarr;
                        </a>
                    </div>
                </article>

                <!-- Kartu 5: Sosial -->
                <article class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between" data-aos="fade-up" data-aos-delay="300">
                    <div>
                        <div class="h-52 bg-slate-200 overflow-hidden relative">
                            <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=600&q=80" alt="Kegiatan Sosial" class="w-full h-full object-cover">
                        </div>
                        <div class="p-6 space-y-3">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700">
                                    SOSIAL
                                </span>
                                <span class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">BERITA KECAMATAN</span>
                            </div>
                            <h3 class="font-extrabold text-slate-900 text-base leading-snug hover:text-blue-600 transition-colors">
                                <a href="{{ route('news.show', 'kegiatan-sosial-dan-kesehatan') }}">Kegiatan Sosial dan Kesehatan</a>
                            </h3>
                            <p class="text-slate-500 text-xs leading-relaxed line-clamp-3">
                                Informasi kegiatan edukasi kesehatan dan pelayanan sosial bagi masyarakat.
                            </p>
                        </div>
                    </div>
                    <div class="p-6 pt-0">
                        <a href="{{ route('news.show', 'kegiatan-sosial-dan-kesehatan') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1">
                            Baca Selengkapnya &rarr;
                        </a>
                    </div>
                </article>

                <!-- Kartu 6: Informasi -->
                <article class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between" data-aos="fade-up" data-aos-delay="350">
                    <div>
                        <div class="h-52 bg-slate-200 overflow-hidden relative">
                            <img src="https://images.unsplash.com/photo-1450133064473-71024230f91b?auto=format&fit=crop&w=600&q=80" alt="Informasi & Agenda" class="w-full h-full object-cover">
                        </div>
                        <div class="p-6 space-y-3">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700">
                                    INFORMASI
                                </span>
                                <span class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">BERITA KECAMATAN</span>
                            </div>
                            <h3 class="font-extrabold text-slate-900 text-base leading-snug hover:text-blue-600 transition-colors">
                                <a href="{{ route('news.show', 'informasi-dan-agenda-kecamatan') }}">Informasi dan Agenda Kecamatan</a>
                            </h3>
                            <p class="text-slate-500 text-xs leading-relaxed line-clamp-3">
                                Rangkuman pengumuman, jadwal kegiatan, serta informasi pelayanan untuk warga.
                            </p>
                        </div>
                    </div>
                    <div class="p-6 pt-0">
                        <a href="{{ route('news.show', 'informasi-dan-agenda-kecamatan') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1">
                            Baca Selengkapnya &rarr;
                        </a>
                    </div>
                </article>
            </div>
        @endif
    </section>

</div>
@endsection
