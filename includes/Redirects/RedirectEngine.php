<?php

namespace NovaSEOAI\Redirects;

/**
 * Redirect Engine - Manages redirects and 404 monitoring.
 */
class RedirectEngine {
    private array $redirects = [];
    /** @var array<string, array> Map of normalized source URLs to redirect rules for O(1) exact lookups */
    private array $exact_map = [];
    private bool $has_regex = false;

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

        // Optimization: Index exact match redirects into hash map for O(1) lookups
        if ($type === 'exact') {
            $normalized = trim($source, '/');
            if (!isset($this->exact_map[$normalized])) {
                $this->exact_map[$normalized] = $redirect;
            }
        } elseif ($type === 'regex') {
            $this->has_regex = true;
        }

        return $redirect;
    }

    public function find_matching_redirect(string $request_uri): ?array {
        $normalized_uri = trim($request_uri, '/');

        // Optimization: Fast O(1) hash map lookup when no regex rules exist
        if (!$this->has_regex) {
            return $this->exact_map[$normalized_uri] ?? null;
        }

        // Sequential fallback when regex rules are present to preserve rule priority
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
