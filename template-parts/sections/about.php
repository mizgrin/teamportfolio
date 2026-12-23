<?php
/**
 * Section 02 — About (Experimental asymmetric composition).
 *
 * @package TeamPortfolio
 *
 * @var array{slug: string, index: string, theme: string} $args
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

$eyebrow    = team_portfolio_get_option('tp_about_eyebrow');
$heading    = team_portfolio_get_option('tp_about_heading');
$body_1     = team_portfolio_get_option('tp_about_body_1');
$body_2     = team_portfolio_get_option('tp_about_body_2');
$img_main   = team_portfolio_get_option('tp_about_image_main') ?: team_portfolio_asset_image('about-main.jpg');
$img_float  = team_portfolio_get_option('tp_about_image_float') ?: team_portfolio_asset_image('about-float.jpg');
$stats      = [
    [
        'value' => team_portfolio_get_option('tp_about_stat_1_value'),
        'label' => team_portfolio_get_option('tp_about_stat_1_label'),
    ],
    [
        'value' => team_portfolio_get_option('tp_about_stat_2_value'),
        'label' => team_portfolio_get_option('tp_about_stat_2_label'),
    ],
    [
        'value' => team_portfolio_get_option('tp_about_stat_3_value'),
        'label' => team_portfolio_get_option('tp_about_stat_3_label'),
    ],
];
?>
<section
    class="section section--about"
    data-anchor="about"
    data-theme="<?php echo esc_attr($args['theme'] ?? 'light'); ?>"
    data-section-index="1"
    aria-labelledby="about-heading"
>
    <span class="about__ghost-num" aria-hidden="true" data-about-ghost>02</span>

    <div class="container about__grid">
        <div class="about__content">
            <span class="eyebrow" data-about-reveal>
                <span class="eyebrow__index">02</span>
                <span class="eyebrow__line" aria-hidden="true"></span>
                <span><?php echo esc_html($eyebrow); ?></span>
            </span>

            <h2 id="about-heading" class="section-heading about__heading" data-about-heading>
                <?php echo esc_html($heading); ?>
            </h2>

            <div class="about__copy">
                <p class="about__lead" data-about-reveal><?php echo esc_html($body_1); ?></p>
                <p class="about__body" data-about-reveal><?php echo esc_html($body_2); ?></p>
            </div>

            <dl class="about__stats" data-about-reveal>
                <?php foreach ($stats as $stat) : ?>
                    <?php if ($stat['value'] === '') { continue; } ?>
                    <div class="about__stat">
                        <dt class="about__stat-value"><?php echo esc_html($stat['value']); ?></dt>
                        <dd class="about__stat-label"><?php echo esc_html($stat['label']); ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        </div>

        <div class="about__visual">
            <div class="about__accent-block" aria-hidden="true" data-about-reveal></div>

            <figure class="about__figure about__figure--main" data-about-mask>
                <?php if ($img_main !== '') : ?>
                    <img
                        src="<?php echo esc_url($img_main); ?>"
                        alt="<?php esc_attr_e('Editorial typography layouts and books on travertine table', 'team-portfolio'); ?>"
                        loading="lazy"
                        decoding="async"
                        class="about__img"
                    >
                <?php endif; ?>
            </figure>

            <?php if ($img_float !== '') : ?>
                <figure class="about__figure about__figure--float" data-about-float>
                    <img
                        src="<?php echo esc_url($img_float); ?>"
                        alt="<?php esc_attr_e('Travertine stone, brushed bronze, and cotton paper material study', 'team-portfolio'); ?>"
                        loading="lazy"
                        decoding="async"
                        class="about__img"
                    >
                </figure>
            <?php endif; ?>
        </div>
    </div>
</section>
