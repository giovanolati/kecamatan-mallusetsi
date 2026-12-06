@extends('layouts.auth')

@section('title', 'Masuk ke Akun')
@section('container_width', 'max-w-[440px]')

@section('content')
    <!-- Header Kicker & Judul -->
    <div class="mb-8" data-aos="fade-down" data-aos-duration="600">
        <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mb-2">
            AKUN LAYANAN MASYARAKAT
        </div>
        <h2 class="text-3xl sm:text-[34px] font-extrabold text-slate-900 tracking-tight leading-tight">
            Selamat datang kembali
        </h2>
        <p class="text-slate-500 text-sm mt-2 leading-relaxed">
            Masuk untuk melanjutkan layanan digital Kecamatan Mallusetasi.
        </p>
    </div>

    <!-- Notifikasi Status / Pesan Flash -->
    @if (session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
            <div class="flex items-center gap-2 font-bold mb-1">
                <i class="fa-solid fa-circle-exclamation text-rose-600"></i> Gagal Masuk:
            </div>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Login -->
    <form action="{{ route('login.submit') }}" method="POST" class="space-y-5" data-aos="fade-up" data-aos-duration="700" data-aos-delay="100">
        @csrf

        <!-- Field 1: Identitas Akun -->
        <div>
            <label for="identity" class="block text-xs font-bold text-slate-700 tracking-wide uppercase mb-2">
                Identitas Akun
            </label>
            <input 
                type="text" 
                name="identity" 
                id="identity" 
                required 
                autofocus
                value="{{ old('identity') }}"
                placeholder="Username, email, nomor HP, atau NIK" 
                class="w-full px-4 py-3.5 text-sm text-slate-800 bg-white border border-blue-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400 @error('identity') border-rose-400 focus:ring-rose-100 @enderror"
            >
        </div>

        <!-- Field 2: Kata Sandi -->
        <div x-data="{ showPassword: false }">
            <label for="password" class="block text-xs font-bold text-slate-700 tracking-wide uppercase mb-2">
                Kata Sandi
            </label>
            <div class="relative">
                <input 
                    :type="showPassword ? 'text' : 'password'" 
                    name="password" 
                    id="password" 
                    required 
                    placeholder="Masukkan kata sandi" 
                    class="w-full pl-4 pr-12 py-3.5 text-sm text-slate-800 bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400 @error('password') border-rose-400 focus:ring-rose-100 @enderror"
                >
                <button 
                    type="button" 
                    @click="showPassword = !showPassword" 
                    tabindex="-1"
                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none"
                    title="Tampilkan / Sembunyikan Kata Sandi"
                >
                    <i class="fa-regular text-sm" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                </button>
            </div>
        </div>

        <!-- Row: Ingat Saya & Lupa Kata Sandi -->
        <div class="flex items-center justify-between pt-1">
            <label class="flex items-center gap-2.5 cursor-pointer text-slate-600 select-none text-sm">
                <input 
                    type="checkbox" 
                    name="remember" 
                    id="remember" 
                    class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 focus:ring-offset-0 transition-colors"
                >
                <span>Ingat saya</span>
            </label>

            <a href="{{ route('password.request') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700 hover:underline transition-colors">
                Lupa kata sandi?
            </a>
        </div>

        @include('partials.turnstile')

        <!-- Tombol Submit: Masuk ke Akun -->
        <button 
            type="submit" 
            class="w-full mt-2 py-3.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold text-sm shadow-md shadow-blue-500/20 hover:shadow-lg hover:shadow-blue-500/30 transition-all flex items-center justify-center gap-2"
        >
            <span>Masuk ke Akun</span>
        </button>
    </form>

    <!-- Pembatas (Divider): ATAU MASUK DENGAN -->
    <div class="relative my-7" data-aos="fade-up" data-aos-delay="200">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-slate-200"></div>
        </div>
        <div class="relative flex justify-center text-[11px] uppercase">
            <span class="bg-white px-4 text-slate-400 font-bold tracking-wider">
                ATAU MASUK DENGAN
            </span>
        </div>
    </div>

    <!-- Tombol Google Login -->
    <a 
        href="{{ route('auth.google') }}" 
        data-aos="fade-up" 
        data-aos-delay="250"
        class="w-full py-3 px-4 rounded-xl border border-slate-200 hover:border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold text-sm transition-all flex items-center justify-center gap-3 shadow-sm hover:shadow"
    >
        <svg class="w-4 h-4" viewBox="0 0 24 24">
            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
        </svg>
        <span>Lanjutkan dengan Google</span>
    </a>

    <!-- Link Registrasi: Belum memiliki akun? Daftar sekarang -->
    <div class="text-center text-sm text-slate-500 mt-7">
        Belum memiliki akun? 
        <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-700 hover:underline ml-1">
            Daftar sekarang
        </a>
    </div>

    <!-- Footer Kebijakan & Privasi -->
    <p class="text-xs text-slate-400 text-center mt-8 leading-relaxed">
        Dengan masuk, Anda menyetujui ketentuan penggunaan dan kebijakan privasi layanan.
    </p>
@endsection
