<?php
// Admin: người dùng — sửa họ tên, email, vai trò; xoá người chưa có đơn.
require_once '../config/database.php';
require_once '../includes/layout.php';
requireAdmin();

$db = getDB();
$me = (int)$_SESSION['user_id'];
$msg = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_user_id'])) {
        $id = (int)$_POST['delete_user_id'];
        if ($id === $me) {
            $msg = ['danger', 'Không thể xoá chính tài khoản đang đăng nhập.'];
        } elseif ($db->fetchOne("SELECT 1 FROM Booking WHERE UserID = ? LIMIT 1", [$id])) {
            // Khoá ngoại ON DELETE CASCADE sẽ xoá luôn lịch sử đặt phòng của người này
            $msg = ['danger', 'Không xoá được: người dùng đã có đơn đặt phòng.'];
        } else {
            $db->delete('User', 'UserID = ?', [$id]);
            $msg = ['success', 'Đã xoá người dùng.'];
        }
    } elseif (isset($_POST['edit_user_id'])) {
        $id = (int)$_POST['edit_user_id'];
        $fullname = trim($_POST['fullname'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $roleId = (int)($_POST['role_id'] ?? 2);
        if ($fullname === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $msg = ['danger', 'Cần nhập họ tên và email đúng định dạng.'];
        } elseif ($db->fetchOne("SELECT 1 FROM User WHERE Email = ? AND UserID <> ?", [$email, $id])) {
            $msg = ['danger', 'Email này đã thuộc người dùng khác.'];
        } else {
            $data = ['FullName' => $fullname, 'Email' => $email];
            // Không cho tự hạ quyền của chính mình, tránh khoá mình khỏi trang quản trị
            if ($id !== $me) {
                $data['RoleID'] = $roleId;
            }
            $db->update('User', $data, 'UserID = ?', [$id]);
            $msg = ['success', 'Đã cập nhật ' . $fullname . '.'];
        }
    }
}

$users = $db->fetchAll("SELECT u.*, r.RoleName, (SELECT COUNT(*) FROM Booking b WHERE b.UserID = u.UserID) AS BookingCount
    FROM User u LEFT JOIN Role r ON u.RoleID = r.RoleID ORDER BY u.UserID");
$roles = $db->fetchAll("SELECT * FROM Role ORDER BY RoleID");

layout_head('Người dùng', 'admin');
?>
<div class="container">
    <header class="admin-head">
        <div>
            <h1>Người dùng</h1>
            <p><?= count($users) ?> tài khoản</p>
        </div>
    </header>
    <?php if ($msg): ?><?= alert_box($msg[0], $msg[1]) ?><?php endif; ?>

    <div class="surface table-wrap">
        <table class="table table-modern">
            <thead><tr><th>Người dùng</th><th>Liên hệ</th><th>Vai trò</th><th>Đơn</th><th class="text-end">Thao tác</th></tr></thead>
            <tbody>
                <?php foreach ($users as $u): $id = (int)$u['UserID']; ?>
                    <tr>
                        <td><strong><?= e($u['FullName']) ?></strong><?= $id === $me ? ' <small class="text-muted">(bạn)</small>' : '' ?><br><small class="text-muted">@<?= e($u['NameAccount']) ?></small></td>
                        <td><?= e($u['Email']) ?><br><small class="text-muted"><?= e($u['PhoneNumber']) ?></small></td>
                        <td><span class="badge-status <?= (int)$u['RoleID'] === 1 ? 'tone-primary' : 'tone-neutral' ?>"><i class="fa-solid <?= (int)$u['RoleID'] === 1 ? 'fa-shield-halved' : 'fa-user' ?>" aria-hidden="true"></i><?= e($u['RoleName']) ?></span></td>
                        <td class="tabular"><?= (int)$u['BookingCount'] ?></td>
                        <td>
                            <div class="row-actions">
                                <button type="button" class="btn btn-outline-primary btn-icon" data-bs-toggle="modal" data-bs-target="#user<?= $id ?>" aria-label="Sửa <?= e($u['FullName']) ?>" title="Sửa"><i class="fa-solid fa-pen" aria-hidden="true"></i></button>
                                <?php if ($id !== $me): ?>
                                    <form method="post" onsubmit="return confirm('Xoá người dùng này?');">
                                        <input type="hidden" name="delete_user_id" value="<?= $id ?>">
                                        <button type="submit" class="btn btn-danger-soft btn-icon" aria-label="Xoá <?= e($u['FullName']) ?>" title="Xoá"><i class="fa-solid fa-trash" aria-hidden="true"></i></button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php foreach ($users as $u): $id = (int)$u['UserID']; ?>
    <div class="modal fade" id="user<?= $id ?>" tabindex="-1" aria-labelledby="user<?= $id ?>Title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="user<?= $id ?>Title">Sửa @<?= e($u['NameAccount']) ?></h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="edit_user_id" value="<?= $id ?>">
                    <div class="mb-3">
                        <label for="fn<?= $id ?>" class="form-label">Họ tên</label>
                        <input type="text" id="fn<?= $id ?>" name="fullname" class="form-control" value="<?= e($u['FullName']) ?>" maxlength="100" required>
                    </div>
                    <div class="mb-3">
                        <label for="em<?= $id ?>" class="form-label">Email</label>
                        <input type="email" id="em<?= $id ?>" name="email" class="form-control" value="<?= e($u['Email']) ?>" maxlength="100" required>
                    </div>
                    <label for="ro<?= $id ?>" class="form-label">Vai trò</label>
                    <select id="ro<?= $id ?>" name="role_id" class="form-select"<?= $id === $me ? ' disabled aria-describedby="ro' . $id . '-help"' : '' ?>>
                        <?php foreach ($roles as $role): ?>
                            <option value="<?= (int)$role['RoleID'] ?>"<?= (int)$u['RoleID'] === (int)$role['RoleID'] ? ' selected' : '' ?>><?= e($role['RoleName']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($id === $me): ?><div class="form-text" id="ro<?= $id ?>-help">Bạn không thể tự đổi vai trò của mình.</div><?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary">Lưu</button>
                </div>
            </form>
        </div>
    </div>
<?php endforeach; ?>
<?php layout_foot('admin'); ?>
