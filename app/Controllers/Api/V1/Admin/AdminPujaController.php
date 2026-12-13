<?php

namespace App\Controllers\Api\V1\Admin;

use App\Controllers\Api\BaseApiController;

class AdminPujaController extends BaseApiController
{
    /**
     * GET /api/v1/admin/puja-kits
     */
    public function index()
    {
        $db = \Config\Database::connect();
        $pujas = $db->table('pujas')
            ->where('deleted_at', null)
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($pujas as &$p) {
            $p['variants'] = $db->table('puja_variants')
                ->where('puja_id', $p['id'])
                ->where('deleted_at', null)
                ->orderBy('sort_order', 'ASC')
                ->get()
                ->getResultArray();

            foreach ($p['variants'] as &$v) {
                $v['items'] = $db->table('puja_variant_items as pvi')
                    ->select('pvi.*, si.image_url as item_image_url, si.unit_price as item_unit_price')
                    ->join('samagri_items as si', 'si.id = pvi.item_id', 'left')
                    ->where('pvi.variant_id', $v['id'])
                    ->orderBy('pvi.sort_order', 'ASC')
                    ->get()
                    ->getResultArray();
            }

            // Load suggested add-on items for this particular Puja Kit
            $p['suggested_addons'] = $db->table('puja_addon_items as pai')
                ->select('si.*, pai.sort_order as addon_sort_order')
                ->join('samagri_items as si', 'si.id = pai.item_id')
                ->where('pai.puja_id', $p['id'])
                ->where('si.deleted_at', null)
                ->orderBy('pai.sort_order', 'ASC')
                ->get()
                ->getResultArray();
        }

        return $this->respondSuccess($pujas, 'Pujas loaded');
    }

