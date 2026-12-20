<?php

namespace Tests\Feature;

use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class FailedJobsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_admin_can_view_failed_jobs(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('administrator');

        DB::table('failed_jobs')->insert([
            'connection' => 'database',
            'queue' => 'default',
            'payload' => '{}',
            'exception' => "RuntimeException: Meta send failed\nstack trace",
            'failed_at' => now(),
        ]);

        $this->actingAs($admin)->get(route('admin.failed-jobs.index'))
            ->assertOk()
            ->assertSee('Meta send failed');
    }

    public function test_user_without_permission_cannot_view_failed_jobs(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.failed-jobs.index'))->assertForbidden();
    }
}
