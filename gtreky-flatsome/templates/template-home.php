<?php
/**
 * Template Name: Trang chủ Gtreky
 */
get_header();
?>

<!-- ════════════════════════════════════════
     HERO SECTION
════════════════════════════════════════ -->
<section class="gtreky-hero">
    <div class="gtreky-hero-bg" style="background-image:url('<?php echo esc_url( get_template_directory_uri() . '/assets/images/hero-bg.jpg' ); ?>')"></div>
    <div class="gtreky-hero-content">
        <span class="gtreky-hero-badge">✦ Khám phá Việt Nam cùng Gtreky</span>
        <h1 class="gtreky-hero-title">
            Hành trình <span>trekking</span><br>đáng nhớ nhất cuộc đời
        </h1>
        <p class="gtreky-hero-subtitle">
            Khám phá vẻ đẹp hoang sơ của núi rừng Việt Nam cùng đội ngũ hướng dẫn viên chuyên nghiệp. An toàn, trải nghiệm thật, kỷ niệm mãi mãi.
        </p>
        <div class="gtreky-hero-actions">
            <a href="<?php echo esc_url( get_post_type_archive_link( 'tour' ) ); ?>" class="btn btn-secondary">
                <i class="fas fa-mountain"></i> Khám phá tour ngay
            </a>
            <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'cach-hoat-dong' ) ) ); ?>" class="btn btn-outline">
                <i class="fas fa-play-circle"></i> Cách hoạt động
            </a>
        </div>

        <!-- Search Bar -->
        <div style="margin-top:50px;max-width:800px;margin-left:auto;margin-right:auto">
            <?php get_template_part( 'template-parts/hero-search' ); ?>
        </div>
    </div>
    <div class="gtreky-hero-scroll">
        <i class="fas fa-chevron-down" style="display:block;font-size:20px"></i>
        <span>Cuộn xuống</span>
    </div>
</section>


<!-- ════════════════════════════════════════
     ĐIỂM ĐẾN NỔI BẬT
════════════════════════════════════════ -->
<section class="gtreky-section">
    <div class="container">
        <div class="section-header animate-fadein">
            <span class="section-label">Điểm đến</span>
            <h2 class="section-title">Khám phá Việt Nam từ Bắc vào Nam</h2>
            <p class="section-desc">Từ đỉnh núi Sapa hùng vĩ đến vịnh Hạ Long thơ mộng, Gtreky đưa bạn đến những nơi đẹp nhất Việt Nam.</p>
        </div>

        <div class="destinations-grid">
            <?php
            $destinations_data = [
                [ 'name' => 'Sapa & Tây Bắc', 'tours' => '18 tour', 'img' => 'sapa.jpg', 'large' => true ],
                [ 'name' => 'Hà Giang', 'tours' => '12 tour', 'img' => 'ha-giang.jpg' ],
                [ 'name' => 'Đà Lạt', 'tours' => '9 tour', 'img' => 'da-lat.jpg' ],
                [ 'name' => 'Phú Quốc', 'tours' => '7 tour', 'img' => 'phu-quoc.jpg' ],
                [ 'name' => 'Ninh Bình', 'tours' => '6 tour', 'img' => 'ninh-binh.jpg' ],
            ];
            foreach ( $destinations_data as $dest ) :
                $dest_term = get_term_by( 'name', $dest['name'], 'tour_destination' );
                $dest_url  = $dest_term ? get_term_link( $dest_term ) : get_post_type_archive_link( 'tour' );
            ?>
            <a href="<?php echo esc_url( $dest_url ); ?>"
               class="destination-card animate-fadein<?php echo ! empty( $dest['large'] ) ? ' large' : ''; ?>">
                <img src="<?php echo esc_url( GTREKY_URI . '/assets/images/destinations/' . $dest['img'] ); ?>"
                     alt="<?php echo esc_attr( $dest['name'] ); ?>">
                <div class="destination-overlay"></div>
                <div class="destination-info">
                    <div class="destination-name"><?php echo esc_html( $dest['name'] ); ?></div>
                    <div class="destination-tours"><?php echo esc_html( $dest['tours'] ); ?></div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<!-- ════════════════════════════════════════
     TOUR NỔI BẬT
