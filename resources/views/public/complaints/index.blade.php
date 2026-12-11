@extends('layouts.public')

@section('title', 'Layanan Pengaduan & Aspirasi Warga - Kecamatan Mallusetasi')
@section('meta_description', 'Kanal resmi pengaduan masyarakat, keluhan pelayanan publik, dan penyampaian aspirasi warga Kecamatan Mallusetasi yang terpantau secara transparan dengan nomor tiket.')
@section('meta_keywords', 'Pengaduan Masyarakat Mallusetasi, Aspirasi Warga Barru, Lapor Kecamatan Mallusetasi, Pelayanan Publik Transparan, Tiket Pengaduan Warga')
@section('markdown_url', route('seo.md.complaints.index'))

@push('structured_data')
@php
    $complaintPageSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        'url' => route('complaints.index'),
        'name' => 'Layanan Pengaduan & Aspirasi Warga - Kecamatan Mallusetasi',
        'description' => 'Sistem pengaduan dan aspirasi masyarakat Kecamatan Mallusetasi dengan pemantauan nomor tiket terpadu.',
        'inLanguage' => 'id-ID',
        'isPartOf' => ['@id' => url('/#website')],
    ];
    $complaintServiceSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'GovernmentService',
        'name' => 'Layanan Pengaduan & Aspirasi Masyarakat Kecamatan Mallusetasi',
        'serviceType' => 'Pengaduan Masyarakat & Aspirasi Pembangunan',
        'provider' => ['@id' => url('/#organization')],
        'url' => route('complaints.index'),
        'areaServed' => [
            '@type' => 'AdministrativeArea',
            'name' => 'Kecamatan Mallusetasi, Kabupaten Barru',
        ],
    ];
    $complaintsBreadcrumb = app(\App\Services\SeoContentService::class)->breadcrumbSchema([
        ['name' => 'Beranda', 'url' => route('home')],
        ['name' => 'Pengaduan Masyarakat', 'url' => route('complaints.index')],
    ]);
