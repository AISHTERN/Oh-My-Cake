<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Oh My Cake') }}</title>

        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            primary: '#5B3E31',
                            secondary: '#E8A0BF', // PINK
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
    <body class="font-sans text-gray-900 antialiased bg-cream">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-cream">

            <div class="mb-6">
                <a href="/">
                    <img src="{{ asset('img/logo.png') }}" class="w-20 h-20 rounded-full border-4 border-white shadow-lg object-cover" onerror="this.src='https://ui-avatars.com/api/?name=OMC&background=E8A0BF&color=fff'">
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white shadow-xl overflow-hidden sm:rounded-3xl border border-pink-100">
                {{ $slot }}
            </div>

            <div class="mt-8 text-center text-sm text-gray-400">
                &copy; 2025 Oh My Cake. All rights reserved.
            </div>
        </div>
    </body>
</html>
