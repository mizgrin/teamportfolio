<?php
/**
 * Native WordPress Meta Boxes (no ACF/paid plugin dependency).
 *
 * @package TeamPortfolio
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

function team_portfolio_add_meta_boxes(): void
{
    // Yield completely to ACF when the ACF plugin is active (zero duplicate meta boxes).
    if (function_exists('team_portfolio_has_acf') && team_portfolio_has_acf()) {
        return;
    }

    add_meta_box(
        'tp_project_details',
        __('Project Details', 'team-portfolio'),
        'team_portfolio_render_project_meta_box',
        'project',
        'normal',
        'high'
    );

    add_meta_box(
        'tp_team_details',
        __('Team Member Details', 'team-portfolio'),
        'team_portfolio_render_team_meta_box',
        'team_member',
        'normal',
        'high'
    );

    add_meta_box(
        'tp_service_details',
        __('Service Details', 'team-portfolio'),
        'team_portfolio_render_service_meta_box',
        'service',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'team_portfolio_add_meta_boxes');

function team_portfolio_render_project_meta_box(WP_Post $post): void
{
    wp_nonce_field('tp_save_meta_box', 'tp_meta_box_nonce');

    $client     = (string) get_post_meta($post->ID, '_tp_project_client', true);
    $year       = (string) get_post_meta($post->ID, '_tp_project_year', true);
    $duration   = (string) get_post_meta($post->ID, '_tp_project_duration', true);
    $outcome    = (string) get_post_meta($post->ID, '_tp_project_outcome', true);
    $role       = (string) get_post_meta($post->ID, '_tp_project_role', true);
    $url        = (string) get_post_meta($post->ID, '_tp_project_url', true);
    $featured   = get_post_meta($post->ID, '_tp_project_featured', true) === '1';
    $team_names = (string) get_post_meta($post->ID, '_tp_project_team_names', true);
    $team_ids   = get_post_meta($post->ID, '_tp_project_team_ids', true);
    $team_ids   = is_array($team_ids) ? array_map('intval', $team_ids) : [];

    $team_posts = get_posts(
        [
            'post_type'      => 'team_member',
            'post_status'    => 'publish',
            'posts_per_page' => 50,
            'orderby'        => ['menu_order' => 'ASC', 'title' => 'ASC'],
        ]
    );
    ?>
    <table class="form-table" role="presentation">
        <tr>
            <th><label for="tp_project_client"><?php esc_html_e('Client', 'team-portfolio'); ?></label></th>
            <td><input type="text" id="tp_project_client" name="tp_project_client" value="<?php echo esc_attr($client); ?>" class="regular-text" placeholder="e.g. Kuro Architects"></td>
        </tr>
        <tr>
            <th><label for="tp_project_year"><?php esc_html_e('Year', 'team-portfolio'); ?></label></th>
            <td><input type="text" id="tp_project_year" name="tp_project_year" value="<?php echo esc_attr($year); ?>" class="small-text" placeholder="2026"></td>
        </tr>
        <tr>
            <th><label for="tp_project_duration"><?php esc_html_e('Timeline / Duration', 'team-portfolio'); ?></label></th>
            <td><input type="text" id="tp_project_duration" name="tp_project_duration" value="<?php echo esc_attr($duration); ?>" class="regular-text" placeholder="e.g. 10 Weeks"></td>
        </tr>
        <tr>
            <th><label for="tp_project_outcome"><?php esc_html_e('Outcome / Impact', 'team-portfolio'); ?></label></th>
            <td><input type="text" id="tp_project_outcome" name="tp_project_outcome" value="<?php echo esc_attr($outcome); ?>" class="regular-text" placeholder="e.g. +142% Qualified Inquiries"></td>
        </tr>
        <tr>
            <th><label for="tp_project_role"><?php esc_html_e('Deliverables / Scope', 'team-portfolio'); ?></label></th>
            <td><input type="text" id="tp_project_role" name="tp_project_role" value="<?php echo esc_attr($role); ?>" class="regular-text" placeholder="Brand Identity, Web Design, Motion"></td>
        </tr>
        <tr>
            <th><?php esc_html_e('Assigned Team Members', 'team-portfolio'); ?></th>
            <td>
                <?php if (! empty($team_posts)) : ?>
                    <fieldset>
                        <?php foreach ($team_posts as $member) : ?>
                            <label style="display:inline-block;margin:0 16px 6px 0;">
                                <input
                                    type="checkbox"
                                    name="tp_project_team_ids[]"
                                    value="<?php echo esc_attr((string) $member->ID); ?>"
                                    <?php checked(in_array($member->ID, $team_ids, true)); ?>
                                >
                                <?php echo esc_html($member->post_title); ?>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>
                    <p class="description"><?php esc_html_e('Select team members who worked on this project.', 'team-portfolio'); ?></p>
                <?php else : ?>
                    <p class="description"><?php esc_html_e('No Team CPT entries yet — enter names below or add members under wp-admin → Team.', 'team-portfolio'); ?></p>
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <th><label for="tp_project_team_names"><?php esc_html_e('Team Names (optional override)', 'team-portfolio'); ?></label></th>
            <td>
                <input type="text" id="tp_project_team_names" name="tp_project_team_names" value="<?php echo esc_attr($team_names); ?>" class="large-text" placeholder="Aarav Shrestha, Haruka Sato, Elena Novak">
                <p class="description"><?php esc_html_e('Comma-separated fallback list used if no checkboxes are selected above.', 'team-portfolio'); ?></p>
            </td>
        </tr>
        <tr>
            <th><label for="tp_project_url"><?php esc_html_e('Live Project URL', 'team-portfolio'); ?></label></th>
            <td><input type="url" id="tp_project_url" name="tp_project_url" value="<?php echo esc_url($url); ?>" class="regular-text" placeholder="https://"></td>
        </tr>
        <tr>
            <th><?php esc_html_e('Homepage Showcase', 'team-portfolio'); ?></th>
            <td>
                <label>
                    <input type="checkbox" name="tp_project_featured" value="1" <?php checked($featured); ?>>
                    <?php esc_html_e('Feature this project on the homepage slider', 'team-portfolio'); ?>
                </label>
            </td>
        </tr>
    </table>
    <?php
}

function team_portfolio_render_team_meta_box(WP_Post $post): void
{
    wp_nonce_field('tp_save_meta_box', 'tp_meta_box_nonce');

    $role      = (string) get_post_meta($post->ID, '_tp_team_role', true);
    $location  = (string) get_post_meta($post->ID, '_tp_team_location', true);
    $linkedin  = (string) get_post_meta($post->ID, '_tp_team_linkedin', true);
    $instagram = (string) get_post_meta($post->ID, '_tp_team_instagram', true);
    $x_handle  = (string) get_post_meta($post->ID, '_tp_team_x', true);
    $website   = (string) get_post_meta($post->ID, '_tp_team_website', true);
    ?>
    <table class="form-table" role="presentation">
        <tr>
            <th><label for="tp_team_role"><?php esc_html_e('Role / Position', 'team-portfolio'); ?></label></th>
            <td><input type="text" id="tp_team_role" name="tp_team_role" value="<?php echo esc_attr($role); ?>" class="regular-text" placeholder="Creative Director"></td>
        </tr>
        <tr>
            <th><label for="tp_team_location"><?php esc_html_e('Location (optional)', 'team-portfolio'); ?></label></th>
            <td><input type="text" id="tp_team_location" name="tp_team_location" value="<?php echo esc_attr($location); ?>" class="regular-text" placeholder="Tokyo / Remote"></td>
        </tr>
        <tr>
            <th><label for="tp_team_linkedin"><?php esc_html_e('LinkedIn URL', 'team-portfolio'); ?></label></th>
            <td><input type="url" id="tp_team_linkedin" name="tp_team_linkedin" value="<?php echo esc_url($linkedin); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="tp_team_instagram"><?php esc_html_e('Instagram URL', 'team-portfolio'); ?></label></th>
            <td><input type="url" id="tp_team_instagram" name="tp_team_instagram" value="<?php echo esc_url($instagram); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="tp_team_x"><?php esc_html_e('X / Twitter URL', 'team-portfolio'); ?></label></th>
            <td><input type="url" id="tp_team_x" name="tp_team_x" value="<?php echo esc_url($x_handle); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="tp_team_website"><?php esc_html_e('Portfolio / Website URL', 'team-portfolio'); ?></label></th>
            <td><input type="url" id="tp_team_website" name="tp_team_website" value="<?php echo esc_url($website); ?>" class="regular-text"></td>
        </tr>
    </table>
    <?php
}

function team_portfolio_render_service_meta_box(WP_Post $post): void
{
    wp_nonce_field('tp_save_meta_box', 'tp_meta_box_nonce');

    $number       = (string) get_post_meta($post->ID, '_tp_service_number', true);
    $deliverables = (string) get_post_meta($post->ID, '_tp_service_deliverables', true);
    ?>
    <table class="form-table" role="presentation">
        <tr>
            <th><label for="tp_service_number"><?php esc_html_e('Index Label', 'team-portfolio'); ?></label></th>
            <td><input type="text" id="tp_service_number" name="tp_service_number" value="<?php echo esc_attr($number); ?>" class="small-text" placeholder="01"></td>
        </tr>
        <tr>
            <th><label for="tp_service_deliverables"><?php esc_html_e('Deliverables (comma-separated)', 'team-portfolio'); ?></label></th>
            <td><input type="text" id="tp_service_deliverables" name="tp_service_deliverables" value="<?php echo esc_attr($deliverables); ?>" class="large-text" placeholder="Brand Strategy, Visual Systems, Typography"></td>
        </tr>
    </table>
    <?php
}

function team_portfolio_save_meta_boxes(int $post_id): void
{
    if (function_exists('team_portfolio_has_acf') && team_portfolio_has_acf()) {
        return;
    }

    if (! isset($_POST['tp_meta_box_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['tp_meta_box_nonce'])), 'tp_save_meta_box')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (! current_user_can('edit_post', $post_id)) {
        return;
    }

    $post_type = get_post_type($post_id);

    if ($post_type === 'project') {
        $text_fields = [
            'tp_project_client'     => '_tp_project_client',
            'tp_project_year'       => '_tp_project_year',
            'tp_project_duration'   => '_tp_project_duration',
            'tp_project_outcome'    => '_tp_project_outcome',
            'tp_project_role'       => '_tp_project_role',
            'tp_project_team_names' => '_tp_project_team_names',
        ];
        foreach ($text_fields as $input => $meta_key) {
            if (isset($_POST[$input])) {
                update_post_meta($post_id, $meta_key, sanitize_text_field(wp_unslash($_POST[$input])));
            }
        }
        if (isset($_POST['tp_project_team_ids']) && is_array($_POST['tp_project_team_ids'])) {
            $ids = array_values(array_filter(array_map('absint', wp_unslash($_POST['tp_project_team_ids']))));
            update_post_meta($post_id, '_tp_project_team_ids', $ids);
        } else {
            delete_post_meta($post_id, '_tp_project_team_ids');
        }
        if (isset($_POST['tp_project_url'])) {
            update_post_meta($post_id, '_tp_project_url', esc_url_raw(wp_unslash($_POST['tp_project_url'])));
        }
        $featured = isset($_POST['tp_project_featured']) ? '1' : '0';
        update_post_meta($post_id, '_tp_project_featured', $featured);
    }

    if ($post_type === 'team_member') {
        foreach (['tp_team_role' => '_tp_team_role', 'tp_team_location' => '_tp_team_location'] as $input => $meta_key) {
            if (isset($_POST[$input])) {
                update_post_meta($post_id, $meta_key, sanitize_text_field(wp_unslash($_POST[$input])));
            }
        }
        foreach (['tp_team_linkedin' => '_tp_team_linkedin', 'tp_team_instagram' => '_tp_team_instagram', 'tp_team_x' => '_tp_team_x', 'tp_team_website' => '_tp_team_website'] as $input => $meta_key) {
            if (isset($_POST[$input])) {
                update_post_meta($post_id, $meta_key, esc_url_raw(wp_unslash($_POST[$input])));
            }
        }
    }

    if ($post_type === 'service') {
        if (isset($_POST['tp_service_number'])) {
            update_post_meta($post_id, '_tp_service_number', sanitize_text_field(wp_unslash($_POST['tp_service_number'])));
        }
        if (isset($_POST['tp_service_deliverables'])) {
            update_post_meta($post_id, '_tp_service_deliverables', sanitize_text_field(wp_unslash($_POST['tp_service_deliverables'])));
        }
    }
}
add_action('save_post', 'team_portfolio_save_meta_boxes');
