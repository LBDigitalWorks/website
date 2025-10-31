<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Vote;
use App\Models\Order;
use App\Models\LinkedCharacter;
use App\Models\Highscore;
use App\Models\ServerStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Game Server Integration API Controller
 *
 * Provides API endpoints for the Elvarg game server to:
 * - Claim vote rewards
 * - Deliver donation items
 * - Verify character ownership
 * - Get player data
 */
class GameServerController extends Controller
{
    /**
     * Get pending vote rewards for a player
     *
     * GET /api/game/votes/pending/{username}
     *
     * @param string $username Player's in-game name
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPendingVotes(Request $request, $username)
    {
        try {
            // Find all unclaimed votes for this username
            $pendingVotes = Vote::where('username', $username)
                ->where('claimed', false)
                ->with('voteSite')
                ->get();

            $response = [
                'success' => true,
                'player' => $username,
                'total_votes' => $pendingVotes->count(),
                'votes' => $pendingVotes->map(function ($vote) {
                    return [
                        'id' => $vote->id,
                        'vote_site' => $vote->voteSite->name,
                        'voted_on' => $vote->voted_on->toISOString(),
                        'reward_amount' => $vote->voteSite->reward_amount ?? 1,
                    ];
                }),
            ];

            return response()->json($response);
        } catch (\Exception $e) {
            Log::error('Error fetching pending votes: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to fetch pending votes',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Claim vote rewards for a player
     *
     * POST /api/game/votes/claim
     * Body: { "username": "PlayerName", "vote_ids": [1, 2, 3] }
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function claimVotes(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'vote_ids' => 'required|array',
            'vote_ids.*' => 'integer|exists:votes,id',
        ]);

        try {
            $username = $request->username;
            $voteIds = $request->vote_ids;

            // Mark votes as claimed
            $updated = Vote::whereIn('id', $voteIds)
                ->where('username', $username)
                ->where('claimed', false)
                ->update([
                    'claimed' => true,
                    'claimed_at' => now(),
                ]);

            // Get total reward amount
            $votes = Vote::whereIn('id', $voteIds)->with('voteSite')->get();
            $totalReward = $votes->sum(function ($vote) {
                return $vote->voteSite->reward_amount ?? 1;
            });

            Log::info("Player $username claimed $updated votes for total reward: $totalReward");

            return response()->json([
                'success' => true,
                'message' => "Claimed $updated votes",
                'player' => $username,
                'votes_claimed' => $updated,
                'total_reward' => $totalReward,
                'claimed_vote_ids' => $voteIds,
            ]);
        } catch (\Exception $e) {
            Log::error('Error claiming votes: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to claim votes',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get pending donation items for a player
     *
     * GET /api/game/donations/pending/{username}
     *
     * @param string $username Player's in-game name
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPendingDonations(Request $request, $username)
    {
        try {
            // Find all completed but undelivered orders for this IGN
            $pendingOrders = Order::where('ign', $username)
                ->where('status', 'completed')
                ->where('delivered', false)
                ->get();

            $response = [
                'success' => true,
                'player' => $username,
                'total_orders' => $pendingOrders->count(),
                'orders' => $pendingOrders->map(function ($order) {
                    return [
                        'order_id' => $order->id,
                        'items' => $order->items,
                        'total_cents' => $order->total_cents,
                        'created_at' => $order->created_at->toISOString(),
                    ];
                }),
            ];

            return response()->json($response);
        } catch (\Exception $e) {
            Log::error('Error fetching pending donations: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to fetch pending donations',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark donation items as delivered
     *
     * POST /api/game/donations/deliver
     * Body: { "username": "PlayerName", "order_ids": [1, 2, 3] }
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function deliverDonations(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'order_ids' => 'required|array',
            'order_ids.*' => 'integer|exists:orders,id',
        ]);

        try {
            $username = $request->username;
            $orderIds = $request->order_ids;

            // Mark orders as delivered
            $updated = Order::whereIn('id', $orderIds)
                ->where('ign', $username)
                ->where('status', 'completed')
                ->where('delivered', false)
                ->update([
                    'delivered' => true,
                    'delivered_at' => now(),
                ]);

            Log::info("Delivered $updated orders to player $username");

            return response()->json([
                'success' => true,
                'message' => "Delivered $updated orders",
                'player' => $username,
                'orders_delivered' => $updated,
                'delivered_order_ids' => $orderIds,
            ]);
        } catch (\Exception $e) {
            Log::error('Error delivering donations: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to deliver donations',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate verification code for character linking
     *
     * POST /api/game/character/generate-code
     * Body: { "user_id": 1, "ign": "PlayerName" }
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function generateVerificationCode(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'ign' => 'required|string|max:12',
        ]);

        try {
            $userId = $request->user_id;
            $ign = $request->ign;

            // Generate a 6-digit verification code
            $verificationCode = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

            // Create or update linked character record
            $linkedChar = LinkedCharacter::updateOrCreate(
                [
                    'user_id' => $userId,
                    'ign' => $ign,
                ],
                [
                    'verification_code' => $verificationCode,
                    'verified_at' => null, // Reset verification
                ]
            );

            Log::info("Generated verification code for user $userId, IGN: $ign");

            return response()->json([
                'success' => true,
                'message' => 'Verification code generated',
                'verification_code' => $verificationCode,
                'ign' => $ign,
                'expires_in_minutes' => 10,
            ]);
        } catch (\Exception $e) {
            Log::error('Error generating verification code: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to generate verification code',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verify character ownership from game server
     *
     * POST /api/game/character/verify
     * Body: { "ign": "PlayerName", "code": "123456" }
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function verifyCharacter(Request $request)
    {
        $request->validate([
            'ign' => 'required|string',
            'code' => 'required|string|size:6',
        ]);

        try {
            $ign = $request->ign;
            $code = $request->code;

            // Find matching linked character
            $linkedChar = LinkedCharacter::where('ign', $ign)
                ->where('verification_code', $code)
                ->whereNull('verified_at')
                ->first();

            if (!$linkedChar) {
                return response()->json([
                    'success' => false,
                    'error' => 'Invalid verification code or character already verified',
                ], 404);
            }

            // Check if code is expired (10 minutes)
            if ($linkedChar->updated_at->addMinutes(10)->isPast()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Verification code expired',
                ], 400);
            }

            // Mark as verified
            $linkedChar->update([
                'verified_at' => now(),
            ]);

            // If this is the first character, make it primary
            if (LinkedCharacter::where('user_id', $linkedChar->user_id)->count() === 1) {
                $linkedChar->update(['is_primary' => true]);
            }

            Log::info("Character $ign verified for user {$linkedChar->user_id}");

            return response()->json([
                'success' => true,
                'message' => 'Character verified successfully',
                'ign' => $ign,
                'user_id' => $linkedChar->user_id,
                'is_primary' => $linkedChar->is_primary,
            ]);
        } catch (\Exception $e) {
            Log::error('Error verifying character: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to verify character',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get player data (for display on game server)
     *
     * GET /api/game/player/{username}
     *
     * @param string $username Player's in-game name
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPlayerData(Request $request, $username)
    {
        try {
            // Check if character is linked
            $linkedChar = LinkedCharacter::where('ign', $username)
                ->where('verified_at', '!=', null)
                ->with('user')
                ->first();

            if (!$linkedChar) {
                return response()->json([
                    'success' => false,
                    'linked' => false,
                    'message' => 'Character not linked to any account',
                ]);
            }

            // Get vote statistics
            $totalVotes = Vote::where('username', $username)->count();
            $pendingVotes = Vote::where('username', $username)->where('claimed', false)->count();

            // Get purchase statistics
            $totalOrders = Order::where('ign', $username)->where('status', 'completed')->count();
            $pendingDeliveries = Order::where('ign', $username)
                ->where('status', 'completed')
                ->where('delivered', false)
                ->count();

            return response()->json([
                'success' => true,
                'linked' => true,
                'player' => [
                    'ign' => $username,
                    'user_id' => $linkedChar->user_id,
                    'email' => $linkedChar->user->email,
                    'is_primary' => $linkedChar->is_primary,
                    'linked_at' => $linkedChar->verified_at->toISOString(),
                ],
                'statistics' => [
                    'total_votes' => $totalVotes,
                    'pending_votes' => $pendingVotes,
                    'total_purchases' => $totalOrders,
                    'pending_deliveries' => $pendingDeliveries,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching player data: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to fetch player data',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update or create highscore entry for a player
     *
     * POST /api/game/highscores/update
     * Body: {
     *   "username": "PlayerName",
     *   "mode": "normal",
     *   "total_xp": 12345,
     *   "total_level": 500,
     *   "combat_level": 50,
     *   "attack_xp": 1000,
     *   ...
     * }
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateHighscore(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:128',
            'mode' => 'required|string|in:normal,ironman,hardcore,ultimate',
            'total_xp' => 'required|integer|min:0',
            'total_level' => 'required|integer|min:0|max:2277',
            'combat_level' => 'required|integer|min:3|max:126',
            'attack_xp' => 'required|integer|min:0',
            'defence_xp' => 'required|integer|min:0',
            'strength_xp' => 'required|integer|min:0',
            'hitpoints_xp' => 'required|integer|min:0',
            'ranged_xp' => 'required|integer|min:0',
            'prayer_xp' => 'required|integer|min:0',
            'magic_xp' => 'required|integer|min:0',
            'cooking_xp' => 'required|integer|min:0',
            'woodcutting_xp' => 'required|integer|min:0',
            'fletching_xp' => 'required|integer|min:0',
            'fishing_xp' => 'required|integer|min:0',
            'firemaking_xp' => 'required|integer|min:0',
            'crafting_xp' => 'required|integer|min:0',
            'smithing_xp' => 'required|integer|min:0',
            'mining_xp' => 'required|integer|min:0',
            'herblore_xp' => 'required|integer|min:0',
            'agility_xp' => 'required|integer|min:0',
            'thieving_xp' => 'required|integer|min:0',
            'slayer_xp' => 'required|integer|min:0',
            'farming_xp' => 'required|integer|min:0',
            'runecraft_xp' => 'required|integer|min:0',
            'hunter_xp' => 'required|integer|min:0',
            'construction_xp' => 'required|integer|min:0',
        ]);

        try {
            $highscore = Highscore::updateOrCreate(
                ['username' => $request->username],
                [
                    'mode' => $request->mode,
                    'total_xp' => $request->total_xp,
                    'total_level' => $request->total_level,
                    'combat_level' => $request->combat_level,
                    'attack_xp' => $request->attack_xp,
                    'defence_xp' => $request->defence_xp,
                    'strength_xp' => $request->strength_xp,
                    'hitpoints_xp' => $request->hitpoints_xp,
                    'ranged_xp' => $request->ranged_xp,
                    'prayer_xp' => $request->prayer_xp,
                    'magic_xp' => $request->magic_xp,
                    'cooking_xp' => $request->cooking_xp,
                    'woodcutting_xp' => $request->woodcutting_xp,
                    'fletching_xp' => $request->fletching_xp,
                    'fishing_xp' => $request->fishing_xp,
                    'firemaking_xp' => $request->firemaking_xp,
                    'crafting_xp' => $request->crafting_xp,
                    'smithing_xp' => $request->smithing_xp,
                    'mining_xp' => $request->mining_xp,
                    'herblore_xp' => $request->herblore_xp,
                    'agility_xp' => $request->agility_xp,
                    'thieving_xp' => $request->thieving_xp,
                    'slayer_xp' => $request->slayer_xp,
                    'farming_xp' => $request->farming_xp,
                    'runecraft_xp' => $request->runecraft_xp,
                    'hunter_xp' => $request->hunter_xp,
                    'construction_xp' => $request->construction_xp,
                ]
            );

            Log::info("Highscore updated for player {$request->username}");

            return response()->json([
                'success' => true,
                'message' => 'Highscore updated successfully',
                'player' => $request->username,
                'total_xp' => $highscore->total_xp,
                'total_level' => $highscore->total_level,
            ]);
        } catch (\Exception $e) {
            Log::error('Error updating highscore: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to update highscore',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get highscore data for a specific player
     *
     * GET /api/game/highscores/{username}
     *
     * @param string $username
     * @return \Illuminate\Http\JsonResponse
     */
    public function getHighscore($username)
    {
        try {
            $highscore = Highscore::where('username', $username)->first();

            if (!$highscore) {
                return response()->json([
                    'success' => false,
                    'error' => 'Player not found in highscores',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'player' => [
                    'username' => $highscore->username,
                    'mode' => $highscore->mode,
                    'total_xp' => $highscore->total_xp,
                    'total_level' => $highscore->total_level,
                    'combat_level' => $highscore->combat_level,
                    'skills' => [
                        'attack' => ['xp' => $highscore->attack_xp, 'level' => Highscore::xpToLevel($highscore->attack_xp)],
                        'defence' => ['xp' => $highscore->defence_xp, 'level' => Highscore::xpToLevel($highscore->defence_xp)],
                        'strength' => ['xp' => $highscore->strength_xp, 'level' => Highscore::xpToLevel($highscore->strength_xp)],
                        'hitpoints' => ['xp' => $highscore->hitpoints_xp, 'level' => Highscore::xpToLevel($highscore->hitpoints_xp)],
                        'ranged' => ['xp' => $highscore->ranged_xp, 'level' => Highscore::xpToLevel($highscore->ranged_xp)],
                        'prayer' => ['xp' => $highscore->prayer_xp, 'level' => Highscore::xpToLevel($highscore->prayer_xp)],
                        'magic' => ['xp' => $highscore->magic_xp, 'level' => Highscore::xpToLevel($highscore->magic_xp)],
                        'cooking' => ['xp' => $highscore->cooking_xp, 'level' => Highscore::xpToLevel($highscore->cooking_xp)],
                        'woodcutting' => ['xp' => $highscore->woodcutting_xp, 'level' => Highscore::xpToLevel($highscore->woodcutting_xp)],
                        'fletching' => ['xp' => $highscore->fletching_xp, 'level' => Highscore::xpToLevel($highscore->fletching_xp)],
                        'fishing' => ['xp' => $highscore->fishing_xp, 'level' => Highscore::xpToLevel($highscore->fishing_xp)],
                        'firemaking' => ['xp' => $highscore->firemaking_xp, 'level' => Highscore::xpToLevel($highscore->firemaking_xp)],
                        'crafting' => ['xp' => $highscore->crafting_xp, 'level' => Highscore::xpToLevel($highscore->crafting_xp)],
                        'smithing' => ['xp' => $highscore->smithing_xp, 'level' => Highscore::xpToLevel($highscore->smithing_xp)],
                        'mining' => ['xp' => $highscore->mining_xp, 'level' => Highscore::xpToLevel($highscore->mining_xp)],
                        'herblore' => ['xp' => $highscore->herblore_xp, 'level' => Highscore::xpToLevel($highscore->herblore_xp)],
                        'agility' => ['xp' => $highscore->agility_xp, 'level' => Highscore::xpToLevel($highscore->agility_xp)],
                        'thieving' => ['xp' => $highscore->thieving_xp, 'level' => Highscore::xpToLevel($highscore->thieving_xp)],
                        'slayer' => ['xp' => $highscore->slayer_xp, 'level' => Highscore::xpToLevel($highscore->slayer_xp)],
                        'farming' => ['xp' => $highscore->farming_xp, 'level' => Highscore::xpToLevel($highscore->farming_xp)],
                        'runecraft' => ['xp' => $highscore->runecraft_xp, 'level' => Highscore::xpToLevel($highscore->runecraft_xp)],
                        'hunter' => ['xp' => $highscore->hunter_xp, 'level' => Highscore::xpToLevel($highscore->hunter_xp)],
                        'construction' => ['xp' => $highscore->construction_xp, 'level' => Highscore::xpToLevel($highscore->construction_xp)],
                    ],
                    'last_updated' => $highscore->updated_at->toISOString(),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching highscore: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to fetch highscore',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update online player count
     *
     * POST /api/game/status/online
     * Body: { "count": 42 }
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateOnlineCount(Request $request)
    {
        $request->validate([
            'count' => 'required|integer|min:0',
        ]);

        try {
            $count = $request->count;

            ServerStatus::updateOnlineCount($count);

            Log::info("Online player count updated to: $count");

            return response()->json([
                'success' => true,
                'message' => 'Online count updated successfully',
                'online_count' => $count,
                'timestamp' => now()->toISOString(),
            ]);
        } catch (\Exception $e) {
            Log::error('Error updating online count: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to update online count',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get current online player count
     *
     * GET /api/game/status/online
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getOnlineCount()
    {
        try {
            $count = ServerStatus::getOnlineCount();
            $status = ServerStatus::first();

            return response()->json([
                'success' => true,
                'online_count' => $count,
                'last_updated' => $status ? $status->last_updated->toISOString() : null,
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching online count: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to fetch online count',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Health check endpoint
     *
     * GET /api/game/health
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function healthCheck()
    {
        return response()->json([
            'success' => true,
            'status' => 'online',
            'timestamp' => now()->toISOString(),
            'version' => '1.0.0',
        ]);
    }
}
