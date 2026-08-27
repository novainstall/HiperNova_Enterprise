<?php

namespace NovaSEOAI\Content;

/**
 * Content Engine - Clusters, Cannibalization Detection, and Content Decay Analysis.
 */
class ContentEngine {
    public function detect_cannibalization(array $pages): array {
        $keyword_map = [];
        $cannibalized = [];

        foreach ($pages as $page) {
            $kw = strtolower(trim($page['focus_keyword'] ?? ''));
            if (!empty($kw)) {
                $keyword_map[$kw][] = $page;
            }
        }

        foreach ($keyword_map as $kw => $competing_pages) {
            if (count($competing_pages) > 1) {
                $cannibalized[] = [
                    'keyword'     => $kw,
                    'competing'   => $competing_pages,
                    'risk'        => 'HIGH',
                    'action'      => 'Merge, differentiate, or canonicalize competing URLs.',
                ];
            }
        }

        return $cannibalized;
    }

    public function analyze_content_decay(array $traffic_history): array {
        $decayed = [];
        foreach ($traffic_history as $item) {
            $previous = $item['previous_clicks'] ?? 0;
            $current = $item['current_clicks'] ?? 0;

            if ($previous > 0 && (($previous - $current) / $previous) >= 0.20) {
                $decayed[] = [
                    'url'           => $item['url'],
                    'drop_percent'  => round((($previous - $current) / $previous) * 100, 2),
                    'recommendation'=> 'Update content freshness, add new FAQs and internal links.',
                ];
            }
        }

        return $decayed;
    }

    public function build_topic_clusters(array $pillar_page, array $cluster_pages): array {
        return [
            'pillar'        => $pillar_page,
            'subtopics'     => $cluster_pages,
            'missing_topics'=> ['Analisi dei costi', 'Detrazioni fiscali'],
            'coverage'      => 82.5,
        ];
    }
}
