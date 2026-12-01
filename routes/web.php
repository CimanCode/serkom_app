<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| WEBSITE
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/profil-sekolah', function () {
    return view('profil');
})->name('profil');

Route::get('/ekstrakurikuler', function () {
    return view('ekstrakurikuler');
})->name('ekstrakurikuler');

Route::get('/berita', [NewsController::class, 'index'])
    ->name('berita');

Route::get('/berita/{slug}', [NewsController::class, 'show'])
    ->name('berita.show');

Route::get('/galeri', [GalleryController::class, 'index'])
    ->name('galeri');

Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [
            DashboardController::class,
            'index'
        ])->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | Berita
        |--------------------------------------------------------------------------
        */

        Route::post('/berita/{berita}/toggle-publish', [
            AdminNewsController::class,
            'togglePublish'
        ])->name('berita.toggle-publish');

        Route::resource('/berita', AdminNewsController::class)
            ->parameters([
                'berita' => 'berita'
            ]);


        /*
        |--------------------------------------------------------------------------
        | Galeri
        |--------------------------------------------------------------------------
        */

        Route::post('/galeri/{galeri}/toggle-active', [
            AdminGalleryController::class,
            'toggleActive'
        ])->name('galeri.toggle-active');

        Route::resource('/galeri', AdminGalleryController::class)
            ->parameters([
                'galeri' => 'galeri'
            ]);
    });
