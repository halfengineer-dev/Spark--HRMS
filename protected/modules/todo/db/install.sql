-- -------------------------------------------
SET AUTOCOMMIT=0;
START TRANSACTION;
SET SQL_QUOTE_SHOW_CREATE = 1;
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;


-- -------------------------------------------
-- TABLE `tbl_todo_category`
-- -------------------------------------------
 DROP TABLE IF EXISTS `tbl_todo_category`;
 CREATE TABLE IF NOT EXISTS `tbl_todo_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `state_id` int(2) DEFAULT '1',
  `type_id` int(2) DEFAULT NULL,
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`state_id`),
  INDEX(`created_by_id`),
  KEY `fk_todo_category_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_todo_category_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;


 -- -------------------------------------------
-- TABLE `tbl_todo_task`
-- -------------------------------------------
 DROP TABLE IF EXISTS `tbl_todo_task`;
 CREATE TABLE IF NOT EXISTS `tbl_todo_task` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `category_id` int(11) NOT NULL,
  `end_date` datetime NOT NULL,
  `state_id` int(2) DEFAULT '1',
  `type_id` int(2) DEFAULT NULL,
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`category_id`),
  INDEX(`state_id`),
  INDEX(`created_on`),
  INDEX(`created_by_id`),
  KEY `fk_todo_task_created_by_id` (`created_by_id`),
  KEY `fk_todo_task_category_id` (`category_id`),
  CONSTRAINT `fk_todo_task_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_todo_task_category_id` FOREIGN KEY (`category_id`) REFERENCES `tbl_todo_category` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;


-- -------------------------------------------
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
COMMIT;
-- -------------------------------------------
-- -------------------------------------------
-- END BACKUP
-- -------------------------------------------