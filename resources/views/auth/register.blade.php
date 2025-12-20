<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun - Oh My Cake</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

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
<body class="bg-cream font-sans antialiased h-screen flex overflow-hidden">

    <div class="hidden lg:block lg:w-1/2 relative h-full">
        <img src="https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?q=80&w=2574&auto=format&fit=crop"
             class="absolute inset-0 w-full h-full object-cover"
             alt="Cake Background">

        <div class="absolute inset-0 bg-gradient-to-tr from-primary/70 to-secondary/30 flex items-center justify-center">
            <div class="text-white text-center p-12 max-w-lg">
                <img src="{{ asset('img/logo.png') }}" onerror="this.style.display='none'" class="w-20 h-20 rounded-full border-4 border-white/50 mx-auto mb-6 shadow-lg">
                <h2 class="text-4xl font-serif font-bold mb-4 drop-shadow-md">Bergabunglah Bersama Kami</h2>
                <p class="text-lg opacity-90 font-light leading-relaxed">
                    Nikmati kemudahan memesan kue impianmu dan dapatkan penawaran spesial khusus member.
                </p>
            </div>
        </div>
    </div>

    <div class="w-full lg:w-1/2 flex items-center justify-center bg-cream h-full overflow-y-auto relative">
        <div class="absolute top-0 right-0 w-64 h-64 bg-secondary/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>

        <div class="w-full max-w-md p-8 relative z-10">

            <div class="text-center mb-8">
                <h1 class="text-3xl font-serif font-bold text-primary">Buat Akun Baru</h1>
                <p class="text-gray-400 text-sm mt-2">Isi data diri Anda untuk mendaftar</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-bold text-primary mb-2 ml-1">Nama Lengkap</label>
                    <input type="text" name="name" required autofocus placeholder="Contoh: Budi Santoso"
                        class="w-full px-5 py-3 rounded-xl bg-white border border-pink-100 text-gray-700 placeholder-gray-400 focus:border-secondary focus:ring-2 focus:ring-secondary/20 outline-none transition-all duration-300">
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500 text-xs" />
                </div>

                <div>
                    <label class="block text-sm font-bold text-primary mb-2 ml-1">Alamat Email</label>
                    <input type="email" name="email" required placeholder="nama@email.com"
                        class="w-full px-5 py-3 rounded-xl bg-white border border-pink-100 text-gray-700 placeholder-gray-400 focus:border-secondary focus:ring-2 focus:ring-secondary/20 outline-none transition-all duration-300">
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-xs" />
                </div>

                <div>
                    <label class="block text-sm font-bold text-primary mb-2 ml-1">Password</label>
                    <input type="password" name="password" required placeholder="Minimal 8 karakter"
                        class="w-full px-5 py-3 rounded-xl bg-white border border-pink-100 text-gray-700 placeholder-gray-400 focus:border-secondary focus:ring-2 focus:ring-secondary/20 outline-none transition-all duration-300">
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-xs" />
                </div>

                <div>
                    <label class="block text-sm font-bold text-primary mb-2 ml-1">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required placeholder="Ulangi password"
                        class="w-full px-5 py-3 rounded-xl bg-white border border-pink-100 text-gray-700 placeholder-gray-400 focus:border-secondary focus:ring-2 focus:ring-secondary/20 outline-none transition-all duration-300">
                </div>

                <button type="submit" class="w-full bg-secondary text-white font-bold py-4 rounded-xl hover:bg-pink-400 transition shadow-lg shadow-pink-200 transform hover:-translate-y-1 mt-4">
                    Daftar Sekarang
                </button>

                <p class="text-center mt-6 text-gray-500 text-sm">
                    Sudah punya akun? <a href="{{ route('login') }}" class="text-secondary font-bold hover:text-primary transition underline decoration-secondary decoration-2 underline-offset-4">Masuk disini</a>
                </p>
            </form>
        </div>
    </div>

</body>
</html>
