-- -------------------------------------------
SET AUTOCOMMIT=0;
START TRANSACTION;
SET SQL_QUOTE_SHOW_CREATE = 1;
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;

-- -------------------------------------------
-- TABLE `tbl_overtime_record`
-- -------------------------------------------

DROP TABLE IF EXISTS `tbl_overtime_record`;
CREATE TABLE IF NOT EXISTS `tbl_overtime_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` datetime NOT NULL,
  `description` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0', /* New, Active, Completed, Cancelled, Deleted */
  `type_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_overtime_record_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_overtime_record_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_overtime_employee`
-- -------------------------------------------

DROP TABLE IF EXISTS `tbl_overtime_employee`;
CREATE TABLE IF NOT EXISTS `tbl_overtime_employee` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `record_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `is_payable` tinyint(1) NOT NULL DEFAULT '0', /* from roaster */
  `in_time` int(11) DEFAULT NULL,
  `out_time` int(11) DEFAULT NULL,
  `duration_type` int(11) NOT NULL DEFAULT '0', /* Full-day, Half-day, Short-leave */
  `state_id` int(11) NOT NULL DEFAULT '0', /* Invited, Confirmed, Rejected, Cancelled */
  `type_id` int(11) NOT NULL DEFAULT '0', /* Added, Requested */
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_overtime_employee_record_id` (`record_id`),
  KEY `fk_overtime_employee_user_id` (`user_id`),
  KEY `fk_overtime_employee_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_overtime_employee_record_id` FOREIGN KEY (`record_id`) REFERENCES `tbl_overtime_record` (`id`),
  CONSTRAINT `fk_overtime_employee_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_overtime_employee_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
COMMIT;
