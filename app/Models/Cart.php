<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $table = 'cart';
    protected $primaryKey = 'cart_id';
    public $timestamps = false;

    protected $fillable = ['user_id', 'item_id', 'quantity'];

    // Relasi: satu baris keranjang menunjuk ke satu item
    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id', 'item_id');
    }
}