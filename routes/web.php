<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik (Company Profile)
|--------------------------------------------------------------------------
*/
Route::controller(PublicController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/tentang', 'about')->name('about');
    Route::get('/layanan', 'services')->name('services');
    Route::get('/berita', 'articles')->name('articles');
    Route::get('/berita/{slug}', 'article')->name('article.show');
    Route::get('/galeri', 'gallery')->name('gallery');
    Route::get('/kontak', 'contact')->name('contact');
});

/*
|--------------------------------------------------------------------------
| Halaman Admin (Backend)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // Login (hanya untuk tamu / belum login)
    Route::middleware('admin.guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])
            ->middleware('throttle:10,1')
            ->name('login.process');
    });

    // Semua route di bawah ini DILINDUNGI middleware 'admin'
    Route::middleware('admin')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('articles', ArticleController::class)
            ->except('show')->parameters(['articles' => 'article']);

        Route::resource('products', ProductController::class)
            ->except('show')->parameters(['products' => 'product']);

        Route::resource('galleries', GalleryController::class)
            ->except('show')->parameters(['galleries' => 'gallery']);

        Route::resource('profiles', CompanyProfileController::class)
            ->except('show')->parameters(['profiles' => 'profile']);

        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/products/pdf', [ReportController::class, 'productsPdf'])->name('reports.products.pdf');
        Route::get('reports/articles/pdf', [ReportController::class, 'articlesPdf'])->name('reports.articles.pdf');
    });
});
