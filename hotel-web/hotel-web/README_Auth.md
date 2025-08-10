# Hệ thống Đăng ký và Đăng nhập - Hotel Management

## 📁 Cấu trúc file

```
Hotel-Web/
├── auth/
│   ├── login.php          # Trang đăng nhập
│   ├── register.php       # Trang đăng ký
│   └── logout.php         # Script đăng xuất
├── includes/
│   └── auth_check.php     # File kiểm tra xác thực
├── config/
│   └── database.php       # Kết nối database
├── setup_database.php     # Script khởi tạo database
├── index.php              # Trang chủ
└── README_Auth.md         # File hướng dẫn này
```

## 🚀 Cách sử dụng

### 1. Thiết lập ban đầu

1. **Chạy script setup database:**
   ```
   http://localhost/Hotel-Web/setup_database.php
   ```

2. **Script sẽ tạo:**
   - 2 roles: Admin (ID=1), User (ID=2)
   - Tài khoản Admin mặc định: `admin` / `admin123`
   - Các loại phòng mặc định
   - Các dịch vụ mặc định

### 2. Đăng ký tài khoản mới

- Truy cập: `http://localhost/Hotel-Web/auth/register.php`
- Điền thông tin cá nhân
- Hệ thống sẽ tự động hash mật khẩu
- Tài khoản mới sẽ có role "User"

### 3. Đăng nhập

- Truy cập: `http://localhost/Hotel-Web/auth/login.php`
- Sử dụng tài khoản đã đăng ký
- Hoặc dùng tài khoản Admin: `admin` / `admin123`

## 🔐 Tính năng bảo mật

### Password Hashing
```php
// Mã hóa mật khẩu khi đăng ký
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Xác thực mật khẩu khi đăng nhập
if (password_verify($password, $user['Password'])) {
    // Đăng nhập thành công
}
```

### Session Management
```php
// Tạo session khi đăng nhập
$_SESSION['user_id'] = $user['UserID'];
$_SESSION['user_name'] = $user['FullName'];
$_SESSION['user_account'] = $user['NameAccount'];
$_SESSION['user_role'] = $user['RoleName'];
$_SESSION['user_role_id'] = $user['RoleID'];

// Xóa session khi đăng xuất
session_destroy();
```

### SQL Injection Protection
```php
// Sử dụng prepared statements
$user = $db->fetchOne(
    "SELECT u.*, r.RoleName FROM User u 
     LEFT JOIN Role r ON u.RoleID = r.RoleID 
     WHERE u.NameAccount = ?", 
    [$nameAccount]
);
```

## 👥 Hệ thống phân quyền

### Roles
- **Admin (RoleID = 1):** Quyền quản trị toàn bộ hệ thống
- **User (RoleID = 2):** Quyền người dùng thông thường

### Kiểm tra quyền
```php
// Kiểm tra đã đăng nhập
if (isLoggedIn()) {
    // User đã đăng nhập
}

// Kiểm tra quyền admin
if (isAdmin()) {
    // User có quyền admin
}

// Bắt buộc đăng nhập
requireLogin();

// Bắt buộc quyền admin
requireAdmin();
```

## 📊 Database Schema

### Bảng User
```sql
CREATE TABLE User (
    UserID INT PRIMARY KEY AUTO_INCREMENT,
    FullName VARCHAR(100),
    NameAccount VARCHAR(50) UNIQUE,
    Password VARCHAR(100),
    PhoneNumber VARCHAR(20),
    Address VARCHAR(255),
    Email VARCHAR(100) UNIQUE,
    RoleID INT,
    FOREIGN KEY (RoleID) REFERENCES Role(RoleID)
);
```

### Bảng Role
```sql
CREATE TABLE Role (
    RoleID INT PRIMARY KEY AUTO_INCREMENT,
    RoleName VARCHAR(50)
);
```

## 🎨 Giao diện

### Features
- **Responsive Design:** Tương thích mobile và desktop
- **Modern UI:** Sử dụng Bootstrap 5 và Font Awesome
- **Gradient Background:** Giao diện đẹp mắt
- **Form Validation:** Kiểm tra dữ liệu real-time
- **Password Toggle:** Hiển thị/ẩn mật khẩu

### Components
- **Login Form:** Đăng nhập với validation
- **Register Form:** Đăng ký với kiểm tra trùng lặp
- **User Dashboard:** Hiển thị thông tin user
- **Navigation:** Menu responsive với trạng thái đăng nhập

## 🔧 API Functions

### Authentication Functions
```php
// Kiểm tra đăng nhập
isLoggedIn()

// Kiểm tra quyền admin
isAdmin()

// Lấy thông tin user hiện tại
getCurrentUser()

// Bắt buộc đăng nhập
requireLogin($redirect_url)

// Bắt buộc quyền admin
requireAdmin($redirect_url)
```

### Database Functions
```php
// Lấy kết nối database
$db = getDB();

// Thêm user mới
$userId = $db->insert('User', $userData);

// Tìm user theo tài khoản
$user = $db->fetchOne("SELECT * FROM User WHERE NameAccount = ?", [$nameAccount]);

// Cập nhật thông tin user
$db->update('User', $updateData, 'UserID = ?', [$userId]);
```

## 🛠️ Troubleshooting

### Lỗi thường gặp

1. **Lỗi kết nối database:**
   - Kiểm tra XAMPP đã start chưa
   - Kiểm tra database `hoteldb` đã tạo chưa
   - Kiểm tra cấu hình trong `config/database.php`

2. **Lỗi đăng ký:**
   - Kiểm tra tên tài khoản/email đã tồn tại chưa
   - Kiểm tra validation rules
   - Kiểm tra quyền ghi database

3. **Lỗi đăng nhập:**
   - Kiểm tra tài khoản/mật khẩu
   - Kiểm tra session configuration
   - Kiểm tra PHP error logs

### Debug
```php
// Bật error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Kiểm tra session
var_dump($_SESSION);

// Kiểm tra database connection
testConnection();
```

## 📝 Ví dụ sử dụng

### Tạo trang bảo vệ
```php
<?php
require_once 'includes/auth_check.php';

// Bắt buộc đăng nhập
requireLogin();

// Bắt buộc quyền admin (nếu cần)
requireAdmin();

// Lấy thông tin user
$user = getCurrentUser();

// Hiển thị nội dung
echo "Xin chào " . $user['name'];
?>
```

### Kiểm tra quyền trong template
```php
<?php if (isLoggedIn()): ?>
    <p>Xin chào, <?php echo htmlspecialchars(getCurrentUser()['name']); ?></p>
    <a href="auth/logout.php">Đăng xuất</a>
<?php else: ?>
    <a href="auth/login.php">Đăng nhập</a>
    <a href="auth/register.php">Đăng ký</a>
<?php endif; ?>
```

## 🔄 Cập nhật và mở rộng

### Thêm role mới
1. Thêm vào bảng `Role`
2. Cập nhật logic phân quyền trong `auth_check.php`
3. Thêm validation cho role mới

### Thêm trường user
1. Cập nhật bảng `User`
2. Cập nhật form đăng ký
3. Cập nhật session data

### Tích hợp với hệ thống khác
- Booking system
- Payment system
- Feedback system
- Admin panel

## 📞 Hỗ trợ

Nếu gặp vấn đề, hãy kiểm tra:
1. PHP error logs
2. MySQL error logs
3. Browser console
4. Network tab trong Developer Tools 