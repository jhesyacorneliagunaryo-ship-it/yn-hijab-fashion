<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\SiteContent;
use App\Models\SiteSetting;
use App\Models\AdminActivity;

class ProductController extends Controller
{
    public function catalog()
    {
        $products = Product::orderByDesc('best_seller')->latest()->get();
        $profiles = Profile::latest()->get();

        $contents = SiteContent::all()->keyBy('section')->all();
        $settings = SiteSetting::values();
        return view('home', compact('products', 'profiles', 'contents', 'settings'));
    }

    public function index()
    {
        $products = Product::orderByDesc('best_seller')->latest()->get();

        return view('admin-products', compact('products'));
    }

    public function create()
    {
        return view('admin-product-create', ['product' => new Product()]);
    }

    public function edit(Product $product)
    {
        return view('admin-product-create', compact('product'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        $validated['best_seller'] = $request->boolean('best_seller');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $product = Product::create($validated);
        AdminActivity::record('product.created', 'Produk ditambahkan: ' . $product->name);

        return redirect('/admin/products')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function destroy(Product $product)
    {
        $name = $product->name;
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();
        AdminActivity::record('product.deleted', 'Produk dihapus: ' . $name);

        return redirect('/admin/products')
            ->with('success', 'Produk berhasil dihapus!');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        unset($validated['image']);
        $validated['best_seller'] = $request->boolean('best_seller');
        if ($request->hasFile('image')) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $validated['image'] = $request->file('image')->store('products', 'public');
        }
        $product->update($validated);
        AdminActivity::record('product.updated', 'Produk diperbarui: ' . $product->name);

        return redirect('/admin/products')->with('success', 'Produk berhasil diperbarui!');
    }

    public function collection()
{
    $products = Product::orderByDesc('best_seller')->latest()->get();
    $contents = SiteContent::all()->keyBy('section')->all();
    $siteSettings = SiteSetting::values();

    return view('collection', compact('products', 'contents', 'siteSettings'));
}
}
