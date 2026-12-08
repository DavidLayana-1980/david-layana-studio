<?php

/**
 * Archivo del Blog (/blog/) — custom-studio
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$blog_kicker  = (string) studio_get_option('seo_blog_kicker', '( Pensamiento, Diseño & Era Digital )');
$blog_heading = (string) studio_get_option('seo_blog_heading', 'Escritos & Criterio');
$categories   = get_categories([
    'orderby'    => 'name',
    'order'      => 'ASC',
    'hide_empty' => true,
]);
?>

<main id="main-content" class="blog-main-wrapper">
    <header class="blog-header-section">
        <?php if ($blog_kicker !== '') : ?>
            <span class="label"><?php echo esc_html($blog_kicker); ?></span>
        <?php endif; ?>
        <h1 class="blog-main-title"><?php echo esc_html($blog_heading); ?></h1>

        <?php if (!empty($categories)) : ?>
            <nav class="blog-categories-nav" aria-label="Filtrar artículos por categoría">
                <button type="button" class="cat-pill active" data-category="all" aria-pressed="true">Todos</button>
                <?php foreach ($categories as $cat) : ?>
                    <button
                        type="button"
                        class="cat-pill"
                        data-category="<?php echo esc_attr($cat->slug); ?>"
                        aria-pressed="false">
                        <?php echo esc_html($cat->name); ?>
                    </button>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>
    </header>

    <section class="blog-list-section" aria-label="Listado de artículos">
        <?php if (have_posts()) : ?>
            <div class="blog-articles-list">
                <?php while (have_posts()) : the_post();
                    $post_cats = get_the_category();
                    $cat_slugs = !empty($post_cats) ? implode(' ', wp_list_pluck($post_cats, 'slug')) : 'general';
                    $cat_name  = !empty($post_cats) ? $post_cats[0]->name : 'General';
                    $read_time = studio_estimate_read_time((string) get_the_content());
                ?>
                    <article class="blog-post-row" data-cat="<?php echo esc_attr($cat_slugs); ?>">
                        <a href="<?php the_permalink(); ?>" class="blog-post-link">
                            <div class="blog-post-meta-left">
                                <span class="blog-post-year"><?php echo esc_html(get_the_date('Y')); ?></span>
                                <span class="blog-post-cat"><?php echo esc_html($cat_name); ?></span>
                            </div>

                            <h2 class="blog-post-title"><?php the_title(); ?></h2>

                            <div class="blog-post-meta-right">
                                <span class="blog-read-time"><?php echo esc_html((string) $read_time); ?> min de lectura</span>
                                <span class="blog-arrow" aria-hidden="true">↗</span>
                            </div>
                        </a>
                    </article>
                <?php endwhile; ?>
            </div>

            <div class="filter-empty-state" id="filterEmptyState" role="status" aria-live="polite" hidden>
                <p class="filter-empty-message" id="filterEmptyMessage">No hay artículos publicados en esta categoría todavía.</p>
                <button type="button" class="btn-liquid js-reset-filter">Ver todos los artículos</button>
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
            <p class="no-posts-msg">No hay publicaciones disponibles todavía.</p>
        <?php endif; ?>
    </section>
</main>

<?php
get_footer();