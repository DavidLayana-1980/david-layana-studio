<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Obtiene un hash anónimo de la IP del visitante para limitar envíos sin almacenar la IP en claro.
 */
function studio_get_contact_rate_key(): string
{
    $raw_ip = isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : 'unknown';
    return 'studio_cf_rl_' . substr(hash('sha256', $raw_ip . '|' . wp_salt('nonce')), 0, 24);
}

/**
 * Estado por defecto del formulario de contacto.
 *
 * @return array{status: string, message: string, values: array<string, string>, errors: array<string, string>}
 */
function studio_get_contact_default_state(): array
{
    $service_options = studio_get_contact_service_options();
    return [
        'status'  => 'idle',
        'message' => '',
        'values'  => [
            'name'    => '',
            'email'   => '',
            'company' => '',
            'service' => $service_options[0] ?? 'Desarrollo Web a Medida',
            'message' => '',
            'privacy' => '0',
        ],
        'errors'  => [],
    ];
}

/**
 * Procesa el POST en `template_redirect` y aplica Post/Redirect/Get (PRG)
 * para evitar reenvíos duplicados al recargar la página.
 */
add_action('template_redirect', static function (): void {
    if (!is_page('contact') && !is_page_template('page-contact.php')) {
        return;
    }

    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !isset($_POST['studio_contact_submit'])) {
        return;
    }

    $result = studio_handle_contact_submission();
    $token  = wp_generate_password(16, false, false);

    set_transient('studio_cf_state_' . $token, $result, 120);

    $redirect_url = add_query_arg('contact_ref', $token, get_permalink() ?: home_url('/contact/')) . '#contact-form-status';
    wp_safe_redirect($redirect_url);
    exit;
});

/**
 * Recupera el estado tras PRG (una sola lectura) o devuelve el estado inicial.
 *
 * @return array{status: string, message: string, values: array<string, string>, errors: array<string, string>}
 */
function studio_process_contact_form(): array
{
    if (isset($_GET['contact_ref'])) {
        $ref = preg_replace('/[^A-Za-z0-9]/', '', (string) wp_unslash($_GET['contact_ref'])) ?? '';
        if ($ref !== '') {
            $transient_key = 'studio_cf_state_' . $ref;
            $stored        = get_transient($transient_key);
            if (is_array($stored)) {
                delete_transient($transient_key);
                return $stored;
            }
        }
    }

    return studio_get_contact_default_state();
}

/**
 * Validación, protección antispam y envío seguro vía wp_mail().
 *
 * @return array{status: string, message: string, values: array<string, string>, errors: array<string, string>}
 */
