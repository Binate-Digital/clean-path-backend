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
use Illuminate\Support\Facades\Schema;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $stats = [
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

        $recentAudits = Schema::hasTable('audit_logs')
            ? AuditLog::query()->orderByDesc('timestamp_utc')->orderByDesc('id')->limit(8)->get()
            : collect();

        return view('admin.dashboard', [
            'admin' => $admin,
            'stats' => $stats,
            'recentAudits' => $recentAudits,
            'portalUser' => Auth::guard('web')->user(),
        ]);
    }
}
