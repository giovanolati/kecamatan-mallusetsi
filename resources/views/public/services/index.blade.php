@extends('layouts.public')

@section('title', 'Pelayanan Surat Mandiri Online - Kecamatan Mallusetasi')
@section('meta_description', 'Layanan pengajuan surat keterangan mandiri secara daring di Kantor Kecamatan Mallusetasi meliputi Rekomendasi Nikah dan Izin Penggunaan Fasilitas Umum dengan Tanda Tangan Elektronik (TTE).')
@section('meta_keywords', 'Pelayanan Surat Online Mallusetasi, Rekomendasi Nikah Kecamatan, Izin Fasilitas Umum, Tanda Tangan Elektronik, Tanda Tangan Elektronik (TTE) Kecamatan Mallusetasi, Administrasi Kecamatan Barru')
@section('markdown_url', route('seo.md.services.index'))

@push('structured_data')
@php
    $servicePageSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        'url' => route('services.index'),
        'name' => 'Pelayanan Surat Mandiri Online - Kecamatan Mallusetasi',
        'description' => 'Formulir pengajuan surat keterangan resmi secara online dilengkapi pengesahan Tanda Tangan Elektronik (TTE) Kecamatan Mallusetasi.',
        'inLanguage' => 'id-ID',
        'isPartOf' => ['@id' => url('/#website')],
    ];
    $govServiceSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'GovernmentService',
        'name' => 'Layanan Persuratan Online Kecamatan Mallusetasi',
        'serviceType' => 'Rekomendasi Nikah & Izin Penggunaan Fasilitas Umum',
        'provider' => ['@id' => url('/#organization')],
        'url' => route('services.index'),
        'areaServed' => [
            '@type' => 'AdministrativeArea',
            'name' => 'Kecamatan Mallusetasi, Kabupaten Barru',
        ],
    ];
    $servicesBreadcrumb = app(\App\Services\SeoContentService::class)->breadcrumbSchema([
        ['name' => 'Beranda', 'url' => route('home')],
        ['name' => 'Pelayanan Surat Online', 'url' => route('services.index')],
    ]);
@endphp
<script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($servicePageSchema) !!}</script>
<script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($govServiceSchema) !!}</script>
<script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($servicesBreadcrumb) !!}</script>
@endpush

@section('content')

@php
    $heroBg = ($profil->hero_slides_data[0]['image_url'] ?? ($profile->hero_slides_data[0]['image_url'] ?? null)) 
        ?: asset('images/hero/kantor-camat.jpg');
@endphp

<!-- ========================================== -->
<!-- 1. HERO SECTION (FOTO KANTOR KECAMATAN DI BELAKANG CARD) -->
<!-- ========================================== -->
<section class="relative w-full overflow-hidden bg-[#030D1B] pt-10 sm:pt-14 lg:pt-16 pb-16 sm:pb-20 lg:pb-24">
    <!-- Foto Kantor Kecamatan di Belakang Card (Full Width Sesuai Laman Profil & Berita) -->
    <div 
        class="absolute inset-0 z-0 bg-cover bg-center pointer-events-none transform scale-105 transition-transform duration-1000"
        style="background-image: url('{{ $heroBg }}');"
    ></div>

    <!-- Gradient Vignette Sesuai Hero Profil & Berita (Transparan Elegan agar Foto Terlihat Alami) -->
    <div class="absolute inset-0 z-0 bg-gradient-to-r from-[#030D1B]/85 via-[#071D3E]/55 to-[#030D1B]/80 pointer-events-none"></div>
    <div class="absolute inset-0 z-0 bg-gradient-to-b from-[#030D1B]/50 via-transparent to-transparent pointer-events-none"></div>

    <!-- Ambient Glow Sudut Sesuai Hero Profil & Berita -->
    <div class="absolute -top-32 -left-32 w-80 h-80 bg-blue-600/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-80 h-80 bg-sky-400/15 rounded-full blur-3xl pointer-events-none"></div>

    <!-- Container Utama: Card Glassmorphism Lebih Bening di Atas Foto Kantor Kecamatan -->
    <div class="relative z-20 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div 
            class="backdrop-blur-2xl bg-white/[0.06] hover:bg-white/[0.09] border border-white/20 sm:border-white/25 rounded-3xl sm:rounded-[32px] p-6 sm:p-10 lg:p-12 text-white shadow-2xl relative overflow-hidden transition-all duration-500"
            data-aos="fade-down" 
            data-aos-duration="800"
        >
            <!-- Glare Sheen Line Atas (Ciri Khas Glassmorphism Beranda, Profil & Berita) -->
            <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-white/50 to-transparent z-10 pointer-events-none"></div>

            <div class="space-y-4 sm:space-y-5 max-w-3xl relative z-10">
                <!-- Breadcrumbs Glass Badge (Sesuai Style Pill Profil & Berita) -->
                <div>
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-[11px] font-bold text-sky-300 shadow-xs">
                        <a href="{{ route('home') }}" class="hover:text-white transition-colors flex items-center gap-1.5">
                            <i class="fa-solid fa-house text-[10px]"></i>
                            <span>BERANDA</span>
                        </a>
                        <span class="text-white/40">/</span>
                        <span class="text-sky-300 font-extrabold tracking-wider">LAYANAN SURAT</span>
                    </div>
                </div>

                <!-- Headline -->
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-[1.15] drop-shadow-md">
                    Layanan Persuratan Online<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-white via-sky-200 to-sky-300">Berbasis Tanda Tangan Elektronik (TTE) Sah</span>
                </h1>

                <!-- Deskripsi Subjudul -->
                <p class="text-slate-200 text-sm sm:text-base leading-relaxed max-w-2xl font-normal drop-shadow-sm">
                    Ajukan permohonan surat rekomendasi nikah, dispensasi, izin fasilitas umum, dan legalisasi resmi secara mandiri tanpa harus antre di kantor kecamatan.
                </p>

                <!-- Badges Informasi (Glassmorphism Pills Sesuai Profil & Berita) -->
                <div class="pt-2 flex flex-wrap items-center gap-2.5">
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-600/85 hover:bg-blue-600 text-white font-bold text-xs shadow-md shadow-blue-900/30 backdrop-blur-md border border-white/20 transition-all cursor-default">
                        <i class="fa-solid fa-landmark text-sky-200 text-xs" aria-hidden="true"></i>
                        <span>Pelayanan Administrasi Terpadu</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 text-xs font-semibold text-slate-100 shadow-xs">
                        <i class="fa-solid fa-file-signature text-emerald-300 text-xs" aria-hidden="true"></i>
                        <span>Tanda Tangan Elektronik (TTE) Sah</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 text-xs font-semibold text-slate-100 shadow-xs">
                        <i class="fa-solid fa-bolt text-amber-300 text-xs" aria-hidden="true"></i>
                        <span>Cepat &amp; Mandiri</span>
                    </span>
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

