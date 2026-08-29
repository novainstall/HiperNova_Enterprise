<?php

namespace NovaSEOAI\Redirects;

/**
 * Redirect Engine - Manages redirects and 404 monitoring.
 */
class RedirectEngine {
    private array $redirects = [];
    /**
     * Hash map index for O(1) exact redirect lookups keyed by normalized source path.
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
        $index = count($this->redirects);
        $this->redirects[] = $redirect;

        // Index exact match redirects for O(1) instant lookup
        if ($type === 'exact') {
            $normalized_source = trim($source, '/');
            $this->exact_index[$normalized_source] = $index;
        }

        return $redirect;
    }

    public function find_matching_redirect(string $request_uri): ?array {
        $normalized_uri = trim($request_uri, '/');

        // Performance Optimization: Check exact lookup hash map first for O(1) efficiency
        if (isset($this->exact_index[$normalized_uri])) {
            return $this->redirects[$this->exact_index[$normalized_uri]];
        }

        // Fallback for regex or non-exact redirects
        foreach ($this->redirects as $redirect) {
            if ($redirect['type'] === 'exact') {
                continue; // Skip exact matches as they were checked via exact_index
            }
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
