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
          <p><strong>Phone: </strong><?php echo get_post_meta(get_the_ID(), "staff_2_phone", true); ?></p>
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
          Have a question or want to know more about Isla Adventures? Send
          us a message and we'll get back to you as soon as possible. Since
          this is a website for a fictional company no real information is
          gathered.
        </p>
      </div>

      <div class="contact-card">
        <h2>Contact us</h2>

        <form class="contact-form" action="#" method="post">
          <div class="form-row">
            <div class="form-group">
              <label for="firstname">First name *</label>
              <input
                type="text"
                id="firstname"
                name="firstname"
                placeholder="Your first name"
                required />
            </div>

            <div class="form-group">
              <label for="lastname">Last name *</label>
              <input
                type="text"
                id="lastname"
                name="lastname"
                placeholder="Your last name"
                required />
            </div>
          </div>

          <div class="form-group">
            <label for="email">Email address *</label>
            <input
              type="email"
              id="email"
              name="email"
              placeholder="your@email.com"
              required />
          </div>

          <div class="form-group">
            <label for="subject">Subject *</label>
            <input
              type="text"
              id="subject"
              name="subject"
              placeholder="What is your message about?"
              required />
          </div>

          <div class="form-group">
            <label for="message">Your message *</label>
            <textarea
              id="message"
              name="message"
              rows="6"
              placeholder="Write your message here..."
              required></textarea>
          </div>

          <button type="submit" class="page-button">
            Send message
            <i class="fa-solid fa-arrow-right"></i>
          </button>

          <p class="form-note">* Required fields</p>
        </form>
      </div>
    </section>

    <a href="products.html" class="page-button">
      See the experiences we offer <i class="fa-solid fa-arrow-right"></i>
    </a>
  </div>
</main>
<?php get_footer(); ?>