<?php

/**
 * Template Name: Single Work
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

if (have_posts()) :
    while (have_posts()) :
        the_post();
        $post_id      = get_the_ID();
        $client       = get_post_meta($post_id, '_work_client', true) ?: get_the_title();
        $role         = get_post_meta($post_id, '_work_role', true) ?: 'Design & Development';
        $location     = get_post_meta($post_id, '_work_location', true) ?: 'Ecuador';
        $year         = get_post_meta($post_id, '_work_year', true) ?: get_the_date('Y');
        $live_url     = (string) get_post_meta($post_id, '_work_live_url', true);
        $challenge    = (string) get_post_meta($post_id, '_work_challenge', true);
        $gallery_urls = studio_get_work_gallery_urls($post_id);
        $tags         = get_the_terms($post_id, 'work_tag');
        $hero_img_url = get_the_post_thumbnail_url($post_id, 'full');
        if (!$hero_img_url && has_post_thumbnail($post_id)) {
            $hero_img_url = wp_get_attachment_url((int) get_post_thumbnail_id($post_id));
        }
?>

        <?php if ($live_url !== '') : ?>
            <a href="<?php echo esc_url($live_url); ?>" target="_blank" rel="noopener noreferrer" class="live-site-orb-fixed">
                Live site ↗
            </a>
        <?php endif; ?>

        <main class="single-work-main">
            <article class="single-article-container single-work-container">
                <header class="article-hero-header work-hero-header">
                    <a href="<?php echo esc_url(get_post_type_archive_link('work') ?: home_url('/work/')); ?>" class="back-link">
                        ← Volver a Work
                    </a>
                    <h1 class="article-main-title work-main-title"><?php the_title(); ?></h1>

                    <div class="work-meta-columns">
                        <div class="work-meta-col">
                            <span class="work-meta-label">Rol / Servicios</span>
                            <span class="work-meta-value"><?php echo esc_html((string) $role); ?></span>
                        </div>
                        <div class="work-meta-col">
                            <span class="work-meta-label">Cliente</span>
                            <span class="work-meta-value"><?php echo esc_html((string) $client); ?></span>
                        </div>
                        <div class="work-meta-col">
                            <span class="work-meta-label">Ubicación &amp; Año</span>
                            <span class="work-meta-value"><?php echo esc_html($location . ' © ' . $year); ?></span>
                        </div>
                    </div>
                </header>

                <!-- Imagen Destacada Principal -->
                <?php if ($hero_img_url) : ?>
                    <figure class="work-featured-hero">
                        <img src="<?php echo esc_url((string) $hero_img_url); ?>" alt="<?php the_title_attribute(); ?>">
                    </figure>
                <?php endif; ?>

                <!-- Resumen del Reto Técnico -->
                <?php if ($challenge !== '') : ?>
                    <section class="work-challenge-box">
                        <span class="work-meta-label work-challenge-label">El Reto &amp; Decisiones de Arquitectura</span>
                        <p class="work-challenge-text"><?php echo nl2br(esc_html($challenge)); ?></p>
                    </section>
                <?php endif; ?>

                <!-- Contenido Principal -->
                <div class="article-content-flow">
                    <?php the_content(); ?>
                </div>

                <!-- Galería Secundaria en Grid de 2 Columnas ('_work_gallery') -->
                <?php if (!empty($gallery_urls)) : ?>
                    <section class="work-secondary-grid" aria-label="Galería de capturas del proyecto">
                        <?php foreach ($gallery_urls as $index => $img_url) : ?>
                            <figure class="work-grid-item">
                                <img
                                    src="<?php echo esc_url($img_url); ?>"
                                    alt="<?php echo esc_attr(get_the_title() . ' — Captura ' . ($index + 1)); ?>"
                                    loading="lazy"
                                    decoding="async">
                            </figure>
                        <?php endforeach; ?>
                    </section>
                <?php endif; ?>

                <!-- Etiquetas Técnicas -->
                <?php if (!empty($tags) && !is_wp_error($tags)) : ?>
                    <div class="work-tags-list">
                        <?php foreach ($tags as $tag) : ?>
                            <span class="work-tag-badge"><?php echo esc_html($tag->name); ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <footer class="article-footer-author">
                    <div class="author-box">
                        <span class="author-name">David Layana — Web Studio</span>
                        <p class="author-desc">Arquitectura web a medida, comercio electrónico B2B y automatizaciones con IA.</p>
                    </div>
                </footer>
            </article>
        </main>

<?php
    endwhile;
endif;

get_footer();
