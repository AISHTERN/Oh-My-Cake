<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesan Custom - Oh My Cake</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#5B3E31',
                        secondary: '#E8A0BF',
                        accent: '#F4C2C2',
                        cream: '#FFF5F7',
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

    <nav class="sticky top-0 z-50 border-b border-pink-100 shadow-sm bg-white/95 backdrop-blur-md">
        <div class="container flex items-center h-20 gap-4 px-6 mx-auto">
            <a href="{{ route('products.index') }}" class="flex items-center gap-2 text-sm font-bold text-gray-400 transition hover:text-secondary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali
            </a>
            <div class="w-px h-6 bg-gray-200"></div>
            <h1 class="font-serif text-xl font-bold text-primary">Formulir Pesan Custom</h1>
        </div>
    </nav>

    @php
        $initialStep = 1;
        if ($errors->has('pickup_date') || $errors->has('delivery_method') || $errors->has('delivery_address')) {
            $initialStep = 2;
        } elseif ($errors->has('contact_name') || $errors->has('contact_phone')) {
            $initialStep = 3;
        }
    @endphp

    <div class="min-h-screen px-6 py-10"
         x-data="{
            step: {{ $initialStep }},
            method: '{{ old('delivery_method', 'pickup') }}'
         }">

        <div class="max-w-5xl mx-auto">

            <div class="flex items-center justify-center mb-12">
                <div class="relative flex items-center">
                    <div class="flex items-center justify-center w-10 h-10 font-bold transition-all duration-300 rounded-full shadow-md"
                         :class="step >= 1 ? 'bg-secondary text-white ring-4 ring-pink-50' : 'bg-gray-200 text-gray-500'">1</div>
                    <span class="hidden ml-3 text-sm font-bold md:block" :class="step >= 1 ? 'text-primary' : 'text-gray-300'">Detail Kue</span>
                </div>
                <div class="w-12 h-1 mx-2 overflow-hidden bg-gray-200 rounded-full md:w-24 md:mx-4">
                    <div class="h-full transition-all duration-500 bg-secondary" :style="'width: ' + (step > 1 ? '100%' : '0%')"></div>
                </div>

                <div class="relative flex items-center">
                    <div class="flex items-center justify-center w-10 h-10 font-bold transition-all duration-300 rounded-full shadow-md"
                         :class="step >= 2 ? 'bg-secondary text-white ring-4 ring-pink-50' : 'bg-gray-200 text-gray-500'">2</div>
                    <span class="hidden ml-3 text-sm font-bold md:block" :class="step >= 2 ? 'text-primary' : 'text-gray-300'">Pengiriman</span>
                </div>
                <div class="w-12 h-1 mx-2 overflow-hidden bg-gray-200 rounded-full md:w-24 md:mx-4">
                    <div class="h-full transition-all duration-500 bg-secondary" :style="'width: ' + (step > 2 ? '100%' : '0%')"></div>
                </div>

                <div class="relative flex items-center">
                    <div class="flex items-center justify-center w-10 h-10 font-bold transition-all duration-300 rounded-full shadow-md"
                         :class="step >= 3 ? 'bg-secondary text-white ring-4 ring-pink-50' : 'bg-gray-200 text-gray-500'">3</div>
                    <span class="hidden ml-3 text-sm font-bold md:block" :class="step >= 3 ? 'text-primary' : 'text-gray-300'">Konfirmasi</span>
                </div>
            </div>

            <form action="{{ route('orders.storeCustom') }}" method="POST" enctype="multipart/form-data"
                  class="bg-white rounded-[2rem] shadow-sm border border-pink-50 overflow-hidden flex flex-col md:flex-row min-h-[550px]">
                @csrf

                <div class="flex-col hidden p-8 border-r md:flex md:w-1/3 bg-cream border-pink-50">
                    <div class="h-64 p-3 mb-6 overflow-hidden bg-white shadow-sm rounded-2xl">
                        <img src="{{ asset('products/custom-sample.jpg') }}"
                             onerror="this.src='https://images.unsplash.com/photo-1626803775151-61d756612fcd?q=80&w=2070&auto=format&fit=crop'"
                             alt="Custom Cake Banner"
                             class="object-cover w-full h-full transition duration-700 rounded-xl hover:scale-110">
                    </div>
                    <h3 class="mb-1 font-serif text-2xl font-bold text-primary">Custom Cake</h3>
                    <p class="mb-6 text-sm text-gray-400">Wujudkan kue impianmu ✨</p>

                    @if ($errors->any())
                        <div class="p-4 mb-4 border border-red-100 bg-red-50 rounded-xl">
                            <p class="mb-1 text-xs font-bold text-red-600">⚠️ Ada kesalahan data</p>
                            <ul class="text-xs text-red-500 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="relative p-5 mt-auto overflow-hidden bg-white border border-pink-100 shadow-sm rounded-2xl">
                        <div class="absolute top-0 left-0 w-1 h-full bg-secondary"></div>
                        <p class="mb-2 text-xs font-bold tracking-widest uppercase text-secondary">💡 Info Penting</p>
                        <p class="text-xs leading-relaxed text-gray-500">
                            Estimasi Harga: <span id="priceLabel" class="font-bold text-primary">Rp 65.000</span>.<br>
                            Harga final dikonfirmasi via WhatsApp.
                        </p>
                    </div>
                </div>

                <div class="relative p-8 bg-white md:p-12 md:w-2/3">

                    <div x-show="step === 1" x-transition:enter="transition ease-out duration-300">
                        <h2 class="mb-8 font-serif text-3xl font-bold text-primary">Detail Kue</h2>

                        <input type="hidden" name="price" id="priceInput" value="65000">

                        <div class="grid grid-cols-1 gap-5 mb-5 md:grid-cols-2">
                            <div>
                                <label class="block mb-2 text-sm font-bold text-primary">Jumlah</label>
                                <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1"
                                       class="w-full px-5 py-3 font-bold border border-pink-100 outline-none rounded-xl bg-cream focus:border-secondary text-primary">
                            </div>

                            <div>
                                <label class="block mb-2 text-sm font-bold text-primary">Bentuk Cake</label>
                                <div class="relative">
                                    <select name="shape" required class="w-full px-5 py-3 bg-white border border-gray-200 outline-none appearance-none cursor-pointer rounded-xl focus:border-secondary">
                                        <option value="" disabled selected>Pilih Bentuk...</option>
                                        <option value="Bulat (Round)">Bulat (Round)</option>
                                        <option value="Kotak (Square)">Kotak (Square)</option>
                                        <option value="Hati (Heart)">Hati (Heart)</option>
                                        <option value="Persegi Panjang">Persegi Panjang</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-400 pointer-events-none">▼</div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="block mb-2 text-sm font-bold text-primary">Varian Rasa</label>
                            <div class="relative">
                                <select name="flavor" required class="w-full px-5 py-3 bg-white border border-gray-200 outline-none appearance-none cursor-pointer rounded-xl focus:border-secondary">
                                    <option value="" disabled selected>Pilih Rasa Base Cake...</option>
                                    <option value="Cokelat Fudge">Cokelat Fudge (Best Seller)</option>
                                    <option value="Vanilla Cheese">Vanilla Cheese</option>
                                    <option value="Red Velvet">Red Velvet</option>
                                    <option value="Matcha Greentea">Matcha Greentea</option>
                                    <option value="Blackforest">Blackforest</option>
                                    <option value="Mocca">Mocca</option>
                                    <option value="Strawberry Shortcake">Strawberry Shortcake</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-400 pointer-events-none">▼</div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="block mb-2 text-sm font-bold text-primary">Ukuran Cake</label>
                            <div class="relative">
                                <select name="size" id="sizeSelector" class="w-full px-5 py-3 bg-white border border-gray-200 outline-none appearance-none cursor-pointer rounded-xl focus:border-secondary">
                                    <option value="Diameter 16 cm (Bento)" data-price="65000">Diameter 16 cm (Bento) - Rp 65rb</option>
                                    <option value="Diameter 20 cm (Medium)" data-price="150000">Diameter 20 cm (Medium) - Rp 150rb</option>
                                    <option value="Diameter 24 cm (Large)" data-price="250000">Diameter 24 cm (Large) - Rp 250rb</option>
                                    <option value="2 Tingkat (Tier)" data-price="500000">2 Tingkat (Tier) - Rp 500rb</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-400 pointer-events-none">▼</div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="block mb-2 text-sm font-bold text-primary">Ucapan di Kue</label>
                            <input type="text" name="message" value="{{ old('message') }}" placeholder="Contoh: HBD Sayang..."
                                   class="w-full px-5 py-3 bg-white border border-gray-200 outline-none rounded-xl focus:border-secondary">
                        </div>

                        <div class="mb-8">
                            <label class="block mb-2 text-sm font-bold text-primary">Contoh Gambar (Opsional)</label>
                            <input type="file" name="image"
                                   class="w-full text-sm text-gray-500 border border-gray-200 cursor-pointer file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-pink-50 file:text-secondary hover:file:bg-pink-100 rounded-xl">
                        </div>

                        <div class="flex justify-end pt-4 border-t border-gray-100">
                            <button type="button" @click="step = 2" class="px-8 py-3 font-bold text-white transition transform shadow-lg bg-secondary rounded-xl hover:bg-pink-400 hover:-translate-y-1">
                                Lanjut Langkah 2 →
                            </button>
                        </div>
                    </div>

                    <div x-show="step === 2" x-transition:enter="transition ease-out duration-300" style="display: none;">
                        <h2 class="mb-8 font-serif text-3xl font-bold text-primary">Waktu & Pengiriman</h2>

                        <div class="mb-6">
                            <label class="block mb-2 text-sm font-bold text-primary">Tanggal Ambil/Kirim <span class="text-red-500">*</span></label>
                            <input type="date" name="pickup_date" value="{{ old('pickup_date') }}" required
                                   class="w-full px-5 py-3 text-gray-600 bg-white border border-gray-200 outline-none rounded-xl focus:border-secondary">
                            <p class="mt-2 text-xs font-medium text-orange-400">*Minimal H+2 dari hari ini.</p>
                        </div>

                        <div class="mb-6">
                            <label class="block mb-2 text-sm font-bold text-primary">Metode Pengambilan</label>
                            <div class="relative">
                                <select x-model="method" name="delivery_method" class="w-full px-5 py-3 bg-white border border-gray-200 outline-none appearance-none rounded-xl focus:border-secondary">
                                    <option value="pickup">Pickup Sendiri (Ambil di Toko)</option>
                                    <option value="ojek">Kirim via Ojek Online</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-400 pointer-events-none">▼</div>
                            </div>
                        </div>

                        <div x-show="method === 'ojek'" x-transition class="p-5 mb-6 border border-pink-100 rounded-2xl bg-cream">
                            <label class="block mb-2 text-sm font-bold text-primary">Alamat Lengkap Pengiriman</label>
                            <textarea name="delivery_address" rows="3" placeholder="Jalan, Nomor Rumah..."
                                      class="w-full px-4 py-3 bg-white border border-gray-200 outline-none resize-none rounded-xl focus:border-secondary">{{ old('delivery_address') }}</textarea>
                        </div>

                        <div class="flex items-center justify-between pt-8 mt-auto border-t border-gray-100">
                            <button type="button" @click="step = 1" class="text-sm font-bold text-gray-400 transition hover:text-primary">← Kembali</button>
                            <button type="button" @click="step = 3" class="px-8 py-3 font-bold text-white transition transform shadow-lg bg-secondary rounded-xl hover:bg-pink-400 hover:-translate-y-1">Lanjut Langkah 3 →</button>
                        </div>
                    </div>

