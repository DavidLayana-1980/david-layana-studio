<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

const STUDIO_OPTIONS_KEY = 'studio_theme_options';

/**
 * Definición de redes sociales soportadas en todo el sitio.
 *
 * @return array<string, array{label: string, placeholder: string}>
 */
function studio_get_social_networks_schema(): array
{
    return [
        'linkedin' => [
            'label'       => 'LinkedIn',
            'placeholder' => 'https://www.linkedin.com/in/tu-perfil/',
        ],
        'youtube' => [
            'label'       => 'YouTube',
            'placeholder' => 'https://www.youtube.com/@tu-canal',
        ],
        'instagram' => [
            'label'       => 'Instagram',
            'placeholder' => 'https://www.instagram.com/tu-usuario/',
        ],
        'facebook' => [
            'label'       => 'Facebook',
            'placeholder' => 'https://www.facebook.com/tu-pagina/',
        ],
        'behance' => [
            'label'       => 'Behance',
            'placeholder' => 'https://www.behance.net/tu-usuario',
        ],
        'github' => [
            'label'       => 'GitHub',
            'placeholder' => 'https://github.com/tu-usuario',
        ],
        'tiktok' => [
            'label'       => 'TikTok',
            'placeholder' => 'https://www.tiktok.com/@tu-usuario',
        ],
    ];
}

/**
 * Valores predeterminados del tema (conservan la identidad y enlaces ya presentes en el repositorio).
 * Los campos sin cuenta verificada (ej. YouTube) inician vacíos y no se muestran hasta configurarlos.
 *
 * @return array<string, mixed>
 */
