<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Registro del CPT `work` y taxonomías `specialty` y `work_tag`,
 * más siembra inicial no destructiva de especialidades base.
 */
add_action('init', static function (): void {
    // 1. Custom Post Type: Work / Proyectos
    register_post_type('work', [
        'labels' => [
            'name'               => 'Work (Proyectos)',
            'singular_name'      => 'Proyecto',
            'add_new'            => 'Añadir Proyecto',
            'add_new_item'       => 'Añadir Nuevo Proyecto',
            'edit_item'          => 'Editar Proyecto',
            'new_item'           => 'Nuevo Proyecto',
            'view_item'          => 'Ver Caso de Estudio',
            'search_items'       => 'Buscar Proyectos',
            'not_found'          => 'No hay proyectos aún',
            'not_found_in_trash' => 'No hay proyectos en la papelera',
            'menu_name'          => 'Work',
        ],
        'public'       => true,
        'has_archive'  => 'work',
        'rewrite'      => ['slug' => 'work', 'with_front' => false],
        'menu_icon'    => 'dashicons-portfolio',
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt', 'page-attributes', 'custom-fields', 'revisions'],
        'show_in_rest' => true,
    ]);

    // 2. Taxonomía Jerárquica: Especialidades
    register_taxonomy('specialty', ['work'], [
        'labels' => [
            'name'          => 'Especialidades',
            'singular_name' => 'Especialidad',
            'add_new_item'  => 'Añadir Nueva Especialidad',
            'edit_item'     => 'Editar Especialidad',
            'search_items'  => 'Buscar Especialidades',
        ],
        'hierarchical'      => true,
        'public'            => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => ['slug' => 'especialidad', 'with_front' => false],
    ]);

    // 3. Taxonomía No Jerárquica: Etiquetas Técnicas
    register_taxonomy('work_tag', ['work'], [
        'labels' => [
            'name'          => 'Etiquetas Técnicas',
            'singular_name' => 'Etiqueta Técnica',
            'add_new_item'  => 'Añadir Etiqueta Técnica',
        ],
        'hierarchical'      => false,
        'public'            => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
    ]);

    // Siembra inicial única y no destructiva de las 3 especialidades base
    if (get_option('studio_seeded_specialties_v1') !== '1') {
        foreach (studio_get_default_specialties_seed() as $seed) {
            $existing = term_exists($seed['slug'], 'specialty');
            $term_id  = 0;

            if (!$existing) {
                $inserted = wp_insert_term($seed['title'], 'specialty', [
                    'slug' => $seed['slug'],
                ]);
                if (!is_wp_error($inserted) && isset($inserted['term_id'])) {
                    $term_id = (int) $inserted['term_id'];
                }
            } else {
                $term_id = is_array($existing) ? (int) $existing['term_id'] : (int) $existing;
            }

            if ($term_id > 0) {
                if (get_term_meta($term_id, '_specialty_number', true) === '') {
                    update_term_meta($term_id, '_specialty_number', $seed['num']);
                }
                if (get_term_meta($term_id, '_specialty_order', true) === '') {
                    update_term_meta($term_id, '_specialty_order', (string) $seed['order']);
                }
                if (get_term_meta($term_id, '_specialty_tech', true) === '') {
                    update_term_meta($term_id, '_specialty_tech', $seed['tech']);
                }
                if (get_term_meta($term_id, '_specialty_empty_note', true) === '') {
                    update_term_meta($term_id, '_specialty_empty_note', $seed['empty_note']);
                }
                if (get_term_meta($term_id, '_specialty_visible', true) === '') {
                    update_term_meta($term_id, '_specialty_visible', '1');
                }
            }
        }
        update_option('studio_seeded_specialties_v1', '1', false);
    }
});

/**
 * Ordenamiento consistente en archivos de `work` y taxonomía `specialty`.
 */
add_action('pre_get_posts', static function (\WP_Query $query): void {
    if (is_admin() || !$query->is_main_query()) {
        return;
    }

    if ($query->is_post_type_archive('work') || $query->is_tax('specialty')) {
        $query->set('post_type', 'work');
        $query->set('post_status', 'publish');
        $query->set('posts_per_page', 24);
        $query->set('orderby', [
            'menu_order' => 'ASC',
            'date'       => 'DESC',
        ]);
    }
});

/**
 * Helper: parsea '_work_gallery' (una URL o ID de adjunto por línea).
 *
 * @return array<int, array{id: int, url: string, alt: string}>
 */
