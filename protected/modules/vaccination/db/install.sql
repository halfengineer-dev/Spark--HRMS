-- -------------------------------------------

SET SQL_QUOTE_SHOW_CREATE = 1;
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET AUTOCOMMIT=0;
START TRANSACTION;

-- -------------------------------------------
-- TABLE `tbl_vaccination_record`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_vaccination_record`;
CREATE TABLE IF NOT EXISTS `tbl_vaccination_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `day` date DEFAULT NULL,
  `dose_type_id` int(11) NOT NULL DEFAULT '0', /* Dose1, Dose2 */ 
  `vaccine_type_id` int(11) NOT NULL DEFAULT '0', /* Covishield,Covaxin,Sputnik V */ 
  `user_id` int(11) NOT NULL,
  `place` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `next_date` datetime DEFAULT NULL,
  `certificate_file` varchar(1024) COLLATE utf8_unicode_ci DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_vaccination_record_user` (`user_id`),
  KEY `fk_vaccination_record_created_by` (`created_by_id`),
  CONSTRAINT `fk_vaccination_record_user` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_vaccination_record_created_by` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
COMMIT;
