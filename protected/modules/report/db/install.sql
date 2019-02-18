-- phpMyAdmin SQL Dump
-- version 4.8.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 06, 2019 at 06:34 PM
-- Server version: 10.1.34-MariaDB
-- PHP Version: 7.2.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `promis`
--
-- -------------------------------------------
-- TABLE `tbl_pms_project_projection`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_project_projection`;
CREATE TABLE IF NOT EXISTS `tbl_pms_project_projection` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `project` int(11) NOT NULL,
  `income` int(11) NOT NULL,
  `expense` int(11) NOT NULL,
  `currency_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_project_projection_currency_id` (`currency_id`),
  KEY `fk_project_projection_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_project_projection_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_project_projection_currency_id` FOREIGN KEY (`currency_id`) REFERENCES `tbl_pms_currency` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_access_card`
--

CREATE TABLE `tbl_access_card` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL DEFAULT '0',
  `card_id` varchar(30) COLLATE utf8_unicode_ci NOT NULL,
  `issue_date` date NOT NULL,
  `valid_till` date NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_achievement`
--

CREATE TABLE `tbl_achievement` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `remark` text COLLATE utf8_unicode_ci,
  `create_time` datetime NOT NULL,
  `user_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_announcement`
--

CREATE TABLE `tbl_announcement` (
  `id` int(11) NOT NULL,
  `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `content` text COLLATE utf8_unicode_ci NOT NULL,
  `department_id` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `is_sticky` tinyint(1) NOT NULL,
  `type_id` int(11) DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `end_time` datetime DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_appraisal`
--

CREATE TABLE `tbl_appraisal` (
  `id` int(11) NOT NULL,
  `name` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `emp_id` int(11) NOT NULL,
  `designation` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `due_date` date DEFAULT NULL,
  `reporting_manager` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `date_of_joining` date DEFAULT NULL,
  `review_start_date` date DEFAULT NULL,
  `review_end_date` date DEFAULT NULL,
  `feedback` text COLLATE utf8_unicode_ci,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `submit_date` date DEFAULT NULL,
  `create_user_id` int(11) DEFAULT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_appraisal_question`
--

CREATE TABLE `tbl_appraisal_question` (
  `id` int(11) NOT NULL,
  `header` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) DEFAULT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_appraisal_question_header`
--

CREATE TABLE `tbl_appraisal_question_header` (
  `id` int(11) NOT NULL,
  `title` varchar(512) COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '1',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_appraisal_question_response`
--

CREATE TABLE `tbl_appraisal_question_response` (
  `id` int(11) NOT NULL,
  `answer` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) DEFAULT NULL,
  `create_time` datetime NOT NULL,
  `appraisal_id` int(11) NOT NULL,
  `appraisal_question_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_asset`
--

CREATE TABLE `tbl_asset` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `assigned_user_id` int(11) NOT NULL,
  `ip_address` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `mac_address` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `company_id` int(11) NOT NULL DEFAULT '1',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_asset_assignment`
--

CREATE TABLE `tbl_asset_assignment` (
  `id` int(11) NOT NULL,
  `PC` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `IP_address` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `Mac_address` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `mouse` varchar(256) COLLATE utf8_unicode_ci DEFAULT NULL,
  `keyboard` varchar(256) COLLATE utf8_unicode_ci DEFAULT NULL,
  `issue_date` date NOT NULL,
  `valid_till` date NOT NULL,
  `user_id` int(11) NOT NULL,
  `other_detail` text COLLATE utf8_unicode_ci,
  `type_id` int(11) DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '1',
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_asset_type`
--

CREATE TABLE `tbl_asset_type` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_attendance`
--

CREATE TABLE `tbl_attendance` (
  `id` int(11) NOT NULL,
  `day` date DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `in_time` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `out_time` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `total_working_hours` time NOT NULL,
  `is_verified` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime NOT NULL,
  `create_user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_attendance_event`
--

CREATE TABLE `tbl_attendance_event` (
  `id` int(11) NOT NULL,
  `event_type_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `machine_event_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL,
  `create_user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_award_type`
--

CREATE TABLE `tbl_award_type` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_brand`
--

CREATE TABLE `tbl_brand` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `website` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `facebook` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `gplus` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `twitter` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `access_details` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_calendar`
--

CREATE TABLE `tbl_calendar` (
  `id` int(11) NOT NULL,
  `day_time` datetime NOT NULL,
  `event` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `model_type` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `model_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cheque`
--

CREATE TABLE `tbl_cheque` (
  `id` int(11) NOT NULL,
  `issued_to` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `amount` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `is_payee` int(11) NOT NULL DEFAULT '0',
  `image_file` int(11) DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime NOT NULL,
  `company_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_client`
--

CREATE TABLE `tbl_client` (
  `id` int(11) NOT NULL,
  `name` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `contact_email` varchar(256) COLLATE utf8_unicode_ci DEFAULT NULL,
  `contact_phone` varchar(32) COLLATE utf8_unicode_ci NOT NULL,
  `alternate_email` varchar(256) COLLATE utf8_unicode_ci DEFAULT NULL,
  `company_name` varchar(512) COLLATE utf8_unicode_ci DEFAULT NULL,
  `skype_id` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `address` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `country` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `company_id` int(11) NOT NULL DEFAULT '1',
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_client_feedback`
--

