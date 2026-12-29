<?php
/**
 * Template helper functions and dynamic content loaders.
 *
 * Separates WordPress query/fallback logic from presentation templates.
 *
 * @package TeamPortfolio
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Return the packaged fallback image URI if it exists.
 */
function team_portfolio_asset_image(string $filename): string
{
    $rel  = '/assets/images/' . ltrim($filename, '/');
    $path = TEAM_PORTFOLIO_DIR . $rel;

    if (file_exists($path)) {
        return TEAM_PORTFOLIO_URI . $rel;
    }

    return '';
}

/**
 * Render the custom logo or styled typographic wordmark.
 */
function team_portfolio_brand_mark(): void
{
    if (has_custom_logo()) {
        the_custom_logo();
        return;
    }

    $site_name = get_bloginfo('name');
    if ($site_name === '' || $site_name === 'team-portfolio') {
        $site_name = 'Zevya';
    }
    ?>
    <a class="site-brand__link" href="<?php echo esc_url(home_url('/')); ?>" rel="home">
        <span class="site-brand__dot" aria-hidden="true"></span>
        <span class="site-brand__name"><?php echo esc_html($site_name); ?></span>
    </a>
    <?php
}

/**
 * Retrieve homepage navigation links.
 *
 * @return array<int, array{anchor: string, label: string}>
 */
function team_portfolio_get_section_nav(): array
{
    return [
        ['anchor' => 'hero', 'label' => __('Intro', 'team-portfolio')],
        ['anchor' => 'about', 'label' => __('About', 'team-portfolio')],
        ['anchor' => 'services', 'label' => __('Services', 'team-portfolio')],
        ['anchor' => 'projects', 'label' => __('Projects', 'team-portfolio')],
        ['anchor' => 'team', 'label' => __('Team', 'team-portfolio')],
        ['anchor' => 'contact', 'label' => __('Contact', 'team-portfolio')],
    ];
}

/**
 * Load Services from CPT with clean editorial defaults when none exist yet.
 *
 * @return array<int, array{number: string, title: string, description: string, deliverables: string[]}>
 */
function team_portfolio_get_services(): array
{
    $query = new WP_Query(
        [
            'post_type'      => 'service',
            'post_status'    => 'publish',
            'posts_per_page' => 6,
            'orderby'        => ['menu_order' => 'ASC', 'date' => 'ASC'],
            'no_found_rows'  => true,
        ]
    );

    if ($query->have_posts()) {
        $items = [];
        $index = 1;
        while ($query->have_posts()) {
            $query->the_post();
            $post_id      = get_the_ID();
            $number       = (string) team_portfolio_get_meta('_tp_service_number', $post_id, '');
            $deliverables = (string) team_portfolio_get_meta('_tp_service_deliverables', $post_id, '');
            $list         = array_values(array_filter(array_map('trim', explode(',', $deliverables))));

            $items[] = [
                'number'       => $number !== '' ? $number : str_pad((string) $index, 2, '0', STR_PAD_LEFT),
                'title'        => get_the_title(),
                'description'  => has_excerpt() ? get_the_excerpt() : wp_trim_words(wp_strip_all_tags(get_the_content()), 24),
                'deliverables' => $list,
            ];
            $index++;
        }
        wp_reset_postdata();
        return $items;
    }

    return [
        [
            'number'       => '01',
            'title'        => __('Brand Strategy & Identity', 'team-portfolio'),
            'description'  => __('Architectural visual identities, custom typography pairings, and brand systems engineered to command attention across print and screen.', 'team-portfolio'),
            'deliverables' => [__('Positioning', 'team-portfolio'), __('Visual Identity', 'team-portfolio'), __('Brand Guidelines', 'team-portfolio')],
        ],
        [
            'number'       => '02',
            'title'        => __('Digital Design & Direction', 'team-portfolio'),
            'description'  => __('Editorial websites, interactive flagship stores, and design systems built with deliberate rhythm, stark hierarchy, and effortless usability.', 'team-portfolio'),
            'deliverables' => [__('UX Architecture', 'team-portfolio'), __('Art Direction', 'team-portfolio'), __('UI Systems', 'team-portfolio')],
        ],
        [
            'number'       => '03',
            'title'        => __('Creative Engineering', 'team-portfolio'),
            'description'  => __('Bespoke WordPress platforms and fluid front-end builds powered by modern JavaScript, performant CSS, and precision motion choreography.', 'team-portfolio'),
            'deliverables' => [__('WordPress Themes', 'team-portfolio'), __('GSAP Motion', 'team-portfolio'), __('Performance', 'team-portfolio')],
        ],
        [
            'number'       => '04',
            'title'        => __('Campaign & Film Motion', 'team-portfolio'),
            'description'  => __('Launch films, kinetic typography, and tactile 3D visual narratives that extend your brand’s voice into every moving touchpoint.', 'team-portfolio'),
            'deliverables' => [__('Launch Films', 'team-portfolio'), __('3D Direction', 'team-portfolio'), __('Social Toolkits', 'team-portfolio')],
        ],
    ];
}

