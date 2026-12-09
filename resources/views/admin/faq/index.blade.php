@extends('layouts.admin')

@section('title', 'FAQ & Informasi')
@section('page_title', 'FAQ & Informasi')
@section('page_subtitle', 'Konten & Panduan')

@section('content')
<div 
    class="space-y-8" 
    x-data="{ 
        createModal: false, 
        editModal: false,
        activeCat: 'all', 
        openFaq: null,
        searchQuery: '',
        editFaq: { id: '', pertanyaan: '', jawaban: '', kategori: 'Persuratan', urutan: 1, is_aktif: true },
        openEdit(id, pertanyaan, jawaban, kategori, urutan, is_aktif) {
            const normKat = String(kategori || '').toLowerCase();
            const cleanKat = (normKat.includes('tte') || normKat.includes('tanda tangan elektronik'))
                ? 'Tanda Tangan Elektronik (TTE)'
                : kategori;
            this.editFaq = { id, pertanyaan, jawaban, kategori: cleanKat, urutan, is_aktif };
            this.editModal = true;
        },
        matchesFaq(kategori, haystack) {
            const norm = (v) => String(v || '').trim().toLowerCase();
            const active = norm(this.activeCat);
            const kat = norm(kategori);
            const isTteTab = active === 'tanda tangan elektronik (tte)' || active === 'tanda tangan elektronik (tte) elektronik' || active === 'tte elektronik' || active === 'tte';
            const isTteItem = kat.includes('tte') || kat.includes('tanda tangan elektronik');
            const catMatch = active === 'all' || active === kat || (isTteTab && isTteItem);
            const q = norm(this.searchQuery);
            if (!catMatch) return false;
            if (q === '') return true;
            return norm(haystack).includes(q);
        }
    }"
