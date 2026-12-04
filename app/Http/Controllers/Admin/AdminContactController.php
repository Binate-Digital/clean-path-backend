<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AppliesListFilters;
use App\Http\Controllers\Admin\Concerns\AdminResponds;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminContactController extends Controller
{
    use AppliesListFilters;
    use AdminResponds;

    public const STATUSES = ['new', 'in_progress', 'resolved', 'archived'];

    public function index(Request $request)
    {
        $query = ContactMessage::query();
        $this->applySearch($query, $request, ['name', 'email', 'phone', 'message', 'routed_to_email']);
        $this->applyExactFilter($query, $request, 'subject');
        $this->applyExactFilter($query, $request, 'status');
        $this->applySort($query, $request, ['id', 'name', 'subject', 'status', 'created_at'], 'created_at');

        $contacts = $query->paginate($this->perPage($request))->withQueryString();

        return view('admin.contacts.index', [
            'contacts' => $contacts,
            'statuses' => self::STATUSES,
        ]);
    }

    public function show(ContactMessage $contact)
    {
        return view('admin.contacts.show', ['contact' => $contact]);
    }

    public function update(Request $request, ContactMessage $contact)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
        ]);

        $contact->update($validated);

        return $this->adminSuccess($request, 'Contact message updated.');
    }
}
