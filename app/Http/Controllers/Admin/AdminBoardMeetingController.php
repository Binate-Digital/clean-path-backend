<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Controller;
use App\Models\BoardMeeting;
use Illuminate\Http\Request;

class AdminBoardMeetingController extends Controller
{
    use AppliesListFilters;

    public function index(Request $request)
    {
        $query = BoardMeeting::query();
        $this->applySearch($query, $request, ['title', 'agenda', 'video_provider', 'agora_channel']);
        $this->applyBoolFilter($query, $request, 'is_active');
        $this->applySort($query, $request, ['id', 'title', 'scheduled_at', 'created_at'], 'scheduled_at');

        $meetings = $query->paginate($this->perPage($request))->withQueryString();

        return view('admin.board-meetings.index', compact('meetings'));
    }

    public function show(BoardMeeting $board_meeting)
    {
        return view('admin.board-meetings.show', ['meeting' => $board_meeting]);
    }
}
