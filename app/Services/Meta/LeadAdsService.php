<?php

namespace App\Services\Meta;

use App\Models\Contact;
use App\Models\Lead;
use InvalidArgumentException;

class LeadAdsService extends MetaService
{
    protected function platform(): string
    {
        return 'lead_ads';
    }

    public function pageId(): ?string
    {
        return $this->connection->page_id;
    }

    public function fetchLead(string $leadgenId): array
    {
        $response = $this->graph()->get('/', ['leadgen_id' => $leadgenId]);
        $response->throw();

        return $response->json();
    }

    public function listForms(): array
    {
        $response = $this->graph()->get('/'.$this->connection->page_id.'/leadgen_forms');
        $response->throw();

        return $response->json('data', []);
    }

    public function listLeads(string $formId): array
    {
        $response = $this->graph()->get('/'.$formId.'/leads');
        $response->throw();

        return $response->json('data', []);
    }

    public function importLead(array $leadData, ?string $formId = null, ?string $pageId = null, ?string $adId = null): Lead
    {
        $leadgenId = (string) ($leadData['id'] ?? $leadData['leadgen_id'] ?? '');

        if ($leadgenId === '') {
            throw new InvalidArgumentException('Missing lead id in payload');
        }

        $fields = collect($leadData['field_data'] ?? [])
            ->mapWithKeys(fn (array $field) => [$field['name'] => $field['values'][0] ?? null]);

        $name = $fields->get('full_name')
            ?: trim(($fields->get('first_name') ?: '').' '.($fields->get('last_name') ?: ''));
        $email = $fields->get('email');
        $phone = $fields->get('phone_number') ?: $fields->get('phone');

        $contact = null;

        if ($phone || $email) {
            $contact = Contact::where(function ($query) use ($phone, $email) {
                if ($phone) {
                    $query->orWhere('phone', $phone);
                }

                if ($email) {
                    $query->orWhere('email', $email);
                }
            })->first();
        }

        if (! $contact) {
            $contact = Contact::create([
                'name' => $name ?: 'Facebook Lead',
                'phone' => $phone,
                'email' => $email,
            ]);
        }

        return Lead::updateOrCreate(
            ['source_id' => $leadgenId],
            [
                'contact_id' => $contact->id,
                'source' => 'facebook_lead_ads',
                'form_id' => $formId ?? $leadData['form_id'] ?? null,
                'page_id' => $pageId ?? $leadData['page_id'] ?? null,
                'ad_id' => $adId ?? $leadData['ad_id'] ?? null,
                'raw_payload' => $leadData,
            ]
        );
    }
}
