<?php

namespace NovaSEOAI\SearchConsole;

/**
 * Search Console & Opportunity Engine
 */
class SearchConsoleEngine {
    public function get_performance_summary(): array {
        return [
            'clicks'      => 12450,
            'impressions' => 450000,
            'ctr'         => 2.76,
            'avg_position'=> 11.4,
        ];
    }

    public function generate_opportunities(): array {
        return [
            [
                'query'          => 'fotovoltaico bari',
                'position'       => 8.4,
                'impressions'    => 4820,
                'ctr'            => 2.1,
                'opportunity'    => 'HIGH',
                'score'          => 88,
                'suggested_action'=> 'Improve title, add local entity signals, add FAQ schema.',
            ],
            [
                'query'          => 'pannelli solari puglia',
                'position'       => 12.1,
                'impressions'    => 3200,
                'ctr'            => 1.4,
                'opportunity'    => 'VERY HIGH',
                'score'          => 94,
                'suggested_action'=> 'Build topic cluster and add internal links from homepage.',
            ],
        ];
    }

    public function classify_intent(string $keyword): string {
        $keyword = strtolower($keyword);
        if (str_contains($keyword, 'comprare') || str_contains($keyword, 'prezzo') || str_contains($keyword, 'costo')) {
            return 'Transactional';
        }
        if (str_contains($keyword, 'dove') || str_contains($keyword, 'bari') || str_contains($keyword, 'vicino a me')) {
            return 'Local';
        }
        if (str_contains($keyword, 'come') || str_contains($keyword, 'cos\'è') || str_contains($keyword, 'guida')) {
            return 'Informational';
        }
        return 'Commercial';
    }
}
