<?php
/**
 * Template part: Testimonial Card
 * Expects $args['testimonial'] = [ 'text', 'name', 'location', 'tour', 'rating', 'avatar' ]
 */
$t = $args['testimonial'] ?? [];
$rating = (int) ( $t['rating'] ?? 5 );
?>
<div class="testimonial-card">
    <span class="testimonial-quote">&ldquo;</span>
    <div class="testimonial-stars">
        <?php for ( $i = 0; $i < $rating; $i++ ) : ?>
            <i class="fas fa-star"></i>
        <?php endfor; ?>
    </div>
    <p class="testimonial-text"><?php echo esc_html( $t['text'] ?? '' ); ?></p>
    <div class="testimonial-author">
        <?php if ( ! empty( $t['avatar'] ) ) : ?>
            <img class="testimonial-avatar"
                 src="<?php echo esc_url( $t['avatar'] ); ?>"
                 alt="<?php echo esc_attr( $t['name'] ?? '' ); ?>">
        <?php else : ?>
            <div class="testimonial-avatar-placeholder">
                <i class="fas fa-user"></i>
            </div>
        <?php endif; ?>
        <div>
            <div class="testimonial-author-name"><?php echo esc_html( $t['name'] ?? '' ); ?></div>
            <div class="testimonial-author-info">
                <?php echo esc_html( $t['location'] ?? '' ); ?>
                <?php if ( ! empty( $t['tour'] ) ) : ?>
                    · Tour: <?php echo esc_html( $t['tour'] ); ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
