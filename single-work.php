<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php the_title(); ?> — Caso de Estudio | David Layana</title>
    <?php wp_head(); ?>
    <style>
        .work-meta-columns {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            margin-top: 48px;
            position: relative;
        }

        .work-meta-col {
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            padding-top: 18px;
        }

        .work-meta-label {
            display: block;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: rgba(255, 255, 255, 0.45);
            margin-bottom: 12px;
        }

        .work-meta-value {
            font-size: 1.05rem;
            color: #ffffff;
        }

        /* Contenedor de la cabecera para alinear el orbe a la derecha */
        .article-hero-header {
            position: relative;
            padding-right: 180px;
        }

        /* Orbe flotante fijo a la derecha que acompaña en el scroll */
        .live-site-orb-floating {
            position: fixed;
            top: 160px;
            right: 60px;
            z-index: 99999;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background-color: #455ce9;
            color: #ffffff;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            transition: transform 0.35s cubic-bezier(0.76, 0, 0.24, 1), background-color 0.3s ease;
        }

        .live-site-orb-floating:hover {
            transform: scale(1.1);
            background-color: #334bd3;
            color: #ffffff;
        }

        .work-challenge-box {
            margin: 56px 0 48px;
            padding: 36px;
            background: rgba(255, 255, 255, 0.03);
            border-left: 3px solid #455ce9;
            border-radius: 0 12px 12px 0;
        }

        .work-tags-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 36px;
        }

        .work-tag-badge {
            padding: 6px 14px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 100px;
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.8);
        }

        /* Cuadrícula automática para la galería secundaria */
        .work-secondary-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            margin: 48px 0;
        }

        .work-grid-item {
            border-radius: 10px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.12);
            transition: transform 0.30s ease;
        }

        .work-grid-item:hover {
            transform: translateY(-4px);
        }

        .work-grid-item img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            display: block;
        }

        @media (max-width: 1024px) {
            .article-hero-header {
                padding-right: 0;
            }

            .live-site-orb-floating {
                position: relative;
                top: auto;
                right: auto;
                margin-top: 24px;
                display: inline-flex;
            }
        }

        @media (max-width: 768px) {
            .work-meta-columns {
                grid-template-columns: 1fr;
            }

            .work-secondary-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body <?php body_class('single-article-body'); ?>>

    <div class="reading-progress-bar" id="readingProgress"></div>

    <header class="site-header site-header-sticky">
        <div class="header-inner">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                <span class="copy-symbol">©</span>
                <span class="logo-text">Code by David Layana</span>
            </a>
            <nav class="main-nav">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="nav-item">Home</a>
                <a href="<?php echo esc_url(get_post_type_archive_link('work')); ?>" class="nav-item active">Work</a>
                <a href="<?php echo esc_url(home_url('/blog/')); ?>" class="nav-item">Blog</a>
                <a href="<?php echo esc_url(home_url('/#about')); ?>" class="nav-item">About</a>
                <a href="<?php echo esc_url(home_url('/#contact')); ?>" class="nav-item">Contact</a>
            </nav>
        </div>
    </header>

    <?php if (have_posts()) : while (have_posts()) : the_post();
            $client      = get_post_meta(get_the_ID(), '_work_client', true) ?: get_the_title();
            $role        = get_post_meta(get_the_ID(), '_work_role', true) ?: 'Design & Development';
            $location    = get_post_meta(get_the_ID(), '_work_location', true) ?: 'Ecuador';
            $year        = get_post_meta(get_the_ID(), '_work_year', true) ?: get_the_date('Y');
            $live_url    = get_post_meta(get_the_ID(), '_work_live_url', true);
            $challenge   = get_post_meta(get_the_ID(), '_work_challenge', true);
            $gallery_raw = get_post_meta(get_the_ID(), '_work_gallery', true);
            $tags        = get_the_terms(get_the_ID(), 'work_tag');
    ?>
            <article class="single-article-container">
                <header class="article-hero-header">
                    <!-- Botón flotante fijo al lado derecho que acompaña en el scroll -->
                    <?php if ($live_url) : ?>
                        <a href="<?php echo esc_url($live_url); ?>" target="_blank" rel="noopener noreferrer" class="live-site-orb-floating">
                            Live site ↗
                        </a>
                    <?php endif; ?>

                    <a href="<?php echo esc_url(get_post_type_archive_link('work')); ?>" class="back-link">← Volver a Work</a>

                    <h1 class="article-main-title" style="margin-bottom:0;"><?php the_title(); ?></h1>

                    <!-- Columnas de Metadatos -->
                    <div class="work-meta-columns">
                        <div class="work-meta-col">
                            <span class="work-meta-label">Rol / Servicios</span>
                            <span class="work-meta-value"><?php echo esc_html($role); ?></span>
                        </div>
                        <div class="work-meta-col">
                            <span class="work-meta-label">Cliente</span>
                            <span class="work-meta-value"><?php echo esc_html($client); ?></span>
                        </div>
                        <div class="work-meta-col">
                            <span class="work-meta-label">Ubicación & Año</span>
                            <span class="work-meta-value"><?php echo esc_html($location . ' © ' . $year); ?></span>
                        </div>
                    </div>
                </header>

                <!-- Imagen Destacada Principal (Hero) -->
                <?php
                $hero_img_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                if (!$hero_img_url && has_post_thumbnail()) {
                    $hero_img_url = wp_get_attachment_url(get_post_thumbnail_id());
                }
                if ($hero_img_url) :
                ?>
                    <div style="margin: 48px 0; border-radius: 12px; overflow: hidden; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.12);">
                        <img src="<?php echo esc_url($hero_img_url); ?>" alt="<?php the_title_attribute(); ?>" style="width: 100%; height: auto; display: block; object-fit: cover; max-height: 550px;">
                    </div>
                <?php endif; ?>

                <!-- Resumen del Reto Técnico -->
                <?php if ($challenge) : ?>
                    <section class="work-challenge-box">
                        <span class="work-meta-label" style="color:#8ea2ff;">El Reto & Decisiones de Arquitectura</span>
                        <p style="font-size:1.2rem; line-height:1.65; color:rgba(255,255,255,0.92); margin:0;">
                            <?php echo nl2br(esc_html($challenge)); ?>
                        </p>
                    </section>
                <?php endif; ?>

                <!-- Narrativa libre -->
                <div class="article-content-flow">
                    <?php the_content(); ?>
                </div>

                <!-- Cuadrícula Automática de Capturas Secundarias (Galería) -->
                <?php if (!empty($gallery_raw)) :
                    $gallery_urls = preg_split('/[\r\n,]+/', $gallery_raw);
                    $gallery_urls = array_map('trim', $gallery_urls);
                    $gallery_urls = array_filter($gallery_urls);

                    if (!empty($gallery_urls)) :
                ?>
                        <div class="work-secondary-grid">
                            <?php foreach ($gallery_urls as $img_url) : ?>
                                <div class="work-grid-item">
                                    <img src="<?php echo esc_url($img_url); ?>" alt="Detalle del proyecto">
                                </div>
                            <?php endforeach; ?>
                        </div>
                <?php
                    endif;
                endif;
                ?>

                <!-- Etiquetas Técnicas -->
                <?php if (!empty($tags) && !is_wp_error($tags)) : ?>
                    <div class="work-tags-list">
                        <?php foreach ($tags as $tag) : ?>
                            <span class="work-tag-badge"><?php echo esc_html($tag->name); ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <footer class="article-footer-author">
                    <div class="author-box">
                        <span class="author-name">David Layana — Web Studio</span>
                        <p class="author-desc">Arquitectura web a medida, comercio electrónico B2B y automatizaciones con IA.</p>
                    </div>
                </footer>
            </article>
    <?php endwhile;
    endif; ?>

    <?php wp_footer(); ?>
</body>

</html>