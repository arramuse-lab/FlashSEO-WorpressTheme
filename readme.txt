=== Flash SEO ===
Contributors: Komara
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Fast WordPress editorial theme with Liquid Glass, Default White, Flat Box and Midnight Glass styles, Non-Border mode and local WOFF2 fonts.

== Description ==

Flash SEO is a lightweight, fast-loading WordPress editorial theme engineered with clean semantic HTML5 markup, minimal DOM depth, zero render-blocking scripts, and complete customisation directly from the WordPress Dashboard.

Key features:

* WP Dashboard Theme Settings (Appearance -> Flash SEO Settings):
  * 1-click Design Presets: Liquid Glass (iOS Clear — default Non-Border with 5px corner radius), Default (White), Flat Box (0px sharp boxes), and Midnight Glass on a clean seamless background with no boxed or grid lines.
  * Sidebar Position: Right Sidebar, Left Sidebar, or No Sidebar (Full Width).
  * Card & Panel Borders: Defaults to Non-Border (Borderless) and switchable to With Border across cards, sidebar panels, header, footer, inputs, and thumbnails.
  * Real-time sliders for Box Corner Radius (0-24px, default 5px), Liquid Glass Opacity (5-100%, default 18%), and Backdrop Blur (0-32px, default 18px).
  * Full Colour Pickers for Canvas, Glass/Card Tint, Accent, Accent Hover, Heading, Body, and Muted text (WCAG AA contrast defaults).
  * Customisable Header controls, Sidebar Author card (with WordPress Media Uploader), Newsletter CTA card, More Stories 4-column showcase, and Footer text.
* Native WordPress Social Links Menu: Assign your links to Appearance -> Menus -> Social Links Menu for auto-detected inline SVG social icons.
* Block Editor Ready: Includes Liquid Glass custom block styles, ready-to-use editorial block patterns, editor stylesheet parity, and optional Custom Header & Custom Background support.
* Fast Loading & Core Web Vitals Focus:
  * Self-hosted variable WOFF2 fonts (Manrope & Inter) with head preload and zero external font requests.
  * Above-the-fold featured image preload with fetchpriority="high" and loading="eager", plus explicit dimensions for visual stability.
  * Lightweight deferred vanilla JavaScript navigation (zero jQuery on the front end).
* SEO Plugin Friendly: Clean single H1 hierarchy, semantic landmarks, accessible breadcrumbs, and seamless compatibility with popular WordPress.org SEO plugins.

== Installation ==

1. In your WordPress admin panel, go to Appearance -> Themes and click "Add New Theme".
2. Upload the `flash-seo.zip` archive and click "Activate".
3. Open Appearance -> Flash SEO Settings to select your design preset, sidebar position, border mode, corner radius, colours, and layout options.
4. Optionally assign menus under Appearance -> Menus to Primary Navigation, Social Links Menu, and Footer Links.

== Frequently Asked Questions ==

= How do I enable Meta Descriptions, XML Sitemaps, or Schema.org JSON-LD? =

In line with WordPress.org theme guidelines, Flash SEO keeps presentation strictly separated from plugin functionality. After activation you can install any compatible SEO plugin from the official WordPress.org Plugin Directory (such as Yoast SEO, Rank Math SEO, All in One SEO, SEOPress, or The SEO Framework).

= How do I switch between Liquid Glass, Default White, Flat Box, and Midnight Glass? =

Go to Appearance -> Flash SEO Settings, select any of the four preset tiles, adjust borders or corner radius if desired, and click Save Flash SEO Settings.

= How do I add social media icons? =

Go to Appearance -> Menus, create a menu with Custom Links to your social profiles, and assign it to the "Social Links Menu" display location.

== Privacy ==

Flash SEO does not collect, track, or transmit any personal user data, does not include telemetry or analytics scripts, and bundles all fonts (Manrope and Inter WOFF2) and icons locally with zero external third-party requests.

== Changelog ==

= 1.0.4 =
* Maintenance version bump for WordPress.org Theme Directory release packaging.

= 1.0.3 =
* Added footer author credit link ("Developed by Komara") pointing to the Author URI defined in style.css.

= 1.0.2 =
* Added custom Liquid Glass block styles (`register_block_style`) and editorial block patterns (`register_block_pattern`).
* Added `wp-block-styles`, optional `custom-header`, and `custom-background` theme supports for full WordPress.org Theme Check zero-recommendation compliance.

= 1.0.1 =
* Improved keyboard focus management for mobile navigation, skip link, and admin preset tiles.
* Added fallback titles and clickable dates for untitled posts, float clearing (`flow-root`), table styling, and mobile long-word overflow protection.
* Prefixed all template loop variables, respected localized WordPress date formats, and added Privacy documentation.

= 1.0.0 =
* Initial release.

== Copyright ==

Flash SEO WordPress Theme, Copyright 2026 Komara.
Flash SEO is distributed under the terms of the GNU General Public License v2 or later.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

== Resources ==

* Manrope Font — Copyright 2018-2023 Mikhail Sharanda, SIL Open Font License 1.1, https://github.com/sharanda/manrope
* Inter Font — Copyright 2016-2024 Rasmus Andersson, SIL Open Font License 1.1, https://github.com/rsms/inter
* Default Editor Avatar (`assets/images/default-avatar.svg`) — Copyright 2026 Komara, GNU General Public License v2 or later.
* Theme Screenshot (`screenshot.png`) — Original vector/UI demonstration artwork, Copyright 2026 Komara, GNU General Public License v2 or later.