<div x-show="step === 3" x-transition:enter="transition ease-out duration-300" style="display: none;">
                        <h2 class="mb-2 font-serif text-3xl font-bold text-primary">Konfirmasi Kontak</h2>
                        <p class="mb-8 text-sm text-gray-400">Pastikan data benar agar admin mudah menghubungi.</p>

                        <div class="mb-5">
                            <label class="block mb-2 text-sm font-bold text-primary">Nama Pemesan</label>
                            <input type="text" name="contact_name" value="{{ Auth::user()->name }}"
                                   class="w-full px-5 py-3 font-medium text-gray-500 border border-gray-200 rounded-xl bg-gray-50" readonly>
                        </div>

                        <div class="mb-5">
                            <label class="block mb-2 text-sm font-bold text-primary">Nomor WhatsApp</label>
                            <input type="text" name="contact_phone" value="{{ old('contact_phone', '08123456789') }}" placeholder="0812xxxx"
                                   class="w-full px-5 py-3 font-bold bg-white border border-gray-200 outline-none rounded-xl focus:border-secondary text-primary">
                        </div>

                        <div class="mb-8">
                            <label class="block mb-2 text-sm font-bold text-primary">Email</label>
                            <input type="email" name="contact_email" value="{{ Auth::user()->email }}"
                                   class="w-full px-5 py-3 text-gray-500 border border-gray-200 rounded-xl bg-gray-50" readonly>
                        </div>

                        <div class="flex items-center justify-between pt-8 border-t border-gray-100">
                            <button type="button" @click="step = 2" class="text-sm font-bold text-gray-400 transition hover:text-primary">← Kembali</button>
                            <button type="submit" class="flex items-center gap-2 px-8 py-3 font-bold text-white transition transform shadow-lg bg-primary rounded-xl hover:bg-gray-800 hover:-translate-y-1">
                                <span>🚀</span> Buat Pesanan
                            </button>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <script>
        const sizeSelector = document.getElementById('sizeSelector');
        const priceInput = document.getElementById('priceInput');
        const priceLabel = document.getElementById('priceLabel');

        const formatRupiah = (number) => {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
        }

        // Jalankan saat ukuran diganti
        sizeSelector.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const newPrice = selectedOption.getAttribute('data-price');

            // Update Hidden Input (untuk database)
            priceInput.value = newPrice;

            // Update Label Info (di kolom kiri)
            priceLabel.innerText = formatRupiah(newPrice);
        });
    </script>

</body>
</html>
