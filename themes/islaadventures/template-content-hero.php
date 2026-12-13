<?php
/*
Template Name: Content with Hero Image
*/
?>
<?php get_header(); ?>
<main>
    <!--Herobild-->
    <section
        class="hero"
        style="
          background-image:
            linear-gradient(
              90deg,
              rgba(20, 45, 43, 0.55),
              rgba(20, 45, 43, 0.05)
            ),
            url('<?php header_image(); ?>'); 
        ">
        <div class="hero-content">
            <span class="hero-label">DISCOVER FUERTEVENTURA</span>
        </div>
    </section>
    <!--Huvudinnehåll-->
    <div class="page-content">
        <?php
        if (have_posts()) {
            while (have_posts()) {
                the_post();

        ?>
                <h2><?php the_title(); ?></h2>

                <?php the_content(); ?>
        <?php
            }
        }
        ?>
    </div>
</main>

<?php get_footer(); ?>