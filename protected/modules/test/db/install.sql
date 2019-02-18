SET AUTOCOMMIT=0;
START TRANSACTION;
SET SQL_QUOTE_SHOW_CREATE = 1;
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;

-- -------------------------------------------
-- TABLE `tbl_test_case`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_test_case`;
CREATE TABLE IF NOT EXISTS `tbl_test_case` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `exepected_result` text COLLATE utf8_unicode_ci NOT NULL,
  `priority` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `platform_id` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) DEFAULT NULL,
  `create_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_test_case_module` (`type_id`),
  KEY `fk_test_case_create_user` (`create_user_id`),
  CONSTRAINT `fk_test_case_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `tbl_test_case_ibfk_1` FOREIGN KEY (`type_id`) REFERENCES `tbl_test_case_type` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_test_case_type`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_test_case_type`;
CREATE TABLE IF NOT EXISTS `tbl_test_case_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_test_case_type_create_user` (`create_user_id`),
  CONSTRAINT `fk_test_case_type_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_test_device`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_test_device`;
CREATE TABLE IF NOT EXISTS `tbl_test_device` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `platform_id` int(11) NOT NULL,
  `version` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_test_device_create_user` (`create_user_id`),
  CONSTRAINT `fk_test_device_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_test_module`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_test_module`;
CREATE TABLE IF NOT EXISTS `tbl_test_module` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) DEFAULT NULL,
  `create_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_test_module_create_user` (`create_user_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_test_plan`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_test_plan`;
CREATE TABLE IF NOT EXISTS `tbl_test_plan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `platform_id` int(11) NOT NULL,
  `test_case_type_id` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) DEFAULT NULL,
  `create_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_test_plan_create_user` (`create_user_id`),
  CONSTRAINT `fk_test_plan_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_test_request`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_test_request`;
CREATE TABLE IF NOT EXISTS `tbl_test_request` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `create_user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_test_plan_request` (`test_plan_id`),
  KEY `fk_test_type` (`type_id`),
  KEY `fk_test_create_user` (`create_user_id`),
  CONSTRAINT `fk_test_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_test_type` FOREIGN KEY (`type_id`) REFERENCES `tbl_test_type` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_test_result`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_test_result`;
CREATE TABLE IF NOT EXISTS `tbl_test_result` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `state_id` int(11) NOT NULL,
  `comment` text COLLATE utf8_unicode_ci,
  `image_file` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `test_request_id` int(11) NOT NULL,
  `test_case_id` int(11) NOT NULL,
  `create_user_id` int(11) DEFAULT NULL,
  `create_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_test_result_case` (`test_case_id`),
  KEY `fk_test_result_user` (`create_user_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_test_type`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_test_type`;
CREATE TABLE IF NOT EXISTS `tbl_test_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
COMMIT;
