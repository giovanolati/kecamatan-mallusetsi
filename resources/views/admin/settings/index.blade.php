@extends('layouts.admin')

@section('title', 'Pengaturan Sistem')
@section('page_title', 'Pengaturan Sistem')
@section('page_subtitle', 'Konfigurasi & Integrasi')

@section('content')
<div 
    class="space-y-8" 
    x-data="{ 
        currentTab: (new URLSearchParams(window.location.search).get('tab') || window.location.hash.replace('#', '') || 'general') 
    }"
    x-init="
        $watch('currentTab', (val) => { 
            try { 
                const url = new URL(window.location);
                url.searchParams.set('tab', val);
                window.history.replaceState({}, '', url);
            } catch(e) {}
            if (val === 'tte') { 
                $nextTick(() => { 
                    if (window.setupCanvasResolution) window.setupCanvasResolution(); 
                }); 
            } 
        });
        if (currentTab === 'tte') {
            $nextTick(() => {
                if (window.setupCanvasResolution) window.setupCanvasResolution();
            });
        }
    "
>

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        <input type="hidden" name="active_tab" :value="currentTab">

        <!-- ============================================================ -->
        <!-- 1. BANNER PENGATURAN SISTEM                                  -->
        <!-- ============================================================ -->
        <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs relative overflow-hidden" data-aos="fade-down" data-aos-duration="700">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                
                <div class="space-y-3">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#EEF4FB] text-blue-600 font-extrabold text-xs">
                        <i class="fa-solid fa-gear text-xs"></i>
                        <span>KONFIGURASI SISTEM PORTAL</span>
                    </div>
                    
                    <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                        Pengaturan Sistem & Integrasi
                    </h2>
                    
                    <p class="text-slate-500 text-sm max-w-2xl font-normal leading-relaxed">
                        Pengaturan parameter operasional portal, konfigurasi Tanda Tangan Elektronik (TTE), notifikasi pesan WhatsApp Gateway (Fonnte), dan kebijakan keamanan server.
                    </p>
                </div>

                <!-- Tanggal & Tombol Simpan -->
                <div class="flex flex-col sm:flex-row sm:items-center gap-3 shrink-0">
                    <div class="p-3.5 rounded-2xl bg-[#F8FAFD] border border-blue-100 flex items-center gap-2.5 text-xs font-bold text-slate-800">
                        <i class="fa-regular fa-calendar text-blue-600 text-sm"></i>
                        <span>{{ now()->translatedFormat('d F Y') }}</span>
                    </div>

                    <button 
                        type="submit" 
                        class="px-6 py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 flex items-center gap-2 transition-all cursor-pointer"
                    >
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Konfigurasi</span>
                    </button>
                </div>

            </div>
        </div>

        <!-- ============================================================ -->
        <!-- 2. 4 KARTU METRIK STATISTIK SISTEM                           -->
        <!-- ============================================================ -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 my-8" data-aos="fade-up">
            @include('admin.partials.stat-card', [
                'title' => 'Status Server & Web',
                'value' => 'Online',
                'subtitle' => 'PHP ' . PHP_VERSION . ' / Normal',
                'icon' => 'fa-solid fa-server',
                'color' => 'emerald',
                'trend' => '99.98%',
                'trendUp' => true,
                'link' => route('admin.settings')
            ])

            @include('admin.partials.stat-card', [
                'title' => 'Konfigurasi Tanda Tangan Elektronik (TTE)',
                'value' => 'Terhubung',
                'subtitle' => 'Tanda Tangan Elektronik (TTE) Elektronik Aktif',
                'icon' => 'fa-solid fa-signature',
                'color' => 'blue',
                'badge' => 'Tanda Tangan Elektronik (TTE) Siap',
                'link' => route('admin.settings')
            ])

            @include('admin.partials.stat-card', [
                'title' => 'WhatsApp Gateway',
                'value' => !empty($settings['whatsapp_token']) ? 'Terhubung' : 'Belum Setup',
                'subtitle' => 'Provider Fonnte API',
                'icon' => 'fa-brands fa-whatsapp',
                'color' => 'emerald',
                'trend' => 'Siap Kirim',
                'trendUp' => true,
                'link' => route('admin.settings')
            ])

            @include('admin.partials.stat-card', [
                'title' => 'Mode Pemeliharaan',
                'value' => !empty($settings['maintenance_mode']) ? 'Aktif' : 'Nonaktif',
                'subtitle' => !empty($settings['maintenance_mode']) ? 'Akses publik ditutup' : 'Akses publik berjalan normal',
                'icon' => 'fa-solid fa-power-off',
                'color' => !empty($settings['maintenance_mode']) ? 'amber' : 'slate',
                'badge' => !empty($settings['maintenance_mode']) ? 'Maintenance' : 'Normal',
                'link' => route('admin.settings')
            ])
        </div>

        <!-- ============================================================ -->
        <!-- 3. TAB NAVIGASI & FORM KONFIGURASI                           -->
        <!-- ============================================================ -->
        <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs space-y-8" data-aos="fade-up">
            
            <!-- Tab Navigation Bar -->
            <div class="flex flex-wrap gap-2 border-b border-slate-100 pb-4 text-xs font-bold">
                <button 
                    type="button" 
                    @click="currentTab = 'general'" 
                    :class="currentTab === 'general' ? 'bg-blue-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    class="px-5 py-2.5 rounded-xl transition-all cursor-pointer flex items-center gap-2"
                >
                    <i class="fa-solid fa-sliders"></i>
                    <span>Umum & Operasional</span>
                </button>
                <button 
                    type="button" 
                    @click="currentTab = 'tte'; $nextTick(() => window.setupCanvasResolution && window.setupCanvasResolution())" 
                    :class="currentTab === 'tte' ? 'bg-blue-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    class="px-5 py-2.5 rounded-xl transition-all cursor-pointer flex items-center gap-2"
                >
                    <i class="fa-solid fa-signature"></i>
                    <span>Konfigurasi Tanda Tangan Elektronik (TTE)</span>
                </button>
                <button 
                    type="button" 
                    @click="currentTab = 'notification'" 
                    :class="currentTab === 'notification' ? 'bg-blue-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    class="px-5 py-2.5 rounded-xl transition-all cursor-pointer flex items-center gap-2"
                >
                    <i class="fa-solid fa-bell"></i>
                    <span>Notifikasi (WA & Email)</span>
                </button>
                <button 
                    type="button" 
                    @click="currentTab = 'security'" 
                    :class="currentTab === 'security' ? 'bg-blue-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    class="px-5 py-2.5 rounded-xl transition-all cursor-pointer flex items-center gap-2"
                >
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Keamanan & Akses</span>
                </button>
                <button 
                    type="button" 
                    @click="currentTab = 'villages'" 
                    :class="currentTab === 'villages' ? 'bg-blue-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    class="px-5 py-2.5 rounded-xl transition-all cursor-pointer flex items-center gap-2"
                >
                    <i class="fa-solid fa-sitemap"></i>
                    <span>URL Kelurahan & Desa</span>
                </button>
            </div>

            <!-- Form Tab 1: Umum & Operasional -->
            <div x-show="currentTab === 'general'" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Nama Aplikasi Portal</label>
                        <input 
                            type="text" 
                            name="app_name"
                            value="{{ old('app_name', $settings['app_name'] ?? 'Portal Resmi Pelayanan Kecamatan Mallusetasi') }}" 
                            required
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-semibold text-slate-800 outline-none focus:border-blue-600"
                        >
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Email Narahubung Resmi</label>
                        <input 
                            type="email" 
                            name="contact_email"
                            value="{{ old('contact_email', $settings['contact_email'] ?? 'pelayanan@mallusetasi.go.id') }}" 
                            required
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-semibold text-slate-800 outline-none focus:border-blue-600"
                        >
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Jam Buka Pelayanan Loket</label>
                        <input 
                            type="text" 
                            name="operating_hours"
                            value="{{ old('operating_hours', $settings['operating_hours'] ?? 'Senin - Jumat: 08.00 - 15.30 WITA') }}" 
                            required
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-semibold text-slate-800 outline-none focus:border-blue-600"
                        >
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Batas Toleransi Waktu SLA Permohonan</label>
                        <input 
                            type="text" 
                            name="sla_hours"
                            value="{{ old('sla_hours', $settings['sla_hours'] ?? '24 Jam Kerja') }}" 
                            required
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-semibold text-slate-800 outline-none focus:border-blue-600"
                        >
                    </div>
                </div>

                <!-- Maintenance Mode Toggle Box -->
                <div class="p-6 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 flex items-center justify-between">
                    <div>
                        <div class="text-xs font-extrabold text-slate-900">Mode Pemeliharaan (Maintenance Mode)</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">Jika diaktifkan, portal publik akan menampilkan layar pemeliharaan sementara dan hanya admin yang dapat mengakses.</div>
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input 
                                type="checkbox" 
                                name="maintenance_mode" 
                                value="1"
                                {{ !empty($settings['maintenance_mode']) ? 'checked' : '' }}
                                class="w-5 h-5 rounded text-blue-600 focus:ring-blue-500"
                            >
                            <span class="text-xs font-bold text-slate-700">Aktifkan Maintenance</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Form Tab 2: Konfigurasi TTE -->
            <div x-show="currentTab === 'tte'" class="space-y-6">
                <div class="p-5 rounded-2xl bg-blue-50/60 border border-blue-200 flex items-start gap-3">
                    <i class="fa-solid fa-circle-check text-blue-600 text-base mt-0.5"></i>
                    <div class="text-xs text-blue-900 leading-relaxed">
                        <strong>Sistem Tanda Tangan Elektronik (TTE) Kecamatan Mallusetasi Aktif.</strong> 
                        Setiap dokumen surat yang disetujui Camat Mallusetasi secara otomatis dibubuhi tanda tangan elektronik kedinasan dan kode QR verifikasi keaslian.
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">URL Server API Tanda Tangan Elektronik (TTE)</label>
                        <input 
                            type="url" 
                            name="bsre_api_url"
                            value="{{ old('bsre_api_url', $settings['bsre_api_url'] ?? 'https://esign-api.barrukab.go.id/v1/sign/pdf') }}" 
                            required
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-mono text-slate-800 outline-none focus:border-blue-600"
                        >
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">ID Sertifikat Digital Kecamatan</label>
                        <input 
                            type="text" 
                            name="bsre_cert_id"
                            value="{{ old('bsre_cert_id', $settings['bsre_cert_id'] ?? 'CERT-MALLU-2026-092') }}" 
                            required
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-mono text-slate-800 outline-none focus:border-blue-600"
                        >
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-2">
                            PIN Otorisasi Tanda Tangan Elektronik (TTE) Camat (6 Digit) <span class="text-rose-500">*</span>
                        </label>
                        <input 
                            type="password" 
                            name="tte_pin"
                            type="password"
                            value="" 
                            maxlength="6"
                            placeholder="Kosongkan jika tidak ingin mengubah PIN" 
                            class="w-full sm:w-80 px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-mono font-bold tracking-widest text-slate-800 outline-none focus:border-blue-600"
                        >
                        <p class="text-[10px] text-slate-400 mt-1">PIN otorisasi yang wajib dimasukkan setiap kali admin atau pejabat mengesahkan/generate Tanda Tangan Elektronik (TTE) pada dokumen naskah dinas.</p>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-2">Format Tampilan QR Code Tanda Tangan Elektronik (TTE)</label>
                        @php $layout = old('qr_layout', $settings['qr_layout'] ?? 'qr_text'); @endphp
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                            <label class="p-4 rounded-2xl border-2 {{ $layout === 'qr_text' ? 'border-blue-600 bg-blue-50/20' : 'border-slate-200 bg-white' }} flex items-center gap-3 cursor-pointer">
                                <input type="radio" name="qr_layout" value="qr_text" {{ $layout === 'qr_text' ? 'checked' : '' }} class="text-blue-600">
                                <span class="font-bold text-slate-900">QR Code + Teks Legalitas</span>
                            </label>
                            <label class="p-4 rounded-2xl border-2 {{ $layout === 'qr_only' ? 'border-blue-600 bg-blue-50/20' : 'border-slate-200 bg-white' }} flex items-center gap-3 cursor-pointer">
                                <input type="radio" name="qr_layout" value="qr_only" {{ $layout === 'qr_only' ? 'checked' : '' }} class="text-blue-600">
                                <span class="font-bold text-slate-700">QR Code Saja</span>
                            </label>
                            <label class="p-4 rounded-2xl border-2 {{ $layout === 'official_stamp' ? 'border-blue-600 bg-blue-50/20' : 'border-slate-200 bg-white' }} flex items-center gap-3 cursor-pointer">
                                <input type="radio" name="qr_layout" value="official_stamp" {{ $layout === 'official_stamp' ? 'checked' : '' }} class="text-blue-600">
                                <span class="font-bold text-slate-700">Stempel Lambang Resmi</span>
                            </label>
                        </div>
                    </div>

                    <!-- ============================================================ -->
                    <!-- SPESIMEN TANDA TANGAN DIGITAL (CANVAS JS / LEMONADEJS PAD)   -->
                    <!-- ============================================================ -->
                    <div class="md:col-span-2 pt-6 border-t border-slate-200/80 space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <h4 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                                    <i class="fa-solid fa-signature text-blue-600 text-base"></i>
                                    <span>Spesimen Tanda Tangan Digital & Paraf Camat (Canvas JS Signature Pad)</span>
                                </h4>
                                <p class="text-[11px] text-slate-500 mt-0.5">
                                    Bubuhkan tanda tangan atau paraf digital Camat Mallusetasi langsung pada canvas interaktif di bawah ini menggunakan mouse, stylus pen, atau layar sentuh.
                                </p>
                            </div>

                            @if(!empty($profile->tte_signature_image) || !empty($settings['tte_signature_image']))
                                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold shrink-0">
                                    <i class="fa-solid fa-signature text-emerald-600 text-xs"></i>
                                    <span>Spesimen Tanda Tangan Elektronik (TTE) Tersimpan & Aktif</span>
                                </div>
                            @endif
                        </div>

                        <!-- Grid 2 Kolom: Canvas Drawing Pad (Kiri) & Live Document Specimen Preview (Kanan) -->
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                            
                            <!-- Kolom Kiri: Canvas Pad (Col 7) -->
                            <div class="lg:col-span-7 bg-[#F8FAFD] border-2 border-dashed border-slate-300 rounded-3xl p-5 space-y-4">
                                <!-- Toolbar Canvas: Warna Tinta, Ketebalan, & Aksi -->
                                <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-slate-200">
                                    <!-- Pilihan Warna Tinta -->
                                    <div class="flex items-center gap-2">
                                        <span class="text-[11px] font-bold text-slate-600">Tinta:</span>
                                        <div class="flex items-center gap-1.5">
                                            <button 
                                                type="button" 
                                                id="penColorNavy" 
                                                onclick="setPenColor('#0B2247', this)" 
                                                class="w-6 h-6 rounded-full bg-[#0B2247] ring-2 ring-blue-600 ring-offset-2 transition-transform cursor-pointer" 
                                                title="Biru Kedinasan (#0B2247)"
                                            ></button>
                                            <button 
                                                type="button" 
                                                id="penColorBlack" 
                                                onclick="setPenColor('#000000', this)" 
                                                class="w-6 h-6 rounded-full bg-black ring-1 ring-slate-300 hover:scale-110 transition-transform cursor-pointer" 
                                                title="Hitam Pekat (#000000)"
                                            ></button>
                                            <button 
                                                type="button" 
                                                id="penColorBlue" 
                                                onclick="setPenColor('#1E40AF', this)" 
                                                class="w-6 h-6 rounded-full bg-blue-700 ring-1 ring-slate-300 hover:scale-110 transition-transform cursor-pointer" 
                                                title="Biru Resmi (#1E40AF)"
                                            ></button>
                                        </div>
                                    </div>

                                    <!-- Ketebalan Pena -->
                                    <div class="flex items-center gap-2">
                                        <span class="text-[11px] font-bold text-slate-600">Pena:</span>
                                        <div class="flex items-center gap-1 bg-white p-1 rounded-xl border border-slate-200 text-[10px] font-bold">
                                            <button type="button" onclick="setPenWidth(1.5, this)" class="pen-width-btn px-2 py-0.5 rounded-lg hover:bg-slate-100 cursor-pointer">Tipis</button>
                                            <button type="button" onclick="setPenWidth(2.5, this)" class="pen-width-btn px-2 py-0.5 rounded-lg bg-blue-600 text-white cursor-pointer" id="btnPenMedium">Standar</button>
                                            <button type="button" onclick="setPenWidth(4.0, this)" class="pen-width-btn px-2 py-0.5 rounded-lg hover:bg-slate-100 cursor-pointer">Tebal</button>
                                        </div>
                                    </div>

                                    <!-- Tombol Bersihkan & Undo -->
                                    <div class="flex items-center gap-1.5 ml-auto">
                                        <button 
                                            type="button" 
                                            onclick="undoSignatureStroke()" 
                                            class="px-2.5 py-1.5 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 text-xs font-semibold flex items-center gap-1.5 transition-colors cursor-pointer"
                                            title="Urungkan goresan terakhir"
                                        >
                                            <i class="fa-solid fa-rotate-left text-[11px]"></i>
                                            <span>Urung</span>
                                        </button>
                                        <button 
                                            type="button" 
                                            onclick="clearSignaturePad()" 
                                            class="px-2.5 py-1.5 rounded-xl bg-white hover:bg-rose-50 border border-rose-200 text-rose-600 text-xs font-semibold flex items-center gap-1.5 transition-colors cursor-pointer"
                                            title="Bersihkan canvas"
                                        >
                                            <i class="fa-solid fa-trash-can text-[11px]"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </div>

                                <!-- Area HTML5 Canvas Signature Pad -->
                                <div class="relative bg-white rounded-2xl border border-slate-200 shadow-inner overflow-hidden flex flex-col items-center justify-center">
                                    <canvas 
                                        id="simalluSignatureCanvas" 
                                        width="640" 
                                        height="220" 
                                        class="w-full h-[220px] touch-none cursor-crosshair bg-white"
                                    ></canvas>

                                    <!-- Watermark / Guideline garis tanda tangan -->
                                    <div class="pointer-events-none absolute inset-x-8 bottom-10 border-b border-dashed border-slate-300 flex items-center justify-between text-[10px] text-slate-400 font-medium">
                                        <span>&times; Garis Dasar Tanda Tangan Camat</span>
                                        <span>Kecamatan Mallusetasi</span>
                                    </div>

                                    <!-- Instruksi Tanda Tangan (Hilang saat mulai menggambar) -->
                                    <div id="signatureInstruction" class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center text-slate-400 text-xs font-medium">
                                        <i class="fa-solid fa-pen-nib text-xl mb-1 text-slate-300"></i>
                                        <span>Goreskan tanda tangan / paraf Camat di area ini</span>
                                    </div>
                                </div>

                                <!-- Input Hidden untuk Kirim Nilai Base64 ke Form -->
                                <input 
                                    type="hidden" 
                                    name="tte_signature_image" 
                                    id="tte_signature_image" 
                                    value="{{ old('tte_signature_image', $profile->tte_signature_image ?? ($settings['tte_signature_image'] ?? '')) }}"
                                >

                                <!-- Alternatif: Unggah File Gambar Transparan -->
                                <div class="flex items-center justify-between pt-1 text-xs">
                                    <label class="cursor-pointer inline-flex items-center gap-2 text-slate-600 hover:text-blue-600 font-semibold transition-colors">
                                        <i class="fa-solid fa-cloud-arrow-up text-blue-500"></i>
                                        <span>Atau unggah berkas tanda tangan transparan (PNG)</span>
                                        <input type="file" id="uploadSignatureInput" accept="image/png,image/jpeg" class="hidden" onchange="handleSignatureFileUpload(event)">
                                    </label>

                                    <span class="text-[11px] text-slate-400">Resolusi Retina 2x / Format PNG Transparan</span>
                                </div>
                            </div>

                            <!-- Kolom Kanan: Pratinjau Stempel Kedinasan & TTE (Col 5) -->
                            <div class="lg:col-span-5 bg-white border border-slate-200 rounded-3xl p-5 space-y-4 shadow-xs">
                                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                                    <div class="text-xs font-bold text-slate-900 flex items-center gap-2">
                                        <i class="fa-solid fa-stamp text-emerald-600"></i>
                                        <span>Pratinjau Pengesahan Tanda Tangan Elektronik (TTE)</span>
                                    </div>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-blue-50 text-blue-700">Tanda Tangan Elektronik (TTE) Resmi</span>
                                </div>

                                <!-- Simulasi Lembar Naskah Dinas Camat Mallusetasi -->
                                <div class="p-4 rounded-2xl bg-[#FCFDFE] border border-slate-200/90 text-center space-y-2">
                                    <div class="text-[11px] text-slate-500">Palanro, {{ now()->translatedFormat('d F Y') }}</div>
                                    <div class="text-xs font-bold text-slate-800 uppercase tracking-wider">CAMAT MALLUSETASI</div>

                                    <!-- Wadah Tanda Tangan & QR Code TTE -->
                                    <div class="min-h-[110px] flex items-center justify-center p-2 relative">
                                        <!-- Stempel Garis Air / Lambang jika official_stamp -->
                                        <div class="w-16 h-16 rounded-full border-2 border-dashed border-blue-200 flex items-center justify-center absolute opacity-40">
                                            <i class="fa-solid fa-building-columns text-2xl text-blue-600"></i>
                                        </div>

                                        <!-- Render Gambar Tanda Tangan Canvas -->
                                        @php
                                            $activeSig = old('tte_signature_image', $profile->tte_signature_image ?? ($settings['tte_signature_image'] ?? ''));
                                        @endphp
                                        <img 
                                            id="previewSignatureImg" 
                                            src="{{ $activeSig }}" 
                                            alt="Spesimen Tanda Tangan Camat" 
                                            class="max-h-[100px] max-w-full object-contain relative z-10 {{ empty($activeSig) ? 'hidden' : '' }}"
                                        >
                                        <div id="emptySignaturePlaceholder" class="text-[11px] text-slate-400 italic {{ !empty($activeSig) ? 'hidden' : '' }}">
                                            Belum ada goresan tanda tangan
                                        </div>
                                    </div>

                                    <div class="text-xs font-bold text-slate-900 border-b border-slate-800 pb-0.5 inline-block">
                                        {{ $profile->camat_name ?? 'ANDI SANDY MULAPUTRA, S.E., M.M.' }}
                                    </div>
                                    <div class="text-[10px] text-slate-500 font-mono">
                                        NIP. {{ $profile->camat_nip ?? '198105142006041014' }}
                                    </div>
                                    <div class="pt-2">
                                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 text-[10px] font-semibold border border-emerald-200">
                                            <i class="fa-solid fa-shield-halved text-emerald-600"></i>
                                            <span>Segel Digital Tanda Tangan Elektronik (TTE) / Sah Hukum</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Tab 3: Notifikasi WhatsApp Gateway -->
            <div x-show="currentTab === 'notification'" class="space-y-6">
                <div class="p-5 rounded-2xl bg-emerald-50/70 border border-emerald-200 flex items-start gap-3">
                    <i class="fa-brands fa-whatsapp text-emerald-600 text-lg mt-0.5"></i>
                    <div class="text-xs text-emerald-900 leading-relaxed">
                        <strong>WhatsApp Gateway Fonnte Terintegrasi.</strong> 
                        Sistem secara otomatis mengirimkan notifikasi saat pendaftaran masyarakat, verifikasi identitas warga, pengajuan surat masuk, pengesahan surat digital Camat, dan status aduan.
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Nomor Pengirim WhatsApp Resmi</label>
                        <input 
                            type="text" 
                            name="whatsapp_sender"
                            value="{{ old('whatsapp_sender', $settings['whatsapp_sender'] ?? '+62 821-9988-7700') }}" 
                            required
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-mono font-bold text-slate-800 outline-none focus:border-blue-600"
                        >
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">API Token Fonnte</label>
                        <input 
                            type="text" 
                            name="whatsapp_token"
                            type="password"
                            value="{{ old('whatsapp_token', $settings['whatsapp_token'] ?? '') }}" 
                            required
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-mono text-slate-800 outline-none focus:border-blue-600"
                        >
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-2">Template Notifikasi Surat Selesai Disahkan</label>
                        <textarea 
                            name="whatsapp_template" 
                            rows="4" 
                            required
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 font-mono outline-none focus:border-blue-600 leading-relaxed"
                        >{{ old('whatsapp_template', $settings['whatsapp_template'] ?? 'Halo {nama_pemohon}, permohonan surat {jenis_surat} dengan nomor referensi {nomor_surat} telah selesai diverifikasi dan disahkan oleh Camat Mallusetasi. Dokumen digital dengan Tanda Tangan Elektronik Tanda Tangan Elektronik (Tanda Tangan Elektronik (TTE)) resmi dapat diunduh pada tautan berikut: {link_unduh}. Terima kasih.') }}</textarea>
                    </div>
                </div>

                <!-- Sub-bagian: Konfigurasi Email SMTP Gmail -->
                @php
                    $smtpReady = !empty($smtpStatus['has_password']);
                    $smtpSource = $smtpStatus['source'] ?? 'missing';
                @endphp
                <div class="pt-6 border-t border-slate-100 space-y-5">
                    <div class="p-5 rounded-2xl {{ $smtpReady ? 'bg-blue-50/70 border-blue-200 text-blue-900' : 'bg-amber-50/80 border-amber-200 text-amber-900' }} border flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-3">
                            <i class="fa-solid {{ $smtpReady ? 'fa-envelope-circle-check text-blue-600' : 'fa-triangle-exclamation text-amber-600' }} text-lg mt-0.5 shrink-0"></i>
                            <div class="text-xs leading-relaxed">
                                <div class="font-extrabold flex items-center gap-2 flex-wrap">
                                    <span>SMTP Email Masuk Warga (Gmail)</span>
                                    @if($smtpReady)
                                        <span class="px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 text-[10px] font-black uppercase">
                                            Siap ({{ $smtpSource === 'settings' ? 'Panel Admin' : '.env' }})
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-md bg-rose-100 text-rose-800 text-[10px] font-black uppercase">
                                            Sandi Aplikasi Belum Diisi
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-1">
                                    Formulir <strong>Kirim Pesan</strong> di beranda mengirim email langsung ke <strong>{{ $smtpStatus['target_email'] ?? 'kecmaltas@gmail.com' }}</strong> melalui server SMTP Gmail.
                                    @unless($smtpReady)
                                        Masukkan <strong>16 digit Google App Password (Sandi Aplikasi)</strong> akun Gmail di bawah ini lalu simpan agar pesan warga masuk ke inbox Gmail.
                                    @endunless
                                </p>
                            </div>
                        </div>

                        <button
                            type="submit"
                            form="test-email-form"
                            class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shrink-0 inline-flex items-center gap-2 cursor-pointer transition-colors"
                        >
                            <i class="fa-solid fa-paper-plane text-[11px]"></i>
                            <span>Kirim Email Uji Coba</span>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">Email Akun Pengirim / Username Gmail SMTP</label>
                            <input
                                type="email"
                                name="smtp_username"
                                value="{{ old('smtp_username', $settings['smtp_username'] ?? ($smtpStatus['username'] ?? 'kecmaltas@gmail.com')) }}"
                                placeholder="kecmaltas@gmail.com"
                                class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-mono font-bold text-slate-800 outline-none focus:border-blue-600"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Sandi Aplikasi Gmail (16 Digit App Password)
                                @if($smtpReady)
                                    <span class="text-emerald-600 font-semibold">(Sudah Tersimpan)</span>
                                @endif
                            </label>
                            <input
                                type="password"
                                name="smtp_app_password"
                                autocomplete="new-password"
                                placeholder="{{ $smtpReady ? 'Biarkan kosong jika tidak ingin mengubah' : 'Contoh: abcd efgh ijkl mnop' }}"
                                class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-mono text-slate-800 outline-none focus:border-blue-600"
                            >
                            <p class="text-[11px] text-slate-500 mt-1.5 leading-relaxed">
                                Buat pada <span class="font-mono text-slate-700">myaccount.google.com/apppasswords</span> (wajib aktifkan Verifikasi 2 Langkah pada akun Gmail).
                            </p>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">Host SMTP</label>
                            <input
                                type="text"
                                name="smtp_host"
                                value="{{ old('smtp_host', $settings['smtp_host'] ?? ($smtpStatus['host'] ?? 'smtp.gmail.com')) }}"
                                placeholder="smtp.gmail.com"
                                class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-mono text-slate-800 outline-none focus:border-blue-600"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">Port SMTP</label>
                            <select
                                name="smtp_port"
                                class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-mono font-bold text-slate-800 outline-none focus:border-blue-600"
                            >
                                @php $currentSmtpPort = (int) old('smtp_port', $settings['smtp_port'] ?? ($smtpStatus['port'] ?? 587)); @endphp
                                <option value="587" {{ $currentSmtpPort === 587 ? 'selected' : '' }}>587 (STARTTLS - Direkomendasikan)</option>
                                <option value="465" {{ $currentSmtpPort === 465 ? 'selected' : '' }}>465 (SSL / SMTPS)</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Tab 4: Keamanan & Cadangan Data -->
            <div x-show="currentTab === 'security'" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Batas Kedaluwarsa Sesi Admin (Menit)</label>
                        <input 
                            type="number" 
                            name="session_lifetime"
                            value="{{ old('session_lifetime', $settings['session_lifetime'] ?? '60') }}" 
                            min="5" 
                            max="1440" 
                            required
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-semibold text-slate-800 outline-none focus:border-blue-600"
                        >
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Maksimal Percobaan Login Gagal</label>
                        <input 
                            type="number" 
                            name="max_login_attempts"
                            value="{{ old('max_login_attempts', $settings['max_login_attempts'] ?? '5') }}" 
                            min="1" 
                            max="20" 
                            required
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-semibold text-slate-800 outline-none focus:border-blue-600"
                        >
                    </div>
                </div>

                <div class="p-6 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <div class="text-xs font-extrabold text-slate-900">Cadangan Basis Data (Database Backup)</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">Pencadangan data dan struktur basis data MySQL portal Kecamatan Mallusetasi secara terjadwal.</div>
                    </div>
                    <a 
                        href="{{ route('admin.logs.export') }}"
                        class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shrink-0 cursor-pointer inline-flex items-center"
                    >
                        <i class="fa-solid fa-download mr-1.5"></i>
                        <span>Unduh Snapshot Log Audit</span>
                    </a>
                </div>
            </div>

            <!-- Form Tab 5: URL Portal Kelurahan & Desa -->
            <div x-show="currentTab === 'villages'" class="space-y-6">
                @php
                    $villageUrlFields = [
                        'kelurahan' => [
                            ['key' => 'palanro', 'label' => 'Kelurahan Palanro', 'default' => 'https://palanro.barrukab.go.id'],
                            ['key' => 'mallawa', 'label' => 'Kelurahan Mallawa', 'default' => 'https://mallawa.barrukab.go.id'],
                            ['key' => 'bojo_baru', 'label' => 'Kelurahan Bojo Baru', 'default' => 'https://bojobaru.barrukab.go.id'],
                        ],
                        'desa' => [
                            ['key' => 'cilellang', 'label' => 'Desa Cilellang', 'default' => 'https://desa-cilellang.barrukab.go.id'],
                            ['key' => 'nepo', 'label' => 'Desa Nepo', 'default' => 'https://desa-nepo.barrukab.go.id'],
                            ['key' => 'bojo', 'label' => 'Desa Bojo', 'default' => 'https://desa-bojo.barrukab.go.id'],
                            ['key' => 'kupa', 'label' => 'Desa Kupa', 'default' => 'https://desa-kupa.barrukab.go.id'],
                            ['key' => 'manuba', 'label' => 'Desa Manuba', 'default' => 'https://desa-manuba.barrukab.go.id'],
                        ],
                    ];
                @endphp

                <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200/70 text-xs text-blue-900 flex items-start gap-3">
                    <i class="fa-solid fa-circle-info text-blue-600 mt-0.5"></i>
                    <div>
                        Atur tautan URL resmi masing-masing website <strong>Kelurahan &amp; Desa</strong> yang tampil pada menu navigasi <strong>Kelurahan/Desa</strong> di website publik Kecamatan Mallusetasi.
                    </div>
                </div>

                <div class="space-y-4">
                    <h4 class="text-xs font-extrabold text-slate-700 uppercase tracking-wider flex items-center gap-2">
                        <span class="w-1.5 h-4 bg-blue-600 rounded-full"></span>
                        <span>Kelurahan (3 Wilayah)</span>
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach($villageUrlFields['kelurahan'] as $vField)
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-2">{{ $vField['label'] }}</label>
                                <input 
                                    type="url" 
                                    name="village_urls[{{ $vField['key'] }}]"
                                    value="{{ old('village_urls.' . $vField['key'], $settings['village_urls'][$vField['key']] ?? $vField['default']) }}"
                                    placeholder="{{ $vField['default'] }}"
                                    class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-mono text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 outline-none transition-all"
                                >
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-4 pt-2 border-t border-slate-100">
                    <h4 class="text-xs font-extrabold text-slate-700 uppercase tracking-wider flex items-center gap-2">
                        <span class="w-1.5 h-4 bg-emerald-600 rounded-full"></span>
                        <span>Desa (5 Wilayah)</span>
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($villageUrlFields['desa'] as $vField)
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-2">{{ $vField['label'] }}</label>
                                <input 
                                    type="url" 
                                    name="village_urls[{{ $vField['key'] }}]"
                                    value="{{ old('village_urls.' . $vField['key'], $settings['village_urls'][$vField['key']] ?? $vField['default']) }}"
                                    placeholder="{{ $vField['default'] }}"
                                    class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-mono text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 outline-none transition-all"
                                >
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Bottom Save Button -->
            <div class="pt-6 border-t border-slate-100 flex justify-end">
                <button 
                    type="submit" 
                    class="px-8 py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-black text-xs shadow-md shadow-blue-500/20 hover:shadow-lg transition-all flex items-center gap-2 cursor-pointer"
                >
                    <i class="fa-solid fa-floppy-disk text-xs"></i>
                    <span>Simpan Perubahan Pengaturan</span>
                </button>
            </div>

        </div>
    </form>

    <!-- Form Terpisah Uji Coba Email SMTP -->
    <form id="test-email-form" action="{{ route('admin.settings.test-email') }}" method="POST" class="hidden">
        @csrf
    </form>

