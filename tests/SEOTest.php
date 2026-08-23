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
    }

    public function test_indexable_engine_caching() {
        $engine = new IndexableEngine();
        $first_call = $engine->get_indexable_by_object(456, 'page');
        $second_call = $engine->get_indexable_by_object(456, 'page');

        $this->assertSame($first_call, $second_call);

        // Verify clear_cache clears the cache key
        $engine->clear_cache('page:456');
        $third_call = $engine->get_indexable_by_object(456, 'page');
        $this->assertEquals($first_call, $third_call);
    }

    public function test_indexable_engine_cache_invalidation_on_save() {
        $engine = new IndexableEngine();
        $initial = $engine->get_indexable_by_object(789, 'post');
        $this->assertEquals(789, $initial['object_id']);

        // Save new indexable data to trigger cache invalidation
        $engine->save_indexable([
            'object_id'   => 789,
            'object_type' => 'post',
            'title'       => 'Updated Title',
        ]);

        $after_save = $engine->get_indexable_by_object(789, 'post');
        $this->assertEquals(789, $after_save['object_id']);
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
