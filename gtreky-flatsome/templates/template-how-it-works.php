<?php
/**
 * Template Name: Cách hoạt động
 */
get_header();
?>

<div class="page-banner">
    <div class="container">
        <h1 class="page-banner-title">Cách hoạt động</h1>
        <p class="page-banner-subtitle">Đặt tour trekking dễ dàng, an toàn và nhanh chóng cùng Gtreky</p>
    </div>
</div>

<div style="height:60px"></div>

<!-- ════ BƯỚC THEO BƯỚC ════ -->
<section class="gtreky-section">
    <div class="container">
        <div class="section-header animate-fadein">
            <span class="section-label">Quy trình</span>
            <h2 class="section-title">4 bước đơn giản để bắt đầu hành trình</h2>
        </div>

        <?php
        $steps = [
            [
                'num'   => '01',
                'icon'  => 'fa-magnifying-glass-location',
                'title' => 'Tìm & chọn tour phù hợp',
                'color' => '#0077B6',
                'items' => [
                    'Duyệt qua 100+ tour trekking theo điểm đến, độ khó, thời gian',
                    'Đọc lịch trình chi tiết, ảnh thực tế và đánh giá từ khách đã đi',
                    'So sánh các lựa chọn và liên hệ tư vấn miễn phí qua chat/hotline',
                    'Lọc theo ngân sách, nhóm tuổi, mùa trong năm',
                ],
            ],
            [
                'num'   => '02',
                'icon'  => 'fa-calendar-days',
                'title' => 'Đặt chỗ & xác nhận ngày đi',
                'color' => '#2E7D32',
                'items' => [
                    'Chọn ngày khởi hành phù hợp với lịch của bạn',
                    'Điền thông tin cá nhân và yêu cầu đặc biệt (chế độ ăn, dị ứng...)',
                    'Đặt cọc 30% tổng giá trị tour để giữ chỗ',
                    'Nhận xác nhận booking qua email trong vòng 2 giờ',
                ],
            ],
            [
                'num'   => '03',
                'icon'  => 'fa-suitcase-rolling',
                'title' => 'Chuẩn bị & nhận thông tin',
                'color' => '#0096C7',
                'items' => [
                    'Nhận danh sách đồ cần mang theo và hướng dẫn chuẩn bị chi tiết',
                    'Liên hệ nhóm Zalo riêng của tour để làm quen với đồng đội',
                    'Thanh toán phần còn lại trước ngày khởi hành 3 ngày',
                    'Nhận thông tin điểm tập kết, giờ khởi hành qua SMS/email',
                ],
            ],
            [
                'num'   => '04',
                'icon'  => 'fa-mountain-sun',
                'title' => 'Lên đường & tận hưởng!',
                'color' => '#1B5E20',
                'items' => [
                    'Gặp gỡ hướng dẫn viên và cả nhóm tại điểm tập kết',
                    'Bắt đầu hành trình với đội ngũ chuyên nghiệp luôn đồng hành',
                    'Ghi lại những khoảnh khắc đẹp nhất cùng Gtreky',
                    'Chia sẻ đánh giá sau tour và nhận ưu đãi cho chuyến tiếp theo',
                ],
            ],
        ];
        foreach ( $steps as $i => $step ) :
            $is_reverse = $i % 2 !== 0;
        ?>
        <div class="animate-fadein" style="display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;margin-bottom:80px;<?php echo $is_reverse ? 'direction:rtl' : ''; ?>">
            <!-- Hình minh hoạ / icon lớn -->
            <div style="<?php echo $is_reverse ? 'direction:ltr' : ''; ?>">
                <div style="background:linear-gradient(135deg, <?php echo esc_attr( $step['color'] ); ?>22, <?php echo esc_attr( $step['color'] ); ?>11);border-radius:20px;padding:60px;text-align:center;position:relative;overflow:hidden">
                    <span style="font-size:120px;font-weight:900;color:<?php echo esc_attr( $step['color'] ); ?>;opacity:0.08;position:absolute;top:-10px;left:10px;font-family:'Montserrat',sans-serif;line-height:1"><?php echo esc_html( $step['num'] ); ?></span>
                    <i class="fas <?php echo esc_attr( $step['icon'] ); ?>" style="font-size:80px;color:<?php echo esc_attr( $step['color'] ); ?>;position:relative;z-index:1"></i>
                </div>
            </div>
            <!-- Nội dung -->
            <div style="<?php echo $is_reverse ? 'direction:ltr' : ''; ?>">
                <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px">
                    <span style="background:<?php echo esc_attr( $step['color'] ); ?>;color:white;width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-family:'Montserrat',sans-serif;flex-shrink:0"><?php echo esc_html( $step['num'] ); ?></span>
                    <h3 style="font-size:26px;font-weight:800;margin:0"><?php echo esc_html( $step['title'] ); ?></h3>
                </div>
                <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:12px">
                    <?php foreach ( $step['items'] as $item ) : ?>
                    <li style="display:flex;gap:10px;align-items:flex-start;font-size:15px;color:#4B5563">
                        <i class="fas fa-check-circle" style="color:<?php echo esc_attr( $step['color'] ); ?>;margin-top:2px;flex-shrink:0"></i>
                        <?php echo esc_html( $item ); ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>


