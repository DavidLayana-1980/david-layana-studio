<?php

/**
 * Header global unificado + Cortinilla Curva Elástica GSAP + Drawer Móvil — custom-studio
 */

if (!defined('ABSPATH')) {
    exit;
}

$is_front     = is_front_page();
$work_url     = get_post_type_archive_link('work') ?: home_url('/work/');
$posts_page   = (int) get_option('page_for_posts');
$blog_url     = $posts_page ? get_permalink($posts_page) : home_url('/blog/');
$about_page   = get_page_by_path('about');
$about_url    = $about_page ? get_permalink($about_page) : home_url('/about/');
$contact_page = get_page_by_path('contact');
$contact_url  = $contact_page ? get_permalink($contact_page) : home_url('/contact/');

$is_work_active    = is_post_type_archive('work') || is_singular('work') || is_tax('specialty');
$is_blog_active    = (is_home() && !$is_front) || is_singular('post') || is_category() || is_tag();
$is_about_active   = is_page('about') || is_page_template('page-about.php');
$is_contact_active = is_page('contact') || is_page_template('page-contact.php');

$route_label = studio_get_current_route_label();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?> data-page-label="<?php echo esc_attr($route_label); ?>">
    <?php wp_body_open(); ?>

    <!-- Overlay de Cortinilla con Domos Curvos Elásticos (Estilo Dennis Snellenberg) -->
    <div class="page-transition-overlay" id="pageTransition" aria-hidden="true">
        <div class="page-transition-curve page-transition-curve--top" id="pageTransitionCurveTop">
            <div class="page-transition-dome"></div>
        </div>

        <div class="page-transition-inner">
            <span class="page-transition-dot" aria-hidden="true"></span>
            <span class="page-transition-label" id="pageTransitionLabel"><?php echo esc_html($route_label); ?></span>
        </div>

        <div class="page-transition-curve page-transition-curve--bottom" id="pageTransitionCurveBottom">
            <div class="page-transition-dome"></div>
        </div>
    </div>

    <?php if (is_singular('post') || is_singular('work')) : ?>
        <div class="reading-progress-bar" id="readingProgress" aria-hidden="true"></div>
    <?php endif; ?>

    <header class="site-header <?php echo $is_front ? 'site-header--hero' : 'site-header--dark'; ?>">
        <div class="header-inner">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo" data-transition-label="Home">
                <span class="copy-symbol" aria-hidden="true">©</span>
                <span class="logo-text">Code by David Layana</span>
            </a>

            <!-- Navegación Escritorio / Tablet -->
            <nav class="main-nav" aria-label="Navegación principal">
                <?php if (!$is_front) : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="nav-item" data-transition-label="Home">Home</a>
                <?php endif; ?>
                <a href="<?php echo esc_url($work_url); ?>" class="nav-item<?php echo $is_work_active ? ' active' : ''; ?>" data-transition-label="Work">Work</a>
                <a href="<?php echo esc_url($blog_url); ?>" class="nav-item<?php echo $is_blog_active ? ' active' : ''; ?>" data-transition-label="Blog">Blog</a>
                <a href="<?php echo esc_url($about_url); ?>" class="nav-item<?php echo $is_about_active ? ' active' : ''; ?>" data-transition-label="About">About</a>
                <a href="<?php echo esc_url($contact_url); ?>" class="nav-item<?php echo $is_contact_active ? ' active' : ''; ?>" data-transition-label="Contact">Contact</a>
            </nav>

            <!-- Botón Menú Móvil (Estilo Dennis Snellenberg: • Menu) -->
            <button
                type="button"
                class="mobile-menu-trigger"
                id="mobileMenuTrigger"
                aria-expanded="false"
                aria-controls="mobileNavOverlay"
                aria-label="Abrir menú de navegación">
                <span class="mobile-menu-dot" aria-hidden="true"></span>
                <span class="mobile-menu-text">Menu</span>
            </button>
        </div>
    </header>

    <!-- Drawer Fullscreen Móvil -->
    <div class="mobile-nav-overlay" id="mobileNavOverlay" aria-hidden="true">
        <div class="mobile-nav-inner">
            <div class="mobile-nav-top">
                <span class="mobile-nav-kicker">Navegación</span>
                <button type="button" class="mobile-nav-close" id="mobileMenuClose" aria-label="Cerrar menú">
                    Cerrar ✕
                </button>
            </div>

            <nav class="mobile-nav-links" aria-label="Menú móvil">
                <?php if (!$is_front) : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="mobile-nav-link" data-transition-label="Home">Home</a>
                <?php endif; ?>
                <a href="<?php echo esc_url($work_url); ?>" class="mobile-nav-link<?php echo $is_work_active ? ' active' : ''; ?>" data-transition-label="Work">Work</a>
                <a href="<?php echo esc_url($blog_url); ?>" class="mobile-nav-link<?php echo $is_blog_active ? ' active' : ''; ?>" data-transition-label="Blog">Blog</a>
                <a href="<?php echo esc_url($about_url); ?>" class="mobile-nav-link<?php echo $is_about_active ? ' active' : ''; ?>" data-transition-label="About">About</a>
                <a href="<?php echo esc_url($contact_url); ?>" class="mobile-nav-link<?php echo $is_contact_active ? ' active' : ''; ?>" data-transition-label="Contact">Contact</a>
            </nav>

            <div class="mobile-nav-footer">
                <a href="mailto:davidlayana@gmail.com">davidlayana@gmail.com</a>
                <a href="tel:+593963113566">+593 96 311 3566</a>
            </div>
        </div>
    </div>