<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'type',
        'value',
        'max_uses',
        'times_used',
        'minimum_purchase',
        'valid_from',
        'valid_until',
        'active',
        'description',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'minimum_purchase' => 'decimal:2',
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'active' => 'boolean',
    ];

    /**
     * Get orders that used this coupon
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Check if coupon is valid
     */
    public function isValid(): bool
    {
        // Check if active
        if (!$this->active) {
            return false;
        }

        // Check if within valid date range
        $now = now();
        if ($this->valid_from && $now->isBefore($this->valid_from)) {
            return false;
        }
        if ($this->valid_until && $now->isAfter($this->valid_until)) {
            return false;
        }

        // Check if max uses reached
        if ($this->max_uses && $this->times_used >= $this->max_uses) {
            return false;
        }

        return true;
    }

    /**
     * Check if coupon can be applied to a cart total
     */
    public function canApplyToAmount(float $amount): bool
    {
        if (!$this->isValid()) {
            return false;
        }

        // Check minimum purchase requirement
        if ($this->minimum_purchase && $amount < $this->minimum_purchase) {
            return false;
        }

        return true;
    }

    /**
     * Calculate discount amount in dollars
     */
    public function calculateDiscount(float $subtotal): float
    {
        if ($this->type === 'percentage') {
            return round($subtotal * ($this->value / 100), 2);
        }

        // Fixed amount discount
        return min($this->value, $subtotal); // Can't discount more than subtotal
    }

    /**
     * Calculate discount amount in cents
     */
    public function calculateDiscountCents(int $subtotalCents): int
    {
        $subtotalDollars = $subtotalCents / 100;
        $discountDollars = $this->calculateDiscount($subtotalDollars);
        return (int) round($discountDollars * 100);
    }

    /**
     * Increment times_used counter
     */
    public function incrementUsage(): void
    {
        $this->increment('times_used');
    }

    /**
     * Scope to get active coupons
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope to get currently valid coupons
     */
    public function scopeCurrentlyValid($query)
    {
        $now = now();
        return $query->where('active', true)
            ->where(function ($q) use ($now) {
                $q->whereNull('valid_from')
                    ->orWhere('valid_from', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('valid_until')
                    ->orWhere('valid_until', '>=', $now);
            });
    }
}
