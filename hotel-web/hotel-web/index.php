<?php
// Trang chủ: ảnh lớn + ô tìm phòng, phòng nổi bật, hạng phòng, tiện nghi.
require_once 'config/database.php';
require_once 'includes/layout.php';

$db = getDB();
$roomTypes = $db->fetchAll("SELECT t.RoomTypeID, t.TypeName, t.Description, MIN(r.Price) AS FromPrice, COUNT(r.RoomID) AS RoomCount
    FROM RoomType t LEFT JOIN Room r ON r.RoomTypeID = t.RoomTypeID
    GROUP BY t.RoomTypeID, t.TypeName, t.Description ORDER BY MIN(r.Price) IS NULL, MIN(r.Price)");
$featured = $db->fetchAll("SELECT r.*, t.TypeName, i.RoomImageName FROM Room r
    LEFT JOIN RoomType t ON r.RoomTypeID = t.RoomTypeID
    LEFT JOIN RoomImage i ON r.RoomImageID = i.RoomImageID
    ORDER BY r.Rate DESC, r.RoomID LIMIT 3");
$stats = $db->fetchOne("SELECT COUNT(*) AS rooms, AVG(Rate) AS rate FROM Room");
$heroImg = $featured[0]['RoomImageName'] ?? '';
// Gắn ảnh nền thẳng vào thẻ: url() trong biến CSS sẽ bị tính từ thư mục assets/css/
$heroStyle = $heroImg && is_file('img/' . basename($heroImg)) ? ' style="background-image: url(\'img/' . rawurlencode(basename($heroImg)) . '\')"' : '';
$typeIcons = ['fa-bed', 'fa-user-group', 'fa-gem', 'fa-crown'];

layout_head('Đặt phòng khách sạn trực tuyến');
?>
<section class="hero"<?= $heroStyle ?>>
    <div class="container">
        <span class="eyebrow">Khách sạn · Đặt phòng trực tuyến</span>
        <h1>Kỳ nghỉ trọn vẹn bắt đầu từ căn phòng phù hợp</h1>
        <p class="lead mt-3">Xem phòng thật, chọn ngày nhận và trả phòng, nhận xác nhận ngay. Đổi ý thì huỷ chỉ với một nút bấm.</p>
        <div class="hero-proof">
            <div><strong><?= number_format((float)$stats['rate'], 1) ?>/5</strong>Điểm đánh giá trung bình</div>
            <div><strong><?= (int)$stats['rooms'] ?></strong>Phòng sẵn sàng phục vụ</div>
            <div><strong><?= count($roomTypes) ?></strong>Hạng phòng để lựa chọn</div>
        </div>
    </div>
</section>

<div class="container">
    <form class="search-card" action="rooms.php" method="get" aria-label="Tìm phòng">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="type" class="form-label">Hạng phòng</label>
                <select id="type" name="type" class="form-select">
                    <option value="">Tất cả hạng phòng</option>
                    <?php foreach ($roomTypes as $t): ?>
                        <option value="<?= (int)$t['RoomTypeID'] ?>"><?= e($t['TypeName']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label for="minPrice" class="form-label">Giá từ (₫/đêm)</label>
                <input id="minPrice" type="number" name="minPrice" class="form-control" min="0" step="50000" placeholder="0">
            </div>
            <div class="col-6 col-md-3">
                <label for="maxPrice" class="form-label">Đến (₫/đêm)</label>
                <input id="maxPrice" type="number" name="maxPrice" class="form-control" min="0" step="50000" placeholder="Không giới hạn">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>Tìm phòng</button>
            </div>
        </div>
    </form>
</div>

<section class="section">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 section-head mw-100">
            <div>
                <span class="eyebrow">Được yêu thích</span>
                <h2>Phòng nổi bật</h2>
                <p class="text-muted mb-0">Những phòng có điểm đánh giá cao nhất từ khách đã ở.</p>
            </div>
            <a href="rooms.php" class="btn btn-outline-primary">Xem tất cả phòng<i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
        <div class="row g-4">
            <?php foreach ($featured as $room): ?>
                <div class="col-md-6 col-lg-4"><?= room_card($room) ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Hạng phòng</span>
            <h2>Chọn không gian hợp với chuyến đi</h2>
        </div>
        <div class="row g-4">
            <?php foreach ($roomTypes as $i => $t): ?>
                <div class="col-sm-6 col-lg-3">
                    <a class="surface type-card" href="rooms.php?type=<?= (int)$t['RoomTypeID'] ?>">
                        <span class="type-icon"><i class="fa-solid <?= $typeIcons[$i % count($typeIcons)] ?>" aria-hidden="true"></i></span>
                        <h3 class="h5 mb-0"><?= e($t['TypeName']) ?></h3>
                        <p class="text-muted mb-2"><?= e($t['Description']) ?></p>
                        <p class="from mb-0">
                            <?php if ($t['FromPrice'] !== null): ?>
                                Từ <strong class="tabular"><?= vnd($t['FromPrice']) ?></strong> / đêm · <?= (int)$t['RoomCount'] ?> phòng
                            <?php else: ?>
                                Sắp mở bán
                            <?php endif; ?>
                        </p>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Tiện nghi</span>
            <h2>Mọi phòng đều có sẵn</h2>
        </div>
        <div class="row g-4">
            <div class="col-sm-6 col-lg-3"><div class="amenity"><i class="fa-solid fa-wifi" aria-hidden="true"></i><div><h3>WiFi miễn phí</h3><p>Tốc độ cao, phủ sóng toàn bộ phòng.</p></div></div></div>
            <div class="col-sm-6 col-lg-3"><div class="amenity"><i class="fa-solid fa-snowflake" aria-hidden="true"></i><div><h3>Điều hoà</h3><p>Chỉnh nhiệt độ riêng từng phòng.</p></div></div></div>
            <div class="col-sm-6 col-lg-3"><div class="amenity"><i class="fa-solid fa-tv" aria-hidden="true"></i><div><h3>TV màn hình phẳng</h3><p>Giải trí sau một ngày dài.</p></div></div></div>
            <div class="col-sm-6 col-lg-3"><div class="amenity"><i class="fa-solid fa-shower" aria-hidden="true"></i><div><h3>Phòng tắm riêng</h3><p>Sạch sẽ, đầy đủ đồ dùng cá nhân.</p></div></div></div>
        </div>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
        <div class="cta-band">
            <div>
                <h2>Sẵn sàng cho chuyến đi?</h2>
                <p class="mb-0">Chọn phòng và giữ chỗ trong chưa đầy một phút.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="rooms.php" class="btn btn-accent btn-lg">Đặt phòng ngay</a>
                <?php if (!isLoggedIn()): ?>
                    <a href="auth/register.php" class="btn btn-outline-primary btn-lg">Tạo tài khoản</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php layout_foot(); ?>
