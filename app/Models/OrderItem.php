<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $table = 'order_items';
    protected $primaryKey = 'order_item_id';
    public $timestamps = false;

    protected $fillable = ['order_id', 'item_id', 'quantity', 'unit_price'];

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id', 'item_id');
    }
}