<?php
/**
 * Template Name: Pagina Servizi
 * Slug: servizi
 *
 * Babajaga Lab — Pagina servizi dedicata.
 * Funziona sia come page template assignabile, sia automaticamente per slug 'servizi'.
 */
if (!defined('ABSPATH')) {
    exit;
}
?>

<?php get_header(); ?>

<main id="main" class="site-main">

<!-- ============================================
     1. HERO SERVIZI
     ============================================ -->
<section class="services-hero">
    <div class="container">
        <div class="services-hero__inner">
            <hr class="services-hero__rule" aria-hidden="true">
            <p class="services-hero__eyebrow">Servizi</p>
            <h1 class="services-hero__title">Siti, interfacce e strumenti digitali costruiti con criterio.</h1>
            <p class="services-hero__intro">Parto da una domanda semplice: cosa deve fare davvero questo progetto? Da l&igrave; scelgo struttura, design e tecnologia senza aggiungere pi&ugrave; complessit&agrave; del necessario.</p>
        </div>
    </div>
</section>

<!-- ============================================
     2. LISTA SERVIZI — 7 servizi estesi
     ============================================ -->
<section class="services-list">
    <div class="container">
        <div class="services-list__grid">

            <!-- 01. Siti web su misura -->
            <div class="services-list__item">
                <svg class="service-icon" aria-hidden="true" focusable="false" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="6" width="40" height="36" rx="3"/><line x1="4" y1="14" x2="44" y2="14"/><circle cx="9" cy="10" r="1" fill="currentColor"/><circle cx="14" cy="10" r="1" fill="currentColor"/><rect x="8" y="19" width="14" height="7" rx="1"/><rect x="26" y="19" width="14" height="7" rx="1"/><line x1="8" y1="31" x2="40" y2="31"/><line x1="8" y1="35" x2="32" y2="35"/></svg>
                <hr class="services-list__divider">
                <div class="services-list__body">
                    <h2 class="services-list__title">Siti web su misura</h2>
                    <p class="services-list__copy">Creo siti web su misura: strutture chiare, veloci e facili da mantenere. Non semplici pagine, ma strumenti pensati per aiutare un progetto a crescere.</p>
                </div>
            </div>

            <!-- 02. E-commerce e cataloghi digitali -->
            <div class="services-list__item">
                <svg class="service-icon" aria-hidden="true" focusable="false" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 18h20l-2 22H16z"/><path d="M18 18v-4a6 6 0 0 1 12 0v4"/><line x1="22" y1="28" x2="26" y2="28"/><line x1="22" y1="33" x2="28" y2="33"/></svg>
                <hr class="services-list__divider">
                <div class="services-list__body">
                    <h2 class="services-list__title">E-commerce e cataloghi digitali</h2>
                    <p class="services-list__copy">Progetto esperienze d'acquisto pensate per guidare la scelta, ridurre gli attriti e rendere pi&ugrave; semplice la gestione quotidiana.</p>
                </div>
            </div>

            <!-- 03. Interfacce UI/UX -->
            <div class="services-list__item">
                <svg class="service-icon" aria-hidden="true" focusable="false" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="6" width="18" height="12" rx="2"/><rect x="26" y="6" width="18" height="5" rx="1"/><rect x="26" y="15" width="18" height="3" rx="1"/><rect x="4" y="22" width="40" height="20" rx="2"/><path d="M18 30l4 4-4 4"/></svg>
                <hr class="services-list__divider">
                <div class="services-list__body">
                    <h2 class="services-list__title">Interfacce UI/UX</h2>
                    <p class="services-list__copy">Disegno interfacce dove la forma segue la funzione. Semplifico flussi complessi per renderli pi&ugrave; intuitivi, leggibili e facili da usare.</p>
                </div>
            </div>

            <!-- 04. Applicazioni web e prototipi -->
            <div class="services-list__item">
                <svg class="service-icon" aria-hidden="true" focusable="false" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="4" width="36" height="24" rx="3"/><circle cx="18" cy="36" r="3"/><circle cx="30" cy="36" r="3"/><line x1="18" y1="28" x2="18" y2="33"/><line x1="30" y1="28" x2="30" y2="33"/><line x1="21" y1="36" x2="27" y2="36"/><circle cx="16" cy="14" r="2" fill="currentColor"/><circle cx="32" cy="14" r="2" fill="currentColor"/><line x1="18" y1="14" x2="30" y2="14"/><circle cx="24" cy="22" r="2" fill="currentColor"/><line x1="16" y1="16" x2="22" y2="20"/><line x1="32" y1="16" x2="26" y2="20"/></svg>
                <hr class="services-list__divider">
                <div class="services-list__body">
                    <h2 class="services-list__title">Applicazioni web e prototipi</h2>
                    <p class="services-list__copy">Quando un progetto richiede logica, integrazioni o interazione avanzata, costruisco prototipi e strumenti web pensati per mettere ordine nella complessit&agrave;.</p>
                </div>
            </div>

            <!-- 05. Landing page e percorsi di conversione -->
            <div class="services-list__item">
                <svg class="service-icon" aria-hidden="true" focusable="false" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="8" y="4" width="32" height="6" rx="1"/><rect x="12" y="14" width="24" height="5" rx="1"/><rect x="16" y="23" width="16" height="5" rx="1"/><rect x="20" y="32" width="8" height="5" rx="1"/><line x1="24" y1="37" x2="24" y2="44"/><polyline points="20,40 24,44 28,40"/></svg>
                <hr class="services-list__divider">
                <div class="services-list__body">
                    <h2 class="services-list__title">Landing page</h2>
                    <p class="services-list__copy">Creo landing page con un obiettivo chiaro: messaggi mirati, percorsi guidati e una direzione precisa verso l'azione.</p>
                </div>
            </div>

            <!-- 06. Design system e sviluppo frontend -->
            <div class="services-list__item">
                <svg class="service-icon" aria-hidden="true" focusable="false" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="8" width="14" height="10" rx="2"/><rect x="4" y="22" width="14" height="10" rx="2"/><rect x="22" y="8" width="22" height="10" rx="2"/><rect x="22" y="22" width="10" height="10" rx="2"/><polyline points="36,32 40,37 36,42"/><polyline points="42,32 38,37 42,42"/></svg>
                <hr class="services-list__divider">
                <div class="services-list__body">
                    <h2 class="services-list__title">Design system e frontend</h2>
                    <p class="services-list__copy">Costruisco basi frontend solide, cos&igrave; un progetto pu&ograve; evolvere senza perdere ordine, coerenza o identit&agrave;.</p>
                </div>
            </div>

            <!-- 07. WordPress e CMS custom -->
            <div class="services-list__item">
                <svg class="service-icon" aria-hidden="true" focusable="false" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="40" height="40" rx="3"/><line x1="16" y1="4" x2="16" y2="44"/><rect x="6" y="8" width="8" height="3" rx="1"/><rect x="6" y="14" width="8" height="3" rx="1"/><rect x="6" y="20" width="8" height="3" rx="1"/><rect x="20" y="8" width="20" height="8" rx="1"/><rect x="20" y="20" width="10" height="6" rx="1"/><rect x="32" y="20" width="8" height="6" rx="1"/></svg>
                <hr class="services-list__divider">
                <div class="services-list__body">
                    <h2 class="services-list__title">WordPress e CMS custom</h2>
                    <p class="services-list__copy">Uso WordPress o CMS custom quando servono autonomia editoriale e gestione contenuti senza dipendenze inutili.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ============================================
     3. METODO DI LAVORO — 5 step
     ============================================ -->
