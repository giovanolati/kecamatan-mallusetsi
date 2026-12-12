@extends('layouts.admin')

@section('title', 'Pengaturan Sistem')
@section('page_title', 'Pengaturan Sistem')
@section('page_subtitle', 'Konfigurasi & Integrasi')

@section('content')
<div 
    class="space-y-8" 
    x-data="{ 
        currentTab: {{ $errors->hasAny(['current_tte_pin', 'tte_pin', 'tte_pin_confirmation', 'session_lifetime', 'max_login_attempts', 'citizen_idle_timeout_minutes']) ? "'security'" : "(new URLSearchParams(window.location.search).get('tab') || window.location.hash.replace('#', '') || 'general')" }} 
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
                'subtitle' => 'Tanda Tangan Elektronik (TTE) Aktif',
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
                <button 
                    type="button" 
                    @click="currentTab = 'google_drive'" 
                    :class="currentTab === 'google_drive' ? 'bg-blue-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    class="px-5 py-2.5 rounded-xl transition-all cursor-pointer flex items-center gap-2"
                >
                    <i class="fa-brands fa-google-drive"></i>
                    <span>Google Drive API</span>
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
                </div>

                <!-- URL Media Sosial Footer Publik -->
                <div class="p-6 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 space-y-4">
                    <div>
                        <div class="text-xs font-extrabold text-slate-900">URL Media Sosial Resmi (Footer Publik)</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">Atur tautan akun Facebook, Instagram, dan TikTok yang tampil di footer website publik. Kosongkan jika ingin menyembunyikan ikon tertentu.</div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1.5">
                                <i class="fa-brands fa-facebook text-blue-600 mr-1"></i> URL Facebook
                            </label>
                            <input
                                type="url"
                                name="social_urls[facebook]"
                                value="{{ old('social_urls.facebook', $settings['social_urls']['facebook'] ?? 'https://www.facebook.com') }}"
                                placeholder="https://www.facebook.com/..."
                                class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200/80 text-xs font-mono text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none"
                            >
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1.5">
                                <i class="fa-brands fa-instagram text-pink-600 mr-1"></i> URL Instagram
                            </label>
                            <input
                                type="url"
                                name="social_urls[instagram]"
                                value="{{ old('social_urls.instagram', $settings['social_urls']['instagram'] ?? 'https://www.instagram.com') }}"
                                placeholder="https://www.instagram.com/..."
                                class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200/80 text-xs font-mono text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none"
                            >
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1.5">
                                <i class="fa-brands fa-tiktok text-slate-900 mr-1"></i> URL TikTok
                            </label>
                            <input
                                type="url"
                                name="social_urls[tiktok]"
                                value="{{ old('social_urls.tiktok', $settings['social_urls']['tiktok'] ?? 'https://www.tiktok.com') }}"
                                placeholder="https://www.tiktok.com/@..."
                                class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200/80 text-xs font-mono text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none"
                            >
                        </div>
                    </div>
                </div>

                <!-- Maintenance Mode Toggle Box -->
                <div class="p-6 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <div class="text-xs font-extrabold text-slate-900">Mode Pemeliharaan (Maintenance Mode)</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">Jika diaktifkan, portal publik akan menampilkan layar pemeliharaan sementara dan hanya admin yang dapat mengakses.</div>
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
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

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-3 border-t border-slate-200/70">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1.5">Estimasi Tanggal &amp; Waktu Mulai (WITA)</label>
                            <input
                                type="datetime-local"
                                name="maintenance_start_at"
                                value="{{ old('maintenance_start_at', $settings['maintenance_start_at'] ?? now()->format('Y-m-d\TH:i')) }}"
                                class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200/80 text-xs font-semibold text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none"
                            >
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1.5">Estimasi Tanggal &amp; Waktu Selesai (WITA)</label>
                            <input
                                type="datetime-local"
                                name="maintenance_end_at"
                                value="{{ old('maintenance_end_at', $settings['maintenance_end_at'] ?? now()->addHours(2)->format('Y-m-d\TH:i')) }}"
                                class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200/80 text-xs font-semibold text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none"
                            >
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Tab 6: Google Drive API & OAuth -->
            <div x-show="currentTab === 'google_drive'" class="space-y-6">
                @php
                    $gdEnabled = filter_var($settings['google_drive_enabled'] ?? true, FILTER_VALIDATE_BOOLEAN);
                    $gdHasSecret = !empty($driveCreds['has_client_secret']);
                    $gdHasApiKey = !empty($driveCreds['has_api_key']);
                    $gdRedirectUri = route('account.google-drive.callback');
                @endphp

                <div class="p-5 rounded-2xl bg-gradient-to-r from-blue-50/80 to-sky-50/70 border border-blue-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-3.5">
                        <div class="w-11 h-11 rounded-2xl bg-white border border-blue-200 text-blue-600 flex items-center justify-center shrink-0 text-lg shadow-2xs">
                            <i class="fa-brands fa-google-drive"></i>
                        </div>
                        <div class="space-y-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <h4 class="text-sm font-extrabold text-slate-900">Integrasi Penyimpanan Surat TTE ke Google Drive Warga</h4>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ ($gdEnabled && !empty($driveCreds['client_id']) && $gdHasSecret) ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                    {{ ($gdEnabled && !empty($driveCreds['client_id']) && $gdHasSecret) ? 'Siap Digunakan' : 'Perlu Konfigurasi' }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Ketika warga menghubungkan Google Drive di halaman <strong>Profil Pribadi</strong>, setiap surat permohonan yang telah diterbitkan dan ditandatangani elektronik (TTE) oleh Camat akan otomatis tersimpan ke akun Google Drive warga tersebut.
                            </p>
                        </div>
                    </div>

                    <label class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-white border border-slate-200 cursor-pointer shrink-0 select-none">
                        <input
                            type="checkbox"
                            name="google_drive_enabled"
                            value="1"
                            {{ $gdEnabled ? 'checked' : '' }}
                            class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"
                        >
                        <span class="text-xs font-bold text-slate-800">Aktifkan Google Drive</span>
                    </label>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">
                            Google OAuth Client ID
                        </label>
                        <input
                            type="text"
                            name="google_drive_client_id"
                            value="{{ old('google_drive_client_id', $driveCreds['client_id'] ?? '') }}"
                            placeholder="xxxx.apps.googleusercontent.com"
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-mono text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 outline-none transition-all"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">
                            Google OAuth Client Secret
                            @if($gdHasSecret)
                                <span class="ml-1.5 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">Tersimpan Terenkripsi</span>
                            @endif
                        </label>
                        <input
                            type="password"
                            name="google_drive_client_secret"
                            value=""
                            autocomplete="new-password"
                            placeholder="{{ $gdHasSecret ? 'Biarkan kosong jika tidak ingin mengubah Client Secret' : 'Masukkan Client Secret (GOCSPX-...)' }}"
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-mono text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 outline-none transition-all"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">
                            Google Drive API Key
                            @if($gdHasApiKey)
                                <span class="ml-1.5 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">API Key Tersimpan</span>
                            @endif
                        </label>
                        <input
                            type="password"
                            name="google_drive_api_key"
                            value=""
                            autocomplete="new-password"
                            placeholder="{{ $gdHasApiKey ? 'Biarkan kosong jika tidak ingin mengubah API Key' : 'Masukkan API Key Google Cloud (AIza...)' }}"
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-mono text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 outline-none transition-all"
                        >
                        <p class="text-[11px] text-slate-400 mt-1.5">Disimpan aman dalam bentuk terenkripsi pada konfigurasi sistem.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">
                            Nama Folder Tujuan di Google Drive Warga
                        </label>
                        <input
                            type="text"
                            name="google_drive_folder_name"
                            value="{{ old('google_drive_folder_name', $driveCreds['folder_name'] ?? 'Surat TTE Kecamatan Mallusetasi') }}"
                            placeholder="Surat TTE Kecamatan Mallusetasi"
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-semibold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 outline-none transition-all"
                        >
                        <p class="text-[11px] text-slate-400 mt-1.5">Folder ini dibuat otomatis di Google Drive masing-masing warga yang terhubung.</p>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/90 space-y-2">
                    <div class="text-xs font-extrabold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-link text-blue-600"></i>
                        <span>Authorized Redirect URI (Google Cloud Console)</span>
                    </div>
                    <p class="text-[11px] text-slate-600 leading-relaxed">
                        Pastikan URL berikut terdaftar pada bagian <strong>Authorized redirect URIs</strong> di OAuth 2.0 Client Google Cloud Console Anda:
                    </p>
                    <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                        <code id="gdRedirectUriText" class="flex-1 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-mono text-blue-700 break-all select-all">{{ $gdRedirectUri }}</code>
                        <button
                            type="button"
                            onclick="navigator.clipboard?.writeText(document.getElementById('gdRedirectUriText').textContent); this.textContent='Tersalin!'; setTimeout(() => this.textContent='Salin URI', 1800);"
                            class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shrink-0 cursor-pointer transition-colors"
                        >Salin URI</button>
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
                        >{{ old('whatsapp_template', $settings['whatsapp_template'] ?? 'Halo {nama_pemohon}, permohonan surat {jenis_surat} dengan nomor referensi {nomor_surat} telah selesai diverifikasi dan disahkan oleh Camat Mallusetasi. Dokumen digital dengan Tanda Tangan Elektronik (TTE) resmi dapat diunduh pada tautan berikut: {link_unduh}. Terima kasih.') }}</textarea>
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

            <!-- Form Tab 6: Google Drive API & OAuth -->
            <div x-show="currentTab === 'google_drive'" class="space-y-6">
                @php
                    $gdEnabled = filter_var($settings['google_drive_enabled'] ?? true, FILTER_VALIDATE_BOOLEAN);
                    $gdHasSecret = !empty($driveCreds['has_client_secret']);
                    $gdHasApiKey = !empty($driveCreds['has_api_key']);
                    $gdRedirectUri = route('account.google-drive.callback');
                @endphp

                <div class="p-5 rounded-2xl bg-gradient-to-r from-blue-50/80 to-sky-50/70 border border-blue-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-3.5">
                        <div class="w-11 h-11 rounded-2xl bg-white border border-blue-200 text-blue-600 flex items-center justify-center shrink-0 text-lg shadow-2xs">
                            <i class="fa-brands fa-google-drive"></i>
                        </div>
                        <div class="space-y-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <h4 class="text-sm font-extrabold text-slate-900">Integrasi Penyimpanan Surat TTE ke Google Drive Warga</h4>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ ($gdEnabled && !empty($driveCreds['client_id']) && $gdHasSecret) ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                    {{ ($gdEnabled && !empty($driveCreds['client_id']) && $gdHasSecret) ? 'Siap Digunakan' : 'Perlu Konfigurasi' }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Ketika warga menghubungkan Google Drive di halaman <strong>Profil Pribadi</strong>, setiap surat permohonan yang telah diterbitkan dan ditandatangani elektronik (TTE) oleh Camat akan otomatis tersimpan ke akun Google Drive warga tersebut.
                            </p>
                        </div>
                    </div>

                    <label class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-white border border-slate-200 cursor-pointer shrink-0 select-none">
                        <input
                            type="checkbox"
                            name="google_drive_enabled"
                            value="1"
                            {{ $gdEnabled ? 'checked' : '' }}
                            class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"
                        >
                        <span class="text-xs font-bold text-slate-800">Aktifkan Google Drive</span>
                    </label>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">
                            Google OAuth Client ID
                        </label>
                        <input
                            type="text"
                            name="google_drive_client_id"
                            value="{{ old('google_drive_client_id', $driveCreds['client_id'] ?? '') }}"
                            placeholder="xxxx.apps.googleusercontent.com"
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-mono text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 outline-none transition-all"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">
                            Google OAuth Client Secret
                            @if($gdHasSecret)
                                <span class="ml-1.5 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">Tersimpan Terenkripsi</span>
                            @endif
                        </label>
                        <input
                            type="password"
                            name="google_drive_client_secret"
                            value=""
                            autocomplete="new-password"
                            placeholder="{{ $gdHasSecret ? 'Biarkan kosong jika tidak ingin mengubah Client Secret' : 'Masukkan Client Secret (GOCSPX-...)' }}"
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-mono text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 outline-none transition-all"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">
                            Google Drive API Key
                            @if($gdHasApiKey)
                                <span class="ml-1.5 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">API Key Tersimpan</span>
                            @endif
                        </label>
                        <input
                            type="password"
                            name="google_drive_api_key"
                            value=""
                            autocomplete="new-password"
                            placeholder="{{ $gdHasApiKey ? 'Biarkan kosong jika tidak ingin mengubah API Key' : 'Masukkan API Key Google Cloud (AIza...)' }}"
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-mono text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 outline-none transition-all"
                        >
                        <p class="text-[11px] text-slate-400 mt-1.5">Disimpan aman dalam bentuk terenkripsi pada konfigurasi sistem.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">
                            Nama Folder Tujuan di Google Drive Warga
                        </label>
                        <input
                            type="text"
                            name="google_drive_folder_name"
                            value="{{ old('google_drive_folder_name', $driveCreds['folder_name'] ?? 'Surat TTE Kecamatan Mallusetasi') }}"
                            placeholder="Surat TTE Kecamatan Mallusetasi"
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-semibold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 outline-none transition-all"
                        >
                        <p class="text-[11px] text-slate-400 mt-1.5">Folder ini dibuat otomatis di Google Drive masing-masing warga yang terhubung.</p>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/90 space-y-2">
                    <div class="text-xs font-extrabold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-link text-blue-600"></i>
                        <span>Authorized Redirect URI (Google Cloud Console)</span>
                    </div>
                    <p class="text-[11px] text-slate-600 leading-relaxed">
                        Pastikan URL berikut terdaftar pada bagian <strong>Authorized redirect URIs</strong> di OAuth 2.0 Client Google Cloud Console Anda:
                    </p>
                    <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                        <code id="gdRedirectUriText" class="flex-1 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-mono text-blue-700 break-all select-all">{{ $gdRedirectUri }}</code>
                        <button
                            type="button"
                            onclick="navigator.clipboard?.writeText(document.getElementById('gdRedirectUriText').textContent); this.textContent='Tersalin!'; setTimeout(() => this.textContent='Salin URI', 1800);"
                            class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shrink-0 cursor-pointer transition-colors"
                        >Salin URI</button>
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

                <!-- Auto-Logout Warga Saat Tidak Ada Aktivitas (Live Idle Timeout) -->
                <div class="p-6 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <div class="text-xs font-extrabold text-slate-900">Auto-Logout Otomatis Warga (Idle Timeout)</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">Jika diaktifkan, akun warga yang sedang login di website publik akan otomatis ter-logout sendiri apabila tidak ada aktivitas selama batas waktu yang ditentukan.</div>
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
                            <label class="inline-flex items-center gap-2 cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="citizen_idle_logout_enabled"
                                    value="1"
                                    {{ filter_var($settings['citizen_idle_logout_enabled'] ?? true, FILTER_VALIDATE_BOOLEAN) ? 'checked' : '' }}
                                    class="w-5 h-5 rounded text-blue-600 focus:ring-blue-500"
                                >
                                <span class="text-xs font-bold text-slate-700">Aktifkan Auto-Logout</span>
                            </label>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-200/70">
                        <label class="block text-[11px] font-bold text-slate-700 mb-1.5">Batas Waktu Tidak Ada Aktivitas Warga (Menit)</label>
                        <input
                            type="number"
                            name="citizen_idle_timeout_minutes"
                            value="{{ old('citizen_idle_timeout_minutes', $settings['citizen_idle_timeout_minutes'] ?? 15) }}"
                            min="1"
                            max="1440"
                            required
                            class="w-full sm:w-64 px-4 py-2.5 rounded-xl bg-white border border-slate-200/80 text-xs font-semibold text-slate-800 outline-none focus:border-blue-600"
                        >
                        <p class="text-[11px] text-slate-400 mt-1">Default: 15 menit (rentang 1 – 1440 menit).</p>
                    </div>
                </div>

                <!-- Ganti PIN Otorisasi TTE -->
                <div class="p-6 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 space-y-4">
                    <div>
                        <div class="text-xs font-extrabold text-slate-900">Ganti PIN Otorisasi Tanda Tangan Elektronik (TTE)</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">PIN 6 digit digunakan saat mengesahkan/generate Tanda Tangan Elektronik (TTE) pada dokumen resmi dan disimpan terenkripsi di database. Kosongkan jika tidak ingin mengubah PIN saat ini.</div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">PIN TTE Sebelumnya (6 Digit)</label>
                            <input 
                                type="password" 
                                name="current_tte_pin"
                                value="" 
                                maxlength="6"
                                inputmode="numeric"
                                pattern="[0-9]{6}"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"
                                autocomplete="current-password"
                                placeholder="Masukkan PIN saat ini" 
                                class="w-full px-4 py-3 rounded-2xl bg-white border {{ $errors->has('current_tte_pin') ? 'border-rose-400 ring-2 ring-rose-100' : 'border-slate-200/80' }} text-xs font-mono font-bold tracking-widest text-slate-800 outline-none focus:border-blue-600"
                            >
                            @error('current_tte_pin')
                                <p class="text-[11px] font-semibold text-rose-600 mt-1.5">
                                    <i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">PIN TTE Baru (6 Digit)</label>
                            <input 
                                type="password" 
                                name="tte_pin"
                                value="" 
                                maxlength="6"
                                inputmode="numeric"
                                pattern="[0-9]{6}"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"
                                autocomplete="new-password"
                                placeholder="Masukkan 6 digit PIN baru" 
                                class="w-full px-4 py-3 rounded-2xl bg-white border {{ $errors->has('tte_pin') ? 'border-rose-400 ring-2 ring-rose-100' : 'border-slate-200/80' }} text-xs font-mono font-bold tracking-widest text-slate-800 outline-none focus:border-blue-600"
                            >
                            @error('tte_pin')
                                <p class="text-[11px] font-semibold text-rose-600 mt-1.5">
                                    <i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">Konfirmasi PIN TTE Baru</label>
                            <input 
                                type="password" 
                                name="tte_pin_confirmation"
                                value="" 
                                maxlength="6"
                                inputmode="numeric"
                                pattern="[0-9]{6}"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"
                                autocomplete="new-password"
                                placeholder="Ulangi 6 digit PIN baru" 
                                class="w-full px-4 py-3 rounded-2xl bg-white border {{ $errors->has('tte_pin_confirmation') ? 'border-rose-400 ring-2 ring-rose-100' : 'border-slate-200/80' }} text-xs font-mono font-bold tracking-widest text-slate-800 outline-none focus:border-blue-600"
                            >
                            @error('tte_pin_confirmation')
                                <p class="text-[11px] font-semibold text-rose-600 mt-1.5">
                                    <i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                    <div class="flex justify-end pt-1">
                        <button
                            type="submit"
                            name="action"
                            value="update_tte_pin"
                            class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs transition-colors inline-flex items-center gap-2 cursor-pointer"
                        >
                            <i class="fa-solid fa-key"></i>
                            <span>Ubah PIN TTE</span>
                        </button>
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

            <!-- Form Tab 6: Google Drive API & OAuth -->
            <div x-show="currentTab === 'google_drive'" class="space-y-6">
                @php
                    $gdEnabled = filter_var($settings['google_drive_enabled'] ?? true, FILTER_VALIDATE_BOOLEAN);
                    $gdHasSecret = !empty($driveCreds['has_client_secret']);
                    $gdHasApiKey = !empty($driveCreds['has_api_key']);
                    $gdRedirectUri = route('account.google-drive.callback');
                @endphp

                <div class="p-5 rounded-2xl bg-gradient-to-r from-blue-50/80 to-sky-50/70 border border-blue-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-3.5">
                        <div class="w-11 h-11 rounded-2xl bg-white border border-blue-200 text-blue-600 flex items-center justify-center shrink-0 text-lg shadow-2xs">
                            <i class="fa-brands fa-google-drive"></i>
                        </div>
                        <div class="space-y-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <h4 class="text-sm font-extrabold text-slate-900">Integrasi Penyimpanan Surat TTE ke Google Drive Warga</h4>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ ($gdEnabled && !empty($driveCreds['client_id']) && $gdHasSecret) ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                    {{ ($gdEnabled && !empty($driveCreds['client_id']) && $gdHasSecret) ? 'Siap Digunakan' : 'Perlu Konfigurasi' }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Ketika warga menghubungkan Google Drive di halaman <strong>Profil Pribadi</strong>, setiap surat permohonan yang telah diterbitkan dan ditandatangani elektronik (TTE) oleh Camat akan otomatis tersimpan ke akun Google Drive warga tersebut.
                            </p>
                        </div>
                    </div>

                    <label class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-white border border-slate-200 cursor-pointer shrink-0 select-none">
                        <input
                            type="checkbox"
                            name="google_drive_enabled"
                            value="1"
                            {{ $gdEnabled ? 'checked' : '' }}
                            class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"
                        >
                        <span class="text-xs font-bold text-slate-800">Aktifkan Google Drive</span>
                    </label>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">
                            Google OAuth Client ID
                        </label>
                        <input
                            type="text"
                            name="google_drive_client_id"
                            value="{{ old('google_drive_client_id', $driveCreds['client_id'] ?? '') }}"
                            placeholder="xxxx.apps.googleusercontent.com"
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-mono text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 outline-none transition-all"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">
                            Google OAuth Client Secret
                            @if($gdHasSecret)
                                <span class="ml-1.5 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">Tersimpan Terenkripsi</span>
                            @endif
                        </label>
                        <input
                            type="password"
                            name="google_drive_client_secret"
                            value=""
                            autocomplete="new-password"
                            placeholder="{{ $gdHasSecret ? 'Biarkan kosong jika tidak ingin mengubah Client Secret' : 'Masukkan Client Secret (GOCSPX-...)' }}"
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-mono text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 outline-none transition-all"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">
                            Google Drive API Key
                            @if($gdHasApiKey)
                                <span class="ml-1.5 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">API Key Tersimpan</span>
                            @endif
                        </label>
                        <input
                            type="password"
                            name="google_drive_api_key"
                            value=""
                            autocomplete="new-password"
                            placeholder="{{ $gdHasApiKey ? 'Biarkan kosong jika tidak ingin mengubah API Key' : 'Masukkan API Key Google Cloud (AIza...)' }}"
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-mono text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 outline-none transition-all"
                        >
                        <p class="text-[11px] text-slate-400 mt-1.5">Disimpan aman dalam bentuk terenkripsi pada konfigurasi sistem.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">
                            Nama Folder Tujuan di Google Drive Warga
                        </label>
                        <input
                            type="text"
                            name="google_drive_folder_name"
                            value="{{ old('google_drive_folder_name', $driveCreds['folder_name'] ?? 'Surat TTE Kecamatan Mallusetasi') }}"
                            placeholder="Surat TTE Kecamatan Mallusetasi"
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-semibold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 outline-none transition-all"
                        >
                        <p class="text-[11px] text-slate-400 mt-1.5">Folder ini dibuat otomatis di Google Drive masing-masing warga yang terhubung.</p>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/90 space-y-2">
                    <div class="text-xs font-extrabold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-link text-blue-600"></i>
                        <span>Authorized Redirect URI (Google Cloud Console)</span>
                    </div>
                    <p class="text-[11px] text-slate-600 leading-relaxed">
                        Pastikan URL berikut terdaftar pada bagian <strong>Authorized redirect URIs</strong> di OAuth 2.0 Client Google Cloud Console Anda:
                    </p>
                    <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                        <code id="gdRedirectUriText" class="flex-1 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-mono text-blue-700 break-all select-all">{{ $gdRedirectUri }}</code>
                        <button
                            type="button"
                            onclick="navigator.clipboard?.writeText(document.getElementById('gdRedirectUriText').textContent); this.textContent='Tersalin!'; setTimeout(() => this.textContent='Salin URI', 1800);"
                            class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shrink-0 cursor-pointer transition-colors"
                        >Salin URI</button>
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
