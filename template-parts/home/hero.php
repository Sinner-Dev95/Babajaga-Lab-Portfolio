<?php

/**
 * Template Part: Hero Section
 *
 * Sezione 1 della homepage - Hero editoriale manifesto.
 * Titolo BABAJAGA LAB. + badge Torino/ruolo + bio e link contatto.
 * Estratto da front-page.php per modularita'.
 *
 * @package BabaJaga-Lab
 * @since   1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
} ?>

<!-- ============================================
     1. HERO SECTION
     ============================================ -->

<?php
// Hero email: anti-scraping via antispambot() + escape su output (coerente con sezione Contatti)
$hero_email  = 'babajagalab.torino@gmail.com';
$hero_mailto = 'mailto:' . antispambot($hero_email);
?>

<section class="hero-section section--full">
    <div class="hero-section-container container">
        <hr class="hero--rule" aria-hidden="true">

        <h1 class="hero--title main--title">
            <span class="hero--title-line">NOT JUST</span>
            <span class="hero--title-line">A WEBSITE</span>
        </h1>

        <div class="hero--intro">
            <div class="hero--badge" aria-label="Torino web developer freelance">
                <span>TORINO</span>
                <span>WEB DEVELOPER FREELANCE</span>
            </div>

            <div class="hero--intro-content">
                <p class="hero--intro-text">Sono Marco Marraro, web developer freelance a Torino. Creo siti web, e-commerce e strumenti digitali per professionisti, attività locali e realtà indipendenti.</p>

                <nav class="hero--intro-links" aria-label="Link contatto e social">
                    <a class="hero--intro-link" href="<?php echo esc_url($hero_mailto); ?>">SCRIVIMI</a>
                    <a class="hero--intro-link" href="<?php echo esc_url('https://www.linkedin.com/in/marco-marraro-714673366/'); ?>" target="_blank" rel="noopener noreferrer">LINKEDIN</a>
                    <!-- INSTAGRAM: URL reale da approvare dal PM, struttura pronta:
                         <a class="hero--intro-link" href="..." target="_blank" rel="noopener noreferrer">INSTAGRAM</a> -->
                </nav>
            </div>
        </div>
    </div>
</section>