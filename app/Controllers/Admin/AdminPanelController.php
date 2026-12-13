<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class AdminPanelController extends BaseController
{
    private function checkAuth()
    {
        $session = session();
        if (!$session->get('admin_id')) {
            return redirect()->to(site_url('admin/login'));
        }
        return null;
    }

    /**
     * GET /admin/login & POST /admin/login
     */
    public function login()
    {
        $session = session();
        if ($session->get('admin_id')) {
            return redirect()->to(site_url('admin/dashboard'));
        }

        if ($this->request->getMethod() === 'POST') {
            $email    = trim($this->request->getPost('email') ?? '');
            $password = trim($this->request->getPost('password') ?? '');

            $db = \Config\Database::connect();
            $admin = $db->table('admins')
                ->where('email', $email)
                ->where('is_active', 1)
                ->where('deleted_at', null)
                ->get()
                ->getRowArray();

            if ($admin && password_verify($password, $admin['password_hash'])) {
                $session->set([
                    'admin_id'    => $admin['id'],
                    'admin_name'  => $admin['name'],
                    'admin_email' => $admin['email'],
                    'admin_role'  => $admin['role'],
                    'is_admin'    => true
                ]);
                $db->table('admins')->where('id', $admin['id'])->update(['last_login_at' => date('Y-m-d H:i:s')]);
                return redirect()->to(site_url('admin/dashboard'));
            }

            $session->setFlashdata('error', 'Invalid email or password');
        }

        return view('admin/login');
    }

    /**
     * GET /admin/logout
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('admin/login'));
    }

    /**
     * GET /admin/dashboard
     */
    public function dashboard()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $db = \Config\Database::connect();

        $stats = [
            'total_revenue'        => (float)($db->table('orders')->where('deleted_at', null)->selectSum('grand_total')->get()->getRowArray()['grand_total'] ?? 0),
            'total_orders'         => $db->table('orders')->where('deleted_at', null)->countAllResults(),
            'pending_orders'       => $db->table('orders')->whereIn('order_status', ['pending', 'confirmed'])->where('deleted_at', null)->countAllResults(),
            'packing_orders'       => $db->table('orders')->where('order_status', 'packing_samagri')->where('deleted_at', null)->countAllResults(),
            'delivered_orders'     => $db->table('orders')->where('order_status', 'delivered')->where('deleted_at', null)->countAllResults(),
            'pending_custom_lists' => $db->table('custom_lists')->where('status', 'submitted')->where('deleted_at', null)->countAllResults(),
            'active_pujas'         => $db->table('pujas')->where('is_active', 1)->where('deleted_at', null)->countAllResults(),
            'active_samagri'       => $db->table('samagri_items')->where('is_active', 1)->where('deleted_at', null)->countAllResults(),
        ];

        $recentOrders = $db->table('orders')->where('deleted_at', null)->orderBy('id', 'DESC')->limit(8)->get()->getResultArray();
        $pendingLists = $db->table('custom_lists')->where('status', 'submitted')->where('deleted_at', null)->orderBy('id', 'DESC')->limit(6)->get()->getResultArray();

        return view('admin/dashboard', [
            'stats'        => $stats,
            'recentOrders' => $recentOrders,
            'pendingLists' => $pendingLists,
            'title'        => 'Dashboard Overview'
        ]);
    }

    /**
     * GET /admin/custom-lists
     * Custom Dashakarma Enquiries: Executive views uploaded photo/PDF, calls customer with availability & prices (Separate from Orders)
     */
    public function customLists()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $db = \Config\Database::connect();
        $status = $this->request->getGet('status');

        $builder = $db->table('custom_lists')->where('deleted_at', null)->orderBy('id', 'DESC');
        if ($status) {
            $builder->where('status', $status);
        }
        $lists = $builder->get()->getResultArray();

        $pincodesMap = [];
        foreach ($db->table('pincodes')->get()->getResultArray() as $pin) {
            $pincodesMap[$pin['pincode']] = $pin;
        }

        foreach ($lists as &$l) {
            $l['attachments'] = $db->table('custom_list_attachments')->where('custom_list_id', $l['id'])->get()->getResultArray();
            $l['quote_items'] = $db->table('custom_list_quote_items')->where('custom_list_id', $l['id'])->get()->getResultArray();
            $l['pincode_info'] = $pincodesMap[$l['delivery_pincode']] ?? null;
        }

        $samagriItems = $db->table('samagri_items')->where('is_active', 1)->orderBy('name_en', 'ASC')->get()->getResultArray();

        return view('admin/custom_lists', [
            'lists'        => $lists,
            'samagriItems' => $samagriItems,
            'currentStatus'=> $status,
            'title'        => 'Custom Dashakarma Enquiries'
        ]);
    }

    /**
     * GET /admin/pujas
     * Catalog Manager: Puja Kits, Variants & Inside the Kit items
     */
    public function pujas()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $db = \Config\Database::connect();
        $pujas = $db->table('pujas')->where('deleted_at', null)->orderBy('sort_order', 'ASC')->get()->getResultArray();

        $samagriItems = $db->table('samagri_items')
            ->where('deleted_at', null)
            ->where('is_active', 1)
            ->orderBy('name_en', 'ASC')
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

            // Load suggested add-ons specific to this Puja Kit
            $p['suggested_addons'] = $db->table('puja_addon_items as pai')
                ->select('si.*, pai.sort_order as addon_sort_order')
                ->join('samagri_items as si', 'si.id = pai.item_id')
                ->where('pai.puja_id', $p['id'])
                ->where('si.deleted_at', null)
                ->orderBy('pai.sort_order', 'ASC')
                ->get()
                ->getResultArray();
        }

        return view('admin/pujas', [
            'pujas'        => $pujas,
            'samagriItems' => $samagriItems,
            'title'        => 'Puja Kits & Catalog'
        ]);
    }

    /**
     * GET /admin/samagri
     * Add-on Samagri Essentials Manager
     */
    public function samagri()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $db = \Config\Database::connect();
        $items = $db->table('samagri_items as si')
            ->select('si.*, sc.name_en as category_name_en, sc.name_bn as category_name_bn')
            ->join('samagri_categories as sc', 'sc.id = si.category_id', 'left')
            ->where('si.deleted_at', null)
            ->orderBy('si.sort_order', 'ASC')
            ->get()
            ->getResultArray();

        $categories = $db->table('samagri_categories')->orderBy('sort_order', 'ASC')->get()->getResultArray();
        foreach ($categories as &$c) {
            $c['item_count'] = $db->table('samagri_items')
                ->where('category_id', $c['id'])
                ->where('deleted_at', null)
                ->countAllResults();
        }

        return view('admin/samagri', [
            'items'      => $items,
            'categories' => $categories,
            'title'      => 'Master Items & Categories'
        ]);
    }

    /**
     * GET /admin/kriya-karma
     * Vedic Ceremony Packages (Annaprason, Marriage, Shradhyanusthan, Poita)
     */
    public function kriyaKarma()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $db = \Config\Database::connect();
        $packages = $db->table('kriya_karma_packages')->where('deleted_at', null)->orderBy('sort_order', 'ASC')->get()->getResultArray();

        foreach ($packages as &$pkg) {
            $pkg['items'] = $db->table('kriya_karma_items')->where('package_id', $pkg['id'])->orderBy('sort_order', 'ASC')->get()->getResultArray();
        }

        return view('admin/kriya_karma', [
            'packages' => $packages,
            'title'    => 'Other Kriya Karma Packages'
        ]);
    }

    /**
     * GET /admin/orders
     * Prepaid Order Fulfillment Center
     */
    public function orders()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $db = \Config\Database::connect();
        $status  = $this->request->getGet('status');
        $pincode = trim((string)($this->request->getGet('pincode') ?? ''));

        $builder = $db->table('orders')->where('deleted_at', null)->orderBy('id', 'DESC');
        if ($status) {
            $builder->where('order_status', $status);
        }
        if ($pincode !== '') {
            $builder->where('delivery_pincode', $pincode);
        }

        $orders = $builder->get()->getResultArray();
        foreach ($orders as &$o) {
            $o['items'] = $db->table('order_items')->where('order_id', $o['id'])->get()->getResultArray();
            $o['history'] = $db->table('order_status_history')->where('order_id', $o['id'])->orderBy('id', 'ASC')->get()->getResultArray();
        }

        $orderPincodes = array_values(array_unique(array_filter(array_column(
            $db->table('orders')->select('delivery_pincode')->where('deleted_at', null)->get()->getResultArray(),
            'delivery_pincode'
        ))));
        sort($orderPincodes);

        return view('admin/orders', [
            'orders'         => $orders,
            'currentStatus'  => $status,
            'currentPincode' => $pincode,
            'orderPincodes'  => $orderPincodes,
            'title'          => 'Prepaid Orders & Fulfillment'
        ]);
    }

    /**
     * GET /admin/referrals
     * Purohit / Partner Referral Codes & Customer Discount Rules Manager
     */
    public function referrals()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $db = \Config\Database::connect();
        $referrals = $db->table('referral_codes')->orderBy('id', 'DESC')->get()->getResultArray();

        return view('admin/referrals', [
            'referrals' => $referrals,
            'title'     => 'Brahman Accounts & Payouts'
        ]);
    }

    /**
     * GET /admin/translations
     * Bilingual Localization CMS (Side-by-side English + Bengali editor)
     */
    public function translations()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $db = \Config\Database::connect();
        $rows = $db->table('app_translations')->orderBy('namespace', 'ASC')->orderBy('translation_key', 'ASC')->get()->getResultArray();

        $grouped = [];
        foreach ($rows as $r) {
            $k = $r['translation_key'];
            if (!isset($grouped[$k])) {
                $grouped[$k] = [
                    'key'       => $k,
                    'namespace' => $r['namespace'],
                    'en'        => '',
                    'bn'        => '',
                ];
            }
            if ($r['lang'] === 'en') $grouped[$k]['en'] = $r['translation_value'];
            if ($r['lang'] === 'bn') $grouped[$k]['bn'] = $r['translation_value'];
        }

        return view('admin/translations', [
            'translations' => array_values($grouped),
            'title'        => 'Bilingual Localization CMS (EN & BN)'
        ]);
    }

    /**
     * GET /admin/utilities
     * Panjika, Horoscope & Bengali Calendar Events
     */
    public function utilities()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $db = \Config\Database::connect();

        $panjika = $db->table('panjika_entries')->orderBy('entry_date', 'DESC')->limit(10)->get()->getResultArray();
        $horoscope = $db->table('horoscope_entries')->orderBy('entry_date', 'DESC')->limit(12)->get()->getResultArray();
        $events = $db->table('bengali_calendar_events')->orderBy('event_date', 'ASC')->get()->getResultArray();

        return view('admin/utilities', [
            'panjika'   => $panjika,
            'horoscope' => $horoscope,
            'events'    => $events,
            'title'     => 'Cultural Utilities & Content CMS'
        ]);
    }

    /**
     * GET /admin/pincodes
     * Delivery Pincodes & Corresponding Delivery Charges Manager
     */
    public function pincodes()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $db = \Config\Database::connect();
        $pincodes = $db->table('pincodes')->orderBy('pincode', 'ASC')->get()->getResultArray();

        $settingsRows = $db->table('app_settings')
            ->whereIn('setting_key', ['base_delivery_fee', 'min_order_free_delivery'])
            ->get()
            ->getResultArray();

        $storeDefaults = [
            'base_delivery_fee'       => 49.00,
            'min_order_free_delivery' => 999.00,
        ];
        foreach ($settingsRows as $row) {
            $storeDefaults[$row['setting_key']] = (float)$row['setting_value'];
        }

        $cities = array_values(array_unique(array_filter(array_column($pincodes, 'city'))));
        sort($cities);

        return view('admin/pincodes', [
            'pincodes'      => $pincodes,
            'cities'        => $cities,
            'storeDefaults' => $storeDefaults,
            'title'         => 'Pincodes & Delivery Charges'
        ]);
    }

    /**
     * GET /admin/pages
     * Static Menu & Legal Pages CMS (About Us, Privacy Policy, Terms, etc.)
     */
    public function pages()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $db = \Config\Database::connect();
        $pages = $db->table('app_pages')->orderBy('sort_order', 'ASC')->get()->getResultArray();

        return view('admin/pages', [
            'pages' => $pages,
            'title' => 'Pages & About Us CMS'
        ]);
    }

    /**
     * GET /admin/notifications
     * Broadcast Alerts & Festival Notifications Manager
     */
    public function notifications()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $db = \Config\Database::connect();
        $notifications = $db->table('notifications')->orderBy('id', 'DESC')->get()->getResultArray();

        return view('admin/notifications', [
            'notifications' => $notifications,
            'title'         => 'App Notifications'
        ]);
    }

    /**
     * GET /admin/settings
     * Store Configurations & Pincode Overview
     */
    public function settings()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $db = \Config\Database::connect();
        $settings = $db->table('app_settings')->get()->getResultArray();
        $pincodes = $db->table('pincodes')->orderBy('pincode', 'ASC')->get()->getResultArray();

        return view('admin/settings', [
            'settings' => $settings,
            'pincodes' => $pincodes,
            'title'    => 'Store Settings'
        ]);
    }
}
