-- -------------------------------------------
-- TABLE `tbl_skill`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_skill`;
CREATE TABLE IF NOT EXISTS `tbl_skill` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `create_time` datetime DEFAULT NULL,
  `update_time` datetime DEFAULT NULL,
  `create_user_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_skill_type_id` (`type_id`),
  KEY `fk_skill_create_user_id` (`create_user_id`),
  CONSTRAINT `fk_skill_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_skill_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_skill_type` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_skill_type`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_skill_type`;
CREATE TABLE IF NOT EXISTS `tbl_skill_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `create_time` datetime NOT NULL,
  `update_time` datetime NOT NULL,
  `create_user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_skill_type_create_user_id` (`create_user_id`),
  CONSTRAINT `fk_skill_type_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_skill_user`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_skill_user`;
CREATE TABLE IF NOT EXISTS `tbl_skill_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `skill_id` int(11) NOT NULL,
  `level_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `create_user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_user_skill_skill_id` (`skill_id`),
  KEY `fk_user_skill_user_id` (`user_id`),
  KEY `fk_user_skill_type_id` (`type_id`),
  KEY `fk_user_skill_create_user_id` (`create_user_id`),
  CONSTRAINT `fk_user_skill_create_user_id` FOREIGN KEY (`create_user_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_user_skill_skill_id` FOREIGN KEY (`skill_id`) REFERENCES `tbl_skill` (`id`),
  CONSTRAINT `fk_user_skill_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_skill_type` (`id`),
  CONSTRAINT `fk_user_skill_user_id` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_pms_project_skill`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_skill_project`;
CREATE TABLE IF NOT EXISTS `tbl_skill_project` (
  `project_id` int(11) NOT NULL,
  `skill_id` int(11) NOT NULL,
  PRIMARY KEY (`project_id`,`skill_id`),
  KEY `fk_project_skill_skill` (`skill_id`),
  KEY `fk_project_skill_project` (`project_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
COMMIT;