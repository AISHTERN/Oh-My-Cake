<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Oh My Cake</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#5B3E31',   // Cokelat Tua (Teks)
                        secondary: '#E8A0BF', // PINK (Tombol/Aksen)
                        accent: '#F4C2C2',    // Pink Muda
                        cream: '#FFF5F7',     // Background Cream/Pink Tipis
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
<body class="flex h-screen overflow-hidden font-sans antialiased bg-cream">

    <div class="relative hidden h-full lg:block lg:w-1/2">
        <img src="https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?q=80&w=2574&auto=format&fit=crop"
             class="absolute inset-0 object-cover w-full h-full"
             alt="Cake Background">

        <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-primary/60 to-secondary/40">
            <div class="p-12 text-center text-white">
                <img src="{{ asset('img/logo.png') }}" onerror="this.style.display='none'" class="w-20 h-20 mx-auto mb-6 border-4 rounded-full shadow-lg border-white/50">
                <h2 class="mb-4 font-serif text-5xl font-bold drop-shadow-md">Oh My Cake</h2>
                <p class="text-xl font-light tracking-wide opacity-90">Sweetness in Every Bite</p>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-center w-full h-full p-8 overflow-y-auto lg:w-1/2 bg-cream">
        <div class="w-full max-w-md bg-white p-10 rounded-[2rem] shadow-2xl border border-pink-100 relative">

            <div class="absolute flex items-center justify-center w-12 h-12 text-2xl text-white transform -translate-x-1/2 rounded-full shadow-lg -top-6 left-1/2 bg-secondary">
                🍰
            </div>

            <div class="mt-4 mb-8 text-center">
                <h1 class="font-serif text-3xl font-bold text-primary">Selamat Datang</h1>
                <p class="mt-2 text-sm text-gray-400">Silakan masuk ke akun manis Anda</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-5">
                    <label class="block mb-2 ml-1 text-sm font-bold text-primary">Email Address</label>
                    <input type="email" name="email" required autofocus placeholder="nama@email.com"
                        class="w-full px-5 py-3 text-gray-700 placeholder-gray-400 transition-all duration-300 border border-pink-100 outline-none rounded-xl bg-cream focus:border-secondary focus:ring-2 focus:ring-secondary/20">
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-red-500" />
                </div>

                <div class="mb-6">
                    <label class="block mb-2 ml-1 text-sm font-bold text-primary">Password</label>
                    <input type="password" name="password" required placeholder="••••••••"
                        class="w-full px-5 py-3 text-gray-700 placeholder-gray-400 transition-all duration-300 border border-pink-100 outline-none rounded-xl bg-cream focus:border-secondary focus:ring-2 focus:ring-secondary/20">
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs text-red-500" />
                </div>

                <div class="flex items-center justify-between mb-8 text-sm">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="remember" class="border-gray-300 rounded cursor-pointer text-secondary focus:ring-secondary">
                        <span class="ml-2 text-gray-500 transition hover:text-secondary">Ingat Saya</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="font-bold transition text-secondary hover:text-primary">Lupa Password?</a>
                    @endif
                </div>

                <button type="submit" class="w-full py-4 font-bold text-white transition transform shadow-lg bg-secondary rounded-xl hover:bg-pink-400 shadow-pink-200 hover:-translate-y-1">
                    Masuk Sekarang
                </button>

                <p class="mt-8 text-sm text-center text-gray-400">
                    Belum punya akun? <a href="{{ route('register') }}" class="font-bold underline transition text-primary hover:text-secondary decoration-secondary decoration-2 underline-offset-4">Daftar disini</a>
                </p>
            </form>
        </div>
    </div>

</body>
</html>
