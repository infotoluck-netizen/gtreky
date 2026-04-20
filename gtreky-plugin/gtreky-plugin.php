<?php
/**
 * Plugin Name: Gtreky Core
 * Plugin URI: https://gtreky.com
 * Description: Plugin chức năng cốt lõi cho website Gtreky - Shortcodes, REST API, và tiện ích trekking.
 * Version: 1.0.0
 * Author: Gtreky Team
 * Text Domain: gtreky
 */

defined( 'ABSPATH' ) || exit;

define( 'GTREKY_PLUGIN_VERSION', '1.0.0' );
define( 'GTREKY_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'GTREKY_PLUGIN_URI', plugin_dir_url( __FILE__ ) );

require_once GTREKY_PLUGIN_DIR . 'includes/shortcodes.php';
require_once GTREKY_PLUGIN_DIR . 'includes/rest-api.php';

/* ── Newsletter handler ── */
add_action( 'admin_post_gtreky_newsletter', 'gtreky_handle_newsletter' );
add_action( 'admin_post_nopriv_gtreky_newsletter', 'gtreky_handle_newsletter' );

function gtreky_handle_newsletter() {
    if ( ! wp_verify_nonce( $_POST['_wpnonce'] ?? '', 'gtreky_newsletter' ) ) {
        wp_die( 'Yêu cầu không hợp lệ.' );
    }
    $email = sanitize_email( $_POST['email'] ?? '' );
    if ( ! is_email( $email ) ) {
        wp_safe_redirect( add_query_arg( 'newsletter', 'error', wp_get_referer() ) );
        exit;
    }
    // Lưu email vào option list (đơn giản, có thể dùng MailChimp API sau)
    $subscribers = get_option( 'gtreky_newsletter_subscribers', [] );
    if ( ! in_array( $email, $subscribers, true ) ) {
        $subscribers[] = $email;
        update_option( 'gtreky_newsletter_subscribers', $subscribers );
    }
    wp_safe_redirect( add_query_arg( 'newsletter', 'success', wp_get_referer() ) );
    exit;
}

/* ── Contact form handler ── */
add_action( 'admin_post_gtreky_contact', 'gtreky_handle_contact' );
add_action( 'admin_post_nopriv_gtreky_contact', 'gtreky_handle_contact' );

function gtreky_handle_contact() {
    if ( ! wp_verify_nonce( $_POST['_wpnonce'] ?? '', 'gtreky_contact' ) ) {
        wp_die( 'Yêu cầu không hợp lệ.' );
    }

    $name    = sanitize_text_field( $_POST['name'] ?? '' );
    $email   = sanitize_email( $_POST['email'] ?? '' );
    $phone   = sanitize_text_field( $_POST['phone'] ?? '' );
    $tour    = sanitize_text_field( $_POST['tour_interest'] ?? '' );
    $message = sanitize_textarea_field( $_POST['message'] ?? '' );

    if ( ! $name || ! is_email( $email ) || ! $message ) {
        wp_safe_redirect( add_query_arg( 'contact', 'error', wp_get_referer() ) );
        exit;
    }

    $admin_email = get_option( 'admin_email' );
    $subject     = sprintf( '[Gtreky] Liên hệ từ %s - Tour: %s', $name, $tour ?: 'Chưa chọn' );
    $body        = "Họ tên: $name\nEmail: $email\nĐiện thoại: $phone\nTour quan tâm: $tour\n\nNội dung:\n$message";
    $headers     = [ 'Content-Type: text/plain; charset=UTF-8', "Reply-To: $email" ];

    wp_mail( $admin_email, $subject, $body, $headers );

    wp_safe_redirect( add_query_arg( 'contact', 'success', wp_get_referer() ) );
    exit;
}

/* ── Admin menu: xem subscribers ── */
add_action( 'admin_menu', function () {
    add_submenu_page(
        'tools.php',
        'Gtreky Newsletter',
        'Newsletter Subscribers',
        'manage_options',
        'gtreky-newsletter',
        function () {
            $subs = get_option( 'gtreky_newsletter_subscribers', [] );
            echo '<div class="wrap"><h1>Newsletter Subscribers (' . count( $subs ) . ')</h1>';
            echo '<textarea readonly style="width:100%;height:300px">' . esc_textarea( implode( "\n", $subs ) ) . '</textarea>';
            echo '<p><a href="' . esc_url( admin_url( 'tools.php?page=gtreky-newsletter&export=1' ) ) . '" class="button">Export CSV</a></p></div>';
        }
    );
} );
