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

        .live-site-orb {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background-color: #455ce9;
            color: #ffffff;
            text-decoration: none;
            font-size: 1rem;
            font-weight: 400;
            transition: transform 0.35s cubic-bezier(0.76, 0, 0.24, 1), background-color 0.3s ease;
        }

        .live-site-orb:hover {
            transform: scale(1.08);
            background-color: #334bd3;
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

        @media (max-width: 768px) {
            .work-meta-columns {
                grid-template-columns: 1fr;
            }

            .live-site-orb {
                width: 120px;
                height: 120px;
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
                <a href="<?php echo esc_url(get_post_type_archive_link('work')); ?>" class="nav-item active">Work</a>
                <a href="<?php echo esc_url(home_url('/blog/')); ?>" class="nav-item">Blog</a>
                <a href="<?php echo esc_url(home_url('/#about')); ?>" class="nav-item">About</a>
                <a href="<?php echo esc_url(home_url('/#contact')); ?>" class="nav-item">Contact</a>
            </nav>
        </div>
    </header>

    <?php if (have_posts()) : while (have_posts()) : the_post();
            $client    = get_post_meta(get_the_ID(), '_work_client', true) ?: get_the_title();
            $role      = get_post_meta(get_the_ID(), '_work_role', true) ?: 'Design & Development';
            $location  = get_post_meta(get_the_ID(), '_work_location', true) ?: 'Ecuador';
            $year      = get_post_meta(get_the_ID(), '_work_year', true) ?: get_the_date('Y');
            $live_url  = get_post_meta(get_the_ID(), '_work_live_url', true);
            $challenge = get_post_meta(get_the_ID(), '_work_challenge', true);
            $tags      = get_the_terms(get_the_ID(), 'work_tag');
    ?>
            <article class="single-article-container">
                <header class="article-hero-header">
                    <a href="<?php echo esc_url(get_post_type_archive_link('work')); ?>" class="back-link">← Volver a Work</a>

                    <div style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:24px;">
                        <h1 class="article-main-title" style="margin-bottom:0;"><?php the_title(); ?></h1>

                        <?php if ($live_url) : ?>
                            <a href="<?php echo esc_url($live_url); ?>" target="_blank" rel="noopener noreferrer" class="live-site-orb">
                                Live site ↗
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- Columnas de Metadatos estilo Snellenberg -->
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

                <!-- Imagen Destacada / Hero del Caso de Estudio -->
                <?php if (has_post_thumbnail()) : ?>
                    <div style="margin: 48px 0; border-radius: 12px; overflow: hidden; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.12);">
                        <?php the_post_thumbnail('full', ['style' => 'width: 100%; height: auto; display: block; object-fit: cover; max-height: 600px;']); ?>
                    </div>
                <?php endif; ?>

                <!-- Resumen del Reto Técnico y Decisiones -->
                <?php if ($challenge) : ?>
                    <section class="work-challenge-box">
                        <span class="work-meta-label" style="color:#8ea2ff;">El Reto & Decisiones de Arquitectura</span>
                        <p style="font-size:1.2rem; line-height:1.65; color:rgba(255,255,255,0.92); margin:0;">
                            <?php echo nl2br(esc_html($challenge)); ?>
                        </p>
                    </section>
                <?php endif; ?>

                <!-- Capturas de pantalla y narrativa completa redactada desde el editor de WordPress -->
                <div class="article-content-flow">
                    <?php the_content(); ?>
                </div>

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