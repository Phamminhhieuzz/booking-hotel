<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
requireAdmin();

$db = Database::getInstance();

// Xử lý cập nhật trạng thái booking
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['booking_id'])) {
    $bookingId = (int)$_POST['booking_id'];
    $action = $_POST['action'];
    $status = '';
    if ($action === 'confirm') $status = 'Confirmed';
    if ($action === 'complete') $status = 'Completed';
    if ($action === 'cancel') $status = 'Cancelled';
    if ($status) {
        $db->update('Booking', ['BookingStatus' => $status], 'BookingID = ?', [$bookingId]);
        $updateSuccess = true;
    }
}

// Lấy danh sách booking
$bookings = $db->fetchAll("
    SELECT b.*, u.FullName, r.RoomNumber, r.Price, rt.TypeName
    FROM Booking b
    LEFT JOIN User u ON b.UserID = u.UserID
    LEFT JOIN Room r ON b.RoomID = r.RoomID
    LEFT JOIN RoomType rt ON r.RoomTypeID = rt.RoomTypeID
    ORDER BY b.BookingDate DESC
");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý đặt phòng - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="../index.php"><i class="fas fa-hotel"></i> Hotel Management</a>
            <div class="navbar-nav ms-auto">
                <a href="rooms_manage.php" class="btn btn-outline-light me-2"><i class="fas fa-tools"></i> Quản trị phòng</a>
                <a href="bookings_manage.php" class="btn btn-warning me-2"><i class="fas fa-calendar-alt"></i> Quản lý booking</a>
                <a href="../auth/logout.php" class="btn btn-outline-danger"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a>
            </div>
        </div>
    </nav>
    <div class="container my-5">
        <h2 class="mb-4 text-center text-primary"><i class="fas fa-calendar-alt"></i> Quản lý đặt phòng</h2>
        <?php if (!empty($updateSuccess)): ?>
            <div class="alert alert-success">Cập nhật trạng thái thành công!</div>
        <?php endif; ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Mã</th>
                        <th>Khách hàng</th>
                        <th>Phòng</th>
                        <th>Loại</th>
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
                        <td>#<?php echo $booking['BookingID']; ?></td>
                        <td><?php echo htmlspecialchars($booking['FullName']); ?></td>
                        <td><?php echo htmlspecialchars($booking['RoomNumber']); ?></td>
                        <td><?php echo htmlspecialchars($booking['TypeName']); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($booking['BookingDate'])); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($booking['Checkin'])); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($booking['Checkout'])); ?></td>
                        <td><?php echo number_format($booking['Price']); ?> VND</td>
                        <td>
                            <?php
                            $statusClass = 'bg-secondary';
                            switch ($booking['BookingStatus']) {
                                case 'Confirmed': $statusClass = 'bg-success'; break;
                                case 'Pending': $statusClass = 'bg-warning'; break;
                                case 'Cancelled': $statusClass = 'bg-danger'; break;
                                case 'Completed': $statusClass = 'bg-info'; break;
                                case 'Đã đặt': $statusClass = 'bg-primary'; break;
                            }
                            ?>
                            <span class="badge <?php echo $statusClass; ?>"> <?php echo $booking['BookingStatus']; ?> </span>
                        </td>
                        <td>
                            <form method="post" class="d-inline">
                                <input type="hidden" name="booking_id" value="<?php echo $booking['BookingID']; ?>">
                                <?php if ($booking['BookingStatus'] !== 'Cancelled' && $booking['BookingStatus'] !== 'Completed'): ?>
                                    <button name="action" value="confirm" class="btn btn-sm btn-success mb-1" onclick="return confirm('Xác nhận booking này?')"><i class="fas fa-check"></i> Xác nhận</button>
                                    <button name="action" value="complete" class="btn btn-sm btn-info mb-1" onclick="return confirm('Đánh dấu hoàn thành?')"><i class="fas fa-flag-checkered"></i> Hoàn thành</button>
                                    <button name="action" value="cancel" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Hủy booking này?')"><i class="fas fa-times"></i> Hủy</button>
                                <?php endif; ?>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>