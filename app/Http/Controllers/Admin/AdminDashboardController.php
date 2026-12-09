<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\ContactMessage;
use App\Models\Donation;
use App\Models\EventItem;
use App\Models\PortalDocument;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $stats = Cache::remember('admin.dashboard.stats', 60, function () {
            return [
                'portalUsers' => User::query()->count(),
                'activePortalUsers' => User::query()->where('is_active', true)->count(),
                'admins' => Admin::query()->count(),
                'applications' => Schema::hasTable('applications') ? Application::query()->count() : 0,
                'contacts' => Schema::hasTable('contact_messages') ? ContactMessage::query()->count() : 0,
                'donations' => Schema::hasTable('donations') ? Donation::query()->count() : 0,
                'events' => Schema::hasTable('events') ? EventItem::query()->count() : 0,
                'documents' => Schema::hasTable('portal_documents') ? PortalDocument::query()->count() : 0,
                'auditLogs' => Schema::hasTable('audit_logs') ? AuditLog::query()->count() : 0,
            ];
        });

        $recentAudits = Cache::remember('admin.dashboard.recent_audits', 30, function () {
            if (! Schema::hasTable('audit_logs')) {
                return collect();
            }

            return AuditLog::query()
                ->select(['id', 'action_performed', 'actor_name', 'actor_role', 'timestamp_utc'])
                ->orderByDesc('timestamp_utc')
                ->orderByDesc('id')
                ->limit(8)
                ->get();
        });

        return view('admin.dashboard', [
            'admin' => $admin,
            'stats' => $stats,
            'recentAudits' => $recentAudits,
            'portalUser' => Auth::guard('web')->user(),
        ]);
    }
}
