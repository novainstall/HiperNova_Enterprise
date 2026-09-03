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

    public function test_hashmap_indexed_redirect_lookups() {
        $redirects = new RedirectEngine();
        $redirects->add_redirect('about-us', '/about', 301, 'exact');
        $redirects->add_redirect('/contact-us/', '/contact', 301, 'exact');
        $redirects->add_redirect('blog/old-post', '/blog/new-post', 302, 'exact');

        // Test fast O(1) hash map lookups with normalized slash handling
        $this->assertEquals('/about', $redirects->find_matching_redirect('/about-us')['target_url']);
        $this->assertEquals('/contact', $redirects->find_matching_redirect('contact-us')['target_url']);
        $this->assertEquals('/blog/new-post', $redirects->find_matching_redirect('/blog/old-post/')['target_url']);
        $this->assertNull($redirects->find_matching_redirect('/non-existent-page'));
    }

    public function test_regex_redirect_fallback() {
        $redirects = new RedirectEngine();
        $redirects->add_redirect('legacy/.*', '/archive', 301, 'regex');
        $redirects->add_redirect('/services', '/our-services', 301, 'exact');

        $this->assertEquals('/archive', $redirects->find_matching_redirect('/legacy/2020/item')['target_url']);
        $this->assertEquals('/our-services', $redirects->find_matching_redirect('/services')['target_url']);
        $this->assertNull($redirects->find_matching_redirect('/unknown'));
    }
}
