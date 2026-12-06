@extends('layouts.public')

@section('title', 'Riwayat - Pengaturan Akun')
@section('meta_description', 'Lihat riwayat lengkap permohonan surat online dan laporan pengaduan warga Anda di Kecamatan Mallusetasi.')
@section('meta_keywords', 'Riwayat Surat Online, Riwayat Pengaduan Warga, Akun Kecamatan Mallusetasi')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    
    {{-- Banner Atas Sesuai Mockup --}}
    @include('public.account._header', [
        'title' => 'Pengaturan / Riwayat',
        'subtitle' => 'Lihat riwayat permohonan surat dan laporan pengaduan masyarakat Anda.'
    ])

    {{-- Layout 2 Kolom --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        {{-- Kolom Kiri: Sidebar --}}
        <div class="lg:col-span-3">
            @include('public.account._sidebar')
        </div>

        {{-- Kolom Kanan: Konten Riwayat Asli dari Database --}}
        <div class="lg:col-span-9" data-aos="fade-left" data-aos-duration="700">
            <div 
                class="bg-white border border-slate-200/80 rounded-3xl p-6 sm:p-10 shadow-xs space-y-8"
                x-data="{
                    q: @js(request('q', '')),
                    type: @js(request('type', 'all')),
                    status: @js(request('status', 'all')),
                    loading: false,
                    timer: null,
                    abortCtrl: null,
                    buildUrl() {
                        const params = new URLSearchParams();
                        if (this.q && this.q.trim() !== '') params.set('q', this.q.trim());
                        if (this.type && this.type !== 'all') params.set('type', this.type);
                        if (this.status && this.status !== 'all') params.set('status', this.status);
                        const base = '{{ route('account.history') }}';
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
                            const nextContainer = doc.getElementById('history-results-container');
                            if (nextContainer && this.$refs.resultsContainer) {
                                this.$refs.resultsContainer.innerHTML = nextContainer.innerHTML;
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
                        this.type = 'all';
                        this.status = 'all';
                        this.liveFetch('{{ route('account.history') }}');
                    }
                }"
            >
                
                {{-- Header Box --}}
                <div>
                    <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest mb-1.5">
                        PENGATURAN AKUN
                    </div>
                    <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Riwayat Berkas & Pengaduan
                    </h3>
                    <p class="text-slate-500 text-xs sm:text-sm mt-1">
                        Daftar resmi berkas surat dan aspirasi masyarakat yang terhubung langsung dengan sistem kecamatan.
                    </p>
                </div>

                {{-- Filter & Live Search Bar --}}
                <form method="GET" action="{{ route('account.history') }}" @submit.prevent="liveFetch()" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                    <div class="sm:col-span-6 relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid text-xs" :class="loading ? 'fa-spinner fa-spin text-blue-600' : 'fa-magnifying-glass'"></i>
                        </div>
                        <input 
                            type="text" 
                            name="q"
                            x-model="q"
                            @input="onSearchInput()"
                            placeholder="Cari nama surat, kode tracking, atau nomor tiket..." 
                            class="w-full pl-9 pr-4 py-2.5 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                        >
                    </div>

                    <div class="sm:col-span-3">
                        <select name="type" x-model="type" @change="liveFetch()" class="w-full px-3.5 py-2.5 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-700 font-semibold outline-none focus:border-blue-600">
                            <option value="all">Semua Riwayat</option>
                            <option value="letters">Permohonan Surat</option>
                            <option value="complaints">Laporan Pengaduan</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <select name="status" x-model="status" @change="liveFetch()" class="w-full px-3.5 py-2.5 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-700 font-semibold outline-none focus:border-blue-600">
                            <option value="all">Semua Status</option>
                            <option value="pending">Menunggu</option>
                            <option value="processing">Diproses</option>
                            <option value="completed">Selesai</option>
                            <option value="rejected">Ditolak</option>
                        </select>
                    </div>

                    <div class="sm:col-span-1">
                        <button 
                            type="button"
                            x-show="q.trim() !== '' || type !== 'all' || status !== 'all'"
                            x-cloak
                            @click="resetFilters()"
                            class="w-full py-2.5 px-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-xs text-slate-700 font-semibold flex items-center justify-center transition-colors cursor-pointer"
                            title="Reset Pencarian"
                        >
                            <i class="fa-solid fa-rotate-left text-xs"></i>
                        </button>
                    </div>
                </form>

                <div 
                    id="history-results-container" 
                    x-ref="resultsContainer"
                    @click="const a = $event.target.closest('nav a[href]'); if (a) { $event.preventDefault(); liveFetch(a.href); }"
                    class="space-y-8"
                >

                {{-- ========================================================================= --}}
                {{-- BAGIAN 1: RIWAYAT PENGAJUAN SURAT                                         --}}
                {{-- ========================================================================= --}}
                @if(request('type', 'all') !== 'complaints')
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-sm">
                                <i class="fa-solid fa-file-signature"></i>
                            </span>
                            <h4 class="text-base font-extrabold text-slate-900">
                                Permohonan Surat Online ({{ $letters->total() }})
                            </h4>
                        </div>
                        <a href="{{ route('services.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800 flex items-center gap-1">
                            <span>Ajukan Surat Baru</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>

                    @forelse($letters as $letter)
                        <div class="border border-slate-200/90 rounded-2xl p-6 bg-white hover:border-blue-300 transition-all shadow-2xs">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-[#EEF4FB] text-blue-600 flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-file-lines text-base"></i>
                                    </div>
                                    <div>
                                        <h5 class="text-sm font-extrabold text-slate-900">
                                            {{ $letter->service_type_label }}
                                        </h5>
                                        <p class="text-[11px] text-slate-500 mt-0.5">
                                            Diajukan pada {{ $letter->created_at?->translatedFormat('d M Y, H:i') ?? '-' }} WITA
                                        </p>
                                    </div>
                                </div>
                                <div>
                                    @php
                                        $badgeCfg = match($letter->status) {
                                            'pending' => ['bg' => 'bg-amber-50 text-amber-700 border-amber-200', 'label' => 'Menunggu Verifikasi'],
                                            'processing' => ['bg' => 'bg-blue-50 text-blue-700 border-blue-200', 'label' => 'Sedang Diproses'],
                                            'completed' => ['bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'label' => 'Selesai Tanda Tangan Elektronik (Tanda Tangan Elektronik (TTE))'],
                                            'rejected' => ['bg' => 'bg-rose-50 text-rose-700 border-rose-200', 'label' => 'Ditolak'],
                                            default => ['bg' => 'bg-slate-50 text-slate-700 border-slate-200', 'label' => $letter->status],
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $badgeCfg['bg'] }}">
                                        {{ $badgeCfg['label'] }}
                                    </span>
                                </div>
                            </div>

                            <div class="border-t border-slate-100 my-3"></div>

                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                                <div class="sm:col-span-4">
                                    <div class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-0.5">
                                        KODE TRACKING
                                    </div>
                                    <div class="text-xs sm:text-sm font-mono font-bold text-blue-700">
                                        {{ $letter->tracking_code }}
                                    </div>
                                </div>
                                <div class="sm:col-span-5">
                                    <div class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-0.5">
                                        DESA / KELURAHAN ASAL
                                    </div>
                                    <div class="text-xs sm:text-sm font-semibold text-slate-800">
                                        {{ $letter->village?->type }} {{ $letter->village?->name ?? 'Kecamatan Mallusetasi' }}
                                    </div>
                                </div>
                                <div class="sm:col-span-3 flex sm:justify-end gap-2">
                                    <a 
                                        href="{{ route('services.track', ['code' => $letter->tracking_code]) }}" 
                                        class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs shadow-xs transition-all gap-1.5"
                                    >
                                        <i class="fa-solid fa-magnifying-glass text-[10px]"></i>
                                        <span>Lacak</span>
                                    </a>
                                    @if($letter->status === 'rejected')
                                        <a 
                                            href="{{ route('services.edit', ['code' => $letter->tracking_code]) }}" 
                                            class="inline-flex items-center justify-center px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs shadow-xs transition-all gap-1.5"
                                            title="Perbaiki permohonan surat yang ditolak"
                                        >
                                            <i class="fa-solid fa-pen-to-square text-xs"></i>
                                            <span>Perbaiki</span>
                                        </a>
                                    @endif
                                    @if($letter->status === 'completed' && $letter->pdf_file_path)
                                        <a 
                                            href="{{ route('services.download-pdf', ['tracking_code' => $letter->tracking_code]) }}" 
                                            class="inline-flex items-center justify-center px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs shadow-xs transition-all"
                                            title="Unduh Dokumen PDF Tanda Tangan Elektronik (TTE) Resmi"
                                        >
                                            <i class="fa-solid fa-download text-xs"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 rounded-2xl border border-dashed border-slate-200 text-center bg-slate-50/50">
                            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                <i class="fa-solid fa-file-circle-xmark text-lg"></i>
                            </div>
                            <h5 class="text-sm font-bold text-slate-700">Belum Ada Permohonan Surat</h5>
                            <p class="text-xs text-slate-400 max-w-sm mx-auto mt-1 mb-4">
                                Anda belum mengajukan permohonan surat administrasi kecamatan.
                            </p>
                            <a href="{{ route('services.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-xs">
                                <i class="fa-solid fa-plus text-xs"></i>
                                <span>Ajukan Surat Sekarang</span>
                            </a>
                        </div>
                    @endforelse

                    @if($letters->hasPages())
                        <div class="pt-2">
                            {{ $letters->links() }}
                        </div>
                    @endif
                </div>
                @endif

                {{-- ========================================================================= --}}
                {{-- BAGIAN 2: RIWAYAT PENGADUAN MASYARAKAT                                    --}}
                {{-- ========================================================================= --}}
                @if(request('type', 'all') !== 'letters')
                <div class="space-y-4 {{ request('type', 'all') === 'all' ? 'pt-4 border-t border-slate-100' : '' }}">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-sm">
                                <i class="fa-solid fa-bullhorn"></i>
                            </span>
                            <h4 class="text-base font-extrabold text-slate-900">
                                Laporan Pengaduan ({{ $complaints->total() }})
                            </h4>
                        </div>
                        <a href="{{ route('complaints.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800 flex items-center gap-1">
                            <span>Kirim Laporan Baru</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>

                    @forelse($complaints as $complaint)
                        <div class="border border-slate-200/90 rounded-2xl p-6 bg-white hover:border-amber-300 transition-all shadow-2xs">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-bullhorn text-base"></i>
                                    </div>
                                    <div>
                                        <h5 class="text-sm font-extrabold text-slate-900 line-clamp-1">
                                            {{ $complaint->category ?: 'Pengaduan Umum' }}
                                        </h5>
                                        <p class="text-[11px] text-slate-500 mt-0.5">
                                            Dilaporkan pada {{ $complaint->created_at?->translatedFormat('d M Y, H:i') ?? '-' }} WITA
                                        </p>
                                    </div>
                                </div>
                                <div>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $complaint->status_badge['class'] ?? 'bg-slate-50 text-slate-700 border-slate-200' }}">
                                        {{ $complaint->status_badge['label'] ?? $complaint->status }}
                                    </span>
                                </div>
                            </div>

                            <p class="text-xs text-slate-600 line-clamp-2 mb-3 bg-slate-50 p-3 rounded-xl border border-slate-100">
                                "{{ $complaint->review_content }}"
                            </p>

                            <div class="border-t border-slate-100 my-3"></div>

                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                                <div class="sm:col-span-4">
                                    <div class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-0.5">
                                        NOMOR TIKET
                                    </div>
                                    <div class="text-xs sm:text-sm font-mono font-bold text-amber-700">
                                        {{ $complaint->ticket_number }}
                                    </div>
                                </div>
                                <div class="sm:col-span-5">
                                    <div class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-0.5">
                                        LOKASI / WILAYAH
                                    </div>
                                    <div class="text-xs sm:text-sm font-semibold text-slate-800">
                                        {{ $complaint->village?->type }} {{ $complaint->village?->name ?? 'Mallusetasi' }}, {{ $complaint->location }}
                                    </div>
                                </div>
                                <div class="sm:col-span-3 flex sm:justify-end">
                                    <a 
                                        href="{{ route('complaints.index', ['ticket' => $complaint->ticket_number]) }}" 
                                        class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs shadow-xs transition-all gap-1.5"
                                    >
                                        <i class="fa-solid fa-magnifying-glass text-[10px]"></i>
                                        <span>Pantau</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 rounded-2xl border border-dashed border-slate-200 text-center bg-slate-50/50">
                            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                <i class="fa-solid fa-clipboard-check text-lg"></i>
                            </div>
                            <h5 class="text-sm font-bold text-slate-700">Belum Ada Riwayat Pengaduan</h5>
                            <p class="text-xs text-slate-400 max-w-sm mx-auto mt-1 mb-4">
                                Belum ada aspirasi atau pengaduan yang Anda laporkan melalui portal ini.
                            </p>
                            <a href="{{ route('complaints.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-xs">
                                <i class="fa-solid fa-pen-to-square text-xs"></i>
                                <span>Tulis Pengaduan</span>
                            </a>
                        </div>
                    @endforelse

                    @if($complaints->hasPages())
                        <div class="pt-2">
                            {{ $complaints->links() }}
                        </div>
                    @endif
                </div>
                @endif

                </div>

                {{-- Section Bawah: Pantau Semua Permohonan Sesuai Mockup --}}
                <div class="pt-4 border-t border-slate-100">
                    <h4 class="text-base font-extrabold text-slate-900 mb-1">
                        Integritas Pelayanan & Tanda Tangan Elektronik
                    </h4>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Seluruh permohonan surat diproses melalui tahapan verifikasi berkas hingga penerbitan Tanda Tangan Elektronik (TTE) resmi Camat Mallusetasi dengan kode QR terenkripsi yang dapat diverifikasi keasliannya secara publik.
                    </p>
                </div>

            </div>
        </div>

    </div>

</div>
@endsection
