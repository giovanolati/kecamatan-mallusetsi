@extends('layouts.admin')

@section('title', 'Pendaftaran Surat Offline (Loket Warga) - Kecamatan Mallusetasi')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Pelayanan Loket Offline')

@section('content')
<div class="space-y-8" data-aos="fade-up" x-data="{ selectedType: '{{ old('service_type', 'rekomendasi_nikah') }}', isSubmitting: false, fileName: '' }">

    <!-- ============================================================ -->
    <!-- 1. HEADER HALAMAN FORMULIR LOKET OFFLINE                     -->
    <!-- ============================================================ -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <a 
            href="{{ route('admin.letters.index') }}" 
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-[#EEF4FB] hover:bg-blue-100 text-blue-700 font-extrabold text-xs transition-colors w-fit"
        >
            <i class="fa-solid fa-arrow-left text-xs"></i>
            <span>Kembali ke Antrean Surat</span>
        </a>

        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-amber-50 text-amber-800 border border-amber-200 font-extrabold text-xs w-fit">
            <i class="fa-solid fa-person-walking-arrow-right text-amber-600"></i>
            <span>Pelayanan Tatap Muka (Loket Kantor Camat)</span>
        </div>
    </div>

    <div>
        <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest mb-1 flex items-center gap-2">
            <span>PELAYANAN LOKET TATAP MUKA</span>
            <span class="text-slate-300">/</span>
            <span class="text-slate-500 font-semibold">Pendampingan Langsung Petugas Kantor Camat</span>
        </div>
        <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
            Formulir Pendaftaran Surat Offline
        </h2>
        <p class="text-slate-500 text-xs sm:text-sm mt-1 max-w-3xl font-normal leading-relaxed">
            Formulir pelayanan loket bagi petugas operator untuk melayani dan mendampingi warga yang datang langsung ke Kantor Kecamatan Mallusetasi. Format persyaratan telah disinkronkan sepenuhnya dengan portal pelayanan kecamatan.
        </p>
    </div>

    <!-- ============================================================ -->
    <!-- 2. GRID 2 KOLOM FORM & PANDUAN PETUGAS LOKET                -->
    <!-- ============================================================ -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Kolom Kiri: Formulir Pengisian (8 Kolom) -->
        <div class="lg:col-span-8 space-y-8 min-w-0">
            
            <form action="{{ route('admin.letters.store') }}" method="POST" enctype="multipart/form-data" @submit="isSubmitting = true" class="space-y-8">
                @csrf

                <!-- CARD 1: PILIH JENIS LAYANAN PERSURATAN -->
                <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-4">
                    <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-black text-slate-900 tracking-tight">
                                1. Pilih Jenis Layanan Surat
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Pilih jenis berkas surat yang ingin diajukan oleh warga di loket.
                            </p>
                        </div>
                        <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-list-check"></i>
                        </span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">
                            Jenis Permohonan Surat <span class="text-rose-500">*</span>
                        </label>
                        <select 
                            name="service_type" 
                            x-model="selectedType" 
                            required 
                            class="w-full px-4 py-3.5 rounded-2xl bg-[#F8FAFD] border border-blue-200/80 text-xs sm:text-sm font-bold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                        >
                            <option value="rekomendasi_nikah">Surat Rekomendasi Nikah (KUA)</option>
                            <option value="izin_fasilitas_umum">Surat Izin Pemakaian Fasilitas Umum</option>
                        </select>
                    </div>
                </div>

                <!-- CARD 2A: ISIAN FORMULIR REKOMENDASI NIKAH -->
                <div x-show="selectedType === 'rekomendasi_nikah'" class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-6">
                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-black text-slate-900 tracking-tight">
                                2. Data Pemohon Rekomendasi Nikah
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Sesuai format persyaratan resmi portal pelayanan Kecamatan Mallusetasi.
                            </p>
                        </div>
                        <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-heart"></i>
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Nama Lengkap Sesuai KTP -->
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Nama Lengkap Pemohon <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="applicant_name" 
                                :required="selectedType === 'rekomendasi_nikah'"
                                :disabled="selectedType !== 'rekomendasi_nikah'"
                                value="{{ old('applicant_name') }}"
                                placeholder="Nama lengkap warga sesuai KTP" 
                                class="w-full px-4 py-3.5 rounded-2xl bg-[#F8FAFD] border @error('applicant_name') border-rose-500 bg-rose-50/20 @else border-slate-200/80 @enderror text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                            >
                            @error('applicant_name')
                                <p class="text-rose-500 text-[11px] font-bold mt-1.5 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation text-[10px]"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- NIK Pemohon -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Nomor Induk Kependudukan (NIK) <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="number" 
                                inputmode="numeric"
                                name="nik" 
                                maxlength="16"
                                minlength="16"
                                pattern="[0-9]{16}"
                                :required="selectedType === 'rekomendasi_nikah'"
                                :disabled="selectedType !== 'rekomendasi_nikah'"
                                value="{{ old('nik') }}"
                                placeholder="16 digit NIK warga pemohon" 
                                oninput="if(this.value.length > 16) this.value = this.value.slice(0, 16); this.value = this.value.replace(/[^0-9]/g, '');"
                                onkeydown="return !['e', 'E', '+', '-', '.'].includes(event.key)"
                                class="w-full px-4 py-3.5 rounded-2xl bg-[#F8FAFD] border @error('nik') border-rose-500 bg-rose-50/20 @else border-slate-200/80 @enderror text-xs font-mono text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                            >
                            @error('nik')
                                <p class="text-rose-500 text-[11px] font-bold mt-1.5 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation text-[10px]"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Tempat Lahir -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Tempat Lahir <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="birth_place" 
                                :required="selectedType === 'rekomendasi_nikah'"
                                :disabled="selectedType !== 'rekomendasi_nikah'"
                                value="{{ old('birth_place') }}"
                                placeholder="Contoh: Palanro / Barru" 
                                class="w-full px-4 py-3.5 rounded-2xl bg-[#F8FAFD] border @error('birth_place') border-rose-500 bg-rose-50/20 @else border-slate-200/80 @enderror text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                            >
                            @error('birth_place')
                                <p class="text-rose-500 text-[11px] font-bold mt-1.5 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation text-[10px]"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Tanggal Lahir -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Tanggal Lahir <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="date" 
                                name="birth_date" 
                                :required="selectedType === 'rekomendasi_nikah'"
                                :disabled="selectedType !== 'rekomendasi_nikah'"
                                value="{{ old('birth_date') }}"
                                class="w-full px-4 py-3.5 rounded-2xl bg-[#F8FAFD] border @error('birth_date') border-rose-500 bg-rose-50/20 @else border-slate-200/80 @enderror text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                            >
                            @error('birth_date')
                                <p class="text-rose-500 text-[11px] font-bold mt-1.5 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation text-[10px]"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Agama -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Agama <span class="text-rose-500">*</span>
                            </label>
                            <select 
                                name="religion" 
                                :required="selectedType === 'rekomendasi_nikah'"
                                :disabled="selectedType !== 'rekomendasi_nikah'"
                                class="w-full px-4 py-3.5 rounded-2xl bg-[#F8FAFD] border @error('religion') border-rose-500 bg-rose-50/20 @else border-slate-200/80 @enderror text-xs text-slate-700 font-semibold focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                            >
                                <option value="Islam" {{ old('religion', 'Islam') == 'Islam' ? 'selected' : '' }}>Islam</option>
                                <option value="Kristen Protestan" {{ old('religion') == 'Kristen Protestan' ? 'selected' : '' }}>Kristen Protestan</option>
                                <option value="Katolik" {{ old('religion') == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                <option value="Hindu" {{ old('religion') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                <option value="Buddha" {{ old('religion') == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                <option value="Khonghucu" {{ old('religion') == 'Khonghucu' ? 'selected' : '' }}>Khonghucu</option>
                            </select>
                        </div>

                        <!-- Pekerjaan -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Pekerjaan <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="job" 
                                :required="selectedType === 'rekomendasi_nikah'"
                                :disabled="selectedType !== 'rekomendasi_nikah'"
                                value="{{ old('job', 'Wiraswasta') }}"
                                placeholder="Contoh: Wiraswasta / Petani / PNS" 
                                class="w-full px-4 py-3.5 rounded-2xl bg-[#F8FAFD] border @error('job') border-rose-500 bg-rose-50/20 @else border-slate-200/80 @enderror text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                            >
                        </div>

                        <!-- Wilayah Kecamatan (Tetap) -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Kecamatan (Tetap)
                            </label>
                            <div class="px-4 py-3.5 rounded-2xl bg-blue-50/70 border border-blue-200/80 text-xs text-blue-900 font-extrabold flex items-center justify-between">
                                <span>Kecamatan Mallusetasi</span>
                                <span class="text-[10px] text-blue-600 font-mono">7310050</span>
                            </div>
                        </div>

                        <!-- Asal Kelurahan / Desa -->
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Asal Kelurahan / Desa Warga <span class="text-rose-500">*</span>
                            </label>
                            <select 
                                name="village_id" 
                                :required="selectedType === 'rekomendasi_nikah'"
                                :disabled="selectedType !== 'rekomendasi_nikah'"
                                class="w-full px-4 py-3.5 rounded-2xl bg-[#F8FAFD] border @error('village_id') border-rose-500 bg-rose-50/20 @else border-slate-200/80 @enderror text-xs text-slate-700 font-semibold focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                            >
                                <option value="" disabled {{ old('village_id') ? '' : 'selected' }}>-- Pilih Asal Kelurahan / Desa --</option>
                                @foreach($villages as $vil)
                                    <option value="{{ $vil->id_village }}" {{ old('village_id') == $vil->id_village || old('village_id') == $vil->id || old('village_id') == $vil->code ? 'selected' : '' }}>
                                        {{ $vil->type }} {{ $vil->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('village_id')
                                <p class="text-rose-500 text-[11px] font-bold mt-1.5 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation text-[10px]"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Alamat Lengkap Sesuai KTP -->
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Alamat Domisili / KTP <span class="text-rose-500">*</span>
                            </label>
                            <textarea 
                                name="address" 
                                rows="2" 
                                :required="selectedType === 'rekomendasi_nikah'"
                                :disabled="selectedType !== 'rekomendasi_nikah'"
                                placeholder="Nama jalan, RT/RW, Dusun atau Lingkungan warga..." 
                                class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border @error('address') border-rose-500 bg-rose-50/20 @else border-slate-200/80 @enderror text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                            >{{ old('address') }}</textarea>
                            @error('address')
                                <p class="text-rose-500 text-[11px] font-bold mt-1.5 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation text-[10px]"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Tempat Lokasi Pernikahan -->
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Tempat / Lokasi Pernikahan <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="marriage_location" 
                                :required="selectedType === 'rekomendasi_nikah'"
                                :disabled="selectedType !== 'rekomendasi_nikah'"
                                value="{{ old('marriage_location', 'KUA Kecamatan Mallusetasi') }}"
                                placeholder="Contoh: KUA Mallusetasi / Kediaman Mempelai di Kelurahan Palanro" 
                                class="w-full px-4 py-3.5 rounded-2xl bg-[#F8FAFD] border @error('marriage_location') border-rose-500 bg-rose-50/20 @else border-slate-200/80 @enderror text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                            >
                            @error('marriage_location')
                                <p class="text-rose-500 text-[11px] font-bold mt-1.5 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation text-[10px]"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Catatan Tambahan (Opsional) -->
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Catatan / Keterangan Loket (Opsional)
                            </label>
                            <input 
                                type="text" 
                                name="sub_type_note" 
                                :disabled="selectedType !== 'rekomendasi_nikah'"
                                value="{{ old('sub_type_note', 'Pendaftaran permohonan rekomendasi nikah di loket offline.') }}"
                                placeholder="Catatan petugas loket jika ada..." 
                                class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                            >
                        </div>
                    </div>
                </div>

                <!-- CARD 2B: ISIAN FORMULIR IZIN FASILITAS UMUM -->
                <div x-show="selectedType === 'izin_fasilitas_umum'" x-cloak class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-6">
                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-black text-slate-900 tracking-tight">
                                2. Data Pemohon Izin Fasilitas Umum
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Formulir permohonan pemakaian lapangan, aula, atau sarana umum kecamatan.
                            </p>
                        </div>
                        <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-landmark"></i>
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Nama Pemohon / Penanggung Jawab -->
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Nama Pemohon / Penanggung Jawab Kegiatan <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="applicant_name" 
                                :required="selectedType === 'izin_fasilitas_umum'"
                                :disabled="selectedType !== 'izin_fasilitas_umum'"
                                value="{{ old('applicant_name') }}"
                                placeholder="Nama lengkap penanggung jawab acara" 
                                class="w-full px-4 py-3.5 rounded-2xl bg-[#F8FAFD] border @error('applicant_name') border-rose-500 bg-rose-50/20 @else border-slate-200/80 @enderror text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                            >
                            @error('applicant_name')
                                <p class="text-rose-500 text-[11px] font-bold mt-1.5 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation text-[10px]"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- NIK Penanggung Jawab -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                NIK Penanggung Jawab
                            </label>
                            <input 
                                type="number" 
                                inputmode="numeric"
                                name="nik" 
                                maxlength="16"
                                minlength="16"
                                pattern="[0-9]{16}"
                                :disabled="selectedType !== 'izin_fasilitas_umum'"
                                value="{{ old('nik') }}"
                                placeholder="16 digit NIK (jika ada)" 
                                oninput="if(this.value.length > 16) this.value = this.value.slice(0, 16); this.value = this.value.replace(/[^0-9]/g, '');"
                                onkeydown="return !['e', 'E', '+', '-', '.'].includes(event.key)"
                                class="w-full px-4 py-3.5 rounded-2xl bg-[#F8FAFD] border @error('nik') border-rose-500 bg-rose-50/20 @else border-slate-200/80 @enderror text-xs font-mono text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                            >
                            @error('nik')
                                <p class="text-rose-500 text-[11px] font-bold mt-1.5 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation text-[10px]"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Asal Kelurahan / Desa -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Asal Kelurahan / Desa <span class="text-rose-500">*</span>
                            </label>
                            <select 
                                name="village_id" 
                                :required="selectedType === 'izin_fasilitas_umum'"
                                :disabled="selectedType !== 'izin_fasilitas_umum'"
                                class="w-full px-4 py-3.5 rounded-2xl bg-[#F8FAFD] border @error('village_id') border-rose-500 bg-rose-50/20 @else border-slate-200/80 @enderror text-xs text-slate-700 font-semibold focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                            >
                                <option value="" disabled {{ old('village_id') ? '' : 'selected' }}>-- Pilih Asal Kelurahan / Desa --</option>
                                @foreach($villages as $vil)
                                    <option value="{{ $vil->id_village }}" {{ old('village_id') == $vil->id_village || old('village_id') == $vil->id || old('village_id') == $vil->code ? 'selected' : '' }}>
                                        {{ $vil->type }} {{ $vil->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('village_id')
                                <p class="text-rose-500 text-[11px] font-bold mt-1.5 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation text-[10px]"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Jenis Fasilitas Diminta -->
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Jenis Fasilitas Diminta <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="facility_type" 
                                :required="selectedType === 'izin_fasilitas_umum'"
                                :disabled="selectedType !== 'izin_fasilitas_umum'"
                                value="{{ old('facility_type') }}"
                                placeholder="Contoh: Lapangan Sepak Bola Palanro / Aula Kantor Camat / Lapangan Tenis" 
                                class="w-full px-4 py-3.5 rounded-2xl bg-[#F8FAFD] border @error('facility_type') border-rose-500 bg-rose-50/20 @else border-slate-200/80 @enderror text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                            >
                            @error('facility_type')
                                <p class="text-rose-500 text-[11px] font-bold mt-1.5 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation text-[10px]"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Hari / Tanggal Penggunaan -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Hari / Tanggal Penggunaan <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="date" 
                                name="usage_date" 
                                :required="selectedType === 'izin_fasilitas_umum'"
                                :disabled="selectedType !== 'izin_fasilitas_umum'"
                                value="{{ old('usage_date') }}"
                                class="w-full px-4 py-3.5 rounded-2xl bg-[#F8FAFD] border @error('usage_date') border-rose-500 bg-rose-50/20 @else border-slate-200/80 @enderror text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                            >
                            @error('usage_date')
                                <p class="text-rose-500 text-[11px] font-bold mt-1.5 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation text-[10px]"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Waktu Penggunaan -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Waktu Penggunaan <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="usage_time" 
                                :required="selectedType === 'izin_fasilitas_umum'"
                                :disabled="selectedType !== 'izin_fasilitas_umum'"
                                value="{{ old('usage_time', '08:00 - 17:00 WITA') }}"
                                placeholder="Contoh: 08:00 - 17:00 WITA" 
                                class="w-full px-4 py-3.5 rounded-2xl bg-[#F8FAFD] border @error('usage_time') border-rose-500 bg-rose-50/20 @else border-slate-200/80 @enderror text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                            >
                            @error('usage_time')
                                <p class="text-rose-500 text-[11px] font-bold mt-1.5 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation text-[10px]"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Tempat / Lokasi -->
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Tempat / Lokasi <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="facility_location" 
                                :required="selectedType === 'izin_fasilitas_umum'"
                                :disabled="selectedType !== 'izin_fasilitas_umum'"
                                value="{{ old('facility_location', 'Kecamatan Mallusetasi') }}"
                                placeholder="Contoh: Lapangan Utama Palanro, Kelurahan Palanro" 
                                class="w-full px-4 py-3.5 rounded-2xl bg-[#F8FAFD] border @error('facility_location') border-rose-500 bg-rose-50/20 @else border-slate-200/80 @enderror text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                            >
                            @error('facility_location')
                                <p class="text-rose-500 text-[11px] font-bold mt-1.5 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation text-[10px]"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Uraian Keperluan Penggunaan -->
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Uraian Keperluan Penggunaan <span class="text-rose-500">*</span>
                            </label>
                            <textarea 
                                name="purpose_description" 
                                rows="3" 
                                :required="selectedType === 'izin_fasilitas_umum'"
                                :disabled="selectedType !== 'izin_fasilitas_umum'"
                                placeholder="Jelaskan maksud dan tujuan kegiatan, perkiraan jumlah peserta, dsb..." 
                                class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border @error('purpose_description') border-rose-500 bg-rose-50/20 @else border-slate-200/80 @enderror text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                            >{{ old('purpose_description') }}</textarea>
                            @error('purpose_description')
                                <p class="text-rose-500 text-[11px] font-bold mt-1.5 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation text-[10px]"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Nomor & Tanggal Surat Permohonan Pemohon (Sesuai Template Persetujuan Fasilitas) -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Nomor Surat Permohonan Pemohon <span class="text-slate-400 font-normal lowercase">(opsional / dari panitia)</span>
                            </label>
                            <input 
                                type="text" 
                                name="reference_number" 
                                :disabled="selectedType !== 'izin_fasilitas_umum'"
                                value="{{ old('reference_number') }}"
                                placeholder="Contoh: 01/PAN/VIII/2026" 
                                class="w-full px-4 py-3.5 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Tanggal Surat Permohonan Pemohon <span class="text-slate-400 font-normal lowercase">(opsional)</span>
                            </label>
                            <input 
                                type="date" 
                                name="reference_date" 
                                :disabled="selectedType !== 'izin_fasilitas_umum'"
                                value="{{ old('reference_date') }}"
                                class="w-full px-4 py-3.5 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                            >
                        </div>
                    </div>
                </div>

                <!-- CARD 3: KONTAK PEMOHON & UNGGAH BERKAS PERSYARATAN -->
                <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-6">
                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-black text-slate-900 tracking-tight">
                                3. Kontak Pemohon & Lampiran Berkas Fisik
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Catat nomor kontak warga/keluarga serta lampirkan pindaian berkas persyaratan.
                            </p>
                        </div>
                        <span class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-paperclip"></i>
                        </span>
                    </div>

                    <div class="space-y-5">
                        <!-- Nomor WhatsApp / HP -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Nomor WhatsApp / HP Warga / Keluarga <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                inputmode="numeric"
                                pattern="[0-9]*"
                                name="phone_number" 
                                required 
                                value="{{ old('phone_number') }}"
                                placeholder="Contoh: 0812xxxxxxxx (bisa nomor keluarga/pendamping warga jika warga tidak memiliki HP)" 
                                oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                class="w-full px-4 py-3.5 rounded-2xl bg-[#F8FAFD] border @error('phone_number') border-rose-500 bg-rose-50/20 @else border-slate-200/80 @enderror text-xs font-mono text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                            >
                            @error('phone_number')
                                <p class="text-rose-500 text-[11px] font-bold mt-1.5 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation text-[10px]"></i> {{ $message }}
                                </p>
                            @enderror
                            <span class="text-[11px] text-slate-400 mt-1 block">Digunakan untuk pemberitahuan status dan notifikasi selesai dari loket.</span>
                        </div>

                        <!-- Unggah Berkas Persyaratan -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Unggah Pindaian / Foto Berkas Persyaratan (KTP, KK, Pengantar Desa/Kelurahan)
                            </label>
                            <div class="border-2 border-dashed @error('attachment') border-rose-400 bg-rose-50/30 @else border-blue-200 bg-[#F8FAFD] hover:bg-[#EEF4FB] @enderror rounded-2xl p-6 text-center transition-all cursor-pointer relative group">
                                <input 
                                    type="file" 
                                    name="attachment" 
                                    accept=".jpg,.jpeg,.png,.pdf" 
                                    @change="if($event.target.files[0]) { fileName = $event.target.files[0].name; }"
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                >
                                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl shrink-0 group-hover:scale-110 transition-transform">
                                        <i class="fa-solid fa-cloud-arrow-up"></i>
                                    </div>
                                    <div class="text-center sm:text-left">
                                        <div class="text-xs font-extrabold text-blue-700">Pilih berkas hasil pindai (scan) atau seret ke sini</div>
                                        <div class="text-[11px] text-slate-500 mt-0.5">Format didukung: PDF, JPG, PNG (Maksimal 5 MB)</div>
                                    </div>
                                </div>
                            </div>
                            @error('attachment')
                                <p class="text-rose-500 text-[11px] font-bold mt-1.5 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation text-[10px]"></i> {{ $message }}
                                </p>
                            @enderror
                            <!-- Nama Berkas Terpilih -->
                            <template x-if="fileName">
                                <div class="mt-2.5 inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-emerald-50 text-emerald-800 text-xs font-bold border border-emerald-200">
                                    <i class="fa-solid fa-file-check text-emerald-600"></i>
                                    <span x-text="fileName"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Tombol Aksi Submit Form -->
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                        <a href="{{ route('admin.letters.index') }}" class="px-5 py-3 rounded-2xl border border-slate-200 text-slate-600 font-bold text-xs hover:bg-slate-50 transition-colors">
                            Batal
                        </a>
                        <button 
                            type="submit" 
                            :disabled="isSubmitting"
                            class="px-8 py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-black text-xs shadow-md shadow-blue-500/20 hover:shadow-lg transition-all flex items-center gap-2 cursor-pointer"
                        >
                            <span x-show="!isSubmitting"><i class="fa-solid fa-check mr-1.5"></i> Daftarkan Surat Pemohon di Loket</span>
                            <span x-show="isSubmitting" x-cloak class="flex items-center gap-2">
                                <i class="fa-solid fa-spinner fa-spin"></i>
                                <span>Menyimpan ke Antrean...</span>
                            </span>
                        </button>
                    </div>
                </div>

            </form>

        </div>

        <!-- Kolom Kanan: Panduan Loket Offline & Checklist Berkas (4 Kolom) - Fixed / Sticky -->
        <div 
            class="lg:col-span-4 lg:sticky lg:top-24 lg:self-start space-y-6 min-w-0 max-h-[calc(100vh-7rem)] overflow-y-auto pr-1 custom-card-scroll z-20"
            style="position: -webkit-sticky; position: sticky; top: 6rem; align-self: flex-start;"
        >
            
            <!-- Box Panduan Loket Khusus Offline -->
            <div class="bg-gradient-to-br from-[#0B2247] to-[#153460] rounded-3xl p-6 sm:p-7 text-white shadow-xl space-y-4 relative overflow-hidden" data-aos="fade-left">
                <div class="w-10 h-10 rounded-2xl bg-blue-500/30 text-sky-300 flex items-center justify-center text-lg mb-1">
                    <i class="fa-solid fa-hands-holding-child"></i>
                </div>
                <h3 class="text-base font-black text-white leading-snug">
                    Layanan Inklusif & Ramah Warga
                </h3>
                <p class="text-slate-300 text-xs leading-relaxed">
                    Fasilitas pelayanan langsung di loket kantor kecamatan untuk memberikan pendampingan yang ramah, cepat, dan setara bagi seluruh lapisan masyarakat Kecamatan Mallusetasi.
                </p>
                <div class="p-3.5 rounded-2xl bg-white/10 text-[11px] text-sky-200 leading-relaxed border border-white/10 flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-info text-sky-400 mt-0.5 shrink-0"></i>
                    <span>Setelah didaftarkan, sistem otomatis menerbitkan <strong>Kode Tracking</strong> dan berkas siap langsung diverifikasi.</span>
                </div>
            </div>

            <!-- Card Alur Layanan Loket Tatap Muka -->
            <div class="bg-white border border-slate-200/80 rounded-3xl p-6 sm:p-7 shadow-xs space-y-5" data-aos="fade-left" data-aos-delay="100">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-extrabold text-slate-900 tracking-tight uppercase">
                        Alur Pelayanan Offline
                    </h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">3 langkah pendaftaran tatap muka di loket</p>
                </div>

                <div class="space-y-4">
                    <!-- Step 01 -->
                    <div class="flex items-start gap-3.5">
                        <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 font-black text-xs flex items-center justify-center shrink-0">
                            01
                        </div>
                        <div>
                            <div class="text-xs font-extrabold text-slate-900">Pemeriksaan Berkas Fisik</div>
                            <div class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                                Petugas loket menerima dan memeriksa keaslian KTP, KK, dan pengantar desa/kelurahan asli.
                            </div>
                        </div>
                    </div>

                    <!-- Step 02 -->
                    <div class="flex items-start gap-3.5">
                        <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 font-black text-xs flex items-center justify-center shrink-0">
                            02
                        </div>
                        <div>
                            <div class="text-xs font-extrabold text-slate-900">Operator Menginput Form</div>
                            <div class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                                Petugas mengisikan data warga ke formulir ini dan melampirkan berkas hasil scan/foto.
                            </div>
                        </div>
                    </div>

                    <!-- Step 03 -->
                    <div class="flex items-start gap-3.5">
                        <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 font-black text-xs flex items-center justify-center shrink-0">
                            03
                        </div>
                        <div>
                            <div class="text-xs font-extrabold text-slate-900">Verifikasi & Tanda Tangan Elektronik (TTE) Camat</div>
                            <div class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                                Permohonan masuk antrean verifikasi untuk disetujui Camat dengan Tanda Tangan Elektronik resmi.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Checklist Berkas Persyaratan Sesuai Portal Publik -->
            <div class="bg-white border border-slate-200/80 rounded-3xl p-6 sm:p-7 shadow-xs space-y-4" data-aos="fade-left" data-aos-delay="150">
                <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                    <h3 class="text-xs font-extrabold text-slate-900 tracking-tight uppercase">
                        Checklist Berkas Fisik Wajib
                    </h3>
                    <i class="fa-solid fa-clipboard-check text-blue-600 text-xs"></i>
                </div>

                <!-- Rekomendasi Nikah Checklist -->
                <div x-show="selectedType === 'rekomendasi_nikah'" class="space-y-2.5 text-xs text-slate-600">
                    <div class="text-[11px] font-bold text-blue-700 uppercase">Persyaratan Rekomendasi Nikah:</div>
                    <ul class="space-y-2 text-[11px] leading-relaxed">
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-circle-check text-emerald-500 text-[10px] mt-0.5"></i>
                            <span>Surat Pengantar Nikah (Model N1-N4) dari Kantor Desa / Kelurahan asal.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-circle-check text-emerald-500 text-[10px] mt-0.5"></i>
                            <span>Fotokopi KTP-el Pemohon & Calon Mempelai.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-circle-check text-emerald-500 text-[10px] mt-0.5"></i>
                            <span>Fotokopi Kartu Keluarga (KK) Pemohon.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-circle-check text-emerald-500 text-[10px] mt-0.5"></i>
                            <span>Surat Kematian / Akta Cerai (bagi duda atau janda).</span>
                        </li>
                    </ul>
                </div>

                <!-- Izin Fasilitas Umum Checklist -->
                <div x-show="selectedType === 'izin_fasilitas_umum'" x-cloak class="space-y-2.5 text-xs text-slate-600">
                    <div class="text-[11px] font-bold text-blue-700 uppercase">Persyaratan Izin Fasilitas Umum:</div>
                    <ul class="space-y-2 text-[11px] leading-relaxed">
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-circle-check text-emerald-500 text-[10px] mt-0.5"></i>
                            <span>Surat Permohonan / Rekomendasi dari Kepala Desa / Lurah setempat.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-circle-check text-emerald-500 text-[10px] mt-0.5"></i>
                            <span>Proposal Kegiatan / Rundown Acara yang jelas.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-circle-check text-emerald-500 text-[10px] mt-0.5"></i>
                            <span>Fotokopi KTP-el Penanggung Jawab Acara / Ketua Panitia.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-circle-check text-emerald-500 text-[10px] mt-0.5"></i>
                            <span>Surat Pernyataan Kesanggupan menjaga kebersihan dan ketertiban.</span>
                        </li>
                    </ul>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
