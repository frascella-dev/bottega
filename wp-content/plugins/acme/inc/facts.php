<?php

/**
 * The business's facts: name, address, telephone, email, VAT number.
 *
 * One option, one screen (Settings → Acme), read on every request. They are what the
 * dynamic tags print inside native widgets, what `{name}` and the other placeholders stand
 * for in the site's sentences, what the footer shows and what the structured data declares
 * — so a changed address changes everywhere at once, and is never typed into a page.
 *
 * **Never invent a fact.** An empty field is an absent fact: the footer leaves the line
 * out and the structured data leaves the key out.
 *
 * A richer project replaces this screen with a panel of its own (a React app on the REST
 * API, as the workspace's plugins have); the option and acme_facts() stay the same.
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

const ACME_OPTION_FACTS = 'acme_facts';

/** @return array<string, string> key => label */
function acme_fact_fields(): array
{
    return [
        'name' => __('Name', 'acme'),
        'street' => __('Street and number', 'acme'),
        'postcode' => __('Postcode', 'acme'),
        'city' => __('City', 'acme'),
        'region' => __('Province or region', 'acme'),
        'country' => __('Country (two letters)', 'acme'),
        'phone' => __('Telephone', 'acme'),
        'email' => __('Email', 'acme'),
        'vat' => __('VAT number', 'acme'),
    ];
}

/** @return array<string, string> the facts, every key present (empty when unknown) */
function acme_facts(): array
{
    $stored = get_option(ACME_OPTION_FACTS, []);
    $stored = is_array($stored) ? $stored : [];
    $out = [];
    foreach (array_keys(acme_fact_fields()) as $key) {
        $out[$key] = trim((string) ($stored[$key] ?? ''));
    }
    if ($out['name'] === '') {
        $out['name'] = wp_specialchars_decode((string) get_bloginfo('name'), ENT_QUOTES);
    }

    return $out;
}

add_action('admin_init', static function (): void {
    register_setting('acme_facts', ACME_OPTION_FACTS, [
        'type' => 'array',
        'sanitize_callback' => static function ($input): array {
            $out = [];
            foreach (acme_fact_fields() as $key => $label) {
                $value = sanitize_text_field((string) ($input[$key] ?? ''));
                $out[$key] = match ($key) {
                    'email' => is_email($value) ? $value : '',
                    'country' => strtoupper(substr($value, 0, 2)),
                    default => $value,
                };
            }

            return $out;
        },
    ]);
});

/**
 * The screen, in Banco's look (the workspace plugins' UI kit, `assets/banco.css`, copied from
 * @frascella-dev/banco-wp-ui-kit by `npm run banco`): the header, one card, the fields in two
 * columns. Still the Settings API: the form posts to options.php.
 */
add_action('admin_menu', static function (): void {
    $hook = add_options_page(__('Acme', 'acme'), __('Acme', 'acme'), 'manage_options', 'acme', 'acme_facts_screen');
    add_action("load-$hook", static function (): void {
        add_action('admin_enqueue_scripts', static function (): void {
            wp_enqueue_style('acme-banco', ACME_URL . 'assets/banco.css', [], ACME_VERSION);
            // The brand: the site's accent that reads on white (a new project sets its own).
            wp_add_inline_style('acme-banco', 'body.acme-screen{--banco-brand:#2b36e8;--banco-brand-soft:#eceefe}');
        });
        add_filter('admin_body_class', static fn (string $classes): string => "$classes banco-screen acme-screen");
    });
});

function acme_facts_screen(): void
{
    $facts = acme_facts();
    // A long value gets the whole row.
    $wide = ['name', 'street'];
    ?>
    <div class="wrap banco-wrap acme-wrap">
        <div class="banco-app">
            <header class="banco-header is-solo">
                <div class="banco-header__top">
                    <div class="banco-brand">
                        <?php if (is_file(ACME_DIR . 'assets/icon.svg')) : ?>
                            <img src="<?php echo esc_url(ACME_URL . 'assets/icon.svg'); ?>" alt="" width="44" height="44">
                        <?php endif; ?>
                        <div>
                            <span class="banco-brand__kicker"><?php echo esc_html(wp_specialchars_decode((string) get_bloginfo('name'), ENT_QUOTES)); ?></span>
                            <h1 class="banco-brand__title"><?php esc_html_e('Acme — the facts', 'acme'); ?></h1>
                        </div>
                    </div>
                </div>
            </header>
            <hr class="wp-header-end">
            <form method="post" action="options.php">
                <?php settings_fields('acme_facts'); ?>
                <section class="banco-card">
                    <div class="banco-card__head">
                        <div class="banco-card__heading">
                            <h2 class="banco-card__title"><?php esc_html_e('The business', 'acme'); ?></h2>
                            <p class="banco-card__subtitle"><?php esc_html_e('What the site says about the business, in one place: the footer, the contact card, the dynamic tags and the structured data read it from here. Leave a field empty rather than guess.', 'acme'); ?></p>
                        </div>
                    </div>
                    <div class="banco-card__body">
                        <div class="banco-php-fields is-grid">
                            <?php foreach (acme_fact_fields() as $key => $label) : ?>
                                <p class="banco-php-field<?php echo in_array($key, $wide, true) ? ' is-wide' : ''; ?>">
                                    <label for="acme-fact-<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label>
                                    <?php
                                    printf(
                                        '<input type="%1$s" id="acme-fact-%2$s" name="%3$s[%2$s]" value="%4$s" />',
                                        $key === 'email' ? 'email' : 'text',
                                        esc_attr($key),
                                        esc_attr(ACME_OPTION_FACTS),
                                        esc_attr($facts[$key] ?? ''),
                                    );
                                    ?>
                                </p>
                            <?php endforeach; ?>
                        </div>
                        <p class="banco-php-actions"><?php submit_button(null, 'primary', 'submit', false); ?></p>
                    </div>
                </section>
            </form>
        </div>
    </div>
    <?php
}
