-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 27, 2025 at 04:21 PM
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
-- Database: `mobileshop`
--


-- ------------------------------------------------------------
-- Table structure for table `category`
-- ------------------------------------------------------------

CREATE TABLE category (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    status TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



--
-- Dumping data for table `category`
--

INSERT INTO category (name, description, status) VALUES
('Điện thoại Android', 'Samsung, Xiaomi, OPPO, Vivo...', 1),
('iPhone', 'Apple iPhone chính hãng', 1),
('Điện thoại Gaming', 'Hiệu năng cao, pin trâu, tản nhiệt tốt', 1);


-- --------------------------------------------------------

--
-- Table structure for table `chat`
--

CREATE TABLE `chat` (
  `chat_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `is_admin_reply` tinyint(4) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `import_details`
--

CREATE TABLE `import_details` (
  `id` int(11) NOT NULL,
  `import_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `price` decimal(15,0) DEFAULT NULL,
  `num` int(11) DEFAULT NULL,
  `total_price` decimal(15,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `import_receipts`
--

CREATE TABLE `import_receipts` (
  `import_id` int(11) NOT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `total_money` decimal(15,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `status` tinyint(4) DEFAULT 1,
  `payment_method` varchar(50) DEFAULT 'COD',
  `total_money` decimal(15,0) DEFAULT NULL,
  `discount_money` decimal(15,0) DEFAULT 0,
  `final_money` decimal(15,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `fullname`, `phone`, `address`, `note`, `order_date`, `status`, `payment_method`, `total_money`, `discount_money`, `final_money`) VALUES
(1, 2, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-25 10:59:10', 3, 'COD', 23890000, 0, 23890000),
(2, 1, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '14D', '2025-11-26 09:22:26', 3, 'COD', 23890000, 0, 23890000),
(3, 1, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-26 09:22:59', 4, 'BANK', 32000000, 0, 32000000),
(4, 1, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-26 09:29:31', 3, 'BANK', 32000000, 0, 32000000),
(6, NULL, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-26 14:13:20', 3, 'CASH', 24890000, 0, 24890000),
(7, NULL, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-26 14:14:20', 4, 'CASH', 18500000, 0, 18500000),
(8, 2, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-27 12:01:12', 4, 'COD', 24890000, 0, 24890000),
(9, 2, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-27 12:02:01', 4, 'COD', 24890000, 0, 24890000),
(10, 2, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-27 12:03:00', 4, 'COD', 18500000, 0, 18500000),
(11, 2, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-27 12:06:35', 4, 'COD', 32000000, 0, 32000000),
(12, 2, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-27 12:08:27', 4, 'BANK', 32000000, 0, 32000000),
(13, 2, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-27 12:09:43', 4, 'BANK', 24890000, 0, 24890000),
(14, 2, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-27 12:10:02', 4, 'BANK', 32000000, 0, 32000000),
(15, 2, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-27 12:14:13', 4, 'COD', 32000000, 0, 32000000),
(16, 2, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-27 12:15:54', 4, 'COD', 32000000, 0, 32000000),
(17, 2, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-27 12:16:35', 4, 'COD', 24890000, 0, 24890000),
(18, 2, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-27 12:17:38', 4, 'COD', 24890000, 0, 24890000),
(19, 2, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-27 12:18:04', 4, 'COD', 32000000, 0, 32000000),
(20, 2, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-27 12:18:12', 4, 'BANK', 32000000, 0, 32000000),
(21, 2, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-27 12:19:06', 4, 'BANK', 24890000, 0, 24890000),
(22, 2, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-27 12:19:32', 4, 'BANK', 32000000, 0, 32000000),
(23, 2, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-27 12:20:27', 4, 'BANK', 32000000, 0, 32000000),
(24, 2, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-27 12:21:09', 4, 'BANK', 24890000, 0, 24890000),
(25, 2, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-27 12:21:29', 4, 'BANK', 24890000, 0, 24890000),
(26, 2, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-27 12:24:48', 4, 'COD', 32000000, 0, 32000000),
(27, 2, 'Nguyễn Văn Sắc', '0394316963', 'XOM GO CHA 2-XA YEN NGHIEP-HUYEN LAC SON-TINH HOA BINH-VIET NAM', '', '2025-11-27 12:33:05', 4, 'BANK', 32000000, 0, 32000000);

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `price` decimal(15,0) DEFAULT NULL,
  `num` int(11) DEFAULT NULL,
  `total_price` decimal(15,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_details`
--



CREATE TABLE `product` (
  `product_id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) DEFAULT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(15,0) DEFAULT 0,
  `stock` int(11) DEFAULT 0,
  `description` text DEFAULT NULL,
  `specifications` text DEFAULT NULL,
  `main_image` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `product`
(`category_id`, `supplier_id`, `name`, `price`, `stock`, `description`, `specifications`, `main_image`, `created_at`)
VALUES
(3, 1, 'ASUS ROG Phone 8 Pro', 32000000, 10,
 'Điện thoại gaming cao cấp, hiệu năng mạnh',
 'Snapdragon 8 Gen 3 | RAM 16GB | AMOLED 165Hz | Pin 5500mAh',
 'rog_phone_8.jpg', '2025-11-25 08:53:30'),

(2, 2, 'iPhone 15 Pro', 18500000, 5,
 'iPhone cao cấp, thiết kế sang trọng',
 'Chip A17 Pro | RAM 8GB | OLED 120Hz | Camera 48MP',
 'iphone_15_pro.jpg', '2025-11-25 08:53:30'),

(1, 1, 'Samsung Galaxy S24 Ultra', 24890000, 8,
 'Flagship Android mạnh nhất của Samsung',
 'Snapdragon 8 Gen 3 | RAM 12GB | Camera 200MP | Pin 5000mAh',
 'galaxy_s24_ultra.jpg', '2025-11-25 10:47:56'),

(1, 3, 'Xiaomi 14 Pro', 12690000, 20,
 'Hiệu năng cao, giá tốt',
 'Snapdragon 8 Gen 3 | RAM 12GB | Camera Leica | Pin 4880mAh',
 'xiaomi_14_pro.jpg', '2025-11-27 22:05:34'),

(1, 4, 'OPPO Find X7 Pro', 18770000, 12,
 'Camera cao cấp, thiết kế hiện đại',
 'Dimensity 9300 | RAM 12GB | Camera Hasselblad | Pin 5000mAh',
 'oppo_find_x7_pro.jpg', '2025-11-27 22:07:20'),

(2, 2, 'iPhone 15', 15500000, 15,
 'iPhone thế hệ mới, hiệu năng ổn định',
 'Chip A16 Bionic | RAM 6GB | OLED 60Hz | Camera 48MP',
 'iphone_15.jpg', '2025-11-28 09:10:00'),

(1, 1, 'Samsung Galaxy S23 FE', 13990000, 18,
 'Flagship giá tốt, camera chất lượng',
 'Exynos 2200 | RAM 8GB | AMOLED 120Hz | Camera 50MP',
 'galaxy_s23_fe.jpg', '2025-11-28 09:12:15'),

(1, 3, 'Xiaomi Redmi Note 13 Pro+', 9490000, 30,
 'Điện thoại tầm trung pin trâu, sạc nhanh',
 'Dimensity 7200 | RAM 12GB | AMOLED 120Hz | Camera 200MP',
 'redmi_note_13_pro_plus.jpg', '2025-11-28 09:15:40'),

(3, 5, 'Nubia Red Magic 9 Pro', 18990000, 7,
 'Gaming phone mạnh mẽ, tản nhiệt chủ động',
 'Snapdragon 8 Gen 3 | RAM 16GB | AMOLED 165Hz | Pin 6500mAh',
 'red_magic_9_pro.jpg', '2025-11-28 09:18:55'),

(1, 6, 'Vivo X100 Pro', 20990000, 9,
 'Camera cao cấp hợp tác Zeiss',
 'Dimensity 9300 | RAM 16GB | AMOLED 120Hz | Camera 50MP',
 'vivo_x100_pro.jpg', '2025-11-28 09:21:10'),

(1, 7, 'Realme GT5 Pro', 15990000, 14,
 'Hiệu năng flagship, giá cạnh tranh',
 'Snapdragon 8 Gen 3 | RAM 12GB | OLED 144Hz | Pin 5400mAh',
 'realme_gt5_pro.jpg', '2025-11-28 09:23:30');

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `image_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `image_url` varchar(255) NOT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `promotions`
--

CREATE TABLE `promotions` (
  `promotion_id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `discount_percent` int(11) DEFAULT 0,
  `discount_amount` decimal(15,0) DEFAULT 0,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `promotions`
--

INSERT INTO `promotions`
(`promotion_id`, `code`, `discount_percent`, `discount_amount`, `start_date`, `end_date`, `status`) VALUES
(1, 'SALE_PHONE10', 10, 0, NULL, '2025-12-31 00:00:00', 1);


-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `rating` tinyint(4) DEFAULT 5,
  `comment` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `supplier_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`supplier_id`, `name`, `phone`, `address`, `email`) VALUES
(1, 'Samsung Việt Nam', '18005888', 'TP.HCM', 'support@samsung.com'),
(2, 'Apple Việt Nam', '18001199', 'Hà Nội', 'support@apple.com'),
(3, 'Xiaomi Việt Nam', '18006666', 'Hà Nội', 'support@mi.com'),
(4, 'OPPO Việt Nam', '18005777', 'TP.HCM', 'support@oppo.com'),
(5, 'Anker Việt Nam', '18001234', 'TP.HCM', 'support@anker.com');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` tinyint(4) DEFAULT 0,
  `status` tinyint(4) DEFAULT 1,
  `address` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `avatar` varchar(255) DEFAULT 'default_user.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users`
(`user_id`, `fullname`, `email`, `phone`, `password`, `role`, `status`, `address`, `created_at`, `avatar`) VALUES
(1, 'Văn Sắc Đình Khải', 'admin@gmail.com', '0394316963', '123456', 1, 1, 'Hà Nội', '2025-11-25 08:53:30', '1764255507_pexels-junior-teixeira-1064069-2047905.jpg'),
(2, 'Văn Sắc Đình Khải', 'khach@gmail.com', '0394316963', '123456', 0, 1, 'TP.HCM', '2025-11-25 08:53:30', '1764256783_ig..jpg'),
(4, 'Văn Sắc Đình Khải', 'Linh@gmail.com', '0971183485', '12345', 0, 1, NULL, '2025-11-27 19:53:45', 'default_user.png');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `chat`
--
ALTER TABLE `chat`
  ADD PRIMARY KEY (`chat_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `import_details`
--
ALTER TABLE `import_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `import_id` (`import_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `import_receipts`
--
ALTER TABLE `import_receipts`
  ADD PRIMARY KEY (`import_id`),
  ADD KEY `supplier_id` (`supplier_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`promotion_id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`supplier_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `chat`
--
ALTER TABLE `chat`
  MODIFY `chat_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `import_details`
--
ALTER TABLE `import_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `import_receipts`
--
ALTER TABLE `import_receipts`
  MODIFY `import_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `image_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `promotions`
--
ALTER TABLE `promotions`
  MODIFY `promotion_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `supplier_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chat`
--
ALTER TABLE `chat`
  ADD CONSTRAINT `chat_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `import_details`
--
ALTER TABLE `import_details`
  ADD CONSTRAINT `import_details_ibfk_1` FOREIGN KEY (`import_id`) REFERENCES `import_receipts` (`import_id`),
  ADD CONSTRAINT `import_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`);

--
-- Constraints for table `import_receipts`
--
ALTER TABLE `import_receipts`
  ADD CONSTRAINT `import_receipts_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`supplier_id`),
  ADD CONSTRAINT `import_receipts_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`);

--
-- Constraints for table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `product_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `category` (`category_id`),
  ADD CONSTRAINT `product_ibfk_2` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`supplier_id`);

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`);

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
