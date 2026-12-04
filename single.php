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
?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <main>
      <article class="single-article-container">
        <header class="article-hero-header">
          <a href="<?php echo esc_url($blog_url); ?>" class="back-link">← Volver al índice</a>

          <div class="article-meta-tags">
            <span class="article-date"><?php echo esc_html(get_the_date('j F, Y')); ?></span>
            <span class="meta-separator" aria-hidden="true">•</span>
            <span class="article-cat"><?php the_category(', '); ?></span>
          </div>

          <h1 class="article-main-title"><?php the_title(); ?></h1>
        </header>

        <div class="article-content-flow">
          <?php the_content(); ?>
        </div>

        <footer class="article-footer-author">
          <div class="author-box">
            <span class="author-name">David Layana</span>
            <p class="author-desc">Diseñador y desarrollador enfocado en criterio visual, arquitectura web y automatizaciones de IA.</p>
          </div>
        </footer>
      </article>
    </main>
<?php endwhile;
endif; ?>

<?php
get_footer();
