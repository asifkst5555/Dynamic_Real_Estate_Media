<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthLoginFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_provisions_demo_accounts_when_database_is_empty(): void
    {
        config(['demo.enabled' => true]);

        $this->assertSame(0, User::query()->count());

        $this->get(route('login'))
            ->assertOk();

        $this->assertGreaterThan(0, User::query()->count());
        $this->assertDatabaseHas('users', [
            'email' => 'admin@dynamic.com',
            'role' => 'admin',
        ]);
    }

    public function test_demo_admin_can_log_in_after_auto_provisioning(): void
    {
        config(['demo.enabled' => true]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'admin@dynamic.com',
            'password' => 'admin@1234',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }
}
