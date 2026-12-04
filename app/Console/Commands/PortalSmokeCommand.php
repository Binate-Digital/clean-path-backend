<?php

namespace App\Console\Commands;

use App\Models\BoardResolution;
use App\Models\HarmKeyword;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

class PortalSmokeCommand extends Command
{
    protected $signature = 'portal:smoke';

    protected $description = 'Run Clean Pathways Module smoke checks (DB, demo users, critical tables/routes)';

    public function handle(): int
    {
        $failed = 0;

        $this->info('Clean Pathways portal smoke');
        $this->newLine();

        try {
            DB::connection()->getPdo();
            $this->line('[OK] Database connection');
        } catch (\Throwable $e) {
            $this->error('[FAIL] Database: '.$e->getMessage());
            $failed++;
        }

        $requiredTables = [
            'users',
            'audit_logs',
            'site_settings',
            'board_resolutions',
            'journal_entries',
            'harm_keywords',
            'vendors',
            'geofence_destinations',
            'completion_certificates',
            'partner_documents',
            'achievement_badges',
            'coursework_assignments',
            'banking_link_sessions',
        ];

        foreach ($requiredTables as $table) {
            if (Schema::hasTable($table)) {
                $this->line("[OK] table {$table}");
            } else {
                $this->error("[FAIL] missing table {$table}");
                $failed++;
            }
        }

        $demoEmails = [
            'director@cleanpathways.com',
            'staff@cleanpathways.com',
            'board@cleanpathways.com',
            'mentor@cleanpathways.com',
            'student@cleanpathways.com',
            'partner@cleanpathways.com',
            'probation@cleanpathways.com',
        ];

        foreach ($demoEmails as $email) {
            $user = User::query()->where('email', $email)->first();
            if ($user && $user->is_active) {
                $this->line("[OK] demo user {$email} ({$user->role})");
            } else {
                $this->error("[FAIL] demo user {$email}");
                $failed++;
            }
        }

        $seedChecks = [
            'active board resolution' => BoardResolution::query()->where('is_active', true)->exists(),
            'harm keywords' => HarmKeyword::query()->where('is_active', true)->exists(),
            'vendors' => Vendor::query()->where('is_active', true)->exists(),
        ];

        foreach ($seedChecks as $label => $ok) {
            if ($ok) {
                $this->line("[OK] seed {$label}");
            } else {
                $this->warn("[WARN] seed {$label} empty — run PortalCoreSeeder");
            }
        }

        $criticalRoutes = [
            'api/v1/public/health',
            'api/v1/public/stats',
            'api/v1/portal/budget',
            'api/v1/portal/journal/entries',
            'api/v1/portal/safety/phase',
            'api/v1/admin/ops-status',
        ];

        $routeUris = collect(Route::getRoutes())->map(fn ($r) => $r->uri())->all();
        foreach ($criticalRoutes as $uri) {
            if (in_array($uri, $routeUris, true)) {
                $this->line("[OK] route {$uri}");
            } else {
                $this->error("[FAIL] route missing {$uri}");
                $failed++;
            }
        }

        $this->newLine();
        if ($failed === 0) {
            $this->info('Smoke passed.');

            return self::SUCCESS;
        }

        $this->error("Smoke failed with {$failed} error(s).");

        return self::FAILURE;
    }
}
