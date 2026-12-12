<?php
/**
 * Caso de Estudio Individual (/work/<slug>/) — custom-studio
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$studio_name = (string) studio_get_option('brand_studio_name', 'David Layana — Web Studio');
$author_bio  = (string) studio_get_option('author_bio_work', 'Arquitectura web a medida, comercio electrónico B2B y automatizaciones con IA.');
$work_url    = get_post_type_archive_link('work') ?: home_url('/work/');

if (have_posts()) :
    while (have_posts()) :
        the_post();

        $post_id       = (int) get_the_ID();
        $client        = (string) (get_post_meta($post_id, '_work_client', true) ?: get_the_title());
        $role          = (string) (get_post_meta($post_id, '_work_role', true) ?: 'Design & Development');
        $location      = (string) (get_post_meta($post_id, '_work_location', true) ?: 'Ecuador');
        $year          = (string) (get_post_meta($post_id, '_work_year', true) ?: get_the_date('Y'));
        $live_url      = studio_sanitize_http_url((string) get_post_meta($post_id, '_work_live_url', true));
        $live_label    = trim((string) get_post_meta($post_id, '_work_live_label', true)) ?: 'Live site';
        $challenge     = trim((string) get_post_meta($post_id, '_work_challenge', true));
        $gallery_items = studio_get_work_gallery_items($post_id);
        $tags          = get_the_terms($post_id, 'work_tag');
        $thumb_id      = (int) get_post_thumbnail_id($post_id);
        $hero_img_url  = $thumb_id > 0 ? '' : (string) get_the_post_thumbnail_url($post_id, 'full');
?>

        <?php if ($live_url !== '') : ?>
            <a
                href="<?php echo esc_url($live_url); ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="live-site-orb-fixed"
                aria-label="<?php echo esc_attr($live_label . ' — ' . get_the_title() . ' (se abre en una nueva pestaña)'); ?>">
                <?php echo esc_html($live_label); ?> <span aria-hidden="true">↗</span>
            </a>
        <?php endif; ?>

        <main id="main-content" class="single-work-main">
            <article class="single-article-container single-work-container">
                <header class="article-hero-header work-hero-header">
                    <a href="<?php echo esc_url($work_url); ?>" class="back-link" data-transition-label="Work">
                        ← Volver a Work
                    </a>
                    <h1 class="article-main-title work-main-title"><?php the_title(); ?></h1>

                    <div class="work-meta-columns">
                        <div class="work-meta-col">
                            <span class="work-meta-label">Rol / Servicios</span>
                            <span class="work-meta-value"><?php echo esc_html($role); ?></span>
                        </div>
                        <div class="work-meta-col">
                            <span class="work-meta-label">Cliente</span>
                            <span class="work-meta-value"><?php echo esc_html($client); ?></span>
                        </div>
                        <div class="work-meta-col">
                            <span class="work-meta-label">Ubicación &amp; Año</span>
                            <span class="work-meta-value"><?php echo esc_html($location . ' © ' . $year); ?></span>
                        </div>
                    </div>
                </header>

                <!-- Imagen Destacada Principal (proporción panorámica íntegra, sin recorte) -->
                <?php if ($thumb_id > 0) : ?>
                    <figure class="work-featured-hero">
                        <?php
                        echo wp_get_attachment_image($thumb_id, 'full', false, [
                            'alt'           => get_the_title(),
                            'fetchpriority' => 'high',
                            'decoding'      => 'async',
                            'loading'       => 'eager',
                            'sizes'         => '(max-width: 1120px) 100vw, 1120px',
                        ]);
                        ?>
                    </figure>
                <?php elseif ($hero_img_url !== '') : ?>
                    <figure class="work-featured-hero">
                        <img
                            src="<?php echo esc_url($hero_img_url); ?>"
                            alt="<?php the_title_attribute(); ?>"
                            fetchpriority="high"
                            decoding="async">
                    </figure>
                <?php endif; ?>

                <!-- Resumen del Reto Técnico -->
                <?php if ($challenge !== '') : ?>
                    <section class="work-challenge-box" aria-label="Resumen del reto">
                        <span class="work-meta-label work-challenge-label">El Reto &amp; Decisiones de Arquitectura</span>
                        <p class="work-challenge-text"><?php echo nl2br(esc_html($challenge)); ?></p>
                    </section>
                <?php endif; ?>

                <!-- Contenido Principal -->
                <div class="article-content-flow">
                    <?php the_content(); ?>
                </div>

                <!-- Galería Secundaria en Grid de 2 Columnas ('_work_gallery') -->
                <?php if (!empty($gallery_items)) : ?>
                    <section class="work-secondary-grid" aria-label="Galería de capturas del proyecto">
                        <?php foreach ($gallery_items as $index => $item) :
                            $alt_text = $item['alt'] !== '' ? $item['alt'] : (get_the_title() . ' — Captura ' . ($index + 1));
                        ?>
                            <figure class="work-grid-item">
                                <?php if ($item['id'] > 0) : ?>
                                    <?php
                                    echo wp_get_attachment_image($item['id'], 'full', false, [
                                        'alt'      => $alt_text,
                                        'loading'  => 'lazy',
                                        'decoding' => 'async',
                                        'sizes'    => '(max-width: 768px) 100vw, 548px',
                                    ]);
                                    ?>
                                <?php else : ?>
                                    <img
                                        src="<?php echo esc_url($item['url']); ?>"
                                        alt="<?php echo esc_attr($alt_text); ?>"
                                        loading="lazy"
                                        decoding="async"
                                        <?php echo !empty($item['is_external']) ? 'referrerpolicy="no-referrer"' : ''; ?>>
                                <?php endif; ?>
                            </figure>
                        <?php endforeach; ?>
                    </section>
                <?php endif; ?>

                <!-- Etiquetas Técnicas -->
                <?php if (!empty($tags) && !is_wp_error($tags)) : ?>
                    <div class="work-tags-list" aria-label="Tecnologías aplicadas">
                        <?php foreach ($tags as $tag) : ?>
                            <span class="work-tag-badge"><?php echo esc_html($tag->name); ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php
                $prev_work = get_previous_post();
                $next_work = get_next_post();
                if ($prev_work instanceof \WP_Post || $next_work instanceof \WP_Post) :
                ?>
                    <nav class="work-adjacent-nav" aria-label="Otros casos de estudio">
                        <div>
                            <?php if ($prev_work instanceof \WP_Post) : ?>
                                <a href="<?php echo esc_url((string) get_permalink($prev_work)); ?>" class="work-adjacent-link">
                                    <span class="work-meta-label">← Caso anterior</span>
                                    <strong><?php echo esc_html(get_the_title($prev_work)); ?></strong>
                                </a>
                            <?php endif; ?>
                        </div>
                        <div class="text-right">
                            <?php if ($next_work instanceof \WP_Post) : ?>
                                <a href="<?php echo esc_url((string) get_permalink($next_work)); ?>" class="work-adjacent-link">
                                    <span class="work-meta-label">Siguiente caso →</span>
                                    <strong><?php echo esc_html(get_the_title($next_work)); ?></strong>
                                </a>
                            <?php endif; ?>
                        </div>
                    </nav>
                <?php endif; ?>

                <footer class="article-footer-author">
                    <div class="author-box author-box--flex">
                        <div>
                            <span class="author-name"><?php echo esc_html($studio_name); ?></span>
                            <?php if ($author_bio !== '') : ?>
                                <p class="author-desc"><?php echo esc_html($author_bio); ?></p>
                            <?php endif; ?>
                        </div>
                        <?php get_template_part('template-parts/social-links', null, ['variant' => 'compact', 'aria_label' => 'Redes sociales de David Layana']); ?>
                    </div>
                </footer>
            </article>
        </main>

<?php
    endwhile;
endif;

get_footer();