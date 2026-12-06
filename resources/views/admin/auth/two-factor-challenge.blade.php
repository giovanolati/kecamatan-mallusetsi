@extends('layouts.auth')

@section('title', 'Verifikasi Autentikasi Dua Faktor - Kecamatan Mallusetasi')

@section('content')
<div class="space-y-6">
    <div class="space-y-1.5">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200 text-[11px] font-bold uppercase tracking-wider">
            <i class="fa-solid fa-shield-halved text-[10px]"></i>
            Autentikasi Dua Faktor (2FA)
        </span>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
            Verifikasi Aplikasi Authenticator
        </h1>
        <p class="text-xs sm:text-sm text-slate-500">
            Masukkan 6 digit kode keamanan dari aplikasi Google Authenticator, Microsoft Authenticator, atau Authy Anda.
        </p>
    </div>

    <form method="POST" action="{{ route('two-factor.verify') }}" class="space-y-4">
        @csrf
        <div>
            <label for="two_factor_code" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                Kode 6 Digit Authenticator <span class="text-rose-500">*</span>
            </label>
            <input
                type="text"
                id="two_factor_code"
                name="code"
                maxlength="6"
                inputmode="numeric"
                pattern="[0-9]{6}"
                required
                autofocus
                autocomplete="one-time-code"
                placeholder="••••••"
                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);"
                class="w-full px-4 py-3.5 rounded-xl bg-slate-50 border border-slate-300 text-center text-xl font-mono font-black tracking-[0.4em] text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
            >
            @error('code')
                <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="w-full py-3.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/20 transition-all flex items-center justify-center gap-2 cursor-pointer"
        >
            <i class="fa-solid fa-unlock-keyhole"></i>
            <span>Verifikasi &amp; Masuk</span>
        </button>

        <div class="text-center pt-1">
            <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-700 hover:underline">
                &larr; Kembali ke halaman masuk
            </a>
        </div>
    </form>
</div>
@endsection
