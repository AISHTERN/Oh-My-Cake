<x-admin-layout>
    <x-slot name="title">Manajemen Pesanan</x-slot>

    <div class="flex flex-col items-start justify-between gap-4 mb-8 md:flex-row md:items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Daftar Pesanan</h2>
            <p class="text-sm text-gray-500">Kelola semua pesanan masuk dan status pembayaran.</p>
        </div>

        <div class="flex flex-wrap gap-3">
            <div class="flex p-1 bg-white border border-gray-200 rounded-lg shadow-sm">
                <a href="{{ route('admin.orders.index', ['status' => 'semua']) }}"
                   class="px-4 py-1.5 text-sm font-medium rounded-md transition-colors
                   {{ request('status') == 'semua' || !request('status') ? 'bg-primary text-white shadow' : 'text-gray-600 hover:bg-gray-50' }}">
                   Semua
                </a>
                <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}"
                   class="px-4 py-1.5 text-sm font-medium rounded-md transition-colors
                   {{ request('status') == 'pending' ? 'bg-yellow-100 text-yellow-700 shadow-sm' : 'text-gray-600 hover:bg-gray-50' }}">
                   Pending
                </a>
                <a href="{{ route('admin.orders.index', ['status' => 'processed']) }}"
                   class="px-4 py-1.5 text-sm font-medium rounded-md transition-colors
                   {{ request('status') == 'processed' ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-600 hover:bg-gray-50' }}">
                   Proses
                </a>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('admin.orders.export.csv') }}" class="flex items-center gap-2 px-4 py-2 text-sm font-bold text-white transition bg-green-600 rounded-lg shadow-md hover:bg-green-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    CSV
                </a>
                <a href="{{ route('admin.orders.export.pdf') }}" class="flex items-center gap-2 px-4 py-2 text-sm font-bold text-white transition bg-red-600 rounded-lg shadow-md hover:bg-red-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    PDF
                </a>
            </div>
        </div>
    </div>

    <div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-2xl">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">Order ID</th>
                        <th class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">Pelanggan</th>
                        <th class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">Tipe</th>
                        <th class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">Pembayaran</th>
                        <th class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-500 uppercase">Total</th>
                        <th class="px-6 py-4 text-xs font-bold tracking-wider text-right text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($orders as $order)
                    <tr class="transition duration-150 ease-in-out hover:bg-gray-50 group">

                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="block text-sm font-bold text-primary">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                            <span class="text-xs text-gray-400">{{ $order->created_at->format('d M Y') }}</span>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $order->user->name }}</div>
                            <div class="text-xs text-gray-500 flex items-center gap-1 mt-0.5">
                                @if($order->delivery_method == 'ojek')
                                    <span>🛵 Ojek Online</span>
                                @else
                                    <span>🏪 Pickup Toko</span>
                                @endif
                            </div>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            @php $item = $order->items->first(); @endphp

                            @if($item && $item->product_id)
                                <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-50 text-blue-700 border border-blue-100">
                                    Kue Biasa
                                </span>
                            @elseif($item)
                                <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-50 text-purple-700 border border-purple-100">
                                    Custom Cake
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs text-gray-400 bg-gray-100 rounded-full">Kosong/Error</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($order->status == 'completed')
                                <span class="px-3 py-1 text-xs font-bold text-green-700 bg-green-100 rounded-full">Selesai</span>
                            @elseif($order->status == 'processed')
                                <span class="px-3 py-1 text-xs font-bold text-blue-700 bg-blue-100 rounded-full">Diproses</span>
                            @elseif($order->status == 'pending')
                                <span class="px-3 py-1 text-xs font-bold text-yellow-700 bg-yellow-100 rounded-full">Pending</span>
                            @else
                                <span class="px-3 py-1 text-xs font-bold text-gray-600 bg-gray-100 rounded-full">{{ ucfirst($order->status) }}</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($order->payment_status == 'verified')
                                <div class="flex items-center gap-1.5 text-green-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span class="text-xs font-bold">Lunas</span>
                                </div>
                            @elseif($order->payment_status == 'paid')
                                <div class="flex items-center gap-1.5 text-orange-600 animate-pulse">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span class="text-xs font-bold">Cek Bukti</span>
                                </div>
                            @else
                                <span class="text-xs font-bold text-red-500">Belum Bayar</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-sm font-bold text-gray-800 whitespace-nowrap">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </td>

                        <td class="px-6 py-4 text-sm font-medium text-right whitespace-nowrap">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                   class="text-gray-500 hover:text-primary bg-white border border-gray-200 hover:border-primary/50 px-3 py-1.5 rounded-lg transition-all shadow-sm">
                                    Detail
                                </a>

                                <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesanan ini? Data tidak bisa dikembalikan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="flex items-center px-3 py-1.5 text-red-500 transition-all bg-white border border-red-200 rounded-lg shadow-sm hover:bg-red-50 hover:text-red-700">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <span class="mb-3 text-4xl">📭</span>
                                <p class="text-sm">Belum ada pesanan ditemukan.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

</x-admin-layout>
