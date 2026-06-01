<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class ContactController extends Controller
{
    public function index(Request $request): View
    {
        $query = Contact::latest();

        if ($request->get('filter') === 'unread') {
            $query->unread();
        } elseif ($request->get('filter') === 'read') {
            $query->read();
        }

        $contacts = $query->paginate(20)->withQueryString();
        $unreadCount = Contact::unread()->count();

        return view('agent.contacts.index', compact('contacts', 'unreadCount'));
    }

    public function show(Contact $contact): View
    {
        $contact->markAsRead();

        return view('agent.contacts.show', compact('contact'));
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        $contact->delete();

        return to_route('agent.contacts.index')
            ->with('success', 'Pesan berhasil dihapus.');
    }
}