<!-- ========================================== -->
<!-- 2. KONTEN & FORMULIR PENGAJUAN             -->
<!-- ========================================== -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12 space-y-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Kolom Kiri: Panduan & Kotak Lacak Cepat (4 Kolom) -->
        <div class="lg:col-span-4 space-y-6">

            <!-- Card Panduan Ketentuan -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-xs space-y-4" data-aos="fade-right" data-aos-duration="700" data-aos-delay="100">
                <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest">
                    KETENTUAN PELAYANAN
                </div>
                <h3 class="font-extrabold text-slate-900 text-base">
                    Petunjuk Pengajuan Surat
                </h3>

                <ul class="space-y-3.5 text-xs text-slate-600 leading-relaxed">
                    <li class="flex items-start gap-3">
                        <div class="w-5 h-5 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <span>Pemohon merupakan warga berdomisili di salah satu dari <strong>3 Kelurahan</strong> atau <strong>5 Desa</strong> di Kecamatan Mallusetasi.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-5 h-5 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <span>Gunakan <strong>Nomor WhatsApp aktif</strong> untuk menerima notifikasi berkas dan tautan unduh surat selesai.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-5 h-5 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <span>Setelah mengirim formulir, sistem akan otomatis menerbitkan <strong>Kode Tracking</strong> (contoh: <code class="font-mono font-bold text-blue-600">MLS-202611-001</code>).</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-5 h-5 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 mt-0.5 font-bold text-[10px]">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <span>Surat resmi yang disetujui dilengkapi <strong>Barcode Tanda Tangan Elektronik (TTE) Camat</strong> yang dapat langsung dicetak atau diunduh format PDF resmi.</span>
                    </li>
                </ul>
            </div>

            <!-- Card Lacak Status Cepat -->
            <div class="bg-[#0B2247] rounded-3xl p-6 sm:p-7 text-white shadow-lg space-y-4 relative overflow-hidden" data-aos="fade-right" data-aos-duration="700" data-aos-delay="200">
                <div class="absolute -right-8 -bottom-8 w-32 h-32 rounded-full bg-[#163D73]/60 pointer-events-none"></div>

                <div class="relative z-10 space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-white/10 text-sky-400 flex items-center justify-center text-lg">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <h4 class="font-extrabold text-white text-base">
                        Sudah Pernah Mengajukan?
                    </h4>
                    <p class="text-slate-300 text-xs leading-relaxed">
                        Pantau progres verifikasi berkas permohonan surat Anda secara realtime menggunakan kode tracking.
                    </p>
                </div>

                <div class="relative z-10 pt-2">
                    <a href="{{ route('services.track') }}" class="w-full py-3 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs text-center transition-colors shadow-md flex items-center justify-center gap-2">
                        <span>Buka Halaman Lacak Surat</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
            </div>

            <!-- Card Jam Kerja Pelayanan -->
            <div class="bg-[#F8FAFC] rounded-3xl border border-slate-200 p-6 text-xs text-slate-600 space-y-2" data-aos="fade-right" data-aos-duration="700" data-aos-delay="300">
                <div class="font-bold text-slate-900 text-sm flex items-center gap-2">
                    <i class="fa-regular fa-clock text-blue-600"></i>
                    <span>Waktu Verifikasi Berkas</span>
                </div>
                <p>Senin – Jumat: 08.00 – 15.30 WITA</p>
                <p class="text-slate-400 text-[11px]">Pengajuan di luar jam operasional akan diverifikasi pada hari kerja berikutnya.</p>
            </div>

        </div>

        <!-- Kolom Kanan: Formulir Pengajuan (8 Kolom) -->
        <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200 p-6 sm:p-10 shadow-xs space-y-8" data-aos="fade-left" data-aos-duration="800" data-aos-delay="150"
             x-data="{
                isSubmitting: false,
                selectedType: '{{ old('service_type', 'rekomendasi_nikah') }}',
                districtCode: '7310050',
                districtName: 'Kecamatan Mallusetasi'
             }">
            
            <div class="border-b border-slate-100 pb-5">
                <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mb-1">FORMULIR PENGAJUAN</div>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                    Ajukan Permohonan Surat
                </h2>
                <p class="text-slate-500 text-xs sm:text-sm mt-0.5">
                    Pastikan seluruh data yang diisikan telah sesuai dengan data kependudukan resmi.
                </p>
            </div>

            {{-- ========================================================================= --}}
            {{-- STATUS AUTENTIKASI & KELENGKAPAN PROFIL PEMOHON SURAT                    --}}
            {{-- ========================================================================= --}}
            @guest
                <div id="service_auth_status_banner" class="p-5 sm:p-6 rounded-2xl bg-amber-500/10 border-2 border-amber-500/30 text-amber-950 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-start gap-3.5">
                        <div class="w-11 h-11 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-md shadow-amber-500/20 text-lg">
                            <i class="fa-solid fa-user-lock"></i>
                        </div>
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-amber-500 text-white">Wajib Masuk</span>
                                <h4 class="font-extrabold text-sm sm:text-base text-amber-950">Pengajuan Surat Wajib Masuk atau Membuat Akun</h4>
                            </div>
                            <p class="text-xs text-amber-800/95 mt-1 leading-relaxed">
                                Untuk menjaga keabsahan hukum, penerbitan Tanda Tangan Elektronik (TTE), serta pemantauan dokumen resmi, Anda wajib masuk ke akun warga terlebih dahulu sebelum mengajukan surat.
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5 shrink-0 self-stretch sm:self-end md:self-center">
                        <a href="{{ route('login', ['redirect' => route('services.index')]) }}" class="flex-1 sm:flex-none px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-xs flex items-center justify-center gap-2">
                            <i class="fa-solid fa-right-to-bracket"></i>
                            <span>Masuk Akun</span>
                        </a>
                        <a href="{{ route('register') }}" class="flex-1 sm:flex-none px-5 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-bold transition shadow-2xs flex items-center justify-center gap-2">
                            <i class="fa-solid fa-user-plus text-blue-600"></i>
                            <span>Daftar Akun</span>
                        </a>
                    </div>
                </div>
            @else
                @if(!$isProfileComplete)
                    <div id="service_auth_status_banner" class="p-5 sm:p-6 rounded-2xl bg-rose-500/10 border-2 border-rose-500/30 text-rose-950 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="flex items-start gap-3.5">
                            <div class="w-11 h-11 rounded-xl bg-rose-600 text-white flex items-center justify-center shrink-0 shadow-md shadow-rose-500/20 text-lg">
                                <i class="fa-solid fa-id-card"></i>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-rose-600 text-white">Profil Belum Lengkap</span>
                                    <h4 class="font-extrabold text-sm sm:text-base text-rose-950">Lengkapi Profil Kependudukan Terlebih Dahulu</h4>
                                </div>
                                <p class="text-xs text-rose-800/95 mt-1 leading-relaxed">
                                    Sebelum mengajukan permohonan surat, silakan lengkapi data kependudukan berikut: <strong class="underline">{{ implode(', ', $missingFields) }}</strong>.
                                </p>
                            </div>
                        </div>
                        <div class="shrink-0 self-stretch sm:self-end md:self-center">
                            <a href="{{ route('account.profile') }}" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition shadow-xs flex items-center justify-center gap-2">
                                <i class="fa-solid fa-user-pen"></i>
                                <span>Lengkapi Profil Sekarang</span>
                            </a>
                        </div>
                    </div>
                @elseif(!($isVerified ?? false))
                    @if(($user->masyarakat?->status_verifikasi ?? '') === 'perlu_perbaikan')
                        <div id="service_auth_status_banner" class="p-5 sm:p-6 rounded-2xl bg-rose-500/10 border-2 border-rose-500/30 text-rose-950 flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="flex items-start gap-4">
                                <div class="w-11 h-11 rounded-xl bg-rose-600 text-white flex items-center justify-center shrink-0 shadow-sm text-lg">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                </div>
                                <div class="space-y-1">
                                    <h4 class="text-sm font-black text-rose-950">Akun Anda Perlu Perbaikan</h4>
                                    <p class="text-xs text-rose-900/90 leading-relaxed">
                                        @if(!empty($user->masyarakat?->catatan_verifikasi))
                                            <strong>Keterangan perbaikan dari Admin:</strong> {{ $user->masyarakat->catatan_verifikasi }}
                                        @else
                                            Data profil atau foto KTP Anda perlu diperbaiki sebelum akun dapat diverifikasi oleh Admin Kecamatan Mallusetasi.
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <a href="{{ route('account.profile') }}" class="shrink-0 inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-sm transition-all">
                                <i class="fa-solid fa-pen-to-square"></i>
                                <span>Perbaiki Profil Sekarang</span>
                            </a>
                        </div>
                    @else
                        <div id="service_auth_status_banner" class="p-5 sm:p-6 rounded-2xl bg-amber-500/10 border-2 border-amber-500/30 text-amber-950 flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="flex items-start gap-4">
                                <div class="w-11 h-11 rounded-xl bg-amber-600 text-white flex items-center justify-center shrink-0 shadow-sm text-lg">
                                    <i class="fa-solid fa-hourglass-half"></i>
                                </div>
                                <div class="space-y-1">
                                    <h4 class="text-sm font-black text-amber-950">Menunggu Verifikasi Admin Kecamatan</h4>
                                    <p class="text-xs text-amber-900/90 leading-relaxed">
                                        Profil data kependudukan Anda sudah lengkap, namun akun Anda masih dalam proses verifikasi oleh Admin Kecamatan Mallusetasi. Anda baru dapat mengajukan permohonan surat setelah akun terverifikasi.
                                    </p>
                                </div>
                            </div>
                            <a href="{{ route('account.profile') }}" class="shrink-0 inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs shadow-sm transition-all">
                                <i class="fa-solid fa-user-check"></i>
                                <span>Lihat Profil Saya</span>
                            </a>
                        </div>
                    @endif
                @else
                    <div id="service_auth_status_banner" class="p-4 sm:p-5 rounded-2xl bg-emerald-500/10 border border-emerald-500/25 text-emerald-950 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3.5">
                            <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-sm text-base">
                                <i class="fa-solid fa-circle-check"></i>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="text-xs font-black text-emerald-950">{{ $user->nama ?: $user->name }}</span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-600 text-white">NIK Terdaftar</span>
                                    <span class="text-[11px] text-emerald-800 font-mono">({{ $user->nik }})</span>
                                </div>
                                <div class="text-[11px] text-emerald-800/80 mt-0.5">
                                    Domisili: <span class="font-semibold">{{ $user->desa_kelurahan }}</span> | WhatsApp: <span class="font-semibold">{{ $user->no_wa }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endguest

            <form action="{{ route('services.store') }}" method="POST" enctype="multipart/form-data" @submit="isSubmitting = true" data-loading data-loading-title="Mengirim Permohonan Surat..." data-loading-message="Dokumen persyaratan dan data Anda sedang diunggah ke sistem. Mohon tidak menutup halaman ini." class="space-y-6">
                @csrf

                <!-- ================= 1. PILIH JENIS LAYANAN SURAT (DROPDOWN) ================= -->
                <div id="service_type_section" class="space-y-2">
                    <label for="service_type" class="block text-xs font-bold text-slate-800 uppercase tracking-wider">
                        1. Pilih Jenis Layanan Surat <span class="text-rose-500">*</span>
                    </label>
                    <select name="service_type" id="service_type" x-model="selectedType" required class="w-full rounded-xl border border-blue-200/80 bg-white px-4 py-3 text-xs sm:text-sm font-semibold text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 shadow-xs transition-all">
                        <option value="rekomendasi_nikah">Rekomendasi Nikah</option>
                        <option value="izin_fasilitas_umum">Izin Penggunaan Fasilitas Umum</option>
                    </select>
                </div>

                <!-- ================= 2. FORM ISIAN: REKOMENDASI NIKAH ================= -->
                <div id="service_fields_nikah" x-show="selectedType === 'rekomendasi_nikah'" class="space-y-4 pt-2">
                    <div class="border-b border-slate-100 pb-2">
                        <h3 class="text-sm font-extrabold text-blue-700 uppercase tracking-wider">
                            Isian Formulir Rekomendasi Nikah
                        </h3>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Nama Lengkap -->
                        <div class="sm:col-span-2 space-y-1">
                            <label for="applicant_name_nikah" class="block text-xs font-semibold text-slate-700">
                                Nama Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="applicant_name" id="applicant_name_nikah" :required="selectedType === 'rekomendasi_nikah'" :disabled="selectedType !== 'rekomendasi_nikah'" value="{{ old('applicant_name', $user?->nama ?: $user?->name) }}" placeholder="Nama lengkap sesuai identitas / KTP" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                        </div>

                        <!-- Tempat Lahir -->
                        <div class="space-y-1">
                            <label for="birth_place" class="block text-xs font-semibold text-slate-700">
                                Tempat Lahir <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="birth_place" id="birth_place" :required="selectedType === 'rekomendasi_nikah'" :disabled="selectedType !== 'rekomendasi_nikah'" value="{{ old('birth_place', $user?->tempat_lahir) }}" placeholder="Contoh: Palanro / Barru" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                        </div>

                        <!-- Tanggal Lahir -->
                        <div class="space-y-1">
                            <label for="birth_date" class="block text-xs font-semibold text-slate-700">
                                Tanggal Lahir <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" name="birth_date" id="birth_date" :required="selectedType === 'rekomendasi_nikah'" :disabled="selectedType !== 'rekomendasi_nikah'" value="{{ old('birth_date', $user?->tanggal_lahir?->format('Y-m-d')) }}" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                        </div>

                        <!-- Agama -->
                        <div class="space-y-1">
                            <label for="religion" class="block text-xs font-semibold text-slate-700">
                                Agama <span class="text-rose-500">*</span>
                            </label>
                            <select name="religion" id="religion" :required="selectedType === 'rekomendasi_nikah'" :disabled="selectedType !== 'rekomendasi_nikah'" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                                <option value="">-- Pilih Agama --</option>
                                @php $selAgama = old('religion', $user?->agama ?? 'Islam'); @endphp
                                <option value="Islam" {{ $selAgama == 'Islam' ? 'selected' : '' }}>Islam</option>
                                <option value="Kristen Protestan" {{ $selAgama == 'Kristen Protestan' ? 'selected' : '' }}>Kristen Protestan</option>
                                <option value="Katolik" {{ $selAgama == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                <option value="Hindu" {{ $selAgama == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                <option value="Buddha" {{ $selAgama == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                <option value="Khonghucu" {{ $selAgama == 'Khonghucu' ? 'selected' : '' }}>Khonghucu</option>
                            </select>
                        </div>

                        <!-- Pekerjaan -->
                        <div class="space-y-1">
                            <label for="job" class="block text-xs font-semibold text-slate-700">
                                Pekerjaan <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="job" id="job" :required="selectedType === 'rekomendasi_nikah'" :disabled="selectedType !== 'rekomendasi_nikah'" value="{{ old('job', $user?->pekerjaan) }}" placeholder="Contoh: Wiraswasta / PNS / Petani" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                        </div>

                        <!-- Kecamatan (Tetap) -->
                        <div class="sm:col-span-1 space-y-1">
                            <label class="block text-xs font-semibold text-slate-700">
                                Kecamatan (Tetap) <span class="text-rose-500">*</span>
                            </label>
                            <div class="flex items-center w-full rounded-xl border border-blue-200/90 bg-blue-50/50 px-4 py-2.5 text-xs sm:text-sm text-slate-800 font-semibold select-none shadow-2xs">
                                <span>Kecamatan Mallusetasi</span>
                            </div>
                            <input type="hidden" name="district" value="Kecamatan Mallusetasi">
                            <input type="hidden" name="district_code" value="7310050">
                        </div>

                        <!-- Asal Kelurahan / Desa -->
                        <div class="sm:col-span-1 space-y-1">
                            <label for="village_id_nikah" class="block text-xs font-semibold text-slate-700">
                                Asal Kelurahan / Desa <span class="text-rose-500">*</span>
                            </label>
                            <select name="village_id" id="village_id_nikah" :required="selectedType === 'rekomendasi_nikah'" :disabled="selectedType !== 'rekomendasi_nikah'" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                                <option value="">-- Pilih Asal Kelurahan/Desa --</option>
                                @foreach($villages as $v)
                                    <option value="{{ $v->id }}" {{ (old('village_id') == $v->id || (isset($user) && (str_contains(strtolower($user->desa_kelurahan ?? ''), strtolower($v->name)) || ($user->desa_kelurahan ?? '') == $v->name))) ? 'selected' : '' }}>
                                        {{ $v->type }} {{ $v->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Alamat Lengkap -->
                        <div class="sm:col-span-2 space-y-1">
                            <label for="address_nikah" class="block text-xs font-semibold text-slate-700">
                                Alamat <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="address" id="address_nikah" :required="selectedType === 'rekomendasi_nikah'" :disabled="selectedType !== 'rekomendasi_nikah'" value="{{ old('address', $user?->alamat) }}" placeholder="Nama jalan, RT/RW, Dusun/Lingkungan tempat tinggal saat ini..." class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                        </div>

                        <!-- Tempat Lokasi Pernikahan -->
                        <div class="sm:col-span-2 space-y-1">
                            <label for="marriage_location" class="block text-xs font-semibold text-slate-700">
                                Tempat Lokasi Pernikahan <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="marriage_location" id="marriage_location" :required="selectedType === 'rekomendasi_nikah'" :disabled="selectedType !== 'rekomendasi_nikah'" value="{{ old('marriage_location') }}" placeholder="Contoh: KUA Mallusetasi / Kediaman Mempelai di Kelurahan Palanro" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                        </div>
                    </div>
                </div>

                <!-- ================= 3. FORM ISIAN: IZIN FASILITAS UMUM ================= -->
                <div id="service_fields_fasilitas" x-show="selectedType === 'izin_fasilitas_umum'" x-cloak class="space-y-4 pt-2">
                    <div class="border-b border-slate-100 pb-2">
                        <h3 class="text-sm font-extrabold text-blue-700 uppercase tracking-wider">
                            Isian Formulir Izin Penggunaan Fasilitas Umum
                        </h3>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Nama Lengkap -->
                        <div class="sm:col-span-2 space-y-1">
                            <label for="applicant_name_fasilitas" class="block text-xs font-semibold text-slate-700">
                                Nama Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="applicant_name" id="applicant_name_fasilitas" :required="selectedType === 'izin_fasilitas_umum'" :disabled="selectedType !== 'izin_fasilitas_umum'" value="{{ old('applicant_name', $user?->nama ?: $user?->name) }}" placeholder="Nama penanggung jawab / pemohon izin" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                        </div>

                        <!-- Kecamatan (Tetap) -->
                        <div class="sm:col-span-1 space-y-1">
                            <label class="block text-xs font-semibold text-slate-700">
                                Kecamatan (Tetap) <span class="text-rose-500">*</span>
                            </label>
                            <div class="flex items-center w-full rounded-xl border border-blue-200/90 bg-blue-50/50 px-4 py-2.5 text-xs sm:text-sm text-slate-800 font-semibold select-none shadow-2xs">
                                <span>Kecamatan Mallusetasi</span>
                            </div>
                            <input type="hidden" name="district" value="Kecamatan Mallusetasi">
                            <input type="hidden" name="district_code" value="7310050">
                        </div>

                        <!-- Asal Kelurahan / Desa -->
                        <div class="sm:col-span-1 space-y-1">
                            <label for="village_id_fasilitas" class="block text-xs font-semibold text-slate-700">
                                Asal Kelurahan / Desa <span class="text-rose-500">*</span>
                            </label>
                            <select name="village_id" id="village_id_fasilitas" :required="selectedType === 'izin_fasilitas_umum'" :disabled="selectedType !== 'izin_fasilitas_umum'" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                                <option value="">-- Pilih Asal Kelurahan/Desa --</option>
                                @foreach($villages as $v)
                                    <option value="{{ $v->id }}" {{ (old('village_id') == $v->id || (isset($user) && (str_contains(strtolower($user->desa_kelurahan ?? ''), strtolower($v->name)) || ($user->desa_kelurahan ?? '') == $v->name))) ? 'selected' : '' }}>
                                        {{ $v->type }} {{ $v->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Jenis Fasilitas Diminta -->
                        <div class="sm:col-span-2 space-y-1">
                            <label for="facility_type" class="block text-xs font-semibold text-slate-700">
                                Jenis Fasilitas diminta <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="facility_type" id="facility_type" :required="selectedType === 'izin_fasilitas_umum'" :disabled="selectedType !== 'izin_fasilitas_umum'" value="{{ old('facility_type') }}" placeholder="Contoh: Lapangan Sepak Bola Palanro / Aula Kantor Camat / Lapangan Tenis" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                        </div>

                        <!-- Hari / Tanggal Penggunaan -->
                        <div class="space-y-1">
                            <label for="usage_date" class="block text-xs font-semibold text-slate-700">
                                Hari / Tanggal Penggunaan <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" name="usage_date" id="usage_date" :required="selectedType === 'izin_fasilitas_umum'" :disabled="selectedType !== 'izin_fasilitas_umum'" value="{{ old('usage_date') }}" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                        </div>

                        <!-- Waktu Penggunaan -->
                        <div class="space-y-1">
                            <label for="usage_time" class="block text-xs font-semibold text-slate-700">
                                Waktu Penggunaan <span class="text-rose-500">*</span>
                            </label>
                            <input type="time" name="usage_time" id="usage_time" :required="selectedType === 'izin_fasilitas_umum'" :disabled="selectedType !== 'izin_fasilitas_umum'" value="{{ old('usage_time') }}" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                        </div>

                        <!-- Tempat -->
                        <div class="sm:col-span-2 space-y-1">
                            <label for="facility_location" class="block text-xs font-semibold text-slate-700">
                                Tempat <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="facility_location" id="facility_location" :required="selectedType === 'izin_fasilitas_umum'" :disabled="selectedType !== 'izin_fasilitas_umum'" value="{{ old('facility_location') }}" placeholder="Contoh: Lapangan Utama Palanro, Kelurahan Palanro" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                        </div>

                        <!-- Uraian Keperluan Penggunaan -->
                        <div class="sm:col-span-2 space-y-1">
                            <label for="purpose_description" class="block text-xs font-semibold text-slate-700">
                                Uraian Keperluan Penggunaan <span class="text-rose-500">*</span>
                            </label>
                            <textarea name="purpose_description" id="purpose_description" rows="3" :required="selectedType === 'izin_fasilitas_umum'" :disabled="selectedType !== 'izin_fasilitas_umum'" placeholder="Jelaskan maksud dan tujuan kegiatan, perkiraan jumlah peserta, dsb..." class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">{{ old('purpose_description') }}</textarea>
                        </div>

                        <!-- Nomor & Tanggal Surat Permohonan Pemohon (Sesuai Template Persetujuan Fasilitas) -->
                        <div class="space-y-1">
                            <label for="reference_number" class="block text-xs font-semibold text-slate-700">
                                Nomor Surat Permohonan <span class="text-slate-400 font-normal lowercase">(opsional / dari panitia)</span>
                            </label>
                            <input type="text" name="reference_number" id="reference_number" :disabled="selectedType !== 'izin_fasilitas_umum'" value="{{ old('reference_number') }}" placeholder="Contoh: 012/PAN-HUT/XI/2026" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                        </div>

                        <div class="space-y-1">
                            <label for="reference_date" class="block text-xs font-semibold text-slate-700">
                                Tanggal Surat Permohonan <span class="text-slate-400 font-normal lowercase">(opsional)</span>
                            </label>
                            <input type="date" name="reference_date" id="reference_date" :disabled="selectedType !== 'izin_fasilitas_umum'" value="{{ old('reference_date') }}" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                        </div>
                    </div>
                </div>

                <!-- ================= 4. KONTAK & LAMPIRAN BERKAS ================= -->
                <div class="space-y-4 pt-4 border-t border-slate-100">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Nomor WhatsApp -->
                        <div id="service_phone_section" class="sm:col-span-2 space-y-1">
                            <label for="phone_number" class="block text-xs font-semibold text-slate-700">
                                Nomor WhatsApp Aktif <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" pattern="[0-9]*" name="phone_number" id="phone_number" value="{{ old('phone_number', $user?->no_wa) }}" required placeholder="Contoh: 081242334455" oninput="this.value = this.value.replace(/[^0-9]/g, '');" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 font-mono transition-all">
                            <p class="text-[11px] text-slate-400">Digunakan untuk menerima notifikasi berkas dan tautan unduh surat selesai.</p>
                            <p id="phone_changed_notice" class="hidden text-[11px] text-emerald-700 font-medium mt-1">
                                <i class="fa-brands fa-whatsapp mr-1"></i>Nomor WhatsApp berbeda dengan profil — notifikasi surat <strong>wajib dikirim</strong> ke nomor ini (pengaturan notifikasi WA di profil hanya berlaku untuk nomor profil).
                            </p>
                        </div>
                    </div>

                    <!-- Upload Berkas Lampiran -->
                    <div id="service_attachment_section" class="space-y-2 pt-2" x-data="{
                        fileName: '',
                        fileSize: '',
                        isImage: false,
                        previewUrl: '',
                        handleFile(event) {
                            const file = event.target.files[0];
                            if (!file) return;
                            this.fileName = file.name;
                            this.fileSize = (file.size / 1024 / 1024).toFixed(2) + ' MB';
                            this.isImage = file.type.startsWith('image/');
                            if (this.isImage) {
                                const reader = new FileReader();
                                reader.onload = (e) => { this.previewUrl = e.target.result; };
                                reader.readAsDataURL(file);
                            } else {
                                this.previewUrl = '';
                            }
                        },
                        clearFile() {
                            this.fileName = '';
                            this.fileSize = '';
                            this.isImage = false;
                            this.previewUrl = '';
                            const input = document.getElementById('attachment');
                            if (input) input.value = '';
                        }
                    }">
                        <label for="attachment" class="block text-xs font-semibold text-slate-700">
                            Upload Berkas Persyaratan / Foto KTP / Surat Pengantar
                            <span id="attachment_label_required" class="hidden">
                                <span class="text-rose-500">*</span>
                                <span class="text-rose-600 font-bold text-[11px] ml-1">(wajib karena Nama / No. WhatsApp diubah)</span>
                            </span>
                            <span id="attachment_label_optional" class="text-slate-400 font-normal lowercase ml-1">(opsional)</span>
                        </label>
                        <div id="attachment_dropzone" class="border-2 border-dashed rounded-2xl p-6 text-center transition-all relative"
                             :class="fileName ? 'border-emerald-300 bg-emerald-50/40' : 'border-blue-200 bg-blue-50/40 hover:bg-blue-50/70 cursor-pointer'">
                            <input type="file" name="attachment" id="attachment" accept=".jpg,.jpeg,.png,.pdf" @change="handleFile($event)" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <template x-if="!fileName">
                                <div class="flex items-center justify-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl shrink-0">
                                        <i class="fa-solid fa-cloud-arrow-up"></i>
                                    </div>
                                    <div class="text-left">
                                        <div class="text-xs font-bold text-blue-700">Pilih berkas atau tarik ke sini</div>
                                        <div class="text-[11px] text-slate-500 mt-0.5">JPG, PNG, atau PDF (Maksimal 5 MB)</div>
                                    </div>
                                </div>
                            </template>
                            <template x-if="fileName">
                                <div class="flex items-center justify-between gap-4 relative z-20">
                                    <div class="flex items-center gap-3 text-left min-w-0">
                                        <template x-if="isImage && previewUrl">
                                            <img :src="previewUrl" alt="Pratinjau lampiran" class="w-12 h-12 rounded-xl object-cover border border-emerald-200 shrink-0 bg-white">
                                        </template>
                                        <template x-if="!isImage">
                                            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl shrink-0">
                                                <i class="fa-solid fa-file-pdf"></i>
                                            </div>
                                        </template>
                                        <div class="min-w-0">
                                            <div class="text-xs font-bold text-emerald-900 truncate" x-text="fileName"></div>
                                            <div class="text-[11px] text-emerald-700 mt-0.5" x-text="'Siap diunggah • ' + fileSize"></div>
                                        </div>
                                    </div>
                                    <button type="button" @click.stop="clearFile()" class="px-3 py-1.5 rounded-xl bg-white border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-bold shrink-0 cursor-pointer">
                                        <i class="fa-solid fa-xmark mr-1"></i> Hapus
                                    </button>
                                </div>
                            </template>
                        </div>
                        @error('attachment')
                            <p class="text-xs text-rose-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Tombol Submit / Tombol Aksi Autentikasi -->
                <div id="service_submit_section" class="pt-4 border-t border-slate-100">
                    @guest
                        <a href="{{ route('login', ['redirect' => route('services.index')]) }}" class="w-full px-8 py-3.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-sm shadow-md shadow-amber-500/20 transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-lock text-xs"></i>
                            <span>Masuk Akun untuk Mengajukan Surat</span>
                        </a>
                    @else
                        @if(!$isProfileComplete)
                            <a href="{{ route('account.profile') }}" class="w-full px-8 py-3.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-sm shadow-md shadow-rose-500/20 transition-all flex items-center justify-center gap-2">
                                <i class="fa-solid fa-id-card text-xs"></i>
                                <span>Lengkapi Profil untuk Mengajukan Surat</span>
                            </a>
                        @elseif(!($isVerified ?? false))
                            <button type="button" disabled class="w-full px-8 py-3.5 rounded-xl bg-amber-500/70 text-white font-bold text-sm shadow-sm cursor-not-allowed flex items-center justify-center gap-2">
                                <i class="fa-solid fa-hourglass-half text-xs"></i>
                                <span>Menunggu Verifikasi Admin</span>
                            </button>
                        @else
                            <button type="submit" :disabled="isSubmitting" class="w-full px-8 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/20 transition-all flex items-center justify-center gap-2 cursor-pointer">
                                <span x-show="!isSubmitting">Kirim Permohonan Surat</span>
                                <span x-show="isSubmitting" x-cloak class="flex items-center gap-2">
                                    <i class="fa-solid fa-spinner fa-spin"></i>
                                    <span>Mengirim Data...</span>
                                </span>
                                <i x-show="!isSubmitting" class="fa-solid fa-arrow-right text-xs"></i>
                            </button>
                        @endif
                    @endguest
                </div>

            </form>

        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const profileName = @json(trim((string) ($user?->nama ?: $user?->name ?? '')));
    const profilePhoneRaw = @json((string) ($user?->no_wa ?? ''));

    const normalizePhone = (val) => {
        const digits = String(val || '').replace(/[^0-9]/g, '');
        return digits.startsWith('62') ? '0' + digits.slice(2) : digits;
    };

    const profilePhone = normalizePhone(profilePhoneRaw);
    const serviceTypeEl = document.getElementById('service_type');
    const nameNikahEl = document.getElementById('applicant_name_nikah');
    const nameFasilitasEl = document.getElementById('applicant_name_fasilitas');
    const phoneEl = document.getElementById('phone_number');
    const attachmentEl = document.getElementById('attachment');
    const labelReqEl = document.getElementById('attachment_label_required');
    const labelOptEl = document.getElementById('attachment_label_optional');
    const dropzoneEl = document.getElementById('attachment_dropzone');
    const phoneNoticeEl = document.getElementById('phone_changed_notice');

    const syncDynamicRequirements = () => {
        const type = serviceTypeEl ? serviceTypeEl.value : 'rekomendasi_nikah';
        const activeNameEl = type === 'rekomendasi_nikah' ? nameNikahEl : nameFasilitasEl;
        const currentName = activeNameEl ? activeNameEl.value.trim() : '';
        const currentPhone = phoneEl ? normalizePhone(phoneEl.value) : '';

        const isNameChanged = profileName !== '' && currentName !== '' && currentName !== profileName;
        const isPhoneChanged = profilePhone !== '' && currentPhone !== '' && currentPhone !== profilePhone;
        const isRequired = isNameChanged || isPhoneChanged;

        if (attachmentEl) {
            attachmentEl.required = isRequired;
        }
        if (labelReqEl && labelOptEl) {
            labelReqEl.classList.toggle('hidden', !isRequired);
            labelOptEl.classList.toggle('hidden', isRequired);
        }
        if (dropzoneEl && (!attachmentEl || !attachmentEl.files || attachmentEl.files.length === 0)) {
            dropzoneEl.classList.toggle('border-rose-300', isRequired);
            dropzoneEl.classList.toggle('bg-rose-50/40', isRequired);
            dropzoneEl.classList.toggle('border-blue-200', !isRequired);
            dropzoneEl.classList.toggle('bg-blue-50/40', !isRequired);
        }
        if (phoneNoticeEl) {
            phoneNoticeEl.classList.toggle('hidden', !isPhoneChanged);
        }
    };

    [serviceTypeEl, nameNikahEl, nameFasilitasEl, phoneEl, attachmentEl].forEach((el) => {
        if (el) {
            el.addEventListener('input', syncDynamicRequirements);
            el.addEventListener('change', syncDynamicRequirements);
        }
    });

    syncDynamicRequirements();
});
</script>
@endsection
