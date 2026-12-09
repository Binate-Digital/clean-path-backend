<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AdminResponds;
use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AdminSettingController extends Controller
{
    use AdminResponds;

    public function index()
    {
        $settings = SiteSetting::query()->orderBy('key')->get();

        $board = SiteSetting::getValue('board_recruiting', ['status' => 'closed']);
        $hiring = SiteSetting::getValue('hiring_status', ['status' => 'not_hiring']);
        $stats = SiteSetting::getValue('public_stats', [
            'legacyStudents' => 0,
            'drugFreePct' => 0,
            'estYear' => (int) date('Y'),
            'supportHours' => '24/7',
        ]);

        return view('admin.settings.index', compact('settings', 'board', 'hiring', 'stats'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'board_recruiting' => 'required|in:open,closed',
            'hiring_status' => 'required|in:actively_hiring,not_hiring',
            'legacy_students' => 'required|integer|min:0|max:999999',
            'drug_free_pct' => 'required|integer|min:0|max:100',
            'est_year' => 'required|integer|min:1900|max:2100',
            'support_hours' => 'required|string|max:40',
        ]);

        SiteSetting::putValue('board_recruiting', ['status' => $validated['board_recruiting']]);
        SiteSetting::putValue('hiring_status', ['status' => $validated['hiring_status']]);
        SiteSetting::putValue('public_stats', [
            'legacyStudents' => (int) $validated['legacy_students'],
            'drugFreePct' => (int) $validated['drug_free_pct'],
            'estYear' => (int) $validated['est_year'],
            'supportHours' => $validated['support_hours'],
        ]);

        Cache::forget('public.stats');
        Cache::forget('public.site_status');

        return $this->adminSuccess($request, 'Site settings saved.');
    }
}
