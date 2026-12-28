# Theme Nha88: phân tích chức năng và kiến trúc code mới

> Phiên bản 1.0 · 22/12/2026 · Theme đang chạy theo bản 0.3; **mục 0** là thay đổi cho bố cục mới, chưa code.
> Đi kèm `docs/THIET-KE.md` (mô hình nội dung, bố cục) và bản dựng tĩnh `prototype/`.
> Tài liệu này **thay mục 3 "Áp vào theme hiện có"** của THIET-KE.md: không vá theme Home Việt V2 nữa mà viết lại theme mới tên **Nha88**, namespace PHP `Nha88`, hướng OOP.
> Thay đổi: v0.2 giữ Unyson cho trường nhập; **v0.3 anh đã chốt bỏ hẳn Unyson** và các thư viện JS cũ, phần xem ảnh dùng **PhotoSwipe 5** (đã có sẵn trong theme cũ). Thêm mục 5.8: **dữ liệu mẫu giống bản tĩnh** dựng cùng lần code đầu.


---

## 0. Thay đổi theo bố cục 1.0 (22/12/2026)

`docs/THIET-KE.md` bản 1.0 thay bố cục cũ. Mục này **được ưu tiên** khi khác với các mục bên dưới; nguyên tắc code (OOP, tách lớp, không Unyson, không jQuery, bảo mật, form) giữ nguyên.

| Phần | Thay đổi |
|---|---|
| `Content\Meta` | `thiet_ke` có 3 khoá: `_nha88_du_an`, `_nha88_hien_trang` (mặt bằng hiện trạng, chung) và `_nha88_phuong_an` (lặp, mỗi phong cách một dòng: `phong_cach`, `anh_3d`, `mat_bang`, `anh_360`, `videos`, `tho_gia`, `tho_mo_ta`, `go_gia`, `go_mo_ta`) |
| `Content\Upgrade` | Chuyển dữ liệu một lần ở lượt truy cập đầu sau deploy: chép mặt bằng thiết kế, 3D, 360°, video, dự toán nhập chung trước đây vào mọi phong cách của loại căn, khoá cũ giữ nguyên (bản 2); chuyển ảnh ở khoá con `anh` sang `anh_3d` (bản 3) |
| `thiet_ke` | Đổi nhãn quản trị thành "Loại căn hộ", tắt trang riêng và trang danh sách |
| `phong_cach` | Giữ làm danh mục tên phong cách, tắt trang công khai. Bỏ `loai_can` |
| Trang chủ | `front-page.php` đọc `?tim=`, `?trang=`; server lọc và phân trang, JS chỉ làm tức thì |
| `single-du_an.php` | In các khối loại căn hộ, phân trang `?trang=`; ảnh tải khi cần |
| Cài đặt theme | Thêm thông tin công ty, mã nhúng bản đồ Google. Bỏ các tab Trang chủ, Báo giá cũ |
| Form | Dùng lại `Lead\*`, gửi kèm ID loại căn hộ và ID phong cách; tên phong cách do server tra, lưu ở cột `style_name` |
| Thư viện JS | Thêm **Pannellum 2.5.7** (`assets/vendor/pannellum/`, MIT), chỉ tải khi bấm 360°. PhotoSwipe nạp ở trang dự án |
| Bỏ | `archive-thiet_ke.php`, `single-thiet_ke.php`, `taxonomy-phong_cach.php`, `archive-du_an.php`, `page-templates/bao-gia.php` cùng template, JS và class chỉ phục vụ các trang đó; thêm lớp chuyển hướng 301 |
| Dữ liệu mẫu | Làm lại theo cấu trúc mới: 16 dự án, 52 loại căn hộ. Trước khi đổi trên web thật phải kiểm tra đã có dữ liệu thật chưa |

Đã code (22/12/2026), gộp trong một PR vì từng phần riêng lẻ sẽ làm hỏng web nếu deploy giữa chừng. Các file chính:

