@extends('layouts.public')

@section('title', 'Profil Pribadi - Pengaturan Akun')
@section('meta_description', 'Kelola data profil pribadi, kontak, dan domisili kelurahan/desa Anda pada akun warga Kecamatan Mallusetasi.')
@section('meta_keywords', 'Profil Akun Warga, Pengaturan Akun Kecamatan Mallusetasi, Data Domisili Barru')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    
    {{-- Banner Atas --}}
    @include('public.account._header', [
        'title' => 'Profil Pribadi',
        'subtitle' => 'Kelola informasi identitas diri, kontak, dan alamat kependudukan Anda.'
    ])

    {{-- Layout 2 Kolom --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        {{-- Kolom Kiri: Sidebar --}}
        <div class="lg:col-span-3">
            @include('public.account._sidebar')
        </div>

        {{-- Kolom Kanan: Konten Form Profil --}}
        <div class="lg:col-span-9 space-y-6" data-aos="fade-left" data-aos-duration="700">
            <div class="bg-white border border-slate-200/90 rounded-3xl p-6 sm:p-10 shadow-xs">
                
                {{-- Header Box --}}
                <div class="border-b border-slate-100 pb-6 mb-8">
                    <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest mb-1">
                        PENGATURAN AKUN
                    </div>
                    <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Profil Pribadi
                    </h3>
                    <p class="text-slate-500 text-xs sm:text-sm mt-1">
                        Perbarui informasi data diri dan kontak akun Anda agar terhubung dengan layanan administrasi kecamatan.
                    </p>
                </div>

                @if (($user->status_verifikasi_raw ?? '') === 'perlu_perbaikan')
                    <div class="mb-6 p-4 sm:p-5 rounded-2xl bg-rose-50 border-2 border-rose-200 text-rose-950 flex items-start gap-3.5 shadow-xs">
                        <div class="w-10 h-10 rounded-xl bg-rose-600 text-white flex items-center justify-center shrink-0 text-base">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>
                        <div class="space-y-1">
                            <div class="font-extrabold text-sm text-rose-950">Akun & Profil Anda Perlu Perbaikan</div>
                            @if (!empty($user->catatan_verifikasi))
                                <div class="text-xs text-rose-800 leading-relaxed">
                                    <span class="font-bold">Keterangan yang harus diperbaiki:</span> {{ $user->catatan_verifikasi }}
                                </div>
                            @else
                                <div class="text-xs text-rose-800 leading-relaxed">
                                    Silakan periksa kembali data kependudukan dan unggahan foto KTP Anda, lalu simpan perubahan agar admin dapat melakukan verifikasi ulang.
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 flex items-start gap-3 shadow-xs animate-fade-in">
                        <i class="fa-solid fa-circle-exclamation text-rose-600 mt-0.5 text-base shrink-0"></i>
                        <div class="space-y-1">
                            <div class="font-bold text-sm">Terdapat kesalahan dalam pengisian formulir:</div>
                            <ul class="list-disc list-inside text-xs text-rose-700 space-y-0.5">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form 
                    action="{{ route('account.profile.update') }}" 
                    method="POST" 
                    enctype="multipart/form-data" 
                    class="space-y-8"
                    x-data="{
                        photoPreview: null,
                        deletePhoto: false,
                        existingPhoto: '{{ $user->foto ?? '' }}',
                        previewPhoto(event) {
                            const input = event.target;
                            const file = input.files && input.files[0];
                            if (!file) return;
                            if (typeof window.openPhotoCropper === 'function') {
                                window.openPhotoCropper(input, (croppedUrl) => {
                                    this.photoPreview = croppedUrl;
                                    this.deletePhoto = false;
                                }, 1, 'Potong (Crop) Foto Profil Warga');
                            } else {
                                this.deletePhoto = false;
                                const reader = new FileReader();
                                reader.onload = (e) => {
                                    this.photoPreview = e.target.result;
                                };
                                reader.readAsDataURL(file);
                            }
                        },
                        removePhoto() {
                            this.photoPreview = null;
                            this.deletePhoto = true;
                            const input = document.getElementById('foto-input');
                            if (input) input.value = '';
                        }
                    }"
                >
                    @csrf

                    {{-- Bagian Foto Profil --}}
                    <div id="profile_photo_section">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-3">
                            Foto Profil
                        </label>
                        <div class="flex flex-col sm:flex-row sm:items-center gap-5 p-5 rounded-2xl bg-[#F8FAFD] border border-blue-100/70">
                            {{-- Preview Foto --}}
                            <div class="relative shrink-0">
                                <template x-if="photoPreview">
                                    <img :src="photoPreview" alt="Pratinjau Foto" class="w-20 h-20 rounded-2xl object-cover shadow-md border-2 border-white ring-2 ring-blue-500/20">
                                </template>
                                <template x-if="!photoPreview && !deletePhoto && existingPhoto">
                                    <img src="{{ $user->foto }}" alt="{{ $user->nama }}" class="w-20 h-20 rounded-2xl object-cover shadow-md border-2 border-white ring-2 ring-blue-500/20">
                                </template>
                                <template x-if="!photoPreview && (deletePhoto || !existingPhoto)">
                                    <div class="w-20 h-20 rounded-2xl bg-gradient-to-tr from-blue-600 to-sky-500 text-white font-extrabold text-2xl flex items-center justify-center shadow-md">
                                        {{ $user->initials ?? 'WM' }}
                                    </div>
                                </template>
                            </div>

                            <div class="space-y-2">
                                <div class="flex flex-wrap items-center gap-3">
                                    <label class="cursor-pointer px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs shadow-xs transition-all flex items-center gap-2">
                                        <i class="fa-solid fa-camera text-xs"></i>
                                        <span>Ubah Foto Profil</span>
                                        <input 
                                            type="file" 
                                            id="foto-input" 
                                            name="foto" 
                                            accept="image/png,image/jpeg,image/webp" 
                                            class="hidden"
                                            @change="previewPhoto($event)"
                                        >
                                    </label>
                                    <input type="hidden" name="delete_foto" :value="deletePhoto ? '1' : '0'">
                                    <button 
                                        type="button" 
                                        @click="removePhoto()"
                                        class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 font-semibold text-xs transition-all"
                                    >
                                        Hapus Foto
                                    </button>
                                </div>
                                <p class="text-[11px] text-slate-400">
                                    Format JPG, PNG atau WebP. Ukuran optimal maksimal 2MB.
                                </p>
                                @error('foto')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Grid 2 Kolom Form --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        
                        {{-- Nama Lengkap --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">
                                Nama Lengkap <span class="text-rose-500">*</span>
                            </label>
                            @if (($user->status_verifikasi_raw ?? '') === 'terverifikasi')
                                <input 
                                    type="text" 
                                    name="nama" 
                                    value="{{ $user->nama }}" 
                                    disabled
                                    style="cursor: not-allowed;"
                                    class="w-full px-4 py-3 text-sm text-slate-500 bg-slate-100 border border-slate-200 rounded-xl focus:outline-none cursor-not-allowed select-none"
                                >
                                <p class="text-[11px] text-emerald-700 mt-1 font-medium">
                                    <i class="fa-solid fa-lock text-emerald-600 mr-1"></i>Nama lengkap telah divalidasi oleh admin dan dikunci secara sistem. Hanya dapat diubah jika validasi akun dicabut oleh admin.
                                </p>
                            @else
                                <input 
                                    type="text" 
                                    name="nama" 
                                    value="{{ old('nama', $user->nama) }}" 
                                    required
                                    class="w-full px-4 py-3 text-sm text-slate-800 bg-white border @error('nama') border-rose-300 ring-2 ring-rose-100 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                                    placeholder="Nama lengkap sesuai KTP"
                                >
                            @endif
                            @error('nama')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Username --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">
                                Username
                            </label>
                            <input 
                                type="text" 
                                name="username" 
                                value="{{ old('username', $user->username) }}" 
                                class="w-full px-4 py-3 text-sm text-slate-800 bg-white border @error('username') border-rose-300 ring-2 ring-rose-100 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                                placeholder="Username pengguna"
                            >
                            @error('username')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">
                                Alamat Email <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="email" 
                                name="email" 
                                value="{{ old('email', $user->email) }}" 
                                required
                                class="w-full px-4 py-3 text-sm text-slate-800 bg-white border @error('email') border-rose-300 ring-2 ring-rose-100 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                                placeholder="nama@email.com"
                            >
                            @error('email')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Nomor Telepon / WhatsApp --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">
                                Nomor Telepon / WhatsApp
                            </label>
                            @if (($user->status_verifikasi_raw ?? '') === 'terverifikasi')
                                <input 
                                    type="text" 
                                    inputmode="numeric"
                                    name="no_wa" 
                                    value="{{ $user->no_wa }}" 
                                    disabled
                                    style="cursor: not-allowed;"
                                    class="w-full px-4 py-3 text-sm text-slate-500 bg-slate-100 border border-slate-200 rounded-xl focus:outline-none font-mono cursor-not-allowed select-none"
                                >
                                <p class="text-[11px] text-emerald-700 mt-1 font-medium">
                                    <i class="fa-solid fa-lock text-emerald-600 mr-1"></i>Nomor telepon/WhatsApp telah divalidasi oleh admin dan dikunci secara sistem. Hanya dapat diubah jika validasi akun dicabut oleh admin.
                                </p>
                            @else
                                <input 
                                    type="text" 
                                    inputmode="numeric"
                                    pattern="[0-9]*"
                                    name="no_wa" 
                                    value="{{ old('no_wa', $user->no_wa) }}" 
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                    class="w-full px-4 py-3 text-sm text-slate-800 bg-white border @error('no_wa') border-rose-300 ring-2 ring-rose-100 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400 font-mono"
                                    placeholder="08xxxxxxxxxx"
                                >
                            @endif
                            @error('no_wa')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- NIK --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">
                                Nomor Induk Kependudukan (NIK)
                            </label>
                            @if (($user->status_verifikasi_raw ?? '') === 'terverifikasi' && !empty($user->nik) && $user->nik !== '-')
                                <input 
                                    type="number" 
                                    inputmode="numeric"
                                    name="nik" 
                                    maxlength="16"
                                    value="{{ preg_replace('/[^0-9]/', '', $user->nik) }}" 
                                    style="cursor: not-allowed;"
                                    class="w-full px-4 py-3 text-sm text-slate-500 bg-slate-100 border border-slate-200 rounded-xl focus:outline-none font-mono cursor-not-allowed select-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                                    disabled
                                >
                                <p class="text-[11px] text-emerald-700 mt-1 font-medium">
                                    <i class="fa-solid fa-lock text-emerald-600 mr-1"></i>NIK telah divalidasi oleh admin dan dikunci secara sistem. Hanya dapat diubah jika validasi akun dicabut oleh admin.
                                </p>
                            @else
                                <input 
                                    type="number" 
                                    inputmode="numeric"
                                    name="nik" 
                                    value="{{ old('nik', $user->nik && $user->nik !== '-' ? preg_replace('/[^0-9]/', '', $user->nik) : '') }}" 
                                    maxlength="16"
                                    minlength="16"
                                    pattern="[0-9]{16}"
                                    placeholder="16 digit NIK sesuai KTP"
                                    oninput="if(this.value.length > 16) this.value = this.value.slice(0, 16); this.value = this.value.replace(/[^0-9]/g, '');"
                                    onkeydown="return !['e', 'E', '+', '-', '.'].includes(event.key)"
                                    class="w-full px-4 py-3 text-sm text-slate-800 bg-white border @error('nik') border-rose-300 ring-2 ring-rose-100 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all font-mono placeholder:text-slate-400 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                                >
                                <p class="text-[11px] {{ !empty($user->nik) && $user->nik !== '-' ? 'text-blue-600' : 'text-amber-600' }} mt-1">
                                    @if (!empty($user->nik) && $user->nik !== '-')
                                        <i class="fa-solid fa-pen-to-square mr-1"></i>NIK masih dapat diperbarui selama akun belum divalidasi (atau setelah validasi dicabut admin).
                                    @else
                                        <i class="fa-solid fa-triangle-exclamation mr-1"></i>Akun Anda belum memiliki NIK. Masukkan 16 digit NIK untuk sinkronisasi layanan.
                                    @endif
                                </p>
                            @endif
                            @error('nik')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Pekerjaan --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">
                                Pekerjaan / Profesi
                            </label>
                            <input 
                                type="text" 
                                name="pekerjaan" 
                                value="{{ old('pekerjaan', $user->pekerjaan) }}" 
                                class="w-full px-4 py-3 text-sm text-slate-800 bg-white border @error('pekerjaan') border-rose-300 ring-2 ring-rose-100 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                                placeholder="Contoh: Wiraswasta, Pegawai Swasta, ASN"
                            >
                            @error('pekerjaan')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Desa / Kelurahan --}}
                        @php
                            $selectedDesa = old('desa', $user->desa);
                        @endphp
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-2">
                                Kelurahan / Desa
                            </label>
                            <select 
                                name="desa" 
                                class="w-full px-4 py-3 text-sm text-slate-800 bg-white border @error('desa') border-rose-300 ring-2 ring-rose-100 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all"
                            >
                                <option value="Palanro" {{ $selectedDesa == 'Palanro' ? 'selected' : '' }}>Kelurahan Palanro</option>
                                <option value="Mallawa" {{ $selectedDesa == 'Mallawa' ? 'selected' : '' }}>Kelurahan Mallawa</option>
                                <option value="Bojo Baru" {{ $selectedDesa == 'Bojo Baru' ? 'selected' : '' }}>Kelurahan Bojo Baru</option>
                                <option value="Bojo" {{ $selectedDesa == 'Bojo' ? 'selected' : '' }}>Desa Bojo</option>
                                <option value="Cilellang" {{ $selectedDesa == 'Cilellang' ? 'selected' : '' }}>Desa Cilellang</option>
                                <option value="Kupa" {{ $selectedDesa == 'Kupa' ? 'selected' : '' }}>Desa Kupa</option>
                                <option value="Manuba" {{ $selectedDesa == 'Manuba' ? 'selected' : '' }}>Desa Manuba</option>
                                <option value="Nepo" {{ $selectedDesa == 'Nepo' ? 'selected' : '' }}>Desa Nepo</option>
                            </select>
                            @error('desa')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- RT & RW --}}
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-2">
                                    RT
                                </label>
                                <input 
                                    type="text" 
                                    inputmode="numeric"
                                    autocomplete="off"
                                    name="rt" 
                                    maxlength="3"
                                    pattern="[0-9]{1,3}"
                                    value="{{ old('rt', preg_replace('/[^0-9]/', '', (string) $user->rt)) }}" 
                                    placeholder="001" 
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 3);"
                                    onblur="var v = this.value.replace(/[^0-9]/g, '').slice(0, 3); this.value = v !== '' ? v.padStart(3, '0') : '';"
                                    class="w-full px-4 py-3 text-sm text-slate-800 bg-white border @error('rt') border-rose-300 ring-2 ring-rose-100 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all font-mono"
                                >
                                @error('rt')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-2">
                                    RW
                                </label>
                                <input 
                                    type="text" 
                                    inputmode="numeric"
                                    autocomplete="off"
                                    name="rw" 
                                    maxlength="3"
                                    pattern="[0-9]{1,3}"
                                    value="{{ old('rw', preg_replace('/[^0-9]/', '', (string) $user->rw)) }}" 
                                    placeholder="001" 
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 3);"
                                    onblur="var v = this.value.replace(/[^0-9]/g, '').slice(0, 3); this.value = v !== '' ? v.padStart(3, '0') : '';"
                                    class="w-full px-4 py-3 text-sm text-slate-800 bg-white border @error('rw') border-rose-300 ring-2 ring-rose-100 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all font-mono"
                                >
                                @error('rw')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                    </div>

                    {{-- Alamat Lengkap --}}
                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-2">
                            Alamat Lengkap Domisili
                        </label>
                        <textarea 
                            name="alamat" 
                            rows="3" 
                            class="w-full px-4 py-3 text-sm text-slate-800 bg-white border @error('alamat') border-rose-300 ring-2 ring-rose-100 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                            placeholder="Jalan, nomor rumah, lorong, dan rincian domisili saat ini"
                        >{{ old('alamat', $user->alamat) }}</textarea>
                        @error('alamat')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Upload Foto KTP --}}
                    <div id="profile_ktp_section" class="space-y-3"
                         x-data="{
                             ktpPreview: null,
                             existingKtp: '{{ $user->foto_ktp ?? '' }}',
                             deleteKtp: false,
                             ktpName: '',
                             handleKtpChange(e) {
                                 const file = e.target.files[0];
                                 if (!file) return;
                                 this.deleteKtp = false;
                                 this.ktpName = file.name;
                                 const reader = new FileReader();
                                 reader.onload = (ev) => { this.ktpPreview = ev.target.result; };
                                 reader.readAsDataURL(file);
                             },
                             removeKtp() {
                                 this.ktpPreview = null;
                                 this.ktpName = '';
                                 this.deleteKtp = true;
                                 const inp = document.getElementById('foto-ktp-input');
                                 if (inp) inp.value = '';
                             }
                         }">
                        <div class="flex items-center justify-between gap-2">
                            <label class="block text-xs font-semibold text-slate-800">
                                Foto Kartu Tanda Penduduk (KTP)
                            </label>
                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full {{ !empty($user->foto_ktp) ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                {{ !empty($user->foto_ktp) ? 'KTP Terunggah' : 'Belum Diunggah' }}
                            </span>
                        </div>

                        <div class="bg-[#F4F8FD] border @error('foto_ktp') border-rose-300 @else border-blue-200 @enderror border-dashed rounded-2xl p-5 sm:p-6 transition-colors">
                            <div class="flex flex-col sm:flex-row items-center gap-5">
                                {{-- Pratinjau Gambar KTP --}}
                                <div class="w-full sm:w-52 h-32 rounded-xl overflow-hidden bg-white border border-slate-200 flex items-center justify-center shrink-0 shadow-2xs">
                                    <template x-if="ktpPreview">
                                        <img :src="ktpPreview" alt="Pratinjau KTP" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!ktpPreview && !deleteKtp && existingKtp">
                                        <img :src="existingKtp" alt="Foto KTP" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!ktpPreview && (deleteKtp || !existingKtp)">
                                        <div class="flex flex-col items-center justify-center text-slate-400 p-3 text-center">
                                            <i class="fa-regular fa-id-card text-2xl mb-1 text-blue-400"></i>
                                            <span class="text-[11px] font-medium">Belum ada foto KTP</span>
                                        </div>
                                    </template>
                                </div>

                                {{-- Tombol Pilih & Hapus KTP --}}
                                <div class="flex-1 space-y-2.5 text-center sm:text-left min-w-0">
                                    <div class="text-xs font-bold text-slate-900">
                                        Unggah atau perbarui foto KTP Anda
                                    </div>
                                    <p class="text-[11px] text-slate-500 leading-relaxed">
                                        Pastikan seluruh data pada KTP terlihat jelas, tidak buram, dan berformat JPG, PNG, atau WebP (maks. 3MB).
                                    </p>

                                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2.5 pt-1">
                                        <label class="cursor-pointer px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs shadow-xs transition-all inline-flex items-center gap-2">
                                            <i class="fa-solid fa-cloud-arrow-up text-xs"></i>
                                            <span x-text="ktpName ? ktpName : (existingKtp && !deleteKtp ? 'Ganti Foto KTP' : 'Pilih Foto KTP')"></span>
                                            <input
                                                type="file"
                                                id="foto-ktp-input"
                                                name="foto_ktp"
                                                accept="image/jpeg,image/png,image/webp"
                                                class="hidden"
                                                @change="handleKtpChange($event)"
                                            >
                                        </label>
                                        <input type="hidden" name="delete_foto_ktp" :value="deleteKtp ? '1' : '0'">

                                        <button
                                            type="button"
                                            x-show="ktpPreview || (!deleteKtp && existingKtp)"
                                            x-cloak
                                            @click="removeKtp()"
                                            class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 font-semibold text-xs transition-all cursor-pointer"
                                        >
                                            Hapus KTP
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @error('foto_ktp')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Notice Box --}}
                    <div class="p-4 rounded-2xl bg-[#F8FAFD] border border-blue-100 flex items-start gap-3">
                        <i class="fa-solid fa-circle-info text-blue-600 mt-0.5 text-sm"></i>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Pastikan informasi yang disimpan sesuai dokumen identitas Anda. Data ini akan otomatis digunakan saat pengajuan berkas administrasi dan surat pelayanan di Kecamatan Mallusetasi.
                        </p>
                    </div>

                    {{-- Action Button --}}
                    <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                        <div class="text-xs text-slate-400">
                            Terakhir disinkronkan: Hari ini, {{ now()->timezone('Asia/Makassar')->format('H:i') }} WITA
                        </div>
                        <button 
                            type="submit" 
                            class="px-6 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/20 hover:shadow-lg transition-all flex items-center gap-2 cursor-pointer"
                        >
                            <i class="fa-solid fa-floppy-disk text-xs"></i>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>

                </form>

            </div>

            {{-- Card Penghubungan Google Drive --}}
            <div id="profile_google_drive_section" class="bg-white border border-slate-200/90 rounded-3xl p-6 sm:p-10 shadow-xs space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-5">
                    <div class="flex items-start gap-3.5">
                        <div class="w-12 h-12 rounded-2xl {{ !empty($user->google_drive_connected) ? 'bg-emerald-50 border-emerald-200 text-emerald-600' : 'bg-blue-50 border-blue-200 text-blue-600' }} border flex items-center justify-center shrink-0 text-xl">
                            <i class="fa-brands fa-google-drive"></i>
                        </div>
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">
                                    Penyimpanan Google Drive
                                </h3>
                                @if(!empty($user->google_drive_connected))
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold">
                                        <i class="fa-solid fa-circle-check text-[10px]"></i>
                                        <span>Terhubung</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-slate-100 border border-slate-200 text-slate-600 text-[11px] font-bold">
                                        Belum Terhubung
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs sm:text-sm text-slate-500 mt-1 leading-relaxed">
                                Hubungkan akun Google Drive Anda agar setiap surat yang telah disahkan dengan <strong>Tanda Tangan Elektronik (TTE)</strong> oleh Camat otomatis tersimpan ke folder <strong>{{ $driveCreds['folder_name'] ?? 'Surat TTE Kecamatan Mallusetasi' }}</strong> di Google Drive Anda.
                            </p>
                        </div>
                    </div>
                </div>

                @if(!($driveConfigured ?? false))
                    <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 flex items-start gap-3">
                        <i class="fa-solid fa-triangle-exclamation text-amber-600 mt-0.5"></i>
                        <span>Integrasi Google Drive saat ini sedang dinonaktifkan atau belum dikonfigurasi oleh Administrator Kecamatan.</span>
                    </div>
                @elseif(!empty($user->google_drive_connected))
                    <div class="p-4 sm:p-5 rounded-2xl bg-emerald-50/60 border border-emerald-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="text-xs font-bold text-emerald-950 flex items-center gap-2">
                                <i class="fa-solid fa-cloud-arrow-up text-emerald-600"></i>
                                <span>Akun Google Drive Aktif</span>
                            </div>
                            <div class="text-xs text-emerald-800">
                                Terhubung ke: <strong class="font-mono">{{ $user->google_drive_email ?: $user->email }}</strong>
                            </div>
                            <div class="text-[11px] text-emerald-700/90">
                                Dokumen PDF surat TTE yang diterbitkan admin akan langsung dicadangkan otomatis ke Google Drive Anda.
                                @if(($driveSyncedCount ?? 0) > 0)
                                    <span class="font-bold">({{ $driveSyncedCount }} surat sudah tersimpan di Drive)</span>
                                @endif
                            </div>
                            @if(($drivePendingCount ?? 0) > 0)
                                <div class="text-[11px] font-bold text-amber-800 bg-amber-100/80 border border-amber-300/80 rounded-lg px-2.5 py-1 inline-flex items-center gap-1.5 mt-1">
                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                    <span>Terdapat {{ $drivePendingCount }} surat TTE sebelumnya yang belum tersimpan ke Google Drive.</span>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                            <form action="{{ route('account.google-drive.sync') }}" method="POST" class="inline">
                                @csrf
                                <button
                                    type="submit"
                                    class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition-all inline-flex items-center gap-2 cursor-pointer"
                                >
                                    <i class="fa-solid fa-cloud-arrow-up text-[11px]"></i>
                                    <span>{{ ($drivePendingCount ?? 0) > 0 ? 'Sinkronkan Surat (' . $drivePendingCount . ')' : 'Sinkronkan Surat ke Drive' }}</span>
                                </button>
                            </form>
                            <a
                                href="{{ route('account.google-drive.connect') }}"
                                class="px-4 py-2.5 rounded-xl bg-white hover:bg-emerald-100/70 border border-emerald-300 text-emerald-800 font-bold text-xs transition-all inline-flex items-center gap-2"
                            >
                                <i class="fa-solid fa-rotate text-[11px]"></i>
                                <span>Ganti Akun Drive</span>
                            </a>
                            <button
                                type="button"
                                @click="showConfirmModal({
                                    title: 'Putuskan Google Drive?',
                                    message: 'Surat yang sudah tersimpan di Google Drive Anda tetap aman, namun surat TTE berikutnya tidak akan otomatis diunggah lagi sampai Anda menghubungkan ulang.',
                                    confirmText: 'Ya, Putuskan',
                                    confirmType: 'danger',
                                    icon: 'fa-link-slash',
                                    formAction: '{{ route('account.google-drive.disconnect') }}',
                                    formMethod: 'POST'
                                })"
                                class="px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-xs transition-all inline-flex items-center gap-2 cursor-pointer"
                            >
                                <i class="fa-solid fa-link-slash text-[11px]"></i>
                                <span>Putuskan</span>
                            </button>
                        </div>
                    </div>
                @else
                    <div class="p-4 sm:p-5 rounded-2xl bg-[#F8FAFD] border border-blue-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="text-xs font-bold text-slate-900">Aktifkan Pencadangan Otomatis Surat TTE</div>
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                Portal hanya meminta izin akses folder khusus file aplikasi (<code>drive.file</code>) dan tidak membaca file pribadi Anda lainnya di Google Drive.
                            </p>
                            @if(($drivePendingCount ?? 0) > 0)
                                <div class="text-[11px] font-bold text-blue-700 bg-blue-50 border border-blue-200 rounded-lg px-2.5 py-1 inline-flex items-center gap-1.5 mt-1">
                                    <i class="fa-solid fa-file-pdf"></i>
                                    <span>{{ $drivePendingCount }} surat TTE Anda yang sudah terbit siap langsung disinkronkan setelah terhubung.</span>
                                </div>
                            @endif
                        </div>
                        <a
                            href="{{ route('account.google-drive.connect') }}"
                            class="px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 transition-all inline-flex items-center justify-center gap-2 shrink-0"
                        >
                            <i class="fa-brands fa-google-drive text-sm"></i>
                            <span>Hubungkan Google Drive</span>
                        </a>
                    </div>
                @endif
            </div>
        </div>

    </div>

</div>

@include('partials.photo-cropper-modal')
@endsection
