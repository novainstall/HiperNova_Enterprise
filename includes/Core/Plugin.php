<?php

namespace NovaSEOAI\Core;

/**
 * Main Plugin Class (Singleton)
 */
class Plugin {
    private static ?Plugin $instance = null;
    private Container $container;

    private function __construct() {
        $this->container = Container::getInstance();
        $this->register_services();
    }

    public static function get_instance(): Plugin {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function register_services(): void {
        $this->container->singleton(Logger::class, function() {
            return new Logger();
        });
    }

    public function boot(): void {
        // Boot hooks and controllers
    }

    public function activate(): void {
        DatabaseManager::create_tables();
    }

    public function deactivate(): void {
        // Cleanup if needed
    }

    public function get_container(): Container {
        return $this->container;
    }
}
