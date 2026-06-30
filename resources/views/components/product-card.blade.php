@props(['product'])

@php
    if ($product->images->count() > 0) {
        $sortedImages = $product->images->sortByDesc('is_primary')->pluck('image_path')->map(fn($path) => Storage::url($path))->values()->toArray();
    } else {
        $sortedImages = ['https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?q=80&w=600&auto=format&fit=crop'];
    }
@endphp

<div class="group relative" x-data="{ currentImage: 0, images: {{ json_encode($sortedImages) }} }">
    <div class="relative w-full h-80 bg-gray-100 overflow-hidden group-hover:opacity-95 transition duration-300">
        <a href="{{ route('product.show', $product->slug) }}" class="absolute inset-0 z-10"></a>
        <img :src="images[currentImage]" alt="{{ $product->name }}" class="w-full h-full object-cover object-center transition-opacity duration-300">
        
        <!-- Hover Slider Controls -->
        <template x-if="images.length > 1">
            <div class="absolute inset-0 flex justify-between items-center px-2 pointer-events-none">
                <button @click.prevent="currentImage = currentImage === 0 ? images.length - 1 : currentImage - 1" class="pointer-events-auto bg-white/80 hover:bg-white text-black p-1 rounded-full shadow opacity-0 group-hover:opacity-100 transition-opacity z-20">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <button @click.prevent="currentImage = currentImage === images.length - 1 ? 0 : currentImage + 1" class="pointer-events-auto bg-white/80 hover:bg-white text-black p-1 rounded-full shadow opacity-0 group-hover:opacity-100 transition-opacity z-20">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
                
                <!-- Dots indicator -->
                <div class="absolute bottom-16 left-0 right-0 flex justify-center space-x-1 opacity-0 group-hover:opacity-100 transition-opacity z-20">
                    <template x-for="(img, index) in images" :key="index">
                        <div class="w-1.5 h-1.5 rounded-full" :class="currentImage === index ? 'bg-atcha-black' : 'bg-gray-300'"></div>
                    </template>
                </div>
            </div>
        </template>
        
        <div class="absolute top-2 left-2 flex flex-col gap-1.5 z-10">
            @if($product->is_sale)
            <span class="bg-red-600 text-white text-[10px] font-bold px-2 py-1 uppercase tracking-widest w-max shadow-sm">
                Sale
            </span>
            @endif
            @if($product->is_new_arrival)
            <span class="bg-black text-white text-[10px] font-bold px-2 py-1 uppercase tracking-widest w-max shadow-sm">
                New Arrival
            </span>
            @endif
            @if($product->is_best_seller)
            <span class="bg-atcha-gold text-white text-[10px] font-bold px-2 py-1 uppercase tracking-widest w-max shadow-sm">
                Best Seller
            </span>
            @endif
        </div>

        <div class="absolute bottom-0 left-0 right-0 p-4 opacity-0 group-hover:opacity-100 transition duration-300 flex justify-center z-20">
            <a href="{{ route('product.show', $product->slug) }}" class="bg-white text-atcha-black w-full text-center text-xs font-bold py-3 uppercase tracking-wider hover:bg-gray-100 transition shadow-lg">
                Pilih Varian
            </a>
        </div>
    </div>
    <div class="mt-4 flex flex-col items-center">
        <h3 class="text-sm font-medium text-atcha-black text-center">
            <a href="{{ route('product.show', $product->slug) }}">
                {{ $product->name }}
            </a>
        </h3>
        <p class="mt-1 text-xs text-gray-500">{{ $product->category->name ?? '' }}</p>
        <p class="text-sm font-semibold text-atcha-black mt-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
    </div>
</div>
