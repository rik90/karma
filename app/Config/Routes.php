<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public Marketing Landing Page & Legal Policies (Razorpay / Play Store / App Store Compliance)
$routes->get('/', 'Home::index');
$routes->get('about-us', 'Home::policy/about');
$routes->get('privacy-policy', 'Home::policy/privacy');
$routes->get('terms-and-conditions', 'Home::policy/terms');
$routes->get('shipping-policy', 'Home::policy/shipping');
$routes->get('refund-policy', 'Home::policy/refund');

// Interactive Swagger / OpenAPI Documentation
$routes->get('api/docs', 'Api\DocsController::index');
$routes->get('api/docs/openapi.json', 'Api\DocsController::openapiJson');

// Web Admin Panel Routes (Session Auth)
$routes->group('admin', static function ($routes) {
    $routes->match(['get', 'post'], 'login', 'Admin\AdminPanelController::login');
    $routes->get('logout', 'Admin\AdminPanelController::logout');
    $routes->get('dashboard', 'Admin\AdminPanelController::dashboard');
    $routes->get('custom-lists', 'Admin\AdminPanelController::customLists');
    $routes->get('pujas', 'Admin\AdminPanelController::pujas');
    $routes->get('samagri', 'Admin\AdminPanelController::samagri');
    $routes->get('kriya-karma', 'Admin\AdminPanelController::kriyaKarma');
    $routes->get('orders', 'Admin\AdminPanelController::orders');
    $routes->get('referrals', 'Admin\AdminPanelController::referrals');
    $routes->get('translations', 'Admin\AdminPanelController::translations');
    $routes->get('pages', 'Admin\AdminPanelController::pages');
    $routes->get('notifications', 'Admin\AdminPanelController::notifications');
    $routes->get('utilities', 'Admin\AdminPanelController::utilities');
    $routes->get('pincodes', 'Admin\AdminPanelController::pincodes');
    $routes->get('settings', 'Admin\AdminPanelController::settings');
});

