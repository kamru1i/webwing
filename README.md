<div align="center">

<h1>Web Wing.</h1>

<p><strong>Full-Stack Digital Agency Platform — Laravel 13 · Vercel Serverless · Supabase Ready</strong></p>

<p>
  A production-grade Laravel 13 digital agency web platform modernized from a legacy static HTML/cPanel site. It combines preserved GSAP 3.15 &amp; Swiper 14 motion design, WebP/video media optimization, dynamic case studies, vanilla Fetch API lead capture, and a protected Agency Admin CMS with one-click demo access.
</p>

<p>
  <img src="https://img.shields.io/badge/Laravel-13.50.0-FF2D20?style=flat-square&amp;logo=laravel&amp;logoColor=white" alt="Laravel 13.50.0" />
  <img src="https://img.shields.io/badge/PHP-8.5-777BB4?style=flat-square&amp;logo=php&amp;logoColor=white" alt="PHP 8.5" />
  <img src="https://img.shields.io/badge/PHPUnit-13.5%20%7C%2031%20Passing-2EA043?style=flat-square&amp;logo=php&amp;logoColor=white" alt="PHPUnit 13.5 31 Passing" />
  <img src="https://img.shields.io/badge/Hosting-Vercel%20Serverless%20PHP-000000?style=flat-square&amp;logo=vercel&amp;logoColor=white" alt="Vercel Serverless PHP" />
  <img src="https://img.shields.io/badge/composer%20audit-0%20vulnerabilities-2EA043?style=flat-square" alt="composer audit 0 vulnerabilities" />
  <img src="https://img.shields.io/badge/npm%20audit-0%20vulnerabilities-2EA043?style=flat-square" alt="npm audit 0 vulnerabilities" />
</p>

<p>
  <strong><a href="https://webwing-pied.vercel.app">Live App</a></strong> &nbsp;·&nbsp;
  <strong><a href="https://webwing-pied.vercel.app/admin/login">Admin Demo Console</a></strong> &nbsp;·&nbsp;
  <strong><a href="https://webwing-pied.vercel.app/sitemap.xml">Dynamic Sitemap XML</a></strong> &nbsp;·&nbsp;
  <strong><a href="https://webwing-pied.vercel.app/up">Health Check</a></strong>
</p>

</div>

<p align="center">
  <img src="docs/preview.png" alt="Web Wing — Digital Agency Platform Live Preview" width="100%" />
</p>

