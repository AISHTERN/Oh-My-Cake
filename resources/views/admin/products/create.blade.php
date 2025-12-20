<x-admin-layout>
    <x-slot name="title">Tambah Produk Baru</x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-6">
                <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-primary transition flex items-center gap-1">
                    <span>←</span> Kembali ke Daftar
                </a>
                <h2 class="text-3xl font-bold text-gray-800 mt-2">Tambah Produk Baru</h2>
            </div>

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl p-8 border border-gray-100">
                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Nama Produk</label>
                        <input type="text" name="name" required placeholder="Contoh: Kue Cokelat Keju"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-accent focus:ring focus:ring-accent/20 p-3">
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Kategori</label>
                        <div class="grid grid-cols-2 gap-4">
                            <label class="cursor-pointer">
                                <input type="radio" name="category" value="regular" class="peer sr-only" checked>
                                <div class="p-4 border-2 border-gray-200 rounded-xl text-center peer-checked:border-accent peer-checked:bg-orange-50 transition">
                                    <span class="font-bold text-gray-700 peer-checked:text-accent">Kue Biasa</span>
                                    <p class="text-xs text-gray-500">Kue dengan varian standar</p>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="category" value="custom_base" class="peer sr-only">
                                <div class="p-4 border-2 border-gray-200 rounded-xl text-center peer-checked:border-accent peer-checked:bg-orange-50 transition">
                                    <span class="font-bold text-gray-700 peer-checked:text-accent">Kue Custom</span>
                                    <p class="text-xs text-gray-500">Base untuk kue custom</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Harga Dasar (Rp)</label>
                            <input type="number" name="price" required placeholder="0"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-accent focus:ring focus:ring-accent/20 p-3">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Stok Awal</label>
                            <input type="number" name="stock" required value="20"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-accent focus:ring focus:ring-accent/20 p-3">
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Produk</label>
                        <textarea name="description" rows="4" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-accent focus:ring focus:ring-accent/20 p-3"></textarea>
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Foto Produk</label>
                        <input type="file" name="image" accept="image/*"
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-accent file:text-white hover:file:bg-yellow-600">
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('admin.products.index') }}" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 font-bold hover:bg-gray-50 transition">
                            Batal
                        </a>
                        <button type="submit" class="bg-primary text-white font-bold py-3 px-8 rounded-lg hover:bg-[#4a3228] transition shadow-lg">
                            Simpan Produk
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
