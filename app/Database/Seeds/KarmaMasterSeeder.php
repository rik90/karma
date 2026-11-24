<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KarmaMasterSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // -----------------------------------------------------------------
        // 1. ADMINS
        // -----------------------------------------------------------------
        $db->table('admins')->emptyTable();
        $admins = [
            [
                'name'          => 'Super Admin',
                'email'         => 'admin@karma.local',
                'password_hash' => password_hash('Karma@2026', PASSWORD_BCRYPT),
                'role'          => 'super_admin',
                'phone'         => '+919830000001',
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'name'          => 'Catalog Manager',
                'email'         => 'catalog@karma.local',
                'password_hash' => password_hash('Karma@2026', PASSWORD_BCRYPT),
                'role'          => 'catalog_manager',
                'phone'         => '+919830000002',
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'name'          => 'Order Operator',
                'email'         => 'operator@karma.local',
                'password_hash' => password_hash('Karma@2026', PASSWORD_BCRYPT),
                'role'          => 'order_operator',
                'phone'         => '+919830000003',
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'name'          => 'Purohit Advisor',
                'email'         => 'purohit@karma.local',
                'password_hash' => password_hash('Karma@2026', PASSWORD_BCRYPT),
                'role'          => 'purohit_coordinator',
                'phone'         => '+919830000004',
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
        ];
        $db->table('admins')->insertBatch($admins);

        // -----------------------------------------------------------------
        // 2. APP SETTINGS
        // -----------------------------------------------------------------
        $db->table('app_settings')->emptyTable();
        $settings = [
            [
                'setting_key'   => 'delivery_sla_en',
                'setting_value' => 'We are ready to deliver your Trusted Puja Kit within 2 to 3 days at your door',
                'setting_type'  => 'string',
                'description'   => 'Delivery SLA text in English',
                'is_public'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'setting_key'   => 'delivery_sla_bn',
                'setting_value' => 'আমরা ২ থেকে ৩ দিনের মধ্যে আপনার দ্বারে খাঁটি পূজা কিট পৌঁছে দিতে প্রস্তুত',
                'setting_type'  => 'string',
                'description'   => 'Delivery SLA text in Bengali',
                'is_public'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'setting_key'   => 'min_order_free_delivery',
                'setting_value' => '999.00',
                'setting_type'  => 'number',
                'description'   => 'Minimum order amount for free delivery (INR)',
                'is_public'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'setting_key'   => 'base_delivery_fee',
                'setting_value' => '49.00',
                'setting_type'  => 'number',
                'description'   => 'Standard delivery charge (INR)',
                'is_public'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'setting_key'   => 'support_phone',
                'setting_value' => '+91 98300 12345',
                'setting_type'  => 'string',
                'description'   => 'Customer support phone number',
                'is_public'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'setting_key'   => 'support_whatsapp',
                'setting_value' => '+91 98300 12345',
                'setting_type'  => 'string',
                'description'   => 'Customer support WhatsApp number',
                'is_public'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'setting_key'   => 'maintenance_mode',
                'setting_value' => '0',
                'setting_type'  => 'boolean',
                'description'   => 'Maintenance mode flag (0 = active, 1 = maintenance)',
                'is_public'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
        ];
        $db->table('app_settings')->insertBatch($settings);

        // -----------------------------------------------------------------
        // 3. APP TRANSLATIONS (EN & BN)
        // -----------------------------------------------------------------
        $db->table('app_translations')->emptyTable();
        $translations = [
            // Welcome & Common
            ['lang' => 'en', 'namespace' => 'welcome', 'translation_key' => 'welcome.title', 'translation_value' => 'Welcome to Karma'],
            ['lang' => 'bn', 'namespace' => 'welcome', 'translation_key' => 'welcome.title', 'translation_value' => 'কর্মে আপনাকে স্বাগতম'],
            ['lang' => 'en', 'namespace' => 'welcome', 'translation_key' => 'welcome.subtitle', 'translation_value' => 'Your most trusted Dashakarma Kit delivery Partner'],
            ['lang' => 'bn', 'namespace' => 'welcome', 'translation_key' => 'welcome.subtitle', 'translation_value' => 'আপনার সবচেয়ে বিশ্বস্ত দশকর্মা সামগ্রী ডেলিভারি পার্টনার'],
            ['lang' => 'en', 'namespace' => 'welcome', 'translation_key' => 'welcome.choose_language', 'translation_value' => 'Choose your Language'],
            ['lang' => 'bn', 'namespace' => 'welcome', 'translation_key' => 'welcome.choose_language', 'translation_value' => 'আপনার ভাষা নির্বাচন করুন'],

            // Utilities
            ['lang' => 'en', 'namespace' => 'utilities', 'translation_key' => 'util.panjika', 'translation_value' => 'Bengali Panjika'],
            ['lang' => 'bn', 'namespace' => 'utilities', 'translation_key' => 'util.panjika', 'translation_value' => 'বাংলা পঞ্জিকা'],
            ['lang' => 'en', 'namespace' => 'utilities', 'translation_key' => 'util.horoscope', 'translation_value' => 'Daily Horoscope'],
            ['lang' => 'bn', 'namespace' => 'utilities', 'translation_key' => 'util.horoscope', 'translation_value' => 'দৈনিক রাশিফল'],
            ['lang' => 'en', 'namespace' => 'utilities', 'translation_key' => 'util.calendar', 'translation_value' => 'Bengali Calendar'],
            ['lang' => 'bn', 'namespace' => 'utilities', 'translation_key' => 'util.calendar', 'translation_value' => 'বাংলা ক্যালেন্ডার'],

            // Choice screen
            ['lang' => 'en', 'namespace' => 'choice', 'translation_key' => 'choice.headline', 'translation_value' => 'Select your puja kit or upload your custom puja list'],
            ['lang' => 'bn', 'namespace' => 'choice', 'translation_key' => 'choice.headline', 'translation_value' => 'আপনার পূজা কিট বেছে নিন অথবা নিজস্ব ফর্দ আপলোড করুন'],
            ['lang' => 'en', 'namespace' => 'choice', 'translation_key' => 'choice.btn_select_kit', 'translation_value' => 'Select Your Puja Kit'],
            ['lang' => 'bn', 'namespace' => 'choice', 'translation_key' => 'choice.btn_select_kit', 'translation_value' => 'আপনার পূজা কিট নির্বাচন করুন'],
            ['lang' => 'en', 'namespace' => 'choice', 'translation_key' => 'choice.btn_upload_list', 'translation_value' => 'Upload Custom puja List'],
            ['lang' => 'bn', 'namespace' => 'choice', 'translation_key' => 'choice.btn_upload_list', 'translation_value' => 'পূজার নিজস্ব ফর্দ আপলোড করুন'],
            ['lang' => 'en', 'namespace' => 'choice', 'translation_key' => 'choice.sub_caption', 'translation_value' => 'Ganesh Puja, Laxmi Puja, Durga Puja, Kali Puja, Satya Narayan Puja and Others ..'],
            ['lang' => 'bn', 'namespace' => 'choice', 'translation_key' => 'choice.sub_caption', 'translation_value' => 'গণেশ পূজা, লক্ষ্মী পূজা, দুর্গা পূজা, কালী পূজা, সত্যনারায়ণ পূজা এবং অন্যান্য ..'],
            ['lang' => 'en', 'namespace' => 'choice', 'translation_key' => 'sla.banner', 'translation_value' => 'We are ready to deliver your Trusted Puja Kit within 2 to 3 days at your door'],
            ['lang' => 'bn', 'namespace' => 'choice', 'translation_key' => 'sla.banner', 'translation_value' => 'আমরা ২ থেকে ৩ দিনের মধ্যে আপনার দ্বারে খাঁটি পূজা কিট পৌঁছে দিতে প্রস্তুত'],

            // Catalog & Details
            ['lang' => 'en', 'namespace' => 'catalog', 'translation_key' => 'catalog.all_puja_kit', 'translation_value' => 'All Puja Kit'],
            ['lang' => 'bn', 'namespace' => 'catalog', 'translation_key' => 'catalog.all_puja_kit', 'translation_value' => 'সকল পূজা কিট'],
            ['lang' => 'en', 'namespace' => 'catalog', 'translation_key' => 'catalog.check_inside', 'translation_value' => 'Check Inside the kit'],
            ['lang' => 'bn', 'namespace' => 'catalog', 'translation_key' => 'catalog.check_inside', 'translation_value' => 'কিটের ভিতরের সামগ্রী দেখুন'],
            ['lang' => 'en', 'namespace' => 'catalog', 'translation_key' => 'catalog.other_kriya_karma', 'translation_value' => 'Other Kriya Karma'],
            ['lang' => 'bn', 'namespace' => 'catalog', 'translation_key' => 'catalog.other_kriya_karma', 'translation_value' => 'অন্যান্য ক্রিয়া কর্ম'],
            ['lang' => 'en', 'namespace' => 'catalog', 'translation_key' => 'detail.select_kit_type', 'translation_value' => 'Select Puja kit type'],
            ['lang' => 'bn', 'namespace' => 'catalog', 'translation_key' => 'detail.select_kit_type', 'translation_value' => 'পূজা কিটের ধরণ নির্বাচন করুন'],
            ['lang' => 'en', 'namespace' => 'catalog', 'translation_key' => 'detail.download_list', 'translation_value' => 'Download Puja List'],
            ['lang' => 'bn', 'namespace' => 'catalog', 'translation_key' => 'detail.download_list', 'translation_value' => 'পূজার ফর্দ ডাউনলোড করুন'],
            ['lang' => 'en', 'namespace' => 'catalog', 'translation_key' => 'detail.view_kit_details', 'translation_value' => 'View Kit Details'],
            ['lang' => 'bn', 'namespace' => 'catalog', 'translation_key' => 'detail.view_kit_details', 'translation_value' => 'কিটের বিস্তারিত দেখুন'],
            ['lang' => 'en', 'namespace' => 'catalog', 'translation_key' => 'detail.inside_the_kit', 'translation_value' => 'Inside the kit'],
            ['lang' => 'bn', 'namespace' => 'catalog', 'translation_key' => 'detail.inside_the_kit', 'translation_value' => 'কিটের ভিতরের সামগ্রী'],
            ['lang' => 'en', 'namespace' => 'catalog', 'translation_key' => 'detail.order_kit', 'translation_value' => 'Order Kit'],
            ['lang' => 'bn', 'namespace' => 'catalog', 'translation_key' => 'detail.order_kit', 'translation_value' => 'কিট অর্ডার করুন'],
            ['lang' => 'en', 'namespace' => 'catalog', 'translation_key' => 'detail.add_to_bag', 'translation_value' => 'Add to Bag'],
            ['lang' => 'bn', 'namespace' => 'catalog', 'translation_key' => 'detail.add_to_bag', 'translation_value' => 'ব্যাগে যোগ করুন'],
            ['lang' => 'en', 'namespace' => 'catalog', 'translation_key' => 'addon.section_title', 'translation_value' => 'Do you need anything?'],
            ['lang' => 'bn', 'namespace' => 'catalog', 'translation_key' => 'addon.section_title', 'translation_value' => 'আপনার কি আর কিছু দরকার?'],

            // Upload Custom List
            ['lang' => 'en', 'namespace' => 'upload', 'translation_key' => 'upload.title', 'translation_value' => 'Upload Custom puja List'],
            ['lang' => 'bn', 'namespace' => 'upload', 'translation_key' => 'upload.title', 'translation_value' => 'পূজার নিজস্ব ফর্দ আপলোড করুন'],
            ['lang' => 'en', 'namespace' => 'upload', 'translation_key' => 'upload.subtitle', 'translation_value' => 'Upload from Device or Capture photo'],
            ['lang' => 'bn', 'namespace' => 'upload', 'translation_key' => 'upload.subtitle', 'translation_value' => 'ডিভাইস থেকে আপলোড করুন বা ছবি তুলুন'],
            ['lang' => 'en', 'namespace' => 'upload', 'translation_key' => 'upload.browse_device', 'translation_value' => 'Browse Device'],
            ['lang' => 'bn', 'namespace' => 'upload', 'translation_key' => 'upload.browse_device', 'translation_value' => 'ফাইল খুঁজুন'],
            ['lang' => 'en', 'namespace' => 'upload', 'translation_key' => 'upload.capture_photo', 'translation_value' => 'Capture Photo'],
            ['lang' => 'bn', 'namespace' => 'upload', 'translation_key' => 'upload.capture_photo', 'translation_value' => 'ছবি তুলুন'],
            ['lang' => 'en', 'namespace' => 'upload', 'translation_key' => 'upload.add_more', 'translation_value' => 'Add More'],
            ['lang' => 'bn', 'namespace' => 'upload', 'translation_key' => 'upload.add_more', 'translation_value' => 'আরও যোগ করুন'],
            ['lang' => 'en', 'namespace' => 'upload', 'translation_key' => 'upload.view', 'translation_value' => 'View'],
            ['lang' => 'bn', 'namespace' => 'upload', 'translation_key' => 'upload.view', 'translation_value' => 'দেখুন'],
            ['lang' => 'en', 'namespace' => 'upload', 'translation_key' => 'upload.delete', 'translation_value' => 'Delete'],
            ['lang' => 'bn', 'namespace' => 'upload', 'translation_key' => 'upload.delete', 'translation_value' => 'মুছুন'],

            // Cart & Checkout
            ['lang' => 'en', 'namespace' => 'cart', 'translation_key' => 'cart.my_bag', 'translation_value' => 'My Bag'],
            ['lang' => 'bn', 'namespace' => 'cart', 'translation_key' => 'cart.my_bag', 'translation_value' => 'আমার ব্যাগ'],
            ['lang' => 'en', 'namespace' => 'cart', 'translation_key' => 'cart.subtotal', 'translation_value' => 'Subtotal'],
            ['lang' => 'bn', 'namespace' => 'cart', 'translation_key' => 'cart.subtotal', 'translation_value' => 'মোট মূল্য'],
            ['lang' => 'en', 'namespace' => 'cart', 'translation_key' => 'cart.delivery_fee', 'translation_value' => 'Delivery Charge'],
            ['lang' => 'bn', 'namespace' => 'cart', 'translation_key' => 'cart.delivery_fee', 'translation_value' => 'ডেলিভারি চার্জ'],
            ['lang' => 'en', 'namespace' => 'cart', 'translation_key' => 'cart.place_order', 'translation_value' => 'Place Order'],
            ['lang' => 'bn', 'namespace' => 'cart', 'translation_key' => 'cart.place_order', 'translation_value' => 'অর্ডার সম্পূর্ণ করুন'],
            ['lang' => 'en', 'namespace' => 'cart', 'translation_key' => 'checkout.type_details', 'translation_value' => 'Type your details'],
            ['lang' => 'bn', 'namespace' => 'cart', 'translation_key' => 'checkout.type_details', 'translation_value' => 'আপনার বিবরণ লিখুন'],
            ['lang' => 'en', 'namespace' => 'cart', 'translation_key' => 'checkout.phone', 'translation_value' => 'Mobile Number'],
            ['lang' => 'bn', 'namespace' => 'cart', 'translation_key' => 'checkout.phone', 'translation_value' => 'মোবাইল নম্বর'],
            ['lang' => 'en', 'namespace' => 'cart', 'translation_key' => 'checkout.name', 'translation_value' => 'Your Name'],
            ['lang' => 'bn', 'namespace' => 'cart', 'translation_key' => 'checkout.name', 'translation_value' => 'আপনার নাম'],
            ['lang' => 'en', 'namespace' => 'cart', 'translation_key' => 'checkout.address', 'translation_value' => 'Full Address'],
            ['lang' => 'bn', 'namespace' => 'cart', 'translation_key' => 'checkout.address', 'translation_value' => 'সম্পূর্ণ ঠিকানা'],
            ['lang' => 'en', 'namespace' => 'cart', 'translation_key' => 'checkout.pincode', 'translation_value' => 'PIN Code'],
            ['lang' => 'bn', 'namespace' => 'cart', 'translation_key' => 'checkout.pincode', 'translation_value' => 'পিন কোড'],
            ['lang' => 'en', 'namespace' => 'cart', 'translation_key' => 'checkout.referral', 'translation_value' => 'If any referral ID'],
            ['lang' => 'bn', 'namespace' => 'cart', 'translation_key' => 'checkout.referral', 'translation_value' => 'রেফারেল আইডি (যদি থাকে)'],
        ];
        $db->table('app_translations')->insertBatch($translations);

        // -----------------------------------------------------------------
        // 4. PINCODES (Serviceable Areas)
        // -----------------------------------------------------------------
        $db->table('pincodes')->emptyTable();
        $pincodes = [
            ['pincode' => '700001', 'area_name_en' => 'BBD Bagh / Dalhousie', 'area_name_bn' => 'বিবাদী বাগ / ডালহৌসি', 'city' => 'Kolkata', 'delivery_charge' => 0.00, 'min_order_free_delivery' => 499.00, 'estimated_days_min' => 1, 'estimated_days_max' => 2, 'is_active' => 1],
            ['pincode' => '700019', 'area_name_en' => 'Ballygunge', 'area_name_bn' => 'বালিগঞ্জ', 'city' => 'Kolkata', 'delivery_charge' => 0.00, 'min_order_free_delivery' => 499.00, 'estimated_days_min' => 1, 'estimated_days_max' => 2, 'is_active' => 1],
            ['pincode' => '700029', 'area_name_en' => 'Gariahat', 'area_name_bn' => 'গড়িয়াহাট', 'city' => 'Kolkata', 'delivery_charge' => 0.00, 'min_order_free_delivery' => 499.00, 'estimated_days_min' => 1, 'estimated_days_max' => 2, 'is_active' => 1],
            ['pincode' => '700032', 'area_name_en' => 'Jadavpur', 'area_name_bn' => 'যাদবপুর', 'city' => 'Kolkata', 'delivery_charge' => 0.00, 'min_order_free_delivery' => 499.00, 'estimated_days_min' => 1, 'estimated_days_max' => 2, 'is_active' => 1],
            ['pincode' => '700064', 'area_name_en' => 'Salt Lake Sector 1-3', 'area_name_bn' => 'সল্টলেক সেক্টর ১-৩', 'city' => 'Kolkata', 'delivery_charge' => 0.00, 'min_order_free_delivery' => 499.00, 'estimated_days_min' => 1, 'estimated_days_max' => 2, 'is_active' => 1],
            ['pincode' => '700091', 'area_name_en' => 'Salt Lake Sector 5', 'area_name_bn' => 'সল্টলেক সেক্টর ৫', 'city' => 'Kolkata', 'delivery_charge' => 0.00, 'min_order_free_delivery' => 499.00, 'estimated_days_min' => 1, 'estimated_days_max' => 2, 'is_active' => 1],
            ['pincode' => '700156', 'area_name_en' => 'New Town Action Area 1-3', 'area_name_bn' => 'নিউ টাউন অ্যাকশন এরিয়া ১-৩', 'city' => 'Kolkata', 'delivery_charge' => 0.00, 'min_order_free_delivery' => 499.00, 'estimated_days_min' => 1, 'estimated_days_max' => 2, 'is_active' => 1],
            ['pincode' => '711101', 'area_name_en' => 'Howrah Central', 'area_name_bn' => 'হাওড়া সেন্ট্রাল', 'city' => 'Howrah', 'delivery_charge' => 49.00, 'min_order_free_delivery' => 799.00, 'estimated_days_min' => 2, 'estimated_days_max' => 3, 'is_active' => 1],
            ['pincode' => '712201', 'area_name_en' => 'Serampore', 'area_name_bn' => 'শ্রীরামপুর', 'city' => 'Hooghly', 'delivery_charge' => 49.00, 'min_order_free_delivery' => 799.00, 'estimated_days_min' => 2, 'estimated_days_max' => 3, 'is_active' => 1],
        ];
        $db->table('pincodes')->insertBatch($pincodes);

        // -----------------------------------------------------------------
        // 5. PUJAS
        // -----------------------------------------------------------------
        $db->table('pujas')->emptyTable();
        $pujas = [
            [
                'id'            => 1,
                'slug'          => 'ganesh-puja',
                'name_en'       => 'Ganesh Puja',
                'name_bn'       => 'গণেশ পূজা',
                'short_desc_en' => 'Sacred kit for Vignaharta Ganesha worship',
                'short_desc_bn' => 'বিঘ্নহর্তা শ্রী গণেশ পূজার বিশুদ্ধ সামগ্রী কিট',
                'full_desc_en'  => 'Comprehensive Dashakarma kit with fresh Durba grass, modak ingredients, pure red sandalwood, and sacred puja samagri.',
                'full_desc_bn'  => 'ভগবান গণেশের পূজার জন্য প্রয়োজনীয় দূর্বা, রক্তচন্দন, যজ্ঞোপবীত এবং সকল প্রামাণ্য দশকর্মা সামগ্রীর বিশেষ সমন্বয়।',
                'icon_url'      => 'https://images.unsplash.com/photo-1567591414240-e144a77ba119?w=150',
                'banner_url'    => 'https://images.unsplash.com/photo-1567591414240-e144a77ba119?w=800',
                'pdf_list_url'  => 'https://karma.local/downloads/ganesh_puja_list.pdf',
                'sort_order'    => 1,
                'is_featured'   => 1,
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'id'            => 2,
                'slug'          => 'laxmi-puja',
                'name_en'       => 'Laxmi Puja',
                'name_bn'       => 'লক্ষ্মী পূজা',
                'short_desc_en' => 'Complete homely and idol worship kits',
                'short_desc_bn' => 'ঘরোয়া ও প্রতিমা পূজার সম্পূর্ণ দশকর্মা কিট',
                'full_desc_en'  => 'Sacred Kojagari and weekly Laxmi Puja Dashakarma samagri box. Contains pure cow ghee, vermilion, sacred paddy grains, cowrie shells, and authentic ingredients.',
                'full_desc_bn'  => 'শ্রীশ্রী কোজাগরী ও বৃহস্পতিবারের লক্ষ্মীপূজার জন্য খাঁটি গাওয়া ঘি, সিঁদুর, ধান-দূর্বা, কড়ি ও সম্পূর্ণ শাস্ত্রীয় দশকর্মা সামগ্রীর পবিত্র কিট।',
                'icon_url'      => 'https://images.unsplash.com/photo-1603555501671-8f96b3fce8b4?w=150',
                'banner_url'    => 'https://images.unsplash.com/photo-1603555501671-8f96b3fce8b4?w=800',
                'pdf_list_url'  => 'https://karma.local/downloads/laxmi_puja_list.pdf',
                'sort_order'    => 2,
                'is_featured'   => 1,
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'id'            => 3,
                'slug'          => 'durga-puja',
                'name_en'       => 'Durga Puja',
                'name_bn'       => 'দুর্গা পূজা',
                'short_desc_en' => 'Grand festive Sharadotsav kits for Shashthi to Dashami',
                'short_desc_bn' => 'মহাষষ্ঠী থেকে বিজয়া দশমীর মহিমান্বিত দুর্গোৎসব কিট',
                'full_desc_en'  => 'Complete ritual package for Sharadiya Durga Puja including Nabapatrika samagri, Sandhi Puja 108 lotuses samagri, and Havan kit.',
                'full_desc_bn'  => 'শারদীয়া দুর্গোৎসবের নবপত্রিকা প্রবেশ, সন্ধিপূজা, হোমযজ্ঞ ও বিসর্জনের সকল প্রকার শুদ্ধ দশকর্মা সামগ্রীর পূর্ণাঙ্গ প্যাকেজ।',
                'icon_url'      => 'https://images.unsplash.com/photo-1601662528567-526cd06f6582?w=150',
                'banner_url'    => 'https://images.unsplash.com/photo-1601662528567-526cd06f6582?w=800',
                'pdf_list_url'  => 'https://karma.local/downloads/durga_puja_list.pdf',
                'sort_order'    => 3,
                'is_featured'   => 1,
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'id'            => 4,
                'slug'          => 'kali-puja',
                'name_en'       => 'Kali Puja',
                'name_bn'       => 'কালী পূজা',
                'short_desc_en' => 'Deepavali & Amavasya Shyama Puja kit',
                'short_desc_bn' => 'দীপাবলি ও অমাবস্যা শ্যামা পূজার বিশেষ কিট',
                'full_desc_en'  => 'Sacred items for Maa Shyama Puja: red hibiscus garland threads, pure earthen lamps, camphor, homa wood, and tantric worship essentials.',
                'full_desc_bn'  => 'মা কালীর নিশিপূজা ও দীপাবলির জন্য জবা মালা সুতো, মাটির প্রদীপ, কর্পূর, যজ্ঞকাষ্ঠ ও বিশেষ তান্ত্রিক ও বৈদিক সামগ্রী।',
                'icon_url'      => 'https://images.unsplash.com/photo-1509198397868-475647b2a1e5?w=150',
                'banner_url'    => 'https://images.unsplash.com/photo-1509198397868-475647b2a1e5?w=800',
                'pdf_list_url'  => 'https://karma.local/downloads/kali_puja_list.pdf',
                'sort_order'    => 4,
                'is_featured'   => 1,
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'id'            => 5,
                'slug'          => 'satya-narayan-puja',
                'name_en'       => 'Satya Narayan Puja',
                'name_bn'       => 'সত্যনারায়ণ পূজা',
                'short_desc_en' => 'Purnima & auspicious family vrat puja kit',
                'short_desc_bn' => 'পূর্ণিমা ও শুভ পারিবারিক ব্রতের পূজা কিট',
                'full_desc_en'  => 'Authentic samagri for Lord Satyanarayan Katha and Puja with Shirni ingredients, panchagavya items, and sacred threads.',
                'full_desc_bn'  => 'শ্রী সত্যনারায়ণ ব্রতকথা ও পূজার শিন্নি সামগ্রী, পঞ্চগব্য, পৈতে ও পূর্ণাঙ্গ হোম পূজার সামগ্রী।',
                'icon_url'      => 'https://images.unsplash.com/photo-1514565131-fce0801e5785?w=150',
                'banner_url'    => 'https://images.unsplash.com/photo-1514565131-fce0801e5785?w=800',
                'pdf_list_url'  => 'https://karma.local/downloads/satyanarayan_puja_list.pdf',
                'sort_order'    => 5,
                'is_featured'   => 1,
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'id'            => 6,
                'slug'          => 'kartik-puja',
                'name_en'       => 'Kartik Puja',
                'name_bn'       => 'কার্তিক পূজা',
                'short_desc_en' => 'Son-blessing and Kartikeya puja essentials',
                'short_desc_bn' => 'সন্তান কল্যাণ ও দেব সেনাপতি কার্তিক পূজার কিট',
                'full_desc_en'  => 'Complete Dashakarma ingredients for Devsenapati Kartik Puja celebrated across Bengal.',
                'full_desc_bn'  => 'বাংলায় প্রচলিত নিয়মনিষ্ঠ কার্তিক পূজার সকল বিশুদ্ধ দশকর্মা উপাচারের নির্ভরযোগ্য কিট।',
                'icon_url'      => 'https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?w=150',
                'banner_url'    => 'https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?w=800',
                'pdf_list_url'  => 'https://karma.local/downloads/kartik_puja_list.pdf',
                'sort_order'    => 6,
                'is_featured'   => 1,
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
        ];
        $db->table('pujas')->insertBatch($pujas);

        // -----------------------------------------------------------------
        // 6. PUJA VARIANTS
        // -----------------------------------------------------------------
        $db->table('puja_variants')->emptyTable();
        $variants = [
            // Laxmi Puja
            [
                'id'            => 1,
                'puja_id'       => 2,
                'slug'          => 'laxmi-puja-homely',
                'tier_code'     => 'homely',
                'tier_name_en'  => 'Homely Puja',
                'tier_name_bn'  => 'ঘরোয়া পূজা',
                'subtitle_en'   => 'Standard essential 28 samagri items',
                'subtitle_bn'   => 'প্রয়োজনীয় ২৮টি বিশুদ্ধ দশকর্মা সামগ্রী',
                'price'         => 850.00,
                'mrp'           => 999.00,
                'stock_qty'     => 150,
                'item_count'    => 28,
                'box_image_url' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=600',
                'rating_avg'    => 5.00,
                'review_count'  => 8,
                'sort_order'    => 1,
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'id'            => 2,
                'puja_id'       => 2,
                'slug'          => 'laxmi-puja-idol',
                'tier_code'     => 'idol',
                'tier_name_en'  => 'Idol Puja',
                'tier_name_bn'  => 'প্রতিমা পূজা',
                'subtitle_en'   => 'Grand idol worship 42 samagri kit',
                'subtitle_bn'   => 'প্রতিমা পূজার ৪২টি সমৃদ্ধ দশকর্মা সামগ্রী',
                'price'         => 1550.00,
                'mrp'           => 1899.00,
                'stock_qty'     => 90,
                'item_count'    => 42,
                'box_image_url' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=600',
                'rating_avg'    => 5.00,
                'review_count'  => 14,
                'sort_order'    => 2,
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            // Ganesh Puja
            [
                'id'            => 3,
                'puja_id'       => 1,
                'slug'          => 'ganesh-puja-homely',
                'tier_code'     => 'homely',
                'tier_name_en'  => 'Homely Puja',
                'tier_name_bn'  => 'ঘরোয়া পূজা',
                'subtitle_en'   => 'Essential 25 items for home ritual',
                'subtitle_bn'   => 'বাড়ি ও অফিসের জন্য ২৫টি মৌলিক সামগ্রী',
                'price'         => 750.00,
                'mrp'           => 899.00,
                'stock_qty'     => 120,
                'item_count'    => 25,
                'box_image_url' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=600',
                'rating_avg'    => 4.90,
                'review_count'  => 6,
                'sort_order'    => 1,
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'id'            => 4,
                'puja_id'       => 1,
                'slug'          => 'ganesh-puja-idol',
                'tier_code'     => 'idol',
                'tier_name_en'  => 'Idol Puja',
                'tier_name_bn'  => 'প্রতিমা পূজা',
                'subtitle_en'   => 'Complete idol & business opening kit',
                'subtitle_bn'   => 'প্রতিমা পূজা ও হালখাতা বিশেষ কিট',
                'price'         => 1350.00,
                'mrp'           => 1600.00,
                'stock_qty'     => 80,
                'item_count'    => 38,
                'box_image_url' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=600',
                'rating_avg'    => 5.00,
                'review_count'  => 9,
                'sort_order'    => 2,
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            // Durga Puja
            [
                'id'            => 5,
                'puja_id'       => 3,
                'slug'          => 'durga-puja-homely',
                'tier_code'     => 'homely',
                'tier_name_en'  => 'Homely Puja',
                'tier_name_bn'  => 'ঘরোয়া পূজা',
                'subtitle_en'   => 'Complete household Durga Puja kit',
                'subtitle_bn'   => 'বাড়ির দুর্গোৎসবের সম্পূর্ণ সামগ্রী',
                'price'         => 1450.00,
                'mrp'           => 1799.00,
                'stock_qty'     => 60,
                'item_count'    => 45,
                'box_image_url' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=600',
                'rating_avg'    => 5.00,
                'review_count'  => 18,
                'sort_order'    => 1,
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            // Kali Puja
            [
                'id'            => 6,
                'puja_id'       => 4,
                'slug'          => 'kali-puja-homely',
                'tier_code'     => 'homely',
                'tier_name_en'  => 'Homely Puja',
                'tier_name_bn'  => 'ঘরোয়া পূজা',
                'subtitle_en'   => 'Amavasya evening puja kit',
                'subtitle_bn'   => 'অমাবস্যা শ্যামাপূজার খাঁটি কিট',
                'price'         => 950.00,
                'mrp'           => 1150.00,
                'stock_qty'     => 110,
                'item_count'    => 32,
                'box_image_url' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=600',
                'rating_avg'    => 4.85,
                'review_count'  => 11,
                'sort_order'    => 1,
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            // Satya Narayan Puja
            [
                'id'            => 7,
                'puja_id'       => 5,
                'slug'          => 'satya-narayan-homely',
                'tier_code'     => 'homely',
                'tier_name_en'  => 'Standard Vrat Kit',
                'tier_name_bn'  => 'স্ট্যান্ডার্ড ব্রত কিট',
                'subtitle_en'   => 'Purnima Satyanarayan vrat essentials',
                'subtitle_bn'   => 'পূর্ণিমা সত্যনারায়ণ ব্রতের সামগ্রী',
                'price'         => 650.00,
                'mrp'           => 799.00,
                'stock_qty'     => 140,
                'item_count'    => 24,
                'box_image_url' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=600',
                'rating_avg'    => 4.95,
                'review_count'  => 16,
                'sort_order'    => 1,
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
        ];
        $db->table('puja_variants')->insertBatch($variants);

        // -----------------------------------------------------------------
        // 7. PUJA VARIANT ITEMS ("Inside the kit")
        // -----------------------------------------------------------------
        $db->table('puja_variant_items')->emptyTable();
        $items = [
            // Homely Laxmi Puja Kit items (Variant ID 1)
            ['variant_id' => 1, 'item_name_en' => 'Pure Cow Ghee', 'item_name_bn' => 'খাঁটি গাওয়া ঘি', 'quantity_label_en' => '100 gm pouch', 'quantity_label_bn' => '১০০ গ্রাম পাউচ', 'sort_order' => 1],
            ['variant_id' => 1, 'item_name_en' => 'Maa Kali Vermilion (Sindur)', 'item_name_bn' => 'মা কালীর খাঁটি সিঁদুর', 'quantity_label_en' => '1 pack (50 gm)', 'quantity_label_bn' => '১ প্যাকেট (৫০ গ্রাম)', 'sort_order' => 2],
            ['variant_id' => 1, 'item_name_en' => 'Traditional Alta', 'item_name_bn' => 'রক্তিম আলতা', 'quantity_label_en' => '1 bottle', 'quantity_label_bn' => '১ শিশি', 'sort_order' => 3],
            ['variant_id' => 1, 'item_name_en' => 'Haritaki', 'item_name_bn' => 'হরিতকী', 'quantity_label_en' => '5 pieces', 'quantity_label_bn' => '৫টি', 'sort_order' => 4],
            ['variant_id' => 1, 'item_name_en' => 'Pure Camphor (Karpoor)', 'item_name_bn' => 'বিশুদ্ধ কর্পূর', 'quantity_label_en' => '25 gm', 'quantity_label_bn' => '২৫ গ্রাম', 'sort_order' => 5],
            ['variant_id' => 1, 'item_name_en' => 'Panchapradip Wicks', 'item_name_bn' => 'পঞ্চপ্রদীপ পলিতা', 'quantity_label_en' => '1 bundle', 'quantity_label_bn' => '১ বান্ডিল', 'sort_order' => 6],
            ['variant_id' => 1, 'item_name_en' => 'Natural Dhoop & Incense', 'item_name_bn' => 'সুগন্ধি ধূপকাঠি', 'quantity_label_en' => '1 box', 'quantity_label_bn' => '১ বাক্স', 'sort_order' => 7],
            ['variant_id' => 1, 'item_name_en' => 'White Sandalwood (Chandan)', 'item_name_bn' => 'শ্বেত চন্দন কাঠ ও পাথর', 'quantity_label_en' => '1 piece', 'quantity_label_bn' => '১ টুকরো', 'sort_order' => 8],
            ['variant_id' => 1, 'item_name_en' => 'Black Sesame Seeds (Til)', 'item_name_bn' => 'কালো তিল', 'quantity_label_en' => '50 gm', 'quantity_label_bn' => '৫০ গ্রাম', 'sort_order' => 9],
            ['variant_id' => 1, 'item_name_en' => 'Barley (Jau)', 'item_name_bn' => 'যব', 'quantity_label_en' => '50 gm', 'quantity_label_bn' => '৫০ গ্রাম', 'sort_order' => 10],
            ['variant_id' => 1, 'item_name_en' => 'Sacred Cowrie Shells (Kori)', 'item_name_bn' => 'হলুদ কড়ি', 'quantity_label_en' => '5 pieces', 'quantity_label_bn' => '৫টি', 'sort_order' => 11],
            ['variant_id' => 1, 'item_name_en' => 'Sacred Thread (Poita)', 'item_name_bn' => 'পৈতে', 'quantity_label_en' => '2 pairs', 'quantity_label_bn' => '২ জোড়া', 'sort_order' => 12],
            ['variant_id' => 1, 'item_name_en' => 'Whole Betel Nut (Supari)', 'item_name_bn' => 'গোটা সুপারি', 'quantity_label_en' => '9 pieces', 'quantity_label_bn' => '৯টি', 'sort_order' => 13],
            ['variant_id' => 1, 'item_name_en' => 'Madhuparka Clay Cup', 'item_name_bn' => 'মধুপর্ক মাটির বাটি', 'quantity_label_en' => '1 piece', 'quantity_label_bn' => '১টি', 'sort_order' => 14],
            ['variant_id' => 1, 'item_name_en' => 'Roli & Chandan Paste', 'item_name_bn' => 'রোলি ও চন্দন পেস্ট', 'quantity_label_en' => '1 pack', 'quantity_label_bn' => '১ প্যাকেট', 'sort_order' => 15],

            // Idol Laxmi Puja Kit items (Variant ID 2)
            ['variant_id' => 2, 'item_name_en' => 'Pure Cow Ghee', 'item_name_bn' => 'খাঁটি গাওয়া ঘি', 'quantity_label_en' => '250 gm jar', 'quantity_label_bn' => '২৫০ গ্রাম জার', 'sort_order' => 1],
            ['variant_id' => 2, 'item_name_en' => 'Maa Kali Vermilion (Sindur)', 'item_name_bn' => 'মা কালীর খাঁটি সিঁদুর', 'quantity_label_en' => '100 gm box', 'quantity_label_bn' => '১০০ গ্রাম বাক্স', 'sort_order' => 2],
            ['variant_id' => 2, 'item_name_en' => 'Goddess Saree & Chador', 'item_name_bn' => 'লক্ষ্মী দেবীর পাটবস্ত্র / শাড়ি', 'quantity_label_en' => '1 set', 'quantity_label_bn' => '১ সেট', 'sort_order' => 3],
            ['variant_id' => 2, 'item_name_en' => 'Homa Samagri & Wood', 'item_name_bn' => 'হোম সামগ্রী ও যজ্ঞকাষ্ঠ', 'quantity_label_en' => '1 kg box', 'quantity_label_bn' => '১ কেজি বাক্স', 'sort_order' => 4],
            ['variant_id' => 2, 'item_name_en' => 'Natural Alta', 'item_name_bn' => 'রক্তিম আলতা', 'quantity_label_en' => '2 bottles', 'quantity_label_bn' => '২ শিশি', 'sort_order' => 5],
        ];
        $db->table('puja_variant_items')->insertBatch($items);

        // -----------------------------------------------------------------
        // 8. SAMAGRI CATEGORIES & ADD-ON ITEMS ("Do You Need Anything?")
        // -----------------------------------------------------------------
        $db->table('samagri_categories')->emptyTable();
        $categories = [
            ['id' => 1, 'slug' => 'sacred-wood', 'name_en' => 'Sacred Wood & Havan', 'name_bn' => 'পবিত্র কাঠ ও হোম সামগ্রী', 'icon_url' => null, 'sort_order' => 1, 'is_active' => 1],
            ['id' => 2, 'slug' => 'dairy-ghee', 'name_en' => 'Pure Dairy & Ghee', 'name_bn' => 'খাঁটি ঘি ও দুগ্ধজাত সামগ্রী', 'icon_url' => null, 'sort_order' => 2, 'is_active' => 1],
            ['id' => 3, 'slug' => 'sweets-prasad', 'name_en' => 'Sweets & Puja Prasad', 'name_bn' => 'মিষ্টান্ন ও পূজার প্রসাদ', 'icon_url' => null, 'sort_order' => 3, 'is_active' => 1],
            ['id' => 4, 'slug' => 'vermilion-fragrance', 'name_en' => 'Sindur & Fragrance', 'name_bn' => 'সিঁদুর, ধূপ ও সুগন্ধি', 'icon_url' => null, 'sort_order' => 4, 'is_active' => 1],
        ];
        $db->table('samagri_categories')->insertBatch($categories);

        $db->table('samagri_items')->emptyTable();
        $samagri = [
            [
                'id'            => 1,
                'category_id'   => 1,
                'slug'          => 'bael-wood-for-puja',
                'name_en'       => 'Bael Wood for Puja',
                'name_bn'       => 'পূজার বেল কাঠ',
                'desc_en'       => 'Authentic dry bael tree wood cut for sacred homa',
                'desc_bn'       => 'হোমের জন্য বিশেষভাবে কাটা শুকনো বেল কাঠ',
                'unit_price'    => 120.00,
                'mrp'           => 150.00,
                'unit_label_en' => 'kg',
                'unit_label_bn' => 'কেজি',
                'qty_suffix_en' => 'kg',
                'qty_suffix_bn' => 'কেজি',
                'step_qty'      => 1,
                'default_qty'   => 1,
                'min_qty'       => 1,
                'max_qty'       => 20,
                'image_url'     => 'https://images.unsplash.com/photo-1520038410233-7141be7e6f97?w=300',
                'stock_qty'     => 500,
                'sort_order'    => 1,
                'is_featured'   => 1,
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'id'            => 2,
                'category_id'   => 3,
                'slug'          => 'narkel-naru',
                'name_en'       => 'Narkel Naru',
                'name_bn'       => 'নারকেল নাড়ু',
                'desc_en'       => 'Fresh homemade coconut jaggery sweets for prasad',
                'desc_bn'       => 'পূজার নৈবেদ্যর জন্য তৈরি সুস্বাদু নারকেল নাড়ু',
                'unit_price'    => 6.00,
                'mrp'           => 8.00,
                'unit_label_en' => 'piece',
                'unit_label_bn' => 'পিস',
                'qty_suffix_en' => 'piece',
                'qty_suffix_bn' => 'পিস',
                'step_qty'      => 5,
                'default_qty'   => 10,
                'min_qty'       => 5,
                'max_qty'       => 100,
                'image_url'     => 'https://images.unsplash.com/photo-1599785209707-a456fc1337bb?w=300',
                'stock_qty'     => 1000,
                'sort_order'    => 2,
                'is_featured'   => 1,
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'id'            => 3,
                'category_id'   => 2,
                'slug'          => 'pure-cow-ghee',
                'name_en'       => 'Pure Cow Ghee',
                'name_bn'       => 'খাঁটি গাওয়া ঘি',
                'desc_en'       => 'Aromatic pure cow ghee for sacred lamps and homa',
                'desc_bn'       => 'প্রদীপ ও যজ্ঞের জন্য তৈরি সুবাসিত গাওয়া ঘি',
                'unit_price'    => 400.00,
                'mrp'           => 450.00,
                'unit_label_en' => 'kg',
                'unit_label_bn' => 'কেজি',
                'qty_suffix_en' => 'kg',
                'qty_suffix_bn' => 'কেজি',
                'step_qty'      => 1,
                'default_qty'   => 1,
                'min_qty'       => 1,
                'max_qty'       => 10,
                'image_url'     => 'https://images.unsplash.com/photo-1628088062854-d1870b4553da?w=300',
                'stock_qty'     => 300,
                'sort_order'    => 3,
                'is_featured'   => 1,
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'id'            => 4,
                'category_id'   => 4,
                'slug'          => 'maa-kali-sindur',
                'name_en'       => 'Maa Kali Sindur',
                'name_bn'       => 'মা কালীর খাঁটি সিঁদুর',
                'desc_en'       => 'Auspicious blood-red traditional puja vermilion',
                'desc_bn'       => 'পবিত্র রক্তিম লাল খাঁটি পূজার সিঁদুর',
                'unit_price'    => 85.00,
                'mrp'           => 100.00,
                'unit_label_en' => 'pack',
                'unit_label_bn' => 'প্যাক',
                'qty_suffix_en' => 'pack',
                'qty_suffix_bn' => 'প্যাক',
                'step_qty'      => 1,
                'default_qty'   => 1,
                'min_qty'       => 1,
                'max_qty'       => 20,
                'image_url'     => 'https://images.unsplash.com/photo-1544717305-2782549b5136?w=300',
                'stock_qty'     => 450,
                'sort_order'    => 4,
                'is_featured'   => 1,
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
        ];
        $db->table('samagri_items')->insertBatch($samagri);

        // -----------------------------------------------------------------
        // 9. KRIYA KARMA PACKAGES
        // -----------------------------------------------------------------
        $db->table('kriya_karma_packages')->emptyTable();
        $packages = [
            [
                'id'           => 1,
                'slug'         => 'annaprason',
                'package_type' => 'annaprason',
                'title_en'     => 'Annaprason (First Rice Ceremony)',
                'title_bn'     => 'মুখেভাত / অন্নপ্রাশন সংস্কার',
                'desc_en'      => 'Complete Vedic baby rice feeding ceremony kit with silver bowl samagri, homa items, and purohit ritual checklist.',
                'desc_bn'      => 'শিশুর মুখেভাত অনুষ্ঠানের বৈদিক হোম, কাসা ও রূপার পাত্রের উপাচার এবং শাস্ত্রীয় সকল সামগ্রীর পূর্ণাঙ্গ প্যাকেজ।',
                'price'        => 2450.00,
                'mrp'          => 2899.00,
                'item_count'   => 45,
                'banner_url'   => 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=600',
                'sort_order'   => 1,
                'is_active'    => 1,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'id'           => 2,
                'slug'         => 'bibaha',
                'package_type' => 'marriage',
                'title_en'     => 'Bibaha (Bengali Wedding Kit)',
                'title_bn'     => 'শুভ বিবাহ সংস্কার সামগ্রী',
                'desc_en'      => 'Auspicious Bengali marriage ceremony pack: Boron dala items, Sindoor daan box, Gachh kouto, and Saptapadi samagri.',
                'desc_bn'      => 'বাঙালি বিয়ের বরণ ডালা, গাছ কৌটো, সাতপাক ও সিঁদুরদানের পরম পবিত্র সকল উপাচারের রাজকীয় সম্ভার।',
                'price'        => 6800.00,
                'mrp'          => 7999.00,
                'item_count'   => 85,
                'banner_url'   => 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=600',
                'sort_order'   => 2,
                'is_active'    => 1,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'id'           => 3,
                'slug'         => 'shradhyanusthan',
                'package_type' => 'shradhyanusthan',
                'title_en'     => 'Shradhyanusthan (Ancestral Rites)',
                'title_bn'     => 'শ্রাদ্ধানুষ্ঠান ও পিণ্ডদান সামগ্রী',
                'desc_en'      => 'Vedic shraddha rituals: Til, kusha grass, pinda items, raw earthen pots, and ancestral donation samagri.',
                'desc_bn'      => 'শাস্ত্রসম্মত পারলৌকিক ক্রিয়া, পিণ্ডদান ও শান্তিহোমের জন্য খাঁটি তিল, কুশ, ঘৃত ও দানসামগ্রী।',
                'price'        => 3200.00,
                'mrp'          => 3750.00,
                'item_count'   => 52,
                'banner_url'   => 'https://images.unsplash.com/photo-1507676184212-d03ab07a01bf?w=600',
                'sort_order'   => 3,
                'is_active'    => 1,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'id'           => 4,
                'slug'         => 'poita',
                'package_type' => 'poita',
                'title_en'     => 'Poita (Upanayan Ceremony)',
                'title_bn'     => 'পৈতে / উপনয়ন সংস্কার',
                'desc_en'      => 'Sacred sacred thread investiture kit: Mrigacharma, palash danda, mekhala, and gayatri homa essentials.',
                'desc_bn'      => 'উপনয়ন সংস্কারের জন্য পৈতে, পলাশ দণ্ড, মেখলা, কুশাসন ও গায়ত্রী যজ্ঞের সামগ্রী।',
                'price'        => 2850.00,
                'mrp'          => 3300.00,
                'item_count'   => 48,
                'banner_url'   => 'https://images.unsplash.com/photo-1544717305-2782549b5136?w=600',
                'sort_order'   => 4,
                'is_active'    => 1,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
        ];
        $db->table('kriya_karma_packages')->insertBatch($packages);

        // -----------------------------------------------------------------
        // 10. PANJIKA (Today & Current Week)
        // -----------------------------------------------------------------
        $db->table('panjika_entries')->emptyTable();
        $today = date('Y-m-d');
        $panjika = [
            [
                'entry_date'          => $today,
                'bengali_year'        => 1433,
                'bengali_month_en'    => 'Agrahayan',
                'bengali_month_bn'    => 'অগ্রহায়ণ',
                'bengali_day'         => 8,
                'tithi_en'            => 'Shukla Paksha Dashami',
                'tithi_bn'            => 'শুক্লপক্ষ দশমী',
                'tithi_end_time'      => '11:42 PM',
                'nakshatra_en'        => 'Rohini Nakshatra',
                'nakshatra_bn'        => 'রোহিণী নক্ষত্র',
                'nakshatra_end_time'  => '04:15 PM',
                'yoga_en'             => 'Harshana Yoga',
                'yoga_bn'             => 'হর্ষণ যোগ',
                'karana_en'           => 'Gara Karana',
                'karana_bn'           => 'গর করণ',
                'sunrise_time'        => '05:52 AM',
                'sunset_time'         => '04:58 PM',
                'rahu_kalam_start'    => '01:30 PM',
                'rahu_kalam_end'      => '02:54 PM',
                'amrita_yoga_periods' => json_encode(['06:40 AM - 08:50 AM', '11:15 AM - 01:20 PM']),
                'puja_muhurat_en'     => '06:15 AM to 08:30 AM & 05:20 PM to 07:15 PM',
                'puja_muhurat_bn'     => 'সকাল ০৬:১৫ হইতে ০৮:৩০ এবং সন্ধ্যা ০৫:২০ হইতে ০৭:১৫',
                'created_at'          => date('Y-m-d H:i:s'),
                'updated_at'          => date('Y-m-d H:i:s'),
            ],
        ];
        $db->table('panjika_entries')->insertBatch($panjika);

        // -----------------------------------------------------------------
        // 11. HOROSCOPE (12 Rashis in EN & BN)
        // -----------------------------------------------------------------
        $db->table('horoscope_entries')->emptyTable();
        $rashis = [
            ['mesh', 'Aries (Mesh)', 'মেষ রাশি', 'Auspicious day for family prayers. Business ventures prosper.', 'পারিবারিক পূজার্চনার জন্য দিনটি শুভ। ব্যবসায় সাফল্য লাভ হবে।', 9, 'Crimson Red', 'গাঢ় লাল'],
            ['brishabh', 'Taurus (Brishabh)', 'বৃষ রাশি', 'Peace of mind prevails. Financial gains indicated.', 'মানসিক শান্তি বজায় থাকবে। আর্থিক ক্ষেত্রে অগ্রগতির যোগ।', 6, 'White', 'সাদা'],
            ['mithun', 'Gemini (Mithun)', 'মিথুন রাশি', 'Communication brings prosperity. Good news from relatives.', 'যোগাযোগে সুফল পাবেন। গুরুজনের আশীর্বাদে বাধা কাটবে।', 5, 'Green', 'সবুজ'],
            ['karkat', 'Cancer (Karkat)', 'কর্কট রাশি', 'Spiritual inclination increases. Favorable for home puja.', 'আধ্যাত্মিক কাজে আগ্রহ বৃদ্ধি পাবে। গৃহে পূজার্চনার জন্য উত্তম দিন।', 2, 'Silver', 'রূপালী'],
            ['singha', 'Leo (Singha)', 'সিংহ রাশি', 'High energy and leadership. Success in spiritual rituals.', 'উৎসাহ ও নেতৃত্বের যোগ। মা ভগবতীর কৃপায় বাধা দূর হবে।', 1, 'Golden Orange', 'সোনালী কমলা'],
            ['kanya', 'Virgo (Kanya)', 'কন্যা রাশি', 'Careful planning leads to success. Good health.', 'সুপরিকল্পিত কাজে সাফল্য মিলবে। স্বাস্থ্য ভালো থাকবে।', 5, 'Emerald Green', 'পান্না সবুজ'],
            ['tula', 'Libra (Tula)', 'তুলা রাশি', 'Harmony in relationships. Goddess Lakshmi brings grace.', 'পারিবারিক শান্তি ও সৌহার্দ্য বৃদ্ধি পাবে। মা লক্ষ্মীর কৃপা লাভ।', 7, 'Pastel Rose', 'গোলাপী'],
            ['brischik', 'Scorpio (Brischik)', 'বৃশ্চিক রাশি', 'Overcome challenges with determination and prayer.', 'ইচ্ছাশক্তি ও প্রার্থনায় জটিলতা দূর হবে। আর্থিক লাভ।', 9, 'Deep Crimson', 'রক্তিম লাল'],
            ['dhanu', 'Sagittarius (Dhanu)', 'ধনু রাশি', 'Wisdom and higher learning favored. Sacred journey blessed.', 'জ্ঞানচর্চা ও তীর্থদর্শনের জন্য শুভ সময়। পরম শান্তি লাভ।', 3, 'Yellow', 'হলুদ'],
            ['makar', 'Capricorn (Makar)', 'মকর রাশি', 'Steady progress in work. Patience brings divine blessings.', 'কর্মক্ষেত্রে ধারাবাহিক সাফল্য। ধৈর্য্য বজায় রাখলে শুভ ফল।', 8, 'Royal Blue', 'নীল'],
            ['kumbha', 'Aquarius (Kumbha)', 'কুম্ভ রাশি', 'Helpful encounters. Charitable deeds bring fulfillment.', 'সজ্জন সান্নিধ্যে আনন্দ। দানকার্যে আত্মতৃপ্তি মিলবে।', 4, 'Cyan Blue', 'আকাশি'],
            ['meen', 'Pisces (Meen)', 'মীন রাশি', 'Deep spiritual connection. All obstacles melt away.', 'গভীর আধ্যাত্মিক সংযোগ। ঈশ্বর প্রার্থনায় সকল বাধা দূর হবে।', 3, 'Golden Yellow', 'সোনালী হলুদ'],
        ];

        $horoscopeRows = [];
        foreach ($rashis as $r) {
            $horoscopeRows[] = [
                'entry_date'            => $today,
                'rashi_slug'            => $r[0],
                'rashi_name_en'         => $r[1],
                'rashi_name_bn'         => $r[2],
                'symbol_icon_url'       => "https://karma.local/icons/rashi/{$r[0]}.png",
                'general_prediction_en' => $r[3],
                'general_prediction_bn' => $r[4],
                'career_en'             => 'Favorable conditions with new opportunities.',
                'career_bn'             => 'নতুন সুযোগ ও কাজের অনুকূল পরিবেশ।',
                'health_en'             => 'Good health and vitality.',
                'health_bn'             => 'সুস্বাস্থ্য ও কর্মচাঞ্চল্য বজায় থাকবে।',
                'lucky_number'          => $r[5],
                'lucky_color_en'        => $r[6],
                'lucky_color_bn'        => $r[7],
                'created_at'            => date('Y-m-d H:i:s'),
                'updated_at'            => date('Y-m-d H:i:s'),
            ];
        }
        $db->table('horoscope_entries')->insertBatch($horoscopeRows);

        // -----------------------------------------------------------------
        // 12. BENGALI CALENDAR EVENTS (Festivals)
        // -----------------------------------------------------------------
        $db->table('bengali_calendar_events')->emptyTable();
        $calendar = [
            ['event_date' => '2026-10-18', 'bengali_date_str_en' => '2nd Kartik, 1433', 'bengali_date_str_bn' => '২রা কার্তিক, ১৪৩৩', 'title_en' => 'Maha Shashthi (Durga Puja)', 'title_bn' => 'মহাষষ্ঠী (দুর্গোৎসব আরম্ভ)', 'event_type' => 'major_puja', 'puja_id' => 3, 'is_major' => 1],
            ['event_date' => '2026-10-22', 'bengali_date_str_en' => '6th Kartik, 1433', 'bengali_date_str_bn' => '৬ই কার্তিক, ১৪৩৩', 'title_en' => 'Bijoya Dashami', 'title_bn' => 'শুভ বিজয়া দশমী', 'event_type' => 'major_puja', 'puja_id' => 3, 'is_major' => 1],
            ['event_date' => '2026-10-26', 'bengali_date_str_en' => '10th Kartik, 1433', 'bengali_date_str_bn' => '১০ই কার্তিক, ১৪৩৩', 'title_en' => 'Kojagari Laxmi Puja', 'title_bn' => 'শ্রীশ্রী কোজাগরী লক্ষ্মী পূজা', 'event_type' => 'major_puja', 'puja_id' => 2, 'is_major' => 1],
            ['event_date' => '2026-11-09', 'bengali_date_str_en' => '24th Kartik, 1433', 'bengali_date_str_bn' => '২৪শে কার্তিক, ১৪৩৩', 'title_en' => 'Deepavali & Kali Puja', 'title_bn' => 'দীপাবলি ও শ্রীশ্রী শ্যামা পূজা', 'event_type' => 'major_puja', 'puja_id' => 4, 'is_major' => 1],
            ['event_date' => '2026-11-17', 'bengali_date_str_en' => '1st Agrahayan, 1433', 'bengali_date_str_bn' => '১লা অগ্রহায়ণ, ১৪৩৩', 'title_en' => 'Kartik Puja', 'title_bn' => 'শ্রীশ্রী কার্তিক পূজা', 'event_type' => 'major_puja', 'puja_id' => 6, 'is_major' => 1],
        ];
        $db->table('bengali_calendar_events')->insertBatch($calendar);

        // -----------------------------------------------------------------
        // 13. COUPONS
        // -----------------------------------------------------------------
        $db->table('coupons')->emptyTable();
        $coupons = [
            [
                'code'                 => 'PUJA100',
                'discount_type'        => 'fixed',
                'discount_value'       => 100.00,
                'min_order_amount'     => 799.00,
                'max_discount_amount'  => 100.00,
                'usage_limit_total'    => 500,
                'usage_limit_per_user' => 1,
                'used_count'           => 12,
                'starts_at'            => date('Y-m-d H:i:s', strtotime('-1 month')),
                'expires_at'           => date('Y-m-d H:i:s', strtotime('+6 months')),
                'is_active'            => 1,
                'created_at'           => date('Y-m-d H:i:s'),
                'updated_at'           => date('Y-m-d H:i:s'),
            ],
            [
                'code'                 => 'KARMA50',
                'discount_type'        => 'fixed',
                'discount_value'       => 50.00,
                'min_order_amount'     => 499.00,
                'max_discount_amount'  => 50.00,
                'usage_limit_total'    => 1000,
                'usage_limit_per_user' => 2,
                'used_count'           => 45,
                'starts_at'            => date('Y-m-d H:i:s', strtotime('-1 month')),
                'expires_at'           => date('Y-m-d H:i:s', strtotime('+6 months')),
                'is_active'            => 1,
                'created_at'           => date('Y-m-d H:i:s'),
                'updated_at'           => date('Y-m-d H:i:s'),
            ],
        ];
        $db->table('coupons')->insertBatch($coupons);

        echo "Karma Master Seeder executed successfully!\n";
    }
}
