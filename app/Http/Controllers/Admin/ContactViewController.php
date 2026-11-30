<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactViewController extends Controller
{
    public function index(Request $request)
    {
        if ($request->boolean('from_header')) {
            Contact::where('is_read', false)->update(['is_read' => true]);
        }

        $query = Contact::latest();

        if ($request->status === 'unread') {
            $query->where('is_read', false);
        } elseif ($request->status === 'read') {
            $query->where('is_read', true);
        }

        $contacts = $query->paginate(10)->withQueryString();

        return view('admin.contacts.index', compact('contacts'));
    }

    public function show(Contact $contact)
    {
        if (! $contact->is_read) {
            $contact->update(['is_read' => true]);
        }

        return view('admin.contacts.show', compact('contact'));
    }

    public function markAsRead(Contact $contact)
    {
        if (! $contact->is_read) {
            $contact->update(['is_read' => true]);
        }

        return response()->json([
            'success'      => true,
            'unread_count' => Contact::where('is_read', false)->count(),
        ]);
    }

    public function toggleRead(Contact $contact)
    {
        $contact->update([
            'is_read' => ! $contact->is_read,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Contact status updated successfully.');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();

        return redirect()
            ->route('admin.contacts.index')
            ->with('success', 'Contact message deleted successfully.');
    }
}
