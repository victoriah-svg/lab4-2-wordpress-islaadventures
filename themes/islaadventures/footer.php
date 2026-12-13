<footer>
    <div class="footer-container">
        <div>
            <!--Länkar till hem-->
            <a class="site-brand" href="<?php echo home_url(); ?>"> Isla Adventures </a>
        </div>

        <div class="footer-widget">
            <p class="footer-bold">Find us at</p>

            <p>
                36510 Calle de la mar<br />
                <br />
                Fuerteventura
                <a href="mailto:isla@adventures.com"> isla@adventures.com </a>
            </p>
            <!--Länk till Privacy Policy-->
            <a href="<?php echo esc_url(get_permalink(get_page_by_path('privacy-policy'))); ?>" class="privacy-policy-link">
                Privacy Policy
            </a>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>

</html>