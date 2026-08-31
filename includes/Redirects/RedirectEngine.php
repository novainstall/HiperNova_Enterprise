<?php

namespace NovaSEOAI\Redirects;

/**
 * Redirect Engine - Manages redirects and 404 monitoring.
 */
class RedirectEngine {
    private array $redirects = [];
    /**
     * Hash map index for O(1) exact redirect lookups by normalized source URL path.
     * @var array<string, int>
     */
    private array $exact_index = [];

    public function add_redirect(string $source, string $target, int $status_code = 301, string $type = 'exact'): array {
        $index = count($this->redirects);
        $redirect = [
            'id'          => $index + 1,
            'source_url'  => $source,
            'target_url'  => $target,
            'status_code' => $status_code,
            'type'        => $type,
            'hits'        => 0,
            'is_active'   => 1,
        ];
        $this->redirects[] = $redirect;

        // ⚡ Bolt Performance Optimization: Index exact redirects in hash map for O(1) lookup speed
        if ($type === 'exact') {
            $key = trim($source, '/');
            $this->exact_index[$key] = $index;
        }

        return $redirect;
    }

    public function find_matching_redirect(string $request_uri): ?array {
        // ⚡ Bolt Performance Optimization: O(1) hash map lookup for exact URL match check
        $normalized_uri = trim($request_uri, '/');
        if (isset($this->exact_index[$normalized_uri])) {
            $redirect = $this->redirects[$this->exact_index[$normalized_uri]];
            if ($redirect['is_active']) {
                return $redirect;
            }
        }

        // Fallback iteration for regex redirects or active checks
        foreach ($this->redirects as $redirect) {
            if ($redirect['type'] === 'exact' && trim($redirect['source_url'], '/') === $normalized_uri) {
                return $redirect;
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
