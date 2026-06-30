<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class ProductVariantController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'size' => 'required|string|max:50',
            'sku' => 'nullable|string|max:255',
        ]);

        // Define SKU for variant or auto-generate based on product SKU + size
        $sku = $request->sku ?: $product->sku . '-' . strtoupper($request->size);

        // Ensure sku is unique across all variants
        if (ProductVariant::where('sku', $sku)->exists()) {
            return redirect()->back()->withErrors(['sku' => 'SKU varian sudah digunakan (harus unik).'])->withInput();
        }

        $product->variants()->create([
            'sku' => $sku,
            'attributes' => json_encode(['Ukuran' => $request->size])
        ]);

        return redirect()->back()->with('success', 'Varian/Ukuran berhasil ditambahkan.');
    }

    public function destroy(Product $product, ProductVariant $variant)
    {
        $variant->delete();
        return redirect()->back()->with('success', 'Varian/Ukuran berhasil dihapus.');
    }
}