function studio_get_work_gallery_items(int $post_id): array
{
    $raw = get_post_meta($post_id, '_work_gallery', true);
    if (!is_string($raw) || trim($raw) === '') {
        return [];
    }

    $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
    $items = [];

    foreach ($lines as $line) {
        $entry = trim($line);
        if ($entry === '') {
            continue;
        }

        if (ctype_digit($entry)) {
            $attachment_id  = (int) $entry;
            $attachment_url = wp_get_attachment_image_url($attachment_id, 'large');
            if (!$attachment_url) {
                $attachment_url = wp_get_attachment_url($attachment_id);
            }
            if (is_string($attachment_url) && $attachment_url !== '') {
                $alt     = trim((string) get_post_meta($attachment_id, '_wp_attachment_image_alt', true));
                $items[] = [
                    'id'  => $attachment_id,
                    'url' => esc_url_raw($attachment_url),
                    'alt' => $alt,
                ];
            }
            continue;
        }

        $clean_url = studio_sanitize_http_url($entry);
        if ($clean_url !== '') {
            $items[] = [
                'id'  => 0,
                'url' => $clean_url,
                'alt' => '',
            ];
        }
    }

    return $items;
}

/**
 * Compatibilidad con helper previo: devuelve solo URLs de galería.
 *
 * @return string[]
 */
function studio_get_work_gallery_urls(int $post_id): array
{
    return array_map(
        static fn(array $item): string => $item['url'],
        studio_get_work_gallery_items($post_id)
    );
}

/**
 * Helper: devuelve la mejor imagen disponible de un proyecto para el hover preview modal.
 */
function studio_get_work_preview_image(int $post_id): string
{
    foreach (['work-preview', 'large', 'full'] as $size) {
        $thumb = get_the_post_thumbnail_url($post_id, $size);
        if (is_string($thumb) && $thumb !== '') {
            return $thumb;
        }
    }

    $gallery = studio_get_work_gallery_urls($post_id);
    if (!empty($gallery[0])) {
        return $gallery[0];
    }

    return '';
}

/* ==========================================================================
   TERM META PARA ESPECIALIDADES (Work → Especialidades)
   ========================================================================== */

add_action('specialty_add_form_fields', static function (): void {
    wp_nonce_field('studio_save_specialty_meta', 'studio_specialty_nonce');
    ?>
    <div class="form-field">
        <label for="specialty_number">Número editorial</label>
        <input type="text" name="specialty_number" id="specialty_number" value="" placeholder="Ej. 04">
        <p>Se muestra delante del nombre en portada (ej. 01, 02, 03).</p>
    </div>
    <div class="form-field">
        <label for="specialty_order">Orden de aparición</label>
        <input type="number" name="specialty_order" id="specialty_order" value="40" step="1">
        <p>Número menor aparece primero (ej. 10, 20, 30).</p>
    </div>
    <div class="form-field">
        <label for="specialty_tech">Subtítulo / Stack técnico</label>
        <input type="text" name="specialty_tech" id="specialty_tech" value="" placeholder="Ej. WordPress / GSAP / Arquitectura Limpia">
    </div>
    <div class="form-field">
        <label for="specialty_empty_note">Texto cuando aún no hay casos publicados</label>
        <textarea name="specialty_empty_note" id="specialty_empty_note" rows="3" placeholder="Área de servicio activa. Próximamente se publicarán casos de estudio..."></textarea>
    </div>
    <div class="form-field">
        <label>
            <input type="checkbox" name="specialty_visible" value="1" checked>
            Mostrar esta especialidad en el sitio público
        </label>
        <p>Desmarca esta casilla para mantener la categoría oculta mientras la preparas.</p>
    </div>
    <?php
});