| Việc | File |
|---|---|
| Đọc `?tim=`, `?trang=` | `Support\Request`; kết quả phân trang là `Support\Page` |
| Tìm dự án không dấu | `Repository\ProjectRepository::search()` so bằng PHP vì MySQL không coi "đ" là "d" |
| Khối loại căn hộ | `Model\Design` (+ `Variant` là phương án theo phong cách, `Panorama`, `Video`, `Estimate`), `templates/project/*` |
| Ô nhập mới | `Admin\Field\TermSelect`, `Admin\Field\Money` |
| Ô soạn thảo gọn (TinyMCE teeny) | `Admin\Field\Editor`, in ra bằng `Settings::html()` |
| Bản đồ, YouTube | `Support\MapEmbed`, `Support\Youtube` |
| Chuyển hướng 301 | `Frontend\Redirects` |
| CSS, JS theo trang | `main.css` chung; `home`, `project` (css + js); `content.css`; `form.js` ở trang dự án và bài viết |
| Nút hỗ trợ, popup đặt lịch hẹn | `templates/layout/support.php`, `booking-popup.php`; `support.js` (đóng mở bảng nút), `form.js` (dùng chung cho mọi popup có form, nạp ở mọi trang khi bật đặt lịch); ô ẩn `type=dat-lich` để email và danh sách khách ghi "Đặt lịch hẹn" |
| Dữ liệu mẫu | `Demo\DemoData` viết tay theo `prototype/assets/js/data.js`, ảnh trong `assets/img/demo/`; bỏ `tools/demo-data.sh` |

Bản 1.1 (dữ liệu theo Loại căn + Phong cách): loại căn đã nhập được `Content\Upgrade` chuyển tự động. Với dữ liệu mẫu cũ: vào Nha88 > Dữ liệu mẫu, bấm Xoá rồi Nhập lại. Cài đặt theme đã điền được giữ nguyên, ô trống được điền nội dung mẫu.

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
| `SITE.styles` | taxonomy `phong_cach` (có ảnh đại diện + mô tả) | Term + term meta `anh` |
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
| F4 | Lightbox | Xem ảnh lớn, trước/sau, Esc để đóng | PhotoSwipe 5 |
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

