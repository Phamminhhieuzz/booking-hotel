<?php
// Admin: thư viện ảnh phòng. Tải lên qua save_room_image() (chỉ nhận ảnh thật), không xoá ảnh đang dùng.
require_once '../config/database.php';
require_once '../includes/layout.php';
requireAdmin();

$db = getDB();
$msg = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_image_id'])) {
        $id = (int)$_POST['delete_image_id'];
        $img = $db->fetchOne("SELECT RoomImageName FROM RoomImage WHERE RoomImageID = ?", [$id]);
        if ($db->fetchOne("SELECT 1 FROM Room WHERE RoomImageID = ? LIMIT 1", [$id])) {
            $msg = ['danger', 'Không xoá được: ảnh đang được dùng cho một phòng.'];
        } elseif ($img) {
            $path = __DIR__ . '/../img/' . basename($img['RoomImageName']);
            if (is_file($path)) {
                unlink($path);
            }
            $db->delete('RoomImage', 'RoomImageID = ?', [$id]);
            $msg = ['success', 'Đã xoá ảnh.'];
        }
    } else {
        try {
            $db->insert('RoomImage', ['RoomImageName' => save_room_image($_FILES['image_file'] ?? [])]);
            $msg = ['success', 'Đã tải ảnh lên.'];
        } catch (RuntimeException $ex) {
            $msg = ['danger', $ex->getMessage()];
        }
    }
}

$images = $db->fetchAll("SELECT i.*, GROUP_CONCAT(r.RoomNumber ORDER BY r.RoomNumber SEPARATOR ', ') AS UsedBy
    FROM RoomImage i LEFT JOIN Room r ON r.RoomImageID = i.RoomImageID
    GROUP BY i.RoomImageID ORDER BY i.RoomImageID DESC");

layout_head('Ảnh phòng', 'admin');
?>
<div class="container">
    <header class="admin-head">
        <div>
            <h1>Ảnh phòng</h1>
            <p>Ảnh đã tải lên. Gắn ảnh cho phòng ở trang Sửa phòng.</p>
        </div>
        <form method="post" enctype="multipart/form-data" class="d-flex flex-wrap gap-2 align-items-end">
            <div>
                <label for="image_file" class="form-label">Tải ảnh mới</label>
                <input type="file" id="image_file" name="image_file" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp" required>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-upload" aria-hidden="true"></i>Tải lên</button>
        </form>
    </header>
    <?php if ($msg): ?><?= alert_box($msg[0], $msg[1]) ?><?php endif; ?>

    <?php if ($images): ?>
        <div class="row g-3">
            <?php foreach ($images as $img): ?>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="surface h-100 overflow-hidden">
                        <div class="ratio ratio-4x3"><?= room_photo($img['RoomImageName'], 'Ảnh ' . $img['RoomImageName']) ?></div>
                        <div class="p-3 d-flex justify-content-between align-items-center gap-2">
                            <div class="small">
                                <div class="text-truncate" style="max-width: 160px" title="<?= e($img['RoomImageName']) ?>"><?= e($img['RoomImageName']) ?></div>
                                <span class="text-muted"><?= $img['UsedBy'] ? 'Phòng ' . e($img['UsedBy']) : 'Chưa dùng' ?></span>
                            </div>
                            <?php if (!$img['UsedBy']): ?>
                                <form method="post" onsubmit="return confirm('Xoá ảnh này?');">
                                    <input type="hidden" name="delete_image_id" value="<?= (int)$img['RoomImageID'] ?>">
                                    <button type="submit" class="btn btn-danger-soft btn-icon" aria-label="Xoá ảnh <?= e($img['RoomImageName']) ?>" title="Xoá"><i class="fa-solid fa-trash" aria-hidden="true"></i></button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="surface empty-state"><i class="fa-solid fa-images" aria-hidden="true"></i><h2>Chưa có ảnh nào</h2></div>
    <?php endif; ?>
</div>
<?php layout_foot('admin'); ?>
