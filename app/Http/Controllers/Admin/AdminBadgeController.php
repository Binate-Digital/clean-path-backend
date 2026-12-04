<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Controller;
use App\Models\AchievementBadge;
use Illuminate\Http\Request;

class AdminBadgeController extends Controller
{
    use AppliesListFilters;

    public function index(Request $request)
    {
        $query = AchievementBadge::query()->with('user:id,name,full_name,email');
        $this->applySearch($query, $request, ['badge_key', 'badge_name']);
        $this->applyBoolFilter($query, $request, 'shared_to_feed');
        $this->applySort($query, $request, ['id', 'earned_at', 'shared_at', 'created_at'], 'earned_at');

        $badges = $query->paginate($this->perPage($request))->withQueryString();

        return view('admin.badges.index', compact('badges'));
    }
}
