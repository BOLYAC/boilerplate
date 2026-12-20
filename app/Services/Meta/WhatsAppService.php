<?php

namespace App\Services\Meta;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WhatsAppService extends MetaService
{
    protected function platform(): string
    {
        return 'whatsapp';
    }

    public function sendText(string $to, string $body): array
    {
        return $this->send($to, 'text', ['text' => ['body' => $body]]);
    }

    public function sendTemplate(string $to, string $name, string $language, ?array $components = null): array
    {
        return $this->send($to, 'template', ['template' => array_filter([
            'name' => $name,
            'language' => ['code' => $language],
            'components' => $components,
        ])]);
    }

    public function sendMedia(string $to, string $type, string $mediaId, ?string $caption = null): array
    {
        return $this->send($to, $type, [$type => array_filter(['id' => $mediaId, 'caption' => $caption])]);
    }

    public function uploadMedia(string $path, string $mimeType, ?string $fileName = null): string
    {
        $response = $this->graph()
            ->attach('file', fopen($path, 'r'), $fileName ?? basename($path))
            ->attach('type', $mimeType)
            ->post('/'.$this->connection->phone_number_id.'/media');

        $response->throw();

        return $response->json('id');
    }

    public function downloadMedia(string $mediaId): string
    {
        $response = $this->graph()->get('/'.$mediaId);
        $response->throw();

        $download = Http::withToken($this->connection->access_token)->get($response->json('url'));
        $download->throw();

        $name = basename(parse_url($response->json('url'), PHP_URL_PATH) ?: 'media');
        $path = 'meta/'.Str::uuid().'-'.$name;

        Storage::disk('public')->put($path, $download->body());

        return $path;
    }

    private function send(string $to, string $type, array $payload): array
    {
        $response = $this->graph()->post('/'.$this->connection->phone_number_id.'/messages', array_merge([
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $to,
            'type' => $type,
        ], $payload));

        $response->throw();

        return $response->json();
    }
}
