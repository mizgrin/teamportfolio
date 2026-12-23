<?php
/**
 * Standard page template.
 *
 * @package TeamPortfolio
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="main-content" class="inner-main">
    <div class="container">
        <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('inner-article'); ?>>
                <header class="inner-hero">
                    <span class="eyebrow">
                        <span class="eyebrow__index">&mdash;</span>
                        <span class="eyebrow__line" aria-hidden="true"></span>
                        <span><?php echo esc_html(get_bloginfo('name') ?: 'Atelier Koma'); ?></span>
                    </span>
                    <h1 class="inner-hero__title"><?php the_title(); ?></h1>
                </header>

                <?php if (has_post_thumbnail()) : ?>
                    <figure class="inner-hero__media">
                        <?php the_post_thumbnail('tp-project-large'); ?>
                    </figure>
                <?php endif; ?>

                <div class="inner-content prose">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</main>

<?php get_footer(); ?>
