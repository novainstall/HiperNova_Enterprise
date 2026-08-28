<?php

namespace NovaSEOAI\Tests;

use PHPUnit\Framework\TestCase;
use NovaSEOAI\AI\AIRouter;
use NovaSEOAI\AI\PromptRegistry;
use NovaSEOAI\AI\CostController;
use NovaSEOAI\AI\Providers\MockProvider;

class AITest extends TestCase {
    public function test_ai_router_routing() {
        $router = new AIRouter();
        $this->assertEquals('ollama', $router->select_provider_key('meta_description'));
        $this->assertEquals('gemini', $router->select_provider_key('large_content_analysis'));
    }

    public function test_prompt_registry() {
        $registry = new PromptRegistry();
        $compiled = $registry->compile_prompt('seo_title', ['topic' => 'Solar Panels', 'keyword' => 'fotovoltaico bari']);
        $this->assertStringContainsString('Solar Panels', $compiled);
        $this->assertStringContainsString('fotovoltaico bari', $compiled);
    }

    public function test_cost_controller_stats() {
        $controller = new CostController();
        $stats = $controller->get_stats();
        $this->assertEquals(1842, $stats['requests']);
        $this->assertEquals(61, $stats['local_percent']);
    }

    public function test_mock_provider() {
        $provider = new MockProvider();
        $res = $provider->generate([['role' => 'user', 'content' => 'hello']]);
        $this->assertEquals('mock', $res->provider);
        $this->assertTrue($res->is_local);
    }
}
