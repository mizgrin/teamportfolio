<?php
/**
 * Section 03 — Services.
 *
 * @package TeamPortfolio
 *
 * @var array{slug: string, index: string, theme: string} $args
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

$eyebrow  = team_portfolio_get_option('tp_services_eyebrow');
$heading  = team_portfolio_get_option('tp_services_heading');
$services = team_portfolio_get_services();
$total    = str_pad((string) count($services), 2, '0', STR_PAD_LEFT);
?>
<section
    class="section section--services"
    data-anchor="services"
    data-theme="<?php echo esc_attr($args['theme'] ?? 'light'); ?>"
    data-section-index="2"
    aria-labelledby="services-heading"
>
    <div class="container services__inner">
        <header class="services__header">
            <div class="services__heading-wrap">
                <span class="eyebrow" data-services-reveal>
                    <span class="eyebrow__index">03</span>
                    <span class="eyebrow__line" aria-hidden="true"></span>
                    <span><?php echo esc_html($eyebrow); ?></span>
                </span>

                <h2 id="services-heading" class="section-heading services__heading" data-services-reveal>
                    <?php echo esc_html($heading); ?>
                </h2>
            </div>

            <p class="services__count" data-services-reveal aria-hidden="true">
                <?php echo esc_html(sprintf(__('%s Disciplines', 'team-portfolio'), $total)); ?>
            </p>
        </header>

        <div class="services__grid">
            <?php foreach ($services as $service) : ?>
                <article class="service-card" data-service-card>
                    <div class="service-card__top">
                        <span class="service-card__index"><?php echo esc_html($service['number']); ?></span>
                        <span class="service-card__icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 20 20" fill="none">
                                <path d="M5 15L15 5M15 5H7M15 5V13" stroke="currentColor" stroke-width="1.4" stroke-linecap="square"/>
                            </svg>
                        </span>
                    </div>

                    <h3 class="service-card__title"><?php echo esc_html($service['title']); ?></h3>
                    <p class="service-card__desc"><?php echo esc_html($service['description']); ?></p>

                    <?php if (! empty($service['deliverables'])) : ?>
                        <ul class="service-card__tags" aria-label="<?php esc_attr_e('Deliverables', 'team-portfolio'); ?>">
                            <?php foreach ($service['deliverables'] as $tag) : ?>
                                <li><?php echo esc_html($tag); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
