/**
 * Main JavaScript - Babajaga Portfolio
 *
 * @package Blocksy Child Theme
 * @since 1.0.0
 */
document.addEventListener('DOMContentLoaded', function () {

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
