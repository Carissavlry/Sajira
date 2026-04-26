<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $merchant = auth()->user()->merchantProfile;
        $products = $merchant->products()->withTrashed()->latest()->get();
        return view('merchant.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('merchant.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => ['required', 'string', 'max:150'],
            'description'  => ['nullable', 'string'],
            'photo'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'ori_price'    => ['nullable', 'numeric', 'min:0'],
            'disc_price'   => ['required', 'numeric', 'min:0'],
            'stock'        => ['required', 'integer', 'min:0'],
            'max_per_user' => ['nullable', 'integer', 'min:1'],
            'avail_time'      => ['nullable', 'string', 'max:100'],
            'pickup_deadline' => ['nullable', 'date_format:H:i'],
            'pickup_mtd'      => ['required', 'in:takeaway,delivery,both'],
            'category_id'  => ['nullable', 'exists:categories,id'],
        ]);

        if ($request->ori_price && $request->ori_price <= $request->disc_price) {
            return back()->withInput()
                ->withErrors(['ori_price' => 'Harga asli harus lebih besar dari harga diskon.']);
        }

        $data             = $request->except('photo');
        $data['merch_id'] = auth()->user()->merchantProfile->id;
        $data['ori_price']    = $request->ori_price ?: null;
        $data['max_per_user']    = $request->max_per_user ?: null;
        $data['pickup_deadline'] = $request->pickup_deadline ?: null;

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('merchant.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product)
    {
        $this->authorizeProduct($product);
        return view('merchant.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $this->authorizeProduct($product);
        $categories = Category::all();
        return view('merchant.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $this->authorizeProduct($product);

        $request->validate([
            'name'         => ['required', 'string', 'max:150'],
            'description'  => ['nullable', 'string'],
            'photo'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'ori_price'    => ['nullable', 'numeric', 'min:0'],
            'disc_price'   => ['required', 'numeric', 'min:0'],
            'stock'        => ['required', 'integer', 'min:0'],
            'max_per_user' => ['nullable', 'integer', 'min:1'],
            'avail_time'      => ['nullable', 'string', 'max:100'],
            'pickup_deadline' => ['nullable', 'date_format:H:i'],
            'pickup_mtd'      => ['required', 'in:takeaway,delivery,both'],
            'category_id'  => ['nullable', 'exists:categories,id'],
        ]);

        if ($request->ori_price && $request->ori_price <= $request->disc_price) {
            return back()->withInput()
                ->withErrors(['ori_price' => 'Harga asli harus lebih besar dari harga diskon.']);
        }

        $data = $request->except('photo');
        $data['ori_price']    = $request->ori_price ?: null;
        $data['max_per_user']    = $request->max_per_user ?: null;
        $data['pickup_deadline'] = $request->pickup_deadline ?: null;
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('merchant.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $this->authorizeProduct($product);
        $product->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }

    public function toggle(Product $product)
    {
        $this->authorizeProduct($product);
        $product->update(['is_active' => !$product->is_active]);
        $status = $product->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Produk berhasil {$status}.");
    }

    private function authorizeProduct(Product $product): void
    {
        $merchantId = auth()->user()->merchantProfile->id;
        if ($product->merch_id !== $merchantId) {
            abort(403);
        }
    }
}