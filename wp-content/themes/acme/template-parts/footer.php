<?php
/**
 * The footer: the business's facts and the legal links.
 */

defined('ABSPATH') || exit;

$who = acme_who();
$privacy = acme_privacy_url();
?>
<footer class="site-footer on-dark">
    <div class="site-footer-inner">
        <p class="site-footer-name"><?= acme_e($who['name']) ?></p>
        <?php if ($who['street'] !== '' || $who['city'] !== '') : ?>
            <p><?= acme_e(trim($who['street'] . ', ' . $who['city'], ', ')) ?></p>
        <?php endif; ?>
        <p class="site-footer-legal">
            <span><?= acme_e(acme_s('footer.rights')) ?></span>
            <?php if ($privacy !== '') : ?>
                <a href="<?= esc_url($privacy) ?>"><?= acme_e(acme_s('footer.privacy')) ?></a>
            <?php endif; ?>
        </p>
    </div>
</footer>
