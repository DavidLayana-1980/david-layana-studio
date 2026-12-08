<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Registra ajustes y menú de administración de David Layana Studio.
 * Solo accesible para usuarios con capacidad `manage_options` (Administradores).
 */
add_action('admin_init', static function (): void {
    register_setting(
        'studio_settings_group',
        STUDIO_OPTIONS_KEY,
        [
            'type'              => 'array',
            'sanitize_callback' => 'studio_sanitize_options',
            'default'           => studio_get_default_options(),
        ]
    );
});

add_action('admin_menu', static function (): void {
    add_menu_page(
        'David Layana Studio — Ajustes',
        'Studio Admin',
        'manage_options',
        'studio-settings',
        'studio_render_admin_settings_page',
        'dashicons-admin-customizer',
        59
    );
});

/**
 * Carga Media Library y JS de administración solo en las pantallas del tema.
 */
add_action('admin_enqueue_scripts', static function (string $hook): void {
    $screen         = function_exists('get_current_screen') ? get_current_screen() : null;
    $is_studio_page = ($hook === 'toplevel_page_studio-settings');
    $is_work_screen = ($screen && $screen->post_type === 'work');

    if (!$is_studio_page && !$is_work_screen) {
        return;
    }

    wp_enqueue_media();

    $admin_js_path = get_template_directory() . '/assets/js/admin.js';
    $admin_js_ver  = file_exists($admin_js_path) ? (string) filemtime($admin_js_path) : '4.2.0';

    wp_enqueue_script(
        'studio-admin',
        get_template_directory_uri() . '/assets/js/admin.js',
        ['jquery'],
        $admin_js_ver,
        true
    );
});

/**
 * Helper: imprime un selector de imagen nativo con wp.media.
 */