CREATE TABLE `tbl_client_feedback` (
  `id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `content` text COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_client_status`
--

CREATE TABLE `tbl_client_status` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `project_id` int(11) NOT NULL,
  `content` text COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '1',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_comment`
--

CREATE TABLE `tbl_comment` (
  `id` int(11) NOT NULL,
  `model_type` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `model_id` int(11) NOT NULL,
  `project_id` int(11) DEFAULT NULL,
  `comment` text COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_commit`
--

CREATE TABLE `tbl_commit` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `url` varchar(256) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `added` text,
  `modified` text,
  `removed` text,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `task_id` int(11) NOT NULL,
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_company`
--

CREATE TABLE `tbl_company` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `name` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `logo_file` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) DEFAULT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_company_bank`
--

CREATE TABLE `tbl_company_bank` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `debit_account_no` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `swift_code` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `ifsc_code` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `branch` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime NOT NULL,
  `company_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_company_profile`
--

CREATE TABLE `tbl_company_profile` (
  `id` int(11) NOT NULL,
  `domain` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `website` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `landline_no` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `mobile_no` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `hr_email` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime NOT NULL,
  `company_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_country`
--

CREATE TABLE `tbl_country` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `lat` varchar(255) NOT NULL,
  `lng` varchar(255) NOT NULL,
  `currency` varchar(255) DEFAULT NULL,
  `state_id` int(11) DEFAULT '0',
  `type_id` int(11) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cover_letter`
--

CREATE TABLE `tbl_cover_letter` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `content` text COLLATE utf8_unicode_ci NOT NULL,
  `links` text COLLATE utf8_unicode_ci NOT NULL,
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL,
  `modified_time` datetime NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_currency`
--

CREATE TABLE `tbl_currency` (
  `id` int(11) NOT NULL,
  `name` varchar(512) COLLATE utf8_unicode_ci NOT NULL,
  `symbol` varchar(512) COLLATE utf8_unicode_ci NOT NULL,
  `ex_rate` float NOT NULL DEFAULT '1',
  `state_id` int(11) NOT NULL DEFAULT '1',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  `create_user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_department`
--

CREATE TABLE `tbl_department` (
  `id` int(11) NOT NULL,
  `title` varchar(32) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `manager_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_designation`
--

CREATE TABLE `tbl_designation` (
  `id` int(11) NOT NULL,
  `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) DEFAULT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_diagram`
--

CREATE TABLE `tbl_diagram` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `content` text COLLATE utf8_unicode_ci,
  `type_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '1',
  `create_time` datetime NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_document`
--

CREATE TABLE `tbl_document` (
  `id` int(11) NOT NULL,
  `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `content` text COLLATE utf8_unicode_ci NOT NULL,
  `security_type_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '1',
  `tags` varchar(256) COLLATE utf8_unicode_ci DEFAULT NULL,
  `parent_id` int(11) NOT NULL,
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_document_type`
--

CREATE TABLE `tbl_document_type` (
  `id` int(11) NOT NULL,
  `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_document_user`
--

CREATE TABLE `tbl_document_user` (
  `document_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `create_time` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_email`
--

CREATE TABLE `tbl_email` (
  `id` int(11) NOT NULL,
  `from_email` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `to_email` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `key` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `subject` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8_unicode_ci,
  `date_published` datetime DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `last_attempt` datetime DEFAULT NULL,
  `date_sent` datetime DEFAULT NULL,
  `attempts` int(11) DEFAULT NULL,
  `create_time` datetime NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_event`
--

CREATE TABLE `tbl_event` (
  `id` int(11) NOT NULL,
  `day` date NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `is_working` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_event_type`
--

CREATE TABLE `tbl_event_type` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '1',
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_event_user`
--

CREATE TABLE `tbl_event_user` (
  `event_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_expense`
--

CREATE TABLE `tbl_expense` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `currency` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `amount` int(32) NOT NULL,
  `day` date NOT NULL,
  `check_id` int(11) NOT NULL DEFAULT '0',
  `bill_file` varchar(1024) COLLATE utf8_unicode_ci DEFAULT NULL,
  `check_file` varchar(1024) COLLATE utf8_unicode_ci DEFAULT NULL,
  `check_no` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `description` text COLLATE utf8_unicode_ci,
  `company_id` int(11) DEFAULT NULL,
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_expense_type`
--

CREATE TABLE `tbl_expense_type` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_feed`
--

CREATE TABLE `tbl_feed` (
  `id` int(11) NOT NULL,
  `content` text COLLATE utf8_unicode_ci,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `model_type` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `model_id` int(11) NOT NULL,
  `project_id` int(11) DEFAULT NULL,
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_file`
--

CREATE TABLE `tbl_file` (
  `id` int(11) NOT NULL,
  `name` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `size` int(11) NOT NULL,
  `key` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `model_type` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `model_id` int(11) NOT NULL,
  `project_id` int(11) DEFAULT NULL,
  `type_id` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_gitlab`
--

CREATE TABLE `tbl_gitlab` (
  `id` int(11) NOT NULL,
  `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) DEFAULT '0',
  `content` text COLLATE utf8_unicode_ci NOT NULL,
  `repository_url` varchar(512) COLLATE utf8_unicode_ci NOT NULL,
  `project_id` int(11) DEFAULT NULL,
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_group`
--

CREATE TABLE `tbl_group` (
  `id` int(11) NOT NULL,
  `title` varchar(32) COLLATE utf8_unicode_ci NOT NULL,
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_group_user`
--

CREATE TABLE `tbl_group_user` (
  `group_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `create_time` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_holiday`
--

CREATE TABLE `tbl_holiday` (
  `id` int(11) NOT NULL,
  `day` varchar(255) NOT NULL,
  `title` varchar(256) NOT NULL,
  `description` text NOT NULL,
  `is_working` tinyint(1) NOT NULL DEFAULT '0',
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_hr_letter`
--

CREATE TABLE `tbl_hr_letter` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `content` text COLLATE utf8_unicode_ci NOT NULL,
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `verification_code` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `data` text COLLATE utf8_unicode_ci,
  `company_id` int(11) DEFAULT NULL,
  `create_time` datetime NOT NULL,
  `user_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_interview`
--

CREATE TABLE `tbl_interview` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `mobile_number` varchar(32) COLLATE utf8_unicode_ci DEFAULT NULL,
  `alternate_contact` varchar(32) COLLATE utf8_unicode_ci DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` int(11) DEFAULT NULL,
  `qualification_type_id` int(11) DEFAULT NULL,
  `specilization` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `position_type_id` int(11) NOT NULL,
  `type_id` int(11) DEFAULT NULL,
  `state_id` int(11) NOT NULL,
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  `follow_up_date` date NOT NULL,
  `is_night_shift` tinyint(4) NOT NULL,
  `is_bond` tinyint(4) NOT NULL,
  `total_exp` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `rel_exp` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `current_ctc` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `expected_ctc` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `notice` varchar(128) COLLATE utf8_unicode_ci DEFAULT NULL,
  `reason` varchar(1024) COLLATE utf8_unicode_ci DEFAULT NULL,
  `current_location` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `permanent_location` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `company_size` int(11) DEFAULT NULL,
  `team_size` int(11) DEFAULT NULL,
  `is_stared` tinyint(1) NOT NULL,
  `email_subscription` tinyint(1) NOT NULL DEFAULT '1',
  `company_id` int(11) NOT NULL DEFAULT '1',
  `assign_to_id` int(11) DEFAULT NULL,
  `create_time` datetime NOT NULL,
  `update_time` datetime NOT NULL,
  `create_user_id` int(11) NOT NULL,
  `aptitude_score` float(10,2) DEFAULT NULL,
  `screening_notes` text COLLATE utf8_unicode_ci NOT NULL,
  `technical_notes` text COLLATE utf8_unicode_ci NOT NULL,
  `final_notes` text COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_inventory`
--

CREATE TABLE `tbl_inventory` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `type_id` int(11) NOT NULL,
  `min_threshold` int(11) NOT NULL,
  `max_threshold` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `current_stock` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `create_time` datetime NOT NULL,
  `update_time` datetime NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_inventory_history`
--

CREATE TABLE `tbl_inventory_history` (
  `id` int(11) NOT NULL,
  `inventory_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_inventory_order`
--

CREATE TABLE `tbl_inventory_order` (
  `id` int(11) NOT NULL,
  `detail` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `inventory_id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `expected_date` date DEFAULT NULL,
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_job_offer`
--

CREATE TABLE `tbl_job_offer` (
  `id` int(11) NOT NULL,
  `full_name` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `joining_date` date DEFAULT NULL,
  `offer_date` date DEFAULT NULL,
  `accepted_date` date DEFAULT NULL,
  `provation_period` date DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `designation` varchar(512) COLLATE utf8_unicode_ci NOT NULL,
  `salary` int(11) NOT NULL DEFAULT '0',
  `interview_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `content` text COLLATE utf8_unicode_ci,
  `terms` tinyint(1) NOT NULL DEFAULT '0',
  `signature` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `create_user_id` int(11) DEFAULT NULL,
  `create_time` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_leave_application`
--

CREATE TABLE `tbl_leave_application` (
  `id` int(11) NOT NULL,
  `start_date` text COLLATE utf8_unicode_ci NOT NULL,
  `end_date` datetime DEFAULT NULL,
  `is_halfday` tinyint(1) NOT NULL DEFAULT '0',
  `is_shortleave` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `description` text COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_login_history`
--

CREATE TABLE `tbl_login_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_ip` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `user_agent` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_message`
--

CREATE TABLE `tbl_message` (
  `id` int(11) NOT NULL,
  `title` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `content` text COLLATE utf8_unicode_ci NOT NULL,
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `to_id` int(11) NOT NULL,
  `from_id` int(11) NOT NULL,
  `session_id` varchar(32) COLLATE utf8_unicode_ci DEFAULT NULL,
  `latitude` varchar(32) COLLATE utf8_unicode_ci DEFAULT NULL,
  `longitude` varchar(32) COLLATE utf8_unicode_ci DEFAULT NULL,
  `create_time` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_migration`
--

CREATE TABLE `tbl_migration` (
  `version` varchar(180) NOT NULL,
  `apply_time` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_monthly_user_feedback`
--

CREATE TABLE `tbl_monthly_user_feedback` (
  `id` int(11) NOT NULL,
  `skill` int(11) DEFAULT NULL,
  `hardwork` int(11) DEFAULT NULL,
  `performance` int(11) DEFAULT NULL,
  `overall_rating` int(11) NOT NULL,
  `comment` text COLLATE utf8_unicode_ci,
  `user_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `department_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_page`
--

CREATE TABLE `tbl_page` (
  `id` int(11) NOT NULL,
  `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci NOT NULL,
  `controller_id` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `action_id` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `state_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL,
  `update_time` datetime NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_password_manager`
--

CREATE TABLE `tbl_password_manager` (
  `id` int(11) NOT NULL,
  `title` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `notes` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL,
  `update_time` datetime NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_payroll_esi`
--

CREATE TABLE `tbl_payroll_esi` (
  `id` int(11) NOT NULL,
  `esi_number` int(11) NOT NULL,
  `enrollment_date` date NOT NULL,
  `exit_date` date DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `user_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_payroll_item`
--

CREATE TABLE `tbl_payroll_item` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `month` date NOT NULL,
  `amount` int(11) NOT NULL,
  `head_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `company_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_payroll_pf`
--

CREATE TABLE `tbl_payroll_pf` (
  `id` int(11) NOT NULL,
  `pf_number` int(11) NOT NULL,
  `enrollment_date` date NOT NULL,
  `exit_date` date DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `user_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_payroll_salary`
--

CREATE TABLE `tbl_payroll_salary` (
  `id` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `head_id` int(11) NOT NULL,
  `head_type` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_payroll_setting`
--

CREATE TABLE `tbl_payroll_setting` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `key` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `value` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_payroll_transfer`
--

CREATE TABLE `tbl_payroll_transfer` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `month` date DEFAULT NULL,
  `date_of_payment` date NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `company_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_payroll_transfer_item`
--

CREATE TABLE `tbl_payroll_transfer_item` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `account_number` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `amount` int(11) NOT NULL,
  `month` date NOT NULL,
  `ifsc_code` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `bank_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `user_id` int(11) NOT NULL,
  `transfer_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_poll`
--

CREATE TABLE `tbl_poll` (
  `id` int(11) NOT NULL,
  `question` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `option_1` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `option_2` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `option_3` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `option_4` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `option_5` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '1',
  `type_id` int(11) NOT NULL DEFAULT '1',
  `create_time` datetime NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_poll_response`
--

CREATE TABLE `tbl_poll_response` (
  `id` int(11) NOT NULL,
  `answer` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '1',
  `type_id` int(11) NOT NULL DEFAULT '1',
  `create_time` datetime NOT NULL,
  `question_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_profile`
--

CREATE TABLE `tbl_profile` (
  `id` int(11) NOT NULL,
  `offered_designation` varchar(128) COLLATE utf8_unicode_ci DEFAULT NULL,
  `job_description` text COLLATE utf8_unicode_ci NOT NULL,
  `joining_date` date NOT NULL,
  `emp_id` int(32) DEFAULT NULL,
  `profile_image` text COLLATE utf8_unicode_ci,
  `gender` int(11) NOT NULL,
  `contact_no` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `private_email_id` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `birthday_date` date NOT NULL,
  `marital_status` int(11) NOT NULL,
  `anniversary_date` date DEFAULT NULL,
  `passport_no` varchar(128) COLLATE utf8_unicode_ci DEFAULT NULL,
  `epf_no` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `pan_no` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `notice_period` int(11) DEFAULT NULL,
  `exit_date` date DEFAULT NULL,
  `alternate_contact` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `time_tracking_required` int(11) NOT NULL DEFAULT '1',
  `is_night_shift` tinyint(1) DEFAULT '0',
  `working_hours` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `blood_group` int(11) NOT NULL,
  `major_illness` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `manager_id` int(11) DEFAULT NULL,
  `interview_id` int(11) DEFAULT NULL,
  `create_time` datetime DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `adhaar_number` varchar(255) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_profile_address`
--

CREATE TABLE `tbl_profile_address` (
  `id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `address1` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `address2` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `address3` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `state` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `country` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `pin_code` int(10) NOT NULL,
  `create_time` datetime DEFAULT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_profile_attribute`
--

CREATE TABLE `tbl_profile_attribute` (
  `id` int(11) NOT NULL,
  `activities` varchar(1024) COLLATE utf8_unicode_ci DEFAULT NULL,
  `hobbies` varchar(1024) COLLATE utf8_unicode_ci DEFAULT NULL,
  `intrests` varchar(1024) COLLATE utf8_unicode_ci DEFAULT NULL,
  `positive_strenghts` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `negative_strengths` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `achivements` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `goal_in_life` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `create_time` datetime DEFAULT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_profile_bank_details`
--

CREATE TABLE `tbl_profile_bank_details` (
  `id` int(11) NOT NULL,
  `bank` varchar(256) COLLATE utf8_unicode_ci DEFAULT NULL,
  `bank_account` varchar(256) COLLATE utf8_unicode_ci DEFAULT NULL,
  `passbook_name` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `ifsc_no` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `pan_number` varchar(256) COLLATE utf8_unicode_ci DEFAULT NULL,
  `epf_number` varchar(256) COLLATE utf8_unicode_ci DEFAULT NULL,
  `esi_number` varchar(256) COLLATE utf8_unicode_ci DEFAULT NULL,
  `create_time` datetime DEFAULT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_profile_details`
--

CREATE TABLE `tbl_profile_details` (
  `id` int(11) NOT NULL,
  `date_of_birth` date NOT NULL,
  `gender_type_id` int(11) NOT NULL,
  `matrial_state_id` int(11) NOT NULL,
  `contact_no` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `passport_no` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `create_time` datetime DEFAULT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_profile_education`
--

CREATE TABLE `tbl_profile_education` (
  `id` int(11) NOT NULL,
  `course` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `institute` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `university` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `marks` varchar(128) COLLATE utf8_unicode_ci DEFAULT NULL,
  `stream` int(11) DEFAULT NULL,
  `remark` text COLLATE utf8_unicode_ci,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `type_id` int(11) DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_profile_family`
--

CREATE TABLE `tbl_profile_family` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `relation` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `contact` varchar(128) COLLATE utf8_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `is_emergency` tinyint(1) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_profile_reference`
--

CREATE TABLE `tbl_profile_reference` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `company` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `designation` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `contact` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `relation` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `create_time` datetime DEFAULT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_profile_template`
--

CREATE TABLE `tbl_profile_template` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `path_file` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `thumbnail_file` varchar(1024) COLLATE utf8_unicode_ci DEFAULT NULL,
  `create_time` datetime DEFAULT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_profile_work_history`
--

CREATE TABLE `tbl_profile_work_history` (
  `id` int(11) NOT NULL,
  `company_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `is_current_job` tinyint(1) NOT NULL DEFAULT '0',
  `designation` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `relieving_type_id` int(11) NOT NULL,
  `salary` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `work_description` text COLLATE utf8_unicode_ci,
  `projects_done` text COLLATE utf8_unicode_ci,
  `leaving_reason` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `create_time` datetime DEFAULT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_project`
--

CREATE TABLE `tbl_project` (
  `id` int(11) NOT NULL,
  `title` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `client_id` int(11) DEFAULT NULL,
  `type_id` int(11) DEFAULT NULL,
  `is_public` int(11) DEFAULT '0',
  `is_archived` tinyint(1) NOT NULL,
  `planned_start_date` date DEFAULT NULL,
  `planned_end_date` date DEFAULT NULL,
  `actual_start_date` datetime DEFAULT NULL,
  `actual_end_date` datetime DEFAULT NULL,
  `lead_id` int(11) DEFAULT NULL,
  `conclusion` text COLLATE utf8_unicode_ci,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `company_id` int(11) NOT NULL DEFAULT '1',
  `progress_id` int(11) DEFAULT NULL,
  `avg_rate` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `total_time` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `manager_id` int(11) NOT NULL DEFAULT '3',
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_project_agreement`
--

CREATE TABLE `tbl_project_agreement` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `content` text COLLATE utf8_unicode_ci NOT NULL,
  `is_scope` tinyint(1) NOT NULL,
  `is_terms` tinyint(1) NOT NULL,
  `is_confidential` tinyint(1) NOT NULL,
  `is_warranty` tinyint(1) NOT NULL,
  `is_liability` tinyint(1) NOT NULL,
  `is_parties` tinyint(1) NOT NULL,
  `is_mediation` tinyint(1) NOT NULL,
  `is_miscellaneous` tinyint(1) NOT NULL,
  `is_payment` tinyint(1) NOT NULL,
  `is_task` tinyint(1) NOT NULL,
  `is_deliverable` tinyint(1) NOT NULL,
  `state_id` int(11) DEFAULT '0',
  `type_id` int(11) DEFAULT '0',
  `project_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_project_feedback`
--

CREATE TABLE `tbl_project_feedback` (
  `id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `content` text COLLATE utf8_unicode_ci,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_project_invoice`
--

CREATE TABLE `tbl_project_invoice` (
  `id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `ammount` int(32) NOT NULL,
  `currency_type` int(32) NOT NULL DEFAULT '1',
  `service_tax` int(11) DEFAULT NULL,
  `invoiced_on` datetime NOT NULL,
  `paid_on` datetime DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `description` text COLLATE utf8_unicode_ci,
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_project_lead`
--

CREATE TABLE `tbl_project_lead` (
  `id` int(11) NOT NULL,
  `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `ref_url` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `category_id` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `budget` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `currency_type_id` int(11) NOT NULL DEFAULT '1',
  `description` text COLLATE utf8_unicode_ci,
  `key_skills` text COLLATE utf8_unicode_ci,
  `client_name` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `client_email` varchar(256) COLLATE utf8_unicode_ci DEFAULT NULL,
  `client_skype` varchar(256) COLLATE utf8_unicode_ci DEFAULT NULL,
  `client_contact` varchar(256) COLLATE utf8_unicode_ci DEFAULT NULL,
  `client_id` int(11) NOT NULL,
  `assign_to_id` int(11) DEFAULT NULL,
  `conclusion` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `company_id` int(11) NOT NULL DEFAULT '1',
  `reminder` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL,
  `update_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_project_milestone`
--

CREATE TABLE `tbl_project_milestone` (
  `id` int(11) NOT NULL,
  `title` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `project_id` int(11) NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `planned_start_date` date DEFAULT NULL,
  `planned_end_date` date DEFAULT NULL,
  `actual_start_date` datetime DEFAULT NULL,
  `actual_end_date` datetime DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `currency_type` int(11) NOT NULL DEFAULT '1',
  `amount` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_project_platform`
--

CREATE TABLE `tbl_project_platform` (
  `id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `project_id` int(11) NOT NULL,
  `orientaion_type_id` int(11) DEFAULT '0',
  `screen_type_id` int(11) DEFAULT '0',
  `web_type_id` int(11) DEFAULT '0',
  `repo_url` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) DEFAULT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_project_projection`
--

CREATE TABLE `tbl_project_projection` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `project` int(11) NOT NULL,
  `income` int(11) NOT NULL,
  `expense` int(11) NOT NULL,
  `currency_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_project_skill`
--

CREATE TABLE `tbl_project_skill` (
  `project_id` int(11) NOT NULL,
  `skill_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_project_status`
--

CREATE TABLE `tbl_project_status` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `release_info` text COLLATE utf8_unicode_ci NOT NULL,
  `work_done` text COLLATE utf8_unicode_ci NOT NULL,
  `work_pending` text COLLATE utf8_unicode_ci,
  `work_time` time NOT NULL,
  `rate` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '1',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `project_id` int(11) NOT NULL DEFAULT '0',
  `revision_id` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_project_team`
--

CREATE TABLE `tbl_project_team` (
  `project_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `role_id` int(11) DEFAULT NULL,
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_project_type`
--

CREATE TABLE `tbl_project_type` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_quick_link`
--

CREATE TABLE `tbl_quick_link` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `url` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `explore_option` text COLLATE utf8_unicode_ci,
  `type_id` int(11) NOT NULL DEFAULT '1',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_release_sheet`
--

CREATE TABLE `tbl_release_sheet` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_release_sheet_item`
--

CREATE TABLE `tbl_release_sheet_item` (
  `id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `platform_id` int(11) DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `comment` text COLLATE utf8_unicode_ci,
  `release_sheet_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_review_feedback`
--

CREATE TABLE `tbl_review_feedback` (
  `id` int(11) NOT NULL,
  `month_year` date NOT NULL,
  `comment` text COLLATE utf8_unicode_ci,
  `performance` int(11) DEFAULT NULL,
  `skill` int(11) DEFAULT NULL,
  `hardwork` int(11) DEFAULT NULL,
  `workload` int(11) DEFAULT NULL,
  `training_ability` int(11) DEFAULT NULL,
  `attitude` int(11) DEFAULT NULL,
  `communication` int(11) DEFAULT NULL,
  `punctuality` int(11) DEFAULT NULL,
  `manegerial_ability` int(11) DEFAULT NULL,
  `others` text COLLATE utf8_unicode_ci,
  `training_required` text COLLATE utf8_unicode_ci,
  `data` text COLLATE utf8_unicode_ci,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `goal_id` int(11) NOT NULL,
  `manager_id` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `rating` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_review_goal`
--

CREATE TABLE `tbl_review_goal` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `primary_targets` text COLLATE utf8_unicode_ci NOT NULL,
  `secondary_targets` text COLLATE utf8_unicode_ci NOT NULL,
  `other_targets` text COLLATE utf8_unicode_ci,
  `final_rating` int(11) NOT NULL DEFAULT '0',
  `comments` text COLLATE utf8_unicode_ci,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `manager_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `create_user_id` int(11) DEFAULT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_review_self`
--

CREATE TABLE `tbl_review_self` (
  `id` int(11) NOT NULL,
  `performance` int(11) DEFAULT NULL,
  `workload` int(11) DEFAULT NULL,
  `training_ability` int(11) DEFAULT NULL,
  `attitude` int(11) DEFAULT NULL,
  `communication` int(11) DEFAULT NULL,
  `punctuality` int(11) DEFAULT NULL,
  `manegerial_ability` int(11) DEFAULT NULL,
  `others` text COLLATE utf8_unicode_ci,
  `training_required` text COLLATE utf8_unicode_ci,
  `data` text COLLATE utf8_unicode_ci,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `goal_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_salary`
--

CREATE TABLE `tbl_salary` (
  `id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `designation_id` int(11) NOT NULL,
  `salary_package` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `ctc` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `next_date` date NOT NULL,
  `department_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `notes` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_security`
--

CREATE TABLE `tbl_security` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `allowed_ips` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '192.168.10.2',
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_server`
--

CREATE TABLE `tbl_server` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `url` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `ip` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `mac` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_setting`
--

CREATE TABLE `tbl_setting` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `type_id` tinyint(1) NOT NULL DEFAULT '1',
  `value` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_shadow`
--

CREATE TABLE `tbl_shadow` (
  `id` int(11) NOT NULL,
  `to_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_skill`
--

CREATE TABLE `tbl_skill` (
  `id` int(11) NOT NULL,
  `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  `create_user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_skill_type`
--

CREATE TABLE `tbl_skill_type` (
  `id` int(11) NOT NULL,
  `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL,
  `update_time` datetime NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_task`
--

CREATE TABLE `tbl_task` (
  `id` int(11) NOT NULL,
  `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `project_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '1',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `platform_id` int(11) DEFAULT NULL,
  `test_request_id` int(11) DEFAULT NULL,
  `duplicate_id` int(11) DEFAULT NULL,
  `conclusion` text COLLATE utf8_unicode_ci,
  `priority_id` int(11) NOT NULL DEFAULT '0',
  `progress_id` int(11) DEFAULT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `is_archived` tinyint(1) NOT NULL,
  `estimated_time` int(11) NOT NULL,
  `actual_time` int(11) NOT NULL,
  `create_time` datetime DEFAULT NULL,
  `assign_to_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_task_link`
--

CREATE TABLE `tbl_task_link` (
  `id` int(11) NOT NULL,
  `task_id` int(11) NOT NULL,
  `link_type_id` int(11) NOT NULL,
  `link_task_id` int(11) NOT NULL,
  `description` text COLLATE utf8_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_template`
--

CREATE TABLE `tbl_template` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `content` text COLLATE utf8_unicode_ci,
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `create_time` datetime NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_test_case`
--

CREATE TABLE `tbl_test_case` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `exepected_result` text COLLATE utf8_unicode_ci NOT NULL,
  `priority` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `platform_id` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) DEFAULT NULL,
  `create_time` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_test_case_type`
--

CREATE TABLE `tbl_test_case_type` (
  `id` int(11) NOT NULL,
  `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_test_device`
--

CREATE TABLE `tbl_test_device` (
  `id` int(11) NOT NULL,
  `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `platform_id` int(11) NOT NULL,
  `version` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_test_module`
--

CREATE TABLE `tbl_test_module` (
  `id` int(11) NOT NULL,
  `title` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) DEFAULT NULL,
  `create_time` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_test_plan`
--

CREATE TABLE `tbl_test_plan` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `platform_id` int(11) NOT NULL,
  `test_case_type_id` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) DEFAULT NULL,
  `create_time` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_test_request`
--

CREATE TABLE `tbl_test_request` (
  `id` int(11) NOT NULL,
  `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `path_info` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `release_build` int(11) NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `build_path` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `build_access` text COLLATE utf8_unicode_ci NOT NULL,
  `device_id` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `platform_id` int(11) NOT NULL,
  `test_plan_id` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `project_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '4',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `priority_id` int(11) NOT NULL DEFAULT '0',
  `progress_id` int(11) NOT NULL DEFAULT '0',
  `check_date` datetime NOT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `result` text COLLATE utf8_unicode_ci NOT NULL,
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  `assign_to_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_test_result`
--

CREATE TABLE `tbl_test_result` (
  `id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `comment` text COLLATE utf8_unicode_ci,
  `image_file` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `test_request_id` int(11) NOT NULL,
  `test_case_id` int(11) NOT NULL,
  `create_user_id` int(11) DEFAULT NULL,
  `create_time` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_test_type`
--

CREATE TABLE `tbl_test_type` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_ticket`
--

CREATE TABLE `tbl_ticket` (
  `id` int(11) NOT NULL,
  `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `type_id` int(11) NOT NULL DEFAULT '1',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `priority_id` int(11) NOT NULL DEFAULT '0',
  `progress_id` int(11) DEFAULT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `conclusion` text COLLATE utf8_unicode_ci,
  `create_time` datetime DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `assign_to_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_ticket_type`
--

CREATE TABLE `tbl_ticket_type` (
  `id` int(11) NOT NULL,
  `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_timer`
--

CREATE TABLE `tbl_timer` (
  `id` int(11) NOT NULL,
  `work_time` time NOT NULL,
  `start_time` time NOT NULL,
  `stop_time` time DEFAULT NULL,
  `model_type` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `model_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL,
  `update_time` datetime NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_training`
--

CREATE TABLE `tbl_training` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `agenda` text COLLATE utf8_unicode_ci NOT NULL,
  `date` datetime NOT NULL,
  `trainer_id` int(11) NOT NULL,
  `notes` text COLLATE utf8_unicode_ci,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `department_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_training_feedback`
--

CREATE TABLE `tbl_training_feedback` (
  `id` int(11) NOT NULL,
  `knowledge` int(11) DEFAULT NULL,
  `content` int(11) DEFAULT NULL,
  `communication` int(11) DEFAULT NULL,
  `confidence` int(11) DEFAULT NULL,
  `comment` text COLLATE utf8_unicode_ci,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `training_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id` int(11) NOT NULL,
  `full_name` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `password` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `tos` int(11) DEFAULT NULL,
  `role_id` int(11) DEFAULT '1',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `last_visit_time` datetime DEFAULT NULL,
  `last_action_time` datetime DEFAULT NULL,
  `last_password_change` datetime DEFAULT NULL,
  `login_error_count` int(11) NOT NULL DEFAULT '0',
  `activation_key` varchar(128) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `time_zone` text COLLATE utf8_unicode_ci,
  `department_id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `create_user_id` int(11) DEFAULT NULL,
  `create_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user_email`
--

CREATE TABLE `tbl_user_email` (
  `id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `model_id` int(11) NOT NULL,
  `priority` int(11) NOT NULL DEFAULT '2',
  `view` varchar(128) COLLATE utf8_unicode_ci DEFAULT NULL,
  `subject` varchar(256) COLLATE utf8_unicode_ci DEFAULT NULL,
  `model_type` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `content` text COLLATE utf8_unicode_ci,
  `create_time` datetime DEFAULT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user_exit`
--

CREATE TABLE `tbl_user_exit` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `submit_date` date NOT NULL,
  `reason` text COLLATE utf8_unicode_ci NOT NULL,
  `last_working_date` date NOT NULL,
  `settlement_date` date NOT NULL,
  `settlement_amount` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `settlement_mode` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `reference_no` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `clearance_list` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `conclusion` text COLLATE utf8_unicode_ci NOT NULL,
  `create_time` datetime NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user_fitness`
--

CREATE TABLE `tbl_user_fitness` (
  `id` int(11) NOT NULL,
  `allergic_to` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `bp` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sugar` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `eyesight_left` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `eyesight_right` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `disability` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `blood_group` int(11) DEFAULT NULL,
  `major_illness` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime NOT NULL,
  `user_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user_like`
--

CREATE TABLE `tbl_user_like` (
  `id` int(11) NOT NULL,
  `model_type` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `model_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user_rating`
--

CREATE TABLE `tbl_user_rating` (
  `id` int(11) NOT NULL,
  `model_type` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `model_id` int(11) NOT NULL,
  `points` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user_role`
--

CREATE TABLE `tbl_user_role` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `rank_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user_skill`
--

CREATE TABLE `tbl_user_skill` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `skill_id` int(11) NOT NULL,
  `level_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user_status`
--

CREATE TABLE `tbl_user_status` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `work_done` text COLLATE utf8_unicode_ci NOT NULL,
  `work_pending` text COLLATE utf8_unicode_ci,
  `work_time` time NOT NULL,
  `extra_work` text COLLATE utf8_unicode_ci,
  `extra_time` int(11) DEFAULT NULL,
  `final_time` int(11) DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '1',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_vacancy`
--

CREATE TABLE `tbl_vacancy` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `count` int(11) NOT NULL,
  `experience` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `salary` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `end_date` date NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime NOT NULL,
  `create_user_id` int(11) NOT NULL,
  `priority_id` int(11) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_vendor`
--

CREATE TABLE `tbl_vendor` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `full_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `contact_no` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_warning`
--

CREATE TABLE `tbl_warning` (
  `id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `remark` text COLLATE utf8_unicode_ci,
  `create_time` datetime NOT NULL,
  `user_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_access_card`
--
ALTER TABLE `tbl_access_card`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user_access_card_user_id` (`user_id`);

--
-- Indexes for table `tbl_achievement`
--
ALTER TABLE `tbl_achievement`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_achievement_type_id` (`type_id`),
  ADD KEY `fk_achievement_user_id` (`user_id`),
  ADD KEY `fk_achievement_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_announcement`
--
ALTER TABLE `tbl_announcement`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_announcement_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_appraisal`
--
ALTER TABLE `tbl_appraisal`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_appraisal_question`
--
ALTER TABLE `tbl_appraisal_question`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_appraisal_question_header`
--
ALTER TABLE `tbl_appraisal_question_header`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_appraisal_question_response`
--
ALTER TABLE `tbl_appraisal_question_response`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_appraisal_question_response_appraisal_id` (`appraisal_id`),
  ADD KEY `fk_appraisal_question_response_appraisal_question_id` (`appraisal_question_id`);

--
-- Indexes for table `tbl_asset`
--
ALTER TABLE `tbl_asset`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_inventory_user_id` (`assigned_user_id`),
  ADD KEY `fk_inventory_type_id` (`type_id`);

--
-- Indexes for table `tbl_asset_assignment`
--
ALTER TABLE `tbl_asset_assignment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_asset_type`
--
ALTER TABLE `tbl_asset_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_attendance`
--
ALTER TABLE `tbl_attendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_attendance_event`
--
ALTER TABLE `tbl_attendance_event`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_attendance_event_user_id` (`user_id`),
  ADD KEY `fk_attendance_event_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_award_type`
--
ALTER TABLE `tbl_award_type`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_award_type_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_brand`
--
ALTER TABLE `tbl_brand`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_brand_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_calendar`
--
ALTER TABLE `tbl_calendar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_calendar_create_user` (`create_user_id`);

--
-- Indexes for table `tbl_cheque`
--
ALTER TABLE `tbl_cheque`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_cheque_company_id` (`company_id`),
  ADD KEY `fk_cheque_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_client`
--
ALTER TABLE `tbl_client`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_client_info_create_user` (`create_user_id`);

--
-- Indexes for table `tbl_client_feedback`
--
ALTER TABLE `tbl_client_feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_client_feedback_project_id` (`project_id`),
  ADD KEY `fk_client_feedback_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_client_status`
--
ALTER TABLE `tbl_client_status`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_client_status_create_user` (`create_user_id`),
  ADD KEY `fk_client_status_project_id` (`project_id`);

--
-- Indexes for table `tbl_comment`
--
ALTER TABLE `tbl_comment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_comment_create_user` (`create_user_id`);

--
-- Indexes for table `tbl_commit`
--
ALTER TABLE `tbl_commit`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_commit_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_company`
--
ALTER TABLE `tbl_company`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_company_bank`
--
ALTER TABLE `tbl_company_bank`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_company_bank_company_id` (`company_id`),
  ADD KEY `fk_company_bank_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_company_profile`
--
ALTER TABLE `tbl_company_profile`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_company_profile_company_id` (`company_id`),
  ADD KEY `fk_company_profile_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_country`
--
ALTER TABLE `tbl_country`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_cover_letter`
--
ALTER TABLE `tbl_cover_letter`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_cover_letter_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_currency`
--
ALTER TABLE `tbl_currency`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_currency_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_department`
--
ALTER TABLE `tbl_department`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_department_manager_id` (`manager_id`);

--
-- Indexes for table `tbl_designation`
--
ALTER TABLE `tbl_designation`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_diagram`
--
ALTER TABLE `tbl_diagram`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_diagram_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_document`
--
ALTER TABLE `tbl_document`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_document_create_user` (`create_user_id`),
  ADD KEY `fk_document_type` (`type_id`);

--
-- Indexes for table `tbl_document_type`
--
ALTER TABLE `tbl_document_type`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_document_type_user` (`create_user_id`);

--
-- Indexes for table `tbl_document_user`
--
ALTER TABLE `tbl_document_user`
  ADD PRIMARY KEY (`document_id`,`user_id`),
  ADD KEY `fk_document_user` (`user_id`),
  ADD KEY `fk_document_document` (`document_id`);

--
-- Indexes for table `tbl_email`
--
ALTER TABLE `tbl_email`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_event`
--
ALTER TABLE `tbl_event`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `day` (`day`);

--
-- Indexes for table `tbl_event_type`
--
ALTER TABLE `tbl_event_type`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_quiz_user` (`create_user_id`);

--
-- Indexes for table `tbl_event_user`
--
ALTER TABLE `tbl_event_user`
  ADD PRIMARY KEY (`event_id`,`create_user_id`),
  ADD KEY `fk_event_create_user2` (`create_user_id`),
  ADD KEY `fk_event_event` (`event_id`);

--
-- Indexes for table `tbl_expense`
--
ALTER TABLE `tbl_expense`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_expense_create_user` (`create_user_id`),
  ADD KEY `fk_expense_type_id` (`type_id`);

--
-- Indexes for table `tbl_expense_type`
--
ALTER TABLE `tbl_expense_type`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_expense_create_user` (`create_user_id`);

--
-- Indexes for table `tbl_feed`
--
ALTER TABLE `tbl_feed`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_feed_create_user` (`create_user_id`);

--
-- Indexes for table `tbl_file`
--
ALTER TABLE `tbl_file`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_file_user` (`create_user_id`);

--
-- Indexes for table `tbl_gitlab`
--
ALTER TABLE `tbl_gitlab`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_gitlab_project` (`project_id`),
  ADD KEY `fk_gitlab_create_user` (`create_user_id`);

--
-- Indexes for table `tbl_group`
--
ALTER TABLE `tbl_group`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_group_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_group_user`
--
ALTER TABLE `tbl_group_user`
  ADD PRIMARY KEY (`group_id`,`user_id`),
  ADD KEY `fk_group_user_user_id` (`user_id`),
  ADD KEY `fk_group_user_group_id` (`group_id`);

--
-- Indexes for table `tbl_holiday`
--
ALTER TABLE `tbl_holiday`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `day` (`day`);

--
-- Indexes for table `tbl_hr_letter`
--
ALTER TABLE `tbl_hr_letter`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_hr_letter_user_id` (`user_id`),
  ADD KEY `fk_hr_letter_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_interview`
--
ALTER TABLE `tbl_interview`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_interview_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_inventory`
--
ALTER TABLE `tbl_inventory`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_inventory_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_inventory_history`
--
ALTER TABLE `tbl_inventory_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_inventory_history_inventory_id` (`inventory_id`),
  ADD KEY `fk_inventory_history_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_inventory_order`
--
ALTER TABLE `tbl_inventory_order`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_inventory_order_inventory_id` (`inventory_id`),
  ADD KEY `fk_inventory_order_vendor_id` (`vendor_id`),
  ADD KEY `fk_inventory_order_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_job_offer`
--
ALTER TABLE `tbl_job_offer`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_job_offer_create_user` (`create_user_id`);

--
-- Indexes for table `tbl_leave_application`
--
ALTER TABLE `tbl_leave_application`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_leave_request_user` (`create_user_id`);

--
-- Indexes for table `tbl_login_history`
--
ALTER TABLE `tbl_login_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_login_history_user_id` (`user_id`);

--
-- Indexes for table `tbl_message`
--
ALTER TABLE `tbl_message`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_from_id` (`from_id`),
  ADD KEY `fk_toid` (`to_id`);

--
-- Indexes for table `tbl_migration`
--
ALTER TABLE `tbl_migration`
  ADD PRIMARY KEY (`version`);

--
-- Indexes for table `tbl_monthly_user_feedback`
--
ALTER TABLE `tbl_monthly_user_feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_monthly_user_feedback_department_id` (`department_id`),
  ADD KEY `fk_monthly_user_feedback_user_id` (`user_id`),
  ADD KEY `fk_monthly_user_feedback_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_page`
--
ALTER TABLE `tbl_page`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_page_create_user` (`create_user_id`);

--
-- Indexes for table `tbl_password_manager`
--
ALTER TABLE `tbl_password_manager`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_password_manager_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_payroll_esi`
--
ALTER TABLE `tbl_payroll_esi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_payroll_esi_user_id` (`user_id`),
  ADD KEY `fk_payroll_esi_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_payroll_item`
--
ALTER TABLE `tbl_payroll_item`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_payroll_item_company_id` (`company_id`),
  ADD KEY `fk_payroll_item_user_id` (`user_id`),
  ADD KEY `fk_payroll_item_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_payroll_pf`
--
ALTER TABLE `tbl_payroll_pf`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_payroll_pf_user_id` (`user_id`),
  ADD KEY `fk_payroll_pf_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_payroll_salary`
--
ALTER TABLE `tbl_payroll_salary`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_payroll_salary_company_id` (`company_id`),
  ADD KEY `fk_payroll_salary_user_id` (`user_id`),
  ADD KEY `fk_payroll_salary_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_payroll_setting`
--
ALTER TABLE `tbl_payroll_setting`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_payroll_setting_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_payroll_transfer`
--
ALTER TABLE `tbl_payroll_transfer`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_payroll_transfer_company_id` (`company_id`),
  ADD KEY `fk_payroll_transfer_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_payroll_transfer_item`
--
ALTER TABLE `tbl_payroll_transfer_item`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_payroll_transfer_item_transfer_id` (`transfer_id`),
  ADD KEY `fk_payroll_transfer_item_user_id` (`user_id`),
  ADD KEY `fk_payroll_transfer_item_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_poll`
--
ALTER TABLE `tbl_poll`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk1_poll_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_poll_response`
--
ALTER TABLE `tbl_poll_response`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk1_poll_response_question_id` (`question_id`),
  ADD KEY `fk1_poll_response_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_profile`
--
ALTER TABLE `tbl_profile`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_profile_user_id` (`user_id`);

--
-- Indexes for table `tbl_profile_address`
--
ALTER TABLE `tbl_profile_address`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_profile_address_user` (`user_id`);

--
-- Indexes for table `tbl_profile_attribute`
--
ALTER TABLE `tbl_profile_attribute`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user_attribute_user_id` (`user_id`);

--
-- Indexes for table `tbl_profile_bank_details`
--
ALTER TABLE `tbl_profile_bank_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_bank_details_user_id` (`user_id`);

--
-- Indexes for table `tbl_profile_details`
--
ALTER TABLE `tbl_profile_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_profile_details_user_id` (`user_id`);

--
-- Indexes for table `tbl_profile_education`
--
ALTER TABLE `tbl_profile_education`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_education_user_id` (`user_id`);

--
-- Indexes for table `tbl_profile_family`
--
ALTER TABLE `tbl_profile_family`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_family_user_id` (`user_id`);

--
-- Indexes for table `tbl_profile_reference`
--
ALTER TABLE `tbl_profile_reference`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_reference_user_id` (`user_id`);

--
-- Indexes for table `tbl_profile_template`
--
ALTER TABLE `tbl_profile_template`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_profile_template_user_id` (`user_id`);

--
-- Indexes for table `tbl_profile_work_history`
--
ALTER TABLE `tbl_profile_work_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_work_tenure_user_id` (`user_id`);

--
-- Indexes for table `tbl_project`
--
ALTER TABLE `tbl_project`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_project_type` (`type_id`),
  ADD KEY `fk_project_create_user` (`create_user_id`);

--
-- Indexes for table `tbl_project_agreement`
--
ALTER TABLE `tbl_project_agreement`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_project_agreement_project_id` (`project_id`),
  ADD KEY `fk_project_agreement_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_project_feedback`
--
ALTER TABLE `tbl_project_feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_project_feedback_project` (`project_id`),
  ADD KEY `fk_project_feedback_user` (`create_user_id`);

--
-- Indexes for table `tbl_project_invoice`
--
ALTER TABLE `tbl_project_invoice`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_invoice_create_user` (`create_user_id`),
  ADD KEY `fk_invoice_project` (`project_id`);

--
-- Indexes for table `tbl_project_lead`
--
ALTER TABLE `tbl_project_lead`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_project_lead_create_user_id` (`create_user_id`),
  ADD KEY `fk_project_lead_currency_type_id` (`currency_type_id`);

--
-- Indexes for table `tbl_project_milestone`
--
ALTER TABLE `tbl_project_milestone`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_project_milestone` (`project_id`),
  ADD KEY `fk_project_create_user` (`create_user_id`);

--
-- Indexes for table `tbl_project_platform`
--
ALTER TABLE `tbl_project_platform`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_project_plateform_create_user_id` (`create_user_id`),
  ADD KEY `fk_project_plateform_project_id` (`project_id`);

--
-- Indexes for table `tbl_project_projection`
--
ALTER TABLE `tbl_project_projection`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_project_projection_currency_id` (`currency_id`),
  ADD KEY `fk_project_projection_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_project_skill`
--
ALTER TABLE `tbl_project_skill`
  ADD PRIMARY KEY (`project_id`,`skill_id`),
  ADD KEY `fk_project_skill_skill` (`skill_id`),
  ADD KEY `fk_project_skill_project` (`project_id`);

--
-- Indexes for table `tbl_project_status`
--
ALTER TABLE `tbl_project_status`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_project_status_project` (`project_id`);

--
-- Indexes for table `tbl_project_team`
--
ALTER TABLE `tbl_project_team`
  ADD PRIMARY KEY (`project_id`,`user_id`),
  ADD KEY `fk_team_project` (`project_id`),
  ADD KEY `fk_team_user` (`user_id`);

--
-- Indexes for table `tbl_project_type`
--
ALTER TABLE `tbl_project_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_quick_link`
--
ALTER TABLE `tbl_quick_link`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_quick_link_create_user` (`create_user_id`);

--
-- Indexes for table `tbl_release_sheet`
--
ALTER TABLE `tbl_release_sheet`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_release_sheet_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_release_sheet_item`
--
ALTER TABLE `tbl_release_sheet_item`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_release_sheet_item_project_id` (`project_id`),
  ADD KEY `fk_release_sheet_item_release_sheet_id` (`release_sheet_id`);

--
-- Indexes for table `tbl_review_feedback`
--
ALTER TABLE `tbl_review_feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_review_feedback_goal_id` (`goal_id`),
  ADD KEY `fk_review_feedback_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_review_goal`
--
ALTER TABLE `tbl_review_goal`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_review_goal_user_id` (`user_id`),
  ADD KEY `fk_review_goal_manager_id` (`manager_id`),
  ADD KEY `fk_review_goal_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_review_self`
--
ALTER TABLE `tbl_review_self`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_review_self_goal_id` (`goal_id`),
  ADD KEY `fk_review_self_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_salary`
--
ALTER TABLE `tbl_salary`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_salary_designation_id` (`designation_id`),
  ADD KEY `fk_salary_user_id` (`user_id`),
  ADD KEY `fk_salary_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_security`
--
ALTER TABLE `tbl_security`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_security_user_id` (`user_id`);

--
-- Indexes for table `tbl_server`
--
ALTER TABLE `tbl_server`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_server_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_setting`
--
ALTER TABLE `tbl_setting`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user_setting_user` (`create_user_id`);

--
-- Indexes for table `tbl_shadow`
--
ALTER TABLE `tbl_shadow`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_skill`
--
ALTER TABLE `tbl_skill`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_skill_type_id` (`type_id`),
  ADD KEY `fk_skill_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_skill_type`
--
ALTER TABLE `tbl_skill_type`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_skill_type_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_task`
--
ALTER TABLE `tbl_task`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_task_project` (`project_id`),
  ADD KEY `fk_task_type` (`type_id`),
  ADD KEY `fk_task_create_user` (`create_user_id`);

--
-- Indexes for table `tbl_task_link`
--
ALTER TABLE `tbl_task_link`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_task_history_task` (`task_id`),
  ADD KEY `fk_task_history_linked_task` (`link_task_id`);

--
-- Indexes for table `tbl_template`
--
ALTER TABLE `tbl_template`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_template_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_test_case`
--
ALTER TABLE `tbl_test_case`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_test_case_module` (`type_id`),
  ADD KEY `fk_test_case_create_user` (`create_user_id`);

--
-- Indexes for table `tbl_test_case_type`
--
ALTER TABLE `tbl_test_case_type`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_test_case_type_create_user` (`create_user_id`);

--
-- Indexes for table `tbl_test_device`
--
ALTER TABLE `tbl_test_device`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_test_device_create_user` (`create_user_id`);

--
-- Indexes for table `tbl_test_module`
--
ALTER TABLE `tbl_test_module`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_test_module_create_user` (`create_user_id`);

--
-- Indexes for table `tbl_test_plan`
--
ALTER TABLE `tbl_test_plan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_test_plan_create_user` (`create_user_id`);

--
-- Indexes for table `tbl_test_request`
--
ALTER TABLE `tbl_test_request`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_test_plan_request` (`test_plan_id`(255)),
  ADD KEY `fk_test_type` (`type_id`),
  ADD KEY `fk_test_create_user` (`create_user_id`);

--
-- Indexes for table `tbl_test_result`
--
ALTER TABLE `tbl_test_result`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_test_result_case` (`test_case_id`),
  ADD KEY `fk_test_result_user` (`create_user_id`);

--
-- Indexes for table `tbl_test_type`
--
ALTER TABLE `tbl_test_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_ticket`
--
ALTER TABLE `tbl_ticket`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_ticket_assign_to_id` (`assign_to_id`),
  ADD KEY `fk_ticket_create_user` (`create_user_id`),
  ADD KEY `fk_ticket_type_id` (`type_id`) COMMENT 'Ticket type ';

--
-- Indexes for table `tbl_ticket_type`
--
ALTER TABLE `tbl_ticket_type`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_ticket_type_create_user` (`create_user_id`);

--
-- Indexes for table `tbl_timer`
--
ALTER TABLE `tbl_timer`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_timer_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_training`
--
ALTER TABLE `tbl_training`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_training_department_id` (`department_id`),
  ADD KEY `fk_training_trainer_id` (`trainer_id`),
  ADD KEY `fk_training_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_training_feedback`
--
ALTER TABLE `tbl_training_feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_training_feedback_training_id` (`training_id`),
  ADD KEY `fk_training_feedback_user_id` (`user_id`),
  ADD KEY `fk_training_feedback_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user_role` (`role_id`);

--
-- Indexes for table `tbl_user_email`
--
ALTER TABLE `tbl_user_email`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_user_exit`
--
ALTER TABLE `tbl_user_exit`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user_exit_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_user_fitness`
--
ALTER TABLE `tbl_user_fitness`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user_fitness_user_id` (`user_id`),
  ADD KEY `fk_user_fitness_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_user_like`
--
ALTER TABLE `tbl_user_like`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_like_create_user` (`create_user_id`);

--
-- Indexes for table `tbl_user_rating`
--
ALTER TABLE `tbl_user_rating`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user_rating_user` (`user_id`);

--
-- Indexes for table `tbl_user_role`
--
ALTER TABLE `tbl_user_role`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_user_skill`
--
ALTER TABLE `tbl_user_skill`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user_skill_skill_id` (`skill_id`),
  ADD KEY `fk_user_skill_user_id` (`user_id`),
  ADD KEY `fk_user_skill_type_id` (`type_id`),
  ADD KEY `fk_user_skill_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_user_status`
--
ALTER TABLE `tbl_user_status`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_vacancy`
--
ALTER TABLE `tbl_vacancy`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_vacancy_type_id` (`type_id`),
  ADD KEY `fk_vacancy_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_vendor`
--
ALTER TABLE `tbl_vendor`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_vendor_create_user_id` (`create_user_id`);

--
-- Indexes for table `tbl_warning`
--
ALTER TABLE `tbl_warning`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_warning_user_id` (`user_id`),
  ADD KEY `fk_warning_create_user_id` (`create_user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_access_card`
--
ALTER TABLE `tbl_access_card`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_achievement`
--
ALTER TABLE `tbl_achievement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_announcement`
--
ALTER TABLE `tbl_announcement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_appraisal`
--
ALTER TABLE `tbl_appraisal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_appraisal_question`
--
ALTER TABLE `tbl_appraisal_question`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_appraisal_question_header`
--
ALTER TABLE `tbl_appraisal_question_header`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_appraisal_question_response`
--
ALTER TABLE `tbl_appraisal_question_response`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_asset`
--
ALTER TABLE `tbl_asset`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_asset_assignment`
--
ALTER TABLE `tbl_asset_assignment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_asset_type`
--
ALTER TABLE `tbl_asset_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_attendance`
--
ALTER TABLE `tbl_attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_attendance_event`
--
ALTER TABLE `tbl_attendance_event`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_award_type`
--
ALTER TABLE `tbl_award_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_brand`
--
ALTER TABLE `tbl_brand`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_calendar`
--
ALTER TABLE `tbl_calendar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_cheque`
--
ALTER TABLE `tbl_cheque`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_client`
--
ALTER TABLE `tbl_client`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_client_feedback`
--
ALTER TABLE `tbl_client_feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_client_status`
--
ALTER TABLE `tbl_client_status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_comment`
--
ALTER TABLE `tbl_comment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_commit`
--
ALTER TABLE `tbl_commit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_company`
--
ALTER TABLE `tbl_company`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_company_bank`
--
ALTER TABLE `tbl_company_bank`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_company_profile`
--
ALTER TABLE `tbl_company_profile`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_country`
--
ALTER TABLE `tbl_country`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_cover_letter`
--
ALTER TABLE `tbl_cover_letter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_currency`
--
ALTER TABLE `tbl_currency`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_department`
--
ALTER TABLE `tbl_department`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_designation`
--
ALTER TABLE `tbl_designation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_diagram`
--
ALTER TABLE `tbl_diagram`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_document`
--
ALTER TABLE `tbl_document`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_document_type`
--
ALTER TABLE `tbl_document_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_email`
--
ALTER TABLE `tbl_email`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_event`
--
ALTER TABLE `tbl_event`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_event_type`
--
ALTER TABLE `tbl_event_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_expense`
--
ALTER TABLE `tbl_expense`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_expense_type`
--
ALTER TABLE `tbl_expense_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_feed`
--
ALTER TABLE `tbl_feed`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_file`
--
ALTER TABLE `tbl_file`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_gitlab`
--
ALTER TABLE `tbl_gitlab`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_group`
--
ALTER TABLE `tbl_group`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_holiday`
--
ALTER TABLE `tbl_holiday`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_hr_letter`
--
ALTER TABLE `tbl_hr_letter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_interview`
--
ALTER TABLE `tbl_interview`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_inventory`
--
ALTER TABLE `tbl_inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_inventory_history`
--
ALTER TABLE `tbl_inventory_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_inventory_order`
--
ALTER TABLE `tbl_inventory_order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_job_offer`
--
ALTER TABLE `tbl_job_offer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_leave_application`
--
ALTER TABLE `tbl_leave_application`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_login_history`
--
ALTER TABLE `tbl_login_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_message`
--
ALTER TABLE `tbl_message`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_monthly_user_feedback`
--
ALTER TABLE `tbl_monthly_user_feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_page`
--
ALTER TABLE `tbl_page`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_password_manager`
--
ALTER TABLE `tbl_password_manager`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_payroll_esi`
--
ALTER TABLE `tbl_payroll_esi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_payroll_item`
--
ALTER TABLE `tbl_payroll_item`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_payroll_pf`
--
ALTER TABLE `tbl_payroll_pf`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_payroll_salary`
--
ALTER TABLE `tbl_payroll_salary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_payroll_setting`
--
ALTER TABLE `tbl_payroll_setting`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_payroll_transfer`
--
ALTER TABLE `tbl_payroll_transfer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_payroll_transfer_item`
--
ALTER TABLE `tbl_payroll_transfer_item`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_poll`
--
ALTER TABLE `tbl_poll`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_poll_response`
--
ALTER TABLE `tbl_poll_response`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_profile`
--
ALTER TABLE `tbl_profile`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_profile_address`
--
ALTER TABLE `tbl_profile_address`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_profile_attribute`
--
ALTER TABLE `tbl_profile_attribute`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_profile_bank_details`
--
ALTER TABLE `tbl_profile_bank_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_profile_details`
--
ALTER TABLE `tbl_profile_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_profile_education`
--
ALTER TABLE `tbl_profile_education`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_profile_family`
--
ALTER TABLE `tbl_profile_family`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_profile_reference`
--
ALTER TABLE `tbl_profile_reference`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_profile_template`
--
ALTER TABLE `tbl_profile_template`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_profile_work_history`
--
ALTER TABLE `tbl_profile_work_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_project`
--
ALTER TABLE `tbl_project`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_project_agreement`
--
ALTER TABLE `tbl_project_agreement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_project_feedback`
--
ALTER TABLE `tbl_project_feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_project_invoice`
--
ALTER TABLE `tbl_project_invoice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_project_lead`
--
ALTER TABLE `tbl_project_lead`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_project_milestone`
--
ALTER TABLE `tbl_project_milestone`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_project_platform`
--
ALTER TABLE `tbl_project_platform`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_project_projection`
--
ALTER TABLE `tbl_project_projection`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_project_status`
--
ALTER TABLE `tbl_project_status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_project_type`
--
ALTER TABLE `tbl_project_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_quick_link`
--
ALTER TABLE `tbl_quick_link`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_release_sheet`
--
ALTER TABLE `tbl_release_sheet`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_release_sheet_item`
--
ALTER TABLE `tbl_release_sheet_item`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_review_feedback`
--
ALTER TABLE `tbl_review_feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_review_goal`
--
ALTER TABLE `tbl_review_goal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_review_self`
--
ALTER TABLE `tbl_review_self`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_salary`
--
ALTER TABLE `tbl_salary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_security`
--
ALTER TABLE `tbl_security`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_server`
--
ALTER TABLE `tbl_server`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_setting`
--
ALTER TABLE `tbl_setting`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_shadow`
--
ALTER TABLE `tbl_shadow`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_skill`
--
ALTER TABLE `tbl_skill`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_skill_type`
--
ALTER TABLE `tbl_skill_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_task`
--
ALTER TABLE `tbl_task`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_task_link`
--
ALTER TABLE `tbl_task_link`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_template`
--
ALTER TABLE `tbl_template`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_test_case`
--
ALTER TABLE `tbl_test_case`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_test_case_type`
--
ALTER TABLE `tbl_test_case_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_test_device`
--
ALTER TABLE `tbl_test_device`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_test_module`
--
ALTER TABLE `tbl_test_module`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_test_plan`
--
ALTER TABLE `tbl_test_plan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_test_request`
--
ALTER TABLE `tbl_test_request`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_test_result`
--
ALTER TABLE `tbl_test_result`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_test_type`
--
ALTER TABLE `tbl_test_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_ticket`
--
ALTER TABLE `tbl_ticket`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_ticket_type`
--
ALTER TABLE `tbl_ticket_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_timer`
--
ALTER TABLE `tbl_timer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_training`
--
ALTER TABLE `tbl_training`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_training_feedback`
--
ALTER TABLE `tbl_training_feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_user_email`
--
ALTER TABLE `tbl_user_email`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_user_exit`
--
ALTER TABLE `tbl_user_exit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_user_fitness`
--
ALTER TABLE `tbl_user_fitness`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_user_like`
--
ALTER TABLE `tbl_user_like`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_user_rating`
--
ALTER TABLE `tbl_user_rating`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_user_role`
--
ALTER TABLE `tbl_user_role`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_user_skill`
--
ALTER TABLE `tbl_user_skill`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_user_status`
--
ALTER TABLE `tbl_user_status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_vacancy`
--
ALTER TABLE `tbl_vacancy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_vendor`
--
ALTER TABLE `tbl_vendor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_warning`
--
ALTER TABLE `tbl_warning`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_access_card`
--
ALTER TABLE `tbl_access_card`
  ADD CONSTRAINT `fk_user_access_card_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_achievement`
--
ALTER TABLE `tbl_achievement`
  ADD CONSTRAINT `fk_achievement_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_achievement_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_award_type` (`id`),
  ADD CONSTRAINT `fk_achievement_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_announcement`
--
ALTER TABLE `tbl_announcement`
  ADD CONSTRAINT `fk_announcement_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_asset`
--
ALTER TABLE `tbl_asset`
  ADD CONSTRAINT `fk_inventory_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_asset_type` (`id`),
  ADD CONSTRAINT `fk_inventory_user_id` FOREIGN KEY (`assigned_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_attendance_event`
--
ALTER TABLE `tbl_attendance_event`
  ADD CONSTRAINT `fk_attendance_event_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_award_type`
--
ALTER TABLE `tbl_award_type`
  ADD CONSTRAINT `fk_award_type_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_brand`
--
ALTER TABLE `tbl_brand`
  ADD CONSTRAINT `fk_brand_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_calendar`
--
ALTER TABLE `tbl_calendar`
  ADD CONSTRAINT `fk_calendar_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_cheque`
--
ALTER TABLE `tbl_cheque`
  ADD CONSTRAINT `fk_cheque_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_cheque_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_client`
--
ALTER TABLE `tbl_client`
  ADD CONSTRAINT `fk_client_info_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_client_feedback`
--
ALTER TABLE `tbl_client_feedback`
  ADD CONSTRAINT `fk_client_feedback_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_client_feedback_project_id` FOREIGN KEY (`project_id`) REFERENCES `tbl_project` (`id`);

--
-- Constraints for table `tbl_client_status`
--
ALTER TABLE `tbl_client_status`
  ADD CONSTRAINT `fk_client_status_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_commit`
--
ALTER TABLE `tbl_commit`
  ADD CONSTRAINT `fk_commit_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_company_bank`
--
ALTER TABLE `tbl_company_bank`
  ADD CONSTRAINT `fk_company_bank_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_company_bank_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_company_profile`
--
ALTER TABLE `tbl_company_profile`
  ADD CONSTRAINT `fk_company_profile_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_company_profile_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_cover_letter`
--
ALTER TABLE `tbl_cover_letter`
  ADD CONSTRAINT `fk_cover_letter_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_department`
--
ALTER TABLE `tbl_department`
  ADD CONSTRAINT `fk_department_manager_id` FOREIGN KEY (`manager_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_diagram`
--
ALTER TABLE `tbl_diagram`
  ADD CONSTRAINT `fk_diagram_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_document`
--
ALTER TABLE `tbl_document`
  ADD CONSTRAINT `fk_document_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_document_type` FOREIGN KEY (`type_id`) REFERENCES `tbl_document_type` (`id`);

--
-- Constraints for table `tbl_document_type`
--
ALTER TABLE `tbl_document_type`
  ADD CONSTRAINT `fk_document_type_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_document_user`
--
ALTER TABLE `tbl_document_user`
  ADD CONSTRAINT `fk_document_document` FOREIGN KEY (`document_id`) REFERENCES `tbl_document` (`id`),
  ADD CONSTRAINT `fk_document_user` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_event_type`
--
ALTER TABLE `tbl_event_type`
  ADD CONSTRAINT `FK_event_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_event_user`
--
ALTER TABLE `tbl_event_user`
  ADD CONSTRAINT `fk_event_create_user2` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_event_event` FOREIGN KEY (`event_id`) REFERENCES `tbl_event` (`id`);

--
-- Constraints for table `tbl_expense`
--
ALTER TABLE `tbl_expense`
  ADD CONSTRAINT `fk_expense_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_expense_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_expense_type` (`id`);

--
-- Constraints for table `tbl_expense_type`
--
ALTER TABLE `tbl_expense_type`
  ADD CONSTRAINT `fk_expense_type_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_feed`
--
ALTER TABLE `tbl_feed`
  ADD CONSTRAINT `fk_feed_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_file`
--
ALTER TABLE `tbl_file`
  ADD CONSTRAINT `fk_file_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_gitlab`
--
ALTER TABLE `tbl_gitlab`
  ADD CONSTRAINT `fk_gitlab_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_gitlab_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_project` (`id`);

--
-- Constraints for table `tbl_group`
--
ALTER TABLE `tbl_group`
  ADD CONSTRAINT `fk_group_manager_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_group_user`
--
ALTER TABLE `tbl_group_user`
  ADD CONSTRAINT `fk_group_user_group_id` FOREIGN KEY (`group_id`) REFERENCES `tbl_group` (`id`),
  ADD CONSTRAINT `fk_group_user_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_hr_letter`
--
ALTER TABLE `tbl_hr_letter`
  ADD CONSTRAINT `fk_hr_letter_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_hr_letter_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_interview`
--
ALTER TABLE `tbl_interview`
  ADD CONSTRAINT `fk_interview_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_inventory`
--
ALTER TABLE `tbl_inventory`
  ADD CONSTRAINT `fk_inventory_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_inventory_history`
--
ALTER TABLE `tbl_inventory_history`
  ADD CONSTRAINT `fk_inventory_history_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_inventory_history_inventory_id` FOREIGN KEY (`inventory_id`) REFERENCES `tbl_inventory` (`id`);

--
-- Constraints for table `tbl_inventory_order`
--
ALTER TABLE `tbl_inventory_order`
  ADD CONSTRAINT `fk_inventory_order_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_inventory_order_inventory_id` FOREIGN KEY (`inventory_id`) REFERENCES `tbl_inventory` (`id`),
  ADD CONSTRAINT `fk_inventory_order_vendor_id` FOREIGN KEY (`vendor_id`) REFERENCES `tbl_vendor` (`id`);

--
-- Constraints for table `tbl_job_offer`
--
ALTER TABLE `tbl_job_offer`
  ADD CONSTRAINT `fk_job_offer_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_leave_application`
--
ALTER TABLE `tbl_leave_application`
  ADD CONSTRAINT `fk_leave_request_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_login_history`
--
ALTER TABLE `tbl_login_history`
  ADD CONSTRAINT `fk_login_history_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_message`
--
ALTER TABLE `tbl_message`
  ADD CONSTRAINT `fk_from_id` FOREIGN KEY (`from_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_page`
--
ALTER TABLE `tbl_page`
  ADD CONSTRAINT `FK_page_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_password_manager`
--
ALTER TABLE `tbl_password_manager`
  ADD CONSTRAINT `fk_password_manager_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_payroll_esi`
--
ALTER TABLE `tbl_payroll_esi`
  ADD CONSTRAINT `fk_payroll_esi_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_payroll_esi_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_payroll_item`
--
ALTER TABLE `tbl_payroll_item`
  ADD CONSTRAINT `fk_payroll_item_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_payroll_item_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_payroll_item_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_payroll_pf`
--
ALTER TABLE `tbl_payroll_pf`
  ADD CONSTRAINT `fk_payroll_pf_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_payroll_pf_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_payroll_salary`
--
ALTER TABLE `tbl_payroll_salary`
  ADD CONSTRAINT `fk_payroll_salary_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_payroll_salary_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_payroll_salary_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_payroll_setting`
--
ALTER TABLE `tbl_payroll_setting`
  ADD CONSTRAINT `fk_payroll_setting_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_payroll_transfer`
--
ALTER TABLE `tbl_payroll_transfer`
  ADD CONSTRAINT `fk_payroll_transfer_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  ADD CONSTRAINT `fk_payroll_transfer_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_payroll_transfer_item`
--
ALTER TABLE `tbl_payroll_transfer_item`
  ADD CONSTRAINT `fk_payroll_transfer_item_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_payroll_transfer_item_transfer_id` FOREIGN KEY (`transfer_id`) REFERENCES `tbl_payroll_transfer` (`id`),
  ADD CONSTRAINT `fk_payroll_transfer_item_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_poll`
--
ALTER TABLE `tbl_poll`
  ADD CONSTRAINT `fk1_poll_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_poll_response`
--
ALTER TABLE `tbl_poll_response`
  ADD CONSTRAINT `fk1_poll_response_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk1_poll_response_question_id` FOREIGN KEY (`question_id`) REFERENCES `tbl_poll` (`id`);

--
-- Constraints for table `tbl_profile`
--
ALTER TABLE `tbl_profile`
  ADD CONSTRAINT `fk_profile_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_profile_address`
--
ALTER TABLE `tbl_profile_address`
  ADD CONSTRAINT `fk_profile_address_user` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_profile_bank_details`
--
ALTER TABLE `tbl_profile_bank_details`
  ADD CONSTRAINT `fk_bank_details_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_profile_reference`
--
ALTER TABLE `tbl_profile_reference`
  ADD CONSTRAINT `fk_reference_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_profile_work_history`
--
ALTER TABLE `tbl_profile_work_history`
  ADD CONSTRAINT `fk_work_tenure_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_project_agreement`
--
ALTER TABLE `tbl_project_agreement`
  ADD CONSTRAINT `fk_project_agreement_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_project_agreement_project_id` FOREIGN KEY (`project_id`) REFERENCES `tbl_project` (`id`);

--
-- Constraints for table `tbl_project_feedback`
--
ALTER TABLE `tbl_project_feedback`
  ADD CONSTRAINT `fk_project_feedback_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_project` (`id`),
  ADD CONSTRAINT `fk_project_feedback_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_project_invoice`
--
ALTER TABLE `tbl_project_invoice`
  ADD CONSTRAINT `fk_invoice_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_invoice_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_project` (`id`);

--
-- Constraints for table `tbl_project_lead`
--
ALTER TABLE `tbl_project_lead`
  ADD CONSTRAINT `fk_project_lead_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_project_milestone`
--
ALTER TABLE `tbl_project_milestone`
  ADD CONSTRAINT `fk_project_milestone_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_project_milestone_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_project` (`id`);

--
-- Constraints for table `tbl_project_platform`
--
ALTER TABLE `tbl_project_platform`
  ADD CONSTRAINT `fk_project_plateform_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_project_plateform_project_id` FOREIGN KEY (`project_id`) REFERENCES `tbl_project` (`id`);

--
-- Constraints for table `tbl_project_projection`
--
ALTER TABLE `tbl_project_projection`
  ADD CONSTRAINT `fk_project_projection_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_project_projection_currency_id` FOREIGN KEY (`currency_id`) REFERENCES `tbl_currency` (`id`);

--
-- Constraints for table `tbl_project_status`
--
ALTER TABLE `tbl_project_status`
  ADD CONSTRAINT `fk_project_status_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_project` (`id`);

--
-- Constraints for table `tbl_release_sheet`
--
ALTER TABLE `tbl_release_sheet`
  ADD CONSTRAINT `fk_release_sheet_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_release_sheet_item`
--
ALTER TABLE `tbl_release_sheet_item`
  ADD CONSTRAINT `fk_release_sheet_item_project_id` FOREIGN KEY (`project_id`) REFERENCES `tbl_project` (`id`),
  ADD CONSTRAINT `fk_release_sheet_item_release_sheet_id` FOREIGN KEY (`release_sheet_id`) REFERENCES `tbl_release_sheet` (`id`);

--
-- Constraints for table `tbl_review_feedback`
--
ALTER TABLE `tbl_review_feedback`
  ADD CONSTRAINT `fk_review_feedback_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_review_feedback_goal_id` FOREIGN KEY (`goal_id`) REFERENCES `tbl_review_goal` (`id`);

--
-- Constraints for table `tbl_review_goal`
--
ALTER TABLE `tbl_review_goal`
  ADD CONSTRAINT `fk_review_goal_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_review_goal_manager_id` FOREIGN KEY (`manager_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_review_goal_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_review_self`
--
ALTER TABLE `tbl_review_self`
  ADD CONSTRAINT `fk_review_self_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_review_self_goal_id` FOREIGN KEY (`goal_id`) REFERENCES `tbl_review_goal` (`id`);

--
-- Constraints for table `tbl_salary`
--
ALTER TABLE `tbl_salary`
  ADD CONSTRAINT `fk_salary_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_salary_designation_id` FOREIGN KEY (`designation_id`) REFERENCES `tbl_designation` (`id`),
  ADD CONSTRAINT `fk_salary_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_security`
--
ALTER TABLE `tbl_security`
  ADD CONSTRAINT `fk_security_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_server`
--
ALTER TABLE `tbl_server`
  ADD CONSTRAINT `fk_server_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_skill`
--
ALTER TABLE `tbl_skill`
  ADD CONSTRAINT `fk_skill_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_skill_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_skill_type` (`id`);

--
-- Constraints for table `tbl_skill_type`
--
ALTER TABLE `tbl_skill_type`
  ADD CONSTRAINT `fk_skill_type_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_task`
--
ALTER TABLE `tbl_task`
  ADD CONSTRAINT `tbl_task_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `tbl_project` (`id`),
  ADD CONSTRAINT `tbl_task_ibfk_2` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_task_link`
--
ALTER TABLE `tbl_task_link`
  ADD CONSTRAINT `fk_task_link_task` FOREIGN KEY (`link_task_id`) REFERENCES `tbl_task` (`id`),
  ADD CONSTRAINT `fk_task_task` FOREIGN KEY (`task_id`) REFERENCES `tbl_task` (`id`);

--
-- Constraints for table `tbl_template`
--
ALTER TABLE `tbl_template`
  ADD CONSTRAINT `fk_template_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_test_case`
--
ALTER TABLE `tbl_test_case`
  ADD CONSTRAINT `fk_test_case_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `tbl_test_case_ibfk_1` FOREIGN KEY (`type_id`) REFERENCES `tbl_test_case_type` (`id`);

--
-- Constraints for table `tbl_test_case_type`
--
ALTER TABLE `tbl_test_case_type`
  ADD CONSTRAINT `fk_test_case_type_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_test_device`
--
ALTER TABLE `tbl_test_device`
  ADD CONSTRAINT `fk_test_device_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_test_plan`
--
ALTER TABLE `tbl_test_plan`
  ADD CONSTRAINT `fk_test_plan_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_test_request`
--
ALTER TABLE `tbl_test_request`
  ADD CONSTRAINT `fk_test_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_test_type` FOREIGN KEY (`type_id`) REFERENCES `tbl_test_type` (`id`);

--
-- Constraints for table `tbl_ticket`
--
ALTER TABLE `tbl_ticket`
  ADD CONSTRAINT `fk_ticket_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_ticket_type` (`id`);

--
-- Constraints for table `tbl_ticket_type`
--
ALTER TABLE `tbl_ticket_type`
  ADD CONSTRAINT `tbl_ticket_type_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_timer`
--
ALTER TABLE `tbl_timer`
  ADD CONSTRAINT `fk_timer_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_training`
--
ALTER TABLE `tbl_training`
  ADD CONSTRAINT `fk_training_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_training_department_id` FOREIGN KEY (`department_id`) REFERENCES `tbl_department` (`id`),
  ADD CONSTRAINT `fk_training_trainer_id` FOREIGN KEY (`trainer_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_training_feedback`
--
ALTER TABLE `tbl_training_feedback`
  ADD CONSTRAINT `fk_training_feedback_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_training_feedback_training_id` FOREIGN KEY (`training_id`) REFERENCES `tbl_training` (`id`),
  ADD CONSTRAINT `fk_training_feedback_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_user_exit`
--
ALTER TABLE `tbl_user_exit`
  ADD CONSTRAINT `fk_user_exit_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_user_fitness`
--
ALTER TABLE `tbl_user_fitness`
  ADD CONSTRAINT `fk_user_fitness_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_user_fitness_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_user_skill`
--
ALTER TABLE `tbl_user_skill`
  ADD CONSTRAINT `fk_user_skill_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_user_skill_skill_id` FOREIGN KEY (`skill_id`) REFERENCES `tbl_skill` (`id`),
  ADD CONSTRAINT `fk_user_skill_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_skill_type` (`id`),
  ADD CONSTRAINT `fk_user_skill_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_vacancy`
--
ALTER TABLE `tbl_vacancy`
  ADD CONSTRAINT `fk_vacancy_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_vacancy_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_department` (`id`);

--
-- Constraints for table `tbl_vendor`
--
ALTER TABLE `tbl_vendor`
  ADD CONSTRAINT `fk_vendor_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`);

--
-- Constraints for table `tbl_warning`
--
ALTER TABLE `tbl_warning`
  ADD CONSTRAINT `fk_warning_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  ADD CONSTRAINT `fk_warning_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
