<?php
/**
 * Live Developer Styleguide content template (/styleguide).
 *
 * Displays every design token, font family, type scale, button, card, icon,
 * OG image, motion rule, and WordPress dynamic data reference using the
 * theme's real compiled CSS and components.
 *
 * @package TeamPortfolio
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

$icons_uri = TEAM_PORTFOLIO_URI . '/assets/icons';
$imgs_uri  = TEAM_PORTFOLIO_URI . '/assets/images';

$colors = [
    [
        'group' => __('Dark Surfaces — Deep Charcoal', 'team-portfolio'),
        'items' => [
            ['name' => 'Obsidian',  'var' => '--color-obsidian',  'hex' => '#121213', 'use' => 'Hero, Projects & Footer background', 'dark' => true],
            ['name' => 'Charcoal',  'var' => '--color-charcoal',  'hex' => '#19191c', 'use' => 'Contact section background',         'dark' => true],
            ['name' => 'Graphite',  'var' => '--color-graphite',  'hex' => '#232328', 'use' => 'Media placeholder & dark elevation', 'dark' => true],
        ],
    ],
    [
        'group' => __('Light Surfaces — Warm White', 'team-portfolio'),
        'items' => [
            ['name' => 'Ivory',     'var' => '--color-ivory',     'hex' => '#faf6f2', 'use' => 'About, Team, Inner pages & cards',   'dark' => false],
            ['name' => 'Bone',      'var' => '--color-bone',      'hex' => '#f2ece6', 'use' => 'Services section surface',           'dark' => false],
            ['name' => 'Sand',      'var' => '--color-sand',      'hex' => '#e6ddd4', 'use' => 'Image backdrops & soft fills',       'dark' => false],
        ],
    ],
    [
        'group' => __('Vibrant Pink Accent System', 'team-portfolio'),
        'items' => [
            ['name' => 'Accent Pink', 'var' => '--color-accent',       'hex' => '#ff2e7e', 'use' => 'Primary CTA, highlights, active UI', 'dark' => true],
            ['name' => 'Pink Hover',  'var' => '--color-accent-hover', 'hex' => '#ff5497', 'use' => 'Hover & lifted states',              'dark' => true],
            ['name' => 'Pink Deep',   'var' => '--color-accent-deep',  'hex' => '#d91463', 'use' => 'Accessible pink text on light bg',   'dark' => true],
        ],
    ],
    [
        'group' => __('Typography & Neutral Inks', 'team-portfolio'),
        'items' => [
            ['name' => 'Ink',       'var' => '--color-ink',       'hex' => '#141416', 'use' => 'Primary text on light surfaces',     'dark' => true],
            ['name' => 'Slate',     'var' => '--color-slate',     'hex' => '#625b58', 'use' => 'Secondary body & metadata (light)',  'dark' => true],
            ['name' => 'Stone',     'var' => '--color-stone',     'hex' => '#a7a09c', 'use' => 'Muted labels on dark surfaces',      'dark' => false],
        ],
    ],
];

$fonts = [
    [
        'role'    => 'Display Headings',
        'family'  => 'Syne',
        'var'     => '--font-display',
        'weights' => '600 / 700 / 800',
        'sample'  => 'BOLD FORMS & KINETIC GRIDS',
        'class'   => 'sg-font--display',
        'use'     => 'Hero title, section headings, card titles, initials, ghost numerals',
    ],
    [
        'role'    => 'Expressive Sans Accent',
        'family'  => 'Bricolage Grotesque',
        'var'     => '--font-expressive',
        'weights' => '400 / 500 / 600 / 700',
        'sample'  => 'editorial craft with character',
        'class'   => 'sg-font--expressive',
        'use'     => 'Hero pink word, About lead copy, Contact email CTA',
    ],
    [
        'role'    => 'Body Copy',
        'family'  => 'Plus Jakarta Sans',
        'var'     => '--font-body',
        'weights' => '400 / 500 / 600',
        'sample'  => 'Crisp, legible sans-serif tuned for long-form case studies, project details, and editorial UI.',
        'class'   => 'sg-font--body',
        'use'     => 'Paragraphs, descriptions, prose content',
    ],
    [
        'role'    => 'Technical Mono / Indices',
        'family'  => 'Space Mono',
        'var'     => '--font-mono',
        'weights' => '400 / 700',
        'sample'  => '01 / 06 — KATHMANDU · TOKYO · 2026',
        'class'   => 'sg-font--mono',
        'use'     => 'Eyebrows, buttons, tags, nav links, project metadata, team roles',
    ],
];

$type_scale = [
    ['token' => '--text-hero', 'formula' => 'clamp(2.8rem, 7.6vw, 7.1rem)',  'label' => 'Hero Display', 'sample' => 'Digital Worlds', 'class' => 'sg-scale--hero'],
    ['token' => '--text-h2',   'formula' => 'clamp(2rem, 4.4vw, 3.85rem)',   'label' => 'Section H2',   'sample' => 'Featured Projects', 'class' => 'sg-scale--h2'],
    ['token' => '--text-h3',   'formula' => 'clamp(1.25rem, 2vw, 1.8rem)',   'label' => 'Card H3',      'sample' => 'Brand Strategy & Identity', 'class' => 'sg-scale--h3'],
    ['token' => '--text-lead', 'formula' => 'clamp(1.06rem, 1.4vw, 1.32rem)','label' => 'Lead Copy',    'sample' => 'Strategy meets visual restraint across identity, web, and motion.', 'class' => 'sg-scale--lead'],
    ['token' => '--text-body', 'formula' => 'clamp(0.94rem, 1.02vw, 1.03rem)','label' => 'Body Copy',   'sample' => 'Every engagement blends expressive typography with precision engineering.', 'class' => 'sg-scale--body'],
    ['token' => '--text-meta', 'formula' => '0.7rem',                        'label' => 'Meta / Index', 'sample' => '04 / SELECTED WORKS — 2026', 'class' => 'sg-scale--meta'],
];

$z_layers = [
    ['var' => '--z-loader',    'val' => '100', 'use' => 'Initial homepage loading curtain'],
    ['var' => '--z-cursor',    'val' => '80',  'use' => 'Custom vibrant pink blend-mode cursor'],
    ['var' => '--z-drawer',    'val' => '60',  'use' => 'Fullscreen mobile navigation drawer'],
    ['var' => '--z-indicator', 'val' => '45',  'use' => 'Right-edge FullPage section dots'],
    ['var' => '--z-header',    'val' => '40',  'use' => 'Fixed adaptive site header'],
    ['var' => '--z-base',      'val' => '1',   'use' => 'Section content above background media'],
];

$radii = [
    ['var' => '--radius-none', 'val' => '0',     'use' => 'Images, cards, bento blocks'],
    ['var' => '--radius-xs',   'val' => '2px',   'use' => 'Eyebrow index badges & category pills'],
    ['var' => '--radius-sm',   'val' => '6px',   'use' => 'Soft UI surfaces & code blocks'],
    ['var' => '--radius-pill', 'val' => '999px', 'use' => 'Buttons, header CTA, team chips'],
];

$easings = [
    ['var' => '--ease-editorial', 'val' => 'cubic-bezier(0.22, 1, 0.36, 1)',  'dur' => '--duration-med (0.52s)', 'use' => 'Primary reveals, cards, hover lifts'],
    ['var' => '--ease-snap',      'val' => 'cubic-bezier(0.76, 0, 0.24, 1)',  'dur' => '880ms (FullPage)',       'use' => 'Full-screen section transitions'],
    ['var' => '--ease-out-expo',  'val' => 'cubic-bezier(0.16, 1, 0.3, 1)',   'dur' => '--duration-slow (0.85s)','use' => 'Large typography & curtain settles'],
];

$icons = [
    ['file' => 'favicon.svg',               'size' => 'Vector SVG', 'role' => 'Modern browser tab icon'],
    ['file' => 'favicon-32x32.png',         'size' => '32×32 PNG',  'role' => 'Standard desktop favicon'],
    ['file' => 'favicon-16x16.png',         'size' => '16×16 PNG',  'role' => 'Compact tab icon'],
    ['file' => 'apple-touch-icon.png',      'size' => '180×180 PNG','role' => 'iOS Home Screen bookmark'],
    ['file' => 'android-chrome-192x192.png','size' => '192×192 PNG','role' => 'Android PWA icon'],
    ['file' => 'android-chrome-512x512.png','size' => '512×512 PNG','role' => 'PWA splash & JSON-LD org logo'],
];

$nav_links = [
    ['id' => 'sg-colors',     'num' => '01', 'label' => 'Colors'],
    ['id' => 'sg-typography', 'num' => '02', 'label' => 'Typography'],
    ['id' => 'sg-tokens',     'num' => '03', 'label' => 'Layout & Motion'],
    ['id' => 'sg-buttons',    'num' => '04', 'label' => 'Buttons'],
    ['id' => 'sg-cards',      'num' => '05', 'label' => 'Cards'],
    ['id' => 'sg-assets',     'num' => '06', 'label' => 'Icons & OG'],
    ['id' => 'sg-data',       'num' => '07', 'label' => 'WP Data & SEO'],
];

$sample_services = array_slice(team_portfolio_get_services(), 0, 2);
$sample_team     = team_portfolio_get_team_members();
$sample_project  = team_portfolio_get_featured_projects()[0] ?? null;

$sg_team_cards = [
    $sample_team[0] ?? ['name' => 'Aarav Shrestha', 'role' => 'Co-Founder & Creative Director', 'location' => 'Kathmandu', 'image' => team_portfolio_asset_image('team-1.jpg'), 'socials' => ['LI' => '#', 'IG' => '#']],
    ['name' => 'Elena Novak', 'role' => 'Lead Creative Technologist', 'location' => 'Prague', 'image' => '', 'socials' => ['LI' => '#', 'WEB' => '#']],
    ['name' => 'Rohan Gurung', 'role' => 'Motion & 3D Director', 'location' => 'Kathmandu', 'image' => '', 'socials' => ['LI' => '#', 'IG' => '#']],
    ['name' => 'Maya Lindqvist', 'role' => 'Strategy & Editorial Producer', 'location' => 'Copenhagen', 'image' => '', 'socials' => ['LI' => '#', 'X' => '#']],
];
?>

<main id="main-content" class="sg-page" data-styleguide>
    <!-- Hero Header -->
    <section class="sg-hero">
        <div class="container sg-hero__inner">
            <div class="sg-hero__top">
                <span class="eyebrow eyebrow--light">
                    <span class="eyebrow__index">SG</span>
                    <span class="eyebrow__line" aria-hidden="true"></span>
                    <span><?php esc_html_e('Living Design System · Developer Reference', 'team-portfolio'); ?></span>
                </span>
                <span class="sg-hero__meta-pill">v<?php echo esc_html(TEAM_PORTFOLIO_VERSION); ?> · /styleguide</span>
            </div>

            <h1 class="sg-hero__title">
                <span><?php esc_html_e('Theme', 'team-portfolio'); ?></span>
                <em class="sg-hero__accent"><?php esc_html_e('styleguide', 'team-portfolio'); ?></em>
            </h1>

            <p class="sg-hero__lead">
                <?php esc_html_e('Live visual specification of every color token, typeface, scale, button, card, icon, OG card, motion curve, and WordPress dynamic data field used in the Team Portfolio theme. Click any color swatch to copy its hex or CSS variable.', 'team-portfolio'); ?>
            </p>

            <dl class="sg-hero__stats">
                <div><dt>12</dt><dd><?php esc_html_e('Color Tokens', 'team-portfolio'); ?></dd></div>
                <div><dt>04</dt><dd><?php esc_html_e('Font Families', 'team-portfolio'); ?></dd></div>
                <div><dt>06</dt><dd><?php esc_html_e('Home Sections', 'team-portfolio'); ?></dd></div>
                <div><dt>03</dt><dd><?php esc_html_e('Custom Post Types', 'team-portfolio'); ?></dd></div>
                <div><dt>08</dt><dd><?php esc_html_e('Icon & OG Assets', 'team-portfolio'); ?></dd></div>
            </dl>
        </div>
    </section>

    <!-- Sticky Anchor Navigation -->
    <nav class="sg-subnav" aria-label="<?php esc_attr_e('Styleguide sections', 'team-portfolio'); ?>">
        <div class="container sg-subnav__inner">
            <ul class="sg-subnav__list">
                <?php foreach ($nav_links as $idx => $link) : ?>
                    <li>
                        <a href="#<?php echo esc_attr($link['id']); ?>" class="sg-subnav__link<?php echo $idx === 0 ? ' is-active' : ''; ?>" data-sg-nav>
                            <span class="sg-subnav__num"><?php echo esc_html($link['num']); ?></span>
                            <span><?php echo esc_html($link['label']); ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <a class="sg-subnav__home" href="<?php echo esc_url(home_url('/')); ?>">
                <span><?php esc_html_e('View Live Site', 'team-portfolio'); ?></span>
                <span aria-hidden="true">&nearr;</span>
            </a>
        </div>
    </nav>

    <!-- 01 — Colors -->
    <section id="sg-colors" class="sg-section">
        <div class="container">
            <header class="sg-section__header">
                <span class="eyebrow">
                    <span class="eyebrow__index">01</span>
                    <span class="eyebrow__line" aria-hidden="true"></span>
                    <span><?php esc_html_e('Color System', 'team-portfolio'); ?></span>
                </span>
                <h2 class="section-heading"><?php esc_html_e('Palette & Tokens', 'team-portfolio'); ?></h2>
                <p class="sg-section__desc"><?php esc_html_e('Defined in src/scss/base/variables.scss. Click any swatch to copy its hex value or CSS variable name.', 'team-portfolio'); ?></p>
            </header>

            <div class="sg-color-groups">
                <?php foreach ($colors as $group) : ?>
                    <div class="sg-color-group">
                        <h3 class="sg-group-title"><?php echo esc_html($group['group']); ?></h3>
                        <div class="sg-swatch-grid">
                            <?php foreach ($group['items'] as $color) : ?>
                                <article class="sg-swatch">
                                    <button
                                        type="button"
                                        class="sg-swatch__chip<?php echo $color['dark'] ? ' is-dark' : ''; ?>"
                                        style="background-color: var(<?php echo esc_attr($color['var']); ?>);"
                                        data-copy="<?php echo esc_attr($color['hex']); ?>"
                                        aria-label="<?php echo esc_attr(sprintf(__('Copy %s hex %s', 'team-portfolio'), $color['name'], $color['hex'])); ?>"
                                    >
                                        <span class="sg-swatch__copy-hint"><?php esc_html_e('Copy HEX', 'team-portfolio'); ?></span>
                                    </button>
                                    <div class="sg-swatch__meta">
                                        <div class="sg-swatch__row">
                                            <strong><?php echo esc_html($color['name']); ?></strong>
                                            <button type="button" class="sg-code-btn" data-copy="<?php echo esc_attr($color['hex']); ?>">
                                                <?php echo esc_html($color['hex']); ?>
                                            </button>
                                        </div>
                                        <button type="button" class="sg-code-btn sg-code-btn--var" data-copy="var(<?php echo esc_attr($color['var']); ?>)">
                                            <?php echo esc_html($color['var']); ?>
                                        </button>
                                        <p class="sg-swatch__use"><?php echo esc_html($color['use']); ?></p>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="sg-surface-pair">
                <div class="sg-border-card sg-border-card--light">
                    <span class="sg-group-title"><?php esc_html_e('Light Hairlines', 'team-portfolio'); ?></span>
                    <div class="sg-border-row">
                        <span class="sg-border-sample" style="border-color: var(--border-light);"></span>
                        <code>--border-light</code>
                        <span>rgba(20, 20, 22, 0.12)</span>
                    </div>
                    <div class="sg-border-row">
                        <span class="sg-border-sample" style="border-color: var(--border-light-strong);"></span>
                        <code>--border-light-strong</code>
                        <span>rgba(20, 20, 22, 0.28)</span>
                    </div>
                </div>
                <div class="sg-border-card sg-border-card--dark">
                    <span class="sg-group-title"><?php esc_html_e('Dark Hairlines & Pink Glow', 'team-portfolio'); ?></span>
                    <div class="sg-border-row">
                        <span class="sg-border-sample" style="border-color: var(--border-dark);"></span>
                        <code>--border-dark</code>
                        <span>rgba(250, 246, 242, 0.14)</span>
                    </div>
                    <div class="sg-border-row">
                        <span class="sg-border-sample" style="border-color: var(--color-accent);"></span>
                        <code>--color-accent-soft</code>
                        <span>rgba(255, 46, 126, 0.14)</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 02 — Typography -->
    <section id="sg-typography" class="sg-section sg-section--bone">
        <div class="container">
            <header class="sg-section__header">
                <span class="eyebrow">
                    <span class="eyebrow__index">02</span>
                    <span class="eyebrow__line" aria-hidden="true"></span>
                    <span><?php esc_html_e('Typography System', 'team-portfolio'); ?></span>
                </span>
                <h2 class="section-heading"><?php esc_html_e('Fonts & Fluid Scale', 'team-portfolio'); ?></h2>
                <p class="sg-section__desc"><?php esc_html_e('Loaded from Google Fonts in inc/enqueue.php and mapped via CSS variables in typography.scss.', 'team-portfolio'); ?></p>
            </header>

            <div class="sg-font-grid">
                <?php foreach ($fonts as $font) : ?>
                    <article class="sg-font-card">
                        <div class="sg-font-card__head">
                            <span class="sg-badge"><?php echo esc_html($font['role']); ?></span>
                            <code><?php echo esc_html($font['var']); ?></code>
                        </div>
                        <p class="sg-font-card__family"><?php echo esc_html($font['family']); ?></p>
                        <p class="sg-font-card__weights">Weights: <?php echo esc_html($font['weights']); ?></p>
                        <p class="sg-font-card__sample <?php echo esc_attr($font['class']); ?>"><?php echo esc_html($font['sample']); ?></p>
                        <p class="sg-font-card__use"><?php echo esc_html($font['use']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="sg-scale-list">
                <?php foreach ($type_scale as $item) : ?>
                    <div class="sg-scale-row">
                        <div class="sg-scale-row__meta">
                            <strong><?php echo esc_html($item['label']); ?></strong>
                            <code><?php echo esc_html($item['token']); ?></code>
                            <span><?php echo esc_html($item['formula']); ?></span>
                        </div>
                        <div class="sg-scale-row__preview <?php echo esc_attr($item['class']); ?>">
                            <?php echo esc_html($item['sample']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="sg-type-utils">
                <div class="sg-util-card">
                    <span class="sg-group-title"><?php esc_html_e('Eyebrow (Light Surface)', 'team-portfolio'); ?></span>
                    <span class="eyebrow">
                        <span class="eyebrow__index">02</span>
                        <span class="eyebrow__line" aria-hidden="true"></span>
                        <span><?php esc_html_e('About the Studio', 'team-portfolio'); ?></span>
                    </span>
                </div>
                <div class="sg-util-card sg-util-card--dark">
                    <span class="sg-group-title"><?php esc_html_e('Eyebrow & Utilities (Dark)', 'team-portfolio'); ?></span>
                    <span class="eyebrow eyebrow--light">
                        <span class="eyebrow__index">01</span>
                        <span class="eyebrow__line" aria-hidden="true"></span>
                        <span><?php esc_html_e('Digital Direction', 'team-portfolio'); ?></span>
                    </span>
                    <p class="sg-util-demo">
                        <span class="text-stroke">OUTLINE</span>
                        <span class="text-accent">pink accent</span>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 03 — Layout, Radii, Motion & Z-Index -->
    <section id="sg-tokens" class="sg-section">
        <div class="container">
            <header class="sg-section__header">
                <span class="eyebrow">
                    <span class="eyebrow__index">03</span>
                    <span class="eyebrow__line" aria-hidden="true"></span>
                    <span><?php esc_html_e('Layout, Radii & Motion', 'team-portfolio'); ?></span>
                </span>
                <h2 class="section-heading"><?php esc_html_e('Spacing & Layer Tokens', 'team-portfolio'); ?></h2>
            </header>

            <div class="sg-token-grid">
                <div class="sg-panel">
                    <h3 class="sg-group-title"><?php esc_html_e('Border Radii', 'team-portfolio'); ?></h3>
                    <div class="sg-radii-list">
                        <?php foreach ($radii as $r) : ?>
                            <div class="sg-radius-item">
                                <span class="sg-radius-box" style="border-radius: var(<?php echo esc_attr($r['var']); ?>);"></span>
                                <div>
                                    <code><?php echo esc_html($r['var']); ?></code>
                                    <strong><?php echo esc_html($r['val']); ?></strong>
                                    <p><?php echo esc_html($r['use']); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="sg-panel">
                    <h3 class="sg-group-title"><?php esc_html_e('Z-Index Layer Stack', 'team-portfolio'); ?></h3>
                    <div class="sg-z-list">
                        <?php foreach ($z_layers as $layer) : ?>
                            <div class="sg-z-row">
                                <span class="sg-z-num"><?php echo esc_html($layer['val']); ?></span>
                                <code><?php echo esc_html($layer['var']); ?></code>
                                <span class="sg-z-use"><?php echo esc_html($layer['use']); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="sg-panel sg-panel--spaced">
                <h3 class="sg-group-title"><?php esc_html_e('Layout Measurements & Motion Curves', 'team-portfolio'); ?></h3>
                <div class="sg-table-wrap">
                    <table class="sg-table">
                        <thead>
                            <tr>
                                <th><?php esc_html_e('Token', 'team-portfolio'); ?></th>
                                <th><?php esc_html_e('Value / Duration', 'team-portfolio'); ?></th>
                                <th><?php esc_html_e('Usage', 'team-portfolio'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td><code>--container-max</code></td><td><code>1420px</code></td><td>Max width of <code>.container</code></td></tr>
                            <tr><td><code>--gutter</code></td><td><code>clamp(1.25rem, 3.8vw, 3.75rem)</code></td><td>Responsive horizontal container padding</td></tr>
                            <tr><td><code>--header-height</code></td><td><code>4.75rem</code></td><td>Persistent fixed top navigation bar height</td></tr>
                            <tr><td><code>--admin-bar-offset</code></td><td><code>0px / 32px / 46px</code></td><td>Auto offset when WordPress admin bar is visible</td></tr>
                            <?php foreach ($easings as $ease) : ?>
                                <tr>
                                    <td><code><?php echo esc_html($ease['var']); ?></code></td>
                                    <td><code><?php echo esc_html($ease['val']); ?></code><br><small><?php echo esc_html($ease['dur']); ?></small></td>
                                    <td><?php echo esc_html($ease['use']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="sg-motion-strip">
                <div class="sg-motion-box">
                    <span class="sg-group-title"><?php esc_html_e('Scroll Architecture', 'team-portfolio'); ?></span>
                    <p><strong>Homepage (<code>.is-fullpage-home</code>):</strong> Loads <code>main.js</code> + <code>home.js</code>. Uses <strong>FullPage.js v4</strong> on desktop (<code>&gt;= 1024px</code>), native scroll + <code>IntersectionObserver</code> on mobile. GSAP runs via section callbacks.</p>
                    <p><strong>Inner Pages (<code>.is-standard-page</code>):</strong> Loads <code>main.js</code> only. Uses <strong>Lenis</strong> smooth scroll + <strong>GSAP ScrollTrigger</strong> on <code>[data-scroll-reveal]</code>.</p>
                </div>
                <div class="sg-motion-box sg-motion-box--dark" data-scroll-reveal>
                    <span class="sg-group-title"><?php esc_html_e('Live [data-scroll-reveal] Demo', 'team-portfolio'); ?></span>
                    <p><?php esc_html_e('This block animates into view using the inner-page Lenis + ScrollTrigger pipeline. Move your pointer across buttons below to preview the magnetic hover and pink blend-mode cursor.', 'team-portfolio'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- 04 — Buttons & Interactive Controls -->
    <section id="sg-buttons" class="sg-section sg-section--bone">
        <div class="container">
            <header class="sg-section__header">
                <span class="eyebrow">
                    <span class="eyebrow__index">04</span>
                    <span class="eyebrow__line" aria-hidden="true"></span>
                    <span><?php esc_html_e('Components', 'team-portfolio'); ?></span>
                </span>
                <h2 class="section-heading"><?php esc_html_e('Buttons & Controls', 'team-portfolio'); ?></h2>
                <p class="sg-section__desc"><?php esc_html_e('Live interactive button specimens shown on both warm-white and deep-charcoal surfaces.', 'team-portfolio'); ?></p>
            </header>

            <div class="sg-surface-pair">
                <div class="sg-demo-surface sg-demo-surface--light">
                    <span class="sg-group-title"><?php esc_html_e('On Warm White (#faf6f2)', 'team-portfolio'); ?></span>
                    <div class="sg-btn-row">
                        <a href="#sg-buttons" class="btn btn--primary" data-magnetic>
                            <span class="btn__label"><?php esc_html_e('Primary Button', 'team-portfolio'); ?></span>
                            <span class="btn__arrow" aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="#sg-buttons" class="link-arrow">
                            <span><?php esc_html_e('Link Arrow', 'team-portfolio'); ?></span>
                            <span class="link-arrow__icon" aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                    <p class="sg-demo-code"><code>.btn .btn--primary [data-magnetic]</code> · <code>.link-arrow</code></p>
                </div>

                <div class="sg-demo-surface sg-demo-surface--dark">
                    <span class="sg-group-title"><?php esc_html_e('On Deep Charcoal (#121213)', 'team-portfolio'); ?></span>
                    <div class="sg-btn-row">
                        <a href="#sg-buttons" class="btn btn--primary btn--large" data-magnetic>
                            <span class="btn__label"><?php esc_html_e('Large CTA', 'team-portfolio'); ?></span>
                            <span class="btn__arrow" aria-hidden="true">&nearr;</span>
                        </a>
                        <button type="button" class="circle-btn" aria-label="<?php esc_attr_e('Previous demo', 'team-portfolio'); ?>">&larr;</button>
                        <button type="button" class="circle-btn" aria-label="<?php esc_attr_e('Next demo', 'team-portfolio'); ?>">&rarr;</button>
                        <button type="button" class="circle-btn" disabled aria-label="<?php esc_attr_e('Disabled demo', 'team-portfolio'); ?>">&rarr;</button>
                    </div>
                    <div class="sg-btn-row">
                        <a href="#sg-buttons" class="link-arrow link-arrow--light">
                            <span><?php esc_html_e('Light Link Arrow', 'team-portfolio'); ?></span>
                            <span class="link-arrow__icon" aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="#sg-buttons" class="scroll-cue">
                            <span class="scroll-cue__label"><?php esc_html_e('Scroll', 'team-portfolio'); ?></span>
                            <span class="scroll-cue__track" aria-hidden="true"><span class="scroll-cue__thumb"></span></span>
                        </a>
                    </div>
                    <p class="sg-demo-code"><code>.btn--large</code> · <code>.circle-btn</code> · <code>.link-arrow--light</code> · <code>.scroll-cue</code></p>
                </div>
            </div>
        </div>
    </section>

    <!-- 05 — Cards & Patterns -->
    <section id="sg-cards" class="sg-section">
        <div class="container">
            <header class="sg-section__header">
                <span class="eyebrow">
                    <span class="eyebrow__index">05</span>
                    <span class="eyebrow__line" aria-hidden="true"></span>
                    <span><?php esc_html_e('Reusable Patterns', 'team-portfolio'); ?></span>
                </span>
                <h2 class="section-heading"><?php esc_html_e('Cards & Composition', 'team-portfolio'); ?></h2>
                <p class="sg-section__desc"><?php esc_html_e('Hover over Service cards to see dark inversion, and over Team cards to see color reveal + social pills.', 'team-portfolio'); ?></p>
            </header>

            <h3 class="sg-group-title sg-mb-sm"><?php esc_html_e('Service / Capability Cards (.service-card)', 'team-portfolio'); ?></h3>
            <div class="sg-services-demo">
                <?php foreach ($sample_services as $service) : ?>
                    <article class="service-card">
                        <div class="service-card__top">
                            <span class="service-card__index"><?php echo esc_html($service['number']); ?></span>
                            <span class="service-card__icon" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 20 20" fill="none">
                                    <path d="M5 15L15 5M15 5H7M15 5V13" stroke="currentColor" stroke-width="1.4" stroke-linecap="square"/>
                                </svg>
                            </span>
                        </div>
                        <h3 class="service-card__title"><?php echo esc_html($service['title']); ?></h3>
                        <p class="service-card__desc"><?php echo esc_html($service['description']); ?></p>
                        <?php if (! empty($service['deliverables'])) : ?>
                            <ul class="service-card__tags">
                                <?php foreach ($service['deliverables'] as $tag) : ?>
                                    <li><?php echo esc_html($tag); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>

            <h3 class="sg-group-title sg-mt-lg sg-mb-sm"><?php esc_html_e('Team Cards — Photo & 3 Monogram Tones (.team-card)', 'team-portfolio'); ?></h3>
            <div class="sg-team-demo">
                <?php foreach ($sg_team_cards as $idx => $member) : ?>
                    <?php
                    $name  = (string) $member['name'];
                    $parts = preg_split('/\s+/', trim($name)) ?: [$name];
                    $init  = mb_strtoupper(mb_substr($parts[0], 0, 1) . (isset($parts[1]) ? mb_substr($parts[1], 0, 1) : ''));
                    $tone  = ($idx % 3) + 1;
                    ?>
                    <article class="team-card">
                        <figure class="team-card__figure">
                            <?php if (! empty($member['image'])) : ?>
                                <img src="<?php echo esc_url((string) $member['image']); ?>" alt="<?php echo esc_attr($name); ?>" class="team-card__img" loading="lazy">
                            <?php else : ?>
                                <div class="team-card__placeholder team-card__placeholder--tone-<?php echo esc_attr((string) $tone); ?>" aria-hidden="true">
                                    <span class="team-card__placeholder-index"><?php echo esc_html(str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT)); ?></span>
                                    <span class="team-card__placeholder-initials"><?php echo esc_html($init); ?></span>
                                    <span class="team-card__placeholder-loc"><?php echo esc_html((string) ($member['location'] ?? 'Remote')); ?></span>
                                </div>
                            <?php endif; ?>
                            <?php if (! empty($member['socials'])) : ?>
                                <div class="team-card__socials">
                                    <?php foreach ($member['socials'] as $label => $url) : ?>
                                        <a href="<?php echo esc_url((string) $url); ?>"><?php echo esc_html((string) $label); ?></a>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </figure>
                        <div class="team-card__meta">
                            <h3 class="team-card__name"><?php echo esc_html($name); ?></h3>
                            <p class="team-card__role"><?php echo esc_html((string) $member['role']); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if ($sample_project) : ?>
                <h3 class="sg-group-title sg-mt-lg sg-mb-sm"><?php esc_html_e('Project Details & Team Chips (.project-slide__details)', 'team-portfolio'); ?></h3>
                <div class="sg-project-preview">
                    <div class="sg-project-preview__media">
                        <img src="<?php echo esc_url((string) $sample_project['image']); ?>" alt="<?php echo esc_attr((string) $sample_project['alt']); ?>" loading="lazy">
                    </div>
                    <div class="sg-project-preview__body">
                        <div class="project-slide__meta">
                            <span class="project-slide__cat"><?php echo esc_html((string) $sample_project['category']); ?></span>
                            <span class="project-slide__year"><?php echo esc_html((string) $sample_project['year']); ?></span>
                        </div>
                        <h3 class="project-slide__title"><?php echo esc_html((string) $sample_project['title']); ?></h3>
                        <p class="project-slide__desc"><?php echo esc_html((string) $sample_project['description']); ?></p>
                        <dl class="project-slide__details">
                            <div><dt><?php esc_html_e('Client', 'team-portfolio'); ?></dt><dd><?php echo esc_html((string) ($sample_project['client'] ?? '—')); ?></dd></div>
                            <div><dt><?php esc_html_e('Timeline', 'team-portfolio'); ?></dt><dd><?php echo esc_html((string) ($sample_project['duration'] ?? '—')); ?></dd></div>
                            <div><dt><?php esc_html_e('Outcome', 'team-portfolio'); ?></dt><dd class="is-highlight"><?php echo esc_html((string) ($sample_project['outcome'] ?? '—')); ?></dd></div>
                            <div><dt><?php esc_html_e('Scope', 'team-portfolio'); ?></dt><dd><?php echo esc_html((string) ($sample_project['role'] ?? '—')); ?></dd></div>
                        </dl>
                        <?php if (! empty($sample_project['team'])) : ?>
                            <div class="project-slide__team">
                                <span class="project-slide__team-label"><?php esc_html_e('Project Team', 'team-portfolio'); ?></span>
                                <ul class="project-slide__team-list">
                                    <?php foreach ($sample_project['team'] as $member_name) : ?>
                                        <li><?php echo esc_html((string) $member_name); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- 06 — Brand Assets, Favicons & OG Card -->
    <section id="sg-assets" class="sg-section sg-section--bone">
        <div class="container">
            <header class="sg-section__header">
                <span class="eyebrow">
                    <span class="eyebrow__index">06</span>
                    <span class="eyebrow__line" aria-hidden="true"></span>
                    <span><?php esc_html_e('Identity & Social Media', 'team-portfolio'); ?></span>
                </span>
                <h2 class="section-heading"><?php esc_html_e('Favicons & OG Preview', 'team-portfolio'); ?></h2>
                <p class="sg-section__desc"><?php esc_html_e('Auto-injected via inc/seo.php. Uploading a WordPress Site Icon or Customizer OG image overrides defaults automatically.', 'team-portfolio'); ?></p>
            </header>

            <div class="sg-icons-grid">
                <?php foreach ($icons as $icon) : ?>
                    <article class="sg-icon-card">
                        <div class="sg-icon-card__box">
                            <img src="<?php echo esc_url($icons_uri . '/' . $icon['file']); ?>" alt="<?php echo esc_attr($icon['file']); ?>" loading="lazy">
                        </div>
                        <code><?php echo esc_html($icon['file']); ?></code>
                        <strong><?php echo esc_html($icon['size']); ?></strong>
                        <p><?php echo esc_html($icon['role']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="sg-og-preview">
                <div class="sg-og-preview__img">
                    <img src="<?php echo esc_url($imgs_uri . '/og-image.jpg'); ?>" alt="<?php esc_attr_e('Default 1200x630 Open Graph social share image', 'team-portfolio'); ?>" loading="lazy">
                </div>
                <div class="sg-og-preview__meta">
                    <span class="sg-badge">Open Graph / Twitter Card</span>
                    <h3><code>assets/images/og-image.jpg</code></h3>
                    <p><strong>1200 × 630 JPEG</strong> — Used for Facebook, LinkedIn, Slack, Discord, and X/Twitter <code>summary_large_image</code> previews when no post thumbnail or Customizer OG image is set.</p>
                    <p class="sg-og-links">
                        <a class="link-arrow" href="<?php echo esc_url($icons_uri . '/site.webmanifest'); ?>" target="_blank" rel="noopener noreferrer">
                            <span>site.webmanifest</span>
                            <span class="link-arrow__icon" aria-hidden="true">&nearr;</span>
                        </a>
                        <a class="link-arrow" href="<?php echo esc_url(home_url('/llms.txt')); ?>" target="_blank" rel="noopener noreferrer">
                            <span>/llms.txt</span>
                            <span class="link-arrow__icon" aria-hidden="true">&nearr;</span>
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 07 — WordPress Data, CPTs & SEO Reference -->
    <section id="sg-data" class="sg-section">
        <div class="container">
            <header class="sg-section__header">
                <span class="eyebrow">
                    <span class="eyebrow__index">07</span>
                    <span class="eyebrow__line" aria-hidden="true"></span>
                    <span><?php esc_html_e('Developer Reference', 'team-portfolio'); ?></span>
                </span>
                <h2 class="section-heading"><?php esc_html_e('WP Data, CPTs & SEO', 'team-portfolio'); ?></h2>
                <p class="sg-section__desc"><?php esc_html_e('Quick cheat sheet matching README.md. Publish at least 1 entry in a CPT to replace its default demo data.', 'team-portfolio'); ?></p>
            </header>

            <div class="sg-table-wrap">
                <table class="sg-table">
                    <thead>
                        <tr>
                            <th><?php esc_html_e('CPT / Source', 'team-portfolio'); ?></th>
                            <th><?php esc_html_e('Slug / Location', 'team-portfolio'); ?></th>
                            <th><?php esc_html_e('Meta Keys / Settings', 'team-portfolio'); ?></th>
                            <th><?php esc_html_e('Used In', 'team-portfolio'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Projects</strong></td>
                            <td><code>project</code> + <code>project_category</code></td>
                            <td><code>_tp_project_client</code>, <code>_tp_project_year</code>, <code>_tp_project_duration</code>, <code>_tp_project_outcome</code>, <code>_tp_project_role</code>, <code>_tp_project_team_ids</code>, <code>_tp_project_team_names</code>, <code>_tp_project_url</code>, <code>_tp_project_featured</code></td>
                            <td>Section 04, <code>/projects/</code>, single case study, JSON-LD, <code>/llms.txt</code></td>
                        </tr>
                        <tr>
                            <td><strong>Team Members</strong></td>
                            <td><code>team_member</code></td>
                            <td><code>_tp_team_role</code>, <code>_tp_team_location</code>, <code>_tp_team_linkedin</code>, <code>_tp_team_instagram</code>, <code>_tp_team_x</code>, <code>_tp_team_website</code></td>
                            <td>Section 05, Project Team checkboxes, JSON-LD <code>Person</code>, <code>/llms.txt</code></td>
                        </tr>
                        <tr>
                            <td><strong>Services</strong></td>
                            <td><code>service</code></td>
                            <td><code>_tp_service_number</code>, <code>_tp_service_deliverables</code></td>
                            <td>Section 03, JSON-LD <code>OfferCatalog</code>, <code>/llms.txt</code></td>
                        </tr>
                        <tr>
                            <td><strong>Homepage ACF</strong></td>
                            <td>Page: <code>Homepage</code> / Front Page</td>
                            <td><code>tp_hero_*</code>, <code>tp_about_*</code>, <code>tp_services_*</code>, <code>tp_projects_*</code>, <code>tp_team_*</code>, <code>tp_contact_*</code>, <code>tp_social_*</code>, <code>tp_seo_*</code></td>
                            <td>All section headings, copy, stats, contact details, SEO/OG overrides (via <code>inc/acf-fields.php</code>)</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="sg-token-grid sg-mt-lg">
                <div class="sg-panel">
                    <h3 class="sg-group-title"><?php esc_html_e('Registered Image Sizes (inc/theme-setup.php)', 'team-portfolio'); ?></h3>
                    <div class="sg-z-list">
                        <div class="sg-z-row"><span class="sg-z-num">1920</span><code>tp-hero</code><span class="sg-z-use">1920 × 1280 hard crop</span></div>
                        <div class="sg-z-row"><span class="sg-z-num">1440</span><code>tp-project-large</code><span class="sg-z-use">1440 × 960 hard crop</span></div>
                        <div class="sg-z-row"><span class="sg-z-num">960</span><code>tp-editorial-portrait</code><span class="sg-z-use">960 × 1200 hard crop</span></div>
                        <div class="sg-z-row"><span class="sg-z-num">720</span><code>tp-team-portrait</code><span class="sg-z-use">720 × 900 hard crop</span></div>
                    </div>
                </div>

                <div class="sg-panel">
                    <h3 class="sg-group-title"><?php esc_html_e('SEO / AEO / GEO Endpoints (inc/seo.php)', 'team-portfolio'); ?></h3>
                    <div class="sg-z-list">
                        <div class="sg-z-row"><span class="sg-z-num">SEO</span><code>wp_head</code><span class="sg-z-use">Title, description, canonical, OG, Twitter/X</span></div>
                        <div class="sg-z-row"><span class="sg-z-num">AEO</span><code>JSON-LD</code><span class="sg-z-use">Organization, Person, ItemList, CreativeWork, FAQPage</span></div>
                        <div class="sg-z-row"><span class="sg-z-num">GEO</span><code>/llms.txt</code><span class="sg-z-use">Live Markdown agency & project summary for LLMs</span></div>
                        <div class="sg-z-row"><span class="sg-z-num">BOT</span><code>robots.txt</code><span class="sg-z-use">Auto-links wp-sitemap.xml &amp; /llms.txt</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="sg-toast" data-sg-toast role="status" aria-live="polite"></div>
</main>
