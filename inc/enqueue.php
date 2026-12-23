<?php
/**
 * Asset enqueuing with Vite manifest support.
 *
 * Loads homepage-specific FullPage.js + GSAP orchestration ONLY on the front page.
 *
 * @package TeamPortfolio
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Retrieve the decoded Vite manifest.
 *
 * @return array<string, mixed>|null
 */
function team_portfolio_get_vite_manifest(): ?array
{
    static $manifest = null;

    if ($manifest !== null) {
        return $manifest;
    }

    $manifest_paths = [
        TEAM_PORTFOLIO_DIR . '/assets/build/.vite/manifest.json',
        TEAM_PORTFOLIO_DIR . '/assets/build/manifest.json',
    ];

    foreach ($manifest_paths as $path) {
        if (file_exists($path)) {
            $contents = file_get_contents($path);
            if ($contents !== false) {
                $decoded = json_decode($contents, true);
                if (is_array($decoded)) {
                    $manifest = $decoded;
                    return $manifest;
                }
            }
        }
    }

    $manifest = [];
    return $manifest;
}

/**
 * Enqueue a Vite entry and any CSS chunks or imported chunk CSS it references.
 *
 * @param string   $entry  Entry path relative to theme root (e.g. 'src/js/main.js').
 * @param string   $handle WordPress script handle.
 * @param string[] $deps   WordPress script dependencies.
 */
function team_portfolio_enqueue_vite_entry(string $entry, string $handle, array $deps = []): void
{
    $dev_server = defined('TEAM_PORTFOLIO_VITE_DEV') && TEAM_PORTFOLIO_VITE_DEV;

    if ($dev_server) {
        if ($handle === 'tp-main') {
            wp_enqueue_script('tp-vite-client', 'http://127.0.0.1:5173/@vite/client', [], null, true);
        }
        wp_enqueue_script($handle, 'http://127.0.0.1:5173/' . ltrim($entry, '/'), $deps, null, true);
        return;
    }

    $manifest = team_portfolio_get_vite_manifest();
    if (empty($manifest) || ! isset($manifest[$entry]) || ! is_array($manifest[$entry])) {
        return;
    }

    $chunk      = $manifest[$entry];
    $build_uri  = TEAM_PORTFOLIO_URI . '/assets/build/';
    $build_path = TEAM_PORTFOLIO_DIR . '/assets/build/';
    $css_files  = [];

    // Collect CSS from imported shared chunks first so entry CSS wins cascade order.
    if (! empty($chunk['imports']) && is_array($chunk['imports'])) {
        foreach ($chunk['imports'] as $import_key) {
            if (! empty($manifest[$import_key]['css']) && is_array($manifest[$import_key]['css'])) {
                foreach ($manifest[$import_key]['css'] as $css_file) {
                    $css_files[] = $css_file;
                }
            }
        }
    }

    if (! empty($chunk['css']) && is_array($chunk['css'])) {
        foreach ($chunk['css'] as $css_file) {
            $css_files[] = $css_file;
        }
    }

    $css_files = array_unique($css_files);
    foreach ($css_files as $index => $css_file) {
        $ver = file_exists($build_path . $css_file)
            ? (string) filemtime($build_path . $css_file)
            : TEAM_PORTFOLIO_VERSION;

        wp_enqueue_style(
            $handle . '-style-' . $index,
            $build_uri . $css_file,
            [],
            $ver
        );
    }

    if (! empty($chunk['file'])) {
        $js_file = (string) $chunk['file'];
        $ver     = file_exists($build_path . $js_file)
            ? (string) filemtime($build_path . $js_file)
            : TEAM_PORTFOLIO_VERSION;

        wp_enqueue_script(
            $handle,
            $build_uri . $js_file,
            $deps,
            $ver,
            true
        );
    }
}

/**
 * Mark Vite scripts as ES modules.
 */
function team_portfolio_module_script_tag(string $tag, string $handle, string $src): string
{
    $module_handles = ['tp-vite-client', 'tp-main', 'tp-home'];
    if (in_array($handle, $module_handles, true)) {
        return '<script type="module" src="' . esc_url($src) . '" id="' . esc_attr($handle) . '-js"></script>' . "\n";
    }
    return $tag;
}
add_filter('script_loader_tag', 'team_portfolio_module_script_tag', 10, 3);

/**
 * Preconnect Google Fonts for faster display typography loading.
 */
function team_portfolio_font_preconnect(array $urls, string $relation_type): array
{
    if ($relation_type === 'preconnect') {
        $urls[] = 'https://fonts.googleapis.com';
        $urls[] = [
            'href'        => 'https://fonts.gstatic.com',
            'crossorigin' => 'anonymous',
        ];
    }
    return $urls;
}
add_filter('wp_resource_hints', 'team_portfolio_font_preconnect', 10, 2);

/**
 * Enqueue frontend stylesheets and scripts.
 */
function team_portfolio_enqueue_assets(): void
{
    // Expressive contemporary sans typography: Syne (sculptural display), Bricolage Grotesque (customised sans accents), Plus Jakarta Sans (body), Space Mono (indices).
    wp_enqueue_style(
        'tp-google-fonts',
        'https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,500;12..96,600;12..96,700&family=Plus+Jakarta+Sans:wght@400;500;600&family=Space+Mono:wght@400;700&family=Syne:wght@600;700;800&display=swap',
        [],
        null
    );

    // Base theme header stylesheet (lightweight; compiled styles come from Vite).
    wp_enqueue_style('team-portfolio-style', get_stylesheet_uri(), [], TEAM_PORTFOLIO_VERSION);

    // Global JS + SCSS bundle.
    team_portfolio_enqueue_vite_entry('src/js/main.js', 'tp-main');

    // Homepage-only FullPage.js + GSAP section timelines + Swiper showcase.
    if (is_front_page()) {
        team_portfolio_enqueue_vite_entry('src/js/home.js', 'tp-home', ['tp-main']);
    }

    wp_localize_script(
        'tp-main',
        'teamPortfolioConfig',
        [
            'isFrontPage' => is_front_page(),
            'hasAdminBar' => is_admin_bar_showing(),
            'homeUrl'     => esc_url(home_url('/')),
            'sectionAnchors' => [
                'hero',
                'about',
                'services',
                'projects',
                'team',
                'contact',
            ],
            'sectionLabels' => [
                __('Intro', 'team-portfolio'),
                __('About', 'team-portfolio'),
                __('Services', 'team-portfolio'),
                __('Projects', 'team-portfolio'),
                __('Team', 'team-portfolio'),
                __('Contact', 'team-portfolio'),
            ],
        ]
    );

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'team_portfolio_enqueue_assets');
