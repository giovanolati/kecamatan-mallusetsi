@extends('layouts.admin')

@section('title', 'Log Aktivitas')
@section('page_title', 'Log Aktivitas')
@section('page_subtitle', 'Audit Trail Sistem')

@section('content')
<div class="space-y-8">

    <!-- ============================================================ -->
    <!-- 1. BANNER LOG AKTIVITAS & AUDIT TRAIL                        -->
    <!-- ============================================================ -->
    <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs relative overflow-hidden" data-aos="fade-down" data-aos-duration="700">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            
            <div class="space-y-3">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#EEF4FB] text-blue-600 font-extrabold text-xs">
                    <i class="fa-solid fa-clock-rotate-left text-xs"></i>
                    <span>AUDIT TRAIL & SISTEM KEAMANAN</span>
                </div>
                
                <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                    Log Aktivitas & Audit Trail
                </h2>
                
                <p class="text-slate-500 text-sm max-w-2xl font-normal leading-relaxed">
                    Pencatatan riwayat kronologis seluruh peristiwa otentikasi akun, verifikasi dokumen kependudukan, pengesahan Tanda Tangan Elektronik (TTE), dan perubahan konfigurasi sistem secara otomatis.
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 shrink-0">
                <div class="p-3.5 rounded-2xl bg-[#F8FAFD] border border-blue-100 flex items-center gap-2.5 text-xs font-bold text-slate-800">
                    <i class="fa-regular fa-calendar text-blue-600 text-sm"></i>
                    <span>{{ now()->translatedFormat('d F Y') }}</span>
                </div>

                <a 
                    href="{{ route('admin.logs.export') }}"
                    class="px-6 py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 flex items-center gap-2 transition-all cursor-pointer"
                >
                    <i class="fa-solid fa-cloud-arrow-down"></i>
                    <span>Ekspor Log Audit (CSV)</span>
                </a>
            </div>

        </div>
    </div>

    <!-- ============================================================ -->
    <!-- 2. 4 KARTU METRIK STATISTIK LOG                              -->
    <!-- ============================================================ -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" data-aos="fade-up">
        @include('admin.partials.stat-card', [
            'title' => 'Total Log Hari Ini',
            'value' => (string) $totalToday,
            'subtitle' => 'Peristiwa sistem tercatat hari ini',
            'icon' => 'fa-solid fa-list-check',
            'color' => 'blue',
            'link' => route('admin.logs')
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Tingkat Keberhasilan',
            'value' => $successRate,
            'subtitle' => 'Operasi normal tanpa kendala',
            'icon' => 'fa-solid fa-circle-check',
            'color' => 'emerald',
            'trend' => $successRate,
            'trendUp' => true,
            'link' => route('admin.logs')
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Percobaan Gagal / Perhatian',
            'value' => str_pad((string) $failedAttempts, 2, '0', STR_PAD_LEFT),
            'subtitle' => 'Catatan error atau peringatan',
            'icon' => 'fa-solid fa-shield-virus',
            'color' => 'amber',
            'badge' => $failedAttempts == 0 ? 'Aman' : 'Perlu Pantau',
            'link' => route('admin.logs')
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Pengesahan Tanda Tangan Elektronik (TTE)',
            'value' => (string) $tteCount,
            'subtitle' => 'Dokumen resmi disahkan Camat',
            'icon' => 'fa-solid fa-signature',
            'color' => 'indigo',
            'link' => route('admin.logs')
        ])
    </div>

    <!-- ============================================================ -->
    <!-- ============================================================ -->
    <!-- 3. TABEL AUDIT LOG AKTIVITAS SISTEM (LIVE SEARCH)            -->
    <!-- ============================================================ -->
    <div
        class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs space-y-6"
        data-aos="fade-up"
        x-data="{
            q: @js((string) request('q', '')),
            module: @js((string) request('module', 'all')),
            loading: false,
            timer: null,
            abortCtrl: null,
            buildUrl() {
                const params = new URLSearchParams();
                if (this.q.trim() !== '') params.set('q', this.q.trim());
                if (this.module && this.module !== 'all') params.set('module', this.module);
                const base = '{{ route('admin.logs') }}';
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
                    const nextContainer = doc.getElementById('logs-table-container');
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
                this.module = 'all';
                this.liveFetch('{{ route('admin.logs') }}');
            }
        }"
    >
        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                    Catatan Audit Trail
                </h3>
                <p class="text-slate-500 text-xs sm:text-sm mt-0.5">
                    Urutan aktivitas kronologis dari seluruh modul aplikasi.
                </p>
            </div>

            <!-- Form Live Search & Filter Modul -->
            <form method="GET" action="{{ route('admin.logs') }}" @submit.prevent="liveFetch()" class="flex flex-wrap items-center gap-2.5">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid text-xs" :class="loading ? 'fa-spinner fa-spin text-blue-600' : 'fa-magnifying-glass'"></i>
                    </div>
                    <input 
                        type="text" 
                        name="q"
                        x-model="q"
                        @input="onSearchInput()"
                        placeholder="Cari user, aktivitas, IP..." 
                        class="pl-9 pr-4 py-2.5 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 outline-none focus:border-blue-600 w-56 sm:w-64 transition-all"
                    >
                </div>
                <select 
                    name="module" 
                    x-model="module"
                    @change="liveFetch()"
                    class="px-4 py-2.5 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-700 font-semibold outline-none focus:border-blue-600 cursor-pointer"
                >
                    <option value="all">Semua Modul</option>
                    @foreach($modules as $m)
                        <option value="{{ $m }}" {{ request('module') === $m ? 'selected' : '' }}>{{ $m }}</option>
                    @endforeach
                    @if(!$modules->contains('Persuratan'))
                        <option value="Persuratan" {{ request('module') === 'Persuratan' ? 'selected' : '' }}>Persuratan</option>
                    @endif
                    @if(!$modules->contains('Tanda Tangan Elektronik (TTE) Elektronik'))
                        <option value="Tanda Tangan Elektronik (TTE) Elektronik" {{ request('module') === 'Tanda Tangan Elektronik (TTE) Elektronik' ? 'selected' : '' }}>Tanda Tangan Elektronik (TTE) Elektronik</option>
                    @endif
                    @if(!$modules->contains('Pengaduan'))
                        <option value="Pengaduan" {{ request('module') === 'Pengaduan' ? 'selected' : '' }}>Pengaduan</option>
                    @endif
                    @if(!$modules->contains('Kependudukan'))
                        <option value="Kependudukan" {{ request('module') === 'Kependudukan' ? 'selected' : '' }}>Kependudukan</option>
                    @endif
                    @if(!$modules->contains('Jadwal'))
                        <option value="Jadwal" {{ request('module') === 'Jadwal' ? 'selected' : '' }}>Jadwal</option>
                    @endif
                    @if(!$modules->contains('Pengaturan'))
                        <option value="Pengaturan" {{ request('module') === 'Pengaturan' ? 'selected' : '' }}>Pengaturan</option>
                    @endif
                </select>

                <button
                    type="button"
                    x-show="q.trim() !== '' || (module && module !== 'all')"
                    x-cloak
                    @click="resetFilters()"
                    class="w-9 h-9 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-slate-900 flex items-center justify-center text-xs transition-all cursor-pointer"
                    title="Reset Filter"
                    aria-label="Reset Filter"
                >
                    <i class="fa-solid fa-rotate-left"></i>
                </button>
            </form>
        </div>

        <div
            id="logs-table-container"
            x-ref="tableContainer"
            @click="const a = $event.target.closest('nav a[href]'); if (a) { $event.preventDefault(); liveFetch(a.href); }"
        >

        <!-- Tabel Log -->
        <div class="overflow-x-auto pt-2">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-[#0B1727] text-white uppercase tracking-wider font-bold text-[10px]">
                    <tr>
                        <th class="py-4 px-5 rounded-l-2xl">Waktu</th>
                        <th class="py-4 px-5">Aktor / Pengguna</th>
                        <th class="py-4 px-5">Modul</th>
                        <th class="py-4 px-5">Aktivitas & Rincian</th>
                        <th class="py-4 px-5">Alamat IP & Perangkat</th>
                        <th class="py-4 px-5 text-right rounded-r-2xl">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-5 font-mono text-[11px] text-slate-500 whitespace-nowrap">
                                {{ $log->created_at ? $log->created_at->format('d M Y H:i:s') : '-' }}
                            </td>
                            <td class="py-4 px-5 whitespace-nowrap">
                                <div class="font-extrabold text-slate-900">{{ $log->user_name }}</div>
                                <div class="text-[10px] text-blue-600 font-bold">{{ $log->user_role }}</div>
                            </td>
                            <td class="py-4 px-5">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                    {{ $log->module }}
                                </span>
                            </td>
                            <td class="py-4 px-5">
                                <div class="font-bold text-slate-900">{{ $log->action }}</div>
                                <div class="text-[11px] text-slate-500">{{ $log->description }}</div>
                            </td>
                            <td class="py-4 px-5 font-mono text-[11px] text-slate-600 whitespace-nowrap">
                                <div>{{ $log->ip_address }}</div>
                                <div class="text-[10px] text-slate-400 truncate max-w-[180px]">{{ $log->user_agent }}</div>
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                @if(strtolower($log->status) === 'sukses')
                                    <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Sukses
                                    </span>
                                @elseif(strtolower($log->status) === 'gagal')
                                    <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        Gagal
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        {{ $log->status }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-xs text-slate-500">
                                <i class="fa-solid fa-clock-rotate-left text-3xl text-slate-300 mb-2 block"></i>
                                Belum ada catatan aktivitas audit trail yang terekam atau sesuai filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($logs->hasPages())
            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                {{ $logs->links() }}
            </div>
        @endif
        </div>

    </div>

</div>
@endsection
