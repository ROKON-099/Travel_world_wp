<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function travelbd_theme_setup() {
    // WordPress ড্যাশবোর্ডে Menus অপশন চালু করার জন্য
    add_theme_support( 'menus' );

    // Header এবং Footer মেনু লোকেশন রেজিস্টার করার জন্য
    register_nav_menus( array(
        'primary_menu' => __( 'Primary Menu (Navbar)', 'travelbd' ),
        'footer_menu'  => __( 'Footer Menu', 'travelbd' ),
    ) );
}
add_action( 'after_setup_theme', 'travelbd_theme_setup' );



// 1. Theme Setup
function my_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'custom-logo' );
}
add_action( 'after_setup_theme', 'my_theme_setup' );

// 2. Google Fonts (Fixed URL + handle)
function theme_enqueue_google_fonts() {
    wp_enqueue_style(
        'theme-google-fonts',
        'https://googleapis.com',
        array(),
        null
    );
}
add_action( 'wp_enqueue_scripts', 'theme_enqueue_google_fonts' );

// 3. Enqueue Styles & Scripts (Added missing function wrapper & fixed dependency handles)
function custom_theme_enqueue_assets() {

    // Bootstrap CSS
    wp_enqueue_style(
        'bootstrap-css',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css',
        array(),
        '5.3.8'
    );

    // Font Awesome 7.3.1 CSS (CDN)
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css',
        array(),
        '7.3.1'
    );

    // Theme style.css
    wp_enqueue_style(
        'theme-style',
        get_stylesheet_uri(),
        array( 'bootstrap-css' )
    );

    // Auto-load ALL CSS files inside /assets/css/ (including main.css and subfolders)
    $css_dir = get_template_directory() . '/assets/css';
    if ( is_dir( $css_dir ) ) {
        $css_iterator = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $css_dir ) );
        foreach ( $css_iterator as $file ) {
            if ( $file->isFile() && strtolower( $file->getExtension() ) === 'css' ) {
                $relative_path = str_replace( '\\', '/', substr( $file->getPathname(), strlen( get_template_directory() ) ) );
                $handle        = 'custom-css-' . sanitize_title( str_replace( '/', '-', $relative_path ) );

                wp_enqueue_style(
                    $handle,
                    get_template_directory_uri() . $relative_path,
                    array( 'bootstrap-css', 'font-awesome', 'theme-google-fonts' ),
                    filemtime( $file->getPathname() )
                );
            }
        }
    }

    // Bootstrap JS
    wp_enqueue_script(
        'bootstrap-js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js',
        array(),
        '5.3.8',
        true
    );

    // Auto-load ALL JS files inside /assets/js/
    $js_dir = get_template_directory() . '/assets/js';
    if ( is_dir( $js_dir ) ) {
        $js_iterator = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $js_dir ) );
        foreach ( $js_iterator as $file ) {
            if ( $file->isFile() && strtolower( $file->getExtension() ) === 'js' ) {
                $relative_path = str_replace( '\\', '/', substr( $file->getPathname(), strlen( get_template_directory() ) ) );
                $handle        = 'custom-js-' . sanitize_title( basename( $relative_path, '.js' ) );

                wp_enqueue_script(
                    $handle,
                    get_template_directory_uri() . $relative_path,
                    array( 'bootstrap-js' ),
                    filemtime( $file->getPathname() ),
                    true
                );
            }
        }
    }
}
add_action( 'wp_enqueue_scripts', 'custom_theme_enqueue_assets' );


    