<x-store-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h2 class="text-3xl font-serif font-bold text-atcha-black mb-8">
            {{ __('My Wishlist') }}
        </h2>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-10">
            @forelse($wishlists as $wishlist)
                <div class="group relative flex flex-col">
                    <div class="relative w-full h-80 bg-gray-100 overflow-hidden group-hover:opacity-90 transition">
                        @php
                            $product = $wishlist->product;
                            $primaryImage = $product->images->where('is_primary', true)->first();
                            $imageUrl = $primaryImage ? Storage::url($primaryImage->image_path) : 'https://images.unsplash.com/photo-1549298916-b41d501d3772?q=80&w=600&auto=format&fit=crop';
                        @endphp
                        <a href="{{ route('product.show', $product->slug) }}">
                            <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="w-full h-full object-cover object-center">
                        </a>

                        <!-- Remove from Wishlist Button -->
                        <div class="absolute top-2 right-2 z-10">
                            <form action="{{ route('wishlist.toggle', $product) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-white p-2 rounded-full shadow-md text-red-500 hover:text-red-700 transition">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="mt-4 flex flex-col items-center flex-grow">
                        <h3 class="text-sm font-medium text-atcha-black text-center">
                            <a href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a>
                        </h3>
                        <p class="text-sm font-semibold text-atcha-black mt-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center">
                    <h3 class="text-lg font-medium text-gray-900">Wishlist Anda masih kosong.</h3>
                    <p class="mt-2 text-sm text-gray-500">Jelajahi produk kami dan simpan item favorit Anda di sini.</p>
                    <div class="mt-6">
                        <a href="{{ route('catalog') }}" class="inline-block bg-atcha-black text-white px-8 py-3 text-sm font-bold uppercase tracking-wider hover:bg-gray-800 transition">Mulai Belanja</a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</x-store-layout>
