<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $query = Post::where('is_published', true);

        if ($request->filled('kategori')) {
            $query->where('category', $request->input('kategori'));
        }

        if ($request->filled('q')) {
            $search = $request->input('q');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $beritaList = $query->latest('published_at')->latest('created_at')->paginate(6)->withQueryString();
        $kategoriList = Post::where('is_published', true)->distinct()->pluck('category')->filter()->values();
        $latestBerita = Post::where('is_published', true)->latest('published_at')->latest('created_at')->first();

        return view('public.news.index', compact('beritaList', 'kategoriList', 'latestBerita'));
    }

    public function show(string $slug): View
    {
        $berita = Post::where('slug', $slug)->first();
        if (!$berita && is_numeric($slug)) {
            $berita = Post::find($slug);
        }

        if (!$berita) {
            $berita = Post::where('is_published', true)->first();
            if (!$berita) {
                abort(404, 'Berita tidak ditemukan.');
            }
        }

        $berita->increment('views');

        $beritaLainnya = Post::where('id_post', '!=', $berita->id_post)
            ->where('is_published', true)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.news.show', compact('berita', 'beritaLainnya'));
    }
}

