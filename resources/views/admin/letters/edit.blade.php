@extends('layouts.admin')

@section('title', 'Edit Data Surat - ' . $letter->tracking_code)
@section('page_title', 'Manajemen Surat')
@section('page_subtitle', 'Edit Data Permohonan')

@section('content')
<div class="space-y-8" data-aos="fade-up">

    <!-- Header & Navigation -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <a 
            href="{{ route('admin.letters.show', $letter->id) }}" 
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-[#EEF4FB] hover:bg-blue-100 text-blue-700 font-extrabold text-xs transition-colors w-fit"
        >
            <i class="fa-solid fa-arrow-left text-xs"></i>
            <span>Kembali ke Detail Surat</span>
        </a>

        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-slate-100 text-slate-800 border border-slate-200 font-extrabold text-xs w-fit">
            <span class="font-mono text-blue-700">{{ $letter->tracking_code }}</span>
            <span class="text-slate-400">/</span>
            <span>{{ $letter->service_type_label }}</span>
        </div>
    </div>

    <div>
        <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest mb-1 flex items-center gap-2">
            <span>ADMINISTRASI PERSURATAN</span>
            <span class="text-slate-300">/</span>
            <span class="text-slate-500 font-semibold">Koreksi Data Permohonan</span>
        </div>
        <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
            Edit Data Permohonan Surat
        </h2>
        <p class="text-slate-500 text-xs sm:text-sm mt-1 max-w-3xl font-normal leading-relaxed">
            Perbarui data identitas pemohon, rincian permohonan, atau status verifikasi berkas permohonan surat sesuai formulir standar.
        </p>
    </div>

    @if($letter->status === 'rejected')
        <div class="bg-rose-50 border border-rose-200 rounded-2xl p-5 text-rose-950 text-xs flex items-start gap-3">
            <i class="fa-solid fa-circle-xmark text-rose-600 text-base mt-0.5 shrink-0"></i>
            <div>
                <div class="font-bold text-sm text-rose-950">Alasan Penolakan dari Petugas</div>
                <div class="text-rose-800 mt-0.5 leading-relaxed">
                    {{ $letter->rejection_reason ?: ($letter->admin_notes ?: 'Belum ada catatan alasan penolakan.') }}
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white border border-slate-200/90 rounded-[32px] p-6 sm:p-8 shadow-xs">
        <form action="{{ route('admin.letters.update', $letter->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- ================= 1. ISIAN DATA SESUAI JENIS LAYANAN ================= -->
            @if($letter->service_type === 'rekomendasi_nikah')
                <div class="space-y-6">
                    <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-black text-slate-900">1. Data Pemohon Rekomendasi Nikah</h3>
                            <p class="text-xs text-slate-500">Sesuai formulir resmi pembuatan surat Rekomendasi Nikah.</p>
                        </div>
                        <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-id-card"></i>
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Nama Lengkap -->
                        <div class="sm:col-span-2 space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Nama Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="applicant_name" required value="{{ old('applicant_name', $letter->applicant_name) }}" placeholder="Nama lengkap sesuai identitas / KTP" class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200 text-xs sm:text-sm font-bold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none">
                            @error('applicant_name') <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- NIK Pemohon -->
                        <div class="sm:col-span-2 space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Nomor Induk Kependudukan (NIK) <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" pattern="[0-9]*" name="nik" maxlength="16" required value="{{ old('nik', $letter->nik) }}" placeholder="16 Digit NIK sesuai KTP" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16);" class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200 text-xs sm:text-sm font-mono font-bold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none">
                            @error('nik') <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Tempat Lahir -->
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Tempat Lahir <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="birth_place" required value="{{ old('birth_place', $letter->birth_place) }}" placeholder="Contoh: Palanro / Barru" class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none">
                            @error('birth_place') <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Tanggal Lahir -->
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Tanggal Lahir <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" name="birth_date" required value="{{ old('birth_date', $letter->birth_date?->format('Y-m-d')) }}" class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none">
                            @error('birth_date') <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Agama -->
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Agama <span class="text-rose-500">*</span>
                            </label>
                            <select name="religion" required class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none">
                                <option value="">-- Pilih Agama --</option>
                                @php $selAgama = old('religion', $letter->religion ?? 'Islam'); @endphp
                                <option value="Islam" {{ $selAgama == 'Islam' ? 'selected' : '' }}>Islam</option>
                                <option value="Kristen Protestan" {{ $selAgama == 'Kristen Protestan' ? 'selected' : '' }}>Kristen Protestan</option>
                                <option value="Katolik" {{ $selAgama == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                <option value="Hindu" {{ $selAgama == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                <option value="Buddha" {{ $selAgama == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                <option value="Khonghucu" {{ $selAgama == 'Khonghucu' ? 'selected' : '' }}>Khonghucu</option>
                            </select>
                            @error('religion') <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Pekerjaan -->
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Pekerjaan <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="job" required value="{{ old('job', $letter->job) }}" placeholder="Contoh: Wiraswasta / PNS / Petani" class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none">
                            @error('job') <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Kecamatan (Tetap) -->
                        <div class="sm:col-span-1 space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Kecamatan (Tetap)
                            </label>
                            <div class="px-4 py-3 rounded-2xl bg-blue-50 border border-blue-200/80 text-xs sm:text-sm font-bold text-blue-900 select-none">
                                Kecamatan Mallusetasi
                            </div>
                        </div>

                        <!-- Asal Kelurahan / Desa -->
                        <div class="sm:col-span-1 space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Asal Kelurahan / Desa <span class="text-rose-500">*</span>
                            </label>
                            <select name="village_id" required class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none">
                                <option value="">-- Pilih Asal Kelurahan/Desa --</option>
                                @foreach($villages as $v)
                                    <option value="{{ $v->id_village }}" {{ old('village_id', $letter->village_id) == $v->id_village ? 'selected' : '' }}>
                                        {{ $v->type }} {{ $v->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('village_id') <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Alamat Lengkap -->
                        <div class="sm:col-span-2 space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Alamat <span class="text-rose-500">*</span>
                            </label>
                            <textarea name="address" rows="2" required placeholder="Nama jalan, RT/RW, Dusun/Lingkungan tempat tinggal saat ini..." class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none">{{ old('address', $letter->address) }}</textarea>
                            @error('address') <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Tempat Lokasi Pernikahan -->
                        <div class="sm:col-span-2 space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Tempat Lokasi Pernikahan <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="marriage_location" required value="{{ old('marriage_location', $letter->marriage_location) }}" placeholder="Contoh: KUA Mallusetasi / Kediaman Mempelai di Kelurahan Palanro" class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none">
                            @error('marriage_location') <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Nomor WhatsApp Aktif -->
                        <div class="sm:col-span-2 space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Nomor WhatsApp Aktif <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" pattern="[0-9]*" name="phone_number" required value="{{ old('phone_number', $letter->phone_number) }}" placeholder="Contoh: 081242334455" oninput="this.value = this.value.replace(/[^0-9]/g, '');" class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200 text-xs sm:text-sm font-mono font-bold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none">
                            @error('phone_number') <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

            @elseif($letter->service_type === 'izin_fasilitas_umum')
                <div class="space-y-6">
                    <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-black text-slate-900">1. Data Pemohon Izin Fasilitas Umum</h3>
                            <p class="text-xs text-slate-500">Sesuai formulir resmi pembuatan surat Izin Fasilitas Umum.</p>
                        </div>
                        <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-building-columns"></i>
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Nama Lengkap -->
                        <div class="sm:col-span-2 space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Nama Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="applicant_name" required value="{{ old('applicant_name', $letter->applicant_name) }}" placeholder="Nama penanggung jawab / pemohon izin" class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200 text-xs sm:text-sm font-bold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none">
                            @error('applicant_name') <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- NIK (Opsional) -->
                        <div class="sm:col-span-2 space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Nomor Induk Kependudukan (NIK) <span class="text-slate-400 font-normal lowercase">(opsional / 16 digit)</span>
                            </label>
                            <input type="text" inputmode="numeric" pattern="[0-9]*" name="nik" maxlength="16" value="{{ old('nik', $letter->nik) }}" placeholder="16 Digit NIK penanggung jawab" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16);" class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200 text-xs sm:text-sm font-mono font-bold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none">
                            @error('nik') <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Kecamatan (Tetap) -->
                        <div class="sm:col-span-1 space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Kecamatan (Tetap)
                            </label>
                            <div class="px-4 py-3 rounded-2xl bg-blue-50 border border-blue-200/80 text-xs sm:text-sm font-bold text-blue-900 select-none">
                                Kecamatan Mallusetasi
                            </div>
                        </div>

                        <!-- Asal Kelurahan / Desa -->
                        <div class="sm:col-span-1 space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Asal Kelurahan / Desa <span class="text-rose-500">*</span>
                            </label>
                            <select name="village_id" required class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none">
                                <option value="">-- Pilih Asal Kelurahan/Desa --</option>
                                @foreach($villages as $v)
                                    <option value="{{ $v->id_village }}" {{ old('village_id', $letter->village_id) == $v->id_village ? 'selected' : '' }}>
                                        {{ $v->type }} {{ $v->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('village_id') <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Jenis Fasilitas Diminta -->
                        <div class="sm:col-span-2 space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Jenis Fasilitas diminta <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="facility_type" required value="{{ old('facility_type', $letter->facility_type) }}" placeholder="Contoh: Lapangan Sepak Bola Palanro / Aula Kantor Camat / Lapangan Tenis" class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none">
                            @error('facility_type') <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Hari / Tanggal Penggunaan -->
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Hari / Tanggal Penggunaan <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" name="usage_date" required value="{{ old('usage_date', $letter->usage_date) }}" class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none">
                            @error('usage_date') <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Waktu Penggunaan -->
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Waktu Penggunaan <span class="text-rose-500">*</span>
                            </label>
                            <input type="time" name="usage_time" required value="{{ old('usage_time', $letter->usage_time) }}" class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none">
                            @error('usage_time') <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Tempat -->
                        <div class="sm:col-span-2 space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Tempat <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="facility_location" required value="{{ old('facility_location', $letter->facility_location) }}" placeholder="Contoh: Lapangan Utama Palanro, Kelurahan Palanro" class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none">
                            @error('facility_location') <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Uraian Keperluan Penggunaan -->
                        <div class="sm:col-span-2 space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Uraian Keperluan Penggunaan <span class="text-rose-500">*</span>
                            </label>
                            <textarea name="purpose_description" rows="3" required placeholder="Jelaskan maksud dan tujuan kegiatan, perkiraan jumlah peserta, dsb..." class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none">{{ old('purpose_description', $letter->purpose_description) }}</textarea>
                            @error('purpose_description') <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Nomor Surat Permohonan Pemohon -->
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Nomor Surat Permohonan <span class="text-slate-400 font-normal lowercase">(opsional / dari panitia)</span>
                            </label>
                            <input type="text" name="reference_number" value="{{ old('reference_number', $letter->reference_number) }}" placeholder="Contoh: 012/PAN-HUT/XI/2026" class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none">
                        </div>

                        <!-- Tanggal Surat Permohonan Pemohon -->
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Tanggal Surat Permohonan <span class="text-slate-400 font-normal lowercase">(opsional)</span>
                            </label>
                            <input type="date" name="reference_date" value="{{ old('reference_date', $letter->reference_date ? \Carbon\Carbon::parse($letter->reference_date)->format('Y-m-d') : '') }}" class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none">
                        </div>

                        <!-- Nomor WhatsApp Aktif -->
                        <div class="sm:col-span-2 space-y-1">
                            <label class="block text-xs font-bold text-slate-700">
                                Nomor WhatsApp Aktif <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" pattern="[0-9]*" name="phone_number" required value="{{ old('phone_number', $letter->phone_number) }}" placeholder="Contoh: 081242334455" oninput="this.value = this.value.replace(/[^0-9]/g, '');" class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200 text-xs sm:text-sm font-mono font-bold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none">
                            @error('phone_number') <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            @endif

            <!-- ================= 2. STATUS & CATATAN VERIFIKASI ================= -->
            <div class="space-y-4 pt-4 border-t border-slate-100">
                <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-black text-slate-900">2. Status & Catatan Verifikasi</h3>
                        <p class="text-xs text-slate-500">Pengaturan status dan catatan admin atas permohonan surat ini.</p>
                    </div>
                    <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-700">
                            Status Permohonan
                        </label>
                        @if($letter->isGenerated())
                            <input type="hidden" name="status" value="{{ $letter->status }}">
                            <select disabled class="w-full px-4 py-3 rounded-2xl bg-slate-100 border border-slate-200 text-xs sm:text-sm font-bold text-slate-500 cursor-not-allowed">
                                <option value="completed" selected>Selesai / Terbit Tanda Tangan Elektronik (TTE) (Terkunci)</option>
                            </select>
                            <p class="text-[11px] text-amber-700 font-semibold mt-1">
                                <i class="fa-solid fa-lock mr-1"></i> Status surat tidak dapat diubah karena sudah di-generate.
                            </p>
                        @else
                            <div class="relative" x-data="{
                                open: false,
                                selected: '{{ old('status', $letter->status ?? 'pending') }}',
                                options: [
                                    { value: 'pending', label: 'Menunggu Verifikasi (Pending)' },
                                    { value: 'processing', label: 'Sedang Diproses (Processing)' },
                                    { value: 'rejected', label: 'Ditolak / Perlu Perbaikan (Rejected)' },
                                    { value: 'completed', label: 'Selesai / Terbit Tanda Tangan Elektronik (TTE) (Completed)' }
                                ],
                                get currentLabel() {
                                    return (this.options.find(o => o.value === this.selected) || this.options[0]).label;
                                }
                            }" @click.outside="open = false">
                                <input type="hidden" name="status" :value="selected">
                                <button type="button" @click="open = !open"
                                        class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200 text-xs sm:text-sm font-bold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none flex items-center justify-between gap-2 cursor-pointer text-left">
                                    <span x-text="currentLabel" class="truncate"></span>
                                    <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 transition-transform duration-150 shrink-0" :class="open ? 'rotate-180' : ''"></i>
                                </button>
                                <div x-show="open" x-cloak
                                     class="absolute left-0 right-0 mt-1.5 bg-white border border-slate-200 rounded-2xl shadow-lg py-1.5 z-50 overflow-hidden">
                                    <template x-for="opt in options" :key="opt.value">
                                        <button type="button"
                                                @click="selected = opt.value; open = false"
                                                class="w-full px-4 py-2.5 text-left text-xs sm:text-sm font-semibold flex items-center justify-between gap-2 transition-colors cursor-pointer"
                                                :class="selected === opt.value ? 'bg-blue-600 text-white' : 'text-slate-700 hover:bg-slate-100'">
                                            <span x-text="opt.label"></span>
                                            <i x-show="selected === opt.value" class="fa-solid fa-check text-[10px]"></i>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-slate-700">
                            Unggah Ulang Berkas Lampiran (Opsional)
                        </label>
                        <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png" class="w-full px-4 py-2.5 rounded-2xl bg-[#F8FAFD] border border-slate-200 text-xs text-slate-700 file:mr-4 file:py-1 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-100 file:text-blue-800 cursor-pointer">
                    </div>

                    <div class="sm:col-span-2 space-y-1">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center justify-between">
                            <span>Catatan Operator / Disposisi Camat:</span>
                            <span class="text-[10px] font-normal text-slate-400 lowercase">(catatan internal)</span>
                        </label>
                        <textarea name="admin_notes" rows="2" placeholder="Catatan internal operator/Camat..." class="w-full px-4 py-2.5 rounded-2xl bg-[#F8FAFD] border border-slate-200 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none">{{ old('admin_notes', ($letter->status !== 'rejected' && $letter->admin_notes !== $letter->rejection_reason) ? $letter->admin_notes : '') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                <a href="{{ route('admin.letters.show', $letter->id) }}" class="w-full sm:w-auto px-6 py-3 rounded-2xl border border-slate-200 hover:bg-slate-100 text-slate-700 font-bold text-xs text-center transition-all">
                    Batal
                </a>
                <button type="submit" class="w-full sm:w-auto px-8 py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs shadow-md shadow-blue-500/20 flex items-center justify-center gap-2 transition-all cursor-pointer">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Perubahan Data</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
