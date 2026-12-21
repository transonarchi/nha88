# Theme Nha88: phân tích chức năng và kiến trúc code mới

> Phiên bản 0.2 · 21/12/2026 · Trạng thái: **bản nháp chờ anh Sơn duyệt** (chưa code)
> Đi kèm `docs/THIET-KE.md` v0.3 (mô hình nội dung, bố cục) và bản dựng tĩnh `prototype/`.
> Tài liệu này **thay mục 3 "Áp vào theme hiện có"** của THIET-KE.md: không vá theme Home Việt V2 nữa mà viết lại theme mới tên **Nha88**, namespace PHP `Nha88`, hướng OOP.
> Thay đổi so với 0.1: anh đã chọn **giữ Unyson cho trường nhập và Cài đặt theme**; vẫn bỏ page builder và toàn bộ shortcode cũ.

---

## 1. Hiện trạng theme cũ

| Hạng mục | Theme Home Việt V2 hiện có | Ghi chú |
|---|---|---|
| Số file | ~2.600 file, ~50 MB | `libs/` 32 MB, `unyson/` 13 MB, `framework-customizations/` 4 MB |
| Khung | Unyson 2.7.31 nhúng trong theme + page builder + 65 shortcode | Unyson đã ngừng phát triển; server chạy **PHP 8.5** |
| Loại bài | 12 CPT: interior, construction, furniture, sofa, giường, bàn ăn, project, cproject, portfolio, townhouse, seo_post, interior_part | **Không loại nào dùng cho nha88** |
| Code PHP | 33 class trong `inc/` + 26 class admin, nạp bằng `include_once` thủ công, mỗi class là singleton | Không autoload, phụ thuộc chéo qua hàm toàn cục |
| JS/CSS | jQuery, Bootstrap, Owl, Slick, Swiper, Three.js, PhotoSwipe, Isotope, Select2… | Prototype chỉ cần JS thuần ~460 dòng |
| Tích hợp | FB Conversion API, đơn hàng, khảo sát, link popup, FileBird, CF7, WP Statistics, Duplicate Post, TikTok… | Ngoài phạm vi nha88 |

nha88.com hiện chạy theme `ipsum`, **chưa có dữ liệu** của theme cũ, nên không cần chuyển dữ liệu: theme mới bắt đầu sạch.

---

## 2. Phân tích chức năng theo bản dựng tĩnh

### 2.1 Dữ liệu (từ `prototype/assets/js/data.js`)
| Prototype | WordPress | Nguồn |
|---|---|---|
| `SITE.projects` | CPT `du_an` | Quản trị viên nhập |
| `SITE.designs` | CPT `thiet_ke` | Quản trị viên nhập |
| `SITE.styles` | taxonomy `phong_cach` (có ảnh đại diện + mô tả) | Term + Unyson taxonomy options `anh` |
| `bedrooms` (0–3) | taxonomy `loai_can` (Studio, 1PN, 2PN, 3PN, 4PN) | Xem câu hỏi Q2 |
| `kind` mau/thuc-te | meta `loai` | |
| `rooms[]` (tên + ảnh) | meta `cac_phong` (lặp: tên phòng + danh sách ID ảnh) | |
| `testimonials` | Cài đặt theme > Trang chủ (danh sách lặp) | |
| `packages` | Cài đặt theme > Báo giá (danh sách lặp: tên, ghi chú, giá min/max /m²) | |
| `brand` | Cài đặt theme > Thông tin chung (tên, khẩu hiệu, hotline, Zalo, email, địa chỉ) | |

