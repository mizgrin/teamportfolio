<?php
/**
 * Standalone footer template for inner (non-homepage) templates.
 *
 * @package TeamPortfolio
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

$email    = team_portfolio_get_option('tp_contact_email');
$location = team_portfolio_get_option('tp_contact_location');
$note     = team_portfolio_get_option('tp_footer_note');
$socials  = array_filter(
    [
        'Instagram' => team_portfolio_get_option('tp_social_instagram'),
        'LinkedIn'  => team_portfolio_get_option('tp_social_linkedin'),
        'X'         => team_portfolio_get_option('tp_social_x'),
        'Behance'   => team_portfolio_get_option('tp_social_behance'),
    ]
);
?>
<footer class="site-footer">
    <div class="container site-footer__inner">
        <div class="site-footer__brand">
            <?php team_portfolio_brand_mark(); ?>
            <?php if ($location !== '') : ?>
                <p class="site-footer__meta"><?php echo esc_html($location); ?></p>
            <?php endif; ?>
        </div>

        <div class="site-footer__links">
            <?php if ($email !== '') : ?>
                <a class="site-footer__email" href="mailto:<?php echo esc_attr($email); ?>">
                    <?php echo esc_html($email); ?>
                </a>
            <?php endif; ?>

            <?php if (! empty($socials)) : ?>
                <ul class="site-footer__socials">
                    <?php foreach ($socials as $label => $url) : ?>
                        <li>
                            <a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer">
                                <?php echo esc_html($label); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>

    <div class="container site-footer__bottom">
        <span>&copy; <?php echo esc_html(gmdate('Y')); ?> <?php echo esc_html(get_bloginfo('name') ?: 'Atelier Koma'); ?>. <?php echo esc_html($note); ?></span>
        <?php if (has_nav_menu('footer')) : ?>
            <?php
            wp_nav_menu(
                [
                    'theme_location' => 'footer',
                    'container'      => false,
                    'menu_class'     => 'site-footer__nav',
                    'depth'          => 1,
                ]
            );
            ?>
        <?php endif; ?>
    </div>
</footer>
