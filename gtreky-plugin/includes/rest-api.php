<?php
defined( 'ABSPATH' ) || exit;

add_action( 'rest_api_init', function () {
    register_rest_route( 'gtreky/v1', '/tours', [
        'methods'             => WP_REST_Server::READABLE,
        'callback'            => 'gtreky_rest_get_tours',
        'permission_callback' => '__return_true',
        'args'                => [
            'destination' => [ 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field' ],
            'difficulty'  => [ 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field' ],
            'per_page'    => [ 'type' => 'integer', 'default' => 10, 'minimum' => 1, 'maximum' => 50 ],
            'page'        => [ 'type' => 'integer', 'default' => 1, 'minimum' => 1 ],
        ],
    ] );

    register_rest_route( 'gtreky/v1', '/tours/(?P<id>\d+)', [
        'methods'             => WP_REST_Server::READABLE,
        'callback'            => 'gtreky_rest_get_tour',
        'permission_callback' => '__return_true',
        'args'                => [
            'id' => [ 'validate_callback' => fn( $v ) => is_numeric( $v ) ],
        ],
    ] );
} );

function gtreky_rest_get_tours( WP_REST_Request $request ) {
    $args = [
        'post_type'      => 'tour',
        'posts_per_page' => $request->get_param( 'per_page' ),
        'paged'          => $request->get_param( 'page' ),
        'post_status'    => 'publish',
        'tax_query'      => [ 'relation' => 'AND' ],
    ];

    $destination = $request->get_param( 'destination' );
    $difficulty  = $request->get_param( 'difficulty' );

    if ( $destination ) {
        $args['tax_query'][] = [ 'taxonomy' => 'tour_destination', 'field' => 'slug', 'terms' => $destination ];
    }
    if ( $difficulty ) {
        $args['tax_query'][] = [ 'taxonomy' => 'tour_difficulty', 'field' => 'slug', 'terms' => $difficulty ];
    }

    $query = new WP_Query( $args );
    $tours = [];

    foreach ( $query->posts as $post ) {
        $tours[] = gtreky_format_tour( $post );
    }

    return rest_ensure_response( [
        'tours'       => $tours,
        'total'       => (int) $query->found_posts,
        'total_pages' => (int) $query->max_num_pages,
    ] );
}

function gtreky_rest_get_tour( WP_REST_Request $request ) {
    $post = get_post( (int) $request->get_param( 'id' ) );
    if ( ! $post || $post->post_type !== 'tour' || $post->post_status !== 'publish' ) {
        return new WP_Error( 'not_found', 'Tour không tồn tại', [ 'status' => 404 ] );
    }
    return rest_ensure_response( gtreky_format_tour( $post ) );
}

function gtreky_format_tour( WP_Post $post ) {
    $thumb = get_the_post_thumbnail_url( $post->ID, 'medium_large' );
    return [
        'id'          => $post->ID,
        'title'       => get_the_title( $post ),
        'excerpt'     => get_the_excerpt( $post ),
        'url'         => get_permalink( $post ),
        'thumbnail'   => $thumb ?: null,
        'duration'    => get_post_meta( $post->ID, 'tour_duration', true ),
        'location'    => get_post_meta( $post->ID, 'tour_location', true ),
        'group_size'  => get_post_meta( $post->ID, 'tour_group_size', true ),
        'price'       => (int) get_post_meta( $post->ID, 'tour_price', true ),
        'destination' => wp_get_post_terms( $post->ID, 'tour_destination', [ 'fields' => 'names' ] ),
        'difficulty'  => wp_get_post_terms( $post->ID, 'tour_difficulty', [ 'fields' => 'names' ] ),
    ];
}
