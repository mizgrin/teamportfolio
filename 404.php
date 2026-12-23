<?php
/**
 * 404 Not Found template.
 *
 * @package TeamPortfolio
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="main-content" class="inner-main inner-main--centered">
    <div class="container not-found">
        <span class="eyebrow">
            <span class="eyebrow__index">404</span>
            <span class="eyebrow__line" aria-hidden="true"></span>
            <span><?php esc_html_e('Not Found', 'team-portfolio'); ?></span>
        </span>
        <h1 class="inner-hero__title"><?php esc_html_e('This page drifted off the grid.', 'team-portfolio'); ?></h1>
        <a class="btn btn--primary" href="<?php echo esc_url(home_url('/')); ?>">
            <span class="btn__label"><?php esc_html_e('Return Home', 'team-portfolio'); ?></span>
            <span class="btn__arrow" aria-hidden="true">&rarr;</span>
        </a>
    </div>
</main>

<?php get_footer(); ?>
