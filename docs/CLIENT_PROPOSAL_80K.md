# Karma (কর্ম) — Complete Feature List & Project Cost Estimation (₹80,000)

**Prepared For:** Karma (কর্ম) Client / Management  
**Platform Scope:** Unified Mobile App (Flutter — Android & iOS) + Backend REST API + Web Admin Panel + Bilingual Marketing & Policy Website  
**Total Estimated Investment:** **₹80,000** *(INR Eighty Thousand Only)*  

---

## 1. Executive Summary

**Karma (কর্ম)** is a complete bilingual (**English & Bengali / বাংলা**) Dashakarma Puja Kit & Vedic Samagri e-commerce ecosystem built around a frictionless **Zero-Login Guest Checkout**, **100% Prepaid Online UPI/QR Payments**, **Admin-Managed Pincode Delivery Pricing**, **Purohit Referral Discount & Commission Codes**, and a dedicated **Custom Dashakarma Enquiry Desk** separated from standard orders.

---

## 2. Complete Feature List

### A. Customer Mobile Application (Flutter — Android & iOS)

1. **Dynamic Bilingual Engine (English & বাংলা Only)**
   - Live language switcher (`বাংলা` / `English`) loading all UI labels and catalog content dynamically from the backend CMS without requiring app updates.
2. **Welcome Screen & Cultural Utilities**
   - **Bengali Panjika (বাংলা পঞ্জিকা):** Daily Bengali date, Tithi, Nakshatra, Sunrise/Sunset, Rahu Kalam & Puja Muhurat.
   - **Daily Horoscope (আজকের রাশিফল):** Predictions across all 12 Rashis in English & Bengali.
   - **Bengali Calendar (বাংলা ক্যালেন্ডার):** Major festival dates and tithi reminders.
3. **Navigation Drawer & Search**
   - Slide-out brand menu with live catalog search, direct category shortcuts, **Other Kriya Karma**, **Shop All**, and **Help & Support (WhatsApp)**.
   - Persistent 4-tab bottom navigation (`Home`, `Shop All`, `My Cart`, `Notification`) with centered floating **WhatsApp Quick Support FAB**.
4. **Puja Kits Catalog & Rich Kit Detail Screen**
   - Master categories (`Ganesh`, `Laxmi`, `Durga`, `Kali`, `Satya Narayan`, `Kartik`, plus admin-managed additions).
   - Kit Tiers per Puja (**Homely Puja / ঘরোয়া পূজা** & **Idol Puja / প্রতিমা পূজা**) with ratings, box gallery carousel, **"Inside the Kit / What Inside"** itemized Dashakarma checklist, and Puja List PDF download.
   - Cross-sell modules: **"Check More Options"**, **"All Puja Kit"** carousel, and **"Do you need anything?"** add-on essentials.
5. **Other Kriya Karma & Individual Samagri Store (`Shop All`)**
   - Complete Vedic life ceremony packages (`Annaprason`, `Bibaha`, `Shradhyanusthan`, `Poita`).
   - Individual samagri items with unit pricing (`kg`, `pack`, `piece`) and min/max/step quantity controls.
6. **Custom Dashakarma List Enquiry Upload (Separate from Orders)**
   - Purpose entry (`Type Purpose`, e.g., *Annaprason*) and multi-file upload from **Device Gallery/PDF** or **Camera Capture** (`View`, `Delete`, `Add More`).
   - Submitted directly to the Admin Executive Callback Desk (separate from catalog orders) for stock & price verification call.
7. **Frictionless Zero-Login Guest Checkout & Live Pincode Pricing**
   - No OTP or mandatory account login required.
   - Multi-step checkout: **My Bag** &rarr; **Customer Name & Phone** &rarr; **Shipping Address & 6-Digit PIN Code** &rarr; **6-Character Referral / Discount Code (`UST001`)**.
   - Real-time Pincode check validates serviceability, displays area/ETA, fetches exact pincode delivery fee (or free-delivery threshold), and calculates Grand Total live with subtotal.
