<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Admin\Concerns\AdminResponds;
use App\Http\Controllers\Controller;
use App\Models\PortalDocument;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminDocumentController extends Controller
{
    use AppliesListFilters;
    use AdminResponds;

    public const STATUSES = ['pending_review', 'verified', 'rejected'];

    public function index(Request $request)
    {
        $query = PortalDocument::query()->with(['user:id,name,full_name,email']);
        $this->applySearch($query, $request, ['title', 'category', 'original_filename']);
        $this->applyExactFilter($query, $request, 'status');
        $this->applyExactFilter($query, $request, 'category');
        $this->applySort($query, $request, ['id', 'title', 'status', 'created_at'], 'id');

        $documents = $query->paginate($this->perPage($request))->withQueryString();

        return view('admin.documents.index', [
            'documents' => $documents,
            'statuses' => self::STATUSES,
        ]);
    }

    public function show(PortalDocument $document)
    {
        $document->load(['user:id,name,full_name,email', 'reviewer:id,name,full_name,email']);

        return view('admin.documents.show', compact('document'));
    }

    public function update(Request $request, PortalDocument $document)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
        ]);

        $document->update([
            'status' => $validated['status'],
            'reviewed_at' => now(),
        ]);

        return $this->adminSuccess($request, 'Document status updated.');
    }
}
