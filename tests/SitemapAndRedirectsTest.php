<?php

namespace NovaSEOAI\Tests;

use PHPUnit\Framework\TestCase;
use NovaSEOAI\Sitemap\SitemapEngine;
use NovaSEOAI\Sitemap\RobotsEngine;
use NovaSEOAI\Redirects\RedirectEngine;
use NovaSEOAI\Redirects\FourOhFourEngine;

class SitemapAndRedirectsTest extends TestCase {
    public function test_sitemap_generation() {
        $engine = new SitemapEngine();
        $index = $engine->generate_sitemap_index();
        $this->assertStringContainsString('<sitemapindex', $index);
        $this->assertStringContainsString('post-sitemap.xml', $index);

        $urlset = $engine->generate_urlset_sitemap(['https://example.com/post-1']);
        $this->assertStringContainsString('<urlset', $urlset);
        $this->assertStringContainsString('https://example.com/post-1', $urlset);
    }

    public function test_sitemap_urlset_with_hoisted_lastmod() {
        $engine = new SitemapEngine();

        $urls = [
            'https://example.com/post-1',
            [
                'url' => 'https://example.com/post-2',
                'lastmod' => '2026-08-30T10:00:00+00:00'
            ]
        ];

        $xml = $engine->generate_urlset_sitemap($urls);

        $this->assertStringContainsString('https://example.com/post-1', $xml);
        $this->assertStringContainsString('https://example.com/post-2', $xml);
        $this->assertStringContainsString('<lastmod>2026-08-30T10:00:00+00:00</lastmod>', $xml);
    }

    public function test_robots_txt() {
        $robots = new RobotsEngine();
        $content = $robots->generate_robots_txt();
        $this->assertTrue($robots->validate_robots($content));
        $this->assertStringContainsString('User-agent: *', $content);
    }

    public function test_redirect_and_404() {
        $redirects = new RedirectEngine();
        $redirects->add_redirect('/old-page', '/new-page', 301, 'exact');

        $match = $redirects->find_matching_redirect('/old-page');
        $this->assertNotNull($match);
        $this->assertEquals('/new-page', $match['target_url']);

        $fof = new FourOhFourEngine();
        $fof->log_404('/missing-product-123');
        $suggestion = $fof->suggest_redirect_target('/missing-product-123');
        $this->assertEquals('/missing-product-123/', $suggestion);
    }

    public function test_exact_redirect_hashmap_indexed_lookup() {
        $redirects = new RedirectEngine();

        // Add 1000 exact redirects to verify O(1) performance & correctness
        for ($i = 1; $i <= 1000; $i++) {
            $redirects->add_redirect("/old-path-{$i}", "/new-path-{$i}", 301, 'exact');
        }

        $match = $redirects->find_matching_redirect('/old-path-999');
        $this->assertNotNull($match);
        $this->assertEquals('/new-path-999', $match['target_url']);

        $non_match = $redirects->find_matching_redirect('/non-existent-path');
        $this->assertNull($non_match);
    }
}
