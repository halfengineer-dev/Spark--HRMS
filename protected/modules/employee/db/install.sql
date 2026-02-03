SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
-- -------------------------------------------

SET SQL_QUOTE_SHOW_CREATE = 1;
-- -------------------------------------------

-- -------------------------------------------

-- START BACKUP

-- -------------------------------------------

-- -------------------------------------------

-- TABLE `tbl_employee_designation`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_designation`;
CREATE TABLE IF NOT EXISTS `tbl_employee_designation` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `created_by_id` int(11) DEFAULT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `title` (`title`(255)),
  KEY `fk_employee_designation_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_employee_designation_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_employee_profile`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_profile`;
CREATE TABLE IF NOT EXISTS `tbl_employee_profile` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `designation_id` int(11) NOT NULL,
  `job_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `joining_date` date NOT NULL,
  `emp_code` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_no` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `private_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` date NOT NULL,
  `gender_type_id` int(11) NOT NULL,
  `matrial_type_id` int(11) NOT NULL,
  `notice_period_days` int(11) NOT NULL DEFAULT '60',
  `exit_date` date DEFAULT NULL,
  `alternate_contact` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `time_tracking_required` int(11) NOT NULL DEFAULT '1',
  `working_in_night_shift` tinyint(1) DEFAULT '0',
  `working_hours` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `resume_id` int(11) DEFAULT NULL,
  `probation_till` date DEFAULT NULL,
  `probation_completed` date DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `full_name` (`full_name`),
  KEY `fk_employee_profile_designation_id` (`designation_id`),
  KEY `fk_employee_profile_company_id` (`company_id`),
  KEY `fk_employee_profile_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_employee_profile_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  CONSTRAINT `fk_employee_profile_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_profile_designation_id` FOREIGN KEY (`designation_id`) REFERENCES `tbl_employee_designation` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_employee_identity`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_identity`;
CREATE TABLE IF NOT EXISTS `tbl_employee_identity` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `adhaar_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_no` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `passport_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pan_number` varchar(256) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `epf_number` varchar(256) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `esi_number` varchar(256) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `employee_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_employee_identity_employee_id` (`employee_id`),
  KEY `fk_employee_identity_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_employee_identity_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_identity_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_employee_vehicle`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_vehicle`;
CREATE TABLE IF NOT EXISTS `tbl_employee_vehicle` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `title` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vehicle_no` varchar(256) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `company_id` int(11) NOT NULL,
  `parking_slot_id` int(11) NOT NULL DEFAULT '0',
  `is_lock` int(1) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`company_id`),
  KEY `title` (`title`(255)),
  KEY `fk_employee_vehicle_user` (`user_id`),
  KEY `fk_employee_vehicle_created_by_id` (`created_by_id`),
  KEY `fk_employee_vehicle_company_id` (`company_id`),
  CONSTRAINT `fk_employee_vehicle_created_by_id` FOREIGN KEY (`created_by_id`)   REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_vehicle_user` FOREIGN KEY (`user_id`) REFERENCES `tbl_employee_profile` (`id`),
  CONSTRAINT `fk_employee_vehicle_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_employee_health_card`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_health_card`;
CREATE TABLE IF NOT EXISTS `tbl_employee_health_card` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `card` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expiring_on` date DEFAULT NULL,
  `relation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `insured_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `employee_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_employee_health_card_employee_id` (`employee_id`),
  KEY `fk_employee_health_card_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_employee_health_card_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_health_card_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_employee_fitness`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_fitness`;
CREATE TABLE IF NOT EXISTS `tbl_employee_fitness` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `blood_group` int(11) DEFAULT NULL,
  `allergic_to` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sugar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `eyesight_left` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `eyesight_right` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `disability` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `major_illness` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `employee_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_employee_fitness_employee_id` (`employee_id`),
  KEY `fk_employee_fitness_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_employee_fitness_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_fitness_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_employee_address`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_address`;
CREATE TABLE IF NOT EXISTS `tbl_employee_address` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `address1` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address3` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pin_code` int(10) NOT NULL,
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_employee_address_created_by_id` (`created_by_id`),
  KEY `fk_employee_address_employee_id` (`employee_id`),
  CONSTRAINT `fk_employee_address_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_address_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_employee_attributes`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_attributes`;
