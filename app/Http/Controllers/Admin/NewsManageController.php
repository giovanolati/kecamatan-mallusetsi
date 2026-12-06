<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Post;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NewsManageController extends Controller
{
    public function index(Request $request): View
    {
        $query = Post::query()->with('author');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('ringkasan', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $status = strtolower($request->input('status'));
            if ($status === 'terbit' || $status === 'published' || $status === '1') {
                $query->where('is_published', true);
            } elseif ($status === 'draft' || $status === '0') {
                $query->where('is_published', false);
            }
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        $totalPosts = Post::count();
        $publishedPosts = Post::where('is_published', true)->count();
        $draftPosts = Post::where('is_published', false)->count();
        $categories = Post::distinct()->pluck('category')->filter()->values();
        $categoriesCount = $categories->count();

        $posts = $query->latest('published_at')->latest('created_at')->paginate(12)->withQueryString();
        $newsImageRatio = Profile::first()?->settings['news_image_ratio'] ?? '16:9';

        return view('admin.news.index', compact(
            'posts',
            'totalPosts',
            'publishedPosts',
            'draftPosts',
            'categories',
            'categoriesCount',
            'newsImageRatio'
        ));
    }

    public function updateImageRatio(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'news_image_ratio' => ['required', 'in:16:9,4:3,3:2,1:1,21:9'],
        ]);

        $profile = Profile::first();
        if ($profile) {
            $settings = $profile->system_settings ?? [];
            $settings['news_image_ratio'] = $validated['news_image_ratio'];
            $profile->system_settings = $settings;
            $profile->save();
        }

        return back()->with('success', "Rasio gambar berita berhasil diperbarui menjadi {$validated['news_image_ratio']}.");
    }

    public function create(): View
    {
        return view('admin.news.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'gambar_pendukung' => ['nullable', 'array'],
            'gambar_pendukung.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'keterangan_gambar_pendukung' => ['nullable', 'array'],
            'keterangan_gambar_pendukung.*' => ['nullable', 'string', 'max:255'],
            'tanggal_kegiatan' => ['nullable', 'date'],
            'lokasi_kegiatan' => ['nullable', 'string', 'max:255'],
            'penyelenggara' => ['nullable', 'string', 'max:255'],
            'sumber' => ['nullable', 'string', 'max:255'],
            'sorotan' => ['nullable', 'array'],
            'sorotan.*' => ['nullable', 'string'],
            'rincian' => ['nullable', 'array'],
            'rincian.*.komponen' => ['nullable', 'string'],
            'rincian.*.keterangan' => ['nullable', 'string'],
            'is_published' => ['nullable'],
        ]);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('posts', 'public');
        }

        // Format Foto Pendukung (Bisa Lebih Dari 1 Gambar)
        $supportingImages = [];
        if ($request->hasFile('gambar_pendukung')) {
            $files = $request->file('gambar_pendukung');
            $captions = $request->input('keterangan_gambar_pendukung', []);
            foreach ($files as $idx => $file) {
                if ($file && $file->isValid()) {
                    $path = $file->store('posts/supporting', 'public');
                    $caption = trim($captions[$idx] ?? '');
                    $supportingImages[] = [
                        'path' => $path,
                        'caption' => $caption,
                    ];
                }
            }
        }
        if (empty($supportingImages) && $request->has('gambar_pendukung') && is_array($request->input('gambar_pendukung'))) {
            $captions = $request->input('keterangan_gambar_pendukung', []);
            foreach ($request->input('gambar_pendukung') as $idx => $item) {
                if (is_array($item)) {
                    $p = $item['path'] ?? $item['url'] ?? '';
                    $c = $item['caption'] ?? $item['keterangan'] ?? '';
                    if (!empty($p)) {
                        $supportingImages[] = ['path' => $p, 'caption' => $c];
                    }
                } elseif (is_string($item) && !empty(trim($item))) {
                    $supportingImages[] = [
                        'path' => trim($item),
                        'caption' => trim($captions[$idx] ?? ''),
                    ];
                }
            }
        }
        $gambarPendukung = !empty($supportingImages) ? $supportingImages : null;

        $isPublished = $request->boolean('is_published', true);

        // Format List Sorotan (Poin-poin penting)
        $sorotan = null;
        if ($request->has('sorotan') && is_array($request->input('sorotan'))) {
            $filteredSorotan = array_values(array_filter(array_map('trim', $request->input('sorotan')), fn ($val) => $val !== ''));
            if (!empty($filteredSorotan)) {
                $sorotan = $filteredSorotan;
            }
        }

        // Format Tabel Rincian Pelaksanaan (Komponen & Keterangan)
        $rincian = null;
        if ($request->has('rincian') && is_array($request->input('rincian'))) {
            $filteredRincian = [];
            foreach ($request->input('rincian') as $row) {
                $komponen = trim($row['komponen'] ?? '');
                $keterangan = trim($row['keterangan'] ?? '');
                if ($komponen !== '' || $keterangan !== '') {
                    $filteredRincian[] = [
                        'komponen' => $komponen,
                        'keterangan' => $keterangan,
                    ];
                }
            }
            if (!empty($filteredRincian)) {
                $rincian = $filteredRincian;
            }
        }

        // Cari ID user yang valid sebagai author
        $authorId = auth()->user()?->id_user
            ?? DB::table('users')->where('role', 'admin')->value('id_user')
            ?? DB::table('users')->value('id_user');

        $post = Post::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'ringkasan' => $validated['ringkasan'] ?? Str::limit(strip_tags($validated['content']), 140),
            'content' => $validated['content'],
            'thumbnail' => $thumbnailPath,
            'gambar_pendukung' => $gambarPendukung,
            'tanggal_kegiatan' => $validated['tanggal_kegiatan'] ?? now()->toDateString(),
            'lokasi_kegiatan' => $validated['lokasi_kegiatan'] ?? 'Kecamatan Mallusetasi, Kab. Barru',
            'penyelenggara' => $validated['penyelenggara'] ?? 'Pemerintah Kecamatan Mallusetasi',
            'sumber' => $validated['sumber'] ?? 'Berita Resmi Kecamatan',
            'sorotan' => $sorotan,
            'rincian' => $rincian,
            'is_published' => $isPublished,
            'author_id' => $authorId,
            'published_at' => $isPublished ? now() : null,
        ]);

        // Sinkronisasi ke entitas Berita
        Berita::updateOrCreate(
            ['slug' => $post->slug],
            [
                'judul' => $post->title,
                'slug' => $post->slug,
                'kategori' => $post->category,
                'ringkasan' => $post->ringkasan,
                'isi' => $post->content,
                'gambar' => $post->thumbnail,
                'gambar_pendukung' => $post->gambar_pendukung,
                'tanggal_kegiatan' => $post->tanggal_kegiatan,
                'tanggal_terbit' => $post->published_at ?? now(),
                'lokasi_kegiatan' => $post->lokasi_kegiatan,
                'penyelenggara' => $post->penyelenggara,
                'sumber' => $post->sumber,
                'sorotan' => $post->sorotan,
                'rincian' => $post->rincian,
            ]
        );

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil disimpan dan dipublikasikan.');
    }

    public function show(string $id): RedirectResponse
    {
        $post = Post::findOrFail($id);
        return redirect()->route('news.show', $post->slug);
    }

    public function edit(string $id): View
    {
        $post = Post::findOrFail($id);
        return view('admin.news.edit', compact('post'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $post = Post::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'gambar_pendukung' => ['nullable', 'array'],
            'gambar_pendukung.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'keterangan_gambar_pendukung' => ['nullable', 'array'],
            'keterangan_gambar_pendukung.*' => ['nullable', 'string', 'max:255'],
            'tanggal_kegiatan' => ['nullable', 'date'],
            'lokasi_kegiatan' => ['nullable', 'string', 'max:255'],
            'penyelenggara' => ['nullable', 'string', 'max:255'],
            'sumber' => ['nullable', 'string', 'max:255'],
            'sorotan' => ['nullable', 'array'],
            'sorotan.*' => ['nullable', 'string'],
            'rincian' => ['nullable', 'array'],
            'rincian.*.komponen' => ['nullable', 'string'],
            'rincian.*.keterangan' => ['nullable', 'string'],
            'is_published' => ['nullable'],
        ]);

        $thumbnailPath = $post->thumbnail;
        if ($request->hasFile('thumbnail')) {
            if ($post->thumbnail && !Str::startsWith($post->thumbnail, ['http://', 'https://'])) {
                Storage::disk('public')->delete($post->thumbnail);
            }
            $thumbnailPath = $request->file('thumbnail')->store('posts', 'public');
        }

        // Format Foto Pendukung (Existing yang dipertahankan + File baru yang diunggah)
        $supportingImages = [];
        $retainedPaths = $request->input('existing_gambar_pendukung', []);
        $existingCaptions = $request->input('existing_keterangan_gambar_pendukung', []);

        // Hapus fisik berkas foto lama yang dibuang oleh admin
        $oldList = $post->gambar_pendukung ?? [];
        if (is_array($oldList)) {
            foreach ($oldList as $oldItem) {
                $oldPath = is_array($oldItem) ? ($oldItem['path'] ?? '') : (is_string($oldItem) ? $oldItem : '');
                if (!empty($oldPath) && !in_array($oldPath, (array) $retainedPaths)) {
                    if (!Str::startsWith($oldPath, ['http://', 'https://'])) {
                        Storage::disk('public')->delete($oldPath);
                    }
                }
            }
        }

        // Pertahankan foto lama yang tidak dihapus
        if (is_array($retainedPaths)) {
            foreach ($retainedPaths as $idx => $path) {
                if (!empty($path)) {
                    $supportingImages[] = [
                        'path' => $path,
                        'caption' => trim($existingCaptions[$idx] ?? ''),
                    ];
                }
            }
        }

        // Tambah berkas foto pendukung baru
        if ($request->hasFile('gambar_pendukung')) {
            $newFiles = $request->file('gambar_pendukung');
            $newCaptions = $request->input('keterangan_gambar_pendukung', []);
            foreach ($newFiles as $idx => $file) {
                if ($file && $file->isValid()) {
                    $path = $file->store('posts/supporting', 'public');
                    $caption = trim($newCaptions[$idx] ?? '');
                    $supportingImages[] = [
                        'path' => $path,
                        'caption' => $caption,
                    ];
                }
            }
        }

        // Jika dikirim langsung sebagai array data (misal seeder/test)
        if ($request->has('gambar_pendukung') && is_array($request->input('gambar_pendukung'))) {
            $captions = $request->input('keterangan_gambar_pendukung', []);
            foreach ($request->input('gambar_pendukung') as $idx => $item) {
                if (is_array($item)) {
                    $p = $item['path'] ?? $item['url'] ?? '';
                    $c = $item['caption'] ?? $item['keterangan'] ?? '';
                    if (!empty($p)) {
                        $supportingImages[] = ['path' => $p, 'caption' => $c];
                    }
                } elseif (is_string($item) && !empty(trim($item))) {
                    $supportingImages[] = [
                        'path' => trim($item),
                        'caption' => trim($captions[$idx] ?? ''),
                    ];
                }
            }
        }
        $gambarPendukung = !empty($supportingImages) ? $supportingImages : null;

        $isPublished = $request->boolean('is_published');
        $publishedAt = $post->published_at;
        if ($isPublished && !$post->is_published) {
            $publishedAt = now();
        }

        // Format List Sorotan (Poin-poin penting)
        $sorotan = null;
        if ($request->has('sorotan') && is_array($request->input('sorotan'))) {
            $filteredSorotan = array_values(array_filter(array_map('trim', $request->input('sorotan')), fn ($val) => $val !== ''));
            if (!empty($filteredSorotan)) {
                $sorotan = $filteredSorotan;
            }
        }

        // Format Tabel Rincian Pelaksanaan (Komponen & Keterangan)
        $rincian = null;
        if ($request->has('rincian') && is_array($request->input('rincian'))) {
            $filteredRincian = [];
            foreach ($request->input('rincian') as $row) {
                $komponen = trim($row['komponen'] ?? '');
                $keterangan = trim($row['keterangan'] ?? '');
                if ($komponen !== '' || $keterangan !== '') {
                    $filteredRincian[] = [
                        'komponen' => $komponen,
                        'keterangan' => $keterangan,
                    ];
                }
            }
            if (!empty($filteredRincian)) {
                $rincian = $filteredRincian;
            }
        }

        $post->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'ringkasan' => $validated['ringkasan'] ?? Str::limit(strip_tags($validated['content']), 140),
            'content' => $validated['content'],
            'thumbnail' => $thumbnailPath,
            'gambar_pendukung' => $gambarPendukung,
            'tanggal_kegiatan' => $validated['tanggal_kegiatan'] ?? $post->tanggal_kegiatan ?? now()->toDateString(),
            'lokasi_kegiatan' => $validated['lokasi_kegiatan'] ?? $post->lokasi_kegiatan ?? 'Kecamatan Mallusetasi, Kab. Barru',
            'penyelenggara' => $validated['penyelenggara'] ?? $post->penyelenggara ?? 'Pemerintah Kecamatan Mallusetasi',
            'sumber' => $validated['sumber'] ?? $post->sumber ?? 'Berita Resmi Kecamatan',
            'sorotan' => $sorotan,
            'rincian' => $rincian,
            'is_published' => $isPublished,
            'published_at' => $publishedAt,
        ]);

        // Sinkronisasi ke entitas Berita
        Berita::updateOrCreate(
            ['slug' => $post->slug],
            [
                'judul' => $post->title,
                'slug' => $post->slug,
                'kategori' => $post->category,
                'ringkasan' => $post->ringkasan,
                'isi' => $post->content,
                'gambar' => $post->thumbnail,
                'gambar_pendukung' => $post->gambar_pendukung,
                'tanggal_kegiatan' => $post->tanggal_kegiatan,
                'tanggal_terbit' => $post->published_at ?? now(),
                'lokasi_kegiatan' => $post->lokasi_kegiatan,
                'penyelenggara' => $post->penyelenggara,
                'sumber' => $post->sumber,
                'sorotan' => $post->sorotan,
                'rincian' => $post->rincian,
            ]
        );

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $post = Post::findOrFail($id);

        if ($post->thumbnail && !Str::startsWith($post->thumbnail, ['http://', 'https://'])) {
            Storage::disk('public')->delete($post->thumbnail);
        }

        if (!empty($post->gambar_pendukung) && is_array($post->gambar_pendukung)) {
            foreach ($post->gambar_pendukung as $item) {
                $p = is_array($item) ? ($item['path'] ?? '') : (is_string($item) ? $item : '');
                if (!empty($p) && !Str::startsWith($p, ['http://', 'https://'])) {
                    Storage::disk('public')->delete($p);
                }
            }
        }

        // Hapus juga dari Berita
        Berita::where('slug', $post->slug)->delete();

        $post->delete();

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dihapus.');
    }
}
