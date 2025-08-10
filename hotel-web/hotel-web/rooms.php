<?php
require_once 'config/database.php';
require_once 'includes/auth_check.php';

// Lấy danh sách phòng và loại phòng, ảnh phòng
$db = getDB();
$rooms = $db->fetchAll("SELECT r.*, t.TypeName, i.RoomImageName FROM Room r
    LEFT JOIN RoomType t ON r.RoomTypeID = t.RoomTypeID
    LEFT JOIN RoomImage i ON r.RoomImageID = i.RoomImageID
    ORDER BY r.RoomID ASC");

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách phòng - Hotel Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            animation: gradientShift 15s ease infinite;
        }
        
        @keyframes gradientShift {
            0% { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
            25% { background: linear-gradient(135deg, #764ba2 0%, #667eea 100%); }
            50% { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
            75% { background: linear-gradient(135deg, #764ba2 0%, #667eea 100%); }
            100% { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        }
        
        .page-title {
            animation: slideInDown 1s ease-out;
        }
        
        @keyframes slideInDown {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .room-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin-bottom: 30px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            animation: fadeInUp 0.8s ease-out;
            animation-fill-mode: both;
        }
        
        .room-card:nth-child(1) { animation-delay: 0.1s; }
        .room-card:nth-child(2) { animation-delay: 0.2s; }
        .room-card:nth-child(3) { animation-delay: 0.3s; }
        .room-card:nth-child(4) { animation-delay: 0.4s; }
        .room-card:nth-child(5) { animation-delay: 0.5s; }
        .room-card:nth-child(6) { animation-delay: 0.6s; }
        
        @keyframes fadeInUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .room-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .room-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.5s;
            z-index: 1;
        }
        
        .room-card:hover::before {
            left: 100%;
        }
        
        .room-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: transform 0.4s ease;
            position: relative;
            z-index: 2;
        }
        
        .room-card:hover .room-img {
            transform: scale(1.05);
        }
        
        .room-info {
            padding: 20px;
            position: relative;
            z-index: 2;
        }
        
        .room-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #333;
            transition: color 0.3s ease;
        }
        
        .room-card:hover .room-title {
            color: #667eea;
        }
        
        .room-type {
            font-size: 1rem;
            color: #764ba2;
            transition: all 0.3s ease;
        }
        
        .room-card:hover .room-type {
            color: #667eea;
            transform: translateX(5px);
        }
        
        .room-price {
            color: #28a745;
            font-weight: bold;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }
        
        .room-card:hover .room-price {
            color: #20c997;
            transform: scale(1.05);
        }
        
        .room-rating {
            transition: all 0.3s ease;
        }
        
        .room-card:hover .room-rating {
            transform: scale(1.1);
        }
        
        .room-status {
            transition: all 0.3s ease;
        }
        
        .room-card:hover .room-status {
            transform: translateX(-5px);
        }
        
        .btn-room {
            border-radius: 20px;
            margin-right: 10px;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }
        
        .btn-room::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        
        .btn-room:hover::before {
            left: 100%;
        }
        
        .btn-room:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        
        .btn-primary {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
        }
        
        .btn-success {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
        }
        
        .navbar {
            animation: slideInDown 0.8s ease-out;
        }
        
        .status-badge {
            transition: all 0.3s ease;
        }
        
        .room-card:hover .status-badge {
            transform: scale(1.1);
        }
        
        /* Loading animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Pulse effect for price */
        .price-pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        /* Floating animation for cards */
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        /* Glow effect for cards */
        .room-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border-radius: 15px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: -1;
        }
        
        .room-card:hover::after {
            opacity: 0.1;
        }
        
        /* Shimmer effect for buttons */
        .btn-room::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.6), transparent);
            transition: left 0.6s;
        }
        
        .btn-room:hover::after {
            left: 100%;
        }
        
        /* Bounce effect for icons */
        .room-card:hover .fas {
            animation: bounce 0.6s ease-in-out;
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }
        
        /* Gradient text effect */
        .room-title {
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Neon glow for status badges */
        .status-badge.bg-success {
            box-shadow: 0 0 10px rgba(40, 167, 69, 0.5);
        }
        
        .status-badge.bg-danger {
            box-shadow: 0 0 10px rgba(220, 53, 69, 0.5);
        }
        
        /* Smooth scroll behavior */
        html {
            scroll-behavior: smooth;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(45deg, #764ba2, #667eea);
        }
        
        /* Enhanced animations */
        .room-card {
            animation: slideInFromBottom 0.8s ease-out;
        }
        
        @keyframes slideInFromBottom {
            0% {
                transform: translateY(100px) rotateX(20deg);
                opacity: 0;
            }
            100% {
                transform: translateY(0) rotateX(0deg);
                opacity: 1;
            }
        }
        
        /* 3D Card Effect */
        .room-card {
            transform-style: preserve-3d;
            perspective: 1000px;
        }
        
        .room-card:hover {
            transform: translateY(-15px) rotateX(5deg) rotateY(5deg);
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
        }
        
        /* Glowing border effect */
        .room-card::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #667eea, #764ba2, #667eea);
            border-radius: 17px;
            z-index: -1;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .room-card:hover::before {
            opacity: 1;
            animation: borderGlow 2s ease-in-out infinite;
        }
        
        @keyframes borderGlow {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }
        
        /* Enhanced button effects */
        .btn-room {
            position: relative;
            overflow: hidden;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            color: white;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            font-size: 0.9rem;
        }
        
        .btn-room::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.6s;
        }
        
        .btn-room:hover::before {
            left: 100%;
        }
        
        .btn-room:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.4);
        }
        
        /* Success button special effect */
        .btn-success {
            background: linear-gradient(45deg, #28a745, #20c997, #28a745);
            background-size: 200% 200%;
            animation: gradientShift 3s ease infinite;
        }
        
        .btn-success:hover {
            background: linear-gradient(45deg, #20c997, #28a745, #20c997);
            background-size: 200% 200%;
        }
        
        /* Enhanced price animation */
        .room-price {
            position: relative;
            display: inline-block;
        }
        
        .room-price::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(45deg, #28a745, #20c997);
            transition: width 0.3s ease;
        }
        
        .room-card:hover .room-price::after {
            width: 100%;
        }
        
        /* Floating icons */
        .room-card .fas {
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }
        
        /* Enhanced status badges */
        .status-badge {
            position: relative;
            overflow: hidden;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-badge::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        
        .status-badge:hover::before {
            left: 100%;
        }
        
        /* Special effect for available rooms */
        .status-badge.bg-success {
            animation: pulse 2s infinite;
        }
        
        /* Enhanced navbar */
        .navbar {
            backdrop-filter: blur(10px);
            background: rgba(33, 37, 41, 0.9) !important;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        
        /* Enhanced page title */
        .page-title {
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        
        .page-title i {
            animation: rotate 4s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        /* Loading overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .loading-overlay.show {
            opacity: 1;
            visibility: visible;
        }
        
        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 4px solid rgba(255,255,255,0.3);
            border-top: 4px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        /* Enhanced card content */
        .room-info {
            background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.7));
            backdrop-filter: blur(10px);
        }
        
        /* Special highlight for featured rooms */
        .room-card.featured {
            border: 2px solid #667eea;
            box-shadow: 0 0 20px rgba(102, 126, 234, 0.3);
        }
        
        .room-card.featured::before {
            content: '⭐ FEATURED';
            position: absolute;
            top: 10px;
            right: 10px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 10;
            animation: featuredGlow 2s ease-in-out infinite;
        }
        
        @keyframes featuredGlow {
            0%, 100% { box-shadow: 0 0 10px rgba(102, 126, 234, 0.5); }
            50% { box-shadow: 0 0 20px rgba(102, 126, 234, 0.8); }
        }
        
        /* Enhanced room type display */
        .room-type {
            position: relative;
            display: inline-block;
            padding: 5px 15px;
            background: linear-gradient(45deg, #764ba2, #667eea);
            color: white;
            border-radius: 20px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.8rem;
        }
        
        /* Enhanced rating display */
        .room-rating {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .room-rating .fas {
            color: #ffc107;
            text-shadow: 0 0 5px rgba(255, 193, 7, 0.5);
        }
        
        /* Special effect for room numbers */
        .room-title {
            position: relative;
            display: inline-block;
        }
        
        .room-title::before {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            transition: width 0.3s ease;
        }
        
        .room-card:hover .room-title::before {
            width: 100%;
        }
        
        /* Enhanced container */
        .container {
            position: relative;
            z-index: 1;
        }
        
        /* Background particles effect */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 80%, rgba(102, 126, 234, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(118, 75, 162, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(102, 126, 234, 0.05) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-hotel"></i> Hotel Management
            </a>
            <div class="navbar-nav ms-auto">
                <?php if (isLoggedIn()): ?>
                    <span class="navbar-text me-3">
                        <i class="fas fa-user"></i> Xin chào, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                    </span>
                    <a class="nav-link" href="auth/logout.php">
                        <i class="fas fa-sign-out-alt"></i> Đăng xuất
                    </a>
                <?php else: ?>
                    <a class="nav-link" href="auth/login.php">
                        <i class="fas fa-sign-in-alt"></i> Đăng nhập
                    </a>
                    <a class="nav-link" href="auth/register.php">
                        <i class="fas fa-user-plus"></i> Đăng ký
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <div class="container py-5">
        <h2 class="text-center text-white mb-5 page-title">
            <i class="fas fa-bed"></i> Danh sách phòng khách sạn
        </h2>
        <div class="row">
            <?php foreach ($rooms as $room): ?>
                <div class="col-md-4">
                    <div class="room-card mb-4">
                        <?php if ($room['RoomImageName'] && file_exists('img/' . $room['RoomImageName'])): ?>
                            <img src="img/<?php echo htmlspecialchars($room['RoomImageName']); ?>" class="room-img" alt="Phòng <?php echo htmlspecialchars($room['RoomNumber']); ?>">
                        <?php else: ?>
                            <img src="img/default-room.jpg" class="room-img" alt="Phòng <?php echo htmlspecialchars($room['RoomNumber']); ?>" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZjBmMGYwIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCwgc2Fucy1zZXJpZiIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPk5vIEltYWdlPC90ZXh0Pjwvc3ZnPg=='">
                        <?php endif; ?>
                        <div class="room-info">
                            <div class="room-title">Phòng số: <?php echo htmlspecialchars($room['RoomNumber']); ?></div>
                            <div class="room-type">Loại: <?php echo htmlspecialchars($room['TypeName']); ?></div>
                            <div class="room-price price-pulse">Giá: <?php echo number_format($room['Price']); ?> VND/đêm</div>
                            <div class="room-rating">
                                <i class="fas fa-star text-warning"></i> Đánh giá: <?php echo htmlspecialchars($room['Rate']); ?>/5
                            </div>
                            <div class="room-status">
                                <span class="status-badge badge <?php echo $room['Status'] == 'Available' ? 'bg-success' : 'bg-danger'; ?>">
                                    <i class="fas fa-circle me-1"></i><?php echo htmlspecialchars($room['Status']); ?>
                                </span>
                            </div>
                            <div class="mt-3">
                                <a href="room_detail.php?id=<?php echo $room['RoomID']; ?>" class="btn btn-primary btn-room">
                                    <i class="fas fa-info-circle"></i> Chi tiết
                                </a>
                                <?php if ($room['Status'] == 'Available' || in_array($room['RoomNumber'], ['101', '102'])): ?>
                                    <a href="booking.php?room_id=<?php echo $room['RoomID']; ?>" class="btn btn-success btn-room">
                                        <i class="fas fa-calendar-check"></i> Đặt phòng
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner"></div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Thêm hiệu ứng khi trang load
        document.addEventListener('DOMContentLoaded', function() {
            // Thêm class floating cho các card
            const cards = document.querySelectorAll('.room-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = (index * 0.1) + 's';
                
                // Thêm hiệu ứng click
                card.addEventListener('click', function(e) {
                    if (!e.target.closest('.btn-room')) {
                        this.style.transform = 'scale(0.95)';
                        setTimeout(() => {
                            this.style.transform = '';
                        }, 150);
                    }
                });
            });
            
            // Thêm hiệu ứng cho các button
            const buttons = document.querySelectorAll('.btn-room');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px) scale(1.05)';
                });
                
                button.addEventListener('mouseleave', function() {
                    this.style.transform = '';
                });
            });
            
            // Thêm hiệu ứng cho giá
            const prices = document.querySelectorAll('.room-price');
            prices.forEach(price => {
                price.addEventListener('mouseenter', function() {
                    this.style.animation = 'pulse 0.5s ease-in-out';
                });
                
                price.addEventListener('animationend', function() {
                    this.style.animation = '';
                });
            });
            
            // Thêm hiệu ứng cho status badge
            const badges = document.querySelectorAll('.status-badge');
            badges.forEach(badge => {
                badge.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.2) rotate(5deg)';
                });
                
                badge.addEventListener('mouseleave', function() {
                    this.style.transform = '';
                });
            });
            
            // Thêm hiệu ứng scroll reveal
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);
            
            cards.forEach(card => {
                observer.observe(card);
            });
            
            // Thêm hiệu ứng cho navbar
            const navbar = document.querySelector('.navbar');
            window.addEventListener('scroll', function() {
                if (window.scrollY > 50) {
                    navbar.style.background = 'rgba(33, 37, 41, 0.95)';
                    navbar.style.backdropFilter = 'blur(10px)';
                } else {
                    navbar.style.background = '';
                    navbar.style.backdropFilter = '';
                }
            });
        });
        
        // Enhanced loading function
        function showLoading() {
            const overlay = document.getElementById('loadingOverlay');
            overlay.classList.add('show');
            
            setTimeout(() => {
                overlay.classList.remove('show');
            }, 1500);
        }
        
        // Add featured class to first two rooms
        const firstTwoCards = document.querySelectorAll('.room-card');
        if (firstTwoCards.length >= 2) {
            firstTwoCards[0].classList.add('featured');
            firstTwoCards[1].classList.add('featured');
        }
        
        // Enhanced click effects
        document.addEventListener('click', function(e) {
            if (e.target.closest('.btn-room')) {
                showLoading();
                
                // Add ripple effect
                const button = e.target.closest('.btn-room');
                const ripple = document.createElement('span');
                ripple.style.position = 'absolute';
                ripple.style.borderRadius = '50%';
                ripple.style.background = 'rgba(255,255,255,0.6)';
                ripple.style.transform = 'scale(0)';
                ripple.style.animation = 'ripple 0.6s linear';
                ripple.style.left = (e.clientX - button.offsetLeft) + 'px';
                ripple.style.top = (e.clientY - button.offsetTop) + 'px';
                ripple.style.width = ripple.style.height = '20px';
                
                button.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            }
        });
        
        // Add ripple animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
        
        // Enhanced card interactions
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-15px) rotateX(5deg) rotateY(5deg)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = '';
            });
            
            // Add tilt effect on mouse move
            card.addEventListener('mousemove', function(e) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = (y - centerY) / 10;
                const rotateY = (centerX - x) / 10;
                
                this.style.transform = `translateY(-15px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
            });
        });
        
        // Add confetti effect for booking button
        function createConfetti() {
            const colors = ['#667eea', '#764ba2', '#28a745', '#20c997', '#ffc107'];
            
            for (let i = 0; i < 50; i++) {
                const confetti = document.createElement('div');
                confetti.style.position = 'fixed';
                confetti.style.width = '10px';
                confetti.style.height = '10px';
                confetti.style.background = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.left = Math.random() * window.innerWidth + 'px';
                confetti.style.top = '-10px';
                confetti.style.borderRadius = '50%';
                confetti.style.pointerEvents = 'none';
                confetti.style.zIndex = '9998';
                confetti.style.animation = `confettiFall ${Math.random() * 3 + 2}s linear forwards`;
                
                document.body.appendChild(confetti);
                
                setTimeout(() => {
                    confetti.remove();
                }, 5000);
            }
        }
        
        // Add confetti animation
        const confettiStyle = document.createElement('style');
        confettiStyle.textContent = `
            @keyframes confettiFall {
                to {
                    transform: translateY(${window.innerHeight}px) rotate(360deg);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(confettiStyle);
        
        // Trigger confetti on booking button hover
        const bookingButtons = document.querySelectorAll('.btn-success');
        bookingButtons.forEach(button => {
            button.addEventListener('mouseenter', function() {
                createConfetti();
            });
        });
    </script>
</body>
</html>