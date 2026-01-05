<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Kosongkan tabel dulu agar tidak duplikat
        DB::table('products')->truncate();

        $products = [
            [
                'name' => 'Strawberry Cream Cake',
                'description' => 'Cake nikmat perpaduan rasa stroberi yang segar buat mood harimu makin segar.',
                'price' => 195000,
                'category' => 'regular',
                // Pastikan file ini ada di: public/products/strawberry-cake.jpg
                'image' => 'products/strawberry-cake.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kue Ulang Tahun',
                'description' => 'Kue ulang tahun cocok untuk merayakan momen spesialmu dengan keluarga.',
                'price' => 235000,
                'category' => 'regular',
                // Pastikan file ini ada di: public/products/birthday-cake.jpg
                'image' => 'products/birthday-cake.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Cream Cake',
                'description' => 'Cream cake lumer yang melimpah dengan bolu yang lembut dan lezat.',
                'price' => 250000,
                'category' => 'regular',
                // Pastikan file ini ada di: public/products/cream-cake.jpg
                'image' => 'products/cream-cake.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Custom Cake Basic',
                'description' => 'Base cake untuk pesanan custom.',
                'price' => 150000,
                'category' => 'Custom',
                // Pastikan file ini ada di: public/products/custom-sample.jpg
                'image' => 'products/custom-sample.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('products')->insert($products);
    }
}
