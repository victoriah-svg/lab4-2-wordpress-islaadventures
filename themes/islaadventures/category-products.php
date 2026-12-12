 <?php get_header(); ?>
 <main>
     <!--Huvudinnehåll-->
     <div class="page-content">
         <section id="experiences-section">
             <h1>Our Experiences</h1>
             <p>
                 <!--skriver ut description för kategorin products-->
                 <?php echo category_description() ?>

             </p>

             <div class="experience-list">

                 <?php
                    //om posts finns - loopa igenom och hämta
                    if (have_posts()) {
                        while (have_posts()) {
                            the_post();
                    ?>
                         <article class="experience-card">
                             <div class="experience-heading">
                                 <!--Titel för varje produkt/experience-->
                                 <h2><?php the_title(); ?></h2>
                                 <!--Hämtar cusomtfield price utifrån id för inlägget-->
                                 <span class="experience-price"> <?php echo get_post_meta(get_the_ID(), "price", true) ?></span>
                             </div>
                             <!--Content för varje post-->
                             <?php the_content(); ?>
                         </article>
                 <?php
                        }
                    }
                    ?>


                 <!--Länk som går till about-us-sida (hittar via sidans slug)-->
                 <a href="<?php echo get_permalink(get_page_by_path('about-us')); ?>" class="page-button">
                     Contact us for more information
                     <i class="fa-solid fa-arrow-right"></i>
                 </a>
             </div>
         </section>
     </div>
 </main>
 <?php get_footer(); ?>