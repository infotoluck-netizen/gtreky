<?php
/**
 * Gtreky Flatsome Child Theme - Functions
 */

defined( 'ABSPATH' ) || exit;

define( 'GTREKY_VERSION', '1.0.0' );
define( 'GTREKY_DIR', get_stylesheet_directory() );
define( 'GTREKY_URI', get_stylesheet_directory_uri() );

/* ── Include modules ── */
require_once GTREKY_DIR . '/inc/enqueue.php';
require_once GTREKY_DIR . '/inc/custom-post-types.php';
require_once GTREKY_DIR . '/inc/widgets.php';

if ( class_exists( 'WooCommerce' ) ) {
    require_once GTREKY_DIR . '/inc/woocommerce.php';
}

/* ── Theme setup ── */
add_action( 'after_setup_theme', function () {
    load_child_theme_textdomain( 'gtreky', GTREKY_DIR . '/languages' );

    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    register_nav_menus( [
        'primary'  => __( 'Menu chính', 'gtreky' ),
        'footer'   => __( 'Menu footer', 'gtreky' ),
        'mobile'   => __( 'Menu mobile', 'gtreky' ),
    ] );
} );

/* ── Widget areas ── */
add_action( 'widgets_init', function () {
    $defaults = [
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ];

    register_sidebar( array_merge( $defaults, [
        'name' => __( 'Sidebar Tour', 'gtreky' ),
        'id'   => 'tour-sidebar',
    ] ) );

    for ( $i = 1; $i <= 4; $i++ ) {
        register_sidebar( array_merge( $defaults, [
            'name' => sprintf( __( 'Footer cột %d', 'gtreky' ), $i ),
            'id'   => "footer-col-$i",
        ] ) );
    }
} );

/* ── Flatsome: allow UX builder on custom pages ── */
add_filter( 'flatsome_uxb_post_types', function ( $types ) {
    $types[] = 'tour';
    return $types;
} );

/* ── Excerpt length ── */
add_filter( 'excerpt_length', fn() => 20 );
add_filter( 'excerpt_more', fn() => '...' );

/* ── Custom body classes ── */
add_filter( 'body_class', function ( $classes ) {
    if ( is_singular( 'tour' ) ) {
        $classes[] = 'single-tour-page';
    }
    return $classes;
} );
