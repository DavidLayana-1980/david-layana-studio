<?php

/**
 * Plantilla estándar de página (ej. Política de Privacidad y páginas institucionales) — custom-studio
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="main-content" class="studio-page-main">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <article class="single-article-container">
            <header class="article-hero-header">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="back-link" data-transition-label="Home">← Volver al inicio</a>
                <h1 class="article-main-title"><?php the_title(); ?></h1>
            </header>

            <div class="article-content-flow">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; endif; ?>
</main>

<?php
get_footer();