### 2.2 Chức năng từng trang
| # | Trang | Chức năng | Xử lý ở đâu |
|---|---|---|---|
| F1 | Khung chung | Header dính, menu (5 mục), hotline, nút "Nhận tư vấn"; menu mobile; footer 4 cột (dự án, phong cách, liên hệ); thanh đáy mobile Gọi/Zalo/Báo giá | Server (menu WP + Cài đặt); JS: mở menu |
| F2 | Form tư vấn | Họ tên, SĐT*, Dự án, Tòa/mã căn, ngữ cảnh ẩn; 4 biến thể (modal, trang chủ, dự án gọn, báo giá); trạng thái gửi thành công | 1 template part + REST |
| F3 | Modal tư vấn | Mở từ mọi nút `data-open-form`, hiện "Bạn đang quan tâm: …", tự điền dự án/tòa của trang | JS |
| F4 | Lightbox | Xem ảnh lớn, trước/sau, Esc để đóng | JS |
| F5 | Trang chủ | Hero + ô tìm **Dự án ▸ Tòa** (tòa nạp theo dự án) + số liệu; dự án nổi bật; 8 phương án mới (loại mẫu); phong cách; quy trình 5 bước; 3 công trình thực tế; ý kiến khách; khối form | Server render; JS: đổi danh sách tòa |
| F6 | Danh sách dự án | Lọc theo khu vực (chip), tìm theo tên, đếm số dự án | Server render tất cả (ít dự án), JS lọc tức thì; không JS vẫn xem đủ |
| F7 | Chi tiết dự án | Ảnh + tên + phân khu + 4 số liệu (khu vực, bàn giao, số tòa, số phương án); **tab tòa** có đếm, sắp tự nhiên, tab "Khác"; lọc nhanh loại căn trong tòa; `?toa=` chia sẻ được; "Chưa thấy căn của bạn?"; giới thiệu + form gọn; dự án khác | Server gom theo tòa, render đủ các tab; JS chuyển tab + lọc + cập nhật URL. Không JS: tab là link `?toa=` |
| F8 | Thư viện thiết kế | Lọc dự án → tòa, phong cách, loại căn, loại ảnh; sắp theo diện tích; đếm; ghi bộ lọc lên URL; "Công trình thực tế" = `?loai=thuc-te`; `/phong-cach/{slug}/` dùng chung; bộ lọc mobile | **Lọc phía server** (`WP_Query`) + phân trang; bộ lọc là form GET, JS chỉ tự gửi khi đổi |
| F9 | Chi tiết thiết kế | Breadcrumb Dự án ▸ Tòa ▸ Thiết kế; ảnh lớn theo **tab phòng**, ảnh nhỏ, lightbox toàn bộ ảnh; bảng thông tin dính (dự án, tòa, mã căn, loại căn + m², phong cách, loại ảnh), ngân sách, ý tưởng; mặt bằng; chi tiết từng không gian; nút báo giá mang ngữ cảnh; Zalo; "Phương án khác tại tòa này"; "Cùng phong cách" | Server; JS: gallery |
| F10 | Báo giá | Chọn dự án → tòa, nhập m², chọn gói → khoảng chi phí tức thì; form nhận báo giá (gửi kèm số liệu ước tính); khối liên hệ | Server render gói; JS tính |
| F11 | Cẩm nang | Bài viết (Post) — chưa có trong prototype | Template tối giản cùng tông |

### 2.3 Điểm cần đổi so với prototype khi lên WordPress
- **Ghi chú từng phòng** (`roomNote()` trong prototype là câu tự sinh) → thành ô **mô tả** trong mỗi phòng của `cac_phong`.
- **Mặt bằng** (prototype chọn SVG theo số phòng) → ảnh upload riêng của từng thiết kế.
- Danh sách tòa trong ô tìm trang chủ và trang báo giá → nạp sẵn dạng JSON nhỏ `{du_an_id: [tòa…]}` in trong trang (ít dữ liệu, không cần gọi API).
- Form không còn chỉ hiện thông báo: gửi REST thật, có chống spam (mục 5).

---

## 3. Định hướng kỹ thuật

