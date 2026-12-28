# Theme Nha88: kiến trúc code

> Phiên bản 1.2 · 28/12/2026 · Mô tả bản đang có trên `main`. Đi kèm `docs/THIET-KE.md` (mô hình nội dung, bố cục) và bản dựng tĩnh `prototype/`.
> Bản phân tích trước khi code (theme cũ, bố cục cũ, kế hoạch, câu hỏi đã chốt) xem trong lịch sử Git của file này, trước 28/12/2026.

---

## 0. Tóm tắt

| Phần | Bản đang có |
|---|---|
| Dự án `du_an` | Mỗi dự án là một tòa, trang `/du-an/{slug}/`. Chỉ có tiêu đề, ảnh đại diện, thứ tự |
| Loại căn hộ `thiet_ke` | Không có trang riêng, hiện trong trang dự án, 5 loại căn mỗi trang (`?trang=`) |
| Phong cách `phong_cach` | Danh mục tên phong cách, không có trang công khai |
| Trang chủ | Ô tìm và lưới dự án, 12 dự án mỗi trang (`?tim=`, `?trang=`); hoặc trang dựng bằng builder (mục 9) |
| Trang cũ | `/thiet-ke/…`, `/phong-cach/…`, `/bao-gia/`, `/du-an/` chuyển hướng 301 (`Frontend\Redirects`) |

---

## 1. Nguyên tắc

