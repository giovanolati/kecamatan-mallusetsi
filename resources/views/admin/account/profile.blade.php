@extends('layouts.admin')

@section('title', 'Profil Administrator')
@section('page_title', 'Profil Admin')
@section('page_subtitle', 'Kelola informasi profil akun dan pengaturan keamanan administrator')

@section('content')
<div class="space-y-8" x-data="{
    activeTab: 'profile',
    photoPreview: null,
    deletePhoto: false,
    showCurrentPass: false,
    showNewPass: false,
    showConfirmPass: false,
    fileChosen(event) {
        const input = event.target;
        const file = input.files && input.files[0];
        if (!file) return;
        if (typeof window.openPhotoCropper === 'function') {
            window.openPhotoCropper(input, (croppedUrl) => {
                this.photoPreview = croppedUrl;
                this.deletePhoto = false;
            }, 1, 'Potong (Crop) Foto Profil Admin');
        } else {
            let reader = new FileReader();
            reader.onload = e => { this.photoPreview = e.target.result; this.deletePhoto = false; };
            reader.readAsDataURL(file);
        }
    },
    removePhoto() {
        this.photoPreview = null;
        this.deletePhoto = true;
        let input = document.getElementById('admin_avatar_input');
        if (input) input.value = '';
    }
}">

    @php
        $avatarUrl = $admin->avatar;
        if ($avatarUrl && !str_starts_with($avatarUrl, 'http') && !str_starts_with($avatarUrl, '/')) {
            $avatarUrl = asset('storage/' . $avatarUrl);
        } elseif ($avatarUrl && str_starts_with($avatarUrl, '/')) {
            $avatarUrl = asset(ltrim($avatarUrl, '/'));
        }
        $displayName = $admin->nama ?: ($admin->name ?: 'Administrator');
        $displayEmail = $admin->email ?: ($admin->alamat_email ?: 'admin@mallusetasi.go.id');
    @endphp

    <!-- ============================================================ -->
    <!-- 1. HEADER PROFILE HERO BANNER                                -->
    <!-- ============================================================ -->
    <div class="relative overflow-hidden rounded-[32px] bg-gradient-to-r from-[#0B1727] via-[#0D2342] to-[#12305B] text-white p-6 sm:p-8 shadow-xl border border-slate-700/40" data-aos="fade-down" data-aos-duration="700">
        <div class="absolute -right-10 -bottom-10 w-72 h-72 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-10 -top-10 w-72 h-72 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col sm:flex-row items-center sm:items-start gap-6">
            <!-- Avatar Bulat -->
            <div class="relative group">
                <template x-if="photoPreview">
                    <img :src="photoPreview" alt="Preview Foto" class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl object-cover ring-4 ring-white/20 shadow-2xl">
                </template>
                <template x-if="!photoPreview && !deletePhoto">
                    @if($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="{{ $displayName }}" class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl object-cover ring-4 ring-white/20 shadow-2xl">
                    @else
                        <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl bg-blue-600/60 ring-4 ring-white/20 shadow-2xl flex items-center justify-center text-white text-3xl font-black">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                    @endif
                </template>
                <template x-if="!photoPreview && deletePhoto">
                    <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl bg-slate-700 ring-4 ring-white/20 shadow-2xl flex items-center justify-center text-white text-3xl font-black">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                </template>
                
                <span class="absolute -bottom-1 -right-1 w-6 h-6 rounded-full bg-emerald-500 border-2 border-[#0B1727] flex items-center justify-center text-[10px] text-white font-bold" title="Status Aktif">
                    <i class="fa-solid fa-check"></i>
                </span>
            </div>

            <!-- Identitas Singkat -->
            <div class="flex-1 text-center sm:text-left space-y-2">
                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2.5">
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">{{ $displayName }}</h1>
                    <span class="px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider bg-blue-500/20 text-blue-300 border border-blue-400/30">
                        <i class="fa-solid fa-shield-halved mr-1"></i> Administrator Utama
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-300 flex items-center justify-center sm:justify-start gap-2">
                    <i class="fa-regular fa-envelope text-blue-400"></i>
                    <span>{{ $displayEmail }}</span>
                    @if($admin->no_wa)
                        <span class="text-slate-500">/</span>
                        <i class="fa-brands fa-whatsapp text-emerald-400"></i>
                        <span>{{ $admin->no_wa }}</span>
                    @endif
                </p>
                <div class="pt-2 flex flex-wrap items-center justify-center sm:justify-start gap-4 text-[11px] text-slate-400">
                    <span class="flex items-center gap-1.5">
                        <i class="fa-regular fa-calendar-check text-slate-400"></i>
                        Terdaftar: {{ $admin->created_at ? $admin->created_at->translatedFormat('d F Y') : '-' }}
                    </span>
                    <span class="flex items-center gap-1.5">
                        <i class="fa-solid fa-circle-check text-emerald-400"></i>
                        Hak Akses: Penuh (Admin Panel)
                    </span>
                </div>
            </div>

            <!-- Tab Switcher Header -->
            <div class="flex items-center bg-white/10 backdrop-blur-md p-1.5 rounded-2xl border border-white/10 shrink-0">
                <button 
                    type="button" 
                    @click="activeTab = 'profile'" 
                    :class="activeTab === 'profile' ? 'bg-white text-slate-900 shadow-md' : 'text-slate-300 hover:text-white'"
                    class="px-4 py-2 rounded-xl text-xs font-extrabold transition-all flex items-center gap-2"
                >
                    <i class="fa-solid fa-user-pen"></i>
                    <span>Edit Profil</span>
                </button>
                <button 
                    type="button" 
                    @click="activeTab = 'security'" 
                    :class="activeTab === 'security' ? 'bg-white text-slate-900 shadow-md' : 'text-slate-300 hover:text-white'"
                    class="px-4 py-2 rounded-xl text-xs font-extrabold transition-all flex items-center gap-2"
                >
                    <i class="fa-solid fa-key"></i>
                    <span>Kata Sandi</span>
                </button>
                <button 
                    type="button" 
                    @click="activeTab = 'activity'" 
                    :class="activeTab === 'activity' ? 'bg-white text-slate-900 shadow-md' : 'text-slate-300 hover:text-white'"
                    class="px-4 py-2 rounded-xl text-xs font-extrabold transition-all flex items-center gap-2"
                >
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>Log Aktivitas</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- 2. MAIN CONTENT GRID (LEFT OVERVIEW + RIGHT FORMS)          -->
    <!-- ============================================================ -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <!-- ======================= LEFT SIDEBAR ======================= -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- Ringkasan Akun Card -->
            <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 shadow-xs space-y-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <h3 class="font-extrabold text-slate-900 text-sm flex items-center gap-2">
                        <i class="fa-solid fa-id-card text-blue-600"></i>
                        <span>Informasi Akun</span>
                    </h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Aktif
                    </span>
                </div>

                <div class="space-y-4 text-xs">
                    <div class="flex items-start justify-between py-2 border-b border-slate-50">
                        <span class="text-slate-400 font-semibold">ID Pengguna</span>
                        <span class="font-mono text-slate-700 font-bold truncate max-w-[170px]" title="{{ $admin->id_user }}">
                            {{ Str::limit($admin->id_user, 18) }}
                        </span>
                    </div>

                    <div class="flex items-start justify-between py-2 border-b border-slate-50">
                        <span class="text-slate-400 font-semibold">Nama Lengkap</span>
                        <span class="text-slate-900 font-extrabold text-right">{{ $displayName }}</span>
                    </div>

                    <div class="flex items-start justify-between py-2 border-b border-slate-50">
                        <span class="text-slate-400 font-semibold">Username</span>
                        <span class="text-slate-700 font-bold text-right">{{ $admin->name ?: '-' }}</span>
                    </div>

                    <div class="flex items-start justify-between py-2 border-b border-slate-50">
                        <span class="text-slate-400 font-semibold">Email</span>
                        <span class="text-slate-700 font-bold text-right truncate max-w-[170px]" title="{{ $displayEmail }}">
                            {{ $displayEmail }}
                        </span>
                    </div>

                    <div class="flex items-start justify-between py-2 border-b border-slate-50">
                        <span class="text-slate-400 font-semibold">WhatsApp</span>
                        <span class="text-slate-700 font-bold text-right">{{ $admin->no_wa ?: 'Belum diisi' }}</span>
                    </div>

                    <div class="flex items-start justify-between py-2 border-b border-slate-50">
                        <span class="text-slate-400 font-semibold">Hak Akses</span>
                        <span class="text-blue-700 font-extrabold text-right">Administrator</span>
                    </div>

                    <div class="flex items-start justify-between py-2">
                        <span class="text-slate-400 font-semibold">Diperbarui</span>
                        <span class="text-slate-600 font-semibold text-right">{{ $admin->updated_at ? $admin->updated_at->diffForHumans() : '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- Kebijakan Keamanan & Pembatasan Akses -->
            <div class="bg-gradient-to-br from-amber-500/10 via-amber-500/5 to-transparent border border-amber-500/20 rounded-[32px] p-6 shadow-xs space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-amber-500/20 text-amber-700 flex items-center justify-center shrink-0 font-extrabold text-base">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <h4 class="font-extrabold text-slate-900 text-xs sm:text-sm">Pembatasan Sesi Admin</h4>
                        <p class="text-[11px] text-slate-500">Kebijakan Keamanan Terpadu</p>
                    </div>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Akun Administrator dikhususkan untuk pengelolaan sistem pada <strong>Panel Admin</strong>. Demi keamanan dan pemisahan wewenang, admin dibatasi untuk membuka website publik kecamatan.
                </p>
                <div class="pt-2 border-t border-amber-200/60 flex items-center gap-2 text-[11px] font-bold text-amber-800">
                    <i class="fa-solid fa-lock text-xs"></i>
                    <span>Terenkripsi Bcrypt &amp; JWT Protected</span>
                </div>
            </div>

        </div>

        <!-- ======================= RIGHT MAIN CONTENT ======================= -->
        <div class="lg:col-span-8">

            <!-- ------------------------------------------------------------- -->
            <!-- TAB 1: FORM EDIT INFORMASI PROFIL                             -->
            <!-- ------------------------------------------------------------- -->
            <div x-show="activeTab === 'profile'" x-cloak class="space-y-6">
                <form action="{{ route('admin.account.profile.update') }}" method="POST" enctype="multipart/form-data" class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-6">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="delete_avatar" :value="deletePhoto ? '1' : '0'">

                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <div>
                            <h3 class="font-extrabold text-slate-900 text-base">Data Informasi Administrator</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Perbarui nama, kontak, dan foto avatar administrator Anda</p>
                        </div>
                        <span class="w-9 h-9 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-sm font-extrabold">
                            <i class="fa-solid fa-user-pen"></i>
                        </span>
                    </div>

                    <!-- Upload Foto Avatar -->
                    <div class="space-y-3">
                        <label class="block text-xs font-extrabold text-slate-700">Foto Profil / Avatar</label>
                        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-5 p-4 rounded-2xl bg-slate-50/80 border border-slate-200/60">
                            <!-- Preview Foto Mini -->
                            <div class="relative shrink-0">
                                <template x-if="photoPreview">
                                    <img :src="photoPreview" alt="Pratinjau Foto" class="w-20 h-20 rounded-2xl object-cover ring-2 ring-blue-500 shadow-md">
                                </template>
                                <template x-if="!photoPreview && !deletePhoto">
                                    @if($avatarUrl)
                                        <img src="{{ $avatarUrl }}" alt="{{ $displayName }}" class="w-20 h-20 rounded-2xl object-cover ring-2 ring-slate-200 shadow-md">
                                    @else
                                        <div class="w-20 h-20 rounded-2xl bg-blue-600 text-white flex items-center justify-center text-2xl font-black">
                                            <i class="fa-solid fa-user-shield"></i>
                                        </div>
                                    @endif
                                </template>
                                <template x-if="!photoPreview && deletePhoto">
                                    <div class="w-20 h-20 rounded-2xl bg-slate-200 text-slate-400 flex items-center justify-center text-2xl font-black">
                                        <i class="fa-solid fa-user-slash"></i>
                                    </div>
                                </template>
                            </div>

                            <!-- Tombol Upload & Petunjuk -->
                            <div class="flex-1 space-y-2 text-center sm:text-left">
                                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2.5">
                                    <label for="admin_avatar_input" class="cursor-pointer px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs transition-colors shadow-xs inline-flex items-center gap-2">
                                        <i class="fa-solid fa-camera"></i>
                                        <span>Pilih Foto Baru</span>
                                    </label>
                                    <input 
                                        type="file" 
                                        id="admin_avatar_input" 
                                        name="avatar" 
                                        accept="image/jpeg,image/png,image/jpg,image/webp" 
                                        class="hidden" 
                                        @change="fileChosen($event)"
                                    >
                                    <button 
                                        type="button" 
                                        @click="removePhoto()" 
                                        class="px-3.5 py-2 rounded-xl border border-rose-200 bg-rose-50/80 hover:bg-rose-100 text-rose-600 font-extrabold text-xs transition-colors inline-flex items-center gap-1.5"
                                    >
                                        <i class="fa-solid fa-trash-can text-xs"></i>
                                        <span>Hapus Foto</span>
                                    </button>
                                </div>
                                <p class="text-[11px] text-slate-400 leading-relaxed">
                                    Format: JPG, PNG, atau WebP. Ukuran berkas maksimal 2MB. Resolusi persegi disarankan (misal 500x500 px).
                                </p>
                            </div>
                        </div>
                        @error('avatar')
                            <p class="text-xs text-rose-600 font-bold mt-1 flex items-center gap-1.5">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <!-- Input Grid Data Administrator -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Nama Lengkap -->
                        <div class="space-y-1.5 sm:col-span-2">
                            <label for="nama" class="block text-xs font-extrabold text-slate-700">
                                Nama Lengkap Administrator <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input 
                                    type="text" 
                                    id="nama" 
                                    name="nama" 
                                    value="{{ old('nama', $admin->nama ?: $admin->name) }}" 
                                    required 
                                    class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-xs text-slate-800 font-bold transition-all outline-none"
                                    placeholder="Contoh: Admin Kecamatan Mallusetasi"
                                >
                            </div>
                            @error('nama')
                                <p class="text-xs text-rose-600 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Username Akun -->
                        <div class="space-y-1.5">
                            <label for="username" class="block text-xs font-extrabold text-slate-700">
                                Nama Pengguna (Username)
                            </label>
                            <input 
                                type="text" 
                                id="username" 
                                name="username" 
                                value="{{ old('username', $admin->name) }}" 
                                class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-xs text-slate-800 font-bold transition-all outline-none"
                                placeholder="Contoh: admin_mallusetasi"
                            >
                            @error('username')
                                <p class="text-xs text-rose-600 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nomor WhatsApp -->
                        <div class="space-y-1.5">
                            <label for="no_wa" class="block text-xs font-extrabold text-slate-700">
                                Nomor WhatsApp / Kontak
                            </label>
                            <div class="relative">
                                <input 
                                    type="text" 
                                    inputmode="numeric"
                                    pattern="[0-9]*"
                                    id="no_wa" 
                                    name="no_wa" 
                                    value="{{ old('no_wa', $admin->no_wa) }}" 
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                    class="w-full pl-9 pr-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-xs text-slate-800 font-bold transition-all outline-none font-mono"
                                    placeholder="081234567890"
                                >
                                <i class="fa-brands fa-whatsapp text-slate-400 absolute left-3.5 top-3 text-xs"></i>
                            </div>
                            @error('no_wa')
                                <p class="text-xs text-rose-600 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Alamat Email -->
                        <div class="space-y-1.5 sm:col-span-2">
                            <label for="email" class="block text-xs font-extrabold text-slate-700">
                                Alamat Email Resmi <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    value="{{ old('email', $admin->email ?: $admin->alamat_email) }}" 
                                    required 
                                    class="w-full pl-9 pr-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-xs text-slate-800 font-bold transition-all outline-none"
                                    placeholder="admin@mallusetasi.go.id"
                                >
                                <i class="fa-regular fa-envelope text-slate-400 absolute left-3.5 top-3 text-xs"></i>
                            </div>
                            @error('email')
                                <p class="text-xs text-rose-600 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Tombol Aksi Simpan Profil -->
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button 
                            type="submit" 
                            class="px-6 py-2.5 rounded-2xl bg-blue-600 hover:bg-blue-700 active:scale-95 text-white font-extrabold text-xs transition-all shadow-md shadow-blue-500/20 flex items-center gap-2"
                        >
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Simpan Perubahan Profil</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- ------------------------------------------------------------- -->
            <!-- TAB 2: FORM GANTI KATA SANDI                                  -->
            <!-- ------------------------------------------------------------- -->
            <div x-show="activeTab === 'security'" x-cloak class="space-y-6">
                <form action="{{ route('admin.account.profile.password') }}" method="POST" class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <div>
                            <h3 class="font-extrabold text-slate-900 text-base">Pengaturan Kata Sandi</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Perbarui kata sandi akun administrator Anda untuk menjaga keamanan sistem</p>
                        </div>
                        <span class="w-9 h-9 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-sm font-extrabold">
                            <i class="fa-solid fa-key"></i>
                        </span>
                    </div>

                    <div class="space-y-5">
                        <!-- Kata Sandi Saat Ini -->
                        <div class="space-y-1.5">
                            <label for="current_password" class="block text-xs font-extrabold text-slate-700">
                                Kata Sandi Saat Ini <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input 
                                    :type="showCurrentPass ? 'text' : 'password'" 
                                    id="current_password" 
                                    name="current_password" 
                                    required 
                                    class="w-full pl-4 pr-11 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-xs text-slate-800 font-bold transition-all outline-none"
                                    placeholder="Masukkan kata sandi administrator saat ini"
                                >
                                <button 
                                    type="button" 
                                    @click="showCurrentPass = !showCurrentPass" 
                                    class="absolute right-3.5 top-2.5 text-slate-400 hover:text-slate-600 transition-colors"
                                >
                                    <i :class="showCurrentPass ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye'" class="text-xs"></i>
                                </button>
                            </div>
                            @error('current_password')
                                <p class="text-xs text-rose-600 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kata Sandi Baru -->
                        <div class="space-y-1.5">
                            <label for="password" class="block text-xs font-extrabold text-slate-700">
                                Kata Sandi Baru <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input 
                                    :type="showNewPass ? 'text' : 'password'" 
                                    id="password" 
                                    name="password" 
                                    required 
                                    class="w-full pl-4 pr-11 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-xs text-slate-800 font-bold transition-all outline-none"
                                    placeholder="Minimal 8 karakter kombinasi huruf dan angka"
                                >
                                <button 
                                    type="button" 
                                    @click="showNewPass = !showNewPass" 
                                    class="absolute right-3.5 top-2.5 text-slate-400 hover:text-slate-600 transition-colors"
                                >
                                    <i :class="showNewPass ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye'" class="text-xs"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="text-xs text-rose-600 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Konfirmasi Kata Sandi Baru -->
                        <div class="space-y-1.5">
                            <label for="password_confirmation" class="block text-xs font-extrabold text-slate-700">
                                Konfirmasi Kata Sandi Baru <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input 
                                    :type="showConfirmPass ? 'text' : 'password'" 
                                    id="password_confirmation" 
                                    name="password_confirmation" 
                                    required 
                                    class="w-full pl-4 pr-11 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-xs text-slate-800 font-bold transition-all outline-none"
                                    placeholder="Ulangi kata sandi baru"
                                >
                                <button 
                                    type="button" 
                                    @click="showConfirmPass = !showConfirmPass" 
                                    class="absolute right-3.5 top-2.5 text-slate-400 hover:text-slate-600 transition-colors"
                                >
                                    <i :class="showConfirmPass ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye'" class="text-xs"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Indikator Syarat Sandi -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/60 text-slate-600 text-xs space-y-1.5">
                            <p class="font-extrabold text-slate-800">Ketentuan Keamanan Sandi:</p>
                            <ul class="list-disc list-inside space-y-1 text-slate-500 text-[11px]">
                                <li>Panjang minimal 8 karakter.</li>
                                <li>Disarankan mengombinasikan huruf kapital, huruf kecil, dan angka.</li>
                                <li>Hindari menggunakan kata sandi yang mudah ditebak atau tanggal lahir.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Tombol Aksi Update Password -->
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button 
                            type="submit" 
                            class="px-6 py-2.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white font-extrabold text-xs transition-all shadow-md shadow-emerald-500/20 flex items-center gap-2"
                        >
                            <i class="fa-solid fa-shield-check"></i>
                            <span>Perbarui Kata Sandi</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- ------------------------------------------------------------- -->
            <!-- TAB 3: RIWAYAT AKTIVITAS TERBARU                              -->
            <!-- ------------------------------------------------------------- -->
            <div x-show="activeTab === 'activity'" x-cloak class="space-y-6">
                <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-6">
                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <div>
                            <h3 class="font-extrabold text-slate-900 text-base">Riwayat Aktivitas Terakhir</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Catatan tindakan yang dilakukan pada akun administrator ini</p>
                        </div>
                        <a href="{{ route('admin.logs') }}" class="px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-extrabold text-xs transition-colors inline-flex items-center gap-1.5">
                            <span>Buka Semua Log</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>

                    @if($recentActivities->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead>
                                    <tr class="border-b border-slate-100 text-slate-400 font-extrabold">
                                        <th class="py-3 px-3">WAKTU</th>
                                        <th class="py-3 px-3">MODUL</th>
                                        <th class="py-3 px-3">TINDAKAN</th>
                                        <th class="py-3 px-3">KETERANGAN</th>
                                        <th class="py-3 px-3 text-right">STATUS</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($recentActivities as $log)
                                        <tr class="hover:bg-slate-50/60 transition-colors">
                                            <td class="py-3.5 px-3 font-medium text-slate-500 whitespace-nowrap">
                                                {{ $log->created_at ? $log->created_at->format('d/m/Y H:i') : '-' }}
                                            </td>
                                            <td class="py-3.5 px-3">
                                                <span class="px-2 py-0.5 rounded-lg bg-blue-50 text-blue-700 font-extrabold text-[10px]">
                                                    {{ $log->module }}
                                                </span>
                                            </td>
                                            <td class="py-3.5 px-3 font-bold text-slate-900">
                                                {{ $log->action }}
                                            </td>
                                            <td class="py-3.5 px-3 text-slate-600 max-w-xs truncate" title="{{ $log->description }}">
                                                {{ $log->description }}
                                            </td>
                                            <td class="py-3.5 px-3 text-right">
                                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    <i class="fa-solid fa-check text-[9px]"></i>
                                                    {{ $log->status ?? 'Sukses' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-8 text-center space-y-2 rounded-2xl bg-slate-50/70 border border-slate-200/50">
                            <i class="fa-solid fa-clipboard-list text-3xl text-slate-300"></i>
                            <p class="text-xs font-bold text-slate-700">Belum Ada Riwayat Aktivitas</p>
                            <p class="text-[11px] text-slate-400">Aktivitas admin akan dicatat secara otomatis ketika ada pembaruan data sistem.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>

    </div>

</div>

@include('partials.photo-cropper-modal')
@endsection

