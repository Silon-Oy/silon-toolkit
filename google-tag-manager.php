<?php
/**
 * Outputs Google Tag Manager snippets when a GTM container ID is provided
 * via the GTM_ID environment variable.
 *
 * - The main script is injected as early as possible in <head> via wp_head.
 * - The noscript iframe is injected immediately after <body> via wp_body_open.
 * - For Fluent Forms Conversational Form pages (which render their own
 *   standalone template and never call wp_head/wp_body_open), the main
 *   script is also hooked into fluentform/conversational_frame_head.
 *   The noscript fallback is intentionally omitted there because the
 *   conversational form is a JS-only experience.
 *
 * The main script runs on wp_head priority 2, after the consent defaults that consent
 * plugins print on priority 1. Google applies a consent default only to what comes after
 * it: with GTM first, its tags set the _gcl_au cookie before the visitor had chosen.
 *
 * The GTM_ID is validated against the expected GTM-XXXXXXX format to avoid
 * emitting broken markup or opening an injection vector.
 *
 * The script URL can be changed with the `silon_toolkit/gtm_script_url`
 * filter, e.g. to load GTM through a first-party proxy path. The container
 * ID and optional dataLayer name are appended as a query string, so the
 * filtered URL must not contain one.
 */

namespace SilonToolkit;

if (!defined('ABSPATH')) {
    exit;
}

class GoogleTagManager
{
    /** After the consent defaults (priority 1), which must be in the dataLayer before GTM starts. */
    private const HEAD_PRIORITY = 2;

    public static function init(): void
    {
        if ( ! function_exists('getenv') || self::get_gtm_id() === null) {
            return;
        }

        add_action('wp_head', [self::class, 'render_head_script'], self::HEAD_PRIORITY);
        add_action('wp_body_open', [self::class, 'render_body_noscript'], 1);

        // Fluent Forms Conversational Form uses its own standalone template
        // that does not call wp_head(). Hook into its dedicated head action so
        // GTM still loads on those pages. The noscript fallback is skipped
        // because conversational forms require JavaScript to function.
        add_action('fluentform/conversational_frame_head', [self::class, 'render_head_script'], 1);
    }

    public static function render_head_script(): void
    {
        $gtm_id = self::get_gtm_id();

        if ($gtm_id === null) {
            return;
        }

        $script_url = self::get_script_url($gtm_id);
        ?>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'<?php echo esc_js($script_url); ?>?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','<?php echo esc_js($gtm_id); ?>');</script>
<!-- End Google Tag Manager -->
        <?php
    }

    public static function render_body_noscript(): void
    {
        $gtm_id = self::get_gtm_id();

        if ($gtm_id === null) {
            return;
        }
        ?>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="<?php echo esc_url('https://www.googletagmanager.com/ns.html?id=' . $gtm_id); ?>"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
        <?php
    }

    /**
     * Returns the GTM script URL without a query string.
     *
     * Falls back to the Google-hosted URL if the filter returns something
     * that is not a valid http(s) URL.
     */
    private static function get_script_url(string $gtm_id): string
    {
        $default = 'https://www.googletagmanager.com/gtm.js';

        /**
         * Filters the URL the GTM container script is loaded from.
         *
         * @param string $url    Script URL without a query string.
         * @param string $gtm_id The GTM container ID.
         */
        $url = apply_filters('silon_toolkit/gtm_script_url', $default, $gtm_id);

        if (!is_string($url)) {
            return $default;
        }

        $url = esc_url_raw(trim($url), ['https', 'http']);

        return $url !== '' ? $url : $default;
    }

    private static function get_gtm_id(): ?string
    {
        $gtm_id = getenv('GTM_ID');

        if (!is_string($gtm_id) || $gtm_id === '') {
            return null;
        }

        $gtm_id = trim($gtm_id);

        if (!preg_match('/^GTM-[A-Z0-9]+$/', $gtm_id)) {
            return null;
        }

        return $gtm_id;
    }
}

GoogleTagManager::init();
