<div id="about" class="middle-section">
    <div class="wrapper">
        <?php dynamic_sidebar('middle_counters') ?>
    </div>
    <div class="mid-main-box">
        <div class="mid-info-box-1">
            <?php dynamic_sidebar('middle_title') ?>
            <img src="<?php echo get_content_url(); ?>/images/home/carlos-profile-@2x.webp" class="middle-img" alt="Carlos Bustamante">
        </div>
        <div class="mid-info-box-2">
            <div class="mid-info-2-inner-content">
                <?php dynamic_sidebar('middle_content') ?>
            </div>
        </div>
    </div>
</div>

<div id="photos" class="social-section">
    <div class="wrapper">
        <div class="social-main-box">
            <a href="https://www.instagram.com/carlobustamante/" target="_blank" class="btn-default social-btn sb-it">Follow</a>
            <?php echo do_shortcode('[instagram-feed feed=2]') ?>
        </div>
    </div>
</div>

<div id="videos" class="social-section">
    <div class="wrapper">
        <div class="social-main-box">
            <a href="https://www.youtube.com/@carlo.bustamante" target="_blank" class="btn-default social-btn sb-yt">Subscribe</a>
            <?php echo do_shortcode('[youtube-feed feed=1]') ?>
        </div>
    </div>
</div>

<div id="reviews" class="social-section">
    <div class="wrapper">
        <div class="social-main-box">
            <div class="social-header-box">
                <a class="social-header-icon" href="https://www.google.com/maps/place/?q=place_id:ChIJKYzYeWnZhVQRP69GwdgT2vQ" target="_blank">
                    <div class="social-header-img">
                        <img src="<?php echo get_content_url(); ?>/images/home/carlobustamante-v2-@1x.webp" alt="Carlo Bustamante">
                        <div class="hover-social">
                            <i class="fa-brands fa-google"></i>
                        </div>
                    </div>
                    <span>Google Reviews</span>
                </a>
                <a href="https://search.google.com/local/writereview?placeid=ChIJKYzYeWnZhVQRP69GwdgT2vQ" target="_blank" class="btn-default social-btn google-btn" style="margin-bottom:0;">Write a review</a>
            </div>
            <?php echo do_shortcode('[trustindex no-registration=google]') ?>
        </div>
    </div>
</div>