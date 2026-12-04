<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Controller;
use App\Models\CompletionCertificate;
use Illuminate\Http\Request;

class AdminCertificateController extends Controller
{
    use AppliesListFilters;

    public function index(Request $request)
    {
        $query = CompletionCertificate::query()->with(['user:id,name,full_name,email', 'issuedBy:id,name,full_name']);
        $this->applySearch($query, $request, ['certificate_no', 'program_label', 'recipient_name', 'status']);
        $this->applyExactFilter($query, $request, 'status');
        $this->applySort($query, $request, ['id', 'issued_on', 'created_at'], 'issued_on');

        $certificates = $query->paginate($this->perPage($request))->withQueryString();

        return view('admin.certificates.index', compact('certificates'));
    }
}
