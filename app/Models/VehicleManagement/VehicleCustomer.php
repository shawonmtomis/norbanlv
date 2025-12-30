<?php

namespace App\Models\VehicleManagement;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Vehicle Customer Model
 *
 * Represents customers or projects for vehicle rental billing.
 * Can be internal departments, external clients, or specific projects.
 */
class VehicleCustomer extends Model
{
    protected $fillable = [
        'name',
        'code',
        'type',
        'contact_person',
        'phone',
        'email',
        'address',
        'status',
        'billing_details',
        'notes',
    ];

    protected $casts = [
        'billing_details' => 'array',
    ];

    /**
     * Get all trips for this customer
     */
    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class, 'customer_id');
    }

    /**
     * Get all invoices for this customer
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(VehicleInvoice::class, 'customer_id');
    }

    /**
     * Get all payments from this customer
     */
    public function payments(): HasMany
    {
        return $this->hasMany(VehiclePayment::class, 'customer_id');
    }

    /**
     * Get specific rate cards for this customer
     */
    public function rateCards(): HasMany
    {
        return $this->hasMany(RateCard::class, 'applicable_id')
            ->where('applies_to', 'customer');
    }

    /**
     * Get outstanding invoices
     */
    public function outstandingInvoices()
    {
        return $this->invoices()->whereIn('status', ['sent', 'overdue']);
    }

    /**
     * Get total outstanding amount
     */
    public function getOutstandingAmountAttribute(): float
    {
        $totalInvoiced = $this->outstandingInvoices()->sum('total_amount');
        $totalPaid = $this->payments()
            ->whereIn('invoice_id', $this->outstandingInvoices()->pluck('id'))
            ->sum('amount');

        return $totalInvoiced - $totalPaid;
    }

    /**
     * Get monthly billing amount
     */
    public function getMonthlyBillingAttribute(): float
    {
        return $this->trips()
            ->whereMonth('trip_date', now()->month)
            ->whereYear('trip_date', now()->year)
            ->sum('total_amount') ?? 0;
    }

    /**
     * Scope for active customers
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for external customers
     */
    public function scopeExternal($query)
    {
        return $query->where('type', 'external');
    }

    /**
     * Scope for internal customers
     */
    public function scopeInternal($query)
    {
        return $query->where('type', 'internal');
    }
}