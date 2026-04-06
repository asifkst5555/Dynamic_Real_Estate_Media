<?php

namespace App\Services\AI;

use App\Models\ApiIntegrationSetting;
use App\Services\AI\Providers\AiProvider;
use App\Services\AI\Providers\GeminiProvider;
use App\Services\AI\Providers\OpenAiProvider;
use App\Services\AI\Providers\OpenRouterProvider;
use App\Services\AI\Providers\StubAiProvider;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class AiProviderManager
{
    private ?ApiIntegrationSetting $integrationSettings = null;

    private bool $integrationSettingsLoaded = false;

    public function provider(): AiProvider
    {
        $provider = strtolower(trim($this->resolveSetting('ai_provider', 'ai.provider', 'auto')));

        if ($provider === 'openrouter') {
            return $this->openRouterOrStub();
        }

        if ($provider === 'openai') {
            return $this->openAiOrStub();
        }

        if ($provider === 'gemini') {
            return $this->geminiOrStub();
        }

        if ($provider === 'stub') {
            return new StubAiProvider();
        }

        // Auto mode (default): prefer OpenRouter, then OpenAI, then Gemini.
        if ($this->hasSetting('openrouter_api_key', 'ai.openrouter.api_key')) {
            return $this->openRouterOrStub();
        }
        if ($this->hasSetting('openai_api_key', 'ai.openai.api_key')) {
            return $this->openAiOrStub();
        }
        if ($this->hasSetting('gemini_api_key', 'ai.gemini.api_key')) {
            return $this->geminiOrStub();
        }

        Log::warning('AI provider fallback to stub: no provider API key configured.', [
            'configured_provider' => $provider,
        ]);
        return new StubAiProvider();
    }

    private function openRouterOrStub(): AiProvider
    {
        $apiKey = $this->resolveSetting('openrouter_api_key', 'ai.openrouter.api_key', '');
        if ($apiKey === '') {
            Log::warning('AI provider openrouter requested but OPENROUTER_API_KEY is missing. Falling back to stub.');
            return new StubAiProvider();
        }

        return new OpenRouterProvider(
            $apiKey,
            $this->resolveSetting('openrouter_base_url', 'ai.openrouter.base_url', 'https://openrouter.ai/api/v1'),
            $this->resolveIntSetting('openrouter_timeout', 'ai.openrouter.timeout', 20),
        );
    }

    private function openAiOrStub(): AiProvider
    {
        $apiKey = $this->resolveSetting('openai_api_key', 'ai.openai.api_key', '');
        if ($apiKey === '') {
            Log::warning('AI provider openai requested but OPENAI_API_KEY is missing. Falling back to stub.');
            return new StubAiProvider();
        }

        return new OpenAiProvider(
            $apiKey,
            $this->resolveSetting('openai_base_url', 'ai.openai.base_url', 'https://api.openai.com/v1'),
            $this->resolveIntSetting('openai_timeout', 'ai.openai.timeout', 20),
        );
    }

    private function geminiOrStub(): AiProvider
    {
        $apiKey = $this->resolveSetting('gemini_api_key', 'ai.gemini.api_key', '');
        if ($apiKey === '') {
            Log::warning('AI provider gemini requested but GEMINI_API_KEY is missing. Falling back to stub.');
            return new StubAiProvider();
        }

        return new GeminiProvider(
            $apiKey,
            $this->resolveSetting('gemini_base_url', 'ai.gemini.base_url', 'https://generativelanguage.googleapis.com/v1beta'),
            $this->resolveIntSetting('gemini_timeout', 'ai.gemini.timeout', 20),
        );
    }

    private function resolveSetting(string $dbKey, string $configKey, string $default = ''): string
    {
        $settings = $this->integrationSettings();
        $dbValue = $settings !== null ? trim((string) ($settings->{$dbKey} ?? '')) : '';
        if ($dbValue !== '') {
            return $dbValue;
        }

        $configValue = trim((string) config($configKey, $default));

        return $configValue !== '' ? $configValue : $default;
    }

    private function resolveIntSetting(string $dbKey, string $configKey, int $default): int
    {
        $value = $this->resolveSetting($dbKey, $configKey, (string) $default);

        return is_numeric($value) ? (int) $value : $default;
    }

    private function hasSetting(string $dbKey, string $configKey): bool
    {
        return $this->resolveSetting($dbKey, $configKey, '') !== '';
    }

    private function integrationSettings(): ?ApiIntegrationSetting
    {
        if ($this->integrationSettingsLoaded) {
            return $this->integrationSettings;
        }

        $this->integrationSettingsLoaded = true;

        if (!Schema::hasTable('api_integration_settings')) {
            return null;
        }

        $this->integrationSettings = ApiIntegrationSetting::query()->first();

        return $this->integrationSettings;
    }
}
