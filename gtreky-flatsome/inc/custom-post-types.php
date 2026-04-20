<?php
defined( 'ABSPATH' ) || exit;

/* ── Register Tour CPT ── */
add_action( 'init', function () {
    register_post_type( 'tour', [
        'labels' => [
            'name'               => __( 'Tours', 'gtreky' ),
            'singular_name'      => __( 'Tour', 'gtreky' ),
            'add_new'            => __( 'Thêm tour mới', 'gtreky' ),
            'add_new_item'       => __( 'Thêm Tour Mới', 'gtreky' ),
            'edit_item'          => __( 'Chỉnh sửa Tour', 'gtreky' ),
            'new_item'           => __( 'Tour Mới', 'gtreky' ),
            'view_item'          => __( 'Xem Tour', 'gtreky' ),
            'search_items'       => __( 'Tìm kiếm Tour', 'gtreky' ),
            'not_found'          => __( 'Không tìm thấy tour', 'gtreky' ),
            'not_found_in_trash' => __( 'Không có tour trong thùng rác', 'gtreky' ),
            'menu_name'          => __( 'Tours', 'gtreky' ),
        ],
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => [ 'slug' => 'tours' ],
        'supports'           => [ 'title', 'editor', 'thumbnail', 'excerpt', 'comments', 'custom-fields' ],
        'menu_icon'          => 'dashicons-location-alt',
        'show_in_rest'       => true,
        'capability_type'    => 'post',
    ] );

    /* ── Taxonomies ── */
    register_taxonomy( 'tour_category', 'tour', [
        'labels'       => [
            'name'          => __( 'Loại tour', 'gtreky' ),
            'singular_name' => __( 'Loại tour', 'gtreky' ),
            'add_new_item'  => __( 'Thêm loại tour', 'gtreky' ),
        ],
        'hierarchical'  => true,
        'rewrite'       => [ 'slug' => 'loai-tour' ],
        'show_in_rest'  => true,
    ] );

    register_taxonomy( 'tour_destination', 'tour', [
        'labels'       => [
            'name'          => __( 'Điểm đến', 'gtreky' ),
            'singular_name' => __( 'Điểm đến', 'gtreky' ),
        ],
        'hierarchical'  => true,
        'rewrite'       => [ 'slug' => 'diem-den' ],
        'show_in_rest'  => true,
    ] );

    register_taxonomy( 'tour_difficulty', 'tour', [
        'labels'       => [
            'name'          => __( 'Độ khó', 'gtreky' ),
            'singular_name' => __( 'Độ khó', 'gtreky' ),
        ],
        'hierarchical'  => false,
        'rewrite'       => [ 'slug' => 'do-kho' ],
        'show_in_rest'  => true,
    ] );

    register_taxonomy( 'tour_season', 'tour', [
        'labels'       => [
            'name'          => __( 'Mùa', 'gtreky' ),
            'singular_name' => __( 'Mùa', 'gtreky' ),
        ],
        'hierarchical'  => false,
        'rewrite'       => [ 'slug' => 'mua' ],
        'show_in_rest'  => true,
    ] );
} );

/* ── Meta boxes ── */
add_action( 'add_meta_boxes', function () {
    add_meta_box(
        'gtreky_tour_details',
        __( 'Thông tin Tour', 'gtreky' ),
        'gtreky_tour_details_callback',
        'tour',
        'normal',
        'high'
    );
} );

function gtreky_tour_details_callback( $post ) {
    wp_nonce_field( 'gtreky_tour_meta', 'gtreky_tour_nonce' );
    $fields = [
        'tour_duration'    => [ 'label' => 'Số ngày', 'placeholder' => 'VD: 3 ngày 2 đêm' ],
        'tour_location'    => [ 'label' => 'Địa điểm', 'placeholder' => 'VD: Sapa, Lào Cai' ],
        'tour_start_point' => [ 'label' => 'Điểm xuất phát', 'placeholder' => 'VD: Hà Nội' ],
        'tour_group_size'  => [ 'label' => 'Số người tối đa', 'placeholder' => 'VD: 15' ],
        'tour_price'       => [ 'label' => 'Giá (VNĐ/người)', 'placeholder' => 'VD: 2500000' ],
        'tour_price_note'  => [ 'label' => 'Ghi chú giá', 'placeholder' => 'VD: Giá chưa bao gồm VAT' ],
    ];
    echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;padding:10px 0">';
    foreach ( $fields as $key => $config ) {
        $val = get_post_meta( $post->ID, $key, true );
        printf(
            '<div><label style="font-weight:600;display:block;margin-bottom:4px">%s</label>
             <input type="text" name="%s" value="%s" placeholder="%s" style="width:100%%"></div>',
            esc_html( $config['label'] ),
            esc_attr( $key ),
            esc_attr( $val ),
            esc_attr( $config['placeholder'] )
        );
    }
    echo '</div>';
}

add_action( 'save_post_tour', function ( $post_id ) {
    if ( ! isset( $_POST['gtreky_tour_nonce'] ) ) return;
    if ( ! wp_verify_nonce( $_POST['gtreky_tour_nonce'], 'gtreky_tour_meta' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $fields = [ 'tour_duration', 'tour_location', 'tour_start_point', 'tour_group_size', 'tour_price', 'tour_price_note' ];
    foreach ( $fields as $field ) {
        if ( isset( $_POST[ $field ] ) ) {
            update_post_meta( $post_id, $field, sanitize_text_field( $_POST[ $field ] ) );
        }
    }
} );
