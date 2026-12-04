<?php

namespace App\Providers;

use App\Models\ContactMessage;
use App\Models\EventItem;
use App\Models\JournalEntry;
use App\Models\PortalAlert;
use App\Models\PortalDocument;
use App\Models\PurchaseProposal;
use App\Models\ResourceItem;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $appUrl = config('app.url');

        // Needed when staging is served from a subdirectory (/clean-path-backend/public).
        if (is_string($appUrl) && $appUrl !== '') {
            URL::forceRootUrl(rtrim($appUrl, '/'));

            if (str_starts_with($appUrl, 'https://')) {
                URL::forceScheme('https');
            }
        }

        // Admin panel route params that don't match model class names 1:1.
        Route::bind('event', fn (string $value) => EventItem::query()->findOrFail($value));
        Route::bind('resource', fn (string $value) => ResourceItem::query()->findOrFail($value));
        Route::bind('contact', fn (string $value) => ContactMessage::query()->findOrFail($value));
        Route::bind('document', fn (string $value) => PortalDocument::query()->findOrFail($value));
        Route::bind('proposal', fn (string $value) => PurchaseProposal::query()->findOrFail($value));
        Route::bind('alert', fn (string $value) => PortalAlert::query()->findOrFail($value));
        Route::bind('journal', fn (string $value) => JournalEntry::query()->findOrFail($value));
    }
}

