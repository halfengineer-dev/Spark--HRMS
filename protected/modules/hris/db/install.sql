-- -------------------------------------------

SET SQL_QUOTE_SHOW_CREATE = 1;
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;

SET AUTOCOMMIT=0;
START TRANSACTION;
-- -------------------------------------------
-- -------------------------------------------
-- START BACKUP
-- -------------------------------------------

-- -------------------------------------------
-- TABLE `tbl_hris_claim`
-- -------------------------------------------
 DROP TABLE IF EXISTS `tbl_hris_claim`;
 CREATE TABLE IF NOT EXISTS `tbl_hris_claim` (
 `id` int(11) NOT NULL AUTO_INCREMENT,
 `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
 `description` text COLLATE utf8_unicode_ci DEFAULT NULL,
 `benefit_id` int(11) NOT NULL,
 `date` date DEFAULT NULL,
 `user_id` int(11) DEFAULT NULL,
 `amount` int(11) DEFAULT NULL,
 `state_id` int(11) NOT NULL DEFAULT '0',
 `type_id`  int(11) NOT NULL DEFAULT '0',
 `created_on` datetime NOT NULL,
 `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_hris_claim_created_by_id` (`created_by_id`),
  KEY `fk_hris_claim_benefit_id` (`benefit_id`),
  CONSTRAINT `fk_hris_claim_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_hris_claim_benefit_id` FOREIGN KEY (`benefit_id`) REFERENCES `tbl_hris_benefit` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_hris_benefit`
-- -------------------------------------------
  DROP TABLE IF EXISTS `tbl_hris_benefit`;
  CREATE TABLE IF NOT EXISTS `tbl_hris_benefit` (
 `id` int(11) NOT NULL AUTO_INCREMENT,
 `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
 `description` text COLLATE utf8_unicode_ci DEFAULT NULL,
 `terms_and_conditions` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
 `validity` int(11) NOT NULL,
 `amount` int(11) DEFAULT NULL,
 `state_id` int(11) NOT NULL DEFAULT '0',
 `type_id`  int(11) NOT NULL DEFAULT '0',
 `created_on` datetime NOT NULL,
 `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_hris_benefit_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_hris_benefit_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- -------------------------------------------
-- TABLE `tbl_hris_fine`
-- -------------------------------------------
  DROP TABLE IF EXISTS `tbl_hris_fine`;
  CREATE TABLE IF NOT EXISTS `tbl_hris_fine` (
 `id` int(11) NOT NULL AUTO_INCREMENT,
 `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
 `description` text COLLATE utf8_unicode_ci DEFAULT NULL,
 `user_id` int(11) DEFAULT NULL,
 `end_time` datetime DEFAULT NULL,
 `amount` int(11) DEFAULT NULL,
 `state_id` int(11) NOT NULL DEFAULT '0',
 `type_id`  int(11) NOT NULL DEFAULT '0',
 `created_on` datetime NOT NULL,
 `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_hris_fine_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_hris_fine_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_hris_wfh_request`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_hris_wfh_request`;
CREATE TABLE IF NOT EXISTS `tbl_hris_wfh_request` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `description` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `user_id`  int(11) NOT NULL,
  `conclusion` varchar(256) COLLATE utf8mb4_unicode_ci,
  `alternate_contact` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `type_id` int(11) DEFAULT NULL,
  `is_required` tinyint(1) NOT NULL DEFAULT '1',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_hris_wfh_request_type_id` (`type_id`),	
  KEY `fk_hris_wfh_request_created_by` (`created_by_id`),
  CONSTRAINT `fk_hris_wfh_request_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_asset_type` (`id`),
  CONSTRAINT `fk_hris_wfh_request_created_by` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

COMMIT;
-- -------------------------------------------
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;

-- -------------------------------------------
-- -------------------------------------------
-- END BACKUP
-- -------------------------------------------