1. **Giữ Unyson, chỉ phần options** (anh đã chốt). Trường của `du_an`, `thiet_ke`, term `phong_cach` và trang Cài đặt theme khai báo bằng Unyson options trong `framework-customizations/theme/options/`. **Bỏ** hai extension `builder` và `shortcodes` (page builder + 65 shortcode). Trang chủ là template cố định `front-page.php` theo đúng prototype, nội dung chữ/ảnh lấy từ Cài đặt theme.
   - Code theme **không gọi thẳng** `fw_get_db_*` rải rác: mọi lần đọc đi qua một lớp `Nha88\Unyson\Options`, để sau này đổi/bỏ Unyson chỉ sửa một chỗ.
   - Trường cần **lọc/sắp xếp** (dự án, tòa, diện tích, loại ảnh, nổi bật) khai `fw-storage` kiểu `post-meta` để Unyson lưu thêm thành meta riêng (`_nha88_*`), `WP_Query` truy vấn được. Trường chỉ để hiển thị (các phòng, mặt bằng…) để Unyson lưu mặc định.
   - Bước 1 sẽ kiểm tra Unyson 2.7.31 trên PHP 8.5; lỗi tương thích nào sửa ngay trong bản Unyson nhúng (ghi chú lại các chỗ đã vá).
