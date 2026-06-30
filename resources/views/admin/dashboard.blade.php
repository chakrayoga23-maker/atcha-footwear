<x-admin-layout>
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Dashboard Overview</h1>
        <p class="text-gray-500 mt-1">Ringkasan performa toko Anda.</p>
    </div>

    <!-- Developer Credits -->
    <div class="bg-gray-900 rounded-xl shadow-lg border border-gray-800 p-6 mb-8 text-white flex flex-col md:flex-row justify-between items-center">
        <div>
            <h2 class="text-lg font-bold text-atcha-gold">Tugas Proyek E-Commerce</h2>
            <p class="text-gray-300 text-sm mt-1">Sistem e-commerce ATCHA Footwear ini dikembangkan oleh:</p>
        </div>
        <div class="mt-4 md:mt-0 text-left md:text-right bg-gray-800 p-4 rounded-lg border border-gray-700">
            <p class="text-sm font-semibold tracking-wide">Chakra Yoga Pambayun <span class="text-gray-400 font-normal ml-2">221011400504</span></p>
            <p class="text-sm font-semibold tracking-wide mt-2">Atin Suprihatni <span class="text-gray-400 font-normal ml-2">221011400501</span></p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 font-medium">Total Pesanan</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_orders']) }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 font-medium">Total Pendapatan</p>
                    <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 font-medium">Produk Aktif</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_products']) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 font-medium">Total Pengguna</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_users']) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
            <h2 class="text-lg font-bold text-gray-900">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                        <th class="px-6 py-3 font-medium">Order ID</th>
                        <th class="px-6 py-3 font-medium">Pelanggan</th>
                        <th class="px-6 py-3 font-medium">Tanggal</th>
                        <th class="px-6 py-3 font-medium">Total</th>
                        <th class="px-6 py-3 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($recent_orders as $order)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $order->order_number }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $order->user->name ?? 'Guest' }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $order->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4 font-medium text-gray-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                @if($order->status == 'pending')
                                    <span class="bg-yellow-500 text-white text-xs font-semibold px-2.5 py-0.5 rounded-full shadow-sm">Pending</span>
                                @elseif($order->status == 'paid')
                                    <span class="bg-blue-500 text-white text-xs font-semibold px-2.5 py-0.5 rounded-full shadow-sm">Paid</span>
                                @elseif($order->status == 'processing')
                                    <span class="bg-indigo-500 text-white text-xs font-semibold px-2.5 py-0.5 rounded-full shadow-sm">Processing</span>
                                @elseif($order->status == 'shipped')
                                    <span class="bg-purple-500 text-white text-xs font-semibold px-2.5 py-0.5 rounded-full shadow-sm">Shipped</span>
                                @elseif($order->status == 'completed')
                                    <span class="bg-green-500 text-white text-xs font-semibold px-2.5 py-0.5 rounded-full shadow-sm">Completed</span>
                                @elseif($order->status == 'cancelled')
                                    <span class="bg-red-500 text-white text-xs font-semibold px-2.5 py-0.5 rounded-full shadow-sm">Cancelled</span>
                                @else
                                    <span class="bg-gray-500 text-white text-xs font-semibold px-2.5 py-0.5 rounded-full shadow-sm">{{ ucfirst($order->status) }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">Belum ada pesanan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
