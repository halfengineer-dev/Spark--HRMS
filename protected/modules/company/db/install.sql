-- -------------------------------------------

SET SQL_QUOTE_SHOW_CREATE = 1;
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;

-- -------------------------------------------
-- TABLE `tbl_company`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_company`;
CREATE TABLE IF NOT EXISTS `tbl_company` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `legal_name` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo_file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `created_by_id` int(11) DEFAULT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  KEY `fk_company_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_company_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_company_bank`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_company_bank`;
CREATE TABLE IF NOT EXISTS `tbl_company_bank` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `debit_account_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `swift_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ifsc_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bank_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `iban` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_key` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  KEY `fk_company_bank_company_id` (`company_id`),
  KEY `fk_company_bank_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_company_bank_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  CONSTRAINT `fk_company_bank_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_company_contact`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_company_contact`;
CREATE TABLE IF NOT EXISTS `tbl_company_contact` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `landline_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_company_contact_company_id` (`company_id`),
  KEY `fk_company_contact_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_company_contact_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  CONSTRAINT `fk_company_contact_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_company_branch`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_company_branch`;
CREATE TABLE IF NOT EXISTS `tbl_company_branch` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `open_date` date NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  KEY `fk_company_branch_company_id` (`company_id`),
  KEY `fk_company_branch_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_company_branch_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  CONSTRAINT `fk_company_branch_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_company_identity`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_company_identity`;
CREATE TABLE IF NOT EXISTS `tbl_company_identity` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `registration_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `registration_date` date NOT NULL,
  `pan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gst` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pf_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `esi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `domain` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL, 
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `company_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`registration_no`),
  KEY `fk_company_identity_company_id` (`company_id`),
  KEY `fk_company_identity_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_company_identity_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  CONSTRAINT `fk_company_identity_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_company_group_health_policy`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_company_group_health_policy`;
CREATE TABLE IF NOT EXISTS `tbl_company_group_health_policy` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `policy_number` VARCHAR(255) NOT NULL,
  `company_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` DATE NOT NULL,
  `end_date` DATE NOT NULL,
  `description` TEXT DEFAULT NULL,
  `product_name` VARCHAR(255) DEFAULT NULL,
  `total_lives` INT DEFAULT NULL,
  `sum_insured` DECIMAL(15,2) DEFAULT NULL,
  `basic_premium` DECIMAL(15,2) DEFAULT NULL,
  `stamp_duty` DECIMAL(10,2) DEFAULT NULL,
  `total_premium` DECIMAL(15,2) DEFAULT NULL,
  `agency_broker_code` VARCHAR(255) DEFAULT NULL,
  `agency_broker_name` VARCHAR(255) DEFAULT NULL,
  `agent_mobile` VARCHAR(32) DEFAULT NULL,
  `agent_email` VARCHAR(255) DEFAULT NULL,
  `company_id` INT(11) NOT NULL,
  `type_id` INT(11) NOT NULL DEFAULT 0,
  `state_id` INT(11) NOT NULL DEFAULT 0,
  `created_by_id` INT(11) NOT NULL,
  `created_on` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_on` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
    KEY `fk_company_group_health_policy_company_id` (`company_id`),
  KEY `fk_company_group_health_policy_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_company_group_health_policy_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  CONSTRAINT `fk_company_group_health_policy_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;

