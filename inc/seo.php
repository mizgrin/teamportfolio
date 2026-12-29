<?php
/**
 * SEO, AEO (Answer Engine Optimization), GEO (Generative Engine Optimization),
 * Open Graph, Twitter/X Cards, JSON-LD Structured Data, Favicons & /llms.txt.
 *
 * Automatically yields meta/OG/schema tags to Yoast SEO, Rank Math, AIOSEO,
 * or SEOPress if one of those plugins is active so duplicate tags never occur.
 *
 * @package TeamPortfolio
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Detect whether a dedicated SEO plugin is active.
 */
function team_portfolio_has_seo_plugin(): bool
{
    return defined('WPSEO_VERSION')
        || defined('RANK_MATH_VERSION')
        || defined('AIOSEO_VERSION')
        || defined('SEOPRESS_VERSION');
}

/**
 * Resolve clean agency display name.
 */
function team_portfolio_seo_brand_name(): string
{
    $name = trim((string) get_bloginfo('name'));
    return ($name === '' || $name === 'team-portfolio') ? 'Zevya' : $name;
}

/**
 * Compute page-specific SEO title, description, canonical URL, and OG image.
 *
 * @return array{title: string, description: string, url: string, type: string, image: string, image_alt: string}
 */
function team_portfolio_get_seo_context(): array
{
    $brand    = team_portfolio_seo_brand_name();
    $home_url = home_url('/');

    $default_title = team_portfolio_get_option('tp_seo_title');
    if ($default_title === '') {
        $default_title = sprintf(
            '%s — Creative Agency, Brand Identity & Digital Portfolio',
            $brand
        );
    }

    $default_desc = team_portfolio_get_option('tp_seo_description');
    if ($default_desc === '') {
        $default_desc = 'Independent creative studio crafting bold brand identities, expressive typography, bespoke WordPress websites, and motion systems from Kathmandu & Tokyo for ambitious teams worldwide.';
    }

    $default_og = team_portfolio_get_option('tp_seo_og_image');
    if ($default_og === '') {
        $default_og = team_portfolio_asset_image('og-image.jpg') ?: team_portfolio_asset_image('hero.jpg');
    }

    $data = [
        'title'       => $default_title,
        'description' => $default_desc,
        'url'         => $home_url,
        'type'        => 'website',
        'image'       => $default_og,
        'image_alt'   => sprintf('%s — %s', $brand, __('Creative Agency & Digital Portfolio', 'team-portfolio')),
    ];

    if (is_front_page()) {
        return $data;
    }

    if (is_post_type_archive('project')) {
        $data['title']       = sprintf(__('Projects Archive — %s', 'team-portfolio'), $brand);
        $data['description'] = sprintf(__('Explore selected brand identity, web design, and motion case studies crafted by %s.', 'team-portfolio'), $brand);
        $data['url']         = get_post_type_archive_link('project') ?: $home_url;
        return $data;
    }

    if (is_singular()) {
        $post_id = (int) get_queried_object_id();
        $excerpt = has_excerpt($post_id) ? get_the_excerpt($post_id) : '';
        if ($excerpt === '') {
            $excerpt = wp_trim_words(wp_strip_all_tags((string) get_post_field('post_content', $post_id)), 28);
        }

        $thumb = get_the_post_thumbnail_url($post_id, 'large');
        $data['title']       = wp_get_document_title();
        $data['description'] = $excerpt !== '' ? wp_strip_all_tags($excerpt) : $default_desc;
        $data['url']         = get_permalink($post_id) ?: $home_url;
        $data['type']        = is_singular('post') ? 'article' : 'website';

        if ($thumb) {
            $data['image']     = $thumb;
            $data['image_alt'] = get_the_title($post_id);
        }

        return $data;
    }

    if (is_404()) {
        $data['title'] = sprintf(__('Page Not Found — %s', 'team-portfolio'), $brand);
        $data['url']   = '';
        return $data;
    }

    $data['title'] = wp_get_document_title();
    global $wp;
    if (isset($wp->request)) {
        $data['url'] = home_url('/' . ltrim($wp->request, '/') . '/');
    }

    return $data;
}

