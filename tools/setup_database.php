<?php
/**
 * Setup Database - Khởi tạo database với dữ liệu mặc định
 */

require_once __DIR__ . '/../hotel-web/hotel-web/config/database.php';

try {
    $db = getDB();
    
    echo "<h2>🔧 Thiết lập Database HotelDB</h2>";
    
    // 1. Thêm các Role mặc định
    echo "<h3>1. Tạo các Role mặc định...</h3>";
    
    $roles = [
        ['RoleName' => 'Admin'],
        ['RoleName' => 'User']
    ];
    
    foreach ($roles as $role) {
        try {
            $db->insert('Role', $role);
            echo "✅ Đã tạo role: " . $role['RoleName'] . "<br>";
        } catch (Exception $e) {
            echo "⚠️ Role " . $role['RoleName'] . " đã tồn tại hoặc có lỗi: " . $e->getMessage() . "<br>";
        }
    }
    
    // 2. Tạo tài khoản Admin mặc định
    echo "<h3>2. Tạo tài khoản Admin mặc định...</h3>";
    
    $adminData = [
        'FullName' => 'Administrator',
        'NameAccount' => 'admin',
        'Password' => password_hash('admin123', PASSWORD_DEFAULT),
        'PhoneNumber' => '0123456789',
        'Address' => 'Hà Nội, Việt Nam',
        'Email' => 'admin@hotel.com',
        'RoleID' => 1 // Admin role
    ];
    
    try {
        $existingAdmin = $db->fetchOne("SELECT UserID FROM User WHERE NameAccount = 'admin'");
        if (!$existingAdmin) {
            $adminId = $db->insert('User', $adminData);
            echo "✅ Đã tạo tài khoản Admin:<br>";
            echo "   - Tài khoản: admin<br>";
            echo "   - Mật khẩu: admin123<br>";
            echo "   - Email: admin@hotel.com<br>";
        } else {
            echo "⚠️ Tài khoản Admin đã tồn tại<br>";
        }
    } catch (Exception $e) {
        echo "❌ Lỗi tạo Admin: " . $e->getMessage() . "<br>";
    }
    
    // 3. Tạo các loại phòng mặc định
    echo "<h3>3. Tạo các loại phòng mặc định...</h3>";
    
    $roomTypes = [
        ['TypeName' => 'Phòng Đơn'],
        ['TypeName' => 'Phòng Đôi'],
        ['TypeName' => 'Phòng Suite'],
        ['TypeName' => 'Phòng VIP']
    ];
    
    foreach ($roomTypes as $type) {
        try {
            $db->insert('RoomType', $type);
            echo "✅ Đã tạo loại phòng: " . $type['TypeName'] . "<br>";
        } catch (Exception $e) {
            echo "⚠️ Loại phòng " . $type['TypeName'] . " đã tồn tại hoặc có lỗi: " . $e->getMessage() . "<br>";
        }
    }
    
    // 4. Tạo các hình ảnh phòng mặc định
    echo "<h3>4. Tạo hình ảnh phòng mặc định...</h3>";
    
    $roomImages = [
        ['RoomImageName' => 'room1.jpg'],
        ['RoomImageName' => 'room2.jpg'],
        ['RoomImageName' => 'room3.jpg'],
        ['RoomImageName' => 'room4.jpg']
    ];
    
    foreach ($roomImages as $image) {
        try {
            $db->insert('RoomImage', $image);
            echo "✅ Đã tạo hình ảnh: " . $image['RoomImageName'] . "<br>";
        } catch (Exception $e) {
            echo "⚠️ Hình ảnh " . $image['RoomImageName'] . " đã tồn tại hoặc có lỗi: " . $e->getMessage() . "<br>";
        }
    }
    
    // 5. Tạo các dịch vụ mặc định
    echo "<h3>5. Tạo các dịch vụ mặc định...</h3>";
    
    $services = [
        [
            'ServiceName' => 'Dịch vụ giặt ủi',
            'ServiceRate' => 4.5,
            'Description' => 'Dịch vụ giặt ủi chuyên nghiệp',
            'Price' => 50000.00
        ],
        [
            'ServiceName' => 'Dịch vụ spa',
            'ServiceRate' => 4.8,
            'Description' => 'Dịch vụ spa thư giãn',
            'Price' => 200000.00
        ],
        [
            'ServiceName' => 'Dịch vụ ăn uống',
            'ServiceRate' => 4.6,
            'Description' => 'Dịch vụ ăn uống tại phòng',
            'Price' => 150000.00
        ]
    ];
    
    foreach ($services as $service) {
        try {
            $db->insert('Service', $service);
            echo "✅ Đã tạo dịch vụ: " . $service['ServiceName'] . "<br>";
        } catch (Exception $e) {
            echo "⚠️ Dịch vụ " . $service['ServiceName'] . " đã tồn tại hoặc có lỗi: " . $e->getMessage() . "<br>";
        }
    }
    
    echo "<h3>🎉 Hoàn thành thiết lập Database!</h3>";
    echo "<p><strong>Thông tin đăng nhập Admin:</strong></p>";
    echo "<ul>";
    echo "<li>Tài khoản: <strong>admin</strong></li>";
    echo "<li>Mật khẩu: <strong>admin123</strong></li>";
    echo "<li>Email: <strong>admin@hotel.com</strong></li>";
    echo "</ul>";
    
    echo "<p><a href='auth/login.php' class='btn btn-primary'>Đăng nhập ngay</a></p>";
    
} catch (Exception $e) {
    echo "<h3>❌ Lỗi thiết lập Database:</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<p>Vui lòng kiểm tra:</p>";
    echo "<ul>";
    echo "<li>XAMPP đã được khởi động chưa?</li>";
    echo "<li>Database 'hoteldb' đã được tạo chưa?</li>";
    echo "<li>Các bảng đã được tạo đúng chưa?</li>";
    echo "</ul>";
}
?>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 20px;
    background-color: #f5f5f5;
}
h2, h3 {
    color: #333;
}
.btn {
    display: inline-block;
    padding: 10px 20px;
    background-color: #007bff;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    margin-top: 10px;
}
.btn:hover {
    background-color: #0056b3;
    color: white;
    text-decoration: none;
}
</style> 