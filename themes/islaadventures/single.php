<?php get_header(); ?>
<main>
    <!--Huvudinnehåll-->
    <div class="page-content">
        <?php
        if (have_posts()) {
            while (have_posts()) {
                the_post();

        ?>


                <article class="content-card">
                    <h1><?php the_title(); ?></h1>
                    <div class="image-wrapper">
                        <?php
                        //om thumbnail finns för post - skriv ut i mediumstorlek
                        if (has_post_thumbnail()) {
                            //skriver ut egen storlek som lagts till i functions.php och lägger till klass på bilderna
                            the_post_thumbnail('square-news--medium', array('class' => 'newsimg'));
                        }
                        ?>

                    </div>
                    <?php 
                    the_content(); 
                    //hämtar in länken till kategorin news 
                    $link = get_category_by_slug("news"); 
                    ?>
                    <!--Skickar med id för kategorilänken för att länka tillbaka till kategori news-->
                    <a href="<?php echo get_category_link($link->term_id); ?>" class="read-more">
                        <i class="fa-solid fa-arrow-left"></i> Back to all news
                    </a>

                </article>
        <?php
            }
        }
        ?>
    </div>
</main>
<?php get_footer(); ?>