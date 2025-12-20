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
        // 1. Validasi Semua Data (Termasuk Step 2 & 3)
        $request->validate([
            // Step 1
            'quantity' => 'required|integer|min:1',
            'flavor' => 'required|string',
            'shape' => 'required|string',
            'size' => 'required|string',
            'cake_text' => 'nullable|string|max:50',
            'reference_image' => 'nullable|image|max:2048',

            // Step 2 (Baru)
            'pickup_date' => 'required|date|after:today',
            'delivery_method' => 'required|in:pickup,ojek',
            'delivery_address' => 'nullable|required_if:delivery_method,ojek|string',

            // Step 3 (Baru)
            'contact_name' => 'required|string',
            'contact_phone' => 'required|string',
        ]);

        // Upload Gambar
        $imagePath = null;
        if ($request->hasFile('reference_image')) {
            $imagePath = $request->file('reference_image')->store('custom_orders', 'public');
        }

        // 2. Simpan Order dengan Data Baru
        $order = Order::create([
            'user_id' => Auth::id(),
            'pickup_date' => $request->pickup_date,
            'total_price' => 150000 * $request->quantity, // Harga Estimasi
            'status' => 'pending',
            'payment_status' => 'waiting',
            'delivery_method' => $request->delivery_method,  // Simpan Metode
            'delivery_address' => $request->delivery_address, // Simpan Alamat
            'contact_phone' => $request->contact_phone,       // Simpan No HP
        ]);

        // 3. Simpan Item
        OrderItem::create([
            'order_id' => $order->id,
            'custom_flavor' => $request->flavor,
            'custom_shape' => $request->shape,
            'custom_size' => $request->size,
            'custom_text' => $request->cake_text,
            'reference_image' => $imagePath,
            'quantity' => $request->quantity,
            'price' => 150000,
        ]);

        return redirect()->route('orders.show', $order->id)->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');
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
