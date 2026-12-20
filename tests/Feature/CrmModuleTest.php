<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\Lead;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrmModuleTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->admin = User::factory()->create();
        $this->admin->assignRole('administrator');
    }

    public function test_admin_can_view_contacts(): void
    {
        $this->actingAs($this->admin)->get(route('admin.contacts.index'))->assertOk();
    }

    public function test_user_without_permission_cannot_view_contacts(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.contacts.index'))->assertForbidden();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.contacts.index'))->assertRedirect(route('login'));
    }

    public function test_admin_can_create_contact(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.contacts.store'), [
            'name' => 'Jane Doe',
            'phone' => '+15551234567',
            'email' => 'jane@example.com',
        ]);

        $response->assertRedirect(route('admin.contacts.index'));
        $this->assertDatabaseHas('contacts', ['email' => 'jane@example.com']);
    }

    public function test_converting_lead_creates_client(): void
    {
        $contact = Contact::create(['name' => 'Jane Doe']);

        $response = $this->actingAs($this->admin)->post(route('admin.leads.store'), [
            'contact_id' => $contact->id,
            'status' => 'converted',
        ]);

        $response->assertRedirect(route('admin.leads.index'));

        $lead = Lead::first();
        $this->assertNotNull($lead->client);
        $this->assertDatabaseHas('clients', ['lead_id' => $lead->id, 'contact_id' => $contact->id]);
    }

    public function test_duplicate_source_id_is_rejected(): void
    {
        $contact = Contact::create(['name' => 'Jane Doe']);
        Lead::create(['contact_id' => $contact->id, 'source' => 'facebook_lead_ads', 'source_id' => '123']);

        $response = $this->actingAs($this->admin)->post(route('admin.leads.store'), [
            'contact_id' => $contact->id,
            'status' => 'new',
            'source_id' => '123',
        ]);

        $response->assertSessionHasErrors('source_id');
    }
}
