=== Garuda Mag ===
Contributors: dediariko
Tags: blog, news, three-columns, custom-menu, custom-logo, custom-header, custom-background, featured-images, threaded-comments, translation-ready, editor-style, wide-blocks, block-patterns, block-styles
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.0.113
License: GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A lightweight magazine theme for blogs, news portals and comprehensive content sites, built for Core Web Vitals. No page builder, no jQuery.

== Description ==

Garuda Mag is a classic WordPress theme for blogs, news portals and comprehensive content sites: guides, definitions, statistics and news. It was built from scratch for a real magazine-style publication, then refined on live sites until the homepage, article pages and archives all stayed fast on mobile and desktop.

Most magazine themes trade speed for layout builders and stacked scripts. Garuda Mag takes the opposite route: one stylesheet, one small deferred JavaScript file, subset local fonts, and no jQuery. The magazine layout — three-column homepage, category sections, sidebars, related posts — is rendered by the theme itself, so there is nothing heavy to load before the content appears.

Features:

* Magazine homepage in three columns: left sidebar, recent posts in the center, right sidebar, then category sections
* Automatic table of contents: edge tab with sliding panel on mobile, sticky sidebar on desktop, active-section tracking
* Full dark mode with a header toggle
* Search panel with popular searches and trending posts, through the standard `get_search_form()` so search forms stay filterable
* Clean desktop article sidebar; Related Posts, Recent Post, You Might Also Like and Editor Pick below the article, deduplicated so an article never appears twice on the same page
* Author bio with photo, and author archive pages
* Threaded, moderated comments with the standard comment-reply script
* Custom logo, custom header image and custom background support
* Editor style, wide alignment, block styles and a callout block pattern
* Translation-ready, following the site language
* Accessible: skip link, keyboard-friendly panels, visible focus, reduced-motion support
* SEO-friendly by design: semantic HTML5, clean heading hierarchy, breadcrumbs, related posts scored by category, internal links and title relevance. The theme works alongside your SEO plugin and does not duplicate meta or schema output

Performance notes: the LCP image is preloaded with `fetchpriority` matched to the hero that actually renders, image dimensions are reserved to avoid layout shift, card images ship responsive `srcset` candidates, and the subset Oswald and Inter fonts are served locally with `font-display: swap` — no third-party font requests. Actual scores vary with hosting, plugins and content; the theme removes itself from the bottleneck list.

== Installation ==

1. In your WordPress dashboard, go to Appearance → Themes → Add New → Upload Theme.
2. Upload the `garuda-mag.zip` file, install it, and activate.
3. Assign your menus to the Primary and Footer locations.
4. Optionally set a custom logo, header image and background in Appearance → Customize, and add widgets to the homepage and article sidebars.

Your content, menus and settings stay untouched when you update the theme.

== Frequently Asked Questions ==

= Does Garuda Mag need a page builder or jQuery? =

No. The layouts are rendered by the theme with one stylesheet and one small deferred script.

= Does the theme output its own SEO meta tags or schema? =

No. Titles use the standard WordPress title tag support, and meta, canonical, Open Graph and schema are left to your SEO plugin, so nothing is printed twice.

= Can I change the footer columns and social links? =

Yes. The footer columns, legal links and social links are filterable (`garuda_mag_footer_columns`, `garuda_mag_legal_links`, `garuda_mag_social_links`), and on a regular site they are built from your own categories and pages by default.

= Which languages are supported? =

The theme is translation-ready with the `garuda-mag` text domain and follows the site language for its interface labels.

== Privacy ==

Garuda Mag itself does not collect, store or send visitor data, and it loads no third-party fonts, scripts or trackers. The one exception comes from WordPress core: avatars for commenters and authors are provided by the core Gravatar integration, so when avatars are enabled the visitor's browser requests avatar images from the Gravatar service (Automattic), which can see the visitor's IP address and browser details as part of that request. Site owners who do not want this can turn avatars off in Settings → Discussion.

== Copyright ==

Garuda Mag WordPress Theme, Copyright 2025-2027 Garuda Website
Garuda Mag is distributed under the terms of the GNU GPL v2 or later.

This program is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation, either version 2 of the License, or (at your option) any later version.

This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for more details.

== Resources ==

* Inter font (assets/fonts/inter.woff2, Latin subset) — Copyright 2016 The Inter Project Authors, licensed under the SIL Open Font License 1.1 (see assets/fonts/OFL.txt), source: https://github.com/rsms/inter
* Oswald font (assets/fonts/oswald.woff2, Latin subset) — Copyright 2016 The Oswald Project Authors, licensed under the SIL Open Font License 1.1 (see assets/fonts/OFL.txt), source: https://github.com/googlefonts/OswaldFont
* Inline SVG icons — original artwork drawn for this theme, distributed under the GNU General Public License v2 or later.
* Screenshot (screenshot.jpg) — taken from a clean installation of this theme with sample content, distributed under the GNU General Public License v2 or later.

== Changelog ==

= 1.0.113 =
* Pre-review cleanup for the WordPress.org directory: removed social share buttons and the newsletter form (plugin territory), removed all site-specific service links, logos and copy from the package, generic footer/header built from the site itself, static front page setting respected, keyboard focus traps for panels, complete tab pattern, widget areas displayed, option and image-size prefixes aligned to the theme slug, REST arguments schema, full Resources credits with the OFL license text, and a new screenshot from a clean installation.

= 1.0.113 =
* Author URL now uses the www host (https://www.garuda.website/) consistently across the theme header, footer credit, service links and translation template.

= 1.0.111 =
* Distribution cleanup for the WordPress.org theme directory: `garuda-mag` text domain throughout, readme and copyright notice added, search forms moved to `get_search_form()` with a theme `searchform.php`, oEmbed discovery and host scripts left to WordPress core, comment-reply enqueued for threaded comments, editor style, block pattern and block styles, custom header/background, wide alignment and block styles support, and the standard `.sticky`, `.bypostauthor` and `.gallery-caption` classes.
* Site-specific operations code (static sitemap files, sitemap hit recording, debug log guard, cache and SEO plugin buffer handling, backup scheduling, llms.txt serving and the thumbnail regeneration endpoint) is no longer shipped in the theme package; that functionality belongs in plugins.
* Based on the live 1.0.110 theme, including the inline code-box colour fix for dark mode.
