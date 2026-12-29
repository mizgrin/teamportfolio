<?php
/**
 * Team Portfolio theme bootstrap.
 *
 * @package TeamPortfolio
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

define('TEAM_PORTFOLIO_VERSION', '1.0.0');
define('TEAM_PORTFOLIO_DIR', get_template_directory());
define('TEAM_PORTFOLIO_URI', get_template_directory_uri());

$team_portfolio_includes = [
    'inc/theme-setup.php',
    'inc/enqueue.php',
    'inc/custom-post-types.php',
    'inc/acf-fields.php',
    'inc/meta-boxes.php',
    'inc/template-functions.php',
    'inc/customizer.php',
    'inc/seo.php',
    'inc/styleguide.php',
];

foreach ($team_portfolio_includes as $include) {
    $file = TEAM_PORTFOLIO_DIR . '/' . $include;
    if (file_exists($file)) {
        require_once $file;
    }
}
