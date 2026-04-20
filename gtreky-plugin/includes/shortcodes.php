<?php
defined( 'ABSPATH' ) || exit;

/* ── [gtreky_tours] ── */
add_shortcode( 'gtreky_tours', function ( $atts ) {
    $a = shortcode_atts( [
        'count'       => 6,
        'destination' => '',
        'difficulty'  => '',
        'category'    => '',
        'columns'     => 3,
        'featured'    => '',
    ], $atts, 'gtreky_tours' );

    $args = [
        'post_type'      => 'tour',
        'posts_per_page' => (int) $a['count'],
        'post_status'    => 'publish',
        'tax_query'      => [ 'relation' => 'AND' ],
    ];

    if ( $a['destination'] ) {
        $args['tax_query'][] = [ 'taxonomy' => 'tour_destination', 'field' => 'slug', 'terms' => explode( ',', $a['destination'] ) ];
    }
    if ( $a['difficulty'] ) {
        $args['tax_query'][] = [ 'taxonomy' => 'tour_difficulty', 'field' => 'slug', 'terms' => explode( ',', $a['difficulty'] ) ];
    }
    if ( $a['featured'] ) {
        $args['meta_query'] = [ [ 'key' => 'featured_tour', 'value' => '1' ] ];
    }

    $query = new WP_Query( $args );
    if ( ! $query->have_posts() ) return '<p>' . esc_html__( 'Không có tour nào.', 'gtreky' ) . '</p>';

    ob_start();
    $col_class = 'gtreky-tours-grid columns-' . (int) $a['columns'];
    echo '<div class="' . esc_attr( $col_class ) . '">';
    while ( $query->have_posts() ) {
        $query->the_post();
        get_template_part( 'template-parts/tour-card' );
    }
    echo '</div>';
    wp_reset_postdata();
    return ob_get_clean();
} );

/* ── [gtreky_search_form] ── */
add_shortcode( 'gtreky_search_form', function () {
    ob_start();
    get_template_part( 'template-parts/hero-search' );
    return ob_get_clean();
} );

/* ── [gtreky_stats] ── */
add_shortcode( 'gtreky_stats', function ( $atts ) {
    $a = shortcode_atts( [
        'tours'     => '120',
        'customers' => '5000',
        'years'     => '8',
        'rating'    => '98',
    ], $atts );

    ob_start();
    ?>
    <section class="gtreky-stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item"><div class="stat-number" data-target="<?php echo esc_attr( $a['customers'] ); ?>">0</div><div class="stat-label">Khách hàng <span class="stat-suffix">+</span></div></div>
                <div class="stat-item"><div class="stat-number" data-target="<?php echo esc_attr( $a['tours'] ); ?>">0</div><div class="stat-label">Tours <span class="stat-suffix">+</span></div></div>
                <div class="stat-item"><div class="stat-number" data-target="<?php echo esc_attr( $a['years'] ); ?>">0</div><div class="stat-label">Năm kinh nghiệm <span class="stat-suffix">+</span></div></div>
                <div class="stat-item"><div class="stat-number" data-target="<?php echo esc_attr( $a['rating'] ); ?>">0</div><div class="stat-label">Hài lòng <span class="stat-suffix">%</span></div></div>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
} );

/* ── [gtreky_cta] ── */
add_shortcode( 'gtreky_cta', function ( $atts, $content = '' ) {
    $a = shortcode_atts( [
        'title'     => 'Sẵn sàng khám phá?',
        'subtitle'  => 'Đặt tour ngay hôm nay và nhận ưu đãi đặc biệt!',
        'btn_text'  => 'Xem tất cả tour',
        'btn_url'   => '',
        'btn_text2' => '',
        'btn_url2'  => '',
    ], $atts );

    $archive_url = $a['btn_url'] ?: get_post_type_archive_link( 'tour' );
    ob_start();
    ?>
    <section class="gtreky-section" style="background:linear-gradient(135deg,#023E8A,#0077B6);color:white;text-align:center">
        <div class="container">
            <h2 class="section-title section-title-light"><?php echo esc_html( $a['title'] ); ?></h2>
            <p class="section-desc section-desc-light" style="margin-bottom:32px"><?php echo esc_html( $a['subtitle'] ); ?></p>
            <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap">
                <a href="<?php echo esc_url( $archive_url ); ?>" class="btn btn-secondary"><?php echo esc_html( $a['btn_text'] ); ?></a>
                <?php if ( $a['btn_text2'] && $a['btn_url2'] ) : ?>
                <a href="<?php echo esc_url( $a['btn_url2'] ); ?>" class="btn btn-outline"><?php echo esc_html( $a['btn_text2'] ); ?></a>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
} );
