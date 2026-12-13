<?php

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApiController;

class SamagriController extends BaseApiController
{
    /**
     * GET /api/v1/samagri-categories
     */
    public function categories()
    {
        $lang = $this->getLanguage();
        $db = \Config\Database::connect();

        $rows = $db->table('samagri_categories')
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();

        $rows = $this->formatBilingualRows($rows, ['name'], $lang);
        return $this->respondSuccess($rows, 'Categories retrieved');
    }

    /**
     * GET /api/v1/samagri-items
     * Returns individual grocery/puja add-ons ("Do you need anything?")
     */
    public function index()
    {
        $lang = $this->getLanguage();
        $db = \Config\Database::connect();

        $builder = $db->table('samagri_items')
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->orderBy('sort_order', 'ASC');

        $categorySlug = $this->request->getGet('category');
        if ($categorySlug) {
            $cat = $db->table('samagri_categories')->where('slug', $categorySlug)->get()->getRowArray();
            if ($cat) {
                $builder->where('category_id', $cat['id']);
            }
        }

        if ($this->request->getGet('is_featured') === '1') {
            $builder->where('is_featured', 1);
        }

        $search = trim((string)($this->request->getGet('search') ?? ''));
        if ($search !== '') {
            $builder->groupStart()
                ->like('name_en', $search)
                ->orLike('name_bn', $search)
                ->orLike('desc_en', $search)
                ->orLike('desc_bn', $search)
                ->groupEnd();
        }

        $items = $builder->get()->getResultArray();

        $items = $this->formatBilingualRows($items, ['name', 'desc', 'unit_label', 'qty_suffix'], $lang);

        return $this->respondSuccess($items, 'Samagri add-on items retrieved');
    }

    /**
     * GET /api/v1/samagri-items/:slugOrId
     */
    public function show($slugOrId = null)
    {
        if (!$slugOrId) {
            return $this->respondError('Item identifier required', 400);
        }

        $lang = $this->getLanguage();
        $db = \Config\Database::connect();

        $builder = $db->table('samagri_items')
            ->where('is_active', 1)
            ->where('deleted_at', null);

        if (is_numeric($slugOrId)) {
            $builder->where('id', (int)$slugOrId);
        } else {
            $builder->where('slug', trim($slugOrId));
        }

        $item = $builder->get()->getRowArray();
        if (!$item) {
            return $this->respondError('Samagri item not found', 404);
        }

        $item = $this->formatBilingualRow($item, ['name', 'desc', 'unit_label', 'qty_suffix'], $lang);

        return $this->respondSuccess($item, 'Samagri item details retrieved');
    }
}