function studio_get_default_options(): array
{
    $admin_email  = sanitize_email((string) get_option('admin_email'));
    $default_mail = is_email($admin_email) ? $admin_email : 'davidlayana@gmail.com';

    return [
        // General y Contacto
        'brand_logo_text'          => 'Code by David Layana',
        'brand_studio_name'        => 'David Layana — Web Studio',
        'contact_email'            => 'davidlayana@gmail.com',
        'contact_recipient_email'  => $default_mail,
        'contact_phone_display'    => '+593 96 311 3566',
        'contact_phone_href'       => '+593963113566',
        'studio_location'          => 'Guayaquil, Ecuador',
        'hero_location_line1'      => 'Located',
        'hero_location_line2'      => 'in Ecuador',
        'studio_timezone'          => 'America/Guayaquil',
        'studio_modality'          => 'Remoto · Proyectos Globales',
        'author_bio_blog'          => 'Diseñador y desarrollador enfocado en criterio visual, arquitectura web y automatizaciones de IA.',
        'author_bio_work'          => 'Arquitectura web a medida, comercio electrónico B2B y automatizaciones con IA.',
        'footer_cta_label'         => 'Disponible para nuevos proyectos',
        'footer_copyright'         => 'David Layana — Web Studio',
        'privacy_page_id'          => 0,

        // Redes Sociales (vacío = oculto automáticamente en todo el sitio)
        'social_linkedin'          => 'https://www.linkedin.com/in/davidlayana/',
        'social_youtube'           => '',
        'social_instagram'         => 'https://www.instagram.com/davidlayana/',
        'social_facebook'          => 'https://www.facebook.com/davidlayana/',
        'social_behance'           => 'https://www.behance.net/davidlayana',
        'social_github'            => 'https://github.com/DavidLayana-1980',
        'social_tiktok'            => 'https://www.tiktok.com/@davidlayana',

        // Portada (Hero & Servicios)
        'enable_preloader'         => 1,
        'hero_portrait_id'         => 0,
        'hero_portrait_alt'        => 'David Layana',
        'hero_role_line1'          => 'Freelance',
        'hero_role_line2'          => 'Designer & Developer',
        'hero_marquee_text'        => 'David Layana — Web Studio — David Layana — Web Studio — ',
        'services_kicker'          => '( Servicios & Casos de Estudio )',
        'services_title'           => 'Soluciones de Próxima Generación',
        'services_all_btn_text'    => 'Ver todos los proyectos',
        'services_empty_cta_text'  => 'Consultar sobre esta área',

        // Página About
        'about_kicker'             => '( Criterio, Oficio & Movilidad )',
        'about_title_html'         => 'Software con <em>propósito</em>, arquitectura limpia y <em>libertad técnica</em>.',
        'about_col1_label'         => '01 / Enfoque profesional',
        'about_col1_heading'       => 'Desarrollo web a medida, sin el lastre de los plugins innecesarios.',
        'about_col1_body'          => "Trabajo en la intersección entre el diseño editorial y la ingeniería limpia. En lugar de ensamblar sitios frágiles a base de plantillas genéricas y decenas de plugins que nadie controla, diseño y programo arquitecturas propias en WordPress y JavaScript moderno pensadas para durar años.\n\nCada proyecto parte del problema real del negocio: claridad de mensaje, velocidad de carga real, mantenimiento sencillo para tu equipo y control absoluto del código fuente.",
        'about_col2_label'         => '02 / Trayectoria & movilidad',
        'about_col2_heading_html'  => 'Oficio independiente con visión de <em>nómada digital</em>.',
        'about_col2_body'          => "Desde Ecuador colaboro de forma directa con fundadores, estudios y empresas B2B en distintos husos horarios. La movilidad geográfica no es una moda: es la consecuencia natural de trabajar con procesos asíncronos claros, código versionado y entregas predecibles.\n\nMenos reuniones vacías, más criterio técnico y comunicación directa con quien diseña y escribe cada línea de tu plataforma.",
        'about_show_pillars'       => 1,
        'about_pillars_kicker'     => '( Principios de Trabajo )',
        'about_pillars_title'      => 'Tres pilares que sostienen cada entrega',
        'about_pillar_1_num'       => '01',
        'about_pillar_1_title'     => 'Arquitectura sin deuda técnica',
        'about_pillar_1_desc'      => 'Cada línea tiene una razón de ser. Construyo temas personalizados en WordPress, PHP estricto y JavaScript nativo pensados para cargar rápido, sin constructores visuales pesados ni capas de plugins que comprometan la estabilidad.',
        'about_pillar_2_num'       => '02',
        'about_pillar_2_title'     => 'IA con criterio humano',
        'about_pillar_2_desc'      => 'Integro modelos de lenguaje, agentes y automatizaciones donde realmente multiplican la capacidad operativa — no como adorno. La tecnología ejecuta; el criterio estratégico, editorial y de negocio sigue siendo humano.',
        'about_pillar_3_num'       => '03',
        'about_pillar_3_title'     => 'Diseño funcional',
        'about_pillar_3_desc'      => 'La estética minimalista no consiste en quitar elementos, sino en dejar únicamente lo que comunica y convierte. Tipografía cuidada, jerarquía visual clara y micro-interacciones fluidas al servicio del propósito.',
        'about_show_stack'         => 1,
        'about_stack_kicker'       => '( Stack Tecnológico )',
        'about_stack_title'        => 'Herramientas elegidas por longevidad y rendimiento',
        'about_stack_1_cat'        => 'Core & Arquitectura',
        'about_stack_1_items'      => 'WordPress Custom Architecture, PHP 8+ (Strict Types), Custom Post Types & Meta API, REST API / Webhooks, MySQL',
        'about_stack_2_cat'        => 'Frontend & Movimiento',
        'about_stack_2_items'      => 'JavaScript (ES6+), HTML5 Semántico, CSS3 Moderno / Grid, GSAP & ScrollTrigger, Lenis Smooth Scroll',
        'about_stack_3_cat'        => 'IA & Automatización',
        'about_stack_3_items'      => 'Python, LLMs & Prompt Engineering, Agentes Autónomos, n8n Workflows, Integraciones API B2B',
        'about_stack_4_cat'        => 'Rendimiento & Operación',
        'about_stack_4_items'      => 'Optimización Core Web Vitals, SEO Técnico Estructural, Git / GitHub Actions, CI/CD, Seguridad & Hardening WP',
        'about_cta_kicker'         => '( Siguiente paso )',
        'about_cta_title_html'     => '¿Construimos algo con <em>criterio</em>?',
        'about_cta_primary_text'   => 'Iniciar conversación',
        'about_cta_secondary_text' => 'Ver casos de estudio',

        // Página Contact
        'contact_kicker'           => '( Hablemos )',
        'contact_title_html'       => 'Iniciemos un proyecto con <em>criterio</em>.',
        'contact_portrait_id'      => 0,
        'contact_service_options'  => "Desarrollo Web a Medida\nAgentes IA & Automatización\nRendimiento & SEO Técnico\nConsultoría / Otro",
        'contact_submit_text'      => 'Enviar mensaje',
        'contact_privacy_label'    => 'Acepto que mis datos de contacto se utilicen únicamente para responder a esta consulta.',
        'contact_success_msg'      => 'Mensaje recibido. Gracias por escribir — te responderé muy pronto.',

        // SEO y Metadatos
        'seo_site_description'     => 'Portafolio profesional de David Layana — Web Studio. Desarrollo web a medida en WordPress, diseño UI/UX, automatizaciones con IA y SEO técnico.',
        'seo_work_title'           => 'Portafolio y Casos de Estudio',
        'seo_work_kicker'          => '( Portafolio & Arquitectura Digital )',
        'seo_work_heading'         => 'Creando productos digitales con criterio',
        'seo_work_description'     => 'Casos de estudio y proyectos de desarrollo web a medida, arquitectura WordPress, automatizaciones con IA y optimización técnica.',
        'seo_blog_kicker'          => '( Pensamiento, Diseño & Era Digital )',
        'seo_blog_heading'         => 'Escritos & Criterio',
        'seo_blog_description'     => 'Artículos y ensayos sobre diseño funcional, arquitectura web limpia, inteligencia artificial y criterio digital.',
        'seo_default_og_image_id'  => 0,
    ];
}