<section class="services-method">
    <div class="container">
        <div class="services-method__header">
            <p class="services-method__eyebrow">Metodo</p>
            <h2 class="services-method__title">Dal problema al lancio</h2>
        </div>

        <div class="services-method__grid">
            <div class="services-method__step">
                <span class="services-method__number" aria-hidden="true">01</span>
                <hr class="services-method__divider">
                <h3 class="services-method__step-title">Chiarezza</h3>
                <p class="services-method__step-copy">Analizzo il problema, il pubblico e le necessit&agrave; reali del progetto prima di parlare di strumenti.</p>
            </div>

            <div class="services-method__step">
                <span class="services-method__number" aria-hidden="true">02</span>
                <hr class="services-method__divider">
                <h3 class="services-method__step-title">Struttura</h3>
                <p class="services-method__step-copy">Disegno la mappa del progetto: pagine, priorit&agrave; e percorsi. La chiarezza batte la complessit&agrave;.</p>
            </div>

            <div class="services-method__step">
                <span class="services-method__number" aria-hidden="true">03</span>
                <hr class="services-method__divider">
                <h3 class="services-method__step-title">Interfaccia</h3>
                <p class="services-method__step-copy">Progetto interfacce leggibili e coerenti, dove ogni elemento ha un ruolo preciso.</p>
            </div>

            <div class="services-method__step">
                <span class="services-method__number" aria-hidden="true">04</span>
                <hr class="services-method__divider">
                <h3 class="services-method__step-title">Sviluppo</h3>
                <p class="services-method__step-copy">Costruisco con strumenti su misura, evitando zavorra tecnica e scelte che potrebbero rallentare il progetto.</p>
            </div>

            <div class="services-method__step">
                <span class="services-method__number" aria-hidden="true">05</span>
                <hr class="services-method__divider">
                <h3 class="services-method__step-title">Lancio</h3>
                <p class="services-method__step-copy">Testo, rifinisco e pubblico il progetto, preparandolo al primo utilizzo reale.</p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     4. CTA FINALE — Dark band
     ============================================ -->
<section class="services-cta">
    <div class="container">
        <div class="services-cta__inner">
            <h2 class="services-cta__title">Hai qualcosa da costruire?</h2>
            <p class="services-cta__text">Raccontami dove vuoi arrivare: capiamo insieme cosa serve, cosa evitare e quale strada ha pi&ugrave; senso.</p>
            <a href="<?php echo esc_url(home_url('/#contatti')); ?>" class="services-cta__button btn--cta btn--cta--on-dark">
                Collaboriamo <span aria-hidden="true">→</span>
            </a>
        </div>
    </div>
</section>

</main>

<?php get_footer(); ?>
