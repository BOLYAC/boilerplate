<?php

namespace App\Http\Controllers\Meta;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessWhatsAppWebhook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WhatsAppWebhookController extends Controller
{
    public function handle(Request $request)
    {
        if ($request->isMethod('get')) {
            $verified = $request->query('hub_mode') === 'subscribe'
                && hash_equals((string) config('services.meta.whatsapp_verify_token'), (string) $request->query('hub_verify_token'));

            if ($verified) {
                return response($request->query('hub_challenge'), 200);
            }

            return response('Forbidden', 403);
        }

        Log::info('WhatsApp webhook received', ['payload' => $request->all()]);

        foreach ($request->input('entry', []) as $entry) {
            foreach ($entry['changes'] ?? [] as $change) {
                $value = $change['value'] ?? [];

                foreach ($value['messages'] ?? [] as $message) {
                    ProcessWhatsAppWebhook::dispatch(array_merge($message, [
                        'profile_name' => $value['contacts'][0]['profile']['name'] ?? null,
                    ]));
                }

                foreach ($value['statuses'] ?? [] as $status) {
                    ProcessWhatsAppWebhook::dispatch($status);
                }
            }
        }

        return response('OK', 200);
    }
}
