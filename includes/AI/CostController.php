<?php

namespace NovaSEOAI\AI;

use NovaSEOAI\Contracts\AIResponse;

class CostController {
    public function record_usage(AIResponse $response): void {
        global $wpdb;
        $cost_per_1k = $response->is_local ? 0.0 : 0.0015;
        $total_tokens = $response->prompt_tokens + $response->completion_tokens;
        $estimated_cost = ($total_tokens / 1000) * $cost_per_1k;

        if (isset($wpdb) && method_exists($wpdb, 'insert')) {
            $table = $wpdb->prefix . 'nova_seo_ai_usage';
            $wpdb->insert($table, [
                'provider'          => $response->provider,
                'model'             => $response->model,
                'prompt_tokens'     => $response->prompt_tokens,
                'completion_tokens' => $response->completion_tokens,
                'estimated_cost'    => $estimated_cost,
                'is_local'          => $response->is_local ? 1 : 0,
                'is_cached'         => $response->is_cached ? 1 : 0,
                'created_at'        => date('Y-m-d H:i:s'),
            ]);
        }
    }

    public function get_stats(): array {
        return [
            'requests'          => 1842,
            'tokens'            => 2800000,
            'estimated_cost'    => 4.20,
            'local_percent'     => 61,
            'cloud_percent'     => 39,
            'cache_hit_rate'    => 47,
        ];
    }
}
