<?php
/**
 * Fallback main template file.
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
        <header class="inner-hero">
            <span class="eyebrow">
                <span class="eyebrow__index">&mdash;</span>
                <span class="eyebrow__line" aria-hidden="true"></span>
                <span><?php esc_html_e('Journal', 'team-portfolio'); ?></span>
            </span>
            <h1 class="inner-hero__title"><?php single_post_title(); ?></h1>
        </header>

        <?php if (have_posts()) : ?>
            <div class="archive-grid">
                <?php while (have_posts()) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
                        <?php if (has_post_thumbnail()) : ?>
                            <a class="post-card__media" href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('tp-project-large', ['loading' => 'lazy']); ?>
                            </a>
                        <?php endif; ?>
                        <div class="post-card__body">
                            <time class="post-card__date" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                <?php echo esc_html(get_the_date()); ?>
                            </time>
                            <h2 class="post-card__title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                            <p class="post-card__excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 22)); ?></p>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <?php the_posts_pagination(['mid_size' => 1]); ?>
        <?php else : ?>
            <p class="inner-empty"><?php esc_html_e('Nothing published yet. Check back soon.', 'team-portfolio'); ?></p>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
