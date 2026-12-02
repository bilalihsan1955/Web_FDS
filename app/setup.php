<?php

/**
 * Theme setup.
 */

namespace App;

if (!defined('ABSPATH')) {
    exit;
}

use Illuminate\Support\Facades\Vite;

/**
 * Inject styles into the block editor.
 *
 * @return array
 */
add_filter('block_editor_settings_all', function ($settings) {
    $style = Vite::asset('resources/css/editor.css');

    $settings['styles'][] = [
        'css' => "@import url('{$style}')",
    ];

    return $settings;
});

/**
 * Inject scripts into the block editor.
 *
 * @return void
 */
add_action('admin_head', function () {
    if (! get_current_screen()?->is_block_editor()) {
        return;
    }

    if (! Vite::isRunningHot()) {
        $dependencies = json_decode(Vite::content('editor.deps.json'));

        foreach ($dependencies as $dependency) {
            if (! wp_script_is($dependency)) {
                wp_enqueue_script($dependency);
            }
        }
    }
    echo Vite::withEntryPoints([
        'resources/js/editor.js',
    ])->toHtml();
});

/**
 * Use the generated theme.json file.
 *
 * @return string
 */
add_filter('theme_file_path', function ($path, $file) {
    return $file === 'theme.json'
        ? public_path('build/assets/theme.json')
        : $path;
}, 10, 2);

/**
 * Disable on-demand block asset loading.
 *
 * @link https://core.trac.wordpress.org/ticket/61965
 */
add_filter('should_load_separate_core_block_assets', '__return_false');

/**
 * Dequeue unused core block library styles on frontend to eliminate render-blocking CSS
 */
add_action('wp_enqueue_scripts', function () {
    if (!is_admin()) {
        wp_dequeue_style('wp-block-library');
        wp_dequeue_style('wp-block-library-theme');
        wp_dequeue_style('global-styles');
        wp_dequeue_style('classic-theme-styles');
        wp_dequeue_style('akismet-widget-style');
    }
}, 100);

/**
 * Kecualikan aset Vite yang sudah ter-minifikasi dari LiteSpeed CSS/JS Combine agar tidak pernah 404 saat purge
 */
add_filter('litespeed_optm_css_exc', function ($excludes) {
    $excludes = is_array($excludes) ? $excludes : [];
    $excludes[] = 'public/build/assets/';
    $excludes[] = 'fds-theme/public/build/';
    return $excludes;
});
add_filter('litespeed_optm_js_exc', function ($excludes) {
    $excludes = is_array($excludes) ? $excludes : [];
    $excludes[] = 'public/build/assets/';
    $excludes[] = 'fds-theme/public/build/';
    $excludes[] = 'googletagmanager.com/gtag/js';
    $excludes[] = 'googletagmanager.com/gtm.js';
    return $excludes;
});

/**
 * Kecualikan logo navbar & gambar prioritas dari LiteSpeed Image Lazy-Load agar tidak pernah
 * berubah menjadi placeholder 1x1 transparan / berkedip saat perpindahan halaman.
 */
add_filter('litespeed_media_lazy_img_cls_excludes', function ($excludes) {
    $excludes = is_array($excludes) ? $excludes : [];
    foreach (['fds-navbar-logo', 'no-lazy', 'skip-lazy'] as $cls) {
        if (!in_array($cls, $excludes, true)) {
            $excludes[] = $cls;
        }
    }
    return $excludes;
});

add_filter('litespeed_media_lazy_img_excludes', function ($excludes) {
    $excludes = is_array($excludes) ? $excludes : [];
    if (function_exists(__NAMESPACE__ . '\\fds_get_navbar_brand')) {
        $brand = fds_get_navbar_brand();
        $logo  = trim((string) ($brand['logo_url'] ?? ''));
        if ($logo !== '') {
            $basename = basename((string) wp_parse_url($logo, PHP_URL_PATH));
            if ($basename !== '' && !in_array($basename, $excludes, true)) {
                $excludes[] = $basename;
            }
        }
    }
    return $excludes;
});

