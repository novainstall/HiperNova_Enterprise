<?php

namespace NovaSEOAI\Sitemap;

/**
 * Virtual Robots.txt Engine
 */
class RobotsEngine {
    public function generate_robots_txt(): string {
        $site_url = function_exists('home_url') ? home_url() : 'https://example.com';

        $output = "User-agent: *\n";
        $output .= "Disallow: /wp-admin/\n";
        $output .= "Allow: /wp-admin/admin-ajax.php\n\n";
        $output .= "Sitemap: {$site_url}/sitemap_index.xml\n";

        return $output;
    }

    public function validate_robots(string $content): bool {
        return str_contains($content, 'User-agent:');
    }
}
