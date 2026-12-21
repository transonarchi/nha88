# Website dịch vụ thiết kế nội thất chung cư — Tài liệu thiết kế (WordPress + theme Home Việt V2 / Unyson)

> Phiên bản 0.3 · 21/12/2026 · Trạng thái: **bản nháp chờ duyệt** (chưa code WordPress)
> Thay đổi so với 0.2: bỏ phương án theme mới + ACF, **dùng lại theme hiện có** (Unyson, namespace `\HomeViet`) và làm theo mẫu module Nhà phố (`inc/class-townhouse.php`). Có bản dựng HTML tĩnh tại `prototype/` để duyệt bố cục.

Mục tiêu: khách chọn **dự án** của mình, xem các thiết kế nội thất **chia theo tòa**, mở một thiết kế để xem ảnh từng phòng, rồi gửi yêu cầu báo giá.

---

## 1. Cấu trúc nội dung

Thêm **2 loại nội dung** và **2 nhóm phân loại** mới. Không quản lý chủ đầu tư, không quản lý danh sách tòa.

```
Dự án (du_an) 1 ──── n  Thiết kế (thiet_ke)
                          ├── Tòa: ô chữ, ví dụ "S1.03"   ← tự sinh tab trên trang dự án
                          ├── Phong cách (phong_cach)
                          └── Loại căn   (loai_can)
```

Tên mới không trùng với phần theme đang có: CPT `project` (Dự án mới), taxonomy `location` (/dia-diem/), `interior_style`, `townhouse_style` (/phong-cach-nha-pho/).

### 1.1 `du_an` — Dự án chung cư · đường dẫn `/du-an/{slug}/`
| Trường | Kiểu tùy chọn Unyson | Ghi chú |
|---|---|---|
| Tiêu đề, Nội dung, Ảnh đại diện | mặc định WP | Tên, giới thiệu, ảnh phối cảnh |
| `phan_khu` | `text` | Ví dụ "Phân khu The Sapphire 1" (dòng phụ dưới tên) |
| `dia_chi` | `text` | |
| `khu_vuc` | `text` | "Nam Từ Liêm, Hà Nội", dùng làm nút lọc ở trang danh sách |
| `ban_giao` | `text` | Năm bàn giao |
| `noi_bat` | `switch` | Hiện ở trang chủ |

### 1.2 `thiet_ke` — Phương án thiết kế · đường dẫn `/thiet-ke/{slug}/`
| Trường | Kiểu tùy chọn Unyson | Ghi chú |
|---|---|---|
| Tiêu đề, Nội dung, Ảnh đại diện | mặc định WP | "Căn 2PN Japandi ấm áp", ý tưởng thiết kế, ảnh bìa |
| `du_an` | `select` (nạp danh sách `du_an`) | **Bắt buộc** |
| `toa` | `text` | "S1.03", "West A"… Viết giống nhau trong cùng dự án để gom nhóm |
| `ma_can` | `text` | Không bắt buộc, "Căn 08" |
| `dien_tich` | `text` (số) | m² |
| `so_phong_ngu` | `select` 0–4 | 0 = Studio. Có thể bỏ nếu dùng taxonomy `loai_can` |
| `ngan_sach` | `text` | "260 – 320 triệu"; trống thì ẩn |
| `cac_phong` | `addable-popup`: `ten_phong` (text) + `anh` (`multi-upload`) | Thư viện ảnh chia theo phòng |
| `mat_bang` | `upload` | Mặt bằng bố trí nội thất |
| `video` | `text` (URL YouTube) | Không bắt buộc |
| `loai` | `radio`: `mau` / `thuc-te` | Phối cảnh 3D hay ảnh thực tế sau thi công |

### 1.3 Phân loại
| Taxonomy | Đường dẫn | Giá trị mẫu |
|---|---|---|
| `phong_cach` | `/phong-cach/{slug}/` | Hiện đại, Tối giản, Japandi, Bắc Âu, Indochine, Tân cổ điển, Wabi-sabi |
| `loai_can` | lọc bằng tham số | Studio, 1PN, 2PN, 3PN |

