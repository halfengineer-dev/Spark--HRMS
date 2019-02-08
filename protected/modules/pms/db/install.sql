-- -------------------------------------------
SET AUTOCOMMIT=0;
START TRANSACTION;
SET SQL_QUOTE_SHOW_CREATE = 1;
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
-- -------------------------------------------
-- TABLE `tbl_client`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_client`;
CREATE TABLE IF NOT EXISTS `tbl_client` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `create_time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_client_info_create_user` (`create_user_id`),
  CONSTRAINT `fk_client_info_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_client_feedback`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_client_feedback`;
CREATE TABLE IF NOT EXISTS `tbl_client_feedback` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `content` text COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_client_feedback_project_id` (`project_id`),
  KEY `fk_client_feedback_create_user_id` (`create_user_id`),
  CONSTRAINT `fk_client_feedback_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_client_feedback_project_id` FOREIGN KEY (`project_id`) REFERENCES `tbl_project` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_client_status`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_client_status`;
CREATE TABLE IF NOT EXISTS `tbl_client_status` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `project_id` int(11) NOT NULL,
  `content` text COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '1',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_client_status_create_user` (`create_user_id`),
  KEY `fk_client_status_project_id` (`project_id`),
  CONSTRAINT `fk_client_status_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
-- -------------------------------------------
-- TABLE `tbl_company`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_company`;
CREATE TABLE IF NOT EXISTS `tbl_company` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `name` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `logo_file` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) DEFAULT NULL,
  `create_time` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_company_bank`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_company_bank`;
CREATE TABLE IF NOT EXISTS `tbl_company_bank` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `create_user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_company_bank_company_id` (`company_id`),
  KEY `fk_company_bank_create_user_id` (`create_user_id`),
  CONSTRAINT `fk_company_bank_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  CONSTRAINT `fk_company_bank_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_company_profile`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_company_profile`;
CREATE TABLE IF NOT EXISTS `tbl_company_profile` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `create_user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_company_profile_company_id` (`company_id`),
  KEY `fk_company_profile_create_user_id` (`create_user_id`),
  CONSTRAINT `fk_company_profile_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  CONSTRAINT `fk_company_profile_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_country`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_country`;
CREATE TABLE IF NOT EXISTS `tbl_country` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `lat` varchar(255) NOT NULL,
  `lng` varchar(255) NOT NULL,
  `currency` varchar(255) DEFAULT NULL,
  `state_id` int(11) DEFAULT '0',
  `type_id` int(11) DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8;
-- -------------------------------------------
-- TABLE `tbl_currency`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_currency`;
CREATE TABLE IF NOT EXISTS `tbl_currency` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(512) COLLATE utf8_unicode_ci NOT NULL,
  `symbol` varchar(512) COLLATE utf8_unicode_ci NOT NULL,
  `ex_rate` float NOT NULL DEFAULT '1',
  `state_id` int(11) NOT NULL DEFAULT '1',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  `create_user_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_currency_create_user_id` (`create_user_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_project`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_project`;
