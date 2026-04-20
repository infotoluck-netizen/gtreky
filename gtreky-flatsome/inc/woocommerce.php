<?php
defined( 'ABSPATH' ) || exit;

/* ── Flatsome WooCommerce overrides ── */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

add_action( 'woocommerce_before_main_content', function () {
    echo '<div class="gtreky-woo-wrapper"><div class="container">';
} );
add_action( 'woocommerce_after_main_content', function () {
    echo '</div></div>';
} );

/* ── Custom product card for tours ── */
add_filter( 'woocommerce_product_add_to_cart_text', function ( $text, $product ) {
    return __( 'Đặt ngay', 'gtreky' );
}, 10, 2 );

add_filter( 'woocommerce_product_single_add_to_cart_text', fn() => __( 'Đặt tour ngay', 'gtreky' ) );

/* ── Checkout: thêm trường ngày đi tour ── */
add_filter( 'woocommerce_checkout_fields', function ( $fields ) {
    $fields['order']['tour_date'] = [
        'type'        => 'date',
        'label'       => __( 'Ngày khởi hành mong muốn', 'gtreky' ),
        'placeholder' => 'dd/mm/yyyy',
        'required'    => false,
        'class'       => [ 'form-row-wide' ],
        'priority'    => 5,
    ];
    $fields['order']['tour_note'] = [
        'type'        => 'textarea',
        'label'       => __( 'Yêu cầu đặc biệt', 'gtreky' ),
        'placeholder' => __( 'Ghi chú về chế độ ăn, dị ứng, yêu cầu đặc biệt...', 'gtreky' ),
        'required'    => false,
        'class'       => [ 'form-row-wide' ],
        'priority'    => 6,
    ];
    return $fields;
} );

add_action( 'woocommerce_checkout_update_order_meta', function ( $order_id ) {
    if ( ! empty( $_POST['tour_date'] ) ) {
        update_post_meta( $order_id, 'Ngày khởi hành', sanitize_text_field( $_POST['tour_date'] ) );
    }
    if ( ! empty( $_POST['tour_note'] ) ) {
        update_post_meta( $order_id, 'Yêu cầu đặc biệt', sanitize_textarea_field( $_POST['tour_note'] ) );
    }
} );

/* ── Show tour meta in order emails ── */
add_filter( 'woocommerce_email_order_meta_fields', function ( $fields, $sent_to_admin, $order ) {
    $fields['tour_date'] = [
        'label' => __( 'Ngày khởi hành', 'gtreky' ),
        'value' => get_post_meta( $order->get_id(), 'Ngày khởi hành', true ),
    ];
    return $fields;
}, 10, 3 );

/* ── AJAX tour search handler ── */
add_action( 'wp_ajax_gtreky_search_tours', 'gtreky_ajax_search_tours' );
add_action( 'wp_ajax_nopriv_gtreky_search_tours', 'gtreky_ajax_search_tours' );

function gtreky_ajax_search_tours() {
    check_ajax_referer( 'gtreky_nonce', 'nonce' );

    $destination = sanitize_text_field( $_POST['destination'] ?? '' );
    $duration    = sanitize_text_field( $_POST['duration'] ?? '' );
    $difficulty  = sanitize_text_field( $_POST['difficulty'] ?? '' );

    $args = [
        'post_type'      => 'tour',
        'posts_per_page' => 9,
        'post_status'    => 'publish',
        'tax_query'      => [],
    ];

    if ( $destination ) {
        $args['tax_query'][] = [
            'taxonomy' => 'tour_destination',
            'field'    => 'slug',
            'terms'    => $destination,
        ];
    }

    if ( $difficulty ) {
        $args['tax_query'][] = [
            'taxonomy' => 'tour_difficulty',
            'field'    => 'slug',
            'terms'    => $difficulty,
        ];
    }

    if ( $duration ) {
        $args['meta_query'] = [
            [ 'key' => 'tour_duration', 'value' => $duration, 'compare' => 'LIKE' ],
        ];
    }

    $query = new WP_Query( $args );

    ob_start();
    if ( $query->have_posts() ) {
        echo '<div class="gtreky-tours-grid">';
        while ( $query->have_posts() ) {
            $query->the_post();
            get_template_part( 'template-parts/tour-card' );
        }
        echo '</div>';
        wp_reset_postdata();
    } else {
        echo '<p class="no-tours">' . esc_html__( 'Không tìm thấy tour phù hợp. Vui lòng thử lại.', 'gtreky' ) . '</p>';
    }

    $html = ob_get_clean();
    wp_send_json_success( $html );
}
