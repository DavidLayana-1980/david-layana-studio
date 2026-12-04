<?php

/**
 * Showcase de Especialidades & Proyectos + Modal Preview sincronizado
 */

if (!defined('ABSPATH')) {
  exit;
}

$specialties = [
  [
    'num'   => '01',
    'slug'  => 'desarrollo-web-ui-ux',
    'title' => 'Desarrollo Web & UI/UX',
    'tech'  => 'GSAP / Lenis / Custom Themes',
  ],
  [
    'num'   => '02',
    'slug'  => 'agentes-ia-flujos-autonomos',
    'title' => 'Agentes IA & Flujos Autónomos',
    'tech'  => 'LLMs / APIs / n8n / Python',
  ],
  [
    'num'   => '03',
    'slug'  => 'rendimiento-seo-tecnico',
    'title' => 'Rendimiento & SEO Técnico',
    'tech'  => 'Core Web Vitals 100 / Arquitectura Limpia',
  ],
];

$all_preview_media = [];
?>

<section class="work-section" id="work">
  <div class="work-container">
    <header class="work-header work-header--flex">
      <div>
        <span class="label">( Servicios &amp; Casos de Estudio )</span>
        <h2 class="section-title">Soluciones de Próxima Generación</h2>
      </div>
      <a href="<?php echo esc_url(get_post_type_archive_link('work') ?: home_url('/work/')); ?>" class="nav-item work-all-btn">
        Ver todos los proyectos ↗
      </a>
    </header>

    <div class="services-list" id="servicesList">
      <?php foreach ($specialties as $idx => $spec) :
        $projects_query = new WP_Query([
          'post_type'      => 'work',
          'posts_per_page' => 6,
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

        // Recolectamos los proyectos primero para asignar la primera imagen también al hover del servicio
        $specialty_projects  = [];
        $specialty_thumb_url = '';

        if ($projects_query->have_posts()) {
          while ($projects_query->have_posts()) {
            $projects_query->the_post(); // CORREGIDO: era "$projects_query . the_post()"
            $project_id  = get_the_ID();
            $preview_url = studio_get_work_preview_image($project_id);

            if ($specialty_thumb_url === '' && $preview_url !== '') {
              $specialty_thumb_url = $preview_url;
            }

            $media_idx = -1;
            if ($preview_url !== '') {
              $media_idx           = count($all_preview_media);
              $all_preview_media[] = [
                'url'   => $preview_url,
                'title' => get_the_title(),
              ];
            }

            $specialty_projects[] = [
              'permalink'   => get_permalink(),
              'title'       => get_the_title(),
              'role'        => (string) get_post_meta($project_id, '_work_role', true),
              'year'        => (string) get_post_meta($project_id, '_work_year', true),
              'preview_url' => $preview_url,
              'media_idx'   => $media_idx,
            ];
          }
          wp_reset_postdata();
        }

        // Índice de preview para el encabezado de especialidad (apunta a su primer proyecto con imagen)
        $spec_media_idx = -1;
        if ($specialty_thumb_url !== '') {
          foreach ($specialty_projects as $sp) {
            if ($sp['media_idx'] >= 0) {
              $spec_media_idx = $sp['media_idx'];
              break;
            }
          }
        }
      ?>
        <article class="service-item" data-index="<?php echo esc_attr((string) $idx); ?>">
          <button
            type="button"
            class="service-link service-accordion-trigger<?php echo $specialty_thumb_url !== '' ? ' js-preview-trigger' : ''; ?>"
            aria-expanded="false"
            <?php if ($specialty_thumb_url !== '') : ?>
            data-preview-image="<?php echo esc_url($specialty_thumb_url); ?>"
            data-preview-title="<?php echo esc_attr($spec['title']); ?>"
            data-media-idx="<?php echo esc_attr((string) $spec_media_idx); ?>"
            <?php endif; ?>>
            <div class="service-content-wrap">
              <div class="service-title-wrap">
                <span class="service-num"><?php echo esc_html($spec['num']); ?></span>
                <h3 class="service-name"><?php echo esc_html($spec['title']); ?></h3>
              </div>
              <span class="service-category"><?php echo esc_html($spec['tech']); ?></span>
            </div>
            <div class="service-arrow service-plus" aria-hidden="true">+</div>
          </button>

          <!-- Panel Desplegable con los Proyectos de esta Especialidad -->
          <div class="service-accordion-panel">
            <div class="service-accordion-inner">
              <?php if (!empty($specialty_projects)) : ?>
                <?php foreach ($specialty_projects as $proj) : ?>
                  <a
                    href="<?php echo esc_url($proj['permalink']); ?>"
                    class="work-project-row<?php echo $proj['preview_url'] !== '' ? ' js-preview-trigger' : ''; ?>"
                    data-media-idx="<?php echo esc_attr((string) $proj['media_idx']); ?>"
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
                <p class="work-empty-note">
                  Casos de estudio en preparación para esta especialidad.
                  <a href="<?php echo esc_url(get_post_type_archive_link('work') ?: home_url('/work/')); ?>">Explorar archivo completo ↗</a>
                </p>
              <?php endif; ?>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <!-- Modal Flotante Único sincronizado por assets/js/main.js -->
    <div class="modal-preview-wrapper" id="previewModal" aria-hidden="true">
      <div class="modal-preview-slider" id="previewSlider">
        <?php foreach ($all_preview_media as $media) : ?>
          <div class="modal-media-item">
            <img
              src="<?php echo esc_url($media['url']); ?>"
              alt="<?php echo esc_attr($media['title']); ?>"
              loading="eager"
              decoding="async">
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>