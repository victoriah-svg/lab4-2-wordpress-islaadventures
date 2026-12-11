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
