<?php

/**
 * Template Name: About Page
 *
 * Plantilla minimalista para /about/ — custom-studio
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$contact_page = get_page_by_path('contact');
$contact_url  = $contact_page ? get_permalink($contact_page) : home_url('/contact/');
$work_url     = get_post_type_archive_link('work') ?: home_url('/work/');

$pillars = [
    [
        'num'   => '01',
        'title' => 'Arquitectura sin deuda técnica',
        'desc'  => 'Cada línea tiene una razón de ser. Construyo temas personalizados en WordPress, PHP estricto y JavaScript nativo que cargan en milisegundos, sin constructores visuales pesados ni capas de plugins que comprometan la estabilidad.',
    ],
    [
        'num'   => '02',
        'title' => 'IA con criterio humano',
        'desc'  => 'Integro modelos de lenguaje, agentes y automatizaciones donde realmente multiplican la capacidad operativa — no como adorno. La tecnología ejecuta; el criterio estratégico, editorial y de negocio sigue siendo humano.',
    ],
    [
        'num'   => '03',
        'title' => 'Diseño funcional',
        'desc'  => 'La estética minimalista no consiste en quitar elementos, sino en dejar únicamente lo que comunica y convierte. Tipografía cuidada, jerarquía visual clara y micro-interacciones fluidas al servicio del propósito.',
    ],
];

$stack_groups = [
    [
        'category' => 'Core & Arquitectura',
        'items'    => ['WordPress Custom Architecture', 'PHP 8+ (Strict Types)', 'Custom Post Types & Meta API', 'REST API / Webhooks', 'MySQL'],
    ],
    [
        'category' => 'Frontend & Movimiento',
        'items'    => ['JavaScript (ES6+)', 'HTML5 Semántico', 'CSS3 Moderno / Grid', 'GSAP & ScrollTrigger', 'Lenis Smooth Scroll'],
    ],
    [
        'category' => 'IA & Automatización',
        'items'    => ['Python', 'LLMs & Prompt Engineering', 'Agentes Autónomos', 'n8n Workflows', 'Integraciones API B2B'],
    ],
    [
        'category' => 'Rendimiento & Operación',
        'items'    => ['Core Web Vitals 100', 'SEO Técnico Estructural', 'Git / GitHub Actions', 'CI/CD', 'Seguridad & Hardening WP'],
    ],
];
?>

<main class="studio-page-main about-page-main">
    <div class="studio-page-container">
        <!-- Encabezado Editorial -->
        <header class="studio-page-hero">
            <span class="label">( Criterio, Oficio &amp; Movilidad )</span>
            <h1 class="studio-hero-title">
                Software con <em class="editorial-italic">propósito</em>, arquitectura limpia y <em class="editorial-italic">libertad técnica</em>.
            </h1>
        </header>

        <!-- Dos Columnas: Enfoque Profesional + Trayectoria & Visión Nómada -->
        <section class="about-narrative-grid" aria-label="Enfoque profesional y trayectoria">
            <div class="about-narrative-col">
                <span class="about-sub-label">01 / Enfoque profesional</span>
                <h2 class="about-col-heading">Desarrollo web a medida, sin el lastre de los plugins innecesarios.</h2>
                <p class="about-body-copy">
                    Trabajo en la intersección entre el diseño editorial y la ingeniería limpia. En lugar de ensamblar sitios frágiles a base de plantillas genéricas y decenas de plugins que nadie controla, diseño y programo arquitecturas propias en WordPress y JavaScript moderno pensadas para durar años.
                </p>
                <p class="about-body-copy">
                    Cada proyecto parte del problema real del negocio: claridad de mensaje, velocidad de carga real, mantenimiento sencillo para tu equipo y control absoluto del código fuente.
                </p>
            </div>

            <div class="about-narrative-col">
                <span class="about-sub-label">02 / Trayectoria &amp; movilidad</span>
                <h2 class="about-col-heading">Oficio independiente con visión de <em class="editorial-italic">nómada digital</em>.</h2>
                <p class="about-body-copy">
                    Desde Ecuador colaboro de forma directa con fundadores, estudios y empresas B2B en distintos husos horarios. La movilidad geográfica no es una moda: es la consecuencia natural de trabajar con procesos asíncronos claros, código versionado y entregas predecibles.
                </p>
                <p class="about-body-copy">
                    Menos reuniones vacías, más criterio técnico y comunicación directa con quien diseña y escribe cada línea de tu plataforma.
                </p>

                <div class="about-live-meta">
                    <div>
                        <span class="meta-kicker">Ubicación actual</span>
                        <span class="meta-val" data-live-location-inline>Guayaquil, Ecuador</span>
                    </div>
                    <div>
                        <span class="meta-kicker">Modalidad</span>
                        <span class="meta-val">Remoto &middot; Proyectos Globales</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Tres Bloques de Pilares -->
        <section class="about-pillars-section" aria-label="Pilares de trabajo">
            <header class="section-intro-bar">
                <span class="label">( Principios de Trabajo )</span>
                <h2 class="section-subtitle">Tres pilares que sostienen cada entrega</h2>
            </header>

            <div class="about-pillars-grid">
                <?php foreach ($pillars as $pillar) : ?>
                    <article class="about-pillar-card">
                        <span class="pillar-num"><?php echo esc_html($pillar['num']); ?></span>
                        <h3 class="pillar-title"><?php echo esc_html($pillar['title']); ?></h3>
                        <p class="pillar-desc"><?php echo esc_html($pillar['desc']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Listado Limpio del Stack Tecnológico -->
        <section class="about-stack-section" aria-label="Stack tecnológico">
            <header class="section-intro-bar">
                <span class="label">( Stack Tecnológico )</span>
                <h2 class="section-subtitle">Herramientas elegidas por longevidad y rendimiento</h2>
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

        <!-- Cierre CTA con botones líquidos #455ce9 -->
        <section class="about-cta-band">
            <div>
                <span class="label">( Siguiente paso )</span>
                <h2 class="about-cta-title">¿Construimos algo con <em class="editorial-italic">criterio</em>?</h2>
            </div>
            <div class="about-cta-actions">
                <a href="<?php echo esc_url($contact_url); ?>" class="btn-liquid btn-liquid--primary" data-transition-label="Contact">
                    Iniciar conversación ↗
                </a>
                <a href="<?php echo esc_url($work_url); ?>" class="btn-liquid" data-transition-label="Work">
                    Ver casos de estudio ↗
                </a>
            </div>
        </section>
    </div>
</main>

<?php
get_footer();
