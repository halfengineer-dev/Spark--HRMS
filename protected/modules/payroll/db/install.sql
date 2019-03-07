-- -------------------------------------------

SET SQL_QUOTE_SHOW_CREATE = 1;
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET AUTOCOMMIT=0;
START TRANSACTION;


-- -------------------------------------------
-- TABLE `tbl_payroll_item`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_payroll_item`;
CREATE TABLE IF NOT EXISTS `tbl_payroll_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `month` date NOT NULL,
  `amount` int(11) NOT NULL,
  `head_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `company_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_payroll_item_company_id` (`company_id`),
  KEY `fk_payroll_item_user_id` (`user_id`),
  KEY `fk_payroll_item_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_payroll_item_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  CONSTRAINT `fk_payroll_item_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_payroll_item_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_payroll_salary`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_payroll_salary`;
CREATE TABLE IF NOT EXISTS `tbl_payroll_salary` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `amount` int(11) NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `head_id` int(11) NOT NULL,
  `head_type` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_payroll_salary_company_id` (`company_id`),
  KEY `fk_payroll_salary_user_id` (`user_id`),
  KEY `fk_payroll_salary_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_payroll_salary_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  CONSTRAINT `fk_payroll_salary_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_payroll_salary_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_payroll_setting`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_payroll_setting`;
CREATE TABLE IF NOT EXISTS `tbl_payroll_setting` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `key` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `value` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_payroll_setting_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_payroll_setting_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_payroll_transfer`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_payroll_transfer`;
CREATE TABLE IF NOT EXISTS `tbl_payroll_transfer` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `month` date DEFAULT NULL,
  `date_of_payment` date NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `company_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_payroll_transfer_company_id` (`company_id`),
  KEY `fk_payroll_transfer_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_payroll_transfer_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  CONSTRAINT `fk_payroll_transfer_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_payroll_transfer_item`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_payroll_transfer_item`;
CREATE TABLE IF NOT EXISTS `tbl_payroll_transfer_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_payroll_transfer_item_transfer_id` (`transfer_id`),
  KEY `fk_payroll_transfer_item_user_id` (`user_id`),
  KEY `fk_payroll_transfer_item_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_payroll_transfer_item_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_payroll_transfer_item_transfer_id` FOREIGN KEY (`transfer_id`) REFERENCES `tbl_payroll_transfer` (`id`),
  CONSTRAINT `fk_payroll_transfer_item_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

COMMIT;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