CREATE TABLE IF NOT EXISTS `tbl_project` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `create_user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_project_type` (`type_id`),
  KEY `fk_project_create_user` (`create_user_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_project_agreement`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_project_agreement`;
CREATE TABLE IF NOT EXISTS `tbl_project_agreement` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `create_time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_project_agreement_project_id` (`project_id`),
  KEY `fk_project_agreement_create_user_id` (`create_user_id`),
  CONSTRAINT `fk_project_agreement_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_project_agreement_project_id` FOREIGN KEY (`project_id`) REFERENCES `tbl_project` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_project_feedback`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_project_feedback`;
CREATE TABLE IF NOT EXISTS `tbl_project_feedback` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `content` text COLLATE utf8_unicode_ci,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_project_feedback_project` (`project_id`),
  KEY `fk_project_feedback_user` (`create_user_id`),
  CONSTRAINT `fk_project_feedback_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_project` (`id`),
  CONSTRAINT `fk_project_feedback_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_project_invoice`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_project_invoice`;
CREATE TABLE IF NOT EXISTS `tbl_project_invoice` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `create_user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_invoice_create_user` (`create_user_id`),
  KEY `fk_invoice_project` (`project_id`),
  CONSTRAINT `fk_invoice_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_invoice_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_project` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_project_lead`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_project_lead`;
CREATE TABLE IF NOT EXISTS `tbl_project_lead` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `update_time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_project_lead_create_user_id` (`create_user_id`),
  KEY `fk_project_lead_currency_type_id` (`currency_type_id`),
  CONSTRAINT `fk_project_lead_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_project_milestone`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_project_milestone`;
CREATE TABLE IF NOT EXISTS `tbl_project_milestone` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `create_user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_project_milestone` (`project_id`),
  KEY `fk_project_create_user` (`create_user_id`),
  CONSTRAINT `fk_project_milestone_create_user` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_project_milestone_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_project` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_project_platform`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_project_platform`;
CREATE TABLE IF NOT EXISTS `tbl_project_platform` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `project_id` int(11) NOT NULL,
  `orientaion_type_id` int(11) DEFAULT '0',
  `screen_type_id` int(11) DEFAULT '0',
  `web_type_id` int(11) DEFAULT '0',
  `repo_url` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) DEFAULT NULL,
  `create_time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_project_plateform_create_user_id` (`create_user_id`),
  KEY `fk_project_plateform_project_id` (`project_id`),
  CONSTRAINT `fk_project_plateform_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_project_plateform_project_id` FOREIGN KEY (`project_id`) REFERENCES `tbl_project` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_project_projection`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_project_projection`;
CREATE TABLE IF NOT EXISTS `tbl_project_projection` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `project` int(11) NOT NULL,
  `income` int(11) NOT NULL,
  `expense` int(11) NOT NULL,
  `currency_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_project_projection_currency_id` (`currency_id`),
  KEY `fk_project_projection_create_user_id` (`create_user_id`),
  CONSTRAINT `fk_project_projection_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_project_projection_currency_id` FOREIGN KEY (`currency_id`) REFERENCES `tbl_currency` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1;

-- -------------------------------------------
-- TABLE `tbl_project_skill`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_project_skill`;
CREATE TABLE IF NOT EXISTS `tbl_project_skill` (
  `project_id` int(11) NOT NULL,
  `skill_id` int(11) NOT NULL,
  PRIMARY KEY (`project_id`,`skill_id`),
  KEY `fk_project_skill_skill` (`skill_id`),
  KEY `fk_project_skill_project` (`project_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_project_status`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_project_status`;
CREATE TABLE IF NOT EXISTS `tbl_project_status` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `create_user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_project_status_project` (`project_id`),
  CONSTRAINT `fk_project_status_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_project` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_project_team`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_project_team`;
CREATE TABLE IF NOT EXISTS `tbl_project_team` (
  `project_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `role_id` int(11) DEFAULT NULL,
  `create_time` datetime DEFAULT NULL,
  `create_user_id` int(11) NOT NULL,
  PRIMARY KEY (`project_id`,`user_id`),
  KEY `fk_team_project` (`project_id`),
  KEY `fk_team_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_project_type`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_project_type`;
CREATE TABLE IF NOT EXISTS `tbl_project_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
-- -------------------------------------------
-- TABLE `tbl_release_sheet`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_release_sheet`;
CREATE TABLE IF NOT EXISTS `tbl_release_sheet` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_release_sheet_create_user_id` (`create_user_id`),
  CONSTRAINT `fk_release_sheet_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_release_sheet_item`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_release_sheet_item`;
CREATE TABLE IF NOT EXISTS `tbl_release_sheet_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `platform_id` int(11) DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `comment` text COLLATE utf8_unicode_ci,
  `release_sheet_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_release_sheet_item_project_id` (`project_id`),
  KEY `fk_release_sheet_item_release_sheet_id` (`release_sheet_id`),
  CONSTRAINT `fk_release_sheet_item_project_id` FOREIGN KEY (`project_id`) REFERENCES `tbl_project` (`id`),
  CONSTRAINT `fk_release_sheet_item_release_sheet_id` FOREIGN KEY (`release_sheet_id`) REFERENCES `tbl_release_sheet` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- -------------------------------------------
-- TABLE `tbl_task`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_task`;
CREATE TABLE IF NOT EXISTS `tbl_task` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `create_user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_task_project` (`project_id`),
  KEY `fk_task_type` (`type_id`),
  KEY `fk_task_create_user` (`create_user_id`),
  CONSTRAINT `tbl_task_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `tbl_project` (`id`),
  CONSTRAINT `tbl_task_ibfk_2` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_task_link`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_task_link`;
CREATE TABLE IF NOT EXISTS `tbl_task_link` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `task_id` int(11) NOT NULL,
  `link_type_id` int(11) NOT NULL,
  `link_task_id` int(11) NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `fk_task_history_task` (`task_id`),
  KEY `fk_task_history_linked_task` (`link_task_id`),
  CONSTRAINT `fk_task_link_task` FOREIGN KEY (`link_task_id`) REFERENCES `tbl_task` (`id`),
  CONSTRAINT `fk_task_task` FOREIGN KEY (`task_id`) REFERENCES `tbl_task` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
-- -------------------------------------------
-- TABLE `tbl_timer`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_timer`;
CREATE TABLE IF NOT EXISTS `tbl_timer` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `work_time` time NOT NULL,
  `start_time` time NOT NULL,
  `stop_time` time DEFAULT NULL,
  `model_type` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `model_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL,
  `update_time` datetime NOT NULL,
  `create_user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_timer_create_user_id` (`create_user_id`),
  CONSTRAINT `fk_timer_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
COMMIT;