<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run():void
    {
        DB::table('products')->truncate();
        // Data sesuai screenshot Katalog Produk
        $products = [
            [
                'name' => 'Strawberry Cream Cake',
                'description' => 'Cake nikmat perpaduan rasa stroberi yang seger buat mood harimu makin seger.',
                'price' => 195000,
                'category' => 'regular',
                'image' => 'products/strawberry-cake.jpg', // Nanti kita siapkan gambarnya
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kue Ulang Tahun',
                'description' => 'Kue ulang tahun cocok untuk merayakan momen spesialmu dengan keluarga.',
                'price' => 235000,
                'category' => 'regular',
                'image' => 'products/birthday-cake.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Cream Cake',
                'description' => 'Cream cake lumer yang melimpah dengan bolu yang lembut dan lezat.',
                'price' => 250000,
                'category' => 'regular',
                'image' => 'products/cream-cake.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Custom Cake Basic', // Nama Produk
                'description' => 'Base cake untuk pesanan custom.',
                'price' => 150000,

                // Pastikan Anda punya file 'custom-sample.jpg' di folder:
                // storage/app/public/products/
                'image' => 'products/custom-sample.jpg',

                'category' => 'Custom',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('products')->insert($products);
    }
}