SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
-- -------------------------------------------
SET AUTOCOMMIT=0;
START TRANSACTION;
SET SQL_QUOTE_SHOW_CREATE = 1;
-- -------------------------------------------

-- -------------------------------------------

-- START BACKUP

-- -------------------------------------------

-- -------------------------------------------

-- TABLE `tbl_finance_currency`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_finance_currency`;
CREATE TABLE IF NOT EXISTS `tbl_finance_currency` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(512) COLLATE utf8mb4_unicode_ci NOT NULL,
  `symbol` varchar(512) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ex_rate` float NOT NULL DEFAULT '1',
  `state_id` int(11) NOT NULL DEFAULT '1',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `name` (`name`(255))
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_finance_currency_log`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_finance_currency_log`;
CREATE TABLE IF NOT EXISTS `tbl_finance_currency_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ex_rate` float NOT NULL DEFAULT '1',
  `currency_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '1',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_finance_currency_log_currency_id` (`currency_id`),
  CONSTRAINT `fk_finance_currency_log_currency_id` FOREIGN KEY (`currency_id`) REFERENCES `tbl_finance_currency` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_finance_projection`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_finance_projection`;
CREATE TABLE IF NOT EXISTS `tbl_finance_projection` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `income` int(11) NOT NULL,
  `expense` int(11) NOT NULL,
  `new_orders` int(11) NOT NULL,
  `currency_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `company_id` int(11) DEFAULT NULL,
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `date` (`date`),
  KEY `fk_finance_projection_currency_id` (`currency_id`),
  KEY `fk_finance_projection_created_by_id` (`created_by_id`),
  KEY `fk_finance_projection_company_id` (`company_id`),
  CONSTRAINT `fk_finance_projection_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  CONSTRAINT `fk_finance_projection_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_finance_projection_currency_id` FOREIGN KEY (`currency_id`) REFERENCES `tbl_finance_currency` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_finance_expense_type`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_finance_expense_type`;
CREATE TABLE IF NOT EXISTS `tbl_finance_expense_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_finance_expense_type_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_finance_expense_type_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_finance_expense`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_finance_expense`;
CREATE TABLE IF NOT EXISTS `tbl_finance_expense` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `currency_id` int(11) NOT NULL,
  `amount` int(32) NOT NULL,
  `day` date NOT NULL,
  `due_date` date NOT NULL,
  `check_id` int(11) NOT NULL DEFAULT '0',
  `bill_file` varchar(1024) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `check_file` varchar(1024) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `check_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vendor_id` int(11) DEFAULT NULL,
  `recurring_type_id` int(11) NOT NULL DEFAULT '0',
  `invoice_no` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `billing_date` date DEFAULT NULL,
  `customer_account` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `description` text COLLATE utf8mb4_unicode_ci,
  `company_id` int(11) DEFAULT NULL,
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `title` (`title`),
  KEY `fk_expense_create_user` (`created_by_id`),
  KEY `fk_expense_type_id` (`type_id`),
  KEY `fk_finance_expense_currency_id` (`currency_id`),
  KEY `fk_finance_expense_company_id` (`company_id`),
  CONSTRAINT `fk_expense_create_user` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_expense_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_finance_expense_type` (`id`),
  CONSTRAINT `fk_finance_expense_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  CONSTRAINT `fk_finance_expense_currency_id` FOREIGN KEY (`currency_id`) REFERENCES `tbl_finance_currency` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_finance_income_type`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_finance_income_type`;
CREATE TABLE IF NOT EXISTS `tbl_finance_income_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_finance_income_type_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_finance_income_type_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_finance_income`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_finance_income`;
CREATE TABLE IF NOT EXISTS `tbl_finance_income` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `currency_id` int(11) NOT NULL,
  `amount` int(32) NOT NULL,
  `day` date NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `description` text COLLATE utf8mb4_unicode_ci,
  `company_id` int(11) DEFAULT NULL,
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `title` (`title`),
  KEY `fk_finance_income_create_user` (`created_by_id`),
  KEY `fk_finance_income_type_id` (`type_id`),
  KEY `fk_finance_income_currency_id` (`currency_id`),
  KEY `fk_finance_income_company_id` (`company_id`),
  CONSTRAINT `fk_finance_income_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  CONSTRAINT `fk_finance_income_create_user` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_finance_income_currency_id` FOREIGN KEY (`currency_id`) REFERENCES `tbl_finance_currency` (`id`),
  CONSTRAINT `fk_finance_income_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_finance_income_type` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_finance_bank_summary`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_finance_bank_summary`;
