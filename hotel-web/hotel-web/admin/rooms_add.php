<?php
// Admin: thêm phòng mới (dùng form chung includes/room_form.php).
require_once '../config/database.php';
require_once '../includes/room_form.php';
requireAdmin();

$db = getDB();
$roomTypes = $db->fetchAll("SELECT RoomTypeID, TypeName FROM RoomType ORDER BY RoomTypeID");
$room = ['Status' => 'Available', 'Rate' => '0'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$room, $errors] = save_room_form($db, null, null);
    if (!$errors) {
        header('Location: rooms_manage.php?saved=' . urlencode($room['RoomNumber']));
        exit();
    }
}

layout_head('Thêm phòng', 'admin');
?>
<div class="container" style="max-width: 860px">
    <header class="admin-head">
        <div>
            <h1>Thêm phòng</h1>
            <p>Phòng mới hiện ngay trên trang khách khi ở trạng thái "Còn trống".</p>
        </div>
    </header>
    <?= room_form($room, $roomTypes, $errors, null, 'Thêm phòng') ?>
</div>
<?php layout_foot('admin'); ?>
