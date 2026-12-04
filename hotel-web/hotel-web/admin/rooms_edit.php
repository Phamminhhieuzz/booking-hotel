<?php
// Admin: sửa phòng (dùng form chung includes/room_form.php).
require_once '../config/database.php';
require_once '../includes/room_form.php';
requireAdmin();

$db = getDB();
$roomId = (int)($_GET['id'] ?? 0);
$room = $db->fetchOne("SELECT r.*, i.RoomImageName FROM Room r LEFT JOIN RoomImage i ON r.RoomImageID = i.RoomImageID WHERE r.RoomID = ?", [$roomId]);
if (!$room) {
    header('Location: rooms_manage.php');
    exit();
}
$roomTypes = $db->fetchAll("SELECT RoomTypeID, TypeName FROM RoomType ORDER BY RoomTypeID");
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$input, $errors] = save_room_form($db, $roomId, $room['RoomImageID'] !== null ? (int)$room['RoomImageID'] : null);
    if (!$errors) {
        header('Location: rooms_manage.php?saved=' . urlencode($input['RoomNumber']));
        exit();
    }
    $room = $input + $room;
}

layout_head('Sửa phòng ' . $room['RoomNumber'], 'admin');
?>
<div class="container" style="max-width: 860px">
    <header class="admin-head">
        <div>
            <h1>Sửa phòng <?= e($room['RoomNumber']) ?></h1>
            <p>Đổi giá, trạng thái hoặc ảnh. Thay đổi áp dụng ngay trên trang khách.</p>
        </div>
        <a href="../room_detail.php?id=<?= $roomId ?>" class="btn btn-outline-primary"><i class="fa-solid fa-eye" aria-hidden="true"></i>Xem như khách</a>
    </header>
    <?= room_form($room, $roomTypes, $errors, $room['RoomImageName'] ?? null, 'Lưu thay đổi') ?>
</div>
<?php layout_foot('admin'); ?>
