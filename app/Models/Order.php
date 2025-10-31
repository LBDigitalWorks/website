<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'ign',
        'items_json',
        'total_cents',
        'coupon_id',
        'discount_cents',
        'subtotal_cents',
        'status',
        'stripe_session_id',
        'stripe_payment_intent',
        'stripe_customer_id',
        'delivered',
        'delivered_at',
    ];

    protected $casts = [
        'total_cents' => 'integer',
        'discount_cents' => 'integer',
        'subtotal_cents' => 'integer',
        'delivered' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    /**
     * Get items as array
     */
    public function getItemsAttribute(): array
    {
        return json_decode($this->items_json, true) ?? [];
    }

    /**
     * Set items from array
     */
    public function setItemsAttribute(array $items): void
    {
        $this->items_json = json_encode($items);
    }

    /**
     * Get total in dollars
     */
    public function getTotalAttribute(): float
    {
        return $this->total_cents / 100;
    }

    /**
     * Scope to filter by status
     */
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope to get recent orders
     */
    public function scopeRecent($query, int $limit = 10)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }

    /**
     * Get the user that owns the order
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the coupon used for this order
     */
    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    /**
     * Get the payouts associated with this order
     */
    public function payouts()
    {
        return $this->hasMany(OrderPayout::class);
    }
}
