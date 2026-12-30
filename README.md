# Web Wing. — Digital Agency Web Platform (Laravel 13)

A full-stack **Laravel 13** digital agency platform upgraded from a legacy static HTML/cPanel client website (`web-wing-html`). It preserves every active **GSAP 3.15 (`ScrollSmoother`, `ScrollTrigger`, `SplitText`) & Swiper 14** animation while adding **WebP `<x-picture>` lazy loading**, a compressed **lazy-played hero video**, **dynamic Case Studies**, **deep Service Detail pages**, a full **Agency Admin Dashboard with One-Click Demo Recruiter Login**, vanilla **Fetch API** AJAX forms, **Supabase PostgreSQL** readiness, automated **PHPUnit 13 + Laravel Pint + GitHub Actions CI**, and live serverless deployment on **Vercel** with immutable CDN caching.

- **Live Demo:** https://webwing-pied.vercel.app
- **Demo Admin Console:** https://webwing-pied.vercel.app/admin/login *(One-Click Demo Access available)*
- **Repository:** https://github.com/kamru1i/webwing
- **Original Legacy HTML Backup Repo:** https://github.com/kamru1i/web-wing-html

---

## Key Highlights

- **Modernized Motion & Media Performance:** Upgraded to **jQuery 4.1.0**, **Bootstrap 5.3.9**, **GSAP 3.15.1** (`ScrollSmoother`, `ScrollTrigger`, `SplitText`, `ScrollToPlugin`), **Swiper 14.5**, and **Chroma 2.4.2**, removing **2.4 MB** of dead legacy scripts/CSS (`three.js`, `tween-max.js`, `range-slider.js`, `scroll-magic.js`, etc.). Uses a reusable `<x-picture>` component serving `.webp` companions with intrinsic `width`/`height` and `loading="lazy"`, a compressed **1.3 MB** `office-work.mp4` (**-71.8%**) with WebP poster and `IntersectionObserver` lazy playback, and immutable Vercel CDN caching headers.
- **Dynamic Case Studies & Portfolio (`/projects`, `/projects/{slug}`):** Filterable portfolio with live search, category pills, quantified impact metrics, challenge/solution breakdowns, tech stacks, galleries, and related work.
- **Service Detail Pages (`/services/{slug}`):** Dedicated capability pages with deliverables, 4-step delivery process, tech stack tags, related case studies, and pre-selected quote links.
- **Agency Admin Dashboard (`/admin`):**
  - Protected by Laravel Auth + `EnsureAdmin` middleware with a **One-Click Demo Recruiter Login** (`demo@webwing.co.uk`)
  - KPI analytics overview & recent activity feed
  - Inquiries inbox with search, status filtering (`new`, `in_review`, `replied`, `archived`), workflow updates & delete
  - Full CRUD CMS for **Case Studies**, **Services**, and **FAQs**
  - Newsletter subscriber management & **formula-safe CSV export**
