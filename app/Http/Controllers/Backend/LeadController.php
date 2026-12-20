<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\LeadRequest;
use App\Models\Contact;
use App\Models\Lead;

class LeadController extends Controller
{
    public function index()
    {
        $leads = Lead::with('contact')->latest()->paginate(15);

        return view('backend.pages.leads.index', compact('leads'));
    }

    public function create()
    {
        return view('backend.pages.leads.form', [
            'lead' => new Lead,
            'contacts' => Contact::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(LeadRequest $request)
    {
        $lead = Lead::create($request->validated());

        $this->convertIfNeeded($lead);

        return redirect()->route('admin.leads.index')->with('success', 'Lead created.');
    }

    public function edit(Lead $lead)
    {
        return view('backend.pages.leads.form', [
            'lead' => $lead,
            'contacts' => Contact::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(LeadRequest $request, Lead $lead)
    {
        $lead->update($request->validated());

        $this->convertIfNeeded($lead);

        return redirect()->route('admin.leads.index')->with('success', 'Lead updated.');
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();

        return redirect()->route('admin.leads.index')->with('success', 'Lead deleted.');
    }

    private function convertIfNeeded(Lead $lead): void
    {
        if ($lead->status === 'converted' && ! $lead->client()->exists()) {
            $lead->client()->create(['contact_id' => $lead->contact_id]);
        }
    }
}
