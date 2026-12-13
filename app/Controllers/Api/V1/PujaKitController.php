<?php

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApiController;

class PujaKitController extends BaseApiController
{
    private function attachGalleryImages(array $variants): array
    {
        foreach ($variants as &$variant) {
            $images = [];
            if (!empty($variant['box_image_url'])) {
                $images[] = $variant['box_image_url'];
            }
            if (!empty($variant['gallery_urls'])) {
                $decoded = is_array($variant['gallery_urls'])
                    ? $variant['gallery_urls']
                    : json_decode((string)$variant['gallery_urls'], true);
                if (is_array($decoded)) {
                    foreach ($decoded as $url) {
                        $url = trim((string)$url);
                        if ($url !== '' && !in_array($url, $images, true)) {
                            $images[] = $url;
                        }
                    }
                }
            }
            $variant['gallery_images'] = $images;
        }
        return $variants;
    }

    /**
     * GET /api/v1/puja-kits
     * Returns grid catalog of all Puja Kits
     */
    public function index()
    {
        $lang = $this->getLanguage();
        $db = \Config\Database::connect();

        $builder = $db->table('pujas')
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->orderBy('sort_order', 'ASC');

        if ($this->request->getGet('is_featured') === '1') {
            $builder->where('is_featured', 1);
        }

        $pujas = $builder->get()->getResultArray();

        // Attach variant pricing and variant summaries
        foreach ($pujas as &$puja) {
            $puja = $this->formatBilingualRow($puja, ['name', 'short_desc', 'full_desc'], $lang);

            $variants = $db->table('puja_variants')
                ->where('puja_id', $puja['id'])
                ->where('is_active', 1)
                ->where('deleted_at', null)
                ->orderBy('sort_order', 'ASC')
                ->get()
                ->getResultArray();

            $variants = $this->attachGalleryImages($variants);
            $variants = $this->formatBilingualRows($variants, ['tier_name', 'subtitle'], $lang);

            $startingPrice = 0.00;
            if (!empty($variants)) {
                $prices = array_column($variants, 'price');
                $startingPrice = (float)min($prices);
            }

            $puja['starting_price'] = $startingPrice;
            $puja['variant_count']  = count($variants);
            $puja['variants']       = $variants;
        }

        return $this->respondSuccess($pujas, 'Puja kits retrieved successfully');
    }

    /**
     * GET /api/v1/puja-kits/nav-menu
     * Lightweight list for the slide-out drawer menu
     */
    public function navMenu()
    {
        $lang = $this->getLanguage();
        $db = \Config\Database::connect();

        $pujas = $db->table('pujas')
            ->select('id, slug, name_en, name_bn, icon_url, sort_order')
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();

        $pujas = $this->formatBilingualRows($pujas, ['name'], $lang);

        return $this->respondSuccess($pujas, 'Navigation menu items loaded');
    }

    /**
     * GET /api/v1/puja-kits/:slugOrId
     * Detailed view of a single Puja Kit with all variants and recommendations
     */
    public function show($slugOrId = null)
    {
        if (!$slugOrId) {
            return $this->respondError('Puja ID or slug is required', 400);
        }

        $lang = $this->getLanguage();
        $db = \Config\Database::connect();

        $builder = $db->table('pujas')
            ->where('is_active', 1)
            ->where('deleted_at', null);

        if (is_numeric($slugOrId)) {
            $builder->where('id', (int)$slugOrId);
        } else {
            $builder->where('slug', trim($slugOrId));
        }

        $puja = $builder->get()->getRowArray();
        if (!$puja) {
            return $this->respondError('Puja kit not found', 404);
        }

        $puja = $this->formatBilingualRow($puja, ['name', 'short_desc', 'full_desc'], $lang);

        // Fetch kit variants (Homely Puja, Idol Puja)
        $variants = $db->table('puja_variants')
            ->where('puja_id', $puja['id'])
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();

        $variants = $this->attachGalleryImages($variants);
        $puja['variants'] = $this->formatBilingualRows($variants, ['tier_name', 'subtitle'], $lang);

        // Fetch suggested / add-on items specific to this particular Puja Kit ("Do you need anything?")
        $addonRows = $db->table('puja_addon_items as pai')
            ->select('si.*, pai.sort_order as addon_sort_order')
            ->join('samagri_items as si', 'si.id = pai.item_id')
            ->where('pai.puja_id', $puja['id'])
            ->where('si.is_active', 1)
            ->where('si.deleted_at', null)
            ->orderBy('pai.sort_order', 'ASC')
            ->get()
            ->getResultArray();

        // Fallback to featured samagri items if none are explicitly assigned to this kit
        if (empty($addonRows)) {
            $addonRows = $db->table('samagri_items')
                ->where('is_active', 1)
                ->where('is_featured', 1)
                ->where('deleted_at', null)
                ->orderBy('sort_order', 'ASC')
                ->limit(6)
                ->get()
                ->getResultArray();
        }

        $puja['suggested_addons'] = $this->formatBilingualRows($addonRows, ['name', 'desc', 'unit_label', 'qty_suffix'], $lang);

        // Fetch related/recommended pujas
        $recommendations = $db->table('pujas')
            ->select('id, slug, name_en, name_bn, icon_url')
            ->where('id !=', $puja['id'])
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->orderBy('sort_order', 'ASC')
            ->limit(4)
            ->get()
            ->getResultArray();

        $puja['recommendations'] = $this->formatBilingualRows($recommendations, ['name'], $lang);

        return $this->respondSuccess($puja, 'Puja kit details retrieved');
    }