2. **PHP ≥ 8.1**, `declare(strict_types=1)`, class `final`, kiểu dữ liệu đầy đủ. Chạy tốt trên PHP 8.5 của server.
3. **Autoload PSR-4** tự viết (~20 dòng) cho `Nha88\` → `src/`. Không cần Composer trên server (deploy bằng `git archive` vẫn giữ nguyên).
4. **Không singleton, không hàm toàn cục.** Một lớp `Theme` khởi tạo danh sách service; mỗi service tự đăng ký hook trong `register()`.
5. **Tách lớp**: dữ liệu (Model + Repository) / xử lý (Service) / hiển thị (template PHP thuần, chỉ gọi hàm in). Template không chứa `WP_Query`.
6. **JS thuần, không jQuery, không thư viện ngoài.** CSS lấy từ `prototype/assets/css/style.css` (biến `:root`). Chỉ nạp JS của trang nào ở trang đó.
7. Lọc, đếm, gom tòa đều làm phía server để **SEO và link chia sẻ** chạy đúng khi chưa có JS; JS chỉ làm mượt.

---

## 4. Cấu trúc thư mục

```
nha88/                              (thư mục theme trên server giữ nguyên: wp-content/themes/nha88)
├── style.css                       Theme Name: Nha88 · Text Domain: nha88 · Requires PHP: 8.1
├── functions.php                   hằng số + autoload + (new Nha88\Theme())->boot()
├── screenshot.png
│
├── src/                            PHP, namespace Nha88\ (PSR-4)
│   ├── Autoloader.php
│   ├── Theme.php                   danh sách service, gọi register()
│   ├── Contracts/
│   │   ├── Service.php             interface: register(): void
│   │   └── Conditional.php         interface: static is_needed(): bool (vd. chỉ trong admin)
│   ├── Core/
│   │   ├── Setup.php               theme support, menu, cỡ ảnh, tắt phần thừa (emoji, oEmbed…)
│   │   ├── Assets.php              nạp CSS/JS theo trang, version theo filemtime, reCAPTCHA tải lười
│   │   └── Rewrite.php             flush rewrite một lần khi đổi phiên bản / kích hoạt theme
│   ├── Unyson/
│   │   ├── Loader.php              nạp unyson/framework, tắt extension, ẩn thông báo thừa, CSS admin
│   │   ├── Options.php             lớp đọc duy nhất: post(), term(), setting() + giá trị mặc định
│   │   ├── Settings.php            đọc Cài đặt theme theo tên (hotline(), zalo(), packages()…)
│   │   └── Choices.php             danh sách chọn cho options (vd. projects() cho ô Dự án)
│   ├── Content/
│   │   ├── PostType/Project.php    đăng ký du_an (/du-an/)
│   │   ├── PostType/Design.php     đăng ký thiet_ke (/thiet-ke/)
│   │   ├── Taxonomy/Style.php      phong_cach (/phong-cach/) + ảnh đại diện term
│   │   ├── Taxonomy/UnitType.php   loai_can + thứ tự sắp xếp, tạo sẵn Studio/1PN/2PN/3PN/4PN
│   │   └── Meta.php                tên khoá meta dùng chung (hằng số), đăng ký register_post_meta
│   ├── Model/
│   │   ├── Project.php             bọc WP_Post: subzone(), address(), region(), handover(), featured()…
│   │   ├── Design.php              project(), tower(), unit_code(), area(), budget(), rooms(), floor_plan(), kind()…
│   │   └── Room.php                tên, mô tả, danh sách ID ảnh
│   ├── Repository/
│   │   ├── ProjectRepository.php   featured(), all(), regions(), find()
│   │   └── DesignRepository.php    latest(), real_works(), by_project_grouped_by_tower(),
│   │                               same_tower(), same_style(), towers_map() (có cache, xoá khi lưu bài)
│   ├── Query/
│   │   ├── DesignFilter.php        đọc ?du-an&toa&phong-cach&loai-can&loai&sap-xep → tham số WP_Query
│   │   ├── DesignArchiveQuery.php  pre_get_posts cho /thiet-ke/ và /phong-cach/{slug}/
│   │   └── TowerSorter.php         sắp tự nhiên S1.01 < S1.03 < S1.10, "Khác" cuối
│   ├── Lead/
│   │   ├── LeadController.php      REST POST nha88/v1/leads
│   │   ├── LeadRequest.php         kiểm tra + làm sạch dữ liệu vào
│   │   ├── SpamGuard.php           honeypot, giới hạn theo IP, chống gửi trùng
│   │   ├── Recaptcha.php           xác minh token v3 (score, action)
│   │   ├── LeadRepository.php      bảng {prefix}nha88_leads, tạo/nâng cấp bằng dbDelta
│   │   └── LeadMailer.php          gửi mail (qua WP Mail SMTP đang có) + do_action('nha88/lead/created')
│   ├── Admin/
│   │   ├── Columns.php             cột quản trị (dự án, tòa, loại căn, ảnh) + lọc theo dự án/tòa
│   │   ├── DesignValidator.php     bắt buộc chọn dự án, chuẩn hoá tên tòa khi lưu (bỏ khoảng trắng thừa)
│   │   ├── LeadsPage.php           menu "Yêu cầu tư vấn"
│   │   └── LeadListTable.php       WP_List_Table: tìm, lọc, xuất CSV
│   ├── Frontend/
│   │   ├── Template.php            partial($name, $args) – bọc get_template_part có tham số
│   │   ├── Breadcrumbs.php
│   │   ├── Seo.php                 title, meta description, Open Graph, JSON-LD (Breadcrumb, ItemList)
│   │   ├── Menu.php                vị trí menu + walker đơn giản theo class của prototype
│   │   └── Icons.php               SVG icon (phone, chat, doc, mail, pin) như prototype
│   └── Support/
│       ├── Phone.php               chuẩn hoá SĐT VN
│       ├── Money.php               định dạng "260 triệu", "1,2 tỷ"
│       └── Request.php             IP khách (sau proxy/LiteSpeed), UTM, referrer
│
├── unyson/framework/               Unyson 2.7.31 nhúng sẵn, XOÁ extensions/builder và extensions/shortcodes
├── framework-customizations/
│   └── theme/
│       ├── manifest.php · config.php
│       └── options/
│           ├── settings.php        Cài đặt theme (các tab ở mục 5.7)
│           ├── posts/du_an.php · posts/thiet_ke.php
│           └── taxonomies/phong_cach.php
│
├── templates/                      template part (không chứa truy vấn)
│   ├── layout/   header-bar.php · footer-main.php · mobile-bar.php · consult-modal.php · lightbox.php · breadcrumbs.php
│   ├── card/     project.php · design.php
│   ├── form/     consult.php       (biến thể: modal | home | compact | quote)
│   ├── home/     hero-finder.php · featured-projects.php · latest-designs.php · styles.php · process.php · real-works.php · testimonials.php · cta-form.php
│   ├── project/  hero.php · tower-tabs.php · notice.php · intro.php
│   ├── design/   gallery.php · specs-sidebar.php · floor-plan.php · rooms.php · related.php
│   ├── library/  filters.php · grid.php
│   └── quote/    calculator.php · contact.php
│
├── header.php · footer.php
├── front-page.php                  F5
├── archive-du_an.php               F6
├── single-du_an.php                F7
├── archive-thiet_ke.php            F8 (cả ?loai=thuc-te)
├── taxonomy-phong_cach.php         F8 (gọi lại archive-thiet_ke)
├── single-thiet_ke.php             F9
├── page-templates/bao-gia.php      F10 (Template Name: Báo giá)
├── index.php · single.php · page.php · archive.php · search.php · 404.php   F11 + mặc định
│
├── assets/
│   ├── css/  main.css (từ prototype) · admin.css
│   ├── js/   main.js (menu, modal, form, lightbox) · project.js · library.js · design.js · quote.js · home.js
│   └── img/  logo, icon
│
├── docs/ · prototype/ · tools/     không deploy (export-ignore, giữ như hiện tại)
└── composer.json (chỉ dev)         PHPCS (WordPress Coding Standards) + PHPStan; không deploy
```

Code theme khoảng **70 file**, cộng phần lõi Unyson (~13 MB, không tính 2 extension bị xoá), thay cho ~2.600 file / 50 MB.

---

## 5. Các class chính

### 5.1 Khởi động
```php
// functions.php
define( 'NHA88_VERSION', '1.0.0' );
define( 'NHA88_DIR', get_template_directory() );
define( 'NHA88_URI', get_template_directory_uri() );

