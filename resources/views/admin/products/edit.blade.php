<x-admin-layout>
    <div class="mb-6 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Edit Produk: {{ $product->name }}</h1>
                <p class="text-gray-500 mt-1">Ubah informasi produk.</p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6 flex justify-between items-center">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden max-w-4xl">
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Kolom Kiri -->
                <div class="space-y-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required 
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900 sm:text-sm"
                               oninput="document.getElementById('slug').value = this.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">Slug (URL)</label>
                        <input type="text" name="slug" id="slug" value="{{ old('slug', $product->slug) }}" required 
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900 sm:text-sm bg-gray-50">
                        @error('slug') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="sku" class="block text-sm font-medium text-gray-700 mb-1">SKU (Kode Produk)</label>
                        <input type="text" name="sku" id="sku" value="{{ old('sku', $product->sku) }}" required 
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900 sm:text-sm">
                        @error('sku') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <select name="category_id" id="category_id" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900 sm:text-sm">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Kolom Kanan -->
                <div class="space-y-6">
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Harga Dasar (Rp)</label>
                        <input type="text" id="price_display" value="{{ number_format(old('price', (int)$product->price), 0, '', '.') }}" required
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900 sm:text-sm"
                               oninput="
                                    let val = this.value.replace(/\D/g, '');
                                    document.getElementById('price').value = val;
                                    this.value = val ? parseInt(val, 10).toLocaleString('id-ID') : '';
                               ">
                        <input type="hidden" name="price" id="price" value="{{ old('price', (int)$product->price) }}">
                        @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="brand_id" class="block text-sm font-medium text-gray-700 mb-1">Merek (Opsional)</label>
                        <select name="brand_id" id="brand_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900 sm:text-sm">
                            <option value="">-- Pilih Merek --</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                        @error('brand_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    
                    <div>
                        <div class="flex items-center mt-6">
                            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-gray-900 focus:ring-gray-900 h-4 w-4">
                            <label for="is_active" class="ml-2 block text-sm text-gray-900">Aktifkan Produk (Bisa dibeli)</label>
                        </div>
                        <div class="flex items-center mt-4">
                            <input type="checkbox" name="is_new_arrival" id="is_new_arrival" value="1" {{ old('is_new_arrival', $product->is_new_arrival) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-gray-900 focus:ring-gray-900 h-4 w-4">
                            <label for="is_new_arrival" class="ml-2 block text-sm text-gray-900">Jadikan New Arrival</label>
                        </div>
                        <div class="flex items-center mt-4">
                            <input type="checkbox" name="is_sale" id="is_sale" value="1" {{ old('is_sale', $product->is_sale) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-gray-900 focus:ring-gray-900 h-4 w-4">
                            <label for="is_sale" class="ml-2 block text-sm text-gray-900">Jadikan Sedang Sale</label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Full Width -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Produk</label>
                <textarea name="description" id="description" rows="6" required
                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900 sm:text-sm">{{ old('description', $product->description) }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4 border-t border-gray-100 flex justify-end">
                <button type="submit" class="bg-gray-900 text-white px-5 py-2 rounded-lg font-medium hover:bg-gray-800 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>

        <!-- Management Varian / Ukuran -->
        <div class="p-6 border-t border-gray-100">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Varian / Ukuran</h2>
        
        <!-- List Existing Variants -->
        @if($product->variants->count() > 0)
        <div class="overflow-x-auto mb-6">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ukuran</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SKU Varian</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($product->variants as $variant)
                        @php
                            $attr = $variant->attributes ? json_decode($variant->attributes, true) : null;
                            $size = $attr['Ukuran'] ?? ($attr ? implode(', ', $attr) : '-');
                        @endphp
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">{{ $size }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $variant->sku }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <form action="{{ route('admin.products.variants.destroy', [$product->id, $variant->id]) }}" method="POST" onsubmit="return confirm('Hapus varian ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="mb-6 py-4 text-center border-2 border-dashed border-gray-300 rounded-lg">
            <p class="text-gray-500 text-sm">Belum ada varian ukuran. Produk tidak bisa dibeli sebelum varian ditambahkan.</p>
        </div>
        @endif

        <!-- Form Tambah Varian -->
        <form action="{{ route('admin.products.variants.store', $product->id) }}" method="POST" class="flex flex-col sm:flex-row items-end gap-4 border-t border-gray-100 pt-6">
            @csrf
            <div class="w-full sm:w-1/3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Ukuran Baru</label>
                <input type="text" name="size" placeholder="Misal: 39, 40, L, XL" required
                       class="block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900 sm:text-sm">
            </div>
            <div class="w-full sm:w-1/3">
                <label class="block text-sm font-medium text-gray-700 mb-1">SKU Khusus (Opsional)</label>
                <input type="text" name="sku" placeholder="Otomatis jika kosong"
                       class="block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900 sm:text-sm bg-gray-50">
            </div>
            <button type="submit" class="bg-atcha-black text-white px-5 py-2 rounded-lg font-medium hover:bg-gray-800 transition whitespace-nowrap h-[38px]">
                Tambah Ukuran
            </button>
        </form>
        @error('sku') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
        @error('size') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror

        <!-- Management Gambar -->
        <div class="p-6 border-t border-gray-100">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Galeri Gambar Produk</h2>
        
        <!-- Grid Existing Images -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            @forelse($product->images as $image)
                <div class="relative group rounded-lg overflow-hidden border {{ $image->is_primary ? 'border-blue-500 ring-2 ring-blue-500' : 'border-gray-200' }}">
                    <img src="{{ Storage::url($image->image_path) }}" alt="{{ $product->name }}" class="w-full h-32 object-cover">
                    
                    <div class="absolute inset-0 bg-black bg-opacity-40 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-center items-center space-y-2">
                        @if(!$image->is_primary)
                        <form action="{{ route('admin.products.images.primary', [$product, $image]) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="text-xs bg-white text-gray-900 px-3 py-1 rounded font-medium hover:bg-gray-100">Set Utama</button>
                        </form>
                        @endif
                        
                        <form action="{{ route('admin.products.images.destroy', [$product, $image]) }}" method="POST" onsubmit="return confirm('Hapus gambar ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs bg-red-600 text-white px-3 py-1 rounded font-medium hover:bg-red-700">Hapus</button>
                        </form>
                    </div>
                    @if($image->is_primary)
                        <span class="absolute top-2 left-2 bg-blue-500 text-white text-[10px] font-bold px-2 py-0.5 rounded">Utama</span>
                    @endif
                </div>
            @empty
                <div class="col-span-full py-8 text-center border-2 border-dashed border-gray-300 rounded-lg">
                    <p class="text-gray-500 text-sm">Belum ada gambar untuk produk ini.</p>
                </div>
            @endforelse
        </div>

        <!-- Form Upload -->
        <form action="{{ route('admin.products.images.store', $product->id) }}" method="POST" enctype="multipart/form-data" class="flex items-end space-x-4">
            @csrf
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Unggah Gambar Baru (JPG, PNG)</label>
                <input type="file" name="image" required accept="image/jpeg, image/png, image/jpg"
                       class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-gray-50 file:text-gray-700 hover:file:bg-gray-100 border border-gray-300 rounded-md">
            </div>
            <button type="submit" class="bg-gray-900 text-white px-5 py-2 rounded-lg font-medium hover:bg-gray-800 transition whitespace-nowrap">
                Unggah
            </button>
        </form>
        @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
</x-admin-layout>
