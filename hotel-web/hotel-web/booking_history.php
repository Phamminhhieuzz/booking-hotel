<?php
// Đặt phòng của tôi: danh sách đơn của người đang đăng nhập, huỷ đơn còn hiệu lực.
require_once 'config/database.php';
require_once 'includes/layout.php';
requireLogin();

$db = getDB();
$userId = $_SESSION['user_id'];
$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_booking_id'])) {
    $cancelId = (int)$_POST['cancel_booking_id'];
    // Chỉ huỷ được đơn của chính mình và đơn còn hiệu lực
    $booking = $db->fetchOne("SELECT BookingStatus FROM Booking WHERE BookingID = ? AND UserID = ?", [$cancelId, $userId]);
    if ($booking && in_array($booking['BookingStatus'], ACTIVE_BOOKING, true)) {
        $db->update('Booking', ['BookingStatus' => 'Cancelled'], 'BookingID = ?', [$cancelId]);
        $message = ['success', 'Đã huỷ đơn #' . $cancelId . '.'];
    } else {
        $message = ['danger', 'Không thể huỷ đơn này.'];
    }
}

$bookings = $db->fetchAll("SELECT b.*, r.RoomNumber, r.Price, rt.TypeName, ri.RoomImageName
    FROM Booking b
    LEFT JOIN Room r ON b.RoomID = r.RoomID
    LEFT JOIN RoomType rt ON r.RoomTypeID = rt.RoomTypeID
    LEFT JOIN RoomImage ri ON r.RoomImageID = ri.RoomImageID
    WHERE b.UserID = ?
    ORDER BY b.Checkin DESC, b.BookingID DESC", [$userId]);

layout_head('Đặt phòng của tôi');
?>
<div class="container">
    <header class="page-head">
        <h1>Đặt phòng của tôi</h1>
        <p class="text-muted mb-0">Theo dõi trạng thái và huỷ các đơn chưa hoàn thành.</p>
    </header>

    <?php if ($message): ?><?= alert_box($message[0], $message[1]) ?><?php endif; ?>

    <?php if ($bookings): ?>
        <div class="d-flex flex-column gap-3">
            <?php foreach ($bookings as $b):
                $n = nights($b['Checkin'], $b['Checkout']);
                $total = $b['TotalAmount'] ?? $b['Price'] * $n; ?>
                <article class="surface booking-item">
                    <?= room_photo($b['RoomImageName'], 'Phòng ' . $b['RoomNumber']) ?>
                    <div>
                        <p class="text-muted small mb-1">Mã đơn #<?= (int)$b['BookingID'] ?> · đặt ngày <?= vn_date($b['BookingDate']) ?></p>
                        <h2>Phòng <?= e($b['RoomNumber']) ?> <span class="text-muted fw-normal">· <?= e($b['TypeName']) ?></span></h2>
                        <p class="booking-meta">
                            <span><i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i><?= vn_date($b['Checkin']) ?></span>
                            <span><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i><?= vn_date($b['Checkout']) ?></span>
                            <span><i class="fa-solid fa-moon" aria-hidden="true"></i><?= $n ?> đêm</span>
                            <span><i class="fa-solid fa-user-group" aria-hidden="true"></i><?= (int)$b['NumberOfGuests'] ?> khách</span>
                        </p>
                    </div>
                    <div class="booking-side">
                        <?= status_badge(BOOKING_STATUS, $b['BookingStatus']) ?>
                        <p class="price mb-0"><strong><?= vnd($total) ?></strong></p>
                        <?php if (in_array($b['BookingStatus'], ACTIVE_BOOKING, true)): ?>
                            <form method="post" onsubmit="return confirm('Huỷ đơn #<?= (int)$b['BookingID'] ?>?');">
                                <input type="hidden" name="cancel_booking_id" value="<?= (int)$b['BookingID'] ?>">
                                <button type="submit" class="btn btn-danger-soft"><i class="fa-solid fa-xmark" aria-hidden="true"></i>Huỷ đơn</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="surface empty-state">
            <i class="fa-solid fa-calendar-xmark" aria-hidden="true"></i>
            <h2>Bạn chưa có đặt phòng nào</h2>
            <p>Chọn một phòng ưng ý và giữ chỗ ngay hôm nay.</p>
            <a href="rooms.php" class="btn btn-primary">Xem phòng</a>
        </div>
    <?php endif; ?>
</div>
<?php layout_foot(); ?>
