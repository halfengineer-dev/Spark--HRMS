-- -------------------------------------------
SET AUTOCOMMIT=0;
START TRANSACTION;
SET SQL_QUOTE_SHOW_CREATE = 1;
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;

-- -------------------------------------------
-- TABLE `tbl_training`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_training_session`;
CREATE TABLE IF NOT EXISTS `tbl_training_session` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `agenda` text COLLATE utf8_unicode_ci NOT NULL,
  `date` datetime NOT NULL,
  `room_id` int(11) NOT NULL,
  `trainer_id` int(11) NOT NULL,
  `notes` text COLLATE utf8_unicode_ci,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `department_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_training_session_department_id` (`department_id`),
  KEY `fk_training_session_trainer_id` (`trainer_id`),
  KEY `fk_training_session_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_training_session_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_training_session_department_id` FOREIGN KEY (`department_id`) REFERENCES `tbl_department` (`id`),
  CONSTRAINT `fk_training_session_trainer_id` FOREIGN KEY (`trainer_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_training_feedback`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_training_feedback`;
CREATE TABLE IF NOT EXISTS `tbl_training_feedback` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `knowledge` int(11) DEFAULT NULL,
  `content` int(11) DEFAULT NULL,
  `communication` int(11) DEFAULT NULL,
  `confidence` int(11) DEFAULT NULL,
  `comment` text COLLATE utf8_unicode_ci,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `training_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_training_feedback_training_id` (`training_id`),
  KEY `fk_training_feedback_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_training_feedback_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_training_feedback_training_id` FOREIGN KEY (`training_id`) REFERENCES `tbl_training_session` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- -------------------------------------------
-- TABLE `tbl_training_attendee`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_training_attendee`;
CREATE TABLE IF NOT EXISTS `tbl_training_attendee` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `session_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_training_attendee_session_id` (`session_id`),
  KEY `fk_training_attendee_user_id` (`user_id`),
  KEY `fk_training_attendee_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_training_attendee_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_training_attendee_session_id` FOREIGN KEY (`session_id`) REFERENCES `tbl_training_session` (`id`),
  CONSTRAINT `fk_ttraining_attendee_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_training_skill`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_training_skill`;
CREATE TABLE IF NOT EXISTS `tbl_training_skill` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `skill_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_training_skill_session_id` (`session_id`),
  KEY `fk_training_skill_skill_id` (`skill_id`),
  KEY `fk_training_skill_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_training_skill_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_training_skill_session_id` FOREIGN KEY (`session_id`) REFERENCES `tbl_training_session` (`id`),
  CONSTRAINT `fk_training_skill_skill_id` FOREIGN KEY (`skill_id`) REFERENCES `tbl_skill` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
COMMIT;