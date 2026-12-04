<?php
// Khung giao diện dùng chung (head, menu, chân trang) + các hàm hiển thị và tải ảnh dùng ở nhiều trang.
require_once __DIR__ . '/auth_check.php';

const APP_NAME = 'Aurora Hotel';

// [nhãn, tông màu, icon]: trạng thái luôn có icon + chữ, không chỉ dựa vào màu
const ROOM_STATUS = [
    'Available'   => ['Còn trống', 'success', 'fa-circle-check'],
    'Reserved'    => ['Đã giữ chỗ', 'warning', 'fa-clock'],
    'Occupied'    => ['Đang có khách', 'neutral', 'fa-user'],
    'Maintenance' => ['Bảo trì', 'danger', 'fa-screwdriver-wrench'],
];
const BOOKING_STATUS = [
    'Đã đặt'       => ['Đã đặt', 'primary', 'fa-calendar-check'],
    'Pending'      => ['Chờ xác nhận', 'warning', 'fa-hourglass-half'],
    'Chờ xác nhận' => ['Chờ xác nhận', 'warning', 'fa-hourglass-half'],
    'Confirmed'    => ['Đã xác nhận', 'success', 'fa-circle-check'],
    'Completed'    => ['Hoàn thành', 'neutral', 'fa-flag-checkered'],
    'Cancelled'    => ['Đã huỷ', 'danger', 'fa-ban'],
];
// Đơn còn hiệu lực: giữ lịch phòng và khách còn huỷ được
const ACTIVE_BOOKING = ['Đã đặt', 'Pending', 'Chờ xác nhận', 'Confirmed'];

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function vnd($n) { return number_format((float)$n, 0, ',', '.') . ' ₫'; }
function nights($in, $out) { return (new DateTime($in))->diff(new DateTime($out))->days; }
function vn_date($d) { return date('d/m/Y', strtotime($d)); }

function status_badge(array $map, $value) {
    [$label, $tone, $icon] = $map[$value] ?? [$value, 'neutral', 'fa-circle'];
    return '<span class="badge-status tone-' . $tone . '"><i class="fa-solid ' . $icon . '" aria-hidden="true"></i>' . e($label) . '</span>';
}

function stars($rate) {
    $rate = (float)$rate;
    $out = '<span class="stars" aria-label="Đánh giá ' . number_format($rate, 1) . ' trên 5">';
    for ($i = 1; $i <= 5; $i++) {
        $cls = $rate >= $i ? 'fa-solid fa-star' : ($rate >= $i - 0.5 ? 'fa-solid fa-star-half-stroke' : 'fa-regular fa-star');
        $out .= '<i class="' . $cls . '" aria-hidden="true"></i>';
    }
    return $out . '<span class="stars-num">' . number_format($rate, 1) . '</span></span>';
}

/** Ảnh phòng; không có file thì hiện khung giữ chỗ cùng kích thước (không vỡ bố cục). */
function room_photo($file, $alt, $class = 'room-photo') {
    $file = basename((string)$file);
    if ($file !== '' && is_file(__DIR__ . '/../img/' . $file)) {
        return '<img src="' . app_base() . 'img/' . rawurlencode($file) . '" alt="' . e($alt) . '" class="' . $class . '" loading="lazy">';
    }
    return '<div class="' . $class . ' photo-empty" role="img" aria-label="' . e($alt) . '"><i class="fa-solid fa-bed" aria-hidden="true"></i></div>';
}

/** Thẻ phòng dùng ở trang chủ và trang danh sách phòng. */
function room_card(array $room) {
    $b = app_base();
    $alt = 'Phòng ' . $room['RoomNumber'];
    ob_start(); ?>
    <article class="room-card">
        <a href="<?= $b ?>room_detail.php?id=<?= (int)$room['RoomID'] ?>" class="room-card-media" tabindex="-1" aria-hidden="true">
            <?= room_photo($room['RoomImageName'] ?? '', $alt) ?>
            <span class="room-card-type"><?= e($room['TypeName'] ?? '') ?></span>
        </a>
        <div class="room-card-body">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <h3 class="room-card-title"><a href="<?= $b ?>room_detail.php?id=<?= (int)$room['RoomID'] ?>"><?= e($alt) ?></a></h3>
                <?= status_badge(ROOM_STATUS, $room['Status']) ?>
            </div>
            <?= stars($room['Rate']) ?>
            <p class="room-card-desc"><?= e($room['Description'] ?: ($room['TypeName'] ?? '')) ?></p>
            <div class="room-card-foot">
                <p class="price"><strong><?= vnd($room['Price']) ?></strong><span>/ đêm</span></p>
                <a href="<?= $b ?>room_detail.php?id=<?= (int)$room['RoomID'] ?>" class="btn btn-outline-primary">Xem phòng</a>
            </div>
        </div>
    </article>
    <?php return ob_get_clean();
}

/** Lỗi theo từng ô nhập: class viền đỏ + câu báo ngay dưới ô. */
function invalid(array $errors, $field) { return isset($errors[$field]) ? ' is-invalid' : ''; }
function field_error(array $errors, $field) {
    return isset($errors[$field]) ? '<div class="invalid-feedback" id="' . $field . '-error">' . e($errors[$field]) . '</div>' : '';
}
function alert_box($type, $message) {
    $icon = $type === 'success' ? 'fa-circle-check' : ($type === 'danger' ? 'fa-circle-exclamation' : 'fa-circle-info');
    return '<div class="alert alert-' . $type . '" role="' . ($type === 'danger' ? 'alert' : 'status') . '"><i class="fa-solid ' . $icon . '" aria-hidden="true"></i><span>' . e($message) . '</span></div>';
}

