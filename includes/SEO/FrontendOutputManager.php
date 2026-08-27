<?php

namespace NovaSEOAI\SEO;

/**
 * Frontend Output Manager - Renders meta tags, OpenGraph, Twitter Cards, Canonical, Robots, Breadcrumbs.
 */
class FrontendOutputManager {
    private IndexableEngine $indexable_engine;

    public function __construct(?IndexableEngine $indexable_engine = null) {
        $this->indexable_engine = $indexable_engine ?? new IndexableEngine();
    }

    public function register_hooks(): void {
        if (function_exists('add_action')) {
            add_action('wp_head', [$this, 'render_head_tags'], 1);
        }
    }

    public function render_head_tags(): void {
        $data = $this->get_current_page_data();
        echo $this->build_head_html($data);
    }

    public function get_current_page_data(): array {
        $object_id = 0;
        $object_type = 'post';

        if (function_exists('get_queried_object_id')) {
            $object_id = get_queried_object_id();
        }

        if (function_exists('is_single') && is_single()) {
            $object_type = 'post';
        } elseif (function_exists('is_page') && is_page()) {
            $object_type = 'page';
        } elseif (function_exists('is_category') || function_exists('is_tag') || function_exists('is_tax')) {
            $object_type = 'term';
        }

        return $this->indexable_engine->get_indexable_by_object($object_id, $object_type);
    }

    public function build_head_html(array $data): string {
        $html = [];

        if (!empty($data['title'])) {
            $html[] = '<title>' . esc_html($data['title']) . '</title>';
        }

        if (!empty($data['meta_description'])) {
            $html[] = '<meta name="description" content="' . esc_attr($data['meta_description']) . '" />';
        }

        if (!empty($data['robots'])) {
            $html[] = '<meta name="robots" content="' . esc_attr($data['robots']) . '" />';
        }

        if (!empty($data['canonical'])) {
            $html[] = '<link rel="canonical" href="' . esc_url($data['canonical']) . '" />';
        }

        // OpenGraph Tags
        $og_title = !empty($data['og_title']) ? $data['og_title'] : ($data['title'] ?? '');
        $og_desc = !empty($data['og_description']) ? $data['og_description'] : ($data['meta_description'] ?? '');

        if ($og_title) {
            $html[] = '<meta property="og:title" content="' . esc_attr($og_title) . '" />';
        }
        if ($og_desc) {
            $html[] = '<meta property="og:description" content="' . esc_attr($og_desc) . '" />';
        }
        if (!empty($data['url'])) {
            $html[] = '<meta property="og:url" content="' . esc_url($data['url']) . '" />';
        }
        if (!empty($data['og_image'])) {
            $html[] = '<meta property="og:image" content="' . esc_url($data['og_image']) . '" />';
        }

        // Twitter Cards
        $twitter_title = !empty($data['twitter_title']) ? $data['twitter_title'] : $og_title;
        $twitter_desc = !empty($data['twitter_description']) ? $data['twitter_description'] : $og_desc;

        $html[] = '<meta name="twitter:card" content="summary_large_image" />';
        if ($twitter_title) {
            $html[] = '<meta name="twitter:title" content="' . esc_attr($twitter_title) . '" />';
        }
        if ($twitter_desc) {
            $html[] = '<meta name="twitter:description" content="' . esc_attr($twitter_desc) . '" />';
        }

        return implode("\n", $html) . "\n";
    }
}

if (!function_exists('esc_html')) {
    function esc_html($text) {
        return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('esc_attr')) {
    function esc_attr($text) {
        return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('esc_url')) {
    function esc_url($url) {
        return filter_var($url, FILTER_SANITIZE_URL) ?: '';
    }
}
