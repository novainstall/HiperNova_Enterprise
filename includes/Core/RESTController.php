<?php

namespace NovaSEOAI\Core;

use NovaSEOAI\Security\SecurityManager;

/**
 * Base REST Controller for /nova-seo/v1 API endpoints
 */
class RESTController {
    protected string $namespace = 'nova-seo/v1';

    public function register_routes(): void {
        if (!function_exists('add_action')) {
            return;
        }

        add_action('rest_api_init', function () {
            register_rest_route($this->namespace, '/dashboard', [
                'methods'             => 'GET',
                'callback'            => [$this, 'get_dashboard_data'],
                'permission_callback' => [$this, 'check_permission'],
            ]);

            register_rest_route($this->namespace, '/settings', [
                [
                    'methods'             => 'GET',
                    'callback'            => [$this, 'get_settings'],
                    'permission_callback' => [$this, 'check_permission'],
                ],
                [
                    'methods'             => 'POST',
                    'callback'            => [$this, 'update_settings'],
                    'permission_callback' => [$this, 'check_permission'],
                ],
            ]);
        });
    }

    public function check_permission($request): bool {
        return SecurityManager::check_capability(SecurityManager::CAPABILITY_MANAGE);
    }

    public function get_dashboard_data($request) {
        $data = [
            'health_score'       => 87,
            'organic_clicks'     => '+18%',
            'organic_impressions'=> '+24%',
            'avg_position'       => 9.2,
            'ai_visibility'      => 74,
            'aeo_score'          => 81,
            'geo_score'          => 69,
            'local_seo_score'    => 93,
        ];
        return function_exists('rest_ensure_response') ? rest_ensure_response($data) : $data;
    }

    public function get_settings($request) {
        $settings = get_option('nova_seo_ai_settings', [
            'ai_provider'    => 'gemini',
            'ai_model'       => 'gemini-1.5-pro',
            'privacy_mode'   => 'HYBRID',
            'local_fallback' => true,
        ]);
        return function_exists('rest_ensure_response') ? rest_ensure_response($settings) : $settings;
    }

    public function update_settings($request) {
        $params = $request ? $request->get_json_params() : [];
        if (empty($params) && isset($_POST['settings'])) {
            $params = $_POST['settings'];
        }
        $clean = SecurityManager::sanitize_array((array) $params);
        update_option('nova_seo_ai_settings', $clean);

        return function_exists('rest_ensure_response') ? rest_ensure_response(['success' => true, 'settings' => $clean]) : ['success' => true, 'settings' => $clean];
    }

    public function get_namespace(): string {
        return $this->namespace;
    }
}