    /**
     * POST /api/v1/admin/puja-kits
     * Creates new Puja Kit with side-by-side English + Bengali data
     */
    public function create()
    {
        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        $nameEn = trim($input['name_en'] ?? '');
        $nameBn = trim($input['name_bn'] ?? '');
        $slug   = trim($input['slug'] ?? url_title($nameEn, '-', true));

        if (empty($nameEn) || empty($nameBn)) {
            return $this->respondError('English and Bengali puja names are both required', 422);
        }

        $db = \Config\Database::connect();

        $pujaData = [
            'slug'          => $slug,
            'name_en'       => $nameEn,
            'name_bn'       => $nameBn,
            'short_desc_en' => trim($input['short_desc_en'] ?? ''),
            'short_desc_bn' => trim($input['short_desc_bn'] ?? ''),
            'full_desc_en'  => trim($input['full_desc_en'] ?? ''),
            'full_desc_bn'  => trim($input['full_desc_bn'] ?? ''),
            'icon_url'      => trim($input['icon_url'] ?? 'https://karma.local/icons/default-puja.png'),
            'banner_url'    => trim($input['banner_url'] ?? ''),
            'pdf_list_url'  => trim($input['pdf_list_url'] ?? ''),
            'sort_order'    => (int)($input['sort_order'] ?? 0),
            'is_featured'   => !empty($input['is_featured']) ? 1 : 0,
            'is_active'     => !empty($input['is_active']) ? 1 : 1,
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        $db->table('pujas')->insert($pujaData);
        $pujaId = $db->insertID();
        $pujaData['id'] = $pujaId;

        return $this->respondSuccess($pujaData, 'Puja kit created successfully', null, 201);
    }

    /**
     * PUT /api/v1/admin/puja-kits/:id
     */
    public function update($id = null)
    {
        if (!$id) return $this->respondError('Puja ID required', 400);

        $input = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $db = \Config\Database::connect();

        $puja = $db->table('pujas')->where('id', (int)$id)->get()->getRowArray();
        if (!$puja) return $this->respondError('Puja not found', 404);

        $update = [];
        $fields = ['name_en', 'name_bn', 'slug', 'short_desc_en', 'short_desc_bn', 'full_desc_en', 'full_desc_bn', 'icon_url', 'banner_url', 'pdf_list_url', 'sort_order', 'is_featured', 'is_active'];
        foreach ($fields as $f) {
            if (isset($input[$f])) $update[$f] = $input[$f];
        }

        if (!empty($update)) {
            $update['updated_at'] = date('Y-m-d H:i:s');
            $db->table('pujas')->where('id', (int)$id)->update($update);
        }

        return $this->respondSuccess($update, 'Puja kit updated successfully');
    }

    /**
     * DELETE /api/v1/admin/puja-kits/:id
     */
    public function delete($id = null)
    {
        if (!$id) return $this->respondError('Puja ID required', 400);
        $db = \Config\Database::connect();
        $db->table('pujas')->where('id', (int)$id)->update(['deleted_at' => date('Y-m-d H:i:s')]);
        return $this->respondSuccess(['id' => $id], 'Puja kit soft-deleted');
    }

    /**
     * POST /api/v1/admin/puja-kits/:id/variants
     */
    public function createVariant($pujaId = null)
    {
        if (!$pujaId) return $this->respondError('Puja ID required', 400);

        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $nameEn = trim($input['tier_name_en'] ?? '');
        $nameBn = trim($input['tier_name_bn'] ?? '');

        if (empty($nameEn) || empty($nameBn) || !isset($input['price'])) {
            return $this->respondError('Variant names (EN & BN) and price are required', 422);
        }

        $db = \Config\Database::connect();

        $galleryUrls = null;
        if (isset($input['gallery_urls'])) {
            $arr = is_array($input['gallery_urls'])
                ? $input['gallery_urls']
                : preg_split('/[\r\n,]+/', (string)$input['gallery_urls']);
            $clean = array_values(array_filter(array_map('trim', $arr)));
            $galleryUrls = !empty($clean) ? json_encode($clean) : null;
        }

        $variantData = [
            'puja_id'       => (int)$pujaId,
            'slug'          => trim($input['slug'] ?? url_title($nameEn, '-', true) . '-' . mt_rand(100, 999)),
            'tier_code'     => trim($input['tier_code'] ?? 'homely'),
            'tier_name_en'  => $nameEn,
            'tier_name_bn'  => $nameBn,
            'subtitle_en'   => trim($input['subtitle_en'] ?? ''),
            'subtitle_bn'   => trim($input['subtitle_bn'] ?? ''),
            'price'         => (float)$input['price'],
            'mrp'           => isset($input['mrp']) ? (float)$input['mrp'] : null,
            'stock_qty'     => (int)($input['stock_qty'] ?? 100),
            'item_count'    => (int)($input['item_count'] ?? 25),
            'box_image_url' => trim($input['box_image_url'] ?? 'https://karma.local/images/box-mockup.png'),
            'gallery_urls'  => $galleryUrls,
            'sort_order'    => (int)($input['sort_order'] ?? 0),
            'is_active'     => !empty($input['is_active']) ? 1 : 1,
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        $db->table('puja_variants')->insert($variantData);
        $variantData['id'] = $db->insertID();

        return $this->respondSuccess($variantData, 'Kit variant created', null, 201);
    }

    /**
     * POST /api/v1/admin/puja-variants/:id/items
     * Bulk save itemized Dashakarma contents for a variant box
     */
    public function saveVariantItems($variantId = null)
    {
        if (!$variantId) return $this->respondError('Variant ID required', 400);

        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $items = $input['items'] ?? [];

        $db = \Config\Database::connect();
        $db->table('puja_variant_items')->where('variant_id', (int)$variantId)->delete();

        $sortOrder = 1;
        $saved = [];
        foreach ($items as $item) {
            $nameEn = trim($item['item_name_en'] ?? '');
            $nameBn = trim($item['item_name_bn'] ?? '');
            if (empty($nameEn)) continue;

            $row = [
                'variant_id'         => (int)$variantId,
                'item_name_en'       => $nameEn,
                'item_name_bn'       => $nameBn ?: $nameEn,
                'quantity_label_en'  => trim($item['quantity_label_en'] ?? '1 pack'),
                'quantity_label_bn'  => trim($item['quantity_label_bn'] ?? '১ প্যাকেট'),
                'sort_order'         => $sortOrder++,
                'created_at'         => date('Y-m-d H:i:s'),
                'updated_at'         => date('Y-m-d H:i:s'),
            ];
            $db->table('puja_variant_items')->insert($row);
            $row['id'] = $db->insertID();
            $saved[] = $row;
        }

        // Update item count on variant
        $db->table('puja_variants')->where('id', (int)$variantId)->update(['item_count' => count($saved)]);

        return $this->respondSuccess($saved, 'Kit contents saved successfully');
    }

    /**
     * POST /api/v1/admin/variants/:id/items
     * Add a single item to a variant, optionally picking from master samagri_items
     */
    public function createVariantItem($variantId = null)
    {
        if (!$variantId) return $this->respondError('Variant ID required', 400);

        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $db = \Config\Database::connect();

        $itemId = !empty($input['item_id']) ? (int)$input['item_id'] : null;
        $nameEn = trim($input['item_name_en'] ?? '');
        $nameBn = trim($input['item_name_bn'] ?? '');

        // If item_id is provided, auto-populate names from master catalog if not specified
        if ($itemId) {
            $masterItem = $db->table('samagri_items')->where('id', $itemId)->get()->getRowArray();
            if ($masterItem) {
                if (empty($nameEn)) $nameEn = $masterItem['name_en'];
                if (empty($nameBn)) $nameBn = $masterItem['name_bn'];
            }
        }

        if (empty($nameEn)) {
            return $this->respondError('Item name is required', 422);
        }

        $maxSort = $db->table('puja_variant_items')->where('variant_id', (int)$variantId)->selectMax('sort_order')->get()->getRowArray()['sort_order'] ?? 0;

        $row = [
            'variant_id'         => (int)$variantId,
            'item_id'            => $itemId,
            'item_name_en'       => $nameEn,
            'item_name_bn'       => $nameBn ?: $nameEn,
            'quantity_label_en'  => trim($input['quantity_label_en'] ?? '1 pc'),
            'quantity_label_bn'  => trim($input['quantity_label_bn'] ?? '১ টি'),
            'sort_order'         => $maxSort + 1,
            'created_at'         => date('Y-m-d H:i:s'),
            'updated_at'         => date('Y-m-d H:i:s'),
        ];

        $db->table('puja_variant_items')->insert($row);
        $row['id'] = $db->insertID();

        // Increment item_count in variant
        $itemCount = $db->table('puja_variant_items')->where('variant_id', (int)$variantId)->countAllResults();
        $db->table('puja_variants')->where('id', (int)$variantId)->update(['item_count' => $itemCount]);

        return $this->respondSuccess($row, 'Item added to variant', null, 201);
    }

    /**
     * POST /api/v1/admin/pujas/:id/addons
     * Sync suggested add-on items for this particular Puja Kit
     */
    public function syncAddons($pujaId = null)
    {
        if (!$pujaId) return $this->respondError('Puja ID required', 400);

        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $itemIds = $input['item_ids'] ?? [];

        $db = \Config\Database::connect();
        $puja = $db->table('pujas')->where('id', (int)$pujaId)->get()->getRowArray();
        if (!$puja) return $this->respondError('Puja not found', 404);

        $db->table('puja_addon_items')->where('puja_id', (int)$pujaId)->delete();

        $sort = 1;
        $inserted = [];
        foreach ($itemIds as $sId) {
            $sId = (int)$sId;
            if ($sId <= 0) continue;
            $row = [
                'puja_id'    => (int)$pujaId,
                'item_id'    => $sId,
                'sort_order' => $sort++,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $db->table('puja_addon_items')->insert($row);
            $inserted[] = $row;
        }

        return $this->respondSuccess($inserted, 'Suggested add-ons updated for this puja');
    }

    /**
     * DELETE /api/v1/admin/pujas/:id/addons/:itemId
     */
    public function removeAddon($pujaId = null, $itemId = null)
    {
        if (!$pujaId || !$itemId) return $this->respondError('Puja ID and Item ID required', 400);

        $db = \Config\Database::connect();
        $db->table('puja_addon_items')
            ->where('puja_id', (int)$pujaId)
            ->where('item_id', (int)$itemId)
            ->delete();

        return $this->respondSuccess(['puja_id' => $pujaId, 'item_id' => $itemId], 'Add-on removed from puja');
    }

    /**
     * PUT /api/v1/admin/variants/:id
     * Update a kit variant (Homely / Idol tier)
     */
    public function updateVariant($id = null)
    {
        if (!$id) return $this->respondError('Variant ID required', 400);

        $input = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $db = \Config\Database::connect();

        $variant = $db->table('puja_variants')->where('id', (int)$id)->get()->getRowArray();
        if (!$variant) return $this->respondError('Variant not found', 404);

        $update = [];
        $fields = ['tier_name_en', 'tier_name_bn', 'subtitle_en', 'subtitle_bn', 'price', 'mrp', 'stock_qty', 'box_image_url', 'sort_order', 'is_active'];
        foreach ($fields as $f) {
            if (isset($input[$f])) $update[$f] = $input[$f];
        }
        if (array_key_exists('gallery_urls', $input)) {
            $arr = is_array($input['gallery_urls'])
                ? $input['gallery_urls']
                : preg_split('/[\r\n,]+/', (string)$input['gallery_urls']);
            $clean = array_values(array_filter(array_map('trim', $arr)));
            $update['gallery_urls'] = !empty($clean) ? json_encode($clean) : null;
        }

        if (!empty($update)) {
            $update['updated_at'] = date('Y-m-d H:i:s');
            $db->table('puja_variants')->where('id', (int)$id)->update($update);
        }

        return $this->respondSuccess($update, 'Variant updated successfully');
    }

    /**
     * DELETE /api/v1/admin/variants/:id
     * Soft delete a kit variant
     */
    public function deleteVariant($id = null)
    {
        if (!$id) return $this->respondError('Variant ID required', 400);

        $db = \Config\Database::connect();
        $db->table('puja_variants')->where('id', (int)$id)->update(['deleted_at' => date('Y-m-d H:i:s')]);

        return $this->respondSuccess(['id' => $id], 'Variant deleted');
    }

    /**
     * PUT /api/v1/admin/variant-items/:id
     * Edit a specific item inside a variant kit
     */
    public function updateVariantItem($id = null)
    {
        if (!$id) return $this->respondError('Item ID required', 400);

        $input = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $db = \Config\Database::connect();

        $item = $db->table('puja_variant_items')->where('id', (int)$id)->get()->getRowArray();
        if (!$item) return $this->respondError('Item not found', 404);

        $update = [];
        if (isset($input['item_id'])) {
            $update['item_id'] = !empty($input['item_id']) ? (int)$input['item_id'] : null;
        }
        if (isset($input['item_name_en'])) $update['item_name_en'] = trim($input['item_name_en']);
        if (isset($input['item_name_bn'])) $update['item_name_bn'] = trim($input['item_name_bn']);
        if (isset($input['quantity_label_en'])) $update['quantity_label_en'] = trim($input['quantity_label_en']);
        if (isset($input['quantity_label_bn'])) $update['quantity_label_bn'] = trim($input['quantity_label_bn']);
        if (isset($input['sort_order'])) $update['sort_order'] = (int)$input['sort_order'];

        if (!empty($update)) {
            $update['updated_at'] = date('Y-m-d H:i:s');
            $db->table('puja_variant_items')->where('id', (int)$id)->update($update);
        }

        return $this->respondSuccess($update, 'Kit item updated successfully');
    }

    /**
     * DELETE /api/v1/admin/variant-items/:id
     * Delete an item from a variant kit
     */
    public function deleteVariantItem($id = null)
    {
        if (!$id) return $this->respondError('Item ID required', 400);

        $db = \Config\Database::connect();
        $item = $db->table('puja_variant_items')->where('id', (int)$id)->get()->getRowArray();
        if (!$item) return $this->respondError('Item not found', 404);

        $variantId = $item['variant_id'];

        // Delete item
        $db->table('puja_variant_items')->where('id', (int)$id)->delete();

        // Update variant item count
        $count = $db->table('puja_variant_items')->where('variant_id', $variantId)->countAllResults();
        $db->table('puja_variants')->where('id', $variantId)->update(['item_count' => $count]);

        return $this->respondSuccess(['id' => $id, 'variant_id' => $variantId, 'item_count' => $count], 'Item removed from kit');
    }
}
