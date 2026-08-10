<?php
/**
 * Template Part: Featured Work / Project Wall
 *
 * Sezione 2 della homepage - Project Wall editoriale (light mode).
 * Griglia asimmetrica CSS Grid: primo progetto full-width.
 * Contenuto minimale: immagine + titolo + meta (tipo/anno).
 *
 * Estratto evoluto da front-page.php per modularita'.
 *
 * @package BabaJaga-Lab
 * @since   1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
} ?>

<!-- ============================================
     2. FEATURED WORK - Project Wall (editoriale light)
     ============================================ -->

<section class="featured-work">
    <div class="featured-work-container container">

        <?php
        // Archive URL per CTA footer
        $archive_url = get_post_type_archive_link('portfolio');
        if (!$archive_url) {
            $archive_url = home_url('/progetti/');
        }
        ?>

        <header class="project-wall__header">
            <h2 class="project-wall__eyebrow">
                <span aria-hidden="true">&bull;</span>
                <span>Lavori selezionati</span>
            </h2>
        </header>

        <?php
        /**
         * Project Wall - WP_Query per 3 progetti featured.
         *
         * Media cascade (PHP sceglie UN solo livello):
         *   1. Featured image (WordPress nativo)
         *   2. Poster mockup (ACF project_preview_poster, solo se featured assente)
         *   3. Cover editoriale (solo titolo + label)
         *
         * ACF e opzionale. Se non attivo, usa dati nativi WP.
         */
        $progetti_query = new WP_Query([
            'post_type'      => 'portfolio',
            'posts_per_page' => 5,
            // Ordine manuale PM: menu_order ASC (numeri piu' bassi = prima),
            // fallback date DESC per progetti non ancora posizionati (menu_order = 0).
            // L'array orderby garantisce tiebreaker deterministico.
            'orderby'        => [
                'menu_order' => 'ASC',
                'date'       => 'DESC',
            ],
            'order'          => 'ASC',
            'no_found_rows'  => true,
        ]);

        $babajaga_acf_active = function_exists('get_field');

        if ($progetti_query->have_posts()) :
        ?>

            <?php $project_wall_count = (int) $progetti_query->post_count; ?>
            <div class="project-wall project-wall--count-<?php echo esc_attr((string) $project_wall_count); ?>">

                <?php
                $i = 0;
                while ($progetti_query->have_posts()) : $progetti_query->the_post();
                    $i++;

                    // Animazione USAL reveal: custom timeline (opacity + translate + scale leggero)
                    // No pipe finale = anima da valori specificati a stato originale.
                    // Delay scalare 0/90/180/270/360ms, capped a 360ms per evitare delay eccessivi.
                    $media_delay = min(($i - 1) * 90, 360);
                    $media_usal  = sprintf(
                        'line-[o+0 ty+12 s+0.96] duration-1200 delay-%d threshold-10 easing-[cubic-bezier(0.16,1,0.3,1)]',
                        $media_delay
                    );

                    // -- Dati progetto (meta minimale: tipo + anno) --
                    $anno = get_the_date('Y');
                    $tipo = '';

                    if ($babajaga_acf_active) {
                        $acf_anno = get_field('project_year');
                        if ($acf_anno && !is_array($acf_anno)) {
                            $anno = sanitize_text_field($acf_anno);
                        }
                        $acf_tipo = get_field('project_type');
                        if ($acf_tipo && !is_array($acf_tipo)) {
                            $tipo = sanitize_text_field($acf_tipo);
                        }
                    }

                    // Costruisci meta stringa: tipo / anno
                    $meta_parts = array_filter([$tipo, $anno]);
                    $meta_line  = implode(' / ', $meta_parts);

                    // -- Media cascade: poster ACF -> featured image -> editorial --
                    // Nei contesti card/lista (Project Wall) il poster ACF e' il visual
                    // dedicato e composto per il crop; la featured image diventa fallback.
                    // single-portfolio.php conserva invece la logica opposta.
                    $poster_url  = '';
                    $poster_html = '';
                    $media_level = 'editorial';

                    // PRIORITA' 1: Poster ACF project_preview_poster (visual card dedicato)
                    if ($babajaga_acf_active) {
                        $acf_poster = get_field('project_preview_poster');
                        if ($acf_poster) {
                            if (is_numeric($acf_poster)) {
                                // ACF restituisce ID immagine
                                $poster_html = wp_get_attachment_image(
                                    intval($acf_poster),
                                    '1536x1536',
                                    false,
                                    [
                                        'class'   => 'project-wall__image',
                                        'loading' => $i === 1 ? 'eager' : 'lazy',
                                        'alt'     => esc_attr(sprintf('Anteprima %s', get_the_title())),
                                        'sizes'   => '(min-width: 1024px) 70vw, (min-width: 768px) 50vw, 100vw',
                                    ]
                                );
                                if (!empty($poster_html)) {
                                    $media_level = 'poster';
                                }
                            } elseif (is_array($acf_poster)) {
                                // ACF restituisce array con ID e/o URL
                                if (!empty($acf_poster['ID'])) {
                                    $poster_html = wp_get_attachment_image(
                                        intval($acf_poster['ID']),
                                        '1536x1536',
                                        false,
                                        [
                                            'class'   => 'project-wall__image',
                                            'loading' => $i === 1 ? 'eager' : 'lazy',
                                            'alt'     => esc_attr(sprintf('Anteprima %s', get_the_title())),
                                            'sizes'   => '(min-width: 1024px) 70vw, (min-width: 768px) 50vw, 100vw',
                                        ]
                                    );
                                    if (!empty($poster_html)) {
                                        $media_level = 'poster';
                                    }
                                } elseif (!empty($acf_poster['url'])) {
                                    $poster_url = esc_url($acf_poster['url']);
                                    $media_level = 'poster';
                                }
                            } elseif (is_string($acf_poster) && filter_var($acf_poster, FILTER_VALIDATE_URL)) {
                                // ACF restituisce URL stringa
                                $poster_url = esc_url($acf_poster);
                                $media_level = 'poster';
                            }
                        }
                    }

                    // PRIORITA' 2: Featured image WordPress (fallback se poster assente/non valido)
                    if ($media_level === 'editorial' && has_post_thumbnail()) {
                        $media_level = 'image';
                    }

                ?>

                    <article class="project-wall__item">
                        <a href="<?php echo esc_url(get_permalink()); ?>" class="project-wall__link">
                            <div class="project-wall__media" data-usal="<?php echo esc_attr($media_usal); ?>">
                                <div class="project-wall__image-wrap">

                                <?php if ($media_level === 'poster' && !empty($poster_html)) : ?>
                                    <?php echo $poster_html; ?>

                                <?php elseif ($media_level === 'poster' && !empty($poster_url)) : ?>
                                    <img
                                        src="<?php echo esc_url($poster_url); ?>"
                                        alt="<?php echo esc_attr(sprintf('Anteprima %s', get_the_title())); ?>"
                                        loading="<?php echo $i === 1 ? 'eager' : 'lazy'; ?>"
                                        sizes="(min-width: 1024px) 70vw, (min-width: 768px) 50vw, 100vw"
                                        class="project-wall__image"
                                    >

                                <?php elseif ($media_level === 'image') : ?>
                                    <?php
                                    // Use a larger intermediate size for the editorial grid to reduce browser upscaling.
                                    $featured_image_size = $i === 1 ? 'full' : '1536x1536';
                                    the_post_thumbnail($featured_image_size, [
                                        'class'   => 'project-wall__image',
                                        'loading' => $i === 1 ? 'eager' : 'lazy',
                                        'alt'     => esc_attr(sprintf('Anteprima %s', get_the_title())),
                                        'sizes'   => '(min-width: 1024px) 70vw, (min-width: 768px) 50vw, 100vw',
                                    ]);
                                    ?>

                                <?php else : ?>
                                    <div class="editorial-cover">
                                        <span class="editorial-cover__title"><?php echo esc_html(get_the_title()); ?></span>
                                        <span class="editorial-cover__label">Progetto</span>
                                    </div>

                                <?php endif; ?>

                                </div>
                            </div>

                            <div class="project-wall__caption">
                                <h3 class="project-wall__title"><?php echo esc_html(get_the_title()); ?></h3>
                                <?php if (!empty($meta_line)) : ?>
                                    <p class="project-wall__meta"><?php echo esc_html($meta_line); ?></p>
                                <?php endif; ?>
                            </div>
                        </a>
                    </article>

                <?php endwhile; ?>

            </div>

            <div class="project-wall__footer" data-usal="fade-u duration-900 delay-150">
                <a href="<?php echo esc_url($archive_url); ?>" class="project-wall__cta">
                    Tutti i progetti realizzati <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

        <?php else : ?>

            <div class="project-wall__empty">
                <p class="paragraph testo--muto">Nuovi progetti in arrivo. Torna a trovarmi presto.</p>
            </div>

        <?php
        endif;
        wp_reset_postdata();
        ?>

    </div>
</section>