/**
 * Use an em-dash title separator for clean editorial SERP presentation.
 */
function team_portfolio_document_title_separator(): string
{
    return '—';
}
add_filter('document_title_separator', 'team_portfolio_document_title_separator');

/**
 * Refine homepage <title> using Customizer SEO title when no SEO plugin is active.
 *
 * @param array<string, string> $parts Document title parts.
 * @return array<string, string>
 */
function team_portfolio_document_title_parts(array $parts): array
{
    if (team_portfolio_has_seo_plugin()) {
        return $parts;
    }

    if (is_front_page()) {
        $custom = trim(team_portfolio_get_option('tp_seo_title'));
        if ($custom !== '') {
            return ['title' => $custom];
        }
        $parts['title']   = team_portfolio_seo_brand_name();
        $parts['tagline'] = __('Creative Agency, Brand Identity & Digital Portfolio', 'team-portfolio');
    }

    return $parts;
}
add_filter('document_title_parts', 'team_portfolio_document_title_parts');

/**
 * Output Favicons, Apple Touch Icon, and Web App Manifest.
 * Skips PNG/ICO override only if the user explicitly configured a WordPress Site Icon.
 */
function team_portfolio_output_favicons(): void
{
    $icons_uri = TEAM_PORTFOLIO_URI . '/assets/icons';
    $icons_dir = TEAM_PORTFOLIO_DIR . '/assets/icons';

    if (file_exists($icons_dir . '/site.webmanifest')) {
        echo '<link rel="manifest" href="' . esc_url($icons_uri . '/site.webmanifest') . '">' . "\n";
    }

    echo '<meta name="msapplication-TileColor" content="#121213">' . "\n";
    echo '<link rel="alternate" type="text/plain" href="' . esc_url(home_url('/llms.txt')) . '" title="LLMs Context">' . "\n";

    if (has_site_icon()) {
        return;
    }

    if (file_exists($icons_dir . '/favicon.svg')) {
        echo '<link rel="icon" type="image/svg+xml" href="' . esc_url($icons_uri . '/favicon.svg') . '">' . "\n";
    }
    if (file_exists($icons_dir . '/favicon.ico')) {
        echo '<link rel="icon" href="' . esc_url($icons_uri . '/favicon.ico') . '" sizes="32x32">' . "\n";
    }
    if (file_exists($icons_dir . '/favicon-32x32.png')) {
        echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url($icons_uri . '/favicon-32x32.png') . '">' . "\n";
    }
    if (file_exists($icons_dir . '/favicon-16x16.png')) {
        echo '<link rel="icon" type="image/png" sizes="16x16" href="' . esc_url($icons_uri . '/favicon-16x16.png') . '">' . "\n";
    }
    if (file_exists($icons_dir . '/apple-touch-icon.png')) {
        echo '<link rel="apple-touch-icon" sizes="180x180" href="' . esc_url($icons_uri . '/apple-touch-icon.png') . '">' . "\n";
    }
}
add_action('wp_head', 'team_portfolio_output_favicons', 2);

/**
 * Output SEO meta description, robots, canonical, Open Graph, and Twitter/X Cards.
 */
