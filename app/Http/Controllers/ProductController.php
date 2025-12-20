<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // Ambil Kategori dari filter URL (jika ada)
        $filter = $request->query('filter');

        // Logika Filter
        if ($filter == 'Custom') {
            // Jika klik 'Custom', hanya tampilkan banner custom nanti di view
            $products = [];
        } elseif ($filter == 'Biasa') {
            $products = Product::where('category', 'regular')->get();
        } else {
            // Default: Tampilkan Semua (Regular)
            $products = Product::where('category', 'regular')->get();
        }

        return view('products.index', compact('products', 'filter'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    public function store(Request $request)
{
    // 1. Validasi Input
    $request->validate([
        'name' => 'required',
        'price' => 'required|numeric',
        'description' => 'nullable',
        'category' => 'required',
        'image' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
    ]);

    // 2. Siapkan Data untuk disimpan
    $data = $request->all();

    // 3. Proses Upload Gambar
    if ($request->hasFile('image')) {
        // Simpan gambar ke folder: storage/app/public/products
        // Hasilnya nanti berupa string: "products/namafileacak.jpg"
        $path = $request->file('image')->store('products', 'public');

        // Masukkan path tersebut ke array data
        $data['image'] = $path;
    }

    // 4. Simpan ke Database
    Product::create($data);

    // 5. Kembalikan ke halaman index
    return redirect()->route('products.index')->with('success', 'Produk berhasil disimpan dengan gambar!');
}
}
