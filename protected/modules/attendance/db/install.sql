-- -------------------------------------------

SET SQL_QUOTE_SHOW_CREATE = 1;
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET AUTOCOMMIT=0;
START TRANSACTION;
-- -------------------------------------------
-- TABLE `tbl_access_card`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_attendance_access_card`;
CREATE TABLE IF NOT EXISTS `tbl_attendance_access_card` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL DEFAULT '0',
  `card_id` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `issue_date` date NOT NULL,
  `issue_card` int(11) NOT NULL DEFAULT '0',
  `valid_till` date NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_attendance_access_card_user_id` (`user_id`),
  CONSTRAINT `fk_attendance_access_card_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_attendance_record`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_attendance_record`;
CREATE TABLE IF NOT EXISTS `tbl_attendance_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `day` date DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `work_type_id` int(11) DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `in_time` int(11) DEFAULT NULL ,
  `in_count` int(11) NOT NULL DEFAULT '0',
  `out_time` int(11) DEFAULT NULL ,
  `out_count` int(11) NOT NULL DEFAULT '0',
  `total_time` int(11) DEFAULT NULL ,
  `actual_time` int(11) DEFAULT NULL,
  `roaster_id` int(11) DEFAULT NULL,
  `warning` int(11) DEFAULT NULL,
  `is_verified` int(11) NOT NULL DEFAULT '0',
  `shift_type_id` int(11) NOT NULL DEFAULT '0',
  `is_sick` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX(`state_id`),
  INDEX(`day`),
  INDEX(`work_type_id`),
  KEY `fk_attendance_record_user` (`user_id`),
  KEY `fk_attendance_record_created_by` (`created_by_id`),
  CONSTRAINT `fk_attendance_record_user` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_attendance_record_created_by` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_attendance_event`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_attendance_event`;
CREATE TABLE IF NOT EXISTS `tbl_attendance_event` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `machine_event_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `user_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX(`date`),
  INDEX(`time`),
  INDEX(`machine_event_id`),
  KEY `fk_attendance_event_user` (`user_id`),
  KEY `fk_attendance_event_created_by` (`created_by_id`),
  CONSTRAINT `fk_attendance_event_user` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_attendance_event_created_by` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `tbl_attendance_holiday`;
CREATE TABLE IF NOT EXISTS `tbl_attendance_holiday` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
 `type_id` int(11) NOT NULL DEFAULT '0',
  `day` date NOT NULL,
  `title` varchar(256) NOT NULL,
  `is_working` tinyint(1) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_attendance_holiday_created_by` (`created_by_id`),
  CONSTRAINT `fk_attendance_holiday_created_by` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `tbl_attendance_leave_request`;
CREATE TABLE IF NOT EXISTS `tbl_attendance_leave_request` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `start_date` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `end_date` datetime DEFAULT NULL,
  `is_halfday` tinyint(1) NOT NULL DEFAULT '0',
  `is_shortleave` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
   PRIMARY KEY (`id`),
  KEY `fk_attendance_leave_created_by` (`created_by_id`),
  CONSTRAINT `fk_attendance_leave_created_by` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `tbl_attendance_machine`;
CREATE TABLE IF NOT EXISTS `tbl_attendance_machine` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gate_no` int(11) NOT NULL DEFAULT '0',
  `company_id` int(11) NOT NULL,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unique_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`gate_no`),
  INDEX(`unique_id`),
  INDEX(`created_by_id`),
  KEY `fk_attendance_machine_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_attendance_machine_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
COMMIT;
