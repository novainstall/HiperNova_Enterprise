<?php

namespace NovaSEOAI\Tests;

use PHPUnit\Framework\TestCase;
use NovaSEOAI\Security\SecurityManager;
use NovaSEOAI\Core\RESTController;

class SecurityAndRESTTest extends TestCase {
    public function test_security_sanitizer() {
        $raw = '<script>alert("xss")</script>hello world';
        $clean = SecurityManager::sanitize_text($raw);
        $this->assertEquals('hello world', $clean);

        $arr = ['key' => '<b>bold</b>', 'nested' => ['item' => '<p>test</p>']];
        $clean_arr = SecurityManager::sanitize_array($arr);
        $this->assertEquals(['key' => 'bold', 'nested' => ['item' => 'test']], $clean_arr);
    }

    public function test_rest_controller() {
        $controller = new RESTController();
        $this->assertEquals('nova-seo/v1', $controller->get_namespace());

        $dashboard = $controller->get_dashboard_data(null);
        $this->assertIsArray($dashboard);
        $this->assertEquals(87, $dashboard['health_score']);
    }
}
