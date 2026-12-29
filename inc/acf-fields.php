<?php
/**
 * ACF Local JSON Sync Configuration & Field Helpers.
 *
 * All Field Groups, Custom Post Types, and Taxonomies live as ACF 6.x Local JSON
 * files inside `/acf-json/` so they can be synced directly inside wp-admin:
 *   - ACF -> Field Groups -> Sync available
 *   - ACF -> Post Types   -> Sync available
 *   - ACF -> Taxonomies   -> Sync available
 *
 * PHP intentionally does NOT call acf_add_local_field_group() so ACF always
 * detects the JSON files as syncable rather than locked to PHP.
 *
 * @package TeamPortfolio
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Check whether ACF is active.
 */
function team_portfolio_has_acf(): bool
{
    return function_exists('get_field') && defined('ACF');
}

/**
 * Save ACF JSON files directly into the theme's acf-json/ folder.
 */
function team_portfolio_acf_json_save_point(string $path): string
{
    return TEAM_PORTFOLIO_DIR . '/acf-json';
}
add_filter('acf/settings/save_json', 'team_portfolio_acf_json_save_point');

/**
 * Load ACF JSON files from the theme's acf-json/ folder (field groups, post types, taxonomies).
 *
 * @param string[] $paths Existing ACF load paths.
 * @return string[]
 */
function team_portfolio_acf_json_load_point(array $paths): array
{
    $custom = TEAM_PORTFOLIO_DIR . '/acf-json';
    if (! in_array($custom, $paths, true)) {
        $paths[] = $custom;
    }
    return $paths;
}
add_filter('acf/settings/load_json', 'team_portfolio_acf_json_load_point');

/**
 * Locate the WordPress Page ID used for Homepage ACF fields.
 * Prefers a page with slug "homepage", falls back to title "Homepage", then Static Front Page.
 */
function team_portfolio_get_homepage_id(): int
{
    static $cached_id = null;
    if ($cached_id !== null) {
        return $cached_id;
    }

    $page = get_page_by_path('homepage');
    if ($page instanceof WP_Post && $page->post_status !== 'trash') {
        $cached_id = (int) $page->ID;
        return $cached_id;
    }

    $pages = get_posts(
        [
            'post_type'      => 'page',
            'title'          => 'Homepage',
            'post_status'    => ['publish', 'draft', 'private', 'pending'],
            'posts_per_page' => 1,
            'fields'         => 'ids',
        ]
    );
    if (! empty($pages)) {
        $cached_id = (int) $pages[0];
        return $cached_id;
    }

    $front_id = (int) get_option('page_on_front');
    if ($front_id > 0) {
        $cached_id = $front_id;
        return $cached_id;
    }

    $cached_id = 0;
    return $cached_id;
}

/**
 * Dynamically attach the Homepage ACF field group to the Page named "Homepage"
 * without hardcoding a database post ID inside acf-json/group_tp_homepage.json.
 *
 * @param array<string, mixed> $field_group ACF field group config.
 * @return array<string, mixed>
 */
function team_portfolio_attach_homepage_acf_location(array $field_group): array
{
    if (($field_group['key'] ?? '') !== 'group_tp_homepage') {
        return $field_group;
    }

    // Never mutate the schema when editing or syncing inside ACF's own admin UI.
    if (is_admin()) {
        if (isset($_GET['acfsync']) || isset($_GET['acfsynccomplete']) || (isset($_GET['post_type']) && $_GET['post_type'] === 'acf-field-group')) {
            return $field_group;
        }
        if (function_exists('get_current_screen')) {
            $screen = get_current_screen();
            if ($screen && in_array($screen->post_type ?? '', ['acf-field-group'], true)) {
                return $field_group;
            }
        }
    }

    $homepage_id = team_portfolio_get_homepage_id();
    if ($homepage_id <= 0) {
        return $field_group;
    }

    $location = is_array($field_group['location'] ?? null) ? $field_group['location'] : [];
    $target   = [
        'param'    => 'page',
        'operator' => '==',
        'value'    => (string) $homepage_id,
    ];

    $already_present = false;
    foreach ($location as $rule_group) {
        if (is_array($rule_group) && count($rule_group) === 1 && ($rule_group[0]['param'] ?? '') === 'page' && (string) ($rule_group[0]['value'] ?? '') === (string) $homepage_id) {
            $already_present = true;
            break;
        }
    }

    if (! $already_present) {
        $location[] = [$target];
        $field_group['location'] = $location;
    }

    return $field_group;
}
add_filter('acf/prepare_field_group_for_display', 'team_portfolio_attach_homepage_acf_location');
add_filter('acf/get_field_group', 'team_portfolio_attach_homepage_acf_location');

/**
 * Read a field from ACF (when active) with graceful fallback to native post meta.
 *
 * @param mixed $default Fallback value when empty.
 * @return mixed
 */
function team_portfolio_get_meta(string $key, int $post_id = 0, mixed $default = ''): mixed
{
    $target_id = $post_id > 0 ? $post_id : (int) get_the_ID();
    if ($target_id <= 0) {
        return $default;
    }

    if (function_exists('get_field')) {
        $acf_val = get_field($key, $target_id);
        if ($acf_val !== null && $acf_val !== '' && $acf_val !== []) {
            return $acf_val;
        }
    }

    $meta_val = get_post_meta($target_id, $key, true);
    if ($meta_val !== '' && $meta_val !== null && $meta_val !== []) {
        return $meta_val;
    }

    return $default;
}

/**
 * Normalize an ACF image/text/bool field value into a clean string.
 */
function team_portfolio_normalize_acf_string(mixed $value): string
{
    if (is_string($value)) {
        return $value;
    }
    if (is_bool($value)) {
        return $value ? '1' : '0';
    }
    if (is_numeric($value)) {
        return (string) $value;
    }
    if (is_array($value) && isset($value['url']) && is_string($value['url'])) {
        return $value['url'];
    }
    return '';
}
