-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 02, 2026 lúc 02:26 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `petcare`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `pet_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `booking_date` date NOT NULL,
  `booking_time` time NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `status` enum('pending','confirmed','done','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `pet_id`, `service_id`, `booking_date`, `booking_time`, `note`, `status`, `created_at`) VALUES
(1, 4, 4, 1, '2026-12-07', '08:00:00', NULL, 'confirmed', '2026-12-02 12:28:53'),
(2, 4, 4, 2, '2026-12-08', '13:30:00', NULL, 'pending', '2026-12-02 12:28:53'),
(3, 4, 4, 5, '2026-12-10', '08:00:00', NULL, 'pending', '2026-12-02 12:28:53'),
(4, 3, 3, 1, '2026-12-03', '13:30:00', '', 'pending', '2026-12-02 12:32:54'),
(5, 3, 3, 1, '2026-12-09', '08:00:00', '', 'cancelled', '2026-12-02 13:21:53'),
(6, 3, 5, 2, '2026-12-04', '08:00:00', '', 'pending', '2026-12-02 13:22:13');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content` varchar(500) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `comments`
--

INSERT INTO `comments` (`id`, `post_id`, `user_id`, `content`, `created_at`) VALUES
(1, 1, 3, 'liên hệ', '2026-12-02 12:21:09'),
(2, 2, 3, '123', '2026-12-02 13:22:34');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `health_records`
--

