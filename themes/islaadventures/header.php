<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!--Hämtar titeln och skriver ut-->
    <title><?php echo wp_get_document_title(); ?></title>
    <!--Hämtar in sökvägarna till js, bilder samt css med metoden get_template_directory_uri-->
    <link rel="icon" type="image/png" href="<?php echo get_template_directory_uri() ?>/images/favicon.png">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri() ?>/CSS/styles.css" />
    <script
        src="https://kit.fontawesome.com/b5ebcdff90.js"
        crossorigin="anonymous"></script>
    <script src="<?php echo get_template_directory_uri() ?>/js/hamburger.js" defer></script>
    <?php wp_head(); ?>
</head>

<body>
    <header class="site-header">
        <!--Länk till home sidan-->
        <a href="<?php echo home_url(); ?>"><img
                src="<?= get_template_directory_uri(); ?>/images/logo.svg"
                class="logo"
                alt="Isla Adventures logotype" /></a>
        <button
            class="menu-toggle"
            aria-label="Open menu"
            aria-expanded="false"
            aria-controls="nav-menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <span class="menu-label">Menu</span>

        <nav id="mainnav" class="main-nav">
            <!-- Här skrivs main-menu ut (heter "Main menu" i admin), 
                 location placering för mainmenu från functions.php -->
            <?php wp_nav_menu(["theme_locations" => "main-menu"]); ?>
        </nav>
    </header>