8. **100% Prepaid Payment & Guest Order Tracking**
   - Razorpay integration with One-Tap UPI Intent (Google Pay, PhonePe, Paytm, BHIM) & Dynamic QR Code (no COD).
   - Notification feed and live Order Status Timeline (`Payment Pending` &rarr; `Confirmed` &rarr; `Packing Samagri` &rarr; `Out for Delivery` &rarr; `Delivered`) via Order ID / Phone.

---

### B. Backend REST API & MySQL 8.0 Database

1. **Database Architecture (MySQL 8 `utf8mb4`)**
   - 28 normalized relational tables covering bilingual catalog, Bill-of-Materials (`samagri_items` &rarr; `puja_variant_items` + `puja_addon_items`), pincodes, referral codes, custom enquiries, prepaid orders, Panjika/Horoscope/Calendar, and CMS translations.
2. **REST API (`/api/v1/...`) & Swagger/OpenAPI Documentation**
   - Guest-accessible public catalog, live pincode serviceability & fee calculation (`GET /pincodes/check/:pincode`, `POST /orders/quote-summary`), referral/coupon discount validation (`POST /referral-codes/validate`), guest custom enquiry upload (`POST /custom-lists`), prepaid order checkout & webhook verification, and guest order tracking.
3. **Security & Performance**
   - Input validation, SQL query builder protection, CSRF & session security for Admin Panel, CORS headers, and structured JSON API envelopes.

---

### C. Web Admin Panel (Operations & Management Portal)

1. **Role-Based Access Control (RBAC) & KPI Dashboard**
   - Separate logins for Super Admin, Catalog Manager, Order Operator, and Purohit Advisor.
   - Real-time sales totals, order counts, pending custom enquiries backlog, and quick actions.
2. **Custom Dashakarma Enquiries Studio (Strictly Separated from Orders)**
   - Dedicated executive callback screen showing uploaded handwritten photos/PDFs in full resolution, customer purpose, and automatic pincode delivery fee lookup.
   - 1-click **Call Customer (`tel:`)** & **WhatsApp** action buttons.
   - Itemized **Availability (`Available` / `Substitute` / `Out of Stock`) & Price Worksheet**, executive call notes, and enquiry statuses (`New Enquiry`, `In Review`, `Contacted & Quoted`, `Confirmed`, `Closed`).
3. **Prepaid Order Fulfillment Center**
   - Prepaid-only orders list with Status tabs, **Pincode Filter** for local dispatch batching, payment status badge, referral discount & Purohit commission readout, status timeline progression, and **Printable Tax Invoice & Packing Slip**.
4. **Master Item (BOM), Category & Puja Kit Builder**
   - Manage Samagri Categories & Master Products (pricing, units, step quantities, stock).
   - Compose Puja Kits & Variant Tiers by picking Master Items + configuring Puja-specific Suggested Add-ons.
   - Manage Other Kriya Karma ceremony packages.
5. **Pincodes & Delivery Amount Manager (In-House Delivery Control)**
   - Manage serviceable 6-digit pincodes, bilingual area names, per-pincode **Delivery Amount (`₹`)**, **Free Delivery Minimum Order (`₹`)**, ETA days, 1-click Active/Inactive toggle, and **Bulk Fee Update** across multiple pincodes.
6. **Referral & Customer Discount Code Manager**
   - Create/manage Purohit & Partner codes (e.g., `UST001`).
   - Configure **Percentage (`%`)** or **Fixed (`₹`)** customer discounts, minimum order / maximum cap rules, and Purohit commission percentage (`%`), plus live redemptions, referral sales, and commission accrued tracking.
7. **Bilingual CMS, Cultural Utilities & Store Settings**
   - Side-by-side English & Bengali translation manager, Panjika / Horoscope / Bengali Calendar editor, and global store parameters (SLA copy, WhatsApp/support phone).

---

### D. Public Frontend Website & Gateway/Store Compliance

1. **Bilingual Landing Page (`/` — English & বাংলা)**
   - Showcase Karma Puja Kits, Kriya Karma ceremonies, Individual Samagri, Custom List Enquiry steps, live Today’s Panjika card, live Pincode Delivery Fee checker widget, WhatsApp chat link, and Play Store / App Store download CTAs.
