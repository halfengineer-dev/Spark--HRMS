-- -------------------------------------------
SET AUTOCOMMIT=0;
START TRANSACTION;
SET SQL_QUOTE_SHOW_CREATE = 1;
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;

-- -------------------------------------------
-- TABLE `tbl_helpdesk_ticket_type`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_helpdesk_type`;
CREATE TABLE IF NOT EXISTS `tbl_helpdesk_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `manager_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  KEY `fk_helpdesk_type_created_by_id` (`created_by_id`),
  KEY `fk_helpdesk_type_manager_id` (`manager_id`),
  CONSTRAINT `fk_helpdesk_type_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_helpdesk_type_manager_id` FOREIGN KEY (`manager_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_helpdesk_ticket_type`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_helpdesk_ticket_type`;
CREATE TABLE IF NOT EXISTS `tbl_helpdesk_ticket_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  KEY `fk_helpdesk_type_id` (`type_id`),
  KEY `fk_helpdesk_ticket_type_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_helpdesk_ticket_type_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_helpdesk_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_helpdesk_type` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_helpdesk_ticket`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_helpdesk_ticket`;
CREATE TABLE IF NOT EXISTS `tbl_helpdesk_ticket` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `helpdesk_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `conclusion` varchar(256) COLLATE utf8_unicode_ci DEFAULT NULL,
  `priority_id` int(11) NOT NULL DEFAULT '0',
  `planned_start_date` datetime DEFAULT NULL,
  `planned_end_date` datetime DEFAULT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `estimated_time` int(11) NOT NULL,
  `actual_time` int(11) DEFAULT NULL,
  `created_on` datetime NOT NULL,
  `assign_to_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  KEY `fk_helpdesk_ticket_helpdesk_id` (`helpdesk_id`),
  KEY `fk_helpdesk_ticket_type_id` (`type_id`),
  KEY `fk_helpdesk_ticket_create_user_id` (`created_by_id`),
  KEY `fk_helpdesk_ticket_assign_to_id` (`assign_to_id`),
  CONSTRAINT `fk_helpdesk_ticket_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_helpdesk_ticket_type` (`id`),
  CONSTRAINT `fk_helpdesk_ticket_helpdesk_id` FOREIGN KEY (`helpdesk_id`) REFERENCES `tbl_helpdesk_type` (`id`),
  CONSTRAINT `fk_helpdesk_ticket_create_user_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_helpdesk_ticket_assign_to_id` FOREIGN KEY (`assign_to_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_helpdesk_permission`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_helpdesk_permission`;
CREATE TABLE IF NOT EXISTS `tbl_helpdesk_permission` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `helpdesk_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `conclusion` varchar(256) COLLATE utf8_unicode_ci DEFAULT NULL,
  `priority_id` int(11) NOT NULL DEFAULT '0',
  `planned_start_date` datetime DEFAULT NULL,
  `planned_end_date` datetime DEFAULT NULL,
  `start_date` datetime DEFAULT NULL,
  `actual_time` int(11) DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `expired_date` datetime DEFAULT NULL,
  `created_on` datetime DEFAULT NULL,
  `assign_to_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  KEY `fk_helpdesk_permission_helpdesk_id` (`helpdesk_id`),
  KEY `fk_helpdesk_permission_type_id` (`type_id`),
  KEY `fk_helpdesk_permission_create_user_id` (`created_by_id`),
  KEY `fk_helpdesk_permission_assign_to_id` (`assign_to_id`),
  CONSTRAINT `fk_helpdesk_permission_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_helpdesk_ticket_type` (`id`),
  CONSTRAINT `fk_helpdesk_permission_helpdesk_id` FOREIGN KEY (`helpdesk_id`) REFERENCES `tbl_helpdesk_type` (`id`),
  CONSTRAINT `fk_helpdesk_permission_create_user_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_helpdesk_permission_assign_to_id` FOREIGN KEY (`assign_to_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_helpdesk_timer`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_helpdesk_timer`;
CREATE TABLE IF NOT EXISTS `tbl_helpdesk_timer` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `work_time` int(11) NOT NULL,
  `helpdesk_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `stopped_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`helpdesk_id`),
  INDEX(`created_by_id`),
  INDEX(`work_time`),
  KEY `fk_helpdesk_timer_ticket` (`helpdesk_id`),
  CONSTRAINT `fk_helpdesk_timer_ticket` FOREIGN KEY (`helpdesk_id`) REFERENCES `tbl_helpdesk_ticket` (`id`),
  KEY `fk_helpdesk_timer_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_helpdesk_timer_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
COMMIT;