/**
 * Resolve team member names assigned to a project.
 *
 * @return string[]
 */
function team_portfolio_get_project_team_names(int $post_id): array
{
    $team_ids = team_portfolio_get_meta('_tp_project_team_ids', $post_id, []);
    $names    = [];

    if (is_array($team_ids) && ! empty($team_ids)) {
        foreach ($team_ids as $member) {
            $member_id    = $member instanceof WP_Post ? (int) $member->ID : (int) $member;
            $member_title = $member_id > 0 ? get_the_title($member_id) : '';
            if ($member_title !== '') {
                $names[] = $member_title;
            }
        }
    }

    if (empty($names)) {
        $raw = (string) team_portfolio_get_meta('_tp_project_team_names', $post_id, '');
        if ($raw !== '') {
            $names = array_values(array_filter(array_map('trim', explode(',', $raw))));
        }
    }

    return $names;
}

/**
 * Load featured Projects from CPT with rich editorial defaults when none exist yet.
 *
 * @return array<int, array<string, mixed>>
 */
function team_portfolio_get_featured_projects(): array
{
    // First try projects explicitly marked featured.
    $query = new WP_Query(
        [
            'post_type'      => 'project',
            'post_status'    => 'publish',
            'posts_per_page' => 6,
            'orderby'        => ['menu_order' => 'ASC', 'date' => 'DESC'],
            'meta_query'     => [
                [
                    'key'   => '_tp_project_featured',
                    'value' => '1',
                ],
            ],
            'no_found_rows'  => true,
        ]
    );

    if (! $query->have_posts()) {
        $query = new WP_Query(
            [
                'post_type'      => 'project',
                'post_status'    => 'publish',
                'posts_per_page' => 6,
                'orderby'        => ['menu_order' => 'ASC', 'date' => 'DESC'],
                'no_found_rows'  => true,
            ]
        );
    }

    if ($query->have_posts()) {
        $items = [];
        while ($query->have_posts()) {
            $query->the_post();
            $post_id = get_the_ID();
            $terms   = get_the_terms($post_id, 'project_category');
            $cat     = ($terms && ! is_wp_error($terms)) ? $terms[0]->name : __('Case Study', 'team-portfolio');
            $image    = get_the_post_thumbnail_url($post_id, 'tp-project-large');
            $meta_url = (string) team_portfolio_get_meta('_tp_project_url', $post_id, '');

            $items[] = [
                'title'       => get_the_title(),
                'category'    => $cat,
                'client'      => (string) team_portfolio_get_meta('_tp_project_client', $post_id, ''),
                'year'        => (string) team_portfolio_get_meta('_tp_project_year', $post_id, ''),
                'duration'    => (string) team_portfolio_get_meta('_tp_project_duration', $post_id, ''),
                'outcome'     => (string) team_portfolio_get_meta('_tp_project_outcome', $post_id, ''),
                'role'        => (string) team_portfolio_get_meta('_tp_project_role', $post_id, ''),
                'team'        => team_portfolio_get_project_team_names($post_id),
                'description' => has_excerpt() ? get_the_excerpt() : wp_trim_words(wp_strip_all_tags(get_the_content()), 28),
                'image'       => $image ?: team_portfolio_asset_image('project-1.jpg'),
                'alt'         => get_the_title(),
                'url'         => get_permalink(),
                'external'    => $meta_url,
            ];
        }
        wp_reset_postdata();
        return $items;
    }

    $archive_url = get_post_type_archive_link('project') ?: '#contact';

    return [
        [
            'title'       => __('Kuro Pavilion', 'team-portfolio'),
            'category'    => __('Architecture & Web', 'team-portfolio'),
            'client'      => 'Kuro Architects',
            'year'        => '2026',
            'duration'    => __('10 Weeks', 'team-portfolio'),
            'outcome'     => __('+142% Inquiries', 'team-portfolio'),
            'role'        => __('Digital Flagship, Motion System', 'team-portfolio'),
            'team'        => ['Aarav Shrestha', 'Haruka Sato', 'Elena Novak'],
            'description' => __('An immersive architectural monograph uniting dramatic concrete photography, expressive display typography, and fluid FullPage choreography tailored for international commissions.', 'team-portfolio'),
            'image'       => team_portfolio_asset_image('project-1.jpg'),
            'alt'         => __('Kuro Pavilion minimalist concrete architecture reflecting over dark water', 'team-portfolio'),
            'url'         => $archive_url,
            'external'    => '',
        ],
        [
            'title'       => __('Monograph Press', 'team-portfolio'),
            'category'    => __('Brand & Editorial', 'team-portfolio'),
            'client'      => 'Monograph Editions',
            'year'        => '2025',
            'duration'    => __('8 Weeks', 'team-portfolio'),
            'outcome'     => __('3.4× Reading Time', 'team-portfolio'),
            'role'        => __('Identity, Print Direction, Web', 'team-portfolio'),
            'team'        => ['Haruka Sato', 'Maya Lindqvist', 'Aarav Shrestha'],
            'description' => __('A tactile editorial identity and digital reading room for an independent publisher specializing in architecture, contemporary craft, and long-form visual essays.', 'team-portfolio'),
            'image'       => team_portfolio_asset_image('about-main.jpg'),
            'alt'         => __('Editorial typography layout sheets and linen-bound portfolio books', 'team-portfolio'),
            'url'         => $archive_url,
            'external'    => '',
        ],
        [
            'title'       => __('Solis Material Lab', 'team-portfolio'),
            'category'    => __('Identity & Direction', 'team-portfolio'),
            'client'      => 'Maison Solis',
            'year'        => '2026',
            'duration'    => __('12 Weeks', 'team-portfolio'),
            'outcome'     => __('Sold Out in 4 Days', 'team-portfolio'),
            'role'        => __('Art Direction, Packaging, Launch', 'team-portfolio'),
            'team'        => ['Aarav Shrestha', 'Rohan Gurung', 'Maya Lindqvist'],
            'description' => __('Defining a material-first visual archive pairing raw travertine, brushed bronze, and custom sans packaging into an unmistakable luxury launch campaign.', 'team-portfolio'),
            'image'       => team_portfolio_asset_image('about-float.jpg'),
            'alt'         => __('Minimalist travertine stone, brushed bronze, and cotton paper study', 'team-portfolio'),
            'url'         => $archive_url,
            'external'    => '',
        ],
        [
            'title'       => __('Studio Atrium', 'team-portfolio'),
            'category'    => __('Digital Flagship', 'team-portfolio'),
            'client'      => 'Atrium Spaces',
            'year'        => '2025',
            'duration'    => __('9 Weeks', 'team-portfolio'),
            'outcome'     => __('99 Lighthouse Score', 'team-portfolio'),
            'role'        => __('UX Architecture, GSAP, WordPress', 'team-portfolio'),
            'team'        => ['Elena Novak', 'Rohan Gurung', 'Aarav Shrestha'],
            'description' => __('A high-contrast creative workspace platform blending spatial light photography, modular booking flows, and zero-jank interactive motion on a custom WordPress stack.', 'team-portfolio'),
            'image'       => team_portfolio_asset_image('hero.jpg'),
            'alt'         => __('Brutalist concrete studio interior bathed in diagonal sunlight', 'team-portfolio'),
            'url'         => $archive_url,
            'external'    => '',
        ],
        [
            'title'       => __('Nori Sound Collective', 'team-portfolio'),
            'category'    => __('Motion & Identity', 'team-portfolio'),
            'client'      => 'Nori Labs Tokyo',
            'year'        => '2026',
            'duration'    => __('6 Weeks', 'team-portfolio'),
            'outcome'     => __('2 Awards Shortlisted', 'team-portfolio'),
            'role'        => __('Visual System, 3D Film, Web', 'team-portfolio'),
            'team'        => ['Rohan Gurung', 'Haruka Sato', 'Elena Novak', 'Maya Lindqvist'],
            'description' => __('A bold kinetic identity and interactive listening room celebrating experimental electronic artists with bespoke audio-reactive typography and pink-accented posters.', 'team-portfolio'),
            'image'       => team_portfolio_asset_image('project-1.jpg'),
            'alt'         => __('Nori Sound Collective architectural twilight pavilion showcase', 'team-portfolio'),
            'url'         => $archive_url,
            'external'    => '',
        ],
    ];
}

