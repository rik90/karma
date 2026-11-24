# Karma (কর্ম) — Dual-Language (English & Bengali) System Architecture

> **Languages Supported:** Strictly **English (`en`)** and **Bengali (`bn`)** (strictly NO Hindi).  
> **Database Charset:** `utf8mb4` | **Collation:** `utf8mb4_unicode_ci` (Full Bengali Unicode Script).

---

## 1. Architectural Philosophy: 100% Dynamic Bilingual Support

In Karma, **no user-facing text is hardcoded statically in the mobile app**. 
When a user selects **বাংলা (`bn`)** or **English (`en`)** on the Welcome Screen (`welcome-karma`) or in Profile Settings:

1. **Every UI string, button, title, SLA banner, error message, and dialog changes dynamically.**
2. **Every product, puja, variant, dashakarma item, add-on grocery, and horoscope changes dynamically.**
3. **The Admin Panel provides side-by-side editing (`English` left, `বাংলা` right)** so non-technical staff can update both languages instantly.

---

## 2. Two-Tier Localization Architecture

```
                                  USER SELECTS LANGUAGE
                                    [ বাংলা / English ]
                                             │
                       ┌─────────────────────┴─────────────────────┐
                       ▼                                           ▼
            TIER 1: CATALOG CONTENT                     TIER 2: UI STRINGS & LABELS
            (Products, Pujas, Items)                    (Buttons, Headers, Sliders)
                       │                                           │
         Fetched from MySQL Entities                Fetched from `app_translations`
           - `name_en` vs `name_bn`                   via `GET /api/v1/i18n/:lang`
           - `short_desc_en` vs `short_desc_bn`                    │
           - `tier_name_en` vs `tier_name_bn`         Cached in Flutter app state;
           - `quantity_label_en` vs `..._bn`          swaps all static text instantly.
           - `unit_label_en` vs `unit_label_bn`
```

---

## 3. Tier 1: Dynamic Catalog Content in Database Tables

Every catalog and content entity in MySQL stores both English and Bengali values in parallel columns:

### 3.1 Pujas & Kit Categories (`pujas`)
| Column | English Example | Bengali Example (`বাংলা`) |
|---|---|---|
| `name_en` / `name_bn` | `Laxmi Puja` | `লক্ষ্মী পূজা` |
| `short_desc_en` / `short_desc_bn` | `Complete homely and idol worship kits` | `ঘরোয়া ও প্রতিমা পূজার সম্পূর্ণ দশকর্মা কিট` |
| `full_desc_en` / `full_desc_bn` | `Sacred rituals for Goddess of Wealth...` | `ধন ও সমৃদ্ধির দেবী শ্রীশ্রী লক্ষ্মীপূজার সামগ্রী...` |

### 3.2 Kit Tiers & Variants (`puja_variants`)
| Column | English Example | Bengali Example (`বাংলা`) |
|---|---|---|
| `tier_name_en` / `tier_name_bn` | `Homely Puja` | `ঘরোয়া পূজা` |
| `tier_name_en` / `tier_name_bn` | `Idol Puja` | `প্রতিমা পূজা` |
| `subtitle_en` / `subtitle_bn` | `Standard essential 28 samagri items` | `প্রয়োজনীয় ২৮টি বিশুদ্ধ দশকর্মা সামগ্রী` |

### 3.3 Inside the Kit Contents (`puja_variant_items`)
| Column | English Example | Bengali Example (`বাংলা`) |
|---|---|---|
| `item_name_en` / `item_name_bn` | `Pure Cow Ghee (Pure)` | `খাঁটি গাওয়া ঘি` |
| `quantity_label_en` / `quantity_label_bn` | `100 gm pouch` | `১০০ গ্রাম পাউচ` |
| `item_name_en` / `item_name_bn` | `Sindur (Vermilion)` | `মা কালীর সিঁদুর` |
| `quantity_label_en` / `quantity_label_bn` | `1 pack` | `১ প্যাকেট` |

### 3.4 Add-on Samagri ("Do You Need Anything?") (`samagri_items`)
| Column | English Example | Bengali Example (`বাংলা`) |
|---|---|---|
| `name_en` / `name_bn` | `Bael Wood for Puja` | `পূজার বেল কাঠ` |
| `unit_label_en` / `unit_label_bn` | `kg` | `কেজি` |
| `name_en` / `name_bn` | `Narkel Naru` | `নারকেল নাড়ু` |
| `unit_label_en` / `unit_label_bn` | `piece` | `পিস` |
| `name_en` / `name_bn` | `Pure Ghee` | `বিশুদ্ধ ঘি` |
| `unit_label_en` / `unit_label_bn` | `kg` | `কেজি` |