add_action('specialty_edit_form_fields', static function (\WP_Term $term): void {
    wp_nonce_field('studio_save_specialty_meta', 'studio_specialty_nonce');

    $number     = (string) get_term_meta($term->term_id, '_specialty_number', true);
    $order      = (string) get_term_meta($term->term_id, '_specialty_order', true);
    $tech       = (string) get_term_meta($term->term_id, '_specialty_tech', true);
    $empty_note = (string) get_term_meta($term->term_id, '_specialty_empty_note', true);
    $visible    = get_term_meta($term->term_id, '_specialty_visible', true);
    $is_visible = ($visible === '' || $visible === '1' || $visible === 1);
    ?>
    <tr class="form-field">
        <th scope="row"><label for="specialty_number">Número editorial</label></th>
        <td>
            <input type="text" name="specialty_number" id="specialty_number" value="<?php echo esc_attr($number); ?>" placeholder="Ej. 01">
        </td>
    </tr>
    <tr class="form-field">
        <th scope="row"><label for="specialty_order">Orden de aparición</label></th>
        <td>
            <input type="number" name="specialty_order" id="specialty_order" value="<?php echo esc_attr($order !== '' ? $order : '10'); ?>" step="1">
        </td>
    </tr>
    <tr class="form-field">
        <th scope="row"><label for="specialty_tech">Subtítulo / Stack técnico</label></th>
        <td>
            <input type="text" name="specialty_tech" id="specialty_tech" value="<?php echo esc_attr($tech); ?>" class="large-text">
        </td>
    </tr>
    <tr class="form-field">
        <th scope="row"><label for="specialty_empty_note">Texto cuando aún no hay casos publicados</label></th>
        <td>
            <textarea name="specialty_empty_note" id="specialty_empty_note" rows="3" class="large-text"><?php echo esc_textarea($empty_note); ?></textarea>
            <p class="description">Se muestra en el acordeón de portada y en los filtros cuando todavía no hay proyectos publicados en esta categoría.</p>
        </td>
    </tr>
    <tr class="form-field">
        <th scope="row">Visibilidad pública</th>
        <td>
            <label>
                <input type="checkbox" name="specialty_visible" value="1" <?php checked($is_visible, true); ?>>
                Mostrar esta especialidad en portada y filtros de Work
            </label>
        </td>
    </tr>
    <?php
});

function studio_save_specialty_term_meta(int $term_id): void
{
    if (
        !isset($_POST['studio_specialty_nonce']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['studio_specialty_nonce'])), 'studio_save_specialty_meta')
    ) {
        return;
    }

    if (!current_user_can('manage_categories')) {
        return;
    }

    if (isset($_POST['specialty_number'])) {
        update_term_meta($term_id, '_specialty_number', sanitize_text_field(wp_unslash((string) $_POST['specialty_number'])));
    }
    if (isset($_POST['specialty_order'])) {
        update_term_meta($term_id, '_specialty_order', (string) intval(wp_unslash((string) $_POST['specialty_order'])));
    }
    if (isset($_POST['specialty_tech'])) {
        update_term_meta($term_id, '_specialty_tech', sanitize_text_field(wp_unslash((string) $_POST['specialty_tech'])));
    }
    if (isset($_POST['specialty_empty_note'])) {
        update_term_meta($term_id, '_specialty_empty_note', sanitize_textarea_field(wp_unslash((string) $_POST['specialty_empty_note'])));
    }

    $visible = !empty($_POST['specialty_visible']) ? '1' : '0';
    update_term_meta($term_id, '_specialty_visible', $visible);
}
add_action('created_specialty', 'studio_save_specialty_term_meta');
add_action('edited_specialty', 'studio_save_specialty_term_meta');

/* ==========================================================================
   METABOX NATIVO MEJORADO PARA CASOS DE ESTUDIO (CPT `work`)
   ========================================================================== */