1. **Bỏ hẳn Unyson** (anh đã chốt). Trường dữ liệu dùng meta box tự viết (một lớp `Field` nhỏ) + `register_post_meta`/`register_term_meta`, cài đặt theme dùng một trang riêng viết bằng Settings API của WordPress. Trang chủ là template cố định `front-page.php` theo đúng prototype, nội dung chữ/ảnh lấy từ Cài đặt theme, không cần page builder.
2. **PHP ≥ 8.1**, `declare(strict_types=1)`, class `final`, kiểu dữ liệu đầy đủ. Chạy tốt trên PHP 8.5 của server.
3. **Autoload PSR-4** tự viết (~20 dòng) cho `Nha88\` → `src/`. Không cần Composer trên server (deploy bằng `git archive` vẫn giữ nguyên).
4. **Không singleton, không hàm toàn cục.** Một lớp `Theme` khởi tạo danh sách service; mỗi service tự đăng ký hook trong `register()`.
5. **Tách lớp**: dữ liệu (Model + Repository) / xử lý (Service) / hiển thị (template PHP thuần, chỉ gọi hàm in). Template không chứa `WP_Query`.
6. **JS thuần, không jQuery.** Thư viện ngoài duy nhất là **PhotoSwipe 5.4.3** (~60 KB, không cần jQuery) cho xem ảnh phóng to, chỉ nạp ở trang chi tiết thiết kế. CSS lấy từ `prototype/assets/css/style.css` (biến `:root`). Chỉ nạp JS của trang nào ở trang đó.
7. Lọc, đếm, gom tòa đều làm phía server để **SEO và link chia sẻ** chạy đúng khi chưa có JS; JS chỉ làm mượt.

### 3.1 Bỏ Unyson thì thay bằng gì
| Trước (Unyson) | Thay bằng | Công sức |
|---|---|---|
| Trang Theme Settings có tab | `Admin\SettingsPage` (Settings API), các tab như mục 5.7, dùng chung bộ field bên dưới | Viết một lần |
| Post options (`du_an`, `thiet_ke`) | Meta box khai báo danh sách field (mục 5.6), phần lưu có nonce/quyền viết ở lớp cha | Ngang Unyson khi đã có bộ field |
| Term options (ảnh phong cách) | `Admin\TermFields` + `register_term_meta` trên form thêm/sửa term | Ít |
| `upload`, `multi-upload` | Field `Image`, `Gallery` dùng hộp chọn ảnh `wp.media` có sẵn của WordPress | Khoảng 100 dòng JS |
| `addable-popup` (ảnh theo phòng, gói báo giá, ý kiến khách) | Field `Repeater` (thêm, xoá, kéo thả sắp xếp) | Phần tốn công nhất, khoảng 150 dòng JS, viết một lần dùng cho cả 3 chỗ |
| Không thấy trong REST/Gutenberg | Meta đăng ký `show_in_rest`, truy vấn và nhập bằng WP-CLI được | Lợi thêm |

Đổi lại: không phụ thuộc framework đã ngừng phát triển (rủi ro trên PHP 8.5), bớt ~17 MB, admin nhanh hơn.

### 3.2 Bỏ các thư viện JS
| Thư viện cũ | Thay bằng | Có bị hạn chế? |
|---|---|---|
| Bootstrap | CSS Grid/Flex tự viết (prototype đã làm sẵn) | Không |
| jQuery | JS thuần | Không. wp-admin và vài plugin vẫn tự nạp jQuery riêng, không ảnh hưởng |
| Select2 | Ô chọn thường và nút chip như prototype | Không, danh sách dự án ngắn |
| Owl / Slick / Swiper | Dải thẻ cuộn ngang bằng CSS `scroll-snap` + 2 nút trước/sau | Không có tự chạy. Nếu sau này cần slider tự chạy thì thêm Swiper 12 (đã có trong theme cũ) chỉ cho khối đó |
| PhotoSwipe | **Giữ PhotoSwipe 5.4.3** cho lightbox (vuốt, phóng to, chụm 2 ngón trên điện thoại) | Không |
| Isotope, Three.js, Photo Sphere Viewer… | Bỏ | Không dùng trong thiết kế |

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
│   │   ├── Assets.php              nạp CSS/JS theo trang, version theo filemtime
│   │   ├── Rewrite.php             flush rewrite một lần khi đổi phiên bản / kích hoạt theme
│   │   └── Settings.php            đọc Cài đặt theme (get('hotline')…), có mặc định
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
│   │   ├── LeadRepository.php      bảng {prefix}nha88_leads, tạo/nâng cấp bằng dbDelta
│   │   └── LeadMailer.php          gửi mail (qua WP Mail SMTP đang có) + do_action('nha88/lead/created')
│   ├── Admin/
│   │   ├── Field/                  Field (abstract), Text, Number, Textarea, Select, Toggle, Url,
│   │   │                           Image, Gallery, Repeater, PostSelect
│   │   ├── MetaBox/                MetaBox (abstract: render + save có nonce/quyền),
│   │   │                           ProjectMetaBox, DesignMetaBox
│   │   ├── SettingsPage.php        Cài đặt theme: các tab Thông tin chung · Trang chủ · Báo giá · Form tư vấn · Mã chèn
│   │   ├── TermFields.php          trường của term (ảnh + mô tả ngắn phong cách)
│   │   ├── Columns.php             cột quản trị (dự án, tòa, loại căn, ảnh) + lọc theo dự án/tòa
│   │   ├── LeadsPage.php           menu "Yêu cầu tư vấn"
│   │   └── LeadListTable.php       WP_List_Table: tìm, lọc, xuất CSV
│   ├── Frontend/
│   │   ├── Template.php            partial($name, $args) – bọc get_template_part có tham số
│   │   ├── Breadcrumbs.php
│   │   ├── Seo.php                 title, meta description, Open Graph, JSON-LD (Breadcrumb, ItemList)
│   │   ├── Menu.php                vị trí menu + walker đơn giản theo class của prototype
│   │   └── Icons.php               SVG icon (phone, chat, doc, mail, pin) như prototype
│   ├── Demo/                     DemoData.php · Importer.php · DemoCommand.php (WP-CLI) – mục 5.8
│   └── Support/
│       ├── Phone.php               chuẩn hoá SĐT VN
│       ├── Money.php               định dạng "260 triệu", "1,2 tỷ"
│       └── Request.php             IP khách (sau proxy/LiteSpeed), UTM, referrer
│
├── templates/                      template part (không chứa truy vấn)
│   ├── layout/   header-bar.php · footer-main.php · consult-modal.php · lightbox.php · breadcrumbs.php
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
│   ├── js/   main.js (menu, modal, form, dải thẻ cuộn) · project.js · library.js · design.js (gallery phòng + PhotoSwipe) · quote.js · home.js
│   │         admin/fields.js (chọn ảnh bằng wp.media, thêm/xoá/kéo thả phòng)
│   ├── vendor/photoswipe/  photoswipe.umd.min.js · photoswipe-lightbox.umd.min.js · photoswipe.css (5.4.3)
│   └── img/  logo, icon
│
├── docs/ · prototype/ · tools/     không deploy (export-ignore, giữ như hiện tại)
└── composer.json (chỉ dev)         PHPCS (WordPress Coding Standards) + PHPStan; không deploy
```

