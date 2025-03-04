<div class="about-section">
    <div class="wrappper">
        <div class="banner-mainbox">
            <!--Banner Image-->
            <div class="banner-video">
                <video class="cb-video is-desktop" autoplay loop muted playsinline poster="<?php echo get_content_url(); ?>/images/home/thumbnail-vid-cb.webp">
                    <source src="<?php echo get_content_url(); ?>/videos/banner-cb-loop-2.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>

                <video class="cb-video is-mobile" autoplay loop muted playsinline poster="<?php echo get_content_url(); ?>/images/home/thumbnail-vid-cb.webp">
                    <source src="<?php echo get_content_url(); ?>/videos/banner-cb-loop-mobile.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>

                <!--Banner Content-->
                <div class="banner-content">
                    <div class="bnr-inner-content animate__animated" data-animation="animate__fadeInLeft">
                    <!--Banner Info-->
                    <?php dynamic_sidebar( 'banner' ); ?>                 
                    </div>
                </div>

                <!-- Rotating Banner Icon -->
                <div class="banner-tagline animate__animated" data-animation="animate__fadeInUp">
                    <img src="<?php echo get_content_url(); ?>/images/home/bc-logo-slogan-@2x.webp" class="bnr-tagline-text" alt="Tailored Real Estate Solutions">
                    <img src="<?php echo get_content_url(); ?>/images/home/bc-logo-icon-@2x.webp" class="bnr-tagline-icon" alt="bc icon">
                </div>
            </div>
        </div>
    </div>
</div>