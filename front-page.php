<?php
if (!defined('ABSPATH')) {
    exit;
} ?>

<?php get_header(); ?>

<main id="main" class="site-main">

<?php get_template_part('template-parts/home/hero'); ?>

<?php get_template_part('template-parts/home/featured-work'); ?>

<!-- ============================================
     SERVIZI - Lista editoriale
     ============================================ -->

<section id="servizi" class="services-list">
    <div class="services-list-container container">

        <header class="services-list__header">
            <h2 class="services-list__eyebrow">
                <span aria-hidden="true">&bull;</span>
                <span>Servizi</span>
            </h2>
        </header>

        <div class="services-list__items">

            <article class="services-list__item">
                <span class="services-list__number">01.</span>

                <div class="services-list__content">
                    <h3 class="services-list__title">Siti web</h3>
                </div>

                <p class="services-list__text">Siti chiari, veloci e facili da aggiornare per professionisti, attivit&agrave; locali e realt&agrave; indipendenti.</p>

                <img
                    class="services-list__arrow"
                    src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/icons/right-down.png'); ?>"
                    alt=""
                    aria-hidden="true"
                    loading="lazy"
                >
            </article>

            <article class="services-list__item">
                <span class="services-list__number">02.</span>

                <div class="services-list__content">
                    <h3 class="services-list__title">E-commerce</h3>
                </div>

                <p class="services-list__text">Cataloghi, schede prodotto, carrello e checkout pensati per vendere online senza complicare la gestione.</p>

                <img
                    class="services-list__arrow"
                    src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/icons/right-down.png'); ?>"
                    alt=""
                    aria-hidden="true"
                    loading="lazy"
                >
            </article>

            <article class="services-list__item">
                <span class="services-list__number">03.</span>

                <div class="services-list__content">
                    <h3 class="services-list__title">Strumenti digitali</h3>
                </div>

                <p class="services-list__text">Gestionale, dashboard e piccoli strumenti su misura per semplificare lavoro e processi interni.</p>

                <img
                    class="services-list__arrow"
                    src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/icons/right-down.png'); ?>"
                    alt=""
                    aria-hidden="true"
                    loading="lazy"
                >
            </article>

            <article class="services-list__item">
                <span class="services-list__number">04.</span>

                <div class="services-list__content">
                    <h3 class="services-list__title">Performance e continuit&agrave;</h3>
                </div>

                <p class="services-list__text">Ottimizzazione, manutenzione, SEO tecnica di base e supporto dopo il lancio.</p>

                <img
                    class="services-list__arrow"
                    src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/icons/right-down.png'); ?>"
                    alt=""
                    aria-hidden="true"
                    loading="lazy"
                >
            </article>

        </div>

    </div>
</section>

<!-- ============================================
     COME LAVORO - Metodo
     ============================================ -->

<section class="method-list">
    <div class="method-list-container container">

        <header class="home-section-heading">
            <p class="home-section-heading__kicker">
                <span aria-hidden="true">&bull;</span>
                <span>Metodo</span>
            </p>
            <h2 class="home-section-heading__title">Come lavoro</h2>
        </header>

        <div class="method-list__items">

            <article class="method-list__item" data-usal="fade-u duration-900">
                <span class="method-list__number" aria-hidden="true">01.</span>
                <div class="method-list__content">
                    <h3 class="method-list__heading">Capire</h3>
                    <p class="method-list__text">Capisco obiettivi, contenuti e vincoli reali del progetto prima di parlare di strumenti.</p>
                </div>
            </article>

            <article class="method-list__item" data-usal="fade-u duration-900 delay-100">
                <span class="method-list__number" aria-hidden="true">02.</span>
                <div class="method-list__content">
                    <h3 class="method-list__heading">Strutturare</h3>
                    <p class="method-list__text">Organizzo pagine, percorsi e priorit&agrave; prima di passare all&rsquo;interfaccia.</p>
                </div>
            </article>

            <article class="method-list__item" data-usal="fade-u duration-900 delay-200">
                <span class="method-list__number" aria-hidden="true">03.</span>
                <div class="method-list__content">
                    <h3 class="method-list__heading">Sviluppare</h3>
                    <p class="method-list__text">Costruisco il sito o lo strumento digitale con attenzione a gestione, velocit&agrave; e stabilit&agrave;.</p>
                </div>
            </article>

            <article class="method-list__item" data-usal="fade-u duration-900 delay-300">
                <span class="method-list__number" aria-hidden="true">04.</span>
                <div class="method-list__content">
                    <h3 class="method-list__heading">Lanciare e seguire</h3>
                    <p class="method-list__text">Test, pubblicazione, piccole correzioni e supporto dopo il lancio.</p>
                </div>
            </article>

        </div>

    </div>
</section>

<!-- ============================================
     TECH STACK
     ============================================ -->

