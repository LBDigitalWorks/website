<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServerStatus extends Model
{
    protected $table = 'server_status';

    protected $fillable = [
        'online_count',
        'last_updated',
    ];

    protected $casts = [
        'last_updated' => 'datetime',
    ];

    /**
     * Get the current online count
     */
    public static function getOnlineCount(): int
    {
        $status = self::first();
        return $status ? $status->online_count : 0;
    }

    /**
     * Update the online count
     */
    public static function updateOnlineCount(int $count): void
    {
        self::updateOrCreate(
            ['id' => 1],
            [
                'online_count' => $count,
                'last_updated' => now(),
            ]
        );
    }
}
