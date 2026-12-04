<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Controller;
use App\Models\PartnerDocument;
use Illuminate\Http\Request;

class AdminPartnerDocumentController extends Controller
{
    use AppliesListFilters;

    public function index(Request $request)
    {
        $query = PartnerDocument::query()->with([
            'uploadedBy:id,name,full_name,email',
            'resident:id,name,full_name,email',
        ]);
        $this->applySearch($query, $request, ['title', 'partner_label', 'status', 'original_filename']);
        $this->applyExactFilter($query, $request, 'status');
        $this->applySort($query, $request, ['id', 'title', 'created_at'], 'id');

        $documents = $query->paginate($this->perPage($request))->withQueryString();

        return view('admin.partner-documents.index', compact('documents'));
    }
}
