-- ====================================================================
-- Agricultural Marketplace Connecting Farmers and Buyers
-- Database Schema and Sample Data
-- Database: agricultural_marketplace
-- ====================================================================

CREATE DATABASE IF NOT EXISTS `agricultural_marketplace` 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `agricultural_marketplace`;

-- --------------------------------------------------------------------
-- Table 1: users
-- Stores Farmers, Buyers, and Administrators
-- --------------------------------------------------------------------
DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `notifications`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `group_members`;
DROP TABLE IF EXISTS `selling_groups`;
DROP TABLE IF EXISTS `matches`;
DROP TABLE IF EXISTS `buyer_requests`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `crops`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `phone` VARCHAR(20) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'farmer', 'buyer') NOT NULL,
    `district` VARCHAR(50) NOT NULL,
    `upazila` VARCHAR(50) NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------
-- Table 2: crops
-- Master list of crop categories and names
-- --------------------------------------------------------------------
CREATE TABLE `crops` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `crop_name` VARCHAR(100) NOT NULL,
    `category` VARCHAR(50) NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------
-- Table 3: products
-- Agricultural product listings published by farmers
-- --------------------------------------------------------------------
CREATE TABLE `products` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `farmer_id` INT NOT NULL,
    `crop_id` INT NOT NULL,
    `product_name` VARCHAR(150) NOT NULL,
    `description` TEXT,
    `quantity` DECIMAL(10,2) NOT NULL,
    `price_per_kg` DECIMAL(10,2) NOT NULL,
    `district` VARCHAR(50) NOT NULL,
    `upazila` VARCHAR(50) NOT NULL,
    `harvest_date` DATE NOT NULL,
    `status` ENUM('available', 'sold_out', 'hidden') DEFAULT 'available',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`farmer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`crop_id`) REFERENCES `crops`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------
-- Table 4: buyer_requests
-- Purchase requirements posted by buyers for smart matching
-- --------------------------------------------------------------------
CREATE TABLE `buyer_requests` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `buyer_id` INT NOT NULL,
    `crop_id` INT NOT NULL,
    `required_quantity` DECIMAL(10,2) NOT NULL,
    `max_price` DECIMAL(10,2) NOT NULL,
    `district` VARCHAR(50) NOT NULL,
    `upazila` VARCHAR(50) NOT NULL,
    `delivery_date` DATE NOT NULL,
    `status` ENUM('open', 'matched', 'fulfilled', 'cancelled') DEFAULT 'open',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`buyer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`crop_id`) REFERENCES `crops`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------
-- Table 5: matches
-- Stored Smart Matching results between buyer requests and farmer products
-- --------------------------------------------------------------------
CREATE TABLE `matches` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `buyer_request_id` INT NOT NULL,
    `product_id` INT NOT NULL,
    `matching_score` INT NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `unique_request_product` (`buyer_request_id`, `product_id`),
    FOREIGN KEY (`buyer_request_id`) REFERENCES `buyer_requests`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------