function studio_admin_media_field(string $option_key, int $attachment_id, string $label, string $help = ''): void
{
    $preview_url = $attachment_id > 0 ? (string) wp_get_attachment_image_url($attachment_id, 'medium') : '';
    $input_id    = 'studio_opt_' . $option_key;
    ?>
    <div class="studio-media-control">
        <input
            type="hidden"
            id="<?php echo esc_attr($input_id); ?>"
            name="<?php echo esc_attr(STUDIO_OPTIONS_KEY . '[' . $option_key . ']'); ?>"
            value="<?php echo esc_attr((string) $attachment_id); ?>"
            class="studio-media-id">
        <div class="studio-media-preview-wrap" <?php echo $preview_url === '' ? 'style="display:none;"' : ''; ?>>
            <img src="<?php echo esc_url($preview_url); ?>" alt="<?php echo esc_attr($label); ?>" class="studio-media-preview">
        </div>
        <div class="studio-media-actions">
            <button type="button" class="button studio-media-select" data-title="<?php echo esc_attr($label); ?>">
                Seleccionar imagen
            </button>
            <button
                type="button"
                class="button studio-media-remove"
                <?php echo $preview_url === '' ? 'style="display:none;"' : ''; ?>>
                Quitar imagen
            </button>
        </div>
        <?php if ($help !== '') : ?>
            <p class="description"><?php echo esc_html($help); ?></p>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * Renderiza la interfaz completa de administración del estudio organizada por pestañas.
 */
function studio_render_admin_settings_page(): void
{
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('No tienes permisos para acceder a esta página.', 'custom-studio'));
    }

    $opts           = studio_get_options();
    $social_schema  = studio_get_social_networks_schema();
    $pages          = get_pages(['post_status' => ['publish', 'draft']]);
    $has_seo_plugin = function_exists('studio_has_seo_plugin') && studio_has_seo_plugin();
    $work_admin_url = admin_url('edit.php?post_type=work');
    $spec_admin_url = admin_url('edit-tags.php?taxonomy=specialty&post_type=work');
    ?>
    <div class="wrap studio-admin-wrap">
        <h1>David Layana — Studio Admin</h1>
        <p class="studio-admin-intro">
            Administra los textos, imágenes, enlaces de contacto, redes sociales y metadatos del portafolio sin editar código.
            Los campos opcionales que dejes vacíos se ocultan automáticamente en el sitio público.
        </p>

        <div class="studio-admin-shortcuts">
            <strong>Accesos directos de contenido:</strong>
            <a href="<?php echo esc_url($work_admin_url); ?>" class="button button-secondary">Casos de Estudio (Work)</a>
            <a href="<?php echo esc_url($spec_admin_url); ?>" class="button button-secondary">Especialidades / Servicios</a>
            <a href="<?php echo esc_url(admin_url('edit.php')); ?>" class="button button-secondary">Artículos del Blog</a>
            <a href="<?php echo esc_url(admin_url('edit.php?post_type=page')); ?>" class="button button-secondary">Páginas</a>
        </div>

        <?php settings_errors(); ?>

        <style>
            .studio-admin-wrap { max-width: 1020px; }
            .studio-admin-intro { font-size: 14px; color: #50575e; margin-bottom: 16px; }
            .studio-admin-shortcuts { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin: 16px 0 22px; padding: 14px 16px; background: #fff; border: 1px solid #dcdcde; border-radius: 6px; }
            .studio-tabs-nav { display: flex; flex-wrap: wrap; gap: 4px; border-bottom: 1px solid #c3c4c7; margin-bottom: 20px; }
            .studio-tab-btn { background: #f0f0f1; border: 1px solid #c3c4c7; border-bottom: none; padding: 10px 16px; font-weight: 600; cursor: pointer; border-radius: 4px 4px 0 0; color: #2c3338; }
            .studio-tab-btn.is-active { background: #ffffff; color: #1d2327; border-bottom: 1px solid #ffffff; margin-bottom: -1px; }
            .studio-tab-panel { display: none; background: #fff; border: 1px solid #c3c4c7; border-radius: 0 6px 6px 6px; padding: 20px 24px; margin-bottom: 20px; }
            .studio-tab-panel.is-active { display: block; }
            .studio-tab-panel h2 { margin-top: 0; padding-bottom: 10px; border-bottom: 1px solid #eee; }
            .studio-tab-panel h3 { margin-top: 24px; color: #1d2327; }
            .studio-media-preview { max-width: 160px; max-height: 160px; object-fit: cover; border-radius: 6px; border: 1px solid #dcdcde; display: block; margin-bottom: 8px; }
            .studio-media-actions { display: flex; gap: 8px; }
            .studio-notice-inline { padding: 12px 14px; background: #f0f6fc; border-left: 4px solid #2271b1; margin-bottom: 16px; }
            .studio-fieldset-card { background: #f9f9fa; border: 1px solid #e0e0e0; border-radius: 6px; padding: 14px 18px; margin: 12px 0; }
        </style>

        <nav class="studio-tabs-nav" role="tablist" aria-label="Secciones de configuración del estudio">
            <button type="button" class="studio-tab-btn is-active" role="tab" aria-selected="true" data-tab="general">General y Contacto</button>
            <button type="button" class="studio-tab-btn" role="tab" aria-selected="false" data-tab="socials">Redes Sociales</button>
            <button type="button" class="studio-tab-btn" role="tab" aria-selected="false" data-tab="front">Portada (Hero y Servicios)</button>
            <button type="button" class="studio-tab-btn" role="tab" aria-selected="false" data-tab="about">Página About</button>
            <button type="button" class="studio-tab-btn" role="tab" aria-selected="false" data-tab="contact">Página Contact</button>
            <button type="button" class="studio-tab-btn" role="tab" aria-selected="false" data-tab="seo">SEO y Metadatos</button>
        </nav>

        <form method="post" action="options.php">
            <?php settings_fields('studio_settings_group'); ?>

            <!-- TAB 1: GENERAL Y CONTACTO -->
            <section class="studio-tab-panel is-active" data-tab-panel="general" role="tabpanel">
                <h2>Identidad, Contacto y Pie de Página</h2>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><label for="brand_logo_text">Texto del logotipo (Header)</label></th>
                        <td><input type="text" id="brand_logo_text" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[brand_logo_text]" value="<?php echo esc_attr((string) $opts['brand_logo_text']); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="brand_studio_name">Nombre del estudio</label></th>
                        <td><input type="text" id="brand_studio_name" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[brand_studio_name]" value="<?php echo esc_attr((string) $opts['brand_studio_name']); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="contact_email">Correo público visible</label></th>
                        <td>
                            <input type="email" id="contact_email" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[contact_email]" value="<?php echo esc_attr((string) $opts['contact_email']); ?>" class="regular-text">
                            <p class="description">Se muestra en menú móvil, pie de página y Contact. Déjalo vacío para ocultarlo.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="contact_recipient_email">Correo receptor del formulario</label></th>
                        <td>
                            <input type="email" id="contact_recipient_email" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[contact_recipient_email]" value="<?php echo esc_attr((string) $opts['contact_recipient_email']); ?>" class="regular-text">
                            <p class="description">Dirección donde recibirás las consultas de <code>/contact/</code>. Si se deja vacío usa el correo administrador de WordPress.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="contact_phone_display">Teléfono visible</label></th>
                        <td><input type="text" id="contact_phone_display" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[contact_phone_display]" value="<?php echo esc_attr((string) $opts['contact_phone_display']); ?>" class="regular-text" placeholder="+593 96 311 3566"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="contact_phone_href">Teléfono para enlace (tel:)</label></th>
                        <td>
                            <input type="text" id="contact_phone_href" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[contact_phone_href]" value="<?php echo esc_attr((string) $opts['contact_phone_href']); ?>" class="regular-text" placeholder="+593963113566">
                            <p class="description">Solo símbolo + y números, sin espacios.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="studio_location">Ubicación actual (About, Contact y Footer)</label></th>
                        <td>
                            <input type="text" id="studio_location" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[studio_location]" value="<?php echo esc_attr((string) $opts['studio_location']); ?>" class="regular-text">
                            <p class="description">Se muestra directamente desde aquí sin enviar la IP de tus visitantes a servicios externos.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="studio_timezone">Zona horaria del estudio (IANA)</label></th>
                        <td>
                            <input type="text" id="studio_timezone" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[studio_timezone]" value="<?php echo esc_attr((string) $opts['studio_timezone']); ?>" class="regular-text" placeholder="America/Guayaquil">
                            <p class="description">Usada para mostrar tu hora local en vivo en Contact (ej. <code>America/Guayaquil</code>, <code>Europe/Madrid</code>, <code>America/Mexico_City</code>).</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="studio_modality">Modalidad de trabajo (About)</label></th>
                        <td><input type="text" id="studio_modality" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[studio_modality]" value="<?php echo esc_attr((string) $opts['studio_modality']); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="author_bio_work">Biografía corta en Casos de Estudio</label></th>
                        <td><textarea id="author_bio_work" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[author_bio_work]" rows="2" class="large-text"><?php echo esc_textarea((string) $opts['author_bio_work']); ?></textarea></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="author_bio_blog">Biografía corta en Artículos del Blog</label></th>
                        <td><textarea id="author_bio_blog" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[author_bio_blog]" rows="2" class="large-text"><?php echo esc_textarea((string) $opts['author_bio_blog']); ?></textarea></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="privacy_page_id">Página de Política de Privacidad</label></th>
                        <td>
                            <select id="privacy_page_id" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[privacy_page_id]">
                                <option value="0">— Usar la configurada en Ajustes → Privacidad —</option>
                                <?php foreach ($pages as $p) : ?>
                                    <option value="<?php echo esc_attr((string) $p->ID); ?>" <?php selected((int) $opts['privacy_page_id'], $p->ID); ?>>
                                        <?php echo esc_html($p->post_title . ($p->post_status !== 'publish' ? ' (' . $p->post_status . ')' : '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="description">Se enlaza automáticamente en el formulario de contacto y en el pie de página cuando está publicada.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="footer_cta_label">Etiqueta de disponibilidad (Footer)</label></th>
                        <td><input type="text" id="footer_cta_label" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[footer_cta_label]" value="<?php echo esc_attr((string) $opts['footer_cta_label']); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="footer_copyright">Texto de copyright (Footer)</label></th>
                        <td><input type="text" id="footer_copyright" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[footer_copyright]" value="<?php echo esc_attr((string) $opts['footer_copyright']); ?>" class="regular-text"></td>
                    </tr>
                </table>
            </section>

            <!-- TAB 2: REDES SOCIALES -->
            <section class="studio-tab-panel" data-tab-panel="socials" role="tabpanel">
                <h2>Redes Sociales</h2>
                <div class="studio-notice-inline">
                    <strong>Comportamiento automático:</strong> Solo se muestran las redes que tengan una URL válida (<code>https://...</code>).
                    Si dejas un campo vacío, esa red se oculta automáticamente en el pie de página, menú móvil, página de contacto y casos de estudio.
                </div>
                <table class="form-table" role="presentation">
                    <?php foreach ($social_schema as $key => $meta) :
                        $opt_key = 'social_' . $key;
                        $val     = (string) ($opts[$opt_key] ?? '');
                    ?>
                        <tr>
                            <th scope="row">
                                <label for="<?php echo esc_attr($opt_key); ?>"><?php echo esc_html($meta['label']); ?></label>
                            </th>
                            <td>
                                <input
                                    type="url"
                                    id="<?php echo esc_attr($opt_key); ?>"
                                    name="<?php echo esc_attr(STUDIO_OPTIONS_KEY . '[' . $opt_key . ']'); ?>"
                                    value="<?php echo esc_url($val); ?>"
                                    placeholder="<?php echo esc_attr($meta['placeholder']); ?>"
                                    class="large-text">
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </section>

            <!-- TAB 3: PORTADA -->
            <section class="studio-tab-panel" data-tab-panel="front" role="tabpanel">
                <h2>Portada (Hero y Sección de Servicios)</h2>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row">Preloader de saludos</th>
                        <td>
                            <label>
                                <input type="checkbox" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[enable_preloader]" value="1" <?php checked((int) $opts['enable_preloader'], 1); ?>>
                                Mostrar animación de saludos multilingües en la primera visita de la sesión (se omite automáticamente con movimiento reducido).
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Retrato principal (Hero)</th>
                        <td>
                            <?php studio_admin_media_field('hero_portrait_id', (int) $opts['hero_portrait_id'], 'Retrato principal del Hero', 'Si no seleccionas una imagen, se usará assets/images/profile.png.'); ?>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="hero_portrait_alt">Texto alternativo (ALT) del retrato</label></th>
                        <td><input type="text" id="hero_portrait_alt" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[hero_portrait_alt]" value="<?php echo esc_attr((string) $opts['hero_portrait_alt']); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="hero_location_line1">Píldora de ubicación (Línea 1 / Línea 2)</label></th>
                        <td>
                            <input type="text" id="hero_location_line1" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[hero_location_line1]" value="<?php echo esc_attr((string) $opts['hero_location_line1']); ?>" class="regular-text" placeholder="Located">
                            <input type="text" id="hero_location_line2" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[hero_location_line2]" value="<?php echo esc_attr((string) $opts['hero_location_line2']); ?>" class="regular-text" placeholder="in Ecuador" style="margin-top:6px;">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="hero_role_line1">Rol principal (Línea 1 / Línea 2)</label></th>
                        <td>
                            <input type="text" id="hero_role_line1" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[hero_role_line1]" value="<?php echo esc_attr((string) $opts['hero_role_line1']); ?>" class="regular-text" placeholder="Freelance">
                            <input type="text" id="hero_role_line2" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[hero_role_line2]" value="<?php echo esc_attr((string) $opts['hero_role_line2']); ?>" class="regular-text" placeholder="Designer & Developer" style="margin-top:6px;">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="hero_marquee_text">Texto de marquesina gigante</label></th>
                        <td><input type="text" id="hero_marquee_text" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[hero_marquee_text]" value="<?php echo esc_attr((string) $opts['hero_marquee_text']); ?>" class="large-text"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="services_kicker">Sección Servicios — Etiqueta superior</label></th>
                        <td><input type="text" id="services_kicker" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[services_kicker]" value="<?php echo esc_attr((string) $opts['services_kicker']); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="services_title">Sección Servicios — Título</label></th>
                        <td><input type="text" id="services_title" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[services_title]" value="<?php echo esc_attr((string) $opts['services_title']); ?>" class="large-text"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="services_all_btn_text">Texto del botón “Ver todos”</label></th>
                        <td><input type="text" id="services_all_btn_text" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[services_all_btn_text]" value="<?php echo esc_attr((string) $opts['services_all_btn_text']); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="services_empty_cta_text">Botón en categorías en preparación</label></th>
                        <td>
                            <input type="text" id="services_empty_cta_text" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[services_empty_cta_text]" value="<?php echo esc_attr((string) $opts['services_empty_cta_text']); ?>" class="regular-text">
                            <p class="description">Las categorías de servicios, su orden, tecnologías y notas de estado vacío se editan en <a href="<?php echo esc_url($spec_admin_url); ?>">Work → Especialidades</a>.</p>
                        </td>
                    </tr>
                </table>
            </section>

            <!-- TAB 4: ABOUT -->
            <section class="studio-tab-panel" data-tab-panel="about" role="tabpanel">
                <h2>Página About (/about/)</h2>
                <p class="description">Puedes usar <code>&lt;em&gt;palabra&lt;/em&gt;</code> en los titulares editoriales para aplicar la cursiva del estilo del estudio.</p>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><label for="about_kicker">Etiqueta superior</label></th>
                        <td><input type="text" id="about_kicker" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[about_kicker]" value="<?php echo esc_attr((string) $opts['about_kicker']); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="about_title_html">Titular principal (H1)</label></th>
                        <td><input type="text" id="about_title_html" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[about_title_html]" value="<?php echo esc_attr((string) $opts['about_title_html']); ?>" class="large-text"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="about_col1_label">Columna 01 — Subtítulo y titular</label></th>
                        <td>
                            <input type="text" id="about_col1_label" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[about_col1_label]" value="<?php echo esc_attr((string) $opts['about_col1_label']); ?>" class="regular-text">
                            <input type="text" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[about_col1_heading]" value="<?php echo esc_attr((string) $opts['about_col1_heading']); ?>" class="large-text" style="margin-top:6px;">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="about_col1_body">Columna 01 — Párrafos</label></th>
                        <td><textarea id="about_col1_body" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[about_col1_body]" rows="5" class="large-text"><?php echo esc_textarea((string) $opts['about_col1_body']); ?></textarea></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="about_col2_label">Columna 02 — Subtítulo y titular</label></th>
                        <td>
                            <input type="text" id="about_col2_label" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[about_col2_label]" value="<?php echo esc_attr((string) $opts['about_col2_label']); ?>" class="regular-text">
                            <input type="text" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[about_col2_heading_html]" value="<?php echo esc_attr((string) $opts['about_col2_heading_html']); ?>" class="large-text" style="margin-top:6px;">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="about_col2_body">Columna 02 — Párrafos</label></th>
                        <td><textarea id="about_col2_body" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[about_col2_body]" rows="5" class="large-text"><?php echo esc_textarea((string) $opts['about_col2_body']); ?></textarea></td>
                    </tr>
                </table>

                <h3>Bloque de Pilares</h3>
                <p>
                    <label>
                        <input type="checkbox" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[about_show_pillars]" value="1" <?php checked((int) $opts['about_show_pillars'], 1); ?>>
                        Mostrar sección de Pilares en About
                    </label>
                </p>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><label for="about_pillars_kicker">Etiqueta y Título de Pilares</label></th>
                        <td>
                            <input type="text" id="about_pillars_kicker" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[about_pillars_kicker]" value="<?php echo esc_attr((string) $opts['about_pillars_kicker']); ?>" class="regular-text">
                            <input type="text" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[about_pillars_title]" value="<?php echo esc_attr((string) $opts['about_pillars_title']); ?>" class="large-text" style="margin-top:6px;">
                        </td>
                    </tr>
                </table>
                <?php for ($i = 1; $i <= 3; $i++) : ?>
                    <div class="studio-fieldset-card">
                        <strong>Pilar 0<?php echo esc_html((string) $i); ?></strong>
                        <p>
                            <input type="text" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[about_pillar_<?php echo $i; ?>_num]" value="<?php echo esc_attr((string) $opts["about_pillar_{$i}_num"]); ?>" style="width:70px;" aria-label="Número pilar <?php echo $i; ?>">
                            <input type="text" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[about_pillar_<?php echo $i; ?>_title]" value="<?php echo esc_attr((string) $opts["about_pillar_{$i}_title"]); ?>" class="regular-text" placeholder="Título del pilar">
                        </p>
                        <textarea name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[about_pillar_<?php echo $i; ?>_desc]" rows="2" class="large-text" placeholder="Descripción del pilar"><?php echo esc_textarea((string) $opts["about_pillar_{$i}_desc"]); ?></textarea>
                    </div>
                <?php endfor; ?>

                <h3>Bloque de Stack Tecnológico</h3>
                <p>
                    <label>
                        <input type="checkbox" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[about_show_stack]" value="1" <?php checked((int) $opts['about_show_stack'], 1); ?>>
                        Mostrar sección de Stack Tecnológico en About
                    </label>
                </p>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><label for="about_stack_kicker">Etiqueta y Título de Stack</label></th>
                        <td>
                            <input type="text" id="about_stack_kicker" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[about_stack_kicker]" value="<?php echo esc_attr((string) $opts['about_stack_kicker']); ?>" class="regular-text">
                            <input type="text" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[about_stack_title]" value="<?php echo esc_attr((string) $opts['about_stack_title']); ?>" class="large-text" style="margin-top:6px;">
                        </td>
                    </tr>
                    <?php for ($i = 1; $i <= 4; $i++) : ?>
                        <tr>
                            <th scope="row"><label for="about_stack_<?php echo $i; ?>_cat">Grupo Stack <?php echo $i; ?></label></th>
                            <td>
                                <input type="text" id="about_stack_<?php echo $i; ?>_cat" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[about_stack_<?php echo $i; ?>_cat]" value="<?php echo esc_attr((string) $opts["about_stack_{$i}_cat"]); ?>" class="regular-text" placeholder="Categoría">
                                <textarea name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[about_stack_<?php echo $i; ?>_items]" rows="2" class="large-text" style="margin-top:6px;" placeholder="Elementos separados por coma"><?php echo esc_textarea((string) $opts["about_stack_{$i}_items"]); ?></textarea>
                            </td>
                        </tr>
                    <?php endfor; ?>
                </table>

                <h3>Cierre CTA de About</h3>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><label for="about_cta_kicker">Etiqueta y Titular CTA</label></th>
                        <td>
                            <input type="text" id="about_cta_kicker" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[about_cta_kicker]" value="<?php echo esc_attr((string) $opts['about_cta_kicker']); ?>" class="regular-text">
                            <input type="text" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[about_cta_title_html]" value="<?php echo esc_attr((string) $opts['about_cta_title_html']); ?>" class="large-text" style="margin-top:6px;">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="about_cta_primary_text">Botones CTA (Primario / Secundario)</label></th>
                        <td>
                            <input type="text" id="about_cta_primary_text" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[about_cta_primary_text]" value="<?php echo esc_attr((string) $opts['about_cta_primary_text']); ?>" class="regular-text">
                            <input type="text" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[about_cta_secondary_text]" value="<?php echo esc_attr((string) $opts['about_cta_secondary_text']); ?>" class="regular-text" style="margin-top:6px;">
                        </td>
                    </tr>
                </table>
            </section>

            <!-- TAB 5: CONTACT -->
            <section class="studio-tab-panel" data-tab-panel="contact" role="tabpanel">
                <h2>Página Contact (/contact/)</h2>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><label for="contact_kicker">Etiqueta superior</label></th>
                        <td><input type="text" id="contact_kicker" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[contact_kicker]" value="<?php echo esc_attr((string) $opts['contact_kicker']); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="contact_title_html">Titular principal (H1)</label></th>
                        <td><input type="text" id="contact_title_html" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[contact_title_html]" value="<?php echo esc_attr((string) $opts['contact_title_html']); ?>" class="large-text"></td>
                    </tr>
                    <tr>
                        <th scope="row">Retrato circular de Contact (opcional)</th>
                        <td>
                            <?php studio_admin_media_field('contact_portrait_id', (int) $opts['contact_portrait_id'], 'Retrato de Contact', 'Si se deja vacío, hereda automáticamente el retrato principal de Portada.'); ?>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="contact_service_options">Opciones de servicio (una por línea)</label></th>
                        <td><textarea id="contact_service_options" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[contact_service_options]" rows="5" class="large-text"><?php echo esc_textarea((string) $opts['contact_service_options']); ?></textarea></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="contact_privacy_label">Texto de consentimiento de privacidad</label></th>
                        <td><textarea id="contact_privacy_label" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[contact_privacy_label]" rows="2" class="large-text"><?php echo esc_textarea((string) $opts['contact_privacy_label']); ?></textarea></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="contact_submit_text">Texto del botón de envío</label></th>
                        <td><input type="text" id="contact_submit_text" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[contact_submit_text]" value="<?php echo esc_attr((string) $opts['contact_submit_text']); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="contact_success_msg">Mensaje de confirmación tras envío</label></th>
                        <td><input type="text" id="contact_success_msg" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[contact_success_msg]" value="<?php echo esc_attr((string) $opts['contact_success_msg']); ?>" class="large-text"></td>
                    </tr>
                </table>
            </section>

            <!-- TAB 6: SEO Y METADATOS -->
            <section class="studio-tab-panel" data-tab-panel="seo" role="tabpanel">
                <h2>SEO, Open Graph y Metadatos</h2>
                <?php if ($has_seo_plugin) : ?>
                    <div class="studio-notice-inline">
                        Se detectó un plugin SEO activo (Yoast / Rank Math / SEOPress / AIOSEO). El tema cede automáticamente las etiquetas meta y Open Graph al plugin para evitar duplicados.
                    </div>
                <?php else : ?>
                    <div class="studio-notice-inline">
                        El tema genera automáticamente <code>meta description</code>, <code>canonical</code>, Open Graph, Twitter Cards y datos estructurados JSON-LD. Cada caso de estudio puede sobreescribir sus propios metadatos desde su pantalla de edición en <strong>Work</strong>.
                    </div>
                <?php endif; ?>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><label for="seo_site_description">Meta descripción general (Portada / Respaldo)</label></th>
                        <td>
                            <textarea id="seo_site_description" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[seo_site_description]" rows="3" class="large-text" maxlength="200"><?php echo esc_textarea((string) $opts['seo_site_description']); ?></textarea>
                            <p class="description">Recomendado: 120 a 160 caracteres.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Imagen Open Graph predeterminada</th>
                        <td>
                            <?php studio_admin_media_field('seo_default_og_image_id', (int) $opts['seo_default_og_image_id'], 'Imagen Open Graph (1200x630)', 'Recomendado: 1200×630 px en JPG/WebP/PNG. Se usa al compartir la portada o páginas sin imagen destacada.'); ?>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="seo_work_kicker">Archivo Work — Etiqueta y Titular (H1)</label></th>
                        <td>
                            <input type="text" id="seo_work_kicker" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[seo_work_kicker]" value="<?php echo esc_attr((string) $opts['seo_work_kicker']); ?>" class="regular-text">
                            <input type="text" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[seo_work_heading]" value="<?php echo esc_attr((string) $opts['seo_work_heading']); ?>" class="large-text" style="margin-top:6px;">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="seo_work_description">Archivo Work — Meta descripción</label></th>
                        <td><textarea id="seo_work_description" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[seo_work_description]" rows="2" class="large-text" maxlength="200"><?php echo esc_textarea((string) $opts['seo_work_description']); ?></textarea></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="seo_blog_kicker">Archivo Blog — Etiqueta y Titular (H1)</label></th>
                        <td>
                            <input type="text" id="seo_blog_kicker" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[seo_blog_kicker]" value="<?php echo esc_attr((string) $opts['seo_blog_kicker']); ?>" class="regular-text">
                            <input type="text" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[seo_blog_heading]" value="<?php echo esc_attr((string) $opts['seo_blog_heading']); ?>" class="large-text" style="margin-top:6px;">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="seo_blog_description">Archivo Blog — Meta descripción</label></th>
                        <td><textarea id="seo_blog_description" name="<?php echo esc_attr(STUDIO_OPTIONS_KEY); ?>[seo_blog_description]" rows="2" class="large-text" maxlength="200"><?php echo esc_textarea((string) $opts['seo_blog_description']); ?></textarea></td>
                    </tr>
                </table>
            </section>

            <?php submit_button('Guardar cambios del estudio'); ?>
        </form>
    </div>
    <?php
}