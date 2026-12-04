<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Controller;
use App\Models\CourseworkAssignment;
use Illuminate\Http\Request;

class AdminCourseworkController extends Controller
{
    use AppliesListFilters;

    public function index(Request $request)
    {
        $query = CourseworkAssignment::query()->with(['user:id,name,full_name,email', 'assignedBy:id,name,full_name']);
        $this->applySearch($query, $request, ['course_title', 'course_key', 'status']);
        $this->applyExactFilter($query, $request, 'status');
        $this->applySort($query, $request, ['id', 'due_on', 'progress_pct', 'created_at'], 'due_on');

        $assignments = $query->paginate($this->perPage($request))->withQueryString();

        return view('admin.coursework.index', compact('assignments'));
    }
}
