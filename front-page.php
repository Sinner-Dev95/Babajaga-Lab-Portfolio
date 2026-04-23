<?php
if (!defined('ABSPATH')) {
    exit;
} ?>

<?php get_header(); ?>

<!-- ============================================
     1. HERO SECTION
     ============================================ -->

<section class="hero-section section--full">
    <div class="hero-section-container container">
        <h1 class="main--title">
            <span class="hero--span--accent hero--letter">B</span><span class="hero--text">ABA</span><span class="hero--span--accent hero--letter">J</span><span class="hero--text">AGA-LAB.</span>
        </h1>

        <p class="hero--subtitle">Sviluppo Web &amp; Architetture Digitali</p>

        <p class="payoff">Progettazione ecosistemi digitali performanti, scalabili e con un design moderno studiato per <span class="hero--span--accent">convertire.</span></p>

        <a href="<?php echo esc_url(get_permalink(get_page_by_path('contatti'))); ?>" class="btn--cta">Contattami</a>
    </div>
</section>

<!-- ============================================
     2. FEATURED WORK (Splide Slider)
     ============================================ -->

<section class="featured-work">
    <div class="featured-work-container container">

        <header class="section--header">
            <h2 class="secondary--title">Progetti in Evidenza</h2>
            <nav class="featured-work-nav">
                <a href="<?php echo esc_url(get_post_type_archive_link('portfolio')); ?>" class="btn--link">Vedi tutti</a>
            </nav>
        </header>

        <div class="splide" id="progetti-slider" role="group" aria-label="Progetti in Evidenza"
            data-usal="fade-u duration-900 delay-150">
            <div class="splide__track">
                <ul class="splide__list">

                    <?php
                    $progetti_query = new WP_Query([
                        'post_type'      => 'portfolio',
                        'posts_per_page' => 5,
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                        'no_found_rows'  => true,
                    ]);

                    if ($progetti_query->have_posts()) :
                        while ($progetti_query->have_posts()) : $progetti_query->the_post();
                    ?>
                            <li class="splide__slide">
                                <article class="progetto--card">
                                    <div class="progetto--info">
                                        <h3 class="progetto--titolo"><?php the_title(); ?></h3>
                                        <a href="<?php the_permalink(); ?>" class="progetto--link">
                                            Vedi progetto <span class="icona--freccia">&rarr;</span>
                                        </a>
                                    </div>
                                    <div class="progetto--immagine">
                                        <?php the_post_thumbnail('large'); ?>
                                    </div>
                                </article>
                            </li>
                    <?php
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>

                </ul>
            </div>

            <div class="splide__arrows slider--controls">
                <button class="splide__arrow splide__arrow--prev btn--prev" aria-label="Progetto precedente">
                    <span class="icona--freccia">&larr;</span> Precedente
                </button>
                <button class="splide__arrow splide__arrow--next btn--next" aria-label="Progetto successivo">
                    Successivo <span class="icona--freccia">&rarr;</span>
                </button>
            </div>

        </div>

    </div>
</section>

<!-- ============================================
     COSA REALIZZO
     ============================================ -->

<section class="cosa-realizzo">
    <div class="container">
        <div class="section--header" data-usal="fade-u duration-900">
            <h2 class="secondary--title">Servizi</h2>
            <nav>
                <a href="<?php echo esc_url(get_permalink(get_page_by_path('servizi'))); ?>" class="btn--link">Scopri di pi&ugrave;</a>
            </nav>
        </div>
        <div class="grid--1">
            <div class="grid-item" data-usal="fade-u duration-1100">
                <?php echo wp_get_attachment_image(57, 'thumbnail', false, [
                    'alt'         => 'Sviluppo WordPress ed E-Commerce su misura',
                    'class'       => 'grid-icon',
                ]); ?>
                <hr class="linea--separatrice">
                <h3>WordPress & E-Commerce</h3>
                <p class="paragraph">Siti veloci, sicuri e su misura. Sviluppo temi child, integrazioni WooCommerce e architetture pensate per crescere &mdash; senza dipendere da plugin inutili.</p>
            </div>
            <div class="grid-item" data-usal="fade-u duration-1100 delay-250">
                <?php echo wp_get_attachment_image(56, 'thumbnail', false, [
                    'alt'         => 'Realizzazione Landing Page ad alta conversione',
                    'class'       => 'grid-icon',
                ]); ?>
                <hr class="linea--separatrice">
                <h3>Landing Page</h3>
                <p class="paragraph">Una pagina che converte non si improvvisa. Studio layout, gerarchia visiva e copy per trasformare i visitatori in clienti &mdash; con performance al top su ogni dispositivo.</p>
            </div>
            <div class="grid-item" data-usal="fade-u duration-1100 delay-500">
                <?php echo wp_get_attachment_image(59, 'thumbnail', false, [
                    'alt'         => 'Progettazione Brand Identity e identità visiva',
                    'class'       => 'grid-icon',
                ]); ?>
                <hr class="linea--separatrice">
                <h3>Brand Identity</h3>
                <p class="paragraph">Logo, palette colori, tipografia e materiali grafici su misura. Definisco l'identit&agrave; visiva del tuo brand da zero &mdash; coerente, riconoscibile e pronta per ogni canale, dal web alla stampa.</p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     COME LAVORO
     ============================================ -->

