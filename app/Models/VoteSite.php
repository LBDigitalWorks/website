<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VoteSite extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'enabled',
        'secret',
        'cooldown_hours',
        'notes',
    ];

    protected $casts = [
        'enabled' => 'boolean',
        'cooldown_hours' => 'integer',
    ];

    /**
     * Get all votes for this site
     */
    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class, 'site_id');
    }

    /**
     * Scope to get only enabled sites
     */
    public function scopeEnabled($query)
    {
        return $query->where('enabled', true);
    }

    /**
     * Check if a user can vote on this site (cooldown check)
     */
    public function canVote(string $username): bool
    {
        $lastVote = $this->votes()
            ->where('username', $username)
            ->orderBy('voted_on', 'desc')
            ->first();

        if (!$lastVote) {
            return true;
        }

        $cooldownSeconds = $this->cooldown_hours * 3600;
        return (time() - $lastVote->voted_on) >= $cooldownSeconds;
    }
}
