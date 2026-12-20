<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Jobs\SendWhatsAppMessage;
use App\Models\Contact;
use App\Models\WhatsAppMessage;
use Illuminate\Http\Request;

class WhatsAppController extends Controller
{
    public function index()
    {
        $contacts = Contact::has('whatsappMessages')
            ->withCount('whatsappMessages')
            ->with(['whatsappMessages' => fn ($query) => $query->latest()->limit(1)])
            ->get()
            ->sortByDesc(fn (Contact $contact) => $contact->whatsappMessages->first()?->created_at)
            ->values();

        return view('backend.pages.whatsapp.index', compact('contacts'));
    }

    public function show(Contact $contact)
    {
        $messages = WhatsAppMessage::where('contact_id', $contact->id)->oldest()->get();
        $leads = $contact->leads()->get(['id', 'status', 'source']);

        return view('backend.pages.whatsapp.show', compact('contact', 'messages', 'leads'));
    }

    public function send(Request $request, Contact $contact)
    {
        $data = $request->validate([
            'type' => ['required', 'in:text,image,document,template'],
            'body' => ['nullable', 'string', 'required_if:type,text'],
            'media' => ['nullable', 'file', 'max:10240', 'required_if:type,image,document'],
            'template_name' => ['nullable', 'string', 'required_if:type,template'],
            'template_language' => ['nullable', 'string', 'required_if:type,template'],
            'template_components' => ['nullable', 'json'],
            'lead_id' => ['nullable', 'exists:leads,id'],
        ]);

        $mediaPath = isset($data['media'])
            ? $request->file('media')->store('whatsapp', 'public')
            : null;

        $message = WhatsAppMessage::create([
            'contact_id' => $contact->id,
            'lead_id' => $data['lead_id'] ?? null,
            'direction' => 'out',
            'type' => $data['type'],
            'body' => $data['body'] ?? null,
            'media_path' => $mediaPath,
            'template_name' => $data['template_name'] ?? null,
            'template_language' => $data['template_language'] ?? null,
            'template_components' => isset($data['template_components']) ? json_decode($data['template_components'], true) : null,
            'status' => 'queued',
        ]);

        SendWhatsAppMessage::dispatch($message);

        return redirect()->route('admin.whatsapp.show', $contact)->with('success', 'Message queued.');
    }
}
