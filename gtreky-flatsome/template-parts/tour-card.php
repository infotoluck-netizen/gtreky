<?php
/**
 * Template part: Tour Card
 * Dùng trong vòng lặp WP_Query với post_type = 'tour'
 */
$duration   = get_post_meta( get_the_ID(), 'tour_duration', true );
$location   = get_post_meta( get_the_ID(), 'tour_location', true );
$group_size = get_post_meta( get_the_ID(), 'tour_group_size', true );
$price      = get_post_meta( get_the_ID(), 'tour_price', true );
$difficulty = get_the_terms( get_the_ID(), 'tour_difficulty' );
$diff_label = ( $difficulty && ! is_wp_error( $difficulty ) ) ? $difficulty[0]->name : '';
$diff_slug  = ( $difficulty && ! is_wp_error( $difficulty ) ) ? $difficulty[0]->slug : '';
?>
<article class="tour-card animate-fadein" id="tour-<?php the_ID(); ?>">
    <div class="tour-card-image">
        <a href="<?php the_permalink(); ?>">
            <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'medium_large', [ 'alt' => get_the_title() ] ); ?>
            <?php else : ?>
                <img src="<?php echo esc_url( GTREKY_URI . '/assets/images/tour-placeholder.jpg' ); ?>"
                     alt="<?php the_title_attribute(); ?>">
            <?php endif; ?>
        </a>

        <?php if ( $diff_label ) : ?>
            <span class="tour-card-badge <?php echo esc_attr( $diff_slug ); ?>">
                <?php echo esc_html( $diff_label ); ?>
            </span>
        <?php endif; ?>

        <button class="tour-card-wishlist" aria-label="Yêu thích">
            <i class="far fa-heart"></i>
        </button>
    </div>

    <div class="tour-card-body">
        <div class="tour-card-meta">
            <?php if ( $duration ) : ?>
                <span class="tour-meta-item">
                    <i class="fas fa-clock"></i>
                    <?php echo esc_html( $duration ); ?>
                </span>
            <?php endif; ?>
            <?php if ( $location ) : ?>
                <span class="tour-meta-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <?php echo esc_html( $location ); ?>
                </span>
            <?php endif; ?>
            <?php if ( $group_size ) : ?>
                <span class="tour-meta-item">
                    <i class="fas fa-users"></i>
                    Max <?php echo esc_html( $group_size ); ?>
                </span>
            <?php endif; ?>
        </div>

        <h3 class="tour-card-title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>

        <div class="tour-card-desc">
            <?php echo wp_trim_words( get_the_excerpt(), 18, '...' ); ?>
        </div>

        <div class="tour-card-footer">
            <div class="tour-card-price">
                <span class="tour-price-label">Từ</span>
                <?php if ( $price ) : ?>
                    <span class="tour-price-amount">
                        <span class="currency"></span>
                        <?php echo number_format( (int) $price ); ?>đ
                    </span>
                <?php else : ?>
                    <span class="tour-price-amount">Liên hệ</span>
                <?php endif; ?>
            </div>
            <a href="<?php the_permalink(); ?>" class="btn btn-primary btn-sm">
                Xem chi tiết <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</article>
