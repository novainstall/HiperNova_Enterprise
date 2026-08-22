<?php

namespace NovaSEOAI\Contracts;

/**
 * AI Response Data Object
 */
class AIResponse {
    public string $text;
    public int $prompt_tokens;
    public int $completion_tokens;
    public string $model;
    public string $provider;
    public bool $is_local;
    public bool $is_cached;

    public function __construct(
        string $text,
        int $prompt_tokens = 0,
        int $completion_tokens = 0,
        string $model = '',
        string $provider = '',
        bool $is_local = false,
        bool $is_cached = false
    ) {
        $this->text = $text;
        $this->prompt_tokens = $prompt_tokens;
        $this->completion_tokens = $completion_tokens;
        $this->model = $model;
        $this->provider = $provider;
        $this->is_local = $is_local;
        $this->is_cached = $is_cached;
    }
}

/**
 * Embedding Response Data Object
 */
class EmbeddingResponse {
    public array $embedding;
    public string $model;
    public string $provider;

    public function __construct(array $embedding, string $model = '', string $provider = '') {
        $this->embedding = $embedding;
        $this->model = $model;
        $this->provider = $provider;
    }
}

/**
 * AI Provider Contract Interface
 */
interface AIProviderInterface {
    public function generate(array $messages, array $options = []): AIResponse;
    public function embed(string $text, array $options = []): EmbeddingResponse;
    public function analyze(array $input, array $options = []): AIResponse;
}