> **30-Second Reviewer Walkthrough**
> 1. **Home** ([webwing-pied.vercel.app](https://webwing-pied.vercel.app)) — Explore the GSAP `ScrollSmoother` / `SplitText` hero, curved Swiper `14.5` `.webp` gallery carousel, dynamic services showcase, and lazy-loaded compressed hero video.
> 2. **Work &amp; Case Studies** ([/projects](https://webwing-pied.vercel.app/projects)) — Test live search and category filter pills, then open a full case study such as [FinPulse Analytics SaaS](https://webwing-pied.vercel.app/projects/finpulse-analytics-saas).
> 3. **Services → Pre-Selected Inquiry** ([/services/web-development](https://webwing-pied.vercel.app/services/web-development)) — Click **Request a Quote** to jump into `/contact?service=web-development` with the service pre-selected and submit via the vanilla Fetch API form (returns a `WW-YYYY-XXXX` reference ID).
> 4. **One-Click Admin Demo** ([/admin/login](https://webwing-pied.vercel.app/admin/login)) — Click **Enter Demo Admin Dashboard** (no password required) to inspect KPI stats, update inquiry workflow statuses, perform full CMS CRUD on Services/Projects/FAQs, and export newsletter subscribers to formula-safe CSV.
>
> **Quick Live GET Checks:** [`/`](https://webwing-pied.vercel.app/) · [`/projects`](https://webwing-pied.vercel.app/projects) · [`/services/web-development`](https://webwing-pied.vercel.app/services/web-development) · [`/faq`](https://webwing-pied.vercel.app/faq) · [`/sitemap.xml`](https://webwing-pied.vercel.app/sitemap.xml) · [`/up`](https://webwing-pied.vercel.app/up)

---

## Table of Contents

- [Project Overview &amp; System Architecture](#project-overview--system-architecture)
- [Key Features](#key-features)
- [Application Routes](#application-routes)
- [AJAX &amp; Backend Endpoints](#ajax--backend-endpoints)
  - [Query Parameters](#query-parameters)
  - [Example JSON Responses](#example-json-responses)
- [Performance &amp; Security Highlights](#performance--security-highlights)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Local Development Setup](#local-development-setup)
  - [Environment Variables](#environment-variables)
- [CI/CD &amp; Deployment](#cicd--deployment)
- [Author](#author)

---

## Project Overview & System Architecture

Legacy static HTML agency sites hosted on shared cPanel servers are difficult to maintain, hard to update without touching markup, insecure around form handling (`mail.php`), and impossible to showcase once hosting expires. **Web Wing.** solves that by migrating the full agency experience into a single, testable **Laravel 13** full-stack repository deployed on **Vercel Serverless PHP** with **Supabase PostgreSQL** schema compatibility and an automatic SQLite fallback for zero-config demos.

Engineering practices showcased in this repository include:
- Clean MVC separation with `FormRequest` validation, Eloquent scopes/casts, Blade components (`<x-picture>`), and dedicated middleware (`SecurityHeaders`, `EnsureAdmin`).
- Dual-database portability (`SQLite` locally & ephemeral demo fallback, `Supabase PostgreSQL 17` with RLS and case-insensitive `LOWER(...) LIKE ?` search).
- Modernized motion & media pipeline (WebP companions, compressed `faststart` MP4 with WebP poster + `IntersectionObserver`, `2.4 MB` dead asset pruning, CDN cache headers).
- Automated quality gates via **Laravel Pint**, **PHPUnit 13** (31 feature/unit tests, 197 assertions), and **GitHub Actions CI**.

```mermaid
flowchart LR
    Visitor["Visitor Browser"] --> CDN["Vercel Edge CDN\n(immutable img/video/fonts · SWR css/js)"]
    Visitor --> Fn["Vercel Serverless PHP\napi/index.php (vercel-php@0.9.0)"]
    Fn --> MW["Laravel 13 Middleware\n(SecurityHeaders · CSRF · throttle · EnsureAdmin)"]
    MW --> App["Controllers & Blade Views\n(Public Site · <x-picture> · Admin CMS)"]
    App --> DB[("Database\nSQLite /tmp fallback or\nSupabase PostgreSQL 17 (RLS)")]
    App --> Mail["Optional SMTP Mailer\nContactMessageReceived"]
    GH["GitHub main Branch"] --> CI["GitHub Actions CI\n(PHP 8.5 · Pint · PHPUnit 13)"]
    GH --> Deploy["Vercel Auto-Deploy"]
    Deploy --> Fn
    Deploy --> CDN
```

---

## Key Features

| Area | Capabilities | Engineering Highlights |
| --- | --- | --- |
| **Motion & Media Pipeline** | Smooth scroll, character reveals, curved gallery carousel, parallax office video, magic cursor | Upgraded **jQuery 4.1.0**, **Bootstrap 5.3.9**, **GSAP 3.15.1** (`ScrollSmoother`, `ScrollTrigger`, `SplitText`, `ScrollToPlugin`), **Swiper 14.5.0**, **Chroma 2.4.2**; **2,444.3 KB** dead legacy scripts/CSS removed |
| **Dynamic Portfolio & Services** | Filterable Case Studies (`/projects`), deep detail pages (`/projects/{slug}`), Services showcase & capability pages (`/services/{slug}`) | Eloquent relationships (`Service hasMany Project`), live client-side search & category pills, quantified impact metrics, tech stacks, galleries, and `301` redirect from `/services` → `/service` |
| **Lead Capture & Interactive FAQ** | AJAX Contact Inquiry form with `?service=` pre-selection & budget selector; Newsletter forms in both footers; searchable FAQ accordion | Vanilla ES6+ **Fetch API** (`ajax-form.js`, zero jQuery dependency), `FormRequest` validation, `WW-YYYY-XXXX` reference codes, `website` honeypot trap, rate limiting (`throttle:5,1` / `throttle:10,1`), graceful duplicate handling |
| **Agency Admin CMS (`/admin`)** | KPI Dashboard, Inquiries inbox with workflow statuses (`new`, `in_review`, `replied`, `archived`), Services/Projects/FAQs CRUD, Subscribers list & CSV export | `EnsureAdmin` middleware, **One-Click Demo Recruiter Login** (`DEMO_ADMIN_ENABLED` toggle), single `GROUP BY` status count query, PostgreSQL-safe case-insensitive search, image preservation on Service edit, formula-safe CSV export |
| **SEO & Quality Engineering** | Clean semantic HTML, canonical URLs, Open Graph/Twitter cards, JSON-LD `Organization` schema, dynamic XML sitemap, branded `404` page | `SitemapController` XML escaping (`ENT_XML1`), `public/robots.txt`, `SecurityHeaders` middleware, **31 PHPUnit 13 tests**, Laravel Pint CI enforcement |

---

## Application Routes

| Route | Layout | Access | Description |
| --- | --- | --- | --- |
| `GET /` | `layouts.app` + `header-home` / `footer-home` | Public | Hero, curved WebP gallery slider, dynamic services showcase, lazy compressed video, approach steps & CTA |
| `GET /about` | `layouts.app` + `header-inner` (`transparent`) | Public | Parallax hero (`<link rel="preload">` WebP), smooth-scroll story anchor & agency capabilities |
| `GET /service` | `layouts.app` + `header-inner` (`style-2`) | Public | Featured services grid & stacked GSAP service panels |
| `GET /services` | — | Public | `301` permanent redirect to `/service` |
| `GET /services/{service:slug}` | `layouts.app` + `header-inner` (`style-2`) | Public | Deliverables, 4-step workflow, tech stack tags, related case studies & quote CTA |
| `GET /projects` | `layouts.app` + `header-inner` (`style-2`) | Public | Filterable Case Studies portfolio with live search & category pills |
| `GET /projects/{project:slug}` | `layouts.app` + `header-inner` (`style-2`) | Public | Full case study breakdown: KPI metrics, challenge/solution, tech stack, gallery & related work (`404` for drafts) |
| `GET /faq` | `layouts.app` + `header-inner` (`style-2`) | Public | Searchable, category-filterable accordion of published FAQs |
| `GET /contact` | `layouts.app` + `header-inner` (`style-2`) | Public | Inquiry form with `?service=` pre-selection, dark-theme `nice-select` dropdowns & office details |
| `GET /sitemap.xml` | XML (`application/xml`) | Public | Dynamic sitemap listing core pages, all services & all published case studies |
| `GET /up` | Laravel health view | Public | Built-in framework uptime / health endpoint |
| `GET /admin/login` | Standalone (`admin.css`) | Public | Email/password login + One-Click **Portfolio Demo Access** card |
| `GET /admin` | `admin.layouts.app` | Protected (`auth`, `admin`) | KPI overview, recent inquiries & latest subscribers |
| `GET /admin/inquiries` | `admin.layouts.app` | Protected (`auth`, `admin`) | Filterable & searchable inquiry inbox with status counts |
| `GET /admin/inquiries/{inquiry}` | `admin.layouts.app` | Protected (`auth`, `admin`) | Full message detail view, status workflow selector & delete |
| `GET /admin/subscribers` | `admin.layouts.app` | Protected (`auth`, `admin`) | Paginated subscriber list, search, delete & CSV export link |
| `RESOURCE /admin/services` | `admin.layouts.app` | Protected (`auth`, `admin`) | Create, edit & delete Services (except `show`) |
| `RESOURCE /admin/projects` | `admin.layouts.app` | Protected (`auth`, `admin`) | Create, edit & delete Case Studies (except `show`) |
| `RESOURCE /admin/faqs` | `admin.layouts.app` | Protected (`auth`, `admin`) | Create, edit & delete FAQs (except `show`) |

---

## AJAX & Backend Endpoints

| Method | Endpoint | Description | Status Codes |
| --- | --- | --- | --- |
| `POST` | `/contact` | Submit inquiry (CSRF, honeypot, `throttle:5,1`); persists message & optionally emails admin | `201` JSON / `302` Redirect · `422` Validation · `419` CSRF · `429` Rate Limit |
| `POST` | `/newsletter/subscribe` | Subscribe email (CSRF, honeypot, `throttle:10,1`); normalizes email & handles duplicates gracefully | `201` Created · `200` Already Subscribed · `422` Validation · `419` · `429` |
| `POST` | `/admin/login` | Authenticate admin user (`is_admin = true`, `throttle:10,1`) & regenerate session | `302` Dashboard / `302` Back with Errors · `429` |
| `POST` | `/admin/demo-login` | One-click demo admin login (`throttle:10,1`), guarded by `DEMO_ADMIN_ENABLED` | `302` Dashboard · `403` Disabled · `429` |
| `POST` | `/admin/logout` | Invalidate session & regenerate CSRF token (`auth`) | `302` Login |
| `PATCH` | `/admin/inquiries/{inquiry}/status` | Update inquiry workflow status (`new`, `in_review`, `replied`, `archived`) | `302` Back · `422` Invalid Status · `403` / `302` Unauthenticated |
| `DELETE` | `/admin/inquiries/{inquiry}` | Delete an inquiry record | `302` Inbox · `404` |
| `GET` | `/admin/subscribers/export` | Stream formula-safe CSV export (`text/csv; charset=UTF-8`) of all subscribers | `200` CSV Stream |
| `DELETE` | `/admin/subscribers/{subscriber}` | Remove a newsletter subscriber | `302` Back · `404` |
| `GET` | `/sitemap.xml` | Generate dynamic XML sitemap | `200` XML |
| `GET` | `/up` | Application health check | `200` OK |

### Query Parameters

| Parameter | Endpoint(s) | Type / Values | Default | Description |
| --- | --- | --- | --- | --- |
| `service` | `GET /contact` | string (service slug, e.g. `web-development`) | `""` | Pre-selects the matching service in the inquiry dropdown |
| `category` | `GET /projects`, `GET /faq` | string (exact category name or `All`) | `All` | Sets initial active category filter pill while keeping all published items available for instant switching |
| `q` | `GET /projects`, `GET /faq`, `GET /admin/inquiries`, `GET /admin/subscribers` | string | `""` | Case-insensitive search across title/client/tech, question/answer, ref/name/email/company/service, or email/source |
| `status` | `GET /admin/inquiries` | `all` \| `new` \| `in_review` \| `replied` \| `archived` | `all` | Filters inquiries inbox by workflow stage |

### Example JSON Responses

**`POST /contact` — `201 Created`**

```json
{
  "ok": true,
  "reference_code": "WW-2026-4821",
  "message": "Thank you! Your inquiry has been received. Reference ID: WW-2026-4821."
}
```

**`POST /contact` — `422 Unprocessable Entity`**

```json
{
  "message": "Please enter your name. (and 1 more error)",
  "errors": {
    "name": ["Please enter your name."],
    "message": ["Your message should be at least 10 characters long."]
  }
}
```

**`POST /newsletter/subscribe` — `201 Created`**

```json
{
  "ok": true,
  "already_subscribed": false,
  "message": "Subscribed! Thanks for joining the Web Wing newsletter."
}
```

**`POST /newsletter/subscribe` — `200 OK` (already subscribed)**

```json
{
  "ok": true,
  "already_subscribed": true,
  "message": "You are already subscribed to our updates. Thank you!"
}
```

**`POST /newsletter/subscribe` — `422 Unprocessable Entity`**

```json
{
  "message": "Please enter a valid email address.",
  "errors": {
    "email": ["Please enter a valid email address."]
  }
}
```

---

## Performance & Security Highlights

### Performance Metrics (Verified)

- **WebP Image Pipeline (`<x-picture>` + `App\Support\Media`):** 41 raster images converted via PHP 8.5 GD (`1,290.3 KB` → **`960.7 KB`**, **`-329.6 KB` / `-25.5%`**), served with `<source type="image/webp">`, original fallbacks, intrinsic `width`/`height` (preventing CLS), `decoding="async"`, `loading="lazy"` below the fold, and `fetchpriority="high"` + `<link rel="preload">` for LCP hero visuals.
- **Hero Video Optimization:** `office-work.mp4` transcoded to H.264 `yuv420p` (`-crf 28`, `faststart`, muted, max 1280px wide): `4,609.9 KB` → **`1,300.1 KB`** (**`-3,309.9 KB` / `-71.8%`**), paired with a **`47.9 KB`** `office-work-poster.webp`, `preload="none"`, and vanilla JS `IntersectionObserver` (`rootMargin: '300px 0px'`).
- **Asset Modernization & Dead-Code Pruning:** Removed **15 unused JS files and 5 unused CSS files (`-2,444.3 KB` / `~2.39 MB`)**, reducing `<script>` tags from **24 → 13** (`590.6 KB` active public JS) and `<link>` stylesheets from **10 → 7** (`1,389.7 KB` active public CSS).
- **Vite Production Build:** `vite v8.4.6` + `tailwindcss v4.3.5` compiles in **`574 ms`** (`app-D78AdMO4.css`: `57.56 kB` / `12.13 kB` gzip; `fonts-DJjf8b9_.css`: `1.48 kB` / `0.38 kB` gzip).
- **Vercel CDN Caching:** `/assets/(img|video|fonts)/*` served with `Cache-Control: public, max-age=31536000, immutable`; `/assets/*` (CSS/JS) served with `public, max-age=86400, stale-while-revalidate=604800`; `Media::versionedUrl()` appends `?v=` for cache-busting on custom CSS/JS; `.vercelignore` excludes 106 unused SCSS source/map files (`~3 MB`).
- **Database Optimization:** Foreign key index `projects_service_id_index` applied locally and in Supabase PostgreSQL; Inquiry status counters consolidated into a single `GROUP BY` query.

### Security Hygiene

- **HTTP Security Headers Middleware (`SecurityHeaders`):** Strips `X-Powered-By` and enforces `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, and `Permissions-Policy: camera=(), microphone=(), geolocation=()`.
- **Auth & Demo Isolation:** Protected `/admin/*` routes use `auth` + `EnsureAdmin` middleware (`403` for non-admin users), session fixation regeneration on login/logout, encrypted cookie sessions on Vercel, and a `DEMO_ADMIN_ENABLED` toggle.
- **Form, Input & Export Protection:** CSRF verification, `FormRequest` strict validation (`email:rfc`, `url:http,https` on project `live_url`), hidden `website` honeypot fields, route rate limiting (`throttle:5,1` and `throttle:10,1`), friendly HTTP `419`/`429` handling in `ajax-form.js`, escaped XML sitemap output, and CSV formula-injection neutralization (`=`, `+`, `-`, `@`, `\t`, `\r`).
- **Dependency Audits:** `composer audit` → **`0 vulnerabilities`** · `npm audit` → **`0 vulnerabilities`**.

---

## Tech Stack

| Layer | Technologies & Verified Versions |
| --- | --- |
| **Backend** | PHP `8.5` (local, Vercel & CI; `^8.4` required), Laravel Framework `13.50.0`, Laravel Tinker `3.2.0` |
| **Frontend & Motion** | Blade Templates, Bootstrap `5.3.9`, jQuery `4.1.0`, GSAP `3.15.1` (`ScrollSmoother`, `ScrollTrigger`, `SplitText`, `ScrollToPlugin`), Swiper `14.5.0`, Chroma.js `2.4.2`, Font Awesome Pro `6.0.0`, Vanilla ES6+ Fetch API |
| **Build Toolchain** | Vite `8.4.6`, Tailwind CSS `4.3.5`, `@tailwindcss/vite` `4.3.5`, `laravel-vite-plugin` `3.2.2`, `concurrently` `10.1.0` |
| **Database** | SQLite (local dev & Vercel `/tmp` zero-config fallback) · **Supabase PostgreSQL 17** ready (RLS enabled on all 14 tables, Supavisor `ATTR_EMULATE_PREPARES`) |
| **Auth & Security** | Laravel Session Auth (encrypted cookies on Vercel), `EnsureAdmin` & `SecurityHeaders` middleware, CSRF, Honeypot, Rate Limiting, `DEMO_ADMIN_ENABLED` toggle |
| **Testing & Code Quality** | PHPUnit `13.5.7` (`31` tests, `197` assertions), Laravel Pint `1.33.0`, Nunomaduro Collision `8.10.0`, Mockery `1.6.15`, FakerPHP `1.24.1` |
| **Hosting & CI/CD** | Vercel (`vercel-php@0.9.0` serverless runtime + Edge CDN), GitHub Actions (`ubuntu-latest`, PHP `8.5`) |

---

## Project Structure

```text
webwing/
├── .github/workflows/ci.yml        # GitHub Actions: PHP 8.5 + Pint + PHPUnit 13
├── api/index.php                   # Vercel serverless PHP entrypoint
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/              # Auth, Dashboard, Inquiry, Subscriber, Service, Project, Faq
│   │   │   ├── AboutController.php
│   │   │   ├── ContactController.php
│   │   │   ├── FaqController.php
│   │   │   ├── HomeController.php
│   │   │   ├── NewsletterController.php
│   │   │   ├── ProjectController.php
│   │   │   ├── ServiceController.php
│   │   │   └── SitemapController.php
│   │   ├── Middleware/
│   │   │   ├── EnsureAdmin.php     # Admin authorization guard (403 for non-admins)
│   │   │   └── SecurityHeaders.php # Removes X-Powered-By; sets OWASP headers
│   │   └── Requests/               # StoreContactMessageRequest, StoreNewsletterRequest
│   ├── Mail/
│   │   └── ContactMessageReceived.php
│   ├── Models/                     # User, Service, Project, Faq, ContactMessage, NewsletterSubscriber
│   ├── Providers/
│   │   └── AppServiceProvider.php  # Forces HTTPS in prod; boots Vercel SQLite fallback
│   └── Support/
│       ├── Media.php               # WebP lookup, dimensions cache & versionedUrl()
│       └── VercelBootstrap.php     # /tmp storage/views dirs & auto-seeded SQLite fallback
├── bootstrap/app.php               # Middleware, proxy trust, aliases & routing
├── config/
│   ├── database.php                # Supports DB_* and Vercel Supabase POSTGRES_* env vars
│   └── webwing.php                 # Brand config, social links & DEMO_ADMIN_ENABLED toggle
├── database/
│   ├── migrations/                 # 11 migrations (core + domain tables + service_id index)
│   └── seeders/                    # Services (4), Projects (6), FAQs (8), Demo Admin & sample data
├── docs/preview.png                # Live desktop preview screenshot (1280×900)
├── public/
│   ├── assets/
│   │   ├── css/                    # 7 active public stylesheets + admin.css
│   │   ├── fonts/                  # Local webfonts
│   │   ├── img/                    # Raster originals + 41 optimized .webp companions
│   │   ├── js/                     # 13 active modernized scripts + Fetch ajax-form.js
│   │   └── video/                  # Compressed office-work.mp4 & office-work-poster.webp
│   ├── index.php
│   └── robots.txt
├── resources/views/
│   ├── admin/                      # Login, Dashboard & CRUD views (Inquiries, Subscribers, CMS)
│   ├── components/picture.blade.php# Reusable <x-picture> WebP + lazy-loading component
│   ├── emails/contact-received.blade.php
│   ├── errors/404.blade.php        # Branded 404 page
│   ├── layouts/app.blade.php       # Public master layout, SEO/OG/JSON-LD & script loader
│   ├── pages/                      # Home, About, Services, Service Detail, Projects, Case Study, FAQ, Contact
│   └── partials/                   # Headers, footers, offcanvas, preloader, magic cursor, project card
├── routes/web.php                  # Public, AJAX, sitemap & protected admin routes
├── tests/Feature/                  # PagesTest, ContactFormTest, NewsletterTest, AdminTest
├── .env.example                    # Safe environment variable template
├── .vercelignore                   # Excludes vendor, tests, sqlite & unused SCSS from deploy
├── composer.json / composer.lock
├── package.json / package-lock.json
├── vercel.json                     # vercel-php@0.9.0 runtime, CDN Cache-Control & routes
└── vite.config.js                  # Vite 8 + Tailwind 4 config
```

---

## Local Development Setup

### Prerequisites

- **PHP** `>= 8.4` (with `mbstring`, `pdo_sqlite`, `sqlite3`, `gd` with WebP, `xml`, `ctype`, `fileinfo`, `openssl`, `bcmath`, `curl`)
- **Composer** `2.x`
- **Node.js** `20+` and **npm**

### Quick Start

```bash
# 1. Clone the repository
git clone https://github.com/kamru1i/webwing.git
cd webwing

# 2. Install PHP & frontend toolchain dependencies
composer install
npm install

# 3. Configure environment & local SQLite database
cp .env.example .env
php artisan key:generate
touch database/database.sqlite

# 4. Run migrations & seed demo content (services, projects, FAQs, demo admin)
php artisan migrate --seed

# 5. Build Vite assets & start the development server
npm run build
php artisan serve
```

Visit `http://localhost:8000` (or `http://localhost:8000/admin/login` for the Admin Console).

### Quality Checks

```bash
# Run automated PHPUnit 13 test suite (31 tests, 197 assertions)
php artisan test

# Verify code formatting (Laravel Pint)
vendor/bin/pint --test

# Security audits
composer audit
npm audit
```

### Environment Variables

| Variable | Description | Example / Default |
| --- | --- | --- |
| `APP_NAME` | Display name used across titles, mail & cookies | `"Web Wing"` |
| `APP_ENV` | Application environment (`local` / `production`) | `local` |
| `APP_KEY` | Laravel encryption key (generated via `artisan key:generate`) | *(generated locally — never commit)* |
| `APP_DEBUG` | Enable debug error pages (`false` in production) | `true` (local) / `false` (Vercel) |
| `APP_URL` | Canonical base URL for links & sitemap | `http://localhost:8000` |
| `DB_CONNECTION` | Database driver (`sqlite` or `pgsql`) | `sqlite` |
| `DB_HOST` | PostgreSQL host (optional; overrides `POSTGRES_HOST`) | `aws-0-<region>.pooler.supabase.com` |
| `DB_PORT` | PostgreSQL port | `5432` |
| `DB_DATABASE` | SQLite path or PostgreSQL database name | `postgres` *(when using `pgsql`)* |
| `DB_USERNAME` | PostgreSQL user | `postgres.<project-ref>` |
| `DB_PASSWORD` | PostgreSQL password | `your-database-password` |
| `DB_SSLMODE` | PostgreSQL TLS mode | `require` |
| `SESSION_DRIVER` | Session storage (`database` locally, `cookie` on Vercel) | `database` |
| `CACHE_STORE` | Cache backend (`database` locally, `array` on Vercel) | `database` |
| `MAIL_MAILER` | Mail transport (`log` skips outbound SMTP; `smtp` enables alerts) | `log` |
| `MAIL_FROM_ADDRESS` | Sender address for inquiry notification emails | `"hello@example.com"` |
| `DEMO_ADMIN_ENABLED` | Enable/disable one-click `/admin/demo-login` (`403` when `false`) | `true` |
| `DEMO_ADMIN_EMAIL` | Demo admin account email for seeding & login card | `demo@webwing.co.uk` |
| `DEMO_ADMIN_PASSWORD` | Demo admin account password used by `AdminUserSeeder` | `<your-demo-password>` |

> **Vercel + Supabase Note:** `config/database.php` automatically maps Vercel Marketplace Supabase variables (`POSTGRES_URL`, `POSTGRES_HOST`, `POSTGRES_DATABASE`, `POSTGRES_USER`, `POSTGRES_PASSWORD`) when `DB_*` overrides are unset, with `PDO::ATTR_EMULATE_PREPARES => true` for Supavisor pooler compatibility. If no PostgreSQL URL is configured on Vercel, `VercelBootstrap` falls back automatically to an auto-migrated, auto-seeded `/tmp/database.sqlite` so the portfolio demo runs out of the box.

---

## CI/CD & Deployment

- **GitHub Actions (`.github/workflows/ci.yml`):** Triggers automatically on every `push` and `pull_request` to `main`. Provisions PHP `8.5` on `ubuntu-latest`, installs Composer packages, generates `.env` and SQLite test database, verifies formatting via **`vendor/bin/pint --test`**, and runs the full **`php artisan test`** suite (PHPUnit `13.5.7`).
- **Vercel Serverless Deployment (`vercel.json`):** Auto-deploys commits pushed to `main` using `vercel-php@0.9.0` (`api/index.php`) and `outputDirectory: "public"`. Explicit static routes serve `/assets/(img|video|fonts)/*` (`immutable`, 1 year) and `/assets/*` (`stale-while-revalidate`) directly from Vercel's Edge CDN before forwarding dynamic routes to Laravel. Writable caches, compiled Blade views, and fallback SQLite live under `/tmp`.

---

## Author

**Kamrul Islam** — Full-Stack Web Developer

- **GitHub:** [@kamru1i](https://github.com/kamru1i)
- **Live App:** [webwing-pied.vercel.app](https://webwing-pied.vercel.app)
- **Admin Demo:** [webwing-pied.vercel.app/admin/login](https://webwing-pied.vercel.app/admin/login)
- **Repository:** [github.com/kamru1i/webwing](https://github.com/kamru1i/webwing)
