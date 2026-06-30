<x-admin-layout>
    <div class="mb-6 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.orders.index') }}" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Detail Pesanan: {{ $order->order_number }}</h1>
                <p class="text-gray-500 mt-1">{{ $order->created_at->format('d M Y, H:i') }}</p>
            </div>
        </div>
        
        <div class="flex items-center space-x-3">
            <span class="px-3 py-1 text-sm font-semibold rounded-full shadow-sm
                @if($order->status == 'pending') bg-yellow-500 text-white
                @elseif($order->status == 'paid') bg-blue-500 text-white
                @elseif($order->status == 'processing') bg-indigo-500 text-white
                @elseif($order->status == 'shipped') bg-purple-500 text-white
                @elseif($order->status == 'completed') bg-green-500 text-white
                @elseif($order->status == 'cancelled') bg-red-500 text-white
                @else bg-gray-500 text-white @endif">
                {{ ucfirst($order->status) }}
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Items -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900">Item Pesanan</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($order->items as $item)
                        <div class="flex items-center justify-between border-b border-gray-100 pb-4 last:border-0 last:pb-0">
                            <div class="flex items-center">
                                <div class="w-16 h-16 bg-gray-100 rounded-md flex items-center justify-center overflow-hidden text-gray-400">
                                    @php
                                        $product = $item->productVariant->product ?? null;
                                        $primaryImage = $product ? ($product->images->where('is_primary', true)->first() ?? $product->images->first()) : null;
                                    @endphp
                                    @if($primaryImage)
                                        <img src="{{ Storage::url($primaryImage->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    @endif
                                </div>
                                <div class="ml-4">
                                    <h4 class="font-medium text-gray-900">{{ $item->productVariant->product->name ?? 'Produk Dihapus' }}</h4>
                                    <p class="text-sm text-gray-500">SKU: {{ $item->productVariant->sku ?? '-' }}</p>
                                    <p class="text-sm text-gray-500">Rp {{ number_format($item->price, 0, ',', '.') }} x {{ $item->quantity }}</p>
                                </div>
                            </div>
                            <div class="font-bold text-gray-900">
                                Rp {{ number_format($item->total, 0, ',', '.') }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                
                <!-- Summary -->
                <div class="bg-gray-50 px-6 py-4 border-t border-gray-100">
                    <div class="flex justify-between text-sm mb-2">
                        <span class="text-gray-500">Subtotal</span>
                        <span class="font-medium">Rp {{ number_format($order->total_amount - $order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm mb-4">
                        <span class="text-gray-500">Ongkos Kirim</span>
                        <span class="font-medium">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between border-t border-gray-200 pt-3">
                        <span class="font-bold text-gray-900">Total Akhir</span>
                        <span class="font-bold text-gray-900 text-lg">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            
            <!-- Update Status -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900">Update Status Pesanan</h2>
                </div>
                <div class="p-6">
                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="flex items-end space-x-4">
                        @csrf
                        @method('PATCH')
                        <div class="flex-1">
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Ubah Status</label>
                            <select name="status" id="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900 sm:text-sm">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <button type="submit" class="bg-gray-900 text-white px-5 py-2 rounded-lg font-medium hover:bg-gray-800 transition">
                            Update
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="space-y-6">
            <!-- Customer -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900">Informasi Pelanggan</h2>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <p class="text-sm text-gray-500">Nama</p>
                        <p class="font-medium text-gray-900">{{ $order->user->name ?? 'Guest' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Email</p>
                        <p class="font-medium text-gray-900">{{ $order->user->email ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Shipping -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900">Alamat Pengiriman</h2>
                </div>
                <div class="p-6 space-y-4">
                    @if($order->shippingAddress)
                        <div>
                            <p class="font-medium text-gray-900">{{ $order->shippingAddress->name }}</p>
                            <p class="text-gray-600 mt-1 text-sm">{{ $order->shippingAddress->address }}</p>
                            <p class="text-gray-600 text-sm">{{ $order->shippingAddress->city }}, {{ $order->shippingAddress->province }} {{ $order->shippingAddress->postal_code }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">No. HP</p>
                            <p class="font-medium text-gray-900">{{ $order->shippingAddress->phone }}</p>
                        </div>
                    @else
                        <p class="text-gray-500 italic text-sm">Informasi alamat tidak tersedia.</p>
                    @endif
                </div>
            </div>

            <!-- Bukti Pembayaran -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900">Bukti Pembayaran</h2>
                </div>
                <div class="p-6">
                    @if($order->payment && $order->payment->proof_image)
                        <div class="w-full">
                            <a href="{{ Storage::url($order->payment->proof_image) }}" target="_blank" class="block rounded-lg overflow-hidden border border-gray-200 hover:opacity-90 transition">
                                <img src="{{ Storage::url($order->payment->proof_image) }}" alt="Bukti Pembayaran" class="w-full h-auto object-cover">
                            </a>
                            <p class="text-xs text-gray-500 mt-2 text-center">Klik gambar untuk memperbesar</p>
                        </div>
                    @else
                        <p class="text-gray-500 italic text-sm">Belum ada bukti pembayaran.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
