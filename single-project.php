<?php
/**
 * Single Project case study template.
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
            <?php
            $post_id = get_the_ID();
            $terms   = get_the_terms($post_id, 'project_category');
            $cat     = ($terms && ! is_wp_error($terms)) ? $terms[0]->name : __('Case Study', 'team-portfolio');
            $client     = (string) team_portfolio_get_meta('_tp_project_client', $post_id, '');
            $year       = (string) team_portfolio_get_meta('_tp_project_year', $post_id, '');
            $duration   = (string) team_portfolio_get_meta('_tp_project_duration', $post_id, '');
            $outcome    = (string) team_portfolio_get_meta('_tp_project_outcome', $post_id, '');
            $role       = (string) team_portfolio_get_meta('_tp_project_role', $post_id, '');
            $team_names = team_portfolio_get_project_team_names($post_id);
            $url        = (string) team_portfolio_get_meta('_tp_project_url', $post_id, '');
            ?>
            <article id="project-<?php the_ID(); ?>" <?php post_class('case-study'); ?>>
                <header class="inner-hero">
                    <span class="eyebrow">
                        <span class="eyebrow__index"><?php echo esc_html($year !== '' ? $year : '04'); ?></span>
                        <span class="eyebrow__line" aria-hidden="true"></span>
                        <span><?php echo esc_html($cat); ?></span>
                    </span>
                    <h1 class="inner-hero__title"><?php the_title(); ?></h1>
                    <?php if (has_excerpt()) : ?>
                        <p class="inner-hero__lead"><?php echo esc_html(get_the_excerpt()); ?></p>
                    <?php endif; ?>
                </header>

                <dl class="case-study__meta">
                    <?php if ($client !== '') : ?>
                        <div>
                            <dt><?php esc_html_e('Client', 'team-portfolio'); ?></dt>
                            <dd><?php echo esc_html($client); ?></dd>
                        </div>
                    <?php endif; ?>
                    <?php if ($year !== '') : ?>
                        <div>
                            <dt><?php esc_html_e('Year', 'team-portfolio'); ?></dt>
                            <dd><?php echo esc_html($year); ?></dd>
                        </div>
                    <?php endif; ?>
                    <?php if ($duration !== '') : ?>
                        <div>
                            <dt><?php esc_html_e('Timeline', 'team-portfolio'); ?></dt>
                            <dd><?php echo esc_html($duration); ?></dd>
                        </div>
                    <?php endif; ?>
                    <?php if ($outcome !== '') : ?>
                        <div>
                            <dt><?php esc_html_e('Outcome', 'team-portfolio'); ?></dt>
                            <dd><?php echo esc_html($outcome); ?></dd>
                        </div>
                    <?php endif; ?>
                    <?php if ($role !== '') : ?>
                        <div>
                            <dt><?php esc_html_e('Scope', 'team-portfolio'); ?></dt>
                            <dd><?php echo esc_html($role); ?></dd>
                        </div>
                    <?php endif; ?>
                    <?php if (! empty($team_names)) : ?>
                        <div>
                            <dt><?php esc_html_e('Team', 'team-portfolio'); ?></dt>
                            <dd><?php echo esc_html(implode(', ', $team_names)); ?></dd>
                        </div>
                    <?php endif; ?>
                    <?php if ($url !== '') : ?>
                        <div>
                            <dt><?php esc_html_e('Live Site', 'team-portfolio'); ?></dt>
                            <dd>
                                <a class="link-arrow" href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer">
                                    <span><?php esc_html_e('Visit Project', 'team-portfolio'); ?></span>
                                    <span class="link-arrow__icon" aria-hidden="true">&nearr;</span>
                                </a>
                            </dd>
                        </div>
                    <?php endif; ?>
                </dl>

                <?php if (has_post_thumbnail()) : ?>
                    <figure class="case-study__hero-media" data-scroll-reveal>
                        <?php the_post_thumbnail('tp-hero'); ?>
                    </figure>
                <?php endif; ?>

                <div class="inner-content prose">
                    <?php the_content(); ?>
                </div>

                <nav class="case-study__nav" aria-label="<?php esc_attr_e('Project navigation', 'team-portfolio'); ?>">
                    <a class="link-arrow" href="<?php echo esc_url(get_post_type_archive_link('project') ?: home_url('/#projects')); ?>">
                        <span class="link-arrow__icon" aria-hidden="true">&larr;</span>
                        <span><?php esc_html_e('All Projects', 'team-portfolio'); ?></span>
                    </a>
                    <?php
                    $next = get_next_post();
                    if ($next instanceof WP_Post) :
                    ?>
                        <a class="link-arrow" href="<?php echo esc_url(get_permalink($next)); ?>">
                            <span><?php echo esc_html(get_the_title($next)); ?></span>
                            <span class="link-arrow__icon" aria-hidden="true">&rarr;</span>
                        </a>
                    <?php endif; ?>
                </nav>
            </article>
        <?php endwhile; ?>
    </div>
</main>

<?php get_footer(); ?>
