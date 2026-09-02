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

    public function test_hashmap_index_redirect_lookup_performance_and_correctness() {
        $redirects = new RedirectEngine();

        // Add 1,000 exact redirects
        for ($i = 1; $i <= 1000; $i++) {
            $redirects->add_redirect("/old-path-{$i}", "/new-path-{$i}", 301, 'exact');
        }

        // Exact match lookup for item at end of list
        $match = $redirects->find_matching_redirect('/old-path-1000');
        $this->assertNotNull($match);
        $this->assertEquals('/new-path-1000', $match['target_url']);

        // Non-existent route returns null
        $this->assertNull($redirects->find_matching_redirect('/non-existent-path'));

        // Add regex redirect
        $redirects->add_redirect('^/category/.*', '/store', 302, 'regex');

        // Regex match works
        $regex_match = $redirects->find_matching_redirect('/category/shoes');
        $this->assertNotNull($regex_match);
        $this->assertEquals('/store', $regex_match['target_url']);
    }
}
