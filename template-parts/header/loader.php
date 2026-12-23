<?php
/**
 * Initial page loader overlay (homepage only).
 *
 * @package TeamPortfolio
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

$site_name = get_bloginfo('name');
if ($site_name === '' || $site_name === 'team-portfolio') {
    $site_name = 'Atelier Koma';
}
?>
<div class="page-loader" data-page-loader aria-hidden="true">
    <div class="page-loader__inner">
        <span class="page-loader__brand"><?php echo esc_html($site_name); ?></span>
        <div class="page-loader__meta">
            <span class="page-loader__label"><?php esc_html_e('Loading Experience', 'team-portfolio'); ?></span>
            <span class="page-loader__progress-wrap">
                <span class="page-loader__progress" data-loader-progress></span>
            </span>
            <span class="page-loader__count" data-loader-count>00</span>
        </div>
    </div>
</div>