Khoảng **70–80 file** thay cho ~2.600 file.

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
		Core\Setup::class, Core\Assets::class, Core\Rewrite::class,
		Content\PostType\Project::class, Content\PostType\Design::class,
		Content\Taxonomy\Style::class, Content\Taxonomy\UnitType::class, Content\Meta::class,
		Query\DesignArchiveQuery::class,
		Lead\LeadController::class,
		Frontend\Seo::class, Frontend\Menu::class,
		Admin\SettingsPage::class, Admin\MetaBox\ProjectMetaBox::class, Admin\MetaBox\DesignMetaBox::class,
		Admin\Columns::class, Admin\LeadsPage::class,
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
- `Model\Design::from( $post )` đọc meta **một lần**, trả giá trị đã có kiểu: `area(): ?float`, `tower(): string` (trống thì "Khác"), `rooms(): Room[]`, `project(): ?Project`, `unit_type(): ?\WP_Term`.
- Template chỉ nhận Model: `Template::partial( 'card/design', [ 'design' => $design, 'hide_project' => true ] )`.
- `DesignRepository::by_project_grouped_by_tower( $project_id )` trả `[ 'S1.03' => Design[], … ]` đã sắp bằng `TowerSorter`, dùng cho tab tòa và số liệu "Tòa có thiết kế".
- `towers_map()` (dự án → danh sách tòa) lưu cache transient, xoá khi lưu/xoá một `thiet_ke`.
- Ảnh: nạp trước cache attachment cho cả trang (giữ ý tưởng `Performance::prime_gallery_attachments` của theme cũ) để không truy vấn từng ảnh.

### 5.3 Khoá meta (prefix `_nha88_`, ẩn khỏi Custom Fields)
| Loại | Khoá | Kiểu lưu |
|---|---|---|
| du_an | `_nha88_phan_khu`, `_nha88_dia_chi`, `_nha88_khu_vuc`, `_nha88_ban_giao` | chuỗi |
| du_an | `_nha88_noi_bat` | 0/1 |
| thiet_ke | `_nha88_du_an` | ID bài (số) — dùng `meta_query` |
| thiet_ke | `_nha88_toa`, `_nha88_ma_can`, `_nha88_ngan_sach`, `_nha88_video` | chuỗi |
| thiet_ke | `_nha88_dien_tich` | số thập phân (sắp xếp `meta_value_num`) |
| thiet_ke | `_nha88_loai` | `mau` / `thuc-te` |
| thiet_ke | `_nha88_mat_bang` | ID ảnh |
| thiet_ke | `_nha88_cac_phong` | mảng `[ {ten, mo_ta, anh: [ID…]} ]` |
| phong_cach (term) | `_nha88_anh` (mô tả ngắn dùng ô Mô tả có sẵn của term) | ID ảnh |
| loai_can (term) | `_nha88_thu_tu` | số |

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
  { name, phone, project_id|"khac", unit, design_id, context, page_url, estimate, website (honeypot) }

