<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\Request;

class AdminDonationController extends Controller
{
    use AppliesListFilters;

    public function index(Request $request)
    {
        $query = Donation::query();
        $this->applySearch($query, $request, ['full_name', 'email', 'receipt_number', 'external_txn_id']);
        $this->applyExactFilter($query, $request, 'status');
        $this->applyExactFilter($query, $request, 'payment_gateway');
        $this->applyBoolFilter($query, $request, 'is_recurring');
        $this->applySort($query, $request, ['id', 'amount', 'status', 'created_at', 'full_name'], 'created_at');

        $donations = $query->paginate($this->perPage($request))->withQueryString();

        return view('admin.donations.index', compact('donations'));
    }

    public function show(Donation $donation)
    {
        return view('admin.donations.show', compact('donation'));
    }
}
