<?php

/**
 * Página de Error 404 — custom-studio
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$work_url     = get_post_type_archive_link('work') ?: home_url('/work/');
$contact_page = get_page_by_path('contact');
$contact_url  = $contact_page ? get_permalink($contact_page) : home_url('/contact/');
?>

<main id="main-content" class="studio-page-main error-404-main">
    <div class="studio-page-container error-404-container">
        <span class="label">( Error 404 )</span>
        <h1 class="studio-hero-title">
            Esta página no está <em class="editorial-italic">disponible</em>.
        </h1>
        <p class="error-404-copy">
            El enlace que seguiste puede haber cambiado o ya no existir. Puedes regresar a la portada, explorar los casos de estudio o escribirme directamente.
        </p>
        <div class="about-cta-actions">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn-liquid btn-liquid--primary" data-transition-label="Home">
                Ir al inicio <span aria-hidden="true">↗</span>
            </a>
            <a href="<?php echo esc_url($work_url); ?>" class="btn-liquid" data-transition-label="Work">
                Ver casos de estudio <span aria-hidden="true">↗</span>
            </a>
            <a href="<?php echo esc_url($contact_url); ?>" class="btn-liquid" data-transition-label="Contact">
                Contacto <span aria-hidden="true">↗</span>
            </a>
        </div>
    </div>
</main>

<?php
get_footer();