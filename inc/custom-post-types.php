<?php
/**
 * Custom Post Types and Taxonomies.
 *
 * Registers Projects, Team Members, and Services for full dashboard editability.
 *
 * @package TeamPortfolio
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

function team_portfolio_register_post_types(): void
{
    // 1. Projects CPT.
    register_post_type(
        'project',
        [
            'labels' => [
                'name'               => __('Projects', 'team-portfolio'),
                'singular_name'      => __('Project', 'team-portfolio'),
                'menu_name'          => __('Projects', 'team-portfolio'),
                'add_new'            => __('Add Project', 'team-portfolio'),
                'add_new_item'       => __('Add New Project', 'team-portfolio'),
                'edit_item'          => __('Edit Project', 'team-portfolio'),
                'new_item'           => __('New Project', 'team-portfolio'),
                'view_item'          => __('View Project', 'team-portfolio'),
                'search_items'       => __('Search Projects', 'team-portfolio'),
                'not_found'          => __('No projects found.', 'team-portfolio'),
                'not_found_in_trash' => __('No projects found in Trash.', 'team-portfolio'),
                'featured_image'     => __('Project Cover Image', 'team-portfolio'),
            ],
            'public'       => true,
            'has_archive'  => true,
            'rewrite'      => ['slug' => 'projects'],
            'menu_icon'    => 'dashicons-portfolio',
            'menu_position'=> 5,
            'show_in_rest' => true,
            'supports'     => ['title', 'editor', 'thumbnail', 'excerpt', 'page-attributes'],
        ]
    );

    register_taxonomy(
        'project_category',
        ['project'],
        [
            'labels' => [
                'name'          => __('Project Categories', 'team-portfolio'),
                'singular_name' => __('Project Category', 'team-portfolio'),
                'search_items'  => __('Search Categories', 'team-portfolio'),
                'all_items'     => __('All Categories', 'team-portfolio'),
                'edit_item'     => __('Edit Category', 'team-portfolio'),
                'add_new_item'  => __('Add New Category', 'team-portfolio'),
            ],
            'hierarchical'      => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,
            'rewrite'           => ['slug' => 'project-category'],
        ]
    );

    // 2. Team Members CPT.
    register_post_type(
        'team_member',
        [
            'labels' => [
                'name'               => __('Team Members', 'team-portfolio'),
                'singular_name'      => __('Team Member', 'team-portfolio'),
                'menu_name'          => __('Team', 'team-portfolio'),
                'add_new'            => __('Add Member', 'team-portfolio'),
                'add_new_item'       => __('Add New Team Member', 'team-portfolio'),
                'edit_item'          => __('Edit Team Member', 'team-portfolio'),
                'new_item'           => __('New Team Member', 'team-portfolio'),
                'view_item'          => __('View Team Member', 'team-portfolio'),
                'search_items'       => __('Search Team Members', 'team-portfolio'),
                'not_found'          => __('No team members found.', 'team-portfolio'),
                'featured_image'     => __('Member Portrait', 'team-portfolio'),
            ],
            'public'             => true,
            'publicly_queryable' => false,
            'show_ui'            => true,
            'has_archive'        => false,
            'menu_icon'          => 'dashicons-groups',
            'menu_position'      => 6,
            'show_in_rest'       => true,
            'supports'           => ['title', 'thumbnail', 'excerpt', 'page-attributes'],
        ]
    );

    // 3. Services CPT (editable directly in wp-admin without paid plugins).
    register_post_type(
        'service',
        [
            'labels' => [
                'name'               => __('Services', 'team-portfolio'),
                'singular_name'      => __('Service', 'team-portfolio'),
                'menu_name'          => __('Services', 'team-portfolio'),
                'add_new'            => __('Add Service', 'team-portfolio'),
                'add_new_item'       => __('Add New Service', 'team-portfolio'),
                'edit_item'          => __('Edit Service', 'team-portfolio'),
                'new_item'           => __('New Service', 'team-portfolio'),
                'search_items'       => __('Search Services', 'team-portfolio'),
                'not_found'          => __('No services found.', 'team-portfolio'),
            ],
            'public'             => true,
            'publicly_queryable' => false,
            'show_ui'            => true,
            'has_archive'        => false,
            'menu_icon'          => 'dashicons-lightbulb',
            'menu_position'      => 7,
            'show_in_rest'       => true,
            'supports'           => ['title', 'excerpt', 'page-attributes'],
        ]
    );
}
add_action('init', 'team_portfolio_register_post_types');

/**
 * Friendly admin columns for Projects and Team Members.
 */
function team_portfolio_project_columns(array $columns): array
{
    $new = [];
    foreach ($columns as $key => $label) {
        $new[$key] = $label;
        if ($key === 'title') {
            $new['tp_client']   = __('Client', 'team-portfolio');
            $new['tp_year']     = __('Year', 'team-portfolio');
            $new['tp_featured'] = __('Featured', 'team-portfolio');
        }
    }
    return $new;
}
add_filter('manage_project_posts_columns', 'team_portfolio_project_columns');

function team_portfolio_project_column_content(string $column, int $post_id): void
{
    switch ($column) {
        case 'tp_client':
            echo esc_html((string) get_post_meta($post_id, '_tp_project_client', true) ?: '—');
            break;
        case 'tp_year':
            echo esc_html((string) get_post_meta($post_id, '_tp_project_year', true) ?: '—');
            break;
        case 'tp_featured':
            echo get_post_meta($post_id, '_tp_project_featured', true) === '1'
                ? '<strong>' . esc_html__('Yes', 'team-portfolio') . '</strong>'
                : '—';
            break;
    }
}
add_action('manage_project_posts_custom_column', 'team_portfolio_project_column_content', 10, 2);

function team_portfolio_team_columns(array $columns): array
{
    $new = [];
    foreach ($columns as $key => $label) {
        $new[$key] = $label;
        if ($key === 'title') {
            $new['tp_role'] = __('Role / Position', 'team-portfolio');
        }
    }
    return $new;
}
add_filter('manage_team_member_posts_columns', 'team_portfolio_team_columns');

function team_portfolio_team_column_content(string $column, int $post_id): void
{
    if ($column === 'tp_role') {
        echo esc_html((string) get_post_meta($post_id, '_tp_team_role', true) ?: '—');
    }
}
add_action('manage_team_member_posts_custom_column', 'team_portfolio_team_column_content', 10, 2);
