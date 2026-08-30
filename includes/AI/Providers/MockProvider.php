<?php

namespace NovaSEOAI\AI\Providers;

use NovaSEOAI\Contracts\AIProviderInterface;
use NovaSEOAI\Contracts\AIResponse;
use NovaSEOAI\Contracts\EmbeddingResponse;

class MockProvider implements AIProviderInterface {
    public function generate(array $messages, array $options = []): AIResponse {
        return new AIResponse("Mock generated response.", 50, 50, "mock-v1", "mock", true, false);
    }

    public function embed(string $text, array $options = []): EmbeddingResponse {
        return new EmbeddingResponse([0.1, 0.2, 0.3], "mock-embed", "mock");
    }

    public function analyze(array $input, array $options = []): AIResponse {
        return new AIResponse(json_encode(["score" => 90, "analysis" => "Mock SEO Analysis"]), 100, 100, "mock-v1", "mock", true, false);
    }
}
