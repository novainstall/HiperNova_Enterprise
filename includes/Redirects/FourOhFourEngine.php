<?php

namespace NovaSEOAI\Redirects;

/**
 * 404 Monitor - Tracks broken URLs and provides redirect suggestions.
 */
class FourOhFourEngine {
    private array $logs = [];

    public function log_404(string $url, string $user_agent = '', string $referrer = ''): void {
        $this->logs[] = [
            'id'          => count($this->logs) + 1,
            'url'         => $url,
            'user_agent'  => $user_agent,
            'referrer'    => $referrer,
            'hits'        => 1,
            'last_seen'   => date('Y-m-d H:i:s'),
        ];
    }

    public function suggest_redirect_target(string $url): string {
        $path = trim(parse_url($url, PHP_URL_PATH) ?? $url, '/');
        $parts = explode('/', $path);
        $slug = end($parts);

        if (!empty($slug)) {
            return '/' . sanitize_title($slug) . '/';
        }

        return '/';
    }

    public function get_logs(): array {
        return $this->logs;
    }
}

if (!function_exists('sanitize_title')) {
    function sanitize_title($text) {
        return strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $text), '-'));
    }
}
