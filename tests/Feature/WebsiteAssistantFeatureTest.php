<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Services\AI\AiProviderManager;
use App\Services\AI\Providers\AiProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsiteAssistantFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_website_chat_can_answer_company_overview_without_ai_provider(): void
    {
        app()->instance(AiProviderManager::class, new class extends AiProviderManager {
            public function provider(): AiProvider
            {
                return new class implements AiProvider {
                    public function chat(array $messages): array
                    {
                        throw new \RuntimeException('Provider should not be called for deterministic website overview.');
                    }

                    public function name(): string
                    {
                        return 'fake';
                    }
                };
            }
        });

        $session = $this->postJson('/api/chat/session', [
            'channel' => 'website_widget',
            'visitor_id' => 'visitor-test-1',
            'language' => 'en',
        ])->assertCreated();

        $conversationId = (string) $session->json('conversation_id');

        $response = $this->postJson('/api/chat/message/' . $conversationId, [
            'content' => 'tell me about this website',
            'language' => 'en',
        ]);

        $response->assertOk();
        $this->assertStringContainsString('real estate media and client-management platform', (string) $response->json('assistant.content'));
        $this->assertStringContainsString('I can also help with services, turnaround, estimate guidance, or booking next steps.', (string) $response->json('assistant.content'));
    }

    public function test_website_chat_can_answer_turnaround_without_ai_provider(): void
    {
        app()->instance(AiProviderManager::class, new class extends AiProviderManager {
            public function provider(): AiProvider
            {
                return new class implements AiProvider {
                    public function chat(array $messages): array
                    {
                        throw new \RuntimeException('Provider should not be called for deterministic turnaround answer.');
                    }

                    public function name(): string
                    {
                        return 'fake';
                    }
                };
            }
        });

        $conversation = Conversation::query()->create([
            'channel' => 'website_widget',
            'visitor_id' => 'visitor-test-2',
            'status' => 'active',
            'started_at' => now(),
            'last_message_at' => now(),
            'metadata' => ['language' => 'en'],
        ]);

        $response = $this->postJson('/api/chat/message/' . $conversation->id, [
            'content' => 'how fast can you deliver?',
            'language' => 'en',
        ]);

        $response->assertOk();
        $content = (string) $response->json('assistant.content');
        $this->assertStringContainsString('24-48 hours', $content);
        $this->assertStringContainsString('72 hours', $content);
    }
}
