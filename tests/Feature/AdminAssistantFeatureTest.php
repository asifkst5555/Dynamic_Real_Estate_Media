<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\ClientInvoice;
use App\Models\ClientProject;
use App\Models\Conversation;
use App\Models\FollowUp;
use App\Models\LeadProfile;
use App\Models\User;
use App\Services\AI\AiProviderManager;
use App\Services\AI\Providers\AiProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAssistantFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_internal_role_can_load_admin_assistant_session(): void
    {
        $user = $this->makeUser('manager', 'manager-assistant@example.com');

        $response = $this
            ->actingAs($user)
            ->getJson(route('admin.assistant.session'));

        $response
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonCount(1, 'messages');

        $this->assertDatabaseHas('conversations', [
            'channel' => 'admin_panel_assistant',
            'visitor_id' => 'admin-user-' . $user->id,
        ]);
    }

    public function test_internal_role_can_send_message_and_store_reply(): void
    {
        $user = $this->makeUser('admin', 'admin-assistant@example.com');

        app()->instance(AiProviderManager::class, new class extends AiProviderManager {
            public function provider(): AiProvider
            {
                return new class implements AiProvider {
                    public function chat(array $messages): array
                    {
                        return [
                            'content' => 'Check the Clients section first, then open the client profile to review invoices and project history.',
                            'model' => 'fake-admin-assistant',
                            'tokens_in' => 21,
                            'tokens_out' => 17,
                            'duration_ms' => 12,
                        ];
                    }

                    public function name(): string
                    {
                        return 'fake';
                    }
                };
            }
        });

        $sessionResponse = $this
            ->actingAs($user)
            ->getJson(route('admin.assistant.session'))
            ->assertOk();

        $conversationId = (string) $sessionResponse->json('conversation_id');

        $response = $this
            ->actingAs($user)
            ->postJson(route('admin.assistant.message'), [
                'conversation_id' => $conversationId,
                'message' => 'How do I check a client invoice quickly?',
                'page_title' => 'Clients',
                'page_heading' => 'Client Management',
                'current_path' => '/admin/clients',
            ]);

        $response
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('conversation_id', $conversationId)
            ->assertJsonPath('message.role', 'assistant');

        $conversation = Conversation::query()->findOrFail($conversationId);

        $this->assertSame('admin_panel_assistant', $conversation->channel);
        $this->assertSame(3, $conversation->messages()->count());
        $this->assertDatabaseHas('messages', [
            'conversation_id' => $conversationId,
            'role' => 'user',
            'content' => 'How do I check a client invoice quickly?',
        ]);
    }

    public function test_admin_assistant_can_answer_system_overview_without_ai_provider(): void
    {
        $user = $this->makeUser('admin', 'system-admin@example.com');

        app()->instance(AiProviderManager::class, new class extends AiProviderManager {
            public function provider(): AiProvider
            {
                return new class implements AiProvider {
                    public function chat(array $messages): array
                    {
                        throw new \RuntimeException('Provider should not be called for deterministic overview.');
                    }

                    public function name(): string
                    {
                        return 'fake';
                    }
                };
            }
        });

        $response = $this
            ->actingAs($user)
            ->postJson(route('admin.assistant.message'), [
                'message' => 'tell me details about this system',
                'page_title' => 'Dashboard',
                'page_heading' => 'Admin Dashboard',
                'current_path' => '/admin/dashboard',
            ]);

        $response
            ->assertOk()
            ->assertJsonPath('ok', true);

        $content = (string) $response->json('message.content');
        $this->assertStringContainsString('Here is the system overview for this CRM:', $content);
        $this->assertStringContainsString('Core modules:', $content);
        $this->assertStringContainsString('Your current role is admin', $content);
    }

    public function test_admin_assistant_can_answer_unpaid_invoice_names_without_ai_provider(): void
    {
        $user = $this->makeUser('admin', 'invoice-admin@example.com');
        $client = Client::query()->create([
            'name' => 'Sophie Laurent',
            'email' => 'sophie@example.com',
            'status' => 'active',
        ]);

        $project = ClientProject::query()->create([
            'client_id' => $client->id,
            'title' => 'Waterfront Listing',
            'status' => 'accepted',
        ]);

        ClientInvoice::query()->create([
            'client_id' => $client->id,
            'client_project_id' => $project->id,
            'invoice_number' => 'INV-2001',
            'amount' => 1200,
            'balance_due' => 1200,
            'currency' => 'USD',
            'status' => 'sent',
        ]);

        app()->instance(AiProviderManager::class, new class extends AiProviderManager {
            public function provider(): AiProvider
            {
                return new class implements AiProvider {
                    public function chat(array $messages): array
                    {
                        throw new \RuntimeException('Provider should not be called for deterministic CRM answer.');
                    }

                    public function name(): string
                    {
                        return 'fake';
                    }
                };
            }
        });

        $response = $this
            ->actingAs($user)
            ->postJson(route('admin.assistant.message'), [
                'message' => 'i want unpaid invoice client name',
                'page_title' => 'Invoices',
                'page_heading' => 'Invoices',
                'current_path' => '/admin/invoices',
            ]);

        $response
            ->assertOk()
            ->assertJsonPath('ok', true);

        $content = (string) $response->json('message.content');
        $this->assertStringContainsString('Unpaid invoice roster:', $content);
        $this->assertStringContainsString('Sophie Laurent', $content);
        $this->assertStringContainsString('INV-2001', $content);
    }

    public function test_admin_assistant_prompt_includes_live_crm_snapshot(): void
    {
        $user = $this->makeUser('admin', 'snapshot-admin@example.com');
        $conversation = Conversation::query()->create([
            'channel' => 'admin_panel_assistant',
            'visitor_id' => 'admin-user-' . $user->id,
            'status' => 'active',
            'started_at' => now(),
            'last_message_at' => now(),
            'metadata' => ['user_id' => $user->id],
        ]);

        $client = Client::query()->create([
            'name' => 'Acme Realty',
            'email' => 'acme@example.com',
            'status' => 'active',
        ]);

        $project = ClientProject::query()->create([
            'client_id' => $client->id,
            'title' => 'Main Street Shoot',
            'status' => 'accepted',
        ]);

        ClientInvoice::query()->create([
            'client_id' => $client->id,
            'client_project_id' => $project->id,
            'invoice_number' => 'INV-1001',
            'amount' => 500,
            'balance_due' => 500,
            'currency' => 'USD',
            'status' => 'paid',
        ]);

        $leadConversation = Conversation::query()->create([
            'channel' => 'website',
            'visitor_id' => 'lead-visitor-1',
            'status' => 'active',
            'started_at' => now(),
            'last_message_at' => now(),
        ]);

        $lead = LeadProfile::query()->create([
            'conversation_id' => $leadConversation->id,
            'name' => 'Jordan Lee',
            'status' => 'new',
            'qualified_at' => now(),
        ]);

        FollowUp::query()->create([
            'lead_profile_id' => $lead->id,
            'method' => 'email',
            'due_at' => now()->subHour(),
            'status' => 'pending',
        ]);

        $capturedMessages = [];

        app()->instance(AiProviderManager::class, new class($capturedMessages) extends AiProviderManager {
            public function __construct(private array &$capturedMessages)
            {
            }

            public function provider(): AiProvider
            {
                return new class($this->capturedMessages) implements AiProvider {
                    public function __construct(private array &$capturedMessages)
                    {
                    }

                    public function chat(array $messages): array
                    {
                        $this->capturedMessages = $messages;

                        return [
                            'content' => 'There is currently 1 client in the CRM.',
                            'model' => 'fake-admin-assistant',
                            'tokens_in' => 10,
                            'tokens_out' => 9,
                            'duration_ms' => 5,
                        ];
                    }

                    public function name(): string
                    {
                        return 'fake';
                    }
                };
            }
        });

        $this
            ->actingAs($user)
            ->postJson(route('admin.assistant.message'), [
                'conversation_id' => (string) $conversation->id,
                'message' => 'How should I review client workflow today?',
                'page_title' => 'Clients',
                'page_heading' => 'Clients',
                'current_path' => '/admin/clients',
            ])
            ->assertOk();

        $systemMessage = collect($capturedMessages)->firstWhere('role', 'system');

        $this->assertIsArray($systemMessage);
        $this->assertStringContainsString('Use those numbers and named records directly', (string) $systemMessage['content']);
        $this->assertStringContainsString('Clients: total 1, active 1.', (string) $systemMessage['content']);
        $this->assertStringContainsString('Active client names: Acme Realty.', (string) $systemMessage['content']);
        $this->assertStringContainsString('Recent lead names: Jordan Lee.', (string) $systemMessage['content']);
        $this->assertStringContainsString('Follow-ups: total 1, pending 1, overdue 1.', (string) $systemMessage['content']);
    }

    public function test_non_internal_user_cannot_access_admin_assistant_routes(): void
    {
        $clientUser = $this->makeUser('client', 'client-assistant@example.com');

        $this
            ->actingAs($clientUser)
            ->getJson(route('admin.assistant.session'))
            ->assertForbidden();

        $this
            ->actingAs($clientUser)
            ->postJson(route('admin.assistant.message'), [
                'message' => 'hello',
            ])
            ->assertForbidden();
    }

    private function makeUser(string $role, string $email): User
    {
        return User::query()->create([
            'name' => ucfirst($role) . ' User',
            'email' => $email,
            'password' => bcrypt('secret123'),
            'role' => $role,
            'status' => 'active',
        ]);
    }
}

