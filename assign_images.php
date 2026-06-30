<?php

use App\Models\Product;
use App\Models\ProductImage;

$images = [
    'products/media__1782321829351.jpg',
    'products/media__1782321840743.jpg',
    'products/media__1782321862437.jpg',
    'products/media__1782321883579.jpg',
];

$products = Product::take(4)->get();

foreach ($products as $index => $product) {
    if (isset($images[$index])) {
        // Remove existing images to prevent duplication
        $product->images()->delete();
        
        $product->images()->create([
            'image_path' => $images[$index],
            'is_primary' => true,
            'sort_order' => 0
        ]);
        echo "Assigned image " . $images[$index] . " to product " . $product->name . "\n";
    }
}
