<?php
// Form phòng dùng chung cho admin/rooms_add.php và admin/rooms_edit.php: đọc + kiểm tra dữ liệu, lưu, và vẽ form.
require_once __DIR__ . '/layout.php';

/**
 * Đọc form, kiểm tra từng ô; hợp lệ thì thêm mới ($roomId = null) hoặc cập nhật phòng.
 * @return array [dữ liệu đã nhập, lỗi theo ô] — lỗi rỗng nghĩa là đã lưu.
 */
function save_room_form(Database $db, ?int $roomId, ?int $currentImageId) {
    $d = [
        'RoomNumber' => trim($_POST['RoomNumber'] ?? ''),
        'Price' => $_POST['Price'] ?? '',
        'RoomTypeID' => (int)($_POST['RoomTypeID'] ?? 0),
        'Rate' => $_POST['Rate'] ?? '0',
        'Status' => $_POST['Status'] ?? 'Available',
        'Description' => trim($_POST['Description'] ?? ''),
    ];
    $err = [];
    if ($d['RoomNumber'] === '' || mb_strlen($d['RoomNumber']) > 20) {
        $err['RoomNumber'] = 'Nhập số phòng (tối đa 20 ký tự).';
    } elseif ($db->fetchOne("SELECT 1 FROM Room WHERE RoomNumber = ? AND RoomID <> ?", [$d['RoomNumber'], $roomId ?? 0])) {
        $err['RoomNumber'] = 'Số phòng này đã tồn tại.';
    }
    if (!is_numeric($d['Price']) || $d['Price'] <= 0 || $d['Price'] > 99999999) {
        $err['Price'] = 'Giá phải lớn hơn 0 và nhỏ hơn 100 triệu.';
    }
    if (!$db->fetchOne("SELECT 1 FROM RoomType WHERE RoomTypeID = ?", [$d['RoomTypeID']])) {
        $err['RoomTypeID'] = 'Chọn loại phòng.';
    }
    if (!is_numeric($d['Rate']) || $d['Rate'] < 0 || $d['Rate'] > 5) {
        $err['Rate'] = 'Đánh giá từ 0 đến 5.';
    }
    if (!isset(ROOM_STATUS[$d['Status']])) {
        $err['Status'] = 'Trạng thái không hợp lệ.';
    }

    $d['RoomImageID'] = $currentImageId;
    // Chỉ lưu ảnh khi các ô khác đã hợp lệ, tránh để lại file rác
    if (!$err && !empty($_FILES['RoomImage']['name'])) {
        try {
            $d['RoomImageID'] = $db->insert('RoomImage', ['RoomImageName' => save_room_image($_FILES['RoomImage'])]);
        } catch (RuntimeException $ex) {
            $err['RoomImage'] = $ex->getMessage();
        }
    }

    if (!$err) {
        $data = $d;
        $data['Description'] = $d['Description'] !== '' ? $d['Description'] : null;
        $roomId ? $db->update('Room', $data, 'RoomID = ?', [$roomId]) : $db->insert('Room', $data);
    }
    return [$d, $err];
}

function room_form(array $room, array $roomTypes, array $errors, ?string $imageName, string $submitLabel) {
    $f = fn($k) => e($room[$k] ?? '');
    ob_start(); ?>
    <form method="post" enctype="multipart/form-data" class="surface surface-pad" novalidate>
        <div class="row g-3">
            <div class="col-sm-6">
                <label for="RoomNumber" class="form-label">Số phòng</label>
                <input type="text" id="RoomNumber" name="RoomNumber" class="form-control<?= invalid($errors, 'RoomNumber') ?>" value="<?= $f('RoomNumber') ?>" maxlength="20" required>
                <?= field_error($errors, 'RoomNumber') ?>
            </div>
            <div class="col-sm-6">
                <label for="RoomTypeID" class="form-label">Loại phòng</label>
                <select id="RoomTypeID" name="RoomTypeID" class="form-select<?= invalid($errors, 'RoomTypeID') ?>" required>
                    <option value="">Chọn loại phòng</option>
                    <?php foreach ($roomTypes as $t): ?>
                        <option value="<?= (int)$t['RoomTypeID'] ?>"<?= (int)($room['RoomTypeID'] ?? 0) === (int)$t['RoomTypeID'] ? ' selected' : '' ?>><?= e($t['TypeName']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= field_error($errors, 'RoomTypeID') ?>
            </div>
            <div class="col-sm-6">
                <label for="Price" class="form-label">Giá mỗi đêm (₫)</label>
                <input type="number" id="Price" name="Price" class="form-control<?= invalid($errors, 'Price') ?>" value="<?= is_numeric($room['Price'] ?? '') ? (float)$room['Price'] : $f('Price') ?>" min="1000" step="1000" required>
                <?= field_error($errors, 'Price') ?>
            </div>
            <div class="col-sm-3">
                <label for="Rate" class="form-label">Đánh giá (0–5)</label>
                <input type="number" id="Rate" name="Rate" class="form-control<?= invalid($errors, 'Rate') ?>" value="<?= $f('Rate') ?>" min="0" max="5" step="0.1">
                <?= field_error($errors, 'Rate') ?>
            </div>
            <div class="col-sm-3">
                <label for="Status" class="form-label">Trạng thái</label>
                <select id="Status" name="Status" class="form-select<?= invalid($errors, 'Status') ?>">
                    <?php foreach (ROOM_STATUS as $value => [$label]): ?>
                        <option value="<?= $value ?>"<?= ($room['Status'] ?? 'Available') === $value ? ' selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
                <?= field_error($errors, 'Status') ?>
            </div>
            <div class="col-12">
                <label for="Description" class="form-label">Mô tả</label>
                <textarea id="Description" name="Description" class="form-control" rows="3" placeholder="Ví dụ: Phòng đôi có ban công nhìn ra thành phố"><?= $f('Description') ?></textarea>
            </div>
            <div class="col-12">
                <label for="RoomImage" class="form-label">Ảnh phòng</label>
                <div class="d-flex flex-wrap gap-3 align-items-center">
                    <?php if ($imageName): ?><?= room_photo($imageName, 'Ảnh hiện tại', 'img-preview') ?><?php endif; ?>
                    <div class="flex-grow-1">
                        <input type="file" id="RoomImage" name="RoomImage" class="form-control<?= invalid($errors, 'RoomImage') ?>" accept="image/jpeg,image/png,image/gif,image/webp" aria-describedby="RoomImage-help">
                        <?= field_error($errors, 'RoomImage') ?: '<div class="form-text" id="RoomImage-help">JPG, PNG, GIF hoặc WEBP, tối đa 2 MB.' . ($imageName ? ' Bỏ trống để giữ ảnh hiện tại.' : '') . '</div>' ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2 mt-4">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk" aria-hidden="true"></i><?= e($submitLabel) ?></button>
            <a href="rooms_manage.php" class="btn btn-ghost">Huỷ</a>
        </div>
    </form>
    <?php return ob_get_clean();
}
