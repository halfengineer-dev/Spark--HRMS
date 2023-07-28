-- -------------------------------------------
SET AUTOCOMMIT=0;
START TRANSACTION;
SET SQL_QUOTE_SHOW_CREATE = 1;
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;

-- -------------------------------------------
-- TABLE `tbl_pms_project_type`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_project_type`;
CREATE TABLE IF NOT EXISTS `tbl_pms_project_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  KEY `fk_pms_project_type_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_pms_project_type_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- -------------------------------------------
-- TABLE `tbl_pms_project`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_project`;
CREATE TABLE IF NOT EXISTS `tbl_pms_project` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `client_id` int(11) NOT NULL,
  `is_public` int(11) DEFAULT '0',
  `is_archived` tinyint(1) DEFAULT '0',
  `priority_id` int(11) DEFAULT '1',
  `planned_start_date` date DEFAULT NULL,
  `planned_end_date` date DEFAULT NULL,
  `actual_start_date` datetime DEFAULT NULL,
  `actual_end_date` datetime DEFAULT NULL,
  `conclusion` text COLLATE utf8mb4_unicode_ci,
  `is_lock` int(11) NOT NULL DEFAULT '0',  
  `type_id` int(11) DEFAULT '0',  
  `state_id` int(11) NOT NULL DEFAULT '0',
  `company_id` int(11) NOT NULL DEFAULT '1',
  `progress_id` int(11) DEFAULT NULL,
  `avg_rate` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_time` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lead_id` int(11) DEFAULT NULL,
  `old_project_id` int(11) DEFAULT NULL,  
  `manager_id` int(11) NOT NULL ,
  `git_enabled` tinyint(1) DEFAULT '1',
  `time_tracker_required` tinyint(1) DEFAULT '1',
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`state_id`),
  INDEX(`manager_id`),
  KEY `fk_project_type` (`type_id`),
  KEY `fk_project_create_user` (`created_by_id`),
  CONSTRAINT `fk_pms_project_create_user` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_pms_project_type` FOREIGN KEY (`type_id`) REFERENCES `tbl_pms_project_type` (`id`),
      KEY `fk_pms_project_client_id` (`client_id`),
  CONSTRAINT `fk_pms_project_client_id` FOREIGN KEY (`client_id`) REFERENCES `tbl_pms_client` (`id`),
    KEY `fk_pms_project_company_id` (`company_id`),
  CONSTRAINT `fk_pms_project_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_pms_client`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_client`;
CREATE TABLE IF NOT EXISTS `tbl_pms_client` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_paid` int(11) DEFAULT NULL,
  `phone` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alternate_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `skype_id` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `registration_no` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tax_no` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_time` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rating_id` int(11) DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `company_id` int(11) NOT NULL DEFAULT '1',
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`name`),
  INDEX(`email`),
  INDEX(`country`),
  KEY `fk_pms_client_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_pms_client_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  KEY `fk_pms_client_company_id` (`company_id`),
  CONSTRAINT `fk_pms_client_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_pms_client_feedback`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_client_feedback`;
CREATE TABLE IF NOT EXISTS `tbl_pms_client_feedback` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_client_feedback_project_id` (`project_id`),
  KEY `fk_client_feedback_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_client_feedback_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_client_feedback_project_id` FOREIGN KEY (`project_id`) REFERENCES `tbl_pms_project` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_pms_client_status`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_client_status`;
CREATE TABLE IF NOT EXISTS `tbl_pms_client_status` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `project_id` int(11) NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '1',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`date`),
  KEY `fk_client_status_create_user` (`created_by_id`),
  KEY `fk_client_status_project_id` (`project_id`),
    CONSTRAINT `fk_client_status_project_id` FOREIGN KEY (`project_id`) REFERENCES `tbl_pms_project` (`id`),
  CONSTRAINT `fk_client_status_create_user` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_pms_agreement`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_agreement`;
CREATE TABLE IF NOT EXISTS `tbl_pms_agreement` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `project_id` int(11) DEFAULT NULL,
  `client_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  KEY `fk_pms_agreement_project_id` (`project_id`),
  KEY `fk_pms_agreement_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_pms_agreement_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_pms_agreement_project_id` FOREIGN KEY (`project_id`) REFERENCES `tbl_pms_project` (`id`),
  
  KEY `fk_pms_agreement_client_id` (`client_id`),
  CONSTRAINT `fk_pms_agreement_client_id` FOREIGN KEY (`client_id`) REFERENCES `tbl_pms_client` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------

