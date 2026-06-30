<nav class="bg-atcha-white border-b border-gray-100 sticky top-0 z-50" x-data="{ mobileMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            
            <!-- Left side: Mobile Menu Button (visible on mobile) -->
            <div class="flex items-center sm:hidden">
                <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-500 hover:text-atcha-black focus:outline-none">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

            <!-- Center/Left: Logo -->
            <div class="flex-shrink-0 flex items-center justify-center sm:justify-start">
                <a href="/" class="font-serif text-2xl font-bold text-atcha-black tracking-wider">
                    ATCHA
                </a>
            </div>

            <!-- Center: Desktop Menu (hidden on mobile) -->
            <div class="hidden sm:flex sm:space-x-8 sm:items-center">
                <a href="/catalog?label=is_new_arrival" class="text-sm font-medium text-gray-500 hover:text-atcha-black transition duration-150 ease-in-out border-b-2 border-transparent hover:border-atcha-black py-5">NEW ARRIVAL</a>
                <a href="/catalog?category=men" class="text-sm font-medium text-gray-500 hover:text-atcha-black transition duration-150 ease-in-out border-b-2 border-transparent hover:border-atcha-black py-5">MEN</a>
                <a href="/catalog?category=women" class="text-sm font-medium text-gray-500 hover:text-atcha-black transition duration-150 ease-in-out border-b-2 border-transparent hover:border-atcha-black py-5">WOMEN</a>
                <a href="/catalog?label=is_sale" class="text-sm font-medium text-red-600 hover:text-red-800 transition duration-150 ease-in-out border-b-2 border-transparent hover:border-red-800 py-5">SALE</a>
            </div>

            <!-- Right side: Icons -->
            <div class="flex items-center space-x-4 sm:space-x-6 relative">
                <!-- Search -->
                <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                    <button @click="open = !open" class="text-gray-500 hover:text-atcha-black focus:outline-none">
                        <!-- Search Icon -->
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-4.35-4.35M16.65 16.65A7.5 7.5 0 1110.5 3a7.5 7.5 0 016.15 13.65z"></path></svg>
                    </button>
                    <!-- Dropdown Form -->
                    <div x-show="open" x-transition style="display: none;" class="absolute right-0 top-full mt-2 w-64 bg-white border border-gray-100 shadow-lg p-3 z-50">
                        <form action="/catalog" method="GET" class="flex gap-2">
                            <input type="text" name="search" placeholder="Cari produk..." class="w-full border-gray-300 focus:border-atcha-black focus:ring-atcha-black text-sm" value="{{ request('search') }}" required>
                            <button type="submit" class="bg-atcha-black text-white px-3 py-1 text-sm font-semibold hover:bg-gray-800 transition">Cari</button>
                        </form>
                    </div>
                </div>

                <a href="{{ route('wishlist.index') }}" class="text-gray-500 hover:text-atcha-black relative">
                    <!-- Wishlist Icon -->
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                </a>
                @php
                    $cartCount = 0;
                    if (Auth::check()) {
                        $cart = \App\Models\Cart::where('user_id', Auth::id())->first();
                    } else {
                        $cart = \App\Models\Cart::where('session_id', session()->getId())->first();
                    }
                    if ($cart) {
                        $cartCount = $cart->items()->sum('quantity');
                    }
                @endphp
                <a href="{{ route('cart.index') }}" class="text-gray-500 hover:text-atcha-black relative">
                    <!-- Cart Icon -->
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    @if($cartCount > 0)
                        <span class="absolute -top-1 -right-2 bg-atcha-gold text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">{{ $cartCount }}</span>
                    @endif
                </a>
                @auth
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button @click="open = !open" class="text-gray-500 hover:text-atcha-black focus:outline-none flex items-center">
                            <!-- Account Icon -->
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </button>
                        <!-- Dropdown Menu -->
                        <div x-show="open" x-transition style="display: none;" class="absolute right-0 top-full mt-2 w-48 bg-white border border-gray-100 shadow-lg z-50">
                            <div class="px-4 py-3 border-b border-gray-100">
                                <p class="text-sm font-semibold text-atcha-black">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500">{{ Auth::user()->is_admin ? 'Admin' : 'Member' }}</p>
                            </div>
                            <div class="py-1">
                                @if(Auth::user()->is_admin)
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Admin Panel</a>
                                @endif
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Profile</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-50">Log Out</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-gray-500 hover:text-atcha-black">
                        <!-- Account Icon -->
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </a>
                @endauth
            </div>
            
        </div>
    </div>

    <!-- Mobile Menu Dropdown -->
    <div x-show="mobileMenuOpen" x-transition style="display: none;" class="sm:hidden bg-white border-t border-gray-100 absolute w-full left-0 shadow-lg top-full">
        <div class="px-2 pt-2 pb-4 space-y-1">
            <a href="/catalog?label=is_new_arrival" class="block px-3 py-3 rounded-md text-base font-medium text-gray-700 hover:text-atcha-black hover:bg-gray-50">NEW ARRIVAL</a>
            <a href="/catalog?category=men" class="block px-3 py-3 rounded-md text-base font-medium text-gray-700 hover:text-atcha-black hover:bg-gray-50">MEN</a>
            <a href="/catalog?category=women" class="block px-3 py-3 rounded-md text-base font-medium text-gray-700 hover:text-atcha-black hover:bg-gray-50">WOMEN</a>
            <a href="/catalog?label=is_sale" class="block px-3 py-3 rounded-md text-base font-medium text-red-600 hover:bg-red-50">SALE</a>
        </div>
    </div>
</nav>
