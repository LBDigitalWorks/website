<?php

use App\Http\Controllers\GameServerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Game Server API Routes
|--------------------------------------------------------------------------
|
| These routes are used by the Elvarg game server to communicate with
| the website for features like vote rewards, donation delivery, and
| character verification.
|
| All routes require the X-API-Key header for authentication.
|
*/

Route::prefix('game')->middleware('game.api')->group(function () {

    // Health check (no auth required for this one)
    Route::get('/health', [GameServerController::class, 'healthCheck'])->withoutMiddleware('game.api');

    // Vote system endpoints
    Route::prefix('votes')->group(function () {
        Route::get('/pending/{username}', [GameServerController::class, 'getPendingVotes']);
        Route::post('/claim', [GameServerController::class, 'claimVotes']);
    });

    // Donation/store system endpoints
    Route::prefix('donations')->group(function () {
        Route::get('/pending/{username}', [GameServerController::class, 'getPendingDonations']);
        Route::post('/deliver', [GameServerController::class, 'deliverDonations']);
    });

    // Character verification endpoints
    Route::prefix('character')->group(function () {
        Route::post('/generate-code', [GameServerController::class, 'generateVerificationCode']);
        Route::post('/verify', [GameServerController::class, 'verifyCharacter']);
    });

    // Player data endpoint
    Route::get('/player/{username}', [GameServerController::class, 'getPlayerData']);

    // Highscore endpoints
    Route::prefix('highscores')->group(function () {
        Route::post('/update', [GameServerController::class, 'updateHighscore']);
        Route::get('/{username}', [GameServerController::class, 'getHighscore']);
    });

    // Server status endpoints
    Route::prefix('status')->group(function () {
        Route::post('/online', [GameServerController::class, 'updateOnlineCount']);
        Route::get('/online', [GameServerController::class, 'getOnlineCount']);
    });
});
