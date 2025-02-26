<footer class="footer-section">
    <div class="wrapper">
        <div class="ftr-main-box">
            <div class="ftr-box-1">
                <h4 class="animate__animated ftr-heading is_desktop" data-animation="animate__fadeInLeft">Get In Touch</h4>

                <a href="<?php echo home_url() ?>" class="animate__animated footer-logo" data-animation="animate__fadeInLeft" data-delay="0.4">
                    <img class="ftr-img-logo" src="<?php echo get_content_url(); ?>/images/home/footer-cb-logo-@2x.webp" alt="Carlos Bustamante">
                </a>
            </div>
            <div class="ftr-box-2">
                <h4 class="animate__animated ftr-heading is_laptop" data-animation="animate__fadeInRight">Get In Touch</h4>
                <div class="form-contact animate__animated" data-animation="animate__fadeInRight">
                    <?php echo do_shortcode('[wpforms id="35" title="false"]')?>
                </div>

                <div class="social-icon-list animate__animated" data-animation="animate__fadeInRight" data-delay="0.2">
                    <a href="https://www.instagram.com/carlobustamante/" target="_blank" aria-label="instagram">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="https://www.youtube.com/@carlo.bustamante" target="_blank" aria-label="youtube">
                        <i class="fa-brands fa-youtube"></i>
                    </a>
                    <a href="https://www.google.com/maps/place/?q=place_id:ChIJKYzYeWnZhVQRP69GwdgT2vQ" target="_blank" aria-label="google">
                        <i class="fa-brands fa-google"></i>
                    </a>
                </div>

                <ul class="contact-list animate__animated" data-animation="animate__fadeInRight" data-delay="0.2">
                    <li><a href="tel:6048078177"><i class="fa-solid fa-phone"></i>604.807.8177</a></li>
                    <li><a href="mailto:hello@carlobustamante.com"><i class="fa-solid fa-envelope"></i>hello@carlobustamante.com</a></li>
                    <li><a href="https://maps.app.goo.gl/CZApt31twxhxEKv3A"><i class="fa-solid fa-location-dot"></i></i>6 - 228 Schoolhouse St, Coquitlam, BC V3K 6V7, Canada</a></li>
                </ul>

                <div class="footer-address-logo animate__animated" data-animation="animate__fadeInRight" data-delay="0.2">
                    <a class="oakwyn-address" href="https://maps.app.goo.gl/CZApt31twxhxEKv3A" target="_blank">
                        <img class="oakwyn-logo" src="<?php echo get_content_url(); ?>/images/home/oakwyn-encore.webp" alt="Carlos Bustamante">
                        <span class="oakwyn-text">6 - 228 Schoolhouse St, Coquitlam, BC V3K 6V7, Canada</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!--End Footer-->
<?php wp_footer(); ?>
</body>

</html>