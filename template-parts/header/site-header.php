<?php
/**
 * Persistent site header with adaptive contrast, dynamic menus, and fullscreen mobile drawer.
 *
 * @package TeamPortfolio
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

$is_home     = is_front_page();
$section_nav = team_portfolio_get_section_nav();
$email       = team_portfolio_get_option('tp_contact_email');
$location    = team_portfolio_get_option('tp_contact_location');
$socials     = array_filter(
    [
        'Instagram' => team_portfolio_get_option('tp_social_instagram'),
        'LinkedIn'  => team_portfolio_get_option('tp_social_linkedin'),
        'X'         => team_portfolio_get_option('tp_social_x'),
        'Behance'   => team_portfolio_get_option('tp_social_behance'),
    ]
);
?>
<header class="site-header" data-site-header data-theme="dark">
    <div class="site-header__inner">
        <div class="site-brand">
            <?php team_portfolio_brand_mark(); ?>
        </div>

        <nav class="site-nav" aria-label="<?php esc_attr_e('Primary Navigation', 'team-portfolio'); ?>">
            <?php if ($is_home) : ?>
                <ul class="site-nav__list">
                    <?php foreach ($section_nav as $index => $item) : ?>
                        <?php if ($item['anchor'] === 'hero') { continue; } ?>
                        <li class="site-nav__item">
                            <a
                                class="site-nav__link"
                                href="#<?php echo esc_attr($item['anchor']); ?>"
                                data-fp-link="<?php echo esc_attr($item['anchor']); ?>"
                            >
                                <span class="site-nav__index"><?php echo esc_html(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)); ?></span>
                                <span class="site-nav__text"><?php echo esc_html($item['label']); ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php elseif (has_nav_menu('primary')) : ?>
                <?php
                wp_nav_menu(
                    [
                        'theme_location' => 'primary',
                        'container'      => false,
                        'menu_class'     => 'site-nav__list',
                        'depth'          => 1,
                        'fallback_cb'    => false,
                    ]
                );
                ?>
            <?php else : ?>
                <ul class="site-nav__list">
                    <?php foreach ($section_nav as $item) : ?>
                        <?php if ($item['anchor'] === 'hero') { continue; } ?>
                        <li class="site-nav__item">
                            <a class="site-nav__link" href="<?php echo esc_url(home_url('/#' . $item['anchor'])); ?>">
                                <span class="site-nav__text"><?php echo esc_html($item['label']); ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </nav>

        <div class="site-header__actions">
            <?php if ($is_home) : ?>
                <div class="header-counter" aria-live="polite" aria-label="<?php esc_attr_e('Current section', 'team-portfolio'); ?>">
                    <span class="header-counter__current" data-section-current>01</span>
                    <span class="header-counter__sep" aria-hidden="true">/</span>
                    <span class="header-counter__total">06</span>
                </div>
            <?php endif; ?>

            <a
                class="site-header__cta"
                href="<?php echo esc_url($is_home ? '#contact' : home_url('/#contact')); ?>"
                <?php echo $is_home ? 'data-fp-link="contact"' : ''; ?>
            >
                <?php esc_html_e('Let’s Talk', 'team-portfolio'); ?>
            </a>

            <button
                type="button"
                class="menu-toggle"
                data-menu-toggle
                aria-expanded="false"
                aria-controls="mobile-drawer"
                aria-label="<?php esc_attr_e('Toggle menu', 'team-portfolio'); ?>"
            >
                <span class="menu-toggle__line"></span>
                <span class="menu-toggle__line"></span>
            </button>
        </div>
    </div>
</header>

<div class="mobile-drawer" id="mobile-drawer" data-mobile-drawer aria-hidden="true">
    <div class="mobile-drawer__backdrop" data-menu-close></div>
    <div class="mobile-drawer__panel">
        <nav class="mobile-drawer__nav" aria-label="<?php esc_attr_e('Mobile Navigation', 'team-portfolio'); ?>">
            <ul class="mobile-drawer__list">
                <?php foreach ($section_nav as $index => $item) : ?>
                    <li class="mobile-drawer__item">
                        <a
                            class="mobile-drawer__link"
                            href="<?php echo esc_url($is_home ? '#' . $item['anchor'] : home_url('/#' . $item['anchor'])); ?>"
                            <?php echo $is_home ? 'data-fp-link="' . esc_attr($item['anchor']) . '"' : ''; ?>
                            data-drawer-link
                        >
                            <span class="mobile-drawer__index"><?php echo esc_html(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)); ?></span>
                            <span class="mobile-drawer__label"><?php echo esc_html($item['label']); ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div class="mobile-drawer__footer">
            <?php if ($email !== '') : ?>
                <a class="mobile-drawer__email" href="mailto:<?php echo esc_attr($email); ?>">
                    <?php echo esc_html($email); ?>
                </a>
            <?php endif; ?>
            <?php if ($location !== '') : ?>
                <p class="mobile-drawer__location"><?php echo esc_html($location); ?></p>
            <?php endif; ?>
            <?php if (! empty($socials)) : ?>
                <div class="mobile-drawer__socials">
                    <?php foreach ($socials as $label => $url) : ?>
                        <a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer">
                            <?php echo esc_html($label); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
