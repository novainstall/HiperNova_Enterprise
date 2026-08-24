<?php

namespace NovaSEOAI\Redirects;

/**
 * Redirect Engine - Manages redirects and 404 monitoring.
 */
class RedirectEngine {
    private array $redirects = [];

    /**
     * ⚡ Bolt Performance Optimization: Hash map index for O(1) exact redirect lookups.
     * Replaces O(N) array iteration for exact match lookups on every request.
     * @var array<string, array>
     */
    private array $exact_redirects = [];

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
            $key = trim($source, '/');
            if (!isset($this->exact_redirects[$key])) {
                $this->exact_redirects[$key] = $redirect;
            }
        }

        return $redirect;
    }

    public function find_matching_redirect(string $request_uri): ?array {
        $trimmed_uri = trim($request_uri, '/');

        // ⚡ O(1) direct lookup for exact URL matches
        if (isset($this->exact_redirects[$trimmed_uri])) {
            return $this->exact_redirects[$trimmed_uri];
        }

        // Fallback iteration for regex match redirects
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