### 3.5 Vedic Kriya Karma Packages (`kriya_karma_packages`)
| Column | English Example | Bengali Example (`বাংলা`) |
|---|---|---|
| `title_en` / `title_bn` | `Annaprason (Rice Ceremony)` | `মুখেভাত / অন্নপ্রাশন` |
| `title_en` / `title_bn` | `Bibaha (Vedic Marriage)` | `বিবাহ অনুষ্ঠান` |
| `title_en` / `title_bn` | `Shradhyanusthan (Ancestral Rites)` | `শ্রাদ্ধানুষ্ঠান সামগ্রী` |
| `title_en` / `title_bn` | `Poita (Upanayan Ceremony)` | `পৈতে / উপনয়ন সংস্কার` |

### 3.6 Panjika & Horoscope (`panjika_entries`, `horoscope_entries`)
| Column | English Example | Bengali Example (`বাংলা`) |
|---|---|---|
| `tithi_en` / `tithi_bn` | `Shukla Paksha Dashami` | `শুক্লপক্ষ দশমী` |
| `nakshatra_en` / `nakshatra_bn` | `Rohini Nakshatra` | `রোহিণী নক্ষত্র` |
| `puja_muhurat_en` / `puja_muhurat_bn` | `06:12 AM to 08:45 AM` | `সকাল ০৬:১২ হইতে ০৮:৪৫ পর্যন্ত` |
| `rashi_name_en` / `rashi_name_bn` | `Aries (Mesh)` | `মেষ রাশি` |
| `general_prediction_en` / `_bn` | `A favorable day for family worship...` | `আজ পারিবারিক পূজার্চনায় দিনটি শুভ...` |

---

## 4. Tier 2: Dynamic UI Strings CMS (`app_translations`)

To ensure that buttons, placeholders, dialogs, and messages dynamically change without requiring mobile app updates:

### Table Structure
```sql
CREATE TABLE `app_translations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `lang` ENUM('en', 'bn') NOT NULL,
  `namespace` VARCHAR(50) NOT NULL DEFAULT 'common',
  `translation_key` VARCHAR(120) NOT NULL,
  `translation_value` TEXT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_translations_lang_key` (`lang`, `namespace`, `translation_key`)
);
```

### Examples of Dynamic Strings

| Key | English (`lang='en'`) | Bengali (`lang='bn'`) |
|---|---|---|
| `welcome.title` | `Welcome to Karma` | `কর্মে আপনাকে স্বাগতম` |
| `welcome.subtitle` | `Your most trusted Dashakarma Kit delivery Partner` | `আপনার সবচেয়ে বিশ্বস্ত দশকর্মা সামগ্রী ডেলিভারি পার্টনার` |
| `welcome.choose_language` | `Choose your Language` | `আপনার ভাষা নির্বাচন করুন` |
| `choice.headline` | `Select your puja kit or upload your custom puja list` | `আপনার পূজা কিট বেছে নিন অথবা নিজস্ব ফর্দ আপলোড করুন` |
| `choice.btn_select_kit` | `Select Your Puja Kit` | `আপনার পূজা কিট নির্বাচন করুন` |
| `choice.btn_upload_list` | `Upload Custom puja List` | `পূজার নিজস্ব ফর্দ আপলোড করুন` |
| `sla.banner` | `We are ready to deliver your Trusted Puja Kit within 2 to 3 days at your door` | `আমরা ২ থেকে ৩ দিনের মধ্যে আপনার দ্বারে খাঁটি পূজা কিট পৌঁছে দিতে প্রস্তুত` |
| `detail.inside_the_kit` | `Inside the kit` | `কিটের ভিতরের সামগ্রী` |
| `detail.order_kit` | `Order Kit` | `কিট অর্ডার করুন` |
| `detail.add_to_bag` | `Add to Bag` | `ব্যাগে যোগ করুন` |
| `detail.download_list` | `Download Puja List` | `পূজার ফর্দ ডাউনলোড করুন` |
| `addon.section_title` | `Do you need anything?` | `আপনার কি আর কিছু দরকার?` |
| `cart.my_bag` | `My Bag` | `আমার ব্যাগ` |
| `cart.place_order` | `Place Order` | `অর্ডার সম্পূর্ণ করুন` |
| `cart.subtotal` | `Subtotal` | `মোট মূল্য` |
| `checkout.type_details` | `Type your details` | `আপনার বিবরণ লিখুন` |
| `checkout.phone` | `Mobile Number` | `মোবাইল নম্বর` |
| `checkout.name` | `Your Name` | `আপনার নাম` |
| `checkout.address` | `Full Address` | `সম্পূর্ণ ঠিকানা` |
| `checkout.pincode` | `PIN Code` | `পিন কোড` |

