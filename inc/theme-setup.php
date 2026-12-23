<?php
/**
 * Core theme setup and WordPress feature support.
 *
 * @package TeamPortfolio
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

if (! function_exists('team_portfolio_setup')) {
    function team_portfolio_setup(): void
    {
        load_theme_textdomain('team-portfolio', TEAM_PORTFOLIO_DIR . '/languages');

        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('automatic-feed-links');
        add_theme_support('responsive-embeds');
        add_theme_support('align-wide');

        add_theme_support(
            'custom-logo',
            [
                'height'      => 80,
                'width'       => 260,
                'flex-height' => true,
                'flex-width'  => true,
                'header-text' => ['site-title', 'site-description'],
            ]
        );

        add_theme_support(
            'html5',
            [
                'search-form',
                'comment-form',
                'comment-list',
                'gallery',
                'caption',
                'style',
                'script',
            ]
        );

        // Custom editorial image sizes for portfolio consistency and performance.
        add_image_size('tp-hero', 1920, 1280, true);
        add_image_size('tp-project-large', 1440, 960, true);
        add_image_size('tp-team-portrait', 720, 900, true);
        add_image_size('tp-editorial-portrait', 960, 1200, true);

        register_nav_menus(
            [
                'primary' => esc_html__('Primary Navigation', 'team-portfolio'),
                'footer'  => esc_html__('Footer Navigation', 'team-portfolio'),
            ]
        );
    }
}
add_action('after_setup_theme', 'team_portfolio_setup');

if (! function_exists('team_portfolio_content_width')) {
    function team_portfolio_content_width(): void
    {
        $GLOBALS['content_width'] = apply_filters('team_portfolio_content_width', 1320);
    }
}
add_action('after_setup_theme', 'team_portfolio_content_width', 0);

/**
 * Add contextual body classes for CSS and JS targeting.
 *
 * @param string[] $classes Existing body classes.
 * @return string[]
 */
function team_portfolio_body_classes(array $classes): array
{
    if (is_front_page()) {
        $classes[] = 'is-fullpage-home';
    } else {
        $classes[] = 'is-standard-page';
    }

    if (is_admin_bar_showing()) {
        $classes[] = 'has-wp-admin-bar';
    }

    return $classes;
}
add_filter('body_class', 'team_portfolio_body_classes');

/**
 * Cleanly remove WordPress emoji bloat from frontend.
 */
function team_portfolio_cleanup_head(): void
{
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
}
add_action('init', 'team_portfolio_cleanup_head');

/**
 * Flush rewrite rules after theme activation so CPT URLs work immediately.
 */
function team_portfolio_after_switch_theme(): void
{
    if (function_exists('team_portfolio_register_post_types')) {
        team_portfolio_register_post_types();
    }
    if (function_exists('team_portfolio_register_llms_route')) {
        team_portfolio_register_llms_route();
    }
    if (function_exists('team_portfolio_register_styleguide_route')) {
        team_portfolio_register_styleguide_route();
    }
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'team_portfolio_after_switch_theme');
