<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class VoteLeaderboardController extends Controller
{
    public function index()
    {
        // Get top 3 voters for today
        $dailyLeaderboard = $this->getTopVoters(
            Carbon::today()->startOfDay()->timestamp,
            Carbon::now()->timestamp,
            3
        );

        // Get top 3 voters for this month
        $monthlyLeaderboard = $this->getTopVoters(
            Carbon::now()->startOfMonth()->timestamp,
            Carbon::now()->timestamp,
            3
        );

        // Get top 3 voters for last month
        $lastMonthLeaderboard = $this->getTopVoters(
            Carbon::now()->subMonth()->startOfMonth()->timestamp,
            Carbon::now()->subMonth()->endOfMonth()->timestamp,
            3
        );

        return view('vote-leaderboard', [
            'dailyLeaderboard' => $dailyLeaderboard,
            'monthlyLeaderboard' => $monthlyLeaderboard,
            'lastMonthLeaderboard' => $lastMonthLeaderboard,
        ]);
    }

    /**
     * Get top voters for a given time period
     */
    private function getTopVoters(int $startTimestamp, int $endTimestamp, int $limit = 3)
    {
        return Vote::select('username', DB::raw('COUNT(*) as vote_count'))
            ->whereBetween('voted_on', [$startTimestamp, $endTimestamp])
            ->groupBy('username')
            ->orderBy('vote_count', 'desc')
            ->limit($limit)
            ->get();
    }
}
