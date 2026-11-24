<?php

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApiController;

class I18nController extends BaseApiController
{
    /**
     * GET /api/v1/i18n/:lang
     * Returns dictionary of dynamic UI translation strings
     */
    public function getStrings($lang = 'bn')
    {
        if (!in_array($lang, ['en', 'bn'])) {
            $lang = 'bn';
        }

        $db = \Config\Database::connect();
        $builder = $db->table('app_translations');
        $rows = $builder->where('lang', $lang)->get()->getResultArray();

        $dictionary = [];
        foreach ($rows as $row) {
            $dictionary[$row['translation_key']] = $row['translation_value'];
        }

        return $this->respondSuccess([
            'lang'         => $lang,
            'count'        => count($dictionary),
            'translations' => $dictionary
        ], 'Translations loaded successfully');
    }

    /**
     * GET /api/v1/i18n/namespaces
     */
    public function getNamespaces()
    {
        $db = \Config\Database::connect();
        $rows = $db->table('app_translations')
            ->select('namespace')
            ->distinct()
            ->get()
            ->getResultArray();

        $namespaces = array_column($rows, 'namespace');
        return $this->respondSuccess($namespaces, 'Namespaces retrieved');
    }
}
