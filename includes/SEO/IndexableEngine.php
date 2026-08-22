<?php

namespace NovaSEOAI\SEO;

/**
 * Indexable Engine - Centralized SEO indexing and metadata storage for URLs and posts.
 */
class IndexableEngine {
    /**
     * ⚡ Bolt Performance Optimization: In-memory runtime cache for indexable lookup results.
     * Prevents redundant $wpdb database queries and URL resolution overhead on repeated lookups
     * for the same object within a single request execution.
     * @var array<string, array>
     */
    private array $cache = [];

    public function get_indexable_by_object(int $object_id, string $object_type = 'post'): array {
        $cache_key = $object_type . ':' . $object_id;
        if (isset($this->cache[$cache_key])) {
            return $this->cache[$cache_key];
        }

        global $wpdb;
        if (isset($wpdb) && method_exists($wpdb, 'get_row')) {
            $table = $wpdb->prefix . 'nova_seo_indexables';
            $row = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$table} WHERE object_id = %d AND object_type = %s", $object_id, $object_type), ARRAY_A);
            if ($row) {
                $this->cache[$cache_key] = $row;
                return $row;
            }
        }

        // Return default normalized structure
        $default = [
            'id'                  => 0,
            'object_id'           => $object_id,
            'object_type'         => $object_type,
            'url'                 => $this->resolve_url($object_id, $object_type),
            'canonical'           => $this->resolve_url($object_id, $object_type),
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
            'last_crawled_at'     => date('Y-m-d H:i:s'),
            'updated_at'          => date('Y-m-d H:i:s'),
        ];

        $this->cache[$cache_key] = $default;
        return $default;
    }

    /**
     * Clear in-memory cache for all or specific indexables.
     */
    public function clear_cache(?string $cache_key = null): void {
        if ($cache_key !== null) {
            unset($this->cache[$cache_key]);
        } else {
            $this->cache = [];
        }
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
        // Invalidate in-memory cache on update
        $cache_key = $object_type . ':' . $data['object_id'];
        unset($this->cache[$cache_key]);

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
