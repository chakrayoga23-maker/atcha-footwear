<x-store-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-serif font-bold text-atcha-black mb-8 text-center">Pembayaran</h1>

        <div class="bg-white p-8 shadow-sm border border-gray-100 mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4 border-b pb-4">Instruksi Pembayaran</h2>
            
            <p class="text-gray-600 mb-6">
                Selesaikan pembayaran Anda dalam waktu 1x24 jam agar pesanan dapat segera kami proses.
            </p>

            <div class="bg-gray-50 p-6 rounded-lg mb-8 border border-gray-200">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-gray-500 font-medium">Total Tagihan:</span>
                    <span class="text-2xl font-bold text-atcha-gold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
                
                <div class="border-t border-gray-200 pt-4">
                    <p class="text-sm text-gray-500 mb-3">Transfer ke Rekening:</p>
                    <div class="space-y-3">
                        <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
                            <p class="text-xs font-bold text-blue-800 uppercase tracking-wider mb-1">BLU BCA</p>
                            <p class="text-xl font-bold text-gray-900 tracking-wider">0068 2720 2897</p>
                            <p class="text-sm font-medium text-gray-600 mt-1">a.n Atin Suprihatni</p>
                        </div>
                        <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
                            <p class="text-xs font-bold text-blue-800 uppercase tracking-wider mb-1">BCA</p>
                            <p class="text-xl font-bold text-gray-900 tracking-wider">8721 238 628</p>
                            <p class="text-sm font-medium text-gray-600 mt-1">a.n Chakra Yoga Pambayun</p>
                        </div>
                    </div>
                </div>
            </div>

            <h2 class="text-xl font-bold text-gray-900 mb-4 border-b pb-4">Konfirmasi Pembayaran</h2>
            
            <form action="{{ route('payment.process', $order->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                @if($errors->any())
                    <div class="bg-red-50 text-red-700 p-4 rounded mb-6 text-sm">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Unggah Bukti Transfer</label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:bg-gray-50 transition cursor-pointer" onclick="document.getElementById('proof').click()">
                        <div class="space-y-1 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="flex text-sm text-gray-600 justify-center">
                                <span class="relative cursor-pointer bg-white rounded-md font-medium text-atcha-gold hover:text-yellow-600 focus-within:outline-none">
                                    <span>Pilih File</span>
                                    <input id="proof" name="proof" type="file" class="sr-only" required accept="image/jpeg, image/png, image/jpg" onchange="document.getElementById('filename').textContent = this.files[0].name">
                                </span>
                            </div>
                            <p class="text-xs text-gray-500" id="filename">PNG, JPG, JPEG up to 2MB</p>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-atcha-black text-white px-8 py-4 font-bold hover:bg-gray-800 transition uppercase tracking-wider text-sm shadow-md">
                    Saya Sudah Transfer
                </button>
            </form>
        </div>
    </div>
</x-store-layout>
