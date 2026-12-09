@extends('layouts.admin')

@section('title', 'Jadwal Pelayanan')
@section('page_title', 'Jadwal Pelayanan')
@section('page_subtitle', 'Jadwal')

@section('content')
<div class="space-y-6" data-aos="fade-up">

    <form action="{{ route('admin.schedule.update') }}" method="POST">
        @csrf
        <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 pb-6">
                <div>
                    <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest mb-1">
                        JAM OPERASIONAL & LAYANAN
                    </div>
                    <h3 class="text-2xl font-black text-slate-900 tracking-tight">Jadwal Pelayanan Kantor Kecamatan Mallusetasi</h3>
                    <p class="text-xs text-slate-500 mt-1">Konfigurasi hari kerja dan jam operasional loket pelayanan masyarakat.</p>
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs flex items-center gap-2 shadow-md shadow-blue-500/20 hover:shadow-lg transition-all cursor-pointer">
                    <i class="fa-solid fa-floppy-disk text-xs"></i>
                    <span>Simpan Jadwal</span>
                </button>
            </div>

            <!-- Indikator Status Operasional Live Realtime (WITA) -->
            <div class="p-4 sm:p-5 rounded-2xl border flex flex-col sm:flex-row sm:items-center justify-between gap-4 {{ !empty($currentStatus['is_open']) ? 'bg-emerald-50/80 border-emerald-200' : 'bg-slate-50 border-slate-200' }}">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg shrink-0 {{ !empty($currentStatus['is_open']) ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                        <i class="fa-regular fa-clock"></i>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-slate-800 flex items-center gap-2">
                            <span>Status Loket Pelayanan Saat Ini:</span>
                            @if(!empty($currentStatus['is_open']))
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-100 border border-emerald-300 text-emerald-800 text-[11px] font-black">
                                    <i class="fa-solid fa-door-open text-[10px]"></i> Buka Pelayanan
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-slate-200 border border-slate-300 text-slate-700 text-[11px] font-black">
                                    <i class="fa-solid fa-door-closed text-[10px]"></i> Tutup Pelayanan
                                </span>
                            @endif
                        </div>
                        <div class="text-[11px] text-slate-500 mt-1 flex items-center gap-2">
                            <span>{{ $currentStatus['status_detail'] ?? 'Di luar jam layanan' }}</span>
                            <span class="text-slate-300">/</span>
                            <span>Jam Server WITA: <strong>{{ $currentStatus['current_time'] ?? now()->format('H:i') }}</strong></span>
                        </div>
                    </div>
                </div>
                <div class="text-xs font-mono text-slate-500 bg-white/80 px-3 py-1.5 rounded-xl border border-slate-200/80 shrink-0 self-start sm:self-auto">
                    Zona Waktu: <strong>WITA (Asia/Makassar)</strong>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Senin - Kamis -->
                <div class="p-6 rounded-2xl border border-slate-200/80 space-y-4 bg-[#FBFDFF]">
                    <div class="text-sm font-extrabold text-slate-900 flex items-center justify-between">
                        <span>Senin – Kamis</span>
                    </div>
                    <div class="grid grid-cols-2 gap-4 text-xs">
                        <div>
                            <label class="block text-slate-600 font-bold mb-1.5">Jam Buka</label>
                            <input 
                                type="time" 
                                name="senin_kamis[buka]" 
                                value="{{ old('senin_kamis.buka', $schedule['senin_kamis']['buka'] ?? '08:00') }}" 
                                required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-900 font-bold focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition-all cursor-pointer"
                            >
                        </div>
                        <div>
                            <label class="block text-slate-600 font-bold mb-1.5">Jam Tutup</label>
                            <input 
                                type="time" 
                                name="senin_kamis[tutup]" 
                                value="{{ old('senin_kamis.tutup', $schedule['senin_kamis']['tutup'] ?? '16:00') }}" 
                                required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-900 font-bold focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition-all cursor-pointer"
                            >
                        </div>
                    </div>
                </div>

                <!-- Jumat -->
                <div class="p-6 rounded-2xl border border-slate-200/80 space-y-4 bg-[#FBFDFF]">
                    <div class="text-sm font-extrabold text-slate-900 flex items-center justify-between">
                        <span>Jumat</span>
                    </div>
                    <div class="grid grid-cols-2 gap-4 text-xs">
                        <div>
                            <label class="block text-slate-600 font-bold mb-1.5">Jam Buka</label>
                            <input 
                                type="time" 
                                name="jumat[buka]" 
                                value="{{ old('jumat.buka', $schedule['jumat']['buka'] ?? '08:00') }}" 
                                required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-900 font-bold focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition-all cursor-pointer"
                            >
                        </div>
                        <div>
                            <label class="block text-slate-600 font-bold mb-1.5">Jam Tutup</label>
                            <input 
                                type="time" 
                                name="jumat[tutup]" 
                                value="{{ old('jumat.tutup', $schedule['jumat']['tutup'] ?? '15:30') }}" 
                                required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-900 font-bold focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition-all cursor-pointer"
                            >
                        </div>
                    </div>
                </div>
            </div>

            <!-- Keterangan Jam Buka & SLA Permohonan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-6 rounded-2xl border border-slate-200/80 bg-[#FBFDFF] space-y-2">
                    <label class="block text-xs font-extrabold text-slate-800">Jam Buka Pelayanan Loket</label>
                    <input
                        type="text"
                        name="operating_hours"
                        value="{{ old('operating_hours', $settings['operating_hours'] ?? 'Senin - Jumat: 08.00 - 15.30 WITA') }}"
                        required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition-all"
                    >
                    <p class="text-[11px] text-slate-400">Teks ringkasan jam layanan loket yang ditampilkan pada informasi layanan.</p>
                </div>
                <div class="p-6 rounded-2xl border border-slate-200/80 bg-[#FBFDFF] space-y-2">
                    <label class="block text-xs font-extrabold text-slate-800">Batas Toleransi Waktu SLA Permohonan</label>
                    <input
                        type="text"
                        name="sla_hours"
                        value="{{ old('sla_hours', $settings['sla_hours'] ?? '24 Jam Kerja') }}"
                        required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-800 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition-all"
                    >
                    <p class="text-[11px] text-slate-400">Estimasi batas waktu penyelesaian permohonan layanan.</p>
                </div>
            </div>

            <!-- Catatan Informasi Operasional -->
            <div class="p-4 rounded-2xl bg-[#EEF4FB] border border-blue-200/70 text-xs text-slate-600 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-info text-blue-600 text-sm"></i>
                    <span>Format waktu menggunakan pemilih jam otomatis (jam:menit). Perubahan jadwal langsung terhubung ke kotak <strong>Jam Layanan</strong> di beranda publik.</span>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

