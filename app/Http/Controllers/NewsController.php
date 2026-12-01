<?php

namespace App\Http\Controllers;

use App\Models\News;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::where('is_published', true)
            ->latest('published_at')
            ->paginate(9);

        return view('berita', compact('news'));
    }

    public function show($slug)
    {
        $berita = News::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $latestNews = News::where('is_published', true)
            ->where('id', '!=', $berita->id)
            ->latest('published_at')
            ->take(4)
            ->get();

        return view(
            'berita-detail',
            compact('berita', 'latestNews')
        );
    }
}
