<?php
/**
 * Template Name: Liên hệ
 */
get_header();
?>

<div class="page-banner">
    <div class="container">
        <h1 class="page-banner-title">Liên hệ với Gtreky</h1>
        <p class="page-banner-subtitle">Chúng tôi luôn sẵn sàng tư vấn và hỗ trợ bạn 24/7</p>
    </div>
</div>

<div style="height:80px"></div>

<section class="gtreky-section" style="padding-top:0">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 420px;gap:60px">

            <!-- Form liên hệ -->
            <div class="animate-fadein">
                <span class="section-label">Gửi tin nhắn</span>
                <h2 style="font-size:32px;font-weight:800;margin:12px 0 8px">Hãy cho chúng tôi biết bạn cần gì</h2>
                <p style="color:#6B7280;margin-bottom:32px">Điền form bên dưới, đội ngũ Gtreky sẽ phản hồi trong vòng 1 giờ trong giờ làm việc.</p>

                <?php
                if ( shortcode_exists( 'contact-form-7' ) ) {
                    $cf7_id = get_option( 'gtreky_contact_form_id' );
                    if ( $cf7_id ) {
                        echo do_shortcode( '[contact-form-7 id="' . esc_attr( $cf7_id ) . '"]' );
                    }
                } else {
                ?>
                <form class="gtreky-contact-form" method="POST" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                    <input type="hidden" name="action" value="gtreky_contact">
                    <?php wp_nonce_field( 'gtreky_contact' ); ?>

                    <div class="form-row" style="margin-bottom:20px">
                        <div>
                            <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px">Họ và tên *</label>
                            <input type="text" name="name" placeholder="Nguyễn Văn A" required>
                        </div>
                        <div>
                            <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px">Email *</label>
                            <input type="email" name="email" placeholder="email@example.com" required>
                        </div>
                    </div>

                    <div class="form-row" style="margin-bottom:20px">
                        <div>
                            <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px">Số điện thoại</label>
                            <input type="tel" name="phone" placeholder="0912 345 678">
                        </div>
                        <div>
                            <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px">Tour quan tâm</label>
                            <select name="tour_interest" style="width:100%;padding:14px 18px;border:2px solid #E5E7EB;border-radius:8px;font-size:15px">
                                <option value="">-- Chọn điểm đến --</option>
                                <option>Sapa & Tây Bắc</option>
                                <option>Hà Giang</option>
                                <option>Đà Lạt</option>
                                <option>Ninh Bình</option>
                                <option>Phú Quốc</option>
                                <option>Tour khác</option>
                            </select>
                        </div>
                    </div>

                    <div style="margin-bottom:20px">
                        <label style="display:block;font-weight:600;margin-bottom:6px;font-size:14px">Nội dung *</label>
                        <textarea name="message" placeholder="Nhập câu hỏi hoặc yêu cầu của bạn..." required style="width:100%;padding:14px 18px;border:2px solid #E5E7EB;border-radius:8px;font-size:15px;min-height:150px;resize:vertical"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%">
                        <i class="fas fa-paper-plane"></i> Gửi tin nhắn
                    </button>
                </form>
                <?php } ?>
            </div>

            <!-- Thông tin liên hệ -->
            <div class="animate-fadein animate-delay-2">
                <div style="background:#F8FAFC;border-radius:16px;padding:36px;margin-bottom:24px">
                    <h3 style="font-size:20px;font-weight:800;margin-bottom:24px">Thông tin liên hệ</h3>

                    <div class="footer-contact-item">
                        <i class="fas fa-map-marker-alt footer-contact-icon"></i>
                        <div>
                            <strong style="display:block;margin-bottom:2px">Địa chỉ văn phòng</strong>
                            <span style="color:#6B7280">123 Phố Nguyễn Huệ, Phường Bến Nghé, Quận 1, TP. Hồ Chí Minh</span>
                        </div>
                    </div>

                    <div class="footer-contact-item">
                        <i class="fas fa-phone footer-contact-icon"></i>
                        <div>
                            <strong style="display:block;margin-bottom:2px">Hotline (24/7)</strong>
                            <a href="tel:+84912345678" style="color:#0077B6;font-weight:600">0912 345 678</a>
                        </div>
                    </div>

                    <div class="footer-contact-item">
                        <i class="fas fa-envelope footer-contact-icon"></i>
                        <div>
                            <strong style="display:block;margin-bottom:2px">Email</strong>
                            <a href="mailto:hello@gtreky.com" style="color:#0077B6">hello@gtreky.com</a>
                        </div>
                    </div>

                    <div class="footer-contact-item">
                        <i class="fas fa-clock footer-contact-icon"></i>
                        <div>
                            <strong style="display:block;margin-bottom:2px">Giờ làm việc</strong>
                            <span style="color:#6B7280">Thứ 2 – Thứ 7: 8:00 – 18:00<br>Chủ nhật: 9:00 – 16:00</span>
                        </div>
                    </div>

                    <div style="border-top:1px solid #E5E7EB;padding-top:20px;margin-top:8px">
                        <strong style="display:block;margin-bottom:12px">Theo dõi chúng tôi</strong>
                        <div style="display:flex;gap:10px">
                            <a href="#" class="social-link" style="background:#1877F2;border:none;color:white"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="social-link" style="background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);border:none;color:white"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="social-link" style="background:#FF0000;border:none;color:white"><i class="fab fa-youtube"></i></a>
                            <a href="#" class="social-link" style="background:#00B0F0;border:none;color:white"><i class="fab fa-tiktok"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Quick links -->
                <div style="background:#0077B6;border-radius:16px;padding:30px;color:white">
                    <h4 style="font-size:17px;font-weight:700;margin-bottom:16px">Tư vấn nhanh qua</h4>
                    <a href="https://zalo.me/gtreky" class="btn" style="background:rgba(255,255,255,0.15);color:white;border-color:rgba(255,255,255,0.3);width:100%;justify-content:center;margin-bottom:10px">
                        <i class="fas fa-comment-dots"></i> Chat Zalo
                    </a>
                    <a href="https://m.me/gtreky" class="btn" style="background:rgba(255,255,255,0.15);color:white;border-color:rgba(255,255,255,0.3);width:100%;justify-content:center">
                        <i class="fab fa-facebook-messenger"></i> Messenger
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ════ MAP ════ -->
<div style="height:400px;filter:grayscale(20%)">
    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.4489!2d106.7037!3d10.7769!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTDCsDQ2JzM3LjAiTiAxMDbCsDQyJzEzLjIiRQ!5e0!3m2!1svi!2svn!4v1"
        width="100%" height="400" style="border:0;display:block" allowfullscreen loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</div>

<?php get_footer(); ?>