-- TABLE `tbl_pms_template`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_template`;
CREATE TABLE `tbl_pms_template` (
`id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci,
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`state_id`),
  INDEX(`created_on`),
  INDEX(`created_by_id`),
 KEY `fk_pms_template_created_by_id` (`created_by_id`),
 CONSTRAINT `fk_pms_template_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_pms_invoice`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_invoice`;
CREATE TABLE IF NOT EXISTS `tbl_pms_invoice` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `amount` int(32) NOT NULL,
  `currency_type_id` int(32) NOT NULL DEFAULT '1',
  `gst` int(11) DEFAULT NULL,
  `invoiced_on` date NOT NULL,
  `paid_on` datetime DEFAULT NULL,
  `transaction` varchar(255) DEFAULT NULL,
  `transaction_type_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `description` text COLLATE utf8mb4_unicode_ci,
  `project_id` int(11) NOT NULL,
  `milestone_id` int(11) DEFAULT NULL,
  `client_id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_pms_invoice_create_user` (`created_by_id`),
  KEY `fk_pms_invoice_project` (`project_id`),
  CONSTRAINT `fk_pms_invoice_create_user` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_pms_invoice_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_pms_project` (`id`),
  KEY `fk_pms_invoice_client_id` (`client_id`),
  CONSTRAINT `fk_pms_invoice_client_id` FOREIGN KEY (`client_id`) REFERENCES `tbl_pms_client` (`id`),
  KEY `fk_pms_invoice_company_id` (`company_id`),
  CONSTRAINT `fk_pms_invoice_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_pms_withdrawal`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_withdrawal`;