/**
 * Load Team Members from CPT with clean defaults when none exist yet.
 *
 * @return array<int, array<string, mixed>>
 */
function team_portfolio_get_team_members(): array
{
    $query = new WP_Query(
        [
            'post_type'      => 'team_member',
            'post_status'    => 'publish',
            'posts_per_page' => 8,
            'orderby'        => ['menu_order' => 'ASC', 'date' => 'ASC'],
            'no_found_rows'  => true,
        ]
    );

    if ($query->have_posts()) {
        $items = [];
        while ($query->have_posts()) {
            $query->the_post();
            $post_id = get_the_ID();
            $socials = array_filter(
                [
                    'LI'  => (string) team_portfolio_get_meta('_tp_team_linkedin', $post_id, ''),
                    'IG'  => (string) team_portfolio_get_meta('_tp_team_instagram', $post_id, ''),
                    'X'   => (string) team_portfolio_get_meta('_tp_team_x', $post_id, ''),
                    'WEB' => (string) team_portfolio_get_meta('_tp_team_website', $post_id, ''),
                ]
            );

            $items[] = [
                'name'     => get_the_title(),
                'role'     => (string) team_portfolio_get_meta('_tp_team_role', $post_id, '') ?: __('Creative Partner', 'team-portfolio'),
                'location' => (string) team_portfolio_get_meta('_tp_team_location', $post_id, ''),
                'image'    => get_the_post_thumbnail_url($post_id, 'tp-team-portrait') ?: '',
                'socials'  => $socials,
            ];
        }
        wp_reset_postdata();
        return $items;
    }

    return [
        [
            'name'     => 'Aarav Shrestha',
            'role'     => __('Co-Founder & Creative Director', 'team-portfolio'),
            'location' => 'Kathmandu',
            'image'    => team_portfolio_asset_image('team-1.jpg'),
            'socials'  => ['LI' => 'https://linkedin.com', 'IG' => 'https://instagram.com', 'X' => 'https://x.com'],
        ],
        [
            'name'     => 'Haruka Sato',
            'role'     => __('Partner, Brand & Typography', 'team-portfolio'),
            'location' => 'Tokyo',
            'image'    => team_portfolio_asset_image('team-2.jpg'),
            'socials'  => ['LI' => 'https://linkedin.com', 'IG' => 'https://instagram.com', 'WEB' => 'https://example.com'],
        ],
        [
            'name'     => 'Elena Novak',
            'role'     => __('Lead Creative Technologist', 'team-portfolio'),
            'location' => 'Prague',
            'image'    => '',
            'socials'  => ['LI' => 'https://linkedin.com', 'X' => 'https://x.com', 'WEB' => 'https://example.com'],
        ],
        [
            'name'     => 'Rohan Gurung',
            'role'     => __('Motion & 3D Director', 'team-portfolio'),
            'location' => 'Kathmandu',
            'image'    => '',
            'socials'  => ['LI' => 'https://linkedin.com', 'IG' => 'https://instagram.com'],
        ],
        [
            'name'     => 'Maya Lindqvist',
            'role'     => __('Strategy & Editorial Producer', 'team-portfolio'),
            'location' => 'Copenhagen',
            'image'    => '',
            'socials'  => ['LI' => 'https://linkedin.com', 'IG' => 'https://instagram.com', 'X' => 'https://x.com'],
        ],
    ];
}
