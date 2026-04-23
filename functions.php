<?php
/**
 * Functions.php - Babajaga Portfolio Child Theme
 */


if (!defined('ABSPATH')) { exit; }


require get_stylesheet_directory() . '/assets/inc/cpt-porfolio.php';


function babajaga_enqueue_assets() {
    $version = wp_get_theme()->get('Version');
    $uri = get_stylesheet_directory_uri();


    // CSS e JS — solo in front-page
    if (is_front_page()) {
        // 1. Splide CSS
        wp_enqueue_style(
            'splide-css',
            'https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide-core.min.css',
            array(),
            '4.1.4'
        );

        // 2. Design System
        wp_enqueue_style(
            'babajaga-design-system',
            $uri . '/assets/css/design-system.css',
            array('splide-css'),
            $version
        );

        // 3. Homepage CSS
        wp_enqueue_style(
            'babajaga-homepage',
            $uri . '/assets/css/homepage.css',
            array('babajaga-design-system'),
            $version
        );

        // 4. Splide JS
        wp_enqueue_script(
            'splide-js',
            'https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js',
            array(),
            '4.1.4',
            true
        );

        // 5. USAL JS (CSS incluso nel bundle)
        wp_enqueue_script(
            'usal-js',
            'https://cdn.usal.dev/latest',
            array(),
            null,
            true
        );

        // 6. Main JS — dipende da ENTRAMBI Splide e USAL
        wp_enqueue_script(
            'babajaga-main-js',
            $uri . '/assets/js/main.js',
            array('splide-js', 'usal-js'),
            $version,
            true
        );
    }
}


add_action('wp_enqueue_scripts', 'babajaga_enqueue_assets', 99);
