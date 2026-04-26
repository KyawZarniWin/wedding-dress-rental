-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Mar 12, 2024 at 10:05 AM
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
-- Database: `mydb`
--

-- --------------------------------------------------------

--
-- Table structure for table `design`
--

CREATE TABLE `design` (
  `Product_Code` varchar(10) NOT NULL,
  `Product_Name` varchar(150) NOT NULL,
  `Fabric` varchar(50) DEFAULT NULL,
  `Embellishment` varchar(100) DEFAULT NULL,
  `Silhouette` varchar(50) DEFAULT NULL,
  `Length` varchar(50) DEFAULT NULL,
  `Color` varchar(50) NOT NULL,
  `Color1` varchar(50) NOT NULL,
  `Color2` varchar(50) NOT NULL,
  `Neckline` varchar(50) DEFAULT NULL,
  `Straps_Sleeves` varchar(100) DEFAULT NULL,
  `Back_Style` varchar(50) DEFAULT NULL,
  `Fully_Lined` varchar(3) DEFAULT NULL,
  `Built_In_Bra` varchar(3) DEFAULT NULL,
  `Price` int(100) NOT NULL,
  `Image` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `design`
--

INSERT INTO `design` (`Product_Code`, `Product_Name`, `Fabric`, `Embellishment`, `Silhouette`, `Length`, `Color`, `Color1`, `Color2`, `Neckline`, `Straps_Sleeves`, `Back_Style`, `Fully_Lined`, `Built_In_Bra`, `Price`, `Image`) VALUES
('250123', 'EvenginGown', 'Chiffon', 'pearl', 'A-line', 'Tea-Length', 'gold', 'red', 'pink', 'V-Neck', 'Long Sleeves', 'Covered Button', 'No', 'Yes', 6000000, 'Luna Novias.jpg'),
('250151', 'ETHERAL Elegance', 'Chiffon, Lace', 'Beading, Sequins', 'A-line', 'Sweep Train', 'white', 'light-blue', 'pink', 'Cross-Neck', 'Spaghetti Straps', 'Covered Button', 'No', 'Yes', 100000000, '11.jpg'),
('250152', 'CrystalCascade', 'Chiffon, Lace', 'Beading, Sequins', 'A-line', 'Floor-Length', 'white', 'pale-pink', 'peach', 'Cross-Neck', 'Sleeveless', 'Covered Button', 'No', 'Yes', 50000000, '22.jpg'),
('250153', 'GOLDEN GOWN', 'Chiffon', 'Beading, Sequins', 'A-line', 'Tea-Length', 'pink', 'garnet', 'rose', 'V-Neck', 'Long Sleeves', 'Back Zip', 'No', 'Yes', 70000000, '90.jpg'),
('2504041', 'CRYSTALfrosting', 'Chiffon', 'Beading, Sequins', 'A-line', 'Tea-Length', 'Ivory', 'white', 'rose', 'V-Neck', 'Long Sleeves', 'Back Zip', 'No', 'Yes', 6000000, 'logo.jpg'),
('254039', 'MOONlitSereity', 'Chiffon', 'Beading, Sequins', 'A-line', 'Tea-Length', 'Ivory', 'beige', 'white', 'V-Neck', 'Long Sleeves', 'Back Zip', 'No', 'Yes', 6000000, '99.jpg'),
('254042', 'PearlEssence', 'Chiffon', 'Beading, Sequins', 'A-line', 'Tea-Length', 'Ivory', 'mint-green', 'lavendar', 'V-Neck', 'Long Sleeves', 'Back Zip', 'No', 'Yes', 6000000, '55.jpg'),
('254059', 'EMBERelegance', 'Chiffon', 'Beading, Sequins', 'A-line', 'Cross-Length', 'lavendar', 'Coral', 'sage', 'V-Neck', 'Long Sleeves', 'X line and ZIP', 'Yes', 'Yes', 600000, '333.jpg'),
('254060', 'OpalTwilight', 'Chiffon', 'Beading, Sequins', 'A-line', 'Tea-Length', 'gold', 'red', 'watermelon', 'V-Neck', 'Long Sleeves', 'Back Zip', 'No', 'Yes', 1000000, '77.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `designer`
--

CREATE TABLE `designer` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `gender` varchar(150) NOT NULL,
  `birth` date NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(150) NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(150) NOT NULL,
  `country` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `experience_years` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `designer`
--

INSERT INTO `designer` (`id`, `name`, `gender`, `birth`, `email`, `password`, `address`, `city`, `country`, `phone`, `experience_years`) VALUES
(1, 'John', 'male', '1990-04-12', 'john@gmail.com', 'john123', 'No-304, 4th Street', 'Yangon', 'Myanmar', '09234098712', 10);

-- --------------------------------------------------------

--
-- Table structure for table `imagegallery`
--

CREATE TABLE `imagegallery` (
  `id` int(11) NOT NULL,
  `image_name` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `imagegallery`
--

INSERT INTO `imagegallery` (`id`, `image_name`) VALUES
(28, 'IMG-65d9e142c5e650.98646349.jpg'),
(29, 'IMG-65d9e14acb69a6.63848709.jpg'),
(34, 'IMG-65d9e71321a905.34375835.jpg'),
(43, 'IMG-65d9e9320d3ee3.76981352.jpg'),
(44, 'IMG-65d9e938935f60.17544266.jpg'),
(45, 'IMG-65d9e998d6d6f7.24886551.jpg'),
(46, 'IMG-65d9e9af95ec44.99383699.jpg'),
(48, 'IMG-65d9ea37d8c902.12097668.jpg'),
(49, 'IMG-65d9ea3e6a5c66.75720651.jpg'),
(50, 'IMG-65d9ea44865d49.17223302.jpg'),
(51, 'IMG-65d9ea4b379133.48077156.jpg'),
(52, 'IMG-65d9ea6f2e8394.63118173.jpg'),
(55, 'IMG-65d9f6282a4f81.86577861.jpg'),
(59, 'IMG-65d9f6cbbcd022.79668844.jpg'),
(60, 'IMG-65d9f6dda39cd0.10294768.jpg'),
(61, 'IMG-65d9f6eb726f64.06356063.jpg'),
(62, 'IMG-65d9f6fead68c9.86089866.jpg'),
(63, 'IMG-65d9f7133e8c87.00927150.jpg'),
(64, 'IMG-65d9f73a9ae9c8.73523517.jpg'),
(66, 'IMG-65e44eadcb7d25.48064047.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `measurements`
--

CREATE TABLE `measurements` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `bust` decimal(10,2) DEFAULT NULL,
  `waist` decimal(10,2) DEFAULT NULL,
  `hips` decimal(10,2) DEFAULT NULL,
  `armhole` decimal(10,2) DEFAULT NULL,
  `shoulder` decimal(10,2) DEFAULT NULL,
  `arm_length` decimal(10,2) DEFAULT NULL,
  `biceps` decimal(10,2) DEFAULT NULL,
  `length` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `measurements`
--

INSERT INTO `measurements` (`id`, `user_id`, `bust`, `waist`, `hips`, `armhole`, `shoulder`, `arm_length`, `biceps`, `length`) VALUES
(7, 23, 36.00, 26.00, 35.00, 12.70, 36.70, 60.00, 25.00, 128.00),
(8, 24, 43.00, 30.00, 36.00, 15.00, 37.00, 62.00, 26.00, 129.00),
(12, 2, 35.11, 28.00, 37.00, 12.00, 37.00, 63.00, 25.00, 130.00),
(14, 29, 34.11, 29.00, 34.00, 12.00, 36.00, 64.12, 25.00, 132.00),
(16, 31, 30.23, 28.22, 33.00, 12.33, 35.89, 65.34, 26.00, 127.08),
(17, 32, 36.00, 24.00, 35.00, 12.00, 36.00, 60.00, 25.00, 160.00),
(18, 33, 22.00, 22.00, 22.00, 22.00, 22.00, 22.00, 22.00, 22.00);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` varchar(255) NOT NULL,
  `dress_type` varchar(100) NOT NULL,
  `size` varchar(20) NOT NULL,
  `color` varchar(50) NOT NULL,
  `notes` text DEFAULT NULL,
  `order_status` varchar(20) DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `name`, `email`, `phone`, `address`, `dress_type`, `size`, `color`, `notes`, `order_status`, `created_at`) VALUES
(1, 'Mg Mg', 'abc@gmail.com', '09775434911', 'No300,Tagaung Road', 'Ball Gown', 'S', 'white', 'can I order?', 'Approved', '2024-03-02 14:21:20'),
(4, 'Hnin Hnin', 'abc@gmail.com', '09775434911', 'No340, akfdjad;fdsklf', 'Sheath', 'L', 'white', 'plz', 'Approved', '2024-03-02 14:53:24'),
(6, 'Mya Mya', 'abc@gmail.com', '09775434911', 'No340, akfdjad;fdsklf', 'Ball Gown', 'XS', 'white', '123', 'Approved', '2024-03-02 15:01:59'),
(8, 'Mg Mg', 'abc@gmail.com', '09775434911', 'No700, Street 4th ', 'Sheath', 'L', 'white', 'plz!', 'Approved', '2024-03-03 16:20:07'),
(9, 'Mg Mg', 'abc@gmail.com', '09775434911', 'No300,Tagaung Road', 'Ball Gown', 'XS', 'white', 'plz!', 'Approved', '2024-03-05 12:36:20');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `PaymentID` int(11) NOT NULL,
  `OrderID` int(11) DEFAULT NULL,
  `UserID` int(11) DEFAULT NULL,
  `DesignID` int(11) DEFAULT NULL,
  `PaymentDate` date DEFAULT curdate(),
  `Amount` decimal(10,2) DEFAULT NULL,
  `PaymentMethod` varchar(50) DEFAULT NULL,
  `PaymentName` varchar(100) DEFAULT NULL,
  `PaymentQR` varchar(200) DEFAULT NULL,
  `Status` varchar(20) DEFAULT 'checking'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`PaymentID`, `OrderID`, `UserID`, `DesignID`, `PaymentDate`, `Amount`, `PaymentMethod`, `PaymentName`, `PaymentQR`, `Status`) VALUES
(14, 22, 2, 250151, '2024-03-09', 99999999.99, 'wave', 'aye', 'wave1 (1).png', 'cancelled'),
(15, 33, 3, 39, '2024-03-10', 8888888.00, 'wave', 'aye', 'wave1 (1).png', 'cancelled'),
(16, 36, 2, 250151, '2024-03-11', 99999999.99, 'wave', 'aye', 'wave1.png', 'cancelled'),
(17, 41, 2, 250151, '2024-03-11', 99999999.99, 'wave', 'aye', 'download (8).jpg', 'checked'),
(20, 49, 2, 51, '2024-03-11', 6000000.00, 'wave', 'aye thu', 'receipt.jpeg', 'checked'),
(21, 54, 2, 250152, '2024-03-11', 50000000.00, 'wave', 'aye', '', 'cancelled'),
(22, 54, 2, 250152, '2024-03-11', 50000000.00, '', 'kpay', 'receipt.jpeg', 'checked'),
(23, 56, 32, 250151, '2024-03-12', 99999999.99, 'kbz', 'aye aye', 'receipt.jpeg', 'checked'),
(24, 57, 32, 56, '2024-03-12', 1000000.00, 'kbz', 'aye thu', 'receipt.jpeg', 'checked'),
(25, 58, 2, 250151, '2024-03-12', 99999999.99, 'kbz', 'aye nyein thu', 'receipt.jpeg', 'checked');

-- --------------------------------------------------------

--
-- Table structure for table `uniquedesign`
--

CREATE TABLE `uniquedesign` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `fabric` varchar(255) DEFAULT NULL,
  `embellishment` varchar(255) DEFAULT NULL,
  `silhouette` varchar(255) DEFAULT NULL,
  `length` varchar(255) DEFAULT NULL,
  `color` varchar(255) DEFAULT NULL,
  `neckline` varchar(255) DEFAULT NULL,
  `straps_sleeves` varchar(255) DEFAULT NULL,
  `back_style` varchar(255) DEFAULT NULL,
  `fully_lined` varchar(3) DEFAULT NULL,
  `bra` varchar(3) DEFAULT NULL,
  `notes` varchar(200) NOT NULL,
  `front_image` varchar(255) DEFAULT NULL,
  `back_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `uniquedesign`
--

INSERT INTO `uniquedesign` (`id`, `user_id`, `fabric`, `embellishment`, `silhouette`, `length`, `color`, `neckline`, `straps_sleeves`, `back_style`, `fully_lined`, `bra`, `notes`, `front_image`, `back_image`) VALUES
(29, 2, 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'aaa', '33.jpg', '77.jpg'),
(30, 2, 'a', 'a', 'a', 'aa', 'ff', 'a', 'ffd', 'a', 'a', 'a', 'ff', 'dg3.jpg', '77.jpg'),
(31, 2, 'adfds', 'afdf', 'fgdf', 'afd', 'fg', 'fgdg', 'gfs', 'gf', 'fg', 'ads', 'ppp', '22.jpg', '90.jpg'),
(32, 2, 'f', 'f', 'ff', 'f', 'f', 'f', 'f', 'fff', 'f', 'fff', 'ff', 'Mirabel x Rebecca Schoneveld.jpg', 'Luna Novias.jpg'),
(33, 2, 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'aa', 'download (3).jpg', 'bodychart1.png'),
(34, 2, 'f', 'f', 'f', 'f', 'f', 'f', 'f', 'f', 'f', 'f', 'f', 'wave1.png', 'wave1 (1).png'),
(35, 2, 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'aa', 'wave1 (1).png', 'wave1.png'),
(36, 2, 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'msg', 'wave1.png', 'wave1 (1).png'),
(37, 2, 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'msg', 'wave1.png', 'wave1 (1).png'),
(38, 3, 'd', 'd', 'd', 'd', 'd', 'd', 'd', 'd', 'd', 'd', 'mmmm', 'Siren Damzel — DANY TABET.jpg', 'dress9.jpg'),
(39, 3, 'ddd', 'dd', 'ddd', 'dd', 'dd', 'dd', 'dd', 'dd', 'dd', 'dd', 'hhhhhhh', 'dress13.jpg', 'Disney Fairy Tale Weddings Belle - Ivory.jpg'),
(40, 2, 'g', 'g', 'g', 'g', 'g', 'g', 'g', 'g', 'g', 'g', 'help me', 'wave1 (1).png', 'wave1.png'),
(41, 2, 'qqqq', 'y', 'qqq', 'y', 'y', 'sdf', 'y', 'y', 'y', 'y', 'he', 'Elodie.jpg', 'Elodie.jpg'),
(42, 2, 'ccc', 'cc', 'cc', 'c', 'c', 'c', 'c', 'c', 'c', 'c', 'plz confirm ', 'Berta Captures The Exquisite Beauty of the City of Rome.jpg', 'Elodie.jpg'),
(43, 2, 'p', 'p', 'tt', 'p', 'p', 'p', 'p', 'p', 'p', 'p', 'pp', 'download (3).jpg', 'download (3).jpg'),
(44, 2, 'd', 'd', 'd', 'd', 'd', 'd', 'd', 'd', 'd', 'd', 'ooooo', 'Luna Novias.jpg', 'Luna Novias.jpg'),
(45, 2, 'd', 'd', 'd', 'd', 'd', 'd', 'd', 'd', 'd', 'd', 'ooooo', 'Luna Novias.jpg', 'Luna Novias.jpg'),
(46, 2, 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'ooooo', 'download (8).jpg', 'download (3).jpg'),
(47, 2, 'f', 'f', 'f', 'f', 'f', 'f', 'f', 'f', 'f', 'f', 'llll', 'download (7).jpg', 'Ariamo Wedding Dresses 2022 🤍.jpg'),
(48, 2, 'hhhhh', 'l', 'h', 'l', 'l', 'h', 'l', 'l', 'l', 'l', 'please!', 'dress13.jpg', 'download (5).jpg'),
(49, 2, 'e', 'q', 'q', 'q', 'q', 'q', 'q', 'q', 'q', 'qq', 'qqqqqqqq', 'Mirabel x Rebecca Schoneveld.jpg', 'dress9.jpg'),
(50, 2, '2', '2', '2', '2', '2', '2', '2', '2', '2', '2', 'jjjjjjjj', 'dress8.jpg', 'dress7.jpg'),
(51, 2, 'jjjjj', 'pppp', 'p', 'pp', 'p', 'p', 'p', 'p', 'ppp', 'p', 'oooooooooooooo', 'Luna Novias.jpg', 'download (7).jpg'),
(54, 2, '4', '4', '4', '4', '4', '4', '4', '4', '4', '4', 'qqqqqqqqqqqqq', 'Mermaid Wedding Dress BS-056, Cathedral Wedding Dress, Lace Wedding Dress, Ivory Wedding Dress_ - Etsy.jpg', 'Mermaid Wedding Dress BS-056, Cathedral Wedding Dress, Lace Wedding Dress, Ivory Wedding Dress_ - Etsy.jpg'),
(55, 2, 'q', 'q', 'q', 'qq', 'q', 'q', 'qq', 'q', 'q', 'qq', '123', 'front5.jpg', 'back5.jpg'),
(56, 32, 'ribbon', 'pearl', 'A-line', 'floor-length', 'white', 'V-shape', 'sleeveless', 'Yes', 'Yes', 'bac', 'Can we this order?', 'front4.jpg', 'back4.jpg'),
(57, 2, 'ribbon', 'preal', 'A-line', 'floor-length', 'white', 'V-shape', 'sleeveless', 'Yes', 'Yes', 'bac', 'can I?', 'front3.jpg', 'back3.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `uniqueorders`
--

CREATE TABLE `uniqueorders` (
  `Order_Id` int(11) NOT NULL,
  `User_Id` int(11) DEFAULT NULL,
  `Dress_Id` int(11) DEFAULT NULL,
  `Color` varchar(50) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `bust` decimal(10,2) DEFAULT NULL,
  `waist` decimal(10,2) DEFAULT NULL,
  `hips` decimal(10,2) DEFAULT NULL,
  `armhole` decimal(10,2) DEFAULT NULL,
  `shoulder` decimal(10,2) DEFAULT NULL,
  `arm_length` decimal(10,2) DEFAULT NULL,
  `biceps` decimal(10,2) DEFAULT NULL,
  `length` decimal(10,2) DEFAULT NULL,
  `OrderDate` date DEFAULT curdate(),
  `Order_Status` varchar(20) DEFAULT 'pending',
  `Price` int(200) NOT NULL,
  `frontImg` varchar(200) NOT NULL,
  `backImg` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `uniqueorders`
--

INSERT INTO `uniqueorders` (`Order_Id`, `User_Id`, `Dress_Id`, `Color`, `name`, `email`, `phone`, `address`, `city`, `bust`, `waist`, `hips`, `armhole`, `shoulder`, `arm_length`, `biceps`, `length`, `OrderDate`, `Order_Status`, `Price`, `frontImg`, `backImg`) VALUES
(32, 3, 38, '', 'honey222', 'honey@gmail.com', '09776637232', 'No2, Street 3rd, South Okkalapa', 'Taunggyi', 22.00, 22.00, 22.00, 22.00, 22.00, 22.00, 22.00, 22.00, '2024-03-10', 'Approved', 700000, 'Siren Damzel — DANY TABET.jpg', 'dress9.jpg'),
(33, 3, 39, '', 'honey', 'honey@gmail.com', '09776637232', 'No2, Street 3rd, South Okkalapa', 'Taunggyi', 44.00, 44.00, 44.00, 44.00, 44.00, 44.00, 44.00, 44.00, '2024-03-10', 'Approved', 8888888, 'dress13.jpg', 'Disney Fairy Tale Weddings Belle - Ivory.jpg'),
(34, 2, 40, '', 'Nyein', 'nyeinthu232@gmail.com', '09864345334', 'No504,Tagaung 6th street', 'Taunggyi', 33.12, 33.00, 33.00, 33.00, 33.00, 33.00, 33.11, 33.00, '2024-03-10', 'Approved', 300000, 'wave1 (1).png', 'wave1.png'),
(35, 2, 41, '', 'nyein thu', 'nyeinthu232@gmail.com', '09864345334', 'No504,Tagaung 6th street', 'Taunggyi', 33.12, 44.00, 33.00, 33.00, 33.00, 33.00, 33.00, 33.00, '2024-03-10', 'cancelled', 6000000, 'Elodie.jpg', 'Elodie.jpg'),
(36, 2, 250151, 'pink', 'nyein thu thu', 'nyeinthu232@gmail.com', '09864345334', 'No504,Tagaung 6th street', 'Taunggyi', 33.12, 33.00, 33.12, 33.12, 33.03, 33.00, 33.00, 33.00, '2024-03-11', 'Approved', 100000000, '', ''),
(37, 2, 250152, 'creamy', 'nyein thu5', 'nyeinthu232@gmail.com', '09864345334', 'No504,Tagaung 6th street', 'Taunggyi', 33.12, 33.00, 33.00, 33.00, 33.77, 33.00, 33.00, 33.00, '2024-03-11', 'Approved', 50000000, '', ''),
(38, 2, 250152, 'creamy', 'nyein thu5', 'nyeinthu232@gmail.com', '09864345334', 'No504,Tagaung 6th street', 'Taunggyi', 33.12, 33.00, 33.00, 33.00, 33.77, 33.00, 33.00, 33.00, '2024-03-11', 'Approved', 50000000, '', ''),
(39, 2, 250152, 'creamy', 'nyein thu5', 'nyeinthu232@gmail.com', '09864345334', 'No504,Tagaung 6th street', 'Taunggyi', 33.12, 33.00, 33.00, 33.00, 33.77, 33.00, 33.00, 33.00, '2024-03-11', 'Approved', 50000000, '', ''),
(40, 2, 250151, 'pink', 'nyein thu', 'nyeinthu232@gmail.com', '09864345334', 'No504,Tagaung 6th street', 'Yangon', 33.12, 33.00, 33.00, 33.00, 33.00, 33.00, 33.66, 33.00, '2024-03-11', 'Approved', 100000000, '', ''),
(41, 2, 250151, 'pink', 'nyein', 'nyeinthu232@gmail.com', '09864345334', 'No504,Tagaung 6th street', 'Taunggyi', 33.12, 33.00, 33.66, 33.00, 33.00, 33.00, 33.00, 33.00, '2024-03-11', 'Approved', 100000000, '', ''),
(42, 2, 42, '', 'nyein thu', 'nyeinthu232@gmail.com', '09864345334', 'No504,Tagaung 6th street', 'Taunggyi', 33.12, 33.00, 33.00, 22.00, 33.00, 33.00, 33.00, 33.00, '2024-03-11', 'Approved', 1000000, 'Berta Captures The Exquisite Beauty of the City of Rome.jpg', 'Elodie.jpg'),
(43, 2, 43, '', 'nyein thu', 'nyeinthu232@gmail.com', '09864345334', 'No504,Tagaung 6th street', 'Taunggyi', 33.12, 33.00, 33.00, 33.00, 33.00, 33.00, 33.00, 33.00, '2024-03-11', 'cancelled', 6000000, 'download (3).jpg', 'download (3).jpg'),
(44, 2, 44, '', 'nyeinyyyy', 'nyeinthu232@gmail.com', '09864345334', 'No504,Tagaung 6th street', 'Taunggyi', 33.12, 33.00, 33.00, 33.00, 33.00, 33.00, 33.00, 33.00, '2024-03-11', 'cancelled', 500000, 'Luna Novias.jpg', 'Luna Novias.jpg'),
(48, 2, 50, '', 'thu', 'nyeinthu232@gmail.com', '09864345334', 'No504,Tagaung 6th street', 'Taunggyi', 33.12, 33.00, 33.00, 33.00, 33.00, 33.00, 33.00, 33.00, '2024-03-11', 'cancelled', 1000000, 'dress8.jpg', 'dress7.jpg'),
(49, 2, 51, '', 'nyein thu', 'nyeinthu232@gmail.com', '09864345334', 'No504,Tagaung 6th street', 'Taunggyi', 33.12, 33.00, 33.00, 33.00, 33.00, 33.00, 33.00, 33.00, '2024-03-11', 'cancelled', 6000000, 'Luna Novias.jpg', 'download (7).jpg'),
(52, 2, 54, '', 'thu thu', 'nyeinthu232@gmail.com', '09864345334', 'No504,Tagaung 6th street', 'Taunggyi', 33.12, 33.00, 33.00, 33.00, 33.00, 33.00, 33.00, 33.00, '2024-03-11', 'cancelled', 800000, 'Mermaid Wedding Dress BS-056, Cathedral Wedding Dress, Lace Wedding Dress, Ivory Wedding Dress_ - Etsy.jpg', 'Mermaid Wedding Dress BS-056, Cathedral Wedding Dress, Lace Wedding Dress, Ivory Wedding Dress_ - Etsy.jpg'),
(54, 2, 250152, 'pink', 'nyein thu', 'nyeinthu232@gmail.com', '09864345334', 'No504,Tagaung 6th street', 'Taunggyi', 33.12, 33.00, 33.00, 33.00, 33.22, 33.11, 33.00, 33.00, '2024-03-11', 'Approved', 50000000, '', ''),
(55, 2, 55, '', 'nyein thu', 'nyeinthu232@gmail.com', '09864345334', 'No504,Tagaung 6th street', 'Taunggyi', 33.12, 33.00, 33.00, 33.00, 33.00, 33.00, 33.00, 33.00, '2024-03-11', 'Approved', 6000000, 'front5.jpg', 'back5.jpg'),
(56, 32, 250151, 'pink', 'Kyaw Kyaw', 'kyawzarniwin@gmail.com', '0987654321', 'No. 3, Rose street', 'Taunggyi', 36.00, 24.00, 35.00, 12.00, 37.00, 60.00, 25.00, 160.00, '2024-03-12', 'Approved', 100000000, '', ''),
(57, 32, 56, '', 'Kyaw Kyaw', 'kyawzarniwin@gmail.com', '0987654321', 'No. 3, Rose street', 'Taunggyi', 36.00, 24.00, 35.00, 12.00, 36.00, 60.00, 25.00, 160.00, '2024-03-12', 'cancelled', 1000000, 'front4.jpg', 'back4.jpg'),
(58, 2, 250151, 'pink', 'nyein thu', 'nyeinthu232@gmail.com', '09864345334', 'No504,Tagaung 6th street', 'Yangon', 35.11, 28.00, 37.00, 12.00, 37.00, 63.00, 25.00, 130.00, '2024-03-12', 'Approved', 100000000, '', ''),
(59, 2, 57, '', 'nyein thu', 'nyeinthu232@gmail.com', '09864345334', 'No504,Tagaung 6th street', 'Yangon', 35.00, 28.00, 37.00, 12.00, 37.00, 63.00, 25.00, 130.00, '2024-03-12', 'cancelled', 30000000, 'front3.jpg', 'back3.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `Phone_No` varchar(50) NOT NULL,
  `UserAddress` varchar(150) DEFAULT NULL,
  `City` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `UserPassword` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `Phone_No`, `UserAddress`, `City`, `email`, `UserPassword`) VALUES
(2, 'nyein thu', '09864345334', 'No504,Tagaung 6th street', 'Yangon', 'nyeinthu232@gmail.com', 'nyein'),
(23, 'Jue Jue', '0987656323', 'No. 500, Thida street', 'Yangon', 'juejue@gmail.com', 'juejue'),
(24, 'may may', '09876313214', 'No.302, Chanthar street', 'Taunggyi', 'may@gmail.com', 'maymay'),
(29, 'Su Su', '09222223423', 'No.800, Tagaung 3rd street', 'Yangon', 'susu@gmail.com', 'susu'),
(31, 'Yamin', '09765432185', 'No.777, YayayeQwin Quarter', 'Taunggyi', 'yamin@gmail.com', 'yamin'),
(32, 'Hnin Hnin', '0987654321', 'No. 3, Rose street', 'Taunggyi', 'hninhnin@gmail.com', 'kyawkyaw'),
(33, 'honey', '09876456232', 'No 500', 'Taunggyi', 'honey@gmail.com', 'honey');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `design`
--
ALTER TABLE `design`
  ADD PRIMARY KEY (`Product_Code`);

--
-- Indexes for table `designer`
--
ALTER TABLE `designer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `imagegallery`
--
ALTER TABLE `imagegallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `measurements`
--
ALTER TABLE `measurements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`PaymentID`);

--
-- Indexes for table `uniquedesign`
--
ALTER TABLE `uniquedesign`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `uniqueorders`
--
ALTER TABLE `uniqueorders`
  ADD PRIMARY KEY (`Order_Id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `imagegallery`
--
ALTER TABLE `imagegallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `measurements`
--
ALTER TABLE `measurements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `PaymentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `uniquedesign`
--
ALTER TABLE `uniquedesign`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `uniqueorders`
--
ALTER TABLE `uniqueorders`
  MODIFY `Order_Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `measurements`
--
ALTER TABLE `measurements`
  ADD CONSTRAINT `measurements_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
