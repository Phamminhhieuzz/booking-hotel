<?php
// Admin: thêm / sửa / xoá loại phòng (không xoá loại đang có phòng).
require_once '../config/database.php';
require_once '../includes/layout.php';
requireAdmin();

$db = getDB();
$msg = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['type_name'] ?? '');
    $desc = trim($_POST['type_desc'] ?? '');
    $desc = $desc !== '' ? $desc : null;
    if (isset($_POST['delete_type_id'])) {
        $id = (int)$_POST['delete_type_id'];
        if ($db->fetchOne("SELECT 1 FROM Room WHERE RoomTypeID = ? LIMIT 1", [$id])) {
            $msg = ['danger', 'Không xoá được: vẫn còn phòng thuộc loại này.'];
        } else {
            $db->delete('RoomType', 'RoomTypeID = ?', [$id]);
            $msg = ['success', 'Đã xoá loại phòng.'];
        }
    } elseif ($name === '' || mb_strlen($name) > 100) {
        $msg = ['danger', 'Tên loại phòng không được trống (tối đa 100 ký tự).'];
    } elseif (isset($_POST['edit_type_id'])) {
        $db->update('RoomType', ['TypeName' => $name, 'Description' => $desc], 'RoomTypeID = ?', [(int)$_POST['edit_type_id']]);
        $msg = ['success', 'Đã cập nhật loại phòng "' . $name . '".'];
    } else {
        $db->insert('RoomType', ['TypeName' => $name, 'Description' => $desc]);
        $msg = ['success', 'Đã thêm loại phòng "' . $name . '".'];
    }
}

$roomTypes = $db->fetchAll("SELECT t.*, COUNT(r.RoomID) AS RoomCount FROM RoomType t
    LEFT JOIN Room r ON r.RoomTypeID = t.RoomTypeID GROUP BY t.RoomTypeID ORDER BY t.RoomTypeID");

layout_head('Loại phòng', 'admin');
?>
<div class="container">
    <header class="admin-head">
        <div>
            <h1>Loại phòng</h1>
            <p>Nhóm phòng theo hạng; khách lọc phòng theo danh sách này.</p>
        </div>
    </header>
    <?php if ($msg): ?><?= alert_box($msg[0], $msg[1]) ?><?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <form method="post" class="surface surface-pad">
                <h2 class="h5 mb-3">Thêm loại phòng</h2>
                <div class="mb-3">
                    <label for="type_name" class="form-label">Tên loại phòng</label>
                    <input type="text" id="type_name" name="type_name" class="form-control" maxlength="100" required>
                </div>
                <div class="mb-3">
                    <label for="type_desc" class="form-label">Mô tả</label>
                    <textarea id="type_desc" name="type_desc" class="form-control" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100"><i class="fa-solid fa-plus" aria-hidden="true"></i>Thêm</button>
            </form>
        </div>
        <div class="col-lg-8">
            <div class="surface table-wrap">
                <table class="table table-modern">
                    <thead><tr><th>Loại phòng</th><th>Số phòng</th><th class="text-end">Thao tác</th></tr></thead>
                    <tbody>
                        <?php foreach ($roomTypes as $t): $id = (int)$t['RoomTypeID']; ?>
                            <tr>
                                <td><strong><?= e($t['TypeName']) ?></strong><br><small class="text-muted"><?= e($t['Description'] ?? '') ?></small></td>
                                <td class="tabular"><?= (int)$t['RoomCount'] ?></td>
                                <td>
                                    <div class="row-actions">
                                        <button type="button" class="btn btn-outline-primary btn-icon" data-bs-toggle="modal" data-bs-target="#edit<?= $id ?>" aria-label="Sửa loại <?= e($t['TypeName']) ?>" title="Sửa"><i class="fa-solid fa-pen" aria-hidden="true"></i></button>
                                        <form method="post" onsubmit="return confirm('Xoá loại phòng này?');">
                                            <input type="hidden" name="delete_type_id" value="<?= $id ?>">
                                            <button type="submit" class="btn btn-danger-soft btn-icon" aria-label="Xoá loại <?= e($t['TypeName']) ?>" title="Xoá"><i class="fa-solid fa-trash" aria-hidden="true"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php foreach ($roomTypes as $t): $id = (int)$t['RoomTypeID']; ?>
    <div class="modal fade" id="edit<?= $id ?>" tabindex="-1" aria-labelledby="edit<?= $id ?>Title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="edit<?= $id ?>Title">Sửa loại phòng</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="edit_type_id" value="<?= $id ?>">
                    <div class="mb-3">
                        <label for="name<?= $id ?>" class="form-label">Tên loại phòng</label>
                        <input type="text" id="name<?= $id ?>" name="type_name" class="form-control" value="<?= e($t['TypeName']) ?>" maxlength="100" required>
                    </div>
                    <label for="desc<?= $id ?>" class="form-label">Mô tả</label>
                    <textarea id="desc<?= $id ?>" name="type_desc" class="form-control" rows="3"><?= e($t['Description'] ?? '') ?></textarea>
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
