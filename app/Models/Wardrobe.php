<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wardrobe extends Model
{
    protected $table = 'wardrobe';
    protected $primaryKey = 'wardrobe_id';
    public $timestamps = false;

    protected $fillable = ['user_id', 'item_id'];

    // Relasi: satu favorit menunjuk ke satu item
    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id', 'item_id');
    }
}