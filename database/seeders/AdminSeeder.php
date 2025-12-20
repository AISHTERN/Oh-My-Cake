<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Owner Oh My Cake',
            'email' => 'admin@ohmycake.com', // Email login admin
            'password' => Hash::make('password123'), // Password admin
            'role' => 'admin', // PENTING: Role harus admin
            'phone' => '081234567890',
            'address' => 'Kantor Pusat Oh My Cake'
        ]);
    }
}
