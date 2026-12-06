@extends('layouts.admin')

@section('title', 'Kelola ' . $wisata['nama'] . ' - Destinasi Pariwisata')
@section('page_title', 'Kelola Objek Wisata')
@section('page_subtitle', $wisata['nama'])

@section('content')
<div class="space-y-6" data-aos="fade-up" x-data="editWisataForm()">

    <!-- Header & Breadcrumb -->
    <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest mb-1 flex items-center gap-2">
                    <a href="{{ route('admin.tourism.index') }}" class="hover:underline flex items-center gap-1">
                        <i class="fa-solid fa-arrow-left text-[10px]"></i>
                        <span>KEMBALI KE DAFTAR PARIWISATA</span>
                    </a>
                    <span class="text-slate-300">/</span>
                    <span>KELOLA OBJEK WISATA</span>
                </div>
                <h3 class="text-2xl font-black text-slate-900 tracking-tight">{{ $wisata['nama'] }}</h3>
                <p class="text-xs text-slate-500 mt-1">
                    Sesuaikan informasi deskripsi, nama tempat wisata, titik koordinat peta GPS, tiket masuk, jam operasional, dan daya tarik wisata.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a 
                    href="{{ route('admin.tourism.index') }}" 
                    class="px-4 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 font-bold text-xs transition-colors flex items-center gap-2"
                >
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                    <span>Kembali ke Daftar</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Error Validation Alert -->
    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold space-y-1">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation text-rose-500 text-base"></i>
                <span>Terdapat kesalahan pengisian data:</span>
            </div>
            <ul class="list-disc list-inside font-normal text-rose-700 space-y-0.5 pl-6">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Edit Destinasi Wisata -->
    <form action="{{ route('admin.tourism.update', $wisata['slug']) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            <!-- Kolom Kiri: Informasi Pokok (8 Kolom) -->
            <div class="lg:col-span-8 space-y-6">
                
                <!-- Card 1: Identitas & Lokasi -->
                <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-5">
                    <h4 class="text-base font-black text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                        <i class="fa-solid fa-circle-info text-blue-600"></i>
                        <span>Informasi Identitas & Lokasi</span>
                    </h4>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1 sm:col-span-2">
                            <label class="text-xs font-bold text-slate-700">Nama Objek Wisata <span class="text-rose-500">*</span></label>
                            <input 
                                type="text" 
                                name="nama" 
                                x-model="nama"
                                value="{{ old('nama', $wisata['nama']) }}" 
                                required
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-xs text-slate-800 font-bold transition-all outline-none"
                            >
                        </div>

                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-700">Kategori Wisata <span class="text-rose-500">*</span></label>
                            <input 
                                type="text" 
                                name="kategori" 
                                value="{{ old('kategori', $wisata['kategori']) }}" 
                                required
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-xs text-slate-800 transition-all outline-none"
                            >
                        </div>

                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-700">Desa / Kelurahan <span class="text-rose-500">*</span></label>
                            <input 
                                type="text" 
                                name="desa" 
                                value="{{ old('desa', $wisata['desa']) }}" 
                                required
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-xs text-slate-800 transition-all outline-none"
                            >
                        </div>

                        <div class="space-y-1 sm:col-span-2">
                            <label class="text-xs font-bold text-slate-700">Tagline / Slogan Wisata</label>
                            <input 
                                type="text" 
                                name="tagline" 
                                value="{{ old('tagline', $wisata['tagline']) }}" 
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-xs text-slate-800 transition-all outline-none"
                            >
                        </div>

                        <div class="space-y-1 sm:col-span-2">
                            <label class="text-xs font-bold text-slate-700">Alamat Lengkap Lokasi <span class="text-rose-500">*</span></label>
                            <input 
                                type="text" 
                                name="lokasi" 
                                value="{{ old('lokasi', $wisata['lokasi']) }}" 
                                required
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-xs text-slate-800 transition-all outline-none"
                            >
                        </div>
                    </div>
                </div>

                <!-- Card 2: Iframe Peta Google & Jam/Tiket -->
                <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-5">
                    <h4 class="text-base font-black text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                        <i class="fa-solid fa-map-location-dot text-emerald-600"></i>
                        <span>Peta Lokasi (Iframe) & Jam Operasional</span>
                    </h4>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2 space-y-1.5">
                            <label class="text-xs font-bold text-slate-700">Embed Iframe Google Maps <span class="text-rose-500">*</span></label>
                            <textarea 
                                name="embed_iframe" 
                                x-model="embedIframe"
                                rows="3"
                                placeholder='<iframe src="https://www.google.com/maps/embed?pb=..." width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>'
                                required
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-xs font-mono text-slate-800 transition-all outline-none leading-relaxed"
                            >{{ old('embed_iframe', $wisata['embed_map_url'] ?? '') }}</textarea>
                            <p class="text-[11px] text-slate-500">
                                Salin &amp; tempel kode <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 font-mono">&lt;iframe ...&gt;</code> dari Google Maps (Bagikan &rarr; Sematkan peta) atau langsung tempel URL <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 font-mono">src</code>-nya.
                            </p>
                        </div>

                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-700">Jam Operasional <span class="text-rose-500">*</span></label>
                            <input 
                                type="text" 
                                name="jam_operasional" 
                                value="{{ old('jam_operasional', $wisata['jam_operasional']) }}" 
                                required
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-xs text-slate-800 transition-all outline-none"
                            >
                        </div>

                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-700">Estimasi Tiket / Biaya Masuk <span class="text-rose-500">*</span></label>
                            <input 
                                type="text" 
                                name="tiket_masuk" 
                                value="{{ old('tiket_masuk', $wisata['tiket_masuk']) }}" 
                                required
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-xs text-slate-800 transition-all outline-none"
                            >
                        </div>
                    </div>
                </div>

                <!-- Card 3: Ringkasan & Deskripsi Narasi Paragraf Dinamis -->
                <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-5">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h4 class="text-base font-black text-slate-900 flex items-center gap-2">
                            <i class="fa-solid fa-align-left text-sky-600"></i>
                            <span>Ulasan & Narasi Paragraf</span>
                        </h4>
                        <button 
                            type="button" 
                            @click="addParagraf()"
                            class="px-3 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold text-xs transition-colors flex items-center gap-1.5 cursor-pointer"
                        >
                            <i class="fa-solid fa-plus text-[10px]"></i>
                            <span>Tambah Paragraf</span>
                        </button>
                    </div>

                    <div class="space-y-4">
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-700">Ringkasan Singkat (Tampil di Card & Slider) <span class="text-rose-500">*</span></label>
                            <textarea 
                                name="ringkasan" 
                                rows="3" 
                                required
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-xs text-slate-800 leading-relaxed transition-all outline-none"
                            >{{ old('ringkasan', $wisata['ringkasan']) }}</textarea>
                        </div>

                        <div class="space-y-3 pt-2">
                            <label class="text-xs font-bold text-slate-700 block">Paragraf Narasi Ulasan Lengkap</label>
                            
                            <template x-for="(paragraf, pIdx) in paragrafList" :key="pIdx">
                                <div class="space-y-1 p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70 relative">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-[11px] font-bold text-slate-500" x-text="'Paragraf ' + (pIdx + 1) + ':'"></span>
                                        <button 
                                            type="button" 
                                            x-show="paragrafList.length > 1"
                                            @click="removeParagraf(pIdx)"
                                            class="text-rose-500 hover:text-rose-700 text-xs flex items-center gap-1 cursor-pointer"
                                            title="Hapus paragraf ini"
                                        >
                                            <i class="fa-solid fa-trash-can text-[11px]"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                    <textarea 
                                        name="deskripsi_paragraf[]" 
                                        rows="3" 
                                        x-model="paragrafList[pIdx]"
                                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-100 text-xs text-slate-800 leading-relaxed transition-all outline-none"
                                    ></textarea>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Card 4: List Informasi Dinamis (Daya Tarik, Fasilitas, Tips) -->
                <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-6">
                    <h4 class="text-base font-black text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                        <i class="fa-solid fa-list-check text-indigo-600"></i>
                        <span>Daftar Daya Tarik, Fasilitas & Tips</span>
                    </h4>

                    <!-- 1. Daya Tarik -->
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-bold text-slate-700 flex items-center gap-1.5">
                                <i class="fa-solid fa-star text-amber-500 text-xs"></i>
                                <span>Daftar Daya Tarik Utama</span>
                            </label>
                            <button 
                                type="button" 
                                @click="addDayaTarik()"
                                class="text-xs font-bold text-blue-600 hover:text-blue-800 flex items-center gap-1 cursor-pointer"
                            >
                                <i class="fa-solid fa-plus text-[10px]"></i>
                                <span>Tambah Poin</span>
                            </button>
                        </div>
                        <template x-for="(item, idx) in dayaTarikList" :key="idx">
                            <div class="flex items-center gap-2">
                                <input 
                                    type="text" 
                                    name="daya_tarik[]" 
                                    x-model="dayaTarikList[idx]"
                                    class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 focus:border-blue-500 text-xs text-slate-800 outline-none"
                                >
                                <button 
                                    type="button" 
                                    @click="removeDayaTarik(idx)"
                                    class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-400 hover:text-rose-600 flex items-center justify-center transition-colors cursor-pointer"
                                    title="Hapus"
                                >
                                    <i class="fa-solid fa-xmark text-xs"></i>
                                </button>
                            </div>
                        </template>
                    </div>

                    <!-- 2. Fasilitas -->
                    <div class="space-y-3 pt-4 border-t border-slate-100">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-bold text-slate-700 flex items-center gap-1.5">
                                <i class="fa-solid fa-cubes-stacked text-blue-500 text-xs"></i>
                                <span>Daftar Fasilitas Tersedia</span>
                            </label>
                            <button 
                                type="button" 
                                @click="addFasilitas()"
                                class="text-xs font-bold text-blue-600 hover:text-blue-800 flex items-center gap-1 cursor-pointer"
                            >
                                <i class="fa-solid fa-plus text-[10px]"></i>
                                <span>Tambah Fasilitas</span>
                            </button>
                        </div>
                        <template x-for="(item, idx) in fasilitasList" :key="idx">
                            <div class="flex items-center gap-2">
                                <input 
                                    type="text" 
                                    name="fasilitas[]" 
                                    x-model="fasilitasList[idx]"
                                    class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 focus:border-blue-500 text-xs text-slate-800 outline-none"
                                >
                                <button 
                                    type="button" 
                                    @click="removeFasilitas(idx)"
                                    class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-400 hover:text-rose-600 flex items-center justify-center transition-colors cursor-pointer"
                                    title="Hapus"
                                >
                                    <i class="fa-solid fa-xmark text-xs"></i>
                                </button>
                            </div>
                        </template>
                    </div>

                    <!-- 3. Tips Berkunjung -->
                    <div class="space-y-3 pt-4 border-t border-slate-100">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-bold text-slate-700 flex items-center gap-1.5">
                                <i class="fa-solid fa-lightbulb text-amber-500 text-xs"></i>
                                <span>Tips Praktis Berkunjung</span>
                            </label>
                            <button 
                                type="button" 
                                @click="addTips()"
                                class="text-xs font-bold text-blue-600 hover:text-blue-800 flex items-center gap-1 cursor-pointer"
                            >
                                <i class="fa-solid fa-plus text-[10px]"></i>
                                <span>Tambah Tips</span>
                            </button>
                        </div>
                        <template x-for="(item, idx) in tipsList" :key="idx">
                            <div class="flex items-center gap-2">
                                <input 
                                    type="text" 
                                    name="tips_berkunjung[]" 
                                    x-model="tipsList[idx]"
                                    class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 focus:border-blue-500 text-xs text-slate-800 outline-none"
                                >
                                <button 
                                    type="button" 
                                    @click="removeTips(idx)"
                                    class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-400 hover:text-rose-600 flex items-center justify-center transition-colors cursor-pointer"
                                    title="Hapus"
                                >
                                    <i class="fa-solid fa-xmark text-xs"></i>
                                </button>
                            </div>
                        </template>
                    </div>

                </div>

            </div>

            <!-- Kolom Kanan: Pratinjau & Foto (4 Kolom) -->
            <div class="lg:col-span-4 space-y-6">
                
                <!-- Card Foto Utama -->
                <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 shadow-xs space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h4 class="text-sm font-black text-slate-900 flex items-center gap-2">
                            <i class="fa-solid fa-image text-blue-600"></i>
                            <span>Foto Utama Objek Wisata</span>
                        </h4>
                        <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-100">Upload Berkas</span>
                    </div>

                    <div class="h-48 rounded-2xl overflow-hidden bg-slate-900 border border-slate-200 relative">
                        <template x-if="fotoUtamaPreview">
                            <img :src="fotoUtamaPreview" alt="Pratinjau Foto Baru" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!fotoUtamaPreview">
                            <img :src="existingFotoUtama" alt="{{ $wisata['nama'] }}" class="w-full h-full object-cover">
                        </template>
                        <template x-if="fotoUtamaPreview">
                            <span class="absolute top-2.5 right-2.5 bg-emerald-600 text-white text-[9px] font-bold px-2 py-0.5 rounded-full shadow-md">Foto Baru Terpilih</span>
                        </template>
                    </div>

                    <div class="space-y-2">
                        <input type="hidden" name="existing_foto_utama" :value="existingFotoUtama">
                        <label for="foto_utama_edit_input" class="block w-full py-2.5 px-3 rounded-xl bg-blue-50 hover:bg-blue-100 border border-blue-200 text-blue-700 font-bold text-xs text-center cursor-pointer transition-colors flex items-center justify-center gap-2">
                            <i class="fa-solid fa-upload"></i>
                            <span x-text="fotoUtamaName ? 'Ganti Berkas Lain' : 'Unggah Foto Baru (Ganti Foto Utama)'"></span>
                        </label>
                        <input 
                            type="file" 
                            id="foto_utama_edit_input"
                            name="foto_utama" 
                            accept="image/*"
                            @change="handleFotoUtamaChange($event)"
                            class="hidden"
                        >
                        <template x-if="fotoUtamaName">
                            <div class="flex items-center justify-between text-[11px] text-slate-600 bg-slate-50 p-2.5 rounded-xl border border-slate-200">
                                <div class="flex items-center gap-2 truncate">
                                    <i class="fa-solid fa-file-image text-emerald-600"></i>
                                    <span class="truncate max-w-[170px] font-semibold" x-text="fotoUtamaName"></span>
                                </div>
                                <button type="button" @click="clearFotoUtama()" class="text-rose-500 hover:text-rose-700 text-xs font-bold cursor-pointer">Batal Ganti</button>
                            </div>
                        </template>
                        <p class="text-[10px] text-slate-400 leading-normal">Biarkan kosong jika tidak ingin mengubah foto utama yang sedang digunakan.</p>
                    </div>
                </div>

                <!-- Card Galeri Slider Tambahan -->
                <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 shadow-xs space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h4 class="text-sm font-black text-slate-900 flex items-center gap-2">
                            <i class="fa-solid fa-images text-indigo-600"></i>
                            <span>Foto Galeri Slider Tambahan</span>
                        </h4>
                        <label for="galeri_edit_input" class="text-xs font-bold text-blue-600 hover:text-blue-800 flex items-center gap-1 cursor-pointer">
                            <i class="fa-solid fa-plus text-[10px]"></i>
                            <span>Tambah Foto</span>
                        </label>
                    </div>

                    <!-- Galeri yang Sedang Aktif -->
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold text-slate-700">Foto Galeri Saat Ini:</span>
                            <span class="text-[10px] text-slate-400 font-mono" x-text="existingGaleriList.length + ' foto tersimpan'"></span>
                        </div>
                        <template x-if="existingGaleriList.length === 0">
                            <div class="text-[11px] text-slate-400 italic bg-slate-50 p-3 rounded-xl border border-slate-200 text-center">
                                Belum ada foto galeri tambahan yang tersimpan.
                            </div>
                        </template>
                        <div class="grid grid-cols-2 gap-2" x-show="existingGaleriList.length > 0">
                            <template x-for="(foto, gIdx) in existingGaleriList" :key="'exist-' + gIdx">
                                <div class="relative rounded-xl overflow-hidden aspect-video bg-slate-100 border border-slate-200 group">
                                    <img :src="foto" class="w-full h-full object-cover">
                                    <input type="hidden" name="existing_galeri[]" :value="foto">
                                    <button 
                                        type="button" 
                                        @click="removeExistingGaleri(gIdx)"
                                        class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-rose-600 hover:bg-rose-700 text-white flex items-center justify-center text-xs shadow-md transition-transform hover:scale-110 cursor-pointer"
                                        title="Hapus foto ini dari galeri"
                                    >
                                        <i class="fa-solid fa-xmark text-[10px]"></i>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Unggah Foto Galeri Baru -->
                    <div class="space-y-2 pt-3 border-t border-slate-100">
                        <input 
                            type="file" 
                            id="galeri_edit_input"
                            name="galeri[]" 
                            multiple 
                            accept="image/*"
                            @change="handleNewGaleriChange($event)"
                            class="hidden"
                        >

                        <label for="galeri_edit_input" class="border-2 border-dashed border-slate-200 hover:border-blue-400 rounded-2xl p-3.5 flex flex-col items-center justify-center text-center cursor-pointer transition-colors bg-slate-50/50 hover:bg-blue-50/20">
                            <i class="fa-solid fa-cloud-arrow-up text-xl text-slate-400 mb-1"></i>
                            <span class="text-xs font-bold text-slate-700">Unggah Tambahan Foto Baru</span>
                            <span class="text-[10px] text-slate-400">Pilih satu atau lebih berkas gambar (Maks. 10MB)</span>
                        </label>

                        <!-- Pratinjau Foto Baru yang Dipilih -->
                        <template x-if="newGaleriPreviews.length > 0">
                            <div class="space-y-1.5 pt-1">
                                <div class="text-[11px] font-bold text-emerald-700 flex items-center justify-between">
                                    <span x-text="newGaleriPreviews.length + ' Foto Baru Dipilih:'"></span>
                                    <button type="button" @click="clearNewGaleri()" class="text-rose-500 hover:text-rose-700 text-[10px] font-bold cursor-pointer">Batal</button>
                                </div>
                                <div class="grid grid-cols-3 gap-1.5">
                                    <template x-for="(item, idx) in newGaleriPreviews" :key="idx">
                                        <div class="relative rounded-xl overflow-hidden aspect-video bg-slate-100 border border-slate-200 group">
                                            <img :src="item.url" class="w-full h-full object-cover">
                                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center p-1">
                                                <span class="text-[8px] text-white truncate text-center" x-text="item.name"></span>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Card Pratinjau Peta Interaktif -->
                <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 shadow-xs space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h4 class="text-sm font-black text-slate-900 flex items-center gap-2">
                            <i class="fa-solid fa-map text-emerald-600"></i>
                            <span>Pratinjau Peta Google</span>
                        </h4>
                        <span class="text-[10px] font-mono text-cyan-600 font-bold">Live Peta</span>
                    </div>

                    <div class="h-56 rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 flex items-center justify-center">
                        <template x-if="extractedMapUrl">
                            <iframe 
                                :src="extractedMapUrl" 
                                class="w-full h-full border-0" 
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                title="Peta {{ $wisata['nama'] }}"
                            ></iframe>
                        </template>
                        <template x-if="!extractedMapUrl">
                            <div class="text-center p-4 text-xs text-slate-400 space-y-1">
                                <i class="fa-solid fa-map-location-dot text-2xl text-slate-300"></i>
                                <p>Tempel kode iframe Google Maps untuk melihat pratinjau peta.</p>
                            </div>
                        </template>
                    </div>

                    <div class="text-[11px] text-slate-500 flex items-center justify-between">
                        <span>Pratinjau langsung dari kode iframe</span>
                        <a x-show="extractedMapUrl" :href="extractedMapUrl" target="_blank" class="text-blue-600 hover:underline font-bold">
                            Buka Peta &rarr;
                        </a>
                    </div>
                </div>

                <!-- Tombol Aksi Simpan -->
                <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 shadow-xs space-y-3">
                    <button 
                        type="submit" 
                        class="w-full py-3.5 px-6 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs shadow-lg shadow-blue-600/30 transition-all flex items-center justify-center gap-2 cursor-pointer"
                    >
                        <i class="fa-solid fa-floppy-disk text-sm"></i>
                        <span>Simpan Perubahan Objek Wisata</span>
                    </button>

                    <a 
                        href="{{ route('admin.tourism.index') }}" 
                        class="w-full py-3 px-6 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-colors flex items-center justify-center gap-2 text-center"
                    >
                        <span>Batal & Kembali</span>
                    </a>
                </div>

            </div>

        </div>

    </form>

