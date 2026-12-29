<?php
/**
 * Customizer settings for all editable homepage sections, contact info, and social links.
 *
 * Every visual text, metric, image, and link on the homepage can be edited from
 * Appearance -> Customize without installing paid plugins.
 *
 * @package TeamPortfolio
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Centralized defaults so templates never scatter magic strings.
 *
 * @return array<string, mixed>
 */
function team_portfolio_defaults(): array
{
    return [
        // Brand / Header
        'tp_brand_tagline'        => __('Independent Creative Studio', 'team-portfolio'),

        // Hero
        'tp_hero_eyebrow'         => __('Digital Direction · Identity · Motion', 'team-portfolio'),
        'tp_hero_title_line_1'    => __('Crafting bold', 'team-portfolio'),
        'tp_hero_title_italic'    => __('editorial', 'team-portfolio'),
        'tp_hero_title_line_2'    => __('digital worlds', 'team-portfolio'),
        'tp_hero_subtitle'        => __('A multidisciplinary collective shaping iconic brands, tactile web experiences, and expressive motion systems for ambitious companies worldwide.', 'team-portfolio'),
        'tp_hero_cta_label'       => __('View Selected Work', 'team-portfolio'),
        'tp_hero_cta_target'      => '#projects',
        'tp_hero_image'           => '',
        'tp_hero_meta_location'   => __('Kathmandu · Kyoto · Remote', 'team-portfolio'),
        'tp_hero_meta_year'       => __('Est. 2019 — Available Q1', 'team-portfolio'),

        // About
        'tp_about_eyebrow'        => __('About the Studio', 'team-portfolio'),
        'tp_about_heading'        => __('Strategy meets visual restraint.', 'team-portfolio'),
        'tp_about_body_1'         => __('We partner with founders, architects, and cultural institutions to distill complex stories into clear, unmistakable visual systems.', 'team-portfolio'),
        'tp_about_body_2'         => __('Every engagement blends editorial typography, bespoke art direction, and precision front-end engineering so your digital presence endures long after trends fade.', 'team-portfolio'),
        'tp_about_stat_1_value'   => '48+',
        'tp_about_stat_1_label'   => __('Launches Delivered', 'team-portfolio'),
        'tp_about_stat_2_value'   => '14',
        'tp_about_stat_2_label'   => __('Design Recognitions', 'team-portfolio'),
        'tp_about_stat_3_value'   => '07',
        'tp_about_stat_3_label'   => __('Years in Practice', 'team-portfolio'),
        'tp_about_image_main'     => '',
        'tp_about_image_float'    => '',

        // Services
        'tp_services_eyebrow'     => __('Capabilities', 'team-portfolio'),
        'tp_services_heading'     => __('Focused disciplines built to move together.', 'team-portfolio'),

        // Projects
        'tp_projects_eyebrow'     => __('Selected Works', 'team-portfolio'),
        'tp_projects_heading'     => __('Featured Projects', 'team-portfolio'),

        // Team
        'tp_team_eyebrow'         => __('The Collective', 'team-portfolio'),
        'tp_team_heading'         => __('Small team. Sharp craft.', 'team-portfolio'),
        'tp_team_intro'           => __('Designers, technologists, and storytellers working side by side with zero agency layers.', 'team-portfolio'),

        // Contact
        'tp_contact_eyebrow'      => __('Start a Conversation', 'team-portfolio'),
        'tp_contact_heading'      => __('Let’s build something unforgettable.', 'team-portfolio'),
        'tp_contact_cta_label'    => __('Send a Brief', 'team-portfolio'),
        'tp_contact_email'        => 'hello@zevya.studio',
        'tp_contact_phone'        => '+81 3 5550 1842',
        'tp_contact_location'     => __('Shibuya, Tokyo & Patan, Kathmandu', 'team-portfolio'),
        'tp_social_instagram'     => 'https://instagram.com',
        'tp_social_linkedin'      => 'https://linkedin.com',
        'tp_social_x'             => 'https://x.com',
        'tp_social_behance'       => 'https://behance.net',
        'tp_footer_note'          => __('All rights reserved.', 'team-portfolio'),

        // SEO, Social & AI Discovery
        'tp_seo_title'            => __('Zevya — Creative Agency, Brand Identity & Digital Portfolio', 'team-portfolio'),
        'tp_seo_description'      => __('Independent creative studio crafting bold brand identities, expressive typography, bespoke WordPress websites, and motion systems from Kathmandu & Tokyo for ambitious teams worldwide.', 'team-portfolio'),
        'tp_seo_og_image'         => '',
        'tp_seo_twitter_handle'   => '@zevya',
        'tp_seo_disable_meta'     => '0',
    ];
}