    /**
     * GET /api/v1/puja-kits/:id/variants/:variantId/inside-kit
     * Itemized Dashakarma items included inside a specific variant box
     */
    public function insideKit($pujaId = null, $variantId = null)
    {
        if (!$variantId) {
            return $this->respondError('Variant ID is required', 400);
        }

        $lang = $this->getLanguage();
        $db = \Config\Database::connect();

        $variant = $db->table('puja_variants')
            ->where('id', (int)$variantId)
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->get()
            ->getRowArray();

        if (!$variant) {
            return $this->respondError('Kit variant not found', 404);
        }

        $variant = $this->attachGalleryImages([$variant])[0];
        $variant = $this->formatBilingualRow($variant, ['tier_name', 'subtitle'], $lang);

        $items = $db->table('puja_variant_items as pvi')
            ->select('pvi.*, si.image_url as item_image_url, si.stock_qty as item_stock_qty, si.unit_price as item_unit_price')
            ->join('samagri_items as si', 'si.id = pvi.item_id', 'left')
            ->where('pvi.variant_id', $variant['id'])
            ->orderBy('pvi.sort_order', 'ASC')
            ->get()
            ->getResultArray();

        $formattedItems = $this->formatBilingualRows($items, ['item_name', 'quantity_label'], $lang);

        return $this->respondSuccess([
            'variant'     => $variant,
            'total_items' => count($formattedItems),
            'items'       => $formattedItems,
        ], 'Kit contents retrieved');
    }

    /**
     * GET /api/v1/puja-kits/:id/download-list
     */
    public function downloadList($id = null)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('pujas')->where('deleted_at', null);
        if (is_numeric($id)) {
            $builder->where('id', (int)$id);
        } else {
            $builder->where('slug', trim((string)$id));
        }
        $puja = $builder->get()->getRowArray();

        if (!$puja) {
            return $this->respondError('Puja not found', 404);
        }

        $checklistUrl = site_url("api/v1/puja-kits/{$puja['slug']}/checklist");
        $variants = $db->table('puja_variants')
            ->where('puja_id', $puja['id'])
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($variants as &$v) {
            $v['items'] = $db->table('puja_variant_items')
                ->where('variant_id', $v['id'])
                ->orderBy('sort_order', 'ASC')
                ->get()
                ->getResultArray();
        }

        return $this->respondSuccess([
            'puja_id'      => $puja['id'],
            'puja_slug'    => $puja['slug'],
            'puja_name_en' => $puja['name_en'],
            'puja_name_bn' => $puja['name_bn'],
            'download_url' => $checklistUrl,
            'filename'     => "Karma_{$puja['slug']}_samagri_list.pdf",
            'variants'     => $variants,
        ], 'Downloadable checklist data generated');
    }

    /**
     * GET /api/v1/puja-kits/:slugOrId/checklist
     * Printable bilingual Puja Samagri Checklist HTML page (Save as PDF / Print)
     */
    public function checklist($slugOrId = null)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('pujas')->where('deleted_at', null);
        if (is_numeric($slugOrId)) {
            $builder->where('id', (int)$slugOrId);
        } else {
            $builder->where('slug', trim((string)$slugOrId));
        }
        $puja = $builder->get()->getRowArray();
        if (!$puja) {
            return $this->response->setStatusCode(404)->setBody('Puja list not found');
        }

        $variants = $db->table('puja_variants')
            ->where('puja_id', $puja['id'])
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($variants as &$v) {
            $v['items'] = $db->table('puja_variant_items')
                ->where('variant_id', $v['id'])
                ->orderBy('sort_order', 'ASC')
                ->get()
                ->getResultArray();
        }

        return view('frontend/puja_checklist', ['puja' => $puja, 'variants' => $variants]);
    }
}
