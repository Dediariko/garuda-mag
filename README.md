# Garuda Mag

**An SEO-friendly, lightweight WordPress magazine theme built for Core Web Vitals — no page builder, no jQuery.**

Garuda Mag is a classic WordPress theme for blogs, news portals, and comprehensive content sites: guides, definitions, statistics, and news. It was built from scratch for a real magazine-style publication, then refined on live sites until the homepage, article pages, and archives all stayed fast on mobile and desktop.

Live demo: [Garuda Website Blog](https://www.garuda.website/blog/)

![Garuda Mag homepage](screenshot.png)

## Why Garuda Mag

Most magazine themes trade speed for layout builders and stacked scripts. Garuda Mag takes the opposite route: one minified stylesheet, one small deferred JavaScript file, subset local fonts, and no jQuery. The magazine layout — three-column homepage, category sections, sidebars, related posts — is rendered by the theme itself, so there is nothing heavy to load before the content appears.

## Core Web Vitals & Performance

Core Web Vitals are a first-class goal, not an afterthought:

- LCP image preloaded with `fetchpriority`, matched to the hero that actually renders
- Zero layout shift by design: image dimensions, reserved space, CLS 0 in lab tests
- One minified CSS file and one small deferred JS file; no jQuery, no page builder
- Subset local Oswald + Inter fonts, `font-display: swap`, no third-party font requests
- Responsive card images with correct `sizes`, lazy loading below the fold
- Measured on a live site: PageSpeed homepage 98 desktop, article 99 desktop, LCP under 1s desktop

Actual scores vary with hosting, plugins, and content; the theme removes itself from the bottleneck list.

## SEO-Friendly by Design

- Semantic HTML5 with a clean heading hierarchy
- Breadcrumbs, author archives with author photo and bio
- Related posts scored by category, internal links, tags, and title relevance
- An article never appears twice on the same page — homepage, sidebar, and related sections are deduplicated
- Automatic table of contents for long-form guides and definitions
- Clean internal linking structure: pillar, cluster, and related sections out of the box
- Works alongside your SEO plugin; the theme does not duplicate meta or schema output

## Features

- Magazine homepage in three columns: left sidebar, recent posts in the center, right sidebar, then category sections
- Automatic table of contents: edge tab with sliding panel on mobile, sticky sidebar on desktop, active-section tracking
- Full dark mode with a header toggle
- Search panel with popular searches and trending posts
- Clean desktop article sidebar; Related Posts, Recent Post, You Might Also Like, and Editor Pick below the article
- Author bio with photo, author archive pages with photo
- Moderated comments, threaded replies
- Social icons in the footer, legal links row, footer credit
- Translation-ready, following the site language
- Accessible: skip link, keyboard-friendly panels, visible focus, reduced-motion support
- Touch targets at least 32px tall on tags, author and comment links, and chips; muted, link, button, tab, and footer colors meet contrast ratios

## Requirements

| Requirement | Version |
| --- | --- |
| WordPress | 6.3 or later |
| PHP | 8.1 or later |

## Installation

1. Download `garuda-mag.zip` from [GitHub Releases](../../releases).
2. In WordPress, go to **Appearance → Themes → Add New → Upload Theme**.
3. Upload the ZIP, install, and activate.
4. Assign your menus to the **Primary** and **Footer** locations, then add widgets if you want to extend the homepage sidebars.

## Updates

Current version: **1.0.111** — distribution cleanup for the WordPress.org theme directory (text domain, readme, search forms, comment-reply, editor style, block pattern/styles, custom header/background), verified with the official Theme Check plugin on WordPress 7.2 with no required or warning results. The complete installable package, including fonts and images, is `garuda-mag.zip`.

Garuda Mag is distributed through GitHub Releases. Download the newest ZIP from the Releases page and upload it the same way; your content, menus, and settings stay untouched.

## License

Garuda Mag is licensed under the [GNU General Public License v2 or later](https://www.gnu.org/licenses/gpl-2.0.html).

## Author

Garuda Mag is developed by [Garuda Website](https://www.garuda.website/), an AI-based digital marketing agency in Jakarta.
