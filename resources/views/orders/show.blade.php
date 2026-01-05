<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Pesanan #{{ $order->id }} - Oh My Cake</title>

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

    <nav class="sticky top-0 z-50 border-b border-pink-100 shadow-sm bg-white/95 backdrop-blur-md">
        <div class="container flex items-center justify-between h-20 px-6 mx-auto">
            <div class="flex items-center gap-4">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-sm font-bold text-gray-400 transition hover:text-secondary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali
                </a>
                <div class="w-px h-6 bg-gray-200"></div>
                <h1 class="font-serif text-xl font-bold text-primary">Rincian Pesanan</h1>
            </div>
            <div class="flex items-center gap-2">
                <span class="hidden text-xs font-bold tracking-widest uppercase text-secondary md:block">Oh My Cake</span>
                <img src="{{ asset('img/logo.png') }}" onerror="this.src='https://ui-avatars.com/api/?name=OMC&background=E8A0BF&color=fff'" class="w-8 h-8 border border-pink-200 rounded-full">
            </div>
        </div>
    </nav>

    <main class="container flex-grow px-6 py-10 mx-auto">
        <div class="max-w-4xl mx-auto">

            <div class="bg-secondary rounded-t-[2rem] p-8 md:p-10 relative overflow-hidden shadow-lg shadow-pink-200">
                <div class="absolute top-0 right-0 w-64 h-64 translate-x-1/2 -translate-y-1/2 rounded-full bg-white/10 blur-3xl"></div>

                <div class="relative z-10 flex flex-col items-start justify-between md:flex-row md:items-center">
                    <div>
                        <p class="mb-1 text-sm font-bold tracking-widest uppercase text-white/80">Nomor Pesanan</p>
                        <h1 class="font-serif text-4xl font-bold text-white md:text-5xl">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</h1>
                    </div>

                    @php
                        $status = strtolower($order->status);
                        $statusText = 'Menunggu';
                        $statusClass = 'bg-yellow-400 text-yellow-900';

                        if ($status == 'processing' || $status == 'diproses') {
                            $statusText = 'Sedang Dibuat 👩‍🍳';
                            $statusClass = 'bg-blue-400 text-white';
                        } elseif ($status == 'completed' || $status == 'selesai') {
                            $statusText = 'Selesai ✅';
                            $statusClass = 'bg-green-400 text-white';
                        } elseif ($status == 'cancelled' || $status == 'batal') {
                            $statusText = 'Dibatalkan ❌';
                            $statusClass = 'bg-gray-400 text-white';
                        }
                    @endphp
                    <div class="mt-4 md:mt-0 px-6 py-2 rounded-full font-bold shadow-sm backdrop-blur-sm border border-white/20 {{ $statusClass }}">
                        {{ $statusText }}
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-b-[2rem] shadow-sm border border-pink-50 p-8 md:p-10 flex flex-col md:flex-row gap-10">

                <div class="border-r md:w-1/2 border-gray-50 md:pr-10">
                    <h3 class="flex items-center gap-2 mb-6 font-serif text-xl font-bold text-primary">
                        <span>🧾</span> Rincian Item
                    </h3>

                    <div class="space-y-6">
                        @foreach($order->items as $item)
                        <div class="flex items-start gap-4">

                            <div class="relative w-24 h-24 overflow-hidden bg-gray-100 border border-gray-200 shrink-0 rounded-xl group">
                                @if($item->reference_image)
                                    {{-- KASUS 1: ADA GAMBAR UPLOAD USER --}}
                                    <img src="{{ asset('storage/' . $item->reference_image) }}"
                                         class="object-cover w-full h-full transition duration-500 group-hover:scale-110"
                                         alt="Custom Request">
                                    <div class="absolute bottom-0 left-0 right-0 py-1 text-[10px] font-bold text-center text-white bg-secondary/90">
                                        Custom
                                    </div>

                                @elseif($item->product)
                                    {{-- KASUS 2: PRODUKNYA MASIH ADA DI DATABASE --}}
                                    <img src="{{ asset($item->product->image) }}"
                                         onerror="this.src='https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=150&q=80'"
                                         class="object-cover w-full h-full transition duration-500 group-hover:scale-110"
                                         alt="{{ $item->product_name }}">

                                @else
                                    {{-- KASUS 3: PRODUK SUDAH DIHAPUS (Fallback Image) --}}
                                    <img src="https://images.unsplash.com/photo-1606983340126-99ab29699271?w=150&q=80&auto=format&fit=crop"
                                         class="object-cover w-full h-full grayscale opacity-70"
                                         alt="Produk Tidak Ditemukan">
                                    <div class="absolute inset-0 flex items-center justify-center bg-black/10">
                                        <span class="text-[10px] font-bold bg-gray-200 px-2 py-1 rounded text-gray-500">Deleted</span>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-primary">{{ $item->product_name ?? 'Custom Cake' }}</h4>
                                <p class="mb-1 text-xs leading-relaxed text-gray-400">
                                    {{-- Menampilkan Note/Deskripsi --}}
                                    {{ $item->notes ?? $item->description ?? $order->note ?? 'Varian Standar' }}
                                </p>
                                <div class="flex items-center justify-between mt-2">
                                    <span class="px-2 py-1 text-xs font-bold rounded bg-pink-50 text-secondary">{{ $item->quantity }}x</span>
                                    <span class="font-bold text-primary">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="my-6 border-t-2 border-gray-100 border-dashed"></div>

                    <div class="flex items-center justify-between">
                        <span class="font-bold text-gray-500">Total Tagihan</span>
                        <span class="font-serif text-2xl font-bold text-secondary">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="md:w-1/2">
                    <h3 class="flex items-center gap-2 mb-6 font-serif text-xl font-bold text-primary">
                        <span>💳</span> Status Pembayaran
                    </h3>

                    @php
                        $pStatus = strtolower($order->payment_status ?? 'unpaid');
                    @endphp

                    @if(in_array($pStatus, ['paid', 'settlement', 'lunas', 'verified']))
                        <div class="p-6 text-center border border-green-100 bg-green-50 rounded-2xl">
                            <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 text-3xl text-green-500 bg-green-100 rounded-full shadow-sm">✓</div>
                            <h4 class="mb-1 text-lg font-bold text-green-700">Pembayaran Lunas!</h4>
                            <p class="mb-4 text-sm text-green-600/80">Pesanan sedang diproses.</p>
                        </div>

                    @elseif(in_array($pStatus, ['pending_verification', 'menunggu_verifikasi']))
                        <div class="p-6 text-center border border-blue-100 bg-blue-50 rounded-2xl">
                            <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 text-3xl text-blue-500 bg-blue-100 rounded-full shadow-sm animate-pulse">⏳</div>
                            <h4 class="mb-1 text-lg font-bold text-blue-700">Sedang Diverifikasi</h4>
                            <p class="mb-4 text-sm text-blue-600/80">Admin sedang mengecek bukti transfer Anda. Mohon tunggu sebentar.</p>
                        </div>

                    @else
                        <div class="p-6 text-center border border-pink-100 bg-cream rounded-2xl">
                            <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 text-2xl text-red-400 rounded-full bg-red-50 animate-pulse">⏳</div>
                            <h4 class="mb-1 text-lg font-bold text-red-500">Menunggu Pembayaran</h4>
                            <p class="mb-6 text-xs text-gray-500">Silakan transfer dan upload bukti di bawah:</p>

                            <div class="relative flex items-center justify-between p-5 mb-6 overflow-hidden text-left bg-white border border-gray-200 shadow-sm rounded-xl">
                                <div class="absolute top-0 left-0 w-1 h-full bg-blue-600"></div>
                                <div>
                                    <p class="mb-1 text-[10px] font-bold tracking-wider text-gray-400 uppercase">Bank Transfer</p>
                                    <p class="text-xl font-bold tracking-tight text-primary">539-070-5745</p>
                                    <p class="text-sm font-medium text-gray-500">A.n Septia Isdiani</p>
                                </div>
                                <img src="https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg" alt="BCA" class="w-auto h-8">
                            </div>

                            <form action="{{ route('payment.upload', $order->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                @csrf
                                <div class="text-left">
                                    <label class="block mb-2 ml-1 text-xs font-bold text-primary">Upload Bukti Transfer</label>
                                    <input type="file" name="payment_proof" required class="w-full p-1 text-xs text-gray-500 bg-white border border-pink-100 rounded-lg cursor-pointer file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-secondary file:text-white hover:file:bg-pink-400">
                                </div>
                                <button type="submit" class="w-full py-3 font-bold text-white transition transform shadow-lg bg-secondary rounded-xl hover:bg-pink-400 shadow-pink-100 hover:-translate-y-1">
                                    Kirim Bukti Bayar 🚀
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

            </div>

            <div class="flex justify-between px-4 mt-6 text-xs text-gray-400">
                <span>Tgl Order: {{ $order->created_at->format('d M Y') }}</span>
                <span>Tgl Ambil: {{ $order->pickup_date ? \Carbon\Carbon::parse($order->pickup_date)->format('d M Y') : '-' }}</span>
            </div>

        </div>
    </main>

</body>
</html>
