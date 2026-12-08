@extends('layouts.public')

@section('title', 'Identitas & KTP - Pengaturan Akun')
@section('meta_description', 'Lengkapi dan verifikasi identitas kependudukan (NIK dan KTP) untuk akses penuh pengajuan surat online Kecamatan Mallusetasi.')
@section('meta_keywords', 'Verifikasi KTP NIK, Identitas Warga Mallusetasi, Syarat Surat Online')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    
    {{-- Banner Atas --}}
    @include('public.account._header', [
        'title' => 'Pengaturan / Identitas & KTP',
        'subtitle' => 'Kelola dokumen kependudukan untuk kebutuhan verifikasi.'
    ])

    {{-- Layout 2 Kolom --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        {{-- Kolom Kiri: Sidebar --}}
        <div class="lg:col-span-3">
            @include('public.account._sidebar')
        </div>

        {{-- Kolom Kanan: Konten Identitas & KTP --}}
        <div class="lg:col-span-9" data-aos="fade-left" data-aos-duration="700">
            <div class="bg-white border border-slate-200/90 rounded-3xl p-6 sm:p-10 shadow-xs">
                
                {{-- Header Box --}}
                <div class="border-b border-slate-100 pb-6 mb-8">
                    <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest mb-1">
                        PENGATURAN AKUN
                    </div>
                    <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Identitas & KTP
                    </h3>
                    <p class="text-slate-500 text-xs sm:text-sm mt-1">
                        Kelola dokumen kependudukan untuk kebutuhan verifikasi.
                    </p>
                </div>

                <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Pengaturan identitas berhasil disimpan (Mode Pratinjau FE).');" class="space-y-8">
                    @csrf

                    {{-- Box Upload Foto KTP Sesuai Mockup --}}
                    <div x-data="{ fileName: '' }">
                        <div class="bg-[#F4F8FD] border border-blue-200 border-dashed rounded-2xl p-8 text-center transition-colors hover:bg-[#EEF4FB]">
                            <h4 class="text-slate-900 font-extrabold text-base mb-1">
                                Unggah atau perbarui foto KTP
                            </h4>
                            <p class="text-slate-500 text-xs mb-5 max-w-md mx-auto">
                                Pilih berkas JPG atau PNG. Pastikan foto jelas dan seluruh informasi pada dokumen terbaca.
                            </p>

                            <label class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 font-bold text-sm cursor-pointer hover:underline">
                                <i class="fa-solid fa-cloud-arrow-up text-blue-500"></i>
                                <span x-text="fileName ? fileName : 'Pilih Berkas KTP'"></span>
                                <input 
                                    type="file" 
                                    accept="image/jpeg,image/png" 
                                    class="hidden" 
                                    @change="fileName = $event.target.files[0] ? $event.target.files[0].name : ''"
                                >
                            </label>
                        </div>
                    </div>

                    {{-- Section: Informasi Identitas --}}
                    <div class="pt-2">
                        <h4 class="text-slate-900 font-extrabold text-base mb-5">
                            Informasi Identitas
                        </h4>

                        <div class="space-y-5">
                            {{-- Nama lengkap sesuai KTP --}}
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-2">
                                    Nama lengkap sesuai KTP
                                </label>
                                <input 
                                    type="text" 
                                    name="nama_ktp" 
                                    value="{{ $user->nama ?? 'Andi Mappanyompa' }}" 
                                    placeholder="Nama sesuai identitas" 
                                    class="w-full px-4 py-3.5 text-sm text-slate-800 bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                                >
                            </div>

                            {{-- NIK --}}
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-2">
                                    NIK (16 Digit)
                                </label>
                                <input 
                                    type="number" 
                                    inputmode="numeric"
                                    name="nik" 
                                    maxlength="16"
                                    minlength="16"
                                    pattern="[0-9]{16}"
                                    value="{{ preg_replace('/[^0-9]/', '', $user->nik ?? '7311021234560001') }}" 
                                    placeholder="16 digit nomor induk kependudukan" 
                                    oninput="if(this.value.length > 16) this.value = this.value.slice(0, 16); this.value = this.value.replace(/[^0-9]/g, '');"
                                    onkeydown="return !['e', 'E', '+', '-', '.'].includes(event.key)"
                                    @if(($user->status_verifikasi_raw ?? '') === 'terverifikasi' && !empty($user->nik) && $user->nik !== '-') readonly @endif
                                    class="w-full px-4 py-3.5 text-sm text-slate-800 {{ ($user->status_verifikasi_raw ?? '') === 'terverifikasi' && !empty($user->nik) && $user->nik !== '-' ? 'bg-slate-50 cursor-not-allowed text-slate-600' : 'bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100' }} border border-slate-200 rounded-xl focus:outline-none transition-all placeholder:text-slate-400 font-mono [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                                >
                            </div>

                            {{-- Alamat sesuai KTP --}}
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-2">
                                    Alamat sesuai KTP
                                </label>
                                <input 
                                    type="text" 
                                    name="alamat_ktp" 
                                    value="{{ $user->alamat_ktp ?? 'Jl. Poros Palanro No. 12, Kel. Palanro, Kec. Mallusetasi, Kab. Barru' }}" 
                                    placeholder="Alamat pada dokumen identitas" 
                                    class="w-full px-4 py-3.5 text-sm text-slate-800 bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                                >
                            </div>

                            {{-- Status verifikasi --}}
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-2">
                                    Status verifikasi
                                </label>
                                <div class="relative">
                                    <input 
                                        type="text" 
                                        name="status_verifikasi" 
                                        value="{{ $user->status_verifikasi ?? 'Status verifikasi identitas akun' }}" 
                                        readonly
                                        class="w-full pl-4 pr-12 py-3.5 text-sm text-emerald-700 font-semibold bg-emerald-50/60 border border-emerald-200 rounded-xl focus:outline-none"
                                    >
                                    <span class="absolute inset-y-0 right-0 pr-4 flex items-center text-emerald-600">
                                        <i class="fa-solid fa-circle-check"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Notice Footer Sesuai Mockup --}}
                    <div class="pt-2">
                        <p class="text-xs text-slate-400 leading-relaxed">
                            Dokumen identitas hanya digunakan untuk keperluan verifikasi layanan yang relevan.
                        </p>
                    </div>

                    {{-- Tombol Simpan Pengaturan --}}
                    <div class="flex justify-end pt-4 border-t border-slate-100">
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

