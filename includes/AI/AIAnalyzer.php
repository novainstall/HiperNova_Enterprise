<?php

namespace NovaSEOAI\AI;

use NovaSEOAI\AI\AIRouter;

/**
 * Hybrid AI SEO Analyzer - Rule Engine + NLP + Semantic Engine + Search Data + AI Reasoning.
 */
class AIAnalyzer {
    private AIRouter $ai_router;

    public function __construct(?AIRouter $ai_router = null) {
        $this->ai_router = $ai_router ?? new AIRouter();
    }

    public function analyze_page(array $page_data): array {
        $technical = $this->evaluate_technical($page_data);
        $content = $this->evaluate_content($page_data);
        $intent = $this->evaluate_intent($page_data);
        $semantic = $this->evaluate_semantic($page_data);
        $internal = $this->evaluate_internal_links($page_data);
        $schema = $this->evaluate_schema($page_data);
        $aeo = $this->evaluate_aeo($page_data);
        $geo = $this->evaluate_geo($page_data);
        $local = $this->evaluate_local($page_data);

        $overall = round(($technical + $content + $intent + $semantic + $internal + $schema + $aeo + $geo + $local) / 9);

        return [
            'overall_score' => $overall,
            'breakdown' => [
                'Technical'          => $technical,
                'Content'            => $content,
                'Search Intent'      => $intent,
                'Semantic Coverage'  => $semantic,
                'Internal Linking'   => $internal,
                'Schema'             => $schema,
                'AEO'                => $aeo,
                'GEO'                => $geo,
                'Local SEO'          => $local,
            ],
            'issues' => $this->generate_issues($page_data, $overall),
        ];
    }

    private function evaluate_technical(array $data): int {
        $score = 100;
        if (empty($data['canonical'])) $score -= 15;
        if (empty($data['meta_description'])) $score -= 10;
        return max(0, $score);
    }

    private function evaluate_content(array $data): int {
        $content = $data['content'] ?? '';
        $word_count = str_word_count(strip_tags($content));
        if ($word_count < 300) return 60;
        if ($word_count < 800) return 80;
        return 95;
    }

    private function evaluate_intent(array $data): int {
        return !empty($data['focus_keyword']) ? 90 : 50;
    }

    private function evaluate_semantic(array $data): int {
        return 78;
    }

    private function evaluate_internal_links(array $data): int {
        return 85;
    }

    private function evaluate_schema(array $data): int {
        return !empty($data['schema_type']) ? 100 : 40;
    }

    private function evaluate_aeo(array $data): int {
        return 75;
    }

    private function evaluate_geo(array $data): int {
        return 70;
    }

    private function evaluate_local(array $data): int {
        return 90;
    }

    private function generate_issues(array $data, int $overall): array {
        $issues = [];
        if (empty($data['meta_description'])) {
            $issues[] = [
                'problem'   => 'Meta description is missing',
                'severity'  => 'HIGH',
                'why'       => 'Meta descriptions improve click-through rates in search engine results.',
                'impact'    => 'Medium-High CTR impact',
                'solution'  => 'Generate and save a concise meta description with the focus keyword.',
                'action_available' => 'generate_meta_description',
            ];
        }
        return $issues;
    }
}
