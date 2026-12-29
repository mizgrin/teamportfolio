# Team Portfolio — WordPress Theme Developer Guide

Custom creative agency / team portfolio WordPress theme built with an experimental full-page scrolling homepage, GSAP animation choreography, Swiper project showcase, and WordPress-native dynamic content management (zero ACF or paid plugin dependencies).

---

## 1. Theme Overview

- **Theme Name:** Team Portfolio (default showcase brand: `Zevya`)
- **WordPress Compatibility:** WP `6.0+`, PHP `8.0+` (tested on PHP `8.4`)
- **Visual Direction:** Experimental layouts, expressive contemporary sans typography with customised letterforms, confident asymmetric compositions, and creative motion
- **Color Palette:**
  - Deep Charcoal: `#121213` / `#19191c` / `#232328`
  - Warm White: `#faf6f2` / `#f2ece6` / `#e6ddd4`
  - Vibrant Pink Accent: `#ff2e7e` (hover `#ff5497`, accessible light-surface accent `#d91463`)
- **Typography (Google Fonts loaded via `inc/enqueue.php`):**
  - Display Headings: **Syne** (`600–800`)
  - Expressive Accents: **Bricolage Grotesque** (`400–700`)
  - Body Copy: **Plus Jakarta Sans** (`400–600`)
  - Indices / Metadata / Labels: **Space Mono** (`400`, `700`)

---

## 2. Tech Stack

| Layer | Technology |
| --- | --- |
| Backend | WordPress, PHP 8+, Template Hierarchy, Hooks & Filters |
| Markup / Styling | HTML5, Modular SCSS (Dart Sass modern API) |
| JavaScript | Vanilla ES6+ modules (no jQuery, React, Vue, or Angular) |
| Homepage Scrolling | **FullPage.js `4.0.41`** (`responsiveWidth: 1024`) |
| Inner-Page Scrolling | **Lenis** + **GSAP ScrollTrigger** (never loaded on homepage) |
| Animations | **GSAP** timelines, clip-path reveals, `skewY` snaps, custom cursor |
| Project Slider | **Swiper** (fade effect, keyboard nav, index tabs) |
| Build Tool | **Vite `7`** with `manifest.json` output to `assets/build/` |

---

## 3. Quick Start & Build Commands

Run commands inside `wp-content/themes/teamportfolio/`:

```bash
# Install dependencies
npm install

# Compile production assets into assets/build/ + .vite/manifest.json
npm run build

# Start Vite dev server (port 5173)
npm run dev
```

### Using Vite Dev Server with WordPress (Optional)
By default, WordPress reads compiled bundles from `assets/build/.vite/manifest.json`. To load assets live from Vite during local development, add this to `wp-config.php`:

```php
define('TEAM_PORTFOLIO_VITE_DEV', true);
```

Remove or set it to `false` before deploying, and always run `npm run build` after editing files in `src/`.

### Syncing ACF Field Groups, Post Types & Taxonomies (`acf-json/`)
All field groups, custom post types, and the `project_category` taxonomy are stored as **ACF 6.x Local JSON** inside `acf-json/` (Free ACF & ACF Pro compatible):

1. Make sure **Advanced Custom Fields (ACF 6.1+)** is active in **wp-admin → Plugins**.
2. Go to **ACF → Field Groups → Sync available** and click **Sync** on all 4 groups (`Homepage Sections & Site Settings`, `Project Details`, `Team Member Details`, `Service Details`).
3. Go to **ACF → Post Types → Sync available** and click **Sync** on `Projects`, `Team Members`, and `Services`.
4. Go to **ACF → Taxonomies → Sync available** and click **Sync** on `Project Categories`.
5. Go to **Settings → Permalinks → Save Changes** once to flush `/projects/` and `/project-category/` routes.

Editing any synced group/CPT in ACF UI automatically saves changes right back into `acf-json/`.

