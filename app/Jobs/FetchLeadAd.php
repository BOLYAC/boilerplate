<?php

namespace App\Jobs;

use App\Services\Meta\LeadAdsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class FetchLeadAd implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;

    public $backoff = [10, 30];

    public function __construct(
        public string $leadgenId,
        public ?string $formId = null,
        public ?string $pageId = null,
        public ?string $adId = null,
    ) {
    }

    public function handle(LeadAdsService $service): void
    {
        $data = $service->fetchLead($this->leadgenId);

        $service->importLead($data, $this->formId, $this->pageId, $this->adId);
    }
}
