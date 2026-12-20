<?php

namespace App\Jobs;

use App\Models\WhatsAppMessage;
use App\Services\Meta\WhatsAppService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class SendWhatsAppMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;

    public $backoff = [10, 30];

    public function __construct(public WhatsAppMessage $message)
    {
    }

    public function handle(WhatsAppService $service): void
    {
        $to = $this->message->contact?->phone;

        if (! $to) {
            $this->message->update(['status' => 'failed']);

            return;
        }

        try {
            $type = $this->message->type;

            if ($type === 'text') {
                $result = $service->sendText($to, $this->message->body);
            } elseif ($type === 'template') {
                $result = $service->sendTemplate(
                    $to,
                    $this->message->template_name,
                    $this->message->template_language,
                    $this->message->template_components
                );
            } else {
                $mediaId = $service->uploadMedia(
                    Storage::disk('public')->path($this->message->media_path),
                    Storage::disk('public')->mimeType($this->message->media_path),
                    basename($this->message->media_path)
                );

                $result = $service->sendMedia($to, $type, $mediaId, $this->message->body);
            }

            $this->message->update([
                'provider_message_id' => $result['messages'][0]['id'] ?? null,
                'status' => 'sent',
            ]);
        } catch (Throwable $exception) {
            $this->message->update(['status' => 'failed']);

            Log::error('WhatsApp send failed', [
                'message_id' => $this->message->id,
                'error' => $exception->getMessage(),
            ]);

            throw $exception;
        }
    }
}
