<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\StoreController;
use App\Http\Controllers\CartController;

Route::get('/', [StoreController::class, 'index'])->name('home');
Route::get('/catalog', [StoreController::class, 'catalog'])->name('catalog');
Route::get('/product/{slug}', [StoreController::class, 'show'])->name('product.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\PaymentController;

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');

Route::get('/payment/{order}', [PaymentController::class, 'show'])->name('payment.show');
Route::post('/payment/{order}', [PaymentController::class, 'process'])->name('payment.process');
Route::get('/checkout/success/{order}', [PaymentController::class, 'success'])->name('checkout.success');

Route::middleware('auth')->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
});

Route::get('/cerita-kami', function () {
    return view('legal', ['title' => 'Cerita Kami', 'content' => '<p>Kisah di balik berdirinya ATCHA Footwear dan visi kami dalam menciptakan alas kaki premium.</p><br><h2 class="text-xl font-bold mt-6 mb-2">Tim Kami / Pengembang</h2><p>Website e-commerce ini dikembangkan sebagai tugas akhir mata kuliah E-Commerce oleh:</p><ul class="list-disc pl-5 mt-2 mb-4"><li><strong>Chakra Yoga Pambayun</strong> (NIM: 221011400504)</li><li><strong>Atin Suprihatni</strong> (NIM: 221011400501)</li></ul>']);
})->name('info.cerita');

Route::get('/bahan-premium', function () {
    return view('legal', ['title' => 'Bahan Premium', 'content' => '<p>Kami hanya menggunakan material kulit dan bahan sintetis berkualitas tinggi yang telah lolos uji ketahanan.</p>']);
})->name('info.bahan');

Route::get('/toko-kami', function () {
    return view('legal', ['title' => 'Toko Kami', 'content' => '<p>Kunjungi gerai fisik kami di berbagai kota besar di Indonesia.</p>']);
})->name('info.toko');

Route::get('/cara-berbelanja', function () {
    return view('legal', ['title' => 'Cara Berbelanja', 'content' => '<p>Panduan lengkap tentang cara memilih, memesan, dan melacak pembelian sepatu idaman Anda.</p>']);
})->name('info.cara-belanja');

Route::get('/konfirmasi-pembayaran', function () {
    return view('legal', ['title' => 'Konfirmasi Pembayaran', 'content' => '<p>Silakan isi formulir konfirmasi setelah Anda melakukan transfer bank.</p>']);
})->name('info.konfirmasi');

Route::get('/pengiriman-lacak', function () {
    return view('legal', ['title' => 'Pengiriman & Lacak', 'content' => '<p>Informasi mengenai estimasi pengiriman dan nomor resi kurir.</p>']);
})->name('info.pengiriman');

Route::get('/hubungi-kami', function () {
    return view('legal', ['title' => 'Hubungi Kami', 'content' => '<p>Tim customer service kami siap membantu Anda 24/7 melalui email, WhatsApp, atau live chat.</p>']);
})->name('info.hubungi');

Route::post('/newsletter', function () {
    return back()->with('success', 'Terima kasih telah mendaftar newsletter kami!');
})->name('newsletter.subscribe');

Route::get('/about', function () {
    return view('legal', ['title' => 'Tentang Kami', 'content' => '<p>ATCHA Footwear adalah platform e-commerce fashion alas kaki (footwear) premium...</p>']);
})->name('legal.about');

Route::get('/faq', function () {
    return view('legal', ['title' => 'FAQ', 'content' => '<p>Daftar pertanyaan yang sering diajukan...</p>']);
})->name('legal.faq');

Route::get('/privacy-policy', function () {
    return view('legal', ['title' => 'Privacy Policy', 'content' => '<p>Kebijakan Privasi ini menjelaskan bagaimana kami mengumpulkan data...</p>']);
})->name('legal.privacy');

Route::get('/terms', function () {
    return view('legal', ['title' => 'Terms & Conditions', 'content' => '<p>Syarat dan ketentuan layanan ATCHA Footwear...</p>']);
})->name('legal.terms');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\Admin\ProductVariantController;
use App\Http\Controllers\Admin\OrderController;

Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    Route::post('products/{product}/images', [ProductImageController::class, 'store'])->name('products.images.store');
    Route::delete('products/{product}/images/{image}', [ProductImageController::class, 'destroy'])->name('products.images.destroy');
    Route::put('products/{product}/images/{image}/primary', [ProductImageController::class, 'setPrimary'])->name('products.images.primary');
    Route::post('products/{product}/variants', [ProductVariantController::class, 'store'])->name('products.variants.store');
    Route::delete('products/{product}/variants/{variant}', [ProductVariantController::class, 'destroy'])->name('products.variants.destroy');
    Route::resource('orders', OrderController::class);
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
});
require __DIR__.'/auth.php';
