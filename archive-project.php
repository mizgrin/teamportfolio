<?php
/**
 * Projects archive template.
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
                <span class="eyebrow__index">04</span>
                <span class="eyebrow__line" aria-hidden="true"></span>
                <span><?php esc_html_e('Selected Works', 'team-portfolio'); ?></span>
            </span>
            <h1 class="inner-hero__title"><?php esc_html_e('Projects Archive', 'team-portfolio'); ?></h1>
        </header>

        <?php if (have_posts()) : ?>
            <div class="archive-grid">
                <?php while (have_posts()) : the_post(); ?>
                    <?php
                    $terms = get_the_terms(get_the_ID(), 'project_category');
                    $cat   = ($terms && ! is_wp_error($terms)) ? $terms[0]->name : __('Case Study', 'team-portfolio');
                    $year  = (string) get_post_meta(get_the_ID(), '_tp_project_year', true);
                    ?>
                    <article id="project-<?php the_ID(); ?>" <?php post_class('post-card'); ?> data-scroll-reveal>
                        <?php if (has_post_thumbnail()) : ?>
                            <a class="post-card__media" href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('tp-project-large', ['loading' => 'lazy']); ?>
                            </a>
                        <?php endif; ?>
                        <div class="post-card__body">
                            <div class="post-card__meta">
                                <span><?php echo esc_html($cat); ?></span>
                                <?php if ($year !== '') : ?>
                                    <span><?php echo esc_html($year); ?></span>
                                <?php endif; ?>
                            </div>
                            <h2 class="post-card__title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                            <p class="post-card__excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 20)); ?></p>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <?php the_posts_pagination(['mid_size' => 1]); ?>
        <?php else : ?>
            <p class="inner-empty"><?php esc_html_e('No projects published yet. Add your first project in wp-admin → Projects.', 'team-portfolio'); ?></p>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
