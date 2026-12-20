<?php

namespace Tests\Feature;

use App\Jobs\FetchLeadAd;
use App\Models\Contact;
use App\Models\Lead;
use App\Models\MetaConnection;
use App\Services\Meta\LeadAdsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class LeadAdsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('services.meta.lead_ads_verify_token', 'verify-leads');

        MetaConnection::create([
            'platform' => 'lead_ads',
            'access_token' => 'token-123',
            'page_id' => 'page-1',
            'active' => true,
        ]);
    }

    private function leadPayload(string $id = 'leadgen-1', string $email = 'jane@fb.com', string $phone = '15557654321'): array
    {
        return [
            'id' => $id,
            'field_data' => [
                ['name' => 'full_name', 'values' => ['Jane Facebook']],
                ['name' => 'email', 'values' => [$email]],
                ['name' => 'phone_number', 'values' => [$phone]],
            ],
        ];
    }

    public function test_webhook_verification_accepts_valid_token(): void
    {
        $this->get('/api/webhooks/meta/lead-ads?hub.mode=subscribe&hub.verify_token=verify-leads&hub.challenge=ch9')
            ->assertOk()
            ->assertContent('ch9');
    }

    public function test_webhook_verification_rejects_invalid_token(): void
    {
        $this->get('/api/webhooks/meta/lead-ads?hub.mode=subscribe&hub.verify_token=wrong&hub.challenge=ch9')
            ->assertForbidden();
    }

    public function test_leadgen_webhook_dispatches_fetch_job(): void
    {
        Queue::fake();

        $this->postJson('/api/webhooks/meta/lead-ads', [
            'entry' => [[
                'id' => 'page-1',
                'changes' => [[
                    'field_name' => 'leadgen',
                    'value' => ['leadgen_id' => 'leadgen-1', 'form_id' => 'form-1'],
                ]],
            ]],
        ])->assertOk();

        Queue::assertPushed(FetchLeadAd::class, fn (FetchLeadAd $job) => $job->leadgenId === 'leadgen-1'
            && $job->formId === 'form-1'
            && $job->pageId === 'page-1');
    }

    public function test_fetch_job_imports_lead_with_source_information(): void
    {
        Http::fake(['*' => Http::response($this->leadPayload(), 200)]);

        (new FetchLeadAd('leadgen-1', 'form-1', 'page-1', 'ad-1'))->handle(new LeadAdsService);

        $this->assertDatabaseHas('contacts', ['email' => 'jane@fb.com', 'name' => 'Jane Facebook']);
        $this->assertDatabaseHas('leads', [
            'source' => 'facebook_lead_ads',
            'source_id' => 'leadgen-1',
            'form_id' => 'form-1',
            'page_id' => 'page-1',
            'ad_id' => 'ad-1',
            'status' => 'new',
        ]);
    }

    public function test_import_is_idempotent_and_reuses_existing_contact(): void
    {
        $service = new LeadAdsService;

        $service->importLead($this->leadPayload(), 'form-1', 'page-1');
        $service->importLead($this->leadPayload(), 'form-1', 'page-1');

        $this->assertEquals(1, Lead::count());
        $this->assertEquals(1, Contact::count());

        Contact::create(['name' => 'Other', 'email' => 'other@fb.com']);
        $service->importLead($this->leadPayload('leadgen-2', 'other@fb.com', '15559998887'), 'form-1', 'page-1');

        $this->assertEquals(2, Contact::count());
        $this->assertEquals(2, Lead::count());
        $this->assertEquals(
            Contact::where('email', 'other@fb.com')->first()->id,
            Lead::where('source_id', 'leadgen-2')->first()->contact_id
        );
    }

    public function test_webhook_requires_valid_signature_when_app_secret_configured(): void
    {
        config()->set('services.meta.app_secret', 'test-secret');

        $content = json_encode(['entry' => []]);

        $this->call('POST', '/api/webhooks/meta/lead-ads', [], [], [], ['CONTENT_TYPE' => 'application/json'], $content)
            ->assertForbidden();

        $signature = 'sha256='.hash_hmac('sha256', $content, 'test-secret');

        $this->call('POST', '/api/webhooks/meta/lead-ads', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_HUB_SIGNATURE_256' => $signature,
        ], $content)->assertOk();
    }

    public function test_scheduled_sync_command_imports_form_leads(): void
    {
        Http::fake(function ($request) {
            if (str_contains($request->url(), 'leadgen_forms')) {
                return Http::response(['data' => [['id' => 'form-1']]], 200);
            }

            if (str_contains($request->url(), '/leads')) {
                return Http::response(['data' => [$this->leadPayload('leadgen-9')]], 200);
            }

            return Http::response([], 404);
        });

        $this->artisan('meta:sync-leads')->assertSuccessful();

        $this->assertDatabaseHas('leads', ['source_id' => 'leadgen-9', 'form_id' => 'form-1']);
    }
}
