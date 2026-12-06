<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Product;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('admin.reports.index', [
            'categories'    => Product::CATEGORIES,
            'productCount'  => Product::count(),
            'articleCount'  => Article::count(),
        ]);
    }

    /** Laporan Produk/Layanan -> PDF (DomPDF). ?download=1 untuk unduh langsung. */
    public function productsPdf(Request $request)
    {
        $request->validate([
            'category' => ['nullable', 'string', 'max:60'],
            'status'   => ['nullable', 'in:active,inactive'],
        ]);

        $products = Product::query()
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->when($request->status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($request->status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->orderBy('category')->orderBy('name')
            ->get();

        $pdf = Pdf::loadView('admin.reports.products_pdf', [
            'products' => $products,
            'site'     => Setting::allWithDefaults(),
            'filters'  => ['category' => $request->category, 'status' => $request->status],
            'printedBy' => $request->session()->get('admin.name'),
        ])->setPaper('a4', 'portrait');

        $filename = 'laporan-produk-layanan-'.now()->format('Ymd-His').'.pdf';

        return $request->boolean('download') ? $pdf->download($filename) : $pdf->stream($filename);
    }

    /** Laporan Artikel -> PDF */
    public function articlesPdf(Request $request)
    {
        $request->validate([
            'status' => ['nullable', 'in:draft,published'],
        ]);

        $articles = Article::with('author')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->get();

        $pdf = Pdf::loadView('admin.reports.articles_pdf', [
            'articles'  => $articles,
            'site'      => Setting::allWithDefaults(),
            'status'    => $request->status,
            'printedBy' => $request->session()->get('admin.name'),
        ])->setPaper('a4', 'portrait');

        $filename = 'laporan-artikel-'.now()->format('Ymd-His').'.pdf';

        return $request->boolean('download') ? $pdf->download($filename) : $pdf->stream($filename);
    }
}