CREATE TABLE IF NOT EXISTS `tbl_employee_attributes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `activities` varchar(1024) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hobbies` varchar(1024) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `intrests` varchar(1024) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `positive_strenghts` varchar(1024) COLLATE utf8mb4_unicode_ci NOT NULL,
  `negative_strengths` varchar(1024) COLLATE utf8mb4_unicode_ci NOT NULL,
  `achivements` varchar(1024) COLLATE utf8mb4_unicode_ci NOT NULL,
  `goal_in_life` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_employee_attributes_created_by_id` (`created_by_id`),
  KEY `fk_employee_attributes_employee_id` (`employee_id`),
  CONSTRAINT `fk_employee_attributes_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_attributes_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_employee_bank`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_bank`;
CREATE TABLE IF NOT EXISTS `tbl_employee_bank` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `account` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `passbook_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ifsc_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_employee_bank_created_by_id` (`created_by_id`),
  KEY `fk_employee_bank_employee_id` (`employee_id`),
  CONSTRAINT `fk_employee_bank_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_bank_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_employee_education`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_education`;
CREATE TABLE IF NOT EXISTS `tbl_employee_education` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `course` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `institute` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `university` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `marks` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stream` int(11) DEFAULT NULL,
  `remark` text COLLATE utf8mb4_unicode_ci,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_employee_education_created_by_id` (`created_by_id`),
  KEY `fk_employee_education_employee_id` (`employee_id`),
  CONSTRAINT `fk_employee_education_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_education_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_employee_family`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_family`;
CREATE TABLE IF NOT EXISTS `tbl_employee_family` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `relation` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `emergency` tinyint(1) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_employee_family_created_by_id` (`created_by_id`),
  KEY `fk_employee_family_employee_id` (`employee_id`),
  CONSTRAINT `fk_employee_family_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_family_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_employee_reference`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_reference`;
CREATE TABLE IF NOT EXISTS `tbl_employee_reference` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `designation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `relation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_employee_reference_created_by_id` (`created_by_id`),
  KEY `fk_employee_reference_employee_id` (`employee_id`),
  CONSTRAINT `fk_employee_reference_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_reference_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_employee_document`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_document`;
CREATE TABLE IF NOT EXISTS `tbl_employee_document` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `employee_id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_employee_document_created_by_id` (`created_by_id`),
  KEY `fk_employee_document_employee_id` (`employee_id`),
  KEY `fk_employee_document_type_id` (`type_id`),
  KEY `fk_employee_document_company_id` (`company_id`),
  CONSTRAINT `fk_employee_document_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_document_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`),
  CONSTRAINT `fk_employee_document_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_employee_template` (`id`),
  CONSTRAINT `fk_employee_document_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_employee_work_history`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_work_history`;
CREATE TABLE IF NOT EXISTS `tbl_employee_work_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_current_job` tinyint(1) NOT NULL DEFAULT '0',
  `designation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `relieving_type_id` int(11) NOT NULL,
  `salary` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `work_description` text COLLATE utf8mb4_unicode_ci,
  `projects_done` text COLLATE utf8mb4_unicode_ci,
  `leaving_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_employee_work_history_created_by_id` (`created_by_id`),
  KEY `fk_employee_work_history_employee_id` (`employee_id`),
  CONSTRAINT `fk_employee_work_history_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_work_history_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_employee_relieve`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_relieve`;
CREATE TABLE IF NOT EXISTS `tbl_employee_relieve` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `employee_id` int(11) NOT NULL,
  `submit_date` date NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_working_date` date NOT NULL,
  `settlement_date` date NOT NULL,
  `settlement_amount` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `settlement_mode` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference_no` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `clearance_list` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notice_served_days` varchar(8) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `conclusion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `title` (`title`),
  KEY `fk_employee_relieve_created_by_id` (`created_by_id`),
  KEY `fk_employee_relieve_employee_id` (`employee_id`),
  CONSTRAINT `fk_employee_relieve_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_relieve_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_employee_award_type`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_award_type`;
CREATE TABLE IF NOT EXISTS `tbl_employee_award_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `title` (`title`),
  KEY `fk_employee_award_type_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_employee_award_type_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_employee_award`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_award`;
