@extends('layouts.admin')

@section('title', 'Pemeriksaan Berkas')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Dashboard')

@section('content')
<div class="space-y-8" x-data="{ exportModal: false }">

    <!-- ============================================================ -->
    <!-- 1. BANNER VERIFIKASI ADMIN KECAMATAN (SESUAI MOCKUP SCREENSHOT)-->
    <!-- ============================================================ -->
    <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs relative overflow-hidden" data-aos="fade-down" data-aos-duration="700">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            
            <div class="space-y-3">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#EEF4FB] text-blue-600 font-extrabold text-xs">
                    <i class="fa-regular fa-square-check text-xs"></i>
                    <span>VERIFIKASI ADMIN KECAMATAN</span>
                </div>
                
                <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                    Pemeriksaan Berkas
                </h2>
                
                <p class="text-slate-500 text-sm max-w-2xl font-normal leading-relaxed">
                    Validasi kelengkapan, kesesuaian, dan keabsahan dokumen pengajuan surat kewenangan kecamatan.
                </p>
            </div>

            <!-- Tanggal & Tombol Ekspor Sesuai Mockup -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 shrink-0">
                <div class="p-3.5 rounded-2xl bg-[#F8FAFD] border border-blue-100 flex items-center gap-2.5 text-xs font-bold text-slate-800">
                    <i class="fa-regular fa-calendar text-blue-600 text-sm"></i>
                    <span>28 Oktober 2026</span>
                </div>

                <button 
                    type="button" 
                    @click="exportModal = true"
                    class="px-6 py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 flex items-center gap-2 transition-all"
                >
                    <i class="fa-solid fa-cloud-arrow-down"></i>
                    <span>Ekspor hasil verifikasi</span>
                </button>
            </div>

        </div>
    </div>

    <!-- ============================================================ -->
    <!-- 2. 4 KARTU METRIK STATISTIK SESUAI MOCKUP                   -->
    <!-- ============================================================ -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" data-aos="fade-up">
        @include('admin.partials.stat-card', [
            'title' => 'Menunggu pemeriksaan',
            'value' => '38',
            'subtitle' => '12 berkas prioritas',
            'icon' => 'fa-regular fa-clock',
            'color' => 'amber',
            'badge' => 'Prioritas',
            'link' => route('admin.letters.index', ['status' => 'pending'])
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Lampiran lengkap',
            'value' => '24',
            'subtitle' => 'Siap untuk validasi',
            'icon' => 'fa-solid fa-check',
            'color' => 'blue',
            'link' => route('admin.letters.index', ['status' => 'pending'])
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Perlu perbaikan',
            'value' => '9',
            'subtitle' => 'Dikembalikan ke pemohon',
            'icon' => 'fa-solid fa-triangle-exclamation',
            'color' => 'rose',
            'trend' => 'Revisi',
            'trendUp' => false,
            'link' => route('admin.letters.index', ['status' => 'rejected'])
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Lolos verifikasi',
            'value' => '128',
            'subtitle' => 'Siap diproses petugas',
            'icon' => 'fa-regular fa-square-check',
            'color' => 'emerald',
            'trend' => '+18 hari ini',
            'trendUp' => true,
            'link' => route('admin.letters.index', ['status' => 'verified'])
        ])
    </div>

    <!-- ============================================================ -->
    <!-- 3. ANTREAN PEMERIKSAAN BERKAS & TINDAKAN PRIORITAS           -->
    <!-- ============================================================ -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Kolom Kiri: Antrean Pemeriksaan Berkas (8 Kolom Sesuai Mockup) -->
        <div class="lg:col-span-8 bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-6" data-aos="fade-right">
            
            <div>
                <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                    Antrean pemeriksaan berkas
                </h3>
                <p class="text-slate-500 text-xs sm:text-sm mt-0.5">
                    Prioritaskan pengajuan, periksa lampiran, lalu tentukan hasil verifikasi.
                </p>
            </div>

            <!-- Filter Bar Sesuai Screenshot -->
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                
                <!-- Search Input (6 Kolom) -->
                <div class="sm:col-span-6 relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </div>
                    <input 
                        type="text" 
                        placeholder="Cari nomor pengajuan atau pemohon..." 
                        class="w-full pl-9 pr-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
                    >
                </div>

                <!-- Dropdown Semua status (3 Kolom) -->
                <div class="sm:col-span-3">
                    <select class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-700 font-semibold outline-none focus:border-blue-600">
                        <option>Semua status</option>
                        <option>Menunggu Pemeriksaan</option>
                        <option>Lampiran Lengkap</option>
                        <option>Perlu Perbaikan</option>
                        <option>Lolos Verifikasi</option>
                    </select>
                </div>

                <!-- Dropdown Jenis layanan (3 Kolom) -->
                <div class="sm:col-span-3">
                    <select class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-700 font-semibold outline-none focus:border-blue-600">
                        <option>Semua jenis layanan</option>
                        <option>Rekomendasi Nikah</option>
                        <option>Izin Fasilitas Umum</option>
                    </select>
                </div>

            </div>

            <!-- Tabel Antrean Verifikasi -->
            <div class="overflow-x-auto pt-2">
                <table class="w-full text-left text-xs text-slate-700">
                    <thead class="bg-[#0B1727] text-white uppercase tracking-wider font-bold text-[10px]">
                        <tr>
                            <th class="py-3.5 px-4 rounded-l-2xl whitespace-nowrap">No. Berkas</th>
                            <th class="py-3.5 px-4">Pemohon</th>
                            <th class="py-3.5 px-4">Jenis Layanan</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4 text-center rounded-r-2xl whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-4 font-mono font-bold text-blue-600 whitespace-nowrap">
                                SUR-2026-038
                            </td>
                            <td class="py-4 px-4">
                                <div class="font-extrabold text-slate-900 text-sm">Andi Mappanyompa</div>
                                <div class="text-[11px] text-slate-400 font-mono">7311021234560001</div>
                            </td>
                            <td class="py-4 px-4 font-semibold text-slate-800">
                                Rekomendasi Nikah
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                @include('admin.partials.badge', [
                                    'status' => 'menunggu',
                                    'text' => 'Menunggu Pemeriksaan'
                                ])
                            </td>
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                <a 
                                    href="{{ route('admin.letters.show', 1) }}" 
                                    class="w-9 h-9 rounded-xl bg-[#EEF4FB] hover:bg-blue-600 text-blue-600 hover:text-white inline-flex items-center justify-center transition-all shadow-2xs group"
                                    title="Detail Surat"
                                    aria-label="Detail Surat"
                                >
                                    <i class="fa-solid fa-eye text-sm group-hover:scale-110 transition-transform"></i>
                                </a>
                            </td>
                        </tr>

                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-4 font-mono font-bold text-blue-600 whitespace-nowrap">
                                SUR-2026-039
                            </td>
                            <td class="py-4 px-4">
                                <div class="font-extrabold text-slate-900 text-sm">Faisal Baharuddin</div>
                                <div class="text-[11px] text-slate-400 font-mono">7311021204980001</div>
                            </td>
                            <td class="py-4 px-4 font-semibold text-slate-800">
                                Izin Fasilitas Umum
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                @include('admin.partials.badge', [
                                    'status' => 'diproses',
                                    'text' => 'Lampiran Lengkap'
                                ])
                            </td>
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                <a 
                                    href="{{ route('admin.letters.show', 2) }}" 
                                    class="w-9 h-9 rounded-xl bg-[#EEF4FB] hover:bg-blue-600 text-blue-600 hover:text-white inline-flex items-center justify-center transition-all shadow-2xs group"
                                    title="Detail Surat"
                                    aria-label="Detail Surat"
                                >
                                    <i class="fa-solid fa-eye text-sm group-hover:scale-110 transition-transform"></i>
                                </a>
                            </td>
                        </tr>

                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-4 font-mono font-bold text-blue-600 whitespace-nowrap">
                                SUR-2026-040
                            </td>
                            <td class="py-4 px-4">
                                <div class="font-extrabold text-slate-900 text-sm">Siti Rahma</div>
                                <div class="text-[11px] text-slate-400 font-mono">7311026509970002</div>
                            </td>
                            <td class="py-4 px-4 font-semibold text-slate-800">
                                Izin Fasilitas Umum
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                @include('admin.partials.badge', [
                                    'status' => 'ditolak',
                                    'text' => 'Perlu Perbaikan'
                                ])
                            </td>
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                <a 
                                    href="{{ route('admin.letters.show', 3) }}" 
                                    class="w-9 h-9 rounded-xl bg-[#EEF4FB] hover:bg-blue-600 text-blue-600 hover:text-white inline-flex items-center justify-center transition-all shadow-2xs group"
                                    title="Detail Surat"
                                    aria-label="Detail Surat"
                                >
                                    <i class="fa-solid fa-eye text-sm group-hover:scale-110 transition-transform"></i>
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>

        <!-- Kolom Kanan: Tindakan Prioritas (4 Kolom Sesuai Mockup) -->
        <div class="lg:col-span-4 bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-6" data-aos="fade-left">
            <div class="border-b border-slate-100 pb-4">
                <h3 class="text-lg font-black text-slate-900 tracking-tight">Tindakan prioritas</h3>
                <p class="text-xs text-slate-500 mt-0.5">Fokus keputusan petugas kecamatan</p>
            </div>

            <div class="space-y-4">
                <!-- Item 1: Prioritas tinggi -->
                <div class="p-4 rounded-2xl bg-[#F8FAFD] border border-blue-100/70 flex items-start gap-4">
                    <div class="text-2xl font-black text-blue-600 shrink-0">12</div>
                    <div>
                        <div class="text-xs font-extrabold text-slate-900">Prioritas tinggi</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">Melewati batas antrean</div>
                    </div>
                </div>

                <!-- Item 2: Berkas belum lengkap -->
                <div class="p-4 rounded-2xl bg-[#F8FAFD] border border-blue-100/70 flex items-start gap-4">
                    <div class="text-2xl font-black text-blue-600 shrink-0">7</div>
                    <div>
                        <div class="text-xs font-extrabold text-slate-900">Berkas belum lengkap</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">Menunggu unggahan ulang KTP</div>
                    </div>
                </div>

                <!-- Item 3: Siap tanda tangan elektronik -->
                <div class="p-4 rounded-2xl bg-[#F8FAFD] border border-blue-100/70 flex items-start gap-4">
                    <div class="text-2xl font-black text-blue-600 shrink-0">15</div>
                    <div>
                        <div class="text-xs font-extrabold text-slate-900">Siap tanda tangan elektronik</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">Semua berkas telah valid</div>
                    </div>
                </div>
            </div>

            <div class="pt-2">
                <button 
                    type="button" 
                    onclick="alert('Seluruh berkas yang valid diteruskan ke proses Tanda Tangan Elektronik (TTE) (Mode Pratinjau FE).');"
                    class="w-full py-3.5 px-4 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 text-center block transition-all"
                >
                    Proses Semua Berkas Valid
                </button>
            </div>
        </div>

    </div>

    <!-- Modal Ekspor Hasil Verifikasi -->
    <div x-show="exportModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div @click.outside="exportModal = false" class="bg-white rounded-[28px] border border-slate-200 shadow-2xl p-6 sm:p-8 max-w-md w-full space-y-4">
            <h4 class="text-base font-extrabold text-slate-900">Ekspor Laporan Verifikasi Dokumen</h4>
            <p class="text-xs text-slate-500">Unduh rekapitulasi keabsahan dokumen pengajuan warga.</p>
            <div class="space-y-2">
                <select class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs">
                    <option>Microsoft Excel (.xlsx)</option>
                    <option>PDF Rekapitulasi (.pdf)</option>
                </select>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="button" @click="exportModal = false" class="flex-1 py-2.5 rounded-xl border text-xs font-bold">Batal</button>
                <button type="button" @click="alert('Data verifikasi diekspor.'); exportModal = false;" class="flex-1 py-2.5 rounded-xl bg-blue-600 text-white text-xs font-bold">Unduh</button>
            </div>
        </div>
    </div>

</div>
@endsection
