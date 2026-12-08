<?php

/**
 * Archivo de Casos de Estudio (/work/) — custom-studio
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$specialties  = studio_get_specialties(false);
$work_kicker  = (string) studio_get_option('seo_work_kicker', '( Portafolio & Arquitectura Digital )');
$work_heading = (string) studio_get_option('seo_work_heading', 'Creando productos digitales con criterio');
$contact_page = get_page_by_path('contact');
$contact_url  = $contact_page ? get_permalink($contact_page) : home_url('/contact/');
?>

<main id="main-content" class="blog-main-wrapper archive-work-main">
    <header class="blog-header-section">
        <?php if ($work_kicker !== '') : ?>
            <span class="label"><?php echo esc_html($work_kicker); ?></span>
        <?php endif; ?>
        <h1 class="blog-main-title"><?php echo esc_html($work_heading); ?></h1>

        <!-- Filtro dinámico por Especialidad (mantiene áreas activas aunque aún no tengan casos publicados) -->
        <nav class="blog-categories-nav" aria-label="Filtrar casos de estudio por especialidad">
            <button type="button" class="cat-pill active" data-category="all" aria-pressed="true">Todos</button>
            <?php foreach ($specialties as $spec) : ?>
                <button
                    type="button"
                    class="cat-pill"
                    data-category="<?php echo esc_attr($spec['slug']); ?>"
                    data-empty-note="<?php echo esc_attr($spec['empty_note']); ?>"
                    aria-pressed="false">
                    <?php echo esc_html($spec['title']); ?>
                </button>
            <?php endforeach; ?>
        </nav>
    </header>

    <section class="blog-list-section" aria-label="Listado de proyectos">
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
                    $terms       = get_the_terms($post_id, 'specialty');
                    $spec_slugs  = (!empty($terms) && !is_wp_error($terms))
                        ? implode(' ', wp_list_pluck($terms, 'slug'))
                        : 'general';
                    $role        = (string) (get_post_meta($post_id, '_work_role', true) ?: 'Design & Development');
                    $location    = (string) (get_post_meta($post_id, '_work_location', true) ?: 'Ecuador');
                    $year        = (string) (get_post_meta($post_id, '_work_year', true) ?: get_the_date('Y'));
                    $preview_url = studio_get_work_preview_image($post_id);
                ?>
                    <article
                        class="blog-post-row<?php echo $preview_url !== '' ? ' js-preview-trigger' : ''; ?>"
                        data-cat="<?php echo esc_attr($spec_slugs); ?>"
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

            <!-- Estado vacío contextual cuando se filtra una especialidad en preparación -->
            <div class="filter-empty-state" id="filterEmptyState" role="status" aria-live="polite" hidden>
                <span class="work-empty-badge">Área de servicio activa · Casos en preparación</span>
                <p class="filter-empty-message" id="filterEmptyMessage">
                    Esta especialidad está activa y sus primeros casos de estudio documentados se publicarán próximamente.
                </p>
                <div class="work-empty-actions">
                    <a href="<?php echo esc_url($contact_url); ?>" class="btn-liquid btn-liquid--primary" data-transition-label="Contact">
                        Consultar sobre este servicio <span aria-hidden="true">↗</span>
                    </a>
                    <button type="button" class="btn-liquid js-reset-filter">
                        Ver todos los casos publicados
                    </button>
                </div>
            </div>

            <?php
            the_posts_pagination([
                'mid_size'  => 2,
                'prev_text' => '← Anteriores',
                'next_text' => 'Siguientes →',
                'class'     => 'studio-pagination',
            ]);
            ?>
        <?php else : ?>
            <div class="work-empty-card">
                <span class="work-empty-badge">Portafolio en actualización</span>
                <p class="work-empty-note">Los primeros casos de estudio se publicarán próximamente desde el panel de administración.</p>
                <div class="work-empty-actions">
                    <a href="<?php echo esc_url($contact_url); ?>" class="btn-liquid btn-liquid--primary" data-transition-label="Contact">
                        Hablemos de tu proyecto <span aria-hidden="true">↗</span>
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </section>

    <!-- Modal Flotante Preview (poblado bajo demanda solo en escritorio por assets/js/main.js) -->
    <div class="modal-preview-wrapper" id="previewModal" aria-hidden="true">
        <div class="modal-preview-slider" id="previewSlider"></div>
    </div>
</main>

<?php
get_footer();