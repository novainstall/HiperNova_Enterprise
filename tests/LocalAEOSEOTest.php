<?php

namespace NovaSEOAI\Tests;

use PHPUnit\Framework\TestCase;
use NovaSEOAI\LocalSEO\LocalSEOEngine;
use NovaSEOAI\AEO\AEOEngine;
use NovaSEOAI\GEO\GEOEngine;

class LocalAEOSEOTest extends TestCase {
    public function test_local_seo_engine() {
        $local = new LocalSEOEngine();
        $landing = $local->generate_local_landing_page_data('Bari', 'Fotovoltaico');
        $this->assertEquals('Fotovoltaico a Bari - Installazione e Assistenza', $landing['title']);
        $this->assertEquals('Bari', $landing['target_city']);
    }

    public function test_aeo_engine() {
        $aeo = new AEOEngine();
        $analysis = $aeo->analyze_page_for_aeo('Che cos\'è il fotovoltaico? Il fotovoltaico è una tecnologia pulita.');
        $this->assertGreaterThanOrEqual(75, $analysis['aeo_score']);
        $this->assertTrue($analysis['faq_blocks_found']);
    }

    public function test_geo_engine() {
        $geo = new GEOEngine();
        $stats = $geo->get_generative_visibility_stats();
        $this->assertEquals(78, $stats['entity_authority']);
        $this->assertEquals(84, $stats['topic_authority']);
    }
}
