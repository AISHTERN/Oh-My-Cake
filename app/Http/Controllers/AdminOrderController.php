<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;

class AdminOrderController extends Controller
{
    // ==========================================
    // 1. FUNGSI DASHBOARD (Statistik)
    // ==========================================
    public function dashboard()
    {
        // Data Statistik Dashboard
        $totalOrders = Order::count();
        $totalRevenue = Order::where('payment_status', 'verified')->sum('total_price');
        $totalProducts = Product::count();
        $pendingVerification = Order::where('payment_status', 'paid')->count();

        $recentOrders = Order::with('user')->latest()->take(3)->get();
        $lowStock = Product::where('stock', '<', 5)->count();

        return view('admin.dashboard', compact(
            'totalOrders', 'totalRevenue', 'totalProducts',
            'pendingVerification', 'recentOrders', 'lowStock'
        ));
    }

    // ==========================================
    // 2. FUNGSI DAFTAR PESANAN (Tabel)
    // ==========================================
    public function index(Request $request)
    {
        $query = Order::with('user')->latest();

        // Filter Status
        if ($request->has('status') && $request->status != 'semua') {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    // ==========================================
    // 3. DETAIL PESANAN
    // ==========================================
    public function show($id)
    {
        $order = Order::with(['user', 'items.product'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    // ==========================================
    // 4. UPDATE STATUS / VERIFIKASI
    // ==========================================
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        if ($request->has('verify_payment')) {
            $order->update([
                'payment_status' => 'verified',
                'status' => 'processed'
            ]);
            return back()->with('success', 'Pembayaran diverifikasi.');
        }

        if ($request->has('status')) {
            $order->update(['status' => $request->status]);
            return back()->with('success', 'Status pesanan diperbarui.');
        }

        return back();
    }

    // CETAK INVOICE RESMI
    public function generateInvoice($id)
    {
        $order = Order::with(['user', 'items.product'])->findOrFail($id);
        return view('admin.orders.invoice', compact('order'));
    }

// FITUR EXPORT CSV (VERSI RAPI UNTUK EXCEL INDONESIA)
    public function exportCsv()
    {
        $fileName = 'laporan_pesanan_' . date('Y-m-d_H-i') . '.csv';

        $orders = Order::with(['user', 'items'])->latest()->get();

        $headers = array(
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('Order ID', 'Nama Pelanggan', 'Tanggal Order', 'Tipe Kue', 'Status Pesanan', 'Status Pembayaran', 'Total Harga', 'Metode Kirim', 'Alamat/Kontak');

        $callback = function() use($orders, $columns) {
            $file = fopen('php://output', 'w');

            // 1. TAMBAHKAN BOM (Agar karakter terbaca benar di Excel)
            fputs($file, "\xEF\xBB\xBF");

            // 2. GUNAKAN TITIK KOMA (;) SEBAGAI PEMISAH
            fputcsv($file, $columns, ';');

            foreach ($orders as $order) {
                $firstItem = $order->items->first();
                $type = ($firstItem && $firstItem->product_id) ? 'Kue Biasa' : 'Custom Cake';

                // Bersihkan baris baru (\n) di alamat agar tidak merusak format CSV
                $alamatBersih = str_replace(["\r", "\n"], " ", $order->delivery_address);

                $row['Order ID']  = $order->id;
                $row['Nama']      = $order->user->name;
                $row['Tanggal']   = $order->created_at->format('Y-m-d H:i');
                $row['Tipe']      = $type;
                $row['Status']    = $order->status;
                $row['Pembayaran']= $order->payment_status;
                $row['Total']     = $order->total_price;
                $row['Metode']    = $order->delivery_method;
                $row['Alamat']    = $order->delivery_method == 'ojek' ? $alamatBersih : 'Ambil di Toko';

                // Gunakan ';' di sini juga
                fputcsv($file, array(
                    $row['Order ID'],
                    $row['Nama'],
                    $row['Tanggal'],
                    $row['Tipe'],
                    $row['Status'],
                    $row['Pembayaran'],
                    $row['Total'],
                    $row['Metode'],
                    $row['Alamat']
                ), ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ... method exportCsv yang sudah ada ...

    // FITUR EXPORT PDF
    public function exportPdf()
    {
        // Ambil data
        $orders = Order::with(['user', 'items'])->latest()->get();

        // Load view khusus PDF (nanti kita buat)
        $pdf = Pdf::loadView('admin.orders.pdf_report', compact('orders'));

        // Set ukuran kertas (A4 Landscape agar muat tabel lebar)
        $pdf->setPaper('a4', 'landscape');

        // Download file
        return $pdf->download('laporan_pesanan_' . date('Y-m-d') . '.pdf');
    }
    // HAPUS PESANAN
    public function destroy($id)
    {
        $order = Order::findOrFail($id);

        // Hapus pesanan (Item di dalamnya otomatis terhapus jika settingan database cascade on delete)
        $order->delete();

        return back()->with('success', 'Pesanan berhasil dihapus!');
    }
}
