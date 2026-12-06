@extends('layouts.admin')

@section('title', 'Edit Berita - ' . ($post->title ?? 'Judul Berita'))
@section('page_title', 'Perbarui Artikel Berita')

@section('content')
<div class="w-full space-y-6">
    <div data-aos="fade-right">
        <a href="{{ route('admin.news.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-blue-600 transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Daftar Berita</span>
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-10 shadow-xs w-full" data-aos="fade-up" data-aos-duration="700">
        
        {{-- Header Form --}}
        <div class="border-b border-slate-100 pb-6 mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest mb-1">
                    PERBARUI KONTEN BERITA
                </div>
                <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                    Edit Berita: {{ Str::limit($post->title, 40) }}
                </h3>
                <p class="text-slate-500 text-xs sm:text-sm mt-1">
                    Sesuaikan rincian informasi, foto sampul &amp; slide dokumentasi, informasi kegiatan, serta isi berita agar sinkron dengan portal warga.
                </p>
            </div>
        </div>

        <form 
            action="{{ route('admin.news.update', $post->id) }}" 
            method="POST" 
            enctype="multipart/form-data" 
            class="space-y-8 form-loading"
            data-loading-title="Memperbarui Berita"
            data-loading-message="Sedang menyimpan pembaruan artikel dan dokumen berita..."
            x-data="{
                photoPreview: null,
                existingPhoto: '{{ $post->thumbnail_url ?? '' }}',
                nextUid: 1,
                previewImage(event) {
                    const file = event.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.photoPreview = e.target.result;
                        };
                        reader.readAsDataURL(file);
                    }
                },
                clearCoverPhoto() {
                    this.photoPreview = null;
                    const input = document.getElementById('thumbnail');
                    if (input) input.value = '';
                },
                existingSupportingImages: {{ json_encode($post->gambar_pendukung_list ?? []) }},
                newSupportingImages: [],
                addSupportingImage() {
                    this.newSupportingImages.push({
                        uid: this.nextUid++,
                        preview: null,
                        caption: ''
                    });
                },
                handleBatchSupportingImages(event) {
                    const files = Array.from(event.target.files || []);
                    if (!files.length) return;
                    const startIndex = this.newSupportingImages.length;
                    files.forEach((file, offset) => {
                        const idx = startIndex + offset;
                        const uid = this.nextUid++;
                        this.newSupportingImages.push({ uid, preview: null, caption: '' });
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            if (this.newSupportingImages[idx]) {
                                this.newSupportingImages[idx].preview = e.target.result;
                            }
                        };
                        reader.readAsDataURL(file);
                        this.$nextTick(() => {
                            const input = document.getElementById('new-supporting-file-' + uid);
                            if (input && typeof DataTransfer !== 'undefined') {
                                const dt = new DataTransfer();
                                dt.items.add(file);
                                input.files = dt.files;
                            }
                        });
                    });
                    event.target.value = '';
                },
                removeNewSupportingImage(index) {
                    this.newSupportingImages.splice(index, 1);
                },
                removeExistingSupportingImage(index) {
                    this.existingSupportingImages.splice(index, 1);
                },
                previewSupportingImage(event, index) {
                    const file = event.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.newSupportingImages[index].preview = e.target.result;
                        };
                        reader.readAsDataURL(file);
                    }
                }
            }"
        >
            @csrf
            @method('PUT')

            {{-- 1. INFORMASI UTAMA BERITA --}}
            <div class="space-y-6">
                <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                    <h4 class="font-extrabold text-slate-900 text-sm sm:text-base flex items-center gap-2">
                        <i class="fa-solid fa-newspaper text-blue-600"></i>
                        <span>1. Informasi Utama Berita</span>
                    </h4>
                    <span class="text-[11px] text-slate-400 font-semibold">* Wajib diisi</span>
                </div>

                {{-- Judul Berita --}}
                <div>
                    <label for="title" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Judul Berita <span class="text-rose-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="title" 
                        id="title" 
                        value="{{ old('title', $post->title) }}" 
                        required 
                        placeholder="Judul liputan berita..." 
                        class="block w-full px-4 py-3 bg-[#F8FAFD] border border-slate-200 rounded-xl text-sm font-bold text-slate-900 focus:ring-4 focus:ring-blue-100 focus:border-blue-600 focus:bg-white transition-all placeholder:text-slate-400"
                    >
                </div>

                {{-- Grid Kategori & Subjudul/Ringkasan --}}
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-5">
                    <div class="sm:col-span-5">
                        <label for="category" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Kategori Berita <span class="text-rose-500">*</span>
                        </label>
                        @php
                            $currentKat = old('category', $post->category);
                            $kategoriOptions = ['Pelayanan', 'Pemerintahan', 'Masyarakat', 'Ekonomi', 'Sosial', 'Informasi', 'Pengumuman'];
                        @endphp
                        <select 
                            name="category" 
                            id="category" 
                            class="block w-full px-4 py-3 bg-[#F8FAFD] border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold text-slate-800 focus:ring-4 focus:ring-blue-100 focus:border-blue-600 focus:bg-white transition-all cursor-pointer"
                        >
                            @foreach($kategoriOptions as $katOpt)
                                <option value="{{ $katOpt }}" {{ $currentKat === $katOpt ? 'selected' : '' }}>{{ $katOpt }}</option>
                            @endforeach
                            @if($currentKat && !in_array($currentKat, $kategoriOptions))
                                <option value="{{ $currentKat }}" selected>{{ $currentKat }}</option>
                            @endif
                        </select>
                    </div>

                    <div class="sm:col-span-7">
                        <label for="ringkasan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Ringkasan / Subjudul Berita
                        </label>
                        <input 
                            type="text" 
                            name="ringkasan" 
                            id="ringkasan" 
                            value="{{ old('ringkasan', $post->ringkasan) }}" 
                            placeholder="Ringkasan singkat artikel" 
                            class="block w-full px-4 py-3 bg-[#F8FAFD] border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 focus:ring-4 focus:ring-blue-100 focus:border-blue-600 focus:bg-white transition-all placeholder:text-slate-400"
                        >
                    </div>
                </div>

                {{-- Foto Sampul / Dokumentasi Gambar Utama --}}
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            1. Foto Sampul Utama (Cover)
                        </label>
                        <span class="text-[11px] text-slate-400 font-normal lowercase">(maks. 3MB, tampil sebagai banner dan thumbnail utama)</span>
                    </div>

                    <div class="p-5 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 flex flex-col sm:flex-row items-center gap-6">
                        {{-- Live Preview Kotak (16:9) --}}
                        <div class="w-56 aspect-video rounded-xl bg-slate-200 overflow-hidden border border-slate-300/80 shrink-0 shadow-xs relative flex items-center justify-center">
                            <template x-if="photoPreview">
                                <img :src="photoPreview" alt="Pratinjau Baru" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!photoPreview && existingPhoto">
                                <img :src="existingPhoto" alt="Foto Saat Ini" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!photoPreview && !existingPhoto">
                                <div class="text-center p-3 text-slate-400">
                                    <i class="fa-solid fa-image text-3xl mb-1 text-slate-400"></i>
                                    <div class="text-[10px] font-bold">Tanpa Foto</div>
                                </div>
                            </template>
                        </div>

                        <div class="space-y-2 w-full">
                            <div class="flex flex-wrap items-center gap-2">
                                <label class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs transition-all cursor-pointer">
                                    <i class="fa-solid fa-camera"></i>
                                    <span>Ganti Foto Sampul (Cover)</span>
                                    <input 
                                        type="file" 
                                        name="thumbnail" 
                                        id="thumbnail" 
                                        accept="image/*" 
                                        class="hidden"
                                        @change="previewImage($event)"
                                    >
                                </label>
                                <button type="button" x-show="photoPreview" x-cloak @click="clearCoverPhoto()" class="inline-flex items-center gap-1.5 px-3 py-2.5 rounded-xl bg-white border border-rose-200 text-rose-600 hover:bg-rose-50 font-bold text-xs transition-all cursor-pointer">
                                    <i class="fa-solid fa-xmark"></i>
                                    <span>Batalkan Ganti</span>
                                </button>
                            </div>
                            <p class="text-[11px] text-slate-500">
                                Biarkan kosong jika tidak ingin mengubah foto cover saat ini. Format gambar: JPG, PNG, atau WebP.
                            </p>
                            @error('thumbnail')
                                <p class="text-xs font-semibold text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Foto Pendukung / Galeri Dokumentasi Tambahan (Bisa Lebih dari 1 Gambar) --}}
                <div class="space-y-4 pt-3 border-t border-slate-100">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
                                <i class="fa-solid fa-images text-blue-600"></i>
                                <span>2. Foto Pendukung &amp; Dokumentasi Lainnya (Bisa Lebih dari 1 Gambar)</span>
                            </label>
                            <p class="text-[11px] text-slate-500 mt-0.5">
                                Kelola foto dokumentasi tambahan untuk ditampilkan pada slider foto otomatis &amp; galeri artikel portal warga.
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <label class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 text-xs font-bold transition-all cursor-pointer">
                                <i class="fa-solid fa-images text-[10px]"></i>
                                <span>Pilih Banyak Foto Sekaligus</span>
                                <input 
                                    type="file" 
                                    accept="image/*" 
                                    multiple 
                                    class="hidden" 
                                    @change="handleBatchSupportingImages($event)"
                                >
                            </label>
                            <button 
                                type="button" 
                                @click="addSupportingImage()" 
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200 text-xs font-bold transition-all cursor-pointer"
                            >
                                <i class="fa-solid fa-plus text-[10px]"></i>
                                <span>Tambah Foto Pendukung</span>
                            </button>
                        </div>
                    </div>

                    {{-- Empty State jika tidak ada foto pendukung sama sekali --}}
                    <div x-show="existingSupportingImages.length === 0 && newSupportingImages.length === 0" class="p-6 rounded-2xl border-2 border-dashed border-slate-200 bg-[#F8FAFD] text-center space-y-2">
                        <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mx-auto text-sm">
                            <i class="fa-solid fa-camera"></i>
                        </div>
                        <div class="text-xs font-bold text-slate-700">Belum ada foto pendukung tambahan</div>
                        <p class="text-[11px] text-slate-500 max-w-sm mx-auto">
                            Klik tombol <strong>"Tambah Foto Pendukung"</strong> di atas untuk menambahkan foto dokumentasi lainnya disertai keterangan.
                        </p>
                    </div>

                    {{-- Grid 1: Foto Pendukung Tersimpan Saat Ini --}}
                    <template x-if="existingSupportingImages.length > 0">
                        <div class="space-y-2">
                            <div class="text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                                Foto Pendukung Tersimpan (<span x-text="existingSupportingImages.length"></span> Foto)
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <template x-for="(item, index) in existingSupportingImages" :key="index">
                                    <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-2xs flex flex-col gap-3 relative">
                                        {{-- Hidden input path agar tetap tersimpan saat submit --}}
                                        <input type="hidden" name="existing_gambar_pendukung[]" :value="item.path">

                                        <div class="flex items-center justify-between">
                                            <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-md flex items-center gap-1">
                                                <i class="fa-solid fa-check text-[9px]"></i>
                                                <span>Tersimpan di Server</span>
                                            </span>
                                            <button 
                                                type="button" 
                                                @click="removeExistingSupportingImage(index)" 
                                                class="text-rose-500 hover:text-rose-700 hover:bg-rose-50 p-1.5 rounded-lg text-xs transition-colors cursor-pointer"
                                                title="Hapus foto ini"
                                            >
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </div>

                                        <div class="flex items-center gap-3">
                                            <div class="w-24 h-20 rounded-xl bg-slate-100 overflow-hidden border border-slate-200 shrink-0">
                                                <img :src="item.url" alt="Foto Pendukung" class="w-full h-full object-cover">
                                            </div>
                                            <div class="flex-1 space-y-1">
                                                <div class="text-xs font-semibold text-slate-800 truncate" x-text="item.caption || 'Tanpa keterangan'"></div>
                                                <div class="text-[10px] text-slate-400 truncate" x-text="item.path"></div>
                                            </div>
                                        </div>

                                        {{-- Keterangan / Caption Foto --}}
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600 uppercase tracking-wider mb-1">
                                                Ubah Keterangan / Caption
                                            </label>
                                            <input 
                                                type="text" 
                                                name="existing_keterangan_gambar_pendukung[]" 
                                                x-model="item.caption" 
                                                placeholder="Keterangan foto kegiatan..." 
                                                class="block w-full px-3 py-2 bg-[#F8FAFD] border border-slate-200 rounded-xl text-xs text-slate-800 focus:ring-2 focus:ring-blue-100 focus:border-blue-600 transition-all placeholder:text-slate-400"
                                            >
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>

                    {{-- Grid 2: Foto Pendukung Baru yang Ditambahkan --}}
                    <template x-if="newSupportingImages.length > 0">
                        <div class="space-y-2 pt-2">
                            <div class="text-[11px] font-bold text-blue-600 uppercase tracking-wider">
                                Foto Pendukung Baru yang Akan Diunggah (<span x-text="newSupportingImages.length"></span> Foto)
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <template x-for="(item, index) in newSupportingImages" :key="item.uid">
                                    <div class="p-4 rounded-2xl bg-[#F8FAFD] border border-blue-200 shadow-2xs flex flex-col gap-3 relative">
                                        <div class="flex items-center justify-between">
                                            <span class="text-[11px] font-bold text-blue-700 flex items-center gap-1.5">
                                                <i class="fa-solid fa-plus-circle text-blue-600"></i>
                                                <span>Foto Baru #<span x-text="index + 1"></span></span>
                                            </span>
                                            <button 
                                                type="button" 
                                                @click="removeNewSupportingImage(index)" 
                                                class="text-rose-500 hover:text-rose-700 hover:bg-rose-50 p-1.5 rounded-lg text-xs transition-colors cursor-pointer"
                                                title="Hapus foto baru ini"
                                            >
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </div>

                                        <div class="flex items-center gap-3">
                                            <div class="w-24 h-20 rounded-xl bg-slate-200 overflow-hidden border border-slate-300 shrink-0 flex items-center justify-center relative">
                                                <template x-if="item.preview">
                                                    <img :src="item.preview" alt="Pratinjau" class="w-full h-full object-cover">
                                                </template>
                                                <template x-if="!item.preview">
                                                    <i class="fa-solid fa-camera text-slate-400 text-xl"></i>
                                                </template>
                                            </div>

                                            <div class="space-y-1.5 flex-1">
                                                <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-slate-300 hover:border-blue-500 text-slate-700 font-semibold text-xs shadow-2xs transition-all cursor-pointer">
                                                    <i class="fa-solid fa-upload text-[11px] text-blue-600"></i>
                                                    <span>Pilih File Foto</span>
                                                    <input 
                                                        type="file" 
                                                        :id="'new-supporting-file-' + item.uid"
                                                        name="gambar_pendukung[]" 
                                                        accept="image/*" 
                                                        class="hidden" 
                                                        @change="previewSupportingImage($event, index)"
                                                    >
                                                </label>
                                                <div class="text-[10px] text-slate-400">JPG, PNG, WebP (maks 3MB)</div>
                                            </div>
                                        </div>

                                        {{-- Input Keterangan / Caption Foto --}}
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600 uppercase tracking-wider mb-1">
                                                Keterangan / Caption Foto Kegiatan
                                            </label>
                                            <input 
                                                type="text" 
                                                name="keterangan_gambar_pendukung[]" 
                                                x-model="item.caption" 
                                                placeholder="Contoh: Suasana penyerahan bantuan secara simbolis..." 
                                                class="block w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-800 focus:ring-2 focus:ring-blue-100 focus:border-blue-600 transition-all placeholder:text-slate-400"
                                            >
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- 2. METADATA LIPUTAN & PELAKSANAAN --}}
            <div class="space-y-6 pt-4 border-t border-slate-100">
                <div class="border-b border-slate-100 pb-3">
                    <h4 class="font-extrabold text-slate-900 text-sm sm:text-base flex items-center gap-2">
                        <i class="fa-solid fa-circle-info text-blue-600"></i>
                        <span>2. Lokasi, Waktu, & Penyelenggara Kegiatan</span>
                    </h4>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    {{-- Tanggal Kegiatan --}}
                    <div>
                        <label for="tanggal_kegiatan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Tanggal Kegiatan
                        </label>
                        <input 
                            type="date" 
                            name="tanggal_kegiatan" 
                            id="tanggal_kegiatan" 
                            value="{{ old('tanggal_kegiatan', optional($post->tanggal_kegiatan)->format('Y-m-d') ?? now()->toDateString()) }}" 
                            class="block w-full px-3.5 py-2.5 bg-[#F8FAFD] border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:ring-4 focus:ring-blue-100 focus:border-blue-600 focus:bg-white transition-all"
                        >
                    </div>

                    {{-- Lokasi Kegiatan --}}
                    <div>
                        <label for="lokasi_kegiatan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Lokasi Kegiatan
                        </label>
                        <input 
                            type="text" 
                            name="lokasi_kegiatan" 
                            id="lokasi_kegiatan" 
                            value="{{ old('lokasi_kegiatan', $post->lokasi_kegiatan ?? 'Kecamatan Mallusetasi, Kab. Barru') }}" 
                            placeholder="Lokasi kegiatan" 
                            class="block w-full px-3.5 py-2.5 bg-[#F8FAFD] border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:ring-4 focus:ring-blue-100 focus:border-blue-600 focus:bg-white transition-all placeholder:text-slate-400"
                        >
                    </div>

                    {{-- Penyelenggara --}}
                    <div>
                        <label for="penyelenggara" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Penyelenggara
                        </label>
                        <input 
                            type="text" 
                            name="penyelenggara" 
                            id="penyelenggara" 
                            value="{{ old('penyelenggara', $post->penyelenggara ?? 'Pemerintah Kecamatan Mallusetasi') }}" 
                            placeholder="Instansi penyelenggara" 
                            class="block w-full px-3.5 py-2.5 bg-[#F8FAFD] border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:ring-4 focus:ring-blue-100 focus:border-blue-600 focus:bg-white transition-all placeholder:text-slate-400"
                        >
                    </div>

                    {{-- Sumber Informasi --}}
                    <div>
                        <label for="sumber" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Sumber Informasi
                        </label>
                        <input 
                            type="text" 
                            name="sumber" 
                            id="sumber" 
                            value="{{ old('sumber', $post->sumber ?? 'Berita Resmi Kecamatan') }}" 
                            placeholder="Sumber berita" 
                            class="block w-full px-3.5 py-2.5 bg-[#F8FAFD] border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:ring-4 focus:ring-blue-100 focus:border-blue-600 focus:bg-white transition-all placeholder:text-slate-400"
                        >
                    </div>
                </div>
            </div>

            {{-- 3. ISI LENGKAP ARTIKEL --}}
            <div class="space-y-4 pt-4 border-t border-slate-100">
                <div class="border-b border-slate-100 pb-3">
                    <h4 class="font-extrabold text-slate-900 text-sm sm:text-base flex items-center gap-2">
                        <i class="fa-solid fa-align-left text-blue-600"></i>
                        <span>3. Isi Lengkap Berita</span>
                    </h4>
                </div>

                <div>
                    <label for="content" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Teks Narasi Liputan <span class="text-rose-500">*</span>
                    </label>
                    <textarea 
                        name="content" 
                        id="content" 
                        rows="8" 
                        required 
                        class="block w-full px-4 py-3 bg-[#F8FAFD] border border-slate-200 rounded-xl text-sm leading-relaxed text-slate-800 focus:ring-4 focus:ring-blue-100 focus:border-blue-600 focus:bg-white transition-all placeholder:text-slate-400"
                    >{{ old('content', $post->content) }}</textarea>
                </div>
            </div>

            {{-- 4. PENGATURAN STATUS PUBLIKASI --}}
            <div class="pt-4 border-t border-slate-100">
                <div class="p-4 rounded-2xl bg-[#F8FAFD] border border-blue-100 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <input 
                            type="checkbox" 
                            name="is_published" 
                            id="is_published" 
                            value="1" 
                            {{ old('is_published', $post->is_published ? '1' : '0') == '1' ? 'checked' : '' }} 
                            class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-600 cursor-pointer"
                        >
                        <div>
                            <label for="is_published" class="text-xs font-bold text-slate-800 cursor-pointer block">
                                Terbitkan Berita ke Portal Publik Website
                            </label>
                            <span class="text-[11px] text-slate-500 block">
                                Berita yang diterbitkan akan langsung muncul di halaman beranda dan kanal berita publik.
                            </span>
                        </div>
                    </div>
                    <span class="text-[10px] uppercase font-extrabold px-2.5 py-1 rounded-md {{ $post->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ $post->is_published ? 'Terpublikasi' : 'Draft' }}
                    </span>
                </div>
            </div>

            {{-- 7. TOMBOL AKSI --}}
            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                <a 
                    href="{{ route('admin.news.index') }}" 
                    class="px-5 py-3 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-bold transition-all"
                >
                    <i class="fa-solid fa-arrow-left mr-1"></i> Batal
                </a>

                <button 
                    type="submit" 
                    class="px-7 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs shadow-md shadow-blue-500/20 hover:shadow-lg transition-all flex items-center gap-2 cursor-pointer"
                >
                    <i class="fa-solid fa-floppy-disk text-xs"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>

        </form>

    </div>
</div>
@endsection
