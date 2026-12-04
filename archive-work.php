<?php

/**
 * Template Name: Archive Work
 */
get_header();
?>

<main class="blog-main-wrapper" style="background-color: #0a0a0a; min-height: 100vh;">
    <header class="blog-header-section">
        <span class="label">( Portafolio & Arquitectura Digital )</span>
        <h1 class="blog-main-title">Creando productos digitales con criterio</h1>

        <!-- Filtro por Especialidad -->
        <nav class="blog-categories-nav">
            <button class="cat-pill active" data-category="all">Todos</button>
            <button class="cat-pill" data-category="desarrollo-web-ui-ux">Desarrollo Web & UI/UX</button>
            <button class="cat-pill" data-category="agentes-ia-flujos-autonomos">Agentes IA & Flujos</button>
            <button class="cat-pill" data-category="rendimiento-seo-tecnico">Rendimiento & SEO</button>
        </nav>
    </header>

    <section class="blog-list-section">
        <?php if (have_posts()) : ?>
            <div class="work-archive-table-head" style="display: grid; grid-template-columns: 2fr 1fr 1.2fr 0.5fr; padding: 0 16px 18px; border-bottom: 1px solid rgba(255, 255, 255, 0.18); font-size: 0.75rem; letter-spacing: 0.12em; text-transform: uppercase; color: rgba(255, 255, 255, 0.45);">
                <span>Proyecto / Cliente</span>
                <span>Ubicación</span>
                <span>Servicios</span>
                <span style="text-align:right;">Año</span>
            </div>

            <div class="blog-articles-list">
                <?php while (have_posts()) : the_post();
                    $terms = get_the_terms(get_the_ID(), 'specialty');
                    $spec_slug = (!empty($terms) && !is_wp_error($terms)) ? esc_attr($terms[0]->slug) : 'general';
                    $role      = get_post_meta(get_the_ID(), '_work_role', true) ?: 'Design & Development';
                    $location  = get_post_meta(get_the_ID(), '_work_location', true) ?: 'Ecuador';
                    $year      = get_post_meta(get_the_ID(), '_work_year', true) ?: get_the_date('Y');
                ?>
                    <article class="blog-post-row" data-cat="<?php echo $spec_slug; ?>">
                        <a href="<?php the_permalink(); ?>" class="blog-post-link">
                            <div class="work-archive-row-grid" style="display: grid; grid-template-columns: 2fr 1fr 1.2fr 0.5fr; align-items: center; width: 100%; gap: 16px;">
                                <h2 class="blog-post-title" style="margin:0;"><?php the_title(); ?></h2>
                                <span class="blog-post-cat"><?php echo esc_html($location); ?></span>
                                <span class="blog-post-cat"><?php echo esc_html($role); ?></span>
                                <span class="blog-post-year" style="text-align:right;"><?php echo esc_html($year); ?> ↗</span>
                            </div>
                        </a>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else : ?>
            <p class="no-posts-msg">Aún no hay casos de estudio publicados. Añade el primero desde WordPress → Work.</p>
        <?php endif; ?>
    </section>
</main>

<?php wp_footer(); ?>
</body>

</html>