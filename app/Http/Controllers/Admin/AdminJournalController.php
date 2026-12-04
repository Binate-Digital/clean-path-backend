<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Controller;
use App\Models\JournalEntry;
use Illuminate\Http\Request;

class AdminJournalController extends Controller
{
    use AppliesListFilters;

    public function index(Request $request)
    {
        $query = JournalEntry::query()->with('user:id,name,full_name,email');
        $this->applySearch($query, $request, ['mode', 'course_key']);
        $this->applyBoolFilter($query, $request, 'harm_flagged');
        $this->applyExactFilter($query, $request, 'mode');
        $this->applyExactFilter($query, $request, 'course_key');
        $this->applySort($query, $request, ['id', 'created_at', 'prayer_minutes'], 'id');

        $journals = $query->paginate($this->perPage($request))->withQueryString();

        return view('admin.journals.index', compact('journals'));
    }

    public function show(JournalEntry $journal)
    {
        $journal->load('user:id,name,full_name,email');

        return view('admin.journals.show', compact('journal'));
    }
}
