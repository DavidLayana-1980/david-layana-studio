<?php

/**
 * Template Name: Contact Page
 *
 * Plantilla minimalista para /contact/ — administrable desde Studio Admin → Página Contact y Redes Sociales
 */

if (!defined('ABSPATH')) {
    exit;
}

$contact_result  = studio_process_contact_form();
$form_status     = $contact_result['status'];
$form_message    = $contact_result['message'];
$form_values     = $contact_result['values'];
$form_errors     = $contact_result['errors'] ?? [];

$direct_email    = sanitize_email((string) studio_get_option('contact_email', 'davidlayana@gmail.com'));
$direct_phone    = trim((string) studio_get_option('contact_phone_display', '+593 96 311 3566'));
$direct_tel      = trim((string) studio_get_option('contact_phone_href', '+593963113566'));
$location        = trim((string) studio_get_option('studio_location', 'Guayaquil, Ecuador'));
$portrait        = studio_get_portrait_data('contact');
$kicker          = (string) studio_get_option('contact_kicker', '( Hablemos )');
$title_html      = (string) studio_get_option('contact_title_html', 'Iniciemos un proyecto con <em>criterio</em>.');
$service_options = studio_get_contact_service_options();
$submit_text     = (string) studio_get_option('contact_submit_text', 'Enviar mensaje');
$privacy_label   = (string) studio_get_option('contact_privacy_label', 'Acepto que mis datos de contacto se utilicen únicamente para responder a esta consulta.');
$privacy_url     = studio_get_privacy_url();
$social_links    = studio_get_active_social_links();

get_header();
?>