<section class="come-lavoro">
    <div class="container">
        <div class="section--header" data-usal="fade-u duration-900">
            <h2 class="secondary--title">Work Flow</h2>
            <nav>
                <a href="<?php echo esc_url(get_permalink(get_page_by_path('servizi'))); ?>" class="btn--link">Scopri di pi&ugrave;</a>
            </nav>
        </div>

        <div class="grid--1">
            <div class="grid-item" data-usal="fade-u duration-1100">
                <span class="grid-item--numero">01</span>
                <hr class="linea--separatrice">
                <h3>UI/UX con Figma</h3>
                <p class="paragraph">Prima di scrivere una riga di codice, progetto wireframe, prototipi e design system in Figma. Ogni scelta visiva ha una ragione &mdash; niente &egrave; lasciato al caso.</p>
            </div>
            <div class="grid-item" data-usal="fade-u duration-1100 delay-250">
                <span class="grid-item--numero">02</span>
                <hr class="linea--separatrice">
                <h3>Sviluppo Custom</h3>
                <p class="paragraph">Niente page builder, niente scorciatoie. Codice pulito, temi child su misura e architetture pensate per durare &mdash; veloci, sicure e facili da mantenere.</p>
            </div>
            <div class="grid-item" data-usal="fade-u duration-1100 delay-500">
                <span class="grid-item--numero">03</span>
                <hr class="linea--separatrice">
                <h3>Elementor Pro</h3>
                <p class="paragraph">Quando il progetto richiede velocit&agrave; senza sacrificare la qualit&agrave;, uso Elementor Pro per costruire layout flessibili e facilmente gestibili dal cliente.</p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     OTTIMIZZAZIONE & SEO
     ============================================ -->

<section class="ottimizzazione-seo">
    <div class="container">
        <div class="section--header" data-usal="fade-u duration-900">
            <h2 class="secondary--title">Ottimizzazione & SEO</h2>
            <nav>
                <a href="<?php echo esc_url(get_permalink(get_page_by_path('servizi'))); ?>" class="btn--link">Scopri di pi&ugrave;</a>
            </nav>
        </div>

        <div class="grid--1">
            <div class="grid-item" data-usal="fade-u duration-1100">
                <hr class="linea--separatrice">
                <h3>SEO Tecnico</h3>
                <p class="paragraph">Velocit&agrave;, Core Web Vitals, struttura semantica e markup ottimizzato. Costruisco siti pensati per rankare &mdash; non solo per essere belli.</p>
            </div>
            <div class="grid-item" data-usal="fade-u duration-1100 delay-250">
                <hr class="linea--separatrice">
                <h3>Manutenzione</h3>
                <p class="paragraph">Aggiornamenti, backup automatici, monitoraggio della sicurezza. Il tuo sito rimane sempre veloce, protetto e funzionante &mdash; senza che tu debba pensarci.</p>
            </div>
            <div class="grid-item" data-usal="fade-u duration-1100 delay-500">
                <hr class="linea--separatrice">
                <h3>Consulenza</h3>
                <p class="paragraph">Hai un progetto in testa ma non sai da dove partire? Analizziamo insieme obiettivi, stack tecnologico e roadmap &mdash; cos&igrave; ogni decisione &egrave; consapevole.</p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     TECH STACK
     ============================================ -->

