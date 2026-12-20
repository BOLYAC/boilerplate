<?php

namespace Tests\Feature;

use App\Jobs\ProcessWhatsAppWebhook;
use App\Jobs\SendWhatsAppMessage;
use App\Models\Contact;
use App\Models\MetaConnection;
use App\Models\WhatsAppMessage;
use App\Services\Meta\WhatsAppService;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class WhatsAppTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        config()->set('services.meta.whatsapp_verify_token', 'verify-me');

        MetaConnection::create([
            'platform' => 'whatsapp',
            'access_token' => 'token-123',
            'phone_number_id' => 'pn-1',
            'active' => true,
        ]);
    }

    public function test_webhook_verification_accepts_valid_token(): void
    {
        $this->get('/api/webhooks/meta/whatsapp?hub.mode=subscribe&hub.verify_token=verify-me&hub.challenge=ch123')
            ->assertOk()
            ->assertContent('ch123');
    }

    public function test_webhook_verification_rejects_invalid_token(): void
    {
        $this->get('/api/webhooks/meta/whatsapp?hub.mode=subscribe&hub.verify_token=wrong&hub.challenge=ch123')
            ->assertForbidden();
    }

    public function test_incoming_message_webhook_dispatches_job(): void
    {
        Queue::fake();

        $this->postJson('/api/webhooks/meta/whatsapp', [
            'entry' => [[
                'changes' => [[
                    'value' => [
                        'contacts' => [['profile' => ['name' => 'Jane']]],
                        'messages' => [[
                            'from' => '15551234567',
                            'id' => 'wamid.in1',
                            'type' => 'text',
                            'text' => ['body' => 'Hello'],
                        ]],
                    ],
                ]],
            ]],
        ])->assertOk();

        Queue::assertPushed(ProcessWhatsAppWebhook::class);
    }

    public function test_incoming_message_job_creates_contact_and_message(): void
    {
        (new ProcessWhatsAppWebhook([
            'from' => '15551234567',
            'id' => 'wamid.in1',
            'type' => 'text',
            'text' => ['body' => 'Hello'],
            'profile_name' => 'Jane',
        ]))->handle(new WhatsAppService);

        $this->assertDatabaseHas('contacts', ['phone' => '15551234567', 'name' => 'Jane']);
        $this->assertDatabaseHas('whatsapp_messages', [
            'direction' => 'in',
            'body' => 'Hello',
            'provider_message_id' => 'wamid.in1',
        ]);
    }

    public function test_existing_contact_is_matched_by_phone(): void
    {
        $contact = Contact::create(['name' => 'Existing', 'phone' => '+1 (555) 123-4567']);

        (new ProcessWhatsAppWebhook([
            'from' => '15551234567',
            'id' => 'wamid.in2',
            'type' => 'text',
            'text' => ['body' => 'Hi again'],
            'profile_name' => 'Other Name',
        ]))->handle(new WhatsAppService);

        $this->assertEquals(1, Contact::count());
        $message = WhatsAppMessage::where('provider_message_id', 'wamid.in2')->first();
        $this->assertEquals($contact->id, $message->contact_id);
    }

    public function test_status_update_job_marks_message_read(): void
    {
        $message = WhatsAppMessage::create([
            'direction' => 'out',
            'type' => 'text',
            'body' => 'Hello',
            'provider_message_id' => 'wamid.out1',
            'status' => 'sent',
        ]);

        (new ProcessWhatsAppWebhook(['id' => 'wamid.out1', 'status' => 'read']))
            ->handle(new WhatsAppService);

        $this->assertEquals('read', $message->fresh()->status);
    }

    public function test_send_job_delivers_text_message(): void
    {
        Http::fake(['*' => Http::response(['messages' => [['id' => 'wamid.sent1']]], 200)]);

        $contact = Contact::create(['name' => 'Jane', 'phone' => '15551234567']);
        $message = WhatsAppMessage::create([
            'contact_id' => $contact->id,
            'direction' => 'out',
            'type' => 'text',
            'body' => 'Hello there',
            'status' => 'queued',
        ]);

        (new SendWhatsAppMessage($message))->handle(new WhatsAppService);

        $message->refresh();
        $this->assertEquals('sent', $message->status);
        $this->assertEquals('wamid.sent1', $message->provider_message_id);

        Http::assertSent(fn ($request) => str_contains($request->url(), '/pn-1/messages')
            && $request['to'] === '15551234567'
            && $request['text']['body'] === 'Hello there');
    }

    public function test_admin_can_view_conversations(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('administrator');

        $contact = Contact::create(['name' => 'Jane', 'phone' => '15551234567']);
        WhatsAppMessage::create([
            'contact_id' => $contact->id,
            'direction' => 'in',
            'type' => 'text',
            'body' => 'Hi',
        ]);

        $this->actingAs($admin)->get(route('admin.whatsapp.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.whatsapp.show', $contact))->assertOk();
    }

    public function test_user_without_permission_cannot_open_whatsapp(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.whatsapp.index'))->assertForbidden();
    }
}
