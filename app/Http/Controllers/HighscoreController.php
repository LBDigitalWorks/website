<?php

namespace App\Http\Controllers;

use App\Models\Highscore;
use Illuminate\Http\Request;

class HighscoreController extends Controller
{
    public function index(Request $request)
    {
        $mode = $request->get('mode', 'all');
        $skill = $request->get('skill', 'overall');

        $skills = [
            'overall' => 'Overall',
            'attack' => 'Attack',
            'defence' => 'Defence',
            'strength' => 'Strength',
            'hitpoints' => 'Hitpoints',
            'ranged' => 'Ranged',
            'prayer' => 'Prayer',
            'magic' => 'Magic',
            'cooking' => 'Cooking',
            'woodcutting' => 'Woodcutting',
            'fletching' => 'Fletching',
            'fishing' => 'Fishing',
            'firemaking' => 'Firemaking',
            'crafting' => 'Crafting',
            'smithing' => 'Smithing',
            'mining' => 'Mining',
            'herblore' => 'Herblore',
            'agility' => 'Agility',
            'thieving' => 'Thieving',
            'slayer' => 'Slayer',
            'farming' => 'Farming',
            'runecraft' => 'Runecraft',
            'hunter' => 'Hunter',
            'construction' => 'Construction',
        ];

        $query = Highscore::query();

        // Filter by mode
        if ($mode !== 'all') {
            $query->where('mode', $mode);
        }

        // Order by skill
        if ($skill === 'overall') {
            $query->orderBy('total_xp', 'desc');
        } else {
            $xpField = $skill . '_xp';
            $query->orderBy($xpField, 'desc');
        }

        $highscores = $query->limit(100)->get();

        return view('highscores', compact('highscores', 'skills', 'mode', 'skill'));
    }
}
