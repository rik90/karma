# Karma (কর্ম) — Project Scope, Feature List & Cost Summary

**Project Name:** Karma (কর্ম) — Dashakarma Puja Kit & Samagri Platform  
**Deliverables:** Mobile Application (Flutter — Android & iOS) + Backend REST API & MySQL Database + Web Admin Panel + Bilingual Frontend Website & Store Policies  

---

## 1. Complete Feature List

### A. Mobile Application (Flutter — Android & iOS)

1. **Dynamic Bilingual Experience (English & বাংলা Only)**
   - Live language selector (`বাংলা` / `English`) loading UI strings and catalog data dynamically from the backend CMS.
2. **Welcome Screen & Cultural Utilities**
   - **Bengali Panjika (বাংলা পঞ্জিকা):** Daily Bengali date, Tithi, Nakshatra, Sunrise/Sunset, Rahu Kalam & Puja Muhurat.
   - **Daily Horoscope (আজকের রাশিফল):** Daily predictions for all 12 Rashis in English & Bengali.
   - **Bengali Calendar (বাংলা ক্যালেন্ডার):** Major festival dates and tithi highlights.
3. **Dynamic & Static Navigation Menu + Quick Support**
   - Slide-out drawer featuring **dynamic Puja lists loaded directly from the Admin CMS** alongside **static informational menus** (such as **About Us**, **Help & Support**, and **Store Policies**), plus catalog search.
   - Persistent bottom navigation bar (`Home`, `Shop All`, `My Cart`, `Notification`) with centered floating **WhatsApp Quick Support FAB**.
4. **Puja Kits Catalog & Rich Kit Detail Screen**
   - Master Puja categories (`Ganesh`, `Laxmi`, `Durga`, `Kali`, `Satya Narayan`, `Kartik`, plus admin-managed additions).
   - Kit Tiers per Puja (**Homely Puja / ঘরোয়া পূজা** & **Idol Puja / প্রতিমা পূজা**) with box image gallery carousel, **"Inside the Kit / What Inside"** itemized Dashakarma checklist, and Puja List PDF download.
   - Cross-sell modules: **"Check More Options"**, **"All Puja Kit"** carousel, and **"Do you need anything?"** add-on essentials.
5. **Other Kriya Karma & Individual Samagri (`Shop All`)**
   - Complete Vedic ceremony packages (`Annaprason`, `Bibaha`, `Shradhyanusthan`, `Poita`).
   - Standalone samagri items with unit pricing (`kg`, `pack`, `piece`) and min/max/step quantity controls.
6. **Custom Dashakarma List Enquiry Upload (Separate from Orders)**
   - Purpose entry (`Type Purpose`, e.g., *Annaprason*) and multi-file upload from **Device Gallery/PDF** or **Camera Capture** (`View`, `Delete`, `Add More`).
   - Sent straight to the separate Custom Enquiries desk in Admin so an executive can review the uploaded list and contact the customer with availability and pricing.
7. **Zero-Login Guest Checkout with Address/Pincode First & Live Delivery Fee**
   - **No login or OTP required.**
   - Checkout Step Flow:
     - **Step 1 — My Bag (`Cart`):** Review selected Puja Kits, Kriya Karma, and Samagri items.
     - **Step 2 — Shipping Address & 6-Digit PIN Code:** Customer enters Delivery Address & Pincode first. On transitioning to the next step, the app validates pincode serviceability, fetches the pincode-specific delivery charge, and **automatically calculates and displays the updated total with delivery fee**.
     - **Step 3 — Customer Contact Details:** Enter Customer Name & Mobile Number.
     - **Step 4 — Referral / Discount Code & Prepaid Payment:** Optional 6-character referral code (`UST001`) applies fixed/percentage discount before payment.
8. **100% Prepaid Payment & Guest Order Tracking**
   - Razorpay payment gateway supporting One-Tap UPI (Google Pay, PhonePe, Paytm, BHIM) & Dynamic QR Code (no COD).
   - Notification feed and live Order Tracking timeline (`Payment Pending` &rarr; `Confirmed` &rarr; `Packing Samagri` &rarr; `Out for Delivery` &rarr; `Delivered`) via Order ID / Phone.

---

### B. Backend REST API & MySQL 8.0 Database

1. **MySQL 8 (`utf8mb4`) Database & CodeIgniter 4 REST API (`/api/v1/...`)**
   - Normalized bilingual schema supporting dynamic Puja navigation, BOM kit composition, pincode-based delivery rules, referral codes + Purohit bank details, separate custom enquiries, prepaid orders, and Swagger/OpenAPI documentation.
