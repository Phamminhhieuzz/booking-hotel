<?php
require_once 'config/database.php';
require_once 'includes/auth_check.php';

// Kiểm tra đăng nhập
requireLogin();

$db = Database::getInstance();

// Sử dụng trực tiếp session keys
$userId = $_SESSION['user_id'] ?? null;
$userName = $_SESSION['user_name'] ?? 'User';

if (!$userId) {
    echo "Lỗi: Không tìm thấy user_id trong session. Session: ";
    var_dump($_SESSION);
    exit();
}

// Xử lý hủy đặt phòng
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_booking_id'])) {
    $cancelId = (int)$_POST['cancel_booking_id'];
    // Kiểm tra booking thuộc về user và trạng thái có thể hủy
    $booking = $db->fetchOne("SELECT * FROM Booking WHERE BookingID = ? AND UserID = ?", [$cancelId, $userId]);
    if ($booking && in_array($booking['BookingStatus'], ['Đã đặt', 'Pending', 'Confirmed', 'Chờ xác nhận'])) {
        $db->update('Booking', ['BookingStatus' => 'Cancelled'], 'BookingID = ?', [$cancelId]);
        $cancelSuccess = true;
    } else {
        $cancelError = true;
    }
}

// Lấy lịch sử đặt phòng của user hiện tại
$bookings = $db->fetchAll("
    SELECT b.*, r.RoomNumber, r.Price, rt.TypeName, ri.RoomImageName
    FROM Booking b
    LEFT JOIN Room r ON b.RoomID = r.RoomID
    LEFT JOIN RoomType rt ON r.RoomTypeID = rt.RoomTypeID
    LEFT JOIN RoomImage ri ON r.RoomImageID = ri.RoomImageID
    WHERE b.UserID = ?
    ORDER BY b.BookingDate DESC
", [$userId]);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch sử đặt phòng - Hotel Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .status-badge {
            font-size: 0.8rem;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-hotel"></i> Hotel Management
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    <i class="fas fa-user"></i> Xin chào, <?php echo htmlspecialchars($userName); ?>
                </span>
                <a href="index.php" class="btn btn-outline-light me-2">
                    <i class="fas fa-home"></i> Trang chủ
                </a>
                <a href="auth/logout.php" class="btn btn-outline-danger">
                    <i class="fas fa-sign-out-alt"></i> Đăng xuất
                </a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">
                            <i class="fas fa-history"></i> Lịch sử đặt phòng
                        </h3>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($cancelSuccess)): ?>
                            <div class="alert alert-success">Hủy đặt phòng thành công!</div>
                        <?php elseif (!empty($cancelError)): ?>
                            <div class="alert alert-danger">Không thể hủy đặt phòng này.</div>
                        <?php endif; ?>
                        <?php if ($bookings): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Mã đặt phòng</th>
                                            <th>Phòng</th>
                                            <th>Ảnh phòng</th>
                                            <th>Ngày đặt</th>
                                            <th>Check-in</th>
                                            <th>Check-out</th>
                                            <th>Giá/đêm</th>
                                            <th>Trạng thái</th>
                                            <th>Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($bookings as $booking): ?>
                                        <tr>
                                            <td>
                                                <strong class="text-primary">#<?php echo htmlspecialchars($booking['BookingID']); ?></strong>
                                            </td>
                                            <td>
                                                <div>
                                                    <strong><?php echo htmlspecialchars($booking['RoomNumber']); ?></strong><br>
                                                    <small class="text-muted"><?php echo htmlspecialchars($booking['TypeName']); ?></small>
                                                </div>
                                            </td>
                                            <td>
                                                <img src="img/<?php echo htmlspecialchars($booking['RoomImageName']); ?>" 
                                                     class="img-thumbnail" style="width: 60px; height: 40px; object-fit: cover;">
                                            </td>
                                            <td>
                                                <span class="text-info">
                                                    <?php echo date('d/m/Y', strtotime($booking['BookingDate'])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-success">
                                                    <?php echo date('d/m/Y', strtotime($booking['Checkin'])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-warning">
                                                    <?php echo date('d/m/Y', strtotime($booking['Checkout'])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-success fw-bold">
                                                    <?php echo number_format($booking['Price']); ?> VND
                                                </span>
                                            </td>
                                            <td>
                                                <?php
                                                $statusClass = '';
                                                $statusText = $booking['BookingStatus'];
                                                switch ($booking['BookingStatus']) {
                                                    case 'Confirmed':
                                                        $statusClass = 'bg-success';
                                                        $statusText = 'Đã xác nhận';
                                                        break;
                                                    case 'Pending':
                                                        $statusClass = 'bg-warning';
                                                        $statusText = 'Chờ xác nhận';
                                                        break;
                                                    case 'Cancelled':
                                                        $statusClass = 'bg-danger';
                                                        $statusText = 'Đã hủy';
                                                        break;
                                                    case 'Completed':
                                                        $statusClass = 'bg-info';
                                                        $statusText = 'Hoàn thành';
                                                        break;
                                                    default:
                                                        $statusClass = 'bg-secondary';
                                                }
                                                ?>
                                                <span class="badge <?php echo $statusClass; ?> status-badge">
                                                    <?php echo $statusText; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-outline-info" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#bookingDetailModal<?php echo $booking['BookingID']; ?>">
                                                    <i class="fas fa-eye"></i> Chi tiết
                                                </button>
                                                <?php if (in_array($booking['BookingStatus'], ['Đã đặt', 'Pending', 'Confirmed', 'Chờ xác nhận'])): ?>
                                                    <form method="post" class="d-inline" onsubmit="return confirm('Bạn chắc chắn muốn hủy đặt phòng này?');">
                                                        <input type="hidden" name="cancel_booking_id" value="<?php echo $booking['BookingID']; ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-times"></i> Hủy</button>
                                                    </form>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                <h4 class="text-muted">Chưa có lịch sử đặt phòng</h4>
                                <p class="text-muted">Bạn chưa có đặt phòng nào. Hãy đặt phòng ngay!</p>
                                <a href="index.php" class="btn btn-primary">
                                    <i class="fas fa-calendar-check"></i> Đặt phòng ngay
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Chi tiết đặt phòng -->
    <?php foreach ($bookings as $booking): ?>
    <div class="modal fade" id="bookingDetailModal<?php echo $booking['BookingID']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-info-circle"></i> Chi tiết đặt phòng #<?php echo $booking['BookingID']; ?>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <img src="img/<?php echo htmlspecialchars($booking['RoomImageName']); ?>" 
                                 class="img-fluid rounded mb-3" style="max-height: 200px; object-fit: cover;">
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-primary">Phòng <?php echo htmlspecialchars($booking['RoomNumber']); ?></h5>
                            <p><strong>Loại phòng:</strong> <?php echo htmlspecialchars($booking['TypeName']); ?></p>
                            <p><strong>Giá/đêm:</strong> <span class="text-success"><?php echo number_format($booking['Price']); ?> VND</span></p>
                            <hr>
                            <h6><i class="fas fa-calendar"></i> Thông tin đặt phòng:</h6>
                            <p><strong>Ngày đặt:</strong> <?php echo date('d/m/Y', strtotime($booking['BookingDate'])); ?></p>
                            <p><strong>Check-in:</strong> <?php echo date('d/m/Y', strtotime($booking['Checkin'])); ?></p>
                            <p><strong>Check-out:</strong> <?php echo date('d/m/Y', strtotime($booking['Checkout'])); ?></p>
                            <p><strong>Trạng thái:</strong> 
                                <span class="badge <?php echo $statusClass; ?>">
                                    <?php echo $statusText; ?>
                                </span>
                            </p>
                            <?php
                            $checkin = new DateTime($booking['Checkin']);
                            $checkout = new DateTime($booking['Checkout']);
                            $nights = $checkin->diff($checkout)->days;
                            $totalPrice = $booking['Price'] * $nights;
                            ?>
                            <hr>
                            <h6><i class="fas fa-calculator"></i> Tính toán:</h6>
                            <p><strong>Số đêm:</strong> <?php echo $nights; ?> đêm</p>
                            <p><strong>Tổng tiền:</strong> <span class="text-success fw-bold"><?php echo number_format($totalPrice); ?> VND</span></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 