════════════════════════════════════════ -->
<section class="gtreky-section gtreky-section-gray">
    <div class="container">
        <div class="section-header animate-fadein">
            <span class="section-label">Tour nổi bật</span>
            <h2 class="section-title">Những hành trình được yêu thích nhất</h2>
            <p class="section-desc">Được chọn lọc kỹ lưỡng từ hàng trăm tour, đây là những trải nghiệm được khách hàng đánh giá cao nhất.</p>
        </div>

        <div class="gtreky-tours-grid" id="tour-results">
            <?php
            $featured_tours = new WP_Query( [
                'post_type'      => 'tour',
                'posts_per_page' => 6,
                'post_status'    => 'publish',
                'meta_query'     => [ [ 'key' => 'featured_tour', 'value' => '1', 'compare' => '=' ] ],
            ] );

            // Fallback nếu chưa có tour featured
            if ( ! $featured_tours->have_posts() ) {
                $featured_tours = new WP_Query( [
                    'post_type'      => 'tour',
                    'posts_per_page' => 6,
                    'post_status'    => 'publish',
                ] );
            }

            if ( $featured_tours->have_posts() ) :
                while ( $featured_tours->have_posts() ) :
                    $featured_tours->the_post();
                    get_template_part( 'template-parts/tour-card' );
                endwhile;
                wp_reset_postdata();
            else : ?>
                <p class="no-tours">Chưa có tour nào. Hãy quay lại sớm nhé!</p>
            <?php endif; ?>
        </div>

        <div style="text-align:center;margin-top:48px">
            <a href="<?php echo esc_url( get_post_type_archive_link( 'tour' ) ); ?>" class="btn btn-outline-dark">
                Xem tất cả tour <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>


<!-- ════════════════════════════════════════
     STATS
════════════════════════════════════════ -->
<section class="gtreky-stats">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item animate-fadein animate-delay-1">
                <div class="stat-number" data-target="5000">0</div>
                <div class="stat-label">Khách hàng hài lòng <span class="stat-suffix">+</span></div>
            </div>
            <div class="stat-item animate-fadein animate-delay-2">
                <div class="stat-number" data-target="120">0</div>
                <div class="stat-label">Tour được thiết kế <span class="stat-suffix">+</span></div>
            </div>
            <div class="stat-item animate-fadein animate-delay-3">
                <div class="stat-number" data-target="8">0</div>
                <div class="stat-label">Năm kinh nghiệm <span class="stat-suffix">+</span></div>
            </div>
            <div class="stat-item animate-fadein">
                <div class="stat-number" data-target="98">0</div>
                <div class="stat-label">Tỉ lệ hài lòng <span class="stat-suffix">%</span></div>
            </div>
        </div>
    </div>
</section>


<!-- ════════════════════════════════════════
     TẠI SAO CHỌN GTREKY
════════════════════════════════════════ -->
<section class="gtreky-section">
    <div class="container">
        <div class="section-header animate-fadein">
            <span class="section-label">Tại sao chọn chúng tôi</span>
            <h2 class="section-title">Gtreky - Người bạn đồng hành đáng tin cậy</h2>
        </div>

        <div class="features-grid">
            <?php
            $features = [
                [ 'icon' => 'fa-shield-halved', 'title' => 'An toàn là ưu tiên số 1', 'desc' => 'Tất cả hướng dẫn viên được đào tạo sơ cứu, mang theo thiết bị y tế đầy đủ. Bảo hiểm tai nạn cho toàn bộ chuyến đi.' ],
                [ 'icon' => 'fa-user-tie', 'title' => 'Hướng dẫn viên bản địa', 'desc' => 'Đội ngũ HDV người địa phương am hiểu địa hình, văn hóa và ngôn ngữ địa phương. Trải nghiệm xác thực, không phải du lịch.' ],
                [ 'icon' => 'fa-leaf', 'title' => 'Du lịch bền vững', 'desc' => 'Cam kết bảo vệ môi trường, hỗ trợ cộng đồng địa phương. Mỗi chuyến đi góp phần bảo tồn thiên nhiên Việt Nam.' ],
                [ 'icon' => 'fa-users-gear', 'title' => 'Nhóm nhỏ, trải nghiệm sâu', 'desc' => 'Tối đa 15 người/tour để đảm bảo chất lượng phục vụ và trải nghiệm cá nhân hóa cho từng khách hàng.' ],
                [ 'icon' => 'fa-headset', 'title' => 'Hỗ trợ 24/7', 'desc' => 'Đội ngũ hỗ trợ luôn sẵn sàng trước, trong và sau chuyến đi. Mọi thắc mắc được giải đáp trong vòng 1 giờ.' ],
                [ 'icon' => 'fa-tag', 'title' => 'Giá minh bạch, không phụ thu', 'desc' => 'Cam kết giá như niêm yết, không phát sinh thêm chi phí ẩn. Hoàn tiền 100% nếu hủy trước 7 ngày.' ],
            ];
            foreach ( $features as $f ) : ?>
            <div class="feature-card animate-fadein">
                <div class="feature-icon">
                    <i class="fas <?php echo esc_attr( $f['icon'] ); ?>"></i>
                </div>
                <h3 class="feature-title"><?php echo esc_html( $f['title'] ); ?></h3>
                <p class="feature-desc"><?php echo esc_html( $f['desc'] ); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<!-- ════════════════════════════════════════
     CÁCH HOẠT ĐỘNG (preview)
