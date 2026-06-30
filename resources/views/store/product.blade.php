<x-store-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Breadcrumbs -->
        <nav class="text-sm font-sans text-gray-500 mb-8" aria-label="Breadcrumb">
            <ol class="list-none p-0 inline-flex">
                <li class="flex items-center">
                    <a href="/" class="hover:text-atcha-black">Home</a>
                    <svg class="fill-current w-3 h-3 mx-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"/></svg>
                </li>
                <li class="flex items-center">
                    <a href="{{ route('catalog') }}" class="hover:text-atcha-black">Katalog</a>
                    <svg class="fill-current w-3 h-3 mx-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"/></svg>
                </li>
                <li>
                    <span class="text-atcha-black font-medium" aria-current="page">{{ $product->name }}</span>
                </li>
            </ol>
        </nav>

        <div class="flex flex-col md:flex-row gap-12">
            <!-- Product Images -->
            <div class="w-full md:w-1/2" x-data="{ 
                currentImage: 0, 
                images: {{ json_encode($product->images->count() > 0 ? $product->images->sortByDesc('is_primary')->pluck('image_path')->map(fn($path) => Storage::url($path))->values()->toArray() : ['https://images.unsplash.com/photo-1549298916-b41d501d3772?q=80&w=1200&auto=format&fit=crop']) }}
            }">
                <!-- Main Image -->
                <div class="bg-gray-100 rounded-lg overflow-hidden relative group">
                    <img :src="images[currentImage]" alt="{{ $product->name }}" class="w-full h-auto object-cover object-center transition-opacity duration-300">
                    
                    <!-- Arrows -->
                    <template x-if="images.length > 1">
                        <div class="absolute inset-0 flex justify-between items-center px-4 pointer-events-none">
                            <button @click.prevent="currentImage = currentImage === 0 ? images.length - 1 : currentImage - 1" class="pointer-events-auto bg-white/80 hover:bg-white text-black p-2 rounded-full shadow opacity-0 group-hover:opacity-100 transition-opacity z-10">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                            </button>
                            <button @click.prevent="currentImage = currentImage === images.length - 1 ? 0 : currentImage + 1" class="pointer-events-auto bg-white/80 hover:bg-white text-black p-2 rounded-full shadow opacity-0 group-hover:opacity-100 transition-opacity z-10">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </button>
                        </div>
                    </template>
                </div>

                <!-- Thumbnail Images -->
                <template x-if="images.length > 1">
                    <div class="mt-4 grid grid-cols-4 gap-4">
                        <template x-for="(img, index) in images" :key="index">
                            <div @click="currentImage = index" 
                                 class="bg-gray-100 rounded cursor-pointer overflow-hidden border-2 transition-all"
                                 :class="currentImage === index ? 'border-atcha-black' : 'border-transparent hover:border-gray-300'">
                                <img :src="img" alt="{{ $product->name }}" class="w-full h-24 object-cover">
                            </div>
                        </template>
                    </div>
                </template>
            </div>

            <!-- Product Details -->
            <div class="w-full md:w-1/2 flex flex-col">
                <h1 class="text-3xl font-serif font-bold text-atcha-black mb-2">{{ $product->name }}</h1>
                <p class="text-2xl font-sans font-semibold text-atcha-black mb-6">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

                <div class="prose prose-sm text-gray-600 mb-8 max-w-none font-sans">
                    {!! nl2br(e($product->description)) !!}
                </div>

                <form action="{{ route('cart.add') }}" method="POST" class="mt-auto">
                    @csrf
                    
                    @if(session('success'))
                        <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="flex items-center space-x-4 mb-4">
                        <label for="product_variant_id" class="text-sm font-medium text-gray-700 w-20">Ukuran</label>
                        <select name="product_variant_id" id="product_variant_id" required class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-atcha-black focus:ring-atcha-black sm:text-sm {{ $product->variants->count() == 0 ? 'bg-gray-100 cursor-not-allowed text-red-500' : '' }}" {{ $product->variants->count() == 0 ? 'disabled' : '' }}>
                            @if($product->variants->count() > 0)
                                @foreach($product->variants as $variant)
                                    @php
                                        // If attributes exist, decode and show them. Otherwise just show SKU or 'Default'
                                        $attr = $variant->attributes ? json_decode($variant->attributes, true) : null;
                                        $label = $attr ? implode(', ', $attr) : ($variant->sku ?? 'Default Variant');
                                    @endphp
                                    <option value="{{ $variant->id }}">{{ $label }}</option>
                                @endforeach
                            @else
                                <option value="">Belum ada stok / ukuran</option>
                            @endif
                        </select>
                    </div>

                    <div class="flex items-center space-x-4 mb-6">
                        <label for="quantity" class="text-sm font-medium text-gray-700 w-20">Kuantitas</label>
                        <select name="quantity" id="quantity" class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-atcha-black focus:ring-atcha-black sm:text-sm">
                            @for($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="flex space-x-4">
                        <button type="submit" class="flex-1 bg-atcha-black text-white px-8 py-4 font-bold text-sm tracking-wider uppercase transition shadow-lg {{ $product->variants->count() == 0 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-gray-800' }}" {{ $product->variants->count() == 0 ? 'disabled' : '' }}>
                            {{ $product->variants->count() == 0 ? 'Stok Kosong' : 'Tambah ke Keranjang' }}
                        </button>
                        
                        @auth
                            <button type="submit" formaction="{{ route('wishlist.toggle', $product->id) }}" class="p-4 border border-gray-300 hover:bg-gray-50 transition text-gray-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            </button>
                        @endauth
                    </div>
                </form>

                <!-- Shipping Info -->
                <div class="mt-8 border-t border-gray-200 pt-6 space-y-4 text-sm text-gray-600">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                        <span>Gratis ongkir untuk pembelian di atas Rp 500.000</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        <span>Garansi pengembalian dana 7 hari</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-store-layout>
