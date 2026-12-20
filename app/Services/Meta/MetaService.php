<?php

namespace App\Services\Meta;

use App\Models\MetaConnection;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

abstract class MetaService
{
    protected MetaConnection $connection;

    abstract protected function platform(): string;

    public function __construct()
    {
        $connection = MetaConnection::activeFor($this->platform());

        if (! $connection || ! $connection->access_token) {
            throw new RuntimeException('No active Meta connection configured for '.$this->platform());
        }

        $this->connection = $connection;
    }

    protected function graph(): PendingRequest
    {
        return Http::baseUrl('https://graph.facebook.com/'.config('services.meta.graph_version'))
            ->withToken($this->connection->access_token);
    }
}
