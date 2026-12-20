<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::withCount('leads')->latest()->paginate(15);

        return view('backend.pages.contacts.index', compact('contacts'));
    }

    public function create()
    {
        return view('backend.pages.contacts.form', ['contact' => new Contact]);
    }

    public function store(ContactRequest $request)
    {
        Contact::create($request->validated());

        return redirect()->route('admin.contacts.index')->with('success', 'Contact created.');
    }

    public function edit(Contact $contact)
    {
        return view('backend.pages.contacts.form', compact('contact'));
    }

    public function update(ContactRequest $request, Contact $contact)
    {
        $contact->update($request->validated());

        return redirect()->route('admin.contacts.index')->with('success', 'Contact updated.');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();

        return redirect()->route('admin.contacts.index')->with('success', 'Contact deleted.');
    }
}
