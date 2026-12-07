@extends('layouts.auth')

@section('title', 'Verifikasi Kode OTP - Langkah 2')
@section('container_width', 'max-w-[460px]')

@section('content')
    <!-- Header Kicker & Judul -->
    <div class="mb-6" data-aos="fade-down" data-aos-duration="600">
        <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mb-2">
            AKUN LAYANAN MASYARAKAT
        </div>
        <h2 class="text-3xl sm:text-[34px] font-extrabold text-slate-900 tracking-tight leading-tight">
            Verifikasi kode OTP
        </h2>
        <p class="text-slate-500 text-sm mt-2 leading-relaxed">
            Masukkan enam digit kode verifikasi yang dikirimkan ke {{ ($channel ?? session('reset_channel')) === 'whatsapp' ? 'nomor WhatsApp' : 'email' }} Anda.
        </p>
    </div>

    <!-- Step Badge (Langkah 2 dari 3) -->
    <div class="mb-8" data-aos="fade-down" data-aos-delay="100">
        <span class="inline-block bg-[#E5EEFB] text-[#2563EB] text-[11px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">
            LANGKAH 2 DARI 3
        </span>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Verifikasi OTP -->
    <form 
        action="{{ route('password.otp.verify') }}" 
        method="POST" 
        x-ref="otpForm"
        data-aos="fade-up"
        data-aos-duration="700"
        data-aos-delay="150"
        x-data="otpVerificationForm()"
        class="space-y-6"
    >
        @csrf
        <input type="hidden" name="identity" value="{{ session('reset_identity', $identity ?? request('identity')) }}">
        <input type="hidden" name="otp" x-ref="otpHidden" :value="digits.join('')">

        <div>
            <label class="block text-xs font-semibold text-slate-800 mb-3">
                Kode Verifikasi
            </label>
            
            <!-- 6 Kotak Input OTP -->
            <div class="grid grid-cols-6 gap-2 sm:gap-3" @paste="handlePaste($event)">
                <template x-for="(digit, index) in digits" :key="index">
                    <input 
                        type="text" 
                        inputmode="numeric"
                        autocomplete="one-time-code"
                        maxlength="6"
                        :data-index="index"
                        x-model="digits[index]"
                        @input="handleInput(index, $event)"
                        @keydown="handleKeydown(index, $event)"
                        @focus="$event.target.select()"
                        class="otp-digit w-full h-14 sm:h-16 text-center text-2xl font-bold text-slate-800 bg-white border border-blue-200 rounded-2xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all shadow-xs"
                    >
                </template>
            </div>
            
            <p class="text-xs text-slate-400 mt-2.5">
                Kode verifikasi berlaku dalam waktu terbatas. Anda dapat mengetik manual atau menempel (paste) 6 digit kode.
            </p>
            <div x-show="copiedCode" x-cloak class="mt-2.5 p-2.5 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between gap-2 text-xs text-emerald-800">
                <span x-text="copyNotice"></span>
                <button
                    type="button"
                    @click="copyIncomingCode()"
                    class="px-2.5 py-1 rounded-lg bg-white border border-emerald-200 hover:bg-emerald-100 text-emerald-700 font-bold text-[11px] shrink-0 cursor-pointer"
                >
                    Salin Kode
                </button>
            </div>
        </div>

        <!-- Tombol Submit: Verifikasi Kode -->
        <button 
            type="submit" 
            class="w-full py-3.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold text-sm shadow-md shadow-blue-500/20 hover:shadow-lg hover:shadow-blue-500/30 transition-all flex items-center justify-center gap-2"
        >
            <span>Verifikasi Kode</span>
        </button>
    </form>

    <!-- Resend OTP & Change Email -->
    <div class="text-center text-sm text-slate-500 mt-6 space-y-3">
        <div>
            Belum menerima kode? 
            <form action="{{ route('password.email') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="identity" value="{{ session('reset_identity', $identity ?? request('identity')) }}">
                <button type="submit" class="font-semibold text-blue-600 hover:text-blue-700 hover:underline ml-1">
                    Kirim ulang OTP
                </button>
            </form>
        </div>
        <div>
            <a href="{{ route('password.request') }}" class="font-semibold text-blue-600 hover:text-blue-700 hover:underline">
                Ganti email atau nomor WhatsApp
            </a>
        </div>
    </div>

    <script>
        function otpVerificationForm() {
            return {
                digits: ['', '', '', '', '', ''],
                submitting: false,
                copiedCode: '',
                copyNotice: '',
                copyIncomingCode() {
                    if (!this.copiedCode) return;
                    if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
                        navigator.clipboard.writeText(this.copiedCode).then(() => {
                            this.copyNotice = 'Kode OTP disalin ke clipboard. Silakan tempel (paste) atau ketik manual.';
                        }).catch(() => {
                            this.copyNotice = 'Klik tombol Salin Kode untuk menyalin kode OTP ke clipboard.';
                        });
                    } else {
                        this.copyNotice = 'Silakan masukkan atau tempel kode OTP pada kotak di atas.';
                    }
                },
                init() {
                    this.$nextTick(() => {
                        const hashMatch = (window.location.hash || '').match(/code=(\d{6})/);
                        const queryCode = new URLSearchParams(window.location.search).get('code');
                        const incomingCode = (hashMatch && hashMatch[1]) || (queryCode && /^\d{6}$/.test(queryCode) ? queryCode : '');
                        if (incomingCode) {
                            this.copiedCode = incomingCode;
                            this.copyIncomingCode();
                            try {
                                window.history.replaceState({}, '', window.location.pathname + window.location.search);
                            } catch (e) {}
                        }
                        this.focusIndex(0);
                    });
                },
                focusIndex(idx) {
                    const formEl = this.$refs.otpForm || this.$el;
                    const el = formEl ? formEl.querySelector('.otp-digit[data-index="' + idx + '"]') : null;
                    if (el) {
                        el.focus();
                        if (typeof el.select === 'function') {
                            el.select();
                        }
                    }
                },
                tryAutoSubmit() {
                    const code = this.digits.join('');
                    if (/^\d{6}$/.test(code) && !this.submitting) {
                        this.submitting = true;
                        if (this.$refs.otpHidden) {
                            this.$refs.otpHidden.value = code;
                        }
                        this.$nextTick(() => {
                            setTimeout(() => {
                                this.$refs.otpForm.submit();
                            }, 80);
                        });
                    }
                },
                handleInput(index, event) {
                    const raw = event.target.value || '';
                    const clean = raw.replace(/\D/g, '');
                    if (!clean) {
                        this.digits[index] = '';
                        event.target.value = '';
                        return;
                    }
                    if (clean.length > 1) {
                        for (let i = 0; i < clean.length && (index + i) < 6; i++) {
                            this.digits[index + i] = clean[i];
                        }
                        event.target.value = this.digits[index];
                        const nextIdx = Math.min(index + clean.length, 5);
                        this.$nextTick(() => this.focusIndex(nextIdx));
                    } else {
                        this.digits[index] = clean;
                        event.target.value = clean;
                        if (index < 5) {
                            this.$nextTick(() => this.focusIndex(index + 1));
                        }
                    }
                    this.tryAutoSubmit();
                },
                handleKeydown(index, event) {
                    if (event.key === 'Backspace') {
                        if (!this.digits[index] && index > 0) {
                            this.digits[index - 1] = '';
                            this.focusIndex(index - 1);
                            event.preventDefault();
                        }
                    } else if (event.key === 'ArrowLeft' && index > 0) {
                        this.focusIndex(index - 1);
                        event.preventDefault();
                    } else if (event.key === 'ArrowRight' && index < 5) {
                        this.focusIndex(index + 1);
                        event.preventDefault();
                    }
                },
                handlePaste(event) {
                    event.preventDefault();
                    const pasteData = ((event.clipboardData || window.clipboardData).getData('text') || '').replace(/\D/g, '');
                    if (!pasteData) return;
                    for (let i = 0; i < 6 && i < pasteData.length; i++) {
                        this.digits[i] = pasteData[i];
                    }
                    this.focusIndex(Math.min(pasteData.length, 6) - 1);
                    this.tryAutoSubmit();
                }
            };
        }
    </script>
@endsection

