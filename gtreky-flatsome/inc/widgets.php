<?php
defined( 'ABSPATH' ) || exit;

/* ── Recent Tours Widget ── */
class Gtreky_Recent_Tours_Widget extends WP_Widget {

    public function __construct() {
        parent::__construct( 'gtreky_recent_tours', __( 'Gtreky: Tour Mới Nhất', 'gtreky' ), [
            'description' => __( 'Hiển thị danh sách tour mới nhất', 'gtreky' ),
        ] );
    }

    public function widget( $args, $instance ) {
        echo $args['before_widget'];
        $title = apply_filters( 'widget_title', $instance['title'] ?? '' );
        if ( $title ) echo $args['before_title'] . esc_html( $title ) . $args['after_title'];

        $tours = new WP_Query( [
            'post_type'      => 'tour',
            'posts_per_page' => (int) ( $instance['count'] ?? 5 ),
            'post_status'    => 'publish',
        ] );

        if ( $tours->have_posts() ) {
            echo '<ul class="gtreky-recent-tours-list">';
            while ( $tours->have_posts() ) {
                $tours->the_post();
                $price = get_post_meta( get_the_ID(), 'tour_price', true );
                printf(
                    '<li><a href="%s"><span class="tour-title">%s</span>%s</a></li>',
                    esc_url( get_permalink() ),
                    esc_html( get_the_title() ),
                    $price ? '<span class="tour-price">' . number_format( (int) $price ) . 'đ</span>' : ''
                );
            }
            echo '</ul>';
            wp_reset_postdata();
        }

        echo $args['after_widget'];
    }

    public function form( $instance ) {
        $title = $instance['title'] ?? 'Tour Mới Nhất';
        $count = $instance['count'] ?? 5;
        printf(
            '<p><label>Tiêu đề:<input class="widefat" name="%s" value="%s"></label></p>
             <p><label>Số lượng:<input type="number" class="widefat" name="%s" value="%d" min="1" max="10"></label></p>',
            esc_attr( $this->get_field_name('title') ), esc_attr( $title ),
            esc_attr( $this->get_field_name('count') ), (int) $count
        );
    }

    public function update( $new, $old ) {
        return [
            'title' => sanitize_text_field( $new['title'] ),
            'count' => (int) $new['count'],
        ];
    }
}

add_action( 'widgets_init', fn() => register_widget( 'Gtreky_Recent_Tours_Widget' ) );
