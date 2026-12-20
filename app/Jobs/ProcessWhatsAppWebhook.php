<?php

namespace App\Jobs;

use App\Models\Contact;
use App\Models\WhatsAppMessage;
use App\Services\Meta\WhatsAppService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessWhatsAppWebhook implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;

    public $backoff = [10, 30];

    public function __construct(public array $payload)
    {
    }

    public function handle(WhatsAppService $service): void
    {
        if (isset($this->payload['from'])) {
            $this->handleIncoming($service);
        } else {
            $this->handleStatusUpdate();
        }
    }

    private function handleStatusUpdate(): void
    {
        WhatsAppMessage::where('provider_message_id', $this->payload['id'] ?? null)
            ->update(['status' => $this->payload['status'] ?? null]);
    }

    private function handleIncoming(WhatsAppService $service): void
    {
        $from = $this->payload['from'];
        $digits = preg_replace('/\D/', '', $from);

        $contact = Contact::whereNotNull('phone')->get()
            ->first(fn (Contact $contact) => preg_replace('/\D/', '', $contact->phone) === $digits);

        if (! $contact) {
            $contact = Contact::create([
                'name' => $this->payload['profile_name'] ?: $from,
                'phone' => $from,
            ]);
        }

        $type = $this->payload['type'] ?? 'text';
        $body = $this->payload['text']['body'] ?? $this->payload['document']['filename'] ?? null;
        $mediaPath = null;

        if (in_array($type, ['image', 'document'], true) && ! empty($this->payload[$type]['id'])) {
            $mediaPath = $service->downloadMedia($this->payload[$type]['id']);
        }

        WhatsAppMessage::create([
            'contact_id' => $contact->id,
            'direction' => 'in',
            'type' => $type,
            'body' => $body,
            'media_path' => $mediaPath,
            'provider_message_id' => $this->payload['id'] ?? null,
            'status' => 'received',
        ]);
    }
}
