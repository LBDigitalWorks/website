<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Highscore extends Model
{
    protected $fillable = [
        'username',
        'mode',
        'total_xp',
        'total_level',
        'combat_level',
        'attack_xp',
        'defence_xp',
        'strength_xp',
        'hitpoints_xp',
        'ranged_xp',
        'prayer_xp',
        'magic_xp',
        'cooking_xp',
        'woodcutting_xp',
        'fletching_xp',
        'fishing_xp',
        'firemaking_xp',
        'crafting_xp',
        'smithing_xp',
        'mining_xp',
        'herblore_xp',
        'agility_xp',
        'thieving_xp',
        'slayer_xp',
        'farming_xp',
        'runecraft_xp',
        'hunter_xp',
        'construction_xp',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Calculate level from experience
     */
    public static function xpToLevel($xp)
    {
        $points = 0;
        $output = 0;

        for ($lvl = 1; $lvl <= 99; $lvl++) {
            $points += floor($lvl + 300 * pow(2, $lvl / 7.0));
            $output = floor($points / 4);
            if ($output >= $xp) {
                return $lvl;
            }
        }
        return 99;
    }

    /**
     * Get level for a specific skill
     */
    public function getSkillLevel($skill)
    {
        $xpField = $skill . '_xp';
        return self::xpToLevel($this->$xpField);
    }
}
