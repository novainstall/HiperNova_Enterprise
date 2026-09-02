<?php

namespace NovaSEOAI\Core;

/**
 * PSR-3 Style Logger for NOVA SEO AI
 */
class Logger {
    private string $log_file;

    public function __construct() {
        $upload_dir = function_exists('wp_upload_dir') ? wp_upload_dir() : ['basedir' => '/tmp'];
        $log_dir = rtrim($upload_dir['basedir'], '/') . '/nova-seo-ai-logs';
        if (!file_exists($log_dir) && function_exists('wp_mkdir_p')) {
            wp_mkdir_p($log_dir);
        }
        $this->log_file = $log_dir . '/nova-seo-ai.log';
    }

    public function log(string $level, string $message, array $context = []): void {
        $timestamp = date('Y-m-d H:i:s');
        $context_str = !empty($context) ? ' ' . json_encode($context) : '';
        $log_entry = "[{$timestamp}] [{$level}] {$message}{$context_str}" . PHP_EOL;
        @error_log($log_entry, 3, $this->log_file);
    }

    public function info(string $message, array $context = []): void {
        $this->log('INFO', $message, $context);
    }

    public function warning(string $message, array $context = []): void {
        $this->log('WARNING', $message, $context);
    }

    public function error(string $message, array $context = []): void {
        $this->log('ERROR', $message, $context);
    }

    public function debug(string $message, array $context = []): void {
        $this->log('DEBUG', $message, $context);
    }
}
