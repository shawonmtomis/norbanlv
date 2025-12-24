<?php

namespace App\Models\StylingDetails;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FabricType extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'is_active'];
}
