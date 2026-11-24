<?php

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApiController;

class KriyaKarmaController extends BaseApiController
{
    /**
     * GET /api/v1/kriya-karma
     * Returns list of Vedic ceremony packages (Annaprason, Marriage, Shradhyanusthan, Poita)
     */
    public function index()
    {
        $lang = $this->getLanguage();
        $db = \Config\Database::connect();

        $rows = $db->table('kriya_karma_packages')
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();

        $rows = $this->formatBilingualRows($rows, ['title', 'desc'], $lang);

        return $this->respondSuccess($rows, 'Kriya karma packages retrieved');
    }

    /**
     * GET /api/v1/kriya-karma/:slugOrId
     */
    public function show($slugOrId = null)
    {
        if (!$slugOrId) {
            return $this->respondError('Package identifier required', 400);
        }

        $lang = $this->getLanguage();
        $db = \Config\Database::connect();

        $builder = $db->table('kriya_karma_packages')
            ->where('is_active', 1)
            ->where('deleted_at', null);

        if (is_numeric($slugOrId)) {
            $builder->where('id', (int)$slugOrId);
        } else {
            $builder->where('slug', trim($slugOrId));
        }

        $pkg = $builder->get()->getRowArray();
        if (!$pkg) {
            return $this->respondError('Kriya karma package not found', 404);
        }

        $pkg = $this->formatBilingualRow($pkg, ['title', 'desc'], $lang);

        // Fetch included item breakdown
        $items = $db->table('kriya_karma_items')
            ->where('package_id', $pkg['id'])
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();

        $pkg['items'] = $this->formatBilingualRows($items, ['item_name', 'quantity_label'], $lang);

        return $this->respondSuccess($pkg, 'Package details retrieved');
    }
}