function team_portfolio_output_seo_meta(): void
{
    if (team_portfolio_has_seo_plugin() || team_portfolio_get_option('tp_seo_disable_meta') === '1') {
        return;
    }

    $ctx     = team_portfolio_get_seo_context();
    $brand   = team_portfolio_seo_brand_name();
    $locale  = str_replace('-', '_', get_bloginfo('language') ?: 'en_US');
    $twitter = trim(team_portfolio_get_option('tp_seo_twitter_handle'));

    // Standard SEO
    echo '<meta name="description" content="' . esc_attr($ctx['description']) . '">' . "\n";
    $is_sg = function_exists('team_portfolio_is_styleguide') && team_portfolio_is_styleguide();
    if (is_404() || $is_sg) {
        echo '<meta name="robots" content="noindex, ' . ($is_sg ? 'nofollow' : 'follow') . '">' . "\n";
    } else {
        echo '<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">' . "\n";
    }

    if ($ctx['url'] !== '' && ! is_singular()) {
        // WordPress core outputs rel="canonical" for singular posts automatically.
        echo '<link rel="canonical" href="' . esc_url($ctx['url']) . '">' . "\n";
    }

    // Open Graph
    echo '<meta property="og:type" content="' . esc_attr($ctx['type']) . '">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr($brand) . '">' . "\n";
    echo '<meta property="og:locale" content="' . esc_attr($locale) . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($ctx['title']) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($ctx['description']) . '">' . "\n";
    if ($ctx['url'] !== '') {
        echo '<meta property="og:url" content="' . esc_url($ctx['url']) . '">' . "\n";
    }
    if ($ctx['image'] !== '') {
        echo '<meta property="og:image" content="' . esc_url($ctx['image']) . '">' . "\n";
        echo '<meta property="og:image:secure_url" content="' . esc_url($ctx['image']) . '">' . "\n";
        if (str_contains($ctx['image'], '/assets/images/og-image.jpg')) {
            echo '<meta property="og:image:type" content="image/jpeg">' . "\n";
            echo '<meta property="og:image:width" content="1200">' . "\n";
            echo '<meta property="og:image:height" content="630">' . "\n";
        }
        echo '<meta property="og:image:alt" content="' . esc_attr($ctx['image_alt']) . '">' . "\n";
    }

    if (is_singular('post')) {
        $post_id = (int) get_queried_object_id();
        echo '<meta property="article:published_time" content="' . esc_attr((string) get_the_date('c', $post_id)) . '">' . "\n";
        echo '<meta property="article:modified_time" content="' . esc_attr((string) get_the_modified_date('c', $post_id)) . '">' . "\n";
    }

    // Twitter / X Cards
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($ctx['title']) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($ctx['description']) . '">' . "\n";
    if ($ctx['image'] !== '') {
        echo '<meta name="twitter:image" content="' . esc_url($ctx['image']) . '">' . "\n";
        echo '<meta name="twitter:image:alt" content="' . esc_attr($ctx['image_alt']) . '">' . "\n";
    }
    if ($twitter !== '') {
        echo '<meta name="twitter:site" content="' . esc_attr(str_starts_with($twitter, '@') ? $twitter : '@' . $twitter) . '">' . "\n";
    }
}
add_action('wp_head', 'team_portfolio_output_seo_meta', 4);

/**
 * Output structured JSON-LD @graph for SEO, AEO, and GEO.
 */
