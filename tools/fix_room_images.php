<?php
require_once __DIR__ . '/../hotel-web/hotel-web/config/database.php';

echo "<h2>🔧 Sửa lỗi hiển thị ảnh phòng</h2>";

$db = getDB();

// 1. Kiểm tra các file ảnh có sẵn
echo "<h3>1. Kiểm tra file ảnh có sẵn:</h3>";
$imgDir = 'img/';
$availableImages = [];
if (is_dir($imgDir)) {
    $files = scandir($imgDir);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..' && in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif'])) {
            $availableImages[] = $file;
        }
    }
}

echo "✅ Tìm thấy " . count($availableImages) . " file ảnh:<br>";
foreach ($availableImages as $img) {
    echo "- " . $img . "<br>";
}
echo "<br>";

// 2. Kiểm tra dữ liệu trong bảng RoomImage
echo "<h3>2. Kiểm tra dữ liệu trong bảng RoomImage:</h3>";
$roomImages = $db->fetchAll("SELECT * FROM RoomImage ORDER BY RoomImageID");
echo "✅ Có " . count($roomImages) . " bản ghi trong bảng RoomImage:<br>";
foreach ($roomImages as $img) {
    echo "- ID: " . $img['RoomImageID'] . ", Tên: " . $img['RoomImageName'] . "<br>";
}
echo "<br>";

// 3. Kiểm tra các phòng và ảnh của chúng
echo "<h3>3. Kiểm tra phòng và ảnh:</h3>";
$rooms = $db->fetchAll("SELECT r.*, t.TypeName, i.RoomImageName FROM Room r
    LEFT JOIN RoomType t ON r.RoomTypeID = t.RoomTypeID
    LEFT JOIN RoomImage i ON r.RoomImageID = i.RoomImageID
    ORDER BY r.RoomID ASC");

echo "✅ Có " . count($rooms) . " phòng trong database:<br>";
foreach ($rooms as $room) {
    $imageStatus = $room['RoomImageName'] ? "✅ Có ảnh: " . $room['RoomImageName'] : "❌ Không có ảnh";
    $fileExists = $room['RoomImageName'] && in_array($room['RoomImageName'], $availableImages) ? "✅ File tồn tại" : "❌ File không tồn tại";
    echo "- Phòng " . $room['RoomNumber'] . ": " . $imageStatus . " | " . $fileExists . "<br>";
}
echo "<br>";

// 4. Sửa lỗi - Gán ảnh cho các phòng không có ảnh
echo "<h3>4. Sửa lỗi - Gán ảnh cho phòng:</h3>";

if (empty($availableImages)) {
    echo "❌ Không có file ảnh nào trong thư mục img/!<br>";
    echo "Vui lòng thêm ảnh vào thư mục img/ trước khi chạy script này.<br>";
} else {
    $fixedCount = 0;
    
    foreach ($rooms as $room) {
        // Nếu phòng không có ảnh hoặc file ảnh không tồn tại
        if (!$room['RoomImageName'] || !in_array($room['RoomImageName'], $availableImages)) {
            // Chọn ảnh ngẫu nhiên từ danh sách có sẵn
            $randomImage = $availableImages[array_rand($availableImages)];
            
            // Kiểm tra xem ảnh này đã có trong bảng RoomImage chưa
            $existingImage = $db->fetchOne("SELECT RoomImageID FROM RoomImage WHERE RoomImageName = ?", [$randomImage]);
            
            if (!$existingImage) {
                // Thêm ảnh mới vào bảng RoomImage
                $imageId = $db->insert('RoomImage', ['RoomImageName' => $randomImage]);
                echo "✅ Đã thêm ảnh mới: " . $randomImage . " (ID: " . $imageId . ")<br>";
            } else {
                $imageId = $existingImage['RoomImageID'];
            }
            
            // Cập nhật phòng với ảnh mới
            $db->update('Room', ['RoomImageID' => $imageId], 'RoomID = ?', [$room['RoomID']]);
            echo "✅ Đã gán ảnh " . $randomImage . " cho phòng " . $room['RoomNumber'] . "<br>";
            $fixedCount++;
        }
    }
    
    if ($fixedCount > 0) {
        echo "<br>🎉 Đã sửa " . $fixedCount . " phòng!<br>";
    } else {
        echo "✅ Tất cả phòng đã có ảnh hợp lệ!<br>";
    }
}

// 5. Kiểm tra kết quả sau khi sửa
echo "<h3>5. Kết quả sau khi sửa:</h3>";
$updatedRooms = $db->fetchAll("SELECT r.*, t.TypeName, i.RoomImageName FROM Room r
    LEFT JOIN RoomType t ON r.RoomTypeID = t.RoomTypeID
    LEFT JOIN RoomImage i ON r.RoomImageID = i.RoomImageID
    ORDER BY r.RoomID ASC");

foreach ($updatedRooms as $room) {
    $imageStatus = $room['RoomImageName'] ? "✅ " . $room['RoomImageName'] : "❌ Không có ảnh";
    echo "- Phòng " . $room['RoomNumber'] . ": " . $imageStatus . "<br>";
}

echo "<br><h3>🎉 Hoàn thành!</h3>";
echo "Bây giờ bạn có thể truy cập <a href='rooms.php'>trang danh sách phòng</a> để xem ảnh.<br>";
echo "Hoặc <a href='index.php'>trang chủ</a> để xem tổng quan.";
?>
