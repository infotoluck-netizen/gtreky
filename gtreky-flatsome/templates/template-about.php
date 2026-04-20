<?php
/**
 * Template Name: Về chúng tôi
 */
get_header();
?>

<div class="page-banner">
    <div class="container">
        <h1 class="page-banner-title">Về Gtreky</h1>
        <p class="page-banner-subtitle">Hơn 8 năm đồng hành cùng những người yêu thiên nhiên Việt Nam</p>
    </div>
</div>

<div style="height:80px"></div>

<!-- ════ STORY ════ -->
<section class="gtreky-section" style="padding-top:0">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:70px;align-items:center">
            <div class="animate-fadein">
                <span class="section-label">Câu chuyện của chúng tôi</span>
                <h2 style="font-size:36px;font-weight:800;margin:12px 0 20px">Từ đam mê leo núi đến sứ mệnh kết nối con người với thiên nhiên</h2>
                <p style="color:#6B7280;line-height:1.9;margin-bottom:16px">
                    Gtreky được thành lập năm 2016 bởi một nhóm những người trẻ đam mê trekking và du lịch mạo hiểm. Chúng tôi tin rằng mỗi người đều xứng đáng được trải nghiệm vẻ đẹp hoang sơ của núi rừng Việt Nam - dù bạn là người mới bắt đầu hay đã đi nhiều năm.
                </p>
                <p style="color:#6B7280;line-height:1.9;margin-bottom:32px">
                    Từ những chuyến đi đầu tiên ở Sapa với 5 người, Gtreky đã phát triển thành đơn vị tổ chức tour trekking hàng đầu tại Việt Nam với hơn 5.000 khách hàng hài lòng và 120+ tour trên khắp cả nước.
                </p>
                <div style="display:flex;gap:40px">
                    <div>
                        <div style="font-size:40px;font-weight:900;color:#0077B6;font-family:'Montserrat',sans-serif">2016</div>
                        <div style="font-size:13px;color:#6B7280;text-transform:uppercase;letter-spacing:1px">Năm thành lập</div>
                    </div>
                    <div>
                        <div style="font-size:40px;font-weight:900;color:#2E7D32;font-family:'Montserrat',sans-serif">5000+</div>
                        <div style="font-size:13px;color:#6B7280;text-transform:uppercase;letter-spacing:1px">Khách hàng</div>
                    </div>
                    <div>
                        <div style="font-size:40px;font-weight:900;color:#0096C7;font-family:'Montserrat',sans-serif">120+</div>
                        <div style="font-size:13px;color:#6B7280;text-transform:uppercase;letter-spacing:1px">Tours</div>
                    </div>
                </div>
            </div>
            <div class="animate-fadein animate-delay-2" style="border-radius:20px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,0.15)">
                <img src="<?php echo esc_url( GTREKY_URI . '/assets/images/about-team.jpg' ); ?>"
                     alt="Đội ngũ Gtreky"
                     style="width:100%;height:450px;object-fit:cover">
            </div>
        </div>
    </div>
</section>

<!-- ════ MISSION & VALUES ════ -->
<section class="gtreky-section gtreky-section-gray">
    <div class="container">
        <div class="section-header animate-fadein">
            <span class="section-label">Sứ mệnh & Giá trị</span>
            <h2 class="section-title">Những giá trị cốt lõi định hướng mọi hoạt động của Gtreky</h2>
        </div>

        <div class="features-grid">
            <?php
            $values = [
                [ 'icon' => 'fa-heart', 'color' => '#0077B6', 'title' => 'Đam mê', 'desc' => 'Mỗi tour được thiết kế bởi những người thực sự yêu thiên nhiên và trekking. Chúng tôi chia sẻ đam mê qua từng chặng đường.' ],
                [ 'icon' => 'fa-shield-halved', 'color' => '#2E7D32', 'title' => 'Trách nhiệm', 'desc' => 'An toàn của khách hàng luôn là ưu tiên số 1. Chúng tôi không bao giờ đánh đổi an toàn để lấy trải nghiệm.' ],
                [ 'icon' => 'fa-leaf', 'color' => '#0096C7', 'title' => 'Bền vững', 'desc' => 'Cam kết bảo vệ môi trường và hỗ trợ cộng đồng địa phương trong mọi hoạt động du lịch của Gtreky.' ],
                [ 'icon' => 'fa-handshake', 'color' => '#1B5E20', 'title' => 'Chính trực', 'desc' => 'Minh bạch về giá cả, lịch trình và điều kiện tour. Không có chi phí ẩn, không hứa những điều không thể thực hiện.' ],
                [ 'icon' => 'fa-users', 'color' => '#023E8A', 'title' => 'Cộng đồng', 'desc' => 'Xây dựng cộng đồng những người yêu trekking. Gtreky không chỉ là công ty tour mà là nơi kết nối những tâm hồn đồng điệu.' ],
                [ 'icon' => 'fa-lightbulb', 'color' => '#00B4D8', 'title' => 'Sáng tạo', 'desc' => 'Liên tục thiết kế những lộ trình mới, khám phá những nơi chưa ai đặt chân đến, mang đến trải nghiệm độc đáo.' ],
            ];
            foreach ( $values as $v ) : ?>
            <div class="feature-card animate-fadein" style="border-color:<?php echo esc_attr( $v['color'] ); ?>22">
                <div class="feature-icon" style="background:<?php echo esc_attr( $v['color'] ); ?>">
                    <i class="fas <?php echo esc_attr( $v['icon'] ); ?>"></i>
                </div>
                <h3 class="feature-title"><?php echo esc_html( $v['title'] ); ?></h3>
                <p class="feature-desc"><?php echo esc_html( $v['desc'] ); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ════ TEAM ════ -->
