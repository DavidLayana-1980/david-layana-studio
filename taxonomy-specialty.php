<?php

/**
 * Plantilla de archivo por Especialidad (/especialidad/<slug>/) — custom-studio
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$current_term = get_queried_object();
$term_name    = ($current_term instanceof \WP_Term) ? $current_term->name : 'Especialidad';
$term_slug    = ($current_term instanceof \WP_Term) ? $current_term->slug : '';
$term_id      = ($current_term instanceof \WP_Term) ? $current_term->term_id : 0;
$term_tech    = $term_id > 0 ? trim((string) get_term_meta($term_id, '_specialty_tech', true)) : '';
$term_empty   = $term_id > 0 ? trim((string) get_term_meta($term_id, '_specialty_empty_note', true)) : '';
if ($term_empty === '' && $current_term instanceof \WP_Term && trim($current_term->description) !== '') {
    $term_empty = $current_term->description;
}
if ($term_empty === '') {
    $term_empty = 'Área de servicio activa. Próximamente se publicarán casos de estudio documentados para esta especialidad.';
}

$specialties  = studio_get_specialties(false);
$work_url     = get_post_type_archive_link('work') ?: home_url('/work/');
$contact_page = get_page_by_path('contact');
$contact_url  = $contact_page ? get_permalink($contact_page) : home_url('/contact/');
?>

<main id="main-content" class="blog-main-wrapper archive-work-main">
    <header class="blog-header-section">
        <a href="<?php echo esc_url($work_url); ?>" class="back-link" data-transition-label="Work">← Todos los proyectos</a>
        <span class="label">( Especialidad<?php echo $term_tech !== '' ? ' · ' . esc_html($term_tech) : ''; ?> )</span>
        <h1 class="blog-main-title"><?php echo esc_html($term_name); ?></h1>

        <nav class="blog-categories-nav" aria-label="Explorar especialidades">
            <a href="<?php echo esc_url($work_url); ?>" class="cat-pill" data-transition-label="Work">Todos</a>
            <?php foreach ($specialties as $spec) :
                $is_current = ($spec['slug'] === $term_slug);
            ?>
                <a
                    href="<?php echo esc_url($spec['link']); ?>"
                    class="cat-pill<?php echo $is_current ? ' active' : ''; ?>"
                    <?php echo $is_current ? 'aria-current="page"' : ''; ?>
                    data-transition-label="<?php echo esc_attr($spec['title']); ?>">
                    <?php echo esc_html($spec['title']); ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </header>

    <section class="blog-list-section" aria-label="Casos de estudio en <?php echo esc_attr($term_name); ?>">
        <?php if (have_posts()) : ?>
            <div class="work-archive-table-head" aria-hidden="true">
                <span>Proyecto / Cliente</span>
                <span>Ubicación</span>
                <span>Servicios</span>
                <span class="text-right">Año</span>
            </div>

            <div class="blog-articles-list">
                <?php while (have_posts()) : the_post();
                    $post_id     = (int) get_the_ID();
                    $role        = (string) (get_post_meta($post_id, '_work_role', true) ?: 'Design & Development');
                    $location    = (string) (get_post_meta($post_id, '_work_location', true) ?: 'Ecuador');
                    $year        = (string) (get_post_meta($post_id, '_work_year', true) ?: get_the_date('Y'));
                    $preview_url = studio_get_work_preview_image($post_id);
                ?>
                    <article
                        class="blog-post-row<?php echo $preview_url !== '' ? ' js-preview-trigger' : ''; ?>"
                        data-preview-image="<?php echo esc_url($preview_url); ?>"
                        data-preview-title="<?php echo esc_attr(get_the_title()); ?>">
                        <a href="<?php the_permalink(); ?>" class="blog-post-link">
                            <div class="work-archive-row-grid">
                                <h2 class="blog-post-title work-archive-title"><?php the_title(); ?></h2>
                                <span class="blog-post-cat"><?php echo esc_html($location); ?></span>
                                <span class="blog-post-cat"><?php echo esc_html($role); ?></span>
                                <span class="blog-post-year text-right"><?php echo esc_html($year); ?> <span aria-hidden="true">↗</span></span>
                            </div>
                        </a>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else : ?>
            <div class="work-empty-card">
                <span class="work-empty-badge">Área de servicio activa · Casos en preparación</span>
                <p class="work-empty-note"><?php echo esc_html($term_empty); ?></p>
                <div class="work-empty-actions">
                    <a href="<?php echo esc_url($contact_url); ?>" class="btn-liquid btn-liquid--primary" data-transition-label="Contact">
                        Consultar sobre esta especialidad <span aria-hidden="true">↗</span>
                    </a>
                    <a href="<?php echo esc_url($work_url); ?>" class="btn-liquid" data-transition-label="Work">
                        Ver todos los casos publicados <span aria-hidden="true">↗</span>
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </section>

    <div class="modal-preview-wrapper" id="previewModal" aria-hidden="true">
        <div class="modal-preview-slider" id="previewSlider"></div>
    </div>
</main>

<?php
get_footer();