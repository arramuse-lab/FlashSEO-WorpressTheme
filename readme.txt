=== Flash SEO Companion ===
Contributors: Komara
Tags: seo, schema, json-ld, llms-txt, woocommerce
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Technical SEO, Schema.org @graph, WooCommerce MerchantReturnPolicy, /llms.txt Agentic Browsing and performance companion for Flash SEO.

== Description ==

Flash SEO Companion adds lightweight, standards-compliant technical SEO, structured data, and performance enhancements designed to pair cleanly with the Flash SEO theme — while working with any WordPress theme.

Features:

* Contextual meta descriptions for posts, pages, archives, and the homepage.
* Non-singular canonical links (singular views remain handled natively by WordPress core; omitted on search and 404).
* `wp_robots` filtering (`noindex, follow`) on search results and 404 views.
* Open Graph and Twitter Cards metadata.
* Connected Schema.org `@graph` JSON-LD (`Organization`, `WebSite` + `SearchAction`, `ImageObject`, `BreadcrumbList`, `WebPage` / `CollectionPage` / `SearchResultsPage` / `ProfilePage`, `BlogPosting`, and `Person`).
* WooCommerce `MerchantReturnPolicy` structured data enrichment for product offers and store organisation schema.
* Automatic yield whenever Yoast SEO, Rank Math, All in One SEO, SEOPress, or The SEO Framework is active.
* Dynamic `/llms.txt` Markdown endpoint for Lighthouse Agentic Browsing readiness (automatically yields to physical `llms.txt` files).
* Optional WordPress emoji/head cleanup and non-singular unused core block CSS unloading.

== Installation ==

1. Upload `flash-seo-companion.zip` via Plugins -> Add New -> Upload Plugin.
2. Activate the plugin.
3. Configure options under Settings -> Flash SEO Companion.

== Changelog ==

= 1.0.0 =
* Initial release.