add_action('add_meta_boxes', static function (): void {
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

    $client      = (string) get_post_meta($post->ID, '_work_client', true);
    $role        = (string) get_post_meta($post->ID, '_work_role', true);
    $location    = (string) (get_post_meta($post->ID, '_work_location', true) ?: 'Ecuador');
    $year        = (string) (get_post_meta($post->ID, '_work_year', true) ?: gmdate('Y'));
    $live_url    = (string) get_post_meta($post->ID, '_work_live_url', true);
    $live_label  = (string) (get_post_meta($post->ID, '_work_live_label', true) ?: 'Live site');
    $challenge   = (string) get_post_meta($post->ID, '_work_challenge', true);
    $gallery     = (string) get_post_meta($post->ID, '_work_gallery', true);
    $seo_title   = (string) get_post_meta($post->ID, '_work_seo_title', true);
    $seo_desc    = (string) get_post_meta($post->ID, '_work_seo_description', true);
    $og_image_id = absint(get_post_meta($post->ID, '_work_og_image_id', true));
    $og_preview  = $og_image_id > 0 ? (string) wp_get_attachment_image_url($og_image_id, 'medium') : '';
    ?>
    <style>
        .studio-meta-tip { padding: 10px 14px; background: #f0f6fc; border-left: 4px solid #2271b1; margin-bottom: 14px; font-size: 13px; }
        .studio-meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 10px; }
        .studio-meta-field { display: flex; flex-direction: column; gap: 6px; }
        .studio-meta-field.full { grid-column: 1 / -1; }
        .studio-meta-field label { font-weight: 600; font-size: 12px; text-transform: uppercase; color: #1d2327; }
        .studio-meta-field input,
        .studio-meta-field textarea { padding: 10px; border: 1px solid #8c8f94; border-radius: 6px; width: 100%; background: #f9f9f9; }
        .studio-meta-divider { grid-column: 1 / -1; border: 0; border-top: 1px solid #dcdcde; margin: 8px 0; }
        .studio-gallery-toolbar { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        .studio-gallery-thumbs { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 8px; }
        .studio-gallery-thumbs img { width: 88px; height: 60px; object-fit: cover; border-radius: 4px; border: 1px solid #c3c4c7; }
    </style>

    <div class="studio-meta-tip">
        <strong>Borradores y publicación:</strong> Usa <em>Guardar borrador</em> y <em>Vista previa</em> en WordPress para revisar casos como Tattva Shala o Impacto Positivo antes de publicarlos. Solo los proyectos con estado <strong>Publicado</strong> aparecen en la portada y en <code>/work/</code>.
    </div>

    <div class="studio-meta-grid">
        <div class="studio-meta-field">
            <label for="work_client">Cliente / Marca</label>
            <input type="text" id="work_client" name="work_client" value="<?php echo esc_attr($client); ?>" placeholder="Ej. ArthaTech S.A.S.">
        </div>
        <div class="studio-meta-field">
            <label for="work_role">Rol / Servicios Prestados</label>
            <input type="text" id="work_role" name="work_role" value="<?php echo esc_attr($role); ?>" placeholder="Ej. Diseño UI/UX &amp; Desarrollo WordPress a Medida">
        </div>
        <div class="studio-meta-field">
            <label for="work_location">Ubicación</label>
            <input type="text" id="work_location" name="work_location" value="<?php echo esc_attr($location); ?>" placeholder="Ej. Guayaquil, Ecuador">
        </div>
        <div class="studio-meta-field">
            <label for="work_year">Año</label>
            <input type="text" id="work_year" name="work_year" value="<?php echo esc_attr($year); ?>" placeholder="2026">
        </div>
        <div class="studio-meta-field">
            <label for="work_live_url">Enlace al Sitio en Vivo (Live Site URL)</label>
            <input type="url" id="work_live_url" name="work_live_url" value="<?php echo esc_url($live_url); ?>" placeholder="https://ejemplo.com">
            <span class="description">Si se deja vacío, el botón flotante no se muestra.</span>
        </div>
        <div class="studio-meta-field">
            <label for="work_live_label">Texto del botón flotante</label>
            <input type="text" id="work_live_label" name="work_live_label" value="<?php echo esc_attr($live_label); ?>" placeholder="Live site">
        </div>
        <div class="studio-meta-field full">
            <label for="work_challenge">Resumen del Reto y Decisiones de Arquitectura</label>
            <textarea id="work_challenge" name="work_challenge" rows="3" placeholder="Describe el reto técnico y de diseño..."><?php echo esc_textarea($challenge); ?></textarea>
        </div>
        <div class="studio-meta-field full">
            <label for="work_gallery">Galería Secundaria (_work_gallery) — Una URL o ID de medio por línea</label>
            <div class="studio-gallery-toolbar">
                <button type="button" class="button studio-gallery-add" data-target="#work_gallery">
                    + Añadir imágenes desde Biblioteca de Medios
                </button>
                <button type="button" class="button studio-gallery-clear" data-target="#work_gallery">
                    Vaciar galería
                </button>
            </div>
            <textarea id="work_gallery" name="work_gallery" rows="4" placeholder="IDs de medios o URLs, uno por línea"><?php echo esc_textarea($gallery); ?></textarea>
            <div class="studio-gallery-thumbs" id="studioGalleryThumbs">
                <?php foreach (studio_get_work_gallery_items($post->ID) as $g_item) : ?>
                    <img src="<?php echo esc_url($g_item['url']); ?>" alt="<?php echo esc_attr($g_item['alt'] ?: $post->post_title); ?>">
                <?php endforeach; ?>
            </div>
        </div>

        <hr class="studio-meta-divider">

        <div class="studio-meta-field full">
            <label for="work_seo_title">SEO — Título personalizado (opcional)</label>
            <input type="text" id="work_seo_title" name="work_seo_title" value="<?php echo esc_attr($seo_title); ?>" placeholder="Si se deja vacío, usa el título del proyecto + nombre del estudio">
        </div>
        <div class="studio-meta-field full">
            <label for="work_seo_description">SEO — Meta descripción (opcional, 120–160 caracteres recomendados)</label>
            <textarea id="work_seo_description" name="work_seo_description" rows="2" maxlength="200" placeholder="Si se deja vacío, toma el extracto o el resumen del reto"><?php echo esc_textarea($seo_desc); ?></textarea>
        </div>
        <div class="studio-meta-field full">
            <label>SEO — Imagen Open Graph personalizada (opcional)</label>
            <div class="studio-media-control">
                <input type="hidden" name="work_og_image_id" value="<?php echo esc_attr((string) $og_image_id); ?>" class="studio-media-id">
                <div class="studio-media-preview-wrap" <?php echo $og_preview === '' ? 'style="display:none;"' : ''; ?>>
                    <img src="<?php echo esc_url($og_preview); ?>" alt="Vista previa Open Graph" style="max-width:200px;border-radius:6px;border:1px solid #c3c4c7;display:block;margin-bottom:8px;" class="studio-media-preview">
                </div>
                <div class="studio-media-actions" style="display:flex;gap:8px;">
                    <button type="button" class="button studio-media-select" data-title="Imagen Open Graph del Caso de Estudio">Seleccionar imagen OG</button>
                    <button type="button" class="button studio-media-remove" <?php echo $og_preview === '' ? 'style="display:none;"' : ''; ?>>Quitar</button>
                </div>
                <span class="description">Si se deja vacío, se usa automáticamente la Imagen Destacada del proyecto.</span>
            </div>
        </div>
    </div>
    <?php
}

add_action('save_post_work', static function (int $post_id): void {
    if (
        !isset($_POST['studio_work_nonce']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['studio_work_nonce'])), 'studio_save_work_meta')
    ) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (wp_is_post_revision($post_id)) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $fields = [
        '_work_client'          => 'sanitize_text_field',
        '_work_role'            => 'sanitize_text_field',
        '_work_location'        => 'sanitize_text_field',
        '_work_year'            => 'sanitize_text_field',
        '_work_live_url'        => 'studio_sanitize_http_url',
        '_work_live_label'      => 'sanitize_text_field',
        '_work_challenge'       => 'sanitize_textarea_field',
        '_work_gallery'         => 'sanitize_textarea_field',
        '_work_seo_title'       => 'sanitize_text_field',
        '_work_seo_description' => 'sanitize_textarea_field',
    ];

    foreach ($fields as $meta_key => $sanitizer) {
        $input_name = ltrim($meta_key, '_');
        if (isset($_POST[$input_name])) {
            $value = $sanitizer(wp_unslash((string) $_POST[$input_name]));
            update_post_meta($post_id, $meta_key, $value);
        }
    }

    if (isset($_POST['work_og_image_id'])) {
        update_post_meta($post_id, '_work_og_image_id', absint(wp_unslash((string) $_POST['work_og_image_id'])));
    }
});

/* ==========================================================================
   COLUMNAS PERSONALIZADAS EN WP-ADMIN → WORK
   ========================================================================== */

add_filter('manage_work_posts_columns', static function (array $columns): array {
    $new = [];
    foreach ($columns as $key => $label) {
        if ($key === 'title') {
            $new['work_thumb'] = 'Vista';
        }
        $new[$key] = $label;
        if ($key === 'title') {
            $new['work_client'] = 'Cliente';
            $new['work_year']   = 'Año';
            $new['work_order']  = 'Orden';
        }
    }
    return $new;
});

add_action('manage_work_posts_custom_column', static function (string $column, int $post_id): void {
    if ($column === 'work_thumb') {
        $url = studio_get_work_preview_image($post_id);
        if ($url !== '') {
            echo '<img src="' . esc_url($url) . '" alt="" style="width:56px;height:38px;object-fit:cover;border-radius:4px;">';
        } else {
            echo '<span style="color:#8c8f94;">—</span>';
        }
        return;
    }

    if ($column === 'work_client') {
        $val = (string) get_post_meta($post_id, '_work_client', true);
        echo esc_html($val !== '' ? $val : '—');
        return;
    }

    if ($column === 'work_year') {
        $val = (string) get_post_meta($post_id, '_work_year', true);
        echo esc_html($val !== '' ? $val : get_the_date('Y', $post_id));
        return;
    }

    if ($column === 'work_order') {
        echo esc_html((string) get_post_field('menu_order', $post_id));
    }
}, 10, 2);