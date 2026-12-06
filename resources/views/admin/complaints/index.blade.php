@extends('layouts.admin')

@section('title', 'Pengaduan Masyarakat')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Dashboard')

@section('content')
<div class="space-y-8" x-data="{ detailModal: false, selectedComplaint: {} }">

    <!-- ============================================================ -->
    <!-- 1. BANNER ASPIRASI MASYARAKAT (SESUAI MOCKUP SCREENSHOT)     -->
    <!-- ============================================================ -->
    <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs relative overflow-hidden" data-aos="fade-down" data-aos-duration="700">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            
            <div class="space-y-3">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#EEF4FB] text-blue-600 font-extrabold text-xs">
                    <i class="fa-regular fa-comment-dots text-xs"></i>
                    <span>ASPIRASI MASYARAKAT</span>
                </div>
                
                <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                    Pengaduan Masyarakat
                </h2>
                
                <p class="text-slate-500 text-sm max-w-2xl font-normal leading-relaxed">
                    Tinjau laporan warga, lakukan verifikasi, dan kelola tindak lanjut secara transparan.
                </p>
            </div>

            <!-- Tanggal Sesuai Mockup -->
            <div class="p-3.5 rounded-2xl bg-[#F8FAFD] border border-blue-100 flex items-center gap-2.5 text-xs font-bold text-slate-800 shrink-0 self-start lg:self-center">
                <i class="fa-regular fa-calendar text-blue-600 text-sm"></i>
                <span>{{ now()->translatedFormat('d F Y') }}</span>
            </div>

        </div>
    </div>

    <!-- ============================================================ -->
    <!-- 2. 4 KARTU METRIK STATISTIK SESUAI MOCKUP                   -->
    <!-- ============================================================ -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" data-aos="fade-up">
        @include('admin.partials.stat-card', [
            'title' => 'Total pengaduan',
            'value' => $counts['all'] ?? 0,
            'subtitle' => 'Laporan masuk warga',
            'icon' => 'fa-regular fa-comment-dots',
            'color' => 'blue',
            'link' => route('admin.complaints.index')
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Menunggu verifikasi',
            'value' => $counts['unread'] ?? 0,
            'subtitle' => 'Perlu keputusan tindak lanjut',
            'icon' => 'fa-regular fa-clock',
            'color' => 'amber',
            'badge' => 'Perlu Keputusan',
            'link' => route('admin.complaints.index', ['status' => 'unread'])
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Dalam penanganan',
            'value' => $counts['read'] ?? 0,
            'subtitle' => 'Sedang ditindaklanjuti',
            'icon' => 'fa-solid fa-wave-square',
            'color' => 'indigo',
            'link' => route('admin.complaints.index', ['status' => 'read'])
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Selesai',
            'value' => $counts['followed_up'] ?? 0,
            'subtitle' => ($counts['followed_up'] ?? 0) > 0 ? 'Telah ditindaklanjuti' : 'Belum ada yang selesai',
            'icon' => 'fa-solid fa-circle-check',
            'color' => 'emerald',
            'trend' => 'Tuntas',
            'trendUp' => true,
            'link' => route('admin.complaints.index', ['status' => 'followed_up'])
        ])
    </div>

    <!-- ============================================================ -->
    <!-- 3. SECTION DAFTAR PENGADUAN & FILTER BAR                    -->
    <!-- ============================================================ -->
    <div 
        class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs space-y-6" 
        data-aos="fade-up"
        x-data="{
            q: @js(request('q', '')),
            status: @js(request('status', 'all')),
            category: @js(request('category', 'all')),
            loading: false,
            timer: null,
            abortCtrl: null,
            buildUrl() {
                const params = new URLSearchParams();
                if (this.q && this.q.trim() !== '') params.set('q', this.q.trim());
                if (this.status && this.status !== 'all') params.set('status', this.status);
                if (this.category && this.category !== 'all') params.set('category', this.category);
                const base = '{{ route('admin.complaints.index') }}';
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
                    const nextContainer = doc.getElementById('complaints-table-container');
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
                this.category = 'all';
                this.liveFetch('{{ route('admin.complaints.index') }}');
            }
        }"
    >
        
        <div>
            <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                Daftar pengaduan masyarakat
            </h3>
            <p class="text-slate-500 text-xs sm:text-sm mt-0.5">
                Kelola laporan masuk dan keputusan tindak lanjut secara transparan
            </p>
        </div>

        <!-- Filter Bar Live Search -->
        <form method="GET" action="{{ route('admin.complaints.index') }}" @submit.prevent="liveFetch()" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
            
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
                    placeholder="Cari nomor laporan, nama, atau lokasi..." 
                    class="w-full pl-9 pr-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                >
            </div>

            <!-- Dropdown Status (3 Kolom) -->
            <div class="lg:col-span-3">
                <select name="status" x-model="status" @change="liveFetch()" class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-700 font-semibold outline-none focus:border-blue-600 cursor-pointer">
                    <option value="all">Semua status</option>
                    <option value="unread">Menunggu Verifikasi</option>
                    <option value="read">Dalam Penanganan</option>
                    <option value="followed_up">Selesai Ditindaklanjuti</option>
                </select>
            </div>

            <!-- Dropdown Kategori (2 Kolom) -->
            <div class="lg:col-span-2">
                <select name="category" x-model="category" @change="liveFetch()" class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-700 font-semibold outline-none focus:border-blue-600 cursor-pointer">
                    <option value="all">Semua Kategori</option>
                    <option value="Pelayanan Publik">Pelayanan Publik</option>
                    <option value="Infrastruktur">Infrastruktur</option>
                    <option value="Penerangan">Penerangan (PJU)</option>
                    <option value="Kebersihan">Kebersihan</option>
                    <option value="Ketertiban">Ketertiban</option>
                    <option value="Bantuan Sosial">Bantuan Sosial</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <!-- Tombol Filter & Reset (2 Kolom) -->
            <div class="lg:col-span-2 flex items-center gap-2">
                <button type="submit" class="w-full py-3 px-4 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs transition-colors flex items-center justify-center gap-1.5 cursor-pointer">
                    <i class="fa-solid fa-filter text-xs"></i>
                    <span>Filter</span>
                </button>
                <button 
                    type="button" 
                    x-show="q.trim() !== '' || status !== 'all' || category !== 'all'"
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
            id="complaints-table-container" 
            x-ref="tableContainer"
            @click="const a = $event.target.closest('nav a[href]'); if (a) { $event.preventDefault(); liveFetch(a.href); }"
        >
        <!-- Tabel Pengaduan Warga (4 Kolom Bersih & Ringkas) -->
        <div class="overflow-x-auto w-full touch-pan-x pt-2">
            <table class="w-full min-w-[700px] text-left text-xs text-slate-700">
                <thead class="bg-[#0B1727] text-white uppercase tracking-wider font-bold text-[10px]">
                    <tr>
                        <th class="py-3.5 px-4 sm:py-4 sm:px-6 text-center rounded-l-2xl whitespace-nowrap">
                            <span class="inline-block lg:mr-10">Nomor &amp; Pelapor</span>
                        </th>
                        <th class="py-3.5 px-4 sm:py-4 sm:px-6 text-center whitespace-nowrap">
                            <span class="inline-block lg:mr-10">Kategori &amp; Wilayah</span>
                        </th>
                        <th class="py-3.5 px-4 sm:py-4 sm:px-6 text-center whitespace-nowrap">Status</th>
                        <th class="py-3.5 px-4 sm:py-4 sm:px-6 text-center rounded-r-2xl whitespace-nowrap">
                            <span class="inline-block lg:ml-10">Aksi</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($complaints as $item)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            {{-- Kolom 1: Nomor Tiket & Nama Pelapor --}}
                            <td class="py-3.5 px-4 sm:py-4 sm:px-6 align-top min-w-[190px] max-w-[240px]">
                                <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 mb-1">
                                    <span class="font-mono font-bold text-blue-600 text-xs">{{ $item->ticket_number }}</span>
                                    <span class="text-[10px] text-slate-400">({{ $item->created_at?->diffForHumans() ?? 'Baru saja' }})</span>
                                </div>
                                <div class="font-extrabold text-slate-900 text-xs sm:text-sm break-words leading-snug">
                                    {{ $item->sender_name }}
                                </div>
                                @if($item->phone)
                                    <div class="text-[11px] font-mono text-slate-500 flex items-center gap-1.5 mt-0.5 break-all">
                                        <i class="fa-brands fa-whatsapp text-emerald-600 text-xs shrink-0"></i>
                                        <span>{{ $item->phone }}</span>
                                    </div>
                                @endif
                            </td>

                            {{-- Kolom 2: Kategori & Wilayah Kejadian --}}
                            <td class="py-3.5 px-4 sm:py-4 sm:px-6 align-top min-w-[200px] max-w-[270px]">
                                <div class="mb-1.5">
                                    <span class="px-2.5 py-0.5 rounded-md text-[10px] font-extrabold bg-blue-50 text-blue-700 border border-blue-100 inline-block whitespace-normal break-words">
                                        {{ $item->category ?? 'Pengaduan Umum' }}
                                    </span>
                                </div>
                                <div class="text-xs font-semibold text-slate-800 flex items-start gap-1.5 break-words leading-snug">
                                    <i class="fa-solid fa-location-dot text-slate-400 text-[10px] mt-1 shrink-0"></i>
                                    <span class="break-words">{{ $item->village->type ?? '' }} {{ $item->village->name ?? 'Kec. Mallusetasi' }}</span>
                                </div>
                                @if($item->location)
                                    <div class="text-[11px] text-slate-500 break-words leading-relaxed mt-1" title="{{ $item->location }}">
                                        {{ $item->location }}
                                    </div>
                                @endif
                            </td>

                            {{-- Kolom 3: Status Pengaduan --}}
                            <td class="py-3.5 px-4 sm:py-4 sm:px-6 whitespace-nowrap align-top">
                                @include('admin.partials.badge', [
                                    'status' => $item->status,
                                    'text' => $item->status_badge['label'] ?? null
                                ])
                            </td>

                            {{-- Kolom 4: Aksi (View Detail & Tindak Lanjut) --}}
                            <td class="py-3.5 px-4 sm:py-4 sm:px-6 text-right whitespace-nowrap align-top">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <button 
                                        type="button" 
                                        @click="selectedComplaint = {{ json_encode([
                                            'id' => $item->id,
                                            'ticketNumber' => $item->ticket_number,
                                            'senderName' => $item->sender_name,
                                            'phone' => $item->phone ?? '-',
                                            'village' => ($item->village->type ?? '') . ' ' . ($item->village->name ?? 'Kecamatan Mallusetasi'),
                                            'location' => $item->location ?? '-',
                                            'category' => $item->category ?? 'Pengaduan Umum',
                                            'content' => $item->review_content,
                                            'status' => $item->status,
                                            'statusLabel' => $item->status_badge['label'] ?? $item->status,
                                            'createdAt' => $item->created_at?->translatedFormat('d F Y, H:i') . ' WITA',
                                            'hasEvidence' => !empty($item->evidence_photo),
                                            'evidenceUrl' => $item->evidence_photo ? $item->evidence_photo_url : null,
                                            'isPdf' => !empty($item->evidence_photo) && Str::endsWith(strtolower($item->evidence_photo), '.pdf'),
                                            'adminNotes' => $item->admin_notes ?? '',
                                            'showUrl' => route('admin.complaints.show', $item->id),
                                        ]) }}; detailModal = true" 
                                        class="min-h-[38px] sm:min-h-0 px-3.5 py-2.5 sm:py-2 rounded-xl bg-[#EEF4FB] hover:bg-blue-100 text-blue-700 font-bold text-xs transition-colors inline-flex items-center gap-1.5 cursor-pointer shadow-2xs"
                                        title="Buka View Detail Laporan"
                                    >
                                        <i class="fa-solid fa-eye text-xs"></i>
                                        <span>View Detail</span>
                                    </button>
                                    <a 
                                        href="{{ route('admin.complaints.show', $item->id) }}" 
                                        class="min-h-[38px] sm:min-h-0 px-3.5 py-2.5 sm:py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs transition-colors inline-flex items-center gap-1.5"
                                        title="Buka Halaman Tindak Lanjut & Keputusan"
                                    >
                                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                                        <span>Tindak Lanjut</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center">
                                @include('admin.partials.empty-state', [
                                    'icon' => 'fa-regular fa-comment-dots',
                                    'title' => 'Belum Ada Pengaduan Masyarakat',
                                    'description' => 'Laporan atau aspirasi yang dikirimkan warga dari portal publik akan otomatis terdaftar dan diproses di sini.',
                                    'compact' => true
                                ])
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($complaints->hasPages())
            <div class="pt-4 border-t border-slate-100">
                {{ $complaints->links() }}
            </div>
        @endif
        </div>

    </div>

    <!-- ============================================================ -->
    <!-- 4. MODAL VIEW DETAIL PENGADUAN MASYARAKAT                   -->
    <!-- ============================================================ -->
    <template x-teleport="body">
        <div 
            x-show="detailModal" 
            x-cloak 
            class="fixed inset-0 z-[99999] w-screen h-screen overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
            style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; width: 100vw; height: 100vh; z-index: 99999;"
            @keydown.escape.window="detailModal = false"
        >
        <div 
            @click.away="detailModal = false"
            x-show="detailModal"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform scale-95"
            x-transition:enter-end="opacity-100 transform scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 transform scale-100"
            x-transition:leave-end="opacity-0 transform scale-95"
            class="bg-white rounded-[32px] border border-slate-200 shadow-2xl max-w-2xl w-full p-6 sm:p-8 space-y-6 relative my-auto"
        >
            <!-- Modal Header -->
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-[#EEF4FB] text-blue-600 flex items-center justify-center text-lg shrink-0">
                        <i class="fa-regular fa-comment-dots"></i>
                    </div>
                    <div>
                        <div class="text-[10px] font-extrabold uppercase tracking-widest text-blue-600">
                            RINCIAN PENGADUAN WARGA
                        </div>
                        <h3 class="text-lg sm:text-xl font-black text-slate-900 font-mono" x-text="selectedComplaint.ticketNumber">
                        </h3>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <span 
                        class="px-3 py-1 rounded-full text-xs font-bold border"
                        :class="{
                            'bg-amber-50 text-amber-700 border-amber-200': selectedComplaint.status === 'unread',
                            'bg-blue-50 text-blue-700 border-blue-200': selectedComplaint.status === 'read',
                            'bg-emerald-50 text-emerald-700 border-emerald-200': selectedComplaint.status === 'followed_up'
                        }"
                        x-text="selectedComplaint.statusLabel"
                    ></span>
                    <button 
                        type="button" 
                        @click="detailModal = false"
                        class="w-9 h-9 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer"
                        title="Tutup Modal"
                    >
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>
            </div>

            <!-- Modal Content Grid -->
            <div class="space-y-5 text-xs text-slate-700 max-h-[60vh] overflow-y-auto pr-1">
                
                <!-- Identitas Pelapor Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-2xl bg-[#F8FAFD] border border-slate-200/80">
                    <div>
                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Nama Pelapor</div>
                        <div class="text-sm font-extrabold text-slate-900" x-text="selectedComplaint.senderName"></div>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Nomor WhatsApp</div>
                        <div class="text-xs font-mono font-bold text-slate-800 flex items-center gap-1.5 mt-0.5">
                            <i class="fa-brands fa-whatsapp text-emerald-600 text-sm"></i>
                            <span x-text="selectedComplaint.phone"></span>
                        </div>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Kategori</div>
                        <div class="mt-0.5">
                            <span class="px-2.5 py-0.5 rounded-md text-[11px] font-extrabold bg-blue-50 text-blue-700 border border-blue-100" x-text="selectedComplaint.category"></span>
                        </div>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Waktu Laporan</div>
                        <div class="text-xs text-slate-700 font-semibold mt-0.5" x-text="selectedComplaint.createdAt"></div>
                    </div>
                    <div class="sm:col-span-2 border-t border-slate-200/60 pt-2.5">
                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Wilayah & Lokasi Kejadian</div>
                        <div class="text-xs font-extrabold text-slate-900" x-text="selectedComplaint.village"></div>
                        <div class="text-[11px] text-slate-500 mt-0.5" x-text="selectedComplaint.location"></div>
                    </div>
                </div>

                <!-- Isi Laporan Lengkap -->
                <div class="space-y-1.5">
                    <div class="text-[11px] font-bold text-slate-600 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fa-solid fa-align-left text-blue-600"></i>
                        <span>Isi Laporan / Keluhan Warga:</span>
                    </div>
                    <div class="p-4 rounded-2xl bg-white border border-slate-200 text-slate-800 text-xs sm:text-sm leading-relaxed whitespace-pre-line shadow-2xs" x-text="selectedComplaint.content">
                    </div>
                </div>

                <!-- Lampiran Bukti Foto / Dokumen -->
                <template x-if="selectedComplaint.hasEvidence">
                    <div class="space-y-1.5">
                        <div class="text-[11px] font-bold text-slate-600 uppercase tracking-wider flex items-center gap-1.5">
                            <i class="fa-solid fa-paperclip text-blue-600"></i>
                            <span>Lampiran Bukti Pengaduan:</span>
                        </div>
                        <div class="border border-slate-200 rounded-2xl p-3 bg-slate-50/50">
                            <template x-if="selectedComplaint.isPdf">
                                <a :href="selectedComplaint.evidenceUrl" target="_blank" class="p-4 bg-white rounded-xl border border-slate-200 flex items-center justify-between hover:bg-slate-50 transition-colors">
                                    <div class="flex items-center gap-3">
                                        <i class="fa-solid fa-file-pdf text-3xl text-rose-600"></i>
                                        <div>
                                            <div class="font-bold text-xs text-slate-900">Dokumen Lampiran (PDF)</div>
                                            <div class="text-[11px] text-slate-400">Klik untuk membuka berkas</div>
                                        </div>
                                    </div>
                                    <i class="fa-solid fa-arrow-up-right-from-square text-xs text-blue-600"></i>
                                </a>
                            </template>
                            <template x-if="!selectedComplaint.isPdf">
                                <div>
                                    <img :src="selectedComplaint.evidenceUrl" alt="Foto Bukti" class="w-full max-h-56 object-cover rounded-xl border border-slate-200">
                                    <div class="text-center mt-2">
                                        <a :href="selectedComplaint.evidenceUrl" target="_blank" class="text-xs font-bold text-blue-600 hover:underline inline-flex items-center gap-1">
                                            <span>Buka Gambar Ukuran Penuh</span>
                                            <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                        </a>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                <!-- Catatan Tindak Lanjut Admin (Jika Ada) -->
                <template x-if="selectedComplaint.adminNotes && selectedComplaint.adminNotes.trim() !== ''">
                    <div class="p-4 rounded-2xl bg-blue-50/80 border border-blue-200 space-y-1">
                        <div class="text-[11px] font-bold text-blue-800 uppercase tracking-wider flex items-center gap-1.5">
                            <i class="fa-solid fa-clipboard-check"></i>
                            <span>Catatan Tindak Lanjut Petugas:</span>
                        </div>
                        <p class="text-xs text-slate-800 whitespace-pre-line leading-relaxed" x-text="selectedComplaint.adminNotes"></p>
                    </div>
                </template>

            </div>

            <!-- Modal Actions Footer -->
            <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                <button 
                    type="button" 
                    @click="detailModal = false"
                    class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-colors cursor-pointer"
                >
                    Tutup
                </button>
                <a 
                    :href="selectedComplaint.showUrl"
                    class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 transition-all inline-flex items-center gap-1.5"
                >
                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                    <span>Tindak Lanjut & Keputusan</span>
                </a>
            </div>
        </div>
        </div>
    </template>

</div>
@endsection

