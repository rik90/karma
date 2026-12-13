<?php

namespace App\Controllers\Api\V1\Admin;

use App\Controllers\Api\BaseApiController;

class AdminPageController extends BaseApiController
{
    /**
     * GET /api/v1/admin/pages
     */
    public function index()
    {
        $db = \Config\Database::connect();
        $pages = $db->table('app_pages')->orderBy('sort_order', 'ASC')->get()->getResultArray();

        return $this->respondSuccess($pages, 'Pages loaded');
    }

    /**
     * POST /api/v1/admin/pages
     */
    public function create()
    {
        $input   = $this->request->getJSON(true) ?? $this->request->getPost();
        $titleEn = trim((string)($input['title_en'] ?? ''));
        $titleBn = trim((string)($input['title_bn'] ?? ''));
        $slug    = trim((string)($input['slug'] ?? url_title($titleEn, '-', true)));

        if ($titleEn === '' || $titleBn === '' || $slug === '') {
            return $this->respondError('English & Bengali titles and slug are required', 422);
        }

        $db = \Config\Database::connect();
        if ($db->table('app_pages')->where('slug', $slug)->get()->getRowArray()) {
            return $this->respondError('A page with this slug already exists', 409);
        }

        $now = date('Y-m-d H:i:s');
        $data = [
            'slug'         => $slug,
            'title_en'     => $titleEn,
            'title_bn'     => $titleBn,
            'content_en'   => trim((string)($input['content_en'] ?? '')),
            'content_bn'   => trim((string)($input['content_bn'] ?? '')),
            'show_in_menu' => isset($input['show_in_menu']) ? ((int)$input['show_in_menu'] ? 1 : 0) : 1,
            'sort_order'   => (int)($input['sort_order'] ?? 0),
            'is_active'    => isset($input['is_active']) ? ((int)$input['is_active'] ? 1 : 0) : 1,
            'created_at'   => $now,
            'updated_at'   => $now,
        ];

        $db->table('app_pages')->insert($data);
        $data['id'] = $db->insertID();

        return $this->respondSuccess($data, 'Page created successfully', null, 201);
    }

    /**
     * PUT /api/v1/admin/pages/:id
     */
    public function update($id = null)
    {
        if (!$id) {
            return $this->respondError('Page ID required', 400);
        }

        $input = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $db = \Config\Database::connect();

        $existing = $db->table('app_pages')->where('id', (int)$id)->get()->getRowArray();
        if (!$existing) {
            return $this->respondError('Page not found', 404);
        }

        $update = [];
        foreach (['slug', 'title_en', 'title_bn', 'content_en', 'content_bn'] as $f) {
            if (isset($input[$f])) {
                $update[$f] = trim((string)$input[$f]);
            }
        }
        if (isset($input['show_in_menu'])) {
            $update['show_in_menu'] = (int)$input['show_in_menu'] ? 1 : 0;
        }
        if (isset($input['sort_order'])) {
            $update['sort_order'] = (int)$input['sort_order'];
        }
        if (isset($input['is_active'])) {
            $update['is_active'] = (int)$input['is_active'] ? 1 : 0;
        }

        if (!empty($update)) {
            $update['updated_at'] = date('Y-m-d H:i:s');
            $db->table('app_pages')->where('id', (int)$id)->update($update);
        }

        $row = $db->table('app_pages')->where('id', (int)$id)->get()->getRowArray();

        return $this->respondSuccess($row, 'Page updated successfully');
    }

    /**
     * DELETE /api/v1/admin/pages/:id
     */
    public function delete($id = null)
    {
        if (!$id) {
            return $this->respondError('Page ID required', 400);
        }

        $db = \Config\Database::connect();
        $db->table('app_pages')->where('id', (int)$id)->delete();

        return $this->respondSuccess(['id' => (int)$id], 'Page deleted successfully');
    }
}
