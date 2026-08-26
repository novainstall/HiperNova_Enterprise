<?php

namespace NovaSEOAI\Tests;

use PHPUnit\Framework\TestCase;
use NovaSEOAI\SearchConsole\SearchConsoleEngine;

class SearchConsoleTest extends TestCase {
    public function test_search_console_summary_and_opportunities() {
        $engine = new SearchConsoleEngine();
        $summary = $engine->get_performance_summary();
        $this->assertEquals(12450, $summary['clicks']);

        $opportunities = $engine->generate_opportunities();
        $this->assertCount(2, $opportunities);
        $this->assertEquals('HIGH', $opportunities[0]['opportunity']);
    }

    public function test_intent_classification() {
        $engine = new SearchConsoleEngine();
        $this->assertEquals('Transactional', $engine->classify_intent('costo impianto fotovoltaico'));
        $this->assertEquals('Local', $engine->classify_intent('fotovoltaico bari'));
        $this->assertEquals('Informational', $engine->classify_intent('come funziona il fotovoltaico'));
    }
}
