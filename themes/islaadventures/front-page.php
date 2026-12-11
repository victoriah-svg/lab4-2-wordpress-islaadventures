<?php get_header(); //hämtar in header
?>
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

            <h1>
                Adventure.<br />
                Relax. Explore.
            </h1>

            <p>
                Discover unforgettable experiences on the island of Fuerteventura.
            </p>

            <a href="products.html" class="hero-button">
                Explore experiences <span>→</span>
            </a>
        </div>

        <div class="hero-bottom">
            <span>45° N · 14° W</span>
            <span>LIVE IT UP!</span>
        </div>
    </section>
    <!--Huvudinnehåll-->
    <div class="page-content">
        <div>
            <section id="welcomeSection">
                <?php
                //om det finns poster - loopa igenom och skriv ut titel och content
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
                <p class="tagline">Come as a guest, leave as a friend.</p>
            </section>
            <!--Widget-->
            <section id="start-widget" class="widget">
                <h2>Open house with live music</h2>
                <p>
                    On wednesday evening the 16 of december we're welcoming you to
                    visit our office and get to know us! If you live on the island or
                    if you are here on vacation you are more than welcome to join us
                    for an evening with drinks, snacks and live music. Tell a friend
                    to tell a friend and see you there!
                    <br>
                    The event starts at 8pm
                </p>
            </section>
        </div>
    </div>
    <!--Nyhetspuffar-->
    <div id="news-puff-wrapper">
        <section id="news-puffs">
            <h2>Latest News</h2>
            <?php
            // custom query som skriver ut de 3 senaste posterna i news
            query_posts("category_name=news&posts_per_page=3");

            //loopar igenom alla poster  i kategorin om finns
            if (have_posts()) {
                while (have_posts()) {
                    the_post();


            ?>

                    <article>
                        <h3><?php the_title(); ?></h3>
                        <div class="image-wrapper-newspuff">
                            <?php
                            //om thumbnail finns för post - skriv ut i mediumstorlek
                            if (has_post_thumbnail()) {
                                the_post_thumbnail("medium");
                            }
                            ?>
                        </div>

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
<?php get_footer(); //hämtar in footer
?>