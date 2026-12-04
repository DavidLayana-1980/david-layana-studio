<?php

/**
 * Template Name: Front Page
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<!-- Preloader interactivo con saludos internacionales -->
<div class="preloader-overlay" id="preloader" aria-hidden="true">
    <div class="preloader-content">
        <span class="preloader-dot"></span>
        <span class="preloader-word" id="preloaderText">Hello</span>
    </div>
</div>

<main>
    <!-- Hero Section Principal (única sección con fondo gris #8c8f94) -->
    <section class="hero-section">
        <div class="hero-container">
            <!-- Píldora de Ubicación con Ciudad -->
            <div class="hero-location-pill">
                <span class="loc-text" id="userLocation">Located<br>in Ecuador</span>
                <div class="globe-icon" aria-hidden="true">
                    <svg class="globe-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="2" y1="12" x2="22" y2="12"></line>
                        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                    </svg>
                </div>
            </div>

            <!-- Columna derecha: Flecha y Rol -->
            <div class="hero-role-wrap">
                <div class="hero-arrow" aria-hidden="true">↘</div>
                <h2 class="hero-role">Freelance<br>Designer &amp; Developer</h2>
            </div>

            <!-- Retrato Central -->
            <div class="hero-portrait-wrapper">
                <img
                    src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/profile.png"
                    alt="David Layana"
                    class="hero-portrait">
            </div>
        </div>

        <!-- Marquesina Tipográfica Gigante -->
        <div class="hero-slider-wrap" aria-hidden="true">
            <div class="hero-slider" id="heroSlider">
                <p class="slider-text">David Layana — Web Studio — David Layana — Web Studio — </p>
                <p class="slider-text">David Layana — Web Studio — David Layana — Web Studio — </p>
            </div>
        </div>
    </section>

    <!-- Showcase de Servicios y Proyectos -->
    <?php get_template_part('template-parts/services-showcase'); ?>
</main>

<?php
get_footer();