function team_portfolio_output_json_ld(): void
{
    $is_sg = function_exists('team_portfolio_is_styleguide') && team_portfolio_is_styleguide();
    if (team_portfolio_has_seo_plugin() || team_portfolio_get_option('tp_seo_disable_meta') === '1' || is_404() || $is_sg) {
        return;
    }

    $brand    = team_portfolio_seo_brand_name();
    $home_url = home_url('/');
    $ctx      = team_portfolio_get_seo_context();
    $email    = team_portfolio_get_option('tp_contact_email');
    $phone    = team_portfolio_get_option('tp_contact_phone');
    $location = team_portfolio_get_option('tp_contact_location');
    $logo_url = TEAM_PORTFOLIO_URI . '/assets/icons/android-chrome-512x512.png';

    $socials = array_values(
        array_filter(
            [
                team_portfolio_get_option('tp_social_instagram'),
                team_portfolio_get_option('tp_social_linkedin'),
                team_portfolio_get_option('tp_social_x'),
                team_portfolio_get_option('tp_social_behance'),
            ]
        )
    );

    $services = team_portfolio_get_services();
    $team     = team_portfolio_get_team_members();
    $projects = team_portfolio_get_featured_projects();

    $offer_items = [];
    $knows_about = [];
    foreach ($services as $service) {
        $knows_about[] = $service['title'];
        $offer_items[] = [
            '@type'       => 'Offer',
            'itemOffered' => [
                '@type'       => 'Service',
                'name'        => $service['title'],
                'description' => $service['description'],
            ],
        ];
    }

    $org_node = [
        '@type'       => ['Organization', 'ProfessionalService'],
        '@id'         => $home_url . '#organization',
        'name'        => $brand,
        'url'         => $home_url,
        'description' => team_portfolio_get_option('tp_seo_description') ?: $ctx['description'],
        'logo'        => [
            '@type' => 'ImageObject',
            'url'   => $logo_url,
        ],
        'image'       => $ctx['image'],
        'areaServed'  => 'Worldwide',
        'knowsAbout'  => $knows_about,
    ];

    if ($email !== '') {
        $org_node['email'] = $email;
    }
    if ($phone !== '') {
        $org_node['telephone'] = $phone;
    }
    if ($location !== '') {
        $org_node['location'] = [
            '@type' => 'Place',
            'name'  => $location,
        ];
    }
    if (! empty($socials)) {
        $org_node['sameAs'] = $socials;
    }
    if (! empty($offer_items)) {
        $org_node['hasOfferCatalog'] = [
            '@type'           => 'OfferCatalog',
            'name'            => __('Creative Agency Capabilities', 'team-portfolio'),
            'itemListElement' => $offer_items,
        ];
    }

    $graph = [
        $org_node,
        [
            '@type'      => 'WebSite',
            '@id'        => $home_url . '#website',
            'url'        => $home_url,
            'name'       => $brand,
            'inLanguage' => get_bloginfo('language') ?: 'en-US',
            'publisher'  => ['@id' => $home_url . '#organization'],
        ],
        [
            '@type'       => 'WebPage',
            '@id'         => ($ctx['url'] ?: $home_url) . '#webpage',
            'url'         => $ctx['url'] ?: $home_url,
            'name'        => $ctx['title'],
            'description' => $ctx['description'],
            'isPartOf'    => ['@id' => $home_url . '#website'],
            'about'       => ['@id' => $home_url . '#organization'],
            'primaryImageOfPage' => [
                '@type' => 'ImageObject',
                'url'   => $ctx['image'],
            ],
        ],
    ];

    // Homepage-specific rich entity graph for AEO & GEO.
    if (is_front_page()) {
        // Team Person nodes (grounds agency team entities for generative search).
        $member_refs = [];
        foreach ($team as $idx => $member) {
            $person_id     = $home_url . '#team-' . ($idx + 1);
            $member_refs[] = ['@id' => $person_id];
            $person_node   = [
                '@type'    => 'Person',
                '@id'      => $person_id,
                'name'     => (string) $member['name'],
                'jobTitle' => (string) $member['role'],
                'worksFor' => ['@id' => $home_url . '#organization'],
            ];
            if (! empty($member['location'])) {
                $person_node['homeLocation'] = [
                    '@type' => 'Place',
                    'name'  => (string) $member['location'],
                ];
            }
            if (! empty($member['socials']) && is_array($member['socials'])) {
                $person_node['sameAs'] = array_values($member['socials']);
            }
            $graph[] = $person_node;
        }
        if (! empty($member_refs)) {
            $graph[0]['employee'] = $member_refs;
        }

        // Featured Projects ItemList.
        $project_items = [];
        foreach ($projects as $idx => $project) {
            $creators = [];
            if (! empty($project['team']) && is_array($project['team'])) {
                foreach ($project['team'] as $member_name) {
                    $creators[] = ['@type' => 'Person', 'name' => (string) $member_name];
                }
            }
            $project_items[] = [
                '@type'    => 'ListItem',
                'position' => $idx + 1,
                'item'     => [
                    '@type'       => 'CreativeWork',
                    'name'        => (string) $project['title'],
                    'description' => (string) $project['description'],
                    'genre'       => (string) $project['category'],
                    'dateCreated' => (string) ($project['year'] ?? ''),
                    'url'         => (string) $project['url'],
                    'image'       => (string) ($project['image'] ?? ''),
                    'creator'     => $creators,
                ],
            ];
        }
        if (! empty($project_items)) {
            $graph[] = [
                '@type'           => 'ItemList',
                '@id'             => $home_url . '#featured-projects',
                'name'            => sprintf(__('%s Featured Projects', 'team-portfolio'), $brand),
                'numberOfItems'   => count($project_items),
                'itemListElement' => $project_items,
            ];
        }

        // AEO FAQPage derived dynamically from real studio data.
        $service_names = implode(', ', array_map(static fn (array $s): string => $s['title'], $services));
        $team_names    = implode(', ', array_map(static fn (array $m): string => (string) $m['name'], $team));

        $graph[] = [
            '@type'      => 'FAQPage',
            '@id'        => $home_url . '#faq',
            'mainEntity' => [
                [
                    '@type'          => 'Question',
                    'name'           => sprintf(__('What services does %s offer?', 'team-portfolio'), $brand),
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => sprintf(__('%s specializes in %s for ambitious brands, startups, and cultural institutions worldwide.', 'team-portfolio'), $brand, $service_names),
                    ],
                ],
                [
                    '@type'          => 'Question',
                    'name'           => sprintf(__('Who is on the %s team?', 'team-portfolio'), $brand),
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => sprintf(
                            count($team) === 1
                                ? __('%1$s includes %2$d core specialist: %3$s.', 'team-portfolio')
                                : __('The multidisciplinary collective includes %2$d core specialists: %3$s.', 'team-portfolio'),
                            $brand,
                            count($team),
                            $team_names
                        ),
                    ],
                ],
                [
                    '@type'          => 'Question',
                    'name'           => sprintf(__('Where is %s located and do you work remotely?', 'team-portfolio'), $brand),
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => sprintf(__('%s operates from %s and collaborates remotely with clients worldwide.', 'team-portfolio'), $brand, $location !== '' ? $location : 'global hubs'),
                    ],
                ],
                [
                    '@type'          => 'Question',
                    'name'           => sprintf(__('How can I start a project with %s?', 'team-portfolio'), $brand),
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => sprintf(__('Send a project brief to %s with your goals, timeline, and scope to schedule an introductory call.', 'team-portfolio'), $email !== '' ? $email : 'our studio email'),
                    ],
                ],
            ],
        ];
    }

    // Single project CreativeWork schema + BreadcrumbList.
    if (is_singular('project')) {
        $post_id    = (int) get_queried_object_id();
        $team_names = team_portfolio_get_project_team_names($post_id);
        $creators   = array_map(static fn (string $n): array => ['@type' => 'Person', 'name' => $n], $team_names);
        $client     = (string) team_portfolio_get_meta('_tp_project_client', $post_id, '');
        $scope      = (string) team_portfolio_get_meta('_tp_project_role', $post_id, '');
        $terms      = get_the_terms($post_id, 'project_category');
        $genre      = ($terms && ! is_wp_error($terms)) ? $terms[0]->name : '';

        $work_node = [
            '@type'       => 'CreativeWork',
            '@id'         => $ctx['url'] . '#project',
            'name'        => get_the_title($post_id),
            'description' => $ctx['description'],
            'url'         => $ctx['url'],
            'image'       => $ctx['image'],
            'dateCreated' => (string) team_portfolio_get_meta('_tp_project_year', $post_id, ''),
            'dateModified'=> (string) get_the_modified_date('c', $post_id),
            'creator'     => ! empty($creators) ? $creators : [['@id' => $home_url . '#organization']],
            'publisher'   => ['@id' => $home_url . '#organization'],
        ];
        if ($genre !== '') {
            $work_node['genre'] = $genre;
        }
        if ($scope !== '') {
            $work_node['keywords'] = $scope;
        }
        if ($client !== '') {
            $work_node['sponsor'] = [
                '@type' => 'Organization',
                'name'  => $client,
            ];
        }
        $graph[] = $work_node;

        $graph[] = [
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => __('Home', 'team-portfolio'), 'item' => $home_url],
                ['@type' => 'ListItem', 'position' => 2, 'name' => __('Projects', 'team-portfolio'), 'item' => get_post_type_archive_link('project') ?: $home_url],
                ['@type' => 'ListItem', 'position' => 3, 'name' => get_the_title($post_id), 'item' => $ctx['url']],
            ],
        ];
    }

    $payload = [
        '@context' => 'https://schema.org',
        '@graph'   => $graph,
    ];

    echo '<script type="application/ld+json">' . wp_json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}
