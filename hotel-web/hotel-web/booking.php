<?php
// Đặt phòng: chọn ngày nhận/trả + số khách; chặn trùng lịch và phòng đang bảo trì, lưu tổng tiền theo số đêm.
require_once 'config/database.php';
require_once 'includes/layout.php';
requireLogin();

$db = getDB();
$roomId = (int)($_GET['room_id'] ?? 0);
$room = $db->fetchOne("SELECT r.*, t.TypeName, i.RoomImageName FROM Room r
    LEFT JOIN RoomType t ON r.RoomTypeID = t.RoomTypeID
    LEFT JOIN RoomImage i ON r.RoomImageID = i.RoomImageID
    WHERE r.RoomID = ?", [$roomId]);
if (!$room) {
    header('Location: rooms.php');
    exit();
}

$today = date('Y-m-d');
$checkin = $_POST['checkin'] ?? '';
$checkout = $_POST['checkout'] ?? '';
$guests = (int)($_POST['num_guests'] ?? 1);
$errors = [];
$bookingId = null;

function is_ymd($d) {
    $dt = DateTime::createFromFormat('!Y-m-d', (string)$d);
    return $dt && $dt->format('Y-m-d') === $d;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($room['Status'] !== 'Available') {
        $errors['form'] = 'Phòng đang tạm ngưng nhận đặt.';
    }
    if (!is_ymd($checkin)) {
        $errors['checkin'] = 'Chọn ngày nhận phòng.';
    } elseif ($checkin < $today) {
        $errors['checkin'] = 'Ngày nhận phòng không được trước hôm nay.';
    }
    if (!is_ymd($checkout)) {
        $errors['checkout'] = 'Chọn ngày trả phòng.';
    } elseif (!isset($errors['checkin']) && $checkout <= $checkin) {
        $errors['checkout'] = 'Ngày trả phòng phải sau ngày nhận phòng.';
    }
    if ($guests < 1 || $guests > 10) {
        $errors['num_guests'] = 'Số khách từ 1 đến 10.';
    }

    if (!$errors) {
        // Hai khoảng ngày giao nhau khi: nhận cũ < trả mới VÀ trả cũ > nhận mới (bắt cả lịch mới bao trọn lịch cũ)
        // shortcut: kiểm tra rồi mới ghi, 2 người bấm cùng lúc vẫn có thể trùng; nâng cấp: transaction + SELECT ... FOR UPDATE khi có nhiều khách
        $marks = implode(',', array_fill(0, count(ACTIVE_BOOKING), '?'));
        $overlap = $db->fetchOne(
            "SELECT 1 FROM Booking WHERE RoomID = ? AND BookingStatus IN ($marks) AND Checkin < ? AND Checkout > ? LIMIT 1",
            array_merge([$roomId], ACTIVE_BOOKING, [$checkout, $checkin])
        );
        if ($overlap) {
            $errors['form'] = 'Phòng đã có khách đặt trong khoảng ngày này. Vui lòng chọn ngày khác.';
        }
    }

    if (!$errors) {
        $bookingId = $db->insert('Booking', [
            'UserID' => $_SESSION['user_id'],
            'RoomID' => $roomId,
            'BookingDate' => $today,
            'Checkin' => $checkin,
            'Checkout' => $checkout,
            'BookingStatus' => 'Đã đặt',
            'NumberOfGuests' => $guests,
            'TotalAmount' => $room['Price'] * nights($checkin, $checkout),
        ]);
    }
}

layout_head('Đặt phòng ' . $room['RoomNumber']);
?>
<div class="container">
    <header class="page-head">
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="rooms.php">Phòng & giá</a></li>
            <li class="breadcrumb-item"><a href="room_detail.php?id=<?= (int)$room['RoomID'] ?>">Phòng <?= e($room['RoomNumber']) ?></a></li>
            <li class="breadcrumb-item active" aria-current="page">Đặt phòng</li>
        </ol></nav>
        <h1><?= $bookingId ? 'Đặt phòng thành công' : 'Đặt phòng ' . e($room['RoomNumber']) ?></h1>
    </header>

    <?php if ($bookingId): $n = nights($checkin, $checkout); ?>
        <div class="surface surface-pad mx-auto" style="max-width: 640px">
            <?= alert_box('success', 'Mã đặt phòng #' . $bookingId . ' đã được ghi nhận. Bạn có thể xem hoặc huỷ trong mục "Đặt phòng của tôi".') ?>
            <div class="summary-room my-3">
                <?= room_photo($room['RoomImageName'], 'Phòng ' . $room['RoomNumber']) ?>
                <div><strong>Phòng <?= e($room['RoomNumber']) ?></strong><br><span class="text-muted"><?= e($room['TypeName']) ?></span></div>
            </div>
            <div class="summary-row"><span>Nhận phòng</span><span><?= vn_date($checkin) ?></span></div>
            <div class="summary-row"><span>Trả phòng</span><span><?= vn_date($checkout) ?></span></div>
            <div class="summary-row"><span>Số khách</span><span><?= $guests ?></span></div>
            <div class="summary-row total"><span><?= $n ?> đêm × <?= vnd($room['Price']) ?></span><span><?= vnd($room['Price'] * $n) ?></span></div>
            <div class="d-flex flex-wrap gap-2 mt-4">
                <a href="booking_history.php" class="btn btn-primary"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i>Xem đặt phòng của tôi</a>
                <a href="rooms.php" class="btn btn-outline-primary">Đặt thêm phòng khác</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4 g-lg-5">
            <div class="col-lg-7">
                <form method="post" class="surface surface-pad" novalidate>
                    <h2 class="h4 mb-3">Thông tin lưu trú</h2>
                    <?php if (isset($errors['form'])): ?><?= alert_box('danger', $errors['form']) ?><?php endif; ?>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="checkin" class="form-label">Ngày nhận phòng</label>
                            <input type="date" class="form-control<?= invalid($errors, 'checkin') ?>" id="checkin" name="checkin" min="<?= $today ?>" value="<?= e($checkin) ?>" required<?= isset($errors['checkin']) ? ' aria-describedby="checkin-error"' : '' ?>>
                            <?= field_error($errors, 'checkin') ?>
                        </div>
                        <div class="col-sm-6">
                            <label for="checkout" class="form-label">Ngày trả phòng</label>
                            <input type="date" class="form-control<?= invalid($errors, 'checkout') ?>" id="checkout" name="checkout" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" value="<?= e($checkout) ?>" required<?= isset($errors['checkout']) ? ' aria-describedby="checkout-error"' : '' ?>>
                            <?= field_error($errors, 'checkout') ?>
                        </div>
                        <div class="col-sm-6">
                            <label for="num_guests" class="form-label">Số khách</label>
                            <input type="number" class="form-control<?= invalid($errors, 'num_guests') ?>" id="num_guests" name="num_guests" min="1" max="10" value="<?= max(1, $guests) ?>" required>
                            <?= field_error($errors, 'num_guests') ?>
                        </div>
                    </div>
                    <p class="form-text mt-3 mb-4"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Bạn có thể huỷ đơn trong mục "Đặt phòng của tôi" khi đơn chưa hoàn thành.</p>
                    <button type="submit" class="btn btn-primary btn-lg"<?= $room['Status'] !== 'Available' ? ' disabled' : '' ?>><i class="fa-solid fa-lock" aria-hidden="true"></i>Xác nhận đặt phòng</button>
                    <a href="room_detail.php?id=<?= (int)$room['RoomID'] ?>" class="btn btn-ghost btn-lg">Quay lại</a>
                </form>
            </div>
            <aside class="col-lg-5">
                <div class="surface surface-pad booking-panel" id="summary" data-price="<?= (float)$room['Price'] ?>">
                    <div class="summary-room mb-3">
                        <?= room_photo($room['RoomImageName'], 'Phòng ' . $room['RoomNumber']) ?>
                        <div>
                            <strong>Phòng <?= e($room['RoomNumber']) ?></strong><br>
                            <span class="text-muted"><?= e($room['TypeName']) ?></span><br>
                            <?= stars($room['Rate']) ?>
                        </div>
                    </div>
                    <div class="summary-row"><span>Giá mỗi đêm</span><span><?= vnd($room['Price']) ?></span></div>
                    <div class="summary-row"><span>Số đêm</span><span id="sumNights">Chọn ngày</span></div>
                    <div class="summary-row total"><span>Tổng tạm tính</span><span id="sumTotal">—</span></div>
                </div>
            </aside>
        </div>
    <?php endif; ?>
</div>
<script>
// Tính lại số đêm và tổng tiền ngay khi khách đổi ngày; máy chủ vẫn tự tính lại khi lưu
(() => {
    const box = document.getElementById('summary');
    if (!box) return;
    const price = Number(box.dataset.price);
    const inEl = document.getElementById('checkin');
    const outEl = document.getElementById('checkout');
    const fmt = new Intl.NumberFormat('vi-VN');
    const update = () => {
        if (inEl.value) {
            const next = new Date(inEl.value);
            next.setDate(next.getDate() + 1);
            outEl.min = next.toISOString().slice(0, 10);
        }
        const nights = (new Date(outEl.value) - new Date(inEl.value)) / 86400000;
        const ok = inEl.value && outEl.value && nights > 0;
        document.getElementById('sumNights').textContent = ok ? nights + ' đêm' : 'Chọn ngày';
        document.getElementById('sumTotal').textContent = ok ? fmt.format(price * nights) + ' ₫' : '—';
    };
    inEl.addEventListener('change', update);
    outEl.addEventListener('change', update);
    update();
})();
</script>
<?php layout_foot(); ?>