/**
 * Lưu ảnh phòng admin tải lên, trả về tên file mới.
 * Chỉ nhận ảnh thật và đặt tên ngẫu nhiên: không ghi đè ảnh cũ và không thể tải file .php lên để chạy.
 */
function save_room_image(array $file) {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Tải ảnh lên thất bại (ảnh tối đa 2 MB).');
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true) || @getimagesize($file['tmp_name']) === false) {
        throw new RuntimeException('Chỉ nhận file ảnh JPG, PNG, GIF hoặc WEBP.');
    }
    $name = 'room-' . date('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../img/' . $name)) {
        throw new RuntimeException('Không lưu được ảnh lên máy chủ.');
    }
    return $name;
}

function layout_head($title, $area = 'site') {
    $b = app_base();
    $user = getCurrentUser();
    $page = basename($_SERVER['SCRIPT_NAME']);
    $nav = $area === 'admin'
        ? ['rooms_manage.php' => ['Phòng', 'fa-bed'], 'roomtypes_manage.php' => ['Loại phòng', 'fa-layer-group'],
           'roomimages_manage.php' => ['Ảnh phòng', 'fa-images'], 'bookings_manage.php' => ['Đặt phòng', 'fa-calendar-days'],
           'users_manage.php' => ['Người dùng', 'fa-users']]
        : ['index.php' => ['Trang chủ', 'fa-house'], 'rooms.php' => ['Phòng & giá', 'fa-bed']]
          + ($user ? ['booking_history.php' => ['Đặt phòng của tôi', 'fa-calendar-check']] : []);
    $navBase = $area === 'admin' ? '' : $b;
    ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · <?= APP_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?= $b ?>assets/css/theme.css" rel="stylesheet">
</head>
<body class="area-<?= $area ?>">
<a class="skip-link" href="#main">Bỏ qua menu</a>
<nav class="navbar navbar-expand-xl site-nav <?= $area === 'admin' ? 'nav-admin' : '' ?>">
    <div class="<?= $area === 'admin' ? 'container-fluid px-lg-4' : 'container' ?>">
        <a class="navbar-brand" href="<?= $area === 'admin' ? 'rooms_manage.php' : $b . 'index.php' ?>">
            <span class="brand-mark" aria-hidden="true"><i class="fa-solid fa-hotel"></i></span>
            <?= APP_NAME ?><?= $area === 'admin' ? ' <small>Quản trị</small>' : '' ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Mở menu">
            <i class="fa-solid fa-bars" aria-hidden="true"></i>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <?php foreach ($nav as $file => [$label, $icon]): ?>
                    <li class="nav-item">
                        <a class="nav-link<?= $page === $file ? ' active' : '' ?>" href="<?= $navBase . $file ?>"<?= $page === $file ? ' aria-current="page"' : '' ?>>
                            <i class="fa-solid <?= $icon ?>" aria-hidden="true"></i><?= $label ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="nav-actions">
                <?php if ($area === 'admin'): ?>
                    <a class="btn btn-ghost" href="<?= $b ?>index.php"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>Trang khách</a>
                <?php elseif (isAdmin()): ?>
                    <a class="btn btn-ghost" href="<?= $b ?>admin/rooms_manage.php"><i class="fa-solid fa-gauge" aria-hidden="true"></i>Quản trị</a>
                <?php endif; ?>
                <?php if ($user): ?>
                    <span class="nav-user"><i class="fa-solid fa-circle-user" aria-hidden="true"></i><?= e($user['name']) ?></span>
                    <a class="btn btn-outline-primary" href="<?= $b ?>auth/logout.php">Đăng xuất</a>
                <?php else: ?>
                    <a class="btn btn-ghost" href="<?= $b ?>auth/login.php">Đăng nhập</a>
                    <a class="btn btn-primary" href="<?= $b ?>auth/register.php">Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<main id="main">
<?php
}

function layout_foot($area = 'site') {
    $b = app_base();
    ?>
</main>
<?php if ($area === 'site'): ?>
<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <p class="footer-brand"><i class="fa-solid fa-hotel" aria-hidden="true"></i> <?= APP_NAME ?></p>
                <p>Đặt phòng trực tuyến: xem phòng, chọn ngày và nhận xác nhận ngay. Huỷ dễ dàng trong mục "Đặt phòng của tôi".</p>
            </div>
            <div class="col-6 col-md-3">
                <p class="footer-title">Khám phá</p>
                <ul class="list-unstyled">
                    <li><a href="<?= $b ?>rooms.php">Phòng & giá</a></li>
                    <li><a href="<?= $b ?>booking_history.php">Đặt phòng của tôi</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4">
                <p class="footer-title">Tài khoản</p>
                <ul class="list-unstyled">
                    <li><a href="<?= $b ?>auth/login.php">Đăng nhập</a></li>
                    <li><a href="<?= $b ?>auth/register.php">Tạo tài khoản</a></li>
                </ul>
            </div>
        </div>
        <p class="footer-copy">© <?= date('Y') ?> <?= APP_NAME ?> · PHP · MySQL · Bootstrap 5</p>
    </div>
</footer>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Nút hiện/ẩn mật khẩu: <button data-toggle-password="id-ô-mật-khẩu">
document.querySelectorAll('[data-toggle-password]').forEach((btn) => btn.addEventListener('click', () => {
    const input = document.getElementById(btn.dataset.togglePassword);
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.setAttribute('aria-pressed', String(show));
    btn.setAttribute('aria-label', show ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
    btn.querySelector('i').className = 'fa-solid ' + (show ? 'fa-eye-slash' : 'fa-eye');
}));
</script>
</body>
</html>
<?php
}
