<?php
// Chi tiết một phòng: ảnh, thông tin, tiện nghi và khung đặt phòng.
require_once 'config/database.php';
require_once 'includes/layout.php';

$roomId = (int)($_GET['id'] ?? 0);
$db = getDB();
$room = $db->fetchOne("SELECT r.*, t.TypeName, t.Description AS TypeDescription, i.RoomImageName FROM Room r
    LEFT JOIN RoomType t ON r.RoomTypeID = t.RoomTypeID
    LEFT JOIN RoomImage i ON r.RoomImageID = i.RoomImageID
    WHERE r.RoomID = ?", [$roomId]);

if (!$room) {
    http_response_code(404);
    layout_head('Không tìm thấy phòng'); ?>
    <div class="container section">
        <div class="surface empty-state">
            <i class="fa-solid fa-door-closed" aria-hidden="true"></i>
            <h2>Không tìm thấy phòng</h2>
            <p>Phòng này không tồn tại hoặc đã bị gỡ.</p>
            <a href="rooms.php" class="btn btn-primary">Xem danh sách phòng</a>
        </div>
    </div>
    <?php layout_foot();
    exit();
}

$canBook = $room['Status'] === 'Available';
layout_head('Phòng ' . $room['RoomNumber']);
?>
<div class="container">
    <header class="page-head">
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="rooms.php">Phòng & giá</a></li>
            <li class="breadcrumb-item active" aria-current="page">Phòng <?= e($room['RoomNumber']) ?></li>
        </ol></nav>
        <div class="d-flex flex-wrap align-items-center gap-3">
            <h1 class="mb-0">Phòng <?= e($room['RoomNumber']) ?></h1>
            <?= status_badge(ROOM_STATUS, $room['Status']) ?>
        </div>
        <p class="text-muted mt-2 mb-0"><?= e($room['TypeName']) ?> · <?= stars($room['Rate']) ?></p>
    </header>

    <div class="row g-4 g-lg-5">
        <div class="col-lg-8">
            <div class="detail-photo mb-4"><?= room_photo($room['RoomImageName'], 'Ảnh phòng ' . $room['RoomNumber']) ?></div>

            <dl class="facts mb-4">
                <div><dt>Hạng phòng</dt><dd><?= e($room['TypeName']) ?></dd></div>
                <div><dt>Giá mỗi đêm</dt><dd class="tabular"><?= vnd($room['Price']) ?></dd></div>
                <div><dt>Đánh giá</dt><dd><?= number_format((float)$room['Rate'], 1) ?> / 5</dd></div>
                <div><dt>Trạng thái</dt><dd><?= e(ROOM_STATUS[$room['Status']][0] ?? $room['Status']) ?></dd></div>
            </dl>

            <section class="surface surface-pad mb-4">
                <h2 class="h4">Giới thiệu phòng</h2>
                <p class="mb-2"><?= e($room['Description'] ?: 'Phòng ' . $room['RoomNumber'] . ' thuộc hạng ' . $room['TypeName'] . '.') ?></p>
                <?php if ($room['TypeDescription']): ?><p class="text-muted mb-0"><?= e($room['TypeDescription']) ?></p><?php endif; ?>
            </section>

            <section class="surface surface-pad">
                <h2 class="h4 mb-3">Tiện nghi trong phòng</h2>
                <ul class="amenity-list mb-0">
                    <li><i class="fa-solid fa-wifi" aria-hidden="true"></i>WiFi miễn phí</li>
                    <li><i class="fa-solid fa-snowflake" aria-hidden="true"></i>Điều hoà</li>
                    <li><i class="fa-solid fa-tv" aria-hidden="true"></i>TV màn hình phẳng</li>
                    <li><i class="fa-solid fa-shower" aria-hidden="true"></i>Phòng tắm riêng</li>
                    <li><i class="fa-solid fa-temperature-low" aria-hidden="true"></i>Tủ lạnh mini</li>
                </ul>
            </section>
        </div>

        <aside class="col-lg-4">
            <div class="surface surface-pad booking-panel">
                <p class="price mb-1"><strong><?= vnd($room['Price']) ?></strong><span>/ đêm</span></p>
                <p class="text-muted small mb-3">Đã gồm WiFi và các tiện nghi cơ bản.</p>
                <?php if ($canBook): ?>
                    <a href="booking.php?room_id=<?= (int)$room['RoomID'] ?>" class="btn btn-primary btn-lg w-100"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i>Chọn ngày & đặt phòng</a>
                    <?php if (!isLoggedIn()): ?><p class="form-text text-center mt-2 mb-0">Bạn sẽ được mời đăng nhập trước khi đặt.</p><?php endif; ?>
                <?php else: ?>
                    <?= alert_box('info', 'Phòng tạm thời không nhận đặt (' . (ROOM_STATUS[$room['Status']][0] ?? $room['Status']) . '). Mời bạn xem phòng khác.') ?>
                <?php endif; ?>
                <a href="rooms.php" class="btn btn-ghost w-100 mt-2"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i>Xem phòng khác</a>
            </div>
        </aside>
    </div>
</div>
<?php layout_foot(); ?>
