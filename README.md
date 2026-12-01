# Pillar Partner WP

Pillar Partners corporate website — bilingual (**Arabic RTL** default at `/` and **English LTR** at `/en/`) WordPress + Elementor Free implementation.

## Architecture & Tech Stack

- **CMS & Builder:** WordPress (`PHP 8.2+`) + **Elementor Free** (`4.4.2`, Flexbox Containers, External CSS)
- **Parent / Child Theme:** `hello-elementor` (`3.5.2`) + `hello-elementor-child` (design tokens, self-hosted typography, bilingual header/footer chrome, Elementor parity overrides, UI interactions)
- **Custom Core Plugin:** `pillar-partners-core` (`1.0.0`)
  - Custom Elementor Free widgets (`PP_Service_Accordion_Widget`, `PP_Assessment_Wizard_Widget`, `PP_Careers_Preview_Widget`)
  - Security hardening (`fluentform/nonce_verify`, `wp_targeted_link_rel`, unauthenticated `/wp/v2/users` restriction)
  - Polylang + Fluent Forms AJAX locale routing (`FluentForm_Locale_Fix`)
  - Rank Math UTM/query + `#fragment` 301 redirect ordering fix (`RankMath_Redirect_Query_Fix`)
- **Required Free WordPress.org Plugins:**
  - `elementor` (Elementor Free)
  - `polylang` (bilingual `/` AR RTL & `/en/` EN LTR routing + `hreflang`)
  - `fluentform` (Consultation forms `#3` AR & `#4` EN)
  - `fluent-smtp` (SMTP transport & email logs; local mail captured via LocalWP Mailpit)
  - `seo-by-rank-math` (SEO metadata, XML sitemaps, 28 legacy/EN/PDF 301 redirects)
  - `better-wp-security` (Solid Security baseline)
  - `wpvivid-backuprestore` (backups & staging/migration packaging)
  - `litespeed-cache` *(production Hostinger only — keep deactivated locally)*

## Repository Structure

```text
.
├── .gitignore
├── README.md
├── PROJECT_REGISTER.md            # Conversion & QA checkpoint register
├── CLIENT_EDITING_GUIDE.md        # Non-technical employee guide for Elementor & WP edits
├── wp-config.example.php          # Safe non-secret wp-config reference
└── app/public/wp-content/
    ├── themes/hello-elementor-child/
    │   ├── functions.php
    │   ├── header.php / footer.php / 404.php
    │   ├── inc/                   # setup, enqueue, elementor-fonts, polylang-helpers
    │   ├── template-parts/
    │   └── assets/                # css (tokens, fonts, main, elementor-overrides), js, fonts, icons
    └── plugins/pillar-partners-core/
        ├── pillar-partners-core.php
        ├── includes/              # Elementor loader, FluentForm locale fix, RankMath query+fragment fix
        ├── widgets/               # Service Accordion, Assessment Wizard, Careers Preview
        └── assets/js/             # Assessment Wizard & Careers Preview scripts
```

WordPress core, public WordPress.org plugins/themes, Media Library uploads (`wp-content/uploads/`), LocalWP runtime files (`conf/`, `logs/`, `app/sql/`), and `wp-config.php` are intentionally excluded from Git.

## Safe Local Setup

1. Create a local WordPress site (e.g. in **LocalWP** with PHP 8.2+, Nginx/Apache, MySQL 8.x, and Mailpit).
2. Configure `app/public/wp-config.php` using `wp-config.example.php` as a non-secret reference (supply local DB credentials and fresh WordPress salts).
3. Install `hello-elementor` parent theme and the free WordPress.org plugins listed above (`elementor`, `polylang`, `fluentform`, `fluent-smtp`, `seo-by-rank-math`, `better-wp-security`, `wpvivid-backuprestore`).
4. Place `hello-elementor-child` and `pillar-partners-core` into `wp-content/themes/` and `wp-content/plugins/` (or clone this repo into the site root), then activate both.
5. Import the database and media library separately via WPvivid or WP-CLI, and run:
   ```bash
   wp elementor flush-css --regenerate
   wp rewrite flush --hard
   ```
6. **Before Production Deployment:** Configure authenticated SMTP credentials for `info@pillarpartners.sa` in **FluentSMTP**, enable `litespeed-cache` on Hostinger, and uncheck **Discourage search engines** (`blog_public=1`) while keeping `noindex` on `/store/` and `/en/store-en/`.

## Documentation

- [PROJECT_REGISTER.md](./PROJECT_REGISTER.md) — Converted page IDs, stack decisions, and QA sign-off (`T1`–`T8`).
- [CLIENT_EDITING_GUIDE.md](./CLIENT_EDITING_GUIDE.md) — Step-by-step WordPress & Elementor editing instructions for staff.
