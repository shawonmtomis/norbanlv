<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class Supplier extends Model
{
    use SoftDeletes;

    protected $table = 'suppliers';
    
    protected $fillable = [
        'supplier_code',
        'name',
        'supplier_type',
        'category',
        'contact_person',
        'phone',
        'mobile',
        'email',
        'website',
        'address',
        'city',
        'state',
        'country',
        'postal_code',
        'tax_number',
        'vat_number',
        'trade_license',
        'bank_details',
        'rating',
        'total_orders',
        'total_value',
        'average_lead_time',
        'logo',
        'documents',
        'status',
        'notes',
        'internal_notes',
    ];

    protected $casts = [
        'documents' => 'array',
        'rating' => 'decimal:2',
        'total_value' => 'decimal:2',
        'average_lead_time' => 'decimal:2',
        'deleted_at' => 'datetime',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    // Boot method to generate supplier code
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($supplier) {
            if (empty($supplier->supplier_code)) {
                $supplier->supplier_code = self::generateSupplierCode($supplier->supplier_type);
            }
        });
    }

    /**
     * Generate unique supplier code based on type
     */
    public static function generateSupplierCode($type)
    {
        $prefix = match($type) {
            'Knit' => 'KNT',
            'Woven' => 'WVN',
            'Accessories' => 'ACC',
            default => 'SUP'
        };

        $year = date('Y');
        $lastSupplier = self::where('supplier_code', 'like', $prefix . $year . '%')
                           ->orderBy('supplier_code', 'desc')
                           ->first();

        if ($lastSupplier) {
            $lastNumber = intval(substr($lastSupplier->supplier_code, -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return $prefix . $year . $newNumber;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('supplier_type', $type);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeHighRated($query, $minRating = 4.0)
    {
        return $query->where('rating', '>=', $minRating);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('supplier_code', 'like', "%{$search}%")
              ->orWhere('contact_person', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('city', 'like', "%{$search}%");
        });
    }

    // Accessors
    public function getFormattedRatingAttribute()
    {
        return number_format($this->rating, 1) . '/5.0';
    }

    public function getFormattedTotalValueAttribute()
    {
        return number_format($this->total_value, 2);
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'active' => 'success',
            'inactive' => 'secondary',
            'pending' => 'warning',
            'blacklisted' => 'danger',
            default => 'secondary'
        };
    }

    public function getSupplierTypeBadgeAttribute()
    {
        return match($this->supplier_type) {
            'Knit' => 'primary',
            'Woven' => 'info',
            'Accessories' => 'success',
            default => 'secondary'
        };
    }

    // Relationships
    public function orders()
    {
        // This would be related to purchase orders in future
        // return $this->hasMany(PurchaseOrder::class);
    }

    public function items()
    {
        // This would be related to supplied items in future
        // return $this->belongsToMany(Item::class, 'supplier_items');
    }

    // Helper Methods
    public function updateRating($newRating)
    {
        $this->rating = $newRating;
        $this->save();
    }

    public function incrementOrders($orderValue = 0)
    {
        $this->increment('total_orders');
        if ($orderValue > 0) {
            $this->increment('total_value', $orderValue);
        }
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isBlacklisted()
    {
        return $this->status === 'blacklisted';
    }

    // Static Methods for Statistics
    public static function getStatistics()
    {
        return [
            'total' => self::count(),
            'active' => self::active()->count(),
            'knit' => self::byType('Knit')->count(),
            'woven' => self::byType('Woven')->count(),
            'accessories' => self::byType('Accessories')->count(),
            'high_rated' => self::highRated()->count(),
            'total_value' => self::sum('total_value'),
            'average_rating' => self::avg('rating'),
        ];
    }

    public static function getTypeWiseStatistics()
    {
        return self::selectRaw('
            supplier_type,
            COUNT(*) as count,
            SUM(total_orders) as total_qty,
            SUM(total_value) as total_value,
            AVG(rating) as avg_rating
        ')
        ->groupBy('supplier_type')
        ->get();
    }
}