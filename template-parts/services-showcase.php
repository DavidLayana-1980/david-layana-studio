<?php
$theme_uri = get_template_directory_uri();

$specialties = [
    [
        'num'   => '01',
        'slug'  => 'desarrollo-web-ui-ux',
        'title' => 'Desarrollo Web & UI/UX',
        'tech'  => 'GSAP / Lenis / Custom Themes',
        'video' => $theme_uri . '/assets/videos/web-design.webm',
    ],
    [
        'num'   => '02',
        'slug'  => 'agentes-ia-flujos-autonomos',
        'title' => 'Agentes IA & Flujos Autónomos',
        'tech'  => 'LLMs / APIs / n8n / Python',
        'video' => $theme_uri . '/assets/videos/ai-agents.webm',
    ],
    [
        'num'   => '03',
        'slug'  => 'rendimiento-seo-tecnico',
        'title' => 'Rendimiento & SEO Técnico',
        'tech'  => 'Core Web Vitals 100 / Arquitectura Limpia',
        'video' => $theme_uri . '/assets/videos/performance.webm',
    ],
];
?>
<section class="work-section" id="work">
  <div class="work-container">
    <header class="work-header" style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:24px;">
      <div>
        <span class="label">( Servicios & Casos de Estudio )</span>
        <h2 class="section-title">Soluciones de Próxima Generación</h2>
      </div>
      <a href="<?php echo esc_url(get_post_type_archive_link('work')); ?>" class="nav-item" style="border:1px solid var(--border-subtle); padding:14px 28px; border-radius:100px; font-size:0.95rem;">
        Ver todos los proyectos ↗
      </a>
    </header>

    <div class="services-list" id="servicesList">
      <?php foreach ($specialties as $idx => $spec) :
        $projects_query = new WP_Query([
            'post_type'      => 'work',
            'posts_per_page' => 6,
            'orderby'        => 'menu_order date',
            'order'          => 'DESC',
            'tax_query'      => [
                [
                    'taxonomy' => 'specialty',
                    'field'    => 'slug',
                    'terms'    => $spec['slug'],
                ],
            ],
        ]);
      ?>
        <article class="service-item" data-index="<?php echo esc_attr((string) $idx); ?>">
          <button type="button" class="service-link service-accordion-trigger" aria-expanded="false" style="width:100%; background:none; border:none; text-align:left; cursor:pointer; font-family:inherit;">
            <div class="service-content-wrap">
              <div class="service-title-wrap">
                <span class="service-num"><?php echo esc_html($spec['num']); ?></span>
                <h3 class="service-name"><?php echo esc_html($spec['title']); ?></h3>
              </div>
              <span class="service-category"><?php echo esc_html($spec['tech']); ?></span>
            </div>
            <div class="service-arrow service-plus" aria-hidden="true" style="font-size:2.2rem; font-weight:300; transition:transform 0.35s ease;">+</div>
          </button>

          <!-- Panel Desplegable con los Proyectos de esta Especialidad -->
          <div class="service-accordion-panel" style="max-height:0; overflow:hidden; transition:max-height 0.45s cubic-bezier(0.76, 0, 0.24, 1);">
            <div style="padding: 0 16px 40px 64px; display:grid; gap:16px;">
              <?php if ($projects_query->have_posts()) : ?>
                <?php while ($projects_query->have_posts()) : $projects_query->the_post();
                  $year = get_post_meta(get_the_ID(), '_work_year', true);
                  $role = get_post_meta(get_the_ID(), '_work_role', true);
                ?>
                  <a href="<?php the_permalink(); ?>" style="display:flex; justify-content:space-between; align-items:center; padding:20px 24px; background:rgba(255,255,255,0.04); border:1px solid var(--border-subtle); border-radius:10px; text-decoration:none; color:#fff; transition:background 0.25s ease;">
                    <div>
                      <strong style="font-size:1.25rem; font-weight:400; display:block;"><?php the_title(); ?></strong>
                      <?php if ($role) : ?>
                        <span style="font-size:0.9rem; color:rgba(255,255,255,0.55);"><?php echo esc_html($role); ?></span>
                      <?php endif; ?>
                    </div>
                    <div style="display:flex; align-items:center; gap:20px;">
                      <?php if ($year) : ?>
                        <span style="font-size:0.9rem; color:rgba(255,255,255,0.5);"><?php echo esc_html($year); ?></span>
                      <?php endif; ?>
                      <span style="font-size:1.3rem;">↗</span>
                    </div>
                  </a>
                <?php endwhile; wp_reset_postdata(); ?>
              <?php else : ?>
                <p style="color:rgba(255,255,255,0.55); font-size:0.95rem;">
                  Casos de estudio en preparación para esta especialidad. <a href="<?php echo esc_url(get_post_type_archive_link('work')); ?>" style="color:#fff; text-decoration:underline;">Explorar archivo completo ↗</a>
                </p>
              <?php endif; ?>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <!-- Modal flotante que sigue al cursor en Desktop -->
    <div class="modal-preview-wrapper" id="previewModal" aria-hidden="true">
      <div class="modal-preview-slider" id="previewSlider">
        <?php foreach ($specialties as $spec) : ?>
          <div class="modal-media-item">
            <video src="<?php echo esc_url($spec['video']); ?>" muted loop playsinline></video>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const triggers = document.querySelectorAll('.service-accordion-trigger');
  triggers.forEach((btn) => {
    btn.addEventListener('click', () => {
      const panel = btn.nextElementSibling;
      const plus = btn.querySelector('.service-plus');
      const isOpen = btn.getAttribute('aria-expanded') === 'true';

      // Cierra los demás paneles
      triggers.forEach((other) => {
        if (other !== btn) {
          other.setAttribute('aria-expanded', 'false');
          other.nextElementSibling.style.maxHeight = '0px';
          other.querySelector('.service-plus').style.transform = 'rotate(0deg)';
        }
      });

      if (!isOpen) {
        btn.setAttribute('aria-expanded', 'true');
        panel.style.maxHeight = panel.scrollHeight + 'px';
        plus.style.transform = 'rotate(45deg)';
      } else {
        btn.setAttribute('aria-expanded', 'false');
        panel.style.maxHeight = '0px';
        plus.style.transform = 'rotate(0deg)';
      }
    });
  });
});
</script>