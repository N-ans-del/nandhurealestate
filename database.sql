-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2025 at 10:41 AM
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
-- Database: `realestate_students`
--

-- --------------------------------------------------------

--
-- Table structure for table `about`
--

CREATE TABLE `about` (
  `id` int(10) NOT NULL,
  `title` varchar(100) NOT NULL,
  `content` longtext NOT NULL,
  `image` varchar(300) NOT NULL,
  `promoter_id` int(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about`
--

INSERT INTO `about` (`id`, `title`, `content`, `image`, `promoter_id`) VALUES
(10, 'About Us', '<div id=\"pgc-w5d0dcc3394ac1-0-0\" class=\"panel-grid-cell\">\r\n<div id=\"panel-w5d0dcc3394ac1-0-0-0\" class=\"so-panel widget widget_sow-editor panel-first-child panel-last-child\" data-index=\"0\">\r\n<div class=\"so-widget-sow-editor so-widget-sow-editor-base\">\r\n<div class=\"siteorigin-widget-tinymce textwidget\">\r\n<p class=\"text_all_p_tag_css\">This is a demo about us page for this project. This is a demo about us page for this project. This is a demo about us page for this project. This is a demo about us page for this project.</p>\r\n<p class=\"text_all_p_tag_css\">This is a demo about us page for this project.This is a demo about us page for this project.This is a demo about us page for this project.This is a demo about us page for this project.This is a demo about us page for this project. (codeastro.com). This is a demo about us page for this project. This is a demo about us page for this project. This is a demo about us page for this project. This is a demo about us page for this project. This is a demo about us page for this project. This is a demo about us page for this project.</p>\r\n<div id=\"pgc-w5d0dcc3394ac1-0-0\" class=\"panel-grid-cell\">\r\n<div id=\"panel-w5d0dcc3394ac1-0-0-0\" class=\"so-panel widget widget_sow-editor panel-first-child panel-last-child\" data-index=\"0\">\r\n<div class=\"so-widget-sow-editor so-widget-sow-editor-base\">\r\n<div class=\"siteorigin-widget-tinymce textwidget\">\r\n<p class=\"text_all_p_tag_css\">This is a demo about us page for this project. This is a demo about us page for this project. This is a demo about us page for this project.</p>\r\n<p class=\"text_all_p_tag_css\">This is a demo about us page for this project.This is a demo about us page for this project.This is a demo about us page for this project.This is a demo about us page for this project. (codeastro.com) This is a demo about us page for this project.This is a demo about us page for this project.This is a demo about us page for this project.This is a demo about us page for this project.This is a demo about us page for this project.This is a demo about us page for this project.</p>\r\n</div>\r\n</div>\r\n</div>\r\n</div>\r\n</div>\r\n</div>\r\n</div>\r\n</div>', 'condos-pool.png', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `aid` int(10) NOT NULL,
  `auser` varchar(50) NOT NULL,
  `aemail` varchar(50) NOT NULL,
  `apass` varchar(50) NOT NULL,
  `adob` date NOT NULL,
  `aphone` varchar(15) NOT NULL,
  `is_paid` tinyint(1) DEFAULT 0,
  `promoter_id` int(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`aid`, `auser`, `aemail`, `apass`, `adob`, `aphone`, `is_paid`, `promoter_id`) VALUES
(9, 'admin', 'admin@gmail.com', '6812f136d636e737248d365016f8cfd5139e387c', '1994-12-06', '1470002569', 0, NULL),
(10, 'v2xinnovations', 'v2xinnovations@gmail.com', '652cbd4d6527217f04db3d4f1517d73d2c0ffe18', '2000-10-10', '8668183215', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `city`
--

CREATE TABLE `city` (
  `cid` int(50) NOT NULL,
  `cname` varchar(100) NOT NULL,
  `cimage` varchar(255) NOT NULL,
  `sid` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `city`
--

INSERT INTO `city` (`cid`, `cname`, `cimage`, `sid`) VALUES
(20, 'ARIYALUR', '', 16);

-- --------------------------------------------------------

--
-- Table structure for table `localities`
--

CREATE TABLE `localities` (
  `locality_id` int(11) NOT NULL,
  `locality_name` varchar(255) NOT NULL,
  `cid` int(11) NOT NULL,
  `sid` int(11) NOT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `localities`
--

INSERT INTO `localities` (`locality_id`, `locality_name`, `cid`, `sid`, `postal_code`, `is_active`, `created_at`, `updated_at`) VALUES
(13, 'Namangunam B.O', 20, 16, '621716', 1, '2025-11-01 04:30:53', '2025-11-01 04:30:53'),
(14, 'Adhanakurichi BO', 20, 16, '621719', 1, '2025-11-01 04:30:53', '2025-11-01 04:30:53'),
(15, 'Adhikudikadu BO', 20, 16, '621714', 1, '2025-11-01 04:30:53', '2025-11-01 04:30:53'),
(16, 'Alagapuram BO', 20, 16, '608901', 1, '2025-11-01 04:30:53', '2025-11-01 04:30:53'),
(17, 'Alagiamanavalam BO', 20, 16, '621715', 1, '2025-11-01 04:30:53', '2025-11-01 04:30:53'),
(18, 'Alathipallam BO', 20, 16, '612903', 1, '2025-11-01 04:30:53', '2025-11-01 04:30:53'),
(19, 'Alathiyur BO', 20, 16, '621719', 1, '2025-11-01 04:30:53', '2025-11-01 04:30:53');

-- --------------------------------------------------------

--
-- Table structure for table `promoters`
--

CREATE TABLE `promoters` (
  `pid` int(50) NOT NULL,
  `pname` varchar(100) NOT NULL,
  `pemail` varchar(100) NOT NULL,
  `pphone` varchar(20) NOT NULL,
  `ppass` varchar(50) NOT NULL,
  `paddress` varchar(255) NOT NULL,
  `pstatus` int(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `property`
--

CREATE TABLE `property` (
  `pid` int(50) NOT NULL,
  `property_name` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT '',
  `pcontent` text DEFAULT NULL,
  `type` varchar(100) DEFAULT 'Residential',
  `property_type` varchar(100) DEFAULT NULL,
  `bhk` varchar(50) DEFAULT '',
  `stype` varchar(100) DEFAULT '',
  `bedroom` int(11) DEFAULT 0,
  `bathroom` int(11) DEFAULT 0,
  `balcony` int(11) DEFAULT 0,
  `kitchen` int(11) DEFAULT 0,
  `hall` int(11) DEFAULT 0,
  `floor` int(11) DEFAULT 0,
  `size` decimal(10,2) DEFAULT 0.00,
  `price` decimal(15,2) DEFAULT 0.00,
  `location` varchar(500) DEFAULT '',
  `locality_id` int(11) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `city` varchar(100) DEFAULT '',
  `city_id` int(11) DEFAULT NULL,
  `state` varchar(100) DEFAULT '',
  `state_id` int(11) DEFAULT NULL,
  `nearby_places` text DEFAULT NULL,
  `feature` text DEFAULT NULL,
  `pimage` varchar(255) DEFAULT '',
  `pimage1` varchar(255) DEFAULT '',
  `pimage2` varchar(255) DEFAULT '',
  `pimage3` varchar(255) DEFAULT '',
  `pimage4` varchar(255) DEFAULT '',
  `uid` int(11) DEFAULT 0,
  `status` enum('active','inactive','sold','rented') DEFAULT 'active',
  `mapimage` varchar(255) DEFAULT '',
  `topmapimage` varchar(255) DEFAULT '',
  `groundmapimage` varchar(255) DEFAULT '',
  `totalfloor` int(11) DEFAULT 0,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `isFeatured` enum('Yes','No') DEFAULT 'No',
  `plot_area` decimal(10,2) DEFAULT 0.00,
  `agri_area` decimal(10,2) DEFAULT 0.00,
  `land_area` decimal(10,2) DEFAULT 0.00,
  `build_area` decimal(10,2) DEFAULT 0.00,
  `num_owner` int(11) DEFAULT 1,
  `dtcp_approval` enum('Yes','No') DEFAULT 'No',
  `rera_approval` enum('Yes','No') DEFAULT 'No',
  `panchayat_approved` enum('Yes','No') DEFAULT 'No',
  `eb_available` enum('Yes','No') DEFAULT 'No',
  `water_connection` enum('Yes','No') DEFAULT 'No',
  `facing` varchar(50) DEFAULT NULL,
  `ownership_type` enum('Freehold','Leasehold','Power of Attorney','Co-operative society') DEFAULT NULL,
  `age_of_property` varchar(50) DEFAULT NULL,
  `carpet_area` decimal(10,2) DEFAULT NULL,
  `built_area` decimal(10,2) DEFAULT NULL,
  `plot_dimensions` varchar(100) DEFAULT NULL,
  `land_type` enum('Residential','Commercial','Agricultural','Industrial') DEFAULT NULL,
  `boundary_wall` enum('Yes','No') DEFAULT NULL,
  `road_width` decimal(6,2) DEFAULT NULL,
  `gated_community` enum('Yes','No') DEFAULT NULL,
  `possession_status` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `amenities` text DEFAULT NULL,
  `nearby_facilities` text DEFAULT NULL,
  `auto_details` enum('Yes','No') DEFAULT 'No',
  `property_dimensions` varchar(255) DEFAULT NULL,
  `property_dimensions_file` varchar(255) DEFAULT NULL,
  `num_info_documents` int(11) DEFAULT NULL,
  `construction_allowed_name` varchar(255) DEFAULT NULL,
  `num_construction_items` int(11) DEFAULT NULL,
  `sign_code_count` int(11) DEFAULT NULL,
  `property_statements` text DEFAULT NULL,
  `presented_by` varchar(100) DEFAULT NULL,
  `ownership_percentage_current1` decimal(5,2) DEFAULT NULL,
  `ownership_percentage_current2` decimal(5,2) DEFAULT NULL,
  `ownership_percentage_custom` decimal(5,2) DEFAULT NULL,
  `power_of_attorney` enum('Yes','No') DEFAULT NULL,
  `approved_authority` varchar(255) DEFAULT NULL,
  `account_title` varchar(255) DEFAULT NULL,
  `property_division` varchar(255) DEFAULT NULL,
  `previewer_notes` text DEFAULT NULL,
  `unique_features` text DEFAULT NULL,
  `disclosure_agreement` enum('Yes','No') DEFAULT NULL,
  `charge_outside` enum('Yes','No') DEFAULT NULL,
  `logo_status` enum('Written','Not Written') DEFAULT NULL,
  `total_floors_allowed` int(11) DEFAULT NULL,
  `carpet_area_sqft` decimal(10,2) DEFAULT NULL,
  `super_built_up_area` decimal(10,2) DEFAULT NULL,
  `total_floors_in_building` int(11) DEFAULT NULL,
  `property_on_floor` int(11) DEFAULT NULL,
  `availability_status` enum('Ready to move','Under construction','New Launch') DEFAULT NULL,
  `expected_price` decimal(15,2) DEFAULT NULL,
  `price_per_sqft` decimal(10,2) DEFAULT NULL,
  `maintenance_charges` decimal(10,2) DEFAULT NULL,
  `all_inclusive_price` enum('Yes','No') DEFAULT NULL,
  `price_negotiable` enum('Yes','No') DEFAULT NULL,
  `price_details` text DEFAULT NULL,
  `property_description` text DEFAULT NULL,
  `room_specifications` text DEFAULT NULL,
  `maintained_facilities` text DEFAULT NULL,
  `abstract_chapters_required` int(11) DEFAULT NULL,
  `bhk_type` varchar(50) DEFAULT NULL,
  `project_name` varchar(255) DEFAULT NULL,
  `society_name` varchar(255) DEFAULT NULL,
  `age_of_construction` varchar(50) DEFAULT NULL,
  `shop_facade_size` decimal(8,2) DEFAULT NULL,
  `slope_front_details` varchar(255) DEFAULT NULL,
  `entrance_width` decimal(6,2) DEFAULT NULL,
  `ceiling_height` decimal(6,2) DEFAULT NULL,
  `private_washrooms` int(11) DEFAULT NULL,
  `public_washrooms` int(11) DEFAULT NULL,
  `washroom_availability` enum('Available','Not Available') DEFAULT NULL,
  `commercial_total_floors` int(11) DEFAULT NULL,
  `commercial_property_on_floor` int(11) DEFAULT NULL,
  `located_near` varchar(255) DEFAULT NULL,
  `entrance_type` enum('Blender','Stairs','Both','Other') DEFAULT NULL,
  `parking_type` enum('Private Parking','Public Parking','Multilevel Parking','Not Available') DEFAULT NULL,
  `commercial_availability_status` enum('Ready to move','Under construction','New Launch') DEFAULT NULL,
  `suitable_business_types` varchar(500) DEFAULT NULL,
  `business_type_category` enum('Retail','Office','Restaurant','Warehouse','Showroom','Industrial','Other') DEFAULT NULL,
  `commercial_type` enum('Shop','Office Space','Showroom','Warehouse','Industrial Building','Commercial Complex') DEFAULT NULL,
  `possession_status_commercial` enum('Ready','Under Construction') DEFAULT NULL,
  `bare_shell` enum('Yes','No') DEFAULT NULL,
  `service_lift` enum('Yes','No') DEFAULT NULL,
  `loading_unloading` enum('Yes','No') DEFAULT NULL,
  `fire_safety` enum('Yes','No') DEFAULT NULL,
  `commercial_maintenance` decimal(10,2) DEFAULT NULL,
  `license_transfer` enum('Yes','No') DEFAULT NULL,
  `commercial_carpet_area` decimal(10,2) DEFAULT NULL,
  `commercial_plot_area` decimal(10,2) DEFAULT NULL,
  `commercial_built_up_area` decimal(10,2) DEFAULT NULL,
  `no_of_rooms` int(11) DEFAULT NULL,
  `no_of_refreshers` int(11) DEFAULT NULL,
  `no_of_other_rooms` int(11) DEFAULT NULL,
  `reference_count` enum('1','2','3','More than 3') DEFAULT NULL,
  `area_usage_type` varchar(100) DEFAULT NULL,
  `plot_area_sqft` decimal(10,2) DEFAULT NULL,
  `total_rural_floors` int(11) DEFAULT NULL,
  `villa_total_floors` int(11) DEFAULT NULL,
  `house_floor_details` text DEFAULT NULL,
  `residency_type` enum('Independent House','Villa','Bungalow','Row House') DEFAULT NULL,
  `construction_status` enum('Ready to move','Under construction','New Construction') DEFAULT NULL,
  `expected_price_villa` decimal(15,2) DEFAULT NULL,
  `price_per_sqft_villa` decimal(10,2) DEFAULT NULL,
  `garden_lawn` enum('Yes','No') DEFAULT NULL,
  `terrace` enum('Yes','No') DEFAULT NULL,
  `porch` enum('Yes','No') DEFAULT NULL,
  `compound_area` decimal(8,2) DEFAULT NULL,
  `no_of_kitchens` int(11) DEFAULT NULL,
  `pooja_room` enum('Yes','No') DEFAULT NULL,
  `study_room` enum('Yes','No') DEFAULT NULL,
  `servant_room` enum('Yes','No') DEFAULT NULL,
  `garage` enum('Yes','No') DEFAULT NULL,
  `car_parking` int(11) DEFAULT NULL,
  `farm_land_area` decimal(10,2) DEFAULT NULL,
  `farm_built_up_area` decimal(10,2) DEFAULT NULL,
  `water_source` enum('Well','Borewell','Canal','Municipal','Both') DEFAULT NULL,
  `electricity_connection` enum('Yes','No') DEFAULT NULL,
  `compound_wall` enum('Yes','No') DEFAULT NULL,
  `furnished_house` enum('Yes','No') DEFAULT NULL,
  `trees_crops_type` varchar(255) DEFAULT NULL,
  `distance_from_city` decimal(8,2) DEFAULT NULL,
  `distance_from_main_road` decimal(8,2) DEFAULT NULL,
  `farm_house_rooms` int(11) DEFAULT NULL,
  `irrigation_facilities` enum('Yes','No') DEFAULT NULL,
  `farm_equipment_included` enum('Yes','No') DEFAULT NULL,
  `farm_type` enum('Farmhouse','Agricultural Land','Orchard','Plantation') DEFAULT NULL,
  `builder_floor_number` int(11) DEFAULT NULL,
  `total_floors_building` int(11) DEFAULT NULL,
  `independent_floor` enum('Yes','No') DEFAULT NULL,
  `separate_entrance` enum('Yes','No') DEFAULT NULL,
  `builder_floor_age` varchar(50) DEFAULT NULL,
  `floor_configuration` varchar(100) DEFAULT NULL,
  `furnishing` enum('Furnished','Semi-Furnished','Unfurnished','Bare Shell') DEFAULT NULL,
  `flooring_type` varchar(100) DEFAULT NULL,
  `power_backup` enum('Yes','No') DEFAULT NULL,
  `water_supply` varchar(100) DEFAULT NULL,
  `security` enum('Yes','No') DEFAULT NULL,
  `cctv` enum('Yes','No') DEFAULT NULL,
  `lift` enum('Yes','No') DEFAULT NULL,
  `gym` enum('Yes','No') DEFAULT NULL,
  `swimming_pool` enum('Yes','No') DEFAULT NULL,
  `garden` enum('Yes','No') DEFAULT NULL,
  `clubhouse` enum('Yes','No') DEFAULT NULL,
  `play_area` enum('Yes','No') DEFAULT NULL,
  `videos` text DEFAULT NULL,
  `virtual_tour` text DEFAULT NULL,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `room_advance` decimal(10,2) DEFAULT 0.00,
  `persons_per_room` int(11) DEFAULT 0,
  `accommodation` varchar(50) DEFAULT NULL,
  `is_promoted` tinyint(1) DEFAULT 0,
  `promotion_start_date` datetime DEFAULT NULL,
  `promotion_end_date` datetime DEFAULT NULL,
  `promoted_by` varchar(50) DEFAULT 'sponsor',
  `view_count` int(11) DEFAULT 0,
  `promoter_id` int(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `property_views`
--

CREATE TABLE `property_views` (
  `id` int(11) NOT NULL,
  `property_id` int(11) NOT NULL,
  `view_count` int(11) DEFAULT 1,
  `last_viewed` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `promoter_id` int(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `state`
--

CREATE TABLE `state` (
  `sid` int(50) NOT NULL,
  `sname` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `state`
--

INSERT INTO `state` (`sid`, `sname`) VALUES
(16, 'Tamil Nadu');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `uid` int(50) NOT NULL,
  `uname` varchar(100) NOT NULL,
  `uemail` varchar(100) NOT NULL,
  `uphone` varchar(20) NOT NULL,
  `upass` varchar(50) NOT NULL,
  `utype` varchar(50) NOT NULL,
  `uimage` varchar(300) NOT NULL,
  `ustatus` int(1) NOT NULL DEFAULT 1 COMMENT '0=Pending, 1=Active, 2=Inactive, 3=Rejected',
  `promoter_id` int(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_engagement`
--

CREATE TABLE `user_engagement` (
  `id` int(11) NOT NULL,
  `property_id` int(11) DEFAULT NULL,
  `uid` int(11) DEFAULT NULL,
  `assignment_method` enum('manual','auto') DEFAULT 'manual',
  `city_id` int(11) NOT NULL,
  `lead_source` enum('website','manual','phone','referral') DEFAULT 'website',
  `action` enum('view','contact','callback','manual_entry') DEFAULT 'view',
  `lead_stage` enum('new','call_later','site_visit_planned','site_visited','advance_paid','loan_process','registration_process','closed','not_interested') DEFAULT 'new',
  `lead_status` enum('unassigned','assigned','contacted','converted','rejected') DEFAULT 'unassigned',
  `is_broadcasted` tinyint(1) DEFAULT 0,
  `broadcast_date` datetime DEFAULT NULL,
  `conversion_date` datetime DEFAULT NULL,
  `priority` enum('low','medium','high') DEFAULT 'medium',
  `lead_score` int(11) DEFAULT 0,
  `user_name` varchar(80) DEFAULT NULL,
  `user_email` varchar(80) DEFAULT NULL,
  `user_phone` varchar(15) DEFAULT NULL,
  `follow_up_date` date DEFAULT NULL,
  `last_contact_date` datetime DEFAULT NULL,
  `next_follow_up` datetime DEFAULT NULL,
  `notes` varchar(500) DEFAULT NULL,
  `admin_notes` text DEFAULT NULL,
  `rejection_reason` varchar(500) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `contact_type` varchar(50) DEFAULT 'general',
  `source_page` varchar(255) DEFAULT '',
  `source_details` varchar(500) DEFAULT NULL,
  `locality` varchar(100) DEFAULT '',
  `budget_min` decimal(15,2) DEFAULT NULL,
  `budget_max` decimal(15,2) DEFAULT NULL,
  `preferred_location` varchar(255) DEFAULT NULL,
  `requirement_type` enum('buy','rent','commercial','plot') DEFAULT NULL,
  `promoter_id` int(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=COMPRESSED;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`aid`),
  ADD UNIQUE KEY `unique_aemail` (`aemail`),
  ADD UNIQUE KEY `unique_auser` (`auser`);

--
-- Indexes for table `city`
--
ALTER TABLE `city`
  ADD PRIMARY KEY (`cid`),
  ADD UNIQUE KEY `unique_cname_sid` (`cname`,`sid`);

--
-- Indexes for table `localities`
--
ALTER TABLE `localities`
  ADD PRIMARY KEY (`locality_id`),
  ADD UNIQUE KEY `unique_locality_city` (`locality_name`,`cid`),
  ADD KEY `idx_cid` (`cid`),
  ADD KEY `idx_sid` (`sid`),
  ADD KEY `idx_city_state` (`cid`,`sid`);

--
-- Indexes for table `promoters`
--
ALTER TABLE `promoters`
  ADD PRIMARY KEY (`pid`);

--
-- Indexes for table `property`
--
ALTER TABLE `property`
  ADD PRIMARY KEY (`pid`),
  ADD KEY `idx_property_type` (`property_type`),
  ADD KEY `idx_city` (`city`),
  ADD KEY `idx_price` (`price`),
  ADD KEY `idx_bedroom` (`bedroom`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_property_city_type` (`city`,`property_type`),
  ADD KEY `idx_price_range` (`price`,`property_type`),
  ADD KEY `city_id` (`city_id`),
  ADD KEY `state_id` (`state_id`),
  ADD KEY `idx_promoted` (`is_promoted`,`promotion_end_date`);

--
-- Indexes for table `property_views`
--
ALTER TABLE `property_views`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_property_id` (`property_id`),
  ADD KEY `idx_last_viewed` (`last_viewed`);

--
-- Indexes for table `state`
--
ALTER TABLE `state`
  ADD PRIMARY KEY (`sid`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`uid`);

--
-- Indexes for table `user_engagement`
--
ALTER TABLE `user_engagement`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_city_agent` (`city_id`,`uid`),
  ADD KEY `idx_stage_created` (`lead_stage`,`created_at`),
  ADD KEY `idx_agent_stage` (`uid`,`lead_stage`),
  ADD KEY `idx_followup` (`follow_up_date`),
  ADD KEY `idx_contact_type` (`contact_type`),
  ADD KEY `idx_property_contact` (`property_id`,`contact_type`),
  ADD KEY `idx_agent_contact` (`uid`,`contact_type`),
  ADD KEY `idx_uid` (`uid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about`
--
ALTER TABLE `about`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `aid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `city`
--
ALTER TABLE `city`
  MODIFY `cid` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1498;

--
-- AUTO_INCREMENT for table `localities`
--
ALTER TABLE `localities`
  MODIFY `locality_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `promoters`
--
ALTER TABLE `promoters`
  MODIFY `pid` int(50) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `property`
--
ALTER TABLE `property`
  MODIFY `pid` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98;

--
-- AUTO_INCREMENT for table `property_views`
--
ALTER TABLE `property_views`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `state`
--
ALTER TABLE `state`
  MODIFY `sid` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `uid` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `user_engagement`
--
ALTER TABLE `user_engagement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `localities`
--
ALTER TABLE `localities`
  ADD CONSTRAINT `fk_localities_city` FOREIGN KEY (`cid`) REFERENCES `city` (`cid`),
  ADD CONSTRAINT `fk_localities_state` FOREIGN KEY (`sid`) REFERENCES `state` (`sid`),
  ADD CONSTRAINT `localities_ibfk_1` FOREIGN KEY (`cid`) REFERENCES `city` (`cid`) ON DELETE CASCADE,
  ADD CONSTRAINT `localities_ibfk_2` FOREIGN KEY (`sid`) REFERENCES `state` (`sid`) ON DELETE CASCADE;

--
-- Constraints for table `property`
--
ALTER TABLE `property`
  ADD CONSTRAINT `property_ibfk_1` FOREIGN KEY (`city_id`) REFERENCES `city` (`cid`),
  ADD CONSTRAINT `property_ibfk_2` FOREIGN KEY (`state_id`) REFERENCES `state` (`sid`);

--
-- Constraints for table `property_views`
--
ALTER TABLE `property_views`
  ADD CONSTRAINT `property_views_ibfk_1` FOREIGN KEY (`property_id`) REFERENCES `property` (`pid`) ON DELETE CASCADE;

--
-- Constraints for table `user_engagement`
--
ALTER TABLE `user_engagement`
  ADD CONSTRAINT `fk_engagement_agent` FOREIGN KEY (`uid`) REFERENCES `admin` (`aid`),
  ADD CONSTRAINT `fk_engagement_city` FOREIGN KEY (`city_id`) REFERENCES `city` (`cid`),
  ADD CONSTRAINT `fk_engagement_uid` FOREIGN KEY (`uid`) REFERENCES `user` (`uid`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
