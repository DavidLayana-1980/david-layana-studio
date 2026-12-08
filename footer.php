<?php

/**
 * Footer global minimalista — custom-studio
 */

if (!defined('ABSPATH')) {
    exit;
}

$contact_email  = sanitize_email((string) studio_get_option('contact_email', 'davidlayana@gmail.com'));
$contact_phone  = trim((string) studio_get_option('contact_phone_display', '+593 96 311 3566'));
$contact_tel    = trim((string) studio_get_option('contact_phone_href', '+593963113566'));
$location       = trim((string) studio_get_option('studio_location', 'Guayaquil, Ecuador'));
$footer_cta     = trim((string) studio_get_option('footer_cta_label', 'Disponible para nuevos proyectos'));
$copyright_name = trim((string) studio_get_option('footer_copyright', 'David Layana — Web Studio'));
$privacy_url    = studio_get_privacy_url();
$contact_page   = get_page_by_path('contact');
$contact_url    = $contact_page ? get_permalink($contact_page) : home_url('/contact/');
?>

<footer class="site-footer" aria-label="Pie de página">
    <div class="site-footer-inner">
        <div class="site-footer-top">
            <div class="site-footer-brand">
                <?php if ($footer_cta !== '') : ?>
                    <span class="footer-status-label">
                        <span class="footer-status-dot" aria-hidden="true"></span>
                        <?php echo esc_html($footer_cta); ?>
                    </span>
                <?php endif; ?>
                <div class="site-footer-contacts">
                    <?php if ($contact_email !== '') : ?>
                        <a href="mailto:<?php echo esc_attr($contact_email); ?>" class="footer-contact-link">
                            <?php echo esc_html($contact_email); ?>
                        </a>
                    <?php endif; ?>
                    <?php if ($contact_phone !== '' && $contact_tel !== '') : ?>
                        <a href="tel:<?php echo esc_attr($contact_tel); ?>" class="footer-contact-link footer-phone-link">
                            <?php echo esc_html($contact_phone); ?>
                        </a>
                    <?php endif; ?>
                    <a href="<?php echo esc_url($contact_url); ?>" class="footer-contact-link footer-contact-cta" data-transition-label="Contact">
                        Iniciar proyecto <span aria-hidden="true">↗</span>
                    </a>
                </div>
            </div>

            <div class="site-footer-socials">
                <span class="footer-meta-kicker">Redes sociales</span>
                <?php get_template_part('template-parts/social-links', null, ['variant' => 'footer', 'aria_label' => 'Redes sociales en pie de página']); ?>
            </div>
        </div>

        <div class="site-footer-bottom">
            <p class="footer-copyright">
                © <?php echo esc_html(gmdate('Y')); ?> <?php echo esc_html($copyright_name); ?>
                <?php if ($location !== '') : ?>
                    <span class="footer-sep" aria-hidden="true">·</span>
                    <span><?php echo esc_html($location); ?></span>
                <?php endif; ?>
            </p>
            <div class="footer-legal-links">
                <?php if ($privacy_url !== '') : ?>
                    <a href="<?php echo esc_url($privacy_url); ?>" class="footer-legal-link">Política de Privacidad</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>

</html>