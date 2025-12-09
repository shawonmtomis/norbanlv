<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessoriesName extends Model
{
    use HasFactory;

    protected $fillable = [
        'accessories_item_id',
        'name',
        'description',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function accessoriesItem()
    {
        return $this->belongsTo(\App\Models\Accessories\AccessoriesItem::class);
    }
}
