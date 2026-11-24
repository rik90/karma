# Karma (কর্ম) — REST API Specification (`/api/v1/...`)

> **Protocol:** HTTPS | **Base URL:** `/api/v1`  
> **Documentation:** Swagger UI / OpenAPI 3.0 at `/api/docs`  
> **Headers:**
> - `Content-Type: application/json`
> - `Accept: application/json`
> - `Accept-Language: bn` (or `en` — defaults to `bn`)
> - `Authorization: Bearer <jwt_access_token>`

---

## 1. Standard Response Envelope

All API endpoints return a standardized JSON structure matching `lib/services/karma_api_service.dart`:

```json
{
  "success": true,
  "message": "Operation completed successfully",
  "data": {},
  "meta": {
    "page": 1,
    "limit": 20,
    "total": 150
  }
}
```

**Standard Error Envelope:**
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": [
    { "field": "phone", "message": "Phone number must be a valid 10-digit Indian number" }
  ]
}
```

---

## 2. Public & Mobile App Endpoints

### 2.1 Localization & Configuration
- `GET /api/v1/i18n/:lang`
  - **Params:** `lang` (`en` or `bn`)
  - **Description:** Returns all dynamic UI translation keys for the selected language.
- `GET /api/v1/settings/public`
  - **Description:** Returns global client configurations: delivery SLA banner copy, free shipping threshold, support phone/WhatsApp number.
- `GET /api/v1/pincodes/check/:pincode`
  - **Description:** Verifies serviceability of delivery pincode, returns base delivery fee, free delivery threshold, and estimated delivery days (2–3 days).

---

### 2.2 Customer Authentication & Profile
- `POST /api/v1/auth/send-otp`
  - **Body:** `{ "phone": "+919876543210" }`
  - **Description:** Triggers 6-digit OTP via SMS/WhatsApp (supports sandbox test mode for developer ease).
- `POST /api/v1/auth/verify-otp`
  - **Body:** `{ "phone": "+919876543210", "otp": "123456" }`
  - **Description:** Returns customer profile and JWT tokens (`access_token`, `refresh_token`).
- `POST /api/v1/auth/refresh-token`
  - **Body:** `{ "refresh_token": "..." }`
- `GET /api/v1/profile` *(Protected)*
- `PUT /api/v1/profile` *(Protected)*
  - **Body:** `{ "name": "Ritesh Das", "email": "ritesh@example.com", "preferred_lang": "bn" }`
- `GET /api/v1/profile/addresses` *(Protected)*
- `POST /api/v1/profile/addresses` *(Protected)*
  - **Body:** `{ "contact_name": "Ritesh", "contact_phone": "+919876543210", "address_line": "12A Central Road", "landmark": "Near Kali Temple", "city": "Kolkata", "pincode": "700032", "is_default": true }`
- `PUT /api/v1/profile/addresses/:id` *(Protected)*
- `DELETE /api/v1/profile/addresses/:id` *(Protected)*

---

### 2.3 Puja Kits & Catalog
- `GET /api/v1/puja-kits`
  - **Query:** `?is_featured=true&lang=bn`
  - **Description:** Returns all puja kits (Ganesh, Laxmi, Durga, Kali, Satya Narayan, Kartik) with icons, variant count, starting prices, and bilingual names.
- `GET /api/v1/puja-kits/:slugOrId`
  - **Description:** Returns full details of a specific puja kit, including all available variants (`Homely Puja`, `Idol Puja`), customer ratings, and download link.
- `GET /api/v1/puja-kits/:id/variants/:variantId/inside-kit`
  - **Description:** Returns the complete itemized checklist of Dashakarma ingredients included inside the physical box.
- `GET /api/v1/puja-kits/:id/download-list`
  - **Description:** Generates or returns direct download link to official Samagri Checklist PDF.

---

### 2.4 Add-on Samagri ("Do You Need Anything?")
- `GET /api/v1/samagri-categories`
- `GET /api/v1/samagri-items`
  - **Query:** `?category_slug=essentials&is_featured=true&lang=bn`
  - **Description:** Returns standalone items (Bael Wood, Narkel Naru, Pure Ghee, Sindur) with prices, quantity steppers, units, and images.

---

### 2.5 Vedic Kriya Karma Packages
- `GET /api/v1/kriya-karma`
  - **Description:** Packages for Annaprason, Bibaha, Shradhyanusthan, Poita.
- `GET /api/v1/kriya-karma/:slugOrId`
  - **Description:** Full package breakdown and itemized list.

---

### 2.6 Custom Puja List Upload & Quote Flow
- `POST /api/v1/custom-lists` *(Multipart/Form-Data)*
  - **Fields:**
    - `customer_name`: `Ritesh Das`
    - `customer_phone`: `+919876543210`
    - `delivery_pincode`: `700032`
    - `preferred_delivery_date`: `2026-11-28`
    - `customer_notes`: `Purohit gave this list for Laxmi Puja`
    - `files[]`: Multi-file upload (up to 10 images or PDFs)
  - **Description:** Submits handwritten list for admin quote generation.
- `GET /api/v1/custom-lists` *(Protected)*
- `GET /api/v1/custom-lists/:id` *(Protected)*
  - **Description:** Returns quotation breakdown built by admin, subtotal, delivery fee, and quote expiration time.
- `POST /api/v1/custom-lists/:id/approve-quote` *(Protected)*
  - **Description:** Approves the quote and converts it into a ready-to-order cart line item.

---

### 2.7 Cart, Checkout & Orders
- `POST /api/v1/coupons/validate`
  - **Body:** `{ "code": "PUJA100", "subtotal": 1500.00 }`
- `POST /api/v1/orders`
  - **Body:**
    ```json
    {
      "customer_name": "Ritesh Das",
      "customer_phone": "+919876543210",
      "delivery_address": "12A Central Road, Near Kali Temple",
      "delivery_pincode": "700032",
      "delivery_city": "Kolkata",
      "payment_method": "cod",
      "coupon_code": "PUJA100",
      "referral_code": null,
      "customer_notes": "Please deliver before Friday afternoon",
      "items": [
        {
          "item_type": "puja_kit_variant",
          "reference_id": 3,
          "quantity": 2
        },
        {
          "item_type": "addon_samagri",
          "reference_id": 1,
          "quantity": 1
        }
      ]
    }
    ```
- `GET /api/v1/orders` *(Protected)*
- `GET /api/v1/orders/:orderNumber`
  - **Description:** Live order tracking with status timeline (`pending` → `confirmed` → `packing_samagri` → `out_for_delivery` → `delivered`), estimated delivery time, and receipt info.
- `POST /api/v1/orders/:orderNumber/cancel` *(Protected)*

---

### 2.8 Cultural Utilities
- `GET /api/v1/utilities/panjika/today`
  - **Description:** Returns today's Bengali date, Tithi, Nakshatra, Sunrise, Sunset, Rahu Kalam, and Puja Muhurat in English & Bengali.
- `GET /api/v1/utilities/panjika?date=YYYY-MM-DD`
- `GET /api/v1/utilities/horoscope/today`
  - **Description:** Daily Rashifal for all 12 Rashis in English & Bengali.
- `GET /api/v1/utilities/calendar/:year/:month`
  - **Description:** Auspicious dates, major puja festivals, and Boishakh–Chaitra calendar mapping.

---

## 3. Web Admin Panel Endpoints (`/api/v1/admin/...`)

### 3.1 Admin Authentication & Staff
- `POST /api/v1/admin/auth/login`
- `GET /api/v1/admin/auth/me`
- `GET /api/v1/admin/users/admins` *(Super Admin)*
- `POST /api/v1/admin/users/admins` *(Super Admin)*
- `PUT /api/v1/admin/users/admins/:id` *(Super Admin)*

### 3.2 Dashboard Analytics
- `GET /api/v1/admin/dashboard/stats` (Revenue, pending orders, custom lists, low stock)
- `GET /api/v1/admin/dashboard/revenue-chart`
- `GET /api/v1/admin/dashboard/recent-orders`

### 3.3 Catalog Management (Side-by-Side Bilingual)
- `GET /api/v1/admin/puja-kits`
- `POST /api/v1/admin/puja-kits` (Takes `name_en`, `name_bn`, `short_desc_en`, `short_desc_bn`, etc.)
- `PUT /api/v1/admin/puja-kits/:id`
- `DELETE /api/v1/admin/puja-kits/:id`
- `POST /api/v1/admin/puja-kits/:id/variants`
- `PUT /api/v1/admin/puja-variants/:id`
- `POST /api/v1/admin/puja-variants/:id/items` (Save itemized Dashakarma inside-kit contents)

### 3.4 Custom Puja List Quotation Studio
- `GET /api/v1/admin/custom-lists` (Filter by status: `submitted`, `reviewing`, `quoted`, `approved`)
- `GET /api/v1/admin/custom-lists/:id` (High-res preview of customer photos/PDFs)
- `PUT /api/v1/admin/custom-lists/:id/status`
- `POST /api/v1/admin/custom-lists/:id/quote` (Builds itemized lines, calculates total, sets expiration)
- `POST /api/v1/admin/custom-lists/:id/convert-to-order` (Converts approved quote directly to active order)

### 3.5 Order Fulfillment Center
- `GET /api/v1/admin/orders`
- `GET /api/v1/admin/orders/:id`
- `PUT /api/v1/admin/orders/:id/status` (Transitions status with remarks, creates audit trail)
- `GET /api/v1/admin/orders/:id/invoice` (Printable thermal receipt & tax invoice)

### 3.6 Localization CMS
- `GET /api/v1/admin/translations`
- `PUT /api/v1/admin/translations/:id`
- `POST /api/v1/admin/translations/sync`

### 3.7 Media Uploads
- `POST /api/v1/admin/media/upload` (Returns uploaded CDN / local URL)
