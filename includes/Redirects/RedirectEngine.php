<?php

namespace NovaSEOAI\Redirects;

/**
 * Redirect Engine - Manages redirects and 404 monitoring.
 */
class RedirectEngine {
    private array $redirects = [];

    /**
     * Hash map index mapping normalized source URLs (trimmed of slashes)
     * to the first redirect list index for O(1) exact lookups.
     *
     * @var array<string, int>
     */
    private array $exact_index = [];

    /**
     * List of indices in $redirects that are regex type, for fast regex checking.
     *
     * @var int[]
     */
    private array $regex_indices = [];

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

        if ($type === 'exact') {
            $key = trim($source, '/');
            // Maintain first-added rule priority for exact matches
            if (!isset($this->exact_index[$key])) {
                $this->exact_index[$key] = $index;
            }
        } elseif ($type === 'regex') {
            $this->regex_indices[] = $index;
        }

        return $redirect;
    }

    public function find_matching_redirect(string $request_uri): ?array {
        $key = trim($request_uri, '/');
        $exact_idx = $this->exact_index[$key] ?? null;

        // Optimization: evaluate regex redirects prior to exact match index (or all if no exact match)
        // to maintain evaluation order priority while bypassing linear scan for exact matches.
        foreach ($this->regex_indices as $r_idx) {
            if ($exact_idx !== null && $r_idx > $exact_idx) {
                // Any remaining regex rules were added after the exact match rule
                break;
            }
            $redirect = $this->redirects[$r_idx];
            if (@preg_match('#' . $redirect['source_url'] . '#', $request_uri)) {
                return $redirect;
            }
        }

        if ($exact_idx !== null) {
            return $this->redirects[$exact_idx];
        }

        return null;
    }

    public function get_redirects(): array {
        return $this->redirects;
    }
}
