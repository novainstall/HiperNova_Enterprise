<?php

namespace NovaSEOAI\Core;

/**
 * Database Migration Manager using dbDelta and 12 custom tables.
 */
class DatabaseManager {
    public static function create_tables(): void {
        global $wpdb;

        $charset_collate = '';
        if (!empty($wpdb->charset)) {
            $charset_collate = "DEFAULT CHARACTER SET {$wpdb->charset}";
        }
        if (!empty($wpdb->collate)) {
            $charset_collate .= " COLLATE {$wpdb->collate}";
        }

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $p = $wpdb->prefix . 'nova_seo_';

        $sql = "
CREATE TABLE {$p}indexables (
    id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    object_id bigint(20) UNSIGNED NOT NULL DEFAULT 0,
    object_type varchar(50) NOT NULL DEFAULT 'post',
    url text NOT NULL,
    canonical text DEFAULT NULL,
    title text DEFAULT NULL,
    meta_description text DEFAULT NULL,
    robots varchar(100) DEFAULT 'index,follow',
    og_title text DEFAULT NULL,
    og_description text DEFAULT NULL,
    og_image text DEFAULT NULL,
    twitter_title text DEFAULT NULL,
    twitter_description text DEFAULT NULL,
    focus_keyword varchar(255) DEFAULT NULL,
    keywords text DEFAULT NULL,
    schema_type varchar(100) DEFAULT 'WebPage',
    score float DEFAULT 0,
    content_score float DEFAULT 0,
    technical_score float DEFAULT 0,
    ai_score float DEFAULT 0,
    last_crawled_at datetime DEFAULT NULL,
    updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY object_lookup (object_id, object_type),
    KEY score_idx (score)
) {$charset_collate};

CREATE TABLE {$p}keywords (
    id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    keyword varchar(255) NOT NULL,
    volume int(11) DEFAULT 0,
    difficulty int(11) DEFAULT 0,
    intent varchar(50) DEFAULT 'Informational',
    country varchar(10) DEFAULT 'US',
    language varchar(10) DEFAULT 'en',
    location varchar(100) DEFAULT NULL,
    position float DEFAULT 0,
    ctr float DEFAULT 0,
    impressions int(11) DEFAULT 0,
    clicks int(11) DEFAULT 0,
    trend text DEFAULT NULL,
    related_entities text DEFAULT NULL,
    created_at datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY keyword_idx (keyword(191))
) {$charset_collate};

CREATE TABLE {$p}entities (
    id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    name varchar(255) NOT NULL,
    type varchar(100) NOT NULL DEFAULT 'Thing',
    description text DEFAULT NULL,
    same_as text DEFAULT NULL,
    prominence float DEFAULT 0,
    created_at datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY name_idx (name(191))
) {$charset_collate};

CREATE TABLE {$p}audits (
    id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    url text NOT NULL,
    status_code int(11) DEFAULT 200,
    technical_issues text DEFAULT NULL,
    content_issues text DEFAULT NULL,
    score float DEFAULT 0,
    crawled_at datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) {$charset_collate};

CREATE TABLE {$p}redirects (
    id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    source_url text NOT NULL,
    target_url text NOT NULL,
    status_code int(11) NOT NULL DEFAULT 301,
    type varchar(20) DEFAULT 'exact',
    hits int(11) DEFAULT 0,
    last_accessed datetime DEFAULT NULL,
    is_active tinyint(1) DEFAULT 1,
    created_at datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) {$charset_collate};

CREATE TABLE {$p}links (
    id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    source_id bigint(20) UNSIGNED NOT NULL,
    target_id bigint(20) UNSIGNED NOT NULL,
    anchor_text varchar(255) NOT NULL,
    link_type varchar(50) DEFAULT 'internal',
    confidence float DEFAULT 0,
    status varchar(20) DEFAULT 'suggested',
    created_at datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) {$charset_collate};

CREATE TABLE {$p}ai_jobs (
    id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    job_type varchar(100) NOT NULL,
    payload text NOT NULL,
    status varchar(50) DEFAULT 'pending',
    result text DEFAULT NULL,
    attempts int(11) DEFAULT 0,
    created_at datetime DEFAULT CURRENT_TIMESTAMP,
    updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) {$charset_collate};

CREATE TABLE {$p}ai_usage (
    id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    provider varchar(50) NOT NULL,
    model varchar(100) NOT NULL,
    prompt_tokens int(11) DEFAULT 0,
    completion_tokens int(11) DEFAULT 0,
    estimated_cost float DEFAULT 0,
    is_local tinyint(1) DEFAULT 0,
    is_cached tinyint(1) DEFAULT 0,
    created_at datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) {$charset_collate};

CREATE TABLE {$p}search_console (
    id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    query varchar(255) NOT NULL,
    page text NOT NULL,
    clicks int(11) DEFAULT 0,
    impressions int(11) DEFAULT 0,
    ctr float DEFAULT 0,
    position float DEFAULT 0,
    date date NOT NULL,
    device varchar(20) DEFAULT 'desktop',
    country varchar(10) DEFAULT 'ALL',
    PRIMARY KEY (id)
) {$charset_collate};

CREATE TABLE {$p}competitors (
    id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    domain varchar(255) NOT NULL,
    keyword varchar(255) NOT NULL,
    url text NOT NULL,
    position int(11) DEFAULT 0,
    word_count int(11) DEFAULT 0,
    schema_types text DEFAULT NULL,
    updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) {$charset_collate};

CREATE TABLE {$p}opportunities (
    id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    title varchar(255) NOT NULL,
    description text NOT NULL,
    category varchar(50) DEFAULT 'content',
    priority varchar(20) DEFAULT 'MEDIUM',
    impact float DEFAULT 0,
    effort float DEFAULT 0,
    status varchar(20) DEFAULT 'open',
    payload text DEFAULT NULL,
    created_at datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) {$charset_collate};

CREATE TABLE {$p}schema (
    id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    object_id bigint(20) UNSIGNED NOT NULL,
    object_type varchar(50) NOT NULL DEFAULT 'post',
    schema_type varchar(100) NOT NULL,
    schema_data text NOT NULL,
    is_active tinyint(1) DEFAULT 1,
    created_at datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) {$charset_collate};
";

        dbDelta($sql);
        update_option('nova_seo_ai_db_version', NOVA_SEO_AI_DB_VERSION);
    }
}
