<?php
require_once __DIR__ . '/../hotel-web/hotel-web/config/database.php';

echo "<h2>🔄 Đổi tên file ảnh phòng</h2>";

$db = getDB();
$imgDir = 'img/';

// Lấy danh sách file ảnh hiện có
$availableImages = [];
if (is_dir($imgDir)) {
    $files = scandir($imgDir);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..' && in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif'])) {
            $availableImages[] = $file;
        }
    }
}

echo "<h3>1. File ảnh hiện có:</h3>";
foreach ($availableImages as $img) {
    echo "- " . $img . "<br>";
}
echo "<br>";

// Đổi tên file thành tên đơn giản
echo "<h3>2. Đổi tên file:</h3>";
$newNames = [];
$counter = 1;

foreach ($availableImages as $oldName) {
    $extension = strtolower(pathinfo($oldName, PATHINFO_EXTENSION));
    $newName = "room_" . $counter . "." . $extension;
    
    if (rename($imgDir . $oldName, $imgDir . $newName)) {
        echo "✅ Đổi tên: " . $oldName . " → " . $newName . "<br>";
        $newNames[] = $newName;
    } else {
        echo "❌ Lỗi đổi tên: " . $oldName . "<br>";
    }
    $counter++;
}

echo "<br><h3>3. Cập nhật database:</h3>";

// Xóa tất cả bản ghi cũ trong RoomImage
$db->query("DELETE FROM RoomImage");
echo "✅ Đã xóa tất cả bản ghi cũ trong bảng RoomImage<br>";

// Thêm các ảnh mới vào database
foreach ($newNames as $imageName) {
    $imageId = $db->insert('RoomImage', ['RoomImageName' => $imageName]);
    echo "✅ Đã thêm ảnh: " . $imageName . " (ID: " . $imageId . ")<br>";
}

// Gán ảnh cho các phòng
echo "<br><h3>4. Gán ảnh cho phòng:</h3>";
$rooms = $db->fetchAll("SELECT RoomID, RoomNumber FROM Room ORDER BY RoomID");
$imageIds = $db->fetchAll("SELECT RoomImageID FROM RoomImage ORDER BY RoomImageID");

foreach ($rooms as $index => $room) {
    $imageId = $imageIds[$index % count($imageIds)]['RoomImageID'];
    $db->update('Room', ['RoomImageID' => $imageId], 'RoomID = ?', [$room['RoomID']]);
    echo "✅ Đã gán ảnh cho phòng " . $room['RoomNumber'] . "<br>";
}

echo "<br><h3>🎉 Hoàn thành!</h3>";
echo "Bây giờ bạn có thể truy cập:<br>";
echo "- <a href='rooms.php'>Trang danh sách phòng</a><br>";
echo "- <a href='index.php'>Trang chủ</a><br>";
echo "- <a href='fix_room_images.php'>Kiểm tra lại ảnh</a>";
?>