<main id="main-content" class="studio-page-main contact-page-main">
    <div class="studio-page-container">
        <!-- Fila Superior Alineada al Referente: Titular a la izquierda + Retrato Circular a la derecha -->
        <header class="contact-top-grid">
            <div class="contact-hero-col">
                <?php if ($kicker !== '') : ?>
                    <span class="label"><?php echo esc_html($kicker); ?></span>
                <?php endif; ?>
                <h1 class="studio-hero-title">
                    <?php echo studio_sanitize_editorial_html($title_html); ?>
                </h1>
            </div>

            <div class="contact-portrait-col">
                <div class="contact-avatar-frame">
                    <img
                        src="<?php echo esc_url($portrait['url']); ?>"
                        alt="<?php echo esc_attr($portrait['alt']); ?>"
                        width="<?php echo esc_attr((string) $portrait['width']); ?>"
                        height="<?php echo esc_attr((string) $portrait['height']); ?>"
                        class="contact-avatar-img"
                        loading="eager"
                        decoding="async">
                </div>
                <div class="contact-sidebar-arrow" aria-hidden="true">↘</div>
            </div>
        </header>

        <div class="contact-layout-grid">
            <!-- Columna Principal: Formulario Nativo wp_mail() con antispam y consentimiento -->
            <section class="contact-form-column" aria-label="Formulario de contacto">
                <div id="contact-form-status" tabindex="-1">
                    <?php if ($form_status === 'success') : ?>
                        <div class="contact-alert contact-alert--success" role="status" aria-live="polite">
                            <span class="contact-alert-dot" aria-hidden="true"></span>
                            <p><?php echo esc_html($form_message); ?></p>
                        </div>
                    <?php elseif ($form_status === 'error') : ?>
                        <div class="contact-alert contact-alert--error" role="alert">
                            <p><?php echo esc_html($form_message); ?></p>
                        </div>
                    <?php endif; ?>
                </div>

                <form method="post" action="<?php echo esc_url(get_permalink()); ?>" class="studio-contact-form" novalidate>
                    <?php wp_nonce_field('studio_contact_action', 'studio_contact_nonce'); ?>
                    <input type="hidden" name="studio_form_ts" value="<?php echo esc_attr((string) time()); ?>">

                    <div class="hp-field" aria-hidden="true">
                        <label for="studio_website">Website</label>
                        <input type="text" id="studio_website" name="studio_website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="contact-field-row">
                        <span class="contact-field-num" aria-hidden="true">01</span>
                        <div class="contact-field-body">
                            <label for="contact_name" class="contact-field-label">¿Cuál es tu nombre? <span aria-hidden="true">*</span></label>
                            <input
                                type="text"
                                id="contact_name"
                                name="contact_name"
                                required
                                maxlength="120"
                                autocomplete="name"
                                aria-required="true"
                                <?php if (!empty($form_errors['name'])) : ?>
                                aria-invalid="true"
                                aria-describedby="error_contact_name"
                                <?php endif; ?>
                                value="<?php echo esc_attr($form_values['name']); ?>"
                                placeholder="Tu nombre *"
                                class="contact-input">
                            <?php if (!empty($form_errors['name'])) : ?>
                                <p id="error_contact_name" class="contact-field-error" role="alert"><?php echo esc_html($form_errors['name']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="contact-field-row">
                        <span class="contact-field-num" aria-hidden="true">02</span>
                        <div class="contact-field-body">
                            <label for="contact_email" class="contact-field-label">¿Cuál es tu correo electrónico? <span aria-hidden="true">*</span></label>
                            <input
                                type="email"
                                id="contact_email"
                                name="contact_email"
                                required
                                maxlength="160"
                                autocomplete="email"
                                aria-required="true"
                                <?php if (!empty($form_errors['email'])) : ?>
                                aria-invalid="true"
                                aria-describedby="error_contact_email"
                                <?php endif; ?>
                                value="<?php echo esc_attr($form_values['email']); ?>"
                                placeholder="tu@empresa.com *"
                                class="contact-input">
                            <?php if (!empty($form_errors['email'])) : ?>
                                <p id="error_contact_email" class="contact-field-error" role="alert"><?php echo esc_html($form_errors['email']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="contact-field-row">
                        <span class="contact-field-num" aria-hidden="true">03</span>
                        <div class="contact-field-body">
                            <label for="contact_company" class="contact-field-label">¿Nombre de tu empresa o proyecto?</label>
                            <input
                                type="text"
                                id="contact_company"
                                name="contact_company"
                                maxlength="120"
                                autocomplete="organization"
                                value="<?php echo esc_attr($form_values['company']); ?>"
                                placeholder="Nombre de tu organización o marca (opcional)"
                                class="contact-input">
                        </div>
                    </div>

                    <div class="contact-field-row">
                        <span class="contact-field-num" aria-hidden="true">04</span>
                        <div class="contact-field-body">
                            <span class="contact-field-label" id="contact_service_label">¿En qué puedo ayudarte?</span>
                            <input
                                type="hidden"
                                id="contact_service"
                                name="contact_service"
                                value="<?php echo esc_attr($form_values['service']); ?>">
                            <div class="contact-service-pills" role="radiogroup" aria-labelledby="contact_service_label">
                                <?php foreach ($service_options as $opt_index => $option) :
                                    $is_selected = ($form_values['service'] === $option);
                                ?>
                                    <button
                                        type="button"
                                        role="radio"
                                        class="btn-liquid contact-service-pill<?php echo $is_selected ? ' active' : ''; ?>"
                                        data-service-value="<?php echo esc_attr($option); ?>"
                                        aria-checked="<?php echo $is_selected ? 'true' : 'false'; ?>"
                                        tabindex="<?php echo $is_selected || ($opt_index === 0 && !in_array($form_values['service'], $service_options, true)) ? '0' : '-1'; ?>">
                                        <?php echo esc_html($option); ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <div class="contact-field-row">
                        <span class="contact-field-num" aria-hidden="true">05</span>
                        <div class="contact-field-body">
                            <label for="contact_message" class="contact-field-label">Cuéntame sobre el alcance, plazos y objetivos <span aria-hidden="true">*</span></label>
                            <textarea
                                id="contact_message"
                                name="contact_message"
                                rows="4"
                                required
                                maxlength="4000"
                                aria-required="true"
                                <?php if (!empty($form_errors['message'])) : ?>
                                aria-invalid="true"
                                aria-describedby="error_contact_message"
                                <?php endif; ?>
                                placeholder="Hola David, buscamos construir un sitio a medida / automatizar flujos con IA... *"
                                class="contact-input contact-textarea"><?php echo esc_textarea($form_values['message']); ?></textarea>
                            <?php if (!empty($form_errors['message'])) : ?>
                                <p id="error_contact_message" class="contact-field-error" role="alert"><?php echo esc_html($form_errors['message']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="contact-privacy-row">
                        <label class="contact-privacy-check" for="contact_privacy">
                            <input
                                type="checkbox"
                                id="contact_privacy"
                                name="contact_privacy"
                                value="1"
                                required
                                aria-required="true"
                                <?php checked($form_values['privacy'] ?? '0', '1'); ?>
                                <?php if (!empty($form_errors['privacy'])) : ?>
                                aria-invalid="true"
                                aria-describedby="error_contact_privacy"
                                <?php endif; ?>>
                            <span>
                                <?php echo esc_html($privacy_label); ?>
                                <?php if ($privacy_url !== '') : ?>
                                    <a href="<?php echo esc_url($privacy_url); ?>" class="contact-privacy-link">Ver Política de Privacidad</a>.
                                <?php endif; ?>
                            </span>
                        </label>
                        <?php if (!empty($form_errors['privacy'])) : ?>
                            <p id="error_contact_privacy" class="contact-field-error" role="alert"><?php echo esc_html($form_errors['privacy']); ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="contact-submit-row">
                        <button type="submit" name="studio_contact_submit" value="1" class="btn-liquid btn-liquid--primary contact-submit-orb">
                            <?php echo esc_html($submit_text); ?> <span aria-hidden="true">↗</span>
                        </button>
                    </div>
                </form>
            </section>

            <!-- Columna Lateral: Datos de Contacto Directo, Ubicación y Redes Sociales Unificadas -->
            <aside class="contact-sidebar" aria-label="Datos de contacto y redes sociales">
                <?php if ($direct_email !== '' || ($direct_phone !== '' && $direct_tel !== '')) : ?>
                    <div class="contact-sidebar-block contact-sidebar-block--first">
                        <span class="meta-kicker">Datos de contacto</span>
                        <div class="contact-direct-stack">
                            <?php if ($direct_email !== '') : ?>
                                <a href="mailto:<?php echo esc_attr($direct_email); ?>" class="contact-direct-link">
                                    <?php echo esc_html($direct_email); ?>
                                </a>
                            <?php endif; ?>
                            <?php if ($direct_phone !== '' && $direct_tel !== '') : ?>
                                <a href="tel:<?php echo esc_attr($direct_tel); ?>" class="contact-direct-link contact-phone-link">
                                    <?php echo esc_html($direct_phone); ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($location !== '') : ?>
                    <div class="contact-sidebar-block">
                        <span class="meta-kicker">Ubicación</span>
                        <p class="contact-live-location"><?php echo esc_html($location); ?></p>
                        <p class="contact-live-time" id="contactLocalTime" aria-live="polite"></p>
                    </div>
                <?php endif; ?>

                <?php if (!empty($social_links)) : ?>
                    <div class="contact-sidebar-block">
                        <span class="meta-kicker">Redes sociales</span>
                        <?php get_template_part('template-parts/social-links', null, ['variant' => 'list', 'aria_label' => 'Redes sociales en contacto']); ?>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </div>
</main>

<?php
get_footer();