<?php
// Admin: xoá phòng. Chỉ nhận POST (link GET có thể bị lừa bấm) và không xoá phòng đã có đơn
// vì khoá ngoại ON DELETE CASCADE sẽ xoá luôn lịch sử đặt phòng.
require_once '../config/database.php';
require_once '../includes/auth_check.php';
requireAdmin();

$roomId = (int)($_POST['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $roomId <= 0) {
    header('Location: rooms_manage.php');
    exit();
}

$db = getDB();
if ($db->fetchOne("SELECT 1 FROM Booking WHERE RoomID = ? LIMIT 1", [$roomId])) {
    header('Location: rooms_manage.php?error=has_bookings');
    exit();
}
$db->delete('Room', 'RoomID = ?', [$roomId]);
header('Location: rooms_manage.php?deleted=1');
exit();
