<x-admin-layout>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Pesanan</h1>
            <p class="text-gray-500 mt-1">Kelola pesanan pelanggan Anda.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6 flex justify-between items-center">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                        <th class="px-6 py-4 font-medium">Order ID</th>
                        <th class="px-6 py-4 font-medium">Tanggal</th>
                        <th class="px-6 py-4 font-medium">Pelanggan</th>
                        <th class="px-6 py-4 font-medium">Total</th>
                        <th class="px-6 py-4 font-medium">Status</th>
                        <th class="px-6 py-4 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $order->order_number }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $order->user->name ?? 'Guest' }}</td>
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
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="text-blue-600 hover:text-blue-800 font-medium bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">Belum ada pesanan yang masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $orders->links() }}
        </div>
    </div>
</x-admin-layout>
