<?php

/**
 * Header global unificado + Overlay de Cortinilla GSAP — custom-studio
 *
 * - Logotipo "© Code by David Layana" apunta siempre a home_url('/').
 * - Menú dinámico: Home (oculto en front-page), Work, Blog, About y Contact.
 * - Incluye la cortinilla de transición (#pageTransition) con indicador de sección.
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

    <!-- Overlay de Cortinilla GSAP para Transiciones de Página -->
    <div class="page-transition-overlay" id="pageTransition" aria-hidden="true">
        <div class="page-transition-inner">
            <span class="page-transition-dot" aria-hidden="true"></span>
            <span class="page-transition-label" id="pageTransitionLabel"><?php echo esc_html($route_label); ?></span>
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

            <nav class="main-nav" aria-label="Navegación principal">
                <?php if (!$is_front) : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="nav-item" data-transition-label="Home">Home</a>
                <?php endif; ?>
                <a href="<?php echo esc_url($work_url); ?>" class="nav-item<?php echo $is_work_active ? ' active' : ''; ?>" data-transition-label="Work">Work</a>
                <a href="<?php echo esc_url($blog_url); ?>" class="nav-item<?php echo $is_blog_active ? ' active' : ''; ?>" data-transition-label="Blog">Blog</a>
                <a href="<?php echo esc_url($about_url); ?>" class="nav-item<?php echo $is_about_active ? ' active' : ''; ?>" data-transition-label="About">About</a>
                <a href="<?php echo esc_url($contact_url); ?>" class="nav-item<?php echo $is_contact_active ? ' active' : ''; ?>" data-transition-label="Contact">Contact</a>
            </nav>
        </div>
    </header>