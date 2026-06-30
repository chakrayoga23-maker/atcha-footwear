<?php

$dir = __DIR__ . '/database/migrations';
$files = scandir($dir);

$migrations = [
    'create_roles_table' => <<<'EOT'
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
EOT,
    'create_user_roles_table' => <<<'EOT'
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('role_id')->constrained()->onDelete('cascade');
            $table->primary(['user_id', 'role_id']);
            $table->timestamps();
EOT,
    'create_categories_table' => <<<'EOT'
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->foreignId('parent_id')->nullable()->constrained('categories')->onDelete('set null');
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
EOT,
    'create_brands_table' => <<<'EOT'
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('logo')->nullable();
            $table->timestamps();
EOT,
    'create_products_table' => <<<'EOT'
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('brand_id')->nullable()->constrained()->onDelete('set null');
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku')->unique();
            $table->text('description')->nullable();
            $table->text('short_description')->nullable();
            $table->decimal('price', 12, 2);
            $table->decimal('sale_price', 12, 2)->nullable();
            $table->decimal('weight', 8, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_new_arrival')->default(false);
            $table->boolean('is_best_seller')->default(false);
            $table->timestamps();
EOT,
    'create_product_images_table' => <<<'EOT'
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('image_path');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
EOT,
    'create_product_variants_table' => <<<'EOT'
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('sku')->unique();
            $table->json('attributes')->nullable(); // {size, color}
            $table->decimal('price_override', 12, 2)->nullable();
            $table->timestamps();
EOT,
    'create_sizes_table' => <<<'EOT'
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->timestamps();
EOT,
    'create_colors_table' => <<<'EOT'
            $table->id();
            $table->string('name');
            $table->string('hex_code');
            $table->timestamps();
EOT,
    'create_inventories_table' => <<<'EOT'
            $table->id();
            $table->foreignId('product_variant_id')->constrained()->onDelete('cascade');
            $table->integer('quantity')->default(0);
            $table->integer('low_stock_threshold')->default(5);
            $table->timestamps();
EOT,
    'create_carts_table' => <<<'EOT'
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('session_id')->nullable();
            $table->timestamps();
EOT,
    'create_cart_items_table' => <<<'EOT'
            $table->id();
            $table->foreignId('cart_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_variant_id')->constrained()->onDelete('cascade');
            $table->integer('quantity')->default(1);
            $table->timestamps();
EOT,
    'create_wishlists_table' => <<<'EOT'
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->timestamps();
EOT,
    'create_orders_table' => <<<'EOT'
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('order_number')->unique();
            $table->string('status')->default('pending');
            $table->decimal('total_amount', 12, 2);
            $table->decimal('shipping_cost', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
EOT,
    'create_order_items_table' => <<<'EOT'
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_variant_id')->nullable()->constrained()->onDelete('set null');
            $table->json('product_snapshot')->nullable();
            $table->integer('quantity')->default(1);
            $table->decimal('unit_price', 12, 2);
            $table->timestamps();
EOT,
    'create_payments_table' => <<<'EOT'
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->string('method');
            $table->decimal('amount', 12, 2);
            $table->string('status')->default('pending');
            $table->string('proof_image')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();
EOT,
    'create_shipping_addresses_table' => <<<'EOT'
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('order_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('phone');
            $table->text('address');
            $table->string('city');
            $table->string('province');
            $table->string('postal_code');
            $table->boolean('is_default')->default(false);
            $table->timestamps();
EOT,
    'create_shipments_table' => <<<'EOT'
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->string('courier');
            $table->string('service')->nullable();
            $table->string('tracking_number')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamps();
EOT,
    'create_coupons_table' => <<<'EOT'
            $table->id();
            $table->string('code')->unique();
            $table->string('type')->default('fixed'); // fixed / percent
            $table->decimal('value', 12, 2);
            $table->decimal('min_purchase', 12, 2)->default(0);
            $table->integer('max_uses')->nullable();
            $table->integer('used_count')->default(0);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
EOT,
    'create_coupon_usages_table' => <<<'EOT'
            $table->id();
            $table->foreignId('coupon_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->timestamps();
EOT,
    'create_reviews_table' => <<<'EOT'
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('order_item_id')->nullable()->constrained()->onDelete('set null');
            $table->integer('rating');
            $table->text('comment')->nullable();
            $table->boolean('is_approved')->default(true);
            $table->timestamps();
EOT,
    'create_review_images_table' => <<<'EOT'
            $table->id();
            $table->foreignId('review_id')->constrained()->onDelete('cascade');
            $table->string('image_path');
            $table->timestamps();
EOT,
    'create_cs_tickets_table' => <<<'EOT'
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('subject');
            $table->string('status')->default('open');
            $table->timestamps();
EOT,
    'create_cs_messages_table' => <<<'EOT'
            $table->id();
            $table->foreignId('cs_ticket_id')->constrained()->onDelete('cascade');
            $table->string('sender_type')->default('user'); // user / admin
            $table->text('message');
            $table->timestamps();
EOT,
    'create_newsletter_subscribers_table' => <<<'EOT'
            $table->id();
            $table->string('email')->unique();
            $table->timestamp('subscribed_at')->nullable();
            $table->timestamps();
EOT,
    'create_contacts_table' => <<<'EOT'
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('subject');
            $table->text('message');
            $table->timestamp('replied_at')->nullable();
            $table->timestamps();
EOT,
    'create_faqs_table' => <<<'EOT'
            $table->id();
            $table->string('category');
            $table->string('question');
            $table->text('answer');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
EOT
];

foreach ($files as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) === 'php') {
        foreach ($migrations as $key => $content) {
            if (strpos($file, $key) !== false) {
                $path = $dir . '/' . $file;
                $fileContent = file_get_contents($path);
                
                // Replace everything between Schema::create(..., function (Blueprint $table) { and });
                $pattern = '/(Schema::create\(\'[a-zA-Z_]+\',\s*function\s*\(Blueprint\s*\$table\)\s*\{)(.*?)(^\s*\}\);)/sm';
                
                $newContent = preg_replace_callback($pattern, function($matches) use ($content) {
                    return $matches[1] . "\n" . $content . "\n" . $matches[3];
                }, $fileContent);
                
                file_put_contents($path, $newContent);
                echo "Updated $file\n";
            }
        }
    }
}
?>
