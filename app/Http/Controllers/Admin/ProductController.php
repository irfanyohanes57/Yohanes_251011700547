<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->q.'%'))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', [
            'products'   => $products,
            'categories' => Product::CATEGORIES,
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product'    => new Product(['is_active' => true]),
            'categories' => Product::CATEGORIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = ImageUploader::store($request->file('image'), 'products');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk/Layanan berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product'    => $product,
            'categories' => Product::CATEGORIES,
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            ImageUploader::delete($product->image);
            $data['image'] = ImageUploader::store($request->file('image'), 'products');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk/Layanan berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        ImageUploader::delete($product->image);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk/Layanan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name'        => ['required', 'string', 'max:120'],
            'category'    => ['required', Rule::in(Product::CATEGORIES)],
            'description' => ['required', 'string', 'min:10'],
            'price'       => ['required', 'integer', 'min:0', 'max:100000000'],
            'price_unit'  => ['nullable', 'string', 'max:30'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
