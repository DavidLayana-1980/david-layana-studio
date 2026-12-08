<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Comprueba si existe un plugin SEO activo para evitar metadatos duplicados.
 */
function studio_has_seo_plugin(): bool
{
    return defined('WPSEO_VERSION')
        || defined('RANK_MATH_VERSION')
        || defined('SEOPRESS_VERSION')
        || defined('AIOSEO_VERSION');
}

/**
 * Sugerencias de preconexión para recursos externos autorizados.
 *
 * @param array<int, string|array<string, string>> $urls
 * @return array<int, string|array<string, string>>
 */
add_filter('wp_resource_hints', static function (array $urls, string $relation_type): array {
    if ($relation_type === 'preconnect') {
        $urls[] = 'https://fonts.googleapis.com';
        $urls[] = [
            'href'        => 'https://fonts.gstatic.com',
            'crossorigin' => 'anonymous',
        ];
        $urls[] = 'https://cdnjs.cloudflare.com';
        $urls[] = 'https://cdn.jsdelivr.net';
    }
    return $urls;
}, 10, 2);

/**
 * Cabeceras HTTP de seguridad básicas sin interferir con el panel ni con el Personalizador.
 */
add_action('send_headers', static function (): void {
    if (is_admin() || is_customize_preview() || headers_sent()) {
        return;
    }

    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    header('X-Frame-Options: SAMEORIGIN');
});

/**
 * Sobreescribe el <title> cuando un Caso de Estudio tiene título SEO personalizado.
 *
 * @param array<string, string> $parts
 * @return array<string, string>
 */
add_filter('document_title_parts', static function (array $parts): array {
    if (studio_has_seo_plugin()) {
        return $parts;
    }

    if (is_singular('work')) {
        $custom_title = trim((string) get_post_meta((int) get_queried_object_id(), '_work_seo_title', true));
        if ($custom_title !== '') {
            $parts['title'] = $custom_title;
        }
    } elseif (is_post_type_archive('work')) {
        $work_title = trim((string) studio_get_option('seo_work_title', 'Portafolio y Casos de Estudio'));
        if ($work_title !== '') {
            $parts['title'] = $work_title;
        }
    }

    return $parts;
});

/**
 * Resuelve los metadatos SEO/OG para la vista actual.
 *
 * @return array{title: string, description: string, url: string, type: string, image: string, robots: string}
 */
function studio_get_current_seo_context(): array
{
    $site_name     = (string) studio_get_option('brand_studio_name', get_bloginfo('name') ?: 'David Layana — Web Studio');
    $default_desc  = trim((string) studio_get_option('seo_site_description', get_bloginfo('description')));
    $default_og_id = absint(studio_get_option('seo_default_og_image_id', 0));
    $default_image = $default_og_id > 0
        ? (string) wp_get_attachment_image_url($default_og_id, 'large')
        : get_template_directory_uri() . '/assets/images/profile.png';

    $title       = wp_get_document_title();
    $description = $default_desc;
    $url         = home_url('/');
    $type        = 'website';
    $image       = $default_image;
    $robots      = '';

    if (is_404() || is_search()) {
        $robots = 'noindex, follow';
        $url    = home_url('/');
    } elseif (is_front_page()) {
        $url = home_url('/');
    } elseif (is_post_type_archive('work')) {
        $url         = get_post_type_archive_link('work') ?: home_url('/work/');
        $description = trim((string) studio_get_option('seo_work_description', $default_desc));
    } elseif (is_tax('specialty')) {
        $term = get_queried_object();
        if ($term instanceof \WP_Term) {
            $link        = get_term_link($term);
            $url         = is_string($link) ? $link : home_url('/work/');
            $term_desc   = trim(wp_strip_all_tags($term->description));
            $description = $term_desc !== '' ? $term_desc : sprintf('Casos de estudio y servicios de %s — %s.', $term->name, $site_name);
        }
    } elseif (is_home() && !is_front_page()) {
        $posts_page  = (int) get_option('page_for_posts');
        $url         = $posts_page ? (string) get_permalink($posts_page) : home_url('/blog/');
        $description = trim((string) studio_get_option('seo_blog_description', $default_desc));
    } elseif (is_singular('work')) {
        $post_id   = (int) get_queried_object_id();
        $url       = (string) get_permalink($post_id);
        $type      = 'article';
        $seo_desc  = trim((string) get_post_meta($post_id, '_work_seo_description', true));
        $excerpt   = trim(wp_strip_all_tags((string) get_post_field('post_excerpt', $post_id)));
        $challenge = trim(wp_strip_all_tags((string) get_post_meta($post_id, '_work_challenge', true)));
        $content   = trim(wp_strip_all_tags((string) get_post_field('post_content', $post_id)));

        $description = $seo_desc !== ''
            ? $seo_desc
            : ($excerpt !== '' ? $excerpt : ($challenge !== '' ? $challenge : $content));

        $og_id = absint(get_post_meta($post_id, '_work_og_image_id', true));
        if ($og_id > 0) {
            $custom_og = wp_get_attachment_image_url($og_id, 'large');
            if (is_string($custom_og) && $custom_og !== '') {
                $image = $custom_og;
            }
        } else {
            $work_img = get_the_post_thumbnail_url($post_id, 'large') ?: studio_get_work_preview_image($post_id);
            if (is_string($work_img) && $work_img !== '') {
                $image = $work_img;
            }
        }
    } elseif (is_singular()) {
        $post_id = (int) get_queried_object_id();
        $url     = (string) get_permalink($post_id);
        $type    = is_singular('post') ? 'article' : 'website';

        $excerpt = trim(wp_strip_all_tags((string) get_post_field('post_excerpt', $post_id)));
        $content = trim(wp_strip_all_tags((string) get_post_field('post_content', $post_id)));
        if ($excerpt !== '') {
            $description = $excerpt;
        } elseif ($content !== '') {
            $description = $content;
        }

        $thumb = get_the_post_thumbnail_url($post_id, 'large');
        if (is_string($thumb) && $thumb !== '') {
            $image = $thumb;
        }
    }

    $description = preg_replace('/\s+/', ' ', trim($description)) ?? '';
    if (mb_strlen($description) > 165) {
        $description = rtrim(mb_substr($description, 0, 162), ' ,.;:') . '…';
    }

    return [
        'title'       => $title,
        'description' => $description !== '' ? $description : $default_desc,
        'url'         => $url,
        'type'        => $type,
        'image'       => $image,
        'robots'      => $robots,
    ];
}