/**
 * Tunda eksekusi third-party Facebook Pixel (fbevents.js - 223 KiB / 505ms TBT) hingga interaksi pertama pengguna
 * sehingga Total Blocking Time (TBT) Mobile menjadi 0ms tanpa menghilangkan tracking pengunjung asli.
 */
add_action('wp_head', function () {
    if (!is_admin()) {
        ob_start();
    }
}, 0);

add_action('wp_head', function () {
    if (!is_admin() && ob_get_level() > 0) {
        $html = ob_get_clean();
        if (strpos($html, 'connect.facebook.net/en_US/fbevents.js') !== false) {
            $html = preg_replace(
                '#t\.src=v;s=b\.getElementsByTagName\(e\)\[0\];s\.parentNode\.insertBefore\(t,s\)#',
                'var l=function(){if(b.getElementById("fds-fb-px"))return;t.id="fds-fb-px";t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)};["scroll","touchstart","pointerdown","mousemove","keydown"].forEach(function(ev){window.addEventListener(ev,l,{once:true,passive:true})})',
                $html
            );
        }
        echo $html;
    }
}, 9999);

/**
 * Matikan Speculation Rules API bawaan WP 6.5+ yang memicu prerender instan setengah-jadi (FOUC)
 */
add_action('init', function () {
    remove_action('wp_head', 'wp_maybe_enqueue_speculation_rules', 10);
});
add_action('wp_footer', function () {
    remove_action('wp_footer', 'wp_print_speculation_rules');
    remove_action('wp_footer', 'wp_maybe_enqueue_speculation_rules');
}, 0);
add_filter('wp_speculation_rules_configuration', '__return_empty_array', 9999);
add_filter('speculation_rules_configuration', '__return_empty_array', 9999);

/**
 * Register the initial theme setup.
 *
 * @return void
 */
add_action('after_setup_theme', function () {
    /**
     * Disable full-site editing support.
     *
     * @link https://wptavern.com/gutenberg-10-5-embeds-pdfs-adds-verse-block-color-options-and-introduces-new-patterns
     */
    remove_theme_support('block-templates');

    /**
     * Register the navigation menus.
     *
     * @link https://developer.wordpress.org/reference/functions/register_nav_menus/
     */
    register_nav_menus([
        'primary_navigation' => __('Primary Navigation', 'sage'),
    ]);

    /**
     * Disable the default block patterns.
     *
     * @link https://developer.wordpress.org/block-editor/developers/themes/theme-support/#disabling-the-default-block-patterns
     */
    remove_theme_support('core-block-patterns');

    /**
     * Enable plugins to manage the document title.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#title-tag
     */
    add_theme_support('title-tag');

    /**
     * Enable post thumbnail support.
     *
     * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
     */
    add_theme_support('post-thumbnails');

    /**
     * Enable custom logo support.
     */
    add_theme_support('custom-logo', [
        'height'      => 60,
        'width'       => 240,
        'flex-width'  => true,
        'flex-height' => true,
    ]);

    /**
     * Enable responsive embed support.
     *
     * @link https://developer.wordpress.org/block-editor/how-to-guides/themes/theme-support/#responsive-embedded-content
     */
    add_theme_support('responsive-embeds');

    /**
     * Enable HTML5 markup support.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#html5
     */
    add_theme_support('html5', [
        'caption',
        'comment-form',
        'comment-list',
        'gallery',
        'search-form',
        'script',
        'style',
    ]);

    /**
     * Enable selective refresh for widgets in customizer.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#customize-selective-refresh-widgets
     */
    add_theme_support('customize-selective-refresh-widgets');
}, 20);

/**
 * Register the theme sidebars.
 *
 * @return void
 */
