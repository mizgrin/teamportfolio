<?php
/**
 * Homepage template powered by FullPage.js + GSAP section timelines.
 *
 * @package TeamPortfolio
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

get_header();

$section_nav = team_portfolio_get_section_nav();
?>

<aside class="fp-indicator" data-fp-indicator aria-label="<?php esc_attr_e('Section navigation', 'team-portfolio'); ?>">
    <ul class="fp-indicator__list">
        <?php foreach ($section_nav as $index => $item) : ?>
            <li class="fp-indicator__item<?php echo $index === 0 ? ' is-active' : ''; ?>" data-indicator-item="<?php echo esc_attr($item['anchor']); ?>">
                <a
                    class="fp-indicator__link"
                    href="#<?php echo esc_attr($item['anchor']); ?>"
                    data-fp-link="<?php echo esc_attr($item['anchor']); ?>"
                    aria-label="<?php echo esc_attr(sprintf('%02d %s', $index + 1, $item['label'])); ?>"
                >
                    <span class="fp-indicator__tooltip"><?php echo esc_html($item['label']); ?></span>
                    <span class="fp-indicator__dot" aria-hidden="true"></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</aside>

<main id="main-content" class="fp-wrapper" data-fullpage-root>
    <?php
    $sections = [
        ['slug' => 'hero',     'index' => '01', 'theme' => 'dark'],
        ['slug' => 'about',    'index' => '02', 'theme' => 'light'],
        ['slug' => 'services', 'index' => '03', 'theme' => 'light'],
        ['slug' => 'projects', 'index' => '04', 'theme' => 'dark'],
        ['slug' => 'team',     'index' => '05', 'theme' => 'light'],
        ['slug' => 'contact',  'index' => '06', 'theme' => 'dark'],
    ];

    foreach ($sections as $section) {
        get_template_part(
            'template-parts/sections/' . $section['slug'],
            null,
            $section
        );
    }
    ?>
</main>

<?php get_footer(); ?>
