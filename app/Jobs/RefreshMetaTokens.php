<?php

namespace App\Jobs;

use App\Models\MetaConnection;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RefreshMetaTokens implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;

    public function handle(): void
    {
        if (! config('services.meta.app_id') || ! config('services.meta.app_secret')) {
            return;
        }

        MetaConnection::whereNotNull('access_token')
            ->whereNotNull('token_expires_at')
            ->get()
            ->each(function (MetaConnection $connection) {
                if ($connection->token_expires_at->gt(now()->addDays(7))) {
                    return;
                }

                $response = Http::asForm()->post(
                    'https://graph.facebook.com/'.config('services.meta.graph_version').'/oauth/access_token',
                    [
                        'grant_type' => 'fb_exchange_token',
                        'client_id' => config('services.meta.app_id'),
                        'client_secret' => config('services.meta.app_secret'),
                        'fb_exchange_token' => $connection->access_token,
                    ]
                );

                if ($response->successful() && ! empty($response->json('access_token'))) {
                    $connection->update([
                        'access_token' => $response->json('access_token'),
                        'token_expires_at' => now()->addSeconds($response->json('expires_in', 5184000)),
                    ]);
                } else {
                    Log::error('Meta token refresh failed', [
                        'connection_id' => $connection->id,
                        'response' => $response->body(),
                    ]);
                }
            });
    }
}
