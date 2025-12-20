<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->name }} - Oh My Cake</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-primary { background-color: #5B3E31; }
        .text-primary { color: #5B3E31; }
        .bg-accent { background-color: #D4AF37; }
        .text-accent { color: #D4AF37; }
        .bg-cream { background-color: #FDF8F5; }
    </style>
</head>
<body class="bg-cream font-sans antialiased">

    <nav class="bg-white shadow-sm py-4 sticky top-0 z-50">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <div class="flex items-center gap-2">
                 <span class="text-2xl">🍰</span>
                 <a href="{{ route('home') }}" class="text-2xl font-bold text-primary hover:text-accent transition">Oh My Cake</a>
            </div>
            <div class="hidden md:flex items-center space-x-8 text-primary font-medium">
                <a href="{{ route('products.index') }}" class="hover:text-accent transition">← Kembali ke Katalog</a>
            </div>
        </div>
    </nav>

    <div class="py-12 container mx-auto px-6">
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden flex flex-col md:flex-row border border-gray-100">

            <div class="md:w-1/2 h-96 md:h-auto relative bg-gray-100">
                @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-400">No Image</div>
                @endif
            </div>

            <div class="md:w-1/2 p-8 md:p-12">
                <div class="mb-6">
                    <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-bold uppercase">Ready Stock</span>
                    <h1 class="text-4xl font-bold text-primary mt-4 mb-2">{{ $product->name }}</h1>
                    <p class="text-3xl font-bold text-accent">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    <p class="text-gray-600 mt-4 leading-relaxed">{{ $product->description }}</p>
                    <p class="text-sm text-gray-500 mt-2">Stok Tersedia: <strong>{{ $product->stock }}</strong> pcs</p>
                </div>

                <hr class="border-gray-200 my-6">

                <form action="{{ route('order.storeRegular') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <h3 class="font-bold text-lg text-primary mb-4">Lengkapi Pesanan</h3>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Jumlah</label>
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-full border rounded-lg p-2 focus:ring-accent focus:border-accent">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Tanggal Ambil</label>
                            <input type="date" name="pickup_date" required class="w-full border rounded-lg p-2 focus:ring-accent focus:border-accent">
                        </div>
                    </div>

                    <div x-data="{ method: 'pickup' }" class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Metode Pengiriman</label>
                        <select x-model="method" name="delivery_method" class="w-full border rounded-lg p-2 mb-3">
                            <option value="pickup">Pickup Sendiri (Ambil di Toko)</option>
                            <option value="ojek">Kirim via Ojek Online</option>
                        </select>

                        <div x-show="method === 'ojek'" style="display: none;">
                            <label class="block text-sm font-bold text-gray-700 mb-1">Alamat Lengkap</label>
                            <textarea name="delivery_address" rows="2" placeholder="Jalan, Nomor Rumah..." class="w-full border rounded-lg p-2"></textarea>
                        </div>

                        <div class="mt-3">
                            <label class="block text-sm font-bold text-gray-700 mb-1">No. HP / WhatsApp</label>
                            <input type="text" name="contact_phone" value="{{ Auth::user()->phone ?? '' }}" required class="w-full border rounded-lg p-2">
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-primary text-white font-bold py-4 rounded-xl hover:bg-[#4a3228] transition shadow-lg flex justify-center items-center gap-2">
                        <span>🛒</span> Pesan Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
