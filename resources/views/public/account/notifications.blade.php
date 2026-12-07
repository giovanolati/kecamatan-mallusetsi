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

                {{-- Pengaturan Izin Notifikasi Browser (HP & Desktop/Laptop) --}}
                <div
                    class="mb-6 p-5 rounded-2xl bg-[#F4F8FD] border border-blue-200/80 space-y-4"
                    x-data="{
                        supported: false,
                        permission: 'default',
                        prefEnabled: false,
                        deviceLabel: 'Desktop/Laptop',
                        refreshState() {
                            if (window.mallusetasiBrowserNotif) {
                                this.supported = window.mallusetasiBrowserNotif.isSupported();
                                this.permission = window.mallusetasiBrowserNotif.getPermission();
                                this.prefEnabled = window.mallusetasiBrowserNotif.isPreferenceEnabled();
                                this.deviceLabel = window.mallusetasiBrowserNotif.isMobileDevice() ? 'Perangkat Mobile' : 'Desktop/Laptop';
                            }
                        },
                        get isActive() {
                            return this.supported && this.permission === 'granted' && this.prefEnabled;
                        },
                        async toggleBrowserNotif() {
                            if (!window.mallusetasiBrowserNotif) return;
                            if (this.isActive) {
                                await window.mallusetasiBrowserNotif.setEnabled(false);
                            } else {
                                const perm = await window.mallusetasiBrowserNotif.setEnabled(true);
                                if (perm === 'granted') {
                                    window.mallusetasiBrowserNotif.send(
                                        'Notifikasi Browser Aktif',
                                        'Notifikasi Kecamatan Mallusetasi kini aktif di perangkat Anda.',
                                        null,
                                        'mallusetasi-test'
                                    );
                                }
                            }
                            this.refreshState();
                        },
                        sendTest() {
                            if (window.mallusetasiBrowserNotif) {
                                window.mallusetasiBrowserNotif.send(
                                    'Uji Notifikasi Portal Mallusetasi',
                                    'Notifikasi tampil di drawer HP dan pusat notifikasi desktop/laptop Anda.',
                                    null,
                                    'mallusetasi-test'
                                );
                            }
                        }
                    }"
                    x-init="refreshState(); window.addEventListener('mallusetasi-notif-updated', () => refreshState())"
                >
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
                                Izin notifikasi diatur terpisah per perangkat (HP dan Desktop/Laptop tidak saling mengaktifkan otomatis). Di HP, notifikasi masuk langsung ke panel/drawer notifikasi sistem HP Anda.
                            </p>
                            <p x-show="permission === 'denied'" x-cloak class="text-[11px] font-semibold text-rose-600">
                                Izin notifikasi sedang diblokir oleh browser Anda. Buka pengaturan situs (ikon gembok di address bar) untuk mengizinkan notifikasi.
                            </p>
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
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
                                class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                                :class="isActive ? 'bg-blue-600' : 'bg-slate-300'"
                                title="Aktifkan / Nonaktifkan Notifikasi Browser"
                            >
                                <span
                                    class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-md ring-0 transition duration-200 ease-in-out"
                                    :class="isActive ? 'translate-x-5' : 'translate-x-0'"
                                ></span>
                            </button>
                        </div>
                    </div>
                </div>

                <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Pengaturan notifikasi berhasil disimpan (Mode Pratinjau FE).');" 
                      x-data="{
                          statusSurat: true,
                          statusPengaduan: true,
                          infoLayanan: true,
                          notifEmail: false,
                          notifWa: false
                      }" 
                      class="space-y-6">
                    @csrf

                    {{-- Item 1: Status Pengajuan Surat --}}
                    <div class="flex items-center justify-between py-4 border-b border-slate-100">
                        <div class="pr-4">
                            <h4 class="text-sm sm:text-base font-extrabold text-slate-900">
                                Status Pengajuan Surat
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Terima pembaruan saat permohonan surat diproses.
                            </p>
                        </div>
                        <button 
                            type="button" 
                            @click="statusSurat = !statusSurat" 
                            class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                            :class="statusSurat ? 'bg-blue-600' : 'bg-slate-200'"
                        >
                            <span 
                                class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-md ring-0 transition duration-200 ease-in-out"
                                :class="statusSurat ? 'translate-x-5' : 'translate-x-0'"
                            ></span>
                        </button>
                    </div>

                    {{-- Item 2: Status Pengaduan --}}
                    <div class="flex items-center justify-between py-4 border-b border-slate-100">
                        <div class="pr-4">
                            <h4 class="text-sm sm:text-base font-extrabold text-slate-900">
                                Status Pengaduan
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Dapatkan informasi perkembangan tindak lanjut laporan.
                            </p>
                        </div>
                        <button 
                            type="button" 
                            @click="statusPengaduan = !statusPengaduan" 
                            class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                            :class="statusPengaduan ? 'bg-blue-600' : 'bg-slate-200'"
                        >
                            <span 
                                class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-md ring-0 transition duration-200 ease-in-out"
                                :class="statusPengaduan ? 'translate-x-5' : 'translate-x-0'"
                            ></span>
                        </button>
                    </div>

                    {{-- Item 3: Informasi Layanan --}}
                    <div class="flex items-center justify-between py-4 border-b border-slate-100">
                        <div class="pr-4">
                            <h4 class="text-sm sm:text-base font-extrabold text-slate-900">
                                Informasi Layanan
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Pengumuman dan informasi layanan kecamatan.
                            </p>
                        </div>
                        <button 
                            type="button" 
                            @click="infoLayanan = !infoLayanan" 
                            class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                            :class="infoLayanan ? 'bg-blue-600' : 'bg-slate-200'"
                        >
                            <span 
                                class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-md ring-0 transition duration-200 ease-in-out"
                                :class="infoLayanan ? 'translate-x-5' : 'translate-x-0'"
                            ></span>
                        </button>
                    </div>

                    {{-- Item 4: Notifikasi Email --}}
                    <div class="flex items-center justify-between py-4 border-b border-slate-100">
                        <div class="pr-4">
                            <h4 class="text-sm sm:text-base font-extrabold text-slate-900">
                                Notifikasi Email
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Terima pemberitahuan melalui email terdaftar.
                            </p>
                        </div>
                        <button 
                            type="button" 
                            @click="notifEmail = !notifEmail" 
                            class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                            :class="notifEmail ? 'bg-blue-600' : 'bg-slate-200'"
                        >
                            <span 
                                class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-md ring-0 transition duration-200 ease-in-out"
                                :class="notifEmail ? 'translate-x-5' : 'translate-x-0'"
                            ></span>
                        </button>
                    </div>

                    {{-- Item 5: Notifikasi WhatsApp --}}
                    <div class="flex items-center justify-between py-4 border-b border-slate-100">
                        <div class="pr-4">
                            <h4 class="text-sm sm:text-base font-extrabold text-slate-900">
                                Notifikasi WhatsApp
                            </h4>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Terima informasi melalui nomor WhatsApp akun.
                            </p>
                        </div>
                        <button 
                            type="button" 
                            @click="notifWa = !notifWa" 
                            class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                            :class="notifWa ? 'bg-blue-600' : 'bg-slate-200'"
                        >
                            <span 
                                class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-md ring-0 transition duration-200 ease-in-out"
                                :class="notifWa ? 'translate-x-5' : 'translate-x-0'"
                            ></span>
                        </button>
                    </div>

                    {{-- Tombol Simpan Pengaturan --}}
                    <div class="flex justify-end pt-4">
                        <button 
                            type="submit" 
                            class="px-8 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/20 hover:shadow-lg transition-all"
                        >
                            Simpan Pengaturan
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>

</div>
@endsection

