<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $table = 'addresses';
    protected $primaryKey = 'address_id';
    public $timestamps = false;

    protected $fillable = ['user_id', 'label', 'recipient', 'phone', 'full_address', 'city', 'is_primary'];
}