2. **Mandatory Legal & Store Policy Pages**
   - Dedicated pages required for Razorpay KYC, Google Play Store, and Apple App Store verification:
     - Privacy Policy (`/privacy-policy`)
     - Terms & Conditions (`/terms-and-conditions`)
     - Shipping & Delivery Policy (`/shipping-policy`)
     - Cancellation & No-Return Policy (`/refund-policy`)

---

## 3. Cost Estimation Breakdown — ₹80,000

| # | Module / Workstream | Key Deliverables Included | Estimated Cost (INR) |
|---|---|---|---|
| **1** | **Mobile App: Core UI, Bilingual & Utilities** | Welcome EN/BN flow, Panjika/Horoscope/Calendar screens, Side-Menu Search, WhatsApp FAB bottom nav, Push/Notification feed | **₹6,000** |
| **2** | **Mobile App: Catalog, Kit Details & Store** | All Puja Grid, Homely/Idol variants, Hero carousel, Star ratings, `What Inside` checklist, PDF list download, Kriya Karma & `Shop All` samagri | **₹9,000** |
| **3** | **Mobile App: Custom Enquiry Upload** | `Type Purpose` form, Multi-photo Camera/Gallery & PDF uploader (`View`, `Delete`, `Add More`), guest enquiry confirmation | **₹5,000** |
| **4** | **Mobile App: Guest Checkout, Referral & Prepaid Pay** | Zero-login 4-step checkout, Live Pincode fee check & subtotal sum, 6-box Referral Code (`UST001`), Razorpay UPI/QR SDK, Guest Order Tracking | **₹12,000** |
| **5** | **Backend REST API & MySQL 8 Database** | 28-table MySQL `utf8mb4` architecture, full CI4 REST API, Swagger/OpenAPI docs, Pincode fee engine, Referral discount/commission engine | **₹14,000** |
| **6** | **Payment Gateway Webhook Automation** | Razorpay order creation, signature verification & automated payment status webhook for prepaid-only checkout | **₹4,000** |
| **7** | **Web Admin Panel (Full Operations Suite)** | Dashboard, Separate Custom Enquiries Desk (Call/WhatsApp & availability sheet), Prepaid Orders & Invoice Slip, BOM Puja/Samagri CMS, Pincodes & Delivery Manager, Referral/Discount Code Manager, Bilingual CMS & Settings | **₹18,000** |
| **8** | **Frontend Landing Page & Legal Policies** | Bilingual (`EN/BN`) Website at `/`, Live Panjika & Pincode Checker, Privacy/Terms/Shipping/No-Return Policy pages | **₹7,000** |
| **9** | **Deployment, Testing & Store Submission Support** | Hostinger server setup, SSL (`HTTPS`), MySQL deployment, end-to-end QA, Android APK/AAB & iOS build/submission support | **₹5,000** |
| | **TOTAL PROJECT INVESTMENT** | **Complete End-to-End Platform (App + API + Admin + Website)** | **₹80,000** |

---

## 4. Suggested Payment Schedule (Milestones)

| Milestone | Stage | Share | Amount |
|---|---|---|---|
| **Milestone 1** | Project Kickoff & Final Scope Approval (Backend, DB & Admin Panel Demo) | 30% | **₹24,000** |
| **Milestone 2** | Mobile App Core UI + Catalog + Custom Enquiry + Pincode & Referral Checkout Integration (APK Demo) | 40% | **₹32,000** |
| **Milestone 3** | Live Server Deployment, Razorpay Prepaid Integration, Final QA & Play Store / App Store Submission | 30% | **₹24,000** |

---

## 5. Client Responsibilities & Third-Party Fees *(At Actuals)*

The following accounts and direct third-party charges remain under the client’s ownership:
- **Domain & Hosting:** Domain name + Hostinger Business Web Hosting (India datacenter).
- **Payment Gateway:** Razorpay Merchant Account KYC *(standard gateway TDR applies per transaction)*.
- **App Store Accounts:** Google Play Console ($25 one-time) & Apple Developer Program ($99/year).
- **Optional Future Add-ons *(Outside ₹80,000 Base Scope)*:** Automated Purohit bank disbursal via **RazorpayX Payouts API**, or third-party automated WhatsApp Business API template billing.
