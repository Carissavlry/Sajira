<?php

namespace App\Http\Controllers\Consumer;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    public function show(Product $product)
    {
        // Hanya tampilkan produk aktif dari merchant approved
        if (!$product->is_active || !$product->merchant->isApproved()) {
            abort(404);
        }

        return view('consumer.products.show', compact('product'));
    }
}