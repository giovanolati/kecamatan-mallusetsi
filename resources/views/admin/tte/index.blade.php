@extends('layouts.admin')

@section('title', 'Manajemen Tanda Tangan Elektronik (TTE) - Kantor Camat Mallusetasi')
@section('page_title', 'Tanda Tangan Elektronik (TTE)')

@section('content')
<div class="space-y-8 {{ !($isTteUnlocked ?? false) ? 'blur-md pointer-events-none select-none' : '' }}" x-data="{ 
    modalOpen: false, 
    qrModalOpen: false, 
    detailModalOpen: false,
    selectedTte: null,
    copiedHash: false,
    copiedTteId: false,
    selectedQrUrl: '', 
    selectedTteId: '', 
    selectedDocTitle: '',
    copyText(text, type) {
        if (!navigator.clipboard) {
            const el = document.createElement('textarea');
            el.value = text;
            document.body.appendChild(el);
            el.select();
            document.execCommand('copy');
            document.body.removeChild(el);
        } else {
            navigator.clipboard.writeText(text);
        }
        if (type === 'hash') { this.copiedHash = true; setTimeout(() => this.copiedHash = false, 2000); }
        if (type === 'id') { this.copiedTteId = true; setTimeout(() => this.copiedTteId = false, 2000); }
    }
}">

    <!-- Top Header & Banner (Seragam Card Putih Admin) -->
    <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs relative overflow-hidden" data-aos="fade-down">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-3 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#EEF4FB] text-blue-600 font-extrabold text-xs uppercase">
                    <i class="fa-solid fa-stamp text-xs"></i>
                    <span>Sistem Resmi Tanda Tangan Elektronik (TTE) Kecamatan</span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-slate-900 leading-tight">
                    Pusat Tanda Tangan Elektronik (TTE) Kecamatan
                </h1>
                <p class="text-sm text-slate-500 leading-relaxed font-normal">
                    Setiap dokumen surat yang ditandatangani memiliki <strong class="text-slate-700">ID Tanda Tangan Elektronik (TTE) unik</strong>, <strong class="text-slate-700">QR Code otentik</strong> yang dapat dipindai langsung dengan kamera smartphone, serta <strong class="text-slate-700">nilai hash SHA-256 riil</strong> yang dihitung dari berkas dokumen untuk menjamin integritas hukum.
                </p>
            </div>
            <div class="shrink-0 flex flex-col sm:flex-row gap-3">
                <button 
                    type="button" 
                    @click="modalOpen = true"
                    class="px-5 py-3.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-500/20 flex items-center justify-center gap-2.5 transition-all cursor-pointer"
                >
                    <i class="fa-solid fa-file-circle-check text-amber-300 text-sm"></i>
                    <span>Tanda Tangani Surat Baru</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Statistic Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" data-aos="fade-up">
        @include('admin.partials.stat-card', [
            'title' => 'Total Dokumen Tanda Tangan Elektronik (TTE)',
            'value' => number_format($counts['total']),
            'subtitle' => 'Seluruh dokumen dengan Tanda Tangan Elektronik Tanda Tangan Elektronik (Tanda Tangan Elektronik (TTE))',
            'icon' => 'fa-solid fa-file-shield',
            'color' => 'blue',
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Tanda Tangan Elektronik (TTE) Sah & Aktif',
            'value' => number_format($counts['valid']),
            'subtitle' => 'Dokumen terverifikasi sah',
            'icon' => 'fa-solid fa-circle-check',
            'color' => 'emerald',
            'trend' => 'Aktif',
            'trendUp' => true,
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Tanda Tangan Elektronik (TTE) Bulan Ini',
            'value' => number_format($counts['this_month']),
            'subtitle' => 'Diterbitkan bulan berjalan',
            'icon' => 'fa-solid fa-calendar-check',
            'color' => 'indigo',
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Penandatangan',
            'value' => 'Camat',
            'subtitle' => $defaultSignerName,
            'icon' => 'fa-solid fa-user-tie',
            'color' => 'purple',
            'badge' => 'Pejabat Tanda Tangan Elektronik (TTE)',
        ])
    </div>

    <!-- Main Table Card -->
    <div 
        class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden" 
        data-aos="fade-up" 
        data-aos-delay="200"
        x-data="{
            q: @js(request('q', '')),
            status: @js(request('status', 'all')),
            loading: false,
            timer: null,
            abortCtrl: null,
            buildUrl() {
                const params = new URLSearchParams();
                if (this.q && this.q.trim() !== '') params.set('q', this.q.trim());
                if (this.status && this.status !== 'all') params.set('status', this.status);
                const base = '{{ route('admin.tte.index') }}';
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
                    const nextContainer = doc.getElementById('tte-table-container');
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
                this.liveFetch('{{ route('admin.tte.index') }}');
            }
        }"
    >
        
        <!-- Filter & Search Bar -->
        <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col xl:flex-row xl:items-center justify-between gap-4">
            <div class="min-w-0">
                <h3 class="font-extrabold text-[#0B2247] text-base sm:text-lg leading-snug">
                    Riwayat Seluruh Dokumen Bertanda Tangan Elektronik (TTE)
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Setiap berkas memiliki hash SHA-256 masing-masing dan tersimpan permanen di database.
                </p>
            </div>

            <form action="{{ route('admin.tte.index') }}" method="GET" @submit.prevent="liveFetch()" class="w-full xl:w-auto flex flex-col sm:flex-row sm:items-center gap-2.5 shrink-0">
                <!-- Baris 1 (Mobile): Input Pencarian Selebar Kartu -->
                <div class="relative w-full sm:w-64">
                    <input 
                        type="text" 
                        name="q" 
                        x-model="q"
                        @input="onSearchInput()"
                        placeholder="Cari no. surat, perihal, atau hash..." 
                        class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:ring-2 focus:ring-blue-600 focus:bg-white transition-all outline-none"
                    >
                    <i class="fa-solid absolute left-3 top-2.5 text-slate-400 text-xs" :class="loading ? 'fa-spinner fa-spin text-blue-600' : 'fa-magnifying-glass'"></i>
                </div>

                <!-- Baris 2 (Mobile): Filter Status & Tombol Aksi (Vertikal bila sempit, sejajar di desktop) -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full sm:w-auto">
                    <select 
                        name="status" 
                        x-model="status"
                        @change="liveFetch()" 
                        class="w-full sm:w-auto py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:ring-2 focus:ring-blue-600 outline-none"
                    >
                        <option value="all">Semua Status</option>
                        <option value="valid">Sah / Valid</option>
                        <option value="revoked">Dicabut / Dibatalkan</option>
                    </select>

                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <button type="submit" class="flex-1 sm:flex-none px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs transition-colors cursor-pointer text-center">
                            Cari
                        </button>

                        <button 
                            type="button"
                            x-show="q.trim() !== '' || status !== 'all'"
                            x-cloak
                            @click="resetFilters()"
                            class="px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-100 text-slate-600 text-xs font-semibold transition-colors cursor-pointer shrink-0" 
                            title="Reset Filter"
                        >
                            <i class="fa-solid fa-arrows-rotate"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div 
            id="tte-table-container" 
            x-ref="tableContainer"
            @click="const a = $event.target.closest('nav a[href]'); if (a) { $event.preventDefault(); liveFetch(a.href); }"
        >
        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50/80 text-slate-400 uppercase text-[10px] font-extrabold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3.5 px-6 text-center">
                            <span class="inline-block lg:mr-20">Nomor &amp; Perihal Surat</span>
                        </th>
                        <th class="py-3.5 px-6 text-center">
                            <span class="inline-block lg:mr-20">Waktu Penandatanganan</span>
                        </th>
                        <th class="py-3.5 px-6 text-center">
                            <span class="inline-block lg:mr-20">Status Keabsahan</span>
                        </th>
                        <th class="py-3.5 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($signatures as $sig)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            {{-- Kolom 1: Nomor & Perihal Surat --}}
                            <td class="py-4 px-6">
                                <div class="font-mono font-extrabold text-blue-700 text-xs mb-0.5">
                                    {{ $sig->letter_number }}
                                </div>
                                <div class="text-slate-900 font-extrabold text-xs sm:text-sm line-clamp-1">
                                    {{ $sig->letter_title }}
                                </div>
                                @if($sig->applicant_name)
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        Pemohon: {{ $sig->applicant_name }}
                                        @if($sig->applicant_nik)
                                            <span class="text-slate-400 font-mono">({{ $sig->applicant_nik }})</span>
                                        @endif
                                    </div>
                                @endif
                            </td>

                            {{-- Kolom 2: Waktu Penandatanganan --}}
                            <td class="py-4 px-6 whitespace-nowrap">
                                <div class="text-xs font-bold text-slate-900">
                                    {{ $sig->signed_at->translatedFormat('l, d F Y') }}
                                </div>
                                <div class="text-[11px] font-mono text-slate-500 mt-0.5">
                                    {{ $sig->signed_at->translatedFormat('H:i:s') }} WITA
                                </div>
                            </td>

                            {{-- Kolom 3: Status Keabsahan --}}
                            <td class="py-4 px-6 whitespace-nowrap">
                                @if($sig->status === 'valid')
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Sah &amp; Valid
                                    </span>
                                @else
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        Dicabut
                                    </span>
                                @endif
                            </td>

                            {{-- Kolom 4: Aksi (View Detail, Unduh, Verifikasi Publik, Cabut) --}}
                            <td class="py-4 px-6 whitespace-nowrap text-right">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    {{-- Tombol View Detail --}}
                                    <button 
                                        type="button" 
                                        @click="selectedTte = {{ json_encode([
                                            'id' => $sig->id_signature,
                                            'tteId' => $sig->tte_id,
                                            'letterNumber' => $sig->letter_number,
                                            'letterTitle' => $sig->letter_title,
                                            'applicantName' => $sig->applicant_name ?: '-',
                                            'applicantNik' => $sig->applicant_nik ?: '-',
                                            'signerName' => $sig->signer_name ?: 'Cakke, S.Kom',
                                            'signerPosition' => $sig->signer_position ?: 'Camat Mallusetasi',
                                            'signerNip' => $sig->signer_nip ?: '198105142006041014',
                                            'workUnit' => $sig->work_unit ?: 'Kecamatan Mallusetasi',
                                            'institution' => $sig->institution ?: 'Pemerintah Kabupaten Barru',
                                            'signedAt' => $sig->signed_at->translatedFormat('l, d F Y, H:i:s') . ' WITA',
                                            'signedAtRelative' => $sig->signed_at->diffForHumans(),
                                            'sha256Hash' => $sig->sha256_hash,
                                            'fileSize' => $sig->formatted_file_size,
                                            'status' => $sig->status,
                                            'revocationReason' => $sig->revocation_reason ?: '-',
                                            'revokedAt' => $sig->revoked_at ? $sig->revoked_at->translatedFormat('d F Y, H:i') . ' WITA' : null,
                                            'verificationUrl' => $sig->verification_url,
                                            'downloadUrl' => route('admin.tte.download-pdf', $sig->id_signature),
                                        ]) }}; detailModalOpen = true"
                                        class="px-3 py-2 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white border border-blue-200 transition-all font-bold text-xs flex items-center gap-1.5 shadow-xs cursor-pointer"
                                        title="Lihat Rincian Lengkap Dokumen Tanda Tangan Elektronik (TTE)"
                                    >
                                        <i class="fa-regular fa-eye text-xs"></i>
                                        <span>View Detail</span>
                                    </button>

                                    {{-- Unduh Dokumen PDF --}}
                                    <a 
                                        href="{{ route('admin.tte.download-pdf', $sig->id_signature) }}" 
                                        class="p-2 rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white border border-emerald-200 transition-all shadow-xs"
                                        title="Unduh PDF Resmi"
                                    >
                                        <i class="fa-solid fa-download"></i>
                                    </a>

                                    {{-- Tombol Cabut jika valid --}}
                                    @if($sig->status === 'valid')
                                        <button 
                                            type="button" 
                                            onclick="openRevokeModal('{{ $sig->id_signature }}', '{{ addslashes($sig->letter_number) }}')"
                                            class="p-2 rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-600 hover:text-white border border-rose-200 transition-all shadow-xs cursor-pointer"
                                            title="Cabut / Batalkan Tanda Tangan Elektronik (TTE)"
                                        >
                                            <i class="fa-solid fa-ban"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-slate-400">
                                <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center text-2xl mx-auto mb-3 text-slate-400 shadow-inner">
                                    <i class="fa-solid fa-signature"></i>
                                </div>
                                <h4 class="font-bold text-slate-700 text-sm">Belum Ada Dokumen Tanda Tangan Elektronik (TTE)</h4>
                                <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">
                                    Klik tombol <strong>"Tanda Tangani Surat Baru"</strong> untuk menandatangani surat dinas atau mengunggah berkas PDF.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($signatures->hasPages())
            <div class="p-5 border-t border-slate-100">
                {{ $signatures->links() }}
            </div>
        @endif
        </div>

    </div>

    <!-- MODAL 1: Form Tanda Tangani Surat Baru -->
    <template x-teleport="body">
    <div 
        x-show="modalOpen" 
        x-cloak 
        class="fixed inset-0 z-[99999] w-screen h-screen overflow-y-auto flex items-center justify-center p-4 sm:p-6 bg-[#020713]/90 backdrop-blur-2xl"
        style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; width: 100vw; height: 100vh; z-index: 99999; margin: 0;"
        @keydown.escape.window="modalOpen = false"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    >
        <div 
            class="relative bg-[#0B1727]/90 backdrop-blur-2xl text-white rounded-3xl border border-white/20 shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto custom-card-scroll p-6 sm:p-8 space-y-6 transform"
            @click.outside="modalOpen = false"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
        >
            <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-white/40 to-transparent pointer-events-none"></div>

            <div class="flex items-center justify-between border-b border-white/10 pb-4">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 flex items-center justify-center text-lg shadow-inner">
                        <i class="fa-solid fa-stamp"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-white text-base">Tanda Tangani Surat Secara Elektronik</h3>
                        <p class="text-xs text-slate-300">Penerbitan Tanda Tangan Elektronik (TTE) unik dengan QR Code asli dan hash SHA-256</p>
                    </div>
                </div>
                <button type="button" @click="modalOpen = false" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold text-white border border-white/20 transition-all cursor-pointer flex items-center gap-1.5">
                    <i class="fa-solid fa-xmark"></i> Tutup
                </button>
            </div>

            <form action="{{ route('admin.tte.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4" x-data="{ docSource: 'upload' }">
                @csrf

                <!-- Pilihan Metode Dokumen -->
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Metode Penandatanganan:</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label 
                            class="p-3.5 rounded-2xl border-2 flex items-center gap-3 cursor-pointer transition-all"
                            :class="docSource === 'upload' ? 'border-sky-400 bg-sky-500/20 text-white font-bold' : 'border-white/15 bg-white/5 hover:bg-white/10 text-slate-300'"
                        >
                            <input type="radio" name="document_source" value="upload" x-model="docSource" class="hidden">
                            <i class="fa-solid fa-file-arrow-up text-base" :class="docSource === 'upload' ? 'text-sky-300' : 'text-slate-400'"></i>
                            <div>
                                <span class="text-xs block text-white">Unggah Berkas PDF</span>
                                <span class="text-[10px] text-slate-400 font-normal">Sematkan Lembar Pengesahan Tanda Tangan Elektronik (TTE)</span>
                            </div>
                        </label>

                        <label 
                            class="p-3.5 rounded-2xl border-2 flex items-center gap-3 cursor-pointer transition-all"
                            :class="docSource === 'create_naskah' ? 'border-sky-400 bg-sky-500/20 text-white font-bold' : 'border-white/15 bg-white/5 hover:bg-white/10 text-slate-300'"
                        >
                            <input type="radio" name="document_source" value="create_naskah" x-model="docSource" class="hidden">
                            <i class="fa-solid fa-pen-nib text-base" :class="docSource === 'create_naskah' ? 'text-sky-300' : 'text-slate-400'"></i>
                            <div>
                                <span class="text-xs block text-white">Buat Naskah Dinas Baru</span>
                                <span class="text-[10px] text-slate-400 font-normal">Template resmi surat camat</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="letter_number" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1">
                            Nomor Surat Resmi <span class="text-rose-400">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="letter_number" 
                            id="letter_number" 
                            required 
                            placeholder="Contoh: 000.1.4/045/Kec. Mallusetasi/2026" 
                            value="{{ old('letter_number') }}" 
                            class="w-full px-3.5 py-2.5 bg-slate-900/80 border border-slate-700/80 rounded-xl text-xs font-mono font-bold text-white placeholder-slate-500 focus:ring-2 focus:ring-sky-500 focus:border-sky-400 focus:bg-slate-900"
                        >
                    </div>

                    <div>
                        <label for="letter_title" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1">
                            Perihal / Judul Surat <span class="text-rose-400">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="letter_title" 
                            id="letter_title" 
                            required 
                            placeholder="Contoh: Surat Tugas Pendataan Usaha Mikro" 
                            value="{{ old('letter_title') }}" 
                            class="w-full px-3.5 py-2.5 bg-slate-900/80 border border-slate-700/80 rounded-xl text-xs font-semibold text-white placeholder-slate-500 focus:ring-2 focus:ring-sky-500 focus:border-sky-400 focus:bg-slate-900"
                        >
                    </div>

                    <div>
                        <label for="applicant_name" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1">
                            Pihak / Pemohon / Tujuan
                        </label>
                        <input 
                            type="text" 
                            name="applicant_name" 
                            id="applicant_name" 
                            placeholder="Contoh: Faisal Baharuddin / Masyarakat" 
                            value="{{ old('applicant_name') }}" 
                            class="w-full px-3.5 py-2.5 bg-slate-900/80 border border-slate-700/80 rounded-xl text-xs text-white placeholder-slate-500 focus:ring-2 focus:ring-sky-500 focus:border-sky-400 focus:bg-slate-900"
                        >
                    </div>

                    <div>
                        <label for="applicant_nik" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1">
                            NIK Pemohon (Opsional)
                        </label>
                        <input 
                            type="text" 
                            inputmode="numeric"
                            pattern="[0-9]*"
                            name="applicant_nik" 
                            id="applicant_nik" 
                            maxlength="16" 
                            placeholder="16 Digit NIK" 
                            value="{{ old('applicant_nik') }}" 
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16);"
                            class="w-full px-3.5 py-2.5 bg-slate-900/80 border border-slate-700/80 rounded-xl text-xs font-mono text-white placeholder-slate-500 focus:ring-2 focus:ring-sky-500 focus:border-sky-400 focus:bg-slate-900"
                        >
                    </div>
                </div>

                <!-- Input File PDF jika mode Upload -->
                <div x-show="docSource === 'upload'" class="space-y-1.5">
                    <label for="pdf_file" class="block text-xs font-bold text-slate-300 uppercase tracking-wider">
                        Unggah Berkas PDF Surat <span class="text-rose-400">*</span>
                    </label>
                    <div class="border-2 border-dashed border-white/20 rounded-2xl p-4 text-center hover:bg-white/5 transition-colors bg-white/5">
                        <i class="fa-solid fa-file-pdf text-3xl text-rose-400 mb-2"></i>
                        <input type="file" name="pdf_file" id="pdf_file" accept=".pdf" class="block w-full text-xs text-slate-300 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-600/30 file:text-sky-300 hover:file:bg-sky-600/50 cursor-pointer">
                        <p class="text-[10px] text-slate-400 mt-2">Hanya menerima format PDF (Maksimal 15 MB). Sistem akan menghitung nilai hash SHA-256 asli.</p>
                    </div>
                </div>

                <!-- Input Konten Naskah jika mode Buat Naskah Baru -->
                <div x-show="docSource === 'create_naskah'" class="space-y-1.5">
                    <label for="letter_content" class="block text-xs font-bold text-slate-300 uppercase tracking-wider">
                        Isi Teks Naskah Kedinasan <span class="text-rose-400">*</span>
                    </label>
                    <textarea 
                        name="letter_content" 
                        id="letter_content" 
                        rows="4" 
                        placeholder="Tuliskan uraian isi surat naskah dinas..." 
                        class="w-full px-3.5 py-2.5 bg-slate-900/80 border border-slate-700/80 rounded-xl text-xs text-white placeholder-slate-500 focus:ring-2 focus:ring-sky-500 focus:border-sky-400 focus:bg-slate-900 leading-relaxed"
                    >{{ old('letter_content') }}</textarea>
                </div>

                <!-- Informasi Pejabat Penandatangan (Default Camat) -->
                <div class="p-4 rounded-2xl bg-white/5 border border-white/10 space-y-2">
                    <div class="flex items-center justify-between text-xs font-bold text-slate-200">
                        <span>Identitas Penandatangan Resmi:</span>
                        <span class="text-[10px] font-mono text-emerald-400 px-2 py-0.5 rounded-md bg-emerald-500/10 border border-emerald-500/20">Terdaftar Sistem Tanda Tangan Elektronik (TTE)</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[11px] text-slate-300">
                        <div>Nama: <strong class="text-white">{{ $defaultSignerName }}</strong></div>
                        <div>NIP: <strong class="text-white font-mono">{{ $defaultSignerNip }}</strong></div>
                        <div>Jabatan: <strong class="text-white">Camat Mallusetasi</strong></div>
                        <div>Instansi: <strong class="text-white">Pemerintah Kabupaten Barru</strong></div>
                    </div>
                </div>

                <!-- Input PIN Otorisasi TTE Camat -->
                <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/30 space-y-1.5">
                    <label for="tte_pin_modal" class="block text-xs font-bold text-amber-300 uppercase tracking-wider flex items-center justify-between">
                        <span class="flex items-center gap-1.5">
                            <i class="fa-solid fa-key text-amber-400"></i>
                            <span>PIN Otorisasi Tanda Tangan Elektronik (TTE) Camat (6 Digit) <span class="text-rose-400">*</span></span>
                        </span>
                        <span class="text-[10px] font-mono text-amber-400 font-normal">Wajib Diisi</span>
                    </label>
                    <input 
                        type="password" 
                        name="tte_pin" 
                        id="tte_pin_modal" 
                        maxlength="6" 
                        inputmode="numeric" 
                        required 
                        placeholder="Masukkan 6 Digit PIN" 
                        class="w-full px-3.5 py-2.5 bg-slate-900/90 border border-amber-400/50 rounded-xl text-xs font-mono font-bold tracking-widest text-amber-300 focus:ring-2 focus:ring-amber-400"
                    >
                    <p class="text-[10px] text-amber-300/80">Masukkan 6 digit PIN otorisasi (dapat dikonfigurasi pada menu Pengaturan Sistem).</p>
                </div>

                <!-- Submit Button -->
                <div class="pt-2 flex justify-end gap-3">
                    <button 
                        type="button" 
                        @click="modalOpen = false" 
                        class="px-5 py-2.5 rounded-xl border border-white/20 hover:bg-white/10 text-slate-200 font-bold text-xs transition-colors cursor-pointer"
                    >
                        Batal
                    </button>
                    <button 
                        type="submit" 
                        class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold text-xs shadow-lg shadow-emerald-950/40 transition-all flex items-center gap-2 cursor-pointer"
                    >
                        <i class="fa-solid fa-stamp text-amber-300"></i>
                        <span>Bubuhkan Tanda Tangan Elektronik (TTE) &amp; Terbitkan Dokumen</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    </template>

    <!-- ============================================================ -->
    <!-- MODAL VIEW DETAIL TTE LENGKAP                                -->
    <!-- ============================================================ -->
    <template x-teleport="body">
    <div 
        x-show="detailModalOpen" 
        x-cloak 
        class="fixed inset-0 z-[99999] w-screen h-screen overflow-y-auto flex items-center justify-center p-4 sm:p-6 bg-[#020713]/90 backdrop-blur-2xl"
        style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; width: 100vw; height: 100vh; z-index: 99999; margin: 0;"
        @keydown.escape.window="detailModalOpen = false"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    >
        <div 
            class="relative bg-[#0B1727]/90 backdrop-blur-2xl text-white rounded-3xl border border-white/20 shadow-2xl w-full max-w-2xl max-h-[92vh] overflow-y-auto custom-card-scroll p-6 sm:p-8 space-y-6 transform"
            @click.outside="detailModalOpen = false"
            x-show="selectedTte"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
        >
            <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-white/40 to-transparent pointer-events-none"></div>

            {{-- Modal Header --}}
            <div class="flex items-center justify-between border-b border-white/10 pb-4">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-blue-500/20 text-blue-400 border border-blue-500/30 flex items-center justify-center text-xl shrink-0 shadow-inner">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <h3 class="font-black text-white text-base sm:text-lg">
                            Rincian Tanda Tangan Elektronik (TTE)
                        </h3>
                        <p class="text-xs text-slate-300">
                            Sertifikasi Keabsahan Naskah Dinas Resmi
                        </p>
                    </div>
                </div>
                <button 
                    type="button" 
                    @click="detailModalOpen = false" 
                    class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold text-white border border-white/20 transition-all cursor-pointer flex items-center gap-1.5"
                >
                    <i class="fa-solid fa-xmark"></i> Tutup
                </button>
            </div>

            {{-- Identitas Tanda Tangan Elektronik (TTE) & QR Code Card (Gaya Laman Berita) --}}
            <div class="relative overflow-hidden grid grid-cols-1 sm:grid-cols-12 gap-4 p-5 rounded-2xl bg-white/5 text-white border border-white/10 shadow-lg">
                <div class="absolute -top-12 -left-12 w-40 h-40 bg-blue-600/20 rounded-full blur-2xl pointer-events-none"></div>
                <div class="absolute -bottom-12 -right-12 w-40 h-40 bg-sky-400/15 rounded-full blur-2xl pointer-events-none"></div>
                <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-white/40 to-transparent pointer-events-none"></div>

                <div class="relative z-10 sm:col-span-4 flex flex-col items-center justify-center p-3 bg-white/10 rounded-2xl border border-white/10 backdrop-blur-xs text-center">
                    <div class="w-32 h-32 bg-white p-2 rounded-xl shadow-lg flex items-center justify-center">
                        <img 
                            :src="'https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=' + encodeURIComponent(selectedTte ? selectedTte.verificationUrl : '')" 
                            class="w-full h-full object-contain" 
                            alt="QR Code Tanda Tangan Elektronik (TTE)"
                        >
                    </div>
                    <span class="text-[10px] text-sky-200 mt-2 font-medium flex items-center gap-1">
                        <i class="fa-solid fa-camera"></i> Pindai untuk verifikasi
                    </span>
                </div>

                <div class="sm:col-span-8 flex flex-col justify-between space-y-3">
                    <div>
                        <div class="flex items-center gap-2 mb-1 flex-wrap">
                            <span 
                                class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider"
                                :class="selectedTte && selectedTte.status === 'valid' ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white'"
                                x-text="selectedTte && selectedTte.status === 'valid' ? 'Sah & Valid' : 'Dicabut'"
                            ></span>
                            <span class="text-[11px] text-blue-200" x-text="selectedTte ? selectedTte.signedAtRelative : ''"></span>
                        </div>
                        <h4 class="text-xs text-blue-200 uppercase tracking-wider font-semibold">ID Tanda Tangan Elektronik:</h4>
                        <div class="flex items-center gap-2 mt-0.5">
                            <span class="font-mono font-black text-amber-300 text-sm sm:text-base tracking-wide" x-text="selectedTte ? selectedTte.tteId : ''"></span>
                            <button 
                                type="button" 
                                @click="copyText(selectedTte ? selectedTte.tteId : '', 'id')" 
                                class="px-2 py-0.5 rounded-lg bg-white/10 hover:bg-white/20 text-blue-100 text-[10px] font-semibold transition-all flex items-center gap-1 cursor-pointer"
                                title="Salin ID Tanda Tangan Elektronik (TTE)"
                            >
                                <i class="fa-regular fa-copy"></i>
                                <span x-text="copiedTteId ? 'Tersalin!' : 'Salin'"></span>
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 pt-2 border-t border-white/10 text-xs">
                        <div>
                            <span class="text-[10px] text-blue-200 block">Waktu Penandatanganan:</span>
                            <span class="font-semibold text-white text-[11px]" x-text="selectedTte ? selectedTte.signedAt : ''"></span>
                        </div>
                        <div>
                            <span class="text-[10px] text-blue-200 block">Ukuran Berkas:</span>
                            <span class="font-mono font-semibold text-white text-[11px]" x-text="selectedTte ? selectedTte.fileSize : ''"></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pejabat Penandatangan (Camat Mallusetasi) --}}
            <div class="p-4 rounded-2xl bg-white/5 border border-white/10 space-y-2">
                <div class="flex items-center justify-between text-xs font-bold text-slate-200">
                    <span class="flex items-center gap-2 text-white font-extrabold">
                        <i class="fa-solid fa-user-tie text-sky-400"></i> Pejabat Penandatangan (Camat Mallusetasi)
                    </span>
                    <span class="text-[10px] font-mono px-2 py-0.5 rounded-md bg-emerald-500/20 text-emerald-300 font-bold border border-emerald-500/30">
                        Terverifikasi ASN
                    </span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1 text-xs text-slate-300">
                    <div>
                        <span class="text-[10px] text-slate-400 block font-semibold uppercase">Nama Pejabat:</span>
                        <strong class="text-white text-xs sm:text-sm font-black" x-text="selectedTte ? selectedTte.signerName : ''"></strong>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 block font-semibold uppercase">NIP:</span>
                        <strong class="text-white font-mono text-xs" x-text="selectedTte ? selectedTte.signerNip : ''"></strong>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 block font-semibold uppercase">Jabatan:</span>
                        <span class="text-slate-200 font-bold" x-text="selectedTte ? selectedTte.signerPosition : ''"></span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 block font-semibold uppercase">Instansi:</span>
                        <span class="text-slate-200 font-bold" x-text="selectedTte ? selectedTte.institution : ''"></span>
                    </div>
                </div>
            </div>

            {{-- Data Naskah Dinas & Pemohon --}}
            <div class="p-4 rounded-2xl bg-white/5 border border-white/10 space-y-3">
                <div class="flex items-center gap-2 text-xs font-extrabold text-white">
                    <i class="fa-solid fa-file-lines text-sky-400"></i> Informasi Naskah Dinas &amp; Pemohon
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs text-slate-300">
                    <div class="sm:col-span-2">
                        <span class="text-[10px] text-slate-400 block font-semibold uppercase">Nomor Surat Resmi:</span>
                        <div class="font-mono font-black text-sky-300 text-xs sm:text-sm mt-0.5" x-text="selectedTte ? selectedTte.letterNumber : ''"></div>
                    </div>
                    <div class="sm:col-span-2">
                        <span class="text-[10px] text-slate-400 block font-semibold uppercase">Perihal / Judul Surat:</span>
                        <div class="text-white font-bold text-xs sm:text-sm mt-0.5" x-text="selectedTte ? selectedTte.letterTitle : ''"></div>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 block font-semibold uppercase">Nama Pemohon / Pihak:</span>
                        <div class="text-slate-200 font-semibold mt-0.5" x-text="selectedTte ? selectedTte.applicantName : ''"></div>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 block font-semibold uppercase">NIK Pemohon:</span>
                        <div class="text-slate-200 font-mono mt-0.5" x-text="selectedTte ? selectedTte.applicantNik : ''"></div>
                    </div>
                </div>
            </div>

            {{-- Nilai Hash Kriptografi SHA-256 --}}
            <div class="p-4 rounded-2xl bg-white/5 border border-white/10 space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-white flex items-center gap-2">
                        <i class="fa-solid fa-fingerprint text-emerald-400"></i> Nilai Hash Kriptografi SHA-256 (Integritas Berkas)
                    </span>
                    <button 
                        type="button" 
                        @click="copyText(selectedTte ? selectedTte.sha256Hash : '', 'hash')" 
                        class="px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs font-bold transition-all flex items-center gap-1.5 shadow-xs cursor-pointer"
                        title="Salin Hash SHA-256 Lengkap"
                    >
                        <i class="fa-regular fa-copy text-sky-300"></i>
                        <span x-text="copiedHash ? 'Hash Tersalin!' : 'Salin Hash'"></span>
                    </button>
                </div>
                <div class="p-3 bg-slate-900/90 rounded-xl border border-white/15 font-mono text-[11px] text-emerald-300 break-all select-all leading-relaxed" x-text="selectedTte ? selectedTte.sha256Hash : ''">
                </div>
                <p class="text-[10px] text-slate-400 leading-normal">
                    Nilai hash SHA-256 dihitung secara matematis langsung dari byte berkas dokumen PDF. Segala modifikasi pada berkas akan menyebabkan hash tidak cocok dan membatalkan status keabsahan.
                </p>
            </div>

            {{-- Riwayat Pencabutan jika status revoked --}}
            <template x-if="selectedTte && selectedTte.status === 'revoked'">
                <div class="p-4 rounded-2xl bg-rose-500/15 border border-rose-500/30 text-rose-200 text-xs space-y-1.5">
                    <div class="font-extrabold flex items-center gap-2 text-rose-300">
                        <i class="fa-solid fa-circle-exclamation text-rose-400"></i> Tanda Tangan Ini Telah Dicabut / Dibatalkan
                    </div>
                    <div class="text-xs text-rose-200">
                        <span class="font-bold text-white">Alasan:</span> <span x-text="selectedTte ? selectedTte.revocationReason : ''"></span>
                    </div>
                    <div class="text-[10px] text-rose-300" x-show="selectedTte && selectedTte.revokedAt">
                        Dicabut pada: <span x-text="selectedTte ? selectedTte.revokedAt : ''"></span>
                    </div>
                </div>
            </template>

            {{-- Footer Modal Action Buttons --}}
            <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-white/10">
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <a 
                        :href="selectedTte ? selectedTte.downloadUrl : '#'" 
                        class="flex-1 sm:flex-initial px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-md transition-all flex items-center justify-center gap-1.5"
                    >
                        <i class="fa-solid fa-download"></i>
                        <span>Unduh PDF Resmi</span>
                    </a>
                    <a 
                        :href="selectedTte ? selectedTte.verificationUrl : '#'" 
                        target="_blank" 
                        class="flex-1 sm:flex-initial px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs shadow-md transition-all flex items-center justify-center gap-1.5"
                    >
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        <span>Verifikasi Publik</span>
                    </a>
                </div>

                <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
                    <template x-if="selectedTte && selectedTte.status === 'valid'">
                        <button 
                            type="button" 
                            @click="detailModalOpen = false; openRevokeModal(selectedTte.id, selectedTte.letterNumber)"
                            class="px-4 py-2.5 rounded-xl bg-rose-500/20 hover:bg-rose-500/30 text-rose-300 border border-rose-500/30 font-bold text-xs transition-all cursor-pointer"
                        >
                            <i class="fa-solid fa-ban mr-1"></i> Cabut Tanda Tangan Elektronik (TTE)
                        </button>
                    </template>
                    <button 
                        type="button" 
                        @click="detailModalOpen = false" 
                        class="px-5 py-2.5 rounded-xl border border-white/20 hover:bg-white/10 text-slate-200 font-bold text-xs transition-colors cursor-pointer"
                    >
                        Tutup
                    </button>
                </div>
            </div>

        </div>
    </div>
    </template>

    <!-- MODAL 3: Tampilkan QR Code Otentik -->
    <template x-teleport="body">
    <div 
        x-show="qrModalOpen" 
        x-cloak 
        class="fixed inset-0 z-[99999] w-screen h-screen overflow-y-auto flex items-center justify-center p-4 bg-[#020713]/90 backdrop-blur-2xl"
        style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; width: 100vw; height: 100vh; z-index: 99999; margin: 0;"
        @keydown.escape.window="qrModalOpen = false"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    >
        <div 
            class="relative bg-[#0B1727]/90 backdrop-blur-2xl text-white rounded-3xl border border-white/20 shadow-2xl w-full max-w-sm p-6 sm:p-7 text-center space-y-4 transform"
            @click.outside="qrModalOpen = false"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
        >
            <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-white/40 to-transparent pointer-events-none"></div>

            <div class="w-12 h-12 rounded-2xl bg-blue-500/20 text-blue-400 border border-blue-500/30 flex items-center justify-center text-2xl mx-auto shadow-inner">
                <i class="fa-solid fa-qrcode"></i>
            </div>
            <div>
                <h4 class="font-extrabold text-white text-base" x-text="selectedTteId"></h4>
                <p class="text-xs text-slate-300 mt-0.5 line-clamp-1" x-text="selectedDocTitle"></p>
            </div>

            <div class="p-4 bg-white/5 rounded-2xl border border-white/10 flex items-center justify-center">
                <div class="w-48 h-48 bg-white p-2.5 rounded-2xl border border-white/20 shadow-xl flex items-center justify-center">
                    <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=' + encodeURIComponent(selectedQrUrl)" class="w-full h-full object-contain" alt="QR Code Tanda Tangan Elektronik (TTE)">
                </div>
            </div>

            <p class="text-[11px] text-slate-300 leading-relaxed">
                Pindai QR Code ini menggunakan kamera smartphone untuk melihat sertifikasi keabsahan tanda tangan naskah dinas.
            </p>

            <div class="flex items-center gap-2 pt-2">
                <a :href="selectedQrUrl" target="_blank" class="flex-1 py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs shadow-md transition-colors">
                    Buka Halaman Verifikasi
                </a>
                <button type="button" @click="qrModalOpen = false" class="py-2.5 px-4 rounded-xl border border-white/20 hover:bg-white/10 text-slate-200 font-bold text-xs transition-colors cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>
    </template>

    <!-- MODAL 4: Cabut TTE (Form Pencabutan) -->
    <template x-teleport="body">
    <div 
        id="revokeModal" 
        data-teleport-body="true"
        class="fixed inset-0 z-[99999] w-screen h-screen overflow-y-auto hidden items-center justify-center p-4 bg-[#020713]/90 backdrop-blur-2xl transition-all duration-300"
        style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; width: 100vw; height: 100vh; z-index: 99999; margin: 0;"
    >
        <div class="relative bg-[#0B1727]/90 backdrop-blur-2xl text-white rounded-3xl border border-white/20 shadow-2xl w-full max-w-md p-6 sm:p-7 space-y-4 transform transition-all">
            <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-white/40 to-transparent pointer-events-none"></div>

            <div class="flex items-center gap-3 text-rose-400">
                <div class="w-10 h-10 rounded-2xl bg-rose-500/20 border border-rose-500/30 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div>
                    <h4 class="font-extrabold text-white text-sm">Cabut / Batalkan Tanda Tangan</h4>
                    <p class="text-[11px] text-slate-300" id="revokeDocTitle"></p>
                </div>
            </div>

            <form id="revokeForm" method="POST" action="" class="space-y-3">
                @csrf
                <div>
                    <label for="revocation_reason" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1">
                        Alasan Pencabutan <span class="text-rose-400">*</span>
                    </label>
                    <textarea 
                        name="revocation_reason" 
                        id="revocation_reason" 
                        required 
                        rows="3" 
                        placeholder="Contoh: Terjadi kesalahan pengetikan nomor surat atau pembatalan penetapan..." 
                        class="w-full px-3 py-2 bg-slate-900/80 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:ring-2 focus:ring-rose-500 focus:bg-slate-900"
                    ></textarea>
                </div>

                <div>
                    <label for="revoke_tte_pin" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1">
                        PIN Sandi Otorisasi Tanda Tangan Elektronik (TTE) (6 Digit) <span class="text-rose-400">*</span>
                    </label>
                    <div class="relative">
                        <input
                            type="password"
                            name="tte_pin"
                            id="revoke_tte_pin"
                            maxlength="6"
                            minlength="6"
                            inputmode="numeric"
                            pattern="[0-9]{6}"
                            required
                            autocomplete="off"
                            placeholder="••••••"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);"
                            class="w-full px-4 py-2.5 bg-slate-900/90 border border-slate-700 rounded-xl text-center text-base font-mono font-black tracking-[0.4em] text-rose-400 placeholder-slate-600 focus:ring-2 focus:ring-rose-500 focus:border-rose-400 focus:bg-slate-900 transition-all"
                        >
                        <button
                            type="button"
                            onclick="toggleRevokePinVisibility()"
                            title="Tampilkan / Sembunyikan PIN"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white text-sm cursor-pointer"
                        >
                            <i id="revokePinToggleIcon" class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">
                        Wajib memasukkan 6 digit PIN otorisasi Tanda Tangan Elektronik (TTE) Camat untuk mengonfirmasi pencabutan.
                    </p>
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="closeRevokeModal()" class="px-4 py-2 rounded-xl border border-white/20 hover:bg-white/10 text-slate-200 font-bold text-xs transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold text-xs shadow-md transition-colors cursor-pointer">
                        Konfirmasi Cabut Tanda Tangan Elektronik (TTE)
                    </button>
                </div>
            </form>
        </div>
    </div>
    </template>

