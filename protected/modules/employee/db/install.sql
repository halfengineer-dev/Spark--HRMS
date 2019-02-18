-- -------------------------------------------
SET AUTOCOMMIT=0;
START TRANSACTION;
SET SQL_QUOTE_SHOW_CREATE = 1;
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;

-- -------------------------------------------
-- TABLE `tbl_employee_profile`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_profile`;
CREATE TABLE IF NOT EXISTS `tbl_employee_profile` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `adhaar_number` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_profile_user_id` (`user_id`),
  CONSTRAINT `fk_profile_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_employee_address`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_address`;
CREATE TABLE IF NOT EXISTS `tbl_employee_address` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type_id` int(11) NOT NULL,
  `address1` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `address2` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `address3` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `state` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `country` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `pin_code` int(10) NOT NULL,
  `create_time` datetime DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_profile_address_user` (`user_id`),
  CONSTRAINT `fk_profile_address_user` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_employee_attribute`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_attributes`;
CREATE TABLE IF NOT EXISTS `tbl_employee_attributes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `activities` varchar(1024) COLLATE utf8_unicode_ci DEFAULT NULL,
  `hobbies` varchar(1024) COLLATE utf8_unicode_ci DEFAULT NULL,
  `intrests` varchar(1024) COLLATE utf8_unicode_ci DEFAULT NULL,
  `positive_strenghts` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `negative_strengths` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `achivements` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `goal_in_life` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `create_time` datetime DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_user_attribute_user_id` (`user_id`),
  CONSTRAINT `fk_user_attribute_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_employee_bank_detail`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_bank_detail`;
CREATE TABLE IF NOT EXISTS `tbl_employee_bank_detail` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `bank` varchar(256) COLLATE utf8_unicode_ci DEFAULT NULL,
  `bank_account` varchar(256) COLLATE utf8_unicode_ci DEFAULT NULL,
  `passbook_name` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `ifsc_no` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `create_time` datetime DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_bank_detail_user_id` (`user_id`),
  CONSTRAINT `fk_bank_detail_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_employee_detail`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_detail`;
CREATE TABLE IF NOT EXISTS `tbl_employee_detail` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `date_of_birth` date NOT NULL,
  `gender_type_id` int(11) NOT NULL,
  `matrial_state_id` int(11) NOT NULL,
  `contact_no` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `passport_no` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
    `pan_number` varchar(256) COLLATE utf8_unicode_ci DEFAULT NULL,
  `epf_number` varchar(256) COLLATE utf8_unicode_ci DEFAULT NULL,
  `esi_number` varchar(256) COLLATE utf8_unicode_ci DEFAULT NULL,
  `create_time` datetime DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_profile_detail_user_id` (`user_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_employee_education`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_education`;
CREATE TABLE IF NOT EXISTS `tbl_employee_education` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_education_user_id` (`user_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_employee_family`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_family`;
CREATE TABLE IF NOT EXISTS `tbl_employee_family` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `relation` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `contact` varchar(128) COLLATE utf8_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `is_emergency` tinyint(1) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_family_user_id` (`user_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_employee_reference`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_reference`;
CREATE TABLE IF NOT EXISTS `tbl_employee_reference` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `company` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `designation` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `contact` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `relation` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `create_time` datetime DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_reference_user_id` (`user_id`),
  CONSTRAINT `fk_reference_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_employee_template`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_template`;
CREATE TABLE IF NOT EXISTS `tbl_employee_template` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `path_file` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `thumbnail_file` varchar(1024) COLLATE utf8_unicode_ci DEFAULT NULL,
  `create_time` datetime DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_profile_template_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_employee_work_history`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_work_history`;
CREATE TABLE IF NOT EXISTS `tbl_employee_work_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_work_tenure_user_id` (`user_id`),
  CONSTRAINT `fk_work_tenure_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_user_exit`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_exit`;
CREATE TABLE IF NOT EXISTS `tbl_employee_exit` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `create_user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_employee_exit_create_user_id` (`create_user_id`),
  CONSTRAINT `fk_employee_exit_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_employee_fitness`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_fitness`;
CREATE TABLE IF NOT EXISTS `tbl_employee_fitness` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `create_user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_employee_fitness_user_id` (`user_id`),
  KEY `fk_employee_fitness_create_user_id` (`create_user_id`),
  CONSTRAINT `fk_employee_fitness_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_fitness_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;




-- -------------------------------------------
-- TABLE `tbl_employee_warning`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_employee_warning`;
CREATE TABLE IF NOT EXISTS `tbl_employee_warning` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `remark` text COLLATE utf8_unicode_ci,
  `create_time` datetime NOT NULL,
  `user_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_employee_warning_user_id` (`user_id`),
  KEY `fk_employee_warning_create_user_id` (`create_user_id`),
  CONSTRAINT `fk_employee_warning_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_warning_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
COMMIT;