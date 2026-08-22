<?php

namespace NovaSEOAI\AI;

use NovaSEOAI\Contracts\AIProviderInterface;
use NovaSEOAI\Contracts\AIResponse;
use NovaSEOAI\AI\Providers\GeminiProvider;
use NovaSEOAI\AI\Providers\OllamaProvider;
use NovaSEOAI\AI\Providers\OpenAICompatibleProvider;
use NovaSEOAI\AI\Providers\MockProvider;

class AIRouter {
    private array $providers = [];
    private CostController $cost_controller;

    public function __construct(?CostController $cost_controller = null) {
        $this->cost_controller = $cost_controller ?? new CostController();

        $settings = function_exists('get_option') ? get_option('nova_seo_ai_settings', []) : [];
        $gemini_key = $settings['gemini_api_key'] ?? (defined('NOVA_AI_API_KEY') ? NOVA_AI_API_KEY : '');
        $ollama_host = $settings['ollama_host'] ?? 'http://localhost:11434';

        $this->providers['gemini'] = new GeminiProvider($gemini_key);
        $this->providers['ollama'] = new OllamaProvider($ollama_host);
        $this->providers['openai'] = new OpenAICompatibleProvider();
        $this->providers['mock'] = new MockProvider();
    }

    public function route_and_execute(string $task_type, array $payload, array $options = []): AIResponse {
        $provider_key = $this->select_provider_key($task_type);
        $provider = $this->providers[$provider_key] ?? $this->providers['mock'];

        try {
            $response = $provider->generate([['role' => 'user', 'content' => json_encode($payload)]], $options);
            $this->cost_controller->record_usage($response);
            return $response;
        } catch (\Exception $e) {
            // Fallback to local or mock provider if primary fails
            $fallback = $this->providers['ollama'];
            $response = $fallback->generate([['role' => 'user', 'content' => json_encode($payload)]], $options);
            $this->cost_controller->record_usage($response);
            return $response;
        }
    }

    public function select_provider_key(string $task_type): string {
        $privacy_sensitive = ['privacy_analysis', 'local_embedding', 'meta_description'];
        if (in_array($task_type, $privacy_sensitive, true)) {
            return 'ollama';
        }

        if (defined('NOVA_AI_PROVIDER')) {
            return strtolower(NOVA_AI_PROVIDER);
        }

        return 'gemini';
    }
}
