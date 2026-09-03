<?php

namespace NovaSEOAI\Schema;

/**
 * Schema Engine - Builds single-graph JSON-LD structures for Schema.org compliance.
 */
class SchemaEngine {
    private array $graph = [];

    public function reset(): self {
        $this->graph = [];
        return $this;
    }

    public function add_piece(array $piece): self {
        if (!empty($piece)) {
            $this->graph[] = $piece;
        }
        return $this;
    }

    public function generate_organization_schema(array $data = []): array {
        return [
            '@type' => 'Organization',
            '@id'   => ($data['url'] ?? 'https://example.com') . '#organization',
            'name'  => $data['name'] ?? 'My Organization',
            'url'   => $data['url'] ?? 'https://example.com',
            'logo'  => $data['logo'] ?? '',
        ];
    }

    public function generate_local_business_schema(array $data = []): array {
        $schema = [
            '@type'       => $data['type'] ?? 'LocalBusiness',
            '@id'         => ($data['url'] ?? 'https://example.com') . '#localbusiness',
            'name'        => $data['name'] ?? 'My Business',
            'url'         => $data['url'] ?? 'https://example.com',
            'telephone'   => $data['telephone'] ?? '',
            'address'     => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => $data['street_address'] ?? '',
                'addressLocality' => $data['locality'] ?? '',
                'addressRegion'   => $data['region'] ?? '',
                'postalCode'      => $data['postal_code'] ?? '',
                'addressCountry'  => $data['country'] ?? 'IT',
            ],
        ];

        if (!empty($data['latitude']) && !empty($data['longitude'])) {
            $schema['geo'] = [
                '@type'     => 'GeoCoordinates',
                'latitude'  => $data['latitude'],
                'longitude' => $data['longitude'],
            ];
        }

        return $schema;
    }

    public function generate_article_schema(array $data = []): array {
        return [
            '@type'            => $data['type'] ?? 'Article',
            '@id'              => ($data['url'] ?? 'https://example.com') . '#article',
            'headline'         => $data['title'] ?? '',
            'description'      => $data['description'] ?? '',
            'datePublished'    => $data['date_published'] ?? date('c'),
            'dateModified'     => $data['date_modified'] ?? date('c'),
            'author'           => [
                '@type' => 'Person',
                'name'  => $data['author_name'] ?? 'Admin',
            ],
            'publisher'        => [
                '@id'   => ($data['site_url'] ?? 'https://example.com') . '#organization',
            ],
            'mainEntityOfPage' => $data['url'] ?? '',
        ];
    }

    public function generate_product_schema(array $data = []): array {
        return [
            '@type'       => 'Product',
            '@id'         => ($data['url'] ?? 'https://example.com') . '#product',
            'name'        => $data['name'] ?? '',
            'description' => $data['description'] ?? '',
            'sku'         => $data['sku'] ?? '',
            'offers'      => [
                '@type'         => 'Offer',
                'price'         => $data['price'] ?? '0.00',
                'priceCurrency' => $data['currency'] ?? 'EUR',
                'availability'  => 'https://schema.org/InStock',
            ],
        ];
    }

    public function generate_faq_schema(array $faqs): array {
        $entities = [];
        foreach ($faqs as $faq) {
            if (!empty($faq['question']) && !empty($faq['answer'])) {
                $entities[] = [
                    '@type'          => 'Question',
                    'name'           => $faq['question'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => $faq['answer'],
                    ],
                ];
            }
        }

        return [
            '@type'      => 'FAQPage',
            'mainEntity' => $entities,
        ];
    }

    public function generate_breadcrumb_schema(array $crumbs): array {
        $list_items = [];
        foreach ($crumbs as $index => $crumb) {
            $list_items[] = [
                '@type'    => 'ListItem',
                'position' => $index + 1,
                'name'     => $crumb['name'],
                'item'     => $crumb['url'] ?? '',
            ];
        }

        return [
            '@type'           => 'BreadcrumbList',
            'itemListElement' => $list_items,
        ];
    }

    public function build_graph(): array {
        return [
            '@context' => 'https://schema.org',
            '@graph'   => $this->graph,
        ];
    }

    public function render_json_ld(): string {
        return '<script type="application/ld+json">' . json_encode($this->build_graph(), JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>';
    }
}
