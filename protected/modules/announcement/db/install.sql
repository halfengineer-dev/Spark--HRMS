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

-- --------------------------------------------
-- TABLE `tbl_announcement_category`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_announcement_category`;
CREATE TABLE IF NOT EXISTS `tbl_announcement_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  `updated_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`created_on`),
  INDEX(`created_by_id`),
  KEY `fk_announcement_category_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_announcement_category_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_announcement_post`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_announcement_post`;
CREATE TABLE IF NOT EXISTS `tbl_announcement_post` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_sticky` tinyint(1) NOT NULL,
  `type_id` int(11) DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `end_time` datetime DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`type_id`),
  INDEX(`company_id`),
  INDEX(`state_id`),
  KEY `fk_announcement_post_type_id` (`type_id`),
  KEY `fk_announcement_post_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_announcement_post_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_announcement_category` (`id`),
  CONSTRAINT `fk_announcement_post_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------
-- TABLE `tbl_announcement_post_user`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_announcement_post_user`;
CREATE TABLE IF NOT EXISTS `tbl_announcement_post_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `announcement_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`announcement_id`),
  INDEX(`user_id`),
  INDEX(`department_id`),
  INDEX(`state_id`),
  INDEX(`created_by_id`),
  KEY `fk_announcement_post_user_announcement_id` (`announcement_id`),
  KEY `fk_announcement_post_user_user_id` (`user_id`),
  KEY `fk_announcement_post_user_department_id` (`department_id`),
  KEY `fk_announcement_post_user_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_announcement_post_user_announcement_id` FOREIGN KEY (`announcement_id`) REFERENCES `tbl_announcement_post` (`id`),
  CONSTRAINT `fk_announcement_post_user_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_announcement_post_user_department_id` FOREIGN KEY (`department_id`) REFERENCES `tbl_department` (`id`),
  CONSTRAINT `fk_announcement_post_user_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


COMMIT;
-- -------------------------------------------
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;

-- -------------------------------------------
-- -------------------------------------------
-- END BACKUP
-- -------------------------------------------