@endphp
<script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($complaintPageSchema) !!}</script>
<script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($complaintServiceSchema) !!}</script>
<script type="application/ld+json">{!! \App\Services\SeoContentService::encodeJsonLd($complaintsBreadcrumb) !!}</script>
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
                        <span class="text-sky-300 font-extrabold tracking-wider">PENGADUAN</span>
                    </div>
                </div>

                <!-- Headline -->
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-[1.15] drop-shadow-md">
                    Layanan Pengaduan &<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-white via-sky-200 to-sky-300">Aspirasi Warga</span>
                </h1>

                <!-- Deskripsi Subjudul -->
                <p class="text-slate-200 text-sm sm:text-base leading-relaxed max-w-2xl font-normal drop-shadow-sm">
                    Sampaikan laporan fasilitas umum, keluhan layanan, atau aspirasi pembangunan daerah secara terbuka dan bertanggung jawab untuk Kecamatan Mallusetasi yang lebih baik.
                </p>

                <!-- Badges Informasi (Glassmorphism Pills Sesuai Profil & Berita) -->
                <div class="pt-2 flex flex-wrap items-center gap-2.5">
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-600/85 hover:bg-blue-600 text-white font-bold text-xs shadow-md shadow-blue-900/30 backdrop-blur-md border border-white/20 transition-all cursor-default">
                        <i class="fa-solid fa-bullhorn text-sky-200 text-xs"></i>
                        <span>Saluran Aspirasi Resmi</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 text-xs font-semibold text-slate-100 shadow-xs">
                        <i class="fa-solid fa-shield-halved text-emerald-300 text-xs"></i>
                        <span>Privasi Terlindungi</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 text-xs font-semibold text-slate-100 shadow-xs">
                        <i class="fa-solid fa-clock-rotate-left text-amber-300 text-xs"></i>
                        <span>Respons Cepat & Solutif</span>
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
<!-- 2. KONTEN FORM & PENCARIAN TIKET           -->
<!-- ========================================== -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12 space-y-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Kolom Kiri: Lacak Tiket & Panduan (4 Kolom) -->
        <div class="lg:col-span-4 space-y-6">

            <!-- Card Lacak Nomor Tiket -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-xs space-y-4" data-aos="fade-right" data-aos-duration="700" data-aos-delay="100">
                <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest">
                    PANTAU STATUS LAPORAN
                </div>
                <h3 class="font-extrabold text-slate-900 text-base">
                    Cek Tanggapan Pengaduan
                </h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Masukkan nomor tiket aduan yang Anda peroleh (contoh: <code class="font-mono font-bold text-blue-600">ADU-2026-001</code>).
                </p>

                <form action="{{ route('complaints.index') }}" method="GET" class="space-y-3">
                    <div class="relative">
                        <input type="text" name="ticket" value="{{ request('ticket') }}" required placeholder="Contoh: ADU-2026-..." class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-mono text-slate-900 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 focus:bg-white transition-all">
                    </div>
                    <button type="submit" class="w-full py-3 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span>Cek Tanggapan Laporan</span>
                    </button>
                </form>

                <!-- Box Hasil Pencarian Tiket jika ada -->
                @if(request()->filled('ticket'))
                    <div class="pt-4 border-t border-slate-100 space-y-3">
                        @if($searchedComplaint)
                            <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200 space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-mono font-bold text-xs text-slate-900">{{ $searchedComplaint->ticket_number }}</span>
                                    <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full border {{ $searchedComplaint->status_badge['class'] ?? 'bg-blue-600 text-white' }}">
                                        {{ $searchedComplaint->status_badge['label'] ?? ucfirst($searchedComplaint->status) }}
                                    </span>
                                </div>

                                <div class="space-y-1 text-xs">
                                    <div class="text-slate-500 font-medium">
                                        Pelapor: <strong class="text-slate-800">{{ $searchedComplaint->sender_name }}</strong>
                                        @if($searchedComplaint->village)
                                            ({{ $searchedComplaint->village->type }} {{ $searchedComplaint->village->name }})
                                        @endif
                                    </div>
                                    <div class="text-slate-500 font-medium">
                                        Kategori: <span class="text-blue-700 font-semibold">{{ $searchedComplaint->category }}</span>
                                    </div>
                                </div>

                                <div class="p-3 bg-white/80 rounded-xl border border-blue-100 text-xs text-slate-700 leading-relaxed">
                                    <span class="block font-bold text-slate-800 text-[11px] mb-1">Aduan Warga:</span>
                                    "{{ $searchedComplaint->review_content }}"
                                </div>

                                @if($searchedComplaint->admin_notes)
                                    <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-200 text-xs text-emerald-900 leading-relaxed">
                                        <span class="block font-bold text-emerald-800 text-[11px] mb-1 flex items-center gap-1.5">
                                            <i class="fa-solid fa-reply"></i>
                                            Tanggapan Petugas Kecamatan:
                                        </span>
                                        {{ $searchedComplaint->admin_notes }}
                                    </div>
                                @else
                                    <div class="p-2.5 bg-amber-50 rounded-xl border border-amber-200 text-[11px] text-amber-800 flex items-center gap-2">
                                        <i class="fa-solid fa-clock text-amber-600"></i>
                                        <span>Laporan telah tercatat dan sedang menunggu verifikasi/tindak lanjut petugas.</span>
                                    </div>
                                @endif

                                <div class="text-[10px] text-slate-400">
                                    Diperbarui: {{ $searchedComplaint->updated_at ? $searchedComplaint->updated_at->translatedFormat('d M Y, H:i') . ' WITA' : now()->translatedFormat('d M Y, H:i') . ' WITA' }}
                                </div>
                            </div>
                        @else
                            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1">
                                <div class="font-bold flex items-center gap-1.5">
                                    <i class="fa-solid fa-circle-exclamation text-rose-500"></i>
                                    <span>Tiket Tidak Ditemukan</span>
                                </div>
                                <p class="text-[11px] text-rose-600 leading-relaxed">
                                    Nomor tiket <strong>{{ request('ticket') }}</strong> belum terdaftar. Pastikan format tiket sesuai (contoh: ADU-2026-XXXX).
                                </p>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Card Alur Penanganan Aduan -->
            <div class="bg-[#0B2247] rounded-3xl p-6 sm:p-7 text-white shadow-lg space-y-4 relative overflow-hidden" data-aos="fade-right" data-aos-duration="700" data-aos-delay="200">
                <div class="absolute -right-8 -bottom-8 w-32 h-32 rounded-full bg-[#163D73]/60 pointer-events-none"></div>

                <div class="relative z-10 space-y-2">
                    <div class="text-[11px] font-bold text-sky-400 uppercase tracking-widest">
                        ALUR PENANGANAN
                    </div>
                    <h4 class="font-extrabold text-white text-base">
                        Bagaimana Laporan Diproses?
                    </h4>
                </div>

                <div class="relative z-10 space-y-3 text-xs text-slate-300 leading-relaxed">
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-lg bg-blue-600 text-white font-bold text-[10px] flex items-center justify-center shrink-0 mt-0.5">01</div>
                        <span>Laporan diterima dan diverifikasi keabsahannya oleh operator kecamatan.</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-lg bg-blue-600 text-white font-bold text-[10px] flex items-center justify-center shrink-0 mt-0.5">02</div>
                        <span>Diteruskan kepada unit teknis atau pihak kelurahan/desa bersangkutan.</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-lg bg-blue-600 text-white font-bold text-[10px] flex items-center justify-center shrink-0 mt-0.5">03</div>
                        <span>Tindakan peninjauan lapangan dan publikasi status penyelesaian laporan.</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Kolom Kanan: Form Pengaduan (8 Kolom) -->
        <div 
            class="lg:col-span-8 bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-10 shadow-xs space-y-6" 
            data-aos="fade-left" 
            data-aos-duration="800" 
            data-aos-delay="150" 
            x-data="{ 
                isSubmitting: false,
                selectedCategory: '{{ old('category', '') }}',
                requiredCategories: [
                    'Infrastruktur & Fasilitas Umum',
                    'Penerangan Jalan Umum',
                    'Kebersihan & Lingkungan Hidup',
                    'Ketertiban & Keamanan Umum'
                ],
                isAttachmentRequired() {
                    return this.requiredCategories.includes(this.selectedCategory);
                },
                fileName: '',
                fileSize: '',
                isImage: false,
                previewUrl: '',
                attachmentError: '',
                setFile(file) {
                    if (!file) {
                        this.clearFile();
                        return;
                    }
                    this.attachmentError = '';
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
                handleFileChange(event) {
                    this.setFile(event.target.files[0]);
                },
                handleDrop(event) {
                    const file = event.dataTransfer.files[0];
                    if (!file) return;
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    if (this.$refs.evidenceInput) {
                        this.$refs.evidenceInput.files = dt.files;
                    }
                    this.setFile(file);
                },
                clearFile() {
                    this.fileName = '';
                    this.fileSize = '';
                    this.isImage = false;
                    this.previewUrl = '';
                    if (this.$refs.evidenceInput) {
                        this.$refs.evidenceInput.value = '';
                    }
                }
            }"
        >
            
            <form action="{{ route('complaints.store') }}" method="POST" enctype="multipart/form-data" @submit="if (isAttachmentRequired() && !fileName) { $event.preventDefault(); attachmentError = 'Untuk kategori &quot;' + selectedCategory + '&quot;, Anda wajib mengunggah foto atau dokumen bukti pendukung.'; if (window.showFloatingAlert) { window.showFloatingAlert('warning', attachmentError, 'Lampiran Wajib Diisi'); } else { alert(attachmentError); } $refs.uploadBox?.scrollIntoView({ behavior: 'smooth', block: 'center' }); return; } attachmentError = ''; isSubmitting = true" data-loading data-loading-title="Mengirim Pengaduan Aspirasi..." data-loading-message="Pengaduan Anda sedang dikirim ke sistem verifikator Kecamatan Mallusetasi..." class="space-y-8">
                @csrf

                @if ($errors->any())
                    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1.5">
                        <div class="font-bold flex items-center gap-1.5 text-rose-800">
                            <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
                            <span>Periksa kembali formulir Anda:</span>
                        </div>
                        <ul class="list-disc list-inside space-y-1 text-[11px] text-rose-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- ================= 1. IDENTITAS PELAPOR ================= -->
                <div id="complaint_identity_section" class="space-y-4">
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Identitas Pelapor</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">Informasi kontak digunakan untuk komunikasi terkait laporan.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Nama Lengkap -->
                        <div class="space-y-1.5">
                            <label for="sender_name" class="block text-xs sm:text-sm font-semibold text-slate-800">
                                Nama Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="sender_name" id="sender_name" value="{{ old('sender_name', $user?->nama ?: $user?->name) }}" required placeholder="Nama sesuai identitas" class="w-full rounded-xl border border-blue-300 bg-white px-4 py-3 text-xs sm:text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all">
                        </div>

                        <!-- Nomor WhatsApp -->
                        <div class="space-y-1.5">
                            <label for="phone" class="block text-xs sm:text-sm font-semibold text-slate-800">
                                Nomor WhatsApp <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" pattern="[0-9]*" name="phone" id="phone" value="{{ old('phone', $user?->no_wa) }}" required placeholder="08xxxxxxxxxx" oninput="this.value = this.value.replace(/[^0-9]/g, '');" class="w-full rounded-xl border border-blue-300 bg-white px-4 py-3 text-xs sm:text-sm text-slate-900 placeholder-slate-400 font-mono focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all">
                        </div>

                        <!-- Desa / Kelurahan -->
                        <div class="sm:col-span-2 space-y-1.5">
                            <label for="village_id" class="block text-xs sm:text-sm font-semibold text-slate-800">
                                Desa / Kelurahan <span class="text-rose-500">*</span>
                            </label>
                            <select name="village_id" id="village_id" required class="w-full rounded-xl border border-blue-300 bg-white px-4 py-3 text-xs sm:text-sm text-slate-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all">
                                <option value="">Pilih desa atau kelurahan</option>
                                <optgroup label="3 Kelurahan">
                                    @foreach($villages->where('type', 'Kelurahan') as $vil)
                                        <option value="{{ $vil->id }}" {{ (old('village_id') == $vil->id || (isset($user) && (str_contains(strtolower($user->desa_kelurahan ?? ''), strtolower($vil->name)) || ($user->desa_kelurahan ?? '') == $vil->name))) ? 'selected' : '' }}>
                                            Kelurahan {{ $vil->name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                                <optgroup label="5 Desa">
                                    @foreach($villages->where('type', 'Desa') as $vil)
                                        <option value="{{ $vil->id }}" {{ (old('village_id') == $vil->id || (isset($user) && (str_contains(strtolower($user->desa_kelurahan ?? ''), strtolower($vil->name)) || ($user->desa_kelurahan ?? '') == $vil->name))) ? 'selected' : '' }}>
                                            Desa {{ $vil->name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- ================= 2. RINCIAN PENGADUAN ================= -->
                <div id="complaint_details_section" class="space-y-4">
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Rincian Pengaduan</h2>

                    <!-- Kategori Pengaduan -->
                    <div class="space-y-1.5">
                        <label for="category" class="block text-xs sm:text-sm font-semibold text-slate-800">
                            Kategori Pengaduan <span class="text-rose-500">*</span>
                        </label>
                        <select 
                            name="category" 
                            id="category" 
                            x-model="selectedCategory" 
                            required 
                            class="w-full rounded-xl border border-blue-300 bg-white px-4 py-3 text-xs sm:text-sm text-slate-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all"
                        >
                            <option value="">Pilih kategori pengaduan</option>
                            <option value="Infrastruktur & Fasilitas Umum" {{ old('category') == 'Infrastruktur & Fasilitas Umum' ? 'selected' : '' }}>Infrastruktur & Fasilitas Umum (Jalan, Jembatan, Drainase)</option>
                            <option value="Penerangan Jalan Umum" {{ old('category') == 'Penerangan Jalan Umum' ? 'selected' : '' }}>Penerangan Jalan Umum (PJU)</option>
                            <option value="Kebersihan & Lingkungan Hidup" {{ old('category') == 'Kebersihan & Lingkungan Hidup' ? 'selected' : '' }}>Kebersihan & Lingkungan Hidup</option>
                            <option value="Ketertiban & Keamanan Umum" {{ old('category') == 'Ketertiban & Keamanan Umum' ? 'selected' : '' }}>Ketertiban & Keamanan Umum</option>
                            <option value="Pelayanan Publik & Administrasi" {{ old('category') == 'Pelayanan Publik & Administrasi' ? 'selected' : '' }}>Pelayanan Publik & Administrasi</option>
                            <option value="Bantuan Sosial & Kesejahteraan" {{ old('category') == 'Bantuan Sosial & Kesejahteraan' ? 'selected' : '' }}>Bantuan Sosial & Kesejahteraan</option>
                            <option value="Lainnya" {{ old('category') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('category')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Lokasi Kejadian (Sebelumnya: Titik Lokasi / Patokan) -->
                    <div class="space-y-1.5">
                        <label for="location" class="block text-xs sm:text-sm font-semibold text-slate-800">
                            Lokasi Kejadian <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="location" id="location" value="{{ old('location') }}" required placeholder="Alamat atau lokasi kejadian" class="w-full rounded-xl border border-blue-300 bg-white px-4 py-3 text-xs sm:text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all">
                    </div>

                    <!-- Uraian Pengaduan -->
                    <div class="space-y-1.5">
                        <label for="review_content" class="block text-xs sm:text-sm font-semibold text-slate-800">
                            Uraian Pengaduan <span class="text-rose-500">*</span>
                        </label>
                        <textarea name="review_content" id="review_content" rows="4" required placeholder="Jelaskan kronologi, waktu kejadian, pihak terkait, serta dampak yang dialami secara jelas." class="w-full rounded-xl border border-blue-300 bg-white px-4 py-3 text-xs sm:text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all">{{ old('review_content') }}</textarea>
                    </div>
                </div>

                <!-- ================= 3. LAMPIRAN BUKTI PENDUKUNG ================= -->
                <div id="complaint_evidence_section" class="space-y-3">
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight flex items-center gap-2">
                            <span>Lampiran Bukti Pendukung</span>
                            <span x-show="isAttachmentRequired()" x-cloak class="text-rose-500 font-bold">*</span>
                        </h2>
                        <p class="text-[11px] text-slate-500 mt-0.5">
                            Format berkas yang didukung: JPG, PNG, WEBP, PDF (Maksimal 5 MB).
                        </p>
                    </div>

                    <div 
                        x-ref="uploadBox"
                        class="border-2 border-dashed rounded-2xl p-4 text-center transition-all relative"
                        :class="attachmentError ? 'border-rose-400 bg-rose-50/50 cursor-pointer' : (isAttachmentRequired() ? (fileName ? 'border-emerald-400 bg-emerald-50/40' : 'border-blue-300 bg-blue-50/40 hover:bg-blue-50/70 cursor-pointer') : (fileName ? 'border-emerald-400 bg-emerald-50/40' : 'border-slate-200 bg-slate-50/50 hover:bg-slate-50 cursor-pointer'))"
                        @dragover.prevent=""
                        @drop.prevent="handleDrop($event)"
                    >
                        <input 
                            type="file" 
                            name="evidence_photo" 
                            id="evidence_photo" 
                            x-ref="evidenceInput"
                            accept=".jpg,.jpeg,.png,.webp,.pdf" 
                            @change="handleFileChange($event)"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                        >
                        <template x-if="!fileName">
                            <div class="flex items-center gap-3 text-left">
                                <div class="w-11 h-11 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-lg shrink-0 transition-colors">
                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="text-xs sm:text-sm font-bold text-slate-900 truncate">
                                        Pilih berkas atau tarik ke sini
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">Format berkas: JPG, PNG, WEBP, PDF (Maksimal 5 MB)</div>
                                </div>
                            </div>
                        </template>
                        <template x-if="fileName">
                            <div class="flex items-center justify-between gap-3 relative z-20 text-left">
                                <div class="flex items-center gap-3 min-w-0">
                                    <template x-if="isImage && previewUrl">
                                        <img :src="previewUrl" alt="Pratinjau lampiran" class="w-11 h-11 rounded-xl object-cover border border-emerald-200 shrink-0 bg-white">
                                    </template>
                                    <template x-if="!isImage">
                                        <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg shrink-0">
                                            <i class="fa-solid fa-file-pdf"></i>
                                        </div>
                                    </template>
                                    <div class="min-w-0">
                                        <div class="text-xs sm:text-sm font-bold text-emerald-900 truncate" x-text="fileName"></div>
                                        <div class="text-[11px] text-emerald-700 mt-0.5" x-text="'Siap diunggah • ' + fileSize"></div>
                                    </div>
                                </div>
                                <button type="button" @click.stop="clearFile()" class="px-3 py-1.5 rounded-xl bg-white border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-bold shrink-0 cursor-pointer">
                                    <i class="fa-solid fa-xmark mr-1"></i> Hapus
                                </button>
                            </div>
                        </template>
                    </div>

                    <div x-show="attachmentError && isAttachmentRequired()" x-cloak class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs font-semibold text-rose-700 flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation text-rose-600 shrink-0"></i>
                        <span x-text="attachmentError"></span>
                    </div>

                    @error('evidence_photo')
                        <p class="text-xs font-semibold text-rose-600 mt-1.5 flex items-center gap-1.5">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror

                    <div class="text-xs sm:text-sm text-slate-600 pt-1">
                        Saya menyatakan laporan disampaikan dengan iktikad baik dan informasi yang benar.
                    </div>
                </div>

                @include('partials.turnstile')

                <!-- Tombol Kirim Pengaduan Solid Blue -->
                <div id="complaint_submit_section" class="pt-1">
                    <button type="submit" :disabled="isSubmitting" class="w-full py-3 px-5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs sm:text-sm shadow-md shadow-blue-500/20 transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <span x-show="!isSubmitting">Kirim Pengaduan</span>
                        <span x-show="isSubmitting" x-cloak class="flex items-center gap-2">
                            <i class="fa-solid fa-spinner fa-spin"></i>
                            <span>Mengirim Pengaduan...</span>
                        </span>
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>
@endsection
