<?php
/**
 * Section 01 — Experimental Hero.
 *
 * @package TeamPortfolio
 *
 * @var array{slug: string, index: string, theme: string} $args
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

$eyebrow   = team_portfolio_get_option('tp_hero_eyebrow');
$line_1    = team_portfolio_get_option('tp_hero_title_line_1');
$italic    = team_portfolio_get_option('tp_hero_title_italic');
$line_2    = team_portfolio_get_option('tp_hero_title_line_2');
$subtitle  = team_portfolio_get_option('tp_hero_subtitle');
$cta_label = team_portfolio_get_option('tp_hero_cta_label');
$cta_url   = team_portfolio_get_option('tp_hero_cta_target');
$location  = team_portfolio_get_option('tp_hero_meta_location');
$year      = team_portfolio_get_option('tp_hero_meta_year');
$hero_img  = team_portfolio_get_option('tp_hero_image') ?: team_portfolio_asset_image('hero.jpg');
$is_anchor = str_starts_with($cta_url, '#');
?>
<section
    class="section section--hero"
    data-anchor="hero"
    data-theme="<?php echo esc_attr($args['theme'] ?? 'dark'); ?>"
    data-section-index="0"
    aria-labelledby="hero-heading"
>
    <div class="hero__bg" aria-hidden="true">
        <div class="hero__media" data-hero-media>
            <?php if ($hero_img !== '') : ?>
                <img
                    src="<?php echo esc_url($hero_img); ?>"
                    alt=""
                    loading="eager"
                    decoding="async"
                    fetchpriority="high"
                    class="hero__img"
                >
            <?php endif; ?>
        </div>
        <div class="hero__scrim"></div>
        <div class="hero__glow"></div>
    </div>

    <div class="container hero__inner">
        <div class="hero__top">
            <span class="eyebrow eyebrow--light" data-hero-reveal>
                <span class="eyebrow__index">01</span>
                <span class="eyebrow__line" aria-hidden="true"></span>
                <span><?php echo esc_html($eyebrow); ?></span>
            </span>

            <?php if ($year !== '') : ?>
                <span class="hero__badge" data-hero-badge>
                    <span class="hero__badge-dot" aria-hidden="true"></span>
                    <span><?php echo esc_html($year); ?></span>
                </span>
            <?php endif; ?>
        </div>

        <div class="hero__content">
            <h1 id="hero-heading" class="hero__title">
                <span class="hero__title-line">
                    <span class="hero__title-inner" data-hero-line><?php echo esc_html($line_1); ?></span>
                </span>
                <span class="hero__title-line hero__title-line--offset">
                    <span class="hero__title-inner hero__title-accent-row" data-hero-line>
                        <em class="hero__accent-word"><?php echo esc_html($italic); ?></em>
                        <span class="hero__stroke-star" aria-hidden="true">&#10022;</span>
                    </span>
                </span>
                <span class="hero__title-line">
                    <span class="hero__title-inner hero__title-stroke" data-hero-line><?php echo esc_html($line_2); ?></span>
                </span>
            </h1>

            <div class="hero__footer-row">
                <p class="hero__subtitle" data-hero-reveal>
                    <?php echo esc_html($subtitle); ?>
                </p>

                <div class="hero__actions" data-hero-reveal>
                    <a
                        class="btn btn--primary"
                        href="<?php echo esc_url($cta_url); ?>"
                        <?php echo $is_anchor ? 'data-fp-link="' . esc_attr(ltrim($cta_url, '#')) . '"' : ''; ?>
                        data-magnetic
                    >
                        <span class="btn__label"><?php echo esc_html($cta_label); ?></span>
                        <span class="btn__arrow" aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="hero__bottom" data-hero-reveal>
            <div class="hero__meta">
                <?php if ($location !== '') : ?>
                    <span><?php echo esc_html($location); ?></span>
                <?php endif; ?>
            </div>

            <div class="hero__marquee" aria-hidden="true">
                <div class="hero__marquee-track">
                    <span><?php esc_html_e('Brand Systems', 'team-portfolio'); ?></span>
                    <span class="hero__marquee-dot">&bull;</span>
                    <span><?php esc_html_e('Expressive Typography', 'team-portfolio'); ?></span>
                    <span class="hero__marquee-dot">&bull;</span>
                    <span><?php esc_html_e('Creative Motion', 'team-portfolio'); ?></span>
                    <span class="hero__marquee-dot">&bull;</span>
                    <span><?php esc_html_e('Brand Systems', 'team-portfolio'); ?></span>
                    <span class="hero__marquee-dot">&bull;</span>
                    <span><?php esc_html_e('Expressive Typography', 'team-portfolio'); ?></span>
                    <span class="hero__marquee-dot">&bull;</span>
                    <span><?php esc_html_e('Creative Motion', 'team-portfolio'); ?></span>
                    <span class="hero__marquee-dot">&bull;</span>
                </div>
            </div>

            <a
                class="scroll-cue"
                href="#about"
                data-fp-link="about"
                aria-label="<?php esc_attr_e('Scroll to About section', 'team-portfolio'); ?>"
            >
                <span class="scroll-cue__label"><?php esc_html_e('Scroll', 'team-portfolio'); ?></span>
                <span class="scroll-cue__track" aria-hidden="true">
                    <span class="scroll-cue__thumb"></span>
                </span>
            </a>
        </div>
    </div>
</section>
