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

-- TABLE `tbl_ytd_investment`

-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_ytd_investment`;
CREATE TABLE `tbl_ytd_investment` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `year` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `scheme_type_id` int(11) NOT NULL DEFAULT 0, /* New,Old */ 
  `total_house_rent` int(11) DEFAULT 0,/* Exemption u/s 10 */
  `landlord_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `landlord_pan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lta_total` int(11) DEFAULT 0,
  `housing_loan_interest` int(11) DEFAULT 0, /* Deduction u/s 80C */
  `lic` int(11) DEFAULT 0, /* Deduction u/s 80C */
  `pf` int(11) DEFAULT 0,
  `ppf` int(11) DEFAULT 0,
  `vpf` int(11) DEFAULT 0,
  `nsc` int(11) DEFAULT 0, 
  `ulip` int(11) DEFAULT 0,
  `elss` int(11) DEFAULT 0,
  `tution_fees` int(11) DEFAULT 0,
  `housing_loan_repayment` int(11) DEFAULT 0,
  `stamp_duty` int(11) DEFAULT 0,
  `infrastructure_bonds` int(11) DEFAULT 0,
  `bank_fixed_deposit` int(11) DEFAULT 0,
  `post_office_deposit` int(11) DEFAULT 0,
  `senior_citizen_savings` int(11) DEFAULT 0,
  `sukanya_scheme` int(11) DEFAULT 0, 
  `others` int(11) DEFAULT 0,
  `pension_funds` int(11) DEFAULT 0, /* Deduction u/s 80CCC */
  `central_gov_pension_scheme` int(11) DEFAULT 0, /* Deduction u/s 80CCD(1) */
  `national_pension_scheme` int(11) DEFAULT 0, /* Deduction u/s 80CCD(1B) */
  `medical_individual` int(11) DEFAULT 0, /* Deduction u/s 80D */
  `medical_parents` int(11) DEFAULT 0,
  `health_check_up` int(11) DEFAULT 0,
  `interest_on_loan` int(11) DEFAULT 0, /* Deduction u/s 80E */
  `deduction_on_deposits` int(11) DEFAULT 0, /* Deduction u/s 80TTA */
  `other_deductions` int(11) DEFAULT 0,
  `previous_income` int(11) DEFAULT 0,
  `previous_pf` int(11) DEFAULT 0,
  `previous_pt` int(11) DEFAULT 0,
  `previous_tds` int(11) DEFAULT 0,
  `income_from_other_source` int(11) DEFAULT 0,
  `employee_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT 0,
  `state_id` int(11) NOT NULL DEFAULT 0,
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
 PRIMARY KEY (`id`),
 INDEX(`employee_id`),
 INDEX(`state_id`),
 INDEX(`created_on`),
 INDEX(`created_by_id`),
 KEY `fk_ytd_investment_employee_id` (`employee_id`),
 KEY `fk_ytd_investment_created_by_id` (`created_by_id`),
 CONSTRAINT `fk_ytd_investment_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
 CONSTRAINT `fk_ytd_investment_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_ytd_tax`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_ytd_tax`;
CREATE TABLE `tbl_ytd_tax` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `employee_id` int(11) NOT NULL,
  `taxable_amount` int(11) NOT NULL DEFAULT 0,
  `total_tax` int(11) NOT NULL DEFAULT 0,
  `year` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apr` int(11) NOT NULL DEFAULT 0,
  `may` int(11) NOT NULL DEFAULT 0,
  `jun` int(11) NOT NULL DEFAULT 0,
  `jul` int(11) NOT NULL DEFAULT 0,
  `aug` int(11) NOT NULL DEFAULT 0,
  `sep` int(11) NOT NULL DEFAULT 0,
  `oct` int(11) NOT NULL DEFAULT 0,
  `nov` int(11) NOT NULL DEFAULT 0,
  `dec` int(11) NOT NULL DEFAULT 0,
  `jan` int(11) NOT NULL DEFAULT 0,
  `feb` int(11) NOT NULL DEFAULT 0,
  `mar` int(11) NOT NULL DEFAULT 0,
  `type_id` int(11) NOT NULL DEFAULT 0,
  `state_id` int(11) NOT NULL DEFAULT 0,
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
 PRIMARY KEY (`id`),
 INDEX(`employee_id`),
 INDEX(`state_id`),
 INDEX(`created_on`),
 INDEX(`created_by_id`),
 KEY `fk_ytd_tax_employee_id` (`employee_id`),
 KEY `fk_ytd_tax_created_by_id` (`created_by_id`),
 CONSTRAINT `fk_ytd_tax_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
 CONSTRAINT `fk_ytd_tax_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_ytd_setting`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_ytd_setting`;
CREATE TABLE `tbl_ytd_setting` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `year` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `std_deduction` varchar(16) NOT NULL DEFAULT 0,
  `level_one_rate` varchar(16) NOT NULL DEFAULT 0,
  `level_two_rate` varchar(16) NOT NULL DEFAULT 0,
  `level_three_rate` varchar(16) NOT NULL DEFAULT 0,
  `level_four_rate` varchar(16) NOT NULL DEFAULT 0,
  `ses_charge` varchar(16) NOT NULL DEFAULT 0,
  `min_rebate` varchar(16) NOT NULL DEFAULT 0,
  `type_id` int(11) NOT NULL DEFAULT 0,
  `state_id` int(11) NOT NULL DEFAULT 0,
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
 PRIMARY KEY (`id`),
 INDEX(`state_id`),
 INDEX(`created_on`),
 INDEX(`created_by_id`),
 KEY `fk_ytd_setting_created_by_id` (`created_by_id`),
 CONSTRAINT `fk_ytd_setting_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;
-- -------------------------------------------
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
 -- -------AutobackUpStart------ -- -------------------------------------------

-- -------------------------------------------

-- END BACKUP

-- -------------------------------------------