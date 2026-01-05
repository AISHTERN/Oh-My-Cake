<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Oh My Cake - Bakery & Custom Cake</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;500;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#5B3E31',  // Cokelat Tua
                        secondary: '#E8A0BF', // PINK
                        accent: '#F4C2C2',    // Pink Muda
                        cream: '#FFF5F7',     // Background Utama
                    },
                    fontFamily: {
                        sans: ['DM Sans', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
    <style>
        html { scroll-behavior: smooth; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #FFF5F7; }
        ::-webkit-scrollbar-thumb { background: #E8A0BF; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #5B3E31; }
    </style>
</head>
<body class="font-sans antialiased text-gray-700 bg-cream selection:bg-secondary selection:text-white">

<nav class="sticky top-0 z-50 transition-all duration-300 border-b border-pink-100 shadow-sm bg-white/95 backdrop-blur-md">
        <div class="container flex items-center justify-between h-20 px-6 mx-auto">

            <a href="/" class="flex items-center gap-3 group">
                <img src="{{ asset('img/logo.png') }}"
                     onerror="this.src='https://ui-avatars.com/api/?name=OMC&background=E8A0BF&color=fff'"
                     alt="Logo"
                     class="object-cover w-10 h-10 transition border border-pink-200 rounded-full group-hover:scale-105">

                <span class="font-serif text-2xl font-bold tracking-wide transition text-primary group-hover:text-secondary">
                    Oh My Cake
                </span>
            </a>

            <div class="flex items-center gap-8">

                <a href="{{ route('home') }}" class="text-sm font-bold text-primary hover:text-secondary transition border-b-2 border-transparent hover:border-secondary pb-0.5">
                    Beranda
                </a>

                <a href="{{ route('products.index') }}" class="text-sm font-bold text-primary hover:text-secondary transition border-b-2 border-transparent hover:border-secondary pb-0.5">
                    Katalog Produk
                </a>

                @auth
                    <a href="{{ Auth::user()->usertype == 'admin' ? route('admin.dashboard') : route('dashboard') }}"
                       class="text-sm font-bold text-primary hover:text-secondary transition border-b-2 border-transparent hover:border-secondary pb-0.5">
                        {{ Auth::user()->usertype == 'admin' ? 'Dashboard Admin' : 'Pesanan Saya' }}
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="ml-4">
                        @csrf
                        <button type="submit" class="px-5 py-2 text-sm font-bold transition border border-gray-200 rounded-lg shadow-sm text-primary hover:bg-red-50 hover:text-red-600 hover:border-red-200">
                            Keluar
                        </button>
                    </form>
                @else
                    <div class="flex items-center gap-4 ml-4">
                        <a href="{{ route('login') }}" class="text-sm font-bold transition text-primary hover:text-secondary">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 bg-secondary text-white text-sm rounded-full font-bold shadow-md hover:bg-pink-400 hover:shadow-lg hover:-translate-y-0.5 transition">
                            Daftar
                        </a>
                    </div>
                @endauth
            </div>

        </div>
    </nav>

    <header class="relative overflow-hidden">
        <div class="container flex flex-col-reverse items-center gap-12 px-6 py-20 mx-auto md:py-32 md:flex-row">

            <div class="z-10 text-center md:w-1/2 md:text-left">
                <span class="inline-block px-4 py-2 mb-4 text-xs font-bold tracking-wider uppercase bg-pink-100 rounded-full shadow-sm text-secondary">
                    ✨ Premium Bakery Jakarta
                </span>
                <h1 class="mb-6 font-serif text-5xl font-bold leading-tight md:text-7xl text-primary">
                    Make Your Day <span class="text-secondary">Sweeter</span>
                </h1>
                <p class="max-w-lg mx-auto mb-8 text-lg leading-relaxed text-gray-500 md:mx-0">
                    Nikmati kelezatan kue premium yang dibuat dengan cinta. Dari Bento Cake hingga Custom Cake impianmu, semua ada di sini.
                </p>
                <div class="flex justify-center gap-4 md:justify-start">
                    <a href="#katalog" class="px-8 py-4 font-bold text-white transition transform rounded-full shadow-lg bg-secondary hover:bg-pink-400 hover:scale-105 hover:shadow-pink-200">
                        Lihat Menu
                    </a>
                    <a href="{{ route('order.custom') }}" class="px-8 py-3 font-bold transition transform border rounded-full border-primary text-primary hover:bg-primary hover:text-white hover:-translate-y-1">
                        Konsultasi Custom
                    </a>
                </div>
            </div>

            <div class="relative md:w-1/2">
                <div class="absolute inset-0 transform translate-x-10 translate-y-10 rounded-full bg-secondary/20 blur-3xl animate-pulse"></div>
                <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1000&q=80"
                     alt="Cake" class="relative rounded-[2.5rem] shadow-2xl border-4 border-white transform rotate-2 hover:rotate-0 transition duration-700 object-cover w-full h-[400px] md:h-[500px]">
            </div>
        </div>
    </header>

    <section id="katalog" class="relative py-24 bg-white">
        <div class="absolute top-0 left-0 w-full h-24 bg-gradient-to-b from-cream to-white"></div>
        <div class="py-12 bg-cream">
        <div class="container px-6 mx-auto">
            <div class="mb-12 text-center">
                <h2 class="mb-4 font-serif text-3xl font-bold text-primary">Favorit Pelanggan</h2>
                <p class="text-gray-500">Pilih kue terbaik kami yang dibuat dari bahan premium.</p>
            </div>

            <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                @foreach($products as $product)
                <div class="flex flex-col h-full overflow-hidden transition duration-300 bg-white border shadow-sm rounded-xl hover:shadow-lg border-pink-50">

                    <div class="relative h-64 overflow-hidden bg-gray-100 group">
                        <img src="{{ asset($product->image) }}"
                             alt="{{ $product->name }}"
                             class="object-cover w-full h-full transition duration-500 group-hover:scale-110"
                             onerror="this.src='https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=600&q=80'">

                        <span class="absolute px-3 py-1 text-xs font-bold rounded-full shadow-sm top-4 left-4 bg-white/90 backdrop-blur-sm text-primary">
                            {{ $product->category == 'regular' ? 'Kue Biasa' : 'Special' }}
                        </span>
                    </div>

                    <div class="flex flex-col flex-1 p-6">
                        <h3 class="mb-1 text-xl font-bold text-primary">{{ $product->name }}</h3>
                        <p class="mb-3 text-lg font-bold text-secondary">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        <p class="flex-1 mb-6 text-sm leading-relaxed text-gray-500 line-clamp-2">{{ $product->description }}</p>

                        <a href="{{ route('products.show', $product->id) }}" class="flex items-center justify-center w-full gap-2 py-3 mt-auto font-bold text-center text-white transition rounded shadow-sm bg-primary hover:bg-primary/90">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z" />
                            </svg>
                            Pesan Sekarang
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-12 text-center">
                <a href="{{ route('products.index') }}" class="inline-block px-8 py-3 font-bold transition duration-300 border-2 rounded-full border-primary text-primary hover:bg-primary hover:text-white">
                    Lihat Semua Menu
                </a>
            </div>
        </div>
    </div>
    </section>

    <section class="py-24 border-t border-pink-100 bg-cream">
        <div class="container px-6 mx-auto">
            <div class="grid items-center grid-cols-1 gap-16 md:grid-cols-2">
                <div class="space-y-8">
                    <div>
                        <h4 class="mb-2 text-sm font-bold tracking-widest uppercase text-secondary">Lokasi & Kontak</h4>
                        <h2 class="mb-6 font-serif text-5xl font-bold text-primary">Kunjungi Toko Kami</h2>
                        <p class="text-lg leading-relaxed text-gray-600">Konsultasi desain Custom Cake atau melihat Bento Cake? Silakan mampir.</p>
                    </div>
                    <div class="space-y-6">
                        <div class="flex items-start gap-5 p-4 bg-white border shadow-sm rounded-2xl border-pink-50">
                            <div class="flex items-center justify-center w-12 h-12 text-2xl rounded-full shadow-inner bg-cream shrink-0">📍</div>
                            <div>
                                <h5 class="text-lg font-bold text-primary">Alamat</h5>
                                <p class="text-gray-500">Jl. Peta Selatan Gg. Assalam No.29, RT.10/RW.1, Kalideres, Kec. Kalideres, Kota Jakarta Barat, Daerah Khusus Ibukota Jakarta 11840</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-5 p-4 bg-white border shadow-sm rounded-2xl border-pink-50">
                            <div class="flex items-center justify-center w-12 h-12 text-2xl rounded-full shadow-inner bg-cream shrink-0">🕒</div>
                            <div>
                                <h5 class="text-lg font-bold text-primary">Opening Hours</h5>
                                <p class="text-sm text-gray-500 uppercase">Weekdays & Weekend</p>
                                <p class="mt-1 text-xl font-bold text-secondary">10.00 AM - 21.00 PM</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-5 p-4 bg-white border shadow-sm rounded-2xl border-pink-50">
                            <div class="flex items-center justify-center w-12 h-12 text-2xl rounded-full shadow-inner bg-cream shrink-0">📞</div>
                            <div>
                                <h5 class="text-lg font-bold text-primary">Hubungi Kami</h5>
                                <a href="https://wa.me/6281234567890" target="_blank" class="inline-flex items-center gap-1 px-3 py-1 mt-1 text-sm font-bold text-green-600 rounded-full hover:text-green-700 bg-green-50">
                                    Chat via WhatsApp →
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="h-[500px] w-full bg-white p-3 rounded-[2rem] shadow-2xl transform rotate-1 hover:rotate-0 transition duration-500 border border-pink-100">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.8495008390137!2d106.69751508539586!3d-6.150904377943237!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f812f3528a0f%3A0x5f6b634c45ab5aec!2sJl.%20Peta%20Selatan%20No.29%2C%20RT.10%2FRW.1%2C%20Kalideres%2C%20Kec.%20Kalideres%2C%20Kota%20Jakarta%20Barat%2C%20Daerah%20Khusus%20Ibukota%20Jakarta%2011840!5e0!3m2!1sid!2sid!4v1766222942167!5m2!1sid!2sid" width="100%" height="100%" style="border:0; border-radius: 1.5rem;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </section>

<footer class="py-12 mt-auto text-white border-t-4 bg-primary border-secondary">
        <div class="container flex flex-col items-center px-6 mx-auto text-center">

            <div class="mb-6">
                <h3 class="mb-2 font-serif text-3xl font-bold">Oh My Cake</h3>
                <p class="text-sm tracking-widest uppercase text-white/60">Sweetness in Every Bite</p>
            </div>

            <div class="mb-8">
                <a href="https://www.instagram.com/ohmycake.jkt?igsh=MWU5b2U3aWNwZnliYQ=="
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-3 px-6 py-3 transition duration-300 border rounded-full bg-white/10 border-white/20 hover:bg-secondary hover:border-secondary hover:scale-105 group">

                    <svg class="w-6 h-6 text-white transition group-hover:text-white" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.468 2.53c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" />
                    </svg>

                    <span class="text-sm font-bold tracking-wide">Ikuti Kami @ohmycake.jkt</span>
                </a>
            </div>

            <div class="w-full pt-8 border-t border-white/10">
                <p class="text-xs text-white/40">&copy; {{ date('Y') }} Oh My Cake. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    <x-notification />
</body>
</html>
