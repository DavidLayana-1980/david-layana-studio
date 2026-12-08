<?php

/**
 * Artículo Individual del Blog — custom-studio
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$posts_page = (int) get_option('page_for_posts');
$blog_url   = $posts_page ? get_permalink($posts_page) : home_url('/blog/');
$author_bio = (string) studio_get_option('author_bio_blog', 'Diseñador y desarrollador enfocado en criterio visual, arquitectura web y automatizaciones de IA.');
?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <main id="main-content">
        <article class="single-article-container">
            <header class="article-hero-header">
                <a href="<?php echo esc_url($blog_url); ?>" class="back-link" data-transition-label="Blog">← Volver al índice</a>

                <div class="article-meta-tags">
                    <time datetime="<?php echo esc_attr(get_the_date('c')); ?>" class="article-date"><?php echo esc_html(get_the_date('j F, Y')); ?></time>
                    <span class="meta-separator" aria-hidden="true">•</span>
                    <span class="article-cat"><?php the_category(', '); ?></span>
                    <span class="meta-separator" aria-hidden="true">•</span>
                    <span><?php echo esc_html((string) studio_estimate_read_time((string) get_the_content())); ?> min de lectura</span>
                </div>

                <h1 class="article-main-title"><?php the_title(); ?></h1>
            </header>

            <div class="article-content-flow">
                <?php the_content(); ?>
            </div>

            <footer class="article-footer-author">
                <div class="author-box author-box--flex">
                    <div>
                        <span class="author-name">David Layana</span>
                        <?php if ($author_bio !== '') : ?>
                            <p class="author-desc"><?php echo esc_html($author_bio); ?></p>
                        <?php endif; ?>
                    </div>
                    <?php get_template_part('template-parts/social-links', null, ['variant' => 'compact', 'aria_label' => 'Redes sociales de David Layana']); ?>
                </div>
            </footer>
        </article>
    </main>
<?php endwhile;
endif; ?>

<?php
get_footer();