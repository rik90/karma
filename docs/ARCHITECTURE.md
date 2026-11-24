# Karma (কর্ম) — System Architecture Overview

> **Project:** Karma (কর্ম) Backend REST API & Web Admin Panel  
> **Target Client:** Flutter Mobile Application (Android & iOS) + Web Admin Panel  
> **Location:** `c:\xampp83\htdocs\karma`

---

## 1. Directory Structure

```
c:\xampp83\htdocs\karma\
├── docs/
│   ├── ARCHITECTURE.md                  <-- System Overview & Design Patterns
│   ├── DATABASE_SCHEMA.sql              <-- Complete MySQL 8.0+ DDL Script
│   ├── ERD.md                           <-- Entity Relationship Diagram & Dictionary
│   ├── API_SPECIFICATION.md             <-- REST API Endpoints & Payloads
│   └── BILINGUAL_LOCALIZATION_SYSTEM.md <-- English + Bengali Two-Tier System
├── server/                              <-- Node.js + Express + Prisma REST API (Phase 2)
│   ├── src/
│   │   ├── controllers/
│   │   ├── routes/
│   │   ├── services/
│   │   ├── middlewares/
│   │   ├── validators/
│   │   └── index.ts
│   ├── prisma/
│   │   ├── schema.prisma
│   │   └── seed.ts
│   ├── package.json
│   └── tsconfig.json
├── admin/                               <-- React 18 + Vite + Tailwind Admin Panel (Phase 2)
│   ├── src/
│   │   ├── components/
│   │   ├── pages/
│   │   ├── services/
│   │   └── App.tsx
│   ├── package.json
│   └── vite.config.ts
├── uploads/                             <-- Uploaded media & handwritten custom lists
├── docker-compose.yml                   <-- MySQL 8 + Backend + Admin orchestration
└── README.md
```

---

## 2. Technical Stack Specifications

| Layer | Component | Technology Selection & Justification |
|---|---|---|
| **Database** | RDBMS | **MySQL 8.0+** with `utf8mb4` charset and `utf8mb4_unicode_ci` collation. Full native support for Bengali script without character loss. |
| **ORM / Data Access** | Database Layer | **Prisma ORM** for type-safe database queries, automated migrations, and schema validation. |
| **Backend API** | Runtime & Server | **Node.js (v20 LTS) + Express + TypeScript** for maximum performance, maintainability, and compatibility with the local environment. |
| **Validation** | Schema Validation | **Zod** for strict runtime request body and query param validation. |
| **Authentication** | Customer Auth | **Phone + OTP** with JWT (`access_token` 15m, `refresh_token` 30d). Pluggable SMS/WhatsApp webhook + Sandbox mode (`123456`) for local testing. |
| **Admin Auth** | RBAC Auth | **Email + Password + Argon2** with role verification (`super_admin`, `catalog_manager`, `order_operator`, `purohit_coordinator`). |
| **API Docs** | Interactive Docs | **Swagger UI / OpenAPI 3.0** accessible at `/api/docs`. |
| **Admin Panel** | Frontend Web | **React 18 (TypeScript) + Vite + Tailwind CSS** branded in Karma Crimson (`#D61F3C`) and Dark (`#0B0B0B`). |
| **Typography** | Font Hierarchy | `Inter` (English & Numbers) + `Noto Sans Bengali` (Bengali Unicode text). |

---

## 3. Bilingual English & Bengali Core Guarantees

1. **Zero Hardcoded Mobile Strings**: All static UI labels (buttons, banners, headings, error messages) are stored in `app_translations` and served dynamically via `GET /api/v1/i18n/:lang`.
2. **Dual-Column Database Design**: Every catalog entity features parallel columns:
   - `name_en` & `name_bn`
   - `short_desc_en` & `short_desc_bn`
   - `tier_name_en` & `tier_name_bn`
   - `quantity_label_en` & `quantity_label_bn`
   - `unit_label_en` & `unit_label_bn`
3. **Content Negotiation in API**: Clients pass `Accept-Language: bn` (or `?lang=bn`), and the API dynamically formats the primary response while retaining both `_en` and `_bn` fields.
4. **Admin Panel Side-by-Side Editor**: Forms display English on the left and Bengali on the right, allowing non-technical catalog managers to maintain both languages concurrently.