### First-Time Theme Activation
1. Activate **Team Portfolio** in **wp-admin → Appearance → Themes**.
2. Go to **wp-admin → Settings → Permalinks** and click **Save Changes** (also flushed automatically on theme switch) so `/projects/`, `/llms.txt`, and `/styleguide` routes work.
3. Optional: Set a Static Front Page in **Settings → Reading** (if using a custom page) — `front-page.php` renders the 6-section full-page homepage automatically.

### Live Developer Styleguide (`/styleguide`)
Visit **`/styleguide`** on your site to inspect every color token (click-to-copy HEX & CSS variable), Google Font family, fluid type scale, spacing/z-index/radii tokens, interactive buttons, service/team/project cards, all favicons + `1200×630` OG image preview, and a quick WP CPT/SEO reference table. It works automatically with **no WP Page required** (and sets `noindex, nofollow` so it stays out of search engines). You can also assign the **Styleguide** page template to any WP Page if preferred.

---

## 4. Directory Structure

```text
teamportfolio/
├── style.css                        # WordPress theme header (required by WP)
├── functions.php                    # Bootstraps all modules inside inc/
├── header.php                       # <head>, loader (homepage), persistent header
├── footer.php                       # Standalone footer (inner pages only)
├── front-page.php                   # 6-section FullPage.js homepage + indicator
├── index.php                        # Fallback / blog archive template
├── page.php                         # Standard page template
├── single-project.php               # Single project case study template
├── archive-project.php              # Projects archive (/projects/)
├── 404.php                          # Custom 404 template
├── page-styleguide.php              # Live developer styleguide template (/styleguide)
├── screenshot.jpg                   # Theme preview thumbnail in wp-admin
├── vite.config.js                   # Vite config (2 entries: main.js & home.js)
├── package.json
├── acf-json/                        # ACF 6.x Local JSON (syncable from wp-admin -> ACF)
│   ├── group_tp_homepage.json       # Homepage Sections & Site Settings (7 tabs, 52 fields)
│   ├── group_tp_project_details.json# Project Details (9 fields)
│   ├── group_tp_team_details.json   # Team Member Details (6 fields)
│   ├── group_tp_service_details.json# Service Details (2 fields)
│   ├── post_type_tp_project.json    # CPT: project
│   ├── post_type_tp_team_member.json# CPT: team_member
│   ├── post_type_tp_service.json    # CPT: service
│   └── taxonomy_tp_project_category.json # Taxonomy: project_category
├── assets/
│   ├── build/                       # Compiled Vite output + .vite/manifest.json (do not edit manually)
│   ├── icons/                       # SVG, ICO, PNG favicons, Apple Touch icon, site.webmanifest
│   └── images/                      # Default editorial media + 1200×630 og-image.jpg
├── inc/
│   ├── theme-setup.php              # Theme supports, image sizes, nav menus, body classes, rewrite flush
│   ├── enqueue.php                  # Vite manifest loader, Google Fonts, localized JS config
│   ├── custom-post-types.php        # Admin columns + fallback CPT registration (yields to ACF JSON)
│   ├── acf-fields.php               # ACF Local JSON save/load paths, Homepage page hook & helpers
│   ├── meta-boxes.php               # Fallback native meta boxes (auto-disabled when ACF is active)
│   ├── template-functions.php       # Data loaders (CPTs + clean fallback defaults)
│   ├── customizer.php               # Appearance → Customize → Portfolio Homepage panel
│   ├── seo.php                      # SEO titles, meta descriptions, OG/Twitter, JSON-LD, favicons, /llms.txt
│   └── styleguide.php               # Virtual /styleguide route, rewrite rule, noindex header
├── template-parts/
│   ├── header/
│   │   ├── loader.php               # Homepage loading curtain
│   │   └── site-header.php          # Adaptive header, nav, counter, mobile drawer
│   ├── footer/
│   │   └── site-footer.php          # Inner-page standalone footer
│   └── sections/
│       ├── hero.php                 # Section 01 — Hero
│       ├── about.php                # Section 02 — About
│       ├── services.php             # Section 03 — Capabilities / Services
│       ├── projects.php             # Section 04 — Featured Projects (Swiper + tabs)
│       ├── team.php                 # Section 05 — Team (5-column staggered grid)
│       └── contact.php              # Section 06 — Contact & minimal homepage footer
└── src/
    ├── js/
    │   ├── main.js                  # Global entry (all pages): SCSS, nav, hover/cursor, inner-page Lenis
    │   ├── home.js                  # Homepage-only entry: FullPage.js, loader, Swiper, section timelines
    │   └── modules/
    │       ├── animations.js        # Centralized GSAP animation functions per section
    │       ├── fullpage.js          # FullPage.js v4 setup, theme syncing, mobile IntersectionObserver
    │       ├── navigation.js        # Adaptive header theme, active nav sync, accessible mobile drawer
    │       └── projects-slider.js   # Swiper fade showcase + clickable project tab strip
    └── scss/
        ├── main.scss                # Root SCSS entry (do not duplicate @use imports)
        ├── base/                    # reset, variables, typography, global
        ├── components/              # buttons, navigation, cards, animations
        ├── sections/                # hero, about, services, projects, team, contact
        └── layout/                  # inner.scss (inner pages, archives, standalone footer)
```

