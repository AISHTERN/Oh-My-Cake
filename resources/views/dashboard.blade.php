<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Oh My Cake</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#5B3E31',   // Cokelat Tua (Teks)
                        secondary: '#E8A0BF', // PINK (Tombol Utama)
                        accent: '#F4C2C2',    // Pink Muda
                        cream: '#FFF5F7',     // Background
                    },
                    fontFamily: {
                        sans: ['DM Sans', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-cream text-gray-700 font-sans antialiased flex flex-col min-h-screen">

    <nav class="bg-white/95 backdrop-blur-md shadow-sm sticky top-0 z-50 border-b border-pink-100 transition-all duration-300">
        <div class="container mx-auto px-6 h-20 flex justify-between items-center">

            <a href="/" class="flex items-center gap-3 group">
                <img src="{{ asset('img/logo.png') }}" onerror="this.src='https://ui-avatars.com/api/?name=OMC&background=E8A0BF&color=fff'" alt="Logo" class="w-10 h-10 rounded-full object-cover border border-pink-200 group-hover:scale-105 transition">
                <span class="text-2xl font-serif font-bold text-primary tracking-wide group-hover:text-secondary transition">Oh My Cake</span>
            </a>

            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="text-sm font-bold text-primary hover:text-secondary transition border-b-2 border-transparent hover:border-secondary pb-0.5">Beranda</a>
                <a href="{{ route('products.index') }}" class="text-sm font-bold text-primary hover:text-secondary transition border-b-2 border-transparent hover:border-secondary pb-0.5">Katalog Produk</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="text-sm font-bold text-secondary border-b-2 border-secondary pb-0.5">Pesanan Saya</a>
                    <form method="POST" action="{{ route('logout') }}" class="ml-4">
                        @csrf
                        <button type="submit" class="px-5 py-2 rounded-lg border border-gray-200 text-primary font-bold text-sm hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition shadow-sm">Keluar</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-grow container mx-auto px-6 py-12">

        <div class="flex flex-col md:flex-row justify-between items-end mb-10">
            <div>
                <h1 class="text-4xl font-serif font-bold text-primary mb-2">Riwayat Pesanan Saya</h1>
                <p class="text-gray-500">Pantau status pesanan kue Anda di sini.</p>
            </div>
            <a href="{{ route('products.index') }}" class="mt-4 md:mt-0 px-6 py-3 bg-secondary text-white font-bold rounded-xl shadow-lg shadow-pink-200 hover:bg-pink-400 transition transform hover:-translate-y-0.5 flex items-center gap-2">
                <span>+</span> Buat Pesanan Baru
            </a>
        </div>

        <div class="bg-white rounded-[1.5rem] shadow-sm border border-pink-50 overflow-hidden">
            @if($orders->isEmpty())
                <div class="py-16 text-center">
                    <span class="block mb-4 text-6xl">🍰</span>
                    <h3 class="text-xl font-bold text-primary">Belum ada pesanan</h3>
                    <p class="mb-6 text-gray-500">Anda belum pernah memesan kue di Oh My Cake.</p>
                    <a href="{{ route('products.index') }}" class="text-secondary font-bold hover:underline">
                        Pesan kue impianmu sekarang →
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-pink-50/50 border-b border-pink-100">
                            <tr>
                                <th class="px-6 py-5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">No. Order</th>
                                <th class="px-6 py-5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal Ambil</th>
                                <th class="px-6 py-5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Total Harga</th>
                                <th class="px-6 py-5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status Pembayaran</th>
                                <th class="px-6 py-5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status Pesanan</th>
                                <th class="px-6 py-5 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($orders as $order)
                            <tr class="hover:bg-cream transition duration-200">

                                <td class="px-6 py-5 text-sm font-bold whitespace-nowrap text-primary">
                                    #{{ $order->id }}
                                </td>

                                <td class="px-6 py-5 text-sm text-gray-600 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($order->pickup_date)->format('d M Y') }}
                                </td>

                                <td class="px-6 py-5 text-sm font-bold whitespace-nowrap text-primary">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </td>

 <td class="px-6 py-5 whitespace-nowrap">
                                    @php
                                        $status = strtolower($order->payment_status ?? 'unpaid');

                                        // Default: Merah (Belum Bayar)
                                        $badgeClass = 'bg-red-100 text-red-700 border-red-200';
                                        $badgeText = 'Belum Bayar';

                                        // 1. LUNAS (Hijau)
                                        if (in_array($status, ['paid', 'lunas', 'verified', 'settlement', 'capture', 'success'])) {
                                            $badgeClass = 'bg-green-100 text-green-700 border-green-200';
                                            $badgeText = 'Lunas';
                                        }
                                        // 2. SEDANG VERIFIKASI (Biru/Kuning) --> TAMBAHAN BARU
                                        elseif (in_array($status, ['pending_verification', 'menunggu_verifikasi'])) {
                                            $badgeClass = 'bg-blue-100 text-blue-700 border-blue-200';
                                            $badgeText = 'Sedang Verifikasi';
                                        }
                                        // 3. MENUNGGU (Kuning)
                                        elseif (in_array($status, ['pending', 'waiting', 'menunggu'])) {
                                            $badgeClass = 'bg-yellow-100 text-yellow-700 border-yellow-200';
                                            $badgeText = 'Menunggu';
                                        }
                                    @endphp

                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full border {{ $badgeClass }}">
                                        {{ $badgeText }}
                                    </span>
                                </td>

                                <td class="px-6 py-5 whitespace-nowrap">
                                    @php
                                        $oStatus = strtolower($order->status ?? 'pending');
                                        $oClass = 'bg-yellow-100 text-yellow-800 border-yellow-200';
                                        $oText = 'Menunggu';

                                        if ($oStatus == 'processing' || $oStatus == 'diproses') {
                                            $oClass = 'bg-blue-100 text-blue-800 border-blue-200';
                                            $oText = 'Sedang Dibuat';
                                        } elseif ($oStatus == 'completed' || $oStatus == 'selesai') {
                                            $oClass = 'bg-green-100 text-green-800 border-green-200';
                                            $oText = 'Selesai';
                                        } elseif ($oStatus == 'cancelled' || $oStatus == 'batal') {
                                            $oClass = 'bg-gray-100 text-gray-800 border-gray-200';
                                            $oText = 'Dibatalkan';
                                        }
                                    @endphp
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full border {{ $oClass }}">
                                        {{ $oText }}
                                    </span>
                                </td>

                                <td class="px-6 py-5 text-sm font-medium text-right whitespace-nowrap">
                                    <a href="{{ route('orders.show', $order->id) }}" class="inline-block px-4 py-2 bg-secondary text-white text-xs font-bold rounded-lg hover:bg-pink-400 transition shadow-sm">
                                        Detail & Bayar
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

    </main>

    <footer class="bg-primary text-white py-8 border-t-4 border-secondary mt-auto">
        <div class="text-center">
            <p>&copy; 2025 Oh My Cake. All rights reserved.</p>
        </div>
    </footer>

    <x-notification />
</body>
</html>
