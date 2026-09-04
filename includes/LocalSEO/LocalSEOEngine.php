<?php

namespace NovaSEOAI\LocalSEO;

/**
 * Local SEO Engine - Manages business locations, services, and local landing pages.
 */
class LocalSEOEngine {
    public function get_location_data(int $location_id = 0): array {
        return [
            'id'             => $location_id,
            'name'           => 'Sede Bari Center',
            'street_address' => 'Via Roma 100',
            'locality'       => 'Bari',
            'region'         => 'Puglia',
            'postal_code'    => '70121',
            'country'        => 'IT',
            'telephone'      => '+39 080 1234567',
            'latitude'       => 41.1259,
            'longitude'      => 16.8721,
            'opening_hours'  => ['Mo-Fr 09:00-18:00'],
            'area_served'    => ['Bari', 'Modugno', 'Trani'],
        ];
    }

    public function generate_local_landing_page_data(string $city, string $service): array {
        return [
            'title'            => "{$service} a {$city} - Installazione e Assistenza",
            'meta_description' => "Servizio professionale di {$service} a {$city} e provincia. Richiedi preventivo gratuito.",
            'h1'               => "{$service} a {$city}",
            'target_city'      => $city,
            'target_service'   => $service,
            'schema_type'      => 'LocalBusiness',
        ];
    }
}
