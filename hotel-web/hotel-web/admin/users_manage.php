<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
requireAdmin();

$db = Database::getInstance();

// Xử lý xóa user
if (isset($_POST['delete_user_id'])) {
    $deleteId = (int)$_POST['delete_user_id'];
    // Không cho phép xóa chính mình
    if ($deleteId != $_SESSION['user_id']) {
        // Kiểm tra user có booking chưa
        $hasBooking = $db->fetchOne("SELECT 1 FROM Booking WHERE UserID = ? LIMIT 1", [$deleteId]);
        if (!$hasBooking) {
            $db->delete('User', 'UserID = ?', [$deleteId]);
            $deleteSuccess = true;
        } else {
            $deleteError = 'Không thể xóa user đã có đặt phòng.';
        }
    } else {
        $deleteError = 'Không thể xóa chính mình!';
    }
}

// Xử lý cập nhật user
if (isset($_POST['edit_user_id'])) {
    $editId = (int)$_POST['edit_user_id'];
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $roleId = (int)$_POST['role_id'];
    $db->update('User', [
        'FullName' => $fullname,
        'Email' => $email,
        'RoleID' => $roleId
    ], 'UserID = ?', [$editId]);
    $editSuccess = true;
}

// Lấy danh sách user
$users = $db->fetchAll("SELECT u.*, r.RoleName FROM User u LEFT JOIN Role r ON u.RoleID = r.RoleID ORDER BY u.UserID ASC");
$roles = $db->fetchAll("SELECT * FROM Role");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý user - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="../index.php"><i class="fas fa-hotel"></i> Hotel Management</a>
            <div class="navbar-nav ms-auto">
                <a href="rooms_manage.php" class="btn btn-outline-light me-2"><i class="fas fa-tools"></i> Quản trị phòng</a>
                <a href="users_manage.php" class="btn btn-dark me-2"><i class="fas fa-users"></i> Quản lý user</a>
                <a href="../auth/logout.php" class="btn btn-outline-danger"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a>
            </div>
        </div>
    </nav>
    <div class="container my-5">
        <h2 class="mb-4 text-center text-primary"><i class="fas fa-users"></i> Quản lý user</h2>
        <?php if (!empty($deleteSuccess)): ?>
            <div class="alert alert-success">Xóa user thành công!</div>
        <?php elseif (!empty($deleteError)): ?>
            <div class="alert alert-danger"><?php echo $deleteError; ?></div>
        <?php elseif (!empty($editSuccess)): ?>
            <div class="alert alert-success">Cập nhật user thành công!</div>
        <?php endif; ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Họ tên</th>
                        <th>Tài khoản</th>
                        <th>Email</th>
                        <th>Vai trò</th>
                        <th>Điện thoại</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['UserID']; ?></td>
                        <td><?php echo htmlspecialchars($user['FullName']); ?></td>
                        <td><?php echo htmlspecialchars($user['NameAccount']); ?></td>
                        <td><?php echo htmlspecialchars($user['Email']); ?></td>
                        <td><?php echo htmlspecialchars($user['RoleName']); ?></td>
                        <td><?php echo htmlspecialchars($user['PhoneNumber']); ?></td>
                        <td>
                            <!-- Sửa -->
                            <button class="btn btn-sm btn-info mb-1" data-bs-toggle="modal" data-bs-target="#editUserModal<?php echo $user['UserID']; ?>"><i class="fas fa-edit"></i> Sửa</button>
                            <!-- Xóa -->
                            <form method="post" class="d-inline" onsubmit="return confirm('Bạn chắc chắn muốn xóa user này?');">
                                <input type="hidden" name="delete_user_id" value="<?php echo $user['UserID']; ?>">
                                <button type="submit" class="btn btn-sm btn-danger mb-1"><i class="fas fa-trash"></i> Xóa</button>
                            </form>
                        </td>
                    </tr>
                    <!-- Modal Sửa user -->
                    <div class="modal fade" id="editUserModal<?php echo $user['UserID']; ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="post">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title"><i class="fas fa-edit"></i> Sửa user</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="edit_user_id" value="<?php echo $user['UserID']; ?>">
                                        <div class="mb-3">
                                            <label class="form-label">Họ tên</label>
                                            <input type="text" name="fullname" class="form-control" value="<?php echo htmlspecialchars($user['FullName']); ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['Email']); ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Vai trò</label>
                                            <select name="role_id" class="form-select">
                                                <?php foreach ($roles as $role): ?>
                                                    <option value="<?php echo $role['RoleID']; ?>" <?php if ($user['RoleID'] == $role['RoleID']) echo 'selected'; ?>><?php echo htmlspecialchars($role['RoleName']); ?></option>
                                                <?php endforeach; ?>
                                            </select>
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