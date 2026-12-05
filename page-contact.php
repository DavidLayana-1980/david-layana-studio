<?php

/**
 * Template Name: Contact Page
 *
 * Plantilla minimalista para /contact/ alineada a la referencia de Dennis Snellenberg — custom-studio
 */

if (!defined('ABSPATH')) {
    exit;
}

$contact_result = studio_process_contact_form();
$form_status    = $contact_result['status'];
$form_message   = $contact_result['message'];
$form_values    = $contact_result['values'];

$direct_email = 'davidlayana@gmail.com';
$direct_phone = '+593 96 311 3566';
$direct_tel   = '+593963113566';
$portrait_url = get_template_directory_uri() . '/assets/images/profile.png';

$service_options = [
    'Desarrollo Web a Medida',
    'Agentes IA & Automatización',
    'Rendimiento & SEO Técnico',
    'Consultoría / Otro',
];

$social_links = [
    ['label' => 'GitHub',    'url' => 'https://github.com/DavidLayana-1980'],
    ['label' => 'LinkedIn',  'url' => 'https://www.linkedin.com/in/davidlayana/'],
    ['label' => 'Instagram', 'url' => 'https://www.instagram.com/davidlayana/'],
    ['label' => 'Facebook',  'url' => 'https://www.facebook.com/davidlayana/'],
    ['label' => 'TikTok',    'url' => 'https://www.tiktok.com/@davidlayana'],
    ['label' => 'Behance',   'url' => 'https://www.behance.net/davidlayana'],
];

get_header();
?>