</div>

<!-- ============================================================ -->
<!-- SCRIPT JAVASCRIPT SIGNATURE PAD (CANVAS JS / LEMONADEJS PAD) -->
<!-- ============================================================ -->
<script src="https://cdn.jsdelivr.net/npm/lemonadejs/dist/lemonade.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@lemonadejs/signature/dist/index.min.js"></script>

<script>
(function() {
    let canvas, ctx;
    let isDrawing = false;
    let currentColor = '#0B2247';
    let currentWidth = 2.5;
    let strokesHistory = [];
    let currentStroke = [];

    document.addEventListener('DOMContentLoaded', initSignaturePad);

    function initSignaturePad() {
        canvas = document.getElementById('simalluSignatureCanvas');
        if (!canvas) return;

        ctx = canvas.getContext('2d');

        // Setup resolusi tinggi (Retina display)
        setupCanvasResolution();
        window.addEventListener('resize', setupCanvasResolution);

        // Pasang event drawing: Mouse & Touch/Stylus
        canvas.addEventListener('mousedown', startDrawing);
        canvas.addEventListener('mousemove', draw);
        canvas.addEventListener('mouseup', stopDrawing);
        canvas.addEventListener('mouseleave', stopDrawing);

        canvas.addEventListener('touchstart', handleTouchStart, { passive: false });
        canvas.addEventListener('touchmove', handleTouchMove, { passive: false });
        canvas.addEventListener('touchend', stopDrawing, { passive: false });
        canvas.addEventListener('touchcancel', stopDrawing, { passive: false });

        // Jika sudah ada tanda tangan tersimpan, muat ke canvas
        const savedVal = document.getElementById('tte_signature_image')?.value;
        if (savedVal && savedVal.startsWith('data:image')) {
            loadSignatureFromDataUrl(savedVal);
        }
    }

    function setupCanvasResolution() {
        if (!canvas) canvas = document.getElementById('simalluSignatureCanvas');
        if (!canvas) return;
        if (!ctx) ctx = canvas.getContext('2d');

        const rect = canvas.getBoundingClientRect();
        const dpr = window.devicePixelRatio || 1;

        let width = rect.width;
        let height = rect.height;

        if (!width || width < 20) {
            width = canvas.parentElement?.offsetWidth || canvas.offsetWidth || 640;
        }
        if (!height || height < 20) {
            height = 220;
        }

        // Simpan data lama jika ada
        let savedData = null;
        if (strokesHistory.length > 0) {
            savedData = canvas.toDataURL();
        } else {
            const savedVal = document.getElementById('tte_signature_image')?.value;
            if (savedVal && savedVal.startsWith('data:image')) {
                savedData = savedVal;
            }
        }

        canvas.width = Math.round(width * dpr);
        canvas.height = Math.round(height * dpr);

        ctx.setTransform(1, 0, 0, 1, 0, 0);
        ctx.scale(dpr, dpr);
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        ctx.strokeStyle = currentColor;
        ctx.lineWidth = currentWidth;

        if (savedData) {
            loadSignatureFromDataUrl(savedData);
        }
    }

    function getCoordinates(e) {
        const rect = canvas.getBoundingClientRect();
        return {
            x: e.clientX - rect.left,
            y: e.clientY - rect.top
        };
    }

    function startDrawing(e) {
        isDrawing = true;
        const coords = getCoordinates(e);
        currentStroke = [{
            x: coords.x,
            y: coords.y,
            color: currentColor,
            width: currentWidth
        }];

        ctx.beginPath();
        ctx.moveTo(coords.x, coords.y);

        // Sembunyikan instruksi
        const instr = document.getElementById('signatureInstruction');
        if (instr) instr.style.display = 'none';
    }

    function draw(e) {
        if (!isDrawing) return;
        const coords = getCoordinates(e);

        ctx.strokeStyle = currentColor;
        ctx.lineWidth = currentWidth;
        ctx.lineTo(coords.x, coords.y);
        ctx.stroke();

        currentStroke.push({
            x: coords.x,
            y: coords.y,
            color: currentColor,
            width: currentWidth
        });
    }

    function stopDrawing() {
        if (!isDrawing) return;
        isDrawing = false;
        ctx.closePath();

        if (currentStroke.length > 0) {
            strokesHistory.push([...currentStroke]);
            currentStroke = [];
            updateSignatureOutput();
        }
    }

    function handleTouchStart(e) {
        e.preventDefault();
        if (e.touches.length === 1) {
            startDrawing(e.touches[0]);
        }
    }

    function handleTouchMove(e) {
        e.preventDefault();
        if (e.touches.length === 1) {
            draw(e.touches[0]);
        }
    }

    function redrawHistory() {
        const rect = canvas.getBoundingClientRect();
        ctx.clearRect(0, 0, rect.width, rect.height);

        strokesHistory.forEach(stroke => {
            if (stroke.length === 0) return;
            ctx.beginPath();
            ctx.strokeStyle = stroke[0].color;
            ctx.lineWidth = stroke[0].width;
            ctx.moveTo(stroke[0].x, stroke[0].y);

            for (let i = 1; i < stroke.length; i++) {
                ctx.lineTo(stroke[i].x, stroke[i].y);
            }
            ctx.stroke();
            ctx.closePath();
        });

        // Kembalikan warna & ketebalan aktif
        ctx.strokeStyle = currentColor;
        ctx.lineWidth = currentWidth;

        updateSignatureOutput();
    }

    function updateSignatureOutput() {
        const input = document.getElementById('tte_signature_image');
        const previewImg = document.getElementById('previewSignatureImg');
        const emptyHolder = document.getElementById('emptySignaturePlaceholder');
        const instr = document.getElementById('signatureInstruction');

        if (strokesHistory.length === 0) {
            if (input) input.value = '';
            if (previewImg) {
                previewImg.src = '';
                previewImg.classList.add('hidden');
            }
            if (emptyHolder) emptyHolder.classList.remove('hidden');
            if (instr) instr.style.display = 'flex';
            return;
        }

        const dataUrl = canvas.toDataURL('image/png');
        if (input) input.value = dataUrl;
        if (previewImg) {
            previewImg.src = dataUrl;
            previewImg.classList.remove('hidden');
        }
        if (emptyHolder) emptyHolder.classList.add('hidden');
        if (instr) instr.style.display = 'none';
    }

    function loadSignatureFromDataUrl(dataUrl) {
        if (!dataUrl || !dataUrl.startsWith('data:image')) return;
        const img = new Image();
        img.onload = function() {
            if (!canvas) canvas = document.getElementById('simalluSignatureCanvas');
            if (!canvas) return;
            if (!ctx) ctx = canvas.getContext('2d');

            const rect = canvas.getBoundingClientRect();
            const w = rect.width > 20 ? rect.width : (canvas.parentElement?.offsetWidth || 640);
            const h = rect.height > 20 ? rect.height : 220;

            ctx.clearRect(0, 0, w, h);
            ctx.drawImage(img, 0, 0, w, h);

            const instr = document.getElementById('signatureInstruction');
            if (instr) instr.style.display = 'none';

            const emptyHolder = document.getElementById('emptySignaturePlaceholder');
            if (emptyHolder) emptyHolder.classList.add('hidden');

            const previewImg = document.getElementById('previewSignatureImg');
            if (previewImg) {
                previewImg.src = dataUrl;
                previewImg.classList.remove('hidden');
            }
        };
        img.src = dataUrl;
    }

    // Ekspor fungsi global untuk toolbar & tab switcher
    window.setupCanvasResolution = setupCanvasResolution;
    window.setPenColor = function(color, btn) {
        currentColor = color;
        if (ctx) ctx.strokeStyle = color;

        // Perbarui highlight ring button
        document.querySelectorAll('#penColorNavy, #penColorBlack, #penColorBlue').forEach(el => {
            el.classList.remove('ring-2', 'ring-blue-600', 'ring-offset-2');
            el.classList.add('ring-1', 'ring-slate-300');
        });
        if (btn) {
            btn.classList.remove('ring-1', 'ring-slate-300');
            btn.classList.add('ring-2', 'ring-blue-600', 'ring-offset-2');
        }
    };

    window.setPenWidth = function(width, btn) {
        currentWidth = width;
        if (ctx) ctx.lineWidth = width;

        document.querySelectorAll('.pen-width-btn').forEach(el => {
            el.classList.remove('bg-blue-600', 'text-white');
            el.classList.add('hover:bg-slate-100');
        });
        if (btn) {
            btn.classList.remove('hover:bg-slate-100');
            btn.classList.add('bg-blue-600', 'text-white');
        }
    };

    window.clearSignaturePad = function() {
        strokesHistory = [];
        currentStroke = [];
        const rect = canvas.getBoundingClientRect();
        ctx.clearRect(0, 0, rect.width, rect.height);
        updateSignatureOutput();
    };

    window.undoSignatureStroke = function() {
        if (strokesHistory.length > 0) {
            strokesHistory.pop();
            redrawHistory();
        }
    };

    window.handleSignatureFileUpload = function(e) {
        const file = e.target.files?.[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function(evt) {
            loadSignatureFromDataUrl(evt.target.result);
            const input = document.getElementById('tte_signature_image');
            if (input) input.value = evt.target.result;
        };
        reader.readAsDataURL(file);
    };
})();
</script>
@endsection
