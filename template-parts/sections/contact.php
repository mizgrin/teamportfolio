<?php
/**
 * Section 06 — Contact & Minimal Homepage Footer.
 *
 * @package TeamPortfolio
 *
 * @var array{slug: string, index: string, theme: string} $args
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

$eyebrow   = team_portfolio_get_option('tp_contact_eyebrow');
$heading   = team_portfolio_get_option('tp_contact_heading');
$cta_label = team_portfolio_get_option('tp_contact_cta_label');
$email     = team_portfolio_get_option('tp_contact_email');
$phone     = team_portfolio_get_option('tp_contact_phone');
$location  = team_portfolio_get_option('tp_contact_location');
$note      = team_portfolio_get_option('tp_footer_note');
$socials   = array_filter(
    [
        'Instagram' => team_portfolio_get_option('tp_social_instagram'),
        'LinkedIn'  => team_portfolio_get_option('tp_social_linkedin'),
        'X'         => team_portfolio_get_option('tp_social_x'),
        'Behance'   => team_portfolio_get_option('tp_social_behance'),
    ]
);
?>
<section
    class="section section--contact"
    data-anchor="contact"
    data-theme="<?php echo esc_attr($args['theme'] ?? 'dark'); ?>"
    data-section-index="5"
    aria-labelledby="contact-heading"
>
    <div class="contact__glow" aria-hidden="true"></div>
    <div class="container contact__inner">
        <div class="contact__top">
            <span class="eyebrow eyebrow--light" data-contact-reveal>
                <span class="eyebrow__index">06</span>
                <span class="eyebrow__line" aria-hidden="true"></span>
                <span><?php echo esc_html($eyebrow); ?></span>
            </span>
        </div>

        <div class="contact__hero">
            <h2 id="contact-heading" class="contact__heading" data-contact-heading>
                <?php echo esc_html($heading); ?>
            </h2>

            <?php if ($email !== '') : ?>
                <div class="contact__cta-wrap" data-contact-reveal>
                    <a
                        class="btn btn--primary btn--large"
                        href="mailto:<?php echo esc_attr($email); ?>"
                        data-magnetic
                    >
                        <span class="btn__label"><?php echo esc_html($cta_label); ?></span>
                        <span class="btn__arrow" aria-hidden="true">&nearr;</span>
                    </a>
                    <a class="contact__email-link" href="mailto:<?php echo esc_attr($email); ?>">
                        <?php echo esc_html($email); ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <div class="contact__details" data-contact-reveal>
            <?php if ($phone !== '') : ?>
                <div class="contact__col">
                    <span class="contact__label"><?php esc_html_e('Phone', 'team-portfolio'); ?></span>
                    <a href="tel:<?php echo esc_attr(preg_replace('/[^+\d]/', '', $phone)); ?>" class="contact__value">
                        <?php echo esc_html($phone); ?>
                    </a>
                </div>
            <?php endif; ?>

            <?php if ($location !== '') : ?>
                <div class="contact__col">
                    <span class="contact__label"><?php esc_html_e('Studios', 'team-portfolio'); ?></span>
                    <p class="contact__value"><?php echo esc_html($location); ?></p>
                </div>
            <?php endif; ?>

            <?php if (! empty($socials)) : ?>
                <div class="contact__col">
                    <span class="contact__label"><?php esc_html_e('Follow', 'team-portfolio'); ?></span>
                    <ul class="contact__socials">
                        <?php foreach ($socials as $label => $url) : ?>
                            <li>
                                <a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer">
                                    <?php echo esc_html($label); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>

        <footer class="contact__footer" data-contact-reveal>
            <span>&copy; <?php echo esc_html(gmdate('Y')); ?> <?php echo esc_html(get_bloginfo('name') ?: 'Atelier Koma'); ?>. <?php echo esc_html($note); ?></span>
            <a href="#hero" class="contact__top-link" data-fp-link="hero">
                <span><?php esc_html_e('Back to Top', 'team-portfolio'); ?></span>
                <span aria-hidden="true">&uarr;</span>
            </a>
        </footer>
    </div>
</section>
