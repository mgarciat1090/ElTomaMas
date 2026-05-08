<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <div id="preloader">
        <div class="preloader-inner">Loading</div>
    </div>
    <?php wp_body_open(); ?>

    <header class="site-header">
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="container">
                <?php if (has_custom_logo()): ?>
                    <div class="navbar-brand logo">
                        <?php the_custom_logo(); ?>
                    </div>
                <?php else: ?>
                    <a class="navbar-brand" href="<?php echo esc_url(home_url('/')); ?>">
                        <?php bloginfo('name'); ?>
                    </a>
                <?php endif; ?>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'container' => false,
                        'menu_class' => 'navbar-nav ms-auto',
                        'fallback_cb' => false,
                        'walker' => new Bootstrap_Nav_Walker(),
                    ));
                    ?>
                    <a target="_blank" class="btn  ms-1 header-icons">
                        <span class="d-none d-lg-inline"><a href="https://www.instagram.com/eltomamas/"><i
                                    class="fa-brands fa-instagram"></i></a></span>
                    </a>
                    <a target="_blank" class="btn  ms-1 header-icons">
                        <span class="d-none d-lg-inline"><a
                                href="https://www.facebook.com/profile.php?id=61558393265252"><i
                                    class="fa-brands fa-facebook"></i></a></span>
                    </a>
                    <a target="_blank" class="btn  ms-1 header-icons">
                        <span class="d-none d-lg-inline"><a href="https://www.tiktok.com/@eltomamas"><i
                                    class="fa-brands fa-tiktok"></i></a></span>
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <main class="site-content">