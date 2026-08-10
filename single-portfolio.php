<?php
/**
 * Single Portfolio - Babajaga Lab
 * Template per singolo progetto CPT portfolio
 */
if (!defined('ABSPATH')) {
    exit;
}
?>

<?php get_header(); ?>

<main id="main" class="site-main">

<?php
if (have_posts()) :
while (have_posts()) : the_post();

    $babajaga_acf_active = function_exists('get_field');

    // -- Dati progetto --
    $anno    = get_the_date('Y');
    $summary = has_excerpt() ? get_the_excerpt() : '';
    $stack   = '';
    $tipo    = '';
    $live_url = '';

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
        $acf_live = get_field('project_live_url');
        if ($acf_live && !is_array($acf_live)) {
            $live_url = esc_url($acf_live);
        }
    }

    // -- Stack chips --
    $chips = [];
    if (!empty($stack)) {
        $raw_chips = explode(',', $stack);
        if (count($raw_chips) > 1) {
            foreach ($raw_chips as $chip) {
                $chip = trim($chip);
                if (!empty($chip)) {
                    $chips[] = $chip;
                }
            }
            $chips = array_slice($chips, 0, 6);
        }
    }

    // -- Palette --
    $palette_colors = [];
    if ($babajaga_acf_active) {
        $acf_palette = get_field('project_palette');
        if ($acf_palette && !is_array($acf_palette)) {
            $raw_colors = explode(',', $acf_palette);
            foreach ($raw_colors as $color) {
                $color = trim($color);
                if (preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $color)) {
                    $palette_colors[] = $color;
                }
            }
            $palette_colors = array_slice($palette_colors, 0, 5);
        }
    }

    // -- Focus --
    $focus_items = [];
    if ($babajaga_acf_active) {
        $acf_focus = get_field('project_focus');
        if ($acf_focus && !is_array($acf_focus)) {
            $raw_focus = explode("\n", $acf_focus);
            foreach ($raw_focus as $item) {
                $item = trim($item);
                if (!empty($item)) {
                    $focus_items[] = sanitize_text_field($item);
                }
            }
            $focus_items = array_slice($focus_items, 0, 6);
        }
    }

    // -- Media cascade: featured image -> poster -> editorial --
    $poster_url  = '';
    $poster_html = '';
    $media_level = 'editorial';

    // PRIORITA' 1: Featured image WordPress
    if (has_post_thumbnail()) {
        $media_level = 'image';
    }

    // PRIORITA' 2: Poster ACF (solo se featured image assente)
    if ($media_level === 'editorial' && $babajaga_acf_active) {
        $acf_poster = get_field('project_preview_poster');
        if ($acf_poster) {
            if (is_numeric($acf_poster)) {
                $poster_html = wp_get_attachment_image(
                    intval($acf_poster),
                    '1536x1536',
                    false,
                    [
                        'class'   => 'single-project-poster__image',
                        'loading' => 'eager',
                        'alt'     => esc_attr(sprintf('Poster %s', get_the_title())),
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
                            'class'   => 'single-project-poster__image',
                            'loading' => 'eager',
                            'alt'     => esc_attr(sprintf('Poster %s', get_the_title())),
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

    // -- Contenuto editor --
    $post_content = get_the_content();
    $has_content  = !empty(trim($post_content));

    // -- Eyebrow: tipo + anno --
    $eyebrow_parts = array_filter([$tipo, $anno]);
    $eyebrow_line  = implode(' / ', $eyebrow_parts);

    // -- Archive URL --
    $archive_url = get_post_type_archive_link('portfolio');
    if (!$archive_url) {
        $archive_url = home_url('/progetti/');
    }

    // -- Contatti URL --
$contatti_url = home_url('/#contatti');
?>

<!-- ============================================
     SINGLE HERO (light editoriale)
     ============================================ -->
<section class="single-project-hero">
    <div class="container">
        <div class="single-project-hero__inner">
            <hr class="single-project-hero__rule" aria-hidden="true">

            <?php if (!empty($eyebrow_line)) : ?>
                <p class="single-project-hero__eyebrow">
                    <span aria-hidden="true">&bull;</span>
                    <span><?php echo esc_html($eyebrow_line); ?></span>
                </p>
            <?php endif; ?>

            <h1 class="single-project-hero__title"><?php echo esc_html(get_the_title()); ?></h1>

            <?php if (!empty($summary)) : ?>
                <p class="single-project-hero__summary"><?php echo esc_html($summary); ?></p>
            <?php endif; ?>

            <?php if (!empty($live_url)) : ?>
                <a href="<?php echo esc_url($live_url); ?>" class="single-project-hero__live" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr(sprintf('Visita il sito live di %s', get_the_title())); ?>">
                    Visita il sito <span aria-hidden="true">&rarr;</span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ============================================
     SINGLE POSTER
     ============================================ -->
<section class="single-project-poster">
    <div class="container">
        <div class="single-project-poster__wrap">

            <?php if ($media_level === 'poster' && !empty($poster_html)) : ?>
                <?php echo $poster_html; ?>

            <?php elseif ($media_level === 'poster' && !empty($poster_url)) : ?>
                <img
                    src="<?php echo esc_url($poster_url); ?>"
                    alt="<?php echo esc_attr(sprintf('Poster %s', get_the_title())); ?>"
                    class="single-project-poster__image"
                >

            <?php elseif ($media_level === 'image') : ?>
                <?php the_post_thumbnail('1536x1536', [
                    'class'   => 'single-project-poster__image',
                    'loading' => 'eager',
                    'alt'     => esc_attr(sprintf('Poster %s', get_the_title())),
                ]); ?>

            <?php else : ?>
                <div class="editorial-cover">
                    <span class="editorial-cover__title"><?php echo esc_html(get_the_title()); ?></span>
                    <span class="editorial-cover__label">Progetto</span>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>

<!-- ============================================
     SINGLE DETAILS - Info progetto
     ============================================ -->
<?php
// Costruisci details solo se almeno un campo esiste
// Redesign minimale: palette esclusa dal render (logica $palette_colors resta per retrocompatibilita')
$has_details = !empty($tipo) || !empty($anno) || !empty($stack) || !empty($focus_items);

if ($has_details) :
?>
<section class="project-details">
    <div class="container">
        <hr class="project-details__divider" aria-hidden="true">
        <div class="project-details__grid">

            <?php if (!empty($tipo)) : ?>
                <div class="project-detail">
                    <span class="project-detail__label">Tipo</span>
                    <span class="project-detail__value"><?php echo esc_html($tipo); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($anno)) : ?>
                <div class="project-detail">
                    <span class="project-detail__label">Anno</span>
                    <span class="project-detail__value"><?php echo esc_html($anno); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($stack)) : ?>
                <div class="project-detail">
                    <span class="project-detail__label">Stack</span>
                    <?php if (!empty($chips)) : ?>
                        <div class="project-detail__chips">
                            <?php foreach ($chips as $chip) : ?>
                                <span class="project-detail__chip"><?php echo esc_html($chip); ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php else : ?>
                        <span class="project-detail__value"><?php echo esc_html($stack); ?></span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($focus_items)) : ?>
                <div class="project-detail">
                    <span class="project-detail__label">Focus</span>
                    <ul class="project-detail__focus">
                        <?php foreach ($focus_items as $item) : ?>
                            <li><?php echo esc_html($item); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================
     SINGLE CONTENT - Editor o fallback ACF
     ============================================ -->
<?php if ($has_content) : ?>
<section class="project-content">
    <div class="container">
        <hr class="project-content__divider" aria-hidden="true">
        <div class="project-content__body">
            <?php the_content(); ?>
        </div>
    </div>
</section>
<?php elseif (!empty($summary) || !empty($focus_items)) : ?>
<section class="project-content">
    <div class="container">
        <hr class="project-content__divider" aria-hidden="true">
        <div class="project-content__fallback">

            <?php if (!empty($summary)) : ?>
                <div class="project-content__section">
                    <h2 class="project-content__section-title">In breve</h2>
                    <p class="project-content__section-body"><?php echo esc_html($summary); ?></p>
                </div>
            <?php endif; ?>

            <?php if (!empty($focus_items)) : ?>
                <div class="project-content__section">
                    <h2 class="project-content__section-title">Cosa ho curato</h2>
                    <ul class="project-detail__focus">
                        <?php foreach ($focus_items as $item) : ?>
                            <li><?php echo esc_html($item); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================
     SINGLE CTA BAND
     ============================================ -->
<section class="project-cta-band">
    <div class="container">
        <h2 class="project-cta-band__title">Hai un progetto simile?</h2>
        <div class="project-cta-band__actions">
            <a href="<?php echo esc_url($contatti_url); ?>" class="project-cta-band__link project-cta-band__link--primary">
                Scrivimi <span aria-hidden="true">&rarr;</span>
            </a>
            <?php if (!empty($live_url)) : ?>
                <a href="<?php echo esc_url($live_url); ?>" class="project-cta-band__link project-cta-band__link--live" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr(sprintf('Visita il sito live di %s', get_the_title())); ?>">
                    Visita il sito <span aria-hidden="true">&rarr;</span>
                </a>
            <?php endif; ?>
            <a href="<?php echo esc_url($archive_url); ?>" class="project-cta-band__link project-cta-band__link--secondary">
                Tutti i progetti <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</section>

<?php
endwhile;
endif;
?>

</main>

<?php get_footer(); ?>
