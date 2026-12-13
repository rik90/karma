<?php

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApiController;

class PageController extends BaseApiController
{
    /**
     * GET /api/v1/pages
     * Returns active static/informational pages (About Us, Privacy Policy, etc.) for Side-Menu & Web.
     */
    public function index()
    {
        $lang = $this->getLanguage();
        $db = \Config\Database::connect();

        $builder = $db->table('app_pages')
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC');

        if ($this->request->getGet('menu') === '1') {
            $builder->where('show_in_menu', 1);
        }

        $pages = $builder->get()->getResultArray();
        $pages = $this->formatBilingualRows($pages, ['title', 'content'], $lang);

        return $this->respondSuccess($pages, 'Pages retrieved successfully');
    }

    /**
     * GET /api/v1/pages/:slug
     */
    public function show($slug = null)
    {
        if (!$slug) {
            return $this->respondError('Page slug is required', 400);
        }

        $lang = $this->getLanguage();
        $db = \Config\Database::connect();

        $page = $db->table('app_pages')
            ->where('slug', trim($slug))
            ->where('is_active', 1)
            ->get()
            ->getRowArray();

        if (!$page) {
            return $this->respondError('Page not found', 404);
        }

        $page = $this->formatBilingualRow($page, ['title', 'content'], $lang);

        return $this->respondSuccess($page, 'Page retrieved successfully');
    }
}
