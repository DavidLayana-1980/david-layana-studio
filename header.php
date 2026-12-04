<?php

/**
 * Header global unificado — custom-studio
 *
 * - Logotipo "© Code by David Layana" apunta siempre a home_url('/').
 * - Menú dinámico: Home (oculto en front-page), Work, Blog, About y Contact.
 */

if (!defined('ABSPATH')) {
    exit;
}

$is_front     = is_front_page();
$work_url     = get_post_type_archive_link('work') ?: home_url('/work/');
$posts_page   = (int) get_option('page_for_posts');
$blog_url     = $posts_page ? get_permalink($posts_page) : home_url('/blog/');
$about_page   = get_page_by_path('about');
$about_url    = $about_page ? get_permalink($about_page) : home_url('/#about');
$contact_page = get_page_by_path('contact');
$contact_url  = $contact_page ? get_permalink($contact_page) : home_url('/#contact');

$is_work_active    = is_post_type_archive('work') || is_singular('work') || is_tax('specialty');
$is_blog_active    = (is_home() && !$is_front) || is_singular('post') || is_category() || is_tag();
$is_about_active   = is_page('about');
$is_contact_active = is_page('contact');
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <?php if (is_singular('post') || is_singular('work')) : ?>
        <div class="reading-progress-bar" id="readingProgress" aria-hidden="true"></div>
    <?php endif; ?>

    <header class="site-header <?php echo $is_front ? 'site-header--hero' : 'site-header--dark'; ?>">
        <div class="header-inner">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                <span class="copy-symbol" aria-hidden="true">©</span>
                <span class="logo-text">Code by David Layana</span>
            </a>

            <nav class="main-nav" aria-label="Navegación principal">
                <?php if (!$is_front) : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="nav-item">Home</a>
                <?php endif; ?>
                <a href="<?php echo esc_url($work_url); ?>" class="nav-item<?php echo $is_work_active ? ' active' : ''; ?>">Work</a>
                <a href="<?php echo esc_url($blog_url); ?>" class="nav-item<?php echo $is_blog_active ? ' active' : ''; ?>">Blog</a>
                <a href="<?php echo esc_url($about_url); ?>" class="nav-item<?php echo $is_about_active ? ' active' : ''; ?>">About</a>
                <a href="<?php echo esc_url($contact_url); ?>" class="nav-item<?php echo $is_contact_active ? ' active' : ''; ?>">Contact</a>
            </nav>
        </div>
    </header>