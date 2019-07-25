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
  `amount` int(11) DEFAULT NULL,
  `taxable` int(11) DEFAULT NULL,
  `proof_require` int(11) DEFAULT NULL,
  `included_in_ctc` tinyint(1) DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`amount`),
  INDEX(`state_id`),
  INDEX(`created_on`),
  KEY `fk_payroll_head_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_payroll_head_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_payroll_salary_structure`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_payroll_salary_structure`;
CREATE TABLE IF NOT EXISTS `tbl_payroll_salary_structure` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `head_id` int(11) NOT NULL,
  `is_default` tinyint(1) DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`head_id`),
  INDEX(`state_id`),
  INDEX(`created_on`),
  KEY `fk_payroll_salary_structure_created_by_id` (`created_by_id`),
  KEY `fk_payroll_salary_structure_head_id` (`head_id`),
  CONSTRAINT `fk_payroll_salary_structure_created_by_id` FOREIGN KEY (`head_id`) REFERENCES `tbl_payroll_head` (`id`),
  CONSTRAINT `fk_payroll_salary_structure_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_payroll_employee_salary`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_payroll_employee_salary`;
CREATE TABLE IF NOT EXISTS `tbl_payroll_employee_salary` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `employee_id` int(11) NOT NULL,
  `structure_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`structure_id`),
  INDEX(`state_id`),
  INDEX(`created_on`),
  KEY `fk_payroll_employee_salary_created_by_id` (`created_by_id`),
  KEY `fk_payroll_employee_salary_head_id` (`head_id`),
  KEY `fk_payroll_employee_salary_head_id` (`structure_id`),
  CONSTRAINT `fk_payroll_employee_salary_created_by_id` FOREIGN KEY (`structure_id`) REFERENCES `tbl_payroll_salary_structure` (`id`),
  CONSTRAINT `fk_payroll_employee_salary_created_by_id` FOREIGN KEY (`head_id`) REFERENCES `tbl_payroll_head` (`id`),
  CONSTRAINT `fk_payroll_employee_salary_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- -------------------------------------------
-- TABLE `tbl_payroll_verification`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_payroll_verification`;
CREATE TABLE IF NOT EXISTS `tbl_payroll_verification` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `month` date DEFAULT NULL,
  `attendance` tinyint(1) NOT NULL,
  `salary_revision` tinyint(1) NOT NULL,
  `variable` tinyint(1) NOT NULL,
  `salary_on_hold` tinyint(1) NOT NULL,
  `tax_override` tinyint(1) NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',  
  `employee_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`month`),
  INDEX(`state_id`),
  INDEX(`employee_id`),
  KEY `fk_payroll_verification_company_id` (`company_id`),
  KEY `fk_payroll_verification_employee_id` (`employee_id`),
  KEY `fk_payroll_verification_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_payroll_verification_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  CONSTRAINT `fk_payroll_verification_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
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

-- -------------------------------------------
-- TABLE `tbl_payroll_pf_esi_setting`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_payroll_pf_esi_setting`;
CREATE TABLE IF NOT EXISTS `tbl_payroll_pf_esi_setting` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `amount` int(11) DEFAULT NULL,
  `employee_amt` int(11) DEFAULT NULL,
  `employer_amt` int(11) DEFAULT NULL,
  `effective_date` datetime NOT NULL,
  `is_enable` tinyint(1) DEFAULT '0',
  `included_in_ctc` tinyint(1) DEFAULT '0',
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`amount`),
  INDEX(`type_id`),
  INDEX(`state_id`),
  INDEX(`created_on`),
  KEY `fk_payroll_pf_esi_setting_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_payroll_pf_esi_setting_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_payroll_user_pf_setting`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_payroll_user_pf_setting`;
CREATE TABLE IF NOT EXISTS `tbl_payroll_user_pf_setting` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pf_number` int(11) NOT NULL,
  `date_joined` datetime DEFAULT NULL,
  `is_applicable` tinyint(1) DEFAULT '0',
  `effective_date` datetime NOT NULL,
  `uan` int(11) DEFAULT NULL,
  `eps_number` int(11) DEFAULT NULL,
  `pf_employee` int(11) DEFAULT NULL,
  `pf_employer` int(11) DEFAULT NULL,
  `vpf` int(11) DEFAULT NULL,
  `pf_override` int(11) DEFAULT NULL,
  `employee_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`pf_number`),
  INDEX(`employee_id`),
  INDEX(`state_id`),
  INDEX(`created_on`),
  KEY `fk_payroll_user_pf_setting_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_payroll_user_pf_setting_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_payroll_user_esi_setting`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_payroll_user_esi_setting`;
CREATE TABLE IF NOT EXISTS `tbl_payroll_user_esi_setting` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `esi_number` int(11) NOT NULL,
  `is_applicable` tinyint(1) DEFAULT '0',
  `effective_date` datetime NOT NULL,
  `esi_employee` int(11) DEFAULT NULL,
  `esi_employer` int(11) DEFAULT NULL,
  `esi_override` int(11) DEFAULT NULL,
  `employee_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`esi_number`),
  INDEX(`employee_id`),
  INDEX(`state_id`),
  INDEX(`created_on`),
  KEY `fk_payroll_user_esi_setting_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_payroll_user_esi_setting_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_payroll_pt_setting`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_payroll_pt_setting`;
CREATE TABLE IF NOT EXISTS `tbl_payroll_pt_setting` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `is_enabled` tinyint(1) DEFAULT '0',
  `effective_date` datetime NOT NULL,
  `all` tinyint(1) DEFAULT '0',
  `states` int(11) DEFAULT NULL,
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`state_id`),
  INDEX(`created_on`),
  KEY `fk_payroll_pt_setting_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_payroll_pt_setting_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_payroll_pay_setting`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_payroll_pay_setting`;
CREATE TABLE IF NOT EXISTS `tbl_payroll_pay_setting` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pay_frequency` int(11) DEFAULT NULL,
  `pay_cycle` int(11) DEFAULT NULL,
  `attendance_cycle` int(11) DEFAULT NULL,
  `payout_date` int(11) DEFAULT NULL,
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`state_id`),
  INDEX(`created_on`),
  KEY `fk_payroll_pay_setting_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_payroll_pay_setting_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_payroll_pay_day_setting`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_payroll_pay_day_setting`;
CREATE TABLE IF NOT EXISTS `tbl_payroll_pay_day_setting` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `include_weekly_off` int(11) DEFAULT '0',
  `include_holiday` int(11) DEFAULT '0',
  `pending_leave` int(11) DEFAULT '0',
  `unapprove_leave` int(11) DEFAULT '0',
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`state_id`),
  INDEX(`created_on`),
  KEY `fk_payroll_pay_day_setting_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_payroll_pay_day_setting_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- -------------------------------------------
-- TABLE `tbl_payroll_payslip_template`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_payroll_payslip_template`;
CREATE TABLE IF NOT EXISTS `tbl_payroll_payslip_template` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `content_file` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `content` text COLLATE utf8_unicode_ci,
  `state_id` int(11) NOT NULL,
  `type_id` int(11) DEFAULT '0',
  `created_on` datetime NOT NULL,
  `updated_on` datetime DEFAULT NULL,
  `created_by_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`state_id`),
  KEY `fk_payroll_payslip_template_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_payroll_payslip_template_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



COMMIT;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;

