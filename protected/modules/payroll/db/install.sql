-- -------------------------------------------

SET SQL_QUOTE_SHOW_CREATE = 1;
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET AUTOCOMMIT=0;
START TRANSACTION;

-- -------------------------------------------
-- TABLE `tbl_payroll_head`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_payroll_head`;
CREATE TABLE IF NOT EXISTS `tbl_payroll_head` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`state_id`),
  INDEX(`created_on`),
  KEY `fk_payroll_head_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_payroll_head_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_payroll_month`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_payroll_month`;
CREATE TABLE IF NOT EXISTS `tbl_payroll_month` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `month` date NOT NULL,
  `amount` int(11) DEFAULT NULL,
  `type_id` int(11) DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `company_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`month`),
  INDEX(`company_id`),
  KEY `fk_payroll_month_company_id` (`company_id`),
  KEY `fk_payroll_month_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_payroll_month_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  CONSTRAINT `fk_payroll_month_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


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
  `employee_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`month`),
  INDEX(`head_id`),
  INDEX(`employee_id`),
  KEY `fk_payroll_item_head_id` (`head_id`),
  KEY `fk_payroll_item_employee_id` (`employee_id`),
  KEY `fk_payroll_item_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_payroll_item_head_id` FOREIGN KEY (`head_id`) REFERENCES `tbl_payroll_head` (`id`),
  CONSTRAINT `fk_payroll_item_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_payroll_salary_slip`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_payroll_salary_slip`;
CREATE TABLE IF NOT EXISTS `tbl_payroll_salary_slip` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `month` date DEFAULT NULL,
  `total_days` decimal(2,1) NOT NULL,
  `working_days` decimal(2,1) NOT NULL,
  `take_home` int(11) NOT NULL,
  `gross` int(11) NOT NULL,
  `pf` int(11) DEFAULT NULL,
  `esi` int(11) DEFAULT NULL,
  `tds` int(11) DEFAULT NULL,
  `extra` int(11) DEFAULT NULL,
  `deductions` int(11) NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',  
  `company_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`month`),
  INDEX(`gross`),
  INDEX(`state_id`),
  INDEX(`company_id`),
  INDEX(`employee_id`),
  KEY `fk_payroll_salary_slip_company_id` (`company_id`),
  KEY `fk_payroll_salary_slip_employee_id` (`employee_id`),
  KEY `fk_payroll_salary_slip_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_payroll_salary_slip_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  CONSTRAINT `fk_payroll_salary_slip_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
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
  INDEX(`title`),
  INDEX(`key`),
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
  INDEX(`title`),
  INDEX(`month`),
  INDEX(`state_id`),
  INDEX(`company_id`),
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
  `amount` int(11) NOT NULL,
  `month` date NOT NULL,
  `account_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `account_number` int(11) NOT NULL,  
  `ifsc_code` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `bank_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `employee_id` int(11) NOT NULL,
  `transfer_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`amount`),
  INDEX(`month`),
  INDEX(`employee_id`),
  INDEX(`transfer_id`),
  KEY `fk_payroll_transfer_item_transfer_id` (`transfer_id`),
  KEY `fk_payroll_transfer_item_employee_id` (`employee_id`),
  KEY `fk_payroll_transfer_item_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_payroll_transfer_item_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_payroll_transfer_item_transfer_id` FOREIGN KEY (`transfer_id`) REFERENCES `tbl_payroll_transfer` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

COMMIT;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
