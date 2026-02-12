<?php
/**
 * EPIC Model College Theme Functions
 * Author: EPIC Model College
 * Version: 1.0
 */

/* --------------------------------------------------
   THEME SETUP
-------------------------------------------------- */
function epic_model_college_setup() {

    // Let WordPress handle the document title
    add_theme_support( 'title-tag' );

    // Featured images
    add_theme_support( 'post-thumbnails' );

    // Custom logo support
    add_theme_support( 'custom-logo', array(
        'height'      => 80,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // HTML5 support
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ) );

    // Navigation menus
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'epicmodelcollege' ),
        'footer'  => __( 'Footer Menu', 'epicmodelcollege' ),
    ) );
}
add_action( 'after_setup_theme', 'epic_model_college_setup' );


/* --------------------------------------------------
   ENQUEUE STYLES & SCRIPTS
-------------------------------------------------- */
function epic_model_college_assets() {

    // Google Fonts
    wp_enqueue_style(
        'epic-google-fonts',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Poppins:wght@300;400;500;600&display=swap',
        array(),
        null
    );

    // Main stylesheet
    wp_enqueue_style(
        'epic-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get('Version')
    );

    // Custom JS
    wp_enqueue_script(
        'epic-main-js',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        wp_get_theme()->get('Version'),
        true
    );
}
add_action( 'wp_enqueue_scripts', 'epic_model_college_assets' );


/* --------------------------------------------------
   WIDGET AREAS
-------------------------------------------------- */
function epic_model_college_widgets() {

    register_sidebar( array(
        'name'          => __( 'Footer Column 1', 'epicmodelcollege' ),
        'id'            => 'footer-1',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Footer Column 2', 'epicmodelcollege' ),
        'id'            => 'footer-2',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Footer Column 3', 'epicmodelcollege' ),
        'id'            => 'footer-3',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ) );
}
add_action( 'widgets_init', 'epic_model_college_widgets' );


/* --------------------------------------------------
   SECURITY & PERFORMANCE
-------------------------------------------------- */

// Remove WordPress version
remove_action( 'wp_head', 'wp_generator' );

// Disable emoji scripts
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

// Limit post revisions
if ( ! defined( 'WP_POST_REVISIONS' ) ) {
    define( 'WP_POST_REVISIONS', 5 );
}


/* --------------------------------------------------
   EXCERPT LENGTH
-------------------------------------------------- */
function epic_custom_excerpt_length( $length ) {
    return 18;
}
add_filter( 'excerpt_length', 'epic_custom_excerpt_length' );


/* --------------------------------------------------
   CUSTOM POST TYPE: EVENTS
-------------------------------------------------- */
function epic_register_events_cpt() {

    $labels = array(
        'name'               => 'Events',
        'singular_name'      => 'Event',
        'add_new_item'       => 'Add New Event',
        'edit_item'          => 'Edit Event',
        'menu_name'          => 'Events'
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'menu_icon'          => 'dashicons-calendar',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'has_archive'        => true,
        'rewrite'            => array( 'slug' => 'events' ),
    );

    register_post_type( 'events', $args );
}
add_action( 'init', 'epic_register_events_cpt' );


/* --------------------------------------------------
   CUSTOM IMAGE SIZES
-------------------------------------------------- */
add_image_size( 'epic-card', 400, 260, true );
add_image_size( 'epic-hero', 1920, 900, true );


/* --------------------------------------------------
   LOGIN PAGE BRANDING
-------------------------------------------------- */
function epic_login_logo() { ?>
    <style>
        #login h1 a {
            background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/logo.png');
            background-size: contain;
            width: 100%;
        }
    </style>
<?php }
add_action( 'login_enqueue_scripts', 'epic_login_logo' );
