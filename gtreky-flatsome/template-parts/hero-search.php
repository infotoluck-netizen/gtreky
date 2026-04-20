<?php
/**
 * Template part: Hero Search Bar
 */
$destinations = get_terms( [ 'taxonomy' => 'tour_destination', 'hide_empty' => true ] );
$difficulties = get_terms( [ 'taxonomy' => 'tour_difficulty', 'hide_empty' => false ] );
?>
<div class="gtreky-search-bar">
    <form id="gtreky-search-form" method="GET" action="<?php echo esc_url( get_post_type_archive_link( 'tour' ) ); ?>">

        <div class="search-field">
            <label for="tour-destination">Điểm đến</label>
            <select id="tour-destination" name="destination">
                <option value=""><?php esc_html_e( 'Tất cả điểm đến', 'gtreky' ); ?></option>
                <?php foreach ( (array) $destinations as $term ) : ?>
                    <option value="<?php echo esc_attr( $term->slug ); ?>">
                        <?php echo esc_html( $term->name ); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="search-field">
            <label for="tour-duration">Thời gian</label>
            <select id="tour-duration" name="duration">
                <option value="">Tất cả</option>
                <option value="1">1 ngày</option>
                <option value="2">2-3 ngày</option>
                <option value="4">4-7 ngày</option>
                <option value="8">8+ ngày</option>
            </select>
        </div>

        <div class="search-field">
            <label for="tour-difficulty">Độ khó</label>
            <select id="tour-difficulty" name="difficulty">
                <option value="">Tất cả</option>
                <?php foreach ( (array) $difficulties as $term ) : ?>
                    <option value="<?php echo esc_attr( $term->slug ); ?>">
                        <?php echo esc_html( $term->name ); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="search-field search-submit">
            <label>&nbsp;</label>
            <button type="submit" class="btn btn-secondary" style="width:100%">
                <i class="fas fa-search"></i> Tìm tour
            </button>
        </div>
    </form>
</div>
