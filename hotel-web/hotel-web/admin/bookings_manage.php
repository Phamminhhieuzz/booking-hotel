<?php
// Admin: toàn bộ đơn đặt phòng, xác nhận / hoàn thành / huỷ đơn còn hiệu lực.
require_once '../config/database.php';
require_once '../includes/layout.php';
requireAdmin();

$db = getDB();
$msg = null;
$actions = ['confirm' => 'Confirmed', 'complete' => 'Completed', 'cancel' => 'Cancelled'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($actions[$_POST['action'] ?? ''])) {
    $id = (int)($_POST['booking_id'] ?? 0);
    $db->update('Booking', ['BookingStatus' => $actions[$_POST['action']]], 'BookingID = ?', [$id]);
    $msg = ['success', 'Đã cập nhật đơn #' . $id . '.'];
}

$filter = $_GET['status'] ?? '';
$where = isset(BOOKING_STATUS[$filter]) ? 'WHERE b.BookingStatus = ?' : '';
$bookings = $db->fetchAll("SELECT b.*, u.FullName, u.PhoneNumber, r.RoomNumber, r.Price, rt.TypeName
    FROM Booking b
    LEFT JOIN User u ON b.UserID = u.UserID
    LEFT JOIN Room r ON b.RoomID = r.RoomID
    LEFT JOIN RoomType rt ON r.RoomTypeID = rt.RoomTypeID
    $where ORDER BY b.Checkin DESC, b.BookingID DESC", $where ? [$filter] : []);

layout_head('Đặt phòng', 'admin');
?>
<div class="container">
    <header class="admin-head">
        <div>
            <h1>Đặt phòng</h1>
            <p><?= count($bookings) ?> đơn<?= $where ? ' · lọc: ' . e(BOOKING_STATUS[$filter][0]) : '' ?></p>
        </div>
        <form method="get" class="d-flex gap-2 align-items-end">
            <div>
                <label for="status" class="form-label">Lọc trạng thái</label>
                <select id="status" name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Tất cả</option>
                    <?php foreach (BOOKING_STATUS as $value => [$label]): if ($value === 'Chờ xác nhận') continue; ?>
                        <option value="<?= e($value) ?>"<?= $filter === $value ? ' selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <noscript><button class="btn btn-outline-primary">Lọc</button></noscript>
        </form>
    </header>
    <?php if ($msg): ?><?= alert_box($msg[0], $msg[1]) ?><?php endif; ?>

    <div class="surface table-wrap">
        <table class="table table-modern">
            <thead>
                <tr><th>Mã</th><th>Khách</th><th>Phòng</th><th>Lưu trú</th><th class="text-end">Tổng tiền</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $b):
                    $n = nights($b['Checkin'], $b['Checkout']);
                    $active = in_array($b['BookingStatus'], ACTIVE_BOOKING, true); ?>
                    <tr>
                        <td class="tabular">#<?= (int)$b['BookingID'] ?></td>
                        <td><strong><?= e($b['FullName']) ?></strong><br><small class="text-muted"><?= e($b['PhoneNumber']) ?></small></td>
                        <td><?= e($b['RoomNumber']) ?><br><small class="text-muted"><?= e($b['TypeName']) ?></small></td>
                        <td class="tabular"><?= vn_date($b['Checkin']) ?> → <?= vn_date($b['Checkout']) ?><br><small class="text-muted"><?= $n ?> đêm · <?= (int)$b['NumberOfGuests'] ?> khách</small></td>
                        <td class="text-end tabular"><?= vnd($b['TotalAmount'] ?? $b['Price'] * $n) ?></td>
                        <td><?= status_badge(BOOKING_STATUS, $b['BookingStatus']) ?></td>
                        <td>
                            <?php if ($active): ?>
                                <form method="post" class="row-actions">
                                    <input type="hidden" name="booking_id" value="<?= (int)$b['BookingID'] ?>">
                                    <?php if ($b['BookingStatus'] !== 'Confirmed'): ?>
                                        <button name="action" value="confirm" class="btn btn-outline-primary btn-icon" aria-label="Xác nhận đơn #<?= (int)$b['BookingID'] ?>" title="Xác nhận"><i class="fa-solid fa-check" aria-hidden="true"></i></button>
                                    <?php endif; ?>
                                    <button name="action" value="complete" class="btn btn-outline-primary btn-icon" aria-label="Đánh dấu hoàn thành đơn #<?= (int)$b['BookingID'] ?>" title="Hoàn thành" onclick="return confirm('Đánh dấu đơn đã hoàn thành?')"><i class="fa-solid fa-flag-checkered" aria-hidden="true"></i></button>
                                    <button name="action" value="cancel" class="btn btn-danger-soft btn-icon" aria-label="Huỷ đơn #<?= (int)$b['BookingID'] ?>" title="Huỷ" onclick="return confirm('Huỷ đơn này?')"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
                                </form>
                            <?php else: ?>
                                <span class="d-block text-end text-muted small">Đã đóng</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$bookings): ?><tr><td colspan="7" class="empty-state">Chưa có đơn nào.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php layout_foot('admin'); ?>
