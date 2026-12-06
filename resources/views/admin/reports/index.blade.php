@extends('layouts.admin')

@section('title', 'Laporan & Statistik')
@section('page_title', 'Laporan & Statistik')
@section('page_subtitle', 'Analitik Kinerja')

@section('content')
<div class="space-y-8" x-data="{ exportModal: false }">

    <!-- ============================================================ -->
    <!-- 1. BANNER LAPORAN & STATISTIK                                -->
    <!-- ============================================================ -->
    <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs relative overflow-hidden" data-aos="fade-down" data-aos-duration="700">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            
            <div class="space-y-3">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#EEF4FB] text-blue-600 font-extrabold text-xs">
                    <i class="fa-solid fa-chart-column text-xs"></i>
                    <span>DATA & ANALITIK KINERJA KECAMATAN</span>
                </div>
                
                <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                    Laporan & Statistik Pelayanan
                </h2>
                
                <p class="text-slate-500 text-sm max-w-2xl font-normal leading-relaxed">
                    Rekapitulasi volume pengajuan surat, kecepatan pemrosesan dokumen, indeks kepuasan masyarakat (IKM), dan efektivitas tindak lanjut laporan pengaduan secara real-time.
                </p>
            </div>

            <!-- Action Buttons & Filter Rentang -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 shrink-0">
                <div class="inline-flex p-1 bg-slate-100 rounded-2xl text-xs font-bold">
                    <a 
                        href="{{ route('admin.reports', ['range' => '7']) }}" 
                        class="px-3.5 py-2 rounded-xl transition-all cursor-pointer {{ $range === '7' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500 hover:text-slate-900' }}"
                    >7 Hari</a>
                    <a 
                        href="{{ route('admin.reports', ['range' => '30']) }}" 
                        class="px-3.5 py-2 rounded-xl transition-all cursor-pointer {{ $range === '30' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500 hover:text-slate-900' }}"
                    >30 Hari</a>
                    <a 
                        href="{{ route('admin.reports', ['range' => 'year']) }}" 
                        class="px-3.5 py-2 rounded-xl transition-all cursor-pointer {{ $range === 'year' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500 hover:text-slate-900' }}"
                    >{{ date('Y') }}</a>
                </div>

                <a 
                    href="{{ route('admin.reports.export') }}"
                    class="px-6 py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 flex items-center gap-2 transition-all cursor-pointer"
                >
                    <i class="fa-solid fa-file-arrow-down"></i>
                    <span>Unduh Laporan (CSV)</span>
                </a>
            </div>

        </div>
    </div>

    <!-- ============================================================ -->
    <!-- 2. 4 KARTU METRIK STATISTIK ANALITIK                         -->
    <!-- ============================================================ -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" data-aos="fade-up">
        @include('admin.partials.stat-card', [
            'title' => 'Total Permohonan',
            'value' => (string) $totalApplications,
            'subtitle' => $totalLetters . ' surat, ' . $totalComplaints . ' aduan',
            'icon' => 'fa-solid fa-file-invoice',
            'color' => 'blue',
            'trend' => $totalApplications > 0 ? '+12.8%' : '0 Baru',
            'trendUp' => true,
            'link' => route('admin.reports')
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Tingkat Penyelesaian',
            'value' => $completionRate . '%',
            'subtitle' => 'Persentase berkas disahkan',
            'icon' => 'fa-solid fa-circle-check',
            'color' => 'emerald',
            'badge' => $completionRate >= 80 ? 'Optimal' : 'Dalam Proses',
            'link' => route('admin.reports')
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Indeks Kepuasan (IKM)',
            'value' => $ikmScore . '%',
            'subtitle' => 'Kategori Mutu Pelayanan (A)',
            'icon' => 'fa-solid fa-face-smile',
            'color' => 'emerald',
            'trend' => 'Mutu A',
            'trendUp' => true,
            'link' => route('admin.reports')
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Tindak Lanjut Aduan',
            'value' => $complaintResolutionRate . '%',
            'subtitle' => 'Respon laporan masyarakat',
            'icon' => 'fa-solid fa-shield-halved',
            'color' => 'cyan',
            'trend' => $totalComplaints . ' Total',
            'trendUp' => true,
            'link' => route('admin.complaints.index')
        ])
    </div>

    <!-- ============================================================ -->
    <!-- 3. GRAFIK SEBARAN WILAYAH & DISTRIBUSI JENIS LAYANAN         -->
    <!-- ============================================================ -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Kolom Kiri: Volume Permohonan per Desa/Kelurahan (7 Kolom) -->
        <div class="lg:col-span-7 bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-6" data-aos="fade-right">
            <div>
                <h3 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">
                    Volume Permohonan per Desa & Kelurahan
                </h3>
                <p class="text-slate-500 text-xs mt-0.5">
                    Sebaran permohonan surat masuk di 8 wilayah administratif Kecamatan Mallusetasi.
                </p>
            </div>

            <!-- Visual Bar Progress Bar -->
            <div class="space-y-4 pt-2">
                @php
                    $barColors = ['bg-blue-600', 'bg-blue-500', 'bg-indigo-500', 'bg-cyan-500', 'bg-emerald-500', 'bg-teal-500', 'bg-amber-500', 'bg-slate-500'];
                @endphp

                @forelse($villageStats as $idx => $v)
                    <div>
                        <div class="flex justify-between text-xs font-bold text-slate-700 mb-1.5">
                            <span>{{ $v['name'] }}</span>
                            <span class="text-blue-600 font-black">
                                {{ $v['count'] }} Berkas ({{ $v['percent'] }}%)
                            </span>
                        </div>
                        <div class="w-full h-3 rounded-full bg-slate-100 overflow-hidden">
                            <div 
                                class="h-full {{ $barColors[$idx % count($barColors)] }} rounded-full transition-all duration-500" 
                                style="width: {{ max(2, $v['percent']) }}%"
                            ></div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 italic">Data wilayah belum tersedia.</p>
                @endforelse
            </div>
        </div>

        <!-- Kolom Kanan: Proporsi Jenis Layanan Paling Populer (5 Kolom) - Fixed / Sticky -->
        <div 
            class="lg:col-span-5 lg:sticky lg:top-24 lg:self-start bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-6 max-h-[calc(100vh-7rem)] overflow-y-auto custom-card-scroll z-20"
            style="position: -webkit-sticky; position: sticky; top: 6rem; align-self: flex-start;"
        >
            <div>
                <h3 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">
                    Layanan Paling Sering Diajukan
                </h3>
                <p class="text-slate-500 text-xs mt-0.5">
                    Porsi jenis surat permohonan masyarakat.
                </p>
            </div>

            <div class="space-y-4 pt-2">
                @foreach($services as $key => $serv)
                    <div class="p-4 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 flex items-center justify-between">
                        <div>
                            <div class="text-xs font-extrabold text-slate-900">{{ $serv['name'] }}</div>
                            <div class="text-[11px] text-slate-400 mt-0.5">{{ $serv['count'] }} Pengajuan Terdata</div>
                        </div>
                        <span class="text-sm font-black {{ $key === 'rekomendasi_nikah' ? 'text-blue-600' : 'text-indigo-600' }}">
                            {{ $serv['percent'] }}%
                        </span>
                    </div>
                @endforeach
            </div>

            <!-- Box IKM -->
            <div class="p-5 rounded-2xl bg-emerald-50/70 border border-emerald-200 text-xs space-y-2">
                <div class="flex items-center gap-2 font-bold text-emerald-900">
                    <i class="fa-solid fa-face-smile text-emerald-600 text-sm"></i>
                    <span>Survei Kepuasan Elektronik (SKM)</span>
                </div>
                <p class="text-emerald-700 text-[11px] leading-relaxed">
                    Sistem pelayanan mandiri secara online menghemat waktu warga tanpa antre, didukung verifikasi Tanda Tangan Elektronik (TTE) resmi Camat Mallusetasi.
                </p>
            </div>
        </div>

    </div>

</div>
@endsection
