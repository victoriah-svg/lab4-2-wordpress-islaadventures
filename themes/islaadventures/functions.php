<?php
//Aktivera menyer vid init 
add_action("init", "register_my_menus");



//function för att aktivera menyer
function register_my_menus()
{
    register_nav_menus(
        array(
            "main-menu" => __("Main menu")
        )
        /* i arrayen - anger vilka menyer som ska va tillgängliga från wordpress gränssnittet. 
            Arrayen innehåller namn som används i koden och sen namn i wordpress admin */

    );
}

//Aktivera dynamisk header bild
add_theme_support("custom-header", [
    "width" => 2400,
    "height" => 1200,
    "flex-width" => true,
    "flex-height" => true
]);

//aktivera utvald bild
add_theme_support("post-thumbnails");
//lägger till egen bild-storlek
add_image_size("square-news--medium", 220, 220, array('center', 'center', true));


/* Aktivera widget area */
add_action('widgets_init', 'islaadventures_widget_init'); //anropar funktion under

function islaadventures_widget_init()
{
    register_sidebar(array(
        'name' => 'Puff på startsidan', //namn som syns i admin,
        'id'                => 'start-puff', //slug
        'before_widget'     => '<div>', //element före innehåll
        'after_widget'      => '</div>',
        'before_title'      => '<h2>', //element före titel
        'after_title'       => '</h2>'
    ));
}

?>
