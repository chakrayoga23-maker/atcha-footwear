<x-store-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Breadcrumbs -->
        <nav class="text-sm font-sans text-gray-500 mb-8" aria-label="Breadcrumb">
            <ol class="list-none p-0 inline-flex">
                <li class="flex items-center">
                    <a href="/" class="hover:text-atcha-black">Home</a>
                    <svg class="fill-current w-3 h-3 mx-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"/></svg>
                </li>
                <li>
                    <span class="text-atcha-black font-medium" aria-current="page">Katalog Produk</span>
                </li>
            </ol>
        </nav>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar / Filters -->
            <aside class="w-full lg:w-1/4">
                <div class="bg-white p-6 border border-gray-100 shadow-sm">
                    <h2 class="text-lg font-serif font-bold text-atcha-black mb-4 pb-2 border-b border-gray-200">Filter Produk</h2>
                    
                    <!-- Kategori -->
                    <div class="mb-6">
                        <h3 class="text-sm font-semibold text-atcha-black uppercase tracking-wider mb-3">Kategori</h3>
                        <div class="space-y-2">
                            <a href="{{ request()->fullUrlWithQuery(['category' => null]) }}" class="block text-sm {{ request('category') ? 'text-gray-600 hover:text-atcha-black' : 'text-atcha-black font-bold' }}">
                                Semua Kategori
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['category' => 'men']) }}" class="block text-sm {{ request('category') == 'men' ? 'text-atcha-black font-bold' : 'text-gray-600 hover:text-atcha-black' }}">
                                Men Collection
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['category' => 'women']) }}" class="block text-sm {{ request('category') == 'women' ? 'text-atcha-black font-bold' : 'text-gray-600 hover:text-atcha-black' }}">
                                Women Collection
                            </a>
                            @foreach($categories as $category)
                            <a href="{{ request()->fullUrlWithQuery(['category' => $category->slug]) }}" class="block text-sm {{ request('category') == $category->slug ? 'text-atcha-black font-bold' : 'text-gray-600 hover:text-atcha-black' }}">
                                {{ $category->name }}
                            </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Label -->
                    <div class="mb-6">
                        <h3 class="text-sm font-semibold text-atcha-black uppercase tracking-wider mb-3">Koleksi Spesial</h3>
                        <div class="space-y-2">
                            <a href="{{ request()->fullUrlWithQuery(['label' => null]) }}" class="block text-sm {{ request('label') ? 'text-gray-600 hover:text-atcha-black' : 'text-atcha-black font-bold' }}">
                                Semua Produk
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['label' => 'is_best_seller']) }}" class="block text-sm {{ request('label') == 'is_best_seller' ? 'text-atcha-black font-bold' : 'text-gray-600 hover:text-atcha-black' }}">
                                Best Seller
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['label' => 'is_new_arrival']) }}" class="block text-sm {{ request('label') == 'is_new_arrival' ? 'text-atcha-black font-bold' : 'text-gray-600 hover:text-atcha-black' }}">
                                New Arrival
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['label' => 'is_sale']) }}" class="block text-sm {{ request('label') == 'is_sale' ? 'text-atcha-black font-bold' : 'text-gray-600 hover:text-atcha-black' }}">
                                Sale
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['label' => 'is_featured']) }}" class="block text-sm {{ request('label') == 'is_featured' ? 'text-atcha-black font-bold' : 'text-gray-600 hover:text-atcha-black' }}">
                                Featured
                            </a>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Product Grid -->
            <div class="w-full lg:w-3/4">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-3xl font-serif font-bold text-atcha-black">
                        @if(request('category'))
                            {{ ucfirst(str_replace('-', ' ', request('category'))) }}
                        @elseif(request('label'))
                            {{ ucwords(str_replace('_', ' ', str_replace('is_', '', request('label')))) }}
                        @else
                            Semua Produk
                        @endif
                    </h1>
                    <div class="flex items-center space-x-2">
                        <span class="text-sm text-gray-500">Urutkan:</span>
                        <select onchange="window.location.href=this.value" class="form-select border-gray-300 text-sm focus:border-atcha-black focus:ring-atcha-black">
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_asc']) }}" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_desc']) }}" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-10">
                    @forelse($products as $product)
                        <x-product-card :product="$product" />
                    @empty
                        <div class="col-span-full py-12 text-center">
                            <h3 class="text-lg font-medium text-gray-900">Tidak ada produk ditemukan.</h3>
                            <p class="mt-2 text-sm text-gray-500">Coba ubah filter atau kategori pencarian Anda.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-12">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</x-store-layout>
