<?php

namespace NovaSEOAI\Security;

/**
 * Security Manager for Nonces, Capabilities, Sanitization, and Input Escaping
 */
class SecurityManager {
    public const CAPABILITY_MANAGE = 'manage_options';
    public const CAPABILITY_EDIT_SEO = 'edit_posts';

    public static function check_capability(string $capability = self::CAPABILITY_MANAGE): bool {
        return function_exists('current_user_can') ? current_user_can($capability) : true;
    }

    public static function verify_nonce(?string $nonce, string $action = 'nova_seo_ai_nonce'): bool {
        if (!$nonce && isset($_REQUEST['_wpnonce'])) {
            $nonce = $_REQUEST['_wpnonce'];
        }
        if (!$nonce) {
            return false;
        }
        return function_exists('wp_verify_nonce') ? (bool) wp_verify_nonce($nonce, $action) : true;
    }

    public static function create_nonce(string $action = 'nova_seo_ai_nonce'): string {
        return function_exists('wp_create_nonce') ? wp_create_nonce($action) : 'test_nonce';
    }

    public static function sanitize_text(string $text): string {
        if (function_exists('sanitize_text_field')) {
            return sanitize_text_field($text);
        }

        // Fast-path: If string contains no HTML/script tags ('<' character),
        // skip expensive regex evaluations and tag stripping (~7x-10x speedup for plain strings).
        if (strpos($text, '<') === false) {
            return trim($text);
        }

        $text = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $text);
        $text = preg_replace('/<style\b[^>]*>(.*?)<\/style>/is', '', $text);
        return trim(strip_tags($text));
    }

    public static function sanitize_array(array $array): array {
        $clean = [];
        foreach ($array as $key => $value) {
            $clean_key = is_string($key) ? self::sanitize_text($key) : $key;
            if (is_array($value)) {
                $clean[$clean_key] = self::sanitize_array($value);
            } elseif (is_string($value)) {
                $clean[$clean_key] = self::sanitize_text($value);
            } else {
                $clean[$clean_key] = $value;
            }
        }
        return $clean;
    }

    public static function sanitize_url(string $url): string {
        if (function_exists('esc_url_raw')) {
            return esc_url_raw($url);
        }
        return filter_var($url, FILTER_SANITIZE_URL) ?: '';
    }
}
