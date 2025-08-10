<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
requireAdmin('../auth/login.php');

$db = getDB();
$rooms = $db->fetchAll("SELECT r.*, t.TypeName, i.RoomImageName FROM Room r
    LEFT JOIN RoomType t ON r.RoomTypeID = t.RoomTypeID
    LEFT JOIN RoomImage i ON r.RoomImageID = i.RoomImageID
    ORDER BY r.RoomID ASC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý phòng - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; }
        .admin-header { background: #333; color: #fff; padding: 20px 0; }
        .table-img { width: 80px; height: 60px; object-fit: cover; border-radius: 8px; }
        .btn-admin { border-radius: 20px; margin-right: 5px; }
    </style>
</head>
<body>
    <div class="admin-header text-center">
        <h2><i class="fas fa-tools"></i> Quản lý phòng khách sạn (Admin)</h2>
        <div class="mb-2">
            <a href="../index.php" class="btn btn-light btn-sm"><i class="fas fa-home"></i> Về trang chủ</a>
            <a href="../rooms.php" class="btn btn-info btn-sm"><i class="fas fa-user"></i> Xem như User</a>
            <a href="rooms_add.php" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Thêm phòng mới</a>
            <a href="roomtypes_manage.php" class="btn btn-primary btn-sm"><i class="fas fa-list"></i> Quản lý loại phòng</a>
            <a href="roomimages_manage.php" class="btn btn-secondary btn-sm"><i class="fas fa-image"></i> Quản lý ảnh phòng</a>
            <a href="bookings_manage.php" class="btn btn-warning btn-sm"><i class="fas fa-calendar-alt"></i> Quản lý booking</a>
            <a href="users_manage.php" class="btn btn-dark btn-sm"><i class="fas fa-users"></i> Quản lý user</a>
            <a href="../auth/logout.php" class="btn btn-outline-danger btn-sm"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a>
        </div>
    </div>
    <div class="container py-4">
        <table class="table table-bordered table-hover bg-white">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Ảnh</th>
                    <th>Số phòng</th>
                    <th>Loại</th>
                    <th>Giá</th>
                    <th>Đánh giá</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rooms as $room): ?>
                <tr>
                    <td><?php echo $room['RoomID']; ?></td>
                    <td><img src="../img/<?php echo htmlspecialchars($room['RoomImageName']); ?>" class="table-img"></td>
                    <td><?php echo htmlspecialchars($room['RoomNumber']); ?></td>
                    <td><?php echo htmlspecialchars($room['TypeName']); ?></td>
                    <td><?php echo number_format($room['Price']); ?> VND</td>
                    <td><?php echo htmlspecialchars($room['Rate']); ?></td>
                    <td><?php echo htmlspecialchars($room['Status']); ?></td>
                    <td>
                        <a href="rooms_edit.php?id=<?php echo $room['RoomID']; ?>" class="btn btn-warning btn-sm btn-admin"><i class="fas fa-edit"></i> Sửa</a>
                        <a href="rooms_delete.php?id=<?php echo $room['RoomID']; ?>" class="btn btn-danger btn-sm btn-admin" onclick="return confirm('Bạn có chắc muốn xóa phòng này?');"><i class="fas fa-trash"></i> Xóa</a>
                        <a href="../room_detail.php?id=<?php echo $room['RoomID']; ?>" class="btn btn-info btn-sm btn-admin"><i class="fas fa-eye"></i> Xem</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>