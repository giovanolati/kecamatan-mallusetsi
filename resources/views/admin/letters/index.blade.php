@extends('layouts.admin')

@section('title', 'Pengajuan Surat')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Dashboard')

@section('content')
<div class="space-y-8" x-data="{ exportModal: false }">

    <!-- ============================================================ -->
    <!-- 1. BANNER LAYANAN ADMINISTRASI (SESUAI MOCKUP SCREENSHOT)    -->
    <!-- ============================================================ -->
    <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs relative overflow-hidden" data-aos="fade-down" data-aos-duration="700">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            
            <!-- Kolom Kiri: Sapaan & Deskripsi -->
            <div class="space-y-3">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#EEF4FB] text-blue-600 font-extrabold text-xs">
                    <i class="fa-regular fa-file-lines text-xs"></i>
                    <span>LAYANAN ADMINISTRASI & LOKET TATAP MUKA</span>
                </div>
                
                <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                    Pengajuan Surat
                </h2>
                
                <p class="text-slate-500 text-sm max-w-2xl font-normal leading-relaxed">
                    Kelola permohonan surat masuk, serta dampingi pendaftaran permohonan surat secara langsung bagi warga yang datang ke loket pelayanan Kantor Kecamatan Mallusetasi.
                </p>
            </div>

            <!-- Kolom Kanan: Tanggal & Aksi Tombol -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 shrink-0">
                <div class="p-3.5 rounded-2xl bg-[#F8FAFD] border border-blue-100 flex items-center gap-2.5 text-xs font-bold text-slate-800">
                    <i class="fa-regular fa-calendar text-blue-600 text-sm"></i>
                    <span>{{ now()->translatedFormat('d F Y') }}</span>
                </div>

                <div class="flex items-center gap-2.5">
                    <button 
                        type="button" 
                        @click="exportModal = true"
                        class="px-5 py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 flex items-center gap-2 transition-all"
                    >
                        <i class="fa-solid fa-cloud-arrow-down"></i>
                        <span>Ekspor</span>
                    </button>

                    <a 
                        href="{{ route('admin.letters.create') }}" 
                        class="px-5 py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 flex items-center gap-2 transition-all"
                        title="Pendaftaran permohonan surat melalui loket pelayanan tatap muka kantor kecamatan"
                    >
                        <i class="fa-solid fa-plus"></i>
                        <span>Daftarkan Surat di Loket</span>
                    </a>
                </div>
            </div>

        </div>
    </div>

    <!-- ============================================================ -->
    <!-- 2. 4 KARTU METRIK STATISTIK SESUAI MOCKUP                   -->
    <!-- ============================================================ -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" data-aos="fade-up">
        @include('admin.partials.stat-card', [
            'title' => 'Total pengajuan',
            'value' => number_format($counts['total']),
            'subtitle' => 'Seluruh permohonan surat',
            'icon' => 'fa-regular fa-file-lines',
            'color' => 'blue',
            'link' => route('admin.letters.index', array_merge(request()->except(['status', 'page']), ['status' => 'all']))
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Menunggu verifikasi',
            'value' => number_format($counts['pending']),
            'subtitle' => 'Perlu verifikasi dokumen',
            'icon' => 'fa-regular fa-square-check',
            'color' => 'amber',
            'badge' => 'Perlu Verifikasi',
            'link' => route('admin.letters.index', array_merge(request()->except(['status', 'page']), ['status' => 'pending']))
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Dalam proses',
            'value' => number_format($counts['processing']),
            'subtitle' => 'Sedang divalidasi',
            'icon' => 'fa-solid fa-wave-square',
            'color' => 'indigo',
            'trend' => 'Diproses',
            'trendUp' => true,
            'link' => route('admin.letters.index', array_merge(request()->except(['status', 'page']), ['status' => 'processing']))
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Surat diterbitkan',
            'value' => number_format($counts['completed']),
            'subtitle' => 'Selesai & bertanda Tanda Tangan Elektronik (TTE)',
            'icon' => 'fa-solid fa-check',
            'color' => 'emerald',
            'trend' => 'Selesai',
            'trendUp' => true,
            'link' => route('admin.letters.index', array_merge(request()->except(['status', 'page']), ['status' => 'completed']))
        ])
    </div>

    <!-- ============================================================ -->
    <!-- 3. SECTION DAFTAR PERMOHONAN SURAT & FILTER BAR            -->
    <!-- ============================================================ -->
    <div 
        class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs space-y-6" 
        data-aos="fade-up"
        x-data="{
            q: @js(request('q', '')),
            status: @js(request('status', 'all')),
            serviceType: @js(request('service_type', 'all')),
            period: @js(request('period', 'all_time')),
            loading: false,
            timer: null,
            abortCtrl: null,
            buildUrl() {
                const params = new URLSearchParams();
                if (this.q && this.q.trim() !== '') params.set('q', this.q.trim());
                if (this.status && this.status !== 'all') params.set('status', this.status);
                if (this.serviceType && this.serviceType !== 'all') params.set('service_type', this.serviceType);
                if (this.period && this.period !== 'all_time') params.set('period', this.period);
                const base = '{{ route('admin.letters.index') }}';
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
                    const nextContainer = doc.getElementById('letters-table-container');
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
                this.q = '';
                this.status = 'all';
                this.serviceType = 'all';
                this.period = 'all_time';
                this.liveFetch('{{ route('admin.letters.index') }}');
            }
        }"
    >
        
        <!-- Header Section -->
        <div>
            <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                Daftar Permohonan Surat & Verifikasi Dokumen
            </h3>
            <p class="text-slate-500 text-xs sm:text-sm mt-0.5">
                Periksa kelengkapan berkas warga, validasi data pemohon, dan terbitkan surat resmi bertanda tangan elektronik (TTE).
            </p>
        </div>

        <!-- Filter Bar Live Search -->
        <form method="GET" action="{{ route('admin.letters.index') }}" @submit.prevent="liveFetch()" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
            
            <!-- Search Input (5 Kolom) -->
            <div class="lg:col-span-5 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid text-xs" :class="loading ? 'fa-spinner fa-spin text-blue-600' : 'fa-magnifying-glass'"></i>
                </div>
                <input 
                    type="text" 
                    name="q"
                    x-model="q"
                    @input="onSearchInput()"
                    placeholder="Cari nama surat, nomor surat, kode tracking, atau pemohon..." 
                    class="w-full pl-9 pr-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                >
            </div>

            <!-- Dropdown Semua status (2 Kolom) -->
            <div class="lg:col-span-2">
                <select name="status" x-model="status" @change="liveFetch()" class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-700 font-semibold outline-none focus:border-blue-600">
                    <option value="all">Semua status</option>
                    <option value="pending">Menunggu Verifikasi</option>
                    <option value="processing">Dalam Proses</option>
                    <option value="completed">Surat Diterbitkan</option>
                    <option value="rejected">Ditolak</option>
                </select>
            </div>

            <!-- Dropdown Jenis surat (2 Kolom) -->
            <div class="lg:col-span-2">
                <select name="service_type" x-model="serviceType" @change="liveFetch()" class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-700 font-semibold outline-none focus:border-blue-600">
                    <option value="all">Semua jenis surat</option>
                    <option value="rekomendasi_nikah">Rekomendasi Nikah</option>
                    <option value="izin_fasilitas_umum">Izin Fasilitas Umum</option>
                </select>
            </div>

            <!-- Dropdown Periode (2 Kolom) -->
            <div class="lg:col-span-2">
                <select name="period" x-model="period" @change="liveFetch()" class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-700 font-semibold outline-none focus:border-blue-600">
                    <option value="all_time">Semua Waktu</option>
                    <option value="7d">Periode: 7 Hari</option>
                    <option value="30d">Periode: 30 Hari</option>
                    <option value="this_month">Bulan Ini</option>
                </select>
            </div>

            <!-- Tombol Reset / Cari (1 Kolom) -->
            <div class="lg:col-span-1">
                <button 
                    type="button"
                    x-show="q.trim() !== '' || status !== 'all' || serviceType !== 'all' || period !== 'all_time'"
                    x-cloak
                    @click="resetFilters()"
                    class="w-full py-3 px-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-xs text-slate-700 font-semibold flex items-center justify-center gap-1.5 transition-colors cursor-pointer" 
                    title="Reset Filter"
                >
                    <i class="fa-solid fa-rotate-left text-xs"></i>
                </button>
                <button 
                    type="submit"
                    x-show="q.trim() === '' && status === 'all' && serviceType === 'all' && period === 'all_time'"
                    class="w-full py-3 px-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 hover:bg-slate-100 text-xs text-slate-700 font-semibold flex items-center justify-center gap-1.5 transition-colors cursor-pointer" 
                    title="Cari"
                >
                    <i class="fa-solid fa-magnifying-glass text-xs text-slate-500"></i>
                </button>
            </div>

        </form>

        <div 
            id="letters-table-container" 
            x-ref="tableContainer"
            @click="const a = $event.target.closest('nav a[href]'); if (a) { $event.preventDefault(); liveFetch(a.href); }"
        >
        <!-- Tabel Antrean Surat -->
        <div class="overflow-x-auto pt-2">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-[#0B1727] text-white uppercase tracking-wider font-bold text-[10px]">
                    <tr>
                        <th class="py-4 px-5 text-center rounded-l-2xl">Kode Tracking</th>
                        <th class="py-4 px-5 text-center">
                            <span class="inline-block lg:mr-8">Nama Pemohon & NIK</span>
                        </th>
                        <th class="py-4 px-5 text-center">
                            <span class="inline-block lg:mr-8">Jenis Layanan Surat</span>
                        </th>
                        <th class="py-4 px-5 text-center">
                            <span class="inline-block lg:mr-6">Desa / Kelurahan</span>
                        </th>
                        <th class="py-4 px-5 text-center">Status</th>
                        <th class="py-4 px-5 text-center rounded-r-2xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($letters as $item)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-5 font-mono font-bold text-blue-600">
                                {{ $item->tracking_code }}
                            </td>
                            <td class="py-4 px-5">
                                <div class="font-extrabold text-slate-900 text-sm">{{ $item->applicant_name }}</div>
                                <div class="text-[11px] font-mono text-slate-400 mt-0.5">{{ $item->nik }}</div>
                            </td>
                            <td class="py-4 px-5 font-medium text-slate-800">
                                {{ $item->service_type_label }}
                            </td>
                            <td class="py-4 px-5 text-slate-600">
                                <span class="inline-block lg:ml-6">{{ $item->village->name ?? 'Kelurahan Palanro' }}</span>
                            </td>
                            <td class="py-4 px-5">
                                @include('admin.partials.badge', [
                                    'status' => $item->status,
                                    'text' => $item->status_badge['label'] ?? null
                                ])
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5 justify-end">
                                    @if($item->status === 'completed' || $item->pdf_file_path)
                                        <a 
                                            href="{{ route('admin.letters.download-pdf', $item->id) }}" 
                                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white font-bold text-xs border border-emerald-200 transition-colors shadow-xs"
                                            title="Unduh Berkas PDF Resmi Bertanda Tanda Tangan Elektronik (TTE)"
                                        >
                                            <i class="fa-solid fa-file-pdf"></i>
                                            <span>Unduh PDF</span>
                                        </a>
                                    @endif

                                    <a 
                                        href="{{ route('admin.letters.show', $item->id) }}" 
                                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl {{ $item->status === 'submitted' || $item->status === 'pending' ? 'bg-amber-500 hover:bg-amber-600' : 'bg-blue-600 hover:bg-blue-700' }} text-white font-bold text-xs shadow-xs transition-colors"
                                    >
                                        @if($item->status === 'submitted' || $item->status === 'pending')
                                            <i class="fa-regular fa-square-check"></i>
                                            <span>Verifikasi</span>
                                        @elseif($item->status === 'processing')
                                            <i class="fa-solid fa-pen-nib"></i>
                                            <span>Proses Tanda Tangan Elektronik (TTE)</span>
                                        @elseif($item->status === 'completed')
                                            <i class="fa-regular fa-eye"></i>
                                            <span>Detail</span>
                                        @else
                                            <i class="fa-regular fa-eye"></i>
                                            <span>Periksa</span>
                                        @endif
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center">
                                @include('admin.partials.empty-state', [
                                    'icon' => 'fa-regular fa-folder-open',
                                    'title' => 'Belum Ada Permohonan Surat Masuk',
                                    'description' => 'Permohonan surat dari warga atau pendaftaran langsung melalui loket kantor kecamatan akan tampil di tabel antrean ini.',
                                    'actionUrl' => route('admin.letters.create'),
                                    'actionText' => 'Bantu Daftarkan Surat di Loket',
                                    'compact' => true
                                ])
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($letters->hasPages())
            <div class="pt-4 border-t border-slate-100">
                {{ $letters->links() }}
            </div>
        @endif
        </div>

    </div>

    <!-- Modal Ekspor Berkas -->
    <div x-show="exportModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div @click.outside="exportModal = false" class="bg-white rounded-[28px] border border-slate-200 shadow-2xl p-6 sm:p-8 max-w-md w-full space-y-4">
            <h4 class="text-base font-extrabold text-slate-900">Ekspor Arsip Permohonan Surat</h4>
            <p class="text-xs text-slate-500">Pilih format unduhan data pelayanan administrasi kecamatan.</p>
            <div class="space-y-2">
                <select class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs">
                    <option>Microsoft Excel (.xlsx)</option>
                    <option>PDF Resmi (.pdf)</option>
                </select>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="button" @click="exportModal = false" class="flex-1 py-2.5 rounded-xl border text-xs font-bold">Batal</button>
                <button type="button" @click="alert('Data pengajuan surat diekspor.'); exportModal = false;" class="flex-1 py-2.5 rounded-xl bg-blue-600 text-white text-xs font-bold">Unduh</button>
            </div>
        </div>
    </div>

</div>
@endsection
