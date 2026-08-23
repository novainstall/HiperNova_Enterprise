<?php

namespace NovaSEOAI\Tests;

use PHPUnit\Framework\TestCase;
use NovaSEOAI\Schema\SchemaEngine;

class SchemaTest extends TestCase {
    public function test_schema_graph_builder() {
        $engine = new SchemaEngine();
        $org = $engine->generate_organization_schema(['name' => 'NOVA Corp', 'url' => 'https://novaseo.ai']);
        $faq = $engine->generate_faq_schema([
            ['question' => 'What is NOVA?', 'answer' => 'AI SEO Engine']
        ]);

        $engine->add_piece($org)->add_piece($faq);
        $graph = $engine->build_graph();

        $this->assertEquals('https://schema.org', $graph['@context']);
        $this->assertCount(2, $graph['@graph']);
        $this->assertEquals('Organization', $graph['@graph'][0]['@type']);
        $this->assertEquals('FAQPage', $graph['@graph'][1]['@type']);

        $json_ld = $engine->render_json_ld();
        $this->assertStringContainsString('<script type="application/ld+json">', $json_ld);
    }
}