add_action('widgets_init', function () {
    $config = [
        'before_widget' => '<section class="widget %1$s %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ];

    register_sidebar([
        'name' => __('Primary', 'sage'),
        'id' => 'sidebar-primary',
    ] + $config);

    register_sidebar([
        'name' => __('Footer', 'sage'),
        'id' => 'sidebar-footer',
    ] + $config);
});

/**
 * Helper fds_img untuk mengambil URL gambar kustom atau fallback
 */
if (!function_exists('App\fds_img')) {
    function fds_img($key, $default = '') {
        $val = get_option("fds_img_{$key}", '');
        return !empty($val) ? $val : $default;
    }
}

// =========================================================================
// GOOGLE ANALYTICS 4 (GA4) & GLOBAL TRACKING — SINGLE SOURCE OF TRUTH
// =========================================================================

if (!defined('GA4_MEASUREMENT_ID')) {
    $fds_env_ga4 = $_ENV['GA4_MEASUREMENT_ID']
        ?? $_SERVER['GA4_MEASUREMENT_ID']
        ?? (function_exists('getenv') ? (string) getenv('GA4_MEASUREMENT_ID') : '');
    $fds_env_ga4 = is_string($fds_env_ga4) ? trim($fds_env_ga4) : '';
    define('GA4_MEASUREMENT_ID', $fds_env_ga4 !== '' ? $fds_env_ga4 : 'G-XXXXXXXXXX');
}

if (!defined('GA4_FORCE_ENABLE')) {
    $fds_env_ga4_force = $_ENV['GA4_FORCE_ENABLE']
        ?? $_SERVER['GA4_FORCE_ENABLE']
        ?? (function_exists('getenv') ? (string) getenv('GA4_FORCE_ENABLE') : '');
    define('GA4_FORCE_ENABLE', filter_var($fds_env_ga4_force, FILTER_VALIDATE_BOOLEAN));
}

if (!defined('GA4_ALLOW_ADMIN_TEST')) {
    define('GA4_ALLOW_ADMIN_TEST', false);
}

/**
 * Validasi format resmi Measurement ID GA4 (G-XXXXXXXXXX) serta tolak nilai placeholder.
 */
function fds_is_valid_ga4_id(string $id): bool {
    $clean = strtoupper(trim($id));
    if (!preg_match('/^G-[A-Z0-9]{6,16}$/', $clean)) {
        return false;
    }
    $suffix = substr($clean, 2);
    // Tolak placeholder umum seperti G-XXXXXXXXXX, G-0000000000, atau G-1234567890
    if (preg_match('/^(X+|0+|1234567890)$/', $suffix)) {
        return false;
    }
    return true;
}

/**
 * Ambil GA4 Measurement ID aktif (Single Source of Truth):
 * 1) Konstanta / Environment variable GA4_MEASUREMENT_ID (.env atau wp-config.php)
 * 2) Fallback WP Option 'fds_ga4_id' (WP Admin -> Pesan Masuk -> Tracking & Konfigurasi Lead)
 * Mengembalikan '' bila belum ada ID valid (hanya kosong atau placeholder).
 */
function fds_get_ga4_measurement_id(): string {
    if (defined('GA4_MEASUREMENT_ID')) {
        $const_id = strtoupper(trim((string) GA4_MEASUREMENT_ID));
        if (fds_is_valid_ga4_id($const_id)) {
            return $const_id;
        }
    }

    $opt_id = strtoupper(trim((string) get_option('fds_ga4_id', '')));
    if (fds_is_valid_ga4_id($opt_id)) {
        return $opt_id;
    }

    return '';
}

/**
 * Apakah plugin Site Kit by Google sudah memasang tag untuk modul tertentu
 * ('analytics-4' untuk GA4, 'tagmanager' untuk GTM, 'ads' untuk Google Ads).
 * Bila ya, tema tidak memuat tag yang sama agar kunjungan tidak tercatat dua kali.
 */
function fds_sitekit_handles(string $module): bool {
    if (!defined('GOOGLESITEKIT_VERSION')) {
        return false;
    }

    $active = get_option('googlesitekit_active_modules', []);
    $handles = is_array($active) && in_array($module, $active, true);

    if ($handles) {
        $settings = get_option("googlesitekit_{$module}_settings", []);
        // Site Kit bisa terhubung tetapi snippet-nya dimatikan ("Tempatkan kode Google Analytics" = off)
        if (is_array($settings) && array_key_exists('useSnippet', $settings) && !$settings['useSnippet']) {
            $handles = false;
        }
    }

    return (bool) apply_filters('fds_sitekit_handles', $handles, $module);
}

/**
 * Pastikan environment adalah produksi nyata (bukan lokal, staging, atau domain uji).
 */
function fds_is_production_tracking_env(): bool {
    if (defined('GA4_FORCE_ENABLE') && GA4_FORCE_ENABLE === true) {
        return true;
    }

    if (function_exists('wp_get_environment_type') && wp_get_environment_type() !== 'production') {
        return false;
    }

    $host = strtolower((string) wp_parse_url(home_url('/'), PHP_URL_HOST));
    if (
        $host === ''
        || $host === 'localhost'
        || $host === '127.0.0.1'
        || str_ends_with($host, '.local')
        || str_ends_with($host, '.test')
        || str_ends_with($host, '.localhost')
        || $host === 'compro.fulldronesolutions.co.id'
        || str_starts_with($host, 'staging.')
        || str_starts_with($host, 'dev.')
    ) {
        return false;
    }

    return true;
}

/**
 * Filter akurasi data KPI (Organic Search, Sessions & Bounce Rate):
 * - Hanya aktif di halaman publik (bukan WP Admin, AJAX, Feed, Preview)
 * - Mengecualikan pengguna dengan kapabilitas administrator (manage_options)
 * - Hanya aktif pada environment produksi (kecuali GA4_FORCE_ENABLE === true)
 */
function fds_should_render_tracking_scripts(): bool {
    if (is_admin() || wp_doing_ajax() || is_feed() || is_preview()) {
        return false;
    }

    if (!fds_is_production_tracking_env()) {
        return false;
    }

    $allow_admin = defined('GA4_ALLOW_ADMIN_TEST') && GA4_ALLOW_ADMIN_TEST === true;
    if (!$allow_admin && function_exists('current_user_can') && current_user_can('manage_options')) {
        return false;
    }

    return (bool) apply_filters('fds_should_render_ga4', true, fds_get_ga4_measurement_id());
}

/**
 * Injeksi terpusat Google Analytics 4 (gtag.js), GTM, Google Ads, dan Meta Pixel di dalam <head>.
 * Dipasang pada hook wp_head prioritas tinggi (2) agar aktif otomatis di seluruh tipe halaman:
 * Front Page, Pages, Single Posts, Category/Tag Archives, Search, 404, dan seluruh Custom Post Types.
 * Guard statis menjamin tidak pernah terjadi double-tracking.
 */
function fds_render_tracking_head_scripts(): void {
    static $rendered = false;
    if ($rendered || is_admin()) {
        return;
    }
    $rendered = true;

    $cfg        = function_exists(__NAMESPACE__ . '\\fds_get_tracking_config') ? fds_get_tracking_config() : [];
    $can_track  = fds_should_render_tracking_scripts();

    // Site Kit by Google = sumber utama tag dasar. Bila modulnya aktif, tema tidak memuat tag yang sama
    // (event lead dari resources/js/app.js tetap terkirim lewat fungsi gtag milik Site Kit).
    $sk_ga4     = fds_sitekit_handles('analytics-4');
    $sk_gtm     = fds_sitekit_handles('tagmanager');
    $sk_ads     = fds_sitekit_handles('ads');

    $ga4_id     = ($can_track && !$sk_ga4) ? fds_get_ga4_measurement_id() : '';
    $gtm_raw    = ($can_track && !$sk_gtm) ? strtoupper(trim((string) ($cfg['gtm_id'] ?? ''))) : '';
    $gtm_id     = ($gtm_raw !== '' && preg_match('/^GTM-[A-Z0-9]{4,16}$/', $gtm_raw)) ? $gtm_raw : '';
    $gads_raw   = $can_track ? strtoupper(trim((string) ($cfg['gads_id'] ?? ''))) : '';
    $gads_id    = ($gads_raw !== '' && preg_match('/^AW-[A-Z0-9]{6,16}$/', $gads_raw)) ? $gads_raw : '';
    $gads_label = $can_track ? trim((string) ($cfg['gads_label'] ?? '')) : '';
    $meta_px    = $can_track ? trim((string) ($cfg['meta_pixel_id'] ?? '')) : '';

    $payload = [
        'ga4_id'        => $ga4_id,
        'gtm_id'        => $gtm_id,
        'gads_id'       => $gads_id,
        'gads_label'    => $gads_label,
        'meta_pixel_id' => $meta_px,
        'tracking_on'   => $can_track,
        'ga4_source'    => $sk_ga4 ? 'sitekit' : ($ga4_id !== '' ? 'theme' : ''),
    ];

    echo "\n    <script data-no-optimize=\"1\" data-no-minify=\"1\">window.dataLayer = window.dataLayer || []; window.fdsTrackingConfig = "
        . wp_json_encode($payload) . ";</script>\n";

    if (!$can_track) {
        return;
    }

    if ($gtm_id !== '') {
        echo "    <!-- Google Tag Manager -->\n";
        echo "    <script data-no-optimize=\"1\" data-no-minify=\"1\">(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',"
            . wp_json_encode($gtm_id) . ");</script>\n";
    }

    // ID Ads tetap ada di payload untuk event konversi; tag Ads hanya dimuat tema bila Site Kit tidak memuatnya.
    $load_gads = $gads_id !== '' && !$sk_ads;

    if ($ga4_id !== '' || $load_gads) {
        $gtag_primary = $ga4_id !== '' ? $ga4_id : $gads_id;
        echo "    <!-- Google tag (gtag.js) -->\n";
        echo '    <script data-no-optimize="1" data-no-minify="1" async src="https://www.googletagmanager.com/gtag/js?id='
            . rawurlencode($gtag_primary) . "\"></script>\n";
        echo "    <script data-no-optimize=\"1\" data-no-minify=\"1\">\n";
        echo "      window.dataLayer = window.dataLayer || [];\n";
        echo "      function gtag(){dataLayer.push(arguments);}\n";
        echo "      gtag('js', new Date());\n";
        if ($ga4_id !== '') {
            echo "      gtag('config', " . wp_json_encode($ga4_id) . ");\n";
        }
        if ($load_gads) {
            echo "      gtag('config', " . wp_json_encode($gads_id) . ");\n";
        }
        echo "    </script>\n";
    }

    if ($meta_px !== '') {
        echo "    <script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init',"
            . wp_json_encode($meta_px) . ");fbq('track','PageView');</script>\n";
    }
}
add_action('wp_head', __NAMESPACE__ . '\\fds_render_tracking_head_scripts', 2);

/**
 * Render GTM <noscript> tepat setelah <body> (hanya saat tracking aktif & GTM ID valid).
 */
function fds_render_tracking_body_noscript(): void {
    static $done = false;
    if ($done || !fds_should_render_tracking_scripts() || fds_sitekit_handles('tagmanager')) {
        return;
    }
    $cfg     = function_exists(__NAMESPACE__ . '\\fds_get_tracking_config') ? fds_get_tracking_config() : [];
    $gtm_raw = strtoupper(trim((string) ($cfg['gtm_id'] ?? '')));
    if ($gtm_raw === '' || !preg_match('/^GTM-[A-Z0-9]{4,16}$/', $gtm_raw)) {
        return;
    }
    $done = true;
    echo '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id='
        . rawurlencode($gtm_raw) . '" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>' . "\n";
}
add_action('wp_body_open', __NAMESPACE__ . '\\fds_render_tracking_body_noscript', 1);