// Public / Mobile REST API v1 Routes
$routes->group('api/v1', static function ($routes) {
    // Localization
    $routes->get('i18n/namespaces', 'Api\V1\I18nController::getNamespaces');
    $routes->get('i18n/(:segment)', 'Api\V1\I18nController::getStrings/$1');

    // Settings, Pages, Notifications & Serviceability
    $routes->get('settings/public', 'Api\V1\SettingsController::getPublicSettings');
    $routes->get('pincodes/check/(:segment)', 'Api\V1\SettingsController::checkPincode/$1');
    $routes->get('pages', 'Api\V1\PageController::index');
    $routes->get('pages/(:segment)', 'Api\V1\PageController::show/$1');
    $routes->get('notifications', 'Api\V1\NotificationController::index');

    // Puja Kits Catalog
    $routes->get('puja-kits', 'Api\V1\PujaKitController::index');
    $routes->get('puja-kits/nav-menu', 'Api\V1\PujaKitController::navMenu');
    $routes->get('puja-kits/(:segment)/checklist', 'Api\V1\PujaKitController::checklist/$1');
    $routes->get('puja-kits/(:segment)/download-list', 'Api\V1\PujaKitController::downloadList/$1');
    $routes->get('puja-kits/(:segment)/variants/(:num)/inside-kit', 'Api\V1\PujaKitController::insideKit/$1/$2');
    $routes->get('puja-kits/(:segment)', 'Api\V1\PujaKitController::show/$1');

    // Samagri Add-on Essentials ("Do you need anything?")
    $routes->get('samagri-categories', 'Api\V1\SamagriController::categories');
    $routes->get('samagri-items', 'Api\V1\SamagriController::index');
    $routes->get('samagri-items/(:segment)', 'Api\V1\SamagriController::show/$1');

    // Other Kriya Karma Packages
    $routes->get('kriya-karma', 'Api\V1\KriyaKarmaController::index');
    $routes->get('kriya-karma/(:segment)', 'Api\V1\KriyaKarmaController::show/$1');

    // Cultural Utilities (Panjika, Horoscope, Calendar)
    $routes->get('utilities/panjika', 'Api\V1\UtilityController::panjika');
    $routes->get('utilities/panjika/today', 'Api\V1\UtilityController::panjika');
    $routes->get('utilities/horoscope', 'Api\V1\UtilityController::horoscope');
    $routes->get('utilities/horoscope/today', 'Api\V1\UtilityController::horoscope');
    $routes->get('utilities/calendar/(:num)/(:num)', 'Api\V1\UtilityController::calendar/$1/$2');

    // Guest-Accessible Custom Dashakarma Enquiries (No Login Required)
    $routes->get('custom-lists/occasions', 'Api\V1\CustomListController::occasions');
    $routes->post('custom-lists', 'Api\V1\CustomListController::create');
    $routes->get('custom-lists', 'Api\V1\CustomListController::index');
    $routes->get('custom-lists/(:num)', 'Api\V1\CustomListController::show/$1');
    $routes->post('custom-lists/(:num)/approve-quote', 'Api\V1\CustomListController::approveQuote/$1');

    // Guest-Accessible Checkout, Referral/Coupon Validation & Prepaid Orders
    $routes->post('coupons/validate', 'Api\V1\OrderController::validateCoupon');
    $routes->post('referral-codes/validate', 'Api\V1\OrderController::validateCoupon');
    $routes->post('orders/quote-summary', 'Api\V1\OrderController::quoteSummary');
    $routes->post('orders', 'Api\V1\OrderController::create');
    $routes->get('orders', 'Api\V1\OrderController::index');
    $routes->get('orders/(:segment)', 'Api\V1\OrderController::show/$1');
    $routes->post('orders/(:segment)/cancel', 'Api\V1\OrderController::cancel/$1');

    // Customer Authentication (Optional / Future)
    $routes->post('auth/send-otp', 'Api\V1\AuthController::sendOtp');
    $routes->post('auth/verify-otp', 'Api\V1\AuthController::verifyOtp');
    $routes->post('auth/refresh-token', 'Api\V1\AuthController::refreshToken');

    // Protected Customer Profile Routes (Optional Bearer JWT)
    $routes->group('', ['filter' => 'customerAuth'], static function ($routes) {
        $routes->get('profile', 'Api\V1\AuthController::profile');
        $routes->put('profile', 'Api\V1\AuthController::updateProfile');
        $routes->get('profile/addresses', 'Api\V1\AuthController::getAddresses');
        $routes->post('profile/addresses', 'Api\V1\AuthController::createAddress');
        $routes->put('profile/addresses/(:num)/default', 'Api\V1\AuthController::setDefaultAddress/$1');
        $routes->delete('profile/addresses/(:num)', 'Api\V1\AuthController::deleteAddress/$1');
    });

    // Admin Auth Login (Unauthenticated)
    $routes->post('admin/auth/login', 'Api\V1\Admin\AdminAuthController::login');

    // Admin REST API Routes (Protected by AdminAuthFilter: Bearer JWT or Web Admin Session)
    $routes->group('admin', ['filter' => 'adminAuth'], static function ($routes) {
        // Admin Auth Profile
        $routes->get('auth/me', 'Api\V1\Admin\AdminAuthController::me');

        // Admin Management Endpoints
        $routes->get('dashboard/stats', 'Api\V1\Admin\AdminDashboardController::stats');

        // Custom Dashakarma Enquiries (Separate from Orders)
        $routes->get('custom-lists', 'Api\V1\Admin\AdminCustomListController::index');
        $routes->get('custom-lists/(:num)', 'Api\V1\Admin\AdminCustomListController::show/$1');
        $routes->post('custom-lists/(:num)/quote', 'Api\V1\Admin\AdminCustomListController::saveQuote/$1');
        $routes->put('custom-lists/(:num)/status', 'Api\V1\Admin\AdminCustomListController::updateStatus/$1');
        $routes->delete('custom-lists/(:num)', 'Api\V1\Admin\AdminCustomListController::delete/$1');

        // Brahman (Purohit) Accounts, Referral Codes & Payouts
        $routes->get('referrals', 'Api\V1\Admin\AdminReferralController::index');
        $routes->post('referrals', 'Api\V1\Admin\AdminReferralController::create');
        $routes->put('referrals/(:num)', 'Api\V1\Admin\AdminReferralController::update/$1');
        $routes->delete('referrals/(:num)', 'Api\V1\Admin\AdminReferralController::delete/$1');
        $routes->get('referrals/(:num)/payouts', 'Api\V1\Admin\AdminReferralController::payouts/$1');
        $routes->post('referrals/(:num)/payout', 'Api\V1\Admin\AdminReferralController::recordPayout/$1');

        // Order Fulfillment
        $routes->get('orders', 'Api\V1\Admin\AdminOrderController::index');
        $routes->get('orders/(:num)', 'Api\V1\Admin\AdminOrderController::show/$1');
        $routes->put('orders/(:num)/status', 'Api\V1\Admin\AdminOrderController::updateStatus/$1');
        $routes->get('orders/(:num)/invoice', 'Api\V1\Admin\AdminOrderController::invoice/$1');

        // Puja Kits Catalog
        $routes->get('pujas', 'Api\V1\Admin\AdminPujaController::index');
        $routes->post('pujas', 'Api\V1\Admin\AdminPujaController::create');
        $routes->put('pujas/(:num)', 'Api\V1\Admin\AdminPujaController::update/$1');
        $routes->delete('pujas/(:num)', 'Api\V1\Admin\AdminPujaController::delete/$1');
        $routes->post('pujas/(:num)/variants', 'Api\V1\Admin\AdminPujaController::createVariant/$1');
        $routes->put('variants/(:num)', 'Api\V1\Admin\AdminPujaController::updateVariant/$1');
        $routes->delete('variants/(:num)', 'Api\V1\Admin\AdminPujaController::deleteVariant/$1');
        $routes->post('variants/(:num)/items', 'Api\V1\Admin\AdminPujaController::createVariantItem/$1');
        $routes->put('variant-items/(:num)', 'Api\V1\Admin\AdminPujaController::updateVariantItem/$1');
        $routes->delete('variant-items/(:num)', 'Api\V1\Admin\AdminPujaController::deleteVariantItem/$1');
        $routes->post('pujas/(:num)/addons', 'Api\V1\Admin\AdminPujaController::syncAddons/$1');
        $routes->delete('pujas/(:num)/addons/(:num)', 'Api\V1\Admin\AdminPujaController::removeAddon/$1/$2');

        // Samagri Add-ons & Categories
        $routes->get('samagri-items', 'Api\V1\Admin\AdminSamagriController::index');
        $routes->post('samagri-items', 'Api\V1\Admin\AdminSamagriController::create');
        $routes->put('samagri-items/(:num)', 'Api\V1\Admin\AdminSamagriController::update/$1');
        $routes->delete('samagri-items/(:num)', 'Api\V1\Admin\AdminSamagriController::delete/$1');
        $routes->get('samagri-categories', 'Api\V1\Admin\AdminSamagriController::getCategories');
        $routes->post('samagri-categories', 'Api\V1\Admin\AdminSamagriController::createCategory');
        $routes->put('samagri-categories/(:num)', 'Api\V1\Admin\AdminSamagriController::updateCategory/$1');
        $routes->delete('samagri-categories/(:num)', 'Api\V1\Admin\AdminSamagriController::deleteCategory/$1');

        // Kriya Karma Packages
        $routes->get('kriya-karma', 'Api\V1\Admin\AdminKriyaKarmaController::index');
        $routes->post('kriya-karma', 'Api\V1\Admin\AdminKriyaKarmaController::create');
        $routes->put('kriya-karma/(:num)', 'Api\V1\Admin\AdminKriyaKarmaController::update/$1');
        $routes->post('kriya-karma/(:num)/items', 'Api\V1\Admin\AdminKriyaKarmaController::addItem/$1');

        // Localization CMS & Static Pages & Notifications
        $routes->get('translations', 'Api\V1\Admin\AdminTranslationController::index');
        $routes->post('translations', 'Api\V1\Admin\AdminTranslationController::save');
        $routes->get('pages', 'Api\V1\Admin\AdminPageController::index');
        $routes->post('pages', 'Api\V1\Admin\AdminPageController::create');
        $routes->put('pages/(:num)', 'Api\V1\Admin\AdminPageController::update/$1');
        $routes->delete('pages/(:num)', 'Api\V1\Admin\AdminPageController::delete/$1');
        $routes->get('notifications', 'Api\V1\Admin\AdminNotificationController::index');
        $routes->post('notifications', 'Api\V1\Admin\AdminNotificationController::create');
        $routes->delete('notifications/(:num)', 'Api\V1\Admin\AdminNotificationController::delete/$1');

        // Settings & Pincodes
        $routes->post('settings', 'Api\V1\Admin\AdminSettingsController::updateSettings');
        $routes->get('pincodes', 'Api\V1\Admin\AdminSettingsController::listPincodes');
        $routes->post('pincodes', 'Api\V1\Admin\AdminSettingsController::createPincode');
        $routes->put('pincodes/(:num)', 'Api\V1\Admin\AdminSettingsController::updatePincode/$1');
        $routes->delete('pincodes/(:num)', 'Api\V1\Admin\AdminSettingsController::deletePincode/$1');
        $routes->post('pincodes/bulk-delivery', 'Api\V1\Admin\AdminSettingsController::bulkUpdateDelivery');

        // Media Uploads
        $routes->post('media/upload', 'Api\V1\Admin\AdminMediaController::upload');
    });
});
