<?php

namespace NovaSEOAI\SEO;

/**
 * Indexable Engine - Centralized SEO indexing and metadata storage for URLs and posts.
 */
class IndexableEngine {
    public function get_indexable_by_object(int $object_id, string $object_type = 'post'): array {
        global $wpdb;
        if (isset($wpdb) && method_exists($wpdb, 'get_row')) {
            $table = $wpdb->prefix . 'nova_seo_indexables';
            $row = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$table} WHERE object_id = %d AND object_type = %s", $object_id, $object_type), ARRAY_A);
            if ($row) {
                return $row;
            }
        }

        // Optimization: Resolve URL once and compute timestamp once to avoid redundant WordPress permalink resolution and date formatting.
        $resolved_url = $this->resolve_url($object_id, $object_type);
        $current_time = date('Y-m-d H:i:s');

        // Return default normalized structure
        return [
            'id'                  => 0,
            'object_id'           => $object_id,
            'object_type'         => $object_type,
            'url'                 => $resolved_url,
            'canonical'           => $resolved_url,
            'title'               => 'Default Title',
            'meta_description'    => 'Default meta description.',
            'robots'              => 'index,follow',
            'og_title'            => 'Default OG Title',
            'og_description'      => 'Default OG Description',
            'og_image'            => '',
            'twitter_title'       => 'Default Twitter Title',
            'twitter_description' => 'Default Twitter Description',
            'focus_keyword'       => '',
            'keywords'            => '[]',
            'schema_type'         => 'WebPage',
            'score'               => 85.0,
            'content_score'       => 80.0,
            'technical_score'     => 90.0,
            'ai_score'            => 85.0,
            'last_crawled_at'     => $current_time,
            'updated_at'          => $current_time,
        ];
    }

    public function resolve_url(int $object_id, string $object_type = 'post'): string {
        if ($object_type === 'post' && function_exists('get_permalink')) {
            $url = get_permalink($object_id);
            if ($url) {
                return $url;
            }
        }
        if ($object_type === 'term' && function_exists('get_term_link')) {
            $url = get_term_link($object_id);
            if (!is_wp_error($url) && $url) {
                return $url;
            }
        }
        if (function_exists('home_url')) {
            return home_url('/?p=' . $object_id);
        }
        return 'https://example.com/object/' . $object_id;
    }

    public function save_indexable(array $data): bool {
        global $wpdb;
        if (!isset($data['object_id'])) {
            return false;
        }

        $object_type = $data['object_type'] ?? 'post';

        if (isset($wpdb) && method_exists($wpdb, 'replace')) {
            $table = $wpdb->prefix . 'nova_seo_indexables';
            $wpdb->replace($table, [
                'object_id'           => $data['object_id'],
                'object_type'         => $object_type,
                'url'                 => $data['url'] ?? $this->resolve_url($data['object_id'], $object_type),
                'canonical'           => $data['canonical'] ?? '',
                'title'               => $data['title'] ?? '',
                'meta_description'    => $data['meta_description'] ?? '',
                'robots'              => $data['robots'] ?? 'index,follow',
                'og_title'            => $data['og_title'] ?? '',
                'og_description'      => $data['og_description'] ?? '',
                'og_image'            => $data['og_image'] ?? '',
                'twitter_title'       => $data['twitter_title'] ?? '',
                'twitter_description' => $data['twitter_description'] ?? '',
                'focus_keyword'       => $data['focus_keyword'] ?? '',
                'keywords'            => is_array($data['keywords'] ?? null) ? json_encode($data['keywords']) : ($data['keywords'] ?? '[]'),
                'schema_type'         => $data['schema_type'] ?? 'WebPage',
                'score'               => $data['score'] ?? 0,
                'content_score'       => $data['content_score'] ?? 0,
                'technical_score'     => $data['technical_score'] ?? 0,
                'ai_score'            => $data['ai_score'] ?? 0,
                'updated_at'          => date('Y-m-d H:i:s'),
            ]);
            return true;
        }
        return true;
    }
}
