<x-admin-layout>
    <x-slot name="title">Manajemen Produk</x-slot>

    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Daftar Produk</h2>
            <p class="text-sm text-gray-500">Kelola katalog kue yang tersedia di toko.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="bg-primary text-white font-bold py-2 px-6 rounded-lg hover:bg-[#4a3228] transition shadow-md flex items-center gap-2">
            <span>+</span> Tambah Produk
        </a>
    </div>

    <div class="overflow-hidden bg-white border border-gray-100 shadow-sm sm:rounded-xl">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">Gambar</th>
                    <th class="px-6 py-3 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">Nama Produk</th>
                    <th class="px-6 py-3 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">Kategori</th>
                    <th class="px-6 py-3 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">Harga</th>
                    <th class="px-6 py-3 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">Stok</th>
                    <th class="px-6 py-3 text-xs font-bold tracking-wider text-right text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($products as $product)
                <tr class="transition hover:bg-gray-50">
 <td class="px-6 py-4 whitespace-nowrap">
    <div class="flex items-center">
        <div class="flex-shrink-0 w-16 h-16">
            <img class="object-cover w-16 h-16 border border-gray-200 rounded-lg"

                 {{-- 1. Coba ambil dari Public biasa (untuk gambar default) --}}
                 src="{{ asset($product->image) }}"

                 {{-- 2. Jika gagal/error, coba ambil dari Storage (untuk gambar upload baru) --}}
                 onerror="this.onerror=null; this.src='{{ asset('storage/' . $product->image) }}';"

                 alt="{{ $product->name }}">
        </div>
    </div>
</td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-gray-900">{{ $product->name }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                            {{ $product->category == 'regular' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                            {{ $product->category == 'regular' ? 'Biasa' : 'Custom' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-600">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $product->stock }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-right whitespace-nowrap">
                        <div class="flex justify-end gap-2">
                           <a href="{{ route('admin.products.edit', $product->id) }}"
                                class="inline-block px-3 py-1 text-sm font-bold text-yellow-700 bg-yellow-100 rounded hover:bg-yellow-200">
                                Ubah
                            </a>

                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 text-red-700 bg-red-100 rounded hover:bg-red-200">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</x-admin-layout>
