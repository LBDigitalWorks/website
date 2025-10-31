<?php

use App\Http\Controllers\DownloadController;
use App\Http\Controllers\HighscoreController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\VoteLeaderboardController;
use App\Models\News;
use App\Models\ServerStatus;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $news = News::where('published', true)
        ->orderBy('sort_order')
        ->orderBy('created_at', 'desc')
        ->limit(3)
        ->get();

    $onlineCount = ServerStatus::getOnlineCount();

    return view('welcome', compact('news', 'onlineCount'));
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/generate-code', [\App\Http\Controllers\DashboardController::class, 'generateVerificationCode'])->name('dashboard.generate-code');
    Route::delete('/dashboard/characters/{character}', [\App\Http\Controllers\DashboardController::class, 'removeCharacter'])->name('dashboard.remove-character');
    Route::patch('/dashboard/characters/{character}/primary', [\App\Http\Controllers\DashboardController::class, 'setPrimaryCharacter'])->name('dashboard.set-primary');
});

// Download routes
Route::get('/downloads', [DownloadController::class, 'index'])->name('downloads');

// Highscores routes
Route::get('/highscores', [HighscoreController::class, 'index'])->name('highscores');

// Vote routes
Route::get('/vote', [VoteController::class, 'index'])->name('vote');
Route::post('/vote', [VoteController::class, 'createSession'])->name('vote.session');
Route::get('/api/vote/recent', [VoteController::class, 'recentVotes'])->name('vote.recent');
Route::post('/api/vote/callback', [VoteController::class, 'callback'])->name('vote.callback');

// Vote Leaderboard routes
Route::get('/vote-leaderboard', [VoteLeaderboardController::class, 'index'])->name('vote.leaderboard');

// Store routes
Route::get('/store', [StoreController::class, 'index'])->name('store.index');
Route::get('/store/success', [StoreController::class, 'success'])->name('store.success');
Route::get('/api/store/products', [StoreController::class, 'getProducts'])->name('store.products');
Route::post('/api/store/validate-coupon', [StoreController::class, 'validateCoupon'])->middleware('auth')->name('store.validate-coupon');
Route::post('/api/store/checkout', [StoreController::class, 'checkout'])->middleware('auth')->name('store.checkout');

// Stripe webhook routes
Route::post('/stripe/webhook', [StripeWebhookController::class, 'handleWebhook'])->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
Route::get('/stripe/webhook', function () {
    return response()->json([
        'error' => 'This endpoint only accepts POST requests from Stripe.',
        'info' => 'Configure this URL in your Stripe Dashboard under Webhooks.'
    ], 405);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/{order}/resume', [OrderController::class, 'resume'])->name('orders.resume');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\AdminController::class, 'index'])->name('dashboard');

    // Products
    Route::get('/products', [\App\Http\Controllers\Admin\AdminController::class, 'products'])->name('products');
    Route::post('/products', [\App\Http\Controllers\Admin\AdminController::class, 'storeProduct'])->name('products.store');
    Route::patch('/products/{product}', [\App\Http\Controllers\Admin\AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{product}', [\App\Http\Controllers\Admin\AdminController::class, 'deleteProduct'])->name('products.delete');

    // Orders
    Route::get('/orders', [\App\Http\Controllers\Admin\AdminController::class, 'orders'])->name('orders');

    // Vote Sites
    Route::get('/vote-sites', [\App\Http\Controllers\Admin\AdminController::class, 'voteSites'])->name('vote-sites');
    Route::post('/vote-sites', [\App\Http\Controllers\Admin\AdminController::class, 'storeVoteSite'])->name('vote-sites.store');
    Route::patch('/vote-sites/{voteSite}', [\App\Http\Controllers\Admin\AdminController::class, 'updateVoteSite'])->name('vote-sites.update');
    Route::delete('/vote-sites/{voteSite}', [\App\Http\Controllers\Admin\AdminController::class, 'deleteVoteSite'])->name('vote-sites.delete');

    // Users
    Route::get('/users', [\App\Http\Controllers\Admin\AdminController::class, 'users'])->name('users');
    Route::patch('/users/{user}', [\App\Http\Controllers\Admin\AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [\App\Http\Controllers\Admin\AdminController::class, 'deleteUser'])->name('users.delete');

    // News
    Route::get('/news', [\App\Http\Controllers\Admin\AdminController::class, 'news'])->name('news');
    Route::post('/news', [\App\Http\Controllers\Admin\AdminController::class, 'storeNews'])->name('news.store');
    Route::patch('/news/{news}', [\App\Http\Controllers\Admin\AdminController::class, 'updateNews'])->name('news.update');
    Route::delete('/news/{news}', [\App\Http\Controllers\Admin\AdminController::class, 'deleteNews'])->name('news.delete');

    // Coupons
    Route::get('/coupons', [\App\Http\Controllers\Admin\AdminController::class, 'coupons'])->name('coupons');
    Route::post('/coupons', [\App\Http\Controllers\Admin\AdminController::class, 'storeCoupon'])->name('coupons.store');
    Route::patch('/coupons/{coupon}', [\App\Http\Controllers\Admin\AdminController::class, 'updateCoupon'])->name('coupons.update');
    Route::delete('/coupons/{coupon}', [\App\Http\Controllers\Admin\AdminController::class, 'deleteCoupon'])->name('coupons.delete');

    // Payout Recipients
    Route::resource('payout-recipients', \App\Http\Controllers\Admin\PayoutRecipientController::class);
    Route::post('/payout-recipients/{payoutRecipient}/toggle', [\App\Http\Controllers\Admin\PayoutRecipientController::class, 'toggleActive'])->name('payout-recipients.toggle');
});

require __DIR__.'/auth.php';
