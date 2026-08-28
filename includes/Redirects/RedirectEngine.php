<?php

namespace NovaSEOAI\Redirects;

/**
 * Redirect Engine - Manages redirects and 404 monitoring.
 */
class RedirectEngine {
    private array $redirects = [];
    /**
     * Hash map index for O(1) exact URL lookup: normalized_path => index in $redirects
     */
    private array $exact_index = [];
    /**
     * Array of indices in $redirects for regex type redirects
     */
    private array $regex_redirects = [];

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
        $index = count($this->redirects) - 1;

        if ($type === 'exact') {
            $key = trim($source, '/');
            if (!isset($this->exact_index[$key])) {
                $this->exact_index[$key] = $index;
            }
        } elseif ($type === 'regex') {
            $this->regex_redirects[] = $index;
        }

        return $redirect;
    }

    public function find_matching_redirect(string $request_uri): ?array {
        // Fast path O(1) lookup for exact URL match
        $key = trim($request_uri, '/');
        if (isset($this->exact_index[$key])) {
            return $this->redirects[$this->exact_index[$key]];
        }

        // Fallback for regex redirects
        foreach ($this->regex_redirects as $index) {
            $redirect = $this->redirects[$index];
            if (@preg_match('#' . $redirect['source_url'] . '#', $request_uri)) {
                return $redirect;
            }
        }
        return null;
    }

    public function get_redirects(): array {
        return $this->redirects;
    }
}
