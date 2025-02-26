<?php
function theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    // Allow custom logo support
    add_theme_support('custom-logo', array(
        'height'      => 100, // height
        'width'       => 400, // width
        'flex-height' => true, // Allow flexible height
        'flex-width'  => true, // Allow flexible width
    ));
}

/**
 * Enqueues CSS styles for the theme, including the main stylesheet.
 * For Proper structure, compatibility and maintaintability
 */
function enqueue_styles() {
    wp_enqueue_style('style', get_stylesheet_uri(), array(), '1.0.0');
}

/**
 * Enqueue CSS font awesome styles
 */
function theme_enqueue_styles() {
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css', array(), null);
}

/**
 * Enqueues JavaScript files needed for the theme with proper dependencies and optimized loading.
 * For Proper structure, compatibility and maintaintability
*/
function enqueue_scripts() {
    wp_enqueue_script('jquery');

    $minified_script_path = get_template_directory() . '/js/index.min.js';
    $minified_script_url = get_template_directory_uri() . '/js/index.min.js';

    // Enqueue only if the script isn't already enqueued
    if (file_exists($minified_script_path)) {
        wp_enqueue_script('index-min', $minified_script_url, array('jquery'), null, true);

        // Localize for index.min.js
        wp_localize_script('index-min', 'wp_vars', array(
            'ajax_url' => admin_url('admin-ajax.php')
        ));

    } else {
        // Enqueue individual scripts only if not already enqueued
        if (!wp_script_is('modules', 'enqueued')) {
            wp_enqueue_script('modules', get_template_directory_uri() . '/js/modules.js', array('jquery'), null, true);
        }

        // Localize the script to pass the AJAX URL to JavaScript
        wp_localize_script('modules', 'wp_vars', array(
            'ajax_url' => admin_url('admin-ajax.php')
        ));

    }
}


// shortcut function code for - get the current template uri directory
function get_content_url() {
    return get_template_directory_uri();
}

// shortcut function code for - get the current template url file
function get_template_url() {
    return get_template_directory();
}

// register menu
function register_menus() {
    register_nav_menus( array(
        'header' => __( 'Header Menu' ),
        'header_mobile' => __( 'Header Mobile Menu' ),
        'footer'  => __( 'Footer Menu' ),
    ) );
}

// Themes Widgets -> Appearance > Widgets
function theme_widgets_init() {
    register_sidebar( array(
        'name'          => 'Banner Content',
        'id'            => 'banner',
        'before_widget' => '<p id="%1$s" class="widget %2$s">',
        'after_widget'  => '</p>',
        'before_title'  => '<h4 class="widget-title typewriter-container">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => 'Middle - Title',
        'id'            => 'middle_title',
        'before_widget' => '<p id="%1$s" class="widget %2$s">',
        'after_widget'  => '</p>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => 'Middle - Content',
        'id'            => 'middle_content',
        'before_widget' => '<p id="%1$s" class="widget %2$s">',
        'after_widget'  => '</p>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => 'Middle - Counters',
        'id'            => 'middle_counters',
        'before_widget' => '<p id="%1$s" class="widget %2$s">',
        'after_widget'  => '</p>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );
}

// Action Hooks - For each functions created
add_action('after_setup_theme', 'theme_setup');
add_action('wp_enqueue_scripts', 'enqueue_styles');
add_action('wp_enqueue_scripts', 'theme_enqueue_styles');
add_action('wp_enqueue_scripts', 'enqueue_scripts');
add_action( 'after_setup_theme', 'register_menus' );
add_action( 'widgets_init', 'theme_widgets_init' );
