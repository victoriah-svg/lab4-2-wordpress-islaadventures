<?php
/*
Template Name: Content with News Sidebar
*/
?>
<?php get_header(); ?>

<main>

    <!--Huvudinnehåll-->
    <div class="page-content page-content-sidebar">
        <section class="main-content">
            <?php
            if (have_posts()) {
                while (have_posts()) {
                    the_post();

            ?>
                    <h1><?php the_title(); ?></h1>
                    <?php the_content(); ?>
            <?php
                }
            }
            ?>
        </section>

        <aside class="news-sidebar">

            <h2>Latest news</h2>
            <?php query_posts('category_name=news&posts_per_page=5');
            if (have_posts()) {
                while (have_posts()) {
                    the_post();
                    //finns det bild? 
                    if (has_post_thumbnail()) {


            ?>

                        <article class="content-card">
                            <!--Skriv ut titel-->
                            <h2><?php the_title(); ?></h2>
                            <div class="image-wrapper">
                                <?php
                                //om thumbnail finns för post - skriv ut i mediumstorlek
                                if (has_post_thumbnail()) {
                                    //skriver ut egen storlek som lagts till i functions.php och lägger till klass på bilderna
                                    the_post_thumbnail('square-news--medium', array('class' => 'newsimg'));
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
            } ?>

        </aside>
    </div>



</main>

<?php get_footer(); ?>