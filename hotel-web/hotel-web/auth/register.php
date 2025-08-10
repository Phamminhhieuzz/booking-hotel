<?php
require_once '../config/database.php';

session_start();

// Nếu đã đăng nhập thì chuyển về trang chủ
if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullName = trim($_POST['fullName'] ?? '');
    $nameAccount = trim($_POST['nameAccount'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';
    $phoneNumber = trim($_POST['phoneNumber'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Validation
    if (empty($fullName)) {
        $errors[] = "Họ tên không được để trống";
    }

    if (empty($nameAccount)) {
        $errors[] = "Tên tài khoản không được để trống";
    } elseif (strlen($nameAccount) < 3) {
        $errors[] = "Tên tài khoản phải có ít nhất 3 ký tự";
    }

    if (empty($password)) {
        $errors[] = "Mật khẩu không được để trống";
    } elseif (strlen($password) < 6) {
        $errors[] = "Mật khẩu phải có ít nhất 6 ký tự";
    }

    if ($password !== $confirmPassword) {
        $errors[] = "Mật khẩu xác nhận không khớp";
    }

    if (empty($phoneNumber)) {
        $errors[] = "Số điện thoại không được để trống";
    }

    if (empty($email)) {
        $errors[] = "Email không được để trống";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không hợp lệ";
    }

    // Kiểm tra tài khoản đã tồn tại chưa
    if (empty($errors)) {
        $db = getDB();
        
        // Kiểm tra NameAccount
        $existingUser = $db->fetchOne("SELECT UserID FROM User WHERE NameAccount = ?", [$nameAccount]);
        if ($existingUser) {
            $errors[] = "Tên tài khoản đã tồn tại";
        }

        // Kiểm tra Email
        $existingEmail = $db->fetchOne("SELECT UserID FROM User WHERE Email = ?", [$email]);
        if ($existingEmail) {
            $errors[] = "Email đã được sử dụng";
        }

        // Kiểm tra PhoneNumber
        $existingPhone = $db->fetchOne("SELECT UserID FROM User WHERE PhoneNumber = ?", [$phoneNumber]);
        if ($existingPhone) {
            $errors[] = "Số điện thoại đã được sử dụng";
        }
    }

    // Nếu không có lỗi thì đăng ký
    if (empty($errors)) {
        try {
            $db = getDB();
            
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Lấy RoleID mặc định (giả sử RoleID = 2 là user thường)
            $userData = [
                'FullName' => $fullName,
                'NameAccount' => $nameAccount,
                'Password' => $hashedPassword,
                'PhoneNumber' => $phoneNumber,
                'Address' => $address,
                'Email' => $email,
                'RoleID' => 2 // User thường
            ];

            $userId = $db->insert('User', $userData);
            
            if ($userId) {
                $success = "Đăng ký thành công! Vui lòng đăng nhập.";
                // Chuyển hướng sau 2 giây
                header("refresh:2;url=login.php");
            }
        } catch (Exception $e) {
            $errors[] = "Lỗi đăng ký: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký - Hotel Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .register-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 100%;
            max-width: 500px;
        }
        .register-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .register-body {
            padding: 40px;
        }
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .alert {
            border-radius: 10px;
            border: none;
        }
        .input-group-text {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-right: none;
        }
        .form-control {
            border-left: none;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <h2><i class="fas fa-user-plus"></i> Đăng Ký</h2>
            <p class="mb-0">Tạo tài khoản mới để sử dụng dịch vụ</p>
        </div>
        
        <div class="register-body">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label for="fullName" class="form-label">Họ và tên</label>
                    <input type="text" class="form-control" id="fullName" name="fullName" 
                           value="<?php echo htmlspecialchars($_POST['fullName'] ?? ''); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="nameAccount" class="form-label">Tên tài khoản</label>
                    <input type="text" class="form-control" id="nameAccount" name="nameAccount" 
                           value="<?php echo htmlspecialchars($_POST['nameAccount'] ?? ''); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" 
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="phoneNumber" class="form-label">Số điện thoại</label>
                    <input type="tel" class="form-control" id="phoneNumber" name="phoneNumber" 
                           value="<?php echo htmlspecialchars($_POST['phoneNumber'] ?? ''); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Địa chỉ</label>
                    <textarea class="form-control" id="address" name="address" rows="2"><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Mật khẩu</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" required>
                        <span class="input-group-text" onclick="togglePassword('password')">
                            <i class="fas fa-eye" id="password-icon"></i>
                        </span>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="confirmPassword" class="form-label">Xác nhận mật khẩu</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" required>
                        <span class="input-group-text" onclick="togglePassword('confirmPassword')">
                            <i class="fas fa-eye" id="confirmPassword-icon"></i>
                        </span>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-register w-100 mb-3">
                    <i class="fas fa-user-plus"></i> Đăng Ký
                </button>

                <div class="text-center">
                    <p class="mb-0">Đã có tài khoản? 
                        <a href="login.php" class="text-decoration-none">Đăng nhập ngay</a>
                    </p>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(inputId + '-icon');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html> 