<?php
/**
 * Functions.php - Babajaga Portfolio Child Theme
 */


if (!defined('ABSPATH')) { exit; }


require get_stylesheet_directory() . '/assets/inc/cpt-porfolio.php';


/**
 * Helper per linkare pagine WordPress da slug con fallback.
 * Ritorna URL raw — usare esc_url() nel template al momento dell'output.
 *
 * @param string $slug          Slug della pagina (es. 'contatti').
 * @param string $fallback_path Path di fallback se la pagina non esiste (default '/').
 * @return string URL della pagina o fallback.
 */
function babajaga_page_link( $slug, $fallback_path = '/' ) {
    $page = get_page_by_path( $slug );

    if ( $page instanceof WP_Post ) {
        return get_permalink( $page );
    }

    return home_url( $fallback_path );
}


function babajaga_enqueue_assets() {
    $version = wp_get_theme()->get('Version');
    $uri = get_stylesheet_directory_uri();

    // CSS e JS — solo in front-page
    if (is_front_page()) {
        // 0. Google Fonts — Manrope (body/display) + Azeret Mono (accent/meta)
        // Self-host da valutare a fine redesign per privacy/performance
        wp_enqueue_style(
            'babajaga-google-fonts',
            'https://fonts.googleapis.com/css2?family=Azeret+Mono:wght@400;500;600&family=Manrope:wght@400;500;600;700;800&display=swap',
            array(),
            null
        );

        // 1. Design System — dipende dai font per ordine di stampa
        wp_enqueue_style(
            'babajaga-design-system',
            $uri . '/assets/css/design-system.css',
            array('babajaga-google-fonts'),
            $version
        );

        // 3. Homepage CSS
        wp_enqueue_style(
            'babajaga-homepage',
            $uri . '/assets/css/homepage.css',
            array('babajaga-design-system'),
            $version
        );

        // 4. Custom Cursor CSS — dipende da homepage (tokens + base)
        wp_enqueue_style(
            'babajaga-custom-cursor',
            $uri . '/assets/css/components/custom-cursor.css',
            array('babajaga-homepage'),
            $version
        );

        // 2. USAL JS (CSS incluso nel bundle)
        wp_enqueue_script(
            'usal-js',
            'https://cdn.usal.dev/latest',
            array(),
            null,
            true
        );

        // 3. Main JS — dipende solo da USAL
        wp_enqueue_script(
            'babajaga-main-js',
            $uri . '/assets/js/main.js',
            array('usal-js'),
            $version,
            true
        );

        // 5. Custom Cursor JS — enhancement desktop-only, footer
        wp_enqueue_script(
            'babajaga-custom-cursor',
            $uri . '/assets/js/custom-cursor.js',
            array(),
            $version,
            true
        );
    }

    // CSS — Pagina Servizi
    if (is_page('servizi')) {
        // 0. Google Fonts — Manrope (body/display) + Azeret Mono (accent/meta)
        // Self-host da valutare a fine redesign per privacy/performance
        wp_enqueue_style(
            'babajaga-google-fonts',
            'https://fonts.googleapis.com/css2?family=Azeret+Mono:wght@400;500;600&family=Manrope:wght@400;500;600;700;800&display=swap',
            array(),
            null
        );

        wp_enqueue_style(
            'babajaga-design-system',
            $uri . '/assets/css/design-system.css',
            array('babajaga-google-fonts'),
            $version
        );

        wp_enqueue_style(
            'babajaga-services',
            $uri . '/assets/css/services.css',
            array('babajaga-design-system'),
            $version
        );

        // Custom Cursor CSS — dipende dal CSS specifico servizi
        wp_enqueue_style(
            'babajaga-custom-cursor',
            $uri . '/assets/css/components/custom-cursor.css',
            array('babajaga-services'),
            $version
        );

        // Custom Cursor JS — enhancement desktop-only, footer
        wp_enqueue_script(
            'babajaga-custom-cursor',
            $uri . '/assets/js/custom-cursor.js',
            array(),
            $version,
            true
        );
    }

    // CSS — Portfolio (archive + single) senza USAL
    if (is_post_type_archive('portfolio') || is_singular('portfolio')) {
        // 0. Google Fonts — Manrope (body/display) + Azeret Mono (accent/meta)
        // Self-host da valutare a fine redesign per privacy/performance
        wp_enqueue_style(
            'babajaga-google-fonts',
            'https://fonts.googleapis.com/css2?family=Azeret+Mono:wght@400;500;600&family=Manrope:wght@400;500;600;700;800&display=swap',
            array(),
            null
        );

        wp_enqueue_style(
            'babajaga-design-system',
            $uri . '/assets/css/design-system.css',
            array('babajaga-google-fonts'),
            $version
        );

        wp_enqueue_style(
            'babajaga-portfolio',
            $uri . '/assets/css/portfolio.css',
            array('babajaga-design-system'),
            $version
        );

        // Custom Cursor CSS — dipende dal CSS specifico portfolio
        wp_enqueue_style(
            'babajaga-custom-cursor',
            $uri . '/assets/css/components/custom-cursor.css',
            array('babajaga-portfolio'),
            $version
        );

        // Custom Cursor JS — enhancement desktop-only, footer
        wp_enqueue_script(
            'babajaga-custom-cursor',
            $uri . '/assets/js/custom-cursor.js',
            array(),
            $version,
            true
        );
    }
}


add_action('wp_enqueue_scripts', 'babajaga_enqueue_assets', 99);


/**
 * Render globale del custom cursor via wp_footer.
 * Il template part viene iniettato una sola volta su tutto il frontend.
 * L'attivazione effettiva (desktop-only, no touch, no reduced-motion)
 * e' gestita lato client dal CSS/JS dedicato.
 */
function babajaga_render_custom_cursor() {
    // Renderizza il markup solo dove i CSS/JS del cursor sono enqueueati.
    // Evita markup orfano su pagine fuori scope (404, search, blog, CPT terzi).
    if (
        !is_front_page()
        && !is_page('servizi')
        && !is_post_type_archive('portfolio')
        && !is_singular('portfolio')
    ) {
        return;
    }

    get_template_part('template-parts/ui/custom-cursor');
}
add_action('wp_footer', 'babajaga_render_custom_cursor', 5);
