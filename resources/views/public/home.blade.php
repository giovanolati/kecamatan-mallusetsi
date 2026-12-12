@extends('layouts.public')

@section('title', 'Kecamatan Mallusetasi, Kabupaten Barru | Informasi dan Layanan')
@section('meta_description', 'Situs informasi Kecamatan Mallusetasi, Kabupaten Barru, Sulawesi Selatan. Temukan profil wilayah, informasi pemerintahan, berita, pengumuman, dan layanan publik bagi masyarakat.')
@section('meta_keywords', 'Kecamatan Mallusetasi, Kabupaten Barru, Portal Pelayanan Publik, Surat Online Tanda Tangan Elektronik (TTE), Pemerintah Kecamatan Mallusetasi, Palanro, Sulawesi Selatan')
@section('markdown_url', route('seo.md.home'))

@push('structured_data')
@php
    $homePageSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        'url' => route('home'),
        'name' => 'Portal Resmi Kecamatan Mallusetasi - Kabupaten Barru',
        'description' => 'Portal pelayanan publik digital, persuratan online dengan Tanda Tangan Elektronik (TTE), pengaduan masyarakat, berita resmi, dan informasi pariwisata Kecamatan Mallusetasi, Kabupaten Barru.',
        'inLanguage' => 'id-ID',
        'isPartOf' => ['@id' => url('/#website')],
        'about' => ['@id' => url('/#organization')],
    ];
    $homeServiceSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'GovernmentService',
        'name' => 'Pelayanan Publik Digital Kecamatan Mallusetasi',
        'serviceType' => 'Administrasi Kependudukan, Persuratan Online Tanda Tangan Elektronik (TTE), dan Pengaduan Masyarakat',
        'provider' => ['@id' => url('/#organization')],
        'areaServed' => [
            '@type' => 'AdministrativeArea',
            'name' => 'Kecamatan Mallusetasi, Kabupaten Barru',
        ],
        'url' => route('services.index'),
    ];
    $homeBreadcrumb = app(\App\Services\SeoContentService::class)->breadcrumbSchema([
        ['name' => 'Beranda', 'url' => route('home')],
    ]);
@endphp
<script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($homePageSchema) !!}</script>
<script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($homeServiceSchema) !!}</script>
<script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($homeBreadcrumb) !!}</script>
@endpush

@section('content')

<!-- Hero beranda dengan Carousel Gambar Halus (Cross-Fade & Ken Burns) serta Efek Smoky Sinematik -->
<style>
/* Keyframes Efek Asap / Smoky Mist Bergelombang */
@keyframes hero-smoke-float-1 {
    0% {
        transform: translate3d(-3%, 0, 0) scale(1) rotate(0deg);
        opacity: 0.45;
    }
    50% {
        transform: translate3d(5%, -14px, 0) scale(1.08) rotate(1.2deg);
        opacity: 0.68;
    }
    100% {
        transform: translate3d(-3%, 0, 0) scale(1) rotate(0deg);
        opacity: 0.45;
    }
}

@keyframes hero-smoke-float-2 {
    0% {
        transform: translate3d(6%, 0, 0) scale(1.05) rotate(0deg);
        opacity: 0.40;
    }
    50% {
        transform: translate3d(-5%, 10px, 0) scale(0.96) rotate(-1.5deg);
        opacity: 0.62;
    }
    100% {
        transform: translate3d(6%, 0, 0) scale(1.05) rotate(0deg);
        opacity: 0.40;
    }
}

@keyframes hero-smoke-puff {
    0%, 100% {
        transform: scale(1) translateY(0);
        opacity: 0.35;
    }
    50% {
        transform: scale(1.14) translateY(-18px);
        opacity: 0.58;
    }
}

.hero-smoky-layer-1 {
    animation: hero-smoke-float-1 22s ease-in-out infinite;
    will-change: transform, opacity;
}

.hero-smoky-layer-2 {
    animation: hero-smoke-float-2 17s ease-in-out infinite;
    will-change: transform, opacity;
}

.hero-smoky-puff {
    animation: hero-smoke-puff 13s ease-in-out infinite;
    will-change: transform, opacity;
}

.hero-slide-bg {
    transition: opacity 1200ms cubic-bezier(0.4, 0, 0.2, 1), transform 8000ms ease-out;
    will-change: opacity, transform;
}

/* Animasi Kombinasi Jedag Jedug + 3D Flip Cepat Atas Bawah Kanan Kiri Foto Camat */
.camat-flip-perspective {
    perspective: 900px;
}

.camat-jedag-jedug {
    animation: camat-jedag-jedug-beat 0.55s cubic-bezier(0.22, 1, 0.36, 1) infinite;
    will-change: transform, filter, box-shadow;
}

.camat-flip-card {
    position: relative;
    transform-style: preserve-3d;
    animation: camat-continuous-flip 1.1s linear infinite;
    will-change: transform;
}

.camat-flip-face {
    position: absolute;
    inset: 0;
    backface-visibility: hidden;
    -webkit-backface-visibility: hidden;
}

.camat-flip-face-back {
    transform: rotateY(180deg);
}

@keyframes camat-jedag-jedug-beat {
    0% {
        transform: scale(1) translateY(0);
        filter: brightness(1) saturate(1);
        box-shadow: 0 0 18px rgba(59, 130, 246, 0.45);
    }
    18% {
        transform: scale(1.1) translateY(-6px);
        filter: brightness(1.2) saturate(1.4) hue-rotate(-12deg);
        box-shadow: 0 0 32px rgba(236, 72, 153, 0.8);
    }
    36% {
        transform: scale(0.94) translateY(3px);
        filter: brightness(0.98) saturate(1.1);
        box-shadow: 0 0 14px rgba(14, 165, 233, 0.5);
    }
    54% {
        transform: scale(1.09) translateY(-5px);
        filter: brightness(1.22) saturate(1.45) hue-rotate(14deg);
        box-shadow: 0 0 34px rgba(34, 211, 238, 0.85);
    }
    74% {
        transform: scale(0.96) translateY(2px);
        filter: brightness(1.02) saturate(1.1);
        box-shadow: 0 0 16px rgba(168, 85, 247, 0.55);
    }
    100% {
        transform: scale(1) translateY(0);
        filter: brightness(1) saturate(1);
        box-shadow: 0 0 18px rgba(59, 130, 246, 0.45);
    }
}

@keyframes camat-continuous-flip {
    0% {
        transform: rotateX(0deg) rotateY(0deg);
    }
    25% {
        transform: rotateX(180deg) rotateY(180deg);
    }
    50% {
        transform: rotateX(360deg) rotateY(180deg);
    }
    75% {
        transform: rotateX(180deg) rotateY(360deg);
    }
    100% {
        transform: rotateX(360deg) rotateY(360deg);
    }
}

@media (prefers-reduced-motion: reduce) {
    .hero-smoky-layer-1,
    .hero-smoky-layer-2,
    .hero-smoky-puff,
    .hero-slide-bg,
    .camat-jedag-jedug,
    .camat-flip-card {
        animation: none !important;
        transition: opacity 300ms ease !important;
        transform: none !important;
    }
}
</style>

<section 
    x-data="{
        currentSlide: 0,
        totalSlides: {{ count($heroSlides) }},
        slides: @js($heroSlides),
        intervalMs: {{ ($heroInterval ?? 6) * 1000 }},
        autoplayTimer: null,
        touchStartX: 0,
        touchEndX: 0,
        next() {
            this.goTo((this.currentSlide + 1) % this.totalSlides);
        },
        prev() {
            this.goTo((this.currentSlide - 1 + this.totalSlides) % this.totalSlides);
        },
        goTo(index) {
            if (index < 0 || index >= this.totalSlides) return;
            this.currentSlide = index;
            this.restartAutoplay();
        },
        startAutoplay() {
            this.stopAutoplay();
            if (this.totalSlides > 1) {
                this.autoplayTimer = setInterval(() => {
                    this.next();
                }, this.intervalMs);
            }
        },
        stopAutoplay() {
            if (this.autoplayTimer) {
                clearInterval(this.autoplayTimer);
                this.autoplayTimer = null;
            }
        },
        restartAutoplay() {
            this.startAutoplay();
        },
        handleTouchStart(e) {
            this.touchStartX = e.changedTouches[0].screenX;
        },
        handleTouchEnd(e) {
            this.touchEndX = e.changedTouches[0].screenX;
            const diff = this.touchStartX - this.touchEndX;
            if (Math.abs(diff) > 40) {
                if (diff > 0) this.next();
                else this.prev();
            }
        }
    }"
    x-init="startAutoplay()"
    @mouseenter="stopAutoplay()"
    @mouseleave="startAutoplay()"
    @touchstart.passive="handleTouchStart($event)"
    @touchend.passive="handleTouchEnd($event)"
    class="relative isolate w-full overflow-hidden bg-[#030D1B] pt-10 sm:pt-14 lg:pt-16 pb-16 sm:pb-20 lg:pb-24"