require NHA88_DIR . '/src/Autoloader.php';
Nha88\Autoloader::register( 'Nha88\\', NHA88_DIR . '/src' );

( new Nha88\Theme() )->boot();
```
```php
// src/Theme.php
final class Theme {
	private const SERVICES = [
		Unyson\Loader::class,
		Core\Setup::class, Core\Assets::class, Core\Rewrite::class,
		Content\PostType\Project::class, Content\PostType\Design::class,
		Content\Taxonomy\Style::class, Content\Taxonomy\UnitType::class, Content\Meta::class,
		Query\DesignArchiveQuery::class,
		Lead\LeadController::class,
		Frontend\Seo::class, Frontend\Menu::class,
		Admin\Columns::class, Admin\DesignValidator::class, Admin\LeadsPage::class,
	];

	public function boot(): void {
		foreach ( self::SERVICES as $class ) {
			if ( is_subclass_of( $class, Contracts\Conditional::class ) && ! $class::is_needed() ) {
				continue; // vd. Admin\* chỉ chạy khi is_admin()
			}
			( new $class() )->register();
		}
	}
}
```

### 5.2 Model và Repository
- `Model\Design::from( $post )` đọc options **một lần** qua `Unyson\Options::post()`, trả giá trị đã có kiểu: `area(): ?float`, `tower(): string` (trống thì "Khác"), `rooms(): Room[]`, `project(): ?Project`, `unit_type(): ?\WP_Term`.
- Template chỉ nhận Model: `Template::partial( 'card/design', [ 'design' => $design, 'hide_project' => true ] )`.
- `DesignRepository::by_project_grouped_by_tower( $project_id )` trả `[ 'S1.03' => Design[], … ]` đã sắp bằng `TowerSorter`, dùng cho tab tòa và số liệu "Tòa có thiết kế".
- `towers_map()` (dự án → danh sách tòa) lưu cache transient, xoá khi lưu/xoá một `thiet_ke`.
- Ảnh: nạp trước cache attachment cho cả trang (giữ ý tưởng `Performance::prime_gallery_attachments` của theme cũ) để không truy vấn từng ảnh.

### 5.3 Trường dữ liệu và cách lưu
Cột "Meta riêng" là các trường khai `'fw-storage' => [ 'type' => 'post-meta', 'post-meta' => '_nha88_…' ]` để truy vấn được; trường còn lại Unyson lưu chung trong `fw_options`.

| Loại | Khoá (meta riêng / option Unyson) | Kiểu lưu |
|---|---|---|
| du_an | `phan_khu`, `dia_chi`, `ban_giao` (option) · `_nha88_khu_vuc` (meta, để lọc) | chuỗi |
| du_an | `_nha88_noi_bat` | 0/1 |
| thiet_ke | `_nha88_du_an` | ID bài (số) — dùng `meta_query` |
| thiet_ke | `_nha88_toa` (meta) · `ma_can`, `ngan_sach`, `video` (option) | chuỗi |
| thiet_ke | `_nha88_dien_tich` | số thập phân (sắp xếp `meta_value_num`) |
| thiet_ke | `_nha88_loai` | `mau` / `thuc-te` |
| thiet_ke | `mat_bang` (option, `upload`) | ảnh |
| thiet_ke | `cac_phong` (option, `addable-popup`: `ten_phong`, `mo_ta`, `anh` multi-upload) | danh sách phòng |
| phong_cach (term) | `anh`, `mo_ta_ngan` (Unyson taxonomy options) | ảnh, chuỗi |
| loai_can (term) | thứ tự theo slug cố định Studio → 4PN trong `UnitType` | |

### 5.4 Lọc thư viện (`Query\DesignFilter`)
| Tham số URL | Ý nghĩa | Áp vào WP_Query |
|---|---|---|
| `du-an` | slug dự án | đổi slug → ID, `meta_query _nha88_du_an` |
| `toa` | tên tòa (chỉ khi có `du-an`) | `meta_query _nha88_toa` |
| `phong-cach` | slug, hoặc lấy từ `/phong-cach/{slug}/` | `tax_query` |
| `loai-can` | slug: `studio`, `1pn`… | `tax_query` |
| `loai` | `mau` / `thuc-te` | `meta_query _nha88_loai` |
| `sap-xep` | `moi` (mặc định), `dien-tich-tang`, `dien-tich-giam` | `orderby` |

Giá trị lạ bị bỏ qua (không báo lỗi). Trang có lọc thêm `noindex, follow` để Google chỉ lập chỉ mục trang gốc và trang phong cách.

### 5.5 Form tư vấn (`Lead\*`)
Theo luồng module Nhà phố đã chạy ổn, viết lại thành các class nhỏ:
```
POST /wp-json/nha88/v1/leads
  { name, phone, project_id|"khac", unit, design_id, context, page_url, estimate, website (honeypot), token }

