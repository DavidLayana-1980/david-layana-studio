<?php

/**
 * Header global unificado para todo el sitio.
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title('—', true, 'right'); ?> <?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <div class="reading-progress-bar" id="readingProgress"></div>

    <header class="site-header site-header-sticky">
        <div class="header-inner">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                <span class="copy-symbol">©</span>
                <span class="logo-text">Code by David Layana</span>
            </a>
            <nav class="main-nav">
                <?php if (!is_front_page()) : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="nav-item">Home</a>
                <?php endif; ?>
                <a href="<?php echo esc_url(get_post_type_archive_link('work')); ?>" class="nav-item <?php echo (is_post_type_archive('work') || is_singular('work')) ? 'active' : ''; ?>">Work</a>
                <a href="<?php echo esc_url(home_url('/blog/')); ?>" class="nav-item">Blog</a>
                <a href="<?php echo esc_url(home_url('/#about')); ?>" class="nav-item">About</a>
                <a href="<?php echo esc_url(home_url('/#contact')); ?>" class="nav-item">Contact</a>
            </nav>
        </div>
    </header>