<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="<?php bloginfo('description'); ?>" />
    <?php wp_head(); ?>
</head>

<body <?php body_class('old-crt-monitor'); ?>>
    <div class="retro-container scanline-effect">
        <header>
            <div class="header-top">
                <h1><span aria-hidden="true">&gt;_ </span>Edwin Gallego | Ing. Mecatrónico</h1>
                <button class="menu-toggle" id="menu-toggle" aria-label="Abrir menú" aria-expanded="false">
                    <span class="hamburger"></span>
                </button>
            </div>
            <nav id="main-nav" role="navigation" aria-label="Menú principal">
                <?php
                // AQUI ESTÁ LA MAGIA DEL MENÚ
                wp_nav_menu(array(
                    'theme_location' => 'primary',    // Llama al menú que registramos en functions.php
                    'menu_class' => 'nav-links',  // Le aplica tu clase CSS exacta para que se vea igual
                    'container' => false,        // Evita que WP añada divs extra innecesarios
                    'fallback_cb' => false         // Evita que muestre un menú raro si no has asignado ninguno
                ));
                ?>
            </nav>
        </header>