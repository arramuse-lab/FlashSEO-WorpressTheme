=== Flash SEO ===
Contributors: komara
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

An ultra-fast, high-PageSpeed, Technical SEO & Agentic-Browsing-ready WordPress theme with crystal-clear iOS Liquid Glass, Default White, Flat Box and Midnight Glass designs customisable directly from the WordPress Dashboard.

== Description ==

Flash SEO is engineered from the ground up with clean `wp-seo-*` semantic HTML5 markup, minimal DOM depth, zero render-blocking scripts and full WP Dashboard customisation.

Key features:
* WP Dashboard Theme Settings (Appearance -> Flash SEO Settings):
  - 1-click Design Presets: Liquid Glass (iOS Clear — default Non-Border with 5px corner radius), Default (White), Flat Box (0px sharp boxes) and Midnight Glass on a clean seamless background (no boxed or grid lines).
  - Sidebar Position: Right Sidebar, Left Sidebar or No Sidebar (Full Width).
  - Card & Panel Borders: Defaults to Non-Border (Borderless) and switchable to With Border across cards, sidebar panels, header, footer, inputs and thumbnails.
  - Real-time sliders for Box Corner Radius (0–24px, default 5px), Liquid Glass Opacity (5–100%, default 18%) and Backdrop Blur (0–32px, default 18px).
  - Full Colour Pickers for Canvas, Glass/Card Tint, Accent, Accent Hover, Heading, Body and Muted text.
  - Customisable Header controls, Sidebar Author card (with WP Media Uploader), Social links, Newsletter card, More Stories showcase and Footer text.
* High PageSpeed, GTmetrix & Core Web Vitals Optimisations:
  - Self-hosted variable WOFF2 fonts (Manrope & Inter) with `<link rel="preload" as="font">` and zero external font lookups.
  - Above-the-fold LCP image preload with `fetchpriority="high"` and `loading="eager"`; below-the-fold lazy loading with explicit `width`/`height` for 0.000 CLS.
  - Deferred <1 KB vanilla JS navigation (zero jQuery on the front end) and optional unloading of unused core block CSS on archive/index/search/404 pages.
  - `content-visibility: auto` on below-the-fold sections.
* Lighthouse Agentic Browsing Readiness:
  - Dynamic `/llms.txt` Markdown summary endpoint (auto-yields to physical files).
  - Declarative WebMCP attributes (`toolname`, `tooldescription`) on the search form.
  - Complete ARIA landmarks, explicit programmatic labels on every interactive control and shallow server-rendered accessibility tree.
* Technical SEO & Schema.org JSON-LD (automatically yields when Yoast SEO, Rank Math, AIOSEO, SEOPress, or The SEO Framework is active):
  - Contextual meta descriptions across posts, pages, archives and homepage.
  - Non-singular canonical links for home, pagination and archives (singular handled by core without duplicates; omitted on search and 404).
  - `wp_robots` filtering (`noindex, follow`) on search results and 404 views.
  - Complete Open Graph and Twitter Cards metadata.
  - Connected Schema.org `@graph` JSON-LD (Organization, WebSite + SearchAction, ImageObject, BreadcrumbList, WebPage/CollectionPage/SearchResultsPage/ProfilePage, BlogPosting, Person).
  - WooCommerce `MerchantReturnPolicy` enrichment for product offers and store organisation schema.

== Installation ==

1. In your WordPress admin panel, go to Appearance -> Themes and click "Add New Theme".
2. Upload the Flash SEO zip archive and activate it.
3. Open Appearance -> Flash SEO Settings to select your design preset, sidebar position, borderless toggle, colours and SEO/performance options.

== Copyright ==

Flash SEO WordPress Theme, Copyright (C) 2026 Komara.
Flash SEO is distributed under the terms of the GNU General Public License v2 or later.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

== Third-Party Resources ==

* Manrope font — SIL Open Font License 1.1 (https://github.com/sharanda/manrope)
* Inter font — SIL Open Font License 1.1 (https://github.com/rsms/inter)
* Default sidebar editor portrait (assets/images/editor-avatar.jpg) — Original artwork created for Flash SEO, licensed under GPLv2 or later.

== Changelog ==

= 1.0.0 =
* Initial release.
