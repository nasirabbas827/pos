-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 10, 2024 at 10:00 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pos_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `name`) VALUES
(1, 'Gifts'),
(2, 'Electronics'),
(3, 'Clothing'),
(4, 'Books'),
(5, 'Home Decor'),
(6, 'Sports Equipment'),
(7, 'Beauty Products'),
(8, 'Toys'),
(9, 'Furniture'),
(10, 'Food and Beverages'),
(11, 'Stationery');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_address` varchar(255) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `order_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `customer_name`, `customer_address`, `customer_phone`, `total_amount`, `order_date`) VALUES
(1, 'Ali Ahmed', 'Main Bazaar, Jampur', '03001234567', 5900.00, '2026-12-20 10:15:00'),
(2, 'Ayesha Khan', 'Model Town, Lahore', '03219876543', 5800.00, '2026-12-21 11:30:00'),
(3, 'Bilal Hussain', 'Gulgasht Colony, Multan', '03334567890', 4300.00, '2026-12-22 14:05:00'),
(4, 'Fatima Zahra', 'Saddar, Karachi', '03455678901', 1400.00, '2026-12-23 09:45:00');

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `order_detail_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`order_detail_id`, `order_id`, `product_id`, `quantity`) VALUES
(1, 1, 4, 1),
(2, 1, 5, 2),
(3, 2, 35, 1),
(4, 2, 36, 1),
(5, 2, 37, 2),
(6, 3, 8, 1),
(7, 3, 9, 1),
(8, 4, 40, 2),
(9, 4, 41, 3);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `picture` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `low_stock_alert` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `picture`, `name`, `description`, `price`, `quantity`, `category_id`, `low_stock_alert`) VALUES
(1, 'prod-01-gift-hamper-basket.jpg', 'Gift Hamper Basket', 'A ready-to-gift hamper basket with snacks and treats.', 2500.00, 12, 1, 0),
(2, 'prod-02-greeting-cards.jpg', 'Greeting Cards, pack of 5', 'A pack of 5 colourful greeting cards for every occasion.', 300.00, 60, 1, 0),
(3, 'prod-03-perfume-gift-set.jpg', 'Perfume Gift Set', 'Elegant perfume gift set with two fragrances.', 3000.00, 10, 1, 0),
(4, 'prod-04-wireless-headphones.jpg', 'Wireless Bluetooth Headphones', 'Bluetooth 5.0 wireless headphones with mic and 20-hour battery.', 3500.00, 25, 2, 0),
(5, 'prod-05-fast-mobile-charger.jpg', 'Fast Mobile Charger 25W', '25W fast charger with USB-C cable for Android and iPhone.', 1200.00, 40, 2, 0),
(6, 'prod-06-led-bulb.jpg', 'LED Bulb 12W, pack of 4', 'Energy-saving 12W LED bulbs, pack of 4.', 850.00, 8, 2, 0),
(7, 'prod-07-usb-flash-drive.jpg', 'USB Flash Drive 64GB', 'High-speed 64GB USB 3.0 flash drive.', 1800.00, 30, 2, 0),
(8, 'prod-08-mens-cotton-kurta.jpg', 'Men''s Cotton Kurta', 'Comfortable stitched cotton kurta for men.', 1500.00, 20, 3, 0),
(9, 'prod-09-womens-lawn-suit.jpg', 'Women''s Lawn Suit 3-Piece', 'Printed 3-piece lawn suit with dupatta.', 2800.00, 15, 3, 0),
(10, 'prod-10-kids-tshirt.jpg', 'Kids T-Shirt, pack of 2', 'Soft cotton T-shirts for kids, pack of 2.', 900.00, 35, 3, 0),
(11, 'prod-11-english-grammar-book.jpg', 'English Grammar Book', 'Complete English grammar guide for students.', 650.00, 30, 4, 0),
(12, 'prod-12-mathematics-workbook.jpg', 'Mathematics Workbook Class 9', 'Class 9 mathematics workbook with solved exercises.', 450.00, 50, 4, 0),
(13, 'prod-13-islamic-history-book.jpg', 'Islamic History Book', 'A readable history of Islam for young readers.', 750.00, 20, 4, 0),
(14, 'prod-14-urdu-novel.jpg', 'Urdu Novel (Bestseller)', 'Bestselling Urdu novel, loved by readers of all ages.', 600.00, 25, 4, 0),
(15, 'prod-15-wall-clock.jpg', 'Wall Clock', 'Modern silent wall clock for home and office.', 1400.00, 18, 5, 0),
(16, 'prod-16-table-lamp.jpg', 'Table Lamp', 'Stylish table lamp with warm light.', 1100.00, 22, 5, 0),
(17, 'prod-17-cushion-cover-set.jpg', 'Cushion Cover Set of 4', 'Set of 4 printed cushion covers.', 950.00, 30, 5, 0),
(18, 'prod-18-photo-frame.jpg', 'Photo Frame A4', 'Classic A4 wooden photo frame.', 500.00, 40, 5, 0),
(19, 'prod-19-cricket-bat.jpg', 'Cricket Bat (Tennis Ball)', 'Lightweight Kashmir willow bat for tennis-ball cricket.', 2200.00, 15, 6, 0),
(20, 'prod-20-football.jpg', 'Football Size 5', 'Durable size 5 football for matches and practice.', 1600.00, 20, 6, 0),
(21, 'prod-21-badminton-racket.jpg', 'Badminton Racket Pair', 'Pair of aluminium badminton rackets with shuttles.', 1900.00, 12, 6, 0),
(22, 'prod-22-skipping-rope.jpg', 'Skipping Rope', 'Adjustable skipping rope for fitness and fun.', 350.00, 45, 6, 0),
(23, 'prod-23-face-wash.jpg', 'Face Wash 100ml', 'Gentle daily face wash, 100ml.', 550.00, 30, 7, 0),
(24, 'prod-24-hair-oil.jpg', 'Hair Oil 200ml', 'Nourishing hair oil for strong, shiny hair, 200ml.', 650.00, 28, 7, 0),
(25, 'prod-25-lipstick-set.jpg', 'Lipstick Set, 3 shades', 'Set of 3 long-lasting lipstick shades.', 1200.00, 18, 7, 0),
(26, 'prod-26-hand-cream.jpg', 'Hand Cream 75ml', 'Moisturising hand cream with soft fragrance, 75ml.', 400.00, 35, 7, 0),
(27, 'prod-27-remote-control-car.jpg', 'Remote Control Car', 'Battery-operated remote control car for kids.', 2500.00, 10, 8, 0),
(28, 'prod-28-building-blocks.jpg', 'Building Blocks Set, 100 pcs', 'Colourful 100-piece building block set.', 1300.00, 20, 8, 0),
(29, 'prod-29-teddy-bear.jpg', 'Soft Teddy Bear, large', 'Large soft teddy bear, perfect gift for kids.', 1800.00, 15, 8, 0),
(30, 'prod-30-doll-house.jpg', 'Doll House Set', 'Wooden doll house set with furniture.', 2000.00, 8, 8, 0),
(31, 'prod-31-wooden-stool.jpg', 'Wooden Stool', 'Sturdy sheesham wooden stool.', 1600.00, 12, 9, 0),
(32, 'prod-32-plastic-chair.jpg', 'Plastic Chair', 'Durable plastic chair for home use.', 950.00, 25, 9, 0),
(33, 'prod-33-side-table.jpg', 'Side Table with Drawer', 'Wooden side table with one drawer.', 3200.00, 10, 9, 0),
(34, 'prod-34-bookshelf.jpg', 'Bookshelf, 3 Shelves', 'Three-shelf wooden bookshelf.', 5500.00, 6, 9, 0),
(35, 'prod-35-basmati-rice.jpg', 'Basmati Rice 5kg', 'Premium long-grain basmati rice, 5kg bag.', 1750.00, 40, 10, 0),
(36, 'prod-36-cooking-oil.jpg', 'Cooking Oil 5 Litre', 'Pure cooking oil, 5 litre can.', 2950.00, 30, 10, 0),
(37, 'prod-37-green-tea.jpg', 'Green Tea 250g', 'Fresh green tea leaves, 250g pack.', 550.00, 50, 10, 0),
(38, 'prod-38-sugar.jpg', 'Sugar 5kg', 'Fine white sugar, 5kg bag.', 850.00, 5, 10, 0),
(39, 'prod-39-black-tea.jpg', 'Black Tea 500g', 'Strong black tea, 500g pack.', 950.00, 45, 10, 0),
(40, 'prod-40-ballpoint-pens.jpg', 'Ballpoint Pens, pack of 10', 'Smooth-writing ballpoint pens, pack of 10.', 250.00, 100, 11, 0),
(41, 'prod-41-notebook.jpg', 'Notebook A4, 200 pages', 'A4 ruled notebook, 200 pages.', 300.00, 80, 11, 0),
(42, 'prod-42-geometry-box.jpg', 'Geometry Box', 'Complete geometry box with compass and scales.', 450.00, 40, 11, 0),
(43, 'prod-43-stapler.jpg', 'Stapler Machine', 'Heavy-duty stapler machine.', 550.00, 25, 11, 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `usertype` varchar(20) NOT NULL DEFAULT 'manager'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `phone`, `age`, `gender`, `usertype`) VALUES
(3, 'Haider12', '$2y$10$gyue79M.Vig8i3Y24h67u.7oOEFG/EzehIzHrjufRK9ktvSvnPTHG', 'nasiryt.827@gmail.com', '3176526827', 23, 'male', 'cashier'),
(4, 'asad', '$2y$10$fhAPD/TYNUIzZfHJYlWOyO3Boiy3xqdz3UruzaIDf/DBYVHLfYiDS', 'asad@gmail.com', '31765268270', 20, 'male', 'manager');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`order_detail_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `order_detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