add_action('wp_head', 'team_portfolio_output_json_ld', 6);

/**
 * Dynamic /llms.txt endpoint for GEO (Generative Engine Optimization).
 */
function team_portfolio_register_llms_route(): void
{
    add_rewrite_rule('^llms\.txt$', 'index.php?tp_llms=1', 'top');
}
add_action('init', 'team_portfolio_register_llms_route');

function team_portfolio_llms_query_var(array $vars): array
{
    $vars[] = 'tp_llms';
    return $vars;
}
add_filter('query_vars', 'team_portfolio_llms_query_var');

function team_portfolio_serve_llms_txt(): void
{
    $req_path = isset($_SERVER['REQUEST_URI']) ? (string) parse_url((string) $_SERVER['REQUEST_URI'], PHP_URL_PATH) : '';
    $is_llms  = (string) get_query_var('tp_llms') === '1' || rtrim($req_path, '/') === '/llms.txt';

    if (! $is_llms) {
        return;
    }

    $brand    = team_portfolio_seo_brand_name();
    $desc     = team_portfolio_get_option('tp_seo_description') ?: 'Independent creative studio crafting brand identities, expressive typography, digital flagships, and motion systems.';
    $email    = team_portfolio_get_option('tp_contact_email');
    $location = team_portfolio_get_option('tp_contact_location');
    $services = team_portfolio_get_services();
    $team     = team_portfolio_get_team_members();
    $projects = team_portfolio_get_featured_projects();

    header('Content-Type: text/plain; charset=utf-8');
    header('X-Robots-Tag: noindex, follow');

    echo "# {$brand}\n\n";
    echo "> {$desc}\n\n";
    echo "- Website: " . home_url('/') . "\n";
    if ($location !== '') {
        echo "- Studios: {$location}\n";
    }
    if ($email !== '') {
        echo "- Contact: {$email}\n";
    }
    echo "\n## Capabilities\n\n";
    foreach ($services as $service) {
        echo "- **{$service['title']}**: {$service['description']}\n";
    }

    echo "\n## Featured Projects\n\n";
    foreach ($projects as $project) {
        $team_str = ! empty($project['team']) && is_array($project['team']) ? implode(', ', $project['team']) : '';
        $outcome  = ! empty($project['outcome']) ? " — Outcome: {$project['outcome']}" : '';
        $team_tag = $team_str !== '' ? " — Team: {$team_str}" : '';
        echo "- **{$project['title']}** ({$project['category']}, {$project['year']}): {$project['description']}{$outcome}{$team_tag}\n";
    }

    echo "\n## Team\n\n";
    foreach ($team as $member) {
        $loc = ! empty($member['location']) ? " ({$member['location']})" : '';
        echo "- **{$member['name']}** — {$member['role']}{$loc}\n";
    }

    exit;
}
add_action('template_redirect', 'team_portfolio_serve_llms_txt');

/**
 * Append Sitemap and LLMs.txt references to virtual robots.txt when no SEO plugin manages it.
 */
function team_portfolio_robots_txt(string $output, bool $public): string
{
    if (! $public || team_portfolio_has_seo_plugin()) {
        return $output;
    }

    $additions = '';
    if (! str_contains($output, 'Sitemap:')) {
        $additions .= 'Sitemap: ' . esc_url(home_url('/wp-sitemap.xml')) . "\n";
    }
    if (! str_contains($output, 'llms.txt')) {
        $additions .= '# AI / LLM Discovery' . "\n";
        $additions .= 'Allow: /llms.txt' . "\n";
        $additions .= '# Context: ' . esc_url(home_url('/llms.txt')) . "\n";
    }

    return rtrim($output) . "\n\n" . $additions;
}
add_filter('robots_txt', 'team_portfolio_robots_txt', 10, 2);
