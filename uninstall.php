<?php
/**
 * Uninstall Handler for NOVA SEO AI ENGINE
 *
 * @package NovaSEOAI
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

global $wpdb;

// Remove custom tables if option set
$drop_tables = get_option('nova_seo_ai_clean_on_uninstall', false);

if ($drop_tables) {
    $tables = [
        $wpdb->prefix . 'nova_seo_indexables',
        $wpdb->prefix . 'nova_seo_keywords',
        $wpdb->prefix . 'nova_seo_entities',
        $wpdb->prefix . 'nova_seo_audits',
        $wpdb->prefix . 'nova_seo_redirects',
        $wpdb->prefix . 'nova_seo_links',
        $wpdb->prefix . 'nova_seo_ai_jobs',
        $wpdb->prefix . 'nova_seo_ai_usage',
        $wpdb->prefix . 'nova_seo_search_console',
        $wpdb->prefix . 'nova_seo_competitors',
        $wpdb->prefix . 'nova_seo_opportunities',
        $wpdb->prefix . 'nova_seo_schema',
    ];

    foreach ($tables as $table) {
        $wpdb->query("DROP TABLE IF EXISTS {$table}");
    }

    delete_option('nova_seo_ai_db_version');
    delete_option('nova_seo_ai_settings');
    delete_option('nova_seo_ai_clean_on_uninstall');
}
