<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Game Server API Authentication Middleware
 *
 * Validates requests from the game server using an API key in the X-API-Key header.
 */
class GameServerAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('X-API-Key');
        $validApiKey = config('app.game_server_api_key');

        // Check if API key is provided
        if (!$apiKey) {
            return response()->json([
                'success' => false,
                'error' => 'API key required',
                'message' => 'Please provide X-API-Key header',
            ], 401);
        }

        // Validate API key
        if ($apiKey !== $validApiKey) {
            return response()->json([
                'success' => false,
                'error' => 'Invalid API key',
                'message' => 'The provided API key is not valid',
            ], 403);
        }

        return $next($request);
    }
}
