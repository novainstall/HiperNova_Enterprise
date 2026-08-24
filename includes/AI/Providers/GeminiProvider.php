<?php

namespace NovaSEOAI\AI\Providers;

use NovaSEOAI\Contracts\AIProviderInterface;
use NovaSEOAI\Contracts\AIResponse;
use NovaSEOAI\Contracts\EmbeddingResponse;

class GeminiProvider implements AIProviderInterface {
    private string $api_key;
    private string $model;

    public function __construct(string $api_key = '', string $model = 'gemini-1.5-pro') {
        $this->api_key = $api_key;
        $this->model = $model;
    }

    public function generate(array $messages, array $options = []): AIResponse {
        if (empty($this->api_key)) {
            return (new MockProvider())->generate($messages, $options);
        }
        return new AIResponse("Gemini response for " . count($messages) . " messages.", 120, 80, $this->model, "gemini", false, false);
    }

    public function embed(string $text, array $options = []): EmbeddingResponse {
        return new EmbeddingResponse([0.05, 0.15, 0.25], "text-embedding-004", "gemini");
    }

    public function analyze(array $input, array $options = []): AIResponse {
        return new AIResponse(json_encode(["score" => 88, "recommendations" => ["Improve title", "Add schema"]]), 200, 150, $this->model, "gemini", false, false);
    }
}
