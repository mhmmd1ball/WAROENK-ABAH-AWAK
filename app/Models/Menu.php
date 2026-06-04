<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menus';

    protected $fillable = [
        'name',
        'price',
        'image',
        'category',
        'description',
        'is_available',
    ];

    /**
     * Relasi ke OrderItem
     * Digunakan untuk menarik data statistik menu terlaris
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
