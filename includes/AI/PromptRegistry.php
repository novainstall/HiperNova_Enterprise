<?php

namespace NovaSEOAI\AI;

class PromptRegistry {
    private array $prompts = [
        'seo_title' => [
            'id' => 'seo_title',
            'version' => '1.0',
            'system_prompt' => 'You are an expert SEO copywriter. Generate click-worthy, keyword-optimized titles.',
            'user_template' => 'Topic: {{topic}}. Focus Keyword: {{keyword}}.'
        ],
        'meta_description' => [
            'id' => 'meta_description',
            'version' => '1.0',
            'system_prompt' => 'Create compelling meta descriptions within 155 characters.',
            'user_template' => 'Summary: {{content_summary}}. Focus Keyword: {{keyword}}.'
        ],
        'content_brief' => [
            'id' => 'content_brief',
            'version' => '1.0',
            'system_prompt' => 'Generate comprehensive content briefs with outline, intent, and semantic entities.',
            'user_template' => 'Keyword: {{keyword}}. Target Audience: {{audience}}.'
        ]
    ];

    public function get_prompt(string $id): ?array {
        return $this->prompts[$id] ?? null;
    }

    public function compile_prompt(string $id, array $vars): string {
        $prompt = $this->get_prompt($id);
        if (!$prompt) {
            return '';
        }

        $template = $prompt['user_template'];
        foreach ($vars as $key => $value) {
            $template = str_replace('{{' . $key . '}}', (string)$value, $template);
        }

        return $prompt['system_prompt'] . "\n" . $template;
    }
}
