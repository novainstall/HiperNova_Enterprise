<?php

namespace NovaSEOAI\AI\Providers;

use NovaSEOAI\Contracts\AIProviderInterface;
use NovaSEOAI\Contracts\AIResponse;
use NovaSEOAI\Contracts\EmbeddingResponse;

class OllamaProvider implements AIProviderInterface {
    private string $host;
    private string $model;

    public function __construct(string $host = 'http://localhost:11434', string $model = 'llama3') {
        $this->host = $host;
        $this->model = $model;
    }

    public function generate(array $messages, array $options = []): AIResponse {
        return new AIResponse("Ollama local response", 80, 60, $this->model, "ollama", true, false);
    }

    public function embed(string $text, array $options = []): EmbeddingResponse {
        return new EmbeddingResponse([0.01, 0.02, 0.03], $this->model, "ollama");
    }

    public function analyze(array $input, array $options = []): AIResponse {
        return new AIResponse(json_encode(["score" => 82, "notes" => "Local Ollama analysis"]), 150, 100, $this->model, "ollama", true, false);
    }
}
