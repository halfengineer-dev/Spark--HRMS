-- -------------------------------------------
SET AUTOCOMMIT=0;
START TRANSACTION;
SET SQL_QUOTE_SHOW_CREATE = 1;
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;

-- -------------------------------------------
-- TABLE `tbl_poll_post`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_poll_post`;
CREATE TABLE IF NOT EXISTS `tbl_poll_post` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `question` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `option_1` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `option_2` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `option_3` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `option_4` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `option_5` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime NOT NULL,
  `create_user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk1_poll_create_user_id` (`create_user_id`),
  CONSTRAINT `fk1_poll_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_poll_response`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_poll_response`;
CREATE TABLE IF NOT EXISTS `tbl_poll_response` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `answer` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_time` datetime NOT NULL,
  `question_id` int(11) NOT NULL,
  `create_user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk1_poll_response_question_id` (`question_id`),
  KEY `fk1_poll_response_create_user_id` (`create_user_id`),
  CONSTRAINT `fk1_poll_response_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk1_poll_response_question_id` FOREIGN KEY (`question_id`) REFERENCES `tbl_poll_post` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
COMMIT;
