@extends('layouts.admin')

@section('title', 'Manajemen Destinasi Pariwisata')
@section('page_title', 'Destinasi Pariwisata')
@section('page_subtitle', 'Pengaturan data objek wisata, foto galeri slider, koordinat GPS, dan ulasan publik')

@section('content')
<div class="space-y-6" data-aos="fade-up">

    <!-- Header Section -->
    <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest mb-1 flex items-center gap-2">
                    <i class="fa-solid fa-umbrella-beach"></i>
                    <span>KONTEN WEBSITE / PARIWISATA</span>
                </div>
                <h3 class="text-2xl font-black text-slate-900 tracking-tight">Manajemen Destinasi Pariwisata Mallusetasi</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-2xl">
                    Kelola data destinasi wisata Kecamatan Mallusetasi, titik koordinat GPS peta interaktif, foto galeri slider, serta deskripsi yang diakses oleh masyarakat pada website publik.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a 
                    href="{{ route('admin.tourism.create') }}" 
                    class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-extrabold transition-all shadow-md shadow-blue-600/20 flex items-center gap-2 cursor-pointer"
                    title="Tambah Objek Wisata Baru"
                >
                    <i class="fa-solid fa-plus text-xs"></i>
                    <span>Tambah Objek Wisata</span>
                </a>

                <button 
                    type="button" 
                    @click="showConfirmModal({
                        title: 'Kembalikan ke Pengaturan Default?',
                        message: 'Kembalikan seluruh data destinasi wisata ke pengaturan bawaan?',
                        confirmText: 'Ya, Reset Default',
                        confirmType: 'warning',
                        formAction: '{{ route('admin.tourism.reset') }}',
                        formMethod: 'POST'
                    })"
                    class="px-4 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold transition-all flex items-center gap-2 cursor-pointer"
                    title="Reset ke data bawaan"
                >
                    <i class="fa-solid fa-rotate-left text-slate-400 text-xs"></i>
                    <span>Reset Default</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Ringkasan Statistik Destinasi Pariwisata -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" data-aos="fade-up">
        @include('admin.partials.stat-card', [
            'title' => 'Total Destinasi',
            'value' => $stats['total'],
            'subtitle' => 'Objek wisata terdaftar',
            'icon' => 'fa-solid fa-umbrella-beach',
            'color' => 'blue',
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Kategori Wisata',
            'value' => $stats['kategori_count'],
            'subtitle' => 'Ragam kategori destinasi',
            'icon' => 'fa-solid fa-layer-group',
            'color' => 'cyan',
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Galeri Foto',
            'value' => $stats['total_foto'],
            'subtitle' => 'Foto terdaftar di katalog',
            'icon' => 'fa-solid fa-images',
            'color' => 'indigo',
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Peta & GPS',
            'value' => $stats['terpetakan'],
            'subtitle' => 'Destinasi terpetakan',
            'icon' => 'fa-solid fa-map-location-dot',
            'color' => 'emerald',
            'trend' => 'Aktif',
            'trendUp' => true,
        ])
    </div>

    <!-- Tabel Daftar Objek Wisata -->
    <div 
        class="bg-white border border-slate-200/80 rounded-[32px] overflow-hidden shadow-xs"
        x-data="{
            q: @js(request('q', '')),
            desa: @js(request('desa', '')),
            loading: false,
            timer: null,
            abortCtrl: null,
            buildUrl() {
                const params = new URLSearchParams();
                if (this.q && this.q.trim() !== '') params.set('q', this.q.trim());
                if (this.desa && this.desa !== '') params.set('desa', this.desa);
                const base = '{{ route('admin.tourism.index') }}';
                const qs = params.toString();
                return qs ? `${base}?${qs}` : base;
            },
            async liveFetch(customUrl = null) {
                const targetUrl = customUrl || this.buildUrl();
                if (this.abortCtrl) this.abortCtrl.abort();
                this.abortCtrl = new AbortController();
                this.loading = true;
                try {
                    const res = await fetch(targetUrl, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        signal: this.abortCtrl.signal
                    });
                    if (!res.ok) return;
                    const html = await res.text();
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const nextContainer = doc.getElementById('tourism-table-container');
                    if (nextContainer && this.$refs.tableContainer) {
                        this.$refs.tableContainer.innerHTML = nextContainer.innerHTML;
                    }
                    const nextCount = doc.getElementById('tourism-total-count');
                    if (nextCount && this.$refs.totalCount) {
                        this.$refs.totalCount.innerHTML = nextCount.innerHTML;
                    }
                    window.history.replaceState({}, '', targetUrl);
                } catch (err) {
                    if (err.name !== 'AbortError') {
                        console.error('Live search error:', err);
                    }
                } finally {
                    this.loading = false;
                }
            },
            onSearchInput() {
                clearTimeout(this.timer);
                this.timer = setTimeout(() => this.liveFetch(), 250);
            },
            resetFilters() {
                this.q = '';
                this.desa = '';
                this.liveFetch('{{ route('admin.tourism.index') }}');
            }
        }"
    >
        <div class="p-6 border-b border-slate-100 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h4 class="text-lg font-black text-slate-900 tracking-tight">Daftar Objek Wisata Unggulan</h4>
                    <p class="text-xs text-slate-500">Kelola dan sesuaikan informasi detail tiap destinasi pariwisata.</p>
                </div>
                <span id="tourism-total-count" x-ref="totalCount" class="text-xs font-bold text-slate-400">Total: {{ $destinasiWisata->total() }} Destinasi</span>
            </div>

            <!-- Filter Bar Live Search (Full Layout) -->
            <form method="GET" action="{{ route('admin.tourism.index') }}" @submit.prevent="liveFetch()" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full">
                <div class="relative flex-1 min-w-0">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid text-xs" :class="loading ? 'fa-spinner fa-spin text-blue-600' : 'fa-magnifying-glass'"></i>
                    </div>
                    <input 
                        type="text" 
                        name="q"
                        x-model="q"
                        @input="onSearchInput()"
                        placeholder="Cari nama wisata, kategori, desa, atau lokasi..." 
                        class="w-full pl-9 pr-4 py-2.5 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                    >
                </div>

                <div class="w-full sm:w-64 shrink-0">
                    <select name="desa" x-model="desa" @change="liveFetch()" class="w-full px-3.5 py-2.5 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-700 font-semibold outline-none focus:border-blue-600 cursor-pointer">
                        <option value="">Semua Desa / Kelurahan</option>
                        @foreach(($villages ?? collect()) as $vil)
                            <option value="{{ $vil }}">{{ $vil }}</option>
                        @endforeach
                    </select>
                </div>

                <button 
                    type="button" 
                    x-show="q.trim() !== '' || desa !== ''"
                    x-cloak
                    @click="resetFilters()"
                    class="w-full sm:w-10 h-10 shrink-0 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition-colors flex items-center justify-center cursor-pointer" 
                    title="Reset Filter"
                    aria-label="Reset Filter"
                >
                    <i class="fa-solid fa-rotate-left"></i>
                </button>
            </form>
        </div>

        <div 
            id="tourism-table-container" 
            x-ref="tableContainer"
            @click="const a = $event.target.closest('nav a[href]'); if (a) { $event.preventDefault(); liveFetch(a.href); }"
        >
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-4 px-6">Objek Wisata</th>
                        <th class="py-4 px-6">Wilayah / Desa</th>
                        <th class="py-4 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($destinasiWisata as $wisata)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <!-- Kolom Objek Wisata (Foto & Nama) -->
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-16 h-12 rounded-xl overflow-hidden bg-slate-200 shrink-0 border border-slate-200 relative group">
                                        <img src="{{ $wisata['foto_utama'] }}" alt="{{ $wisata['nama'] }}" class="w-full h-full object-cover">
                                    </div>
                                    <div class="space-y-0.5">
                                        <div class="font-extrabold text-slate-900 text-sm hover:text-blue-600 transition-colors">
                                            {{ $wisata['nama'] }}
                                        </div>
                                        <div class="text-[11px] text-blue-600 font-semibold flex items-center gap-1">
                                            <i class="fa-solid fa-tag text-[9px]"></i>
                                            <span>{{ $wisata['kategori'] }}</span>
                                        </div>
                                        <div class="text-[10px] text-slate-400 italic truncate max-w-xs">
                                            "{{ $wisata['tagline'] }}"
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Wilayah / Desa -->
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 font-bold text-[11px]">
                                    {{ $wisata['desa'] }}
                                </span>
                                <div class="text-[10px] text-slate-400 mt-1 max-w-[220px] truncate" title="{{ $wisata['lokasi'] }}">
                                    {{ $wisata['lokasi'] }}
                                </div>
                            </td>

                            <!-- Aksi CRUD Lengkap -->
                            <td class="py-4 px-6 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <!-- Tombol Edit Informasi -->
                                    <a 
                                        href="{{ route('admin.tourism.edit', $wisata['slug']) }}" 
                                        class="px-3 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs transition-colors inline-flex items-center gap-1.5 shadow-2xs cursor-pointer"
                                        title="Ubah Data Objek Wisata"
                                    >
                                        <i class="fa-solid fa-pen-to-square text-[11px]"></i>
                                        <span>Kelola</span>
                                    </a>

                                    <!-- Tombol Hapus (Delete) -->
                                    <button 
                                        type="button" 
                                        @click="showConfirmModal({
                                            title: 'Hapus Objek Wisata',
                                            message: 'Apakah Anda yakin ingin menghapus objek wisata \'{{ addslashes($wisata['nama']) }}\' dari direktori pariwisata?',
                                            confirmText: 'Ya, Hapus Data',
                                            confirmType: 'danger',
                                            formAction: '{{ route('admin.tourism.destroy', $wisata['slug']) }}',
                                            formMethod: 'DELETE'
                                        })"
                                        class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition-colors inline-flex items-center gap-1.5 cursor-pointer"
                                        title="Hapus Objek Wisata"
                                    >
                                        <i class="fa-solid fa-trash-can text-[11px]"></i>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-12 px-6 text-center">
                                <div class="max-w-sm mx-auto space-y-3">
                                    <div class="w-14 h-14 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto text-2xl">
                                        <i class="fa-solid fa-umbrella-beach"></i>
                                    </div>
                                    <div class="text-sm font-bold text-slate-700">Belum Ada Objek Wisata Terdaftar</div>
                                    <p class="text-xs text-slate-400 leading-relaxed">
                                        Tambahkan tempat wisata baru sekarang atau gunakan tombol Reset Default untuk memuat daftar objek wisata rekomendasi.
                                    </p>
                                    <div class="pt-2 flex justify-center gap-2">
                                        <a 
                                            href="{{ route('admin.tourism.create') }}" 
                                            class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition-all"
                                        >
                                            + Tambah Objek Wisata Baru
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($destinasiWisata->hasPages())
            <div class="p-5 sm:p-6 border-t border-slate-100">
                {{ $destinasiWisata->links() }}
            </div>
        @endif
        </div>
    </div>

</div>
@endsection
