<?php
/**
 * Template Name: Styleguide
 * Description: Live developer styleguide and design system reference (/styleguide).
 *
 * @package TeamPortfolio
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

get_header();
get_template_part('template-parts/styleguide/content');
get_footer();
