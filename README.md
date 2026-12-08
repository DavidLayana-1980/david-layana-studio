# David Layana — Web Studio (Custom Studio WordPress Theme)

Tema personalizado de WordPress para el portafolio profesional de **David Layana — Web Studio**, diseñado con arquitectura modular en PHP 8+, JavaScript nativo, GSAP y Lenis.

## Requisitos
- WordPress 6.2 o superior
- PHP 8.0 o superior
- Enlaces permanentes configurados en **Nombre de la entrada** (`Ajustes → Enlaces permanentes`)

## Estructura del tema
- `functions.php`: cargador modular, soporte del tema, clases del `<body>` y enqueue con cache-busting por `filemtime()`.
- `inc/options.php`: esquema de opciones del estudio, sanitización estricta, redes sociales y lectura dinámica de especialidades.
- `inc/admin-settings.php`: panel unificado **Studio Admin** en `wp-admin` (solo administradores con `manage_options`).
- `inc/cpt-work.php`: registro del CPT `work`, taxonomías `specialty` y `work_tag`, campos meta de especialidades y metabox de Casos de Estudio con selector de Biblioteca de Medios.
- `inc/contact-form.php`: procesador seguro del formulario de `/contact/` con patrón PRG, Nonce, Honeypot, trampa temporal, límite de tasa y consentimiento de privacidad.
- `inc/seo.php`: meta description, canonical, Open Graph, Twitter Card, JSON-LD y cabeceras HTTP de seguridad (cede automáticamente el control si existe Yoast, Rank Math, SEOPress o AIOSEO).
- `template-parts/services-showcase.php`: acordeón de especialidades y proyectos en portada.
- `template-parts/social-links.php`: renderizador unificado de redes sociales para Footer, Contact, Menú móvil y Casos de Estudio.
- Plantillas: `front-page.php`, `archive-work.php`, `taxonomy-specialty.php`, `single-work.php`, `page-about.php`, `page-contact.php`, `home.php`, `single.php`, `page.php`, `404.php`, `index.php`.

## Dónde administrar cada elemento en WordPress (sin tocar código)
1. **Studio Admin → General y Contacto**: logotipo, correo público, correo receptor del formulario, teléfono, ubicación, zona horaria IANA, biografías de autor, página de Política de Privacidad y textos del pie de página.
2. **Studio Admin → Redes Sociales**: URLs de **LinkedIn, YouTube, Instagram, Facebook, Behance, GitHub y TikTok**. Cualquier red dejada vacía se oculta automáticamente en todo el sitio.
3. **Studio Admin → Portada**: retrato principal (Biblioteca de Medios), preloader, rol del Hero, marquesina y títulos/botones de Servicios.
4. **Studio Admin → Página About**: titulares, columnas narrativas, pilares (con opción para mostrar/ocultar), stack tecnológico y CTA final.
5. **Studio Admin → Página Contact**: encabezados, retrato circular opcional, opciones de servicio del formulario, texto de consentimiento y mensaje de confirmación.
6. **Studio Admin → SEO y Metadatos**: meta descripciones globales, imagen Open Graph predeterminada y titulares de Work y Blog.
7. **Work → Especialidades**: categorías de servicios, número editorial (`01`, `02`…), orden, subtítulo técnico, mensaje de estado en preparación y casilla de visibilidad pública.
8. **Work → Añadir Nuevo Proyecto**: casos de estudio con estado **Borrador / Vista previa / Publicado**, imagen destacada, metabox de cliente/rol/año/sitio en vivo/reto/galería visual y metadatos SEO propios.

## Cómo publicar nuevos casos de estudio (ej. Tattva Shala e Impacto Positivo)
1. En `wp-admin`, ir a **Work → Añadir Proyecto**.
2. Completar título, contenido editorial, **Imagen destacada**, asignar al menos una **Especialidad** y **Etiquetas Técnicas**.
3. Completar el metabox **Detalles del Caso de Estudio** (Cliente, Rol, Ubicación, Año, URL en vivo, Reto, Galería desde Biblioteca de Medios y opcionalmente campos SEO).
4. Ajustar el campo **Orden** (Atributos de página) si se desea controlar su posición en portada y `/work/`.
5. Guardar como **Borrador** y verificar con **Vista previa** en móvil y escritorio.
6. Cuando esté aprobado, hacer clic en **Publicar**.

## Verificación local antes de desplegar
```bash
# Validar sintaxis PHP (en entorno con PHP CLI 8+)
find . -name '*.php' -exec php -l {} +

# Validar sintaxis JavaScript (Node.js)
node --check assets/js/main.js
node --check assets/js/admin.js