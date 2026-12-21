<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\ClientInvoice;
use App\Models\ClientProject;
use App\Models\ClientProjectAssignment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUiVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_photographer_does_not_see_manager_only_admin_links_and_actions(): void
    {
        $photographer = User::query()->create([
            'name' => 'Photo User',
            'email' => 'photo@example.com',
            'password' => bcrypt('secret123'),
            'role' => 'photographer',
            'status' => 'active',
        ]);

        $client = Client::query()->create([
            'name' => 'Client One',
            'email' => 'client-one@example.com',
            'status' => 'active',
        ]);

        $project = ClientProject::query()->create([
            'client_id' => $client->id,
            'title' => 'Listing Shoot',
            'status' => 'accepted',
        ]);

        ClientProjectAssignment::query()->create([
            'client_project_id' => $project->id,
            'user_id' => $photographer->id,
            'assigned_by' => $photographer->id,
        ]);

        ClientInvoice::query()->create([
            'client_id' => $client->id,
            'client_project_id' => $project->id,
            'invoice_number' => 'INV-2001',
            'amount' => 250.00,
            'currency' => 'USD',
            'status' => 'sent',
            'issued_at' => now()->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
        ]);

        $this
            ->actingAs($photographer)
            ->get(route('admin.media-delivery.index'))
            ->assertOk()
            ->assertDontSee('Watermark Settings')
            ->assertDontSee('Project Invoice');

        $this
            ->actingAs($photographer)
            ->get(route('admin.clients.index'))
            ->assertForbidden();

        $this
            ->actingAs($photographer)
            ->get(route('admin.clients.show', $client))
            ->assertForbidden();

        $this
            ->actingAs($photographer)
            ->get(route('admin.projects.workspace', $project))
            ->assertOk()
            ->assertDontSee('Create Invoice', false)
            ->assertDontSee('Open Client', false)
            ->assertDontSee('Project Invoices', false)
            ->assertSee('You have read-only access.');

        $this
            ->actingAs($photographer)
            ->get(route('admin.projects.index'))
            ->assertOk()
            ->assertDontSee('Project Invoice')
            ->assertDontSee('Open client')
            ->assertSee('Read only');
    }

    public function test_manager_sees_manager_level_admin_links_and_actions(): void
    {
        $manager = User::query()->create([
            'name' => 'Manager User',
            'email' => 'manager@example.com',
            'password' => bcrypt('secret123'),
            'role' => 'manager',
            'status' => 'active',
        ]);

        $client = Client::query()->create([
            'name' => 'Client One',
            'email' => 'client-one@example.com',
            'status' => 'active',
        ]);

        $project = ClientProject::query()->create([
            'client_id' => $client->id,
            'title' => 'Listing Shoot',
            'status' => 'accepted',
        ]);

        ClientInvoice::query()->create([
            'client_id' => $client->id,
            'client_project_id' => $project->id,
            'invoice_number' => 'INV-2002',
            'amount' => 250.00,
            'currency' => 'USD',
            'status' => 'sent',
            'issued_at' => now()->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
        ]);

        $this
            ->actingAs($manager)
            ->get(route('admin.media-delivery.index'))
            ->assertOk()
            ->assertSee('Watermark Settings')
            ->assertSee('Project Invoice');

        $this
            ->actingAs($manager)
            ->get(route('admin.clients.show', $client))
            ->assertOk()
            ->assertSee('Client Registration Details')
            ->assertSee('Open Invoices')
            ->assertSee('Open project')
            ->assertSee('Save');

        $this
            ->actingAs($manager)
            ->get(route('admin.projects.workspace', $project))
            ->assertOk()
            ->assertSee('Create Invoice')
            ->assertSee('Save Team')
            ->assertSee('Project Invoices');

        $this
            ->actingAs($manager)
            ->get(route('admin.invoices.index'))
            ->assertOk()
            ->assertSee('Total invoices');

        $this
            ->actingAs($manager)
            ->get(route('admin.messages.index'))
            ->assertOk()
            ->assertSee('Send Message');

        $this
            ->actingAs($manager)
            ->get(route('admin.projects.index'))
            ->assertOk()
            ->assertSee('Project Invoice')
            ->assertSee('Save');
    }
}
