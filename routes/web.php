<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Auth\PortalAuthController;
use App\Http\Controllers\CacheClearController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// One-click cache clear for staging/local
Route::get('/clear-cache', CacheClearController::class)
    ->middleware('throttle:10,1')
    ->name('cache.clear');

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/apply', 'apply')->name('apply');
    Route::get('/apply38c5', 'apply38c5')->name('apply38c5');
    Route::get('/apply6d03', 'apply6d03')->name('apply6d03');
    Route::get('/applya02c', 'applya02c')->name('applya02c');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/donate', 'donate')->name('donate');
    Route::get('/donate4f5f', 'donate4f5f')->name('donate4f5f');
    Route::get('/donatebd14', 'donatebd14')->name('donatebd14');
    Route::get('/donatee604', 'donatee604')->name('donatee604');
    Route::get('/events', 'events')->name('events');
    Route::get('/resources', 'resources')->name('resources');
    Route::get('/testimonials', 'testimonials')->name('testimonials');
    Route::get('/testimonials4dc3', 'testimonials4dc3')->name('testimonials4dc3');
    Route::get('/privacy', 'privacy')->name('privacy');
    Route::get('/terms', 'terms')->name('terms');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [PortalAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [PortalAuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.store');

    Route::get('/register', [PortalAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [PortalAuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.store');

    Route::get('/forgot-password', [PortalAuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [PortalAuthController::class, 'sendResetLink'])
        ->middleware('throttle:5,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', [PortalAuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [PortalAuthController::class, 'resetPassword'])
        ->middleware('throttle:5,1')
        ->name('password.update');
});

Route::post('/logout', [PortalAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/portal', [PageController::class, 'portalPreview'])->name('portal');
    // Keep old demo URL working for bookmarks.
    Route::get('/portal-preview', [PageController::class, 'portalPreview'])->name('portal-preview');
});

Route::post('/apply', [ApplicationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('apply.store');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware(['honeypot', 'throttle:10,1'])
    ->name('contact.store');

Route::post('/donate', [DonationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('donate.store');
