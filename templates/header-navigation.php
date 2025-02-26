<div id="header-nav-box">
    <div class="header-top-section" style="display:none;">
        <p>Call/Text Carlo <a href="tel:+1-604-807-8177">+1.604.807.8177</a></p>
    </div>
    <div class="header-main-section">
        <div class="header-container-box">
            <!-- Header Logo-->
            <div class="header-logo">
                <?php the_custom_logo(); ?>
            </div>

            <!-- Nav Box-->
            <div class="main-nav-box">
                <div class="header-hamburger-menu"><span></span></div>
                <!-- Header - Menu -->
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'header',
                    'container' => 'nav', // use `nav` as an HTML element for the menu
                    'container_class' => 'header-menu-items is-desktop', // the Class for nav tag
                    'menu_class' => 'header-menu-list', // the `ul` class for the menu
                ) );
                ?>
            </div>
        </div>
    </div>
</div>

<!--header mobile popup-->
<div class="header-menu-popup">
    <div class="header-popup-container">
        <div class="close-icon-holder">
            <a href="javascript:void(0);" id="close-popup" class="close-icon-box is-popup-close"><i class="fa-solid fa-xmark"></i></a>
        </div>
        <div class="header-popup-content">
            <div class="header-mobile-box">
                <!-- Header - Mobile Menu -->
                <?php
                    wp_nav_menu( array(
                        'theme_location' => 'header',
                        'container' => 'nav', // use `nav` as an HTML element for the menu
                        'container_class' => 'header-menu-items', // the Class for nav tag
                        'menu_class' => 'header-menu-list', // the `ul` class for the menu
                    ) );
                ?>
            </div>
        </div>
    </div>
</div>