@extends('layouts.admin')

@section('title', 'Profil Instansi & Statistik Wilayah')
@section('page_title', 'Profil Instansi')
@section('page_subtitle', 'Kelola informasi publik dan data statistik wilayah')

@section('content')
<div class="space-y-8" x-data="{ 
    exportModal: false,
    villages: {{ Js::from($villages->map(function($v) {
        return [
            'id' => $v->id,
            'name' => $v->name,
            'type' => $v->type,
            'head_name' => $v->head_name,
            'pop' => (int) $v->population_count,
        ];
    })) }},
    totalPopulation: {{ (int) ($profile->total_population ?? $villages->sum('population_count')) }},
    
    recalcTotalFromVillages() {
        let sum = 0;
        this.villages.forEach(v => {
            sum += parseInt(v.pop) || 0;
        });
        this.totalPopulation = sum;
    },
    
    getVillagePct(pop) {
        if (!this.totalPopulation || this.totalPopulation <= 0) return '0,00';
        let pct = ((parseInt(pop) || 0) / this.totalPopulation) * 100;
        return pct.toFixed(2).replace('.', ',');
    },
    
    formatNumber(num) {
        return new Intl.NumberFormat('id-ID').format(num || 0);
    },

    get kelurahanPop() {
        return this.villages
            .filter(v => v.type === 'Kelurahan')
            .reduce((sum, v) => sum + (parseInt(v.pop) || 0), 0);
    },

    get desaPop() {
        return this.villages
            .filter(v => v.type === 'Desa')
            .reduce((sum, v) => sum + (parseInt(v.pop) || 0), 0);
    }
}">

    <!-- ============================================================ -->
    <!-- 1. BANNER PENGATURAN INFORMASI PUBLIK                        -->
    <!-- ============================================================ -->
    <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs relative overflow-hidden" data-aos="fade-down" data-aos-duration="700">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            
            <div class="space-y-3">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#EEF4FB] text-blue-600 font-extrabold text-xs">
                    <i class="fa-solid fa-landmark text-xs"></i>
                    <span>PENGATURAN INFORMASI PUBLIK TERSINKRONISASI</span>
                </div>
                
                <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                    Profil Instansi & Wilayah
                </h2>
                
                <p class="text-slate-500 text-sm max-w-2xl font-normal leading-relaxed">
                    Kelola data identitas kantor, pimpinan kecamatan, visi misi, sejarah, serta demografi 3 Kelurahan dan 5 Desa yang terhubung langsung dengan laman publik.
                </p>
            </div>

            <!-- Tanggal & Tombol Ekspor / Lihat Profil Publik -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 shrink-0">
                <a 
                    href="{{ route('admin.hero.index') }}" 
                    class="px-4 py-3.5 rounded-2xl bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 text-indigo-700 font-bold text-xs flex items-center gap-2 transition-all shadow-2xs"
                >
                    <i class="fa-solid fa-panorama text-indigo-600"></i>
                    <span>Hero & Banner Slider</span>
                </a>

                <button 
                    type="button" 
                    @click="exportModal = true"
                    class="px-5 py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 flex items-center gap-2 transition-all"
                >
                    <i class="fa-solid fa-cloud-arrow-down"></i>
                    <span>Ekspor Profil Wilayah</span>
                </button>
            </div>

        </div>
    </div>

    <!-- ============================================================ -->
    <!-- 2. 4 KARTU METRIK STATISTIK UTAMA (SINKRON DENGAN PUBLIK)    -->
    <!-- ============================================================ -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" data-aos="fade-up">
        @include('admin.partials.stat-card', [
            'title' => 'Total Penduduk',
            'value' => number_format($profile->total_population ?? 28485, 0, ',', '.'),
            'subtitle' => 'Jiwa terdata di 8 desa/kelurahan',
            'icon' => 'fa-solid fa-users',
            'color' => 'blue',
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Jumlah KK',
            'value' => number_format($profile->total_families ?? 9732, 0, ',', '.'),
            'subtitle' => 'Kepala Keluarga tercatat',
            'icon' => 'fa-solid fa-house-chimney-user',
            'color' => 'indigo',
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Wilayah Kerja',
            'value' => '8 Wilayah',
            'subtitle' => '3 Kelurahan & 5 Desa',
            'icon' => 'fa-solid fa-map-location-dot',
            'color' => 'emerald',
            'badge' => '3 Kel & 5 Desa',
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Luas Wilayah',
            'value' => number_format($profile->area_size ?? 216.35, 2, ',', '.') . ' km²',
            'subtitle' => 'Pesisir & perbukitan Barru',
            'icon' => 'fa-solid fa-chart-area',
            'color' => 'amber',
        ])
    </div>

    <!-- ============================================================ -->
    <!-- 3. FORM EDIT PROFIL UTAMA (TERHUBUNG KE CONTROLLER)          -->
    <!-- ============================================================ -->
    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Kolom Kiri: Input Profil Instansi & Kepemimpinan (8 Kolom) -->
            <div class="lg:col-span-8 space-y-8" data-aos="fade-right">
                
                <!-- KARTU 1: IDENTITAS KANTOR & PIMPINAN KECAMATAN -->
                <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-6">
                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <div>
                            <h3 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">
                                Identitas Kantor & Pimpinan Kecamatan
                            </h3>
                            <p class="text-slate-500 text-xs mt-0.5">
                                Informasi resmi yang tampil pada header dan bagian pimpinan di laman profil.
                            </p>
                        </div>
                        <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-building-user"></i>
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Nama Instansi -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Nama Instansi / Kantor <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="office_name"
                                value="{{ old('office_name', $profile->nama_kantor) }}" 
                                placeholder="Contoh: Kantor Kecamatan Mallusetasi"
                                class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 font-bold focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                                required
                            >
                        </div>

                        <!-- Slogan / Tagline Komitmen Kantor -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Komitmen / Tagline Kantor <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="office_tagline"
                                value="{{ old('office_tagline', $profile->tagline_kantor) }}" 
                                placeholder="Contoh: Komitmen kami adalah melayani masyarakat dengan sepenuh hati."
                                class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 font-semibold focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                                required
                            >
                        </div>

                        <!-- Wilayah Administratif -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Wilayah Administratif <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="administrative_area"
                                value="{{ old('administrative_area', $profile->wilayah_administratif) }}" 
                                placeholder="Contoh: Kecamatan Mallusetasi, Kabupaten Barru"
                                class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 font-semibold focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                                required
                            >
                        </div>

                        <!-- Alamat Kantor Lengkap -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Alamat Kantor Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="office_address"
                                value="{{ old('office_address', $profile->alamat_kantor) }}" 
                                placeholder="Alamat kantor lengkap berserta kode pos"
                                class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 font-semibold focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                                required
                            >
                        </div>

                        <!-- Kontak Telepon Kantor -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Kontak Telepon / WhatsApp <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                inputmode="tel"
                                name="office_phone"
                                value="{{ old('office_phone', $profile->telepon_kantor) }}" 
                                placeholder="Contoh: (0421) 91234 atau 08xxxxxxxxxx"
                                oninput="this.value = this.value.replace(/[^0-9+\-\s()]/g, '');"
                                class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 font-semibold focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none font-mono"
                                required
                            >
                        </div>

                        <!-- Email Resmi Kantor -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Email Resmi Kantor (Tujuan Pesan Warga) <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="email" 
                                name="office_email"
                                value="{{ old('office_email', $profile->email_kantor) }}" 
                                placeholder="Contoh: info@mallusetasi.go.id"
                                class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 font-bold focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                                required
                            >
                        </div>

                        <!-- Foto Resmi Camat -->
                        <div class="sm:col-span-2 p-4 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 flex flex-col sm:flex-row sm:items-center gap-4"
                             x-data="{
                                 photoPreview: '{{ $profile->foto_camat_url }}',
                                 previewPhoto(event) {
                                     const input = event.target;
                                     if (input.files && input.files[0] && this.$refs.camatOrigInput && typeof DataTransfer !== 'undefined') {
                                         const dt = new DataTransfer();
                                         dt.items.add(input.files[0]);
                                         this.$refs.camatOrigInput.files = dt.files;
                                     }
                                     if (window.openPhotoCropper) {
                                         window.openPhotoCropper(input, (url) => { this.photoPreview = url; }, 1);
                                     } else if (input.files[0]) {
                                         this.photoPreview = URL.createObjectURL(input.files[0]);
                                     }
                                 }
                             }"
                        >
                            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl overflow-hidden bg-slate-200 border-2 border-white shadow-md shrink-0">
                                <img :src="photoPreview" alt="Foto Camat" class="w-full h-full object-cover">
                            </div>
                            <div class="space-y-1.5 flex-1">
                                <label class="block text-xs font-bold text-slate-700">Foto Resmi Camat Mallusetasi</label>
                                <p class="text-[11px] text-slate-500">Unggah foto pimpinan dalam format JPG, PNG, atau WebP (maksimal 5MB). Foto ini akan ditampilkan di laman profil dan beranda.</p>
                                <input type="file" x-ref="camatOrigInput" name="camat_original_photo" class="hidden" accept="image/jpeg,image/png,image/jpg,image/webp">
                                <input 
                                    type="file" 
                                    name="camat_photo" 
                                    accept="image/*"
                                    @change="previewPhoto($event)"
                                    class="text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer"
                                >
                            </div>
                        </div>

                        <!-- Nama Camat -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Nama Camat Mallusetasi <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="camat_name"
                                value="{{ old('camat_name', $profile->camat_name ?? 'ANDI SANDY MULAPUTRA, S.E., M.M.') }}" 
                                class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 font-bold focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                                required
                            >
                        </div>

                        <!-- NIP Camat -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                NIP Camat (18 Digit) <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                inputmode="numeric"
                                name="camat_nip"
                                maxlength="18"
                                value="{{ old('camat_nip', preg_replace('/[^0-9]/', '', $profile->camat_nip ?? '198106202006041009')) }}" 
                                placeholder="18 digit NIP Camat"
                                oninput="if(this.value.length > 18) this.value = this.value.slice(0, 18); this.value = this.value.replace(/[^0-9]/g, '');"
                                class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-mono text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                                required
                            >
                        </div>

                        <!-- Sekretaris Kecamatan (Sekcam) -->
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Nama Sekretaris Kecamatan (Sekcam)
                            </label>
                            <input 
                                type="text" 
                                name="sekcam_name"
                                value="{{ old('sekcam_name', $profile->sekcam_name ?? 'SYARIFUDDIN, S.T., M.M.') }}" 
                                class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 font-bold focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                            >
                        </div>

                        <!-- Sambutan Camat -->
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Kutipan / Sambutan Camat
                            </label>
                            <textarea 
                                name="sambutan_camat" 
                                rows="3" 
                                class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none leading-relaxed"
                            >{{ old('sambutan_camat', $profile->sambutan_camat ?? 'Pemerintah Kecamatan Mallusetasi berkomitmen menghadirkan inovasi digital yang memudahkan urusan warga tanpa mengabaikan nilai keramahan lokal. Setiap warga berhak mendapatkan perlakuan yang setara, cepat, dan transparan.') }}</textarea>
                            <p class="text-[11px] text-slate-400 mt-1">Ditampilkan pada kartu kutipan profil pimpinan di laman web publik.</p>
                        </div>
                    </div>

                    <!-- Tombol Simpan Kartu 1 -->
                    <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <span class="text-[11px] text-slate-400 font-medium">Perubahan pimpinan & sambutan akan langsung tersinkron ke profil publik</span>
                        <button 
                            type="submit" 
                            class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs transition-colors flex items-center justify-center gap-2 cursor-pointer self-end sm:self-auto"
                        >
                            <i class="fa-solid fa-floppy-disk text-xs"></i>
                            <span>Simpan Identitas & Pimpinan</span>
                        </button>
                    </div>
                </div>

                @php
                    $bupatiSettings = $profile->settings ?? [];
                    $bupatiNamaVal = old('bupati_nama', $bupatiSettings['bupati_nama'] ?? 'Andi Ina Kartika Sari, S.H., M.Si.');
                    $bupatiJabatanVal = old('bupati_jabatan', $bupatiSettings['bupati_jabatan'] ?? 'Bupati Barru');
                    $bupatiDefaultFoto = asset('images/bupati-barru.png');
                    $bupatiFotoVal = !empty($bupatiSettings['bupati_foto']) ? asset('storage/' . ltrim($bupatiSettings['bupati_foto'], '/')) : $bupatiDefaultFoto;
                    $bupatiHasCustomFoto = !empty($bupatiSettings['bupati_foto']);

                    $wakilBupatiNamaVal = old('wakil_bupati_nama', $bupatiSettings['wakil_bupati_nama'] ?? 'Dr. Ir. Abustan Andi Bintang, M.Si.');
                    $wakilBupatiJabatanVal = old('wakil_bupati_jabatan', $bupatiSettings['wakil_bupati_jabatan'] ?? 'Wakil Bupati Barru');
                    $wakilBupatiDefaultFoto = asset('images/wakil-bupati-barru.png');
                    $wakilBupatiFotoVal = !empty($bupatiSettings['wakil_bupati_foto']) ? asset('storage/' . ltrim($bupatiSettings['wakil_bupati_foto'], '/')) : $wakilBupatiDefaultFoto;
                    $wakilBupatiHasCustomFoto = !empty($bupatiSettings['wakil_bupati_foto']);
                @endphp
                <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-6">
                    <div class="border-b border-slate-100 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h3 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">
                                Bupati &amp; Wakil Bupati Barru (Beranda Publik)
                            </h3>
                            <p class="text-slate-500 text-xs mt-0.5 max-w-2xl">
                                Kelola nama, keterangan jabatan, dan foto resmi Bupati serta Wakil Bupati Barru yang tampil di card kanan bagian sambutan halaman beranda publik. Foto dapat di-crop sebelum disimpan.
                            </p>
                        </div>
                        <button
                            type="submit"
                            class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs transition-colors flex items-center gap-1.5 cursor-pointer shrink-0 self-start sm:self-auto"
                        >
                            <i class="fa-solid fa-floppy-disk text-xs"></i>
                            <span>Simpan Pimpinan Daerah</span>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Card Edit Bupati Barru -->
                        <div class="border border-blue-200 bg-blue-50/20 rounded-2xl p-5 space-y-4 shadow-2xs" x-data="{
                            preview: '{{ $bupatiFotoVal }}',
                            defaultImg: '{{ $bupatiDefaultFoto }}',
                            hasCustom: {{ $bupatiHasCustomFoto ? 'true' : 'false' }},
                            isDeleted: false
                        }">
                            <input type="hidden" name="delete_bupati_foto" :value="isDeleted ? '1' : '0'">
                            <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-200/70">
                                <span class="font-extrabold text-sm text-slate-900">Bupati Barru</span>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border bg-blue-50 text-blue-700 border-blue-200">Kepala Daerah</span>
                            </div>

                            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4">
                                <div class="relative w-28 h-36 rounded-2xl overflow-hidden border-2 border-slate-200 bg-[#D6E6F9] shrink-0 shadow-sm">
                                    <img :src="preview" alt="Foto Bupati Barru" class="w-full h-full object-cover object-top">
                                </div>
                                <div class="w-full space-y-2">
                                    <label class="block text-[11px] font-bold text-slate-700">Unggah / Ganti Foto Bupati</label>
                                    <input
                                        type="file"
                                        x-ref="bupatiInput"
                                        name="bupati_foto"
                                        accept="image/jpeg,image/png,image/jpg,image/webp"
                                        @change="const input = $event.target; if (window.openPhotoCropper) { window.openPhotoCropper(input, (url) => { preview = url; isDeleted = false; hasCustom = true; }, 0.8); } else if (input.files[0]) { preview = URL.createObjectURL(input.files[0]); isDeleted = false; hasCustom = true; }"
                                        class="block w-full text-[11px] text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer"
                                    >
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-[9.5px] text-slate-400">JPG, PNG, WEBP (maks 5MB) • Bisa di-crop (4:5)</span>
                                        <button
                                            type="button"
                                            x-show="hasCustom && !isDeleted"
                                            x-cloak
                                            @click="isDeleted = true; hasCustom = false; preview = defaultImg; if ($refs.bupatiInput) $refs.bupatiInput.value = '';"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-[10px] font-bold transition-colors cursor-pointer"
                                        >
                                            <i class="fa-solid fa-rotate-left text-[9px]"></i>
                                            <span>Reset Foto Default</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-3 pt-1">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Lengkap &amp; Gelar</label>
                                    <input
                                        type="text"
                                        name="bupati_nama"
                                        value="{{ $bupatiNamaVal }}"
                                        placeholder="Contoh: Andi Ina Kartika Sari, S.H., M.Si."
                                        class="w-full px-3.5 py-2 rounded-xl bg-white border border-slate-200/80 text-xs font-bold text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none"
                                    >
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Keterangan Jabatan</label>
                                    <input
                                        type="text"
                                        name="bupati_jabatan"
                                        value="{{ $bupatiJabatanVal }}"
                                        placeholder="Contoh: Bupati Barru"
                                        class="w-full px-3.5 py-2 rounded-xl bg-white border border-slate-200/80 text-xs text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none"
                                    >
                                </div>
                            </div>
                        </div>

                        <!-- Card Edit Wakil Bupati Barru -->
                        <div class="border border-sky-200 bg-sky-50/20 rounded-2xl p-5 space-y-4 shadow-2xs" x-data="{
                            preview: '{{ $wakilBupatiFotoVal }}',
                            defaultImg: '{{ $wakilBupatiDefaultFoto }}',
                            hasCustom: {{ $wakilBupatiHasCustomFoto ? 'true' : 'false' }},
                            isDeleted: false
                        }">
                            <input type="hidden" name="delete_wakil_bupati_foto" :value="isDeleted ? '1' : '0'">
                            <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-200/70">
                                <span class="font-extrabold text-sm text-slate-900">Wakil Bupati Barru</span>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border bg-sky-50 text-sky-700 border-sky-200">Wakil Kepala Daerah</span>
                            </div>

                            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4">
                                <div class="relative w-28 h-36 rounded-2xl overflow-hidden border-2 border-slate-200 bg-[#D6E6F9] shrink-0 shadow-sm">
                                    <img :src="preview" alt="Foto Wakil Bupati Barru" class="w-full h-full object-cover object-top">
                                </div>
                                <div class="w-full space-y-2">
                                    <label class="block text-[11px] font-bold text-slate-700">Unggah / Ganti Foto Wakil Bupati</label>
                                    <input
                                        type="file"
                                        x-ref="wakilBupatiInput"
                                        name="wakil_bupati_foto"
                                        accept="image/jpeg,image/png,image/jpg,image/webp"
                                        @change="const input = $event.target; if (window.openPhotoCropper) { window.openPhotoCropper(input, (url) => { preview = url; isDeleted = false; hasCustom = true; }, 0.8); } else if (input.files[0]) { preview = URL.createObjectURL(input.files[0]); isDeleted = false; hasCustom = true; }"
                                        class="block w-full text-[11px] text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer"
                                    >
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-[9.5px] text-slate-400">JPG, PNG, WEBP (maks 5MB) • Bisa di-crop (4:5)</span>
                                        <button
                                            type="button"
                                            x-show="hasCustom && !isDeleted"
                                            x-cloak
                                            @click="isDeleted = true; hasCustom = false; preview = defaultImg; if ($refs.wakilBupatiInput) $refs.wakilBupatiInput.value = '';"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-[10px] font-bold transition-colors cursor-pointer"
                                        >
                                            <i class="fa-solid fa-rotate-left text-[9px]"></i>
                                            <span>Reset Foto Default</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-3 pt-1">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Lengkap &amp; Gelar</label>
                                    <input
                                        type="text"
                                        name="wakil_bupati_nama"
                                        value="{{ $wakilBupatiNamaVal }}"
                                        placeholder="Contoh: Dr. Ir. Abustan Andi Bintang, M.Si."
                                        class="w-full px-3.5 py-2 rounded-xl bg-white border border-slate-200/80 text-xs font-bold text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none"
                                    >
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Keterangan Jabatan</label>
                                    <input
                                        type="text"
                                        name="wakil_bupati_jabatan"
                                        value="{{ $wakilBupatiJabatanVal }}"
                                        placeholder="Contoh: Wakil Bupati Barru"
                                        class="w-full px-3.5 py-2 rounded-xl bg-white border border-slate-200/80 text-xs text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none"
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KARTU 2: VISI & MISI KECAMATAN -->
                @php
                    $initialMissions = [];
                    if (!empty($profile->misi)) {
                        foreach ($profile->misi as $m) {
                            $initialMissions[] = is_array($m) ? ($m['uraian'] ?? '') : $m;
                        }
                    }
                    if (empty($initialMissions)) {
                        $initialMissions = [
                            'Meningkatkan kualitas dan kemudahan pelayanan administrasi bagi seluruh warga.',
                            'Mengembangkan integrasi sistem informasi digital berbasis Tanda Tangan Elektronik (TTE).',
                            'Memfasilitasi koordinasi pembangunan wilayah desa dan kelurahan yang merata.',
                            'Mewadahi aspirasi serta pengaduan masyarakat secara cepat, tanggap, dan solutif.',
                        ];
                    }
                @endphp
                <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-6" x-data="{
                    missions: {{ Js::from($initialMissions) }},
                    addMission() {
                        this.missions.push('');
                    },
                    removeMission(idx) {
                        if (this.missions.length > 1) {
                            this.missions.splice(idx, 1);
                        }
                    },
                    getMissionString() {
                        return this.missions
                            .map((item, idx) => (idx + 1) + '. ' + (item ? item.trim() : ''))
                            .filter(item => item.length > 3)
                            .join('\n');
                    }
                }">
                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <div>
                            <h3 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">
                                Visi & Misi Pelayanan Kecamatan
                            </h3>
                            <p class="text-slate-500 text-xs mt-0.5">
                                Arah pembangunan dan komitmen kerja resmi Kecamatan Mallusetasi.
                            </p>
                        </div>
                        <span class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-bullseye"></i>
                        </span>
                    </div>

                    <div class="space-y-5">
                        <!-- Visi Utama -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Visi Pelayanan Kecamatan <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="vision"
                                value="{{ old('vision', $profile->vision ?? 'Mewujudkan Pelayanan yang Lebih Baik, Transparan, dan Terpercaya') }}" 
                                class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-900 font-extrabold focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                                required
                            >
                        </div>

                        <!-- Uraian / Penjelasan Visi -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Uraian / Penjelasan Visi
                            </label>
                            <textarea 
                                name="vision_description" 
                                rows="3" 
                                class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none leading-relaxed"
                            >{{ old('vision_description', $profile->vision_description ?? 'Terwujudnya pelayanan publik Kecamatan Mallusetasi yang profesional, akuntabel, dan berorientasi pada kepuasan masyarakat melalui pemanfaatan teknologi modern.') }}</textarea>
                            <p class="text-[11px] text-slate-400 mt-1">Paragraf penjelas visi yang tampil di bawah judul visi pada kartu biru pimpinan di laman publik.</p>
                        </div>

                        <!-- Butir Misi Pelayanan Publik (Dinamis: Tambah & Kurang) -->
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700">
                                        Daftar Butir Misi Pelayanan Publik
                                    </label>
                                    <p class="text-[11px] text-slate-400">Nomor urut otomatis bertambah secara berurutan. Klik tombol tambah untuk menambah butir.</p>
                                </div>
                                <button 
                                    type="button" 
                                    @click="addMission()"
                                    class="px-3.5 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 border border-blue-200 text-blue-700 font-bold text-xs flex items-center gap-1.5 transition-colors cursor-pointer shadow-2xs"
                                >
                                    <i class="fa-solid fa-plus text-xs"></i>
                                    <span>Tambah Butir Misi</span>
                                </button>
                            </div>

                            <!-- Hidden input untuk fallback string baris per nomor -->
                            <input type="hidden" name="mission" :value="getMissionString()">

                            <div class="space-y-3">
                                <template x-for="(misi, idx) in missions" :key="idx">
                                    <div class="flex items-center gap-2.5 bg-slate-50/80 p-2.5 rounded-2xl border border-slate-200/80 hover:border-blue-300 transition-all">
                                        <!-- Nomor Urut Otomatis -->
                                        <div class="w-9 h-9 rounded-xl bg-blue-600 text-white font-extrabold text-xs flex items-center justify-center shrink-0 font-mono shadow-2xs">
                                            <span x-text="String(idx + 1).padStart(2, '0')"></span>
                                        </div>

                                        <!-- Input Teks Misi (Isi Sendiri) -->
                                        <input 
                                            type="text" 
                                            name="mission_items[]"
                                            x-model="missions[idx]" 
                                            placeholder="Tulis uraian butir misi pelayanan di sini..."
                                            class="flex-1 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs text-slate-800 font-medium focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none"
                                            required
                                        >

                                        <!-- Tombol Kurang / Hapus -->
                                        <button 
                                            type="button" 
                                            @click="removeMission(idx)" 
                                            :disabled="missions.length <= 1"
                                            class="w-9 h-9 rounded-xl bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-600 flex items-center justify-center transition-colors cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed shrink-0"
                                            title="Kurangi butir misi ini"
                                        >
                                            <i class="fa-solid fa-minus text-xs"></i>
                                        </button>
                                    </div>
                                </template>
                            </div>

                            <div class="flex items-center justify-between text-[11px] text-slate-400 mt-2.5 px-1">
                                <span>Gunakan tombol <strong>+ Tambah Butir Misi</strong> dan <strong>-</strong> untuk mengatur jumlah misi.</span>
                                <span>Total: <strong x-text="missions.length" class="text-blue-600"></strong> butir misi</span>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Simpan Kartu 2 -->
                    <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <span class="text-[11px] text-slate-400 font-medium">Visi & butir misi akan langsung diperbarui di portal publik</span>
                        <button 
                            type="submit" 
                            class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs transition-colors flex items-center justify-center gap-2 cursor-pointer self-end sm:self-auto"
                        >
                            <i class="fa-solid fa-floppy-disk text-xs"></i>
                            <span>Simpan Visi & Misi</span>
                        </button>
                    </div>
                </div>

                <!-- KARTU 3: STRUKTUR ORGANISASI KECAMATAN (SOTK) & FOTO PEJABAT -->
                @php
                    $officialPositions = [
                        'camat' => [
                            'label' => 'Camat (Pimpinan Utama)',
                            'badge' => 'Pimpinan Wilayah',
                            'badge_color' => 'bg-blue-50 text-blue-700 border-blue-200',
                            'bg_card' => 'border-blue-200/80 bg-blue-50/20'
                        ],
                        'sekcam' => [
                            'label' => 'Sekretaris Kecamatan',
                            'badge' => 'Sekretariat',
                            'badge_color' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                            'bg_card' => 'border-slate-200 bg-white'
                        ],
                        'fungsional' => [
                            'label' => 'Kelompok Jabatan Fungsional',
                            'badge' => 'Fungsional Kepegawaian',
                            'badge_color' => 'bg-slate-100 text-slate-700 border-slate-200',
                            'bg_card' => 'border-slate-200 bg-white'
                        ],
                        'subag_umum' => [
                            'label' => 'Sub Bagian Umum & SDM',
                            'badge' => 'Sub Bagian',
                            'badge_color' => 'bg-purple-50 text-purple-700 border-purple-200',
                            'bg_card' => 'border-slate-200 bg-white'
                        ],
                        'subag_keuangan' => [
                            'label' => 'Sub Bagian Keuangan',
                            'badge' => 'Sub Bagian',
                            'badge_color' => 'bg-purple-50 text-purple-700 border-purple-200',
                            'bg_card' => 'border-slate-200 bg-white'
                        ],
                        'subag_program' => [
                            'label' => 'Sub Bagian Program',
                            'badge' => 'Sub Bagian',
                            'badge_color' => 'bg-cyan-50 text-cyan-700 border-cyan-200',
                            'bg_card' => 'border-slate-200 bg-white'
                        ],
                        'seksi_pemerintahan' => [
                            'label' => 'Seksi Tata Pemerintahan',
                            'badge' => 'Seksi Teknis',
                            'badge_color' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'bg_card' => 'border-slate-200 bg-white'
                        ],
                        'seksi_pmd' => [
                            'label' => 'Seksi Pemberdayaan Masyarakat & Desa (PMD)',
                            'badge' => 'Seksi Teknis',
                            'badge_color' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'bg_card' => 'border-slate-200 bg-white'
                        ],
                        'seksi_trantibum' => [
                            'label' => 'Seksi Ketentraman & Ketertiban Umum',
                            'badge' => 'Seksi Teknis',
                            'badge_color' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'bg_card' => 'border-slate-200 bg-white'
                        ],
                        'seksi_ekbang' => [
                            'label' => 'Seksi Perekonomian & Pembangunan (Ekbang)',
                            'badge' => 'Seksi Teknis',
                            'badge_color' => 'bg-cyan-50 text-cyan-700 border-cyan-200',
                            'bg_card' => 'border-slate-200 bg-white'
                        ],
                    ];
                @endphp
                <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-6">
                    <div class="border-b border-slate-100 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-blue-700 font-extrabold text-[11px] mb-2 border border-blue-200">
                                <i class="fa-solid fa-sitemap text-xs"></i>
                                <span>SUSUNAN ORGANISASI & TATA KERJA (SOTK) RESMI</span>
                            </div>
                            <h3 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">
                                Struktur Organisasi & Foto Pejabat (10 Posisi)
                            </h3>
                            <p class="text-slate-500 text-xs mt-0.5 max-w-2xl">
                                Perbarui foto, nama, jabatan, serta uraian tugas & fungsi masing-masing pejabat. Perubahan di sini otomatis tampil pada bagan interaktif dan daftar pejabat di laman publik.
                            </p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0 self-start sm:self-auto">
                            <span class="px-3 py-1.5 rounded-xl bg-blue-50 text-blue-700 border border-blue-200 font-bold text-xs">
                                10 Posisi Terintegrasi
                            </span>
                            <button 
                                type="submit" 
                                class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs transition-colors flex items-center gap-1.5 cursor-pointer"
                            >
                                <i class="fa-solid fa-floppy-disk text-xs"></i>
                                <span>Simpan SOTK</span>
                            </button>
                        </div>
                    </div>

                    <div class="space-y-6">
                        @foreach($officialPositions as $key => $pos)
                            @php
                                $offItem = $officials[$key] ?? [];
                                $imgSrc = !empty($offItem['image']) ? (str_starts_with($offItem['image'], 'http') ? $offItem['image'] : asset($offItem['image'])) : '';
                                $dutiesStr = isset($offItem['duties']) && is_array($offItem['duties']) ? implode("\n", $offItem['duties']) : '';
                            @endphp

                            <div class="border {{ $pos['bg_card'] }} rounded-2xl p-5 space-y-4 shadow-2xs hover:border-blue-300 transition-all">
                                <!-- Header Posisi -->
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-100">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-xs font-bold font-mono">
                                            {{ sprintf('%02d', $loop->iteration) }}
                                        </span>
                                        <span class="font-extrabold text-sm text-slate-900">{{ $pos['label'] }}</span>
                                    </div>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $pos['badge_color'] }}">
                                        {{ $pos['badge'] }}
                                    </span>
                                </div>

                                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start" x-data="{
                                    preview: '{{ $imgSrc }}',
                                    isDeleted: {{ !empty($offItem['photo_deleted']) ? 'true' : 'false' }},
                                    anonImg: '{{ asset('images/anonymous-avatar.png') }}'
                                }">
                                    <input type="hidden" name="delete_official_photos[{{ $key }}]" :value="isDeleted ? '1' : '0'">
                                    <!-- Foto Pejabat & Upload Input -->
                                    <div class="lg:col-span-4 flex flex-col items-center sm:items-start gap-3">
                                        <div class="relative w-28 h-36 rounded-2xl overflow-hidden border-2 border-slate-200 bg-slate-100 shrink-0 shadow-sm flex items-center justify-center">
                                            <template x-if="isDeleted">
                                                <img :src="anonImg" alt="Foto Anonymous" class="w-full h-full object-cover">
                                            </template>
                                            <template x-if="!isDeleted && preview">
                                                <img :src="preview" alt="Foto Pejabat" class="w-full h-full object-cover">
                                            </template>
                                            <template x-if="!isDeleted && !preview">
                                                <div class="flex flex-col items-center justify-center text-slate-400 p-2 text-center">
                                                    <i class="fa-solid fa-user text-2xl mb-1"></i>
                                                    <span class="text-[10px] font-bold">Belum Ada Foto</span>
                                                </div>
                                            </template>
                                        </div>
                                        <div class="w-full space-y-1.5">
                                            <label class="block text-[11px] font-bold text-slate-700">Unggah / Ganti Foto</label>
                                            <input type="file" x-ref="officialOrigInput" name="official_original_photos[{{ $key }}]" class="hidden" accept="image/jpeg,image/png,image/jpg,image/webp">
                                            <input 
                                                type="file" 
                                                x-ref="officialInput"
                                                name="official_photos[{{ $key }}]" 
                                                accept="image/jpeg,image/png,image/jpg,image/webp"
                                                @change="const input = $event.target; if (input.files && input.files[0] && $refs.officialOrigInput && typeof DataTransfer !== 'undefined') { const dt = new DataTransfer(); dt.items.add(input.files[0]); $refs.officialOrigInput.files = dt.files; } if (window.openPhotoCropper) { window.openPhotoCropper(input, (url) => { preview = url; isDeleted = false; }, 3/4); } else if (input.files[0]) { preview = URL.createObjectURL(input.files[0]); isDeleted = false; }"
                                                class="block w-full text-[11px] text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer"
                                            >
                                            <div class="flex flex-wrap items-center justify-between gap-2">
                                                <span class="text-[9.5px] text-slate-400">JPG, PNG, WEBP (maks 5MB) • Bisa di-crop</span>
                                                <button
                                                    type="button"
                                                    x-show="!isDeleted && preview"
                                                    x-cloak
                                                    @click="isDeleted = true; preview = ''; if ($refs.officialInput) $refs.officialInput.value = ''; if ($refs.officialOrigInput) $refs.officialOrigInput.value = '';"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-[10px] font-bold transition-colors cursor-pointer"
                                                >
                                                    <i class="fa-solid fa-trash-can text-[9px]"></i>
                                                    <span>Hapus Foto</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Detail Data Pejabat -->
                                    <div class="lg:col-span-8 space-y-3">
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                            <!-- Nama Lengkap Pejabat -->
                                            <div>
                                                <label class="block text-[11px] font-bold text-slate-700 mb-1">
                                                    Nama Lengkap & Gelar <span class="text-rose-500">*</span>
                                                </label>
                                                <input 
                                                    type="text" 
                                                    name="officials[{{ $key }}][name]" 
                                                    value="{{ old('officials.'.$key.'.name', $offItem['name'] ?? '') }}"
                                                    placeholder="Nama pejabat dan gelar..."
                                                    class="w-full px-3.5 py-2 rounded-xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-bold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none"
                                                >
                                            </div>

                                            <!-- Nomenklatur Jabatan -->
                                            <div>
                                                <label class="block text-[11px] font-bold text-slate-700 mb-1">
                                                    Nomenklatur Jabatan
                                                </label>
                                                <input 
                                                    type="text" 
                                                    name="officials[{{ $key }}][title]" 
                                                    value="{{ old('officials.'.$key.'.title', $offItem['title'] ?? '') }}"
                                                    placeholder="Contoh: Camat Kecamatan Mallusetasi"
                                                    class="w-full px-3.5 py-2 rounded-xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none"
                                                >
                                            </div>
                                        </div>

                                        <!-- Kategori / Peran -->
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Kategori / Peran Struktural</label>
                                            <input 
                                                type="text" 
                                                name="officials[{{ $key }}][role]" 
                                                value="{{ old('officials.'.$key.'.role', $offItem['role'] ?? $pos['badge']) }}"
                                                class="w-full px-3.5 py-2 rounded-xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none"
                                            >
                                        </div>

                                        <!-- Tugas Pokok -->
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Uraian Tugas Pokok</label>
                                            <textarea 
                                                name="officials[{{ $key }}][desc]" 
                                                rows="3" 
                                                placeholder="Tuliskan uraian tugas pokok pejabat..."
                                                class="w-full px-3.5 py-2 rounded-xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none leading-relaxed"
                                            >{{ old('officials.'.$key.'.desc', $offItem['desc'] ?? '') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Tombol Simpan Kartu 3 -->
                    <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <span class="text-[11px] text-slate-400 font-medium">Foto dan susunan 10 pejabat SOTK akan langsung tersinkron ke organogram publik</span>
                        <button 
                            type="submit" 
                            class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs transition-colors flex items-center justify-center gap-2 cursor-pointer self-end sm:self-auto"
                        >
                            <i class="fa-solid fa-floppy-disk text-xs"></i>
                            <span>Simpan Struktur Organisasi (SOTK)</span>
                        </button>
                    </div>
                </div>

                <!-- KARTU 4: SEJARAH & IKHTISAR WILAYAH -->
                <div 
                    class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-6"
                    x-data="{
                        preview: '{{ $profile->history_image ? asset($profile->history_image) : '' }}',
                        initialImage: '{{ $profile->history_image ? asset($profile->history_image) : '' }}',
                        isDeleted: false,
                        hasCustom: {{ !empty($profile->history_image) ? 'true' : 'false' }},
                        fileName: '',
                        handleFileSelect(event) {
                            const file = event.target.files[0];
                            if (file) {
                                this.preview = URL.createObjectURL(file);
                                this.fileName = file.name;
                                this.isDeleted = false;
                            }
                        },
                        clearPhoto() {
                            this.isDeleted = true;
                            this.preview = '';
                            this.fileName = '';
                            if (this.$refs.historyFileInput) {
                                this.$refs.historyFileInput.value = '';
                            }
                        },
                        cancelDelete() {
                            this.isDeleted = false;
                            this.preview = this.initialImage;
                        }
                    }"
                >
                    <!-- Header Kartu -->
                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <div>
                            <h3 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">
                                Sejarah Kecamatan Mallusetasi
                            </h3>
                            <p class="text-slate-500 text-xs mt-0.5">
                                Narasi asal-usul historis, foto dokumentasi wilayah, dan letak geografis perbatasan.
                            </p>
                        </div>
                        <span class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-scroll"></i>
                        </span>
                    </div>

                    <!-- Input Tersembunyi Penanda Hapus Foto -->
                    <input type="hidden" name="delete_history_image" :value="isDeleted ? '1' : '0'">

                    <!-- Bagian Upload, Edit, & Hapus Foto Sejarah -->
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-bold text-slate-700">
                                Foto Dokumentasi / Ilustrasi Sejarah
                            </label>
                            <span class="text-[11px] text-slate-400 font-medium">Tampil di bagian Sejarah Profil Publik</span>
                        </div>

                        <!-- Card Preview & Actions -->
                        <div class="p-5 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 space-y-4">
                            <div class="flex flex-col sm:flex-row gap-5 items-start sm:items-center">
                                
                                <!-- Area Preview Gambar -->
                                <div class="relative w-full sm:w-64 h-40 rounded-2xl overflow-hidden border-2 border-slate-200 bg-slate-100 shrink-0 shadow-xs flex items-center justify-center">
                                    <!-- Jika ada preview gambar aktif -->
                                    <template x-if="preview && !isDeleted">
                                        <div class="w-full h-full relative">
                                            <img :src="preview" alt="Foto Sejarah" class="w-full h-full object-cover">
                                            <div class="absolute top-2 left-2 px-2.5 py-0.5 rounded-full bg-slate-900/75 backdrop-blur-xs text-white text-[10px] font-bold">
                                                <span x-text="hasCustom && !fileName ? 'Foto Tersimpan' : 'Foto Baru Dipilih'"></span>
                                            </div>
                                        </div>
                                    </template>

                                    <!-- Jika ditandai dihapus -->
                                    <template x-if="isDeleted">
                                        <div class="flex flex-col items-center justify-center text-rose-500 p-4 text-center">
                                            <i class="fa-solid fa-trash-can text-3xl mb-1.5 opacity-80"></i>
                                            <span class="text-xs font-extrabold">Foto Ditandai Dihapus</span>
                                            <span class="text-[10px] text-slate-500 mt-0.5">Klik Simpan untuk memproses</span>
                                        </div>
                                    </template>

                                    <!-- Jika belum ada foto kustom -->
                                    <template x-if="!preview && !isDeleted">
                                        <div class="flex flex-col items-center justify-center text-slate-400 p-4 text-center">
                                            <i class="fa-regular fa-image text-3xl mb-1.5"></i>
                                            <span class="text-xs font-bold text-slate-600">Belum Ada Foto Khusus</span>
                                            <span class="text-[10px] text-slate-400 mt-0.5">Memakai foto default pesisir</span>
                                        </div>
                                    </template>
                                </div>

                                <!-- Kontrol Tombol Aksi (Unggah, Edit/Ganti, Hapus) -->
                                <div class="flex-1 space-y-3">
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">
                                            <span x-show="!isDeleted && (hasCustom || preview)">Kelola Foto Dokumentasi Sejarah</span>
                                            <span x-show="isDeleted">Foto Ditandai Dihapus</span>
                                            <span x-show="!isDeleted && !hasCustom && !preview">Unggah Foto Dokumentasi Baru</span>
                                        </div>
                                        <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                                            Gunakan foto arsip sejarah, pemandangan perbatasan Mallusetasi, atau gedung kantor. Format: JPG, JPEG, PNG, WEBP (maksimal 5 MB).
                                        </p>
                                    </div>

                                    <!-- Hidden File Input -->
                                    <input 
                                        type="file" 
                                        name="history_image" 
                                        x-ref="historyFileInput"
                                        accept="image/jpeg,image/png,image/jpg,image/webp"
                                        @change="handleFileSelect($event)"
                                        class="hidden"
                                    >

                                    <!-- Tombol-tombol Aksi -->
                                    <div class="flex flex-wrap items-center gap-2 pt-1">
                                        <!-- Tombol Unggah / Ganti Foto -->
                                        <button 
                                            type="button" 
                                            @click="$refs.historyFileInput.click()"
                                            class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs transition-colors flex items-center gap-2 cursor-pointer"
                                        >
                                            <i class="fa-solid fa-cloud-arrow-up text-xs"></i>
                                            <span x-text="hasCustom && !isDeleted ? 'Ganti / Edit Foto' : (fileName ? 'Ganti Foto Pilihan' : 'Unggah Foto Sejarah')"></span>
                                        </button>

                                        <!-- Tombol Hapus Foto (Jika ada foto aktif) -->
                                        <button 
                                            type="button" 
                                            x-show="(hasCustom || preview) && !isDeleted"
                                            @click="clearPhoto()"
                                            class="px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 font-bold text-xs transition-colors flex items-center gap-1.5 cursor-pointer"
                                            title="Hapus foto sejarah"
                                        >
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                            <span>Hapus Foto</span>
                                        </button>

                                        <!-- Tombol Batal Hapus jika user berubah pikiran sebelum disimpan -->
                                        <button 
                                            type="button" 
                                            x-show="isDeleted && hasCustom"
                                            @click="cancelDelete()"
                                            class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-colors flex items-center gap-1.5 cursor-pointer"
                                        >
                                            <i class="fa-solid fa-rotate-left text-xs"></i>
                                            <span>Batalkan Hapus</span>
                                        </button>

                                        <!-- Tombol Hapus Langsung Seketika (Direct Delete) -->
                                        @if(!empty($profile->history_image))
                                            <button 
                                                type="button"
                                                x-show="!isDeleted"
                                                @click="showConfirmModal({
                                                    title: 'Hapus Foto Sejarah Instansi',
                                                    message: 'Apakah Anda yakin ingin menghapus foto sejarah kantor camat ini langsung dari server? Tindakan ini bersifat permanen.',
                                                    confirmText: 'Ya, Hapus Foto',
                                                    confirmType: 'danger',
                                                    formAction: '{{ route('admin.profile.delete-history-image') }}',
                                                    formMethod: 'DELETE'
                                                })"
                                                class="px-3 py-2 text-[11px] text-slate-400 hover:text-rose-600 transition-colors font-medium flex items-center gap-1 cursor-pointer"
                                                title="Hapus permanen foto dari server langsung"
                                            >
                                                <i class="fa-solid fa-trash text-[10px]"></i>
                                                <span>(Hapus Langsung)</span>
                                            </button>
                                        @endif
                                    </div>

                                    <!-- Nama File Terpilih -->
                                    <template x-if="fileName">
                                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-blue-50 text-blue-700 text-[11px] font-semibold border border-blue-100">
                                            <i class="fa-solid fa-check text-[10px]"></i>
                                            <span class="truncate max-w-[220px]" x-text="fileName"></span>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Uraian Sejarah Textarea -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">
                            Uraian Sejarah Kecamatan
                        </label>
                        <textarea 
                            name="history" 
                            rows="6" 
                            class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none leading-relaxed"
                            placeholder="Tuliskan narasi asal-usul historis dan letak geografis Kecamatan Mallusetasi..."
                        >{{ old('history', $profile->history ?? "Kecamatan Mallusetasi merupakan salah satu wilayah strategis di bagian utara Kabupaten Barru, Sulawesi Selatan, yang berbatasan langsung dengan Kota Parepare. Secara historis, kawasan ini dikenal dengan pesona maritim Selat Makassar serta tanah subur di lereng perbukitan.\n\nNama Mallusetasi memiliki akar filosofis yang berkaitan erat dengan kehidupan masyarakat pesisir yang bersahaja, ulet, dan menghargai nilai persatuan gotong royong.") }}</textarea>
                    </div>

                    <!-- Tombol Simpan Kartu 4 -->
                    <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <span class="text-[11px] text-slate-400 font-medium">Foto dan narasi sejarah akan langsung terbarui di profil wilayah publik</span>
                        <button 
                            type="submit" 
                            class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs transition-colors flex items-center justify-center gap-2 cursor-pointer self-end sm:self-auto"
                        >
                            <i class="fa-solid fa-floppy-disk text-xs"></i>
                            <span>Simpan Sejarah Wilayah</span>
                        </button>
                    </div>
                </div>

                <!-- KARTU 5: STATISTIK DEMOGRAFI & WILAYAH -->
                <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-6">
                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <div>
                            <h3 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">
                                Statistik Demografi Kependudukan & Wilayah
                            </h3>
                            <p class="text-slate-500 text-xs mt-0.5">
                                Angka agregat kependudukan yang tampil pada kartu metrik dan grafik demografi.
                            </p>
                        </div>
                        <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-chart-column"></i>
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        <!-- Total Penduduk (Tidak bisa diedit / Cursor not-allowed) -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">Total Penduduk (Jiwa)</label>
                            <input type="hidden" name="total_population" :value="totalPopulation">
                            <input 
                                type="number" 
                                :value="totalPopulation"
                                readonly
                                disabled
                                tabindex="-1"
                                style="cursor: not-allowed;"
                                class="w-full px-4 py-3 rounded-2xl bg-slate-100/90 border border-slate-200 text-xs font-black text-slate-600 outline-none cursor-not-allowed select-none shadow-2xs"
                            >
                        </div>

                        <!-- Jumlah KK -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">Jumlah KK (Keluarga)</label>
                            <input 
                                type="number" 
                                name="total_families"
                                value="{{ old('total_families', $profile->total_families ?? 7420) }}" 
                                class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-bold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                            >
                        </div>

                        <!-- Luas Wilayah -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">Luas Wilayah (km&sup2;)</label>
                            <input 
                                type="number" 
                                step="0.01"
                                name="area_size"
                                value="{{ old('area_size', $profile->area_size ?? 165.20) }}" 
                                class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs font-bold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                            >
                        </div>

                        @php
                            $adminMale = (int) old('male_population', $profile->male_population ?? 12890);
                            $adminFemale = (int) old('female_population', $profile->female_population ?? 12780);
                            $adminGenderTotal = $adminMale + $adminFemale;
                            $adminMalePct = $adminGenderTotal > 0 ? number_format(($adminMale / $adminGenderTotal) * 100, 1, ',', '.') : '50,2';
                            $adminFemalePct = $adminGenderTotal > 0 ? number_format(($adminFemale / $adminGenderTotal) * 100, 1, ',', '.') : '49,8';
                        @endphp

                        <!-- Laki-laki -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">Penduduk Laki-laki (Jiwa)</label>
                            <input 
                                type="number" 
                                name="male_population"
                                value="{{ $adminMale }}" 
                                class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-blue-700 font-bold focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                            >
                            <span class="text-[10px] text-slate-400 mt-1 block">Proporsi: {{ $adminMalePct }}%</span>
                        </div>

                        <!-- Perempuan -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">Penduduk Perempuan (Jiwa)</label>
                            <input 
                                type="number" 
                                name="female_population"
                                value="{{ $adminFemale }}" 
                                class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-emerald-700 font-bold focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                            >
                            <span class="text-[10px] text-slate-400 mt-1 block">Proporsi: {{ $adminFemalePct }}%</span>
                        </div>

                        <!-- Wilayah Administrasi -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">Jumlah Wilayah Kerja</label>
                            <input 
                                type="text" 
                                value="8 (3 Kelurahan & 5 Desa)" 
                                readonly
                                class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs text-slate-600 font-semibold outline-none cursor-not-allowed"
                            >
                        </div>
                    </div>

                    <!-- Tombol Simpan Kartu 5 -->
                    <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <span class="text-[11px] text-slate-400 font-medium">Statistik agregat kependudukan akan langsung tampil di metrik publik</span>
                        <button 
                            type="submit" 
                            class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs transition-colors flex items-center justify-center gap-2 cursor-pointer self-end sm:self-auto"
                        >
                            <i class="fa-solid fa-floppy-disk text-xs"></i>
                            <span>Simpan Statistik Demografi</span>
                        </button>
                    </div>
                </div>

                <!-- KARTU 6: DAFTAR 8 DESA & KELURAHAN RESMI (3 KELURAHAN & 5 DESA) -->
                <div class="bg-white border border-slate-200/80 rounded-[32px] p-4 sm:p-6 lg:p-7 shadow-xs space-y-5">
                    <div class="border-b border-slate-100 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h3 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">
                                Data 8 Desa & Kelurahan Resmi
                            </h3>
                            <p class="text-slate-500 text-xs mt-0.5">
                                Sesuaikan nama pimpinan wilayah dan estimasi penduduk per desa/kelurahan.
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200 whitespace-nowrap [overflow-wrap:normal] [word-break:normal]">
                                3 Kelurahan (44,29%)
                            </span>
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap [overflow-wrap:normal] [word-break:normal]">
                                5 Desa (55,71%)
                            </span>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs table-auto">
                            <thead class="bg-[#0B2247] text-white uppercase text-[10px] font-bold">
                                <tr>
                                    <th class="py-2.5 px-3 rounded-l-xl w-14 min-w-[56px] text-center whitespace-nowrap tracking-normal" style="white-space: nowrap !important;">No</th>
                                    <th class="py-2.5 px-2 sm:px-3 whitespace-nowrap tracking-normal min-w-[130px]" style="white-space: nowrap !important;">Nama Wilayah</th>
                                    <th class="py-2.5 px-2 text-center whitespace-nowrap tracking-normal w-28 min-w-[100px]" style="white-space: nowrap !important;">Status</th>
                                    <th class="py-2.5 px-2 sm:px-3 whitespace-nowrap tracking-normal min-w-[160px]" style="white-space: nowrap !important;">Pimpinan Wilayah (Lurah / Kades)</th>
                                    <th class="py-2.5 px-2 sm:px-3 text-center sm:text-left whitespace-nowrap tracking-normal w-28 sm:w-32 min-w-[110px]" style="white-space: nowrap !important;">Estimasi (Jiwa)</th>
                                    <th class="py-2.5 px-2 sm:px-3 rounded-r-xl text-center whitespace-nowrap tracking-normal w-24 min-w-[85px]" style="white-space: nowrap !important;">Proporsi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($villages as $idx => $v)
                                    <tr class="hover:bg-slate-50/70 transition-colors">
                                        <td class="py-2.5 px-3 font-mono font-bold text-slate-400 whitespace-nowrap text-center text-xs" style="white-space: nowrap !important;">
                                            {{ sprintf('%02d', $idx + 1) }}
                                            <input type="hidden" name="villages[{{ $idx }}][id]" value="{{ $v->id }}">
                                        </td>
                                        <td class="py-2.5 px-2 sm:px-3 font-extrabold text-slate-900 whitespace-nowrap text-xs" style="white-space: nowrap !important;">
                                            {{ $v->type === 'Kelurahan' ? 'Kelurahan' : 'Desa' }} {{ $v->name }}
                                        </td>
                                        <td class="py-2.5 px-2 text-center whitespace-nowrap" style="white-space: nowrap !important;">
                                            <span class="inline-block px-2.5 py-1 rounded-md text-[10px] font-bold whitespace-nowrap {{ $v->type === 'Kelurahan' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}" style="white-space: nowrap !important;">
                                                {{ $v->type }}
                                            </span>
                                        </td>
                                        <td class="py-2.5 px-2 sm:px-3 min-w-[160px]">
                                            <input 
                                                type="text" 
                                                name="villages[{{ $idx }}][head_name]" 
                                                value="{{ old('villages.'.$idx.'.head_name', $v->head_name) }}"
                                                class="w-full px-2.5 py-1.5 rounded-lg bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 font-medium focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none"
                                                placeholder="Nama Lurah / Kades"
                                            >
                                        </td>
                                        <td class="py-2.5 px-2 sm:px-3 whitespace-nowrap" style="white-space: nowrap !important;">
                                            <input 
                                                type="number" 
                                                name="villages[{{ $idx }}][population_count]" 
                                                x-model.number="villages[{{ $idx }}].pop"
                                                @input="recalcTotalFromVillages()"
                                                value="{{ old('villages.'.$idx.'.population_count', $v->population_count) }}"
                                                class="w-20 sm:w-24 px-2 py-1.5 rounded-lg bg-[#F8FAFD] border border-slate-200/80 text-xs font-bold text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all outline-none text-center sm:text-left"
                                            >
                                        </td>
                                        <td class="py-2.5 px-2 sm:px-3 text-center font-mono font-bold text-slate-600 whitespace-nowrap text-xs" style="white-space: nowrap !important;" x-text="getVillagePct(villages[{{ $idx }}].pop) + '%'">
                                            @php
                                                $tot = $profile->total_population ?? 25670;
                                                $pct = $tot > 0 ? round(($v->population_count / $tot) * 100, 2) : 0;
                                            @endphp
                                            {{ number_format($pct, 2, ',', '.') }}%
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-slate-600 text-[11px] flex items-center justify-between">
                        <span>Total Akumulasi 8 Wilayah: <strong x-text="formatNumber(totalPopulation) + ' Jiwa'">{{ number_format($villages->sum('population_count'), 0, ',', '.') }} Jiwa</strong></span>
                        <span class="text-blue-600 font-bold">Sinkron 100% dengan Diagram Donut & Tabel Publik</span>
                    </div>

                    <!-- Tombol Simpan Kartu 6 -->
                    <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <span class="text-[11px] text-slate-400 font-medium">Estimasi penduduk desa & kelurahan akan langsung terupdate ke grafik</span>
                        <button 
                            type="submit" 
                            class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs transition-colors flex items-center justify-center gap-2 cursor-pointer self-end sm:self-auto"
                        >
                            <i class="fa-solid fa-floppy-disk text-xs"></i>
                            <span>Simpan Data Desa & Kelurahan</span>
                        </button>
                    </div>
                </div>

                <!-- Ringkasan Komposisi Wilayah & Bantuan FAQ -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- KARTU: PROPORSI WILAYAH & DEMOGRAFI -->
                    <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 shadow-xs space-y-4">
                        <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                            <h4 class="text-sm font-black text-slate-900 tracking-tight">Komposisi Wilayah</h4>
                            <span class="text-[10px] font-mono font-bold text-slate-500">8 Wilayah</span>
                        </div>

                        <div class="space-y-3">
                            <div class="p-3 rounded-2xl bg-blue-50/60 border border-blue-200/80 flex items-center justify-between">
                                <div>
                                    <div class="text-xs font-extrabold text-blue-900">3 Kelurahan</div>
                                    <div class="text-[10px] text-blue-700">Palanro, Mallawa, Bojo Baru</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-xs font-black text-blue-900 font-mono" x-text="formatNumber(kelurahanPop)">11.370</div>
                                    <div class="text-[10px] font-bold text-blue-600" x-text="getVillagePct(kelurahanPop) + '%'">44,29%</div>
                                </div>
                            </div>

                            <div class="p-3 rounded-2xl bg-emerald-50/60 border border-emerald-200/80 flex items-center justify-between">
                                <div>
                                    <div class="text-xs font-extrabold text-emerald-900">5 Desa</div>
                                    <div class="text-[10px] text-emerald-700">Cilellang, Nepo, Bojo, Kupa, Manuba</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-xs font-black text-emerald-900 font-mono" x-text="formatNumber(desaPop)">14.300</div>
                                    <div class="text-[10px] font-bold text-emerald-600" x-text="getVillagePct(desaPop) + '%'">55,71%</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- KARTU: KONEKSI FAQ & BANTUAN INFORMASI PUBLIK -->
                    <div class="bg-gradient-to-br from-[#0B2247] to-[#153460] rounded-[32px] p-6 text-white shadow-lg space-y-3 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[10px] font-extrabold uppercase tracking-wider text-sky-300 flex items-center gap-1.5">
                                    <i class="fa-regular fa-circle-question text-sky-400"></i> Bantuan &amp; FAQ
                                </span>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-sky-400/20 text-sky-200">Live di Profil</span>
                            </div>
                            <h4 class="text-sm font-black text-white tracking-tight">FAQ &amp; Bantuan Informasi Publik</h4>
                            <p class="text-slate-300 text-xs leading-relaxed mt-1">
                                Pertanyaan dan jawaban FAQ terhubung langsung ke section Bantuan Informasi di halaman Profil publik website.
                            </p>
                        </div>
                        <div class="pt-2 flex flex-col sm:flex-row gap-2">
                            <a 
                                href="{{ route('admin.faq') }}" 
                                class="flex-1 py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs text-center flex items-center justify-center gap-2 transition-all shadow-xs"
                            >
                                <i class="fa-solid fa-list-check text-xs"></i>
                                <span>Kelola Data FAQ</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- TOMBOL SIMPAN UTAMA -->
                <div class="pt-4 flex justify-end">
                    <button 
                        type="submit" 
                        class="px-8 py-4 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-black text-xs sm:text-sm shadow-lg shadow-blue-500/25 hover:shadow-xl transition-all flex items-center gap-2.5 cursor-pointer"
                    >
                        <i class="fa-solid fa-floppy-disk text-sm"></i>
                        <span>Simpan & Sinkronkan Perubahan Profil</span>
                    </button>
                </div>

            </div>

            <!-- Kolom Kanan: Status Publikasi & Ringkasan Struktur SOTK (4 Kolom) - Mengikuti Scrolling Konten Secara Sticky & Bisa Di-scroll Vertikal -->
            <div class="lg:col-span-4 min-w-0">
                <div 
                    id="sticky-profile-summary"
                    class="lg:sticky lg:top-24 space-y-6 z-10 lg:max-h-[calc(100vh-7rem)] lg:overflow-y-auto custom-card-scroll pr-1.5 pb-6 overscroll-auto"
                    style="position: -webkit-sticky; position: sticky; top: 6rem; overscroll-behavior: auto;"
                >
                    
                    <!-- KARTU 1: STATUS PUBLIKASI & TAUTAN CEPAT -->
                    <div class="bg-white border border-slate-200/80 rounded-[32px] p-5 sm:p-6 shadow-xs space-y-4 relative">
                        <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-circle-check text-emerald-600 text-xs"></i>
                                <h4 class="text-sm font-black text-slate-900 tracking-tight">Status Publikasi Profil</h4>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Aktif & Publik
                            </span>
                        </div>

                        <div class="p-3.5 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 space-y-2.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-500">Visibilitas Portal</span>
                                <span class="font-bold text-slate-800">Publik (Semua Warga)</span>
                            </div>
                            <div class="flex items-center justify-between text-xs pt-2 border-t border-slate-200/60">
                                <span class="text-slate-500">Status Sinkronisasi</span>
                                <span class="font-bold text-emerald-600 flex items-center gap-1.5">
                                    <i class="fa-solid fa-circle-check text-[11px]"></i>
                                    <span>Tersinkronisasi Realtime</span>
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-xs pt-2 border-t border-slate-200/60">
                                <span class="text-slate-500">Terakhir Diperbarui</span>
                                <span class="font-bold text-slate-700 font-mono">{{ $profile->updated_at ? $profile->updated_at->format('d M Y, H:i') : 'Baru saja' }}</span>
                            </div>
                        </div>

                        <!-- Tombol Simpan Cepat -->
                        <div class="space-y-2 pt-1">
                            <button 
                                type="submit" 
                                class="w-full py-3 px-4 rounded-2xl bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold text-xs shadow-md shadow-blue-500/20 hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer"
                            >
                                <i class="fa-solid fa-floppy-disk text-xs"></i>
                                <span>Simpan Perubahan Profil</span>
                            </button>

                            <p class="text-[11px] text-slate-400 text-center leading-relaxed">
                                Data yang disimpan akan langsung terbarui di website resmi kecamatan.
                            </p>
                        </div>
                    </div>

                    <!-- KARTU 2: RINGKASAN BAGAN ORGANOGRAM SOTK -->
                    <div id="card-susunan-sotk-summary" class="bg-white border border-slate-200/80 rounded-[32px] p-5 sm:p-6 shadow-xs space-y-3.5">
                        <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                            <div>
                                <h4 class="text-sm font-black text-slate-900 tracking-tight">Susunan SOTK Kecamatan</h4>
                                <p class="text-[10px] text-slate-400 mt-0.5">Struktur Organisasi & Tata Kerja</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-blue-50 text-blue-700 border border-blue-200 uppercase">
                                10 Pejabat
                            </span>
                        </div>

                        <div class="space-y-2 text-xs">
                            <!-- Pimpinan -->
                            <div class="p-2.5 rounded-xl bg-[#EEF4FB]/70 border border-blue-100 min-w-0">
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-blue-600">Pimpinan Utama</span>
                                    <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-blue-600 text-white">Eselon</span>
                                </div>
                                <div class="font-black text-slate-900 text-xs mt-1 break-words">{{ $officials['camat']['name'] ?? $profile->camat_name ?? 'ANDI SANDY MULAPUTRA, S.E., M.M.' }}</div>
                                <div class="text-[11px] text-slate-500 break-words">Camat Mallusetasi</div>
                            </div>

                            <!-- Sekcam -->
                            <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/80 min-w-0">
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Sekretariat</span>
                                    <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-slate-200 text-slate-700">Sekcam</span>
                                </div>
                                <div class="font-bold text-slate-900 text-xs mt-1 break-words">{{ $officials['sekcam']['name'] ?? $profile->sekcam_name ?? 'SYARIFUDDIN, S.T., M.M.' }}</div>
                                <div class="text-[11px] text-slate-500 break-words">Sekretaris Kecamatan</div>
                            </div>

                            <!-- 3 Sub Bagian -->
                            <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/80 min-w-0">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">3 Sub Bagian</div>
                                <ul class="text-[11px] text-slate-600 space-y-1">
                                    <li class="break-words">- Subag Umum & SDM: <strong>{{ $officials['subag_umum']['name'] ?? 'AHMAD RIFAI, S.Sos.' }}</strong></li>
                                    <li class="break-words">- Subag Keuangan: <strong>{{ $officials['subag_keuangan']['name'] ?? 'MILDA, S.Sos.' }}</strong></li>
                                    <li class="break-words">- Subag Program: <strong>{{ $officials['subag_program']['name'] ?? 'ABD. MALIK, S.Sos.' }}</strong></li>
                                </ul>
                            </div>

                            <!-- 4 Seksi Pelayanan -->
                            <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/80 min-w-0">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">4 Seksi Pelayanan</div>
                                <ul class="text-[11px] text-slate-600 space-y-1">
                                    <li class="break-words">- Kasi Pemerintahan: <strong>{{ $officials['seksi_pemerintahan']['name'] ?? 'RAHMAWATI, S.H.' }}</strong></li>
                                    <li class="break-words">- Kasi PMD: <strong>{{ $officials['seksi_pmd']['name'] ?? 'MUHAMMAD YUNUS, S.Sos.' }}</strong></li>
                                    <li class="break-words">- Kasi Trantibum: <strong>{{ $officials['seksi_trantibum']['name'] ?? 'ARHAM, S.Sos.' }}</strong></li>
                                    <li class="break-words">- Kasi Ekbang: <strong>{{ $officials['seksi_ekbang']['name'] ?? 'SURYANI, S.Sos.' }}</strong></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </form>

    <!-- Modal Ekspor Data Profil & Wilayah -->
    <div x-show="exportModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div @click.outside="exportModal = false" class="bg-white rounded-[28px] border border-slate-200 shadow-2xl p-6 sm:p-8 max-w-md w-full space-y-4">
            <h4 class="text-base font-extrabold text-slate-900">Ekspor Arsip Profil & Statistik Wilayah</h4>
            <p class="text-xs text-slate-500">Unduh data profil instansi, data kependudukan, dan data 8 desa/kelurahan Kecamatan Mallusetasi.</p>
            <div class="space-y-2">
                <select class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-700 outline-none">
                    <option>PDF Dokumen Resmi Profil Kecamatan (.pdf)</option>
                    <option>Microsoft Excel Data Demografi (.xlsx)</option>
                    <option>Format JSON Data Terpadu (.json)</option>
                </select>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="button" @click="exportModal = false" class="flex-1 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">Batal</button>
                <button type="button" @click="alert('Data profil dan statistik wilayah berhasil diekspor.'); exportModal = false;" class="flex-1 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-xs">Unduh Arsip</button>
            </div>
        </div>
    </div>

    <!-- Form Penghapusan Langsung Foto Sejarah -->
    <form id="quick-delete-history-photo-form" action="{{ route('admin.profile.delete-history-image') }}" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    <!-- Script Penjamin Sticky Sidebar 100% Height & Chaining Scroll ke Konten Utama -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const stickyEl = document.getElementById('sticky-profile-summary');
            if (stickyEl) {
                if (stickyEl.parentElement) {
                    stickyEl.parentElement.style.minHeight = '100%';
                }

                // Saat scrollbar pada card samping mentok ke bawah atau ke atas, teruskan scrolling ke halaman / card tengah
                stickyEl.addEventListener('wheel', function(e) {
                    const delta = e.deltaY;
                    if (!delta) return;

                    const maxScroll = stickyEl.scrollHeight - stickyEl.clientHeight;
                    if (maxScroll <= 0) {
                        window.scrollBy(0, delta);
                        e.preventDefault();
                        return;
                    }

                    if (delta > 0) {
                        // Scroll ke bawah
                        const remainingDown = maxScroll - stickyEl.scrollTop;
                        if (remainingDown <= 1) {
                            window.scrollBy(0, delta);
                            e.preventDefault();
                        } else if (delta > remainingDown) {
                            stickyEl.scrollTop = maxScroll;
                            window.scrollBy(0, delta - remainingDown);
                            e.preventDefault();
                        }
                    } else if (delta < 0) {
                        // Scroll ke atas
                        const remainingUp = stickyEl.scrollTop;
                        if (remainingUp <= 1) {
                            window.scrollBy(0, delta);
                            e.preventDefault();
                        } else if (Math.abs(delta) > remainingUp) {
                            stickyEl.scrollTop = 0;
                            window.scrollBy(0, delta + remainingUp);
                            e.preventDefault();
                        }
                    }
                }, { passive: false });
            }
        });
    </script>

    <!-- Modal Crop Foto Pejabat / Struktur Profil -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css">
    <script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>

    <div id="photoCropModal" class="fixed inset-0 z-[99999] hidden items-center justify-center p-4 bg-slate-950/75 backdrop-blur-xs" style="position: fixed; inset: 0;">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-2xl w-full overflow-hidden flex flex-col max-h-[90vh]">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-extrabold text-blue-600 uppercase tracking-wider">SESUAIKAN FOTO</span>
                    <h4 class="text-base font-black text-slate-900">Potong (Crop) Foto Profil Pejabat</h4>
                </div>
                <button type="button" id="cropCloseBtn" class="p-2 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="p-4 sm:p-6 bg-slate-900/95 flex-1 min-h-[280px] max-h-[55vh] flex items-center justify-center overflow-hidden">
                <img id="cropTargetImage" src="" alt="Crop Preview" class="max-w-full max-h-[50vh] block">
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5">
                        <span class="text-[11px] font-bold text-slate-500 mr-1">Rasio:</span>
                        <button type="button" data-crop-ratio="0.75" class="crop-ratio-btn px-2.5 py-1 rounded-lg text-[11px] font-bold bg-blue-600 text-white cursor-pointer">3:4 (Pas Foto)</button>
                        <button type="button" data-crop-ratio="1" class="crop-ratio-btn px-2.5 py-1 rounded-lg text-[11px] font-bold bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 cursor-pointer">1:1 (Persegi)</button>
                        <button type="button" data-crop-ratio="NaN" class="crop-ratio-btn px-2.5 py-1 rounded-lg text-[11px] font-bold bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 cursor-pointer">Bebas</button>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button type="button" id="cropRotateLeftBtn" class="px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-bold cursor-pointer" title="Putar Kiri 90°">
                            <i class="fa-solid fa-rotate-left"></i>
                        </button>
                        <button type="button" id="cropRotateRightBtn" class="px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-bold cursor-pointer" title="Putar Kanan 90°">
                            <i class="fa-solid fa-rotate-right"></i>
                        </button>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-2 pt-2 border-t border-slate-200/80">
                    <button type="button" id="cropCancelBtn" class="px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 text-xs font-bold cursor-pointer">
                        Batal
                    </button>
                    <button type="button" id="cropUseOriginalBtn" class="px-4 py-2.5 rounded-xl border border-blue-200 bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-bold cursor-pointer">
                        Gunakan Asli
                    </button>
                    <button type="button" id="cropApplyBtn" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm cursor-pointer">
                        <i class="fa-solid fa-crop-simple mr-1"></i> Terapkan Crop
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('photoCropModal');
            const targetImg = document.getElementById('cropTargetImage');
            const closeBtn = document.getElementById('cropCloseBtn');
            const cancelBtn = document.getElementById('cropCancelBtn');
            const useOriginalBtn = document.getElementById('cropUseOriginalBtn');
            const applyBtn = document.getElementById('cropApplyBtn');
            const rotateLeftBtn = document.getElementById('cropRotateLeftBtn');
            const rotateRightBtn = document.getElementById('cropRotateRightBtn');
            const ratioBtns = document.querySelectorAll('.crop-ratio-btn');

            let cropper = null;
            let activeInput = null;
            let activeCallback = null;
            let activeFile = null;

            function setRatioButtons(ratioVal) {
                ratioBtns.forEach(btn => {
                    const r = btn.getAttribute('data-crop-ratio');
                    const isActive = (String(ratioVal) === r) || (Number.isNaN(ratioVal) && r === 'NaN');
                    if (isActive) {
                        btn.className = 'crop-ratio-btn px-2.5 py-1 rounded-lg text-[11px] font-bold bg-blue-600 text-white cursor-pointer';
                    } else {
                        btn.className = 'crop-ratio-btn px-2.5 py-1 rounded-lg text-[11px] font-bold bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 cursor-pointer';
                    }
                });
            }

            function closeModal(clearInput) {
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                if (clearInput && activeInput) {
                    activeInput.value = '';
                }
                activeInput = null;
                activeCallback = null;
                activeFile = null;
            }

            window.openPhotoCropper = function (inputEl, onPreviewReady, defaultRatio = 0.75) {
                const file = inputEl && inputEl.files ? inputEl.files[0] : null;
                if (!file) return;

                if (typeof Cropper === 'undefined') {
                    if (typeof onPreviewReady === 'function') {
                        onPreviewReady(URL.createObjectURL(file));
                    }
                    return;
                }

                activeInput = inputEl;
                activeCallback = onPreviewReady;
                activeFile = file;

                const objectUrl = URL.createObjectURL(file);
                targetImg.src = objectUrl;
                modal.classList.remove('hidden');
                modal.classList.add('flex');

                if (cropper) {
                    cropper.destroy();
                }

                setRatioButtons(defaultRatio);
                cropper = new Cropper(targetImg, {
                    aspectRatio: defaultRatio,
                    viewMode: 1,
                    autoCropArea: 0.9,
                    responsive: true,
                    background: false,
                });
            };

            ratioBtns.forEach(btn => {
                btn.addEventListener('click', function () {
                    if (!cropper) return;
                    const raw = this.getAttribute('data-crop-ratio');
                    const ratio = raw === 'NaN' ? NaN : parseFloat(raw);
                    cropper.setAspectRatio(ratio);
                    setRatioButtons(ratio);
                });
            });

            rotateLeftBtn?.addEventListener('click', () => cropper && cropper.rotate(-90));
            rotateRightBtn?.addEventListener('click', () => cropper && cropper.rotate(90));

            closeBtn?.addEventListener('click', () => closeModal(true));
            cancelBtn?.addEventListener('click', () => closeModal(true));

            useOriginalBtn?.addEventListener('click', () => {
                if (activeFile && typeof activeCallback === 'function') {
                    activeCallback(URL.createObjectURL(activeFile));
                }
                closeModal(false);
            });

            applyBtn?.addEventListener('click', () => {
                if (!cropper || !activeInput || !activeFile) return;

                const canvas = cropper.getCroppedCanvas({
                    maxWidth: 1200,
                    maxHeight: 1600,
                    imageSmoothingEnabled: true,
                    imageSmoothingQuality: 'high',
                });

                if (!canvas) return;

                const mimeType = activeFile.type === 'image/png' ? 'image/png' : 'image/jpeg';
                canvas.toBlob((blob) => {
                    if (!blob) return;
                    const ext = mimeType === 'image/png' ? 'png' : 'jpg';
                    const baseName = activeFile.name.replace(/\.[^/.]+$/, '');
                    const croppedFile = new File([blob], baseName + '-cropped.' + ext, { type: mimeType });

                    if (typeof DataTransfer !== 'undefined') {
                        const dt = new DataTransfer();
                        dt.items.add(croppedFile);
                        activeInput.files = dt.files;
                    }

                    if (typeof activeCallback === 'function') {
                        activeCallback(URL.createObjectURL(croppedFile));
                    }
                    closeModal(false);
                }, mimeType, 0.92);
            });
        })();
    </script>

</div>
@endsection