- **Validated AJAX Contact & Newsletter Workflows:** Replaced legacy `assets/mail.php` with `FormRequest` validation, CSRF tokens, rate limiting (`throttle:5,1` / `throttle:10,1`), honeypot spam protection, unique `WW-YYYY-XXXX` reference IDs, and optional SMTP notifications via `ContactMessageReceived` Mailable.
- **SEO & Quality Engineering:** Clean `lang="en"` markup, active navigation state, Open Graph/Twitter cards, JSON-LD `Organization` schema, expanded dynamic `/sitemap.xml`, branded `404` page, security headers middleware (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`), **Supabase PostgreSQL RLS** schema, **31 automated PHPUnit 13 tests**, Laravel Pint code-style enforcement, and GitHub Actions CI.

---

## Tech Stack

| Layer | Technology |
| --- | --- |
| Backend | Laravel 13 (`^13.50`), PHP 8.5 (local, Vercel & CI) |
| Frontend | Blade Templates, Bootstrap `5.3.9`, jQuery `4.1.0`, GSAP `3.15.1`, Swiper `14.5`, Vanilla Fetch API (Vite `8.4` / Tailwind `4.3` toolchain) |
| Database | **Supabase PostgreSQL 17** (`pgsql`, RLS enabled) · SQLite local dev & zero-config fallback |
| Auth & Security | Laravel Session Auth (encrypted cookies on Vercel), `EnsureAdmin` middleware, `SecurityHeaders` middleware, CSRF, Honeypot, Rate Limiting, `DEMO_ADMIN_ENABLED` toggle |
| Testing & CI | PHPUnit `13.5`, Laravel Pint, GitHub Actions (PHP 8.5) |
| Hosting | Vercel (`vercel-php@0.9.0` serverless entrypoint + CDN static assets) |

---

## Pages & Endpoints

| Method | Path | Description |
| --- | --- | --- |
| `GET` | `/` | Home page with hero, gallery slider, dynamic services showcase, parallax video, approach steps & CTA |
| `GET` | `/about` | About Us page with parallax hero, smooth-scroll story anchor & capabilities |
| `GET` | `/service` | Services overview with stacked GSAP panels (`/services` 301 redirects here) |
| `GET` | `/services/{slug}` | Deep Service Detail page (deliverables, workflow, tech stack, related case studies) |
| `GET` | `/projects` | Filterable Case Studies portfolio with live search & category pills |
| `GET` | `/projects/{slug}` | Full Case Study breakdown (metrics, challenge, solution, stack, gallery) |
| `GET` | `/faq` | Dynamic FAQ accordion with live search & category filters |
| `GET` | `/contact` | Inquiry form with `?service=` pre-selection, budget selector & office details |
| `POST` | `/contact` | Rate-limited AJAX inquiry submission returning `WW-YYYY-XXXX` reference ID |
| `POST` | `/newsletter/subscribe` | Rate-limited AJAX newsletter subscription with duplicate handling |
| `GET` | `/sitemap.xml` | Dynamic XML sitemap including all services & published case studies |
| `GET/POST` | `/admin/login` | Admin login & One-Click Demo Recruiter Login (`/admin/demo-login`) |
| `GET` | `/admin` | Protected KPI overview dashboard |
| `GET/PATCH/DELETE` | `/admin/inquiries` | Inquiry inbox, filter, status workflow & delete |
| `GET/DELETE` | `/admin/subscribers` | Newsletter subscriber list & `/admin/subscribers/export` CSV download |
| `CRUD` | `/admin/projects`, `/admin/services`, `/admin/faqs` | Full content management reflected live on public routes |

---

## Local Setup

```bash
git clone https://github.com/kamru1i/webwing.git
cd webwing
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Visit `http://localhost:8000` (or `http://localhost:8000/admin/login` for the Admin Console).

### Run Automated Tests

```bash
php artisan test
```

---

## Deploying on Vercel with Supabase PostgreSQL

This repository includes a dedicated Supabase PostgreSQL schema (with **Row Level Security** enabled on all tables) and supports both standard Laravel `DB_*` variables and Vercel Marketplace Supabase `POSTGRES_*` variables automatically (with `PDO::ATTR_EMULATE_PREPARES => true` for Supavisor pooler compatibility).

To bind Vercel to your Supabase project (`webwing`, ref `drizpgqjgxuxqxzyttet`, region `us-east-1`):
1. Connect the Supabase integration in **Vercel Project Settings → Integrations** (or set `DB_CONNECTION=pgsql`, `DB_URL=<session-pooler-uri>`, `DB_SSLMODE=require` in **Environment Variables**).
2. Redeploy the latest commit — if unset, Vercel falls back seamlessly to auto-seeded `/tmp/database.sqlite` so the demo remains live.

---

## License

Developed and maintained by **Kamrul Islam** (`@kamru1i`).