<section class="tech-stack">
    <div class="container">

        <header class="home-section-heading" data-usal="fade-u duration-900">
            <p class="home-section-heading__kicker">
                <span aria-hidden="true">&bull;</span>
                <span>Stack</span>
            </p>
            <h2 class="home-section-heading__title">Tecnologie e strumenti</h2>
            <!-- Link About/Tech Stack temporaneamente disattivato -->
            <!-- <nav>
                <a href="<?php echo esc_url(babajaga_page_link('about', '/about/')); ?>" class="btn--link">Vedi tutto</a>
            </nav> -->
        </header>

        <?php
        $icons = [
            'html'      => 34,
            'css'       => 36,
            'js'        => 37,
            'php'       => 38,
            'scss'      => 39,
            'figma'     => 40,
            'wordpress' => 41,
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
                    <th scope="row">Sviluppo</th>
                    <td><?php echo wp_get_attachment_image($icons['wordpress'], 'thumbnail', false, array_merge($attr_tech, ['alt' => 'WordPress'])); ?> WordPress</td>
                    <td><?php echo wp_get_attachment_image($icons['php'], 'thumbnail', false, array_merge($attr_tech, ['alt' => 'PHP'])); ?> PHP</td>
                    <td><?php echo wp_get_attachment_image($icons['js'], 'thumbnail', false, array_merge($attr_tech, ['alt' => 'JavaScript'])); ?> JavaScript</td>
                </tr>
                <tr data-usal="fade-l duration-900 delay-80">
                    <th scope="row">Interfaccia</th>
                    <td><?php echo wp_get_attachment_image($icons['html'], 'thumbnail', false, array_merge($attr_tech, ['alt' => 'HTML5'])); ?> HTML</td>
                    <td><?php echo wp_get_attachment_image($icons['css'], 'thumbnail', false, array_merge($attr_tech, ['alt' => 'CSS3'])); ?> CSS</td>
                    <td><?php echo wp_get_attachment_image($icons['scss'], 'thumbnail', false, array_merge($attr_tech, ['alt' => 'SCSS'])); ?> SCSS</td>
                </tr>
                <tr data-usal="fade-l duration-900 delay-160">
                    <th scope="row">E-commerce</th>
                    <td><?php echo wp_get_attachment_image($icons['woo'], 'thumbnail', false, array_merge($attr_tech, ['alt' => 'WooCommerce'])); ?> WooCommerce</td>
                </tr>
                <tr data-usal="fade-l duration-900 delay-240">
                    <th scope="row">Design & SEO</th>
                    <td><?php echo wp_get_attachment_image($icons['figma'], 'thumbnail', false, array_merge($attr_tech, ['alt' => 'Figma'])); ?> Figma</td>
                    <td><?php echo wp_get_attachment_image($icons['rankmath'], 'thumbnail', false, array_merge($attr_tech, ['alt' => 'RankMath SEO'])); ?> RankMath</td>
                    <td>SEO tecnico</td>
                </tr>
            </tbody>
        </table>

    </div>
</section>

<!-- ============================================
     CHI SONO
     ============================================ -->

<section id="about" class="about">
    <div class="container">

        <header class="home-section-heading" data-usal="fade-u duration-900">
            <p class="home-section-heading__kicker">
                <span aria-hidden="true">&bull;</span>
                <span>About</span>
            </p>
            <h2 class="home-section-heading__title">Chi sono</h2>
        </header>

        <div class="about--content">

            <div class="about--foto-wrapper" data-usal="line-[o+0 b+1 tx+8|o+100 b+0 tx+0] duration-1100">
                <?php echo wp_get_attachment_image(
                    150,
                    'large',
                    false,
                    [
                        'class'   => 'about--foto',
                        'loading' => 'lazy',
                        'alt'     => esc_attr('Marco Marraro, web developer freelance a Torino'),
                    ]
                ); ?>
            </div>

            <div class="about--testo" data-usal="fade-l duration-900 delay-200">
                <hr class="linea--separatrice">
                <p class="paragraph">
                    Sono Marco Marraro, web developer freelance a Torino.
                </p>
                <p class="paragraph">
                    BabaJaga-Lab &egrave; il nome che uso per raccogliere il mio lavoro: siti web, e-commerce e strumenti digitali per professionisti, attivit&agrave; locali e realt&agrave; indipendenti.
                </p>
                <p class="paragraph">
                    Mi occupo di struttura, interfaccia e sviluppo, cercando soluzioni chiare, veloci e semplici da mantenere nel tempo.
                </p>
                <!-- CTA About temporaneamente disattivata -->
                <!-- <a href="<?php echo esc_url(babajaga_page_link('about', '/about/')); ?>" class="btn--cta">Scopri di pi&ugrave;</a> -->
            </div>

        </div>
    </div>
</section>

<!-- ============================================
     CONTATTI
     ============================================ -->

<section id="contatti" class="contatti">
    <div class="container">
        <header class="home-section-heading" data-usal="fade-u duration-900">
            <p class="home-section-heading__kicker">
                <span aria-hidden="true">&bull;</span>
                <span>Contatti</span>
            </p>
            <h2 class="home-section-heading__title">Scrivimi</h2>
        </header>
        <?php
        // Fallback email se Forminator o il form non sono disponibili
        $fallback_email  = 'babajagalab.torino@gmail.com';
        $fallback_mailto = 'mailto:' . antispambot($fallback_email);
        ?>

        <div data-usal="fade-u duration-900 delay-150">
            <?php if (shortcode_exists('forminator_form')) : ?>
                <?php echo do_shortcode('[forminator_form id="67"]'); ?>
            <?php else : ?>
                <p class="paragraph testo--muto">Il modulo non &egrave; disponibile al momento.</p>
                <p class="paragraph">
                    <a href="<?php echo esc_url($fallback_mailto); ?>" class="btn--cta">Scrivimi via email</a>
                </p>
                <p class="paragraph testo--muto">
                    Oppure copia l'indirizzo: <span><?php echo esc_html(antispambot($fallback_email)); ?></span>
                </p>
            <?php endif; ?>
        </div>
    </div>
</section>

</main>

<?php get_footer(); ?>
