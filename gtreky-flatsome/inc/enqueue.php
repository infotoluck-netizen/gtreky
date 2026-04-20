<?php
defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
    // Google Fonts
    wp_enqueue_style(
        'gtreky-fonts',
        'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Open+Sans:wght@400;500;600&display=swap',
        [],
        null
    );

    // Parent theme
    wp_enqueue_style( 'flatsome-style', get_template_directory_uri() . '/style.css' );

    // Child theme
    wp_enqueue_style(
        'gtreky-style',
        GTREKY_URI . '/style.css',
        [ 'flatsome-style' ],
        GTREKY_VERSION
    );

    // Font Awesome (icons)
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css',
        [],
        '6.5.0'
    );

    // Main JS
    wp_enqueue_script(
        'gtreky-main',
        GTREKY_URI . '/assets/js/gtreky-main.js',
        [ 'jquery' ],
        GTREKY_VERSION,
        true
    );

    wp_localize_script( 'gtreky-main', 'gtrekyData', [
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'gtreky_nonce' ),
        'homeUrl' => home_url(),
    ] );
}, 20 );