-- Table 6: selling_groups
-- Smart Group Selling campaigns created by farmers
-- --------------------------------------------------------------------
CREATE TABLE `selling_groups` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `owner_id` INT NOT NULL,
    `crop_id` INT NOT NULL,
    `group_name` VARCHAR(150) NOT NULL,
    `target_quantity` DECIMAL(10,2) NOT NULL,
    `price_per_kg` DECIMAL(10,2) NOT NULL,
    `district` VARCHAR(50) NOT NULL,
    `upazila` VARCHAR(50) NOT NULL,
    `description` TEXT,
    `deadline` DATE NOT NULL,
    `status` ENUM('open', 'target_reached', 'closed') DEFAULT 'open',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`owner_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`crop_id`) REFERENCES `crops`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------
-- Table 7: group_members
-- Farmers contributing their product quantities to a selling group
-- --------------------------------------------------------------------
CREATE TABLE `group_members` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `group_id` INT NOT NULL,
    `farmer_id` INT NOT NULL,
    `product_id` INT NOT NULL,
    `contribution_quantity` DECIMAL(10,2) NOT NULL,
    `joined_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `unique_farmer_group_product` (`group_id`, `farmer_id`, `product_id`),
    FOREIGN KEY (`group_id`) REFERENCES `selling_groups`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`farmer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------
-- Table 8: orders
-- Orders placed by buyers for individual products or groups
-- --------------------------------------------------------------------
CREATE TABLE `orders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `buyer_id` INT NOT NULL,
    `farmer_id` INT DEFAULT NULL,
    `product_id` INT DEFAULT NULL,
    `group_id` INT DEFAULT NULL,
    `quantity` DECIMAL(10,2) NOT NULL,
    `price_per_kg` DECIMAL(10,2) NOT NULL,
    `total_price` DECIMAL(12,2) NOT NULL,
    `delivery_location` TEXT NOT NULL,
    `order_status` ENUM('Pending', 'Accepted', 'Rejected', 'Completed', 'Cancelled') DEFAULT 'Pending',
    `delivery_status` ENUM('Not Started', 'Preparing', 'Shipped', 'Delivered') DEFAULT 'Not Started',
    `payment_method` ENUM('Cash on Delivery', 'Manual Payment') DEFAULT 'Cash on Delivery',
    `payment_status` ENUM('Unpaid', 'Paid') DEFAULT 'Unpaid',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`buyer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`farmer_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`group_id`) REFERENCES `selling_groups`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------
-- Table 9: notifications
-- In-app notifications for users regarding matches, orders, groups
-- --------------------------------------------------------------------
CREATE TABLE `notifications` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `message` TEXT NOT NULL,
    `notification_type` VARCHAR(50) NOT NULL,
    `related_id` INT DEFAULT NULL,
    `is_read` TINYINT(1) DEFAULT 0,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------
