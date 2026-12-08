<?php

/**
 * Template Name: About Page
 *
 * Plantilla minimalista para /about/ — administrable desde Studio Admin → Página About
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$contact_page = get_page_by_path('contact');
$contact_url  = $contact_page ? get_permalink($contact_page) : home_url('/contact/');
$work_url     = get_post_type_archive_link('work') ?: home_url('/work/');

$kicker       = (string) studio_get_option('about_kicker', '( Criterio, Oficio & Movilidad )');
$title_html   = (string) studio_get_option('about_title_html', 'Software con <em>propósito</em>, arquitectura limpia y <em>libertad técnica</em>.');
$col1_label   = (string) studio_get_option('about_col1_label', '01 / Enfoque profesional');
$col1_heading = (string) studio_get_option('about_col1_heading', '');
$col1_paras   = studio_split_paragraphs((string) studio_get_option('about_col1_body', ''));
$col2_label   = (string) studio_get_option('about_col2_label', '02 / Trayectoria & movilidad');
$col2_heading = (string) studio_get_option('about_col2_heading_html', '');
$col2_paras   = studio_split_paragraphs((string) studio_get_option('about_col2_body', ''));
$location     = (string) studio_get_option('studio_location', 'Guayaquil, Ecuador');
$modality     = (string) studio_get_option('studio_modality', 'Remoto · Proyectos Globales');

$show_pillars   = (bool) studio_get_option('about_show_pillars', 1);
$pillars        = $show_pillars ? studio_get_about_pillars() : [];
$pillars_kicker = (string) studio_get_option('about_pillars_kicker', '( Principios de Trabajo )');
$pillars_title  = (string) studio_get_option('about_pillars_title', 'Tres pilares que sostienen cada entrega');

$show_stack   = (bool) studio_get_option('about_show_stack', 1);
$stack_groups = $show_stack ? studio_get_about_stack() : [];
$stack_kicker = (string) studio_get_option('about_stack_kicker', '( Stack Tecnológico )');
$stack_title  = (string) studio_get_option('about_stack_title', 'Herramientas elegidas por longevidad y rendimiento');

$cta_kicker  = (string) studio_get_option('about_cta_kicker', '( Siguiente paso )');
$cta_title   = (string) studio_get_option('about_cta_title_html', '¿Construimos algo con <em>criterio</em>?');
$cta_primary = (string) studio_get_option('about_cta_primary_text', 'Iniciar conversación');
$cta_second  = (string) studio_get_option('about_cta_secondary_text', 'Ver casos de estudio');
?>

<main id="main-content" class="studio-page-main about-page-main">
    <div class="studio-page-container">
        <!-- Encabezado Editorial -->
        <header class="studio-page-hero">
            <?php if ($kicker !== '') : ?>
                <span class="label"><?php echo esc_html($kicker); ?></span>
            <?php endif; ?>
            <h1 class="studio-hero-title">
                <?php echo studio_sanitize_editorial_html($title_html); ?>
            </h1>
        </header>

        <!-- Dos Columnas: Enfoque Profesional + Trayectoria & Visión Nómada -->
        <section class="about-narrative-grid" aria-label="Enfoque profesional y trayectoria">
            <div class="about-narrative-col">
                <?php if ($col1_label !== '') : ?>
                    <span class="about-sub-label"><?php echo esc_html($col1_label); ?></span>
                <?php endif; ?>
                <?php if ($col1_heading !== '') : ?>
                    <h2 class="about-col-heading"><?php echo esc_html($col1_heading); ?></h2>
                <?php endif; ?>
                <?php foreach ($col1_paras as $para) : ?>
                    <p class="about-body-copy"><?php echo esc_html($para); ?></p>
                <?php endforeach; ?>
            </div>

            <div class="about-narrative-col">
                <?php if ($col2_label !== '') : ?>
                    <span class="about-sub-label"><?php echo esc_html($col2_label); ?></span>
                <?php endif; ?>
                <?php if ($col2_heading !== '') : ?>
                    <h2 class="about-col-heading"><?php echo studio_sanitize_editorial_html($col2_heading); ?></h2>
                <?php endif; ?>
                <?php foreach ($col2_paras as $para) : ?>
                    <p class="about-body-copy"><?php echo esc_html($para); ?></p>
                <?php endforeach; ?>

                <?php if ($location !== '' || $modality !== '') : ?>
                    <div class="about-live-meta">
                        <?php if ($location !== '') : ?>
                            <div>
                                <span class="meta-kicker">Ubicación actual</span>
                                <span class="meta-val"><?php echo esc_html($location); ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if ($modality !== '') : ?>
                            <div>
                                <span class="meta-kicker">Modalidad</span>
                                <span class="meta-val"><?php echo esc_html($modality); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Tres Bloques de Pilares -->
        <?php if (!empty($pillars)) : ?>
            <section class="about-pillars-section" aria-label="Pilares de trabajo">
                <header class="section-intro-bar">
                    <?php if ($pillars_kicker !== '') : ?>
                        <span class="label"><?php echo esc_html($pillars_kicker); ?></span>
                    <?php endif; ?>
                    <?php if ($pillars_title !== '') : ?>
                        <h2 class="section-subtitle"><?php echo esc_html($pillars_title); ?></h2>
                    <?php endif; ?>
                </header>

                <div class="about-pillars-grid">
                    <?php foreach ($pillars as $pillar) : ?>
                        <article class="about-pillar-card">
                            <span class="pillar-num" aria-hidden="true"><?php echo esc_html($pillar['num']); ?></span>
                            <h3 class="pillar-title"><?php echo esc_html($pillar['title']); ?></h3>
                            <p class="pillar-desc"><?php echo esc_html($pillar['desc']); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- Listado Limpio del Stack Tecnológico -->
        <?php if (!empty($stack_groups)) : ?>
            <section class="about-stack-section" aria-label="Stack tecnológico">
                <header class="section-intro-bar">
                    <?php if ($stack_kicker !== '') : ?>
                        <span class="label"><?php echo esc_html($stack_kicker); ?></span>
                    <?php endif; ?>
                    <?php if ($stack_title !== '') : ?>
                        <h2 class="section-subtitle"><?php echo esc_html($stack_title); ?></h2>
                    <?php endif; ?>
                </header>

                <div class="stack-table">
                    <?php foreach ($stack_groups as $group) : ?>
                        <div class="stack-row">
                            <span class="stack-category"><?php echo esc_html($group['category']); ?></span>
                            <div class="stack-items">
                                <?php foreach ($group['items'] as $idx => $tech) : ?>
                                    <span class="stack-tech-item"><?php echo esc_html($tech); ?></span><?php if ($idx < count($group['items']) - 1) : ?><span class="stack-sep" aria-hidden="true">/</span><?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- Cierre CTA con botones líquidos #455ce9 -->
        <section class="about-cta-band">
            <div>
                <?php if ($cta_kicker !== '') : ?>
                    <span class="label"><?php echo esc_html($cta_kicker); ?></span>
                <?php endif; ?>
                <?php if ($cta_title !== '') : ?>
                    <h2 class="about-cta-title"><?php echo studio_sanitize_editorial_html($cta_title); ?></h2>
                <?php endif; ?>
            </div>
            <div class="about-cta-actions">
                <?php if ($cta_primary !== '') : ?>
                    <a href="<?php echo esc_url($contact_url); ?>" class="btn-liquid btn-liquid--primary" data-transition-label="Contact">
                        <?php echo esc_html($cta_primary); ?> <span aria-hidden="true">↗</span>
                    </a>
                <?php endif; ?>
                <?php if ($cta_second !== '') : ?>
                    <a href="<?php echo esc_url($work_url); ?>" class="btn-liquid" data-transition-label="Work">
                        <?php echo esc_html($cta_second); ?> <span aria-hidden="true">↗</span>
                    </a>
                <?php endif; ?>
            </div>
        </section>
    </div>
</main>

<?php
get_footer();