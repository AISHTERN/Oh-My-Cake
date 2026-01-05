<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // INI BAGIAN PENTINGNYA
    // Kita harus daftarkan 'pickup_date' disini agar boleh diisi
    protected $fillable = [
        'user_id',
        'total_price',
        'status',
        'payment_status',
        'snap_token',
        'note',
        'pickup_date', // <--- PASTIIN INI ADA
        'payment_proof',
        'delivery_method',  // <--- Tambah ini
        'delivery_address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}