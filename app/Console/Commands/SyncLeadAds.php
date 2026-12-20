<?php

namespace App\Console\Commands;

use App\Services\Meta\LeadAdsService;
use Illuminate\Console\Command;
use RuntimeException;

class SyncLeadAds extends Command
{
    protected $signature = 'meta:sync-leads';

    protected $description = 'Synchronize leads from the active Facebook Lead Ads connection';

    public function handle(): int
    {
        try {
            $service = app(LeadAdsService::class);
        } catch (RuntimeException $exception) {
            $this->warn($exception->getMessage());

            return self::SUCCESS;
        }

        $imported = 0;

        foreach ($service->listForms() as $form) {
            foreach ($service->listLeads($form['id']) as $lead) {
                $service->importLead($lead, $form['id'], $service->pageId());
                $imported++;
            }
        }

        $this->info("Imported {$imported} leads.");

        return self::SUCCESS;
    }
}
