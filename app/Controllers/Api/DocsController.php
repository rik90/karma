<?php

namespace App\Controllers\Api;

use CodeIgniter\Controller;

class DocsController extends Controller
{
    /**
     * GET /api/docs
     * Interactive Swagger UI
     */
    public function index()
    {
        $specUrl = site_url('api/docs/openapi.json');
        $adminUrl = site_url('admin/login');
        $faviconUrl = base_url('favicon.png');
        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Karma (কর্মা) REST API Documentation</title>
  <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5.11.0/swagger-ui.css" />
  <link rel="icon" type="image/png" href="{$faviconUrl}" />
  <style>
    body { margin: 0; background: #fafafa; font-family: Inter, sans-serif; }
    .topbar { background-color: #0B0B0B !important; }
    .swagger-ui .topbar .download-url-wrapper { display: none; }
    .karma-header {
      background: linear-gradient(135deg, #0B0B0B 0%, #1a1a1a 100%);
      color: white;
      padding: 16px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 3px solid #D61F3C;
    }
    .karma-header h1 {
      margin: 0;
      font-size: 20px;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .karma-badge {
      background: #D61F3C;
      color: #fff;
      font-size: 11px;
      font-weight: bold;
      padding: 4px 8px;
      border-radius: 4px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .karma-nav a {
      color: #D4D8E1;
      text-decoration: none;
      font-size: 14px;
      margin-left: 16px;
      padding: 6px 12px;
      border-radius: 4px;
      transition: background 0.2s;
    }
    .karma-nav a:hover {
      background: rgba(255,255,255,0.1);
      color: #fff;
    }
    .karma-nav a.admin-btn {
      background: #D61F3C;
      color: #fff;
    }
  </style>
</head>
<body>
  <div class="karma-header">
    <h1>
      <span>Karma (কর্মা)</span>
      <span class="karma-badge">REST API v1</span>
    </h1>
    <div class="karma-nav">
      <a href="{$specUrl}" target="_blank">Download OpenAPI JSON</a>
      <a href="{$adminUrl}" class="admin-btn">Web Admin Panel &rarr;</a>
    </div>
  </div>
  <div id="swagger-ui"></div>
  <script src="https://unpkg.com/swagger-ui-dist@5.11.0/swagger-ui-bundle.js"></script>
  <script src="https://unpkg.com/swagger-ui-dist@5.11.0/swagger-ui-standalone-preset.js"></script>
  <script>
    window.onload = () => {
      window.ui = SwaggerUIBundle({
        url: '{$specUrl}',
        dom_id: '#swagger-ui',
        deepLinking: true,
        presets: [
          SwaggerUIBundle.presets.apis,
          SwaggerUIStandalonePreset
        ],
        layout: "StandaloneLayout",
        defaultModelsExpandDepth: 1,
        docExpansion: "list"
      });
    };
  </script>
</body>
</html>
HTML;
    }

    /**
     * GET /api/docs/openapi.json
     */
    public function openApiJson()
    {
        $baseUrl = rtrim(base_url('api/v1'), '/');
        $isLocal = str_contains($baseUrl, 'localhost')
            || str_contains($baseUrl, '127.0.0.1')
            || str_contains($baseUrl, '.local');

        $spec = [
            'openapi' => '3.0.3',
            'info' => [
                'title'       => 'Karma (কর্মা) E-Commerce REST API',
                'description' => 'Complete backend REST API for Karma Dashakarma Puja Kit & Samagri mobile app (Android & iOS) and Web Admin Panel.',
                'version'     => '1.0.0',
            ],
            'servers' => [
                [
                    'url'         => $baseUrl,
                    'description' => $isLocal ? 'Local Development Server' : 'Live Server (Production)',
                ],
            ],
            'tags' => [
                ['name' => 'Localization & Config', 'description' => 'Dynamic UI strings (EN & BN), SLA banners, and Pincode delivery rules'],
                ['name' => 'Puja Kits Catalog', 'description' => 'All Puja Kits, Kit Tiers (Homely & Idol), and itemized Dashakarma contents'],
                ['name' => 'Add-on Samagri', 'description' => '"Do you need anything?" standalone groceries and worship essentials'],
                ['name' => 'Kriya Karma Packages', 'description' => 'Vedic ceremony packages (Annaprason, Marriage, Shradhyanusthan, Poita)'],
                ['name' => 'Custom Puja Lists', 'description' => 'Handwritten/PDF list uploads, quotation, and approval workflow'],
                ['name' => 'Orders & Checkout', 'description' => 'Coupons, mixed cart placement, order tracking, and lifecycle updates'],
                ['name' => 'Cultural Utilities', 'description' => 'Daily Bengali Panjika, 12-Rashi Horoscope, and Bengali Calendar events'],
                ['name' => 'Customer Auth & Profile', 'description' => 'Phone OTP authentication, customer profile, and saved address book'],
                ['name' => 'Admin Panel APIs', 'description' => 'Protected administrative endpoints for catalog, orders, and quotations'],
            ],
            'paths' => [
                '/i18n/{lang}' => [
                    'get' => [
                        'tags' => ['Localization & Config'],
                        'summary' => 'Get dynamic UI translation strings (en or bn)',
                        'parameters' => [
                            ['name' => 'lang', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'string', 'enum' => ['en', 'bn'], 'default' => 'bn']],
                        ],
                        'responses' => ['200' => ['description' => 'Dictionary of translation keys']],
                    ],
                ],
                '/settings/public' => [
                    'get' => [
                        'tags' => ['Localization & Config'],
                        'summary' => 'Get public app settings (SLA, contacts, thresholds)',
                        'responses' => ['200' => ['description' => 'Public settings']],
                    ],
                ],
                '/pincodes/check/{pincode}' => [
                    'get' => [
                        'tags' => ['Localization & Config'],
                        'summary' => 'Check delivery serviceability for a pincode',
                        'parameters' => [
                            ['name' => 'pincode', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'string', 'example' => '700032']],
                        ],
                        'responses' => ['200' => ['description' => 'Serviceability status and delivery charge']],
                    ],
                ],
                '/puja-kits' => [
                    'get' => [
                        'tags' => ['Puja Kits Catalog'],
                        'summary' => 'List all active Puja Kits with starting prices and variants',
                        'parameters' => [
                            ['name' => 'is_featured', 'in' => 'query', 'schema' => ['type' => 'string', 'enum' => ['0', '1']]],
                            ['name' => 'lang', 'in' => 'query', 'schema' => ['type' => 'string', 'enum' => ['en', 'bn']]],
                        ],
                        'responses' => ['200' => ['description' => 'List of puja kits']],
                    ],
                ],
                '/puja-kits/{slugOrId}' => [
                    'get' => [
                        'tags' => ['Puja Kits Catalog'],
                        'summary' => 'Get single puja kit with variants (Homely Puja & Idol Puja)',
                        'parameters' => [
                            ['name' => 'slugOrId', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'string', 'example' => 'laxmi-puja']],
                        ],
                        'responses' => ['200' => ['description' => 'Puja details and variants']],
                    ],
                ],
                '/puja-kits/{id}/variants/{variantId}/inside-kit' => [
                    'get' => [
                        'tags' => ['Puja Kits Catalog'],
                        'summary' => 'Get itemized Dashakarma contents inside the physical kit box',
                        'parameters' => [
                            ['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer', 'example' => 2]],
                            ['name' => 'variantId', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer', 'example' => 1]],
                        ],
                        'responses' => ['200' => ['description' => 'List of included ingredients and quantities']],
                    ],
                ],
                '/samagri-items' => [
                    'get' => [
                        'tags' => ['Add-on Samagri'],
                        'summary' => 'List add-on essentials ("Do you need anything?")',
                        'responses' => ['200' => ['description' => 'List of add-on items']],
                    ],
                ],
                '/kriya-karma' => [
                    'get' => [
                        'tags' => ['Kriya Karma Packages'],
                        'summary' => 'List Vedic life ceremony packages (Annaprason, Marriage, Shradh, Poita)',
                        'responses' => ['200' => ['description' => 'List of ceremony packages']],
                    ],
                ],
                '/custom-lists' => [
                    'post' => [
                        'tags' => ['Custom Puja Lists'],
                        'summary' => 'Upload handwritten / PDF custom puja list (Multipart)',
                        'responses' => ['201' => ['description' => 'List submitted for review']],
                    ],
                    'get' => [
                        'tags' => ['Custom Puja Lists'],
                        'summary' => 'List submitted custom lists and quotes',
                        'responses' => ['200' => ['description' => 'Customer submitted lists']],
                    ],
                ],
                '/orders' => [
                    'post' => [
                        'tags' => ['Orders & Checkout'],
                        'summary' => 'Place order with mixed cart line items',
                        'responses' => ['201' => ['description' => 'Order created with unique order number']],
                    ],
                    'get' => [
                        'tags' => ['Orders & Checkout'],
                        'summary' => 'List previous orders',
                        'responses' => ['200' => ['description' => 'Order history']],
                    ],
                ],
                '/orders/{orderNumber}' => [
                    'get' => [
                        'tags' => ['Orders & Checkout'],
                        'summary' => 'Track order status timeline and ETA',
                        'parameters' => [
                            ['name' => 'orderNumber', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'string']],
                        ],
                        'responses' => ['200' => ['description' => 'Order tracking data']],
                    ],
                ],
                '/utilities/panjika/today' => [
                    'get' => [
                        'tags' => ['Cultural Utilities'],
                        'summary' => 'Today\'s Bengali Panjika details',
                        'responses' => ['200' => ['description' => 'Tithi, Nakshatra, Sunrise, Puja Muhurat']],
                    ],
                ],
                '/utilities/horoscope/today' => [
                    'get' => [
                        'tags' => ['Cultural Utilities'],
                        'summary' => 'Daily Horoscope for 12 Rashis in EN & BN',
                        'responses' => ['200' => ['description' => '12-Rashi predictions']],
                    ],
                ],
                '/utilities/calendar/{year}/{month}' => [
                    'get' => [
                        'tags' => ['Cultural Utilities'],
                        'summary' => 'Bengali calendar events and auspicious dates',
                        'responses' => ['200' => ['description' => 'Calendar events list']],
                    ],
                ],
            ],
        ];

        return $this->response->setJSON($spec);
    }
}