/**
 * Obtiene todas las opciones combinadas con defaults.
 * Preserva explícitamente valores vacíos guardados por el usuario (ej. una red social desactivada).
 *
 * @return array<string, mixed>
 */
function studio_get_options(): array
{
    if (isset($GLOBALS['studio_options_cache']) && is_array($GLOBALS['studio_options_cache'])) {
        return $GLOBALS['studio_options_cache'];
    }

    $defaults = studio_get_default_options();
    $saved    = get_option(STUDIO_OPTIONS_KEY, []);
    if (!is_array($saved)) {
        $saved = [];
    }

    $GLOBALS['studio_options_cache'] = array_merge($defaults, $saved);
    return $GLOBALS['studio_options_cache'];
}

/**
 * Limpia la caché en memoria cuando se actualizan las opciones en la misma petición.
 */
add_action('update_option_' . STUDIO_OPTIONS_KEY, static function (): void {
    unset($GLOBALS['studio_options_cache']);
});

/**
 * Devuelve una opción individual del estudio.
 *
 * @param mixed $fallback
 * @return mixed
 */
function studio_get_option(string $key, $fallback = '')
{
    $options = studio_get_options();
    if (array_key_exists($key, $options)) {
        return $options[$key];
    }
    return $fallback;
}

/**
 * Sanitiza un título editorial que admite únicamente énfasis <em>.
 */
function studio_sanitize_editorial_html(string $value): string
{
    return wp_kses($value, [
        'em' => ['class' => []],
        'br' => [],
    ]);
}

/**
 * Valida que una URL sea http o https estrictamente.
 */
function studio_sanitize_http_url(string $url): string
{
    $url = trim($url);
    if ($url === '') {
        return '';
    }

    $clean = esc_url_raw($url, ['http', 'https']);
    if ($clean === '' || !preg_match('#^https?://#i', $clean)) {
        return '';
    }

    return $clean;
}

