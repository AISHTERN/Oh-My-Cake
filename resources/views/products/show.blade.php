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
<body class="font-sans antialiased bg-cream">

    <nav class="sticky top-0 z-50 py-4 bg-white shadow-sm">
        <div class="container flex items-center justify-between px-6 mx-auto">
            <div class="flex items-center gap-2">
                 <span class="text-2xl">🍰</span>
                 <a href="{{ route('home') }}" class="text-2xl font-bold transition text-primary hover:text-accent">Oh My Cake</a>
            </div>
            <div class="items-center hidden space-x-8 font-medium md:flex text-primary">
                <a href="{{ route('products.index') }}" class="transition hover:text-accent">← Kembali ke Katalog</a>
            </div>
        </div>
    </nav>

    <div class="container px-6 py-12 mx-auto">
        <div class="flex flex-col overflow-hidden bg-white border border-gray-100 shadow-xl rounded-3xl md:flex-row">

            <div class="relative bg-gray-100 md:w-1/2 h-96 md:h-auto">
<img src="{{ asset($product->image) }}"
                     alt="{{ $product->name }}"
                     class="object-cover object-center w-full h-full transition duration-500 group-hover:scale-105"
                     onerror="this.src='https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=600&q=80'">
            </div>

            <div class="p-8 md:w-1/2 md:p-12">
                <div class="mb-6">
                    <span class="px-3 py-1 text-xs font-bold text-blue-800 uppercase bg-blue-100 rounded-full">Ready Stock</span>
                    <h1 class="mt-4 mb-2 text-4xl font-bold text-primary">{{ $product->name }}</h1>
                    <p class="text-3xl font-bold text-accent">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    <p class="mt-4 leading-relaxed text-gray-600">{{ $product->description }}</p>
                    <p class="mt-2 text-sm text-gray-500">Stok Tersedia: <strong>{{ $product->stock }}</strong> pcs</p>
                </div>

                <hr class="my-6 border-gray-200">

                <form action="{{ route('order.storeRegular') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <h3 class="mb-4 text-lg font-bold text-primary">Lengkapi Pesanan</h3>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block mb-1 text-sm font-bold text-gray-700">Jumlah</label>
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-full p-2 border rounded-lg focus:ring-accent focus:border-accent">
                        </div>
                        <div>
                            <label class="block mb-1 text-sm font-bold text-gray-700">Tanggal Ambil</label>
                            <input type="date" name="pickup_date" required class="w-full p-2 border rounded-lg focus:ring-accent focus:border-accent">
                        </div>
                    </div>

                    <div x-data="{ method: 'pickup' }" class="mb-6">
                        <label class="block mb-1 text-sm font-bold text-gray-700">Metode Pengiriman</label>
                        <select x-model="method" name="delivery_method" class="w-full p-2 mb-3 border rounded-lg">
                            <option value="pickup">Pickup Sendiri (Ambil di Toko)</option>
                            <option value="ojek">Kirim via Ojek Online</option>
                        </select>

                        <div x-show="method === 'ojek'" style="display: none;">
                            <label class="block mb-1 text-sm font-bold text-gray-700">Alamat Lengkap</label>
                            <textarea name="delivery_address" rows="2" placeholder="Jalan, Nomor Rumah..." class="w-full p-2 border rounded-lg"></textarea>
                        </div>

                        <div class="mt-3">
                            <label class="block mb-1 text-sm font-bold text-gray-700">No. HP / WhatsApp</label>
                            <input type="text" name="contact_phone" value="{{ Auth::user()->phone ?? '' }}" required class="w-full p-2 border rounded-lg">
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