---

## 5. How Homepage Data Works (Important — Read This First!)

The theme uses a **hybrid fallback pattern** so it looks complete immediately after activation **and** seamlessly switches to your real dashboard content once you add it:

1. **Static / Editorial Sections** (Hero, About, Section Headings, Contact, Socials, SEO):
   - Powered by **ACF** on the WordPress Page named **`Homepage`** (slug `homepage`, or your Static Front Page) via `inc/acf-fields.php`.
   - Read in order: **ACF field on `Homepage`** → **Customizer `theme_mod` fallback** → centralized default in `team_portfolio_defaults()`.
2. **Repeatable / Collection Sections** (Services, Featured Projects, Team Members):
   - Pulled from **Custom Post Types** (`service`, `project`, `team_member`) with all custom fields powered by **ACF** (Free & Pro compatible; native meta boxes auto-disable when ACF is active).
   - **Rule:** If at least **1 published post** exists in that CPT, the theme renders **ONLY your database posts** and stops using the defaults for that section.
   - If **0 published posts** exist in that CPT, the theme displays polished default sample data so the layout is never empty.

---

## 6. Section-by-Section Data Map

Every section on `front-page.php` renders inside `<main id="main-content" class="fp-wrapper" data-fullpage-root>`:

### Section 01 — Hero (`#hero`)
- **Template:** `template-parts/sections/hero.php`
- **Styles / Motion:** `src/scss/sections/hero.scss` · `initHeroAnimation()`
- **Theme:** Dark (`#121213`)
- **Where Data Comes From:** Customizer → **Portfolio Homepage → 01 — Hero**

| UI Element | Customizer Key (`theme_mod`) | Default / Fallback |
| --- | --- | --- |
| Eyebrow label | `tp_hero_eyebrow` | `Digital Direction · Identity · Motion` |
| Headline line 1 | `tp_hero_title_line_1` | `Crafting bold` |
| Pink accent word | `tp_hero_title_italic` | `editorial` |
| Outlined headline line 2 | `tp_hero_title_line_2` | `digital worlds` |
| Supporting paragraph | `tp_hero_subtitle` | Studio summary copy |
| Primary CTA label | `tp_hero_cta_label` | `View Selected Work` |
| Primary CTA target | `tp_hero_cta_target` | `#projects` (supports section `#anchors` or URLs) |
| Location label | `tp_hero_meta_location` | `Kathmandu · Kyoto · Remote` |
| Tilted badge text | `tp_hero_meta_year` | `Est. 2019 — Available Q1` |
| Background image | `tp_hero_image` | `assets/images/hero.jpg` |

*(Note: The kinetic marquee items inside `.hero__marquee-track` are static UI labels in `hero.php` — edit them directly if you want custom marquee tags.)*

