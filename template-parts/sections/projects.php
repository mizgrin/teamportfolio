<?php
/**
 * Section 04 — Featured Projects (Multi-project Swiper showcase with team credits & details).
 *
 * @package TeamPortfolio
 *
 * @var array{slug: string, index: string, theme: string} $args
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

$eyebrow  = team_portfolio_get_option('tp_projects_eyebrow');
$heading  = team_portfolio_get_option('tp_projects_heading');
$projects = team_portfolio_get_featured_projects();
$total    = count($projects);
?>
<section
    class="section section--projects"
    data-anchor="projects"
    data-theme="<?php echo esc_attr($args['theme'] ?? 'dark'); ?>"
    data-section-index="3"
    aria-labelledby="projects-heading"
>
    <div class="container projects__inner">
        <header class="projects__header">
            <div class="projects__heading-wrap">
                <span class="eyebrow eyebrow--light" data-projects-reveal>
                    <span class="eyebrow__index">04</span>
                    <span class="eyebrow__line" aria-hidden="true"></span>
                    <span><?php echo esc_html($eyebrow); ?></span>
                </span>
                <h2 id="projects-heading" class="section-heading section-heading--light projects__heading" data-projects-reveal>
                    <?php echo esc_html($heading); ?>
                </h2>
            </div>

            <div class="projects__controls" data-projects-reveal>
                <div class="projects__counter" aria-live="polite">
                    <span data-project-current>01</span>
                    <span aria-hidden="true">/</span>
                    <span><?php echo esc_html(str_pad((string) $total, 2, '0', STR_PAD_LEFT)); ?></span>
                </div>
                <div class="projects__arrows">
                    <button
                        type="button"
                        class="circle-btn"
                        data-projects-prev
                        aria-label="<?php esc_attr_e('Previous project', 'team-portfolio'); ?>"
                    >
                        <span aria-hidden="true">&larr;</span>
                    </button>
                    <button
                        type="button"
                        class="circle-btn"
                        data-projects-next
                        aria-label="<?php esc_attr_e('Next project', 'team-portfolio'); ?>"
                    >
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </div>
            </div>
        </header>

        <div class="swiper projects__slider" data-projects-swiper>
            <div class="swiper-wrapper">
                <?php foreach ($projects as $index => $project) : ?>
                    <article class="swiper-slide project-slide">
                        <div class="project-slide__media">
                            <a href="<?php echo esc_url((string) $project['url']); ?>" class="project-slide__image-link">
                                <figure class="project-slide__figure" data-project-mask>
                                    <?php if (! empty($project['image'])) : ?>
                                        <img
                                            src="<?php echo esc_url((string) $project['image']); ?>"
                                            alt="<?php echo esc_attr((string) $project['alt']); ?>"
                                            loading="lazy"
                                            decoding="async"
                                            class="project-slide__img"
                                        >
                                    <?php endif; ?>
                                </figure>
                            </a>
                        </div>

                        <div class="project-slide__info">
                            <?php if (! empty($project['year'])) : ?>
                                <span class="project-slide__ghost-year" aria-hidden="true"><?php echo esc_html((string) $project['year']); ?></span>
                            <?php endif; ?>

                            <div class="project-slide__meta">
                                <span class="project-slide__cat"><?php echo esc_html((string) $project['category']); ?></span>
                                <?php if (! empty($project['year'])) : ?>
                                    <span class="project-slide__year"><?php echo esc_html((string) $project['year']); ?></span>
                                <?php endif; ?>
                            </div>

                            <h3 class="project-slide__title">
                                <a href="<?php echo esc_url((string) $project['url']); ?>">
                                    <?php echo esc_html((string) $project['title']); ?>
                                </a>
                            </h3>

                            <p class="project-slide__desc"><?php echo esc_html((string) $project['description']); ?></p>

                            <dl class="project-slide__details">
                                <?php if (! empty($project['client'])) : ?>
                                    <div>
                                        <dt><?php esc_html_e('Client', 'team-portfolio'); ?></dt>
                                        <dd><?php echo esc_html((string) $project['client']); ?></dd>
                                    </div>
                                <?php endif; ?>

                                <?php if (! empty($project['duration'])) : ?>
                                    <div>
                                        <dt><?php esc_html_e('Timeline', 'team-portfolio'); ?></dt>
                                        <dd><?php echo esc_html((string) $project['duration']); ?></dd>
                                    </div>
                                <?php endif; ?>

                                <?php if (! empty($project['outcome'])) : ?>
                                    <div>
                                        <dt><?php esc_html_e('Outcome', 'team-portfolio'); ?></dt>
                                        <dd class="is-highlight"><?php echo esc_html((string) $project['outcome']); ?></dd>
                                    </div>
                                <?php endif; ?>

                                <?php if (! empty($project['role'])) : ?>
                                    <div>
                                        <dt><?php esc_html_e('Scope', 'team-portfolio'); ?></dt>
                                        <dd><?php echo esc_html((string) $project['role']); ?></dd>
                                    </div>
                                <?php endif; ?>
                            </dl>

                            <?php if (! empty($project['team']) && is_array($project['team'])) : ?>
                                <div class="project-slide__team">
                                    <span class="project-slide__team-label"><?php esc_html_e('Project Team', 'team-portfolio'); ?></span>
                                    <ul class="project-slide__team-list" aria-label="<?php esc_attr_e('Team members on this project', 'team-portfolio'); ?>">
                                        <?php foreach ($project['team'] as $member_name) : ?>
                                            <li><?php echo esc_html((string) $member_name); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <a class="link-arrow link-arrow--light" href="<?php echo esc_url((string) $project['url']); ?>">
                                <span><?php esc_html_e('View Case Study', 'team-portfolio'); ?></span>
                                <span class="link-arrow__icon" aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if ($total > 1) : ?>
            <div class="projects__tabs" role="tablist" aria-label="<?php esc_attr_e('Select featured project', 'team-portfolio'); ?>" data-projects-reveal>
                <?php foreach ($projects as $index => $project) : ?>
                    <button
                        type="button"
                        role="tab"
                        class="projects__tab<?php echo $index === 0 ? ' is-active' : ''; ?>"
                        aria-selected="<?php echo $index === 0 ? 'true' : 'false'; ?>"
                        data-project-tab="<?php echo esc_attr((string) $index); ?>"
                    >
                        <span class="projects__tab-index"><?php echo esc_html(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)); ?></span>
                        <span class="projects__tab-title"><?php echo esc_html((string) $project['title']); ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