### 1.4 Chia thiết kế theo tòa
Trang dự án lấy mọi `thiet_ke` của dự án → gom theo giá trị `toa` (sắp tự nhiên: S1.01, S1.03, S1.05…) → mỗi tòa một tab, kèm số phương án. Thiết kế để trống ô tòa vào tab "Khác". Có tòa nào thì tab đó tự hiện.
Đường dẫn chia sẻ được: `/du-an/vinhomes-smart-city/?toa=S1.03`.

### 1.5 Phần khác
- **Yêu cầu tư vấn**: dùng lại cách của form Nhà phố, gồm REST `theme-api/v1/...`, honeypot, reCAPTCHA v3, giới hạn theo IP và lưu vào quản trị (giống `Townhouse_Lead_Store`). Form tự gửi kèm dự án, tòa/mã căn và thiết kế đang xem.
- **Báo giá**: các gói và đơn giá/m² lưu trong Theme Settings (Unyson), để trang báo giá tự tính.
- **Bài viết**: Cẩm nang (Post mặc định).

---

## 2. Bố cục website (đã dựng trong `prototype/`)

### 2.1 Sơ đồ trang
| Đường dẫn WordPress | File tĩnh | Nội dung |
|---|---|---|
| `/` | `index.html` | Trang chủ |
| `/du-an/` | `du-an.html` | Danh sách dự án, lọc khu vực, tìm tên |
| `/du-an/{slug}/` | `du-an-chi-tiet.html?du-an=…&toa=…` | **Trang chính**: thiết kế chia tab theo tòa |
| `/thiet-ke/` | `thiet-ke.html` | Thư viện: lọc dự án → tòa, phong cách, loại căn, loại ảnh |
| `/thiet-ke/?loai=thuc-te` | `thiet-ke.html?loai=thuc-te` | Công trình thực tế |
| `/phong-cach/{slug}/` | `thiet-ke.html?phong-cach=…` | Thiết kế theo phong cách |
| `/thiet-ke/{slug}/` | `thiet-ke-chi-tiet.html?slug=…` | Chi tiết thiết kế |
| `/bao-gia/` | `bao-gia.html` | Dự toán chi phí + form + liên hệ |

Menu: Trang chủ · Dự án · Thiết kế · Công trình thực tế · Báo giá · [Nhận tư vấn]. Điện thoại: thanh cố định đáy "Gọi ngay · Chat Zalo · Nhận báo giá".

### 2.2 Luồng chính
```
Trang chủ: chọn Dự án + Tòa ─► Dự án (tab tòa) ─► Thiết kế ─► Form báo giá (đã điền sẵn dự án/tòa)
      └────────── Thư viện (lọc) ──────────────────┘
```

### 2.3 Khung từng trang
**Trang chủ**: ① Ảnh lớn + ô tìm "Dự án ▸ Tòa ▸ Xem thiết kế" + số liệu ② Dự án nổi bật ③ Phương án mới ④ Phong cách ⑤ Quy trình 5 bước ⑥ Công trình thực tế ⑦ Ý kiến khách hàng ⑧ Khối form tư vấn.

**Chi tiết dự án**: ① Ảnh dự án, tên, phân khu, thông tin nhanh (khu vực, bàn giao, số tòa, số phương án) ② **Tab tòa** + lọc nhanh 1PN/2PN/3PN + lưới thiết kế ③ "Chưa thấy căn của bạn? Gửi mã căn" ④ Giới thiệu dự án + form ⑤ Dự án khác.

**Chi tiết thiết kế**: cột trái chứa ảnh lớn, tab theo phòng, ảnh nhỏ và lightbox, cùng Ý tưởng, Mặt bằng bố trí, Chi tiết từng không gian. Cột phải dính khi cuộn: Dự án, Tòa, Mã căn, Loại căn, Phong cách, Ngân sách, [Nhận báo giá] và [Chat Zalo]. Bên dưới là "Phương án khác tại tòa này" và "Cùng phong cách".

**Thư viện**: cột lọc trái (trên điện thoại là nút "Bộ lọc"), lưới 3 cột, sắp xếp theo diện tích. Bộ lọc ghi lên đường dẫn nên có thể gửi link.

**Báo giá**: nhập dự án, tòa, diện tích và chọn gói để ra khoảng chi phí ngay, kèm form nhận báo giá chi tiết và thông tin liên hệ.

