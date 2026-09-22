<?php
/**
 * The contact card: the example of a widget with data. The plugin's «Contact card»
 * widget prints this part (with its settings as $args), and so can any template.
 *
 * Every word comes from acme_s(): the widget's fields when they are filled, the tree in
 * the page's language when they are not. The facts come from Settings → Acme — never typed
 * into the page, so they change in one place.
 *
 * @var array $args the widget's settings: show_phone, show_email
 */

defined('ABSPATH') || exit;

$who = acme_who();
$showPhone = ($args['show_phone'] ?? 'yes') === 'yes' && $who['phone'] !== '';
$showEmail = ($args['show_email'] ?? 'yes') === 'yes' && $who['email'] !== '';
?>
<section class="sheet contact">
    <div class="measure">
        <p class="eyebrow" <?= acme_reveal() ?>><?= acme_e(acme_s('contact.eyebrow')) ?></p>
        <h2 class="display contact-heading" <?= acme_reveal(0.08) ?>><?= acme_html(acme_s('contact.heading')) ?></h2>
        <p class="contact-lede" <?= acme_reveal(0.16) ?>><?= acme_e(acme_s('contact.lede')) ?></p>
        <?php if ($showPhone || $showEmail) : ?>
            <p class="contact-actions" <?= acme_reveal(0.24) ?>>
                <?php if ($showPhone) : ?>
                    <a class="btn btn--solid" href="tel:<?= esc_attr((string) preg_replace('/[^0-9+]/', '', $who['phone'])) ?>">
                        <?= acme_e(acme_s('contact.call')) ?> <span class="contact-value"><?= acme_e($who['phone']) ?></span>
                    </a>
                <?php endif; ?>
                <?php if ($showEmail) : ?>
                    <a class="btn btn--quiet" href="mailto:<?= esc_attr($who['email']) ?>">
                        <?= acme_e(acme_s('contact.write')) ?> <span class="contact-value"><?= acme_e($who['email']) ?></span>
                    </a>
                <?php endif; ?>
            </p>
        <?php endif; ?>
    </div>
</section>
