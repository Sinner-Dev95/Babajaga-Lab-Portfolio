/**
 * Main JavaScript - Babajaga Portfolio
 *
 * @package Blocksy Child Theme
 * @since 1.0.0
 */
document.addEventListener('DOMContentLoaded', function () {

    // ================================
    // SPLIDE SLIDER
    // ================================
    const sliderEl = document.getElementById('progetti-slider');

    if (sliderEl) {
        const isDesktop = window.matchMedia('(min-width: 768px)').matches;

        const splide = new Splide('#progetti-slider', {
            type        : 'loop',
            perPage     : 1,
            perMove     : 1,
            gap         : 'var(--spazio-4)',
            padding     : isDesktop ? { right: '15%' } : { left: '0', right: '0' },
            autoplay    : false,
            interval    : 4000,
            pauseOnHover: true,
            pauseOnFocus: true,
            arrows      : true,
            pagination  : false,
            drag        : true,
            snap        : true,
            breakpoints : {
                767: {
                    focus   : 'center',
                    padding : { left: '0', right: '0' },
                },
            },
        }).mount();

        // Avvia autoplay dopo animazione USAL (fade-u 800ms + margine)
        setTimeout(() => {
            splide.Components.Autoplay.play();
        }, 1200);
    }

    // ================================
    // USAL — config (CDN auto-init)
    // ================================
    if (typeof USAL !== 'undefined') {
        USAL.config({
            defaults: {
                duration  : 900,
                threshold : 30,
                easing    : 'ease-out',
                blur      : false,
            },
            once: true
        });
    }

});
