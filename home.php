<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pensamiento & Artículos — <?php bloginfo('name'); ?></title>
  <?php wp_head(); ?>
</head>
<body <?php body_class('blog-archive-body'); ?>>

  <!-- Header Superior -->
  <header class="site-header">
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

  <main class="blog-main-wrapper">
    <header class="blog-header-section">
      <span class="label">( Pensamiento, Diseño & Era Digital )</span>
      <h1 class="blog-main-title">Escritos & Criterio</h1>
      
      <!-- Selector de las 4 líneas editoriales -->
      <nav class="blog-categories-nav">
        <button class="cat-pill active" data-category="all">Todos</button>
        <button class="cat-pill" data-category="diseno-criterio">Diseño & Criterio</button>
        <button class="cat-pill" data-category="ia-tecnologia">IA & Sociedad</button>
        <button class="cat-pill" data-category="estrategia-negocios">Estrategia B2B</button>
        <button class="cat-pill" data-category="ensayo-pensamiento">Ensayos</button>
      </nav>
    </header>

    <!-- Lista Dinámica de Artículos -->
    <section class="blog-list-section">
      <?php if (have_posts()) : ?>
        <div class="blog-articles-list">
          <?php while (have_posts()) : the_post(); 
            $categories = get_the_category();
            $cat_slug = !empty($categories) ? esc_attr($categories[0]->slug) : 'general';
            $cat_name = !empty($categories) ? esc_html($categories[0]->name) : 'General';
            $word_count = str_word_count(strip_tags(get_the_content()));
            $read_time = ceil($word_count / 200);
          ?>
            <article class="blog-post-row" data-cat="<?php echo $cat_slug; ?>">
              <a href="<?php the_permalink(); ?>" class="blog-post-link">
                <div class="blog-post-meta-left">
                  <span class="blog-post-year"><?php echo get_the_date('Y'); ?></span>
                  <span class="blog-post-cat"><?php echo $cat_name; ?></span>
                </div>
                
                <h2 class="blog-post-title"><?php the_title(); ?></h2>
                
                <div class="blog-post-meta-right">
                  <span class="blog-read-time"><?php echo max(1, $read_time); ?> min read</span>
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

  <?php wp_footer(); ?>
</body>
</html>