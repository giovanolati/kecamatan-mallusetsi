@extends('layouts.admin')

@section('title', 'Data Masyarakat')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Data Masyarakat')

@section('content')
<div class="space-y-8" x-data="{ 
    exportModal: false, 
    createModal: false, 
    createStatus: 'terverifikasi',
    detailModal: false, 
    editModal: false,
    ktpLightbox: false,
    selectedCitizen: {},
    editCitizen: {}
}" @keydown.escape.window="ktpLightbox = false">

    <!-- ============================================================ -->
    <!-- 1. BANNER DATABASE KEPENDUDUKAN (SESUAI MOCKUP SCREENSHOT)   -->
    <!-- ============================================================ -->
    <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs relative overflow-hidden" data-aos="fade-down" data-aos-duration="700">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            
            <div class="space-y-3">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#EEF4FB] text-blue-600 font-extrabold text-xs">
                    <i class="fa-solid fa-user-group text-xs"></i>
                    <span>DATABASE KEPENDUDUKAN</span>
                </div>
                
                <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                    Data Masyarakat
                </h2>
                
                <p class="text-slate-500 text-sm max-w-2xl font-normal leading-relaxed">
                    Direktori warga Kecamatan Mallusetasi yang terdaftar pada portal pelayanan digital kecamatan, memuat data kependudukan, wilayah domisili, dan status verifikasi akun.
                </p>
            </div>

            <!-- Tombol Aksi: Tanggal, Tambah Warga & Ekspor -->
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <div class="p-3.5 rounded-2xl bg-[#F8FAFD] border border-blue-100 flex items-center gap-2.5 text-xs font-bold text-slate-800">
                    <i class="fa-regular fa-calendar text-blue-600 text-sm"></i>
                    <span>{{ now()->translatedFormat('d F Y') }}</span>
                </div>

                <button 
                    type="button" 
                    @click="createModal = true"
                    class="px-5 py-3.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-500/20 flex items-center gap-2 transition-all cursor-pointer"
                >
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Tambah Warga</span>
                </button>

                <button 
                    type="button" 
                    @click="exportModal = true"
                    class="px-5 py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 flex items-center gap-2 transition-all cursor-pointer"
                >
                    <i class="fa-solid fa-cloud-arrow-down"></i>
                    <span>Ekspor data warga</span>
                </button>
            </div>

        </div>
    </div>

    <!-- ============================================================ -->
    <!-- 2. 4 KARTU METRIK STATISTIK REAL DARI DATABASE               -->
    <!-- ============================================================ -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" data-aos="fade-up">
        @include('admin.partials.stat-card', [
            'title' => 'Total masyarakat',
            'value' => number_format($stats['total'], 0, ',', '.'),
            'subtitle' => 'Data warga berakun terdaftar',
            'icon' => 'fa-solid fa-users',
            'color' => 'blue',
            'link' => route('admin.citizens')
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Sudah terverifikasi',
            'value' => number_format($stats['verified'], 0, ',', '.'),
            'subtitle' => 'Data valid & terverifikasi',
            'icon' => 'fa-solid fa-circle-check',
            'color' => 'emerald',
            'trend' => $stats['percent_valid'] . '% Valid',
            'trendUp' => true,
            'link' => route('admin.citizens', ['status' => 'terverifikasi'])
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Perlu validasi',
            'value' => number_format($stats['unverified'], 0, ',', '.'),
            'subtitle' => 'Menunggu periksa identitas',
            'icon' => 'fa-solid fa-triangle-exclamation',
            'color' => 'amber',
            'badge' => 'Perlu Validasi',
            'link' => route('admin.citizens', ['status' => 'perlu_validasi'])
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Pembaruan bulan ini',
            'value' => number_format($stats['monthly_updates'], 0, ',', '.'),
            'subtitle' => $stats['new_this_month'] . ' warga baru',
            'icon' => 'fa-regular fa-clock',
            'color' => 'indigo',
            'trend' => '+' . $stats['new_this_month'],
            'trendUp' => true,
            'link' => route('admin.citizens')
        ])
    </div>

    <!-- ============================================================ -->
    <!-- 3. DIREKTORI MASYARAKAT & KUALITAS DATA WARGA               -->
    <!-- ============================================================ -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Kolom Kiri: Direktori Masyarakat (8 Kolom) -->
        <div 
            class="lg:col-span-8 bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-6" 
            data-aos="fade-right"
            x-data="{
                q: @js(request('q', '')),
                status: @js(request('status', '')),
                village: @js(request('village', '')),
                loading: false,
                timer: null,
                abortCtrl: null,
                buildUrl() {
                    const params = new URLSearchParams();
                    if (this.q && this.q.trim() !== '') params.set('q', this.q.trim());
                    if (this.status && this.status !== '') params.set('status', this.status);
                    if (this.village && this.village !== '') params.set('village', this.village);
                    const base = '{{ route('admin.citizens') }}';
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
                        const nextContainer = doc.getElementById('citizens-table-container');
                        if (nextContainer && this.$refs.tableContainer) {
                            this.$refs.tableContainer.innerHTML = nextContainer.innerHTML;
                        }
                        const nextCount = doc.getElementById('citizens-total-count');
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
                    this.status = '';
                    this.village = '';
                    this.liveFetch('{{ route('admin.citizens') }}');
                }
            }"
        >
            
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                        Direktori masyarakat
                    </h3>
                    <p id="citizens-total-count" x-ref="totalCount" class="text-slate-500 text-xs sm:text-sm mt-0.5">
                        Menampilkan {{ $citizens->total() }} warga terdaftar di Kecamatan Mallusetasi
                    </p>
                </div>
            </div>

            <!-- Filter Bar Live Search -->
            <form method="GET" action="{{ route('admin.citizens') }}" @submit.prevent="liveFetch()" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full">
                <!-- Search Input -->
                <div class="relative flex-1 min-w-0">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid text-xs" :class="loading ? 'fa-spinner fa-spin text-blue-600' : 'fa-magnifying-glass'"></i>
                    </div>
                    <input 
                        type="text" 
                        name="q"
                        x-model="q"
                        @input="onSearchInput()"
                        placeholder="Cari nama, NIK, WhatsApp, email..." 
                        class="w-full pl-9 pr-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                    >
                </div>

                <!-- Dropdown Status Data -->
                <div class="w-full sm:w-48 shrink-0">
                    <select 
                        name="status"
                        x-model="status"
                        @change="liveFetch()"
                        class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-700 font-semibold outline-none focus:border-blue-600 cursor-pointer"
                    >
                        <option value="">Status: Semua</option>
                        <option value="terverifikasi">Terverifikasi</option>
                        <option value="perlu_validasi">Perlu Validasi</option>
                        <option value="perlu_perbaikan">Perlu Perbaikan</option>
                    </select>
                </div>

                <!-- Dropdown Desa / Kelurahan -->
                <div class="w-full sm:w-48 shrink-0">
                    <select 
                        name="village"
                        x-model="village"
                        @change="liveFetch()"
                        class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-700 font-semibold outline-none focus:border-blue-600 cursor-pointer"
                    >
                        <option value="">Wilayah: Semua</option>
                        @foreach($villagesList as $wil)
                            <option value="{{ $wil }}">
                                {{ in_array($wil, ['Bojo', 'Kupa', 'Manuba']) ? 'Desa' : 'Kel.' }} {{ $wil }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tombol Reset di Samping Filter -->
                <button 
                    type="button"
                    x-show="q.trim() !== '' || status !== '' || village !== ''"
                    x-cloak
                    @click="resetFilters()"
                    class="w-full sm:w-11 h-11 shrink-0 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition-colors flex items-center justify-center cursor-pointer"
                    title="Reset Filter"
                    aria-label="Reset Filter"
                >
                    <i class="fa-solid fa-rotate-left"></i>
                </button>
            </form>

            <div 
                id="citizens-table-container" 
                x-ref="tableContainer"
                @click="const a = $event.target.closest('nav a[href]'); if (a) { $event.preventDefault(); liveFetch(a.href); }"
            >
            <!-- Tabel Direktori Warga (3 Kolom Sesuai Permintaan) -->
            <div class="overflow-x-auto pt-2">
                <table class="w-full text-left text-xs text-slate-700">
                    <thead class="bg-[#0B1727] text-white uppercase tracking-wider font-bold text-[10px]">
                        <tr>
                            <th class="py-4 px-5 rounded-l-2xl">Nama Lengkap & NIK</th>
                            <th class="py-4 px-5 text-right rounded-r-2xl">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($citizens as $citizen)
                            @php
                                $statusVerifikasi = $citizen->masyarakat?->status_verifikasi ?? 'perlu_validasi';
                                $isVerified = $statusVerifikasi === 'terverifikasi';
                                $catatanVerifikasi = $citizen->masyarakat?->catatan_verifikasi ?? '';
                                $nik = $citizen->masyarakat?->nik ?? '-';
                                $username = $citizen->name ?? '-';
                                $village = $citizen->desa_kelurahan ?? 'Kecamatan Mallusetasi';
                                $rt = $citizen->rt ?: '-';
                                $rw = $citizen->rw ?: '-';
                                $alamat = $citizen->alamat ?: '-';
                                $phone = $citizen->no_wa ?: '-';
                                $email = $citizen->email ?? $citizen->alamat_email ?? '-';
                                $pekerjaan = $citizen->pekerjaan ?: '-';
                                $registeredAt = $citizen->created_at ? $citizen->created_at->translatedFormat('d M Y, H:i') : '-';
                                $fotoKtp = $citizen->masyarakat?->foto_ktp_url;
                                $avatarUrl = $citizen->avatar;
                                if ($avatarUrl && !str_starts_with($avatarUrl, 'http') && !str_starts_with($avatarUrl, '/')) {
                                    $avatarUrl = asset('storage/' . $avatarUrl);
                                } elseif ($avatarUrl && str_starts_with($avatarUrl, '/storage/')) {
                                    $avatarUrl = asset(ltrim($avatarUrl, '/'));
                                }
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-4 px-5">
                                    <div class="font-extrabold text-slate-900 text-sm">
                                        {{ $citizen->nama ?? $citizen->name }}
                                    </div>
                                    <div class="text-[11px] font-mono text-slate-400 mt-0.5 flex items-center gap-1.5">
                                        <i class="fa-regular fa-id-card text-[10px]"></i>
                                        <span>{{ $nik }}</span>
                                    </div>
                                    @if($statusVerifikasi === 'perlu_perbaikan')
                                        <div class="mt-1.5 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-[11px] font-bold">
                                            <i class="fa-solid fa-triangle-exclamation shrink-0"></i>
                                            <span>Perlu Perbaikan</span>
                                        </div>
                                    @endif
                                </td>
                                <td class="py-4 px-5 text-right">
                                    <div class="inline-flex items-center flex-wrap justify-end gap-1.5">
                                        <!-- Tombol Detail -->
                                        <button 
                                            type="button" 
                                            @click="selectedCitizen = {
                                                id: {{ \Illuminate\Support\Js::from($citizen->id_user ?? $citizen->id) }},
                                                nama: {{ \Illuminate\Support\Js::from($citizen->nama ?? $citizen->name) }},
                                                username: {{ \Illuminate\Support\Js::from($username) }},
                                                nik: {{ \Illuminate\Support\Js::from($nik) }},
                                                village: {{ \Illuminate\Support\Js::from($village) }},
                                                rt: {{ \Illuminate\Support\Js::from($rt) }},
                                                rw: {{ \Illuminate\Support\Js::from($rw) }},
                                                alamat: {{ \Illuminate\Support\Js::from($alamat) }},
                                                phone: {{ \Illuminate\Support\Js::from($phone) }},
                                                email: {{ \Illuminate\Support\Js::from($email) }},
                                                pekerjaan: {{ \Illuminate\Support\Js::from($pekerjaan) }},
                                                isVerified: {{ $isVerified ? 'true' : 'false' }},
                                                statusVerifikasi: {{ \Illuminate\Support\Js::from($statusVerifikasi) }},
                                                catatanVerifikasi: {{ \Illuminate\Support\Js::from($catatanVerifikasi) }},
                                                registeredAt: {{ \Illuminate\Support\Js::from($registeredAt) }},
                                                fotoKtp: {{ \Illuminate\Support\Js::from($fotoKtp) }},
                                                avatar: {{ \Illuminate\Support\Js::from($avatarUrl) }}
                                            }; detailModal = true"
                                            class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-colors cursor-pointer"
                                            title="Tinjau Detail Profil Warga"
                                        >
                                            Detail
                                        </button>

                                        <!-- Tombol Edit -->
                                        <button 
                                            type="button" 
                                            @click="editCitizen = {
                                                id: {{ \Illuminate\Support\Js::from($citizen->id_user ?? $citizen->id) }},
                                                nama: {{ \Illuminate\Support\Js::from($citizen->nama ?? $citizen->name) }},
                                                nik: {{ \Illuminate\Support\Js::from($nik) }},
                                                village: {{ \Illuminate\Support\Js::from($village) }},
                                                alamat: {{ \Illuminate\Support\Js::from($alamat) }},
                                                phone: {{ \Illuminate\Support\Js::from($phone) }},
                                                email: {{ \Illuminate\Support\Js::from($email !== '-' ? $email : '') }},
                                                pekerjaan: {{ \Illuminate\Support\Js::from($pekerjaan) }},
                                                status_verifikasi: {{ \Illuminate\Support\Js::from($statusVerifikasi) }},
                                                original_status: {{ \Illuminate\Support\Js::from($statusVerifikasi) }},
                                                markNeedsRevision: {{ $statusVerifikasi === 'perlu_perbaikan' ? 'true' : 'false' }},
                                                catatan_verifikasi: {{ \Illuminate\Support\Js::from($catatanVerifikasi) }}
                                            }; editModal = true"
                                            class="px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 font-bold text-xs transition-colors cursor-pointer"
                                            title="Edit Data Warga"
                                        >
                                            <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                                        </button>

                                        <!-- Tombol Verifikasi Cepat -->
                                        @if(!$isVerified)
                                            <form method="POST" action="{{ route('admin.citizens.toggle-verify', $citizen->id_user ?? $citizen->id) }}" class="inline">
                                                @csrf
                                                <button 
                                                    type="submit" 
                                                    class="px-3 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs transition-colors cursor-pointer"
                                                    title="Verifikasi Akun Ini"
                                                >
                                                    Validasi
                                                </button>
                                            </form>
                                        @else
                                            <button 
                                                type="button" 
                                                class="p-1.5 rounded-xl bg-slate-100 hover:bg-amber-100 text-slate-400 hover:text-amber-700 text-xs transition-colors cursor-pointer"
                                                title="Batalkan Verifikasi"
                                                @click="showConfirmModal({
                                                    title: 'Batalkan Verifikasi Akun',
                                                    message: 'Kembalikan status verifikasi akun warga {{ addslashes($citizen->nama ?? $citizen->name) }} ke belum terverifikasi?',
                                                    confirmText: 'Ya, Batalkan Verifikasi',
                                                    confirmType: 'warning',
                                                    formAction: '{{ route('admin.citizens.toggle-verify', $citizen->id_user ?? $citizen->id) }}',
                                                    formMethod: 'POST'
                                                })"
                                            >
                                                <i class="fa-solid fa-rotate-left"></i>
                                            </button>
                                        @endif

                                        <!-- Tombol Hapus Akun -->
                                        <button 
                                            type="button" 
                                            class="p-1.5 rounded-xl bg-slate-100 hover:bg-rose-100 text-slate-400 hover:text-rose-600 text-xs transition-colors cursor-pointer"
                                            title="Hapus Data Akun"
                                            @click="showConfirmModal({
                                                title: 'Hapus Data Akun Warga',
                                                message: 'Apakah Anda yakin ingin menghapus data akun warga {{ addslashes($citizen->nama ?? $citizen->name) }}? Tindakan ini bersifat permanen dan tidak dapat dibatalkan.',
                                                confirmText: 'Ya, Hapus Data',
                                                confirmType: 'danger',
                                                formAction: '{{ route('admin.citizens.destroy', $citizen->id_user ?? $citizen->id) }}',
                                                formMethod: 'DELETE'
                                            })"
                                        >
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="py-8 text-center">
                                    @include('admin.partials.empty-state', [
                                        'icon' => 'fa-solid fa-user-slash',
                                        'title' => 'Tidak Ada Data Warga Ditemukan',
                                        'description' => 'Tidak ditemukan warga sesuai kata kunci pencarian atau filter wilayah saat ini.',
                                        'compact' => true
                                    ])
                                    @if(request('q') || request('status') || request('village'))
                                        <div class="mt-3">
                                            <a href="{{ route('admin.citizens') }}" class="px-4 py-2 rounded-xl bg-blue-50 text-blue-600 font-bold text-xs hover:bg-blue-100 transition-colors">
                                                Lihat Semua Warga
                                            </a>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($citizens->hasPages())
                <div class="pt-4 border-t border-slate-100">
                    {{ $citizens->links() }}
                </div>
            @endif
            </div>

        </div>

        <!-- Kolom Kanan: Kualitas Data Warga (4 Kolom Sesuai Mockup) -->
        <div class="lg:col-span-4 bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-6" data-aos="fade-left">
            <div class="border-b border-slate-100 pb-4">
                <h3 class="text-lg font-black text-slate-900 tracking-tight">Kualitas data warga</h3>
                <p class="text-xs text-slate-500 mt-0.5">Prioritas validasi dan pemutakhiran</p>
            </div>

            <div class="space-y-4">
                <!-- Item 1: Identitas perlu diperiksa -->
                <a href="{{ route('admin.citizens', ['status' => 'perlu_validasi']) }}" class="p-4 rounded-2xl bg-[#F8FAFD] border border-blue-100/70 hover:border-blue-300 flex items-start gap-4 transition-all block">
                    <div class="text-2xl font-black text-amber-600 shrink-0">{{ $stats['unverified'] }}</div>
                    <div>
                        <div class="text-xs font-extrabold text-slate-900">Identitas perlu diperiksa</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">Akun warga menunggu validasi identitas</div>
                    </div>
                </a>

                <!-- Item 2: Pembaruan bulan ini -->
                <div class="p-4 rounded-2xl bg-[#F8FAFD] border border-blue-100/70 flex items-start gap-4">
                    <div class="text-2xl font-black text-blue-600 shrink-0">{{ $stats['monthly_updates'] }}</div>
                    <div>
                        <div class="text-xs font-extrabold text-slate-900">Pembaruan bulan ini</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">Data kependudukan aktif & termutakhir</div>
                    </div>
                </div>

                <!-- Item 3: Kelengkapan foto KTP-el -->
                <div class="p-4 rounded-2xl bg-[#F8FAFD] border border-blue-100/70 flex items-start gap-4">
                    <div class="text-2xl font-black text-blue-600 shrink-0">{{ $stats['missing_ktp'] }}</div>
                    <div>
                        <div class="text-xs font-extrabold text-slate-900">Kelengkapan foto KTP-el</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">Warga belum menyertakan berkas foto KTP</div>
                    </div>
                </div>
            </div>

            <div class="pt-2 space-y-2">
                <a 
                    href="{{ route('admin.citizens', ['status' => 'perlu_validasi']) }}" 
                    class="w-full py-3 px-4 rounded-2xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs text-center block transition-all shadow-xs"
                >
                    <i class="fa-solid fa-list-check mr-1.5"></i> Periksa Warga Belum Valid
                </a>

                <a 
                    href="{{ route('admin.letters.index', ['status' => 'pending']) }}" 
                    class="w-full py-3 px-4 rounded-2xl bg-[#EEF4FB] hover:bg-blue-100 text-blue-700 font-bold text-xs text-center block transition-all"
                >
                    Tinjau Pengajuan Surat Warga
                </a>
            </div>
        </div>

    </div>

    <!-- ============================================================ -->
    <!-- MODAL 1: DETAIL LENGKAP PROFIL WARGA                          -->
    <!-- ============================================================ -->
    <template x-teleport="body">
        <div x-show="detailModal" x-cloak class="fixed inset-0 z-[99999] w-screen h-screen overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; width: 100vw; height: 100vh; z-index: 99999;">
            <div @click.outside="detailModal = false" class="bg-white rounded-[28px] border border-slate-200 shadow-2xl p-6 sm:p-8 max-w-lg w-full space-y-6 my-auto">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <span class="text-[10px] font-bold text-blue-600 uppercase tracking-wider">PROFIL KEPENDUDUKAN</span>
                    <h4 class="text-lg font-black text-slate-900" x-text="selectedCitizen.nama"></h4>
                </div>
                <button type="button" @click="detailModal = false" class="text-slate-400 hover:text-slate-600 p-2 rounded-xl hover:bg-slate-100">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <div class="space-y-4 text-xs">
                <div class="flex items-center gap-3.5 p-4 rounded-2xl bg-[#F8FAFD] border border-blue-100/70">
                    <template x-if="selectedCitizen.avatar && selectedCitizen.avatar !== ''">
                        <img :src="selectedCitizen.avatar" alt="Foto Profil" class="w-12 h-12 rounded-2xl object-cover border border-blue-200 bg-white shrink-0">
                    </template>
                    <template x-if="!selectedCitizen.avatar || selectedCitizen.avatar === ''">
                        <div class="w-12 h-12 rounded-2xl bg-blue-600 text-white font-black text-base flex items-center justify-center shrink-0" x-text="(selectedCitizen.nama || 'W').charAt(0).toUpperCase()"></div>
                    </template>
                    <div class="min-w-0 flex-1 grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div>
                            <div class="text-[10px] text-slate-400 font-semibold uppercase">Nomor Induk Kependudukan (NIK)</div>
                            <div class="font-mono font-extrabold text-slate-900 text-sm mt-0.5" x-text="selectedCitizen.nik"></div>
                        </div>
                        <div>
                            <div class="text-[10px] text-slate-400 font-semibold uppercase">Status Akun</div>
                            <div class="mt-1">
                                <template x-if="selectedCitizen.statusVerifikasi === 'terverifikasi'">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        <i class="fa-solid fa-circle-check"></i> Terverifikasi
                                    </span>
                                </template>
                                <template x-if="selectedCitizen.statusVerifikasi === 'perlu_perbaikan'">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">
                                        <i class="fa-solid fa-triangle-exclamation"></i> Perlu Perbaikan
                                    </span>
                                </template>
                                <template x-if="selectedCitizen.statusVerifikasi !== 'terverifikasi' && selectedCitizen.statusVerifikasi !== 'perlu_perbaikan'">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                        <i class="fa-solid fa-clock"></i> Perlu Validasi
                                    </span>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <template x-if="selectedCitizen.statusVerifikasi === 'perlu_perbaikan' && selectedCitizen.catatanVerifikasi">
                    <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 space-y-1">
                        <div class="text-[10px] font-extrabold uppercase tracking-wider text-rose-700 flex items-center gap-1.5">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span>Keterangan Perbaikan</span>
                        </div>
                        <div class="text-xs leading-relaxed whitespace-pre-line" x-text="selectedCitizen.catatanVerifikasi"></div>
                    </div>
                </template>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <div class="text-slate-400 font-semibold text-[11px]">Username:</div>
                        <div class="font-mono font-bold text-slate-800 mt-0.5 truncate" x-text="selectedCitizen.username"></div>
                    </div>
                    <div>
                        <div class="text-slate-400 font-semibold text-[11px]">Pekerjaan:</div>
                        <div class="font-bold text-slate-800 mt-0.5" x-text="selectedCitizen.pekerjaan"></div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <div class="text-slate-400 font-semibold text-[11px]">Wilayah Desa/Kelurahan:</div>
                        <div class="font-bold text-slate-800 mt-0.5" x-text="selectedCitizen.village"></div>
                    </div>
                    <div>
                        <div class="text-slate-400 font-semibold text-[11px]">RT / RW:</div>
                        <div class="font-mono font-bold text-slate-800 mt-0.5" x-text="(selectedCitizen.rt !== '-' || selectedCitizen.rw !== '-') ? ('RT ' + selectedCitizen.rt + ' / RW ' + selectedCitizen.rw) : '-'"></div>
                    </div>
                </div>

                <div>
                    <div class="text-slate-400 font-semibold text-[11px]">Alamat Lengkap:</div>
                    <div class="font-medium text-slate-800 mt-0.5 p-3 rounded-xl bg-slate-50 border border-slate-100" x-text="selectedCitizen.alamat"></div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <div class="text-slate-400 font-semibold text-[11px]">WhatsApp / HP:</div>
                        <div class="font-mono font-bold text-slate-800 mt-0.5 flex items-center gap-1.5">
                            <i class="fa-brands fa-whatsapp text-emerald-600"></i>
                            <span x-text="selectedCitizen.phone"></span>
                        </div>
                    </div>
                    <div>
                        <div class="text-slate-400 font-semibold text-[11px]">Email Terdaftar:</div>
                        <div class="font-bold text-slate-800 mt-0.5 truncate" x-text="selectedCitizen.email"></div>
                    </div>
                </div>

                <!-- Foto KTP -->
                <div>
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <div class="text-slate-400 font-semibold text-[11px]">Foto KTP Warga:</div>
                        <template x-if="selectedCitizen.fotoKtp && selectedCitizen.fotoKtp !== ''">
                            <div class="flex items-center gap-2">
                                <button type="button"
                                        @click="ktpLightbox = true"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-[11px] font-bold transition-colors cursor-pointer">
                                    <i class="fa-solid fa-magnifying-glass-plus text-[10px]"></i>
                                    <span>Perbesar</span>
                                </button>
                                <a :href="selectedCitizen.fotoKtp"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold transition-colors">
                                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                    <span>Buka Tab Baru</span>
                                </a>
                            </div>
                        </template>
                    </div>
                    <template x-if="selectedCitizen.fotoKtp && selectedCitizen.fotoKtp !== ''">
                        <div @click="ktpLightbox = true"
                             title="Klik untuk memperbesar foto KTP"
                             class="relative group border border-slate-200 rounded-2xl overflow-hidden p-2 bg-slate-50 cursor-zoom-in hover:border-blue-300 transition-colors">
                            <img :src="selectedCitizen.fotoKtp" alt="Foto KTP" class="max-h-52 w-full object-contain rounded-xl bg-white">
                            <div class="absolute inset-0 bg-slate-900/0 group-hover:bg-slate-900/10 transition-colors flex items-end justify-end p-3 pointer-events-none">
                                <span class="opacity-0 group-hover:opacity-100 transition-opacity px-2.5 py-1 rounded-lg bg-slate-900/80 text-white text-[10px] font-bold">
                                    <i class="fa-solid fa-expand mr-1"></i> Klik untuk Perbesar
                                </span>
                            </div>
                        </div>
                    </template>
                    <template x-if="!selectedCitizen.fotoKtp || selectedCitizen.fotoKtp === ''">
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 text-center text-slate-400 text-xs italic">
                            Foto KTP belum diunggah oleh warga.
                        </div>
                    </template>
                </div>

                <div class="text-[11px] text-slate-400">
                    Terdaftar sejak: <span class="font-semibold text-slate-600" x-text="selectedCitizen.registeredAt"></span>
                </div>
            </div>

            <div class="flex gap-2 pt-2 border-t border-slate-100">
                <button type="button" @click="detailModal = false" class="flex-1 py-3 rounded-xl border border-slate-200 text-slate-700 text-xs font-bold hover:bg-slate-50 cursor-pointer">
                    Tutup
                </button>
                <form :action="'{{ url('admin/masyarakat') }}/' + selectedCitizen.id + '/toggle-verify'" method="POST" class="flex-1">
                    @csrf
                    <button 
                        type="submit" 
                        class="w-full py-3 rounded-xl font-bold text-xs text-white shadow-xs transition-colors cursor-pointer"
                        :class="selectedCitizen.isVerified ? 'bg-amber-600 hover:bg-amber-700' : 'bg-emerald-600 hover:bg-emerald-700'"
                        x-text="selectedCitizen.isVerified ? 'Batalkan Verifikasi' : 'Verifikasi Akun Ini'"
                    ></button>
                </form>
            </div>
        </div>
        </div>
    </template>

    <!-- Lightbox Pratinjau Penuh Foto KTP -->
    <template x-teleport="body">
        <div x-show="ktpLightbox" x-cloak class="fixed inset-0 z-[100000] w-screen h-screen bg-slate-950/85 backdrop-blur-sm flex items-center justify-center p-4" @click="ktpLightbox = false">
            <div @click.stop class="relative max-w-4xl w-full bg-white rounded-3xl p-4 sm:p-6 shadow-2xl space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <div class="text-[11px] font-bold text-blue-600 uppercase tracking-wider">Dokumen Identitas Warga</div>
                        <h4 class="text-base font-extrabold text-slate-900" x-text="'Foto KTP — ' + (selectedCitizen.nama || '')"></h4>
                    </div>
                    <div class="flex items-center gap-2">
                        <a :href="selectedCitizen.fotoKtp" target="_blank" rel="noopener noreferrer" class="px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold inline-flex items-center gap-1.5 transition-colors">
                            <i class="fa-solid fa-arrow-up-right-from-square text-[11px]"></i>
                            <span>Buka Tab Baru</span>
                        </a>
                        <button type="button" @click="ktpLightbox = false" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center cursor-pointer transition-colors">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                </div>
                <div class="bg-slate-900 rounded-2xl overflow-hidden flex items-center justify-center max-h-[75vh]">
                    <img :src="selectedCitizen.fotoKtp" alt="Foto KTP Penuh" class="max-h-[75vh] w-auto object-contain">
                </div>
            </div>
        </div>
    </template>

    <!-- ============================================================ -->
    <!-- MODAL 2: TAMBAH WARGA BARU (OFFLINE / OPERATOR KECAMATAN)    -->
    <!-- ============================================================ -->
    <template x-teleport="body">
        <div x-show="createModal" x-cloak class="fixed inset-0 z-[99999] w-screen h-screen overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; width: 100vw; height: 100vh; z-index: 99999;">
            <div @click.outside="createModal = false" class="bg-white rounded-[28px] border border-slate-200 shadow-2xl p-6 sm:p-8 max-w-lg w-full space-y-5 my-auto">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider">LOKET KEPENDUDUKAN</span>
                    <h4 class="text-lg font-black text-slate-900">Tambah Data Warga Baru</h4>
                </div>
                <button type="button" @click="createModal = false" class="text-slate-400 hover:text-slate-600 p-2 rounded-xl hover:bg-slate-100">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.citizens.store') }}" class="space-y-4 text-xs">
                @csrf
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Nama Lengkap Sesuai KTP <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama" required placeholder="Nama lengkap warga" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-blue-600 outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">NIK (16 Digit) <span class="text-rose-500">*</span></label>
                        <input type="number" inputmode="numeric" name="nik" maxlength="16" minlength="16" pattern="[0-9]{16}" required placeholder="731102xxxxxxxxxx (16 Digit)" oninput="if(this.value.length > 16) this.value = this.value.slice(0, 16); this.value = this.value.replace(/[^0-9]/g, '');" onkeydown="return !['e', 'E', '+', '-', '.'].includes(event.key)" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-mono focus:border-blue-600 outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Desa / Kelurahan <span class="text-rose-500">*</span></label>
                        <select name="desa_kelurahan" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold focus:border-blue-600 outline-none">
                            <option value="">Pilih Wilayah</option>
                            @foreach($villagesList as $wil)
                                <option value="{{ $wil }}">{{ in_array($wil, ['Bojo', 'Kupa', 'Manuba']) ? 'Desa' : 'Kelurahan' }} {{ $wil }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Nomor WhatsApp / HP <span class="text-rose-500">*</span></label>
                        <input type="text" inputmode="numeric" pattern="[0-9]*" name="no_wa" required placeholder="08xxxxxxxxxx" oninput="this.value = this.value.replace(/[^0-9]/g, '');" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-mono focus:border-blue-600 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Alamat Domisili <span class="text-rose-500">*</span></label>
                    <input type="text" name="alamat" required placeholder="Jalan, Dusun / Lingkungan, RT / RW" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-blue-600 outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Email (Opsional)</label>
                        <input type="email" name="email" placeholder="nama@email.com" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-blue-600 outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Pekerjaan</label>
                        <input type="text" name="pekerjaan" placeholder="Contoh: Wiraswasta, Petani" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-blue-600 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Status Verifikasi Awal</label>
                    <div class="grid grid-cols-3 gap-2">
                        <label class="p-2.5 rounded-xl border border-slate-200 flex items-center gap-2 cursor-pointer hover:bg-slate-50">
                            <input type="radio" name="status_verifikasi" value="terverifikasi" x-model="createStatus" class="text-emerald-600">
                            <span class="font-bold text-slate-800">Terverifikasi</span>
                        </label>
                        <label class="p-2.5 rounded-xl border border-slate-200 flex items-center gap-2 cursor-pointer hover:bg-slate-50">
                            <input type="radio" name="status_verifikasi" value="perlu_validasi" x-model="createStatus" class="text-amber-600">
                            <span class="font-bold text-slate-800">Perlu Validasi</span>
                        </label>
                        <label class="p-2.5 rounded-xl border border-slate-200 flex items-center gap-2 cursor-pointer hover:bg-slate-50">
                            <input type="radio" name="status_verifikasi" value="perlu_perbaikan" x-model="createStatus" class="text-rose-600">
                            <span class="font-bold text-slate-800">Perlu Perbaikan</span>
                        </label>
                    </div>
                </div>

                <div x-show="createStatus === 'perlu_perbaikan'" x-cloak>
                    <label class="block font-bold text-slate-700 mb-1">Keterangan Apa yang Harus Diperbaiki <span class="text-rose-500">*</span></label>
                    <textarea name="catatan_verifikasi" rows="3" :required="createStatus === 'perlu_perbaikan'" placeholder="Jelaskan data atau dokumen apa yang perlu diperbaiki oleh warga..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-rose-500 outline-none"></textarea>
                </div>

                <div class="flex gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="createModal = false" class="flex-1 py-3 rounded-xl border border-slate-200 text-slate-700 font-bold hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold shadow-md shadow-emerald-500/20">
                        Simpan Data Warga
                    </button>
                </div>
            </form>
        </div>
        </div>
    </template>

    <!-- ============================================================ -->
    <!-- MODAL 3: EKSPOR DATA KEPENDUDUKAN                             -->
    <!-- ============================================================ -->
    <template x-teleport="body">
        <div x-show="exportModal" x-cloak class="fixed inset-0 z-[99999] w-screen h-screen overflow-y-auto flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; width: 100vw; height: 100vh; z-index: 99999;">
            <div @click.outside="exportModal = false" class="bg-white rounded-[28px] border border-slate-200 shadow-2xl p-6 sm:p-8 max-w-md w-full space-y-4 my-auto">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg shrink-0">
                    <i class="fa-solid fa-cloud-arrow-down"></i>
                </div>
                <div>
                    <h4 class="text-base font-extrabold text-slate-900">Ekspor Data Kependudukan</h4>
                    <p class="text-xs text-slate-500">Unduh data direktori warga Kecamatan Mallusetasi.</p>
                </div>
            </div>

            <p class="text-xs text-slate-600 leading-relaxed">
                Berkas ekspor berisi seluruh direktori warga berakun yang mencakup NIK, nama lengkap, desa/kelurahan, nomor WhatsApp, email, dan status verifikasi akun.
            </p>

            <div class="flex gap-2 pt-2">
                <button type="button" @click="exportModal = false" class="flex-1 py-2.5 rounded-xl border text-xs font-bold text-slate-600 hover:bg-slate-50">
                    Batal
                </button>
                <a 
                    href="{{ route('admin.citizens.export') }}" 
                    @click="exportModal = false" 
                    class="flex-1 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold text-center block shadow-md shadow-blue-500/20"
                >
                    Unduh CSV (.csv)
                </a>
            </div>
        </div>
        </div>
    </template>

    <!-- ============================================================ -->
    <!-- MODAL 4: EDIT DATA WARGA                                      -->
    <!-- ============================================================ -->
    <template x-teleport="body">
        <div x-show="editModal" x-cloak class="fixed inset-0 z-[99999] w-screen h-screen overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; width: 100vw; height: 100vh; z-index: 99999;">
            <div @click.outside="editModal = false" class="bg-white rounded-[28px] border border-slate-200 shadow-2xl p-6 sm:p-8 max-w-lg w-full space-y-5 my-auto">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <span class="text-[10px] font-bold text-amber-600 uppercase tracking-wider">PEMBARUAN DATA</span>
                    <h4 class="text-lg font-black text-slate-900">Edit Data Warga</h4>
                </div>
                <button type="button" @click="editModal = false" class="text-slate-400 hover:text-slate-600 p-2 rounded-xl hover:bg-slate-100">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <form :action="'{{ url('admin/masyarakat') }}/' + editCitizen.id" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Nama Lengkap Sesuai KTP <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama" x-model="editCitizen.nama" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-blue-600 outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">NIK (16 Digit) <span class="text-rose-500">*</span></label>
                        <input type="number" inputmode="numeric" name="nik" x-model="editCitizen.nik" maxlength="16" minlength="16" pattern="[0-9]{16}" required placeholder="16 Digit NIK" oninput="if(this.value.length > 16) this.value = this.value.slice(0, 16); this.value = this.value.replace(/[^0-9]/g, '');" onkeydown="return !['e', 'E', '+', '-', '.'].includes(event.key)" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-mono focus:border-blue-600 outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Desa / Kelurahan <span class="text-rose-500">*</span></label>
                        <select name="desa_kelurahan" x-model="editCitizen.village" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold focus:border-blue-600 outline-none">
                            <option value="">Pilih Wilayah</option>
                            @foreach($villagesList as $wil)
                                <option value="{{ $wil }}">{{ in_array($wil, ['Bojo', 'Kupa', 'Manuba']) ? 'Desa' : 'Kelurahan' }} {{ $wil }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Nomor WhatsApp / HP <span class="text-rose-500">*</span></label>
                        <input type="text" inputmode="numeric" pattern="[0-9]*" name="no_wa" x-model="editCitizen.phone" required oninput="this.value = this.value.replace(/[^0-9]/g, '');" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-mono focus:border-blue-600 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Alamat Domisili <span class="text-rose-500">*</span></label>
                    <input type="text" name="alamat" x-model="editCitizen.alamat" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-blue-600 outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Email (Opsional)</label>
                        <input type="email" name="email" x-model="editCitizen.email" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-blue-600 outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Pekerjaan</label>
                        <input type="text" name="pekerjaan" x-model="editCitizen.pekerjaan" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-blue-600 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Status Verifikasi</label>
                    <input
                        type="hidden"
                        name="status_verifikasi"
                        :value="editCitizen.markNeedsRevision ? 'perlu_perbaikan' : (editCitizen.original_status === 'perlu_perbaikan' ? 'perlu_validasi' : (editCitizen.original_status || 'perlu_validasi'))"
                    >
                    <label class="p-3 rounded-xl border flex items-center gap-2.5 cursor-pointer transition-colors" :class="editCitizen.markNeedsRevision ? 'border-rose-300 bg-rose-50/70' : 'border-slate-200 hover:bg-slate-50'">
                        <input type="checkbox" x-model="editCitizen.markNeedsRevision" class="rounded text-rose-600 focus:ring-rose-500">
                        <div>
                            <span class="font-bold text-slate-800 block">Perlu Perbaikan</span>
                            <span class="text-[11px] text-slate-500">Centang jika data atau foto KTP warga perlu diperbaiki ulang</span>
                        </div>
                    </label>
                </div>

                <div x-show="editCitizen.markNeedsRevision" x-cloak>
                    <label class="block font-bold text-slate-700 mb-1">Keterangan Apa yang Harus Diperbaiki <span class="text-rose-500">*</span></label>
                    <textarea name="catatan_verifikasi" x-model="editCitizen.catatan_verifikasi" rows="3" :required="editCitizen.markNeedsRevision" placeholder="Jelaskan data atau foto KTP yang perlu diperbaiki oleh warga..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:border-rose-500 outline-none"></textarea>
                </div>

                <div class="flex gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="editModal = false" class="flex-1 py-3 rounded-xl border border-slate-200 text-slate-700 font-bold hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 py-3 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold shadow-md shadow-amber-500/20">
                        Perbarui Data Warga
                    </button>
                </div>
            </form>
        </div>
        </div>
    </template>

</div>
@endsection
