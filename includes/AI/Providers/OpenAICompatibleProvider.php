<?php

namespace NovaSEOAI\AI\Providers;

use NovaSEOAI\Contracts\AIProviderInterface;
use NovaSEOAI\Contracts\AIResponse;
use NovaSEOAI\Contracts\EmbeddingResponse;

class OpenAICompatibleProvider implements AIProviderInterface {
    private string $api_key;
    private string $model;

    public function __construct(string $api_key = '', string $model = 'gpt-4o') {
        $this->api_key = $api_key;
        $this->model = $model;
    }

    public function generate(array $messages, array $options = []): AIResponse {
        return new AIResponse("OpenAI Compatible Response", 100, 90, $this->model, "openai-compatible", false, false);
    }

    public function embed(string $text, array $options = []): EmbeddingResponse {
        return new EmbeddingResponse([0.11, 0.22, 0.33], "text-embedding-3-small", "openai-compatible");
    }

    public function analyze(array $input, array $options = []): AIResponse {
        return new AIResponse(json_encode(["score" => 85, "summary" => "OpenAI analysis"]), 180, 120, $this->model, "openai-compatible", false, false);
    }
}
