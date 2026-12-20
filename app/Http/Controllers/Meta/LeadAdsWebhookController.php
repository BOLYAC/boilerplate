<?php

namespace App\Http\Controllers\Meta;

use App\Http\Controllers\Controller;
use App\Jobs\FetchLeadAd;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LeadAdsWebhookController extends Controller
{
    public function handle(Request $request)
    {
        if ($request->isMethod('get')) {
            $verified = $request->query('hub_mode') === 'subscribe'
                && hash_equals((string) config('services.meta.lead_ads_verify_token'), (string) $request->query('hub_verify_token'));

            if ($verified) {
                return response($request->query('hub_challenge'), 200);
            }

            return response('Forbidden', 403);
        }

        $secret = config('services.meta.app_secret');
        $signature = $request->header('X-Hub-Signature-256');

        if ($secret) {
            $expected = 'sha256='.hash_hmac('sha256', $request->getContent(), $secret);

            if (! $signature || ! hash_equals($expected, $signature)) {
                return response('Forbidden', 403);
            }
        }

        Log::info('Lead Ads webhook received', ['payload' => $request->all()]);

        foreach ($request->input('entry', []) as $entry) {
            foreach ($entry['changes'] ?? [] as $change) {
                $value = $change['value'] ?? [];

                if (($change['field_name'] ?? null) !== 'leadgen') {
                    continue;
                }

                $leadgenId = (string) ($value['leadgen_id'] ?? '');

                if ($leadgenId === '') {
                    continue;
                }

                FetchLeadAd::dispatch(
                    $leadgenId,
                    isset($value['form_id']) ? (string) $value['form_id'] : null,
                    isset($entry['id']) ? (string) $entry['id'] : null,
                    isset($value['ad_id']) ? (string) $value['ad_id'] : null,
                );
            }
        }

        return response('OK', 200);
    }
}