---

### Section 02 — About (`#about`)
- **Template:** `template-parts/sections/about.php`
- **Styles / Motion:** `src/scss/sections/about.scss` · `initAboutAnimation()`
- **Theme:** Light (`#faf6f2`)
- **Where Data Comes From:** Customizer → **Portfolio Homepage → 02 — About**

| UI Element | Customizer Key (`theme_mod`) | Default / Fallback |
| --- | --- | --- |
| Eyebrow label | `tp_about_eyebrow` | `About the Studio` |
| Heading | `tp_about_heading` | `Strategy meets visual restraint.` |
| Lead paragraph | `tp_about_body_1` | Studio positioning copy |
| Body paragraph | `tp_about_body_2` | Craft & process copy |
| Metric 1–3 values | `tp_about_stat_1_value` .. `tp_about_stat_3_value` | `48+`, `14`, `07` |
| Metric 1–3 labels | `tp_about_stat_1_label` .. `tp_about_stat_3_label` | `Launches Delivered`, `Design Recognitions`, `Years in Practice` |
| Main portrait image | `tp_about_image_main` | `assets/images/about-main.jpg` |
| Tilted floating detail image | `tp_about_image_float` | `assets/images/about-float.jpg` |

---

### Section 03 — Capabilities / Services (`#services`)
- **Template:** `template-parts/sections/services.php`
- **Styles / Motion:** `src/scss/sections/services.scss` + `.service-card` in `cards.scss` · `initServicesAnimation()`
- **Theme:** Light (`#f2ece6`)
- **Data Loader:** `team_portfolio_get_services()` in `inc/template-functions.php` (queries up to **6** published `service` posts, sorted by `menu_order ASC, date ASC`).
- **Where Data Comes From:**
  - **Section Header:** Customizer → **Portfolio Homepage → 03 — Services** (`tp_services_eyebrow`, `tp_services_heading`).
  - **Service Cards:** **wp-admin → Services** (CPT slug: `service`).

| Card Field | WordPress Source | Meta Key |
| --- | --- | --- |
| Card Title | Post Title | — |
| Card Description | Post Excerpt *(falls back to trimmed content)* | — |
| Card Order | Page Attributes → Order | `menu_order` |
| Index Label (e.g. `01`) | Service Details meta box | `_tp_service_number` |
| Deliverables tags | Service Details meta box (comma-separated) | `_tp_service_deliverables` |

*(Fallback when 0 `service` posts exist: 4 default capabilities rendered automatically. Keep to 4 items on desktop to guarantee zero bottom cutoff inside `100svh`.)*

---

### Section 04 — Featured Projects (`#projects`)
- **Template:** `template-parts/sections/projects.php` (and `single-project.php` / `archive-project.php`)
- **Styles / Motion:** `src/scss/sections/projects.scss` · `initProjectsAnimation()` + `src/js/modules/projects-slider.js`
- **Theme:** Dark (`#121213`)
- **Data Loader:** `team_portfolio_get_featured_projects()` in `inc/template-functions.php`.
  - Queries up to **6** published `project` posts where `_tp_project_featured = '1'`.
  - If no project is checked as featured, falls back to the latest published `project` posts.
  - If 0 `project` posts exist at all, renders 5 default showcase projects.
- **Where Data Comes From:**
  - **Section Header:** Customizer → **Portfolio Homepage → 04 — Featured Projects** (`tp_projects_eyebrow`, `tp_projects_heading`).
  - **Project Slides & Tabs:** **wp-admin → Projects** (CPT slug: `project`).

