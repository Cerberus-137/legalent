<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('contact.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $validated['user_id'] = auth()->id() ?? null;

        Contact::create($validated);

        return back()->with('success', 'Pesan Anda telah dikirim. Kami akan segera menghubungi Anda.');
    }

    public function dashboard(): View
    {
        $this->authorize('isAdmin');
        $contacts = Contact::orderBy('created_at', 'desc')->paginate(20);
        return view('contact.dashboard', compact('contacts'));
    }

    public function show($id): View
    {
        $this->authorize('isAdmin');
        $contact = Contact::findOrFail($id);
        $contact->update(['status' => 'read']);
        return view('contact.show', compact('contact'));
    }
}
