-- =====================================================================
-- Karma (কর্ম) — Dashakarma Puja Kit & Samagri E-Commerce Platform
-- MySQL 8.0+ Database DDL Specification
-- Character Set: utf8mb4 | Collation: utf8mb4_unicode_ci (Full Bengali Support)
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- -------------------------------------------------------------
-- 1. ADMINS (Web Admin Panel RBAC)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `admin_activity_logs`;
DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('super_admin', 'catalog_manager', 'order_operator', 'purohit_coordinator') NOT NULL DEFAULT 'order_operator',
  `avatar_url` VARCHAR(500) NULL,
  `phone` VARCHAR(20) NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `last_login_at` DATETIME(3) NULL,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  `updated_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
  `deleted_at` DATETIME(3) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_admins_email` (`email`),
  KEY `idx_admins_role_active` (`role`, `is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 2. ADMIN_ACTIVITY_LOGS (Audit Trail)
-- -------------------------------------------------------------
CREATE TABLE `admin_activity_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `admin_id` BIGINT UNSIGNED NOT NULL,
  `action` VARCHAR(100) NOT NULL,
  `module` VARCHAR(50) NOT NULL,
  `entity_id` BIGINT UNSIGNED NULL,
  `details` JSON NULL,
  `ip_address` VARCHAR(45) NULL,
  `user_agent` VARCHAR(255) NULL,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  PRIMARY KEY (`id`),
  KEY `idx_admin_logs_admin` (`admin_id`),
  KEY `idx_admin_logs_module_action` (`module`, `action`),
  CONSTRAINT `fk_admin_logs_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 3. USERS (Mobile App Customers)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `user_addresses`;
DROP TABLE IF EXISTS `user_otps`;
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `phone` VARCHAR(20) NOT NULL,
  `name` VARCHAR(100) NULL,
  `email` VARCHAR(150) NULL,
  `preferred_lang` ENUM('en', 'bn') NOT NULL DEFAULT 'bn',
  `referral_code` VARCHAR(20) NULL,
  `referred_by_id` BIGINT UNSIGNED NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `last_login_at` DATETIME(3) NULL,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  `updated_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
  `deleted_at` DATETIME(3) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_users_phone` (`phone`),
  UNIQUE KEY `uk_users_referral_code` (`referral_code`),
  KEY `idx_users_referred_by` (`referred_by_id`),
  CONSTRAINT `fk_users_referred_by` FOREIGN KEY (`referred_by_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 4. USER_OTPS (Phone Verification & Token Vault)
-- -------------------------------------------------------------
CREATE TABLE `user_otps` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `phone` VARCHAR(20) NOT NULL,
  `otp_hash` VARCHAR(255) NOT NULL,
  `attempt_count` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `expires_at` DATETIME(3) NOT NULL,
  `verified_at` DATETIME(3) NULL,
  `ip_address` VARCHAR(45) NULL,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  PRIMARY KEY (`id`),
  KEY `idx_user_otps_phone_expires` (`phone`, `expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 5. USER_ADDRESSES (Customer Delivery Addresses)
-- -------------------------------------------------------------
CREATE TABLE `user_addresses` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `contact_name` VARCHAR(100) NOT NULL,
  `contact_phone` VARCHAR(20) NOT NULL,
  `address_line` TEXT NOT NULL,
  `landmark` VARCHAR(150) NULL,
  `city` VARCHAR(100) NOT NULL DEFAULT 'Kolkata',
  `state` VARCHAR(100) NOT NULL DEFAULT 'West Bengal',
  `pincode` VARCHAR(10) NOT NULL,
  `is_default` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  `updated_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
  `deleted_at` DATETIME(3) NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user_addresses_user` (`user_id`),
  KEY `idx_user_addresses_pincode` (`pincode`),
  CONSTRAINT `fk_user_addresses_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 6. PINCODES (Serviceability & Delivery Rules)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `pincodes`;
CREATE TABLE `pincodes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `pincode` VARCHAR(10) NOT NULL,
  `area_name_en` VARCHAR(100) NOT NULL,
  `area_name_bn` VARCHAR(100) NOT NULL,
  `city` VARCHAR(100) NOT NULL DEFAULT 'Kolkata',
  `delivery_charge` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `min_order_free_delivery` DECIMAL(10,2) NOT NULL DEFAULT 999.00,
  `estimated_days_min` TINYINT UNSIGNED NOT NULL DEFAULT 2,
  `estimated_days_max` TINYINT UNSIGNED NOT NULL DEFAULT 3,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  `updated_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_pincodes_pincode` (`pincode`),
  KEY `idx_pincodes_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 7. PUJAS (Master Puja Catalog - Fully Bilingual)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `puja_variant_items`;
DROP TABLE IF EXISTS `puja_variants`;
DROP TABLE IF EXISTS `pujas`;
CREATE TABLE `pujas` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(100) NOT NULL,
  `name_en` VARCHAR(150) NOT NULL,
  `name_bn` VARCHAR(150) NOT NULL,
  `short_desc_en` VARCHAR(255) NULL,
  `short_desc_bn` VARCHAR(255) NULL,
  `full_desc_en` TEXT NULL,
  `full_desc_bn` TEXT NULL,
  `icon_url` VARCHAR(500) NOT NULL,
  `banner_url` VARCHAR(500) NULL,
  `pdf_list_url` VARCHAR(500) NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  `updated_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
  `deleted_at` DATETIME(3) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_pujas_slug` (`slug`),
  KEY `idx_pujas_active_sort` (`is_active`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 8. PUJA_VARIANTS (Kit Tiers: Homely, Idol, Custom)
-- -------------------------------------------------------------
CREATE TABLE `puja_variants` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `puja_id` BIGINT UNSIGNED NOT NULL,
  `slug` VARCHAR(120) NOT NULL,
  `tier_code` VARCHAR(50) NOT NULL DEFAULT 'homely',
  `tier_name_en` VARCHAR(100) NOT NULL,
  `tier_name_bn` VARCHAR(100) NOT NULL,
  `subtitle_en` VARCHAR(255) NULL,
  `subtitle_bn` VARCHAR(255) NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `mrp` DECIMAL(10,2) NULL,
  `stock_qty` INT NOT NULL DEFAULT 100,
  `item_count` INT NOT NULL DEFAULT 28,
  `box_image_url` VARCHAR(500) NOT NULL,
  `gallery_urls` JSON NULL,
  `rating_avg` DECIMAL(3,2) NOT NULL DEFAULT 5.00,
  `review_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  `updated_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
  `deleted_at` DATETIME(3) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_puja_variants_slug` (`slug`),
  KEY `idx_puja_variants_puja` (`puja_id`, `is_active`, `sort_order`),
  CONSTRAINT `fk_puja_variants_puja` FOREIGN KEY (`puja_id`) REFERENCES `pujas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 9. PUJA_VARIANT_ITEMS (Itemized Contents Inside the Kit)
-- -------------------------------------------------------------
CREATE TABLE `puja_variant_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `variant_id` BIGINT UNSIGNED NOT NULL,
  `item_id` BIGINT UNSIGNED NULL,
  `item_name_en` VARCHAR(150) NOT NULL,
  `item_name_bn` VARCHAR(150) NOT NULL,
  `quantity_label_en` VARCHAR(80) NOT NULL,
  `quantity_label_bn` VARCHAR(80) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  `updated_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
  PRIMARY KEY (`id`),
  KEY `idx_variant_items_variant` (`variant_id`, `sort_order`),
  KEY `idx_variant_items_item` (`item_id`),
  CONSTRAINT `fk_variant_items_variant` FOREIGN KEY (`variant_id`) REFERENCES `puja_variants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 9B. PUJA_ADDON_ITEMS (Suggested Add-on Items per Particular Puja)
-- -------------------------------------------------------------
CREATE TABLE `puja_addon_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `puja_id` BIGINT UNSIGNED NOT NULL,
  `item_id` BIGINT UNSIGNED NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_puja_addon` (`puja_id`, `item_id`),
  KEY `idx_puja_addon_puja` (`puja_id`, `sort_order`),
  CONSTRAINT `fk_puja_addon_puja` FOREIGN KEY (`puja_id`) REFERENCES `pujas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 10. SAMAGRI_CATEGORIES (Add-on Categories)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `samagri_items`;
DROP TABLE IF EXISTS `samagri_categories`;
CREATE TABLE `samagri_categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(100) NOT NULL,
  `name_en` VARCHAR(100) NOT NULL,
  `name_bn` VARCHAR(100) NOT NULL,
  `icon_url` VARCHAR(500) NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  `updated_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_samagri_cat_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 11. SAMAGRI_ITEMS (Add-on Products "Do You Need Anything?")
-- -------------------------------------------------------------
CREATE TABLE `samagri_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` BIGINT UNSIGNED NULL,
  `slug` VARCHAR(120) NOT NULL,
  `name_en` VARCHAR(150) NOT NULL,
  `name_bn` VARCHAR(150) NOT NULL,
  `desc_en` VARCHAR(255) NULL,
  `desc_bn` VARCHAR(255) NULL,
  `unit_price` DECIMAL(10,2) NOT NULL,
  `mrp` DECIMAL(10,2) NULL,
  `unit_label_en` VARCHAR(50) NOT NULL DEFAULT 'kg',
  `unit_label_bn` VARCHAR(50) NOT NULL DEFAULT 'কেজি',
  `qty_suffix_en` VARCHAR(30) NOT NULL DEFAULT 'kg',
  `qty_suffix_bn` VARCHAR(30) NOT NULL DEFAULT 'কেজি',
  `step_qty` INT NOT NULL DEFAULT 1,
  `default_qty` INT NOT NULL DEFAULT 1,
  `min_qty` INT NOT NULL DEFAULT 1,
  `max_qty` INT NOT NULL DEFAULT 50,
  `image_url` VARCHAR(500) NOT NULL,
  `stock_qty` INT NOT NULL DEFAULT 500,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 1,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  `updated_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
  `deleted_at` DATETIME(3) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_samagri_items_slug` (`slug`),
  KEY `idx_samagri_category` (`category_id`),
  KEY `idx_samagri_active_sort` (`is_active`, `sort_order`),
  CONSTRAINT `fk_samagri_category` FOREIGN KEY (`category_id`) REFERENCES `samagri_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 12. KRIYA_KARMA_PACKAGES (Vedic Ceremony Packages)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `kriya_karma_items`;
DROP TABLE IF EXISTS `kriya_karma_packages`;
CREATE TABLE `kriya_karma_packages` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(120) NOT NULL,
  `package_type` ENUM('annaprason', 'marriage', 'shradhyanusthan', 'poita', 'other') NOT NULL DEFAULT 'other',
  `title_en` VARCHAR(150) NOT NULL,
  `title_bn` VARCHAR(150) NOT NULL,
  `desc_en` TEXT NULL,
  `desc_bn` TEXT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `mrp` DECIMAL(10,2) NULL,
  `item_count` INT NOT NULL DEFAULT 45,
  `banner_url` VARCHAR(500) NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  `updated_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
  `deleted_at` DATETIME(3) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_kriya_karma_slug` (`slug`),
  KEY `idx_kriya_karma_active_sort` (`is_active`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 13. KRIYA_KARMA_ITEMS (Itemized Contents of Packages)
-- -------------------------------------------------------------
CREATE TABLE `kriya_karma_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `package_id` BIGINT UNSIGNED NOT NULL,
  `item_name_en` VARCHAR(150) NOT NULL,
  `item_name_bn` VARCHAR(150) NOT NULL,
  `quantity_label_en` VARCHAR(80) NOT NULL,
  `quantity_label_bn` VARCHAR(80) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  `updated_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
  PRIMARY KEY (`id`),
  KEY `idx_kriya_items_package` (`package_id`, `sort_order`),
  CONSTRAINT `fk_kriya_items_package` FOREIGN KEY (`package_id`) REFERENCES `kriya_karma_packages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 14. CUSTOM_LISTS (Handwritten / PDF Custom Puja Lists)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `custom_list_quote_items`;
DROP TABLE IF EXISTS `custom_list_attachments`;
DROP TABLE IF EXISTS `custom_lists`;
CREATE TABLE `custom_lists` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NULL,
  `customer_name` VARCHAR(100) NOT NULL,
  `customer_phone` VARCHAR(20) NOT NULL,
  `delivery_pincode` VARCHAR(10) NOT NULL,
  `purpose` VARCHAR(150) NULL,
  `preferred_delivery_date` DATE NULL,
  `customer_notes` TEXT NULL,
  `status` ENUM('submitted', 'reviewing', 'quoted', 'approved', 'rejected', 'converted_to_order') NOT NULL DEFAULT 'submitted',
  `admin_notes` TEXT NULL,
  `quote_subtotal` DECIMAL(10,2) NULL,
  `quote_delivery_fee` DECIMAL(10,2) NULL DEFAULT 0.00,
  `quote_total` DECIMAL(10,2) NULL,
  `quote_expires_at` DATETIME(3) NULL,
  `reviewed_by_admin_id` BIGINT UNSIGNED NULL,
  `reviewed_at` DATETIME(3) NULL,
  `contacted_at` DATETIME(3) NULL,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  `updated_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
  `deleted_at` DATETIME(3) NULL,
  PRIMARY KEY (`id`),
  KEY `idx_custom_lists_user` (`user_id`),
  KEY `idx_custom_lists_phone` (`customer_phone`),
  KEY `idx_custom_lists_status` (`status`),
  KEY `idx_custom_lists_reviewed_by` (`reviewed_by_admin_id`),
  CONSTRAINT `fk_custom_lists_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_custom_lists_admin` FOREIGN KEY (`reviewed_by_admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 15. CUSTOM_LIST_ATTACHMENTS (Uploaded Images & PDFs)
-- -------------------------------------------------------------
CREATE TABLE `custom_list_attachments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `custom_list_id` BIGINT UNSIGNED NOT NULL,
  `file_url` VARCHAR(500) NOT NULL,
  `file_path` VARCHAR(500) NOT NULL,
  `original_filename` VARCHAR(255) NOT NULL,
  `file_mime_type` VARCHAR(100) NOT NULL,
  `file_size_bytes` BIGINT UNSIGNED NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  PRIMARY KEY (`id`),
  KEY `idx_custom_attachments_list` (`custom_list_id`),
  CONSTRAINT `fk_custom_attachments_list` FOREIGN KEY (`custom_list_id`) REFERENCES `custom_lists` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 16. CUSTOM_LIST_QUOTE_ITEMS (Itemized Quotation Lines)
-- -------------------------------------------------------------
CREATE TABLE `custom_list_quote_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `custom_list_id` BIGINT UNSIGNED NOT NULL,
  `item_name_en` VARCHAR(150) NOT NULL,
  `item_name_bn` VARCHAR(150) NOT NULL,
  `quantity` DECIMAL(10,2) NOT NULL DEFAULT 1.00,
  `unit_label_en` VARCHAR(50) NOT NULL DEFAULT 'pack',
  `unit_label_bn` VARCHAR(50) NOT NULL DEFAULT 'প্যাক',
  `availability_status` ENUM('available', 'out_of_stock', 'substitute') NOT NULL DEFAULT 'available',
  `unit_price` DECIMAL(10,2) NOT NULL,
  `total_price` DECIMAL(10,2) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  PRIMARY KEY (`id`),
  KEY `idx_quote_items_list` (`custom_list_id`),
  CONSTRAINT `fk_quote_items_list` FOREIGN KEY (`custom_list_id`) REFERENCES `custom_lists` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 17. COUPONS (Discounts & Referral Codes)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `coupons`;
CREATE TABLE `coupons` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(50) NOT NULL,
  `discount_type` ENUM('fixed', 'percentage') NOT NULL DEFAULT 'fixed',
  `discount_value` DECIMAL(10,2) NOT NULL,
  `min_order_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `max_discount_amount` DECIMAL(10,2) NULL,
  `usage_limit_total` INT UNSIGNED NULL,
  `usage_limit_per_user` INT UNSIGNED NOT NULL DEFAULT 1,
  `used_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `starts_at` DATETIME(3) NULL,
  `expires_at` DATETIME(3) NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  `updated_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_coupons_code` (`code`),
  KEY `idx_coupons_active_dates` (`is_active`, `starts_at`, `expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 17B. REFERRAL_CODES (Purohit / Affiliate Codes & Customer Discounts)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `referral_codes`;
CREATE TABLE `referral_codes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(20) NOT NULL,
  `owner_name` VARCHAR(100) NOT NULL,
  `owner_phone` VARCHAR(20) NULL,
  `owner_email` VARCHAR(120) NULL,
  `owner_address` VARCHAR(255) NULL,
  `owner_type` ENUM('purohit', 'partner', 'promo') NOT NULL DEFAULT 'purohit',
  `upi_or_bank` VARCHAR(150) NULL,
  `bank_account_holder` VARCHAR(120) NULL,
  `bank_name` VARCHAR(120) NULL,
  `bank_account_number` VARCHAR(50) NULL,
  `bank_ifsc` VARCHAR(20) NULL,
  `discount_type` ENUM('fixed', 'percentage') NOT NULL DEFAULT 'percentage',
  `discount_value` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `min_order_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `max_discount_amount` DECIMAL(10,2) NULL,
  `commission_percent` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  `used_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `total_sales_generated` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `total_commission_earned` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `total_commission_paid` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  `updated_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_referral_codes_code` (`code`),
  KEY `idx_referral_codes_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 17C. PUROHIT_PAYOUTS (Brahman Commission Settlement History)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `purohit_payouts`;
CREATE TABLE `purohit_payouts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `referral_code_id` BIGINT UNSIGNED NOT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `payout_mode` ENUM('bank_transfer', 'upi', 'razorpay_payout', 'cash') NOT NULL DEFAULT 'bank_transfer',
  `reference_no` VARCHAR(120) NULL,
  `bank_snapshot` VARCHAR(255) NULL,
  `notes` VARCHAR(255) NULL,
  `paid_by_admin_id` BIGINT UNSIGNED NULL,
  `paid_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  PRIMARY KEY (`id`),
  KEY `idx_purohit_payouts_ref` (`referral_code_id`),
  CONSTRAINT `fk_purohit_payouts_ref` FOREIGN KEY (`referral_code_id`) REFERENCES `referral_codes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 18. ORDERS (Master Customer Orders)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `order_status_history`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_number` VARCHAR(32) NOT NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `custom_list_id` BIGINT UNSIGNED NULL,
  `customer_name` VARCHAR(100) NOT NULL,
  `customer_phone` VARCHAR(20) NOT NULL,
  `delivery_address` TEXT NOT NULL,
  `delivery_landmark` VARCHAR(150) NULL,
  `delivery_city` VARCHAR(100) NOT NULL DEFAULT 'Kolkata',
  `delivery_pincode` VARCHAR(10) NOT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL,
  `delivery_fee` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `discount_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `grand_total` DECIMAL(10,2) NOT NULL,
  `coupon_id` BIGINT UNSIGNED NULL,
  `referral_code` VARCHAR(50) NULL,
  `referral_code_id` BIGINT UNSIGNED NULL,
  `referral_commission_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `payment_method` ENUM('razorpay', 'phonepe', 'upi_qr', 'cod') NOT NULL DEFAULT 'razorpay',
  `payment_status` ENUM('pending', 'authorized', 'paid', 'failed', 'refunded') NOT NULL DEFAULT 'pending',
  `gateway_order_id` VARCHAR(100) NULL,
  `gateway_payment_id` VARCHAR(100) NULL,
  `paid_at` DATETIME(3) NULL,
  `order_status` ENUM('pending', 'confirmed', 'packing_samagri', 'out_for_delivery', 'delivered', 'cancelled') NOT NULL DEFAULT 'pending',
  `estimated_delivery_at` DATETIME(3) NULL,
  `delivered_at` DATETIME(3) NULL,
  `cancelled_at` DATETIME(3) NULL,
  `cancellation_reason` VARCHAR(255) NULL,
  `customer_notes` TEXT NULL,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  `updated_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
  `deleted_at` DATETIME(3) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_orders_number` (`order_number`),
  KEY `idx_orders_user` (`user_id`),
  KEY `idx_orders_phone` (`customer_phone`),
  KEY `idx_orders_status` (`order_status`),
  KEY `idx_orders_created` (`created_at`),
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_orders_custom_list` FOREIGN KEY (`custom_list_id`) REFERENCES `custom_lists` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_orders_coupon` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 19. ORDER_ITEMS (Cart Lines)
-- -------------------------------------------------------------
CREATE TABLE `order_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `item_type` ENUM('puja_kit_variant', 'kriya_karma_package', 'addon_samagri', 'custom_list_quote') NOT NULL,
  `reference_id` BIGINT UNSIGNED NULL,
  `item_name_en` VARCHAR(150) NOT NULL,
  `item_name_bn` VARCHAR(150) NOT NULL,
  `unit_price` DECIMAL(10,2) NOT NULL,
  `quantity` DECIMAL(10,2) NOT NULL DEFAULT 1.00,
  `unit_label_en` VARCHAR(50) NOT NULL DEFAULT 'pack',
  `unit_label_bn` VARCHAR(50) NOT NULL DEFAULT 'প্যাক',
  `subtotal_price` DECIMAL(10,2) NOT NULL,
  `snapshot_data` JSON NULL,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  PRIMARY KEY (`id`),
  KEY `idx_order_items_order` (`order_id`),
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 20. ORDER_STATUS_HISTORY (Lifecycle Audit)
-- -------------------------------------------------------------
CREATE TABLE `order_status_history` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `from_status` VARCHAR(50) NULL,
  `to_status` VARCHAR(50) NOT NULL,
  `remarks` VARCHAR(255) NULL,
  `changed_by_admin_id` BIGINT UNSIGNED NULL,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  PRIMARY KEY (`id`),
  KEY `idx_status_history_order` (`order_id`),
  CONSTRAINT `fk_status_history_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_status_history_admin` FOREIGN KEY (`changed_by_admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 21. PANJIKA_ENTRIES (Daily Bengali Panjika)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `panjika_entries`;
CREATE TABLE `panjika_entries` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `entry_date` DATE NOT NULL,
  `bengali_year` INT NOT NULL DEFAULT 1433,
  `bengali_month_en` VARCHAR(50) NOT NULL,
  `bengali_month_bn` VARCHAR(50) NOT NULL,
  `bengali_day` INT NOT NULL,
  `tithi_en` VARCHAR(100) NOT NULL,
  `tithi_bn` VARCHAR(100) NOT NULL,
  `tithi_end_time` VARCHAR(50) NULL,
  `nakshatra_en` VARCHAR(100) NOT NULL,
  `nakshatra_bn` VARCHAR(100) NOT NULL,
  `nakshatra_end_time` VARCHAR(50) NULL,
  `yoga_en` VARCHAR(100) NULL,
  `yoga_bn` VARCHAR(100) NULL,
  `karana_en` VARCHAR(100) NULL,
  `karana_bn` VARCHAR(100) NULL,
  `sunrise_time` VARCHAR(20) NOT NULL DEFAULT '05:45 AM',
  `sunset_time` VARCHAR(20) NOT NULL DEFAULT '05:15 PM',
  `rahu_kalam_start` VARCHAR(20) NULL,
  `rahu_kalam_end` VARCHAR(20) NULL,
  `amrita_yoga_periods` JSON NULL,
  `puja_muhurat_en` VARCHAR(255) NULL,
  `puja_muhurat_bn` VARCHAR(255) NULL,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  `updated_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_panjika_date` (`entry_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 22. HOROSCOPE_ENTRIES (Daily Rashifal for 12 Rashis)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `horoscope_entries`;
CREATE TABLE `horoscope_entries` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `entry_date` DATE NOT NULL,
  `rashi_slug` ENUM('mesh', 'brishabh', 'mithun', 'karkat', 'singha', 'kanya', 'tula', 'brischik', 'dhanu', 'makar', 'kumbha', 'meen') NOT NULL,
  `rashi_name_en` VARCHAR(50) NOT NULL,
  `rashi_name_bn` VARCHAR(50) NOT NULL,
  `symbol_icon_url` VARCHAR(500) NULL,
  `general_prediction_en` TEXT NOT NULL,
  `general_prediction_bn` TEXT NOT NULL,
  `career_en` TEXT NULL,
  `career_bn` TEXT NULL,
  `health_en` TEXT NULL,
  `health_bn` TEXT NULL,
  `lucky_number` INT NULL,
  `lucky_color_en` VARCHAR(50) NULL,
  `lucky_color_bn` VARCHAR(50) NULL,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  `updated_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_horoscope_date_rashi` (`entry_date`, `rashi_slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 23. BENGALI_CALENDAR_EVENTS (Festivals & Tithi Parba)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `bengali_calendar_events`;
CREATE TABLE `bengali_calendar_events` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `event_date` DATE NOT NULL,
  `bengali_date_str_en` VARCHAR(100) NOT NULL,
  `bengali_date_str_bn` VARCHAR(100) NOT NULL,
  `title_en` VARCHAR(150) NOT NULL,
  `title_bn` VARCHAR(150) NOT NULL,
  `description_en` TEXT NULL,
  `description_bn` TEXT NULL,
  `event_type` ENUM('major_puja', 'tithi_parba', 'holiday') NOT NULL DEFAULT 'major_puja',
  `puja_id` BIGINT UNSIGNED NULL,
  `is_major` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  `updated_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
  PRIMARY KEY (`id`),
  KEY `idx_cal_events_date` (`event_date`),
  KEY `idx_cal_events_puja` (`puja_id`),
  CONSTRAINT `fk_cal_events_puja` FOREIGN KEY (`puja_id`) REFERENCES `pujas` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 24. APP_TRANSLATIONS (Dynamic Bilingual CMS EN & BN)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `app_translations`;
CREATE TABLE `app_translations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `lang` ENUM('en', 'bn') NOT NULL,
  `namespace` VARCHAR(50) NOT NULL DEFAULT 'common',
  `translation_key` VARCHAR(120) NOT NULL,
  `translation_value` TEXT NOT NULL,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  `updated_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_translations_lang_key` (`lang`, `namespace`, `translation_key`),
  KEY `idx_translations_lang_ns` (`lang`, `namespace`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 25. APP_SETTINGS (System Configurations)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `app_settings`;
CREATE TABLE `app_settings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(80) NOT NULL,
  `setting_value` TEXT NOT NULL,
  `setting_type` ENUM('string', 'number', 'boolean', 'json') NOT NULL DEFAULT 'string',
  `description` VARCHAR(255) NULL,
  `is_public` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  `updated_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_settings_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 26. NOTIFICATIONS (Broadcast & Personalized Alerts)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NULL,
  `title_en` VARCHAR(150) NOT NULL,
  `title_bn` VARCHAR(150) NOT NULL,
  `message_en` TEXT NOT NULL,
  `message_bn` TEXT NOT NULL,
  `notification_type` VARCHAR(50) NOT NULL DEFAULT 'order_update',
  `action_route` VARCHAR(200) NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `sent_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  PRIMARY KEY (`id`),
  KEY `idx_notifications_user_read` (`user_id`, `is_read`),
  CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 27. PRODUCT_REVIEWS (Ratings & Customer Feedback)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `product_reviews`;
CREATE TABLE `product_reviews` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `puja_id` BIGINT UNSIGNED NULL,
  `variant_id` BIGINT UNSIGNED NULL,
  `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `review_text` TEXT NULL,
  `is_approved` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  PRIMARY KEY (`id`),
  KEY `idx_reviews_variant` (`variant_id`, `is_approved`),
  KEY `idx_reviews_puja` (`puja_id`, `is_approved`),
  CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reviews_puja` FOREIGN KEY (`puja_id`) REFERENCES `pujas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reviews_variant` FOREIGN KEY (`variant_id`) REFERENCES `puja_variants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 28. APP_PAGES (Dynamic Static Pages / Menu Policies / About Us)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `app_pages`;
CREATE TABLE `app_pages` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(100) NOT NULL,
  `title_en` VARCHAR(200) NOT NULL,
  `title_bn` VARCHAR(200) NOT NULL,
  `content_en` MEDIUMTEXT NOT NULL,
  `content_bn` MEDIUMTEXT NOT NULL,
  `show_in_menu` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  `updated_at` DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_app_pages_slug` (`slug`),
  KEY `idx_app_pages_menu` (`is_active`, `show_in_menu`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
