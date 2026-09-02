<?php

namespace NovaSEOAI\Redirects;

/**
 * Redirect Engine - Manages redirects and 404 monitoring.
 */
class RedirectEngine {
    private array $redirects = [];
    /** @var array<string, array> Hash map index for O(1) exact redirect lookups */
    private array $exact_index = [];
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

        if ($type === 'exact') {
            $key = trim($source, '/');
            if (!isset($this->exact_index[$key])) {
                $this->exact_index[$key] = $redirect;
            }
        } else {
            $this->has_regex = true;
        }

        return $redirect;
    }

    public function find_matching_redirect(string $request_uri): ?array {
        $normalized_uri = trim($request_uri, '/');

        // Fast path: O(1) lookup when no regex rules exist or exact match is found directly in hash map index
        if (!$this->has_regex) {
            return $this->exact_index[$normalized_uri] ?? null;
        }

        // Standard ordered lookup when regex rules are present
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
