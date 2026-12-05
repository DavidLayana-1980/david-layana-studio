<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

add_action('init', function () {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'rsd_link');

    // 1. Custom Post Type: Work / Proyectos
    register_post_type('work', [
        'labels' => [
            'name'          => 'Work (Proyectos)',
            'singular_name' => 'Proyecto',
            'add_new'       => 'Añadir Proyecto',
            'add_new_item'  => 'Añadir Nuevo Proyecto',
            'edit_item'     => 'Editar Proyecto',
            'new_item'      => 'Nuevo Proyecto',
            'view_item'     => 'Ver Caso de Estudio',
            'search_items'  => 'Buscar Proyectos',
            'not_found'     => 'No hay proyectos aún',
            'menu_name'     => 'Work',
        ],
        'public'       => true,
        'has_archive'  => 'work',
        'rewrite'      => ['slug' => 'work', 'with_front' => false],
        'menu_icon'    => 'dashicons-portfolio',
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt', 'page-attributes', 'custom-fields'],
        'show_in_rest' => true,
    ]);

    // 2. Taxonomía Jerárquica: Especialidades
    register_taxonomy('specialty', ['work'], [
        'labels' => [
            'name'          => 'Especialidades',
            'singular_name' => 'Especialidad',
            'add_new_item'  => 'Añadir Nueva Especialidad',
        ],
        'hierarchical'      => true,
        'public'            => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => ['slug' => 'especialidad'],
    ]);

    // 3. Taxonomía No Jerárquica: Etiquetas Técnicas
    register_taxonomy('work_tag', ['work'], [
        'labels' => [
            'name'          => 'Etiquetas Técnicas',
            'singular_name' => 'Etiqueta Técnica',
        ],
        'hierarchical'      => false,
        'public'            => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
    ]);
});

// Soporte del tema
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_image_size('work-hero', 1400, 800, true);
    add_image_size('work-preview', 760, 500, true);
});

// Clases deterministas en <body>: aísla el hero gris solo en front-page y fuerza #0a0a0a en todo lo demás
add_filter('body_class', function (array $classes): array {
    if (is_front_page()) {
        $classes[] = 'studio-front-page';
    } else {
        $classes[] = 'studio-dark-page';
    }

    if (is_home() && !is_front_page()) {
        $classes[] = 'blog-archive-body';
    }

    if (is_singular('post')) {
        $classes[] = 'single-article-body';
    }

    if (is_page('about') || is_page_template('page-about.php')) {
        $classes[] = 'studio-about-page';
    }

    if (is_page('contact') || is_page_template('page-contact.php')) {
        $classes[] = 'studio-contact-page';
    }

    return $classes;
});

/**
 * Helper: parsea '_work_gallery' (una URL o ID de adjunto por salto de línea).
 *
 * @return string[]
 */
function studio_get_work_gallery_urls(int $post_id): array
{
    $raw = get_post_meta($post_id, '_work_gallery', true);
    if (!is_string($raw) || trim($raw) === '') {
        return [];
    }

    $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
    $urls  = [];

    foreach ($lines as $line) {
        $entry = trim($line);
        if ($entry === '') {
            continue;
        }

        if (ctype_digit($entry)) {
            $attachment_url = wp_get_attachment_image_url((int) $entry, 'large');
            if (!$attachment_url) {
                $attachment_url = wp_get_attachment_url((int) $entry);
            }
            if ($attachment_url) {
                $urls[] = esc_url_raw($attachment_url);
            }
            continue;
        }

        $clean_url = esc_url_raw($entry);
        if ($clean_url !== '') {
            $urls[] = $clean_url;
        }
    }

    return $urls;
}

/**
 * Helper: devuelve siempre la mejor imagen disponible de un proyecto para el hover preview modal.
 */
function studio_get_work_preview_image(int $post_id): string
{
    $thumb = get_the_post_thumbnail_url($post_id, 'work-preview');
    if ($thumb) {
        return (string) $thumb;
    }

    $large = get_the_post_thumbnail_url($post_id, 'large');
    if ($large) {
        return (string) $large;
    }

    $full = get_the_post_thumbnail_url($post_id, 'full');
    if ($full) {
        return (string) $full;
    }

    $gallery = studio_get_work_gallery_urls($post_id);
    if (!empty($gallery[0])) {
        return $gallery[0];
    }

    return '';
}

/**
 * Helper: etiqueta corta de ruta actual para la cortinilla de transición GSAP.
 */
function studio_get_current_route_label(): string
{
    if (is_front_page()) {
        return 'Home';
    }
    if (is_post_type_archive('work') || is_tax('specialty')) {
        return 'Work';
    }
    if (is_singular('work')) {
        return wp_strip_all_tags(get_the_title()) ?: 'Work';
    }
    if (is_home() || is_category() || is_tag()) {
        return 'Blog';
    }
    if (is_singular('post')) {
        return 'Artículo';
    }
    if (is_page('about') || is_page_template('page-about.php')) {
        return 'About';
    }
    if (is_page('contact') || is_page_template('page-contact.php')) {
        return 'Contact';
    }

    return wp_strip_all_tags(get_the_title()) ?: 'David Layana';
}

