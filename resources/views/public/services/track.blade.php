@extends('layouts.public')

@section('title', 'Lacak Status Permohonan Surat - Kecamatan Mallusetasi')
@section('meta_description', 'Pantau status verifikasi dan progres pengajuan surat online Anda di Kecamatan Mallusetasi secara real-time menggunakan kode pelacakan (tracking code) resmi.')
@section('meta_keywords', 'Lacak Surat Mallusetasi, Cek Status Permohonan Surat, Tracking Code Surat Kecamatan, Unduh Surat Tanda Tangan Elektronik (TTE) Barru')
@section('markdown_url', route('seo.md.services.track'))

@push('structured_data')
@php
    $trackPageSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        'url' => route('services.track'),
        'name' => 'Lacak Status Permohonan Surat - Kecamatan Mallusetasi',
        'description' => 'Pelacakan status pengajuan surat dan pengunduhan dokumen resmi dengan Tanda Tangan Elektronik (TTE) Kecamatan Mallusetasi.',
        'inLanguage' => 'id-ID',
        'isPartOf' => ['@id' => url('/#website')],
    ];
    $trackBreadcrumb = app(\App\Services\SeoContentService::class)->breadcrumbSchema([
        ['name' => 'Beranda', 'url' => route('home')],
        ['name' => 'Pelayanan Surat', 'url' => route('services.index')],
        ['name' => 'Lacak Status Surat', 'url' => route('services.track')],
    ]);