CREATE TABLE `health_records` (
  `id` int(11) NOT NULL,
  `pet_id` int(11) NOT NULL,
  `record_date` date NOT NULL,
  `title` varchar(120) NOT NULL,
  `note` text DEFAULT NULL,
  `weight` decimal(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `health_records`
--

INSERT INTO `health_records` (`id`, `pet_id`, `record_date`, `title`, `note`, `weight`) VALUES
(1, 1, '2026-11-01', 'Khám tổng quát', 'Sức khỏe tốt, ăn uống bình thường.', 24.50),
(2, 2, '2026-11-15', 'Tẩy giun', 'Tẩy giun định kỳ.', 4.20),
(3, 3, '2026-06-01', 'Tẩy giun, sán', 'Ổn định', 4.20);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` varchar(255) NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES
(1, 3, 'Bài \"Chú chó golden đang đi lạc ở khu tòa nhà A tại địa chỉ 654 Nguyễn Văn C\" đã được duyệt.', 1, '2026-12-02 13:07:45'),
(2, 3, 'Bài \"fgdhgfhg\" đã được duyệt.', 0, '2026-12-02 13:24:08');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `pets`
--

CREATE TABLE `pets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(80) NOT NULL,
  `species` varchar(30) NOT NULL,
  `breed` varchar(80) DEFAULT NULL,
  `birthday` date DEFAULT NULL,
  `weight` decimal(5,2) DEFAULT NULL,
  `gender` enum('male','female') DEFAULT 'male',
  `avatar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `pets`
--

INSERT INTO `pets` (`id`, `user_id`, `name`, `species`, `breed`, `birthday`, `weight`, `gender`, `avatar`, `created_at`) VALUES
(1, 2, 'Luna', 'Chó', 'Golden Retriever', '2023-03-10', 24.50, 'female', NULL, '2026-12-02 12:07:25'),
(2, 2, 'Daisy', 'Mèo', 'British Shorthair', '2022-08-20', 4.20, 'female', NULL, '2026-12-02 12:07:25'),
(3, 3, 'múp', 'Mèo', 'mèo mướp', '2025-01-01', 4.20, 'male', 'img_6b10101470f77.jpg', '2026-12-02 12:12:46'),
(4, 4, 'Mochi', 'Chó', 'Poodle', '2024-01-15', 5.50, 'male', NULL, '2026-12-02 12:28:53'),
(5, 3, 'Heo', 'Chó', 'golden', '2024-05-04', 7.00, 'male', 'img_6b101b5a090bf.jpg', '2026-12-02 13:21:30');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `rescue_posts`
--

CREATE TABLE `rescue_posts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` enum('rescue','lost','found') NOT NULL DEFAULT 'rescue',
  `title` varchar(150) NOT NULL,
  `content` text NOT NULL,
  `location` varchar(150) DEFAULT NULL,
  `contact` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','hidden') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `rescue_posts`
--

INSERT INTO `rescue_posts` (`id`, `user_id`, `type`, `title`, `content`, `location`, `contact`, `image`, `status`, `created_at`) VALUES
(1, 2, 'rescue', 'Mèo con bị bỏ rơi cần nhà mới', 'Mèo khoảng 2 tháng tuổi, đã được cho ăn và tẩy giun.', 'Huế', '0900000002', NULL, 'approved', '2026-12-02 12:07:25'),
(2, 3, 'lost', 'Chú chó golden đang đi lạc ở khu tòa nhà A tại địa chỉ 654 Nguyễn Văn C', '1 chú chó golden màu vàng đang đi lạc tại khu tòa nhà A khoảng 5 tuổi có vòng cổ tên là Vàng. Ai là chủ bé xin liên hệ đến số điệnt thoại 0123456789.', 'tòa nhà A tại địa chỉ 654 Nguyễn Văn C', '0123456789', 'img_6b101716c382e.jpg', 'approved', '2026-12-02 13:03:18'),
(3, 3, 'lost', 'fgdhgfhg', 'ègsthyrjtj', 'egrthyrj', '0123456789', 'img_6b101bb7a649d.jpg', 'approved', '2026-12-02 13:23:03');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` int(11) NOT NULL DEFAULT 0,
  `duration` int(11) NOT NULL DEFAULT 60,
  `icon` varchar(10) DEFAULT '?',
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `services`
--

INSERT INTO `services` (`id`, `name`, `description`, `price`, `duration`, `icon`, `is_active`) VALUES
(1, 'Tắm và vệ sinh', 'Tắm sạch, sấy khô, vệ sinh toàn thân cho thú cưng.', 150000, 60, '🛁', 1),
(2, 'Cắt tỉa lông', 'Cắt tỉa tạo kiểu theo giống và yêu cầu.', 200000, 90, '✂️', 1),
(3, 'Chăm sóc móng', 'Cắt và mài móng an toàn.', 60000, 20, '💅', 1),
(4, 'Vệ sinh tai', 'Làm sạch tai, phòng viêm nhiễm.', 50000, 20, '👂', 1),
(5, 'Chăm sóc toàn diện', 'Gói tắm + cắt tỉa + móng + tai.', 350000, 150, '💖', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('ADMIN','USER') NOT NULL DEFAULT 'USER',
  `is_locked` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `phone`, `password`, `role`, `is_locked`, `created_at`) VALUES
(1, 'Quản trị viên', 'admin@petcare.vn', '0900000001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ADMIN', 0, '2026-12-02 12:07:25'),
(2, 'Nguyễn Văn An', 'user@petcare.vn', '0900000002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'USER', 0, '2026-12-02 12:07:25'),
(3, 'Huỳnh Phan Bảo Uyên', 'huynhphanbaouyen2409@gmail.com', '0396946107', '$2y$10$dHuMAxp2tKf1blEA6TYdO.VSHnH.82l57qKoVaRplJcSt0cIXu.iu', 'USER', 0, '2026-12-02 12:10:46'),
(4, 'Trần Thị Bình', 'binh@petcare.vn', '0900000003', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'USER', 0, '2026-12-02 12:28:53');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `vaccinations`
--

CREATE TABLE `vaccinations` (
  `id` int(11) NOT NULL,
  `pet_id` int(11) NOT NULL,
  `vaccine_name` varchar(120) NOT NULL,
  `given_date` date NOT NULL,
  `next_due_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `vaccinations`
--

INSERT INTO `vaccinations` (`id`, `pet_id`, `vaccine_name`, `given_date`, `next_due_date`) VALUES
(1, 1, 'Dại (Rabies)', '2025-07-12', '2026-07-12'),
(2, 1, '5 bệnh (DHPP)', '2026-10-20', '2027-10-20'),
(3, 2, 'Bordetella', '2026-11-15', '2026-12-20'),
(4, 3, 'Tẩy giu, sán', '2026-06-01', '2027-06-01');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `pet_id` (`pet_id`),
  ADD KEY `service_id` (`service_id`);

--
-- Chỉ mục cho bảng `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `health_records`
--
ALTER TABLE `health_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pet_id` (`pet_id`);

--
-- Chỉ mục cho bảng `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `pets`
--
ALTER TABLE `pets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `rescue_posts`
--
ALTER TABLE `rescue_posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Chỉ mục cho bảng `vaccinations`
--
ALTER TABLE `vaccinations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pet_id` (`pet_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `health_records`
--
ALTER TABLE `health_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `pets`
--
ALTER TABLE `pets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `rescue_posts`
--
ALTER TABLE `rescue_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `vaccinations`
--
ALTER TABLE `vaccinations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_3` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `rescue_posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `health_records`
--
ALTER TABLE `health_records`
  ADD CONSTRAINT `health_records_ibfk_1` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `pets`
--
ALTER TABLE `pets`
  ADD CONSTRAINT `pets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `rescue_posts`
--
ALTER TABLE `rescue_posts`
  ADD CONSTRAINT `rescue_posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `vaccinations`
--
ALTER TABLE `vaccinations`
  ADD CONSTRAINT `vaccinations_ibfk_1` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
