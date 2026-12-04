<?php
// Đăng ký tài khoản khách (RoleID 2); mật khẩu được hash trước khi lưu.
require_once '../config/database.php';
require_once '../includes/layout.php';

if (isLoggedIn()) {
    header('Location: ../index.php');
    exit();
}

$fields = ['fullName', 'nameAccount', 'email', 'phoneNumber', 'address'];
$v = [];
foreach ($fields as $f) {
    $v[$f] = trim($_POST[$f] ?? '');
}
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';

    if ($v['fullName'] === '') $errors['fullName'] = 'Nhập họ và tên.';
    if (mb_strlen($v['nameAccount']) < 3) $errors['nameAccount'] = 'Tên tài khoản cần ít nhất 3 ký tự.';
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Email chưa đúng định dạng.';
    if (!preg_match('/^\+?[0-9 .-]{9,15}$/', $v['phoneNumber'])) $errors['phoneNumber'] = 'Số điện thoại chưa đúng (9–15 chữ số).';
    if (strlen($password) < 6) $errors['password'] = 'Mật khẩu cần ít nhất 6 ký tự.';
    elseif ($password !== $confirmPassword) $errors['confirmPassword'] = 'Mật khẩu xác nhận không khớp.';
    // Giới hạn theo độ dài cột trong CSDL, tránh lỗi SQL khi nhập quá dài
    foreach (['fullName' => 100, 'nameAccount' => 50, 'email' => 100, 'phoneNumber' => 20, 'address' => 255] as $f => $max) {
        if (!isset($errors[$f]) && mb_strlen($v[$f]) > $max) $errors[$f] = "Tối đa $max ký tự.";
    }

    if (!$errors) {
        $db = getDB();
        if ($db->fetchOne("SELECT 1 FROM User WHERE NameAccount = ?", [$v['nameAccount']])) $errors['nameAccount'] = 'Tên tài khoản đã có người dùng.';
        if ($db->fetchOne("SELECT 1 FROM User WHERE Email = ?", [$v['email']])) $errors['email'] = 'Email này đã được đăng ký.';
        if ($db->fetchOne("SELECT 1 FROM User WHERE PhoneNumber = ?", [$v['phoneNumber']])) $errors['phoneNumber'] = 'Số điện thoại này đã được đăng ký.';
    }

    if (!$errors) {
        $db->insert('User', [
            'FullName' => $v['fullName'],
            'NameAccount' => $v['nameAccount'],
            'Password' => password_hash($password, PASSWORD_DEFAULT),
            'PhoneNumber' => $v['phoneNumber'],
            'Address' => $v['address'],
            'Email' => $v['email'],
            'RoleID' => 2,
        ]);
        header('Location: login.php?registered=1');
        exit();
    }
}

function reg_input($id, $label, $type, array $v, array $errors, $attrs = '') {
    return '<label for="' . $id . '" class="form-label">' . $label . '</label>'
        . '<input type="' . $type . '" class="form-control' . invalid($errors, $id) . '" id="' . $id . '" name="' . $id . '" value="' . e($v[$id] ?? '') . '" ' . $attrs
        . (isset($errors[$id]) ? ' aria-describedby="' . $id . '-error"' : '') . '>'
        . field_error($errors, $id);
}

layout_head('Đăng ký');
?>
<div class="auth-wrap">
    <div class="auth-card wide surface surface-pad">
        <span class="eyebrow">Tạo tài khoản</span>
        <h1>Đăng ký</h1>
        <p class="text-muted mb-4">Chỉ mất một phút để bắt đầu đặt phòng.</p>

        <form method="post" novalidate>
            <div class="row g-3">
                <div class="col-sm-6"><?= reg_input('fullName', 'Họ và tên', 'text', $v, $errors, 'autocomplete="name" maxlength="100" required') ?></div>
                <div class="col-sm-6"><?= reg_input('nameAccount', 'Tên tài khoản', 'text', $v, $errors, 'autocomplete="username" maxlength="50" required') ?></div>
                <div class="col-sm-6"><?= reg_input('email', 'Email', 'email', $v, $errors, 'autocomplete="email" maxlength="100" required') ?></div>
                <div class="col-sm-6"><?= reg_input('phoneNumber', 'Số điện thoại', 'tel', $v, $errors, 'autocomplete="tel" maxlength="20" required') ?></div>
                <div class="col-12"><?= reg_input('address', 'Địa chỉ (không bắt buộc)', 'text', $v, $errors, 'autocomplete="street-address" maxlength="255"') ?></div>
                <div class="col-sm-6">
                    <label for="password" class="form-label">Mật khẩu</label>
                    <div class="input-group has-validation">
                        <input type="password" class="form-control<?= invalid($errors, 'password') ?>" id="password" name="password" autocomplete="new-password" minlength="6" required aria-describedby="password-help">
                        <button type="button" class="btn btn-toggle" data-toggle-password="password" aria-label="Hiện mật khẩu" aria-pressed="false"><i class="fa-solid fa-eye" aria-hidden="true"></i></button>
                    </div>
                    <?= field_error($errors, 'password') ?: '<div class="form-text" id="password-help">Ít nhất 6 ký tự.</div>' ?>
                </div>
                <div class="col-sm-6">
                    <label for="confirmPassword" class="form-label">Nhập lại mật khẩu</label>
                    <div class="input-group has-validation">
                        <input type="password" class="form-control<?= invalid($errors, 'confirmPassword') ?>" id="confirmPassword" name="confirmPassword" autocomplete="new-password" required>
                        <button type="button" class="btn btn-toggle" data-toggle-password="confirmPassword" aria-label="Hiện mật khẩu" aria-pressed="false"><i class="fa-solid fa-eye" aria-hidden="true"></i></button>
                    </div>
                    <?= field_error($errors, 'confirmPassword') ?>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100 mt-4">Tạo tài khoản</button>
        </form>
        <p class="auth-switch">Đã có tài khoản? <a href="login.php">Đăng nhập</a></p>
    </div>
</div>
<?php layout_foot(); ?>
