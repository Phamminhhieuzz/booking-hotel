# Aurora Hotel — Website đặt phòng khách sạn

Website đặt phòng khách sạn viết bằng **PHP thuần (PDO) + MySQL/MariaDB + Bootstrap 5**. Khách xem phòng, chọn ngày và đặt phòng; quản trị viên quản lý phòng, loại phòng, ảnh, đơn đặt và người dùng.

## Chạy bằng Docker (1 lệnh)

Cần cài [Docker Desktop](https://www.docker.com/products/docker-desktop/). Ở thư mục gốc repo:

```bash
docker compose up -d --build
```

Mở **http://localhost:8080**. Lần chạy đầu, MariaDB tự nạp dữ liệu mẫu từ `hoteldb.sql` (chờ khoảng 10–20 giây).

| Việc | Lệnh |
|---|---|
| Dừng | `docker compose down` |
| Xoá sạch dữ liệu, nạp lại từ đầu | `docker compose down -v` rồi `docker compose up -d --build` |
| Xem log | `docker compose logs -f web` |

Tài khoản demo (có sẵn trong dữ liệu mẫu):

| Vai trò | Tài khoản | Mật khẩu |
|---|---|---|
| Quản trị | `admin` | `123456` |
| Khách | `phamhieu` | `123456` |

## Chạy bằng XAMPP

1. Chép thư mục `hotel-web/hotel-web` vào `htdocs` (ví dụ `htdocs/hotel-web`).
2. Mở phpMyAdmin, tạo database `hoteldb` (utf8mb4), import file `hoteldb.sql`.
3. Mở http://localhost/hotel-web/. Thông tin kết nối mặc định ở `config/database.php` (localhost, root, mật khẩu trống).

## Chức năng

**Khách hàng**
- Đăng ký, đăng nhập (mật khẩu hash bằng `password_hash`)
- Trang chủ: phòng nổi bật, hạng phòng, tìm phòng theo hạng và khoảng giá
- Danh sách phòng có bộ lọc: từ khoá, hạng phòng, trạng thái, khoảng giá
- Chi tiết phòng, đặt phòng theo ngày nhận/trả, tự tính số đêm và tổng tiền
- Chặn đặt trùng lịch và chặn đặt phòng đang bảo trì
- "Đặt phòng của tôi": xem trạng thái, huỷ đơn còn hiệu lực

**Quản trị** (`/admin/rooms_manage.php`)
- Phòng: thêm, sửa, xoá (không xoá phòng đã có đơn), đổi trạng thái, tải ảnh
- Loại phòng, thư viện ảnh phòng, người dùng và phân quyền Admin/User
- Đơn đặt phòng: lọc theo trạng thái, xác nhận, hoàn thành, huỷ

## Cấu trúc

```
Dockerfile, docker-compose.yml   Chạy web (PHP 8.3 + Apache) và CSDL (MariaDB 11.4)
hoteldb.sql                      Dữ liệu mẫu
tools/                           Script tiện ích chạy bằng dòng lệnh (không đưa lên máy chủ web)
hotel-web/hotel-web/
  index.php, rooms.php, room_detail.php, booking.php, booking_history.php
  auth/                          Đăng nhập, đăng ký, đăng xuất
  admin/                         Trang quản trị
  includes/auth_check.php        Phiên đăng nhập, kiểm tra quyền
  includes/layout.php            Khung giao diện chung + hàm hiển thị, tải ảnh an toàn
  includes/room_form.php         Form thêm/sửa phòng dùng chung
  config/database.php            Kết nối PDO (đọc biến môi trường khi chạy Docker)
  assets/css/theme.css           Toàn bộ giao diện (màu, chữ, thành phần)
  img/                           Ảnh phòng
```

## Thiết kế giao diện

Theo bộ quy tắc ui-ux-pro-max cho nhóm Khách sạn/Lưu trú: phong cách Minimal & Swiss, xanh navy `#1E3A8A` + điểm nhấn vàng đồng `#A16207`, tiêu đề Playfair Display, nội dung Be Vietnam Pro (hỗ trợ tiếng Việt). Mọi nút và vùng bấm tối thiểu 44px, trạng thái luôn có icon + chữ, lỗi hiển thị ngay dưới ô nhập, hỗ trợ bàn phím và chế độ giảm chuyển động.

## Bảo mật đã có

- Truy vấn dùng prepared statement (PDO), dữ liệu in ra đều qua `htmlspecialchars`
- Đổi mã phiên sau khi đăng nhập; cookie phiên `HttpOnly`, `SameSite=Lax`
- Ảnh tải lên phải là ảnh thật, được đặt tên ngẫu nhiên (không tải được file `.php`)
- Xoá phòng chỉ nhận POST; script tiện ích (tạo admin, đổi mật khẩu…) nằm ngoài thư mục web

## Ghi chú

- Phiên đăng nhập lưu trong container: build lại image thì phải đăng nhập lại.
- Ảnh phòng trong `img/` là ảnh minh hoạ; khi dùng thật nên thay bằng ảnh có bản quyền.
