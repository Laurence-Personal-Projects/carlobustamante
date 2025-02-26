<?php
// File: 404.php
get_header(); 
?>

<div class="main-body-content">

    <!--Main-->
    <main class="main-section">
        <div class="error-404 not-found">
            <div class="wrapper">
                <h1 class="page-title heading-title">Oops! Page Not Found</h1>
                <p class="heading-desc">It seems the page you are looking for doesn’t exist or has been moved. <br> Return home to get back on track.</p>

                <ul class="error-suggestions">
                    <li><a href="<?php echo home_url(); ?>" class="fourofour-button">Return to Home</a></li>
                </ul>
            </div>
        </div>
    </main>

    <div class="clearfix"></div>
</div>