LeadController::create()
  → SpamGuard::is_bot()          ô honeypot có giá trị → trả "thành công" giả, không lưu
  → SpamGuard::rate_limited(ip)  tối đa 20 lần/giờ/IP, đếm lại mỗi giờ (transient)
  → LeadRequest::from()          SĐT VN hợp lệ, cắt độ dài, tên dự án/thiết kế server tự lấy theo ID
  → SpamGuard::is_duplicate()    cùng SĐT + cùng ngữ cảnh trong 5 phút → không lưu thêm
  → LeadRepository::insert()     lưu bảng nha88_leads (IP, UTM, referrer, user agent, trạng thái mail)
  → LeadMailer::send()           gửi tới danh sách email trong Cài đặt
  → do_action( 'nha88/lead/created', $lead_id, $lead )   chỗ nối Zalo/Telegram sau này
```
Không dùng nonce vì trang công khai có cache (lý do giống theme cũ). **Không dùng reCAPTCHA** (21/12/2026 anh Sơn chốt bỏ: Google đã chuyển reCAPTCHA cũ sang Google Cloud Fraud Defense). Chống spam chỉ bằng honeypot + giới hạn theo IP + chống gửi trùng; nếu spam nhiều sẽ bàn thêm.

### 5.6 Trường quản trị (`Admin\Field`)
Mỗi field là một class nhỏ có `render( $value )` và `sanitize( $raw )`. MetaBox khai báo danh sách field, phần lưu (nonce, quyền, autosave) viết **một lần** ở lớp cha:
```php
final class DesignMetaBox extends MetaBox {
	protected function fields(): array {
		return [
			new PostSelect( Meta::DU_AN, 'Dự án', post_type: 'du_an', required: true ),
			new Text( Meta::TOA, 'Tòa', placeholder: 'S1.03', datalist: 'towers' ), // gợi ý tòa đã nhập, tránh gõ lệch
			new Text( Meta::MA_CAN, 'Mã căn' ),
			new Number( Meta::DIEN_TICH, 'Diện tích (m²)', step: 0.1 ),
			new Text( Meta::NGAN_SACH, 'Ngân sách', placeholder: '260 – 320 triệu' ),
			new Select( Meta::LOAI, 'Loại ảnh', [ 'mau' => 'Phối cảnh 3D', 'thuc-te' => 'Ảnh thực tế' ] ),
			new Image( Meta::MAT_BANG, 'Mặt bằng bố trí' ),
			new Url( Meta::VIDEO, 'Video YouTube' ),
			new Repeater( Meta::CAC_PHONG, 'Các phòng', [
				new Text( 'ten', 'Tên phòng' ), new Textarea( 'mo_ta', 'Mô tả' ), new Gallery( 'anh', 'Ảnh' ),
			] ),
		];
	}
}
```
Ô Tòa có gợi ý các tòa đã nhập của cùng dự án, để "S1.03" không bị gõ thành "S1-03" làm tách tab.

### 5.7 Cài đặt theme (`Admin\SettingsPage`, lưu một option `nha88_settings`)
| Tab | Nội dung |
|---|---|
| Thông tin chung | Tên thương hiệu, khẩu hiệu, logo, hotline, Zalo, email, địa chỉ, mạng xã hội |
| Trang chủ | Ảnh hero, tiêu đề, 3 số liệu, 5 bước quy trình, ý kiến khách hàng (lặp) |
| Báo giá | Các gói: tên, ghi chú, đơn giá min/max /m² (lặp) |
| Form tư vấn | Email nhận yêu cầu (nhiều), chữ nút/thông báo |
| Mã chèn | Mã `<head>` và cuối trang (Google Analytics, Pixel…) |

### 5.8 Dữ liệu mẫu (giống bản dựng tĩnh)
Ngay lần code đầu, theme có sẵn bộ dữ liệu mẫu để site trông giống hệt `prototype/` khi vừa kích hoạt:

| Dữ liệu | Số lượng | Lấy từ |
|---|---|---|
| Dự án `du_an` | 4 (Vinhomes Smart City, Masteri West Heights, The Zenpark, The Sapphire 2), đều nổi bật | `prototype/assets/js/data.js` |
| Thiết kế `thiet_ke` | 18, đủ tòa, mã căn, m², loại căn, phong cách, ngân sách, loại ảnh (12 mẫu, 6 thực tế), ảnh theo phòng + mô tả phòng | như trên; mô tả phòng lấy từ `roomNote()` |
| Phong cách `phong_cach` | 7, có ảnh + mô tả | như trên |
| Loại căn `loai_can` | Studio, 1PN, 2PN, 3PN, 4PN | |
| Cài đặt theme | thương hiệu, hotline, Zalo, email, địa chỉ; 4 gói báo giá; 3 ý kiến khách; 5 bước quy trình; chữ trang chủ | như trên + `index.html` |
| Trang | Trang chủ (đặt làm trang tĩnh), Báo giá (gắn template), menu chính 5 mục | `index.html`, `bao-gia.html` |
| Ảnh | ~60 ảnh Unsplash tải về Thư viện Media (cỡ 1600px), 2 mặt bằng minh họa (chuyển SVG → PNG vì WordPress không cho tải SVG) | `prototype/assets/img/` |

Cách làm:
- `src/Demo/DemoData.php` (dữ liệu, dạng mảng PHP chuyển từ `data.js`), `src/Demo/Importer.php` (tạo term → dự án → thiết kế → cài đặt → trang/menu; tải ảnh bằng `media_sideload_image`), `src/Demo/DemoCommand.php`.
- Chạy bằng **WP-CLI**: `wp nha88 demo import` / `wp nha88 demo remove`; và một nút **"Nhập dữ liệu mẫu"** trong Cài đặt theme (cho hosting không dùng WP-CLI), chạy theo từng đợt nhỏ để không quá thời gian chờ của PHP.
- Mọi bài, term, ảnh tạo ra đều gắn meta `_nha88_demo = 1`. Nhập lại chỉ thêm mục còn thiếu (tìm theo slug), không sửa bài đã có. Xoá dữ liệu mẫu chỉ xoá những gì có dấu này mà chưa ai sửa và nội dung thật không dùng, **không đụng dữ liệu thật** anh nhập sau.
- Ảnh mẫu là ảnh Unsplash (được dùng miễn phí), chỉ để minh họa; tên dự án/tòa là dữ liệu tham khảo như ghi chú trong `data.js`. Khi có dự án thật thì bấm xoá dữ liệu mẫu.
- Nhập dữ liệu mẫu lên nha88.com thật chỉ làm khi anh bảo (cùng lúc với deploy).

---

## 6. Giữ gì, bỏ gì từ theme cũ

| Giữ (viết lại theo cấu trúc mới) | Từ file cũ |
|---|---|
| Luồng form: REST + honeypot + rate limit + chống trùng + lưu bảng + mail | `class-townhouse.php`, `class-townhouse-lead-store.php`, `admin/class-townhouse-lead-list-table.php` |
| Lấy IP khách, nhận nguồn truy cập (UTM/referrer) | `class-common.php`, `class-townhouse.php::detect_source` |
| Nạp trước cache ảnh | `class-performance.php` |
| Một số thiết lập: cho phép giao thức `zalo:`, tắt giới hạn ảnh lớn, cỡ ảnh | `class-setup.php` |
| PhotoSwipe 5.4.3 | `libs/PhotoSwipe/` |
| Font Inter (thêm Lora cho tiêu đề) | `header.php` |

**Bỏ hoàn toàn**: Unyson (framework + 65 shortcode + page builder + `framework-customizations/`), 12 CPT cũ và toàn bộ template `*-loop.php`, `single-*.php`, `taxonomy-*.php`; đơn hàng/sản phẩm/báo giá sofa; khảo sát, link popup; FB Conversion API và tracking; tích hợp FileBird, CF7, WP Statistics, Duplicate Post, Post Type Converter, TikTok; `simplehtmldom`; toàn bộ `libs/` (Bootstrap, Owl, Slick, Swiper, Three.js, Select2, Isotope…) trừ PhotoSwipe 5 chuyển vào `assets/vendor/`; jQuery phía khách; 3 walker menu cũ. Lịch sử Git vẫn giữ code cũ nếu cần tra lại.

---

## 7. Kế hoạch code (sau khi anh duyệt)
Làm trên nhánh riêng, mỗi bước một PR nhỏ để anh xem; không deploy cho tới khi anh bảo.

| Bước | Nội dung | Kiểm tra |
|---|---|---|
| 1. Khung | Xoá theme cũ; `style.css` (Nha88), `functions.php`, autoload, `Theme`, `Setup`, `Assets`, header/footer, CSS từ prototype | Kích hoạt trên WordPress local (Docker/wp-env) không lỗi, không cảnh báo PHP 8.5 |
| 2. Dữ liệu | CPT, taxonomy, meta, Field/MetaBox, cột quản trị, Model, Repository, **bộ dữ liệu mẫu (5.8)** | `wp nha88 demo import` tạo đủ 4 dự án, 18 thiết kế, ảnh; nhập lại không trùng; `remove` xoá sạch |
| 3. Trang | Dự án (danh sách + chi tiết, tab tòa), Thiết kế (thư viện + lọc, chi tiết + gallery), Báo giá, Trang chủ, Cẩm nang, 404 | So từng trang với prototype ở 1440px và 390px (ảnh chụp) |
| 4. Form + Cài đặt | Lead\*, trang Cài đặt, trang Yêu cầu tư vấn, mail | Gửi thử: thành công, honeypot, vượt giới hạn, trùng |
| 5. Hoàn thiện | SEO (title, OG, JSON-LD), noindex trang lọc, ảnh lazy/srcset, PHPCS + PHPStan sạch | |

Khối lượng ước tính khoảng 2–2,5 tuần làm việc, nằm trong kế hoạch 3–4 tuần của THIET-KE.md (gộp giai đoạn 1–4).

Lưu ý deploy: `tools/deploy.sh` hiện **không xoá file thừa** trên server. Lần deploy đầu (thư mục theme chưa có) không ảnh hưởng; về sau nên thêm tùy chọn dọn file đã xoá.

---

## 8. Câu hỏi cần anh chốt
| # | Câu hỏi | Đề xuất |
|---|---|---|
| Q1 | Có bỏ Unyson không? | **Đã chốt: bỏ hẳn**, cùng các thư viện JS cũ; giữ PhotoSwipe 5 cho xem ảnh. Muốn sắp xếp lại khối trang chủ thì sửa code (chữ/ảnh vẫn sửa trong Cài đặt) |
| Q2 | Loại căn chỉ dùng taxonomy `loai_can`, bỏ trường `so_phong_ngu`? | **Có**, một nguồn dữ liệu duy nhất, lọc và đếm dễ |
| Q3 | Yêu cầu tư vấn lưu bảng riêng (như Nhà phố) hay lưu thành loại bài ẩn? | **Bảng riêng**, giống module đã chạy, có xuất CSV |
| Q4 | Cẩm nang (blog) có cần trong bản đầu? | Có template đơn giản, chưa đưa lên menu |

Các câu 2–5 của THIET-KE.md (site riêng hay chung, công khai ngân sách, dự án đầu tiên, email nhận yêu cầu) vẫn mở; không chặn việc code khung.

---

## 9. Page builder Unyson cho trang chủ và trang tĩnh (đã duyệt và code 25/12/2026, chưa deploy)

Dùng page builder của plugin Unyson, bản anh Sơn đang phát triển tiếp ở [homevietdesign-ai/unyson](https://github.com/homevietdesign-ai/unyson). Phạm vi chốt tạm: **trang chủ và các trang tĩnh**. `du_an`, `thiet_ke`, Cài đặt theme và form giữ nguyên, không chuyển sang Unyson. Mục này thay phần "không page builder" ở mục 3, câu Q1 ở mục 8 và quy ước trong `CLAUDE.md`.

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