<main class="studio-page-main contact-page-main">
    <div class="studio-page-container">
        <!-- Fila Superior Alineada al Referente: Titular a la izquierda + Retrato Circular a la derecha -->
        <header class="contact-top-grid">
            <div class="contact-hero-col">
                <span class="label">( Hablemos )</span>
                <h1 class="studio-hero-title">
                    Iniciemos un proyecto con <em class="editorial-italic">criterio</em>.
                </h1>
            </div>

            <div class="contact-portrait-col">
                <div class="contact-avatar-frame">
                    <img
                        src="<?php echo esc_url($portrait_url); ?>"
                        alt="David Layana"
                        class="contact-avatar-img"
                        loading="eager">
                </div>
                <div class="contact-sidebar-arrow" aria-hidden="true">↘</div>
            </div>
        </header>

        <div class="contact-layout-grid">
            <!-- Columna Principal: Formulario Nativo wp_mail() -->
            <section class="contact-form-column" aria-label="Formulario de contacto">
                <?php if ($form_status === 'success') : ?>
                    <div class="contact-alert contact-alert--success" role="status">
                        <span class="contact-alert-dot" aria-hidden="true"></span>
                        <p><?php echo esc_html($form_message); ?></p>
                    </div>
                <?php elseif ($form_status === 'error') : ?>
                    <div class="contact-alert contact-alert--error" role="alert">
                        <p><?php echo esc_html($form_message); ?></p>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?php echo esc_url(get_permalink()); ?>" class="studio-contact-form" novalidate>
                    <?php wp_nonce_field('studio_contact_action', 'studio_contact_nonce'); ?>

                    <div class="hp-field" aria-hidden="true">
                        <label for="studio_website">Website</label>
                        <input type="text" id="studio_website" name="studio_website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="contact-field-row">
                        <span class="contact-field-num">01</span>
                        <div class="contact-field-body">
                            <label for="contact_name" class="contact-field-label">¿Cuál es tu nombre?</label>
                            <input
                                type="text"
                                id="contact_name"
                                name="contact_name"
                                required
                                value="<?php echo esc_attr($form_values['name']); ?>"
                                placeholder="David Layana *"
                                class="contact-input">
                        </div>
                    </div>

                    <div class="contact-field-row">
                        <span class="contact-field-num">02</span>
                        <div class="contact-field-body">
                            <label for="contact_email" class="contact-field-label">¿Cuál es tu correo electrónico?</label>
                            <input
                                type="email"
                                id="contact_email"
                                name="contact_email"
                                required
                                value="<?php echo esc_attr($form_values['email']); ?>"
                                placeholder="tu@empresa.com *"
                                class="contact-input">
                        </div>
                    </div>

                    <div class="contact-field-row">
                        <span class="contact-field-num">03</span>
                        <div class="contact-field-body">
                            <label for="contact_company" class="contact-field-label">¿Nombre de tu empresa o proyecto?</label>
                            <input
                                type="text"
                                id="contact_company"
                                name="contact_company"
                                value="<?php echo esc_attr($form_values['company']); ?>"
                                placeholder="Ej. ArthaTech S.A.S. (opcional)"
                                class="contact-input">
                        </div>
                    </div>

                    <div class="contact-field-row">
                        <span class="contact-field-num">04</span>
                        <div class="contact-field-body">
                            <span class="contact-field-label">¿En qué puedo ayudarte?</span>
                            <input
                                type="hidden"
                                id="contact_service"
                                name="contact_service"
                                value="<?php echo esc_attr($form_values['service']); ?>">
                            <div class="contact-service-pills" role="radiogroup" aria-label="Servicio de interés">
                                <?php foreach ($service_options as $option) :
                                    $is_selected = ($form_values['service'] === $option);
                                ?>
                                    <button
                                        type="button"
                                        class="btn-liquid contact-service-pill<?php echo $is_selected ? ' active' : ''; ?>"
                                        data-service-value="<?php echo esc_attr($option); ?>"
                                        aria-pressed="<?php echo $is_selected ? 'true' : 'false'; ?>">
                                        <?php echo esc_html($option); ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <div class="contact-field-row">
                        <span class="contact-field-num">05</span>
                        <div class="contact-field-body">
                            <label for="contact_message" class="contact-field-label">Cuéntame sobre el alcance, plazos y objetivos</label>
                            <textarea
                                id="contact_message"
                                name="contact_message"
                                rows="4"
                                required
                                placeholder="Hola David, buscamos construir un sitio a medida / automatizar flujos con IA... *"
                                class="contact-input contact-textarea"><?php echo esc_textarea($form_values['message']); ?></textarea>
                        </div>
                    </div>

                    <div class="contact-submit-row">
                        <button type="submit" name="studio_contact_submit" value="1" class="btn-liquid btn-liquid--primary contact-submit-orb">
                            Enviar mensaje ↗
                        </button>
                    </div>
                </form>
            </section>

            <!-- Columna Lateral: Datos de Contacto Directo (Correo + Teléfono), Ubicación en Vivo y Redes -->
            <aside class="contact-sidebar" aria-label="Datos de contacto y redes sociales">
                <div class="contact-sidebar-block contact-sidebar-block--first">
                    <span class="meta-kicker">Datos de contacto</span>
                    <div class="contact-direct-stack">
                        <a href="mailto:<?php echo esc_attr($direct_email); ?>" class="contact-direct-link">
                            <?php echo esc_html($direct_email); ?>
                        </a>
                        <a href="tel:<?php echo esc_attr($direct_tel); ?>" class="contact-direct-link contact-phone-link">
                            <?php echo esc_html($direct_phone); ?>
                        </a>
                    </div>
                </div>

                <div class="contact-sidebar-block">
                    <span class="meta-kicker">Ubicación en vivo</span>
                    <p class="contact-live-location" data-live-location-inline>Guayaquil, Ecuador</p>
                    <p class="contact-live-time" id="contactLocalTime" aria-live="polite"></p>
                </div>

                <div class="contact-sidebar-block">
                    <span class="meta-kicker">Redes sociales</span>
                    <ul class="contact-socials-list">
                        <?php foreach ($social_links as $social) : ?>
                            <li>
                                <a
                                    href="<?php echo esc_url($social['url']); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="contact-social-link">
                                    <span><?php echo esc_html($social['label']); ?></span>
                                    <span class="social-arrow" aria-hidden="true">↗</span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</main>

<?php
get_footer();
