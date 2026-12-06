<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\TourismService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TourismManageController extends Controller
{
    /**
     * Menampilkan daftar objek wisata di dashboard admin
     */
    public function index(Request $request): View
    {
        $allDestinations = collect(TourismService::getAll());

        // Hitung statistik destinasi pariwisata
        $stats = [
            'total' => $allDestinations->count(),
            'total_foto' => $allDestinations->sum(function ($item) {
                return count($item['galeri'] ?? []);
            }),
            'terpetakan' => $allDestinations->filter(function ($item) {
                return !empty($item['embed_map_url']) || (!empty($item['latitude']) && !empty($item['longitude']));
            })->count(),
            'kategori_count' => $allDestinations->pluck('kategori')->unique()->count(),
        ];

        $categories = $allDestinations->pluck('kategori')->filter()->unique()->values();
        $villages = $allDestinations->pluck('desa')->filter()->unique()->values();

        $q = mb_strtolower(trim((string) $request->input('q', '')));
        $selectedCategory = trim((string) $request->input('category', ''));
        $selectedDesa = trim((string) $request->input('desa', ''));

        $filtered = $allDestinations->filter(function ($item) use ($q, $selectedCategory, $selectedDesa) {
            if ($selectedCategory !== '' && ($item['kategori'] ?? '') !== $selectedCategory) {
                return false;
            }
            if ($selectedDesa !== '' && ($item['desa'] ?? '') !== $selectedDesa) {
                return false;
            }
            if ($q !== '') {
                $haystack = mb_strtolower(implode(' ', [
                    $item['nama'] ?? '',
                    $item['kategori'] ?? '',
                    $item['desa'] ?? '',
                    $item['lokasi'] ?? '',
                    $item['tagline'] ?? '',
                    $item['ringkasan'] ?? '',
                ]));
                if (!str_contains($haystack, $q)) {
                    return false;
                }
            }
            return true;
        })->values();

        $perPage = 12;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $destinasiWisata = new LengthAwarePaginator(
            $filtered->forPage($currentPage, $perPage)->values(),
            $filtered->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('admin.tourism.index', compact('destinasiWisata', 'stats', 'categories', 'villages'));
    }

    /**
     * Menampilkan formulir tambah objek wisata baru
     */
    public function create(): View
    {
        return view('admin.tourism.create');
    }

    /**
     * Menyimpan objek wisata baru ke sistem
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'lokasi' => 'required|string|max:255',
            'desa' => 'required|string|max:255',
            'embed_iframe' => 'required|string|max:5000',
            'jam_operasional' => 'required|string|max:255',
            'tiket_masuk' => 'required|string|max:255',
            'ringkasan' => 'required|string',
            'foto_utama' => 'nullable',
            'galeri' => 'nullable|array',
        ], [
            'embed_iframe.required' => 'Kode iframe atau URL Google Maps wajib diisi.',
        ]);

        $mapData = $this->parseMapIframe($validated['embed_iframe']);
        if (!$mapData['embed_map_url']) {
            return back()->withInput()->withErrors([
                'embed_iframe' => 'Format iframe atau URL Google Maps tidak valid. Pastikan berisi tag <iframe> dengan atribut src="https://..." atau URL Google Maps Embed yang valid.',
            ]);
        }
        $validated['embed_map_url'] = $mapData['embed_map_url'];
        $validated['latitude'] = $mapData['latitude'];
        $validated['longitude'] = $mapData['longitude'];
        $validated['google_maps_url'] = $mapData['google_maps_url'];

        // Simpan berkas Foto Utama yang diunggah
        if ($request->hasFile('foto_utama')) {
            $request->validate(['foto_utama' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120']]);
            $path = $request->file('foto_utama')->store('tourism', 'public');
            $validated['foto_utama'] = '/storage/' . $path;
        } elseif ($request->filled('foto_utama') && is_string($request->input('foto_utama'))) {
            $validated['foto_utama'] = $request->input('foto_utama');
        } else {
            $validated['foto_utama'] = 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80';
        }

        // Simpan deskripsi narasi paragraf jika disediakan
        if ($request->has('deskripsi_paragraf') && is_array($request->input('deskripsi_paragraf'))) {
            $validated['deskripsi_paragraf'] = array_values(array_filter(array_map('trim', $request->input('deskripsi_paragraf'))));
        }

        // Simpan list daya tarik jika disediakan
        if ($request->has('daya_tarik') && is_array($request->input('daya_tarik'))) {
            $validated['daya_tarik'] = array_values(array_filter(array_map('trim', $request->input('daya_tarik'))));
        }

        // Simpan list fasilitas jika disediakan
        if ($request->has('fasilitas') && is_array($request->input('fasilitas'))) {
            $validated['fasilitas'] = array_values(array_filter(array_map('trim', $request->input('fasilitas'))));
        }

        // Simpan list tips berkunjung jika disediakan
        if ($request->has('tips_berkunjung') && is_array($request->input('tips_berkunjung'))) {
            $validated['tips_berkunjung'] = array_values(array_filter(array_map('trim', $request->input('tips_berkunjung'))));
        }

        // Simpan berkas foto galeri slider yang diunggah
        $galeriList = [];
        if ($request->hasFile('galeri')) {
            $request->validate(['galeri.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120']]);
            foreach ($request->file('galeri') as $file) {
                if ($file && $file->isValid()) {
                    $path = $file->store('tourism/galeri', 'public');
                    $galeriList[] = '/storage/' . $path;
                }
            }
        } elseif ($request->has('galeri') && is_array($request->input('galeri'))) {
            $galeriList = array_values(array_filter(array_map('trim', $request->input('galeri'))));
        }

        if (empty($galeriList) && !empty($validated['foto_utama'])) {
            $galeriList = [$validated['foto_utama']];
        }
        $validated['galeri'] = $galeriList;

        $created = TourismService::create($validated);

        return redirect()->route('admin.tourism.index')->with('success', "Objek wisata baru '{$created['nama']}' berhasil ditambahkan ke direktori pariwisata.");
    }

    /**
     * Menampilkan halaman formulir edit objek wisata
     */
    public function edit(string $slug): View
    {
        $wisata = TourismService::getBySlug($slug);

        if (!$wisata) {
            abort(404, 'Destinasi wisata tidak ditemukan.');
        }

        return view('admin.tourism.edit', compact('wisata'));
    }

    /**
     * Memperbarui informasi objek wisata
     */
    public function update(Request $request, string $slug): RedirectResponse
    {
        $wisata = TourismService::getBySlug($slug);

        if (!$wisata) {
            return redirect()->route('admin.tourism.index')->with('error', 'Destinasi wisata tidak ditemukan.');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'lokasi' => 'required|string|max:255',
            'desa' => 'required|string|max:255',
            'embed_iframe' => 'required|string|max:5000',
            'jam_operasional' => 'required|string|max:255',
            'tiket_masuk' => 'required|string|max:255',
            'ringkasan' => 'required|string',
            'foto_utama' => 'nullable',
            'existing_foto_utama' => 'nullable|string',
            'galeri' => 'nullable|array',
            'existing_galeri' => 'nullable|array',
        ], [
            'embed_iframe.required' => 'Kode iframe atau URL Google Maps wajib diisi.',
        ]);

        $mapData = $this->parseMapIframe(
            $validated['embed_iframe'],
            isset($wisata['latitude']) ? (float) $wisata['latitude'] : null,
            isset($wisata['longitude']) ? (float) $wisata['longitude'] : null
        );
        if (!$mapData['embed_map_url']) {
            return back()->withInput()->withErrors([
                'embed_iframe' => 'Format iframe atau URL Google Maps tidak valid. Pastikan berisi tag <iframe> dengan atribut src="https://..." atau URL Google Maps Embed yang valid.',
            ]);
        }

        // 1. Pemrosesan Foto Utama Baru atau Lama
        if ($request->hasFile('foto_utama')) {
            $request->validate(['foto_utama' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120']]);
            // Hapus file lama jika disimpan di disk lokal public
            $oldFoto = $wisata['foto_utama'] ?? '';
            if ($oldFoto && str_starts_with($oldFoto, '/storage/tourism/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $oldFoto));
            }
            $path = $request->file('foto_utama')->store('tourism', 'public');
            $validated['foto_utama'] = '/storage/' . $path;
        } elseif ($request->filled('existing_foto_utama')) {
            $validated['foto_utama'] = $request->input('existing_foto_utama');
        } elseif ($request->filled('foto_utama') && is_string($request->input('foto_utama'))) {
            $validated['foto_utama'] = $request->input('foto_utama');
        } else {
            $validated['foto_utama'] = $wisata['foto_utama'] ?? 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80';
        }

        // Simpan deskripsi paragraf jika disediakan
        if ($request->has('deskripsi_paragraf') && is_array($request->input('deskripsi_paragraf'))) {
            $validated['deskripsi_paragraf'] = array_values(array_filter(array_map('trim', $request->input('deskripsi_paragraf'))));
        }

        // Simpan list daya tarik jika disediakan
        if ($request->has('daya_tarik') && is_array($request->input('daya_tarik'))) {
            $validated['daya_tarik'] = array_values(array_filter(array_map('trim', $request->input('daya_tarik'))));
        }

        // Simpan list fasilitas jika disediakan
        if ($request->has('fasilitas') && is_array($request->input('fasilitas'))) {
            $validated['fasilitas'] = array_values(array_filter(array_map('trim', $request->input('fasilitas'))));
        }

        // Simpan list tips berkunjung jika disediakan
        if ($request->has('tips_berkunjung') && is_array($request->input('tips_berkunjung'))) {
            $validated['tips_berkunjung'] = array_values(array_filter(array_map('trim', $request->input('tips_berkunjung'))));
        }

        // 2. Pemrosesan Galeri Slider (Existing yang dipertahankan + File baru yang diunggah)
        $retainedGaleri = $request->input('existing_galeri', []);
        if (!is_array($retainedGaleri)) {
            $retainedGaleri = [];
        }

        // Hapus fisik berkas foto lama yang dibuang oleh admin
        $oldGaleri = $wisata['galeri'] ?? [];
        if (is_array($oldGaleri)) {
            foreach ($oldGaleri as $oldItem) {
                if (is_string($oldItem) && !in_array($oldItem, $retainedGaleri)) {
                    if (str_starts_with($oldItem, '/storage/tourism/')) {
                        Storage::disk('public')->delete(str_replace('/storage/', '', $oldItem));
                    }
                }
            }
        }

        $finalGaleri = array_values(array_filter($retainedGaleri));

        if ($request->hasFile('galeri')) {
            $request->validate(['galeri.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120']]);
            foreach ($request->file('galeri') as $file) {
                if ($file && $file->isValid()) {
                    $path = $file->store('tourism/galeri', 'public');
                    $finalGaleri[] = '/storage/' . $path;
                }
            }
        }

        if (empty($finalGaleri) && !empty($validated['foto_utama'])) {
            $finalGaleri = [$validated['foto_utama']];
        }
        $validated['galeri'] = $finalGaleri;

        // Perbarui slug jika sengaja diubah di input, jika tidak pertahankan slug lama
        if ($request->filled('slug') && \Illuminate\Support\Str::slug($request->input('slug')) !== $slug) {
            $newBaseSlug = \Illuminate\Support\Str::slug($request->input('slug'));
            $all = TourismService::getAll();
            $existingSlugs = collect($all)->where('slug', '!=', $slug)->pluck('slug')->all();
            $uniqueSlug = $newBaseSlug;
            $counter = 2;
            while (in_array($uniqueSlug, $existingSlugs)) {
                $uniqueSlug = "{$newBaseSlug}-{$counter}";
                $counter++;
            }
            $validated['slug'] = $uniqueSlug;
            $validated['id'] = $uniqueSlug;
        }

        // Update embed map url dan koordinat dari iframe Google Maps
        $validated['embed_map_url'] = $mapData['embed_map_url'];
        $validated['latitude'] = $mapData['latitude'];
        $validated['longitude'] = $mapData['longitude'];
        $validated['google_maps_url'] = $mapData['google_maps_url'];

        TourismService::updateBySlug($slug, $validated);

        return redirect()->route('admin.tourism.index')->with('success', "Informasi objek wisata '{$validated['nama']}' berhasil diperbarui.");
    }

    /**
     * Ekstrak URL src dan koordinat (opsional) dari kode iframe Google Maps atau URL langsung.
     */
    protected function parseMapIframe(string $rawInput, ?float $fallbackLat = null, ?float $fallbackLng = null): array
    {
        $raw = trim($rawInput);
        $embedUrl = null;

        if (preg_match('/<iframe[^>]+src=["\']([^"\']+)["\']/i', $raw, $matches)) {
            $embedUrl = html_entity_decode(trim($matches[1]), ENT_QUOTES, 'UTF-8');
        } elseif (filter_var($raw, FILTER_VALIDATE_URL)) {
            $embedUrl = $raw;
        }

        if (!$embedUrl || !preg_match('/^https?:\/\//i', $embedUrl)) {
            return [
                'embed_map_url' => null,
                'latitude' => $fallbackLat ?? -4.1834,
                'longitude' => $fallbackLng ?? 119.6272,
                'google_maps_url' => 'https://maps.google.com/?q=' . ($fallbackLat ?? -4.1834) . ',' . ($fallbackLng ?? 119.6272),
            ];
        }

        $lat = $fallbackLat ?? -4.1834;
        $lng = $fallbackLng ?? 119.6272;

        if (preg_match('/!2d(-?\d+(?:\.\d+)?)!3d(-?\d+(?:\.\d+)?)/', $embedUrl, $coordMatch)) {
            $lng = (float) $coordMatch[1];
            $lat = (float) $coordMatch[2];
        } elseif (preg_match('/[?&]q=(-?\d+(?:\.\d+)?),\s*(-?\d+(?:\.\d+)?)/', $embedUrl, $coordMatch)) {
            $lat = (float) $coordMatch[1];
            $lng = (float) $coordMatch[2];
        }

        return [
            'embed_map_url' => $embedUrl,
            'latitude' => $lat,
            'longitude' => $lng,
            'google_maps_url' => "https://maps.google.com/?q={$lat},{$lng}",
        ];
    }

    /**
     * Menghapus objek wisata dari direktori (Delete)
     */
    public function destroy(string $slug): RedirectResponse
    {
        $wisata = TourismService::getBySlug($slug);

        if (!$wisata) {
            return redirect()->route('admin.tourism.index')->with('error', 'Destinasi wisata tidak ditemukan.');
        }

        $nama = $wisata['nama'] ?? 'Objek Wisata';
        TourismService::deleteBySlug($slug);

        return redirect()->route('admin.tourism.index')->with('success', "Objek wisata '{$nama}' berhasil dihapus dari sistem.");
    }

    /**
     * Mengembalikan data destinasi wisata ke pengaturan bawaan
     */
    public function reset(): RedirectResponse
    {
        TourismService::resetToDefault();

        return redirect()->route('admin.tourism.index')->with('success', 'Seluruh data destinasi pariwisata berhasil dikembalikan ke pengaturan bawaan.');
    }
}
