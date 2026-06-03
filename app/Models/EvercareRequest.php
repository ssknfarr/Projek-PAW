<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvercareRequest extends Model
{
    protected $table = 'evercare_requests';
    protected $primaryKey = 'care_id';
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'item_count', 'item_type', 'pickup_address',
        'scheduled_pickup', 'status', 'points_awarded',
    ];
}