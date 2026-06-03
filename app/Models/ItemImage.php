<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemImage extends Model
{
    protected $table = 'item_images';
    protected $primaryKey = 'image_id';
    public $timestamps = false;

    protected $fillable = ['item_id', 'image_url', 'is_primary'];

    // Relasi: gambar ini milik satu item
    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id', 'item_id');
    }
}