<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php the_title(); ?> — David Layana</title>
  <?php wp_head(); ?>
</head>
<body <?php body_class('single-article-body'); ?>>

  <!-- Barra de progreso de lectura interactiva -->
  <div class="reading-progress-bar" id="readingProgress"></div>

  <!-- Header Superior -->
  <header class="site-header site-header-sticky">
    <div class="header-inner">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
        <span class="copy-symbol">©</span>
        <span class="logo-text">Code by David Layana</span>
      </a>
      <nav class="main-nav">
        <a href="<?php echo esc_url(home_url('/#work')); ?>" class="nav-item">Work</a>
        <a href="<?php echo esc_url(home_url('/blog/')); ?>" class="nav-item active">Blog</a>
        <a href="<?php echo esc_url(home_url('/#about')); ?>" class="nav-item">About</a>
        <a href="<?php echo esc_url(home_url('/#contact')); ?>" class="nav-item">Contact</a>
      </nav>
    </div>
  </header>

  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article class="single-article-container">
      <header class="article-hero-header">
        <a href="<?php echo esc_url(home_url('/blog/')); ?>" class="back-link">← Volver al índice</a>
        
        <div class="article-meta-tags">
          <span class="article-date"><?php echo get_the_date('j F, Y'); ?></span>
          <span class="meta-separator">•</span>
          <span class="article-cat"><?php the_category(', '); ?></span>
        </div>

        <h1 class="article-main-title"><?php the_title(); ?></h1>
      </header>

      <!-- Contenido del Artículo redactado desde WP / Móvil -->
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
  <?php endwhile; endif; ?>

  <?php wp_footer(); ?>
</body>
</html>