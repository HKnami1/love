<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::latest()->get();

        return view('products.index', compact('products'));
    }

    public function create(): View
    {
        return view('products.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $attributes = $request->only([
            'kode_produk',
            'nama_produk',
            'kategori',
            'harga',
            'stok',
            'deskripsi',
        ]);
        $attributes['stok'] = $attributes['stok'] ?? 0;

        Product::create($attributes);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $attributes = $request->only([
            'kode_produk',
            'nama_produk',
            'kategori',
            'harga',
            'stok',
            'deskripsi',
        ]);
        $attributes['stok'] = $attributes['stok'] ?? 0;

        $product->update($attributes);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
