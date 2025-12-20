<x-admin-layout>
    <x-slot name="title">Edit Produk</x-slot>

    <div class="min-h-screen py-12 bg-gray-100">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-6">
                <a href="{{ route('admin.products.index') }}" class="flex items-center gap-1 text-gray-500 transition hover:text-primary">
                    <span>←</span> Kembali ke Daftar
                </a>
                <h2 class="mt-2 text-3xl font-bold text-gray-800">Edit Produk</h2>
            </div>

            <div class="p-8 overflow-hidden bg-white border border-gray-100 shadow-xl sm:rounded-2xl">
                <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-6">
                        <label class="block mb-2 text-sm font-bold text-gray-700">Nama Produk</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                            class="w-full p-3 border-gray-300 rounded-lg shadow-sm focus:border-accent focus:ring focus:ring-accent/20">
                    </div>

                    <div class="mb-6">
                        <label class="block mb-2 text-sm font-bold text-gray-700">Kategori</label>
                        <div class="grid grid-cols-2 gap-4">
                            <label class="cursor-pointer">
                                <input type="radio" name="category" value="regular" class="sr-only peer"
                                    {{ $product->category == 'regular' ? 'checked' : '' }}>
                                <div class="p-4 text-center transition border-2 border-gray-200 rounded-xl peer-checked:border-accent peer-checked:bg-orange-50">
                                    <span class="font-bold text-gray-700 peer-checked:text-accent">Kue Biasa</span>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="category" value="custom_base" class="sr-only peer"
                                    {{ $product->category == 'custom_base' ? 'checked' : '' }}>
                                <div class="p-4 text-center transition border-2 border-gray-200 rounded-xl peer-checked:border-accent peer-checked:bg-orange-50">
                                    <span class="font-bold text-gray-700 peer-checked:text-accent">Kue Custom</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-6 mb-6 md:grid-cols-3">
                        <div>
                            <label class="block mb-2 text-sm font-bold text-gray-700">Harga (Rp)</label>
                            <input type="number" name="price" value="{{ old('price', $product->price) }}" required
                                class="w-full p-3 border-gray-300 rounded-lg shadow-sm focus:border-accent focus:ring focus:ring-accent/20">
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-bold text-gray-700">Stok</label>
                            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required
                                class="w-full p-3 border-gray-300 rounded-lg shadow-sm focus:border-accent focus:ring focus:ring-accent/20">
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block mb-2 text-sm font-bold text-gray-700">Deskripsi Produk</label>
                        <textarea name="description" rows="4"
                            class="w-full p-3 border-gray-300 rounded-lg shadow-sm focus:border-accent focus:ring focus:ring-accent/20">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="mb-8">
                        <label class="block mb-2 text-sm font-bold text-gray-700">Foto Produk (Opsional)</label>

                        @if($product->image)
                            <div class="mb-3">
                                <p class="mb-1 text-xs text-gray-500">Gambar saat ini:</p>
                                <img src="{{ asset('storage/'.$product->image) }}" class="object-cover w-32 h-32 border border-gray-200 rounded-lg">
                            </div>
                        @endif

                        <input type="file" name="image" accept="image/*"
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-accent file:text-white hover:file:bg-yellow-600">
                        <p class="mt-1 text-xs text-gray-500">Biarkan kosong jika tidak ingin mengubah gambar.</p>
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('admin.products.index') }}" class="px-6 py-3 font-bold text-gray-700 transition border border-gray-300 rounded-lg hover:bg-gray-50">
                            Batal
                        </a>
                        <button type="submit" class="bg-primary text-white font-bold py-3 px-8 rounded-lg hover:bg-[#4a3228] transition shadow-lg">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
