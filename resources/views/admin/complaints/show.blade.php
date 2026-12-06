@extends('layouts.admin')

@section('title', 'Detail Pengaduan')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Dashboard')

@section('content')
<div class="space-y-8" data-aos="fade-up">

    <!-- ============================================================ -->
    <!-- 1. HEADER HALAMAN DETAIL (SESUAI MOCKUP SCREENSHOT)          -->
    <!-- ============================================================ -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <a 
            href="{{ route('admin.complaints.index') }}" 
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-[#EEF4FB] hover:bg-blue-100 text-blue-700 font-extrabold text-xs transition-colors w-fit"
        >
            <i class="fa-solid fa-arrow-left text-xs"></i>
            <span>Kembali</span>
        </a>

        <!-- Status Badge Kanan Sesuai Mockup -->
        <div>
            @include('admin.partials.badge', [
                'status' => $complaint->status,
                'text' => $complaint->status_badge['label'] ?? 'Menunggu verifikasi',
                'size' => 'md'
            ])
        </div>
    </div>

    <div>
        <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest mb-1">
            DETAIL LAPORAN / {{ $complaint->ticket_number ?? 'ADU-2026-001' }}
        </div>
        <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
            Detail Pengaduan Masyarakat
        </h2>
        <p class="text-slate-500 text-sm mt-1 max-w-2xl font-normal leading-relaxed">
            Tinjau identitas pelapor, rincian laporan, bukti pendukung, dan kelola keputusan tindak lanjut.
        </p>
    </div>

    <!-- ============================================================ -->
    <!-- 2. GRID 2 KOLOM IDENTITAS PELAPOR & KEPUTUSAN VERIFIKASI    -->
    <!-- ============================================================ -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Kolom Kiri: Data Pelapor & Rincian (8 Kolom) -->
        <div class="lg:col-span-8 space-y-8">
            
            <!-- Card 1: Identitas Pelapor -->
            <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-6">
                <div class="border-b border-slate-100 pb-4">
                    <h3 class="text-xl font-black text-slate-900 tracking-tight">Identitas Pelapor</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Data pelapor sesuai formulir pengaduan masyarakat</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <div class="text-xs text-slate-400 font-semibold mb-1">Nama lengkap</div>
                        <div class="text-sm font-extrabold text-slate-900">
                            {{ $complaint->sender_name }}
                        </div>
                    </div>

                    <div>
                        <div class="text-xs text-slate-400 font-semibold mb-1">Nomor WhatsApp</div>
                        <div class="text-sm font-mono font-bold text-slate-900">
                            {{ $complaint->phone ?? '-' }}
                        </div>
                    </div>

                    <div>
                        <div class="text-xs text-slate-400 font-semibold mb-1">Kategori Pengaduan</div>
                        <div class="text-sm font-semibold text-slate-900">
                            <span class="px-2.5 py-1 rounded-md text-xs font-bold bg-blue-50 text-blue-700">
                                {{ $complaint->category ?? 'Umum' }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <div class="text-xs text-slate-400 font-semibold mb-1">Desa / Kelurahan</div>
                        <div class="text-sm font-extrabold text-slate-900">
                            {{ $complaint->village->type ?? '' }} {{ $complaint->village->name ?? '-' }}
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <div class="text-xs text-slate-400 font-semibold mb-1">Lokasi Kejadian</div>
                        <div class="text-sm font-medium text-slate-800">
                            {{ $complaint->location ?? 'Kecamatan Mallusetasi' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Rincian Pengaduan -->
            <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-6">
                <div class="border-b border-slate-100 pb-4">
                    <h3 class="text-xl font-black text-slate-900 tracking-tight">Rincian Pengaduan</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Isi aspirasi dan permohonan tindak lanjut masyarakat</p>
                </div>

                <div class="space-y-4">
                    <div class="p-5 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 space-y-2">
                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Isi Laporan / Keluhan:</div>
                        <p class="text-xs sm:text-sm text-slate-800 leading-relaxed font-normal whitespace-pre-line">
                            {{ $complaint->review_content }}
                        </p>
                    </div>

                    @if(!empty($complaint->admin_notes))
                        <div class="p-5 rounded-2xl bg-blue-50/70 border border-blue-200 space-y-1.5">
                            <div class="text-[11px] font-bold text-blue-700 uppercase tracking-wider flex items-center gap-1.5">
                                <i class="fa-solid fa-clipboard-check"></i>
                                <span>Catatan Tindak Lanjut Admin:</span>
                            </div>
                            <p class="text-xs sm:text-sm text-slate-800 leading-relaxed whitespace-pre-line">
                                {{ $complaint->admin_notes }}
                            </p>
                        </div>
                    @endif

                    <div class="flex items-center gap-2 text-xs text-slate-400">
                        <i class="fa-regular fa-clock text-xs"></i>
                        <span>Dilaporkan pada: {{ $complaint->created_at?->translatedFormat('d F Y, H:i') ?? '-' }} WITA</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Kolom Kanan: Lampiran Bukti & Keputusan Verifikasi (4 Kolom) -->
        <div class="lg:col-span-4 space-y-8">
            
            <!-- Card 1: Lampiran Bukti -->
            <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-5">
                <div class="border-b border-slate-100 pb-4">
                    <h3 class="text-lg font-black text-slate-900 tracking-tight">Lampiran bukti</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Dokumen atau foto yang disertakan pelapor</p>
                </div>

                @if($complaint->evidence_photo)
                    <div>
                        <a href="{{ $complaint->evidence_photo_url }}" target="_blank" class="block rounded-2xl overflow-hidden border border-slate-200 hover:opacity-95 transition-all">
                            @if(Str::endsWith(strtolower($complaint->evidence_photo), '.pdf'))
                                <div class="p-6 bg-slate-50 text-center space-y-2">
                                    <i class="fa-solid fa-file-pdf text-4xl text-rose-600"></i>
                                    <div class="text-xs font-bold text-slate-800">Buka Dokumen Bukti (PDF)</div>
                                    <div class="text-[10px] text-blue-600">Klik untuk melihat file</div>
                                </div>
                            @else
                                <img src="{{ $complaint->evidence_photo_url }}" alt="Bukti Aduan" class="w-full h-48 object-cover">
                            @endif
                        </a>
                        <div class="text-center mt-2">
                            <a href="{{ $complaint->evidence_photo_url }}" target="_blank" class="text-xs font-bold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1">
                                <span>Lihat Ukuran Penuh</span>
                                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                @else
                    <div class="p-8 rounded-2xl bg-[#F4F8FD] border border-blue-100 text-center text-xs text-slate-400 font-semibold">
                        Belum ada lampiran yang tersedia
                    </div>
                @endif
            </div>

            <!-- Card 2: Keputusan Verifikasi -->
            <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-8 shadow-xs space-y-5">
                <div class="border-b border-slate-100 pb-4">
                    <h3 class="text-lg font-black text-slate-900 tracking-tight">Keputusan verifikasi</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Pilih tindakan sesuai hasil pemeriksaan</p>
                </div>

                <form action="{{ route('admin.complaints.update-status', $complaint->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Tindakan Keputusan</label>
                        <div class="relative" x-data="{
                            open: false,
                            selected: '{{ $complaint->status ?? 'unread' }}',
                            options: [
                                { value: 'unread', label: 'Kembalikan ke Antrean (Menunggu)' },
                                { value: 'read', label: 'Terima & Dalam Penanganan' },
                                { value: 'followed_up', label: 'Tandai Selesai Ditindaklanjuti' }
                            ],
                            get currentLabel() {
                                return (this.options.find(o => o.value === this.selected) || this.options[0]).label;
                            }
                        }" @click.outside="open = false">
                            <input type="hidden" name="status" :value="selected">
                            <button type="button" @click="open = !open"
                                    class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 font-bold outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 flex items-center justify-between gap-2 cursor-pointer text-left">
                                <span x-text="currentLabel" class="truncate"></span>
                                <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 transition-transform duration-150 shrink-0" :class="open ? 'rotate-180' : ''"></i>
                            </button>
                            <div x-show="open" x-cloak
                                 class="absolute left-0 right-0 mt-1.5 bg-white border border-slate-200 rounded-2xl shadow-lg py-1.5 z-50 overflow-hidden">
                                <template x-for="opt in options" :key="opt.value">
                                    <button type="button"
                                            @click="selected = opt.value; open = false"
                                            class="w-full px-4 py-2.5 text-left text-xs font-semibold flex items-center justify-between gap-2 transition-colors cursor-pointer"
                                            :class="selected === opt.value ? 'bg-blue-600 text-white' : 'text-slate-700 hover:bg-slate-100'">
                                        <span x-text="opt.label"></span>
                                        <i x-show="selected === opt.value" class="fa-solid fa-check text-[10px]"></i>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">Catatan Disposisi / Tanggapan</label>
                        <textarea name="notes" rows="4" placeholder="Tuliskan catatan tindak lanjut untuk koordinasi atau penjelasan ke masyarakat..." class="w-full px-4 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 outline-none focus:border-blue-600 leading-relaxed">{{ old('notes', $complaint->admin_notes) }}</textarea>
                    </div>

                    <button 
                        type="submit" 
                        class="w-full py-3.5 px-4 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-black text-xs shadow-md shadow-blue-500/20 transition-all flex items-center justify-center gap-2 cursor-pointer"
                    >
                        <i class="fa-solid fa-check"></i>
                        <span>Simpan Keputusan</span>
                    </button>
                </form>
            </div>

        </div>

    </div>

</div>
@endsection