/**
 * Sanitiza el paquete completo de opciones al guardar en wp-admin.
 *
 * @param mixed $raw
 * @return array<string, mixed>
 */
function studio_sanitize_options($raw): array
{
    $defaults = studio_get_default_options();
    if (!is_array($raw)) {
        return $defaults;
    }

    $sanitized = [];

    $text_fields = [
        'brand_logo_text',
        'brand_studio_name',
        'contact_phone_display',
        'studio_location',
        'hero_location_line1',
        'hero_location_line2',
        'studio_modality',
        'footer_cta_label',
        'footer_copyright',
        'hero_portrait_alt',
        'hero_role_line1',
        'hero_role_line2',
        'hero_marquee_text',
        'services_kicker',
        'services_title',
        'services_all_btn_text',
        'services_empty_cta_text',
        'about_kicker',
        'about_col1_label',
        'about_col1_heading',
        'about_col2_label',
        'about_pillars_kicker',
        'about_pillars_title',
        'about_pillar_1_num',
        'about_pillar_1_title',
        'about_pillar_2_num',
        'about_pillar_2_title',
        'about_pillar_3_num',
        'about_pillar_3_title',
        'about_stack_kicker',
        'about_stack_title',
        'about_stack_1_cat',
        'about_stack_2_cat',
        'about_stack_3_cat',
        'about_stack_4_cat',
        'about_cta_kicker',
        'about_cta_primary_text',
        'about_cta_secondary_text',
        'contact_kicker',
        'contact_submit_text',
        'contact_privacy_label',
        'contact_success_msg',
        'seo_work_title',
        'seo_work_kicker',
        'seo_work_heading',
        'seo_blog_kicker',
        'seo_blog_heading',
    ];

    foreach ($text_fields as $field) {
        $val = isset($raw[$field]) ? (string) $raw[$field] : (string) $defaults[$field];
        $sanitized[$field] = sanitize_text_field($val);
    }

    $textarea_fields = [
        'author_bio_blog',
        'author_bio_work',
        'about_col1_body',
        'about_col2_body',
        'about_pillar_1_desc',
        'about_pillar_2_desc',
        'about_pillar_3_desc',
        'about_stack_1_items',
        'about_stack_2_items',
        'about_stack_3_items',
        'about_stack_4_items',
        'contact_service_options',
        'seo_site_description',
        'seo_work_description',
        'seo_blog_description',
    ];

    foreach ($textarea_fields as $field) {
        $val = isset($raw[$field]) ? (string) $raw[$field] : (string) $defaults[$field];
        $sanitized[$field] = sanitize_textarea_field($val);
    }

    $editorial_fields = [
        'about_title_html',
        'about_col2_heading_html',
        'about_cta_title_html',
        'contact_title_html',
    ];

    foreach ($editorial_fields as $field) {
        $val = isset($raw[$field]) ? (string) $raw[$field] : (string) $defaults[$field];
        $sanitized[$field] = studio_sanitize_editorial_html($val);
    }

    // Emails
    foreach (['contact_email', 'contact_recipient_email'] as $email_field) {
        $candidate = isset($raw[$email_field]) ? sanitize_email((string) $raw[$email_field]) : '';
        $sanitized[$email_field] = ($candidate === '' || is_email($candidate)) ? $candidate : (string) $defaults[$email_field];
    }

    // Teléfono para atributo href="tel:..."
    $raw_phone_href = isset($raw['contact_phone_href']) ? (string) $raw['contact_phone_href'] : '';
    $sanitized['contact_phone_href'] = preg_replace('/[^0-9+]/', '', $raw_phone_href) ?? '';

    // Zona horaria IANA válida
    $tz = isset($raw['studio_timezone']) ? sanitize_text_field((string) $raw['studio_timezone']) : (string) $defaults['studio_timezone'];
    $valid_timezones = timezone_identifiers_list();
    $sanitized['studio_timezone'] = in_array($tz, $valid_timezones, true) ? $tz : (string) $defaults['studio_timezone'];

    // Enteros (IDs de medios y páginas)
    foreach (['hero_portrait_id', 'contact_portrait_id', 'seo_default_og_image_id', 'privacy_page_id'] as $int_field) {
        $sanitized[$int_field] = isset($raw[$int_field]) ? absint($raw[$int_field]) : 0;
    }

    // Checkboxes booleanos
    foreach (['enable_preloader', 'about_show_pillars', 'about_show_stack'] as $bool_field) {
        $sanitized[$bool_field] = !empty($raw[$bool_field]) ? 1 : 0;
    }

    // Redes sociales (si el usuario la deja vacía, se guarda vacía y no se muestra)
    foreach (array_keys(studio_get_social_networks_schema()) as $network) {
        $key     = 'social_' . $network;
        $raw_url = isset($raw[$key]) ? (string) $raw[$key] : '';
        $sanitized[$key] = studio_sanitize_http_url($raw_url);
    }

    return $sanitized;
}