1. PHP ≥ 8.1, `declare(strict_types=1)`, class `final`, khai báo kiểu đầy đủ. Server chạy PHP 8.5.
2. Autoload PSR-4 tự viết (`Nha88\` → `src/`), không cần Composer trên server.
3. Không singleton, không hàm toàn cục. `Theme` khởi tạo danh sách service, mỗi service đăng ký hook trong `register()`. Service chỉ dùng trong quản trị implement `Contracts\Conditional`.
4. Tách lớp: Model và Repository (dữ liệu), Service (xử lý), template (hiển thị). Template không chứa `WP_Query`.
5. Lọc, phân trang làm ở server; JS chỉ làm mượt. JS thuần, không jQuery (ngoại lệ ở mục 9.3).
6. Trang nào chỉ nạp CSS, JS của trang đó.

---

## 2. Cấu trúc thư mục

```
nha88/
├── functions.php              hằng số, autoload, ( new Nha88\Theme() )->boot()
├── front-page.php · single-du_an.php · single.php · page.php · index.php · 404.php
├── src/
│   ├── Theme.php              danh sách service
│   ├── Core/                  Setup, Assets (CSS/JS theo trang), Rewrite, Settings (đọc Cài đặt theme)
│   ├── Content/               PostType, Taxonomy, Meta (tên khoá), Upgrade (chuyển dữ liệu một lần)
│   ├── Model/                 Project, Design, Variant (phương án theo phong cách), Panorama, Video, Estimate
│   ├── Repository/            ProjectRepository, DesignRepository
│   ├── Lead/                  form: LeadController, LeadRequest, SpamGuard, LeadRepository, LeadMailer
│   ├── Frontend/              Template, Breadcrumbs, Seo, Redirects, CustomCode
│   ├── Builder/               PageBuilder (ghép Unyson, mục 9)
│   ├── Admin/                 Field/, MetaBox/, SettingsPage, LeadsPage, Columns, DesignValidator, StyleGuard, DemoPage
│   ├── Demo/                  DemoData, Importer, DemoCommand (WP-CLI)
│   └── Support/               Request, Page, Phone, Money, MapEmbed, Youtube
├── templates/                 layout/ · home/ · project/ · card/ · content/ · block/ (khối builder)
├── framework-customizations/  khối riêng và phần ghi đè cho Unyson
├── assets/                    css/ · js/ · vendor/ (PhotoSwipe, Pannellum, unyson/layout.css) · img/demo/
└── docs/ · prototype/ · tools/   không lên server
```

---

## 3. Dữ liệu

### 3.1 Khoá meta của `thiet_ke` (hằng số trong `Content\Meta`)
| Khoá | Nội dung |
|---|---|
| `_nha88_du_an` | ID dự án |
| `_nha88_hien_trang` | ID ảnh mặt bằng hiện trạng, chung cho mọi phong cách |
| `_nha88_phuong_an` | Mỗi phong cách một dòng: `phong_cach`, `anh_3d`, `mat_bang`, `anh_360`, `videos`, `tho_gia`, `tho_mo_ta`, `go_gia`, `go_mo_ta` |

- `Model\Design` đọc meta một lần, `Model\Variant` dựng từ một dòng của `_nha88_phuong_an`. Phương án xếp theo tên phong cách.
- Repository nạp trước cache ảnh cho cả trang, không để mỗi ảnh một truy vấn.
- Tìm dự án không dấu so bằng PHP vì MySQL không coi "đ" là "d".
- `Content\Upgrade` chuyển dữ liệu cấu trúc cũ ở lượt truy cập đầu sau deploy; khoá cũ giữ nguyên.
- Phong cách đang có loại căn hộ dùng thì không xoá được (`Admin\StyleGuard`).

### 3.2 Cài đặt theme
Một option `nha88_settings`, trang `Admin\SettingsPage`, các tab: Thông tin chung, Form và email nhận, Nút hỗ trợ, Mã chèn. Giá trị mặc định ở `Core\Settings`.

### 3.3 Ô nhập trong quản trị (`Admin\Field`)
Mỗi loại ô là một class có `input()` và `sanitize()`. `Admin\MetaBox\MetaBox` lo nonce, quyền, lưu; lớp con chỉ khai báo danh sách ô.

---

## 4. Form (`Lead\*`)
Dùng chung cho đăng ký thi công và đặt lịch hẹn (ô ẩn `type=dat-lich`).
```
POST /wp-json/nha88/v1/leads
  → SpamGuard::is_bot()           ô honeypot có giá trị: trả "thành công" giả, không lưu
  → SpamGuard::is_rate_limited()  tối đa 20 lần mỗi giờ mỗi IP, đếm lại mỗi giờ
  → LeadRequest::from_rest()      kiểm tra SĐT, làm sạch; tên dự án, loại căn, phong cách server tự lấy theo ID
  → SpamGuard::is_duplicate()     cùng SĐT và nội dung trong 5 phút: không lưu thêm
  → LeadRepository::insert()      bảng {prefix}nha88_leads
  → LeadMailer::send()            gửi các email trong Cài đặt theme
  → do_action( 'nha88/lead/created', $id, $lead )   chỗ nối Zalo, Telegram, CRM
```
Không dùng nonce vì trang có thể được cache. Không dùng reCAPTCHA (anh Sơn chốt 21/12/2026). Danh sách khách và file CSV chỉ quản trị viên xem được.

---

## 5. Dữ liệu mẫu
- Nha88 > Dữ liệu mẫu, hoặc `wp nha88 demo import` / `remove`: 16 dự án, 52 loại căn hộ, 3 phong cách, 51 ảnh trong `assets/img/demo/`.
- Mọi mục tạo ra có meta `_nha88_demo = 1`. Nhập lại chỉ thêm mục còn thiếu, không sửa bài đã có.
- Xoá thì giữ lại bài đã được lưu lại sau khi nhập, dự án còn loại căn hộ thật, ảnh và phong cách đang dùng, phong cách đã đổi tên.
- Nhập lên web thật chỉ làm khi anh bảo.

---

## 6. Kiểm tra code tự động
GitHub Actions (`.github/workflows/kiem-tra.yml`) chạy ở mỗi PR và khi `main` đổi: cú pháp PHP 8.1 và 8.5, cú pháp JS, PHPStan mức 5, quy tắc bảo mật của WordPress Coding Standards. Chạy trên máy:
```
composer install --working-dir=tools/ci
tools/ci/vendor/bin/phpstan analyse -c tools/ci/phpstan.neon --memory-limit=1G
tools/ci/vendor/bin/phpcs --standard=tools/ci/phpcs.xml
```

---

## 9. Page builder Unyson cho trang chủ và trang tĩnh (đang chạy trên web từ 25/12/2026)

Dùng page builder của plugin Unyson, bản anh Sơn đang phát triển tiếp ở [homevietdesign-ai/unyson](https://github.com/homevietdesign-ai/unyson). Phạm vi chốt tạm: **trang chủ và các trang tĩnh**. `du_an`, `thiet_ke`, Cài đặt theme và form giữ nguyên, không chuyển sang Unyson. Phần còn lại của theme không dùng Unyson.

### 9.1 Kết quả kiểm tra bản 2.8.4
Chạy thử với WordPress 6.9, PHP 8.5.14 và theme trên `main`.

| Hạng mục | Kết quả |
|---|---|
| Kéo khối, đăng trang, xem ngoài web | Chạy được, không lỗi JS, log không có cảnh báo PHP nào của Unyson |
| Trình soạn thảo khối của WordPress | Bấm "Unyson Builder" là builder thay chỗ các khối, không cần tắt trình soạn thảo |
| Bảo mật | WordPress.org đóng bản gốc 2.7.31 từ 11/10/2023 vì lỗi bảo mật. Bản 2.7.32 trong repo này đã sửa XSS, CSRF và thêm kiểm tra quyền, nonce cho ajax (theo changelog và commit `3173dad`; chưa kiểm định bảo mật độc lập) |
| Cập nhật | Plugin tự cập nhật từ GitHub Releases, không theo WordPress.org |
| Trang chủ | Trước đây `front-page.php` không in nội dung trang; đã sửa ở mục 9.2 |
| Giao diện khối | Mặc định của Unyson là tông sáng, khối Section kéo theo jQuery và 4 file JS cho nền video; đã đổi ở mục 9.3 |

### 9.2 Cách ghép vào theme
- Unyson cài dạng **plugin**, không chép vào theme. Theme yêu cầu bản từ 2.8.8 (có khung CSS cho theme, mục 9.5).
- Theme chỉ thêm `framework-customizations/` (vị trí Unyson quy định): manifest khai báo `page-builder`, các khối riêng của Nha88 và phần ghi đè. Các file này theo cách đặt tên của Unyson nên không theo PSR-4; phần xử lý vẫn nằm trong `src/`.
- Service `Nha88\Builder\PageBuilder`: cho biết trang có dựng bằng builder không, ẩn khối không dùng (`fw_ext_shortcodes_disable_shortcodes`), nạp `assets/css/builder.css`, nhắc trong quản trị khi Unyson quá cũ hoặc chưa bật Page Builder. Builder chỉ bật cho Trang (mặc định của Unyson).
- Unyson chỉ mở phiên PHP (`session_start`) trong quản trị: theme trả `false` cho filter `fw_use_sessions` ở ngoài web để trang lưu cache được. Vì vậy ngoài web không dùng form của Unyson (`FW_Form`), form của theme không cần phiên.
- `views/view.php` của khối chỉ gọi `Template::partial( 'block/…' )`; HTML nằm trong `templates/block/`.
- **Trang chủ:** khi đã chọn một Trang làm trang chủ và trang đó dựng bằng builder thì in nội dung trang; còn lại giữ trang chủ hiện tại. `?tim=` và `?trang=` vẫn chạy.
- **Trang tĩnh:** trang dựng bằng builder in toàn chiều rộng (`templates/layout/builder-page.php`), không bọc trong khung hẹp; trang thường giữ như cũ. Trang chưa có khối nào là H1 thì tự hiện phần đầu trang với tên trang.
- **Tắt hoặc gỡ plugin:** web không lỗi, trang chủ tự về bố cục hiện tại, trang tĩnh còn hiện nội dung đã lưu nhưng mất kiểu dáng khối.

### 9.3 Các khối
| Nhóm | Khối | Việc cần làm |
|---|---|---|
| Có sẵn, đổi giao diện theo tông tối | Section, cột, Special Heading, Text Block, Button, Divider, Image, Image Gallery, Image Carousel, Video, Accordion (hỏi đáp), Tabs, Icon Box, Icon List, Testimonials, Counter, Pricing Table, Call To Action | CSS dùng biến màu của theme; Section chỉ nạp jQuery khi có nền video; Accordion và Testimonials viết lại không cần JS; Image tự rộng bằng cột; Call To Action chưa nhập đường dẫn thì nút mở popup đặt lịch |
| Khối riêng Nha88 | **Ô tìm và lưới dự án** | Dùng lại `templates/home/projects.php` |
| | **Banner** | Ảnh nền, tiêu đề, mô tả, nút |
| | **Nút đặt lịch hẹn** | Mở popup đặt lịch đang có |
| | **Liên hệ và bản đồ** | Lấy từ Cài đặt theme |
| Ẩn | Calendar, Table, Team Member, Widget Area, Map, Notification, Icon, Countdown, Progress Bars, Social Icons, Posts Grid | Chỉ ẩn trong trang quản trị, trang đã lỡ dùng vẫn hiển thị. Bật lại được khi cần |

Chỉ còn khối Tabs và Section có nền video cần jQuery, chỉ ở trang có dùng. Đây là ngoại lệ với quy ước "không jQuery"; phần theme tự viết vẫn dùng JS thuần.

### 9.4 Khi đưa lên web
1. Gộp PR, deploy theme.
2. Vào menu Unyson, bật **Page Builder** nếu chưa bật (cài plugin sau khi đã kích hoạt theme thì Unyson không tự bật).
3. Cài đặt > Đọc: chọn một Trang làm trang chủ. Mở trang đó, bấm **Unyson Builder** rồi kéo khối. Các khối của Nha88 nằm ở tab "Nha88". Chưa dựng, hoặc đã bật builder mà chưa có khối nào, thì trang chủ vẫn như hiện tại.

### 9.5 Khung CSS theo Unyson (26/12/2026)
Khung, lưới và mốc màn hình của cả theme lấy từ `layout.css` của Unyson 2.8.8 (`add_theme_support( 'unyson-layout' )`, xem `docs/layout.md` trong repo Unyson). Theme không tự viết container hay lưới cột nữa.

- **Class dùng trong template:** `fw-container` (thêm `fw-container-narrow` cho bài viết, trang chữ), `fw-grid` + `fw-grid-{mốc}-{số cột}` hoặc `fw-span-{mốc}-{1..12}`, `fw-with-sidebar`.
- **Mốc màn hình:** xs 576, sm 768, md 992, lg 1200, xl 1400. Dưới 768px là điện thoại. CSS và JS của theme dùng đúng các mốc này (`max-width: 767.98px`, `991.98px`).
- **Đổi kích thước một chỗ:** biến `--fw-*` ở `:root` trong `main.css`, page builder ăn theo. Theme chỉ đặt `--fw-container-width` (90% màn hình, từ 1280 tới 1920px) và `--fw-container-narrow` (860px); khe cột 30px, lề hai bên 15px theo mặc định của Unyson.
- **Tắt plugin hoặc plugin cũ hơn 2.8.8:** `Core\Assets` nạp bản chép nguyên `assets/vendor/unyson/layout.css`. Khi Unyson đổi file này thì chép lại, không sửa tay.
- **Khi đưa lên web:** cập nhật plugin Unyson lên 2.8.8 **trước**, rồi mới deploy theme. Với bản cũ, trang dựng bằng builder bị thu về khung 1170px.
