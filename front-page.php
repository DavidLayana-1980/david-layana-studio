<?php

/**
 * Template Name: Front Page
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$enable_preloader = (bool) studio_get_option('enable_preloader', 1);
$portrait         = studio_get_portrait_data('hero');
$loc_line1        = trim((string) studio_get_option('hero_location_line1', 'Located'));
$loc_line2        = trim((string) studio_get_option('hero_location_line2', 'in Ecuador'));
$studio_location  = trim((string) studio_get_option('studio_location', 'Guayaquil, Ecuador'));
$role_line1       = (string) studio_get_option('hero_role_line1', 'Freelance');
$role_line2       = (string) studio_get_option('hero_role_line2', 'Designer & Developer');
$marquee_text     = (string) studio_get_option('hero_marquee_text', 'David Layana — Web Studio — David Layana — Web Studio — ');
$studio_name      = (string) studio_get_option('brand_studio_name', 'David Layana — Web Studio');

// Fallback inicial completo con Ciudad + País antes de la detección en vivo
$loc_city_line    = $loc_line2;
$loc_country_line = '';

if ($studio_location !== '' && strpos($studio_location, ',') !== false) {
    $loc_parts = array_values(array_filter(array_map('trim', explode(',', $studio_location, 2))));
    if (count($loc_parts) === 2 && ($loc_line2 === '' || stripos($loc_line2, ',') === false)) {
        $loc_city_line    = 'in ' . $loc_parts[0] . ',';
        $loc_country_line = $loc_parts[1];
    }
}
?>

<?php if ($enable_preloader) : ?>
    <!-- Preloader interactivo con saludos internacionales -->
    <div class="preloader-overlay" id="preloader" aria-hidden="true">
        <div class="preloader-content">
            <span class="preloader-dot"></span>
            <span class="preloader-word" id="preloaderText">Hello</span>
        </div>
    </div>
<?php endif; ?>

<main id="main-content">
    <!-- Hero Section Principal (única sección con fondo gris #8c8f94) -->
    <section class="hero-section" aria-label="Presentación">
        <div class="hero-container">
            <!-- Píldora de Ubicación (ciudad + país detectados en vivo con fallback seguro) -->
            <?php if ($loc_line1 !== '' || $loc_city_line !== '') : ?>
                <div class="hero-location-pill">
                    <span
                        class="loc-text"
                        id="userLocation"
                        data-location-prefix="<?php echo esc_attr($loc_line1 !== '' ? $loc_line1 : 'Located'); ?>">
                        <?php echo esc_html($loc_line1 !== '' ? $loc_line1 : 'Located'); ?>
                        <?php if ($loc_city_line !== '') : ?>
                            <br><?php echo esc_html($loc_city_line); ?>
                        <?php endif; ?>
                        <?php if ($loc_country_line !== '') : ?>
                            <br><?php echo esc_html($loc_country_line); ?>
                        <?php endif; ?>
                    </span>
                    <div class="globe-icon" aria-hidden="true">
                        <svg class="globe-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" focusable="false">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="2" y1="12" x2="22" y2="12"></line>
                            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                        </svg>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Columna derecha: Flecha y Rol (H1 semántico con prefijo de marca accesible) -->
            <div class="hero-role-wrap">
                <div class="hero-arrow" aria-hidden="true">↘</div>
                <h1 class="hero-role">
                    <span class="sr-only"><?php echo esc_html($studio_name); ?> — </span>
                    <?php echo esc_html($role_line1); ?>
                    <?php if ($role_line2 !== '') : ?>
                        <br><?php echo esc_html($role_line2); ?>
                    <?php endif; ?>
                </h1>
            </div>

            <!-- Retrato Central -->
            <div class="hero-portrait-wrapper">
                <img
                    src="<?php echo esc_url($portrait['url']); ?>"
                    alt="<?php echo esc_attr($portrait['alt']); ?>"
                    width="<?php echo esc_attr((string) $portrait['width']); ?>"
                    height="<?php echo esc_attr((string) $portrait['height']); ?>"
                    fetchpriority="high"
                    decoding="async"
                    class="hero-portrait">
            </div>
        </div>

        <!-- Marquesina Tipográfica Gigante -->
        <?php if ($marquee_text !== '') : ?>
            <div class="hero-slider-wrap" aria-hidden="true">
                <div class="hero-slider" id="heroSlider">
                    <p class="slider-text"><?php echo esc_html($marquee_text); ?></p>
                    <p class="slider-text"><?php echo esc_html($marquee_text); ?></p>
                </div>
            </div>
        <?php endif; ?>
    </section>

    <!-- Showcase de Servicios y Proyectos -->
    <?php get_template_part('template-parts/services-showcase'); ?>
</main>

<?php
get_footer();