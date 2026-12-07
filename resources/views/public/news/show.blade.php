@extends('layouts.public')

@section('title', ($berita->judul ?? 'Detail Berita') . ' - Berita Kecamatan Mallusetasi')
@section('meta_description', \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', strip_tags($berita->ringkasan ?: ($berita->isi ?? ''))), 160))
@section('meta_keywords', implode(', ', array_filter([$berita->judul ?? 'Berita Mallusetasi', $berita->kategori ?? 'Pemerintahan', 'Berita Kecamatan Mallusetasi', 'Kabupaten Barru', $berita->lokasi_kegiatan ?? null])))
@section('og_type', 'article')
@section('og_image', $berita->gambar_url ?? asset('images/hero/kantor-camat.jpg'))
@if(!empty($berita->slug))
    @section('markdown_url', route('seo.md.news.show', ['slug' => $berita->slug]))
@endif

@push('structured_data')
@php
    $articleUrl = !empty($berita->slug) ? route('news.show', ['slug' => $berita->slug]) : url()->current();
    $articleSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'NewsArticle',
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => $articleUrl,
        ],
        'headline' => $berita->judul ?? 'Berita Kecamatan Mallusetasi',
        'description' => \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', strip_tags($berita->ringkasan ?: ($berita->isi ?? ''))), 160),
        'image' => [$berita->gambar_url ?? asset('images/hero/kantor-camat.jpg')],
        'articleSection' => $berita->kategori ?? 'Pemerintahan',
        'datePublished' => ($berita->tanggal_terbit ?? $berita->created_at ?? now())->toIso8601String(),
        'dateModified' => ($berita->updated_at ?? $berita->tanggal_terbit ?? now())->toIso8601String(),
        'inLanguage' => 'id-ID',
        'author' => [
            '@type' => 'Person',
            'name' => $berita->author_name ?? 'Administrator Kecamatan',
        ],
        'publisher' => [
            '@id' => url('/#organization'),
        ],
    ];
    $articleBreadcrumb = app(\App\Services\SeoContentService::class)->breadcrumbSchema([
        ['name' => 'Beranda', 'url' => route('home')],
        ['name' => 'Berita', 'url' => route('news.index')],
        ['name' => $berita->judul ?? 'Detail Berita', 'url' => $articleUrl],
    ]);
@endphp
<script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($articleSchema) !!}</script>
<script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($articleBreadcrumb) !!}</script>
@endpush

@section('content')

