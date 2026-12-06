@extends('layouts.public')

@section('title', 'Privasi & Keamanan - Pengaturan Akun')
@section('meta_description', 'Kelola pengaturan privasi data kependudukan dan keamanan sesi akun pada portal Kecamatan Mallusetasi.')
@section('meta_keywords', 'Privasi Data Warga, Keamanan Akun Portal Mallusetasi')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    
    {{-- Banner Atas --}}
    @include('public.account._header', [
        'title' => 'Pengaturan / Privasi & Keamanan',
        'subtitle' => 'Pantau pengaturan privasi dan perlindungan akun.'
    ])

    {{-- Layout 2 Kolom --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        {{-- Kolom Kiri: Sidebar --}}
        <div class="lg:col-span-3">
            @include('public.account._sidebar')
        </div>

        {{-- Kolom Kanan: Konten Privasi & Keamanan Sesuai Mockup --}}
        <div class="lg:col-span-9" data-aos="fade-left" data-aos-duration="700">
            <div class="bg-white border border-slate-200/90 rounded-3xl p-6 sm:p-10 shadow-xs">
                
                {{-- Header Box --}}
                <div class="border-b border-slate-100 pb-6 mb-8">
                    <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest mb-1">
                        PENGATURAN AKUN
                    </div>
                    <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Privasi & Keamanan
                    </h3>
                    <p class="text-slate-500 text-xs sm:text-sm mt-1">
                        Pantau pengaturan privasi dan perlindungan akun.
                    </p>
                </div>

                <div class="space-y-4">

                    {{-- 0. Autentikasi Aplikasi (2FA TOTP) --}}
                    <div class="p-5 sm:p-6 rounded-2xl border {{ ($isTwoFactorEnabled ?? false) ? 'border-emerald-200 bg-emerald-50/40' : 'border-blue-200/90 bg-blue-50/30' }} transition-colors">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2.5 flex-wrap">
                                    <h4 class="text-sm sm:text-base font-extrabold text-slate-900">
                                        Autentikasi Aplikasi (2FA)
                                    </h4>
                                    @if($isTwoFactorEnabled ?? false)
                                        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-emerald-700 bg-emerald-100 px-2.5 py-0.5 rounded-full border border-emerald-200">
                                            <i class="fa-solid fa-shield-halved text-[10px]"></i>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-slate-600 bg-slate-100 px-2.5 py-0.5 rounded-full border border-slate-200">
                                            Nonaktif
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    Lindungi akun Anda dengan verifikasi 6 digit kode sekali pakai dari Google Authenticator, Microsoft Authenticator, atau Authy setiap kali login.
                                </p>
                            </div>
                        </div>

                        @if($isTwoFactorEnabled ?? false)
                            <div class="mt-5 pt-5 border-t border-emerald-200/70 space-y-4">
                                <div class="flex items-center gap-2.5 text-xs text-emerald-800 font-medium">
                                    <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                                    <span>Autentikasi dua faktor aktif. Setiap kali masuk ke akun, Anda akan diminta memasukkan kode 6 digit dari aplikasi Authenticator.</span>
                                </div>

                                <form method="POST" action="{{ route('account.privacy.2fa.disable') }}" class="flex flex-col sm:flex-row sm:items-end gap-3">
                                    @csrf
                                    <div class="flex-1 max-w-xs">
                                        <label for="disable_2fa_code" class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                            Kode Verifikasi 6 Digit untuk Menonaktifkan
                                        </label>
                                        <input
                                            type="text"
                                            id="disable_2fa_code"
                                            name="code"
                                            maxlength="6"
                                            inputmode="numeric"
                                            pattern="[0-9]{6}"
                                            required
                                            placeholder="000000"
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);"
                                            class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 text-sm font-mono font-bold tracking-[0.25em] text-slate-900 focus:ring-2 focus:ring-rose-500 focus:border-rose-500"
                                        >
                                        @error('disable_code')
                                            <p class="text-xs font-semibold text-rose-600 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-xs transition-all cursor-pointer shrink-0">
                                        Nonaktifkan 2FA
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="mt-5 pt-5 border-t border-blue-200/60 grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                                <div class="md:col-span-5 flex flex-col items-center justify-center bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs space-y-2.5">
                                    @if(!empty($qrCodeDataUri))
                                        <img src="{{ $qrCodeDataUri }}" alt="QR Code Autentikasi Aplikasi" class="w-40 h-40 object-contain">
                                    @endif
                                    <div class="text-center w-full">
                                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kunci Manual (Secret Key)</div>
                                        <code class="mt-1 inline-block px-2.5 py-1 rounded-lg bg-slate-100 border border-slate-200 text-xs font-mono font-bold text-slate-800 select-all">
                                            {{ $pendingSecret }}
                                        </code>
                                    </div>
                                    <form method="POST" action="{{ route('account.privacy.2fa.regenerate') }}">
                                        @csrf
                                        <button type="submit" class="text-[11px] font-semibold text-blue-600 hover:text-blue-700 hover:underline cursor-pointer">
                                            <i class="fa-solid fa-rotate mr-1"></i> Buat Ulang QR Code
                                        </button>
                                    </form>
                                </div>

                                <div class="md:col-span-7 space-y-4">
                                    <ol class="text-xs text-slate-600 space-y-1.5 list-decimal list-inside">
                                        <li>Buka aplikasi <strong>Google Authenticator</strong>, <strong>Microsoft Authenticator</strong>, atau <strong>Authy</strong> di ponsel Anda.</li>
                                        <li>Pilih tambah akun lalu pindai <strong>QR Code</strong> di samping (atau masukkan kunci manual).</li>
                                        <li>Masukkan kode 6 digit yang muncul di aplikasi untuk mengaktifkan autentikasi.</li>
                                    </ol>

                                    <form method="POST" action="{{ route('account.privacy.2fa.enable') }}" class="space-y-3">
                                        @csrf
                                        <div>
                                            <label for="enable_2fa_code" class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                                Kode Verifikasi 6 Digit <span class="text-rose-500">*</span>
                                            </label>
                                            <input
                                                type="text"
                                                id="enable_2fa_code"
                                                name="code"
                                                maxlength="6"
                                                inputmode="numeric"
                                                pattern="[0-9]{6}"
                                                required
                                                autocomplete="one-time-code"
                                                placeholder="••••••"
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);"
                                                class="w-full max-w-xs px-4 py-2.5 rounded-xl bg-white border border-slate-300 text-center text-base font-mono font-black tracking-[0.35em] text-slate-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                            >
                                            @error('code')
                                                <p class="text-xs font-semibold text-rose-600 mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-sm transition-all inline-flex items-center gap-2 cursor-pointer">
                                            <i class="fa-solid fa-shield-check"></i>
                                            <span>Aktifkan Autentikasi App</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- 1. Privasi Data Pribadi --}}
                    <div class="p-5 sm:p-6 rounded-2xl border border-slate-200/80 hover:border-blue-200 transition-colors bg-white">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h4 class="text-sm sm:text-base font-extrabold text-slate-900">
                                    Privasi Data Pribadi
                                </h4>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                    Kelola akses dan penggunaan informasi identitas akun.
                                </p>
                            </div>
                            <button type="button" class="text-xs font-semibold text-blue-600 hover:text-blue-700 hover:underline shrink-0">
                                Kelola
                            </button>
                        </div>
                    </div>

                    {{-- 2. Verifikasi Identitas --}}
                    <div class="p-5 sm:p-6 rounded-2xl border border-slate-200/80 hover:border-blue-200 transition-colors bg-white">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h4 class="text-sm sm:text-base font-extrabold text-slate-900">
                                    Verifikasi Identitas
                                </h4>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                    Periksa informasi verifikasi KTP yang tersimpan.
                                </p>
                            </div>
                            <a href="{{ route('account.identity') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 hover:underline shrink-0">
                                Periksa
                            </a>
                        </div>
                    </div>

                    {{-- 3. Perangkat Terhubung --}}
                    <div class="p-5 sm:p-6 rounded-2xl border border-slate-200/80 hover:border-blue-200 transition-colors bg-white">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h4 class="text-sm sm:text-base font-extrabold text-slate-900">
                                    Perangkat Terhubung
                                </h4>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                    Lihat sesi masuk yang masih aktif.
                                </p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200/60 shrink-0">
                                <i class="fa-solid fa-circle-check text-[11px] text-emerald-500"></i>
                                1 Sesi Aktif
                            </span>
                        </div>
                    </div>

                    {{-- 4. Keluar dari Semua Perangkat --}}
                    <div class="p-5 sm:p-6 rounded-2xl border border-slate-200/80 hover:border-rose-200 transition-colors bg-white">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h4 class="text-sm sm:text-base font-extrabold text-slate-900">
                                    Keluar dari Semua Perangkat
                                </h4>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                    Akhiri sesi aktif pada perangkat lain.
                                </p>
                            </div>
                            <button type="button" onclick="alert('Sesi lain telah dinonaktifkan (Mode Pratinjau FE).');" class="text-xs font-semibold text-rose-600 hover:text-rose-700 hover:underline shrink-0">
                                Keluar Sesi Lain
                            </button>
                        </div>
                    </div>

                    {{-- 5. Keamanan Akun --}}
                    <div class="p-5 sm:p-6 rounded-2xl border border-slate-200/80 hover:border-blue-200 transition-colors bg-white">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h4 class="text-sm sm:text-base font-extrabold text-slate-900">
                                    Keamanan Akun
                                </h4>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                    Perbarui kata sandi dan lindungi akses akun.
                                </p>
                            </div>
                            <a href="{{ route('account.password') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 hover:underline shrink-0">
                                Ubah Sandi
                            </a>
                        </div>
                    </div>

                </div>

                {{-- Tombol Simpan Pengaturan Sesuai Mockup --}}
                <div class="flex justify-end pt-8">
                    <button 
                        type="button" 
                        onclick="alert('Pengaturan privasi & keamanan berhasil disimpan (Mode Pratinjau FE).');"
                        class="px-8 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/20 hover:shadow-lg transition-all"
                    >
                        Simpan Pengaturan
                    </button>
                </div>

            </div>
        </div>

    </div>

</div>
@endsection

