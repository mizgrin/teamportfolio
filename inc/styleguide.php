<?php
/**
 * Developer Styleguide routing (/styleguide) and helpers.
 *
 * Works immediately without manually creating a WordPress Page:
 *   - Supports rewrite rule ^styleguide/?$
 *   - Falls back to REQUEST_URI interception before permalink flush
 *   - Also works if an editor creates a WP Page assigned to the "Styleguide" template
 *
 * @package TeamPortfolio
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Determine whether the current request is the developer styleguide.
 */
function team_portfolio_is_styleguide(): bool
{
    if ((string) get_query_var('tp_styleguide') === '1') {
        return true;
    }

    if (is_page_template('page-styleguide.php')) {
        return true;
    }

    $req_path = isset($_SERVER['REQUEST_URI']) ? (string) parse_url((string) $_SERVER['REQUEST_URI'], PHP_URL_PATH) : '';
    $home_path = (string) parse_url(home_url('/'), PHP_URL_PATH);
    $rel_path  = trim(substr($req_path, strlen(rtrim($home_path, '/'))), '/');

    return $rel_path === 'styleguide';
}

/**
 * Register /styleguide rewrite rule and query var.
 */
function team_portfolio_register_styleguide_route(): void
{
    add_rewrite_rule('^styleguide/?$', 'index.php?tp_styleguide=1', 'top');
}
add_action('init', 'team_portfolio_register_styleguide_route');

function team_portfolio_styleguide_query_var(array $vars): array
{
    $vars[] = 'tp_styleguide';
    return $vars;
}
add_filter('query_vars', 'team_portfolio_styleguide_query_var');

/**
 * Serve page-styleguide.php with HTTP 200 on /styleguide (even before flushing permalinks).
 */
function team_portfolio_serve_styleguide(): void
{
    if (! team_portfolio_is_styleguide() || is_page_template('page-styleguide.php')) {
        return;
    }

    global $wp_query;
    if ($wp_query instanceof WP_Query) {
        $wp_query->is_404  = false;
        $wp_query->is_page = false;
    }

    status_header(200);
    header('X-Robots-Tag: noindex, nofollow');

    $template = TEAM_PORTFOLIO_DIR . '/page-styleguide.php';
    if (file_exists($template)) {
        include $template;
        exit;
    }
}
add_action('template_redirect', 'team_portfolio_serve_styleguide', 1);

/**
 * Add .is-styleguide-page body class for styling and JS initialization.
 *
 * @param string[] $classes Existing body classes.
 * @return string[]
 */
function team_portfolio_styleguide_body_class(array $classes): array
{
    if (team_portfolio_is_styleguide()) {
        $classes[] = 'is-styleguide-page';
    }
    return $classes;
}
add_filter('body_class', 'team_portfolio_styleguide_body_class');

/**
 * Clean document <title> for /styleguide.
 *
 * @param array<string, string> $parts Document title parts.
 * @return array<string, string>
 */
function team_portfolio_styleguide_title_parts(array $parts): array
{
    if (! team_portfolio_is_styleguide()) {
        return $parts;
    }

    $brand = function_exists('team_portfolio_seo_brand_name')
        ? team_portfolio_seo_brand_name()
        : (get_bloginfo('name') ?: 'Atelier Koma');

    return [
        'title' => sprintf(__('Styleguide — %s', 'team-portfolio'), $brand),
    ];
}
add_filter('document_title_parts', 'team_portfolio_styleguide_title_parts', 20);