<!-- ========================================== -->
<!-- KONTEN DETAIL BERITA                       -->
<!-- ========================================== -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-6">
    <!-- Breadcrumb -->
    <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider flex flex-wrap items-center gap-1.5" data-aos="fade-up" data-aos-duration="600">
        <a href="{{ route('home') }}" class="hover:text-blue-600 transition-colors flex items-center gap-1.5">
            <i class="fa-solid fa-house text-[10px] text-blue-600"></i>
            <span>BERANDA</span>
        </a>
        <span class="text-slate-300">/</span>
        <a href="{{ route('news.index') }}" class="hover:text-blue-600 transition-colors">BERITA</a>
        <span class="text-slate-300">/</span>
        <span class="text-blue-600 font-extrabold">DETAIL</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Kolom Kiri: Artikel Utama (8 Kolom) -->
        <div 
            class="lg:col-span-8 space-y-10"
            x-data="{
                activeModal: false,
                modalImg: '',
                modalCaption: '',
                openImage(url, caption) {
                    this.modalImg = url;
                    this.modalCaption = caption;
                    this.activeModal = true;
                }
            }"
        >

            <!-- Bagian: Cerita di Balik Kegiatan -->
            <section class="space-y-4" data-aos="fade-up" data-aos-duration="700">
                <div>
                    <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mb-1">LIPUTAN KEGIATAN</div>
                    <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                        {{ $berita->judul ?? 'Liputan Kegiatan' }}
                    </h2>
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs font-semibold text-slate-500 mt-2">
                        <span class="inline-flex items-center gap-1.5">
                            <i class="fa-regular fa-calendar text-blue-600" aria-hidden="true"></i>
                            <span>Tanggal Kegiatan: {{ ($berita->tanggal_kegiatan ?? $berita->tanggal_terbit ?? $berita->created_at)?->translatedFormat('d M Y') }}</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <i class="fa-regular fa-eye text-slate-400" aria-hidden="true"></i>
                            <span>{{ number_format((int) ($berita->views ?? 0), 0, ',', '.') }} kali dilihat</span>
                        </span>
                    </div>
                    <p class="text-slate-500 text-xs sm:text-sm mt-1.5">
                        Informasi dan dokumentasi kegiatan masyarakat dan pemerintahan kecamatan.
                    </p>
                </div>

                @php
                    $beritaPhotos = [
                        [
                            'url' => $berita->gambar_url ?? 'https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&w=1000&q=80',
                            'label' => 'FOTO UTAMA (COVER)',
                            'caption' => $berita->judul ?? 'Dokumentasi Kegiatan',
                        ],
                    ];
                    if (!empty($berita->gambar_pendukung_list)) {
                        foreach ($berita->gambar_pendukung_list as $idx => $foto) {
                            $beritaPhotos[] = [
                                'url' => $foto['url'],
                                'label' => 'FOTO #' . ($idx + 2),
                                'caption' => $foto['caption'] ?: ($berita->judul ?? 'Dokumentasi Kegiatan'),
                            ];
                        }
                    }
                    $totalBeritaPhotos = count($beritaPhotos);
                @endphp

                <!-- Foto Dokumentasi Utama (Auto-Scrolling Slider jika > 1 foto) -->
                <div 
                    x-data="{
                        currentSlide: 0,
                        totalSlides: {{ $totalBeritaPhotos }},
                        timer: null,
                        isPaused: false,
                        init() {
                            if (this.totalSlides > 1) {
                                this.startAutoSlide();
                            }
                        },
                        startAutoSlide() {
                            this.stopAutoSlide();
                            this.timer = setInterval(() => {
                                if (!this.isPaused) {
                                    this.nextSlide();
                                }
                            }, 4000);
                        },
                        stopAutoSlide() {
                            if (this.timer) {
                                clearInterval(this.timer);
                                this.timer = null;
                            }
                        },
                        nextSlide() {
                            this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
                        },
                        prevSlide() {
                            this.currentSlide = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
                        },
                        goToSlide(idx) {
                            this.currentSlide = idx;
                            if (this.totalSlides > 1) {
                                this.startAutoSlide();
                            }
                        }
                    }"
                    @mouseenter="isPaused = true"
                    @mouseleave="isPaused = false"
                    class="space-y-3"
                >
                    <div class="rounded-3xl overflow-hidden border border-slate-200 shadow-sm relative group bg-slate-900">
                        @php
                            $newsRatioClass = \App\Models\Profile::newsImageRatioClass();
                        @endphp
                        <!-- Track Horizontal Auto-Scroll -->
                        <div 
                            class="flex transition-transform duration-700 ease-out"
                            :style="'transform: translateX(-' + (currentSlide * 100) + '%)'"
                        >
                            @foreach($beritaPhotos as $pIdx => $photoItem)
                                <div 
                                    class="w-full shrink-0 relative {{ $newsRatioClass }} cursor-pointer"
                                    @click="openImage('{{ $photoItem['url'] }}', '{{ addslashes($photoItem['caption']) }}')"
                                >
                                    <img 
                                        src="{{ $photoItem['url'] }}" 
                                        alt="{{ $photoItem['caption'] }}" 
                                        class="w-full h-full object-cover"
                                    >
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent pointer-events-none"></div>
                                    @if($pIdx > 0 && !empty($photoItem['caption']) && $photoItem['caption'] !== ($berita->judul ?? ''))
                                        <div class="absolute bottom-4 left-4 right-24 pointer-events-none">
                                            <p class="inline-block text-xs text-white/95 font-medium bg-black/50 backdrop-blur-xs px-3 py-1.5 rounded-lg line-clamp-2">
                                                {{ $photoItem['caption'] }}
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        @if($totalBeritaPhotos > 1)
                            <!-- Counter Foto di Pojok Kanan Atas -->
                            <div class="absolute top-4 right-4 z-10 px-3 py-1 rounded-full bg-[#0B2247]/80 backdrop-blur-md text-white text-[11px] font-mono font-bold border border-white/15 shadow-xs pointer-events-none">
                                <span x-text="currentSlide + 1"></span> / {{ $totalBeritaPhotos }}
                            </div>

                            <!-- Tombol Navigasi Kiri & Kanan -->
                            <button 
                                type="button" 
                                @click.stop="prevSlide(); startAutoSlide();"
                                class="absolute left-3 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-black/45 hover:bg-black/75 text-white flex items-center justify-center backdrop-blur-md transition-all opacity-80 sm:opacity-0 group-hover:opacity-100 cursor-pointer shadow-md"
                                aria-label="Foto Sebelumnya"
                            >
                                <i class="fa-solid fa-chevron-left text-xs"></i>
                            </button>
                            <button 
                                type="button" 
                                @click.stop="nextSlide(); startAutoSlide();"
                                class="absolute right-3 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-black/45 hover:bg-black/75 text-white flex items-center justify-center backdrop-blur-md transition-all opacity-80 sm:opacity-0 group-hover:opacity-100 cursor-pointer shadow-md"
                                aria-label="Foto Selanjutnya"
                            >
                                <i class="fa-solid fa-chevron-right text-xs"></i>
                            </button>

                            <!-- Dots Indicator -->
                            <div class="absolute bottom-4 right-4 z-10 flex items-center gap-1.5">
                                @foreach($beritaPhotos as $dIdx => $photoItem)
                                    <button 
                                        type="button" 
                                        @click.stop="goToSlide({{ $dIdx }})"
                                        class="h-1.5 rounded-full transition-all cursor-pointer"
                                        :class="currentSlide === {{ $dIdx }} ? 'w-5 bg-sky-400' : 'w-1.5 bg-white/50 hover:bg-white/80'"
                                        aria-label="Foto {{ $dIdx + 1 }}"
                                    ></button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </section>

            <!-- Isi Artikel Berita -->
            <section class="space-y-4 text-slate-600 text-sm leading-relaxed whitespace-pre-line" data-aos="fade-up" data-aos-duration="700">
                @if(!empty($berita->isi))
                    {!! nl2br(e($berita->isi)) !!}
                @else
                    <p>
                        Pelayanan publik yang baik tidak hanya ditentukan oleh kecepatan penyelesaian dokumen, tetapi juga oleh kejelasan informasi, keramahan petugas, dan kemudahan alur pengajuan. Dalam konteks pelayanan kecamatan, warga perlu memperoleh panduan yang sederhana agar dapat mempersiapkan persyaratan dengan tepat sebelum datang ke kantor.
                    </p>
                    <p>
                        Kegiatan pelayanan dapat mencakup penerimaan permohonan, pemeriksaan kelengkapan dokumen, pemberian penjelasan prosedur, serta tindak lanjut terhadap pertanyaan masyarakat. Setiap tahapan sebaiknya dicatat dan dievaluasi agar hambatan yang berulang dapat diminimalisasi lebih dini.
                    </p>
                    <p>
                        Publikasi kegiatan pelayanan juga menjadi sarana untuk mempermudah komunikasi informasi seperti jam operasional, jenis layanan, dan memfasilitasi masyarakat mengetahui tata cara memperoleh layanan yang tersedia.
                    </p>
                @endif
            </section>

            <!-- Modal Lightbox Pratinjau Foto Penuh -->
            <template x-teleport="body">
                <div 
                    x-show="activeModal" 
                    x-cloak
                    @keydown.escape.window="activeModal = false"
                    class="fixed inset-0 z-[99999] w-screen h-screen overflow-y-auto flex flex-col items-center justify-center p-4 sm:p-8 bg-[#020713]/55 backdrop-blur-sm text-white select-none cursor-pointer"
                    style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; width: 100vw; height: 100vh; z-index: 99999;"
                    @click="activeModal = false"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                >
                    <div class="max-w-4xl w-full flex flex-col items-center gap-3 my-auto" @click.stop>
                        <div class="w-full flex justify-between items-center text-xs text-slate-300 pb-2">
                            <span class="font-mono text-sky-300 uppercase tracking-widest text-[11px]">DOKUMENTASI KEGIATAN RESMI</span>
                            <button type="button" @click="activeModal = false" class="px-3 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-xs font-semibold text-white border border-white/20 transition-all cursor-pointer">
                                <i class="fa-solid fa-xmark"></i> Tutup
                            </button>
                        </div>
                        <div class="max-h-[75vh] rounded-2xl overflow-hidden border border-white/20 shadow-2xl bg-black">
                            <img :src="modalImg" :alt="modalCaption" class="w-full h-auto max-h-[75vh] object-contain">
                        </div>
                        <p x-show="modalCaption" x-text="modalCaption" class="text-xs sm:text-sm text-center text-slate-200 max-w-2xl bg-white/10 px-4 py-2 rounded-xl backdrop-blur-md border border-white/15"></p>
                    </div>
                </div>
            </template>

            <!-- Bar Bagikan Media Sosial -->
            @php
                $shareUrlRaw = url()->current();
                $shareTitleRaw = $berita->judul ?? 'Berita Kecamatan Mallusetasi';
                $shareUrl = urlencode($shareUrlRaw);
                $shareTitle = urlencode($shareTitleRaw);
                $shareText = urlencode($shareTitleRaw . ' - ' . $shareUrlRaw);
            @endphp
            <div class="flex flex-wrap items-center justify-between gap-3 py-4 border-y border-slate-200/80" data-aos="fade-up" data-aos-duration="700">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-sm font-bold text-slate-800">Bagikan:</span>
                    <div class="flex items-center gap-2.5">
                        <!-- Facebook -->
                        <a
                            href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            title="Bagikan ke Facebook"
                            aria-label="Bagikan ke Facebook"
                            class="w-9 h-9 rounded-full bg-white border border-slate-200 shadow-2xs flex items-center justify-center hover:-translate-y-0.5 hover:border-blue-300 hover:shadow-sm transition-all"
                        >
                            <img src="{{ asset('images/svg/facebook.svg') }}" alt="Facebook" class="w-4 h-4 object-contain">
                        </a>

                        <!-- Instagram -->
                        <a
                            href="https://www.instagram.com/"
                            target="_blank"
                            rel="noopener noreferrer"
                            title="Bagikan ke Instagram"
                            aria-label="Bagikan ke Instagram"
                            class="w-9 h-9 rounded-full bg-white border border-slate-200 shadow-2xs flex items-center justify-center hover:-translate-y-0.5 hover:border-pink-300 hover:shadow-sm transition-all"
                        >
                            <img src="{{ asset('images/svg/instagram.svg') }}" alt="Instagram" class="w-4 h-4 object-contain">
                        </a>

                        <!-- X -->
                        <a
                            href="https://x.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            title="Bagikan ke X"
                            aria-label="Bagikan ke X"
                            class="w-9 h-9 rounded-full bg-white border border-slate-200 shadow-2xs flex items-center justify-center hover:-translate-y-0.5 hover:border-slate-400 hover:shadow-sm transition-all"
                        >
                            <img src="{{ asset('images/svg/x.svg') }}" alt="X" class="w-4 h-4 object-contain">
                        </a>

                        <!-- Threads -->
                        <a
                            href="https://www.threads.net/intent/post?text={{ $shareText }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            title="Bagikan ke Threads"
                            aria-label="Bagikan ke Threads"
                            class="w-9 h-9 rounded-full bg-white border border-slate-200 shadow-2xs flex items-center justify-center hover:-translate-y-0.5 hover:border-slate-400 hover:shadow-sm transition-all"
                        >
                            <img src="{{ asset('images/svg/threads.svg') }}" alt="Threads" class="w-4 h-4 object-contain">
                        </a>

                        <!-- WhatsApp -->
                        <a
                            href="https://wa.me/?text={{ $shareText }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            title="Bagikan ke WhatsApp"
                            aria-label="Bagikan ke WhatsApp"
                            class="w-9 h-9 rounded-full bg-white border border-slate-200 shadow-2xs flex items-center justify-center hover:-translate-y-0.5 hover:border-emerald-300 hover:shadow-sm transition-all"
                        >
                            <img src="{{ asset('images/svg/whatsapp.svg') }}" alt="WhatsApp" class="w-4 h-4 object-contain">
                        </a>
                    </div>
                </div>
            </div>

            <!-- Banner Bawah: Transparansi Informasi -->
            <div class="bg-[#EEF4FB] border border-blue-200 rounded-2xl p-5 text-blue-900" data-aos="fade-up" data-aos-duration="700">
                <div class="font-bold text-sm">Transparansi Informasi & Dokumentasi</div>
                <div class="text-xs text-blue-700 mt-0.5">Publikasi informasi kegiatan dan program pelayanan publik Kecamatan Mallusetasi.</div>
            </div>

        </div>

        <!-- Kolom Kanan: Sidebar Informasi & Berita Lainnya (4 Kolom) - Mengikuti Scrolling -->
        <div class="lg:col-span-4 lg:self-stretch min-w-0">
            <div class="lg:sticky lg:top-24 space-y-6 lg:max-h-[calc(100vh-7rem)] lg:overflow-y-auto no-scrollbar pb-2">

            <!-- Card 1: Ringkasan Informasi -->
            <div class="bg-[#F8FAFC] border border-slate-200 rounded-3xl p-6 shadow-xs space-y-4" data-aos="fade-left" data-aos-duration="700" data-aos-delay="100">
                <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest">
                    RINGKASAN INFORMASI
                </div>

                <div class="divide-y divide-slate-100 text-xs space-y-3">
                    <div class="pt-2 flex justify-between">
                        <span class="text-slate-500">Jenis Kegiatan</span>
                        <span class="font-bold text-slate-900 uppercase">{{ $berita->kategori ?? 'PELAYANAN' }}</span>
                    </div>
                    <div class="pt-3 flex justify-between">
                        <span class="text-slate-500">Lokasi</span>
                        <span class="font-bold text-slate-900 text-right">{{ $berita->lokasi_kegiatan ?? 'Kecamatan Mallusetasi, Kab. Barru' }}</span>
                    </div>
                    <div class="pt-3 flex justify-between">
                        <span class="text-slate-500">Tanggal Kegiatan</span>
                        <span class="font-bold text-slate-900">
                            {{ $berita->tanggal_kegiatan ? $berita->tanggal_kegiatan->format('d M Y') : 'Informasi kegiatan' }}
                        </span>
                    </div>
                    <div class="pt-3 flex justify-between">
                        <span class="text-slate-500">Tanggal Publikasi</span>
                        <span class="font-bold text-slate-900">
                            {{ $berita->tanggal_terbit ? $berita->tanggal_terbit->format('d M Y') : 'Informasi kegiatan' }}
                        </span>
                    </div>
                    <div class="pt-3 flex justify-between">
                        <span class="text-slate-500">Penyelenggara</span>
                        <span class="font-bold text-slate-900 text-right">{{ $berita->penyelenggara ?? 'Kecamatan Mallusetasi' }}</span>
                    </div>
                    <div class="pt-3 flex justify-between">
                        <span class="text-slate-500">Sumber Informasi</span>
                        <span class="font-bold text-slate-900 text-right">{{ $berita->sumber ?? 'Berita Kecamatan' }}</span>
                    </div>
                </div>
            </div>


            <!-- Card 4: Berita Terkini Lainnya -->
            @if(isset($beritaLainnya) && $beritaLainnya->isNotEmpty())
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs space-y-4" data-aos="fade-left" data-aos-duration="700" data-aos-delay="350">
                    <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest">
                        BERITA LAINNYA
                    </div>
                    <h4 class="font-extrabold text-slate-900 text-base">Kabar Terkini</h4>
                    <div class="space-y-3.5 divide-y divide-slate-100">
                        @foreach($beritaLainnya as $other)
                            <article class="pt-3.5 first:pt-0 flex items-start gap-3">
                                <img src="{{ $other->gambar_url }}" alt="{{ $other->judul }}" class="w-16 h-14 rounded-xl object-cover shrink-0 bg-slate-100">
                                <div class="min-w-0">
                                    <span class="text-[10px] font-bold text-blue-600 uppercase">{{ $other->kategori }}</span>
                                    <h5 class="font-bold text-slate-900 text-xs leading-snug line-clamp-2 hover:text-blue-600 transition-colors">
                                        <a href="{{ route('news.show', $other->slug) }}">{{ $other->judul }}</a>
                                    </h5>
                                    <span class="text-[10px] text-slate-400 mt-0.5 block">
                                        {{ ($other->tanggal_kegiatan ?? $other->published_at ?? $other->created_at)?->translatedFormat('d M Y') }}
                                    </span>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif

            </div>
        </div>

    </div>

</div>
@endsection
