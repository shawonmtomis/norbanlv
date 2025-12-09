<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class Bank extends Model
{
    use SoftDeletes;

    protected $table = 'banks';
    
    protected $fillable = [
        'bank_code',
        'name',
        'bank_type',
        'swift_code',
        'branch_name',
        'branch_code',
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
        'account_types',
        'routing_number',
        'bank_details',
        'total_accounts',
        'total_balance',
        'average_transaction_value',
        'logo',
        'documents',
        'status',
        'notes',
        'internal_notes',
    ];

    protected $casts = [
        'account_types' => 'array',
        'documents' => 'array',
        'total_balance' => 'decimal:2',
        'average_transaction_value' => 'decimal:2',
        'deleted_at' => 'datetime',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    // Boot method to generate bank code
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($bank) {
            if (empty($bank->bank_code)) {
                $bank->bank_code = self::generateBankCode($bank->bank_type);
            }
        });
    }

    /**
     * Generate unique bank code based on type
     */
    public static function generateBankCode($type)
    {
        $prefix = match($type) {
            'Commercial' => 'COM',
            'Islamic' => 'ISL',
            'Government' => 'GOV',
            'Private' => 'PRV',
            'Foreign' => 'FRN',
            'Development' => 'DEV',
            default => 'BNK'
        };

        $year = date('Y');
        $lastBank = self::where('bank_code', 'like', $prefix . $year . '%')
                       ->orderBy('bank_code', 'desc')
                       ->first();

        if ($lastBank) {
            $lastNumber = intval(substr($lastBank->bank_code, -4));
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
        return $query->where('bank_type', $type);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByCountry($query, $country)
    {
        return $query->where('country', $country);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('bank_code', 'like', "%{$search}%")
              ->orWhere('swift_code', 'like', "%{$search}%")
              ->orWhere('branch_name', 'like', "%{$search}%")
              ->orWhere('contact_person', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('city', 'like', "%{$search}%");
        });
    }

    // Accessors
    public function getFormattedTotalBalanceAttribute()
    {
        return number_format($this->total_balance, 2);
    }

    public function getFormattedAverageTransactionAttribute()
    {
        return number_format($this->average_transaction_value, 2);
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'active' => 'success',
            'inactive' => 'secondary',
            'suspended' => 'warning',
            'closed' => 'danger',
            default => 'secondary'
        };
    }

    public function getBankTypeBadgeAttribute()
    {
        return match($this->bank_type) {
            'Commercial' => 'primary',
            'Islamic' => 'info',
            'Government' => 'success',
            'Private' => 'warning',
            'Foreign' => 'danger',
            'Development' => 'secondary',
            default => 'secondary'
        };
    }

    // Relationships
    public function accounts()
    {
        // This would be related to bank accounts in future
        // return $this->hasMany(BankAccount::class);
    }

    // Helper Methods
    public function incrementAccounts($balance = 0)
    {
        $this->increment('total_accounts');
        if ($balance > 0) {
            $this->increment('total_balance', $balance);
        }
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isSuspended()
    {
        return $this->status === 'suspended';
    }

    // Static Methods for Statistics
    public static function getStatistics()
    {
        return [
            'total' => self::count(),
            'active' => self::active()->count(),
            'commercial' => self::byType('Commercial')->count(),
            'islamic' => self::byType('Islamic')->count(),
            'government' => self::byType('Government')->count(),
            'private' => self::byType('Private')->count(),
            'foreign' => self::byType('Foreign')->count(),
            'development' => self::byType('Development')->count(),
            'total_balance' => self::sum('total_balance'),
            'total_accounts' => self::sum('total_accounts'),
        ];
    }

    public static function getTypeWiseStatistics()
    {
        return self::selectRaw('
            bank_type,
            COUNT(*) as count,
            SUM(total_accounts) as total_accounts,
            SUM(total_balance) as total_balance,
            AVG(average_transaction_value) as avg_transaction_value
        ')
        ->groupBy('bank_type')
        ->get();
    }
}

