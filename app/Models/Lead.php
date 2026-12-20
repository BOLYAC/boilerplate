<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Lead extends Model
{
    public const STATUSES = ['new', 'contacted', 'qualified', 'converted', 'lost'];

    protected $fillable = [
        'contact_id', 'status', 'source', 'source_id', 'campaign_id',
        'adset_id', 'ad_id', 'form_id', 'page_id', 'raw_payload',
    ];

    protected $casts = [
        'raw_payload' => 'array',
    ];

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function client(): HasOne
    {
        return $this->hasOne(Client::class);
    }
}
