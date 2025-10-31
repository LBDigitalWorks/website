<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayoutRecipient extends Model
{
    protected $fillable = [
        'name',
        'email',
        'percentage',
        'stripe_account_id',
        'active',
        'notes',
    ];

    protected $casts = [
        'percentage' => 'decimal:2',
        'active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Scope to get only active recipients
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Get all active recipients with valid percentages
     */
    public static function getActiveRecipients()
    {
        return self::active()->get();
    }

    /**
     * Validate that total percentages equal 100%
     */
    public static function validateTotalPercentage()
    {
        $total = self::active()->sum('percentage');
        return abs($total - 100.00) < 0.01; // Allow small floating point differences
    }

    /**
     * Calculate the payout amount for this recipient
     */
    public function calculatePayout(int $totalCents): int
    {
        return (int) round(($totalCents * $this->percentage) / 100);
    }

    /**
     * Get payouts associated with this recipient
     */
    public function orderPayouts()
    {
        return $this->hasMany(OrderPayout::class);
    }
}
