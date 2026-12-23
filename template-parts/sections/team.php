<?php
/**
 * Section 05 — Team.
 *
 * @package TeamPortfolio
 *
 * @var array{slug: string, index: string, theme: string} $args
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

$eyebrow = team_portfolio_get_option('tp_team_eyebrow');
$heading = team_portfolio_get_option('tp_team_heading');
$intro   = team_portfolio_get_option('tp_team_intro');
$members = team_portfolio_get_team_members();
$count   = count($members);
?>
<section
    class="section section--team"
    data-anchor="team"
    data-theme="<?php echo esc_attr($args['theme'] ?? 'light'); ?>"
    data-section-index="4"
    aria-labelledby="team-heading"
>
    <div class="container team__inner">
        <header class="team__header">
            <div class="team__heading-wrap">
                <span class="eyebrow" data-team-reveal>
                    <span class="eyebrow__index">05</span>
                    <span class="eyebrow__line" aria-hidden="true"></span>
                    <span><?php echo esc_html($eyebrow); ?></span>
                </span>
                <h2 id="team-heading" class="section-heading team__heading" data-team-reveal>
                    <?php echo esc_html($heading); ?>
                </h2>
            </div>

            <p class="team__intro" data-team-reveal>
                <?php echo esc_html($intro); ?>
            </p>
        </header>

        <div class="team__grid<?php echo $count === 5 ? ' team__grid--five' : ''; ?>">
            <?php foreach ($members as $index => $member) : ?>
                <?php
                $name       = (string) $member['name'];
                $parts      = preg_split('/\s+/', trim($name)) ?: [$name];
                $initials   = mb_strtoupper(mb_substr($parts[0], 0, 1) . (isset($parts[1]) ? mb_substr($parts[1], 0, 1) : ''));
                $tone_index = ($index % 3) + 1;
                $num_label  = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                ?>
                <article class="team-card" data-team-card>
                    <figure class="team-card__figure">
                        <?php if (! empty($member['image'])) : ?>
                            <img
                                src="<?php echo esc_url((string) $member['image']); ?>"
                                alt="<?php echo esc_attr($name); ?>"
                                loading="lazy"
                                decoding="async"
                                class="team-card__img"
                            >
                        <?php else : ?>
                            <div class="team-card__placeholder team-card__placeholder--tone-<?php echo esc_attr((string) $tone_index); ?>" aria-hidden="true">
                                <span class="team-card__placeholder-index"><?php echo esc_html($num_label); ?></span>
                                <span class="team-card__placeholder-initials"><?php echo esc_html($initials); ?></span>
                                <?php if (! empty($member['location'])) : ?>
                                    <span class="team-card__placeholder-loc"><?php echo esc_html((string) $member['location']); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <?php if (! empty($member['socials']) && is_array($member['socials'])) : ?>
                            <div class="team-card__socials" aria-label="<?php echo esc_attr(sprintf(__('%s social links', 'team-portfolio'), $name)); ?>">
                                <?php foreach ($member['socials'] as $label => $url) : ?>
                                    <a href="<?php echo esc_url((string) $url); ?>" target="_blank" rel="noopener noreferrer">
                                        <?php echo esc_html((string) $label); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </figure>

                    <div class="team-card__meta">
                        <h3 class="team-card__name"><?php echo esc_html($name); ?></h3>
                        <p class="team-card__role"><?php echo esc_html((string) $member['role']); ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