LeadController::create()
  → SpamGuard::is_bot()          ô honeypot có giá trị → trả "thành công" giả, không lưu
  → Recaptcha::verify(token, 'lead', 0.5)   chưa cấu hình key → từ chối + cảnh báo trong admin
  → SpamGuard::rate_limited(ip)  tối đa 5 lần/giờ/IP (transient)
  → LeadRequest::from()          SĐT VN hợp lệ, cắt độ dài, tên dự án/thiết kế server tự lấy theo ID
  → SpamGuard::is_duplicate()    cùng SĐT + cùng ngữ cảnh trong 5 phút → không lưu thêm
  → LeadRepository::insert()     lưu bảng nha88_leads (IP, UTM, referrer, user agent, trạng thái mail)
  → LeadMailer::send()           gửi tới danh sách email trong Cài đặt
  → do_action( 'nha88/lead/created', $lead_id, $lead )   chỗ nối Zalo/Telegram sau này
```
Không dùng nonce vì trang công khai có cache (lý do giống theme cũ). reCAPTCHA chỉ tải khi khách chạm vào form (giữ kỹ thuật tải lười của `Assets::recaptcha_lazy_js`). Key reCAPTCHA nhập trong Cài đặt theme (theme cũ lấy từ plugin CF7, nha88 không có CF7).

### 5.6 Trường quản trị (Unyson options)
`framework-customizations/theme/options/posts/thiet_ke.php` khai báo đúng các trường ở THIET-KE.md mục 1.2 (bỏ `so_phong_ngu`, xem Q2), thêm `mo_ta` cho từng phòng:
```php
$options = [
	'thong_tin' => [ 'type' => 'box', 'title' => 'Thông tin thiết kế', 'options' => [
		'du_an'     => [ 'type' => 'select', 'label' => 'Dự án *', 'choices' => Nha88\Unyson\Choices::projects(),
		                 'fw-storage' => [ 'type' => 'post-meta', 'post-meta' => '_nha88_du_an' ] ],
		'toa'       => [ 'type' => 'text', 'label' => 'Tòa', 'desc' => 'Viết giống nhau trong cùng dự án, vd. S1.03',
		                 'fw-storage' => [ 'type' => 'post-meta', 'post-meta' => '_nha88_toa' ] ],
		'dien_tich' => [ 'type' => 'text', 'label' => 'Diện tích (m²)',
		                 'fw-storage' => [ 'type' => 'post-meta', 'post-meta' => '_nha88_dien_tich' ] ],
		'loai'      => [ 'type' => 'radio', 'label' => 'Loại ảnh', 'value' => 'mau',
		                 'choices' => [ 'mau' => 'Phối cảnh 3D', 'thuc-te' => 'Ảnh thực tế' ],
		                 'fw-storage' => [ 'type' => 'post-meta', 'post-meta' => '_nha88_loai' ] ],
		'ma_can' => [ 'type' => 'text', 'label' => 'Mã căn' ],
		'ngan_sach' => [ 'type' => 'text', 'label' => 'Ngân sách' ],
		'mat_bang' => [ 'type' => 'upload', 'label' => 'Mặt bằng bố trí' ],
		'video' => [ 'type' => 'text', 'label' => 'Video YouTube' ],
	] ],
	'phong' => [ 'type' => 'box', 'title' => 'Ảnh theo phòng', 'options' => [
		'cac_phong' => [ 'type' => 'addable-popup', 'template' => '{{- ten_phong }}', 'popup-options' => [
			'ten_phong' => [ 'type' => 'text', 'label' => 'Tên phòng' ],
			'mo_ta'     => [ 'type' => 'textarea', 'label' => 'Mô tả' ],
			'anh'       => [ 'type' => 'multi-upload', 'label' => 'Ảnh', 'images_only' => true ],
		] ],
	] ],
];
```
`Admin\DesignValidator` (hook `save_post_thiet_ke`, chạy sau Unyson) chuẩn hoá tên tòa (cắt khoảng trắng, viết hoa) để "s1.03 " và "S1.03" không tách thành 2 tab, và báo lỗi trong admin nếu chưa chọn dự án.

### 5.7 Cài đặt theme (Unyson `options/settings.php`, đọc qua `Unyson\Settings`)
| Tab | Nội dung |
|---|---|
| Thông tin chung | Tên thương hiệu, khẩu hiệu, logo, hotline, Zalo, email, địa chỉ, mạng xã hội |
| Trang chủ | Ảnh hero, tiêu đề, 3 số liệu, 5 bước quy trình, ý kiến khách hàng (lặp) |
| Báo giá | Các gói: tên, ghi chú, đơn giá min/max /m² (lặp) |
| Form & chống spam | Email nhận yêu cầu (nhiều), reCAPTCHA site/secret key, ngưỡng điểm, chữ nút/thông báo |
| Mã chèn | Mã `<head>` và cuối trang (Google Analytics, Pixel…) |

---

## 6. Giữ gì, bỏ gì từ theme cũ

| Giữ (viết lại theo cấu trúc mới) | Từ file cũ |
|---|---|
| Unyson (lõi framework + option types) cho trường nhập và Cài đặt theme; cách nạp và tuỳ biến option type | `unyson/`, `inc/unyson/class-unyson.php` |
| Luồng form: REST + honeypot + reCAPTCHA v3 + rate limit + chống trùng + lưu bảng + mail | `class-townhouse.php`, `class-townhouse-lead-store.php`, `admin/class-townhouse-lead-list-table.php` |
| Xác minh reCAPTCHA chặt (timeout, kiểm action, thiếu key thì từ chối) | `class-common.php::recaptcha_verify` |
| Lấy IP khách, nhận nguồn truy cập (UTM/referrer) | `class-common.php`, `class-townhouse.php::detect_source` |
| Tải reCAPTCHA lười | `class-assets.php::recaptcha_lazy_js` |
| Nạp trước cache ảnh | `class-performance.php` |
| Một số thiết lập: cho phép giao thức `zalo:`, tắt giới hạn ảnh lớn, cỡ ảnh | `class-setup.php` |
| Font Inter (thêm Lora cho tiêu đề) | `header.php` |

**Bỏ hoàn toàn**: extension `builder` và `shortcodes` của Unyson (page builder + 65 shortcode), các file options cũ trong `framework-customizations/` (giữ cấu trúc thư mục, viết file mới), 12 CPT cũ và toàn bộ template `*-loop.php`, `single-*.php`, `taxonomy-*.php`; đơn hàng/sản phẩm/báo giá sofa; khảo sát, link popup; FB Conversion API và tracking; tích hợp FileBird, CF7, WP Statistics, Duplicate Post, Post Type Converter, TikTok; `simplehtmldom`; toàn bộ `libs/` (Bootstrap, Owl, Slick, Swiper, Three.js, PhotoSwipe…); jQuery phía khách; 3 walker menu cũ. Lịch sử Git vẫn giữ code cũ nếu cần tra lại.

---

## 7. Kế hoạch code (sau khi anh duyệt)
Làm trên nhánh riêng, mỗi bước một PR nhỏ để anh xem; không deploy cho tới khi anh bảo.

| Bước | Nội dung | Kiểm tra |
|---|---|---|
| 1. Khung | Xoá theme cũ (giữ lõi Unyson); `style.css` (Nha88), `functions.php`, autoload, `Theme`, `Unyson\Loader`, `Setup`, `Assets`, header/footer, CSS từ prototype | Kích hoạt trên WordPress local, Unyson chạy trên PHP 8.5 không lỗi/cảnh báo |
| 2. Dữ liệu | CPT, taxonomy, Unyson options (du_an, thiet_ke, phong_cach), cột quản trị, Model, Repository | Nhập dữ liệu mẫu của prototype bằng WP-CLI |
| 3. Trang | Dự án (danh sách + chi tiết, tab tòa), Thiết kế (thư viện + lọc, chi tiết + gallery), Báo giá, Trang chủ, Cẩm nang, 404 | So từng trang với prototype ở 1440px và 390px (ảnh chụp) |
| 4. Form + Cài đặt | Lead\*, Cài đặt theme (Unyson settings), trang Yêu cầu tư vấn, mail | Gửi thử: thành công, honeypot, vượt giới hạn, trùng |
| 5. Hoàn thiện | SEO (title, OG, JSON-LD), noindex trang lọc, ảnh lazy/srcset, PHPCS + PHPStan sạch | |

Khối lượng ước tính khoảng 2–2,5 tuần làm việc, nằm trong kế hoạch 3–4 tuần của THIET-KE.md (gộp giai đoạn 1–4).

Lưu ý deploy: `tools/deploy.sh` hiện **không xoá file thừa** trên server. Lần deploy đầu (thư mục theme chưa có) không ảnh hưởng; về sau nên thêm tùy chọn dọn file đã xoá.

---

## 8. Câu hỏi cần anh chốt
| # | Câu hỏi | Đề xuất |
|---|---|---|
| Q1 | Có bỏ Unyson không? | **Đã chốt: giữ Unyson cho trường nhập và Cài đặt**, bỏ page builder + shortcode, trang chủ cố định theo prototype |
| Q2 | Loại căn chỉ dùng taxonomy `loai_can`, bỏ trường `so_phong_ngu`? | **Có**, một nguồn dữ liệu duy nhất, lọc và đếm dễ |
| Q3 | Yêu cầu tư vấn lưu bảng riêng (như Nhà phố) hay lưu thành loại bài ẩn? | **Bảng riêng**, giống module đã chạy, có xuất CSV |
| Q4 | Cẩm nang (blog) có cần trong bản đầu? | Có template đơn giản, chưa đưa lên menu |

Các câu 2–5 của THIET-KE.md (site riêng hay chung, công khai ngân sách, dự án đầu tiên, email nhận yêu cầu) vẫn mở; không chặn việc code khung.
