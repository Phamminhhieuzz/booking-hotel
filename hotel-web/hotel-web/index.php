<?php
require_once 'includes/auth_check.php';

// Lấy thông tin user hiện tại
$currentUser = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .hero-section {
            padding: 100px 0;
            color: white;
            text-align: center;
        }
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin: 20px 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-5px);
        }
        .auth-buttons {
            margin-top: 30px;
        }
        .btn-custom {
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            margin: 10px;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
        }
        .user-info {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 20px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-hotel"></i> Hotel Management
            </a>
            <div class="navbar-nav ms-auto">
                <?php if (isLoggedIn()): ?>
                    <div class="navbar-nav">
                        <span class="navbar-text me-3">
                            <i class="fas fa-user"></i> Xin chào, <?php echo htmlspecialchars($currentUser['name']); ?>
                        </span>
                        <a href="booking_history.php" class="btn btn-outline-light me-2">
                                <i class="fas fa-history"></i> Lịch sử đặt phòng
                            </a>
                        <a href="auth/logout.php" class="btn btn-outline-danger">
                                <i class="fas fa-sign-out-alt"></i> Đăng xuất
                            </a>
                    </div>
                <?php else: ?>
                    <div class="navbar-nav">
                        <a class="nav-link" href="auth/login.php">
                            <i class="fas fa-sign-in-alt"></i> Đăng nhập
                        </a>
                        <a class="nav-link" href="auth/register.php">
                            <i class="fas fa-user-plus"></i> Đăng ký
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="hero-section">
        <div class="container">
            <h1 class="display-4 mb-4">
                <i class="fas fa-hotel"></i> Hotel Management System
            </h1>
            <p class="lead mb-5">Hệ thống quản lý khách sạn hiện đại và dễ sử dụng</p>
            
            <?php if (isLoggedIn()): ?>
                <div class="user-info">
                    <h4><i class="fas fa-user-circle"></i> Thông tin tài khoản</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Tên:</strong> <?php echo htmlspecialchars($currentUser['name']); ?></p>
                            <p><strong>Tài khoản:</strong> <?php echo htmlspecialchars($currentUser['account']); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Vai trò:</strong> <?php echo htmlspecialchars($currentUser['role']); ?></p>
                            <p><strong>ID:</strong> <?php echo $currentUser['id']; ?></p>
                        </div>
                    </div>
                    <?php if (isAdmin()): ?>
                        <div class="alert alert-info mt-3">
                            <i class="fas fa-crown"></i> Bạn đang đăng nhập với quyền Administrator
                        </div>
                        <div class="admin-buttons text-center my-4">
                            <a href="admin/rooms_manage.php" class="btn btn-danger btn-custom mb-2">
                                <i class="fas fa-tools"></i> Quản trị phòng
                            </a>
                            <a href="admin/roomtypes_manage.php" class="btn btn-primary btn-custom mb-2">
                                <i class="fas fa-list"></i> Quản lý loại phòng
                            </a>
                            <a href="admin/roomimages_manage.php" class="btn btn-secondary btn-custom mb-2">
                                <i class="fas fa-image"></i> Quản lý ảnh phòng
                            </a>
                            <a href="admin/bookings_manage.php" class="btn btn-warning btn-custom mb-2">
                                <i class="fas fa-calendar-alt"></i> Quản lý booking
                            </a>
                            <a href="admin/users_manage.php" class="btn btn-dark btn-custom mb-2">
                                <i class="fas fa-users"></i> Quản lý user
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <?php if (!isAdmin()): ?>
                <!-- Form tìm kiếm/lọc phòng -->
                <?php
                require_once 'config/database.php';
                $db = getDB();
                $roomTypes = $db->fetchAll("SELECT * FROM RoomType");
                $where = [];
                $params = [];
                $search = trim($_GET['search'] ?? '');
                $type = $_GET['type'] ?? '';
                $status = $_GET['status'] ?? '';
                $minPrice = $_GET['minPrice'] ?? '';
                $maxPrice = $_GET['maxPrice'] ?? '';
                if ($search) {
                    $where[] = '(RoomNumber LIKE ? OR Status LIKE ? OR Price LIKE ?)';
                    $params[] = "%$search%";
                    $params[] = "%$search%";
                    $params[] = "%$search%";
                }
                if ($type) {
                    $where[] = 'r.RoomTypeID = ?';
                    $params[] = $type;
                }
                if ($status) {
                    $where[] = 'Status = ?';
                    $params[] = $status;
                }
                if ($minPrice !== '') {
                    $where[] = 'Price >= ?';
                    $params[] = $minPrice;
                }
                if ($maxPrice !== '') {
                    $where[] = 'Price <= ?';
                    $params[] = $maxPrice;
                }
                $whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';
                // Lấy danh sách phòng kèm trạng thái booking mới nhất
                $rooms = $db->fetchAll("SELECT r.*, t.TypeName, i.RoomImageName,
                    (
                        SELECT b.BookingStatus FROM Booking b
                        WHERE b.RoomID = r.RoomID AND b.Checkout > CURDATE()
                        ORDER BY b.Checkin DESC LIMIT 1
                    ) AS LatestBookingStatus
                FROM Room r
                LEFT JOIN RoomType t ON r.RoomTypeID = t.RoomTypeID
                LEFT JOIN RoomImage i ON r.RoomImageID = i.RoomImageID
                $whereSql ORDER BY r.RoomID ASC", $params);
                ?>
                <div class="container my-4">
                    <form class="row g-2 mb-4" method="get">
                        <div class="col-md-3">
                            <input type="text" name="search" class="form-control" placeholder="Tìm theo số phòng, trạng thái..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="col-md-2">
                            <select name="type" class="form-select">
                                <option value="">-- Loại phòng --</option>
                                <?php foreach ($roomTypes as $rt): ?>
                                    <option value="<?php echo $rt['RoomTypeID']; ?>" <?php if ($type == $rt['RoomTypeID']) echo 'selected'; ?>><?php echo htmlspecialchars($rt['TypeName']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="status" class="form-select">
                                <option value="">-- Trạng thái --</option>
                                <option value="Available" <?php if ($status == 'Available') echo 'selected'; ?>>Available</option>
                                <option value="Unavailable" <?php if ($status == 'Unavailable') echo 'selected'; ?>>Unavailable</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="number" name="minPrice" class="form-control" placeholder="Giá từ" value="<?php echo htmlspecialchars($minPrice); ?>">
                        </div>
                        <div class="col-md-2">
                            <input type="number" name="maxPrice" class="form-control" placeholder="Giá đến" value="<?php echo htmlspecialchars($maxPrice); ?>">
                        </div>
                        <div class="col-md-1">
                            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                    <div class="row">
                        <?php if ($rooms): foreach ($rooms as $room): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <img src="img/<?php echo htmlspecialchars($room['RoomImageName']); ?>" class="card-img-top" style="height:200px;object-fit:cover;">
                                <div class="card-body">
                                    <h5 class="card-title text-primary">Phòng số: <?php echo htmlspecialchars($room['RoomNumber']); ?></h5>
                                    <p class="card-text mb-1"><span class="text-dark fw-bold">Loại:</span> <span class="text-info"><?php echo htmlspecialchars($room['TypeName']); ?></span></p>
                                    <p class="card-text mb-1"><span class="text-dark fw-bold">Giá:</span> <span class="text-success fw-bold"><?php echo number_format($room['Price']); ?> VND/đêm</span></p>
                                    <p class="card-text mb-1"><span class="text-dark fw-bold">Trạng thái:</span> 
                                        <?php
                                        $badge = 'bg-success';
                                        $statusText = 'Trống';
                                        if ($room['LatestBookingStatus'] === 'Đã đặt' || $room['LatestBookingStatus'] === 'Confirmed') {
                                            $badge = 'bg-warning';
                                            $statusText = 'Đang được đặt';
                                        } elseif ($room['LatestBookingStatus'] === 'Pending') {
                                            $badge = 'bg-info';
                                            $statusText = 'Chờ xác nhận';
                                        } elseif ($room['LatestBookingStatus'] === 'Cancelled') {
                                            $badge = 'bg-secondary';
                                            $statusText = 'Đã hủy';
                                        } elseif ($room['Status'] == 'Unavailable') {
                                            $badge = 'bg-danger';
                                            $statusText = 'Bảo trì';
                                        }
                                        ?>
                                        <span class="badge <?php echo $badge; ?>"><?php echo $statusText; ?></span>
                                    </p>
                                    <p class="card-text mb-1"><span class="text-dark fw-bold">Đánh giá:</span> <span class="text-warning">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star<?php echo $i <= $room['Rate'] ? '' : '-o'; ?>"></i>
                                        <?php endfor; ?>
                                        <span class="text-dark">(<?php echo htmlspecialchars($room['Rate']); ?>/5)</span>
                                    </span></p>
                                    <hr>
                                    <p class="card-text mb-2"><span class="text-dark fw-bold">Mô tả:</span> <span class="text-secondary">Phòng <?php echo htmlspecialchars($room['RoomNumber']); ?> thuộc loại <?php echo htmlspecialchars($room['TypeName']); ?> với đầy đủ tiện nghi hiện đại. Thiết kế rộng rãi, sạch sẽ, phù hợp cho khách du lịch và công tác. Giá đã bao gồm các dịch vụ cơ bản.</span></p>
                                    <div class="mb-2">
                                        <span class="text-dark fw-bold">Tiện nghi:</span>
                                        <ul class="list-inline mb-0">
                                            <li class="list-inline-item"><i class="fas fa-wifi text-primary"></i> <span class="text-primary">WiFi</span></li>
                                            <li class="list-inline-item"><i class="fas fa-snowflake text-info"></i> <span class="text-info">Điều hòa</span></li>
                                            <li class="list-inline-item"><i class="fas fa-tv text-warning"></i> <span class="text-warning">TV</span></li>
                                            <li class="list-inline-item"><i class="fas fa-shower text-secondary"></i> <span class="text-secondary">Phòng tắm</span></li>
                                        </ul>
                                    </div>
                                    <div class="mt-2">
                                        <?php if ($room['Status'] == 'Available' && !$room['LatestBookingStatus']): ?>
                                            <a href="booking.php?room_id=<?php echo $room['RoomID']; ?>" class="btn btn-success btn-sm mb-1"><i class="fas fa-calendar-check"></i> Đặt phòng</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; else: ?>
                            <div class="col-12"><div class="alert alert-warning">Không tìm thấy phòng phù hợp!</div></div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Section Chi tiết phòng nổi bật -->
                <div class="container my-5">
                    <h3 class="text-center text-white mb-4"><i class="fas fa-star"></i> Phòng nổi bật</h3>
                    <?php
                    // Lấy 4 phòng có rating cao nhất
                    $featuredRooms = $db->fetchAll("SELECT r.*, t.TypeName, i.RoomImageName FROM Room r
                        LEFT JOIN RoomType t ON r.RoomTypeID = t.RoomTypeID
                        LEFT JOIN RoomImage i ON r.RoomImageID = i.RoomImageID
                        ORDER BY r.Rate DESC LIMIT 4");
                    ?>
                    <div class="row">
                        <?php foreach ($featuredRooms as $room): ?>
                        <div class="col-md-6 mb-4">
                            <div class="card bg-white">
                                <div class="row g-0">
                                    <div class="col-md-4">
                                        <?php if ($room['RoomImageName'] && file_exists('img/' . $room['RoomImageName'])): ?>
                                            <img src="img/<?php echo htmlspecialchars($room['RoomImageName']); ?>" class="img-fluid rounded-start h-100" style="object-fit:cover;height:200px;">
                                        <?php else: ?>
                                            <img src="img/default-room.jpg" class="img-fluid rounded-start h-100" style="object-fit:cover;height:200px;" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZjBmMGYwIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCwgc2Fucy1zZXJpZiIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPk5vIEltYWdlPC90ZXh0Pjwvc3ZnPg=='">
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="card-body">
                                            <h5 class="card-title">Phòng số <?php echo htmlspecialchars($room['RoomNumber']); ?></h5>
                                            <p class="card-text">
                                                <small class="text-muted">Loại: <?php echo htmlspecialchars($room['TypeName']); ?></small><br>
                                                <strong class="text-success"><?php echo number_format($room['Price']); ?> VND/đêm</strong><br>
                                                <span class="text-warning">
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <i class="fas fa-star<?php echo $i <= $room['Rate'] ? '' : '-o'; ?>"></i>
                                                    <?php endfor; ?>
                                                    (<?php echo htmlspecialchars($room['Rate']); ?>/5)
                                                </span><br>
                                                <span class="badge <?php echo $room['Status'] == 'Available' ? 'bg-success' : 'bg-danger'; ?>">
                                                    <?php echo htmlspecialchars($room['Status']); ?>
                                                </span>
                                            </p>
                                            <div class="mt-2">
                                                <button type="button" class="btn btn-outline-info btn-sm" data-bs-toggle="modal" data-bs-target="#featuredRoomModal<?php echo $room['RoomID']; ?>">
                                                    <i class="fas fa-info-circle"></i> Xem chi tiết
                                                </button>
                                                <?php if ($room['Status'] == 'Available'): ?>
                                                    <a href="booking.php?room_id=<?php echo $room['RoomID']; ?>" class="btn btn-success btn-sm">
                                                        <i class="fas fa-calendar-check"></i> Đặt ngay
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Modal Featured Room Detail -->
                        <div class="modal fade" id="featuredRoomModal<?php echo $room['RoomID']; ?>" tabindex="-1" aria-labelledby="featuredRoomLabel<?php echo $room['RoomID']; ?>" aria-hidden="true">
                          <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                              <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="featuredRoomLabel<?php echo $room['RoomID']; ?>">
                                    <i class="fas fa-star"></i> Phòng nổi bật - <?php echo htmlspecialchars($room['RoomNumber']); ?>
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                <div class="row">
                                  <div class="col-md-6">
                                    <?php if ($room['RoomImageName'] && file_exists('img/' . $room['RoomImageName'])): ?>
                                        <img src="img/<?php echo htmlspecialchars($room['RoomImageName']); ?>" class="img-fluid rounded mb-3" style="max-height:300px;object-fit:cover;">
                                    <?php else: ?>
                                        <img src="img/default-room.jpg" class="img-fluid rounded mb-3" style="max-height:300px;object-fit:cover;" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZjBmMGYwIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCwgc2Fucy1zZXJpZiIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPk5vIEltYWdlPC90ZXh0Pjwvc3ZnPg=='">
                                    <?php endif; ?>
                                    <div class="text-center">
                                        <span class="text-warning h4">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-star<?php echo $i <= $room['Rate'] ? '' : '-o'; ?>"></i>
                                            <?php endfor; ?>
                                        </span>
                                        <p class="text-muted">Đánh giá: <?php echo htmlspecialchars($room['Rate']); ?>/5</p>
                                    </div>
                                  </div>
                                  <div class="col-md-6">
                                    <h4 class="text-primary">Phòng số <?php echo htmlspecialchars($room['RoomNumber']); ?></h4>
                                    <p><b>Loại phòng:</b> <?php echo htmlspecialchars($room['TypeName']); ?></p>
                                    <p><b>Giá:</b> <span class="text-success h5"><?php echo number_format($room['Price']); ?> VND/đêm</span></p>
                                    <p><b>Trạng thái:</b> 
                                        <span class="badge <?php echo $room['Status'] == 'Available' ? 'bg-success' : 'bg-danger'; ?>">
                                            <?php echo htmlspecialchars($room['Status']); ?>
                                        </span>
                                    </p>
                                    <hr>
                                    <h6><i class="fas fa-list"></i> Mô tả chi tiết:</h6>
                                    <p>Phòng <?php echo htmlspecialchars($room['RoomNumber']); ?> thuộc loại <?php echo htmlspecialchars($room['TypeName']); ?> với đầy đủ tiện nghi hiện đại. Phòng được thiết kế rộng rãi, sạch sẽ với không gian thoáng đãng, phù hợp cho cả khách du lịch và công tác. Giá đã bao gồm các dịch vụ cơ bản như wifi, điều hòa, TV, tủ lạnh mini.</p>
                                    <div class="mt-3">
                                        <h6><i class="fas fa-check-circle text-success"></i> Tiện nghi bao gồm:</h6>
                                        <ul class="list-unstyled">
                                            <li><i class="fas fa-wifi text-primary"></i> WiFi miễn phí</li>
                                            <li><i class="fas fa-snowflake text-info"></i> Điều hòa</li>
                                            <li><i class="fas fa-tv text-warning"></i> TV màn hình phẳng</li>
                                            <li><i class="fas fa-shower text-secondary"></i> Phòng tắm riêng</li>
                                        </ul>
                                    </div>
                                  </div>
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                                <?php if ($room['Status'] == 'Available'): ?>
                                  <a href="booking.php?room_id=<?php echo $room['RoomID']; ?>" class="btn btn-success">
                                      <i class="fas fa-calendar-check"></i> Đặt phòng ngay
                                  </a>
                                <?php endif; ?>
                              </div>
                            </div>
                          </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <div class="auth-buttons">
                    <a href="rooms.php" class="btn btn-light btn-custom">
                        <i class="fas fa-bed"></i> Xem phòng
                    </a>
                    <a href="auth/logout.php" class="btn btn-outline-light btn-custom">
                        <i class="fas fa-sign-out-alt"></i> Đăng xuất
                    </a>
                </div>
            <?php else: ?>
                <div class="auth-buttons">
                    <a href="auth/login.php" class="btn btn-light btn-custom">
                        <i class="fas fa-sign-in-alt"></i> Đăng nhập
                    </a>
                    <a href="auth/register.php" class="btn btn-outline-light btn-custom">
                        <i class="fas fa-user-plus"></i> Đăng ký
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="container my-5">
        <div class="row">
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <i class="fas fa-user-shield fa-3x text-primary mb-3"></i>
                    <h5>Bảo mật</h5>
                    <p>Hệ thống xác thực an toàn với mã hóa mật khẩu và session management.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <i class="fas fa-database fa-3x text-success mb-3"></i>
                    <h5>Database</h5>
                    <p>Quản lý dữ liệu với MySQL, PDO và prepared statements để bảo mật.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <i class="fas fa-users fa-3x text-info mb-3"></i>
                    <h5>Phân quyền</h5>
                    <p>Hệ thống phân quyền với Admin và User roles riêng biệt.</p>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-4">
        <div class="container">
            <p>&copy; 2024 Hotel Management System. Được phát triển với PHP và MySQL.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 