CREATE TABLE IF NOT EXISTS `tbl_finance_bank_summary` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `currency_id` int(11) NOT NULL,
  `amount` int(32) NOT NULL,
  `day` date NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `content` TEXT DEFAULT NULL ,
  `bank_account_id` int(11) DEFAULT NULL,
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `title` (`title`),
  KEY `fk_finance_bank_summary_create_user` (`created_by_id`),
  KEY `fk_finance_bank_summary_currency_id` (`currency_id`),
  KEY `fk_finance_bank_summary_bank_account_id` (`bank_account_id`),
  CONSTRAINT `fk_finance_bank_summary_bank_account_id` FOREIGN KEY (`bank_account_id`) REFERENCES `tbl_company_bank` (`id`),
  CONSTRAINT `fk_finance_bank_summary_create_user` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_finance_bank_summary_currency_id` FOREIGN KEY (`currency_id`) REFERENCES `tbl_finance_currency` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------

-- TABLE `tbl_finance_transaction`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_finance_transaction`;
CREATE TABLE IF NOT EXISTS `tbl_finance_transaction` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `account` varchar(32) DEFAULT NULL,
  `ifsc` varchar(32) DEFAULT NULL,
  `mobile` varchar(32) DEFAULT NULL,
  `model_id` int(11) NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `amount` varchar(255) NOT NULL,
  `currency_id` int(11) NOT NULL, 
  `remarks` varchar(255) NOT NULL,
  `response` TEXT NULL DEFAULT NULL,
  `transaction` varchar(255) DEFAULT NULL,
  `bank_id` INT NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `due_on` date NOT NULL,
  `completed_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX (`model_id`),
  INDEX (`model_type`),
  INDEX (`state_id`),
  KEY `fk_finance_transaction_create_user` (`created_by_id`),
  CONSTRAINT `fk_finance_transaction_create_user` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------

-- TABLE `tbl_finance_cheque`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_finance_cheque`;
CREATE TABLE IF NOT EXISTS `tbl_finance_cheque` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `issued_to` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` int(32) NOT NULL,
  `amount_in_words` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_payee` int(11) NOT NULL DEFAULT '0',
  `image_file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expense_id` int(11) DEFAULT NULL,
  `date` date NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci,
  `check_no` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `company_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `date` (`date`),
  KEY `fk_finance_cheque_expense_id` (`expense_id`),
  KEY `fk_finance_cheque_created_by_id` (`created_by_id`),
  KEY `fk_finance_cheque_company_id` (`company_id`),
  CONSTRAINT `fk_finance_cheque_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  CONSTRAINT `fk_finance_cheque_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_finance_cheque_expense_id` FOREIGN KEY (`expense_id`) REFERENCES `tbl_finance_expense` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------

-- TABLE `tbl_finance_cheque_template`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_finance_cheque_template`;
CREATE TABLE IF NOT EXISTS `tbl_finance_cheque_template` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content_file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` text COLLATE utf8mb4_unicode_ci,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`state_id`),
  INDEX(`created_on`),
  INDEX(`created_by_id`),
  KEY `fk_finance_cheque_template_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_finance_cheque_template_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------

-- TABLE `tbl_finance_vendor_type`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_finance_vendor_type`;
CREATE TABLE IF NOT EXISTS `tbl_finance_vendor_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  KEY `fk_finance_vendor_type_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_finance_vendor_type_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- -------------------------------------------

-- TABLE `tbl_finance_vendor`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_finance_vendor`;
CREATE TABLE `tbl_finance_vendor` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_no` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `bank_account` varchar(32) DEFAULT NULL,
  `bank_ifsc` varchar(16) DEFAULT NULL,
  `bank_name` varchar(32) DEFAULT NULL,
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`full_name`),
  INDEX(`state_id`),
  INDEX(`email`),
  INDEX(`created_by_id`),
  KEY `fk_finance_vendor_type_id` (`type_id`),
  KEY `fk_finance_vendor_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_finance_vendor_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_finance_vendor_type` (`id`),
  CONSTRAINT `fk_finance_vendor_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;
-- -------------------------------------------
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
 -- -------AutobackUpStart------ -- -------------------------------------------

-- -------------------------------------------

-- END BACKUP

-- -------------------------------------------