<!-- ════ CÂU HỎI THƯỜNG GẶP ════ -->
<section class="gtreky-section gtreky-section-gray">
    <div class="container" style="max-width:800px">
        <div class="section-header animate-fadein">
            <span class="section-label">FAQ</span>
            <h2 class="section-title">Câu hỏi thường gặp</h2>
        </div>

        <?php
        $faqs = [
            [ 'q' => 'Tôi cần có kinh nghiệm trekking trước không?', 'a' => 'Không bắt buộc! Gtreky có tour cho mọi cấp độ từ người mới bắt đầu đến dân leo núi chuyên nghiệp. Mỗi tour đều có ghi rõ mức độ thể lực yêu cầu để bạn lựa chọn phù hợp.' ],
            [ 'q' => 'Chính sách hủy tour và hoàn tiền như thế nào?', 'a' => 'Hủy trước 7 ngày: hoàn tiền 100%. Hủy trước 3-6 ngày: hoàn 50%. Hủy dưới 3 ngày: không hoàn tiền trừ trường hợp bất khả kháng. Chúng tôi linh hoạt đổi ngày đi miễn phí nếu báo trước 5 ngày.' ],
            [ 'q' => 'Giá tour đã bao gồm những gì?', 'a' => 'Giá tour thường bao gồm: phương tiện di chuyển từ điểm tập kết, hướng dẫn viên, lều trại/chỗ ngủ, bữa ăn theo lịch trình, bảo hiểm tai nạn. Chi phí không bao gồm: vé máy bay, chi phí cá nhân, bia rượu.' ],
            [ 'q' => 'Tôi có thể tự tổ chức tour riêng cho nhóm không?', 'a' => 'Hoàn toàn được! Gtreky có dịch vụ tour private cho nhóm từ 4 người trở lên. Liên hệ hotline để nhận báo giá và tư vấn lịch trình phù hợp với nhu cầu của nhóm bạn.' ],
            [ 'q' => 'Mùa nào thích hợp nhất để đi trekking ở Việt Nam?', 'a' => 'Tùy điểm đến: Sapa đẹp nhất tháng 9-11 (lúa chín vàng) và tháng 3-5 (hoa anh đào). Hà Giang đẹp tháng 10-11 (tam giác mạch) và tháng 3-4 (hoa lê). Đà Lạt đẹp quanh năm nhưng tránh mùa mưa tháng 6-9.' ],
        ];
        foreach ( $faqs as $j => $faq ) : ?>
        <div class="animate-fadein" style="border:2px solid #E5E7EB;border-radius:10px;margin-bottom:12px;overflow:hidden">
            <button onclick="this.parentElement.classList.toggle('open')"
                    style="width:100%;padding:20px 24px;background:white;border:none;cursor:pointer;display:flex;justify-content:space-between;align-items:center;font-size:16px;font-weight:600;font-family:'Montserrat',sans-serif;text-align:left;gap:16px">
                <?php echo esc_html( $faq['q'] ); ?>
                <i class="fas fa-chevron-down" style="color:#0077B6;flex-shrink:0;transition:transform 0.3s"></i>
            </button>
            <div style="padding:0 24px;max-height:0;overflow:hidden;transition:all 0.3s;background:white">
                <p style="padding-bottom:20px;margin:0;color:#6B7280;line-height:1.8"><?php echo esc_html( $faq['a'] ); ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ════ CTA ════ -->
<section class="gtreky-section" style="background:linear-gradient(135deg,#023E8A,#0077B6);color:white;text-align:center">
    <div class="container">
        <h2 class="section-title section-title-light animate-fadein">Sẵn sàng bắt đầu hành trình?</h2>
        <p class="section-desc section-desc-light animate-fadein" style="margin-bottom:36px">
            Hàng trăm tour đang chờ bạn khám phá. Đặt ngay hôm nay và nhận ưu đãi lên đến 15% cho lần đầu!
        </p>
        <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap">
            <a href="<?php echo esc_url( get_post_type_archive_link( 'tour' ) ); ?>" class="btn btn-secondary">
                <i class="fas fa-mountain"></i> Xem tất cả tour
            </a>
            <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'lien-he' ) ) ); ?>" class="btn btn-outline">
                <i class="fas fa-phone"></i> Tư vấn miễn phí
            </a>
        </div>
    </div>
</section>

<style>
.open > button i { transform: rotate(180deg); }
.open > div { max-height: 300px !important; }
@media (max-width: 768px) {
    .hiw-step-grid { grid-template-columns: 1fr !important; direction: ltr !important; }
}
</style>

<?php get_footer(); ?>
