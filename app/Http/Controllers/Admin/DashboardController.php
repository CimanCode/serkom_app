<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\News;

class DashboardController extends Controller
{
    public function index()
    {
        $totalNews = News::count();

        $publishedNews = News::where(
            'is_published',
            true
        )->count();

        $totalGallery = Gallery::count();

        $activeGallery = Gallery::where(
            'is_active',
            true
        )->count();

        return view('admin.dashboard', compact(
            'totalNews',
            'publishedNews',
            'totalGallery',
            'activeGallery'
        ));
    }

    public function creat_buku(){

    }
}
