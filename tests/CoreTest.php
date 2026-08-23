<?php

namespace NovaSEOAI\Tests;

use PHPUnit\Framework\TestCase;
use NovaSEOAI\Core\Container;
use NovaSEOAI\Core\Logger;

class CoreTest extends TestCase {
    public function test_container_singleton() {
        $container1 = Container::getInstance();
        $container2 = Container::getInstance();
        $this->assertSame($container1, $container2);
    }

    public function test_container_binding_and_resolution() {
        $container = Container::getInstance();
        $container->bind('test_class', function() {
            return new \stdClass();
        });

        $this->assertTrue($container->has('test_class'));
        $obj = $container->make('test_class');
        $this->assertInstanceOf(\stdClass::class, $obj);
    }

    public function test_logger_instantiation() {
        $logger = new Logger();
        $this->assertInstanceOf(Logger::class, $logger);
    }
}
