<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Roles
        $superAdminRole = \App\Models\Role::forceCreate(['name' => 'Super Admin', 'slug' => 'super-admin']);
        $productAdminRole = \App\Models\Role::forceCreate(['name' => 'Admin Produk', 'slug' => 'admin-produk']);
        $orderAdminRole = \App\Models\Role::forceCreate(['name' => 'Admin Order', 'slug' => 'admin-order']);

        // Create Admin User
        $admin = User::forceCreate([
            'name' => 'Super Admin',
            'email' => 'admin@atcha.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        \App\Models\UserRole::forceCreate(['user_id' => $admin->id, 'role_id' => $superAdminRole->id]);

        // Create Categories
        $categories = ['Men Shoes', 'Men Sandals', 'Women Shoes', 'Women Sandals', 'Accessories', 'Sale', 'New Arrival'];
        foreach ($categories as $cat) {
            \App\Models\Category::forceCreate([
                'name' => $cat,
                'slug' => \Illuminate\Support\Str::slug($cat),
            ]);
        }

        // Create Brands
        $brand = \App\Models\Brand::forceCreate([
            'name' => 'ATCHA Footwear',
            'slug' => 'atcha-footwear',
        ]);

        // Create Dummy Product for Cart Testing
        $product = \App\Models\Product::forceCreate([
            'category_id' => 1,
            'brand_id' => $brand->id,
            'name' => 'ATCHA Urban Sneaker Black',
            'slug' => 'atcha-urban-sneaker-black',
            'sku' => 'ATC-URB-BLK',
            'description' => 'Sepatu sneaker premium untuk keseharian Anda.',
            'price' => 399000,
        ]);

        $variant = \App\Models\ProductVariant::forceCreate([
            'product_id' => $product->id,
            'sku' => 'ATC-URB-BLK-42',
        ]);

        \App\Models\Inventory::forceCreate([
            'product_variant_id' => $variant->id,
            'quantity' => 10,
        ]);
    }
}