CREATE TABLE IF NOT EXISTS `tbl_employee_award` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `employee_id` int(11) NOT NULL,
  `amount` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `period_id` int(11) NOT NULL DEFAULT '0',
  `remark` text COLLATE utf8mb4_unicode_ci,
  `event_id` int(11) DEFAULT NULL,
  `created_on` datetime NOT NULL,
  `paid_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `title` (`title`(255)),
  KEY `fk_employee_award_employee_id` (`employee_id`),
  KEY `fk_employee_award_created_by_id` (`created_by_id`),
  KEY `fk_employee_award_type_id` (`type_id`),
  CONSTRAINT `fk_employee_award_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_award_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`),
  CONSTRAINT `fk_employee_award_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_employee_award_type` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_employee_warning`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_warning`;
CREATE TABLE IF NOT EXISTS `tbl_employee_warning` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `employee_id` int(11) NOT NULL,
  `end_date` datetime DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `remark` text COLLATE utf8mb4_unicode_ci,
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `title` (`title`(255)),
  KEY `fk_employee_warning_employee_id` (`employee_id`),
  KEY `fk_employee_warning_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_employee_warning_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_warning_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_employee_skill`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_skill`;
CREATE TABLE IF NOT EXISTS `tbl_employee_skill` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `employee_id` int(11) NOT NULL,
  `skill_id` int(11) NOT NULL DEFAULT '0',
  `level_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_employee_skill_employee_id` (`employee_id`),
  KEY `fk_employee_skill_created_by_id` (`created_by_id`),
  KEY `fk_employee_skill_skill_id` (`skill_id`),
  CONSTRAINT `fk_employee_skill_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_skill_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`),
  CONSTRAINT `fk_employee_skill_skill_id` FOREIGN KEY (`skill_id`) REFERENCES `tbl_skill` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_employee_roaster`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_roaster`;
CREATE TABLE IF NOT EXISTS `tbl_employee_roaster` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `start_time` time NOT NULL,
  `lunch_start_time` time NOT NULL,
  `lunch_end_time`time NOT NULL,
  `end_time`time NOT NULL,
  `working_in_night_shift` tinyint(1) DEFAULT '0',
  `time_tracking_required` int(11) NOT NULL DEFAULT '1',
  `working_hours`time NOT NULL,
  `effective_from_date` date DEFAULT NULL,
  `effective_till_date` date DEFAULT NULL,
  `leaves_allowed` int(11) DEFAULT NULL,
  `no_saturday_working` int(11) DEFAULT '0',
  `is_payable` int(11) DEFAULT '0',
  `is_on_site` tinyint(1) DEFAULT '0',
  `is_status_required` tinyint(1) DEFAULT '1',
  `is_attendance_required` tinyint(1) DEFAULT '1',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `manager_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_employee_roaster_user` (`user_id`),
  KEY `fk_employee_roaster_manager` (`manager_id`),
  KEY `fk_employee_roaster_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_employee_roaster_user` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`),
    CONSTRAINT `fk_employee_roaster_manager` FOREIGN KEY (`manager_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_roaster_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



-- -------------------------------------------

-- TABLE `tbl_employee_package`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_package`;
CREATE TABLE IF NOT EXISTS `tbl_employee_package` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ctc` int(11) NOT NULL,
  `basic` int(11) NOT NULL,
  `in_hand` int(11) DEFAULT '0',
  `hra` int(11) DEFAULT '0',
  `others` int(11) DEFAULT '0',
  `conveyance_allowance` int(11) DEFAULT '0',
  `medical` int(11) DEFAULT '0',
  `gross` int(11) DEFAULT '0',
  `pf` int(11) DEFAULT '0',
  `esi` int(11) DEFAULT '0',
  `employer_pf` int(11) DEFAULT '0',
  `employer_esi` int(11) DEFAULT '0',
  `loyalty_bonus` int(11) DEFAULT '0',
  `meal_benefits` int(11) DEFAULT 0,
  `tds` int(11) DEFAULT '0',
  `insurance` int(11) DEFAULT '0',
  `pt` int(11) DEFAULT '0',
  `gratuity` int(11) DEFAULT '0',
  `stipend` int(11) DEFAULT 0,
  `night_shift_allowance` int(11) DEFAULT 0,
  `effective_from_date` date DEFAULT NULL,
  `lock_date` date DEFAULT NULL,
  `next_review_date` date DEFAULT NULL,	
  `state_id` int(11) NOT NULL DEFAULT '1',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `employee_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  `updated_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_employee_package_employee_id` (`employee_id`),
  KEY `fk_employee_package_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_employee_package_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_package_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------

-- TABLE `tbl_employee_template`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_template`;
CREATE TABLE `tbl_employee_template` (
`id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci,
  `company_id` int(11) DEFAULT NULL,
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
 PRIMARY KEY (`id`),
