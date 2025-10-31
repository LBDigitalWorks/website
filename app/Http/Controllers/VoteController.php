<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use App\Models\VoteSite;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VoteController extends Controller
{
    /**
     * Show the vote page
     */
    public function index(Request $request)
    {
        $token = $request->query('t');
        $session = null;
        $error = null;

        // If token is present, validate the session
        if ($token) {
            $session = DB::table('vote_sessions')
                ->where('token', $token)
                ->where('expires_at', '>=', time())
                ->first();

            if (!$session) {
                $error = 'Your voting session expired. Please re-enter your username.';
                $token = null;
            }
        }

        // Get enabled vote sites
        $voteSites = VoteSite::enabled()->get();

        // Get leaderboard data
        $dailyLeaderboard = $this->getTopVoters(
            Carbon::today()->startOfDay()->timestamp,
            Carbon::now()->timestamp,
            3
        );

        $monthlyLeaderboard = $this->getTopVoters(
            Carbon::now()->startOfMonth()->timestamp,
            Carbon::now()->timestamp,
            3
        );

        $lastMonthLeaderboard = $this->getTopVoters(
            Carbon::now()->subMonth()->startOfMonth()->timestamp,
            Carbon::now()->subMonth()->endOfMonth()->timestamp,
            3
        );

        return view('vote', [
            'token' => $token,
            'session' => $session,
            'error' => $error,
            'voteSites' => $voteSites,
            'dailyLeaderboard' => $dailyLeaderboard,
            'monthlyLeaderboard' => $monthlyLeaderboard,
            'lastMonthLeaderboard' => $lastMonthLeaderboard,
        ]);
    }

    /**
     * Create a voting session
     */
    public function createSession(Request $request)
    {
        $request->validate([
            'ign' => ['required', 'string', 'regex:/^[A-Za-z0-9 _-]{1,16}$/', 'max:16'],
        ], [
            'ign.regex' => 'Please enter a valid in-game name (max 16 chars, letters/numbers/spaces).',
        ]);

        $ign = trim($request->input('ign'));
        $token = $this->generateToken();
        $now = time();
        $expires = $now + (15 * 60); // 15 minutes
        $ip = $this->getIpAddress($request);

        DB::table('vote_sessions')->insert([
            'token' => $token,
            'username' => $ign,
            'ip_address' => $ip,
            'created_at' => $now,
            'expires_at' => $expires,
        ]);

        return redirect()->route('vote', ['t' => $token]);
    }

    /**
     * Get recent votes (API endpoint)
     */
    public function recentVotes()
    {
        $votes = Vote::recent(10)
            ->get()
            ->map(function ($vote) {
                return [
                    'username' => $vote->username,
                    'voted_at' => date('M j, Y g:i A', $vote->voted_on),
                    'claimed' => $vote->claimed ? 1 : 0,
                ];
            });

        return response()->json([
            'ok' => true,
            'voters' => $votes,
        ]);
    }

    /**
     * Generate a secure token for voting sessions
     */
    private function generateToken(): string
    {
        return rtrim(strtr(base64_encode(random_bytes(16)), '+/', '-_'), '=');
    }

    /**
     * Handle vote callbacks from voting sites
     */
    public function callback(Request $request)
    {
        $src = $request->query('src');
        $key = $request->query('key');
        $token = $request->input('t') ?? $request->query('t');

        // Verify the vote site exists and key matches
        $voteSite = VoteSite::where('slug', $src)
            ->where('secret', $key)
            ->where('enabled', true)
            ->first();

        if (!$voteSite) {
            return response()->json(['error' => 'Invalid vote site or secret'], 403);
        }

        // Get the session from the token
        $session = DB::table('vote_sessions')
            ->where('token', $token)
            ->where('expires_at', '>=', time())
            ->first();

        if (!$session) {
            return response()->json(['error' => 'Invalid or expired token'], 400);
        }

        $username = $session->username;
        $ip = $this->getIpAddress($request);

        // Check cooldown
        if (!$voteSite->canVote($username)) {
            return response()->json(['error' => 'Cooldown not expired'], 429);
        }

        // Record the vote
        Vote::create([
            'username' => $username,
            'site_id' => $voteSite->id,
            'voted_on' => time(),
            'ip_address' => $ip,
            'claimed' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Vote recorded successfully',
        ]);
    }

    /**
     * Get the user's IP address
     */
    private function getIpAddress(Request $request): string
    {
        // Check Cloudflare header first
        if ($request->header('CF-Connecting-IP')) {
            return $request->header('CF-Connecting-IP');
        }

        // Check X-Forwarded-For
        if ($request->header('X-Forwarded-For')) {
            return explode(',', $request->header('X-Forwarded-For'))[0];
        }

        // Fallback to REMOTE_ADDR
        return $request->ip();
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
