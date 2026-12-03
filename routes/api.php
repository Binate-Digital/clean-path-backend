<?php

use App\Http\Controllers\Api\V1\Admin\SiteSettingsController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ClinicalStubController;
use App\Http\Controllers\Api\V1\ConsentController;
use App\Http\Controllers\Api\V1\DonationApiController;
use App\Http\Controllers\Api\V1\PublicContentController;
use App\Http\Controllers\Api\V1\PublicController;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

$sessionStack = [
    EncryptCookies::class,
    AddQueuedCookiesToResponse::class,
    StartSession::class,
    ShareErrorsFromSession::class,
];

Route::prefix('v1')->group(function () use ($sessionStack) {
    Route::prefix('public')->group(function () {
        Route::get('/stats', [PublicController::class, 'stats']);
        Route::get('/site-status', [PublicController::class, 'siteStatus']);
        Route::get('/scripture', [PublicController::class, 'scripture']);

        Route::get('/resources', [PublicContentController::class, 'resources']);
        Route::get('/church-feeds', [PublicContentController::class, 'churchFeeds']);
        Route::get('/events', [PublicContentController::class, 'events']);
        Route::post('/events/{eventId}/rsvp', [PublicContentController::class, 'rsvp'])
            ->middleware('throttle:20,1');

        Route::get('/donations/receipt/{receiptNo}', [DonationApiController::class, 'receipt'])
            ->where('receiptNo', 'CP-[0-9]+');
    });

    Route::post('/webhooks/paypal', [DonationApiController::class, 'paypalWebhook'])
        ->middleware('throttle:120,1');

    Route::middleware(array_merge($sessionStack, ['auth', 'active', 'board.clinical']))->group(function () {
        Route::get('/auth/me', [AuthController::class, 'me']);

        Route::get('/consents', [ConsentController::class, 'index']);
        Route::get('/consents/check', [ConsentController::class, 'check']);
        Route::post('/consents', [ConsentController::class, 'store'])->middleware('throttle:30,1');
        Route::post('/consents/{id}/revoke', [ConsentController::class, 'revoke'])->middleware('throttle:30,1');

        Route::get('/clinical/records', [ClinicalStubController::class, 'index']);

        Route::prefix('admin')->middleware('role:director')->group(function () {
            Route::patch('/site-settings', [SiteSettingsController::class, 'update'])
                ->middleware('throttle:30,1');
        });
    });
});