/**
 * Helper: procesa el formulario nativo de page-contact.php con wp_mail() (sin plugins).
 *
 * @return array{status: string, message: string, values: array<string, string>}
 */
function studio_process_contact_form(): array
{
    $default_values = [
        'name'    => '',
        'email'   => '',
        'company' => '',
        'service' => 'Desarrollo Web a Medida',
        'message' => '',
    ];

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['studio_contact_submit'])) {
        return [
            'status'  => 'idle',
            'message' => '',
            'values'  => $default_values,
        ];
    }

    // 1. Verificación de Nonce
    $nonce = isset($_POST['studio_contact_nonce']) ? sanitize_text_field(wp_unslash((string) $_POST['studio_contact_nonce'])) : '';
    if (!wp_verify_nonce($nonce, 'studio_contact_action')) {
        return [
            'status'  => 'error',
            'message' => 'Tu sesión de seguridad expiró. Recarga la página e inténtalo nuevamente.',
            'values'  => $default_values,
        ];
    }

    // 2. Protección Honeypot anti-spam
    $honeypot = isset($_POST['studio_website']) ? trim((string) wp_unslash($_POST['studio_website'])) : '';
    if ($honeypot !== '') {
        return [
            'status'  => 'success',
            'message' => 'Gracias por escribir. Revisaré tu mensaje y te responderé muy pronto.',
            'values'  => $default_values,
        ];
    }

    // 3. Sanitización estricta
    $values = [
        'name'    => isset($_POST['contact_name']) ? sanitize_text_field(wp_unslash((string) $_POST['contact_name'])) : '',
        'email'   => isset($_POST['contact_email']) ? sanitize_email(wp_unslash((string) $_POST['contact_email'])) : '',
        'company' => isset($_POST['contact_company']) ? sanitize_text_field(wp_unslash((string) $_POST['contact_company'])) : '',
        'service' => isset($_POST['contact_service']) ? sanitize_text_field(wp_unslash((string) $_POST['contact_service'])) : 'Desarrollo Web a Medida',
        'message' => isset($_POST['contact_message']) ? sanitize_textarea_field(wp_unslash((string) $_POST['contact_message'])) : '',
    ];

    // 4. Validación
    if ($values['name'] === '' || !is_email($values['email']) || mb_strlen($values['message']) < 10) {
        return [
            'status'  => 'error',
            'message' => 'Por favor completa tu nombre, un correo válido y un breve resumen de tu proyecto (mínimo 10 caracteres).',
            'values'  => $values,
        ];
    }

    // Prevención de Email Header Injection
    $safe_name  = str_replace(["\r", "\n"], '', $values['name']);
    $safe_email = str_replace(["\r", "\n"], '', $values['email']);

    $recipient = sanitize_email((string) get_option('admin_email'));
    if (!is_email($recipient)) {
        $recipient = 'davidlayana@gmail.com';
    }

    $subject = sprintf('[David Layana Studio] Nuevo proyecto: %s (%s)', $safe_name, $values['service']);

    $body_lines = [
        'Has recibido una nueva consulta desde el formulario de Contact:',
        '',
        'Nombre: ' . $values['name'],
        'Correo: ' . $values['email'],
        'Organización / Proyecto: ' . ($values['company'] !== '' ? $values['company'] : 'No especificada'),
        'Especialidad de interés: ' . $values['service'],
        '',
        'Mensaje:',
        $values['message'],
        '',
        '---',
        'Enviado desde: ' . home_url('/contact/'),
    ];

    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        sprintf('Reply-To: %s <%s>', $safe_name, $safe_email),
    ];

    $sent = wp_mail($recipient, $subject, implode("\n", $body_lines), $headers);

    if (!$sent) {
        return [
            'status'  => 'error',
            'message' => 'No se pudo enviar el correo desde el servidor en este momento. Puedes escribirme directamente por email.',
            'values'  => $values,
        ];
    }

    return [
        'status'  => 'success',
        'message' => 'Mensaje recibido. Gracias por escribir, ' . $values['name'] . ' — te responderé en menos de 24 horas laborables.',
        'values'  => $default_values,
    ];
}

// Meta Box Nativo para Casos de Estudio (incluye '_work_gallery')
add_action('add_meta_boxes', function () {
    add_meta_box(
        'studio_work_details',
        'Detalles del Caso de Estudio (David Layana Studio)',
        'studio_render_work_metabox',
        'work',
        'normal',
        'high'
    );
});

