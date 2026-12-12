<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

// Carga modular del tema
require_once get_template_directory() . '/inc/options.php';
require_once get_template_directory() . '/inc/cpt-work.php';
require_once get_template_directory() . '/inc/admin-settings.php';
require_once get_template_directory() . '/inc/contact-form.php';
require_once get_template_directory() . '/inc/seo.php';

// Limpieza básica de wp_head
add_action('init', static function (): void {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'rsd_link');
});

// Soporte del tema
add_action('after_setup_theme', static function (): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);

    // Escalado proporcional sin recorte duro para preservar capturas panorámicas completas
    add_image_size('work-hero', 1920, 0, false);
    add_image_size('work-preview', 760, 500, true);
});

// Asegurar soporte explícito para todos los formatos de imagen modernos y clásicos
add_filter('upload_mimes', static function (array $mimes): array {
    $mimes['jpg|jpeg|jpe'] = 'image/jpeg';
    $mimes['png']          = 'image/png';
    $mimes['gif']          = 'image/gif';
    $mimes['webp']         = 'image/webp';
    $mimes['avif']         = 'image/avif';

    return $mimes;
});

// Clases deterministas en <body>
add_filter('body_class', static function (array $classes): array {
    if (is_front_page()) {
        $classes[] = 'studio-front-page';
    } else {
        $classes[] = 'studio-dark-page';
    }

    if (is_home() && !is_front_page()) {
        $classes[] = 'blog-archive-body';
    }

    if (is_singular('post')) {
        $classes[] = 'single-article-body';
    }

    if (is_page('about') || is_page_template('page-about.php')) {
        $classes[] = 'studio-about-page';
    }

    if (is_page('contact') || is_page_template('page-contact.php')) {
        $classes[] = 'studio-contact-page';
    }

    if (is_404()) {
        $classes[] = 'studio-404-page';
    }

    return $classes;
});

/**
 * Helper: etiqueta de ruta actual para la cortinilla de transición GSAP.
 */
function studio_get_current_route_label(): string
{
    if (is_front_page()) {
        return 'Home';
    }
    if (is_404()) {
        return '404';
    }
    if (is_post_type_archive('work')) {
        return 'Work';
    }
    if (is_tax('specialty')) {
        $term = get_queried_object();
        return ($term instanceof \WP_Term) ? $term->name : 'Work';
    }
    if (is_singular('work')) {
        return wp_strip_all_tags(get_the_title()) ?: 'Work';
    }
    if (is_home() || is_category() || is_tag()) {
        return 'Blog';
    }
    if (is_singular('post')) {
        return 'Artículo';
    }
    if (is_page('about') || is_page_template('page-about.php')) {
        return 'About';
    }
    if (is_page('contact') || is_page_template('page-contact.php')) {
        return 'Contact';
    }

    return wp_strip_all_tags(get_the_title()) ?: 'David Layana';
}

/**
 * Helper: calcula tiempo estimado de lectura con soporte UTF-8 / español.
 */
function studio_estimate_read_time(string $content): int
{
    $plain = trim(wp_strip_all_tags($content));
    if ($plain === '') {
        return 1;
    }
    $words = preg_split('/\s+/u', $plain) ?: [];
    return max(1, (int) ceil(count($words) / 200));
}

/**
 * Helper: devuelve versión de archivo para cache-busting determinista.
 */
function studio_asset_version(string $relative_path): string
{
    $full_path = get_template_directory() . '/' . ltrim($relative_path, '/');
    if (file_exists($full_path)) {
        return (string) filemtime($full_path);
    }
    $theme = wp_get_theme();
    return (string) ($theme->get('Version') ?: '4.2.2');
}

// Enqueue de estilos y scripts (con cache-busting por filemtime)
add_action('wp_enqueue_scripts', static function (): void {
    wp_enqueue_style(
        'studio-helvetica-fallback',
        'https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300;1,9..40,400;1,9..40,500&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'studio-services',
        get_template_directory_uri() . '/assets/css/services.css',
        ['studio-helvetica-fallback'],
        studio_asset_version('assets/css/services.css')
    );
    wp_enqueue_style(
        'studio-blog',
        get_template_directory_uri() . '/assets/css/blog.css',
        ['studio-services'],
        studio_asset_version('assets/css/blog.css')
    );
    wp_enqueue_style(
        'studio-pages',
        get_template_directory_uri() . '/assets/css/pages.css',
        ['studio-blog'],
        studio_asset_version('assets/css/pages.css')
    );

    if (is_front_page() || is_post_type_archive('work') || is_tax('specialty')) {
        wp_enqueue_style(
            'studio-hover-preview',
            get_template_directory_uri() . '/assets/css/hover-preview.css',
            ['studio-pages'],
            studio_asset_version('assets/css/hover-preview.css')
        );
    }

    if (is_singular('work')) {
        wp_enqueue_style(
            'studio-work-single',
            get_template_directory_uri() . '/assets/css/work-single.css',
            ['studio-pages'],
            studio_asset_version('assets/css/work-single.css')
        );
    }

    wp_enqueue_script('gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', [], '3.12.5', true);
    wp_enqueue_script('gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', ['gsap'], '3.12.5', true);
    wp_enqueue_script('lenis', 'https://cdn.jsdelivr.net/npm/@studio-freight/lenis@1.0.42/dist/lenis.min.js', [], '1.0.42', true);
    wp_enqueue_script(
        'studio-main',
        get_template_directory_uri() . '/assets/js/main.js',
        ['gsap', 'gsap-scrolltrigger', 'lenis'],
        studio_asset_version('assets/js/main.js'),
        true
    );

    wp_localize_script('studio-main', 'studioConfig', [
        'timezone'        => (string) studio_get_option('studio_timezone', 'America/Guayaquil'),
        'enablePreloader' => (bool) studio_get_option('enable_preloader', 1),
    ]);
});