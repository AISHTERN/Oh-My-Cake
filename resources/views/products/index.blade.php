<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog Produk - Oh My Cake</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#5B3E31',   // Cokelat Tua
                        secondary: '#E8A0BF', // PINK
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
<body class="flex flex-col min-h-screen font-sans antialiased text-gray-700 bg-cream">

    <nav class="sticky top-0 z-50 transition-all duration-300 border-b border-pink-100 shadow-sm bg-white/95 backdrop-blur-md">
        <div class="container flex items-center justify-between h-20 px-6 mx-auto">
            <a href="/" class="flex items-center gap-3 group">
                <img src="{{ asset('img/logo.png') }}" onerror="this.src='https://ui-avatars.com/api/?name=OMC&background=E8A0BF&color=fff'" alt="Logo" class="object-cover w-10 h-10 transition border border-pink-200 rounded-full group-hover:scale-105">
                <span class="font-serif text-2xl font-bold tracking-wide transition text-primary group-hover:text-secondary">Oh My Cake</span>
            </a>
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="text-sm font-bold text-primary hover:text-secondary transition border-b-2 border-transparent hover:border-secondary pb-0.5">Beranda</a>
                <a href="{{ route('products.index') }}" class="text-sm font-bold text-secondary border-b-2 border-secondary pb-0.5">Katalog Produk</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="text-sm font-bold text-primary hover:text-secondary transition border-b-2 border-transparent hover:border-secondary pb-0.5">Pesanan Saya</a>
                    <form method="POST" action="{{ route('logout') }}" class="ml-4">
                        @csrf
                        <button type="submit" class="px-5 py-2 text-sm font-bold transition border border-gray-200 rounded-lg shadow-sm text-primary hover:bg-red-50 hover:text-red-600 hover:border-red-200">Keluar</button>
                    </form>
                @else
                    <div class="flex items-center gap-4 ml-4">
                        <a href="{{ route('login') }}" class="text-sm font-bold transition text-primary hover:text-secondary">Masuk</a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 bg-secondary text-white text-sm rounded-full font-bold shadow-md hover:bg-pink-400 hover:shadow-lg transition">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container flex-grow px-6 py-12 mx-auto">


        <div class="bg-white rounded-[2rem] overflow-hidden shadow-sm border border-pink-50 flex flex-col md:flex-row mb-16 h-auto md:h-[450px]">
            <div class="relative h-64 bg-gray-200 md:w-1/2 md:h-full">
                <img src="{{ asset('img/banner.jpg') }}"
                     onerror="this.src='https://images.unsplash.com/photo-1626803775151-61d756612fcd?q=80&w=2070&auto=format&fit=crop'"
                     alt="Custom Cake Banner"
                     class="object-cover w-full h-full">
            </div>
            <div class="relative flex flex-col justify-center p-10 bg-white md:w-1/2 md:p-16">
                <div class="flex items-center gap-2 mb-2">
                    <span class="px-2 py-1 bg-pink-100 text-secondary text-[10px] font-bold uppercase tracking-wider rounded">FEATURED</span>
                    <span class="text-xs tracking-wide text-gray-400 uppercase">Custom Cake</span>
                </div>

                <h2 class="mb-6 font-serif text-4xl font-bold leading-tight md:text-5xl text-primary">
                    Buat Kue Sesukamu
                </h2>

                <p class="max-w-md mb-8 leading-relaxed text-gray-500">
                    Pilih ukuran, rasa, bentuk, teks ucapan, dan upload referensi gambar impianmu. Minimal pemesanan H+2, kuota terbatas setiap harinya.
                </p>

                <div>
                    <a href="{{ route('order.custom') }}" class="inline-block px-8 py-3 bg-secondary text-white font-bold rounded-lg shadow-md hover:bg-pink-400 transition transform hover:-translate-y-0.5">
                        Pesan Custom
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
            @foreach($products as $product)
                @php
                    // Logika Pintar: Cek apakah file gambar asli benar-benar ada?
                    // Jika ada di database DAN filenya eksis di public/storage, pakai itu.
                    // Jika tidak, pakai gambar random dari Unsplash agar tidak rusak.

                    $imagePath = $product->image ? 'storage/' . $product->image : null;

                    // Cek fisik file di folder public
                    if ($imagePath && file_exists(public_path($imagePath))) {
                        $imageUrl = asset($imagePath);
                    } else {
                        // Gambar Cadangan (Placeholder) Cantik
                        $imageUrl = 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=600&q=80';
                    }
                @endphp

            <div class="flex flex-col h-full overflow-hidden transition duration-300 bg-white border shadow-sm rounded-xl hover:shadow-lg border-pink-50">
                <div class="relative h-64 overflow-hidden bg-gray-100 group">
                    <img src="{{ $imageUrl }}"
                         alt="{{ $product->name }}"
                         class="object-cover w-full h-full transition duration-500 group-hover:scale-110">
                </div>

                <div class="flex flex-col flex-1 p-6">
                    <h3 class="mb-1 text-xl font-bold text-primary">{{ $product->name }}</h3>
                    <p class="mb-3 text-lg font-bold text-secondary">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    <p class="flex-1 mb-6 text-sm leading-relaxed text-gray-500 line-clamp-2">{{ $product->description }}</p>

                    <a href="{{ route('products.show', $product->id) }}" class="w-full py-3 mt-auto font-bold text-center text-white transition rounded shadow-sm bg-secondary hover:bg-pink-400">
                        Pesan Sekarang
                    </a>
                </div>
            </div>
            @endforeach
        </div>

    </main>

<footer class="bg-primary text-white py-12 border-t-4 border-secondary mt-auto">
        <div class="container mx-auto px-6 flex flex-col items-center text-center">

            <div class="mb-6">
                <h3 class="text-3xl font-serif font-bold mb-2">Oh My Cake</h3>
                <p class="text-white/60 text-sm tracking-widest uppercase">Sweetness in Every Bite</p>
            </div>

            <div class="mb-8">
                <a href="https://www.instagram.com/ohmycake.jkt?igsh=MWU5b2U3aWNwZnliYQ=="
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-3 px-6 py-3 bg-white/10 border border-white/20 rounded-full hover:bg-secondary hover:border-secondary hover:scale-105 transition duration-300 group">

                    <svg class="w-6 h-6 text-white group-hover:text-white transition" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.468 2.53c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" />
                    </svg>

                    <span class="font-bold text-sm tracking-wide">Ikuti Kami @ohmycake.jkt</span>
                </a>
            </div>

            <div class="border-t border-white/10 w-full pt-8">
                <p class="text-white/40 text-xs">&copy; {{ date('Y') }} Oh My Cake. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>
