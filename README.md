# Karma (কর্ম) — Dashakarma Puja Kit & Samagri Platform

Production **Backend REST API** and **Web Admin Panel** for the **Karma (কর্ম)** Dashakarma Puja Kit & Samagri e-commerce platform serving Flutter mobile applications (Android & iOS).

Built strictly in **PHP CodeIgniter 4 (CI 4.7.6)** on **MySQL 8.0** with **zero-dependency HMAC-SHA256 JWT Authentication**, **Two-Tier Bilingual Localization (English & Bengali ONLY)**, and **Karma Brand Design System** (`#D61F3C`).

---

## 1. Quick Start & Verification

### Local Environment Requirements
- **Server:** XAMPP on Windows (`c:\xampp83\`)
- **PHP Version:** PHP 8.3+ with `php-mysqli`, `php-curl`, `php-mbstring`
- **Database:** MySQL 8.0 (`localhost:3306`), Database: `dkarma_db`, User: `root`, Password: `""`

### Run Complete System Verification
Execute the automated CLI verification suite in PowerShell:
```powershell
$env:PATH = "c:\xampp83\php;$env:PATH"
cd c:\xampp83\htdocs\karma
php spark karma:verify
```

### Start Local Development Server
To serve via Apache, access via XAMPP Apache: `http://localhost/karma/public/`
Or run the CodeIgniter development server:
```powershell
php spark serve --port 8080
```

---

## 2. Default Credentials & Access

### Web Admin Panel
- **URL:** `http://localhost/karma/public/admin/login` (or `http://localhost:8080/admin/login`)

| Role | Email | Password |
|---|---|---|
| **Super Admin** | `admin@karma.local` | `Karma@2026` |
| **Catalog Manager** | `catalog@karma.local` | `Karma@2026` |
| **Order Operator** | `operator@karma.local` | `Karma@2026` |
| **Purohit Advisor** | `purohit@karma.local` | `Karma@2026` |

### Interactive API Documentation
- **Swagger UI:** `http://localhost/karma/public/api/docs`
- **OpenAPI 3.0 JSON Spec:** `http://localhost/karma/public/api/docs/openapi.json`

---

## 3. Brand Identity & Design System

- **Brand Name:** Karma (`কর্ম`)
- **Primary Crimson:** `#D61F3C` (Hover: `#B81832`)
- **Dark Neutral:** `#0B0B0B`
- **Borders & Highlights:** Neutral Border `#D4D8E1`, Rose Highlight `#F5B7C1`
- **Typography:** `Inter` + `Noto Sans Bengali`
- **Bilingual Mandate:** Exclusively **English (`en`)** and **Bengali (`bn`)** (strictly NO Hindi).

---

## 4. Two-Tier Localization Architecture

1. **Tier 1 — Catalog Entities (Parallel Columns in MySQL):**
   - Tables (`pujas`, `puja_variants`, `puja_variant_items`, `samagri_items`, `kriya_karma_packages`, `panjika_entries`, `horoscope_entries`) store parallel fields:
     - `name_en` / `name_bn`, `desc_en` / `desc_bn`, `tier_name_en` / `tier_name_bn`, `unit_label_en` / `unit_label_bn`.
   - The API dynamically resolves keys into unified fields (`name`, `description`, `price_formatted`) based on the requested language (`?lang=bn` or `X-App-Language: bn`), while preserving raw bilingual keys.

2. **Tier 2 — Mobile Dynamic UI Strings (`app_translations` Table):**
   - 76 seed strings across namespaces: `welcome`, `choice`, `puja`, `cart`, `order`, `utilities`, `common`.
   - Endpoints: `GET /api/v1/i18n/en` and `GET /api/v1/i18n/bn`.

---

## 5. Web Admin Panel Modules

| Module Route | Purpose | Key Capabilities |
|---|---|---|
| `/admin/dashboard` | Executive Overview | Real-time GMV revenue, total orders, custom lists backlog, low stock indicators |
| `/admin/custom-lists` | Custom List Studio | Full-resolution preview of Purohit handwritten lists/PDFs, interactive price quote builder, one-click conversion to order |
| `/admin/orders` | Order Fulfillment Center | Kanban/List view of orders, status transition audit trail (`pending` &rarr; `confirmed` &rarr; `packing_samagri` &rarr; `out_for_delivery` &rarr; `delivered`) |
| `/admin/orders/:id/invoice` | Printable Thermal Slip | Printable Tax Invoice and Packing Slip with barcode and packing checklist |
| `/admin/pujas` | Puja Kits Catalog | Compose Puja Kits from Master Items, manage variant tiers (Homely ₹850, Idol ₹1550), and assign specific Suggested Add-on Items ("Do you need anything?") per Puja |
| `/admin/samagri` | Master Items Catalog | Manage all Dashakarma items/products (Bael Wood, Narkel Naru, Pure Ghee, Sindur) with prices, units, step quantities & live stock |
| `/admin/kriya-karma` | Vedic Ceremonies | Annaprason (₹2,450), Bibaha (₹6,800), Shradhyanusthan (₹3,200), Poita (₹2,850) |
| `/admin/translations` | Bilingual CMS | Side-by-side English and Bengali translation editor with live search and namespace filtering |
| `/admin/utilities` | Panjika & Calendar | Bengali Panjika (পঞ্জিকা), Daily Horoscope (12 Rashis), and Bengali Calendar festivals |
| `/admin/settings` | Settings & Coverage | Global store parameters (SLA copy, delivery fee cutoff, WhatsApp helpline) and serviceable pincodes |

---

## 6. Mobile REST API Endpoint Directory (`/api/v1/...`)

### Public Endpoints
- `GET /api/v1/i18n/:lang` — Get dynamic UI translation dictionary (`en` or `bn`)
- `GET /api/v1/i18n/namespaces` — List available UI string namespaces
- `GET /api/v1/settings/public` — Delivery SLA banner copy, free delivery threshold, helpline
- `GET /api/v1/pincodes/check/:pincode` — Check delivery coverage and estimated SLA days
- `GET /api/v1/puja-kits` — List all active Puja Kits with variants and prices
- `GET /api/v1/puja-kits/nav-menu` — Slide-out drawer menu catalog
- `GET /api/v1/puja-kits/:id` — Puja detail with Homely & Idol variants
- `GET /api/v1/puja-kits/:id/variants/:variantId/inside-kit` — Itemized Dashakarma items list
- `GET /api/v1/puja-kits/:id/download-list` — Printable/downloadable Dashakarma item list
- `GET /api/v1/samagri-categories` — Categories (Wood, Sweets, Havan, Ghee, Sindur)
- `GET /api/v1/samagri-items` — Add-on samagri items with step quantities
- `GET /api/v1/kriya-karma` — Vedic ceremony packages
- `GET /api/v1/utilities/panjika/today` — Today's Tithi, Nakshatra, Sunrise/Sunset, Amrita Yoga
- `GET /api/v1/utilities/horoscope/today` — Daily horoscope for 12 Rashis (Mesh to Meen)
- `GET /api/v1/utilities/calendar/:year/:month` — Bengali calendar festival events

### Customer Auth & Account Endpoints
- `POST /api/v1/auth/send-otp` — Request 6-digit phone OTP (sandbox dev mode supported)
- `POST /api/v1/auth/verify-otp` — Verify OTP, register/login, returns JWT access token
- `POST /api/v1/auth/refresh-token` — Refresh expired JWT token
- `GET /api/v1/profile` — View customer profile *(Requires Bearer JWT)*
- `PUT /api/v1/profile` — Update name, email, preferred language (`en`/`bn`)
- `GET /api/v1/profile/addresses` — List saved delivery addresses
- `POST /api/v1/profile/addresses` — Add new delivery address
- `PUT /api/v1/profile/addresses/:id/default` — Set address as default

### Custom List Upload & Orders
- `POST /api/v1/custom-lists` — Multipart upload of handwritten Purohit puja lists / PDFs
- `GET /api/v1/custom-lists` — List customer's submitted lists and quotations
- `GET /api/v1/custom-lists/:id` — View quote details and itemized pricing
- `POST /api/v1/custom-lists/:id/approve-quote` — Customer accepts quotation
- `POST /api/v1/coupons/validate` — Validate coupon code (`PUJA100`, `KARMA50`)
- `POST /api/v1/orders` — Place order (mixed lines: puja kits, samagri, kriya karma, custom list)
- `GET /api/v1/orders` — Customer order history
- `GET /api/v1/orders/:orderNumber` — Live order tracking timeline
- `POST /api/v1/orders/:orderNumber/cancel` — Cancel order

---

## 7. Project Documentation Index

- [DATABASE_SCHEMA.sql](file:///c:/xampp83/htdocs/karma/docs/DATABASE_SCHEMA.sql) — 27 MySQL 8 tables with foreign keys and indexes.
- [BILINGUAL_LOCALIZATION_SYSTEM.md](file:///c:/xampp83/htdocs/karma/docs/BILINGUAL_LOCALIZATION_SYSTEM.md) — Two-tier localization architecture document.
- [ERD.md](file:///c:/xampp83/htdocs/karma/docs/ERD.md) — Mermaid ERD diagram and database data dictionary.
- [API_SPECIFICATION.md](file:///c:/xampp83/htdocs/karma/docs/API_SPECIFICATION.md) — Complete REST API contracts.
- [ARCHITECTURE.md](file:///c:/xampp83/htdocs/karma/docs/ARCHITECTURE.md) — System architecture and directory roadmap.
