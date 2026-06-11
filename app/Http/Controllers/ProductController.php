<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::latest()->paginate(10);
        return view('admin.inventaris.index', compact('products'));
    }

    public function create(): View
    {
        return view('admin.inventaris.create');
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.inventaris.index')
                         ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $inventari): View
    {
        return view('admin.inventaris.show', ['product' => $inventari]);
    }

    public function edit(Product $inventari): View
    {
        return view('admin.inventaris.edit', ['product' => $inventari]);
    }

    public function update(UpdateProductRequest $request, Product $inventari): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($inventari->image) {
                Storage::disk('public')->delete($inventari->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        } else {
            unset($data['image']);
        }

        $inventari->update($data);

        return redirect()->route('admin.inventaris.index')
                         ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $inventari): RedirectResponse
    {
        if ($inventari->image) {
            Storage::disk('public')->delete($inventari->image);
        }

        $inventari->delete();

        return redirect()->route('admin.inventaris.index')
                         ->with('success', 'Produk berhasil dihapus.');
    }
}