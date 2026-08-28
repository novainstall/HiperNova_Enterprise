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
}
