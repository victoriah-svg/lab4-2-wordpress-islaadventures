<?php get_header(); ?>
<main>
  <!--Huvudinnehåll-->
  <div class="page-content">
    <?php
    //om posts finns - loopa igenom och hämta
    if (have_posts()) {
      while (have_posts()) {
        the_post();
    ?>
        <section id="aboutSection">
          <!--Skriver ut titel-->
          <h1> <?php the_title(); ?> </h1>
          <div class="content-card sand about-card">
            <div class="about-text">
              <h2>Our Story</h2>
              <!--Skriver ut content-->
              <?php the_content(); ?>
            </div>
            <div class="image-wrapper2">
              <?php
              //om thumbnail finns för post - skriv ut i mediumstorlek
              if (has_post_thumbnail()) {
                //skriver ut i mediumstorlek
                the_post_thumbnail('medium');
              }
              ?>
            </div>
          </div>
        </section>
    <?php
      }
    }
    ?>
    <section id="staff-section">
      <h2>Our staff</h2>
      <div id="staff-div">
        <div class="staff-div">
          <!--Hämtar url som lagts till i custom field för staff_1_image för bild-->
          <img
            src="<?php echo esc_url(get_post_meta(get_the_ID(), "staff_1_image", true)); ?>"
            alt="Victoria in front of a rocks and the sea">
          <!--Skriver ut cusomtfield staff_1_name utifrån id för inlägget-->
          <h3><?php echo get_post_meta(get_the_ID(), "staff_1_name", true); ?></h3>
          <p>
            <strong>Email: </strong><a href="mailto:vihe2504@student.miun.se">
              <!--skriver ut custom field för email-->
              <?php echo get_post_meta(get_the_ID(), "staff_1_email", true); ?>
            </a>
          </p>
          <!--skriver ut custom field för phone-->
          <p><strong>Phone: </strong><?php echo get_post_meta(get_the_ID(), "staff_1_phone", true); ?></p>
        </div>
        <div class="staff-div">
          <!--Hämtar url som lagts till i custom field för staff_1_image för bild-->
          <img
            src="<?php echo esc_url(get_post_meta(get_the_ID(), "staff_2_image", true)); ?>"
            alt="Babacar in front of a rocky background">
          <!--Hämtar cusomtfield staff_2_name utifrån id för inlägget-->
          <h3><?php echo get_post_meta(get_the_ID(), "staff_2_name", true); ?></h3>
          <p>
            <strong>Email: </strong><a href="mailto:vihe2504@student.miun.se">
              <!--skriver ut custom field för email-->
              <?php echo get_post_meta(get_the_ID(), "staff_2_email", true); ?>
            </a>
          </p>
          <!--skriver ut custom field för phone-->
          <p><strong>Phone: </strong> <?php echo get_post_meta(get_the_ID(), "staff_2_phone", true); ?></p>
        </div>
      </div>
    </section>

    <!-- CONTACT SECTION -->
    <section id="contact-section">
      <div class="contact-intro">
        <span class="contact-label">GET IN TOUCH</span>
        <h2>We'd love to hear from you!</h2>
        <p>
          Have a question or want to know more about us? Send
          us a message and we'll get back to you as soon as possible.
        </p>
      </div>

      <div class="contact-card">
        <h2>Contact us</h2>

        <?php
        echo do_shortcode('[contact-form-7 id="8fc041f" title="Contact form 1"]');
        ?>
        <p class="privacy-notice">
          For more information, please read our
          <!--Länk till privacy policy-->
          <a href="<?php echo esc_url(get_permalink(get_page_by_path('privacy-policy'))); ?>">
            Privacy Policy
          </a>.
        </p>
      </div>
    </section>

    <!--Länk till products/experiences sidan-->
    <a href="<?php echo esc_url(get_category_link(get_cat_ID('Products'))); ?>" class="page-button">
      See the experiences we offer <i class="fa-solid fa-arrow-right"></i>
    </a>
  </div>
</main>
<?php get_footer(); ?>