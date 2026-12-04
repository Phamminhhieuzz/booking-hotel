<?php
/**
 * Ví dụ sử dụng Database Connection
 * Example usage of Database Connection
 */

require_once __DIR__ . '/../hotel-web/hotel-web/config/database.php';

// Lấy kết nối database
$db = getDB();

echo "<h2>Ví dụ sử dụng Database Connection</h2>";

// 1. Lấy tất cả phòng
echo "<h3>1. Lấy tất cả phòng:</h3>";
try {
    $rooms = $db->fetchAll("SELECT * FROM room");
    echo "<table border='1'>";
    echo "<tr><th>RoomID</th><th>RoomNumber</th><th>Price</th><th>RoomTypeID</th><th>Rate</th><th>Status</th></tr>";
    foreach ($rooms as $room) {
        echo "<tr>";
        echo "<td>" . $room['RoomID'] . "</td>";
        echo "<td>" . $room['RoomNumber'] . "</td>";
        echo "<td>" . number_format($room['Price']) . " VND</td>";
        echo "<td>" . $room['RoomTypeID'] . "</td>";
        echo "<td>" . $room['Rate'] . "</td>";
        echo "<td>" . $room['Status'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} catch (Exception $e) {
    echo "Lỗi: " . $e->getMessage();
}

// 2. Tìm phòng theo giá
echo "<h3>2. Tìm phòng có giá dưới 1,000,000 VND:</h3>";
try {
    $cheapRooms = $db->fetchAll("SELECT * FROM room WHERE Price < ?", [1000000]);
    echo "<table border='1'>";
    echo "<tr><th>RoomID</th><th>RoomNumber</th><th>Price</th><th>Rate</th></tr>";
    foreach ($cheapRooms as $room) {
        echo "<tr>";
        echo "<td>" . $room['RoomID'] . "</td>";
        echo "<td>" . $room['RoomNumber'] . "</td>";
        echo "<td>" . number_format($room['Price']) . " VND</td>";
        echo "<td>" . $room['Rate'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} catch (Exception $e) {
    echo "Lỗi: " . $e->getMessage();
}

// 3. Lấy phòng có rating cao nhất
echo "<h3>3. Phòng có rating cao nhất:</h3>";
try {
    $bestRoom = $db->fetchOne("SELECT * FROM room ORDER BY Rate DESC LIMIT 1");
    if ($bestRoom) {
        echo "Phòng số: " . $bestRoom['RoomNumber'] . "<br>";
        echo "Giá: " . number_format($bestRoom['Price']) . " VND<br>";
        echo "Rating: " . $bestRoom['Rate'] . "/5<br>";
        echo "Trạng thái: " . $bestRoom['Status'];
    }
} catch (Exception $e) {
    echo "Lỗi: " . $e->getMessage();
}

// 4. Ví dụ thêm phòng mới (comment để tránh thêm dữ liệu test)
echo "<h3>4. Ví dụ thêm phòng mới (đã comment):</h3>";
/*
try {
    $newRoom = [
        'RoomNumber' => '501',
        'Price' => 1500000.00,
        'RoomTypeID' => 3,
        'RoomImageID' => 5,
        'Rate' => 4.9,
        'Status' => 'Available'
    ];
    
    $roomId = $db->insert('room', $newRoom);
    echo "Đã thêm phòng mới với ID: " . $roomId;
} catch (Exception $e) {
    echo "Lỗi: " . $e->getMessage();
}
*/

// 5. Ví dụ cập nhật giá phòng
echo "<h3>5. Ví dụ cập nhật giá phòng (đã comment):</h3>";
/*
try {
    $updateData = ['Price' => 550000.00];
    $db->update('room', $updateData, 'RoomID = ?', [1]);
    echo "Đã cập nhật giá phòng ID 1";
} catch (Exception $e) {
    echo "Lỗi: " . $e->getMessage();
}
*/

// 6. Test kết nối
echo "<h3>6. Test kết nối:</h3>";
testConnection();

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
table {
    border-collapse: collapse;
    margin: 10px 0;
    background-color: white;
}
th, td {
    padding: 8px;
    text-align: left;
    border: 1px solid #ddd;
}
th {
    background-color: #4CAF50;
    color: white;
}
tr:nth-child(even) {
    background-color: #f2f2f2;
}
</style> 