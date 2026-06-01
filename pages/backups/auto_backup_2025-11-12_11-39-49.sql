-- Database Auto Backup
-- Generated: 2025-11-12 11:39:49
-- System: Spot777Cafe v1.0
-- Type: Weekly Auto Backup
-- Database: dbspot777coffee
SET FOREIGN_KEY_CHECKS=0;

--
-- Table structure for table `backup_history`
--
DROP TABLE IF EXISTS `backup_history`;
CREATE TABLE `backup_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `backup_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_size` varchar(50) NOT NULL,
  `backup_type` enum('manual','auto','export') NOT NULL,
  `status` enum('success','failed','warning') NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `backup_history_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `employee` (`employee_id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `backup_history`
--
INSERT INTO `backup_history` VALUES
('14','Restore: backup_2025-10-24_23-29-09.sql','../backups/uploads/restore_2025-10-24_23-29-28_68fbefb872ec4.sql','462.34 KB','','success','54','2025-10-25 05:29:30'),
('16','Restore: backup_2025-10-24_23-32-51.sql','../backups/uploads/restore_2025-10-24_23-33-10_68fbf0963d4ba.sql','462.60 KB','','success','54','2025-10-25 05:33:12'),
('17','Restore: backup_2025-10-26_14-47-54.sql','../backups/uploads/restore_2025-10-26_14-50-58_68fe274215ef4.sql','484.35 KB','','success','54','2025-10-26 21:50:59');

--
-- Table structure for table `category`
--
DROP TABLE IF EXISTS `category`;
CREATE TABLE `category` (
  `category_id` int(5) NOT NULL AUTO_INCREMENT,
  `category` varchar(127) NOT NULL,
  `status` int(1) NOT NULL,
  PRIMARY KEY (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--
INSERT INTO `category` VALUES
('1','Cold Drinks','0'),
('2','Hot Drinks','0'),
('3','Desserts','0'),
('4','Fastfood Menu','0'),
('5','Pasta Menu','0'),
('6','Food Menu','0');

--
-- Table structure for table `discount`
--
DROP TABLE IF EXISTS `discount`;
CREATE TABLE `discount` (
  `discount_id` int(20) NOT NULL AUTO_INCREMENT,
  `disc_name` varchar(128) NOT NULL,
  `discount_rate` int(5) NOT NULL DEFAULT 0,
  `status` int(1) NOT NULL DEFAULT 1,
  `isActive` int(1) NOT NULL DEFAULT 1,
  `isDeleted` int(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`discount_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `discount`
--
INSERT INTO `discount` VALUES
('2','Senior Citizen','10','1','1','0');

--
-- Table structure for table `discount_verifications`
--
DROP TABLE IF EXISTS `discount_verifications`;
CREATE TABLE `discount_verifications` (
  `verification_id` int(11) NOT NULL AUTO_INCREMENT,
  `transaction_id` varchar(128) NOT NULL,
  `discount_type` varchar(50) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `id_number` varchar(100) NOT NULL,
  `osca_number` varchar(100) DEFAULT NULL,
  `booklet_number` varchar(100) DEFAULT NULL,
  `verified_by` int(11) NOT NULL,
  `verification_date` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`verification_id`),
  KEY `transaction_id` (`transaction_id`),
  KEY `verified_by` (`verified_by`),
  CONSTRAINT `discount_verifications_ibfk_1` FOREIGN KEY (`verified_by`) REFERENCES `employee` (`employee_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `discount_verifications`
--
INSERT INTO `discount_verifications` VALUES
('1','251105-055952','seniorcitizendiscount','Lola bashang','842632','','','71','2025-11-06 06:00:19'),
('2','251105-060055','pwddiscount','Nico','8953623','','','71','2025-11-06 06:01:46'),
('3','251105-060201','pwddiscount','Bruce Wayne','9746223','','','71','2025-11-06 06:04:56'),
('4','251105-073015','pwddiscount','dwadwa','3213213',NULL,NULL,'71','2025-11-06 07:30:27'),
('5','251105-073046','pwddiscount','dwadwa','312321312',NULL,NULL,'71','2025-11-06 07:30:53');

--
-- Table structure for table `employee`
--
DROP TABLE IF EXISTS `employee`;
CREATE TABLE `employee` (
  `employee_id` int(10) NOT NULL AUTO_INCREMENT,
  `image_path` text DEFAULT NULL,
  `fname` varchar(127) NOT NULL,
  `lname` varchar(127) NOT NULL,
  `birthdate` date NOT NULL,
  `phone_number` varchar(100) NOT NULL,
  `user_name` varchar(127) NOT NULL,
  `pass_word` varchar(127) NOT NULL,
  `roleID` int(3) NOT NULL,
  `isActive` int(3) NOT NULL DEFAULT 1,
  `isDeleted` int(3) DEFAULT 0,
  `status` int(1) DEFAULT NULL,
  PRIMARY KEY (`employee_id`)
) ENGINE=InnoDB AUTO_INCREMENT=76 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee`
--
INSERT INTO `employee` VALUES
('54','67f6954243472.jpg','Nathaniel','Custodio','2025-10-21','09472382322','admin','7c4a8d09ca3762af61e59520943dc26494f8941b','1','1','0','1'),
('55','67f6957a9d3e2.jpg','Jodhea','Falcontinin','2005-04-15','09327362362','Jodhea','f5a27ca5c3a3e4a522114c71e215bd92865ec21c','2','1','0','1'),
('64','67ef7cd1cc78a.png','Nathaniel','Falcontinin','2025-10-16','0','cashier','cec5c3acf88e20ab1b89f28a5baf4939ed7ffde4','2','1','0','1'),
('65','67f69e9f2014c.jpg','Emma','Myers','0000-00-00','09373527382','Myers','','2','1','0','1'),
('66','68167a5dd9cb3.jpg','Natalie','Damo','2025-10-14','09499374690','Natalie123','151bb29de8077daa216769ab856c8c5c2adde0ea','2','1','0','1'),
('70',NULL,'Nathaniel','Custodio','0000-00-00','0','123','40bd001563085fc35165329ea1ff5c5ecbdbbeef','1','0','1','1'),
('71',NULL,'Diana','Jacobs','2024-05-27','09362365261','admin123','64798a0a3f96afba8f94f2e5c1bfc649e56fd250','2','1','0','1'),
('75','68f10faf839ac.png','Testing','Testing','2025-10-01','09326362223','Testing','c44ef0ac9d6c00bc9dc06ae63de70db0ab91180d','1','1','0','1');

--
-- Table structure for table `gender`
--
DROP TABLE IF EXISTS `gender`;
CREATE TABLE `gender` (
  `gender_id` int(5) NOT NULL AUTO_INCREMENT,
  `gender` varchar(127) NOT NULL,
  PRIMARY KEY (`gender_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gender`
--
INSERT INTO `gender` VALUES
('1','Male'),
('2','Female');

--
-- Table structure for table `ingredient_logs`
--
DROP TABLE IF EXISTS `ingredient_logs`;
CREATE TABLE `ingredient_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ingredient_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `action` enum('add','subtract','set') NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `old_stock` decimal(10,2) NOT NULL,
  `new_stock` decimal(10,2) NOT NULL,
  `log_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `reason` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ingredient_id` (`ingredient_id`),
  KEY `employee_id` (`employee_id`)
) ENGINE=InnoDB AUTO_INCREMENT=95 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ingredient_logs`
--
INSERT INTO `ingredient_logs` VALUES
('1','8','54','add','5.00','0.00','0.00','2025-10-14 15:29:00','Received from Purchase Order PO-0001'),
('2','8','54','add','1.00','0.00','0.00','2025-10-14 15:49:44','Received from Purchase Order PO-0001'),
('3','8','54','add','3.00','0.00','0.00','2025-10-14 15:50:01','Received from Purchase Order PO-0001'),
('4','8','54','add','4.00','0.00','0.00','2025-10-14 15:50:17','Received from Purchase Order PO-0001'),
('5','6','54','add','2.00','0.00','0.00','2025-10-15 02:06:13','Received from Purchase Order PO-0002'),
('6','8','54','add','2.00','23.00','25.00','2025-10-15 02:21:50','Received from Purchase Order PO-0003'),
('7','8','54','add','1.00','25.00','26.00','2025-10-15 02:32:11','Received from Purchase Order PO-0004'),
('8','3','54','add','100.00','50.00','150.00','2025-10-15 02:34:26','Received from Purchase Order PO-0005'),
('9','4','54','add','3.00','50.00','53.00','2025-10-15 02:57:57','Received from Purchase Order PO-0006'),
('10','1','54','add','2.00','25.00','27.00','2025-10-15 03:29:11','Received from Purchase Order PO-0007'),
('11','6','54','add','150.00','12.00','162.00','2025-10-15 03:29:11','Received from Purchase Order PO-0007'),
('12','2','54','add','1.00','55.00','56.00','2025-10-14 17:52:50','Received from Purchase Order PO-0008'),
('13','6','54','add','50.00','162.00','212.00','2025-10-16 03:33:01','Received from Purchase Order PO-0009'),
('14','6','54','add','50.00','212.00','262.00','2025-10-16 03:33:16','Received from Purchase Order PO-0009'),
('15','6','54','subtract','1.00','252.00','251.00','2025-10-16 04:35:12','Consumed for product sale (Product ID: 5, Qty: 1)'),
('16','4','54','subtract','6.00','750.00','744.00','2025-10-16 04:35:12','Consumed for product sale (Product ID: 5, Qty: 1)'),
('17','6','54','subtract','50.00','251.00','201.00','2025-10-16 04:47:19','Consumed for product sale (Product ID: 5, Qty: 1)'),
('18','8','54','subtract','26.00','3452.00','3426.00','2025-10-16 04:47:19','Consumed for product sale (Product ID: 5, Qty: 1)'),
('19','3','54','subtract','1.00','100.00','99.00','2025-10-16 05:28:34','Consumed for product sale (Product ID: 13, Qty: 1)'),
('20','4','54','subtract','4.00','744.00','740.00','2025-10-16 05:28:34','Consumed for product sale (Product ID: 13, Qty: 1)'),
('21','5','75','add','1.00','30.00','31.00','2025-10-16 13:35:35','Received from Purchase Order PO-0010'),
('22','5','75','add','1.00','31.00','32.00','2025-10-16 13:35:53','Received from Purchase Order PO-0010'),
('23','4','54','add','1.00','53.00','54.00','2025-10-16 17:33:28','Received from Purchase Order PO-0011'),
('24','4','54','add','1.00','54.00','55.00','2025-10-16 17:33:34','Received from Purchase Order PO-0011'),
('25','8','54','subtract','26.00','3426.00','3400.00','2025-10-16 17:36:28','Consumed for product sale (Product ID: 5, Qty: 1)'),
('26','6','54','subtract','1.00','201.00','200.00','2025-10-16 17:36:28','Consumed for product sale (Product ID: 5, Qty: 1)'),
('27','6','54','add','50.00','262.00','312.00','2025-10-16 22:49:47','Received from Purchase Order PO-0012'),
('28','6','54','add','50.00','312.00','362.00','2025-10-16 22:50:14','Received from Purchase Order PO-0012'),
('29','6','54','add','50.00','362.00','412.00','2025-10-16 22:52:21','Received from Purchase Order PO-0013'),
('30','8','54','subtract','26.00','3400.00','3374.00','2025-10-16 22:58:48','Consumed for product sale (Product ID: 5, Qty: 1)'),
('31','6','54','subtract','1.00','350.00','349.00','2025-10-16 22:58:48','Consumed for product sale (Product ID: 5, Qty: 1)'),
('32','4','54','subtract','5.40','1240.00','1234.60','2025-10-16 22:58:48','Consumed for product sale (Product ID: 6, Qty: 1)'),
('33','4','54','subtract','5.40','1234.60','1229.20','2025-10-16 23:01:51','Consumed for product sale (Product ID: 6, Qty: 1)'),
('34','8','54','subtract','26.00','3374.00','3348.00','2025-10-16 23:13:23','Consumed for product sale (Product ID: 5, Qty: 1)'),
('35','6','54','subtract','1.00','349.00','348.00','2025-10-16 23:13:23','Consumed for product sale (Product ID: 5, Qty: 1)'),
('36','4','54','subtract','16.20','1229.20','1213.00','2025-10-16 23:13:23','Consumed for product sale (Product ID: 6, Qty: 3)'),
('37','8','54','subtract','26.00','3348.00','3322.00','2025-10-16 23:42:25','Consumed for product sale (Product ID: 5, Qty: 1)'),
('38','6','54','subtract','1.00','348.00','347.00','2025-10-16 23:42:25','Consumed for product sale (Product ID: 5, Qty: 1)'),
('39','4','54','subtract','5.40','1213.00','1207.60','2025-10-16 23:43:09','Consumed for product sale (Product ID: 6, Qty: 1)'),
('40','6','54','add','50.00','412.00','462.00','2025-10-17 00:04:09','Received from Purchase Order PO-0014'),
('41','6','54','add','50.00','462.00','512.00','2025-10-17 00:04:24','Received from Purchase Order PO-0014'),
('42','8','54','subtract','78.00','3322.00','3244.00','2025-10-17 00:08:01','Consumed for product sale (Product ID: 5, Qty: 3)'),
('43','6','54','subtract','3.00','447.00','444.00','2025-10-17 00:08:01','Consumed for product sale (Product ID: 5, Qty: 3)'),
('44','4','54','subtract','5.40','1207.60','1202.20','2025-10-24 01:57:53','Consumed for product sale (Product ID: 6, Qty: 1)'),
('45','8','54','subtract','26.00','3244.00','3218.00','2025-10-24 01:57:53','Consumed for product sale (Product ID: 5, Qty: 1)'),
('46','6','54','subtract','1.00','444.00','443.00','2025-10-24 01:57:53','Consumed for product sale (Product ID: 5, Qty: 1)'),
('47','8','54','subtract','26.00','3218.00','3192.00','2025-10-24 02:02:32','Consumed for product sale (Product ID: 5, Qty: 1)'),
('48','6','54','subtract','1.00','443.00','442.00','2025-10-24 02:02:32','Consumed for product sale (Product ID: 5, Qty: 1)'),
('49','8','54','subtract','26.00','3192.00','3166.00','2025-10-24 02:02:32','Consumed for product sale (Product ID: 5, Qty: 1)'),
('50','6','54','subtract','1.00','442.00','441.00','2025-10-24 02:02:32','Consumed for product sale (Product ID: 5, Qty: 1)'),
('51','8','54','subtract','26.00','3166.00','3140.00','2025-10-24 02:28:33','Consumed for product sale (Product ID: 5, Qty: 1)'),
('52','6','54','subtract','1.00','441.00','440.00','2025-10-24 02:28:33','Consumed for product sale (Product ID: 5, Qty: 1)'),
('53','8','54','subtract','26.00','3140.00','3114.00','2025-10-24 02:40:46','Consumed for product sale (Product ID: 5, Qty: 1)'),
('54','6','54','subtract','1.00','440.00','439.00','2025-10-24 02:40:46','Consumed for product sale (Product ID: 5, Qty: 1)'),
('55','8','54','subtract','26.00','3114.00','3088.00','2025-10-24 15:42:59','Consumed for product sale (Product ID: 5, Qty: 1)'),
('56','6','54','subtract','1.00','439.00','438.00','2025-10-24 15:42:59','Consumed for product sale (Product ID: 5, Qty: 1)'),
('57','4','54','subtract','5.40','1202.20','1196.80','2025-10-24 15:42:59','Consumed for product sale (Product ID: 6, Qty: 1)'),
('58','3','54','subtract','4.00','99.00','95.00','2025-10-24 15:45:27','Consumed for product sale (Product ID: 13, Qty: 4)'),
('59','4','54','subtract','16.00','1196.80','1180.80','2025-10-24 15:45:27','Consumed for product sale (Product ID: 13, Qty: 4)'),
('60','8','54','subtract','8.00','3088.00','3080.00','2025-10-24 15:45:27','Consumed for product sale (Product ID: 13, Qty: 4)'),
('61','4','54','subtract','5.40','1180.80','1175.40','2025-10-25 00:10:29','Consumed for product sale (Product ID: 6, Qty: 1)'),
('62','4','54','subtract','5.40','1175.40','1170.00','2025-10-25 00:29:21','Consumed for product sale (Product ID: 6, Qty: 1)'),
('63','4','54','subtract','5.40','1170.00','1164.60','2025-10-25 01:29:08','Consumed for product sale (Product ID: 6, Qty: 1)'),
('64','4','54','subtract','5.40','1164.60','1159.20','2025-10-25 01:30:13','Consumed for product sale (Product ID: 6, Qty: 1)'),
('65','8','54','subtract','26.00','3080.00','3054.00','2025-10-25 01:30:13','Consumed for product sale (Product ID: 5, Qty: 1)'),
('66','6','54','subtract','1.00','438.00','437.00','2025-10-25 01:30:13','Consumed for product sale (Product ID: 5, Qty: 1)'),
('67','8','54','subtract','26.00','3054.00','3028.00','2025-10-25 01:39:06','Consumed for product sale (Product ID: 5, Qty: 1)'),
('68','6','54','subtract','1.00','437.00','436.00','2025-10-25 01:39:06','Consumed for product sale (Product ID: 5, Qty: 1)'),
('69','4','54','subtract','5.40','1159.20','1153.80','2025-10-25 02:14:52','Consumed for product sale (Product ID: 6, Qty: 1)'),
('70','8','54','subtract','26.00','3028.00','3002.00','2025-10-25 05:12:14','Consumed for product sale (Product ID: 5, Qty: 1)'),
('71','6','54','subtract','1.00','436.00','435.00','2025-10-25 05:12:14','Consumed for product sale (Product ID: 5, Qty: 1)'),
('72','8','54','subtract','26.00','3002.00','2976.00','2025-10-25 05:12:14','Consumed for product sale (Product ID: 5, Qty: 1)'),
('73','6','54','subtract','1.00','435.00','434.00','2025-10-25 05:12:14','Consumed for product sale (Product ID: 5, Qty: 1)'),
('74','4','54','subtract','5.40','1153.80','1148.40','2025-10-25 10:53:23','Consumed for product sale (Product ID: 6, Qty: 1)'),
('75','8','54','subtract','26.00','2976.00','2950.00','2025-10-25 10:53:23','Consumed for product sale (Product ID: 5, Qty: 1)'),
('76','6','54','subtract','1.00','434.00','433.00','2025-10-25 10:53:23','Consumed for product sale (Product ID: 5, Qty: 1)'),
('77','8','54','subtract','26.00','2950.00','2924.00','2025-10-25 10:53:35','Consumed for product sale (Product ID: 5, Qty: 1)'),
('78','6','54','subtract','1.00','433.00','432.00','2025-10-25 10:53:35','Consumed for product sale (Product ID: 5, Qty: 1)'),
('79','4','54','subtract','5.40','1148.40','1143.00','2025-10-25 10:53:35','Consumed for product sale (Product ID: 6, Qty: 1)'),
('80','8','54','subtract','26.00','2924.00','2898.00','2025-10-25 11:30:54','Consumed for product sale (Product ID: 5, Qty: 1)'),
('81','6','54','subtract','1.00','432.00','431.00','2025-10-25 11:30:54','Consumed for product sale (Product ID: 5, Qty: 1)'),
('82','4','54','subtract','5.40','1143.00','1137.60','2025-10-25 11:30:54','Consumed for product sale (Product ID: 6, Qty: 1)'),
('83','8','54','subtract','26.00','2898.00','2872.00','2025-10-25 12:23:01','Consumed for product sale (Product ID: 5, Qty: 1)'),
('84','6','54','subtract','1.00','431.00','430.00','2025-10-25 12:23:01','Consumed for product sale (Product ID: 5, Qty: 1)'),
('85','3','54','add','50.00','150.00','200.00','2025-10-26 21:30:11','Received from Purchase Order PO-0015'),
('86','3','54','add','100.00','200.00','300.00','2025-10-26 21:30:23','Received from Purchase Order PO-0015'),
('87','8','54','subtract','26.00','2872.00','2846.00','2025-10-26 21:35:49','Consumed for product sale (Product ID: 5, Qty: 1)'),
('88','6','54','subtract','1.00','430.00','429.00','2025-10-26 21:35:49','Consumed for product sale (Product ID: 5, Qty: 1)'),
('89','8','54','subtract','26.00','2846.00','2820.00','2025-10-26 21:35:49','Consumed for product sale (Product ID: 5, Qty: 1)'),
('90','6','54','subtract','1.00','429.00','428.00','2025-10-26 21:35:49','Consumed for product sale (Product ID: 5, Qty: 1)'),
('91','8','54','subtract','26.00','2820.00','2794.00','2025-10-26 21:38:52','Consumed for product sale (Product ID: 5, Qty: 1)'),
('92','6','54','subtract','1.00','428.00','427.00','2025-10-26 21:38:52','Consumed for product sale (Product ID: 5, Qty: 1)'),
('93','8','55','subtract','26.00','2794.00','2768.00','2025-10-26 21:59:57','Consumed for product sale (Product ID: 5, Qty: 1)'),
('94','6','55','subtract','1.00','427.00','426.00','2025-10-26 21:59:57','Consumed for product sale (Product ID: 5, Qty: 1)');

--
-- Table structure for table `ingredient_units`
--
DROP TABLE IF EXISTS `ingredient_units`;
CREATE TABLE `ingredient_units` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `unit_name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_unit` (`unit_name`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ingredient_units`
--
INSERT INTO `ingredient_units` VALUES
('9','cup'),
('2','Gram'),
('7','Kilogram'),
('10','Liters'),
('3','ml'),
('6','Ounce'),
('1','Pc/s'),
('8','teaspoon');

--
-- Table structure for table `ingredients`
--
DROP TABLE IF EXISTS `ingredients`;
CREATE TABLE `ingredients` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `unit` varchar(50) NOT NULL,
  `current_stock` int(128) DEFAULT 0,
  `total_volume` decimal(10,2) DEFAULT 0.00,
  `description` text DEFAULT NULL,
  `cost` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_bundled` tinyint(1) DEFAULT 0,
  `pieces_per_bundle` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ingredients`
--
INSERT INTO `ingredients` VALUES
('1','Milk','3','27','400.00','','130.00','2025-07-14 13:59:22','0','1'),
('2','Syrups','3','56','120.00','','150.00','2025-07-14 14:03:09','0','1'),
('3','Cup','1','300','245.00','','90.00','2025-09-08 13:38:13','0','1'),
('4','Coffee Bean','2','55','1137.60','','8.00','2025-09-08 13:38:50','0','1'),
('5','Whipped Cream','3','32','500.00','','200.00','2025-09-12 02:14:28','0','1'),
('6','Cup (large)','1','512','426.00','','130.00','2025-09-15 13:48:10','0','1'),
('8','Cacao','2','26','2768.00','','10.00','2025-10-11 11:12:53','0','1');

--
-- Table structure for table `inventory_logs`
--
DROP TABLE IF EXISTS `inventory_logs`;
CREATE TABLE `inventory_logs` (
  `log_id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `action_type` enum('add','deduct','adjust','initial','expired') NOT NULL,
  `quantity_change` int(11) NOT NULL,
  `previous_quantity` int(11) NOT NULL,
  `new_quantity` int(11) NOT NULL,
  `reason` text DEFAULT NULL,
  `log_date` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`log_id`),
  KEY `product_id` (`product_id`),
  KEY `employee_id` (`employee_id`),
  CONSTRAINT `inventory_logs_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`),
  CONSTRAINT `inventory_logs_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `employee` (`employee_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory_logs`
--
INSERT INTO `inventory_logs` VALUES
('1','27','66','add','10','20','30','','2025-09-12 09:22:58'),
('2','52','66','add','20','56','76','','2025-09-12 09:29:09'),
('3','16','66','add','10','0','10','','2025-09-12 09:40:08'),
('4','49','66','add','10','0','10','','2025-09-12 09:43:11'),
('5','17','66','add','20','0','20','','2025-09-12 09:43:37');

--
-- Table structure for table `mem_renew`
--
DROP TABLE IF EXISTS `mem_renew`;
CREATE TABLE `mem_renew` (
  `id` int(1) NOT NULL AUTO_INCREMENT,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mem_renew`
--
INSERT INTO `mem_renew` VALUES
('1','300.00');

--
-- Table structure for table `memberdiscount`
--
DROP TABLE IF EXISTS `memberdiscount`;
CREATE TABLE `memberdiscount` (
  `discount_id` int(1) NOT NULL AUTO_INCREMENT,
  `discount` int(10) NOT NULL,
  PRIMARY KEY (`discount_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `memberdiscount`
--
INSERT INTO `memberdiscount` VALUES
('1','7');

--
-- Table structure for table `memberprice`
--
DROP TABLE IF EXISTS `memberprice`;
CREATE TABLE `memberprice` (
  `price_id` int(11) NOT NULL AUTO_INCREMENT,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`price_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `memberprice`
--
INSERT INTO `memberprice` VALUES
('1','500.00');

--
-- Table structure for table `membership`
--
DROP TABLE IF EXISTS `membership`;
CREATE TABLE `membership` (
  `members_id` int(5) NOT NULL AUTO_INCREMENT,
  `fname` varchar(127) NOT NULL,
  `lname` varchar(127) NOT NULL,
  `email` varchar(127) NOT NULL,
  `gender_id` int(1) NOT NULL,
  `birthdate` date NOT NULL,
  `rfid_code` text NOT NULL,
  `createdIn` date NOT NULL,
  `validityFrom` date NOT NULL,
  `validityPeriod` date NOT NULL,
  `balance` int(10) NOT NULL DEFAULT 0,
  `isActive` int(3) NOT NULL DEFAULT 1,
  `isDeleted` int(3) NOT NULL DEFAULT 0,
  PRIMARY KEY (`members_id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `membership`
--
INSERT INTO `membership` VALUES
('1','Lady Joy','Porras','lj@gmail.com','2','2025-04-03','0398859347','2025-04-20','0000-00-00','2026-04-30','4898','1','0'),
('2','Nathaniel','Custodio','nathaniel@gmail.com','1','2025-04-16','12312314541331','2025-04-20','0000-00-00','2026-04-20','1000','0','1'),
('3','Jodhea','Falcontinin','Jeyde@gmail.com','2','2025-04-20','1231231454133132','2025-04-25','0000-00-00','2025-04-25','0','1','0'),
('4','Lj','Skye','porras@gmail.com','2','2025-05-02','0398859347','2025-05-08','0000-00-00','2025-05-30','0','0','1'),
('5','Nathaniel','Custodio','custodio@gmail.com','1','2025-04-16','0617999507','2025-05-02','2025-10-16','2026-10-16','35','1','0'),
('6','Dwadwa','Dwadwad','dawdwad@gmail.com','2','2313-03-13','dadadwadwad','2025-05-06','0000-00-00','2025-05-07','0','0','1'),
('7','Asdeqeq','Ggfrfesf','grsfgees@gmai.com','1','8299-03-07','dwadaw3123','2025-05-02','0000-00-00','2025-05-22','0','0','1'),
('8','Nathaniel','Custodio','custodio.nathaniel.cadayona@gmail.com','1','2003-08-03','44342323','2025-05-02','0000-00-00','2025-05-29','0','1','0'),
('9','LadyJoydwadwadwad','Dwadwa','nathanieldodong123@gmail.com','2','2025-05-03','dwadawdwad331312','2025-05-19','0000-00-00','2025-05-19','0','0','1'),
('10','Nathaniel','Custodio','dwadawdaw@gmail.com','1','2025-05-07','23131','2025-05-29','0000-00-00','2025-05-31','0','0','1'),
('11','Nathaniel','Custodio','dwadadaw123@gmail.com','1','2025-05-07','d1313123','2025-04-29','0000-00-00','2025-05-23','0','0','1'),
('12','Nathaniel','Custodio','dwadawdaw231@gmail.com','2','2025-06-04','1231312','2025-05-08','2025-05-08','2026-05-08','0','0','1'),
('13','Nathaniel','Dadawdawq','dwadawdaw@gmai.com','1','2003-08-03','123131312312','2025-05-08','2025-05-08','2026-05-08','0','0','1'),
('14','Dwa','Dwadawdaw','dwaddwad123@gmail.com','2','2025-02-25','3123131212','2025-05-08','2025-05-08','2026-05-08','0','0','1'),
('15','Nathaniel','Custodio','dwadawdawd@gmail.com','2','2025-05-09','2313131231312312','2025-05-08','2025-05-08','2026-05-08','0','0','1'),
('16','Nathaniel','Damodwad','wadawdaw@gmail.com','2','2025-05-09','32312312','2025-05-08','2025-05-08','2026-05-08','0','0','1'),
('17','Nathaniel','Dwadawdwa','12345@gamil.com','2','2025-05-23','65341232','2025-05-08','2025-05-08','2026-05-08','0','0','1'),
('18','Lj','Porras','dwadwadwadaw@g.com','2','2004-07-07','312312312312','2025-05-09','2025-05-09','2026-05-09','0','1','0'),
('19','Brim','Stone','Brimstone@gmail.com','1','2012-02-15','312321131254543543','2025-09-29','2025-09-29','2026-09-29','0','1','0'),
('20','Angela','Quilondrino','Angela@gmail.com','2','1996-04-21','08492323232','2025-10-11','2025-10-11','2026-10-11','0','1','0'),
('21','Juan','Cruz','Cruz123@gmail.com','1','2003-03-13','312321321','2025-10-16','2025-10-16','2026-10-16','0','1','0'),
('22','Testing','Testing','Testing@gmail.com','1','2003-02-25','312312321321','2025-10-26','2025-10-26','2026-10-26','0','1','0');

--
-- Table structure for table `membership_loads`
--
DROP TABLE IF EXISTS `membership_loads`;
CREATE TABLE `membership_loads` (
  `load_id` int(11) NOT NULL AUTO_INCREMENT,
  `members_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `loaded_by` int(11) NOT NULL,
  `load_date` datetime NOT NULL,
  PRIMARY KEY (`load_id`),
  KEY `members_id` (`members_id`),
  KEY `loaded_by` (`loaded_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Table structure for table `membership_renewals`
--
DROP TABLE IF EXISTS `membership_renewals`;
CREATE TABLE `membership_renewals` (
  `renewal_id` int(11) NOT NULL AUTO_INCREMENT,
  `transaction_id` int(11) DEFAULT NULL,
  `members_id` int(5) NOT NULL,
  `renewal_date` datetime NOT NULL,
  `renewal_fee` decimal(10,2) NOT NULL,
  `old_expiry` date DEFAULT NULL,
  `new_expiry` date NOT NULL,
  `processed_by` int(10) NOT NULL,
  `isDeleted` int(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`renewal_id`),
  KEY `members_id` (`members_id`),
  KEY `processed_by` (`processed_by`),
  KEY `transaction_id` (`transaction_id`),
  CONSTRAINT `membership_renewals_ibfk_1` FOREIGN KEY (`members_id`) REFERENCES `membership` (`members_id`),
  CONSTRAINT `membership_renewals_ibfk_2` FOREIGN KEY (`processed_by`) REFERENCES `employee` (`employee_id`),
  CONSTRAINT `membership_renewals_ibfk_3` FOREIGN KEY (`transaction_id`) REFERENCES `transactiontb` (`transact_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `membership_renewals`
--
INSERT INTO `membership_renewals` VALUES
('1',NULL,'1','2025-11-11 16:26:19','300.00','2026-11-05','2026-11-11','71','0','2025-11-11 16:26:19'),
('2',NULL,'3','2025-11-11 16:33:07','300.00','2025-04-25','2026-11-11','71','0','2025-11-11 16:33:07');

--
-- Table structure for table `membershiptb`
--
DROP TABLE IF EXISTS `membershiptb`;
CREATE TABLE `membershiptb` (
  `members_id` int(5) NOT NULL AUTO_INCREMENT,
  `fname` varchar(127) NOT NULL,
  `lname` varchar(127) NOT NULL,
  `email` varchar(127) NOT NULL,
  `rfid_code` varbinary(127) NOT NULL,
  PRIMARY KEY (`members_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Table structure for table `payment_details`
--
DROP TABLE IF EXISTS `payment_details`;
CREATE TABLE `payment_details` (
  `payment_id` int(11) NOT NULL AUTO_INCREMENT,
  `transaction_id` int(11) NOT NULL,
  `payment_method` varchar(20) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `reference_number` varchar(50) DEFAULT NULL,
  `change_amount` decimal(10,2) DEFAULT 0.00,
  PRIMARY KEY (`payment_id`),
  KEY `transaction_id` (`transaction_id`),
  CONSTRAINT `payment_details_ibfk_1` FOREIGN KEY (`transaction_id`) REFERENCES `transactiontb` (`transact_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=284 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_details`
--
INSERT INTO `payment_details` VALUES
('2','186','membership','234.36','0398859347','0.00'),
('3','188','membership','234.36','0398859347','0.00'),
('4','189','cash','114.58',NULL,'0.00'),
('5','190','membership','114.58','0398859347','0.00'),
('6','191','membership','252.00','0398859347','0.00'),
('7','192','membership','252.00','0398859347','0.00'),
('8','193','cash','252.00',NULL,'0.00'),
('9','194','cash','300.00',NULL,'48.00'),
('10','195','cash','300.00',NULL,'60.43'),
('11','196','membership','240.00','0617999507','0.00'),
('12','197','cash','700.00',NULL,'95.20'),
('13','198','cash','450.00',NULL,'18.80'),
('14','199','cash','200.00',NULL,'16.00'),
('15','200','cash','300.00',NULL,'42.40'),
('16','201','membership','240.00','0617999507','0.00'),
('17','202','membership','375.00','0398859347','0.00'),
('18','203','cash','200.00',NULL,'0.00'),
('19','204','cash','10.00',NULL,'0.00'),
('20','205','membership','250.00','0398859347','0.00'),
('21','206','cash','200.00',NULL,'16.00'),
('22','207','cash','40.00',NULL,'0.00'),
('23','207','membership','200.00','0398859347','0.00'),
('24','208','cash','200.00',NULL,'0.00'),
('25','208','membership','20.00','0398859347','0.00'),
('26','209','cash','2.00',NULL,'0.00'),
('27','209','membership','200.00','0398859347','0.00'),
('28','210','membership','240.00','0398859347','0.00'),
('29','211','cash','202.00',NULL,'0.40'),
('30','212','cash','300.00',NULL,'60.43'),
('31','212','membership','10.00','0398859347','0.00'),
('32','213','cash','230.00',NULL,'0.00'),
('33','213','membership','10.00','0398859347','0.00'),
('34','214','cash','300.00',NULL,'42.40'),
('35','215','membership','146.00','0398859347','0.00'),
('36','216','gcash','40.00','31231231231','0.00'),
('37','216','membership','200.00','0398859347','0.00'),
('38','217','cash','200.00',NULL,'0.00'),
('39','217','membership','200.00','0398859347','0.00'),
('40','218','cash','404.00',NULL,'0.80'),
('41','219','cash','300.00',NULL,'42.40'),
('42','220','cash','404.00',NULL,'0.80'),
('53','221','cash','404.00',NULL,'0.80'),
('54','222','cash','200.00',NULL,'0.00'),
('55','222','membership','35.00','0398859347','0.00'),
('56','223','cash','205.19',NULL,'0.00'),
('57','223','membership','50.00','0398859347','0.00'),
('58','225','cash','56.00',NULL,'0.00'),
('59','225','membership','200.00','0398859347','0.00'),
('60','226','cash','300.00',NULL,'42.40'),
('61','227','cash','140.00',NULL,'0.00'),
('62','228','cash','300.00',NULL,'25.60'),
('63','229','cash','38.00',NULL,'0.00'),
('64','229','membership','400.00','0398859347','0.00'),
('65','230','gcash','244.00','9784231231','0.00'),
('66','231','cash','300.00',NULL,'25.60'),
('67','232','cash','300.00',NULL,'14.40'),
('68','233','cash','75.00',NULL,'0.00'),
('69','233','membership','300.00','0398859347','0.00'),
('70','224','gcash','274.40','234567890','0.00'),
('71','162','cash','130.00',NULL,'1.20'),
('72','234','membership','417.00','0398859347','0.00'),
('73','235','cash','571.20',NULL,'0.00'),
('74','236','cash','100.00',NULL,'0.00'),
('75','236','membership','275.00','0398859347','0.00'),
('76','238','cash','404.00',NULL,'0.80'),
('77','237','cash','300.00',NULL,'42.40'),
('78','239','cash','300.00',NULL,'25.60'),
('79','240','cash','400.00',NULL,'24.80'),
('80','241','cash','100.00',NULL,'4.80'),
('81','242','cash','130.00',NULL,'1.20'),
('82','243','cash','130.00',NULL,'1.20'),
('83','244','cash','160.00',NULL,'3.20'),
('84','245','cash','135.00',NULL,'0.60'),
('85','246','cash','300.00',NULL,'42.40'),
('86','247','cash','100.00',NULL,'16.00'),
('87','248','membership','249.00','0398859347','0.00'),
('88','249','cash','300.00',NULL,'25.60'),
('89','250','cash','200.00',NULL,'16.00'),
('90','251','cash','130.00',NULL,'1.20'),
('91','252','cash','300.00',NULL,'42.40'),
('92','253','cash','56.00',NULL,'0.00'),
('93','254','cash','130.00',NULL,'1.20'),
('94','255','cash','130.00',NULL,'1.20'),
('95','256','cash','130.00',NULL,'6.80'),
('96','257','cash','130.00',NULL,'1.20'),
('97','260','cash','235.00',NULL,'25.18'),
('98','261','cash','300.00',NULL,'32.14'),
('99','262','cash','230.00',NULL,'24.64'),
('100','263','cash','115.00',NULL,'12.32'),
('101','264','cash','75.00',NULL,'8.04'),
('102','265','cash','150.00',NULL,'16.07'),
('103','266','cash','200.00',NULL,'21.43'),
('104','267','cash','107.00',NULL,'0.05'),
('105','268','cash','107.00',NULL,'0.05'),
('106','269','cash','107.00',NULL,'0.05'),
('107','270','cash','107.00',NULL,'0.05'),
('108','271','cash','107.00',NULL,'0.05'),
('109','272','cash','107.00',NULL,'0.05'),
('110','273','cash','107.00',NULL,'0.05'),
('111','274','cash','329.00',NULL,'0.10'),
('112','275','cash','115.00',NULL,'0.00'),
('113','276','cash','115.00',NULL,'0.00'),
('114','277','membership','107.00','0398859347','0.00'),
('115','278','cash','80.00',NULL,'0.32'),
('116','279','cash','115.00',NULL,'0.00'),
('117','280','cash','345.00',NULL,'0.00'),
('119','281','cash','115.00',NULL,'0.00'),
('120','282','cash','115.00',NULL,'0.00'),
('121','283','cash','195.00',NULL,'0.00'),
('122','284','cash','115.00',NULL,'0.00'),
('123','285','cash','115.00',NULL,'0.00'),
('124','286','cash','80.00',NULL,'0.32'),
('125','287','cash','75.00',NULL,'0.00'),
('126','289','cash','100.00',NULL,'0.00'),
('127','289','membership','127.00','0398859347','0.00'),
('128','290','membership','110.00','0398859347','0.00'),
('129','291','membership','102.30','0398859347','0.00'),
('130','297','cash','115.00',NULL,'0.00'),
('131','298','cash','115.00',NULL,'0.00'),
('132','299','cash','80.00',NULL,'5.00'),
('133','300','cash','200.00',NULL,'5.00'),
('134','301','cash','340.00',NULL,'0.00'),
('135','302','cash','90.00',NULL,'15.00'),
('136','303','cash','250.00',NULL,'0.00'),
('137','304','cash','1825.00',NULL,'0.00'),
('138','305','cash','35.00',NULL,'0.36'),
('139','306','cash','50.00',NULL,'0.00'),
('140','307','cash','52.00',NULL,'0.04'),
('141','308','cash','200.00',NULL,'0.00'),
('142','309','cash','200.00',NULL,'0.00'),
('143','310','cash','200.00',NULL,'0.00'),
('144','311','cash','200.00',NULL,'0.00'),
('145','312','cash','200.00',NULL,'0.00'),
('146','313','gcash','200.00','2312312312312','0.00'),
('147','315','cash','400.00',NULL,'55.00'),
('148','316','cash','260.00',NULL,'0.00'),
('149','317','cash','500.00',NULL,'50.00'),
('150','318','cash','170.00',NULL,'5.00'),
('151','319','gcash','305.00','23213125412','0.00'),
('152','320','cash','600.00',NULL,'15.00'),
('153','321','cash','1100.00',NULL,'5.00'),
('154','322','cash','500.00',NULL,'90.00'),
('155','323','cash','400.00',NULL,'60.00'),
('156','324','cash','230.00',NULL,'0.00'),
('157','325','cash','270.00',NULL,'0.00'),
('158','326','cash','250.00',NULL,'20.00'),
('159','327','cash','360.00',NULL,'0.00'),
('160','328','cash','130.00',NULL,'1.20'),
('161','329','cash','135.00',NULL,'0.60'),
('162','330','cash','252.00',NULL,'0.00'),
('163','331','cash','84.00',NULL,'0.00'),
('164','332','membership','128.80','0617999507','0.00'),
('165','333','membership','252.00','0617999507','0.00'),
('166','334','membership','201.60','0398859347','0.00'),
('167','335','cash','470.00',NULL,'10.80'),
('168','336','cash','600.00',NULL,'0.80'),
('169','337','cash','470.00',NULL,'2.80'),
('170','338','cash','605.00',NULL,'0.20'),
('171','339','cash','1350.00',NULL,'6.00'),
('172','340','cash','820.00',NULL,'2.40'),
('173','341','cash','130.00',NULL,'1.20'),
('174','342','cash','135.00',NULL,'0.60'),
('175','343','cash','130.00',NULL,'1.20'),
('176','344','cash','56.00',NULL,'0.00'),
('177','345','cash','220.00',NULL,'1.60'),
('178','346','cash','130.00',NULL,'1.20'),
('179','347','cash','124.00',NULL,'0.80'),
('180','348','cash','130.00',NULL,'1.20'),
('181','349','cash','130.00',NULL,'1.20'),
('182','350','cash','130.00',NULL,'1.20'),
('183','351','cash','124.00',NULL,'0.80'),
('184','352','cash','130.00',NULL,'1.20'),
('185','353','cash','90.00',NULL,'6.00'),
('186','354','cash','90.00',NULL,'6.00'),
('187','355','cash','85.00',NULL,'1.00'),
('188','356','cash','84.00',NULL,'0.00'),
('189','357','cash','84.00',NULL,'0.00'),
('190','358','cash','152.00',NULL,'0.80'),
('191','359','cash','130.00',NULL,'6.80'),
('192','360','cash','130.00',NULL,'6.80'),
('193','361','cash','85.00',NULL,'1.00'),
('194','362','cash','84.00',NULL,'0.00'),
('195','363','cash','124.00',NULL,'0.80'),
('196','364','cash','90.00',NULL,'6.00'),
('197','365','cash','130.00',NULL,'6.80'),
('198','366','cash','360.00',NULL,'7.20'),
('199','367','gcash','124.00','2312321','0.00'),
('200','368','cash','220.00',NULL,'1.60'),
('201','369','cash','310.00',NULL,'7.60'),
('202','370','cash','400.00',NULL,'36.00'),
('203','371','cash','350.00',NULL,'25.20'),
('204','372','cash','110.00',NULL,'3.60'),
('205','373','cash','200.00',NULL,'9.60'),
('206','374','cash','330.00',NULL,'94.80'),
('207','375','cash','560.00',NULL,'0.00'),
('208','376','cash','23.00',NULL,'23.00'),
('209','377','cash','460.00',NULL,'0.80'),
('210','378','cash','521.00',NULL,'0.20'),
('211','379','cash','260.00',NULL,'8.00'),
('212','380','cash','130.00',NULL,'6.80'),
('213','381','cash','155.00',NULL,'3.80'),
('214','382','cash','130.00',NULL,'6.80'),
('215','383','cash','130.00',NULL,'6.80'),
('216','384','cash','130.00',NULL,'1.20'),
('217','385','cash','130.00',NULL,'6.80'),
('218','386','cash','130.00',NULL,'6.80'),
('219','387','cash','130.00',NULL,'6.80'),
('220','388','cash','130.00',NULL,'6.80'),
('221','389','cash','130.00',NULL,'6.80'),
('222','390','cash','130.00',NULL,'6.80'),
('223','391','cash','130.00',NULL,'6.80'),
('224','393','cash','130.00',NULL,'6.80'),
('225','394','cash','130.00',NULL,'6.80'),
('227','396','cash','140.00',NULL,'16.80'),
('228','397','cash','130.00',NULL,'6.80'),
('229','398','cash','152.00',NULL,'0.80'),
('230','399','cash','115.00',NULL,'115.00'),
('231','400','membership','115.50','0617999507','0.00'),
('232','401','cash','560.00',NULL,'0.00'),
('233','402','cash','336.00',NULL,'0.00'),
('234','403','gcash','253.00','63213213','0.00'),
('235','404','cash','130.00',NULL,'1.20'),
('236','406','cash','500.00',NULL,'14.55'),
('237','407','cash','336.00',NULL,'0.00'),
('238','408','cash','130.00',NULL,'1.20'),
('239','409','cash','130.00',NULL,'6.80'),
('240','410','cash','130.00',NULL,'1.20'),
('241','411','cash','400.00',NULL,'30.40'),
('242','416','cash','130.00',NULL,'6.80'),
('243','417','cash','400.00',NULL,'2.40'),
('244','418','cash','300.00',NULL,'48.00'),
('245','419','cash','500.00',NULL,'68.80'),
('246','420','cash','400.00',NULL,'65.00'),
('247','421','cash','230.00',NULL,'0.00'),
('248','422','cash','350.00',NULL,'0.00'),
('249','423','cash','700.00',NULL,'96.80'),
('250','424','gcash','378.20','3213131243124','0.00'),
('251','425','cash','540.00',NULL,'0.00'),
('252','426','membership','106.95','0398859347','0.00'),
('253','427','cash','50.00',NULL,'0.00'),
('254','427','membership','56.95','0398859347','0.00'),
('255','428','cash','100.00',NULL,'0.00'),
('256','428','gcash','15.00','3236273122321','0.00'),
('257','429','cash','150.00',NULL,'0.00'),
('258','429','membership','88.20','0398859347','0.00'),
('259','430','gcash','200.00','3231231232132','0.00'),
('260','430','membership','173.20','0398859347','0.00'),
('261','431','cash','110.00',NULL,'0.00'),
('262','432','cash','115.00',NULL,'0.00'),
('263','433','cash','240.00',NULL,'1.30'),
('264','437','cash','300.00',NULL,'61.80'),
('265','436','cash','300.00',NULL,'61.80'),
('266','439','cash','300.00',NULL,'48.00'),
('267','442','cash','50.00',NULL,'0.00'),
('268','442','gcash','20.00','3213123213213','0.00'),
('269','443','cash','20.00',NULL,'0.00'),
('270','443','gcash','50.00','3123213213213','0.00'),
('271','444','cash','40.00',NULL,'0.80'),
('272','444','gcash','84.00','3215343432324','0.00'),
('273','445','cash','300.00',NULL,'30.00'),
('274','446','cash','200.00',NULL,'0.00'),
('275','447','cash','100.00',NULL,'0.00'),
('276','448','cash','100.00',NULL,'0.00'),
('277','449','cash','50.00',NULL,'0.00'),
('278','449','membership','188.70','0617999507','0.00'),
('279','450','cash','560.00',NULL,'0.00'),
('280','451','cash','130.00',NULL,'6.80'),
('281','452','cash','200.00',NULL,'0.00'),
('282','452','gcash','30.00','2362136521342','0.00'),
('283','453','cash','130.00',NULL,'6.80');

--
-- Table structure for table `product`
--
DROP TABLE IF EXISTS `product`;
CREATE TABLE `product` (
  `product_id` int(10) NOT NULL AUTO_INCREMENT,
  `image_path` text DEFAULT NULL,
  `category_id` int(10) NOT NULL,
  `subcat_id` int(10) NOT NULL,
  `prodName` varchar(127) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `cost` decimal(10,2) DEFAULT 0.00,
  `calculated_cost` decimal(10,2) DEFAULT 0.00,
  `size_id` int(10) NOT NULL,
  `stock` int(10) NOT NULL DEFAULT 0,
  `status` int(1) NOT NULL DEFAULT 1,
  `vatable` int(1) NOT NULL DEFAULT 2,
  `isActive` int(5) NOT NULL DEFAULT 1,
  `isDeleted` int(5) NOT NULL DEFAULT 0,
  PRIMARY KEY (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=62 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--
INSERT INTO `product` VALUES
('4','67f6bfc97f306.jpg','1','1','Vanilla','110.00','0.00','0.00','3','0','1','2','1','0'),
('5','680327000eee5.jpg','1','1','Cappuccino','110.00','0.00','390.00','3','132','1','1','1','0'),
('6','680325f518c76.jpg','1','1','Caramel','115.00','0.00','43.20','3','231','1','2','1','0'),
('7','6803262e4e5a0.jpg','1','1','Spanish Latte','115.00','0.00','0.00','3','0','1','2','1','0'),
('8','6803265b1bae0.jpg','1','1','Macchiato','120.00','0.00','0.00','3','0','1','2','1','0'),
('9','680326a419c50.jpg','1','1','Coffee Jelly','120.00','0.00','0.00','3','0','1','2','1','0'),
('10',NULL,'1','2','Latte','115.00','0.00','0.00','3','0','1','2','1','0'),
('11',NULL,'1','2','Cappuccino','115.00','0.00','0.00','3','0','1','2','1','0'),
('12',NULL,'1','2','Vanilla','125.00','0.00','0.00','3','0','1','1','1','0'),
('13',NULL,'1','2','Macchiato','135.00','0.00','142.00','3','250','1','2','1','0'),
('14',NULL,'1','2','Strawberry','135.00','0.00','0.00','3','0','1','2','1','0'),
('15','67f6c4a072f78.jpg','2','4','Americano','75.00','0.00','0.00','1','0','1','2','1','0'),
('16',NULL,'2','5','Ginger Tea','50.00','0.00','0.00','1','0','1','2','1','0'),
('17','67f6c4c3da183.jpg','3','8','Blueberry Cheesecake','195.00','0.00','0.00','1','0','1','2','1','0'),
('18','67f6c4e415ae8.jpg','4','6','Garlic Toast Bread','50.00','0.00','0.00','1','0','1','2','1','0'),
('19','67f6c5112bdf4.jpg','5','9','Carbonara','85.00','0.00','0.00','1','0','1','2','1','0'),
('20','67f6c52e70e4e.jpg','6','7','Student Pastil Meal','75.00','0.00','0.00','1','0','1','2','1','0'),
('21',NULL,'1','3','Lemonade','75.00','0.00','0.00','3','0','1','2','1','0'),
('23',NULL,'1','3','Lemonade','85.00','0.00','0.00','4','0','1','2','1','0'),
('24','6803290b9c355.jpg','1','1','Vanilla','120.00','0.00','0.00','4','0','1','2','1','0'),
('25',NULL,'1','1','Cappuccino','120.00','0.00','0.00','4','0','1','2','1','0'),
('26',NULL,'1','1','Caramel','125.00','0.00','0.00','4','0','1','2','1','0'),
('27',NULL,'1','1','Macchiato','130.00','0.00','0.00','4','0','1','2','1','0'),
('28',NULL,'1','1','Mochaccino','130.00','0.00','156.00','4','221','1','2','1','0'),
('29',NULL,'1','1','Coffee Jelly','130.00','0.00','0.00','4','0','1','2','1','0'),
('49','680372d8680ad.jpg','4','6','Egg sandwich','65.00','0.00','0.00','1','0','1','2','1','0'),
('50','6803734d19c7f.jpg','4','6','Ham Sandwich','75.00','0.00','0.00','1','0','1','2','1','0'),
('51','prod_68037573e3108.jpg','5','9','Spaghetti w Garlic Toast','85.00','0.00','0.00','1','0','1','2','1','0'),
('52','prod_6803760332041.jpg','5','9','Spanish Sardines Aglio Olio w Garlic Toast','95.00','0.00','0.00','1','0','1','2','1','0'),
('53','680376a8d7397.jpg','5','9','Sea Food Aglio Olio','145.00','0.00','0.00','1','0','1','2','1','0'),
('59',NULL,'3','8','231','32.00','0.00','0.00','1','0','1','2','0','1'),
('60',NULL,'2','4','Kape','100.00','0.00','0.00','2','0','1','2','0','1'),
('61','prod_68f115ba14ace.png','3','8','Dawuydwada','200.00','0.00','0.00','2','0','1','2','0','1');

--
-- Table structure for table `product_ingredients`
--
DROP TABLE IF EXISTS `product_ingredients`;
CREATE TABLE `product_ingredients` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `ingredient_id` int(11) NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `ingredient_cost` decimal(10,2) DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  KEY `ingredient_id` (`ingredient_id`),
  CONSTRAINT `product_ingredients_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`),
  CONSTRAINT `product_ingredients_ibfk_2` FOREIGN KEY (`ingredient_id`) REFERENCES `ingredients` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_ingredients`
--
INSERT INTO `product_ingredients` VALUES
('11','13','3','1.00','0.00'),
('14','13','4','4.00','0.00'),
('20','5','8','26.00','0.00'),
('22','5','6','1.00','0.00'),
('23','13','8','2.00','0.00'),
('24','28','8','15.60','0.00'),
('25','6','4','5.40','0.00');

--
-- Table structure for table `purchase_order_items`
--
DROP TABLE IF EXISTS `purchase_order_items`;
CREATE TABLE `purchase_order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `purchase_order_id` int(11) NOT NULL,
  `ingredient_id` int(11) NOT NULL,
  `quantity` int(10) NOT NULL,
  `volume_per_unit` decimal(10,2) DEFAULT 1.00,
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `total_volume` decimal(10,2) DEFAULT 0.00,
  `received_quantity` int(10) NOT NULL DEFAULT 0,
  `received_date` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_bundle_item` tinyint(1) DEFAULT 0,
  `bundle_size` decimal(10,2) DEFAULT 1.00,
  PRIMARY KEY (`id`),
  KEY `purchase_order_id` (`purchase_order_id`),
  KEY `ingredient_id` (`ingredient_id`),
  CONSTRAINT `purchase_order_items_ibfk_2` FOREIGN KEY (`ingredient_id`) REFERENCES `ingredients` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchase_order_items`
--
INSERT INTO `purchase_order_items` VALUES
('1','1','8','13','250.00','200.00','2600.00','3250.00','13','2025-10-14 15:50:17','2025-10-14 14:49:59','2025-10-14 11:47:38','0','1.00'),
('2','2','6','2','1.00','140.00','280.00','2.00','2','2025-10-15 02:06:13','2025-10-15 01:56:20','2025-10-15 02:06:13','0','1.00'),
('3','3','8','2','1.00','140.00','280.00','2.00','2','2025-10-15 02:21:50','2025-10-15 02:15:01','2025-10-15 02:21:50','0','1.00'),
('4','4','8','1','200.00','210.00','210.00','200.00','1','2025-10-15 02:32:11','2025-10-15 02:31:54','2025-10-15 02:32:11','0','1.00'),
('5','5','3','2','50.00','120.00','240.00','100.00','2','2025-10-15 02:34:26','2025-10-15 02:34:02','2025-10-15 02:34:26','1','50.00'),
('6','6','4','3','250.00','300.00','900.00','750.00','3','2025-10-15 02:57:57','2025-10-15 02:35:41','2025-10-15 02:57:57','0','1.00'),
('7','7','1','2','200.00','300.00','600.00','400.00','2','2025-10-15 03:29:11','2025-10-15 03:05:54','2025-10-15 03:29:11','0','1.00'),
('8','7','6','3','50.00','180.00','540.00','150.00','3','2025-10-15 03:29:11','2025-10-15 03:05:54','2025-10-15 03:29:11','1','50.00'),
('9','8','2','1','120.00','150.00','150.00','120.00','1','2025-10-14 17:52:50','2025-10-15 03:31:11','2025-10-14 17:52:50','0','1.00'),
('10','9','6','2','50.00','180.00','360.00','100.00','2','2025-10-16 03:33:16','2025-10-16 03:32:54','2025-10-16 03:33:16','1','50.00'),
('11','10','5','2','250.00','400.00','800.00','500.00','2','2025-10-16 13:35:53','2025-10-16 13:33:48','2025-10-16 13:35:53','0','1.00'),
('12','11','4','2','250.00','180.00','360.00','500.00','2','2025-10-16 17:33:34','2025-10-16 17:33:09','2025-10-16 17:33:34','0','1.00'),
('13','12','6','2','50.00','180.00','360.00','100.00','2','2025-10-16 22:50:14','2025-10-16 22:49:28','2025-10-16 22:50:14','1','50.00'),
('14','13','6','1','50.00','180.00','180.00','50.00','1','2025-10-16 22:52:21','2025-10-16 22:51:12','2025-10-16 22:52:21','1','50.00'),
('15','14','6','2','50.00','180.00','360.00','100.00','2','2025-10-17 00:04:24','2025-10-17 00:02:14','2025-10-17 00:04:24','1','50.00'),
('16','15','3','3','50.00','100.00','300.00','150.00','3','2025-10-26 21:30:23','2025-10-26 21:29:00','2025-10-26 21:30:23','1','50.00');

--
-- Table structure for table `purchase_orders`
--
DROP TABLE IF EXISTS `purchase_orders`;
CREATE TABLE `purchase_orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `supplier_id` int(11) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp(),
  `expected_delivery` date DEFAULT NULL,
  `received_date` datetime DEFAULT NULL,
  `status` enum('pending','ordered','received','cancelled') NOT NULL DEFAULT 'pending',
  `total_amount` decimal(10,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchase_orders`
--
INSERT INTO `purchase_orders` VALUES
('1','7','2025-10-14 14:49:59','2025-10-30','2025-10-14 15:50:17','received','2600.00','','54'),
('2','8','2025-10-15 01:56:20','2025-10-29','2025-10-15 02:06:13','received','280.00','','54'),
('3','6','2025-10-15 02:15:01','2025-10-30',NULL,'received','280.00','','54'),
('4','9','2025-10-15 02:31:54','2025-10-16',NULL,'received','210.00','','54'),
('5','8','2025-10-15 02:34:02','2025-10-29',NULL,'received','240.00','','54'),
('6','5','2025-10-15 02:35:41','2025-10-29',NULL,'received','900.00','','54'),
('7','5','2025-10-15 03:05:54','2025-10-29',NULL,'received','1140.00','','54'),
('8','3','2025-10-15 03:31:11','2025-10-30',NULL,'received','150.00','','54'),
('9','5','2025-10-16 03:32:54','2025-10-30',NULL,'received','360.00','','54'),
('10','5','2025-10-16 13:33:48','2025-10-31',NULL,'received','800.00','','75'),
('11','9','2025-10-16 17:33:09','2025-10-30',NULL,'received','360.00','','54'),
('12','7','2025-10-16 22:49:28','2025-10-17',NULL,'received','360.00','','54'),
('13','4','2025-10-16 22:51:12','2025-10-17',NULL,'received','180.00','','54'),
('14','7','2025-10-17 00:02:14','2025-10-30',NULL,'received','360.00','','54'),
('15','8','2025-10-26 21:29:00','2025-11-01',NULL,'received','300.00','','54');

--
-- Table structure for table `role`
--
DROP TABLE IF EXISTS `role`;
CREATE TABLE `role` (
  `roleID` int(3) NOT NULL AUTO_INCREMENT,
  `role` varchar(127) NOT NULL,
  PRIMARY KEY (`roleID`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role`
--
INSERT INTO `role` VALUES
('1','Admin'),
('2','Cashier');

--
-- Table structure for table `role_tb`
--
DROP TABLE IF EXISTS `role_tb`;
CREATE TABLE `role_tb` (
  `role_id` int(10) NOT NULL AUTO_INCREMENT,
  `role` varchar(127) NOT NULL,
  PRIMARY KEY (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role_tb`
--
INSERT INTO `role_tb` VALUES
('1','Cashier'),
('2','Admin');

--
-- Table structure for table `sizes`
--
DROP TABLE IF EXISTS `sizes`;
CREATE TABLE `sizes` (
  `size_id` int(5) NOT NULL AUTO_INCREMENT,
  `sizes` varchar(127) NOT NULL,
  PRIMARY KEY (`size_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sizes`
--
INSERT INTO `sizes` VALUES
('1','N/A'),
('2','Regular'),
('3','Medium'),
('4','Large');

--
-- Table structure for table `status`
--
DROP TABLE IF EXISTS `status`;
CREATE TABLE `status` (
  `status_id` int(1) NOT NULL AUTO_INCREMENT,
  `status` varchar(50) NOT NULL,
  PRIMARY KEY (`status_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `status`
--
INSERT INTO `status` VALUES
('1','Active'),
('2','InActive');

--
-- Table structure for table `subcat_tb`
--
DROP TABLE IF EXISTS `subcat_tb`;
CREATE TABLE `subcat_tb` (
  `subcat_id` int(10) NOT NULL AUTO_INCREMENT,
  `cat_id` int(10) NOT NULL,
  `subName` varchar(128) NOT NULL,
  `status` int(1) NOT NULL,
  PRIMARY KEY (`subcat_id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subcat_tb`
--
INSERT INTO `subcat_tb` VALUES
('1','1','Cold Coffee','0'),
('2','1','Affogato','0'),
('3','1','Fruit Tea','0'),
('4','2','Hot Coffee','0'),
('5','2','Tea','0'),
('6','4','Snacks','0'),
('7','6','Rice Meals','0'),
('8','3','N/A','0'),
('9','5','N/A','0');

--
-- Table structure for table `sugar_levels`
--
DROP TABLE IF EXISTS `sugar_levels`;
CREATE TABLE `sugar_levels` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `level_name` varchar(50) NOT NULL,
  `level_percentage` int(11) NOT NULL,
  `sugar_grams` decimal(8,2) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sugar_levels`
--
INSERT INTO `sugar_levels` VALUES
('1','No Sugar','0','0.00','0g sugar'),
('2','25% Sweet','25','5.00','Light sweetness - approximately 5g'),
('3','50% Sweet','50','9.00','Medium sweetness - approximately 9g'),
('4','75% Sweet','75','27.50','Sweet - approximately 27.5g'),
('5','100% Sweet','100','37.50','Full sweetness - approximately 37.5g');

--
-- Table structure for table `supplier_ingredients`
--
DROP TABLE IF EXISTS `supplier_ingredients`;
CREATE TABLE `supplier_ingredients` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `supplier_id` int(11) NOT NULL,
  `ingredient_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_supplier_ingredient` (`supplier_id`,`ingredient_id`),
  KEY `ingredient_id` (`ingredient_id`),
  CONSTRAINT `supplier_ingredients_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`),
  CONSTRAINT `supplier_ingredients_ibfk_2` FOREIGN KEY (`ingredient_id`) REFERENCES `ingredients` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier_ingredients`
--
INSERT INTO `supplier_ingredients` VALUES
('1','5','5','2025-11-10 16:29:28'),
('2','5','3','2025-11-10 17:20:24'),
('3','8','10','2025-11-12 02:52:53');

--
-- Table structure for table `suppliers`
--
DROP TABLE IF EXISTS `suppliers`;
CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `contact_person` varchar(255) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `region` varchar(100) NOT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--
INSERT INTO `suppliers` VALUES
('1','Daily Grime','Mr. Asimo','09499362','DGrime@gmail.com',' Colon Street University of San Carlos Cebu City 6000','Quezon City','NCR','1124',NULL,'2025-09-08 13:45:26'),
('2','BrewSource Trading Corp.','Maria Santos (Sales Manager)','(02) 8891-4523','sales@brewsource.com.ph','21 P. Burgos St., Brgy. Poblacion, Makati City, Metro Manila','Makati City','NCR','','','2025-09-15 13:40:50'),
('3','BeanWorks Supply Co.','John dela Cruz','(032) 411-7862','info@beanworks.ph','Unit 3A, Ramos Commercial Bldg., Colon St., Cebu City, Cebu',' Cebu City','Region VII','','','2025-09-15 13:41:57'),
('4','CaféCraft Suppliers Inc.','Angela Reyes','(02) 8374-9210','service@cafecraft.ph','88 Magsaysay Ave., Brgy. Sta. Mesa','Quezon City','NCR','','','2025-09-15 13:42:43'),
('5','Pinoy BrewMart Trading','Carlo Mendoza (Sales Officer)','(02) 8652-1487','contact@brewmartrading.ph','Blk. 5 Lot 12, Ortigas Ave. Ext., Cainta','Rizal','Region IV-A','','','2025-09-15 13:44:46'),
('6','JavaLink Distribution Corp.','Kristine Flores (Marketing Manager)','(02) 8743-9965','support@javalink.ph','15 Narra St., Brgy. Kapitolyo','Pasig City','NCR','','','2025-09-15 13:45:27'),
('7','BaristaPro Supplies & Ingredients','Miguel Aquino','(082) 227-4456','BaristaPro@gmail.com','G/F Unit 102, Abad Santos Bldg., Davao City, Davao del Sur','Davao City','Region XI','','','2025-09-15 13:46:21'),
('8','CuppaBlend Ingredients Trading','Janine Lim','(02) 8781-5540','cuppablend@trading.ph','7th Ave., Bonifacio Global City, Taguig, Metro Manila','Manila','NCR','','','2025-09-15 13:47:17'),
('9','BrewMaster','Queen of Pain','(02) 8891-45231','','#4 Paso De Blas, BagBaguin','Valenzuela City','NCR','','','2025-09-26 10:53:38');

--
-- Table structure for table `tax_rate_history`
--
DROP TABLE IF EXISTS `tax_rate_history`;
CREATE TABLE `tax_rate_history` (
  `history_id` int(11) NOT NULL AUTO_INCREMENT,
  `old_rate` decimal(5,2) NOT NULL,
  `new_rate` decimal(5,2) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `change_date` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`history_id`),
  KEY `employee_id` (`employee_id`),
  CONSTRAINT `tax_rate_history_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employee` (`employee_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tax_rate_history`
--
INSERT INTO `tax_rate_history` VALUES
('1','12.00','13.00','54','2025-10-24 17:43:23'),
('2','13.00','12.00','54','2025-10-24 17:43:33');

--
-- Table structure for table `transactiontb`
--
DROP TABLE IF EXISTS `transactiontb`;
CREATE TABLE `transactiontb` (
  `transact_id` int(10) NOT NULL AUTO_INCREMENT,
  `transactionID` text DEFAULT NULL,
  `order` text NOT NULL,
  `paymentMethod` varchar(127) NOT NULL,
  `reference` varchar(128) DEFAULT NULL,
  `orderType` varchar(127) DEFAULT NULL,
  `discountType` varchar(127) DEFAULT NULL,
  `discountAmount` text DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `amountReceived` decimal(10,2) NOT NULL,
  `change` decimal(10,2) NOT NULL,
  `time` time DEFAULT NULL,
  `date` date DEFAULT NULL,
  `status` int(1) NOT NULL DEFAULT 0,
  `members_id` int(10) DEFAULT NULL,
  `customerName` varchar(127) DEFAULT NULL,
  `employee_id` int(10) DEFAULT NULL,
  `reason` text DEFAULT NULL,
  PRIMARY KEY (`transact_id`)
) ENGINE=InnoDB AUTO_INCREMENT=454 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactiontb`
--
INSERT INTO `transactiontb` VALUES
('5',NULL,'[{\"productId\":\"6\",\"sizeId\":\"3\",\"name\":\"Caramel\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115},{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'263.20','1000.00','736.80','06:53:07','2025-04-04','0',NULL,NULL,NULL,NULL),
('6',NULL,'[{\"productId\":\"6\",\"sizeId\":\"3\",\"name\":\"Caramel\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115},{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'263.20','1000.00','736.80','13:02:12','2025-04-04','0',NULL,NULL,NULL,NULL),
('7',NULL,'[{\"productId\":\"6\",\"sizeId\":\"3\",\"name\":\"Caramel\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115},{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'263.20','1000.00','736.80','13:02:41','2025-04-04','0',NULL,NULL,NULL,NULL),
('8',NULL,'[{\"productId\":\"6\",\"sizeId\":\"3\",\"name\":\"Caramel\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115},{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'263.20','500.00','236.80','13:03:04','2025-04-04','0',NULL,NULL,NULL,NULL),
('9',NULL,'[{\"productId\":\"4\",\"sizeId\":\"3\",\"name\":\"Vanilla\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":110,\"total\":110},{\"productId\":\"7\",\"sizeId\":\"3\",\"name\":\"Spanish Latte\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'252.00','300.00','48.00','13:04:09','2025-04-04','0',NULL,NULL,NULL,NULL),
('10',NULL,'[{\"productId\":\"21\",\"sizeId\":\"3\",\"name\":\"Lemonade\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":75,\"total\":75}]','cash',NULL,'',NULL,NULL,'84.00','100.00','16.00','13:07:59','2025-04-04','0',NULL,NULL,NULL,NULL),
('11',NULL,'[{\"productId\":\"21\",\"sizeId\":\"3\",\"name\":\"Lemonade\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":75,\"total\":75}]','cash',NULL,'',NULL,NULL,'84.00','100.00','16.00','13:08:03','2025-04-04','0',NULL,NULL,NULL,NULL),
('12',NULL,'[{\"productId\":\"4\",\"sizeId\":\"3\",\"name\":\"Vanilla\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":110,\"total\":110},{\"productId\":\"8\",\"sizeId\":\"3\",\"name\":\"Macchiato\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'257.60','500.00','242.40','13:09:31','2025-04-04','0',NULL,NULL,NULL,NULL),
('13',NULL,'[{\"productId\":\"6\",\"sizeId\":\"3\",\"name\":\"Caramel\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115},{\"productId\":\"8\",\"sizeId\":\"3\",\"name\":\"Macchiato\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'263.20','300.00','36.80','13:11:01','2025-04-04','0',NULL,NULL,NULL,NULL),
('14',NULL,'[{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'134.40','200.00','65.60','13:25:59','2025-04-04','0',NULL,NULL,NULL,NULL),
('15',NULL,'[{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'134.40','200.00','65.60','13:26:01','2025-04-04','0',NULL,NULL,NULL,NULL),
('16',NULL,'[{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'134.40','200.00','65.60','13:26:01','2025-04-04','0',NULL,NULL,NULL,NULL),
('17',NULL,'[{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'134.40','200.00','65.60','13:26:01','2025-04-04','0',NULL,NULL,NULL,NULL),
('18',NULL,'[{\"productId\":\"28\",\"sizeId\":\"4\",\"name\":\"Mochaccino\",\"size\":\"\\n                                        Large\",\"quantity\":1,\"price\":130,\"total\":130}]','cash',NULL,'',NULL,NULL,'145.60','200.00','54.40','13:56:50','2025-04-04','0',NULL,NULL,NULL,NULL),
('19',NULL,'[{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'134.40','140.00','5.60','14:02:33','2025-04-04','0',NULL,NULL,NULL,NULL),
('20',NULL,'[{\"productId\":\"4\",\"sizeId\":\"3\",\"name\":\"Vanilla\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":110,\"total\":110},{\"productId\":\"8\",\"sizeId\":\"3\",\"name\":\"Macchiato\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'257.60','500.00','242.40','23:21:38','2025-04-05','0',NULL,NULL,NULL,NULL),
('21',NULL,'[{\"productId\":\"6\",\"sizeId\":\"3\",\"name\":\"Caramel\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'128.80','200.00','71.20','23:22:38','2025-04-05','0',NULL,NULL,NULL,NULL),
('22',NULL,'[{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'134.40','200.00','65.60','23:24:03','2025-04-05','0',NULL,NULL,NULL,NULL),
('23',NULL,'[{\"productId\":\"8\",\"sizeId\":\"3\",\"name\":\"Macchiato\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120},{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'268.80','300.00','31.20','23:24:55','2025-04-05','0',NULL,NULL,NULL,NULL),
('24',NULL,'[{\"productId\":\"6\",\"sizeId\":\"3\",\"name\":\"Caramel\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115},{\"productId\":\"8\",\"sizeId\":\"3\",\"name\":\"Macchiato\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'263.20','300.00','36.80','22:10:07','2025-04-06','0',NULL,NULL,NULL,NULL),
('25',NULL,'[{\"productId\":\"28\",\"sizeId\":\"4\",\"name\":\"Mochaccino\",\"size\":\"\\n                                        Large\",\"quantity\":1,\"price\":130,\"total\":130},{\"productId\":\"7\",\"sizeId\":\"3\",\"name\":\"Spanish Latte\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'274.40','300.00','25.60','22:10:32','2025-04-06','0',NULL,NULL,NULL,NULL),
('26',NULL,'[{\"productId\":\"28\",\"sizeId\":\"4\",\"name\":\"Mochaccino\",\"size\":\"\\n                                        Large\",\"quantity\":1,\"price\":130,\"total\":130},{\"productId\":\"7\",\"sizeId\":\"3\",\"name\":\"Spanish Latte\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'274.40','300.00','25.60','22:11:08','2025-04-06','0',NULL,NULL,NULL,NULL),
('27',NULL,'[{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120},{\"productId\":\"8\",\"sizeId\":\"3\",\"name\":\"Macchiato\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'268.80','300.00','31.20','22:11:57','2025-04-06','0',NULL,NULL,NULL,NULL),
('28',NULL,'[{\"productId\":\"4\",\"sizeId\":\"3\",\"name\":\"Vanilla\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":110,\"total\":110},{\"productId\":\"5\",\"sizeId\":\"3\",\"name\":\"Cappuccino\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":110,\"total\":110},{\"productId\":\"6\",\"sizeId\":\"3\",\"name\":\"Caramel\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115},{\"productId\":\"7\",\"sizeId\":\"3\",\"name\":\"Spanish Latte\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115},{\"productId\":\"28\",\"sizeId\":\"4\",\"name\":\"Mochaccino\",\"size\":\"\\n                                        Large\",\"quantity\":1,\"price\":130,\"total\":130},{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":7,\"price\":120,\"total\":840}]','cash',NULL,'',NULL,NULL,'1590.40','2000.00','409.60','02:58:16','2025-04-10','0',NULL,NULL,NULL,NULL),
('29',NULL,'[{\"productId\":\"5\",\"sizeId\":\"3\",\"name\":\"Cappuccino\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":110,\"total\":110},{\"productId\":\"6\",\"sizeId\":\"3\",\"name\":\"Caramel\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'252.00','1000.00','748.00','02:59:04','2025-04-10','0',NULL,NULL,NULL,NULL),
('30',NULL,'[{\"productId\":\"7\",\"sizeId\":\"3\",\"name\":\"Spanish Latte\",\"size\":\"\\n                                        Medium\",\"quantity\":2,\"price\":115,\"total\":230}]','cash',NULL,'',NULL,NULL,'257.60','1000.00','742.40','03:00:31','2025-04-10','0',NULL,NULL,NULL,NULL),
('31',NULL,'[{\"productId\":\"5\",\"sizeId\":\"3\",\"name\":\"Cappuccino\",\"size\":\"Size: \\n                                                                                        Medium                                                                                    \",\"quantity\":1,\"price\":110,\"total\":110},{\"productId\":\"6\",\"sizeId\":\"3\",\"name\":\"Caramel\",\"size\":\"Size: \\n                                                                                        Medium                                                                                    \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'252.00','300.00','48.00','13:57:52','2025-04-19','0',NULL,NULL,NULL,NULL),
('32',NULL,'[{\"productId\":\"5\",\"sizeId\":\"3\",\"name\":\"Cappuccino\",\"size\":\"Size: \\n                                                                                        Medium                                                                                    \",\"quantity\":1,\"price\":110,\"total\":110},{\"productId\":\"6\",\"sizeId\":\"3\",\"name\":\"Caramel\",\"size\":\"Size: \\n                                                                                        Medium                                                                                    \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'252.00','300.00','48.00','13:59:08','2025-04-19','0',NULL,NULL,NULL,NULL),
('33',NULL,'[{\"productId\":\"4\",\"sizeId\":\"3\",\"name\":\"Vanilla\",\"size\":\"Size: \\n                                          Medium\\n                                          \",\"quantity\":5,\"price\":110,\"total\":550}]','cash',NULL,'',NULL,NULL,'616.00','616.00','0.00','19:21:45','2025-04-19','0',NULL,NULL,NULL,NULL),
('34',NULL,'[{\"productId\":\"4\",\"sizeId\":\"3\",\"name\":\"Vanilla\",\"size\":\"Size: \\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"productId\":\"5\",\"sizeId\":\"3\",\"name\":\"Cappuccino\",\"size\":\"Size: \\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'246.40','300.00','53.60','19:38:48','2025-04-19','0',NULL,NULL,NULL,NULL),
('35',NULL,'[{\"productId\":\"4\",\"sizeId\":\"3\",\"name\":\"Vanilla\",\"size\":\"Size: \\n                                                                                    Medium                                                                                \",\"quantity\":12,\"price\":110,\"total\":1320},{\"productId\":\"5\",\"sizeId\":\"3\",\"name\":\"Cappuccino\",\"size\":\"Size: \\n                                                                                    Medium                                                                                \",\"quantity\":12,\"price\":110,\"total\":1320}]','cash',NULL,'',NULL,NULL,'2956.80','3000.00','43.20','19:41:21','2025-04-19','0',NULL,NULL,NULL,NULL),
('36',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20','400.00','24.80','01:44:42','2025-04-20','0',NULL,NULL,NULL,NULL),
('37',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20','400.00','24.80','01:50:35','2025-04-20','0',NULL,NULL,NULL,NULL),
('38',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20','400.00','24.80','01:51:58','2025-04-20','0',NULL,NULL,NULL,NULL),
('39',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20','400.00','24.80','02:01:40','2025-04-20','0',NULL,NULL,NULL,NULL),
('40',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20','400.00','24.80','02:08:37','2025-04-20','0',NULL,NULL,NULL,NULL),
('41',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20','400.00','24.80','02:09:58','2025-04-20','0',NULL,NULL,NULL,NULL),
('42',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20','400.00','24.80','02:14:19','2025-04-20','0',NULL,NULL,NULL,NULL),
('43',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20','400.00','24.80','02:15:02','2025-04-20','0',NULL,NULL,NULL,NULL),
('44',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'246.40','300.00','53.60','02:17:28','2025-04-20','0',NULL,NULL,NULL,NULL),
('45',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20','400.00','24.80','02:18:40','2025-04-20','0',NULL,NULL,NULL,NULL),
('46',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20','400.00','24.80','02:22:12','2025-04-20','0',NULL,NULL,NULL,NULL),
('47',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20','400.00','24.80','02:31:24','2025-04-20','0',NULL,NULL,NULL,NULL),
('48',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'246.40','300.00','53.60','02:44:53','2025-04-20','0',NULL,NULL,NULL,NULL),
('49',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20','400.00','24.80','02:48:37','2025-04-20','0',NULL,NULL,NULL,NULL),
('50',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20','400.00','24.80','03:02:05','2025-04-20','0',NULL,NULL,NULL,NULL),
('51',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'123.20','130.00','6.80','03:06:25','2025-04-20','0',NULL,NULL,NULL,NULL),
('52',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'123.20','200.00','76.80','03:09:08','2025-04-20','0',NULL,NULL,NULL,NULL),
('53',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'246.40','300.00','53.60','03:10:21','2025-04-20','0',NULL,NULL,NULL,NULL),
('54',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":3,\"price\":110,\"total\":330},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":3,\"price\":115,\"total\":345},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"8\",\"size_id\":\"3\",\"product_name\":\"Macchiato\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":2,\"price\":120,\"total\":240},{\"product_id\":\"9\",\"size_id\":\"3\",\"product_name\":\"Coffee Jelly\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":120,\"total\":120},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115},{\"product_id\":\"10\",\"size_id\":\"3\",\"product_name\":\"Latte\",\"size\":\"\\n                                          Medium\\n                                          \",\"quantity\":1,\"price\":115,\"total\":115},{\"product_id\":\"11\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                          Medium\\n                                          \",\"quantity\":1,\"price\":115,\"total\":115},{\"product_id\":\"13\",\"size_id\":\"3\",\"product_name\":\"Macchiato\",\"size\":\"\\n                                          Medium\\n                                          \",\"quantity\":1,\"price\":135,\"total\":135},{\"product_id\":\"14\",\"size_id\":\"3\",\"product_name\":\"Strawberry\",\"size\":\"\\n                                          Medium\\n                                          \",\"quantity\":8,\"price\":135,\"total\":1080},{\"product_id\":\"21\",\"size_id\":\"3\",\"product_name\":\"Lemonade\",\"size\":\"\\n                                          Medium\\n                                          \",\"quantity\":10,\"price\":75,\"total\":750}]','cash',NULL,'',NULL,NULL,'3869.60','4000.00','130.40','00:23:28','2025-04-21','0',NULL,NULL,NULL,NULL),
('58',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20','375.20','0.00','12:26:09','2025-04-25','0',NULL,NULL,NULL,NULL),
('59',NULL,'[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano\",\"size\":\"\\n                                                                                    N/A                                                                                \",\"quantity\":1,\"price\":75,\"total\":75}]','cash',NULL,'',NULL,NULL,'84.00','84.00','0.00','12:30:21','2025-04-25','0',NULL,NULL,NULL,NULL),
('63',NULL,'[{\"product_id\":\"19\",\"size_id\":\"1\",\"product_name\":\"Carbonara\",\"size\":\"\\n                                                                                    N/A                                                                                \",\"quantity\":1,\"price\":85,\"total\":85},{\"product_id\":\"51\",\"size_id\":\"1\",\"product_name\":\"Spaghetti w Garlic Toast\",\"size\":\"\\n                                                                                    N/A                                                                                \",\"quantity\":1,\"price\":85,\"total\":85},{\"product_id\":\"53\",\"size_id\":\"1\",\"product_name\":\"Sea Food Aglio Olio\",\"size\":\"\\n                                                                                    N/A                                                                                \",\"quantity\":3,\"price\":145,\"total\":435}]','cash',NULL,'',NULL,NULL,'677.60','680.00','2.40','13:52:31','2025-04-25','0',NULL,NULL,NULL,NULL),
('64',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'246.40','300.00','53.60','13:53:22','2025-04-25','0',NULL,NULL,NULL,NULL),
('65',NULL,'[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'246.40','300.00','53.60','13:54:23','2025-04-25','0',NULL,NULL,NULL,NULL),
('72',NULL,'[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'128.80','128.90','0.10','11:59:33','2025-04-27','0',NULL,NULL,NULL,NULL),
('73',NULL,'[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75}]','cash',NULL,'',NULL,NULL,'84.00','84.00','0.00','12:03:45','2025-04-27','0',NULL,NULL,NULL,NULL),
('74',NULL,'[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'123.20','123.20','0.00','12:04:24','2025-04-27','0',NULL,NULL,NULL,NULL),
('75',NULL,'[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'123.20','123.20','0.00','12:05:05','2025-04-27','0',NULL,NULL,NULL,NULL),
('76',NULL,'[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'128.80','129.00','0.20','12:05:34','2025-04-27','0',NULL,NULL,NULL,NULL),
('77',NULL,'[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195}]','cash',NULL,'',NULL,NULL,'218.40','218.40','0.00','12:06:10','2025-04-27','0',NULL,NULL,NULL,NULL),
('78',NULL,'[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'128.80','128.90','0.10','12:07:12','2025-04-27','0',NULL,NULL,NULL,NULL),
('79',NULL,'[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195}]','cash',NULL,'',NULL,NULL,'218.40','218.40','0.00','12:07:35','2025-04-27','0',NULL,NULL,NULL,NULL),
('80',NULL,'[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195}]','cash',NULL,'',NULL,NULL,'218.40','218.40','0.00','12:08:44','2025-04-27','0',NULL,NULL,NULL,NULL),
('81',NULL,'[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195}]','cash',NULL,'',NULL,NULL,'218.40','218.40','0.00','12:09:14','2025-04-27','0',NULL,NULL,NULL,NULL),
('82',NULL,'[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'128.80','128.80','0.00','12:10:13','2025-04-27','0',NULL,NULL,NULL,NULL),
('83',NULL,'[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'123.20','124.00','0.80','12:10:36','2025-04-27','0',NULL,NULL,NULL,NULL),
('84',NULL,'[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'128.80','130.00','1.20','13:41:53','2025-04-27','0',NULL,NULL,NULL,NULL),
('85',NULL,'[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'128.80','130.00','1.20','13:43:56','2025-04-27','0',NULL,NULL,NULL,NULL),
('86',NULL,'[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'123.20','123.20','0.00','13:46:15','2025-04-27','0',NULL,NULL,NULL,NULL),
('87',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'123.20','123.20','0.00','13:50:25','2025-04-27','0',NULL,NULL,NULL,NULL),
('88',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'123.20','123.20','0.00','13:50:44','2025-04-27','0',NULL,NULL,NULL,NULL),
('96',NULL,'[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,'0','257.60','300.00','42.40','02:42:58','2025-04-28','0',NULL,'Walk-in Customer',NULL,NULL),
('97','250427-020528','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'128.80','130.00','1.20','02:05:35','2025-04-28','0',NULL,'Walk-in Customer',NULL,NULL),
('98','250428-085439','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'128.80','130.00','1.20','08:54:45','2025-04-28','0',NULL,'Walk-in Customer',NULL,NULL),
('100','250428-091758','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,'0','128.80','130.00','1.20','10:03:10','2025-04-28','0',NULL,'Walk-in Customer',NULL,NULL),
('101','250428-100132','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Lat..\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'128.80','130.00','1.20','10:01:37','2025-04-28','0',NULL,'Walk-in Customer',NULL,NULL),
('102','250428-012314','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,NULL,NULL,'0','128.80','130.00','1.20','01:23:35','2025-04-29','0',NULL,'Walk-in Customer',NULL,NULL),
('103','250428-012344','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,NULL,NULL,'0','128.80','139.00','10.20','01:23:54','2025-04-29','0','1','Walk-in Customer',NULL,NULL),
('104','250428-012622','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,NULL,NULL,'0','128.80','130.00','1.20','01:26:31','2025-04-29','0','1','Walk-in Customer',NULL,NULL),
('105','250428-012635','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,NULL,NULL,'0','128.80','139.00','10.20','01:26:46','2025-04-29','0','1','Walk-in Customer',NULL,NULL),
('106','250428-012656','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,NULL,NULL,'0','128.80','130.00','1.20','01:27:02','2025-04-29','0',NULL,'Walk-in Customer',NULL,NULL),
('107','250428-012704','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,NULL,NULL,'0','252.00','300.00','48.00','01:27:33','2025-04-29','0','1','Walk-in Customer',NULL,NULL),
('109','250428-022638','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":88,\"discounted\":true,\"discount_amount\":22},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,NULL,'senior','45','180.00','230.00','50.00','02:26:56','2025-04-29','0','1','Walk-in Customer',NULL,NULL),
('110','250501-105609','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino..\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,NULL,NULL,'0','397.60','400.00','2.40','10:56:20','2025-05-01','0','1','Walk-in Customer',NULL,NULL),
('111','250501-072801','[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano..\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry C..\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwic..\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":65,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"50\",\"size_id\":\"1\",\"product_name\":\"Ham Sandwic..\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,NULL,NULL,'0','459.20','500.00','40.80','07:40:07','2025-05-02','0',NULL,'Walk-in Customer',NULL,NULL),
('112','250502-092335','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','gcash',NULL,NULL,NULL,'0','128.80','128.80','0.00','09:24:57','2025-05-02','0',NULL,'Walk-in Customer',NULL,NULL),
('113','250502-100953','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,NULL,NULL,'0','123.20','123.20','0.00','10:15:19','2025-05-02','0',NULL,'Walk-in Customer',NULL,NULL),
('114','250502-115232','[{\"product_id\":\"20\",\"size_id\":\"1\",\"product_name\":\"Student Pastil Meal\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"9\",\"size_id\":\"3\",\"product_name\":\"Coffee Jelly\",\"size\":\"Medium\",\"quantity\":1,\"price\":120,\"total\":120,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"8\",\"size_id\":\"3\",\"product_name\":\"Macchiato\",\"size\":\"Medium\",\"quantity\":1,\"price\":120,\"total\":120,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,NULL,NULL,'0','352.80','400.00','47.20','12:15:23','2025-05-02','0',NULL,'Walk-in Customer',NULL,NULL),
('162','250503-031836','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','hold',NULL,'dinein',NULL,'0','128.80','0.00','0.00','01:31:12','2025-05-05','0',NULL,'Walk-in Customer',NULL,NULL),
('163','250503-042732','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','257.60','300.00','42.40','04:27:32','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('164','250503-042952','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','257.60','300.00','42.40','04:29:52','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('165','250503-043216','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','274.40','300.00','25.60','04:32:16','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('166','250503-044249','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','128.80','129.00','0.20','04:42:49','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('167','250503-044742','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','274.40','300.00','25.60','04:47:42','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('168','250503-045337','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','274.40','300.00','25.60','04:53:37','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('169','250503-045829','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','274.40','300.00','25.60','04:58:29','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('170','250503-050313','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','membership','','dinein','membership','8.05','119.78','119.78','0.00','05:03:13','2025-05-04','0','1','Lady Joy Porras','66',NULL),
('171','250504-104347','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','257.60','300.00','42.40','10:43:47','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('172','250504-104516','[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake\",\"size\":\"N/A\",\"quantity\":16,\"price\":195,\"total\":3120,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','3494.40','3500.00','5.60','10:45:16','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('173','250504-104606','[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake\",\"size\":\"N/A\",\"quantity\":5,\"price\":195,\"total\":975,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','1092.00','1100.00','8.00','10:46:06','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('174','250504-104652','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":34,\"price\":115,\"total\":3910,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','4379.20','4400.00','20.80','10:46:52','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('175','250504-104736','[{\"product_id\":\"20\",\"size_id\":\"1\",\"product_name\":\"Student Pastil Meal\",\"size\":\"N/A\",\"quantity\":30,\"price\":75,\"total\":2250,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','2520.00','2600.00','80.00','10:47:36','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('176','250504-111730','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash','','takeout',NULL,'0','257.60','300.00','42.40','11:17:30','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('177','250504-120218','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":92,\"discounted\":true,\"discount_amount\":23},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":92,\"discounted\":true,\"discount_amount\":23}]','cash','','dinein','senior','46','184.00','200.00','16.00','12:02:18','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('178','250504-120928','[{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":65,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"50\",\"size_id\":\"1\",\"product_name\":\"Ham Sandwich\",\"size\":\"N/A\",\"quantity\":5,\"price\":75,\"total\":375,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','548.80','600.00','51.20','12:09:28','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('179','250504-125552','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','274.40','300.00','25.60','12:55:52','2025-05-04','2',NULL,'Walk-in Customer','66','lasang panis'),
('180','250504-125656','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','274.40','300.00','25.60','12:56:56','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('181','250504-125807','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','274.40','300.00','25.60','12:58:07','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('182','250504-133729','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','257.60','300.00','42.40','13:37:29','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('183','250504-135045','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":102.3,\"discounted\":true,\"discount_amount\":7.700000000000001},{\"product_id\":\"9\",\"size_id\":\"3\",\"product_name\":\"Coffee Jelly\",\"size\":\"Medium\",\"quantity\":1,\"price\":120,\"total\":111.6,\"discounted\":true,\"discount_amount\":8.4}]','cash','','dinein','membership','24.15','359.35','0.00','0.00','13:50:45','2025-05-04','0','1','Lady Joy Porras','66',NULL),
('186','250504-140507','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":102.3,\"discounted\":true,\"discount_amount\":7.700000000000001},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dinein','membership','15.75','234.36','0.00','0.00','14:05:07','2025-05-04','0','1','Lady Joy Porras','66',NULL),
('187','250504-141348','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130}]','hold',NULL,NULL,NULL,NULL,'403.20','0.00','0.00','14:14:00','2025-05-04','0',NULL,'Walk-in Customer',NULL,NULL),
('188','250504-142518','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":102.3,\"discounted\":true,\"discount_amount\":7.700000000000001},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dinein','membership','15.75','234.36','0.00','0.00','14:25:18','2025-05-04','0','1','Lady Joy Porras','66',NULL),
('189','250504-144105','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":102.3,\"discounted\":true,\"discount_amount\":7.700000000000001}]','',NULL,'dinein','membership','7.7','114.58','0.00','0.00','14:41:05','2025-05-04','0','1','Lady Joy Porras','66',NULL),
('190','250504-144142','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":102.3,\"discounted\":true,\"discount_amount\":7.700000000000001}]','',NULL,'dinein','membership','7.7','114.58','0.00','0.00','14:41:42','2025-05-04','0','1','Lady Joy Porras','66',NULL),
('191','250504-145905','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','252.00','0.00','0.00','14:59:05','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('192','250504-145921','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein','membership','0','252.00','0.00','0.00','14:59:21','2025-05-04','0','1','Lady Joy Porras','66',NULL),
('193','250504-150858','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','252.00','0.00','0.00','15:08:58','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('194','250504-151814','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','252.00','0.00','0.00','15:18:14','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('195','250504-152150','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dinein','membership','16.1','239.57','0.00','0.00','15:21:50','2025-05-04','0','5','Nathaniel Custodio','66',NULL),
('196','250504-152226','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dinein','membership','16.1','239.57','0.00','0.00','15:22:26','2025-05-04','0','5','Nathaniel Custodio','66',NULL),
('197','250504-152408','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":65,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','604.80','0.00','0.00','15:24:08','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('198','250504-152451','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','431.20','0.00','0.00','15:24:51','2025-05-04','0',NULL,'ikaw bahala','66',NULL),
('199','250504-152626','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":92,\"discounted\":true,\"discount_amount\":23},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":92,\"discounted\":true,\"discount_amount\":23}]','',NULL,'dinein','senior','46','184.00','0.00','0.00','15:26:26','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('200','250504-153034','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','257.60','0.00','0.00','15:30:34','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('201','250504-153102','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dinein','membership','16.1','239.57','0.00','0.00','15:31:02','2025-05-04','0','5','Nathaniel Custodio','66',NULL),
('202','250504-154118','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":120.9,\"discounted\":true,\"discount_amount\":9.100000000000001}]','',NULL,'dinein','membership','25.2','374.98','0.00','0.00','15:41:18','2025-05-04','0','1','Lady Joy Porras','66',NULL),
('203','250504-154839','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','257.60','0.00','0.00','15:48:39','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('204','250504-155132','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dinein','membership','16.1','239.57','0.00','0.00','15:51:32','2025-05-04','0','1','Lady Joy Porras','66',NULL),
('205','250504-155152','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dinein','membership','16.1','239.57','0.00','0.00','15:51:52','2025-05-04','0','1','Lady Joy Porras','66',NULL),
('206','250504-155221','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":92,\"discounted\":true,\"discount_amount\":23},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":92,\"discounted\":true,\"discount_amount\":23}]','',NULL,'dinein','senior','46','184.00','0.00','0.00','15:52:21','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('207','250504-155303','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dinein','membership','16.1','239.57','0.00','0.00','15:53:03','2025-05-04','0','1','Lady Joy Porras','66',NULL),
('208','250504-160116','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dinein','membership','16.1','239.57','0.00','0.00','16:01:16','2025-05-04','0','1','Lady Joy Porras','66',NULL),
('209','250504-162446','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dinein','membership','16.1','239.57','0.00','0.00','16:24:46','2025-05-04','0','1','Lady Joy Porras','66',NULL),
('210','250504-163536','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dinein','membership','16.1','239.57','0.00','0.00','16:35:36','2025-05-04','0','1','Lady Joy Porras','66',NULL),
('211','250504-163606','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":65,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','201.60','0.00','0.00','16:36:06','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('212','250504-163707','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dinein','membership','16.1','239.57','0.00','0.00','16:37:07','2025-05-04','0','1','Lady Joy Porras','66',NULL),
('213','250504-163917','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dinein','membership','16.1','239.57','0.00','0.00','16:39:17','2025-05-04','0','1','Lady Joy Porras','66',NULL),
('214','250504-163942','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','257.60','0.00','0.00','16:39:42','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('215','250504-164023','[{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":60.45,\"discounted\":true,\"discount_amount\":4.550000000000001},{\"product_id\":\"50\",\"size_id\":\"1\",\"product_name\":\"Ham Sandwich\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":69.75,\"discounted\":true,\"discount_amount\":5.250000000000001}]','',NULL,'dinein','membership','9.8','145.82','0.00','0.00','16:40:23','2025-05-04','0','1','Lady Joy Porras','66',NULL),
('216','250504-164117','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dinein','membership','16.1','239.57','0.00','0.00','16:41:17','2025-05-04','0','1','Lady Joy Porras','66',NULL),
('217','250504-165745','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":120.9,\"discounted\":true,\"discount_amount\":9.100000000000001}]','',NULL,'dinein','membership','25.2','374.98','0.00','0.00','16:57:45','2025-05-04','0','1','Lady Joy Porras','66',NULL),
('218','250504-170203','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','403.20','0.00','0.00','17:02:03','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('219','250504-171612','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','257.60','0.00','0.00','17:16:12','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('220','250504-171636','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','403.20','0.00','0.00','17:16:36','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('221','250504-182423','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','403.20','0.00','0.00','18:24:23','2025-05-04','0',NULL,'Walk-in Customer','66',NULL),
('222','250504-182507','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":102.3,\"discounted\":true,\"discount_amount\":7.700000000000001},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dinein','membership','15.75','234.36','0.00','0.00','18:25:07','2025-05-04','0','1','Lady Joy Porras','66',NULL),
('223','250504-183148','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":120.9,\"discounted\":true,\"discount_amount\":9.100000000000001}]','',NULL,'dinein','membership','17.15','255.19','0.00','0.00','18:31:48','2025-05-04','0','1','Lady Joy Porras','66',NULL),
('224','250504-190057','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','hold',NULL,'dinein',NULL,'0','274.40','0.00','0.00','01:30:22','2025-05-05','0',NULL,'Walk-in Customer',NULL,NULL),
('225','250504-190351','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":120.9,\"discounted\":true,\"discount_amount\":9.100000000000001}]','',NULL,'dinein','membership','17.15','255.19','0.00','0.00','19:03:51','2025-05-04','0','1','Lady Joy Porras','54',NULL),
('226','250504-191216','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','257.60','0.00','0.00','19:12:16','2025-05-04','0',NULL,'Walk-in Customer','54',NULL),
('227','250504-191320','[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"16\",\"size_id\":\"1\",\"product_name\":\"Ginger Tea\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','140.00','0.00','0.00','19:13:20','2025-05-04','0',NULL,'Walk-in Customer','54',NULL),
('228','250504-012152','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','274.40','0.00','0.00','01:21:52','2025-05-05','0',NULL,'Walk-in Customer','66',NULL),
('229','250504-012240','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":46.5,\"discounted\":true,\"discount_amount\":3.5000000000000004},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":60.45,\"discounted\":true,\"discount_amount\":4.550000000000001},{\"product_id\":\"50\",\"size_id\":\"1\",\"product_name\":\"Ham Sandwich\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":69.75,\"discounted\":true,\"discount_amount\":5.250000000000001}]','',NULL,'dinein','membership','29.4','437.47','0.00','0.00','01:22:40','2025-05-05','0','1','Lady Joy Porras','66',NULL),
('230','250504-012323','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":92,\"discounted\":true,\"discount_amount\":23},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":92,\"discounted\":true,\"discount_amount\":23},{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":60,\"discounted\":true,\"discount_amount\":15}]','',NULL,'dinein','pwd','61','244.00','0.00','0.00','01:23:23','2025-05-05','0',NULL,'Herras','66',NULL),
('231','250504-012353','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','274.40','0.00','0.00','01:23:53','2025-05-05','0',NULL,'Walk-in Customer','66',NULL),
('232','250504-012834','[{\"product_id\":\"20\",\"size_id\":\"1\",\"product_name\":\"Student Pastil Meal\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"19\",\"size_id\":\"1\",\"product_name\":\"Carbonara\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"52\",\"size_id\":\"1\",\"product_name\":\"Spanish Sardines Aglio Olio w Garlic Toast\",\"size\":\"N/A\",\"quantity\":1,\"price\":95,\"total\":95,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','285.60','0.00','0.00','01:28:34','2025-05-05','0',NULL,'Walk-in Customer','66',NULL),
('233','250504-012951','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":120.9,\"discounted\":true,\"discount_amount\":9.100000000000001}]','',NULL,'dinein','membership','25.2','374.98','0.00','0.00','01:29:51','2025-05-05','0','1','Lady Joy Porras','66',NULL),
('234','250504-013140','[{\"product_id\":\"16\",\"size_id\":\"1\",\"product_name\":\"Ginger Tea\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":46.5,\"discounted\":true,\"discount_amount\":3.5000000000000004},{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":69.75,\"discounted\":true,\"discount_amount\":5.250000000000001},{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":46.5,\"discounted\":true,\"discount_amount\":3.5000000000000004},{\"product_id\":\"50\",\"size_id\":\"1\",\"product_name\":\"Ham Sandwich\",\"size\":\"N/A\",\"quantity\":3,\"price\":75,\"total\":209.25,\"discounted\":true,\"discount_amount\":5.250000000000001}]','hold',NULL,'dinein','membership','28','416.64','0.00','0.00','01:33:43','2025-05-05','0','1','Lady Joy Porras',NULL,NULL),
('235','250504-013346','[{\"product_id\":\"11\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"12\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"Medium\",\"quantity\":1,\"price\":125,\"total\":125,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"13\",\"size_id\":\"3\",\"product_name\":\"Macchiato\",\"size\":\"Medium\",\"quantity\":1,\"price\":135,\"total\":135,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"14\",\"size_id\":\"3\",\"product_name\":\"Strawberry\",\"size\":\"Medium\",\"quantity\":1,\"price\":135,\"total\":135,\"discounted\":false,\"discount_amount\":0}]','hold',NULL,'dinein',NULL,'0','571.20','0.00','0.00','01:36:51','2025-05-05','0',NULL,'Walk-in Customer','66',NULL),
('236','250504-014048','[{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":120.9,\"discounted\":true,\"discount_amount\":9.100000000000001},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dinein','membership','25.2','374.98','0.00','0.00','01:40:48','2025-05-05','0','1','Lady Joy Porras','66',NULL),
('237','250504-014137','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','hold',NULL,'dinein',NULL,'0','257.60','0.00','0.00','01:57:46','2025-05-05','0',NULL,'Walk-in Customer','66',NULL),
('238','250504-014340','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','hold',NULL,'dinein',NULL,'0','403.20','0.00','0.00','01:57:07','2025-05-05','0',NULL,'Walk-in Customer','66',NULL),
('239','250504-073027','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','274.40','0.00','0.00','07:30:27','2025-05-05','0',NULL,'Walk-in Customer','66',NULL),
('240','250504-073347','[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":65,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"50\",\"size_id\":\"1\",\"product_name\":\"Ham Sandwich\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','375.20','0.00','0.00','07:33:47','2025-05-05','0',NULL,'Walk-in Customer','66',NULL),
('241','250504-073804','[{\"product_id\":\"51\",\"size_id\":\"1\",\"product_name\":\"Spaghetti w Garlic Toast\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','95.20','0.00','0.00','07:38:04','2025-05-05','0',NULL,'Walk-in Customer','66',NULL),
('242','250504-074004','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','128.80','0.00','0.00','07:40:04','2025-05-05','0',NULL,'Walk-in Customer','66',NULL),
('243','250504-074031','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','128.80','0.00','0.00','07:40:31','2025-05-05','0',NULL,'Walk-in Customer','66',NULL),
('244','250504-074128','[{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":65,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"50\",\"size_id\":\"1\",\"product_name\":\"Ham Sandwich\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','156.80','0.00','0.00','07:41:28','2025-05-05','0',NULL,'Walk-in Customer','66',NULL),
('245','250504-074232','[{\"product_id\":\"9\",\"size_id\":\"3\",\"product_name\":\"Coffee Jelly\",\"size\":\"Medium\",\"quantity\":1,\"price\":120,\"total\":120,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','134.40','0.00','0.00','07:42:32','2025-05-05','0',NULL,'Walk-in Customer','66',NULL),
('246','250504-074500','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','257.60','0.00','0.00','07:45:00','2025-05-05','0',NULL,'Walk-in Customer','66',NULL),
('247','250504-074558','[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','84.00','0.00','0.00','07:45:58','2025-05-05','0',NULL,'Walk-in Customer','66',NULL),
('248','250504-074750','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dinein','membership','16.1','239.57','0.00','0.00','07:47:50','2025-05-05','0','1','Lady Joy Porras','66',NULL),
('249','250504-075108','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','274.40','0.00','0.00','07:51:08','2025-05-05','0',NULL,'Walk-in Customer','66',NULL),
('250','250504-075146','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":92,\"discounted\":true,\"discount_amount\":23},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":92,\"discounted\":true,\"discount_amount\":23}]','',NULL,'dinein','senior','46','184.00','0.00','0.00','07:51:46','2025-05-05','0',NULL,'Walk-in Customer','66',NULL),
('251','250505-083523','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','128.80','0.00','0.00','08:35:23','2025-05-05','0',NULL,'Walk-in Customer','66',NULL),
('252','250505-083832','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','257.60','0.00','0.00','08:38:32','2025-05-05','0',NULL,'Walk-in Customer','66',NULL),
('253','250505-083937','[{\"product_id\":\"16\",\"size_id\":\"1\",\"product_name\":\"Ginger Tea\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','56.00','0.00','0.00','08:39:37','2025-05-05','0',NULL,'Walk-in Customer','66',NULL),
('254','250505-084246','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','128.80','0.00','0.00','08:42:46','2025-05-05','0',NULL,'Walk-in Customer','66',NULL),
('255','250505-084358','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','128.80','0.00','0.00','08:43:58','2025-05-05','0',NULL,'Walk-in Customer','66',NULL),
('256','250505-084415','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','123.20','0.00','0.00','08:44:15','2025-05-05','0',NULL,'Walk-in Customer','66',NULL),
('257','250505-084601','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','128.80','0.00','0.00','08:46:01','2025-05-05','0',NULL,'Walk-in Customer','66',NULL),
('258','250507-203356','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110}]','hold',NULL,NULL,NULL,NULL,'123.20','0.00','0.00','20:34:04','2025-05-07','2',NULL,'Walk-in Customer',NULL,'dawdwa'),
('260','250509-142854','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"9\",\"size_id\":\"3\",\"product_name\":\"Coffee Jelly\",\"size\":\"Medium\",\"quantity\":null,\"price\":120,\"total\":120,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','209.82','0.00','0.00','14:28:54','2025-05-09','0',NULL,'Walk-in Customer','54',NULL),
('261','250509-143001','[{\"product_id\":\"membership\",\"size_id\":\"renewal\",\"product_name\":\"Membership Renewal Fee\",\"size\":\"N/A\",\"quantity\":null,\"price\":300,\"total\":300,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','267.86','0.00','0.00','14:30:01','2025-05-09','0',NULL,'Walk-in Customer','54',NULL),
('262','250509-144006','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','205.36','0.00','0.00','14:40:06','2025-05-09','0',NULL,'Walk-in Customer','54',NULL),
('263','250509-144031','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','102.68','0.00','0.00','14:40:31','2025-05-09','0',NULL,'Walk-in Customer','54',NULL),
('264','250509-144051','[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano\",\"size\":\"N/A\",\"quantity\":null,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','66.96','0.00','0.00','14:40:51','2025-05-09','0',NULL,'Walk-in Customer','54',NULL),
('265','250510-144032','[{\"product_id\":\"membership\",\"size_id\":\"load\",\"product_name\":\"Membership Load\",\"size\":\"N/A\",\"quantity\":null,\"price\":150,\"total\":150,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','133.93','0.00','0.00','14:40:32','2025-05-10','0',NULL,'Walk-in Customer','54',NULL),
('266','250510-151342','[{\"product_id\":\"membership\",\"size_id\":\"load\",\"product_name\":\"Membership Load\",\"size\":\"N/A\",\"quantity\":null,\"price\":200,\"total\":200,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dinein',NULL,'0','178.57','0.00','0.00','15:13:42','2025-05-10','0',NULL,'Walk-in Customer','54',NULL),
('267','250510-034321','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dinein','membership','8.05','0.00','0.00','0.00','03:43:21','2025-05-11','0','1','Lady Joy Porras','66',NULL),
('268','250510-035028','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dinein','membership','8.05','0.00','0.00','0.00','03:50:28','2025-05-11','0','1','Lady Joy Porras','66',NULL),
('269','250510-035121','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dinein','membership','8.05','0.00','0.00','0.00','03:51:21','2025-05-11','0','1','Lady Joy Porras','66',NULL),
('270','250510-035239','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dinein','membership','8.05','0.00','0.00','0.00','03:52:39','2025-05-11','0','1','Lady Joy Porras','66',NULL),
('271','250510-035501','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dinein','membership','8.05','0.00','0.00','0.00','03:55:01','2025-05-11','0','1','Lady Joy Porras','66',NULL),
('272','250510-035606','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dinein','membership','8.05','0.00','0.00','0.00','03:56:06','2025-05-11','0','1','Lady Joy Porras','66',NULL),
('273','250510-040405','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dine-in','membership','8.05','0.00','0.00','0.00','04:04:05','2025-05-11','0','1','Lady Joy Porras','66',NULL),
('274','250511-122754','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":230,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dine-in','membership','16.1','0.00','0.00','0.00','12:27:54','2025-05-11','0','1','Lady Joy Porras','66',NULL),
('275','250511-123121','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dine-in',NULL,'0','0.00','0.00','0.00','12:31:21','2025-05-11','0',NULL,'Walk-in Customer','66',NULL),
('276','250511-123525','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dine-in',NULL,'0','0.00','0.00','0.00','12:35:25','2025-05-11','0',NULL,'Walk-in Customer','66',NULL),
('277','250511-123631','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":8.05}]','',NULL,'dine-in','membership','8.05','0.00','0.00','0.00','12:36:31','2025-05-11','0','1','Lady Joy Porras','66',NULL),
('278','250511-123726','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":23}]','',NULL,'dine-in','pwd','23','0.00','0.00','0.00','12:37:26','2025-05-11','0',NULL,'dwadawadsd','66',NULL),
('279','250511-132702','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dine-in',NULL,'0','0.00','0.00','0.00','13:27:02','2025-05-11','0',NULL,'Walk-in Customer','66',NULL),
('280','250511-132712','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":3,\"price\":115,\"total\":345,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dine-in',NULL,'0','0.00','0.00','0.00','13:27:12','2025-05-11','0',NULL,'Walk-in Customer','66',NULL),
('281','250511-133845','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dine-in',NULL,'0','0.00','0.00','0.00','13:38:45','2025-05-11','0',NULL,'Walk-in Customer','66',NULL),
('282','250511-134015','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dine-in',NULL,'0','0.00','0.00','0.00','13:40:15','2025-05-11','0',NULL,'Walk-in Customer','66',NULL),
('283','250511-134104','[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dine-in',NULL,'0','0.00','0.00','0.00','13:41:04','2025-05-11','0',NULL,'Walk-in Customer','66',NULL),
('284','250511-134248','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dine-in',NULL,'0','0.00','0.00','0.00','13:42:48','2025-05-11','0',NULL,'Walk-in Customer','66',NULL),
('285','250511-135558','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dine-in',NULL,'0','115.00','0.00','0.00','13:55:58','2025-05-11','0',NULL,'Walk-in Customer','66',NULL),
('286','250511-135636','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":23}]','',NULL,'dine-in','pwd','23','79.68','0.00','0.00','13:56:36','2025-05-11','0',NULL,'dwadaw','66',NULL),
('287','250511-135751','[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dine-in',NULL,'0','75.00','0.00','0.00','13:57:51','2025-05-11','2',NULL,'Walk-in Customer','66','panis at may ipis pang lumulutang'),
('289','250511-145503','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"9\",\"size_id\":\"3\",\"product_name\":\"Coffee Jelly\",\"size\":\"Medium\",\"quantity\":1,\"price\":120,\"total\":120,\"discounted\":true,\"discount_amount\":8.4}]','',NULL,'dine-in','membership','8.4','226.60','0.00','0.00','14:55:03','2025-05-11','0','1','Lady Joy Porras','66',NULL),
('290','250511-182126','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dine-in','membership','0','110.00','0.00','0.00','18:21:26','2025-05-11','0','1','Lady Joy Porras','66',NULL),
('291','250511-184542','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":true,\"discount_amount\":7.700000000000001}]','',NULL,'dine-in','membership','7.7','102.30','0.00','0.00','18:45:42','2025-05-11','0','1','Lady Joy Porras','66',NULL),
('296','250512-211715','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115}]','hold',NULL,NULL,NULL,NULL,'128.80','0.00','0.00','21:17:22','2025-05-12','0',NULL,'Walk-in Customer','66',NULL),
('297','250512-003310','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dine-in',NULL,'0','115.00','0.00','0.00','00:33:10','2025-05-13','0',NULL,'Walk-in Customer','66',NULL),
('298','250512-021925','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"category\":\"Cold Drinks\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dine-in',NULL,'0','115.00','0.00','0.00','02:19:25','2025-05-13','0',NULL,'Walk-in Customer','66',NULL),
('299','250512-022025','[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano\",\"size\":\"N/A\",\"category\":\"Hot Drinks\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dine-in',NULL,'0','75.00','0.00','0.00','02:20:25','2025-05-13','0',NULL,'Walk-in Customer','66',NULL),
('300','250512-022034','[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake\",\"size\":\"N/A\",\"category\":\"Desserts\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dine-in',NULL,'0','195.00','0.00','0.00','02:20:34','2025-05-13','0',NULL,'Walk-in Customer','66',NULL),
('301','250512-022050','[{\"product_id\":\"19\",\"size_id\":\"1\",\"product_name\":\"Carbonara\",\"size\":\"N/A\",\"category\":\"Pasta Menu\",\"quantity\":4,\"price\":85,\"total\":340,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dine-in',NULL,'0','340.00','0.00','0.00','02:20:50','2025-05-13','0',NULL,'Walk-in Customer','66',NULL),
('302','250512-022112','[{\"product_id\":\"20\",\"size_id\":\"1\",\"product_name\":\"Student Pastil Meal\",\"size\":\"N/A\",\"category\":\"Food Menu\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dine-in',NULL,'0','75.00','0.00','0.00','02:21:12','2025-05-13','0',NULL,'Walk-in Customer','66',NULL),
('303','250512-025713','[{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"category\":\"Cold Drinks\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"9\",\"size_id\":\"3\",\"product_name\":\"Coffee Jelly\",\"size\":\"Medium\",\"category\":\"Cold Drinks\",\"quantity\":1,\"price\":120,\"total\":120,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dine-in',NULL,'0','250.00','0.00','0.00','02:57:13','2025-05-13','0',NULL,'Walk-in Customer','66',NULL),
('304','250513-094444','[{\"product_id\":\"16\",\"size_id\":\"1\",\"product_name\":\"Ginger Tea\",\"size\":\"N/A\",\"category\":\"undefined\",\"quantity\":7,\"price\":50,\"total\":350,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake\",\"size\":\"N/A\",\"category\":\"Desserts\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread\",\"size\":\"N/A\",\"category\":\"Fastfood Menu\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich\",\"size\":\"N/A\",\"category\":\"Fastfood Menu\",\"quantity\":2,\"price\":65,\"total\":130,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"50\",\"size_id\":\"1\",\"product_name\":\"Ham Sandwich\",\"size\":\"N/A\",\"category\":\"Fastfood Menu\",\"quantity\":2,\"price\":75,\"total\":150,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"51\",\"size_id\":\"1\",\"product_name\":\"Spaghetti w Garlic Toast\",\"size\":\"N/A\",\"category\":\"Pasta Menu\",\"quantity\":2,\"price\":85,\"total\":170,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"52\",\"size_id\":\"1\",\"product_name\":\"Spanish Sardines Aglio Olio w Garlic Toast\",\"size\":\"N/A\",\"category\":\"Pasta Menu\",\"quantity\":2,\"price\":95,\"total\":190,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"53\",\"size_id\":\"1\",\"product_name\":\"Sea Food Aglio Olio\",\"size\":\"N/A\",\"category\":\"Pasta Menu\",\"quantity\":2,\"price\":145,\"total\":290,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"20\",\"size_id\":\"1\",\"product_name\":\"Student Pastil Meal\",\"size\":\"N/A\",\"category\":\"Food Menu\",\"quantity\":4,\"price\":75,\"total\":300,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dine-in',NULL,'0','1825.00','0.00','0.00','09:44:44','2025-05-13','0',NULL,'Walk-in Customer','54',NULL),
('305','250516-020934','[{\"product_id\":\"16\",\"size_id\":\"1\",\"product_name\":\"Ginger Tea\",\"size\":\"N/A\",\"category\":\"undefined\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":true,\"discount_amount\":10}]','',NULL,'dine-in','pwd','10','34.64','0.00','0.00','02:09:34','2025-05-17','0',NULL,'dawd','54',NULL),
('306','250516-022814','[{\"product_id\":\"16\",\"size_id\":\"1\",\"product_name\":\"Ginger Tea\",\"size\":\"N/A\",\"category\":\"Hot Drinks\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dine-in',NULL,'0','50.00','0.00','0.00','02:28:14','2025-05-17','0',NULL,'Walk-in Customer','54',NULL),
('307','250516-022900','[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano\",\"size\":\"N/A\",\"category\":\"Hot Drinks\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":true,\"discount_amount\":15}]','',NULL,'dine-in','pwd','15','51.96','0.00','0.00','02:29:00','2025-05-17','0',NULL,'dwada','54',NULL),
('308','250516-031114','[{\"product_id\":\"membership\",\"size_id\":\"load\",\"product_name\":\"Membership Load\",\"size\":\"N/A\",\"category\":\"undefined\",\"quantity\":1,\"price\":200,\"total\":200,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dine-in',NULL,'0','200.00','0.00','0.00','03:11:14','2025-05-17','0','5','Nathaniel Custodio','66',NULL),
('309','250520-100835','[{\"product_id\":\"membership\",\"size_id\":\"load\",\"product_name\":\"Membership Load\",\"size\":\"N/A\",\"category\":\"Membership\",\"quantity\":1,\"price\":200,\"total\":200,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dine-in',NULL,'0','200.00','0.00','0.00','10:08:35','2025-05-20','0','5','Nathaniel Custodio','54',NULL),
('310','250520-102548','[{\"product_id\":\"membership\",\"size_id\":\"load\",\"product_name\":\"Membership Load\",\"size\":\"N/A\",\"category\":\"Membership\",\"quantity\":1,\"price\":200,\"total\":200,\"discounted\":false,\"discount_amount\":0}]','',NULL,'dine-in',NULL,'0','200.00','0.00','0.00','10:25:48','2025-05-20','0','5','Nathaniel Custodio','54',NULL),
('311','250520-103022','[{\"product_id\":\"membership\",\"size_id\":\"load\",\"product_name\":\"Membership Load\",\"size\":\"N/A\",\"category\":\"Membership\",\"quantity\":1,\"price\":200,\"total\":200,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false}]','',NULL,'dine-in',NULL,'0','200.00','0.00','0.00','10:30:22','2025-05-20','0','5','Nathaniel Custodio','54',NULL),
('312','250520-111709','[{\"product_id\":\"membership\",\"size_id\":\"load\",\"product_name\":\"Membership Load\",\"size\":\"N/A\",\"category\":\"Membership\",\"quantity\":1,\"price\":200,\"total\":200,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','200.00','0.00','0.00','11:17:09','2025-05-20','0','5','Nathaniel Custodio','54',NULL),
('313','250520-111910','[{\"product_id\":\"membership\",\"size_id\":\"load\",\"product_name\":\"Membership Load\",\"size\":\"N/A\",\"category\":\"Membership\",\"quantity\":1,\"price\":200,\"total\":200,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','200.00','0.00','0.00','11:19:10','2025-05-20','0','5','Nathaniel Custodio','54',NULL),
('315','250825-223353','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte (20%)\",\"size\":\"Medium\",\"quantity\":3,\"price\":115,\"total\":345,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','345.00','0.00','0.00','22:33:53','2025-08-25','0',NULL,'Walk-in Customer','66',NULL),
('316','250910-010836','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"53\",\"size_id\":\"1\",\"product_name\":\"Sea Food Aglio Olio (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":145,\"total\":145,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','260.00','0.00','0.00','01:08:36','2025-09-11','0',NULL,'Walk-in Customer','66',NULL),
('317','250911-001015','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread (20%)\",\"size\":\"N/A\",\"quantity\":3,\"price\":50,\"total\":150,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','450.00','0.00','0.00','00:10:15','2025-09-12','0',NULL,'Walk-in Customer','66',NULL),
('318','250914-154835','[{\"product_id\":\"16\",\"size_id\":\"1\",\"product_name\":\"Ginger Tea (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','165.00','0.00','0.00','15:48:35','2025-09-14','0',NULL,'Walk-in Customer','66',NULL),
('319','250927-035326','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"24\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"51\",\"size_id\":\"1\",\"product_name\":\"Spaghetti w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','305.00','0.00','0.00','03:53:26','2025-09-28','0',NULL,'Walk-in Customer','54',NULL),
('320','250927-035440','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":65,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"51\",\"size_id\":\"1\",\"product_name\":\"Spaghetti w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"20\",\"size_id\":\"1\",\"product_name\":\"Student Pastil Meal (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','585.00','0.00','0.00','03:54:40','2025-09-28','0',NULL,'Walk-in Customer','54',NULL),
('321','250927-035557','[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich (20%)\",\"size\":\"N/A\",\"quantity\":5,\"price\":65,\"total\":325,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":5,\"price\":115,\"total\":575,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','1095.00','0.00','0.00','03:55:57','2025-09-28','0',NULL,'Walk-in Customer','54',NULL),
('322','250927-040307','[{\"product_id\":\"51\",\"size_id\":\"1\",\"product_name\":\"Spaghetti w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"52\",\"size_id\":\"1\",\"product_name\":\"Spanish Sardines Aglio Olio w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":95,\"total\":95,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"19\",\"size_id\":\"1\",\"product_name\":\"Carbonara (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"53\",\"size_id\":\"1\",\"product_name\":\"Sea Food Aglio Olio (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":145,\"total\":145,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','410.00','0.00','0.00','04:03:07','2025-09-28','0',NULL,'Walk-in Customer','54',NULL),
('323','250927-040412','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte (20%)\",\"size\":\"Medium\",\"category\":\"Cold Drinks\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"category\":\"Cold Drinks\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"category\":\"Cold Drinks\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','340.00','0.00','0.00','04:04:12','2025-09-28','0',NULL,'Walk-in Customer','54',NULL),
('324','250928-005153','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','230.00','0.00','0.00','00:51:54','2025-09-29','0',NULL,'Walk-in Customer','54',NULL),
('325','250928-010418','[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','270.00','0.00','0.00','01:04:19','2025-09-29','0',NULL,'Walk-in Customer','54',NULL),
('326','250928-010456','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','230.00','0.00','0.00','01:04:56','2025-09-29','0',NULL,'Walk-in Customer','54',NULL),
('327','250928-013803','[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','360.00','0.00','0.00','01:38:03','2025-09-29','0',NULL,'Walk-in Customer','54',NULL),
('328','251001-182353','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','128.80','0.00','0.00','18:23:53','2025-10-01','0',NULL,'Walk-in Customer','70',NULL),
('329','251003-183555','[{\"product_id\":\"9\",\"size_id\":\"3\",\"product_name\":\"Coffee Jelly (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":120,\"total\":120,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','134.40','0.00','0.00','18:35:55','2025-10-03','0',NULL,'Walk-in Customer','70',NULL),
('330','251003-040818','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','252.00','0.00','0.00','04:08:18','2025-10-04','0',NULL,'Walk-in Customer','70',NULL),
('331','251003-041128','[{\"product_id\":\"21\",\"size_id\":\"3\",\"product_name\":\"Lemonade (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','84.00','0.00','0.00','04:11:28','2025-10-04','0',NULL,'Walk-in Customer','70',NULL),
('332','251005-190501','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in','membership','0','128.80','0.00','0.00','19:05:01','2025-10-05','0','5','Nathaniel Custodio','70',NULL),
('333','251005-190550','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in','membership','0','252.00','0.00','0.00','19:05:50','2025-10-05','0','5','Nathaniel Custodio','70',NULL),
('334','251005-191800','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":65,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in','membership','0','201.60','0.00','0.00','19:18:00','2025-10-05','0','1','Lady Joy Porras','70',NULL),
('335','251005-234928','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"20\",\"size_id\":\"1\",\"product_name\":\"Student Pastil Meal (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','459.20','0.00','0.00','23:49:29','2025-10-05','0',NULL,'Walk-in Customer','70',NULL),
('336','251005-235017','[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"19\",\"size_id\":\"1\",\"product_name\":\"Carbonara (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"51\",\"size_id\":\"1\",\"product_name\":\"Spaghetti w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"52\",\"size_id\":\"1\",\"product_name\":\"Spanish Sardines Aglio Olio w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":95,\"total\":95,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','599.20','0.00','0.00','23:50:18','2025-10-05','0',NULL,'Walk-in Customer','70',NULL),
('337','251005-033529','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":23,\"vat_exempt\":true,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in','pwd','23','467.20','0.00','0.00','03:35:29','2025-10-06','0',NULL,'12312','70',NULL),
('338','251008-213830','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"16\",\"size_id\":\"1\",\"product_name\":\"Ginger Tea (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','604.80','0.00','0.00','21:38:30','2025-10-08','0',NULL,'Walk-in Customer','54',NULL),
('339','251008-214147','[{\"product_id\":\"9\",\"size_id\":\"3\",\"product_name\":\"Coffee Jelly (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":120,\"total\":120,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"8\",\"size_id\":\"3\",\"product_name\":\"Macchiato (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":120,\"total\":120,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino (20%)\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"21\",\"size_id\":\"3\",\"product_name\":\"Lemonade (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"19\",\"size_id\":\"1\",\"product_name\":\"Carbonara (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"51\",\"size_id\":\"1\",\"product_name\":\"Spaghetti w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"52\",\"size_id\":\"1\",\"product_name\":\"Spanish Sardines Aglio Olio w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":2,\"price\":95,\"total\":190,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"20\",\"size_id\":\"1\",\"product_name\":\"Student Pastil Meal (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"50\",\"size_id\":\"1\",\"product_name\":\"Ham Sandwich (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','1344.00','0.00','0.00','21:41:47','2025-10-08','0',NULL,'Walk-in Customer','54',NULL),
('340','251010-235549','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"9\",\"size_id\":\"3\",\"product_name\":\"Coffee Jelly (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":120,\"total\":120,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":2,\"price\":195,\"total\":390,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','817.60','0.00','0.00','23:55:49','2025-10-10','0',NULL,'Walk-in Customer','75',NULL),
('341','251010-022729','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','128.80','0.00','0.00','02:27:29','2025-10-11','0',NULL,'Walk-in Customer','75',NULL),
('342','251010-031654','[{\"product_id\":\"9\",\"size_id\":\"3\",\"product_name\":\"Coffee Jelly (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":120,\"total\":120,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','134.40','0.00','0.00','03:16:54','2025-10-11','0',NULL,'Walk-in Customer','75',NULL),
('343','251010-032029','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','128.80','0.00','0.00','03:20:29','2025-10-11','0',NULL,'Walk-in Customer','75',NULL),
('344','251010-035248','[{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','56.00','0.00','0.00','03:52:49','2025-10-11','0',NULL,'Walk-in Customer','75',NULL),
('345','251010-040335','[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','218.40','0.00','0.00','04:03:36','2025-10-11','0',NULL,'Walk-in Customer','75',NULL),
('346','251010-040525','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','128.80','0.00','0.00','04:05:25','2025-10-11','0',NULL,'Walk-in Customer','75',NULL),
('347','251010-041716','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','04:17:16','2025-10-11','0',NULL,'Walk-in Customer','75',NULL),
('348','251010-042043','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','128.80','0.00','0.00','04:20:43','2025-10-11','0',NULL,'Walk-in Customer','75',NULL),
('349','251010-042253','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','128.80','0.00','0.00','04:22:53','2025-10-11','0',NULL,'Walk-in Customer','75',NULL),
('350','251010-042345','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','128.80','0.00','0.00','04:23:45','2025-10-11','0',NULL,'Walk-in Customer','75',NULL),
('351','251010-043206','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','04:32:06','2025-10-11','0',NULL,'Walk-in Customer','75',NULL),
('352','251010-043435','[{\"product_id\":\"10\",\"size_id\":\"3\",\"product_name\":\"Latte (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','128.80','0.00','0.00','04:34:35','2025-10-11','0',NULL,'Walk-in Customer','75',NULL),
('353','251010-043530','[{\"product_id\":\"21\",\"size_id\":\"3\",\"product_name\":\"Lemonade (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','84.00','0.00','0.00','04:35:30','2025-10-11','0',NULL,'Walk-in Customer','75',NULL),
('354','251010-043610','[{\"product_id\":\"21\",\"size_id\":\"3\",\"product_name\":\"Lemonade (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','84.00','0.00','0.00','04:36:10','2025-10-11','0',NULL,'Walk-in Customer','75',NULL),
('355','251010-043656','[{\"product_id\":\"21\",\"size_id\":\"3\",\"product_name\":\"Lemonade (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','84.00','0.00','0.00','04:36:57','2025-10-11','0',NULL,'Walk-in Customer','75',NULL),
('356','251010-044323','[{\"product_id\":\"21\",\"size_id\":\"3\",\"product_name\":\"Lemonade (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','84.00','0.00','0.00','04:43:23','2025-10-11','0',NULL,'Walk-in Customer','75',NULL),
('357','251010-044422','[{\"product_id\":\"21\",\"size_id\":\"3\",\"product_name\":\"Lemonade (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','84.00','0.00','0.00','04:44:22','2025-10-11','0',NULL,'Walk-in Customer','75',NULL),
('358','251010-044546','[{\"product_id\":\"14\",\"size_id\":\"3\",\"product_name\":\"Strawberry (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":135,\"total\":135,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','151.20','0.00','0.00','04:45:46','2025-10-11','0',NULL,'Walk-in Customer','75',NULL),
('359','251010-045053','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','04:50:53','2025-10-11','0',NULL,'Walk-in Customer','75',NULL),
('360','251010-045201','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','04:52:01','2025-10-11','0',NULL,'Walk-in Customer','75',NULL),
('361','251010-050316','[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','84.00','0.00','0.00','05:03:16','2025-10-11','0',NULL,'Walk-in Customer','54',NULL),
('362','251010-050925','[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','84.00','0.00','0.00','05:09:25','2025-10-11','0',NULL,'Walk-in Customer','54',NULL),
('363','251010-052704','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','05:27:04','2025-10-11','0',NULL,'Walk-in Customer','54',NULL),
('364','251010-053043','[{\"product_id\":\"21\",\"size_id\":\"3\",\"product_name\":\"Lemonade (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','84.00','0.00','0.00','05:30:43','2025-10-11','0',NULL,'Walk-in Customer','54',NULL),
('365','251010-053119','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','05:31:19','2025-10-11','0',NULL,'Walk-in Customer','54',NULL),
('366','251010-053846','[{\"product_id\":\"10\",\"size_id\":\"3\",\"product_name\":\"Latte (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"11\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"51\",\"size_id\":\"1\",\"product_name\":\"Spaghetti w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','352.80','0.00','0.00','05:38:46','2025-10-11','0',NULL,'Walk-in Customer','54',NULL),
('367','251010-054710','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','05:47:10','2025-10-11','0',NULL,'Walk-in Customer','54',NULL),
('368','251010-055628','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"51\",\"size_id\":\"1\",\"product_name\":\"Spaghetti w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','218.40','0.00','0.00','05:56:28','2025-10-11','0',NULL,'Walk-in Customer','54',NULL),
('369','251010-060335','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":65,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"52\",\"size_id\":\"1\",\"product_name\":\"Spanish Sardines Aglio Olio w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":95,\"total\":95,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','302.40','0.00','0.00','06:03:35','2025-10-11','0',NULL,'Walk-in Customer','54',NULL),
('370','251010-060522','[{\"product_id\":\"52\",\"size_id\":\"1\",\"product_name\":\"Spanish Sardines Aglio Olio w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":95,\"total\":95,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"51\",\"size_id\":\"1\",\"product_name\":\"Spaghetti w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"53\",\"size_id\":\"1\",\"product_name\":\"Sea Food Aglio Olio (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":145,\"total\":145,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','364.00','0.00','0.00','06:05:22','2025-10-11','0',NULL,'Walk-in Customer','54',NULL),
('371','251010-060625','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"51\",\"size_id\":\"1\",\"product_name\":\"Spaghetti w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"52\",\"size_id\":\"1\",\"product_name\":\"Spanish Sardines Aglio Olio w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":95,\"total\":95,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','324.80','0.00','0.00','06:06:25','2025-10-11','0',NULL,'Walk-in Customer','54',NULL),
('372','251010-060906','[{\"product_id\":\"52\",\"size_id\":\"1\",\"product_name\":\"Spanish Sardines Aglio Olio w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":95,\"total\":95,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','106.40','0.00','0.00','06:09:06','2025-10-11','0',NULL,'Walk-in Customer','54',NULL),
('373','251010-061020','[{\"product_id\":\"21\",\"size_id\":\"3\",\"product_name\":\"Lemonade (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"52\",\"size_id\":\"1\",\"product_name\":\"Spanish Sardines Aglio Olio w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":95,\"total\":95,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','190.40','0.00','0.00','06:10:20','2025-10-11','0',NULL,'Walk-in Customer','54',NULL),
('374','251010-061327','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"52\",\"size_id\":\"1\",\"product_name\":\"Spanish Sardines Aglio Olio w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":95,\"total\":95,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','235.20','0.00','0.00','06:13:27','2025-10-11','0',NULL,'Walk-in Customer','54',NULL),
('375','251011-105343','[{\"product_id\":\"new\",\"size_id\":\"member\",\"product_name\":\"New Membership Registration\",\"size\":\"N/A\",\"quantity\":1,\"price\":500,\"total\":500,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','560.00','0.00','0.00','10:53:43','2025-10-11','0',NULL,'Walk-in Customer','54',NULL),
('376','251011-105358','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":null,\"price\":110,\"total\":0,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','hold',NULL,'dine-in',NULL,'0','0.00','0.00','0.00','10:56:14','2025-10-11','0',NULL,'Walk-in Customer','54',NULL),
('377','251014-144009','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":65,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"20\",\"size_id\":\"1\",\"product_name\":\"Student Pastil Meal (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','459.20','0.00','0.00','14:40:09','2025-10-14','0',NULL,'Walk-in Customer','54',NULL),
('378','251014-144059','[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"20\",\"size_id\":\"1\",\"product_name\":\"Student Pastil Meal (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"19\",\"size_id\":\"1\",\"product_name\":\"Carbonara (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','520.80','0.00','0.00','14:40:59','2025-10-14','0',NULL,'Walk-in Customer','54',NULL),
('379','251014-111055','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','252.00','0.00','0.00','11:10:57','2025-10-14','0',NULL,'Walk-in Customer','54',NULL),
('380','251015-124922','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','12:49:22','2025-10-15','0',NULL,'Walk-in Customer','54',NULL),
('381','251015-125341','[{\"product_id\":\"13\",\"size_id\":\"3\",\"product_name\":\"Macchiato (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":135,\"total\":135,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','151.20','0.00','0.00','12:53:41','2025-10-15','0',NULL,'Walk-in Customer','54',NULL),
('382','251015-131049','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','13:10:49','2025-10-15','0',NULL,'Walk-in Customer','54',NULL),
('383','251015-025048','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','02:50:48','2025-10-16','0',NULL,'Walk-in Customer','54',NULL),
('384','251015-025113','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','128.80','0.00','0.00','02:51:13','2025-10-16','0',NULL,'Walk-in Customer','54',NULL),
('385','251015-025134','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','02:51:34','2025-10-16','0',NULL,'Walk-in Customer','54',NULL),
('386','251015-025237','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','02:52:37','2025-10-16','0',NULL,'Walk-in Customer','54',NULL),
('387','251015-025303','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','02:53:03','2025-10-16','0',NULL,'Walk-in Customer','54',NULL),
('388','251015-030150','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','03:01:50','2025-10-16','0',NULL,'Walk-in Customer','54',NULL),
('389','251015-030231','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','03:02:31','2025-10-16','0',NULL,'Walk-in Customer','54',NULL),
('390','251015-032319','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','03:23:19','2025-10-16','0',NULL,'Walk-in Customer','54',NULL),
('391','251015-040212','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','04:02:12','2025-10-16','0',NULL,'Walk-in Customer','54',NULL),
('393','251015-041442','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','04:14:42','2025-10-16','0',NULL,'Walk-in Customer','54',NULL),
('394','251015-041830','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','04:18:30','2025-10-16','0',NULL,'Walk-in Customer','54',NULL),
('396','251015-043512','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','04:35:12','2025-10-16','0',NULL,'Walk-in Customer','54',NULL),
('397','251015-044719','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','04:47:19','2025-10-16','0',NULL,'Walk-in Customer','54',NULL),
('398','251015-052834','[{\"product_id\":\"13\",\"size_id\":\"3\",\"product_name\":\"Macchiato (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":135,\"total\":135,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','151.20','0.00','0.00','05:28:34','2025-10-16','0',NULL,'Walk-in Customer','54',NULL),
('399','251016-173441','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":0,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','hold',NULL,'dine-in',NULL,'0','0.00','0.00','0.00','17:35:23','2025-10-16','0',NULL,'Walk-in Customer','54',NULL),
('400','251016-173628','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":true,\"discount_amount\":7.700000000000001,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in','membership','7.7','115.50','0.00','0.00','17:36:28','2025-10-16','0','5','Nathaniel Custodio','54',NULL),
('401','251016-173736','[{\"product_id\":\"new\",\"size_id\":\"member\",\"product_name\":\"New Membership Registration\",\"size\":\"N/A\",\"quantity\":1,\"price\":500,\"total\":500,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','560.00','0.00','0.00','17:37:36','2025-10-16','0',NULL,'Walk-in Customer','54',NULL),
('402','251016-173805','[{\"product_id\":\"membership\",\"size_id\":\"renewal\",\"product_name\":\"Membership Renewal Fee\",\"size\":\"N/A\",\"quantity\":1,\"price\":300,\"total\":300,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','336.00','0.00','0.00','17:38:05','2025-10-16','0',NULL,'Walk-in Customer','54',NULL),
('403','251016-225848','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','252.00','0.00','0.00','22:58:48','2025-10-16','0',NULL,'Walk-in Customer','54',NULL),
('404','251016-230151','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','128.80','0.00','0.00','23:01:51','2025-10-16','0',NULL,'Walk-in Customer','54',NULL),
('406','251016-231323','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":3,\"price\":115,\"total\":345,\"discounted\":true,\"discount_amount\":8.05,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in','membership','24.15','485.45','0.00','0.00','23:13:23','2025-10-16','0','5','Nathaniel Custodio','54',NULL),
('407','251016-231722','[{\"product_id\":\"membership\",\"size_id\":\"renewal\",\"product_name\":\"Membership Renewal Fee\",\"size\":\"N/A\",\"quantity\":1,\"price\":300,\"total\":300,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','336.00','0.00','0.00','23:17:22','2025-10-16','0',NULL,'Walk-in Customer','54',NULL),
('408','251016-234120','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','128.80','0.00','0.00','23:41:20','2025-10-16','0',NULL,'Walk-in Customer','54',NULL),
('409','251016-234225','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','23:42:25','2025-10-16','0',NULL,'Walk-in Customer','54',NULL),
('410','251016-234309','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','128.80','0.00','0.00','23:43:09','2025-10-16','0',NULL,'Walk-in Customer','54',NULL),
('411','251016-000801','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":3,\"price\":110,\"total\":330,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','369.60','0.00','0.00','00:08:01','2025-10-17','0',NULL,'Walk-in Customer','54',NULL),
('416','251020-133547','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','hold',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','13:41:37','2025-10-20','0',NULL,'Walk-in Customer','54',NULL),
('417','251023-234435','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','397.60','0.00','0.00','23:44:35','2025-10-23','0',NULL,'Walk-in Customer','54',NULL),
('418','251023-234527','[{\"product_id\":\"20\",\"size_id\":\"1\",\"product_name\":\"Student Pastil Meal (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"50\",\"size_id\":\"1\",\"product_name\":\"Ham Sandwich (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','252.00','0.00','0.00','23:45:27','2025-10-23','0',NULL,'Walk-in Customer','54',NULL),
('419','251023-234548','[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":65,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','431.20','0.00','0.00','23:45:48','2025-10-23','0',NULL,'Walk-in Customer','54',NULL),
('420','251023-015753','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','335.00','0.00','0.00','01:57:53','2025-10-24','0',NULL,'Walk-in Customer','54',NULL),
('421','251023-020232','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"4\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Large\",\"quantity\":1,\"price\":120,\"total\":120,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','230.00','0.00','0.00','02:02:32','2025-10-24','0',NULL,'Walk-in Customer','54',NULL),
('422','251023-022833','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"12\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":125,\"total\":125,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"11\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','350.00','0.00','0.00','02:28:33','2025-10-24','0',NULL,'Walk-in Customer','54',NULL),
('423','251023-024046','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"12\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":125,\"total\":125,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"11\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"10\",\"size_id\":\"3\",\"product_name\":\"Latte (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','603.20','0.00','0.00','02:40:46','2025-10-24','0',NULL,'Walk-in Customer','54',NULL),
('424','251024-154259','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"12\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":125,\"total\":125,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','378.20','0.00','0.00','15:42:59','2025-10-24','0',NULL,'Walk-in Customer','54',NULL),
('425','251024-154526','[{\"product_id\":\"13\",\"size_id\":\"3\",\"product_name\":\"Macchiato (20%)\",\"size\":\"Medium\",\"quantity\":4,\"price\":135,\"total\":540,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','540.00','0.00','0.00','15:45:27','2025-10-24','0',NULL,'Walk-in Customer','54',NULL),
('426','251024-001029','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":8.05,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in','membership','8.05','106.95','0.00','0.00','00:10:29','2025-10-25','0','1','Lady Joy Porras','54',NULL),
('427','251024-002921','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":8.05,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in','membership','8.05','106.95','0.00','0.00','00:29:21','2025-10-25','0','1','Lady Joy Porras','54',NULL),
('428','251024-012908','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','115.00','0.00','0.00','01:29:08','2025-10-25','0',NULL,'Walk-in Customer','54',NULL),
('429','251024-013013','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in','membership','0','238.20','0.00','0.00','01:30:13','2025-10-25','0','1','Lady Joy Porras','54',NULL),
('430','251024-013906','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":65,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"50\",\"size_id\":\"1\",\"product_name\":\"Ham Sandwich (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in','membership','0','373.20','0.00','0.00','01:39:06','2025-10-25','0','1','Lady Joy Porras','54',NULL),
('431','251024-020235','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','110.00','0.00','0.00','02:02:35','2025-10-25','2',NULL,'Walk-in Customer','54','lasang panis yung gatas'),
('432','251024-021452','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','115.00','0.00','0.00','02:14:52','2025-10-25','0',NULL,'Walk-in Customer','54',NULL),
('433','251024-051214','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":true,\"discount_amount\":7.700000000000001,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in','membership','7.7','238.70','0.00','0.00','05:12:14','2025-10-25','0','1','Lady Joy Porras','54',NULL),
('436','251025-104549','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','hold',NULL,'dine-in',NULL,'0','238.20','0.00','0.00','10:53:35','2025-10-25','0',NULL,'Walk-in Customer','54',NULL),
('437','251025-105226','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','hold',NULL,'dine-in',NULL,'0','238.20','0.00','0.00','10:53:23','2025-10-25','0',NULL,'Walk-in Customer','54',NULL),
('439','251025-112718','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','hold',NULL,'dine-in',NULL,'0','252.00','0.00','0.00','11:30:54','2025-10-25','0',NULL,'Walk-in Customer','54',NULL),
('442','251025-121407','[{\"product_id\":\"10\",\"size_id\":\"3\",\"product_name\":\"Latte (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','115.00','0.00','0.00','12:14:07','2025-10-25','0',NULL,'Walk-in Customer','54',NULL),
('443','251025-121505','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','110.00','0.00','0.00','12:15:05','2025-10-25','0',NULL,'Walk-in Customer','54',NULL),
('444','251025-122301','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','12:23:01','2025-10-25','0',NULL,'Walk-in Customer','54',NULL),
('445','251026-202911','[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','270.00','0.00','0.00','20:29:11','2025-10-26','0',NULL,'Walk-in Customer','55',NULL),
('446','251026-203001','[{\"product_id\":\"membership\",\"size_id\":\"load\",\"product_name\":\"Membership Load\",\"size\":\"N/A\",\"quantity\":1,\"price\":200,\"total\":200,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','200.00','0.00','0.00','20:30:01','2025-10-26','0','1','Lady Joy Porras','55',NULL),
('447','251026-203552','[{\"product_id\":\"membership\",\"size_id\":\"load\",\"product_name\":\"Membership Load\",\"size\":\"N/A\",\"quantity\":1,\"price\":100,\"total\":100,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','100.00','0.00','0.00','20:35:52','2025-10-26','0','1','Lady Joy Porras','54',NULL),
('448','251026-205834','[{\"product_id\":\"membership\",\"size_id\":\"load\",\"product_name\":\"Membership Load\",\"size\":\"N/A\",\"quantity\":1,\"price\":100,\"total\":100,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','100.00','0.00','0.00','20:58:34','2025-10-26','0','5','Nathaniel Custodio','54',NULL),
('449','251026-213549','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":true,\"discount_amount\":7.700000000000001,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in','membership','7.7','238.70','0.00','0.00','21:35:49','2025-10-26','0','5','Nathaniel Custodio','54',NULL),
('450','251026-213706','[{\"product_id\":\"new\",\"size_id\":\"member\",\"product_name\":\"New Membership Registration\",\"size\":\"N/A\",\"quantity\":1,\"price\":500,\"total\":500,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','560.00','0.00','0.00','21:37:06','2025-10-26','0',NULL,'Walk-in Customer','54',NULL),
('451','251026-213852','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','21:38:52','2025-10-26','0',NULL,'Walk-in Customer','54',NULL),
('452','251026-213853','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"8\",\"size_id\":\"3\",\"product_name\":\"Macchiato (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":120,\"total\":120,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','hold',NULL,'dine-in',NULL,'0','230.00','0.00','0.00','21:40:45','2025-10-26','2',NULL,'Walk-in Customer','54','lasang daga'),
('453','251026-215957','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','',NULL,'dine-in',NULL,'0','123.20','0.00','0.00','21:59:57','2025-10-26','0',NULL,'Walk-in Customer','55',NULL);

--
-- Table structure for table `vat`
--
DROP TABLE IF EXISTS `vat`;
CREATE TABLE `vat` (
  `vat_id` int(5) NOT NULL AUTO_INCREMENT,
  `tax_rate` decimal(5,2) NOT NULL DEFAULT 12.00,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`vat_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vat`
--
INSERT INTO `vat` VALUES
('1','12.00','2025-10-24 17:43:33','54');

--
-- Table structure for table `vat_exempt`
--
DROP TABLE IF EXISTS `vat_exempt`;
CREATE TABLE `vat_exempt` (
  `vatExempt_id` int(10) NOT NULL AUTO_INCREMENT,
  `vat_exampt` varchar(128) NOT NULL,
  PRIMARY KEY (`vatExempt_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vat_exempt`
--
INSERT INTO `vat_exempt` VALUES
('1','Yes'),
('2','No');

--
-- Table structure for table `vatable`
--
DROP TABLE IF EXISTS `vatable`;
CREATE TABLE `vatable` (
  `vat_id` int(10) NOT NULL AUTO_INCREMENT,
  `isVatable` varchar(127) NOT NULL,
  PRIMARY KEY (`vat_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vatable`
--
INSERT INTO `vatable` VALUES
('1','vat'),
('2','non-vat');

--
-- Table structure for table `void_logs`
--
DROP TABLE IF EXISTS `void_logs`;
CREATE TABLE `void_logs` (
  `log_id` int(11) NOT NULL AUTO_INCREMENT,
  `transaction_id` varchar(50) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `approver` int(11) NOT NULL,
  `reason` text NOT NULL,
  `void_date` datetime NOT NULL,
  PRIMARY KEY (`log_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `void_logs`
--
INSERT INTO `void_logs` VALUES
('1','250511-135751','66','54','panis at may ipis pang lumulutang dwadasbd wasd wadsad wasd wasdwa sdsa','2025-05-11 14:15:20'),
('2','250504-125552','70','70','lasang panis','2025-09-30 23:19:46'),
('3','250507-203356','54','54','dawdwa','2025-10-11 10:58:04'),
('4','251024-020235','54','54','lasang panis yung gatas','2025-10-25 02:03:15'),
('5','251026-213853','55','54','lasang daga','2025-10-26 21:42:03');

--
-- Table structure for table `vw_discount_verifications`
--
DROP TABLE IF EXISTS `vw_discount_verifications`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_discount_verifications` AS select `dv`.`verification_id` AS `verification_id`,`dv`.`transaction_id` AS `transaction_id`,`dv`.`discount_type` AS `discount_type`,`dv`.`customer_name` AS `customer_name`,`dv`.`id_number` AS `id_number`,`dv`.`osca_number` AS `osca_number`,`dv`.`booklet_number` AS `booklet_number`,concat(`e`.`fname`,' ',`e`.`lname`) AS `verified_by_name`,`dv`.`verification_date` AS `verification_date`,`t`.`total` AS `transaction_amount`,`t`.`date` AS `transaction_date` from ((`discount_verifications` `dv` left join `employee` `e` on(`dv`.`verified_by` = `e`.`employee_id`)) left join `transactiontb` `t` on(`dv`.`transaction_id` = `t`.`transactionID`));

--
-- Dumping data for table `vw_discount_verifications`
--
INSERT INTO `vw_discount_verifications` VALUES
('1','251105-055952','seniorcitizendiscount','Lola bashang','842632','','','Diana Jacobs','2025-11-06 06:00:19',NULL,NULL),
('2','251105-060055','pwddiscount','Nico','8953623','','','Diana Jacobs','2025-11-06 06:01:46',NULL,NULL),
('3','251105-060201','pwddiscount','Bruce Wayne','9746223','','','Diana Jacobs','2025-11-06 06:04:56',NULL,NULL),
('4','251105-073015','pwddiscount','dwadwa','3213213',NULL,NULL,'Diana Jacobs','2025-11-06 07:30:27',NULL,NULL),
('5','251105-073046','pwddiscount','dwadwa','312321312',NULL,NULL,'Diana Jacobs','2025-11-06 07:30:53',NULL,NULL);

--
-- Table structure for table `vwcategory`
--
DROP TABLE IF EXISTS `vwcategory`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vwcategory` AS select `s`.`subcat_id` AS `subcat_id`,`c`.`category_id` AS `category_id`,`c`.`category` AS `category`,`s`.`subName` AS `subName` from (`subcat_tb` `s` join `category` `c` on(`s`.`cat_id` = `c`.`category_id`));

--
-- Dumping data for table `vwcategory`
--
INSERT INTO `vwcategory` VALUES
('1','1','Cold Drinks','Cold Coffee'),
('2','1','Cold Drinks','Affogato'),
('3','1','Cold Drinks','Fruit Tea'),
('4','2','Hot Drinks','Hot Coffee'),
('5','2','Hot Drinks','Tea'),
('6','4','Fastfood Menu','Snacks'),
('7','6','Food Menu','Rice Meals'),
('8','3','Desserts','N/A'),
('9','5','Pasta Menu','N/A');

--
-- Table structure for table `vwdiscount`
--
DROP TABLE IF EXISTS `vwdiscount`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vwdiscount` AS select `d`.`discount_id` AS `discount_id`,`d`.`disc_name` AS `disc_name`,`d`.`discount_rate` AS `discount`,`s`.`status` AS `status`,`d`.`isActive` AS `isActive`,`d`.`isDeleted` AS `isDeleted` from (`discount` `d` join `status` `s` on(`d`.`status` = `s`.`status_id`));

--
-- Dumping data for table `vwdiscount`
--
INSERT INTO `vwdiscount` VALUES
('2','Senior Citizen','10','Active','1','0');

--
-- Table structure for table `vwemployee`
--
DROP TABLE IF EXISTS `vwemployee`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vwemployee` AS select `e`.`employee_id` AS `employee_id`,`e`.`image_path` AS `image_path`,concat(`e`.`fname`,' ',`e`.`lname`) AS `name`,`e`.`phone_number` AS `phone_number`,`e`.`user_name` AS `user_name`,`e`.`pass_word` AS `pass_word`,`r`.`role` AS `role`,`e`.`isActive` AS `isActive`,`e`.`isDeleted` AS `isDeleted`,`s`.`status` AS `status` from ((`employee` `e` join `role` `r` on(`e`.`roleID` = `r`.`roleID`)) left join `status` `s` on(`e`.`status` = `s`.`status_id`));

--
-- Dumping data for table `vwemployee`
--
INSERT INTO `vwemployee` VALUES
('54','67f6954243472.jpg','Nathaniel Custodio','09472382322','admin','7c4a8d09ca3762af61e59520943dc26494f8941b','Admin','1','0','Active'),
('70',NULL,'Nathaniel Custodio','0','123','40bd001563085fc35165329ea1ff5c5ecbdbbeef','Admin','0','1','Active'),
('75','68f10faf839ac.png','Testing Testing','09326362223','Testing','c44ef0ac9d6c00bc9dc06ae63de70db0ab91180d','Admin','1','0','Active'),
('55','67f6957a9d3e2.jpg','Jodhea Falcontinin','09327362362','Jodhea','f5a27ca5c3a3e4a522114c71e215bd92865ec21c','Cashier','1','0','Active'),
('64','67ef7cd1cc78a.png','Nathaniel Falcontinin','0','cashier','cec5c3acf88e20ab1b89f28a5baf4939ed7ffde4','Cashier','1','0','Active'),
('65','67f69e9f2014c.jpg','Emma Myers','09373527382','Myers','','Cashier','1','0','Active'),
('66','68167a5dd9cb3.jpg','Natalie Damo','09499374690','Natalie123','151bb29de8077daa216769ab856c8c5c2adde0ea','Cashier','1','0','Active'),
('71',NULL,'Diana Jacobs','09362365261','admin123','64798a0a3f96afba8f94f2e5c1bfc649e56fd250','Cashier','1','0','Active');

--
-- Table structure for table `vwingredient`
--
DROP TABLE IF EXISTS `vwingredient`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vwingredient` AS select `i`.`id` AS `id`,`i`.`name` AS `name`,`iu`.`unit_name` AS `unit_name`,`i`.`current_stock` AS `current_stock`,`i`.`description` AS `description`,`i`.`cost` AS `cost`,`i`.`created_at` AS `created_at` from (`ingredients` `i` join `ingredient_units` `iu` on(`i`.`unit` = `iu`.`id`));

--
-- Dumping data for table `vwingredient`
--
INSERT INTO `vwingredient` VALUES
('1','Milk','ml','27','','130.00','2025-07-14 13:59:22'),
('2','Syrups','ml','56','','150.00','2025-07-14 14:03:09'),
('3','Cup','Pc/s','300','','90.00','2025-09-08 13:38:13'),
('4','Coffee Bean','Gram','55','','8.00','2025-09-08 13:38:50'),
('5','Whipped Cream','ml','32','','200.00','2025-09-12 02:14:28'),
('6','Cup (large)','Pc/s','512','','130.00','2025-09-15 13:48:10'),
('8','Cacao','Gram','26','','10.00','2025-10-11 11:12:53');

--
-- Table structure for table `vwingredientlogs`
--
DROP TABLE IF EXISTS `vwingredientlogs`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vwingredientlogs` AS select `il`.`id` AS `id`,`i`.`name` AS `ingredient_name`,concat(`e`.`fname`,' ',`e`.`lname`) AS `employee_name`,`il`.`action` AS `action`,`il`.`quantity` AS `quantity`,`il`.`old_stock` AS `old_stock`,`il`.`new_stock` AS `new_stock`,`il`.`log_date` AS `log_date`,`il`.`reason` AS `reason` from ((`ingredient_logs` `il` join `ingredients` `i` on(`il`.`ingredient_id` = `i`.`id`)) join `employee` `e` on(`il`.`employee_id` = `e`.`employee_id`));

--
-- Dumping data for table `vwingredientlogs`
--
INSERT INTO `vwingredientlogs` VALUES
('10','Milk','Nathaniel Custodio','add','2.00','25.00','27.00','2025-10-15 03:29:11','Received from Purchase Order PO-0007'),
('12','Syrups','Nathaniel Custodio','add','1.00','55.00','56.00','2025-10-14 17:52:50','Received from Purchase Order PO-0008'),
('8','Cup','Nathaniel Custodio','add','100.00','50.00','150.00','2025-10-15 02:34:26','Received from Purchase Order PO-0005'),
('19','Cup','Nathaniel Custodio','subtract','1.00','100.00','99.00','2025-10-16 05:28:34','Consumed for product sale (Product ID: 13, Qty: 1)'),
('58','Cup','Nathaniel Custodio','subtract','4.00','99.00','95.00','2025-10-24 15:45:27','Consumed for product sale (Product ID: 13, Qty: 4)'),
('85','Cup','Nathaniel Custodio','add','50.00','150.00','200.00','2025-10-26 21:30:11','Received from Purchase Order PO-0015'),
('86','Cup','Nathaniel Custodio','add','100.00','200.00','300.00','2025-10-26 21:30:23','Received from Purchase Order PO-0015'),
('9','Coffee Bean','Nathaniel Custodio','add','3.00','50.00','53.00','2025-10-15 02:57:57','Received from Purchase Order PO-0006'),
('16','Coffee Bean','Nathaniel Custodio','subtract','6.00','750.00','744.00','2025-10-16 04:35:12','Consumed for product sale (Product ID: 5, Qty: 1)'),
('20','Coffee Bean','Nathaniel Custodio','subtract','4.00','744.00','740.00','2025-10-16 05:28:34','Consumed for product sale (Product ID: 13, Qty: 1)'),
('23','Coffee Bean','Nathaniel Custodio','add','1.00','53.00','54.00','2025-10-16 17:33:28','Received from Purchase Order PO-0011'),
('24','Coffee Bean','Nathaniel Custodio','add','1.00','54.00','55.00','2025-10-16 17:33:34','Received from Purchase Order PO-0011'),
('32','Coffee Bean','Nathaniel Custodio','subtract','5.40','1240.00','1234.60','2025-10-16 22:58:48','Consumed for product sale (Product ID: 6, Qty: 1)'),
('33','Coffee Bean','Nathaniel Custodio','subtract','5.40','1234.60','1229.20','2025-10-16 23:01:51','Consumed for product sale (Product ID: 6, Qty: 1)'),
('36','Coffee Bean','Nathaniel Custodio','subtract','16.20','1229.20','1213.00','2025-10-16 23:13:23','Consumed for product sale (Product ID: 6, Qty: 3)'),
('39','Coffee Bean','Nathaniel Custodio','subtract','5.40','1213.00','1207.60','2025-10-16 23:43:09','Consumed for product sale (Product ID: 6, Qty: 1)'),
('44','Coffee Bean','Nathaniel Custodio','subtract','5.40','1207.60','1202.20','2025-10-24 01:57:53','Consumed for product sale (Product ID: 6, Qty: 1)'),
('57','Coffee Bean','Nathaniel Custodio','subtract','5.40','1202.20','1196.80','2025-10-24 15:42:59','Consumed for product sale (Product ID: 6, Qty: 1)'),
('59','Coffee Bean','Nathaniel Custodio','subtract','16.00','1196.80','1180.80','2025-10-24 15:45:27','Consumed for product sale (Product ID: 13, Qty: 4)'),
('61','Coffee Bean','Nathaniel Custodio','subtract','5.40','1180.80','1175.40','2025-10-25 00:10:29','Consumed for product sale (Product ID: 6, Qty: 1)'),
('62','Coffee Bean','Nathaniel Custodio','subtract','5.40','1175.40','1170.00','2025-10-25 00:29:21','Consumed for product sale (Product ID: 6, Qty: 1)'),
('63','Coffee Bean','Nathaniel Custodio','subtract','5.40','1170.00','1164.60','2025-10-25 01:29:08','Consumed for product sale (Product ID: 6, Qty: 1)'),
('64','Coffee Bean','Nathaniel Custodio','subtract','5.40','1164.60','1159.20','2025-10-25 01:30:13','Consumed for product sale (Product ID: 6, Qty: 1)'),
('69','Coffee Bean','Nathaniel Custodio','subtract','5.40','1159.20','1153.80','2025-10-25 02:14:52','Consumed for product sale (Product ID: 6, Qty: 1)'),
('74','Coffee Bean','Nathaniel Custodio','subtract','5.40','1153.80','1148.40','2025-10-25 10:53:23','Consumed for product sale (Product ID: 6, Qty: 1)'),
('79','Coffee Bean','Nathaniel Custodio','subtract','5.40','1148.40','1143.00','2025-10-25 10:53:35','Consumed for product sale (Product ID: 6, Qty: 1)'),
('82','Coffee Bean','Nathaniel Custodio','subtract','5.40','1143.00','1137.60','2025-10-25 11:30:54','Consumed for product sale (Product ID: 6, Qty: 1)'),
('21','Whipped Cream','Testing Testing','add','1.00','30.00','31.00','2025-10-16 13:35:35','Received from Purchase Order PO-0010'),
('22','Whipped Cream','Testing Testing','add','1.00','31.00','32.00','2025-10-16 13:35:53','Received from Purchase Order PO-0010'),
('5','Cup (large)','Nathaniel Custodio','add','2.00','0.00','0.00','2025-10-15 02:06:13','Received from Purchase Order PO-0002'),
('11','Cup (large)','Nathaniel Custodio','add','150.00','12.00','162.00','2025-10-15 03:29:11','Received from Purchase Order PO-0007'),
('13','Cup (large)','Nathaniel Custodio','add','50.00','162.00','212.00','2025-10-16 03:33:01','Received from Purchase Order PO-0009'),
('14','Cup (large)','Nathaniel Custodio','add','50.00','212.00','262.00','2025-10-16 03:33:16','Received from Purchase Order PO-0009'),
('15','Cup (large)','Nathaniel Custodio','subtract','1.00','252.00','251.00','2025-10-16 04:35:12','Consumed for product sale (Product ID: 5, Qty: 1)'),
('17','Cup (large)','Nathaniel Custodio','subtract','50.00','251.00','201.00','2025-10-16 04:47:19','Consumed for product sale (Product ID: 5, Qty: 1)'),
('26','Cup (large)','Nathaniel Custodio','subtract','1.00','201.00','200.00','2025-10-16 17:36:28','Consumed for product sale (Product ID: 5, Qty: 1)'),
('27','Cup (large)','Nathaniel Custodio','add','50.00','262.00','312.00','2025-10-16 22:49:47','Received from Purchase Order PO-0012'),
('28','Cup (large)','Nathaniel Custodio','add','50.00','312.00','362.00','2025-10-16 22:50:14','Received from Purchase Order PO-0012'),
('29','Cup (large)','Nathaniel Custodio','add','50.00','362.00','412.00','2025-10-16 22:52:21','Received from Purchase Order PO-0013'),
('31','Cup (large)','Nathaniel Custodio','subtract','1.00','350.00','349.00','2025-10-16 22:58:48','Consumed for product sale (Product ID: 5, Qty: 1)'),
('35','Cup (large)','Nathaniel Custodio','subtract','1.00','349.00','348.00','2025-10-16 23:13:23','Consumed for product sale (Product ID: 5, Qty: 1)'),
('38','Cup (large)','Nathaniel Custodio','subtract','1.00','348.00','347.00','2025-10-16 23:42:25','Consumed for product sale (Product ID: 5, Qty: 1)'),
('40','Cup (large)','Nathaniel Custodio','add','50.00','412.00','462.00','2025-10-17 00:04:09','Received from Purchase Order PO-0014'),
('41','Cup (large)','Nathaniel Custodio','add','50.00','462.00','512.00','2025-10-17 00:04:24','Received from Purchase Order PO-0014'),
('43','Cup (large)','Nathaniel Custodio','subtract','3.00','447.00','444.00','2025-10-17 00:08:01','Consumed for product sale (Product ID: 5, Qty: 3)'),
('46','Cup (large)','Nathaniel Custodio','subtract','1.00','444.00','443.00','2025-10-24 01:57:53','Consumed for product sale (Product ID: 5, Qty: 1)'),
('48','Cup (large)','Nathaniel Custodio','subtract','1.00','443.00','442.00','2025-10-24 02:02:32','Consumed for product sale (Product ID: 5, Qty: 1)'),
('50','Cup (large)','Nathaniel Custodio','subtract','1.00','442.00','441.00','2025-10-24 02:02:32','Consumed for product sale (Product ID: 5, Qty: 1)'),
('52','Cup (large)','Nathaniel Custodio','subtract','1.00','441.00','440.00','2025-10-24 02:28:33','Consumed for product sale (Product ID: 5, Qty: 1)'),
('54','Cup (large)','Nathaniel Custodio','subtract','1.00','440.00','439.00','2025-10-24 02:40:46','Consumed for product sale (Product ID: 5, Qty: 1)'),
('56','Cup (large)','Nathaniel Custodio','subtract','1.00','439.00','438.00','2025-10-24 15:42:59','Consumed for product sale (Product ID: 5, Qty: 1)'),
('66','Cup (large)','Nathaniel Custodio','subtract','1.00','438.00','437.00','2025-10-25 01:30:13','Consumed for product sale (Product ID: 5, Qty: 1)'),
('68','Cup (large)','Nathaniel Custodio','subtract','1.00','437.00','436.00','2025-10-25 01:39:06','Consumed for product sale (Product ID: 5, Qty: 1)'),
('71','Cup (large)','Nathaniel Custodio','subtract','1.00','436.00','435.00','2025-10-25 05:12:14','Consumed for product sale (Product ID: 5, Qty: 1)'),
('73','Cup (large)','Nathaniel Custodio','subtract','1.00','435.00','434.00','2025-10-25 05:12:14','Consumed for product sale (Product ID: 5, Qty: 1)'),
('76','Cup (large)','Nathaniel Custodio','subtract','1.00','434.00','433.00','2025-10-25 10:53:23','Consumed for product sale (Product ID: 5, Qty: 1)'),
('78','Cup (large)','Nathaniel Custodio','subtract','1.00','433.00','432.00','2025-10-25 10:53:35','Consumed for product sale (Product ID: 5, Qty: 1)'),
('81','Cup (large)','Nathaniel Custodio','subtract','1.00','432.00','431.00','2025-10-25 11:30:54','Consumed for product sale (Product ID: 5, Qty: 1)'),
('84','Cup (large)','Nathaniel Custodio','subtract','1.00','431.00','430.00','2025-10-25 12:23:01','Consumed for product sale (Product ID: 5, Qty: 1)'),
('88','Cup (large)','Nathaniel Custodio','subtract','1.00','430.00','429.00','2025-10-26 21:35:49','Consumed for product sale (Product ID: 5, Qty: 1)'),
('90','Cup (large)','Nathaniel Custodio','subtract','1.00','429.00','428.00','2025-10-26 21:35:49','Consumed for product sale (Product ID: 5, Qty: 1)'),
('92','Cup (large)','Nathaniel Custodio','subtract','1.00','428.00','427.00','2025-10-26 21:38:52','Consumed for product sale (Product ID: 5, Qty: 1)'),
('94','Cup (large)','Jodhea Falcontinin','subtract','1.00','427.00','426.00','2025-10-26 21:59:57','Consumed for product sale (Product ID: 5, Qty: 1)'),
('1','Cacao','Nathaniel Custodio','add','5.00','0.00','0.00','2025-10-14 15:29:00','Received from Purchase Order PO-0001'),
('2','Cacao','Nathaniel Custodio','add','1.00','0.00','0.00','2025-10-14 15:49:44','Received from Purchase Order PO-0001'),
('3','Cacao','Nathaniel Custodio','add','3.00','0.00','0.00','2025-10-14 15:50:01','Received from Purchase Order PO-0001'),
('4','Cacao','Nathaniel Custodio','add','4.00','0.00','0.00','2025-10-14 15:50:17','Received from Purchase Order PO-0001'),
('6','Cacao','Nathaniel Custodio','add','2.00','23.00','25.00','2025-10-15 02:21:50','Received from Purchase Order PO-0003'),
('7','Cacao','Nathaniel Custodio','add','1.00','25.00','26.00','2025-10-15 02:32:11','Received from Purchase Order PO-0004'),
('18','Cacao','Nathaniel Custodio','subtract','26.00','3452.00','3426.00','2025-10-16 04:47:19','Consumed for product sale (Product ID: 5, Qty: 1)'),
('25','Cacao','Nathaniel Custodio','subtract','26.00','3426.00','3400.00','2025-10-16 17:36:28','Consumed for product sale (Product ID: 5, Qty: 1)'),
('30','Cacao','Nathaniel Custodio','subtract','26.00','3400.00','3374.00','2025-10-16 22:58:48','Consumed for product sale (Product ID: 5, Qty: 1)'),
('34','Cacao','Nathaniel Custodio','subtract','26.00','3374.00','3348.00','2025-10-16 23:13:23','Consumed for product sale (Product ID: 5, Qty: 1)'),
('37','Cacao','Nathaniel Custodio','subtract','26.00','3348.00','3322.00','2025-10-16 23:42:25','Consumed for product sale (Product ID: 5, Qty: 1)'),
('42','Cacao','Nathaniel Custodio','subtract','78.00','3322.00','3244.00','2025-10-17 00:08:01','Consumed for product sale (Product ID: 5, Qty: 3)'),
('45','Cacao','Nathaniel Custodio','subtract','26.00','3244.00','3218.00','2025-10-24 01:57:53','Consumed for product sale (Product ID: 5, Qty: 1)'),
('47','Cacao','Nathaniel Custodio','subtract','26.00','3218.00','3192.00','2025-10-24 02:02:32','Consumed for product sale (Product ID: 5, Qty: 1)'),
('49','Cacao','Nathaniel Custodio','subtract','26.00','3192.00','3166.00','2025-10-24 02:02:32','Consumed for product sale (Product ID: 5, Qty: 1)'),
('51','Cacao','Nathaniel Custodio','subtract','26.00','3166.00','3140.00','2025-10-24 02:28:33','Consumed for product sale (Product ID: 5, Qty: 1)'),
('53','Cacao','Nathaniel Custodio','subtract','26.00','3140.00','3114.00','2025-10-24 02:40:46','Consumed for product sale (Product ID: 5, Qty: 1)'),
('55','Cacao','Nathaniel Custodio','subtract','26.00','3114.00','3088.00','2025-10-24 15:42:59','Consumed for product sale (Product ID: 5, Qty: 1)'),
('60','Cacao','Nathaniel Custodio','subtract','8.00','3088.00','3080.00','2025-10-24 15:45:27','Consumed for product sale (Product ID: 13, Qty: 4)'),
('65','Cacao','Nathaniel Custodio','subtract','26.00','3080.00','3054.00','2025-10-25 01:30:13','Consumed for product sale (Product ID: 5, Qty: 1)'),
('67','Cacao','Nathaniel Custodio','subtract','26.00','3054.00','3028.00','2025-10-25 01:39:06','Consumed for product sale (Product ID: 5, Qty: 1)'),
('70','Cacao','Nathaniel Custodio','subtract','26.00','3028.00','3002.00','2025-10-25 05:12:14','Consumed for product sale (Product ID: 5, Qty: 1)'),
('72','Cacao','Nathaniel Custodio','subtract','26.00','3002.00','2976.00','2025-10-25 05:12:14','Consumed for product sale (Product ID: 5, Qty: 1)'),
('75','Cacao','Nathaniel Custodio','subtract','26.00','2976.00','2950.00','2025-10-25 10:53:23','Consumed for product sale (Product ID: 5, Qty: 1)'),
('77','Cacao','Nathaniel Custodio','subtract','26.00','2950.00','2924.00','2025-10-25 10:53:35','Consumed for product sale (Product ID: 5, Qty: 1)'),
('80','Cacao','Nathaniel Custodio','subtract','26.00','2924.00','2898.00','2025-10-25 11:30:54','Consumed for product sale (Product ID: 5, Qty: 1)'),
('83','Cacao','Nathaniel Custodio','subtract','26.00','2898.00','2872.00','2025-10-25 12:23:01','Consumed for product sale (Product ID: 5, Qty: 1)'),
('87','Cacao','Nathaniel Custodio','subtract','26.00','2872.00','2846.00','2025-10-26 21:35:49','Consumed for product sale (Product ID: 5, Qty: 1)'),
('89','Cacao','Nathaniel Custodio','subtract','26.00','2846.00','2820.00','2025-10-26 21:35:49','Consumed for product sale (Product ID: 5, Qty: 1)'),
('91','Cacao','Nathaniel Custodio','subtract','26.00','2820.00','2794.00','2025-10-26 21:38:52','Consumed for product sale (Product ID: 5, Qty: 1)'),
('93','Cacao','Jodhea Falcontinin','subtract','26.00','2794.00','2768.00','2025-10-26 21:59:57','Consumed for product sale (Product ID: 5, Qty: 1)');

--
-- Table structure for table `vwmembership`
--
DROP TABLE IF EXISTS `vwmembership`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vwmembership` AS select `m`.`members_id` AS `members_id`,concat(`m`.`fname`,' ',`m`.`lname`) AS `name`,`m`.`email` AS `email`,ifnull(`g`.`gender`,'Unknown') AS `gender`,`m`.`birthdate` AS `birthdate`,`m`.`rfid_code` AS `rfid_code`,`m`.`balance` AS `balance`,`m`.`createdIn` AS `createdIn`,`m`.`validityPeriod` AS `validityPeriod`,`m`.`isActive` AS `isActive`,`m`.`isDeleted` AS `isDeleted` from (`membership` `m` left join `gender` `g` on(`m`.`gender_id` = `g`.`gender_id`));

--
-- Dumping data for table `vwmembership`
--
INSERT INTO `vwmembership` VALUES
('1','Lady Joy Porras','lj@gmail.com','Female','2025-04-03','0398859347','4898','2025-04-20','2026-04-30','1','0'),
('2','Nathaniel Custodio','nathaniel@gmail.com','Male','2025-04-16','12312314541331','1000','2025-04-20','2026-04-20','0','1'),
('3','Jodhea Falcontinin','Jeyde@gmail.com','Female','2025-04-20','1231231454133132','0','2025-04-25','2025-04-25','1','0'),
('4','Lj Skye','porras@gmail.com','Female','2025-05-02','0398859347','0','2025-05-08','2025-05-30','0','1'),
('5','Nathaniel Custodio','custodio@gmail.com','Male','2025-04-16','0617999507','35','2025-05-02','2026-10-16','1','0'),
('6','Dwadwa Dwadwad','dawdwad@gmail.com','Female','2313-03-13','dadadwadwad','0','2025-05-06','2025-05-07','0','1'),
('7','Asdeqeq Ggfrfesf','grsfgees@gmai.com','Male','8299-03-07','dwadaw3123','0','2025-05-02','2025-05-22','0','1'),
('8','Nathaniel Custodio','custodio.nathaniel.cadayona@gmail.com','Male','2003-08-03','44342323','0','2025-05-02','2025-05-29','1','0'),
('9','LadyJoydwadwadwad Dwadwa','nathanieldodong123@gmail.com','Female','2025-05-03','dwadawdwad331312','0','2025-05-19','2025-05-19','0','1'),
('10','Nathaniel Custodio','dwadawdaw@gmail.com','Male','2025-05-07','23131','0','2025-05-29','2025-05-31','0','1'),
('11','Nathaniel Custodio','dwadadaw123@gmail.com','Male','2025-05-07','d1313123','0','2025-04-29','2025-05-23','0','1'),
('12','Nathaniel Custodio','dwadawdaw231@gmail.com','Female','2025-06-04','1231312','0','2025-05-08','2026-05-08','0','1'),
('13','Nathaniel Dadawdawq','dwadawdaw@gmai.com','Male','2003-08-03','123131312312','0','2025-05-08','2026-05-08','0','1'),
('14','Dwa Dwadawdaw','dwaddwad123@gmail.com','Female','2025-02-25','3123131212','0','2025-05-08','2026-05-08','0','1'),
('15','Nathaniel Custodio','dwadawdawd@gmail.com','Female','2025-05-09','2313131231312312','0','2025-05-08','2026-05-08','0','1'),
('16','Nathaniel Damodwad','wadawdaw@gmail.com','Female','2025-05-09','32312312','0','2025-05-08','2026-05-08','0','1'),
('17','Nathaniel Dwadawdwa','12345@gamil.com','Female','2025-05-23','65341232','0','2025-05-08','2026-05-08','0','1'),
('18','Lj Porras','dwadwadwadaw@g.com','Female','2004-07-07','312312312312','0','2025-05-09','2026-05-09','1','0'),
('19','Brim Stone','Brimstone@gmail.com','Male','2012-02-15','312321131254543543','0','2025-09-29','2026-09-29','1','0'),
('20','Angela Quilondrino','Angela@gmail.com','Female','1996-04-21','08492323232','0','2025-10-11','2026-10-11','1','0'),
('21','Juan Cruz','Cruz123@gmail.com','Male','2003-03-13','312321321','0','2025-10-16','2026-10-16','1','0'),
('22','Testing Testing','Testing@gmail.com','Male','2003-02-25','312312321321','0','2025-10-26','2026-10-26','1','0');

--
-- Table structure for table `vwpaymentdetails`
--
DROP TABLE IF EXISTS `vwpaymentdetails`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vwpaymentdetails` AS select `payment_details`.`transaction_id` AS `transaction_id`,group_concat(`payment_details`.`payment_method` separator ', ') AS `payment_method`,sum(`payment_details`.`amount`) AS `total_amount`,group_concat(`payment_details`.`reference_number` separator ', ') AS `reference_numbers`,sum(`payment_details`.`change_amount`) AS `total_change` from `payment_details` group by `payment_details`.`transaction_id` order by `payment_details`.`transaction_id`;

--
-- Dumping data for table `vwpaymentdetails`
--
INSERT INTO `vwpaymentdetails` VALUES
('162','cash','130.00',NULL,'1.20'),
('186','membership','234.36','0398859347','0.00'),
('188','membership','234.36','0398859347','0.00'),
('189','cash','114.58',NULL,'0.00'),
('190','membership','114.58','0398859347','0.00'),
('191','membership','252.00','0398859347','0.00'),
('192','membership','252.00','0398859347','0.00'),
('193','cash','252.00',NULL,'0.00'),
('194','cash','300.00',NULL,'48.00'),
('195','cash','300.00',NULL,'60.43'),
('196','membership','240.00','0617999507','0.00'),
('197','cash','700.00',NULL,'95.20'),
('198','cash','450.00',NULL,'18.80'),
('199','cash','200.00',NULL,'16.00'),
('200','cash','300.00',NULL,'42.40'),
('201','membership','240.00','0617999507','0.00'),
('202','membership','375.00','0398859347','0.00'),
('203','cash','200.00',NULL,'0.00'),
('204','cash','10.00',NULL,'0.00'),
('205','membership','250.00','0398859347','0.00'),
('206','cash','200.00',NULL,'16.00'),
('207','cash, membership','240.00','0398859347','0.00'),
('208','cash, membership','220.00','0398859347','0.00'),
('209','cash, membership','202.00','0398859347','0.00'),
('210','membership','240.00','0398859347','0.00'),
('211','cash','202.00',NULL,'0.40'),
('212','cash, membership','310.00','0398859347','60.43'),
('213','cash, membership','240.00','0398859347','0.00'),
('214','cash','300.00',NULL,'42.40'),
('215','membership','146.00','0398859347','0.00'),
('216','gcash, membership','240.00','31231231231, 0398859347','0.00'),
('217','cash, membership','400.00','0398859347','0.00'),
('218','cash','404.00',NULL,'0.80'),
('219','cash','300.00',NULL,'42.40'),
('220','cash','404.00',NULL,'0.80'),
('221','cash','404.00',NULL,'0.80'),
('222','cash, membership','235.00','0398859347','0.00'),
('223','cash, membership','255.19','0398859347','0.00'),
('224','gcash','274.40','234567890','0.00'),
('225','cash, membership','256.00','0398859347','0.00'),
('226','cash','300.00',NULL,'42.40'),
('227','cash','140.00',NULL,'0.00'),
('228','cash','300.00',NULL,'25.60'),
('229','cash, membership','438.00','0398859347','0.00'),
('230','gcash','244.00','9784231231','0.00'),
('231','cash','300.00',NULL,'25.60'),
('232','cash','300.00',NULL,'14.40'),
('233','cash, membership','375.00','0398859347','0.00'),
('234','membership','417.00','0398859347','0.00'),
('235','cash','571.20',NULL,'0.00'),
('236','cash, membership','375.00','0398859347','0.00'),
('237','cash','300.00',NULL,'42.40'),
('238','cash','404.00',NULL,'0.80'),
('239','cash','300.00',NULL,'25.60'),
('240','cash','400.00',NULL,'24.80'),
('241','cash','100.00',NULL,'4.80'),
('242','cash','130.00',NULL,'1.20'),
('243','cash','130.00',NULL,'1.20'),
('244','cash','160.00',NULL,'3.20'),
('245','cash','135.00',NULL,'0.60'),
('246','cash','300.00',NULL,'42.40'),
('247','cash','100.00',NULL,'16.00'),
('248','membership','249.00','0398859347','0.00'),
('249','cash','300.00',NULL,'25.60'),
('250','cash','200.00',NULL,'16.00'),
('251','cash','130.00',NULL,'1.20'),
('252','cash','300.00',NULL,'42.40'),
('253','cash','56.00',NULL,'0.00'),
('254','cash','130.00',NULL,'1.20'),
('255','cash','130.00',NULL,'1.20'),
('256','cash','130.00',NULL,'6.80'),
('257','cash','130.00',NULL,'1.20'),
('260','cash','235.00',NULL,'25.18'),
('261','cash','300.00',NULL,'32.14'),
('262','cash','230.00',NULL,'24.64'),
('263','cash','115.00',NULL,'12.32'),
('264','cash','75.00',NULL,'8.04'),
('265','cash','150.00',NULL,'16.07'),
('266','cash','200.00',NULL,'21.43'),
('267','cash','107.00',NULL,'0.05'),
('268','cash','107.00',NULL,'0.05'),
('269','cash','107.00',NULL,'0.05'),
('270','cash','107.00',NULL,'0.05'),
('271','cash','107.00',NULL,'0.05'),
('272','cash','107.00',NULL,'0.05'),
('273','cash','107.00',NULL,'0.05'),
('274','cash','329.00',NULL,'0.10'),
('275','cash','115.00',NULL,'0.00'),
('276','cash','115.00',NULL,'0.00'),
('277','membership','107.00','0398859347','0.00'),
('278','cash','80.00',NULL,'0.32'),
('279','cash','115.00',NULL,'0.00'),
('280','cash','345.00',NULL,'0.00'),
('281','cash','115.00',NULL,'0.00'),
('282','cash','115.00',NULL,'0.00'),
('283','cash','195.00',NULL,'0.00'),
('284','cash','115.00',NULL,'0.00'),
('285','cash','115.00',NULL,'0.00'),
('286','cash','80.00',NULL,'0.32'),
('287','cash','75.00',NULL,'0.00'),
('289','cash, membership','227.00','0398859347','0.00'),
('290','membership','110.00','0398859347','0.00'),
('291','membership','102.30','0398859347','0.00'),
('297','cash','115.00',NULL,'0.00'),
('298','cash','115.00',NULL,'0.00'),
('299','cash','80.00',NULL,'5.00'),
('300','cash','200.00',NULL,'5.00'),
('301','cash','340.00',NULL,'0.00'),
('302','cash','90.00',NULL,'15.00'),
('303','cash','250.00',NULL,'0.00'),
('304','cash','1825.00',NULL,'0.00'),
('305','cash','35.00',NULL,'0.36'),
('306','cash','50.00',NULL,'0.00'),
('307','cash','52.00',NULL,'0.04'),
('308','cash','200.00',NULL,'0.00'),
('309','cash','200.00',NULL,'0.00'),
('310','cash','200.00',NULL,'0.00'),
('311','cash','200.00',NULL,'0.00'),
('312','cash','200.00',NULL,'0.00'),
('313','gcash','200.00','2312312312312','0.00'),
('315','cash','400.00',NULL,'55.00'),
('316','cash','260.00',NULL,'0.00'),
('317','cash','500.00',NULL,'50.00'),
('318','cash','170.00',NULL,'5.00'),
('319','gcash','305.00','23213125412','0.00'),
('320','cash','600.00',NULL,'15.00'),
('321','cash','1100.00',NULL,'5.00'),
('322','cash','500.00',NULL,'90.00'),
('323','cash','400.00',NULL,'60.00'),
('324','cash','230.00',NULL,'0.00'),
('325','cash','270.00',NULL,'0.00'),
('326','cash','250.00',NULL,'20.00'),
('327','cash','360.00',NULL,'0.00'),
('328','cash','130.00',NULL,'1.20'),
('329','cash','135.00',NULL,'0.60'),
('330','cash','252.00',NULL,'0.00'),
('331','cash','84.00',NULL,'0.00'),
('332','membership','128.80','0617999507','0.00'),
('333','membership','252.00','0617999507','0.00'),
('334','membership','201.60','0398859347','0.00'),
('335','cash','470.00',NULL,'10.80'),
('336','cash','600.00',NULL,'0.80'),
('337','cash','470.00',NULL,'2.80'),
('338','cash','605.00',NULL,'0.20'),
('339','cash','1350.00',NULL,'6.00'),
('340','cash','820.00',NULL,'2.40'),
('341','cash','130.00',NULL,'1.20'),
('342','cash','135.00',NULL,'0.60'),
('343','cash','130.00',NULL,'1.20'),
('344','cash','56.00',NULL,'0.00'),
('345','cash','220.00',NULL,'1.60'),
('346','cash','130.00',NULL,'1.20'),
('347','cash','124.00',NULL,'0.80'),
('348','cash','130.00',NULL,'1.20'),
('349','cash','130.00',NULL,'1.20'),
('350','cash','130.00',NULL,'1.20'),
('351','cash','124.00',NULL,'0.80'),
('352','cash','130.00',NULL,'1.20'),
('353','cash','90.00',NULL,'6.00'),
('354','cash','90.00',NULL,'6.00'),
('355','cash','85.00',NULL,'1.00'),
('356','cash','84.00',NULL,'0.00'),
('357','cash','84.00',NULL,'0.00'),
('358','cash','152.00',NULL,'0.80'),
('359','cash','130.00',NULL,'6.80'),
('360','cash','130.00',NULL,'6.80'),
('361','cash','85.00',NULL,'1.00'),
('362','cash','84.00',NULL,'0.00'),
('363','cash','124.00',NULL,'0.80'),
('364','cash','90.00',NULL,'6.00'),
('365','cash','130.00',NULL,'6.80'),
('366','cash','360.00',NULL,'7.20'),
('367','gcash','124.00','2312321','0.00'),
('368','cash','220.00',NULL,'1.60'),
('369','cash','310.00',NULL,'7.60'),
('370','cash','400.00',NULL,'36.00'),
('371','cash','350.00',NULL,'25.20'),
('372','cash','110.00',NULL,'3.60'),
('373','cash','200.00',NULL,'9.60'),
('374','cash','330.00',NULL,'94.80'),
('375','cash','560.00',NULL,'0.00'),
('376','cash','23.00',NULL,'23.00'),
('377','cash','460.00',NULL,'0.80'),
('378','cash','521.00',NULL,'0.20'),
('379','cash','260.00',NULL,'8.00'),
('380','cash','130.00',NULL,'6.80'),
('381','cash','155.00',NULL,'3.80'),
('382','cash','130.00',NULL,'6.80'),
('383','cash','130.00',NULL,'6.80'),
('384','cash','130.00',NULL,'1.20'),
('385','cash','130.00',NULL,'6.80'),
('386','cash','130.00',NULL,'6.80'),
('387','cash','130.00',NULL,'6.80'),
('388','cash','130.00',NULL,'6.80'),
('389','cash','130.00',NULL,'6.80'),
('390','cash','130.00',NULL,'6.80'),
('391','cash','130.00',NULL,'6.80'),
('393','cash','130.00',NULL,'6.80'),
('394','cash','130.00',NULL,'6.80'),
('396','cash','140.00',NULL,'16.80'),
('397','cash','130.00',NULL,'6.80'),
('398','cash','152.00',NULL,'0.80'),
('399','cash','115.00',NULL,'115.00'),
('400','membership','115.50','0617999507','0.00'),
('401','cash','560.00',NULL,'0.00'),
('402','cash','336.00',NULL,'0.00'),
('403','gcash','253.00','63213213','0.00'),
('404','cash','130.00',NULL,'1.20'),
('406','cash','500.00',NULL,'14.55'),
('407','cash','336.00',NULL,'0.00'),
('408','cash','130.00',NULL,'1.20'),
('409','cash','130.00',NULL,'6.80'),
('410','cash','130.00',NULL,'1.20'),
('411','cash','400.00',NULL,'30.40'),
('416','cash','130.00',NULL,'6.80'),
('417','cash','400.00',NULL,'2.40'),
('418','cash','300.00',NULL,'48.00'),
('419','cash','500.00',NULL,'68.80'),
('420','cash','400.00',NULL,'65.00'),
('421','cash','230.00',NULL,'0.00'),
('422','cash','350.00',NULL,'0.00'),
('423','cash','700.00',NULL,'96.80'),
('424','gcash','378.20','3213131243124','0.00'),
('425','cash','540.00',NULL,'0.00'),
('426','membership','106.95','0398859347','0.00'),
('427','cash, membership','106.95','0398859347','0.00'),
('428','cash, gcash','115.00','3236273122321','0.00'),
('429','cash, membership','238.20','0398859347','0.00'),
('430','gcash, membership','373.20','3231231232132, 0398859347','0.00'),
('431','cash','110.00',NULL,'0.00'),
('432','cash','115.00',NULL,'0.00'),
('433','cash','240.00',NULL,'1.30'),
('436','cash','300.00',NULL,'61.80'),
('437','cash','300.00',NULL,'61.80'),
('439','cash','300.00',NULL,'48.00'),
('442','cash, gcash','70.00','3213123213213','0.00'),
('443','cash, gcash','70.00','3123213213213','0.00'),
('444','cash, gcash','124.00','3215343432324','0.80'),
('445','cash','300.00',NULL,'30.00'),
('446','cash','200.00',NULL,'0.00'),
('447','cash','100.00',NULL,'0.00'),
('448','cash','100.00',NULL,'0.00'),
('449','cash, membership','238.70','0617999507','0.00'),
('450','cash','560.00',NULL,'0.00'),
('451','cash','130.00',NULL,'6.80'),
('452','cash, gcash','230.00','2362136521342','0.00'),
('453','cash','130.00',NULL,'6.80');

--
-- Table structure for table `vwporder`
--
DROP TABLE IF EXISTS `vwporder`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vwporder` AS select `po`.`id` AS `id`,`s`.`name` AS `supplier_name`,`po`.`order_date` AS `order_date`,`po`.`expected_delivery` AS `expected_delivery`,`po`.`received_date` AS `received_date`,`po`.`status` AS `status`,`po`.`total_amount` AS `total_amount`,`po`.`notes` AS `notes`,concat(`e`.`fname`,' ',`e`.`lname`) AS `emplyee_name` from ((`purchase_orders` `po` join `suppliers` `s` on(`po`.`supplier_id` = `s`.`id`)) join `employee` `e` on(`po`.`created_by` = `e`.`employee_id`));

--
-- Dumping data for table `vwporder`
--
INSERT INTO `vwporder` VALUES
('1','BaristaPro Supplies & Ingredients','2025-10-14 14:49:59','2025-10-30','2025-10-14 15:50:17','received','2600.00','','Nathaniel Custodio'),
('2','CuppaBlend Ingredients Trading','2025-10-15 01:56:20','2025-10-29','2025-10-15 02:06:13','received','280.00','','Nathaniel Custodio'),
('3','JavaLink Distribution Corp.','2025-10-15 02:15:01','2025-10-30',NULL,'received','280.00','','Nathaniel Custodio'),
('4','BrewMaster','2025-10-15 02:31:54','2025-10-16',NULL,'received','210.00','','Nathaniel Custodio'),
('5','CuppaBlend Ingredients Trading','2025-10-15 02:34:02','2025-10-29',NULL,'received','240.00','','Nathaniel Custodio'),
('6','Pinoy BrewMart Trading','2025-10-15 02:35:41','2025-10-29',NULL,'received','900.00','','Nathaniel Custodio'),
('7','Pinoy BrewMart Trading','2025-10-15 03:05:54','2025-10-29',NULL,'received','1140.00','','Nathaniel Custodio'),
('8','BeanWorks Supply Co.','2025-10-15 03:31:11','2025-10-30',NULL,'received','150.00','','Nathaniel Custodio'),
('9','Pinoy BrewMart Trading','2025-10-16 03:32:54','2025-10-30',NULL,'received','360.00','','Nathaniel Custodio'),
('10','Pinoy BrewMart Trading','2025-10-16 13:33:48','2025-10-31',NULL,'received','800.00','','Testing Testing'),
('11','BrewMaster','2025-10-16 17:33:09','2025-10-30',NULL,'received','360.00','','Nathaniel Custodio'),
('12','BaristaPro Supplies & Ingredients','2025-10-16 22:49:28','2025-10-17',NULL,'received','360.00','','Nathaniel Custodio'),
('13','CaféCraft Suppliers Inc.','2025-10-16 22:51:12','2025-10-17',NULL,'received','180.00','','Nathaniel Custodio'),
('14','BaristaPro Supplies & Ingredients','2025-10-17 00:02:14','2025-10-30',NULL,'received','360.00','','Nathaniel Custodio'),
('15','CuppaBlend Ingredients Trading','2025-10-26 21:29:00','2025-11-01',NULL,'received','300.00','','Nathaniel Custodio');

--
-- Table structure for table `vwproduct`
--
DROP TABLE IF EXISTS `vwproduct`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vwproduct` AS select `p`.`product_id` AS `product_id`,`p`.`image_path` AS `image_path`,`v`.`category` AS `category`,`v`.`subName` AS `subName`,`p`.`prodName` AS `prodName`,`p`.`price` AS `price`,`s`.`size_id` AS `size_id`,`s`.`sizes` AS `size`,`p`.`calculated_cost` AS `cost`,`p`.`stock` AS `stock`,`stat`.`status` AS `status`,`vat`.`isVatable` AS `vatable`,`p`.`isActive` AS `isActive`,`p`.`isDeleted` AS `isDeleted` from ((((`product` `p` join `vwcategory` `v` on(`p`.`category_id` = `v`.`category_id` and `p`.`subcat_id` = `v`.`subcat_id`)) join `sizes` `s` on(`p`.`size_id` = `s`.`size_id`)) join `vatable` `vat` on(`p`.`vatable` = `vat`.`vat_id`)) join `status` `stat` on(`p`.`status` = `stat`.`status_id`));

--
-- Dumping data for table `vwproduct`
--
INSERT INTO `vwproduct` VALUES
('5','680327000eee5.jpg','Cold Drinks','Cold Coffee','Cappuccino','110.00','3','Medium','390.00','132','Active','vat','1','0'),
('12',NULL,'Cold Drinks','Affogato','Vanilla','125.00','3','Medium','0.00','0','Active','vat','1','0'),
('4','67f6bfc97f306.jpg','Cold Drinks','Cold Coffee','Vanilla','110.00','3','Medium','0.00','0','Active','non-vat','1','0'),
('6','680325f518c76.jpg','Cold Drinks','Cold Coffee','Caramel','115.00','3','Medium','43.20','231','Active','non-vat','1','0'),
('7','6803262e4e5a0.jpg','Cold Drinks','Cold Coffee','Spanish Latte','115.00','3','Medium','0.00','0','Active','non-vat','1','0'),
('8','6803265b1bae0.jpg','Cold Drinks','Cold Coffee','Macchiato','120.00','3','Medium','0.00','0','Active','non-vat','1','0'),
('9','680326a419c50.jpg','Cold Drinks','Cold Coffee','Coffee Jelly','120.00','3','Medium','0.00','0','Active','non-vat','1','0'),
('10',NULL,'Cold Drinks','Affogato','Latte','115.00','3','Medium','0.00','0','Active','non-vat','1','0'),
('11',NULL,'Cold Drinks','Affogato','Cappuccino','115.00','3','Medium','0.00','0','Active','non-vat','1','0'),
('13',NULL,'Cold Drinks','Affogato','Macchiato','135.00','3','Medium','142.00','250','Active','non-vat','1','0'),
('14',NULL,'Cold Drinks','Affogato','Strawberry','135.00','3','Medium','0.00','0','Active','non-vat','1','0'),
('15','67f6c4a072f78.jpg','Hot Drinks','Hot Coffee','Americano','75.00','1','N/A','0.00','0','Active','non-vat','1','0'),
('16',NULL,'Hot Drinks','Tea','Ginger Tea','50.00','1','N/A','0.00','0','Active','non-vat','1','0'),
('17','67f6c4c3da183.jpg','Desserts','N/A','Blueberry Cheesecake','195.00','1','N/A','0.00','0','Active','non-vat','1','0'),
('18','67f6c4e415ae8.jpg','Fastfood Menu','Snacks','Garlic Toast Bread','50.00','1','N/A','0.00','0','Active','non-vat','1','0'),
('19','67f6c5112bdf4.jpg','Pasta Menu','N/A','Carbonara','85.00','1','N/A','0.00','0','Active','non-vat','1','0'),
('20','67f6c52e70e4e.jpg','Food Menu','Rice Meals','Student Pastil Meal','75.00','1','N/A','0.00','0','Active','non-vat','1','0'),
('21',NULL,'Cold Drinks','Fruit Tea','Lemonade','75.00','3','Medium','0.00','0','Active','non-vat','1','0'),
('23',NULL,'Cold Drinks','Fruit Tea','Lemonade','85.00','4','Large','0.00','0','Active','non-vat','1','0'),
('24','6803290b9c355.jpg','Cold Drinks','Cold Coffee','Vanilla','120.00','4','Large','0.00','0','Active','non-vat','1','0'),
('25',NULL,'Cold Drinks','Cold Coffee','Cappuccino','120.00','4','Large','0.00','0','Active','non-vat','1','0'),
('26',NULL,'Cold Drinks','Cold Coffee','Caramel','125.00','4','Large','0.00','0','Active','non-vat','1','0'),
('27',NULL,'Cold Drinks','Cold Coffee','Macchiato','130.00','4','Large','0.00','0','Active','non-vat','1','0'),
('28',NULL,'Cold Drinks','Cold Coffee','Mochaccino','130.00','4','Large','156.00','221','Active','non-vat','1','0'),
('29',NULL,'Cold Drinks','Cold Coffee','Coffee Jelly','130.00','4','Large','0.00','0','Active','non-vat','1','0'),
('49','680372d8680ad.jpg','Fastfood Menu','Snacks','Egg sandwich','65.00','1','N/A','0.00','0','Active','non-vat','1','0'),
('50','6803734d19c7f.jpg','Fastfood Menu','Snacks','Ham Sandwich','75.00','1','N/A','0.00','0','Active','non-vat','1','0'),
('51','prod_68037573e3108.jpg','Pasta Menu','N/A','Spaghetti w Garlic Toast','85.00','1','N/A','0.00','0','Active','non-vat','1','0'),
('52','prod_6803760332041.jpg','Pasta Menu','N/A','Spanish Sardines Aglio Olio w Garlic Toast','95.00','1','N/A','0.00','0','Active','non-vat','1','0'),
('53','680376a8d7397.jpg','Pasta Menu','N/A','Sea Food Aglio Olio','145.00','1','N/A','0.00','0','Active','non-vat','1','0'),
('59',NULL,'Desserts','N/A','231','32.00','1','N/A','0.00','0','Active','non-vat','0','1'),
('60',NULL,'Hot Drinks','Hot Coffee','Kape','100.00','2','Regular','0.00','0','Active','non-vat','0','1'),
('61','prod_68f115ba14ace.png','Desserts','N/A','Dawuydwada','200.00','2','Regular','0.00','0','Active','non-vat','0','1');

--
-- Table structure for table `vwpurchase_order_items`
--
DROP TABLE IF EXISTS `vwpurchase_order_items`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vwpurchase_order_items` AS select `po`.`id` AS `id`,`po`.`purchase_order_id` AS `purchase_order_id`,`i`.`name` AS `ingredient_name`,`i`.`unit` AS `unit_id`,`iu`.`unit_name` AS `unit`,`po`.`quantity` AS `quantity`,`po`.`volume_per_unit` AS `volume_per_unit`,`po`.`unit_price` AS `unit_price`,`po`.`total_price` AS `total_price`,`po`.`total_volume` AS `total_volume`,`po`.`received_quantity` AS `received_quantity`,`po`.`received_date` AS `received_date`,`po`.`created_at` AS `created_at`,`po`.`updated_at` AS `updated_at` from ((`purchase_order_items` `po` join `ingredients` `i` on(`po`.`ingredient_id` = `i`.`id`)) join `ingredient_units` `iu` on(`i`.`unit` = `iu`.`id`));

--
-- Dumping data for table `vwpurchase_order_items`
--
INSERT INTO `vwpurchase_order_items` VALUES
('7','7','Milk','3','ml','2','200.00','300.00','600.00','400.00','2','2025-10-15 03:29:11','2025-10-15 03:05:54','2025-10-15 03:29:11'),
('9','8','Syrups','3','ml','1','120.00','150.00','150.00','120.00','1','2025-10-14 17:52:50','2025-10-15 03:31:11','2025-10-14 17:52:50'),
('5','5','Cup','1','Pc/s','2','50.00','120.00','240.00','100.00','2','2025-10-15 02:34:26','2025-10-15 02:34:02','2025-10-15 02:34:26'),
('16','15','Cup','1','Pc/s','3','50.00','100.00','300.00','150.00','3','2025-10-26 21:30:23','2025-10-26 21:29:00','2025-10-26 21:30:23'),
('6','6','Coffee Bean','2','Gram','3','250.00','300.00','900.00','750.00','3','2025-10-15 02:57:57','2025-10-15 02:35:41','2025-10-15 02:57:57'),
('12','11','Coffee Bean','2','Gram','2','250.00','180.00','360.00','500.00','2','2025-10-16 17:33:34','2025-10-16 17:33:09','2025-10-16 17:33:34'),
('11','10','Whipped Cream','3','ml','2','250.00','400.00','800.00','500.00','2','2025-10-16 13:35:53','2025-10-16 13:33:48','2025-10-16 13:35:53'),
('2','2','Cup (large)','1','Pc/s','2','1.00','140.00','280.00','2.00','2','2025-10-15 02:06:13','2025-10-15 01:56:20','2025-10-15 02:06:13'),
('8','7','Cup (large)','1','Pc/s','3','50.00','180.00','540.00','150.00','3','2025-10-15 03:29:11','2025-10-15 03:05:54','2025-10-15 03:29:11'),
('10','9','Cup (large)','1','Pc/s','2','50.00','180.00','360.00','100.00','2','2025-10-16 03:33:16','2025-10-16 03:32:54','2025-10-16 03:33:16'),
('13','12','Cup (large)','1','Pc/s','2','50.00','180.00','360.00','100.00','2','2025-10-16 22:50:14','2025-10-16 22:49:28','2025-10-16 22:50:14'),
('14','13','Cup (large)','1','Pc/s','1','50.00','180.00','180.00','50.00','1','2025-10-16 22:52:21','2025-10-16 22:51:12','2025-10-16 22:52:21'),
('15','14','Cup (large)','1','Pc/s','2','50.00','180.00','360.00','100.00','2','2025-10-17 00:04:24','2025-10-17 00:02:14','2025-10-17 00:04:24'),
('1','1','Cacao','2','Gram','13','250.00','200.00','2600.00','3250.00','13','2025-10-14 15:50:17','2025-10-14 14:49:59','2025-10-14 11:47:38'),
('3','3','Cacao','2','Gram','2','1.00','140.00','280.00','2.00','2','2025-10-15 02:21:50','2025-10-15 02:15:01','2025-10-15 02:21:50'),
('4','4','Cacao','2','Gram','1','200.00','210.00','210.00','200.00','1','2025-10-15 02:32:11','2025-10-15 02:31:54','2025-10-15 02:32:11');

--
-- Table structure for table `vwtransaction`
--
DROP TABLE IF EXISTS `vwtransaction`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vwtransaction` AS select `t`.`transact_id` AS `transact_id`,`t`.`transactionID` AS `transactionID`,`t`.`order` AS `order`,coalesce(`pd`.`payment_methods`,`t`.`paymentMethod`) AS `paymentMethod`,coalesce(`pd`.`reference_numbers`,`t`.`reference`) AS `reference`,`t`.`orderType` AS `orderType`,`t`.`discountType` AS `discountType`,`t`.`discountAmount` AS `discountAmount`,`t`.`total` AS `total`,`pd`.`total_amount` AS `amountReceived`,`pd`.`total_change` AS `change`,`t`.`time` AS `time`,`t`.`date` AS `date`,`t`.`status` AS `status`,`t`.`reason` AS `reason`,coalesce(`t`.`customerName`,concat(`m`.`fname`,' ',`m`.`lname`),'Walk-in Customer') AS `customerName`,concat(`e`.`fname`,' ',`e`.`lname`) AS `employee`,`v`.`apporover` AS `approver`,concat(`m`.`fname`,' ',`m`.`lname`) AS `membersName` from ((((`transactiontb` `t` left join (select `payment_details`.`transaction_id` AS `transaction_id`,group_concat(distinct `payment_details`.`payment_method` order by `payment_details`.`payment_id` ASC separator ', ') AS `payment_methods`,group_concat(distinct `payment_details`.`reference_number` order by `payment_details`.`payment_id` ASC separator ', ') AS `reference_numbers`,sum(`payment_details`.`amount`) AS `total_amount`,sum(`payment_details`.`change_amount`) AS `total_change` from `payment_details` group by `payment_details`.`transaction_id`) `pd` on(`t`.`transact_id` = `pd`.`transaction_id`)) left join `employee` `e` on(`t`.`employee_id` = `e`.`employee_id`)) left join `vwvoidhistory` `v` on(`t`.`transactionID` = `v`.`transaction_id`)) left join `membership` `m` on(`t`.`members_id` = `m`.`members_id`));

--
-- Dumping data for table `vwtransaction`
--
INSERT INTO `vwtransaction` VALUES
('5',NULL,'[{\"productId\":\"6\",\"sizeId\":\"3\",\"name\":\"Caramel\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115},{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'263.20',NULL,NULL,'06:53:07','2025-04-04','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('6',NULL,'[{\"productId\":\"6\",\"sizeId\":\"3\",\"name\":\"Caramel\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115},{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'263.20',NULL,NULL,'13:02:12','2025-04-04','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('7',NULL,'[{\"productId\":\"6\",\"sizeId\":\"3\",\"name\":\"Caramel\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115},{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'263.20',NULL,NULL,'13:02:41','2025-04-04','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('8',NULL,'[{\"productId\":\"6\",\"sizeId\":\"3\",\"name\":\"Caramel\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115},{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'263.20',NULL,NULL,'13:03:04','2025-04-04','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('9',NULL,'[{\"productId\":\"4\",\"sizeId\":\"3\",\"name\":\"Vanilla\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":110,\"total\":110},{\"productId\":\"7\",\"sizeId\":\"3\",\"name\":\"Spanish Latte\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'252.00',NULL,NULL,'13:04:09','2025-04-04','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('10',NULL,'[{\"productId\":\"21\",\"sizeId\":\"3\",\"name\":\"Lemonade\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":75,\"total\":75}]','cash',NULL,'',NULL,NULL,'84.00',NULL,NULL,'13:07:59','2025-04-04','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('11',NULL,'[{\"productId\":\"21\",\"sizeId\":\"3\",\"name\":\"Lemonade\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":75,\"total\":75}]','cash',NULL,'',NULL,NULL,'84.00',NULL,NULL,'13:08:03','2025-04-04','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('12',NULL,'[{\"productId\":\"4\",\"sizeId\":\"3\",\"name\":\"Vanilla\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":110,\"total\":110},{\"productId\":\"8\",\"sizeId\":\"3\",\"name\":\"Macchiato\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'257.60',NULL,NULL,'13:09:31','2025-04-04','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('13',NULL,'[{\"productId\":\"6\",\"sizeId\":\"3\",\"name\":\"Caramel\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115},{\"productId\":\"8\",\"sizeId\":\"3\",\"name\":\"Macchiato\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'263.20',NULL,NULL,'13:11:01','2025-04-04','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('14',NULL,'[{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'134.40',NULL,NULL,'13:25:59','2025-04-04','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('15',NULL,'[{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'134.40',NULL,NULL,'13:26:01','2025-04-04','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('16',NULL,'[{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'134.40',NULL,NULL,'13:26:01','2025-04-04','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('17',NULL,'[{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'134.40',NULL,NULL,'13:26:01','2025-04-04','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('18',NULL,'[{\"productId\":\"28\",\"sizeId\":\"4\",\"name\":\"Mochaccino\",\"size\":\"\\n                                        Large\",\"quantity\":1,\"price\":130,\"total\":130}]','cash',NULL,'',NULL,NULL,'145.60',NULL,NULL,'13:56:50','2025-04-04','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('19',NULL,'[{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'134.40',NULL,NULL,'14:02:33','2025-04-04','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('20',NULL,'[{\"productId\":\"4\",\"sizeId\":\"3\",\"name\":\"Vanilla\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":110,\"total\":110},{\"productId\":\"8\",\"sizeId\":\"3\",\"name\":\"Macchiato\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'257.60',NULL,NULL,'23:21:38','2025-04-05','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('21',NULL,'[{\"productId\":\"6\",\"sizeId\":\"3\",\"name\":\"Caramel\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'128.80',NULL,NULL,'23:22:38','2025-04-05','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('22',NULL,'[{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'134.40',NULL,NULL,'23:24:03','2025-04-05','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('23',NULL,'[{\"productId\":\"8\",\"sizeId\":\"3\",\"name\":\"Macchiato\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120},{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'268.80',NULL,NULL,'23:24:55','2025-04-05','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('24',NULL,'[{\"productId\":\"6\",\"sizeId\":\"3\",\"name\":\"Caramel\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115},{\"productId\":\"8\",\"sizeId\":\"3\",\"name\":\"Macchiato\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'263.20',NULL,NULL,'22:10:07','2025-04-06','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('25',NULL,'[{\"productId\":\"28\",\"sizeId\":\"4\",\"name\":\"Mochaccino\",\"size\":\"\\n                                        Large\",\"quantity\":1,\"price\":130,\"total\":130},{\"productId\":\"7\",\"sizeId\":\"3\",\"name\":\"Spanish Latte\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'274.40',NULL,NULL,'22:10:32','2025-04-06','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('26',NULL,'[{\"productId\":\"28\",\"sizeId\":\"4\",\"name\":\"Mochaccino\",\"size\":\"\\n                                        Large\",\"quantity\":1,\"price\":130,\"total\":130},{\"productId\":\"7\",\"sizeId\":\"3\",\"name\":\"Spanish Latte\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'274.40',NULL,NULL,'22:11:08','2025-04-06','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('27',NULL,'[{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120},{\"productId\":\"8\",\"sizeId\":\"3\",\"name\":\"Macchiato\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":120,\"total\":120}]','cash',NULL,'',NULL,NULL,'268.80',NULL,NULL,'22:11:57','2025-04-06','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('28',NULL,'[{\"productId\":\"4\",\"sizeId\":\"3\",\"name\":\"Vanilla\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":110,\"total\":110},{\"productId\":\"5\",\"sizeId\":\"3\",\"name\":\"Cappuccino\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":110,\"total\":110},{\"productId\":\"6\",\"sizeId\":\"3\",\"name\":\"Caramel\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115},{\"productId\":\"7\",\"sizeId\":\"3\",\"name\":\"Spanish Latte\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115},{\"productId\":\"28\",\"sizeId\":\"4\",\"name\":\"Mochaccino\",\"size\":\"\\n                                        Large\",\"quantity\":1,\"price\":130,\"total\":130},{\"productId\":\"9\",\"sizeId\":\"3\",\"name\":\"Coffee Jelly\",\"size\":\"\\n                                        Medium\",\"quantity\":7,\"price\":120,\"total\":840}]','cash',NULL,'',NULL,NULL,'1590.40',NULL,NULL,'02:58:16','2025-04-10','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('29',NULL,'[{\"productId\":\"5\",\"sizeId\":\"3\",\"name\":\"Cappuccino\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":110,\"total\":110},{\"productId\":\"6\",\"sizeId\":\"3\",\"name\":\"Caramel\",\"size\":\"\\n                                        Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'252.00',NULL,NULL,'02:59:04','2025-04-10','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('30',NULL,'[{\"productId\":\"7\",\"sizeId\":\"3\",\"name\":\"Spanish Latte\",\"size\":\"\\n                                        Medium\",\"quantity\":2,\"price\":115,\"total\":230}]','cash',NULL,'',NULL,NULL,'257.60',NULL,NULL,'03:00:31','2025-04-10','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('31',NULL,'[{\"productId\":\"5\",\"sizeId\":\"3\",\"name\":\"Cappuccino\",\"size\":\"Size: \\n                                                                                        Medium                                                                                    \",\"quantity\":1,\"price\":110,\"total\":110},{\"productId\":\"6\",\"sizeId\":\"3\",\"name\":\"Caramel\",\"size\":\"Size: \\n                                                                                        Medium                                                                                    \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'252.00',NULL,NULL,'13:57:52','2025-04-19','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('32',NULL,'[{\"productId\":\"5\",\"sizeId\":\"3\",\"name\":\"Cappuccino\",\"size\":\"Size: \\n                                                                                        Medium                                                                                    \",\"quantity\":1,\"price\":110,\"total\":110},{\"productId\":\"6\",\"sizeId\":\"3\",\"name\":\"Caramel\",\"size\":\"Size: \\n                                                                                        Medium                                                                                    \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'252.00',NULL,NULL,'13:59:08','2025-04-19','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('33',NULL,'[{\"productId\":\"4\",\"sizeId\":\"3\",\"name\":\"Vanilla\",\"size\":\"Size: \\n                                          Medium\\n                                          \",\"quantity\":5,\"price\":110,\"total\":550}]','cash',NULL,'',NULL,NULL,'616.00',NULL,NULL,'19:21:45','2025-04-19','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('34',NULL,'[{\"productId\":\"4\",\"sizeId\":\"3\",\"name\":\"Vanilla\",\"size\":\"Size: \\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"productId\":\"5\",\"sizeId\":\"3\",\"name\":\"Cappuccino\",\"size\":\"Size: \\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'246.40',NULL,NULL,'19:38:48','2025-04-19','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('35',NULL,'[{\"productId\":\"4\",\"sizeId\":\"3\",\"name\":\"Vanilla\",\"size\":\"Size: \\n                                                                                    Medium                                                                                \",\"quantity\":12,\"price\":110,\"total\":1320},{\"productId\":\"5\",\"sizeId\":\"3\",\"name\":\"Cappuccino\",\"size\":\"Size: \\n                                                                                    Medium                                                                                \",\"quantity\":12,\"price\":110,\"total\":1320}]','cash',NULL,'',NULL,NULL,'2956.80',NULL,NULL,'19:41:21','2025-04-19','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('36',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20',NULL,NULL,'01:44:42','2025-04-20','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('37',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20',NULL,NULL,'01:50:35','2025-04-20','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('38',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20',NULL,NULL,'01:51:58','2025-04-20','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('39',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20',NULL,NULL,'02:01:40','2025-04-20','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('40',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20',NULL,NULL,'02:08:37','2025-04-20','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('41',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20',NULL,NULL,'02:09:58','2025-04-20','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('42',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20',NULL,NULL,'02:14:19','2025-04-20','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('43',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20',NULL,NULL,'02:15:02','2025-04-20','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('44',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'246.40',NULL,NULL,'02:17:28','2025-04-20','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('45',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20',NULL,NULL,'02:18:40','2025-04-20','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('46',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20',NULL,NULL,'02:22:12','2025-04-20','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('47',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20',NULL,NULL,'02:31:24','2025-04-20','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('48',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'246.40',NULL,NULL,'02:44:53','2025-04-20','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('49',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20',NULL,NULL,'02:48:37','2025-04-20','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('50',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20',NULL,NULL,'03:02:05','2025-04-20','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('51',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'123.20',NULL,NULL,'03:06:25','2025-04-20','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('52',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'123.20',NULL,NULL,'03:09:08','2025-04-20','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('53',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'246.40',NULL,NULL,'03:10:21','2025-04-20','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('54',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":3,\"price\":110,\"total\":330},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":3,\"price\":115,\"total\":345},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"8\",\"size_id\":\"3\",\"product_name\":\"Macchiato\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":2,\"price\":120,\"total\":240},{\"product_id\":\"9\",\"size_id\":\"3\",\"product_name\":\"Coffee Jelly\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":120,\"total\":120},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115},{\"product_id\":\"10\",\"size_id\":\"3\",\"product_name\":\"Latte\",\"size\":\"\\n                                          Medium\\n                                          \",\"quantity\":1,\"price\":115,\"total\":115},{\"product_id\":\"11\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                          Medium\\n                                          \",\"quantity\":1,\"price\":115,\"total\":115},{\"product_id\":\"13\",\"size_id\":\"3\",\"product_name\":\"Macchiato\",\"size\":\"\\n                                          Medium\\n                                          \",\"quantity\":1,\"price\":135,\"total\":135},{\"product_id\":\"14\",\"size_id\":\"3\",\"product_name\":\"Strawberry\",\"size\":\"\\n                                          Medium\\n                                          \",\"quantity\":8,\"price\":135,\"total\":1080},{\"product_id\":\"21\",\"size_id\":\"3\",\"product_name\":\"Lemonade\",\"size\":\"\\n                                          Medium\\n                                          \",\"quantity\":10,\"price\":75,\"total\":750}]','cash',NULL,'',NULL,NULL,'3869.60',NULL,NULL,'00:23:28','2025-04-21','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('58',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'375.20',NULL,NULL,'12:26:09','2025-04-25','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('59',NULL,'[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano\",\"size\":\"\\n                                                                                    N/A                                                                                \",\"quantity\":1,\"price\":75,\"total\":75}]','cash',NULL,'',NULL,NULL,'84.00',NULL,NULL,'12:30:21','2025-04-25','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('63',NULL,'[{\"product_id\":\"19\",\"size_id\":\"1\",\"product_name\":\"Carbonara\",\"size\":\"\\n                                                                                    N/A                                                                                \",\"quantity\":1,\"price\":85,\"total\":85},{\"product_id\":\"51\",\"size_id\":\"1\",\"product_name\":\"Spaghetti w Garlic Toast\",\"size\":\"\\n                                                                                    N/A                                                                                \",\"quantity\":1,\"price\":85,\"total\":85},{\"product_id\":\"53\",\"size_id\":\"1\",\"product_name\":\"Sea Food Aglio Olio\",\"size\":\"\\n                                                                                    N/A                                                                                \",\"quantity\":3,\"price\":145,\"total\":435}]','cash',NULL,'',NULL,NULL,'677.60',NULL,NULL,'13:52:31','2025-04-25','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('64',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'246.40',NULL,NULL,'13:53:22','2025-04-25','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('65',NULL,'[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110},{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'246.40',NULL,NULL,'13:54:23','2025-04-25','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('72',NULL,'[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'128.80',NULL,NULL,'11:59:33','2025-04-27','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('73',NULL,'[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75}]','cash',NULL,'',NULL,NULL,'84.00',NULL,NULL,'12:03:45','2025-04-27','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('74',NULL,'[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'123.20',NULL,NULL,'12:04:24','2025-04-27','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('75',NULL,'[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'123.20',NULL,NULL,'12:05:05','2025-04-27','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('76',NULL,'[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'128.80',NULL,NULL,'12:05:34','2025-04-27','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('77',NULL,'[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195}]','cash',NULL,'',NULL,NULL,'218.40',NULL,NULL,'12:06:10','2025-04-27','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('78',NULL,'[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'128.80',NULL,NULL,'12:07:12','2025-04-27','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('79',NULL,'[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195}]','cash',NULL,'',NULL,NULL,'218.40',NULL,NULL,'12:07:35','2025-04-27','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('80',NULL,'[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195}]','cash',NULL,'',NULL,NULL,'218.40',NULL,NULL,'12:08:44','2025-04-27','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('81',NULL,'[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195}]','cash',NULL,'',NULL,NULL,'218.40',NULL,NULL,'12:09:14','2025-04-27','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('82',NULL,'[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'128.80',NULL,NULL,'12:10:13','2025-04-27','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('83',NULL,'[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'123.20',NULL,NULL,'12:10:36','2025-04-27','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('84',NULL,'[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'128.80',NULL,NULL,'13:41:53','2025-04-27','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('85',NULL,'[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"\\n                                                                                    Medium                                                                                \",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'128.80',NULL,NULL,'13:43:56','2025-04-27','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('86',NULL,'[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'123.20',NULL,NULL,'13:46:15','2025-04-27','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('87',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'123.20',NULL,NULL,'13:50:25','2025-04-27','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('88',NULL,'[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,'',NULL,NULL,'123.20',NULL,NULL,'13:50:44','2025-04-27','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('96',NULL,'[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,'0','257.60',NULL,NULL,'02:42:58','2025-04-28','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('97','250427-020528','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'128.80',NULL,NULL,'02:05:35','2025-04-28','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('98','250428-085439','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'128.80',NULL,NULL,'08:54:45','2025-04-28','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('100','250428-091758','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,'0','128.80',NULL,NULL,'10:03:10','2025-04-28','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('101','250428-100132','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Lat..\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,'',NULL,NULL,'128.80',NULL,NULL,'10:01:37','2025-04-28','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('102','250428-012314','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,NULL,NULL,'0','128.80',NULL,NULL,'01:23:35','2025-04-29','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('103','250428-012344','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,NULL,NULL,'0','128.80',NULL,NULL,'01:23:54','2025-04-29','0',NULL,'Walk-in Customer',NULL,NULL,'Lady Joy Porras'),
('104','250428-012622','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,NULL,NULL,'0','128.80',NULL,NULL,'01:26:31','2025-04-29','0',NULL,'Walk-in Customer',NULL,NULL,'Lady Joy Porras'),
('105','250428-012635','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,NULL,NULL,'0','128.80',NULL,NULL,'01:26:46','2025-04-29','0',NULL,'Walk-in Customer',NULL,NULL,'Lady Joy Porras'),
('106','250428-012656','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115}]','cash',NULL,NULL,NULL,'0','128.80',NULL,NULL,'01:27:02','2025-04-29','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('107','250428-012704','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110}]','cash',NULL,NULL,NULL,'0','252.00',NULL,NULL,'01:27:33','2025-04-29','0',NULL,'Walk-in Customer',NULL,NULL,'Lady Joy Porras'),
('109','250428-022638','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":88,\"discounted\":true,\"discount_amount\":22},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,NULL,'senior','45','180.00',NULL,NULL,'02:26:56','2025-04-29','0',NULL,'Walk-in Customer',NULL,NULL,'Lady Joy Porras'),
('110','250501-105609','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino..\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,NULL,NULL,'0','397.60',NULL,NULL,'10:56:20','2025-05-01','0',NULL,'Walk-in Customer',NULL,NULL,'Lady Joy Porras'),
('111','250501-072801','[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano..\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry C..\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwic..\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":65,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"50\",\"size_id\":\"1\",\"product_name\":\"Ham Sandwic..\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,NULL,NULL,'0','459.20',NULL,NULL,'07:40:07','2025-05-02','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('112','250502-092335','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','gcash',NULL,NULL,NULL,'0','128.80',NULL,NULL,'09:24:57','2025-05-02','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('113','250502-100953','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,NULL,NULL,'0','123.20',NULL,NULL,'10:15:19','2025-05-02','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('114','250502-115232','[{\"product_id\":\"20\",\"size_id\":\"1\",\"product_name\":\"Student Pastil Meal\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"9\",\"size_id\":\"3\",\"product_name\":\"Coffee Jelly\",\"size\":\"Medium\",\"quantity\":1,\"price\":120,\"total\":120,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"8\",\"size_id\":\"3\",\"product_name\":\"Macchiato\",\"size\":\"Medium\",\"quantity\":1,\"price\":120,\"total\":120,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,NULL,NULL,'0','352.80',NULL,NULL,'12:15:23','2025-05-02','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('162','250503-031836','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','128.80','130.00','1.20','01:31:12','2025-05-05','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('163','250503-042732','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','257.60',NULL,NULL,'04:27:32','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('164','250503-042952','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','257.60',NULL,NULL,'04:29:52','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('165','250503-043216','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','274.40',NULL,NULL,'04:32:16','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('166','250503-044249','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','128.80',NULL,NULL,'04:42:49','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('167','250503-044742','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','274.40',NULL,NULL,'04:47:42','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('168','250503-045337','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','274.40',NULL,NULL,'04:53:37','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('169','250503-045829','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','274.40',NULL,NULL,'04:58:29','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('170','250503-050313','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','membership','','dinein','membership','8.05','119.78',NULL,NULL,'05:03:13','2025-05-04','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('171','250504-104347','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','257.60',NULL,NULL,'10:43:47','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('172','250504-104516','[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake\",\"size\":\"N/A\",\"quantity\":16,\"price\":195,\"total\":3120,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','3494.40',NULL,NULL,'10:45:16','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('173','250504-104606','[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake\",\"size\":\"N/A\",\"quantity\":5,\"price\":195,\"total\":975,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','1092.00',NULL,NULL,'10:46:06','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('174','250504-104652','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":34,\"price\":115,\"total\":3910,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','4379.20',NULL,NULL,'10:46:52','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('175','250504-104736','[{\"product_id\":\"20\",\"size_id\":\"1\",\"product_name\":\"Student Pastil Meal\",\"size\":\"N/A\",\"quantity\":30,\"price\":75,\"total\":2250,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','2520.00',NULL,NULL,'10:47:36','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('176','250504-111730','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash','','takeout',NULL,'0','257.60',NULL,NULL,'11:17:30','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('177','250504-120218','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":92,\"discounted\":true,\"discount_amount\":23},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":92,\"discounted\":true,\"discount_amount\":23}]','cash','','dinein','senior','46','184.00',NULL,NULL,'12:02:18','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('178','250504-120928','[{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":65,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"50\",\"size_id\":\"1\",\"product_name\":\"Ham Sandwich\",\"size\":\"N/A\",\"quantity\":5,\"price\":75,\"total\":375,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','548.80',NULL,NULL,'12:09:28','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('179','250504-125552','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','274.40',NULL,NULL,'12:55:52','2025-05-04','2','lasang panis','Walk-in Customer','Natalie Damo','Nathaniel Custodio',NULL),
('180','250504-125656','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','274.40',NULL,NULL,'12:56:56','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('181','250504-125807','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','274.40',NULL,NULL,'12:58:07','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('182','250504-133729','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash','','dinein',NULL,'0','257.60',NULL,NULL,'13:37:29','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('183','250504-135045','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":102.3,\"discounted\":true,\"discount_amount\":7.700000000000001},{\"product_id\":\"9\",\"size_id\":\"3\",\"product_name\":\"Coffee Jelly\",\"size\":\"Medium\",\"quantity\":1,\"price\":120,\"total\":111.6,\"discounted\":true,\"discount_amount\":8.4}]','cash','','dinein','membership','24.15','359.35',NULL,NULL,'13:50:45','2025-05-04','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('186','250504-140507','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":102.3,\"discounted\":true,\"discount_amount\":7.700000000000001},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','membership','0398859347','dinein','membership','15.75','234.36','234.36','0.00','14:05:07','2025-05-04','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('187','250504-141348','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130}]','hold',NULL,NULL,NULL,NULL,'403.20',NULL,NULL,'14:14:00','2025-05-04','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('188','250504-142518','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":102.3,\"discounted\":true,\"discount_amount\":7.700000000000001},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','membership','0398859347','dinein','membership','15.75','234.36','234.36','0.00','14:25:18','2025-05-04','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('189','250504-144105','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":102.3,\"discounted\":true,\"discount_amount\":7.700000000000001}]','cash',NULL,'dinein','membership','7.7','114.58','114.58','0.00','14:41:05','2025-05-04','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('190','250504-144142','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":102.3,\"discounted\":true,\"discount_amount\":7.700000000000001}]','membership','0398859347','dinein','membership','7.7','114.58','114.58','0.00','14:41:42','2025-05-04','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('191','250504-145905','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','membership','0398859347','dinein',NULL,'0','252.00','252.00','0.00','14:59:05','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('192','250504-145921','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','membership','0398859347','dinein','membership','0','252.00','252.00','0.00','14:59:21','2025-05-04','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('193','250504-150858','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','252.00','252.00','0.00','15:08:58','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('194','250504-151814','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','252.00','300.00','48.00','15:18:14','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('195','250504-152150','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','cash',NULL,'dinein','membership','16.1','239.57','300.00','60.43','15:21:50','2025-05-04','0',NULL,'Nathaniel Custodio','Natalie Damo',NULL,'Nathaniel Custodio'),
('196','250504-152226','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','membership','0617999507','dinein','membership','16.1','239.57','240.00','0.00','15:22:26','2025-05-04','0',NULL,'Nathaniel Custodio','Natalie Damo',NULL,'Nathaniel Custodio'),
('197','250504-152408','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":65,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','604.80','700.00','95.20','15:24:08','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('198','250504-152451','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','431.20','450.00','18.80','15:24:51','2025-05-04','0',NULL,'ikaw bahala','Natalie Damo',NULL,NULL),
('199','250504-152626','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":92,\"discounted\":true,\"discount_amount\":23},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":92,\"discounted\":true,\"discount_amount\":23}]','cash',NULL,'dinein','senior','46','184.00','200.00','16.00','15:26:26','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('200','250504-153034','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','257.60','300.00','42.40','15:30:34','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('201','250504-153102','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','membership','0617999507','dinein','membership','16.1','239.57','240.00','0.00','15:31:02','2025-05-04','0',NULL,'Nathaniel Custodio','Natalie Damo',NULL,'Nathaniel Custodio'),
('202','250504-154118','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":120.9,\"discounted\":true,\"discount_amount\":9.100000000000001}]','membership','0398859347','dinein','membership','25.2','374.98','375.00','0.00','15:41:18','2025-05-04','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('203','250504-154839','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','257.60','200.00','0.00','15:48:39','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('204','250504-155132','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','cash',NULL,'dinein','membership','16.1','239.57','10.00','0.00','15:51:32','2025-05-04','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('205','250504-155152','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','membership','0398859347','dinein','membership','16.1','239.57','250.00','0.00','15:51:52','2025-05-04','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('206','250504-155221','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":92,\"discounted\":true,\"discount_amount\":23},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":92,\"discounted\":true,\"discount_amount\":23}]','cash',NULL,'dinein','senior','46','184.00','200.00','16.00','15:52:21','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('207','250504-155303','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','cash, membership','0398859347','dinein','membership','16.1','239.57','240.00','0.00','15:53:03','2025-05-04','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('208','250504-160116','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','cash, membership','0398859347','dinein','membership','16.1','239.57','220.00','0.00','16:01:16','2025-05-04','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('209','250504-162446','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','cash, membership','0398859347','dinein','membership','16.1','239.57','202.00','0.00','16:24:46','2025-05-04','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('210','250504-163536','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','membership','0398859347','dinein','membership','16.1','239.57','240.00','0.00','16:35:36','2025-05-04','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('211','250504-163606','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":65,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','201.60','202.00','0.40','16:36:06','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('212','250504-163707','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','cash, membership','0398859347','dinein','membership','16.1','239.57','310.00','60.43','16:37:07','2025-05-04','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('213','250504-163917','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','cash, membership','0398859347','dinein','membership','16.1','239.57','240.00','0.00','16:39:17','2025-05-04','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('214','250504-163942','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','257.60','300.00','42.40','16:39:42','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('215','250504-164023','[{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":60.45,\"discounted\":true,\"discount_amount\":4.550000000000001},{\"product_id\":\"50\",\"size_id\":\"1\",\"product_name\":\"Ham Sandwich\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":69.75,\"discounted\":true,\"discount_amount\":5.250000000000001}]','membership','0398859347','dinein','membership','9.8','145.82','146.00','0.00','16:40:23','2025-05-04','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('216','250504-164117','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','gcash, membership','31231231231, 0398859347','dinein','membership','16.1','239.57','240.00','0.00','16:41:17','2025-05-04','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('217','250504-165745','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":120.9,\"discounted\":true,\"discount_amount\":9.100000000000001}]','cash, membership','0398859347','dinein','membership','25.2','374.98','400.00','0.00','16:57:45','2025-05-04','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('218','250504-170203','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','403.20','404.00','0.80','17:02:03','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('219','250504-171612','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','257.60','300.00','42.40','17:16:12','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('220','250504-171636','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','403.20','404.00','0.80','17:16:36','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('221','250504-182423','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','403.20','404.00','0.80','18:24:23','2025-05-04','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('222','250504-182507','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":102.3,\"discounted\":true,\"discount_amount\":7.700000000000001},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','cash, membership','0398859347','dinein','membership','15.75','234.36','235.00','0.00','18:25:07','2025-05-04','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('223','250504-183148','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":120.9,\"discounted\":true,\"discount_amount\":9.100000000000001}]','cash, membership','0398859347','dinein','membership','17.15','255.19','255.19','0.00','18:31:48','2025-05-04','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('224','250504-190057','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','gcash','234567890','dinein',NULL,'0','274.40','274.40','0.00','01:30:22','2025-05-05','0',NULL,'Walk-in Customer',NULL,NULL,NULL),
('225','250504-190351','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":120.9,\"discounted\":true,\"discount_amount\":9.100000000000001}]','cash, membership','0398859347','dinein','membership','17.15','255.19','256.00','0.00','19:03:51','2025-05-04','0',NULL,'Lady Joy Porras','Nathaniel Custodio',NULL,'Lady Joy Porras'),
('226','250504-191216','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','257.60','300.00','42.40','19:12:16','2025-05-04','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('227','250504-191320','[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"16\",\"size_id\":\"1\",\"product_name\":\"Ginger Tea\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','140.00','140.00','0.00','19:13:20','2025-05-04','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('228','250504-012152','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','274.40','300.00','25.60','01:21:52','2025-05-05','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('229','250504-012240','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":46.5,\"discounted\":true,\"discount_amount\":3.5000000000000004},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":60.45,\"discounted\":true,\"discount_amount\":4.550000000000001},{\"product_id\":\"50\",\"size_id\":\"1\",\"product_name\":\"Ham Sandwich\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":69.75,\"discounted\":true,\"discount_amount\":5.250000000000001}]','cash, membership','0398859347','dinein','membership','29.4','437.47','438.00','0.00','01:22:40','2025-05-05','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('230','250504-012323','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":92,\"discounted\":true,\"discount_amount\":23},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":92,\"discounted\":true,\"discount_amount\":23},{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":60,\"discounted\":true,\"discount_amount\":15}]','gcash','9784231231','dinein','pwd','61','244.00','244.00','0.00','01:23:23','2025-05-05','0',NULL,'Herras','Natalie Damo',NULL,NULL),
('231','250504-012353','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','274.40','300.00','25.60','01:23:53','2025-05-05','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('232','250504-012834','[{\"product_id\":\"20\",\"size_id\":\"1\",\"product_name\":\"Student Pastil Meal\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"19\",\"size_id\":\"1\",\"product_name\":\"Carbonara\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"52\",\"size_id\":\"1\",\"product_name\":\"Spanish Sardines Aglio Olio w Garlic Toast\",\"size\":\"N/A\",\"quantity\":1,\"price\":95,\"total\":95,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','285.60','300.00','14.40','01:28:34','2025-05-05','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('233','250504-012951','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":120.9,\"discounted\":true,\"discount_amount\":9.100000000000001}]','cash, membership','0398859347','dinein','membership','25.2','374.98','375.00','0.00','01:29:51','2025-05-05','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('234','250504-013140','[{\"product_id\":\"16\",\"size_id\":\"1\",\"product_name\":\"Ginger Tea\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":46.5,\"discounted\":true,\"discount_amount\":3.5000000000000004},{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":69.75,\"discounted\":true,\"discount_amount\":5.250000000000001},{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":46.5,\"discounted\":true,\"discount_amount\":3.5000000000000004},{\"product_id\":\"50\",\"size_id\":\"1\",\"product_name\":\"Ham Sandwich\",\"size\":\"N/A\",\"quantity\":3,\"price\":75,\"total\":209.25,\"discounted\":true,\"discount_amount\":5.250000000000001}]','membership','0398859347','dinein','membership','28','416.64','417.00','0.00','01:33:43','2025-05-05','0',NULL,'Lady Joy Porras',NULL,NULL,'Lady Joy Porras'),
('235','250504-013346','[{\"product_id\":\"11\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"12\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"Medium\",\"quantity\":1,\"price\":125,\"total\":125,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"13\",\"size_id\":\"3\",\"product_name\":\"Macchiato\",\"size\":\"Medium\",\"quantity\":1,\"price\":135,\"total\":135,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"14\",\"size_id\":\"3\",\"product_name\":\"Strawberry\",\"size\":\"Medium\",\"quantity\":1,\"price\":135,\"total\":135,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','571.20','571.20','0.00','01:36:51','2025-05-05','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('236','250504-014048','[{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":120.9,\"discounted\":true,\"discount_amount\":9.100000000000001},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','cash, membership','0398859347','dinein','membership','25.2','374.98','375.00','0.00','01:40:48','2025-05-05','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('237','250504-014137','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','257.60','300.00','42.40','01:57:46','2025-05-05','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('238','250504-014340','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','403.20','404.00','0.80','01:57:07','2025-05-05','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('239','250504-073027','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','274.40','300.00','25.60','07:30:27','2025-05-05','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('240','250504-073347','[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":65,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"50\",\"size_id\":\"1\",\"product_name\":\"Ham Sandwich\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','375.20','400.00','24.80','07:33:47','2025-05-05','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('241','250504-073804','[{\"product_id\":\"51\",\"size_id\":\"1\",\"product_name\":\"Spaghetti w Garlic Toast\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','95.20','100.00','4.80','07:38:04','2025-05-05','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('242','250504-074004','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','128.80','130.00','1.20','07:40:04','2025-05-05','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('243','250504-074031','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','128.80','130.00','1.20','07:40:31','2025-05-05','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('244','250504-074128','[{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":65,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"50\",\"size_id\":\"1\",\"product_name\":\"Ham Sandwich\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','156.80','160.00','3.20','07:41:28','2025-05-05','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('245','250504-074232','[{\"product_id\":\"9\",\"size_id\":\"3\",\"product_name\":\"Coffee Jelly\",\"size\":\"Medium\",\"quantity\":1,\"price\":120,\"total\":120,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','134.40','135.00','0.60','07:42:32','2025-05-05','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('246','250504-074500','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','257.60','300.00','42.40','07:45:00','2025-05-05','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('247','250504-074558','[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','84.00','100.00','16.00','07:45:58','2025-05-05','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('248','250504-074750','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":106.95,\"discounted\":true,\"discount_amount\":8.05}]','membership','0398859347','dinein','membership','16.1','239.57','249.00','0.00','07:47:50','2025-05-05','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('249','250504-075108','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','274.40','300.00','25.60','07:51:08','2025-05-05','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('250','250504-075146','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":92,\"discounted\":true,\"discount_amount\":23},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":92,\"discounted\":true,\"discount_amount\":23}]','cash',NULL,'dinein','senior','46','184.00','200.00','16.00','07:51:46','2025-05-05','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('251','250505-083523','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','128.80','130.00','1.20','08:35:23','2025-05-05','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('252','250505-083832','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','257.60','300.00','42.40','08:38:32','2025-05-05','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('253','250505-083937','[{\"product_id\":\"16\",\"size_id\":\"1\",\"product_name\":\"Ginger Tea\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','56.00','56.00','0.00','08:39:37','2025-05-05','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('254','250505-084246','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','128.80','130.00','1.20','08:42:46','2025-05-05','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('255','250505-084358','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','128.80','130.00','1.20','08:43:58','2025-05-05','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('256','250505-084415','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','123.20','130.00','6.80','08:44:15','2025-05-05','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('257','250505-084601','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','128.80','130.00','1.20','08:46:01','2025-05-05','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('258','250507-203356','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110}]','hold',NULL,NULL,NULL,NULL,'123.20',NULL,NULL,'20:34:04','2025-05-07','2','dawdwa','Walk-in Customer',NULL,'Nathaniel Custodio',NULL),
('260','250509-142854','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"9\",\"size_id\":\"3\",\"product_name\":\"Coffee Jelly\",\"size\":\"Medium\",\"quantity\":null,\"price\":120,\"total\":120,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','209.82','235.00','25.18','14:28:54','2025-05-09','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('261','250509-143001','[{\"product_id\":\"membership\",\"size_id\":\"renewal\",\"product_name\":\"Membership Renewal Fee\",\"size\":\"N/A\",\"quantity\":null,\"price\":300,\"total\":300,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','267.86','300.00','32.14','14:30:01','2025-05-09','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('262','250509-144006','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','205.36','230.00','24.64','14:40:06','2025-05-09','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('263','250509-144031','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','102.68','115.00','12.32','14:40:31','2025-05-09','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('264','250509-144051','[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano\",\"size\":\"N/A\",\"quantity\":null,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','66.96','75.00','8.04','14:40:51','2025-05-09','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('265','250510-144032','[{\"product_id\":\"membership\",\"size_id\":\"load\",\"product_name\":\"Membership Load\",\"size\":\"N/A\",\"quantity\":null,\"price\":150,\"total\":150,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','133.93','150.00','16.07','14:40:32','2025-05-10','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('266','250510-151342','[{\"product_id\":\"membership\",\"size_id\":\"load\",\"product_name\":\"Membership Load\",\"size\":\"N/A\",\"quantity\":null,\"price\":200,\"total\":200,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dinein',NULL,'0','178.57','200.00','21.43','15:13:42','2025-05-10','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('267','250510-034321','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":8.05}]','cash',NULL,'dinein','membership','8.05','0.00','107.00','0.05','03:43:21','2025-05-11','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('268','250510-035028','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":8.05}]','cash',NULL,'dinein','membership','8.05','0.00','107.00','0.05','03:50:28','2025-05-11','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('269','250510-035121','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":8.05}]','cash',NULL,'dinein','membership','8.05','0.00','107.00','0.05','03:51:21','2025-05-11','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('270','250510-035239','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":8.05}]','cash',NULL,'dinein','membership','8.05','0.00','107.00','0.05','03:52:39','2025-05-11','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('271','250510-035501','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":8.05}]','cash',NULL,'dinein','membership','8.05','0.00','107.00','0.05','03:55:01','2025-05-11','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('272','250510-035606','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":8.05}]','cash',NULL,'dinein','membership','8.05','0.00','107.00','0.05','03:56:06','2025-05-11','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('273','250510-040405','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":8.05}]','cash',NULL,'dine-in','membership','8.05','0.00','107.00','0.05','04:04:05','2025-05-11','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('274','250511-122754','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":230,\"discounted\":true,\"discount_amount\":8.05}]','cash',NULL,'dine-in','membership','16.1','0.00','329.00','0.10','12:27:54','2025-05-11','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('275','250511-123121','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dine-in',NULL,'0','0.00','115.00','0.00','12:31:21','2025-05-11','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('276','250511-123525','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dine-in',NULL,'0','0.00','115.00','0.00','12:35:25','2025-05-11','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('277','250511-123631','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":8.05}]','membership','0398859347','dine-in','membership','8.05','0.00','107.00','0.00','12:36:31','2025-05-11','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('278','250511-123726','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":23}]','cash',NULL,'dine-in','pwd','23','0.00','80.00','0.32','12:37:26','2025-05-11','0',NULL,'dwadawadsd','Natalie Damo',NULL,NULL),
('279','250511-132702','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dine-in',NULL,'0','0.00','115.00','0.00','13:27:02','2025-05-11','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('280','250511-132712','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":3,\"price\":115,\"total\":345,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dine-in',NULL,'0','0.00','345.00','0.00','13:27:12','2025-05-11','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('281','250511-133845','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dine-in',NULL,'0','0.00','115.00','0.00','13:38:45','2025-05-11','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('282','250511-134015','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dine-in',NULL,'0','0.00','115.00','0.00','13:40:15','2025-05-11','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('283','250511-134104','[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dine-in',NULL,'0','0.00','195.00','0.00','13:41:04','2025-05-11','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('284','250511-134248','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dine-in',NULL,'0','0.00','115.00','0.00','13:42:48','2025-05-11','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('285','250511-135558','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dine-in',NULL,'0','115.00','115.00','0.00','13:55:58','2025-05-11','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('286','250511-135636','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":23}]','cash',NULL,'dine-in','pwd','23','79.68','80.00','0.32','13:56:36','2025-05-11','0',NULL,'dwadaw','Natalie Damo',NULL,NULL),
('287','250511-135751','[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dine-in',NULL,'0','75.00','75.00','0.00','13:57:51','2025-05-11','2','panis at may ipis pang lumulutang','Walk-in Customer','Natalie Damo','Nathaniel Custodio',NULL),
('289','250511-145503','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"9\",\"size_id\":\"3\",\"product_name\":\"Coffee Jelly\",\"size\":\"Medium\",\"quantity\":1,\"price\":120,\"total\":120,\"discounted\":true,\"discount_amount\":8.4}]','cash, membership','0398859347','dine-in','membership','8.4','226.60','227.00','0.00','14:55:03','2025-05-11','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('290','250511-182126','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0}]','membership','0398859347','dine-in','membership','0','110.00','110.00','0.00','18:21:26','2025-05-11','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('291','250511-184542','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":true,\"discount_amount\":7.700000000000001}]','membership','0398859347','dine-in','membership','7.7','102.30','102.30','0.00','18:45:42','2025-05-11','0',NULL,'Lady Joy Porras','Natalie Damo',NULL,'Lady Joy Porras'),
('296','250512-211715','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":115}]','hold',NULL,NULL,NULL,NULL,'128.80',NULL,NULL,'21:17:22','2025-05-12','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('297','250512-003310','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dine-in',NULL,'0','115.00','115.00','0.00','00:33:10','2025-05-13','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('298','250512-021925','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte\",\"size\":\"Medium\",\"category\":\"Cold Drinks\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dine-in',NULL,'0','115.00','115.00','0.00','02:19:25','2025-05-13','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('299','250512-022025','[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano\",\"size\":\"N/A\",\"category\":\"Hot Drinks\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dine-in',NULL,'0','75.00','80.00','5.00','02:20:25','2025-05-13','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('300','250512-022034','[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake\",\"size\":\"N/A\",\"category\":\"Desserts\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dine-in',NULL,'0','195.00','200.00','5.00','02:20:34','2025-05-13','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('301','250512-022050','[{\"product_id\":\"19\",\"size_id\":\"1\",\"product_name\":\"Carbonara\",\"size\":\"N/A\",\"category\":\"Pasta Menu\",\"quantity\":4,\"price\":85,\"total\":340,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dine-in',NULL,'0','340.00','340.00','0.00','02:20:50','2025-05-13','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('302','250512-022112','[{\"product_id\":\"20\",\"size_id\":\"1\",\"product_name\":\"Student Pastil Meal\",\"size\":\"N/A\",\"category\":\"Food Menu\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dine-in',NULL,'0','75.00','90.00','15.00','02:21:12','2025-05-13','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('303','250512-025713','[{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino\",\"size\":\"Large\",\"category\":\"Cold Drinks\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"9\",\"size_id\":\"3\",\"product_name\":\"Coffee Jelly\",\"size\":\"Medium\",\"category\":\"Cold Drinks\",\"quantity\":1,\"price\":120,\"total\":120,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dine-in',NULL,'0','250.00','250.00','0.00','02:57:13','2025-05-13','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('304','250513-094444','[{\"product_id\":\"16\",\"size_id\":\"1\",\"product_name\":\"Ginger Tea\",\"size\":\"N/A\",\"category\":\"undefined\",\"quantity\":7,\"price\":50,\"total\":350,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake\",\"size\":\"N/A\",\"category\":\"Desserts\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread\",\"size\":\"N/A\",\"category\":\"Fastfood Menu\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich\",\"size\":\"N/A\",\"category\":\"Fastfood Menu\",\"quantity\":2,\"price\":65,\"total\":130,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"50\",\"size_id\":\"1\",\"product_name\":\"Ham Sandwich\",\"size\":\"N/A\",\"category\":\"Fastfood Menu\",\"quantity\":2,\"price\":75,\"total\":150,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"51\",\"size_id\":\"1\",\"product_name\":\"Spaghetti w Garlic Toast\",\"size\":\"N/A\",\"category\":\"Pasta Menu\",\"quantity\":2,\"price\":85,\"total\":170,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"52\",\"size_id\":\"1\",\"product_name\":\"Spanish Sardines Aglio Olio w Garlic Toast\",\"size\":\"N/A\",\"category\":\"Pasta Menu\",\"quantity\":2,\"price\":95,\"total\":190,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"53\",\"size_id\":\"1\",\"product_name\":\"Sea Food Aglio Olio\",\"size\":\"N/A\",\"category\":\"Pasta Menu\",\"quantity\":2,\"price\":145,\"total\":290,\"discounted\":false,\"discount_amount\":0},{\"product_id\":\"20\",\"size_id\":\"1\",\"product_name\":\"Student Pastil Meal\",\"size\":\"N/A\",\"category\":\"Food Menu\",\"quantity\":4,\"price\":75,\"total\":300,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dine-in',NULL,'0','1825.00','1825.00','0.00','09:44:44','2025-05-13','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('305','250516-020934','[{\"product_id\":\"16\",\"size_id\":\"1\",\"product_name\":\"Ginger Tea\",\"size\":\"N/A\",\"category\":\"undefined\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":true,\"discount_amount\":10}]','cash',NULL,'dine-in','pwd','10','34.64','35.00','0.36','02:09:34','2025-05-17','0',NULL,'dawd','Nathaniel Custodio',NULL,NULL),
('306','250516-022814','[{\"product_id\":\"16\",\"size_id\":\"1\",\"product_name\":\"Ginger Tea\",\"size\":\"N/A\",\"category\":\"Hot Drinks\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dine-in',NULL,'0','50.00','50.00','0.00','02:28:14','2025-05-17','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('307','250516-022900','[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano\",\"size\":\"N/A\",\"category\":\"Hot Drinks\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":true,\"discount_amount\":15}]','cash',NULL,'dine-in','pwd','15','51.96','52.00','0.04','02:29:00','2025-05-17','0',NULL,'dwada','Nathaniel Custodio',NULL,NULL),
('308','250516-031114','[{\"product_id\":\"membership\",\"size_id\":\"load\",\"product_name\":\"Membership Load\",\"size\":\"N/A\",\"category\":\"undefined\",\"quantity\":1,\"price\":200,\"total\":200,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dine-in',NULL,'0','200.00','200.00','0.00','03:11:14','2025-05-17','0',NULL,'Nathaniel Custodio','Natalie Damo',NULL,'Nathaniel Custodio'),
('309','250520-100835','[{\"product_id\":\"membership\",\"size_id\":\"load\",\"product_name\":\"Membership Load\",\"size\":\"N/A\",\"category\":\"Membership\",\"quantity\":1,\"price\":200,\"total\":200,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dine-in',NULL,'0','200.00','200.00','0.00','10:08:35','2025-05-20','0',NULL,'Nathaniel Custodio','Nathaniel Custodio',NULL,'Nathaniel Custodio'),
('310','250520-102548','[{\"product_id\":\"membership\",\"size_id\":\"load\",\"product_name\":\"Membership Load\",\"size\":\"N/A\",\"category\":\"Membership\",\"quantity\":1,\"price\":200,\"total\":200,\"discounted\":false,\"discount_amount\":0}]','cash',NULL,'dine-in',NULL,'0','200.00','200.00','0.00','10:25:48','2025-05-20','0',NULL,'Nathaniel Custodio','Nathaniel Custodio',NULL,'Nathaniel Custodio'),
('311','250520-103022','[{\"product_id\":\"membership\",\"size_id\":\"load\",\"product_name\":\"Membership Load\",\"size\":\"N/A\",\"category\":\"Membership\",\"quantity\":1,\"price\":200,\"total\":200,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false}]','cash',NULL,'dine-in',NULL,'0','200.00','200.00','0.00','10:30:22','2025-05-20','0',NULL,'Nathaniel Custodio','Nathaniel Custodio',NULL,'Nathaniel Custodio'),
('312','250520-111709','[{\"product_id\":\"membership\",\"size_id\":\"load\",\"product_name\":\"Membership Load\",\"size\":\"N/A\",\"category\":\"Membership\",\"quantity\":1,\"price\":200,\"total\":200,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','200.00','200.00','0.00','11:17:09','2025-05-20','0',NULL,'Nathaniel Custodio','Nathaniel Custodio',NULL,'Nathaniel Custodio'),
('313','250520-111910','[{\"product_id\":\"membership\",\"size_id\":\"load\",\"product_name\":\"Membership Load\",\"size\":\"N/A\",\"category\":\"Membership\",\"quantity\":1,\"price\":200,\"total\":200,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','gcash','2312312312312','dine-in',NULL,'0','200.00','200.00','0.00','11:19:10','2025-05-20','0',NULL,'Nathaniel Custodio','Nathaniel Custodio',NULL,'Nathaniel Custodio'),
('315','250825-223353','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte (20%)\",\"size\":\"Medium\",\"quantity\":3,\"price\":115,\"total\":345,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','345.00','400.00','55.00','22:33:53','2025-08-25','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('316','250910-010836','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"53\",\"size_id\":\"1\",\"product_name\":\"Sea Food Aglio Olio (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":145,\"total\":145,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','260.00','260.00','0.00','01:08:36','2025-09-11','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('317','250911-001015','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread (20%)\",\"size\":\"N/A\",\"quantity\":3,\"price\":50,\"total\":150,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','450.00','500.00','50.00','00:10:15','2025-09-12','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('318','250914-154835','[{\"product_id\":\"16\",\"size_id\":\"1\",\"product_name\":\"Ginger Tea (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','165.00','170.00','5.00','15:48:35','2025-09-14','0',NULL,'Walk-in Customer','Natalie Damo',NULL,NULL),
('319','250927-035326','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"24\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"51\",\"size_id\":\"1\",\"product_name\":\"Spaghetti w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','gcash','23213125412','dine-in',NULL,'0','305.00','305.00','0.00','03:53:26','2025-09-28','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('320','250927-035440','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":65,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"51\",\"size_id\":\"1\",\"product_name\":\"Spaghetti w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"20\",\"size_id\":\"1\",\"product_name\":\"Student Pastil Meal (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','585.00','600.00','15.00','03:54:40','2025-09-28','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('321','250927-035557','[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich (20%)\",\"size\":\"N/A\",\"quantity\":5,\"price\":65,\"total\":325,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":5,\"price\":115,\"total\":575,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','1095.00','1100.00','5.00','03:55:57','2025-09-28','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('322','250927-040307','[{\"product_id\":\"51\",\"size_id\":\"1\",\"product_name\":\"Spaghetti w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"52\",\"size_id\":\"1\",\"product_name\":\"Spanish Sardines Aglio Olio w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":95,\"total\":95,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"19\",\"size_id\":\"1\",\"product_name\":\"Carbonara (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"53\",\"size_id\":\"1\",\"product_name\":\"Sea Food Aglio Olio (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":145,\"total\":145,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','410.00','500.00','90.00','04:03:07','2025-09-28','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('323','250927-040412','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte (20%)\",\"size\":\"Medium\",\"category\":\"Cold Drinks\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"category\":\"Cold Drinks\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"category\":\"Cold Drinks\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','340.00','400.00','60.00','04:04:12','2025-09-28','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('324','250928-005153','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','230.00','230.00','0.00','00:51:54','2025-09-29','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('325','250928-010418','[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','270.00','270.00','0.00','01:04:19','2025-09-29','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('326','250928-010456','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','230.00','250.00','20.00','01:04:56','2025-09-29','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('327','250928-013803','[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','360.00','360.00','0.00','01:38:03','2025-09-29','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('328','251001-182353','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','128.80','130.00','1.20','18:23:53','2025-10-01','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('329','251003-183555','[{\"product_id\":\"9\",\"size_id\":\"3\",\"product_name\":\"Coffee Jelly (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":120,\"total\":120,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','134.40','135.00','0.60','18:35:55','2025-10-03','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('330','251003-040818','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','252.00','252.00','0.00','04:08:18','2025-10-04','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('331','251003-041128','[{\"product_id\":\"21\",\"size_id\":\"3\",\"product_name\":\"Lemonade (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','84.00','84.00','0.00','04:11:28','2025-10-04','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('332','251005-190501','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','membership','0617999507','dine-in','membership','0','128.80','128.80','0.00','19:05:01','2025-10-05','0',NULL,'Nathaniel Custodio','Nathaniel Custodio',NULL,'Nathaniel Custodio'),
('333','251005-190550','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','membership','0617999507','dine-in','membership','0','252.00','252.00','0.00','19:05:50','2025-10-05','0',NULL,'Nathaniel Custodio','Nathaniel Custodio',NULL,'Nathaniel Custodio'),
('334','251005-191800','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":65,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','membership','0398859347','dine-in','membership','0','201.60','201.60','0.00','19:18:00','2025-10-05','0',NULL,'Lady Joy Porras','Nathaniel Custodio',NULL,'Lady Joy Porras'),
('335','251005-234928','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"20\",\"size_id\":\"1\",\"product_name\":\"Student Pastil Meal (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','459.20','470.00','10.80','23:49:29','2025-10-05','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('336','251005-235017','[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"19\",\"size_id\":\"1\",\"product_name\":\"Carbonara (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"51\",\"size_id\":\"1\",\"product_name\":\"Spaghetti w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"52\",\"size_id\":\"1\",\"product_name\":\"Spanish Sardines Aglio Olio w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":95,\"total\":95,\"discounted\":false,\"discount_amount\":0,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','599.20','600.00','0.80','23:50:18','2025-10-05','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('337','251005-033529','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":23,\"vat_exempt\":true,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in','pwd','23','467.20','470.00','2.80','03:35:29','2025-10-06','0',NULL,'12312','Nathaniel Custodio',NULL,NULL),
('338','251008-213830','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"16\",\"size_id\":\"1\",\"product_name\":\"Ginger Tea (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','604.80','605.00','0.20','21:38:30','2025-10-08','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('339','251008-214147','[{\"product_id\":\"9\",\"size_id\":\"3\",\"product_name\":\"Coffee Jelly (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":120,\"total\":120,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"8\",\"size_id\":\"3\",\"product_name\":\"Macchiato (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":120,\"total\":120,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"28\",\"size_id\":\"4\",\"product_name\":\"Mochaccino (20%)\",\"size\":\"Large\",\"quantity\":1,\"price\":130,\"total\":130,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"21\",\"size_id\":\"3\",\"product_name\":\"Lemonade (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"19\",\"size_id\":\"1\",\"product_name\":\"Carbonara (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"51\",\"size_id\":\"1\",\"product_name\":\"Spaghetti w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"52\",\"size_id\":\"1\",\"product_name\":\"Spanish Sardines Aglio Olio w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":2,\"price\":95,\"total\":190,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"20\",\"size_id\":\"1\",\"product_name\":\"Student Pastil Meal (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"50\",\"size_id\":\"1\",\"product_name\":\"Ham Sandwich (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','1344.00','1350.00','6.00','21:41:47','2025-10-08','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('340','251010-235549','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"9\",\"size_id\":\"3\",\"product_name\":\"Coffee Jelly (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":120,\"total\":120,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":2,\"price\":195,\"total\":390,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','817.60','820.00','2.40','23:55:49','2025-10-10','0',NULL,'Walk-in Customer','Testing Testing',NULL,NULL),
('341','251010-022729','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','128.80','130.00','1.20','02:27:29','2025-10-11','0',NULL,'Walk-in Customer','Testing Testing',NULL,NULL),
('342','251010-031654','[{\"product_id\":\"9\",\"size_id\":\"3\",\"product_name\":\"Coffee Jelly (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":120,\"total\":120,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','134.40','135.00','0.60','03:16:54','2025-10-11','0',NULL,'Walk-in Customer','Testing Testing',NULL,NULL),
('343','251010-032029','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','128.80','130.00','1.20','03:20:29','2025-10-11','0',NULL,'Walk-in Customer','Testing Testing',NULL,NULL),
('344','251010-035248','[{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','56.00','56.00','0.00','03:52:49','2025-10-11','0',NULL,'Walk-in Customer','Testing Testing',NULL,NULL),
('345','251010-040335','[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','218.40','220.00','1.60','04:03:36','2025-10-11','0',NULL,'Walk-in Customer','Testing Testing',NULL,NULL),
('346','251010-040525','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','128.80','130.00','1.20','04:05:25','2025-10-11','0',NULL,'Walk-in Customer','Testing Testing',NULL,NULL),
('347','251010-041716','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','123.20','124.00','0.80','04:17:16','2025-10-11','0',NULL,'Walk-in Customer','Testing Testing',NULL,NULL),
('348','251010-042043','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','128.80','130.00','1.20','04:20:43','2025-10-11','0',NULL,'Walk-in Customer','Testing Testing',NULL,NULL),
('349','251010-042253','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','128.80','130.00','1.20','04:22:53','2025-10-11','0',NULL,'Walk-in Customer','Testing Testing',NULL,NULL),
('350','251010-042345','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','128.80','130.00','1.20','04:23:45','2025-10-11','0',NULL,'Walk-in Customer','Testing Testing',NULL,NULL),
('351','251010-043206','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','123.20','124.00','0.80','04:32:06','2025-10-11','0',NULL,'Walk-in Customer','Testing Testing',NULL,NULL),
('352','251010-043435','[{\"product_id\":\"10\",\"size_id\":\"3\",\"product_name\":\"Latte (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','128.80','130.00','1.20','04:34:35','2025-10-11','0',NULL,'Walk-in Customer','Testing Testing',NULL,NULL),
('353','251010-043530','[{\"product_id\":\"21\",\"size_id\":\"3\",\"product_name\":\"Lemonade (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','84.00','90.00','6.00','04:35:30','2025-10-11','0',NULL,'Walk-in Customer','Testing Testing',NULL,NULL),
('354','251010-043610','[{\"product_id\":\"21\",\"size_id\":\"3\",\"product_name\":\"Lemonade (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','84.00','90.00','6.00','04:36:10','2025-10-11','0',NULL,'Walk-in Customer','Testing Testing',NULL,NULL),
('355','251010-043656','[{\"product_id\":\"21\",\"size_id\":\"3\",\"product_name\":\"Lemonade (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','84.00','85.00','1.00','04:36:57','2025-10-11','0',NULL,'Walk-in Customer','Testing Testing',NULL,NULL),
('356','251010-044323','[{\"product_id\":\"21\",\"size_id\":\"3\",\"product_name\":\"Lemonade (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','84.00','84.00','0.00','04:43:23','2025-10-11','0',NULL,'Walk-in Customer','Testing Testing',NULL,NULL),
('357','251010-044422','[{\"product_id\":\"21\",\"size_id\":\"3\",\"product_name\":\"Lemonade (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','84.00','84.00','0.00','04:44:22','2025-10-11','0',NULL,'Walk-in Customer','Testing Testing',NULL,NULL),
('358','251010-044546','[{\"product_id\":\"14\",\"size_id\":\"3\",\"product_name\":\"Strawberry (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":135,\"total\":135,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','151.20','152.00','0.80','04:45:46','2025-10-11','0',NULL,'Walk-in Customer','Testing Testing',NULL,NULL),
('359','251010-045053','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','123.20','130.00','6.80','04:50:53','2025-10-11','0',NULL,'Walk-in Customer','Testing Testing',NULL,NULL),
('360','251010-045201','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','123.20','130.00','6.80','04:52:01','2025-10-11','0',NULL,'Walk-in Customer','Testing Testing',NULL,NULL),
('361','251010-050316','[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','84.00','85.00','1.00','05:03:16','2025-10-11','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('362','251010-050925','[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','84.00','84.00','0.00','05:09:25','2025-10-11','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('363','251010-052704','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','123.20','124.00','0.80','05:27:04','2025-10-11','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('364','251010-053043','[{\"product_id\":\"21\",\"size_id\":\"3\",\"product_name\":\"Lemonade (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','84.00','90.00','6.00','05:30:43','2025-10-11','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('365','251010-053119','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','123.20','130.00','6.80','05:31:19','2025-10-11','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('366','251010-053846','[{\"product_id\":\"10\",\"size_id\":\"3\",\"product_name\":\"Latte (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"11\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"51\",\"size_id\":\"1\",\"product_name\":\"Spaghetti w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','352.80','360.00','7.20','05:38:46','2025-10-11','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('367','251010-054710','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','gcash','2312321','dine-in',NULL,'0','123.20','124.00','0.00','05:47:10','2025-10-11','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('368','251010-055628','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"51\",\"size_id\":\"1\",\"product_name\":\"Spaghetti w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','218.40','220.00','1.60','05:56:28','2025-10-11','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('369','251010-060335','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":65,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"52\",\"size_id\":\"1\",\"product_name\":\"Spanish Sardines Aglio Olio w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":95,\"total\":95,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','302.40','310.00','7.60','06:03:35','2025-10-11','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('370','251010-060522','[{\"product_id\":\"52\",\"size_id\":\"1\",\"product_name\":\"Spanish Sardines Aglio Olio w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":95,\"total\":95,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"51\",\"size_id\":\"1\",\"product_name\":\"Spaghetti w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"53\",\"size_id\":\"1\",\"product_name\":\"Sea Food Aglio Olio (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":145,\"total\":145,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','364.00','400.00','36.00','06:05:22','2025-10-11','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('371','251010-060625','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"51\",\"size_id\":\"1\",\"product_name\":\"Spaghetti w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"52\",\"size_id\":\"1\",\"product_name\":\"Spanish Sardines Aglio Olio w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":95,\"total\":95,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','324.80','350.00','25.20','06:06:25','2025-10-11','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('372','251010-060906','[{\"product_id\":\"52\",\"size_id\":\"1\",\"product_name\":\"Spanish Sardines Aglio Olio w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":95,\"total\":95,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','106.40','110.00','3.60','06:09:06','2025-10-11','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('373','251010-061020','[{\"product_id\":\"21\",\"size_id\":\"3\",\"product_name\":\"Lemonade (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"52\",\"size_id\":\"1\",\"product_name\":\"Spanish Sardines Aglio Olio w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":95,\"total\":95,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','190.40','200.00','9.60','06:10:20','2025-10-11','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('374','251010-061327','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"52\",\"size_id\":\"1\",\"product_name\":\"Spanish Sardines Aglio Olio w Garlic Toast (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":95,\"total\":95,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','235.20','330.00','94.80','06:13:27','2025-10-11','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('375','251011-105343','[{\"product_id\":\"new\",\"size_id\":\"member\",\"product_name\":\"New Membership Registration\",\"size\":\"N/A\",\"quantity\":1,\"price\":500,\"total\":500,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','560.00','560.00','0.00','10:53:43','2025-10-11','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('376','251011-105358','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":null,\"price\":110,\"total\":0,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','0.00','23.00','23.00','10:56:14','2025-10-11','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('377','251014-144009','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":65,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"20\",\"size_id\":\"1\",\"product_name\":\"Student Pastil Meal (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','459.20','460.00','0.80','14:40:09','2025-10-14','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('378','251014-144059','[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"20\",\"size_id\":\"1\",\"product_name\":\"Student Pastil Meal (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"19\",\"size_id\":\"1\",\"product_name\":\"Carbonara (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":85,\"total\":85,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','520.80','521.00','0.20','14:40:59','2025-10-14','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('379','251014-111055','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','252.00','260.00','8.00','11:10:57','2025-10-14','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('380','251015-124922','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','123.20','130.00','6.80','12:49:22','2025-10-15','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('381','251015-125341','[{\"product_id\":\"13\",\"size_id\":\"3\",\"product_name\":\"Macchiato (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":135,\"total\":135,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','151.20','155.00','3.80','12:53:41','2025-10-15','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('382','251015-131049','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','123.20','130.00','6.80','13:10:49','2025-10-15','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('383','251015-025048','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','123.20','130.00','6.80','02:50:48','2025-10-16','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('384','251015-025113','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','128.80','130.00','1.20','02:51:13','2025-10-16','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('385','251015-025134','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','123.20','130.00','6.80','02:51:34','2025-10-16','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('386','251015-025237','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','123.20','130.00','6.80','02:52:37','2025-10-16','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('387','251015-025303','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','123.20','130.00','6.80','02:53:03','2025-10-16','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('388','251015-030150','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','123.20','130.00','6.80','03:01:50','2025-10-16','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('389','251015-030231','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','123.20','130.00','6.80','03:02:31','2025-10-16','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('390','251015-032319','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','123.20','130.00','6.80','03:23:19','2025-10-16','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('391','251015-040212','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','123.20','130.00','6.80','04:02:12','2025-10-16','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('393','251015-041442','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','123.20','130.00','6.80','04:14:42','2025-10-16','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('394','251015-041830','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','123.20','130.00','6.80','04:18:30','2025-10-16','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('396','251015-043512','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','123.20','140.00','16.80','04:35:12','2025-10-16','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('397','251015-044719','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','123.20','130.00','6.80','04:47:19','2025-10-16','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('398','251015-052834','[{\"product_id\":\"13\",\"size_id\":\"3\",\"product_name\":\"Macchiato (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":135,\"total\":135,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','151.20','152.00','0.80','05:28:34','2025-10-16','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('399','251016-173441','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":null,\"price\":115,\"total\":0,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','0.00','115.00','115.00','17:35:23','2025-10-16','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('400','251016-173628','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":true,\"discount_amount\":7.700000000000001,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','membership','0617999507','dine-in','membership','7.7','115.50','115.50','0.00','17:36:28','2025-10-16','0',NULL,'Nathaniel Custodio','Nathaniel Custodio',NULL,'Nathaniel Custodio'),
('401','251016-173736','[{\"product_id\":\"new\",\"size_id\":\"member\",\"product_name\":\"New Membership Registration\",\"size\":\"N/A\",\"quantity\":1,\"price\":500,\"total\":500,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','560.00','560.00','0.00','17:37:36','2025-10-16','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('402','251016-173805','[{\"product_id\":\"membership\",\"size_id\":\"renewal\",\"product_name\":\"Membership Renewal Fee\",\"size\":\"N/A\",\"quantity\":1,\"price\":300,\"total\":300,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','336.00','336.00','0.00','17:38:05','2025-10-16','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('403','251016-225848','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','gcash','63213213','dine-in',NULL,'0','252.00','253.00','0.00','22:58:48','2025-10-16','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('404','251016-230151','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','128.80','130.00','1.20','23:01:51','2025-10-16','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('406','251016-231323','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":3,\"price\":115,\"total\":345,\"discounted\":true,\"discount_amount\":8.05,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in','membership','24.15','485.45','500.00','14.55','23:13:23','2025-10-16','0',NULL,'Nathaniel Custodio','Nathaniel Custodio',NULL,'Nathaniel Custodio'),
('407','251016-231722','[{\"product_id\":\"membership\",\"size_id\":\"renewal\",\"product_name\":\"Membership Renewal Fee\",\"size\":\"N/A\",\"quantity\":1,\"price\":300,\"total\":300,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','336.00','336.00','0.00','23:17:22','2025-10-16','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('408','251016-234120','[{\"product_id\":\"7\",\"size_id\":\"3\",\"product_name\":\"Spanish Latte (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','128.80','130.00','1.20','23:41:20','2025-10-16','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('409','251016-234225','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','123.20','130.00','6.80','23:42:25','2025-10-16','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('410','251016-234309','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','128.80','130.00','1.20','23:43:09','2025-10-16','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('411','251016-000801','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":3,\"price\":110,\"total\":330,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','369.60','400.00','30.40','00:08:01','2025-10-17','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('416','251020-133547','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','123.20','130.00','6.80','13:41:37','2025-10-20','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('417','251023-234435','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','397.60','400.00','2.40','23:44:35','2025-10-23','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('418','251023-234527','[{\"product_id\":\"20\",\"size_id\":\"1\",\"product_name\":\"Student Pastil Meal (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"50\",\"size_id\":\"1\",\"product_name\":\"Ham Sandwich (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','252.00','300.00','48.00','23:45:27','2025-10-23','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('419','251023-234548','[{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"18\",\"size_id\":\"1\",\"product_name\":\"Garlic Toast Bread (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":50,\"total\":50,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":65,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','431.20','500.00','68.80','23:45:48','2025-10-23','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('420','251023-015753','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','335.00','400.00','65.00','01:57:53','2025-10-24','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('421','251023-020232','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"4\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Large\",\"quantity\":1,\"price\":120,\"total\":120,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','230.00','230.00','0.00','02:02:32','2025-10-24','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('422','251023-022833','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"12\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":125,\"total\":125,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"11\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','350.00','350.00','0.00','02:28:33','2025-10-24','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('423','251023-024046','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"12\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":125,\"total\":125,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"11\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"10\",\"size_id\":\"3\",\"product_name\":\"Latte (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','603.20','700.00','96.80','02:40:46','2025-10-24','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('424','251024-154259','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"12\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":125,\"total\":125,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','gcash','3213131243124','dine-in',NULL,'0','378.20','378.20','0.00','15:42:59','2025-10-24','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('425','251024-154526','[{\"product_id\":\"13\",\"size_id\":\"3\",\"product_name\":\"Macchiato (20%)\",\"size\":\"Medium\",\"quantity\":4,\"price\":135,\"total\":540,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','540.00','540.00','0.00','15:45:27','2025-10-24','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('426','251024-001029','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":8.05,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','membership','0398859347','dine-in','membership','8.05','106.95','106.95','0.00','00:10:29','2025-10-25','0',NULL,'Lady Joy Porras','Nathaniel Custodio',NULL,'Lady Joy Porras'),
('427','251024-002921','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":true,\"discount_amount\":8.05,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash, membership','0398859347','dine-in','membership','8.05','106.95','106.95','0.00','00:29:21','2025-10-25','0',NULL,'Lady Joy Porras','Nathaniel Custodio',NULL,'Lady Joy Porras'),
('428','251024-012908','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash, gcash','3236273122321','dine-in',NULL,'0','115.00','115.00','0.00','01:29:08','2025-10-25','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('429','251024-013013','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash, membership','0398859347','dine-in','membership','0','238.20','238.20','0.00','01:30:13','2025-10-25','0',NULL,'Lady Joy Porras','Nathaniel Custodio',NULL,'Lady Joy Porras'),
('430','251024-013906','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"49\",\"size_id\":\"1\",\"product_name\":\"Egg sandwich (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":65,\"total\":65,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"50\",\"size_id\":\"1\",\"product_name\":\"Ham Sandwich (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','gcash, membership','3231231232132, 0398859347','dine-in','membership','0','373.20','373.20','0.00','01:39:06','2025-10-25','0',NULL,'Lady Joy Porras','Nathaniel Custodio',NULL,'Lady Joy Porras'),
('431','251024-020235','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','110.00','110.00','0.00','02:02:35','2025-10-25','2','lasang panis yung gatas','Walk-in Customer','Nathaniel Custodio','Nathaniel Custodio',NULL),
('432','251024-021452','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','115.00','115.00','0.00','02:14:52','2025-10-25','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('433','251024-051214','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":true,\"discount_amount\":7.700000000000001,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in','membership','7.7','238.70','240.00','1.30','05:12:14','2025-10-25','0',NULL,'Lady Joy Porras','Nathaniel Custodio',NULL,'Lady Joy Porras'),
('436','251025-104549','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','238.20','300.00','61.80','10:53:35','2025-10-25','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('437','251025-105226','[{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','238.20','300.00','61.80','10:53:23','2025-10-25','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('439','251025-112718','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"6\",\"size_id\":\"3\",\"product_name\":\"Caramel (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','252.00','300.00','48.00','11:30:54','2025-10-25','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('442','251025-121407','[{\"product_id\":\"10\",\"size_id\":\"3\",\"product_name\":\"Latte (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":115,\"total\":115,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash, gcash','3213123213213','dine-in',NULL,'0','115.00','70.00','0.00','12:14:07','2025-10-25','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('443','251025-121505','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash, gcash','3123213213213','dine-in',NULL,'0','110.00','70.00','0.00','12:15:05','2025-10-25','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('444','251025-122301','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash, gcash','3215343432324','dine-in',NULL,'0','123.20','124.00','0.80','12:23:01','2025-10-25','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('445','251026-202911','[{\"product_id\":\"15\",\"size_id\":\"1\",\"product_name\":\"Americano (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":75,\"total\":75,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"17\",\"size_id\":\"1\",\"product_name\":\"Blueberry Cheesecake (20%)\",\"size\":\"N/A\",\"quantity\":1,\"price\":195,\"total\":195,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','270.00','300.00','30.00','20:29:11','2025-10-26','0',NULL,'Walk-in Customer','Jodhea Falcontinin',NULL,NULL),
('446','251026-203001','[{\"product_id\":\"membership\",\"size_id\":\"load\",\"product_name\":\"Membership Load\",\"size\":\"N/A\",\"quantity\":1,\"price\":200,\"total\":200,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','200.00','200.00','0.00','20:30:01','2025-10-26','0',NULL,'Lady Joy Porras','Jodhea Falcontinin',NULL,'Lady Joy Porras'),
('447','251026-203552','[{\"product_id\":\"membership\",\"size_id\":\"load\",\"product_name\":\"Membership Load\",\"size\":\"N/A\",\"quantity\":1,\"price\":100,\"total\":100,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','100.00','100.00','0.00','20:35:52','2025-10-26','0',NULL,'Lady Joy Porras','Nathaniel Custodio',NULL,'Lady Joy Porras'),
('448','251026-205834','[{\"product_id\":\"membership\",\"size_id\":\"load\",\"product_name\":\"Membership Load\",\"size\":\"N/A\",\"quantity\":1,\"price\":100,\"total\":100,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','100.00','100.00','0.00','20:58:34','2025-10-26','0',NULL,'Nathaniel Custodio','Nathaniel Custodio',NULL,'Nathaniel Custodio'),
('449','251026-213549','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":true,\"discount_amount\":7.700000000000001,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash, membership','0617999507','dine-in','membership','7.7','238.70','238.70','0.00','21:35:49','2025-10-26','0',NULL,'Nathaniel Custodio','Nathaniel Custodio',NULL,'Nathaniel Custodio'),
('450','251026-213706','[{\"product_id\":\"new\",\"size_id\":\"member\",\"product_name\":\"New Membership Registration\",\"size\":\"N/A\",\"quantity\":1,\"price\":500,\"total\":500,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','560.00','560.00','0.00','21:37:06','2025-10-26','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('451','251026-213852','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','123.20','130.00','6.80','21:38:52','2025-10-26','0',NULL,'Walk-in Customer','Nathaniel Custodio',NULL,NULL),
('452','251026-213853','[{\"product_id\":\"4\",\"size_id\":\"3\",\"product_name\":\"Vanilla (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null},{\"product_id\":\"8\",\"size_id\":\"3\",\"product_name\":\"Macchiato (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":120,\"total\":120,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash, gcash','2362136521342','dine-in',NULL,'0','230.00','230.00','0.00','21:40:45','2025-10-26','2','lasang daga','Walk-in Customer','Nathaniel Custodio','Nathaniel Custodio',NULL),
('453','251026-215957','[{\"product_id\":\"5\",\"size_id\":\"3\",\"product_name\":\"Cappuccino (20%)\",\"size\":\"Medium\",\"quantity\":1,\"price\":110,\"total\":110,\"discounted\":false,\"discount_amount\":0,\"vat_exempt\":false,\"is_membership_load\":false,\"member_id\":null}]','cash',NULL,'dine-in',NULL,'0','123.20','130.00','6.80','21:59:57','2025-10-26','0',NULL,'Walk-in Customer','Jodhea Falcontinin',NULL,NULL);

--
-- Table structure for table `vwvoidhistory`
--
DROP TABLE IF EXISTS `vwvoidhistory`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vwvoidhistory` AS select `v`.`log_id` AS `log_id`,`v`.`transaction_id` AS `transaction_id`,concat(`a`.`fname`,' ',`a`.`lname`) AS `employee_id`,concat(`e`.`fname`,' ',`e`.`lname`) AS `apporover`,`v`.`reason` AS `reason`,`v`.`void_date` AS `void_date` from ((`void_logs` `v` join `employee` `a` on(`v`.`employee_id` = `a`.`employee_id`)) join `employee` `e` on(`v`.`approver` = `e`.`employee_id`));

--
-- Dumping data for table `vwvoidhistory`
--
INSERT INTO `vwvoidhistory` VALUES
('1','250511-135751','Natalie Damo','Nathaniel Custodio','panis at may ipis pang lumulutang dwadasbd wasd wadsad wasd wasdwa sdsa','2025-05-11 14:15:20'),
('2','250504-125552','Nathaniel Custodio','Nathaniel Custodio','lasang panis','2025-09-30 23:19:46'),
('3','250507-203356','Nathaniel Custodio','Nathaniel Custodio','dawdwa','2025-10-11 10:58:04'),
('4','251024-020235','Nathaniel Custodio','Nathaniel Custodio','lasang panis yung gatas','2025-10-25 02:03:15'),
('5','251026-213853','Jodhea Falcontinin','Nathaniel Custodio','lasang daga','2025-10-26 21:42:03');

SET FOREIGN_KEY_CHECKS=1;
