<?php

namespace NovaSEOAI\Redirects;

/**
 * Redirect Engine - Manages redirects and 404 monitoring.
 */
class RedirectEngine {
    private array $redirects = [];

    /**
     * ⚡ Bolt Performance Optimization: Hash map index for exact redirect lookups.
     * Indexing normalized source URLs allows O(1) constant time lookup on every incoming request
     * instead of doing O(N) sequential iteration across all registered redirects.
     * @var array<string, array>
     */
    private array $exact_index = [];

    public function add_redirect(string $source, string $target, int $status_code = 301, string $type = 'exact'): array {
        $redirect = [
            'id'          => count($this->redirects) + 1,
            'source_url'  => $source,
            'target_url'  => $target,
            'status_code' => $status_code,
            'type'        => $type,
            'hits'        => 0,
            'is_active'   => 1,
        ];
        $this->redirects[] = $redirect;

        if ($type === 'exact') {
            $normalized_key = trim($source, '/');
            $this->exact_index[$normalized_key] = $redirect;
        }

        return $redirect;
    }

    public function find_matching_redirect(string $request_uri): ?array {
        $normalized_uri = trim($request_uri, '/');

        // Fast path: O(1) hash map lookup for exact match redirects
        if (isset($this->exact_index[$normalized_uri])) {
            return $this->exact_index[$normalized_uri];
        }

        // Fallback: evaluate regex-type redirects
        foreach ($this->redirects as $redirect) {
            if ($redirect['type'] === 'regex' && @preg_match('#' . $redirect['source_url'] . '#', $request_uri)) {
                return $redirect;
            }
        }

        return null;
    }

    public function get_redirects(): array {
        return $this->redirects;
    }
}
