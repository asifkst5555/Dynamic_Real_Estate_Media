<?php

namespace Tests\Feature;

use App\Models\BookingRequest;
use App\Models\Client;
use App\Models\ClientInvoice;
use App\Models\ClientMessage;
use App\Models\ClientProject;
use App\Models\ClientProjectMedia;
use App\Models\PanelNotification;
use App\Models\QuoteBuild;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DemoPlatformTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_shows_four_demo_cards_when_demo_mode_enabled(): void
    {
        config(['demo.enabled' => true]);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Explore as Admin')
            ->assertSee('Explore as Client')
            ->assertSee('Explore as Photographer')
            ->assertSee('Explore as Editor')
            ->assertSee(route('login.demo'), false);
    }

    public function test_login_page_hides_demo_cards_and_blocks_demo_login_when_disabled(): void
    {
        config(['demo.enabled' => false]);

        $this->get(route('login'))
            ->assertOk()
            ->assertDontSee('Explore as Admin')
            ->assertDontSee(route('login.demo'), false);

        $this->post(route('login.demo'), ['role' => 'admin'])
            ->assertForbidden();
    }

    public function test_all_four_demo_roles_authenticate_and_redirect_to_their_workspaces(): void
    {
        config(['demo.enabled' => true]);

        $expectations = [
            'admin' => ['email' => 'admin@dynamic.com', 'route' => 'admin.dashboard'],
            'client' => ['email' => 'client@dynamic.com', 'route' => 'user.dashboard'],
            'photographer' => ['email' => 'photographer@dynamic.com', 'route' => 'admin.projects.index'],
            'editor' => ['email' => 'editor@dynamic.com', 'route' => 'admin.media-delivery.index'],
        ];

        foreach ($expectations as $role => $expectation) {
            $response = $this->post(route('login.demo'), ['role' => $role]);

            $response->assertRedirect(route($expectation['route']));
            $this->assertAuthenticated();
            $this->assertSame($expectation['email'], auth()->user()?->email);

            $this->post(route('logout'))
                ->assertRedirect(route('home'));
            $this->assertGuest();
        }
    }

    public function test_demo_login_rejects_invalid_or_arbitrary_roles_and_enforces_rate_limit(): void
    {
        config(['demo.enabled' => true]);

        $this->from(route('login'))
            ->post(route('login.demo'), ['role' => 'superadmin'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('role');

        $this->assertGuest();

        for ($i = 0; $i < 10; $i++) {
            $this->post(route('login.demo'), ['role' => 'admin']);
            $this->post(route('logout'));
        }

        $this->post(route('login.demo'), ['role' => 'admin'])
            ->assertStatus(429);
    }

    public function test_demo_mode_blocks_sensitive_admin_actions_and_protects_demo_accounts(): void
    {
        config(['demo.enabled' => true]);
        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->where('email', 'admin@dynamic.com')->firstOrFail();
        $clientUser = User::query()->where('email', 'client@dynamic.com')->firstOrFail();
        $demoClient = Client::query()->where('email', 'client@dynamic.com')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.api-integrations.update'), [
                'stripe_secret_key' => 'sk_live_hacked',
            ])
            ->assertSessionHasErrors('api_integrations');

        $this->actingAs($admin)
            ->post(route('admin.system-health.backup-restore'), [
                'backup_file' => 'fake.sql',
            ])
            ->assertSessionHasErrors('backup');

        $this->actingAs($admin)
            ->post(route('admin.system-health.backup-now'))
            ->assertSessionHasErrors('backup');

        $this->actingAs($admin)
            ->get(route('admin.system-health.backup-download', ['file' => 'fake.sql']))
            ->assertSessionHasErrors('backup_file');

        $this->actingAs($admin)
            ->post(route('admin.users.update', $clientUser), [
                'name' => 'Tampered',
                'email' => 'tampered@example.com',
                'role' => 'admin',
            ])
            ->assertSessionHasErrors('user');

        $this->actingAs($admin)
            ->post(route('admin.users.delete', $clientUser))
            ->assertSessionHasErrors('user');

        $this->actingAs($admin)
            ->post(route('admin.clients.update', $demoClient), [
                'name' => 'Tampered Client',
                'email' => 'client@dynamic.com',
                'status' => 'blocked',
            ])
            ->assertSessionHasErrors('client');

        $this->actingAs($admin)
            ->post(route('admin.clients.delete', $demoClient))
            ->assertSessionHasErrors('client');

        $this->actingAs($admin)
            ->post(route('admin.clients.anonymize', $demoClient))
            ->assertSessionHasErrors('client');

        $this->assertSame('client', $clientUser->fresh()->role);
        $this->assertSame('active', $demoClient->fresh()->status);
    }

    public function test_modular_demo_seeders_are_idempotent_and_enforce_client_isolation(): void
    {
        config(['demo.enabled' => true]);
        Storage::fake('public');

        $this->seed(DatabaseSeeder::class);
        $countsFirstRun = [
            'users' => User::query()->count(),
            'clients' => Client::query()->count(),
            'projects' => ClientProject::query()->count(),
            'bookings' => BookingRequest::query()->count(),
            'quotes' => QuoteBuild::query()->count(),
            'invoices' => ClientInvoice::query()->count(),
            'media' => ClientProjectMedia::query()->count(),
            'messages' => ClientMessage::query()->count(),
            'notifications' => PanelNotification::query()->count(),
        ];

        $this->seed(DatabaseSeeder::class);

        $this->assertSame($countsFirstRun['users'], User::query()->count());
        $this->assertSame($countsFirstRun['clients'], Client::query()->count());
        $this->assertSame($countsFirstRun['projects'], ClientProject::query()->count());
        $this->assertSame($countsFirstRun['bookings'], BookingRequest::query()->count());
        $this->assertSame($countsFirstRun['quotes'], QuoteBuild::query()->count());
        $this->assertSame($countsFirstRun['invoices'], ClientInvoice::query()->count());
        $this->assertSame($countsFirstRun['media'], ClientProjectMedia::query()->count());
        $this->assertSame($countsFirstRun['messages'], ClientMessage::query()->count());
        $this->assertSame($countsFirstRun['notifications'], PanelNotification::query()->count());

        $clientUser = User::query()->where('email', 'client@dynamic.com')->firstOrFail();
        $otherProject = ClientProject::query()->where('title', '88 Bellevue Heights - Estate Premiere')->firstOrFail();
        $otherQuote = QuoteBuild::query()->where('quote_id', 'Q-DYNAMIC-DEMO-0003')->firstOrFail();
        $otherInvoice = ClientInvoice::query()->where('invoice_number', 'INV-DYNAMIC-DEMO-0003')->firstOrFail();

        $this->actingAs($clientUser)
            ->get(route('user.projects.show', $otherProject))
            ->assertForbidden();

        $this->actingAs($clientUser)
            ->get(route('user.quotes.show', $otherQuote))
            ->assertForbidden();

        $this->actingAs($clientUser)
            ->get(route('user.invoices.download', $otherInvoice))
            ->assertForbidden();

        $this->actingAs($clientUser)
            ->get(route('user.dashboard'))
            ->assertOk()
            ->assertSee('45 Kingsley Wharf - Signature Launch')
            ->assertDontSee('88 Bellevue Heights - Estate Premiere');
    }

    public function test_role_workspaces_media_delivery_messaging_and_notifications_work_end_to_end(): void
    {
        config(['demo.enabled' => true]);
        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->where('email', 'admin@dynamic.com')->firstOrFail();
        $clientUser = User::query()->where('email', 'client@dynamic.com')->firstOrFail();
        $photographer = User::query()->where('email', 'photographer@dynamic.com')->firstOrFail();
        $editor = User::query()->where('email', 'editor@dynamic.com')->firstOrFail();

        // Admin core CRM routes
        foreach ([
            'admin.dashboard',
            'admin.clients.index',
            'admin.projects.index',
            'admin.leads.index',
            'admin.booking-requests.index',
            'admin.service-requests.index',
            'admin.quotes.index',
            'admin.invoices.index',
            'admin.users.index',
            'admin.media-delivery.index',
            'admin.messages.index',
            'admin.reports.index',
            'admin.system-health.index',
        ] as $route) {
            $this->actingAs($admin)->get(route($route))->assertOk();
        }

        // Photographer workspace & RBAC isolation
        $this->actingAs($photographer)->get(route('admin.projects.index'))->assertOk()->assertSee('12 Aurora Tower - Skyline Collection');
        $this->actingAs($photographer)->get(route('admin.media-delivery.index'))->assertOk();
        $this->actingAs($photographer)->get(route('admin.messages.index'))->assertOk();
        $this->actingAs($photographer)->get(route('admin.leads.index'))->assertForbidden();
        $this->actingAs($photographer)->get(route('admin.invoices.index'))->assertForbidden();
        $this->actingAs($photographer)->get(route('admin.users.index'))->assertForbidden();

        // Editor workspace & RBAC isolation
        $this->actingAs($editor)->get(route('admin.media-delivery.index'))->assertOk()->assertSee('88 Bellevue Heights - Estate Premiere');
        $this->actingAs($editor)->get(route('admin.projects.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.messages.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.quotes.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.system-health.index'))->assertForbidden();

        // Unassigned project access blocked for photographer & editor
        $otherClient = Client::query()->where('email', 'repeat.client@dynamic-demo.test')->firstOrFail();
        $unassignedProject = ClientProject::query()->create([
            'client_id' => $otherClient->id,
            'title' => 'Unassigned Private Villa',
            'status' => 'accepted',
        ]);
        $this->actingAs($photographer)->get(route('admin.projects.workspace', $unassignedProject))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.projects.workspace', $unassignedProject))->assertForbidden();

        // Client media delivery: unpaid project locks download, paid project unlocks preview & ZIP download
        $unpaidProject = ClientProject::query()->where('title', '45 Kingsley Wharf - Signature Launch')->firstOrFail();
        $unpaidMedia = $unpaidProject->media()->where('type', 'image')->firstOrFail();
        $this->actingAs($clientUser)->get(route('user.projects.media.download', [$unpaidProject, $unpaidMedia]))->assertForbidden();
        $this->actingAs($clientUser)->get(route('user.projects.media.download-zip', $unpaidProject))->assertForbidden();

        $paidProject = ClientProject::query()->where('title', '240 Crescent Harbor - Loft Reveal')->firstOrFail();
        $paidMedia = $paidProject->media()->where('type', 'image')->firstOrFail();
        $this->actingAs($clientUser)->get(route('user.projects.media.preview', [$paidProject, $paidMedia]))->assertOk();
        $this->actingAs($clientUser)->get(route('user.projects.media.download', [$paidProject, $paidMedia]))->assertOk();
        $this->actingAs($clientUser)->get(route('user.projects.media.download-zip', $paidProject))->assertOk();

        // Notifications feed works for each role
        foreach ([$admin, $clientUser, $photographer, $editor] as $user) {
            $this->actingAs($user)
                ->getJson(route('notifications.feed'))
                ->assertOk()
                ->assertJsonStructure(['ok', 'unread_count', 'notifications']);
        }

        // Normal authentication works even when demo mode is disabled
        config(['demo.enabled' => false]);
        $this->post(route('logout'));
        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'client@dynamic.com',
                'password' => 'client@1234',
            ])
            ->assertRedirect(route('user.dashboard'));
        $this->assertAuthenticatedAs($clientUser);
    }

    public function test_demo_reset_rebuilds_demo_records_and_preserves_real_customer_data(): void
    {
        config(['demo.enabled' => true]);
        Storage::fake('public');

        $this->seed(DatabaseSeeder::class);

        $realUser = User::query()->create([
            'name' => 'Real Customer',
            'email' => 'real.customer@agency.test',
            'role' => 'client',
            'password' => 'RealCustomer#2026!',
        ]);

        $realClient = Client::query()->create([
            'user_id' => $realUser->id,
            'name' => 'Real Customer',
            'email' => 'real.customer@agency.test',
            'company' => 'Real Brokerage LLC',
            'status' => 'active',
        ]);

        $realProject = ClientProject::query()->create([
            'client_id' => $realClient->id,
            'title' => 'Real Customer Property',
            'status' => 'accepted',
        ]);

        $realInvoice = ClientInvoice::query()->create([
            'client_id' => $realClient->id,
            'client_project_id' => $realProject->id,
            'invoice_number' => 'INV-REAL-9001',
            'amount' => 1250.00,
            'amount_paid' => 0.00,
            'balance_due' => 1250.00,
            'currency' => 'USD',
            'status' => 'sent',
            'issued_at' => now()->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
        ]);

        // Mutate and delete demo records before reset
        ClientInvoice::query()->where('invoice_number', 'INV-DYNAMIC-DEMO-0001')->delete();
        ClientProject::query()->where('title', '45 Kingsley Wharf - Signature Launch')->update(['status' => 'complete']);

        $this->artisan('demo:reset')->assertSuccessful();

        $this->assertDatabaseHas('users', ['email' => 'admin@dynamic.com']);
        $this->assertDatabaseHas('users', ['email' => 'client@dynamic.com']);
        $this->assertDatabaseHas('users', ['email' => 'photographer@dynamic.com']);
        $this->assertDatabaseHas('users', ['email' => 'editor@dynamic.com']);
        $this->assertDatabaseHas('client_invoices', ['invoice_number' => 'INV-DYNAMIC-DEMO-0001']);
        $this->assertDatabaseHas('client_projects', [
            'title' => '45 Kingsley Wharf - Signature Launch',
            'status' => 'accepted',
        ]);

        // Real customer records remain completely intact
        $this->assertDatabaseHas('users', ['email' => 'real.customer@agency.test']);
        $this->assertDatabaseHas('clients', ['email' => 'real.customer@agency.test']);
        $this->assertDatabaseHas('client_projects', ['title' => 'Real Customer Property']);
        $this->assertDatabaseHas('client_invoices', ['invoice_number' => 'INV-REAL-9001']);
    }
}
