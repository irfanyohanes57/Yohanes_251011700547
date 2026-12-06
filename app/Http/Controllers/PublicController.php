<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'profile'  => CompanyProfile::active()->where('category', 'Tentang Kami')->first(),
            'products' => Product::where('is_active', true)->latest()->take(6)->get(),
            'articles' => Article::published()->latest('published_at')->take(3)->get(),
            'galleries' => Gallery::latest()->take(6)->get(),
        ]);
    }

    public function about(): View
    {
        return view('public.about', [
            'profiles' => CompanyProfile::active()->get(),
        ]);
    }

    public function services(): View
    {
        $products = Product::where('is_active', true)->orderBy('category')->orderBy('name')->get();

        return view('public.services', [
            'grouped' => $products->groupBy('category'),
        ]);
    }

    public function articles(): View
    {
        return view('public.articles', [
            'articles' => Article::published()->latest('published_at')->paginate(6),
        ]);
    }

    public function article(string $slug): View
    {
        $article = Article::published()->where('slug', $slug)->firstOrFail();

        return view('public.article', [
            'article' => $article,
            'others'  => Article::published()->where('id', '!=', $article->id)->latest('published_at')->take(3)->get(),
        ]);
    }

    public function gallery(): View
    {
        return view('public.gallery', [
            'galleries' => Gallery::latest()->paginate(12),
        ]);
    }

    public function contact(): View
    {
        return view('public.contact');
    }
}
