<?php
/**
 * Archive Portfolio — Babajaga Lab
 * Template per archivio CPT portfolio (/progetti/)
 */
if (!defined('ABSPATH')) {
    exit;
}
?>

<?php get_header(); ?>

<main id="main" class="site-main">

<!-- ============================================
     1. ARCHIVE HERO
     ============================================ -->
<section class="archive-hero">
    <div class="container">
        <div class="archive-hero__inner">
            <hr class="archive-hero__rule" aria-hidden="true">
            <p class="archive-hero__eyebrow">
                <span aria-hidden="true">&bull;</span>
                <span>Progetti</span>
            </p>
            <h1 class="archive-hero__title">Lavori selezionati</h1>
        </div>
    </div>
</section>

<!-- ============================================
     2. ARCHIVE GRID — Lista progetti
     ============================================ -->
<section class="archive-projects">
    <div class="container">

        <?php
        $babajaga_acf_active = function_exists('get_field');
        $project_index = 0;

        if (have_posts()) :
        ?>

            <div class="archive-projects__grid">

                <?php
                while (have_posts()) : the_post();

                    // -- Dati progetto (con fallback senza ACF) --
                    $anno    = get_the_date('Y');
                    $summary = has_excerpt() ? get_the_excerpt() : '';
                    $stack   = '';
                    $tipo    = '';

                    if ($babajaga_acf_active) {
                        $acf_anno = get_field('project_year');
                        if ($acf_anno && !is_array($acf_anno)) {
                            $anno = sanitize_text_field($acf_anno);
                        }
                        $acf_tipo = get_field('project_type');
                        if ($acf_tipo && !is_array($acf_tipo)) {
                            $tipo = sanitize_text_field($acf_tipo);
                        }
                        $acf_stack = get_field('project_stack');
                        if ($acf_stack && !is_array($acf_stack)) {
                            $stack = sanitize_text_field($acf_stack);
                        }
                        $acf_summary = get_field('project_summary');
                        if ($acf_summary && !is_array($acf_summary)) {
                            $summary = sanitize_textarea_field($acf_summary);
                        }
                    }

                    // Trimming summary: max 20 parole per layout compatto
                    if (!empty($summary)) {
                        $summary = wp_trim_words(wp_strip_all_tags($summary), 20, '...');
                    }

                    // Meta stringa: tipo · anno
                    // Stack chips separati se contiene virgole
                    $chips = [];
                    $stack_in_meta = $stack;
                    if (!empty($stack)) {
                        $raw_chips = explode(',', $stack);
                        if (count($raw_chips) > 1) {
                            foreach ($raw_chips as $chip) {
                                $chip = trim($chip);
                                if (!empty($chip)) {
                                    $chips[] = $chip;
                                }
                            }
                            $chips = array_slice($chips, 0, 4);
                            $stack_in_meta = '';
                        }
                    }

                    // Redesign minimale: meta solo tipo + anno (stack resta nei dettagli single)
                    $meta_parts = array_filter([$tipo, $anno]);
                    $meta_line  = implode(' · ', $meta_parts);
                    if (empty($meta_line)) {
                        $meta_line = $anno;
                    }

                    // -- Loading: eager solo primo progetto --
                    $loading_attr = ($project_index === 0) ? 'eager' : 'lazy';

                    // -- Media cascade: poster ACF -> featured image -> editorial --
                    // Nei contesti card/lista (archivio) il poster ACF e' il visual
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
                                $poster_html = wp_get_attachment_image(
                                    intval($acf_poster),
                                    '1536x1536',
                                    false,
                                    [
                                        'class'   => 'archive-project__image',
                                        'loading' => $loading_attr,
                                        'alt'     => esc_attr(sprintf('Anteprima %s', get_the_title())),
                                        'sizes'   => '(min-width: 1200px) 25vw, (min-width: 1024px) 33vw, (min-width: 768px) 50vw, 100vw',
                                    ]
                                );
                                if (!empty($poster_html)) {
                                    $media_level = 'poster';
                                }
                            } elseif (is_array($acf_poster)) {
                                if (!empty($acf_poster['ID'])) {
                                    $poster_html = wp_get_attachment_image(
                                        intval($acf_poster['ID']),
                                        '1536x1536',
                                        false,
                                        [
                                            'class'   => 'archive-project__image',
                                            'loading' => $loading_attr,
                                            'alt'     => esc_attr(sprintf('Anteprima %s', get_the_title())),
                                            'sizes'   => '(min-width: 1200px) 25vw, (min-width: 1024px) 33vw, (min-width: 768px) 50vw, 100vw',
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
                                $poster_url = esc_url($acf_poster);
                                $media_level = 'poster';
                            }
                        }
                    }

                    // PRIORITA' 2: Featured image WordPress (fallback se poster assente/non valido)
                    if ($media_level === 'editorial' && has_post_thumbnail()) {
                        $media_level = 'image';
                    }

                    // -- Titolo per aria-label --
                    $project_title = get_the_title();
                ?>

                    <article class="archive-project">
                        <a href="<?php echo esc_url(get_permalink()); ?>" aria-label="<?php echo esc_attr(sprintf('Vedi progetto %s', $project_title)); ?>">
                            <div class="archive-project__visual">
                                <?php if ($media_level === 'poster' && !empty($poster_html)) : ?>
                                    <?php echo $poster_html; ?>

                                <?php elseif ($media_level === 'poster' && !empty($poster_url)) : ?>
                                    <img
                                        src="<?php echo esc_url($poster_url); ?>"
                                        alt="<?php echo esc_attr(sprintf('Anteprima %s', $project_title)); ?>"
                                        loading="<?php echo esc_attr($loading_attr); ?>"
                                        sizes="(min-width: 1200px) 25vw, (min-width: 1024px) 33vw, (min-width: 768px) 50vw, 100vw"
                                        class="archive-project__image"
                                    >

                                <?php elseif ($media_level === 'image') : ?>
                                    <?php the_post_thumbnail('1536x1536', [
                                        'class'   => 'archive-project__image',
                                        'loading' => esc_attr($loading_attr),
                                        'alt'     => esc_attr(sprintf('Anteprima %s', $project_title)),
                                        'sizes'   => '(min-width: 1200px) 25vw, (min-width: 1024px) 33vw, (min-width: 768px) 50vw, 100vw',
                                    ]); ?>

                                <?php else : ?>
                                    <div class="editorial-cover">
                                        <span class="editorial-cover__title"><?php echo esc_html($project_title); ?></span>
                                        <span class="editorial-cover__label">Progetto</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </a>

                        <div class="archive-project__content">
                            <h2 class="archive-project__title">
                                <a href="<?php echo esc_url(get_permalink()); ?>"><?php echo esc_html($project_title); ?></a>
                            </h2>

                            <?php if (!empty($meta_line)) : ?>
                                <p class="archive-project__meta"><?php echo esc_html($meta_line); ?></p>
                            <?php endif; ?>

                        </div>
                    </article>

                <?php
                    $project_index++;
                endwhile;
                ?>

            </div>

            <?php
            // -- Paginazione --
            the_posts_pagination([
                'mid_size'  => 2,
                'prev_text' => '<span aria-hidden="true">&larr;</span> Precedenti',
                'next_text' => 'Successivi <span aria-hidden="true">&rarr;</span>',
            ]);
            ?>

        <?php else : ?>

            <div class="archive-projects__empty">
                <p class="paragraph testo--muto">Nuovi progetti in arrivo. Torna a trovarmi presto.</p>
            </div>

        <?php endif; ?>

    </div>
</section>

<!-- ============================================
     3. ARCHIVE CTA BAND — Dark collaboration
     ============================================ -->
<section class="archive-cta-band">
    <div class="container">
        <div class="archive-cta-band__inner">
            <h2 class="archive-cta-band__title">Hai qualcosa da costruire?</h2>
            <div class="archive-cta-band__right">
                <p class="archive-cta-band__text">Raccontami dove vuoi arrivare: capiamo insieme cosa serve, cosa evitare e quale strada ha pi&ugrave; senso.</p>
<a href="<?php echo esc_url(home_url('/#contatti')); ?>" class="archive-cta-band__cta btn--cta btn--cta--on-dark">
                    Collaboriamo <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </div>
</section>

</main>

<?php get_footer(); ?>
