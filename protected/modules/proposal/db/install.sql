-- -------------------------------------------
SET AUTOCOMMIT=0;
START TRANSACTION;
SET SQL_QUOTE_SHOW_CREATE = 1;
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
-- -------------------------------------------
-- -------------------------------------------
-- START BACKUP
-- -------------------------------------------



-- ----------------------------------------------------------
-- TABLE `tbl_wiki_document_type`
-- ----------------------------------------------------------
DROP TABLE IF EXISTS `tbl_wiki_document_type`;
CREATE TABLE IF NOT EXISTS `tbl_wiki_document_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_wiki_document_type_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_wiki_document_type_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------------------
-- TABLE `tbl_wiki_document`
-- --------------------------------------------------------------------
DROP TABLE IF EXISTS `tbl_wiki_document`;
CREATE TABLE IF NOT EXISTS `tbl_wiki_document` (
 `id` int(11) NOT NULL AUTO_INCREMENT, 
 `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
 `content` text COLLATE utf8_unicode_ci NOT NULL, 
 `security_type_id` int(11) NOT NULL, 
 `type_id` int(11) DEFAULT NULL, 
 `state_id` int(11) NOT NULL DEFAULT '1',
 `created_on` datetime DEFAULT NULL,
 `updated_on` datetime DEFAULT NULL, 
 `created_by_id` int(11) NOT NULL, 
 PRIMARY KEY (`id`), KEY `fk_wiki_document_created_by_id` (`created_by_id`),
 KEY `fk_wiki_document_type_id` (`type_id`),
 CONSTRAINT `fk_wiki_document_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
 CONSTRAINT `fk_wiki_document_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_wiki_document_type` (`id`) 
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
COMMIT;
-- -------------------------------------------
-- -------------------------------------------
-- END BACKUP
-- -------------------------------------------
