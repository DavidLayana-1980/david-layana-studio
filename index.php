<?php

/**
 * Plantilla de respaldo estándar de WordPress — custom-studio
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="main-content" class="blog-main-wrapper">
    <header class="blog-header-section">
        <span class="label">( Archivo )</span>
        <h1 class="blog-main-title"><?php echo esc_html(is_archive() ? get_the_archive_title() : get_bloginfo('name')); ?></h1>
    </header>

    <section class="blog-list-section">
        <?php if (have_posts()) : ?>
            <div class="blog-articles-list">
                <?php while (have_posts()) : the_post(); ?>
                    <article class="blog-post-row">
                        <a href="<?php the_permalink(); ?>" class="blog-post-link">
                            <div class="blog-post-meta-left">
                                <span class="blog-post-year"><?php echo esc_html(get_the_date('Y')); ?></span>
                            </div>
                            <h2 class="blog-post-title"><?php the_title(); ?></h2>
                            <div class="blog-post-meta-right">
                                <span class="blog-arrow" aria-hidden="true">↗</span>
                            </div>
                        </a>
                    </article>
                <?php endwhile; ?>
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
            <p class="no-posts-msg">No se encontró contenido para esta vista.</p>
        <?php endif; ?>
    </section>
</main>

<?php
get_footer();