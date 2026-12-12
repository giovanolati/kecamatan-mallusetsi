@extends('layouts.public')

@section('title', 'Profil Kecamatan Mallusetasi - Gambaran Wilayah & Pelayanan')
@section('meta_description', 'Profil resmi Kecamatan Mallusetasi meliputi sambutan Camat, struktur organisasi, visi dan misi, sejarah wilayah, statistik demografi penduduk, serta daftar 3 kelurahan dan 5 desa.')
@section('meta_keywords', 'Profil Kecamatan Mallusetasi, Demografi Mallusetasi, Sejarah Kecamatan Mallusetasi, Camat Mallusetasi, Kelurahan Palanro, Mallawa, Bojo Baru, Desa Cilellang, Nepo, Bojo, Kupa, Manuba')
@section('markdown_url', route('seo.md.profile'))

@push('structured_data')
@php
    $placeContains = collect($desaKelurahan ?? [])->map(fn($v) => [
        '@type' => 'AdministrativeArea',
        'name' => $v->nama ?? '',
    ])->values()->all();

    $profilePageSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'AboutPage',
        'url' => route('profile'),
        'name' => 'Profil Kecamatan Mallusetasi - Gambaran Wilayah & Pelayanan',
        'description' => 'Gambaran umum pemerintahan, visi misi, sejarah, statistik kependudukan, dan pembagian 8 wilayah kelurahan serta desa di Kecamatan Mallusetasi, Kabupaten Barru.',
        'inLanguage' => 'id-ID',
        'isPartOf' => ['@id' => url('/#website')],
        'mainEntity' => [
            '@type' => 'AdministrativeArea',
            'name' => 'Kecamatan Mallusetasi, Kabupaten Barru',
            'containsPlace' => $placeContains,
        ],
    ];

    $profileFaqEntities = collect($faqs ?? [])->map(fn($f) => [
        '@type' => 'Question',
        'name' => $f->pertanyaan,
        'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => trim(strip_tags((string) $f->jawaban)),
        ],
    ])->values()->all();

    $profileBreadcrumb = app(\App\Services\SeoContentService::class)->breadcrumbSchema([
        ['name' => 'Beranda', 'url' => route('home')],
        ['name' => 'Profil Wilayah', 'url' => route('profile')],
    ]);
@endphp
<script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($profilePageSchema) !!}</script>
@if(!empty($profileFaqEntities))
@php
    $profileFaqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $profileFaqEntities,
    ];
@endphp
<script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($profileFaqSchema) !!}</script>
@endif
<script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($profileBreadcrumb) !!}</script>
@endpush

@section('content')

<!-- ========================================== -->
<!-- 1. HERO SECTION (FOTO KANTOR KECAMATAN DI BELAKANG CARD) -->
<!-- ========================================== -->
@php
    $heroBg = ($profil->hero_slides_data[0]['image_url'] ?? null) 
        ?: asset('images/hero/kantor-camat.jpg');
    $kelCount = (isset($desaKelurahan) && $desaKelurahan->isNotEmpty())
        ? $desaKelurahan->where('status_administratif', 'Kelurahan')->count()
        : 3;
    $desCount = (isset($desaKelurahan) && $desaKelurahan->isNotEmpty())
        ? $desaKelurahan->where('status_administratif', 'Desa')->count()
        : 5;
    $wilayahCount = (isset($desaKelurahan) && $desaKelurahan->isNotEmpty())
        ? $desaKelurahan->count()
        : 8;
    $maleCount = (int) ($profil->jumlah_laki_laki ?? 14123);
    $femaleCount = (int) ($profil->jumlah_perempuan ?? 14362);
    $genderSum = $maleCount + $femaleCount;
    $malePct = $genderSum > 0 ? number_format(($maleCount / $genderSum) * 100, 1, ',', '.') : '49,6';
    $femalePct = $genderSum > 0 ? number_format(($femaleCount / $genderSum) * 100, 1, ',', '.') : '50,4';
@endphp

<section class="relative w-full overflow-hidden bg-[#030D1B] pt-10 sm:pt-14 lg:pt-16 pb-16 sm:pb-20 lg:pb-24">
    <!-- Foto Kantor Kecamatan di Belakang Card (Full Width Background Sesuai Beranda) -->
    <div 
        class="absolute inset-0 z-0 bg-cover bg-center pointer-events-none transform scale-105 transition-transform duration-1000"
        style="background-image: url('{{ $heroBg }}');"
    ></div>

    <!-- Gradient Vignette Sesuai Hero Beranda (Transparan Elegan agar Foto Terlihat Alami) -->
    <div class="absolute inset-0 z-0 bg-gradient-to-r from-[#030D1B]/85 via-[#071D3E]/55 to-[#030D1B]/80 pointer-events-none"></div>
    <div class="absolute inset-0 z-0 bg-gradient-to-b from-[#030D1B]/50 via-transparent to-transparent pointer-events-none"></div>

    <!-- Container Utama: Card Full Glassmorphism di Atas Foto Kantor Kecamatan -->
    <div class="relative z-20 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div 
            class="backdrop-blur-2xl bg-white/[0.08] hover:bg-white/[0.11] border border-white/25 rounded-3xl sm:rounded-[32px] p-6 sm:p-10 lg:p-12 text-white shadow-2xl relative overflow-hidden transition-all duration-500"
            data-aos="fade-down" 
            data-aos-duration="800"
        >
            <!-- Glare Sheen Line Atas (Ciri Khas Glassmorphism Beranda) -->
            <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-white/40 to-transparent z-10 pointer-events-none"></div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
                <!-- Kolom Teks Utama -->
                <div class="lg:col-span-7 space-y-4">
                    <!-- Breadcrumbs Glass Badge -->
                    <div>
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-[11px] font-bold text-sky-300 shadow-xs">
                            <a href="{{ route('home') }}" class="hover:text-white transition-colors flex items-center gap-1.5">
                                <i class="fa-solid fa-house text-[10px]"></i>
                                <span>BERANDA</span>
                            </a>
                            <span class="text-white/40">/</span>
                            <span class="text-sky-300 font-extrabold tracking-wider">PROFIL</span>
                        </div>
                    </div>

                    <!-- Headline -->
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-[1.15] drop-shadow-md">
                        Profil Kecamatan<br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-white via-sky-200 to-sky-300">Mallusetasi</span>
                    </h1>

                    <!-- Deskripsi Subjudul -->
                    <p class="text-slate-200 text-sm sm:text-base leading-relaxed max-w-xl font-normal drop-shadow-sm">
                        Mengenal lebih dekat potensi, wilayah, struktur pemerintahan, dan visi pelayanan Kecamatan Mallusetasi.
                    </p>
                </div>

                <!-- Kolom Kanan: Quick Metric Highlights (Glassmorphism Widgets) -->
                <div class="lg:col-span-5 grid grid-cols-2 gap-3" data-aos="zoom-in" data-aos-delay="200">
                    <!-- Widget 1: Luas Wilayah -->
                    <div class="p-4 rounded-2xl bg-white/[0.08] hover:bg-white/[0.12] border border-white/15 backdrop-blur-xl shadow-lg transition-all space-y-1">
                        <div class="flex items-center justify-between text-sky-300 text-xs">
                            <span class="font-bold uppercase tracking-wider text-[10px] text-slate-300">Luas Wilayah</span>
                            <i class="fa-solid fa-chart-area text-xs"></i>
                        </div>
                        <div class="text-xl font-black text-white">{{ number_format($profil->luas_wilayah ?? 216.35, 2, ',', '.') }} <span class="text-xs font-semibold text-slate-300">km²</span></div>
                        <div class="text-[10px] text-slate-300">Wilayah Pesisir & Perbukitan</div>
                    </div>

                    <!-- Widget 2: Estimasi Penduduk -->
                    <div class="p-4 rounded-2xl bg-white/[0.08] hover:bg-white/[0.12] border border-white/15 backdrop-blur-xl shadow-lg transition-all space-y-1">
                        <div class="flex items-center justify-between text-emerald-300 text-xs">
                            <span class="font-bold uppercase tracking-wider text-[10px] text-slate-300">Penduduk</span>
                            <i class="fa-solid fa-users text-xs"></i>
                        </div>
                        <div class="text-xl font-black text-white">{{ number_format($totalPop ?? ($profil->total_penduduk ?? 28485), 0, ',', '.') }} <span class="text-xs font-semibold text-slate-300">Jiwa</span></div>
                        <div class="text-[10px] text-slate-300">Tersebar di {{ $wilayahCount }} Wilayah</div>
                    </div>

                    <!-- Widget 3: Ibu Kota / Pusat Pemerintahan -->
                    <div class="col-span-2 p-4 rounded-2xl bg-white/[0.08] hover:bg-white/[0.12] border border-white/15 backdrop-blur-xl shadow-lg transition-all flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-blue-500/20 border border-blue-400/30 flex items-center justify-center text-sky-300 shrink-0">
                                <i class="fa-solid fa-location-dot text-sm"></i>
                            </div>
                            <div class="text-xs min-w-0">
                                <div class="font-bold text-white truncate">Pusat Pemerintahan: Kelurahan Palanro</div>
                                <div class="text-[11px] text-slate-300 truncate">{{ $profil->alamat_kantor ?? 'Palanro, Mallusetasi, Kab. Barru' }}</div>
                            </div>
                        </div>
                        <a href="#wilayah" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-sky-200 text-xs font-bold transition-all shrink-0">
                            Lihat Wilayah &rarr;
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- TRANSISI PUDAR HALUS KE BACKGROUND TERANG  -->
    <!-- ========================================== -->
    <div class="absolute bottom-0 inset-x-0 h-32 sm:h-44 lg:h-52 bg-gradient-to-t from-[#F8FAFC] via-[#F8FAFC]/75 to-transparent pointer-events-none z-10"></div>
    <div class="absolute bottom-0 inset-x-0 h-14 sm:h-20 bg-gradient-to-t from-[#F8FAFC] to-transparent pointer-events-none z-10"></div>
