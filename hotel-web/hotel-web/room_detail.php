<?php
require_once 'config/database.php';
require_once 'includes/auth_check.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: rooms.php');
    exit();
}
$roomId = (int)$_GET['id'];
$db = getDB();
$room = $db->fetchOne("SELECT r.*, t.TypeName, i.RoomImageName FROM Room r
    LEFT JOIN RoomType t ON r.RoomTypeID = t.RoomTypeID
    LEFT JOIN RoomImage i ON r.RoomImageID = i.RoomImageID
    WHERE r.RoomID = ?", [$roomId]);
if (!$room) {
    echo '<div class="alert alert-danger">Không tìm thấy phòng!</div>';
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết phòng <?php echo htmlspecialchars($room['RoomNumber']); ?> - Hotel Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .detail-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin: 40px auto;
            max-width: 700px;
            overflow: hidden;
        }
        .detail-img {
            width: 100%;
            height: 350px;
            object-fit: cover;
        }
        .detail-info {
            padding: 30px;
        }
        .room-title {
            font-size: 1.5rem;
            font-weight: 700;
        }
        .room-type {
            color: #764ba2;
        }
        .room-price {
            color: #28a745;
            font-weight: bold;
            font-size: 1.2rem;
        }
        .btn-room {
            border-radius: 20px;
            margin-right: 10px;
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
        <div class="detail-card mt-5">
            <img src="img/<?php echo htmlspecialchars($room['RoomImageName']); ?>" class="detail-img" alt="Phòng <?php echo htmlspecialchars($room['RoomNumber']); ?>">
            <div class="detail-info">
                <div class="room-title">Phòng số: <?php echo htmlspecialchars($room['RoomNumber']); ?></div>
                <div class="room-type">Loại: <?php echo htmlspecialchars($room['TypeName']); ?></div>
                <div class="room-price">Giá: <?php echo number_format($room['Price']); ?> VND/đêm</div>
                <div>Đánh giá: <?php echo htmlspecialchars($room['Rate']); ?>/5</div>
                <div>Trạng thái: <?php echo htmlspecialchars($room['Status']); ?></div>
                <div class="mt-3">
                    <a href="booking.php?room_id=<?php echo $room['RoomID']; ?>" class="btn btn-success btn-room">
                        <i class="fas fa-calendar-check"></i> Đặt phòng
                    </a>
                    <a href="rooms.php" class="btn btn-secondary btn-room">
                        <i class="fas fa-arrow-left"></i> Quay lại danh sách
                    </a>
                </div>
                <hr>
                <h5>Giới thiệu phòng</h5>
                <p>
                    <?php
                    // Mô tả mẫu, có thể thay bằng trường Description nếu có trong DB
                    echo 'Phòng ' . htmlspecialchars($room['RoomNumber']) . ' thuộc loại ' . htmlspecialchars($room['TypeName']) . ' với đầy đủ tiện nghi, không gian rộng rãi, sạch sẽ, phù hợp cho khách du lịch và công tác. Giá đã bao gồm các dịch vụ cơ bản. Vui lòng liên hệ để biết thêm chi tiết.';
                    ?>
                </p>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>