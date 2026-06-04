<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    // Tambahan masal assignment yang sudah kamu buat sebelumnya
    protected $fillable = [
        'order_id',
        'menu_id',
        'quantity',
        'unit_price',
    ];

    // 🛠️ LETAKKAN CODINGAN RELASI KAMU DI SINI
    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }
}