<section class="gtreky-section">
    <div class="container">
        <div class="section-header animate-fadein">
            <span class="section-label">Đội ngũ</span>
            <h2 class="section-title">Những con người đứng sau mỗi hành trình</h2>
        </div>

        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:24px">
            <?php
            $team = [
                [ 'name' => 'Nguyễn Văn Tuấn', 'role' => 'Founder & CEO', 'bio' => '10 năm kinh nghiệm trekking, chinh phục Fansipan hơn 50 lần', 'img' => 'team-1.jpg' ],
                [ 'name' => 'Trần Thị Mai', 'role' => 'Head of Operations', 'bio' => 'Chuyên gia logistics, đảm bảo mọi chuyến đi diễn ra trơn tru', 'img' => 'team-2.jpg' ],
                [ 'name' => 'Lê Minh Đức', 'role' => 'Senior Guide', 'bio' => 'HDV người H\'Mông bản địa, am hiểu văn hóa Tây Bắc sâu sắc', 'img' => 'team-3.jpg' ],
                [ 'name' => 'Phạm Thu Hà', 'role' => 'Customer Experience', 'bio' => 'Đảm bảo mỗi khách hàng có trải nghiệm tốt nhất từ lúc booking đến khi về nhà', 'img' => 'team-4.jpg' ],
            ];
            foreach ( $team as $member ) : ?>
            <div class="animate-fadein" style="text-align:center">
                <div style="width:120px;height:120px;border-radius:50%;overflow:hidden;margin:0 auto 16px;border:4px solid #0077B6;box-shadow:0 4px 20px rgba(0,119,182,0.2)">
                    <img src="<?php echo esc_url( GTREKY_URI . '/assets/images/team/' . $member['img'] ); ?>"
                         alt="<?php echo esc_attr( $member['name'] ); ?>"
                         style="width:100%;height:100%;object-fit:cover">
                </div>
                <h4 style="font-size:16px;font-weight:700;margin-bottom:4px"><?php echo esc_html( $member['name'] ); ?></h4>
                <div style="font-size:13px;color:#0077B6;font-weight:600;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px"><?php echo esc_html( $member['role'] ); ?></div>
                <p style="font-size:13px;color:#6B7280;line-height:1.6"><?php echo esc_html( $member['bio'] ); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ════ CERTIFICATIONS ════ -->
<section class="gtreky-section gtreky-section-gray" style="text-align:center">
    <div class="container">
        <div class="section-header animate-fadein">
            <span class="section-label">Chứng nhận & Đối tác</span>
            <h2 class="section-title">Được tin tưởng bởi các tổ chức uy tín</h2>
        </div>
        <div style="display:flex;justify-content:center;align-items:center;gap:50px;flex-wrap:wrap;opacity:0.6">
            <?php
            $certs = [ 'Tổng cục Du lịch VN', 'UNWTO Member', 'Responsible Travel', 'TripAdvisor Certificate', 'ISO 9001:2015' ];
            foreach ( $certs as $cert ) : ?>
            <div style="font-size:15px;font-weight:700;color:#374151;letter-spacing:1px;text-transform:uppercase"><?php echo esc_html( $cert ); ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
