-- -------------------------------------------

SET SQL_QUOTE_SHOW_CREATE = 1;
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET AUTOCOMMIT=0;
START TRANSACTION;

-- -------------------------------------------
-- TABLE `tbl_meal`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_meal_record`;
CREATE TABLE IF NOT EXISTS `tbl_meal_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `day` date DEFAULT NULL,
  `employees_present` int(11) DEFAULT NULL,
  `consumed` int(11) DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `start_time` datetime DEFAULT NULL ,
  `end_time` datetime DEFAULT NULL ,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX(`state_id`),
  INDEX(`day`),
  KEY `fk_meal_record_created_by` (`created_by_id`),
  CONSTRAINT `fk_meal_record_created_by` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_meal_consumer`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_meal_consumer`;
CREATE TABLE IF NOT EXISTS `tbl_meal_consumer` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `record_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `in_time` datetime DEFAULT NULL ,
  `out_time` datetime DEFAULT NULL ,
  `is_verified` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX(`state_id`),
  INDEX(`created_on`),
  KEY `fk_meal_consumer_record` (`record_id`),
  KEY `fk_meal_consumer_user` (`user_id`),
  KEY `fk_meal_consumer_created_by` (`created_by_id`),
  CONSTRAINT `fk_meal_consumer_record` FOREIGN KEY (`record_id`) REFERENCES `tbl_meal_record` (`id`),
  CONSTRAINT `fk_meal_consumer_user` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_meal_consumer_created_by` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



-- -------------------------------------------
-- TABLE `tbl_meal_feedback`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_meal_feedback`;
CREATE TABLE IF NOT EXISTS `tbl_meal_feedback` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `record_id` int(11) NOT NULL,
  `main_course` int(11) NOT NULL DEFAULT '0',
  `breads` int(11) NOT NULL DEFAULT '0',
  `dessert`  int(11) NOT NULL DEFAULT '0',
  `availability`  int(11) NOT NULL DEFAULT '0',
  `overall`  int(11) NOT NULL DEFAULT '0',
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX(`state_id`),
  INDEX(`created_on`),
  KEY `fk_meal_feedback_record_id` (`record_id`),
  KEY `fk_meal_feedback_created_by` (`created_by_id`),
  CONSTRAINT `fk_meal_feedback_record_id` FOREIGN KEY (`record_id`) REFERENCES `tbl_meal_record` (`id`),
  CONSTRAINT `fk_meal_feedback_created_by` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
COMMIT;
