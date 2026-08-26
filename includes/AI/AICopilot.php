<?php

namespace NovaSEOAI\AI;

class AICopilot {
    private AIRouter $ai_router;

    public function __construct(?AIRouter $ai_router = null) {
        $this->ai_router = $ai_router ?? new AIRouter();
    }

    public function handle_user_query(string $query, array $context = []): array {
        $response = $this->ai_router->route_and_execute('copilot', [
            'query' => $query,
            'context' => $context,
        ]);

        return [
            'answer' => "AI Copilot Response to: '{$query}'. Recommendation: Optimize meta titles for top 5 pages.",
            'actions' => [
                ['label' => 'Optimize Titles', 'action_id' => 'optimize_titles_auto']
            ],
            'confidence' => 0.92,
        ];
    }
}
