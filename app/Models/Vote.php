<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vote extends Model
{
    protected $fillable = [
        'username',
        'site_id',
        'voted_on',
        'ip_address',
        'claimed',
    ];

    protected $casts = [
        'claimed' => 'boolean',
        'voted_on' => 'integer',
    ];

    public $timestamps = false;

    /**
     * Get the vote site that this vote belongs to
     */
    public function voteSite(): BelongsTo
    {
        return $this->belongsTo(VoteSite::class, 'site_id');
    }

    /**
     * Scope to get unclaimed votes for a username
     */
    public function scopeUnclaimed($query, string $username)
    {
        return $query->where('username', $username)
                     ->where('claimed', false);
    }

    /**
     * Scope to get recent votes
     */
    public function scopeRecent($query, int $limit = 10)
    {
        return $query->orderBy('voted_on', 'desc')
                     ->limit($limit);
    }
}
