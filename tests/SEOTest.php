<?php

namespace NovaSEOAI\Tests;

use PHPUnit\Framework\TestCase;
use NovaSEOAI\SEO\IndexableEngine;
use NovaSEOAI\SEO\FrontendOutputManager;

class SEOTest extends TestCase {
    public function test_indexable_engine_defaults() {
        $engine = new IndexableEngine();
        $data = $engine->get_indexable_by_object(123, 'post');

        $this->assertEquals(123, $data['object_id']);
        $this->assertEquals('post', $data['object_type']);
        $this->assertEquals('index,follow', $data['robots']);
        $this->assertEquals('https://example.com/object/123', $data['url']);
        $this->assertEquals('https://example.com/object/123', $data['canonical']);
        $this->assertEquals($data['last_crawled_at'], $data['updated_at']);
    }

    public function test_frontend_output_manager_head_tags() {
        $engine = new IndexableEngine();
        $manager = new FrontendOutputManager($engine);

        $mock_data = [
            'title' => 'Test Title',
            'meta_description' => 'Test Description',
            'robots' => 'index,follow',
            'canonical' => 'https://example.com/test',
            'og_title' => 'OG Test Title',
            'og_description' => 'OG Test Description',
            'og_image' => 'https://example.com/image.jpg',
            'twitter_title' => 'Twitter Title',
            'twitter_description' => 'Twitter Description',
            'url' => 'https://example.com/test',
        ];

        $html = $manager->build_head_html($mock_data);

        $this->assertStringContainsString('<title>Test Title</title>', $html);
        $this->assertStringContainsString('<meta name="description" content="Test Description" />', $html);
        $this->assertStringContainsString('<link rel="canonical" href="https://example.com/test" />', $html);
        $this->assertStringContainsString('<meta property="og:title" content="OG Test Title" />', $html);
        $this->assertStringContainsString('<meta name="twitter:title" content="Twitter Title" />', $html);
    }
}
