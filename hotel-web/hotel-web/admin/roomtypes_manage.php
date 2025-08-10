<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
requireAdmin();

$db = Database::getInstance();

// Thêm loại phòng
if (isset($_POST['add_type'])) {
    $typeName = trim($_POST['type_name']);
    if ($typeName) {
        $db->insert('RoomType', ['TypeName' => $typeName]);
        $addSuccess = true;
    }
}
// Sửa loại phòng
if (isset($_POST['edit_type_id'])) {
    $editId = (int)$_POST['edit_type_id'];
    $typeName = trim($_POST['edit_type_name']);
    if ($typeName) {
        $db->update('RoomType', ['TypeName' => $typeName], 'RoomTypeID = ?', [$editId]);
        $editSuccess = true;
    }
}
// Xóa loại phòng
if (isset($_POST['delete_type_id'])) {
    $deleteId = (int)$_POST['delete_type_id'];
    // Kiểm tra có phòng nào thuộc loại này không
    $hasRoom = $db->fetchOne("SELECT 1 FROM Room WHERE RoomTypeID = ? LIMIT 1", [$deleteId]);
    if (!$hasRoom) {
        $db->delete('RoomType', 'RoomTypeID = ?', [$deleteId]);
        $deleteSuccess = true;
    } else {
        $deleteError = 'Không thể xóa loại phòng đang có phòng.';
    }
}

$roomTypes = $db->fetchAll("SELECT * FROM RoomType ORDER BY RoomTypeID ASC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý loại phòng - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="../index.php"><i class="fas fa-hotel"></i> Hotel Management</a>
            <div class="navbar-nav ms-auto">
                <a href="rooms_manage.php" class="btn btn-outline-light me-2"><i class="fas fa-tools"></i> Quản trị phòng</a>
                <a href="roomtypes_manage.php" class="btn btn-primary me-2"><i class="fas fa-list"></i> Quản lý loại phòng</a>
                <a href="../auth/logout.php" class="btn btn-outline-danger"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a>
            </div>
        </div>
    </nav>
    <div class="container my-5">
        <h2 class="mb-4 text-center text-primary"><i class="fas fa-list"></i> Quản lý loại phòng</h2>
        <?php if (!empty($addSuccess)): ?>
            <div class="alert alert-success">Thêm loại phòng thành công!</div>
        <?php elseif (!empty($editSuccess)): ?>
            <div class="alert alert-success">Cập nhật loại phòng thành công!</div>
        <?php elseif (!empty($deleteSuccess)): ?>
            <div class="alert alert-success">Xóa loại phòng thành công!</div>
        <?php elseif (!empty($deleteError)): ?>
            <div class="alert alert-danger"><?php echo $deleteError; ?></div>
        <?php endif; ?>
        <div class="row mb-4">
            <div class="col-md-6">
                <form method="post" class="d-flex align-items-end">
                    <div class="flex-grow-1 me-2">
                        <label class="form-label">Tên loại phòng mới</label>
                        <input type="text" name="type_name" class="form-control" required>
                    </div>
                    <button type="submit" name="add_type" class="btn btn-success"><i class="fas fa-plus"></i> Thêm</button>
                </form>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Tên loại phòng</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($roomTypes as $type): ?>
                    <tr>
                        <td><?php echo $type['RoomTypeID']; ?></td>
                        <td><?php echo htmlspecialchars($type['TypeName']); ?></td>
                        <td>
                            <!-- Sửa -->
                            <button class="btn btn-sm btn-info mb-1" data-bs-toggle="modal" data-bs-target="#editTypeModal<?php echo $type['RoomTypeID']; ?>"><i class="fas fa-edit"></i> Sửa</button>
                            <!-- Xóa -->
                            <form method="post" class="d-inline" onsubmit="return confirm('Bạn chắc chắn muốn xóa loại phòng này?');">
                                <input type="hidden" name="delete_type_id" value="<?php echo $type['RoomTypeID']; ?>">
                                <button type="submit" class="btn btn-sm btn-danger mb-1"><i class="fas fa-trash"></i> Xóa</button>
                            </form>
                        </td>
                    </tr>
                    <!-- Modal Sửa loại phòng -->
                    <div class="modal fade" id="editTypeModal<?php echo $type['RoomTypeID']; ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="post">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title"><i class="fas fa-edit"></i> Sửa loại phòng</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="edit_type_id" value="<?php echo $type['RoomTypeID']; ?>">
                                        <div class="mb-3">
                                            <label class="form-label">Tên loại phòng</label>
                                            <input type="text" name="edit_type_name" class="form-control" value="<?php echo htmlspecialchars($type['TypeName']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                        <button type="submit" class="btn btn-primary">Lưu</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>