2. **Pricing, Pincode & Payment Engines**
   - Real-time pincode serviceability & delivery charge calculation (`GET /pincodes/check/:pincode`, `POST /orders/quote-summary`).
   - Unified Referral/Coupon discount calculation & Purohit commission tracking.
   - Razorpay prepaid order creation, signature verification, and automated webhook updates.

---

### C. Web Admin Panel (Operations & Management Portal)

1. **Role-Based Access Control (RBAC) & Live Dashboard**
   - Logins for Super Admin, Catalog Manager, Order Operator, and Purohit Advisor with live sales & pipeline stats.
2. **Custom Dashakarma Enquiries Desk (Separate from Orders)**
   - Dedicated view displaying **all enquiry details clearly** (Customer Name, Phone Number, Pincode, Area & Delivery Fee, Purpose, Delivery Date, Customer Notes, Uploaded Photos/PDFs in full resolution, Item Availability & Price Worksheet, and Enquiry Status) — completely separated from direct Orders.
3. **Prepaid Order Fulfillment Center**
   - Prepaid-only orders list with Status tabs, **Pincode Filter** for dispatch grouping, referral discount & commission readout, status progression, and **Printable Tax Invoice & Packing Slip**.
4. **Master Item (BOM), Category & Puja Kit Builder**
   - Manage Samagri Categories, Master Items (stock, pricing, units), Puja Kit Tiers composed from Master Items, Puja-specific Suggested Add-ons, and Kriya Karma packages.
5. **Pincodes & Delivery Amount Manager**
   - Manage serviceable 6-digit pincodes, bilingual area names, per-pincode **Delivery Amount (`₹`)**, **Free Delivery Minimum Order (`₹`)**, delivery ETA days, active toggles, and Bulk Fee Updates.
6. **Referral, Customer Discount & Purohit Bank Manager**
   - Create referral codes (`UST001`), configure **Percentage (`%`) or Fixed (`₹`)** customer discounts, store **Purohit Bank Details** (Account Holder Name, Bank Name, Account Number, IFSC Code, UPI ID), and track sales & Purohit commissions earned.
7. **Bilingual CMS, Panjika/Calendar CMS & Store Settings**
   - Manage English/Bengali UI strings, daily Panjika/Horoscope/Calendar entries, static page info, and store parameters.

---

### D. Frontend Website & Compliance Pages

1. **Bilingual Landing Page (`/` — English & বাংলা):** Live Puja Kits, Kriya Karma & Samagri showcases, Today’s Panjika card, live Pincode Delivery Fee checker, Custom Enquiry overview, About/Contact info, and App Store / Play Store links.
2. **Mandatory Policy Pages:** Privacy Policy, Terms & Conditions, Shipping & Delivery Policy, and Cancellation & No-Return Policy (for Razorpay KYC, Google Play Store & Apple App Store approval).

---

## 2. Project Cost Summary

| Workstream | Scope Covered | Amount (INR) |
|---|---|---|
| **Mobile Application (Android & iOS)** | Complete Flutter App matching Figma design (Bilingual EN/BN, Utilities, Dynamic Menu & Static Pages, Catalog, Kit Details, Custom Enquiry Upload, Address-First Guest Checkout, Referral Discount, Prepaid UPI/QR Payment & Tracking) | **₹32,000** |
| **Backend REST API & Database** | MySQL 8 `utf8mb4` Database, CI4 REST APIs, Live Pincode Delivery Engine, Referral/Commission Logic, Razorpay Prepaid Gateway & Webhook | **₹18,000** |
| **Web Admin Panel & Frontend Website** | Full Admin Operations Portal (Separate Custom Enquiries, Prepaid Orders, BOM Kits, Pincodes, Purohit Bank & Referrals, Bilingual/Panjika CMS) + Bilingual Landing Page & Legal Policy Pages | **₹25,000** |
| **Deployment, QA & Store Support** | Hosting & SSL Setup, End-to-End Testing, Android APK/AAB & iOS Build / Store Submission Support | **₹5,000** |
| **Total Project Cost** | | **₹80,000** |
| **Less: Advance Already Paid** | | **- ₹5,000** |
| **Balance Payable** | | **₹75,000** |

---

## 3. Client-Side Third-Party Accounts *(Direct at Actuals)*

- Domain Name & Hosting (e.g., Hostinger Business Web Hosting)
- Razorpay Merchant Account KYC *(standard gateway charges per transaction)*
- Google Play Console ($25 one-time) & Apple Developer Program ($99/year)
- **WhatsApp Support Number Only (₹0 / No Paid API Needed):** Floating WhatsApp & Help chat uses a free direct link (`wa.me`) to the client's regular WhatsApp / free WhatsApp Business number (editable in Admin Store Settings). No paid WhatsApp Business API subscription is required unless automated server-triggered WhatsApp bots are requested in the future.