>
    <!-- Background Carousel Gambar & Lapisan Efek Smoky -->
    <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none select-none" aria-hidden="true">
        
        <!-- ========================================================== -->
        <!-- TAMPILAN BACKGROUND DESKTOP (Layar Lebar: md & lg ke atas) -->
        <!-- ========================================================== -->
        <div class="hidden md:block absolute inset-0">
            <template x-for="(slide, idx) in slides" :key="'desk-' + idx">
                <div 
                    class="hero-slide-bg absolute inset-0 bg-cover bg-center"
                    :class="currentSlide === idx ? 'opacity-100 scale-105 z-[5]' : 'opacity-0 scale-100 z-0 pointer-events-none'"
                    :style="'background-image: url(\'' + (slide.image_url || slide.image) + '\');'"
                ></div>
            </template>
        </div>
        <!-- ========================================================== -->
        <!-- TAMPILAN BACKGROUND MOBILE (Layar Ponsel: sm & bawah)       -->
        <!-- ========================================================== -->
        <div class="block md:hidden absolute inset-0">
            <template x-for="(slide, idx) in slides" :key="'mob-' + idx">
                <div 
                    class="hero-slide-bg absolute inset-0 bg-cover bg-center"
                    :class="currentSlide === idx ? 'opacity-100 scale-105 z-[5]' : 'opacity-0 scale-100 z-0 pointer-events-none'"
                    :style="'background-image: url(\'' + (slide.image_mobile_url || slide.image_url || slide.image) + '\');'"
                ></div>
            </template>
        </div>

        <!-- ============================================================ -->
        <!-- LAPISAN VIGNETTE & AMBIENT GLOW KEDINASAN                    -->
        <!-- ============================================================ -->
        <!-- Gradient Scrim Sesuai Hero Laman Profil (Transparan Elegan) -->
        <div class="absolute inset-0 z-[10] bg-gradient-to-r from-[#030D1B]/85 via-[#071D3E]/60 to-[#030D1B]/80 pointer-events-none"></div>
        <div class="absolute inset-0 z-[10] bg-gradient-to-b from-[#030D1B]/50 via-transparent to-transparent pointer-events-none"></div>

        <!-- Ambient Glow & Flare Sudut (Sesuai Laman Profil & Berita) -->
        <div class="absolute -top-32 -left-32 w-80 h-80 bg-blue-600/20 rounded-full blur-3xl pointer-events-none z-[11]"></div>
        <div class="absolute -bottom-32 -right-32 w-80 h-80 bg-sky-400/15 rounded-full blur-3xl pointer-events-none z-[11]"></div>

        <!-- ============================================================ -->
        <!-- LAPISAN EFEK ASAP DI PERBATASAN (SMOKY HORIZON MIST EFFECT)  -->
        <!-- ============================================================ -->
        <div class="absolute inset-x-0 bottom-0 z-[12] h-32 sm:h-44 lg:h-56 overflow-hidden pointer-events-none select-none mix-blend-screen opacity-70">
            <!-- Asap Gelombang 1 Beriak di Perbatasan -->
            <div class="hero-smoky-layer-1 absolute -inset-x-24 bottom-0 h-full filter blur-[45px] pointer-events-none"
                 style="background: radial-gradient(ellipse 70% 50% at 20% 100%, rgba(224, 242, 254, 0.45) 0%, rgba(147, 197, 253, 0.25) 35%, transparent 70%),
                             radial-gradient(ellipse 65% 50% at 80% 100%, rgba(186, 230, 253, 0.35) 0%, rgba(59, 130, 246, 0.18) 40%, transparent 75%);">
            </div>

            <!-- Asap Gelombang 2 Mengalir di Sepanjang Horizon Perbatasan -->
            <div class="hero-smoky-layer-2 absolute -inset-x-24 bottom-0 h-full filter blur-[50px] pointer-events-none"
                 style="background: radial-gradient(ellipse 60% 45% at 65% 100%, rgba(240, 249, 255, 0.40) 0%, rgba(56, 189, 248, 0.22) 40%, transparent 70%),
                             radial-gradient(ellipse 55% 45% at 30% 100%, rgba(191, 219, 254, 0.30) 0%, transparent 65%);">
            </div>

            <!-- Gumpalan Kabut Halus di Garis Perbatasan Bawah -->
            <div class="hero-smoky-puff absolute left-1/4 -bottom-6 w-[550px] h-[220px] rounded-full filter blur-[55px] pointer-events-none"
                 style="background: radial-gradient(circle, rgba(255, 255, 255, 0.48) 0%, rgba(224, 242, 254, 0.25) 45%, transparent 75%);">
            </div>
        </div>

        <!-- Transisi Pudar Halus ke Background Terang (#F8FAFC) di Perbatasan Bawah -->
        <div class="absolute bottom-0 inset-x-0 h-32 sm:h-44 lg:h-52 bg-gradient-to-t from-[#F8FAFC] via-[#F8FAFC]/75 to-transparent pointer-events-none z-[14]"></div>
        <div class="absolute bottom-0 inset-x-0 h-14 sm:h-20 bg-gradient-to-t from-[#F8FAFC] to-transparent pointer-events-none z-[15]"></div>
    </div>

    <!-- ============================================================ -->
    <!-- CONTAINER UTAMA: CARD FULL GLASSMORPHISM (SESUAI LAMAN PROFIL)-->
    <!-- ============================================================ -->
    <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div 
            class="backdrop-blur-2xl bg-white/[0.08] hover:bg-white/[0.11] border border-white/25 rounded-3xl sm:rounded-[32px] p-6 sm:p-10 lg:p-12 text-white shadow-2xl relative overflow-hidden transition-all duration-500"
            data-aos="fade-down" 
            data-aos-duration="800"
        >
            <!-- Glare Sheen Line Atas (Ciri Khas Glassmorphism Profil) -->
            <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-white/40 to-transparent z-10 pointer-events-none"></div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start relative z-10">
                
                <!-- Kolom Kiri: Informasi Utama, Cuaca BMKG, CTA, Mini Badges, Slider Controls -->
                <div 
                    x-data="{
                        weather: {
                            temp: {{ $cuacaBmkg['current']['temp'] ?? 30 }},
                            condition: '{{ addslashes($cuacaBmkg['current']['condition'] ?? 'Cerah Berawan') }}',
                            icon: '{{ $cuacaBmkg['current']['icon'] ?? 'fa-cloud-sun text-amber-300' }}',
                            imageUrl: '{{ $cuacaBmkg['current']['image_url'] ?? '' }}',
                            humidity: {{ $cuacaBmkg['current']['humidity'] ?? 65 }},
                            wind: {{ $cuacaBmkg['current']['wind'] ?? 3 }},
                            windDir: '{{ addslashes($cuacaBmkg['current']['wind_direction'] ?? 'Barat') }}',
                            location: '{{ addslashes($cuacaBmkg['location']['display'] ?? 'Palanro, Mallusetasi') }}',
                            updatedAt: '{{ addslashes($cuacaBmkg['current']['time_formatted'] ?? '11:00 WITA') }}'
                        },
                        fetchWeather() {
                            try {
                                fetch('{{ route('api.cuaca-bmkg') }}')
                                    .then(res => res.json())
                                    .then(data => {
                                        if (data && data.current) {
                                            this.weather.temp = data.current.temp;
                                            this.weather.condition = data.current.condition;
                                            this.weather.icon = data.current.icon;
                                            this.weather.imageUrl = data.current.image_url;
                                            this.weather.humidity = data.current.humidity;
                                            this.weather.wind = data.current.wind;
                                            this.weather.windDir = data.current.wind_direction;
                                            this.weather.updatedAt = data.current.time_formatted || data.current.updated_at;
                                            if (data.location && data.location.display) {
                                                this.weather.location = data.location.display;
                                            }
                                        }
                                    })
                                    .catch(e => {
                                        fetch('https://api.bmkg.go.id/publik/prakiraan-cuaca?adm4=73.11.05.1001')
                                            .then(res => res.json())
                                            .then(data => {
                                                if (data && data.data && data.data[0] && data.data[0].cuaca) {
                                                    const slot = data.data[0].cuaca[0][0];
                                                    if (slot) {
                                                        this.weather.temp = Math.round(slot.t);
                                                        this.weather.condition = slot.weather_desc;
                                                        this.weather.humidity = slot.hu;
                                                        this.weather.wind = Math.round(slot.ws);
                                                        if (slot.image) this.weather.imageUrl = slot.image.replace(/ /g, '%20');
                                                    }
                                                }
                                            })
                                            .catch(err => console.log('BMKG fallback notice:', err));
                                    });
                            } catch(e) {}
                        },
                        init() {
                            setInterval(() => this.fetchWeather(), 600000);
                        }
                    }"
                    class="lg:col-span-7 space-y-4 sm:space-y-5"
                    data-aos="fade-right"
                    data-aos-duration="800"
                    data-aos-delay="100"
                >
                    <!-- Breadcrumbs Glass Badge (Sama seperti Laman Profil) -->
                    <div>
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-[11px] font-bold text-sky-300 shadow-xs">
                            <i class="fa-solid" :class="slides[currentSlide]?.icon || 'fa-landmark-flag'" aria-hidden="true"></i>
                            <span x-text="slides[currentSlide]?.kicker">{{ $heroSlides[0]['kicker'] ?? 'PORTAL RESMI' }}</span>
                            <template x-if="slides[currentSlide]?.badge">
                                <span class="text-white/40">/</span>
                            </template>
                            <span class="text-slate-100 font-extrabold tracking-wider" x-show="slides[currentSlide]?.badge" x-text="slides[currentSlide]?.badge">{{ $heroSlides[0]['badge'] ?? '' }}</span>
                        </div>
                    </div>

                    <!-- Headline (Gaya Profil Mallusetasi) -->
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-[1.15] drop-shadow-md">
                        <span x-text="slides[currentSlide]?.title">{{ $heroSlides[0]['title'] ?? 'Kecamatan Mallusetasi' }}</span>
                    </h1>

                    <!-- Deskripsi Subjudul -->
                    <p class="text-slate-200 text-sm sm:text-base leading-relaxed max-w-xl font-normal drop-shadow-sm" x-text="slides[currentSlide]?.desc">
                        {{ $heroSlides[0]['desc'] ?? 'Membangun Mallusetasi yang Maju, Melayani, dan Menginspirasi.' }}
                    </p>

                    <!-- Kartu Prakiraan Cuaca BMKG (Widget Kaca) -->
                    <div class="p-3.5 sm:p-4 rounded-2xl bg-white/[0.08] hover:bg-white/[0.12] border border-white/15 backdrop-blur-xl shadow-lg transition-all space-y-1.5">
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                            <div class="flex items-center gap-2 text-amber-300">
                                <template x-if="weather.imageUrl">
                                    <img :src="weather.imageUrl" class="h-7 w-7 object-contain" alt="" onerror="this.style.display='none'">
                                </template>
                                <template x-if="!weather.imageUrl">
                                    <i class="fa-solid text-lg" :class="weather.icon || 'fa-cloud-sun text-amber-300'" aria-hidden="true"></i>
                                </template>
                                <span class="text-xl sm:text-2xl font-black tabular-nums text-white" x-text="weather.temp + '\u00B0C'">{{ $cuacaBmkg['current']['temp'] ?? 30 }}&deg;C</span>
                            </div>
                            <div class="min-w-0 text-xs text-slate-200">
                                <span class="font-bold text-white" x-text="weather.condition">{{ $cuacaBmkg['current']['condition'] ?? 'Cerah Berawan' }}</span>
                                <span aria-hidden="true">/</span>
                                <span x-text="weather.location">{{ $cuacaBmkg['location']['display'] ?? 'Palanro, Mallusetasi' }}</span>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-x-3 gap-y-1 text-xs text-slate-200">
                            <span>Lembap: <span class="font-semibold text-white" x-text="weather.humidity + '%'">{{ $cuacaBmkg['current']['humidity'] ?? 65 }}%</span></span>
                            <span>Angin: <span class="font-semibold text-white" x-text="weather.wind + ' km/j ' + (weather.windDir || '')">{{ $cuacaBmkg['current']['wind'] ?? 2.5 }} km/j {{ $cuacaBmkg['current']['wind_direction'] ?? 'Barat' }}</span></span>
                        </div>
                        <div class="flex flex-wrap gap-x-3 gap-y-1 text-[11px] text-slate-300 pt-0.5">
                            <abbr class="no-underline" title="Badan Meteorologi, Klimatologi, dan Geofisika">Sumber: BMKG</abbr>
                            <span x-text="'Pukul ' + weather.updatedAt">Pukul {{ $cuacaBmkg['current']['time_formatted'] ?? '11:00 WITA' }}</span>
                        </div>
                    </div>

                    <!-- Tombol Aksi Utama -->
                    <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-stretch sm:items-center gap-2 sm:gap-3 pt-1 w-full">
                        <a
                            href="{{ $heroSlides[0]['btnPrimaryUrl'] ?? route('services.index') }}"
                            :href="slides[currentSlide]?.btnPrimaryUrl"
                            class="inline-flex w-full sm:w-auto min-h-11 items-center justify-center rounded-xl bg-blue-600 hover:bg-blue-700 px-2.5 sm:px-5 py-2.5 text-center text-xs sm:text-sm font-extrabold leading-tight text-white shadow-md shadow-blue-600/30 transition-all focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-300 active:scale-95 cursor-pointer"
                            x-text="slides[currentSlide]?.btnPrimaryText"
                        >{{ $heroSlides[0]['btnPrimaryText'] ?? 'Layanan Warga' }}</a>
                        <a
                            href="{{ $heroSlides[0]['btnSecondaryUrl'] ?? route('profile') }}"
                            :href="slides[currentSlide]?.btnSecondaryUrl"
                            class="inline-flex w-full sm:w-auto min-h-11 items-center justify-center rounded-xl border border-white/25 bg-white/10 hover:bg-white/20 px-2.5 sm:px-4 py-2.5 text-center text-xs sm:text-sm font-bold leading-tight text-white transition-all focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-300 active:scale-95 cursor-pointer"
                            x-text="slides[currentSlide]?.btnSecondaryText"
                        >{{ $heroSlides[0]['btnSecondaryText'] ?? 'Profil Kecamatan' }}</a>
                    </div>

                    <!-- Kontrol Navigasi Slider Carousel -->
                    <div x-cloak x-show="totalSlides > 1" class="flex flex-wrap items-center gap-2 border-t border-white/15 pt-3 mt-1">
                        <button 
                            type="button" 
                            @click="prev()" 
                            class="grid h-9 w-9 place-items-center rounded-xl border border-white/20 bg-white/10 hover:bg-white/25 active:scale-95 text-xs text-white transition-all cursor-pointer focus-visible:outline-amber-300" 
                            aria-label="Slide sebelumnya"
                            title="Slide sebelumnya"
                        >
                            <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                        </button>
                        <div class="flex items-center gap-1.5 px-1">
                            <template x-for="(slide, idx) in slides" :key="'indicator-' + idx">
                                <button 
                                    type="button" 
                                    @click="goTo(idx)" 
                                    class="h-9 min-w-7 grid place-items-center rounded-lg px-1 hover:bg-white/15 cursor-pointer transition-all focus-visible:outline-amber-300" 
                                    :aria-label="'Slide ' + (idx + 1)" 
                                    :aria-current="currentSlide === idx ? 'true' : null"
                                >
                                    <span 
                                        class="h-2 rounded-full transition-all duration-300 block" 
                                        :class="currentSlide === idx ? 'w-6 bg-sky-400 shadow-sm shadow-sky-400/50' : 'w-2 bg-white/40 hover:bg-white/70'"
                                    ></span>
                                </button>
                            </template>
                        </div>
                        <button 
                            type="button" 
                            @click="next()" 
                            class="grid h-9 w-9 place-items-center rounded-xl border border-white/20 bg-white/10 hover:bg-white/25 active:scale-95 text-xs text-white transition-all cursor-pointer focus-visible:outline-amber-300" 
                            aria-label="Slide selanjutnya"
                            title="Slide selanjutnya"
                        >
                            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <!-- Kolom Kanan: Jam Layanan & Jadwal Operasional, Layanan Surat, Pengaduan -->
                <div class="lg:col-span-5 space-y-4" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
                    @php
                        $nowWita = now()->setTimezone('Asia/Makassar');
                        $initDigitalTime = $nowWita->format('H:i:s');
                        $hariMap = [
                            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
                            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
                        ];
                        $bulanMap = [
                            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                        ];
                        $hariIni = $hariMap[$nowWita->format('l')] ?? $nowWita->format('l');
                        $bulanIni = $bulanMap[(int) $nowWita->format('n')] ?? $nowWita->format('F');
                        $initDigitalDate = $hariIni . ', ' . $nowWita->format('j') . ' ' . $bulanIni . ' ' . $nowWita->format('Y');
                    @endphp
                    <div 
                        id="jadwal" 
                        x-data="{
                            schedule: @js($jadwal),
                            isOpen: @js((bool) ($serviceStatus['is_open'] ?? false)),
                            statusLabel: @js($serviceStatus['status_label'] ?? 'Pelayanan Tutup'),
                            statusDetail: @js($serviceStatus['status_detail'] ?? ''),
                            currentDay: @js((int) ($serviceStatus['day_of_week'] ?? 1)),
                            digitalTime: '{!! $initDigitalTime !!}',
                            digitalDate: '{!! $initDigitalDate !!}',
                            updateClock() {
                                try {
                                    const now = new Date();
                                    const timeFormatter = new Intl.DateTimeFormat('en-GB', {
                                        timeZone: 'Asia/Makassar',
                                        hour: '2-digit',
                                        minute: '2-digit',
                                        second: '2-digit',
                                        hour12: false
                                    });
                                    const parts = timeFormatter.formatToParts(now);
                                    const p = {};
                                    parts.forEach(part => p[part.type] = part.value);

                                    const hour = parseInt(p.hour, 10);
                                    const min = parseInt(p.minute, 10);
                                    const sec = parseInt(p.second, 10);
                                        
                                    this.digitalTime = `${String(hour).padStart(2, '0')}:${String(min).padStart(2, '0')}:${String(sec).padStart(2, '0')}`;

                                    try {
                                        const dateFormatter = new Intl.DateTimeFormat('id-ID', {
                                            timeZone: 'Asia/Makassar',
                                            weekday: 'long',
                                            day: 'numeric',
                                            month: 'long',
                                            year: 'numeric'
                                        });
                                        this.digitalDate = dateFormatter.format(now);
                                    } catch(e) {
                                        const dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                                        const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                        this.digitalDate = `${dayNames[now.getDay()]}, ${now.getDate()} ${monthNames[now.getMonth()]} ${now.getFullYear()}`;
                                    }

                                    const dayFormatter = new Intl.DateTimeFormat('en-US', { timeZone: 'Asia/Makassar', weekday: 'short' });
                                    const dayStr = dayFormatter.format(now);
                                    const daysMap = { 'Sun': 0, 'Mon': 1, 'Tue': 2, 'Wed': 3, 'Thu': 4, 'Fri': 5, 'Sat': 6 };
                                    const dayOfWeek = daysMap[dayStr] ?? now.getDay();
                                    this.currentDay = dayOfWeek;

                                    const timeStr = `${String(hour).padStart(2, '0')}:${String(min).padStart(2, '0')}`;
                                    const skBuka = this.schedule?.senin_kamis?.buka || '08:00';
                                    const skTutup = this.schedule?.senin_kamis?.tutup || '16:00';
                                    const jmBuka = this.schedule?.jumat?.buka || '08:00';
                                    const jmTutup = this.schedule?.jumat?.tutup || '15:30';

                                    if (dayOfWeek >= 1 && dayOfWeek <= 4) {
                                        if (timeStr >= skBuka && timeStr < skTutup) {
                                            this.isOpen = true;
                                            this.statusLabel = 'Pelayanan Buka';
                                            this.statusDetail = 'Buka s/d pukul ' + skTutup + ' WITA';
                                        } else if (timeStr < skBuka) {
                                            this.isOpen = false;
                                            this.statusLabel = 'Pelayanan Tutup';
                                            this.statusDetail = 'Buka hari ini pukul ' + skBuka + ' WITA';
                                        } else {
                                            this.isOpen = false;
                                            this.statusLabel = 'Pelayanan Tutup';
                                            const nextBuka = (dayOfWeek === 4) ? jmBuka : skBuka;
                                            const nextDay = (dayOfWeek === 4) ? 'Jumat' : 'besok';
                                            this.statusDetail = 'Buka ' + nextDay + ' pukul ' + nextBuka + ' WITA';
                                        }
                                    } else if (dayOfWeek === 5) {
                                        if (timeStr >= jmBuka && timeStr < jmTutup) {
                                            this.isOpen = true;
                                            this.statusLabel = 'Pelayanan Buka';
                                            this.statusDetail = 'Buka s/d pukul ' + jmTutup + ' WITA';
                                        } else if (timeStr < jmBuka) {
                                            this.isOpen = false;
                                            this.statusLabel = 'Pelayanan Tutup';
                                            this.statusDetail = 'Buka hari ini pukul ' + jmBuka + ' WITA';
                                        } else {
                                            this.isOpen = false;
                                            this.statusLabel = 'Pelayanan Tutup';
                                            this.statusDetail = 'Buka kembali Senin pukul ' + skBuka + ' WITA';
                                        }
                                    } else {
                                        this.isOpen = false;
                                        this.statusLabel = 'Pelayanan Tutup';
                                        this.statusDetail = 'Libur Akhir Pekan (Buka Senin ' + skBuka + ' WITA)';
                                    }
                                } catch(e) {
                                    console.error('Error updating clock & schedule status:', e);
                                }
                            },
                            init() {
                                this.updateClock();
                                setInterval(() => this.updateClock(), 1000);
                            }
                        }"
                        class="scroll-mt-24 rounded-2xl border border-white/20 bg-white/[0.08] hover:bg-white/[0.11] p-4 sm:p-5 text-white shadow-xl backdrop-blur-2xl transition-all space-y-3"
                    >
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-2.5 py-1 text-[11px] font-extrabold tracking-wider text-sky-200"><i class="fa-regular fa-clock" aria-hidden="true"></i> JAM LAYANAN</span>
                            <span
                                class="inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-xs font-bold"
                                :class="isOpen ? 'bg-emerald-400/15 text-emerald-200' : 'bg-rose-400/15 text-rose-200'"
                            >
                                <i class="fa-solid" :class="isOpen ? 'fa-door-open' : 'fa-door-closed'" aria-hidden="true"></i>
                                <span x-text="statusLabel">{{ $serviceStatus['status_label'] ?? 'Pelayanan Tutup' }}</span>
                            </span>
                        </div>

                        <h2 class="text-base sm:text-lg font-extrabold leading-snug">Jadwal Pelayanan Kantor Kecamatan Mallusetasi</h2>

                        <!-- Tampilan Jam Digital Gaya Glassmorphism Kedinasan (Sesuai Desain Sistem Proyek) -->
                        <div class="flex flex-col items-center gap-1.5 rounded-2xl border border-white/20 bg-white/[0.08] hover:bg-white/[0.12] backdrop-blur-xl px-4 py-3.5 text-center relative overflow-hidden shadow-lg group transition-all duration-300">
                            <!-- Glass Sheen Glare Line Atas -->
                            <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-white/40 to-transparent pointer-events-none"></div>

                            <!-- Ambient Glass Reflection -->
                            <div class="absolute -top-10 -right-10 w-28 h-28 bg-blue-500/10 rounded-full blur-2xl pointer-events-none"></div>
                            <div class="absolute -bottom-10 -left-10 w-28 h-28 bg-sky-400/10 rounded-full blur-2xl pointer-events-none"></div>

                            <!-- Jam Digital Besar -->
                            <div class="relative z-10 flex items-baseline justify-center gap-2">
                                <span class="text-3xl sm:text-4xl lg:text-5xl font-black font-mono tracking-wider text-white tabular-nums drop-shadow-md" x-text="digitalTime">{{ $initDigitalTime }}</span>
                                <span class="rounded-lg bg-white/15 px-2 py-0.5 text-xs font-bold text-sky-200 font-mono border border-white/20 shadow-xs">WITA</span>
                            </div>

                            <!-- Tanggal Hari Ini -->
                            <span class="relative z-10 text-xs sm:text-sm font-semibold text-slate-100" x-text="digitalDate">{{ $initDigitalDate }}</span>
                        </div>

                        <p class="text-xs font-semibold text-slate-100" x-text="statusDetail">{{ $serviceStatus['status_detail'] ?? 'Senin - Jumat' }}</p>

                        <dl class="grid grid-cols-2 gap-2">
                            <div class="rounded-xl border p-2.5" :class="(currentDay >= 1 && currentDay <= 4) ? 'border-sky-200/50 bg-sky-300/15' : 'border-white/15 bg-white/[0.08]'">
                                <dt class="flex flex-wrap items-center gap-x-1.5 text-[11px] font-semibold text-slate-100">
                                    <span>Senin - Kamis</span>
                                    <span x-cloak x-show="currentDay >= 1 && currentDay <= 4" class="font-bold text-sky-200">Hari Ini</span>
                                </dt>
                                <dd class="mt-0.5 text-xs font-extrabold tabular-nums">{{ $jadwal['senin_kamis']['buka'] ?? '08:00' }} – {{ $jadwal['senin_kamis']['tutup'] ?? '16:00' }} <span class="font-semibold">WITA</span></dd>
                            </div>
                            <div class="rounded-xl border p-2.5" :class="currentDay === 5 ? 'border-sky-200/50 bg-sky-300/15' : 'border-white/15 bg-white/[0.08]'">
                                <dt class="flex flex-wrap items-center gap-x-1.5 text-[11px] font-semibold text-slate-100">
                                    <span>Jumat</span>
                                    <span x-cloak x-show="currentDay === 5" class="font-bold text-sky-200">Hari Ini</span>
                                </dt>
                                <dd class="mt-0.5 text-xs font-extrabold tabular-nums">{{ $jadwal['jumat']['buka'] ?? '08:00' }} – {{ $jadwal['jumat']['tutup'] ?? '15:30' }} <span class="font-semibold">WITA</span></dd>
                            </div>
                        </dl>

                        <div class="flex flex-wrap justify-between gap-x-3 gap-y-1 border-t border-white/15 pt-2 text-[11px] text-slate-200">
                            <span>Sabtu - Minggu: <strong>Tutup Loket</strong></span>
                            <span class="font-bold text-sky-200">Layanan Online 24 Jam</span>
                        </div>
                    </div>

                    <!-- Quick Action Cards (Gaya Widget Kaca Laman Profil) -->
                    <div class="grid grid-cols-1 gap-3 min-[360px]:grid-cols-2">
                        <a href="{{ route('services.index') }}" class="group flex flex-col justify-between rounded-2xl border border-white/20 bg-white/[0.08] hover:bg-white/[0.12] p-3.5 text-white shadow-lg backdrop-blur-2xl transition-all hover:border-sky-200/50 sm:p-4">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-white/10 text-sky-200 shadow-xs group-hover:scale-105 transition-transform" aria-hidden="true">
                                        <i class="fa-regular fa-file-lines text-sm"></i>
                                    </span>
                                </div>
                                <h3 class="mt-2 text-sm font-extrabold text-white group-hover:text-sky-200 transition-colors">Layanan Surat</h3>
                                <p class="mt-1 text-xs leading-relaxed text-slate-200">Pengurusan administrasi kependudukan lebih praktis dan terarah.</p>
                            </div>
                            <span class="mt-3 inline-flex items-center gap-1 text-xs font-bold text-sky-200 group-hover:text-white transition-colors">
                                <span>Lacak &amp; Ajukan Surat</span>
                                <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform"></i>
                            </span>
                        </a>
                        <a href="{{ route('complaints.index') }}" class="group flex flex-col justify-between rounded-2xl border border-white/20 bg-white/[0.08] hover:bg-white/[0.12] p-3.5 text-white shadow-lg backdrop-blur-2xl transition-all hover:border-sky-200/50 sm:p-4">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-white/10 text-sky-200 shadow-xs group-hover:scale-105 transition-transform" aria-hidden="true">
                                        <i class="fa-solid fa-bullhorn text-sm"></i>
                                    </span>
                                </div>
                                <h3 class="mt-2 text-sm font-extrabold text-white group-hover:text-sky-200 transition-colors">Pengaduan</h3>
                                <p class="mt-1 text-xs leading-relaxed text-slate-200">Sampaikan aspirasi dan aduan fasilitas publik secara langsung.</p>
                            </div>
                            <span class="mt-3 inline-flex items-center gap-1 text-xs font-bold text-sky-200 group-hover:text-white transition-colors">
                                <span>Kirim Pengaduan</span>
                                <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform"></i>
                            </span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Konten Halaman Beranda (Di dalam Container Maksimal 7XL) -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-12 sm:space-y-16">

    <!-- ========================================== -->
    <!-- 2. SAMBUTAN CAMAT & BUPATI / WAKIL BUPATI  -->
    <!-- ========================================== -->
    @php
        $bupatiNama = $profil->settings['bupati_nama'] ?? 'Andi Ina Kartika Sari, S.H., M.Si.';
        $bupatiJabatan = $profil->settings['bupati_jabatan'] ?? 'Bupati Barru';
        $bupatiFoto = !empty($profil->settings['bupati_foto']) ? asset('storage/' . ltrim($profil->settings['bupati_foto'], '/')) : asset('images/bupati-barru.png');
        $wakilBupatiNama = $profil->settings['wakil_bupati_nama'] ?? 'Dr. Ir. Abustan Andi Bintang, M.Si.';
        $wakilBupatiJabatan = $profil->settings['wakil_bupati_jabatan'] ?? 'Wakil Bupati Barru';
        $wakilBupatiFoto = !empty($profil->settings['wakil_bupati_foto']) ? asset('storage/' . ltrim($profil->settings['wakil_bupati_foto'], '/')) : asset('images/wakil-bupati-barru.png');
        $namaCamatHome = $profil->nama_camat ?? 'ANDI SANDY MULAPUTRA, S.E., M.M.';
        $namaCamatHomeHtml = preg_replace('/,\s+((?:[A-Za-z]+\.)+(?:\s*,\s*(?:[A-Za-z]+\.)+)*)$/', ', <span class="whitespace-nowrap">$1</span>', e($namaCamatHome));
    @endphp
    <section class="space-y-6">
        <div data-aos="fade-down" data-aos-duration="700">
            <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mb-1">PROFIL KECAMATAN</div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Sambutan Kecamatan Mallusetasi
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <!-- Card Kiri: Sambutan Pak Camat -->
            <div class="lg:col-span-7 bg-white border border-slate-200 rounded-2xl sm:rounded-3xl p-5 sm:p-7 shadow-xs flex flex-col sm:flex-row gap-5 sm:gap-6 items-center" data-aos="fade-up" data-aos-duration="800">
                <!-- Foto Avatar Camat -->
                <div class="flex justify-center shrink-0 camat-flip-perspective" data-aos="zoom-in" data-aos-duration="700" data-aos-delay="150">
                    <div class="rounded-3xl camat-jedag-jedug">
                        <div class="w-60 sm:w-56 h-64 sm:h-[272px] camat-flip-card">
                            <!-- Sisi Depan -->
                            <div class="camat-flip-face rounded-3xl bg-[#D6E6F9] overflow-hidden shadow-sm flex items-center justify-center">
                                @if(isset($profil) && $profil->foto_camat_url)
                                    <img src="{{ $profil->foto_camat_url }}" alt="{{ $namaCamatHome }}" class="w-full h-full object-cover object-top">
                                @else
                                    <img src="{{ asset('images/anonymous-avatar.png') }}" alt="Camat Mallusetasi" class="w-full h-full object-cover">
                                @endif
                                <div class="absolute bottom-2 left-2 right-2 bg-[#0B2247]/90 text-white px-2 py-2 rounded-2xl backdrop-blur-xs text-center">
                                    <div class="font-bold text-[9.5px] sm:text-[10px] leading-snug tracking-tight whitespace-nowrap overflow-hidden text-ellipsis">{{ $namaCamatHome }}</div>
                                    <div class="text-[9.5px] text-slate-300 mt-0.5">Camat Mallusetasi</div>
                                </div>
                            </div>
                            <!-- Sisi Belakang -->
                            <div class="camat-flip-face camat-flip-face-back rounded-3xl bg-[#D6E6F9] overflow-hidden shadow-sm flex items-center justify-center" aria-hidden="true">
                                @if(isset($profil) && $profil->foto_camat_url)
                                    <img src="{{ $profil->foto_camat_url }}" alt="{{ $namaCamatHome }}" class="w-full h-full object-cover object-top">
                                @else
                                    <img src="{{ asset('images/anonymous-avatar.png') }}" alt="Camat Mallusetasi" class="w-full h-full object-cover">
                                @endif
                                <div class="absolute bottom-2 left-2 right-2 bg-[#0B2247]/90 text-white px-2 py-2 rounded-2xl backdrop-blur-xs text-center">
                                    <div class="font-bold text-[9.5px] sm:text-[10px] leading-snug tracking-tight whitespace-nowrap overflow-hidden text-ellipsis">{{ $namaCamatHome }}</div>
                                    <div class="text-[9.5px] text-slate-300 mt-0.5">Camat Mallusetasi</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sambutan & Visi -->
                <div class="space-y-3 min-w-0 flex-1" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
                    <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest">SAMBUTAN CAMAT MALLUSETASI</div>
                    <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-snug">
                        Bersama Membangun Pelayanan yang Lebih Baik
                    </h3>
                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed italic text-justify">
                        "{{ $profil->sambutan_camat ?? 'Kecamatan Mallusetasi terus berbenah menghadirkan pelayanan publik yang cepat, transparan, dan inklusif. Melalui platform digital ini, kami berharap warga dapat mengakses informasi dan layanan administrasi dengan mudah dari mana saja.' }}"
                    </p>
                </div>
            </div>

            <!-- Card Baru Kanan: Bupati & Wakil Bupati Kabupaten Barru -->
            <div class="lg:col-span-5 bg-white border border-slate-200 rounded-2xl sm:rounded-3xl p-5 sm:p-6 shadow-xs flex flex-col justify-center" data-aos="fade-up" data-aos-duration="800" data-aos-delay="150">
                <div class="w-full">
                    <!-- Foto Bupati & Wakil Bupati Berdampingan -->
                    <div class="grid grid-cols-2 gap-3 sm:gap-4 items-end justify-items-center">
                        <div class="w-full max-w-[185px] aspect-[4/5] rounded-2xl bg-[#D6E6F9] overflow-hidden shadow-sm">
                            <img src="{{ $bupatiFoto }}" alt="{{ $bupatiNama }}" class="w-full h-full object-cover object-top">
                        </div>
                        <div class="w-full max-w-[185px] aspect-[4/5] rounded-2xl bg-[#D6E6F9] overflow-hidden shadow-sm">
                            <img src="{{ $wakilBupatiFoto }}" alt="{{ $wakilBupatiNama }}" class="w-full h-full object-cover object-top">
                        </div>
                    </div>

                    <!-- Keterangan Nama & Jabatan di Bawah Foto -->
                    <div class="mt-3 grid grid-cols-2 gap-2 sm:gap-3 bg-[#0B2247] text-white rounded-2xl px-2.5 py-2.5 sm:px-4 sm:py-3 divide-x divide-white/15 text-center shadow-sm">
                        <div class="pr-1.5 sm:pr-2 flex flex-col justify-center min-w-0">
                            <h3 class="font-extrabold text-[10.5px] sm:text-xs leading-snug tracking-tight break-words">
                                {{ $bupatiNama }}
                            </h3>
                            <p class="text-[9.5px] sm:text-[10.5px] font-semibold text-sky-300 mt-0.5">
                                {{ $bupatiJabatan }}
                            </p>
                        </div>
                        <div class="pl-1.5 sm:pl-2 flex flex-col justify-center min-w-0">
                            <h3 class="font-extrabold text-[10.5px] sm:text-xs leading-snug tracking-tight break-words">
                                {{ $wakilBupatiNama }}
                            </h3>
                            <p class="text-[9.5px] sm:text-[10.5px] font-semibold text-sky-300 mt-0.5">
                                {{ $wakilBupatiJabatan }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- 3. BERITA TERBARU                          -->
    <!-- ========================================== -->
    <section class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4" data-aos="fade-down" data-aos-duration="700">
            <div>
                <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mb-1">KABAR TERKINI</div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Berita Terbaru
                </h2>
            </div>
            <div>
                <a href="{{ route('news.index') }}" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs shadow-sm transition-all inline-flex items-center gap-1.5">
                    <span>Lihat Semua Berita</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>

        @php
            $newsRatioClass = \App\Models\Profile::newsImageRatioClass();
        @endphp
        <!-- Grid 3 Berita Sesuai Mockup -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @if(isset($beritaTerbaru) && $beritaTerbaru->isNotEmpty())
                @foreach($beritaTerbaru as $index => $b)
                    <article class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                        <div>
                            <div class="{{ $newsRatioClass }} bg-slate-200 overflow-hidden relative">
                                <img src="{{ $b->gambar_url }}" alt="{{ $b->judul }}" class="w-full h-full object-cover">
                            </div>
                            <div class="p-6 space-y-3">
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700">
                                        {{ $b->kategori }}
                                    </span>
                                    <span class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">{{ $b->sumber ?? 'BERITA KECAMATAN' }}</span>
                                </div>
                                <h3 class="font-extrabold text-slate-900 text-base leading-snug hover:text-blue-600 transition-colors">
                                    <a href="{{ route('news.show', $b->slug) }}">{{ $b->judul }}</a>
                                </h3>
                                @php
                                    $cardExcerptSource = trim(preg_replace('/\s+/', ' ', strip_tags($b->isi ?: $b->ringkasan)));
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
                                    <span>{{ ($b->tanggal_kegiatan ?? $b->tanggal_terbit ?? $b->created_at)?->translatedFormat('d M Y') }}</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="fa-regular fa-eye text-xs" aria-hidden="true"></i>
                                    <span>{{ number_format((int) ($b->views ?? 0), 0, ',', '.') }} kali dilihat</span>
                                </span>
                            </div>
                            <a href="{{ route('news.show', $b->slug) }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1">
                                Baca Selengkapnya &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            @else
                <!-- Berita 1 Fallback -->
                <article class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between" data-aos="fade-up" data-aos-delay="100">
                    <div>
                        <div class="h-48 bg-slate-200 overflow-hidden relative">
                            <img src="https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&w=600&q=80" alt="Pelayanan Publik" class="w-full h-full object-cover">
                        </div>
                        <div class="p-6 space-y-3">
                            <span class="inline-block px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700">
                                PELAYANAN
                            </span>
                            <h3 class="font-extrabold text-slate-900 text-base leading-snug hover:text-blue-600 transition-colors">
                                <a href="{{ route('news.show', 'kegiatan-pelayanan-publik') }}">Pelayanan Administrasi untuk Masyarakat</a>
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

                <!-- Berita 2 Fallback -->
                <article class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between" data-aos="fade-up" data-aos-delay="200">
                    <div>
                        <div class="h-48 bg-slate-200 overflow-hidden relative">
                            <img src="https://images.unsplash.com/photo-1577495508048-b635879837f1?auto=format&fit=crop&w=600&q=80" alt="Koordinasi Pemerintahan" class="w-full h-full object-cover">
                        </div>
                        <div class="p-6 space-y-3">
                            <span class="inline-block px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700">
                                PEMERINTAHAN
                            </span>
                            <h3 class="font-extrabold text-slate-900 text-base leading-snug hover:text-blue-600 transition-colors">
                                <a href="{{ route('news.show', 'koordinasi-pemerintahan') }}">Kegiatan dan Koordinasi di Wilayah Kecamatan</a>
                            </h3>
                            <p class="text-slate-500 text-xs leading-relaxed line-clamp-3">
                                Informasi rapat koordinasi dan kolaborasi antar perangkat pemerintahan wilayah.
                            </p>
                        </div>
                    </div>
                    <div class="p-6 pt-0">
                        <a href="{{ route('news.show', 'koordinasi-pemerintahan') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1">
                            Baca Selengkapnya &rarr;
                        </a>
                    </div>
                </article>

                <!-- Berita 3 Fallback -->
                <article class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between" data-aos="fade-up" data-aos-delay="300">
                    <div>
                        <div class="h-48 bg-slate-200 overflow-hidden relative">
                            <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=600&q=80" alt="Informasi dan Pengumuman" class="w-full h-full object-cover">
                        </div>
                        <div class="p-6 space-y-3">
                            <span class="inline-block px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700">
                                MASYARAKAT
                            </span>
                            <h3 class="font-extrabold text-slate-900 text-base leading-snug hover:text-blue-600 transition-colors">
                                <a href="{{ route('news.show', 'kegiatan-pelayanan-publik') }}">Informasi dan Pengumuman Kecamatan</a>
                            </h3>
                            <p class="text-slate-500 text-xs leading-relaxed line-clamp-3">
                                Rangkuman pengumuman, jadwal kegiatan, serta informasi pelayanan untuk warga.
                            </p>
                        </div>
                    </div>
                    <div class="p-6 pt-0">
                        <a href="{{ route('news.show', 'kegiatan-pelayanan-publik') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1">
                            Baca Selengkapnya &rarr;
                        </a>
                    </div>
                </article>
            @endif
        </div>
    </section>

    <!-- ========================================== -->
    <!-- 4. SEMUA LAYANAN, LEBIH MUDAH              -->
    <!-- ========================================== -->
    <section class="space-y-6">
        <div data-aos="fade-down" data-aos-duration="700">
            <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mb-1">LAYANAN DIGITAL KECAMATAN</div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Semua Layanan, Lebih Mudah
            </h2>
            <p class="text-slate-500 text-sm mt-1">
                Akses berbagai kebutuhan layanan masyarakat secara cepat, terintegrasi, dan praktis.
            </p>
        </div>

        <!-- Banner Layanan Resmi -->
        <div class="bg-[#0B2247] rounded-2xl sm:rounded-3xl p-6 sm:p-10 text-white flex flex-col md:flex-row justify-between items-start md:items-center gap-6 shadow-xl" data-aos="fade-up" data-aos-duration="800">
            <div class="space-y-2">
                <div class="text-[11px] font-bold tracking-widest text-slate-300 uppercase">PORTAL PELAYANAN RESMI</div>
                <h3 class="text-xl sm:text-3xl font-extrabold text-white tracking-tight">
                    Urus kebutuhan administrasi tanpa ribet.
                </h3>
                <p class="text-slate-300 text-xs sm:text-sm max-w-xl">
                    Akses informasi persyaratan, pengajuan, dan status surat secara online.
                </p>
            </div>
            <div class="w-full md:w-auto">
                <a href="{{ route('services.index') }}" class="w-full md:w-auto px-6 py-3.5 rounded-xl bg-white text-[#0B2247] font-bold text-sm shadow-md hover:bg-slate-100 transition-all inline-flex items-center justify-center gap-2 text-center">
                    <span>Mulai Layanan</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>

        <!-- 6 Grid Layanan Sesuai Mockup -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @if(isset($layananList) && $layananList->isNotEmpty())
                @foreach($layananList as $idx => $l)
                    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs flex flex-col justify-between hover:border-blue-300 transition-all" data-aos="zoom-in-up" data-aos-delay="{{ ($idx + 1) * 80 }}">
                        <div class="space-y-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                                <i class="{{ $l->ikon }}"></i>
                            </div>
                            <h4 class="font-extrabold text-slate-900 text-base">{{ $l->nama_layanan }}</h4>
                            <p class="text-slate-500 text-xs leading-relaxed">
                                {{ $l->deskripsi }}
                            </p>
                        </div>
                        <div class="pt-5">
                            <a href="{{ $l->tautan ?? route('services.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1">
                                Buka Layanan &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            @else
                <!-- Layanan 1: Administrasi -->
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs flex flex-col justify-between hover:border-blue-300 transition-all" data-aos="zoom-in-up" data-aos-delay="100">
                    <div class="space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                            <i class="fa-regular fa-folder-open"></i>
                        </div>
                        <h4 class="font-extrabold text-slate-900 text-base">Administrasi</h4>
                        <p class="text-slate-500 text-xs leading-relaxed">
                            Surat rekomendasi, perizinan fasilitas, dan pengantar resmi kecamatan.
                        </p>
                    </div>
                    <div class="pt-5">
                        <a href="{{ route('services.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1">
                            Buka Layanan &rarr;
                        </a>
                    </div>
                </div>

                <!-- Layanan 2: Jadwal Pelayanan -->
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs flex flex-col justify-between hover:border-blue-300 transition-all" data-aos="zoom-in-up" data-aos-delay="150">
                    <div class="space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                        <h4 class="font-extrabold text-slate-900 text-base">Jadwal Pelayanan</h4>
                        <p class="text-slate-500 text-xs leading-relaxed">
                            Jam operasional kantor kecamatan dan unit loket pelayanan warga.
                        </p>
                    </div>
                    <div class="pt-5">
                        <a href="#jadwal" class="text-xs font-bold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1">
                            Buka Layanan &rarr;
                        </a>
                    </div>
                </div>

                <!-- Layanan 3: Pariwisata -->
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs flex flex-col justify-between hover:border-blue-300 transition-all" data-aos="zoom-in-up" data-aos-delay="200">
                    <div class="space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                            <i class="fa-solid fa-mountain-sun"></i>
                        </div>
                        <h4 class="font-extrabold text-slate-900 text-base">Pariwisata</h4>
                        <p class="text-slate-500 text-xs leading-relaxed">
                            Jelajahi destinasi wisata alam, pantai, budaya, dan potensi unggulan Kecamatan Mallusetasi.
                        </p>
                    </div>
                    <div class="pt-5">
                        <a href="{{ route('tourism.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1">
                            Buka Layanan &rarr;
                        </a>
                    </div>
                </div>

                <!-- Layanan 4: Pengaduan Warga -->
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs flex flex-col justify-between hover:border-blue-300 transition-all" data-aos="zoom-in-up" data-aos-delay="250">
                    <div class="space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg">
                            <i class="fa-solid fa-bullhorn"></i>
                        </div>
                        <h4 class="font-extrabold text-slate-900 text-base">Pengaduan Warga</h4>
                        <p class="text-slate-500 text-xs leading-relaxed">
                            Saluran penyampaian aspirasi dan aduan fasilitas umum secara langsung.
                        </p>
                    </div>
                    <div class="pt-5">
                        <a href="{{ route('complaints.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1">
                            Buka Layanan &rarr;
                        </a>
                    </div>
                </div>

                <!-- Layanan 5: Warta & Agenda -->
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs flex flex-col justify-between hover:border-blue-300 transition-all" data-aos="zoom-in-up" data-aos-delay="300">
                    <div class="space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg">
                            <i class="fa-regular fa-newspaper"></i>
                        </div>
                        <h4 class="font-extrabold text-slate-900 text-base">Warta & Agenda</h4>
                        <p class="text-slate-500 text-xs leading-relaxed">
                            Publikasi kegiatan resmi, agenda kerja pimpinan, dan liputan daerah.
                        </p>
                    </div>
                    <div class="pt-5">
                        <a href="{{ route('news.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1">
                            Buka Layanan &rarr;
                        </a>
                    </div>
                </div>

                <!-- Layanan 6: Informasi Publik -->
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs flex flex-col justify-between hover:border-blue-300 transition-all" data-aos="zoom-in-up" data-aos-delay="350">
                    <div class="space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg">
                            <i class="fa-solid fa-circle-info"></i>
                        </div>
                        <h4 class="font-extrabold text-slate-900 text-base">Informasi Publik</h4>
                        <p class="text-slate-500 text-xs leading-relaxed">
                            Transparansi keterbukaan informasi dan pengumuman resmi pemerintah.
                        </p>
                    </div>
                    <div class="pt-5">
                        <a href="{{ route('profile') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1">
                            Buka Layanan &rarr;
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- ========================================== -->
    <!-- 5. ADA PERTANYAAN? KAMI SIAP MEMBANTU.    -->
    <!-- ========================================== -->
    <section id="kontak" class="space-y-6">
        <div data-aos="fade-down" data-aos-duration="700">
            <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mb-1">HUBUNGI KAMI</div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Ada Pertanyaan? Kami Siap Membantu.
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            
            <!-- Kolom Kiri: Kantor Info (Deep Navy Dinamis) -->
            <div class="lg:col-span-5 bg-[#0B2247] text-white rounded-2xl sm:rounded-3xl p-6 sm:p-10 flex flex-col justify-between shadow-xl" data-aos="fade-right" data-aos-duration="800" data-aos-delay="100">
                <div>
                    <h3 class="text-xl font-extrabold text-white tracking-tight @if(!empty($profil->office_tagline)) mb-2 @else mb-6 sm:mb-8 @endif">
                        {{ $profil->nama_kantor }}
                    </h3>
                    @if(!empty($profil->office_tagline))
                        <p class="text-slate-300 text-xs leading-relaxed mb-6 sm:mb-8">
                            {{ $profil->office_tagline }}
                        </p>
                    @endif

                    <div class="space-y-5 sm:space-y-6">
                        <!-- Alamat -->
                        <div class="flex items-start gap-3.5 sm:gap-4">
                            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white/10 text-sky-400 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-location-dot text-sm"></i>
                            </div>
                            <div class="text-xs">
                                <div class="text-slate-400 font-bold uppercase tracking-wider mb-0.5">Alamat Kantor</div>
                                <div class="text-slate-200 leading-relaxed">{{ $profil->alamat_kantor }}</div>
                            </div>
                        </div>

                        <!-- Telepon -->
                        <div class="flex items-start gap-3.5 sm:gap-4">
                            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white/10 text-sky-400 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-phone text-sm"></i>
                            </div>
                            <div class="text-xs">
                                <div class="text-slate-400 font-bold uppercase tracking-wider mb-0.5">Telepon / WhatsApp</div>
                                <div class="text-slate-200">{{ $profil->telepon_kantor }}</div>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-start gap-3.5 sm:gap-4">
                            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white/10 text-sky-400 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-envelope text-sm"></i>
                            </div>
                            <div class="text-xs">
                                <div class="text-slate-400 font-bold uppercase tracking-wider mb-0.5">Email Narahubung</div>
                                <div class="text-slate-200">
                                    <a href="mailto:{{ $profil->email_kantor }}" class="hover:text-sky-300 transition-colors">{{ $profil->email_kantor }}</a>
                                </div>
                            </div>
                        </div>

                        <!-- Jam Layanan -->
                        <div class="flex items-start gap-3.5 sm:gap-4">
                            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white/10 text-sky-400 flex items-center justify-center shrink-0">
                                <i class="fa-regular fa-clock text-sm"></i>
                            </div>
                            <div class="text-xs">
                                <div class="text-slate-400 font-bold uppercase tracking-wider mb-0.5">Jam Layanan Loket</div>
                                <div class="text-slate-200 leading-relaxed">
                                    Senin – Kamis: {{ $jadwal['senin_kamis']['buka'] ?? '08:00' }} – {{ $jadwal['senin_kamis']['tutup'] ?? '16:00' }} WITA<br>
                                    Jumat: {{ $jadwal['jumat']['buka'] ?? '08:00' }} – {{ $jadwal['jumat']['tutup'] ?? '15:30' }} WITA
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Form Kirim Pesan (Terhubung ke Email Resmi) -->
            <div class="lg:col-span-7 bg-white border border-slate-200 rounded-2xl sm:rounded-3xl p-6 sm:p-10 shadow-xs flex flex-col justify-center" 
                 data-aos="fade-left" 
                 data-aos-duration="800" 
                 data-aos-delay="150" 
                 x-data="{ isSending: false }">
                <h3 class="text-xl font-extrabold text-slate-900 tracking-tight mb-1">
                    Kirim Pesan
                </h3>
                <p class="text-slate-500 text-xs mb-6">
                    Sampaikan masukan, pertanyaan, atau permohonan informasi kepada kami. Pesan akan langsung terkirim ke email resmi: <strong class="text-slate-700 font-bold">{{ $profil->email_kantor ?: 'kecmaltas@gmail.com' }}</strong>.
                </p>

                @if($errors->any())
                    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold mb-5 space-y-1">
                        <div class="font-bold flex items-center gap-1.5 text-rose-900">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>Mohon lengkapi formulir dengan benar:</span>
                        </div>
                        <ul class="list-disc list-inside text-[11px] pl-2 text-rose-700">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form 
                    action="{{ route('contact.send') }}" 
                    method="POST" 
                    @submit="isSending = true" 
                    data-loading 
                    data-loading-title="Mengirim Pesan ke Email Kecamatan..." 
                    data-loading-message="Pesan Anda sedang dikirimkan langsung ke email resmi Kantor Kecamatan Mallusetasi ({{ $profil->email_kantor ?:
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    'kecmaltas@gmail.com' }}). Mohon tunggu sejenak..." 
                    class="space-y-4"
                >
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="contact_name" class="block text-xs font-semibold text-slate-800 mb-1.5">
                                Nama Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="contact_name" 
                                name="name"
                                value="{{ old('name') }}"
                                required
                                placeholder="Tuliskan nama lengkap Anda" 
                                class="w-full px-4 py-3 text-sm text-slate-800 bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                            >
                        </div>
                        <div>
                            <label for="contact_email" class="block text-xs font-semibold text-slate-800 mb-1.5">
                                Alamat Email Anda <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="email" 
                                id="contact_email" 
                                name="email"
                                value="{{ old('email') }}"
                                required
                                placeholder="nama@email.com" 
                                class="w-full px-4 py-3 text-sm text-slate-800 bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="contact_topic" class="block text-xs font-semibold text-slate-800 mb-1.5">
                            Topik Pesan <span class="text-rose-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="contact_topic" 
                            name="topic"
                            value="{{ old('topic') }}"
                            required
                            placeholder="Contoh: Permohonan Informasi Pelayanan Rekomendasi Nikah" 
                            class="w-full px-4 py-3 text-sm text-slate-800 bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                        >
                    </div>

                    <div>
                        <label for="contact_message" class="block text-xs font-semibold text-slate-800 mb-1.5">
                            Pesan Anda <span class="text-rose-500">*</span>
                        </label>
                        <textarea 
                            id="contact_message" 
                            name="message"
                            rows="4" 
                            required
                            placeholder="Tuliskan masukan, pertanyaan, atau permohonan informasi Anda secara lengkap..." 
                            class="w-full px-4 py-3 text-sm text-slate-800 bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400 leading-relaxed"
                        >{{ old('message') }}</textarea>
                    </div>

                    @include('partials.turnstile')

                    <div class="pt-2 flex justify-end">
                        <button 
                            type="submit" 
                            :disabled="isSending"
                            class="w-full sm:w-auto px-7 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/20 transition-all inline-flex items-center justify-center gap-2 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed"
                        >
                            <span x-show="!isSending" class="inline-flex items-center gap-2">
                                <span>Kirim Pesan Sekarang</span>
                                <i class="fa-solid fa-paper-plane text-xs"></i>
                            </span>
                            <span x-show="isSending" x-cloak class="inline-flex items-center gap-2">
                                <i class="fa-solid fa-spinner fa-spin text-xs"></i>
                                <span>Mengirim ke Email...</span>
                            </span>
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </section>

</div>
@endsection
