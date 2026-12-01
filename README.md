# Flash SEO — WordPress Theme

[![Live Preview](https://img.shields.io/badge/Live%20Preview-arramuse--lab.github.io-007aff?style=flat-square&logo=githubpages&logoColor=white)](https://arramuse-lab.github.io/FlashSEO-WorpressTheme/)
[![WordPress](https://img.shields.io/badge/WordPress-6.4%2B%20%7C%20Tested%207.1-21759b?style=flat-square&logo=wordpress&logoColor=white)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![License](https://img.shields.io/badge/License-GPLv2%20or%20later-007aff?style=flat-square)](LICENSE)
[![Core Web Vitals](https://img.shields.io/badge/Core%20Web%20Vitals-0.000%20CLS%20%7C%20LCP%20Preload-16a34a?style=flat-square)](https://web.dev/articles/vitals)

**Flash SEO** is an ultra-fast, high-PageSpeed WordPress editorial theme engineered from scratch with **100% clean `wp-seo-*` semantic HTML5 markup** (zero `wp-block-*` bloat), crystal-clear **iOS-inspired Liquid Glass** aesthetics on a seamless background, full **WordPress Dashboard customisation**, **Lighthouse Agentic Browsing** readiness, and built-in **Technical SEO & Schema.org `@graph` JSON-LD**.

> **Interactive Live Preview:** https://arramuse-lab.github.io/FlashSEO-WorpressTheme/ — Try Liquid Glass, Default White, Flat Box, Midnight Glass, Right/Left/No Sidebar, Non-Border mode, Corner Radius, Glass Opacity, Blur & Accent Colours directly in your browser.

[![Flash SEO — Liquid Glass Non-Border 5px Default](assets/images/readme-home.png)](https://arramuse-lab.github.io/FlashSEO-WorpressTheme/)

### Screenshots

**Single Post & Threaded Comments (Non-Border Liquid Glass)**

[![Flash SEO Single Post & Comments](assets/images/readme-single.png)](https://arramuse-lab.github.io/FlashSEO-WorpressTheme/)

**WordPress Dashboard Settings (`Appearance → Flash SEO Settings`)**

[![Flash SEO WordPress Dashboard Settings](assets/images/readme-dashboard.png)](https://arramuse-lab.github.io/FlashSEO-WorpressTheme/)

---

## Highlights

### 1. Liquid Glass & Multi-Style Dashboard Customisation
Configure every visual detail directly from **Appearance → Flash SEO Settings** — no code or page builder required:

- **4 Built-in 1-Click Design Presets:**
  - **Liquid Glass (iOS Clear)** *(Default)* — Crystal-clear translucent lenses (`18%` opacity, `18px` backdrop blur, **Non-Border** mode, **`5px`** corner radius) over a clean seamless ambient background with **zero boxed or grid lines**.
  - **Default (White)** — Crisp white editorial layout with clean card contrast.
  - **Flat Box** — Sharp `0px` boxy geometry with opaque surfaces and zero blur.
  - **Midnight Glass** — Dark obsidian translucent glass with subtle specular highlights.
- **Flexible Layout Controls:**
  - **Sidebar Position:** Right Sidebar, Left Sidebar, or No Sidebar (Full Width).
  - **Card & Panel Borders:** Defaults to **Non-Border (Borderless)** and can be switched anytime to **With Border** across cards, sidebar panels, header, footer, inputs, and thumbnails.
  - **Background Lighting:** Optional smooth ambient light glow behind Liquid Glass (completely free of grid or boxed lines).
  - **Live Sliders:** Box Corner Radius (`0–24px`, default `5px`), Liquid Glass Opacity (`5–100%`, default `18%`), and Backdrop Blur (`0–32px`, default `18px`).
- **Full Colour Palette Pickers:** Canvas background, Glass/Card tint, Accent, Accent hover, Heading text, Body text, and Muted text.
- **Editorial Modules:** Customisable Header Search & CTA button, Sidebar Author Card (with WordPress Media Uploader), Social links, Newsletter card, 4-column More Stories showcase, and Footer copy.

---

### 2. High PageSpeed, GTmetrix & Core Web Vitals
Built against modern [web.dev Core Web Vitals](https://web.dev/articles/vitals) and [GTmetrix](https://gtmetrix.com/web-vitals.htm) guidelines:

- **Zero Cumulative Layout Shift (`0.000 CLS`):** Explicit `width`, `height`, and CSS `aspect-ratio` reservations on every image and container.
- **Fastest Possible LCP:** Automatic `<link rel="preload" as="image">` + `fetchpriority="high"` + `loading="eager"` on above-the-fold hero/featured media, with native `loading="lazy"` and `decoding="async"` below the fold.
- **Self-Hosted Local WOFF2 Variable Fonts:** `Manrope` & `Inter` bundled locally with `<link rel="preload" as="font">` and `font-display: swap` — **0 external Google Fonts DNS/TLS round-trips**.
- **Minimal Front-End Payload:** A single **~1.6 KB deferred vanilla JS** file (`assets/js/main.js`), zero jQuery on the front end, shallow DOM depth, and `content-visibility: auto` on below-the-fold sections.

---

### 3. 100% WordPress.org Theme Directory Compliant + Companion Plugin
Flash SEO passes the official **WordPress Theme Check Plugin** (`0` Required errors, `0` Warnings) by separating design from plugin functionality:

- **Pure Theme (`main` branch / `flash-seo.zip`):** Clean `flash-seo` slug & text domain, `/languages/flash-seo.pot`, WCAG AA contrast defaults, native **Social Links Menu** (`Appearance → Menus`), editor stylesheet, all required classic theme CSS classes, and 100% GPLv2+ assets.
- **Post-Activation Onboarding Notice:** After activating Flash SEO, a dismissible core WordPress `admin_notices` banner guides users to activate/install the optional **Flash SEO Companion** plugin or install any compatible popular WordPress.org SEO plugin (**Yoast SEO**, **Rank Math SEO**, **All in One SEO**, **SEOPress**, or **The SEO Framework**).
- **Optional Companion Plugin ([`companion-plugin` branch](https://github.com/arramuse-lab/FlashSEO-WorpressTheme/tree/companion-plugin)):** Adds built-in Technical SEO (Meta Descriptions, Non-Singular Canonicals, `wp_robots` `noindex, follow` on search & 404, Open Graph, Twitter Cards, connected Schema.org `@graph` JSON-LD, WooCommerce `MerchantReturnPolicy`), dynamic `/llms.txt` Markdown endpoint for Lighthouse Agentic Browsing, and optional emoji/non-singular block CSS trimming — with **automatic yield** whenever any of the 5 major SEO plugins above is active:

| SEO Plugin | Compatibility / Auto-Yield |
| --- | --- |
| Yoast SEO | Full Compatibility & Auto-Yield |
| Rank Math SEO | Full Compatibility & Auto-Yield |
| All in One SEO (AIOSEO) | Full Compatibility & Auto-Yield |
| SEOPress | Full Compatibility & Auto-Yield |
| The SEO Framework | Full Compatibility & Auto-Yield |

---

## Installation

### Option 1: Upload WordPress.org-Ready ZIP (Recommended)
1. Download the theme package (`flash-seo.zip`) from the [Releases](https://github.com/arramuse-lab/FlashSEO-WorpressTheme/releases) page (or clone `main` into `wp-content/themes/flash-seo`).
2. Go to **WordPress Dashboard → Appearance → Themes → Add New Theme → Upload Theme**, upload `flash-seo.zip`, and click **Activate**.
3. Open **Appearance → Flash SEO Settings** to customise your preset, sidebar layout, border mode, corner radius, and colours.
4. *(Optional)* Follow the post-activation welcome notice to activate/upload **`flash-seo-companion.zip`** or install your preferred WordPress.org SEO plugin.

### Option 2: Git Clone into `wp-content/themes`
```bash
cd wp-content/themes
git clone https://github.com/arramuse-lab/FlashSEO-WorpressTheme.git flash-seo
```
Then activate **Flash SEO** from **Appearance → Themes**.

---

## Theme Structure

```text
flash-seo/
├── assets/
│   ├── css/
│   │   ├── admin.css          # Scoped WP Dashboard settings styles
│   │   ├── editor-style.css   # Editor typography parity
│   │   └── theme.css          # 100% wp-seo-* front-end stylesheet + WP classic classes
│   ├── fonts/
│   │   ├── inter-variable-latin.woff2
│   │   └── manrope-variable-latin.woff2
│   ├── images/
│   │   └── default-avatar.svg # Original GPLv2+ default editor avatar
│   └── js/
│       ├── admin.js           # Preset switcher, sliders & media uploader
│       └── main.js            # Lightweight deferred vanilla JS (~1.6 KB)
├── inc/
│   ├── admin-notice.php       # Dismissible onboarding & companion/SEO recommendation notice
│   ├── breadcrumbs.php        # Semantic presentational breadcrumb trail
│   ├── performance.php        # Presentational local font & LCP image preloading
│   ├── settings.php           # WP Dashboard settings page & dynamic CSS tokens
│   └── setup.php              # Theme supports, menus (incl. Social Links Menu) & helpers
├── languages/
│   └── flash-seo.pot          # Translation template (text domain: flash-seo)
├── template-parts/
│   ├── breadcrumbs.php        # Accessible breadcrumb template
│   ├── more-stories.php       # 4-column More Stories showcase
│   └── post-card.php          # Editorial post card component (sticky-post ready)
├── 404.php
├── archive.php
├── comments.php
├── footer.php
├── functions.php
├── header.php
├── index.php
├── page.php
├── search.php
├── searchform.php             # Declarative WebMCP search form
├── sidebar.php
├── single.php
├── style.css
├── screenshot.png
├── readme.txt
└── LICENSE
```

---

## Author & License

- **Theme Name:** Flash SEO
- **Theme URI:** https://github.com/arramuse-lab/FlashSEO-WorpressTheme
- **Author:** [Komara](https://github.com/arramuse-lab)
- **Contributors:** Komara
- **License:** [GNU General Public License v2 or later](https://www.gnu.org/licenses/gpl-2.0.html) — see [LICENSE](LICENSE) for full terms.
