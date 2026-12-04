<?php

/**
 * Archivo del Blog — custom-studio
 */

if (!defined('ABSPATH')) {
  exit;
}

get_header();
?>

<main class="blog-main-wrapper">
  <header class="blog-header-section">
    <span class="label">( Pensamiento, Diseño &amp; Era Digital )</span>
    <h1 class="blog-main-title">Escritos &amp; Criterio</h1>

    <nav class="blog-categories-nav" aria-label="Filtrar artículos por categoría">
      <button type="button" class="cat-pill active" data-category="all">Todos</button>
      <button type="button" class="cat-pill" data-category="diseno-criterio">Diseño &amp; Criterio</button>
      <button type="button" class="cat-pill" data-category="ia-tecnologia">IA &amp; Sociedad</button>
      <button type="button" class="cat-pill" data-category="estrategia-negocios">Estrategia B2B</button>
      <button type="button" class="cat-pill" data-category="ensayo-pensamiento">Ensayos</button>
    </nav>
  </header>

  <section class="blog-list-section">
    <?php if (have_posts()) : ?>
      <div class="blog-articles-list">
        <?php while (have_posts()) : the_post();
          $categories = get_the_category();
          $cat_slug   = !empty($categories) ? esc_attr($categories[0]->slug) : 'general';
          $cat_name   = !empty($categories) ? esc_html($categories[0]->name) : 'General';
          $word_count = str_word_count(wp_strip_all_tags(get_the_content()));
          $read_time  = max(1, (int) ceil($word_count / 200));
        ?>
          <article class="blog-post-row" data-cat="<?php echo $cat_slug; ?>">
            <a href="<?php the_permalink(); ?>" class="blog-post-link">
              <div class="blog-post-meta-left">
                <span class="blog-post-year"><?php echo esc_html(get_the_date('Y')); ?></span>
                <span class="blog-post-cat"><?php echo $cat_name; ?></span>
              </div>

              <h2 class="blog-post-title"><?php the_title(); ?></h2>

              <div class="blog-post-meta-right">
                <span class="blog-read-time"><?php echo esc_html((string) $read_time); ?> min read</span>
                <span class="blog-arrow" aria-hidden="true">↗</span>
              </div>
            </a>
          </article>
        <?php endwhile; ?>
      </div>
    <?php else : ?>
      <p class="no-posts-msg">No hay publicaciones disponibles todavía.</p>
    <?php endif; ?>
  </section>
</main>

<?php
get_footer();
