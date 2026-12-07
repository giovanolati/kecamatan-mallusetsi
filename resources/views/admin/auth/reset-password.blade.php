@extends('layouts.auth')

@section('title', 'Atur Kata Sandi Baru - Langkah 3')
@section('container_width', 'max-w-[460px]')

@section('content')
    <!-- Header Kicker & Judul -->
    <div class="mb-6" data-aos="fade-down" data-aos-duration="600">
        <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mb-2">
            AKUN LAYANAN MASYARAKAT
        </div>
        <h2 class="text-3xl sm:text-[34px] font-extrabold text-slate-900 tracking-tight leading-tight">
            Atur kata sandi baru
        </h2>
        <p class="text-slate-500 text-sm mt-2 leading-relaxed">
            Buat kata sandi baru yang kuat untuk melindungi akun Anda.
        </p>
    </div>

    <!-- Step Badge (Langkah 3 dari 3) -->
    <div class="mb-8" data-aos="fade-down" data-aos-delay="100">
        <span class="inline-block bg-[#E5EEFB] text-[#2563EB] text-[11px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">
            LANGKAH 3 DARI 3
        </span>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Atur Kata Sandi Baru -->
    <form action="{{ route('password.update') }}" method="POST" class="space-y-5" data-aos="fade-up" data-aos-duration="700" data-aos-delay="150" x-data="{ showPass1: false, showPass2: false }">
        @csrf
        <input type="hidden" name="identity" value="{{ session('reset_identity', $identity ?? request('identity')) }}">
        <input type="hidden" name="token" value="{{ session('reset_token', request('token', 'valid-otp')) }}">

        <!-- Field 1: Kata Sandi Baru -->
        <div>
            <label for="password" class="block text-xs font-semibold text-slate-800 mb-2">
                Kata Sandi Baru
            </label>
            <div class="relative">
                <input 
                    :type="showPass1 ? 'text' : 'password'" 
                    name="password" 
                    id="password" 
                    required 
                    autofocus
                    placeholder="Masukkan kata sandi baru" 
                    class="w-full pl-4 pr-12 py-3.5 text-sm text-slate-800 bg-white border border-blue-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400 @error('password') border-rose-400 @enderror"
                >
                <button 
                    type="button" 
                    @click="showPass1 = !showPass1" 
                    tabindex="-1"
                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none"
                    title="Tampilkan / Sembunyikan Kata Sandi"
                >
                    <i class="fa-regular text-sm" :class="showPass1 ? 'fa-eye-slash' : 'fa-eye'"></i>
                </button>
            </div>
        </div>

        <!-- Field 2: Konfirmasi Sandi Baru -->
        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-slate-800 mb-2">
                Konfirmasi Sandi Baru
            </label>
            <div class="relative">
                <input 
                    :type="showPass2 ? 'text' : 'password'" 
                    name="password_confirmation" 
                    id="password_confirmation" 
                    required 
                    placeholder="Ulangi kata sandi baru" 
                    class="w-full pl-4 pr-12 py-3.5 text-sm text-slate-800 bg-white border border-blue-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                >
                <button 
                    type="button" 
                    @click="showPass2 = !showPass2" 
                    tabindex="-1"
                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none"
                    title="Tampilkan / Sembunyikan Kata Sandi"
                >
                    <i class="fa-regular text-sm" :class="showPass2 ? 'fa-eye-slash' : 'fa-eye'"></i>
                </button>
            </div>
        </div>

        <!-- Helper Text -->
        <p class="text-xs text-slate-500 mt-2 leading-relaxed">
            Gunakan minimal 8 karakter dengan kombinasi huruf, angka, dan simbol.
        </p>

        <!-- Tombol Submit: Simpan Kata Sandi Baru -->
        <button 
            type="submit" 
            class="w-full mt-2 py-3.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold text-sm shadow-md shadow-blue-500/20 hover:shadow-lg hover:shadow-blue-500/30 transition-all flex items-center justify-center gap-2"
        >
            <span>Simpan Kata Sandi Baru</span>
        </button>
    </form>

    <!-- Info Box Bawah -->
    <div class="bg-[#F4F8FD] border border-blue-100 rounded-2xl p-5 mt-10" data-aos="fade-up" data-aos-delay="200">
        <h4 class="text-slate-900 font-bold text-sm tracking-normal">
            Jaga keamanan akun Anda
        </h4>
        <p class="text-slate-500 text-xs mt-1.5 leading-relaxed">
            Jangan bagikan kata sandi atau kode OTP kepada siapa pun.
        </p>
    </div>
@endsection

