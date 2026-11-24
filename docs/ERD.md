# Karma (কর্ম) — Entity-Relationship Diagram (ERD) & Data Dictionary

> **Storage Engine:** InnoDB | **Charset:** `utf8mb4` | **Collation:** `utf8mb4_unicode_ci`  
> **Schema Tables:** 27 Tables | **Bilingual Native Columns:** `_en` and `_bn` across all entities.

---

## 1. Visual Entity-Relationship Diagram (Mermaid)

```mermaid
erDiagram
    %% Admin & RBAC
    admins ||--o{ admin_activity_logs : "logs_actions"
    admins ||--o{ custom_lists : "reviews_and_quotes"
    admins ||--o{ order_status_history : "records_status_change"

    %% Customer Domain
    users ||--o{ user_addresses : "owns_saved_addresses"
    users ||--o{ custom_lists : "uploads_custom_list"
    users ||--o{ orders : "places_order"
    users ||--o{ notifications : "receives_notifications"
    users ||--o{ product_reviews : "writes_reviews"

    %% Puja Kits & Catalog Domain
    pujas ||--o{ puja_variants : "has_multiple_tiers"
    pujas ||--o{ bengali_calendar_events : "associated_festival"
    pujas ||--o{ product_reviews : "receives_reviews"
    puja_variants ||--o{ puja_variant_items : "contains_dashakarma_items"
    puja_variants ||--o{ product_reviews : "tier_reviews"

    %% Add-on Samagri Domain
    samagri_categories ||--o{ samagri_items : "categorizes"

    %% Kriya Karma Packages Domain
    kriya_karma_packages ||--o{ kriya_karma_items : "contains_items"

    %% Custom Puja List Upload & Quotation
    custom_lists ||--o{ custom_list_attachments : "has_uploaded_photos_or_pdfs"
    custom_lists ||--o{ custom_list_quote_items : "itemized_samagri_quote"
    custom_lists ||--o| orders : "converted_to_order"

    %% Order & Fulfillment Domain
    coupons ||--o{ orders : "applies_discount"
    orders ||--o{ order_items : "contains_line_items"
    orders ||--o{ order_status_history : "lifecycle_audit_trail"
```

---

## 2. Table Classification & Data Dictionary

### Group A: Identity, Security & RBAC
1. **`admins`**: Manages Web Admin Panel staff with strict roles (`super_admin`, `catalog_manager`, `order_operator`, `purohit_coordinator`).
2. **`admin_activity_logs`**: Comprehensive security audit trail logging every admin action, IP address, and payload diffs.
3. **`users`**: Mobile app customer accounts, phone number identification, preferred language (`en`/`bn`), referral tracking.
4. **`user_otps`**: Secure store for phone OTP generation, hashing, attempt rate limits, and verification timestamps.
5. **`user_addresses`**: Saved delivery locations per customer with default flags and landmark details.

### Group B: Logistics & Serviceability
6. **`pincodes`**: Defines serviceable delivery zones in West Bengal, delivery charges, free-delivery thresholds, and estimated delivery days (2–3 days SLA).

### Group C: Catalog & Itemized Contents (100% Bilingual)
7. **`pujas`**: Core puja categories (Ganesh, Laxmi, Durga, Kali, Satya Narayan, Kartik) with bilingual names, descriptions, crimson transparent icons, and downloadable PDF checklists.
8. **`puja_variants`**: Specific tiers per puja (e.g., `Homely Puja` / `ঘরোয়া পূজা`, `Idol Puja` / `প্রতিমা পূজা`) with prices, ratings, and box packaging photography.
9. **`puja_variant_items`**: Ordered list of Dashakarma ingredients included inside each kit box (`Pure Ghee`, `Sindur`, `Haritaki`, `Panchapradip`, etc.) with bilingual item names and quantity labels.
10. **`samagri_categories`**: Grouping for standalone items (Wood, Dairy/Ghee, Sweets, Puja Essentials).
11. **`samagri_items`**: Individual add-on items displayed in the *"Do you need anything?"* section with quantity steppers, units, and real-time stock quantities.
12. **`kriya_karma_packages`**: Pre-packaged ceremony bundles for major life rituals (Annaprason, Marriage, Shradhyanusthan, Poita).
13. **`kriya_karma_items`**: Itemized breakdown for Kriya Karma ceremony packages.

### Group D: Custom List Quotation Workflow
14. **`custom_lists`**: Master request for handwritten or PDF puja lists uploaded by customers. Tracks review status (`submitted` → `reviewing` → `quoted` → `approved` → `converted_to_order`).
15. **`custom_list_attachments`**: Stores uploaded camera photos and PDF documents in original resolution.
16. **`custom_list_quote_items`**: Line-by-line price estimate created by the admin or Purohit coordinator for the customer's handwritten list.

### Group E: Orders & Fulfillment
17. **`coupons`**: Promotional discount rules, referral benefits, usage limits, and expiration controls.
18. **`orders`**: Master purchase record containing customer information, delivery address, subtotal, delivery fees, discount, grand total, payment details (COD / online), and status.
19. **`order_items`**: Polymorphic cart line items supporting kit variants, add-on groceries, kriya karma packages, and custom quotes.
20. **`order_status_history`**: Strict audit log of order transitions (`pending` → `confirmed` → `packing_samagri` → `out_for_delivery` → `delivered` / `cancelled`).

### Group F: Cultural Utilities & Content CMS
21. **`panjika_entries`**: Daily Bengali Panjika details (Bengali date, Tithi, Nakshatra, Yoga, Karana, Sunrise/Sunset, Rahu Kalam, Amrita Yoga, Puja Muhurat).
22. **`horoscope_entries`**: Daily/weekly predictions for all 12 Rashis (Mesh to Meen) in English and Bengali.
23. **`bengali_calendar_events`**: Annual Bengali calendar mapping Bengali months (Boishakh–Chaitra) to Gregorian dates with auspicious festival notifications.

### Group G: System Settings, Localization & Feedback
24. **`app_translations`**: Centralized key-value localization store serving `GET /api/v1/i18n/en` and `GET /api/v1/i18n/bn`.
25. **`app_settings`**: Global configuration (delivery SLA text, support hotline, WhatsApp numbers, maintenance toggle).
26. **`notifications`**: Targeted or broadcast push notifications for order updates, auspicious tithi alerts, and festive offers.
27. **`product_reviews`**: Customer ratings and verified reviews for puja kits and variants.
