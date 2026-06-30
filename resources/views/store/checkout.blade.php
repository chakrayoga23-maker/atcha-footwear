<x-store-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-serif font-bold text-atcha-black mb-8">Checkout</h1>

        <form action="{{ route('checkout.process') }}" method="POST" class="flex flex-col lg:flex-row gap-8">
            @csrf
            
            <!-- Form Pengiriman -->
            <div class="w-full lg:w-2/3 bg-white p-6 shadow-sm border border-gray-100">
                <h2 class="text-xl font-serif font-bold text-atcha-black mb-6">Informasi Pengiriman</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Depan</label>
                        <input type="text" name="first_name" required class="w-full border-gray-300 focus:border-atcha-black focus:ring-atcha-black text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Belakang</label>
                        <input type="text" name="last_name" required class="w-full border-gray-300 focus:border-atcha-black focus:ring-atcha-black text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" value="{{ auth()->user()->email ?? '' }}" required class="w-full border-gray-300 focus:border-atcha-black focus:ring-atcha-black text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">No. HP / WhatsApp</label>
                        <input type="text" name="phone" required class="w-full border-gray-300 focus:border-atcha-black focus:ring-atcha-black text-sm">
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Lengkap</label>
                    <textarea name="address" rows="3" required class="w-full border-gray-300 focus:border-atcha-black focus:ring-atcha-black text-sm"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kota / Kabupaten</label>
                        <input type="text" name="city" required class="w-full border-gray-300 focus:border-atcha-black focus:ring-atcha-black text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kode Pos</label>
                        <input type="text" name="postal_code" required class="w-full border-gray-300 focus:border-atcha-black focus:ring-atcha-black text-sm">
                    </div>
                </div>
            </div>

            <!-- Ringkasan Pesanan -->
            <div class="w-full lg:w-1/3">
                <div class="bg-gray-50 p-6 border border-gray-100 shadow-sm sticky top-24">
                    <h2 class="text-lg font-serif font-bold text-atcha-black mb-6">Ringkasan Pesanan</h2>
                    
                    <ul class="divide-y divide-gray-200 mb-6">
                        @php $subtotal = 0; @endphp
                        @foreach($items as $item)
                            @php 
                                $price = $item->productVariant->price; 
                                $subtotal += $price * $item->quantity;
                                $product = $item->productVariant->product;
                                $primaryImage = $product->images->where('is_primary', true)->first() ?? $product->images->first();
                                $imageUrl = $primaryImage ? Storage::url($primaryImage->image_path) : 'https://images.unsplash.com/photo-1549298916-b41d501d3772?q=80&w=150&auto=format&fit=crop';
                            @endphp
                            <li class="py-4 flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-gray-100 flex-shrink-0 mr-4">
                                        <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                    </div>
                                    <div class="text-sm">
                                        <p class="font-medium text-atcha-black">{{ $product->name ?? 'Produk ATCHA' }}</p>
                                        <p class="text-gray-500">Qty: {{ $item->quantity }}</p>
                                    </div>
                                </div>
                                <p class="text-sm font-medium text-atcha-black">Rp {{ number_format($price * $item->quantity, 0, ',', '.') }}</p>
                            </li>
                        @endforeach
                    </ul>

                    @php 
                        $shipping_cost = 20000; 
                        $total = $subtotal + $shipping_cost;
                    @endphp

                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-medium text-atcha-black">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Pengiriman (Flat Rate)</span>
                            <span class="font-medium text-atcha-black">Rp {{ number_format($shipping_cost, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    
                    <div class="border-t border-gray-200 pt-4 mb-6 flex justify-between">
                        <span class="font-bold text-atcha-black">Total</span>
                        <span class="font-bold text-xl text-atcha-black">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <button type="submit" class="w-full bg-atcha-black text-white px-8 py-4 font-bold hover:bg-gray-800 transition uppercase tracking-wider text-sm">
                        Lanjut ke Pembayaran
                    </button>
                    <p class="text-xs text-gray-500 text-center mt-4">
                        Dengan membuat pesanan, Anda menyetujui Syarat & Ketentuan kami.
                    </p>
                </div>
            </div>
        </form>
    </div>
</x-store-layout>
