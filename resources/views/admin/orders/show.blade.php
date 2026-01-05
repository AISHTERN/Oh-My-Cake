<x-admin-layout>
    <x-slot name="title">Detail Pesanan #{{ $order->id }}</x-slot>

    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-1 text-gray-500 hover:text-primary">
            <span>←</span> Kembali
        </a>
        <div class="flex gap-2">
            <a href="{{ route('admin.orders.invoice', $order->id) }}" target="_blank"
            class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 transition bg-gray-200 rounded hover:bg-gray-300">
                <span>🖨️</span> Cetak Invoice
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">

        <div class="space-y-6 lg:col-span-2">

            <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-xl">
                <h3 class="pb-2 mb-4 text-lg font-bold border-b text-primary">Rincian Item</h3>

                @foreach($order->items as $item)
                <div class="flex gap-4 mb-6">
                    <div class="relative flex-shrink-0 w-20 h-20 overflow-hidden bg-gray-100 border border-gray-200 rounded-lg">
                        @if($item->reference_image)
                            {{-- Jika ini Custom Cake (Upload User) --}}
                            <img src="{{ asset('storage/' . $item->reference_image) }}" class="object-cover w-full h-full" alt="Custom">
                            <div class="absolute bottom-0 left-0 right-0 bg-pink-500 text-[10px] text-white text-center font-bold px-1">Custom</div>
                        @elseif($item->product)
                            {{-- Jika Produk Biasa --}}
                            <img src="{{ asset($item->product->image) }}"
                                onerror="this.onerror=null; this.src='{{ asset('storage/' . $item->product->image) }}';"
                                class="object-cover w-full h-full" alt="{{ $item->product_name }}">
                        @else
                            {{-- Fallback --}}
                            <div class="flex items-center justify-center w-full h-full text-xs text-gray-500 bg-gray-200">Deleted</div>
                        @endif
                    </div>

                    <div class="flex-1">
                        @if($item->product_id)
                            <h4 class="text-lg font-bold">{{ $item->product->name }} (Kue Biasa)</h4>
                        @else
                            <h4 class="text-lg font-bold text-accent">Custom Cake</h4>
                            <div class="grid grid-cols-2 p-3 mt-2 text-sm text-gray-600 rounded gap-x-4 gap-y-1 bg-gray-50">
                                <p><span class="font-bold">Bentuk:</span> {{ $item->custom_shape }}</p>
                                <p><span class="font-bold">Ukuran:</span> {{ $item->custom_size }}</p>
                                <p><span class="font-bold">Rasa:</span> {{ $item->custom_flavor }}</p>
                                <p><span class="font-bold">Ucapan:</span> "{{ $item->custom_text }}"</p>
                            </div>
                        @endif

                        <div class="flex items-center justify-between mt-2">
                            <p class="text-sm text-gray-500">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                            <p class="font-bold text-primary">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
                @endforeach

                <div class="flex items-center justify-between pt-4 border-t">
                    <p class="font-bold text-gray-600">Total Tagihan</p>
                    <p class="text-2xl font-bold text-accent">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                </div>
            </div>

 <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-xl">
    <h3 class="mb-4 text-lg font-bold text-gray-800">Informasi Pengiriman</h3>
    <div class="grid gap-6 md:grid-cols-2">
        <div>
            <p class="text-xs font-bold tracking-wider text-gray-400 uppercase">Pemesan</p>
            <p class="text-lg font-bold text-gray-800">{{ $order->user->name }}</p>
            <p class="text-gray-500">{{ $order->user->phone ?? '-' }}</p>
        </div>

        <div>
            <p class="text-xs font-bold tracking-wider text-gray-400 uppercase">Metode</p>
            @if($order->delivery_method == 'ojek')
                <span class="inline-flex items-center px-3 py-1 text-xs font-bold text-blue-800 bg-blue-100 rounded-full">
                    🚚 Diantar Ojek Online
                </span>
                <p class="mt-2 text-sm text-gray-600">
                    <strong>Alamat:</strong><br>
                    {{ $order->delivery_address }}
                </p>
            @else
                <span class="inline-flex items-center px-3 py-1 text-xs font-bold text-green-800 bg-green-100 rounded-full">
                    🏪 Pickup di Toko
                </span>
            @endif
        </div>

        <div>
            <p class="text-xs font-bold tracking-wider text-gray-400 uppercase">Tanggal Ambil/Kirim</p>
            <p class="text-lg font-bold text-red-500">
                {{ \Carbon\Carbon::parse($order->pickup_date)->format('d F Y') }}
            </p>
        </div>
    </div>
</div>
        </div>

        <div class="space-y-6">

            <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-xl">
                <h3 class="mb-4 text-sm font-bold text-gray-500 uppercase">Status Pembayaran</h3>

                @if($order->payment_status == 'verified')
                    <div class="p-3 mb-4 font-bold text-center text-green-700 bg-green-100 rounded-lg">
                        ✅ LUNAS / TERVERIFIKASI
                    </div>
                @else
                    <div class="p-3 mb-4 font-bold text-center text-yellow-700 bg-yellow-100 rounded-lg">
                        ⏳ {{ strtoupper($order->payment_status) }}
                    </div>
                @endif

                @if($order->payment_proof)
                    <div class="mb-4">
                        <p class="mb-2 text-xs text-gray-500">Bukti Transfer:</p>
                        <a href="{{ asset('storage/'.$order->payment_proof) }}" target="_blank">
                            <img src="{{ asset('storage/'.$order->payment_proof) }}" class="w-full transition border rounded-lg hover:opacity-75">
                        </a>
                    </div>

                    @if($order->payment_status != 'verified')
                    <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" name="verify_payment" value="true" class="w-full py-2 font-bold text-white transition bg-blue-600 rounded-lg hover:bg-blue-700">
                            Verifikasi Pembayaran
                        </button>
                    </form>
                    @endif
                @else
                    <p class="py-4 text-sm italic text-center text-gray-400">Belum ada bukti transfer diupload.</p>
                @endif
            </div>

            <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-xl">
                <h3 class="mb-4 text-sm font-bold text-gray-500 uppercase">Update Status Proses</h3>

                <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <select name="status" class="w-full mb-4 border-gray-300 rounded-lg">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processed" {{ $order->status == 'processed' ? 'selected' : '' }}>Sedang Diproses (Dibuat)</option>
                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai / Siap Diambil</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>

                    <button type="submit" class="w-full bg-primary text-white font-bold py-2 rounded-lg hover:bg-[#4a3228] transition">
                        Update Status
                    </button>
                </form>
            </div>

        </div>
    </div>

</x-admin-layout>
