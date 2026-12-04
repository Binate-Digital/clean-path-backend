<?php

use App\Http\Controllers\Admin\AdminAccountController;
use App\Http\Controllers\Admin\AdminAlertController;
use App\Http\Controllers\Admin\AdminApplicationController;
use App\Http\Controllers\Admin\AdminAuditLogController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminBadgeController;
use App\Http\Controllers\Admin\AdminBoardMeetingController;
use App\Http\Controllers\Admin\AdminBoardResolutionController;
use App\Http\Controllers\Admin\AdminCertificateController;
use App\Http\Controllers\Admin\AdminChurchFeedController;
use App\Http\Controllers\Admin\AdminConsentController;
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\Admin\AdminCourseworkController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDocumentController;
use App\Http\Controllers\Admin\AdminDonationController;
use App\Http\Controllers\Admin\AdminEmploymentController;
use App\Http\Controllers\Admin\AdminEventController;
use App\Http\Controllers\Admin\AdminEventRsvpController;
use App\Http\Controllers\Admin\AdminFamilySupportController;
use App\Http\Controllers\Admin\AdminGeofenceController;
use App\Http\Controllers\Admin\AdminGpsCheckinController;
use App\Http\Controllers\Admin\AdminHarmKeywordController;
use App\Http\Controllers\Admin\AdminJournalController;
use App\Http\Controllers\Admin\AdminOpsController;
use App\Http\Controllers\Admin\AdminPartnerDocumentController;
use App\Http\Controllers\Admin\AdminProposalController;
use App\Http\Controllers\Admin\AdminResourceController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminVendorController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Panel Routes — prefix /admin, guard: admin
| Isolated from portal (web) auth so both can coexist in one browser.
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('admin.guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])
            ->middleware('throttle:10,1')
            ->name('login.store');

        Route::get('/register', [AdminAuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [AdminAuthController::class, 'register'])
            ->middleware('throttle:5,1')
            ->name('register.store');

        Route::get('/forgot-password', [AdminAuthController::class, 'showForgotPassword'])->name('password.request');
        Route::post('/forgot-password', [AdminAuthController::class, 'sendResetLink'])
            ->middleware('throttle:5,1')
            ->name('password.email');

        Route::get('/reset-password/{token}', [AdminAuthController::class, 'showResetPassword'])->name('password.reset');
        Route::post('/reset-password', [AdminAuthController::class, 'resetPassword'])
            ->middleware('throttle:5,1')
            ->name('password.update');
    });

    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->middleware('auth:admin')
        ->name('logout');

    Route::middleware(['auth:admin', 'admin.active'])->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard.alias');

        Route::get('/ops', [AdminOpsController::class, 'index'])->name('ops.index');

        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');

        Route::get('/admins', [AdminAccountController::class, 'index'])->name('admins.index');
        Route::post('/admins', [AdminAccountController::class, 'store'])->name('admins.store');
        Route::get('/admins/{admin}', [AdminAccountController::class, 'show'])->name('admins.show');
        Route::put('/admins/{admin}', [AdminAccountController::class, 'update'])->name('admins.update');

        Route::get('/applications', [AdminApplicationController::class, 'index'])->name('applications.index');
        Route::get('/applications/{application}', [AdminApplicationController::class, 'show'])->name('applications.show');
        Route::put('/applications/{application}', [AdminApplicationController::class, 'update'])->name('applications.update');

        Route::get('/contacts', [AdminContactController::class, 'index'])->name('contacts.index');
        Route::get('/contacts/{contact}', [AdminContactController::class, 'show'])->name('contacts.show');
        Route::put('/contacts/{contact}', [AdminContactController::class, 'update'])->name('contacts.update');

        Route::get('/donations', [AdminDonationController::class, 'index'])->name('donations.index');
        Route::get('/donations/{donation}', [AdminDonationController::class, 'show'])->name('donations.show');

        Route::resource('events', AdminEventController::class);
        Route::get('/event-rsvps', [AdminEventRsvpController::class, 'index'])->name('event-rsvps.index');

        Route::resource('resources', AdminResourceController::class)->except(['show']);

        Route::get('/audit-logs', [AdminAuditLogController::class, 'index'])->name('audit-logs.index');

        Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');

        Route::get('/documents', [AdminDocumentController::class, 'index'])->name('documents.index');
        Route::get('/documents/{document}', [AdminDocumentController::class, 'show'])->name('documents.show');
        Route::put('/documents/{document}', [AdminDocumentController::class, 'update'])->name('documents.update');

        Route::get('/vendors', [AdminVendorController::class, 'index'])->name('vendors.index');
        Route::get('/vendors/{vendor}', [AdminVendorController::class, 'show'])->name('vendors.show');
        Route::put('/vendors/{vendor}', [AdminVendorController::class, 'update'])->name('vendors.update');

        Route::get('/proposals', [AdminProposalController::class, 'index'])->name('proposals.index');
        Route::get('/proposals/{proposal}', [AdminProposalController::class, 'show'])->name('proposals.show');
        Route::put('/proposals/{proposal}', [AdminProposalController::class, 'update'])->name('proposals.update');

        Route::get('/alerts', [AdminAlertController::class, 'index'])->name('alerts.index');
        Route::get('/alerts/{alert}', [AdminAlertController::class, 'show'])->name('alerts.show');

        Route::get('/harm-keywords', [AdminHarmKeywordController::class, 'index'])->name('harm-keywords.index');
        Route::post('/harm-keywords', [AdminHarmKeywordController::class, 'store'])->name('harm-keywords.store');
        Route::put('/harm-keywords/{harm_keyword}', [AdminHarmKeywordController::class, 'update'])->name('harm-keywords.update');
        Route::delete('/harm-keywords/{harm_keyword}', [AdminHarmKeywordController::class, 'destroy'])->name('harm-keywords.destroy');

        Route::get('/journals', [AdminJournalController::class, 'index'])->name('journals.index');
        Route::get('/journals/{journal}', [AdminJournalController::class, 'show'])->name('journals.show');

        Route::get('/church-feeds', [AdminChurchFeedController::class, 'index'])->name('church-feeds.index');

        Route::get('/board-meetings', [AdminBoardMeetingController::class, 'index'])->name('board-meetings.index');
        Route::get('/board-meetings/{board_meeting}', [AdminBoardMeetingController::class, 'show'])->name('board-meetings.show');

        Route::get('/board-resolutions', [AdminBoardResolutionController::class, 'index'])->name('board-resolutions.index');
        Route::get('/board-resolutions/{board_resolution}', [AdminBoardResolutionController::class, 'show'])->name('board-resolutions.show');

        Route::get('/gps-checkins', [AdminGpsCheckinController::class, 'index'])->name('gps-checkins.index');
        Route::get('/geofences', [AdminGeofenceController::class, 'index'])->name('geofences.index');
        Route::get('/coursework', [AdminCourseworkController::class, 'index'])->name('coursework.index');
        Route::get('/consents', [AdminConsentController::class, 'index'])->name('consents.index');
        Route::get('/family-support', [AdminFamilySupportController::class, 'index'])->name('family-support.index');
        Route::get('/employment', [AdminEmploymentController::class, 'index'])->name('employment.index');
        Route::get('/certificates', [AdminCertificateController::class, 'index'])->name('certificates.index');
        Route::get('/partner-documents', [AdminPartnerDocumentController::class, 'index'])->name('partner-documents.index');
        Route::get('/badges', [AdminBadgeController::class, 'index'])->name('badges.index');
    });
});
