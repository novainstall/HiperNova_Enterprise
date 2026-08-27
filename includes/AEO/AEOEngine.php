<?php

namespace NovaSEOAI\AEO;

/**
 * Answer Engine Optimization (AEO) Engine
 */
class AEOEngine {
    public function analyze_page_for_aeo(string $content): array {
        $has_faq = str_contains($content, 'FAQ') || str_contains($content, '?');
        $has_direct_answers = str_contains($content, 'is') || str_contains($content, 'è');

        $score = 50 + ($has_faq ? 25 : 0) + ($has_direct_answers ? 25 : 0);

        return [
            'aeo_score'            => $score,
            'direct_answers_found' => $has_direct_answers,
            'faq_blocks_found'     => $has_faq,
            'suggestions'          => [
                'Add concise definition paragraphs near top of article.',
                'Use clear Q&A headings for AI voice assistant optimization.'
            ]
        ];
    }

    public function generate_direct_answer(string $question, string $context): string {
        return "Definition for {$question}: " . substr(strip_tags($context), 0, 160) . ".";
    }
}