| Project Field | WordPress Source | Meta Key |
| --- | --- | --- |
| Title & Case Study URL | Post Title / Permalink | — |
| Category Badge | Taxonomy `project_category` (first term) | — |
| Summary / Description | Post Excerpt *(falls back to trimmed content)* | — |
| Cover Image | Featured Image (`tp-project-large`: `1440×960`) | — |
| Display Order | Page Attributes → Order | `menu_order` |
| Client | Project Details meta box | `_tp_project_client` |
| Year (also ghost watermark) | Project Details meta box | `_tp_project_year` |
| Timeline / Duration | Project Details meta box | `_tp_project_duration` |
| Outcome / Impact (pink highlight) | Project Details meta box | `_tp_project_outcome` |
| Deliverables / Scope | Project Details meta box | `_tp_project_role` |
| **Assigned Team Members** | Checkboxes linked to `team_member` CPT posts | `_tp_project_team_ids` (array of post IDs) |
| **Team Names Fallback** | Comma-separated text override (used only if no checkboxes selected) | `_tp_project_team_names` |
| External Live URL | Project Details meta box (shown on `single-project.php`) | `_tp_project_url` |
| Homepage Slider Toggle | Checkbox: *"Feature this project on the homepage slider"* | `_tp_project_featured` (`'1'` or `'0'`) |

---

### Section 05 — Team (`#team`)
- **Template:** `template-parts/sections/team.php`
- **Styles / Motion:** `src/scss/sections/team.scss` + `.team-card` in `cards.scss` · `initTeamAnimation()`
- **Theme:** Light (`#faf6f2`)
- **Data Loader:** `team_portfolio_get_team_members()` in `inc/template-functions.php` (queries up to **8** published `team_member` posts, sorted by `menu_order ASC, date ASC`).
- **Layout:** Automatically switches to `.team__grid--five` (one rhythmic staggered 5-column row on desktop) when there are exactly 5 members.
- **Where Data Comes From:**
  - **Section Header:** Customizer → **Portfolio Homepage → 05 — Team** (`tp_team_eyebrow`, `tp_team_heading`, `tp_team_intro`).
  - **Member Cards:** **wp-admin → Team** (CPT slug: `team_member`).

| Member Field | WordPress Source | Meta Key |
| --- | --- | --- |
| Name | Post Title | — |
| Portrait Photo | Featured Image (`tp-team-portrait`: `720×900`) — *monogram card shown if omitted* | — |
| Display Order | Page Attributes → Order | `menu_order` |
| Role / Position | Team Member Details meta box | `_tp_team_role` |
| Location (shown on monogram cards & JSON-LD) | Team Member Details meta box | `_tp_team_location` |
| Social Links (`LI`, `IG`, `X`, `WEB`) | Team Member Details meta box | `_tp_team_linkedin`, `_tp_team_instagram`, `_tp_team_x`, `_tp_team_website` |