@endphp
<script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($trackPageSchema) !!}</script>
<script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($trackBreadcrumb) !!}</script>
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
                        <a href="{{ route('services.index') }}" class="hover:text-white transition-colors">LAYANAN</a>
                        <span class="text-white/40">/</span>
                        <span class="text-sky-300 font-extrabold tracking-wider">LACAK SURAT</span>
                    </div>
                </div>

                <!-- Headline -->
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-[1.15] drop-shadow-md">
                    Lacak Status Permohonan<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-white via-sky-200 to-sky-300">Surat & Dokumen Tanda Tangan Elektronik (TTE)</span>
                </h1>

                <!-- Deskripsi Subjudul -->
                <p class="text-slate-200 text-sm sm:text-base leading-relaxed max-w-2xl font-normal drop-shadow-sm">
                    Pantau proses verifikasi permohonan surat Anda secara transparan dan unduh salinan dokumen resmi dengan Tanda Tangan Elektronik (TTE) setelah disetujui Camat.
                </p>

                <!-- Badges Informasi (Glassmorphism Pills Sesuai Profil & Berita) -->
                <div class="pt-2 flex flex-wrap items-center gap-2.5">
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-600/85 hover:bg-blue-600 text-white font-bold text-xs shadow-md shadow-blue-900/30 backdrop-blur-md border border-white/20 transition-all cursor-default">
                        <i class="fa-solid fa-clock-rotate-left text-sky-200 text-xs"></i>
                        <span>Pelacakan Berkas Realtime</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 text-xs font-semibold text-slate-100 shadow-xs">
                        <i class="fa-solid fa-qrcode text-sky-300 text-xs"></i>
                        <span>Validasi QR Code Resmi</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 text-xs font-semibold text-slate-100 shadow-xs">
                        <i class="fa-solid fa-download text-emerald-300 text-xs"></i>
                        <span>Unduh PDF Langsung</span>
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
<!-- 2. FORM PENCARIAN LACAK                    -->
<!-- ========================================== -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12 space-y-12">
    <div class="max-w-4xl mx-auto space-y-8">
        
        <!-- Search Box Card -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4" data-aos="fade-up" data-aos-duration="700" data-aos-delay="100">
            <form action="{{ route('services.track') }}" method="GET" class="space-y-3">
                <label for="track-input" class="block text-xs font-bold text-slate-800 uppercase tracking-wider">
                    Masukkan Kode Tracking atau NIK 16 Digit
                </label>
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                        <input type="text" name="code" id="track-input" value="{{ request('code') }}" required placeholder="Contoh: MLS-202611-001 atau 731102120498..." class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs sm:text-sm font-medium text-slate-900 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 focus:bg-white transition-all font-mono">
                    </div>
                    <button type="submit" class="py-3.5 px-8 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs sm:text-sm shadow-md shadow-blue-500/20 transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-search"></i>
                        <span>Lacak Surat</span>
                    </button>
                </div>
                <div class="flex items-center gap-2 text-[11px] text-slate-400">
                    <i class="fa-solid fa-circle-info text-blue-500"></i>
                    <span>Kode tracking diterbitkan saat Anda selesai mengirimkan formulir pengajuan surat online.</span>
                </div>
            </form>
        </div>

        <!-- Hasil Pencarian -->
        @if(isset($letter) && $letter)
            <div class="bg-white rounded-3xl border border-slate-200 shadow-md overflow-hidden space-y-6" data-aos="fade-up" data-aos-duration="700" data-aos-delay="200">
                
                <!-- Result Header Bar -->
                <div class="p-6 sm:p-8 bg-[#0B2247] text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="text-[11px] font-bold text-sky-400 uppercase tracking-widest">KODE PERMOHONAN</div>
                        <div class="text-2xl font-black font-mono tracking-tight mt-0.5">{{ $letter->tracking_code }}</div>
                        <div class="text-xs text-slate-300 mt-1">Diajukan pada {{ $letter->created_at->translatedFormat('d F Y, H:i') }} WITA</div>
                    </div>
                    <div>
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold border {{ $letter->status_badge['class'] ?? 'bg-blue-600 text-white' }} shadow-sm">
                            <i class="fa-solid {{ $letter->status === 'completed' ? 'fa-circle-check text-emerald-600' : ($letter->status === 'rejected' ? 'fa-circle-xmark text-rose-600' : 'fa-clock-rotate-left text-blue-600') }} text-xs"></i>
                            <span>{{ $letter->status_badge['label'] ?? 'Menunggu Verifikasi' }}</span>
                        </span>
                    </div>
                </div>

                <!-- Visual Step Tracker -->
                <div class="p-6 sm:p-8 pt-2 space-y-8">
                    
                    <div>
                        <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mb-4">
                            TAHAPAN VERIFIKASI DOKUMEN
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 relative">
                            <!-- Step 1 -->
                            <div class="p-4 rounded-2xl bg-blue-50/60 border border-blue-200 flex flex-col justify-between space-y-2">
                                <div class="w-8 h-8 rounded-xl bg-blue-600 text-white font-bold text-xs flex items-center justify-center">1</div>
                                <div>
                                    <div class="text-xs font-bold text-slate-900">Berkas Masuk</div>
                                    <div class="text-[10px] text-slate-500">Formulir diterima sistem</div>
                                </div>
                                <span class="text-[10px] font-bold text-emerald-600 flex items-center gap-1">
                                    <i class="fa-solid fa-check"></i> Selesai
                                </span>
                            </div>

                            <!-- Step 2 -->
                            <div class="p-4 rounded-2xl {{ in_array($letter->status, ['processing', 'completed', 'rejected']) ? 'bg-blue-50/60 border-blue-200' : 'bg-slate-50 border-slate-200 opacity-80' }} border flex flex-col justify-between space-y-2">
                                <div class="w-8 h-8 rounded-xl {{ in_array($letter->status, ['processing', 'completed', 'rejected']) ? 'bg-blue-600 text-white' : 'bg-slate-300 text-slate-700' }} font-bold text-xs flex items-center justify-center">2</div>
                                <div>
                                    <div class="text-xs font-bold text-slate-900">Verifikasi Berkas</div>
                                    <div class="text-[10px] text-slate-500">Pemeriksaan syarat oleh staf</div>
                                </div>
                                @if(in_array($letter->status, ['completed', 'rejected']))
                                    <span class="text-[10px] font-bold {{ $letter->status === 'completed' ? 'text-emerald-600' : 'text-rose-600' }} flex items-center gap-1">
                                        <i class="fa-solid fa-check"></i> Selesai
                                    </span>
                                @elseif($letter->status === 'processing')
                                    <span class="text-[10px] font-bold text-blue-600 flex items-center gap-1">
                                        <i class="fa-solid fa-spinner fa-spin"></i> Sedang Berjalan
                                    </span>
                                @else
                                    <span class="text-[10px] text-slate-400">Menunggu antrean</span>
                                @endif
                            </div>

                            <!-- Step 3 -->
                            <div class="p-4 rounded-2xl {{ $letter->status === 'completed' ? 'bg-blue-50/60 border-blue-200' : 'bg-slate-50 border-slate-200 opacity-60' }} border flex flex-col justify-between space-y-2">
                                <div class="w-8 h-8 rounded-xl {{ $letter->status === 'completed' ? 'bg-blue-600 text-white' : 'bg-slate-300 text-slate-700' }} font-bold text-xs flex items-center justify-center">3</div>
                                <div>
                                    <div class="text-xs font-bold text-slate-900">Persetujuan & Tanda Tangan Elektronik (TTE)</div>
                                    <div class="text-[10px] text-slate-500">Tanda tangan Camat</div>
                                </div>
                                @if($letter->status === 'completed')
                                    <span class="text-[10px] font-bold text-emerald-600 flex items-center gap-1">
                                        <i class="fa-solid fa-check"></i> Disetujui
                                    </span>
                                @else
                                    <span class="text-[10px] text-slate-400">Menunggu</span>
                                @endif
                            </div>

                            <!-- Step 4 -->
                            <div class="p-4 rounded-2xl {{ $letter->status === 'completed' ? 'bg-emerald-50 border-emerald-200' : 'bg-slate-50 border-slate-200 opacity-60' }} border flex flex-col justify-between space-y-2">
                                <div class="w-8 h-8 rounded-xl {{ $letter->status === 'completed' ? 'bg-emerald-600 text-white' : 'bg-slate-300 text-slate-700' }} font-bold text-xs flex items-center justify-center">4</div>
                                <div>
                                    <div class="text-xs font-bold text-slate-900">Dokumen Terbit</div>
                                    <div class="text-[10px] text-slate-500">Siap diunduh / cetak</div>
                                </div>
                                @if($letter->status === 'completed')
                                    <span class="text-[10px] font-bold text-emerald-600 flex items-center gap-1">
                                        <i class="fa-solid fa-circle-check"></i> Siap Diunduh
                                    </span>
                                @else
                                    <span class="text-[10px] text-slate-400">Menunggu</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Rincian Berkas -->
                    <div class="border-t border-slate-100 pt-6">
                        <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mb-4">
                            INFORMASI PERMOHONAN
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 text-xs">
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                                <span class="text-slate-400 block text-[11px]">Nama Pemohon:</span>
                                <span class="font-bold text-slate-900 text-sm">{{ $letter->applicant_name }}</span>
                            </div>

                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                                <span class="text-slate-400 block text-[11px]">Nomor Induk Kependudukan (NIK):</span>
                                <span class="font-mono font-bold text-slate-900 text-sm">{{ $letter->nik ?? '-' }}</span>
                            </div>

                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                                <span class="text-slate-400 block text-[11px]">Jenis Layanan:</span>
                                <span class="font-bold text-slate-900 text-sm">{{ $letter->service_type_label }}</span>
                            </div>

                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                                <span class="text-slate-400 block text-[11px]">Wilayah Asal:</span>
                                <span class="font-bold text-slate-900 text-sm">{{ $letter->village->name ?? '-' }} ({{ $letter->village->type ?? 'Desa/Kel.' }})</span>
                            </div>

                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                                <span class="text-slate-400 block text-[11px]">Nomor Surat Resmi:</span>
                                <span class="font-mono font-bold text-slate-900 text-sm">{{ $letter->letter_number ?? 'Belum diterbitkan' }}</span>
                            </div>

                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                                <span class="text-slate-400 block text-[11px]">Status Dokumen:</span>
                                <span class="font-bold text-sm {{ $letter->status === 'completed' ? 'text-emerald-700' : ($letter->status === 'rejected' ? 'text-rose-700' : 'text-blue-700') }}">
                                    {{ $letter->status_badge['label'] ?? ucfirst($letter->status) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Aksi Dokumen Selesai: Unduh Berkas PDF -->
                    @if($letter->status === 'completed')
                        @if($letter->pdf_file_path)
                            <div class="bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-200/90 rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-11 h-11 rounded-2xl bg-emerald-600 text-white flex items-center justify-center shrink-0 text-lg shadow-sm">
                                        <i class="fa-solid fa-file-pdf"></i>
                                    </div>
                                    <div>
                                        <div class="font-extrabold text-sm sm:text-base text-slate-900">Dokumen Telah Selesai</div>
                                        <p class="text-xs text-slate-600 mt-0.5">Surat permohonan Anda telah selesai diproses dan siap diunduh.</p>
                                    </div>
                                </div>
                                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                                    <a href="{{ route('services.download-pdf', $letter->tracking_code) }}" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-500/20 flex items-center justify-center gap-2 transition-all">
                                        <i class="fa-solid fa-download text-sm"></i>
                                        <span>Unduh PDF</span>
                                    </a>
                                    @if(!empty($letter->google_drive_file_url) && auth()->check() && (string) auth()->id() === (string) $letter->user_id)
                                        <a href="{{ $letter->google_drive_file_url }}" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto px-5 py-3 rounded-xl bg-white hover:bg-emerald-50 border border-emerald-300 text-emerald-800 font-bold text-xs shadow-xs flex items-center justify-center gap-2 transition-all">
                                            <i class="fa-brands fa-google-drive text-sm"></i>
                                            <span>Buka di Google Drive</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @elseif($letter->status === 'rejected')
                        <div class="bg-rose-50 border border-rose-200 rounded-2xl p-5 sm:p-6 text-rose-900 text-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-start gap-3">
                                <i class="fa-solid fa-circle-exclamation text-rose-600 text-base mt-0.5 shrink-0"></i>
                                <div class="space-y-1">
                                    <div class="font-bold text-sm text-rose-950">Permohonan Belum Dapat Disetujui (Ditolak)</div>
                                    <div class="text-rose-800 leading-relaxed">
                                        <strong class="font-semibold text-rose-950">Alasan Penolakan dari Petugas:</strong> {{ $letter->rejection_reason ?: ($letter->admin_notes ?: 'Terdapat dokumen persyaratan yang belum lengkap atau data yang perlu diperbaiki.') }}
                                    </div>
                                    <p class="text-[11px] text-rose-700">Silakan perbaiki data atau berkas Anda agar dapat ditinjau kembali oleh petugas kecamatan.</p>
                                </div>
                            </div>
                            <div class="shrink-0">
                                <a href="{{ route('services.edit', $letter->tracking_code) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-xs transition-colors">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                    <span>Perbaiki Permohonan</span>
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="bg-[#EEF4FB] border border-blue-200 rounded-2xl p-5 text-blue-900 text-xs flex items-start gap-3">
                            <i class="fa-solid fa-circle-info text-blue-600 text-base mt-0.5"></i>
                            <div class="space-y-2 flex-1">
                                <div class="font-bold text-sm">Berkas Anda Sedang Diperiksa</div>
                                <div class="text-blue-700 leading-relaxed">
                                    Petugas pelayanan administrasi Kecamatan Mallusetasi sedang memverifikasi kelengkapan dokumen persyaratan Anda. Notifikasi tindak lanjut juga akan dikirimkan melalui WhatsApp.
                                </div>
                            </div>
                        </div>
                    @endif

                </div>

            </div>
        @elseif(request()->filled('code'))
            <!-- Not Found State -->
            <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-12 text-center shadow-xs space-y-4">
                <div class="w-16 h-16 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl mx-auto shadow-inner">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <h3 class="text-xl font-extrabold text-slate-900 tracking-tight">
                    Permohonan Tidak Ditemukan
                </h3>
                <p class="text-slate-500 text-xs sm:text-sm max-w-md mx-auto leading-relaxed">
                    Tidak ditemukan data permohonan dengan kode tracking atau NIK: <strong class="font-mono text-slate-800">{{ request('code') }}</strong>. Pastikan Anda memasukkan kode tracking atau NIK dengan benar.
                </p>
            </div>
        @else
            <!-- Placeholder State -->
            <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-12 text-center shadow-xs space-y-4">
                <div class="w-16 h-16 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-2xl mx-auto shadow-inner">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <h3 class="text-xl font-extrabold text-slate-900 tracking-tight">
                    Cari Status Permohonan Anda
                </h3>
                <p class="text-slate-500 text-xs sm:text-sm max-w-md mx-auto leading-relaxed">
                    Ketikkan nomor kode tracking atau 16 digit NIK Anda pada kolom pencarian di atas untuk melihat tahapan verifikasi berkas secara lengkap.
                </p>
            </div>
        @endif

    </div>

</div>
@endsection