### 2.4 Phong cách hình ảnh (đã chốt: tông tối)
| Hạng mục | Giá trị |
|---|---|
| Nền | `#0b0b0b` (trang), `#1a1a1a` (thẻ, khung), `#242322` (ô nhập), chân trang `#000` |
| Chữ | `#f3efe8` (chính), `#a8a197` (phụ), đường kẻ `#2f2d2a` |
| Màu nhấn | `#bc9b78` (nút, nhãn), chữ nhấn `#d6b893`, sao đánh giá `#e3cd68`; chữ trên nút nhấn `#111` |
| Ảnh | Mặt bằng giữ nền sáng trong khung để dễ đọc |
| Font | Tiêu đề Lora, nội dung Inter (Inter đang dùng trong theme) |

Toàn bộ màu nằm trong biến `:root` của `style.css`; khi chuyển sang theme chỉ cần chép các biến này.

---

## 3. Áp vào theme hiện có

> **Đã thay bằng `docs/KIEN-TRUC.md`** (viết lại theme mới tên Nha88, namespace `Nha88`, giữ Unyson cho trường nhập, bỏ page builder/shortcode). Bảng dưới giữ lại để tham khảo.

| Việc | Cách làm |
|---|---|
| Khai báo CPT/taxonomy | Module mới `inc/class-apartment.php` (giống `class-townhouse.php`), nạp trong `class-theme.php` |
| Trường dữ liệu | Unyson options: `framework-customizations/theme/options/posts/du_an.php`, `thiet_ke.php`. Không cần ACF |
| Template | `single-du_an.php`, `single-thiet_ke.php`, `archive-du_an.php`, `archive-thiet_ke.php`, `taxonomy-phong_cach.php`; thẻ dùng chung `template-parts/card-du-an.php`, `card-thiet-ke.php` |
| Lọc và tab tòa | Lọc phía máy chủ bằng `WP_Query` + tham số đường dẫn. Tab tòa và lọc nhanh chỉ cần JS nhẹ, không plugin |
| Shortcode trang chủ | Thêm `[du-an-noi-bat]`, `[thiet-ke-moi]`, `[tim-thiet-ke]` (ô Dự án ▸ Tòa) để ghép trong page builder Unyson như các shortcode `hv-*` hiện có |
| CSS/JS | File riêng `assets/css/apartment.css`, `assets/js/apartment.js`, chỉ nạp trên các trang liên quan |
| Form | Dùng lại lớp xử lý form của Nhà phố (REST + chống spam + lưu lead), thêm trường dự án/tòa |
| Dọn theme | Sau khi chốt bố cục mới rà các CPT/shortcode không còn dùng (portfolio, cproject, products…) để tắt bớt, giảm tải |

---

## 4. Kế hoạch triển khai
| Giai đoạn | Nội dung | Thời gian |
|---|---|---|
| 0. Duyệt bản tĩnh | Anh duyệt bố cục, màu, nội dung các trang trong `prototype/` | đang làm |
| 1. Dữ liệu | Module CPT + taxonomy + Unyson options; nhập 2–3 dự án thật | 3–4 ngày |
| 2. Template | Chi tiết dự án (tab tòa), chi tiết thiết kế, thư viện + lọc, báo giá | 1–1,5 tuần |
| 3. Trang chủ + form | Shortcode trang chủ, form tư vấn dùng chung, thanh liên hệ mobile | 3–4 ngày |
| 4. Tối ưu & SEO | Ảnh WebP, lazy-load, schema, rà bỏ phần thừa của theme | 3–4 ngày |
| 5. Kiểm thử & ra mắt | Điện thoại/máy tính, Analytics, Search Console, sao lưu | 2–3 ngày |

---

## 5. Câu hỏi cần anh trả lời
1. ~~Giao diện sáng hay tối?~~ Đã chốt **tông tối** theo theme Home Việt.
2. Các trang chung cư nằm chung site homeviet.net hiện tại hay là site riêng (thư mục `nha88`)?
3. Có hiện ngân sách công khai trên từng thiết kế không?
4. Bắt đầu với những dự án nào, đã có ảnh thiết kế chưa?
5. Yêu cầu tư vấn gửi về email nào, có cần báo qua Zalo/Telegram không?
