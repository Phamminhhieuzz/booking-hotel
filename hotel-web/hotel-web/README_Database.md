# Hướng dẫn sử dụng Database Connection

## Cấu trúc file

```
Hotel-Web/
├── config/
│   └── database.php          # File kết nối database chính
├── example_usage.php         # Ví dụ sử dụng
└── README_Database.md        # File hướng dẫn này
```

## Cấu hình Database

File `config/database.php` chứa cấu hình kết nối đến database `hoteldb`:

- **Host:** localhost
- **Database:** hoteldb
- **User:** root
- **Password:** (để trống)
- **Charset:** utf8mb4

## Cách sử dụng

### 1. Include file database
```php
require_once 'config/database.php';
```

### 2. Lấy kết nối database
```php
$db = getDB();
```

### 3. Các phương thức có sẵn

#### Lấy tất cả dữ liệu
```php
$rooms = $db->fetchAll("SELECT * FROM room");
```

#### Lấy một dòng dữ liệu
```php
$room = $db->fetchOne("SELECT * FROM room WHERE RoomID = ?", [1]);
```

#### Thêm dữ liệu mới
```php
$newRoom = [
    'RoomNumber' => '501',
    'Price' => 1500000.00,
    'RoomTypeID' => 3,
    'RoomImageID' => 5,
    'Rate' => 4.9,
    'Status' => 'Available'
];
$roomId = $db->insert('room', $newRoom);
```

#### Cập nhật dữ liệu
```php
$updateData = ['Price' => 550000.00];
$db->update('room', $updateData, 'RoomID = ?', [1]);
```

#### Xóa dữ liệu
```php
$db->delete('room', 'RoomID = ?', [1]);
```

#### Thực thi truy vấn tùy chỉnh
```php
$stmt = $db->query("SELECT * FROM room WHERE Price > ?", [1000000]);
$results = $stmt->fetchAll();
```

### 4. Test kết nối

Để test kết nối database, uncomment dòng cuối trong file `config/database.php`:

```php
testConnection();
```

Hoặc chạy file `example_usage.php` để xem ví dụ hoạt động.

## Tính năng bảo mật

- Sử dụng PDO với prepared statements để tránh SQL injection
- Singleton pattern để quản lý kết nối
- Error handling với try-catch
- Charset UTF-8 để hỗ trợ tiếng Việt

## Lưu ý

1. Đảm bảo XAMPP đang chạy (Apache và MySQL)
2. Database `hoteldb` phải tồn tại
3. User `root` phải có quyền truy cập database
4. Nếu có password cho user root, cập nhật trong file `config/database.php`

## Troubleshooting

### Lỗi kết nối
- Kiểm tra XAMPP đã start chưa
- Kiểm tra tên database có đúng không
- Kiểm tra username/password

### Lỗi truy vấn
- Kiểm tra cú pháp SQL
- Kiểm tra tên bảng và cột có đúng không
- Kiểm tra quyền truy cập của user

## Ví dụ thực tế

Xem file `example_usage.php` để có ví dụ chi tiết về cách sử dụng với bảng `room` trong database `hoteldb`. 