INDEX(`title`),
INDEX(`company_id`),
INDEX(`state_id`),
INDEX(`created_on`),
INDEX(`created_by_id`),
 KEY `fk_employee_template_created_by_id` (`created_by_id`),
 CONSTRAINT `fk_employee_template_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------

-- TABLE `tbl_employee_bond`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_bond`;
CREATE TABLE `tbl_employee_bond` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `amount` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `valid_till` datetime NOT NULL,
  `cheque_no` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `terms` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `document_file` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employee_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT 0,
  `state_id` int(11) NOT NULL DEFAULT 0,
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
 PRIMARY KEY (`id`),
INDEX(`employee_id`),
INDEX(`state_id`),
INDEX(`created_on`),
INDEX(`created_by_id`),
 KEY `fk_employee_bond_employee_id` (`employee_id`),
 KEY `fk_employee_bond_created_by_id` (`created_by_id`),
 CONSTRAINT `fk_employee_bond_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
 CONSTRAINT `fk_employee_bond_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------

-- TABLE `tbl_employee_award_event`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_award_event`;
CREATE TABLE `tbl_employee_award_event` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0', /* Quarterly,Yearly*/
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
 PRIMARY KEY (`id`),
INDEX(`state_id`),
INDEX(`created_on`),
INDEX(`created_by_id`),
 KEY `fk_employee_award_event_created_by_id` (`created_by_id`),
 CONSTRAINT `fk_employee_award_event_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_employee_award_nominee`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_award_nominee`;
CREATE TABLE `tbl_employee_award_nominee` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `event_id` int(11) NOT NULL,
  `award_type_id` int(11) NOT NULL DEFAULT '0',
  `employee_id` int(11) NOT NULL,
  `recommended_by_id` int(11) NOT NULL,
  `attendance` int(11) DEFAULT NULL, /* overall attendance %*/
  `review_rating` int(11) DEFAULT NULL, /* goals rating */
  `overall_rating` int(11) NOT NULL DEFAULT '0', /* calculated rating (attendance + review_rating)*/
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `remark` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
 PRIMARY KEY (`id`),
INDEX(`event_id`),
INDEX(`award_type_id`),
INDEX(`employee_id`),
INDEX(`recommended_by_id`),
INDEX(`state_id`),
INDEX(`created_on`),
INDEX(`created_by_id`),
 KEY `fk_employee_award_nominee_employee_id` (`employee_id`),
 KEY `fk_employee_award_nominee_recommended_by_id` (`recommended_by_id`),
 KEY `fk_employee_award_nominee_event_id` (`event_id`),
 KEY `fk_employee_award_nominee_award_type_id` (`award_type_id`),
 KEY `fk_employee_award_nominee_created_by_id` (`created_by_id`),
 CONSTRAINT `fk_employee_award_nominee_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
 CONSTRAINT `fk_employee_award_nominee_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`),
 CONSTRAINT `fk_employee_award_nominee_recommended_by_id` FOREIGN KEY (`recommended_by_id`) REFERENCES `tbl_employee_profile` (`id`),
 CONSTRAINT `fk_employee_award_nominee_event_id` FOREIGN KEY (`event_id`) REFERENCES `tbl_employee_award_event` (`id`),
 CONSTRAINT `fk_employee_award_nominee_award_type_id` FOREIGN KEY (`award_type_id`) REFERENCES `tbl_employee_award_type` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_employee_bonus`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_bonus`;
CREATE TABLE IF NOT EXISTS `tbl_employee_bonus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `year` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ob_amount` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pb_amount` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_bonus_amount` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `paid_bonus_amount` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `install_amount` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `employee_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_employee_bonus_employee_id` (`employee_id`),
  KEY `fk_employee_bonus_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_employee_bonus_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_bonus_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_employee_gratuity`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_gratuity`;
CREATE TABLE IF NOT EXISTS `tbl_employee_gratuity` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `amount` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `duration` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '1',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `from_date` date DEFAULT NULL,
  `to_date` date DEFAULT NULL,
  `paid_on` date DEFAULT NULL,
  `transaction_no` int(11) DEFAULT NULL,
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_employee_gratuity_employee_id` (`employee_id`),
  KEY `fk_employee_gratuity_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_employee_gratuity_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_gratuity_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------

