<?php get_header(); ?>

<!-- HTML STRUCTURE FOR FRONT PAGE ONLY-->
<div class="main-body-content">

    <!--Main-->
    <main class="main-section">
        <!-- Front Page content/display -->
        <?php if (is_front_page()) :?>
            <!-- Include Section -->
            <?php include(get_template_url() . '/pages/home/banner-section.php') ?>
            <?php include(get_template_url() . '/pages/home/middle.php') ?>
        <?php else: ?>
            <?php include(get_template_directory() . '/archive-pages/archive-blog.php'); ?>
        <?php endif; ?>
    </main>
    
    <?php get_footer(); ?>
    <div class="clearfix"></div>
    
</div>