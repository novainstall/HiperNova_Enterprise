<?php
/**
 * Plugin Name: NOVA SEO AI ENGINE
 * Plugin URI:  https://novaseo.ai
 * Description: AI-native WordPress SEO / AEO / GEO / Local SEO Platform.
 * Version:     1.0.0
 * Author:      NOVA SEO AI Team
 * Author URI:  https://novaseo.ai
 * Text Domain: nova-seo-ai
 * Domain Path: /languages
 * License:     GPL-2.0-or-later
 * Requires PHP: 8.2
 *
 * @package NovaSEOAI
 */

if (!defined('ABSPATH')) {
    exit;
}

define('NOVA_SEO_AI_VERSION', '1.0.0');
define('NOVA_SEO_AI_DB_VERSION', '1.0.0');
define('NOVA_SEO_AI_FILE', __FILE__);
define('NOVA_SEO_AI_PATH', plugin_dir_path(__FILE__));
define('NOVA_SEO_AI_URL', plugin_dir_url(__FILE__));

if (file_exists(NOVA_SEO_AI_PATH . 'vendor/autoload.php')) {
    require_once NOVA_SEO_AI_PATH . 'vendor/autoload.php';
}

/**
 * Initialize NOVA SEO AI Plugin.
 */
function nova_seo_ai_init() {
    if (class_exists(\NovaSEOAI\Core\Plugin::class)) {
        \NovaSEOAI\Core\Plugin::get_instance()->boot();
    }
}
add_action('plugins_loaded', 'nova_seo_ai_init');

/**
 * Plugin activation hook.
 */
register_activation_hook(__FILE__, function () {
    if (class_exists(\NovaSEOAI\Core\Plugin::class)) {
        \NovaSEOAI\Core\Plugin::get_instance()->activate();
    }
});

/**
 * Plugin deactivation hook.
 */
register_deactivation_hook(__FILE__, function () {
    if (class_exists(\NovaSEOAI\Core\Plugin::class)) {
        \NovaSEOAI\Core\Plugin::get_instance()->deactivate();
    }
});
