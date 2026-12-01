# mohaddam.com — Mohammad Adam, Sports Lawyer

A luxury personal portfolio for **Mohammad Adam**, sports lawyer and legal advisor to a professional sports club in Qatar. It comes with its own dashboard for writing articles and managing the photo gallery.

## Pages

| Page | URL |
|---|---|
| Home | `/` |
| About | `/about` |
| Areas of Practice | `/practice-areas` |
| Articles (list + single) | `/articles`, `/articles/{slug}` |
| Gallery | `/gallery` |
| Contact | `/contact` |
| **Admin dashboard** | `/admin` |

## Languages

The site is **bilingual**. English is at `/` and Arabic at `/ar/` (full right-to-left layout, Amiri and IBM Plex Sans Arabic fonts). A switcher in the header keeps visitors on the same page.

- Interface text: `app/lang/en.php` and `app/lang/ar.php` (same keys in both)
- Articles: the editor has **English | العربية** tabs. A missing Arabic version falls back to English with a short note, and vice versa.
- Gallery: each photo has an English and an Arabic caption
- Settings: Arabic name, title, address, hours and Google description
- The database upgrades itself automatically when new columns are added (`migrate_schema()` in `app/schema.php`)

## Features

- **Motion design:** first-visit preloader, page-transition curtain, word-by-word headline reveals, image wipe reveals, parallax, a pinned horizontal practice-area scroll, a scroll-reactive marquee, animated counters, a custom cursor and magnetic buttons (GSAP + ScrollTrigger + Lenis smooth scroll).
- **Accessibility:** respects the visitor's *reduce motion* setting, has a skip link and keyboard-friendly menus and lightbox, and keeps content visible if JavaScript fails.
- **Dashboard (`/admin`):**
  - Articles: rich-text editor, cover image, images inside articles, drafts, scheduled publishing, featured flag, categories, SEO fields
  - Gallery: drag-and-drop multi-photo upload (auto-resized to WebP), albums, captions that save automatically, drag-to-reorder
  - Messages: inbox for the contact form (also emailed)
  - Settings: portrait photo, contact details, social links, home-page numbers, password
- **Security:** hashed passwords, CSRF protection, login rate limiting, an HTML allow-list sanitizer for articles, upload type checking, no script execution in `/uploads`, and secure session cookies.
- **SEO:** meta and Open Graph tags, JSON-LD, `sitemap.xml`, `robots.txt`, clean URLs.

## Tech

Plain **PHP 8.1+** and **MySQL** (no framework and no build step), so it runs on any Hostinger plan. The front end is hand-written CSS and JS, with self-hosted vendor libraries in `assets/vendor/`.

```
index.php            Front controller (all requests)
.htaccess            Routing, HTTPS, security headers, caching
config.sample.php    Copy to config.php on the server
app/
  bootstrap.php      Loads config, DB, helpers, session
  routes/public.php  Public pages
  routes/admin.php   Dashboard
  views/             Templates (public + admin)
  sanitize.php       Article HTML sanitizer
  images.php         Upload processing (resize -> WebP)
  schema.php         Database tables + sample content
assets/              CSS, JS, images, vendor libraries
uploads/             User uploads (not in Git)
```

## Run locally

```bash
cp config.sample.php config.php   # set driver to 'sqlite' for local use
php -S localhost:8080 index.php
```

Open http://localhost:8080. You'll be taken to `/admin/setup` to create the admin account.

## Deploy

See **[DEPLOYMENT.md](DEPLOYMENT.md)** for the GitHub → Hostinger guide.