</div>

<script>
    function editWisataForm() {
        return {
            nama: @json($wisata['nama']),
            embedIframe: @json(old('embed_iframe', $wisata['embed_map_url'] ?? '')),
            get extractedMapUrl() {
                const raw = (this.embedIframe || '').trim();
                if (!raw) return '';
                const match = raw.match(/<iframe[^>]+src=["']([^"']+)["']/i);
                if (match && match[1]) return match[1];
                if (/^https?:\/\//i.test(raw)) return raw;
                return '';
            },
            existingFotoUtama: @json($wisata['foto_utama']),
            fotoUtamaPreview: '',
            fotoUtamaName: '',
            existingGaleriList: @json($wisata['galeri'] ?? []),
            newGaleriPreviews: [],
            paragrafList: @json($wisata['deskripsi_paragraf'] ?? []),
            dayaTarikList: @json($wisata['daya_tarik'] ?? []),
            fasilitasList: @json($wisata['fasilitas'] ?? []),
            tipsList: @json($wisata['tips_berkunjung'] ?? []),

            handleFotoUtamaChange(event) {
                const file = event.target.files[0];
                if (file) {
                    this.fotoUtamaName = file.name;
                    this.fotoUtamaPreview = URL.createObjectURL(file);
                }
            },
            clearFotoUtama() {
                this.fotoUtamaPreview = '';
                this.fotoUtamaName = '';
                const input = document.getElementById('foto_utama_edit_input');
                if (input) input.value = '';
            },

            removeExistingGaleri(idx) {
                this.existingGaleriList.splice(idx, 1);
            },

            handleNewGaleriChange(event) {
                const files = event.target.files;
                this.newGaleriPreviews = [];
                if (files && files.length > 0) {
                    for (let i = 0; i < files.length; i++) {
                        this.newGaleriPreviews.push({
                            name: files[i].name,
                            url: URL.createObjectURL(files[i])
                        });
                    }
                }
            },
            clearNewGaleri() {
                this.newGaleriPreviews = [];
                const input = document.getElementById('galeri_edit_input');
                if (input) input.value = '';
            },

            addParagraf() {
                this.paragrafList.push('');
            },
            removeParagraf(idx) {
                if (this.paragrafList.length > 1) {
                    this.paragrafList.splice(idx, 1);
                }
            },

            addDayaTarik() {
                this.dayaTarikList.push('');
            },
            removeDayaTarik(idx) {
                if (this.dayaTarikList.length > 1) {
                    this.dayaTarikList.splice(idx, 1);
                }
            },

            addFasilitas() {
                this.fasilitasList.push('');
            },
            removeFasilitas(idx) {
                if (this.fasilitasList.length > 1) {
                    this.fasilitasList.splice(idx, 1);
                }
            },

            addTips() {
                this.tipsList.push('');
            },
            removeTips(idx) {
                if (this.tipsList.length > 1) {
                    this.tipsList.splice(idx, 1);
                }
            }
        };
    }
</script>
@endsection