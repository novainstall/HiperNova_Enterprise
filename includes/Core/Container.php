<?php

namespace NovaSEOAI\Core;

/**
 * Dependency Injection Container for NOVA SEO AI
 */
class Container {
    private static ?Container $instance = null;
    private array $bindings = [];
    private array $instances = [];

    public static function getInstance(): Container {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function bind(string $abstract, $concrete): void {
        $this->bindings[$abstract] = $concrete;
    }

    public function singleton(string $abstract, $concrete): void {
        $this->bindings[$abstract] = $concrete;
        $this->instances[$abstract] = null;
    }

    public function make(string $abstract) {
        if (array_key_exists($abstract, $this->instances) && $this->instances[$abstract] !== null) {
            return $this->instances[$abstract];
        }

        if (!isset($this->bindings[$abstract])) {
            if (class_exists($abstract)) {
                $object = new $abstract();
                return $object;
            }
            throw new \Exception("No binding found for {$abstract}");
        }

        $concrete = $this->bindings[$abstract];
        $object = is_callable($concrete) ? $concrete($this) : new $concrete();

        if (array_key_exists($abstract, $this->instances)) {
            $this->instances[$abstract] = $object;
        }

        return $object;
    }

    public function has(string $abstract): bool {
        return isset($this->bindings[$abstract]) || class_exists($abstract);
    }
}
