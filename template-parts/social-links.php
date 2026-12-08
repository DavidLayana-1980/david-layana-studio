<?php

/**
 * Componente unificado de enlaces a redes sociales — custom-studio
 *
 * Variantes soportadas vía $args['variant']:
 * - 'list'    : lista vertical con flecha (Contact sidebar)
 * - 'footer'  : lista horizontal con icono SVG + nombre (Footer global)
 * - 'compact' : iconos SVG compactos con etiqueta accesible (Menú móvil / Casos de estudio)
 */

if (!defined('ABSPATH')) {
    exit;
}

$social_links = studio_get_active_social_links();
if (empty($social_links)) {
    return;
}

$variant    = isset($args['variant']) && is_string($args['variant']) ? $args['variant'] : 'footer';
$aria_label = isset($args['aria_label']) && is_string($args['aria_label']) ? $args['aria_label'] : 'Redes sociales de David Layana';
?>

<?php if ($variant === 'list') : ?>
    <ul class="contact-socials-list" aria-label="<?php echo esc_attr($aria_label); ?>">
        <?php foreach ($social_links as $social) : ?>
            <li>
                <a
                    href="<?php echo esc_url($social['url']); ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="contact-social-link"
                    aria-label="<?php echo esc_attr($social['label'] . ' (se abre en una nueva pestaña)'); ?>">
                    <span class="contact-social-left">
                        <?php echo studio_render_social_icon_svg($social['key']); ?>
                        <span><?php echo esc_html($social['label']); ?></span>
                    </span>
                    <span class="social-arrow" aria-hidden="true">↗</span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php elseif ($variant === 'compact') : ?>
    <ul class="studio-socials-compact" aria-label="<?php echo esc_attr($aria_label); ?>">
        <?php foreach ($social_links as $social) : ?>
            <li>
                <a
                    href="<?php echo esc_url($social['url']); ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="studio-social-icon-link"
                    aria-label="<?php echo esc_attr($social['label'] . ' (se abre en una nueva pestaña)'); ?>"
                    title="<?php echo esc_attr($social['label']); ?>">
                    <?php echo studio_render_social_icon_svg($social['key']); ?>
                    <span class="sr-only"><?php echo esc_html($social['label']); ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else : ?>
    <ul class="footer-socials-list" aria-label="<?php echo esc_attr($aria_label); ?>">
        <?php foreach ($social_links as $social) : ?>
            <li>
                <a
                    href="<?php echo esc_url($social['url']); ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="footer-social-link"
                    aria-label="<?php echo esc_attr($social['label'] . ' (se abre en una nueva pestaña)'); ?>">
                    <?php echo studio_render_social_icon_svg($social['key']); ?>
                    <span><?php echo esc_html($social['label']); ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>