-- TABLE `tbl_employee_gift_type`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_gift_type`;
CREATE TABLE IF NOT EXISTS `tbl_employee_gift_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `title` (`title`),
  KEY `fk_employee_gift_type_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_employee_gift_type_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- -------------------------------------------

-- TABLE `tbl_employee_gift`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_gift`;
CREATE TABLE IF NOT EXISTS `tbl_employee_gift` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `employee_id` int(11) NOT NULL,
  `date` date DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`state_id`),
  KEY `fk_employee_gift_employee_id` (`employee_id`),
  KEY `fk_employee_gift_created_by_id` (`created_by_id`),
  KEY `fk_employee_gift_type_id` (`type_id`),
  CONSTRAINT `fk_employee_gift_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_gift_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`),
  CONSTRAINT `fk_employee_gift_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_employee_gift_type` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_employee_benefit`
-- -------------------------------------------
  DROP TABLE IF EXISTS `tbl_employee_benefit`;
  CREATE TABLE IF NOT EXISTS `tbl_employee_benefit` (
 `id` int(11) NOT NULL AUTO_INCREMENT,
 `title` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
 `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
 `terms_and_conditions` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
 `validity` int(11) NOT NULL,
 `amount` int(11) DEFAULT NULL,
 `state_id` int(11) NOT NULL DEFAULT '0',
 `type_id`  int(11) NOT NULL DEFAULT '0',
 `created_on` datetime NOT NULL,
 `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_employee_benefit_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_employee_benefit_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_employee_claim`
-- -------------------------------------------
 DROP TABLE IF EXISTS `tbl_employee_claim`;
 CREATE TABLE IF NOT EXISTS `tbl_employee_claim` (
 `id` int(11) NOT NULL AUTO_INCREMENT,
 `title` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
 `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
 `benefit_id` int(11) NOT NULL,
 `date` date DEFAULT NULL,
 `for_date` date DEFAULT NULL,
 `amount` int(11) DEFAULT NULL,
 `user_id` int(11) DEFAULT NULL,
 `state_id` int(11) NOT NULL DEFAULT '0',
 `type_id`  int(11) NOT NULL DEFAULT '0',
 `created_on` datetime NOT NULL,
 `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_employee_claim_created_by_id` (`created_by_id`),
  KEY `fk_employee_claim_benefit_id` (`benefit_id`),
  KEY `fk_employee_claim_user_id` (`user_id`),
  CONSTRAINT `fk_employee_claim_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_claim_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_employee_profile` (`id`),
  CONSTRAINT `fk_employee_claim_benefit_id` FOREIGN KEY (`benefit_id`) REFERENCES `tbl_employee_benefit` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;




-- -------------------------------------------
-- TABLE `tbl_employee_fine`
-- -------------------------------------------
  DROP TABLE IF EXISTS `tbl_employee_fine`;
  CREATE TABLE IF NOT EXISTS `tbl_employee_fine` (
 `id` int(11) NOT NULL AUTO_INCREMENT,
 `title` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
 `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
 `end_time` datetime DEFAULT NULL,
 `amount` int(11) DEFAULT NULL,
 `user_id` int(11) DEFAULT NULL,
 `state_id` int(11) NOT NULL DEFAULT '0',
 `type_id`  int(11) NOT NULL DEFAULT '0',
 `created_on` datetime NOT NULL,
 `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_employee_fine_created_by_id` (`created_by_id`),
  KEY `fk_employee_fine_user_id` (`user_id`),
  CONSTRAINT `fk_employee_fine_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_employee_profile` (`id`),
  CONSTRAINT `fk_employee_fine_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_employee_wfh_request`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_wfh_request`;
CREATE TABLE IF NOT EXISTS `tbl_employee_wfh_request` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `conclusion` varchar(256) COLLATE utf8mb4_unicode_ci,
  `alternate_contact` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id`  int(11) NOT NULL,
  `type_id` int(11) DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `approved_on` datetime DEFAULT NULL,
  `completed_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),	
  KEY `fk_employee_wfh_request_created_by` (`created_by_id`),
  KEY `fk_employee_wfh_request_user_id` (`user_id`),
  CONSTRAINT `fk_employee_wfh_request_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_employee_profile` (`id`),
  CONSTRAINT `fk_employee_wfh_request_created_by` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
 -- -------AutobackUpStart------ -- -------------------------------------------

-- -------------------------------------------

-- END BACKUP

-- -------------------------------------------