CREATE TABLE IF NOT EXISTS `tbl_pms_withdrawal` (
  `id` int NOT NULL AUTO_INCREMENT,
  `amount` int(11) NOT NULL,
  `currency_type_id` int(11) NOT NULL DEFAULT '1',
  `transaction` varchar(128) DEFAULT NULL,
  `company_id` int(11) NOT NULL,
  `invoice_id` int(11) DEFAULT NULL,
  `detail` text COLLATE utf8mb4_unicode_ci,
  `converted_on` datetime DEFAULT NULL,
  `payment_link` varchar(255) DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_pms_withdrawal_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_pms_withdrawal_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  KEY `fk_pms_withdrawal_company_id` (`company_id`),
  CONSTRAINT `fk_pms_withdrawal_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_pms_milestone`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_milestone`;
CREATE TABLE IF NOT EXISTS `tbl_pms_milestone` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `project_id` int(11) NOT NULL,
  `code` int(11) NOT NULL,
  `is_extended` int(1) NOT NULL DEFAULT '0',
  `is_funded` tinyint(1) DEFAULT '0',
  `description` text COLLATE utf8mb4_unicode_ci,
  `planned_start_date` date DEFAULT NULL,
  `planned_end_date` date DEFAULT NULL,
  `actual_start_date` datetime DEFAULT NULL,
  `actual_end_date` datetime DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) DEFAULT '0', 
  `estimated_time` int(11) DEFAULT NULL,
  `actual_time` int(11) DEFAULT NULL,
  `currency_type_id` int(11) NOT NULL DEFAULT '1',
  `amount` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  KEY `fk_milestone_project` (`project_id`),
  KEY `fk_milestone_type` (`type_id`),
  KEY `fk_milestone_create_user` (`created_by_id`),
  CONSTRAINT `fk_milestone_create_user` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_milestone_type` FOREIGN KEY (`type_id`) REFERENCES `tbl_pms_project_type` (`id`),
  CONSTRAINT `fk_milestone_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_pms_project` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_pms_platform`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_platform`;
CREATE TABLE IF NOT EXISTS `tbl_pms_platform` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '1',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_pms_platform_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_pms_platform_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_pms_project_platform`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_project_platform`;
CREATE TABLE IF NOT EXISTS `tbl_pms_project_platform` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type_id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `git_node_id` INT NULL ,
  `git_project_id` INT NULL,
  `repo_url` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_by_id` int(11) DEFAULT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_project_plateform_created_by_id` (`created_by_id`),
  KEY `fk_project_plateform_project_id` (`project_id`),
  KEY `fk_project_plateform_type_id` (`type_id`),  
  CONSTRAINT `fk_project_plateform_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_project_plateform_project_id` FOREIGN KEY (`project_id`) REFERENCES `tbl_pms_project` (`id`),
  CONSTRAINT `fk_project_plateform_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_pms_platform` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_pms_project_status`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_project_status`;
CREATE TABLE IF NOT EXISTS `tbl_pms_project_status` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `release_info` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `work_done` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `work_pending` text COLLATE utf8mb4_unicode_ci,
  `work_time` int(11) NOT NULL,
  `rate` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '1',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `project_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_pms_project_status_user` (`created_by_id`),
  CONSTRAINT `fk_pms_project_status_user` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  KEY `fk_project_status_project` (`project_id`),
  CONSTRAINT `fk_project_status_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_pms_project` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_pms_project_team`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_team`;
CREATE TABLE IF NOT EXISTS `tbl_pms_team` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `role_id` int(11) DEFAULT NULL,
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_pms_team_project` (`project_id`),
  KEY `fk_pms_team_user` (`user_id`),
  CONSTRAINT `fk_pms_team_user` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_pms_team_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_pms_project` (`id`) 
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_pms_release_sheet_item`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_release_sheet_item`;
CREATE TABLE IF NOT EXISTS `tbl_pms_release_sheet_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `description` text COLLATE utf8mb4_unicode_ci,
  `project_id` int(11) NOT NULL,
  `milestone_id` int(11) DEFAULT NULL,
  `platform_id` int(11) DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `comment` text COLLATE utf8mb4_unicode_ci,
  `release_date` date NOT NULL,
  `client_date` date NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_release_sheet_item_project_id` (`project_id`),
  KEY `fk_release_sheet_item_create_user` (`created_by_id`),
  CONSTRAINT `fk_release_sheet_item_create_user` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_release_sheet_item_project_id` FOREIGN KEY (`project_id`) REFERENCES `tbl_pms_project` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_pms_task_type`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_task_type`;
CREATE TABLE IF NOT EXISTS `tbl_pms_task_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  KEY `fk_pms_task_type_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_pms_task_type_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_pms_task`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_task`;
CREATE TABLE IF NOT EXISTS `tbl_pms_task` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `project_id` int(11) NOT NULL,
  `git_commit_required` tinyint(1) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `platform_id` int(11) DEFAULT NULL,
  `test_request_id` int(11) DEFAULT NULL,
  `milestone_id` int(11) DEFAULT NULL,
  `duplicate_id` int(11) DEFAULT NULL,
  `conclusion` varchar(256) COLLATE utf8mb4_unicode_ci,
  `priority_id` int(11) NOT NULL DEFAULT '0',
  `planned_start_date` datetime DEFAULT NULL,
  `planned_end_date` datetime DEFAULT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `estimated_time` int(11) NOT NULL,
  `actual_time` int(11) NOT NULL,
  `created_on` datetime DEFAULT NULL,
  `assign_to_id` int(11) NOT NULL,
  `responsible_user_id` int(11) DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`milestone_id`),
  INDEX(`test_request_id`),
  INDEX(`created_on`),
  KEY `fk_pms_task_project` (`project_id`),
  KEY `fk_pms_task_type` (`type_id`),
  KEY `fk_pms_task_create_user` (`created_by_id`),
  KEY `fk_pms_task_assign_to_id` (`assign_to_id`),
  CONSTRAINT `fk_pms_task_type` FOREIGN KEY (`type_id`) REFERENCES `tbl_pms_task_type` (`id`),
  CONSTRAINT `fk_pms_task_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_pms_project` (`id`),
  CONSTRAINT `fk_pms_task_create_user` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_pms_task_assign_to_id` FOREIGN KEY (`assign_to_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_pms_task_link`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_task_link`;
CREATE TABLE IF NOT EXISTS `tbl_pms_task_link` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `task_id` int(11) NOT NULL,
  `link_type_id` int(11) NOT NULL,
  `link_task_id` int(11) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `fk_pms_task_link_task` (`task_id`),
  KEY `fk_pms_task_link_linked_task` (`link_task_id`),
  CONSTRAINT `fk_task_link_task` FOREIGN KEY (`link_task_id`) REFERENCES `tbl_pms_task` (`id`),
  CONSTRAINT `fk_task_task` FOREIGN KEY (`task_id`) REFERENCES `tbl_pms_task` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- -------------------------------------------
-- TABLE `tbl_pms_timer`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_timer`;
CREATE TABLE IF NOT EXISTS `tbl_pms_timer` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `work_time` int(11) NOT NULL,
  `task_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `stopped_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_pms_timer_task` (`task_id`),
  CONSTRAINT `fk_pms_timer_task` FOREIGN KEY (`task_id`) REFERENCES `tbl_pms_task` (`id`),
  KEY `fk_pms_timer_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_pms_timer_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_pms_skill_project`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_skill_project`;
CREATE TABLE IF NOT EXISTS `tbl_pms_skill_project` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `skill_id` int(11) NOT NULL,
  `skill_level` int(11) NOT NULL DEFAULT '5',
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_pms_skill_project_skill` (`skill_id`),
  KEY `fk_pms_skill_project_project` (`project_id`),
  CONSTRAINT `fk_pms_skill_project_skill` FOREIGN KEY (`skill_id`) REFERENCES `tbl_skill` (`id`),
  CONSTRAINT `fk_pms_skill_project_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_pms_project` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_pms_project_report`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_project_report`;
CREATE TABLE IF NOT EXISTS `tbl_pms_project_report` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `learnings` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0', /* Progress, Closure */
  `state_id` int(11) NOT NULL DEFAULT '0',  /* High Risk,Smooth, Warning,Normal,Good,Dispute,Client not-responding,5-star Raring*/
  `show_in_portfolio` tinyint(1) NOT NULL DEFAULT '1',
  `demo_links` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `performance` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `comment` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `next_action` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `current_status_id` int(11) NOT NULL DEFAULT '0', /* Project Performance value  */
  `project_id` int(11) NOT NULL,  
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  KEY `fk_pms_project_report_project` (`project_id`),
  KEY `fk_pms_project_report_create_user` (`created_by_id`),
  CONSTRAINT `fk_pms_project_report_create_user` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_pms_project_report_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_pms_project` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_pms_meeting`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_meeting`;
CREATE TABLE IF NOT EXISTS `tbl_pms_meeting` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `project_id` int(11) NOT NULL,
  `date` datetime NOT NULL,
  `room_id` int(11) NOT NULL,
  `priority_id` int(11) NOT NULL DEFAULT '0',
  `client_id` int(11) DEFAULT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_pms_meeting_project` (`project_id`),
  KEY `fk_pms_meeting_created_by_id` (`created_by_id`),
  KEY `fk_pms_meeting_client_id` (`client_id`),
  CONSTRAINT `fk_pms_meeting_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_pms_meeting_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_pms_project` (`id`),
  CONSTRAINT `fk_pms_meeting_client_id` FOREIGN KEY (`client_id`) REFERENCES `tbl_pms_client` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_pms_project_room`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_project_room`;
CREATE TABLE IF NOT EXISTS `tbl_pms_project_room` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `project_id` int(11) NOT NULL,
  `room_id` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `account` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_pms_project_room_project` (`project_id`),
  KEY `fk_pms_project_room_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_pms_project_room_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_pms_project_room_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_pms_project` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_pms_lead`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_pms_lead`;
CREATE TABLE IF NOT EXISTS `tbl_pms_lead` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `client_id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_pms_lead_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_pms_lead_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  KEY `fk_pms_lead_client_id` (`client_id`),
  CONSTRAINT `fk_pms_lead_client_id` FOREIGN KEY (`client_id`) REFERENCES `tbl_pms_client` (`id`),
  KEY `fk_pms_lead_company_id` (`company_id`),
  CONSTRAINT `fk_pms_lead_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
COMMIT;
