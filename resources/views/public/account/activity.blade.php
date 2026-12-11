@extends('layouts.public')

@section('title', 'Riwayat Aktivitas - Pengaturan Akun')
@section('meta_description', 'Pantau catatan riwayat aktivitas masuk dan penggunaan akun Anda di layanan digital Kecamatan Mallusetasi.')
@section('meta_keywords', 'Riwayat Aktivitas Akun, Log Akses Warga, Portal Kecamatan Mallusetasi')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    
    {{-- Banner Atas --}}
    @include('public.account._header', [
        'title' => 'Pengaturan / Riwayat Aktivitas',
        'subtitle' => 'Tinjau aktivitas dan keamanan akses akun Anda secara real-time.'
    ])

    {{-- Layout 2 Kolom --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        {{-- Kolom Kiri: Sidebar --}}
        <div class="lg:col-span-3">
            @include('public.account._sidebar')
        </div>

        {{-- Kolom Kanan: Konten Riwayat Aktivitas dalam Bentuk Tabel --}}
        <div class="lg:col-span-9" data-aos="fade-left" data-aos-duration="700"
             x-data="{
                q: @js($search ?? ''),
                module: @js($filterModule ?? 'all'),
                loading: false,
                debounceTimer: null,
                onSearchInput() {
                    clearTimeout(this.debounceTimer);
                    this.debounceTimer = setTimeout(() => {
                        this.liveFetch();
                    }, 350);
                },
                async liveFetch(customUrl = null) {
                    this.loading = true;
                    try {
                        let url = customUrl;
                        if (!url) {
                            const params = new URLSearchParams();
                            if (this.q.trim() !== '') params.set('q', this.q.trim());
                            if (this.module && this.module !== 'all') params.set('module', this.module);
                            url = '{{ route('account.activity') }}' + (params.toString() ? '?' + params.toString() : '');
                        }
                        const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                        const html = await res.text();
                        const doc = new DOMParser().parseFromString(html, 'text/html');
                        const nextContent = doc.getElementById('activity-table-container');
                        const currentContent = document.getElementById('activity-table-container');
                        if (nextContent && currentContent) {
                            currentContent.innerHTML = nextContent.innerHTML;
                        }
                        window.history.replaceState({}, '', url);
                    } catch (e) {
                        console.error('Gagal memuat riwayat aktivitas:', e);
                    } finally {
                        this.loading = false;
                    }
                },
                resetFilters() {
                    this.q = '';
                    this.module = 'all';
                    this.liveFetch();
                }
             }">
            <div class="bg-white border border-slate-200/80 rounded-3xl p-6 sm:p-10 shadow-xs space-y-6">
                
                {{-- Header Box --}}
                <div class="border-b border-slate-100 pb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div>
                        <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest mb-1.5">
                            PENGATURAN AKUN
                        </div>
                        <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                            Riwayat Aktivitas
                        </h3>
                        <p class="text-slate-500 text-xs sm:text-sm mt-1">
                            Catatan aktivitas autentikasi, pembaruan profil, keamanan, pengajuan surat, dan pengaduan akun Anda.
                        </p>
                    </div>
                    <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-2xl bg-[#EEF4FB] text-blue-700 text-xs font-bold shrink-0 self-start sm:self-auto">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        <span>Total {{ $activities->total() }} Aktivitas</span>
                    </div>
                </div>

                {{-- Filter & Live Search Bar Full Layout --}}
                <form method="GET" action="{{ route('account.activity') }}" @submit.prevent="liveFetch()" class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center w-full">
                    <div class="flex-1 min-w-0 relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid text-xs" :class="loading ? 'fa-spinner fa-spin text-blue-600' : 'fa-magnifying-glass'"></i>
                        </div>
                        <input
                            type="text"
                            name="q"
                            x-model="q"
                            @input="onSearchInput()"
                            placeholder="Cari aktivitas, keterangan, kode tracking, atau IP..."
                            class="w-full pl-9 pr-4 py-2.5 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                        >
                    </div>

                    <div class="w-full sm:w-48 shrink-0">
                        <select name="module" x-model="module" @change="liveFetch()" class="w-full px-3.5 py-2.5 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-700 font-semibold outline-none focus:border-blue-600">
                            <option value="all">Semua Kategori</option>
                            <option value="Autentikasi">Autentikasi</option>
                            <option value="Profil">Profil</option>
                            <option value="Keamanan">Keamanan</option>
                            <option value="Notifikasi">Notifikasi</option>
                            <option value="Persuratan">Persuratan</option>
                            <option value="Pengaduan">Pengaduan</option>
                        </select>
                    </div>

                    <button
                        type="button"
                        x-show="q.trim() !== '' || module !== 'all'"
                        x-cloak
                        @click="resetFilters()"
                        class="w-full sm:w-auto py-2.5 px-3.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-xs text-slate-700 font-semibold flex items-center justify-center shrink-0 transition-colors cursor-pointer"
                        title="Reset Filter"
                    >
                        <i class="fa-solid fa-rotate-left text-xs"></i>
                    </button>
                </form>

                {{-- Tabel Riwayat Aktivitas --}}
                <div
                    id="activity-table-container"
                    @click="const a = $event.target.closest('nav a[href]'); if (a) { $event.preventDefault(); liveFetch(a.href); }"
                    class="transition-opacity duration-200"
                    :class="loading ? 'opacity-60' : 'opacity-100'"
                >
                    @if ($activities->count() > 0)
                        <div class="overflow-x-auto rounded-2xl border border-slate-200/80">
                            <table class="w-full text-left border-collapse min-w-[680px]">
                                <thead>
                                    <tr class="bg-slate-900 text-white text-[10px] font-extrabold uppercase tracking-wider">
                                        <th class="py-3.5 px-4">Waktu</th>
                                        <th class="py-3.5 px-4">Kategori</th>
                                        <th class="py-3.5 px-4">Aktivitas &amp; Keterangan</th>
                                        <th class="py-3.5 px-4">Perangkat / IP</th>
                                        <th class="py-3.5 px-4 text-right">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-xs">
                                    @foreach ($activities as $item)
                                        @php
                                            $mod = strtolower((string) $item->module);
                                            $badge = match ($mod) {
                                                'autentikasi' => ['bg' => 'bg-blue-50 text-blue-700 border-blue-200/70', 'icon' => 'fa-right-to-bracket'],
                                                'profil' => ['bg' => 'bg-amber-50 text-amber-700 border-amber-200/70', 'icon' => 'fa-user-pen'],
                                                'keamanan' => ['bg' => 'bg-rose-50 text-rose-700 border-rose-200/70', 'icon' => 'fa-shield-halved'],
                                                'notifikasi' => ['bg' => 'bg-violet-50 text-violet-700 border-violet-200/70', 'icon' => 'fa-bell'],
                                                'persuratan' => ['bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70', 'icon' => 'fa-file-signature'],
                                                'pengaduan' => ['bg' => 'bg-indigo-50 text-indigo-700 border-indigo-200/70', 'icon' => 'fa-bullhorn'],
                                                default => ['bg' => 'bg-slate-100 text-slate-700 border-slate-200', 'icon' => 'fa-circle-info'],
                                            };

                                            $stLower = strtolower((string) $item->status);
                                            $statusClass = match (true) {
                                                in_array($stLower, ['sukses', 'selesai', 'terkirim', 'berhasil']) => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
                                                in_array($stLower, ['diproses', 'menunggu']) => 'bg-amber-50 text-amber-700 border-amber-200/80',
                                                in_array($stLower, ['ditolak', 'gagal']) => 'bg-rose-50 text-rose-700 border-rose-200/80',
                                                default => 'bg-slate-100 text-slate-700 border-slate-200',
                                            };
                                        @endphp
                                        <tr class="hover:bg-[#F8FAFD] transition-colors align-top">
                                            <td class="py-3.5 px-4 whitespace-nowrap">
                                                <div class="font-bold text-slate-800">
                                                    {{ $item->created_at ? $item->created_at->translatedFormat('d M Y, H:i') : '-' }}
                                                </div>
                                                <div class="text-[11px] text-slate-400 mt-0.5">
                                                    {{ $item->created_at ? $item->created_at->diffForHumans() : '' }}
                                                </div>
                                            </td>
                                            <td class="py-3.5 px-4 whitespace-nowrap">
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border text-[11px] font-bold {{ $badge['bg'] }}">
                                                    <i class="fa-solid {{ $badge['icon'] }} text-[10px]"></i>
                                                    <span>{{ $item->module }}</span>
                                                </span>
                                            </td>
                                            <td class="py-3.5 px-4 max-w-md">
                                                <div class="font-extrabold text-slate-900 leading-snug">
                                                    {{ $item->action }}
                                                </div>
                                                <div class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                                                    {{ $item->description }}
                                                </div>
                                            </td>
                                            <td class="py-3.5 px-4 whitespace-nowrap">
                                                <div class="font-semibold text-slate-700">
                                                    {{ $item->device }}
                                                </div>
                                                <div class="text-[11px] text-slate-400 font-mono mt-0.5">
                                                    {{ $item->ip_address }}
                                                </div>
                                            </td>
                                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full border text-[11px] font-bold {{ $statusClass }}">
                                                    {{ $item->status }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if ($activities->hasPages())
                            <div class="pt-5">
                                {{ $activities->links() }}
                            </div>
                        @endif
                    @else
                        <div class="rounded-2xl border border-dashed border-slate-200 bg-[#F8FAFD] p-10 text-center space-y-3">
                            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto text-lg">
                                <i class="fa-solid fa-clock-rotate-left"></i>
                            </div>
                            <h4 class="text-sm font-extrabold text-slate-800">Belum Ada Catatan Aktivitas</h4>
                            <p class="text-xs text-slate-500 max-w-md mx-auto leading-relaxed">
                                @if (!empty($search) || (!empty($filterModule) && $filterModule !== 'all'))
                                    Tidak ditemukan riwayat aktivitas yang sesuai dengan kata kunci atau kategori yang dipilih.
                                @else
                                    Setiap aktivitas login, pembaruan profil, pengaturan notifikasi, keamanan 2FA, pengajuan surat, dan pengaduan akan otomatis tercatat di tabel ini.
                                @endif
                            </p>
                        </div>
                    @endif
                </div>

            </div>
        </div>

    </div>

</div>
@endsection