function studio_render_work_metabox(\WP_Post $post): void
{
    wp_nonce_field('studio_save_work_meta', 'studio_work_nonce');

    $client    = get_post_meta($post->ID, '_work_client', true);
    $role      = get_post_meta($post->ID, '_work_role', true);
    $location  = get_post_meta($post->ID, '_work_location', true) ?: 'Ecuador';
    $year      = get_post_meta($post->ID, '_work_year', true) ?: gmdate('Y');
    $live_url  = get_post_meta($post->ID, '_work_live_url', true);
    $challenge = get_post_meta($post->ID, '_work_challenge', true);
    $gallery   = get_post_meta($post->ID, '_work_gallery', true);
?>
    <style>
        .studio-meta-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-top: 10px;
        }

        .studio-meta-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .studio-meta-field.full {
            grid-column: 1 / -1;
        }

        .studio-meta-field label {
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            color: #1d2327;
        }

        .studio-meta-field input,
        .studio-meta-field textarea {
            padding: 10px;
            border: 1px solid #8c8f94;
            border-radius: 6px;
            width: 100%;
            background: #f9f9f9;
        }
    </style>
    <div class="studio-meta-grid">
        <div class="studio-meta-field">
            <label for="work_client">Cliente / Marca</label>
            <input type="text" id="work_client" name="work_client" value="<?php echo esc_attr((string) $client); ?>" placeholder="Ej. ArthaTech S.A.S.">
        </div>
        <div class="studio-meta-field">
            <label for="work_role">Rol / Servicios Prestados</label>
            <input type="text" id="work_role" name="work_role" value="<?php echo esc_attr((string) $role); ?>" placeholder="Ej. Lead Full-Stack Web Developer">
        </div>
        <div class="studio-meta-field">
            <label for="work_location">Ubicación</label>
            <input type="text" id="work_location" name="work_location" value="<?php echo esc_attr((string) $location); ?>" placeholder="Ej. Guayaquil, Ecuador">
        </div>
        <div class="studio-meta-field">
            <label for="work_year">Año</label>
            <input type="text" id="work_year" name="work_year" value="<?php echo esc_attr((string) $year); ?>" placeholder="2026">
        </div>
        <div class="studio-meta-field full">
            <label for="work_live_url">Enlace al Sitio en Vivo (Live Site URL)</label>
            <input type="url" id="work_live_url" name="work_live_url" value="<?php echo esc_url((string) $live_url); ?>" placeholder="https://arthatechec.com">
        </div>
        <div class="studio-meta-field full">
            <label for="work_challenge">Resumen del Reto (Se muestra destacado antes de las capturas)</label>
            <textarea id="work_challenge" name="work_challenge" rows="3" placeholder="Describe el reto técnico..."><?php echo esc_textarea((string) $challenge); ?></textarea>
        </div>
        <div class="studio-meta-field full">
            <label for="work_gallery">Galería Secundaria (_work_gallery) — Una URL de imagen (o ID de medio) por línea</label>
            <textarea id="work_gallery" name="work_gallery" rows="5" placeholder="https://tusitio.com/wp-content/uploads/captura-1.jpg&#10;https://tusitio.com/wp-content/uploads/captura-2.jpg"><?php echo esc_textarea((string) $gallery); ?></textarea>
        </div>
    </div>
<?php
}

add_action('save_post_work', function (int $post_id) {
    if (!isset($_POST['studio_work_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['studio_work_nonce'])), 'studio_save_work_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $fields = [
        '_work_client'    => 'sanitize_text_field',
        '_work_role'      => 'sanitize_text_field',
        '_work_location'  => 'sanitize_text_field',
        '_work_year'      => 'sanitize_text_field',
        '_work_live_url'  => 'esc_url_raw',
        '_work_challenge' => 'sanitize_textarea_field',
        '_work_gallery'   => 'sanitize_textarea_field',
    ];

    foreach ($fields as $meta_key => $sanitizer) {
        $input_name = ltrim($meta_key, '_');
        if (isset($_POST[$input_name])) {
            update_post_meta($post_id, $meta_key, $sanitizer(wp_unslash((string) $_POST[$input_name])));
        }
    }
});

// Enqueue de tipografía refinada, módulos CSS y scripts GSAP/Lenis
add_action('wp_enqueue_scripts', function () {
    $version = '4.0.0';

    // Respaldo Neo-Grotesco con pesos reales 300, 400, 500 y cursivas editoriales para sistemas sin Helvetica Neue instalada
    wp_enqueue_style(
        'studio-helvetica-fallback',
        'https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300;1,9..40,400;1,9..40,500&display=swap',
        [],
        null
    );

    wp_enqueue_style('studio-services', get_template_directory_uri() . '/assets/css/services.css', ['studio-helvetica-fallback'], $version);
    wp_enqueue_style('studio-blog', get_template_directory_uri() . '/assets/css/blog.css', ['studio-services'], $version);
    wp_enqueue_style('studio-pages', get_template_directory_uri() . '/assets/css/pages.css', ['studio-blog'], $version);

    wp_enqueue_script('gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', [], '3.12.5', true);
    wp_enqueue_script('gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', ['gsap'], '3.12.5', true);
    wp_enqueue_script('lenis', 'https://cdn.jsdelivr.net/npm/@studio-freight/lenis@1.0.42/dist/lenis.min.js', [], '1.0.42', true);
    wp_enqueue_script('studio-main', get_template_directory_uri() . '/assets/js/main.js', ['gsap', 'gsap-scrolltrigger', 'lenis'], $version, true);
});
