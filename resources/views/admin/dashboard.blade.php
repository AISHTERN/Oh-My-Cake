<x-admin-layout>
    <x-slot name="title">Dashboard</x-slot>

    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
        <p class="text-sm text-gray-500">Ringkasan aktivitas toko Oh My Cake.</p>
    </div>

    <div class="grid grid-cols-1 gap-6 mb-8 md:grid-cols-2 lg:grid-cols-4">

        <div class="flex items-center justify-between p-6 transition bg-white border border-gray-100 shadow-sm rounded-2xl hover:shadow-md">
            <div>
                <p class="mb-1 text-xs font-bold tracking-wider text-gray-400 uppercase">Total Pesanan</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $totalOrders }}</h3>
            </div>
            <div class="p-3 text-blue-600 bg-blue-50 rounded-xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
        </div>

        <div class="flex items-center justify-between p-6 transition bg-white border border-gray-100 shadow-sm rounded-2xl hover:shadow-md">
            <div>
                <p class="mb-1 text-xs font-bold tracking-wider text-gray-400 uppercase">Total Pendapatan</p>
                <h3 class="text-2xl font-bold text-green-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            </div>
            <div class="p-3 text-green-600 bg-green-50 rounded-xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>

        <div class="flex items-center justify-between p-6 transition bg-white border border-gray-100 shadow-sm rounded-2xl hover:shadow-md">
            <div>
                <p class="mb-1 text-xs font-bold tracking-wider text-gray-400 uppercase">Total Produk</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $totalProducts }}</h3>
            </div>
            <div class="p-3 text-purple-600 bg-purple-50 rounded-xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            </div>
        </div>

        <div class="flex items-center justify-between p-6 transition bg-white border border-gray-100 shadow-sm rounded-2xl hover:shadow-md">
            <div>
                <p class="mb-1 text-xs font-bold tracking-wider text-gray-400 uppercase">Pending Verifikasi</p>
                <h3 class="text-3xl font-bold text-orange-600">{{ $pendingVerification }}</h3>
            </div>
            <div class="p-3 text-orange-600 bg-orange-50 rounded-xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-8 mb-8 lg:grid-cols-3">

        <div class="p-6 bg-white border border-gray-100 shadow-sm lg:col-span-2 rounded-2xl">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-800">Pesanan Terbaru</h3>
                <a href="{{ route('admin.orders.index') }}" class="text-sm font-bold text-primary hover:underline">Lihat Semua</a>
            </div>

            <div class="space-y-4">
                @foreach($recentOrders as $order)
                <div class="flex items-center justify-between p-4 transition border border-transparent bg-gray-50 rounded-xl hover:border-gray-200">
                    <div class="flex items-center gap-4">
                        <div class="p-3 text-2xl bg-white border border-gray-100 rounded-lg">
                            📄
                        </div>
                        <div>
                            <p class="font-bold text-gray-800">ORD-{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
                            <p class="text-xs text-gray-500">{{ $order->user->name }} • {{ $order->created_at->diffForHumans() }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 text-right">
                        <div>
                            <p class="font-bold text-gray-800">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>

                            @if($order->payment_status == 'paid')
                                <span class="text-[10px] bg-orange-100 text-orange-700 px-2 py-0.5 rounded-full font-bold">Verifikasi</span>
                            @elseif($order->payment_status == 'verified')
                                <span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-bold">Lunas</span>
                            @else
                                <span class="text-[10px] bg-red-100 text-red-700 px-2 py-0.5 rounded-full font-bold">Belum Bayar</span>
                            @endif
                        </div>

                        <a href="{{ route('admin.orders.show', $order->id) }}" class="px-3 py-1 text-sm text-gray-600 transition bg-white border border-gray-300 rounded-lg hover:bg-primary hover:text-white">
                            Detail
                        </a>
                    </div>
                </div>
                @endforeach

                @if($recentOrders->isEmpty())
                    <p class="py-4 text-center text-gray-400">Belum ada pesanan terbaru.</p>
                @endif
            </div>
        </div>

        <div class="p-6 bg-white border border-gray-100 shadow-sm lg:col-span-1 rounded-2xl">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-800">Peringatan Stok</h3>
                <a href="{{ route('admin.products.index') }}" class="px-2 py-1 text-xs border border-gray-300 rounded hover:bg-gray-50">Kelola</a>
            </div>

            <div class="flex flex-col items-center justify-center py-8 text-center">
                @if($lowStock > 0)
                    <div class="p-4 mb-3 text-red-500 bg-red-100 rounded-full animate-pulse">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800">{{ $lowStock }} Produk</h4>
                    <p class="text-sm font-medium text-red-500">Stok Menipis!</p>
                    <p class="mt-1 text-xs text-gray-400">Segera lakukan restock.</p>
                @else
                    <div class="p-4 mb-3 text-green-500 bg-green-100 rounded-full">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <h4 class="font-bold text-gray-800">Stok Aman</h4>
                    <p class="mt-1 text-xs text-gray-400">Semua produk tersedia.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
        <a href="{{ route('admin.products.create') }}" class="flex items-center gap-3 p-4 transition bg-white border border-gray-100 shadow-sm group rounded-xl hover:border-primary/30">
            <div class="p-2 text-orange-600 rounded-lg bg-orange-50 group-hover:bg-orange-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            </div>
            <div>
                <h4 class="text-sm font-bold text-gray-700">Tambah Produk</h4>
                <p class="text-[10px] text-gray-400">Update katalog</p>
            </div>
        </a>

        <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 p-4 transition bg-white border border-gray-100 shadow-sm group rounded-xl hover:border-primary/30">
            <div class="p-2 text-blue-600 rounded-lg bg-blue-50 group-hover:bg-blue-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <h4 class="text-sm font-bold text-gray-700 transition group-hover:text-primary">Verifikasi Pesanan</h4>
                <p class="text-[10px] text-gray-400">Cek pembayaran</p>
            </div>
        </a>

<a href="{{ route('admin.orders.export.csv') }}" class="flex items-center gap-3 p-4 transition bg-white border border-gray-100 shadow-sm cursor-pointer group rounded-xl hover:border-primary/30">
            <div class="p-2 text-green-600 rounded-lg bg-green-50 group-hover:bg-green-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <div>
                <h4 class="text-sm font-bold text-gray-700 transition group-hover:text-primary">Export CSV</h4>
                <p class="text-[10px] text-gray-400">Laporan Bulanan</p>
            </div>
        </a>

        <a href="{{ route('admin.orders.export.pdf') }}" class="flex items-center gap-3 p-4 transition bg-white border border-gray-100 shadow-sm cursor-pointer group rounded-xl hover:border-primary/30">
            <div class="p-2 text-red-600 rounded-lg bg-red-50 group-hover:bg-red-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <div>
                <h4 class="text-sm font-bold text-gray-700 transition group-hover:text-primary">Export PDF</h4>
                <p class="text-[10px] text-gray-400">Unduh Laporan</p>
            </div>
        </a>

</x-admin-layout>
