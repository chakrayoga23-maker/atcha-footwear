<x-store-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-serif font-bold text-atcha-black mb-8">Keranjang Belanja</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if($items->isEmpty())
            <div class="bg-white p-8 text-center shadow-sm border border-gray-100">
                <p class="text-gray-500 mb-6">Keranjang Anda masih kosong.</p>
                <a href="{{ route('catalog') }}" class="inline-block bg-atcha-black text-white px-8 py-3 font-medium hover:bg-gray-800 transition uppercase tracking-wider text-sm">
                    Mulai Belanja
                </a>
            </div>
        @else
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Cart Items -->
                <div class="w-full lg:w-2/3 bg-white shadow-sm border border-gray-100">
                    <ul class="divide-y divide-gray-200">
                        @php $subtotal = 0; @endphp
                        @foreach($items as $item)
                            @php 
                                $price = $item->productVariant->price; 
                                $total = $price * $item->quantity;
                                $subtotal += $total;
                            @endphp
                            <li class="p-6 flex flex-col sm:flex-row">
                                <div class="flex-shrink-0 w-24 h-24 bg-gray-100 mb-4 sm:mb-0">
                                    @php
                                        $product = $item->productVariant->product;
                                        $primaryImage = $product->images->where('is_primary', true)->first() ?? $product->images->first();
                                        $imageUrl = $primaryImage ? Storage::url($primaryImage->image_path) : 'https://images.unsplash.com/photo-1549298916-b41d501d3772?q=80&w=150&auto=format&fit=crop';
                                    @endphp
                                    <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                </div>
                                <div class="sm:ml-6 flex-1 flex flex-col justify-between">
                                    <div class="flex justify-between">
                                        <div>
                                            <h3 class="text-lg font-serif font-semibold text-atcha-black">
                                                {{ $item->productVariant->product->name ?? 'Produk ATCHA' }}
                                            </h3>
                                            <p class="text-sm text-gray-500 mt-1">SKU: {{ $item->productVariant->sku }}</p>
                                        </div>
                                        <p class="text-lg font-medium text-atcha-black">Rp {{ number_format($price, 0, ',', '.') }}</p>
                                    </div>
                                    <div class="mt-4 flex items-center justify-between">
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center border border-gray-300">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" name="quantity" value="{{ $item->quantity - 1 }}" class="px-3 py-1 text-gray-600 hover:bg-gray-100">-</button>
                                            <input type="number" name="qty_input" value="{{ $item->quantity }}" class="w-12 text-center border-none text-sm p-1 focus:ring-0" readonly>
                                            <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}" class="px-3 py-1 text-gray-600 hover:bg-gray-100">+</button>
                                        </form>
                                        
                                        <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Order Summary -->
                <div class="w-full lg:w-1/3">
                    <div class="bg-gray-50 p-6 border border-gray-100 shadow-sm">
                        <h2 class="text-lg font-serif font-bold text-atcha-black mb-6">Ringkasan Pesanan</h2>
                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="font-medium text-atcha-black">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Pengiriman</span>
                                <span class="text-gray-500 italic">Dihitung saat checkout</span>
                            </div>
                        </div>
                        <div class="border-t border-gray-200 pt-4 mb-6 flex justify-between">
                            <span class="font-bold text-atcha-black">Total</span>
                            <span class="font-bold text-lg text-atcha-black">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <a href="{{ route('checkout.index') }}" class="block w-full text-center bg-atcha-gold text-white px-8 py-3 font-semibold hover:bg-yellow-600 transition uppercase tracking-wider text-sm shadow-md">
                            Lanjut ke Checkout
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-store-layout>
