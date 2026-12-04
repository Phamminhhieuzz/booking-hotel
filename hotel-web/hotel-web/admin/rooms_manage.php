<?php
// Admin: danh sách phòng (trang đầu của khu quản trị).
require_once '../config/database.php';
require_once '../includes/layout.php';
requireAdmin();

$db = getDB();
$rooms = $db->fetchAll("SELECT r.*, t.TypeName, i.RoomImageName,
        (SELECT COUNT(*) FROM Booking b WHERE b.RoomID = r.RoomID) AS BookingCount
    FROM Room r
    LEFT JOIN RoomType t ON r.RoomTypeID = t.RoomTypeID
    LEFT JOIN RoomImage i ON r.RoomImageID = i.RoomImageID
    ORDER BY r.RoomNumber");

layout_head('Quản lý phòng', 'admin');
?>
<div class="container">
    <header class="admin-head">
        <div>
            <h1>Phòng</h1>
            <p><?= count($rooms) ?> phòng · giá, trạng thái và ảnh hiển thị cho khách.</p>
        </div>
        <a href="rooms_add.php" class="btn btn-primary"><i class="fa-solid fa-plus" aria-hidden="true"></i>Thêm phòng</a>
    </header>

    <?php if (isset($_GET['saved'])): ?><?= alert_box('success', 'Đã lưu phòng ' . $_GET['saved'] . '.') ?><?php endif; ?>
    <?php if (isset($_GET['deleted'])): ?><?= alert_box('success', 'Đã xoá phòng.') ?><?php endif; ?>
    <?php if (($_GET['error'] ?? '') === 'has_bookings'): ?><?= alert_box('danger', 'Không xoá được: phòng đã có đơn đặt. Hãy chuyển trạng thái sang "Bảo trì" để ngừng nhận khách.') ?><?php endif; ?>

    <div class="surface table-wrap">
        <table class="table table-modern">
            <thead>
                <tr><th>Phòng</th><th>Loại</th><th class="text-end">Giá / đêm</th><th>Đánh giá</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr>
            </thead>
            <tbody>
                <?php foreach ($rooms as $room): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <?= room_photo($room['RoomImageName'], 'Phòng ' . $room['RoomNumber'], 'table-thumb') ?>
                                <div><strong><?= e($room['RoomNumber']) ?></strong><br><small class="text-muted"><?= (int)$room['BookingCount'] ?> đơn</small></div>
                            </div>
                        </td>
                        <td><?= e($room['TypeName']) ?></td>
                        <td class="text-end tabular"><?= vnd($room['Price']) ?></td>
                        <td><?= stars($room['Rate']) ?></td>
                        <td><?= status_badge(ROOM_STATUS, $room['Status']) ?></td>
                        <td>
                            <div class="row-actions">
                                <a href="rooms_edit.php?id=<?= (int)$room['RoomID'] ?>" class="btn btn-outline-primary btn-icon" aria-label="Sửa phòng <?= e($room['RoomNumber']) ?>" title="Sửa"><i class="fa-solid fa-pen" aria-hidden="true"></i></a>
                                <a href="../room_detail.php?id=<?= (int)$room['RoomID'] ?>" class="btn btn-outline-primary btn-icon" aria-label="Xem phòng <?= e($room['RoomNumber']) ?> như khách" title="Xem như khách"><i class="fa-solid fa-eye" aria-hidden="true"></i></a>
                                <form method="post" action="rooms_delete.php" onsubmit="return confirm('Xoá phòng <?= e($room['RoomNumber']) ?>?');">
                                    <input type="hidden" name="id" value="<?= (int)$room['RoomID'] ?>">
                                    <button type="submit" class="btn btn-danger-soft btn-icon" aria-label="Xoá phòng <?= e($room['RoomNumber']) ?>" title="Xoá"><i class="fa-solid fa-trash" aria-hidden="true"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php layout_foot('admin'); ?>
