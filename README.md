# Web Wing. — Digital Agency Web Platform (Laravel 13)

A full-stack **Laravel 13** digital agency website upgraded from a legacy static HTML/cPanel client site (`web-wing-html`), engineered to preserve every original **GSAP, ScrollSmoother, ScrollTrigger, SplitText, Swiper, and Three.js/WebGL** animation while adding a modular Blade architecture, Eloquent models, database-driven content, validated CSRF-protected AJAX forms, SEO metadata, automated testing, and serverless deployment on **Vercel** (ready for **Supabase PostgreSQL**).

- **Live Demo:** https://webwing-pied.vercel.app
- **Repository:** https://github.com/kamru1i/webwing
- **Original Legacy HTML Repo:** https://github.com/kamru1i/web-wing-html

---

## Key Highlights

- **Preserved Premium Animations:** All original agency motion design — GSAP `ScrollSmoother`, `ScrollTrigger`, `SplitText`, Three.js/WebGL, Swiper carousels, Slick, Magnific Popup, Magic Cursor, Preloader, and `office-work.mp4` parallax video — served cleanly through Laravel's `asset()` helper and Vercel CDN.
- **Modular Laravel 13 Architecture:** Reusable master layout (`resources/views/layouts/app.blade.php`), centralized brand config (`config/webwing.php`), and shared partials for headers, footers, offcanvas navigation, preloader, magic cursor, and back-to-top controls.
- **Database-Driven Content (Eloquent + Seeders):** Migrations, models, and idempotent seeders for `services`, `faqs`, `contact_messages`, and `newsletter_subscribers`.
- **Interactive FAQ Page:** Dynamic Bootstrap 5 accordion backed by the database with live keyword search, category filter pills, and empty-state UX.
- **Upgraded Contact & Newsletter Workflows:**
  - Replaced legacy `assets/mail.php` with Laravel `FormRequest` validation, CSRF tokens, rate limiting (`throttle:5,1` / `throttle:10,1`), and honeypot spam protection.
  - Pre-selects service interest from `/contact?service=<slug>` links across Home & Services pages.
  - Persists every inquiry with a unique `WW-YYYY-XXXX` reference ID and sends email notifications via `ContactMessageReceived` Mailable when SMTP is configured.
  - Working AJAX newsletter signup forms in both Home and Inner footers with duplicate handling.
- **SEO, Accessibility & Error Polish:** Clean `lang="en"` markup, active navigation state, dynamic `<title>` and `<meta name="description">`, canonical URLs, Open Graph/Twitter cards, JSON-LD `Organization` schema, dynamic `/sitemap.xml`, updated `robots.txt`, fixed copy typos, real Google Maps links, and a branded custom `404` page.
- **Automated Testing & CI:** PHPUnit feature test suite covering all public routes, redirects, sitemap XML, branded 404, contact form validation/honeypot/persistence, and newsletter deduplication — verified automatically via GitHub Actions.

---

## Tech Stack

| Layer | Technology |
| --- | --- |
| Backend | Laravel 13 (`^13.17`), PHP 8.5 (local & Vercel), PHP 8.4 (CI) |
| Frontend | Blade Templates, Bootstrap 5, GSAP, Three.js, Swiper, jQuery AJAX |
| Database | SQLite (local dev & Vercel zero-config fallback), **Supabase PostgreSQL** (`pgsql`) ready |
| Testing & CI | PHPUnit 12, GitHub Actions |
| Hosting | Vercel (`vercel-php@0.9.0` serverless entrypoint + CDN static assets) |

---

## Pages & Endpoints

| Method | Path | Description |
| --- | --- | --- |
| `GET` | `/` | Home page with hero, gallery slider, dynamic services showcase, parallax video, approach steps, and CTA |
| `GET` | `/about` | About Us page with parallax hero, smooth-scroll story anchor, collage, and capabilities |
| `GET` | `/service` | Services page with overview cards and stacked GSAP panels (`/services` 301 redirects here) |
| `GET` | `/faq` | Dynamic FAQ accordion with live search and category filter pills |
| `GET` | `/contact` | Project inquiry form with service pre-selection, budget selector, and office info |
| `POST` | `/contact` | Rate-limited, CSRF-protected AJAX endpoint saving inquiries with `WW-YYYY-XXXX` reference ID |
| `POST` | `/newsletter/subscribe` | Rate-limited, CSRF-protected AJAX newsletter signup endpoint with duplicate handling |
| `GET` | `/sitemap.xml` | Dynamic XML sitemap |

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

Visit `http://localhost:8000`.

### Run Automated Tests

```bash
php artisan test
```

---

## Deploying on Vercel with Supabase PostgreSQL

This project deploys directly to Vercel using `vercel.json` (`vercel-php@0.9.0` runtime) and `api/index.php`. Static assets under `public/assets/` (including CSS, JS, fonts, images, and `office-work.mp4`) are routed directly through Vercel's CDN.

### Recommended Environment Variables

| Variable | Value / Description |
| --- | --- |
| `APP_NAME` | `Web Wing` |
| `APP_KEY` | Output of `php artisan key:generate --show` (set as encrypted secret) |
| `APP_URL` | `https://webwing-pied.vercel.app` |
| `DB_CONNECTION` | `pgsql` for Supabase PostgreSQL (defaults to ephemeral `/tmp/database.sqlite` fallback if omitted or `sqlite`) |
| `DB_HOST` | `aws-0-<region>.pooler.supabase.com` |
| `DB_PORT` | `5432` |
| `DB_DATABASE` | `postgres` |
| `DB_USERNAME` | `postgres.<project-ref>` |
| `DB_PASSWORD` | Your Supabase database password |
| `DB_SSLMODE` | `require` |
| `MAIL_MAILER` | Optional: `smtp` (with `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`) to enable inquiry email notifications |

After connecting Supabase credentials, run migrations and seeders once against the PostgreSQL database:

```bash
php artisan migrate --seed --force
```

---

## Roadmap (Planned Enhancements)

- Agency Admin Dashboard (`/admin`) with One-Click Demo Login for portfolio reviewers
- Dynamic Case Studies / Portfolio (`/projects`, `/projects/{slug}`) & Service Detail pages (`/services/{slug}`)
- Interactive Project Cost & Timeline Estimator (`/estimate`)
- Client Inquiry Status Tracker (`/track`) using `WW-YYYY-XXXX` reference codes
- Insights / Blog CMS and Dark/Light theme switcher

---

## License

Developed and maintained by **Kamrul Islam** (`@kamru1i`).