/**
 * Devuelve únicamente las redes sociales con URL válida configurada.
 *
 * @return array<int, array{key: string, label: string, url: string}>
 */
function studio_get_active_social_links(): array
{
    $schema = studio_get_social_networks_schema();
    $active = [];

    foreach ($schema as $key => $meta) {
        $url = studio_sanitize_http_url((string) studio_get_option('social_' . $key, ''));
        if ($url === '') {
            continue;
        }
        $active[] = [
            'key'   => $key,
            'label' => $meta['label'],
            'url'   => $url,
        ];
    }

    return $active;
}

/**
 * Devuelve un icono SVG accesible (decorativo) para cada red social.
 */
function studio_render_social_icon_svg(string $key): string
{
    $icons = [
        'linkedin'  => '<svg class="social-svg-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>',
        'youtube'   => '<svg class="social-svg-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/></svg>',
        'instagram' => '<svg class="social-svg-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>',
        'facebook'  => '<svg class="social-svg-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>',
        'behance'   => '<svg class="social-svg-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 7h5.2a2.8 2.8 0 0 1 0 5.6H3V7z"/><path d="M3 12.6h5.8a2.9 2.9 0 0 1 0 5.8H3v-5.8z"/><path d="M15 8h5"/><path d="M14 14.5h7a3.5 3.5 0 1 0-1.1 2.7"/></svg>',
        'github'    => '<svg class="social-svg-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/></svg>',
        'tiktok'    => '<svg class="social-svg-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/></svg>',
    ];

    return $icons[$key] ?? '';
}

/**
 * Resuelve la URL de retrato para Hero o Contact con fallback al retrato incluido en el tema.
 */
function studio_get_portrait_data(string $context = 'hero'): array
{
    $fallback_url  = get_template_directory_uri() . '/assets/images/profile.png';
    $alt           = (string) studio_get_option('hero_portrait_alt', 'David Layana');
    $attachment_id = 0;

    if ($context === 'contact') {
        $attachment_id = absint(studio_get_option('contact_portrait_id', 0));
    }
    if ($attachment_id === 0) {
        $attachment_id = absint(studio_get_option('hero_portrait_id', 0));
    }

    if ($attachment_id > 0) {
        $img_src = wp_get_attachment_image_src($attachment_id, $context === 'contact' ? 'medium' : 'large');
        if (is_array($img_src) && !empty($img_src[0])) {
            $meta_alt = trim((string) get_post_meta($attachment_id, '_wp_attachment_image_alt', true));
            return [
                'id'     => $attachment_id,
                'url'    => (string) $img_src[0],
                'width'  => (int) ($img_src[1] ?? 474),
                'height' => (int) ($img_src[2] ?? 526),
                'alt'    => $meta_alt !== '' ? $meta_alt : $alt,
            ];
        }
    }

    return [
        'id'     => 0,
        'url'    => $fallback_url,
        'width'  => 474,
        'height' => 526,
        'alt'    => $alt !== '' ? $alt : 'David Layana',
    ];
}

/**
 * Resuelve la URL de la página de Política de Privacidad (si existe y está publicada).
 */
