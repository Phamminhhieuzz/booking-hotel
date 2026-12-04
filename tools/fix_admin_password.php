<?php
require_once __DIR__ . '/../hotel-web/hotel-web/config/database.php';

echo "<h2>🔧 Sửa mật khẩu Admin</h2>";

$db = getDB();

// Kiểm tra tài khoản admin hiện tại
echo "<h3>1. Kiểm tra tài khoản admin:</h3>";
$admin = $db->fetchOne("SELECT * FROM User WHERE NameAccount = 'admin'");
if ($admin) {
    echo "✅ Tìm thấy tài khoản admin:<br>";
    echo "- UserID: " . $admin['UserID'] . "<br>";
    echo "- NameAccount: " . $admin['NameAccount'] . "<br>";
    echo "- FullName: " . $admin['FullName'] . "<br>";
    echo "- Password: " . $admin['Password'] . "<br>";
    echo "- RoleID: " . $admin['RoleID'] . "<br>";
    echo "<br>";
} else {
    echo "❌ Không tìm thấy tài khoản admin!<br>";
    exit;
}

// Kiểm tra xem mật khẩu đã được hash chưa
echo "<h3>2. Kiểm tra mật khẩu:</h3>";
if (password_verify('123456', $admin['Password'])) {
    echo "✅ Mật khẩu đã được hash đúng!<br>";
    echo "Bạn có thể đăng nhập với:<br>";
    echo "- Tài khoản: admin<br>";
    echo "- Mật khẩu: 123456<br>";
} else {
    echo "❌ Mật khẩu chưa được hash!<br>";
    echo "Đang sửa mật khẩu...<br>";
    
    // Hash mật khẩu mới
    $hashedPassword = password_hash('123456', PASSWORD_DEFAULT);
    
    // Cập nhật mật khẩu trong database
    $db->update('User', ['Password' => $hashedPassword], 'UserID = ?', [$admin['UserID']]);
    
    echo "✅ Đã cập nhật mật khẩu thành công!<br>";
    echo "Bây giờ bạn có thể đăng nhập với:<br>";
    echo "- Tài khoản: admin<br>";
    echo "- Mật khẩu: 123456<br>";
}

// Kiểm tra lại sau khi sửa
echo "<h3>3. Kiểm tra lại:</h3>";
$updatedAdmin = $db->fetchOne("SELECT * FROM User WHERE NameAccount = 'admin'");
if (password_verify('123456', $updatedAdmin['Password'])) {
    echo "✅ Mật khẩu đã được sửa thành công!<br>";
} else {
    echo "❌ Vẫn có lỗi với mật khẩu!<br>";
}

// Hiển thị tất cả tài khoản
echo "<h3>4. Danh sách tất cả tài khoản:</h3>";
$users = $db->fetchAll("SELECT UserID, NameAccount, FullName, RoleID, Password FROM User ORDER BY UserID");
foreach ($users as $user) {
    $passwordStatus = password_verify('123456', $user['Password']) ? "✅ Đã hash" : "❌ Chưa hash";
    echo "- ID: " . $user['UserID'] . ", Account: " . $user['NameAccount'] . ", Name: " . $user['FullName'] . ", Role: " . $user['RoleID'] . ", Password: " . $passwordStatus . "<br>";
}

echo "<br><h3>🎉 Hoàn thành!</h3>";
echo "Bây giờ bạn có thể:<br>";
echo "- <a href='auth/login.php'>Đăng nhập</a> với tài khoản admin<br>";
echo "- <a href='index.php'>Về trang chủ</a><br>";
echo "- <a href='admin/rooms_manage.php'>Truy cập trang admin</a> (sau khi đăng nhập)";
?>
