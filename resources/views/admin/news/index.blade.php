@extends('layouts.admin')

@section('title', 'Berita & Pengumuman')
@section('page_title', 'Berita & Pengumuman')
@section('page_subtitle', 'Kelola berita, pengumuman, dan dokumentasi kegiatan kecamatan')

@section('content')

<div class="space-y-8" data-aos="fade-up">

    <!-- ============================================================ -->
    <!-- 1. HEADER BERITA & PENGUMUMAN                                -->
    <!-- ============================================================ -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <!-- Sub-breadcrumb -->
            <div class="text-xs font-semibold text-slate-400 mb-1 flex items-center gap-1.5">
                <span>Dashboard</span>
                <span>/</span>
                <span>Konten</span>
                <span>/</span>
                <span class="text-slate-600">Berita &amp; Pengumuman</span>
            </div>

            <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                Berita &amp; Pengumuman
            </h2>
            <p class="text-slate-500 text-sm mt-1 max-w-2xl font-normal leading-relaxed">
                Kelola informasi, pengumuman, dan publikasi berita yang tampil di website Kecamatan Mallusetasi.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <!-- Pengaturan Rasio Gambar Berita -->
            <form method="POST" action="{{ route('admin.news.image-ratio') }}" class="flex items-center gap-2 bg-white border border-slate-200 rounded-2xl px-3.5 py-2 shadow-2xs">
                @csrf
                <label for="news_image_ratio" class="text-[11px] font-bold text-slate-600 whitespace-nowrap flex items-center gap-1.5">
                    <i class="fa-solid fa-crop-simple text-blue-600"></i>
                    <span>Rasio Gambar:</span>
                </label>
                <select name="news_image_ratio" id="news_image_ratio" onchange="this.form.submit()" class="text-xs font-bold text-slate-800 bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-1.5 outline-none focus:border-blue-600 cursor-pointer">
                    <option value="16:9" {{ ($newsImageRatio ?? '16:9') === '16:9' ? 'selected' : '' }}>16:9 (Default)</option>
                    <option value="4:3" {{ ($newsImageRatio ?? '16:9') === '4:3' ? 'selected' : '' }}>4:3 (Klasik)</option>
                    <option value="3:2" {{ ($newsImageRatio ?? '16:9') === '3:2' ? 'selected' : '' }}>3:2 (Foto)</option>
                    <option value="1:1" {{ ($newsImageRatio ?? '16:9') === '1:1' ? 'selected' : '' }}>1:1 (Persegi)</option>
                    <option value="21:9" {{ ($newsImageRatio ?? '16:9') === '21:9' ? 'selected' : '' }}>21:9 (Lebar)</option>
                </select>
            </form>

            <!-- Tombol Tulis Berita Baru Sesuai Mockup -->
            <a 
                href="{{ route('admin.news.create') }}" 
                class="px-6 py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 hover:shadow-lg transition-all flex items-center gap-2 shrink-0 w-fit"
            >
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Tulis Berita Baru</span>
            </a>
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- 2. 4 KARTU METRIK STATISTIK SESUAI MOCKUP                   -->
    <!-- ============================================================ -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" data-aos="fade-up">
        @include('admin.partials.stat-card', [
            'title' => 'Total Berita',
            'value' => $totalPosts ?? 0,
            'subtitle' => 'Semua publikasi',
            'icon' => 'fa-regular fa-newspaper',
            'color' => 'blue',
            'link' => route('admin.news.index')
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Dipublikasikan',
            'value' => $publishedPosts ?? 0,
            'subtitle' => 'Tampil di website',
            'icon' => 'fa-solid fa-circle-check',
            'color' => 'emerald',
            'badge' => 'Terbit',
            'link' => route('admin.news.index', ['status' => 'terbit'])
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Draft',
            'value' => $draftPosts ?? 0,
            'subtitle' => 'Belum diterbitkan',
            'icon' => 'fa-regular fa-file-lines',
            'color' => 'amber',
            'badge' => 'Draft',
            'link' => route('admin.news.index', ['status' => 'draft'])
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Kategori Berita',
            'value' => $categoriesCount ?? 0,
            'subtitle' => 'Kategori aktif',
            'icon' => 'fa-solid fa-tags',
            'color' => 'indigo',
            'link' => route('admin.news.index')
        ])
    </div>

    <!-- ============================================================ -->
    <!-- 3. SECTION DAFTAR BERITA & FILTER BAR                       -->
    <!-- ============================================================ -->
    <div 
        class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs space-y-6"
        x-data="{
            search: @js(request('search', '')),
            category: @js(request('category', '')),
            status: @js(request('status', '')),
            loading: false,
            timer: null,
            abortCtrl: null,
            buildUrl() {
                const params = new URLSearchParams();
                if (this.search && this.search.trim() !== '') params.set('search', this.search.trim());
                if (this.category && this.category !== '') params.set('category', this.category);
                if (this.status && this.status !== '') params.set('status', this.status);
                const base = '{{ route('admin.news.index') }}';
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
                    const nextContainer = doc.getElementById('news-table-container');
                    if (nextContainer && this.$refs.tableContainer) {
                        this.$refs.tableContainer.innerHTML = nextContainer.innerHTML;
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
                this.search = '';
                this.category = '';
                this.status = '';
                this.liveFetch('{{ route('admin.news.index') }}');
            }
        }"
    >
        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                    Daftar Berita &amp; Pengumuman
                </h3>
                <p class="text-slate-500 text-xs sm:text-sm mt-0.5">
                    Cari, edit, dan pantau status publikasi yang terhubung ke laman berita website.
                </p>
            </div>
        </div>

        <!-- Filter Bar Live Search -->
        <form method="GET" action="{{ route('admin.news.index') }}" @submit.prevent="liveFetch()" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            
            <!-- Search Input (5 Kolom) -->
            <div class="sm:col-span-5 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid text-xs" :class="loading ? 'fa-spinner fa-spin text-blue-600' : 'fa-magnifying-glass'"></i>
                </div>
                <input 
                    type="text" 
                    name="search"
                    x-model="search"
                    @input="onSearchInput()"
                    placeholder="Cari judul berita atau konten..." 
                    class="w-full pl-9 pr-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                >
            </div>

            <!-- Dropdown Kategori (3 Kolom) -->
            <div class="sm:col-span-3">
                <select name="category" x-model="category" @change="liveFetch()" class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-700 font-semibold outline-none focus:border-blue-600 cursor-pointer">
                    <option value="">Semua kategori</option>
                    @foreach(($categories ?? collect()) as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Dropdown Status (2 Kolom) -->
            <div class="sm:col-span-2">
                <select name="status" x-model="status" @change="liveFetch()" class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-700 font-semibold outline-none focus:border-blue-600 cursor-pointer">
                    <option value="">Semua status</option>
                    <option value="terbit">Terbit</option>
                    <option value="draft">Draft</option>
                </select>
            </div>

            <!-- Tombol Filter & Reset (2 Kolom) -->
            <div class="sm:col-span-2 flex items-center gap-2">
                <button type="submit" class="w-full py-3 px-4 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs transition-colors flex items-center justify-center gap-1.5 cursor-pointer">
                    <i class="fa-solid fa-filter text-xs"></i>
                    <span>Filter</span>
                </button>
                <button 
                    type="button" 
                    x-show="search.trim() !== '' || category !== '' || status !== ''"
                    x-cloak
                    @click="resetFilters()"
                    class="p-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition-colors cursor-pointer" 
                    title="Reset Filter"
                >
                    <i class="fa-solid fa-rotate-left"></i>
                </button>
            </div>

        </form>

        <div 
            id="news-table-container" 
            x-ref="tableContainer"
            @click="const a = $event.target.closest('nav a[href]'); if (a) { $event.preventDefault(); liveFetch(a.href); }"
        >
        <!-- Tabel Daftar Berita -->
        <div class="overflow-x-auto pt-2">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-[#0B1727] text-white uppercase tracking-wider font-bold text-[10px]">
                    <tr>
                        <th class="py-4 px-5 rounded-l-2xl w-24">Foto / Berita</th>
                        <th class="py-4 px-5">Judul dan ringkasan</th>
                        <th class="py-4 px-5">Pengupload</th>
                        <th class="py-4 px-5">Tanggal</th>
                        <th class="py-4 px-5">Status</th>
                        <th class="py-4 px-5 text-right rounded-r-2xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    
                    @forelse($posts as $post)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-5">
                                <div class="w-16 h-12 rounded-xl bg-slate-100 overflow-hidden border border-slate-200 shrink-0">
                                    <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                                </div>
                            </td>
                            <td class="py-4 px-5">
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-200">
                                        {{ $post->category }}
                                    </span>
                                    @if($post->has_supporting_images)
                                        <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-purple-700 bg-purple-50 border border-purple-200 px-2 py-0.5 rounded-md" title="Total Foto Slide & Galeri">
                                            <i class="fa-solid fa-images text-[9px]"></i> {{ $post->total_foto }} Foto Slide
                                        </span>
                                    @endif
                                </div>
                                <div class="font-extrabold text-slate-900 text-sm leading-snug">
                                    {{ $post->title }}
                                </div>
                                <div class="text-[11px] text-slate-500 mt-1 max-w-md line-clamp-1">
                                    {{ $post->ringkasan }}
                                </div>
                            </td>
                            <td class="py-4 px-5 text-slate-600 font-medium whitespace-nowrap">
                                {{ $post->author_name }}
                            </td>
                            <td class="py-4 px-5 text-slate-500 font-medium whitespace-nowrap">
                                {{ $post->published_at ? $post->published_at->translatedFormat('d M Y') : $post->created_at->translatedFormat('d M Y') }}
                            </td>
                            <td class="py-4 px-5 whitespace-nowrap">
                                @include('admin.partials.badge', [
                                    'status' => $post->is_published ? 'terbit' : 'draft',
                                    'label' => $post->is_published ? 'Terbit' : 'Draft'
                                ])
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('admin.news.edit', $post->id) }}" class="font-bold text-blue-600 hover:text-blue-700 text-xs">
                                        Edit
                                    </a>
                                    <button 
                                        type="button" 
                                        class="font-bold text-rose-600 hover:text-rose-700 text-xs cursor-pointer"
                                        @click="showConfirmModal({
                                            title: 'Hapus Artikel Berita',
                                            message: 'Apakah Anda yakin ingin menghapus artikel berita \'{{ addslashes($post->title) }}\'? Berita yang dihapus tidak dapat dipulihkan.',
                                            confirmText: 'Ya, Hapus Berita',
                                            confirmType: 'danger',
                                            formAction: '{{ route('admin.news.destroy', $post->id) }}',
                                            formMethod: 'DELETE'
                                        })"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center">
                                @include('admin.partials.empty-state', [
                                    'icon' => 'fa-regular fa-newspaper',
                                    'title' => 'Belum Ada Berita yang Sesuai',
                                    'description' => 'Gunakan tombol Tulis Berita Baru untuk menerbitkan artikel informasi pertama bagi warga.',
                                    'actionUrl' => route('admin.news.create'),
                                    'actionText' => 'Tulis Berita Baru',
                                    'compact' => true
                                ])
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        @if($posts->hasPages())
            <div class="pt-4 border-t border-slate-100">
                {{ $posts->links() }}
            </div>
        @endif
        </div>

    </div>

</div>
@endsection

