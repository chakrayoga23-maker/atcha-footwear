<x-store-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-green-100 rounded-full mb-6">
            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        </div>
        
        <h1 class="text-4xl font-serif font-bold text-atcha-black mb-4">Terima Kasih!</h1>
        <p class="text-lg text-gray-600 mb-8">Pesanan Anda telah berhasil dibuat.</p>
        
        <div class="bg-gray-50 border border-gray-100 p-8 text-left mb-8 shadow-sm">
            <h2 class="text-lg font-bold text-atcha-black border-b border-gray-200 pb-4 mb-4">Detail Pesanan</h2>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div class="text-gray-500">Nomor Pesanan:</div>
                <div class="font-medium text-atcha-black text-right">{{ $order->order_number }}</div>
                
                <div class="text-gray-500">Tanggal:</div>
                <div class="font-medium text-atcha-black text-right">{{ $order->created_at->format('d M Y, H:i') }}</div>
                
                <div class="text-gray-500">Total Pembayaran:</div>
                <div class="font-bold text-atcha-gold text-right text-lg">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
            </div>
            
            <div class="mt-8 bg-blue-50 p-4 border border-blue-100 rounded-sm">
                <div class="bg-green-50 text-green-800 p-4 rounded-md">
                    <p class="font-medium text-center">Pembayaran Anda sedang kami verifikasi. Kami akan memproses pesanan Anda secepatnya.</p>
                </div>
            </div>
        </div>

        <a href="{{ route('home') }}" class="inline-block bg-atcha-black text-white px-8 py-3 font-medium hover:bg-gray-800 transition uppercase tracking-wider text-sm">
            Kembali ke Beranda
        </a>
    </div>
</x-store-layout>
