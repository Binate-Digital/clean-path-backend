<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AdminAuditLogController extends Controller
{
    use AppliesListFilters;

    public function index(Request $request)
    {
        $query = AuditLog::query();
        $this->applySearch($query, $request, ['actor_name', 'action_performed', 'target_resource', 'client_ip', 'actor_role']);
        $this->applyExactFilter($query, $request, 'category');
        $this->applyExactFilter($query, $request, 'status');
        $this->applySort($query, $request, ['id', 'timestamp_utc', 'category', 'status'], 'timestamp_utc');

        if ($from = $request->input('from')) {
            $query->whereDate('timestamp_utc', '>=', $from);
        }
        if ($to = $request->input('to')) {
            $query->whereDate('timestamp_utc', '<=', $to);
        }

        $logs = $query
            ->select([
                'id',
                'timestamp_utc',
                'actor_name',
                'actor_role',
                'category',
                'action_performed',
                'target_resource',
                'client_ip',
                'status',
            ])
            ->paginate($this->perPage($request))
            ->withQueryString();

        $categories = Cache::remember('admin.audit_log.categories', 300, function () {
            return AuditLog::query()
                ->whereNotNull('category')
                ->where('category', '!=', '')
                ->distinct()
                ->orderBy('category')
                ->pluck('category');
        });

        return view('admin.audit-logs.index', compact('logs', 'categories'));
    }
}
