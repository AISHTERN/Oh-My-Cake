<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // DAFTAR KOLOM YANG BOLEH DIISI OTOMATIS
    protected $fillable = [
        'user_id',
        'pickup_date',
        'total_price',
        'status',          // pending, processed, completed
        'payment_status',  // waiting, paid, verified
        'payment_proof',   // Bukti transfer
        'delivery_method', // pickup atau ojek
        'delivery_address',
        'contact_phone'
    ];

    // Relasi ke User (Pemesan)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Item Pesanan
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