/**
 * Helper to fetch a homepage / global site setting.
 *
 * Priority:
 *   1. ACF field on the Page named "Homepage" (or Static Front Page)
 *   2. WordPress Customizer theme_mod fallback
 *   3. Centralized default value
 */
function team_portfolio_get_option(string $key): string
{
    if (function_exists('get_field') && function_exists('team_portfolio_get_homepage_id')) {
        $homepage_id = team_portfolio_get_homepage_id();
        if ($homepage_id > 0) {
            $acf_val = get_field($key, $homepage_id);
            if ($acf_val !== null && $acf_val !== '' && $acf_val !== []) {
                $normalized = function_exists('team_portfolio_normalize_acf_string')
                    ? team_portfolio_normalize_acf_string($acf_val)
                    : (is_string($acf_val) ? $acf_val : '');
                if ($normalized !== '') {
                    return $normalized;
                }
            }
        }
    }

    $defaults = team_portfolio_defaults();
    $default  = $defaults[$key] ?? '';
    $value    = get_theme_mod($key, $default);
    return is_string($value) ? $value : '';
}

function team_portfolio_customize_register(WP_Customize_Manager $wp_customize): void
{
    $defaults = team_portfolio_defaults();

    $wp_customize->add_panel(
        'tp_homepage_panel',
        [
            'title'       => __('Portfolio Homepage', 'team-portfolio'),
            'description' => __('Customize all copy, imagery, contact info, and social links across the homepage sections.', 'team-portfolio'),
            'priority'    => 30,
        ]
    );

    $sections = [
        'tp_hero_section' => [
            'title'  => __('01 — Hero', 'team-portfolio'),
            'fields' => [
                'tp_hero_eyebrow'       => ['label' => __('Eyebrow Text', 'team-portfolio'), 'type' => 'text'],
                'tp_hero_title_line_1'  => ['label' => __('Headline Line 1', 'team-portfolio'), 'type' => 'text'],
                'tp_hero_title_italic'  => ['label' => __('Headline Italic Accent', 'team-portfolio'), 'type' => 'text'],
                'tp_hero_title_line_2'  => ['label' => __('Headline Line 2', 'team-portfolio'), 'type' => 'text'],
                'tp_hero_subtitle'      => ['label' => __('Supporting Copy', 'team-portfolio'), 'type' => 'textarea'],
                'tp_hero_cta_label'     => ['label' => __('CTA Button Label', 'team-portfolio'), 'type' => 'text'],
                'tp_hero_cta_target'    => ['label' => __('CTA Link / Anchor', 'team-portfolio'), 'type' => 'text'],
                'tp_hero_meta_location' => ['label' => __('Location Tag', 'team-portfolio'), 'type' => 'text'],
                'tp_hero_meta_year'     => ['label' => __('Availability / Year Tag', 'team-portfolio'), 'type' => 'text'],
                'tp_hero_image'         => ['label' => __('Hero Composition Image', 'team-portfolio'), 'type' => 'image'],
            ],
        ],
        'tp_about_section' => [
            'title'  => __('02 — About', 'team-portfolio'),
            'fields' => [
                'tp_about_eyebrow'      => ['label' => __('Eyebrow Text', 'team-portfolio'), 'type' => 'text'],
                'tp_about_heading'      => ['label' => __('Heading', 'team-portfolio'), 'type' => 'text'],
                'tp_about_body_1'       => ['label' => __('Primary Paragraph', 'team-portfolio'), 'type' => 'textarea'],
                'tp_about_body_2'       => ['label' => __('Secondary Paragraph', 'team-portfolio'), 'type' => 'textarea'],
                'tp_about_stat_1_value' => ['label' => __('Metric 1 Value', 'team-portfolio'), 'type' => 'text'],
                'tp_about_stat_1_label' => ['label' => __('Metric 1 Label', 'team-portfolio'), 'type' => 'text'],
                'tp_about_stat_2_value' => ['label' => __('Metric 2 Value', 'team-portfolio'), 'type' => 'text'],
                'tp_about_stat_2_label' => ['label' => __('Metric 2 Label', 'team-portfolio'), 'type' => 'text'],
                'tp_about_stat_3_value' => ['label' => __('Metric 3 Value', 'team-portfolio'), 'type' => 'text'],
                'tp_about_stat_3_label' => ['label' => __('Metric 3 Label', 'team-portfolio'), 'type' => 'text'],
                'tp_about_image_main'   => ['label' => __('Main Editorial Image', 'team-portfolio'), 'type' => 'image'],
                'tp_about_image_float'  => ['label' => __('Floating Accent Image', 'team-portfolio'), 'type' => 'image'],
            ],
        ],
        'tp_services_section' => [
            'title'  => __('03 — Services', 'team-portfolio'),
            'fields' => [
                'tp_services_eyebrow' => ['label' => __('Eyebrow Text', 'team-portfolio'), 'type' => 'text'],
                'tp_services_heading' => ['label' => __('Section Heading', 'team-portfolio'), 'type' => 'text'],
            ],
        ],
        'tp_projects_section' => [
            'title'  => __('04 — Featured Projects', 'team-portfolio'),
            'fields' => [
                'tp_projects_eyebrow' => ['label' => __('Eyebrow Text', 'team-portfolio'), 'type' => 'text'],
                'tp_projects_heading' => ['label' => __('Section Heading', 'team-portfolio'), 'type' => 'text'],
            ],
        ],
        'tp_team_section' => [
            'title'  => __('05 — Team', 'team-portfolio'),
            'fields' => [
                'tp_team_eyebrow' => ['label' => __('Eyebrow Text', 'team-portfolio'), 'type' => 'text'],
                'tp_team_heading' => ['label' => __('Section Heading', 'team-portfolio'), 'type' => 'text'],
                'tp_team_intro'   => ['label' => __('Intro Copy', 'team-portfolio'), 'type' => 'textarea'],
            ],
        ],
        'tp_contact_section' => [
            'title'  => __('06 — Contact & Social', 'team-portfolio'),
            'fields' => [
                'tp_contact_eyebrow'   => ['label' => __('Eyebrow Text', 'team-portfolio'), 'type' => 'text'],
                'tp_contact_heading'   => ['label' => __('Closing Statement', 'team-portfolio'), 'type' => 'text'],
                'tp_contact_cta_label' => ['label' => __('CTA Button Label', 'team-portfolio'), 'type' => 'text'],
                'tp_contact_email'     => ['label' => __('Email Address', 'team-portfolio'), 'type' => 'email'],
                'tp_contact_phone'     => ['label' => __('Phone Number', 'team-portfolio'), 'type' => 'text'],
                'tp_contact_location'  => ['label' => __('Studio Locations', 'team-portfolio'), 'type' => 'text'],
                'tp_social_instagram'  => ['label' => __('Instagram URL', 'team-portfolio'), 'type' => 'url'],
                'tp_social_linkedin'   => ['label' => __('LinkedIn URL', 'team-portfolio'), 'type' => 'url'],
                'tp_social_x'          => ['label' => __('X / Twitter URL', 'team-portfolio'), 'type' => 'url'],
                'tp_social_behance'    => ['label' => __('Behance / Dribbble URL', 'team-portfolio'), 'type' => 'url'],
                'tp_footer_note'       => ['label' => __('Footer Note', 'team-portfolio'), 'type' => 'text'],
            ],
        ],
        'tp_seo_section' => [
            'title'  => __('SEO, Social & AI Discovery', 'team-portfolio'),
            'fields' => [
                'tp_seo_title'          => ['label' => __('Homepage SEO Title', 'team-portfolio'), 'type' => 'text'],
                'tp_seo_description'    => ['label' => __('Homepage Meta Description', 'team-portfolio'), 'type' => 'textarea'],
                'tp_seo_og_image'       => ['label' => __('Default OG / Social Share Image (1200×630)', 'team-portfolio'), 'type' => 'image'],
                'tp_seo_twitter_handle' => ['label' => __('X / Twitter Handle', 'team-portfolio'), 'type' => 'text'],
                'tp_seo_disable_meta'   => ['label' => __('Disable built-in SEO & schema tags', 'team-portfolio'), 'type' => 'checkbox'],
            ],
        ],
    ];

    foreach ($sections as $section_id => $section_config) {
        $wp_customize->add_section(
            $section_id,
            [
                'title' => $section_config['title'],
                'panel' => 'tp_homepage_panel',
            ]
        );

        foreach ($section_config['fields'] as $key => $field) {
            $sanitize = match ($field['type']) {
                'email'    => 'sanitize_email',
                'url'      => 'esc_url_raw',
                'image'    => 'esc_url_raw',
                'textarea' => 'sanitize_textarea_field',
                'checkbox' => static fn ($val): string => $val ? '1' : '0',
                default    => 'sanitize_text_field',
            };

            $wp_customize->add_setting(
                $key,
                [
                    'default'           => $defaults[$key] ?? '',
                    'sanitize_callback' => $sanitize,
                ]
            );

            if ($field['type'] === 'image') {
                $wp_customize->add_control(
                    new WP_Customize_Image_Control(
                        $wp_customize,
                        $key,
                        [
                            'label'   => $field['label'],
                            'section' => $section_id,
                        ]
                    )
                );
            } else {
                $wp_customize->add_control(
                    $key,
                    [
                        'label'   => $field['label'],
                        'section' => $section_id,
                        'type'    => $field['type'],
                    ]
                );
            }
        }
    }
}
add_action('customize_register', 'team_portfolio_customize_register');
