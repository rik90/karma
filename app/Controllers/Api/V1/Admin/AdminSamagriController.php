<?php

namespace App\Controllers\Api\V1\Admin;

use App\Controllers\Api\BaseApiController;

class AdminSamagriController extends BaseApiController
{
    /**
     * GET /api/v1/admin/samagri-items
     */
    public function index()
    {
        $db = \Config\Database::connect();
        $items = $db->table('samagri_items as si')
            ->select('si.*, sc.name_en as category_name_en, sc.name_bn as category_name_bn')
            ->join('samagri_categories as sc', 'sc.id = si.category_id', 'left')
            ->where('si.deleted_at', null)
            ->orderBy('si.sort_order', 'ASC')
            ->get()
            ->getResultArray();

        return $this->respondSuccess($items, 'Samagri items retrieved');
    }

    /**
     * POST /api/v1/admin/samagri-items
     */
    public function create()
    {
        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        $nameEn = trim($input['name_en'] ?? '');
        $nameBn = trim($input['name_bn'] ?? '');

        if (empty($nameEn) || empty($nameBn) || !isset($input['unit_price'])) {
            return $this->respondError('English name, Bengali name, and unit price are required', 422);
        }

        $db = \Config\Database::connect();

        $data = [
            'category_id'   => !empty($input['category_id']) ? (int)$input['category_id'] : null,
            'slug'          => trim($input['slug'] ?? url_title($nameEn, '-', true) . '-' . mt_rand(10, 99)),
            'name_en'       => $nameEn,
            'name_bn'       => $nameBn,
            'desc_en'       => trim($input['desc_en'] ?? ''),
            'desc_bn'       => trim($input['desc_bn'] ?? ''),
            'unit_price'    => (float)$input['unit_price'],
            'mrp'           => isset($input['mrp']) ? (float)$input['mrp'] : null,
            'unit_label_en' => trim($input['unit_label_en'] ?? 'kg'),
            'unit_label_bn' => trim($input['unit_label_bn'] ?? 'কেজি'),
            'qty_suffix_en' => trim($input['qty_suffix_en'] ?? 'kg'),
            'qty_suffix_bn' => trim($input['qty_suffix_bn'] ?? 'কেজি'),
            'step_qty'      => (int)($input['step_qty'] ?? 1),
            'default_qty'   => (int)($input['default_qty'] ?? 1),
            'min_qty'       => (int)($input['min_qty'] ?? 1),
            'max_qty'       => (int)($input['max_qty'] ?? 50),
            'image_url'     => trim($input['image_url'] ?? 'https://karma.local/images/default-samagri.png'),
            'stock_qty'     => (int)($input['stock_qty'] ?? 100),
            'sort_order'    => (int)($input['sort_order'] ?? 0),
            'is_featured'   => !empty($input['is_featured']) ? 1 : 0,
            'is_active'     => !empty($input['is_active']) ? 1 : 1,
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        $db->table('samagri_items')->insert($data);
        $data['id'] = $db->insertID();

        return $this->respondSuccess($data, 'Samagri item created', null, 201);
    }

    /**
     * PUT /api/v1/admin/samagri-items/:id
     */
    public function update($id = null)
    {
        if (!$id) return $this->respondError('Item ID required', 400);

        $input = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $db = \Config\Database::connect();

        $item = $db->table('samagri_items')->where('id', (int)$id)->get()->getRowArray();
        if (!$item) return $this->respondError('Item not found', 404);

        $update = [];
        $fields = ['name_en', 'name_bn', 'slug', 'category_id', 'desc_en', 'desc_bn', 'unit_price', 'mrp', 'unit_label_en', 'unit_label_bn', 'qty_suffix_en', 'qty_suffix_bn', 'step_qty', 'default_qty', 'min_qty', 'max_qty', 'image_url', 'stock_qty', 'sort_order', 'is_featured', 'is_active'];
        foreach ($fields as $f) {
            if (isset($input[$f])) $update[$f] = $input[$f];
        }

        if (!empty($update)) {
            $update['updated_at'] = date('Y-m-d H:i:s');
            $db->table('samagri_items')->where('id', (int)$id)->update($update);
        }

        return $this->respondSuccess($update, 'Samagri item updated');
    }

    /**
     * DELETE /api/v1/admin/samagri-items/:id
     */
    public function delete($id = null)
    {
        if (!$id) return $this->respondError('Item ID required', 400);
        $db = \Config\Database::connect();
        $db->table('samagri_items')->where('id', (int)$id)->update(['deleted_at' => date('Y-m-d H:i:s')]);
        return $this->respondSuccess(['id' => $id], 'Samagri item soft-deleted');
    }

    /**
     * POST /api/v1/admin/samagri-items/bulk-stock
     */
    public function bulkStockUpdate()
    {
        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $stocks = $input['stocks'] ?? [];

        $db = \Config\Database::connect();
        foreach ($stocks as $s) {
            if (isset($s['id']) && isset($s['stock_qty'])) {
                $db->table('samagri_items')->where('id', (int)$s['id'])->update(['stock_qty' => (int)$s['stock_qty']]);
            }
        }

        return $this->respondSuccess(null, 'Inventory updated successfully');
    }

    /**
     * GET /api/v1/admin/samagri-categories
     */
    public function getCategories()
    {
        $db = \Config\Database::connect();
        $categories = $db->table('samagri_categories')->orderBy('sort_order', 'ASC')->get()->getResultArray();
        foreach ($categories as &$c) {
            $c['item_count'] = $db->table('samagri_items')
                ->where('category_id', $c['id'])
                ->where('deleted_at', null)
                ->countAllResults();
        }
        return $this->respondSuccess($categories, 'Categories loaded');
    }

    /**
     * POST /api/v1/admin/samagri-categories
     */
    public function createCategory()
    {
        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $nameEn = trim($input['name_en'] ?? '');
        $nameBn = trim($input['name_bn'] ?? '');

        if (empty($nameEn) || empty($nameBn)) {
            return $this->respondError('English and Bengali category names are required', 422);
        }

        $db = \Config\Database::connect();
        $slug = trim($input['slug'] ?? url_title($nameEn, '-', true));
        $existing = $db->table('samagri_categories')->where('slug', $slug)->get()->getRowArray();
        if ($existing) {
            $slug .= '-' . mt_rand(10, 99);
        }

        $maxSort = $db->table('samagri_categories')->selectMax('sort_order')->get()->getRowArray()['sort_order'] ?? 0;

        $data = [
            'slug'        => $slug,
            'name_en'     => $nameEn,
            'name_bn'     => $nameBn,
            'icon_url'    => trim($input['icon_url'] ?? ''),
            'sort_order'  => (int)($input['sort_order'] ?? ($maxSort + 1)),
            'is_active'   => !empty($input['is_active']) ? 1 : 1,
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ];

        $db->table('samagri_categories')->insert($data);
        $data['id'] = $db->insertID();

        return $this->respondSuccess($data, 'Category created successfully', null, 201);
    }

    /**
     * PUT /api/v1/admin/samagri-categories/:id
     */
    public function updateCategory($id = null)
    {
        if (!$id) return $this->respondError('Category ID required', 400);

        $input = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $db = \Config\Database::connect();

        $cat = $db->table('samagri_categories')->where('id', (int)$id)->get()->getRowArray();
        if (!$cat) return $this->respondError('Category not found', 404);

        $update = [];
        $fields = ['name_en', 'name_bn', 'slug', 'icon_url', 'sort_order', 'is_active'];
        foreach ($fields as $f) {
            if (isset($input[$f])) $update[$f] = $input[$f];
        }

        if (!empty($update)) {
            $update['updated_at'] = date('Y-m-d H:i:s');
            $db->table('samagri_categories')->where('id', (int)$id)->update($update);
        }

        return $this->respondSuccess($update, 'Category updated successfully');
    }

    /**
     * DELETE /api/v1/admin/samagri-categories/:id
     */
    public function deleteCategory($id = null)
    {
        if (!$id) return $this->respondError('Category ID required', 400);

        $db = \Config\Database::connect();
        $cat = $db->table('samagri_categories')->where('id', (int)$id)->get()->getRowArray();
        if (!$cat) return $this->respondError('Category not found', 404);

        // Unlink items from this category
        $db->table('samagri_items')->where('category_id', (int)$id)->update(['category_id' => null]);

        // Delete category
        $db->table('samagri_categories')->where('id', (int)$id)->delete();

        return $this->respondSuccess(['id' => $id], 'Category deleted and items unlinked');
    }
}
