<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';
requireAdmin('../auth/login.php');

$db = getDB();
$errors = [];
$success = '';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: rooms_manage.php');
    exit();
}
$roomId = (int)$_GET['id'];
$room = $db->fetchOne("SELECT * FROM Room WHERE RoomID = ?", [$roomId]);
if (!$room) {
    echo '<div class="alert alert-danger">Không tìm thấy phòng!</div>';
    exit();
}
$roomTypes = $db->fetchAll("SELECT * FROM RoomType");
$roomImage = $db->fetchOne("SELECT RoomImageName FROM RoomImage WHERE RoomImageID = ?", [$room['RoomImageID']]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $RoomNumber = trim($_POST['RoomNumber'] ?? '');
    $Price = floatval($_POST['Price'] ?? 0);
    $RoomTypeID = intval($_POST['RoomTypeID'] ?? 0);
    $Rate = floatval($_POST['Rate'] ?? 0);
    $Status = trim($_POST['Status'] ?? 'Available');
    $RoomImageID = $room['RoomImageID'];

    // Validate
    if ($RoomNumber === '') $errors[] = 'Số phòng không được để trống';
    if ($Price <= 0) $errors[] = 'Giá phòng phải lớn hơn 0';
    if ($RoomTypeID <= 0) $errors[] = 'Vui lòng chọn loại phòng';
    if ($Rate < 0 || $Rate > 5) $errors[] = 'Đánh giá phải từ 0 đến 5';

    // Xử lý upload ảnh mới nếu có
    if (isset($_FILES['RoomImage']) && $_FILES['RoomImage']['error'] === UPLOAD_ERR_OK) {
        $fileTmp = $_FILES['RoomImage']['tmp_name'];
        $fileName = basename($_FILES['RoomImage']['name']);
        $targetDir = '../img/';
        $targetFile = $targetDir . $fileName;
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($fileType, $allowedTypes)) {
            $errors[] = 'Chỉ cho phép file ảnh jpg, jpeg, png, gif';
        } elseif (move_uploaded_file($fileTmp, $targetFile)) {
            // Thêm vào bảng RoomImage nếu chưa có
            $img = $db->fetchOne("SELECT RoomImageID FROM RoomImage WHERE RoomImageName = ?", [$fileName]);
            if (!$img) {
                $RoomImageID = $db->insert('RoomImage', ['RoomImageName' => $fileName]);
            } else {
                $RoomImageID = $img['RoomImageID'];
            }
        } else {
            $errors[] = 'Lỗi upload ảnh';
        }
    }

    // Nếu không có lỗi thì cập nhật phòng
    if (empty($errors)) {
        $updateData = [
            'RoomNumber' => $RoomNumber,
            'Price' => $Price,
            'RoomTypeID' => $RoomTypeID,
            'RoomImageID' => $RoomImageID,
            'Rate' => $Rate,
            'Status' => $Status
        ];
        
        $db->update('Room', $updateData, 'RoomID = ?', [$roomId]);
        $success = 'Cập nhật phòng thành công!';
        
        // Reload lại dữ liệu mới
        $room = $db->fetchOne("SELECT * FROM Room WHERE RoomID = ?", [$roomId]);
        $roomImage = $db->fetchOne("SELECT RoomImageName FROM RoomImage WHERE RoomImageID = ?", [$room['RoomImageID']]);
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa phòng - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; }
        .form-container { background: #fff; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); max-width: 600px; margin: 40px auto; padding: 30px; }
        .img-preview { width: 120px; height: 90px; object-fit: cover; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="form-container">
        <h3 class="mb-4"><i class="fas fa-edit"></i> Sửa phòng</h3>
        <?php if ($errors): ?>
            <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?></ul></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Số phòng</label>
                <input type="text" name="RoomNumber" class="form-control" value="<?php echo htmlspecialchars($room['RoomNumber']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Giá phòng (VND)</label>
                <input type="number" name="Price" class="form-control" min="0" value="<?php echo htmlspecialchars($room['Price']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Loại phòng</label>
                <select name="RoomTypeID" class="form-select" required>
                    <option value="">-- Chọn loại phòng --</option>
                    <?php foreach ($roomTypes as $type): ?>
                        <option value="<?php echo $type['RoomTypeID']; ?>" <?php if ($room['RoomTypeID'] == $type['RoomTypeID']) echo 'selected'; ?>><?php echo htmlspecialchars($type['TypeName']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Đánh giá (0-5)</label>
                <input type="number" name="Rate" class="form-control" min="0" max="5" step="0.1" value="<?php echo htmlspecialchars($room['Rate']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Trạng thái</label>
                <select name="Status" class="form-select">
                    <option value="Available" <?php if ($room['Status'] == 'Available') echo 'selected'; ?>>Available</option>
                    <option value="Unavailable" <?php if ($room['Status'] == 'Unavailable') echo 'selected'; ?>>Unavailable</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Ảnh phòng hiện tại</label><br>
                <?php if ($roomImage): ?>
                    <img src="../img/<?php echo htmlspecialchars($roomImage['RoomImageName']); ?>" class="img-preview mb-2">
                <?php else: ?>
                    <span>Chưa có ảnh</span>
                <?php endif; ?>
            </div>
            <div class="mb-3">
                <label class="form-label">Chọn ảnh mới (nếu muốn thay)</label>
                <input type="file" name="RoomImage" class="form-control" accept="image/*">
            </div>
            <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Lưu thay đổi</button>
            <a href="rooms_manage.php" class="btn btn-secondary ms-2">Quay lại</a>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>