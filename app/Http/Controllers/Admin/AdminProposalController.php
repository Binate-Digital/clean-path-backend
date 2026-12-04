<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Admin\Concerns\AdminResponds;
use App\Http\Controllers\Controller;
use App\Models\PurchaseProposal;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminProposalController extends Controller
{
    use AppliesListFilters;
    use AdminResponds;

    public const STATUSES = ['pending', 'approved', 'rejected'];

    public function index(Request $request)
    {
        $query = PurchaseProposal::query()->with(['submittedBy:id,name,full_name,email', 'vendor:id,name']);
        $this->applySearch($query, $request, ['title', 'vendor_name', 'funding_source', 'justification']);
        $this->applyExactFilter($query, $request, 'status');
        $this->applyExactFilter($query, $request, 'urgency');
        $this->applySort($query, $request, ['id', 'title', 'amount_cents', 'status', 'created_at'], 'id');

        $proposals = $query->paginate($this->perPage($request))->withQueryString();

        return view('admin.proposals.index', [
            'proposals' => $proposals,
            'statuses' => self::STATUSES,
        ]);
    }

    public function show(PurchaseProposal $proposal)
    {
        $proposal->load(['submittedBy:id,name,full_name,email', 'reviewedBy:id,name,full_name,email', 'vendor:id,name']);

        return view('admin.proposals.show', compact('proposal'));
    }

    public function update(Request $request, PurchaseProposal $proposal)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
        ]);

        $proposal->update([
            'status' => $validated['status'],
            'reviewed_at' => now(),
        ]);

        return $this->adminSuccess($request, 'Proposal status updated.');
    }
}
