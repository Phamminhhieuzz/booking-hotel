<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
requireAdmin();

$db = Database::getInstance();

// Thêm ảnh mới
if (isset($_POST['add_image']) && isset($_FILES['image_file'])) {
    $file = $_FILES['image_file'];
    $name = basename($file['name']);
    $targetDir = '../img/';
    $targetFile = $targetDir . $name;
    if ($file['error'] === 0 && move_uploaded_file($file['tmp_name'], $targetFile)) {
        $db->insert('RoomImage', ['RoomImageName' => $name]);
        $addSuccess = true;
    } else {
        $addError = 'Lỗi upload ảnh!';
    }
}
// Sửa tên ảnh
if (isset($_POST['edit_image_id'])) {
    $editId = (int)$_POST['edit_image_id'];
    $editName = trim($_POST['edit_image_name']);
    if ($editName) {
        $db->update('RoomImage', ['RoomImageName' => $editName], 'RoomImageID = ?', [$editId]);
        $editSuccess = true;
    }
}
// Xóa ảnh
if (isset($_POST['delete_image_id'])) {
    $deleteId = (int)$_POST['delete_image_id'];
    // Kiểm tra có phòng nào dùng ảnh này không
    $hasRoom = $db->fetchOne("SELECT 1 FROM Room WHERE RoomImageID = ? LIMIT 1", [$deleteId]);
    if (!$hasRoom) {
        // Xóa file vật lý
        $img = $db->fetchOne("SELECT RoomImageName FROM RoomImage WHERE RoomImageID = ?", [$deleteId]);
        if ($img && file_exists('../img/' . $img['RoomImageName'])) {
            unlink('../img/' . $img['RoomImageName']);
        }
        $db->delete('RoomImage', 'RoomImageID = ?', [$deleteId]);
        $deleteSuccess = true;
    } else {
        $deleteError = 'Không thể xóa ảnh đang được sử dụng.';
    }
}

$images = $db->fetchAll("SELECT * FROM RoomImage ORDER BY RoomImageID ASC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý ảnh phòng - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="../index.php"><i class="fas fa-hotel"></i> Hotel Management</a>
            <div class="navbar-nav ms-auto">
                <a href="rooms_manage.php" class="btn btn-outline-light me-2"><i class="fas fa-tools"></i> Quản trị phòng</a>
                <a href="roomimages_manage.php" class="btn btn-secondary me-2"><i class="fas fa-image"></i> Quản lý ảnh phòng</a>
                <a href="../auth/logout.php" class="btn btn-outline-danger"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a>
            </div>
        </div>
    </nav>
    <div class="container my-5">
        <h2 class="mb-4 text-center text-secondary"><i class="fas fa-image"></i> Quản lý ảnh phòng</h2>
        <?php if (!empty($addSuccess)): ?>
            <div class="alert alert-success">Thêm ảnh thành công!</div>
        <?php elseif (!empty($addError)): ?>
            <div class="alert alert-danger"><?php echo $addError; ?></div>
        <?php elseif (!empty($editSuccess)): ?>
            <div class="alert alert-success">Cập nhật tên ảnh thành công!</div>
        <?php elseif (!empty($deleteSuccess)): ?>
            <div class="alert alert-success">Xóa ảnh thành công!</div>
        <?php elseif (!empty($deleteError)): ?>
            <div class="alert alert-danger"><?php echo $deleteError; ?></div>
        <?php endif; ?>
        <div class="row mb-4">
            <div class="col-md-6">
                <form method="post" enctype="multipart/form-data" class="d-flex align-items-end">
                    <div class="flex-grow-1 me-2">
                        <label class="form-label">Chọn ảnh mới</label>
                        <input type="file" name="image_file" class="form-control" required accept="image/*">
                    </div>
                    <button type="submit" name="add_image" class="btn btn-success"><i class="fas fa-plus"></i> Thêm</button>
                </form>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Ảnh</th>
                        <th>Tên file</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($images as $img): ?>
                    <tr>
                        <td><?php echo $img['RoomImageID']; ?></td>
                        <td><img src="../img/<?php echo htmlspecialchars($img['RoomImageName']); ?>" style="width:80px;height:60px;object-fit:cover;"></td>
                        <td><?php echo htmlspecialchars($img['RoomImageName']); ?></td>
                        <td>
                            <!-- Sửa tên ảnh -->
                            <button class="btn btn-sm btn-info mb-1" data-bs-toggle="modal" data-bs-target="#editImageModal<?php echo $img['RoomImageID']; ?>"><i class="fas fa-edit"></i> Sửa tên</button>
                            <!-- Xóa ảnh -->
                            <form method="post" class="d-inline" onsubmit="return confirm('Bạn chắc chắn muốn xóa ảnh này?');">
                                <input type="hidden" name="delete_image_id" value="<?php echo $img['RoomImageID']; ?>">
                                <button type="submit" class="btn btn-sm btn-danger mb-1"><i class="fas fa-trash"></i> Xóa</button>
                            </form>
                        </td>
                    </tr>
                    <!-- Modal Sửa tên ảnh -->
                    <div class="modal fade" id="editImageModal<?php echo $img['RoomImageID']; ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="post">
                                    <div class="modal-header bg-secondary text-white">
                                        <h5 class="modal-title"><i class="fas fa-edit"></i> Sửa tên ảnh</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="edit_image_id" value="<?php echo $img['RoomImageID']; ?>">
                                        <div class="mb-3">
                                            <label class="form-label">Tên file</label>
                                            <input type="text" name="edit_image_name" class="form-control" value="<?php echo htmlspecialchars($img['RoomImageName']); ?>" required>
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