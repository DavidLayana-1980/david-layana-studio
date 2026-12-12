<?php

/**
 * Template Part: Services Showcase & Accordion — custom-studio
 * Especialidades administradas dinámicamente desde WordPress → Work → Especialidades.
 */

if (!defined('ABSPATH')) {
    exit;
}

$specialties     = studio_get_specialties(false);
$work_url        = get_post_type_archive_link('work') ?: home_url('/work/');
$contact_page    = get_page_by_path('contact');
$contact_url     = $contact_page ? get_permalink($contact_page) : home_url('/contact/');
$services_kicker = (string) studio_get_option('services_kicker', '( Servicios & Casos de Estudio )');
$services_title  = (string) studio_get_option('services_title', 'Soluciones de Próxima Generación');
$all_btn_text    = (string) studio_get_option('services_all_btn_text', 'Ver todos los proyectos');
$empty_cta_text  = (string) studio_get_option('services_empty_cta_text', 'Consultar sobre esta área');
?>

<section class="work-section" id="work" aria-labelledby="services-heading">
    <div class="work-container">
        <header class="work-header work-header--flex">
            <div>
                <?php if ($services_kicker !== '') : ?>
                    <span class="label"><?php echo esc_html($services_kicker); ?></span>
                <?php endif; ?>
                <h2 class="section-title" id="services-heading"><?php echo esc_html($services_title); ?></h2>
            </div>
            <?php if ($all_btn_text !== '') : ?>
                <a href="<?php echo esc_url($work_url); ?>" class="nav-item work-all-btn" data-transition-label="Work">
                    <?php echo esc_html($all_btn_text); ?> <span aria-hidden="true">↗</span>
                </a>
            <?php endif; ?>
        </header>

        <div class="services-list" id="servicesList">
            <?php foreach ($specialties as $idx => $spec) :
                $panel_id   = 'service-panel-' . esc_attr((string) $idx);
                $trigger_id = 'service-trigger-' . esc_attr((string) $idx);

                $projects_query = new WP_Query([
                    'post_type'      => 'work',
                    'posts_per_page' => 8,
                    'post_status'    => 'publish',
                    'orderby'        => [
                        'menu_order' => 'ASC',
                        'date'       => 'DESC',
                    ],
                    'tax_query'      => [
                        [
                            'taxonomy' => 'specialty',
                            'field'    => 'slug',
                            'terms'    => $spec['slug'],
                        ],
                    ],
                ]);

                $specialty_projects  = [];
                $specialty_thumb_url = '';

                if ($projects_query->have_posts()) {
                    while ($projects_query->have_posts()) {
                        $projects_query->the_post();
                        $project_id  = (int) get_the_ID();
                        $preview_url = studio_get_work_preview_image($project_id);

                        if ($specialty_thumb_url === '' && $preview_url !== '') {
                            $specialty_thumb_url = $preview_url;
                        }

                        $specialty_projects[] = [
                            'permalink'   => get_permalink(),
                            'title'       => get_the_title(),
                            'role'        => (string) get_post_meta($project_id, '_work_role', true),
                            'year'        => (string) get_post_meta($project_id, '_work_year', true),
                            'preview_url' => $preview_url,
                        ];
                    }
                    wp_reset_postdata();
                }

                $has_projects = !empty($specialty_projects);
            ?>
                <article class="service-item" data-index="<?php echo esc_attr((string) $idx); ?>">
                    <button
                        type="button"
                        id="<?php echo $trigger_id; ?>"
                        class="service-link service-accordion-trigger js-preview-trigger"
                        aria-expanded="false"
                        aria-controls="<?php echo $panel_id; ?>"
                        <?php if ($specialty_thumb_url !== '') : ?>
                        data-preview-image="<?php echo esc_url($specialty_thumb_url); ?>"
                        data-preview-title="<?php echo esc_attr($spec['title']); ?>"
                        <?php else : ?>
                        data-preview-mode="card"
                        data-preview-num="<?php echo esc_attr($spec['num']); ?>"
                        data-preview-title="<?php echo esc_attr($spec['title']); ?>"
                        data-preview-tech="<?php echo esc_attr($spec['tech']); ?>"
                        data-preview-badge="Área activa"
                        <?php endif; ?>>
                        <div class="service-content-wrap">
                            <div class="service-title-wrap">
                                <span class="service-num" aria-hidden="true"><?php echo esc_html($spec['num']); ?></span>
                                <h3 class="service-name"><?php echo esc_html($spec['title']); ?></h3>
                            </div>
                            <?php if ($spec['tech'] !== '') : ?>
                                <span class="service-category"><?php echo esc_html($spec['tech']); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="service-arrow service-plus" aria-hidden="true">+</div>
                    </button>

                    <div
                        id="<?php echo $panel_id; ?>"
                        class="service-accordion-panel"
                        role="region"
                        aria-labelledby="<?php echo $trigger_id; ?>"
                        hidden>
                        <div class="service-accordion-inner">
                            <?php if ($has_projects) : ?>
                                <?php foreach ($specialty_projects as $proj) : ?>
                                    <a
                                        href="<?php echo esc_url($proj['permalink']); ?>"
                                        class="work-project-row<?php echo $proj['preview_url'] !== '' ? ' js-preview-trigger' : ''; ?>"
                                        data-preview-image="<?php echo esc_url($proj['preview_url']); ?>"
                                        data-preview-title="<?php echo esc_attr($proj['title']); ?>">
                                        <div>
                                            <strong class="work-project-title"><?php echo esc_html($proj['title']); ?></strong>
                                            <?php if ($proj['role'] !== '') : ?>
                                                <span class="work-project-role"><?php echo esc_html($proj['role']); ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="work-project-right">
                                            <?php if ($proj['year'] !== '') : ?>
                                                <span class="work-project-year"><?php echo esc_html($proj['year']); ?></span>
                                            <?php endif; ?>
                                            <span class="work-project-arrow" aria-hidden="true">↗</span>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <div class="work-empty-card">
                                    <span class="work-empty-badge">Área activa · Casos en preparación</span>
                                    <p class="work-empty-note"><?php echo esc_html($spec['empty_note']); ?></p>
                                    <div class="work-empty-actions">
                                        <a href="<?php echo esc_url($contact_url); ?>" class="work-empty-link" data-transition-label="Contact">
                                            <?php echo esc_html($empty_cta_text); ?> <span aria-hidden="true">↗</span>
                                        </a>
                                        <a href="<?php echo esc_url($work_url); ?>" class="work-empty-link work-empty-link--muted" data-transition-label="Work">
                                            Explorar proyectos publicados <span aria-hidden="true">↗</span>
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <!-- Modal Flotante Único (poblado bajo demanda en escritorio por assets/js/main.js) -->
        <div class="modal-preview-wrapper" id="previewModal" aria-hidden="true">
            <div class="modal-preview-slider" id="previewSlider"></div>
        </div>
    </div>
</section>