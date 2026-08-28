<?php

namespace NovaSEOAI\Modules\Dashboard;

use NovaSEOAI\Security\SecurityManager;

class DashboardController {
    public function register_admin_menu(): void {
        if (function_exists('add_action')) {
            add_action('admin_menu', [$this, 'add_menu_pages']);
        }
    }

    public function add_menu_pages(): void {
        if (!function_exists('add_menu_page')) {
            return;
        }

        add_menu_page(
            'NOVA SEO AI',
            'NOVA SEO AI',
            SecurityManager::CAPABILITY_MANAGE,
            'nova-seo-ai',
            [$this, 'render_dashboard'],
            'dashicons-chart-area',
            30
        );
    }

    public function render_dashboard(): void {
        ?>
        <div class="wrap nova-seo-dashboard">
            <h1>NOVA SEO AI ENGINE - Dashboard</h1>
            <div class="nova-seo-health-card">
                <h2>SEO Health Score: 87/100</h2>
                <p>Organic Clicks: +18% | Organic Impressions: +24% | Avg Position: 9.2</p>
            </div>
            <div class="nova-seo-action-center">
                <h3>Top 10 Actions</h3>
                <ul>
                    <li>Fix 12 orphan pages (Impact: HIGH | Effort: LOW)</li>
                    <li>Improve 8 meta titles (Impact: HIGH | Effort: LOW)</li>
                    <li>Add Service Schema (Impact: MEDIUM | Effort: LOW)</li>
                </ul>
            </div>
        </div>
        <?php
    }
}
