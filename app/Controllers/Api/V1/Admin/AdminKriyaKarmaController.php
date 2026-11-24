<?php

namespace App\Controllers\Api\V1\Admin;

use App\Controllers\Api\BaseApiController;

class AdminKriyaKarmaController extends BaseApiController
{
    /**
     * GET /api/v1/admin/kriya-karma
     */
    public function index()
    {
        $db = \Config\Database::connect();
        $packages = $db->table('kriya_karma_packages')
            ->where('deleted_at', null)
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($packages as &$pkg) {
            $pkg['items'] = $db->table('kriya_karma_items')
                ->where('package_id', $pkg['id'])
                ->orderBy('sort_order', 'ASC')
                ->get()
                ->getResultArray();
        }

        return $this->respondSuccess($packages, 'Kriya karma packages loaded');
    }

    /**
     * POST /api/v1/admin/kriya-karma
     */
    public function create()
    {
        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        $titleEn = trim($input['title_en'] ?? '');
        $titleBn = trim($input['title_bn'] ?? '');
        $price   = isset($input['price']) ? (float)$input['price'] : (isset($input['package_price']) ? (float)$input['package_price'] : 0);

        if (empty($titleEn) || empty($titleBn) || $price <= 0) {
            return $this->respondError('Title EN, Title BN, and valid price are required', 422);
        }

        $db = \Config\Database::connect();
        $data = [
            'slug'         => trim($input['slug'] ?? url_title($titleEn, '-', true) . '-' . mt_rand(10, 99)),
            'package_type' => trim($input['package_type'] ?? 'other'),
            'title_en'     => $titleEn,
            'title_bn'     => $titleBn,
            'desc_en'      => trim($input['desc_en'] ?? $input['subtitle_en'] ?? ''),
            'desc_bn'      => trim($input['desc_bn'] ?? $input['subtitle_bn'] ?? ''),
            'price'        => $price,
            'mrp'          => !empty($input['mrp']) ? (float)$input['mrp'] : null,
            'banner_url'   => trim($input['banner_url'] ?? $input['banner_image_url'] ?? ''),
            'sort_order'   => (int)($input['sort_order'] ?? 0),
            'is_active'    => !empty($input['is_active']) ? 1 : 0,
            'created_at'   => date('Y-m-d H:i:s'),
            'updated_at'   => date('Y-m-d H:i:s'),
        ];

        $db->table('kriya_karma_packages')->insert($data);
        $data['id'] = $db->insertID();

        return $this->respondSuccess($data, 'Package created', null, 201);
    }

    /**
     * PUT /api/v1/admin/kriya-karma/:id
     */
    public function update($id = null)
    {
        if (!$id) return $this->respondError('Package ID required', 400);

        $input = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $db = \Config\Database::connect();

        $pkg = $db->table('kriya_karma_packages')->where('id', (int)$id)->get()->getRowArray();
        if (!$pkg) return $this->respondError('Package not found', 404);

        $update = [];
        if (isset($input['title_en'])) $update['title_en'] = trim($input['title_en']);
        if (isset($input['title_bn'])) $update['title_bn'] = trim($input['title_bn']);
        if (isset($input['desc_en'])) $update['desc_en'] = trim($input['desc_en']);
        if (isset($input['subtitle_en'])) $update['desc_en'] = trim($input['subtitle_en']);
        if (isset($input['desc_bn'])) $update['desc_bn'] = trim($input['desc_bn']);
        if (isset($input['subtitle_bn'])) $update['desc_bn'] = trim($input['subtitle_bn']);
        if (isset($input['price'])) $update['price'] = (float)$input['price'];
        if (isset($input['package_price'])) $update['price'] = (float)$input['package_price'];
        if (isset($input['mrp'])) $update['mrp'] = (float)$input['mrp'];
        if (isset($input['banner_url'])) $update['banner_url'] = trim($input['banner_url']);
        if (isset($input['banner_image_url'])) $update['banner_url'] = trim($input['banner_image_url']);
        if (isset($input['is_active'])) $update['is_active'] = (int)$input['is_active'];

        if (!empty($update)) {
            $update['updated_at'] = date('Y-m-d H:i:s');
            $db->table('kriya_karma_packages')->where('id', (int)$id)->update($update);
        }

        return $this->respondSuccess($update, 'Package updated');
    }

    /**
     * POST /api/v1/admin/kriya-karma/:id/items
     */
    public function addItem($id = null)
    {
        if (!$id) return $this->respondError('Package ID required', 400);

        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $nameEn = trim($input['item_name_en'] ?? '');
        $nameBn = trim($input['item_name_bn'] ?? '');

        if (empty($nameEn) || empty($nameBn)) {
            return $this->respondError('Item name EN and BN are required', 422);
        }

        $db = \Config\Database::connect();
        $data = [
            'package_id'        => (int)$id,
            'item_name_en'      => $nameEn,
            'item_name_bn'      => $nameBn,
            'quantity_label_en' => trim($input['quantity_label_en'] ?? '1 pc'),
            'quantity_label_bn' => trim($input['quantity_label_bn'] ?? '১ টি'),
            'sort_order'        => (int)($input['sort_order'] ?? 0),
            'created_at'        => date('Y-m-d H:i:s'),
            'updated_at'        => date('Y-m-d H:i:s'),
        ];

        $db->table('kriya_karma_items')->insert($data);
        $data['id'] = $db->insertID();

        // Increment item_count in package
        $itemCount = $db->table('kriya_karma_items')->where('package_id', (int)$id)->countAllResults();
        $db->table('kriya_karma_packages')->where('id', (int)$id)->update(['item_count' => $itemCount]);

        return $this->respondSuccess($data, 'Item added to package', null, 201);
    }
}
