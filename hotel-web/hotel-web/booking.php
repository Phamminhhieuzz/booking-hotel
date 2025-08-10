<?php
require_once 'config/database.php';
require_once 'includes/auth_check.php';
requireLogin();

$db = getDB();
$errors = [];
$success = '';

if (!isset($_GET['room_id']) || !is_numeric($_GET['room_id'])) {
    header('Location: rooms.php');
    exit();
}
$roomId = (int)$_GET['room_id'];
$room = $db->fetchOne("SELECT r.*, t.TypeName, i.RoomImageName FROM Room r
    LEFT JOIN RoomType t ON r.RoomTypeID = t.RoomTypeID
    LEFT JOIN RoomImage i ON r.RoomImageID = i.RoomImageID
    WHERE r.RoomID = ?", [$roomId]);
if (!$room) {
    echo '<div class="alert alert-danger">Không tìm thấy phòng!</div>';
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $checkin = $_POST['checkin'] ?? '';
    $checkout = $_POST['checkout'] ?? '';
    $numGuests = isset($_POST['num_guests']) ? (int)$_POST['num_guests'] : 1;
    $userId = $_SESSION['user_id'];
    $today = date('Y-m-d');

    if (empty($checkin) || empty($checkout)) {
        $errors[] = 'Vui lòng chọn ngày nhận và trả phòng!';
    } elseif ($checkin < $today) {
        $errors[] = 'Ngày nhận phòng không hợp lệ!';
    } elseif ($checkout <= $checkin) {
        $errors[] = 'Ngày trả phòng phải sau ngày nhận phòng!';
    } elseif ($numGuests < 1) {
        $errors[] = 'Số người phải lớn hơn 0!';
    }

    // Kiểm tra phòng đã có booking trùng ngày chưa
    $overlap = $db->fetchOne("SELECT * FROM Booking WHERE RoomID = ? AND ((Checkin <= ? AND Checkout > ?) OR (Checkin < ? AND Checkout >= ?)) AND BookingStatus = 'Đã đặt'", [$roomId, $checkin, $checkin, $checkout, $checkout]);
    if ($overlap) {
        $errors[] = 'Phòng đã được đặt trong khoảng thời gian này!';
    }

    if (empty($errors)) {
        $db->insert('Booking', [
            'UserID' => $userId,
            'RoomID' => $roomId,
            'BookingDate' => $today,
            'Checkin' => $checkin,
            'Checkout' => $checkout,
            'BookingStatus' => 'Đã đặt',
            'NumberOfGuests' => $numGuests
        ]);
        $success = 'Đặt phòng thành công!';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt phòng <?php echo htmlspecialchars($room['RoomNumber']); ?> - Hotel Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .booking-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin: 40px auto;
            max-width: 600px;
            overflow: hidden;
        }
        .booking-img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }
        .booking-info {
            padding: 30px;
        }
        .room-title {
            font-size: 1.3rem;
            font-weight: 600;
        }
        .room-type {
            color: #764ba2;
        }
        .room-price {
            color: #28a745;
            font-weight: bold;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-hotel"></i> Hotel Management
            </a>
            <div class="navbar-nav ms-auto">
                <?php if (isLoggedIn()): ?>
                    <span class="navbar-text me-3">
                        <i class="fas fa-user"></i> Xin chào, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                    </span>
                    <a class="nav-link" href="auth/logout.php">
                        <i class="fas fa-sign-out-alt"></i> Đăng xuất
                    </a>
                <?php else: ?>
                    <a class="nav-link" href="auth/login.php">
                        <i class="fas fa-sign-in-alt"></i> Đăng nhập
                    </a>
                    <a class="nav-link" href="auth/register.php">
                        <i class="fas fa-user-plus"></i> Đăng ký
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <div class="container">
        <div class="booking-card mt-5">
            <img src="img/<?php echo htmlspecialchars($room['RoomImageName']); ?>" class="booking-img" alt="Phòng <?php echo htmlspecialchars($room['RoomNumber']); ?>">
            <div class="booking-info">
                <div class="room-title">Phòng số: <?php echo htmlspecialchars($room['RoomNumber']); ?></div>
                <div class="room-type">Loại: <?php echo htmlspecialchars($room['TypeName']); ?></div>
                <div class="room-price">Giá: <?php echo number_format($room['Price']); ?> VND/đêm</div>
                <div>Đánh giá: <?php echo htmlspecialchars($room['Rate']); ?>/5</div>
                <div>Trạng thái: <?php echo htmlspecialchars($room['Status']); ?></div>
                <hr>
                <h5>Đặt phòng</h5>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                    <a href="rooms.php" class="btn btn-primary mt-2"><i class="fas fa-arrow-left"></i> Quay lại danh sách</a>
                <?php else: ?>
                    <?php if ($errors): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label for="checkin" class="form-label">Ngày nhận phòng</label>
                            <input type="date" class="form-control" id="checkin" name="checkin" min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="checkout" class="form-label">Ngày trả phòng</label>
                            <input type="date" class="form-control" id="checkout" name="checkout" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="num_guests" class="form-label">Số người</label>
                            <input type="number" class="form-control" id="num_guests" name="num_guests" min="1" max="10" value="1" required>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-calendar-check"></i> Xác nhận đặt phòng
                        </button>
                        <a href="rooms.php" class="btn btn-secondary ms-2">
                            <i class="fas fa-arrow-left"></i> Quay lại danh sách
                        </a>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>