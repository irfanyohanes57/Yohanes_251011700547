<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'articles'           => Article::count(),
            'articles_published' => Article::published()->count(),
            'products'           => Product::count(),
            'products_active'    => Product::where('is_active', true)->count(),
            'galleries'          => Gallery::count(),
            'profiles'           => CompanyProfile::count(),
        ];

        return view('admin.dashboard', [
            'stats'          => $stats,
            'latestArticles' => Article::latest()->take(5)->get(),
            'latestProducts' => Product::latest()->take(5)->get(),
        ]);
    }
}
