<?php

namespace NovaSEOAI\InternalLinks;

/**
 * Internal Link AI Engine
 */
class InternalLinkEngine {
    public function suggest_links(int $source_id, array $available_pages): array {
        $suggestions = [];
        foreach ($available_pages as $page) {
            if (($page['id'] ?? 0) !== $source_id) {
                $suggestions[] = [
                    'source_id'  => $source_id,
                    'target_id'  => $page['id'] ?? 0,
                    'target_url' => $page['url'] ?? '',
                    'anchor'     => $page['focus_keyword'] ?? $page['title'] ?? 'Learn More',
                    'confidence' => 0.93,
                ];
            }
        }
        return $suggestions;
    }
}
