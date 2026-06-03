<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $table = 'items';
    protected $primaryKey = 'item_id';
    public $timestamps = false;

    protected $fillable = [
        'seller_id', 'item_name', 'category', 'size', 'condition_level',
        'brand', 'description', 'price', 'rent_price_per_day', 'type', 'status',
    ];

    // Relasi: satu item dimiliki oleh satu user (penjual)
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id', 'user_id');
    }

    // Relasi: satu item punya banyak gambar
    public function images()
    {
        return $this->hasMany(ItemImage::class, 'item_id', 'item_id');
    }

    // Relasi: satu item punya banyak ulasan
    public function reviews()
    {
        return $this->hasMany(Review::class, 'item_id', 'item_id');
    }

    // Ambil URL gambar utama (atau placeholder kalau belum ada gambar)
    public function getImageAttribute()
    {
        $img = $this->images()->orderByDesc('is_primary')->first();
        return $img ? $img->image_url : 'assets/img/placeholder.svg';
    }
}