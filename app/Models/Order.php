<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'order_id';
    public $timestamps = false;

    protected $fillable = [
        'buyer_id', 'order_type', 'total_amount', 'shipping_fee', 'service_fee',
        'payment_method', 'payment_channel', 'payment_code', 'payment_status',
        'order_status', 'shipping_status', 'shipping_address', 'points_earned',
    ];

    // Relasi: satu order punya banyak item
    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'order_id');
    }

    // Relasi: satu order dimiliki oleh satu pembeli
    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id', 'user_id');
    }
}