function studio_get_privacy_url(): string
{
    $page_id = absint(studio_get_option('privacy_page_id', 0));
    if ($page_id > 0 && get_post_status($page_id) === 'publish') {
        $url = get_permalink($page_id);
        if (is_string($url) && $url !== '') {
            return $url;
        }
    }

    if (function_exists('get_privacy_policy_url')) {
        $wp_privacy = (string) get_privacy_policy_url();
        if ($wp_privacy !== '') {
            return $wp_privacy;
        }
    }

    return '';
}

/**
 * Opciones de servicio para el formulario de contacto.
 *
 * @return string[]
 */
function studio_get_contact_service_options(): array
{
    $raw   = (string) studio_get_option('contact_service_options', '');
    $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
    $items = [];

    foreach ($lines as $line) {
        $clean = trim($line);
        if ($clean !== '') {
            $items[] = $clean;
        }
    }

    if (empty($items)) {
        return ['Desarrollo Web a Medida', 'Consultoría / Otro'];
    }

    return $items;
}

/**
 * Pilares configurables de About (omite cualquier pilar vacío).
 *
 * @return array<int, array{num: string, title: string, desc: string}>
 */
function studio_get_about_pillars(): array
{
    $pillars = [];
    for ($i = 1; $i <= 3; $i++) {
        $title = trim((string) studio_get_option("about_pillar_{$i}_title", ''));
        $desc  = trim((string) studio_get_option("about_pillar_{$i}_desc", ''));
        if ($title === '' && $desc === '') {
            continue;
        }
        $num = trim((string) studio_get_option("about_pillar_{$i}_num", sprintf('%02d', $i)));
        $pillars[] = [
            'num'   => $num !== '' ? $num : sprintf('%02d', $i),
            'title' => $title,
            'desc'  => $desc,
        ];
    }
    return $pillars;
}

/**
 * Grupos de stack configurables de About (omite grupos vacíos).
 *
 * @return array<int, array{category: string, items: string[]}>
 */
function studio_get_about_stack(): array
{
    $groups = [];
    for ($i = 1; $i <= 4; $i++) {
        $category = trim((string) studio_get_option("about_stack_{$i}_cat", ''));
        $raw_list = trim((string) studio_get_option("about_stack_{$i}_items", ''));
        if ($category === '' || $raw_list === '') {
            continue;
        }

        $parts = preg_split('/[\r\n,]+/', $raw_list) ?: [];
        $items = [];
        foreach ($parts as $part) {
            $trimmed = trim($part);
            if ($trimmed !== '') {
                $items[] = $trimmed;
            }
        }

        if (!empty($items)) {
            $groups[] = [
                'category' => $category,
                'items'    => $items,
            ];
        }
    }

    return $groups;
}

/**
 * Convierte párrafos separados por saltos de línea en un arreglo limpio.
 *
 * @return string[]
 */
function studio_split_paragraphs(string $text): array
{
    $blocks = preg_split('/\R{2,}/', trim($text)) ?: [];
    $result = [];
    foreach ($blocks as $block) {
        $clean = trim($block);
        if ($clean !== '') {
            $result[] = $clean;
        }
    }
    return $result;
}

/**
 * Especialidades base para siembra inicial no destructiva o respaldo seguro.
 *
 * @return array<int, array<string, mixed>>
 */
function studio_get_default_specialties_seed(): array
{
    return [
        [
            'slug'       => 'desarrollo-web-ui-ux',
            'title'      => 'Desarrollo Web & UI/UX',
            'num'        => '01',
            'order'      => 10,
            'tech'       => 'GSAP / Lenis / Custom Themes',
            'empty_note' => 'Área de servicio activa. Próximamente se publicarán nuevos casos de estudio documentados.',
        ],
        [
            'slug'       => 'agentes-ia-flujos-autonomos',
            'title'      => 'Agentes IA & Flujos Autónomos',
            'num'        => '02',
            'order'      => 20,
            'tech'       => 'LLMs / APIs / n8n / Python',
            'empty_note' => 'Área de servicio activa en documentación. Los primeros casos de estudio de automatización e IA se publicarán próximamente.',
        ],
        [
            'slug'       => 'rendimiento-seo-tecnico',
            'title'      => 'Rendimiento & SEO Técnico',
            'num'        => '03',
            'order'      => 30,
            'tech'       => 'Core Web Vitals / Arquitectura Limpia',
            'empty_note' => 'Área de servicio activa en documentación. Próximamente se publicarán casos de auditoría técnica y rendimiento.',
        ],
    ];
}

