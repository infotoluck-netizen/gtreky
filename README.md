# Gtreky Website - WordPress Flatsome Child Theme

Website cho dự án **Gtreky** - Chuyên tổ chức tour trekking, phiêu lưu mạo hiểm và du lịch sinh thái tại Việt Nam.

## Cấu trúc

```
gtreky/
├── gtreky-flatsome/        WordPress Child Theme (dựa trên Flatsome)
│   ├── style.css           Stylesheet chính + khai báo child theme
│   ├── functions.php       Theme setup, enqueue, nav menus
│   ├── assets/
│   │   ├── css/            CSS bổ sung
│   │   └── js/
│   │       └── gtreky-main.js   Sticky header, counter, AJAX search, parallax
│   ├── inc/
│   │   ├── enqueue.php          Google Fonts, scripts, styles
│   │   ├── custom-post-types.php  CPT "tour" + taxonomies + meta boxes
│   │   ├── woocommerce.php      WooCommerce overrides + AJAX search
│   │   └── widgets.php          Widget "Tour Mới Nhất"
│   ├── template-parts/
│   │   ├── tour-card.php        Card hiển thị 1 tour
│   │   ├── hero-search.php      Form tìm kiếm tour
│   │   └── testimonial-card.php Card đánh giá khách hàng
│   └── templates/
│       ├── template-home.php         Trang chủ
│       ├── template-how-it-works.php Cách hoạt động
│       ├── template-about.php        Về chúng tôi
│       └── template-contact.php      Liên hệ
└── gtreky-plugin/          WordPress Plugin chức năng
    ├── gtreky-plugin.php        Plugin bootstrap + form handlers
    └── includes/
        ├── shortcodes.php       [gtreky_tours], [gtreky_stats], [gtreky_cta]
        └── rest-api.php         REST API /wp-json/gtreky/v1/tours
```

## Màu sắc chủ đạo

| Biến | Màu | Mô tả |
|------|-----|-------|
| `--gtreky-primary` | `#0077B6` | Xanh dương chính |
| `--gtreky-primary-dark` | `#023E8A` | Xanh dương đậm |
| `--gtreky-primary-light` | `#0096C7` | Xanh dương nhạt |
| `--gtreky-secondary` | `#2E7D32` | Xanh lá chính |
| `--gtreky-secondary-dark` | `#1B5E20` | Xanh lá đậm |
| `--gtreky-accent` | `#00B4D8` | Cyan accent |
| `--gtreky-cta` | `#FF6F00` | Orange CTA |

## Cài đặt trên WordPress / aaPanel

### Yêu cầu
- WordPress 6.x+
- PHP 8.0+
- Plugin Flatsome (parent theme - mua từ ThemeForest)
- WooCommerce
- Contact Form 7 (tùy chọn)

### Các bước cài đặt

1. **Upload parent theme Flatsome** vào `/wp-content/themes/flatsome/`
2. **Upload child theme** từ repo này vào `/wp-content/themes/gtreky-flatsome/`
3. **Upload plugin** từ repo này vào `/wp-content/plugins/gtreky-plugin/`
4. Kích hoạt theme `Gtreky Flatsome Child` trong **Appearance → Themes**
5. Kích hoạt plugin `Gtreky Core` trong **Plugins**

### Tạo Pages

Vào **Pages → Add New**, tạo các trang sau với template tương ứng:

| Trang | Template | Slug |
|-------|----------|------|
| Trang chủ | Trang chủ Gtreky | `home` |
| Cách hoạt động | Cách hoạt động | `cach-hoat-dong` |
| Về chúng tôi | Về chúng tôi | `ve-chung-toi` |
| Liên hệ | Liên hệ | `lien-he` |

### Deploy từ Git qua aaPanel

```bash
# SSH vào server, clone trực tiếp vào thư mục theme
cd /www/wwwroot/your-domain.com/wp-content/themes/
git clone https://github.com/infotoluck-netizen/gtreky.git gtreky-temp
cp -r gtreky-temp/gtreky-flatsome ./
cp -r gtreky-temp/gtreky-plugin /www/wwwroot/your-domain.com/wp-content/plugins/
rm -rf gtreky-temp

# Hoặc pull khi có update
cd /www/wwwroot/your-domain.com/wp-content/themes/gtreky-flatsome
git pull origin claude/create-gtreky-website-xxmiM
```

## Shortcodes

```
[gtreky_tours count="6" destination="sapa" difficulty="de" columns="3"]
[gtreky_tours featured="1" count="3"]
[gtreky_search_form]
[gtreky_stats tours="120" customers="5000" years="8" rating="98"]
[gtreky_cta title="Khám phá ngay!" subtitle="Ưu đãi hôm nay" btn_text="Xem tour"]
```

## REST API

```
GET /wp-json/gtreky/v1/tours
GET /wp-json/gtreky/v1/tours?destination=sapa&difficulty=de&per_page=10
GET /wp-json/gtreky/v1/tours/{id}
```
