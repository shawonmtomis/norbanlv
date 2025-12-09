<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class RequisitionPivot extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $fillable = ['name', 'user_id', 'filters', 'rows', 'totals', 'supplier_headers', 'finalized_at', 'status', 'approved_by', 'approved_at', 'approved_comment', 'parent_id'];

    protected $casts = [
        'filters' => 'array',
        'rows' => 'array',
        'supplier_headers' => 'array',
        'totals' => 'array',
        'finalized_at' => 'datetime',
        'approved_at' => 'datetime',
        'status' => 'string',
        'parent_id' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
