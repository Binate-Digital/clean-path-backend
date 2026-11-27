<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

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
    Route::get('/portal-preview', 'portalPreview')->name('portal-preview');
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
