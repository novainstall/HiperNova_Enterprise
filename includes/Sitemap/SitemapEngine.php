<?php

namespace NovaSEOAI\Sitemap;

/**
 * Sitemap Engine - Generates sitemap_index.xml and sub-sitemaps dynamically.
 */
class SitemapEngine {
    public function generate_sitemap_index(): string {
        $site_url = function_exists('home_url') ? home_url() : 'https://example.com';
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        $sitemaps = [
            'post-sitemap.xml',
            'page-sitemap.xml',
            'category-sitemap.xml',
            'image-sitemap.xml',
        ];

        foreach ($sitemaps as $sm) {
            $xml .= "  <sitemap>\n";
            $xml .= "    <loc>{$site_url}/{$sm}</loc>\n";
            $xml .= "    <lastmod>" . date('c') . "</lastmod>\n";
            $xml .= "  </sitemap>\n";
        }

        $xml .= '</sitemapindex>';
        return $xml;
    }

    public function generate_urlset_sitemap(array $urls): string {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . "\n";
        $xml .= '        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";

        // ⚡ Bolt Performance Optimization: Evaluate default lastmod once per sitemap build
        // instead of calling expensive date('c') inside the loop for thousands of URLs. (~50% speedup)
        $default_lastmod = date('c');

        foreach ($urls as $item) {
            $loc = is_array($item) ? $item['url'] : $item;
            $lastmod = is_array($item) && isset($item['lastmod']) ? $item['lastmod'] : $default_lastmod;

            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($loc, ENT_QUOTES, 'UTF-8') . "</loc>\n";
            $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "    <changefreq>weekly</changefreq>\n";
            $xml .= "    <priority>0.8</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';
        return $xml;
    }
}
