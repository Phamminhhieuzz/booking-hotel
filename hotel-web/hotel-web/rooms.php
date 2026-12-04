<?php
// Danh sách phòng + bộ lọc (từ khoá, hạng phòng, trạng thái, khoảng giá).
require_once 'config/database.php';
require_once 'includes/layout.php';

$db = getDB();
$roomTypes = $db->fetchAll("SELECT RoomTypeID, TypeName FROM RoomType ORDER BY RoomTypeID");

$q = trim($_GET['q'] ?? '');
$type = (int)($_GET['type'] ?? 0);
$status = $_GET['status'] ?? '';
$minPrice = $_GET['minPrice'] ?? '';
$maxPrice = $_GET['maxPrice'] ?? '';

$where = [];
$params = [];
if ($q !== '') {
    $where[] = '(r.RoomNumber LIKE ? OR t.TypeName LIKE ? OR r.Description LIKE ?)';
    array_push($params, "%$q%", "%$q%", "%$q%");
}
if ($type > 0) {
    $where[] = 'r.RoomTypeID = ?';
    $params[] = $type;
}
if (isset(ROOM_STATUS[$status])) {
    $where[] = 'r.Status = ?';
    $params[] = $status;
}
if (is_numeric($minPrice)) {
    $where[] = 'r.Price >= ?';
    $params[] = $minPrice;
}
if (is_numeric($maxPrice)) {
    $where[] = 'r.Price <= ?';
    $params[] = $maxPrice;
}
$rooms = $db->fetchAll("SELECT r.*, t.TypeName, i.RoomImageName FROM Room r
    LEFT JOIN RoomType t ON r.RoomTypeID = t.RoomTypeID
    LEFT JOIN RoomImage i ON r.RoomImageID = i.RoomImageID
    " . ($where ? 'WHERE ' . implode(' AND ', $where) : '') . "
    ORDER BY r.Price, r.RoomNumber", $params);
$filtered = $where !== [];

layout_head('Phòng & giá');
?>
<div class="container">
    <header class="page-head">
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li><li class="breadcrumb-item active" aria-current="page">Phòng & giá</li></ol></nav>
        <h1>Phòng & giá</h1>
        <p class="text-muted mb-0">Giá tính theo đêm. Lịch trống được kiểm tra khi bạn chọn ngày đặt phòng.</p>
    </header>

    <form class="surface filter-bar mb-4" method="get" aria-label="Lọc phòng">
        <div class="row g-3 align-items-end">
            <div class="col-md-6 col-lg-3">
                <label for="q" class="form-label">Từ khoá</label>
                <input id="q" type="search" name="q" class="form-control" placeholder="Số phòng, mô tả…" value="<?= e($q) ?>">
            </div>
            <div class="col-md-6 col-lg-2">
                <label for="type" class="form-label">Hạng phòng</label>
                <select id="type" name="type" class="form-select">
                    <option value="">Tất cả</option>
                    <?php foreach ($roomTypes as $rt): ?>
                        <option value="<?= (int)$rt['RoomTypeID'] ?>"<?= $type === (int)$rt['RoomTypeID'] ? ' selected' : '' ?>><?= e($rt['TypeName']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 col-lg-2">
                <label for="status" class="form-label">Trạng thái</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Tất cả</option>
                    <?php foreach (ROOM_STATUS as $value => [$label]): ?>
                        <option value="<?= $value ?>"<?= $status === $value ? ' selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <label for="minPrice" class="form-label">Giá từ (₫)</label>
                <input id="minPrice" type="number" name="minPrice" class="form-control" min="0" step="50000" value="<?= e($minPrice) ?>">
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <label for="maxPrice" class="form-label">Đến (₫)</label>
                <input id="maxPrice" type="number" name="maxPrice" class="form-control" min="0" step="50000" value="<?= e($maxPrice) ?>">
            </div>
            <div class="col-lg-1 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1" aria-label="Lọc phòng"><i class="fa-solid fa-sliders" aria-hidden="true"></i><span class="d-lg-none">Lọc</span></button>
            </div>
        </div>
    </form>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="mb-0 text-muted" role="status"><strong class="text-body"><?= count($rooms) ?></strong> phòng<?= $filtered ? ' phù hợp' : '' ?></p>
        <?php if ($filtered): ?><a href="rooms.php" class="btn btn-ghost"><i class="fa-solid fa-xmark" aria-hidden="true"></i>Xoá bộ lọc</a><?php endif; ?>
    </div>

    <?php if ($rooms): ?>
        <div class="row g-4">
            <?php foreach ($rooms as $room): ?>
                <div class="col-md-6 col-lg-4"><?= room_card($room) ?></div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="surface empty-state">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <h2>Không có phòng phù hợp</h2>
            <p>Thử bỏ bớt điều kiện lọc hoặc mở rộng khoảng giá.</p>
            <a href="rooms.php" class="btn btn-outline-primary">Xem tất cả phòng</a>
        </div>
    <?php endif; ?>
</div>
<?php layout_foot(); ?>