</section>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-16">

    <!-- ========================================== -->
    <!-- 4. STRUKTUR ORGANISASI KECAMATAN           -->
    <!-- (SESUAI BAGAN ORGANOGRAM RESMI)            -->
    <!-- ========================================== -->
    @php
        $officialsList = $profil->officials_data ?? [];
    @endphp
    <section class="space-y-8 scroll-mt-28 sm:scroll-mt-32" id="struktur-organisasi" x-data="{ 
        viewMode: 'chart', 
        filterRole: 'all',
        infoModalOpen: false,
        selectedOfficial: null,
        officialsData: {{ Js::from($officialsList) }},
        defaultImages: {
            camat: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=500&q=80',
            sekcam: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=500&q=80',
            subag_umum: 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=500&q=80',
            subag_keuangan: 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=500&q=80',
            subag_program: 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=500&q=80',
            seksi_pemerintahan: 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=500&q=80',
            seksi_pmd: 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=500&q=80',
            seksi_trantibum: 'https://images.unsplash.com/photo-1501196354995-cbb51c65aaea?auto=format&fit=crop&w=500&q=80',
            seksi_ekbang: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=500&q=80'
        },
        getImage(key, defaultImg) {
            if (this.officialsData[key]?.photo_deleted) {
                return '{{ asset('images/anonymous-avatar.png') }}';
            }
            let img = this.officialsData[key]?.image;
            if (!img) return defaultImg || this.defaultImages[key] || '{{ asset('images/anonymous-avatar.png') }}';
            if (img.startsWith('http://') || img.startsWith('https://')) return img;
            return '{{ rtrim(asset(''), '/') }}/' + img.replace(/^\/+/, '');
        },
        getOriginalImage(key, defaultImg) {
            if (this.officialsData[key]?.photo_deleted) {
                return '{{ asset('images/anonymous-avatar.png') }}';
            }
            let orig = this.officialsData[key]?.original_image || this.officialsData[key]?.image;
            if (!orig) return defaultImg || this.defaultImages[key] || '{{ asset('images/anonymous-avatar.png') }}';
            if (orig.startsWith('http://') || orig.startsWith('https://')) return orig;
            return '{{ rtrim(asset(''), '/') }}/' + orig.replace(/^\/+/, '');
        },
        openInfo(key) {
            let off = this.officialsData[key] || null;
            if (off) {
                this.selectedOfficial = {
                    ...off,
                    displayImage: this.getImage(key, this.defaultImages[key] || '{{ asset('images/anonymous-avatar.png') }}')
                };
                this.infoModalOpen = true;
            }
        },
        closeInfo() {
            this.infoModalOpen = false;
        }
    }">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4" data-aos="fade-down" data-aos-duration="700">
            <div>
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-50 text-blue-700 font-extrabold text-xs mb-2 border border-blue-200">
                    <i class="fa-solid fa-sitemap text-xs"></i>
                    <span>BAGAN TATA KELOLA PEMERINTAHAN</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Struktur Organisasi Kecamatan Mallusetasi
                </h2>
            </div>

            <!-- View Switcher (Bagan vs Kartu) -->
            <div class="inline-flex p-1 bg-slate-100 rounded-2xl text-xs font-bold shrink-0 self-start md:self-auto">
                <button 
                    type="button" 
                    @click="viewMode = 'chart'" 
                    :class="viewMode === 'chart' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500 hover:text-slate-900'"
                    class="px-4 py-2 rounded-xl transition-all cursor-pointer flex items-center gap-2"
                >
                    <i class="fa-solid fa-diagram-project"></i>
                    <span>Bagan Alur</span>
                </button>
                <button 
                    type="button" 
                    @click="viewMode = 'grid'" 
                    :class="viewMode === 'grid' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500 hover:text-slate-900'"
                    class="px-4 py-2 rounded-xl transition-all cursor-pointer flex items-center gap-2"
                >
                    <i class="fa-solid fa-address-card"></i>
                    <span>Daftar Pejabat</span>
                </button>
            </div>
        </div>

        <!-- ======================================================= -->
        <!-- MODE 1: BAGAN ALUR STRUKTUR (ORGANOGRAM TREE VIEW)     -->
        <!-- ======================================================= -->
        <div x-show="viewMode === 'chart'" class="bg-white border border-slate-200 rounded-[32px] p-4 sm:p-8 shadow-xs overflow-x-auto w-full max-w-full block space-y-0">
            
            <!-- Petunjuk Interaktif -->
            <div class="flex items-center justify-between text-xs text-slate-500 mb-6 px-1">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-arrow-pointer"></i>
                    </span>
                    <span class="font-semibold text-slate-700">Klik kotak jabatan pada bagan di bawah untuk melihat rincian tugas pokok dan fungsi</span>
                </div>
                <div class="text-[11px] text-slate-400 hidden sm:block font-medium">
                    Susunan Organisasi & Tata Kerja (SOTK) Resmi
                </div>
            </div>

            <!-- Fixed Coordinate Organogram Canvas with SVG Vector Connections -->
            <div class="w-[960px] h-[770px] relative mx-auto select-none">
                
                <!-- SVG Vector Connector Layer: 100% Solid, Unbroken, Zero-Gap Lines -->
                <svg class="absolute inset-0 w-full h-full pointer-events-none z-0" viewBox="0 0 960 770" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- 1. Batang Pusat Vertikal (Dari bawah Camat menembus sampai ke cabang 4 Seksi) -->
                    <line x1="480" y1="172" x2="480" y2="590" stroke="#94a3b8" stroke-width="2" />

                    <!-- 2. Garis Horizontal Tingkat 2 (Dari pusat Fungsional X=240 ke pusat Sekcam X=720) -->
                    <line x1="240" y1="210" x2="720" y2="210" stroke="#94a3b8" stroke-width="2" />

                    <!-- 3. Garis Vertikal Turun ke Kartu Tingkat 2 -->
                    <line x1="240" y1="210" x2="240" y2="236" stroke="#94a3b8" stroke-width="2" />
                    <line x1="720" y1="210" x2="720" y2="236" stroke="#94a3b8" stroke-width="2" />

                    <!-- 4. Garis Vertikal Turun dari Sekcam ke Cabang 3 Sub Bagian -->
                    <line x1="720" y1="368" x2="720" y2="395" stroke="#94a3b8" stroke-width="2" />

                    <!-- 5. Garis Horizontal Cabang 3 Sub Bagian (Tepat dari Subag 1 X=575 ke Subag 3 X=865) -->
                    <line x1="575" y1="395" x2="865" y2="395" stroke="#94a3b8" stroke-width="2" />

                    <!-- 6. Garis Vertikal Turun ke Tiap-tiap Sub Bagian -->
                    <line x1="575" y1="395" x2="575" y2="415" stroke="#94a3b8" stroke-width="2" />
                    <line x1="720" y1="395" x2="720" y2="415" stroke="#94a3b8" stroke-width="2" />
                    <line x1="865" y1="395" x2="865" y2="415" stroke="#94a3b8" stroke-width="2" />

                    <!-- 7. Garis Horizontal Cabang 4 Seksi (Tepat dari Seksi 1 X=126 ke Seksi 4 X=834) -->
                    <line x1="126" y1="590" x2="834" y2="590" stroke="#94a3b8" stroke-width="2" />

                    <!-- 8. Garis Vertikal Turun ke Tiap-tiap Seksi -->
                    <line x1="126" y1="590" x2="126" y2="610" stroke="#94a3b8" stroke-width="2" />
                    <line x1="362" y1="590" x2="362" y2="610" stroke="#94a3b8" stroke-width="2" />
                    <line x1="598" y1="590" x2="598" y2="610" stroke="#94a3b8" stroke-width="2" />
                    <line x1="834" y1="590" x2="834" y2="610" stroke="#94a3b8" stroke-width="2" />
                </svg>

                <!-- ================= KARTU 1: CAMAT (PIMPINAN) ================= -->
                <div class="absolute z-10" style="left: 320px; top: 15px; width: 320px; height: 157px;">
                    <div @click="openInfo('camat')" 
                         title="Klik untuk melihat tugas & fungsi Camat"
                         class="w-full h-full bg-white border border-slate-200 rounded-2xl p-3.5 text-center shadow-xs hover:border-blue-500 hover:shadow-md transition-all flex flex-col items-center justify-center cursor-pointer group">
                        <div class="w-14 h-14 rounded-xl overflow-hidden border border-slate-200 shadow-2xs mb-1.5 bg-slate-100 shrink-0">
                            <img :src="getImage('camat', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=500&q=80')" alt="Camat" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                        </div>
                        <h6 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider leading-snug" x-text="officialsData.camat?.title || 'CAMAT KECAMATAN MALLUSETASI'">CAMAT KECAMATAN MALLUSETASI</h6>
                        <div class="text-xs font-bold text-slate-800 mt-1 pt-1 border-t border-slate-100 w-full truncate" x-text="officialsData.camat?.name || '{{ $profil->nama_camat ?? 'ANDI SANDY MULAPUTRA, S.E., M.M.' }}'">
                            {{ $profil->nama_camat ?? 'ANDI SANDY MULAPUTRA, S.E., M.M.' }}
                        </div>
                    </div>
                </div>

                <!-- ================= KARTU 2: KELOMPOK JABATAN FUNGSIONAL ================= -->
                <div class="absolute z-10" style="left: 100px; top: 236px; width: 280px; height: 132px;">
                    <div class="w-full h-full bg-white border border-slate-200 rounded-2xl p-3.5 text-center shadow-xs flex flex-col items-center justify-center">
                        <h6 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider leading-snug">
                            KELOMPOK JABATAN FUNGSIONAL
                        </h6>
                    </div>
                </div>

                <!-- ================= KARTU 3: SEKRETARIS KECAMATAN ================= -->
                <div class="absolute z-10" style="left: 580px; top: 236px; width: 280px; height: 132px;">
                    <div @click="openInfo('sekcam')" 
                         title="Klik untuk melihat tugas & fungsi Sekretaris Kecamatan"
                         class="w-full h-full bg-white border border-slate-200 rounded-2xl p-3.5 text-center shadow-xs hover:border-blue-500 hover:shadow-md transition-all flex flex-col items-center justify-center cursor-pointer group">
                        <div class="w-12 h-12 rounded-xl overflow-hidden border border-slate-200 shadow-2xs mb-1.5 bg-slate-100 shrink-0">
                            <img :src="getImage('sekcam', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=500&q=80')" alt="Sekretaris Kecamatan" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                        </div>
                        <h6 class="text-[11px] font-extrabold text-slate-900 uppercase tracking-wider leading-snug" x-text="officialsData.sekcam?.title || 'SEKRETARIS KECAMATAN'">SEKRETARIS KECAMATAN</h6>
                        <div class="text-[10px] font-bold text-slate-800 mt-1 pt-1 border-t border-slate-100 w-full truncate" x-text="officialsData.sekcam?.name || '{{ $profil->sekcam_name ?? 'SYARIFUDDIN, S.T., M.M.' }}'">
                            {{ $profil->sekcam_name ?? 'SYARIFUDDIN, S.T., M.M.' }}
                        </div>
                    </div>
                </div>

                <!-- ================= 3 SUB BAGIAN (DI BAWAH SEKRETARIS KECAMATAN) ================= -->
                <!-- Subag 1: Umum & SDM -->
                <div class="absolute z-10" style="left: 511px; top: 415px; width: 128px; height: 136px;">
                    <div @click="openInfo('subag_umum')"
                         title="Klik untuk melihat tugas & fungsi Subag Umum & SDM"
                         class="w-full h-full bg-white border border-slate-200 rounded-2xl p-2.5 text-center shadow-xs hover:border-blue-500 hover:shadow-md transition-all flex flex-col items-center justify-center cursor-pointer group">
                        <div class="w-11 h-11 rounded-xl overflow-hidden border border-slate-200 shadow-2xs mb-1 bg-slate-100 shrink-0">
                            <img :src="getImage('subag_umum', 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=500&q=80')" alt="Subag Umum" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                        </div>
                        <h6 class="text-[10px] font-extrabold text-slate-900 leading-tight" x-text="officialsData.subag_umum?.title || 'SUBAG UMUM DAN SDM'">SUBAG UMUM DAN SDM</h6>
                        <div class="text-[9.5px] font-bold text-slate-800 mt-1 pt-1 border-t border-slate-100 w-full truncate" x-text="officialsData.subag_umum?.name || 'AHMAD RIFAI, S.Sos.'">
                            AHMAD RIFAI, S.Sos.
                        </div>
                    </div>
                </div>

                <!-- Subag 2: Keuangan -->
                <div class="absolute z-10" style="left: 656px; top: 415px; width: 128px; height: 136px;">
                    <div @click="openInfo('subag_keuangan')"
                         title="Klik untuk melihat tugas & fungsi Subag Keuangan"
                         class="w-full h-full bg-white border border-slate-200 rounded-2xl p-2.5 text-center shadow-xs hover:border-blue-500 hover:shadow-md transition-all flex flex-col items-center justify-center cursor-pointer group">
                        <div class="w-11 h-11 rounded-xl overflow-hidden border border-slate-200 shadow-2xs mb-1 bg-slate-100 shrink-0">
                            <img :src="getImage('subag_keuangan', 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=500&q=80')" alt="Subag Keuangan" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                        </div>
                        <h6 class="text-[10px] font-extrabold text-slate-900 leading-tight" x-text="officialsData.subag_keuangan?.title || 'SUBAG KEUANGAN'">SUBAG KEUANGAN</h6>
                        <div class="text-[9.5px] font-bold text-slate-800 mt-1 pt-1 border-t border-slate-100 w-full truncate" x-text="officialsData.subag_keuangan?.name || 'MILDA, S.Sos.'">
                            MILDA, S.Sos.
                        </div>
                    </div>
                </div>

                <!-- Subag 3: Program -->
                <div class="absolute z-10" style="left: 801px; top: 415px; width: 128px; height: 136px;">
                    <div @click="openInfo('subag_program')"
                         title="Klik untuk melihat tugas & fungsi Subag Program"
                         class="w-full h-full bg-white border border-slate-200 rounded-2xl p-2.5 text-center shadow-xs hover:border-blue-500 hover:shadow-md transition-all flex flex-col items-center justify-center cursor-pointer group">
                        <div class="w-11 h-11 rounded-xl overflow-hidden border border-slate-200 shadow-2xs mb-1 bg-slate-100 shrink-0">
                            <img :src="getImage('subag_program', 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=500&q=80')" alt="Subag Program" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                        </div>
                        <h6 class="text-[10px] font-extrabold text-slate-900 leading-tight" x-text="officialsData.subag_program?.title || 'SUBAG PROGRAM'">SUBAG PROGRAM</h6>
                        <div class="text-[9.5px] font-bold text-slate-800 mt-1 pt-1 border-t border-slate-100 w-full truncate" x-text="officialsData.subag_program?.name || 'ABD. MALIK, S.Sos.'">
                            ABD. MALIK, S.Sos.
                        </div>
                    </div>
                </div>

                <!-- ================= 4 SEKSI TEKNIS PELAYANAN (DI BAWAH CAMAT) ================= -->
                <!-- Seksi 1: Tata Pemerintahan -->
                <div class="absolute z-10" style="left: 18px; top: 610px; width: 216px; height: 140px;">
                    <div @click="openInfo('seksi_pemerintahan')"
                         title="Klik untuk melihat tugas & fungsi Seksi Tata Pemerintahan"
                         class="w-full h-full bg-white border border-slate-200 rounded-2xl p-3.5 text-center shadow-xs hover:border-blue-500 hover:shadow-md transition-all flex flex-col items-center justify-center cursor-pointer group">
                        <div class="w-12 h-12 rounded-xl overflow-hidden border border-slate-200 shadow-2xs mb-1.5 bg-slate-100 shrink-0">
                            <img :src="getImage('seksi_pemerintahan', 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=500&q=80')" alt="Kasi Pemerintahan" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                        </div>
                        <h6 class="text-[11px] font-extrabold text-slate-900 leading-snug" x-text="officialsData.seksi_pemerintahan?.title || 'SEKSI TATA PEMERINTAHAN'">SEKSI TATA PEMERINTAHAN</h6>
                        <div class="text-[10px] font-bold text-slate-800 mt-1 pt-1 border-t border-slate-100 w-full truncate" x-text="officialsData.seksi_pemerintahan?.name || 'RAHMAWATI, S.H.'">
                            RAHMAWATI, S.H.
                        </div>
                    </div>
                </div>

                <!-- Seksi 2: Pemberdayaan Masyarakat & Desa -->
                <div class="absolute z-10" style="left: 254px; top: 610px; width: 216px; height: 140px;">
                    <div @click="openInfo('seksi_pmd')"
                         title="Klik untuk melihat tugas & fungsi Seksi Pemberdayaan Masyarakat & Desa"
                         class="w-full h-full bg-white border border-slate-200 rounded-2xl p-3.5 text-center shadow-xs hover:border-blue-500 hover:shadow-md transition-all flex flex-col items-center justify-center cursor-pointer group">
                        <div class="w-12 h-12 rounded-xl overflow-hidden border border-slate-200 shadow-2xs mb-1.5 bg-slate-100 shrink-0">
                            <img :src="getImage('seksi_pmd', 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=500&q=80')" alt="Kasi PMD" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                        </div>
                        <h6 class="text-[11px] font-extrabold text-slate-900 leading-snug" x-text="officialsData.seksi_pmd?.title || 'SEKSI PEMBERDAYAAN MASYARAKAT & DESA'">SEKSI PEMBERDAYAAN MASYARAKAT & DESA</h6>
                        <div class="text-[10px] font-bold text-slate-800 mt-1 pt-1 border-t border-slate-100 w-full truncate" x-text="officialsData.seksi_pmd?.name || 'MUHAMMAD YUNUS, S.Sos.'">
                            MUHAMMAD YUNUS, S.Sos.
                        </div>
                    </div>
                </div>

                <!-- Seksi 3: Ketentraman & Ketertiban Umum -->
                <div class="absolute z-10" style="left: 490px; top: 610px; width: 216px; height: 140px;">
                    <div @click="openInfo('seksi_trantibum')"
                         title="Klik untuk melihat tugas & fungsi Seksi Ketentraman & Ketertiban Umum"
                         class="w-full h-full bg-white border border-slate-200 rounded-2xl p-3.5 text-center shadow-xs hover:border-blue-500 hover:shadow-md transition-all flex flex-col items-center justify-center cursor-pointer group">
                        <div class="w-12 h-12 rounded-xl overflow-hidden border border-slate-200 shadow-2xs mb-1.5 bg-slate-100 shrink-0">
                            <img :src="getImage('seksi_trantibum', 'https://images.unsplash.com/photo-1501196354995-cbb51c65aaea?auto=format&fit=crop&w=500&q=80')" alt="Kasi Trantibum" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                        </div>
                        <h6 class="text-[11px] font-extrabold text-slate-900 leading-snug" x-text="officialsData.seksi_trantibum?.title || 'SEKSI KETENTRAMAN & KETERTIBAN UMUM'">SEKSI KETENTRAMAN & KETERTIBAN UMUM</h6>
                        <div class="text-[10px] font-bold text-slate-800 mt-1 pt-1 border-t border-slate-100 w-full truncate" x-text="officialsData.seksi_trantibum?.name || 'ARHAM, S.Sos.'">
                            ARHAM, S.Sos.
                        </div>
                    </div>
                </div>

                <!-- Seksi 4: Perekonomian & Pembangunan -->
                <div class="absolute z-10" style="left: 726px; top: 610px; width: 216px; height: 140px;">
                    <div @click="openInfo('seksi_ekbang')"
                         title="Klik untuk melihat tugas & fungsi Seksi Perekonomian & Pembangunan"
                         class="w-full h-full bg-white border border-slate-200 rounded-2xl p-3.5 text-center shadow-xs hover:border-blue-500 hover:shadow-md transition-all flex flex-col items-center justify-center cursor-pointer group">
                        <div class="w-12 h-12 rounded-xl overflow-hidden border border-slate-200 shadow-2xs mb-1.5 bg-slate-100 shrink-0">
                            <img :src="getImage('seksi_ekbang', 'https://images.unsplash.com/photo-1567532939604-b6b5b0db2604?auto=format&fit=crop&w=500&q=80')" alt="Kasi Ekbang" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                        </div>
                        <h6 class="text-[11px] font-extrabold text-slate-900 leading-snug" x-text="officialsData.seksi_ekbang?.title || 'SEKSI PEREKONOMIAN & PEMBANGUNAN'">SEKSI PEREKONOMIAN & PEMBANGUNAN</h6>
                        <div class="text-[10px] font-bold text-slate-800 mt-1 pt-1 border-t border-slate-100 w-full truncate" x-text="officialsData.seksi_ekbang?.name || 'SURYANI, S.Sos.'">
                            SURYANI, S.Sos.
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- ======================================================= -->
        <!-- FLOATING POP-UP: INFORMASI TUGAS & FUNGSI JABATAN      -->
        <!-- ======================================================= -->
        <template x-teleport="body">
            <div x-show="infoModalOpen" 
                 x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 @keydown.escape.window="closeInfo()"
                 @click="closeInfo()"
                 class="fixed inset-0 z-[99999] w-screen h-screen flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs overflow-y-auto"
                 style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; width: 100vw; height: 100vh; z-index: 99999;">
                
                <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-slate-200 relative overflow-hidden my-auto max-h-[90vh] flex flex-col"
                     @click.stop>
                    
                    <!-- Header Popup Informasi Jabatan -->
                    <div class="flex items-start justify-between gap-4 pb-4 border-b border-slate-100 shrink-0">
                        <div class="flex items-center gap-3.5 min-w-0 flex-1">
                            <div class="w-14 h-16 rounded-2xl overflow-hidden border border-slate-200 shadow-xs shrink-0 bg-slate-100">
                                <img :src="selectedOfficial?.displayImage || '{{ asset('images/anonymous-avatar.png') }}'" :alt="selectedOfficial?.name" class="w-full h-full object-cover">
                            </div>
                            <div class="min-w-0 flex-1 overflow-hidden">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 uppercase tracking-wider mb-1 break-words" x-text="selectedOfficial?.role"></span>
                                <h3 class="text-base sm:text-lg font-black text-slate-900 leading-tight break-words" x-text="selectedOfficial?.name"></h3>
                                <div class="text-xs font-bold text-blue-600 mt-0.5 break-words" x-text="selectedOfficial?.title"></div>
                            </div>
                        </div>
                        <button type="button" @click="closeInfo()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center transition-colors text-base font-bold shrink-0 cursor-pointer">
                            &times;
                        </button>
                    </div>

                    <!-- Body Popup: Uraian Tugas Pokok & Fungsi -->
                    <div class="py-4 space-y-4 overflow-y-auto flex-1 min-w-0 pr-1">
                        <div class="min-w-0 overflow-hidden">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5 flex items-center gap-1.5">
                                <i class="fa-solid fa-briefcase text-blue-600"></i>
                                <span>Uraian Tugas Pokok Jabatan</span>
                            </div>
                            <p class="text-xs text-slate-700 leading-relaxed font-normal bg-slate-50 p-3.5 rounded-2xl border border-slate-100 break-words whitespace-pre-line" x-text="selectedOfficial?.desc"></p>
                        </div>
                    </div>

                    <!-- Footer Popup -->
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between shrink-0">
                        <span class="text-[11px] text-slate-400 font-medium">Pemerintah Kecamatan Mallusetasi</span>
                        <button type="button" @click="closeInfo()" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs transition-colors cursor-pointer">
                            Tutup Informasi
                        </button>
                    </div>

                </div>
            </div>
        </template>

        <!-- ======================================================= -->
        <!-- MODE 2: DIREKTORI KARTU PEJABAT (PROFILE CARD GRID)    -->
        <!-- ======================================================= -->
        <div x-show="viewMode === 'grid'" class="space-y-6">
            
            <!-- Filter Kategori Pejabat -->
            <div class="flex flex-wrap gap-2 text-xs font-bold">
                <button 
                    type="button" 
                    @click="filterRole = 'all'" 
                    :class="filterRole === 'all' ? 'bg-blue-600 text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'"
                    class="px-4 py-2 rounded-xl transition-all cursor-pointer"
                >Semua Pejabat (10)</button>
                <button 
                    type="button" 
                    @click="filterRole = 'pimpinan'" 
                    :class="filterRole === 'pimpinan' ? 'bg-blue-600 text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'"
                    class="px-4 py-2 rounded-xl transition-all cursor-pointer"
                >Pimpinan Kecamatan</button>
                <button 
                    type="button" 
                    @click="filterRole = 'subag'" 
                    :class="filterRole === 'subag' ? 'bg-blue-600 text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'"
                    class="px-4 py-2 rounded-xl transition-all cursor-pointer"
                >Sub Bagian</button>
                <button 
                    type="button" 
                    @click="filterRole = 'seksi'" 
                    :class="filterRole === 'seksi' ? 'bg-blue-600 text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'"
                    class="px-4 py-2 rounded-xl transition-all cursor-pointer"
                >Kepala Seksi</button>
            </div>

            <!-- Grid Card Pejabat -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <!-- 1. Camat -->
                <div class="bg-white border-2 border-blue-600/30 rounded-3xl p-6 shadow-sm flex flex-col justify-between space-y-4 hover:shadow-md transition-all min-w-0 overflow-hidden" x-show="filterRole === 'all' || filterRole === 'pimpinan'">
                    <div class="flex items-start gap-4 min-w-0">
                        <div class="w-16 h-20 rounded-2xl overflow-hidden shadow-xs shrink-0 border border-blue-200 bg-slate-50 flex items-center justify-center">
                            <img :src="getOriginalImage('camat', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=500&q=80')" alt="Camat" class="w-full h-full object-contain">
                        </div>
                        <div class="space-y-1 min-w-0 flex-1">
                            <h4 class="text-sm font-black text-slate-900 leading-snug break-words" x-text="officialsData.camat?.name || '{{ $profil->nama_camat ?? 'ANDI SANDY MULAPUTRA, S.E., M.M.' }}'">{{ $profil->nama_camat ?? 'ANDI SANDY MULAPUTRA, S.E., M.M.' }}</h4>
                            <div class="text-[11px] font-bold text-blue-600 break-words" x-text="officialsData.camat?.title || 'Camat Mallusetasi'">Camat Mallusetasi</div>
                            <div class="text-[10px] text-slate-400 font-mono">Pemerintah Kabupaten Barru</div>
                        </div>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed pt-2 border-t border-slate-100 break-words whitespace-pre-line" x-text="officialsData.camat?.desc || 'Membantu Bupati dalam memimpin dan melaksanakan urusan pemerintahan umum yang menjadi kewenangan daerah dan tugas pembantuan yang ditugaskan kepada Pemerintah Daerah berdasarkan peraturan yang ada untuk kelancaran tugas.'">
                        Membantu Bupati dalam memimpin dan melaksanakan urusan pemerintahan umum yang menjadi kewenangan daerah dan tugas pembantuan yang ditugaskan kepada Pemerintah Daerah berdasarkan peraturan yang ada untuk kelancaran tugas.
                    </p>
                </div>

                <!-- 2. Sekretaris Kecamatan -->
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs flex flex-col justify-between space-y-4 hover:border-blue-400 transition-all min-w-0 overflow-hidden" x-show="filterRole === 'all' || filterRole === 'pimpinan'">
                    <div class="flex items-start gap-4 min-w-0">
                        <div class="w-16 h-20 rounded-2xl overflow-hidden shadow-xs shrink-0 border border-slate-200 bg-slate-50 flex items-center justify-center">
                            <img :src="getOriginalImage('sekcam', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=500&q=80')" alt="Sekcam" class="w-full h-full object-contain">
                        </div>
                        <div class="space-y-1 min-w-0 flex-1">
                            <h4 class="text-sm font-black text-slate-900 leading-snug break-words" x-text="officialsData.sekcam?.name || '{{ $profil->sekcam_name ?? 'SYARIFUDDIN, S.T., M.M.' }}'">{{ $profil->sekcam_name ?? 'SYARIFUDDIN, S.T., M.M.' }}</h4>
                            <div class="text-[11px] font-bold text-slate-700 break-words" x-text="officialsData.sekcam?.title || 'Sekretaris Kecamatan'">Sekretaris Kecamatan</div>
                            <div class="text-[10px] text-slate-400 font-mono">Koordinator Pelayanan Paten</div>
                        </div>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed pt-2 border-t border-slate-100 break-words whitespace-pre-line" x-text="officialsData.sekcam?.desc || 'Memimpin dan melaksanakan penyiapan bahan dalam rangka penyelenggaraan dan koordinasi pelaksanaan subbagian perencanaan dan kepegawaian, umum dan keuangan serta memberikan pelayanan administrasi dan fungsional kepada semua unsur dalam lingkungan Kecamatan berdasarkan pedoman yang ada untuk kelancaran tugas.'">
                        Memimpin dan melaksanakan penyiapan bahan dalam rangka penyelenggaraan dan koordinasi pelaksanaan subbagian perencanaan dan kepegawaian, umum dan keuangan serta memberikan pelayanan administrasi dan fungsional kepada semua unsur dalam lingkungan Kecamatan berdasarkan pedoman yang ada untuk kelancaran tugas.
                    </p>
                </div>

                <!-- 3. Kelompok Fungsional -->
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs flex items-center justify-center text-center min-w-0 overflow-hidden" x-show="filterRole === 'all' || filterRole === 'pimpinan'">
                    <h4 class="text-sm font-black text-slate-900 uppercase tracking-wider leading-snug break-words">
                        KELOMPOK JABATAN FUNGSIONAL
                    </h4>
                </div>

                <!-- 4. Subag Keuangan -->
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs flex flex-col justify-between space-y-4 hover:border-blue-400 transition-all min-w-0 overflow-hidden" x-show="filterRole === 'all' || filterRole === 'subag'">
                    <div class="flex items-start gap-4 min-w-0">
                        <div class="w-16 h-20 rounded-2xl overflow-hidden shadow-xs shrink-0 border border-slate-200 bg-slate-50 flex items-center justify-center">
                            <img :src="getOriginalImage('subag_keuangan', 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=500&q=80')" alt="Subag Keuangan" class="w-full h-full object-contain">
                        </div>
                        <div class="space-y-1 min-w-0 flex-1">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-purple-50 text-purple-700 uppercase">
                                Sub Bagian
                            </span>
                            <h4 class="text-sm font-black text-slate-900 leading-snug break-words" x-text="officialsData.subag_keuangan?.name || 'MILDA, S.Sos.'">MILDA, S.Sos.</h4>
                            <div class="text-[11px] font-bold text-purple-700 break-words" x-text="officialsData.subag_keuangan?.title || 'Kepala Subag Keuangan'">Kepala Subag Keuangan</div>
                            <div class="text-[10px] text-slate-400 font-mono">Penatausahaan APBD</div>
                        </div>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed pt-2 border-t border-slate-100 break-words whitespace-pre-line" x-text="officialsData.subag_keuangan?.desc || 'Memimpin dan melaksanakan administrasi keuangan atau penatausahaan keuangan meliputi pengelolaan urusan penyusunan anggaran, verifikasi, perbendaharaan, pembukuan, dan pelaporan keuangan berdasarkan peraturan yang ada untuk kelancaran tugas.'">
                        Memimpin dan melaksanakan administrasi keuangan atau penatausahaan keuangan meliputi pengelolaan urusan penyusunan anggaran, verifikasi, perbendaharaan, pembukuan, dan pelaporan keuangan berdasarkan peraturan yang ada untuk kelancaran tugas.
                    </p>
                </div>

                <!-- 5. Subag Program -->
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs flex flex-col justify-between space-y-4 hover:border-blue-400 transition-all min-w-0 overflow-hidden" x-show="filterRole === 'all' || filterRole === 'subag'">
                    <div class="flex items-start gap-4 min-w-0">
                        <div class="w-16 h-20 rounded-2xl overflow-hidden shadow-xs shrink-0 border border-slate-200 bg-slate-50 flex items-center justify-center">
                            <img :src="getOriginalImage('subag_program', 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=500&q=80')" alt="Subag Program" class="w-full h-full object-contain">
                        </div>
                        <div class="space-y-1 min-w-0 flex-1">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-cyan-50 text-cyan-700 uppercase">
                                Sub Bagian
                            </span>
                            <h4 class="text-sm font-black text-slate-900 leading-snug break-words" x-text="officialsData.subag_program?.name || 'ABD. MALIK, S.Sos.'">ABD. MALIK, S.Sos.</h4>
                            <div class="text-[11px] font-bold text-cyan-700 break-words" x-text="officialsData.subag_program?.title || 'Kepala Subag Program'">Kepala Subag Program</div>
                            <div class="text-[10px] text-slate-400 font-mono">Penyusunan Renja & Lakip</div>
                        </div>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed pt-2 border-t border-slate-100 break-words whitespace-pre-line" x-text="officialsData.subag_program?.desc || 'Memimpin dan melaksanakan penyiapan bahan, menghimpun, mengelola, dan melaksanakan administrasi urusan program, melakukan pembinaan, pengendalian, dan evaluasi pelaksanaan program dan pelaporan berdasarkan pedoman yang ada untuk kelancaran tugas.'">
                        Memimpin dan melaksanakan penyiapan bahan, menghimpun, mengelola, dan melaksanakan administrasi urusan program, melakukan pembinaan, pengendalian, dan evaluasi pelaksanaan program dan pelaporan berdasarkan pedoman yang ada untuk kelancaran tugas.
                    </p>
                </div>

                <!-- 6. Subag Umum & SDM -->
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs flex flex-col justify-between space-y-4 hover:border-blue-400 transition-all min-w-0 overflow-hidden" x-show="filterRole === 'all' || filterRole === 'subag'">
                    <div class="flex items-start gap-4 min-w-0">
                        <div class="w-16 h-20 rounded-2xl overflow-hidden shadow-xs shrink-0 border border-slate-200 bg-slate-50 flex items-center justify-center">
                            <img :src="getOriginalImage('subag_umum', 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=500&q=80')" alt="Subag Umum" class="w-full h-full object-contain">
                        </div>
                        <div class="space-y-1 min-w-0 flex-1">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 uppercase">
                                Sub Bagian
                            </span>
                            <h4 class="text-sm font-black text-slate-900 leading-snug break-words" x-text="officialsData.subag_umum?.name || 'AHMAD RIFAI, S.Sos.'">AHMAD RIFAI, S.Sos.</h4>
                            <div class="text-[11px] font-bold text-slate-700 break-words" x-text="officialsData.subag_umum?.title || 'Kepala Subag Umum & SDM'">Kepala Subag Umum & SDM</div>
                            <div class="text-[10px] text-slate-400 font-mono">Tata Kelola Surat & Kantor</div>
                        </div>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed pt-2 border-t border-slate-100 break-words whitespace-pre-line" x-text="officialsData.subag_umum?.desc || 'Memimpin dan melaksanakan penyiapan bahan, menghimpun, mengelola, dan melaksanakan administrasi urusan ketatausahaan Kecamatan meliputi pengelolaan urusan rumah tangga, surat-menyurat, kearsipan, protokol, perjalanan dinas, tata laksana, perlengkapan, kepegawaian, dan tugas umum lainnya berdasarkan pedoman yang ada untuk kelancaran tugas.'">
                        Memimpin dan melaksanakan penyiapan bahan, menghimpun, mengelola, dan melaksanakan administrasi urusan ketatausahaan Kecamatan meliputi pengelolaan urusan rumah tangga, surat-menyurat, kearsipan, protokol, perjalanan dinas, tata laksana, perlengkapan, kepegawaian, dan tugas umum lainnya berdasarkan pedoman yang ada untuk kelancaran tugas.
                    </p>
                </div>

                <!-- 7. Kasi Tata Pemerintahan -->
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs flex flex-col justify-between space-y-4 hover:border-blue-400 transition-all min-w-0 overflow-hidden" x-show="filterRole === 'all' || filterRole === 'seksi'">
                    <div class="flex items-start gap-4 min-w-0">
                        <div class="w-16 h-20 rounded-2xl overflow-hidden shadow-xs shrink-0 border border-slate-200 bg-slate-50 flex items-center justify-center">
                            <img :src="getOriginalImage('seksi_pemerintahan', 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=500&q=80')" alt="Kasi Pemerintahan" class="w-full h-full object-contain">
                        </div>
                        <div class="space-y-1 min-w-0 flex-1">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 uppercase">
                                Seksi Teknis
                            </span>
                            <h4 class="text-sm font-black text-slate-900 leading-snug break-words" x-text="officialsData.seksi_pemerintahan?.name || 'RAHMAWATI, S.H.'">RAHMAWATI, S.H.</h4>
                            <div class="text-[11px] font-bold text-blue-700 break-words" x-text="officialsData.seksi_pemerintahan?.title || 'Kasi Tata Pemerintahan'">Kasi Tata Pemerintahan</div>
                            <div class="text-[10px] text-slate-400 font-mono">Bidang Kependudukan & Administrasi Desa</div>
                        </div>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed pt-2 border-t border-slate-100 break-words whitespace-pre-line" x-text="officialsData.seksi_pemerintahan?.desc || 'Memimpin dan melaksanakan perumusan kebijakan teknis, memberikan dukungan atas penyelenggaraan urusan pemerintahan daerah, membina, mengoordinasikan, dan melaksanakan program dan kegiatan di Seksi Tata Pemerintahan berdasarkan pedoman yang berlaku untuk kelancaran tugas.'">
                        Memimpin dan melaksanakan perumusan kebijakan teknis, memberikan dukungan atas penyelenggaraan urusan pemerintahan daerah, membina, mengoordinasikan, dan melaksanakan program dan kegiatan di Seksi Tata Pemerintahan berdasarkan pedoman yang berlaku untuk kelancaran tugas.
                    </p>
                </div>

                <!-- 8. Kasi PMD -->
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs flex flex-col justify-between space-y-4 hover:border-blue-400 transition-all min-w-0 overflow-hidden" x-show="filterRole === 'all' || filterRole === 'seksi'">
                    <div class="flex items-start gap-4 min-w-0">
                        <div class="w-16 h-20 rounded-2xl overflow-hidden shadow-xs shrink-0 border border-slate-200 bg-slate-50 flex items-center justify-center">
                            <img :src="getOriginalImage('seksi_pmd', 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=500&q=80')" alt="Kasi PMD" class="w-full h-full object-contain">
                        </div>
                        <div class="space-y-1 min-w-0 flex-1">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 uppercase">
                                Seksi Teknis
                            </span>
                            <h4 class="text-sm font-black text-slate-900 leading-snug break-words" x-text="officialsData.seksi_pmd?.name || 'MUHAMMAD YUNUS, S.Sos.'">MUHAMMAD YUNUS, S.Sos.</h4>
                            <div class="text-[11px] font-bold text-emerald-700 break-words" x-text="officialsData.seksi_pmd?.title || 'Kasi Pemberdayaan Masyarakat & Desa'">Kasi Pemberdayaan Masyarakat & Desa</div>
                            <div class="text-[10px] text-slate-400 font-mono">Dana Desa & Kelembagaan</div>
                        </div>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed pt-2 border-t border-slate-100 break-words whitespace-pre-line" x-text="officialsData.seksi_pmd?.desc || 'Memimpin dan melaksanakan penyiapan bahan penyusunan kebijakan teknis, membina, mengoordinasikan, dan melaksanakan program dan kegiatan di Seksi Pemberdayaan Masyarakat dan Desa berdasarkan pedoman yang ada untuk kelancaran tugas.'">
                        Memimpin dan melaksanakan penyiapan bahan penyusunan kebijakan teknis, membina, mengoordinasikan, dan melaksanakan program dan kegiatan di Seksi Pemberdayaan Masyarakat dan Desa berdasarkan pedoman yang ada untuk kelancaran tugas.
                    </p>
                </div>

                <!-- 9. Kasi Trantibum -->
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs flex flex-col justify-between space-y-4 hover:border-blue-400 transition-all min-w-0 overflow-hidden" x-show="filterRole === 'all' || filterRole === 'seksi'">
                    <div class="flex items-start gap-4 min-w-0">
                        <div class="w-16 h-20 rounded-2xl overflow-hidden shadow-xs shrink-0 border border-slate-200 bg-slate-50 flex items-center justify-center">
                            <img :src="getOriginalImage('seksi_trantibum', 'https://images.unsplash.com/photo-1501196354995-cbb51c65aaea?auto=format&fit=crop&w=500&q=80')" alt="Kasi Trantibum" class="w-full h-full object-contain">
                        </div>
                        <div class="space-y-1 min-w-0 flex-1">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 uppercase">
                                Seksi Teknis
                            </span>
                            <h4 class="text-sm font-black text-slate-900 leading-snug break-words" x-text="officialsData.seksi_trantibum?.name || 'ARHAM, S.Sos.'">ARHAM, S.Sos.</h4>
                            <div class="text-[11px] font-bold text-amber-700 break-words" x-text="officialsData.seksi_trantibum?.title || 'Kasi Ketentraman & Ketertiban Umum'">Kasi Ketentraman & Ketertiban Umum</div>
                            <div class="text-[10px] text-slate-400 font-mono">Trantibum & Linmas</div>
                        </div>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed pt-2 border-t border-slate-100 break-words whitespace-pre-line" x-text="officialsData.seksi_trantibum?.desc || 'Memimpin dan melaksanakan penyiapan bahan penyusunan kebijakan teknis, membina, mengoordinasikan, dan melaksanakan program dan kegiatan di Seksi Ketenteraman dan Ketertiban.'">
                        Memimpin dan melaksanakan penyiapan bahan penyusunan kebijakan teknis, membina, mengoordinasikan, dan melaksanakan program dan kegiatan di Seksi Ketenteraman dan Ketertiban.
                    </p>
                </div>

                <!-- 10. Kasi Ekbang -->
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-xs flex flex-col justify-between space-y-4 hover:border-blue-400 transition-all min-w-0 overflow-hidden" x-show="filterRole === 'all' || filterRole === 'seksi'">
                    <div class="flex items-start gap-4 min-w-0">
                        <div class="w-16 h-20 rounded-2xl overflow-hidden shadow-xs shrink-0 border border-slate-200 bg-slate-50 flex items-center justify-center">
                            <img :src="getOriginalImage('seksi_ekbang', 'https://images.unsplash.com/photo-1567532939604-b6b5b0db2604?auto=format&fit=crop&w=500&q=80')" alt="Kasi Ekbang" class="w-full h-full object-contain">
                        </div>
                        <div class="space-y-1 min-w-0 flex-1">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-purple-50 text-purple-700 uppercase">
                                Seksi Teknis
                            </span>
                            <h4 class="text-sm font-black text-slate-900 leading-snug break-words" x-text="officialsData.seksi_ekbang?.name || 'SURYANI, S.Sos.'">SURYANI, S.Sos.</h4>
                            <div class="text-[11px] font-bold text-purple-700 break-words" x-text="officialsData.seksi_ekbang?.title || 'Kasi Perekonomian & Pembangunan'">Kasi Perekonomian & Pembangunan</div>
                            <div class="text-[10px] text-slate-400 font-mono">Infrastruktur & UMKM Maritim</div>
                        </div>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed pt-2 border-t border-slate-100 break-words whitespace-pre-line" x-text="officialsData.seksi_ekbang?.desc || 'Memimpin dan melaksanakan penyiapan bahan penyusunan kebijakan teknis, membina, mengoordinasikan, dan melaksanakan program dan kegiatan di Seksi Perekonomian dan Pembangunan berdasarkan pedoman yang berlaku untuk kelancaran tugas.'">
                        Memimpin dan melaksanakan penyiapan bahan penyusunan kebijakan teknis, membina, mengoordinasikan, dan melaksanakan program dan kegiatan di Seksi Perekonomian dan Pembangunan berdasarkan pedoman yang berlaku untuk kelancaran tugas.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- 4. VISI & MISI KECAMATAN                   -->
    <!-- ========================================== -->
    <section class="space-y-6">
        <div data-aos="fade-down" data-aos-duration="700">
            <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mb-1">VISI MISI</div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Visi & Misi Kecamatan
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-stretch">
            
            <!-- Card Visi (Deep Navy) -->
            <div class="lg:col-span-5 bg-[#0B2247] rounded-2xl sm:rounded-3xl p-5 sm:p-8 lg:p-10 text-white shadow-xl flex flex-col justify-between overflow-hidden" data-aos="fade-right" data-aos-duration="800">
                <div class="min-w-0">
                    <div class="text-[11px] font-bold text-sky-400 uppercase tracking-widest mb-3 sm:mb-4">VISI</div>
                    <h3 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight leading-snug mb-3 sm:mb-4 break-words">
                        {{ $profil->vision ?? $profil->visi_misi ?? 'Mewujudkan Pelayanan yang Lebih Baik, Transparan, dan Terpercaya' }}
                    </h3>
                    <p class="text-slate-300 text-[13px] sm:text-sm leading-relaxed whitespace-pre-line break-words">
                        {{ $profil->uraian_visi }}
                    </p>
                </div>
                <div class="pt-5 sm:pt-8 text-[11px] sm:text-xs text-slate-400 font-semibold tracking-wider uppercase">
                    PEMERINTAH KABUPATEN BARRU
                </div>
            </div>

            <!-- Card Misi (Langkah Nyata) -->
            <div class="lg:col-span-7 bg-[#F4F8FD] border border-blue-100 rounded-2xl sm:rounded-3xl p-5 sm:p-8 shadow-xs flex flex-col justify-between overflow-hidden" data-aos="fade-left" data-aos-duration="800" data-aos-delay="100">
                <div class="min-w-0">
                    <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mb-4 sm:mb-6">MISI</div>

                    <div class="space-y-3.5 sm:space-y-4 min-w-0">
                        @if(!empty($profil->misi) && is_array($profil->misi))
                            @foreach($profil->misi as $idx => $m)
                                <div class="flex items-start gap-3 sm:gap-4 min-w-0" data-aos="fade-up" data-aos-delay="{{ ($idx + 1) * 80 }}">
                                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-blue-600 text-white font-bold text-[11px] sm:text-xs flex items-center justify-center shrink-0 mt-0.5">
                                        {{ $m['nomor'] ?? sprintf('%02d', $idx + 1) }}
                                    </div>
                                    <p class="min-w-0 flex-1 text-[13px] sm:text-sm text-slate-700 font-medium leading-relaxed break-words">
                                        {{ $m['uraian'] ?? (is_string($m) ? $m : '-') }}
                                    </p>
                                </div>
                            @endforeach
                        @else
                            <div class="flex items-start gap-3 sm:gap-4 min-w-0" data-aos="fade-up" data-aos-delay="100">
                                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-blue-600 text-white font-bold text-[11px] sm:text-xs flex items-center justify-center shrink-0 mt-0.5">01</div>
                                <p class="min-w-0 flex-1 text-[13px] sm:text-sm text-slate-700 font-medium leading-relaxed break-words">
                                    Meningkatkan kualitas dan kemudahan pelayanan administrasi bagi seluruh warga.
                                </p>
                            </div>

                            <div class="flex items-start gap-3 sm:gap-4 min-w-0" data-aos="fade-up" data-aos-delay="150">
                                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-blue-600 text-white font-bold text-[11px] sm:text-xs flex items-center justify-center shrink-0 mt-0.5">02</div>
                                <p class="min-w-0 flex-1 text-[13px] sm:text-sm text-slate-700 font-medium leading-relaxed break-words">
                                    Mengembangkan integrasi sistem informasi digital berbasis Tanda Tangan Elektronik (TTE).
                                </p>
                            </div>

                            <div class="flex items-start gap-3 sm:gap-4 min-w-0" data-aos="fade-up" data-aos-delay="200">
                                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-blue-600 text-white font-bold text-[11px] sm:text-xs flex items-center justify-center shrink-0 mt-0.5">03</div>
                                <p class="min-w-0 flex-1 text-[13px] sm:text-sm text-slate-700 font-medium leading-relaxed break-words">
                                    Memfasilitasi koordinasi pembangunan wilayah desa dan kelurahan yang merata.
                                </p>
                            </div>

                            <div class="flex items-start gap-3 sm:gap-4 min-w-0" data-aos="fade-up" data-aos-delay="250">
                                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-blue-600 text-white font-bold text-[11px] sm:text-xs flex items-center justify-center shrink-0 mt-0.5">04</div>
                                <p class="min-w-0 flex-1 text-[13px] sm:text-sm text-slate-700 font-medium leading-relaxed break-words">
                                    Mewadahi aspirasi serta pengaduan masyarakat secara cepat, tanggap, dan solutif.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- ========================================== -->
    <!-- 5. SEJARAH KECAMATAN MALLUSETASI           -->
    <!-- ========================================== -->
    <section class="space-y-6">
        <div data-aos="fade-down" data-aos-duration="700">
            <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mb-1">SEJARAH</div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Sejarah Kecamatan Mallusetasi
            </h2>
        </div>

        <div class="bg-white border border-slate-200 rounded-3xl p-5 sm:p-6 shadow-xs grid grid-cols-1 lg:grid-cols-12 gap-6 items-center" data-aos="fade-up" data-aos-duration="800">
            <div class="lg:col-span-5" data-aos="fade-right" data-aos-duration="800" data-aos-delay="150">
                <div class="h-72 rounded-2xl overflow-hidden shadow-sm border border-slate-100">
                    <img src="{{ $profil->foto_sejarah_url ?? 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=700&q=80' }}" alt="Dokumentasi Sejarah Kecamatan Mallusetasi" class="w-full h-full object-cover">
                </div>
                <p class="text-[11px] text-slate-400 italic mt-2 break-words">
                    Arung La Calo, Raja Terakhir Nepo–Mallusetasi. Sumber foto: sultansinindonesieblog.wordpress.com
                </p>
            </div>

            <div class="lg:col-span-7 space-y-3 min-w-0" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
                @if(!empty($profil->sejarah))
                    <div class="text-slate-600 text-sm leading-relaxed space-y-3 whitespace-pre-line break-words text-justify">
                        {!! nl2br(e($profil->sejarah)) !!}
                    </div>
                @else
                    <p class="text-slate-600 text-sm leading-relaxed break-words text-justify">
                        Kecamatan Mallusetasi merupakan salah satu wilayah strategis di bagian utara Kabupaten Barru, Sulawesi Selatan, yang berbatasan langsung dengan Kota Parepare. Secara historis, kawasan ini dikenal dengan pesona maritim Selat Makassar serta tanah subur di lereng perbukitan.
                    </p>
                    <p class="text-slate-600 text-sm leading-relaxed break-words text-justify">
                        Nama Mallusetasi memiliki akar filosofis yang berkaitan erat dengan kehidupan masyarakat pesisir yang bersahaja, ulet, dan menghargai nilai persatuan gotong royong.
                    </p>
                @endif
                <p class="text-[11px] text-slate-400 italic pt-1 break-words">
                    Sumber: Kesultanan dan Kerajaan di Indonesia – Sejarah Lengkap Wilayah Mallusetasi (sultansinindonesieblog.wordpress.com)
                </p>
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- 6. STATISTIK KECAMATAN MALLUSETASI         -->
    <!-- ========================================== -->
    <section class="space-y-6">
        <div data-aos="fade-down" data-aos-duration="700">
            <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mb-1">STATISTIK</div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Statistik Kecamatan Mallusetasi
            </h2>
        </div>

        @php
            $displayPop = (int) ($totalPop ?? ($profil->total_penduduk ?? 28485));
            $displayLuas = (float) ($profil->luas_wilayah ?? 216.35);
            $kepadatanPenduduk = $displayLuas > 0 ? ($displayPop / $displayLuas) : 0;
        @endphp

        <!-- 4 KPI Cards Utama -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-xs" data-aos="zoom-in" data-aos-delay="100">
                <div class="text-[11px] font-bold text-slate-400 uppercase">TOTAL PENDUDUK</div>
                <div class="text-2xl font-black text-slate-900 mt-1">{{ number_format($displayPop, 0, ',', '.') }}</div>
                <div class="text-[11px] text-slate-500 mt-0.5">Jiwa terdata</div>
            </div>

            <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-xs" data-aos="zoom-in" data-aos-delay="150">
                <div class="text-[11px] font-bold text-slate-400 uppercase">LUAS WILAYAH</div>
                <div class="text-2xl font-black text-slate-900 mt-1">{{ number_format($displayLuas, 2, ',', '.') }} km&sup2;</div>
                <div class="text-[11px] text-slate-500 mt-0.5">Wilayah pesisir & perbukitan</div>
            </div>

            <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-xs" data-aos="zoom-in" data-aos-delay="200">
                <div class="text-[11px] font-bold text-slate-400 uppercase">WILAYAH KERJA</div>
                <div class="text-xl sm:text-2xl font-black text-slate-900 mt-1 leading-tight">{{ $kelCount }} Kelurahan & {{ $desCount }} Desa</div>
                <div class="text-[11px] text-slate-500 mt-0.5">Pusat di Kel. Palanro</div>
            </div>

            <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-xs" data-aos="zoom-in" data-aos-delay="250">
                <div class="text-[11px] font-bold text-slate-400 uppercase">KEPADATAN PENDUDUK</div>
                <div class="text-2xl font-black text-slate-900 mt-1">{{ number_format($kepadatanPenduduk, 0, ',', '.') }} Jiwa/km&sup2;</div>
                <div class="text-[11px] text-slate-500 mt-0.5">Rata-rata kepadatan wilayah</div>
            </div>
        </div>

        <!-- 3 KPI Cards Demografi Tambahan -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-xs" data-aos="zoom-in" data-aos-delay="300">
                <div class="text-[11px] font-bold text-slate-400 uppercase">JUMLAH KK</div>
                <div class="text-2xl font-black text-slate-900 mt-1">{{ number_format($profil->total_kk ?? 7420, 0, ',', '.') }}</div>
                <div class="text-[11px] text-slate-500 mt-0.5">Kepala Keluarga</div>
            </div>

            <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-xs" data-aos="zoom-in" data-aos-delay="350">
                <div class="text-[11px] font-bold text-slate-400 uppercase">LAKI-LAKI</div>
                <div class="text-2xl font-black text-blue-600 mt-1">{{ number_format($maleCount, 0, ',', '.') }}</div>
                <div class="text-[11px] text-slate-500 mt-0.5">Jiwa ({{ $malePct }}%)</div>
            </div>

            <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-xs" data-aos="zoom-in" data-aos-delay="400">
                <div class="text-[11px] font-bold text-slate-400 uppercase">PEREMPUAN</div>
                <div class="text-2xl font-black text-emerald-600 mt-1">{{ number_format($femaleCount, 0, ',', '.') }}</div>
                <div class="text-[11px] text-slate-500 mt-0.5">Jiwa ({{ $femalePct }}%)</div>
            </div>
        </div>
        <div class="text-[11px] text-slate-400 text-right -mt-2">
            Sumber: BPS Kabupaten Barru
        </div>

        <!-- Peta Interaktif Wilayah Kecamatan Mallusetasi -->
        @php
            $mapRegions = [
                [
                    'id' => 'bojo',
                    'name' => 'Bojo',
                    'type' => 'Desa',
                    'area' => '20,4 km²',
                    'area_num' => 20.4,
                    'color' => '#2563EB',
                    'path' => 'M 90,43 L 108,60 L 129,56 L 137,60 L 154,59 L 159,67 L 182,65 L 189,73 L 202,69 L 217,81 L 228,85 L 235,82 L 242,84 L 246,92 L 240,96 L 240,101 L 264,122 L 282,131 L 298,135 L 322,137 L 357,145 L 359,147 L 351,168 L 346,176 L 331,189 L 323,185 L 306,186 L 288,178 L 270,175 L 254,176 L 234,165 L 206,159 L 187,159 L 157,149 L 96,148 L 88,142 L 88,137 L 81,131 L 81,127 L 83,123 L 91,123 L 103,110 L 100,95 L 94,91 L 71,95 L 61,82 L 65,69 Z',
                ],
                [
                    'id' => 'bojo_baru',
                    'name' => 'Bojo Baru',
                    'type' => 'Kelurahan',
                    'area' => '18,4 km²',
                    'area_num' => 18.4,
                    'color' => '#0891B2',
                    'path' => 'M 118,16 L 129,18 L 139,24 L 144,34 L 152,40 L 187,52 L 233,52 L 309,35 L 334,39 L 355,50 L 389,49 L 393,54 L 375,87 L 370,113 L 358,145 L 322,136 L 282,130 L 264,121 L 241,101 L 241,96 L 247,92 L 242,83 L 235,81 L 228,84 L 217,80 L 205,69 L 189,72 L 182,64 L 159,66 L 158,61 L 154,58 L 137,59 L 129,55 L 108,59 L 92,44 L 109,35 L 112,23 Z',
                ],
                [
                    'id' => 'kupa',
                    'name' => 'Kupa',
                    'type' => 'Desa',
                    'area' => '20,2 km²',
                    'area_num' => 20.2,
                    'color' => '#059669',
                    'path' => 'M 77,121 L 81,124 L 80,131 L 87,137 L 87,142 L 96,149 L 157,150 L 187,160 L 206,160 L 234,166 L 254,177 L 270,176 L 288,179 L 306,187 L 323,186 L 331,190 L 320,205 L 298,257 L 268,299 L 105,300 L 102,298 L 108,291 L 119,260 L 119,244 L 115,236 L 117,227 L 114,224 L 115,196 L 118,191 L 104,173 L 97,169 L 92,169 L 84,175 L 78,175 L 67,167 L 64,155 L 65,142 L 69,128 Z',
                ],
                [
                    'id' => 'mallawa',
                    'name' => 'Mallawa',
                    'type' => 'Kelurahan',
                    'area' => '7,5 km²',
                    'area_num' => 7.5,
                    'color' => '#D97706',
                    'path' => 'M 100,299 L 105,301 L 267,300 L 260,316 L 245,336 L 228,407 L 228,418 L 213,445 L 202,437 L 191,440 L 181,437 L 187,408 L 180,380 L 170,371 L 160,368 L 153,361 L 128,346 L 95,317 L 93,308 Z M 63,303 L 67,305 L 63,312 L 61,309 L 61,305 Z',
                ],
                [
                    'id' => 'palanro',
                    'name' => 'Palanro',
                    'type' => 'Kelurahan',
                    'area' => '4,5 km²',
                    'area_num' => 4.5,
                    'color' => '#DC2626',
                    'path' => 'M 199,438 L 213,446 L 218,459 L 218,467 L 213,474 L 232,494 L 227,516 L 221,506 L 194,487 L 194,482 L 189,476 L 173,467 L 176,458 L 172,453 L 179,443 L 182,440 L 191,441 Z',
                ],
                [
                    'id' => 'cilellang',
                    'name' => 'Cilellang',
                    'type' => 'Desa',
                    'area' => '13,9 km²',
                    'area_num' => 13.9,
                    'color' => '#7C3AED',
                    'path' => 'M 160,450 L 171,452 L 175,458 L 172,467 L 189,477 L 193,482 L 193,487 L 221,507 L 227,517 L 224,537 L 212,536 L 208,554 L 198,551 L 189,552 L 178,560 L 172,570 L 165,566 L 160,567 L 156,563 L 165,556 L 161,554 L 150,557 L 147,564 L 139,568 L 120,543 L 121,539 L 138,523 L 147,500 L 146,489 L 135,456 L 143,451 L 157,453 Z M 111,452 L 117,452 L 111,455 Z',
                ],
                [
                    'id' => 'nepo',
                    'name' => 'Nepo',
                    'type' => 'Desa',
                    'area' => '94,7 km²',
                    'area_num' => 94.7,
                    'color' => '#EA580C',
                    'path' => 'M 396,50 L 426,51 L 443,62 L 457,62 L 484,75 L 499,90 L 497,111 L 504,128 L 519,144 L 561,177 L 575,201 L 599,225 L 604,236 L 616,251 L 618,260 L 609,274 L 607,287 L 598,296 L 588,301 L 582,301 L 576,293 L 573,293 L 562,302 L 546,324 L 547,332 L 544,335 L 554,360 L 557,384 L 545,406 L 542,426 L 553,438 L 563,461 L 579,467 L 593,480 L 621,486 L 640,499 L 639,535 L 513,536 L 495,544 L 405,552 L 379,548 L 354,551 L 338,534 L 327,533 L 282,546 L 271,545 L 265,553 L 240,551 L 225,537 L 233,494 L 214,474 L 219,467 L 214,445 L 229,418 L 229,407 L 246,336 L 261,316 L 274,290 L 299,257 L 324,199 L 352,168 L 371,113 L 376,87 Z',
                ],
                [
                    'id' => 'manuba',
                    'name' => 'Manuba',
                    'type' => 'Desa',
                    'area' => '36,9 km²',
                    'area_num' => 36.9,
                    'color' => '#0D9488',
                    'path' => 'M 327,534 L 338,535 L 354,552 L 379,549 L 412,553 L 460,549 L 495,545 L 513,537 L 636,536 L 642,538 L 644,551 L 632,562 L 611,563 L 584,558 L 566,567 L 529,568 L 510,576 L 502,585 L 490,609 L 479,622 L 467,633 L 452,641 L 453,644 L 473,651 L 485,665 L 488,690 L 486,703 L 481,708 L 428,709 L 403,715 L 385,707 L 377,707 L 370,718 L 365,738 L 358,747 L 326,750 L 288,737 L 270,736 L 257,727 L 253,718 L 254,706 L 266,680 L 259,669 L 241,661 L 226,650 L 220,644 L 216,633 L 204,624 L 202,616 L 206,612 L 216,611 L 231,596 L 227,579 L 207,568 L 213,536 L 226,538 L 240,552 L 265,554 L 271,546 L 282,547 Z',
                ],
            ];
            $defaultPops = [
                'cilellang' => 5231,
                'manuba' => 1602,
                'nepo' => 3447,
                'palanro' => 4065,
                'mallawa' => 4215,
                'kupa' => 3410,
                'bojo' => 3527,
                'bojo_baru' => 2988,
            ];
            $villagePopMap = isset($desaKelurahan)
                ? $desaKelurahan->mapWithKeys(fn($v) => [strtolower(str_replace(' ', '_', $v->nama_pendek)) => (int) $v->estimasi_penduduk])->all()
                : [];
            $mapRegions = array_map(function ($reg) use ($villagePopMap, $defaultPops) {
                $pop = $villagePopMap[$reg['id']] ?? ($defaultPops[$reg['id']] ?? 0);
                $area = (float) ($reg['area_num'] ?? 0);
                $density = $area > 0 ? ($pop / $area) : 0;
                $reg['pop_str'] = number_format($pop, 0, ',', '.') . ' Jiwa';
                $reg['density'] = $area > 0 ? number_format($density, 0, ',', '.') . ' Jiwa/km²' : '-';
                return $reg;
            }, $mapRegions);
            $totalMapArea = 216.5;
        @endphp

        <div 
            id="peta-wilayah"
            class="space-y-4 relative pt-2 scroll-mt-24" 
            data-aos="fade-up" 
            data-aos-duration="700"
            x-data="{
                regions: {{ Js::from($mapRegions) }},
                activeId: null,
                tooltip: { show: false, x: 0, y: 0, region: null },
                get activeRegion() {
                    if (!this.activeId) return null;
                    return this.regions.find(r => r.id === this.activeId) || null;
                },
                hoverRegion(e, id) {
                    const reg = this.regions.find(r => r.id === id);
                    if (!reg) return;
                    this.activeId = id;
                    this.moveTooltip(e);
                    this.tooltip.region = reg;
                    this.tooltip.show = true;
                },
                moveTooltip(e) {
                    const rect = this.$refs.mapContainer?.getBoundingClientRect();
                    if (!rect) return;
                    const x = (e.clientX || (e.touches && e.touches[0]?.clientX) || 0) - rect.left;
                    const y = (e.clientY || (e.touches && e.touches[0]?.clientY) || 0) - rect.top;
                    this.tooltip.x = Math.min(Math.max(x + 14, 12), rect.width - 205);
                    this.tooltip.y = Math.max(y - 68, 10);
                },
                selectRegion(e, id) {
                    const reg = this.regions.find(r => r.id === id);
                    if (!reg) return;
                    this.activeId = id;
                    this.tooltip.region = reg;
                    this.moveTooltip(e);
                    this.tooltip.show = true;
                },
                clearHover() {
                    this.tooltip.show = false;
                }
            }"
        >
            <!-- Header Peta -->
            <div>
                <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mb-1">PETA WILAYAH ADMINISTRASI</div>
                <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    Peta Kecamatan Mallusetasi
                </h3>
            </div>

            <!-- Area SVG Peta Interaktif (Tanpa Card & Tanpa Garis Petunjuk) -->
            <div 
                class="relative select-none"
                x-ref="mapContainer"
                @mouseleave="clearHover(); activeId = null;"
            >
                <svg viewBox="35 0 635 775" class="w-full h-auto max-h-[540px] mx-auto block" role="img" aria-label="Peta Wilayah Kecamatan Mallusetasi">
                    <defs>
                        <filter id="map-shadow" x="-10%" y="-10%" width="125%" height="125%">
                            <feDropShadow dx="-10" dy="12" stdDeviation="3.5" flood-color="#1E293B" flood-opacity="0.24" />
                        </filter>
                    </defs>

                    <!-- Bayangan Siluet Peta -->
                    <g filter="url(#map-shadow)">
                        @foreach($mapRegions as $reg)
                            <path 
                                d="{{ $reg['path'] }}"
                                fill="{{ $reg['color'] }}"
                                stroke="#FFFFFF"
                                stroke-width="2"
                                stroke-linejoin="round"
                                class="transition-all duration-200 cursor-pointer outline-none"
                                :style="activeId === '{{ $reg['id'] }}' 
                                    ? 'filter: brightness(1.12); stroke: #0F172A; stroke-width: 3px; opacity: 1;' 
                                    : (activeId ? 'opacity: 0.72;' : 'opacity: 0.94;')"
                                @mouseenter="hoverRegion($event, '{{ $reg['id'] }}')"
                                @mousemove="moveTooltip($event)"
                                @click="selectRegion($event, '{{ $reg['id'] }}')"
                                @touchstart.passive="selectRegion($event, '{{ $reg['id'] }}')"
                            ></path>
                        @endforeach
                    </g>
                </svg>

                <!-- Floating Tooltip Saat Disentuh / Hover -->
                <div 
                    x-show="tooltip.show && tooltip.region"
                    x-cloak
                    class="pointer-events-none absolute z-30 w-56 rounded-2xl bg-[#0B2247]/95 backdrop-blur-md text-white p-3.5 shadow-xl border border-white/15 transition-all duration-100"
                    :style="'left: ' + tooltip.x + 'px; top: ' + tooltip.y + 'px;'"
                >
                    <div class="text-[10px] font-bold uppercase tracking-wider text-sky-300 mb-0.5" x-text="tooltip.region?.type"></div>
                    <div class="text-sm font-black text-white leading-tight mb-2" x-text="(tooltip.region?.type || '') + ' ' + (tooltip.region?.name || '')"></div>
                    <div class="space-y-1.5 pt-2 border-t border-white/15 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-300">Luas Wilayah:</span>
                            <span class="font-extrabold text-amber-300 font-mono" x-text="tooltip.region?.area"></span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-300">Penduduk:</span>
                            <span class="font-extrabold text-sky-200 font-mono" x-text="tooltip.region?.pop_str"></span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-300">Kepadatan:</span>
                            <span class="font-extrabold text-emerald-300 font-mono" x-text="tooltip.region?.density"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- 7. INDIKATOR WILAYAH & TABEL DESA/KEL.     -->
    <!-- ========================================== -->
    <section class="space-y-6 scroll-mt-28 sm:scroll-mt-32" id="wilayah">
        <!-- ================= DIAGRAM LINGKARAN ESTIMASI PENDUDUK (TANPA CARD) ================= -->
        <div class="space-y-4 relative pt-2" data-aos="fade-up" data-aos-duration="800"
             x-data="{
                viewMode: 'all',
                activeId: null,
                selectedId: null,
                selectedDetail: null,
                pieVisible: false,
                tooltip: { show: false, x: 0, y: 0, title: '', pop: '', pct: '', color: '', type: '' },
                totalPop: {{ $totalPop ?? 25670 }},
                items: {{ Js::from($chartItems ?? []) }},
                compare: {{ Js::from($compareData ?? []) }},
                areaItems: {{ Js::from($areaChartItems ?? []) }},
                initPieAnim() {
                    const el = this.$refs.chartContainer;
                    if (!el || !('IntersectionObserver' in window)) {
                        this.pieVisible = true;
                        return;
                    }
                    const observer = new IntersectionObserver((entries) => {
                        const isVisible = entries.some(e => e.isIntersecting);
                        if (isVisible) {
                            requestAnimationFrame(() => {
                                setTimeout(() => { this.pieVisible = true; }, 60);
                            });
                        } else {
                            this.pieVisible = false;
                        }
                    }, { threshold: 0.12 });
                    observer.observe(el);
                },
                switchTab(mode) {
                    this.viewMode = mode;
                    this.resetSelection();
                    this.pieVisible = false;
                    requestAnimationFrame(() => {
                        setTimeout(() => { this.pieVisible = true; }, 50);
                    });
                },
                buildDetail(mode, itemOrKey) {
                    if (mode === 'all') {
                        const item = (typeof itemOrKey === 'object' && itemOrKey !== null)
                            ? itemOrKey
                            : this.items.find(i => String(i.id) === String(itemOrKey));
                        if (!item) return null;
                        return {
                            key: String(item.id),
                            title: item.name,
                            badge: item.type,
                            metricLabel: 'Penduduk',
                            metricValue: (typeof item.pop === 'number' ? item.pop.toLocaleString('id-ID') : item.pop) + ' Jiwa',
                            pct: item.pct,
                            color: item.color,
                            includesHtml: ''
                        };
                    }
                    if (mode === 'compare') {
                        const comp = this.compare[itemOrKey];
                        if (!comp) return null;
                        return {
                            key: String(itemOrKey),
                            title: comp.title || (itemOrKey === 'kel' ? 'Kelurahan' : 'Desa'),
                            badge: itemOrKey === 'kel' ? 'Kelurahan' : 'Desa',
                            metricLabel: 'Total Penduduk',
                            metricValue: comp.popStr || '',
                            pct: comp.pct || '',
                            color: comp.color || (itemOrKey === 'kel' ? '#2563EB' : '#059669'),
                            includesHtml: comp.namesFormatted ? ('Mencakup ' + comp.namesFormatted + '.') : ''
                        };
                    }
                    const areaItem = (typeof itemOrKey === 'object' && itemOrKey !== null)
                        ? itemOrKey
                        : this.areaItems.find(i => String(i.key) === String(itemOrKey));
                    if (!areaItem) return null;
                    return {
                        key: String(areaItem.key),
                        title: areaItem.name,
                        badge: areaItem.type,
                        metricLabel: 'Luas Wilayah',
                        metricValue: areaItem.area_str,
                        pct: areaItem.pct,
                        color: areaItem.color,
                        includesHtml: ''
                    };
                },
                setHover(e, itemOrId) {
                    const d = this.buildDetail('all', itemOrId);
                    if (!d) return;
                    this.activeId = d.key;
                    this.updatePos(e);
                    this.tooltip = { show: true, x: this.tooltip.x, y: this.tooltip.y, title: d.title, pop: d.metricValue, pct: d.pct, color: d.color, type: d.badge };
                },
                setCompareHover(e, type) {
                    const d = this.buildDetail('compare', type);
                    if (!d) return;
                    this.activeId = d.key;
                    this.updatePos(e);
                    this.tooltip = { show: true, x: this.tooltip.x, y: this.tooltip.y, title: d.title, pop: d.metricValue, pct: d.pct, color: d.color, type: d.badge };
                },
                setAreaHover(e, itemOrKey) {
                    const d = this.buildDetail('area', itemOrKey);
                    if (!d) return;
                    this.activeId = d.key;
                    this.updatePos(e);
                    this.tooltip = { show: true, x: this.tooltip.x, y: this.tooltip.y, title: d.title, pop: d.metricValue, pct: d.pct, color: d.color, type: d.badge };
                },
                toggleSelect(e, mode, itemOrKey) {
                    const d = this.buildDetail(mode, itemOrKey);
                    if (!d) return;
                    if (this.selectedId === d.key) {
                        this.resetSelection();
                        return;
                    }
                    this.selectedId = d.key;
                    this.activeId = d.key;
                    this.selectedDetail = d;
                    this.updatePos(e);
                    this.tooltip = { show: true, x: this.tooltip.x, y: this.tooltip.y, title: d.title, pop: d.metricValue, pct: d.pct, color: d.color, type: d.badge };
                },
                updatePos(e) {
                    if (!this.$refs.chartContainer || !e) return;
                    const rect = this.$refs.chartContainer.getBoundingClientRect();
                    this.tooltip.x = Math.max(10, Math.min(rect.width - 160, e.clientX - rect.left + 15));
                    this.tooltip.y = Math.max(10, Math.min(rect.height - 70, e.clientY - rect.top - 25));
                },
                clearHover() {
                    this.activeId = this.selectedId;
                    this.tooltip.show = false;
                },
                resetSelection() {
                    this.selectedId = null;
                    this.activeId = null;
                    this.selectedDetail = null;
                    this.tooltip.show = false;
                }
             }">

            <!-- Header Visualisasi & Switcher -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between pb-6 border-b border-slate-100 gap-4">
                <div>
                    <span class="text-[11px] font-bold text-blue-600 uppercase tracking-widest">VISUALISASI DEMOGRAFI</span>
                    <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight mt-0.5"
                        x-text="viewMode === 'area' ? 'Diagram Lingkaran Persentase Luas Wilayah' : 'Diagram Lingkaran Penduduk'">
                        Diagram Lingkaran Penduduk
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5" x-show="viewMode === 'area'" x-cloak>
                        Proporsi persentase luas wilayah 3 Kelurahan dan 5 Desa di Kecamatan Mallusetasi.
                    </p>
                </div>

                <!-- Tab Switcher Mode -->
                <div class="flex sm:inline-flex items-center p-1 bg-slate-100 rounded-2xl border border-slate-200/80 text-xs font-bold shrink-0 max-w-full overflow-x-auto no-scrollbar gap-0.5">
                    <button type="button" @click="switchTab('all')"
                            class="px-3.5 py-1.5 rounded-xl transition-all cursor-pointer whitespace-nowrap shrink-0"
                            :class="viewMode === 'all' ? 'bg-white text-blue-600 shadow-xs' : 'text-slate-600 hover:text-slate-900'">
                        Jumlah Penduduk
                    </button>
                    <button type="button" @click="switchTab('compare')"
                            class="px-3.5 py-1.5 rounded-xl transition-all cursor-pointer whitespace-nowrap shrink-0"
                            :class="viewMode === 'compare' ? 'bg-white text-blue-600 shadow-xs' : 'text-slate-600 hover:text-slate-900'">
                        Perbandingan Kel dan Desa
                    </button>
                    <button type="button" @click="switchTab('area')"
                            class="px-3.5 py-1.5 rounded-xl transition-all cursor-pointer whitespace-nowrap shrink-0"
                            :class="viewMode === 'area' ? 'bg-white text-blue-600 shadow-xs' : 'text-slate-600 hover:text-slate-900'">
                        Luas Wilayah
                    </button>
                </div>
            </div>

            <!-- Body Diagram Lingkaran Terpusat -->
            <div class="pt-6 flex flex-col items-center justify-center relative">
                
                <div class="w-full flex flex-col items-center justify-center relative">
                    <div x-ref="chartContainer"
                         x-init="initPieAnim()"
                         class="relative select-none w-full max-w-[290px] aspect-square sm:max-w-none sm:w-96 sm:h-96"
                         @mouseleave="clearHover()">
                        
                        <!-- Floating Cursor Tooltip -->
                        <div x-show="tooltip.show"
                             x-cloak
                             class="absolute pointer-events-none z-30 transition-all duration-75 ease-out shadow-xl rounded-xl bg-slate-900/95 text-white px-3.5 py-2 text-left backdrop-blur-xs border border-white/10"
                             :style="{ left: tooltip.x + 'px', top: tooltip.y + 'px' }">
                            <div class="text-xs font-bold leading-tight" x-text="tooltip.title"></div>
                            <div class="flex items-center gap-2 mt-0.5 text-[11px] text-slate-300">
                                <span class="font-bold text-white" x-text="tooltip.pop"></span>
                                <span class="text-slate-500">/</span>
                                <span class="font-mono text-sky-400 font-bold" x-text="tooltip.pct"></span>
                            </div>
                        </div>

                        <!-- SVG Solid Pie Chart Mode: Jumlah Penduduk -->
                        <svg x-show="viewMode === 'all'" viewBox="0 0 360 360" class="w-full h-full overflow-visible" role="img" aria-label="Diagram Lingkaran Penduduk per Kelurahan dan Desa">
                            @foreach($chartItems ?? [] as $idx => $cItem)
                                <g style="transform-origin: 180px 180px; transition: transform 760ms cubic-bezier(0.22, 1, 0.36, 1) {{ $idx * 65 }}ms, opacity 420ms ease {{ $idx * 55 }}ms;"
                                   :style="'transform-origin: 180px 180px; transition: transform 760ms cubic-bezier(0.22, 1, 0.36, 1) {{ $idx * 65 }}ms, opacity 420ms ease {{ $idx * 55 }}ms; transform: ' + (pieVisible ? 'scale(1) rotate(0deg)' : 'scale(0.32) rotate(-26deg)') + '; opacity: ' + (pieVisible ? '1' : '0') + ';'">
                                    <g class="transition-all duration-200 cursor-pointer outline-none"
                                       style="transform-origin: 180px 180px;"
                                       :class="activeId !== null && String(activeId) !== '{{ $cItem['id'] }}' ? 'opacity-35' : 'opacity-100'"
                                       :style="'transform-origin: 180px 180px;' + (String(activeId) === '{{ $cItem['id'] }}' ? ' transform: scale(1.03); filter: brightness(1.05);' : '')"
                                       @mouseenter="setHover($event, '{{ $cItem['id'] }}')"
                                       @mousemove="updatePos($event)"
                                       @mouseleave="clearHover()"
                                       @click="toggleSelect($event, 'all', '{{ $cItem['id'] }}')">
                                        <path d="{{ $cItem['path'] }}"
                                              fill="{{ $cItem['color'] }}"
                                              stroke="#FFFFFF"
                                              stroke-width="1.5"
                                              stroke-linejoin="round" />
                                        @if($cItem['is_large'])
                                            <text x="{{ $cItem['lx'] }}"
                                                  y="{{ $cItem['ly'] }}"
                                                  text-anchor="middle"
                                                  dominant-baseline="central"
                                                  fill="#FFFFFF"
                                                  class="pointer-events-none select-none"
                                                  style="font-family: 'Plus Jakarta Sans', sans-serif;">
                                                <tspan x="{{ $cItem['lx'] }}" dy="-0.45em" style="font-size: {{ $cItem['font_size'] + 1 }}px; font-weight: 800;">{{ $cItem['short_name'] }}</tspan>
                                                <tspan x="{{ $cItem['lx'] }}" dy="1.3em" style="font-size: {{ $cItem['font_size'] }}px; font-weight: 700; opacity: 0.95;">{{ $cItem['pct'] }}</tspan>
                                            </text>
                                        @else
                                            <text x="{{ $cItem['lx'] }}"
                                                  y="{{ $cItem['ly'] }}"
                                                  text-anchor="{{ $cItem['anchor'] }}"
                                                  dominant-baseline="central"
                                                  transform="rotate({{ $cItem['rot_deg'] }} {{ $cItem['lx'] }} {{ $cItem['ly'] }})"
                                                  fill="#FFFFFF"
                                                  class="pointer-events-none select-none"
                                                  style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: {{ $cItem['font_size'] + 1 }}px; font-weight: 800;">{{ $cItem['short_name'] }} {{ $cItem['pct'] }}</text>
                                        @endif
                                    </g>
                                </g>
                            @endforeach
                        </svg>

                        <!-- SVG Solid Pie Chart Mode: Perbandingan Kel dan Desa -->
                        <svg x-show="viewMode === 'compare'" x-cloak viewBox="0 0 360 360" class="w-full h-full overflow-visible" role="img" aria-label="Diagram Lingkaran Perbandingan Kelurahan dan Desa">
                            <!-- Kelurahan -->
                            <g style="transform-origin: 180px 180px; transition: transform 800ms cubic-bezier(0.22, 1, 0.36, 1) 0ms, opacity 450ms ease 0ms;"
                               :style="'transform-origin: 180px 180px; transition: transform 800ms cubic-bezier(0.22, 1, 0.36, 1) 0ms, opacity 450ms ease 0ms; transform: ' + (pieVisible ? 'scale(1) rotate(0deg)' : 'scale(0.32) rotate(-26deg)') + '; opacity: ' + (pieVisible ? '1' : '0') + ';'">
                                <g class="transition-all duration-200 cursor-pointer outline-none"
                                   style="transform-origin: 180px 180px;"
                                   :class="activeId !== null && activeId !== 'kel' ? 'opacity-35' : 'opacity-100'"
                                   :style="'transform-origin: 180px 180px;' + (activeId === 'kel' ? ' transform: scale(1.03); filter: brightness(1.05);' : '')"
                                   @mouseenter="setCompareHover($event, 'kel')"
                                   @mousemove="updatePos($event)"
                                   @mouseleave="clearHover()"
                                   @click="toggleSelect($event, 'compare', 'kel')">
                                    <path d="{{ $compareData['kel']['path'] ?? '' }}"
                                          fill="{{ $compareData['kel']['color'] ?? '#2563EB' }}"
                                          stroke="#FFFFFF"
                                          stroke-width="2"
                                          stroke-linejoin="round" />
                                    <text x="{{ $compareData['kel']['lx'] ?? 262 }}"
                                          y="{{ $compareData['kel']['ly'] ?? 152 }}"
                                          text-anchor="middle"
                                          dominant-baseline="central"
                                          fill="#FFFFFF"
                                          class="pointer-events-none select-none"
                                          style="font-family: 'Plus Jakarta Sans', sans-serif;">
                                        <tspan x="{{ $compareData['kel']['lx'] ?? 262 }}" dy="-0.55em" style="font-size: 13px; font-weight: 800; letter-spacing: 0.04em;">{{ strtoupper($compareData['kel']['title'] ?? '3 KELURAHAN') }}</tspan>
                                        <tspan x="{{ $compareData['kel']['lx'] ?? 262 }}" dy="1.3em" style="font-size: 17px; font-weight: 900;">{{ $compareData['kel']['pct'] ?? '0%' }}</tspan>
                                    </text>
                                </g>
                            </g>

                            <!-- Desa -->
                            <g style="transform-origin: 180px 180px; transition: transform 800ms cubic-bezier(0.22, 1, 0.36, 1) 120ms, opacity 450ms ease 100ms;"
                               :style="'transform-origin: 180px 180px; transition: transform 800ms cubic-bezier(0.22, 1, 0.36, 1) 120ms, opacity 450ms ease 100ms; transform: ' + (pieVisible ? 'scale(1) rotate(0deg)' : 'scale(0.32) rotate(-26deg)') + '; opacity: ' + (pieVisible ? '1' : '0') + ';'">
                                <g class="transition-all duration-200 cursor-pointer outline-none"
                                   style="transform-origin: 180px 180px;"
                                   :class="activeId !== null && activeId !== 'des' ? 'opacity-35' : 'opacity-100'"
                                   :style="'transform-origin: 180px 180px;' + (activeId === 'des' ? ' transform: scale(1.03); filter: brightness(1.05);' : '')"
                                   @mouseenter="setCompareHover($event, 'des')"
                                   @mousemove="updatePos($event)"
                                   @mouseleave="clearHover()"
                                   @click="toggleSelect($event, 'compare', 'des')">
                                    <path d="{{ $compareData['des']['path'] ?? '' }}"
                                          fill="{{ $compareData['des']['color'] ?? '#059669' }}"
                                          stroke="#FFFFFF"
                                          stroke-width="2"
                                          stroke-linejoin="round" />
                                    <text x="{{ $compareData['des']['lx'] ?? 121 }}"
                                          y="{{ $compareData['des']['ly'] ?? 200 }}"
                                          text-anchor="middle"
                                          dominant-baseline="central"
                                          fill="#FFFFFF"
                                          class="pointer-events-none select-none"
                                          style="font-family: 'Plus Jakarta Sans', sans-serif;">
                                        <tspan x="{{ $compareData['des']['lx'] ?? 121 }}" dy="-0.55em" style="font-size: 14px; font-weight: 800; letter-spacing: 0.04em;">{{ strtoupper($compareData['des']['title'] ?? '5 DESA') }}</tspan>
                                        <tspan x="{{ $compareData['des']['lx'] ?? 121 }}" dy="1.3em" style="font-size: 18px; font-weight: 900;">{{ $compareData['des']['pct'] ?? '0%' }}</tspan>
                                    </text>
                                </g>
                            </g>
                        </svg>

                        <!-- SVG Solid Pie Chart Mode: Persentase Luas Wilayah -->
                        <svg x-show="viewMode === 'area'" x-cloak viewBox="0 0 360 360" class="w-full h-full overflow-visible" role="img" aria-label="Bagan Lingkaran Persentase Luas Wilayah Kelurahan dan Desa">
                            @foreach($areaChartItems ?? [] as $idx => $aItem)
                                <g style="transform-origin: 180px 180px; transition: transform 760ms cubic-bezier(0.22, 1, 0.36, 1) {{ $idx * 65 }}ms, opacity 420ms ease {{ $idx * 55 }}ms;"
                                   :style="'transform-origin: 180px 180px; transition: transform 760ms cubic-bezier(0.22, 1, 0.36, 1) {{ $idx * 65 }}ms, opacity 420ms ease {{ $idx * 55 }}ms; transform: ' + (pieVisible ? 'scale(1) rotate(0deg)' : 'scale(0.32) rotate(-26deg)') + '; opacity: ' + (pieVisible ? '1' : '0') + ';'">
                                    <g class="transition-all duration-200 cursor-pointer outline-none"
                                       style="transform-origin: 180px 180px;"
                                       :class="activeId !== null && activeId !== '{{ $aItem['key'] }}' ? 'opacity-35' : 'opacity-100'"
                                       :style="'transform-origin: 180px 180px;' + (activeId === '{{ $aItem['key'] }}' ? ' transform: scale(1.03); filter: brightness(1.05);' : '')"
                                       @mouseenter="setAreaHover($event, '{{ $aItem['key'] }}')"
                                       @mousemove="updatePos($event)"
                                       @mouseleave="clearHover()"
                                       @click="toggleSelect($event, 'area', '{{ $aItem['key'] }}')">
                                        <path d="{{ $aItem['path'] }}"
                                              fill="{{ $aItem['color'] }}"
                                              stroke="#FFFFFF"
                                              stroke-width="1.5"
                                              stroke-linejoin="round" />
                                        @if($aItem['is_large'])
                                            <text x="{{ $aItem['lx'] }}"
                                                  y="{{ $aItem['ly'] }}"
                                                  text-anchor="middle"
                                                  dominant-baseline="central"
                                                  fill="{{ $aItem['text_color'] }}"
                                                  class="pointer-events-none select-none"
                                                  style="font-family: 'Plus Jakarta Sans', sans-serif;">
                                                <tspan x="{{ $aItem['lx'] }}" dy="-0.45em" style="font-size: {{ $aItem['font_size'] }}px; font-weight: 800;">{{ $aItem['short_name'] }}</tspan>
                                                <tspan x="{{ $aItem['lx'] }}" dy="1.3em" style="font-size: {{ $aItem['font_size'] - 1 }}px; font-weight: 700; opacity: 0.95;">{{ $aItem['pct'] }}</tspan>
                                            </text>
                                        @else
                                            <text x="{{ $aItem['lx'] }}"
                                                  y="{{ $aItem['ly'] }}"
                                                  text-anchor="{{ $aItem['anchor'] }}"
                                                  dominant-baseline="central"
                                                  transform="rotate({{ $aItem['rot_deg'] }} {{ $aItem['lx'] }} {{ $aItem['ly'] }})"
                                                  fill="{{ $aItem['text_color'] }}"
                                                  class="pointer-events-none select-none"
                                                  style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: {{ $aItem['font_size'] }}px; font-weight: 800;">{{ $aItem['short_name'] }} {{ $aItem['pct'] }}</text>
                                        @endif
                                    </g>
                                </g>
                            @endforeach
                        </svg>
                    </div>

                    <!-- Kartu Detail Interaktif Saat Sektor Lingkaran Ditekan -->
                    <div x-show="selectedDetail"
                         x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="mt-5 w-full max-w-md rounded-2xl border border-slate-200 bg-white p-4 shadow-xs text-left">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-start gap-2.5 min-w-0">
                                <span class="w-3.5 h-3.5 rounded-md shrink-0 mt-1 shadow-xs" :style="{ backgroundColor: selectedDetail?.color }"></span>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h4 class="text-sm font-extrabold text-slate-900 leading-tight" x-text="selectedDetail?.title"></h4>
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-white border border-slate-200 text-slate-700"
                                              x-text="selectedDetail?.badge"></span>
                                    </div>
                                    <div class="mt-1.5 flex items-baseline gap-2.5 flex-wrap">
                                        <span class="text-xs text-slate-500" x-text="selectedDetail?.metricLabel + ':'"></span>
                                        <span class="text-base font-black text-slate-900" x-text="selectedDetail?.metricValue"></span>
                                        <span class="inline-block px-2 py-0.5 rounded-md text-[11px] font-black font-mono bg-blue-100 text-blue-800"
                                              x-text="selectedDetail?.pct"></span>
                                    </div>
                                    <p x-show="selectedDetail?.includesHtml"
                                       x-html="selectedDetail?.includesHtml"
                                       class="mt-2 pt-2 border-t border-slate-200/80 text-[11px] text-slate-600 leading-relaxed"></p>
                                </div>
                            </div>
                            <button type="button"
                                    @click="resetSelection()"
                                    title="Tutup rincian"
                                    class="w-7 h-7 rounded-lg bg-white border border-slate-200 text-slate-500 hover:text-slate-900 hover:bg-slate-100 flex items-center justify-center shrink-0 cursor-pointer transition-colors">
                                <i class="fa-solid fa-xmark text-xs"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mt-4 text-[11px] text-slate-400 text-center space-y-1" x-show="viewMode !== 'area'">
                        <div>Total Populasi: <strong class="text-slate-700">{{ number_format($totalPop ?? 25670, 0, ',', '.') }} Jiwa</strong> — Sumber: BPS Kabupaten Barru</div>
                        <div class="text-[10px] text-slate-400" x-show="!selectedDetail">Klik sektor lingkaran di atas untuk melihat rincian data</div>
                    </div>
                    <div class="mt-4 text-[11px] text-slate-400 text-center space-y-1" x-show="viewMode === 'area'" x-cloak>
                        <div>Total Luas Wilayah: <strong class="text-slate-700">{{ $areaSummary['total_str'] ?? '216,50 km²' }} (100%)</strong> — Sumber: BPS Kabupaten Barru</div>
                        <div class="text-[10px] text-slate-400" x-show="!selectedDetail">Klik sektor lingkaran di atas untuk melihat rincian luas wilayah</div>
                    </div>
                </div>

            </div>

            <!-- Keterangan Proporsi Geografis (Tetap Dipertahankan di Bawah Bagan) -->
            <div x-show="viewMode !== 'area'" class="mt-6 max-w-3xl mx-auto p-4 rounded-2xl bg-white border border-slate-200/80 shadow-2xs text-xs text-slate-600 flex items-start gap-3">
                <i class="fa-solid fa-circle-info text-blue-600 mt-0.5 shrink-0 text-base"></i>
                <p class="leading-relaxed">
                    Kecamatan Mallusetasi memiliki <strong>{{ $compareData['kel']['count'] ?? 3 }} Kelurahan</strong> dengan konsentrasi populasi <strong>{{ $compareData['kel']['pct'] ?? '0%' }}</strong> yang terpusat di kawasan pesisir utama ({{ $compareData['kel']['namesShort'] ?? 'Palanro, Mallawa, Bojo Baru' }}), serta <strong>{{ $compareData['des']['count'] ?? 5 }} Desa</strong> dengan kontribusi <strong>{{ $compareData['des']['pct'] ?? '0%' }}</strong> di kawasan pertanian, maritim, dan agraris.
                </p>
            </div>
            <div x-show="viewMode === 'area'" x-cloak class="mt-6 max-w-3xl mx-auto p-4 rounded-2xl bg-white border border-slate-200/80 shadow-2xs text-xs text-slate-600 flex items-start gap-3">
                <i class="fa-solid fa-circle-info text-blue-600 mt-0.5 shrink-0 text-base"></i>
                <p class="leading-relaxed">
                    Berdasarkan pembagian wilayah administratif, <strong>5 Desa</strong> mencakup <strong>{{ $areaSummary['des_pct'] ?? '85,97%' }}</strong> dari total luas wilayah kecamatan dengan cakupan terluas berada di <strong>Desa Nepo (43,75%)</strong> dan <strong>Desa Manuba (17,05%)</strong>, sedangkan <strong>3 Kelurahan</strong> pesisir mencakup <strong>{{ $areaSummary['kel_pct'] ?? '14,04%' }}</strong> wilayah.
                </p>
            </div>
        </div>

        <!-- Bagan Batang: Rasio Jenis Kelamin Penduduk (Tanpa Card, Interaktif Seperti Peta) -->
        @php
            $genderChartData = [
                ['id' => 'cilellang', 'name' => 'Cilellang', 'type' => 'Desa', 'male' => 2577, 'female' => 2654, 'total' => 5231],
                ['id' => 'manuba',    'name' => 'Manuba',    'type' => 'Desa', 'male' => 814,  'female' => 788,  'total' => 1602],
                ['id' => 'nepo',      'name' => 'Nepo',      'type' => 'Desa', 'male' => 1729, 'female' => 1718, 'total' => 3447],
                ['id' => 'palanro',   'name' => 'Palanro',   'type' => 'Kelurahan', 'male' => 1943, 'female' => 2122, 'total' => 4065],
                ['id' => 'mallawa',   'name' => 'Mallawa',   'type' => 'Kelurahan', 'male' => 2084, 'female' => 2131, 'total' => 4215],
                ['id' => 'kupa',      'name' => 'Kupa',      'type' => 'Desa', 'male' => 1709, 'female' => 1701, 'total' => 3410],
                ['id' => 'bojo',      'name' => 'Bojo',      'type' => 'Desa', 'male' => 1773, 'female' => 1754, 'total' => 3527],
                ['id' => 'bojo_baru', 'name' => 'Bojo Baru', 'type' => 'Kelurahan', 'male' => 1494, 'female' => 1494, 'total' => 2988],
            ];
            $yMax = 3000;
            $xStart = 105;
            $plotW = 755;
            $yTop = 24;
            $yBottom = 340;
            $plotH = $yBottom - $yTop;
            $slotW = $plotW / count($genderChartData);
            $barW = 32;
            $barR = 5;
            $roundedBarPath = function (float $x, float $yT, float $yB, float $w, float $r): string {
                $r = min($r, ($yB - $yT) / 2);
                $yTr = round($yT + $r, 2);
                $xr = round($x + $r, 2);
                $xw = round($x + $w, 2);
                $xwr = round($xw - $r, 2);
                $x = round($x, 2);
                $yT = round($yT, 2);
                $yB = round($yB, 2);
                return "M {$x},{$yB} L {$x},{$yTr} Q {$x},{$yT} {$xr},{$yT} L {$xwr},{$yT} Q {$xw},{$yT} {$xw},{$yTr} L {$xw},{$yB} Z";
            };
        @endphp

        <div 
            id="peta-wilayah"
            class="space-y-4 relative pt-2 scroll-mt-24" 
            data-aos="fade-up" 
            data-aos-duration="700"
            x-data="{
                items: {{ Js::from($genderChartData) }},
                activeId: null,
                chartVisible: false,
                tooltip: { show: false, x: 0, y: 0, item: null },
                initChartAnim() {
                    const el = this.$refs.chartContainer;
                    if (!el || !('IntersectionObserver' in window)) {
                        this.chartVisible = true;
                        return;
                    }
                    const observer = new IntersectionObserver((entries) => {
                        const isVisible = entries.some(e => e.isIntersecting);
                        if (isVisible) {
                            requestAnimationFrame(() => {
                                setTimeout(() => { this.chartVisible = true; }, 60);
                            });
                        } else {
                            this.chartVisible = false;
                        }
                    }, { threshold: 0.12 });
                    observer.observe(el);
                },
                hoverItem(e, id) {
                    const found = this.items.find(i => i.id === id);
                    if (!found) return;
                    this.activeId = id;
                    this.tooltip.item = found;
                    this.moveTooltip(e);
                    this.tooltip.show = true;
                },
                moveTooltip(e) {
                    const rect = this.$refs.chartContainer?.getBoundingClientRect();
                    if (!rect) return;
                    const x = (e.clientX || (e.touches && e.touches[0]?.clientX) || 0) - rect.left;
                    const y = (e.clientY || (e.touches && e.touches[0]?.clientY) || 0) - rect.top;
                    this.tooltip.x = Math.min(Math.max(x + 14, 12), rect.width - 230);
                    this.tooltip.y = Math.max(y - 115, 8);
                },
                selectItem(e, id) {
                    const found = this.items.find(i => i.id === id);
                    if (!found) return;
                    this.activeId = id;
                    this.tooltip.item = found;
                    this.moveTooltip(e);
                    this.tooltip.show = true;
                },
                clearHover() {
                    this.tooltip.show = false;
                    this.activeId = null;
                },
                formatNum(n) {
                    return Number(n || 0).toLocaleString('id-ID');
                },
                sexRatio(m, f) {
                    if (!f || f <= 0) return '0';
                    return ((m / f) * 100).toFixed(1).replace('.', ',');
                }
            }"
        >
            <!-- Judul Bagan Batang -->
            <div data-aos="fade-down" data-aos-duration="700">
                <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mb-1">STATISTIK JENIS KELAMIN</div>
                <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    Rasio Jenis Kelamin Penduduk Menurut Desa/Kelurahan di Kecamatan Mallusetasi
                </h3>
            </div>

            <!-- Legend Laki-Laki & Perempuan -->
            <div class="flex items-center justify-center gap-6 pt-1 text-xs sm:text-sm font-bold text-slate-800" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
                <div class="inline-flex items-center gap-2">
                    <span class="w-3.5 h-3.5 rounded-full bg-[#0082B9] inline-block shrink-0"></span>
                    <span>Laki-Laki</span>
                </div>
                <div class="inline-flex items-center gap-2">
                    <span class="w-3.5 h-3.5 rounded-full bg-[#FF6E8E] inline-block shrink-0"></span>
                    <span>Perempuan</span>
                </div>
            </div>

            <!-- SVG Grouped Bar Chart (Tanpa Card) -->
            <div 
                class="relative select-none overflow-x-auto no-scrollbar"
                x-ref="chartContainer"
                data-aos="fade-up"
                data-aos-duration="800"
                data-aos-delay="150"
                x-init="initChartAnim()"
                @mouseleave="clearHover()"
            >
                <svg viewBox="0 0 880 390" class="w-full min-w-[580px] h-auto max-h-[430px] mx-auto block" role="img" aria-label="Rasio Jenis Kelamin Penduduk Menurut Desa/Kelurahan di Kecamatan Mallusetasi">
                    <!-- Grid Horizontal & Angka Sumbu Y (0 s.d. 3.000) -->
                    @foreach([0, 500, 1000, 1500, 2000, 2500, 3000] as $tick)
                        @php
                            $ty = round($yBottom - (($tick / $yMax) * $plotH), 2);
                        @endphp
                        <line x1="{{ $xStart }}" y1="{{ $ty }}" x2="{{ $xStart + $plotW }}" y2="{{ $ty }}" stroke="{{ $tick === 0 ? '#CBD5E1' : '#E2E8F0' }}" stroke-width="{{ $tick === 0 ? '1.4' : '1' }}" />
                        <text 
                            x="{{ $xStart - 12 }}" 
                            y="{{ $ty + 5 }}" 
                            text-anchor="end" 
                            class="fill-slate-800 font-bold" 
                            style="font-size: 14px; font-family: 'Plus Jakarta Sans', sans-serif;"
                        >{{ number_format($tick, 0, ',', '.') }}</text>
                    @endforeach

                    <!-- Label Vertikal Sumbu Y -->
                    <text 
                        transform="rotate(-90 26 {{ ($yTop + $yBottom) / 2 }})" 
                        x="26" 
                        y="{{ ($yTop + $yBottom) / 2 }}" 
                        text-anchor="middle" 
                        class="fill-slate-900 font-extrabold" 
                        style="font-size: 15px; font-family: 'Plus Jakarta Sans', sans-serif;"
                    >Jumlah Penduduk</text>

                    <!-- Kelompok Batang Laki-Laki & Perempuan untuk 8 Desa/Kelurahan -->
                    @foreach($genderChartData as $idx => $row)
                        @php
                            $cx = $xStart + (($idx + 0.5) * $slotW);
                            $maleX = $cx - $barW - 2;
                            $femaleX = $cx + 2;
                            $maleH = ($row['male'] / $yMax) * $plotH;
                            $femaleH = ($row['female'] / $yMax) * $plotH;
                            $maleY = $yBottom - $maleH;
                            $femaleY = $yBottom - $femaleH;
                            $malePath = $roundedBarPath($maleX, $maleY, $yBottom, $barW, $barR);
                            $femalePath = $roundedBarPath($femaleX, $femaleY, $yBottom, $barW, $barR);
                        @endphp
                        <g 
                            class="cursor-pointer outline-none"
                            @mouseenter="hoverItem($event, '{{ $row['id'] }}')"
                            @mousemove="moveTooltip($event)"
                            @click="selectItem($event, '{{ $row['id'] }}')"
                            @touchstart.passive="selectItem($event, '{{ $row['id'] }}')"
                        >
                            <!-- Area Sentuh & Highlight Kolom -->
                            <rect 
                                x="{{ round($cx - ($slotW / 2) + 4, 2) }}" 
                                y="{{ $yTop - 6 }}" 
                                width="{{ round($slotW - 8, 2) }}" 
                                height="{{ $plotH + 42 }}" 
                                rx="12"
                                class="transition-all duration-150"
                                :fill="activeId === '{{ $row['id'] }}' ? 'rgba(37, 99, 235, 0.06)' : 'transparent'"
                            />

                            <!-- Batang Laki-Laki (Animasi Tumbuh dari Bawah saat Scroll) -->
                            <path 
                                d="{{ $malePath }}" 
                                fill="#0082B9"
                                style="transform-box: fill-box; transform-origin: 50% 100%; transition: transform 850ms cubic-bezier(0.22, 1, 0.36, 1) {{ $idx * 90 }}ms, opacity 350ms ease, filter 200ms ease;"
                                :style="'transform-box: fill-box; transform-origin: 50% 100%; transition: transform 850ms cubic-bezier(0.22, 1, 0.36, 1) {{ $idx * 90 }}ms, opacity 350ms ease, filter 200ms ease; transform: ' + (chartVisible ? 'scaleY(1)' : 'scaleY(0)') + '; ' + (activeId === '{{ $row['id'] }}' ? 'filter: brightness(1.08); opacity: 1;' : (activeId ? 'opacity: 0.45;' : (chartVisible ? 'opacity: 1;' : 'opacity: 0;')))"
                            />

                            <!-- Batang Perempuan (Animasi Tumbuh dari Bawah saat Scroll) -->
                            <path 
                                d="{{ $femalePath }}" 
                                fill="#FF6E8E"
                                style="transform-box: fill-box; transform-origin: 50% 100%; transition: transform 850ms cubic-bezier(0.22, 1, 0.36, 1) {{ ($idx * 90) + 70 }}ms, opacity 350ms ease, filter 200ms ease;"
                                :style="'transform-box: fill-box; transform-origin: 50% 100%; transition: transform 850ms cubic-bezier(0.22, 1, 0.36, 1) {{ ($idx * 90) + 70 }}ms, opacity 350ms ease, filter 200ms ease; transform: ' + (chartVisible ? 'scaleY(1)' : 'scaleY(0)') + '; ' + (activeId === '{{ $row['id'] }}' ? 'filter: brightness(1.05); opacity: 1;' : (activeId ? 'opacity: 0.45;' : (chartVisible ? 'opacity: 1;' : 'opacity: 0;')))"
                            />

                            <!-- Label Nama Desa/Kelurahan -->
                            <text 
                                x="{{ round($cx, 2) }}" 
                                y="{{ $yBottom + 26 }}" 
                                text-anchor="middle" 
                                class="font-extrabold transition-colors duration-150"
                                :class="activeId === '{{ $row['id'] }}' ? 'fill-blue-700' : 'fill-slate-900'"
                                style="font-size: 14px; font-family: 'Plus Jakarta Sans', sans-serif;"
                            >{{ $row['name'] }}</text>
                        </g>
                    @endforeach
                </svg>

                <!-- Floating Tooltip Saat Disentuh / Hover -->
                <div 
                    x-show="tooltip.show && tooltip.item"
                    x-cloak
                    class="pointer-events-none absolute z-30 w-56 rounded-2xl bg-[#0B2247]/95 backdrop-blur-md text-white p-3.5 shadow-xl border border-white/15 transition-all duration-100"
                    :style="'left: ' + tooltip.x + 'px; top: ' + tooltip.y + 'px;'"
                >
                    <div class="text-[10px] font-bold uppercase tracking-wider text-sky-300" x-text="tooltip.item?.type"></div>
                    <div class="text-sm font-black text-white leading-tight mb-2" x-text="(tooltip.item?.type || '') + ' ' + (tooltip.item?.name || '')"></div>
                    <div class="space-y-1.5 pt-2 border-t border-white/15 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-200">Laki-Laki</span>
                            <span class="font-extrabold text-sky-200 font-mono" x-text="formatNum(tooltip.item?.male) + ' Jiwa'"></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-200">Perempuan</span>
                            <span class="font-extrabold text-pink-200 font-mono" x-text="formatNum(tooltip.item?.female) + ' Jiwa'"></span>
                        </div>
                        <div class="flex items-center justify-between pt-1 border-t border-white/10">
                            <span class="text-slate-300">Jumlah Penduduk</span>
                            <span class="font-extrabold text-amber-300 font-mono" x-text="formatNum(tooltip.item?.total) + ' Jiwa'"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-[11px] text-slate-400 text-center mt-2">
                Sumber: BPS Kabupaten Barru
            </div>
        </div>

        <!-- Tabel 8 Desa / Kelurahan -->
        <div class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-xs" data-aos="fade-up" data-aos-duration="800">
            <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-extrabold text-slate-900 text-base">Petunjuk dan Data Wilayah</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Daftar 8 desa dan kelurahan resmi di Kecamatan Mallusetasi</p>
                </div>
                <div class="hidden sm:flex items-center gap-2">
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200 whitespace-nowrap">
                        {{ $kelCount }} Kelurahan
                    </span>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">
                        {{ $desCount }} Desa
                    </span>
                </div>
            </div>
            <div class="overflow-x-auto w-full max-w-full block">
                <table class="w-full text-left text-xs sm:text-sm min-w-[500px]">
                    <thead class="bg-[#0B2247] text-white text-xs uppercase tracking-wider font-bold">
                        <tr>
                            <th class="py-3 px-4 sm:px-6 whitespace-nowrap [overflow-wrap:normal] [word-break:normal]">Nama Wilayah</th>
                            <th class="py-3 px-3 sm:px-6 whitespace-nowrap [overflow-wrap:normal] [word-break:normal] w-28 sm:w-36">Status</th>
                            <th class="py-3 px-3 sm:px-6 whitespace-nowrap [overflow-wrap:normal] [word-break:normal] w-32 sm:w-40">Penduduk</th>
                            <th class="py-3 px-4 sm:px-6 [overflow-wrap:normal] [word-break:normal]">Pimpinan Wilayah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @if(isset($desaKelurahan) && $desaKelurahan->isNotEmpty())
                            @foreach($desaKelurahan as $idx => $d)
                                <tr class="{{ $idx % 2 == 1 ? 'bg-slate-50/50' : '' }} hover:bg-slate-50/80 transition-colors">
                                    <td class="py-3 px-4 sm:px-6 font-bold text-slate-900 whitespace-nowrap">{{ $d->nama }}</td>
                                    <td class="py-3 px-3 sm:px-6 whitespace-nowrap">
                                        <span class="inline-block px-2.5 py-1 rounded-md text-[10px] font-bold whitespace-nowrap {{ $d->status_administratif == 'Kelurahan' ? 'bg-blue-50 text-blue-700' : 'bg-emerald-50 text-emerald-700' }}">
                                            {{ $d->status_administratif }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 sm:px-6 text-slate-600 font-semibold whitespace-nowrap">{{ number_format($d->estimasi_penduduk, 0, ',', '.') }} Jiwa</td>
                                    <td class="py-3 px-4 sm:px-6 text-slate-600">{{ $d->nama_pimpinan ?? '-' }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td class="py-3.5 px-6 font-bold text-slate-900">Mallawa</td>
                                <td class="py-3.5 px-6"><span class="px-2.5 py-1 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700">Kelurahan</span></td>
                                <td class="py-3.5 px-6 text-slate-600">3.850 Jiwa</td>
                                <td class="py-3.5 px-6 text-slate-600">Lurah Mallawa</td>
                            </tr>
                            <tr class="bg-slate-50/50">
                                <td class="py-3.5 px-6 font-bold text-slate-900">Palanro</td>
                                <td class="py-3.5 px-6"><span class="px-2.5 py-1 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700">Kelurahan</span></td>
                                <td class="py-3.5 px-6 text-slate-600">4.120 Jiwa</td>
                                <td class="py-3.5 px-6 text-slate-600">Lurah Palanro</td>
                            </tr>
                            <tr>
                                <td class="py-3.5 px-6 font-bold text-slate-900">Bojo Baru</td>
                                <td class="py-3.5 px-6"><span class="px-2.5 py-1 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700">Kelurahan</span></td>
                                <td class="py-3.5 px-6 text-slate-600">3.400 Jiwa</td>
                                <td class="py-3.5 px-6 text-slate-600">Lurah Bojo Baru</td>
                            </tr>
                            <tr class="bg-slate-50/50">
                                <td class="py-3.5 px-6 font-bold text-slate-900">Cilellang</td>
                                <td class="py-3.5 px-6"><span class="px-2.5 py-1 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700">Desa</span></td>
                                <td class="py-3.5 px-6 text-slate-600">3.250 Jiwa</td>
                                <td class="py-3.5 px-6 text-slate-600">Kepala Desa Cilellang</td>
                            </tr>
                            <tr>
                                <td class="py-3.5 px-6 font-bold text-slate-900">Nepo</td>
                                <td class="py-3.5 px-6"><span class="px-2.5 py-1 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700">Desa</span></td>
                                <td class="py-3.5 px-6 text-slate-600">2.980 Jiwa</td>
                                <td class="py-3.5 px-6 text-slate-600">Kepala Desa Nepo</td>
                            </tr>
                            <tr class="bg-slate-50/50">
                                <td class="py-3.5 px-6 font-bold text-slate-900">Bojo</td>
                                <td class="py-3.5 px-6"><span class="px-2.5 py-1 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700">Desa</span></td>
                                <td class="py-3.5 px-6 text-slate-600">2.870 Jiwa</td>
                                <td class="py-3.5 px-6 text-slate-600">Kepala Desa Bojo</td>
                            </tr>
                            <tr>
                                <td class="py-3.5 px-6 font-bold text-slate-900">Kupa</td>
                                <td class="py-3.5 px-6"><span class="px-2.5 py-1 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700">Desa</span></td>
                                <td class="py-3.5 px-6 text-slate-600">2.650 Jiwa</td>
                                <td class="py-3.5 px-6 text-slate-600">Kepala Desa Kupa</td>
                            </tr>
                            <tr class="bg-slate-50/50">
                                <td class="py-3.5 px-6 font-bold text-slate-900">Manuba</td>
                                <td class="py-3.5 px-6"><span class="px-2.5 py-1 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700">Desa</span></td>
                                <td class="py-3.5 px-6 text-slate-600">2.550 Jiwa</td>
                                <td class="py-3.5 px-6 text-slate-600">Kepala Desa Manuba</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- 8. PERTANYAAN YANG SERING DIAJUKAN (FAQ)  -->
    <!-- ========================================== -->
    <section id="faq" class="space-y-6 scroll-mt-28 sm:scroll-mt-32">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4" data-aos="fade-down" data-aos-duration="600">
            <div>
                <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mb-1 flex items-center gap-2">
                    <i class="fa-regular fa-circle-question"></i>
                    <span>BANTUAN & INFORMASI PUBLIK</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Pertanyaan yang Sering Diajukan (FAQ)
                </h2>
                <p class="text-slate-500 text-sm mt-1 max-w-2xl">
                    Temukan jawaban resmi seputar alur pengajuan permohonan surat, legalitas Tanda Tangan Elektronik (TTE), persyaratan, dan layanan umum Kecamatan Mallusetasi.
                </p>
            </div>
            @if(isset($faqs) && $faqs->isNotEmpty())
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-50 text-blue-700 text-xs font-bold border border-blue-100 shrink-0 w-fit">
                    <i class="fa-solid fa-layer-group text-[10px]"></i>
                    <span>{{ $faqs->count() }} Informasi Tersedia</span>
                </span>
            @endif
        </div>

        <div class="space-y-3" x-data="{ openFaq: null }">
            @if(isset($faqs) && $faqs->isNotEmpty())
                @foreach($faqs as $idx => $faq)
                    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-2xs hover:border-blue-300 transition-colors" data-aos="fade-down" data-aos-duration="500" data-aos-delay="{{ min(($idx + 1) * 40, 240) }}">
                        <button type="button" @click="openFaq = openFaq === {{ $idx + 1 }} ? null : {{ $idx + 1 }}" class="w-full p-5 text-left font-bold text-slate-900 text-sm flex justify-between items-center gap-4 cursor-pointer">
                            <span class="flex items-center gap-2.5 flex-wrap">
                                @if(!empty($faq->kategori))
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-200/60 shrink-0">
                                        {{ $faq->kategori }}
                                    </span>
                                @endif
                                <span>{{ $faq->pertanyaan }}</span>
                            </span>
                            <i class="fa-solid fa-chevron-down text-xs text-slate-400 transition-transform shrink-0" :class="openFaq === {{ $idx + 1 }} ? 'rotate-180 text-blue-600' : ''"></i>
                        </button>
                        <div x-show="openFaq === {{ $idx + 1 }}" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" class="px-5 pb-5 text-xs text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                            {{ $faq->jawaban }}
                        </div>
                    </div>
                @endforeach
            @else
                <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-2xs" data-aos="fade-down" data-aos-duration="500" data-aos-delay="60">
                    <button type="button" @click="openFaq = openFaq === 1 ? null : 1" class="w-full p-5 text-left font-bold text-slate-900 text-sm flex justify-between items-center">
                        <span>Bagaimana cara mengajukan surat secara online?</span>
                        <i class="fa-solid fa-chevron-down text-xs text-slate-400 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="openFaq === 1" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" class="px-5 pb-5 text-xs text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                        Warga cukup membuka menu Surat, memilih jenis surat yang dibutuhkan, melengkapi identitas NIK dan berkas persyaratan, lalu menekan tombol kirim. Kode tracking akan diterbitkan otomatis.
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-2xs" data-aos="fade-down" data-aos-duration="500" data-aos-delay="120">
                    <button type="button" @click="openFaq = openFaq === 2 ? null : 2" class="w-full p-5 text-left font-bold text-slate-900 text-sm flex justify-between items-center">
                        <span>Apakah dokumen surat dilengkapi tanda tangan sah?</span>
                        <i class="fa-solid fa-chevron-down text-xs text-slate-400 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="openFaq === 2" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" class="px-5 pb-5 text-xs text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                        Ya, setiap surat resmi yang diterbitkan dilengkapi dengan barcode Tanda Tangan Elektronik (TTE) Camat yang dapat divalidasi keasliannya melalui sistem verifikasi publik.
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-2xs" data-aos="fade-down" data-aos-duration="500" data-aos-delay="180">
                    <button type="button" @click="openFaq = openFaq === 3 ? null : 3" class="w-full p-5 text-left font-bold text-slate-900 text-sm flex justify-between items-center">
                        <span>Berapa lama proses verifikasi pengajuan surat?</span>
                        <i class="fa-solid fa-chevron-down text-xs text-slate-400 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="openFaq === 3" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" class="px-5 pb-5 text-xs text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                        Rata-rata pemrosesan surat memerlukan waktu 1 hingga 2 hari kerja setelah dokumen persyaratan diperiksa dan disetujui oleh admin kecamatan.
                    </div>
                </div>
            @endif
        </div>
    </section>

</div>
@endsection