function studio_handle_contact_submission(): array
{
    $default_state   = studio_get_contact_default_state();
    $default_values  = $default_state['values'];
    $service_options = studio_get_contact_service_options();

    // 1. Verificación Nonce (CSRF)
    $nonce = isset($_POST['studio_contact_nonce']) ? sanitize_text_field(wp_unslash((string) $_POST['studio_contact_nonce'])) : '';
    if (!wp_verify_nonce($nonce, 'studio_contact_action')) {
        return [
            'status'  => 'error',
            'message' => 'Tu sesión de seguridad expiró. Recarga la página e inténtalo nuevamente.',
            'values'  => $default_values,
            'errors'  => [],
        ];
    }

    // 2. Honeypot invisible (bots)
    $honeypot = isset($_POST['studio_website']) ? trim((string) wp_unslash($_POST['studio_website'])) : '';
    if ($honeypot !== '') {
        return [
            'status'  => 'success',
            'message' => (string) studio_get_option('contact_success_msg', 'Gracias por escribir. Revisaré tu mensaje y te responderé muy pronto.'),
            'values'  => $default_values,
            'errors'  => [],
        ];
    }

    // 3. Control de tiempo mínimo (trampa anti-bots instantáneos < 2s)
    $issued_at = isset($_POST['studio_form_ts']) ? (int) wp_unslash((string) $_POST['studio_form_ts']) : 0;
    $elapsed   = time() - $issued_at;
    if ($issued_at <= 0 || $elapsed < 2 || $elapsed > 86400) {
        return [
            'status'  => 'error',
            'message' => 'No se pudo verificar el envío del formulario. Por favor inténtalo nuevamente.',
            'values'  => $default_values,
            'errors'  => [],
        ];
    }

    // 4. Límite de tasa (máximo 5 intentos cada 15 minutos por IP hasheada)
    $rate_key = studio_get_contact_rate_key();
    $attempts = (int) get_transient($rate_key);
    if ($attempts >= 5) {
        return [
            'status'  => 'error',
            'message' => 'Has enviado varios mensajes en poco tiempo. Espera unos minutos o escríbeme directamente por correo.',
            'values'  => $default_values,
            'errors'  => [],
        ];
    }

    // 5. Sanitización y límites de longitud
    $raw_service = isset($_POST['contact_service']) ? sanitize_text_field(wp_unslash((string) $_POST['contact_service'])) : '';
    $service     = in_array($raw_service, $service_options, true) ? $raw_service : ($service_options[0] ?? 'Desarrollo Web a Medida');

    $values = [
        'name'    => mb_substr(isset($_POST['contact_name']) ? sanitize_text_field(wp_unslash((string) $_POST['contact_name'])) : '', 0, 120),
        'email'   => mb_substr(isset($_POST['contact_email']) ? sanitize_email(wp_unslash((string) $_POST['contact_email'])) : '', 0, 160),
        'company' => mb_substr(isset($_POST['contact_company']) ? sanitize_text_field(wp_unslash((string) $_POST['contact_company'])) : '', 0, 120),
        'service' => mb_substr($service, 0, 100),
        'message' => mb_substr(isset($_POST['contact_message']) ? sanitize_textarea_field(wp_unslash((string) $_POST['contact_message'])) : '', 0, 4000),
        'privacy' => !empty($_POST['contact_privacy']) ? '1' : '0',
    ];

    // 6. Validación por campo
    $errors = [];
    if (mb_strlen($values['name']) < 2) {
        $errors['name'] = 'Ingresa tu nombre (al menos 2 caracteres).';
    }
    if (!is_email($values['email'])) {
        $errors['email'] = 'Ingresa una dirección de correo electrónico válida.';
    }
    if (mb_strlen($values['message']) < 10) {
        $errors['message'] = 'Cuéntame brevemente sobre tu proyecto (mínimo 10 caracteres).';
    }
    if ($values['privacy'] !== '1') {
        $errors['privacy'] = 'Debes aceptar el aviso de privacidad para enviar el mensaje.';
    }

    if (!empty($errors)) {
        return [
            'status'  => 'error',
            'message' => 'Revisa los campos marcados antes de enviar tu consulta.',
            'values'  => $values,
            'errors'  => $errors,
        ];
    }

    set_transient($rate_key, $attempts + 1, 15 * MINUTE_IN_SECONDS);

    // 7. Protección contra inyección de cabeceras de correo
    $safe_name    = preg_replace('/[\r\n<>"]/', '', $values['name']) ?? '';
    $safe_email   = preg_replace('/[\r\n<>"]/', '', $values['email']) ?? '';
    $safe_service = preg_replace('/[\r\n]/', '', $values['service']) ?? '';

    $configured_recipient = sanitize_email((string) studio_get_option('contact_recipient_email', ''));
    $admin_email          = sanitize_email((string) get_option('admin_email'));
    $recipient            = is_email($configured_recipient)
        ? $configured_recipient
        : (is_email($admin_email) ? $admin_email : sanitize_email((string) studio_get_option('contact_email', 'davidlayana@gmail.com')));

    $studio_name = (string) studio_get_option('brand_studio_name', 'David Layana — Web Studio');
    $subject     = sprintf('[%s] Nuevo proyecto: %s (%s)', $studio_name, $safe_name, $safe_service);

    $body_lines = [
        'Has recibido una nueva consulta desde el formulario de Contact:',
        '',
        'Nombre: ' . $values['name'],
        'Correo: ' . $values['email'],
        'Organización / Proyecto: ' . ($values['company'] !== '' ? $values['company'] : 'No especificada'),
        'Especialidad de interés: ' . $values['service'],
        'Consentimiento de privacidad: Aceptado',
        '',
        'Mensaje:',
        $values['message'],
        '',
        '---',
        'Enviado desde: ' . (get_permalink() ?: home_url('/contact/')),
    ];

    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        sprintf('Reply-To: %s <%s>', $safe_name, $safe_email),
    ];

    $sent = wp_mail($recipient, $subject, implode("\n", $body_lines), $headers);

    if (!$sent) {
        return [
            'status'  => 'error',
            'message' => 'No se pudo enviar el correo desde el servidor en este momento. Puedes escribirme directamente por correo electrónico o teléfono.',
            'values'  => $values,
            'errors'  => [],
        ];
    }

    $success_base = (string) studio_get_option('contact_success_msg', 'Mensaje recibido. Gracias por escribir — te responderé muy pronto.');
    return [
        'status'  => 'success',
        'message' => $success_base,
        'values'  => $default_values,
        'errors'  => [],
    ];
}