-- -------------------------------------------

SET SQL_QUOTE_SHOW_CREATE = 1;
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
-- -------------------------------------------
-- -------------------------------------------
-- START BACKUP
-- -------------------------------------------
-- --------------------------------------------
-- TABLE `tbl_electricity_meter`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_electricity_meter`;
CREATE TABLE IF NOT EXISTS `tbl_electricity_meter` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL, 
  `meter_number` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL, 
  `description`  varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL, 
  `state_id` int(11) NOT NULL,     
  `type_id` INT(11) NOT NULL COMMENT 'Analog,Digital,Smart',    
  `created_on` datetime NOT NULL,
  `updated_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`meter_number`),
  INDEX(`description`),
  INDEX(`created_on`),
  KEY `FK_electricity_meter_created_by_id` (`created_by_id`),
  CONSTRAINT `FK_electricity_meter_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

 -- --------------------------------------------
-- TABLE `tbl_electricity_reading`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_electricity_reading`;
CREATE TABLE IF NOT EXISTS `tbl_electricity_reading` (
  `id` int(11) NOT NULL AUTO_INCREMENT,                      
  `value`  decimal(10,2) NOT NULL, 
  `date` date NOT NULL,  
  `time` time NOT NULL, 
  `meter_id` int(11) NOT NULL,
  `remark`  varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL, 
  `state_id` int(11) NOT NULL,
  `type_id` INT(11) Default NULL ,
  `created_on` datetime NOT NULL,
  `updated_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`value`),
  INDEX(`remark`),
  INDEX(`created_on`),
  KEY `FK_electricity_reading_created_by_id` (`created_by_id`),
  KEY `FK_electricity_reading_meter_id` (`meter_id`),
  CONSTRAINT `FK_electricity_reading_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `FK_electricity_reading_meter_id` FOREIGN KEY (`meter_id`) REFERENCES `tbl_electricity_meter` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------
-- TABLE `tbl_electricity_charges`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_electricity_charges`;
CREATE TABLE IF NOT EXISTS `tbl_electricity_charges` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `unit_rate`  decimal(3,2) NOT NULL,                  
  `valid_from` DATE NOT NULL,                 
  `valid_to` DATE DEFAULT NULL, 
  `description`  varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL, 
  `state_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL COMMENT 'Domestic,Commercial,Industrial',
  `created_on` datetime NOT NULL,
  `updated_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`unit_rate`),
  INDEX(`valid_from`),
  INDEX(`description`),
  INDEX(`valid_to`),
  INDEX(`created_on`),
  KEY `FK_electricity_charges_created_by_id` (`created_by_id`),
  CONSTRAINT `FK_electricity_charges_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



-- --------------------------------------------
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;

-- -------------------------------------------
-- -------------------------------------------
-- END BACKUP
-- -------------------------------------------