════════════════════════════════════════ -->
<section class="gtreky-section gtreky-section-dark">
    <div class="container">
        <div class="section-header animate-fadein">
            <span class="section-label" style="color:#4CAF50">Quy trình</span>
            <h2 class="section-title section-title-light">Đặt tour dễ dàng trong 3 bước</h2>
        </div>

        <div class="features-grid" style="gap:20px">
            <?php
            $steps = [
                [ 'num' => '01', 'icon' => 'fa-magnifying-glass', 'title' => 'Chọn tour yêu thích', 'desc' => 'Duyệt qua hàng trăm tour trekking được thiết kế cho mọi cấp độ từ người mới bắt đầu đến dân leo núi chuyên nghiệp.' ],
                [ 'num' => '02', 'icon' => 'fa-calendar-check', 'title' => 'Đặt chỗ & thanh toán', 'desc' => 'Chọn ngày khởi hành, điền thông tin và đặt cọc an toàn qua website. Nhận xác nhận ngay lập tức qua email.' ],
                [ 'num' => '03', 'icon' => 'fa-mountain-sun', 'title' => 'Lên đường khám phá!', 'desc' => 'Gặp gỡ nhóm và hướng dẫn viên, bắt đầu hành trình đáng nhớ. Chúng tôi lo mọi thứ, bạn chỉ cần tận hưởng!' ],
            ];
            foreach ( $steps as $step ) : ?>
            <div class="feature-card animate-fadein" style="background:rgba(255,255,255,0.05);border-color:rgba(255,255,255,0.1);position:relative">
                <span style="font-size:60px;font-weight:900;color:rgba(0,119,182,0.3);position:absolute;top:16px;right:20px;line-height:1;font-family:'Montserrat',sans-serif"><?php echo esc_html( $step['num'] ); ?></span>
                <div class="feature-icon" style="background:rgba(0,119,182,0.3)">
                    <i class="fas <?php echo esc_attr( $step['icon'] ); ?>"></i>
                </div>
                <h3 class="feature-title" style="color:#fff"><?php echo esc_html( $step['title'] ); ?></h3>
                <p class="feature-desc" style="color:rgba(255,255,255,0.7)"><?php echo esc_html( $step['desc'] ); ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <div style="text-align:center;margin-top:48px">
            <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'cach-hoat-dong' ) ) ); ?>" class="btn btn-secondary">
                Tìm hiểu thêm <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>


<!-- ════════════════════════════════════════
     TESTIMONIALS
════════════════════════════════════════ -->
<section class="gtreky-section testimonials-section">
    <div class="container">
        <div class="section-header animate-fadein">
            <span class="section-label">Khách hàng nói gì</span>
            <h2 class="section-title">Trải nghiệm từ những người đã đi cùng Gtreky</h2>
        </div>

        <div class="testimonials-slider">
            <?php
            $testimonials = [
                [ 'text' => 'Tour Sapa 3 ngày với Gtreky thực sự vượt ngoài mong đợi. Anh Tuấn - HDV của nhóm - không chỉ biết đường mà còn kể rất nhiều câu chuyện thú vị về người dân bản địa. Chắc chắn sẽ quay lại!', 'name' => 'Nguyễn Minh Châu', 'location' => 'Hà Nội', 'tour' => 'Sapa Trekking 3N2Đ', 'rating' => 5, 'avatar' => '' ],
                [ 'text' => 'Tôi là người lần đầu đi trekking và rất lo lắng. Nhưng đội Gtreky đã hỗ trợ rất nhiệt tình, đảm bảo an toàn tuyệt đối. Đến Hà Giang mà chưa đi với Gtreky thì thật là thiếu sót!', 'name' => 'Trần Thị Hoa', 'location' => 'TP. HCM', 'tour' => 'Hà Giang Loop 4N3Đ', 'rating' => 5, 'avatar' => '' ],
                [ 'text' => 'Giá cả rất hợp lý so với chất lượng dịch vụ nhận được. Đồ ăn ngon, lều trại sạch sẽ, lịch trình hợp lý không quá mệt. Team building công ty tôi rất thành công nhờ Gtreky.', 'name' => 'Lê Văn Hùng', 'location' => 'Đà Nẵng', 'tour' => 'Team Building Đà Lạt', 'rating' => 5, 'avatar' => '' ],
                [ 'text' => 'Booking rất đơn giản, được xác nhận ngay. Hướng dẫn viên chuyên nghiệp, thân thiện. Phong cảnh Ninh Bình đẹp hơn tôi tưởng nhiều. Gtreky là lựa chọn số 1 của tôi cho các chuyến trekking!', 'name' => 'Phạm Thu Thảo', 'location' => 'Hải Phòng', 'tour' => 'Ninh Bình Trekking 2N1Đ', 'rating' => 5, 'avatar' => '' ],
            ];
            foreach ( $testimonials as $t ) :
                get_template_part( 'template-parts/testimonial-card', null, [ 'testimonial' => $t ] );
            endforeach;
            ?>
        </div>
    </div>
