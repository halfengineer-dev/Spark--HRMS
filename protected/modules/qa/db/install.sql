SET AUTOCOMMIT=0;
START TRANSACTION;
SET SQL_QUOTE_SHOW_CREATE = 1;
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;

-- -------------------------------------------
-- TABLE `tbl_qa_type`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_qa_type`;
CREATE TABLE IF NOT EXISTS `tbl_qa_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state_id` int(11) NOT NULL,
  `created_on` datetime DEFAULT NULL,  
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`state_id`),
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_qa_test_case`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_qa_test_case`;
CREATE TABLE IF NOT EXISTS `tbl_qa_test_case` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `expected_result` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `priority_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `platform_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_by_id` int(11) DEFAULT NULL,
  `created_on` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`state_id`),
  INDEX(`platform_id`),
  INDEX(`priority_id`),
  KEY `fk_qa_test_case_type_id` (`type_id`),
  KEY `fk_qa_test_case_create_user` (`created_by_id`),
  CONSTRAINT `fk_qa_test_case_create_user` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_qa_test_case_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_qa_test_case_type` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_qa_test_case_type`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_qa_test_case_type`;
CREATE TABLE IF NOT EXISTS `tbl_qa_test_case_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`state_id`),
  KEY `fk_qa_test_case_type_create_user` (`created_by_id`),
  CONSTRAINT `fk_qa_test_case_type_create_user` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_qa_test_device`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_qa_device`;
CREATE TABLE IF NOT EXISTS `tbl_qa_device` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `platform_id` int(11) NOT NULL,
  `version` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`state_id`),
  INDEX(`platform_id`),
  KEY `fk_qa_device_create_user` (`created_by_id`),
  CONSTRAINT `fk_qa_device_create_user` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_qa_module`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_qa_module`;
CREATE TABLE IF NOT EXISTS `tbl_qa_module` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_by_id` int(11) DEFAULT NULL,
  `created_on` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`state_id`),
  KEY `fk_qa_module_create_user` (`created_by_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_qa_test_plan`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_qa_test_plan`;
CREATE TABLE IF NOT EXISTS `tbl_qa_test_plan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `platform_id` int(11) NOT NULL,
  `test_case_type_id` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_by_id` int(11) DEFAULT NULL,
  `created_on` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`platform_id`),
  INDEX(`state_id`),
  KEY `fk_qa_test_plan_create_user` (`created_by_id`),
  CONSTRAINT `fk_qa_test_plan_create_user` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_qa_request`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_qa_request`;
CREATE TABLE IF NOT EXISTS `tbl_qa_request` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `build_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `build_access` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `platform_id` int(11) NOT NULL,
  `test_plan_id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '4',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `priority_id` int(11) NOT NULL DEFAULT '0',
  `progress_id` int(11) NOT NULL DEFAULT '0',
  `check_date` datetime DEFAULT NULL,
  `planned_start_date` datetime DEFAULT NULL,
  `planned_end_date` datetime DEFAULT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `estimated_time` int(11) NOT NULL,
  `actual_time` int(11) NOT NULL,
  `result` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_on` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  `assign_to_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`project_id`),
  INDEX(`state_id`),
  INDEX(`assign_to_id`),
  KEY `fk_qa_request_test_plan` (`test_plan_id`),
  KEY `fk_qa_request_test_type` (`type_id`),
  KEY `fk_qa_request_test_create_user` (`created_by_id`),
  CONSTRAINT `fk_qa_request_test_plan` FOREIGN KEY (`test_plan_id`) REFERENCES `tbl_qa_test_plan` (`id`),
  CONSTRAINT `fk_qa_request_test_type` FOREIGN KEY (`type_id`) REFERENCES `tbl_qa_type` (`id`),
  CONSTRAINT `fk_qa_request_test_create_user` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_qa_result`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_qa_result`;
CREATE TABLE IF NOT EXISTS `tbl_qa_result` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `state_id` int(11) NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `image_file` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `test_request_id` int(11) NOT NULL,
  `test_case_id` int(11) NOT NULL,
  `created_by_id` int(11) DEFAULT NULL,
  `created_on` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX(`state_id`),
  INDEX(`test_request_id`),
  KEY `fk_qa_result_case` (`test_case_id`),
  KEY `fk_qa_result_user` (`created_by_id`),

  CONSTRAINT `fk_qa_result_case` FOREIGN KEY (`test_case_id`) REFERENCES `tbl_qa_test_case` (`id`),
  CONSTRAINT `fk_qa_result_user` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_qa_timer`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_qa_timer`;
CREATE TABLE IF NOT EXISTS `tbl_qa_timer` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `work_time` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `stopped_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
 INDEX(`state_id`),
 INDEX(`request_id`),
  KEY `fk_qa_timer_request` (`request_id`),
  CONSTRAINT `fk_qa_timer_request` FOREIGN KEY (`request_id`) REFERENCES `tbl_qa_request` (`id`),
  KEY `fk_qa_timer_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_qa_timer_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_qa_issue`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_qa_issue`;
CREATE TABLE IF NOT EXISTS `tbl_qa_issue` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `priority_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `frequency` int(11) NOT NULL DEFAULT '0',
  `url` varchar(255) DEFAULT NULL,
  `steps_to_reproduce` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state_id` int(11) NOT NULL,
  `test_request_id` int(11) NOT NULL,
  `created_by_id` int(11) DEFAULT NULL,
  `created_on` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX(`state_id`),
  INDEX(`test_request_id`),
  KEY `fk_qa_issue_request` (`test_request_id`),
  KEY `fk_qa_issue_user` (`created_by_id`),

  CONSTRAINT `fk_qa_issue_request` FOREIGN KEY (`test_request_id`) REFERENCES `tbl_qa_request` (`id`),
  CONSTRAINT `fk_qa_issue_user` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
COMMIT;