-- Table 10: reviews
-- Buyer reviews and star ratings for completed orders
-- --------------------------------------------------------------------
CREATE TABLE `reviews` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_id` INT NOT NULL UNIQUE,
    `buyer_id` INT NOT NULL,
    `farmer_id` INT NOT NULL,
    `rating` TINYINT NOT NULL,
    `comment` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`buyer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`farmer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================================================
-- SAMPLE DATA INSERTIONS
-- All demo user accounts use password: password123
-- Hash: $2y$12$4Wynl.7FJ0qaGq6kgGg8u.3LSOk006.yuLVvfALMK604oloQsNPFS
-- ====================================================================

-- 1. Insert Users (Admin, 4 Farmers, 3 Buyers)
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `district`, `upazila`, `created_at`) VALUES
(1, 'সিস্টেম অ্যাডমিন', 'admin@agrimarket.com', '01700000001', '$2y$12$4Wynl.7FJ0qaGq6kgGg8u.3LSOk006.yuLVvfALMK604oloQsNPFS', 'admin', 'Dhaka', 'Dhaka Sadar', NOW()),
(2, 'রফিকুল ইসলাম', 'rafiqul@gmail.com', '01711111111', '$2y$12$4Wynl.7FJ0qaGq6kgGg8u.3LSOk006.yuLVvfALMK604oloQsNPFS', 'farmer', 'Dhaka', 'Savar', NOW()),
(3, 'আব্দুল করিম', 'abdul@gmail.com', '01722222222', '$2y$12$4Wynl.7FJ0qaGq6kgGg8u.3LSOk006.yuLVvfALMK604oloQsNPFS', 'farmer', 'Dhaka', 'Savar', NOW()),
(4, 'সেলিম মিঞা', 'selim@gmail.com', '01733333333', '$2y$12$4Wynl.7FJ0qaGq6kgGg8u.3LSOk006.yuLVvfALMK604oloQsNPFS', 'farmer', 'Bogura', 'Shibganj', NOW()),
(5, 'আনিসুর রহমান', 'anisur@gmail.com', '01744444444', '$2y$12$4Wynl.7FJ0qaGq6kgGg8u.3LSOk006.yuLVvfALMK604oloQsNPFS', 'farmer', 'Rajshahi', 'Charghat', NOW()),
(6, 'হাসান এগ্রো ফুডস', 'hassan@gmail.com', '01811111111', '$2y$12$4Wynl.7FJ0qaGq6kgGg8u.3LSOk006.yuLVvfALMK604oloQsNPFS', 'buyer', 'Dhaka', 'Savar', NOW()),
(7, 'ঢাকা পাইকারি আড়ৎদার', 'wholesaler@gmail.com', '01822222222', '$2y$12$4Wynl.7FJ0qaGq6kgGg8u.3LSOk006.yuLVvfALMK604oloQsNPFS', 'buyer', 'Dhaka', 'Mirpur', NOW()),
(8, 'গ্রিন মার্ট সুপারশপ', 'greenmart@gmail.com', '01833333333', '$2y$12$4Wynl.7FJ0qaGq6kgGg8u.3LSOk006.yuLVvfALMK604oloQsNPFS', 'buyer', 'Rajshahi', 'Rajshahi Sadar', NOW());

-- 2. Insert Crops
INSERT INTO `crops` (`id`, `crop_name`, `category`, `created_at`) VALUES
(1, 'Potato', 'Vegetables', NOW()),
(2, 'Rice', 'Grains', NOW()),
(3, 'Tomato', 'Vegetables', NOW()),
(4, 'Onion', 'Spices', NOW()),
(5, 'Wheat', 'Grains', NOW()),
(6, 'Maize', 'Grains', NOW()),
(7, 'Brinjal', 'Vegetables', NOW()),
(8, 'Mango', 'Fruits', NOW()),
(9, 'Banana', 'Fruits', NOW()),
(10, 'Jute', 'Cash Crops', NOW());

-- 3. Insert Farmer Products
INSERT INTO `products` (`id`, `farmer_id`, `crop_id`, `product_name`, `description`, `quantity`, `price_per_kg`, `district`, `upazila`, `harvest_date`, `status`, `created_at`) VALUES
(1, 2, 1, 'সাভারের তাজা ডায়মন্ড আলু', 'সম্পূর্ণ বিষমুক্ত ও দেশি উচ্চ ফলনশীল ডায়মন্ড গোল আলু। পাইকারি বিক্রয়যোগ্য।', 2500.00, 26.00, 'Dhaka', 'Savar', DATE_ADD(CURDATE(), INTERVAL 10 DAY), 'available', NOW()),
(2, 2, 3, 'লাল টুকটুকে পাকা টমেটো', 'সাভারের উর্বর মাটির পাকা তাজা টমেটো। সালাদ ও রান্নার জন্য সেরা।', 1200.00, 42.00, 'Dhaka', 'Savar', DATE_ADD(CURDATE(), INTERVAL 5 DAY), 'available', NOW()),
(3, 3, 1, 'কার্ডিনাল লাল আলু', 'সাভার থেকে সরাসরি কৃষকের ক্ষেতের তাজা লাল আলু। মানসম্মত গ্রেডিং করা।', 3000.00, 25.00, 'Dhaka', 'Savar', DATE_ADD(CURDATE(), INTERVAL 8 DAY), 'available', NOW()),
(4, 3, 4, 'দেশি তাহেরপুরী পেঁয়াজ', 'ভালোভাবে শুকানো ঝাঁঝালো দেশি তাহেরপুরী পেঁয়াজ। দীর্ঘমেয়াদে সংরক্ষণযোগ্য।', 1500.00, 70.00, 'Dhaka', 'Savar', DATE_ADD(CURDATE(), INTERVAL 15 DAY), 'available', NOW()),
(5, 4, 1, 'বগুড়ার বিখ্যাত আলু', 'শিবগঞ্জ বগুড়ার স্পেশাল লাল গোল আলু। বড় পাইকারদের জন্য উপযুক্ত।', 8000.00, 24.00, 'Bogura', 'Shibganj', DATE_ADD(CURDATE(), INTERVAL 12 DAY), 'available', NOW()),
(6, 4, 3, 'শীতকালীন পাকা টমেটো', 'বগুড়ার তাজা হাইব্রিড টমেটো। কোনো ধরনের কৃত্রিম রাসায়নিক স্প্রে করা হয়নি।', 2000.00, 38.00, 'Bogura', 'Shibganj', DATE_ADD(CURDATE(), INTERVAL 6 DAY), 'available', NOW()),
(7, 5, 8, 'রাজশাহীর রসালো খিরসাপাত আম', 'চারঘাট রাজশাহীর শতভাগ কেমিক্যালমুক্ত মিষ্টি খিরসাপাত (হিমসাগর) আম।', 4000.00, 95.00, 'Rajshahi', 'Charghat', DATE_ADD(CURDATE(), INTERVAL 20 DAY), 'available', NOW()),
(8, 5, 9, 'নরসিন্দী ও রাজশাহীর সাগর কলা', 'বড় সাইজের মিষ্টি সাগর কলা। সরাসরি বাগান থেকে সরবরাহ করা হয়।', 1800.00, 35.00, 'Rajshahi', 'Charghat', DATE_ADD(CURDATE(), INTERVAL 4 DAY), 'available', NOW()),
(9, 2, 2, 'মিনিকেট চালের ধান (ব্রি-২৮)', 'সাভারের নিজস্ব জমিতে উৎপাদিত সোনালী ধান। আর্দ্রতা ১৪% এর নিচে।', 5000.00, 32.00, 'Dhaka', 'Savar', DATE_ADD(CURDATE(), INTERVAL 25 DAY), 'available', NOW()),
(10, 4, 7, 'গোল বেগুন (বেগুনী)', 'পোকা ছাড়া চকচকে গোল বেগুন। প্রতিদিন সকালে তুলে সরবরাহ করা হয়।', 800.00, 30.00, 'Bogura', 'Shibganj', DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'available', NOW());

-- 4. Insert Buyer Purchase Requests
INSERT INTO `buyer_requests` (`id`, `buyer_id`, `crop_id`, `required_quantity`, `max_price`, `district`, `upazila`, `delivery_date`, `status`, `created_at`) VALUES
(1, 6, 1, 1000.00, 30.00, 'Dhaka', 'Savar', DATE_ADD(CURDATE(), INTERVAL 10 DAY), 'open', NOW()),
(2, 6, 3, 500.00, 45.00, 'Dhaka', 'Savar', DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'open', NOW()),
(3, 7, 1, 5000.00, 28.00, 'Dhaka', 'Mirpur', DATE_ADD(CURDATE(), INTERVAL 15 DAY), 'open', NOW()),
(4, 8, 8, 2000.00, 100.00, 'Rajshahi', 'Rajshahi Sadar', DATE_ADD(CURDATE(), INTERVAL 22 DAY), 'open', NOW());

-- 5. Insert Matches (Calculated via matching rules)
-- Request 1 (Buyer 6 - Potato 1000kg, max 30Tk, Savar, Dhaka)
-- Product 1: Savar Potato (Crop 40 + Qty 2500>=1000 => 25 + Price 26<=27 => 20 + Loc Savar => 15) = 100
-- Product 3: Savar Cardinal (Crop 40 + Qty 3000>=1000 => 25 + Price 25<=27 => 20 + Loc Savar => 15) = 100
-- Product 5: Bogura Potato (Crop 40 + Qty 8000>=1000 => 25 + Price 24<=27 => 20 + Loc Diff => 5) = 90
INSERT INTO `matches` (`id`, `buyer_request_id`, `product_id`, `matching_score`, `created_at`) VALUES
(1, 1, 1, 100, NOW()),
(2, 1, 3, 100, NOW()),
(3, 1, 5, 90, NOW()),
(4, 2, 2, 95, NOW()),
(5, 4, 7, 90, NOW());

-- 6. Insert Selling Groups
INSERT INTO `selling_groups` (`id`, `owner_id`, `crop_id`, `group_name`, `target_quantity`, `price_per_kg`, `district`, `upazila`, `description`, `deadline`, `status`, `created_at`) VALUES
(1, 2, 1, 'সাভার আলু উৎপাদক সমবায় দল', 5000.00, 25.00, 'Dhaka', 'Savar', 'সাভারের প্রান্তিক আলু চাষীদের ঐক্যবদ্ধ বিক্রয় প্ল্যাটফর্ম। পাইকারি মূল্যে সেরা ডায়মন্ড ও কার্ডিনাল আলু।', DATE_ADD(CURDATE(), INTERVAL 20 DAY), 'open', NOW()),
(2, 5, 8, 'রাজশাহী আম চাষী ফোরাম', 6000.00, 92.00, 'Rajshahi', 'Charghat', 'চারঘাট ও বাঘা উপজেলার শতভাগ প্রাকৃতিকভাবে পাকা মিষ্টি আম সরাসরি বড় প্রতিষ্ঠান ও পাইকারদের জন্য।', DATE_ADD(CURDATE(), INTERVAL 30 DAY), 'open', NOW());

-- 7. Insert Group Members
INSERT INTO `group_members` (`id`, `group_id`, `farmer_id`, `product_id`, `contribution_quantity`, `joined_at`) VALUES
(1, 1, 2, 1, 2000.00, NOW()),
(2, 1, 3, 3, 2000.00, NOW()),
(3, 2, 5, 7, 3000.00, NOW());

-- 8. Insert Orders
INSERT INTO `orders` (`id`, `buyer_id`, `farmer_id`, `product_id`, `group_id`, `quantity`, `price_per_kg`, `total_price`, `delivery_location`, `order_status`, `delivery_status`, `payment_method`, `payment_status`, `created_at`, `updated_at`) VALUES
(1, 6, 2, 1, NULL, 500.00, 26.00, 13000.00, 'আশুলিয়া বাজার রোড, সাভার, ঢাকা', 'Completed', 'Delivered', 'Cash on Delivery', 'Paid', DATE_SUB(NOW(), INTERVAL 3 DAY), NOW()),
(2, 7, 3, 3, NULL, 1000.00, 25.00, 25000.00, 'কারওয়ান বাজার আড়ৎ নং ৪২, ঢাকা', 'Accepted', 'Preparing', 'Cash on Delivery', 'Unpaid', DATE_SUB(NOW(), INTERVAL 1 DAY), NOW()),
(3, 6, 2, 2, NULL, 300.00, 42.00, 12600.00, 'হিমালয় ডিপার্টমেন্টাল স্টোর, সাভার', 'Pending', 'Not Started', 'Cash on Delivery', 'Unpaid', NOW(), NOW()),
(4, 7, 2, NULL, 1, 2500.00, 25.00, 62500.00, 'শ্যামবাজার পাইকারি মোকাম, ঢাকা', 'Accepted', 'Preparing', 'Cash on Delivery', 'Unpaid', DATE_SUB(NOW(), INTERVAL 2 DAY), NOW());

-- 9. Insert Notifications
INSERT INTO `notifications` (`id`, `user_id`, `message`, `notification_type`, `related_id`, `is_read`, `created_at`) VALUES
(1, 2, 'আপনার সাভারের তাজা ডায়মন্ড আলু এর জন্য হাসান এগ্রো ফুডস এর শতভাগ ম্যাচিং চাহিদা পাওয়া গেছে!', 'match', 1, 0, NOW()),
(2, 2, 'আপনার পণ্যের জন্য নতুন একটি অর্ডার এসেছে (অর্ডার #১)। পরিমাণ: ৫০০ কেজি।', 'order', 1, 1, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(3, 6, 'আপনার অর্ডার #১ সফলভাবে সম্পন্ন হয়েছে। কৃষককে রিভিউ প্রদান করুন।', 'order_status', 1, 0, DATE_SUB(NOW(), INTERVAL 3 DAY)),
(4, 3, 'আপনার পণ্য সাভার আলু উৎপাদক সমবায় দল গ্রুপে সফলভাবে যুক্ত হয়েছে।', 'group', 1, 1, NOW()),
(5, 2, 'আপনার সাভার আলু সমবায় গ্রুপে নতুন সদস্য যুক্ত হয়েছে। মোট সংগ্রহ: ৪০০০ কেজি।', 'group', 1, 0, NOW());

-- 10. Insert Reviews
INSERT INTO `reviews` (`id`, `order_id`, `buyer_id`, `farmer_id`, `rating`, `comment`, `created_at`) VALUES
(1, 1, 6, 2, 5, 'অত্যন্ত ভালো মানের ফ্রেশ আলু পেয়েছি। নির্ধারিত সময়েই সাভারে ডেলিভারি পেয়েছি। রফিকুল ভাইয়ের আচরণ অত্যন্ত অমায়িক।', DATE_SUB(NOW(), INTERVAL 2 DAY));
