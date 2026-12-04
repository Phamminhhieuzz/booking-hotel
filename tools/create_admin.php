<?php
require_once __DIR__ . '/../hotel-web/hotel-web/config/database.php';

echo "<h2>👑 Tạo tài khoản Admin mới</h2>";

$db = getDB();

// Kiểm tra xem đã có admin chưa
echo "<h3>1. Kiểm tra tài khoản admin hiện tại:</h3>";
$existingAdmin = $db->fetchOne("SELECT * FROM User WHERE NameAccount = 'admin'");
if ($existingAdmin) {
    echo "⚠️ Đã có tài khoản admin tồn tại:<br>";
    echo "- UserID: " . $existingAdmin['UserID'] . "<br>";
    echo "- NameAccount: " . $existingAdmin['NameAccount'] . "<br>";
    echo "- FullName: " . $existingAdmin['FullName'] . "<br>";
    echo "- RoleID: " . $existingAdmin['RoleID'] . "<br>";
    echo "<br>";
} else {
    echo "✅ Chưa có tài khoản admin, sẽ tạo mới.<br><br>";
}

// Tạo tài khoản admin mới
echo "<h3>2. Tạo tài khoản admin mới:</h3>";

// Kiểm tra xem có role admin không
$adminRole = $db->fetchOne("SELECT * FROM Role WHERE RoleName = 'Admin' OR RoleID = 1");
if (!$adminRole) {
    echo "❌ Không tìm thấy role Admin!<br>";
    echo "Đang tạo role Admin...<br>";
    $roleId = $db->insert('Role', ['RoleName' => 'Admin']);
    echo "✅ Đã tạo role Admin với ID: " . $roleId . "<br>";
} else {
    $roleId = $adminRole['RoleID'];
    echo "✅ Tìm thấy role Admin với ID: " . $roleId . "<br>";
}

// Tạo tài khoản admin
$adminData = [
    'FullName' => 'Administrator',
    'NameAccount' => 'admin',
    'Password' => password_hash('123456', PASSWORD_DEFAULT),
    'PhoneNumber' => '0123456789',
    'Address' => 'Hà Nội, Việt Nam',
    'Email' => 'admin@hotel.com',
    'RoleID' => $roleId,
    'CreatedAt' => date('Y-m-d H:i:s'),
    'UpdatedAt' => date('Y-m-d H:i:s')
];

try {
    $adminId = $db->insert('User', $adminData);
    echo "✅ Đã tạo tài khoản admin thành công!<br>";
    echo "- UserID: " . $adminId . "<br>";
    echo "- NameAccount: admin<br>";
    echo "- Password: 123456 (đã được hash)<br>";
    echo "- RoleID: " . $roleId . "<br>";
} catch (Exception $e) {
    echo "❌ Lỗi tạo tài khoản admin: " . $e->getMessage() . "<br>";
}

// Kiểm tra lại
echo "<h3>3. Kiểm tra tài khoản admin:</h3>";
$newAdmin = $db->fetchOne("SELECT * FROM User WHERE NameAccount = 'admin'");
if ($newAdmin) {
    echo "✅ Tài khoản admin đã được tạo:<br>";
    echo "- UserID: " . $newAdmin['UserID'] . "<br>";
    echo "- NameAccount: " . $newAdmin['NameAccount'] . "<br>";
    echo "- FullName: " . $newAdmin['FullName'] . "<br>";
    echo "- RoleID: " . $newAdmin['RoleID'] . "<br>";
    
    // Test đăng nhập
    if (password_verify('123456', $newAdmin['Password'])) {
        echo "✅ Mật khẩu hoạt động bình thường!<br>";
    } else {
        echo "❌ Có vấn đề với mật khẩu!<br>";
    }
} else {
    echo "❌ Không tìm thấy tài khoản admin!<br>";
}

// Hiển thị tất cả tài khoản
echo "<h3>4. Danh sách tất cả tài khoản:</h3>";
$users = $db->fetchAll("SELECT u.*, r.RoleName FROM User u LEFT JOIN Role r ON u.RoleID = r.RoleID ORDER BY u.UserID");
foreach ($users as $user) {
    echo "- ID: " . $user['UserID'] . ", Account: " . $user['NameAccount'] . ", Name: " . $user['FullName'] . ", Role: " . $user['RoleName'] . "<br>";
}

echo "<br><h3>🎉 Hoàn thành!</h3>";
echo "Thông tin đăng nhập admin:<br>";
echo "- <strong>Tài khoản:</strong> admin<br>";
echo "- <strong>Mật khẩu:</strong> 123456<br><br>";
echo "Bạn có thể:<br>";
echo "- <a href='auth/login.php'>Đăng nhập</a> với tài khoản admin<br>";
echo "- <a href='index.php'>Về trang chủ</a><br>";
echo "- <a href='admin/rooms_manage.php'>Truy cập trang admin</a> (sau khi đăng nhập)<br>";
echo "- <a href='fix_admin_password.php'>Sửa mật khẩu admin</a> (nếu cần)";
?>
