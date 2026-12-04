<?php

use App\Http\Controllers\Api\V1\Admin\OpsStatusController;
use App\Http\Controllers\Api\V1\Admin\SiteSettingsController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ClinicalStubController;
use App\Http\Controllers\Api\V1\ConsentController;
use App\Http\Controllers\Api\V1\DonationApiController;
use App\Http\Controllers\Api\V1\HealthController;
use App\Http\Controllers\Api\V1\MfaController;
use App\Http\Controllers\Api\V1\Portal\AlertDispatchController;
use App\Http\Controllers\Api\V1\Portal\AuditLogController;
use App\Http\Controllers\Api\V1\Portal\BadgeController;
use App\Http\Controllers\Api\V1\Portal\BankingController;
use App\Http\Controllers\Api\V1\Portal\BoardMeetingController;
use App\Http\Controllers\Api\V1\Portal\BoardResolutionController;
use App\Http\Controllers\Api\V1\Portal\BudgetController;
use App\Http\Controllers\Api\V1\Portal\CertificateController;
use App\Http\Controllers\Api\V1\Portal\CourseworkController;
use App\Http\Controllers\Api\V1\Portal\CurriculumController;
use App\Http\Controllers\Api\V1\Portal\DocumentController;
use App\Http\Controllers\Api\V1\Portal\EmploymentController;
use App\Http\Controllers\Api\V1\Portal\FamilySupportController;
use App\Http\Controllers\Api\V1\Portal\JournalController;
use App\Http\Controllers\Api\V1\Portal\MentorConsentStatusController;
use App\Http\Controllers\Api\V1\Portal\PartnerDocumentController;
use App\Http\Controllers\Api\V1\Portal\PrivacyController;
use App\Http\Controllers\Api\V1\Portal\PurchaseProposalController;
use App\Http\Controllers\Api\V1\Portal\SafetyGpsController;
use App\Http\Controllers\Api\V1\Portal\SyncController;
use App\Http\Controllers\Api\V1\Portal\TransferController;
use App\Http\Controllers\Api\V1\Portal\VendorController;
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
        Route::get('/health', HealthController::class);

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

        Route::get('/auth/mfa', [MfaController::class, 'status']);
        Route::post('/auth/mfa/enable', [MfaController::class, 'enable'])->middleware('throttle:10,1');
        Route::post('/auth/mfa/verify', [MfaController::class, 'verify'])->middleware('throttle:20,1');
        Route::post('/auth/mfa/challenge', [MfaController::class, 'challenge'])->middleware('throttle:20,1');
        Route::post('/auth/mfa/disable', [MfaController::class, 'disable'])->middleware('throttle:10,1');

        Route::get('/consents', [ConsentController::class, 'index']);
        Route::get('/consents/check', [ConsentController::class, 'check']);
        Route::post('/consents', [ConsentController::class, 'store'])->middleware('throttle:30,1');
        Route::post('/consents/{id}/revoke', [ConsentController::class, 'revoke'])->middleware('throttle:30,1');

        Route::get('/clinical/records', [ClinicalStubController::class, 'index']);

        Route::prefix('portal')->group(function () {
            Route::get('/curriculum/progress', [CurriculumController::class, 'index']);
            Route::patch('/curriculum/progress', [CurriculumController::class, 'upsert'])
                ->middleware('throttle:60,1');

            Route::get('/documents', [DocumentController::class, 'index']);
            Route::post('/documents', [DocumentController::class, 'store'])
                ->middleware('throttle:20,1');
            Route::patch('/documents/{id}/status', [DocumentController::class, 'updateStatus'])
                ->middleware('throttle:30,1');
            Route::get('/documents/{id}/download', [DocumentController::class, 'download']);

            Route::get('/budget', [BudgetController::class, 'show']);
            Route::put('/budget', [BudgetController::class, 'upsert'])
                ->middleware('throttle:30,1');
            Route::get('/budget/ledger', [BudgetController::class, 'ledger']);

            Route::get('/board/meetings/upcoming', [BoardMeetingController::class, 'upcoming']);
            Route::post('/board/agora-token', [BoardMeetingController::class, 'agoraToken'])
                ->middleware('throttle:30,1');
            Route::get('/board/resolutions/active', [BoardResolutionController::class, 'active']);
            Route::post('/board/resolutions/{id}/vote', [BoardResolutionController::class, 'vote'])
                ->middleware('throttle:30,1');

            Route::get('/mentor/consent-status', MentorConsentStatusController::class);

            Route::post('/alerts/dispatch', [AlertDispatchController::class, 'dispatch'])
                ->middleware('throttle:20,1');
            Route::get('/alerts/recent', [AlertDispatchController::class, 'recent']);

            Route::get('/vendors', [VendorController::class, 'index']);
            Route::post('/vendors', [VendorController::class, 'store'])
                ->middleware('throttle:30,1');

            Route::get('/purchase-proposals', [PurchaseProposalController::class, 'index']);
            Route::post('/purchase-proposals', [PurchaseProposalController::class, 'store'])
                ->middleware('throttle:30,1');
            Route::patch('/purchase-proposals/{id}/status', [PurchaseProposalController::class, 'updateStatus'])
                ->middleware('throttle:30,1');

            Route::get('/journal/entries', [JournalController::class, 'index']);
            Route::post('/journal/entries', [JournalController::class, 'store'])
                ->middleware('throttle:40,1');
            Route::get('/journal/harm-keywords', [JournalController::class, 'keywords']);
            Route::post('/journal/harm-keywords', [JournalController::class, 'storeKeyword'])
                ->middleware('throttle:30,1');
            Route::delete('/journal/harm-keywords/{term}', [JournalController::class, 'destroyKeyword'])
                ->middleware('throttle:30,1');
            Route::get('/journal/digests', [JournalController::class, 'digests']);
            Route::post('/journal/digests', [JournalController::class, 'generateDigest'])
                ->middleware('throttle:20,1');

            Route::get('/family-support', [FamilySupportController::class, 'index']);
            Route::post('/family-support', [FamilySupportController::class, 'store'])
                ->middleware('throttle:30,1');

            Route::get('/employment', [EmploymentController::class, 'index']);
            Route::post('/employment', [EmploymentController::class, 'store'])
                ->middleware('throttle:30,1');

            Route::get('/safety/phase', [SafetyGpsController::class, 'showPhase']);
            Route::patch('/safety/phase', [SafetyGpsController::class, 'updatePhase'])
                ->middleware('throttle:30,1');
            Route::get('/safety/destinations', [SafetyGpsController::class, 'destinations']);
            Route::post('/safety/destinations', [SafetyGpsController::class, 'storeDestination'])
                ->middleware('throttle:30,1');
            Route::get('/safety/checkins', [SafetyGpsController::class, 'checkins']);
            Route::post('/safety/checkins', [SafetyGpsController::class, 'storeCheckin'])
                ->middleware('throttle:60,1');

            Route::post('/sync/bi-directional', [SyncController::class, 'biDirectional'])
                ->middleware('throttle:30,1');

            Route::get('/audit-logs', [AuditLogController::class, 'index']);

            Route::post('/privacy/anonymize', [PrivacyController::class, 'anonymize'])
                ->middleware('throttle:10,1');
            Route::post('/privacy/revoke-access', [PrivacyController::class, 'revokeAccess'])
                ->middleware('throttle:10,1');

            Route::get('/certificates', [CertificateController::class, 'show']);
            Route::post('/certificates', [CertificateController::class, 'issue'])
                ->middleware('throttle:20,1');
            Route::get('/certificates/{id}/download', [CertificateController::class, 'download']);

            Route::get('/partner-documents', [PartnerDocumentController::class, 'index']);
            Route::post('/partner-documents', [PartnerDocumentController::class, 'store'])
                ->middleware('throttle:30,1');

            Route::get('/badges', [BadgeController::class, 'index']);
            Route::post('/badges/share', [BadgeController::class, 'toggleShare'])
                ->middleware('throttle:30,1');

            Route::get('/coursework', [CourseworkController::class, 'index']);
            Route::post('/coursework/bulk-assign', [CourseworkController::class, 'bulkAssign'])
                ->middleware('throttle:20,1');

            Route::post('/transfers', [TransferController::class, 'store'])
                ->middleware('throttle:20,1');

            Route::get('/banking/status', [BankingController::class, 'status']);
            Route::post('/banking/plaid/link-token', [BankingController::class, 'createPlaidLink'])
                ->middleware('throttle:20,1');
            Route::post('/banking/dwolla/customers', [BankingController::class, 'createDwollaCustomer'])
                ->middleware('throttle:20,1');
        });

        Route::prefix('admin')->middleware('role:director')->group(function () {
            Route::patch('/site-settings', [SiteSettingsController::class, 'update'])
                ->middleware('throttle:30,1');
            Route::get('/ops-status', OpsStatusController::class);
        });
    });
});
