@extends('layouts.public')

@section('title', 'Notifikasi - Pengaturan Akun')
@section('meta_description', 'Atur preferensi pemberitahuan status surat dan pengaduan melalui WhatsApp dan portal Kecamatan Mallusetasi.')
@section('meta_keywords', 'Pengaturan Notifikasi, Pemberitahuan Surat Online, Notifikasi Pengaduan Mallusetasi')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    
    {{-- Banner Atas --}}
    @include('public.account._header', [
        'title' => 'Pengaturan / Notifikasi',
        'subtitle' => 'Atur pemberitahuan layanan sesuai kebutuhan Anda.'
    ])

    {{-- Layout 2 Kolom --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        {{-- Kolom Kiri: Sidebar --}}
        <div class="lg:col-span-3">
            @include('public.account._sidebar')
        </div>

        {{-- Kolom Kanan: Konten Notifikasi Sesuai Mockup --}}
        <div class="lg:col-span-9" data-aos="fade-left" data-aos-duration="700">
            <div class="bg-white border border-slate-200/90 rounded-3xl p-6 sm:p-10 shadow-xs">
                
                {{-- Header Box --}}
                <div class="border-b border-slate-100 pb-6 mb-8">
                    <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest mb-1">
                        PENGATURAN AKUN
                    </div>
                    <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Notifikasi
                    </h3>
                    <p class="text-slate-500 text-xs sm:text-sm mt-1">
                        Atur pemberitahuan layanan sesuai kebutuhan Anda.
                    </p>
                </div>

                {{-- Pengaturan Notifikasi Sistem & Kategori Terpadu (Per Akun & Per Perangkat) --}}
                <div
                    x-data="{
                        supported: false,
                        secureContext: true,
                        permission: 'default',
                        prefEnabled: false,
                        deviceType: 'desktop',
                        deviceLabel: 'Desktop/Laptop',
                        saving: false,
                        saveMessage: '',
                        saveError: '',
                        serverPrefs: @js($devicePrefs ?? []),
                        serverWaEnabled: @json((bool) ($waEnabled ?? true)),
                        categories: {
                            status_surat: true,
                            status_pengaduan: true,
                            info_layanan: true,
                            notif_email: true,
                            notif_wa: @json((bool) ($waEnabled ?? true))
                        },
                        items: [
                            { key: 'status_surat', title: 'Status Pengajuan Surat', desc: 'Terima pembaruan saat permohonan surat diproses, disetujui, atau ditolak admin.', independent: false },
                            { key: 'status_pengaduan', title: 'Status Pengaduan', desc: 'Dapatkan informasi perkembangan tindak lanjut dan tanggapan laporan Anda.', independent: false },
                            { key: 'info_layanan', title: 'Informasi Layanan', desc: 'Pemberitahuan validasi akun dan informasi layanan Kecamatan Mallusetasi.', independent: false },
                            { key: 'notif_email', title: 'Notifikasi Email', desc: 'Terima pemberitahuan resmi melalui alamat email terdaftar akun Anda.', independent: false },
                            { key: 'notif_wa', title: 'Notifikasi WhatsApp', desc: 'Terima informasi status surat, pengaduan, dan validasi akun langsung ke WhatsApp (berjalan independen tanpa izin browser).', independent: true }
                        ],
                        initNotif() {
                            if (window.mallusetasiBrowserNotif) {
                                window.mallusetasiBrowserNotif.hydrateFromServer(this.serverPrefs, this.serverWaEnabled);
                            }
                            this.refreshState();
                            window.addEventListener('mallusetasi-notif-updated', () => this.refreshState());
                        },
                        isItemUnlocked(item) {
                            return Boolean(item && item.independent) || this.isActive;
                        },
                        refreshState() {
                            if (!window.mallusetasiBrowserNotif) return;
                            this.supported = window.mallusetasiBrowserNotif.isSupported();
                            this.secureContext = window.mallusetasiBrowserNotif.isSecureContext();
                            this.permission = window.mallusetasiBrowserNotif.getPermission();
                            this.prefEnabled = window.mallusetasiBrowserNotif.isPreferenceEnabled();
                            this.deviceType = window.mallusetasiBrowserNotif.getDeviceType();
                            this.deviceLabel = window.mallusetasiBrowserNotif.isMobileDevice() ? 'Perangkat Mobile' : 'Desktop/Laptop';
                            this.categories = window.mallusetasiBrowserNotif.getCategories();
                        },
                        get isActive() {
                            return this.supported && this.permission === 'granted' && this.prefEnabled;
                        },
                        async toggleBrowserNotif() {
                            if (!window.mallusetasiBrowserNotif) return;
                            this.saveMessage = '';
                            this.saveError = '';
                            if (!this.supported) {
                                this.saveError = !this.secureContext
                                    ? 'Browser memerlukan koneksi HTTPS untuk mengaktifkan notifikasi sistem.'
                                    : 'Browser perangkat ini belum mendukung API notifikasi.';
                                return;
                            }
                            if (this.isActive) {
                                await window.mallusetasiBrowserNotif.setEnabled(false);
                                this.saveMessage = 'Notifikasi sistem dinonaktifkan untuk ' + this.deviceLabel + ' pada akun ini.';
                            } else {
                                const perm = await window.mallusetasiBrowserNotif.setEnabled(true);
                                if (perm === 'granted') {
                                    window.mallusetasiBrowserNotif.send(
                                        'Notifikasi Sistem Aktif',
                                        this.deviceType === 'mobile'
                                            ? 'Notifikasi masuk ke panel notifikasi HP Anda sesuai kategori yang dipilih.'
                                            : 'Notifikasi desktop/laptop aktif sesuai kategori yang dipilih.',
                                        null,
                                        'mallusetasi-system-active-' + this.deviceType
                                    );
                                    this.saveMessage = 'Izin notifikasi berhasil diaktifkan di ' + this.deviceLabel + '.';
                                } else if (perm === 'denied') {
                                    this.saveError = 'Izin notifikasi ditolak/diblokir oleh browser. Silakan ubah izin di pengaturan situs browser Anda.';
                                }
                            }
                            this.refreshState();
                        },
                        async onCategoryToggle(item) {
                            if (!this.isItemUnlocked(item) || !window.mallusetasiBrowserNotif) return;
                            this.saveMessage = '';
                            this.saveError = '';
                            await window.mallusetasiBrowserNotif.setCategories(this.categories, true);
                        },
                        async savePreferences() {
                            if (!window.mallusetasiBrowserNotif) return;
                            this.saving = true;
                            this.saveMessage = '';
                            this.saveError = '';
                            const ok = await window.mallusetasiBrowserNotif.setCategories(this.categories, true);
                            this.saving = false;
                            if (ok) {
                                this.saveMessage = 'Preferensi notifikasi berhasil disimpan (WhatsApp aktif terpisah dari izin perangkat ' + this.deviceLabel + ').';
                            } else {
                                this.saveError = 'Preferensi tersimpan di perangkat ini, namun gagal disinkronkan ke server.';
                            }
                        },
                        sendTest() {
                            if (!this.isActive || !window.mallusetasiBrowserNotif) return;
                            window.mallusetasiBrowserNotif.send(
                                'Uji Notifikasi Portal Mallusetasi',
                                'Notifikasi tampil di drawer HP / pusat notifikasi desktop sesuai perangkat Anda.',
                                null,
                                'mallusetasi-test-' + this.deviceType
                            );
                        }
                    }"
                    x-init="initNotif()"
                    class="space-y-6"
                >
                    {{-- Box Notifikasi Sistem (Tombol Request Izin Browser) --}}
                    <div class="p-4 sm:p-5 rounded-2xl bg-[#F4F8FD] border border-blue-200/80 space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h4 class="text-sm sm:text-base font-extrabold text-slate-900">
                                        Notifikasi Sistem (<span x-text="deviceLabel"></span>)
                                    </h4>
                                    <span
                                        class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold border bg-white text-slate-700 border-slate-200"
                                        x-text="deviceLabel"
                                    ></span>
                                    <span
                                        class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold border"
                                        :class="isActive ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : (permission === 'denied' ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-amber-50 text-amber-700 border-amber-200')"
                                        x-text="isActive ? 'Aktif' : (permission === 'denied' ? 'Diblokir Browser' : (!prefEnabled ? 'Nonaktif di Perangkat Ini' : 'Belum Diizinkan'))"
                                    ></span>
                                </div>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    Izin dan preferensi notifikasi disimpan terpisah per akun dan per perangkat (HP &amp; Desktop tidak saling memengaruhi).
                                </p>
                                <p x-show="!supported" x-cloak class="text-[11px] font-semibold text-amber-700">
                                    Notifikasi browser hanya tersedia pada koneksi HTTPS (atau tambahkan ke Layar Utama di iOS).
                                </p>
                                <p x-show="permission === 'denied'" x-cloak class="text-[11px] font-semibold text-rose-600">
                                    Izin notifikasi diblokir browser. Buka pengaturan situs (ikon gembok di address bar) untuk mengizinkan notifikasi.
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                                <button
                                    type="button"
                                    x-show="isActive"
                                    x-cloak
                                    @click="sendTest()"
                                    class="px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 text-blue-700 border border-blue-200 text-xs font-bold transition-colors cursor-pointer"
                                >
                                    Uji Notifikasi
                                </button>
                                <button
                                    type="button"
                                    @click="toggleBrowserNotif()"
                                    class="px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer inline-flex items-center gap-2 shadow-2xs"
                                    :class="isActive ? 'bg-emerald-600 hover:bg-emerald-700 text-white' : 'bg-blue-600 hover:bg-blue-700 text-white'"
                                >
                                    <i class="fa-solid" :class="isActive ? 'fa-bell' : 'fa-bell-slash'"></i>
                                    <span x-text="isActive ? 'Notifikasi Sistem Aktif' : 'Aktifkan Notifikasi Sistem'"></span>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Peringatan Kategori Browser Terkunci Jika Belum Diizinkan --}}
                    <div
                        x-show="!isActive"
                        x-cloak
                        class="p-4 rounded-2xl bg-amber-50/90 border border-amber-200 flex items-start gap-3 text-amber-900"
                    >
                        <i class="fa-solid fa-lock text-amber-600 mt-0.5 shrink-0"></i>
                        <div class="text-xs leading-relaxed">
                            <span class="font-extrabold block">Kategori notifikasi browser/perangkat terkunci</span>
                            Klik tombol <strong>Aktifkan Notifikasi Sistem</strong> di atas untuk membuka kategori notifikasi browser pada perangkat ini. <strong>Notifikasi WhatsApp</strong> tetap aktif dan dapat diatur secara terpisah.
                        </div>
                    </div>

                    {{-- Pesan Umpan Balik Simpan --}}
                    <div x-show="saveMessage" x-cloak class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-600 shrink-0"></i>
                        <span x-text="saveMessage"></span>
                    </div>
                    <div x-show="saveError" x-cloak class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation text-rose-600 shrink-0"></i>
                        <span x-text="saveError"></span>
                    </div>

                    <form @submit.prevent="savePreferences()" class="space-y-1">
                        <template x-for="item in items" :key="item.key">
                            <label
                                class="flex items-center justify-between gap-4 py-4 border-b border-slate-100 transition-opacity"
                                :class="isItemUnlocked(item) ? 'cursor-pointer opacity-100' : 'cursor-not-allowed opacity-55'"
                            >
                                <div class="pr-2 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h4 class="text-sm sm:text-base font-extrabold text-slate-900" x-text="item.title"></h4>
                                        <span x-show="!isItemUnlocked(item)" x-cloak class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[10px] font-bold">
                                            <i class="fa-solid fa-lock text-[9px]"></i> Terkunci
                                        </span>
                                        <span x-show="item.independent" x-cloak class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">
                                            <i class="fa-brands fa-whatsapp text-[10px]"></i> Independen
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-0.5 leading-relaxed" x-text="item.desc"></p>
                                </div>

                                <div class="relative shrink-0 inline-flex items-center">
                                    <input
                                        type="checkbox"
                                        class="sr-only"
                                        :disabled="!isItemUnlocked(item)"
                                        x-model="categories[item.key]"
                                        @change="onCategoryToggle(item)"
                                    >
                                    <div
                                        class="relative inline-flex h-6 w-11 shrink-0 rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out"
                                        :class="(isItemUnlocked(item) && categories[item.key]) ? (item.independent ? 'bg-emerald-600' : 'bg-blue-600') : 'bg-slate-200'"
                                    >
                                        <span
                                            class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-md ring-0 transition duration-200 ease-in-out"
                                            :class="(isItemUnlocked(item) && categories[item.key]) ? 'translate-x-5' : 'translate-x-0'"
                                        ></span>
                                    </div>
                                </div>
                            </label>
                        </template>

                        {{-- Tombol Simpan Pengaturan --}}
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-5">
                            <p class="text-[11px] text-slate-400">
                                Preferensi browser berlaku di <strong class="text-slate-600" x-text="deviceLabel"></strong>; preferensi WhatsApp berlaku independen untuk akun ini.
                            </p>
                            <button
                                type="submit"
                                :disabled="saving"
                                class="w-full sm:w-auto px-8 py-3.5 rounded-xl text-white font-bold text-sm transition-all inline-flex items-center justify-center gap-2"
                                :class="saving ? 'bg-slate-300 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700 shadow-md shadow-blue-500/20 hover:shadow-lg cursor-pointer'"
                            >
                                <i class="fa-solid fa-floppy-disk text-xs"></i>
                                <span x-text="saving ? 'Menyimpan...' : 'Simpan Pengaturan'"></span>
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>

    </div>

</div>
@endsection

