<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\News;

class HomeController extends Controller
{
    public function index()
    {
        $news = News::where('is_published', true)
            ->latest('published_at')
            ->take(3)
            ->get();

        $galleries = Gallery::where('is_active', true)
            ->latest()
            ->take(8)
            ->get();

        return view('home', compact(
            'news',
            'galleries'
        ));
    }
}
