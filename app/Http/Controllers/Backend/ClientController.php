<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClientRequest;
use App\Models\Client;
use App\Models\Contact;
use App\Models\Lead;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::with(['contact', 'lead'])->latest()->paginate(15);

        return view('backend.pages.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('backend.pages.clients.form', [
            'client' => new Client,
            'contacts' => Contact::orderBy('name')->get(['id', 'name']),
            'leads' => Lead::with('contact')->get(),
        ]);
    }

    public function store(ClientRequest $request)
    {
        Client::create($request->validated());

        return redirect()->route('admin.clients.index')->with('success', 'Client created.');
    }

    public function edit(Client $client)
    {
        return view('backend.pages.clients.form', [
            'client' => $client,
            'contacts' => Contact::orderBy('name')->get(['id', 'name']),
            'leads' => Lead::with('contact')->get(),
        ]);
    }

    public function update(ClientRequest $request, Client $client)
    {
        $client->update($request->validated());

        return redirect()->route('admin.clients.index')->with('success', 'Client updated.');
    }

    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()->route('admin.clients.index')->with('success', 'Client deleted.');
    }
}
