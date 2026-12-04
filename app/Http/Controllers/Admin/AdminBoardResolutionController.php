<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Controller;
use App\Models\BoardResolution;
use Illuminate\Http\Request;

class AdminBoardResolutionController extends Controller
{
    use AppliesListFilters;

    public function index(Request $request)
    {
        $query = BoardResolution::query()->withCount('votes');
        $this->applySearch($query, $request, ['code', 'title', 'summary', 'status']);
        $this->applyExactFilter($query, $request, 'status');
        $this->applyBoolFilter($query, $request, 'is_active');
        $this->applySort($query, $request, ['id', 'code', 'title', 'opens_at', 'closes_at'], 'id');

        $resolutions = $query->paginate($this->perPage($request))->withQueryString();

        return view('admin.board-resolutions.index', compact('resolutions'));
    }

    public function show(BoardResolution $board_resolution)
    {
        $board_resolution->load(['votes.user:id,name,full_name,email']);

        return view('admin.board-resolutions.show', ['resolution' => $board_resolution]);
    }
}
