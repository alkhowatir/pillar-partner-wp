# Pillar Partners — WordPress + Elementor Free Conversion Register

> **Continuity Rule:** Resume from the latest verified checkpoint. Original static site (`d:\One Drive\Me\My Projects\Websites\Pillar Partners\pillar-partners-corporate`) is strictly READ-ONLY.

---

## 1. Project Context & Active Checkpoint

- **Project / Site Name:** `pillar-partners` (ID `mjOQmX5wG`, independent of `wp-test-demo`)
- **LocalWP Path & URL:** `C:\Users\abdul\Local Sites\pillar-partners\app\public` | `http://localhost:10011` (`pillar-partners.local`)
- **Admin Login:** `http://localhost:10011/wp-admin/` (local WordPress administrator account)
- **Source Reference (Read-Only):** `d:\One Drive\Me\My Projects\Websites\Pillar Partners\pillar-partners-corporate` (verified untouched: 138/138 files identical)
- **Production Target:** Local Only (no Hostinger/DNS/GitHub remote changes)
- **Current Checkpoint:** **100% Local Backend Ready & Verified (T1–T8 passed)** — Ready for user review before any staging/Hostinger deployment discussion.
- **Locked Stack Decisions:**
  - Parent Theme: `hello-elementor` (`3.5.2`) | Active Child Theme: `hello-elementor-child`
  - Core Plugin: `pillar-partners-core` (`1.0.0`, active)
  - Builder: `elementor` (`4.4.2`, Free only, Flexbox Containers active, External CSS)
  - Bilingual: `polylang` (`3.9.2`, Free — `/` = Arabic RTL `page_id=25`, `/en/` = English LTR `page_id=30`)
  - Forms + Mail: `fluentform` (`6.2.17`, Consultation AR `#3`, EN `#4`) + `fluent-smtp` (`2.4.5`, unconfigured locally; Mailpit captures local mail) (Careers kept preview-only via `pp_careers_preview`)
  - SEO + Redirects: `seo-by-rank-math` (`1.0.283`, 28 legacy/EN/PDF 301 redirects with UTM+fragment ordering fix, Store `noindex`, `elementor_library` excluded from sitemap)
  - Backups & Security: `wpvivid-backuprestore` (`0.9.140`) + `better-wp-security` (`10.0.7`)
  - Live-only (inactive locally): `litespeed-cache` (`7.9.4`)

---

## 2. Converted Pages & IDs

| Route Key | Arabic Page (`/` RTL) | English Page (`/en/` LTR) | Template |
| :--- | :--- | :--- | :--- |
| **Home** | ID `25` (`/`) | ID `30` (`/en/`) | `elementor_header_footer` |
| **Advisory** | ID `26` (`/advisory/`) | ID `31` (`/en/advisory-en/`) | `elementor_header_footer` |
| **Consultation** | ID `27` (`/consultation/`) | ID `32` (`/en/consultation-en/`) | `elementor_header_footer` |
| **Careers** | ID `28` (`/careers/`) | ID `33` (`/en/careers-en/`) | `elementor_header_footer` |
| **Store** | ID `29` (`/store/`) *(noindex)* | ID `34` (`/en/store-en/`) *(noindex)* | `elementor_header_footer` |

---

## 3. Workstream & Subagent Ownership

| Track | Owner | Exclusive Write Scope | Status | Verification Evidence |
| :--- | :--- | :--- | :--- | :--- |
| **T1 — Environment & Stack** | Main Agent | LocalWP config, `wp-config.php`, plugin/theme installs, 19 media imports | `Done` | Site running at `http://localhost:10011`; `blog_public=0` |
| **T2 — Child Theme & Tokens** | Theme Specialist + Main | `wp-content/themes/hello-elementor-child/` | `Done` | All PHP `php -l` clean; `app.js` `node --check` clean; fonts & icons ported |
| **T3 — Core Plugin & Custom Widgets** | Plugin Specialist + Main | `wp-content/plugins/pillar-partners-core/` | `Done` | `php -l` & `node --check` clean; 3 editable widgets + `/wp/v2/users` restricted |
| **T4 — Elementor Pages & Forms** | Main Agent | Pages `25`–`34`, Fluent Forms `#3`/`#4`, Polylang menus | `Done` | All 10 URLs `200 OK`; zero HTML widget dumps |
| **T5 — SEO, Redirects & QA** | Browser QA + Main | Rank Math, Chrome QA (`1440x900`, `768x1024`, `390x844`), Elementor editability | `Done` | `debug.log` 0 bytes; 0 console/404 errors; round-trip edit verified on `post=26` |
| **T6 — Full-Bleed Header & Footer Fix** | Header, Footer & QA Specialists | `wp-content/themes/hello-elementor-child/assets/css/main.css` | `Done` | Raised specificity over `hello-elementor/assets/css/theme.css` (`(0,2,1)` / `(0,3,0)`); verified full-bleed header/footer + aligned inner containers across AR/EN at `1440x900` & `390x844` |
| **T7 — Contact, Forms & Link Audit** | Contact, Forms, Nav & QA Specialists | `pillar-partners-core.php`, `class-pp-careers-preview-widget.php`, `polylang-helpers.php`, Pages `25`/`30` links, Rank Math redirects `#27`/`#28` | `Done` | All 10 pages + 28 redirects `200`/`301->200`; `fluentform/nonce_verify` (`422` bogus / `200` valid); DB + Mailpit verified & test data cleaned; zero CSS/visual changes |
| **T8 — Final Backend Completion (UTM Redirects & EN Form Localization)** | Nav/Footer, Forms, Redirects & Independent QA Specialists | `class-rankmath-redirect-query-fix.php`, `class-fluentform-locale-fix.php`, `pillar-partners-core.php` | `Done` | All 28 redirects + UTM `#fragment` scrolling (`/?utm_source=...#about`, `/en/?utm_source=...#about`) passed; Form `#4` EN errors verified even with `pll_language=ar` cookie; 10 routes × `1440x900`/`390x844` clean; `debug.log` 0 bytes; zero CSS/Elementor/source changes |