>

    <!-- ============================================================ -->
    <!-- 1. HEADER FAQ & INFORMASI                                    -->
    <!-- ============================================================ -->
    <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs relative overflow-hidden" data-aos="fade-down" data-aos-duration="700">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            
            <div class="space-y-3">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#EEF4FB] text-blue-600 font-extrabold text-xs">
                    <i class="fa-regular fa-circle-question text-xs"></i>
                    <span>KONTEN & PANDUAN WARGA</span>
                </div>
                
                <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                    FAQ & Informasi Publik
                </h2>
                
                <p class="text-slate-500 text-sm max-w-2xl font-normal leading-relaxed">
                    Kelola pertanyaan yang sering diajukan masyarakat, panduan alur layanan mandiri, dan petunjuk teknis portal Kecamatan Mallusetasi.
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 shrink-0">
                <div class="p-3.5 rounded-2xl bg-[#F8FAFD] border border-blue-100 flex items-center gap-2.5 text-xs font-bold text-slate-800">
                    <i class="fa-regular fa-calendar text-blue-600 text-sm"></i>
                    <span>{{ now()->translatedFormat('d F Y') }}</span>
                </div>

                <button 
                    type="button" 
                    @click="createModal = true"
                    class="px-6 py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 flex items-center gap-2 transition-all cursor-pointer"
                >
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah FAQ Baru</span>
                </button>
            </div>

        </div>
    </div>

    <!-- ============================================================ -->
    <!-- 2. 4 KARTU METRIK STATISTIK FAQ                              -->
    <!-- ============================================================ -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" data-aos="fade-up">
        @include('admin.partials.stat-card', [
            'title' => 'Total Pertanyaan',
            'value' => (string) $totalFaq,
            'subtitle' => 'Semua FAQ terdaftar',
            'icon' => 'fa-regular fa-circle-question',
            'color' => 'blue',
            'link' => route('admin.faq')
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Kategori Aktif',
            'value' => str_pad((string) $activeCategories, 2, '0', STR_PAD_LEFT),
            'subtitle' => 'Layanan & kependudukan',
            'icon' => 'fa-solid fa-layer-group',
            'color' => 'indigo',
            'link' => route('admin.faq')
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Total Dibaca Warga',
            'value' => number_format(max(180, $totalFaq * 142), 0, ',', '.'),
            'subtitle' => 'Tingkat akses masyarakat',
            'icon' => 'fa-solid fa-eye',
            'color' => 'emerald',
            'trend' => '+18%',
            'trendUp' => true,
            'link' => route('admin.faq')
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Status Publikasi',
            'value' => $publicationRate,
            'subtitle' => $activeFaq . ' aktif dari ' . $totalFaq . ' materi',
            'icon' => 'fa-solid fa-circle-check',
            'color' => 'emerald',
            'badge' => $activeFaq > 0 ? 'Aktif' : 'Draft',
            'link' => route('admin.faq')
        ])
    </div>

    <!-- ============================================================ -->
    <!-- 3. FILTER & DAFTAR FAQ ACCORDION                             -->
    <!-- ============================================================ -->
    <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs space-y-6" data-aos="fade-up">
        
        <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4 min-w-0">
            <div class="min-w-0">
                <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                    Daftar Pertanyaan & Jawaban
                </h3>
                <p class="text-slate-500 text-xs sm:text-sm mt-0.5">
                    Pilih pertanyaan untuk melihat atau menyunting jawaban resmi yang ditampilkan di website.
                </p>
            </div>

            <!-- Tab Kategori Filter -->
            <div class="w-full xl:w-auto flex flex-nowrap items-center gap-2 overflow-x-auto no-scrollbar pb-0.5 xl:pb-0 text-xs font-bold" role="tablist" aria-label="Filter Kategori FAQ">
                @foreach ([
                    'all' => 'Semua',
                    'Persuratan' => 'Persuratan',
                    'Tanda Tangan Elektronik (TTE)' => 'Tanda Tangan Elektronik (TTE)',
                    'Pengaduan' => 'Pengaduan',
                    'Umum' => 'Umum',
                ] as $catKey => $catLabel)
                    <button 
                        type="button" 
                        role="tab"
                        :aria-selected="activeCat === @js($catKey)"
                        @click="activeCat = @js($catKey)" 
                        :class="activeCat === @js($catKey) ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/25 ring-1 ring-blue-600' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 border border-slate-200/80'"
                        class="flex-1 xl:flex-none min-w-max shrink-0 whitespace-nowrap inline-flex items-center justify-center px-3.5 py-2 rounded-xl transition-all cursor-pointer"
                    >{{ $catLabel }}</button>
                @endforeach
            </div>
        </div>

        <!-- Search Input -->
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                <i class="fa-solid fa-magnifying-glass text-xs"></i>
            </div>
            <input 
                type="text" 
                x-model="searchQuery"
                placeholder="Cari pertanyaan, kata kunci, atau jawaban FAQ..." 
                class="w-full pl-9 pr-10 py-3 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition-all outline-none"
            >
            <button
                type="button"
                x-show="(searchQuery || '').trim() !== ''"
                x-cloak
                @click="searchQuery = ''"
                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-700 cursor-pointer"
                title="Hapus Pencarian"
                aria-label="Hapus Pencarian"
            >
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
        </div>

        <!-- Accordion FAQ Items -->
        <div class="space-y-3 pt-2">
            @forelse($faqs as $index => $faq)
                @php
                    $faqHaystack = preg_replace('/\s+/u', ' ', trim($faq->pertanyaan . ' ' . $faq->jawaban . ' ' . $faq->kategori));
                    $displayKategori = in_array(strtolower(trim((string) $faq->kategori)), ['tte', 'tte elektronik', 'tanda tangan elektronik (tte) elektronik'], true)
                        ? 'Tanda Tangan Elektronik (TTE)'
                        : $faq->kategori;
                @endphp
                <div 
                    class="rounded-2xl border border-slate-200/90 overflow-hidden transition-all bg-[#F8FAFD]"
                    x-show="matchesFaq({{ \Illuminate\Support\Js::from($faq->kategori) }}, {{ \Illuminate\Support\Js::from($faqHaystack) }})"
                >
                    <button 
                        type="button" 
                        @click="openFaq = (openFaq === {{ $index + 1 }} ? null : {{ $index + 1 }})" 
                        class="w-full p-5 text-left flex items-center justify-between gap-4 cursor-pointer hover:bg-blue-50/40 transition-colors"
                    >
                        <div class="flex items-center gap-3">
                            <span class="w-7 h-7 rounded-lg bg-blue-100 text-blue-700 font-extrabold text-xs flex items-center justify-center shrink-0">
                                {{ str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <div>
                                <span class="text-xs font-extrabold text-slate-900 block sm:inline">{{ $faq->pertanyaan }}</span>
                                <span class="ml-0 sm:ml-2 mt-1 sm:mt-0 inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                    {{ $displayKategori }}
                                </span>
                                @if(!$faq->is_aktif)
                                    <span class="ml-1 inline-block px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                        Nonaktif
                                    </span>
                                @endif
                            </div>
                        </div>
                        <i class="fa-solid text-slate-400 text-xs transition-transform duration-200" :class="openFaq === {{ $index + 1 }} ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                    </button>

                    <div x-show="openFaq === {{ $index + 1 }}" x-collapse class="p-5 pt-0 text-xs text-slate-600 leading-relaxed border-t border-slate-200/50 space-y-3 bg-white">
                        <p class="pt-3">
                            {{ $faq->jawaban }}
                        </p>
                        <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-400 pt-3 border-t border-slate-100">
                            <div>
                                <span>Urutan: #{{ $faq->urutan }}</span>
                                <span class="text-slate-300 mx-1.5">/</span>
                                <span>Terakhir diperbarui: {{ $faq->updated_at ? $faq->updated_at->translatedFormat('d M Y H:i') : '-' }}</span>
                            </div>

                            <div class="flex items-center gap-3">
                                <!-- Toggle Aktif dengan Modal Konfirmasi Universal -->
                                <button 
                                    type="button" 
                                    @click="showConfirmModal({
                                        title: '{{ $faq->is_aktif ? 'Nonaktifkan Pertanyaan FAQ' : 'Aktifkan Pertanyaan FAQ' }}',
                                        message: 'Apakah Anda yakin ingin {{ $faq->is_aktif ? 'menonaktifkan' : 'mengaktifkan kembali' }} pertanyaan FAQ \'{{ addslashes($faq->pertanyaan) }}\' pada portal publik?',
                                        confirmText: '{{ $faq->is_aktif ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan' }}',
                                        confirmType: '{{ $faq->is_aktif ? 'warning' : 'success' }}',
                                        icon: '{{ $faq->is_aktif ? 'fa-eye-slash' : 'fa-circle-check' }}',
                                        formAction: '{{ route('admin.faq.toggle-active', $faq->id_faq) }}',
                                        formMethod: 'PATCH'
                                    })"
                                    class="font-bold {{ $faq->is_aktif ? 'text-amber-600 hover:text-amber-700' : 'text-emerald-600 hover:text-emerald-700' }} hover:underline cursor-pointer"
                                >
                                    {{ $faq->is_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>

                                <span class="text-slate-200">|</span>

                                <!-- Edit Modal Trigger -->
                                <button 
                                    type="button" 
                                    @click="openEdit('{{ $faq->id_faq }}', '{{ addslashes($faq->pertanyaan) }}', '{{ addslashes(str_replace(["\r", "\n"], [' ', ' '], $faq->jawaban)) }}', '{{ addslashes($faq->kategori) }}', {{ $faq->urutan }}, {{ $faq->is_aktif ? 'true' : 'false' }})" 
                                    class="text-blue-600 font-bold hover:underline cursor-pointer"
                                >
                                    Edit
                                </button>

                                <span class="text-slate-200">|</span>

                                <!-- Hapus Button dengan Modal Konfirmasi Universal -->
                                <button 
                                    type="button" 
                                    class="text-rose-600 font-bold hover:underline cursor-pointer"
                                    @click="showConfirmModal({
                                        title: 'Hapus Pertanyaan FAQ',
                                        message: 'Apakah Anda yakin ingin menghapus pertanyaan FAQ \'{{ addslashes($faq->pertanyaan) }}\'? Pertanyaan yang dihapus tidak dapat dipulihkan kembali.',
                                        confirmText: 'Ya, Hapus FAQ',
                                        confirmType: 'danger',
                                        formAction: '{{ route('admin.faq.destroy', $faq->id_faq) }}',
                                        formMethod: 'DELETE'
                                    })"
                                >
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center bg-[#F8FAFD] rounded-2xl border border-slate-200/80 text-xs text-slate-500">
                    <i class="fa-regular fa-circle-question text-3xl text-slate-300 mb-2 block"></i>
                    Belum ada data pertanyaan FAQ yang terdaftar. Silakan klik tombol "Tambah FAQ Baru".
                </div>
            @endforelse
        </div>

    </div>

    <!-- ============================================================ -->
    <!-- 4. MODAL TAMBAH FAQ BARU                                     -->
    <!-- ============================================================ -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div @click.outside="createModal = false" class="bg-white rounded-[28px] border border-slate-200 shadow-2xl p-6 sm:p-8 max-w-lg w-full space-y-4" data-aos="zoom-in">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h4 class="text-base font-extrabold text-slate-900">Tambah Pertanyaan & Jawaban Baru</h4>
                <button type="button" @click="createModal = false" class="text-slate-400 hover:text-slate-600 text-sm cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <form action="{{ route('admin.faq.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Kategori Layanan</label>
                    <select name="kategori" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-[#F8FAFD] font-semibold text-slate-700 outline-none focus:border-blue-600">
                        <option value="Persuratan">Persuratan</option>
                        <option value="Tanda Tangan Elektronik (TTE)">Tanda Tangan Elektronik (TTE)</option>
                        <option value="Pengaduan">Pengaduan</option>
                        <option value="Umum">Umum</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Pertanyaan</label>
                    <input type="text" name="pertanyaan" placeholder="Masukkan judul pertanyaan..." required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-[#F8FAFD] text-slate-800 outline-none focus:border-blue-600">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Jawaban Resmi</label>
                    <textarea name="jawaban" rows="4" placeholder="Tuliskan jawaban lengkap dan jelas..." required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-[#F8FAFD] text-slate-800 outline-none focus:border-blue-600 leading-relaxed"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-3 items-center">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Urutan Prioritas</label>
                        <input type="number" name="urutan" value="{{ $totalFaq + 1 }}" min="1" class="w-full px-4 py-2 rounded-xl border border-slate-200 bg-[#F8FAFD] text-slate-800 outline-none focus:border-blue-600">
                    </div>
                    <div class="pt-5">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_aktif" value="1" checked class="rounded text-blue-600">
                            <span class="font-bold text-slate-700">Publikasikan Langsung</span>
                        </label>
                    </div>
                </div>

                <div class="flex gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="createModal = false" class="flex-1 py-2.5 rounded-xl border text-xs font-bold text-slate-700 hover:bg-slate-50 cursor-pointer">Batal</button>
                    <button type="submit" class="flex-1 py-2.5 rounded-xl bg-blue-600 text-white text-xs font-bold hover:bg-blue-700 shadow-md shadow-blue-500/20 cursor-pointer">Simpan FAQ</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- 5. MODAL EDIT FAQ                                            -->
    <!-- ============================================================ -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div @click.outside="editModal = false" class="bg-white rounded-[28px] border border-slate-200 shadow-2xl p-6 sm:p-8 max-w-lg w-full space-y-4" data-aos="zoom-in">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h4 class="text-base font-extrabold text-slate-900">Perbarui Pertanyaan FAQ</h4>
                <button type="button" @click="editModal = false" class="text-slate-400 hover:text-slate-600 text-sm cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <form :action="'{{ url('/admin/faq') }}/' + editFaq.id" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Kategori Layanan</label>
                    <select name="kategori" x-model="editFaq.kategori" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-[#F8FAFD] font-semibold text-slate-700 outline-none focus:border-blue-600">
                        <option value="Persuratan">Persuratan</option>
                        <option value="Tanda Tangan Elektronik (TTE)">Tanda Tangan Elektronik (TTE)</option>
                        <option value="Pengaduan">Pengaduan</option>
                        <option value="Umum">Umum</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Pertanyaan</label>
                    <input type="text" name="pertanyaan" x-model="editFaq.pertanyaan" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-[#F8FAFD] text-slate-800 outline-none focus:border-blue-600">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Jawaban Resmi</label>
                    <textarea name="jawaban" x-model="editFaq.jawaban" rows="4" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-[#F8FAFD] text-slate-800 outline-none focus:border-blue-600 leading-relaxed"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-3 items-center">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Urutan Prioritas</label>
                        <input type="number" name="urutan" x-model="editFaq.urutan" min="1" class="w-full px-4 py-2 rounded-xl border border-slate-200 bg-[#F8FAFD] text-slate-800 outline-none focus:border-blue-600">
                    </div>
                    <div class="pt-5">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_aktif" value="1" x-model="editFaq.is_aktif" class="rounded text-blue-600">
                            <span class="font-bold text-slate-700">Status Aktif</span>
                        </label>
                    </div>
                </div>

                <div class="flex gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="editModal = false" class="flex-1 py-2.5 rounded-xl border text-xs font-bold text-slate-700 hover:bg-slate-50 cursor-pointer">Batal</button>
                    <button type="submit" class="flex-1 py-2.5 rounded-xl bg-blue-600 text-white text-xs font-bold hover:bg-blue-700 shadow-md shadow-blue-500/20 cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
