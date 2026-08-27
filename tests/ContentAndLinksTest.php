<?php

namespace NovaSEOAI\Tests;

use PHPUnit\Framework\TestCase;
use NovaSEOAI\InternalLinks\InternalLinkEngine;
use NovaSEOAI\Content\ContentEngine;

class ContentAndLinksTest extends TestCase {
    public function test_internal_link_suggestions() {
        $engine = new InternalLinkEngine();
        $suggestions = $engine->suggest_links(1, [
            ['id' => 2, 'url' => 'https://example.com/page-2', 'title' => 'Page 2', 'focus_keyword' => 'kw2']
        ]);

        $this->assertCount(1, $suggestions);
        $this->assertEquals(2, $suggestions[0]['target_id']);
        $this->assertEquals(0.93, $suggestions[0]['confidence']);
    }

    public function test_cannibalization_detection() {
        $content_engine = new ContentEngine();
        $pages = [
            ['id' => 10, 'url' => 'https://example.com/p1', 'focus_keyword' => 'fotovoltaico bari'],
            ['id' => 11, 'url' => 'https://example.com/p2', 'focus_keyword' => 'fotovoltaico bari'],
        ];

        $results = $content_engine->detect_cannibalization($pages);
        $this->assertCount(1, $results);
        $this->assertEquals('HIGH', $results[0]['risk']);
    }

    public function test_content_decay() {
        $content_engine = new ContentEngine();
        $history = [
            ['url' => 'https://example.com/p1', 'previous_clicks' => 100, 'current_clicks' => 50]
        ];

        $decayed = $content_engine->analyze_content_decay($history);
        $this->assertCount(1, $decayed);
        $this->assertEquals(50.0, $decayed[0]['drop_percent']);
    }
}
