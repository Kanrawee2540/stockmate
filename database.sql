-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 23, 2026 at 08:34 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `stockmate`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'เครื่องมือผ่าตัด'),
(2, 'อุปกรณ์วัดสัญญาณชีพ'),
(3, 'วัสดุสิ้นเปลือง'),
(4, 'อุปกรณ์ปฐมพยาบาล'),
(5, 'อุปกรณ์ช่วยเดิน/กายภาพ');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 0,
  `detail` text DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `qty`, `detail`, `category_id`) VALUES
(1, 'เครื่องวัดความดัน', 12, 'แบบดิจิทัล', 2),
(2, 'ปรอทวัดไข้ดิจิทัล', 3, '', 2),
(3, 'ถุงมือยาง (กล่อง)', 50, 'ไซส์ M', 3),
(5, 'เครื่องวัดออกซิเจนปลายนิ้ว', 18, 'แบบดิจิทัล หน้าจอ OLED', 2),
(6, 'เครื่องวัดน้ำตาลในเลือด', 4, 'พร้อมแถบตรวจ 25 ชิ้น', 2),
(7, 'เทอร์โมมิเตอร์infrared วัดหน้าผาก', 9, 'วัดไม่สัมผัส', 2),
(8, 'กรรไกรตัดไหม', 14, 'สแตนเลส ยาว 5 นิ้ว', 1),
(9, 'คีมจับเข็มเย็บแผล', 3, 'สแตนเลส', 1),
(10, 'หน้ากากอนามัยทางการแพทย์ (กล่อง)', 60, '50 ชิ้นต่อกล่อง', 3),
(11, 'สำลีก้อน (ถุง)', 25, '100 กรัม', 3),
(12, 'ผ้าก๊อซปิดแผลปลอดเชื้อ (กล่อง)', 2, 'ขนาด 3x3 นิ้ว', 4),
(13, 'แอลกอฮอล์ล้างแผล 70%', 30, 'ขวด 450 มล.', 4),
(14, 'ไม้เท้าอลูมิเนียมปรับระดับ', 11, 'รับน้ำหนักได้ 100 กก.', 5),
(15, 'รถเข็นผู้ป่วยพับได้', 6, 'โครงเหล็กพับเก็บได้', 5);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`) VALUES
(1, 'admin', '$2y$10$EDaA/5ZJIL/I2NSnHc6hUul4tPJaKXD0HMlC20fHI4jFmuNBGBRQS');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
