-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th8 10, 2025 lúc 06:04 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `hoteldb`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `booking`
--

CREATE TABLE `booking` (
  `BookingID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `RoomID` int(11) NOT NULL,
  `BookingDate` date NOT NULL,
  `Checkin` date NOT NULL,
  `Checkout` date NOT NULL,
  `BookingStatus` enum('Đã đặt','Confirmed','Completed','Cancelled','Pending','Chờ xác nhận') DEFAULT 'Đã đặt',
  `NumberOfGuests` int(11) DEFAULT 1,
  `TotalAmount` decimal(10,2) DEFAULT NULL,
  `Notes` text DEFAULT NULL,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `UpdatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `booking`
--

INSERT INTO `booking` (`BookingID`, `UserID`, `RoomID`, `BookingDate`, `Checkin`, `Checkout`, `BookingStatus`, `NumberOfGuests`, `TotalAmount`, `Notes`, `CreatedAt`, `UpdatedAt`) VALUES
(1, 2, 2, '2025-08-10', '2025-08-11', '2025-08-13', 'Cancelled', 1, NULL, NULL, '2025-08-10 12:46:30', '2025-08-10 12:49:56'),
(2, 2, 1, '2025-08-10', '2025-08-12', '2025-08-22', 'Cancelled', 1, NULL, NULL, '2025-08-10 12:47:36', '2025-08-10 12:49:57'),
(3, 3, 2, '2025-08-10', '2025-08-14', '2025-08-29', 'Đã đặt', 1, NULL, NULL, '2025-08-10 13:51:45', '2025-08-10 13:51:45');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bookingservice`
--

CREATE TABLE `bookingservice` (
  `BookingServiceID` int(11) NOT NULL,
  `BookingID` int(11) NOT NULL,
  `ServiceID` int(11) NOT NULL,
  `Quantity` int(11) DEFAULT 1,
  `Price` decimal(10,2) NOT NULL,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `role`
--

CREATE TABLE `role` (
  `RoleID` int(11) NOT NULL,
  `RoleName` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `role`
--

INSERT INTO `role` (`RoleID`, `RoleName`) VALUES
(1, 'Admin'),
(2, 'User');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `room`
--

CREATE TABLE `room` (
  `RoomID` int(11) NOT NULL,
  `RoomNumber` varchar(20) NOT NULL,
  `Price` decimal(10,2) NOT NULL,
  `RoomTypeID` int(11) NOT NULL,
  `RoomImageID` int(11) DEFAULT NULL,
  `Rate` decimal(2,1) DEFAULT 0.0,
  `Status` enum('Available','Occupied','Maintenance','Reserved') DEFAULT 'Available',
  `Description` text DEFAULT NULL,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `UpdatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `room`
--

INSERT INTO `room` (`RoomID`, `RoomNumber`, `Price`, `RoomTypeID`, `RoomImageID`, `Rate`, `Status`, `Description`, `CreatedAt`, `UpdatedAt`) VALUES
(1, '101', 500000.00, 1, 7, 4.5, 'Available', 'Phòng đơn với view thành phố', '2025-08-08 18:43:23', '2025-08-10 13:36:29'),
(2, '102', 500000.00, 1, 8, 4.3, 'Available', 'Phòng đơn yên tĩnh', '2025-08-08 18:43:23', '2025-08-10 13:36:48'),
(3, '201', 800000.00, 2, 9, 4.7, 'Available', 'Phòng đôi rộng rãi', '2025-08-08 18:43:23', '2025-08-10 13:37:02'),
(4, '202', 800000.00, 2, 10, 4.6, 'Available', 'Phòng đôi với ban công', '2025-08-08 18:43:23', '2025-08-10 13:37:12'),
(5, '301', 1500000.00, 3, 11, 4.9, 'Available', 'Suite cao cấp với view đẹp', '2025-08-08 18:43:23', '2025-08-10 13:37:27'),
(6, '401', 2000000.00, 4, 12, 5.0, 'Available', 'Phòng VIP với dịch vụ đặc biệt', '2025-08-08 18:43:23', '2025-08-10 13:37:38');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `roomimage`
--

CREATE TABLE `roomimage` (
  `RoomImageID` int(11) NOT NULL,
  `RoomImageName` varchar(255) NOT NULL,
  `ImagePath` varchar(500) DEFAULT NULL,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `roomimage`
--

INSERT INTO `roomimage` (`RoomImageID`, `RoomImageName`, `ImagePath`, `CreatedAt`) VALUES
(7, 'Screenshot 2025-08-05 121134.png', NULL, '2025-08-10 13:36:29'),
(8, 'Screenshot 2025-08-05 121209.png', NULL, '2025-08-10 13:36:48'),
(9, 'Screenshot 2025-08-05 121214.png', NULL, '2025-08-10 13:37:02'),
(10, 'Screenshot 2025-08-05 121219.png', NULL, '2025-08-10 13:37:12'),
(11, 'Screenshot 2025-08-05 121229.png', NULL, '2025-08-10 13:37:27'),
(12, 'Screenshot 2025-08-05 121326.png', NULL, '2025-08-10 13:37:38');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `roomtype`
--

CREATE TABLE `roomtype` (
  `RoomTypeID` int(11) NOT NULL,
  `TypeName` varchar(100) NOT NULL,
  `Description` text DEFAULT NULL,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `roomtype`
--

INSERT INTO `roomtype` (`RoomTypeID`, `TypeName`, `Description`, `CreatedAt`) VALUES
(1, 'Phòng Đơn', 'Phòng dành cho 1-2 người, tiện nghi cơ bản', '2025-08-08 18:43:23'),
(2, 'Phòng Đôi', 'Phòng dành cho 2-3 người, tiện nghi đầy đủ', '2025-08-08 18:43:23'),
(3, 'Phòng Suite', 'Phòng cao cấp, không gian rộng rãi, tiện nghi sang trọng', '2025-08-08 18:43:23'),
(4, 'Phòng VIP', 'Phòng đặc biệt, dịch vụ cao cấp nhất', '2025-08-08 18:43:23');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `service`
--

CREATE TABLE `service` (
  `ServiceID` int(11) NOT NULL,
  `ServiceName` varchar(100) NOT NULL,
  `ServiceRate` decimal(2,1) DEFAULT 0.0,
  `Description` text DEFAULT NULL,
  `Price` decimal(10,2) NOT NULL,
  `Status` enum('Active','Inactive') DEFAULT 'Active',
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `UpdatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `service`
--

INSERT INTO `service` (`ServiceID`, `ServiceName`, `ServiceRate`, `Description`, `Price`, `Status`, `CreatedAt`, `UpdatedAt`) VALUES
(1, 'Dịch vụ giặt ủi', 4.5, 'Dịch vụ giặt ủi chuyên nghiệp', 50000.00, 'Active', '2025-08-08 18:43:23', '2025-08-08 18:43:23'),
(2, 'Dịch vụ spa', 4.8, 'Dịch vụ spa thư giãn', 200000.00, 'Active', '2025-08-08 18:43:23', '2025-08-08 18:43:23'),
(3, 'Dịch vụ ăn uống', 4.6, 'Dịch vụ ăn uống tại phòng', 150000.00, 'Active', '2025-08-08 18:43:23', '2025-08-08 18:43:23'),
(4, 'Dịch vụ đưa đón', 4.4, 'Dịch vụ đưa đón sân bay', 300000.00, 'Active', '2025-08-08 18:43:23', '2025-08-08 18:43:23'),
(5, 'Dịch vụ massage', 4.7, 'Dịch vụ massage chuyên nghiệp', 250000.00, 'Active', '2025-08-08 18:43:23', '2025-08-08 18:43:23');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `user`
--

CREATE TABLE `user` (
  `UserID` int(11) NOT NULL,
  `FullName` varchar(100) NOT NULL,
  `NameAccount` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `PhoneNumber` varchar(20) NOT NULL,
  `Address` varchar(255) DEFAULT NULL,
  `Email` varchar(100) NOT NULL,
  `RoleID` int(11) NOT NULL,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `UpdatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `user`
--

INSERT INTO `user` (`UserID`, `FullName`, `NameAccount`, `Password`, `PhoneNumber`, `Address`, `Email`, `RoleID`, `CreatedAt`, `UpdatedAt`) VALUES
(2, 'phamhieu', 'phamhieu', '$2y$10$F4yIXRQ7oQGwfL5wCWcaLel1vMyFec5OsjvLqlRvidijIafxznz.i', '1', '1', '1@gmail.com', 2, '2025-08-09 00:47:00', '2025-08-09 00:47:00'),
(3, 'Nguyễn Văn A', 'admin', '$2y$10$r6YFyJuUNWq.OoTODh6tm.O.kiWxA2mDeBpIPT2sPJMFrj1Risn5m', '0987654321', 'Hà Nội, Việt Nam', 'admin@hotel.com', 1, '2025-08-10 13:00:29', '2025-08-10 13:34:21');

-- --------------------------------------------------------

--
-- Cấu trúc đóng vai cho view `v_booking_details`
-- (See below for the actual view)
--
CREATE TABLE `v_booking_details` (
`BookingID` int(11)
,`BookingDate` date
,`Checkin` date
,`Checkout` date
,`BookingStatus` enum('Đã đặt','Confirmed','Completed','Cancelled','Pending','Chờ xác nhận')
,`NumberOfGuests` int(11)
,`TotalAmount` decimal(10,2)
,`CustomerName` varchar(100)
,`CustomerEmail` varchar(100)
,`CustomerPhone` varchar(20)
,`RoomNumber` varchar(20)
,`RoomType` varchar(100)
,`RoomPrice` decimal(10,2)
);

-- --------------------------------------------------------

--
-- Cấu trúc đóng vai cho view `v_room_details`
-- (See below for the actual view)
--
CREATE TABLE `v_room_details` (
`RoomID` int(11)
,`RoomNumber` varchar(20)
,`Price` decimal(10,2)
,`Rate` decimal(2,1)
,`Status` enum('Available','Occupied','Maintenance','Reserved')
,`Description` text
,`TypeName` varchar(100)
,`RoomImageName` varchar(255)
,`RoomTypeID` int(11)
);

-- --------------------------------------------------------

--
-- Cấu trúc cho view `v_booking_details`
--
DROP TABLE IF EXISTS `v_booking_details`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_booking_details`  AS SELECT `b`.`BookingID` AS `BookingID`, `b`.`BookingDate` AS `BookingDate`, `b`.`Checkin` AS `Checkin`, `b`.`Checkout` AS `Checkout`, `b`.`BookingStatus` AS `BookingStatus`, `b`.`NumberOfGuests` AS `NumberOfGuests`, `b`.`TotalAmount` AS `TotalAmount`, `u`.`FullName` AS `CustomerName`, `u`.`Email` AS `CustomerEmail`, `u`.`PhoneNumber` AS `CustomerPhone`, `r`.`RoomNumber` AS `RoomNumber`, `rt`.`TypeName` AS `RoomType`, `r`.`Price` AS `RoomPrice` FROM (((`booking` `b` left join `user` `u` on(`b`.`UserID` = `u`.`UserID`)) left join `room` `r` on(`b`.`RoomID` = `r`.`RoomID`)) left join `roomtype` `rt` on(`r`.`RoomTypeID` = `rt`.`RoomTypeID`)) ;

-- --------------------------------------------------------

--
-- Cấu trúc cho view `v_room_details`
--
DROP TABLE IF EXISTS `v_room_details`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_room_details`  AS SELECT `r`.`RoomID` AS `RoomID`, `r`.`RoomNumber` AS `RoomNumber`, `r`.`Price` AS `Price`, `r`.`Rate` AS `Rate`, `r`.`Status` AS `Status`, `r`.`Description` AS `Description`, `rt`.`TypeName` AS `TypeName`, `ri`.`RoomImageName` AS `RoomImageName`, `rt`.`RoomTypeID` AS `RoomTypeID` FROM ((`room` `r` left join `roomtype` `rt` on(`r`.`RoomTypeID` = `rt`.`RoomTypeID`)) left join `roomimage` `ri` on(`r`.`RoomImageID` = `ri`.`RoomImageID`)) ;

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`BookingID`),
  ADD KEY `idx_booking_user` (`UserID`),
  ADD KEY `idx_booking_room` (`RoomID`),
  ADD KEY `idx_booking_date` (`BookingDate`),
  ADD KEY `idx_booking_status` (`BookingStatus`),
  ADD KEY `idx_booking_checkin` (`Checkin`),
  ADD KEY `idx_booking_checkout` (`Checkout`);

--
-- Chỉ mục cho bảng `bookingservice`
--
ALTER TABLE `bookingservice`
  ADD PRIMARY KEY (`BookingServiceID`),
  ADD KEY `BookingID` (`BookingID`),
  ADD KEY `ServiceID` (`ServiceID`);

--
-- Chỉ mục cho bảng `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`RoleID`);

--
-- Chỉ mục cho bảng `room`
--
ALTER TABLE `room`
  ADD PRIMARY KEY (`RoomID`),
  ADD UNIQUE KEY `RoomNumber` (`RoomNumber`),
  ADD KEY `RoomImageID` (`RoomImageID`),
  ADD KEY `idx_room_number` (`RoomNumber`),
  ADD KEY `idx_room_type` (`RoomTypeID`),
  ADD KEY `idx_room_status` (`Status`),
  ADD KEY `idx_room_price` (`Price`);

--
-- Chỉ mục cho bảng `roomimage`
--
ALTER TABLE `roomimage`
  ADD PRIMARY KEY (`RoomImageID`);

--
-- Chỉ mục cho bảng `roomtype`
--
ALTER TABLE `roomtype`
  ADD PRIMARY KEY (`RoomTypeID`);

--
-- Chỉ mục cho bảng `service`
--
ALTER TABLE `service`
  ADD PRIMARY KEY (`ServiceID`),
  ADD KEY `idx_service_status` (`Status`),
  ADD KEY `idx_service_price` (`Price`);

--
-- Chỉ mục cho bảng `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`UserID`),
  ADD UNIQUE KEY `NameAccount` (`NameAccount`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD KEY `idx_user_nameaccount` (`NameAccount`),
  ADD KEY `idx_user_email` (`Email`),
  ADD KEY `idx_user_role` (`RoleID`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `booking`
--
ALTER TABLE `booking`
  MODIFY `BookingID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `bookingservice`
--
ALTER TABLE `bookingservice`
  MODIFY `BookingServiceID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `role`
--
ALTER TABLE `role`
  MODIFY `RoleID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `room`
--
ALTER TABLE `room`
  MODIFY `RoomID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `roomimage`
--
ALTER TABLE `roomimage`
  MODIFY `RoomImageID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `roomtype`
--
ALTER TABLE `roomtype`
  MODIFY `RoomTypeID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `service`
--
ALTER TABLE `service`
  MODIFY `ServiceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `user`
--
ALTER TABLE `user`
  MODIFY `UserID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`) ON DELETE CASCADE,
  ADD CONSTRAINT `booking_ibfk_2` FOREIGN KEY (`RoomID`) REFERENCES `room` (`RoomID`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `bookingservice`
--
ALTER TABLE `bookingservice`
  ADD CONSTRAINT `bookingservice_ibfk_1` FOREIGN KEY (`BookingID`) REFERENCES `booking` (`BookingID`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookingservice_ibfk_2` FOREIGN KEY (`ServiceID`) REFERENCES `service` (`ServiceID`);

--
-- Các ràng buộc cho bảng `room`
--
ALTER TABLE `room`
  ADD CONSTRAINT `room_ibfk_1` FOREIGN KEY (`RoomTypeID`) REFERENCES `roomtype` (`RoomTypeID`),
  ADD CONSTRAINT `room_ibfk_2` FOREIGN KEY (`RoomImageID`) REFERENCES `roomimage` (`RoomImageID`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_ibfk_1` FOREIGN KEY (`RoleID`) REFERENCES `role` (`RoleID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
