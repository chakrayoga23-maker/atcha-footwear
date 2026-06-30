<x-store-layout>
    <!-- Hero Banner -->
    <section class="relative bg-gray-900 h-[600px] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0">
            <!-- Hero Image: Akan memanggil gambar dari public/storage/banners/hero.jpg -->
            <img src="{{ asset('storage/banners/hero.jpg') }}" onerror="this.src='https://images.unsplash.com/photo-1549298916-b41d501d3772?q=80&w=2000&auto=format&fit=crop'" alt="Hero Background" class="w-full h-full object-cover opacity-50">
        </div>
        <div class="relative z-10 text-center px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-serif font-bold text-white tracking-wide mb-4">
                Step Into Comfort
            </h1>
            <p class="text-lg sm:text-xl text-gray-200 mb-8 font-sans font-light max-w-2xl mx-auto">
                Discover the new collection of premium footwear designed for confidence and everyday elegance.
            </p>
            <div class="space-x-4">
                <a href="/catalog?category=men" class="inline-block bg-white text-atcha-black px-8 py-3 font-semibold text-sm hover:bg-gray-100 transition duration-300 uppercase tracking-wider">
                    Shop Men
                </a>
                <a href="/catalog?category=women" class="inline-block bg-transparent border border-white text-white px-8 py-3 font-semibold text-sm hover:bg-white hover:text-atcha-black transition duration-300 uppercase tracking-wider">
                    Shop Women
                </a>
            </div>
        </div>
    </section>

    <style>
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>

    <!-- Quick Categories -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Men Category -->
            <a href="/catalog?category=men" class="group block relative h-[400px] overflow-hidden bg-gray-100">
                <!-- Banner Pria: Akan memanggil gambar dari public/storage/banners/men.jpg -->
                <img src="{{ asset('storage/banners/men.jpg') }}" onerror="this.src='{{ asset('storage/banners/mens_collection.png') }}'" alt="Men Collection" class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-black bg-opacity-20 transition duration-500 group-hover:bg-opacity-30"></div>
                <div class="absolute bottom-8 left-8">
                    <h3 class="text-2xl font-serif font-bold text-white mb-2">Men's Collection</h3>
                    <span class="text-white font-medium text-sm flex items-center group-hover:underline">Shop Now <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg></span>
                </div>
            </a>
            <!-- Women Category -->
            <a href="/catalog?category=women" class="group block relative h-[400px] overflow-hidden bg-gray-100">
                <!-- Banner Wanita: Akan memanggil gambar dari public/storage/banners/women.jpg -->
                <img src="{{ asset('storage/banners/women.jpg') }}" onerror="this.src='https://images.unsplash.com/photo-1543163521-1bf539c55dd2?q=80&w=800&auto=format&fit=crop'" alt="Women Collection" class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-black bg-opacity-20 transition duration-500 group-hover:bg-opacity-30"></div>
                <div class="absolute bottom-8 left-8">
                    <h3 class="text-2xl font-serif font-bold text-white mb-2">Women's Collection</h3>
                    <span class="text-white font-medium text-sm flex items-center group-hover:underline">Shop Now <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg></span>
                </div>
            </a>
        </div>
    </section>

    <!-- Sale -->
    @if($sales->count() > 0)
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 bg-gray-50">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="text-3xl font-serif font-bold text-atcha-black flex items-center gap-2">
                    Sale <span class="bg-red-600 text-white text-xs px-2 py-1 uppercase tracking-widest rounded-sm">Hot</span>
                </h2>
                <p class="text-gray-500 mt-2 font-sans">Penawaran terbaik sebelum kehabisan.</p>
            </div>
            <a href="/catalog?label=is_sale" class="hidden sm:flex text-sm font-semibold text-atcha-black hover:text-gray-600 items-center">
                View All <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

        <div x-data="{
            scrollLeft() { $refs.slider.scrollBy({ left: -350, behavior: 'smooth' }); },
            scrollRight() { $refs.slider.scrollBy({ left: 350, behavior: 'smooth' }); }
        }" class="relative group/slider">
            <button @click="scrollLeft" class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-4 z-10 bg-white shadow-lg border border-gray-100 rounded-full p-2 text-atcha-black hover:bg-gray-50 opacity-0 group-hover/slider:opacity-100 transition duration-300 hidden sm:block">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </button>
            <button @click="scrollRight" class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-4 z-10 bg-white shadow-lg border border-gray-100 rounded-full p-2 text-atcha-black hover:bg-gray-50 opacity-0 group-hover/slider:opacity-100 transition duration-300 hidden sm:block">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>

            <div x-ref="slider" class="flex overflow-x-auto snap-x snap-mandatory gap-6 pb-8 -mb-8 scrollbar-hide">
                @foreach($sales as $product)
                    <div class="flex-none w-[70vw] sm:w-[45vw] lg:w-[calc(25%-1.125rem)] snap-start">
                        <x-product-card :product="$product" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- New Arrivals -->
    @if($newArrivals->count() > 0)
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="text-3xl font-serif font-bold text-atcha-black">New Arrivals</h2>
                <p class="text-gray-500 mt-2 font-sans">Koleksi terbaru untuk gaya Anda.</p>
            </div>
            <a href="/catalog?label=is_new_arrival" class="hidden sm:flex text-sm font-semibold text-atcha-black hover:text-gray-600 items-center">
                View All <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

        <div x-data="{
            scrollLeft() { $refs.slider.scrollBy({ left: -350, behavior: 'smooth' }); },
            scrollRight() { $refs.slider.scrollBy({ left: 350, behavior: 'smooth' }); }
        }" class="relative group/slider">
            <button @click="scrollLeft" class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-4 z-10 bg-white shadow-lg border border-gray-100 rounded-full p-2 text-atcha-black hover:bg-gray-50 opacity-0 group-hover/slider:opacity-100 transition duration-300 hidden sm:block">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </button>
            <button @click="scrollRight" class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-4 z-10 bg-white shadow-lg border border-gray-100 rounded-full p-2 text-atcha-black hover:bg-gray-50 opacity-0 group-hover/slider:opacity-100 transition duration-300 hidden sm:block">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>

            <div x-ref="slider" class="flex overflow-x-auto snap-x snap-mandatory gap-6 pb-8 -mb-8 scrollbar-hide">
                @foreach($newArrivals as $product)
                    <div class="flex-none w-[70vw] sm:w-[45vw] lg:w-[calc(25%-1.125rem)] snap-start">
                        <x-product-card :product="$product" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Best Sellers -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 bg-gray-50">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="text-3xl font-serif font-bold text-atcha-black">Bestsellers</h2>
                <p class="text-gray-500 mt-2 font-sans">Produk terpopuler pilihan pelanggan kami.</p>
            </div>
            <a href="/catalog?label=is_best_seller" class="hidden sm:flex text-sm font-semibold text-atcha-black hover:text-gray-600 items-center">
                View All <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

        <div x-data="{
            scrollLeft() { $refs.slider.scrollBy({ left: -350, behavior: 'smooth' }); },
            scrollRight() { $refs.slider.scrollBy({ left: 350, behavior: 'smooth' }); }
        }" class="relative group/slider">
            <button @click="scrollLeft" class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-4 z-10 bg-white shadow-lg border border-gray-100 rounded-full p-2 text-atcha-black hover:bg-gray-50 opacity-0 group-hover/slider:opacity-100 transition duration-300 hidden sm:block">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </button>
            <button @click="scrollRight" class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-4 z-10 bg-white shadow-lg border border-gray-100 rounded-full p-2 text-atcha-black hover:bg-gray-50 opacity-0 group-hover/slider:opacity-100 transition duration-300 hidden sm:block">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>

            <div x-ref="slider" class="flex overflow-x-auto snap-x snap-mandatory gap-6 pb-8 -mb-8 scrollbar-hide">
                @forelse($bestsellers as $product)
                    <div class="flex-none w-[70vw] sm:w-[45vw] lg:w-[calc(25%-1.125rem)] snap-start">
                        <x-product-card :product="$product" />
                    </div>
                @empty
                    <div class="w-full text-center text-gray-500 py-10">Belum ada produk unggulan.</div>
                @endforelse
            </div>
        </div>
    </section>

</x-store-layout>
