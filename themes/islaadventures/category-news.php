 <?php get_header(); ?>
 <main>
     <!--Huvudinnehåll-->
     <div class="page-content">
         <section id="newsSection">
             <!--Skriver ut titel för kategorin News-->
             <h1><?php single_cat_title(); ?></h1>
             <?php
                //om posts finns - loopa igenom och hämta
                if (have_posts()) {
                    while (have_posts()) {
                        the_post();
                ?>
                     <article class="content-card">
                         <!--Skriv ut titel-->
                         <h2><?php the_title(); ?></h2>
                         <div class="image-wrapper">
                             <?php
                                //om thumbnail finns för post - skriv ut i mediumstorlek
                                if (has_post_thumbnail()) {
                                    //skriver ut egen storlek som lagts till i functions.php och lägger till klass på bilderna
                                    the_post_thumbnail('square-news--medium', array('class'=> 'newsimg'));
                                }
                                ?>
                         </div>
                         <!--Skriver ut en excerpt av posten samt länk-->
                         <?php the_excerpt(); ?>
                         <a href="<?php the_permalink(); ?>" class="read-more">Read more <i class="fa-solid fa-arrow-right"></i></a>

                     </article>
             <?php
                    }
                }

                ?>
         </section>
     </div>
 </main>
 <?php get_footer(); ?>