</section>


<!-- ════════════════════════════════════════
     BLOG MỚI NHẤT
════════════════════════════════════════ -->
<section class="gtreky-section">
    <div class="container">
        <div class="section-header animate-fadein">
            <span class="section-label">Blog & Tips</span>
            <h2 class="section-title">Kiến thức trekking từ những người trong nghề</h2>
        </div>

        <div class="blog-grid">
            <?php
            $blog_posts = new WP_Query( [ 'posts_per_page' => 3, 'post_status' => 'publish', 'post_type' => 'post' ] );
            if ( $blog_posts->have_posts() ) :
                while ( $blog_posts->have_posts() ) : $blog_posts->the_post();
                $cats = get_the_category();
            ?>
            <article class="blog-card animate-fadein">
                <div class="blog-card-image">
                    <a href="<?php the_permalink(); ?>">
                        <?php if ( has_post_thumbnail() ) the_post_thumbnail( 'medium_large' ); ?>
                    </a>
                </div>
                <div class="blog-card-body">
                    <?php if ( $cats ) : ?>
                        <div class="blog-card-category"><?php echo esc_html( $cats[0]->name ); ?></div>
                    <?php endif; ?>
                    <h3 class="blog-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <div class="blog-card-excerpt"><?php echo wp_trim_words( get_the_excerpt(), 15 ); ?></div>
                    <div class="blog-card-meta">
                        <span><i class="fas fa-user"></i> <?php the_author(); ?></span>
                        <span><i class="fas fa-calendar"></i> <?php echo get_the_date( 'd/m/Y' ); ?></span>
                    </div>
                </div>
            </article>
            <?php
                endwhile;
                wp_reset_postdata();
            else : ?>
                <p>Chưa có bài viết nào.</p>
            <?php endif; ?>
        </div>

        <div style="text-align:center;margin-top:48px">
            <a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>" class="btn btn-outline-dark">
                Xem tất cả bài viết <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>


<!-- ════════════════════════════════════════
     NEWSLETTER
════════════════════════════════════════ -->
<section class="gtreky-newsletter">
    <div class="container">
        <div class="section-header animate-fadein" style="margin-bottom:32px">
            <span class="section-label" style="color:rgba(255,255,255,0.7)">Newsletter</span>
            <h2 class="section-title section-title-light">Nhận ưu đãi & lịch tour độc quyền</h2>
            <p class="section-desc section-desc-light">Đăng ký để nhận thông tin tour mới nhất, tips du lịch và ưu đãi dành riêng cho thành viên.</p>
        </div>
        <?php if ( shortcode_exists( 'mc4wp_form' ) ) : ?>
            <?php echo do_shortcode( '[mc4wp_form id="newsletter"]' ); ?>
        <?php else : ?>
        <form class="newsletter-form" method="POST" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
            <input type="hidden" name="action" value="gtreky_newsletter">
            <?php wp_nonce_field( 'gtreky_newsletter' ); ?>
            <input type="email" name="email" placeholder="Nhập email của bạn..." required>
            <button type="submit">Đăng ký</button>
        </form>
        <?php endif; ?>
        <p style="margin-top:14px;font-size:13px;color:rgba(255,255,255,0.5)">
            Không spam. Hủy đăng ký bất cứ lúc nào.
        </p>
    </div>
</section>

<?php get_footer(); ?>
