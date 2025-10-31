<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderPayout extends Model
{
    protected $fillable = [
        'order_id',
        'payout_recipient_id',
        'amount_cents',
        'percentage_used',
        'stripe_transfer_id',
        'status',
        'error_message',
        'transferred_at',
    ];

    protected $casts = [
        'amount_cents' => 'integer',
        'percentage_used' => 'decimal:2',
        'transferred_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the order associated with this payout
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the recipient for this payout
     */
    public function recipient()
    {
        return $this->belongsTo(PayoutRecipient::class, 'payout_recipient_id');
    }

    /**
     * Scope to filter by status
     */
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope to get pending payouts
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope to get completed payouts
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Mark payout as completed
     */
    public function markCompleted(string $transferId)
    {
        $this->update([
            'status' => 'completed',
            'stripe_transfer_id' => $transferId,
            'transferred_at' => now(),
        ]);
    }

    /**
     * Mark payout as failed
     */
    public function markFailed(string $errorMessage)
    {
        $this->update([
            'status' => 'failed',
            'error_message' => $errorMessage,
        ]);
    }

    /**
     * Get amount in dollars
     */
    public function getAmountAttribute(): float
    {
        return $this->amount_cents / 100;
    }
}