/**
 * Devuelve las especialidades administradas desde WordPress → Work → Especialidades.
 * Incluye categorías sin casos publicados para mantener las áreas activas visibles.
 *
 * @return array<int, array{term_id: int, slug: string, title: string, num: string, tech: string, empty_note: string, description: string, order: int, link: string}>
 */
function studio_get_specialties(bool $include_hidden = false): array
{
    $terms = get_terms([
        'taxonomy'   => 'specialty',
        'hide_empty' => false,
    ]);

    if (is_wp_error($terms) || empty($terms)) {
        $fallback = [];
        foreach (studio_get_default_specialties_seed() as $seed) {
            $fallback[] = [
                'term_id'     => 0,
                'slug'        => (string) $seed['slug'],
                'title'       => (string) $seed['title'],
                'num'         => (string) $seed['num'],
                'tech'        => (string) $seed['tech'],
                'empty_note'  => (string) $seed['empty_note'],
                'description' => '',
                'order'       => (int) $seed['order'],
                'link'        => home_url('/work/'),
            ];
        }
        return $fallback;
    }

    $seed_by_slug = [];
    foreach (studio_get_default_specialties_seed() as $seed) {
        $seed_by_slug[$seed['slug']] = $seed;
    }

    $items    = [];
    $auto_idx = 1;

    foreach ($terms as $term) {
        if (!$term instanceof \WP_Term) {
            continue;
        }

        $visible_meta = get_term_meta($term->term_id, '_specialty_visible', true);
        $is_visible   = ($visible_meta === '' || $visible_meta === '1' || $visible_meta === 1);
        if (!$include_hidden && !$is_visible) {
            continue;
        }

        $seed = $seed_by_slug[$term->slug] ?? null;

        $order_meta = get_term_meta($term->term_id, '_specialty_order', true);
        $order      = ($order_meta !== '') ? (int) $order_meta : ($seed ? (int) $seed['order'] : ($auto_idx * 100));

        $num_meta = trim((string) get_term_meta($term->term_id, '_specialty_number', true));
        $num      = $num_meta !== '' ? $num_meta : ($seed ? (string) $seed['num'] : sprintf('%02d', $auto_idx));

        $tech_meta = trim((string) get_term_meta($term->term_id, '_specialty_tech', true));
        $tech      = $tech_meta !== '' ? $tech_meta : ($seed ? (string) $seed['tech'] : '');

        $empty_meta = trim((string) get_term_meta($term->term_id, '_specialty_empty_note', true));
        $empty_note = $empty_meta !== ''
            ? $empty_meta
            : ($term->description !== ''
                ? $term->description
                : ($seed ? (string) $seed['empty_note'] : 'Área de servicio activa. Próximamente se incorporarán casos de estudio documentados.'));

        $term_link = get_term_link($term);

        $items[] = [
            'term_id'     => $term->term_id,
            'slug'        => $term->slug,
            'title'       => $term->name,
            'num'         => $num,
            'tech'        => $tech,
            'empty_note'  => $empty_note,
            'description' => (string) $term->description,
            'order'       => $order,
            'link'        => is_string($term_link) ? $term_link : home_url('/work/'),
        ];
        $auto_idx++;
    }

    usort($items, static function (array $a, array $b): int {
        if ($a['order'] === $b['order']) {
            return strcmp($a['title'], $b['title']);
        }
        return $a['order'] <=> $b['order'];
    });

    return $items;
}