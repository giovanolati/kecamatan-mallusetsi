@extends('layouts.public')

@section('title', 'Ubah Kata Sandi - Pengaturan Akun')
@section('meta_description', 'Perbarui kata sandi akun warga Anda secara berkala dengan verifikasi kode OTP Email dan WhatsApp.')
@section('meta_keywords', 'Ubah Kata Sandi, Keamanan Akun Warga, OTP, Layanan Digital Mallusetasi')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    
    {{-- Banner Atas --}}
    @include('public.account._header', [
        'title' => 'Pengaturan / Ubah Kata Sandi',
        'subtitle' => 'Perbarui kata sandi secara berkala dengan verifikasi kode OTP Email & WhatsApp.'
    ])

    {{-- Layout 2 Kolom --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        {{-- Kolom Kiri: Sidebar --}}
        <div class="lg:col-span-3">
            @include('public.account._sidebar')
        </div>

        {{-- Kolom Kanan: Konten Form Ubah Sandi --}}
        <div class="lg:col-span-9" data-aos="fade-left" data-aos-duration="700">
            <div class="bg-white border border-slate-200/90 rounded-3xl p-6 sm:p-10 shadow-xs space-y-6">
                
                {{-- Header Box --}}
                <div class="border-b border-slate-100 pb-6">
                    <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest mb-1">
                        PENGATURAN AKUN
                    </div>
                    <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Ubah Kata Sandi
                    </h3>
                    <p class="text-slate-500 text-xs sm:text-sm mt-1">
                        @if ($hasPendingOtp)
                            Masukkan 6 digit kode OTP yang telah dikirim ke Email dan WhatsApp terdaftar di profil Anda.
                        @else
                            Masukkan kata sandi lama dan kata sandi baru, lalu verifikasi menggunakan kode OTP yang dikirim ke Email &amp; WhatsApp profil Anda.
                        @endif
                    </p>
                </div>

                @if ($hasPendingOtp)
                    {{-- ================= LANGKAH 2: VERIFIKASI KODE OTP ================= --}}
                    <div class="p-4 sm:p-5 rounded-2xl bg-blue-50/70 border border-blue-200/80 space-y-2">
                        <div class="flex items-center gap-2 text-xs sm:text-sm font-extrabold text-blue-900">
                            <i class="fa-solid fa-envelope-circle-check text-blue-600"></i>
                            <span>Kode OTP 6 Digit Telah Dikirim</span>
                        </div>
                        <p class="text-xs text-blue-800/90 leading-relaxed">
                            Silakan periksa kotak masuk pada kontak yang terdaftar di profil Anda:
                        </p>
                        <div class="flex flex-wrap gap-2 pt-1">
                            @if (!empty($registeredEmail))
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-white border border-blue-200 text-xs font-bold text-slate-700">
                                    <i class="fa-solid fa-envelope text-blue-600"></i>
                                    <span>{{ $registeredEmail }}</span>
                                </span>
                            @endif
                            @if (!empty($registeredPhone) && $registeredPhone !== '-')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-white border border-emerald-200 text-xs font-bold text-slate-700 font-mono">
                                    <i class="fa-brands fa-whatsapp text-emerald-600"></i>
                                    <span>{{ $registeredPhone }}</span>
                                </span>
                            @endif
                        </div>
                    </div>

                    <form action="{{ route('account.password.update') }}" method="POST" id="passwordOtpForm" class="space-y-6">
                        @csrf
                        <input type="hidden" name="otp" id="pwd_otp_combined" value="">

                        <div class="space-y-3">
                            <label class="block text-xs font-bold text-slate-800">
                                Masukkan Kode OTP (6 Digit) <span class="text-rose-500">*</span>
                            </label>
                            <div class="grid grid-cols-6 gap-2 sm:gap-3 max-w-md" id="pwdOtpBoxes">
                                @for ($i = 0; $i < 6; $i++)
                                    <input
                                        type="text"
                                        inputmode="numeric"
                                        maxlength="1"
                                        autocomplete="off"
                                        data-otp-index="{{ $i }}"
                                        class="pwd-otp-digit w-full h-12 sm:h-14 text-center text-lg sm:text-xl font-black font-mono text-slate-900 bg-[#F8FAFD] border @error('otp') border-rose-400 ring-2 ring-rose-100 @else border-slate-200 @enderror rounded-xl focus:bg-white focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all"
                                        aria-label="Digit OTP {{ $i + 1 }}"
                                    >
                                @endfor
                            </div>
                            <p class="text-[11px] text-slate-500">
                                Ketik manual atau tempel (paste) 6 digit kode OTP dari Email atau WhatsApp Anda. Kode berlaku selama 10 menit.
                            </p>
                            @error('otp')
                                <p class="text-xs font-semibold text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-4 border-t border-slate-100">
                            <button
                                type="button"
                                onclick="document.getElementById('cancelPwdOtpForm').submit();"
                                class="px-5 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs sm:text-sm transition-all cursor-pointer"
                            >
                                <i class="fa-solid fa-arrow-left mr-1.5"></i> Batal / Ubah Input
                            </button>

                            <button
                                type="submit"
                                class="px-8 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs sm:text-sm shadow-md shadow-blue-500/20 hover:shadow-lg transition-all cursor-pointer"
                            >
                                <i class="fa-solid fa-shield-check mr-1.5"></i> Verifikasi OTP &amp; Simpan Kata Sandi
                            </button>
                        </div>
                    </form>

                    <form id="cancelPwdOtpForm" action="{{ route('account.password.cancel') }}" method="POST" class="hidden">
                        @csrf
                    </form>

                    <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const digits = Array.from(document.querySelectorAll('.pwd-otp-digit'));
                        const hiddenInput = document.getElementById('pwd_otp_combined');
                        const form = document.getElementById('passwordOtpForm');

                        // Jika datang dari tombol "Salin & Masukkan Kode OTP" di email (#code=XXXXXX), salin ke clipboard tanpa mengisi otomatis kotak OTP
                        const hashMatch = window.location.hash.match(/code=(\d{6})/);
                        if (hashMatch && hashMatch[1]) {
                            const otpFromEmail = hashMatch[1];
                            if (navigator.clipboard && navigator.clipboard.writeText) {
                                navigator.clipboard.writeText(otpFromEmail).catch(() => {});
                            }
                            history.replaceState(null, '', window.location.pathname + window.location.search);
                        }

                        const syncHidden = () => {
                            if (hiddenInput) {
                                hiddenInput.value = digits.map((d) => d.value.replace(/[^0-9]/g, '')).join('');
                            }
                        };

                        digits.forEach((input, idx) => {
                            input.addEventListener('input', (e) => {
                                const cleaned = (e.target.value || '').replace(/[^0-9]/g, '');
                                if (cleaned.length > 1) {
                                    cleaned.slice(0, 6).split('').forEach((ch, offset) => {
                                        if (digits[offset]) digits[offset].value = ch;
                                    });
                                    const focusIdx = Math.min(cleaned.length, 5);
                                    digits[focusIdx]?.focus();
                                } else {
                                    e.target.value = cleaned;
                                    if (cleaned && idx < digits.length - 1) {
                                        digits[idx + 1].focus();
                                    }
                                }
                                syncHidden();
                            });

                            input.addEventListener('keydown', (e) => {
                                if (e.key === 'Backspace' && !input.value && idx > 0) {
                                    digits[idx - 1].focus();
                                    digits[idx - 1].value = '';
                                    syncHidden();
                                } else if (e.key === 'ArrowLeft' && idx > 0) {
                                    digits[idx - 1].focus();
                                } else if (e.key === 'ArrowRight' && idx < digits.length - 1) {
                                    digits[idx + 1].focus();
                                }
                            });

                            input.addEventListener('paste', (e) => {
                                e.preventDefault();
                                const pasted = (e.clipboardData || window.clipboardData).getData('text') || '';
                                const nums = pasted.replace(/[^0-9]/g, '').slice(0, 6);
                                nums.split('').forEach((ch, offset) => {
                                    if (digits[offset]) digits[offset].value = ch;
                                });
                                const nextIdx = Math.min(nums.length, 5);
                                digits[nextIdx]?.focus();
                                syncHidden();
                            });
                        });

                        if (form) {
                            form.addEventListener('submit', syncHidden);
                        }
                    });
                    </script>
                @else
                    {{-- ================= LANGKAH 1: INPUT SANDI LAMA & BARU ================= --}}
                    <form action="{{ route('account.password.send-otp') }}" method="POST" class="space-y-6" x-data="{ showOld: false, showNew: false, showConf: false }">
                        @csrf

                        {{-- Kata Sandi Saat Ini --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-2">
                                Kata Sandi Saat Ini <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative w-full">
                                <input 
                                    :type="showOld ? 'text' : 'password'" 
                                    name="current_password" 
                                    required
                                    placeholder="Masukkan kata sandi lama" 
                                    class="w-full pl-4 pr-12 py-3.5 text-sm text-slate-800 bg-white border @error('current_password') border-rose-400 ring-2 ring-rose-100 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                                >
                                <button 
                                    type="button" 
                                    @click="showOld = !showOld" 
                                    tabindex="-1"
                                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer"
                                >
                                    <i class="fa-regular text-sm" :class="showOld ? 'fa-eye-slash' : 'fa-eye'"></i>
                                </button>
                            </div>
                            @error('current_password')
                                <p class="text-xs font-semibold text-rose-600 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Kata Sandi Baru --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-2">
                                Kata Sandi Baru <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative w-full">
                                <input 
                                    :type="showNew ? 'text' : 'password'" 
                                    name="new_password" 
                                    required
                                    minlength="8"
                                    placeholder="Minimal 8 karakter unik" 
                                    class="w-full pl-4 pr-12 py-3.5 text-sm text-slate-800 bg-white border @error('new_password') border-rose-400 ring-2 ring-rose-100 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                                >
                                <button 
                                    type="button" 
                                    @click="showNew = !showNew" 
                                    tabindex="-1"
                                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer"
                                >
                                    <i class="fa-regular text-sm" :class="showNew ? 'fa-eye-slash' : 'fa-eye'"></i>
                                </button>
                            </div>
                            @error('new_password')
                                <p class="text-xs font-semibold text-rose-600 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Konfirmasi Kata Sandi Baru --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-2">
                                Konfirmasi Kata Sandi Baru <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative w-full">
                                <input 
                                    :type="showConf ? 'text' : 'password'" 
                                    name="new_password_confirmation" 
                                    required
                                    minlength="8"
                                    placeholder="Ulangi kata sandi baru" 
                                    class="w-full pl-4 pr-12 py-3.5 text-sm text-slate-800 bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                                >
                                <button 
                                    type="button" 
                                    @click="showConf = !showConf" 
                                    tabindex="-1"
                                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer"
                                >
                                    <i class="fa-regular text-sm" :class="showConf ? 'fa-eye-slash' : 'fa-eye'"></i>
                                </button>
                            </div>
                        </div>

                        {{-- Informasi Verifikasi OTP Email & WhatsApp --}}
                        <div class="p-4 sm:p-5 rounded-2xl bg-[#F8FAFD] border border-blue-100 w-full space-y-2.5">
                            <div class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                                <i class="fa-solid fa-shield-halved text-blue-600"></i>
                                <span>Verifikasi Keamanan OTP (Email &amp; WhatsApp):</span>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Demi keamanan akun Anda, kode OTP 6 digit akan dikirimkan ke <strong>Email</strong> dan <strong>WhatsApp</strong> yang terdaftar di profil sebelum kata sandi baru disimpan.
                            </p>
                            <div class="flex flex-wrap gap-2 pt-0.5">
                                @if (!empty($registeredEmail))
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-[11px] font-semibold text-slate-700">
                                        <i class="fa-solid fa-envelope text-blue-600"></i>
                                        <span>{{ $registeredEmail }}</span>
                                    </span>
                                @endif
                                @if (!empty($registeredPhone) && $registeredPhone !== '-')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-[11px] font-semibold text-slate-700 font-mono">
                                        <i class="fa-brands fa-whatsapp text-emerald-600"></i>
                                        <span>{{ $registeredPhone }}</span>
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Tombol Kirim OTP --}}
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-4 border-t border-slate-100">
                            <a href="{{ route('password.request') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 hover:underline text-center sm:text-left">
                                Lupa kata sandi lama?
                            </a>
                            <button 
                                type="submit" 
                                class="px-8 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/20 hover:shadow-lg transition-all cursor-pointer"
                            >
                                Kirim Kode OTP &amp; Lanjutkan
                            </button>
                        </div>

                    </form>
                @endif

            </div>
        </div>

    </div>

</div>
@endsection
