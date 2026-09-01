<?php

namespace NovaSEOAI\Tests;

use PHPUnit\Framework\TestCase;
use NovaSEOAI\AI\AIAnalyzer;
use NovaSEOAI\AI\AICopilot;
use NovaSEOAI\AI\Agents\SEOAgentOrchestrator;

class AIAgentsTest extends TestCase {
    public function test_ai_analyzer_scores() {
        $analyzer = new AIAnalyzer();
        $result = $analyzer->analyze_page([
            'title' => 'Test',
            'meta_description' => '',
            'content' => 'Sample short content',
        ]);

        $this->assertArrayHasKey('overall_score', $result);
        $this->assertArrayHasKey('breakdown', $result);
        $this->assertCount(1, $result['issues']);
        $this->assertEquals('Meta description is missing', $result['issues'][0]['problem']);
    }

    public function test_ai_copilot_query() {
        $copilot = new AICopilot();
        $res = $copilot->handle_user_query('Quali pagine devo migliorare?');
        $this->assertStringContainsString('Quali pagine devo migliorare?', $res['answer']);
        $this->assertEquals(0.92, $res['confidence']);
    }

    public function test_agent_orchestrator() {
        $orchestrator = new SEOAgentOrchestrator();
        $res = $orchestrator->execute_agent('seo_auditor');
        $this->assertEquals('SEO Auditor Agent', $res['agent']);
    }
}
