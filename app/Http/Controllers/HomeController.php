<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 3 produk regular terbaru untuk "Produk Unggulan"
        $products = Product::where('category', 'regular')->take(3)->get();

        return view('welcome', compact('products'));
    }
}
