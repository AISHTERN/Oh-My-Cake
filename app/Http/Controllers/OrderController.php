<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // 1. Tampilkan Halaman Form Custom
    public function customForm()
    {
        $customProduct = Product::where('category', 'custom_base')->first();
        return view('orders.custom', compact('customProduct'));
    }

    // 2. Simpan Pesanan Custom
    public function storeCustom(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'quantity' => 'required|numeric|min:1',
            'shape' => 'required',
            'size' => 'required',
            'flavor' => 'required',
            'price' => 'required|numeric',
            'pickup_date' => 'required|date',
            'message' => 'nullable|string',
            'image' => 'nullable|image|max:2048', // Validasi Gambar
        ]);

        // 2. Upload Gambar Dulu (Jika Ada)
        $imagePath = null;
        if ($request->hasFile('image')) {
            // Simpan ke folder: storage/app/public/custom-images
            $imagePath = $request->file('image')->store('custom-images', 'public');
        }

        // 3. Buat Nota Pesanan (Order)
        $order = Order::create([
            'user_id' => auth()->id(),
            'total_price' => $request->price * $request->quantity,
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'pickup_date' => $request->pickup_date,
            // Data detail custom kita simpan di note juga sebagai cadangan
            'note' => "Custom Cake: {$request->shape}, {$request->size}, {$request->flavor}. Ucapan: {$request->message}",
            'delivery_method' => $request->delivery_method,
            'delivery_address' => $request->delivery_address,
        ]);

        // 4. Cari Produk "Custom Cake" (Untuk syarat database)
        // Kita cari produk yang namanya mengandung "Custom" atau ambil ID 1 sebagai fallback
        $product = Product::where('name', 'like', '%Custom%')->first();
        $productId = $product ? $product->id : 1;

        // 5. Buat Item Pesanan (OrderItem) -> DISINI GAMBAR DISIMPAN
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $productId,
            'quantity' => $request->quantity,
            'price' => $request->price, // Harga satuan
            'reference_image' => $imagePath, // <--- GAMBAR MASUK SINI
        ]);

        return redirect()->route('orders.show', $order->id)->with('success', 'Pesanan berhasil dibuat!');
    }

    // 3. Menampilkan Riwayat Pesanan
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
                        ->orderBy('created_at', 'desc')
                        ->get();
        return view('dashboard', compact('orders'));
    }

    // 4. Menampilkan Detail Pesanan
    public function show($id)
    {
        $order = Order::with('items')->where('user_id', Auth::id())->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    // 5. Upload Bukti Bayar
    public function uploadPayment(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|max:2048',
        ]);

        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        if ($request->hasFile('payment_proof')) {
            $path = $request->file('payment_proof')->store('payment_proofs', 'public');

            $order->update([
                'payment_proof' => $path,
                'payment_status' => 'paid',
                'status' => 'pending'
            ]);
        }

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil diupload!');
    }

    // PROSES BELI KUE BIASA (REGULAR)
    public function storeRegular(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'pickup_date' => 'required|date|after_or_equal:today',
            'delivery_method' => 'required|in:pickup,ojek',
            'delivery_address' => 'nullable|required_if:delivery_method,ojek',
            'contact_phone' => 'required',
        ]);

        // Ambil Data Produk untuk harga
        $product = Product::findOrFail($request->product_id);

        // Cek Stok (Opsional)
        if($product->stock < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        // 1. Buat Order Utama
        $order = Order::create([
            'user_id' => Auth::id(),
            'pickup_date' => $request->pickup_date,
            'total_price' => $product->price * $request->quantity, // Hitung total otomatis
            'status' => 'pending',
            'payment_status' => 'waiting',
            'delivery_method' => $request->delivery_method,
            'delivery_address' => $request->delivery_address,
            'contact_phone' => $request->contact_phone,
        ]);

        // 2. Buat Detail Item (PENTING: Masukkan product_id)
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id, // <--- Ini kuncinya agar tidak null
            'quantity' => $request->quantity,
            'price' => $product->price,
        ]);

        // Kurangi Stok (Opsional)
        $product->decrement('stock', $request->quantity);

       return redirect()->route('orders.show', $order->id)->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');
    }

    // Fungsi untuk Upload Bukti Bayar
    public function uploadPaymentProof(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:4096',
        ]);

        $order = Order::findOrFail($id);

        if ($request->hasFile('payment_proof')) {
            $imagePath = $request->file('payment_proof')->store('payments', 'public');
            $order->payment_proof = $imagePath;

            // --- BAGIAN INI DIUBAH ---
            // Jangan langsung 'paid', tapi 'pending_verification'
            $order->payment_status = 'pending_verification';
            // -------------------------

            $order->save();
        }

        return back()->with('success', 'Bukti pembayaran berhasil dikirim! Menunggu verifikasi admin.');
    }

}