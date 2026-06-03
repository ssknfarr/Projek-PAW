<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    protected $table = 'rentals';
    protected $primaryKey = 'rental_id';
    public $timestamps = false;

    protected $fillable = [
        'order_id', 'item_id', 'renter_id', 'start_date',
        'end_date', 'days', 'total_price', 'status',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id', 'item_id');
    }
}