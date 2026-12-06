@extends('layouts.public')

@section('title', 'Perbaiki Permohonan Surat - Kecamatan Mallusetasi')
@section('meta_description', 'Halaman perbaikan data permohonan surat yang memerlukan revisi berkas di Kantor Kecamatan Mallusetasi, Kabupaten Barru.')
@section('meta_keywords', 'Perbaiki Permohonan Surat Mallusetasi, Revisi Pengajuan Surat Online, Layanan Surat Tanda Tangan Elektronik (TTE) Barru')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Back Navigation & Title -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <a href="{{ route('services.track', ['code' => $letter->tracking_code]) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 font-semibold text-xs shadow-2xs transition-all w-fit">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali ke Pelacakan Surat</span>
            </a>
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-rose-100 border border-rose-300 text-rose-800 text-xs font-bold w-fit">
                <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
                <span>Status: Perlu Perbaikan (Ditolak)</span>
            </div>
        </div>

        <!-- Banner Catatan Penolakan / Alasan Penolakan dari Petugas -->
        <div class="bg-rose-50 border-2 border-rose-200 rounded-3xl p-6 sm:p-7 shadow-xs space-y-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-rose-600 text-white flex items-center justify-center text-lg shrink-0 shadow-sm">
                    <i class="fa-solid fa-circle-xmark"></i>
                </div>
                <div>
                    <h2 class="text-base sm:text-lg font-black text-rose-950">Alasan Penolakan dari Petugas Kecamatan</h2>
                    <p class="text-xs text-rose-800">Mohon periksa data atau lengkapi berkas yang diminta sesuai alasan penolakan sebelum mengajukan ulang.</p>
                </div>
            </div>
            <div class="p-4 rounded-2xl bg-white/90 border border-rose-200/80 text-rose-950 text-xs sm:text-sm font-medium leading-relaxed">
                {{ $letter->rejection_reason ?: ($letter->admin_notes ?: 'Terdapat berkas persyaratan atau isian formulir yang belum sesuai. Silakan lengkapi dan kirim ulang permohonan Anda.') }}
            </div>
        </div>

        <!-- Formulir Perbaikan -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-10 shadow-xs space-y-8"
             x-data="{ isSubmitting: false }">
            
            <div class="border-b border-slate-100 pb-5">
                <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mb-1">
                    FORMULIR PERBAIKAN PERMOHONAN SURAT / <span class="font-mono text-slate-900">{{ $letter->tracking_code }}</span>
                </div>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                    Perbaiki: {{ $letter->service_type_label }}
                </h2>
                <p class="text-slate-500 text-xs sm:text-sm mt-0.5">
                    Silakan periksa dan perbarui isian formulir di bawah ini agar sesuai dengan ketentuan.
                </p>
            </div>

            <form action="{{ route('services.update', $letter->tracking_code) }}" method="POST" enctype="multipart/form-data" @submit="isSubmitting = true" data-loading data-loading-title="Mengirim Perbaikan Permohonan..." data-loading-message="Data perbaikan dan berkas Anda sedang dikirim ke antrean verifikasi. Mohon tunggu..." class="space-y-6">
                @csrf

                <!-- ================= 1. PILIH JENIS LAYANAN SURAT ================= -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider">
                        1. Jenis Layanan Surat
                    </label>
                    <div class="w-full rounded-xl border border-blue-200/80 bg-blue-50/50 px-4 py-3 text-xs sm:text-sm font-bold text-blue-900 select-none shadow-2xs flex items-center justify-between">
                        <span>{{ $letter->service_type_label }}</span>
                        <span class="text-[11px] font-mono text-blue-700 bg-white px-2.5 py-1 rounded-lg border border-blue-200">
                            {{ $letter->service_type === 'rekomendasi_nikah' ? 'Rekomendasi Nikah (KUA)' : 'Izin Pemakaian Fasilitas Umum' }}
                        </span>
                    </div>
                    <input type="hidden" name="service_type" value="{{ $letter->service_type }}">
                </div>

                <!-- ================= 2. FORM ISIAN (PERSIS SESUAI SAAT BUAT SURAT) ================= -->
                @if($letter->service_type === 'rekomendasi_nikah')
                    <div class="space-y-4 pt-2">
                        <div class="border-b border-slate-100 pb-2">
                            <h3 class="text-sm font-extrabold text-blue-700 uppercase tracking-wider">
                                Isian Formulir Rekomendasi Nikah
                            </h3>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Nama Lengkap -->
                            <div class="sm:col-span-2 space-y-1">
                                <label for="applicant_name" class="block text-xs font-semibold text-slate-700">
                                    Nama Lengkap <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="applicant_name" id="applicant_name" required value="{{ old('applicant_name', $letter->applicant_name) }}" placeholder="Nama lengkap sesuai identitas / KTP" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all font-semibold">
                                @error('applicant_name') <p class="text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <!-- NIK Pemohon -->
                            <div class="sm:col-span-2 space-y-1">
                                <label for="nik" class="block text-xs font-semibold text-slate-700">
                                    Nomor Induk Kependudukan (NIK) <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" inputmode="numeric" pattern="[0-9]*" name="nik" id="nik" maxlength="16" required value="{{ old('nik', $letter->nik) }}" placeholder="16 Digit NIK sesuai KTP" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16);" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all font-mono">
                                @error('nik') <p class="text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <!-- Tempat Lahir -->
                            <div class="space-y-1">
                                <label for="birth_place" class="block text-xs font-semibold text-slate-700">
                                    Tempat Lahir <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="birth_place" id="birth_place" required value="{{ old('birth_place', $letter->birth_place) }}" placeholder="Contoh: Palanro / Barru" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                                @error('birth_place') <p class="text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <!-- Tanggal Lahir -->
                            <div class="space-y-1">
                                <label for="birth_date" class="block text-xs font-semibold text-slate-700">
                                    Tanggal Lahir <span class="text-rose-500">*</span>
                                </label>
                                <input type="date" name="birth_date" id="birth_date" required value="{{ old('birth_date', $letter->birth_date?->format('Y-m-d')) }}" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                                @error('birth_date') <p class="text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <!-- Agama -->
                            <div class="space-y-1">
                                <label for="religion" class="block text-xs font-semibold text-slate-700">
                                    Agama <span class="text-rose-500">*</span>
                                </label>
                                <select name="religion" id="religion" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                                    <option value="">-- Pilih Agama --</option>
                                    @php $selAgama = old('religion', $letter->religion ?? 'Islam'); @endphp
                                    <option value="Islam" {{ $selAgama == 'Islam' ? 'selected' : '' }}>Islam</option>
                                    <option value="Kristen Protestan" {{ $selAgama == 'Kristen Protestan' ? 'selected' : '' }}>Kristen Protestan</option>
                                    <option value="Katolik" {{ $selAgama == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                    <option value="Hindu" {{ $selAgama == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                    <option value="Buddha" {{ $selAgama == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                    <option value="Khonghucu" {{ $selAgama == 'Khonghucu' ? 'selected' : '' }}>Khonghucu</option>
                                </select>
                                @error('religion') <p class="text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <!-- Pekerjaan -->
                            <div class="space-y-1">
                                <label for="job" class="block text-xs font-semibold text-slate-700">
                                    Pekerjaan <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="job" id="job" required value="{{ old('job', $letter->job) }}" placeholder="Contoh: Wiraswasta / PNS / Petani" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                                @error('job') <p class="text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <!-- Kecamatan (Tetap) -->
                            <div class="sm:col-span-1 space-y-1">
                                <label class="block text-xs font-semibold text-slate-700">
                                    Kecamatan (Tetap) <span class="text-rose-500">*</span>
                                </label>
                                <div class="flex items-center w-full rounded-xl border border-blue-200/90 bg-blue-50/50 px-4 py-2.5 text-xs sm:text-sm text-slate-800 font-semibold select-none shadow-2xs">
                                    <span>Kecamatan Mallusetasi</span>
                                </div>
                                <input type="hidden" name="district" value="Kecamatan Mallusetasi">
                                <input type="hidden" name="district_code" value="7310050">
                            </div>

                            <!-- Asal Kelurahan / Desa -->
                            <div class="sm:col-span-1 space-y-1">
                                <label for="village_id" class="block text-xs font-semibold text-slate-700">
                                    Asal Kelurahan / Desa <span class="text-rose-500">*</span>
                                </label>
                                <select name="village_id" id="village_id" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                                    <option value="">-- Pilih Asal Kelurahan/Desa --</option>
                                    @foreach($villages as $v)
                                        <option value="{{ $v->id_village }}" {{ old('village_id', $letter->village_id) == $v->id_village ? 'selected' : '' }}>
                                            {{ $v->type }} {{ $v->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('village_id') <p class="text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <!-- Alamat Lengkap -->
                            <div class="sm:col-span-2 space-y-1">
                                <label for="address" class="block text-xs font-semibold text-slate-700">
                                    Alamat <span class="text-rose-500">*</span>
                                </label>
                                <textarea name="address" id="address" rows="2" required placeholder="Nama jalan, RT/RW, Dusun/Lingkungan tempat tinggal saat ini..." class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">{{ old('address', $letter->address) }}</textarea>
                                @error('address') <p class="text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <!-- Tempat Lokasi Pernikahan -->
                            <div class="sm:col-span-2 space-y-1">
                                <label for="marriage_location" class="block text-xs font-semibold text-slate-700">
                                    Tempat Lokasi Pernikahan <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="marriage_location" id="marriage_location" required value="{{ old('marriage_location', $letter->marriage_location) }}" placeholder="Contoh: KUA Mallusetasi / Kediaman Mempelai di Kelurahan Palanro" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                                @error('marriage_location') <p class="text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                @elseif($letter->service_type === 'izin_fasilitas_umum')
                    <div class="space-y-4 pt-2">
                        <div class="border-b border-slate-100 pb-2">
                            <h3 class="text-sm font-extrabold text-blue-700 uppercase tracking-wider">
                                Isian Formulir Izin Penggunaan Fasilitas Umum
                            </h3>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Nama Lengkap -->
                            <div class="sm:col-span-2 space-y-1">
                                <label for="applicant_name" class="block text-xs font-semibold text-slate-700">
                                    Nama Lengkap <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="applicant_name" id="applicant_name" required value="{{ old('applicant_name', $letter->applicant_name) }}" placeholder="Nama penanggung jawab / pemohon izin" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all font-semibold">
                                @error('applicant_name') <p class="text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <!-- NIK (Opsional) -->
                            <div class="sm:col-span-2 space-y-1">
                                <label for="nik" class="block text-xs font-semibold text-slate-700">
                                    Nomor Induk Kependudukan (NIK) <span class="text-slate-400 font-normal lowercase">(opsional / 16 digit)</span>
                                </label>
                                <input type="text" inputmode="numeric" pattern="[0-9]*" name="nik" id="nik_penanggung_jawab" maxlength="16" value="{{ old('nik', $letter->nik) }}" placeholder="16 Digit NIK penanggung jawab" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16);" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all font-mono">
                                @error('nik') <p class="text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <!-- Kecamatan (Tetap) -->
                            <div class="sm:col-span-1 space-y-1">
                                <label class="block text-xs font-semibold text-slate-700">
                                    Kecamatan (Tetap) <span class="text-rose-500">*</span>
                                </label>
                                <div class="flex items-center w-full rounded-xl border border-blue-200/90 bg-blue-50/50 px-4 py-2.5 text-xs sm:text-sm text-slate-800 font-semibold select-none shadow-2xs">
                                    <span>Kecamatan Mallusetasi</span>
                                </div>
                                <input type="hidden" name="district" value="Kecamatan Mallusetasi">
                                <input type="hidden" name="district_code" value="7310050">
                            </div>

                            <!-- Asal Kelurahan / Desa -->
                            <div class="sm:col-span-1 space-y-1">
                                <label for="village_id" class="block text-xs font-semibold text-slate-700">
                                    Asal Kelurahan / Desa <span class="text-rose-500">*</span>
                                </label>
                                <select name="village_id" id="village_id" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                                    <option value="">-- Pilih Asal Kelurahan/Desa --</option>
                                    @foreach($villages as $v)
                                        <option value="{{ $v->id_village }}" {{ old('village_id', $letter->village_id) == $v->id_village ? 'selected' : '' }}>
                                            {{ $v->type }} {{ $v->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('village_id') <p class="text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <!-- Jenis Fasilitas Diminta -->
                            <div class="sm:col-span-2 space-y-1">
                                <label for="facility_type" class="block text-xs font-semibold text-slate-700">
                                    Jenis Fasilitas diminta <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="facility_type" id="facility_type" required value="{{ old('facility_type', $letter->facility_type) }}" placeholder="Contoh: Lapangan Sepak Bola Palanro / Aula Kantor Camat / Lapangan Tenis" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                                @error('facility_type') <p class="text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <!-- Hari / Tanggal Penggunaan -->
                            <div class="space-y-1">
                                <label for="usage_date" class="block text-xs font-semibold text-slate-700">
                                    Hari / Tanggal Penggunaan <span class="text-rose-500">*</span>
                                </label>
                                <input type="date" name="usage_date" id="usage_date" required value="{{ old('usage_date', $letter->usage_date) }}" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                                @error('usage_date') <p class="text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <!-- Waktu Penggunaan -->
                            <div class="space-y-1">
                                <label for="usage_time" class="block text-xs font-semibold text-slate-700">
                                    Waktu Penggunaan <span class="text-rose-500">*</span>
                                </label>
                                <input type="time" name="usage_time" id="usage_time" required value="{{ old('usage_time', $letter->usage_time) }}" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                                @error('usage_time') <p class="text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <!-- Tempat -->
                            <div class="sm:col-span-2 space-y-1">
                                <label for="facility_location" class="block text-xs font-semibold text-slate-700">
                                    Tempat <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="facility_location" id="facility_location" required value="{{ old('facility_location', $letter->facility_location) }}" placeholder="Contoh: Lapangan Utama Palanro, Kelurahan Palanro" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                                @error('facility_location') <p class="text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <!-- Uraian Keperluan Penggunaan -->
                            <div class="sm:col-span-2 space-y-1">
                                <label for="purpose_description" class="block text-xs font-semibold text-slate-700">
                                    Uraian Keperluan Penggunaan <span class="text-rose-500">*</span>
                                </label>
                                <textarea name="purpose_description" id="purpose_description" rows="3" required placeholder="Jelaskan maksud dan tujuan kegiatan, perkiraan jumlah peserta, dsb..." class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">{{ old('purpose_description', $letter->purpose_description) }}</textarea>
                                @error('purpose_description') <p class="text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <!-- Nomor Surat Permohonan Pemohon -->
                            <div class="space-y-1">
                                <label for="reference_number" class="block text-xs font-semibold text-slate-700">
                                    Nomor Surat Permohonan <span class="text-slate-400 font-normal lowercase">(opsional / dari panitia)</span>
                                </label>
                                <input type="text" name="reference_number" id="reference_number" value="{{ old('reference_number', $letter->reference_number) }}" placeholder="Contoh: 012/PAN-HUT/XI/2026" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                            </div>

                            <!-- Tanggal Surat Permohonan Pemohon -->
                            <div class="space-y-1">
                                <label for="reference_date" class="block text-xs font-semibold text-slate-700">
                                    Tanggal Surat Permohonan <span class="text-slate-400 font-normal lowercase">(opsional)</span>
                                </label>
                                <input type="date" name="reference_date" id="reference_date" value="{{ old('reference_date', $letter->reference_date ? \Carbon\Carbon::parse($letter->reference_date)->format('Y-m-d') : '') }}" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 transition-all">
                            </div>
                        </div>
                    </div>
                @endif

                <!-- ================= 3. KONTAK & LAMPIRAN BERKAS ================= -->
                <div class="space-y-4 pt-4 border-t border-slate-100">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Nomor WhatsApp -->
                        <div class="sm:col-span-2 space-y-1">
                            <label for="phone_number" class="block text-xs font-semibold text-slate-700">
                                Nomor WhatsApp Aktif <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" pattern="[0-9]*" name="phone_number" id="phone_number" value="{{ old('phone_number', $letter->phone_number) }}" required placeholder="Contoh: 081242334455" oninput="this.value = this.value.replace(/[^0-9]/g, '');" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 font-mono transition-all">
                            <p class="text-[11px] text-slate-400">Digunakan untuk menerima notifikasi berkas dan tautan unduh surat selesai.</p>
                            @error('phone_number') <p class="text-[11px] text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Upload Berkas Lampiran -->
                    <div class="space-y-2 pt-2" x-data="{
                        fileName: '',
                        fileSize: '',
                        isImage: false,
                        previewUrl: '',
                        setFile(file) {
                            if (!file) return;
                            this.fileName = file.name;
                            this.fileSize = (file.size / 1024 / 1024).toFixed(2) + ' MB';
                            this.isImage = file.type.startsWith('image/');
                            if (this.isImage) {
                                const reader = new FileReader();
                                reader.onload = (e) => { this.previewUrl = e.target.result; };
                                reader.readAsDataURL(file);
                            } else {
                                this.previewUrl = '';
                            }
                        },
                        handleFile(event) {
                            this.setFile(event.target.files[0]);
                        },
                        handleDrop(event) {
                            const file = event.dataTransfer.files[0];
                            if (!file) return;
                            const dt = new DataTransfer();
                            dt.items.add(file);
                            this.$refs.attachmentInput.files = dt.files;
                            this.setFile(file);
                        },
                        clearFile() {
                            this.fileName = '';
                            this.fileSize = '';
                            this.isImage = false;
                            this.previewUrl = '';
                            if (this.$refs.attachmentInput) this.$refs.attachmentInput.value = '';
                        }
                    }">
                        <label for="attachment" class="block text-xs font-semibold text-slate-700">
                            Upload Berkas Persyaratan / Foto KTP / Surat Pengantar <span class="text-slate-400 font-normal lowercase">(opsional jika ingin mengganti)</span>
                        </label>

                        @if($letter->attachment_path)
                            <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200 flex items-center justify-between gap-3 text-xs">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-file-circle-check"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <span class="text-slate-700 font-bold block">Berkas persyaratan saat ini:</span>
                                        <span class="font-mono text-slate-500 text-[11px] truncate block max-w-xs">{{ basename($letter->attachment_path) }}</span>
                                    </div>
                                </div>
                                @if($letter->attachment_url)
                                    <a href="{{ $letter->attachment_url }}" target="_blank" rel="noopener noreferrer" class="shrink-0 inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold text-[11px] transition-colors">
                                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                        <span>Lihat Berkas</span>
                                    </a>
                                @endif
                            </div>
                        @endif

                        <div class="border-2 border-dashed rounded-2xl p-6 text-center transition-all relative"
                             :class="fileName ? 'border-emerald-300 bg-emerald-50/40' : 'border-blue-200 bg-blue-50/40 hover:bg-blue-50/70 cursor-pointer'"
                             @dragover.prevent=""
                             @drop.prevent="handleDrop($event)">
                            <input type="file" name="attachment" id="attachment" x-ref="attachmentInput" accept=".jpg,.jpeg,.png,.pdf"
                                   @change="handleFile($event)"
                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <template x-if="!fileName">
                                <div class="flex items-center justify-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl shrink-0">
                                        <i class="fa-solid fa-cloud-arrow-up"></i>
                                    </div>
                                    <div class="text-left">
                                        <div class="text-xs font-bold text-blue-700">Pilih berkas atau tarik ke sini</div>
                                        <div class="text-[11px] text-slate-500 mt-0.5">JPG, PNG, atau PDF (Maksimal 5 MB)</div>
                                    </div>
                                </div>
                            </template>
                            <template x-if="fileName">
                                <div class="flex items-center justify-between gap-4 relative z-20">
                                    <div class="flex items-center gap-3 text-left min-w-0">
                                        <template x-if="isImage && previewUrl">
                                            <img :src="previewUrl" alt="Pratinjau lampiran" class="w-12 h-12 rounded-xl object-cover border border-emerald-200 shrink-0 bg-white">
                                        </template>
                                        <template x-if="!isImage">
                                            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl shrink-0">
                                                <i class="fa-solid fa-file-pdf"></i>
                                            </div>
                                        </template>
                                        <div class="min-w-0">
                                            <div class="text-xs font-bold text-emerald-900 truncate" x-text="fileName"></div>
                                            <div class="text-[11px] text-emerald-700 mt-0.5" x-text="'Siap diunggah • ' + fileSize"></div>
                                        </div>
                                    </div>
                                    <button type="button" @click.stop="clearFile()" class="px-3 py-1.5 rounded-xl bg-white border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-bold shrink-0 cursor-pointer">
                                        <i class="fa-solid fa-xmark mr-1"></i> Hapus
                                    </button>
                                </div>
                            </template>
                        </div>
                        @error('attachment') <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <p class="text-xs text-slate-500">
                        Pastikan seluruh data perbaikan sudah sesuai sebelum mengirimkan kembali.
                    </p>
                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <a href="{{ route('services.track', ['code' => $letter->tracking_code]) }}" class="w-full sm:w-auto px-5 py-3 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 font-semibold text-xs text-center transition-all">
                            Batal
                        </a>
                        <button type="submit" :disabled="isSubmitting" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 flex items-center justify-center gap-2 transition-all cursor-pointer">
                            <span x-show="!isSubmitting" class="flex items-center gap-2">
                                <i class="fa-solid fa-paper-plane"></i>
                                <span>Simpan & Ajukan Ulang</span>
                            </span>
                            <span x-show="isSubmitting" x-cloak class="flex items-center gap-2">
                                <i class="fa-solid fa-spinner fa-spin"></i>
                                <span>Menyimpan Perbaikan...</span>
                            </span>
                        </button>
                    </div>
                </div>

            </form>
        </div>

    </div>
</div>
@endsection
