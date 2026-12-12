<?php

namespace App\Controllers;

class Home extends BaseController
{
    private function loadPublicSettings(): array
    {
        $db = \Config\Database::connect();
        $rows = $db->table('app_settings')->where('is_public', 1)->get()->getResultArray();
        $settings = [];
        foreach ($rows as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    }

    public function index(): string
    {
        $lang = $this->request->getGet('lang') === 'bn' ? 'bn' : 'en';
        $db = \Config\Database::connect();

        $settings = $this->loadPublicSettings();

        $pujas = $db->table('pujas')
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($pujas as &$puja) {
            $variants = $db->table('puja_variants')
                ->where('puja_id', $puja['id'])
                ->where('is_active', 1)
                ->where('deleted_at', null)
                ->orderBy('price', 'ASC')
                ->get()
                ->getResultArray();
            $puja['variants'] = $variants;
            $puja['starting_price'] = !empty($variants) ? (float)$variants[0]['price'] : null;
        }

        $kriyaPackages = $db->table('kriya_karma_packages')
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();

        $samagriItems = $db->table('samagri_items')
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->orderBy('sort_order', 'ASC')
            ->limit(6)
            ->get()
            ->getResultArray();

        $panjika = $db->table('panjika_entries')
            ->orderBy('entry_date', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        $pincodeCount = $db->table('pincodes')->where('is_active', 1)->countAllResults();

        return view('frontend/landing', [
            'lang'          => $lang,
            'settings'      => $settings,
            'pujas'         => $pujas,
            'kriyaPackages' => $kriyaPackages,
            'samagriItems'  => $samagriItems,
            'panjika'       => $panjika,
            'pincodeCount'  => $pincodeCount,
        ]);
    }

    public function policy(string $slug = 'privacy'): string
    {
        $lang = $this->request->getGet('lang') === 'bn' ? 'bn' : 'en';
        $settings = $this->loadPublicSettings();

        $validSlugs = ['privacy', 'terms', 'shipping', 'refund'];
        if (!in_array($slug, $validSlugs, true)) {
            $slug = 'privacy';
        }

        return view('frontend/policy', [
            'slug'     => $slug,
            'lang'     => $lang,
            'settings' => $settings,
        ]);
    }
}