</div>

<script>
function openRevokeModal(id, letterNumber) {
    const modal = document.getElementById('revokeModal');
    const form = document.getElementById('revokeForm');
    const title = document.getElementById('revokeDocTitle');
    if (modal && form) {
        if (modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }
        form.action = `/admin/tte/${id}/revoke`;
        title.innerText = 'Nomor Surat: ' + letterNumber;
        const pinEl = document.getElementById('revoke_tte_pin');
        if (pinEl) pinEl.value = '';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
}

function toggleRevokePinVisibility() {
    const input = document.getElementById('revoke_tte_pin');
    const icon = document.getElementById('revokePinToggleIcon');
    if (!input || !icon) return;
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

function toggleAccessPinVisibility() {
    const input = document.getElementById('access_tte_pin_input');
    const icon = document.getElementById('accessPinToggleIcon');
    if (!input || !icon) return;
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

function closeRevokeModal() {
    const modal = document.getElementById('revokeModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
}
</script>

@if(!($isTteUnlocked ?? false))
<!-- ============================================================ -->
<!-- MODAL POP-UP: OTORISASI PIN TTE CAMAT (MASUK LAMAN TTE)      -->
<!-- ============================================================ -->
<div id="tteAccessPinModal" class="fixed inset-0 z-[99999] w-screen h-screen flex items-center justify-center p-4 bg-[#020713]/90 backdrop-blur-2xl select-none" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; width: 100vw; height: 100vh; z-index: 99999; margin: 0;">
    <div class="relative w-full max-w-md bg-[#0B1727]/95 backdrop-blur-2xl rounded-3xl shadow-2xl border border-white/20 text-white overflow-hidden p-6 sm:p-7 space-y-5">
        <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-white/40 to-transparent pointer-events-none"></div>

        <div class="flex items-center justify-between gap-3">
            <p class="text-sm font-bold text-white leading-snug">Akses Manajemen Tanda Tangan Elektronik</p>
            <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold text-white border border-white/20 transition-all flex items-center gap-1.5 shrink-0">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="p-3.5 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 space-y-1">
            <p class="text-xs text-emerald-200 font-medium leading-relaxed">
                Halaman <strong class="text-white">Tanda Tangan Elektronik (TTE)</strong> dilindungi otorisasi keamanan Camat Mallusetasi.
            </p>
            <p class="text-[11px] text-emerald-300/80">
                Silakan masukkan <strong class="text-emerald-200">6 digit PIN sandi otorisasi</strong> untuk membuka manajemen dokumen dengan Tanda Tangan Elektronik Tanda Tangan Elektronik (Tanda Tangan Elektronik (TTE)).
            </p>
        </div>

        <form method="POST" action="{{ route('admin.tte.verify-access') }}" class="space-y-4">
            @csrf
            <div class="space-y-2">
                <label for="access_tte_pin_input" class="block text-xs font-bold text-slate-300 uppercase tracking-wider">
                    PIN Sandi Otorisasi Tanda Tangan Elektronik (TTE) (6 Digit) <span class="text-rose-400">*</span>
                </label>
                <div class="relative">
                    <input
                        type="password"
                        name="tte_pin"
                        id="access_tte_pin_input"
                        maxlength="6"
                        minlength="6"
                        inputmode="numeric"
                        pattern="[0-9]{6}"
                        required
                        autofocus
                        autocomplete="off"
                        placeholder="••••••"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);"
                        class="block w-full px-4 py-3 bg-slate-900/90 border border-slate-700 rounded-2xl text-center text-lg font-mono font-black tracking-[0.4em] text-emerald-400 placeholder-slate-600 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-400 focus:bg-slate-900 transition-all"
                    >
                    <button
                        type="button"
                        onclick="toggleAccessPinVisibility()"
                        title="Tampilkan / Sembunyikan PIN"
                        class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white text-sm cursor-pointer"
                    >
                        <i id="accessPinToggleIcon" class="fa-regular fa-eye"></i>
                    </button>
                </div>

                @if(session('tte_access_error'))
                    <div class="text-xs text-rose-400 font-semibold flex items-center gap-1.5 mt-1">
                        <i class="fa-solid fa-circle-exclamation text-rose-400"></i>
                        <span>{{ session('tte_access_error') }}</span>
                    </div>
                @endif
                @error('tte_pin')
                    <div class="text-xs text-rose-400 font-semibold flex items-center gap-1.5 mt-1">
                        <i class="fa-solid fa-circle-exclamation text-rose-400"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <button
                type="submit"
                class="w-full py-3.5 px-4 rounded-2xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-lg shadow-emerald-600/25 transition-all flex items-center justify-center gap-2 cursor-pointer"
            >
                <i class="fa-solid fa-unlock-keyhole"></i>
                <span>Verifikasi &amp; Buka Halaman Tanda Tangan Elektronik (TTE)</span>
            </button>
        </form>
    </div>
</div>
@endif
@endsection
