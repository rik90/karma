<?php

namespace App\Controllers\Api\V1\Admin;

use App\Controllers\Api\BaseApiController;

class AdminTranslationController extends BaseApiController
{
    /**
     * GET /api/v1/admin/translations
     * Returns paired English and Bengali translations for easy side-by-side editing
     */
    public function index()
    {
        $db = \Config\Database::connect();
        $rows = $db->table('app_translations')->orderBy('namespace', 'ASC')->orderBy('translation_key', 'ASC')->get()->getResultArray();

        // Group by namespace and translation_key
        $grouped = [];
        foreach ($rows as $r) {
            $key = $r['translation_key'];
            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    'key'       => $key,
                    'namespace' => $r['namespace'],
                    'en'        => '',
                    'bn'        => '',
                    'id_en'     => null,
                    'id_bn'     => null,
                ];
            }
            if ($r['lang'] === 'en') {
                $grouped[$key]['en']    = $r['translation_value'];
                $grouped[$key]['id_en'] = $r['id'];
            } elseif ($r['lang'] === 'bn') {
                $grouped[$key]['bn']    = $r['translation_value'];
                $grouped[$key]['id_bn'] = $r['id'];
            }
        }

        return $this->respondSuccess(array_values($grouped), 'Translations loaded');
    }

    /**
     * POST /api/v1/admin/translations
     * Updates or creates a paired English and Bengali translation key
     */
    public function save()
    {
        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        $key       = trim($input['key'] ?? '');
        $namespace = trim($input['namespace'] ?? 'common');
        $enValue   = trim($input['en'] ?? '');
        $bnValue   = trim($input['bn'] ?? '');

        if (empty($key)) {
            return $this->respondError('Translation key is required', 400);
        }

        $db = \Config\Database::connect();

        // Upsert EN
        $existingEn = $db->table('app_translations')->where('lang', 'en')->where('translation_key', $key)->get()->getRowArray();
        if ($existingEn) {
            $db->table('app_translations')->where('id', $existingEn['id'])->update(['translation_value' => $enValue, 'updated_at' => date('Y-m-d H:i:s')]);
        } else {
            $db->table('app_translations')->insert(['lang' => 'en', 'namespace' => $namespace, 'translation_key' => $key, 'translation_value' => $enValue, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);
        }

        // Upsert BN
        $existingBn = $db->table('app_translations')->where('lang', 'bn')->where('translation_key', $key)->get()->getRowArray();
        if ($existingBn) {
            $db->table('app_translations')->where('id', $existingBn['id'])->update(['translation_value' => $bnValue, 'updated_at' => date('Y-m-d H:i:s')]);
        } else {
            $db->table('app_translations')->insert(['lang' => 'bn', 'namespace' => $namespace, 'translation_key' => $key, 'translation_value' => $bnValue, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);
        }

        return $this->respondSuccess([
            'key'       => $key,
            'namespace' => $namespace,
            'en'        => $enValue,
            'bn'        => $bnValue,
        ], 'Translation saved successfully');
    }
}
