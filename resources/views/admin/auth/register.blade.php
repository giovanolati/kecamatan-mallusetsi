@extends('layouts.auth')

@section('title', 'Buat Akun Masyarakat')
@section('container_width', 'max-w-[560px]')

@section('content')
    <!-- Header Kicker & Judul -->
    <div class="mb-7" data-aos="fade-down" data-aos-duration="600">
        <div class="text-[11px] font-bold text-blue-600 uppercase tracking-widest mb-2">
            AKUN LAYANAN MASYARAKAT
        </div>
        <h2 class="text-3xl sm:text-[34px] font-extrabold text-slate-900 tracking-tight leading-tight">
            Buat akun masyarakat
        </h2>
        <p class="text-slate-500 text-sm mt-2 leading-relaxed">
            Daftarkan identitas untuk menggunakan layanan digital kecamatan.
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
            <div class="flex items-center gap-2 font-bold mb-1">
                <i class="fa-solid fa-circle-exclamation text-rose-600"></i> Pendaftaran Belum Lengkap:
            </div>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Register -->
    <form action="{{ route('register.submit') }}" method="POST" enctype="multipart/form-data" class="space-y-4" data-aos="fade-up" data-aos-duration="700" data-aos-delay="100">
        @csrf

        <!-- Row 1: Nama Lengkap & Username -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="nama" class="block text-xs font-semibold text-slate-800 mb-1.5">
                    Nama Lengkap <span class="text-rose-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="nama" 
                    id="nama" 
                    required 
                    value="{{ old('nama') }}"
                    placeholder="Nama sesuai KTP" 
                    class="w-full px-4 py-3 text-sm text-slate-800 bg-white border border-blue-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400 @error('nama') border-rose-400 @enderror"
                >
                @error('nama')
                    <p class="text-[11px] font-semibold text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="username" class="block text-xs font-semibold text-slate-800 mb-1.5">
                    Username <span class="text-[11px] font-normal text-slate-400">(Opsional)</span>
                </label>
                <input 
                    type="text" 
                    name="username" 
                    id="username" 
                    value="{{ old('username') }}"
                    placeholder="Otomatis jika dikosongkan" 
                    oninput="this.value = this.value.replace(/[^a-zA-Z0-9._-]/g, '');"
                    class="w-full px-4 py-3 text-sm text-slate-800 bg-white border border-blue-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400 @error('username') border-rose-400 @enderror"
                >
                @error('username')
                    <p class="text-[11px] font-semibold text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Row 2: Email & Nomor HP -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="alamat_email" class="block text-xs font-semibold text-slate-800 mb-1.5">
                    Email <span class="text-rose-500">*</span>
                </label>
                <input 
                    type="email" 
                    name="alamat_email" 
                    id="alamat_email" 
                    required 
                    value="{{ old('alamat_email') }}"
                    placeholder="nama@email.com" 
                    class="w-full px-4 py-3 text-sm text-slate-800 bg-white border border-blue-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400 @error('alamat_email') border-rose-400 @enderror"
                >
                @error('alamat_email')
                    <p class="text-[11px] font-semibold text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="no_wa" class="block text-xs font-semibold text-slate-800 mb-1.5">
                    Nomor HP <span class="text-rose-500">*</span>
                </label>
                <input 
                    type="text" 
                    inputmode="numeric"
                    pattern="[0-9]{10,15}"
                    maxlength="15"
                    name="no_wa" 
                    id="no_wa" 
                    required 
                    value="{{ old('no_wa') }}"
                    placeholder="08xxxxxxxxxx" 
                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 15);"
                    class="w-full px-4 py-3 text-sm text-slate-800 bg-white border border-blue-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400 @error('no_wa') border-rose-400 @enderror"
                >
                @error('no_wa')
                    <p class="text-[11px] font-semibold text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Row 3: NIK / Nomor KTP & Desa/Kelurahan -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="nik" class="block text-xs font-semibold text-slate-800 mb-1.5">
                    NIK / Nomor KTP <span class="text-rose-500">*</span>
                </label>
                <input 
                    type="number" 
                    inputmode="numeric"
                    name="nik" 
                    id="nik" 
                    maxlength="16"
                    minlength="16"
                    pattern="[0-9]{16}"
                    required 
                    value="{{ old('nik') }}"
                    placeholder="16 digit NIK" 
                    oninput="if(this.value.length > 16) this.value = this.value.slice(0, 16); this.value = this.value.replace(/[^0-9]/g, '');"
                    onkeydown="return !['e', 'E', '+', '-', '.'].includes(event.key)"
                    class="w-full px-4 py-3 text-sm text-slate-800 bg-white border border-blue-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none @error('nik') border-rose-400 @enderror"
                >
            </div>
            <div>
                <label for="desa_kelurahan" class="block text-xs font-semibold text-slate-800 mb-1.5">
                    Desa / Kelurahan <span class="text-rose-500">*</span>
                </label>
                <select 
                    name="desa_kelurahan" 
                    id="desa_kelurahan" 
                    required 
                    class="w-full px-4 py-3 text-sm text-slate-800 bg-white border border-blue-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all @error('desa_kelurahan') border-rose-400 @enderror"
                >
                    <option value="">Pilih Desa / Kelurahan</option>
                    @foreach(['Mallawa', 'Palanro', 'Bojo Baru', 'Cilellang', 'Nepo', 'Bojo', 'Kupa', 'Manuba'] as $wilayah)
                        <option value="{{ $wilayah }}" {{ old('desa_kelurahan') == $wilayah ? 'selected' : '' }}>
                            {{ in_array($wilayah, ['Bojo', 'Kupa', 'Manuba']) ? 'Desa' : 'Kelurahan' }} {{ $wilayah }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Row 4: Alamat sesuai KTP -->
        <div>
            <label for="alamat" class="block text-xs font-semibold text-slate-800 mb-1.5">
                Alamat Domisili Sesuai KTP <span class="text-rose-500">*</span>
            </label>
            <input 
                type="text" 
                name="alamat" 
                id="alamat" 
                required 
                value="{{ old('alamat') }}"
                placeholder="Contoh: Jl. Poros Parepare, RT 01 / RW 02, Dusun Labuange" 
                class="w-full px-4 py-3 text-sm text-slate-800 bg-white border border-blue-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400 @error('alamat') border-rose-400 @enderror"
            >
        </div>

        <!-- Row 5: Kata Sandi & Konfirmasi Kata Sandi -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4" x-data="{ showPass1: false, showPass2: false }">
            <div>
                <label for="password" class="block text-xs font-semibold text-slate-800 mb-1.5">
                    Kata Sandi <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <input 
                        :type="showPass1 ? 'text' : 'password'" 
                        name="password" 
                        id="password" 
                        required 
                        placeholder="Minimal 8 karakter" 
                        class="w-full pl-4 pr-11 py-3 text-sm text-slate-800 bg-white border border-blue-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400 @error('password') border-rose-400 @enderror"
                    >
                    <button 
                        type="button" 
                        @click="showPass1 = !showPass1" 
                        tabindex="-1"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600"
                    >
                        <i class="fa-regular text-sm" :class="showPass1 ? 'fa-eye-slash' : 'fa-eye'"></i>
                    </button>
                </div>
            </div>
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-slate-800 mb-1.5">
                    Konfirmasi Kata Sandi <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <input 
                        :type="showPass2 ? 'text' : 'password'" 
                        name="password_confirmation" 
                        id="password_confirmation" 
                        required 
                        placeholder="Ulangi kata sandi" 
                        class="w-full pl-4 pr-11 py-3 text-sm text-slate-800 bg-white border border-blue-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all placeholder:text-slate-400"
                    >
                    <button 
                        type="button" 
                        @click="showPass2 = !showPass2" 
                        tabindex="-1"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600"
                    >
                        <i class="fa-regular text-sm" :class="showPass2 ? 'fa-eye-slash' : 'fa-eye'"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Row 6: Foto KTP (Upload Box dengan Preview & Auto-Kompresi) -->
        <div
            x-data="{
                fileName: '',
                fileSize: '',
                previewUrl: '',
                clientError: '',
                formatSize(bytes) {
                    if (!bytes) return '';
                    if (bytes < 1024 * 1024) return Math.round(bytes / 1024) + ' KB';
                    return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
                },
                async handlePhotoChange(event) {
                    const input = event.target;
                    const file = input.files && input.files[0];
                    this.clientError = '';
                    if (!file) {
                        this.clearPhoto();
                        return;
                    }
                    if (!file.type || !file.type.startsWith('image/')) {
                        this.clientError = 'Berkas harus berupa gambar (JPG, PNG, atau WEBP).';
                        this.clearPhoto(false);
                        return;
                    }

                    let finalFile = file;
                    if (file.size > 1500 * 1024 && typeof DataTransfer !== 'undefined') {
                        try {
                            finalFile = await this.compressImage(file, 1600, 0.85);
                            const dt = new DataTransfer();
                            dt.items.add(finalFile);
                            input.files = dt.files;
                        } catch (e) {
                            finalFile = file;
                        }
                    }

                    if (finalFile.size > 5120 * 1024) {
                        this.clientError = 'Ukuran foto KTP masih melebihi 5MB. Silakan pilih foto yang lebih kecil.';
                        this.clearPhoto(false);
                        return;
                    }

                    if (this.previewUrl) URL.revokeObjectURL(this.previewUrl);
                    this.fileName = finalFile.name;
                    this.fileSize = this.formatSize(finalFile.size);
                    this.previewUrl = URL.createObjectURL(finalFile);
                },
                compressImage(file, maxWidth, quality) {
                    return new Promise((resolve, reject) => {
                        const img = new Image();
                        const objUrl = URL.createObjectURL(file);
                        img.onload = () => {
                            URL.revokeObjectURL(objUrl);
                            let w = img.width;
                            let h = img.height;
                            if (w > maxWidth) {
                                h = Math.round((h * maxWidth) / w);
                                w = maxWidth;
                            }
                            const canvas = document.createElement('canvas');
                            canvas.width = w;
                            canvas.height = h;
                            const ctx = canvas.getContext('2d');
                            ctx.drawImage(img, 0, 0, w, h);
                            canvas.toBlob((blob) => {
                                if (!blob) return reject(new Error('Compress failed'));
                                const baseName = (file.name || 'ktp').replace(/\.[^.]+$/, '');
                                resolve(new File([blob], baseName + '.jpg', { type: 'image/jpeg', lastModified: Date.now() }));
                            }, 'image/jpeg', quality);
                        };
                        img.onerror = () => {
                            URL.revokeObjectURL(objUrl);
                            reject(new Error('Image load failed'));
                        };
                        img.src = objUrl;
                    });
                },
                clearPhoto(resetError = true) {
                    if (this.previewUrl) URL.revokeObjectURL(this.previewUrl);
                    this.fileName = '';
                    this.fileSize = '';
                    this.previewUrl = '';
                    if (resetError) this.clientError = '';
                    if (this.$refs.fotoInput) this.$refs.fotoInput.value = '';
                }
            }"
        >
            <label for="foto_ktp" class="block text-xs font-semibold text-slate-800 mb-1.5">
                Foto KTP
            </label>
            <div class="relative border border-blue-200 bg-[#F4F8FD] hover:bg-[#EEF4FB] rounded-2xl p-4 sm:p-5 transition-colors border-dashed @error('foto_ktp') border-rose-400 bg-rose-50/40 @enderror">
                <input
                    x-ref="fotoInput"
                    type="file"
                    name="foto_ktp"
                    id="foto_ktp"
                    accept="image/jpeg,image/png,image/jpg,image/webp"
                    class="sr-only"
                    @change="handlePhotoChange($event)"
                >

                <label x-show="!previewUrl" for="foto_ktp" class="flex flex-col items-center justify-center text-center cursor-pointer py-1">
                    <div class="text-blue-600 font-bold text-sm tracking-normal flex items-center gap-1.5">
                        <i class="fa-solid fa-cloud-arrow-up text-blue-500"></i>
                        <span>Pilih berkas foto KTP</span>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1">
                        Format JPG, PNG, atau WEBP (maks 5MB). Foto besar otomatis dikompresi.
                    </p>
                </label>

                <div x-show="previewUrl" x-cloak class="flex flex-col sm:flex-row items-center gap-3.5">
                    <img :src="previewUrl" alt="Pratinjau Foto KTP" class="w-full sm:w-32 h-24 object-cover rounded-xl border border-blue-200 bg-white shadow-xs shrink-0">
                    <div class="min-w-0 flex-1 text-center sm:text-left">
                        <div class="text-xs font-bold text-slate-800 truncate" x-text="fileName"></div>
                        <div class="text-[11px] text-emerald-600 font-semibold mt-0.5">
                            <i class="fa-solid fa-circle-check mr-1"></i>Siap diunggah (<span x-text="fileSize"></span>)
                        </div>
                        <div class="mt-2 flex items-center justify-center sm:justify-start gap-2">
                            <label for="foto_ktp" class="px-3 py-1 rounded-lg bg-white hover:bg-blue-50 text-blue-700 border border-blue-200 text-[11px] font-bold cursor-pointer transition-colors">
                                Ganti Foto
                            </label>
                            <button type="button" @click="clearPhoto()" class="px-3 py-1 rounded-lg bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 text-[11px] font-bold cursor-pointer transition-colors">
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <p x-show="clientError" x-cloak x-text="clientError" class="mt-1.5 text-xs font-semibold text-rose-600"></p>
            @error('foto_ktp')
                <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Row 7: Checkbox Persetujuan -->
        <div class="pt-1">
            <label class="flex items-start gap-2.5 cursor-pointer text-slate-600 text-xs sm:text-sm select-none leading-relaxed">
                <input 
                    type="checkbox" 
                    name="terms" 
                    required
                    class="w-4 h-4 mt-0.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                >
                <span>Saya menyetujui ketentuan layanan dan pengolahan data pribadi.</span>
            </label>
        </div>

        @include('partials.turnstile')

        <!-- Tombol Submit: Daftar Akun -->
        <button 
            type="submit" 
            class="w-full mt-3 py-3.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold text-sm shadow-md shadow-blue-500/20 hover:shadow-lg hover:shadow-blue-500/30 transition-all flex items-center justify-center gap-2"
        >
            <span>Daftar Akun</span>
        </button>
    </form>

    <!-- Pembatas (Divider): ATAU DAFTAR DENGAN -->
    <div class="relative my-6" data-aos="fade-up" data-aos-delay="200">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-slate-200"></div>
        </div>
        <div class="relative flex justify-center text-[11px] uppercase">
            <span class="bg-white px-4 text-slate-400 font-bold tracking-wider">
                ATAU DAFTAR DENGAN
            </span>
        </div>
    </div>

    <!-- Tombol Google Sign Up -->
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
        <span>Daftar dengan Google</span>
    </a>

    <!-- Link Login: Sudah memiliki akun? Masuk sekarang -->
    <div class="text-center text-sm text-slate-500 mt-6">
        Sudah memiliki akun? 
        <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-700 hover:underline ml-1">
            Masuk sekarang
        </a>
    </div>

    <!-- Footer Kebijakan & Privasi -->
    <p class="text-xs text-slate-400 text-center mt-6 leading-relaxed">
        Data identitas digunakan untuk verifikasi akun dan dilindungi sesuai kebijakan privasi.
    </p>
@endsection
