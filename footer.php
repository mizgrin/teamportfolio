<?php
/**
 * Site footer template.
 *
 * On the homepage, the minimal editorial footer sits inside Section 06 (Contact).
 * On standard inner pages, the standalone footer template is rendered.
 *
 * @package TeamPortfolio
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

if (! is_front_page()) {
    get_template_part('template-parts/footer/site-footer');
}

wp_footer();
?>
</body>
</html>