---

## 5. API Response Contracts Supporting Localization

### 5.1 Endpoint `GET /api/v1/i18n/:lang`
When Flutter boots or the user taps **বাংলা**, it calls:
```http
GET /api/v1/i18n/bn
```
**Response Contract:**
```json
{
  "success": true,
  "data": {
    "lang": "bn",
    "translations": {
      "welcome.title": "কর্মে আপনাকে স্বাগতম",
      "welcome.subtitle": "আপনার সবচেয়ে বিশ্বস্ত দশকর্মা সামগ্রী ডেলিভারি পার্টনার",
      "choice.btn_select_kit": "আপনার পূজা কিট নির্বাচন করুন",
      "choice.btn_upload_list": "পূজার নিজস্ব ফর্দ আপলোড করুন",
      "detail.inside_the_kit": "কিটের ভিতরের সামগ্রী",
      "detail.add_to_bag": "ব্যাগে যোগ করুন",
      "addon.section_title": "আপনার কি আর কিছু দরকার?",
      "cart.my_bag": "আমার ব্যাগ",
      "cart.place_order": "অর্ডার সম্পূর্ণ করুন"
    }
  }
}
```

### 5.2 Dynamic Catalog Content Negotiation: `GET /api/v1/puja-kits?lang=bn`
When requesting catalog endpoints, clients pass header `Accept-Language: bn` or query `?lang=bn`.
The API automatically returns resolved `name`, `description`, etc., while still providing raw `_en` and `_bn` fields for full client control:

```json
{
  "success": true,
  "data": [
    {
      "id": 2,
      "slug": "laxmi-puja",
      "name": "লক্ষ্মী পূজা",
      "name_en": "Laxmi Puja",
      "name_bn": "লক্ষ্মী পূজা",
      "short_desc": "ঘরোয়া ও প্রতিমা পূজার সম্পূর্ণ দশকর্মা কিট",
      "icon_url": "https://karma.local/icons/laxmi-puja.png",
      "variants": [
        {
          "id": 3,
          "tier_code": "homely",
          "tier_name": "ঘরোয়া পূজা",
          "tier_name_en": "Homely Puja",
          "tier_name_bn": "ঘরোয়া পূজা",
          "price": 850.00,
          "rating_avg": 5.0,
          "item_count": 28
        },
        {
          "id": 4,
          "tier_code": "idol",
          "tier_name": "প্রতিমা পূজা",
          "tier_name_en": "Idol Puja",
          "tier_name_bn": "প্রতিমা পূজা",
          "price": 1550.00,
          "rating_avg": 5.0,
          "item_count": 42
        }
      ]
    }
  ]
}
```

---

## 6. Web Admin Panel Side-by-Side Dual-Language Form Workflow

In the Karma Web Admin Panel, every entity editor uses a 2-column layout:
- **Left Column**: English input fields (`Inter` font)
- **Right Column**: Bengali input fields (`Noto Sans Bengali` font with native Bengali Unicode typing support)

```
+-----------------------------------------------------------------------------------------+
| Edit Puja Kit: Laxmi Puja                                                               |
+-----------------------------------------------------------------------------------------+
|  ENGLISH (en)                                    BENGALI (বাংলা - bn)                   |
|                                                                                         |
|  Puja Name *                                     পূজার নাম *                            |
|  [ Laxmi Puja                                 ]  [ লক্ষ্মী পূজা                       ] |
|                                                                                         |
|  Short Description                               সংক্ষিপ্ত বিবরণ                         |
|  [ Complete homely and idol worship kits      ]  [ ঘরোয়া ও প্রতিমা পূজার দশকর্মা কিট ] |
|                                                                                         |
|  Tier 1 Name                                     টিয়ার ১ নাম                           |
|  [ Homely Puja                                ]  [ ঘরোয়া পূজা                        ] |
|                                                                                         |
|  Tier 2 Name                                     টিয়ার ২ নাম                           |
|  [ Idol Puja                                  ]  [ প্রতিমা পূজা                       ] |
+-----------------------------------------------------------------------------------------+
```

This guarantees **zero static string dependencies** and allows the mobile app to switch seamlessly between English and Bengali across all screens.