*(Tip: To prevent reusing another member's photo, members without a Featured Image automatically render a tonal monogram card using their initials, index number, and location.)*

---

### Section 06 — Contact & Minimal Footer (`#contact`)
- **Template:** `template-parts/sections/contact.php` (standalone inner-page footer is `template-parts/footer/site-footer.php`)
- **Styles / Motion:** `src/scss/sections/contact.scss` · `initContactAnimation()`
- **Theme:** Dark (`#19191c`)
- **Where Data Comes From:** Customizer → **Portfolio Homepage → 06 — Contact & Social**

| UI Element | Customizer Key (`theme_mod`) |
| --- | --- |
| Eyebrow label | `tp_contact_eyebrow` |
| Closing headline | `tp_contact_heading` |
| Primary CTA button label | `tp_contact_cta_label` |
| Email address (`mailto:` + text) | `tp_contact_email` |
| Phone number (`tel:` + text) | `tp_contact_phone` |
| Studio locations | `tp_contact_location` |
| Social URLs | `tp_social_instagram`, `tp_social_linkedin`, `tp_social_x`, `tp_social_behance` |
| Copyright footer note | `tp_footer_note` |

---

### Header, Logo, Menus & Global Brand
- **Logo:** **Appearance → Customize → Site Identity → Logo** (`custom-logo`). When unset, displays the **Site Title** with a pink dot mark.
- **Favicons / Site Icon:** Uses built-in `assets/icons/*` automatically. Uploading a **Site Icon** in **Site Identity** overrides the built-in PNG/ICO favicons.
- **Menus:**
  - On the **homepage**, the top navigation links automatically to `#about`, `#services`, `#projects`, `#team`, `#contact` via `team_portfolio_get_section_nav()` so FullPage.js transitions stay synchronized.
  - On **inner pages**, WordPress renders the **Primary Navigation** menu (`primary`) from **Appearance → Menus** (with a fallback back to `/#section` anchors if unassigned).
  - The standalone inner footer renders **Footer Navigation** (`footer`) when assigned.

---

## 7. Replacing Default Data with 100% Live Dashboard Content

Follow this exact order so relationships (like Team → Projects) link up cleanly:

1. **Brand & Site Identity**
   - **Settings → General:** Set your real **Site Title** and **Tagline** (used for header wordmark, footer copyright, SEO, JSON-LD, and `/llms.txt`).
   - **Appearance → Customize → Site Identity:** Upload your Logo and (optional) Site Icon.
2. **Create Team Members first**
   - Go to **wp-admin → Team → Add Member**.
   - Add **5 members** (recommended for the 5-column staggered row), set each Featured Image, Role, Location, social URLs, and **Order** (`1`–`5`).
3. **Create Services**
   - Go to **wp-admin → Services → Add Service**.
   - Add **4 services** (recommended to fit cleanly above the fold on desktop), with Excerpt, Index Label (`01`–`04`), comma-separated Deliverables, and **Order**.
4. **Create Projects & Link Team Members**
   - Go to **wp-admin → Projects → Add Project**.
   - Create a category in **Project Categories**, upload a Featured Image (`3:2` landscape works best), write an Excerpt (shown on the homepage slider) and full Case Study content (shown on `/projects/your-slug/`).
   - Fill in Client, Year, Timeline, Outcome, Scope, Live URL, check the **Assigned Team Members** checkboxes (now populated from Step 2!), and check **Feature this project on the homepage slider**.
5. **Update Homepage Copy, Contact & SEO**
   - Go to **Appearance → Customize → Portfolio Homepage** and update sections `01` through `06` plus **SEO, Social & AI Discovery**.
   - Publish changes.

*(As soon as you publish your first entry in `service`, `project`, or `team_member`, all hardcoded fallback defaults for that section are automatically replaced by your live WordPress posts.)*

---

## 8. Scrolling & Animation Architecture (Avoid Breaking This!)

The theme intentionally separates **homepage** and **inner-page** scrolling engines:

| Page Type | Body Class | JS Bundle Loaded | Scroll Engine | Motion Driver |
| --- | --- | --- | --- | --- |
| Homepage (`front-page.php`) | `is-fullpage-home` | `main.js` + `home.js` | **FullPage.js** (`>= 1024px`) / Native scroll (`< 1024px`) | FullPage callbacks + `IntersectionObserver` trigger `triggerSectionAnimation(anchor)` |
| Inner pages (`page.php`, `single-project.php`, `archive-project.php`, `index.php`) | `is-standard-page` | `main.js` only | **Lenis** smooth scroll | **GSAP ScrollTrigger** on `[data-scroll-reveal]` |

**Key rules when extending:**
- **Never attach `ScrollTrigger` or `Lenis` to the homepage.** FullPage.js owns homepage scroll state; competing listeners break snapping and section reveals.
- **Add new homepage section animations** inside `src/js/modules/animations.js` and register them in `triggerSectionAnimation()`.
- **Header & indicator contrast** updates dynamically from each `<section data-theme="dark|light">`.
- **`prefers-reduced-motion: reduce`** is respected across CSS transitions, GSAP timelines, Swiper speeds, and the custom pink blend-mode cursor.
- **WP Admin Bar offsets** are handled via `--admin-bar-offset` in `src/scss/base/variables.scss` (`32px` desktop, `46px` mobile `<= 782px`).

---

## 9. SEO, AEO, GEO, OG Images & Favicons

All search, social, and AI discovery logic lives in **`inc/seo.php`**:

- **Dynamic `<title>` & meta description:** Managed via **Appearance → Customize → Portfolio Homepage → SEO, Social & AI Discovery** (`tp_seo_title`, `tp_seo_description`).
- **Open Graph & Twitter/X Cards:** Default `1200×630` image at `assets/images/og-image.jpg` (overridable via `tp_seo_og_image` or per-post Featured Image on singular pages). Exact `width`/`height`/`type` tags are emitted when serving the verified default `og-image.jpg`.
- **JSON-LD `@graph`:** Dynamically generated from live site data:
  - `Organization` + `ProfessionalService` (with `hasOfferCatalog`, `employee`, `sameAs`, `location`, `knowsAbout`)
  - `WebSite` & `WebPage`
  - Homepage `Person` nodes (team), `ItemList` of `CreativeWork` (featured projects + creators), and `FAQPage` (AEO)
  - Single project `CreativeWork` + `BreadcrumbList`
- **`/llms.txt` (GEO):** Auto-generated Markdown summary of capabilities, featured projects (with outcomes & team credits), and team roster. Linked via `<link rel="alternate" type="text/plain">` and allowed in `robots.txt`.
- **`robots.txt` filter:** Automatically appends `Sitemap: .../wp-sitemap.xml` and `Allow: /llms.txt`.
- **Favicons & Manifest:** `assets/icons/` contains `favicon.svg`, `favicon.ico`, `favicon-16x16.png`, `favicon-32x32.png`, `apple-touch-icon.png`, `android-chrome-192x192.png`, `android-chrome-512x512.png`, and `site.webmanifest`.
- **SEO Plugin Compatibility:** Automatically disables built-in meta/OG/schema/`robots.txt` output if **Yoast SEO**, **Rank Math**, **AIOSEO**, or **SEOPress** is active — or if you check **Disable built-in SEO & schema tags** (`tp_seo_disable_meta`) in the Customizer.

---

## 10. Customizing Styles & Design Tokens

All global design tokens live in **`src/scss/base/variables.scss`**:
- Change `--color-accent`, `--color-obsidian`, or `--color-ivory` to re-theme the entire site.
- Change `--font-display`, `--font-expressive`, `--font-body`, or `--font-mono` (and update the Google Fonts URL in `inc/enqueue.php`).
- Import order is controlled in `src/scss/main.scss` — **never duplicate `@use` lines** (Dart Sass throws a duplicate module namespace error).
- Compact laptop viewport safeguards (`@media (min-width: 1024px) and (max-height: 760px)`) live inside `services.scss`, `projects.scss`, `team.scss`, `hero.scss`, and `cards.scss` so every FullPage section fits inside `100svh` without clipping.

After any SCSS or JS edit, rebuild:

```bash
npm run build
```

---

## 11. Troubleshooting

| Issue | Fix |
| --- | --- |
| Styles/JS didn't update after editing `src/` | Run `npm run build` and hard-refresh the browser (`Cmd+Shift+R`). |
| `/projects/` or `/llms.txt` returns 404 | Go to **wp-admin → Settings → Permalinks → Save Changes** to flush rewrite rules. |
| Duplicate meta/OG tags with an SEO plugin | Check **Disable built-in SEO & schema tags** in **Customizer → SEO, Social & AI Discovery** (Yoast/Rank Math/AIOSEO/SEOPress are auto-detected). |
| Sass error: `There's already a module with namespace ...` | Remove duplicate `@use` lines in `src/scss/main.scss`. |
| Homepage section looks clipped on short laptop screens | Check `max-height` rules in the matching `src/scss/sections/*.scss` and avoid adding extra cards/lines beyond the viewport height (`100svh`). |
| Old demo team/projects still showing | Defaults only hide once at least **1 published** post exists in that CPT (`service`, `project`, or `team_member`). Draft/private posts don't trigger replacement. |
| PHP syntax check | Run `find . -name '*.php' -not -path '*/node_modules*' -exec php -l {} +` from the theme root. |
