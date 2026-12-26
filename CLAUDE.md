# nha88: theme WordPress "Nha88"

Website giới thiệu dịch vụ thiết kế nội thất chung cư (nha88.com). Trình bày theo **dự án → loại căn hộ**; mỗi "dự án" trên web là **một tòa** (vd. "S1.03 Vinhomes Smart City"), khác với dự án bất động sản.

## Quy tắc làm việc
- **Trả lời và viết tài liệu bằng tiếng Việt.** Tên biến, class, hàm viết tiếng Anh; slug, khoá meta theo tài liệu (`du_an`, `thiet_ke`, `toa`…).
- **Thiết kế trước, code sau.** Chỉ code phần đã được anh Sơn duyệt trong `docs/`. Thay đổi lớn về kiến trúc hoặc mô hình dữ liệu: cập nhật tài liệu và xin duyệt trước.
- **Chỉ deploy khi anh Sơn bảo.** `bash tools/deploy.sh --so-sanh` chỉ đọc; `bash tools/deploy.sh` ghi lên server.
- Giữ đơn giản: không quản lý chủ đầu tư, không có trường hay bộ lọc tòa riêng (mỗi dự án đã là một tòa).
- Làm trên nhánh riêng, mỗi bước một PR nhỏ.

## Tài liệu
- `docs/THIET-KE.md`: mô hình nội dung, bố cục từng trang, màu sắc.
- `docs/KIEN-TRUC.md`: kiến trúc code, cấu trúc thư mục, các class, giữ/bỏ từ theme cũ, kế hoạch code.
- `prototype/`: bản dựng HTML tĩnh, là chuẩn giao diện. Xem thử: trong `prototype/` chạy `python -m http.server 8088 --bind 127.0.0.1`.

Theme theo bố cục 1.0 đã code xong; mục 0 của `docs/KIEN-TRUC.md` mô tả bản đang có.

## Quy ước code
- Theme Name **Nha88**, text domain `nha88`, namespace PHP **`Nha88\`**, autoload **PSR-4** `Nha88\` → `src/` (autoloader tự viết, không cần Composer trên server).
- **PHP ≥ 8.1**, server chạy PHP 8.5: `declare(strict_types=1)`, class `final`, khai báo kiểu đầy đủ, không để cảnh báo deprecated.
- **OOP**: không singleton, không hàm toàn cục. `Nha88\Theme` khởi tạo danh sách service; mỗi service implement `Contracts\Service` và đăng ký hook trong `register()`. Service chỉ dùng trong admin implement `Contracts\Conditional`.
- Tách lớp: Model + Repository (dữ liệu) / Service (xử lý) / template (hiển thị). **Template trong `templates/` không chứa `WP_Query`**, chỉ nhận Model qua tham số.
- **Page builder Unyson chỉ dùng cho trang chủ và trang tĩnh** (plugin riêng, bản từ [homevietdesign-ai/unyson](https://github.com/homevietdesign-ai/unyson) từ 2.8.8; xem mục 9 của `docs/KIEN-TRUC.md`). Khối riêng nằm ở `framework-customizations/`, HTML ở `templates/block/`; tắt plugin web vẫn phải chạy. `du_an`, `thiet_ke`, Cài đặt theme không dùng Unyson: trường nhập là meta box + bộ `Admin\Field` tự viết, `register_post_meta`/`register_term_meta`; Cài đặt theme dùng Settings API. Khoá meta có prefix `_nha88_`, tên khoá để trong hằng số của `Content\Meta`.
- Lọc, phân trang làm **phía server** (link chia sẻ và SEO chạy khi chưa có JS); JS chỉ làm mượt.
- Bảo mật: làm sạch mọi dữ liệu vào, escape mọi dữ liệu ra (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`); meta box kiểm tra nonce + quyền. Form công khai: REST `nha88/v1/leads` + honeypot + giới hạn theo IP + chống gửi trùng (không dùng reCAPTCHA), không dùng nonce (trang có cache).
- Định dạng theo WordPress Coding Standards (tab, khoảng trắng trong ngoặc). Comment ngắn bằng tiếng Việt khi lý do không hiển nhiên.

## Giao diện
- **JS thuần, không jQuery** (trừ khối Tabs và nền video của Unyson). Không Bootstrap, Select2, Owl/Slick. Dải thẻ cuộn ngang bằng CSS `scroll-snap`; Swiper chỉ thêm khi thật cần slider tự chạy.
- Xem ảnh phóng to: **PhotoSwipe 5** (`assets/vendor/photoswipe/`), chỉ nạp ở trang dự án. Ảnh 360°: **Pannellum 2.5.7** (`assets/vendor/pannellum/`), chỉ tải khi khách bấm nút 360°.
- Chỉ nạp CSS/JS của trang nào ở trang đó.
- **Khung CSS theo Unyson** (`unyson-layout`, mục 9.5 của `docs/KIEN-TRUC.md`): dùng `fw-container`, `fw-grid`, `fw-span-*`, `fw-with-sidebar`, không tự viết container hay lưới cột. Mốc màn hình 576/768/992/1200/1400. Đổi kích thước bằng biến `--fw-*` trong `main.css`; không sửa `assets/vendor/unyson/layout.css`.
- **Tông tối**, toàn bộ màu là biến `:root` trong CSS (lấy từ `prototype/assets/css/style.css`):
  nền `#0b0b0b` / thẻ `#1a1a1a` / ô nhập `#242322` / chân trang `#000`; chữ `#f3efe8`, chữ phụ `#a8a197`, đường kẻ `#2f2d2a`; nhấn `#bc9b78`, chữ nhấn `#d6b893`, sao `#e3cd68`, chữ trên nút nhấn `#111`.
- Font: tiêu đề Lora, nội dung Inter.

## Deploy
- Hosting cPanel AZDIGI, SSH alias `nha88` (cổng 2210). WordPress ở `/home/qsvxsqnn/nha88.com`, theme lên `wp-content/themes/nha88`.
- `tools/deploy.sh` chép bản `main` bằng `git archive`; `prototype/`, `docs/`, `tools/`, `CLAUDE.md` không lên server (`.gitattributes`).
