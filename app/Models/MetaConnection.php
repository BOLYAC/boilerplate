<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetaConnection extends Model
{
    public const PLATFORMS = ['whatsapp', 'lead_ads'];

    protected $fillable = [
        'platform', 'name', 'page_id', 'waba_id', 'phone_number_id',
        'access_token', 'token_expires_at', 'active',
    ];

    protected $casts = [
        'access_token' => 'encrypted',
        'token_expires_at' => 'datetime',
        'active' => 'boolean',
    ];

    public static function activeFor(string $platform): ?self
    {
        return static::where('platform', $platform)->where('active', true)->latest('id')->first();
    }
}
