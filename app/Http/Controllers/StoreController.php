<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StoreController extends Controller
{
    public function index()
    {
        $bestsellers = \App\Models\Product::with(['images', 'category'])->where('is_active', true)->where('is_best_seller', true)->latest()->take(8)->get();
        $newArrivals = \App\Models\Product::with(['images', 'category'])->where('is_active', true)->where('is_new_arrival', true)->latest()->take(8)->get();
        $sales = \App\Models\Product::with(['images', 'category'])->where('is_active', true)->where('is_sale', true)->latest()->take(8)->get();
        
        // Fallback if empty (for bestsellers)
        if ($bestsellers->isEmpty()) {
            $bestsellers = \App\Models\Product::with(['images', 'category'])->where('is_active', true)->latest()->take(8)->get();
        }

        return view('welcome', [
            'title' => 'Home - ATCHA Footwear',
            'metaDescription' => 'ATCHA Footwear menyediakan koleksi sepatu dan sandal berkualitas premium untuk pria dan wanita. Step Into Comfort, Walk With Confidence.',
            'bestsellers' => $bestsellers,
            'newArrivals' => $newArrivals,
            'sales' => $sales
        ]);
    }

    public function catalog(Request $request)
    {
        $query = \App\Models\Product::with(['images', 'category'])->where('is_active', true);

        // Filter by Category
        if ($request->has('category') && $request->category != '') {
            $catSlug = $request->category;
            // Exact match or prefix match to prevent 'men' matching 'women'
            if ($catSlug === 'men') {
                $query->whereHas('category', function($q) {
                    $q->where('slug', 'men')->orWhere('slug', 'like', 'men-%');
                });
            } elseif ($catSlug === 'women') {
                $query->whereHas('category', function($q) {
                    $q->where('slug', 'women')->orWhere('slug', 'like', 'women-%');
                });
            } else {
                $query->whereHas('category', function($q) use ($catSlug) {
                    $q->where('slug', $catSlug);
                });
            }
        }

        // Search by Product Name
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter by Label
        if ($request->has('label') && $request->label != '') {
            $label = $request->label;
            if (in_array($label, ['is_best_seller', 'is_new_arrival', 'is_featured', 'is_sale'])) {
                $query->where($label, true);
            }
        }

        // Sort
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'latest':
                default:
                    $query->orderBy('created_at', 'desc');
                    break;
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = \App\Models\Category::all();

        return view('store.catalog', [
            'title' => 'Katalog Produk - ATCHA Footwear',
            'metaDescription' => 'Jelajahi koleksi terbaru dari ATCHA Footwear. Temukan sepatu dan sandal yang tepat untuk gaya kasual dan formal Anda.',
            'products' => $products,
            'categories' => $categories
        ]);
    }

    public function show($slug)
    {
        $product = \App\Models\Product::with(['images', 'category', 'variants'])->where('slug', $slug)->where('is_active', true)->firstOrFail();
        
        return view('store.product', [
            'title' => $product->name . ' - ATCHA Footwear',
            'metaDescription' => Str::limit(strip_tags($product->description), 150),
            'product' => $product
        ]);
    }
}