<section class="tech-stack">
    <div class="container">

        <div class="section--header" data-usal="fade-u duration-900">
            <h2 class="secondary--title">Tech Stack</h2>
            <nav>
                <a href="<?php echo esc_url(get_permalink(get_page_by_path('about'))); ?>" class="btn--link">Vedi tutto</a>
            </nav>
        </div>

        <?php
        $icons = [
            'html'      => 34,
            'css'       => 36,
            'js'        => 37,
            'php'       => 38,
            'scss'      => 39,
            'figma'     => 40,
            'wordpress' => 41,
            'elementor' => 42,
            'yoast'     => 43,
            'woo'       => 47,
            'rankmath'  => 52,
        ];

        $attr_tech = [
            'class' => 'tech-icon',
        ];
        ?>

        <table class="tech-table">
            <tbody>
                <tr data-usal="fade-l duration-900">
                    <th scope="row">CMS & Framework</th>
                    <td><?php echo wp_get_attachment_image($icons['wordpress'], 'thumbnail', false, array_merge($attr_tech, ['alt' => 'WordPress'])); ?> WordPress</td>
                    <td><?php echo wp_get_attachment_image($icons['php'], 'thumbnail', false, array_merge($attr_tech, ['alt' => 'PHP'])); ?> PHP</td>
                </tr>
                <tr data-usal="fade-l duration-900 delay-80">
                    <th scope="row">Frontend</th>
                    <td><?php echo wp_get_attachment_image($icons['html'], 'thumbnail', false, array_merge($attr_tech, ['alt' => 'HTML5'])); ?> HTML</td>
                    <td><?php echo wp_get_attachment_image($icons['css'], 'thumbnail', false, array_merge($attr_tech, ['alt' => 'CSS3'])); ?> CSS</td>
                    <td><?php echo wp_get_attachment_image($icons['scss'], 'thumbnail', false, array_merge($attr_tech, ['alt' => 'SCSS'])); ?> SCSS</td>
                    <td><?php echo wp_get_attachment_image($icons['js'], 'thumbnail', false, array_merge($attr_tech, ['alt' => 'JavaScript'])); ?> JavaScript</td>
                </tr>
                <tr data-usal="fade-l duration-900 delay-160">
                    <th scope="row">E-Commerce</th>
                    <td><?php echo wp_get_attachment_image($icons['woo'], 'thumbnail', false, array_merge($attr_tech, ['alt' => 'WooCommerce'])); ?> WooCommerce</td>
                </tr>
                <tr data-usal="fade-l duration-900 delay-240">
                    <th scope="row">Page Builder</th>
                    <td><?php echo wp_get_attachment_image($icons['elementor'], 'thumbnail', false, array_merge($attr_tech, ['alt' => 'Elementor Pro'])); ?> Elementor Pro</td>
                </tr>
                <tr data-usal="fade-l duration-900 delay-320">
                    <th scope="row">Design & Prototipazione</th>
                    <td><?php echo wp_get_attachment_image($icons['figma'], 'thumbnail', false, array_merge($attr_tech, ['alt' => 'Figma'])); ?> Figma</td>
                </tr>
                <tr data-usal="fade-l duration-900 delay-400">
                    <th scope="row">SEO</th>
                    <td><?php echo wp_get_attachment_image($icons['yoast'], 'thumbnail', false, array_merge($attr_tech, ['alt' => 'Yoast SEO'])); ?> Yoast</td>
                    <td><?php echo wp_get_attachment_image($icons['rankmath'], 'thumbnail', false, array_merge($attr_tech, ['alt' => 'RankMath SEO'])); ?> RankMath</td>
                    <td>SEO Tecnico</td>
                </tr>
            </tbody>
        </table>

    </div>
</section>

<!-- ============================================
     CHI SONO
     ============================================ -->

<section class="about">
    <div class="container">

        <div class="section--header" data-usal="fade-u duration-900">
            <h2 class="secondary--title" data-usal="fade-u duration-900">Chi Sono</h2>
        </div>

        <div class="about--content">

            <div class="about--foto-wrapper" data-usal="line-[o+0 b+1 tx+8|o+100 b+0 tx+0] duration-1100">
                <?php echo wp_get_attachment_image(51, 'large', false, [
                    'alt'   => 'Marco Marraro - Web Developer Freelance Torino',
                    'class' => 'about--foto'
                ]); ?>
            </div>

            <div class="about--testo" data-usal="fade-l duration-900 delay-200">
                <hr class="linea--separatrice">
                <p class="paragraph">
                    Marco Marraro, developer freelance a Torino e fondatore di Babajaga-Lab. Costruisco siti editoriali minimalisti ed e-commerce solidi con WordPress custom e Figma.
                </p>
                <p class="paragraph">
                    Dal concept al lancio: codice pulito, accessibile, ottimizzato. Ogni progetto racconta una storia digitale che funziona.
                </p>
                <a href="<?php echo esc_url(get_permalink(get_page_by_path('about'))); ?>" class="btn--cta">Scopri di pi&ugrave;</a>
            </div>

        </div>
    </div>
</section>

<!-- ============================================
     CONTATTI
     ============================================ -->

<section class="contatti">
    <div class="container">
        <div class="section--header" data-usal="fade-u duration-900">
            <h2 class="secondary--title">Contatti</h2>
        </div>
        <div data-usal="fade-u duration-900 delay-150">
            <?php echo do_shortcode('[forminator_form id="67"]'); ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>