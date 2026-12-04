<?php

/**
 * Template Name: Archive Work
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$archive_preview_media = [];
?>

<main class="blog-main-wrapper archive-work-main">
    <header class="blog-header-section">
        <span class="label">( Portafolio &amp; Arquitectura Digital )</span>
        <h1 class="blog-main-title">Creando productos digitales con criterio</h1>

        <!-- Filtro por Especialidad -->
        <nav class="blog-categories-nav" aria-label="Filtrar por especialidad">
            <button type="button" class="cat-pill active" data-category="all">Todos</button>
            <button type="button" class="cat-pill" data-category="desarrollo-web-ui-ux">Desarrollo Web &amp; UI/UX</button>
            <button type="button" class="cat-pill" data-category="agentes-ia-flujos-autonomos">Agentes IA &amp; Flujos</button>
            <button type="button" class="cat-pill" data-category="rendimiento-seo-tecnico">Rendimiento &amp; SEO</button>
        </nav>
    </header>

    <section class="blog-list-section">
        <?php if (have_posts()) : ?>
            <div class="work-archive-table-head" aria-hidden="true">
                <span>Proyecto / Cliente</span>
                <span>Ubicación</span>
                <span>Servicios</span>
                <span class="text-right">Año</span>
            </div>

            <div class="blog-articles-list">
                <?php while (have_posts()) : the_post();
                    $post_id     = get_the_ID();
                    $terms       = get_the_terms($post_id, 'specialty');
                    $spec_slugs  = (!empty($terms) && !is_wp_error($terms))
                        ? implode(' ', wp_list_pluck($terms, 'slug'))
                        : 'general';
                    $role        = get_post_meta($post_id, '_work_role', true) ?: 'Design & Development';
                    $location    = get_post_meta($post_id, '_work_location', true) ?: 'Ecuador';
                    $year        = get_post_meta($post_id, '_work_year', true) ?: get_the_date('Y');
                    $preview_url = studio_get_work_preview_image($post_id);

                    $media_idx = -1;
                    if ($preview_url !== '') {
                        $media_idx               = count($archive_preview_media);
                        $archive_preview_media[] = [
                            'url'   => $preview_url,
                            'title' => get_the_title(),
                        ];
                    }
                ?>
                    <article
                        class="blog-post-row<?php echo $preview_url !== '' ? ' js-preview-trigger' : ''; ?>"
                        data-cat="<?php echo esc_attr($spec_slugs); ?>"
                        data-media-idx="<?php echo esc_attr((string) $media_idx); ?>"
                        data-preview-image="<?php echo esc_url($preview_url); ?>"
                        data-preview-title="<?php echo esc_attr(get_the_title()); ?>">
                        <a href="<?php the_permalink(); ?>" class="blog-post-link">
                            <div class="work-archive-row-grid">
                                <h2 class="blog-post-title work-archive-title"><?php the_title(); ?></h2>
                                <span class="blog-post-cat"><?php echo esc_html((string) $location); ?></span>
                                <span class="blog-post-cat"><?php echo esc_html((string) $role); ?></span>
                                <span class="blog-post-year text-right"><?php echo esc_html((string) $year); ?> ↗</span>
                            </div>
                        </a>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else : ?>
            <p class="no-posts-msg">Aún no hay casos de estudio publicados. Añade el primero desde WordPress → Work.</p>
        <?php endif; ?>
    </section>

    <!-- Modal Flotante Preview para el Archivo de Proyectos -->
    <div class="modal-preview-wrapper" id="previewModal" aria-hidden="true">
        <div class="modal-preview-slider" id="previewSlider">
            <?php foreach ($archive_preview_media as $media) : ?>
                <div class="modal-media-item">
                    <img
                        src="<?php echo esc_url($media['url']); ?>"
                        alt="<?php echo esc_attr($media['title']); ?>"
                        loading="eager"
                        decoding="async">
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<?php
get_footer();
