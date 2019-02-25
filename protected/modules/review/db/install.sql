SET AUTOCOMMIT=0;
START TRANSACTION;
SET SQL_QUOTE_SHOW_CREATE = 1;
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;

-- -------------------------------------------
-- TABLE `tbl_monthly_user_feedback`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_monthly_user_feedback`;
CREATE TABLE IF NOT EXISTS `tbl_monthly_user_feedback` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `skill` int(11) DEFAULT NULL,
  `hardwork` int(11) DEFAULT NULL,
  `performance` int(11) DEFAULT NULL,
  `overall_rating` int(11) NOT NULL,
  `comment` text COLLATE utf8_unicode_ci,
  `user_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime DEFAULT NULL,
  `department_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_monthly_user_feedback_department_id` (`department_id`),
  KEY `fk_monthly_user_feedback_user_id` (`user_id`),
  KEY `fk_monthly_user_feedback_create_user_id` (`create_user_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_review_feedback`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_review_feedback`;
CREATE TABLE IF NOT EXISTS `tbl_review_feedback` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `month_year` date NOT NULL,
  `comment` text COLLATE utf8_unicode_ci,
  `performance` int(11) DEFAULT NULL,
  `skill` int(11) DEFAULT NULL,
  `hardwork` int(11) DEFAULT NULL,
  `workload` int(11) DEFAULT NULL,
  `training_ability` int(11) DEFAULT NULL,
  `attitude` int(11) DEFAULT NULL,
  `communication` int(11) DEFAULT NULL,
  `punctuality` int(11) DEFAULT NULL,
  `manegerial_ability` int(11) DEFAULT NULL,
  `others` text COLLATE utf8_unicode_ci,
  `training_required` text COLLATE utf8_unicode_ci,
  `data` text COLLATE utf8_unicode_ci,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `goal_id` int(11) NOT NULL,
  `manager_id` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `rating` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_review_feedback_goal_id` (`goal_id`),
  KEY `fk_review_feedback_create_user_id` (`create_user_id`),
  CONSTRAINT `fk_review_feedback_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_review_feedback_goal_id` FOREIGN KEY (`goal_id`) REFERENCES `tbl_review_goal` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_review_goal`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_review_goal`;
CREATE TABLE IF NOT EXISTS `tbl_review_goal` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `primary_targets` text COLLATE utf8_unicode_ci NOT NULL,
  `secondary_targets` text COLLATE utf8_unicode_ci NOT NULL,
  `other_targets` text COLLATE utf8_unicode_ci,
  `final_rating` int(11) NOT NULL DEFAULT '0',
  `comments` text COLLATE utf8_unicode_ci,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `manager_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `create_user_id` int(11) DEFAULT NULL,
  `create_time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_review_goal_user_id` (`user_id`),
  KEY `fk_review_goal_manager_id` (`manager_id`),
  KEY `fk_review_goal_create_user_id` (`create_user_id`),
  CONSTRAINT `fk_review_goal_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_review_goal_manager_id` FOREIGN KEY (`manager_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_review_goal_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_review_self`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_review_self`;
CREATE TABLE IF NOT EXISTS `tbl_review_self` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `performance` int(11) DEFAULT NULL,
  `workload` int(11) DEFAULT NULL,
  `training_ability` int(11) DEFAULT NULL,
  `attitude` int(11) DEFAULT NULL,
  `communication` int(11) DEFAULT NULL,
  `punctuality` int(11) DEFAULT NULL,
  `manegerial_ability` int(11) DEFAULT NULL,
  `others` text COLLATE utf8_unicode_ci,
  `training_required` text COLLATE utf8_unicode_ci,
  `data` text COLLATE utf8_unicode_ci,
  `new_skill` text COLLATE utf8_unicode_ci NOT NULL,
  `proactive_action` text COLLATE utf8_unicode_ci NOT NULL,
  `manager_review` text COLLATE utf8_unicode_ci NOT NULL,
  `suggestion` text COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `goal_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_review_self_goal_id` (`goal_id`),
  KEY `fk_review_self_create_user_id` (`create_user_id`),
  CONSTRAINT `fk_review_self_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_review_self_goal_id` FOREIGN KEY (`goal_id`) REFERENCES `tbl_review_goal` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
COMMIT;