/**
 * Imprime meta description, canonical, Open Graph, Twitter Card y JSON-LD.
 */
add_action('wp_head', static function (): void {
    if (studio_has_seo_plugin()) {
        return;
    }

    $ctx       = studio_get_current_seo_context();
    $site_name = (string) studio_get_option('brand_studio_name', get_bloginfo('name') ?: 'David Layana — Web Studio');
    $locale    = str_replace('-', '_', get_bloginfo('language') ?: 'es_EC');

    if ($ctx['robots'] !== '') {
        echo '<meta name="robots" content="' . esc_attr($ctx['robots']) . '">' . "\n";
    }
    if ($ctx['description'] !== '') {
        echo '<meta name="description" content="' . esc_attr($ctx['description']) . '">' . "\n";
    }
    if (!is_singular() && !is_404() && !is_search() && $ctx['url'] !== '') {
        echo '<link rel="canonical" href="' . esc_url($ctx['url']) . '">' . "\n";
    }

    echo '<meta property="og:locale" content="' . esc_attr($locale) . '">' . "\n";
    echo '<meta property="og:type" content="' . esc_attr($ctx['type']) . '">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr($site_name) . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($ctx['title']) . '">' . "\n";
    if ($ctx['description'] !== '') {
        echo '<meta property="og:description" content="' . esc_attr($ctx['description']) . '">' . "\n";
    }
    echo '<meta property="og:url" content="' . esc_url($ctx['url']) . '">' . "\n";
    if ($ctx['image'] !== '') {
        echo '<meta property="og:image" content="' . esc_url($ctx['image']) . '">' . "\n";
    }

    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($ctx['title']) . '">' . "\n";
    if ($ctx['description'] !== '') {
        echo '<meta name="twitter:description" content="' . esc_attr($ctx['description']) . '">' . "\n";
    }
    if ($ctx['image'] !== '') {
        echo '<meta name="twitter:image" content="' . esc_url($ctx['image']) . '">' . "\n";
    }

    $same_as = array_map(
        static fn(array $s): string => $s['url'],
        studio_get_active_social_links()
    );

    $graph = [];

    $person_node = [
        '@type'    => 'Person',
        '@id'      => home_url('/#person'),
        'name'     => 'David Layana',
        'url'      => home_url('/'),
        'jobTitle' => trim((string) studio_get_option('hero_role_line1', 'Freelance') . ' ' . (string) studio_get_option('hero_role_line2', 'Designer & Developer')),
    ];
    if (!empty($same_as)) {
        $person_node['sameAs'] = $same_as;
    }

    if (is_front_page() || is_page('about') || is_page_template('page-about.php')) {
        $graph[] = $person_node;
        $graph[] = [
            '@type'       => 'WebSite',
            '@id'         => home_url('/#website'),
            'name'        => $site_name,
            'url'         => home_url('/'),
            'description' => $ctx['description'],
            'publisher'   => ['@id' => home_url('/#person')],
        ];
    } elseif (is_singular('work')) {
        $post_id   = (int) get_queried_object_id();
        $work_node = [
            '@type'         => 'CreativeWork',
            'name'          => wp_strip_all_tags(get_the_title($post_id)),
            'description'   => $ctx['description'],
            'url'           => $ctx['url'],
            'datePublished' => get_the_date('c', $post_id),
            'dateModified'  => get_the_modified_date('c', $post_id),
            'creator'       => $person_node,
        ];
        if ($ctx['image'] !== '') {
            $work_node['image'] = $ctx['image'];
        }
        $graph[] = $work_node;
        $graph[] = [
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type'    => 'ListItem',
                    'position' => 1,
                    'name'     => 'Inicio',
                    'item'     => home_url('/'),
                ],
                [
                    '@type'    => 'ListItem',
                    'position' => 2,
                    'name'     => 'Work',
                    'item'     => get_post_type_archive_link('work') ?: home_url('/work/'),
                ],
                [
                    '@type'    => 'ListItem',
                    'position' => 3,
                    'name'     => wp_strip_all_tags(get_the_title($post_id)),
                    'item'     => $ctx['url'],
                ],
            ],
        ];
    } elseif (is_singular('post')) {
        $post_id   = (int) get_queried_object_id();
        $blog_node = [
            '@type'         => 'BlogPosting',
            'headline'      => wp_strip_all_tags(get_the_title($post_id)),
            'description'   => $ctx['description'],
            'url'           => $ctx['url'],
            'datePublished' => get_the_date('c', $post_id),
            'dateModified'  => get_the_modified_date('c', $post_id),
            'author'        => $person_node,
        ];
        if ($ctx['image'] !== '') {
            $blog_node['image'] = $ctx['image'];
        }
        $graph[] = $blog_node;
    }

    if (!empty($graph)) {
        $json = wp_json_encode(
            [
                '@context' => 'https://schema.org',
                '@graph'   => $graph,
            ],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
        );
        if (is_string($json) && $json !== '') {
            echo '<script type="application/ld+json">' . $json . '</script>' . "\n";
        }
    }
}, 5);