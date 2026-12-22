# Website nội thất chung cư Nha88: tài liệu thiết kế

> Phiên bản 1.0 · 22/12/2026 · Bố cục **đã duyệt** (theo hai bản vẽ tay "Trang chủ" và "Trang dự án"). Giao diện trong `prototype/` đã duyệt và đã code vào theme.
> Thay bản 0.3: bỏ thư viện thiết kế, trang chi tiết thiết kế, trang phong cách, trang báo giá, cách chia tab theo tòa.

Mục tiêu: khách tìm **dự án** của mình, xem từng **loại căn hộ** với đủ ảnh theo phong cách, mặt bằng, 3D, 360°, video, dự toán, rồi đăng ký thi công.

## 1. Cấu trúc nội dung

```
Dự án (du_an) = MỘT TÒA 1 ──── n Loại căn hộ (thiet_ke)
                                   └── nhiều phong cách, mỗi phong cách nhiều ảnh
```

**"Dự án" trên web là một tòa**, ví dụ "S1.03 Vinhomes Smart City", không phải cả dự án bất động sản. Vì vậy không có trường hay bộ lọc tòa riêng.

### 1.1 `du_an`: Dự án · `/du-an/{slug}/`
Dùng tiêu đề (tên tòa kèm tên khu) và ảnh đại diện. Thứ tự hiển thị: ô Thứ tự, rồi mới nhất trước.

### 1.2 `thiet_ke`: Loại căn hộ (không có trang riêng)
| Trường | Ghi chú |
|---|---|
| Tiêu đề | "Căn 2PN 63 m²" |
| Dự án | Bắt buộc |
| Ảnh theo phong cách | Danh sách lặp: phong cách (term `phong_cach`) + nhiều ảnh |
| Mặt bằng hiện trạng, Mặt bằng thiết kế | Hai ảnh |
| Ảnh 3D | Nhiều ảnh |
| Ảnh 360° | Danh sách lặp: tên phòng + ảnh panorama toàn cảnh tỉ lệ 2:1 |
| Video | Danh sách lặp: tên + link YouTube |
| Dự toán phần thô | Số tiền (VNĐ) + nội dung mô tả |
| Đồ gỗ | Số tiền (VNĐ) + nội dung mô tả |

Trường nào trống thì nút tương ứng không hiện.

## 2. Bố cục

| Đường dẫn | Bản dựng | Nội dung |
|---|---|---|
| `/` | `prototype/index.html` | Trang chủ: tìm và danh sách dự án |
| `/du-an/{slug}/` | `prototype/du-an.html?du-an=…` | Các loại căn hộ của dự án |

### 2.1 Đầu trang và chân trang
- Đầu trang chỉ có tên công ty ở giữa, bấm về trang chủ. Không menu.
- Chân trang 4 cột: logo · tên và thông tin công ty · liên hệ (email, SĐT) · bản đồ Google.
- Điện thoại có thanh đáy "Gọi ngay · Chat Zalo".
- Mọi trang có **nút hỗ trợ** nổi ở góc dưới phải (điện thoại: nằm trên thanh đáy). Bấm vào mở bảng 3 nút: Zalo, Gọi điện, Đặt lịch hẹn. Đặt lịch hẹn mở popup chỉ có ô số điện thoại, gửi về cùng danh sách email và danh sách khách như form đăng ký. Nhãn, số điện thoại và chữ trong popup nhập ở Cài đặt theme > Nút hỗ trợ; để trống nhãn nút nào thì ẩn nút đó.

### 2.2 Trang chủ
- Ô tìm: lọc ngay khi gõ, không phân biệt dấu, tìm trên tất cả dự án.
- Lưới 3 cột (điện thoại 2 cột), mỗi thẻ gồm ảnh và tên. 12 dự án mỗi trang.
- Link chia sẻ được: `/?tim=smart&trang=2`.

### 2.3 Trang dự án
Mỗi loại căn hộ là một khối. Cột trái: tên loại căn, tên dự án, các nút. Cột phải: nội dung của nút đang chọn. 5 khối mỗi trang.

| Nút | Cột phải |
|---|---|
| Từng phong cách | Slider cuộn ngang 2 dòng, thấy 3 cột một lúc, có nút trước/sau; bấm ảnh mở popup phóng to. Mặc định Hiện đại, không có thì phong cách đầu tiên |
| Mặt bằng | So sánh hai ảnh chồng nhau, kéo thanh ở giữa: bên trái hiện trạng, bên phải thiết kế. Khung ảnh rộng hết cột phải. Hai ảnh phải cùng khung và cùng tỉ lệ |
| 3D | Như ảnh phong cách |
| 360° | Kéo để xoay, chọn theo phòng |
| Video | Slider ảnh bìa như ảnh phong cách, bấm mở popup phát |
| Dự toán phần thô, Đồ gỗ | Số tiền và mô tả |
| Đăng ký thi công | Popup đăng ký, kèm sẵn dự án và loại căn hộ |

Trang không có tiêu đề tên dự án lớn; tên nằm trong từng khối, `h1` chỉ dành cho máy đọc và Google. Điện thoại: các nút thành một hàng vuốt ngang, slider ảnh thấy khoảng 2 cột.

## 3. Đường dẫn cũ
| Cũ | Chuyển hướng 301 về |
|---|---|
| `/du-an/`, `/thiet-ke/`, `/phong-cach/…`, `/bao-gia/` | `/` |
| `/thiet-ke/{slug}/` | Trang dự án chứa loại căn hộ đó |

## 4. Hình ảnh
Giữ tông tối, biến màu `:root` và font (tiêu đề Lora, nội dung Inter) như `prototype/assets/css/style.css`. Ảnh trong `prototype/assets/img/mau/` là ảnh dựng máy để minh họa, không dùng trên web thật.
