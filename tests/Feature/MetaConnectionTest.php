<?php

namespace Tests\Feature;

use App\Models\MetaConnection;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MetaConnectionTest extends TestCase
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

    public function test_admin_can_create_connection_and_token_is_encrypted(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.meta-connections.store'), [
            'platform' => 'whatsapp',
            'name' => 'Main WABA',
            'waba_id' => 'waba-1',
            'phone_number_id' => 'pn-1',
            'access_token' => 'secret-token-123',
            'active' => '1',
        ]);

        $response->assertRedirect(route('admin.meta-connections.index'));

        $connection = MetaConnection::first();
        $this->assertNotEquals('secret-token-123', $connection->getRawOriginal('access_token'));
        $this->assertEquals('secret-token-123', $connection->access_token);
        $this->assertTrue($connection->active);
    }

    public function test_active_for_returns_only_active_connection(): void
    {
        MetaConnection::create(['platform' => 'whatsapp', 'access_token' => 'a', 'active' => true]);
        MetaConnection::create(['platform' => 'whatsapp', 'access_token' => 'b', 'active' => false]);

        $this->assertEquals('a', MetaConnection::activeFor('whatsapp')->access_token);
        $this->assertNull(MetaConnection::activeFor('lead_ads'));
    }

    public function test_user_without_permission_cannot_manage_connections(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.meta-connections.index'))->assertForbidden();
    }

    public function test_update_keeps_token_when_left_empty(): void
    {
        $connection = MetaConnection::create([
            'platform' => 'whatsapp',
            'access_token' => 'original-token',
            'active' => true,
        ]);

        $this->actingAs($this->admin)->put(route('admin.meta-connections.update', $connection), [
            'platform' => 'whatsapp',
            'name' => 'Renamed',
            'active' => '1',
        ])->assertRedirect(route('admin.meta-connections.index'));

        $connection->refresh();
        $this->assertEquals('original-token', $connection->access_token);
        $this->assertEquals('Renamed', $connection->name);
    }
}
