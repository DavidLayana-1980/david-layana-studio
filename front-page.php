<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>David Layana — Freelance Designer & Developer</title>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

    <!-- Preloader interactivo con saludos internacionales -->
    <div class="preloader-overlay" id="preloader" aria-hidden="true">
        <div class="preloader-content">
            <span class="preloader-dot"></span>
            <span class="preloader-word" id="preloaderText">Hello</span>
        </div>
    </div>

    <!-- Header Superior -->
    <header class="site-header">
        <div class="header-inner">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                <span class="copy-symbol">©</span>
                <span class="logo-text">Code by David Layana</span>
            </a>
            <nav class="main-nav">
                <a href="#work" class="nav-item">Work</a>
                <a href="<?php echo esc_url(home_url('/blog/')); ?>" class="nav-item">Blog</a>
                <a href="#about" class="nav-item">About</a>
                <a href="#contact" class="nav-item">Contact</a>
            </nav>
        </div>
    </header>

    <main>
        <!-- Hero Section Principal -->
        <section class="hero-section">
            <div class="hero-container">

                <!-- Píldora de Ubicación (Alineada al mismo nivel que Freelance) -->
                <div class="hero-location-pill">
                    <span class="loc-text" id="userLocation">Located<br>in Ecuador</span>
                    <div class="globe-icon" aria-hidden="true">
                        <svg class="globe-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="2" y1="12" x2="22" y2="12"></line>
                            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Columna derecha: Flecha y Rol alineados con Located -->
                <div class="hero-role-wrap">
                    <div class="hero-arrow">↘</div>
                    <h2 class="hero-role">Freelance<br>Designer & Developer</h2>
                </div>

                <!-- Retrato Central -->
                <div class="hero-portrait-wrapper">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/profile.png"
                        alt="David Layana"
                        class="hero-portrait">
                </div>

            </div>

            <!-- Marquesina Tipográfica Gigante (Delante de la silueta, sin recortes en descendentes) -->
            <div class="hero-slider-wrap" aria-hidden="true">
                <div class="hero-slider" id="heroSlider">
                    <p class="slider-text">David Layana — Web Studio — David Layana — Web Studio — </p>
                    <p class="slider-text">David Layana — Web Studio — David Layana — Web Studio — </p>
                </div>
            </div>
        </section>

        <!-- Showcase de Servicios -->
        <?php get_template_part('template-parts/services-showcase'); ?>
    </main>

    <?php wp_footer(); ?>
</body>

</html>